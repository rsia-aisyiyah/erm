<?php

namespace App\Http\Controllers;

use App\Models\BookingOperasi;
use App\Models\HasilRadiologi;
use App\Models\PemeriksaanRalan;
use App\Models\PemeriksaanRanap;
use App\Models\PeriksaLab;
use App\Models\PeriksaRadiologi;
use App\Models\RegPeriksa;
use App\Models\RsiaAsesmenPraAnestesi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RsiaAsesmenPraAnestesiController extends Controller
{
    protected $model;
    protected $track;

    public function __construct(RsiaAsesmenPraAnestesi $model)
    {
        $this->model = $model;
        $this->track = new TrackerSqlController();
    }

    public function get(Request $request): JsonResponse
    {
        $query = $this->model->with(['dokterAnestesi.spesialis', 'regPeriksa.pasien', 'petugas']);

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

    /**
     * Endpoint untuk menarik data penunjang pasien (Hasil Lab dengan status Low/High/Kritis,
     * Bacaan Radiologi, TTV terakhir dari CPPT, Diagnosa, dan Rencana Tindakan dari Booking Operasi).
     */
    public function tarikPenunjang(Request $request): JsonResponse
    {
        $noRawat = $request->no_rawat;
        if (!$noRawat) {
            return response()->json(['message' => 'no_rawat wajib diisi.'], 422);
        }

        // 1. Hasil Laboratorium (dari periksa_lab + detail + template)
        $periksaLabs = PeriksaLab::where('no_rawat', $noRawat)
            ->where('kd_jenis_prw', '!=', 'J000019')
            ->with([
                'jnsPerawatanLab',
                'detail.template' => function ($q) {
                    $q->orderBy('urut', 'asc');
                },
            ])
            ->orderBy('tgl_periksa', 'desc')
            ->orderBy('jam', 'desc')
            ->get();

        $labItems = [];
        foreach ($periksaLabs as $lab) {
            $kategori = $lab->jnsPerawatanLab->nm_perawatan ?? $lab->kd_jenis_prw;
            foreach ($lab->detail as $detail) {
                $ketRaw = trim((string) ($detail->keterangan ?? ''));
                $ketUpper = strtoupper($ketRaw);
                $statusLabel = 'Normal';
                $isAbnormal = false;

                if ($ketRaw !== '' && $ketRaw !== '-' && $ketUpper !== 'N' && $ketUpper !== 'NORMAL') {
                    $isAbnormal = true;
                    if (in_array($ketUpper, ['L', 'LOW', 'RENDAH'], true)) {
                        $statusLabel = 'Low';
                    } elseif (in_array($ketUpper, ['LL', 'KRITIS RENDAH'], true)) {
                        $statusLabel = 'Low (Kritis)';
                    } elseif (in_array($ketUpper, ['H', 'HIGH', 'TINGGI'], true)) {
                        $statusLabel = 'High';
                    } elseif (in_array($ketUpper, ['HH', 'KRITIS TINGGI'], true)) {
                        $statusLabel = 'High (Kritis)';
                    } elseif (in_array($ketUpper, ['K', 'KRITIS', 'CRITICAL', '*'], true)) {
                        $statusLabel = 'Kritis';
                    } else {
                        $statusLabel = $ketRaw;
                    }
                }

                $namaPemeriksaan = $detail->template->Pemeriksaan ?? '-';
                $satuan = trim((string) ($detail->template->satuan ?? ''));
                $nilai = trim((string) ($detail->nilai ?? ''));
                $rujukan = trim((string) ($detail->nilai_rujukan ?? ''));

                $labItems[] = [
                    'tgl_periksa' => $lab->tgl_periksa,
                    'jam' => $lab->jam,
                    'kategori' => $kategori,
                    'pemeriksaan' => $namaPemeriksaan,
                    'nilai' => $nilai,
                    'satuan' => $satuan,
                    'nilai_rujukan' => $rujukan,
                    'keterangan_raw' => $ketRaw,
                    'status_label' => $statusLabel,
                    'is_abnormal' => $isAbnormal,
                ];
            }
        }

        // 2. Bacaan Radiologi (dari hasil_radiologi + jenis pemeriksaan periksa_radiologi)
        $hasilRads = HasilRadiologi::where('no_rawat', $noRawat)
            ->orderBy('tgl_periksa', 'desc')
            ->orderBy('jam', 'desc')
            ->get();

        $periksaRads = PeriksaRadiologi::where('no_rawat', $noRawat)
            ->with('jnsPerawatan')
            ->get();

        $radiologiItems = [];
        foreach ($hasilRads as $hr) {
            $jenisList = $periksaRads
                ->filter(function ($pr) use ($hr) {
                    return $pr->tgl_periksa === $hr->tgl_periksa && $pr->jam === $hr->jam;
                })
                ->map(function ($pr) {
                    return $pr->jnsPerawatan->nm_perawatan ?? $pr->kd_jenis_prw;
                })
                ->filter()
                ->values()
                ->all();

            $radiologiItems[] = [
                'tgl_periksa' => $hr->tgl_periksa,
                'jam' => $hr->jam,
                'jenis' => !empty($jenisList) ? implode(', ', $jenisList) : 'Pemeriksaan Radiologi',
                'hasil' => trim((string) ($hr->hasil ?? '')),
            ];
        }

        // 3. Riwayat CPPT (Pemeriksaan Ranap diutamakan, dilengkapi Pemeriksaan Ralan/UGD)
        $cpptRanapList = PemeriksaanRanap::with('pegawai:nik,nama')
            ->where('no_rawat', $noRawat)
            ->orderBy('tgl_perawatan', 'desc')
            ->orderBy('jam_rawat', 'desc')
            ->limit(30)
            ->get();

        $cpptRalanList = PemeriksaanRalan::with('pegawai:nik,nama')
            ->where('no_rawat', $noRawat)
            ->orderBy('tgl_perawatan', 'desc')
            ->orderBy('jam_rawat', 'desc')
            ->limit(15)
            ->get();

        $cpptList = [];
        foreach ($cpptRanapList as $row) {
            $cpptList[] = [
                'sumber' => 'CPPT Ranap',
                'tgl' => $row->tgl_perawatan,
                'jam' => $row->jam_rawat,
                'petugas' => $row->pegawai->nama ?? ($row->nip ?? '-'),
                'td' => $row->tensi ?? '',
                'nadi' => $row->nadi ?? '',
                'rr' => $row->respirasi ?? '',
                'suhu' => $row->suhu_tubuh ?? '',
                'kesadaran' => $row->kesadaran ?? '',
                'alergi' => $row->alergi ?? '',
                'keluhan' => $row->keluhan ?? '',
                'pemeriksaan' => $row->pemeriksaan ?? '',
                'penilaian' => $row->penilaian ?? '',
            ];
        }
        foreach ($cpptRalanList as $row) {
            $cpptList[] = [
                'sumber' => 'CPPT Ralan/UGD',
                'tgl' => $row->tgl_perawatan,
                'jam' => $row->jam_rawat,
                'petugas' => $row->pegawai->nama ?? ($row->nip ?? '-'),
                'td' => $row->tensi ?? '',
                'nadi' => $row->nadi ?? '',
                'rr' => $row->respirasi ?? '',
                'suhu' => $row->suhu_tubuh ?? '',
                'kesadaran' => $row->kesadaran ?? '',
                'alergi' => $row->alergi ?? '',
                'keluhan' => $row->keluhan ?? '',
                'pemeriksaan' => $row->pemeriksaan ?? '',
                'penilaian' => $row->penilaian ?? '',
            ];
        }

        $ttv = !empty($cpptList) ? $cpptList[0] : null;

        // 4. Diagnosa awal / ICD-10 & Rencana Tindakan dari Booking Operasi
        $reg = RegPeriksa::with([
            'kamarInap' => function ($q) {
                $q->orderBy('tgl_masuk', 'desc')->orderBy('jam_masuk', 'desc');
            },
            'diagnosaPasien' => function ($q) {
                $q->with('penyakit')->orderBy('prioritas', 'asc');
            },
        ])->where('no_rawat', $noRawat)->first();

        $diagnosaText = '';
        if ($reg) {
            if ($reg->diagnosaPasien && $reg->diagnosaPasien->count()) {
                $diagnosaText = $reg->diagnosaPasien->map(function ($d) {
                    return trim(($d->kd_penyakit ? $d->kd_penyakit . ' - ' : '') . ($d->penyakit->nm_penyakit ?? ''));
                })->filter()->implode('; ');
            }
            if ($diagnosaText === '' && $reg->kamarInap && $reg->kamarInap->count()) {
                $diagnosaText = trim((string) ($reg->kamarInap->first()->diagnosa_awal ?? ''));
            }
        }

        $booking = BookingOperasi::with('paketOperasi')
            ->where('no_rawat', $noRawat)
            ->orderBy('tanggal', 'desc')
            ->first();
        $rencanaTindakan = $booking && $booking->paketOperasi
            ? ($booking->paketOperasi->nm_perawatan ?? '')
            : '';

        return response()->json([
            'lab' => $labItems,
            'radiologi' => $radiologiItems,
            'ttv' => $ttv,
            'cppt_list' => $cpptList,
            'diagnosa' => $diagnosaText,
            'rencana_tindakan' => $rencanaTindakan,
        ]);
    }

    public function simpan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => 'nullable|integer',
            'no_rawat' => 'required|string|max:20',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'kd_dokter_anestesi' => 'required|string|max:20',

            // Subyektif
            'keluhan' => 'nullable|string',
            'riwayat_asma' => 'required|in:Tidak,Ya',
            'alergi' => 'required|in:Tidak,Ya',
            'dm' => 'required|in:Tidak,Ya',
            'hipertensi' => 'required|in:Tidak,Ya',
            'penyakit_lain' => 'nullable|string|max:255',
            'merokok' => 'required|in:Tidak,Ya',
            'merokok_btg_hari' => 'nullable|string|max:100',
            'nyeri_dada_jantung' => 'required|in:Tidak,Ya',
            'stroke_tia' => 'required|in:Tidak,Ya',
            'tbc_ppok' => 'required|in:Tidak,Ya',
            'riwayat_operasi' => 'nullable|string|max:255',
            'jenis_anestesi_riwayat' => 'nullable|string|max:255',
            'komplikasi_riwayat' => 'nullable|string|max:255',

            // Obyektif
            'keadaan_umum' => 'nullable|string|max:150',
            'td' => 'nullable|string|max:30',
            'nadi' => 'nullable|string|max:30',
            'rr' => 'nullable|string|max:30',
            'suhu' => 'nullable|string|max:30',
            'conjunctiva' => 'nullable|string|max:150',
            'level_mallapati' => 'nullable|string|max:30',
            'thorax' => 'nullable|string|max:255',
            'abdomen' => 'nullable|string|max:255',
            'extremitas' => 'nullable|string|max:255',
            'laboratorium' => 'nullable|string',
            'ekg' => 'nullable|string',
            'foto_rontgen' => 'nullable|string',
            'penunjang_lain' => 'nullable|string',

            // Asesment
            'diagnosa' => 'nullable|string',
            'asa' => 'nullable|string|max:30',
            'rencana_tindakan' => 'nullable|string',
            'masalah' => 'nullable|string',

            // Planning
            'premedikasi' => 'nullable|string',
            'puasa_jam' => 'nullable|integer|min:0|max:240',

            // Perencanaan Anestesi & Sedasi
            'teknik_sedasi' => 'nullable',
            'teknik_sedasi_ket' => 'nullable|string|max:255',
            'teknik_ga' => 'nullable',
            'teknik_ga_ket' => 'nullable|string|max:255',
            'regional' => 'nullable|array',
            'persediaan_darah' => 'nullable|string|max:255',
            'teknis_khusus' => 'nullable|array',
            'teknis_khusus_lain' => 'nullable|string|max:255',
            'monitoring' => 'nullable|array',
            'monitoring_ekg_ket' => 'nullable|string|max:150',
            'monitoring_arteri_ket' => 'nullable|string|max:150',
            'monitoring_lain_ket' => 'nullable|string|max:255',
            'perawatan_pasca_anestesi' => 'nullable|in:Rawat Jalan,Rawat Inap,ICU,PICU,NICU',
        ]);

        // Pastikan keterangan merokok hanya tersimpan jika merokok == Ya
        if (($validated['merokok'] ?? 'Tidak') !== 'Ya') {
            $validated['merokok_btg_hari'] = null;
        }

        $validated['nip_petugas'] = session()->get('pegawai')->nik ?? null;
        $validated['teknik_sedasi'] = !empty($request->teknik_sedasi);
        $validated['teknik_ga'] = !empty($request->teknik_ga);
        if (!$validated['teknik_sedasi']) {
            $validated['teknik_sedasi_ket'] = null;
        }
        if (!$validated['teknik_ga']) {
            $validated['teknik_ga_ket'] = null;
        }

        $validated['regional'] = array_values(array_filter((array) $request->input('regional', [])));
        $validated['teknis_khusus'] = array_values(array_filter((array) $request->input('teknis_khusus', [])));
        $validated['monitoring'] = array_values(array_filter((array) $request->input('monitoring', [])));

        if (!in_array('Lain-lain', $validated['teknis_khusus'], true)) {
            $validated['teknis_khusus_lain'] = null;
        }
        if (!in_array('EKG Lead', $validated['monitoring'], true)) {
            $validated['monitoring_ekg_ket'] = null;
        }
        if (!in_array('Arteri line', $validated['monitoring'], true)) {
            $validated['monitoring_arteri_ket'] = null;
        }
        if (!in_array('Lain-lain', $validated['monitoring'], true)) {
            $validated['monitoring_lain_ket'] = null;
        }

        try {
            if (!empty($validated['id'])) {
                $id = $validated['id'];
                unset($validated['id']);

                $record = $this->model->findOrFail($id);
                $record->fill($validated);
                $record->save();

                try {
                    $this->track->updateSql($this->model, $validated, ['id' => $id]);
                } catch (\Throwable $t) {
                }

                $pesan = 'Berhasil memperbarui Asesmen Pra Anestesi & Sedasi.';
            } else {
                unset($validated['id']);
                $record = $this->model->create($validated);

                try {
                    $this->track->insertSql($this->model, $validated);
                } catch (\Throwable $t) {
                }

                $pesan = 'Berhasil menyimpan Asesmen Pra Anestesi & Sedasi.';
            }

            return response()->json([
                'status' => 'success',
                'message' => $pesan,
                'data' => $record->load(['dokterAnestesi.spesialis', 'petugas']),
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
            $record = $this->model->findOrFail($request->id);
            $record->delete();

            try {
                $this->track->deleteSql($this->model, ['id' => $request->id]);
            } catch (\Throwable $t) {
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Data Asesmen Pra Anestesi & Sedasi berhasil dihapus.',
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
        $record = $this->model->with(['dokterAnestesi.spesialis', 'regPeriksa.pasien', 'petugas'])
            ->findOrFail($id);

        $pdf = Pdf::loadView('content.print.asesmen_pra_anestesi', [
            'data' => $record,
        ])->setPaper('a4', 'portrait');

        $noRm = $record->regPeriksa->no_rkm_medis ?? 'RM';
        $filename = "RM14c_Asesmen_Pra_Anestesi_{$noRm}_{$record->id}.pdf";

        return $pdf->stream($filename);
    }
}
