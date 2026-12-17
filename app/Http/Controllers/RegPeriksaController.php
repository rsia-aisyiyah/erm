<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Pasien;
use App\Models\RegPeriksa;
use App\Models\EstimasiPoli;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class RegPeriksaController extends Controller
{
    public $tanggal;
    public $track;
    public $regPeriksa;
    public function __construct()
    {
        $this->tanggal = new Carbon();
        $this->track = new TrackerSqlController();
        $this->regPeriksa = new RegPeriksa();
    }
    public function index()
    {
        return view('content.registrasi.daftar');
    }

    function create(Request $request)
    {
        $data = [
            'no_reg' => $request->no_reg,
            'no_rawat' => $this->setNoRawat($request->tgl_registrasi),
            'tgl_registrasi' => $request->tgl_registrasi,
            'jam_reg' => date('H:i:s'),
            'kd_dokter' => $request->kd_dokter,
            'no_rkm_medis' => $request->no_rkm_medis,
            'kd_poli' => $request->kd_poli,
            'p_jawab' => $request->p_jawab,
            'almt_pj' => $request->almt_pj,
            'hubunganpj' => $request->hubungan,
            'biaya_reg' => 0,
            'stts' => 'Belum',
            'status_lanjut' => $request->status_lanjut,
            'kd_pj' => $request->kd_pj,
            'umurdaftar' => $request->umurdaftar,
            'sttsumur' => $request->sttsumur,
            'status_bayar' => 'Belum Bayar',
            'status_poli' => $request->status_poli,
            'stts_daftar' => $request->stts_daftar,
        ];
        try {

            $result = $this->regPeriksa->create($data);
            $track = $this->track->insertSql($this->regPeriksa, $data);
            return response()->json(['metaData' => ['Status' => 'OK', 'Code' => 200], 'response' => $result, 'qury' => $track]);
        } catch (QueryException $e) {
            return response()->json(['metaData' => ['Status' => 'FAILED', 'Code' => 400], 'response' => $e->errorInfo]);
        }
    }
    function setNoRawat($tanggal)
    {

        $regPeriksa = RegPeriksa::where('tgl_registrasi', $tanggal)->orderBy('no_rawat', 'DESC')->first();

        $tanggal = str_replace('-', '/', $tanggal);
        if ($regPeriksa) {
            $no = explode('/', $regPeriksa->no_rawat);
            $no = $no[3] + 1;
            $noRawat = $tanggal . '/' . sprintf('%06d', $no);
        } else {
            $no = 1;
            $noRawat = $tanggal . '/' . sprintf('%06d', $no);
        }
        return $noRawat;
    }
    function setNoReg($tanggal, $kd_poli, $kd_dokter)
    {
        $regPeriksa = Regperiksa::select('no_reg')->where('tgl_registrasi', $tanggal)
            ->where('kd_poli', $kd_poli)
            ->where('kd_dokter', $kd_dokter)->orderBy('no_reg', 'DESC')->first();

        if ($regPeriksa) {
            $noReg = $regPeriksa->no_reg + 1;
        } else {
            $noReg = 1;
        }
        return sprintf('%03d', $noReg);
    }
    public function show($no_rkm_medis, $tanggal = '')
    {
        $data = $tanggal ? ['no_rkm_medis' => $no_rkm_medis, 'tgl_registrasi' => $tanggal] : ['no_rkm_medis' => $no_rkm_medis];
        $regPeriksa = RegPeriksa::where($data)
            ->with(['upload', 'pasien'])
            ->orderBy('tgl_registrasi', 'DESC')
            ->get();
        return response()->json($regPeriksa);
    }
    public function detailPeriksa(Request $request)
    {
        $regPeriksa = RegPeriksa::select(
            DB::raw('TRIM(no_rkm_medis) as no_rkm_medis'),
            DB::raw('TRIM(kd_poli) as kd_poli'),
            DB::raw('TRIM(kd_dokter) as kd_dokter'),
            DB::raw('TRIM(kd_pj) as kd_pj'),
            'tgl_registrasi',
            'jam_reg',
            'status_bayar',
            'p_jawab',
            'hubunganpj',
            'status_poli',
            'stts',
            'stts_daftar',
            'no_rawat',
            'umurdaftar',
            'sttsumur',
            'almt_pj',
            'status_lanjut'
        )->where('no_rawat', $request->no_rawat)
            ->with([
                'pasien.bahasa',
                'pasien.kel',
                'pasien.kec',
                'pasien.kab',
                'kamarInap' => function ($query) {
                    return $query->where('stts_pulang', '!=', 'Pindah Kamar')->with('kamar.bangsal');
                },
                'dokter.mappingDokter',
                'dokter.spesialis',
                'penjab',
                'diagnosaPasien.penyakit',
                'bayiGabung.kamarInap.kamar.bangsal',
                'poliklinik',
                'pasien.ketPasien',
                'sep.suratKontrol',
                'rencanaKontrolRalan',
                'pemeriksaanRalan:no_rawat,tgl_perawatan,jam_rawat,nip',
            ])
            ->first();
        return response()->json($regPeriksa);
    }
    public function riwayat(Request $request)
    {
        if ($request->mode === 'overlay') {
            $noRm = trim((string) $request->no_rkm_medis);
            $limit = max(1, min((int) $request->input('limit', 10), 50));
            $offset = max(0, (int) $request->input('offset', 0));
            $kdDokter = trim((string) $request->input('kd_dokter', ''));
            $filter = $request->input('filter', 'all') === 'dpjp' ? 'dpjp' : 'all';

            $baseQuery = RegPeriksa::where('no_rkm_medis', $noRm)
                ->where(function ($q) {
                    $q->where('stts', 'Sudah')
                        ->orWhere('status_lanjut', '=', 'Ranap')
                        ->orWhere('kd_poli', 'IGDK');
                });

            $totalAll = (clone $baseQuery)->count();
            $totalDpjp = $kdDokter !== ''
                ? (clone $baseQuery)->where('kd_dokter', $kdDokter)->count()
                : 0;

            $listQuery = clone $baseQuery;
            if ($filter === 'dpjp' && $kdDokter !== '') {
                $listQuery->where('kd_dokter', $kdDokter);
            }

            $rows = $listQuery->select(
                DB::raw('TRIM(no_rkm_medis) as no_rkm_medis'),
                DB::raw('TRIM(kd_poli) as kd_poli'),
                DB::raw('TRIM(kd_dokter) as kd_dokter'),
                'tgl_registrasi',
                'jam_reg',
                'no_rawat',
                'status_lanjut'
            )
                ->with([
                    'poliklinik:kd_poli,nm_poli',
                    'dokter:kd_dokter,nm_dokter',
                    'diagnosaPasien' => function ($q) {
                        $q->select('no_rawat', 'kd_penyakit', 'prioritas')
                            ->with('penyakit:kd_penyakit,nm_penyakit')
                            ->orderBy('prioritas', 'ASC');
                    },
                    'pemeriksaanRalan' => function ($q) {
                        $q->select(
                            'no_rawat', 'tgl_perawatan', 'jam_rawat', 'nip',
                            'keluhan', 'pemeriksaan', 'suhu_tubuh', 'tensi', 'nadi',
                            'respirasi', 'berat', 'tinggi', 'spo2', 'gcs',
                            'penilaian', 'rtl', 'instruksi', 'evaluasi'
                        )->with('pegawai:nik,nama', 'pegawai.dokter:kd_dokter,kd_sps', 'pegawai.dokter.spesialis:kd_sps,nm_sps');
                    },
                    'pemeriksaanRanap' => function ($q) {
                        $q->select(
                            'no_rawat', 'tgl_perawatan', 'jam_rawat', 'nip',
                            'keluhan', 'pemeriksaan', 'suhu_tubuh', 'tensi', 'nadi',
                            'respirasi', 'berat', 'tinggi', 'spo2', 'gcs',
                            'penilaian', 'rtl', 'instruksi', 'evaluasi'
                        )->with('pegawai:nik,nama', 'pegawai.dokter:kd_dokter,kd_sps', 'pegawai.dokter.spesialis:kd_sps,nm_sps');
                    },
                    'catatanPerawatan:no_rawat,catatan',
                    'resepObat' => function ($q) {
                        $q->select('no_resep', 'no_rawat')
                            ->with([
                                'resepDokter:no_resep,kode_brng,jml,aturan_pakai',
                                'resepDokter.dataBarang:kode_brng,nama_brng',
                                'resepRacikan:no_resep,nama_racik,jml_dr,aturan_pakai',
                            ]);
                    },
                    'detailPemberianObat' => function ($q) {
                        $q->select('no_rawat', 'kode_brng', 'jml', 'tgl_perawatan', 'jam')
                            ->with('dataBarang:kode_brng,nama_brng');
                    },
                ])
                ->orderBy('tgl_registrasi', 'desc')
                ->orderBy('jam_reg', 'desc')
                ->orderBy('no_rawat', 'desc')
                ->skip($offset)
                ->take($limit)
                ->get();

            // Ambil aturan_pakai terindeks berdasarkan no_rawat (hindari full scan aturan_pakai lintas pasien)
            $noRawats = $rows->pluck('no_rawat')->all();
            $aturanMap = [];
            if (!empty($noRawats)) {
                $aturanRows = DB::table('aturan_pakai')
                    ->whereIn('no_rawat', $noRawats)
                    ->get(['no_rawat', 'kode_brng', 'aturan']);
                foreach ($aturanRows as $ar) {
                    $aturanMap[$ar->no_rawat . '|' . $ar->kode_brng] = $ar->aturan;
                }
            }

            $items = $rows->map(function ($reg) use ($aturanMap) {
                $arr = $reg->toArray();
                if (!empty($arr['detail_pemberian_obat'])) {
                    foreach ($arr['detail_pemberian_obat'] as &$d) {
                        $k = ($d['no_rawat'] ?? $reg->no_rawat) . '|' . ($d['kode_brng'] ?? '');
                        if (isset($aturanMap[$k])) {
                            $d['aturan_pakai'] = ['aturan' => $aturanMap[$k]];
                        }
                    }
                    unset($d);
                }
                return $arr;
            })->values();

            $filteredTotal = ($filter === 'dpjp' && $kdDokter !== '') ? $totalDpjp : $totalAll;

            return response()->json([
                'reg_periksa' => $items,
                'total_all' => $totalAll,
                'total_dpjp' => $totalDpjp,
                'total_filtered' => $filteredTotal,
                'limit' => $limit,
                'offset' => $offset,
                'has_more' => ($offset + $items->count()) < $filteredTotal,
            ]);
        }

        if ($request->mode === 'ringkas') {
            $pemeriksaan = Pasien::where('no_rkm_medis', $request->no_rkm_medis)
                ->with(['regPeriksa' => function ($q) use ($request) {
                    $q->select(
                        DB::raw('TRIM(no_rkm_medis) as no_rkm_medis'),
                        DB::raw('TRIM(kd_poli) as kd_poli'),
                        DB::raw('TRIM(kd_dokter) as kd_dokter'),
                        'tgl_registrasi',
                        'jam_reg',
                        'no_rawat',
                        'status_lanjut'
                    )->where(function ($q) {
                        $q->where('stts', 'Sudah')->orWhere('status_lanjut', '=', 'Ranap')->orWhere('kd_poli', 'IGDK');
                    })->with('poliklinik:kd_poli,nm_poli');

                    if ($request->sortir) {
                        $q->orderBy('tgl_registrasi', $request->sortir)
                          ->orderBy('jam_reg', $request->sortir);
                    }
                }])->first();

            return response()->json($pemeriksaan);
        }

        ini_set('memory_limit', '512M');
        $pemeriksaan = Pasien::where('no_rkm_medis', $request->no_rkm_medis)
            ->with('regPeriksa', function ($q) use ($request) {
                return $q->select(
                    DB::raw('TRIM(no_rkm_medis) as no_rkm_medis'),
                    DB::raw('TRIM(kd_poli) as kd_poli'),
                    DB::raw('TRIM(kd_dokter) as kd_dokter'),
                    DB::raw('TRIM(kd_pj) as kd_pj'),
                    'tgl_registrasi',
                    'jam_reg',
                    'status_bayar',
                    'status_poli',
                    'stts_daftar',
                    'no_rawat',
                    'umurdaftar',
                    'sttsumur',
                    'status_lanjut'
                )->where(function ($q) {
                    $q->where('stts', 'Sudah')->orWhere('status_lanjut', '=', 'Ranap')->orWhere('kd_poli', 'IGDK');
                })->with([
                            'upload',
                            'resepObat' => function ($q) {
                                return $q->with('resepDokter.dataBarang', 'resepRacikan');
                            },
                            'poliklinik',
                            'dokter',
                            'penjab',
                            'pemeriksaanRalan.pegawai.dokter.spesialis',
                            'pemeriksaanRanap.pegawai.dokter.spesialis',
                            'catatanPerawatan',
                            'diagnosaPasien' => function ($q) {
                                return $q->with('penyakit')->orderBy('prioritas', 'ASC');
                            },
                            'prosedurPasien' => function ($q) {
                                return $q->with('icd9');
                            },
                            'detailPemberianObat' => function ($q) {
                                return $q->with([
                                    'aturanPakai',
                                    'dataBarang' => function ($q) {
                                        $q->with('kodeSatuan');
                                    }
                                ]);
                            },
                            'periksaLab' => function ($q) {
                                $q->with(['jnsPerawatanLab', 'detail.template', 'petugas'])->orderBy('tgl_periksa', 'ASC');
                            },
                            'kamarInap',
                            'operasiSafe' => function ($q) {
                                $q->with([
                                    'paketOperasi',
                                    'operatorSatu',
                                    'asistenOperatorSatu',
                                    'asistenOperatorDua',
                                    'dokterAnak',
                                    'dokterAnestesi',
                                    'asistenAnestesiPetugas',
                                    'onloopPetugas',
                                ]);
                            },
                            'resumeMedis.regPeriksa.penjab',
                            'resumeMedis.dokter',
                            'resumeMedis.kamarInap' => function ($query) {
                                return $query->where('stts_pulang', '!=', 'Pindah Kamar')->with('kamar.bangsal');
                            },
                            'resumeMedis.bayiGabung.kamarInap.kamar.bangsal',
                            'asmedRanapAnak.regPeriksa.pasien',
                            'asmedRanapAnak.dokter',
                            'asmedRanapKandungan.regPeriksa.pasien',
                            'asmedRanapKandungan.dokter',
                            'periksaRadiologi.hasilRadiologi',
                            'periksaRadiologi.gambarRadiologi',
                            'periksaRadiologi.dokterRujuk',
                            'periksaRadiologi.petugas',
                            'periksaRadiologi.permintaanRadiologi',
                            'periksaRadiologi.dokter',
                            'periksaRadiologi.jnsPerawatan',
                            'periksaRadiologi.hasilRadiologi'
                        ])->orderBy('no_rawat', in_array(strtolower($request->sortir ?? ''), ['asc', 'desc'], true) ? strtolower($request->sortir) : 'desc');
            })
            ->first();

        return response()->json($pemeriksaan);
    }


    public function statusDaftar($no_rawat, $status)
    {
        $status = RegPeriksa::where('no_rawat', $no_rawat)->update([
            'stts' => $status
        ]);
    }

    public function ambil(Request $request)
    {
        if ($request->no_rawat) {
            $regPeriksa = RegPeriksa::select(
                DB::raw('TRIM(no_rkm_medis) as no_rkm_medis'),
                DB::raw('TRIM(kd_poli) as kd_poli'),
                DB::raw('TRIM(kd_dokter) as kd_dokter'),
                DB::raw('TRIM(kd_pj) as kd_pj'),
                'tgl_registrasi',
                'jam_reg',
                'p_jawab',
                'hubunganpj',
                'status_bayar',
                'status_poli',
                'stts',
                'stts_daftar',
                'no_rawat',
                'umurdaftar',
                'sttsumur',
                'status_lanjut'
            )->where('no_rawat', $request->no_rawat)->with('pasien.ketPasien', 'dokter.spesialis', 'kamarInap.kamar.bangsal', 'suratKontrol', 'poliklinik', 'suratKontrol')->first();
        } else {
            $regPeriksa = RegPeriksa::select(
                DB::raw('TRIM(no_rkm_medis) as no_rkm_medis'),
                DB::raw('TRIM(kd_poli) as kd_poli'),
                DB::raw('TRIM(kd_dokter) as kd_dokter'),
                DB::raw('TRIM(kd_pj) as kd_pj'),
                'tgl_registrasi',
                'jam_reg',
                'p_jawab',
                'hubunganpj',
                'status_bayar',
                'status_poli',
                'stts',
                'stts_daftar',
                'no_rawat',
                'umurdaftar',
                'sttsumur',
                'status_lanjut'
            )->where('tgl_registrasi', $request->tgl_registrasi)->where('status_lanjut', 'Ralan')->with('pasien.ketPasien', 'penjab', 'dokter.spesialis', 'poliklinik', 'suratKontrol')->get();
        }
        return response()->json($regPeriksa);
    }

    public function statusDiterima(Request $request)
    {
        $regPeriksa = RegPeriksa::select(
            DB::raw('TRIM(no_rkm_medis) as no_rkm_medis'),
            DB::raw('TRIM(kd_poli) as kd_poli'),
            DB::raw('TRIM(kd_dokter) as kd_dokter'),
            DB::raw('TRIM(kd_pj) as kd_pj'),
            'tgl_registrasi',
            'jam_reg',
            'status_bayar',
            'p_jawab',
            'hubunganpj',
            'status_poli',
            'stts_daftar',
            'no_rawat',
            'umurdaftar',
            'sttsumur',
            'status_lanjut'
        )->where('tgl_registrasi', $this->tanggal->now()->toDateString())
            ->where('kd_poli', $request->kd_poli)
            ->where('kd_dokter', $request->kd_dokter)
            ->where(function ($q) {
                $q->where('stts', 'Berkas Diterima')->orWhere('stts', 'Periksa');
            })->count();

        return $regPeriksa;
    }
    public function hitungSelesai(Request $request)
    {
        $regPeriksa = RegPeriksa::select(
            DB::raw('TRIM(no_rkm_medis) as no_rkm_medis'),
            DB::raw('TRIM(kd_poli) as kd_poli'),
            DB::raw('TRIM(kd_dokter) as kd_dokter'),
            DB::raw('TRIM(kd_pj) as kd_pj'),
            'tgl_registrasi',
            'jam_reg',
            'status_bayar',
            'status_poli',
            'stts_daftar',
            'no_rawat',
            'umurdaftar',
            'sttsumur',
            'status_lanjut'
        )->where('tgl_registrasi', $this->tanggal->now()->toDateString())
            ->where('kd_poli', $request->kd_poli)
            ->where('kd_dokter', $request->kd_dokter)
            ->where('stts', 'Sudah')->count();

        return $regPeriksa;
    }
    public function hitungBatal(Request $request)
    {
        $regPeriksa = RegPeriksa::where('tgl_registrasi', $this->tanggal->now()->toDateString())
            ->where('kd_poli', $request->kd_poli)
            ->where('kd_dokter', $request->kd_dokter)
            ->where('stts', 'Batal')->count();

        return $regPeriksa;
    }
    public function hitungTunggu(Request $request)
    {
        $regPeriksa = RegPeriksa::where('tgl_registrasi', $this->tanggal->now()->toDateString())
            ->where('kd_poli', $request->kd_poli)
            ->where('kd_dokter', $request->kd_dokter)
            ->where('stts', 'Belum')->count();

        return $regPeriksa;
    }

    public function status(Request $request)
    {
        $regPeriksa = DB::table('reg_periksa')
            ->select('stts', DB::raw('count(*) as jumlah'))
            ->groupBy('stts')
            ->where('tgl_registrasi', $this->tanggal->now()->toDateString())
            ->where('kd_poli', $request->kd_poli)
            ->where('kd_dokter', $request->kd_dokter)
            ->get();
        return response()->json($regPeriksa, 200);
    }
    public function ambilTable(Request $request)
    {
        $regPeriksa = RegPeriksa::select(
            DB::raw('TRIM(no_rkm_medis) as no_rkm_medis'),
            DB::raw('TRIM(kd_poli) as kd_poli'),
            DB::raw('TRIM(kd_dokter) as kd_dokter'),
            DB::raw('TRIM(kd_pj) as kd_pj'),
            'tgl_registrasi',
            'jam_reg',
            'status_bayar',
            'p_jawab',
            'hubunganpj',
            'status_poli',
            'stts',
            'stts_daftar',
            'no_rawat',
            'umurdaftar',
            'sttsumur',
            'status_lanjut'
        )
            ->with([
                'pasien',
                'penjab',
                'dokter.spesialis',
                'poliklinik',
                'generalConsent.pegawai',
                'sep',
                'suratKontrol',
                'upload',
                'pemeriksaanRalan',
                'kamarInap'
            ]);

        // Filter range tanggal
        if ($request->filled('tgl_awal') && $request->filled('tgl_akhir')) {
            $regPeriksa->whereBetween('tgl_registrasi', [$request->tgl_awal, $request->tgl_akhir]);
        } elseif ($request->filled('tgl_registrasi')) {
            $regPeriksa->whereDate('tgl_registrasi', $request->tgl_registrasi);
        } else {
            $regPeriksa->whereDate('tgl_registrasi', date('Y-m-d'));
        }

        // Filter jenis perawatan (Ralan / Ranap)
        if ($request->filled('status_lanjut') && $request->status_lanjut !== 'Semua') {
            $regPeriksa->where('status_lanjut', $request->status_lanjut);
        }

        // Filter status (Selesai / Belum / Pulang)
        if ($request->filled('status') && $request->status !== 'Semua') {
            $st = $request->status;
            if ($st === 'Selesai') {
                $regPeriksa->where('stts', 'Sudah');
            } elseif ($st === 'Belum') {
                $regPeriksa->whereIn('stts', ['Belum', 'Berkas Diterima', 'Periksa']);
            } elseif ($st === 'Pulang') {
                $regPeriksa->where(function ($q) {
                    $q->whereHas('kamarInap', function ($ki) {
                        $ki->whereNotIn('stts_pulang', ['-', 'Pindah Kamar']);
                    })->orWhere('stts', 'Pulang Paksa');
                });
            }
        }

        // Filter poli
        if ($request->filled('kd_poli')) {
            $regPeriksa->where(
                DB::raw('TRIM(kd_poli)'),
                trim($request->kd_poli)
            );
        }

        // Filter dokter
        if ($request->filled('kd_dokter')) {
            $regPeriksa->where(
                DB::raw('TRIM(kd_dokter)'),
                trim($request->kd_dokter)
            );
        }

        $regPeriksa->orderByDesc('no_rawat');

        // Hitung statistik berdasarkan filter sebelum pagination DataTables
        $statsQuery = clone $regPeriksa;
        $statsRows = $statsQuery->get(['no_rawat', 'stts']);
        $currTotal = $statsRows->count();
        $currSelesai = $statsRows->where('stts', 'Sudah')->count();
        $currBelum = $statsRows->whereIn('stts', ['Belum', 'Berkas Diterima', 'Periksa'])->count();
        $currBatal = $statsRows->where('stts', 'Batal')->count();
        $currPulang = $statsRows->filter(function ($r) {
            if ($r->stts === 'Pulang Paksa') {
                return true;
            }
            return $r->kamarInap && $r->kamarInap->contains(fn($k) => $k->stts_pulang && $k->stts_pulang !== '-' && $k->stts_pulang !== 'Pindah Kamar');
        })->count();

        // Hitung periode pembanding (durasi hari yang sama tepat sebelum tgl_awal) untuk indikator naik/turun
        $tglAwalStr = $request->filled('tgl_awal') ? $request->tgl_awal : ($request->filled('tgl_registrasi') ? $request->tgl_registrasi : date('Y-m-d'));
        $tglAkhirStr = $request->filled('tgl_akhir') ? $request->tgl_akhir : $tglAwalStr;
        $startC = Carbon::parse($tglAwalStr)->startOfDay();
        $endC = Carbon::parse($tglAkhirStr)->startOfDay();
        $spanDays = max(1, $startC->diffInDays($endC) + 1);
        $prevEnd = $startC->copy()->subDay()->toDateString();
        $prevStart = $startC->copy()->subDays($spanDays)->toDateString();

        $prevQuery = RegPeriksa::whereBetween('tgl_registrasi', [$prevStart, $prevEnd]);
        if ($request->filled('kd_poli')) {
            $prevQuery->where(DB::raw('TRIM(kd_poli)'), trim($request->kd_poli));
        }
        if ($request->filled('kd_dokter')) {
            $prevQuery->where(DB::raw('TRIM(kd_dokter)'), trim($request->kd_dokter));
        }
        $prevRows = $prevQuery->with('kamarInap')->get(['no_rawat', 'stts']);
        $prevTotal = $prevRows->count();
        $prevSelesai = $prevRows->where('stts', 'Sudah')->count();
        $prevBelum = $prevRows->whereIn('stts', ['Belum', 'Berkas Diterima', 'Periksa'])->count();
        $prevBatal = $prevRows->where('stts', 'Batal')->count();
        $prevPulang = $prevRows->filter(function ($r) {
            if ($r->stts === 'Pulang Paksa') {
                return true;
            }
            return $r->kamarInap && $r->kamarInap->contains(fn($k) => $k->stts_pulang && $k->stts_pulang !== '-' && $k->stts_pulang !== 'Pindah Kamar');
        })->count();

        $calcDelta = function (int $curr, int $prev): array {
            $diff = $curr - $prev;
            $pct = $prev > 0 ? round(($diff / $prev) * 100, 1) : ($curr > 0 ? 100.0 : 0.0);
            return ['diff' => $diff, 'pct' => $pct];
        };

        $stats = [
            'total' => $currTotal,
            'selesai' => $currSelesai,
            'belum' => $currBelum,
            'pulang' => $currPulang,
            'batal' => $currBatal,
            'delta' => [
                'total' => $calcDelta($currTotal, $prevTotal),
                'selesai' => $calcDelta($currSelesai, $prevSelesai),
                'belum' => $calcDelta($currBelum, $prevBelum),
                'pulang' => $calcDelta($currPulang, $prevPulang),
                'batal' => $calcDelta($currBatal, $prevBatal),
            ],
        ];

        $regPeriksa->orderByDesc('tgl_registrasi')->orderByDesc('jam_reg')->orderByDesc('no_rawat');

        return DataTables::of($regPeriksa)
            ->with('stats', $stats)
            ->filter(function ($query) {
                $search = request('search.value');

                if (!empty($search)) {
                    $query->where(function ($q) use ($search) {

                        // Kolom pada tabel reg_periksa
                        $q->where('no_rawat', 'like', "%{$search}%")
                            ->orWhere(DB::raw('TRIM(no_rkm_medis)'), 'like', "%{$search}%");

                        // Relasi pasien
                        $q->orWhereHas('pasien', function ($pasien) use ($search) {
                            $pasien->where('nm_pasien', 'like', "%{$search}%");
                        });

                        // Relasi poliklinik
                        $q->orWhereHas('poliklinik', function ($poli) use ($search) {
                            $poli->where('nm_poli', 'like', "%{$search}%");
                        });

                        // Relasi dokter
                        $q->orWhereHas('dokter', function ($dokter) use ($search) {
                            $dokter->where('nm_dokter', 'like', "%{$search}%");
                        });
                    });
                }
            })
            ->editColumn('tgl_registrasi', function ($query) {
                return Carbon::parse($query->tgl_registrasi)->translatedFormat('d F Y');
            })
            ->make(true);
    }
    public function ubahDpjp(Request $request)
    {
        $dokterDpjp = RegPeriksa::where('no_rawat', $request->no_rawat)->update(['kd_dokter' => $request->dokter]);

        return response()->json($dokterDpjp, 200);
    }
    function get($noRawat)
    {
        $regPeriksa = $this->regPeriksa->where('no_rawat', $noRawat)->first();
        return $regPeriksa;
    }
}