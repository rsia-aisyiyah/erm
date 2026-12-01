<?php

namespace App\Http\Controllers;

use App\Models\PermintaanLab;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class PermintaanLabController extends Controller
{
    protected $permintaan;
    protected $track;
    public function __construct()
    {
        $this->permintaan = new PermintaanLab();
        $this->track = new TrackerSqlController();
    }
    function getNomor(): string
    {
        $permintaan = $this->permintaan
            ->where('tgl_permintaan', date('Y-m-d'))
            ->select('noorder')->orderBy('noorder', 'desc')->first();
        if ($permintaan == null) {
            $now = date('Ymd');
            $nomor = "PK{$now}0001";
        } else {
            $arrString = explode('PK', $permintaan->noorder);
            $nomor = (int) $arrString[1] + 1;
            $nomor = "PK{$nomor}";
        }
        return $nomor;
    }

    function create(Request $request): JsonResponse
    {
        $data = [
            'noorder' => $this->getNomor(),
            'no_rawat' => $request->no_rawat,
            'tgl_permintaan' => date('Y-m-d'),
            'jam_permintaan' => date('H:i:s'),
            'dokter_perujuk' => $request->kd_dokter,
            'status' => $request->status,
            'informasi_tambahan' => $request->informasi_tambahan,
            'diagnosa_klinis' => $request->diagnosa_klinis,
        ];
        try {
            $permintaan = $this->permintaan->create($data);
            if ($permintaan) {
                $this->track->insertSql($this->permintaan, $data);
            }
            return response()->json([
                'status' => true,
                'message' => $permintaan->noorder
            ]);
        } catch (QueryException $e) {
            return response()->json($e->errorInfo, 500);
        }
    }

    function get(Request $request)
    {
        $permintaan = $this->permintaan->with([
            'pemeriksaan' => function ($q) {
                return $q->with(['jenis', 'detail.item', 'detail.dokter']);
            },
            'hasil' => function ($q) {
                return $q->with([
                    'jnsPerawatanLab',
                    'detail.template' => function ($q) {
                        return $q->orderBy('urut');
                    },
                    'saranKesan',
                    'petugas',
                    'dokter'
                ]);
            },
            'saranKesan',
            'pasien',
            'dokter:kd_dokter,nm_dokter',
            'regPeriksa' => function ($q) {
                return $q->select('no_rawat', 'no_rkm_medis', 'umurdaftar', 'sttsumur')
                    ->with([
                        'kamarInap' => function ($kq) {
                            $kq->select('no_rawat', 'diagnosa_awal', 'stts_pulang', 'tgl_masuk', 'jam_masuk')
                                ->orderBy('tgl_masuk', 'desc')
                                ->orderBy('jam_masuk', 'desc');
                        },
                        'diagnosaPasien' => function ($dq) {
                            $dq->select('no_rawat', 'kd_penyakit', 'prioritas')
                                ->with('penyakit:kd_penyakit,nm_penyakit')
                                ->orderBy('prioritas', 'asc');
                        },
                    ]);
            },
            'detailSaran' => function ($q) {
                $q->join('dokter', 'rsia_saran_kesan.kd_dokter', '=', 'dokter.kd_dokter')
                    ->select(['noorder', 'created_at', 'updated_at', 'dokter.kd_dokter', 'dokter.nm_dokter', 'saran', 'kesan']);
            }
        ])->orderBy('noorder', 'desc');

        if ($request->noorder) {
            $permintaan = $permintaan->where('noorder', $request->noorder)
                ->first();
        } else if ($request->tgl_hasil && $request->jam_hasil) {

            $permintaan = $permintaan->where('no_rawat', $request->no_rawat)
                ->where('tgl_permintaan', $request->tgl_hasil)
                ->where('jam_permintaan', $request->jam_hasil)
                ->first();
        } else {
            $permintaan = $permintaan->where('no_rawat', $request->no_rawat)
                ->get();
        }
        return response()->json($permintaan);
    }

    function getDataTable(Request $request)
    {
        $permintaan = $this->permintaan->with([
            'pemeriksaan.jenis',
            'regPeriksa' => function ($q) {
                return $q->with(['pasien', 'penjab']);
            },
            'dokter'
        ]);


        if ($request) {
            $permintaan->whereBetween('tgl_permintaan', [date('Y-m-d', strtotime($request->tgl_pertama)), date('Y-m-d', strtotime($request->tgl_kedua))]);
        } else {
            $permintaan->where('tgl_permintaan', date('Y-m-d'));
        }
        return DataTables::of($permintaan)
            ->filter(function ($query) use ($request) {
                if ($request->has('search') && $request->get('search')['value']) {
                    return $query->whereHas('regPeriksa.pasien', function ($query) use ($request) {
                        $query->where('nm_pasien', 'like', '%' . $request->get('search')['value'] . '%')
                            ->orWhere('no_rkm_medis', 'like', '%' . $request->get('search')['value'] . '%');
                    })->orWhere('noorder', 'like', '%' . $request->get('search')['value'] . '%')
                        ->orWhere('no_rawat', 'like', '%' . $request->get('search')['value'] . '%');
                }
            })
            ->make(true);
    }

    // public function getHasilPermintaanDoesntHaveSaran()
    // {
    //     $query = PermintaanLab::whereDoesntHave('detailSaran')
    //         ->whereHas('hasil')
    //         ->with([
    //             'pasien',
    //             'hasil' => function ($q) {
    //                 $q->join('jns_perawatan_lab', 'jns_perawatan_lab.kd_jenis_prw', '=', 'periksa_lab.kd_jenis_prw')
    //                     ->select(['periksa_lab.*', 'jns_perawatan_lab.nm_perawatan']);
    //             }
    //         ])
    //         ->whereMonth('tgl_permintaan', date('m'))
    //         ->whereYear('tgl_permintaan', date('Y'))
    //         ->get();

    //     return $query;
    // }

}
