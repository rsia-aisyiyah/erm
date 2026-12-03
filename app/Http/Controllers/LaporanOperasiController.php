<?php

namespace App\Http\Controllers;

use App\Models\RsiaOperasiSafe;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanOperasiController extends Controller
{
    protected $carbon;

    public function __construct()
    {
        $this->carbon = new Carbon();
    }

    private function formatTanggalSafe(?string $value): string
    {
        $val = trim((string) ($value ?? ''));
        if ($val === '' || $val === '-' || str_starts_with($val, '0000-00-00')) {
            return '-';
        }
        try {
            return $this->carbon->parse($val)->translatedFormat('d F Y H:i:s');
        } catch (\Throwable $e) {
            return $val;
        }
    }

    private function queryOperasiSafe(string $noRawat): ?RsiaOperasiSafe
    {
        return RsiaOperasiSafe::with([
            'paketOperasi',
            'operatorSatu',
            'asistenOperatorSatu',
            'asistenOperatorDua',
            'dokterAnak',
            'dokterAnestesi',
            'asistenAnestesiPetugas',
            'onloopPetugas',
        ])->where('no_rawat', $noRawat)->first();
    }

    private function buildResponsePayload(RsiaOperasiSafe $laporan): array
    {
        $laporanHtml = nl2br(e($laporan->laporan_operasi ?: '-'));

        return [
            'no_rawat' => $laporan->no_rawat,
            'tanggal' => $this->formatTanggalSafe($laporan->tgl_operasi),
            'selesaioperasi' => $this->formatTanggalSafe($laporan->tgl_selesai),
            'tgl_operasi' => $laporan->tgl_operasi,
            'tgl_selesai' => $laporan->tgl_selesai,
            'kategori' => $laporan->kategori ?: '-',
            'jenis_anestesi' => $laporan->jenis_anestesi ?: '-',
            'laporan_operasi' => $laporanHtml,
            'diagnosa_preop' => $laporan->diagnosa_preop ?: '-',
            'diagnosa_postop' => $laporan->diagnosa_postop ?: '-',
            'permintaan_pa' => $laporan->pemeriksaan_pa ?: '-',
            'pemeriksaan_pa' => $laporan->pemeriksaan_pa ?: '-',
            'jaringan_dieksekusi' => $laporan->jaringan_insisi ?: '-',
            'jaringan_insisi' => $laporan->jaringan_insisi ?: '-',
            'selesai' => $laporan->diagnosa_postop ?: '-',
            'operasi' => [
                'kode_paket' => $laporan->kode_paket,
                'kategori' => $laporan->kategori ?: '-',
                'jenis_anestesi' => $laporan->jenis_anestesi ?: '-',
                'paket_operasi' => $laporan->paketOperasi,
                'op1' => $laporan->operatorSatu,
                'operator_satu' => $laporan->operatorSatu,
                'asistenop1' => $laporan->asistenOperatorSatu,
                'asisten_operator_satu' => $laporan->asistenOperatorSatu,
                'asistenop2' => $laporan->asistenOperatorDua,
                'asisten_operator_dua' => $laporan->asistenOperatorDua,
                'dokter_anestesi' => $laporan->dokterAnestesi,
                'dokter_anak' => $laporan->dokterAnak,
                'asisten_anestesi' => $laporan->asistenAnestesiPetugas,
                'onloop' => $laporan->onloopPetugas,
            ],
        ];
    }

    public function get($noRawat)
    {
        $noRawat = str_replace('-', '/', $noRawat);
        $laporan = $this->queryOperasiSafe($noRawat);

        if (!$laporan) {
            return response()->json([]);
        }

        return response()->json($this->buildResponsePayload($laporan));
    }

    public function show(Request $request)
    {
        $noRawat = str_replace('-', '/', (string) $request->no_rawat);
        $laporan = $this->queryOperasiSafe($noRawat);

        if (!$laporan) {
            return response()->json([]);
        }

        return response()->json($this->buildResponsePayload($laporan));
    }
}
