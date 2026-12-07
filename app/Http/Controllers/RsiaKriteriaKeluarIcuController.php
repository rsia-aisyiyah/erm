<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\PemeriksaanRalan;
use App\Models\PemeriksaanRanap;
use App\Models\RegPeriksa;
use App\Models\RsiaKriteriaKeluarIcu;
use App\Models\RsiaKriteriaKeluarIcuDetail;
use App\Models\RsiaMasterKriteriaKeluarIcu;
use App\Services\NotificationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RsiaKriteriaKeluarIcuController extends Controller
{
    protected $model;
    protected $track;

    public function __construct(RsiaKriteriaKeluarIcu $model)
    {
        $this->model = $model;
        $this->track = new TrackerSqlController();
    }

    /**
     * Katalog Checklist Pasien Keluar ICU (RM 4Q1) dari master relasional
     * dengan fallback otomatis ke katalog bawaan RM 4Q1 bila tabel belum dimigrasi.
     */
    public static function getCatalog(): array
    {
        try {
            if (Schema::hasTable('rsia_master_kriteria_keluar_icu')) {
                $rows = RsiaMasterKriteriaKeluarIcu::active()->ordered()->get();
                if ($rows->isNotEmpty()) {
                    $grouped = [];
                    foreach ($rows as $row) {
                        $key = $row->kelompok;
                        if (!isset($grouped[$key])) {
                            $grouped[$key] = [
                                'kelompok' => $key,
                                'judul' => $row->judul_kelompok ?: $key,
                                'kolom_layout' => (int) $row->kolom_layout,
                                'items' => [],
                                'items_meta' => [],
                            ];
                        }
                        $grouped[$key]['items'][$row->kode_kriteria] = $row->uraian_kriteria;
                        $grouped[$key]['items_meta'][$row->kode_kriteria] = [
                            'id' => $row->id,
                            'kelompok' => $key,
                            'kode_kriteria' => $row->kode_kriteria,
                            'uraian_kriteria' => $row->uraian_kriteria,
                            'has_input' => (bool) $row->has_input,
                        ];
                    }
                    return $grouped;
                }
            }
        } catch (\Throwable $e) {
            // Fallback ke katalog bawaan RM 4Q1
        }

        return self::getFallbackCatalog();
    }

    public static function getFallbackCatalog(): array
    {
        $raw = [
            'KESADARAN' => [
                'judul' => 'KESADARAN',
                'kolom_layout' => 1,
                'items' => [
                    'kes_composmentis' => ['uraian' => 'Composmentis'],
                ],
            ],
            'SIRKULASI' => [
                'judul' => 'SIRKULASI',
                'kolom_layout' => 1,
                'items' => [
                    'sir_nadi' => ['uraian' => 'Denyut jantung 50-120 kali/menit dengan pulsasi kuat'],
                    'sir_sistolik' => ['uraian' => 'Tekanan darah sistolik ≥80 mmHg atau tanpa penurunan 20mmHg dari tekanan sistolik biasanya'],
                    'sir_map' => ['uraian' => 'Mean arterial pressure (MAP) 65-120mmHg'],
                    'sir_crt' => ['uraian' => 'CRT <2 detik'],
                ],
            ],
            'PERNAPASAN' => [
                'judul' => 'PERNAPASAN',
                'kolom_layout' => 2,
                'items' => [
                    'per_jalan_nafas' => ['uraian' => 'Jalan nafas paten'],
                    'per_rr' => ['uraian' => 'Frekuensi nafas 16-24 kali/menit'],
                    'per_spo2' => ['uraian' => 'Saturasi oksigen >95%'],
                    'per_tanpa_o2' => ['uraian' => 'Tidak memerlukan terapi oksigen yang adekuat'],
                ],
            ],
            'LAIN-LAIN' => [
                'judul' => 'LAIN-LAIN',
                'kolom_layout' => 2,
                'items' => [
                    'll_sinus' => ['uraian' => 'Irama sinus tanpa aritmia'],
                    'll_urin' => ['uraian' => 'Produksi urin 0,5-1 cc/kgBB'],
                ],
            ],
            'LABORATORIUM' => [
                'judul' => 'LABORATORIUM',
                'kolom_layout' => 3,
                'items' => [
                    'lab_natrium' => ['uraian' => 'Kadar Natrium Serum >110 mEq/L atau <150 mEq/L'],
                    'lab_kalium' => ['uraian' => 'Kadar Kalium Serum >3,0 mEq/L atau <5 mEq/L'],
                    'lab_pao2' => ['uraian' => 'PaO2 >90 mmHg pada oksigen ruangan'],
                    'lab_ph' => ['uraian' => 'pH 7,33-7,49'],
                    'lab_pco2' => ['uraian' => 'PCO2 <50mmHg'],
                    'lab_hco3' => ['uraian' => 'HCO3 23-31 mmHg'],
                    'lab_glukosa' => ['uraian' => 'Serum glukosa <200 mg/dl'],
                    'lab_hematokrit' => ['uraian' => 'Hematokrit 30-45,9%'],
                ],
            ],
            'KONDISI_LAIN' => [
                'judul' => 'Kondisi lain :',
                'kolom_layout' => 4,
                'items' => [
                    'kl_membaik' => ['uraian' => 'Keluar ICU jika kondisi pasien membaik untuk pindah ke ruangan'],
                    'kl_menolak' => ['uraian' => 'Menolak intervensi aktif dan terapi bantuan hidup (menandatangani form penolakan Tindakan)'],
                    'kl_kehendak_keluarga' => ['uraian' => 'Pasien/keluarga pasien menghendaki di rawat di luar ICU'],
                    'kl_tidak_perlu_intensif' => ['uraian' => 'Pasien tidak memerlukan terapi atau pemantauan yang intensive lebih lanjut'],
                    'kl_perburukan' => ['uraian' => 'Bila kondisi fisiologik pasien telah mengalami perburukan dan intervensi aktif tidak direncanakan lagi'],
                    'kl_observasi_saja' => ['uraian' => 'Pasien hanya memerlukan observasi secara intensive saja, sedangkan ada pasien lain yang lebih gawat yang memerlukan terapi dan observasi yang lebih Intensif'],
                    'kl_lainnya' => ['uraian' => 'Lainnya', 'has_input' => true],
                ],
            ],
        ];

        $out = [];
        foreach ($raw as $kelompok => $meta) {
            $items = [];
            $itemsMeta = [];
            foreach ($meta['items'] as $kode => $it) {
                $items[$kode] = $it['uraian'];
                $itemsMeta[$kode] = [
                    'id' => null,
                    'kelompok' => $kelompok,
                    'kode_kriteria' => $kode,
                    'uraian_kriteria' => $it['uraian'],
                    'has_input' => !empty($it['has_input']),
                ];
            }
            $out[$kelompok] = [
                'kelompok' => $kelompok,
                'judul' => $meta['judul'],
                'kolom_layout' => $meta['kolom_layout'],
                'items' => $items,
                'items_meta' => $itemsMeta,
            ];
        }
        return $out;
    }

    public function get(Request $request): JsonResponse
    {
        $query = $this->model->with(['details.masterKriteria', 'dokterPj', 'dokterValidasi', 'regPeriksa.pasien', 'petugas']);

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
        ])->where('no_rawat', $noRawat)->first();

        $tglLahir = $reg->pasien->tgl_lahir ?? null;
        $ageInfo = RsiaKriteriaMasukIcuController::resolveKategoriByAge($tglLahir, date('Y-m-d'));
        $kamar = $reg && $reg->kamarInap && $reg->kamarInap->count() ? $reg->kamarInap->first() : null;
        $pjDefault = RsiaKriteriaMasukIcuController::resolveDefaultPjDokter('ICU');

        // Daftar CPPT (HANYA bagian Asesmen / penilaian saja) untuk dipilih salah satu sebagai Diagnosis Medis
        $cpptList = [];
        $cpptRanap = PemeriksaanRanap::with(['pegawai', 'petugas'])
            ->where('no_rawat', $noRawat)
            ->whereNotNull('penilaian')
            ->whereRaw("TRIM(penilaian) != ''")
            ->whereRaw("TRIM(penilaian) != '-'")
            ->orderBy('tgl_perawatan', 'desc')
            ->orderBy('jam_rawat', 'desc')
            ->limit(30)
            ->get();

        foreach ($cpptRanap as $idx => $row) {
            $tglFmt = !empty($row->tgl_perawatan) ? date('d-m-Y', strtotime($row->tgl_perawatan)) : '-';
            $jamFmt = !empty($row->jam_rawat) ? substr((string) $row->jam_rawat, 0, 5) : '';
            $namaPpa = $row->pegawai->nama ?? ($row->petugas->nama ?? ($row->nip ?: '-'));
            $cpptList[] = [
                'key' => 'ranap_' . $idx,
                'sumber' => 'CPPT Ranap',
                'tgl_label' => trim("{$tglFmt} {$jamFmt}"),
                'petugas_nama' => $namaPpa,
                'asesmen' => trim((string) $row->penilaian),
            ];
        }

        if (empty($cpptList)) {
            $cpptRalan = PemeriksaanRalan::with(['pegawai', 'petugas'])
                ->where('no_rawat', $noRawat)
                ->whereNotNull('penilaian')
                ->whereRaw("TRIM(penilaian) != ''")
                ->whereRaw("TRIM(penilaian) != '-'")
                ->orderBy('tgl_perawatan', 'desc')
                ->orderBy('jam_rawat', 'desc')
                ->limit(20)
                ->get();

            foreach ($cpptRalan as $idx => $row) {
                $tglFmt = !empty($row->tgl_perawatan) ? date('d-m-Y', strtotime($row->tgl_perawatan)) : '-';
                $jamFmt = !empty($row->jam_rawat) ? substr((string) $row->jam_rawat, 0, 5) : '';
                $namaPpa = $row->pegawai->nama ?? ($row->petugas->nama ?? ($row->nip ?: '-'));
                $cpptList[] = [
                    'key' => 'ralan_' . $idx,
                    'sumber' => 'CPPT Ralan/UGD',
                    'tgl_label' => trim("{$tglFmt} {$jamFmt}"),
                    'petugas_nama' => $namaPpa,
                    'asesmen' => trim((string) $row->penilaian),
                ];
            }
        }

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
            ],
            'default_pj' => $pjDefault,
            'cppt_asesmen_list' => $cpptList,
            'prefill' => [
                'tanggal' => date('Y-m-d'),
                'jam' => date('H:i'),
                'usia_saat_keluar' => $ageInfo['usia_label'],
                'kesimpulan' => 'Pasien dapat dipindahkan dari ICU',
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
            'usia_saat_keluar' => 'nullable|string|max:80',
            'diagnosis_medis' => 'nullable|string',
            'kriteria_dipilih' => 'required|array|min:1',
            'kriteria_dipilih.*' => 'string|max:80',
            'kondisi_lain_teks' => 'nullable|string',
            'keterangan' => 'nullable|string',
            'kesimpulan' => 'nullable|string|max:150',
            'dipindahkan_ke_ruang' => 'nullable|string|max:150',
            'kd_dokter_pj' => 'required|string|max:20',
        ], [
            'kriteria_dipilih.required' => 'Minimal pilih 1 checklist kriteria keluar ICU.',
            'kriteria_dipilih.min' => 'Minimal pilih 1 checklist kriteria keluar ICU.',
            'kd_dokter_pj.required' => 'DPJP Penanggung Jawab ICU wajib dipilih.',
        ]);

        // Kumpulkan semua kode kriteria valid dari katalog master
        $catalog = self::getCatalog();
        $flatMeta = [];
        foreach ($catalog as $grp) {
            foreach ($grp['items_meta'] ?? [] as $kode => $meta) {
                $flatMeta[$kode] = $meta;
            }
        }

        $filteredKriteria = array_values(array_unique(array_intersect($validated['kriteria_dipilih'], array_keys($flatMeta))));
        if (empty($filteredKriteria)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Minimal pilih 1 checklist kriteria keluar ICU yang valid.',
            ], 422);
        }

        $pegawaiLogin = session()->get('pegawai');
        $loginNik = trim((string) ($pegawaiLogin->nik ?? ''));
        $loginNama = trim((string) ($pegawaiLogin->nama ?? ''));

        $isUpdate = !empty($validated['id']);

        // Otorisasi EDIT ketat: hanya akun PPA pembuat form yang diperbolehkan mengubah
        if ($isUpdate) {
            $existing = $this->model->with('petugas')->findOrFail($validated['id']);
            $ownerNik = trim((string) ($existing->nip_petugas ?? ''));
            if ($loginNik === '' || $ownerNik === '' || $loginNik !== $ownerNik) {
                $ownerName = $existing->nm_petugas ?: ($existing->petugas->nama ?? ($ownerNik ?: 'PPA pembuat awal'));
                return response()->json([
                    'status' => 'error',
                    'message' => "Akses ditolak: hanya PPA pembuat form ({$ownerName}) yang diperbolehkan mengubah data ini.",
                ], 403);
            }
        }

        $dokPj = Dokter::where('kd_dokter', $validated['kd_dokter_pj'])->first(['nm_dokter']);

        $headerPayload = [
            'no_rawat' => $validated['no_rawat'],
            'tanggal' => $validated['tanggal'],
            'jam' => $validated['jam'] ?? null,
            'usia_saat_keluar' => $validated['usia_saat_keluar'] ?? null,
            'diagnosis_medis' => $validated['diagnosis_medis'] ?? null,
            'kondisi_lain_teks' => in_array('kl_lainnya', $filteredKriteria, true)
                ? ($validated['kondisi_lain_teks'] ?? null)
                : null,
            'keterangan' => $validated['keterangan'] ?? null,
            'kesimpulan' => trim((string) ($validated['kesimpulan'] ?? '')) ?: 'Pasien dapat dipindahkan dari ICU',
            'dipindahkan_ke_ruang' => $validated['dipindahkan_ke_ruang'] ?? null,
            'kd_dokter_pj' => $validated['kd_dokter_pj'],
            'nm_dokter_pj' => $dokPj->nm_dokter ?? $validated['kd_dokter_pj'],
        ];

        try {
            $record = DB::transaction(function () use ($isUpdate, $validated, $headerPayload, $filteredKriteria, $flatMeta, $loginNik, $loginNama) {
                if ($isUpdate) {
                    $record = $this->model->findOrFail($validated['id']);
                    // Pertahankan pembuat asli (nip_petugas & nm_petugas tidak bisa diubah)
                    $record->fill($headerPayload);
                    $record->save();
                } else {
                    $headerPayload['nip_petugas'] = $loginNik !== '' ? $loginNik : null;
                    $headerPayload['nm_petugas'] = $loginNama !== '' ? $loginNama : null;
                    $headerPayload['status_validasi_dokter'] = 'Belum Divalidasi';
                    $record = $this->model->create($headerPayload);
                }

                // Sinkronisasi relasional detail checklist keluar ICU
                $existingDetails = RsiaKriteriaKeluarIcuDetail::where('kriteria_keluar_icu_id', $record->id)
                    ->get()
                    ->keyBy('kode_kriteria');

                foreach ($existingDetails as $kode => $detailRow) {
                    if (!in_array($kode, $filteredKriteria, true)) {
                        $detailRow->delete();
                    }
                }

                foreach ($filteredKriteria as $kode) {
                    if (!$existingDetails->has($kode)) {
                        $meta = $flatMeta[$kode];
                        RsiaKriteriaKeluarIcuDetail::create([
                            'kriteria_keluar_icu_id' => $record->id,
                            'master_kriteria_id' => $meta['id'] ?? null,
                            'kelompok' => $meta['kelompok'] ?? 'LAIN-LAIN',
                            'kode_kriteria' => $kode,
                            'uraian_kriteria' => $meta['uraian_kriteria'] ?? $kode,
                        ]);
                    }
                }

                return $record;
            });

            try {
                if ($isUpdate) {
                    $this->track->updateSql($this->model, ['no_rawat' => $record->no_rawat], ['id' => $record->id]);
                } else {
                    $this->track->insertSql($this->model, ['no_rawat' => $record->no_rawat]);
                }
            } catch (\Throwable $t) {
            }

            return response()->json([
                'status' => 'success',
                'message' => $isUpdate
                    ? 'Berhasil memperbarui Checklist Pasien Keluar ICU (RM 4Q1).'
                    : 'Berhasil menyimpan Checklist Pasien Keluar ICU (RM 4Q1). Notifikasi validasi telah dikirim ke Dokter PJ ICU.',
                'data' => $record->load(['details.masterKriteria', 'dokterPj', 'dokterValidasi', 'petugas']),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function hapus(Request $request): JsonResponse
    {
        $request->validate(['id' => 'required|integer']);

        try {
            $record = $this->model->with(['petugas', 'details'])->findOrFail($request->id);

            // Otorisasi HAPUS ketat: hanya akun PPA pembuat form yang diperbolehkan menghapus
            $pegawaiLogin = session()->get('pegawai');
            $loginNik = trim((string) ($pegawaiLogin->nik ?? ''));
            $ownerNik = trim((string) ($record->nip_petugas ?? ''));

            if ($loginNik === '' || $ownerNik === '' || $loginNik !== $ownerNik) {
                $ownerName = $record->nm_petugas ?: ($record->petugas->nama ?? ($ownerNik ?: 'PPA pembuat awal'));
                return response()->json([
                    'status' => 'error',
                    'message' => "Akses ditolak: hanya PPA pembuat form ({$ownerName}) yang diperbolehkan menghapus data ini.",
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
                'message' => 'Data Checklist Pasien Keluar ICU berhasil dihapus.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Daftar notifikasi Checklist Keluar ICU yang memerlukan validasi Dokter PJ ICU / DPJP login.
     */
    public function getNotifikasiDokter(Request $request): JsonResponse
    {
        $pegawai = session()->get('pegawai');
        $nik = trim((string) ($pegawai->nik ?? ''));
        if ($nik === '') {
            return response()->json(['data' => [], 'unvalidated_count' => 0]);
        }

        $status = trim((string) $request->input('status', 'belum'));
        $bulan = trim((string) $request->input('bulan', ''));

        $query = $this->model->with([
            'details.masterKriteria',
            'dokterPj',
            'dokterValidasi',
            'petugas',
            'regPeriksa.pasien',
            'regPeriksa.dokter',
            'regPeriksa.kamarInap' => function ($q) {
                $q->with('kamar.bangsal')->orderBy('tgl_masuk', 'desc')->orderBy('jam_masuk', 'desc');
            },
        ])->where(function ($q) use ($nik) {
            $q->where('kd_dokter_pj', $nik)
              ->orWhere('kd_dokter_validasi', $nik)
              ->orWhere(function ($sub) use ($nik) {
                  $sub->where(function ($empty) {
                          $empty->whereNull('kd_dokter_pj')->orWhere('kd_dokter_pj', '');
                      })
                      ->whereHas('regPeriksa', function ($reg) use ($nik) {
                          $reg->where('kd_dokter', $nik);
                      });
              });
        });

        if ($bulan !== '' && preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            [$yr, $mo] = explode('-', $bulan);
            $query->whereYear('tanggal', (int) $yr)->whereMonth('tanggal', (int) $mo);
        }

        if ($status === 'belum') {
            $query->where(function ($q) {
                $q->whereNull('status_validasi_dokter')
                  ->orWhere('status_validasi_dokter', '!=', 'Telah Divalidasi Dokter');
            });
        } elseif ($status === 'sudah') {
            $query->where('status_validasi_dokter', 'Telah Divalidasi Dokter');
        }

        $items = $query->orderBy('tanggal', 'desc')
            ->orderBy('jam', 'desc')
            ->orderBy('id', 'desc')
            ->limit(100)
            ->get();

        $notifService = app(NotificationService::class);

        return response()->json([
            'data' => $items,
            'unvalidated_count' => $notifService->getKriteriaKeluarIntensifCount(),
        ]);
    }

    /**
     * Validasi & persetujuan Checklist Pasien Keluar ICU oleh Dokter (via Notifikasi Dokter).
     */
    public function validasiDokter(Request $request, $id): JsonResponse
    {
        $request->validate([
            'catatan_validasi_dokter' => 'nullable|string|max:2000',
        ]);

        $pegawai = session()->get('pegawai');
        $nik = trim((string) ($pegawai->nik ?? ''));
        $dokter = Dokter::where('kd_dokter', $nik)->first(['kd_dokter', 'nm_dokter']);
        $isDokter = !empty($pegawai->dokter) || !empty($dokter);

        if ($nik === '' || !$isDokter) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak: validasi hanya dapat dilakukan oleh akun Dokter.',
            ], 403);
        }

        try {
            $record = $this->model->findOrFail($id);
            $kdDok = $dokter->kd_dokter ?? ($pegawai->dokter->kd_dokter ?? $nik);
            $nmDok = $dokter->nm_dokter ?? ($pegawai->dokter->nm_dokter ?? ($pegawai->nama ?? $nik));

            $record->status_validasi_dokter = 'Telah Divalidasi Dokter';
            $record->waktu_validasi_dokter = now();
            $record->kd_dokter_validasi = $kdDok;
            $record->nm_dokter_validasi = $nmDok;
            $record->catatan_validasi_dokter = trim((string) $request->input('catatan_validasi_dokter', '')) ?: null;
            $record->save();

            try {
                $this->track->updateSql($this->model, [
                    'no_rawat' => $record->no_rawat,
                    'status_validasi_dokter' => $record->status_validasi_dokter,
                    'kd_dokter_validasi' => $kdDok,
                ], ['id' => $record->id]);
            } catch (\Throwable $t) {
            }

            $notifService = app(NotificationService::class);

            return response()->json([
                'status' => 'success',
                'message' => "Checklist Pasien Keluar ICU berhasil divalidasi oleh {$nmDok}.",
                'data' => $record->load(['details.masterKriteria', 'dokterPj', 'dokterValidasi', 'petugas']),
                'unvalidated_count' => $notifService->getKriteriaKeluarIntensifCount(),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memvalidasi data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function print(Request $request)
    {
        $id = $request->id;
        $record = $this->model->with(['details.masterKriteria', 'dokterPj', 'dokterValidasi', 'regPeriksa.pasien', 'petugas'])
            ->findOrFail($id);

        $catalog = self::getCatalog();

        // Pastikan kriteria historis yang pernah dipilih tetap muncul meski nanti dinonaktifkan di master
        foreach ($record->details as $det) {
            $grpKey = $det->kelompok ?: 'LAIN-LAIN';
            if (isset($catalog[$grpKey]) && !isset($catalog[$grpKey]['items'][$det->kode_kriteria])) {
                $catalog[$grpKey]['items'][$det->kode_kriteria] = $det->uraian_kriteria;
            }
        }

        $pdf = Pdf::loadView('content.print.kriteria_keluar_icu', [
            'data' => $record,
            'catalog' => $catalog,
        ])->setPaper('a4', 'portrait');

        $noRm = $record->regPeriksa->no_rkm_medis ?? 'RM';
        $filename = "RM4Q1_Checklist_Keluar_ICU_{$noRm}_{$record->id}.pdf";

        return $pdf->stream($filename);
    }
}
