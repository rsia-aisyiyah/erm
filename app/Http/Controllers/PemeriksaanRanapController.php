<?php

namespace App\Http\Controllers;

use App\Http\Action\LogSoapRanapAction;
use Carbon\Carbon;
use App\Models\RegPeriksa;
use App\Models\RsiaLogSoap;
use App\Models\GrafikHarian;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\PemeriksaanRanap;
use App\Models\RsiaGrafikHarian;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\RsiaLogSoapController;
use Illuminate\Support\Facades\DB;

class PemeriksaanRanapController extends Controller
{
	private $tanggal;
	private $pemeriksaan;
	private $grafikharian;
	private $track;
	private $log;
	public $logger;

	public function __construct(LogSoapRanapAction $logger)
	{
		$this->tanggal = new Carbon();
		$this->pemeriksaan = new PemeriksaanRanap();
		$this->grafikharian = new GrafikHarian();
		$this->track = new TrackerSqlController();
		$this->log = new RsiaLogSoapController();

		$this->logger = $logger;
	}

	public function index(Request $request)
	{

		return view('content.ranap.pemeriksaan.index');
	}
	public function dataTable(Request $request)
	{
		// 1. Query Dasar & Eager Loading Relasi
		$pemeriksaan = PemeriksaanRanap::with([
			'regPeriksa' => function ($q) {
				$q->select('no_rawat', 'tgl_registrasi', 'jam_reg', 'kd_poli', 'kd_dokter', 'no_rkm_medis', 'kd_pj', 'umurdaftar', 'sttsumur')
					->with([
						'pasien:no_rkm_medis,nm_pasien,jk,tgl_lahir',
						'dokter:kd_dokter,nm_dokter,kd_sps',
						'dokter.spesialis',
						'penjab'
					]);
			},
			'petugas',
			'sbar',
			'verifikasi',
			'adime',
			'kamarInap.kamar.bangsal',
			'grafikHarian' => function ($q) {
				$q->where('sumber', 'SBAR');
			}
		])
			->orderBy('tgl_perawatan', 'ASC')
			->orderBy('jam_rawat', 'DESC');

		$jenisPemeriksaan = strtolower($request->pemeriksaan);
		if ($jenisPemeriksaan === 'sbar') {

			$pemeriksaan->whereHas('sbar');
			if ($request->dokterKonsul) {
				$pemeriksaan->whereHas('sbar.dokterKonsul', function ($query) use ($request) {
					$query->where('dokter', $request->dokterKonsul)->whereDoesntHave('sbar.verifikasi');
				})->whereMonth('tgl_perawatan', date('m'))->whereYear('tgl_perawatan', date('Y'));
			}

		} else {

			// JIKA BUKAN SBAR: Jalankan filter tanggal standar harian
			if ($request->tgl_perawatan1 && $request->tgl_perawatan2) {
				$pemeriksaan->whereBetween('tgl_perawatan', [$request->tgl_perawatan1, $request->tgl_perawatan2]);
			} else {
				$pemeriksaan->where('tgl_perawatan', date('Y-m-d'));
			}

		}

		// 3. Filter Tambahan Global (Kamar / Bangsal)
		if ($request->kamar) {
			$pemeriksaan->whereHas('kamarInap.kamar.bangsal', function ($query) use ($request) {
				$query->where('nm_bangsal', 'like', '%' . $request->kamar . '%');
			});
		}

		// 4. Integrasi dengan DataTables Engine
		return DataTables::of($pemeriksaan)
			->filter(function ($query) use ($request) {
				// Logika Search Global DataTables (Pojok Kanan Atas)
				if ($request->has('search') && $request->search['value'] != null) {
					$searchValue = $request->search['value'];
					$query->where(function ($q) use ($searchValue) {
						$q->where('no_rawat', 'like', "%$searchValue%")
							->orWhereHas('regPeriksa.pasien', function ($query) use ($searchValue) {
								$query->where('nm_pasien', 'like', "%$searchValue%");
							})
							->orWhereHas('regPeriksa.dokter', function ($query) use ($searchValue) {
								$query->where('nm_dokter', 'like', "%$searchValue%");
							})
							->orWhereHas('kamarInap.kamar.bangsal', function ($query) use ($searchValue) {
								$query->where('nm_bangsal', 'like', "%$searchValue%");
							});
					});
				}
			})
			->orderColumn('no_rawat', function ($query, $order) {
				$query->orderBy('no_rawat', $order);
			})
			->addColumn('flag', function ($row) {
				// Indikator visual pembeda data SBAR dan CPPT biasa
				if ($row->sbar !== null) {

					if ($row->sbar->verifikasi === null) {
						$bg = 'bg-danger';
					} else {
						$bg = 'bg-success';
					}
					return '<span class="badge ' . $bg . '"><i class="fas fa-phone-alt me-1"></i> SBAR</span>';
				}
				return '<span class="badge bg-primary"><i class="fas fa-edit me-1"></i> CPPT</span>';
			})
			->rawColumns(['flag'])
			->addIndexColumn()
			->make(true);
	}
	public function ambilSatu(Request $request)
	{
		$pemeriksaan = PemeriksaanRanap::where('no_rawat', $request->no_rawat)
			->with([
				'regPeriksa' => function ($query) {
					return $query->select(
						DB::raw('TRIM(no_rkm_medis) as no_rkm_medis'),
						DB::raw('TRIM(kd_poli) as kd_poli'),
						DB::raw('TRIM(kd_dokter) as kd_dokter'),
						'tgl_registrasi',
						'jam_reg',
						'status_bayar',
						'umurdaftar',
						'sttsumur',
						'status_poli',
						'stts_daftar',
						'no_rawat'
					)->with(['dokter', 'pasien']);
				},
				'petugas' => function ($query) {
					// return $query->with('petugas');
				},
				'grafikHarian',
				'sbar' => function ($query) {
					return $query->with(['verifikasi.petugas', 'dokterKonsul.dokterSbar']);
				}
			]);

		if ($request->tgl_perawatan) {
			$pemeriksaan->where('tgl_perawatan', $request->tgl_perawatan);
		}
		if ($request->jam_rawat) {
			$pemeriksaan->where('jam_rawat', $request->jam_rawat);
		}

		return response()->json($pemeriksaan->first(), 200);
	}

	public function ubah(Request $request)
	{
		$clause = [
			'no_rawat' => $request->no_rawat,
			'tgl_perawatan' => date('Y-m-d', strtotime($request->tgl_perawatan)),
			'jam_rawat' => $request->jam_rawat,
		];

		$data = [
			'suhu_tubuh' => $request->suhu_tubuh,
			'tinggi' => $request->tinggi,
			'berat' => $request->berat,
			'respirasi' => $request->respirasi,
			'nadi' => $request->nadi,
			'tensi' => $request->tensi,
			'spo2' => $request->spo2,
			'gcs' => $request->gcs,
			'alergi' => $request->alergi,
			'keluhan' => $request->keluhan,
			'pemeriksaan' => $request->pemeriksaan,
			'penilaian' => $request->penilaian,
			'rtl' => $request->rtl,
			'evaluasi' => '-',
			'instruksi' => $request->instruksi,
			'kesadaran' => $request->kesadaran,
		];

		/*
		|------------------------------------------------------------
		| Jika tanggal/jam tidak diubah, gunakan data lama
		|------------------------------------------------------------
		*/

		$data['tgl_perawatan'] = !empty($request->tgl_perawatan_ubah)
			? date('Y-m-d', strtotime($request->tgl_perawatan_ubah))
			: $clause['tgl_perawatan'];

		$data['jam_rawat'] = !empty($request->jam_rawat_ubah)
			? $request->jam_rawat_ubah
			: $clause['jam_rawat'];

		$data1 = [
			'no_rawat' => $request->no_rawat,
			'tgl_perawatan' => $data['tgl_perawatan'],
			'jam_rawat' => $data['jam_rawat'],
			'suhu_tubuh' => $request->suhu_tubuh,
			'tensi' => $request->tensi,
			'respirasi' => $request->respirasi,
			'nadi' => $request->nadi,
			'spo2' => $request->spo2,
			'gcs' => $request->gcs,
			'kesadaran' => $request->kesadaran,
			'keluaran_urin' => $request->keluaran_urin,
			'proteinuria' => $request->proteinuria,
			'air_ketuban' => $request->air_ketuban,
			'skala_nyeri' => $request->skala_nyeri,
			'lochia' => $request->lochia,
			'terlihat_tidak_sehat' => $request->terlihat_tidak_sehat,
			'o2' => $request->o2,
			'sumber' => 'SOAP',
		];

		try {

			$update = DB::transaction(function () use ($clause, $data, $data1, $request) {

				/*
				|------------------------------------------------------------
				| Ambil data lama
				|------------------------------------------------------------
				*/

				$pemeriksaan = PemeriksaanRanap::where($clause)->firstOrFail();
				$grafikharian = GrafikHarian::where($clause)->firstOrFail();

				/*
				|------------------------------------------------------------
				| Update
				|------------------------------------------------------------
				*/

				$pemeriksaan->update($data);
				$grafikharian->update($data1);

				/*
				|------------------------------------------------------------
				| Tracking
				|------------------------------------------------------------
				*/

				$this->track->updateSql($this->pemeriksaan, $data, $clause);
				$this->track->updateSql($this->grafikharian, $data1, $clause);

				/*
				|------------------------------------------------------------
				| Log
				|------------------------------------------------------------
				*/

				$this->log->insert([
					'no_rawat' => $clause['no_rawat'],
					'tgl_perawatan' => $data['tgl_perawatan'],
					'jam_rawat' => $data['jam_rawat'],
				], 'Ubah');

				$this->logger->handle($request, 'UPDATE');

				return true;
			});

		} catch (\Exception $e) {

			return response()->json([
				'success' => false,
				'message' => $e->getMessage(),
			], 500);

		}

		return response()->json([
			'success' => true,
			'message' => 'Data berhasil diubah.',
		], 200);
	}

	public function simpan(Request $request)
	{
		$data = [
			'nip' => $request->nip,
			'no_rawat' => $request->no_rawat,
			'tgl_perawatan' => $request->tgl_perawatan ? date('Y-m-d', strtotime($request->tgl_perawatan)) : $this->tanggal->now()->toDateString(),
			'jam_rawat' => $request->jam_rawat ? $request->jam_rawat : $this->tanggal->now()->toTimeString(),
			'suhu_tubuh' => $request->suhu_tubuh ? $request->suhu_tubuh : '-',
			'tinggi' => $request->tinggi ? $request->tinggi : '-',
			'berat' => $request->berat ? $request->berat : '-',
			'tensi' => $request->tensi ? $request->tensi : '-',
			'respirasi' => $request->respirasi ? $request->respirasi : '-',
			'nadi' => $request->nadi ? $request->nadi : '-',
			'spo2' => $request->spo2 ? $request->spo2 : '-',
			'gcs' => $request->gcs ? $request->gcs : '-',
			'alergi' => $request->alergi ? $request->alergi : '-',
			'keluhan' => $request->keluhan ? $request->keluhan : '-',
			'pemeriksaan' => $request->pemeriksaan ? $request->pemeriksaan : '-',
			'penilaian' => $request->penilaian ? $request->penilaian : '-',
			'rtl' => $request->rtl ? $request->rtl : '-',
			'evaluasi' => '-',
			'instruksi' => $request->instruksi ? $request->instruksi : '-',
			'kesadaran' => $request->kesadaran ? $request->kesadaran : '-',
		];

		$data1 = [
			'nip' => $request->nip,
			'no_rawat' => $request->no_rawat,
			'tgl_perawatan' => $request->tgl_perawatan ? date('Y-m-d', strtotime($request->tgl_perawatan)) : $this->tanggal->now()->toDateString(),
			'jam_rawat' => $request->jam_rawat ? $request->jam_rawat : $this->tanggal->now()->toTimeString(),
			'suhu_tubuh' => $request->suhu_tubuh ? $request->suhu_tubuh : '-',
			'tensi' => $request->tensi ? $request->tensi : '-',
			'respirasi' => $request->respirasi ? $request->respirasi : '-',
			'nadi' => $request->nadi ? $request->nadi : '-',
			'spo2' => $request->spo2 ? $request->spo2 : '-',
			'gcs' => $request->gcs ? $request->gcs : '-',
			'kesadaran' => $request->kesadaran ? $request->kesadaran : '-',
			'keluaran_urin' => $request->keluaran_urin,
			'proteinuria' => $request->proteinuria,
			'air_ketuban' => $request->air_ketuban,
			'skala_nyeri' => $request->skala_nyeri,
			'lochia' => $request->lochia,
			'terlihat_tidak_sehat' => $request->terlihat_tidak_sehat,
			'o2' => $request->o2,
			'sumber' => $request->sumber,
		];


		try {
			DB::transaction(function () use ($request, $data, $data1) {
				if ($request->sumber === 'SBAR') {
					$sbar = new RsiaKonsulSbarController();
					$dataKonsul = [
						'no_rawat' => $request->no_rawat,
						'tgl_perawatan' => $data['tgl_perawatan'],
						'jam_rawat' => $data['jam_rawat'],
						'kd_dokter' => $request->kd_dokter
					];
					$sbar->create(new Request($dataKonsul));
				}
				$pemeriksaan = PemeriksaanRanap::create($data);
				$grafikharian = GrafikHarian::create($data1);
				$this->track->insertSql($this->pemeriksaan, $data);
				$this->track->insertSql($this->grafikharian, $data);

				$this->logger->handle($request, 'CREATE');

			});
		} catch (\Exception $e) {
			return response()->json($e->getMessage(), 500);
		}
		return response()->json('Berhasil', 200);
	}

	public function hapus(Request $request)
	{
		$clause = [
			'no_rawat' => $request->no_rawat,
			'tgl_perawatan' => $request->tgl_perawatan,
			'jam_rawat' => $request->jam_rawat,
		];
		$model = PemeriksaanRanap::where($clause)->first();
		if ($model) {
			$pemeriksaan = $model->delete();
		} else {
			$pemeriksaan = PemeriksaanRanap::where($clause)->delete();
		}
		$this->track->deleteSql($this->pemeriksaan, $clause);

		$grafik = array_merge($clause, ['sumber' => 'SOAP']);
		$log = $this->log->insert($clause, 'Hapus');
		$grafikHarian = $this->grafikharian->where($grafik)->delete();

		$this->logger->handle($request, 'DELETE');
		return response()->json(['Berhasil', $pemeriksaan], 200);

	}

	public function getTrash(Request $request)
	{
		$no_rawat = $request->no_rawat;

		$trashLogs = \App\Models\AuditLog::with(['details'])
			->where('table_name', 'pemeriksaan_ranap')
			->where('no_rawat', $no_rawat)
			->where('audit_action', 'DELETE')
			->orderByDesc('created_at')
			->get();

		$trash = $trashLogs->map(function ($log) {
			$details = $log->details->pluck('old_value', 'field_name')->toArray();
			$keys = is_array($log->entity_keys) ? $log->entity_keys : json_decode($log->entity_keys, true);

			return [
				'audit_id' => $log->id,
				'no_rawat' => $log->no_rawat,
				'tgl_perawatan' => $details['tgl_perawatan'] ?? ($keys['tgl_perawatan'] ?? null),
				'jam_rawat' => $details['jam_rawat'] ?? ($keys['jam_rawat'] ?? null),
				'suhu_tubuh' => $details['suhu_tubuh'] ?? '-',
				'tensi' => $details['tensi'] ?? '-',
				'nadi' => $details['nadi'] ?? '-',
				'respirasi' => $details['respirasi'] ?? '-',
				'tinggi' => $details['tinggi'] ?? '-',
				'berat' => $details['berat'] ?? '-',
				'spo2' => $details['spo2'] ?? '-',
				'gcs' => $details['gcs'] ?? '-',
				'kesadaran' => $details['kesadaran'] ?? '-',
				'keluhan' => $details['keluhan'] ?? '-',
				'pemeriksaan' => $details['pemeriksaan'] ?? '-',
				'penilaian' => $details['penilaian'] ?? '-',
				'rtl' => $details['rtl'] ?? '-',
				'instruksi' => $details['instruksi'] ?? '-',
				'evaluasi' => $details['evaluasi'] ?? '-',
				'alergi' => $details['alergi'] ?? '-',
				'lingkar_perut' => $details['lingkar_perut'] ?? '-',
				'nip' => $details['nip'] ?? '-',
				'kd_dokter' => $details['kd_dokter'] ?? null,
				'dihapus_oleh' => $log->username,
				'dihapus_oleh_nik' => $log->user_id,
				'waktu_dihapus' => $log->created_at ? $log->created_at->format('Y-m-d H:i:s') : '-',
				'raw_details' => $details,
			];
		});

		return response()->json($trash, 200);
	}

	public function restoreTrash(Request $request)
	{
		$auditId = $request->audit_id;
		$log = \App\Models\AuditLog::with('details')->find($auditId);

		if (!$log || $log->audit_action !== 'DELETE') {
			return response()->json(['message' => 'Data log tidak ditemukan atau bukan data yang dihapus'], 404);
		}

		$details = $log->details->pluck('old_value', 'field_name')->toArray();
		if (empty($details)) {
			return response()->json(['message' => 'Rincian data untuk dipulihkan tidak tersedia'], 422);
		}

		$clause = [
			'no_rawat' => $details['no_rawat'] ?? $log->no_rawat,
			'tgl_perawatan' => $details['tgl_perawatan'],
			'jam_rawat' => $details['jam_rawat'],
		];

		$exists = PemeriksaanRanap::where($clause)->exists();
		if ($exists) {
			return response()->json(['message' => 'Pemeriksaan pada tanggal & jam tersebut sudah ada di data aktif!'], 422);
		}

		// Ensure no_rawat is filled
		$details['no_rawat'] = $clause['no_rawat'];

		$restored = PemeriksaanRanap::create($details);
		$this->track->insertSql($this->pemeriksaan, $details);
		$this->log->insert($clause, 'Restore');

		return response()->json(['message' => 'Data pemeriksaan berhasil dipulihkan', 'data' => $restored], 200);
	}

	function ambilPemeriksaan(Request $request)
	{
		$pemeriksaan = PemeriksaanRanap::where('no_rawat', $request->no_rawat)
			->with([
				'regPeriksa',
				'sbar' => function ($q) {
					return $q->select('no_rawat', 'jam_rawat', 'tgl_perawatan', 'sumber')
						->with('konfirmasi');
				},
				'log',
				'regPeriksa.pasien',
				'petugas',
				'pegawai' => function ($query) {
					return $query->with('dokter');
				},
				'grafikHarian',
				'adime',
				'verifikasi.petugas' => function ($q) {
					return $q->select('nip', 'nama');
				}
			])
			->orderBy('tgl_perawatan', 'DESC')
			->orderBy('jam_rawat', 'DESC');
		if ($request->parameter) {
			if ($request->parameter == 'pemeriksaan') {
				$pemeriksaan->select([$request->parameter, 'gcs', 'suhu_tubuh', 'tensi', 'nadi', 'respirasi', 'kesadaran', 'jam_rawat', 'tgl_perawatan', 'nip'])->orderBy('tgl_perawatan', 'ASC');
			} else if ($request->parameter == 'obat' || $request->parameter == 'obatpulang') {
				$pemeriksaan->select(['rtl', 'pemeriksaan', 'jam_rawat', 'tgl_perawatan', 'nip'])->whereHas('pegawai', function ($query) {
					$query->whereIn('departemen', ['DM7', 'SPS', '-', 'DM2', 'DM3', 'DM4', 'DM5', 'DM8', 'CSM']);
				})->orderBy('tgl_perawatan', 'ASC');
			} else if ($request->parameter == 'ttv') {
				$pemeriksaan->select(['suhu_tubuh', 'tensi', 'berat', 'tinggi', 'spo2', 'nadi', 'respirasi', 'kesadaran', 'gcs', 'jam_rawat', 'tgl_perawatan', 'nip'])->orderBy('tgl_perawatan', 'ASC');
			} else {
				$pemeriksaan->select([$request->parameter, 'jam_rawat', 'tgl_perawatan', 'nip'])->orderBy('tgl_perawatan', 'ASC');
			}
			if ($request->pemeriksaan) {
				$pemeriksaan->where($request->parameter, 'like', '%' . $request->pemeriksaan . '%');
			}
		}

		return $pemeriksaan->get();
	}

	function getDataTable(Request $request)
	{
		$data = $this->ambilPemeriksaan($request);

		return DataTables::of($data)->make(true);
	}

	public function ambil(Request $request)
	{

		$pemeriksaan = $this->pemeriksaan->where('no_rawat', $request->no_rawat)->with([
			'regPeriksa',
			'regPeriksa.pasien',
			'log.pegawai',
			'petugas.pegawai.departemen',
			'grafikHarian',
			'verifikasi.petugas' => function ($q) {
				return $q->select('nip', 'nama');
			},
			'aso.petugas' => function ($q) {
				return $q->select('nip', 'nama');
			},
			'sbar' => function ($q) {
				return $q->with([
					'verifikasi.dokter',
					'konfirmasi',
					'dokterKonsul' => function ($q) {
						return $q->with('dokterSbar');
					},
					'pegawai' => function ($q) {
						return $q->select(['id', 'nik', 'nama']);
					}
				]);
			},
			'adime.pegawai' => function ($q) {
				return $q->select(['id', 'nik', 'nama']);
			}
		])->orderBy('tgl_perawatan', 'DESC')
			->orderBy('jam_rawat', 'DESC');

		// if tanggal pertama and tanggal kedua is not empty string
		if ($request->tgl_pertama != '' && $request->tgl_kedua != '') {
			$pemeriksaan->whereBetween('tgl_perawatan', [$request->tgl_pertama, $request->tgl_kedua]);
		}

		if ($request->petugas == 1) {
			$pemeriksaan->whereHas('petugas', function ($q) use ($request) {
				return $q->whereIn('kd_jbtn', ['J01', 'J024', 'J025', 'J002']);
			});
		} else if ($request->petugas == 2) {
			$pemeriksaan->whereHas('petugas', function ($q) use ($request) {
				return $q->whereNotIn('kd_jbtn', ['J01', 'J024', 'J025', 'J002']);
			});
		}

		return DataTables::of($pemeriksaan->get())->make(true);
	}


	function getTTV(Request $request)
	{
		$id = str_replace('-', '/', $request->no_rawat);
		$data = $this->grafikharian->where(['no_rawat' => $id,])
			->with('pegawai:nik,nama')
			->where('sumber', '!=', 'SBAR')
			->whereHas('pegawai', function ($q) {
				return $q->where('jbtn', 'not like', '%direktur%')
					->where('jbtn', 'not like', '%spesialis%');
			})
			->orderBy('tgl_perawatan', 'ASC')
			->orderBy('jam_rawat', 'ASC')
			->get();
		return $data;
	}

	function getTTVData(Request $request)
	{
		$id = str_replace('-', '/', $request->no_rawat);
		$data = $this->grafikharian->where(['no_rawat' => $id, 'sumber' => '-'])->get();
		return DataTables::of($data)->make(true);
	}

	function get($noRawat)
	{
		$pemeriksaan = $this->pemeriksaan->where('no_rawat', $noRawat)->get();

		return $pemeriksaan;
	}

	function getParamTTV($noRawat, $param)
	{
		$pemeriksaan = $this->pemeriksaan->where('no_rawat', $noRawat)->select($param)->get();

		return $pemeriksaan;
	}

	private function parseTtvNumericVal($raw, float $minValid, float $maxValid): ?float
	{
		if ($raw === null) {
			return null;
		}
		$cleaned = preg_replace('/[^0-9.\-]/', '', str_replace(',', '.', trim((string) $raw)));
		if ($cleaned === '' || $cleaned === '-' || $cleaned === '.' || !is_numeric($cleaned)) {
			return null;
		}
		$num = (float) $cleaned;
		if ($num <= 0 || $num < $minValid || $num > $maxValid) {
			return null;
		}
		return $num;
	}

	private function buildTtvChartSvgDataUri(array $rows): string
	{
		$colCount = max(1, count($rows));
		$leftN = 46;
		$leftS = 44;
		$leftW = $leftN + $leftS; // 90px total untuk dual axis N & S
		$rightPad = 14;
		$topHeaderH = 38; // 20px Tanggal + 18px Jam
		$gridH = 245;     // 7 interval * 35px (5 sub-grid * 7px)
		$botPad = 16;

		$minGridW = 760;
		$colW = max(46, (int) floor($minGridW / max(1, $colCount)));
		$gridW = $colCount * $colW;
		$totalW = $leftW + $gridW + $rightPad;
		$totalH = $topHeaderH + $gridH + $botPad;

		$suhuToY = function (float $val) use ($topHeaderH, $gridH): float {
			$clamped = max(35.0, min(42.0, $val));
			return $topHeaderH + $gridH - (($clamped - 35.0) / 7.0) * $gridH;
		};

		$nadiToY = function (float $val) use ($topHeaderH, $gridH): float {
			$clamped = max(40.0, min(180.0, $val));
			return $topHeaderH + $gridH - (($clamped - 40.0) / 140.0) * $gridH;
		};

		$esc = fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');

		$svg = [];
		$svg[] = "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"{$totalW}\" height=\"{$totalH}\" viewBox=\"0 0 {$totalW} {$totalH}\">";
		$svg[] = "<rect x=\"0\" y=\"0\" width=\"{$totalW}\" height=\"{$totalH}\" fill=\"#ffffff\"/>";

		// Header kolom Tanggal & Jam (persis seperti lembar Grafik Tanda Vital)
		$svg[] = "<rect x=\"0\" y=\"0\" width=\"{$leftW}\" height=\"20\" fill=\"#e2e8f0\" stroke=\"#334155\" stroke-width=\"1\"/>";
		$svg[] = "<text x=\"" . ($leftW / 2) . "\" y=\"13\" text-anchor=\"middle\" font-family=\"Arial, sans-serif\" font-size=\"9.5\" font-weight=\"bold\" fill=\"#0f172a\">Tanggal</text>";

		$svg[] = "<rect x=\"0\" y=\"20\" width=\"{$leftN}\" height=\"18\" fill=\"#fee2e2\" stroke=\"#334155\" stroke-width=\"1\"/>";
		$svg[] = "<text x=\"" . ($leftN / 2) . "\" y=\"32\" text-anchor=\"middle\" font-family=\"Arial, sans-serif\" font-size=\"9.5\" font-weight=\"bold\" fill=\"#b91c1c\">N</text>";

		$svg[] = "<rect x=\"{$leftN}\" y=\"20\" width=\"{$leftS}\" height=\"18\" fill=\"#dbeafe\" stroke=\"#334155\" stroke-width=\"1\"/>";
		$svg[] = "<text x=\"" . ($leftN + $leftS / 2) . "\" y=\"32\" text-anchor=\"middle\" font-family=\"Arial, sans-serif\" font-size=\"9.5\" font-weight=\"bold\" fill=\"#1d4ed8\">S</text>";

		// Kelompokkan header Tanggal
		$dateGroups = [];
		foreach ($rows as $idx => $r) {
			$tglKey = substr((string) ($r['tgl_perawatan'] ?? '-'), 0, 10);
			$lastIdx = count($dateGroups) - 1;
			if ($lastIdx >= 0 && $dateGroups[$lastIdx]['tgl'] === $tglKey) {
				$dateGroups[$lastIdx]['count']++;
			} else {
				$dateGroups[] = ['tgl' => $tglKey, 'start' => $idx, 'count' => 1];
			}
		}

		foreach ($dateGroups as $gIdx => $g) {
			$gx = $leftW + ($g['start'] * $colW);
			$gw = $g['count'] * $colW;
			$fill = ($gIdx % 2 === 0) ? '#eff6ff' : '#f8fafc';
			$parts = explode('-', $g['tgl']);
			$tglLbl = count($parts) === 3 ? "{$parts[2]}-{$parts[1]}-{$parts[0]}" : $g['tgl'];
			$svg[] = "<rect x=\"{$gx}\" y=\"0\" width=\"{$gw}\" height=\"20\" fill=\"{$fill}\" stroke=\"#334155\" stroke-width=\"1\"/>";
			$svg[] = "<text x=\"" . ($gx + $gw / 2) . "\" y=\"13\" text-anchor=\"middle\" font-family=\"Arial, sans-serif\" font-size=\"9\" font-weight=\"bold\" fill=\"#0f172a\">" . $esc($tglLbl) . "</text>";
		}

		// Sub-header Jam per kolom
		foreach ($rows as $idx => $r) {
			$cx = $leftW + ($idx * $colW);
			$jamLbl = substr((string) ($r['jam_rawat'] ?? '-'), 0, 5);
			$svg[] = "<rect x=\"{$cx}\" y=\"20\" width=\"{$colW}\" height=\"18\" fill=\"#ffffff\" stroke=\"#475569\" stroke-width=\"0.9\"/>";
			$svg[] = "<text x=\"" . ($cx + $colW / 2) . "\" y=\"32\" text-anchor=\"middle\" font-family=\"Arial, sans-serif\" font-size=\"8.5\" font-weight=\"bold\" fill=\"#1e293b\">" . $esc($jamLbl) . "</text>";
		}

		// Kotak skala kiri N & S
		$svg[] = "<rect x=\"0\" y=\"{$topHeaderH}\" width=\"{$leftN}\" height=\"{$gridH}\" fill=\"#fff5f5\" stroke=\"#334155\" stroke-width=\"1\"/>";
		$svg[] = "<rect x=\"{$leftN}\" y=\"{$topHeaderH}\" width=\"{$leftS}\" height=\"{$gridH}\" fill=\"#eff6ff\" stroke=\"#334155\" stroke-width=\"1\"/>";

		// Grid horizontal (7 interval utama x 5 sub-interval = 35 baris halus)
		$totalSubSteps = 35;
		for ($step = 0; $step <= $totalSubSteps; $step++) {
			$y = $topHeaderH + ($step / $totalSubSteps) * $gridH;
			$isMajor = ($step % 5 === 0);
			$stroke = $isMajor ? '#475569' : '#cbd5e1';
			$sw = $isMajor ? '0.9' : '0.5';
			$svg[] = "<line x1=\"{$leftW}\" y1=\"{$y}\" x2=\"" . ($leftW + $gridW) . "\" y2=\"{$y}\" stroke=\"{$stroke}\" stroke-width=\"{$sw}\"/>";

			if ($isMajor) {
				$majorIdx = (int) ($step / 5); // 0 = atas (180 / 42), 7 = bawah (40 / 35)
				$nVal = 180 - ($majorIdx * 20);
				$sVal = 42 - $majorIdx;
				$yTxt = $y + ($majorIdx === 0 ? 9 : ($majorIdx === 7 ? -2 : 3));
				$svg[] = "<line x1=\"0\" y1=\"{$y}\" x2=\"{$leftW}\" y2=\"{$y}\" stroke=\"#64748b\" stroke-width=\"0.7\"/>";
				$svg[] = "<text x=\"" . ($leftN / 2) . "\" y=\"{$yTxt}\" text-anchor=\"middle\" font-family=\"Arial, sans-serif\" font-size=\"9.5\" font-weight=\"bold\" fill=\"#b91c1c\">{$nVal}</text>";
				$svg[] = "<text x=\"" . ($leftN + $leftS / 2) . "\" y=\"{$yTxt}\" text-anchor=\"middle\" font-family=\"Arial, sans-serif\" font-size=\"9.5\" font-weight=\"bold\" fill=\"#1d4ed8\">{$sVal}</text>";
			}
		}

		// Garis vertikal grid per kolom waktu
		for ($i = 0; $i <= $colCount; $i++) {
			$x = $leftW + ($i * $colW);
			$svg[] = "<line x1=\"{$x}\" y1=\"{$topHeaderH}\" x2=\"{$x}\" y2=\"" . ($topHeaderH + $gridH) . "\" stroke=\"#64748b\" stroke-width=\"0.75\"/>";
		}

		// Plot garis Nadi (merah) & Suhu (biru) — saling terhubung melewati titik kosong
		$suhuPoints = [];
		$nadiPoints = [];
		foreach ($rows as $idx => $r) {
			$cx = $leftW + ($idx * $colW) + ($colW / 2);
			$sVal = $this->parseTtvNumericVal($r['suhu_tubuh'] ?? null, 30, 45);
			$nVal = $this->parseTtvNumericVal($r['nadi'] ?? null, 20, 250);

			if ($sVal !== null) {
				$suhuPoints[] = ['x' => $cx, 'y' => $suhuToY($sVal), 'val' => $sVal];
			}
			if ($nVal !== null) {
				$nadiPoints[] = ['x' => $cx, 'y' => $nadiToY($nVal), 'val' => $nVal];
			}
		}

		// Garis Nadi (merah)
		if (count($nadiPoints) >= 2) {
			$pts = implode(' ', array_map(fn ($p) => round($p['x'], 1) . ',' . round($p['y'], 1), $nadiPoints));
			$svg[] = "<polyline fill=\"none\" stroke=\"#dc2626\" stroke-width=\"2.2\" points=\"{$pts}\"/>";
		}
		// Garis Suhu (biru)
		if (count($suhuPoints) >= 2) {
			$pts = implode(' ', array_map(fn ($p) => round($p['x'], 1) . ',' . round($p['y'], 1), $suhuPoints));
			$svg[] = "<polyline fill=\"none\" stroke=\"#2563eb\" stroke-width=\"2.2\" points=\"{$pts}\"/>";
		}

		// Titik & label nilai Nadi (merah)
		foreach ($nadiPoints as $p) {
			$px = round($p['x'], 1);
			$py = round($p['y'], 1);
			$lblY = ($py > $topHeaderH + 14) ? ($py - 6) : ($py + 12);
			$svg[] = "<circle cx=\"{$px}\" cy=\"{$py}\" r=\"3.6\" fill=\"#dc2626\" stroke=\"#ffffff\" stroke-width=\"1\"/>";
			$svg[] = "<text x=\"{$px}\" y=\"{$lblY}\" text-anchor=\"middle\" font-family=\"Arial, sans-serif\" font-size=\"7.8\" font-weight=\"bold\" fill=\"#b91c1c\">" . $esc($p['val']) . "</text>";
		}

		// Titik & label nilai Suhu (biru)
		foreach ($suhuPoints as $p) {
			$px = round($p['x'], 1);
			$py = round($p['y'], 1);
			$lblY = ($py < $topHeaderH + $gridH - 12) ? ($py + 12) : ($py - 6);
			$svg[] = "<circle cx=\"{$px}\" cy=\"{$py}\" r=\"3.6\" fill=\"#2563eb\" stroke=\"#ffffff\" stroke-width=\"1\"/>";
			$svg[] = "<text x=\"{$px}\" y=\"{$lblY}\" text-anchor=\"middle\" font-family=\"Arial, sans-serif\" font-size=\"7.8\" font-weight=\"bold\" fill=\"#1d4ed8\">" . $esc($p['val']) . "</text>";
		}

		// Border luar grafik
		$svg[] = "<rect x=\"{$leftW}\" y=\"{$topHeaderH}\" width=\"{$gridW}\" height=\"{$gridH}\" fill=\"none\" stroke=\"#1e293b\" stroke-width=\"1.2\"/>";
		$svg[] = "</svg>";

		return 'data:image/svg+xml;base64,' . base64_encode(implode('', $svg));
	}

	public function printTTV(Request $request)
	{
		$noRawat = str_replace('-', '/', trim((string) $request->get('no_rawat', '')));
		if ($noRawat === '') {
			abort(400, 'Parameter no_rawat wajib diisi.');
		}

		$regPeriksa = RegPeriksa::with([
			'pasien',
			'dokter',
			'kamarInap' => function ($q) {
				$q->orderBy('tgl_masuk', 'desc')->with('kamar.bangsal');
			},
			'diagnosaPasien' => function ($q) {
				$q->with('penyakit')->orderBy('prioritas', 'asc');
			},
		])->where('no_rawat', $noRawat)->first();

		if (!$regPeriksa) {
			abort(404, 'Data registrasi pasien tidak ditemukan.');
		}

		$records = $this->grafikharian->where(['no_rawat' => $noRawat])
			->where('sumber', '!=', 'SBAR')
			->whereHas('pegawai', function ($q) {
				return $q->where('jbtn', 'not like', '%direktur%')
					->where('jbtn', 'not like', '%spesialis%');
			})
			->orderBy('tgl_perawatan', 'ASC')
			->orderBy('jam_rawat', 'ASC')
			->get();

		$allRows = $records->map(function ($r) {
			return [
				'tgl_perawatan' => $r->tgl_perawatan,
				'jam_rawat' => $r->jam_rawat,
				'suhu_tubuh' => $r->suhu_tubuh,
				'tensi' => $r->tensi,
				'nadi' => $r->nadi,
				'respirasi' => $r->respirasi,
				'spo2' => $r->spo2,
				'o2' => $r->o2,
				'gcs' => $r->gcs,
				'kesadaran' => $r->kesadaran,
			];
		})->values()->all();

		$chunks = count($allRows) > 0 ? array_chunk($allRows, 18) : [[]];
		$pages = [];
		foreach ($chunks as $chunkRows) {
			$dateGroups = [];
			foreach ($chunkRows as $row) {
				$tglKey = substr((string) ($row['tgl_perawatan'] ?? '-'), 0, 10);
				$lastIdx = count($dateGroups) - 1;
				if ($lastIdx >= 0 && $dateGroups[$lastIdx]['tgl'] === $tglKey) {
					$dateGroups[$lastIdx]['count']++;
				} else {
					$dateGroups[] = ['tgl' => $tglKey, 'count' => 1];
				}
			}

			$pages[] = [
				'rows' => $chunkRows,
				'dateGroups' => $dateGroups,
				'chartSvg' => count($chunkRows) > 0 ? $this->buildTtvChartSvgDataUri($chunkRows) : null,
			];
		}

		$latestKamar = $regPeriksa->kamarInap->first();
		$diagnosaMedis = '-';
		if ($latestKamar && !empty($latestKamar->diagnosa_awal) && $latestKamar->diagnosa_awal !== '-') {
			$diagnosaMedis = $latestKamar->diagnosa_awal;
		} elseif ($regPeriksa->diagnosaPasien->isNotEmpty()) {
			$dx1 = $regPeriksa->diagnosaPasien->first();
			$diagnosaMedis = trim(($dx1->kd_penyakit ?? '') . ' - ' . ($dx1->penyakit->nm_penyakit ?? ''), ' -');
		}

		$kamarNama = $latestKamar && $latestKamar->kamar && $latestKamar->kamar->bangsal
			? $latestKamar->kamar->bangsal->nm_bangsal
			: '-';

		Carbon::setLocale('id');
		$tanggalCetak = Carbon::now()->translatedFormat('d F Y');

		$pdf = Pdf::loadView('content.print.grafik_tanda_vital', [
			'regPeriksa' => $regPeriksa,
			'pasien' => $regPeriksa->pasien,
			'dokterDpjp' => $regPeriksa->dokter->nm_dokter ?? '-',
			'kamarNama' => $kamarNama,
			'diagnosaMedis' => $diagnosaMedis,
			'pages' => $pages,
			'totalRows' => count($allRows),
			'tanggalCetak' => $tanggalCetak,
		])->setPaper('a4', 'landscape');

		$safeNoRawat = str_replace('/', '-', $noRawat);
		return $pdf->stream("grafik-tanda-vital-{$safeNoRawat}.pdf");
	}
}
