<?php

namespace App\Http\Controllers;

use App\Models\BookingOperasi;
use App\Models\Dokter;
use App\Models\Petugas;
use App\Models\RegPeriksa;
use App\Models\RsiaSscSignIn;
use App\Models\RsiaSscSignOut;
use App\Models\RsiaSscTimeOut;
use App\Models\RsiaSurgicalSafetyChecklist;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RsiaSurgicalSafetyChecklistController extends Controller
{
    private function normalizeNoRawat(?string $noRawat): string
    {
        return str_replace('-', '/', trim((string) $noRawat));
    }

    private function upsertParentChecklist(Request $request, string $noRawat): RsiaSurgicalSafetyChecklist
    {
        $pegawai = session()->get('pegawai');
        $nik = $pegawai?->nik;

        $checklist = null;
        if ($request->filled('checklist_id')) {
            $checklist = RsiaSurgicalSafetyChecklist::where('id', $request->checklist_id)
                ->where('no_rawat', $noRawat)
                ->first();
        }
        if (!$checklist) {
            $checklist = new RsiaSurgicalSafetyChecklist();
            $checklist->no_rawat = $noRawat;
            $checklist->created_by = $nik;
        }
        $checklist->updated_by = $nik;

        if ($request->filled('tanggal_operasi')) {
            $checklist->tanggal_operasi = $request->tanggal_operasi;
        } elseif (!$checklist->tanggal_operasi) {
            $checklist->tanggal_operasi = BookingOperasi::where('no_rawat', $noRawat)->value('tanggal') ?: date('Y-m-d');
        }

        if ($request->has('ruang')) {
            $checklist->ruang = $request->ruang;
        }
        if ($request->has('diagnosa')) {
            $checklist->diagnosa = $request->diagnosa;
        }

        $checklist->save();

        return $checklist;
    }

    public function show(Request $request): JsonResponse
    {
        $noRawat = $this->normalizeNoRawat($request->query('no_rawat', ''));
        if ($noRawat === '') {
            return response()->json(['status' => false, 'message' => 'Nomor rawat wajib diisi.'], 422);
        }

        $regPeriksa = RegPeriksa::with([
            'pasien',
            'dokter',
            'poliklinik',
            'kamarInap' => function ($q) {
                $q->where('stts_pulang', '!=', 'Pindah Kamar')->with('kamar.bangsal');
            },
        ])->where('no_rawat', $noRawat)->first();

        if (!$regPeriksa) {
            return response()->json(['status' => false, 'message' => 'Data registrasi tidak ditemukan.'], 404);
        }

        $checklists = RsiaSurgicalSafetyChecklist::with(['signIn', 'timeOut', 'signOut'])
            ->where('no_rawat', $noRawat)
            ->orderByDesc('tanggal_operasi')
            ->orderByDesc('id')
            ->get();

        $booking = BookingOperasi::with(['paketOperasi', 'dokter'])
            ->where('no_rawat', $noRawat)
            ->orderByDesc('tanggal')
            ->first();

        return response()->json([
            'status' => true,
            'reg_periksa' => $regPeriksa,
            'booking' => $booking,
            'checklist' => $checklists->first(),
            'checklists' => $checklists,
        ]);
    }

    public function saveSignIn(Request $request): JsonResponse
    {
        $request->validate([
            'no_rawat' => 'required',
        ]);

        $noRawat = $this->normalizeNoRawat($request->no_rawat);

        DB::beginTransaction();
        try {
            $checklist = $this->upsertParentChecklist($request, $noRawat);

            $kdAnestesi = $request->kd_anestesi ?: null;
            $nmAnestesi = $request->nm_anestesi ?: ($kdAnestesi ? Dokter::where('kd_dokter', $kdAnestesi)->value('nm_dokter') : null);
            $nipSirkuler = $request->nip_perawat_sirkuler ?: null;
            $nmSirkuler = $request->nm_perawat_sirkuler ?: ($nipSirkuler ? Petugas::where('nip', $nipSirkuler)->value('nama') : null);

            $signIn = RsiaSscSignIn::updateOrCreate(
                ['checklist_id' => $checklist->id],
                [
                    'konfirmasi_identitas_gelang' => $request->konfirmasi_identitas_gelang ?: null,
                    'konfirmasi_lokasi_operasi' => $request->konfirmasi_lokasi_operasi ?: null,
                    'konfirmasi_prosedur' => $request->konfirmasi_prosedur ?: null,
                    'konfirmasi_persetujuan_operasi' => $request->konfirmasi_persetujuan_operasi ?: null,
                    'lokasi_operasi_diberi_tanda' => $request->lokasi_operasi_diberi_tanda ?: null,
                    'lokasi_operasi_tidak_dapat_dilakukan' => $request->lokasi_operasi_tidak_dapat_dilakukan ?: null,
                    'mesin_obat_anestesi_lengkap' => $request->mesin_obat_anestesi_lengkap ?: null,
                    'pulse_oximeter_berfungsi' => $request->pulse_oximeter_berfungsi ?: null,
                    'riwayat_alergi' => $request->riwayat_alergi ?: null,
                    'kesulitan_bernapas_risiko_aspirasi' => $request->kesulitan_bernapas_risiko_aspirasi ?: null,
                    'risiko_kehilangan_darah' => $request->risiko_kehilangan_darah ?: null,
                    'dua_akses_intravena' => $request->dua_akses_intravena ?: null,
                    'kd_anestesi' => $kdAnestesi,
                    'nm_anestesi' => $nmAnestesi,
                    'nip_perawat_sirkuler' => $nipSirkuler,
                    'nm_perawat_sirkuler' => $nmSirkuler,
                    'waktu_simpan' => Carbon::now(),
                ]
            );

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Bagian SIGN IN berhasil disimpan.',
                'checklist_id' => $checklist->id,
                'data' => $signIn,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Gagal menyimpan Sign In: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function saveTimeOut(Request $request): JsonResponse
    {
        $request->validate([
            'no_rawat' => 'required',
        ]);

        $noRawat = $this->normalizeNoRawat($request->no_rawat);

        DB::beginTransaction();
        try {
            $checklist = $this->upsertParentChecklist($request, $noRawat);

            $nipSirkuler = $request->nip_perawat_sirkuler ?: null;
            $nmSirkuler = $request->nm_perawat_sirkuler ?: ($nipSirkuler ? Petugas::where('nip', $nipSirkuler)->value('nama') : null);

            $timeOut = RsiaSscTimeOut::updateOrCreate(
                ['checklist_id' => $checklist->id],
                [
                    'menyebutkan_nama_peran_tim' => $request->menyebutkan_nama_peran_tim ?: null,
                    'konfirmasi_nama_pasien' => $request->konfirmasi_nama_pasien ?: null,
                    'konfirmasi_prosedur' => $request->konfirmasi_prosedur ?: null,
                    'konfirmasi_lokasi_insisi' => $request->konfirmasi_lokasi_insisi ?: null,
                    'profilaksis_antibiotik_30_menit' => $request->profilaksis_antibiotik_30_menit ?: null,
                    'profilaksis_diberikan_oleh' => $request->profilaksis_diberikan_oleh ?: null,
                    'bedah_kesulitan_antisipasi' => $request->bedah_kesulitan_antisipasi ?: null,
                    'bedah_estimasi_lama_jam' => $request->bedah_estimasi_lama_jam ?: null,
                    'bedah_perkiraan_kehilangan_darah_cc' => $request->bedah_perkiraan_kehilangan_darah_cc ?: null,
                    'anestesi_masalah_khusus' => $request->anestesi_masalah_khusus ?: null,
                    'anestesi_cek_alat_steril' => $request->anestesi_cek_alat_steril ?: null,
                    'anestesi_alat_khusus' => $request->anestesi_alat_khusus ?: null,
                    'nip_perawat_sirkuler' => $nipSirkuler,
                    'nm_perawat_sirkuler' => $nmSirkuler,
                    'waktu_simpan' => Carbon::now(),
                ]
            );

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Bagian TIME OUT berhasil disimpan.',
                'checklist_id' => $checklist->id,
                'data' => $timeOut,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Gagal menyimpan Time Out: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function saveSignOut(Request $request): JsonResponse
    {
        $request->validate([
            'no_rawat' => 'required',
        ]);

        $noRawat = $this->normalizeNoRawat($request->no_rawat);

        DB::beginTransaction();
        try {
            $checklist = $this->upsertParentChecklist($request, $noRawat);

            $kdAnestesi = $request->kd_anestesi ?: null;
            $nmAnestesi = $request->nm_anestesi ?: ($kdAnestesi ? Dokter::where('kd_dokter', $kdAnestesi)->value('nm_dokter') : null);
            $kdOperator = $request->kd_operator ?: null;
            $nmOperator = $request->nm_operator ?: ($kdOperator ? Dokter::where('kd_dokter', $kdOperator)->value('nm_dokter') : null);
            $nipSirkuler = $request->nip_perawat_sirkuler ?: null;
            $nmSirkuler = $request->nm_perawat_sirkuler ?: ($nipSirkuler ? Petugas::where('nip', $nipSirkuler)->value('nama') : null);

            $signOut = RsiaSscSignOut::updateOrCreate(
                ['checklist_id' => $checklist->id],
                [
                    'konfirmasi_nama_prosedur' => $request->konfirmasi_nama_prosedur ?: null,
                    'nama_prosedur_tindakan' => $request->nama_prosedur_tindakan ?: null,
                    'jumlah_instrumen_kassa_jarum_sesuai' => $request->jumlah_instrumen_kassa_jarum_sesuai ?: null,
                    'instrumen_pra' => $request->instrumen_pra ?: null,
                    'instrumen_intra' => $request->instrumen_intra ?: null,
                    'instrumen_tambah' => $request->instrumen_tambah ?: null,
                    'instrumen_pasca' => $request->instrumen_pasca ?: null,
                    'kassa_lipat_pra' => $request->kassa_lipat_pra ?: null,
                    'kassa_lipat_intra' => $request->kassa_lipat_intra ?: null,
                    'kassa_lipat_tambah' => $request->kassa_lipat_tambah ?: null,
                    'kassa_lipat_pasca' => $request->kassa_lipat_pasca ?: null,
                    'kassa_usus_pra' => $request->kassa_usus_pra ?: null,
                    'kassa_usus_intra' => $request->kassa_usus_intra ?: null,
                    'kassa_usus_tambah' => $request->kassa_usus_tambah ?: null,
                    'kassa_usus_pasca' => $request->kassa_usus_pasca ?: null,
                    'jarum_pra' => $request->jarum_pra ?: null,
                    'jarum_intra' => $request->jarum_intra ?: null,
                    'jarum_tambah' => $request->jarum_tambah ?: null,
                    'jarum_pasca' => $request->jarum_pasca ?: null,
                    'spesimen_diberi_label' => $request->spesimen_diberi_label ?: null,
                    'masalah_peralatan_operasi' => $request->masalah_peralatan_operasi ?: null,
                    'pesan_khusus_rr' => $request->pesan_khusus_rr ?: null,
                    'kd_anestesi' => $kdAnestesi,
                    'nm_anestesi' => $nmAnestesi,
                    'kd_operator' => $kdOperator,
                    'nm_operator' => $nmOperator,
                    'nip_perawat_sirkuler' => $nipSirkuler,
                    'nm_perawat_sirkuler' => $nmSirkuler,
                    'waktu_simpan' => Carbon::now(),
                ]
            );

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Bagian SIGN OUT berhasil disimpan.',
                'checklist_id' => $checklist->id,
                'data' => $signOut,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Gagal menyimpan Sign Out: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function cetak($no_rawat, Request $request)
    {
        $noRawat = $this->normalizeNoRawat($no_rawat);

        $regPeriksa = RegPeriksa::with([
            'pasien',
            'poliklinik',
            'kamarInap' => function ($q) {
                $q->where('stts_pulang', '!=', 'Pindah Kamar')->with('kamar.bangsal');
            },
        ])->where('no_rawat', $noRawat)->firstOrFail();

        $query = RsiaSurgicalSafetyChecklist::with(['signIn', 'timeOut', 'signOut'])
            ->where('no_rawat', $noRawat);
        if ($request->filled('checklist_id')) {
            $query->where('id', $request->query('checklist_id'));
        } else {
            $query->orderByDesc('tanggal_operasi')->orderByDesc('id');
        }
        $checklist = $query->first();

        $pdf = Pdf::loadView('content.print.surgical_safety_checklist', [
            'regPeriksa' => $regPeriksa,
            'pasien' => $regPeriksa->pasien,
            'checklist' => $checklist,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('surgical_safety_checklist_' . str_replace('/', '_', $noRawat) . '.pdf');
    }

    public function destroy(Request $request): JsonResponse
    {
        $request->validate([
            'checklist_id' => 'required|integer',
        ]);

        $checklist = RsiaSurgicalSafetyChecklist::with(['signIn', 'timeOut', 'signOut'])
            ->where('id', $request->checklist_id)
            ->first();

        if (!$checklist) {
            return response()->json(['status' => false, 'message' => 'Data checklist tidak ditemukan.'], 404);
        }

        $nikLogin = trim((string) (session()->get('pegawai')->nik ?? ''));
        $creatorNik = trim((string) ($checklist->created_by ?? ''));

        if ($nikLogin === '' || $creatorNik === '' || $nikLogin !== $creatorNik) {
            return response()->json([
                'status' => false,
                'message' => 'Akses ditolak: hanya pembuat pertama kali (' . ($creatorNik ?: '-') . ') yang dapat menghapus checklist ini.',
            ], 403);
        }

        DB::beginTransaction();
        try {
            $checklist->signIn?->delete();
            $checklist->timeOut?->delete();
            $checklist->signOut?->delete();
            $checklist->delete();
            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Surgical Safety Checklist berhasil dihapus.',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Gagal menghapus checklist: ' . $e->getMessage(),
            ], 500);
        }
    }
}
