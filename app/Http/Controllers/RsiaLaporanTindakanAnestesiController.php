<?php

namespace App\Http\Controllers;

use App\Models\BookingOperasi;
use App\Models\LaporanOperasi;
use App\Models\PemeriksaanRalan;
use App\Models\PemeriksaanRanap;
use App\Models\PeriksaLab;
use App\Models\RegPeriksa;
use App\Models\RsiaAsesmenPraAnestesi;
use App\Models\RsiaLaporanAnestesiObatPerintah;
use App\Models\RsiaLaporanAnestesiPemantauan;
use App\Models\RsiaLaporanAnestesiPemulihan;
use App\Models\RsiaLaporanTindakanAnestesi;
use App\Models\RsiaOperasi;
use App\Models\RsiaOperasiSafe;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RsiaLaporanTindakanAnestesiController extends Controller
{
    protected $model;
    protected $track;

    public function __construct(RsiaLaporanTindakanAnestesi $model)
    {
        $this->model = $model;
        $this->track = new TrackerSqlController();
    }

    public function get(Request $request): JsonResponse
    {
        $query = $this->model->with([
            'dokterAnestesi.spesialis',
            'dokterOperator.spesialis',
            'regPeriksa.pasien',
            'regPeriksa.kamarInap.kamar.bangsal',
            'petugas',
            'pemantauan',
            'obatPerintah',
            'pemulihan',
        ]);

        if ($request->id) {
            $rec = $query->where('id', $request->id)->first();
            $data = $rec ? $this->formatRecordResponse($rec) : null;
        } elseif ($request->no_rawat) {
            $data = $query->where('no_rawat', $request->no_rawat)
                ->orderBy('tanggal', 'desc')
                ->orderBy('id', 'desc')
                ->get()
                ->map(fn ($rec) => $this->formatRecordResponse($rec))
                ->values();
        } else {
            $data = $query->orderBy('tanggal', 'desc')
                ->limit(50)
                ->get()
                ->map(fn ($rec) => $this->formatRecordResponse($rec))
                ->values();
        }

        return response()->json($data);
    }

    /**
     * Gabungkan 4 tabel terpisah (Informasi, Pemantauan, Obat/Perintah, Pemulihan)
     * menjadi struktur payload rapi untuk modal UI & PDF.
     */
    private function formatRecordResponse(RsiaLaporanTindakanAnestesi $rec): array
    {
        $base = $rec->toArray();
        $pemantauanAll = $rec->relationLoaded('pemantauan') ? $rec->pemantauan : collect();

        $intra = $pemantauanAll
            ->where('fase', 'intra')
            ->sortBy('slot')
            ->map(fn (RsiaLaporanAnestesiPemantauan $p) => $p->toSlotPayload())
            ->values()
            ->all();

        $rr = $pemantauanAll
            ->where('fase', 'recovery')
            ->sortBy('slot')
            ->map(fn (RsiaLaporanAnestesiPemantauan $p) => $p->toSlotPayload())
            ->values()
            ->all();

        $op = $rec->obatPerintah;
        $pm = $rec->pemulihan;

        $base['pemantauan_intra'] = $intra;
        $base['pemantauan_rr'] = $rr;

        $base['pemakaian_obat_suntik'] = $op ? ($op->pemakaian_obat_suntik ?? []) : [];
        $base['pemakaian_obat_inhalasi'] = $op ? ($op->pemakaian_obat_inhalasi ?? []) : [];
        $base['pemakaian_cairan'] = $op ? ($op->pemakaian_cairan ?? []) : [];
        $base['pemakaian_alat'] = $op ? ($op->pemakaian_alat ?? []) : [];
        $base['perintah_ruangan'] = $op ? [
            'pengawasan_jam' => $op->pengawasan_jam,
            'kegawatan_hubungi' => $op->kegawatan_hubungi,
            'program_cairan' => $op->program_cairan,
            'program_analgetik' => $op->program_analgetik,
            'jika_mual' => $op->jika_mual,
            'jika_menggigil' => $op->jika_menggigil,
            'tensi_batas' => $op->tensi_batas,
            'tensi_lakukan' => $op->tensi_lakukan,
            'catatan_lain' => $op->catatan_lain,
            'nama_asisten' => $op->nama_asisten,
            'jam' => $op->jam_perintah,
        ] : [];

        $base['rr_jam_masuk'] = $pm->jam_masuk ?? null;
        $base['rr_jam_keluar'] = $pm->jam_keluar ?? null;
        $base['rr_perawat'] = $pm->perawat_rr ?? null;
        $base['rr_dokter'] = $pm->dokter_rr ?? null;
        $base['rr_perawat_ruangan'] = $pm->perawat_ruangan ?? null;
        $base['rr_jam_mulai_grafik'] = $pm->jam_mulai_grafik ?? null;
        $base['rr_catatan_tambahan'] = $pm->catatan_tambahan ?? null;
        $base['rr_obat_diberikan'] = $pm->obat_diberikan ?? null;
        $base['aldrete_score'] = $pm->aldrete_score ?? [];
        $base['steward_score'] = $pm->steward_score ?? [];
        $base['bromage_score'] = $pm->bromage_score ?? [];
        $base['rr_keterangan_lain'] = $pm->keterangan_lain ?? null;

        return $base;
    }

    /**
     * Tarik data awal pasien secara otomatis dari Registrasi, Booking Operasi,
     * Laporan Operasi (Tim), Asesmen Pra Anestesi (RM 14c), CPPT terakhir, dan Lab Hb/Ht.
     */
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

        $booking = BookingOperasi::with(['paketOperasi', 'dokter'])
            ->where('no_rawat', $noRawat)
            ->orderBy('tanggal', 'desc')
            ->first();

        $praAnestesi = null;
        try {
            $praAnestesi = RsiaAsesmenPraAnestesi::where('no_rawat', $noRawat)
                ->orderBy('tanggal', 'desc')
                ->orderBy('id', 'desc')
                ->first();
        } catch (\Throwable $e) {
            $praAnestesi = null;
        }

        // Ambil data tim & waktu dari Laporan Operasi (rsia_operasi_safe -> fallback rsia_operasi -> laporan_operasi Khanza)
        $lapOp = null;
        try {
            $lapOp = RsiaOperasiSafe::with([
                'paketOperasi',
                'operatorSatu',
                'dokterAnestesi',
                'asistenOperatorSatu',
                'asistenOperatorDua',
                'asistenAnestesiPetugas',
                'onloopPetugas',
            ])->where('no_rawat', $noRawat)->first();

            if (!$lapOp) {
                $lapOp = RsiaOperasi::with([
                    'paketOperasi',
                    'operatorSatu',
                    'dokterAnestesi',
                    'asistenOperatorSatu',
                    'asistenOperatorDua',
                    'asistenAnestesiPetugas',
                    'onloopPetugas',
                ])->where('no_rawat', $noRawat)->first();
            }
        } catch (\Throwable $e) {
            $lapOp = null;
        }

        $lapKhanza = null;
        try {
            $lapKhanza = LaporanOperasi::where('no_rawat', $noRawat)->first();
        } catch (\Throwable $e) {
            $lapKhanza = null;
        }

        $cleanName = function ($val): string {
            $s = trim((string) ($val ?? ''));
            return ($s === '-' || $s === '') ? '' : $s;
        };

        $asistenOpNames = [];
        if ($lapOp) {
            $n1 = $cleanName($lapOp->asistenOperatorSatu->nama ?? '');
            $n2 = $cleanName($lapOp->asistenOperatorDua->nama ?? '');
            if ($n1 !== '') $asistenOpNames[] = $n1;
            if ($n2 !== '' && $n2 !== $n1) $asistenOpNames[] = $n2;
        }
        $asistenAnestesiNama = $lapOp ? $cleanName($lapOp->asistenAnestesiPetugas->nama ?? '') : '';
        $onloopNama = $lapOp ? $cleanName($lapOp->onloopPetugas->nama ?? '') : '';

        $opMulai = '';
        $opSelesai = '';
        if ($lapOp && !empty($lapOp->tgl_operasi) && strlen((string) $lapOp->tgl_operasi) >= 16) {
            $opMulai = substr((string) $lapOp->tgl_operasi, 11, 5);
        } elseif ($booking && !empty($booking->jam_mulai)) {
            $opMulai = substr((string) $booking->jam_mulai, 0, 5);
        }
        if ($lapOp && !empty($lapOp->tgl_selesai) && strlen((string) $lapOp->tgl_selesai) >= 16) {
            $opSelesai = substr((string) $lapOp->tgl_selesai, 11, 5);
        } elseif ($booking && !empty($booking->jam_selesai)) {
            $opSelesai = substr((string) $booking->jam_selesai, 0, 5);
        }

        $sifatTindakan = 'Elektif';
        if ($lapOp && !empty($lapOp->kategori) && stripos((string) $lapOp->kategori, 'emerg') !== false) {
            $sifatTindakan = 'Cito';
        }

        $cppt = PemeriksaanRanap::where('no_rawat', $noRawat)
            ->orderBy('tgl_perawatan', 'desc')
            ->orderBy('jam_rawat', 'desc')
            ->first();
        if (!$cppt) {
            $cppt = PemeriksaanRalan::where('no_rawat', $noRawat)
                ->orderBy('tgl_perawatan', 'desc')
                ->orderBy('jam_rawat', 'desc')
                ->first();
        }

        // Ambil Hb & Ht terakhir dari hasil lab bila tersedia
        $hb = '';
        $ht = '';
        try {
            $labs = PeriksaLab::where('no_rawat', $noRawat)
                ->with('detail.template')
                ->orderBy('tgl_periksa', 'desc')
                ->orderBy('jam', 'desc')
                ->limit(10)
                ->get();
            foreach ($labs as $lab) {
                foreach ($lab->detail as $d) {
                    $nm = strtolower(trim((string) ($d->template->Pemeriksaan ?? '')));
                    $val = trim((string) ($d->nilai ?? ''));
                    if ($val === '') {
                        continue;
                    }
                    if ($hb === '' && (str_contains($nm, 'hemoglobin') || $nm === 'hb')) {
                        $hb = $val;
                    }
                    if ($ht === '' && (str_contains($nm, 'hematokrit') || $nm === 'ht' || $nm === 'hct')) {
                        $ht = $val;
                    }
                }
            }
        } catch (\Throwable $e) {
        }

        if ($praAnestesi && !empty($praAnestesi->laboratorium)) {
            $labTxt = (string) $praAnestesi->laboratorium;
            if ($hb === '' && preg_match('/\b(?:hb|hemoglobin)\s*[:=]?\s*([0-9]+(?:[.,][0-9]+)?)/i', $labTxt, $mHb)) {
                $hb = str_replace(',', '.', $mHb[1]);
            }
            if ($ht === '' && preg_match('/\b(?:ht|hct|hematokrit)\s*[:=]?\s*([0-9]+(?:[.,][0-9]+)?)/i', $labTxt, $mHt)) {
                $ht = str_replace(',', '.', $mHt[1]);
            }
        }

        $praLainParts = [];
        if ($praAnestesi) {
            if (!empty($praAnestesi->keadaan_umum)) {
                $praLainParts[] = 'KU: ' . trim($praAnestesi->keadaan_umum);
            }
            if (!empty($praAnestesi->level_mallapati)) {
                $praLainParts[] = 'Mallampati: ' . trim($praAnestesi->level_mallapati);
            }
            if (!empty($praAnestesi->foto_rontgen)) {
                $praLainParts[] = 'Rontgen: ' . trim($praAnestesi->foto_rontgen);
            }
            if (!empty($praAnestesi->penunjang_lain)) {
                $praLainParts[] = trim($praAnestesi->penunjang_lain);
            }
        }

        $diagnosaText = '';
        if ($praAnestesi && !empty($praAnestesi->diagnosa)) {
            $diagnosaText = $praAnestesi->diagnosa;
        } elseif ($lapOp && !empty($lapOp->diagnosa_preop)) {
            $diagnosaText = $lapOp->diagnosa_preop;
        } elseif ($lapKhanza && !empty($lapKhanza->diagnosa_preop)) {
            $diagnosaText = $lapKhanza->diagnosa_preop;
        } elseif ($reg) {
            if ($reg->diagnosaPasien && $reg->diagnosaPasien->count()) {
                $diagnosaText = $reg->diagnosaPasien->map(function ($d) {
                    return trim(($d->kd_penyakit ? $d->kd_penyakit . ' - ' : '') . ($d->penyakit->nm_penyakit ?? ''));
                })->filter()->implode('; ');
            }
            if ($diagnosaText === '' && $reg->kamarInap && $reg->kamarInap->count()) {
                $diagnosaText = trim((string) ($reg->kamarInap->first()->diagnosa_awal ?? ''));
            }
        }

        $rencanaTindakan = $praAnestesi->rencana_tindakan
            ?? ($booking && $booking->paketOperasi ? $booking->paketOperasi->nm_perawatan : '');
        $tindakanDilakukan = ($lapOp && $lapOp->paketOperasi)
            ? ($lapOp->paketOperasi->nm_perawatan ?? '')
            : '';
        $diagPostOp = ($lapOp && !empty($lapOp->diagnosa_postop))
            ? $lapOp->diagnosa_postop
            : ($lapKhanza->diagnosa_postop ?? '');

        $kdOperator = ($lapOp && $cleanName($lapOp->operator1 ?? '') !== '')
            ? $lapOp->operator1
            : ($booking->kd_dokter ?? ($reg->kd_dokter ?? ''));
        $kdDokterAnestesi = ($lapOp && $cleanName($lapOp->dokter_anestesi ?? '') !== '')
            ? $lapOp->dokter_anestesi
            : ($praAnestesi->kd_dokter_anestesi ?? '');

        $kamarInfo = $reg && $reg->kamarInap && $reg->kamarInap->count()
            ? $reg->kamarInap->first()
            : null;

        return response()->json([
            'has_laporan_operasi' => (bool) ($lapOp || $lapKhanza),
            'has_pra_anestesi' => (bool) $praAnestesi,
            'pasien' => [
                'no_rawat' => $reg->no_rawat ?? $noRawat,
                'no_rkm_medis' => $reg->no_rkm_medis ?? '-',
                'nm_pasien' => $reg->pasien->nm_pasien ?? '-',
                'tgl_lahir' => $reg->pasien->tgl_lahir ?? null,
                'jk' => $reg->pasien->jk ?? '-',
                'gol_darah' => $reg->pasien->gol_darah ?? '',
                'tgl_masuk' => $kamarInfo->tgl_masuk ?? ($reg->tgl_registrasi ?? null),
                'ruang' => $kamarInfo->kamar->bangsal->nm_bangsal ?? ($reg->poliklinik->nm_poli ?? '-'),
                'kelas' => $kamarInfo->kamar->kelas ?? '-',
                'dpjp' => $reg->dokter->nm_dokter ?? '-',
                'kd_dpjp' => $reg->kd_dokter ?? '',
            ],
            'prefill' => [
                'tanggal' => ($lapOp && !empty($lapOp->tgl_operasi))
                    ? substr((string) $lapOp->tgl_operasi, 0, 10)
                    : ($booking->tanggal ?? date('Y-m-d')),
                'sifat_tindakan' => $sifatTindakan,
                'operasi_mulai' => $opMulai,
                'operasi_selesai' => $opSelesai,
                'kd_operator' => $kdOperator,
                'asisten_operator' => $asistenOpNames[0] ?? '',
                'asisten_operator_2' => $asistenOpNames[1] ?? '',
                'kd_dokter_anestesi' => $kdDokterAnestesi,
                'penata_anestesi' => $asistenAnestesiNama,
                'asisten_anestesi_1' => $asistenAnestesiNama,
                'perawat_1' => $onloopNama,
                'diagnosis_awal' => $diagnosaText,
                'rencana_tindakan' => $rencanaTindakan,
                'tindakan_dilakukan' => $tindakanDilakukan,
                'diagnosis_setelah_tindakan' => $diagPostOp,
                'alergi' => ($praAnestesi && $praAnestesi->alergi === 'Ya')
                    ? 'Ya (lihat Asesmen Pra Anestesi)'
                    : ($cppt->alergi ?? 'Tidak ada'),
                'pra_td' => $praAnestesi->td ?? ($cppt->tensi ?? ''),
                'pra_hr' => $praAnestesi->nadi ?? ($cppt->nadi ?? ''),
                'pra_rr' => $praAnestesi->rr ?? ($cppt->respirasi ?? ''),
                'pra_suhu' => $praAnestesi->suhu ?? ($cppt->suhu_tubuh ?? ''),
                'pra_bb' => $cppt->berat ?? '',
                'pra_asa' => $praAnestesi->asa ?? '',
                'pra_hb' => $hb,
                'pra_ht' => $ht,
                'pra_gol_darah' => $reg->pasien->gol_darah ?? '',
                'pra_kesan_ekg' => $praAnestesi->ekg ?? '',
                'pra_lain_lain' => implode(' | ', $praLainParts),
                'premedikasi_obat' => $praAnestesi->premedikasi ?? '',
            ],
        ]);
    }

    public function simpan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => 'nullable|integer',
            'no_rawat' => 'required|string|max:20',
            'tanggal' => 'required|date',
            'sifat_tindakan' => 'nullable|in:Cito,Elektif',
            'alergi' => 'nullable|string|max:255',
            'anestesi_mulai' => 'nullable|string|max:10',
            'anestesi_selesai' => 'nullable|string|max:10',
            'anestesi_lama' => 'nullable|string|max:50',
            'operasi_mulai' => 'nullable|string|max:10',
            'operasi_selesai' => 'nullable|string|max:10',
            'operasi_lama' => 'nullable|string|max:50',

            'diagnosis_awal' => 'nullable|string',
            'rencana_tindakan' => 'nullable|string',
            'tindakan_dilakukan' => 'nullable|string',
            'diagnosis_setelah_tindakan' => 'nullable|string',

            'kd_operator' => 'nullable|string|max:20',
            'asisten_operator' => 'nullable|string|max:255',
            'kd_dokter_anestesi' => 'nullable|string|max:20',
            'penata_anestesi' => 'nullable|string|max:255',

            'pra_td' => 'nullable|string|max:30',
            'pra_hr' => 'nullable|string|max:30',
            'pra_rr' => 'nullable|string|max:30',
            'pra_suhu' => 'nullable|string|max:30',
            'pra_bb' => 'nullable|string|max:30',
            'pra_asa' => 'nullable|string|max:30',
            'pra_hb' => 'nullable|string|max:30',
            'pra_ht' => 'nullable|string|max:30',
            'pra_gol_darah' => 'nullable|string|max:20',
            'pra_kesan_ekg' => 'nullable|string|max:255',
            'pra_lain_lain' => 'nullable|string|max:255',

            'premedikasi_lokasi' => 'nullable|string|max:150',
            'premedikasi_obat' => 'nullable|string',
            'oksigenasi_menit' => 'nullable|string|max:30',
            'oksigenasi_liter' => 'nullable|string|max:30',

            'teknik_iv' => 'nullable|string|max:50',
            'teknik_umum_inhalasi' => 'nullable|string|max:80',
            'teknik_alat_nafas' => 'nullable|string|max:150',
            'teknik_ventilasi' => 'nullable|string|max:50',
            'teknik_regional' => 'nullable|string|max:80',
            'regional_posisi' => 'nullable|string|max:100',
            'regional_level' => 'nullable|string|max:80',
            'regional_pendekatan' => 'nullable|string|max:50',
            'regional_obat' => 'nullable|string|max:150',
            'regional_volume' => 'nullable|string|max:50',

            'infus_tangan' => 'nullable|string|max:30',
            'infus_kaki' => 'nullable|string|max:30',
            'infus_lokasi' => 'nullable|string|max:150',
            'infus_jarum' => 'nullable|string|max:80',
            'cvc_terpasang' => 'nullable|string|max:20',
            'cvc_lokasi' => 'nullable|string|max:150',

            'keterangan_lain' => 'nullable|string',
            'komplikasi_akut' => 'nullable|string',
            'penanganan_komplikasi' => 'nullable|string',

            'jam_mulai_grafik' => 'nullable|string|max:10',
            'interval_menit' => 'nullable|integer|min:1|max:30',
            'obat_induksi' => 'nullable|string',
            'maintenance_anestesi' => 'nullable|string',
            'posisi_pasien' => 'nullable|string|max:120',
            'kejadian_penting' => 'nullable|string',
            'bayi_lahir_jam' => 'nullable|string|max:20',
            'bayi_jk' => 'nullable|string|max:10',
            'bayi_bb' => 'nullable|string|max:30',
            'bayi_apgar' => 'nullable|string|max:30',

            'rr_jam_masuk' => 'nullable|string|max:10',
            'rr_jam_keluar' => 'nullable|string|max:10',
            'rr_perawat' => 'nullable|string|max:150',
            'rr_dokter' => 'nullable|string|max:150',
            'rr_perawat_ruangan' => 'nullable|string|max:150',
            'rr_jam_mulai_grafik' => 'nullable|string|max:10',
            'rr_catatan_tambahan' => 'nullable|string',
            'rr_obat_diberikan' => 'nullable|string',
            'rr_keterangan_lain' => 'nullable|string',
        ]);

        $decodeJsonField = function ($key, $default = []) use ($request) {
            $val = $request->input($key);
            if (is_array($val)) {
                return $val;
            }
            if (is_string($val) && trim($val) !== '') {
                $decoded = json_decode($val, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    return $decoded;
                }
            }
            return $default;
        };

        $nipPetugas = session()->get('pegawai')->nik ?? null;
        $recordId = $validated['id'] ?? null;

        // 1. Payload Tabel Utama (Informasi, Tim, Pratindakan, Teknik & Ringkasan Intra-Op)
        $mainData = [
            'no_rawat' => $validated['no_rawat'],
            'tanggal' => $validated['tanggal'],
            'sifat_tindakan' => $validated['sifat_tindakan'] ?? 'Elektif',
            'alergi' => $validated['alergi'] ?? null,
            'anestesi_mulai' => $validated['anestesi_mulai'] ?? null,
            'anestesi_selesai' => $validated['anestesi_selesai'] ?? null,
            'anestesi_lama' => $validated['anestesi_lama'] ?? null,
            'operasi_mulai' => $validated['operasi_mulai'] ?? null,
            'operasi_selesai' => $validated['operasi_selesai'] ?? null,
            'operasi_lama' => $validated['operasi_lama'] ?? null,
            'diagnosis_awal' => $validated['diagnosis_awal'] ?? null,
            'rencana_tindakan' => $validated['rencana_tindakan'] ?? null,
            'tindakan_dilakukan' => $validated['tindakan_dilakukan'] ?? null,
            'diagnosis_setelah_tindakan' => $validated['diagnosis_setelah_tindakan'] ?? null,
            'kd_operator' => $validated['kd_operator'] ?? null,
            'asisten_operator' => $validated['asisten_operator'] ?? null,
            'kd_dokter_anestesi' => $validated['kd_dokter_anestesi'] ?? null,
            'penata_anestesi' => $validated['penata_anestesi'] ?? null,
            'asisten_anestesi' => $decodeJsonField('asisten_anestesi', []),
            'perawat' => $decodeJsonField('perawat', []),
            'pra_td' => $validated['pra_td'] ?? null,
            'pra_hr' => $validated['pra_hr'] ?? null,
            'pra_rr' => $validated['pra_rr'] ?? null,
            'pra_suhu' => $validated['pra_suhu'] ?? null,
            'pra_bb' => $validated['pra_bb'] ?? null,
            'pra_asa' => $validated['pra_asa'] ?? null,
            'pra_hb' => $validated['pra_hb'] ?? null,
            'pra_ht' => $validated['pra_ht'] ?? null,
            'pra_gol_darah' => $validated['pra_gol_darah'] ?? null,
            'pra_kesan_ekg' => $validated['pra_kesan_ekg'] ?? null,
            'pra_lain_lain' => $validated['pra_lain_lain'] ?? null,
            'premedikasi_lokasi' => $validated['premedikasi_lokasi'] ?? null,
            'premedikasi_obat' => $validated['premedikasi_obat'] ?? null,
            'oksigenasi_menit' => $validated['oksigenasi_menit'] ?? null,
            'oksigenasi_liter' => $validated['oksigenasi_liter'] ?? null,
            'teknik_iv' => $validated['teknik_iv'] ?? null,
            'teknik_umum_inhalasi' => $validated['teknik_umum_inhalasi'] ?? null,
            'teknik_alat_nafas' => $validated['teknik_alat_nafas'] ?? null,
            'teknik_ventilasi' => $validated['teknik_ventilasi'] ?? null,
            'teknik_regional' => $validated['teknik_regional'] ?? null,
            'regional_posisi' => $validated['regional_posisi'] ?? null,
            'regional_level' => $validated['regional_level'] ?? null,
            'regional_pendekatan' => $validated['regional_pendekatan'] ?? null,
            'regional_obat' => $validated['regional_obat'] ?? null,
            'regional_volume' => $validated['regional_volume'] ?? null,
            'infus_tangan' => $validated['infus_tangan'] ?? null,
            'infus_kaki' => $validated['infus_kaki'] ?? null,
            'infus_lokasi' => $validated['infus_lokasi'] ?? null,
            'infus_jarum' => $validated['infus_jarum'] ?? null,
            'cvc_terpasang' => $validated['cvc_terpasang'] ?? null,
            'cvc_lokasi' => $validated['cvc_lokasi'] ?? null,
            'keterangan_lain' => $validated['keterangan_lain'] ?? null,
            'komplikasi_akut' => $validated['komplikasi_akut'] ?? null,
            'penanganan_komplikasi' => $validated['penanganan_komplikasi'] ?? null,
            'jam_mulai_grafik' => !empty($validated['jam_mulai_grafik'])
                ? $validated['jam_mulai_grafik']
                : (!empty($validated['anestesi_mulai']) ? $validated['anestesi_mulai'] : '08:00'),
            'interval_menit' => (int) ($validated['interval_menit'] ?? 5),
            'obat_induksi' => $validated['obat_induksi'] ?? null,
            'maintenance_anestesi' => $validated['maintenance_anestesi'] ?? null,
            'posisi_pasien' => $validated['posisi_pasien'] ?? null,
            'cairan_masuk' => $decodeJsonField('cairan_masuk', []),
            'cairan_keluar' => $decodeJsonField('cairan_keluar', []),
            'kejadian_penting' => $validated['kejadian_penting'] ?? null,
            'bayi_lahir_jam' => $validated['bayi_lahir_jam'] ?? null,
            'bayi_jk' => $validated['bayi_jk'] ?? null,
            'bayi_bb' => $validated['bayi_bb'] ?? null,
            'bayi_apgar' => $validated['bayi_apgar'] ?? null,
            'nip_petugas' => $nipPetugas,
        ];

        // 2. Payload Tabel Pemantauan Fisiologis (Intra-Op & Recovery)
        $intraRows = $decodeJsonField('pemantauan_intra', []);
        $rrRows = $decodeJsonField('pemantauan_rr', []);

        // 3. Payload Tabel Obat / Alat & Perintah di Ruangan
        $perintah = $decodeJsonField('perintah_ruangan', []);
        $obatPerintahData = [
            'no_rawat' => $validated['no_rawat'],
            'pemakaian_obat_suntik' => $decodeJsonField('pemakaian_obat_suntik', []),
            'pemakaian_obat_inhalasi' => $decodeJsonField('pemakaian_obat_inhalasi', []),
            'pemakaian_cairan' => $decodeJsonField('pemakaian_cairan', []),
            'pemakaian_alat' => $decodeJsonField('pemakaian_alat', []),
            'pengawasan_jam' => $perintah['pengawasan_jam'] ?? null,
            'kegawatan_hubungi' => $perintah['kegawatan_hubungi'] ?? null,
            'program_cairan' => $perintah['program_cairan'] ?? null,
            'program_analgetik' => $perintah['program_analgetik'] ?? null,
            'jika_mual' => $perintah['jika_mual'] ?? null,
            'jika_menggigil' => $perintah['jika_menggigil'] ?? null,
            'tensi_batas' => $perintah['tensi_batas'] ?? null,
            'tensi_lakukan' => $perintah['tensi_lakukan'] ?? null,
            'catatan_lain' => $perintah['catatan_lain'] ?? null,
            'nama_asisten' => $perintah['nama_asisten'] ?? null,
            'jam_perintah' => $perintah['jam'] ?? null,
            'nip_petugas' => $nipPetugas,
        ];

        // 4. Payload Tabel Ruang Pemulihan (RR) & Skor
        $pemulihanData = [
            'no_rawat' => $validated['no_rawat'],
            'jam_masuk' => $validated['rr_jam_masuk'] ?? null,
            'jam_keluar' => $validated['rr_jam_keluar'] ?? null,
            'perawat_rr' => $validated['rr_perawat'] ?? null,
            'dokter_rr' => $validated['rr_dokter'] ?? null,
            'perawat_ruangan' => $validated['rr_perawat_ruangan'] ?? null,
            'jam_mulai_grafik' => $validated['rr_jam_mulai_grafik'] ?? null,
            'catatan_tambahan' => $validated['rr_catatan_tambahan'] ?? null,
            'obat_diberikan' => $validated['rr_obat_diberikan'] ?? null,
            'aldrete_score' => $decodeJsonField('aldrete_score', []),
            'steward_score' => $decodeJsonField('steward_score', []),
            'bromage_score' => $decodeJsonField('bromage_score', []),
            'keterangan_lain' => $validated['rr_keterangan_lain'] ?? null,
            'nip_petugas' => $nipPetugas,
        ];

        try {
            $isUpdate = !empty($recordId);

            $record = DB::transaction(function () use (
                $isUpdate,
                $recordId,
                $mainData,
                $intraRows,
                $rrRows,
                $obatPerintahData,
                $pemulihanData,
                $nipPetugas
            ) {
                // 1) Simpan / Update Tabel Utama (AuditTrail otomatis mencatat jika ada perubahan)
                if ($isUpdate) {
                    $rec = $this->model->findOrFail($recordId);
                    $rec->fill($mainData);
                    if ($rec->isDirty()) {
                        $rec->save();
                    }
                } else {
                    $rec = $this->model->create($mainData);
                }

                // 2) Smart-Sync Tabel Pemantauan Fisiologis per slot 5 menit (Intra & RR)
                $this->syncPemantauanFase($rec, 'intra', $intraRows, $nipPetugas);
                $this->syncPemantauanFase($rec, 'recovery', $rrRows, $nipPetugas);

                // 3) Smart-Sync Tabel Obat & Perintah Ruangan
                $this->syncChildOneToOne(
                    RsiaLaporanAnestesiObatPerintah::class,
                    $rec->id,
                    $obatPerintahData,
                    $this->hasMeaningfulData($obatPerintahData, ['no_rawat', 'nip_petugas'])
                );

                // 4) Smart-Sync Tabel Ruang Pemulihan & Skor
                $this->syncChildOneToOne(
                    RsiaLaporanAnestesiPemulihan::class,
                    $rec->id,
                    $pemulihanData,
                    $this->hasMeaningfulData($pemulihanData, ['no_rawat', 'nip_petugas', 'jam_mulai_grafik'])
                );

                return $rec;
            });

            try {
                if ($isUpdate) {
                    $this->track->updateSql($this->model, ['no_rawat' => $record->no_rawat, 'tanggal' => $record->tanggal], ['id' => $record->id]);
                } else {
                    $this->track->insertSql($this->model, ['no_rawat' => $record->no_rawat, 'tanggal' => $record->tanggal]);
                }
            } catch (\Throwable $t) {
            }

            $record->load([
                'dokterAnestesi.spesialis',
                'dokterOperator.spesialis',
                'regPeriksa.pasien',
                'petugas',
                'pemantauan',
                'obatPerintah',
                'pemulihan',
            ]);

            return response()->json([
                'status' => 'success',
                'message' => $isUpdate
                    ? 'Berhasil memperbarui Laporan Tindakan Anestesi (RM 15).'
                    : 'Berhasil menyimpan Laporan Tindakan Anestesi (RM 15).',
                'data' => $this->formatRecordResponse($record),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan Laporan Tindakan Anestesi: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function hasMeaningfulData(array $data, array $ignoreKeys = []): bool
    {
        foreach ($data as $k => $v) {
            if (in_array($k, $ignoreKeys, true)) {
                continue;
            }
            if (is_array($v)) {
                if ($this->hasMeaningfulData($v, ['total_masuk', 'total_keluar'])) {
                    return true;
                }
            } elseif ($v !== null && trim((string) $v) !== '' && (string) $v !== '0') {
                return true;
            }
        }
        return false;
    }

    /**
     * Sinkronisasi 1-to-1 untuk tabel Obat/Perintah dan Pemulihan agar AuditTrail
     * hanya mencatat INSERT/UPDATE jika benar-benar ada perubahan field.
     */
    private function syncChildOneToOne(string $modelClass, int $laporanId, array $data, bool $hasData): void
    {
        $existing = $modelClass::where('laporan_id', $laporanId)->first();
        if ($existing) {
            $existing->fill($data);
            if ($existing->isDirty()) {
                $existing->save();
            }
        } elseif ($hasData) {
            $modelClass::create(array_merge(['laporan_id' => $laporanId], $data));
        }
    }

    /**
     * Smart-diff per slot 5-menit pada tabel rsia_laporan_anestesi_pemantauan
     * supaya AuditTrail mencatat INSERT/UPDATE/DELETE secara presisi per titik waktu.
     */
    private function syncPemantauanFase(RsiaLaporanTindakanAnestesi $laporan, string $fase, array $rows, ?string $nipPetugas): void
    {
        $existingBySlot = RsiaLaporanAnestesiPemantauan::where('laporan_id', $laporan->id)
            ->where('fase', $fase)
            ->get()
            ->keyBy('slot');

        $incomingSlots = [];
        $interval = max(1, (int) ($laporan->interval_menit ?: 5));

        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }
            $slot = isset($row['slot'])
                ? (int) $row['slot']
                : (isset($row['menit_ke']) ? (int) round(((int) $row['menit_ke']) / $interval) : -1);
            if ($slot < 0) {
                continue;
            }

            $incomingSlots[$slot] = true;
            $gas = is_array($row['gas'] ?? null) ? $row['gas'] : [];
            $sim = is_array($row['simbol'] ?? null) ? $row['simbol'] : [];

            $toIntOrNull = fn ($v) => ($v === null || $v === '') ? null : (int) $v;
            $toFloatOrNull = fn ($v) => ($v === null || $v === '') ? null : round((float) $v, 1);
            $toStrOrNull = fn ($v) => ($v === null || trim((string) $v) === '') ? null : trim((string) $v);

            $attrs = [
                'no_rawat' => $laporan->no_rawat,
                'menit_ke' => isset($row['menit_ke']) ? (int) $row['menit_ke'] : ($slot * $interval),
                'waktu' => $toStrOrNull($row['waktu'] ?? null),
                'td_sistolik' => $toIntOrNull($row['td_sistolik'] ?? null),
                'td_diastolik' => $toIntOrNull($row['td_diastolik'] ?? null),
                'nadi' => $toIntOrNull($row['nadi'] ?? null),
                'respirasi' => $toIntOrNull($row['respirasi'] ?? null),
                'spo2' => $toIntOrNull($row['spo2'] ?? null),
                'suhu' => $toFloatOrNull($row['suhu'] ?? null),
                'gas_o2' => $toStrOrNull($gas['o2'] ?? null),
                'gas_n2o' => $toStrOrNull($gas['n2o'] ?? null),
                'gas_f' => $toStrOrNull($gas['f'] ?? null),
                'gas_e' => $toStrOrNull($gas['e'] ?? null),
                'anestesi_x' => !empty($sim['anestesi_x']),
                'intubasi_ekstubasi_t' => !empty($sim['intubasi_ekstubasi_t']),
                'operasi_o' => !empty($sim['operasi_o']),
                'catatan' => $toStrOrNull($row['catatan'] ?? null),
                'nip_petugas' => $nipPetugas,
            ];

            if ($existingBySlot->has($slot)) {
                /** @var RsiaLaporanAnestesiPemantauan $ex */
                $ex = $existingBySlot->get($slot);
                $ex->fill($attrs);
                if ($ex->isDirty()) {
                    $ex->save();
                }
            } else {
                RsiaLaporanAnestesiPemantauan::create(array_merge([
                    'laporan_id' => $laporan->id,
                    'fase' => $fase,
                    'slot' => $slot,
                ], $attrs));
            }
        }

        // Hapus slot yang dihapus user (lewat Eloquent model agar AuditTrail DELETE tercatat)
        foreach ($existingBySlot as $slot => $exModel) {
            if (!isset($incomingSlots[$slot])) {
                $exModel->delete();
            }
        }
    }

    public function hapus(Request $request): JsonResponse
    {
        $request->validate(['id' => 'required|integer']);

        try {
            DB::transaction(function () use ($request) {
                $record = $this->model->with(['pemantauan', 'obatPerintah', 'pemulihan'])->findOrFail($request->id);
                foreach ($record->pemantauan as $p) {
                    $p->delete();
                }
                if ($record->obatPerintah) {
                    $record->obatPerintah->delete();
                }
                if ($record->pemulihan) {
                    $record->pemulihan->delete();
                }
                $record->delete();
            });

            try {
                $this->track->deleteSql($this->model, ['id' => $request->id]);
            } catch (\Throwable $t) {
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Laporan Tindakan Anestesi beserta seluruh rincian pemantauan berhasil dihapus.',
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
        $record = $this->model->with([
            'dokterAnestesi.spesialis',
            'dokterOperator.spesialis',
            'regPeriksa.pasien',
            'regPeriksa.dokter',
            'regPeriksa.kamarInap.kamar.bangsal',
            'petugas',
            'pemantauan',
            'obatPerintah',
            'pemulihan',
        ])->findOrFail($id);

        $intraSlots = $record->pemantauan
            ->where('fase', 'intra')
            ->sortBy('slot')
            ->map(fn (RsiaLaporanAnestesiPemantauan $p) => $p->toSlotPayload())
            ->values()
            ->all();

        $rrSlots = $record->pemantauan
            ->where('fase', 'recovery')
            ->sortBy('slot')
            ->map(fn (RsiaLaporanAnestesiPemantauan $p) => $p->toSlotPayload())
            ->values()
            ->all();

        $pemulihan = $record->pemulihan;

        $intraSvg = $this->buildPhysioChartSvg(
            $intraSlots,
            $record->jam_mulai_grafik ?: ($record->anestesi_mulai ?: '08:00'),
            (int) ($record->interval_menit ?: 5),
            'intra'
        );

        $rrSvg = $this->buildPhysioChartSvg(
            $rrSlots,
            ($pemulihan->jam_mulai_grafik ?? null) ?: (($pemulihan->jam_masuk ?? null) ?: '09:00'),
            (int) ($record->interval_menit ?: 5),
            'recovery'
        );

        $pdf = Pdf::loadView('content.print.laporan_tindakan_anestesi', [
            'data' => $record,
            'intraSlots' => $intraSlots,
            'rrSlots' => $rrSlots,
            'obatPerintah' => $record->obatPerintah,
            'pemulihan' => $pemulihan,
            'intraChartDataUri' => 'data:image/svg+xml;base64,' . base64_encode($intraSvg),
            'rrChartDataUri' => 'data:image/svg+xml;base64,' . base64_encode($rrSvg),
        ])->setPaper('a4', 'portrait');

        $noRm = $record->regPeriksa->no_rkm_medis ?? 'RM';
        $filename = "RM15_Laporan_Tindakan_Anestesi_{$noRm}_{$record->id}.pdf";

        return $pdf->stream($filename);
    }

    /**
     * Render grafik pemantauan status fisiologis 5-menit menjadi SVG vektor tajam untuk DomPDF.
     */
    private function buildPhysioChartSvg(array $slots, string $startTime, int $interval, string $phase): string
    {
        $isIntra = $phase === 'intra';
        $slotMap = [];
        $maxSlot = $isIntra ? 23 : 19;
        foreach ($slots as $row) {
            if (!is_array($row)) {
                continue;
            }
            $idx = isset($row['slot']) ? (int) $row['slot'] : (isset($row['menit_ke']) ? (int) round($row['menit_ke'] / max(1, $interval)) : 0);
            if ($idx < 0) {
                continue;
            }
            $slotMap[$idx] = $row;
            if ($idx > $maxSlot) {
                $maxSlot = $idx;
            }
        }
        $totalCols = min(48, max($maxSlot + 1, $isIntra ? 24 : 20));

        $parts = explode(':', $startTime);
        $baseMins = ((int) ($parts[0] ?? 8)) * 60 + ((int) ($parts[1] ?? 0));

        $leftW = $isIntra ? 38 : 54;
        $colW = 19;
        $rightPad = 8;
        $timeH = 16;
        $gasRowH = 15;
        $evH = 16;
        $gridTop = $isIntra ? ($timeH + $gasRowH * 4 + $evH) : ($timeH + $evH);
        $gridH = 216;
        $botPad = 12;

        $w = $leftW + $totalCols * $colW + $rightPad;
        $h = $gridTop + $gridH + $botPad;

        $valToY = fn ($v) => $gridTop + $gridH - (max(0, min(240, (float) $v)) / 240.0) * $gridH;
        $tempToY = fn ($t) => $valToY(20 + ((float) $t - 33.0) * 20.0);
        $esc = fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');

        $svg = [];
        $svg[] = "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"{$w}\" height=\"{$h}\" viewBox=\"0 0 {$w} {$h}\">";
        $svg[] = "<rect x=\"0\" y=\"0\" width=\"{$w}\" height=\"{$h}\" fill=\"#ffffff\"/>";

        $svg[] = "<rect x=\"0\" y=\"0\" width=\"{$w}\" height=\"{$timeH}\" fill=\"#f3f4f6\"/>";
        $svg[] = "<text x=\"" . ($leftW - 4) . "\" y=\"11\" text-anchor=\"end\" font-family=\"DejaVu Sans, Arial\" font-size=\"7.5\" font-weight=\"bold\" fill=\"#374151\">JAM</text>";
        for ($i = 0; $i < $totalCols; $i++) {
            if ($i % 2 === 0 || $i === $totalCols - 1) {
                $tot = $baseMins + $i * $interval;
                $lbl = sprintf('%02d:%02d', intdiv($tot, 60) % 24, $tot % 60);
                $cx = $leftW + $i * $colW + $colW / 2;
                $svg[] = "<text x=\"{$cx}\" y=\"11\" text-anchor=\"middle\" font-family=\"DejaVu Sans, Arial\" font-size=\"6.8\" fill=\"#374151\">{$lbl}</text>";
            }
        }

        if ($isIntra) {
            $gases = [
                ['key' => 'o2', 'lbl' => 'O2'],
                ['key' => 'n2o', 'lbl' => 'N2O'],
                ['key' => 'f', 'lbl' => 'F'],
                ['key' => 'e', 'lbl' => 'E'],
            ];
            foreach ($gases as $rIdx => $g) {
                $ry = $timeH + $rIdx * $gasRowH;
                $svg[] = "<line x1=\"0\" y1=\"{$ry}\" x2=\"" . ($w - $rightPad) . "\" y2=\"{$ry}\" stroke=\"#9ca3af\" stroke-width=\"0.7\"/>";
                $svg[] = "<text x=\"" . ($leftW - 5) . "\" y=\"" . ($ry + 11) . "\" text-anchor=\"end\" font-family=\"DejaVu Sans, Arial\" font-size=\"8\" font-weight=\"bold\" fill=\"#111827\">{$g['lbl']}</text>";
                for ($i = 0; $i < $totalCols; $i++) {
                    $gVal = $slotMap[$i]['gas'][$g['key']] ?? '';
                    if ($gVal !== '' && $gVal !== null) {
                        $cx = $leftW + $i * $colW + $colW / 2;
                        $svg[] = "<text x=\"{$cx}\" y=\"" . ($ry + 11) . "\" text-anchor=\"middle\" font-family=\"DejaVu Sans, Arial\" font-size=\"7.2\" font-weight=\"bold\" fill=\"#1d4ed8\">" . $esc($gVal) . "</text>";
                    }
                }
            }
        }

        $evY = $gridTop - $evH;
        $svg[] = "<rect x=\"0\" y=\"{$evY}\" width=\"" . ($w - $rightPad) . "\" height=\"{$evH}\" fill=\"#f9fafb\"/>";
        $svg[] = "<line x1=\"0\" y1=\"{$evY}\" x2=\"" . ($w - $rightPad) . "\" y2=\"{$evY}\" stroke=\"#4b5563\" stroke-width=\"0.8\"/>";
        $svg[] = "<text x=\"" . ($leftW - 4) . "\" y=\"" . ($evY + 11) . "\" text-anchor=\"end\" font-family=\"DejaVu Sans, Arial\" font-size=\"7\" font-weight=\"bold\" fill=\"#4b5563\">EVT</text>";

        for ($v = 0; $v <= 240; $v += 20) {
            $y = $valToY($v);
            $svg[] = "<line x1=\"{$leftW}\" y1=\"{$y}\" x2=\"" . ($w - $rightPad) . "\" y2=\"{$y}\" stroke=\"#6b7280\" stroke-width=\"0.7\"/>";
            $svg[] = "<text x=\"" . ($leftW - 4) . "\" y=\"" . ($y + 2.8) . "\" text-anchor=\"end\" font-family=\"DejaVu Sans, Arial\" font-size=\"7.5\" fill=\"#111827\">{$v}</text>";
            if (!$isIntra && $v >= 20 && $v <= 220) {
                $tLbl = 33 + intdiv($v - 20, 20);
                $svg[] = "<text x=\"" . ($leftW - 24) . "\" y=\"" . ($y + 2.8) . "\" text-anchor=\"end\" font-family=\"DejaVu Sans, Arial\" font-size=\"7.5\" font-weight=\"bold\" fill=\"#c2410c\">{$tLbl}</text>";
            }
        }

        for ($i = 0; $i <= $totalCols; $i++) {
            $x = $leftW + $i * $colW;
            $sw = ($i % 3 === 0) ? '0.9' : '0.55';
            $svg[] = "<line x1=\"{$x}\" y1=\"{$timeH}\" x2=\"{$x}\" y2=\"" . ($gridTop + $gridH) . "\" stroke=\"#6b7280\" stroke-width=\"{$sw}\"/>";
        }

        $svg[] = "<rect x=\"{$leftW}\" y=\"{$gridTop}\" width=\"" . ($totalCols * $colW) . "\" height=\"{$gridH}\" fill=\"none\" stroke=\"#111827\" stroke-width=\"1\"/>";

        $hrPts = [];
        $rrPts = [];
        $tmpPts = [];
        for ($i = 0; $i < $totalCols; $i++) {
            if (!isset($slotMap[$i])) {
                continue;
            }
            $s = $slotMap[$i];
            $cx = $leftW + $i * $colW + $colW / 2;
            if (isset($s['nadi']) && $s['nadi'] !== null && $s['nadi'] !== '') {
                $hrPts[] = "{$cx}," . $valToY($s['nadi']);
            }
            if (isset($s['respirasi']) && $s['respirasi'] !== null && $s['respirasi'] !== '') {
                $rrPts[] = "{$cx}," . $valToY($s['respirasi']);
            }
            if (!$isIntra && isset($s['suhu']) && $s['suhu'] !== null && $s['suhu'] !== '') {
                $tmpPts[] = "{$cx}," . $tempToY($s['suhu']);
            }
        }
        if (count($hrPts) > 1) {
            $svg[] = '<polyline points="' . implode(' ', $hrPts) . '" fill="none" stroke="#dc2626" stroke-width="1.4"/>';
        }
        if (count($rrPts) > 1) {
            $svg[] = '<polyline points="' . implode(' ', $rrPts) . '" fill="none" stroke="#0d9488" stroke-width="1.2" stroke-dasharray="3 2"/>';
        }
        if (!$isIntra && count($tmpPts) > 1) {
            $svg[] = '<polyline points="' . implode(' ', $tmpPts) . '" fill="none" stroke="#ea580c" stroke-width="1.4"/>';
        }

        for ($i = 0; $i < $totalCols; $i++) {
            if (!isset($slotMap[$i])) {
                continue;
            }
            $s = $slotMap[$i];
            $cx = $leftW + $i * $colW + $colW / 2;
            $sim = is_array($s['simbol'] ?? null) ? $s['simbol'] : [];

            $evTxt = [];
            if (!empty($sim['anestesi_x'])) {
                $evTxt[] = 'X';
            }
            if (!empty($sim['intubasi_ekstubasi_t'])) {
                $evTxt[] = 'T';
            }
            if (!empty($sim['operasi_o'])) {
                $evTxt[] = '&lt;O&gt;';
            }
            if (!empty($evTxt)) {
                $svg[] = "<text x=\"{$cx}\" y=\"" . ($evY + 11.5) . "\" text-anchor=\"middle\" font-family=\"DejaVu Sans, Arial\" font-size=\"8\" font-weight=\"bold\" fill=\"#111827\">" . implode(' ', $evTxt) . "</text>";
            }

            $sbp = isset($s['td_sistolik']) && $s['td_sistolik'] !== '' && $s['td_sistolik'] !== null ? (float) $s['td_sistolik'] : null;
            $dbp = isset($s['td_diastolik']) && $s['td_diastolik'] !== '' && $s['td_diastolik'] !== null ? (float) $s['td_diastolik'] : null;
            if ($sbp !== null && $dbp !== null) {
                $yS = $valToY($sbp);
                $yD = $valToY($dbp);
                $svg[] = "<line x1=\"{$cx}\" y1=\"{$yS}\" x2=\"{$cx}\" y2=\"{$yD}\" stroke=\"#1d4ed8\" stroke-width=\"1.1\"/>";
            }
            if ($sbp !== null) {
                $yS = $valToY($sbp);
                $svg[] = "<path d=\"M " . ($cx - 4) . " " . ($yS - 4.5) . " L {$cx} " . ($yS + 0.5) . " L " . ($cx + 4) . " " . ($yS - 4.5) . "\" fill=\"none\" stroke=\"#1d4ed8\" stroke-width=\"1.5\"/>";
            }
            if ($dbp !== null) {
                $yD = $valToY($dbp);
                $svg[] = "<path d=\"M " . ($cx - 4) . " " . ($yD + 4.5) . " L {$cx} " . ($yD - 0.5) . " L " . ($cx + 4) . " " . ($yD + 4.5) . "\" fill=\"none\" stroke=\"#1d4ed8\" stroke-width=\"1.5\"/>";
            }
            if (isset($s['nadi']) && $s['nadi'] !== null && $s['nadi'] !== '') {
                $yH = $valToY($s['nadi']);
                $svg[] = "<circle cx=\"{$cx}\" cy=\"{$yH}\" r=\"3\" fill=\"#dc2626\"/>";
            }
            if (isset($s['respirasi']) && $s['respirasi'] !== null && $s['respirasi'] !== '') {
                $yR = $valToY($s['respirasi']);
                $svg[] = "<circle cx=\"{$cx}\" cy=\"{$yR}\" r=\"3\" fill=\"#ffffff\" stroke=\"#0d9488\" stroke-width=\"1.4\"/>";
            }
            if (!$isIntra && isset($s['suhu']) && $s['suhu'] !== null && $s['suhu'] !== '') {
                $yT = $tempToY($s['suhu']);
                $svg[] = "<polygon points=\"{$cx}," . ($yT - 3.5) . " " . ($cx + 3.5) . ",{$yT} {$cx}," . ($yT + 3.5) . " " . ($cx - 3.5) . ",{$yT}\" fill=\"#ea580c\"/>";
            }
        }

        $svg[] = '</svg>';
        return implode('', $svg);
    }
}
