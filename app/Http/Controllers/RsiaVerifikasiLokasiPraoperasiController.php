<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\RegPeriksa;
use App\Models\RsiaVerifikasiLokasiPraoperasi;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RsiaVerifikasiLokasiPraoperasiController extends Controller
{
    private function normalizeNoRawat(?string $noRawat): string
    {
        return str_replace('-', '/', trim((string) $noRawat));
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

        $items = RsiaVerifikasiLokasiPraoperasi::where('no_rawat', $noRawat)
            ->orderByDesc('tanggal_asesmen')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'status' => true,
            'reg_periksa' => $regPeriksa,
            'items' => $items,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'no_rawat' => 'required',
        ]);

        $noRawat = $this->normalizeNoRawat($request->no_rawat);
        $pegawai = session()->get('pegawai');

        $kdOp = $request->kd_dokter_operator ?: null;
        $nmOp = $kdOp ? Dokter::where('kd_dokter', $kdOp)->value('nm_dokter') : null;
        $kdAn = $request->kd_dokter_anestesi ?: null;
        $nmAn = $kdAn ? Dokter::where('kd_dokter', $kdAn)->value('nm_dokter') : null;

        $record = null;
        if ($request->filled('id')) {
            $record = RsiaVerifikasiLokasiPraoperasi::where('id', $request->id)
                ->where('no_rawat', $noRawat)
                ->first();
        }

        if (!$record) {
            $record = new RsiaVerifikasiLokasiPraoperasi();
            $record->no_rawat = $noRawat;
            $record->status_verif_operator = 'Belum';
            $record->status_verif_anestesi = 'Belum';
        } else {
            if ($record->kd_dokter_operator !== $kdOp) {
                $record->status_verif_operator = 'Belum';
                $record->waktu_verif_operator = null;
            }
            if ($record->kd_dokter_anestesi !== $kdAn) {
                $record->status_verif_anestesi = 'Belum';
                $record->waktu_verif_anestesi = null;
            }
        }

        $record->ruang = $request->ruang ?: null;
        $record->tanggal_asesmen = $request->tanggal_asesmen ?: date('Y-m-d');
        $record->jam_asesmen = $request->jam_asesmen ?: date('H:i:s');
        $record->data_form = $request->input('data_form', []);
        $record->img_depan = $request->img_depan ?: null;
        $record->img_belakang = $request->img_belakang ?: null;
        $record->img_kanan = $request->img_kanan ?: null;
        $record->img_kiri = $request->img_kiri ?: null;
        $record->deskripsi_singkat = $request->deskripsi_singkat ?: null;
        $record->nama_pasien_keluarga = $request->nama_pasien_keluarga ?: null;
        $record->kd_dokter_operator = $kdOp;
        $record->nm_dokter_operator = $nmOp;
        $record->kd_dokter_anestesi = $kdAn;
        $record->nm_dokter_anestesi = $nmAn;
        $record->nip_perawat = $pegawai?->nik;
        $record->nm_perawat = $pegawai?->nama;
        $record->save();

        return response()->json([
            'status' => true,
            'message' => 'Lembar Verifikasi & Penandaan Lokasi Praoperasi berhasil disimpan.',
            'data' => $record,
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $request->validate(['id' => 'required|integer']);
        $record = RsiaVerifikasiLokasiPraoperasi::find($request->id);
        if (!$record) {
            return response()->json(['status' => false, 'message' => 'Data tidak ditemukan.'], 404);
        }
        $record->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data Verifikasi & Penandaan Lokasi Praoperasi berhasil dihapus.',
        ]);
    }

    public function listPendingNotif(): JsonResponse
    {
        $nik = trim((string) (session()->get('pegawai')->nik ?? ''));
        if ($nik === '') {
            return response()->json(['status' => true, 'data' => []]);
        }

        $items = RsiaVerifikasiLokasiPraoperasi::with(['regPeriksa.pasien'])
            ->where(function ($q) use ($nik) {
                $q->where(function ($sub) use ($nik) {
                    $sub->where('kd_dokter_operator', $nik)->where('status_verif_operator', 'Belum');
                })->orWhere(function ($sub) use ($nik) {
                    $sub->where('kd_dokter_anestesi', $nik)->where('status_verif_anestesi', 'Belum');
                });
            })
            ->orderByDesc('id')
            ->get()
            ->map(function ($item) use ($nik) {
                $roles = [];
                if ($item->kd_dokter_operator === $nik && $item->status_verif_operator === 'Belum') {
                    $roles[] = 'DPJP Operator';
                }
                if ($item->kd_dokter_anestesi === $nik && $item->status_verif_anestesi === 'Belum') {
                    $roles[] = 'DPJP Anestesi';
                }
                $item->peran_verifikasi = implode(' & ', $roles);
                return $item;
            });

        return response()->json([
            'status' => true,
            'data' => $items,
        ]);
    }

    public function verifikasiDokter(Request $request): JsonResponse
    {
        $request->validate(['id' => 'required|integer']);
        $nik = trim((string) (session()->get('pegawai')->nik ?? ''));
        $record = RsiaVerifikasiLokasiPraoperasi::find($request->id);
        if (!$record) {
            return response()->json(['status' => false, 'message' => 'Data tidak ditemukan.'], 404);
        }

        $verified = false;
        if ($record->kd_dokter_operator === $nik) {
            $record->status_verif_operator = 'Terverifikasi';
            $record->waktu_verif_operator = Carbon::now();
            $verified = true;
        }
        if ($record->kd_dokter_anestesi === $nik) {
            $record->status_verif_anestesi = 'Terverifikasi';
            $record->waktu_verif_anestesi = Carbon::now();
            $verified = true;
        }

        if (!$verified) {
            return response()->json([
                'status' => false,
                'message' => 'Anda tidak terdaftar sebagai DPJP Operator maupun DPJP Anestesi pada lembar ini.',
            ], 403);
        }

        $record->save();

        return response()->json([
            'status' => true,
            'message' => 'Verifikasi lokasi praoperasi berhasil dicatat.',
            'data' => $record,
        ]);
    }
}
