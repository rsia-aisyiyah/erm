<?php

namespace App\Http\Controllers;

use App\Models\DiagnosaPasien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DiagnosaPasienController extends Controller
{


	protected $diagnosa;
	protected $track;

	public function __construct()
	{

		$this->prosedur = new DiagnosaPasien();
		$this->track = new TrackerSqlController();
	}

	public function tambah(Request $request)
	{
		$penyakit = $this->prosedur->create([
			'no_rawat' => $request->no_rawat,
			'kd_penyakit' => $request->kd_penyakit,
			'status' => $request->status,
			'prioritas' => $request->prioritas,
		]);

		return response()->json($penyakit);
	}

	public function insert(Request $request)
	{
		try {
			$data = $request->data;
			DB::transaction(function () use ($request, $data) {
				$this->hapus($request);
				if (is_array($data) && count($data) > 0) {
					$create = $this->prosedur->insert($data);
					if ($create) {
						foreach ($data as $item) {
							$this->track->insertSql($this->prosedur, $item);
						}
					}
				}
			});
		} catch (\Throwable $e) {
			return response()->json($e->getMessage(), 500);
		}

		return response()->json('Success', 200);
	}

	public function ambil(Request $request)
	{

		$penyakit = $this->prosedur->with('penyakit')
			->where('no_rawat', $request->no_rawat)
			->orderBy('prioritas', 'ASC')->get();

		return response()->json($penyakit);
	}

	public function hapus(Request $request)
	{
		try {
			$request->validate([
				'no_rawat' => 'required',
			]);

			$query = $this->prosedur->where('no_rawat', $request->no_rawat);
			$key = ['no_rawat' => $request->no_rawat];

			if ($request->filled('kd_penyakit')) {
				$query->where('kd_penyakit', $request->kd_penyakit);
				$key['kd_penyakit'] = $request->kd_penyakit;
			}

			$deleted = $query->delete();

			if ($deleted > 0) {
				$this->track->deleteSql($this->prosedur, $key);
				return response()->json(['message' => 'Deleted', 'deleted_rows' => $deleted]);
			}

			return response()->json(['message' => 'Data not found'], 404);
		} catch (\Exception $e) {
			return response()->json(['message' => $e->getMessage()], 500);
		}
	}
}
