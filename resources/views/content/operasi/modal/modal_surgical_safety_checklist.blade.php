@php
    $sscDokterList =
        $dokterList ??
        \App\Models\Dokter::where('status', '1')
            ->orderBy('nm_dokter', 'asc')
            ->get(['kd_dokter', 'nm_dokter']);
    $sscDokterAnestesiList = \App\Models\Dokter::where('status', '1')
        ->where('kd_sps', 'S0002')
        ->orderBy('nm_dokter', 'asc')
        ->get(['kd_dokter', 'nm_dokter']);
    $sscPetugasList =
        $pegawaiList ??
        \App\Models\Petugas::where('status', '1')
            ->orderBy('nama', 'asc')
            ->get(['nip', 'nama']);
@endphp

<!-- Modal Surgical Safety Checklist (Sign In, Time Out, Sign Out) -->
<div class="modal fade" id="modalSurgicalSafetyChecklist" tabindex="-1" aria-labelledby="modalSscLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">

            <div class="modal-header bg-primary text-white py-2 px-3 align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-2 bg-white bg-opacity-25 p-2 d-flex align-items-center justify-content-center"
                        style="width: 34px; height: 34px;">
                        <i class="bi bi-shield-check fs-5"></i>
                    </div>
                    <div>
                        <h6 class="modal-title fw-bold mb-0" id="modalSscLabel">SURGICAL SAFETY KRITERIA</h6>
                        <small class="text-white-50" style="font-size: 11px;">
                            Sign In (Sebelum Induksi) &bull; Time Out (Sebelum Insisi) &bull; Sign Out (Sebelum
                            Meninggalkan OK)
                        </small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 ms-auto">
                    @if (\App\Models\RsiaErmMenu::canAccessAudit(session()->get('pegawai')))
                        <button type="button" class="btn btn-outline-warning btn-sm py-1 px-2"
                            onclick="openSscAuditLog()" title="Riwayat Audit Surgical Safety Checklist (IT &amp; RM)"
                            style="font-size: 11.5px;">
                            <i class="bi bi-clock-history me-1"></i>Audit Log
                        </button>
                    @endif
                    <button type="button" class="btn btn-outline-light btn-sm py-1 px-2"
                        onclick="cetakSurgicalSafetyChecklist()" style="font-size: 11.5px;">
                        <i class="bi bi-printer me-1"></i>Cetak PDF
                    </button>
                    <button type="button" class="btn-close btn-close-white m-0" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
            </div>

            <div class="modal-body p-3 bg-light">
                <input type="hidden" id="ssc_no_rawat">
                <input type="hidden" id="ssc_checklist_id">

                <!-- Pilih / Tambah Checklist (Mendukung >1 Operasi per Perawatan) -->
                <div class="card border-0 shadow-sm rounded-3 mb-3 bg-white">
                    <div class="card-body p-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2 flex-grow-1">
                            <span class="small fw-bold text-primary text-nowrap"><i
                                    class="bi bi-list-ol me-1"></i>Tindakan / Checklist:</span>
                            <select class="form-select form-select-sm" id="ssc_checklist_selector"
                                style="max-width: 440px;">
                                <option value="">+ Checklist Baru</option>
                            </select>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-outline-danger btn-sm fw-semibold d-none"
                                id="btnHapusSsc" onclick="hapusSscAktif()">
                                <i class="bi bi-trash3 me-1"></i>Hapus Checklist
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm fw-semibold"
                                onclick="buatSscBaru()">
                                <i class="bi bi-plus-circle me-1"></i>+ Checklist Baru
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Identitas & Header Checklist -->
                <div class="card border-0 shadow-sm rounded-3 mb-3 bg-white border-start border-primary border-4">
                    <div class="card-body p-3">
                        <div class="row g-2 align-items-center mb-2">
                            <div class="col-md-4">
                                <span class="text-muted d-block" style="font-size: 10px;">NAMA PASIEN (L/P) &amp; NO.
                                    RM</span>
                                <span class="fw-bold text-dark" id="sscPasienNama">-</span>
                                <span class="badge bg-primary font-monospace ms-1" id="sscPasienNoRm">-</span>
                            </div>
                            <div class="col-md-4">
                                <span class="text-muted d-block" style="font-size: 10px;">NO. RAWAT &amp; TGL LAHIR /
                                    UMUR / GOL. DARAH</span>
                                <span class="fw-bold font-monospace text-primary d-block" id="sscPasienNoRawat">-</span>
                                <small class="text-muted d-block" id="sscPasienTglLahir">-</small>
                                <small class="text-dark fw-semibold" id="sscPasienGolDarah">Gol. Darah: -</small>
                            </div>
                            <div class="col-md-4">
                                <label for="ssc_tanggal_operasi" class="form-label small fw-bold mb-1">Tanggal
                                    Operasi</label>
                                <input type="date" class="form-control form-control-sm" id="ssc_tanggal_operasi"
                                    value="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label for="ssc_ruang" class="form-label small fw-bold mb-1">Ruang / Unit</label>
                                <input type="text" class="form-control form-control-sm" id="ssc_ruang"
                                    placeholder="Contoh: OK / Kamar Bedah...">
                            </div>
                            <div class="col-md-8">
                                <label for="ssc_diagnosa" class="form-label small fw-bold mb-1">Diagnosa</label>
                                <input type="text" class="form-control form-control-sm" id="ssc_diagnosa"
                                    placeholder="Diagnosa pra/pasca operasi...">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Navigasi 3 Bagian Mandiri -->
                <ul class="nav nav-pills nav-fill mb-3 bg-white p-2 rounded-3 border shadow-sm" id="sscTabList"
                    role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold py-2" id="ssc-tab-signin-btn" data-bs-toggle="pill"
                            data-bs-target="#ssc-pane-signin" type="button" role="tab">
                            <i class="bi bi-1-circle me-1"></i>SIGN IN
                            <span class="badge bg-secondary ms-1" id="sscBadgeSignIn"
                                style="font-size: 10px;">Belum</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold py-2" id="ssc-tab-timeout-btn" data-bs-toggle="pill"
                            data-bs-target="#ssc-pane-timeout" type="button" role="tab">
                            <i class="bi bi-2-circle me-1"></i>TIME OUT
                            <span class="badge bg-secondary ms-1" id="sscBadgeTimeOut"
                                style="font-size: 10px;">Belum</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold py-2" id="ssc-tab-signout-btn" data-bs-toggle="pill"
                            data-bs-target="#ssc-pane-signout" type="button" role="tab">
                            <i class="bi bi-3-circle me-1"></i>SIGN OUT
                            <span class="badge bg-secondary ms-1" id="sscBadgeSignOut"
                                style="font-size: 10px;">Belum</span>
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="sscTabContent">

                    <!-- BAGIAN 1: SIGN IN -->
                    <div class="tab-pane fade show active" id="ssc-pane-signin" role="tabpanel">
                        <form id="formSscSignIn" class="card border-0 shadow-sm rounded-3 bg-white">
                            <div
                                class="card-header bg-light py-2 px-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div>
                                    <span class="fw-bold text-primary">BAGIAN 1: SIGN IN</span>
                                    <small class="d-block text-muted">Dilakukan sebelum induksi anestesi, dihadiri
                                        minimal oleh perawat &amp; ahli anestesi</small>
                                </div>
                                <small class="text-muted" id="sscWaktuSignIn"></small>
                            </div>
                            <div class="card-body p-3">
                                <div class="table-responsive mb-3">
                                    <table class="table table-bordered table-sm align-middle mb-0"
                                        style="font-size: 12px;">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Indikator</th>
                                                <th class="text-center" style="width: 90px;">Ya</th>
                                                <th class="text-center" style="width: 90px;">Tidak</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="table-secondary fw-bold">
                                                <td colspan="3">1. Pasien telah dikonfirmasi meliputi :</td>
                                            </tr>
                                            @php
                                                $signInRows = [
                                                    [
                                                        'name' => 'konfirmasi_identitas_gelang',
                                                        'label' => 'a. Identitas dan gelang pasien',
                                                    ],
                                                    [
                                                        'name' => 'konfirmasi_lokasi_operasi',
                                                        'label' => 'b. Lokasi operasi',
                                                    ],
                                                    ['name' => 'konfirmasi_prosedur', 'label' => 'c. Prosedur'],
                                                    [
                                                        'name' => 'konfirmasi_persetujuan_operasi',
                                                        'label' => 'd. Persetujuan operasi',
                                                    ],
                                                ];
                                                $signInRows2 = [
                                                    [
                                                        'name' => 'lokasi_operasi_diberi_tanda',
                                                        'label' => 'a. Sudah diberi tanda',
                                                    ],
                                                    [
                                                        'name' => 'lokasi_operasi_tidak_dapat_dilakukan',
                                                        'label' => 'b. Tidak dapat dilakukan',
                                                    ],
                                                ];
                                                $signInRows3 = [
                                                    [
                                                        'name' => 'mesin_obat_anestesi_lengkap',
                                                        'label' =>
                                                            '3. Mesin dan obat-obat anestesi sudah dicek lengkap',
                                                    ],
                                                    [
                                                        'name' => 'pulse_oximeter_berfungsi',
                                                        'label' => '4. Pulse oximeter sudah dicek dan berfungsi baik',
                                                    ],
                                                    [
                                                        'name' => 'riwayat_alergi',
                                                        'label' => '5. Apakah pasien mempunyai riwayat alergi',
                                                    ],
                                                    [
                                                        'name' => 'kesulitan_bernapas_risiko_aspirasi',
                                                        'label' =>
                                                            '6. Kesulitan bernapas/risiko aspirasi : Tersediakan peralatan/bantuan',
                                                    ],
                                                    [
                                                        'name' => 'risiko_kehilangan_darah',
                                                        'label' =>
                                                            '7. Risiko kehilangan darah > 500 ml (7 ml/kg BB pada anak)',
                                                    ],
                                                    [
                                                        'name' => 'dua_akses_intravena',
                                                        'label' =>
                                                            '8. Dua akses intravena/akses sentral dan rencana terapi cairan',
                                                    ],
                                                ];
                                            @endphp
                                            @foreach ($signInRows as $r)
                                                <tr>
                                                    <td class="ps-3">{{ $r['label'] }}</td>
                                                    <td class="text-center"><input class="form-check-input"
                                                            type="radio" name="{{ $r['name'] }}" value="Ya">
                                                    </td>
                                                    <td class="text-center"><input class="form-check-input"
                                                            type="radio" name="{{ $r['name'] }}" value="Tidak">
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <tr class="table-secondary fw-bold">
                                                <td colspan="3">2. Lokasi operasi</td>
                                            </tr>
                                            @foreach ($signInRows2 as $r)
                                                <tr>
                                                    <td class="ps-3">{{ $r['label'] }}</td>
                                                    <td class="text-center"><input class="form-check-input"
                                                            type="radio" name="{{ $r['name'] }}" value="Ya">
                                                    </td>
                                                    <td class="text-center"><input class="form-check-input"
                                                            type="radio" name="{{ $r['name'] }}" value="Tidak">
                                                    </td>
                                                </tr>
                                            @endforeach
                                            @foreach ($signInRows3 as $r)
                                                <tr>
                                                    <td class="fw-semibold">{{ $r['label'] }}</td>
                                                    <td class="text-center"><input class="form-check-input"
                                                            type="radio" name="{{ $r['name'] }}" value="Ya">
                                                    </td>
                                                    <td class="text-center"><input class="form-check-input"
                                                            type="radio" name="{{ $r['name'] }}" value="Tidak">
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="row g-2 align-items-end">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold mb-1">Tanda Tangan / Dokter
                                            Anestesi</label>
                                        <select class="form-select form-select-sm ssc-select2" name="kd_anestesi"
                                            id="ssc_si_kd_anestesi">
                                            <option value="">-- Pilih Dokter Anestesi --</option>
                                            @foreach ($sscDokterAnestesiList as $dok)
                                                <option value="{{ $dok->kd_dokter }}">{{ $dok->nm_dokter }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold mb-1">Tanda Tangan / Perawat
                                            Sirkuler</label>
                                        <select class="form-select form-select-sm ssc-select2"
                                            name="nip_perawat_sirkuler" id="ssc_si_nip_sirkuler">
                                            <option value="">-- Pilih Perawat Sirkuler --</option>
                                            @foreach ($sscPetugasList as $ptg)
                                                <option value="{{ $ptg->nip }}">{{ $ptg->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-white py-2 px-3 d-flex justify-content-end">
                                <button type="button" class="btn btn-primary btn-sm px-3 fw-bold"
                                    id="btnSimpanSscSignIn" onclick="simpanSscSignIn()">
                                    <i class="bi bi-save2 me-1"></i>Simpan Sign In
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- BAGIAN 2: TIME OUT -->
                    <div class="tab-pane fade" id="ssc-pane-timeout" role="tabpanel">
                        <form id="formSscTimeOut" class="card border-0 shadow-sm rounded-3 bg-white">
                            <div
                                class="card-header bg-light py-2 px-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div>
                                    <span class="fw-bold text-warning-emphasis">BAGIAN 2: TIME OUT</span>
                                    <small class="d-block text-muted">Dilakukan sebelum insisi, dihadiri minimal oleh
                                        perawat, ahli anestesi, operator</small>
                                </div>
                                <small class="text-muted" id="sscWaktuTimeOut"></small>
                            </div>
                            <div class="card-body p-3">
                                <div class="table-responsive mb-3">
                                    <table class="table table-bordered table-sm align-middle mb-0"
                                        style="font-size: 12px;">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Indikator</th>
                                                <th class="text-center" style="width: 90px;">Ya</th>
                                                <th class="text-center" style="width: 90px;">Tidak</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="fw-semibold">1. Menyebutkan nama dan peran masing-masing
                                                    anggota tim</td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="menyebutkan_nama_peran_tim"
                                                        value="Ya"></td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="menyebutkan_nama_peran_tim"
                                                        value="Tidak"></td>
                                            </tr>
                                            <tr class="table-secondary fw-bold">
                                                <td colspan="3">2. Konfirmasi meliputi :</td>
                                            </tr>
                                            <tr>
                                                <td class="ps-3">a. Nama pasien</td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="konfirmasi_nama_pasien" value="Ya">
                                                </td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="konfirmasi_nama_pasien" value="Tidak">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="ps-3">b. Prosedur</td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="konfirmasi_prosedur" value="Ya">
                                                </td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="konfirmasi_prosedur" value="Tidak">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="ps-3">c. Lokasi insisi</td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="konfirmasi_lokasi_insisi"
                                                        value="Ya"></td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="konfirmasi_lokasi_insisi"
                                                        value="Tidak"></td>
                                            </tr>
                                            <tr class="table-secondary fw-bold">
                                                <td colspan="3">3. Profilaksis antibiotik</td>
                                            </tr>
                                            <tr>
                                                <td class="ps-3">a. Sudahkah diberikan 30 menit sebelumnya?</td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="profilaksis_antibiotik_30_menit"
                                                        value="Ya"></td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="profilaksis_antibiotik_30_menit"
                                                        value="Tidak"></td>
                                            </tr>
                                            <tr>
                                                <td class="ps-3" colspan="3">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span>b. Diberikan oleh :</span>
                                                        <input type="text"
                                                            class="form-control form-control-sm w-50"
                                                            name="profilaksis_diberikan_oleh"
                                                            placeholder="Nama petugas / dokter...">
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr class="table-secondary fw-bold">
                                                <td colspan="3">4. Pencegahan Kejadian Tidak Diharapkan (KTD) —
                                                    Bidang Bedah</td>
                                            </tr>
                                            <tr>
                                                <td class="ps-3">a. Adakah kemungkinan timbul kesulitan dalam
                                                    operasi? Adakah tindakan untuk antisipasi</td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="bedah_kesulitan_antisipasi"
                                                        value="Ya"></td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="bedah_kesulitan_antisipasi"
                                                        value="Tidak"></td>
                                            </tr>
                                            <tr>
                                                <td class="ps-3" colspan="3">
                                                    <div class="row g-2">
                                                        <div class="col-md-6 d-flex align-items-center gap-2">
                                                            <span>b. Estimasi lama operasi =</span>
                                                            <input type="text"
                                                                class="form-control form-control-sm w-25"
                                                                name="bedah_estimasi_lama_jam" placeholder="... jam">
                                                            <span>jam</span>
                                                        </div>
                                                        <div class="col-md-6 d-flex align-items-center gap-2">
                                                            <span>c. Perkiraan kehilangan darah =</span>
                                                            <input type="text"
                                                                class="form-control form-control-sm w-25"
                                                                name="bedah_perkiraan_kehilangan_darah_cc"
                                                                placeholder="... cc">
                                                            <span>cc</span>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr class="table-secondary fw-bold">
                                                <td colspan="3">Bidang Anestesi</td>
                                            </tr>
                                            <tr>
                                                <td class="ps-3">Adakah masalah khusus pada pasien ini dan langkah
                                                    antisipasi?</td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="anestesi_masalah_khusus" value="Ya">
                                                </td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="anestesi_masalah_khusus" value="Tidak">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="ps-3">a. Sudahkah cek alat steril</td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="anestesi_cek_alat_steril"
                                                        value="Ya"></td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="anestesi_cek_alat_steril"
                                                        value="Tidak"></td>
                                            </tr>
                                            <tr>
                                                <td class="ps-3">b. Adakah alat khusus</td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="anestesi_alat_khusus" value="Ya">
                                                </td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="anestesi_alat_khusus" value="Tidak">
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold mb-1">Tanda Tangan / Perawat
                                            Sirkuler</label>
                                        <select class="form-select form-select-sm ssc-select2"
                                            name="nip_perawat_sirkuler" id="ssc_to_nip_sirkuler">
                                            <option value="">-- Pilih Perawat Sirkuler --</option>
                                            @foreach ($sscPetugasList as $ptg)
                                                <option value="{{ $ptg->nip }}">{{ $ptg->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-white py-2 px-3 d-flex justify-content-end">
                                <button type="button" class="btn btn-warning btn-sm px-3 fw-bold"
                                    id="btnSimpanSscTimeOut" onclick="simpanSscTimeOut()">
                                    <i class="bi bi-save2 me-1"></i>Simpan Time Out
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- BAGIAN 3: SIGN OUT -->
                    <div class="tab-pane fade" id="ssc-pane-signout" role="tabpanel">
                        <form id="formSscSignOut" class="card border-0 shadow-sm rounded-3 bg-white">
                            <div
                                class="card-header bg-light py-2 px-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div>
                                    <span class="fw-bold text-success">BAGIAN 3: SIGN OUT</span>
                                    <small class="d-block text-muted">Dilakukan sebelum pasien meninggalkan OK,
                                        dihadiri oleh perawat, ahli anestesi, operator</small>
                                </div>
                                <small class="text-muted" id="sscWaktuSignOut"></small>
                            </div>
                            <div class="card-body p-3">
                                <div class="table-responsive mb-3">
                                    <table class="table table-bordered table-sm align-middle mb-0"
                                        style="font-size: 12px;">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Indikator</th>
                                                <th class="text-center" style="width: 90px;">Ya</th>
                                                <th class="text-center" style="width: 90px;">Tidak</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <span class="fw-semibold d-block mb-1">1. Konfirmasi secara verbal
                                                        tentang nama prosedur/tindakan :</span>
                                                    <input type="text" class="form-control form-control-sm"
                                                        name="nama_prosedur_tindakan"
                                                        placeholder="Nama prosedur/tindakan...">
                                                </td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="konfirmasi_nama_prosedur"
                                                        value="Ya"></td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="konfirmasi_nama_prosedur"
                                                        value="Tidak"></td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">2. Jumlah instrumen, kassa, jarum sesuai?</td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="jumlah_instrumen_kassa_jarum_sesuai"
                                                        value="Ya"></td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="jumlah_instrumen_kassa_jarum_sesuai"
                                                        value="Tidak"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="p-2 bg-light">
                                                    <table
                                                        class="table table-bordered table-sm mb-0 bg-white text-center align-middle"
                                                        style="font-size: 11.5px;">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th class="text-start">Item</th>
                                                                <th style="width: 95px;">Pra</th>
                                                                <th style="width: 95px;">Intra</th>
                                                                <th style="width: 95px;">+</th>
                                                                <th style="width: 95px;">Pasca</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ([
        'instrumen' => 'Instrumen',
        'kassa_lipat' => 'Kassa lipat (kecil)',
        'kassa_usus' => 'Kassa usus (darm)',
        'jarum' => 'Jarum',
    ] as $prefix => $label)
                                                                <tr>
                                                                    <td class="text-start fw-semibold">
                                                                        {{ $label }}</td>
                                                                    <td><input type="text"
                                                                            class="form-control form-control-sm text-center"
                                                                            name="{{ $prefix }}_pra"></td>
                                                                    <td><input type="text"
                                                                            class="form-control form-control-sm text-center"
                                                                            name="{{ $prefix }}_intra"></td>
                                                                    <td><input type="text"
                                                                            class="form-control form-control-sm text-center"
                                                                            name="{{ $prefix }}_tambah"></td>
                                                                    <td><input type="text"
                                                                            class="form-control form-control-sm text-center"
                                                                            name="{{ $prefix }}_pasca"></td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">3. Spesimen telah diberi label (minimal nama,
                                                    alamat, No. RM dan asal jaringan spesimen)</td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="spesimen_diberi_label" value="Ya">
                                                </td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="spesimen_diberi_label" value="Tidak">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="fw-semibold">4. Adakah masalah dengan peralatan selama
                                                    operasi</td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="masalah_peralatan_operasi"
                                                        value="Ya"></td>
                                                <td class="text-center"><input class="form-check-input"
                                                        type="radio" name="masalah_peralatan_operasi"
                                                        value="Tidak"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="3">
                                                    <label class="form-label small fw-bold mb-1">
                                                        5. Oleh Ahli Bedah, Ahli Anestesi dan Perawat : Pesan khusus
                                                        dari dokter bedah, dokter anestesi dan perawatan untuk perawatan
                                                        di RR :
                                                    </label>
                                                    <textarea class="form-control form-control-sm" name="pesan_khusus_rr" rows="3"
                                                        placeholder="Tuliskan pesan khusus perawatan di Recovery Room (RR)..."></textarea>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold mb-1">Tanda Tangan / Anestesi</label>
                                        <select class="form-select form-select-sm ssc-select2" name="kd_anestesi"
                                            id="ssc_so_kd_anestesi">
                                            <option value="">-- Pilih Dokter Anestesi --</option>
                                            @foreach ($sscDokterAnestesiList as $dok)
                                                <option value="{{ $dok->kd_dokter }}">{{ $dok->nm_dokter }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold mb-1">Tanda Tangan / Operator</label>
                                        <select class="form-select form-select-sm ssc-select2" name="kd_operator"
                                            id="ssc_so_kd_operator">
                                            <option value="">-- Pilih Dokter Operator --</option>
                                            @foreach ($sscDokterList as $dok)
                                                <option value="{{ $dok->kd_dokter }}">{{ $dok->nm_dokter }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold mb-1">Tanda Tangan / Perawat
                                            Sirkuler</label>
                                        <select class="form-select form-select-sm ssc-select2"
                                            name="nip_perawat_sirkuler" id="ssc_so_nip_sirkuler">
                                            <option value="">-- Pilih Perawat Sirkuler --</option>
                                            @foreach ($sscPetugasList as $ptg)
                                                <option value="{{ $ptg->nip }}">{{ $ptg->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-white py-2 px-3 d-flex justify-content-end">
                                <button type="button" class="btn btn-success btn-sm px-3 fw-bold"
                                    id="btnSimpanSscSignOut" onclick="simpanSscSignOut()">
                                    <i class="bi bi-save2 me-1"></i>Simpan Sign Out
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>

            <div class="modal-footer py-2 px-3 bg-white d-flex justify-content-between">
                <small class="text-muted" style="font-size: 11px;">
                    <i class="bi bi-info-circle text-primary me-1"></i>Tiap bagian (Sign In, Time Out, Sign Out) dapat
                    disimpan secara mandiri.
                </small>
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('script')
    <script>
        (function(window, $) {
            'use strict';

            let currentSscNoRawat = '';
            let currentSscList = [];
            let defaultSscRuang = '';
            let defaultSscTanggal = "{{ date('Y-m-d') }}";
            const sscLoginNik = "{{ trim((string) (session()->get('pegawai')->nik ?? '')) }}";

            function initSscSelect2() {
                if (!$.fn.select2) return;
                $('#modalSurgicalSafetyChecklist .ssc-select2').each(function() {
                    const $el = $(this);
                    if ($el.hasClass('select2-hidden-accessible')) {
                        $el.select2('destroy');
                    }
                    $el.select2({
                        width: '100%',
                        dropdownParent: $('#modalSurgicalSafetyChecklist'),
                        allowClear: true,
                    });
                });
            }

            function setRadioVal($form, name, val) {
                $form.find(`input[type="radio"][name="${name}"]`).prop('checked', false);
                if (val) {
                    $form.find(`input[type="radio"][name="${name}"][value="${val}"]`).prop('checked', true);
                }
            }

            function updateSectionBadge($badge, $waktuEl, data) {
                if (data) {
                    $badge.removeClass('bg-secondary').addClass('bg-success').text('Tersimpan');
                    $waktuEl.text(data.waktu_simpan ? `Disimpan: ${data.waktu_simpan}` : '');
                } else {
                    $badge.removeClass('bg-success').addClass('bg-secondary').text('Belum');
                    $waktuEl.text('');
                }
            }

            function fillSignIn(si) {
                const $f = $('#formSscSignIn');
                $f[0].reset();
                if (si) {
                    [
                        'konfirmasi_identitas_gelang', 'konfirmasi_lokasi_operasi', 'konfirmasi_prosedur',
                        'konfirmasi_persetujuan_operasi', 'lokasi_operasi_diberi_tanda',
                        'lokasi_operasi_tidak_dapat_dilakukan',
                        'mesin_obat_anestesi_lengkap', 'pulse_oximeter_berfungsi', 'riwayat_alergi',
                        'kesulitan_bernapas_risiko_aspirasi', 'risiko_kehilangan_darah', 'dua_akses_intravena'
                    ].forEach(k => setRadioVal($f, k, si[k]));
                    $('#ssc_si_kd_anestesi').val(si.kd_anestesi || '').trigger('change');
                    $('#ssc_si_nip_sirkuler').val(si.nip_perawat_sirkuler || '').trigger('change');
                } else {
                    $('#ssc_si_kd_anestesi').val('').trigger('change');
                    $('#ssc_si_nip_sirkuler').val('').trigger('change');
                }
                updateSectionBadge($('#sscBadgeSignIn'), $('#sscWaktuSignIn'), si);
            }

            function fillTimeOut(to) {
                const $f = $('#formSscTimeOut');
                $f[0].reset();
                if (to) {
                    [
                        'menyebutkan_nama_peran_tim', 'konfirmasi_nama_pasien', 'konfirmasi_prosedur',
                        'konfirmasi_lokasi_insisi', 'profilaksis_antibiotik_30_menit', 'bedah_kesulitan_antisipasi',
                        'anestesi_masalah_khusus', 'anestesi_cek_alat_steril', 'anestesi_alat_khusus'
                    ].forEach(k => setRadioVal($f, k, to[k]));
                    $f.find('input[name="profilaksis_diberikan_oleh"]').val(to.profilaksis_diberikan_oleh || '');
                    $f.find('input[name="bedah_estimasi_lama_jam"]').val(to.bedah_estimasi_lama_jam || '');
                    $f.find('input[name="bedah_perkiraan_kehilangan_darah_cc"]').val(to
                        .bedah_perkiraan_kehilangan_darah_cc || '');
                    $('#ssc_to_nip_sirkuler').val(to.nip_perawat_sirkuler || '').trigger('change');
                } else {
                    $('#ssc_to_nip_sirkuler').val('').trigger('change');
                }
                updateSectionBadge($('#sscBadgeTimeOut'), $('#sscWaktuTimeOut'), to);
            }

            function fillSignOut(so) {
                const $f = $('#formSscSignOut');
                $f[0].reset();
                if (so) {
                    [
                        'konfirmasi_nama_prosedur', 'jumlah_instrumen_kassa_jarum_sesuai',
                        'spesimen_diberi_label', 'masalah_peralatan_operasi'
                    ].forEach(k => setRadioVal($f, k, so[k]));
                    $f.find('input[name="nama_prosedur_tindakan"]').val(so.nama_prosedur_tindakan || '');
                    $f.find('textarea[name="pesan_khusus_rr"]').val(so.pesan_khusus_rr || '');
                    ['instrumen', 'kassa_lipat', 'kassa_usus', 'jarum'].forEach(p => {
                        ['pra', 'intra', 'tambah', 'pasca'].forEach(s => {
                            $f.find(`input[name="${p}_${s}"]`).val(so[`${p}_${s}`] || '');
                        });
                    });
                    $('#ssc_so_kd_anestesi').val(so.kd_anestesi || '').trigger('change');
                    $('#ssc_so_kd_operator').val(so.kd_operator || '').trigger('change');
                    $('#ssc_so_nip_sirkuler').val(so.nip_perawat_sirkuler || '').trigger('change');
                } else {
                    $('#ssc_so_kd_anestesi').val('').trigger('change');
                    $('#ssc_so_kd_operator').val('').trigger('change');
                    $('#ssc_so_nip_sirkuler').val('').trigger('change');
                }
                updateSectionBadge($('#sscBadgeSignOut'), $('#sscWaktuSignOut'), so);
            }

            function collectFormPayload($form) {
                const data = {
                    _token: "{{ csrf_token() }}",
                    no_rawat: currentSscNoRawat,
                    checklist_id: $('#ssc_checklist_id').val() || '',
                    tanggal_operasi: $('#ssc_tanggal_operasi').val(),
                    ruang: $('#ssc_ruang').val(),
                    diagnosa: $('#ssc_diagnosa').val(),
                };
                $form.serializeArray().forEach(item => {
                    data[item.name] = item.value;
                });
                return data;
            }

            function renderChecklistSelector(selectedId = '') {
                const $sel = $('#ssc_checklist_selector');
                $sel.empty();
                $sel.append('<option value="">+ Buat Checklist Baru</option>');
                currentSscList.forEach(function(item, idx) {
                    const si = item.sign_in ? 'SI:✓' : 'SI:-';
                    const to = item.time_out ? 'TO:✓' : 'TO:-';
                    const so = item.sign_out ? 'SO:✓' : 'SO:-';
                    const label =
                        `#${idx + 1} | ${item.tanggal_operasi || '-'} | ${item.ruang || '-'} (${si} ${to} ${so})`;
                    $sel.append(`<option value="${item.id}">${label}</option>`);
                });
                $sel.val(selectedId ? String(selectedId) : '');
            }

            function loadChecklistIntoForm(chk) {
                $('#ssc_checklist_id').val(chk?.id || '');
                $('#ssc_tanggal_operasi').val(chk?.tanggal_operasi || defaultSscTanggal);
                $('#ssc_ruang').val(chk?.ruang || defaultSscRuang);
                $('#ssc_diagnosa').val(chk?.diagnosa || '');

                if (chk?.id && sscLoginNik && String(chk.created_by || '').trim() === sscLoginNik) {
                    $('#btnHapusSsc').removeClass('d-none');
                } else {
                    $('#btnHapusSsc').addClass('d-none');
                }

                fillSignIn(chk?.sign_in || null);
                fillTimeOut(chk?.time_out || null);
                fillSignOut(chk?.sign_out || null);
            }

            window.buatSscBaru = function() {
                $('#ssc_checklist_selector').val('');
                loadChecklistIntoForm(null);
            };

            $(document).on('change', '#ssc_checklist_selector', function() {
                const id = $(this).val();
                if (!id) {
                    loadChecklistIntoForm(null);
                    return;
                }
                const found = currentSscList.find(c => String(c.id) === String(id));
                loadChecklistIntoForm(found || null);
            });

            function refreshHostTablesSsc() {
                if (typeof window.loadDataJadwalOperasi === 'function') window.loadDataJadwalOperasi();
                if ($.fn.DataTable && $('#tb_ranap').length && $.fn.DataTable.isDataTable('#tb_ranap')) {
                    $('#tb_ranap').DataTable().ajax.reload(null, false);
                }
            }

            function fetchSscData(selectId = null) {
                return $.get("{{ route('operasi.ssc.detail') }}", {
                        no_rawat: currentSscNoRawat
                    })
                    .done(function(res) {
                        const reg = res?.reg_periksa || {};
                        const pasien = reg.pasien || {};
                        const booking = res?.booking || null;
                        currentSscList = Array.isArray(res?.checklists) ? res.checklists : (res?.checklist ? [res
                            .checklist
                        ] : []);
                        const kamarInap = Array.isArray(reg.kamar_inap) && reg.kamar_inap.length > 0 ? reg
                            .kamar_inap[0] : null;
                        defaultSscRuang = kamarInap ? (kamarInap.kamar?.bangsal?.nm_bangsal || kamarInap.kd_kamar ||
                            '') : (reg.poliklinik?.nm_poli || '');
                        defaultSscTanggal = booking?.tanggal || "{{ date('Y-m-d') }}";

                        $('#sscPasienNama').text(`${pasien.nm_pasien || '-'} (${pasien.jk || '-'})`);
                        $('#sscPasienNoRm').text(reg.no_rkm_medis || pasien.no_rkm_medis || '-');
                        $('#sscPasienNoRawat').text(reg.no_rawat || currentSscNoRawat);

                        let umurText = `${reg.umurdaftar || '-'} ${reg.sttsumur || ''}`.trim();
                        if (typeof hitungUmurDaftar === 'function' && pasien.tgl_lahir && reg.tgl_registrasi) {
                            const u = hitungUmurDaftar(pasien.tgl_lahir, reg.tgl_registrasi);
                            if (u && u.tahun !== undefined) {
                                umurText = `${u.tahun} Th ${u.bulan} Bln ${u.hari} Hr`;
                            }
                        }
                        const tglLahirFmt = typeof formatTanggal === 'function' && pasien.tgl_lahir ? formatTanggal(
                            pasien.tgl_lahir) : (pasien.tgl_lahir || '-');
                        $('#sscPasienTglLahir').text(`Tgl Lahir: ${tglLahirFmt} • Umur: ${umurText}`);
                        $('#sscPasienGolDarah').text(`Gol. Darah: ${pasien.gol_darah || '-'}`);

                        const target = selectId ?
                            currentSscList.find(c => String(c.id) === String(selectId)) :
                            (currentSscList[0] || null);
                        renderChecklistSelector(target?.id || '');
                        loadChecklistIntoForm(target);
                    })
                    .fail(function(xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal memuat Surgical Safety Checklist.',
                            'error');
                    });
            }

            window.showModalSurgicalSafetyChecklist = function(noRawat) {
                currentSscNoRawat = String(noRawat || '').trim();
                if (!currentSscNoRawat) return;

                $('#ssc_no_rawat').val(currentSscNoRawat);
                initSscSelect2();
                $('#modalSurgicalSafetyChecklist').modal('show');
                fetchSscData(null);
            };

            function submitSection(url, $form, $btn, onDone) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: collectFormPayload($form),
                    beforeSend: () => $btn.prop('disabled', true),
                    complete: () => $btn.prop('disabled', false),
                    success: function(resp) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Tersimpan',
                            text: resp.message,
                            timer: 1400,
                            showConfirmButton: false
                        });
                        if (typeof onDone === 'function') onDone(resp.data);
                        if (resp.checklist_id) {
                            fetchSscData(resp.checklist_id);
                        }
                        refreshHostTablesSsc();
                    },
                    error: function(xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menyimpan data.', 'error');
                    }
                });
            }

            window.simpanSscSignIn = function() {
                submitSection("{{ route('operasi.ssc.sign-in.simpan') }}", $('#formSscSignIn'), $(
                    '#btnSimpanSscSignIn'), function(data) {
                    updateSectionBadge($('#sscBadgeSignIn'), $('#sscWaktuSignIn'), data);
                });
            };

            window.simpanSscTimeOut = function() {
                submitSection("{{ route('operasi.ssc.time-out.simpan') }}", $('#formSscTimeOut'), $(
                    '#btnSimpanSscTimeOut'), function(data) {
                    updateSectionBadge($('#sscBadgeTimeOut'), $('#sscWaktuTimeOut'), data);
                });
            };

            window.simpanSscSignOut = function() {
                submitSection("{{ route('operasi.ssc.sign-out.simpan') }}", $('#formSscSignOut'), $(
                    '#btnSimpanSscSignOut'), function(data) {
                    updateSectionBadge($('#sscBadgeSignOut'), $('#sscWaktuSignOut'), data);
                });
            };

            window.cetakSurgicalSafetyChecklist = function() {
                if (!currentSscNoRawat) return;
                const clean = currentSscNoRawat.replace(/\//g, '-');
                const cid = $('#ssc_checklist_id').val();
                const qs = cid ? `?checklist_id=${encodeURIComponent(cid)}` : '';
                window.open("{{ url('/operasi/surgical-safety-checklist/cetak') }}/" + encodeURIComponent(clean) +
                    qs, '_blank');
            };

            window.hapusSscAktif = function() {
                const cid = $('#ssc_checklist_id').val();
                if (!cid) return;

                Swal.fire({
                    title: 'Hapus Surgical Safety Checklist?',
                    text: 'Data Sign In, Time Out, dan Sign Out pada checklist ini akan dihapus.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                }).then((result) => {
                    if (!result.isConfirmed) return;
                    $.ajax({
                        url: "{{ route('operasi.ssc.hapus') }}",
                        type: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}",
                            checklist_id: cid,
                        },
                        success: function(resp) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Terhapus',
                                text: resp.message,
                                timer: 1400,
                                showConfirmButton: false
                            });
                            fetchSscData(null);
                            refreshHostTablesSsc();
                        },
                        error: function(xhr) {
                            Swal.fire('Ditolak', xhr.responseJSON?.message ||
                                'Gagal menghapus checklist.', 'error');
                        }
                    });
                });
            };

            window.openSscAuditLog = function() {
                if (!currentSscNoRawat || typeof showAuditLog !== 'function') return;
                showAuditLog({
                    table: ['rsia_surgical_safety_checklists', 'rsia_ssc_sign_ins', 'rsia_ssc_time_outs',
                        'rsia_ssc_sign_outs'
                    ],
                    no_rawat: currentSscNoRawat,
                }, {
                    no_rawat: currentSscNoRawat,
                    title: 'Audit Log Surgical Safety Checklist',
                });
            };
        })(window, jQuery);
    </script>
@endpush
