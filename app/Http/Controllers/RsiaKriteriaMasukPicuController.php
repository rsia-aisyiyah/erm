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
use App\Models\RsiaKriteriaMasukPicu;
use App\Models\RsiaKriteriaMasukPicuDetail;
use App\Models\RsiaMasterKriteriaPicu;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RsiaKriteriaMasukPicuController extends Controller
{
    public const KESIMPULAN_OPTIONS = [
        'Prioritas 1',
        'Prioritas 2',
        'Prioritas 3',
        'Prioritas 4',
        'Tidak Indikasi Masuk',
    ];

    protected $model;
    protected $track;

    public function __construct(RsiaKriteriaMasukPicu $model)
    {
        $this->model = $model;
        $this->track = new TrackerSqlController();
    }

    /**
     * Katalog Checklist Pasien Masuk PICU (RM 4P2) dari master relasional rsia_master_kriteria_picu
     * dengan fallback statis resmi RM 4P2 bila tabel belum dimigrasi.
     */
    public static function getCatalog(): array
    {
        $items = [];

        try {
            if (Schema::hasTable('rsia_master_kriteria_picu')) {
                $rows = RsiaMasterKriteriaPicu::active()->ordered()->get();
                if ($rows->isNotEmpty()) {
                    foreach ($rows as $row) {
                        $items[] = [
                            'id' => $row->id,
                            'kelompok' => strtoupper((string) $row->kelompok),
                            'sub_kelompok' => strtoupper((string) $row->sub_kelompok),
                            'kode_kriteria' => $row->kode_kriteria,
                            'uraian_kriteria' => $row->uraian_kriteria,
                            'keterangan_tambahan' => $row->keterangan_tambahan,
                            'urutan' => (int) $row->urutan,
                        ];
                    }
                }
            }
        } catch (\Throwable $e) {
            // Fallback ke katalog bawaan RM 4P2
        }

        if (empty($items)) {
            $items = self::getFallbackItems();
        }

        $mayor = [];
        $minorGroups = [
            'JALAN NAFAS' => [],
            'PERNAFASAN' => [],
            'SIRKULASI' => [],
            'KRITERIA LAIN' => [],
        ];
        $flat = [];

        foreach ($items as $item) {
            $flat[$item['kode_kriteria']] = $item;
            if ($item['kelompok'] === 'MAYOR') {
                $mayor[] = $item;
            } else {
                $sub = $item['sub_kelompok'] ?: 'KRITERIA LAIN';
                if (!isset($minorGroups[$sub])) {
                    $minorGroups[$sub] = [];
                }
                $minorGroups[$sub][] = $item;
            }
        }

        return [
            'mayor' => $mayor,
            'minor_groups' => $minorGroups,
            'flat' => $flat,
        ];
    }

    /**
     * Katalog bawaan resmi RM 4P2 RSIA Aisyiyah Pekajangan (fallback).
     */
    public static function getFallbackItems(): array
    {
        return [
            // A. KRITERIA MAYOR
            [
                'id' => null,
                'kelompok' => 'MAYOR',
                'sub_kelompok' => 'KRITERIA MAYOR',
                'kode_kriteria' => 'picu_mayor_ventilasi_mekanik',
                'uraian_kriteria' => 'Memerlukan dukungan ventilasi mekanik invasive',
                'keterangan_tambahan' => null,
                'urutan' => 1,
            ],
            [
                'id' => null,
                'kelompok' => 'MAYOR',
                'sub_kelompok' => 'KRITERIA MAYOR',
                'kode_kriteria' => 'picu_mayor_paska_tindakan',
                'uraian_kriteria' => 'Paska Tindakan : Intrakranial, open thorak, instrument spinal, laring, trakea, bronkus, laparatomi, transplantasi organ, multiple trauma',
                'keterangan_tambahan' => null,
                'urutan' => 2,
            ],

            // B. KRITERIA MINOR — JALAN NAFAS
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'JALAN NAFAS',
                'kode_kriteria' => 'picu_minor_jn_ketidakstabilan',
                'uraian_kriteria' => 'Ketidakstabilan jalan nafas dengan menggunakan naso/oropharingeal airway',
                'keterangan_tambahan' => null,
                'urutan' => 1,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'JALAN NAFAS',
                'kode_kriteria' => 'picu_minor_jn_buatan',
                'uraian_kriteria' => 'Memerlukan jalan nafas buatan',
                'keterangan_tambahan' => null,
                'urutan' => 2,
            ],

            // B. KRITERIA MINOR — PERNAFASAN
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'PERNAFASAN',
                'kode_kriteria' => 'picu_minor_nafas_laju',
                'uraian_kriteria' => 'Peningkatan laju nafas >60 x/ mnt',
                'keterangan_tambahan' => null,
                'urutan' => 3,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'PERNAFASAN',
                'kode_kriteria' => 'picu_minor_nafas_apneu',
                'uraian_kriteria' => 'Bradipneu atau Apneu yang tidak kembali spontan',
                'keterangan_tambahan' => null,
                'urutan' => 4,
            ],

            // B. KRITERIA MINOR — SIRKULASI
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'SIRKULASI',
                'kode_kriteria' => 'picu_minor_sirk_nadi',
                'uraian_kriteria' => 'Peningkatan atau penurunan denyut jantung dengan pulsasi lemah',
                'keterangan_tambahan' => 'Usia 1 bulan - 8 tahun: Nadi >180 kali/menit; Usia >8 tahun: Nadi >160 kali/menit. Disertai capillary refill time >3 detik, produksi urine <0,5 ml/KgBB/jam, tekanan darah sistolik < persentil 5 sesuai usia atau < 2 SD.',
                'urutan' => 5,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'SIRKULASI',
                'kode_kriteria' => 'picu_minor_sirk_syok',
                'uraian_kriteria' => 'Syok refrakter cairan dengan kebutuhan obat vaso aktif/inotropik',
                'keterangan_tambahan' => null,
                'urutan' => 6,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'SIRKULASI',
                'kode_kriteria' => 'picu_minor_sirk_irama',
                'uraian_kriteria' => 'Gangguan irama jantung yang mengancam nyawa',
                'keterangan_tambahan' => null,
                'urutan' => 7,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'SIRKULASI',
                'kode_kriteria' => 'picu_minor_sirk_hipertensi',
                'uraian_kriteria' => 'Tekanan darah 50% diatas persentil 95 (kurang dari 6 tahun) atau diatas 180/120 mmHg (diatas 6 tahun)',
                'keterangan_tambahan' => null,
                'urutan' => 8,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'SIRKULASI',
                'kode_kriteria' => 'picu_minor_sirk_dehidrasi',
                'uraian_kriteria' => 'Dehidrasi berat > 15%',
                'keterangan_tambahan' => null,
                'urutan' => 9,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'SIRKULASI',
                'kode_kriteria' => 'picu_minor_sirk_perdarahan',
                'uraian_kriteria' => 'Perdarahan 20-30% EBV',
                'keterangan_tambahan' => null,
                'urutan' => 10,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'SIRKULASI',
                'kode_kriteria' => 'picu_minor_sirk_pasca_rjp',
                'uraian_kriteria' => 'Pasca resusitasi jantung paru',
                'keterangan_tambahan' => null,
                'urutan' => 11,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'SIRKULASI',
                'kode_kriteria' => 'picu_minor_sirk_monitoring',
                'uraian_kriteria' => 'Memerlukan monitoring tekanan arteri, vena sentral atau arteri pulmonalis',
                'keterangan_tambahan' => null,
                'urutan' => 12,
            ],

            // B. KRITERIA MINOR — KRITERIA LAIN
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_sgot',
                'uraian_kriteria' => 'SGOT DAN SGPT > 2000, Bilirubine direk >17 gr/dL, waktu protombin >40 detik',
                'keterangan_tambahan' => null,
                'urutan' => 13,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_lfg',
                'uraian_kriteria' => 'LFG <25 gr/dL',
                'keterangan_tambahan' => null,
                'urutan' => 14,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_ph',
                'uraian_kriteria' => 'PH darah kurang dari <7,1 atau >7,7',
                'keterangan_tambahan' => null,
                'urutan' => 15,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_elektrolit',
                'uraian_kriteria' => 'Gangguan elektrolit',
                'keterangan_tambahan' => "Hiperkalemia, Kalium darah > 7 mmol/L\nHipokalemia: Kalium darah < 2 mmol/L\nHipernatremia : natrium darah >170 mmol/L\nHiponatremia, kadar natrium darah <110 mmol/L",
                'urutan' => 16,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_epilepsy',
                'uraian_kriteria' => 'Status epilepsy / konvulsi yang refrakter dengan pemberian lebih dari 2 macam obat anti kejang intravena',
                'keterangan_tambahan' => null,
                'urutan' => 17,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_hipoglikemia',
                'uraian_kriteria' => 'Hipoglikemia <40 mg/dl',
                'keterangan_tambahan' => null,
                'urutan' => 18,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_hiperglikemia',
                'uraian_kriteria' => 'Hiperglikemia > 300 mg/dl',
                'keterangan_tambahan' => null,
                'urutan' => 19,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_hormonal',
                'uraian_kriteria' => 'Gangguan hormonal melibatkan gangguan fungsi kardio-respirasi',
                'keterangan_tambahan' => null,
                'urutan' => 20,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_pericarditis',
                'uraian_kriteria' => 'Pericarditis / efusi perikardio',
                'keterangan_tambahan' => null,
                'urutan' => 21,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_udeme_pulmo',
                'uraian_kriteria' => 'Udeme pulmo yang tidak responsive dengan pemberian diuretic',
                'keterangan_tambahan' => null,
                'urutan' => 22,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_keracunan',
                'uraian_kriteria' => 'Keracunan atau overdosis obat',
                'keterangan_tambahan' => null,
                'urutan' => 23,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_suhu',
                'uraian_kriteria' => 'Suhu lebih dari 41°C',
                'keterangan_tambahan' => null,
                'urutan' => 24,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_hb',
                'uraian_kriteria' => 'Kadar Hb ≤ 3 gr/dl atau 4-6 gr/dl dengan gangguan kardiorespirasi',
                'keterangan_tambahan' => null,
                'urutan' => 25,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_endoskopi',
                'uraian_kriteria' => 'Paska endoskopi darurat',
                'keterangan_tambahan' => null,
                'urutan' => 26,
            ],
            [
                'id' => null,
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_transfusi',
                'uraian_kriteria' => 'Transfusi tukar atau plasma feresis atau leukoferesis dengan kondisi klinnis tidak stabil',
                'keterangan_tambahan' => null,
                'urutan' => 27,
            ],
        ];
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
        $ageInfo = RsiaKriteriaMasukIcuController::resolveKategoriByAge($tglLahir, date('Y-m-d'));

        // 1. Kondisi Pasien: ditarik dari CPPT terakhir (Ranap terbaru, fallback CPPT Ralan/UGD terbaru)
        $sumberKondisi = '';
        $cppt = PemeriksaanRanap::where('no_rawat', $noRawat)
            ->orderBy('tgl_perawatan', 'desc')
            ->orderBy('jam_rawat', 'desc')
            ->first();

        if ($cppt) {
            $tglCppt = !empty($cppt->tgl_perawatan) ? date('d-m-Y', strtotime($cppt->tgl_perawatan)) : '';
            $jamCppt = !empty($cppt->jam_rawat) ? substr((string) $cppt->jam_rawat, 0, 5) : '';
            $sumberKondisi = trim("CPPT Ranap ({$tglCppt} {$jamCppt})");
        } else {
            $cppt = PemeriksaanRalan::where('no_rawat', $noRawat)
                ->orderBy('tgl_perawatan', 'desc')
                ->orderBy('jam_rawat', 'desc')
                ->first();
            if ($cppt) {
                $tglCppt = !empty($cppt->tgl_perawatan) ? date('d-m-Y', strtotime($cppt->tgl_perawatan)) : '';
                $jamCppt = !empty($cppt->jam_rawat) ? substr((string) $cppt->jam_rawat, 0, 5) : '';
                $sumberKondisi = trim("CPPT Ralan/UGD ({$tglCppt} {$jamCppt})");
            }
        }

        $kondisiParts = [];
        if ($cppt) {
            if (!empty($cppt->keluhan)) $kondisiParts[] = 'Keluhan (S): ' . trim($cppt->keluhan);
            $ttv = [];
            if (!empty($cppt->kesadaran)) $ttv[] = 'Kesadaran ' . trim($cppt->kesadaran);
            if (!empty($cppt->tensi)) $ttv[] = 'TD ' . $cppt->tensi . ' mmHg';
            if (!empty($cppt->nadi)) $ttv[] = 'N ' . $cppt->nadi . ' x/m';
            if (!empty($cppt->respirasi)) $ttv[] = 'RR ' . $cppt->respirasi . ' x/m';
            if (!empty($cppt->suhu_tubuh)) $ttv[] = 'S ' . $cppt->suhu_tubuh . ' °C';
            if (!empty($cppt->spo2)) $ttv[] = 'SpO2 ' . $cppt->spo2 . '%';
            if (!empty($cppt->gcs)) $ttv[] = 'GCS ' . $cppt->gcs;
            if (!empty($cppt->o2)) $ttv[] = 'O2 ' . $cppt->o2;
            if (!empty($ttv)) $kondisiParts[] = 'TTV: ' . implode(', ', $ttv);
            if (!empty($cppt->pemeriksaan)) $kondisiParts[] = 'Pemeriksaan (O): ' . trim($cppt->pemeriksaan);
            if (!empty($cppt->penilaian)) $kondisiParts[] = 'Asesmen/Penilaian (A): ' . trim($cppt->penilaian);
        }

        // 2. Diagnosis Medis: ditarik dari pemeriksaan / asesmen (prioritas Asesmen Medis Anak -> IGD -> Kandungan -> CPPT Penilaian -> ICD-10 -> Diagnosa Awal)
        $diagnosaText = '';
        $sumberDiagnosis = '';

        $asmedAnak = AsesmenMedisAnak::where('no_rawat', $noRawat)
            ->orderBy('tanggal', 'desc')
            ->first(['diagnosis', 'tanggal']);
        if ($asmedAnak && trim((string) $asmedAnak->diagnosis) !== '') {
            $diagnosaText = trim((string) $asmedAnak->diagnosis);
            $sumberDiagnosis = 'Asesmen Medis Ranap Anak';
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

        if ($diagnosaText === '') {
            $asmedKandungan = AsesmenMedisRanapKandungan::where('no_rawat', $noRawat)
                ->orderBy('tanggal', 'desc')
                ->first(['diagnosis', 'tanggal']);
            if ($asmedKandungan && trim((string) $asmedKandungan->diagnosis) !== '') {
                $diagnosaText = trim((string) $asmedKandungan->diagnosis);
                $sumberDiagnosis = 'Asesmen Medis Ranap Kandungan';
            }
        }

        if ($diagnosaText === '' && $cppt && trim((string) ($cppt->penilaian ?? '')) !== '') {
            $diagnosaText = trim((string) $cppt->penilaian);
            $sumberDiagnosis = $sumberKondisi ? "Pemeriksaan {$sumberKondisi}" : 'Pemeriksaan / CPPT';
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
        $pjDefault = RsiaKriteriaMasukIcuController::resolveDefaultPjDokter('PICU');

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
                'rekomendasi_unit_usia' => $ageInfo['kategori'],
            ],
            'default_pj' => $pjDefault,
            'prefill' => [
                'tanggal' => date('Y-m-d'),
                'jam' => date('H:i'),
                'usia_saat_masuk' => $ageInfo['usia_label'],
                'kondisi_pasien' => implode("\n", $kondisiParts),
                'sumber_kondisi' => $sumberKondisi,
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
        $kesimpulanAllowed = implode(',', self::KESIMPULAN_OPTIONS);

        $validated = $request->validate([
            'id' => 'nullable|integer',
            'no_rawat' => 'required|string|max:20',
            'tanggal' => 'required|date',
            'jam' => 'nullable|string|max:10',
            'usia_saat_masuk' => 'nullable|string|max:80',
            'kondisi_pasien' => 'nullable|string',
            'diagnosis_medis' => 'nullable|string',
            'kd_dokter_pengaju' => 'required|string|max:20',
            'kriteria_dipilih' => 'nullable|array',
            'kriteria_dipilih.*' => 'string|max:100',
            'kesimpulan_prioritas' => "required|string|in:{$kesimpulanAllowed}",
            'keterangan' => 'nullable|string',
            'tanggal_persetujuan' => 'nullable|date',
            'jam_persetujuan' => 'nullable|string|max:10',
            'kd_dokter_pj' => 'required|string|max:20',
        ], [
            'kd_dokter_pengaju.required' => 'Dokter pengaju (DPJP / Dokter Jaga) wajib dipilih.',
            'kesimpulan_prioritas.required' => 'Kesimpulan prioritas pasien masuk wajib dipilih.',
            'kd_dokter_pj.required' => 'DPJP Intensif / Dokter Penanggung Jawab PICU wajib dipilih.',
        ]);

        $catalog = self::getCatalog();
        $flatCatalog = $catalog['flat'] ?? [];
        $allowedKeys = array_keys($flatCatalog);

        $rawKriteria = is_array($validated['kriteria_dipilih'] ?? null) ? $validated['kriteria_dipilih'] : [];
        $filteredKriteria = array_values(array_unique(array_intersect($rawKriteria, $allowedKeys)));

        $kesimpulan = $validated['kesimpulan_prioritas'];
        if ($kesimpulan !== 'Tidak Indikasi Masuk' && empty($filteredKriteria)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Minimal pilih 1 checklist kriteria (Mayor / Minor) sebelum menyimpan, kecuali jika kesimpulan "Tidak Indikasi Masuk".',
            ], 422);
        }

        // Hitung otomatis Kriteria Mayor, Minor, dan pemenuhan indikasi (1 Mayor atau >= 3 Minor)
        $jumlahMayor = 0;
        $jumlahMinor = 0;
        foreach ($filteredKriteria as $kode) {
            $meta = $flatCatalog[$kode] ?? null;
            if ($meta && ($meta['kelompok'] ?? '') === 'MAYOR') {
                $jumlahMayor++;
            } else {
                $jumlahMinor++;
            }
        }
        $memenuhiIndikasi = ($jumlahMayor >= 1) || ($jumlahMinor >= 3);

        $dokPengaju = Dokter::where('kd_dokter', $validated['kd_dokter_pengaju'])->first(['nm_dokter']);
        $dokPj = Dokter::where('kd_dokter', $validated['kd_dokter_pj'])->first(['nm_dokter']);

        $headerPayload = [
            'no_rawat' => $validated['no_rawat'],
            'tanggal' => $validated['tanggal'],
            'jam' => $validated['jam'] ?? null,
            'usia_saat_masuk' => $validated['usia_saat_masuk'] ?? null,
            'kondisi_pasien' => $validated['kondisi_pasien'] ?? null,
            'diagnosis_medis' => $validated['diagnosis_medis'] ?? null,
            'kd_dokter_pengaju' => $validated['kd_dokter_pengaju'],
            'nm_dokter_pengaju' => $dokPengaju->nm_dokter ?? $validated['kd_dokter_pengaju'],
            'jumlah_mayor' => $jumlahMayor,
            'jumlah_minor' => $jumlahMinor,
            'memenuhi_indikasi' => $memenuhiIndikasi,
            'kesimpulan_prioritas' => $kesimpulan,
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

            $record = DB::transaction(function () use ($isUpdate, $validated, $headerPayload, $filteredKriteria, $flatCatalog, $loginNik, $loginNama) {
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
                $existingDetails = RsiaKriteriaMasukPicuDetail::where('kriteria_masuk_picu_id', $record->id)
                    ->get()
                    ->keyBy('kode_kriteria');

                foreach ($existingDetails as $kode => $detailRow) {
                    if (!in_array($kode, $filteredKriteria, true)) {
                        $detailRow->setRelation('header', $record);
                        $detailRow->delete();
                    }
                }

                foreach ($filteredKriteria as $kode) {
                    if (!$existingDetails->has($kode)) {
                        $meta = $flatCatalog[$kode] ?? [];
                        RsiaKriteriaMasukPicuDetail::create([
                            'kriteria_masuk_picu_id' => $record->id,
                            'master_kriteria_id' => $meta['id'] ?? null,
                            'kelompok' => $meta['kelompok'] ?? 'MINOR',
                            'sub_kelompok' => $meta['sub_kelompok'] ?? null,
                            'kode_kriteria' => $kode,
                            'uraian_kriteria' => $meta['uraian_kriteria'] ?? $kode,
                        ]);
                    }
                }

                return $record;
            });

            try {
                if ($isUpdate) {
                    $this->track->updateSql($this->model, ['no_rawat' => $record->no_rawat, 'kesimpulan_prioritas' => $record->kesimpulan_prioritas], ['id' => $record->id]);
                } else {
                    $this->track->insertSql($this->model, ['no_rawat' => $record->no_rawat, 'kesimpulan_prioritas' => $record->kesimpulan_prioritas]);
                }
            } catch (\Throwable $t) {
            }

            $pesan = $isUpdate
                ? 'Berhasil memperbarui Checklist Pasien Masuk PICU (RM 4P2).'
                : 'Berhasil menyimpan Checklist Pasien Masuk PICU (RM 4P2).';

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
     * Simpan pengaturan dinamis Dokter Default PJ PICU ke rsia_erm_settings.
     */
    public function simpanSettingPj(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kd_dokter' => 'required|string|max:20',
        ]);

        $dok = Dokter::where('kd_dokter', $validated['kd_dokter'])->first(['kd_dokter', 'nm_dokter']);
        if (!$dok) {
            return response()->json(['status' => 'error', 'message' => 'Data dokter tidak ditemukan.'], 404);
        }

        RsiaErmSetting::setValue(
            'default_pj_picu_kd_dokter',
            $dok->kd_dokter,
            'Default Dokter PJ PICU'
        );

        return response()->json([
            'status' => 'success',
            'message' => "Default Dokter PJ PICU berhasil diubah menjadi {$dok->nm_dokter}.",
            'data' => [
                'unit' => 'PICU',
                'kd_dokter' => $dok->kd_dokter,
                'nm_dokter' => $dok->nm_dokter,
            ],
        ]);
    }

    public function hapus(Request $request): JsonResponse
    {
        $request->validate(['id' => 'required|integer']);

        try {
            $record = $this->model->with(['petugas', 'details', 'regPeriksa'])->findOrFail($request->id);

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
                    $detail->setRelation('header', $record);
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
                'message' => 'Data Checklist Pasien Masuk PICU berhasil dihapus.',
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

        $catalog = self::getCatalog();

        // Pastikan kriteria historis (jika suatu saat dinonaktifkan di master) tetap tampil pada dokumen cetak
        $flat = $catalog['flat'] ?? [];
        foreach ($record->details as $det) {
            if (!isset($flat[$det->kode_kriteria])) {
                $legacyItem = [
                    'id' => $det->master_kriteria_id,
                    'kelompok' => strtoupper((string) ($det->kelompok ?: 'MINOR')),
                    'sub_kelompok' => strtoupper((string) ($det->sub_kelompok ?: 'KRITERIA LAIN')),
                    'kode_kriteria' => $det->kode_kriteria,
                    'uraian_kriteria' => $det->uraian_kriteria,
                    'keterangan_tambahan' => null,
                    'urutan' => 999,
                ];
                if ($legacyItem['kelompok'] === 'MAYOR') {
                    $catalog['mayor'][] = $legacyItem;
                } else {
                    $sub = $legacyItem['sub_kelompok'] ?: 'KRITERIA LAIN';
                    $catalog['minor_groups'][$sub][] = $legacyItem;
                }
            }
        }

        $pdf = Pdf::loadView('content.print.kriteria_masuk_picu', [
            'data' => $record,
            'catalog' => $catalog,
            'kesimpulanOptions' => self::KESIMPULAN_OPTIONS,
        ])->setPaper('a4', 'portrait');

        $noRm = $record->regPeriksa->no_rkm_medis ?? 'RM';
        $filename = "RM4P2_Checklist_Masuk_PICU_{$noRm}_{$record->id}.pdf";

        return $pdf->stream($filename);
    }
}
