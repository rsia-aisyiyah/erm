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
use App\Models\RsiaKriteriaMasukNicu;
use App\Models\RsiaKriteriaMasukNicuDetail;
use App\Models\RsiaMasterKriteriaNicu;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RsiaKriteriaMasukNicuController extends Controller
{
    protected $model;
    protected $track;

    public function __construct(RsiaKriteriaMasukNicu $model)
    {
        $this->model = $model;
        $this->track = new TrackerSqlController();
    }

    /**
     * Katalog Checklist Pasien Masuk NICU (RM 4P3) dari master relasional rsia_master_kriteria_nicu
     * dengan fallback statis resmi RM 4P3 bila tabel belum dimigrasi.
     */
    public static function getCatalog(): array
    {
        $items = [];

        try {
            if (Schema::hasTable('rsia_master_kriteria_nicu')) {
                $rows = RsiaMasterKriteriaNicu::active()->ordered()->get();
                if ($rows->isNotEmpty()) {
                    foreach ($rows as $row) {
                        $items[] = [
                            'id' => $row->id,
                            'kelompok' => strtoupper((string) $row->kelompok),
                            'kolom' => (int) ($row->kolom ?: 1),
                            'kode_kriteria' => $row->kode_kriteria,
                            'uraian_kriteria' => $row->uraian_kriteria,
                            'urutan' => (int) $row->urutan,
                        ];
                    }
                }
            }
        } catch (\Throwable $e) {
            // Fallback ke katalog bawaan RM 4P3
        }

        if (empty($items)) {
            $items = self::getFallbackItems();
        }

        $columns = [
            1 => [
                'KESADARAN' => [],
                'AIRWAY' => [],
                'BREATHING' => [],
            ],
            2 => [
                'CIRCULATION' => [],
                'PEMERIKSAAN PENUNJANG' => [],
            ],
            3 => [
                'KRITERIA LAIN' => [],
            ],
        ];
        $flat = [];

        foreach ($items as $item) {
            $flat[$item['kode_kriteria']] = $item;
            $col = in_array($item['kolom'], [1, 2, 3], true) ? $item['kolom'] : 3;
            $grp = $item['kelompok'] ?: 'KRITERIA LAIN';
            if (!isset($columns[$col][$grp])) {
                $columns[$col][$grp] = [];
            }
            $columns[$col][$grp][] = $item;
        }

        return [
            'columns' => $columns,
            'flat' => $flat,
        ];
    }

    /**
     * Katalog bawaan resmi RM 4P3 RSIA Aisyiyah Pekajangan (fallback).
     */
    public static function getFallbackItems(): array
    {
        return [
            // KOLOM 1 — KESADARAN
            [
                'id' => null,
                'kelompok' => 'KESADARAN',
                'kolom' => 1,
                'kode_kriteria' => 'nicu_kesadaran_s_lt_4',
                'uraian_kriteria' => 'S kurang dari 4',
                'urutan' => 1,
            ],
            [
                'id' => null,
                'kelompok' => 'KESADARAN',
                'kolom' => 1,
                'kode_kriteria' => 'nicu_kesadaran_konvulsivus',
                'uraian_kriteria' => 'Status konvulsivus',
                'urutan' => 2,
            ],
            [
                'id' => null,
                'kelompok' => 'KESADARAN',
                'kolom' => 1,
                'kode_kriteria' => 'nicu_kesadaran_nyeri_gt_4',
                'uraian_kriteria' => 'Skor nyeri >4',
                'urutan' => 3,
            ],

            // KOLOM 1 — AIRWAY
            [
                'id' => null,
                'kelompok' => 'AIRWAY',
                'kolom' => 1,
                'kode_kriteria' => 'nicu_airway_sumbatan',
                'uraian_kriteria' => 'Sumbatan di jalan nafas (grunting atau merintih)',
                'urutan' => 4,
            ],

            // KOLOM 1 — BREATHING
            [
                'id' => null,
                'kelompok' => 'BREATHING',
                'kolom' => 1,
                'kode_kriteria' => 'nicu_breathing_downe_gt_6',
                'uraian_kriteria' => 'Skor downe lebih dari 6',
                'urutan' => 5,
            ],
            [
                'id' => null,
                'kelompok' => 'BREATHING',
                'kolom' => 1,
                'kode_kriteria' => 'nicu_breathing_spo2_lt_88',
                'uraian_kriteria' => 'SpO2 <88%',
                'urutan' => 6,
            ],

            // KOLOM 2 — CIRCULATION
            [
                'id' => null,
                'kelompok' => 'CIRCULATION',
                'kolom' => 2,
                'kode_kriteria' => 'nicu_circ_hr',
                'uraian_kriteria' => 'HR >180 atau <80 x/ menit',
                'urutan' => 7,
            ],
            [
                'id' => null,
                'kelompok' => 'CIRCULATION',
                'kolom' => 2,
                'kode_kriteria' => 'nicu_circ_suhu',
                'uraian_kriteria' => 'Suhu <35,9°C',
                'urutan' => 8,
            ],
            [
                'id' => null,
                'kelompok' => 'CIRCULATION',
                'kolom' => 2,
                'kode_kriteria' => 'nicu_circ_crt',
                'uraian_kriteria' => 'CRT >3 detik',
                'urutan' => 9,
            ],
            [
                'id' => null,
                'kelompok' => 'CIRCULATION',
                'kolom' => 2,
                'kode_kriteria' => 'nicu_circ_urine',
                'uraian_kriteria' => 'Produksi Urine <0,5 ml/kg/jam',
                'urutan' => 10,
            ],

            // KOLOM 2 — PEMERIKSAAN PENUNJANG
            [
                'id' => null,
                'kelompok' => 'PEMERIKSAAN PENUNJANG',
                'kolom' => 2,
                'kode_kriteria' => 'nicu_penunjang_po2',
                'uraian_kriteria' => 'PO2 <60',
                'urutan' => 11,
            ],
            [
                'id' => null,
                'kelompok' => 'PEMERIKSAAN PENUNJANG',
                'kolom' => 2,
                'kode_kriteria' => 'nicu_penunjang_pco2',
                'uraian_kriteria' => 'PCO2 >50',
                'urutan' => 12,
            ],
            [
                'id' => null,
                'kelompok' => 'PEMERIKSAAN PENUNJANG',
                'kolom' => 2,
                'kode_kriteria' => 'nicu_penunjang_be',
                'uraian_kriteria' => 'BE <-3',
                'urutan' => 13,
            ],
            [
                'id' => null,
                'kelompok' => 'PEMERIKSAAN PENUNJANG',
                'kolom' => 2,
                'kode_kriteria' => 'nicu_penunjang_gds',
                'uraian_kriteria' => 'GDS <15 mg/dl',
                'urutan' => 14,
            ],

            // KOLOM 3 — KRITERIA LAIN
            [
                'id' => null,
                'kelompok' => 'KRITERIA LAIN',
                'kolom' => 3,
                'kode_kriteria' => 'nicu_lain_pasca_op',
                'uraian_kriteria' => 'Pasca operasi mayor (post operasi laparotomy, open trakotomi, intracranial, Instrumentasi ; spinal trakea, bronkus, transplantasi organ; trauma multiple, tindakan operasi dengan faktor komorbid seperti penyakit jantung bawaan)',
                'urutan' => 15,
            ],
            [
                'id' => null,
                'kelompok' => 'KRITERIA LAIN',
                'kolom' => 3,
                'kode_kriteria' => 'nicu_lain_bb_lahir',
                'uraian_kriteria' => 'Berat lahir < 1500 gram',
                'urutan' => 16,
            ],
            [
                'id' => null,
                'kelompok' => 'KRITERIA LAIN',
                'kolom' => 3,
                'kode_kriteria' => 'nicu_lain_umur_kehamilan',
                'uraian_kriteria' => 'Umur kehamilan < 32 minggu',
                'urutan' => 17,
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

        // 2. Diagnosis Medis: ditarik dari pemeriksaan / asesmen (prioritas Asesmen Medis Anak/Neonatus -> IGD -> Kandungan -> CPPT Penilaian -> ICD-10 -> Diagnosa Awal)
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
        $pjDefault = RsiaKriteriaMasukIcuController::resolveDefaultPjDokter('NICU');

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
        $validated = $request->validate([
            'id' => 'nullable|integer',
            'no_rawat' => 'required|string|max:20',
            'tanggal' => 'required|date',
            'jam' => 'nullable|string|max:10',
            'usia_saat_masuk' => 'nullable|string|max:80',
            'kondisi_pasien' => 'nullable|string',
            'diagnosis_medis' => 'nullable|string',
            'kd_dokter_pengaju' => 'required|string|max:20',
            'kriteria_dipilih' => 'required|array|min:1',
            'kriteria_dipilih.*' => 'string|max:100',
            'keterangan' => 'nullable|string',
            'tanggal_persetujuan' => 'nullable|date',
            'jam_persetujuan' => 'nullable|string|max:10',
            'kd_dokter_pj' => 'required|string|max:20',
        ], [
            'kriteria_dipilih.required' => 'Minimal pilih 1 checklist kriteria masuk NICU sebelum menyimpan.',
            'kriteria_dipilih.min' => 'Minimal pilih 1 checklist kriteria masuk NICU sebelum menyimpan.',
            'kd_dokter_pengaju.required' => 'Dokter pengaju (DPJP / Dokter Jaga) wajib dipilih.',
            'kd_dokter_pj.required' => 'DPJP Intensif / Dokter Penanggung Jawab NICU wajib dipilih.',
        ]);

        $catalog = self::getCatalog();
        $flatCatalog = $catalog['flat'] ?? [];
        $allowedKeys = array_keys($flatCatalog);

        $filteredKriteria = array_values(array_unique(array_intersect($validated['kriteria_dipilih'], $allowedKeys)));
        if (empty($filteredKriteria)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Minimal pilih 1 checklist kriteria masuk NICU yang valid.',
            ], 422);
        }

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
            'jumlah_kriteria' => count($filteredKriteria),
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
                $existingDetails = RsiaKriteriaMasukNicuDetail::where('kriteria_masuk_nicu_id', $record->id)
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
                        RsiaKriteriaMasukNicuDetail::create([
                            'kriteria_masuk_nicu_id' => $record->id,
                            'master_kriteria_id' => $meta['id'] ?? null,
                            'kelompok' => $meta['kelompok'] ?? 'KRITERIA LAIN',
                            'kode_kriteria' => $kode,
                            'uraian_kriteria' => $meta['uraian_kriteria'] ?? $kode,
                        ]);
                    }
                }

                return $record;
            });

            try {
                if ($isUpdate) {
                    $this->track->updateSql($this->model, ['no_rawat' => $record->no_rawat, 'jumlah_kriteria' => $record->jumlah_kriteria], ['id' => $record->id]);
                } else {
                    $this->track->insertSql($this->model, ['no_rawat' => $record->no_rawat, 'jumlah_kriteria' => $record->jumlah_kriteria]);
                }
            } catch (\Throwable $t) {
            }

            $pesan = $isUpdate
                ? 'Berhasil memperbarui Checklist Pasien Masuk NICU (RM 4P3).'
                : 'Berhasil menyimpan Checklist Pasien Masuk NICU (RM 4P3).';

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
     * Simpan pengaturan dinamis Dokter Default PJ NICU ke rsia_erm_settings.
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
            'default_pj_nicu_kd_dokter',
            $dok->kd_dokter,
            'Default Dokter PJ NICU'
        );

        return response()->json([
            'status' => 'success',
            'message' => "Default Dokter PJ NICU berhasil diubah menjadi {$dok->nm_dokter}.",
            'data' => [
                'unit' => 'NICU',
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
                'message' => 'Data Checklist Pasien Masuk NICU berhasil dihapus.',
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
        $flat = $catalog['flat'] ?? [];

        // Pastikan kriteria historis (jika suatu saat dinonaktifkan di master) tetap tampil pada dokumen cetak
        foreach ($record->details as $det) {
            if (!isset($flat[$det->kode_kriteria])) {
                $grp = strtoupper((string) ($det->kelompok ?: 'KRITERIA LAIN'));
                $col = in_array($grp, ['KESADARAN', 'AIRWAY', 'BREATHING'], true) ? 1
                    : (in_array($grp, ['CIRCULATION', 'PEMERIKSAAN PENUNJANG'], true) ? 2 : 3);
                $catalog['columns'][$col][$grp][] = [
                    'id' => $det->master_kriteria_id,
                    'kelompok' => $grp,
                    'kolom' => $col,
                    'kode_kriteria' => $det->kode_kriteria,
                    'uraian_kriteria' => $det->uraian_kriteria,
                    'urutan' => 999,
                ];
            }
        }

        $pdf = Pdf::loadView('content.print.kriteria_masuk_nicu', [
            'data' => $record,
            'catalog' => $catalog,
        ])->setPaper('a4', 'portrait');

        $noRm = $record->regPeriksa->no_rkm_medis ?? 'RM';
        $filename = "RM4P3_Checklist_Masuk_NICU_{$noRm}_{$record->id}.pdf";

        return $pdf->stream($filename);
    }
}
