<?php

namespace App\Http\Controllers;

use App\Http\Action\LogSoapRanapAction;
use Carbon\Carbon;
use App\Models\RsiaLogSoap;
use App\Models\GrafikHarian;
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
			->where('sumber', '!=', 'SBAR')
			->whereHas('pegawai', function ($q) {
				return $q->where('jbtn', 'not like', '%direktur%')
					->where('jbtn', 'not like', '%spesialis%');
			})->get();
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
}
