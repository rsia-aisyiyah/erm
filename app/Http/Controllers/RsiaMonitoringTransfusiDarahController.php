<?php

namespace App\Http\Controllers;

use App\Models\PemeriksaanRanap;
use App\Models\RegPeriksa;
use App\Models\RsiaTransfusiDarah;
use App\Models\RsiaTransfusiDarahDetail;
use App\Services\NotificationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RsiaMonitoringTransfusiDarahController extends Controller
{
    protected $transfusi;
    protected $detail;

    public function __construct(RsiaTransfusiDarah $transfusi, RsiaTransfusiDarahDetail $detail)
    {
        $this->transfusi = $transfusi;
        $this->detail    = $detail;
    }

    /**
     * Ambil data transfusi darah beserta rincian observasi berkala
     */
    public function get(Request $request): JsonResponse
    {
        // Ambil spesifik 1 baris observasi (untuk edit observasi)
        if ($request->filled('detail_id')) {
            $data = $this->detail->with(['transfusi', 'petugas'])->where('id', $request->detail_id)->first();
            return response()->json($data);
        }

        // Ambil spesifik 1 kantong darah
        if ($request->filled('kantong_id')) {
            $data = $this->transfusi->with(['details.petugas', 'petugas1', 'petugas2', 'penerima', 'dokterKonfirmasi'])
                ->where('id', $request->kantong_id)
                ->first();
            return response()->json($data);
        }

        // Ambil seluruh data kantong & observasi untuk no_rawat pasien
        if ($request->filled('no_rawat')) {
            $data = $this->transfusi->with([
                'details.petugas',
                'petugas1',
                'petugas2',
                'penerima',
                'dokterKonfirmasi',
                'regPeriksa.pasien',
                'regPeriksa.dokter',
            ])
            ->where('no_rawat', $request->no_rawat)
            ->orderBy('transfusi_ke', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

            return response()->json($data);
        }

        $data = $this->transfusi->with(['details.petugas', 'petugas1', 'petugas2', 'penerima', 'dokterKonfirmasi'])
            ->orderBy('created_at', 'desc')
            ->limit(30)
            ->get();

        return response()->json($data);
    }

    /**
     * Parse string datetime (dd-mm-yyyy H:i:s / Y-m-d H:i:s / etc) ke format Y-m-d H:i:s
     */
    private function parseDateTime(?string $val): ?string
    {
        if (empty($val)) {
            return null;
        }

        try {
            $trimmed = trim($val);
            if (preg_match('/^\d{2}-\d{2}-\d{4}\s+\d{2}:\d{2}(:\d{2})?$/', $trimmed)) {
                $format = strlen($trimmed) > 16 ? 'd-m-Y H:i:s' : 'd-m-Y H:i';
                return Carbon::createFromFormat($format, $trimmed)->format('Y-m-d H:i:s');
            }
            return Carbon::parse($trimmed)->format('Y-m-d H:i:s');
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Parse string date (dd-mm-yyyy / Y-m-d) ke format Y-m-d
     */
    private function parseDate(?string $val): ?string
    {
        if (empty($val)) {
            return null;
        }

        try {
            $trimmed = trim($val);
            if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $trimmed)) {
                return Carbon::createFromFormat('d-m-Y', $trimmed)->format('Y-m-d');
            }
            return Carbon::parse($trimmed)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Simpan (Create / Update) Master Kantong Darah
     */
    public function simpanKantong(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id'               => 'nullable|numeric',
            'no_rawat'         => 'required|string',
            'transfusi_ke'     => 'required|numeric',
            'no_kantong'       => 'required|string',
            'jenis_darah'      => 'required|string',
            'golongan_darah'   => 'required|string',
            'rhesus'           => 'required|string',
            'tgl_kadaluarsa'   => 'nullable|string',
            'waktu_penyerahan' => 'nullable|string',
            'penerima_darah'   => 'nullable|string',
            'waktu_transfusi'  => 'nullable|string',
            'status'           => 'nullable|string',
            'petugas_1'        => 'nullable|string',
            'petugas_2'        => 'nullable|string',
        ]);

        $validated['waktu_penyerahan'] = $this->parseDateTime($request->waktu_penyerahan);
        $validated['waktu_transfusi']  = $this->parseDateTime($request->waktu_transfusi);
        $validated['tgl_kadaluarsa']   = $this->parseDate($request->tgl_kadaluarsa);
        $validated['status']           = $validated['status'] ?: 'Berjalan';

        // Ambil data registrasi & pasien untuk golongan darah & DPJP default
        $regPeriksa = RegPeriksa::with('pasien')->where('no_rawat', $validated['no_rawat'])->first();

        // Jika golongan darah belum dipilih / '-', ambil dari data status pasien
        if ((empty($validated['golongan_darah']) || $validated['golongan_darah'] === '-') && $regPeriksa?->pasien?->gol_darah) {
            $golPasien = trim($regPeriksa->pasien->gol_darah);
            if (in_array($golPasien, ['A', 'B', 'AB', 'O', '-'])) {
                $validated['golongan_darah'] = $golPasien;
            }
        }

        // Default Petugas 1 dari session jika kosong
        if (empty($validated['petugas_1']) && session()->has('pegawai')) {
            $validated['petugas_1'] = session()->get('pegawai')->nik;
        }

        try {
            if (!empty($validated['id'])) {
                $kantong = $this->transfusi->findOrFail($validated['id']);
                // Pastikan kd_dokter_konfirmasi terisi jika sebelumnya kosong
                if (empty($kantong->kd_dokter_konfirmasi) && $regPeriksa?->kd_dokter) {
                    $validated['kd_dokter_konfirmasi'] = $regPeriksa->kd_dokter;
                }
                // Status validasi DPJP TIDAK diubah dari form perawat; hanya via konfirmasi DPJP
                $kantong->update($validated);
                $message = "Data Kantong Darah Transfusi ke-{$kantong->transfusi_ke} berhasil diperbarui.";
            } else {
                unset($validated['id']);
                $validated['status_konfirmasi_dokter'] = 'Belum Dikonfirmasi';
                $validated['kd_dokter_konfirmasi']     = $regPeriksa?->kd_dokter;
                $kantong = $this->transfusi->create($validated);
                $message = "Kantong Darah Transfusi ke-{$kantong->transfusi_ke} berhasil didaftarkan & notifikasi dikirim ke DPJP.";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'data'    => $kantong->load(['details.petugas', 'petugas1', 'petugas2', 'penerima', 'dokterKonfirmasi']),
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan kantong darah: ' . $e->getMessage(),
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Simpan (Create / Update) Detail Pemantauan Observasi Transfusi
     */
    public function simpanObservasi(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id'                  => 'nullable|numeric',
            'transfusi_id'        => 'required|numeric',
            'tgl_monitoring'      => 'required|string',
            'waktu_observasi'     => 'required|string',
            'keadaan_umum'        => 'nullable|string',
            'suhu'                => 'nullable|numeric',
            'nadi'                => 'nullable|string',
            'tensi'               => 'nullable|string',
            'respirasi'           => 'nullable|string',
            'volume_urin'         => 'nullable|string',
            'warna_urin'          => 'nullable|string',
            'reaksi_urtikaria'    => 'nullable',
            'reaksi_demam'        => 'nullable',
            'reaksi_gatal'        => 'nullable',
            'reaksi_takikardi'    => 'nullable',
            'reaksi_nyeri_dada'   => 'nullable',
            'reaksi_nyeri_kepala' => 'nullable',
            'reaksi_syok'         => 'nullable',
            'reaksi_sesak_napas'  => 'nullable',
            'reaksi_hematuria'    => 'nullable',
            'gejala_lain'         => 'nullable|string',
            'keterangan_evaluasi' => 'nullable|string',
            'lapor_dokter'        => 'nullable|string',
            'waktu_lapor'         => 'nullable|string',
            'catatan_lapor'       => 'nullable|string',
            'nip_petugas'         => 'nullable|string',
        ]);

        $validated['tgl_monitoring'] = $this->parseDateTime($request->tgl_monitoring) ?? Carbon::now()->format('Y-m-d H:i:s');
        $validated['waktu_lapor']    = $this->parseDateTime($request->waktu_lapor);
        $validated['lapor_dokter']   = (!empty($request->lapor_dokter) && in_array($request->lapor_dokter, [1, '1', 'Sudah', true], true)) ? 'Sudah' : 'Belum';

        if ($validated['lapor_dokter'] === 'Sudah' && empty($validated['waktu_lapor'])) {
            $validated['waktu_lapor'] = Carbon::now()->format('Y-m-d H:i:s');
        }

        // Normalisasi checkbox reaksi
        $reaksiKeys = [
            'reaksi_urtikaria', 'reaksi_demam', 'reaksi_gatal', 'reaksi_takikardi',
            'reaksi_nyeri_dada', 'reaksi_nyeri_kepala', 'reaksi_syok',
            'reaksi_sesak_napas', 'reaksi_hematuria'
        ];
        foreach ($reaksiKeys as $key) {
            $validated[$key] = (!empty($request->input($key)) && in_array($request->input($key), [1, '1', 'true', true], true)) ? '1' : '0';
        }

        // Default Petugas login jika kosong
        if (empty($validated['nip_petugas']) && session()->has('pegawai')) {
            $validated['nip_petugas'] = session()->get('pegawai')->nik;
        }

        try {
            if (!empty($validated['id'])) {
                $obs = $this->detail->findOrFail($validated['id']);
                $obs->update($validated);
                $message = "Observasi '{$obs->waktu_observasi}' berhasil diperbarui.";
            } else {
                unset($validated['id']);
                $obs = $this->detail->create($validated);
                $message = "Observasi '{$obs->waktu_observasi}' berhasil disimpan.";
            }

            // Jika tahap observasi adalah '2 Jam Pasca Transfusi', update status kantong menjadi 'Selesai'
            if ($obs->waktu_observasi === '2 Jam Pasca Transfusi') {
                $this->transfusi->where('id', $obs->transfusi_id)->update(['status' => 'Selesai']);
            }

            // Jika ada reaksi berat (syok, sesak, hematuria), update status kantong 'Dihentikan Reaksi'
            if ($obs->reaksi_syok == '1' || $obs->reaksi_sesak_napas == '1' || $obs->reaksi_hematuria == '1') {
                $this->transfusi->where('id', $obs->transfusi_id)->update(['status' => 'Dihentikan Reaksi']);
            }

            // Opsi: Sinkronkan ke CPPT Ranap jika diminta
            if ($request->boolean('sinkron_cppt') || $request->input('sinkron_cppt') == '1') {
                $this->sinkronKeCppt($obs);
                $message .= ' Ringkasan otomatis disalin ke CPPT Ranap.';
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'data'    => $obs->load(['transfusi', 'petugas']),
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan observasi: ' . $e->getMessage(),
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Hapus Master Kantong Darah (Detail observasi otomatis terhapus karena foreign key ON DELETE CASCADE)
     */
    public function hapusKantong(Request $request): JsonResponse
    {
        $request->validate(['id' => 'required|numeric']);

        try {
            $kantong = $this->transfusi->findOrFail($request->id);
            $kantong->delete();

            return response()->json([
                'success' => true,
                'message' => "Kantong darah transfusi ke-{$kantong->transfusi_ke} berhasil dihapus beserta seluruh riwayat observasinya.",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus kantong: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Hapus 1 Baris Detail Observasi
     */
    public function hapusObservasi(Request $request): JsonResponse
    {
        $request->validate(['id' => 'required|numeric']);

        try {
            $obs = $this->detail->findOrFail($request->id);
            $obs->delete();

            return response()->json([
                'success' => true,
                'message' => "Data observasi '{$obs->waktu_observasi}' berhasil dihapus.",
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus observasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Sinkronkan hasil observasi ke CPPT Ranap (PemeriksaanRanap)
     */
    private function sinkronKeCppt(RsiaTransfusiDarahDetail $obs): void
    {
        try {
            $kantong      = $obs->transfusi ?: $this->transfusi->find($obs->transfusi_id);
            if (!$kantong) return;

            $tglPerawatan = $obs->tgl_monitoring ? Carbon::parse($obs->tgl_monitoring)->format('Y-m-d') : date('Y-m-d');
            $jamRawat     = $obs->tgl_monitoring ? Carbon::parse($obs->tgl_monitoring)->format('H:i:s') : date('H:i:s');
            $nipPetugas   = session()->get('pegawai')->nik ?? $obs->nip_petugas ?? '-';

            // Kumpulkan reaksi yang timbul
            $reaksi = [];
            if ($obs->reaksi_urtikaria == '1') $reaksi[] = 'Urtikaria/Biduran';
            if ($obs->reaksi_demam == '1') $reaksi[] = 'Demam/Menggigil';
            if ($obs->reaksi_gatal == '1') $reaksi[] = 'Gatal-gatal';
            if ($obs->reaksi_takikardi == '1') $reaksi[] = 'Takikardi';
            if ($obs->reaksi_nyeri_dada == '1') $reaksi[] = 'Nyeri Dada';
            if ($obs->reaksi_nyeri_kepala == '1') $reaksi[] = 'Nyeri Kepala';
            if ($obs->reaksi_syok == '1') $reaksi[] = 'Syok (**)';
            if ($obs->reaksi_sesak_napas == '1') $reaksi[] = 'Sesak Napas (**)';
            if ($obs->reaksi_hematuria == '1') $reaksi[] = 'Hematuria/Urin Merah (**)';
            if (!empty($obs->gejala_lain)) $reaksi[] = trim($obs->gejala_lain);

            $statusReaksiStr = empty($reaksi) ? 'Tidak ditemukan gejala/tanda reaksi transfusi (Reaksi -).' : 'DITEMUKAN REAKSI: ' . implode(', ', $reaksi);

            // S (Subjective)
            $keluhan = "Pasien mendapatkan transfusi darah ke-{$kantong->transfusi_ke} ({$kantong->jenis_darah}, No. Kantong: {$kantong->no_kantong}, Gol: {$kantong->golongan_darah}/{$kantong->rhesus}). " . 
                       (empty($reaksi) ? 'Pasien tidak mengeluhkan reaksi alergi atau ketidaknyamanan.' : 'Keluhan pasien: ' . implode(', ', $reaksi) . '.');

            // O (Objective)
            $ttvParts = [];
            if ($obs->keadaan_umum) $ttvParts[] = "KU: {$obs->keadaan_umum}";
            if ($obs->tensi) $ttvParts[] = "TD: {$obs->tensi} mmHg";
            if ($obs->nadi) $ttvParts[] = "N: {$obs->nadi} x/mnt";
            if ($obs->suhu) $ttvParts[] = "Suhu: {$obs->suhu} °C";
            if ($obs->respirasi) $ttvParts[] = "RR: {$obs->respirasi} x/mnt";
            if ($obs->volume_urin) $ttvParts[] = "Urin: {$obs->volume_urin} ml (" . ($obs->warna_urin ?: 'Kuning') . ")";

            $pemeriksaan = implode(', ', $ttvParts) . ". Monitoring Reaksi: {$statusReaksiStr}";

            // A (Assessment)
            $penilaian = "Monitoring Transfusi Darah Tahap '{$obs->waktu_observasi}' pada Transfusi Kantong ke-{$kantong->transfusi_ke} (" . 
                         (empty($reaksi) ? 'Kondisi Stabil / Aman' : 'Terjadi Reaksi Transfusi') . ").";

            // P (Plan / Instruksi)
            $instruksi = !empty($obs->keterangan_evaluasi) 
                ? $obs->keterangan_evaluasi 
                : "Lanjutkan pemantauan berkala tanda-tanda vital dan reaksi transfusi sesuai protokol RM.60. Lapor DPJP/Dokter jaga bila ada perburukan.";

            PemeriksaanRanap::updateOrCreate(
                [
                    'no_rawat'      => $kantong->no_rawat,
                    'tgl_perawatan' => $tglPerawatan,
                    'jam_rawat'     => $jamRawat,
                    'nip'           => $nipPetugas,
                ],
                [
                    'suhu_tubuh'    => $obs->suhu ? (string) $obs->suhu : '-',
                    'tensi'         => $obs->tensi ?: '-',
                    'nadi'          => $obs->nadi ?: '-',
                    'respirasi'     => $obs->respirasi ?: '-',
                    'spo2'          => '-',
                    'kesadaran'     => $obs->keadaan_umum ?: 'Compos Mentis',
                    'gcs'           => '-',
                    'keluhan'       => $keluhan,
                    'pemeriksaan'   => $pemeriksaan,
                    'penilaian'     => $penilaian,
                    'instruksi'     => $instruksi,
                    'evaluasi'      => empty($reaksi) ? 'Transfusi berjalan lancar' : 'Evaluasi dan penanganan reaksi transfusi',
                    'alergi'        => empty($reaksi) ? 'Tidak Ada' : implode(', ', $reaksi),
                ]
            );
        } catch (\Exception $e) {
            \Log::error('Gagal sinkron CPPT Ranap Transfusi: ' . $e->getMessage());
        }
    }

    /**
     * Cetak PDF Dokumen Monitoring Transfusi Darah (RM.60)
     */
    public function print(Request $request)
    {
        $noRawat = $request->get('no_rawat');
        if (!$noRawat) {
            abort(400, 'Parameter no_rawat harus diisi');
        }

        $cleanNoRawat = str_replace('-', '/', $noRawat);

        $regPeriksa = RegPeriksa::with([
            'pasien.kel',
            'pasien.kec',
            'pasien.kab',
            'dokter',
            'kamarInap' => function ($q) {
                $q->orderBy('tgl_masuk', 'desc')
                  ->with('kamar.bangsal');
            },
        ])->where('no_rawat', $cleanNoRawat)->first();

        if (!$regPeriksa) {
            abort(404, 'Data pasien tidak ditemukan');
        }

        $query = $this->transfusi->with([
            'details' => function ($q) {
                $q->with('petugas')->orderBy('tgl_monitoring', 'asc');
            },
            'petugas1',
            'petugas2',
            'penerima',
            'dokterKonfirmasi',
        ])->where('no_rawat', $cleanNoRawat);

        if ($request->filled('transfusi_id')) {
            $query->where('id', $request->transfusi_id);
        }

        $daftarKantong = $query->orderBy('transfusi_ke', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

        if ($daftarKantong->isEmpty()) {
            abort(404, 'Belum ada data transfusi darah untuk pasien ini.');
        }

        $kamar = $regPeriksa->kamarInap->first();

        $pdf = Pdf::loadView('content.print.monitoring_transfusi_darah', [
            'regPeriksa'    => $regPeriksa,
            'kamar'         => $kamar,
            'daftarKantong' => $daftarKantong,
        ])->setPaper('A4', 'landscape');

        $cleanFileName = str_replace('/', '_', $cleanNoRawat);
        return $pdf->stream('RM60_Monitoring_Transfusi_' . $cleanFileName . '.pdf');
    }

    /**
     * Ambil Daftar Notifikasi Monitoring Transfusi Darah untuk Dokter DPJP
     */
    public function getNotifikasiDpjp(Request $request): JsonResponse
    {
        if (!session()->has('pegawai')) {
            return response()->json(['message' => 'Sesi pegawai tidak ditemukan'], 401);
        }

        $nik    = session()->get('pegawai')->nik;
        $status = $request->input('status', 'belum');
        $bulan  = $request->input('bulan');

        $query = $this->transfusi->with([
            'details' => function ($q) {
                $q->with('petugas')->orderBy('tgl_monitoring', 'asc');
            },
            'petugas1',
            'petugas2',
            'penerima',
            'dokterKonfirmasi',
            'regPeriksa.pasien',
            'regPeriksa.dokter',
            'regPeriksa.kamarInap' => function ($q) {
                $q->orderBy('tgl_masuk', 'desc')->with('kamar.bangsal');
            },
        ])->where(function ($q) use ($nik) {
            $q->where('kd_dokter_konfirmasi', $nik)
              ->orWhere(function ($sub) use ($nik) {
                  $sub->where(function ($empty) {
                          $empty->whereNull('kd_dokter_konfirmasi')
                                ->orWhere('kd_dokter_konfirmasi', '');
                      })
                      ->whereHas('regPeriksa', function ($reg) use ($nik) {
                          $reg->where('kd_dokter', $nik);
                      });
              });
        });

        if ($status === 'belum') {
            $query->where(function ($q) {
                $q->whereNull('status_konfirmasi_dokter')
                  ->orWhere('status_konfirmasi_dokter', '!=', 'Telah Dikonfirmasi Dokter');
            });
        } elseif ($status === 'sudah') {
            $query->where('status_konfirmasi_dokter', 'Telah Dikonfirmasi Dokter');
        }

        // Terapkan filter bulan bila diminta secara eksplisit atau saat melihat arsip 'sudah'/'semua'
        if (!empty($bulan) && ($status !== 'belum' || $request->boolean('filter_bulan'))) {
            try {
                $dt = Carbon::createFromFormat('Y-m', $bulan);
                $query->whereYear('created_at', $dt->year)
                      ->whereMonth('created_at', $dt->month);
            } catch (\Exception $e) {
                // Abaikan jika format bulan tidak valid
            }
        }

        $data = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => true,
            'data'   => $data,
        ]);
    }

    /**
     * Validasi & Konfirmasi Monitoring Transfusi Darah oleh Dokter DPJP
     */
    public function konfirmasiDpjp(Request $request, $id): JsonResponse
    {
        if (!session()->has('pegawai')) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi login pegawai tidak ditemukan.',
            ], 401);
        }

        $request->validate([
            'catatan_dokter' => 'nullable|string|max:1000',
        ]);

        $pegawai = session()->get('pegawai');
        $nik     = $pegawai->nik;

        try {
            $kantong = $this->transfusi->with('regPeriksa')->findOrFail($id);
            $dpjpNik = $kantong->kd_dokter_konfirmasi ?: $kantong->regPeriksa?->kd_dokter;

            if ($dpjpNik && $nik !== $dpjpNik) {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya Dokter DPJP pasien terkait yang berwenang melakukan validasi konfirmasi ini.',
                ], 403);
            }

            $kantong->update([
                'status_konfirmasi_dokter' => 'Telah Dikonfirmasi Dokter',
                'waktu_konfirmasi_dokter'  => Carbon::now()->format('Y-m-d H:i:s'),
                'kd_dokter_konfirmasi'     => $nik,
                'catatan_dokter'           => $request->input('catatan_dokter'),
            ]);

            $notifService = new NotificationService();
            $newCount     = $notifService->getTransfusiDarahCount();

            return response()->json([
                'success'   => true,
                'message'   => "Monitoring Transfusi Darah Kantong #{$kantong->no_kantong} (Ke-{$kantong->transfusi_ke}) berhasil dikonfirmasi oleh Dokter DPJP.",
                'new_count' => $newCount,
                'data'      => $kantong->load(['details.petugas', 'petugas1', 'petugas2', 'penerima', 'dokterKonfirmasi']),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memvalidasi konfirmasi DPJP: ' . $e->getMessage(),
            ], 500);
        }
    }
}
