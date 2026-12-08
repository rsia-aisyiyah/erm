<?php

namespace App\Http\Controllers;

use App\Models\BookingOperasi;
use App\Models\Dokter;
use App\Models\LaporanOperasi;
use App\Models\Operasi;
use App\Models\PaketOperasi;
use App\Models\Petugas;
use App\Models\RegPeriksa;
use App\Models\RsiaOperasi;
use App\Models\RsiaOperasiSafe;
use App\Models\RsiaPaketOperasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OperasiController extends Controller
{
    /**
     * Format jam HH:MM menjadi HH:MM:SS agar konsisten dengan kolom TIME MySQL.
     */
    private function normalizeTime(?string $time): string
    {
        $val = trim((string) $time);
        if (preg_match('/^\d{2}:\d{2}$/', $val)) {
            return $val . ':00';
        }
        return $val;
    }

    /**
     * Bentuk payload paket operasi beserta total dan rincian komponen tarif.
     */
    private function buildPaketPayload(PaketOperasi $paket, bool $includeZero = false): array
    {
        return [
            'kode_paket' => $paket->kode_paket,
            'nm_perawatan' => $paket->nm_perawatan,
            'kategori' => $paket->kategori ?: '-',
            'kelas' => $paket->kelas ?: '-',
            'kd_pj' => $paket->kd_pj ?: '-',
            'png_jawab' => $paket->penjab->png_jawab ?? '-',
            'status' => $paket->status,
            'total_tarif' => $paket->getTotalTarif(),
            'rincian_tarif' => $paket->getKomponenTarif(!$includeZero),
        ];
    }

    /**
     * Ambil daftar paket pilihan dari tabel bantu rsia_paket_operasi beserta detail harga dari paket_operasi.
     */
    private function getRsiaPaketOperasiPayloadList(bool $includeZero = false)
    {
        $kodeList = RsiaPaketOperasi::query()
            ->pluck('kode_paket')
            ->filter(fn($v) => $v !== null && trim((string) $v) !== '')
            ->unique()
            ->values();

        if ($kodeList->isEmpty()) {
            return collect();
        }

        return PaketOperasi::with('penjab')
            ->whereIn('kode_paket', $kodeList->all())
            ->orderBy('nm_perawatan', 'asc')
            ->orderBy('kelas', 'asc')
            ->get()
            ->map(fn($paket) => $this->buildPaketPayload($paket, $includeZero))
            ->values();
    }

    /**
     * Bangun query target booking_operasi dengan kunci komposit yang aman.
     */
    private function buildBookingTargetQuery(string $noRawat, string $tanggal, ?string $kodePaket = null, ?string $jamMulai = null)
    {
        $query = BookingOperasi::where('no_rawat', $noRawat)
            ->where('tanggal', $tanggal);

        if ($kodePaket !== null && $kodePaket !== '') {
            $query->where('kode_paket', $kodePaket);
        }

        if ($jamMulai !== null && $jamMulai !== '') {
            $normalizedJam = $this->normalizeTime($jamMulai);
            $withJam = (clone $query)->where('jam_mulai', $normalizedJam);
            if ($withJam->exists()) {
                return $withJam;
            }
        }

        return $query;
    }

    /**
     * Halaman Utama Modul Kamar Operasi (IBS)
     */
    public function index()
    {
        $dokterList = Dokter::where('status', '1')
            ->orderBy('nm_dokter', 'asc')
            ->get(['kd_dokter', 'nm_dokter']);

        $pegawaiList = Petugas::where('status', '1')
            ->orderBy('nama', 'asc')
            ->get(['nip', 'nama']);

        $paketList = PaketOperasi::orderBy('nm_perawatan', 'asc')
            ->get(['kode_paket', 'nm_perawatan']);

        $paketRsiaList = $this->getRsiaPaketOperasiPayloadList(false);

        return view('content.operasi.operasi', [
            'dokterList' => $dokterList,
            'pegawaiList' => $pegawaiList,
            'paketList' => $paketList,
            'paketRsiaList' => $paketRsiaList,
        ]);
    }

    /**
     * Ambil daftar paket dari tabel bantu rsia_paket_operasi beserta preview harga dari paket_operasi.
     */
    public function getPaketRsia(): JsonResponse
    {
        $data = $this->getRsiaPaketOperasiPayloadList(false);

        return response()->json([
            'status' => true,
            'data' => $data,
        ]);
    }

    /**
     * Ambil rincian tarif lengkap dari paket_operasi (mendukung paket rsia_paket_operasi maupun paket historis).
     */
    public function getPaketDetail(Request $request): JsonResponse
    {
        $kodePaket = trim((string) $request->query('kode_paket', ''));
        if ($kodePaket === '') {
            return response()->json(['status' => false, 'message' => 'Kode paket wajib diisi.'], 422);
        }

        $paket = PaketOperasi::with('penjab')->where('kode_paket', $kodePaket)->first();
        if (!$paket) {
            return response()->json(['status' => false, 'message' => 'Paket operasi tidak ditemukan.'], 404);
        }

        return response()->json([
            'status' => true,
            'in_rsia_paket' => RsiaPaketOperasi::where('kode_paket', $kodePaket)->exists(),
            'data' => $this->buildPaketPayload($paket, true),
        ]);
    }

    /**
     * Ambil data identitas kunjungan & daftar booking_operasi pasien berdasarkan no_rawat.
     */
    public function getBookingByRawat(Request $request): JsonResponse
    {
        $noRawat = str_replace('-', '/', trim((string) $request->query('no_rawat', '')));
        if ($noRawat === '') {
            return response()->json(['status' => false, 'message' => 'Nomor rawat wajib diisi.'], 422);
        }

        $regPeriksa = RegPeriksa::with([
            'pasien',
            'dokter',
            'penjab',
            'poliklinik',
            'kamarInap' => function ($q) {
                $q->where('stts_pulang', '!=', 'Pindah Kamar')->with('kamar.bangsal');
            },
        ])->where('no_rawat', $noRawat)->first();

        if (!$regPeriksa) {
            return response()->json(['status' => false, 'message' => 'Data registrasi pasien tidak ditemukan.'], 404);
        }

        $bookings = BookingOperasi::with(['paketOperasi.penjab', 'dokter'])
            ->where('no_rawat', $noRawat)
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_mulai')
            ->get()
            ->map(function ($b) {
                $paketPayload = $b->paketOperasi ? $this->buildPaketPayload($b->paketOperasi, false) : null;
                return [
                    'no_rawat' => $b->no_rawat,
                    'kode_paket' => $b->kode_paket,
                    'tanggal' => $b->tanggal,
                    'jam_mulai' => $b->jam_mulai,
                    'jam_selesai' => $b->jam_selesai,
                    'status' => $b->status,
                    'kd_dokter' => $b->kd_dokter,
                    'nm_dokter' => $b->dokter->nm_dokter ?? $b->kd_dokter,
                    'paket' => $paketPayload,
                ];
            })
            ->values();

        return response()->json([
            'status' => true,
            'reg_periksa' => $regPeriksa,
            'bookings' => $bookings,
        ]);
    }

    /**
     * Ambil data Jadwal Operasi (Booking Operasi)
     */
    public function getJadwal(Request $request): JsonResponse
    {
        $tglAwal = $request->tgl_awal ?: date('Y-m-d');
        $tglAkhir = $request->tgl_akhir ?: date('Y-m-d');

        $query = BookingOperasi::with([
            'regPeriksa.pasien',
            'regPeriksa.poliklinik',
            'regPeriksa.penjab',
            'regPeriksa.kamarInap' => function ($q) {
                $q->where('stts_pulang', '-')->with('kamar.bangsal');
            },
            'paketOperasi.penjab',
            'dokter',
            'laporanOperasiSafe.operatorSatu',
            'laporanOperasiKhanza',
            'operasiKhanza',
        ])
            ->whereBetween('tanggal', [$tglAwal, $tglAkhir]);

        if ($request->filled('status') && $request->status !== 'Semua') {
            $query->where('status', $request->status);
        }

        if ($request->filled('kd_dokter')) {
            $query->where('kd_dokter', $request->kd_dokter);
        }

        if ($request->filled('keyword')) {
            $kw = '%' . trim($request->keyword) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('no_rawat', 'like', $kw)
                    ->orWhereHas('regPeriksa.pasien', function ($qp) use ($kw) {
                        $qp->where('nm_pasien', 'like', $kw)
                            ->orWhere('no_rkm_medis', 'like', $kw);
                    })
                    ->orWhereHas('paketOperasi', function ($qpk) use ($kw) {
                        $qpk->where('nm_perawatan', 'like', $kw);
                    });
            });
        }

        $data = $query->orderBy('tanggal', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->get();

        $data->transform(function ($item) {
            $item->laporan_operasi = $item->laporanOperasiSafe ?? $item->laporanOperasiKhanza ?? $item->operasiKhanza;
            $item->paket_detail = $item->paketOperasi ? $this->buildPaketPayload($item->paketOperasi, false) : null;
            return $item;
        });

        return response()->json([
            'status' => true,
            'data' => $data,
        ]);
    }

    /**
     * Simpan / Tambah Jadwal Booking Operasi Baru
     */
    public function simpanBooking(Request $request): JsonResponse
    {
        $request->validate([
            'no_rawat' => 'required',
            'kode_paket' => 'required|exists:paket_operasi,kode_paket',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'kd_dokter' => 'required|exists:dokter,kd_dokter',
            'status' => 'nullable|in:Menunggu,Proses Operasi,Selesai',
        ]);

        $noRawat = str_replace('-', '/', trim((string) $request->no_rawat));
        $jamMulai = $this->normalizeTime($request->jam_mulai);
        $jamSelesai = $this->normalizeTime($request->jam_selesai);

        $exists = BookingOperasi::where('no_rawat', $noRawat)
            ->where('tanggal', $request->tanggal)
            ->where('kode_paket', $request->kode_paket)
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => false,
                'message' => 'Pasien sudah memiliki jadwal operasi dengan paket yang sama pada tanggal tersebut.',
            ], 422);
        }

        try {
            $booking = BookingOperasi::create([
                'no_rawat' => $noRawat,
                'kode_paket' => $request->kode_paket,
                'tanggal' => $request->tanggal,
                'jam_mulai' => $jamMulai,
                'jam_selesai' => $jamSelesai,
                'status' => $request->status ?: 'Menunggu',
                'kd_dokter' => $request->kd_dokter,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Jadwal operasi berhasil ditambahkan.',
                'data' => $booking,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal menambahkan jadwal operasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Perbarui Data Permintaan / Jadwal Booking Operasi (tercatat ke Audit Log UPDATE)
     */
    public function updateBooking(Request $request): JsonResponse
    {
        $request->validate([
            'no_rawat' => 'required',
            'orig_tanggal' => 'required|date',
            'orig_kode_paket' => 'required',
            'kode_paket' => 'required|exists:paket_operasi,kode_paket',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'kd_dokter' => 'required|exists:dokter,kd_dokter',
            'status' => 'required|in:Menunggu,Proses Operasi,Selesai',
        ]);

        $noRawat = str_replace('-', '/', trim((string) $request->no_rawat));
        $origTanggal = $request->orig_tanggal;
        $origKodePaket = $request->orig_kode_paket;
        $origJamMulai = $request->orig_jam_mulai;

        $jamMulai = $this->normalizeTime($request->jam_mulai);
        $jamSelesai = $this->normalizeTime($request->jam_selesai);

        $targetQuery = $this->buildBookingTargetQuery($noRawat, $origTanggal, $origKodePaket, $origJamMulai);
        $existing = (clone $targetQuery)->first();
        if (!$existing) {
            return response()->json([
                'status' => false,
                'message' => 'Data jadwal operasi yang akan diubah tidak ditemukan.',
            ], 404);
        }

        if ($origTanggal !== $request->tanggal || $origKodePaket !== $request->kode_paket) {
            $duplicate = BookingOperasi::where('no_rawat', $noRawat)
                ->where('tanggal', $request->tanggal)
                ->where('kode_paket', $request->kode_paket)
                ->exists();
            if ($duplicate) {
                return response()->json([
                    'status' => false,
                    'message' => 'Sudah ada jadwal operasi lain dengan paket dan tanggal tersebut.',
                ], 422);
            }
        }

        try {
            $targetQuery->update([
                'kode_paket' => $request->kode_paket,
                'tanggal' => $request->tanggal,
                'jam_mulai' => $jamMulai,
                'jam_selesai' => $jamSelesai,
                'status' => $request->status,
                'kd_dokter' => $request->kd_dokter,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Jadwal operasi berhasil diperbarui.',
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal memperbarui jadwal operasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update Status Booking Operasi (Menunggu -> Proses Operasi -> Selesai)
     */
    public function updateStatusBooking(Request $request): JsonResponse
    {
        $request->validate([
            'no_rawat' => 'required',
            'tanggal' => 'required',
            'status' => 'required|in:Menunggu,Proses Operasi,Selesai',
        ]);

        $noRawat = str_replace('-', '/', trim((string) $request->no_rawat));

        try {
            $targetQuery = $this->buildBookingTargetQuery(
                $noRawat,
                $request->tanggal,
                $request->kode_paket,
                $request->jam_mulai
            );
            $affected = $targetQuery->update(['status' => $request->status]);
            if ($affected === 0) {
                return response()->json([
                    'status' => false,
                    'message' => 'Data jadwal operasi tidak ditemukan atau status sudah sama.',
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Status jadwal operasi berhasil diubah menjadi: ' . $request->status,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal mengubah status operasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Hapus Booking Operasi (tercatat ke Audit Log DELETE)
     */
    public function hapusBooking(Request $request): JsonResponse
    {
        $request->validate([
            'no_rawat' => 'required',
            'tanggal' => 'required',
        ]);

        $noRawat = str_replace('-', '/', trim((string) $request->no_rawat));

        try {
            $targetQuery = $this->buildBookingTargetQuery(
                $noRawat,
                $request->tanggal,
                $request->kode_paket,
                $request->jam_mulai
            );
            $affected = $targetQuery->delete();
            if ($affected === 0) {
                return response()->json([
                    'status' => false,
                    'message' => 'Data jadwal operasi tidak ditemukan.',
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Jadwal operasi berhasil dihapus.',
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal menghapus jadwal operasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Ambil Data Laporan Operasi
     */
    public function getLaporan(Request $request): JsonResponse
    {
        $noRawat = str_replace('-', '/', $request->no_rawat);

        $laporan = RsiaOperasiSafe::with([
            'regPeriksa.pasien',
            'paketOperasi',
            'operatorSatu',
            'dokterAnestesi',
            'dokterAnak',
            'asistenOperatorSatu',
            'asistenOperatorDua',
            'asistenAnestesiPetugas',
            'onloopPetugas',
            'bookingOperasi',
        ])
            ->where('no_rawat', $noRawat)
            ->first();

        // Fallback jika belum ada di rsia_operasi_safe, cek rsia_operasi legacy
        if (!$laporan) {
            $laporan = RsiaOperasi::with([
                'regPeriksa.pasien',
                'paketOperasi',
                'operatorSatu',
                'dokterAnestesi',
                'dokterAnak',
                'asistenOperatorSatu',
                'asistenOperatorDua',
                'asistenAnestesiPetugas',
                'onloopPetugas',
                'bookingOperasi',
            ])
                ->where('no_rawat', $noRawat)
                ->first();
        }

        // Fallback jika belum ada di rsia_operasi_safe/rsia_operasi, cek laporan_operasi Khanza atau booking
        if (!$laporan) {
            $khanza = LaporanOperasi::where('no_rawat', $noRawat)->first();
            $booking = BookingOperasi::with(['regPeriksa.pasien', 'paketOperasi', 'dokter'])
                ->where('no_rawat', $noRawat)
                ->first();

            $regPeriksa = RegPeriksa::with(['pasien', 'dokter'])
                ->where('no_rawat', $noRawat)
                ->first();

            if ($khanza) {
                return response()->json([
                    'status' => true,
                    'is_new' => false,
                    'data' => [
                        'no_rawat' => $noRawat,
                        'reg_periksa' => $booking->regPeriksa ?? $regPeriksa,
                        'pasien' => $booking->regPeriksa->pasien ?? ($regPeriksa->pasien ?? null),
                        'kode_paket' => $booking->kode_paket ?? '',
                        'operator1' => $booking->kd_dokter ?? ($regPeriksa->kd_dokter ?? ''),
                        'tgl_operasi' => $khanza->tanggal ?: ($booking ? $booking->tanggal . ' ' . $booking->jam_mulai : date('Y-m-d H:i:s')),
                        'tgl_selesai' => $khanza->selesaioperasi ?: ($booking ? $booking->tanggal . ' ' . $booking->jam_selesai : date('Y-m-d H:i:s')),
                        'kategori' => 'Elektive',
                        'jenis_anestesi' => 'GA',
                        'pemeriksaan_pa' => $khanza->permintaan_pa ?: 'Tidak',
                        'diagnosa_preop' => $khanza->diagnosa_preop ?: '',
                        'diagnosa_postop' => $khanza->diagnosa_postop ?: '',
                        'jaringan_insisi' => $khanza->jaringan_dieksekusi ?: '',
                        'laporan_operasi' => $khanza->laporan_operasi ?: '',
                        'dr_anestesi_hadir' => 'Ya',
                        'dr_anak_hadir' => 'Tidak',
                    ],
                ]);
            }

            return response()->json([
                'status' => true,
                'is_new' => true,
                'data' => [
                    'no_rawat' => $noRawat,
                    'pasien' => $booking->regPeriksa->pasien ?? ($regPeriksa->pasien ?? null),
                    'kode_paket' => $booking->kode_paket ?? '',
                    'operator1' => $booking->kd_dokter ?? ($regPeriksa->kd_dokter ?? ''),
                    'tgl_operasi' => $booking ? $booking->tanggal . ' ' . $booking->jam_mulai : date('Y-m-d H:i:s'),
                    'tgl_selesai' => $booking ? $booking->tanggal . ' ' . $booking->jam_selesai : date('Y-m-d H:i:s'),
                    'kategori' => 'Elektive',
                    'jenis_anestesi' => 'GA',
                    'pemeriksaan_pa' => 'Tidak',
                    'dr_anestesi_hadir' => 'Ya',
                    'dr_anak_hadir' => 'Tidak',
                ],
            ]);
        }

        return response()->json([
            'status' => true,
            'is_new' => false,
            'data' => $laporan,
        ]);
    }

    /**
     * Simpan / Perbarui Laporan Operasi
     */
    public function simpanLaporan(Request $request): JsonResponse
    {
        $request->validate([
            'no_rawat' => 'required',
            'tgl_operasi' => 'required',
            'tgl_selesai' => 'required',
            'kode_paket' => 'required',
            'operator1' => 'required',
        ]);

        $noRawat = str_replace('-', '/', $request->no_rawat);

        DB::beginTransaction();
        try {
            $dataPayload = [
                'no_rawat' => $noRawat,
                'tgl_operasi' => $request->tgl_operasi,
                'tgl_selesai' => $request->tgl_selesai,
                'kode_paket' => $request->kode_paket,
                'diagnosa_preop' => $request->diagnosa_preop ?: '-',
                'diagnosa_postop' => $request->diagnosa_postop ?: '-',
                'kategori' => $request->kategori ?: 'Elektive',
                'jenis_anestesi' => $request->jenis_anestesi ?: '-',
                'operator1' => $request->operator1,
                'asisten_operator1' => $request->asisten_operator1 ?: '-',
                'asisten_operator2' => $request->asisten_operator2 ?: '-',
                'dokter_anak' => $request->dokter_anak ?: '-',
                'dokter_anestesi' => $request->dokter_anestesi ?: '-',
                'asisten_anestesi' => $request->asisten_anestesi ?: '-',
                'onloop' => $request->onloop ?: '-',
                'jaringan_insisi' => $request->jaringan_insisi ?: '-',
                'pemeriksaan_pa' => $request->pemeriksaan_pa ?: 'Tidak',
                'laporan_operasi' => $request->laporan_operasi ?: '-',
                'dr_anestesi_hadir' => $request->dr_anestesi_hadir ?: 'Ya',
                'dr_anak_hadir' => $request->dr_anak_hadir ?: 'Tidak',
            ];

            // Upsert ke tabel utama rsia_operasi_safe
            DB::table('rsia_operasi_safe')->updateOrInsert(
                ['no_rawat' => $noRawat],
                $dataPayload
            );

            // Upsert juga ke rsia_operasi bila tabel ada
            try {
                DB::table('rsia_operasi')->updateOrInsert(
                    ['no_rawat' => $noRawat],
                    $dataPayload
                );
            } catch (\Throwable $e) {
            }

            // Sinkronkan juga ke tabel standar Khanza laporan_operasi
            DB::table('laporan_operasi')->updateOrInsert(
                ['no_rawat' => $noRawat],
                [
                    'tanggal' => $request->tgl_operasi,
                    'diagnosa_preop' => $request->diagnosa_preop ?: '-',
                    'diagnosa_postop' => $request->diagnosa_postop ?: '-',
                    'jaringan_dieksekusi' => $request->jaringan_insisi ?: '-',
                    'selesaioperasi' => $request->tgl_selesai,
                    'permintaan_pa' => $request->pemeriksaan_pa === 'Ya' ? 'Ya' : 'Tidak',
                    'laporan_operasi' => $request->laporan_operasi ?: '-',
                ]
            );

            // Update status booking_operasi menjadi Selesai bila ada (tercatat Audit Log)
            BookingOperasi::where('no_rawat', $noRawat)
                ->where('status', '!=', 'Selesai')
                ->update(['status' => 'Selesai']);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Laporan operasi berhasil disimpan dan status operasi diselesaikan.',
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Gagal menyimpan laporan operasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Hapus Laporan Operasi
     */
    public function hapusLaporan(Request $request): JsonResponse
    {
        $noRawat = str_replace('-', '/', $request->no_rawat);

        DB::beginTransaction();
        try {
            DB::table('rsia_operasi_safe')->where('no_rawat', $noRawat)->delete();
            DB::table('rsia_operasi')->where('no_rawat', $noRawat)->delete();
            DB::table('laporan_operasi')->where('no_rawat', $noRawat)->delete();

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Laporan operasi berhasil dihapus.',
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Gagal menghapus laporan operasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Cetak PDF Laporan Operasi Resmi
     */
    public function cetakLaporan($no_rawat)
    {
        $noRawat = str_replace('-', '/', $no_rawat);

        $laporan = RsiaOperasiSafe::with([
            'regPeriksa.pasien',
            'regPeriksa.kamarInap' => function ($q) {
                $q->where('stts_pulang', '-')->with('kamar.bangsal');
            },
            'paketOperasi',
            'operatorSatu',
            'dokterAnestesi',
            'dokterAnak',
            'asistenOperatorSatu',
            'asistenOperatorDua',
            'asistenAnestesiPetugas',
            'onloopPetugas',
        ])
            ->where('no_rawat', $noRawat)
            ->first();

        if (!$laporan) {
            $laporan = RsiaOperasi::with([
                'regPeriksa.pasien',
                'regPeriksa.kamarInap' => function ($q) {
                    $q->where('stts_pulang', '-')->with('kamar.bangsal');
                },
                'paketOperasi',
                'operatorSatu',
                'dokterAnestesi',
                'dokterAnak',
                'asistenOperatorSatu',
                'asistenOperatorDua',
                'asistenAnestesiPetugas',
                'onloopPetugas',
            ])
                ->where('no_rawat', $noRawat)
                ->first();
        }

        if (!$laporan) {
            abort(404, 'Laporan operasi untuk nomor rawat ini belum tersedia.');
        }

        if (!$laporan) {
            abort(404, 'Laporan operasi untuk nomor rawat ini belum tersedia.');
        }

        $regPeriksa = $laporan->regPeriksa;
        $kamar = null;
        if ($regPeriksa && $regPeriksa->kamarInap) {
            $kamar = is_iterable($regPeriksa->kamarInap)
                ? ($regPeriksa->kamarInap->filter(fn($k) => $k->stts_pulang != 'Pindah Kamar')->first() ?? $regPeriksa->kamarInap->first())
                : $regPeriksa->kamarInap;
        }

        $pdf = Pdf::loadView('content.print.laporan_operasi', [
            'laporan' => $laporan,
            'regPeriksa' => $regPeriksa,
            'pasien' => $regPeriksa->pasien,
            'kamar' => $kamar,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('laporan_operasi_' . str_replace('/', '_', $noRawat) . '.pdf');
    }

    /**
     * Cari Pasien untuk Modal Booking Operasi (Autocomplete)
     */
    public function cariPasien(Request $request): JsonResponse
    {
        $keyword = trim($request->keyword);
        if (strlen($keyword) < 2) {
            return response()->json(['data' => []]);
        }

        $kw = "%{$keyword}%";
        $data = RegPeriksa::with([
            'pasien',
            'poliklinik',
            'penjab',
            'dokter',
            'kamarInap' => function ($q) {
                $q->where('stts_pulang', '-')->with('kamar.bangsal');
            }
        ])
            ->where(function ($q) use ($kw) {
                $q->where('no_rawat', 'like', $kw)
                    ->orWhere('no_rkm_medis', 'like', $kw)
                    ->orWhereHas('pasien', function ($qp) use ($kw) {
                        $qp->where('nm_pasien', 'like', $kw);
                    });
            })
            ->orderByRaw("CASE WHEN status_lanjut = 'Ranap' THEN 0 ELSE 1 END")
            ->orderBy('tgl_registrasi', 'desc')
            ->limit(15)
            ->get();

        return response()->json(['data' => $data]);
    }
}

