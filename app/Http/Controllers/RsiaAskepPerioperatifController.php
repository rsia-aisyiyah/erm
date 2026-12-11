<?php

namespace App\Http\Controllers;

use App\Models\BookingOperasi;
use App\Models\RegPeriksa;
use App\Models\RsiaAskepPerioperatif;
use App\Models\RsiaAskepPerioperatifDurante;
use App\Models\RsiaAskepPerioperatifPost;
use App\Models\RsiaAskepPerioperatifPre;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RsiaAskepPerioperatifController extends Controller
{
    private function normalizeNoRawat(?string $noRawat): string
    {
        return str_replace('-', '/', trim((string) $noRawat));
    }

    private function upsertParent(Request $request, string $noRawat): RsiaAskepPerioperatif
    {
        $pegawai = session()->get('pegawai');
        $askep = null;
        if ($request->filled('askep_id')) {
            $askep = RsiaAskepPerioperatif::where('id', $request->askep_id)
                ->where('no_rawat', $noRawat)
                ->first();
        }
        if (!$askep) {
            $askep = new RsiaAskepPerioperatif();
            $askep->no_rawat = $noRawat;
            $askep->nip_perawat = $pegawai?->nik;
            $askep->nm_perawat = $pegawai?->nama;
        }

        if ($request->filled('tgl_operasi')) {
            $askep->tgl_operasi = $request->tgl_operasi;
        } elseif (!$askep->tgl_operasi) {
            $askep->tgl_operasi = BookingOperasi::where('no_rawat', $noRawat)->value('tanggal') ?: date('Y-m-d');
        }
        if ($request->has('diagnosa_pre_op')) {
            $askep->diagnosa_pre_op = $request->diagnosa_pre_op;
        }
        if ($request->has('diagnosa_post_op')) {
            $askep->diagnosa_post_op = $request->diagnosa_post_op;
        }
        $askep->save();

        return $askep;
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

        $items = RsiaAskepPerioperatif::with(['preOperatif', 'duranteOperatif', 'postOperatif'])
            ->where('no_rawat', $noRawat)
            ->orderByDesc('tgl_operasi')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'status' => true,
            'reg_periksa' => $regPeriksa,
            'items' => $items,
        ]);
    }

    public function savePre(Request $request): JsonResponse
    {
        $request->validate(['no_rawat' => 'required']);
        $noRawat = $this->normalizeNoRawat($request->no_rawat);
        $pegawai = session()->get('pegawai');

        DB::beginTransaction();
        try {
            $askep = $this->upsertParent($request, $noRawat);
            $pre = RsiaAskepPerioperatifPre::updateOrCreate(
                ['askep_id' => $askep->id],
                [
                    'data_pre' => $request->input('data_pre', []),
                    'nip_perawat' => $pegawai?->nik,
                    'nm_perawat' => $pegawai?->nama,
                    'waktu_simpan' => Carbon::now(),
                ]
            );
            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Data Keperawatan Pre Operatif berhasil disimpan.',
                'askep_id' => $askep->id,
                'data' => $pre,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => 'Gagal menyimpan Pre Operatif: ' . $e->getMessage()], 500);
        }
    }

    public function saveDurante(Request $request): JsonResponse
    {
        $request->validate(['no_rawat' => 'required']);
        $noRawat = $this->normalizeNoRawat($request->no_rawat);
        $pegawai = session()->get('pegawai');

        DB::beginTransaction();
        try {
            $askep = $this->upsertParent($request, $noRawat);
            $durante = RsiaAskepPerioperatifDurante::updateOrCreate(
                ['askep_id' => $askep->id],
                [
                    'data_durante' => $request->input('data_durante', []),
                    'nip_perawat' => $pegawai?->nik,
                    'nm_perawat' => $pegawai?->nama,
                    'waktu_simpan' => Carbon::now(),
                ]
            );
            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Data Keperawatan Durante Operatif berhasil disimpan.',
                'askep_id' => $askep->id,
                'data' => $durante,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => 'Gagal menyimpan Durante Operatif: ' . $e->getMessage()], 500);
        }
    }

    public function savePost(Request $request): JsonResponse
    {
        $request->validate(['no_rawat' => 'required']);
        $noRawat = $this->normalizeNoRawat($request->no_rawat);
        $pegawai = session()->get('pegawai');

        DB::beginTransaction();
        try {
            $askep = $this->upsertParent($request, $noRawat);
            $post = RsiaAskepPerioperatifPost::updateOrCreate(
                ['askep_id' => $askep->id],
                [
                    'data_post' => $request->input('data_post', []),
                    'nip_perawat' => $pegawai?->nik,
                    'nm_perawat' => $pegawai?->nama,
                    'waktu_simpan' => Carbon::now(),
                ]
            );
            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Data Keperawatan Post Operatif berhasil disimpan.',
                'askep_id' => $askep->id,
                'data' => $post,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => 'Gagal menyimpan Post Operatif: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(Request $request): JsonResponse
    {
        $request->validate(['askep_id' => 'required|integer']);
        $askep = RsiaAskepPerioperatif::with(['preOperatif', 'duranteOperatif', 'postOperatif'])
            ->find($request->askep_id);
        if (!$askep) {
            return response()->json(['status' => false, 'message' => 'Data tidak ditemukan.'], 404);
        }
        $askep->preOperatif?->delete();
        $askep->duranteOperatif?->delete();
        $askep->postOperatif?->delete();
        $askep->delete();

        return response()->json([
            'status' => true,
            'message' => 'Asuhan Keperawatan Perioperatif berhasil dihapus.',
        ]);
    }
}
