<?php

namespace App\Http\Controllers;

use App\Models\AsesmenMedisAnak;
use App\Models\AsesmenMedisIgd;
use App\Models\AsesmenMedisRajalAnak;
use App\Models\AsesmenMedisRajalKandungan;
use App\Models\AsesmenMedisRanapKandungan;
use App\Models\Dokter;
use App\Models\RsiaVerifAsesmenMedis;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RsiaVerifAsesmenMedisController extends Controller
{
    protected $track;

    public function __construct()
    {
        $this->track = new TrackerSqlController();
    }

    private function resolveModelByJenis(string $jenis): ?array
    {
        $map = [
            RsiaVerifAsesmenMedis::JENIS_IGD => [
                'class' => AsesmenMedisIgd::class,
                'label' => 'Asesmen Medis UGD',
                'short' => 'UGD',
                'print_url' => '/asesmen/medis/ugd/print',
            ],
            RsiaVerifAsesmenMedis::JENIS_RANAP_ANAK => [
                'class' => AsesmenMedisAnak::class,
                'label' => 'Asesmen Medis Ranap Anak',
                'short' => 'Ranap Anak',
                'print_url' => '/asmed/ranap/anak/print',
            ],
            RsiaVerifAsesmenMedis::JENIS_RANAP_KANDUNGAN => [
                'class' => AsesmenMedisRanapKandungan::class,
                'label' => 'Asesmen Medis Ranap Ibu / Kandungan',
                'short' => 'Ranap Ibu/Kandungan',
                'print_url' => '/asmed/ranap/kandungan/print',
            ],
            RsiaVerifAsesmenMedis::JENIS_RALAN_ANAK => [
                'class' => AsesmenMedisRajalAnak::class,
                'label' => 'Asesmen Medis Poliklinik Anak',
                'short' => 'Ralan Anak',
                'print_url' => '/asmed/anak/print',
            ],
            RsiaVerifAsesmenMedis::JENIS_RALAN_KANDUNGAN => [
                'class' => AsesmenMedisRajalKandungan::class,
                'label' => 'Asesmen Medis Poliklinik Kandungan',
                'short' => 'Ralan Kandungan',
                'print_url' => '/asmed/kandungan/print',
            ],
        ];

        return $map[$jenis] ?? null;
    }

    /**
     * Daftar Asesmen Medis (UGD, Ranap Anak, Ranap Ibu/Kandungan) untuk notifikasi & verifikasi dokter.
     */
    public function list(Request $request): JsonResponse
    {
        if (!session()->has('pegawai')) {
            return response()->json(['status' => false, 'message' => 'Sesi pegawai tidak ditemukan.'], 401);
        }

        $pegawai = session()->get('pegawai');
        $nik = trim((string) ($pegawai->nik ?? ''));
        $status = $request->input('status', 'belum'); // belum | sudah | semua
        $jenisFilter = $request->input('jenis', 'semua'); // semua | igd | ranap_anak | ranap_kandungan
        $bulan = trim((string) $request->input('bulan', date('Y-m')));
        $search = trim((string) $request->input('search', ''));

        $targetJenis = $jenisFilter === 'semua'
            ? [
                RsiaVerifAsesmenMedis::JENIS_IGD,
                RsiaVerifAsesmenMedis::JENIS_RANAP_ANAK,
                RsiaVerifAsesmenMedis::JENIS_RANAP_KANDUNGAN,
            ]
            : ([$jenisFilter]);

        $year = null;
        $month = null;
        if ($bulan !== '' && $bulan !== 'all') {
            try {
                $dt = Carbon::createFromFormat('Y-m', $bulan);
                $year = $dt->year;
                $month = $dt->month;
            } catch (\Throwable $e) {
            }
        }

        $items = [];
        $countsByJenis = [
            RsiaVerifAsesmenMedis::JENIS_IGD => 0,
            RsiaVerifAsesmenMedis::JENIS_RANAP_ANAK => 0,
            RsiaVerifAsesmenMedis::JENIS_RANAP_KANDUNGAN => 0,
        ];

        foreach ($targetJenis as $jenis) {
            $meta = $this->resolveModelByJenis($jenis);
            if (!$meta) {
                continue;
            }

            $cls = $meta['class'];
            $with = [
                'verifikasi.dokter',
                'dokter',
                'regPeriksa.pasien',
                'regPeriksa.dokter',
                'regPeriksa.poliklinik',
                'regPeriksa.kamarInap' => function ($q) {
                    $q->orderBy('tgl_masuk', 'desc')->orderBy('jam_masuk', 'desc')->with('kamar.bangsal');
                },
            ];
            if ($jenis === RsiaVerifAsesmenMedis::JENIS_IGD) {
                $with[] = 'rsiaAsmed.dpjp';
            }

            $query = $cls::with($with)
                ->where(function ($q) use ($nik) {
                    $q->where('kd_dokter', $nik)
                      ->orWhereHas('regPeriksa', function ($reg) use ($nik) {
                          $reg->where('kd_dokter', $nik);
                      });
                });

            if ($status === 'belum') {
                $query->whereDoesntHave('verifikasi');
            } elseif ($status === 'sudah') {
                $query->whereHas('verifikasi');
            }

            if ($year && $month) {
                $query->whereYear('tanggal', $year)
                      ->whereMonth('tanggal', $month);
            }

            if ($search !== '') {
                $query->where(function ($q) use ($search) {
                    $q->where('no_rawat', 'like', "%{$search}%")
                      ->orWhere('diagnosis', 'like', "%{$search}%")
                      ->orWhere('keluhan_utama', 'like', "%{$search}%")
                      ->orWhereHas('regPeriksa', function ($reg) use ($search) {
                          $reg->where('no_rkm_medis', 'like', "%{$search}%")
                              ->orWhereHas('pasien', function ($p) use ($search) {
                                  $p->where('nm_pasien', 'like', "%{$search}%");
                              });
                      });
                });
            }

            $rows = $query->orderBy('tanggal', 'desc')->limit(150)->get();
            $countsByJenis[$jenis] = $rows->count();

            foreach ($rows as $row) {
                $reg = $row->regPeriksa;
                $pasien = $reg->pasien ?? null;
                $kamarObj = ($reg && $reg->kamarInap && $reg->kamarInap->count()) ? $reg->kamarInap->first() : null;
                $ruang = $kamarObj
                    ? ($kamarObj->kamar->bangsal->nm_bangsal ?? $kamarObj->kd_kamar ?? 'Rawat Inap')
                    : ($reg->poliklinik->nm_poli ?? ($jenis === RsiaVerifAsesmenMedis::JENIS_IGD ? 'IGD / UGD' : '-'));

                $verif = $row->verifikasi;
                $items[] = [
                    'jenis_asesmen' => $jenis,
                    'jenis_label' => $meta['label'],
                    'jenis_short' => $meta['short'],
                    'print_url' => url($meta['print_url']) . '?no_rawat=' . urlencode($row->no_rawat),
                    'no_rawat' => $row->no_rawat,
                    'tanggal' => $row->tanggal,
                    'kd_dokter_asmed' => $row->kd_dokter,
                    'nm_dokter_asmed' => $row->dokter->nm_dokter ?? $row->kd_dokter,
                    'kd_dpjp' => $reg->kd_dokter ?? '',
                    'nm_dpjp' => $reg->dokter->nm_dokter ?? '-',
                    'no_rkm_medis' => $reg->no_rkm_medis ?? ($pasien->no_rkm_medis ?? '-'),
                    'nm_pasien' => $pasien->nm_pasien ?? '-',
                    'jk' => $pasien->jk ?? '-',
                    'tgl_lahir' => $pasien->tgl_lahir ?? null,
                    'ruang' => $ruang,
                    'keluhan_utama' => $row->keluhan_utama ?? '-',
                    'diagnosis' => $row->diagnosis ?? '-',
                    'is_verified' => (bool) $verif,
                    'verifikasi' => $verif ? [
                        'id' => $verif->id,
                        'tgl_verif' => $verif->tgl_verif,
                        'jam_verif' => $verif->jam_verif,
                        'waktu_verif' => $verif->waktu_verif,
                        'kd_dokter' => $verif->kd_dokter,
                        'nm_dokter' => $verif->dokter->nm_dokter ?? $verif->nm_dokter ?? $verif->kd_dokter,
                        'catatan' => $verif->catatan,
                    ] : null,
                ];
            }
        }

        usort($items, function ($a, $b) {
            return strcmp((string) ($b['tanggal'] ?? ''), (string) ($a['tanggal'] ?? ''));
        });

        return response()->json([
            'status' => true,
            'data' => $items,
            'counts' => $countsByJenis,
            'total' => count($items),
        ]);
    }

    /**
     * Ambil detail lengkap 1 asesmen medis (UGD / Ranap Anak / Ranap Ibu-Kandungan) sebelum diverifikasi dokter.
     */
    public function detail(Request $request): JsonResponse
    {
        if (!session()->has('pegawai')) {
            return response()->json(['status' => false, 'message' => 'Sesi pegawai tidak ditemukan.'], 401);
        }

        $jenis = trim((string) $request->input('jenis_asesmen', ''));
        $noRawat = trim((string) $request->input('no_rawat', ''));
        $meta = $this->resolveModelByJenis($jenis);

        if (!$meta || $noRawat === '') {
            return response()->json(['status' => false, 'message' => 'Parameter jenis_asesmen dan no_rawat tidak valid.'], 422);
        }

        $cls = $meta['class'];
        $with = [
            'verifikasi.dokter',
            'dokter',
            'regPeriksa.pasien',
            'regPeriksa.dokter',
            'regPeriksa.poliklinik',
            'regPeriksa.kamarInap' => function ($q) {
                $q->orderBy('tgl_masuk', 'desc')->orderBy('jam_masuk', 'desc')->with('kamar.bangsal');
            },
        ];
        if ($jenis === RsiaVerifAsesmenMedis::JENIS_IGD) {
            $with[] = 'rsiaAsmed.dpjp';
        }

        $record = $cls::with($with)->where('no_rawat', $noRawat)->first();
        if (!$record) {
            return response()->json(['status' => false, 'message' => 'Data asesmen medis tidak ditemukan.'], 404);
        }

        return response()->json([
            'status' => true,
            'jenis_asesmen' => $jenis,
            'jenis_label' => $meta['label'],
            'jenis_short' => $meta['short'],
            'print_url' => url($meta['print_url']) . '?no_rawat=' . urlencode($record->no_rawat),
            'data' => $record,
        ]);
    }

    /**
     * Simpan verifikasi & waktu tanda tangan dokter untuk asesmen medis terkait.
     */
    public function verifikasi(Request $request): JsonResponse
    {
        if (!session()->has('pegawai')) {
            return response()->json(['status' => false, 'message' => 'Sesi login pegawai tidak ditemukan.'], 401);
        }

        $validated = $request->validate([
            'no_rawat' => 'required|string|max:17',
            'jenis_asesmen' => 'required|in:igd,ranap_anak,ranap_kandungan,ralan_anak,ralan_kandungan',
            'catatan' => 'nullable|string|max:1000',
        ]);

        $pegawai = session()->get('pegawai');
        $nik = trim((string) ($pegawai->nik ?? ''));

        $dokter = Dokter::where('kd_dokter', $nik)->first(['kd_dokter', 'nm_dokter']);
        if (!$dokter) {
            return response()->json([
                'status' => false,
                'message' => 'Hanya akun Dokter yang berwenang melakukan verifikasi/tanda tangan asesmen medis.',
            ], 403);
        }

        $meta = $this->resolveModelByJenis($validated['jenis_asesmen']);
        if (!$meta) {
            return response()->json(['status' => false, 'message' => 'Jenis asesmen tidak didukung.'], 422);
        }

        $cls = $meta['class'];
        $asmed = $cls::with('regPeriksa')->where('no_rawat', $validated['no_rawat'])->first();
        if (!$asmed) {
            return response()->json(['status' => false, 'message' => 'Data asesmen medis tidak ditemukan.'], 404);
        }

        $dpjpNik = trim((string) ($asmed->regPeriksa->kd_dokter ?? ''));
        $asmedDokNik = trim((string) ($asmed->kd_dokter ?? ''));
        if ($nik !== $asmedDokNik && $nik !== $dpjpNik) {
            return response()->json([
                'status' => false,
                'message' => 'Hanya dokter pengisi asesmen atau Dokter DPJP pasien terkait yang berwenang memverifikasi asesmen ini.',
            ], 403);
        }

        $now = Carbon::now();
        $payload = [
            'tgl_asesmen' => $asmed->tanggal ?: null,
            'tgl_verif' => $now->format('Y-m-d'),
            'jam_verif' => $now->format('H:i:s'),
            'waktu_verif' => $now->format('Y-m-d H:i:s'),
            'kd_dokter' => $dokter->kd_dokter,
            'nm_dokter' => $dokter->nm_dokter,
            'catatan' => $validated['catatan'] ?? null,
        ];

        $verif = RsiaVerifAsesmenMedis::updateOrCreate(
            [
                'no_rawat' => $validated['no_rawat'],
                'jenis_asesmen' => $validated['jenis_asesmen'],
            ],
            $payload
        );

        try {
            $this->track->insertSql($verif, [
                'no_rawat' => $verif->no_rawat,
                'jenis_asesmen' => $verif->jenis_asesmen,
                'kd_dokter' => $verif->kd_dokter,
                'waktu_verif' => $verif->waktu_verif,
            ]);
        } catch (\Throwable $t) {
        }

        $notifService = new NotificationService();
        $newCount = $notifService->getAsesmenMedisUnverifiedCount();

        return response()->json([
            'status' => true,
            'message' => "{$meta['label']} berhasil diverifikasi & ditandatangani secara elektronik.",
            'data' => $verif->load('dokter'),
            'new_count' => $newCount,
        ]);
    }
}
