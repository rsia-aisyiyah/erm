<?php

namespace App\Http\Controllers;

use App\Models\AsesmenMedisAnak;
use App\Models\AsesmenMedisIgd;
use App\Models\AsesmenMedisRanapKandungan;
use App\Models\Dokter;
use App\Models\PemeriksaanRalan;
use App\Models\PemeriksaanRanap;
use App\Models\RegPeriksa;
use App\Models\RsiaErmSetting;
use App\Models\RsiaKriteriaMasukIcu;
use App\Models\RsiaKriteriaMasukIcuDetail;
use App\Models\RsiaMasterKriteriaIcu;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RsiaKriteriaMasukIcuController extends Controller
{
    protected $model;
    protected $track;

    public function __construct(RsiaKriteriaMasukIcu $model)
    {
        $this->model = $model;
        $this->track = new TrackerSqlController();
    }

    /**
     * Katalog Prioritas dinamis dari master relasional rsia_master_kriteria_icu
     * (otomatis scalable saat kriteria/prioritas bertambah, dengan fallback statis RM 4P1 jika tabel belum dimigrasi).
     */
    public static function getPrioritasCatalog(string $unit = 'ICU'): array
    {
        $unit = strtoupper(trim($unit) ?: 'ICU');

        try {
            if (Schema::hasTable('rsia_master_kriteria_icu')) {
                $rows = RsiaMasterKriteriaIcu::forUnit($unit)
                    ->active()
                    ->ordered()
                    ->get();

                if ($rows->isNotEmpty()) {
                    $grouped = [];
                    foreach ($rows as $row) {
                        $prio = (int) $row->prioritas;
                        if (!isset($grouped[$prio])) {
                            $grouped[$prio] = [
                                'kode' => $prio,
                                'judul' => $row->judul_prioritas ?: "PRIORITAS {$prio}",
                                'badge_label' => $row->badge_prioritas ?: '',
                                'deskripsi' => $row->deskripsi_prioritas ?: '',
                                'items' => [],
                                'items_meta' => [],
                            ];
                        }
                        $grouped[$prio]['items'][$row->kode_kriteria] = $row->uraian_kriteria;
                        $grouped[$prio]['items_meta'][$row->kode_kriteria] = [
                            'id' => $row->id,
                            'kode_kriteria' => $row->kode_kriteria,
                            'uraian_kriteria' => $row->uraian_kriteria,
                        ];
                    }
                    ksort($grouped);
                    return $grouped;
                }
            }
        } catch (\Throwable $e) {
            // Fallback ke katalog bawaan RM 4P1 jika koneksi/tabel belum siap
        }

        return self::getFallbackPrioritasCatalog();
    }

    /**
     * Katalog bawaan resmi RM 4P1 RSIA Aisyiyah Pekajangan (fallback jika master belum dimigrasi).
     */
    public static function getFallbackPrioritasCatalog(): array
    {
        return [
            1 => [
                'kode' => 1,
                'judul' => 'PRIORITAS 1',
                'badge_label' => 'Kritis / Terapi Intensif Segera',
                'deskripsi' => 'Pasien yang membutuhkan terapi segera dengan keadaan kritis, tidak stabil dan memerlukan bantuan nafas, bantuan pacu jantung, bantuan obat-obatan vasoaktif secara titrasi berlanjut. Keadaan itu seperti yang tersebut dibawah namun tidak terbatas pada :',
                'items' => [
                    'p1_asam_basa' => 'Gangguan asam basa dan gangguan elektrolit mengancam nyawa (Natrium (Na) <110 atau >170; Potassium (K) <2,0 atau >6,5; Calcium (Ca) >15mg/dl)',
                    'p1_sepsis' => 'Sepsis',
                    'p1_gagal_jantung' => 'Gagal jantung dengan tanda bendungan paru',
                    'p1_gagal_nafas' => 'Gagal Nafas',
                    'p1_cedera_kepala' => 'Cedera kepala berat',
                    'p1_gagal_ginjal' => 'Gagal ginjal dengan edema paru',
                    'p1_syok' => 'Syok (hipovolemik, anafilaktik, cardiogenic, sepsis)',
                    'p1_pasca_op' => 'Pasca operasi dengan gangguan napas dan atau hipotensi',
                    'p1_emergensi_obs' => 'Emergensi obstetric (eclampsia, PEB, perdarahan, sepsis)',
                ],
                'items_meta' => [],
            ],
            2 => [
                'kode' => 2,
                'judul' => 'PRIORITAS 2',
                'badge_label' => 'Pemantauan Alat Canggih',
                'deskripsi' => 'Pasien yang memerlukan pemantauan alat canggih di ICU yang berisiko bila tidak mendapatkan terapi intensif segera. Keadaan itu seperti yang tersebut dibawah ini namun tidak terbatas pada :',
                'items' => [
                    'p2_pasca_op_mayor' => 'Pasca operasi mayor (laparotomi, craniotomi, operasi ginjal dengan gangguan hemodinamik dan atau penurunan kesadaran)',
                    'p2_kejang_berulang' => 'Kejang berulang',
                    'p2_krisis_hipertensi' => 'Krisis hipertensi dengan penurunan kesadaran',
                    'p2_dehidrasi_berat' => 'Dehidrasi berat',
                    'p2_aritmia' => 'Aritmia jantung dengan tanda hemodinamik tidak stabil',
                    'p2_asma' => 'Serangan asma dengan ancaman gagal nafas',
                    'p2_hiperglikemi' => 'Hiperglikemi dengan kadar glukosa >500mg/dl disertai gejala asidosis dan hipoglikemi yang sudah diterapi dan resusitasi tetapi masih penurunan kesadaran',
                ],
                'items_meta' => [],
            ],
            3 => [
                'kode' => 3,
                'judul' => 'PRIORITAS 3',
                'badge_label' => 'Tidak Stabil / Manfaat Terbatas',
                'deskripsi' => 'Pasien dengan keadaan yang tidak stabil akibat penyakit yang mendasarinya, namun amat kecil manfaat yang diperoleh dari ICU. Keadaan ini seperti yang tersebut dibawah ini namun tidak terbatas pada :',
                'items' => [
                    'p3_keganasan' => 'Penyakit keganasan dengan metastasis',
                    'p3_geriatri' => 'Pasien dengan geriatric dengan fungsi hidup sebelumnya minimal',
                    'p3_gcs3' => 'Pasien dengan GCS 3',
                ],
                'items_meta' => [],
            ],
        ];
    }

    /**
     * Tentukan kategori unit otomatis berdasarkan usia:
     * - NICU : 0 - 28 hari
     * - PICU : 29 hari - 16 tahun 11 bulan 29 hari (< 17 tahun)
     * - ICU  : >= 17 tahun
     */
    public static function resolveKategoriByAge(?string $tglLahir, ?string $refDate = null): array
    {
        if (empty($tglLahir) || str_starts_with((string) $tglLahir, '0000-00-00')) {
            return [
                'kategori' => 'ICU',
                'usia_label' => '-',
                'total_hari' => null,
                'usia_tahun' => null,
            ];
        }

        try {
            $dob = Carbon::parse($tglLahir)->startOfDay();
            $ref = !empty($refDate) ? Carbon::parse($refDate)->startOfDay() : Carbon::today();
            if ($ref->lt($dob)) {
                $ref = $dob->copy();
            }
            $totalHari = $dob->diffInDays($ref);
            $diff = $dob->diff($ref);
            $tahun = $diff->y;
            $bulan = $diff->m;
            $hari = $diff->d;

            if ($totalHari <= 28) {
                $kategori = 'NICU';
                $label = $totalHari . ' Hari';
            } elseif ($tahun < 17) {
                $kategori = 'PICU';
                $parts = [];
                if ($tahun > 0) $parts[] = "{$tahun} Th";
                if ($bulan > 0) $parts[] = "{$bulan} Bln";
                if ($hari > 0 || empty($parts)) $parts[] = "{$hari} Hr";
                $label = implode(' ', $parts);
            } else {
                $kategori = 'ICU';
                $parts = ["{$tahun} Th"];
                if ($bulan > 0) $parts[] = "{$bulan} Bln";
                $label = implode(' ', $parts);
            }

            return [
                'kategori' => $kategori,
                'usia_label' => $label,
                'total_hari' => $totalHari,
                'usia_tahun' => $tahun,
            ];
        } catch (\Throwable $e) {
            return [
                'kategori' => 'ICU',
                'usia_label' => '-',
                'total_hari' => null,
                'usia_tahun' => null,
            ];
        }
    }

    /**
     * Ambil default Dokter PJ ICU / PICU / NICU secara dinamis dari rsia_erm_settings,
     * dengan fallback otomatis mencari dr. Sutrisno pada tabel dokter.
     */
    public static function resolveDefaultPjDokter(string $unit = 'ICU'): array
    {
        $unitKey = strtolower(in_array(strtoupper($unit), ['ICU', 'PICU', 'NICU'], true) ? $unit : 'icu');
        $kd = RsiaErmSetting::getValue("default_pj_{$unitKey}_kd_dokter");

        // Fallback ke default_pj_icu jika unit PICU/NICU belum diset khusus
        if (empty($kd) && $unitKey !== 'icu') {
            $kd = RsiaErmSetting::getValue('default_pj_icu_kd_dokter');
        }

        $dok = null;
        if (!empty($kd)) {
            $dok = Dokter::where('kd_dokter', $kd)->first(['kd_dokter', 'nm_dokter']);
        }

        // Fallback otomatis mencari dr. Sutrisno / Trisno di master dokter aktif
        if (!$dok) {
            $dok = Dokter::where('status', '1')
                ->where(function ($q) {
                    $q->where('nm_dokter', 'like', '%Sutrisno%')
                      ->orWhere('nm_dokter', 'like', '%Trisno%');
                })
                ->orderBy('nm_dokter', 'asc')
                ->first(['kd_dokter', 'nm_dokter']);
        }

        return [
            'kd_dokter' => $dok->kd_dokter ?? '',
            'nm_dokter' => $dok->nm_dokter ?? 'dr. Sutrisno',
            'from_setting' => !empty($kd),
        ];
    }

    /**
     * Susun daftar pemeriksaan CPPT (Ranap + Ralan/UGD) yang dapat dipilih manual
     * untuk mengisi field "Bersama ini kami hadapkan pasien dengan kondisi:" pada ICU / PICU / NICU.
     */
    public static function buildCpptKondisiList(string $noRawat): array
    {
        $formatRow = function ($row, string $sumber, string $key): ?array {
            $keluhan = trim((string) ($row->keluhan ?? ''));
            $pemeriksaan = trim((string) ($row->pemeriksaan ?? ''));
            $penilaian = trim((string) ($row->penilaian ?? ''));

            $ttv = [];
            if (!empty($row->kesadaran) && trim((string) $row->kesadaran) !== '-') $ttv[] = 'Kesadaran ' . trim((string) $row->kesadaran);
            if (!empty($row->tensi) && trim((string) $row->tensi) !== '-') $ttv[] = 'TD ' . trim((string) $row->tensi) . ' mmHg';
            if (!empty($row->nadi) && trim((string) $row->nadi) !== '-') $ttv[] = 'N ' . trim((string) $row->nadi) . ' x/m';
            if (!empty($row->respirasi) && trim((string) $row->respirasi) !== '-') $ttv[] = 'RR ' . trim((string) $row->respirasi) . ' x/m';
            if (!empty($row->suhu_tubuh) && trim((string) $row->suhu_tubuh) !== '-') $ttv[] = 'S ' . trim((string) $row->suhu_tubuh) . ' °C';
            if (!empty($row->spo2) && trim((string) $row->spo2) !== '-') $ttv[] = 'SpO2 ' . trim((string) $row->spo2) . '%';
            if (!empty($row->gcs) && trim((string) $row->gcs) !== '-') $ttv[] = 'GCS ' . trim((string) $row->gcs);
            if (!empty($row->o2) && trim((string) $row->o2) !== '-') $ttv[] = 'O2 ' . trim((string) $row->o2);

            $parts = [];
            if ($keluhan !== '' && $keluhan !== '-') $parts[] = 'Keluhan (S): ' . $keluhan;
            if (!empty($ttv)) $parts[] = 'TTV: ' . implode(', ', $ttv);
            if ($pemeriksaan !== '' && $pemeriksaan !== '-') $parts[] = 'Pemeriksaan (O): ' . $pemeriksaan;
            if ($penilaian !== '' && $penilaian !== '-') $parts[] = 'Asesmen/Penilaian (A): ' . $penilaian;

            if (empty($parts)) {
                return null;
            }

            $tglFmt = !empty($row->tgl_perawatan) ? date('d-m-Y', strtotime($row->tgl_perawatan)) : '-';
            $jamFmt = !empty($row->jam_rawat) ? substr((string) $row->jam_rawat, 0, 5) : '';
            $namaPpa = $row->pegawai->nama ?? ($row->petugas->nama ?? ($row->nip ?: '-'));

            return [
                'key' => $key,
                'sumber' => $sumber,
                'tgl_raw' => trim((string) ($row->tgl_perawatan ?? '')) . ' ' . trim((string) ($row->jam_rawat ?? '')),
                'tgl_label' => trim("{$tglFmt} {$jamFmt}"),
                'petugas_nama' => $namaPpa,
                'keluhan' => $keluhan !== '-' ? $keluhan : '',
                'ttv' => implode(', ', $ttv),
                'pemeriksaan' => $pemeriksaan !== '-' ? $pemeriksaan : '',
                'penilaian' => $penilaian !== '-' ? $penilaian : '',
                'teks_kondisi' => implode("\n", $parts),
            ];
        };

        $list = [];

        $cpptRanap = PemeriksaanRanap::with(['pegawai', 'petugas'])
            ->where('no_rawat', $noRawat)
            ->orderBy('tgl_perawatan', 'desc')
            ->orderBy('jam_rawat', 'desc')
            ->limit(30)
            ->get();

        foreach ($cpptRanap as $idx => $row) {
            $item = $formatRow($row, 'CPPT Ranap', 'ranap_' . $idx);
            if ($item) {
                $list[] = $item;
            }
        }

        $cpptRalan = PemeriksaanRalan::with(['pegawai', 'petugas'])
            ->where('no_rawat', $noRawat)
            ->orderBy('tgl_perawatan', 'desc')
            ->orderBy('jam_rawat', 'desc')
            ->limit(20)
            ->get();

        foreach ($cpptRalan as $idx => $row) {
            $item = $formatRow($row, 'CPPT Ralan/UGD', 'ralan_' . $idx);
            if ($item) {
                $list[] = $item;
            }
        }

        usort($list, function ($a, $b) {
            return strcmp($b['tgl_raw'], $a['tgl_raw']);
        });

        return array_values($list);
    }

    public function get(Request $request): JsonResponse
    {
        $query = $this->model->with(['details.masterKriteria', 'dokterPengaju', 'dokterPj', 'regPeriksa.pasien', 'petugas']);

        if ($request->id) {
            $data = $query->where('id', $request->id)->first();
        } elseif ($request->no_rawat) {
            $data = $query->where('no_rawat', $request->no_rawat)
                ->orderBy('tanggal', 'desc')
                ->orderBy('jam', 'desc')
                ->orderBy('id', 'desc')
                ->get();
        } else {
            $data = $query->orderBy('tanggal', 'desc')->limit(50)->get();
        }

        return response()->json($data);
    }

    public function tarikDataAwal(Request $request): JsonResponse
    {
        $noRawat = trim((string) $request->input('no_rawat', ''));
        if ($noRawat === '') {
            return response()->json(['message' => 'no_rawat wajib diisi.'], 422);
        }

        $reg = RegPeriksa::with([
            'pasien',
            'dokter',
            'poliklinik',
            'kamarInap' => function ($q) {
                $q->with('kamar.bangsal')->orderBy('tgl_masuk', 'desc')->orderBy('jam_masuk', 'desc');
            },
            'diagnosaPasien' => function ($q) {
                $q->with('penyakit')->orderBy('prioritas', 'asc');
            },
        ])->where('no_rawat', $noRawat)->first();

        $tglLahir = $reg->pasien->tgl_lahir ?? null;
        $ageInfo = self::resolveKategoriByAge($tglLahir, date('Y-m-d'));

        // Fokus form saat ini untuk ICU (NICU & PICU menyusul)
        $unitAktif = 'ICU';

        // 1. Daftar CPPT (Ranap + Ralan/UGD) untuk dipilih manual — default field kondisi pasien kosong
        $cpptList = self::buildCpptKondisiList($noRawat);
        $latestCppt = $cpptList[0] ?? null;
        $sumberKondisi = '';

        // 2. Diagnosis Medis: tarik prioritas dari Asesmen Medis (Ranap Kandungan / Ranap Anak / IGD)
        $diagnosaText = '';
        $sumberDiagnosis = '';

        $asmedKandungan = AsesmenMedisRanapKandungan::where('no_rawat', $noRawat)
            ->orderBy('tanggal', 'desc')
            ->first(['diagnosis', 'tanggal']);
        if ($asmedKandungan && trim((string) $asmedKandungan->diagnosis) !== '') {
            $diagnosaText = trim((string) $asmedKandungan->diagnosis);
            $sumberDiagnosis = 'Asesmen Medis Ranap Kandungan';
        }

        if ($diagnosaText === '') {
            $asmedAnak = AsesmenMedisAnak::where('no_rawat', $noRawat)
                ->orderBy('tanggal', 'desc')
                ->first(['diagnosis', 'tanggal']);
            if ($asmedAnak && trim((string) $asmedAnak->diagnosis) !== '') {
                $diagnosaText = trim((string) $asmedAnak->diagnosis);
                $sumberDiagnosis = 'Asesmen Medis Ranap';
            }
        }

        if ($diagnosaText === '') {
            $asmedIgd = AsesmenMedisIgd::where('no_rawat', $noRawat)
                ->orderBy('tanggal', 'desc')
                ->first(['diagnosis', 'tanggal']);
            if ($asmedIgd && trim((string) $asmedIgd->diagnosis) !== '') {
                $diagnosaText = trim((string) $asmedIgd->diagnosis);
                $sumberDiagnosis = 'Asesmen Medis IGD';
            }
        }

        // Fallback jika asesmen medis belum diisi: CPPT penilaian -> diagnosa ICD-10 -> kamar_inap.diagnosa_awal
        if ($diagnosaText === '' && $latestCppt && trim((string) ($latestCppt['penilaian'] ?? '')) !== '') {
            $diagnosaText = trim((string) $latestCppt['penilaian']);
            $sumberDiagnosis = trim(($latestCppt['sumber'] ?? 'CPPT') . ' (' . ($latestCppt['tgl_label'] ?? '') . ')');
        }
        if ($diagnosaText === '' && $reg) {
            if ($reg->diagnosaPasien && $reg->diagnosaPasien->count()) {
                $diagnosaText = $reg->diagnosaPasien->map(function ($d) {
                    return trim(($d->kd_penyakit ? $d->kd_penyakit . ' - ' : '') . ($d->penyakit->nm_penyakit ?? ''));
                })->filter()->implode('; ');
                if ($diagnosaText !== '') $sumberDiagnosis = 'Diagnosa ICD-10';
            }
            if ($diagnosaText === '' && $reg->kamarInap && $reg->kamarInap->count()) {
                $diagnosaText = trim((string) ($reg->kamarInap->first()->diagnosa_awal ?? ''));
                if ($diagnosaText !== '') $sumberDiagnosis = 'Diagnosa Awal Masuk Ranap';
            }
        }

        $kamar = $reg && $reg->kamarInap && $reg->kamarInap->count() ? $reg->kamarInap->first() : null;
        $pjDefault = self::resolveDefaultPjDokter($unitAktif);

        $pegawaiLogin = session()->get('pegawai');
        $isDokterLogin = !empty($pegawaiLogin->dokter);
        $kdPengajuDefault = $isDokterLogin
            ? ($pegawaiLogin->dokter->kd_dokter ?? ($pegawaiLogin->nik ?? ''))
            : ($reg->kd_dokter ?? '');

        return response()->json([
            'pasien' => [
                'no_rawat' => $reg->no_rawat ?? $noRawat,
                'no_rkm_medis' => $reg->no_rkm_medis ?? '-',
                'nm_pasien' => $reg->pasien->nm_pasien ?? '-',
                'tgl_lahir' => $tglLahir,
                'jk' => $reg->pasien->jk ?? '-',
                'alamat' => $reg->pasien->alamat ?? '-',
                'ruang_asal' => $kamar->kamar->bangsal->nm_bangsal ?? ($reg->poliklinik->nm_poli ?? '-'),
                'dpjp' => $reg->dokter->nm_dokter ?? '-',
                'kd_dpjp' => $reg->kd_dokter ?? '',
                'usia_label' => $ageInfo['usia_label'],
                'kategori_unit' => $unitAktif,
            ],
            'default_pj' => [
                'ICU' => self::resolveDefaultPjDokter('ICU'),
                'active' => $pjDefault,
            ],
            'cppt_kondisi_list' => $cpptList,
            'prefill' => [
                'tanggal' => date('Y-m-d'),
                'jam' => date('H:i'),
                'kategori_unit' => $unitAktif,
                'usia_saat_masuk' => $ageInfo['usia_label'],
                'kondisi_pasien' => '',
                'sumber_kondisi' => '',
                'diagnosis_medis' => $diagnosaText,
                'sumber_diagnosis' => $sumberDiagnosis,
                'kd_dokter_pengaju' => $kdPengajuDefault,
                'kd_dokter_pj' => $pjDefault['kd_dokter'],
                'nm_dokter_pj' => $pjDefault['nm_dokter'],
            ],
        ]);
    }

    public function simpan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => 'nullable|integer',
            'no_rawat' => 'required|string|max:20',
            'tanggal' => 'required|date',
            'jam' => 'nullable|string|max:10',
            'kategori_unit' => 'nullable|in:NICU,PICU,ICU',
            'usia_saat_masuk' => 'nullable|string|max:80',
            'kondisi_pasien' => 'nullable|string',
            'diagnosis_medis' => 'nullable|string',
            'kd_dokter_pengaju' => 'required|string|max:20',
            'prioritas' => 'required|integer|min:1',
            'kriteria_dipilih' => 'required|array|min:1',
            'kriteria_dipilih.*' => 'string|max:100',
            'keterangan' => 'nullable|string',
            'tanggal_persetujuan' => 'nullable|date',
            'jam_persetujuan' => 'nullable|string|max:10',
            'kd_dokter_pj' => 'required|string|max:20',
        ], [
            'kriteria_dipilih.required' => 'Minimal pilih 1 checklist kriteria masuk sesuai prioritas.',
            'kriteria_dipilih.min' => 'Minimal pilih 1 checklist kriteria masuk sesuai prioritas.',
            'kd_dokter_pengaju.required' => 'Dokter pengaju (DPJP / Dokter Jaga) wajib dipilih.',
            'kd_dokter_pj.required' => 'Dokter Penanggung Jawab ICU wajib dipilih.',
        ]);

        $unit = strtoupper((string) ($validated['kategori_unit'] ?: 'ICU'));
        $catalog = self::getPrioritasCatalog($unit);
        $prio = (int) $validated['prioritas'];

        if (!isset($catalog[$prio])) {
            return response()->json([
                'status' => 'error',
                'message' => "Prioritas {$prio} tidak terdaftar pada master kriteria {$unit}.",
            ], 422);
        }

        // Validasi checklist terhadap master kriteria aktif untuk unit & prioritas terpilih
        $prioItems = $catalog[$prio]['items'] ?? [];
        $prioMeta = $catalog[$prio]['items_meta'] ?? [];
        $allowedKeys = array_keys($prioItems);
        $filteredKriteria = array_values(array_unique(array_intersect($validated['kriteria_dipilih'], $allowedKeys)));
        if (empty($filteredKriteria)) {
            return response()->json([
                'status' => 'error',
                'message' => "Minimal pilih 1 checklist kriteria untuk Prioritas {$prio}.",
            ], 422);
        }

        $dokPengaju = Dokter::where('kd_dokter', $validated['kd_dokter_pengaju'])->first(['nm_dokter']);
        $dokPj = Dokter::where('kd_dokter', $validated['kd_dokter_pj'])->first(['nm_dokter']);

        $headerPayload = [
            'no_rawat' => $validated['no_rawat'],
            'tanggal' => $validated['tanggal'],
            'jam' => $validated['jam'] ?? null,
            'kategori_unit' => $unit,
            'usia_saat_masuk' => $validated['usia_saat_masuk'] ?? null,
            'kondisi_pasien' => $validated['kondisi_pasien'] ?? null,
            'diagnosis_medis' => $validated['diagnosis_medis'] ?? null,
            'kd_dokter_pengaju' => $validated['kd_dokter_pengaju'],
            'nm_dokter_pengaju' => $dokPengaju->nm_dokter ?? $validated['kd_dokter_pengaju'],
            'prioritas' => $prio,
            'keterangan' => $validated['keterangan'] ?? null,
            'tanggal_persetujuan' => $validated['tanggal_persetujuan'] ?: $validated['tanggal'],
            'jam_persetujuan' => $validated['jam_persetujuan'] ?: ($validated['jam'] ?? null),
            'kd_dokter_pj' => $validated['kd_dokter_pj'],
            'nm_dokter_pj' => $dokPj->nm_dokter ?? $validated['kd_dokter_pj'],
        ];

        // User pengisi selalu dari session login (tidak boleh diubah dari input client)
        $pegawaiLogin = session()->get('pegawai');
        $loginNik = trim((string) ($pegawaiLogin->nik ?? ''));
        $loginNama = trim((string) ($pegawaiLogin->nama ?? ''));

        try {
            $isUpdate = !empty($validated['id']);

            $record = DB::transaction(function () use ($isUpdate, $validated, $headerPayload, $filteredKriteria, $prioItems, $prioMeta, $loginNik, $loginNama) {
                if ($isUpdate) {
                    $record = $this->model->findOrFail($validated['id']);
                    if (empty($record->nip_petugas) && $loginNik !== '') {
                        $headerPayload['nip_petugas'] = $loginNik;
                    }
                    if (empty($record->nm_petugas) && $loginNama !== '') {
                        $headerPayload['nm_petugas'] = $loginNama;
                    }
                    $record->fill($headerPayload);
                    $record->save();
                } else {
                    $headerPayload['nip_petugas'] = $loginNik !== '' ? $loginNik : null;
                    $headerPayload['nm_petugas'] = $loginNama !== '' ? $loginNama : null;
                    $record = $this->model->create($headerPayload);
                }

                // Sinkronisasi relasional detail kriteria terpilih (AuditTrail otomatis tercatat per baris)
                $existingDetails = RsiaKriteriaMasukIcuDetail::where('kriteria_masuk_icu_id', $record->id)
                    ->get()
                    ->keyBy('kode_kriteria');

                // Hapus kriteria yang tidak lagi dicentang
                foreach ($existingDetails as $kode => $detailRow) {
                    if (!in_array($kode, $filteredKriteria, true)) {
                        $detailRow->delete();
                    }
                }

                // Tambah kriteria baru yang dicentang (beserta snapshot uraian)
                foreach ($filteredKriteria as $kode) {
                    if (!$existingDetails->has($kode)) {
                        RsiaKriteriaMasukIcuDetail::create([
                            'kriteria_masuk_icu_id' => $record->id,
                            'master_kriteria_id' => $prioMeta[$kode]['id'] ?? null,
                            'kode_kriteria' => $kode,
                            'uraian_kriteria' => $prioItems[$kode] ?? $kode,
                        ]);
                    }
                }

                return $record;
            });

            try {
                if ($isUpdate) {
                    $this->track->updateSql($this->model, ['no_rawat' => $record->no_rawat, 'kategori_unit' => $record->kategori_unit], ['id' => $record->id]);
                } else {
                    $this->track->insertSql($this->model, ['no_rawat' => $record->no_rawat, 'kategori_unit' => $record->kategori_unit]);
                }
            } catch (\Throwable $t) {
            }

            $pesan = $isUpdate
                ? "Berhasil memperbarui Kriteria Pasien Masuk {$record->kategori_unit}."
                : "Berhasil menyimpan Kriteria Pasien Masuk {$record->kategori_unit}.";

            return response()->json([
                'status' => 'success',
                'message' => $pesan,
                'data' => $record->load(['details.masterKriteria', 'dokterPengaju', 'dokterPj', 'petugas']),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Simpan pengaturan dinamis Dokter Default PJ ICU / PICU / NICU ke rsia_erm_settings.
     */
    public function simpanSettingPj(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'unit' => 'required|in:ICU,PICU,NICU',
            'kd_dokter' => 'required|string|max:20',
        ]);

        $unit = strtoupper($validated['unit']);
        $unitKey = strtolower($unit);
        $dok = Dokter::where('kd_dokter', $validated['kd_dokter'])->first(['kd_dokter', 'nm_dokter']);
        if (!$dok) {
            return response()->json(['status' => 'error', 'message' => 'Data dokter tidak ditemukan.'], 404);
        }

        RsiaErmSetting::setValue(
            "default_pj_{$unitKey}_kd_dokter",
            $dok->kd_dokter,
            "Default Dokter PJ {$unit}"
        );

        return response()->json([
            'status' => 'success',
            'message' => "Default Dokter PJ {$unit} berhasil diubah menjadi {$dok->nm_dokter}.",
            'data' => [
                'unit' => $unit,
                'kd_dokter' => $dok->kd_dokter,
                'nm_dokter' => $dok->nm_dokter,
            ],
        ]);
    }

    public function hapus(Request $request): JsonResponse
    {
        $request->validate(['id' => 'required|integer']);

        try {
            $record = $this->model->with(['petugas', 'details'])->findOrFail($request->id);

            // Hanya petugas / PPA yang mengisi permohonan yang diizinkan menghapus
            $pegawaiLogin = session()->get('pegawai');
            $loginNik = trim((string) ($pegawaiLogin->nik ?? ''));
            $ownerNik = trim((string) ($record->nip_petugas ?? ''));

            if ($loginNik === '' || $ownerNik === '' || $loginNik !== $ownerNik) {
                $ownerName = $record->nm_petugas ?: ($record->petugas->nama ?? ($ownerNik ?: 'pengisi awal'));
                return response()->json([
                    'status' => 'error',
                    'message' => "Akses ditolak: hanya petugas/PPA pengisi permohonan ({$ownerName}) yang dapat menghapus data ini.",
                ], 403);
            }

            DB::transaction(function () use ($record) {
                foreach ($record->details as $detail) {
                    $detail->delete();
                }
                $record->delete();
            });

            try {
                $this->track->deleteSql($this->model, ['id' => $request->id]);
            } catch (\Throwable $t) {
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Data Kriteria Pasien Masuk berhasil dihapus.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function print(Request $request)
    {
        $id = $request->id;
        $record = $this->model->with(['details.masterKriteria', 'dokterPengaju', 'dokterPj', 'regPeriksa.pasien', 'petugas'])
            ->findOrFail($id);

        $unit = $record->kategori_unit ?: 'ICU';
        $catalog = self::getPrioritasCatalog($unit);

        // Pastikan kriteria historis (jika suatu saat dinonaktifkan di master) tetap tampil di dokumen cetak
        $prioDipilih = (int) ($record->prioritas ?: 1);
        foreach ($record->details as $det) {
            if (isset($catalog[$prioDipilih]) && !isset($catalog[$prioDipilih]['items'][$det->kode_kriteria])) {
                $catalog[$prioDipilih]['items'][$det->kode_kriteria] = $det->uraian_kriteria;
            }
        }

        $pdf = Pdf::loadView('content.print.kriteria_masuk_icu', [
            'data' => $record,
            'catalog' => $catalog,
        ])->setPaper('a4', 'portrait');

        $noRm = $record->regPeriksa->no_rkm_medis ?? 'RM';
        $filename = "RM4P1_Kriteria_Masuk_{$unit}_{$noRm}_{$record->id}.pdf";

        return $pdf->stream($filename);
    }
}
