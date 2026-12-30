<?php

use App\Http\Controllers\AntreanController;
use App\Http\Controllers\AsesmenMedisAnakController;
use App\Http\Controllers\AsesmenMedisRanapKandunganController;
use App\Http\Controllers\AskepRanapAnakController;
use App\Http\Controllers\AskepRanapKandunganController;
use App\Http\Controllers\AskepRanapNeonatusController;
use App\Http\Controllers\AskepUgdController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\BookingRegistrasiController;
use App\Http\Controllers\Bridging\RencanaKontrolController;
use App\Http\Controllers\BridgingRujukanBpjsController;
use App\Http\Controllers\BridgingSepController;
use App\Http\Controllers\BridgingSPRIController;
use App\Http\Controllers\BrigdgingRencanaKontrolController;
use App\Http\Controllers\CatatanAdimeGiziController;
use App\Http\Controllers\CatatanPerawatanController;
use App\Http\Controllers\DataBarangController;
use App\Http\Controllers\DetailPemberianObatController;
use App\Http\Controllers\DiagnosaPasienController;
use App\Http\Controllers\DischargePlanningController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\EwsController;
use App\Http\Controllers\EwsMaternalController;
use App\Http\Controllers\HasilRadiologiController;
use App\Http\Controllers\Icd9Controller;
use App\Http\Controllers\JenisPerawatanRadiologiController;
use App\Http\Controllers\KamarInapController;
use App\Http\Controllers\KlinisResepAntibiotikController;
use App\Http\Controllers\KomunikasiEdukasiObatPulangController;
use App\Http\Controllers\LaporanOperasiController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MappingPoliBpjsController;
use App\Http\Controllers\MasalahAskepRanapController;
use App\Http\Controllers\MasterImunisasiController;
use App\Http\Controllers\MasterMasalahKeperawatanController;
use App\Http\Controllers\MasterRencanaKeperawatanController;
use App\Http\Controllers\MonitoringCairanPasienController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\RsiaRencanaKontrolRalanController;
use App\Http\Controllers\PemeriksaanRalanController;
use App\Http\Controllers\PemeriksaanRanapController;
use App\Http\Controllers\PenilaianMedisKebidananController;
use App\Http\Controllers\PenilaianMedisRanapController;
use App\Http\Controllers\PenyakitController;
use App\Http\Controllers\PeriksaRadiologiController;
use App\Http\Controllers\PermintaanPemeriksaanRadiologiController;
use App\Http\Controllers\PermintaanRadiologiController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PlanOfCareController;
use App\Http\Controllers\PlanOfCareTimController;
use App\Http\Controllers\PoliklinikController;
use App\Http\Controllers\ProsedurPasienController;
use App\Http\Controllers\RanapController;
use App\Http\Controllers\RanapGabungController;
use App\Http\Controllers\RegPeriksaController;
use App\Http\Controllers\RencanaAskepRanapController;
use App\Http\Controllers\ResepDokterController;
use App\Http\Controllers\ResepDokterRacikanController;
use App\Http\Controllers\ResepDokterRacikanDetailController;
use App\Http\Controllers\ResepObatController;
use App\Http\Controllers\ResepPulangController;
use App\Http\Controllers\ResumePasienRanapController;
use App\Http\Controllers\RiwayatImunisasiController;
use App\Http\Controllers\RiwayatPersalinanController;
use App\Http\Controllers\RsiaAsuhanGiziAnakController;
use App\Http\Controllers\RsiaAsuhanGiziDewasaController;
use App\Http\Controllers\RsiaGeneralConsentController;
use App\Http\Controllers\RsiaGrafikHarianController;
use App\Http\Controllers\RsiaHasilKritisController;
use App\Http\Controllers\RsiaKonfirmasiPemeriksaanRanapController;
use App\Http\Controllers\RsiaMappingRacikanController;
use App\Http\Controllers\RsiaMappingRacikanDetailController;
use App\Http\Controllers\RsiaPenilaianPendaftaranController;
use App\Http\Controllers\RsiaVerifPemeriksaanRanapController;
use App\Http\Controllers\SbarController;
use App\Http\Controllers\SkoringTbController;
use App\Http\Controllers\SkriningTbController;
use App\Http\Controllers\SuratKontrolUlangController;
use App\Http\Controllers\TriasePemeriksaanUgd;
use App\Http\Controllers\UgdController;
use App\Http\Controllers\UnduhDokumenController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\VerifikasiDokumenController;
use App\Models\AsesmenMedisIgdController;
use Illuminate\Support\Facades\Route;

Route::get('/antrian', [AntreanController::class, 'index']);
Route::get('/get/antrian', [AntreanController::class, 'getAntrian']);
Route::get('/antrian/suara', [AntreanController::class, 'getSuara']);

Route::get('/login', [LoginController::class, 'index'])
	->name('login')
	->middleware('guest');

Route::post('/login', [LoginController::class, 'authenticate'])
	->middleware(['guest', 'throttle:login']);

Route::get('/erm', function () {
	return redirect('/');
});

Route::middleware(['auth'])->group(function () {
	Route::get('/logout', [LoginController::class, 'logout']);
	Route::get('/', function () {
		$pegawai = session()->get('pegawai');
		$groupedMenus = \App\Models\RsiaErmMenu::getMenusForUser($pegawai);
		foreach ($groupedMenus as $menus) {
			foreach ($menus as $menu) {
				if ($menu->target === '_self' && $menu->url !== 'KYC_DYNAMIC' && !empty($menu->url)) {
					return redirect($menu->url);
				}
			}
		}
		return redirect('/poliklinik');
	});
	Route::get('/periksa/show/{no_rkm_medis}/{tanggal?}', [
		RegPeriksaController::class,
		'show',
	]);
	Route::get('periksa/detail', [RegPeriksaController::class, 'detailPeriksa']);
	Route::get('/upload', [UploadController::class, 'index']);
	Route::get('/upload/summary', [UploadController::class, 'summary'])->name('upload.summary');
	Route::get('/upload/show', [UploadController::class, 'showUpload']);
	Route::delete('/upload/delete/{id}', [UploadController::class, 'delete']);
	Route::post('/upload', [UploadController::class, 'upload']);
	Route::get('/upload/status', [PoliklinikController::class, 'statusUpload']);
	Route::get('/upload/kategori', [UploadController::class, 'kategoriIndex'])->name('upload.kategori.index');
	Route::post('/upload/kategori', [UploadController::class, 'kategoriStore'])->name('upload.kategori.store');
	Route::put('/upload/kategori/{id}', [UploadController::class, 'kategoriUpdate'])->name('upload.kategori.update');
	Route::delete('/upload/kategori/{id}', [UploadController::class, 'kategoriDestroy'])->name('upload.kategori.destroy');

	Route::get('/petugas/cari', [PetugasController::class, 'cari'])->name('petugas.cari');


	Route::post('/booking/buat', [BookingRegistrasiController::class, 'create']);

	Route::get('/asesmen/medis/ugd/print', [AsesmenMedisIgdController::class, 'print']);
	Route::get('/ugd', [UgdController::class, 'index'])->middleware('erm.menu:ugd');
	Route::get('/ugd/get/table', [UgdController::class, 'getTable'])->middleware('erm.menu:ugd');
	Route::get('/ugd/soap/table', [PemeriksaanRalanController::class, 'getTable']);
	// Asesmen Keperawatan UGD
	Route::get('/ugd/asesmen/keperawatan', [AskepUgdController::class, 'get']);
	Route::get('/ugd/asesmen/keperawatan/master', [AskepUgdController::class, 'getMaster']);
	Route::post('/ugd/asesmen/keperawatan/simpan', [AskepUgdController::class, 'createOrUpdate']);
	Route::post('/ugd/asesmen/keperawatan/hapus', [AskepUgdController::class, 'hapus']);
	Route::get('/ugd/asesmen/keperawatan/print', [AskepUgdController::class, 'print']);

	Route::post('/ugd/asesmen/medis/simpan', [AsesmenMedisIgdController::class, 'create'])->middleware('erm.role:dokter');
	Route::post('/ugd/asesmen/medis/ubah', [AsesmenMedisIgdController::class, 'edit'])->middleware('erm.role:dokter');
	Route::get('/ugd/asesmen/medis/{noRawat}', [AsesmenMedisIgdController::class, 'get']);

	// triase UGD
	Route::get('/triase/get/indikator', [TriasePemeriksaanUgd::class, 'getIndikator']);
	route::post('/triase/simpan', [TriasePemeriksaanUgd::class, 'simpan']);
	route::get('/triase/get', [TriasePemeriksaanUgd::class, 'get']);

	// triase UGD Pre-Registrasi
	Route::get('/triase/prereg/unlinked', [\App\Http\Controllers\RsiaTriasePreRegistrasiController::class, 'getUnlinked']);
	Route::get('/triase/prereg/list', [\App\Http\Controllers\RsiaTriasePreRegistrasiController::class, 'getRecentList']);
	Route::get('/triase/prereg/detail/{id}', [\App\Http\Controllers\RsiaTriasePreRegistrasiController::class, 'getDetail']);
	Route::post('/triase/prereg/simpan', [\App\Http\Controllers\RsiaTriasePreRegistrasiController::class, 'store']);
	Route::post('/triase/prereg/link', [\App\Http\Controllers\RsiaTriasePreRegistrasiController::class, 'link']);
	Route::post('/triase/prereg/unlink', [\App\Http\Controllers\RsiaTriasePreRegistrasiController::class, 'unlink']);
	Route::post('/triase/prereg/delete', [\App\Http\Controllers\RsiaTriasePreRegistrasiController::class, 'destroy']);
	Route::get('/triase/prereg/by-no-rawat', [\App\Http\Controllers\RsiaTriasePreRegistrasiController::class, 'getByNoRawat']);

	Route::get('persetujuan/loket/{loket}', [RsiaGeneralConsentController::class, 'index']);
	Route::post('persetujuan/tambah', [RsiaGeneralConsentController::class, 'tambah']);
	Route::get('persetujuan/ambil', [RsiaGeneralConsentController::class, 'ambil']);
	Route::post('persetujuan-umum/save', [RsiaGeneralConsentController::class, 'save'])->name('persetujuan-umum.save');

	Route::get('persetujuan-umum/get', [RsiaGeneralConsentController::class, 'get'])->name('persetujuan-umum.get');
	Route::post('persetujuan/ttd', [RsiaGeneralConsentController::class, 'simpanTtd']);
	Route::delete('persetujuan/hapus', [RsiaGeneralConsentController::class, 'delete']);

	Route::get('/pemeriksaan', [PemeriksaanRalanController::class, 'ambil']);
	Route::get('/pemeriksaan/get', [PemeriksaanRalanController::class, 'get']);
	Route::post('/pemeriksaan/simpan', [PemeriksaanRalanController::class, 'simpan']);
	Route::post('/pemeriksaan/edit', [PemeriksaanRalanController::class, 'edit']);
	Route::delete('/pemeriksaan/delete', [PemeriksaanRalanController::class, 'delete']);

	Route::get('/rencana-kontrol/ralan', [RsiaRencanaKontrolRalanController::class, 'get']);
	Route::post('/rencana-kontrol/ralan/simpan', [RsiaRencanaKontrolRalanController::class, 'simpan']);

	Route::get('/soap/get', [PemeriksaanRanapController::class, 'ambilPemeriksaan']);
	Route::get('/soap/get/table', [PemeriksaanRanapController::class, 'getDataTable']);
	Route::get('/soap', [PemeriksaanRanapController::class, 'ambil']);
	Route::get('/soap/ambil', [PemeriksaanRanapController::class, 'ambilSatu']);
	Route::post('/soap/ubah', [PemeriksaanRanapController::class, 'ubah']);
	Route::post('/soap/simpan', [PemeriksaanRanapController::class, 'simpan']);
	Route::delete('/soap/hapus', [PemeriksaanRanapController::class, 'hapus']);
	Route::get('/soap/trash', [PemeriksaanRanapController::class, 'getTrash'])->middleware('erm.menu:audit-log');
	Route::post('/soap/restore', [PemeriksaanRanapController::class, 'restoreTrash'])->middleware('erm.menu:audit-log');
	Route::post('/soap/verifikasi', [RsiaVerifPemeriksaanRanapController::class, 'create']);
	Route::post('/soap/aso/simpan', [\App\Http\Controllers\RsiaAsoPemeriksaanRanapController::class, 'create'])->middleware('erm.role:superadmin,farmasi');
	Route::post('/soap/aso/hapus', [\App\Http\Controllers\RsiaAsoPemeriksaanRanapController::class, 'delete'])->middleware('erm.role:superadmin,farmasi');


	Route::post('/ranap/sbar/update', [SbarController::class, 'update']);
	Route::post('/ranap/sbar/delete', [SbarController::class, 'delete']);
	Route::post('/ranap/konfirmasi-sbar', [RsiaKonfirmasiPemeriksaanRanapController::class, 'create']);

	Route::get('/soap/chart', [PemeriksaanRanapController::class, 'getTTV']);
	Route::get('/soap/grafik/data', [PemeriksaanRanapController::class, 'getTTVData']);
	Route::get('/soap/grafik/print', [PemeriksaanRanapController::class, 'printTTV'])->name('soap.grafik.print');
	Route::post('/soap/grafik/store', [RsiaGrafikHarianController::class, 'store']);
	Route::delete('/soap/grafik/delete', [RsiaGrafikHarianController::class, 'delete']);

	Route::get('/aturan', [DetailPemberianObatController::class, 'aturanPakai']);
	Route::get('/obat/pemberian', [DetailPemberianObatController::class, 'get']);
	Route::get('/obat/pemberian/table', [DetailPemberianObatController::class, 'getDataTable']);


	Route::get('ranap', [RanapController::class, 'index'])->middleware('erm.menu:ranap');
	Route::get('ranap/pasien', [RanapController::class, 'ranap']);
	Route::get('ranap/pasien/get', [KamarInapController::class, 'get']);
	Route::get('ranap/askep/anak', [AskepRanapAnakController::class, 'get']);
	Route::post('ranap/askep/anak/insert', [AskepRanapAnakController::class, 'insert']);
	Route::post('ranap/askep/anak/create', [AskepRanapAnakController::class, 'createOrUpdate']);
	Route::get('ranap/askep/anak/print', [AskepRanapAnakController::class, 'print']);

	Route::get('ranap/askep/anak/masalah', [MasalahAskepRanapController::class, 'get']);
	Route::get('ranap/askep/anak/rencana', [RencanaAskepRanapController::class, 'get']);
	Route::post('ranap/askep/anak/masalah/insert', [MasalahAskepRanapController::class, 'insert']);
	Route::post('ranap/askep/anak/masalah/delete', [MasalahAskepRanapController::class, 'delete']);
	Route::post('ranap/askep/anak/rencana/insert', [RencanaAskepRanapController::class, 'insert']);
	Route::post('ranap/askep/anak/rencana/delete', [RencanaAskepRanapController::class, 'delete']);

	Route::get('ranap/gabung/bayi', [RanapGabungController::class, 'get']);

	Route::get('ranap/askep/neonatus', [AskepRanapNeonatusController::class, 'get']);
	Route::post('ranap/askep/neonatus/create', [AskepRanapNeonatusController::class, 'createOrUpdate']);

	//    Route::post('ranap/gizi/asuhan/dewasa', [RsiaAsuhanGiziDewasaController::class, 'create']);
//    Route::get('ranap/gizi/asuhan/dewasa', [RsiaAsuhanGiziDewasaController::class, 'get']);

	Route::prefix('ranap')->group(function ($route) {
		$route->prefix('gizi')->group(function ($route) {
			$route->get('asuhan/dewasa', [RsiaAsuhanGiziDewasaController::class, 'get']);
			$route->post('asuhan/dewasa', [RsiaAsuhanGiziDewasaController::class, 'create']);
			$route->get('asuhan/dewasa/print', [RsiaAsuhanGiziDewasaController::class, 'print']);

			$route->get('asuhan/anak', [RsiaAsuhanGiziAnakController::class, 'get']);
			$route->post('asuhan/anak', [RsiaAsuhanGiziAnakController::class, 'create']);
			$route->get('asuhan/anak/print', [RsiaAsuhanGiziAnakController::class, 'print']);

			$route->post('catatan-adime', [CatatanAdimeGiziController::class, 'store']);
			$route->get('catatan-adime', [CatatanAdimeGiziController::class, 'get']);
			$route->delete('catatan-adime', [CatatanAdimeGiziController::class, 'delete']);
			$route->get('catatan-adime/edit', [CatatanAdimeGiziController::class, 'edit']);
			$route->get('catatan-adime/print', [CatatanAdimeGiziController::class, 'print']);
			$route->put('catatan-adime', [CatatanAdimeGiziController::class, 'update']);
		});
	});

	Route::get('master/masalah/keperawatan/table', [MasterMasalahKeperawatanController::class, 'getDataTable']);
	Route::get('master/rencana/keperawatan/table', [MasterRencanaKeperawatanController::class, 'getDataTable']);

	Route::get('ranap/askep/kandungan', [AskepRanapKandunganController::class, 'get']);
	Route::get('ranap/askep/kandungan/print', [AskepRanapKandunganController::class, 'printAskep']);
	Route::post('ranap/askep/kandungan/create', [AskepRanapKandunganController::class, 'createOrUpdate']);

	Route::get('ews/{sttsRawat}/{noRawat}', [EwsController::class, 'get']);
	Route::get('ews/maternal/{sttsRawat}/{noRawat}', [EwsMaternalController::class, 'get']);

	Route::get('dokter/ambil', [DokterController::class, 'ambil'])->name('dokter.ambil');
	Route::get('dokter/cari', [DokterController::class, 'cari'])->name('dokter.cari');

	Route::get('asmed/kebidanan', [PenilaianMedisKebidananController::class, 'index']);
	Route::get('asmed/ranap/anak/print', [AsesmenMedisAnakController::class, 'print']);
	Route::get('asmed/ranap/anak/{noRawat}', [AsesmenMedisAnakController::class, 'get']);
	Route::get('asmed/ranap/anak/rm/{no_rkm_medis}', [AsesmenMedisAnakController::class, 'getByNoRm']);
	Route::post('asmed/ranap/anak/simpan', [AsesmenMedisAnakController::class, 'create']);
	Route::post('asmed/ranap/anak/ubah', [AsesmenMedisAnakController::class, 'update']);

	Route::get('asmed/ranap/kandungan/print', [AsesmenMedisRanapKandunganController::class, 'print']);
	Route::get('asmed/ranap/kandungan/{noRawat}', [AsesmenMedisRanapKandunganController::class, 'get']);
	Route::get('asmed/ranap/kandungan/rm/{no_rkm_medis}', [AsesmenMedisRanapKandunganController::class, 'getByNoRm']);
	Route::post('asmed/ranap/kandungan/simpan', [AsesmenMedisRanapKandunganController::class, 'create']);
	Route::post('asmed/ranap/kandungan/ubah', [AsesmenMedisRanapKandunganController::class, 'update']);

	Route::get('obat/', [DataBarangController::class, 'index'])->middleware('erm.menu:obat');
	Route::get('obat/get/{kode_brng}', [DataBarangController::class, 'get']);
	Route::get('obat/cari', [DataBarangController::class, 'cari'])->name('obat.cari');

	// Kalender Libur Nasional Indonesia
	Route::get('/kalender/hari-libur', [\App\Http\Controllers\KalenderLiburController::class, 'getHariLibur'])->name('kalender.hari-libur');

	// Master Data & API Paket Obat & BHP (Bundling Box)
	Route::get('/obat/paket', [\App\Http\Controllers\PaketObatController::class, 'index'])->name('obat.paket');
	Route::get('/obat/paket/data', [\App\Http\Controllers\PaketObatController::class, 'getPaket'])->name('obat.paket.data');
	Route::get('/obat/paket/detail/{id}', [\App\Http\Controllers\PaketObatController::class, 'getDetail'])->name('obat.paket.detail');
	Route::post('/obat/paket/simpan', [\App\Http\Controllers\PaketObatController::class, 'simpan'])->name('obat.paket.simpan');
	Route::post('/obat/paket/simpan-dari-order', [\App\Http\Controllers\PaketObatController::class, 'simpanDariOrder'])->name('obat.paket.simpan-dari-order');
	Route::delete('/obat/paket/hapus/{id}', [\App\Http\Controllers\PaketObatController::class, 'hapus'])->name('obat.paket.hapus');
	Route::post('/obat/paket/toggle-status/{id}', [\App\Http\Controllers\PaketObatController::class, 'toggleStatus'])->name('obat.paket.toggle-status');

	Route::get('/resep', [ResepObatController::class, 'index'])->middleware('erm.menu:resep');
	Route::post('/resep/create', [ResepObatController::class, 'create']);
	Route::delete('/resep/delete/{noResep}', [ResepObatController::class, 'delete']);
	Route::get('/resep/ambil/tabel', [ResepObatController::class, 'ambilTable']);
	Route::get('/resep/get/rawat/{no_rawat}', [ResepObatController::class, 'getByNoRawat']);
	Route::get('/resep/ambil/sekarang', [ResepObatController::class, 'ambilSekarang']);
	Route::get('/resep/riwayat/{no_rkm_medis}', [ResepObatController::class, 'getByNoRm']);
	Route::post('/resep/copy/{noResep}', [ResepObatController::class, 'copyResep']);
	Route::get('/resep/etiket/{no_resep?}', [ResepObatController::class, 'printEtiket'])->name('resep.etiket');
	Route::get('/resep/etiket-items/{no_resep}', [ResepObatController::class, 'getEtiketItems'])->name('resep.etiket-items');

	// Telaah Farmasi (Telaah Resep & Verifikasi Obat DlgResepObat)
	Route::get('/farmasi/telaah/{no_resep}', [\App\Http\Controllers\TelaahFarmasiController::class, 'get'])->name('farmasi.telaah.get');
	Route::post('/farmasi/telaah', [\App\Http\Controllers\TelaahFarmasiController::class, 'simpan'])->name('farmasi.telaah.simpan');

	// Dashboard Farmasi Ranap (Permintaan Stok Pasien & Substitusi)
	Route::get('/farmasi/permintaan-ranap/data', [\App\Http\Controllers\PermintaanStokObatPasienController::class, 'getFarmasiData'])->name('farmasi.permintaan-ranap.data');
	Route::post('/farmasi/permintaan-ranap/substitusi', [\App\Http\Controllers\PermintaanStokObatPasienController::class, 'substitusi'])->name('farmasi.permintaan-ranap.substitusi');
	Route::post('/farmasi/permintaan-ranap/ubah-aturan-pakai', [\App\Http\Controllers\PermintaanStokObatPasienController::class, 'ubahAturanPakai'])->name('farmasi.permintaan-ranap.ubah-aturan-pakai');
	Route::get('/farmasi/permintaan-ranap/rekonsiliasi-emar', [\App\Http\Controllers\PermintaanStokObatPasienController::class, 'getRekonsiliasiEmar'])->name('farmasi.permintaan-ranap.rekonsiliasi-emar');
	Route::post('/farmasi/permintaan-ranap/verifikasi-billing-emar', [\App\Http\Controllers\PermintaanStokObatPasienController::class, 'verifikasiBillingEmar'])->name('farmasi.permintaan-ranap.verifikasi-billing-emar');
	Route::post('/farmasi/permintaan-ranap/verifikasi-billing-emar-batch', [\App\Http\Controllers\PermintaanStokObatPasienController::class, 'verifikasiBillingEmarBatch'])->name('farmasi.permintaan-ranap.verifikasi-billing-emar-batch');

	// Validasi & Manajemen Item Resep Ralan & Ranap Farmasi
	Route::get('/farmasi/resep-ranap/data', [ResepObatController::class, 'getResepRanap'])->name('farmasi.resep-ranap.data');
	Route::get('/farmasi/resep-ralan/detail/{no_resep}', [ResepObatController::class, 'getDetailRalan'])->name('farmasi.resep-ralan.detail');
	Route::post('/farmasi/resep-ralan/tambah-obat', [ResepObatController::class, 'tambahObatRalan'])->name('farmasi.resep-ralan.tambah-obat');
	Route::post('/farmasi/resep-ralan/ubah-obat', [ResepObatController::class, 'ubahObatRalan'])->name('farmasi.resep-ralan.ubah-obat');
	Route::delete('/farmasi/resep-ralan/hapus-obat', [ResepObatController::class, 'hapusObatRalan'])->name('farmasi.resep-ralan.hapus-obat');
	Route::post('/farmasi/resep-ralan/tambah-racikan', [ResepObatController::class, 'tambahRacikanRalan'])->name('farmasi.resep-ralan.tambah-racikan');
	Route::post('/farmasi/resep-ralan/ubah-racikan', [ResepObatController::class, 'ubahRacikanRalan'])->name('farmasi.resep-ralan.ubah-racikan');
	Route::delete('/farmasi/resep-ralan/hapus-racikan', [ResepObatController::class, 'hapusRacikanRalan'])->name('farmasi.resep-ralan.hapus-racikan');
	Route::post('/farmasi/resep-ralan/tambah-item-racikan', [ResepObatController::class, 'tambahItemRacikanRalan'])->name('farmasi.resep-ralan.tambah-item-racikan');
	Route::post('/farmasi/resep-ralan/ubah-item-racikan', [ResepObatController::class, 'ubahItemRacikanRalan'])->name('farmasi.resep-ralan.ubah-item-racikan');
	Route::delete('/farmasi/resep-ralan/hapus-item-racikan', [ResepObatController::class, 'hapusItemRacikanRalan'])->name('farmasi.resep-ralan.hapus-item-racikan');
	Route::post('/farmasi/resep-ralan/validasi', [ResepObatController::class, 'validasiRalan'])->name('farmasi.resep-ralan.validasi');

	// Permintaan Resep Pulang Farmasi (Sesuai Khanza DlgDaftarPermintaanResep Tab 4)
	Route::get('/farmasi/resep-pulang/permintaan', [ResepPulangController::class, 'getPermintaan'])->name('farmasi.resep-pulang.permintaan');
	Route::get('/farmasi/resep-pulang/detail/{noPermintaan}', [ResepPulangController::class, 'getDetailPermintaan'])->name('farmasi.resep-pulang.detail');
	Route::post('/farmasi/resep-pulang/validasi', [ResepPulangController::class, 'validasiPermintaan'])->name('farmasi.resep-pulang.validasi');
	Route::post('/farmasi/resep-pulang/simpan-item', [ResepPulangController::class, 'simpanItemPermintaan'])->name('farmasi.resep-pulang.simpan-item');
	Route::delete('/farmasi/resep-pulang/hapus-item', [ResepPulangController::class, 'hapusItemPermintaan'])->name('farmasi.resep-pulang.hapus-item');
	Route::delete('/farmasi/resep-pulang/hapus-racikan', [ResepPulangController::class, 'hapusRacikanPermintaan'])->name('farmasi.resep-pulang.hapus-racikan');
	Route::post('/farmasi/resep-pulang/ubah-aturan-pakai', [ResepPulangController::class, 'ubahAturanPakai'])->name('farmasi.resep-pulang.ubah-aturan-pakai');
	Route::get('/farmasi/resep-pulang/etiket/{noPermintaan?}', [ResepPulangController::class, 'printEtiket'])->name('farmasi.resep-pulang.etiket');
	Route::get('/farmasi/resep-pulang/etiket-items/{noPermintaan}', [ResepPulangController::class, 'getEtiketItems'])->name('farmasi.resep-pulang.etiket-items');

	// Permintaan Resep Pulang dari Rawat Inap (Sesuai Khanza DlgPermintaanResepPulang)
	Route::get('/resep-pulang/nomor', [ResepPulangController::class, 'getNomorPermintaan'])->name('resep-pulang.nomor');
	Route::post('/resep-pulang/simpan', [ResepPulangController::class, 'simpanPermintaan'])->name('resep-pulang.simpan');
	Route::get('/resep-pulang/riwayat/{noRawat}', [ResepPulangController::class, 'getRiwayatPasien'])->name('resep-pulang.riwayat');
	Route::delete('/resep-pulang/batal/{noPermintaan}', [ResepPulangController::class, 'batalPermintaan'])->name('resep-pulang.batal');

	// Retur Obat Rawat Inap (Pengajuan & Validasi Farmasi Sesuai Mode Approval)
	Route::get('/retur-obat/riwayat-pemberian', [\App\Http\Controllers\ReturObatRanapController::class, 'getRiwayatObatPasien'])->name('retur-obat.riwayat-pemberian');
	Route::post('/retur-obat/ajukan', [\App\Http\Controllers\ReturObatRanapController::class, 'simpanPengajuan'])->name('retur-obat.ajukan');
	Route::get('/retur-obat/daftar', [\App\Http\Controllers\ReturObatRanapController::class, 'getDaftarPengajuan'])->name('retur-obat.daftar');
	Route::get('/retur-obat/detail/{no_pengajuan}', [\App\Http\Controllers\ReturObatRanapController::class, 'getDetailPengajuan'])->name('retur-obat.detail');
	Route::post('/retur-obat/batal/{no_pengajuan}', [\App\Http\Controllers\ReturObatRanapController::class, 'batalkanPengajuan'])->name('retur-obat.batal');
	Route::post('/retur-obat/validasi/{no_pengajuan}', [\App\Http\Controllers\ReturObatRanapController::class, 'prosesValidasiFarmasi'])->name('retur-obat.validasi');
	Route::get('/retur-obat/cetak/{no_pengajuan}', [\App\Http\Controllers\ReturObatRanapController::class, 'cetakSlip'])->name('retur-obat.cetak');

	// Retur Sisa Stok Obat UDD (Logistik Fisik Loker Pasien -> Depo Farmasi Ranap)
	Route::get('/retur-stok-udd/sisa', [\App\Http\Controllers\ReturStokUddController::class, 'getSisaStokPasien'])->name('retur-stok-udd.sisa');
	Route::post('/retur-stok-udd/ajukan', [\App\Http\Controllers\ReturStokUddController::class, 'simpanPengajuan'])->name('retur-stok-udd.ajukan');
	Route::get('/retur-stok-udd/daftar', [\App\Http\Controllers\ReturStokUddController::class, 'getDaftar'])->name('retur-stok-udd.daftar');
	Route::get('/retur-stok-udd/detail/{no_retur_udd}', [\App\Http\Controllers\ReturStokUddController::class, 'getDetail'])->name('retur-stok-udd.detail');
	Route::post('/retur-stok-udd/batal/{no_retur_udd}', [\App\Http\Controllers\ReturStokUddController::class, 'batalkan'])->name('retur-stok-udd.batal');
	Route::post('/retur-stok-udd/terima/{no_retur_udd}', [\App\Http\Controllers\ReturStokUddController::class, 'prosesPenerimaan'])->name('retur-stok-udd.terima');
	Route::get('/retur-stok-udd/cetak/{no_retur_udd}', [\App\Http\Controllers\ReturStokUddController::class, 'cetak'])->name('retur-stok-udd.cetak');

	// Notifikasi Respon Balik Farmasi ke Rawat Inap / Orderer
	Route::get('/notifikasi/respon-farmasi', [\App\Http\Controllers\NotifikasiFarmasiController::class, 'getResponFarmasi'])->name('notifikasi.respon-farmasi');

	Route::get('/resep/obat/akhir', [ResepObatController::class, 'akhir']);
	Route::get('/resep/obat/ambil', [ResepObatController::class, 'ambil']);
	Route::get('/resep/obat/ubah', [ResepObatController::class, 'ubah']);
	Route::get('/resep/obat/panggil', [ResepObatController::class, 'panggil']);
	Route::post('/resep/obat/simpan', [ResepObatController::class, 'simpan']);
	Route::delete('/resep/obat/hapus/{noResep}', [ResepObatController::class, 'hapus']);

	Route::post('/resep/umum/simpan', [ResepDokterController::class, 'simpan']);
	Route::get('/resep/umum/get/{no_resep?}', [ResepDokterController::class, 'get']);
	Route::post('/resep/umum/ubah', [ResepDokterController::class, 'ubah']);
	Route::delete('/resep/umum/hapus', [ResepDokterController::class, 'hapus']);
	Route::get('/aturan/cari', [ResepDokterController::class, 'cari']);
	Route::get('/resep/cari', [ResepDokterController::class, 'cari']);

	Route::get('/resep/racik/ambil', [ResepDokterRacikanController::class, 'ambil']);
	Route::post('/resep/racik/simpan', [ResepDokterRacikanController::class, 'simpan']);
	Route::post('/resep/racik/ubah', [ResepDokterRacikanController::class, 'ubah']);
	Route::delete('/resep/racik/hapus', [ResepDokterRacikanController::class, 'hapus']);

	Route::get('/resep/racik/detail/ambil', [ResepDokterRacikanDetailController::class, 'ambil']);
	Route::delete('/resep/racik/detail/hapus', [ResepDokterRacikanDetailController::class, 'hapus']);
	Route::post('/resep/racik/detail/simpan', [ResepDokterRacikanDetailController::class, 'simpan']);
	Route::post('/resep/racik/detail/ubah', [ResepDokterRacikanDetailController::class, 'ubah']);

	Route::get('/resep/racik/cari', [RsiaMappingRacikanController::class, 'cari']);
	Route::get('/resep/racik/template/ambil', [RsiaMappingRacikanController::class, 'ambil']);
	Route::delete('/resep/racik/template/hapus', [RsiaMappingRacikanController::class, 'hapus']);
	Route::get('/resep/racik', [RsiaMappingRacikanController::class, 'index'])->middleware('erm.menu:resep/racik');
	Route::post('/resep/racik/template/tambah', [RsiaMappingRacikanController::class, 'tambah']);
	Route::post('/resep/racik/template/detail/tambah', [RsiaMappingRacikanDetailController::class, 'tambah']);
	Route::delete('/resep/racik/template/detail/hapus', [RsiaMappingRacikanDetailController::class, 'hapus']);

	Route::get('/resep/ppra', [KlinisResepAntibiotikController::class, 'get']);
	Route::post('/resep/ppra', [KlinisResepAntibiotikController::class, 'create']);
	Route::delete('/resep/ppra', [KlinisResepAntibiotikController::class, 'delete']);

	Route::get('/pegawai/ambil', [PegawaiController::class, 'ambil']);

	Route::post('/penilaian/pendaftaran/simpan', [RsiaPenilaianPendaftaranController::class, 'simpan']);
	Route::get('/penilaian/medis/ranap/ambil', [PenilaianMedisRanapController::class, 'ambil']);

	Route::get('/penyakit/cari', [PenyakitController::class, 'cari']);
	Route::post('/penyakit/pasien', [DiagnosaPasienController::class, 'insert']);
	Route::post('/penyakit/pasien/tambah', [DiagnosaPasienController::class, 'tambah']);
	Route::get('/penyakit/pasien/ambil', [DiagnosaPasienController::class, 'ambil']);
	Route::delete('/penyakit/pasien/hapus', [DiagnosaPasienController::class, 'hapus'])->name('penyakit.pasien.hapus');

	Route::get('/prosedur/cari', [Icd9Controller::class, 'cari']);
	Route::post('/prosedur/pasien', [ProsedurPasienController::class, 'insert']);
	Route::get('/prosedur/pasien/ambil', [ProsedurPasienController::class, 'ambil']);
	Route::post('/prosedur/pasien/tambah', [ProsedurPasienController::class, 'tambah']);
	Route::delete('/prosedur/pasien/hapus', [ProsedurPasienController::class, 'hapus']);

	Route::get('/operasi/laporan/detail', [LaporanOperasiController::class, 'show']);
	Route::get('/operasi/laporan/{noRawat}', [LaporanOperasiController::class, 'get']);

	Route::get('imunisasi/master', [MasterImunisasiController::class, 'get']);
	Route::post('imunisasi/riwayat/insert', [RiwayatImunisasiController::class, 'insert']);
	Route::delete('imunisasi/riwayat/delete', [RiwayatImunisasiController::class, 'delete']);
	Route::get('imunisasi/riwayat/get/{no_rkm_medis}', [RiwayatImunisasiController::class, 'get']);

	Route::get('riwayat/persalinan/get/{no_rkm_medis}', [RiwayatPersalinanController::class, 'get'])
		->name('riwayat.persalinan.get');
	Route::delete('riwayat/persalinan/delete', [RiwayatPersalinanController::class, 'delete'])
		->name('riwayat.persalinan.delete');
	Route::delete('riwayat/persalinan/delete-bulk', [RiwayatPersalinanController::class, 'delete'])
		->name('riwayat.persalinan.delete.bulk');
	Route::post('riwayat/persalinan/insert', [RiwayatPersalinanController::class, 'insert'])
		->name('riwayat.persalinan.insert');

	Route::get('radiologi', [PeriksaRadiologiController::class, 'view'])->middleware('erm.menu:radiologi');
	Route::get('radiologi/riwayat/{no_rkm_medis}', [PeriksaRadiologiController::class, 'riwayat']);
	Route::get('radiologi/table', [PermintaanRadiologiController::class, 'getTableIndex']);
	Route::get('radiologi/permintaan', [PermintaanRadiologiController::class, 'getByNoRawat']);
	Route::post('radiologi/permintaan', [PermintaanRadiologiController::class, 'create']);
	Route::get('radiologi/permintaan/nomor', [PermintaanRadiologiController::class, 'getNomor']);
	Route::get('radiologi/periksa', [PeriksaRadiologiController::class, 'getByNoRawat']);
	Route::post('radiologi/periksa/update', [PeriksaRadiologiController::class, 'update']);
	Route::get('radiologi/periksa/print', [PeriksaRadiologiController::class, 'print']);
	Route::post('radiologi/hasil/update', [HasilRadiologiController::class, 'update']);
	Route::post('radiologi/hasil/create', [HasilRadiologiController::class, 'create']);
	Route::get('radiologi/hasil', [HasilRadiologiController::class, 'get']);

	Route::get('radiologi/jenis/get', [JenisPerawatanRadiologiController::class, 'get']);
	Route::post('radiologi/permintaan/periksa', [PermintaanPemeriksaanRadiologiController::class, 'create']);

	Route::get('poc', [PlanOfCareController::class, 'get']);
	Route::post('poc/create', [PlanOfCareController::class, 'create']);
	Route::post('poc/tim/create', [PlanOfCareTimController::class, 'create']);
	Route::post('poc/tim/personil/delete/{id}', [PlanOfCareTimController::class, 'delete']);

	// Route::get('/hasil-kritis', [RsiaHasilKritisController::class, 'get']);


	Route::get('skoring/tb', [SkoringTbController::class, 'get']);
	Route::post('skoring/tb', [SkoringTbController::class, 'create']);
	Route::post('skoring/tb/delete', [SkoringTbController::class, 'delete']);
	Route::get('skoring/tb/print/{id}', [SkoringTbController::class, 'print']);

	Route::get('skrining/tb', [SkriningTbController::class, 'get']);
	Route::post('skrining/tb', [SkriningTbController::class, 'create']);
	Route::post('skrining/tb/delete', [SkriningTbController::class, 'delete']);
	Route::get('skrining/tb/print/{id}', [SkriningTbController::class, 'print']);


	//	Route::get('spri/get/{nokartu}/{tanggal}', [BridgingSPRIController::class, 'get']);
	Route::get('spri/get/', [BridgingSPRIController::class, 'get']);
	Route::post('spri/insert', [BridgingSPRIController::class, 'create']);
	Route::get('spri/print/{noSurat}', [BridgingSPRIController::class, 'print']);
	Route::post('rencanaKontrol/insert', [BrigdgingRencanaKontrolController::class, 'create']);
	Route::get('rencanaKontrol/print/{noSurat}', [BrigdgingRencanaKontrolController::class, 'print']);
	Route::post('rujukan/insert', [BridgingRujukanBpjsController::class, 'create']);
	Route::get('rujukan/print/{noRujukan}', [BridgingRujukanBpjsController::class, 'print']);
	Route::post('kontrol/umum/baru', [SuratKontrolUlangController::class, 'create']);

	Route::get('poliklinik/bpjs/{kdPoli}', [MappingPoliBpjsController::class, 'ambil']);
	Route::get('catatan/perawatan', [CatatanPerawatanController::class, 'getCatatan']);
	Route::get('catatan/perawatan/{noRawat}', [CatatanPerawatanController::class, 'get']);
	Route::post('catatan/perawatan/insert', [CatatanPerawatanController::class, 'insert']);
	Route::post('catatan/perawatan/create', [CatatanPerawatanController::class, 'insertOrUpdate']);

	Route::get('resume/ranap/get', [ResumePasienRanapController::class, 'get']);
	Route::post('resume/ranap/insert', [ResumePasienRanapController::class, 'insert']);
	Route::post('resume/ranap/edit', [ResumePasienRanapController::class, 'edit']);
	Route::post('resume/ranap/delete', [ResumePasienRanapController::class, 'delete']);
	Route::get('resume/ranap/audit', [ResumePasienRanapController::class, 'getAuditLog'])->middleware('erm.menu:audit-log');

	Route::get('asesmen/kebutuhan/edukasi', [\App\Http\Controllers\AsesmenKebutuhanEdukasiController::class, 'get']);
	Route::post('asesmen/kebutuhan/edukasi', [\App\Http\Controllers\AsesmenKebutuhanEdukasiController::class, 'create']);
	Route::get('catatan/pelaksanaan/edukasi/pasien/print/rm20', [\App\Http\Controllers\AsesmenKebutuhanEdukasiController::class, 'printRm20']);

	Route::get('catatan/pelaksanaan/edukasi/pasien', [\App\Http\Controllers\CatatanPelaksanaanEdukasiPasienController::class, 'get']);
	Route::post('catatan/pelaksanaan/edukasi/pasien', [\App\Http\Controllers\CatatanPelaksanaanEdukasiPasienController::class, 'create']);
	Route::post('catatan/pelaksanaan/edukasi/pasien/delete', [\App\Http\Controllers\CatatanPelaksanaanEdukasiPasienController::class, 'delete']);
	Route::get('catatan/pelaksanaan/edukasi/pasien/print/rm23', [\App\Http\Controllers\CatatanPelaksanaanEdukasiPasienController::class, 'printRm23']);
	Route::get('catatan/pelaksanaan/edukasi/pasien/print/rm24', [\App\Http\Controllers\CatatanPelaksanaanEdukasiPasienController::class, 'printRm24']);
	Route::get('catatan/pelaksanaan/edukasi/pasien/print/bundle', [\App\Http\Controllers\CatatanPelaksanaanEdukasiPasienController::class, 'printBundle']);

	Route::post('monitoring/cairan/pasien', [MonitoringCairanPasienController::class, 'create']);
	Route::get('monitoring/cairan/pasien', [MonitoringCairanPasienController::class, 'get']);
	Route::post('monitoring/cairan/pasien/delete', [MonitoringCairanPasienController::class, 'delete']);

	Route::get('edukasi-obat-pulang', [KomunikasiEdukasiObatPulangController::class, 'get']);
	Route::post('edukasi-obat-pulang', [KomunikasiEdukasiObatPulangController::class, 'create']);
	Route::post('edukasi-obat-pulang/delete', [KomunikasiEdukasiObatPulangController::class, 'delete']);
	Route::get('resep-pulang', [ResepPulangController::class, 'get']);

	Route::post('discharge-planning', [DischargePlanningController::class, 'create'])->name('discharge-planning.create');
	Route::get('discharge-planning/print', [DischargePlanningController::class, 'print'])->name('discharge-planning.print');
	Route::get('discharge-planning', [DischargePlanningController::class, 'get'])->name('discharge-planning.get');
	Route::delete('discharge-planning', [DischargePlanningController::class, 'delete'])->name('discharge-planning.delete');

	Route::get('transfer/pasien/antar-ruang', [\App\Http\Controllers\TransferPasienAntarRuangController::class, 'get']);
	Route::post('transfer/pasien/antar-ruang', [\App\Http\Controllers\TransferPasienAntarRuangController::class, 'create']);
	Route::post('transfer/pasien/antar-ruang/delete', [\App\Http\Controllers\TransferPasienAntarRuangController::class, 'delete']);
	Route::get('transfer/pasien/antar-ruang/print', [\App\Http\Controllers\TransferPasienAntarRuangController::class, 'print']);

	Route::get('asesmen-geriatri', [\App\Http\Controllers\AsesmenGeriatriController::class, 'get']);
	Route::post('asesmen-geriatri', [\App\Http\Controllers\AsesmenGeriatriController::class, 'create']);
	Route::get('asesmen-geriatri/print', [\App\Http\Controllers\AsesmenGeriatriController::class, 'print']);

	Route::get('ranap/asesmen-geriatri', [\App\Http\Controllers\AsesmenGeriatriController::class, 'get']);
	Route::post('ranap/asesmen-geriatri', [\App\Http\Controllers\AsesmenGeriatriController::class, 'create']);
	Route::get('ranap/asesmen-geriatri/print', [\App\Http\Controllers\AsesmenGeriatriController::class, 'print']);

	Route::get('sep', [BridgingSepController::class, 'index'])->middleware('erm.menu:sep')->name('sep.index');
	Route::get('sep/count', [BridgingSepController::class, 'countSummary'])->name('sep.count');
	Route::get('sep/datatable', [BridgingSepController::class, 'dataTable'])->name('sep.datatable');
	Route::get('sep/{no_sep}', [BridgingSepController::class, 'ambilSep']);

	Route::prefix('persetujuan-anestesi')->group(function () {
		Route::get('/get', [\App\Http\Controllers\RsiaPersetujuanAnestesiController::class, 'get'])->name('persetujuan-anestesi.get');
		Route::get('/dokter-anestesi', [\App\Http\Controllers\RsiaPersetujuanAnestesiController::class, 'getDokterAnestesi'])->name('persetujuan-anestesi.dokter');
		Route::post('/simpan', [\App\Http\Controllers\RsiaPersetujuanAnestesiController::class, 'simpan'])->name('persetujuan-anestesi.simpan');
		Route::delete('/hapus', [\App\Http\Controllers\RsiaPersetujuanAnestesiController::class, 'hapus'])->name('persetujuan-anestesi.hapus');
		Route::get('/print', [\App\Http\Controllers\RsiaPersetujuanAnestesiController::class, 'print'])->name('persetujuan-anestesi.print');
	});

	Route::prefix('asesmen-pra-anestesi')->group(function () {
		Route::get('/get', [\App\Http\Controllers\RsiaAsesmenPraAnestesiController::class, 'get'])->name('asesmen-pra-anestesi.get');
		Route::get('/tarik-penunjang', [\App\Http\Controllers\RsiaAsesmenPraAnestesiController::class, 'tarikPenunjang'])->name('asesmen-pra-anestesi.tarik-penunjang');
		Route::post('/simpan', [\App\Http\Controllers\RsiaAsesmenPraAnestesiController::class, 'simpan'])->name('asesmen-pra-anestesi.simpan');
		Route::delete('/hapus', [\App\Http\Controllers\RsiaAsesmenPraAnestesiController::class, 'hapus'])->name('asesmen-pra-anestesi.hapus');
		Route::get('/print', [\App\Http\Controllers\RsiaAsesmenPraAnestesiController::class, 'print'])->name('asesmen-pra-anestesi.print');
	});

	Route::prefix('laporan-tindakan-anestesi')->group(function () {
		Route::get('/get', [\App\Http\Controllers\RsiaLaporanTindakanAnestesiController::class, 'get'])->name('laporan-tindakan-anestesi.get');
		Route::get('/tarik-data-awal', [\App\Http\Controllers\RsiaLaporanTindakanAnestesiController::class, 'tarikDataAwal'])->name('laporan-tindakan-anestesi.tarik-data');
		Route::post('/simpan', [\App\Http\Controllers\RsiaLaporanTindakanAnestesiController::class, 'simpan'])->name('laporan-tindakan-anestesi.simpan');
		Route::delete('/hapus', [\App\Http\Controllers\RsiaLaporanTindakanAnestesiController::class, 'hapus'])->name('laporan-tindakan-anestesi.hapus');
		Route::get('/print', [\App\Http\Controllers\RsiaLaporanTindakanAnestesiController::class, 'print'])->name('laporan-tindakan-anestesi.print');
	});

	Route::prefix('kriteria-masuk-icu')->group(function () {
		Route::get('/get', [\App\Http\Controllers\RsiaKriteriaMasukIcuController::class, 'get'])->name('kriteria-masuk-icu.get');
		Route::get('/tarik-data-awal', [\App\Http\Controllers\RsiaKriteriaMasukIcuController::class, 'tarikDataAwal'])->name('kriteria-masuk-icu.tarik-data');
		Route::post('/simpan', [\App\Http\Controllers\RsiaKriteriaMasukIcuController::class, 'simpan'])->name('kriteria-masuk-icu.simpan');
		Route::post('/setting-pj', [\App\Http\Controllers\RsiaKriteriaMasukIcuController::class, 'simpanSettingPj'])->name('kriteria-masuk-icu.setting-pj');
		Route::delete('/hapus', [\App\Http\Controllers\RsiaKriteriaMasukIcuController::class, 'hapus'])->name('kriteria-masuk-icu.hapus');
		Route::get('/print', [\App\Http\Controllers\RsiaKriteriaMasukIcuController::class, 'print'])->name('kriteria-masuk-icu.print');
	});

	Route::prefix('kriteria-masuk-picu')->group(function () {
		Route::get('/get', [\App\Http\Controllers\RsiaKriteriaMasukPicuController::class, 'get'])->name('kriteria-masuk-picu.get');
		Route::get('/tarik-data-awal', [\App\Http\Controllers\RsiaKriteriaMasukPicuController::class, 'tarikDataAwal'])->name('kriteria-masuk-picu.tarik-data');
		Route::post('/simpan', [\App\Http\Controllers\RsiaKriteriaMasukPicuController::class, 'simpan'])->name('kriteria-masuk-picu.simpan');
		Route::post('/setting-pj', [\App\Http\Controllers\RsiaKriteriaMasukPicuController::class, 'simpanSettingPj'])->name('kriteria-masuk-picu.setting-pj');
		Route::delete('/hapus', [\App\Http\Controllers\RsiaKriteriaMasukPicuController::class, 'hapus'])->name('kriteria-masuk-picu.hapus');
		Route::get('/print', [\App\Http\Controllers\RsiaKriteriaMasukPicuController::class, 'print'])->name('kriteria-masuk-picu.print');
	});

	Route::prefix('kriteria-masuk-nicu')->group(function () {
		Route::get('/get', [\App\Http\Controllers\RsiaKriteriaMasukNicuController::class, 'get'])->name('kriteria-masuk-nicu.get');
		Route::get('/tarik-data-awal', [\App\Http\Controllers\RsiaKriteriaMasukNicuController::class, 'tarikDataAwal'])->name('kriteria-masuk-nicu.tarik-data');
		Route::post('/simpan', [\App\Http\Controllers\RsiaKriteriaMasukNicuController::class, 'simpan'])->name('kriteria-masuk-nicu.simpan');
		Route::post('/setting-pj', [\App\Http\Controllers\RsiaKriteriaMasukNicuController::class, 'simpanSettingPj'])->name('kriteria-masuk-nicu.setting-pj');
		Route::delete('/hapus', [\App\Http\Controllers\RsiaKriteriaMasukNicuController::class, 'hapus'])->name('kriteria-masuk-nicu.hapus');
		Route::get('/print', [\App\Http\Controllers\RsiaKriteriaMasukNicuController::class, 'print'])->name('kriteria-masuk-nicu.print');
	});

	Route::prefix('kriteria-keluar-icu')->group(function () {
		Route::get('/get', [\App\Http\Controllers\RsiaKriteriaKeluarIcuController::class, 'get'])->name('kriteria-keluar-icu.get');
		Route::get('/tarik-data-awal', [\App\Http\Controllers\RsiaKriteriaKeluarIcuController::class, 'tarikDataAwal'])->name('kriteria-keluar-icu.tarik-data');
		Route::post('/simpan', [\App\Http\Controllers\RsiaKriteriaKeluarIcuController::class, 'simpan'])->name('kriteria-keluar-icu.simpan');
		Route::delete('/hapus', [\App\Http\Controllers\RsiaKriteriaKeluarIcuController::class, 'hapus'])->name('kriteria-keluar-icu.hapus');
		Route::get('/print', [\App\Http\Controllers\RsiaKriteriaKeluarIcuController::class, 'print'])->name('kriteria-keluar-icu.print');
		Route::get('/notifikasi-dokter', [\App\Http\Controllers\RsiaKriteriaKeluarIcuController::class, 'getNotifikasiDokter'])->name('kriteria-keluar-icu.notifikasi-dokter');
		Route::post('/validasi-dokter/{id}', [\App\Http\Controllers\RsiaKriteriaKeluarIcuController::class, 'validasiDokter'])->name('kriteria-keluar-icu.validasi-dokter');
	});

	Route::prefix('kriteria-keluar-picu')->group(function () {
		Route::get('/get', [\App\Http\Controllers\RsiaKriteriaKeluarPicuController::class, 'get'])->name('kriteria-keluar-picu.get');
		Route::get('/tarik-data-awal', [\App\Http\Controllers\RsiaKriteriaKeluarPicuController::class, 'tarikDataAwal'])->name('kriteria-keluar-picu.tarik-data');
		Route::post('/simpan', [\App\Http\Controllers\RsiaKriteriaKeluarPicuController::class, 'simpan'])->name('kriteria-keluar-picu.simpan');
		Route::delete('/hapus', [\App\Http\Controllers\RsiaKriteriaKeluarPicuController::class, 'hapus'])->name('kriteria-keluar-picu.hapus');
		Route::get('/print', [\App\Http\Controllers\RsiaKriteriaKeluarPicuController::class, 'print'])->name('kriteria-keluar-picu.print');
		Route::get('/notifikasi-dokter', [\App\Http\Controllers\RsiaKriteriaKeluarPicuController::class, 'getNotifikasiDokter'])->name('kriteria-keluar-picu.notifikasi-dokter');
		Route::post('/validasi-dokter/{id}', [\App\Http\Controllers\RsiaKriteriaKeluarPicuController::class, 'validasiDokter'])->name('kriteria-keluar-picu.validasi-dokter');
	});

	Route::prefix('kriteria-keluar-nicu')->group(function () {
		Route::get('/get', [\App\Http\Controllers\RsiaKriteriaKeluarNicuController::class, 'get'])->name('kriteria-keluar-nicu.get');
		Route::get('/tarik-data-awal', [\App\Http\Controllers\RsiaKriteriaKeluarNicuController::class, 'tarikDataAwal'])->name('kriteria-keluar-nicu.tarik-data');
		Route::post('/simpan', [\App\Http\Controllers\RsiaKriteriaKeluarNicuController::class, 'simpan'])->name('kriteria-keluar-nicu.simpan');
		Route::delete('/hapus', [\App\Http\Controllers\RsiaKriteriaKeluarNicuController::class, 'hapus'])->name('kriteria-keluar-nicu.hapus');
		Route::get('/print', [\App\Http\Controllers\RsiaKriteriaKeluarNicuController::class, 'print'])->name('kriteria-keluar-nicu.print');
		Route::get('/notifikasi-dokter', [\App\Http\Controllers\RsiaKriteriaKeluarNicuController::class, 'getNotifikasiDokter'])->name('kriteria-keluar-nicu.notifikasi-dokter');
		Route::post('/validasi-dokter/{id}', [\App\Http\Controllers\RsiaKriteriaKeluarNicuController::class, 'validasiDokter'])->name('kriteria-keluar-nicu.validasi-dokter');
	});

	Route::prefix('transfusi-darah')->group(function () {
		Route::get('/get', [\App\Http\Controllers\RsiaMonitoringTransfusiDarahController::class, 'get'])->name('transfusi-darah.get');
		Route::post('/kantong/simpan', [\App\Http\Controllers\RsiaMonitoringTransfusiDarahController::class, 'simpanKantong'])->name('transfusi-darah.kantong.simpan');
		Route::delete('/kantong/hapus', [\App\Http\Controllers\RsiaMonitoringTransfusiDarahController::class, 'hapusKantong'])->name('transfusi-darah.kantong.hapus');
		Route::post('/observasi/simpan', [\App\Http\Controllers\RsiaMonitoringTransfusiDarahController::class, 'simpanObservasi'])->name('transfusi-darah.observasi.simpan');
		Route::delete('/observasi/hapus', [\App\Http\Controllers\RsiaMonitoringTransfusiDarahController::class, 'hapusObservasi'])->name('transfusi-darah.observasi.hapus');
		Route::get('/print', [\App\Http\Controllers\RsiaMonitoringTransfusiDarahController::class, 'print'])->name('transfusi-darah.print');
		Route::get('/notifikasi-dpjp', [\App\Http\Controllers\RsiaMonitoringTransfusiDarahController::class, 'getNotifikasiDpjp'])->name('transfusi-darah.notifikasi-dpjp');
		Route::post('/konfirmasi-dpjp/{id}', [\App\Http\Controllers\RsiaMonitoringTransfusiDarahController::class, 'konfirmasiDpjp'])->name('transfusi-darah.konfirmasi-dpjp');
	});

	Route::prefix('verif-asesmen-medis')->group(function () {
		Route::get('/list', [\App\Http\Controllers\RsiaVerifAsesmenMedisController::class, 'list'])->name('verif-asesmen-medis.list');
		Route::get('/detail', [\App\Http\Controllers\RsiaVerifAsesmenMedisController::class, 'detail'])->name('verif-asesmen-medis.detail');
		Route::post('/verifikasi', [\App\Http\Controllers\RsiaVerifAsesmenMedisController::class, 'verifikasi'])->name('verif-asesmen-medis.verifikasi');
	});

	Route::get('audit-logs', [AuditLogController::class, 'get'])->middleware('erm.menu:audit-log')->name('audit-logs.get');
	Route::prefix('audit-log')->middleware('erm.menu:audit-log')->group(function () {
		Route::get('/', [AuditLogController::class, 'dashboard'])->name('audit-log.index');
		Route::get('/analytics', [AuditLogController::class, 'analytics'])->name('audit-log.analytics');
		Route::get('/table', [AuditLogController::class, 'table'])->name('audit-log.table');
		Route::get('/detail/{id}', [AuditLogController::class, 'detail'])->name('audit-log.detail');
		Route::get('/export', [AuditLogController::class, 'exportCsv'])->name('audit-log.export');
	});
	Route::get('/nosurat/{poli}', [SuratKontrolUlangController::class, 'setNoSurat']);
	Route::get('/noreg/{tanggal}/{poli}/{dokter}', [BookingRegistrasiController::class, 'setNoReg']);
	Route::get('/norawat/{tanggal}', [RegPeriksaController::class, 'setNoRawat']);
});

// Public verification & secure download endpoints (rate limited)
Route::get('/verify/persetujuan-umum/{uuid}', [RsiaGeneralConsentController::class, 'verify'])->name('verify.persetujuan-umum');
Route::get('/dokumen/verify/{uuid}', [VerifikasiDokumenController::class, 'verify'])->middleware('throttle:30,1')->name('dokumen.verify');
Route::post('/dokumen/verifikasi-unduh', [UnduhDokumenController::class, 'verifikasi'])->middleware('throttle:15,1')->name('dokumen.verifikasi-unduh');
Route::get('/dokumen/{uuid}/unduh-file', [UnduhDokumenController::class, 'file'])
	->middleware(['signed', 'throttle:30,1'])
	->name('dokumen.unduh.file');

require __DIR__ . '/partials/asesmen_nyeri.php';
require __DIR__ . '/partials/pasien.php';
require __DIR__ . '/partials/bridging_bpjs.php';
require __DIR__ . '/partials/registrasi.php';
require __DIR__ . '/partials/poliklinik.php';
require __DIR__ . '/partials/lab.php';
require __DIR__ . '/partials/resiko_jatuh.php';
require __DIR__ . '/partials/databarang.php';
require __DIR__ . '/partials/tindakan.php';
require __DIR__ . '/partials/mapping.php';
require __DIR__ . '/partials/logs.php';
require __DIR__ . '/partials/ranap.php';
require __DIR__ . '/partials/hasil_kritis.php';
require __DIR__ . '/partials/askep.php';
require __DIR__ . '/partials/satusehat.php';
require __DIR__ . '/partials/operasi.php';
require __DIR__ . '/partials/pengaturan_menu.php';

// Route::get('/file', function () {
// $file = Storage::disk('custom')->url('LOGO RSIA (2).png');
// dd($file);
// dd($file);ln -s
// return $file->put('muchron.tlnxt', 'SKSKSKSKSKSKSKSK');
// return $gbr = $file->download('DSCF0002.JPG');
// // echo $gbr;
// return $g = $file->download('DSCF0002.JPG');
// return $html = "<br/><img src='" . $file . "' />";
// dd($file);
// });

// Route::get('/print', [PeriksaRadiologiController::class, 'print']);
// Removed unauthenticated debug mutation route (/test-resep)