<form action="" method="POST" id="formSoapPoli">
    {{-- Detail Identitas Pasien (Collapsible - semua input & ID asli tetap utuh di dalam #formSoapPoli) --}}
    <div class="collapse" id="collapseSoapIdentitas">
        <div class="erm-section-card bg-light-subtle">
            <div class="erm-section-title">
                <i class="bi bi-person-vcard"></i>
                <span>Detail Identitas &amp; Administrasi Pasien</span>
            </div>
            <div class="row g-2">
                <div class="col-6 col-md-4 col-xl-2">
                    <label for="nomor_rawat" class="form-label mb-1">No. Rawat</label>
                    <x-input id="nomor_rawat" name="no_rawat" readonly />
                </div>
                <div class="col-12 col-md-8 col-xl-4">
                    <label for="nama_pasien" class="form-label mb-1">Pasien (No. RM &amp; Nama)</label>
                    <x-input-group>
                        <x-input id="no_rm" name="no_rkm_medis" class="" readonly />
                        <x-input id="nama_pasien" name="nm_pasien" class="w-50" readonly />
                    </x-input-group>
                </div>
                <div class="col-12 col-md-6 col-xl-3">
                    <label for="tgl_lahir" class="form-label mb-1">Tgl. Lahir &amp; Umur</label>
                    <x-input-group>
                        <x-input id="tgl_lahir" name="tgl_lahir" class="" readonly />
                        <x-input id="umurdaftar" name="umurdaftar" class="w-25" readonly />
                    </x-input-group>
                </div>
                <div class="col-12 col-md-6 col-xl-3">
                    <label for="png_jawab" class="form-label mb-1">Pembiayaan</label>
                    <x-input-group>
                        <x-input id="png_jawab" name="png_jawab" readonly />
                        <x-input id="no_peserta" name="no_peserta" readonly />
                        <button type="button" class="btn btn-primary" id="btnInfoPeserta">
                            <i class="bi bi-eye"></i>
                        </button>
                    </x-input-group>
                </div>
                <div class="col-12 col-md-4 col-xl-3">
                    <label for="p_jawab" class="form-label mb-1">Keluarga / PJ</label>
                    <x-input id="p_jawab" name="p_jawab" readonly />
                </div>
                <div class="col-12 col-md-8 col-xl-5">
                    <label for="alamat" class="form-label mb-1">Alamat</label>
                    <x-input id="alamat" name="alamat" readonly />
                </div>
                <div class="col-6 col-md-6 col-xl-2 d-flex align-items-end">
                    <button type="button"
                        class="btn btn-sm btn-outline-primary fw-bold w-100 shadow-sm d-flex align-items-center justify-content-center"
                        id="btnToggleSideRiwayat" onclick="toggleSideRiwayatSoap()" style="height: 31px;"
                        title="Buka / Tutup Riwayat Kunjungan Pasien (Alt + R / F2)">
                        <i class="bi bi-clock-history me-1"></i>
                        <span>Riwayat Pasien</span>
                    </button>
                </div>
                <div class="col-6 col-md-6 col-xl-2 d-flex align-items-end">
                    <button type="button"
                        class="btn btn-sm btn-outline-success fw-bold w-100 shadow-sm d-flex align-items-center justify-content-center"
                        id="btnSatuSehatRme" onclick="openSatuSehatRme()"
                        style="height: 31px; border-color: #00877a; color: #007a6c;"
                        title="Akses Rekam Medis Nasional SATUSEHAT (SSRME)">
                        <i class="bi bi-shield-check me-1" style="color: #00877a;"></i>
                        <span>RME SATUSEHAT</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Baris PPA (Dokter, Perawat/Bidan & Keterangan Pasien) --}}
    <div class="erm-section-card">
        <div class="row g-2 align-items-end">
            <input type="hidden" id="jam_rawat" name="jam_rawat">
            <input type="hidden" id="tgl_perawatan" name="tgl_perawatan">
            <input type="hidden" id="_token" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" id="lingkar_perut" name="lingkar_perut" value="-">
            <input type="hidden" id="evaluasi" name="evaluasi" value="-">
            <input type="hidden" name="no_diagnosa" class="no_diagnosa" value="1">
            <x-input type="hidden" id="role" name="role" value="{{ session()->get('role') }}" />

            <div class="col-12 col-md-4">
                <label for="kd_dokter" class="form-label mb-1 fw-semibold"><i
                        class="bi bi-person-badge text-primary me-1"></i>Dokter (DPJP)</label>
                <div class="d-flex gap-2">
                    <select id="kd_dokter" name="kd_dokter" data-dropdown-parent="#formSoapPoli"
                        style="width: 100%"></select>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <label for="nip_pegawai" class="form-label mb-1 fw-semibold"><i
                        class="bi bi-person-check text-success me-1"></i>Perawat / Bidan</label>
                <div class="d-flex gap-2">
                    <select id="nip_pegawai" name="nip" data-dropdown-parent="#formSoapPoli" style="width: 100%"
                        class="selectNip"></select>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <label for="ket_pasien" class="form-label mb-1 fw-semibold"><i
                        class="bi bi-sticky text-warning me-1"></i>Keterangan Pasien</label>
                <x-input id="ket_pasien" name="ket_pasien" placeholder="Catatan penting pasien (opsional)..." />
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-xl-6">
            {{-- Card Anamnesis & Pemeriksaan (S & O) --}}
            <div class="erm-section-card">
                <div class="erm-section-title">
                    <i class="bi bi-journal-medical"></i>
                    <span>Subjek (S) &amp; Objek (O)</span>
                </div>
                <div class="row g-2">
                    <div class="col-12 soap-ta-wrap">
                        <div class="soap-ta-header">
                            <label for="subjek" class="form-label mb-0 fw-semibold">Subjek (Keluhan Utama)</label>
                            <button type="button" class="soap-ta-expand-btn"
                                onclick="toggleSoapTextareaExpand(this)" title="Perlebar / Kembalikan ukuran">
                                <i class="bi bi-arrows-angle-expand"></i>

                            </button>
                        </div>
                        <x-textarea name="keluhan" id="subjek" rows="3" onfocus="removeZero(this)"
                            onblur="cekKosong(this)" />
                    </div>
                    <div class="col-12 soap-ta-wrap">
                        <div class="soap-ta-header">
                            <label for="objek" class="form-label mb-0 fw-semibold">Objek (Pemeriksaan
                                Fisik)</label>
                            <button type="button" class="soap-ta-expand-btn"
                                onclick="toggleSoapTextareaExpand(this)" title="Perlebar / Kembalikan ukuran">
                                <i class="bi bi-arrows-angle-expand"></i>

                            </button>
                        </div>
                        <x-textarea name="pemeriksaan" id="objek" rows="3" onfocus="removeZero(this)"
                            onblur="cekKosong(this)" />
                    </div>
                </div>
            </div>

            {{-- Card Tanda-Tanda Vital (TTV) - Grid Responsif 2 / 3 / 4 / 6 Kolom --}}
            <div class="erm-section-card">
                <div class="erm-section-title">
                    <i class="bi bi-activity"></i>
                    <span>Tanda-Tanda Vital (TTV)</span>
                </div>
                <div class="row g-2">
                    <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                        <label for="suhu" class="form-label mb-1">Suhu (<sup>&deg;</sup>C)</label>
                        <x-input id="suhu" name="suhu_tubuh" />
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                        <label for="tensi" class="form-label mb-1">Tensi (mmHg)</label>
                        <x-input id="tensi" name="tensi" />
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                        <label for="nadi" class="form-label mb-1">Nadi (/mnt)</label>
                        <x-input id="nadi" name="nadi" />
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                        <label for="respirasi" class="form-label mb-1">Resp. (/mnt)</label>
                        <x-input id="respirasi" name="respirasi" />
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                        <label for="spo2" class="form-label mb-1">SpO<sub>2</sub> (%)</label>
                        <x-input id="spo2" name="spo2" />
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                        <label for="gcs" class="form-label mb-1">GCS (E,V,M)</label>
                        <x-input id="gcs" name="gcs" />
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                        <label for="tinggi" class="form-label mb-1">Tinggi (cm)</label>
                        <x-input id="tinggi" name="tinggi" />
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                        <label for="berat" class="form-label mb-1">Berat (Kg)</label>
                        <x-input id="berat" name="berat" />
                    </div>
                    <div class="col-12 col-sm-8 col-md-6 col-xl-4">
                        <label for="kesadaran" class="form-label mb-1">Kesadaran</label>
                        <select class="form-select" name="kesadaran" id="kesadaran">
                            <option value="Compos Mentis" selected>Compos Mentis</option>
                            <option value="Apatis">Apatis</option>
                            <option value="Somnolence">Somnolence</option>
                            <option value="Sopor">Sopor</option>
                            <option value="Coma">Coma</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Card Asesmen & Instruksi --}}
            <div class="erm-section-card">
                <div class="erm-section-title">
                    <i class="bi bi-clipboard2-check"></i>
                    <span>Asesmen (A) &amp; Instruksi</span>
                </div>
                <div class="row g-2">
                    <div class="col-12 soap-ta-wrap">
                        <div class="soap-ta-header">
                            <label for="asesmen" class="form-label mb-0 fw-semibold">Asesmen</label>
                            <button type="button" class="soap-ta-expand-btn"
                                onclick="toggleSoapTextareaExpand(this)" title="Perlebar / Kembalikan ukuran">
                                <i class="bi bi-arrows-angle-expand"></i>

                            </button>
                        </div>
                        <x-textarea name="penilaian" id="asesmen" rows="4" onfocus="removeZero(this)"
                            onblur="cekKosong(this)" />
                    </div>
                    <div class="col-12 soap-ta-wrap">
                        <div class="soap-ta-header">
                            <label for="instruksi" class="form-label mb-0 fw-semibold">Instruksi</label>
                            <button type="button" class="soap-ta-expand-btn"
                                onclick="toggleSoapTextareaExpand(this)" title="Perlebar / Kembalikan ukuran">
                                <i class="bi bi-arrows-angle-expand"></i>

                            </button>
                        </div>
                        <x-textarea name="instruksi" id="instruksi" rows="4" onfocus="removeZero(this)"
                            onblur="cekKosong(this)" />
                    </div>
                </div>
            </div>

            <!-- Rencana Tindak Lanjut / Disposisi Pasien (Kepatuhan SKU BPJS & EWS) -->
            <div class="col-12">
                <div class="card border border-primary-subtle shadow-xs rounded-3 overflow-hidden bg-white mb-2">
                    <div
                        class="card-header bg-primary bg-opacity-10 py-1.5 px-3 d-flex align-items-center justify-content-between border-bottom border-primary-subtle">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-signpost-split text-primary fs-6"></i>
                            <span class="fw-bold text-dark small" style="font-size: 12.5px;">Rencana Tindak Lanjut
                                &amp; Disposisi</span>
                        </div>
                        <span id="badge_status_disposisi"
                            class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle small fw-semibold"
                            style="font-size: 10px;">
                            <i class="bi bi-dash-circle me-1"></i>Belum Dipilih
                        </span>
                    </div>
                    <div class="card-body p-3">
                        <!-- Pilihan Radio Disposisi -->
                        <div class="d-flex flex-wrap align-items-center"
                            style="gap: 6px 8px; row-gap: 8px; column-gap: 6px; margin-bottom: 14px;">
                            <div class="m-0">
                                <input class="btn-check" type="radio" name="status_tindak_lanjut" id="tl_kontrol"
                                    value="KONTROL" onchange="onChangeStatusTindakLanjut('KONTROL')">
                                <label class="btn btn-sm btn-outline-primary rounded-pill px-2 py-1 text-nowrap"
                                    for="tl_kontrol" style="font-size: 11px;">
                                    <i class="bi bi-calendar-check me-1"></i>Kontrol Ulang
                                </label>
                            </div>
                            <div class="m-0">
                                <input class="btn-check" type="radio" name="status_tindak_lanjut" id="tl_sembuh"
                                    value="SEMBUH" onchange="onChangeStatusTindakLanjut('SEMBUH')">
                                <label class="btn btn-sm btn-outline-success rounded-pill px-2 py-1 text-nowrap"
                                    for="tl_sembuh" style="font-size: 11px;">
                                    <i class="bi bi-heart-pulse me-1"></i>Sembuh / Selesai
                                </label>
                            </div>
                            <div class="m-0">
                                <input class="btn-check" type="radio" name="status_tindak_lanjut" id="tl_fktp"
                                    value="RUJUK_BALIK" onchange="onChangeStatusTindakLanjut('RUJUK_BALIK')">
                                <label class="btn btn-sm btn-outline-info rounded-pill px-2 py-1 text-nowrap"
                                    for="tl_fktp" style="font-size: 11px;">
                                    <i class="bi bi-arrow-return-left me-1"></i>Kembali ke FKTP
                                </label>
                            </div>
                            <div class="m-0">
                                <input class="btn-check" type="radio" name="status_tindak_lanjut"
                                    id="tl_rujuk_lanjut" value="RUJUK_LANJUT"
                                    onchange="onChangeStatusTindakLanjut('RUJUK_LANJUT')">
                                <label class="btn btn-sm btn-outline-purple rounded-pill px-2 py-1 text-nowrap"
                                    for="tl_rujuk_lanjut" style="font-size: 11px;">
                                    <i class="bi bi-hospital me-1"></i>Rujuk RS Lain
                                </label>
                            </div>
                            <div class="m-0">
                                <input class="btn-check" type="radio" name="status_tindak_lanjut" id="tl_ranap"
                                    value="RAWAT_INAP" onchange="onChangeStatusTindakLanjut('RAWAT_INAP')">
                                <label class="btn btn-sm btn-outline-danger rounded-pill px-2 py-1 text-nowrap"
                                    for="tl_ranap" style="font-size: 11px;">
                                    <i class="bi bi-door-open me-1"></i>Rawat Inap
                                </label>
                            </div>
                        </div>

                        <!-- Panel Detail KONTROL -->
                        <div id="panel_tindak_lanjut_kontrol"
                            class="border rounded-3 p-3 bg-light-subtle mb-2.5 d-none"
                            style="background-color: #f8fafc; border-color: #e2e8f0 !important;">
                            <div class="row g-2 align-items-center">
                                <div class="col-sm-5 col-12">
                                    <label class="form-label mb-1 text-secondary small fw-semibold"
                                        style="font-size: 11px;">
                                        <i class="bi bi-calendar-event me-1 text-primary"></i>Tgl. Rencana Kontrol:
                                    </label>
                                    <input type="date" class="form-control form-control-sm bg-white"
                                        id="tgl_rencana_kontrol" name="tgl_rencana_kontrol">
                                </div>
                                <div class="col-sm-7 col-12">
                                    <label class="form-label mb-1 text-secondary small fw-semibold"
                                        style="font-size: 11px;">Shortcut Pilihan Hari:</label>
                                    <div class="d-flex flex-wrap gap-1">
                                        <button type="button"
                                            class="btn btn-xs btn-outline-primary rounded-pill px-2 py-0.5"
                                            onclick="setShortcutTglKontrol(3)" style="font-size: 10.5px;">+3
                                            Hari</button>
                                        <button type="button"
                                            class="btn btn-xs btn-outline-primary rounded-pill px-2 py-0.5"
                                            onclick="setShortcutTglKontrol(7)" style="font-size: 10.5px;">+1
                                            Mgg</button>
                                        <button type="button"
                                            class="btn btn-xs btn-outline-primary rounded-pill px-2 py-0.5"
                                            onclick="setShortcutTglKontrol(14)" style="font-size: 10.5px;">+2
                                            Mgg</button>
                                        <button type="button"
                                            class="btn btn-xs btn-outline-primary rounded-pill px-2 py-0.5"
                                            onclick="setShortcutTglKontrol(30)" style="font-size: 10.5px;">+1
                                            Bln</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Box Integrasi SKU BPJS (Hanya muncul untuk peserta BPJS) -->
                            <div id="box_sku_bpjs_info" class="border rounded-2 d-none"
                                style="margin-top: 12px; padding: 10px 14px;">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <div class="d-flex align-items-center gap-2" id="sku_status_content">
                                        <i class="bi bi-shield-exclamation text-warning fs-5"></i>
                                        <div>
                                            <div class="small fw-bold text-dark" style="font-size: 11.5px;"
                                                id="sku_status_title">Wajib Terbit Surat Kontrol (SKU) BPJS</div>
                                            <div class="text-muted" style="font-size: 10.5px;" id="sku_status_desc">
                                                Pasien berhak kontrol ulang dengan SKU BPJS resmi.</div>
                                        </div>
                                    </div>
                                    <div id="sku_action_buttons">
                                        <div class="d-flex align-items-center gap-1">
                                            <button type="button"
                                                class="btn btn-xs btn-warning rounded-pill px-3 py-1 fw-bold shadow-2xs d-inline-flex align-items-center gap-1"
                                                id="btn_buat_sku_quick" onclick="terbitkanSkrjFastTrack()"
                                                style="font-size: 11px;">
                                                <i class="bi bi-lightning-charge-fill"></i>
                                                <span>Buat SKRJ (Fast Track)</span>
                                            </button>
                                            <button type="button"
                                                class="btn btn-xs btn-outline-secondary rounded-pill px-2 py-1 shadow-2xs d-inline-flex align-items-center gap-1"
                                                onclick="bukaModalSkrjLengkap()" title="Buka Form Modal Lengkap"
                                                style="font-size: 11px;">
                                                <i class="bi bi-pencil-square"></i>
                                                <span>Form</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Panel Status Selesai / Sembuh / FKTP (PATUH EXCLUDED) -->
                        <div id="panel_tindak_lanjut_selesai"
                            class="alert alert-success py-2 px-3 mb-2 rounded-2 d-none" style="font-size: 11.5px;">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                <div>
                                    <span class="fw-bold">Pengobatan Selesai / Rujuk Balik:</span>
                                    <span>Pasien tidak memerlukan kontrol ulang. EWS Kepatuhan SKU: <strong
                                            class="badge bg-success">PATUH (TIDAK PERLU SKU)</strong>.</span>
                                </div>
                            </div>
                        </div>

                        <!-- Panel Status Rawat Inap / MRS -->
                        <div id="panel_tindak_lanjut_ranap" class="alert alert-danger py-2 px-3 mb-2 rounded-2 d-none"
                            style="font-size: 11.5px;">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-hospital-fill text-danger fs-5"></i>
                                <div>
                                    <span class="fw-bold">Dialihkan ke Rawat Inap (MRS):</span>
                                    <span>Pelayanan rawat jalan selesai, instruksi dan perawatan selanjutnya dilanjutkan
                                        di Rawat Inap.</span>
                                </div>
                            </div>
                        </div>

                        <!-- Panel Status Rujuk RS Lain -->
                        <div id="panel_tindak_lanjut_rujuk_lanjut"
                            class="alert alert-purple py-2 px-3 mb-2 rounded-2 d-none" style="font-size: 11.5px;">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-box-arrow-up-right text-purple fs-5"></i>
                                <div>
                                    <span class="fw-bold">Rujuk ke Faskes Lain:</span>
                                    <span>Pasien dirujuk ke Rumah Sakit / Faskes tingkat lanjutan.</span>
                                </div>
                            </div>
                        </div>

                        <!-- Input Catatan Ringkas Disposisi -->
                        <div class="mt-2.5" style="margin-top: 10px;">
                            <input type="text" class="form-control form-control-sm bg-white"
                                id="catatan_disposisi" name="catatan_disposisi"
                                placeholder="Catatan tindak lanjut / alasan klinis (opsional)..."
                                style="font-size: 11.5px;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info Masa Berlaku Rujukan FKTP BPJS -->
            <div class="col-12 mt-1">
                <span class="badge rounded-pill bg-light text-secondary border d-none px-3 py-1.5"
                    id="ermHdrRujukanBadge" role="button" onclick="loadErmRujukanBpjs(true)"
                    title="Masa berlaku rujukan FKTP BPJS (klik untuk refresh)"
                    style="font-size: 11px; cursor: pointer;"></span>
            </div>

        </div>

        <div class="col-12 col-xl-6">
            <div class="erm-section-card">
                <div class="erm-section-title justify-content-between">
                    <span><i class="bi bi-journal-check"></i> Plan (P) &amp; Diagnosa</span>
                    <button class="btn btn-warning btn-sm py-0 px-2" type="button" style="font-size: 11.5px"
                        onclick="catatanPasien()"><i class="bi bi-pen me-1"></i>Diagnosa &amp; Catatan</button>
                </div>
                <input type="hidden" id="alergi" name="alergi" value="-" />
                <div class="row g-2">
                    <div class="col-12 soap-ta-wrap">
                        <div class="soap-ta-header">
                            <label for="rtl" class="form-label mb-0 fw-semibold">Plan (Terapi / Rencana)</label>
                            <button type="button" class="soap-ta-expand-btn"
                                onclick="toggleSoapTextareaExpand(this)" title="Perlebar / Kembalikan ukuran">
                                <i class="bi bi-arrows-angle-expand"></i>

                            </button>
                        </div>
                        <x-textarea rows="6" name="rtl" id="rtl"></x-textarea>
                    </div>
                </div>
            </div>

            @include('content.poliklinik.modal.pemeriksaan.resepRalan')

        </div>
    </div>
</form>

<!-- Offcanvas Drawer Riwayat Kunjungan Pasien (SOAP) -->
<div id="soapTaExpandBackdrop" class="soap-ta-backdrop" onclick="closeSoapTextareaExpand()"></div>
<style>
    /* Resizable & Expandable Textarea di Form SOAP Poliklinik */
    #formSoapPoli .soap-ta-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 4px;
    }

    #formSoapPoli .soap-ta-expand-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 1px 7px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #f8fafc;
        color: #475569;
        font-size: 10.5px;
        font-weight: 600;
        line-height: 1.4;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    #formSoapPoli .soap-ta-expand-btn:hover {
        background: #eff6ff;
        border-color: #93c5fd;
        color: #1d4ed8;
    }

    #formSoapPoli textarea.form-control {
        resize: vertical !important;
        width: 100%;
        max-width: 100%;
        min-height: 76px;
        overflow: auto;
        line-height: 1.45;
    }

    .soap-ta-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        z-index: 1075;
    }

    .soap-ta-backdrop.show {
        display: block;
    }

    #formSoapPoli .soap-ta-wrap.is-expanded {
        position: fixed !important;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: min(920px, 94vw) !important;
        max-width: 94vw !important;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 14px 16px 16px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.32);
        z-index: 1080 !important;
    }

    #formSoapPoli .soap-ta-wrap.is-expanded .soap-ta-header {
        margin-bottom: 10px;
        padding-bottom: 8px;
        border-bottom: 1px dashed #e2e8f0;
    }

    #formSoapPoli .soap-ta-wrap.is-expanded .soap-ta-header label {
        font-size: 13.5px !important;
        color: #0f172a;
    }

    #formSoapPoli .soap-ta-wrap.is-expanded .soap-ta-expand-btn {
        background: #1d4ed8;
        border-color: #1d4ed8;
        color: #ffffff;
        padding: 3px 10px;
        font-size: 11.5px;
    }

    #formSoapPoli .soap-ta-wrap.is-expanded textarea.form-control {
        width: 100% !important;
        min-height: 55vh !important;
        max-height: 75vh;
        max-width: 100% !important;
        font-size: 13px !important;
        resize: vertical !important;
    }

    .btn-outline-purple {
        color: #6f42c1 !important;
        border-color: #6f42c1 !important;
    }

    .btn-outline-purple:hover,
    .btn-check:checked+.btn-outline-purple,
    .btn-check:active+.btn-outline-purple {
        color: #ffffff !important;
        background-color: #6f42c1 !important;
        border-color: #6f42c1 !important;
    }

    .bg-purple {
        background-color: #6f42c1 !important;
        color: #ffffff !important;
    }

    .alert-purple {
        background-color: #f3e8ff !important;
        border-color: #d8b4fe !important;
        color: #581c87 !important;
    }

    .text-purple {
        color: #6f42c1 !important;
    }

    #offcanvasRiwayatSoap,
    #offcanvasRiwayatSoap * {
        font-family: "Noto Sans", serif;
    }

    #offcanvasRiwayatSoap,
    #offcanvasRiwayatSoap .card-body,
    #offcanvasRiwayatSoap .soap-ov-text,
    #offcanvasRiwayatSoap .soap-ov-list {
        font-size: var(--form-font-size, 11.5px) !important;
        line-height: 1.4 !important;
        color: var(--form-text, #1e293b);
    }

    #offcanvasRiwayatSoap .soap-ov-label,
    #offcanvasRiwayatSoap .soap-ov-badge,
    #offcanvasRiwayatSoap .soap-ov-btn {
        font-size: var(--form-font-size-sm, 10.5px) !important;
        line-height: 1.35 !important;
    }

    #offcanvasRiwayatSoap .offcanvas-title {
        font-size: var(--form-font-size, 11.5px) !important;
        font-weight: 700;
    }

    #offcanvasRiwayatSoap,
    #offcanvasRiwayatSoap *,
    #offcanvasRiwayatSoap .badge,
    #offcanvasRiwayatSoap .card,
    #offcanvasRiwayatSoap .card-body,
    #offcanvasRiwayatSoap .card-header,
    #offcanvasRiwayatSoap div,
    #offcanvasRiwayatSoap span,
    #offcanvasRiwayatSoap p,
    #offcanvasRiwayatSoap li,
    #offcanvasRiwayatSoap strong,
    #offcanvasRiwayatSoap h6 {
        -webkit-user-select: text !important;
        -moz-user-select: text !important;
        -ms-user-select: text !important;
        user-select: text !important;
    }

    #offcanvasRiwayatSoap .btn,
    #offcanvasRiwayatSoap .btn-close {
        -webkit-user-select: none !important;
        -moz-user-select: none !important;
        -ms-user-select: none !important;
        user-select: none !important;
    }
</style>
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRiwayatSoap" data-bs-scroll="true"
    data-bs-backdrop="false" data-bs-keyboard="false"
    style="width: min(500px, 95vw); z-index: 1065; box-shadow: -6px 0 20px rgba(0,0,0,0.18); border-left: 2px solid #0d6efd; user-select: text !important; -webkit-user-select: text !important;">
    <div class="offcanvas-header bg-primary text-white py-2 px-3 align-items-center">
        <h6 class="offcanvas-title fw-bold mb-0 text-white" id="offcanvasRiwayatSoapLabel">
            <i class="bi bi-clock-history me-1"></i> Riwayat Kunjungan Pasien
        </h6>
        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="offcanvas"
            aria-label="Close" onclick="closeSideRiwayatSoap()"></button>
    </div>
    <div class="offcanvas-body p-2 bg-light" id="bodyOffcanvasRiwayatSoap"
        style="overflow-y: auto; user-select: text !important; -webkit-user-select: text !important;">
        <div class="text-center py-5" id="loadingRiwayatSoap">
            <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
            <div class="small text-muted mt-2">Memuat riwayat kunjungan...</div>
        </div>
        <div id="contentRiwayatSoap" class="d-none"
            style="user-select: text !important; -webkit-user-select: text !important;"></div>
    </div>
</div>

@push('script')
    <script>
        const modalSoapRalan = $('#modalSoapRalan');
        const formSoapPoli = $('#formSoapPoli');
        const _soapPoliIsDokterLogin =
            {{ !empty(session()->get('pegawai')->dokter) || session()->get('role') === 'dokter' ? 'true' : 'false' }};
        const _soapPoliKdDokterLogin = @json(session()->get('pegawai')->dokter->kd_dokter ?? (session()->get('pegawai')->nik ?? ''));

        $(document).on('mousedown selectstart pointerdown', '#offcanvasRiwayatSoap', function(e) {
            e.stopPropagation();
        });

        function closeSoapTextareaExpand() {
            const $expanded = $('#formSoapPoli .soap-ta-wrap.is-expanded');
            if (!$expanded.length) return;
            $expanded.removeClass('is-expanded');
            $expanded.find('.soap-ta-expand-btn').html(
                '<i class="bi bi-arrows-angle-expand"></i>'
            );
            $('#soapTaExpandBackdrop').removeClass('show');
        }

        function toggleSoapTextareaExpand(btn) {
            const $wrap = $(btn).closest('.soap-ta-wrap');
            if (!$wrap.length) return;
            const willExpand = !$wrap.hasClass('is-expanded');
            closeSoapTextareaExpand();
            if (willExpand) {
                $wrap.addClass('is-expanded');
                $(btn).html('<i class="bi bi-arrows-angle-contract"></i><span>Perkecil (Esc)</span>');
                $('#soapTaExpandBackdrop').addClass('show');
                const $ta = $wrap.find('textarea').first();
                if ($ta.length) {
                    $ta.trigger('focus');
                }
            }
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && $('#formSoapPoli .soap-ta-wrap.is-expanded').length) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                closeSoapTextareaExpand();
            }
        }, true);

        function resetScrollModalSoapRalan() {
            const targets = [
                '#modalSoapRalan',
                '#modalSoapRalan .modal-body',
                '#modalSoapRalan #tabContentPemeriksaan',
                '#modalSoapRalan #tabContentPemeriksaan .tab-pane',
                '#modalSoapRalan #tab-soap-rajal',
                '#bodyOffcanvasRiwayatSoap',
            ];
            targets.forEach((sel) => {
                $(sel).each(function() {
                    this.scrollTop = 0;
                });
            });
        }

        modalSoapRalan.on('show.bs.modal', function() {
            resetScrollModalSoapRalan();
        });

        modalSoapRalan.on('shown.bs.modal', function() {
            resetScrollModalSoapRalan();
            requestAnimationFrame(resetScrollModalSoapRalan);
        });

        modalSoapRalan.on('hidden.bs.modal', function() {
            closeSoapTextareaExpand();
            if (typeof closeSideRiwayatSoap === 'function') {
                closeSideRiwayatSoap();
            }
            formSoapPoli.find('textarea.form-control').css({
                width: '',
                height: ''
            });
            resetScrollModalSoapRalan();
        });

        $(document).on('shown.bs.tab', '#tab-soap-rajal button[data-bs-toggle="tab"]', function() {
            $('#modalSoapRalan #tabContentPemeriksaan, #modalSoapRalan .modal-body').each(function() {
                this.scrollTop = 0;
            });
        });


        function showSoapRalan(no_rawat) {
            formSoapPoli.find('input[name="no_rawat"]').val(no_rawat);
            const formInfoPasienResep = $('#formInfoPasienResep')

            const nip = formSoapPoli.find('select[name="nip"]')

            console.log('BIP ===', nip);



            btnTambahObatUmum.removeClass('d-none');

            modalSoapRalan.modal('show');
            $('button[data-bs-target="#tab-soap-pane"]').tab('show');
            if (typeof updateActionButtons === 'function') {
                updateActionButtons('.btn-soap');
            } else {
                $('.btnAction').addClass('d-none');
                $('.btn-soap').removeClass('d-none');
            }

            getRegPeriksa(no_rawat).done((response) => {
                // Swal.fire({
                //     icon: 'question',
                //     title: 'Lihat Icare ?',
                //     text: 'Tampilkan riwayat perawatan dengan ICARE',
                //     showCancelButton: true,
                //     confirmButtonColor: '#3085d6',
                //     cancelButtonColor: '#d33',
                //     confirmButtonText: 'Ya',
                //     cancelButtonText: 'Tidak'
                // }).then((result) => {
                //     if (result.isConfirmed) {
                //         riwayatIcare(response.pasien.no_peserta, response.dokter.mapping_dokter.kd_dokter_bpjs)
                //     }
                // })
                // riwayatIcare(response.pasien.no_peserta, response.dokter.mapping_dokter.kd_dokter_bpjs)
                setRiwayatPemeriksaan(response.no_rkm_medis)
                $('#btnInfoPeserta').attr('onclick', `getPesertaDetail('${response.pasien.no_peserta}')`)

                if (response.pasien.ket_pasien) {
                    formSoapPoli.find('input[name=ket_pasien]').val(response.pasien.ket_pasien.keterangan)
                }
                const dokter = new Option(response.dokter.nm_dokter, response.kd_dokter, true, true)
                formSoapPoli.find('select[name=kd_dokter]').append(dokter).trigger('change').prop('disabled', true)
                const pegawai = new Option("{{ session()->get('pegawai')->nama }}",
                    "{{ session()->get('pegawai')->nik }}", true, true)
                formSoapPoli.find('select[name=nip]').append(pegawai).trigger('change')

                formSoapPoli.find('input[name=no_rkm_medis]').val(response.no_rkm_medis)
                formSoapPoli.find('input[name=no_peserta]').val(response.pasien.no_peserta)
                formSoapPoli.find('input[name=nm_pasien]').val(
                    `${response.pasien.nm_pasien} (${response.pasien.jk})`)
                formSoapPoli.find('input[name=tgl_lahir]').val(`${formatTanggal(response.pasien.tgl_lahir)}`)
                const objUmur = hitungUmurDaftar(response.pasien.tgl_lahir, response.tgl_registrasi)
                const umurdaftar = `${objUmur.tahun} Th ${objUmur.bulan} Bln ${objUmur.hari} Hr`

                formSoapPoli.find('input[name=umurdaftar]').val(`${umurdaftar}`)
                formSoapPoli.find('input[name=alamat]').val(response.pasien.alamat)
                formSoapPoli.find('input[name=png_jawab]').val(`${response.penjab.png_jawab}`)
                formSoapPoli.find('input[name=p_jawab]').val(`${response.p_jawab} (${response.hubunganpj})`)



                formInfoPasienResep.find('input[name=no_rawat]').val(no_rawat);
                formInfoPasienResep.find('input[name=no_rkm_medis]').val(response.no_rkm_medis);
                formInfoPasienResep.find('input[name=kd_dokter]').val(response.kd_dokter);
                formInfoPasienResep.find('input[name=status_lanjut]').val(response.status_lanjut?.toLowerCase());
                formInfoPasienResep.find('input[name=kelasHarga]').val('ralan');
                const depoPoli = response.status_lanjut?.toLowerCase() === 'ranap' ? 'RM' : 'RM7';
                if (typeof setDepoResep === 'function') {
                    setDepoResep(depoPoli, 0);
                } else {
                    formInfoPasienResep.find('input[name=kd_bangsal]').val(depoPoli);
                    formInfoPasienResep.find('input[name=cari_kandungan]').val('0');
                    $('.namaDepoText').text(depoPoli === 'RM' ? 'Apotek Ranap' : 'Apotek Rajal');
                }

                riwayatResep(response.no_rkm_medis)

                if (response.penjab?.png_jawab?.includes('BPJS')) {
                    formSoapPoli.find('input[name=no_peserta]').removeClass('text-bg-danger').addClass(
                        'text-bg-success')
                    formSoapPoli.find('input[name=png_jawab]').removeClass('text-bg-danger').addClass(
                        'text-bg-success')
                    $('#btnInfoPeserta').removeClass('btn-danger').addClass('btn-success')
                } else {
                    formSoapPoli.find('input[name=no_peserta]').addClass('text-bg-danger').removeClass(
                        'text-bg-success')
                    formSoapPoli.find('input[name=png_jawab]').addClass('text-bg-danger').removeClass(
                        'text-bg-success')
                    $('#btnInfoPeserta').addClass('btn-danger').removeClass('btn-success')
                }

                formSoapPoli.find('input[name=role]').val("{{ session()->get('role') }}")
                formSoapPoli.find('[name=nip]').attr('disabled', false)

                // set identitas asmed rajal anak
                formAsmedAnak.find('input[name=no_rawat]').val(no_rawat);
                formAsmedAnak.find('input[name=pasien]').val(
                    `${response.no_rkm_medis} - ${response.pasien.nm_pasien}`);
                formAsmedAnak.find('input[name=tgl_lahir]').val(
                    `${formatTanggal(response.pasien.tgl_lahir)} / ${response.umurdaftar} ${response.sttsumur}`);
                formAsmedAnak.find('input[name=kd_dokter]').val(`${response.kd_dokter}`);
                formAsmedAnak.find('input[name=kd_dokter]').val(`${response.kd_dokter}`);
                formAsmedAnak.find('input[name=nm_dokter]').val(`${response.dokter.nm_dokter}`);

                //set identitas asmed ranap rajal anak
                formAsmedRanapAnak.find('input[name=no_rawat]').val(no_rawat);
                formAsmedRanapAnak.find('input[name=pasien]').val(
                    `${response.no_rkm_medis} - ${response.pasien.nm_pasien}`);
                formAsmedRanapAnak.find('input[name=tgl_lahir]').val(
                    `${formatTanggal(response.pasien.tgl_lahir)} / ${response.umurdaftar} ${response.sttsumur}`);
                formAsmedRanapAnak.find('input[name=kd_dokter]').val(`${response.kd_dokter}`);
                formAsmedRanapAnak.find('input[name=kd_dokter]').val(`${response.kd_dokter}`);
                formAsmedRanapAnak.find('input[name=nm_dokter]').val(`${response.dokter.nm_dokter}`);

                // set identitas asmed rajal kandungan
                formAsmedRajalKandungan.find('input[name=no_rawat]').val(no_rawat);
                formAsmedRajalKandungan.find('input[name=pasien]').val(
                    `${response.no_rkm_medis} - ${response.pasien.nm_pasien}`);
                formAsmedRajalKandungan.find('input[name=tgl_lahir]').val(
                    `${formatTanggal(response.pasien.tgl_lahir)} / ${response.umurdaftar} ${response.sttsumur}`);
                formAsmedRajalKandungan.find('input[name=kd_dokter]').val(`${response.kd_dokter}`);
                formAsmedRajalKandungan.find('input[name=kd_dokter]').val(`${response.kd_dokter}`);
                formAsmedRajalKandungan.find('input[name=nm_dokter]').val(`${response.dokter.nm_dokter}`);
                //    set identitas asmed ranap kandungan
                formAsmedRanapKandungan.find('input[name=no_rawat]').val(no_rawat);
                formAsmedRanapKandungan.find('input[name=pasien]').val(
                    `${response.no_rkm_medis} - ${response.pasien.nm_pasien}`);
                formAsmedRanapKandungan.find('input[name=tgl_lahir]').val(
                    `${formatTanggal(response.pasien.tgl_lahir)} / ${response.umurdaftar} ${response.sttsumur}`);
                formAsmedRanapKandungan.find('input[name=kd_dokter]').val(`${response.kd_dokter}`);
                formAsmedRanapKandungan.find('input[name=kd_dokter]').val(`${response.kd_dokter}`);
                formAsmedRanapKandungan.find('input[name=nm_dokter]').val(`${response.dokter.nm_dokter}`);


                setPemeriksaanPoli(no_rawat, response.kd_poli)
                getResepObat(no_rawat)
                setTabMenuAsesmen(no_rawat, response.dokter.kd_sps);
                setRencanaKontrolRalan(response);
                if (typeof syncModalSoapHeader === 'function') {
                    syncModalSoapHeader(response);
                }

                // Auto-panggil pasien saat buka SOAP jika user login cocok dengan dokter poliklinik pasien
                // DAN perawat sudah mengisi SOAP awal (pemeriksaan_ralan sudah ada),
                // serta sinkronkan status tombol PANGGIL (RE-CALL), SELESAI (aktif), dan BATAL (aktif)
                const urutSoap = typeof textRawat === 'function' ? textRawat(no_rawat) : '';
                const kdDokterPasien = String(response.kd_dokter || '').trim();
                const sttsPasien = String(response.stts || '').trim();
                const hasSoapAwal = Array.isArray(response.pemeriksaan_ralan) && response.pemeriksaan_ralan.length >
                    0;
                const isDokterPoliCocok = _soapPoliIsDokterLogin &&
                    _soapPoliKdDokterLogin &&
                    kdDokterPasien &&
                    (String(_soapPoliKdDokterLogin).trim() === kdDokterPasien);

                if (sttsPasien === 'Berkas Diterima' || sttsPasien === 'Periksa') {
                    if (typeof applyButtonStateTerpanggil === 'function' && urutSoap) {
                        applyButtonStateTerpanggil(urutSoap);
                    }
                } else if (isDokterPoliCocok && sttsPasien === 'Belum' && hasSoapAwal && typeof panggil ===
                    'function' && urutSoap) {
                    panggil(urutSoap, no_rawat, {
                        fromAutoSoap: true
                    });
                }

                $('button[data-bs-target="#tab-soap-pane"]').tab('show')

            })


        }

        function setTabMenuAsesmen(no_rawat, kd_sps) {
            if (kd_sps == 'S0003') {
                $('#li-asmed-ana').css('display', 'inline');
                $('#li-asmed-ranap-ana').css('display', 'inline');
                $('#li-data-anak').css('display', 'inline');
                $('#li-asmed-obg').css('display', 'none');
                $('#li-asmed-ranap-obg').css('display', 'none');
                $('#li-data-obg').css('display', 'none');
                $('.btn-asmed-ranap').attr('onclick', 'simpanAsmedRanapAnak()')
                $('.btn-asmed').attr('onclick', 'simpanAsmedRajalAnak()')
                form = '.form-asmed-anak';
                setAsmedAnak(no_rawat);
                setAsmedRanapAnak(no_rawat)

            } else if (kd_sps == 'S0001') {
                $('#li-asmed-ana').css('display', 'none');
                $('#li-asmed-ranap-ana').css('display', 'none');
                $('#li-data-anak').css('display', 'none');
                $('#li-asmed-obg').css('display', 'inline');
                $('#li-asmed-ranap-obg').css('display', 'inline');
                $('#li-data-obg').css('display', 'inline');
                $('.btn-asmed-ranap').attr('onclick', 'simpanAsmedRanapKandungan()')
                $('.btn-asmed').attr('onclick', 'simpanAsmedRajalKandungan()')
                form = '.form-asmed-kandungan';

                setAsmedRajalKandungan(no_rawat);
                setAsmedRanapKandungan(no_rawat)
            } else {
                $('#li-asmed-ana').css('display', 'none');
                $('#li-asmed-ranap-ana').css('display', 'none');
                $('#li-data-anak').css('display', 'none');
                $('#li-asmed-obg').css('display', 'none');
                $('#li-asmed-ranap-obg').css('display', 'none');
                $('#li-data-obg').css('display', 'none');
            }
        }

        let currentRegPeriksaSoap = null;

        function setRencanaKontrolRalan(response) {
            currentRegPeriksaSoap = response;
            if (!response) {
                resetRencanaKontrolRalan();
                return;
            }

            const disposisi = response.rencana_kontrol_ralan || response.rencanaKontrolRalan;
            const sep = response.sep;
            const suratKontrol = sep?.surat_kontrol || sep?.suratKontrol;

            // Pastikan nilai value radio button selalu terstandarisasi sesuai enum
            $('#tl_kontrol').val('KONTROL');
            $('#tl_sembuh').val('SEMBUH');
            $('#tl_fktp').val('RUJUK_BALIK');
            $('#tl_rujuk_lanjut').val('RUJUK_LANJUT');
            $('#tl_ranap').val('RAWAT_INAP');

            if (disposisi && disposisi.status_tindak_lanjut && disposisi.status_tindak_lanjut !== '') {
                const status = disposisi.status_tindak_lanjut;
                $(`input[name="status_tindak_lanjut"][value="${status}"]`).prop('checked', true);
                $('#tgl_rencana_kontrol').val(disposisi.tgl_rencana_kontrol || '');
                const cat = (disposisi.catatan && disposisi.catatan !== '-') ? disposisi.catatan : '';
                $('#catatan_disposisi').val(cat);
                onChangeStatusTindakLanjut(status, false);
            } else {
                if (suratKontrol && suratKontrol.tgl_rencana) {
                    $('input[name="status_tindak_lanjut"][value="KONTROL"]').prop('checked', true);
                    $('#tgl_rencana_kontrol').val(suratKontrol.tgl_rencana);
                    $('#catatan_disposisi').val('');
                    onChangeStatusTindakLanjut('KONTROL', false);
                } else {
                    $('input[name="status_tindak_lanjut"]').prop('checked', false);
                    $('#tgl_rencana_kontrol').val('');
                    $('#catatan_disposisi').val('');
                    onChangeStatusTindakLanjut('', false);
                }
            }

            updateSkuBpjsInfo(response);
        }

        function updateSkuBpjsInfo(response) {
            const isBpjs = (response?.penjab && response?.penjab?.png_jawab && response.penjab.png_jawab.includes(
                'BPJS')) || response?.kd_pj === 'BPJ';
            const sep = response?.sep;
            const suratKontrol = sep?.surat_kontrol || sep?.suratKontrol;

            if (!isBpjs) {
                $('#box_sku_bpjs_info').addClass('d-none');
                return;
            }

            $('#box_sku_bpjs_info').removeClass('d-none');
            if (suratKontrol && suratKontrol.no_surat) {
                $('#box_sku_bpjs_info').removeClass('bg-warning-subtle border-warning-subtle').addClass(
                    'bg-success-subtle border-success-subtle');
                $('#sku_status_content').html(`
                    <i class="bi bi-patch-check-fill text-success fs-5"></i>
                    <div>
                        <div class="small fw-bold text-success" style="font-size: 11.5px;">Surat Kontrol (SKU) BPJS Terbit</div>
                        <div class="text-muted" style="font-size: 10.5px;">
                            No. SKU: <strong class="text-dark font-monospace">${suratKontrol.no_surat}</strong> | Rencana: <strong class="text-dark">${suratKontrol.tgl_rencana || '-'}</strong>
                        </div>
                    </div>
                `);
                $('#sku_action_buttons').html(`
                    <div class="d-flex align-items-center gap-1">
                        <a href="{{ url('/') }}/rencanaKontrol/print/${suratKontrol.no_surat}" target="_blank" class="btn btn-xs btn-success rounded-pill px-2.5 py-1 fw-bold shadow-2xs d-inline-flex align-items-center gap-1 text-white text-decoration-none" style="font-size: 11px;">
                            <i class="bi bi-printer"></i>
                            <span>Cetak SKU</span>
                        </a>
                        <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2 py-1 shadow-2xs d-inline-flex align-items-center gap-1" onclick="bukaModalSkrjLengkap()" title="Buka Detail Modal Form" style="font-size: 11px;">
                            <i class="bi bi-eye"></i>
                            <span>Detail</span>
                        </button>
                    </div>
                `);
            } else {
                $('#box_sku_bpjs_info').removeClass('bg-success-subtle border-success-subtle').addClass(
                    'bg-warning-subtle border-warning-subtle');
                $('#sku_status_content').html(`
                    <i class="bi bi-shield-exclamation text-warning fs-5"></i>
                    <div>
                        <div class="small fw-bold text-dark" style="font-size: 11.5px;">Wajib Terbit Surat Kontrol (SKU) BPJS</div>
                        <div class="text-muted" style="font-size: 10.5px;">Pasien Kontrol Ulang wajib dibuatkan SKU BPJS resmi sebelum pulang.</div>
                    </div>
                `);
                $('#sku_action_buttons').html(`
                    <div class="d-flex align-items-center gap-1">
                        <button type="button" class="btn btn-xs btn-warning rounded-pill px-3 py-1 fw-bold shadow-2xs d-inline-flex align-items-center gap-1" id="btn_buat_sku_quick" onclick="terbitkanSkrjFastTrack()" style="font-size: 11px;">
                            <i class="bi bi-lightning-charge-fill"></i>
                            <span>Buat SKRJ (Fast Track)</span>
                        </button>
                        <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2 py-1 shadow-2xs d-inline-flex align-items-center gap-1" onclick="bukaModalSkrjLengkap()" title="Buka Form Modal Lengkap" style="font-size: 11px;">
                            <i class="bi bi-pencil-square"></i>
                            <span>Form</span>
                        </button>
                    </div>
                `);
            }
        }

        let lastSelectedStatusTindakLanjut = null;

        function onChangeStatusTindakLanjut(status, autoFillDate = true) {
            const badge = $('#badge_status_disposisi');
            const panelKontrol = $('#panel_tindak_lanjut_kontrol');
            const panelSelesai = $('#panel_tindak_lanjut_selesai');
            const panelRanap = $('#panel_tindak_lanjut_ranap');
            const panelRujukLanjut = $('#panel_tindak_lanjut_rujuk_lanjut');

            panelKontrol.addClass('d-none');
            panelSelesai.addClass('d-none');
            panelRanap.addClass('d-none');
            panelRujukLanjut.addClass('d-none');

            badge.removeClass(
                'bg-primary bg-success bg-info bg-warning bg-danger bg-secondary bg-secondary-subtle bg-purple text-dark text-white text-secondary border border-secondary-subtle'
            );

            lastSelectedStatusTindakLanjut = status || null;

            if (!status) {
                $('input[name="status_tindak_lanjut"]').prop('checked', false);
                badge.addClass('bg-secondary-subtle text-secondary border border-secondary-subtle').html(
                    '<i class="bi bi-dash-circle me-1"></i>Belum Dipilih');
                return;
            }

            $('input[name="status_tindak_lanjut"]').each(function() {
                if ($(this).val() === status) {
                    $(this).prop('checked', true);
                } else {
                    $(this).prop('checked', false);
                }
            });

            switch (status) {
                case 'KONTROL':
                    badge.addClass('bg-primary text-white').html('<i class="bi bi-calendar-check me-1"></i>Kontrol Ulang');
                    panelKontrol.removeClass('d-none');
                    if (autoFillDate && !$('#tgl_rencana_kontrol').val()) {
                        setShortcutTglKontrol(7);
                    }
                    break;

                case 'SEMBUH':
                case 'KONSUL_SELESAI':
                    badge.addClass('bg-success text-white').html('<i class="bi bi-heart-pulse me-1"></i>Sembuh / Selesai');
                    panelSelesai.removeClass('d-none');
                    $('#panel_tindak_lanjut_selesai strong.badge').text('PATUH (TIDAK PERLU KONTROL)');
                    break;

                case 'RUJUK_BALIK':
                    badge.addClass('bg-info text-white').html(
                        '<i class="bi bi-arrow-return-left me-1"></i>Kembali ke FKTP');
                    panelSelesai.removeClass('d-none');
                    $('#panel_tindak_lanjut_selesai strong.badge').text('PATUH (RUJUK BALIK FKTP)');
                    break;

                case 'RUJUK_LANJUT':
                    badge.addClass('bg-purple text-white').html('<i class="bi bi-hospital me-1"></i>Rujuk RS Lain');
                    panelRujukLanjut.removeClass('d-none');
                    break;

                case 'RAWAT_INAP':
                    badge.addClass('bg-danger text-white').html('<i class="bi bi-door-open me-1"></i>Rawat Inap');
                    panelRanap.removeClass('d-none');
                    break;
            }
        }

        function setShortcutTglKontrol(days) {
            const baseDate = new Date();
            baseDate.setDate(baseDate.getDate() + parseInt(days));

            const yyyy = baseDate.getFullYear();
            const mm = String(baseDate.getMonth() + 1).padStart(2, '0');
            const dd = String(baseDate.getDate()).padStart(2, '0');

            $('#tgl_rencana_kontrol').val(`${yyyy}-${mm}-${dd}`);
            $('input[name="status_tindak_lanjut"][value="KONTROL"]').prop('checked', true);
            onChangeStatusTindakLanjut('KONTROL', false);
        }

        $(document).on('click', 'input[name="status_tindak_lanjut"]', function() {
            const val = $(this).val();
            if (val === lastSelectedStatusTindakLanjut) {
                $(this).prop('checked', false);
                lastSelectedStatusTindakLanjut = null;
                onChangeStatusTindakLanjut('');
            }
        });

        function cetakSkrjLangsung(noSurat) {
            if (!noSurat) return;
            const url = `/erm/rencanaKontrol/print/${noSurat}`;
            const win = window.open(url, '_blank');
            if (!win || win.closed || typeof win.closed === 'undefined') {
                const a = document.createElement('a');
                a.href = url;
                a.target = '_blank';
                a.rel = 'noopener noreferrer';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
            }
        }

        function bukaModalSkrjLengkap() {
            if (!currentRegPeriksaSoap) {
                Swal.fire('Informasi', 'Data pasien belum dimuat sempurna.', 'info');
                return;
            }

            const noSep = currentRegPeriksaSoap.sep?.no_sep;
            if (noSep && typeof kontrolUlang === 'function') {
                Swal.fire({
                    title: 'Memuat Form SKRJ...',
                    text: 'Mengambil data rujukan & SEP BPJS, mohon tunggu',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
                kontrolUlang(noSep);
            } else {
                const isBpjs = (currentRegPeriksaSoap.penjab && currentRegPeriksaSoap.penjab.png_jawab &&
                    currentRegPeriksaSoap.penjab.png_jawab.includes('BPJS')) || currentRegPeriksaSoap.kd_pj === 'BPJ';
                if (isBpjs) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'SEP Belum Tersedia',
                        text: 'Nomor SEP BPJS untuk kunjungan ini belum ditemukan. Pastikan SEP sudah diterbitkan oleh admisi/pendaftaran.'
                    });
                } else {
                    Swal.fire({
                        icon: 'info',
                        title: 'Pasien Non-BPJS',
                        text: 'Pasien ini bukan peserta BPJS. Gunakan menu Surat Kontrol Umum jika diperlukan.'
                    });
                }
            }
        }

        function bukaModalSkrjDariSoap() {
            terbitkanSkrjFastTrack();
        }

        function terbitkanSkrjFastTrack() {
            if (!currentRegPeriksaSoap) {
                Swal.fire('Informasi', 'Data pasien belum dimuat sempurna.', 'info');
                return;
            }

            const noSep = currentRegPeriksaSoap.sep?.no_sep;
            if (!noSep) {
                bukaModalSkrjLengkap();
                return;
            }

            const tglKontrol = $('#tgl_rencana_kontrol').val();
            if (!tglKontrol) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Tanggal Kontrol Kosong',
                    text: 'Silakan tentukan Tanggal Rencana Kontrol terlebih dahulu (bisa klik shortcut +3 Hari, +1 Mgg, dst).',
                    confirmButtonText: 'Tentukan Tanggal'
                }).then(() => {
                    $('#tgl_rencana_kontrol').focus();
                });
                return;
            }

            Swal.fire({
                title: 'Menyiapkan Data SKRJ',
                text: 'Memeriksa data SEP BPJS...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            cekSep(noSep).done(function(sepData) {
                if (!sepData) {
                    Swal.fire('Gagal', 'Data SEP tidak ditemukan.', 'error');
                    return;
                }

                if (sepData.surat_kontrol != null && sepData.surat_kontrol.no_surat) {
                    Swal.fire({
                        icon: 'info',
                        title: 'SKRJ Sudah Diterbitkan',
                        text: 'Pasien ini sudah memiliki SKRJ No. ' + sepData.surat_kontrol.no_surat,
                        showCancelButton: true,
                        confirmButtonText: 'Cetak Sekarang',
                        cancelButtonText: 'Tutup'
                    }).then((action) => {
                        if (action.isConfirmed) {
                            cetakSkrjLangsung(sepData.surat_kontrol.no_surat);
                        }
                    });
                    getRegPeriksa(currentRegPeriksaSoap.no_rawat).done((res) => {
                        currentRegPeriksaSoap = res;
                        updateSkuBpjsInfo(res);
                    });
                    return;
                }

                const kdDokter = sepData.kddpjp || (currentRegPeriksaSoap.dokter ? currentRegPeriksaSoap.dokter
                    .kd_dokter : '');
                const nmDokter = (sepData.reg_periksa && sepData.reg_periksa.dokter) ? sepData.reg_periksa.dokter
                    .nm_dokter : (currentRegPeriksaSoap.dokter?.nm_dokter || '-');
                const kdPoli = sepData.kdpolitujuan || (currentRegPeriksaSoap.poliklinik ? currentRegPeriksaSoap
                    .poliklinik.kd_poli : '');
                const nmPoli = sepData.nmpolitujuan || (currentRegPeriksaSoap.poliklinik ? currentRegPeriksaSoap
                    .poliklinik.nm_poli : '-');

                if (!kdDokter || !kdPoli) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Data Bridging Belum Lengkap',
                        text: 'Kode Dokter DPJP atau Poli pada SEP belum terpetakan ke BPJS. Silakan gunakan form manual.',
                        showCancelButton: true,
                        confirmButtonText: 'Buka Form Manual',
                        cancelButtonText: 'Batal'
                    }).then((r) => {
                        if (r.isConfirmed) {
                            bukaModalSkrjLengkap();
                        }
                    });
                    return;
                }

                Swal.fire({
                    title: 'Terbitkan SKRJ (Fast Track)?',
                    html: `
                        <div class="text-start p-2.5 rounded border mb-2" style="background-color: #f8fafc; font-size: 12px;">
                            <div class="mb-1"><strong>Pasien:</strong> ${sepData.nama_pasien || currentRegPeriksaSoap.pasien?.nm_pasien}</div>
                            <div class="mb-1"><strong>No. SEP:</strong> <span class="font-monospace text-primary fw-bold">${sepData.no_sep}</span></div>
                            <div class="mb-1"><strong>Poli Tujuan:</strong> ${nmPoli} (${kdPoli})</div>
                            <div class="mb-1"><strong>Dokter DPJP:</strong> ${nmDokter} (${kdDokter})</div>
                            <div class="mt-2 pt-1 border-top">
                                <strong>Tgl. Rencana Kontrol:</strong> <span class="badge bg-primary fs-6 py-1 px-2.5">${tglKontrol}</span>
                            </div>
                        </div>
                        <div class="small text-muted text-start">SKRJ diterbitkan langsung ke server BPJS dan tersimpan otomatis ke SIMRS tanpa perlu membuka form pop-up.</div>
                    `,
                    icon: 'question',
                    showCancelButton: true,
                    showDenyButton: true,
                    confirmButtonText: '<i class="bi bi-lightning-charge-fill me-1"></i> Terbitkan Sekarang',
                    denyButtonText: '<i class="bi bi-pencil-square me-1"></i> Form Lengkap',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#ffc107',
                    customClass: {
                        confirmButton: 'text-dark fw-bold'
                    }
                }).then((choice) => {
                    if (choice.isDenied) {
                        bukaModalSkrjLengkap();
                        return;
                    }

                    if (!choice.isConfirmed) {
                        return;
                    }

                    const payloadBpjs = {
                        noSEP: sepData.no_sep,
                        kodeDokter: kdDokter,
                        poliKontrol: kdPoli,
                        tglRencanaKontrol: tglKontrol,
                        user: "{{ session()->get('pegawai')->nik }}",
                        nama_dokter: nmDokter,
                        nama_poli: nmPoli,
                    };

                    Swal.fire({
                        title: 'Menerbitkan SKRJ ke BPJS...',
                        text: 'Menghubungkan ke VClaim BPJS, mohon tunggu',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });

                    $.ajax({
                        url: '/erm/bridging/rencanaKontrol/insert',
                        method: 'POST',
                        dataType: 'JSON',
                        data: payloadBpjs,
                        success: function(res) {
                            Swal.close();

                            if (!res || !res.metaData || res.metaData.code !== '200') {
                                const errMsg = (res && res.metaData && res.metaData.message) ?
                                    res.metaData.message : 'Gagal membuat SKRJ ke server BPJS';
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Respon BPJS',
                                    text: errMsg,
                                    showCancelButton: true,
                                    confirmButtonText: 'Buka Form Detail',
                                    cancelButtonText: 'Tutup'
                                }).then((action) => {
                                    if (action.isConfirmed) {
                                        bukaModalSkrjLengkap();
                                    }
                                });
                                return;
                            }

                            const noSurat = res.response ? (res.response.noSuratKontrol || res
                                .response.noSurat) : '';

                            getRegPeriksa(currentRegPeriksaSoap.no_rawat).done((freshRes) => {
                                currentRegPeriksaSoap = freshRes;
                                updateSkuBpjsInfo(freshRes);
                            });

                            Swal.fire({
                                icon: 'success',
                                title: 'SKRJ Berhasil Terbit!',
                                html: `
                                    <div style="font-size: 13px;">
                                        Nomor Surat Kontrol BPJS:<br>
                                        <span class="fs-5 fw-bold text-success font-monospace">${noSurat}</span>
                                    </div>
                                    <div class="mt-2 text-muted small">Tersimpan ke database SIMRS & status kepatuhan terbarui.</div>
                                `,
                                showCancelButton: true,
                                confirmButtonText: '<i class="bi bi-printer me-1"></i> Cetak SKRJ',
                                cancelButtonText: 'Selesai',
                                confirmButtonColor: '#198754'
                            }).then((printAction) => {
                                if (printAction.isConfirmed && noSurat) {
                                    cetakSkrjLangsung(noSurat);
                                }
                            });
                        },
                        error: function(err) {
                            Swal.close();
                            alertErrorAjax(err);
                        }
                    });
                });
            }).fail(function(xhr) {
                Swal.close();
                alertErrorAjax(xhr);
            });
        }

        function resetRencanaKontrolRalan() {
            currentRegPeriksaSoap = null;
            $('#tl_kontrol').val('KONTROL');
            $('#tl_sembuh').val('SEMBUH');
            $('#tl_fktp').val('RUJUK_BALIK');
            $('#tl_rujuk_lanjut').val('RUJUK_LANJUT');
            $('#tl_ranap').val('RAWAT_INAP');
            $('input[name="status_tindak_lanjut"]').prop('checked', false);
            $('#tgl_rencana_kontrol').val('');
            $('#catatan_disposisi').val('');
            onChangeStatusTindakLanjut('', false);
            $('#box_sku_bpjs_info').addClass('d-none');
        }

        modalSoapRalan.on('hidden.bs.modal', function(e) {
            if (e.target !== this) {
                return;
            }
            closeSideRiwayatSoap();
            $('.no_resep').val('')
            $('.noResepText').text('')
            $('.labelTglResep').text(``);

            $('.tambah_racik').removeClass('d-none')
            $('.tambah_umum').removeClass('d-none')


            formSoapPoli.find('input:not([type="radio"]):not([type="checkbox"])').val('-');
            formSoapPoli.find('textarea').val('-');

            resetRencanaKontrolRalan();

            bodyResepObatUmum.empty();
            bodyResepRacikan.empty();

            navTabRiwayatPemeriksaan.empty();
            $('#formAskepAwalObgyn').trigger('reset');
            reloadTabelPoli();

        })



        function catatEstimasiAwal(no_rawat) {
            $.ajax({
                url: '/erm/poliklinik/estimasi',
                ermSilent: true,
                data: {
                    '_token': '{{ csrf_token() }}',
                    'no_rawat': no_rawat,
                },
                method: 'POST',
                success: function(data) {
                    console.log('Estimasi poli (Task 4) tercatat:', data);
                }
            });
        }

        function setPemeriksaanPoli(no_rawat, kd_poli) {
            return $.get(`/erm/pemeriksaan`, {
                no_rawat: no_rawat,
                kd_poli: kd_poli
            }).done((response) => {

                if (response.length == 0) {
                    formSoapPoli.find('input[name=jam_rawat]').val("{{ date('H:i:s') }}");
                    formSoapPoli.find('input[name=tgl_perawatan]').val("{{ date('Y-m-d') }}");
                    formSoapPoli.find('textarea').val("-");
                    return false;
                }

                const userRole = $('#formSoapPoli input[name="role"]').val() || "{{ session('role') }}";
                if (userRole === 'dokter') {
                    catatEstimasiAwal(no_rawat);
                }

                const filterByDokter = response.filter((pemeriksaan) => {
                    return pemeriksaan.pegawai.dokter
                })
                const filterByPerawat = response.filter((pemeriksaan) => {
                    return !pemeriksaan.pegawai.dokter
                })
                pemeriksaanByDokter = Object.assign({}, ...filterByDokter)
                pemeriksaanByPerawat = Object.assign({}, ...filterByPerawat)

                const perawat = new Option(pemeriksaanByPerawat.pegawai?.nama, pemeriksaanByDokter.nip ?
                    pemeriksaanByDokter.nip : pemeriksaanByPerawat?.nip, true, true)
                formSoapPoli.find('select[name=nip]').append(perawat).trigger('change').prop('disabled', true)

                const keluhan = pemeriksaanByDokter.keluhan ? pemeriksaanByDokter.keluhan : pemeriksaanByPerawat
                    .keluhan
                formSoapPoli.find('textarea[name=keluhan]').val(keluhan.length ? keluhan : '-')

                const pemeriksaan = pemeriksaanByDokter.pemeriksaan ? pemeriksaanByDokter.pemeriksaan :
                    pemeriksaanByPerawat.pemeriksaan
                formSoapPoli.find('textarea[name=pemeriksaan]').val(pemeriksaan.length ? pemeriksaan : '-')
                const penilaian = pemeriksaanByDokter.penilaian ? pemeriksaanByDokter.penilaian :
                    pemeriksaanByPerawat.penilaian
                formSoapPoli.find('textarea[name=penilaian]').val(penilaian.length ? penilaian : '-')
                const rtl = pemeriksaanByDokter.rtl ? pemeriksaanByDokter.rtl : pemeriksaanByPerawat.rtl
                formSoapPoli.find('textarea[name=rtl]').val(rtl.length ? rtl : '-')
                const instruksi = pemeriksaanByDokter.instruksi ? pemeriksaanByDokter.instruksi :
                    pemeriksaanByPerawat.instruksi
                formSoapPoli.find('textarea[name=instruksi]').val(instruksi.length ? instruksi : '-')

                const suhu_tubuh = pemeriksaanByDokter.suhu_tubuh ? pemeriksaanByDokter.suhu_tubuh :
                    pemeriksaanByPerawat.suhu_tubuh
                formSoapPoli.find('input[name=suhu_tubuh]').val(suhu_tubuh.length ? suhu_tubuh : '-')

                const nadi = pemeriksaanByDokter.nadi ? pemeriksaanByDokter.nadi : pemeriksaanByPerawat.nadi
                formSoapPoli.find('input[name=nadi]').val(nadi.length ? nadi : '-')

                const tinggi = pemeriksaanByDokter.tinggi ? pemeriksaanByDokter.tinggi : pemeriksaanByPerawat.tinggi
                formSoapPoli.find('input[name=tinggi]').val(tinggi.length ? tinggi : '-')

                const berat = pemeriksaanByDokter.berat ? pemeriksaanByDokter.berat : pemeriksaanByPerawat.berat
                formSoapPoli.find('input[name=berat]').val(berat.length ? berat : '-')

                const respirasi = pemeriksaanByDokter.respirasi ? pemeriksaanByDokter.respirasi :
                    pemeriksaanByPerawat.respirasi
                formSoapPoli.find('input[name=respirasi]').val(respirasi.length ? respirasi : '-')

                const tensi = pemeriksaanByDokter.tensi ? pemeriksaanByDokter.tensi : pemeriksaanByPerawat.tensi
                formSoapPoli.find('input[name=tensi]').val(tensi.length ? tensi : '-')

                const spo2 = pemeriksaanByDokter.spo2 ? pemeriksaanByDokter.spo2 : pemeriksaanByPerawat.spo2
                formSoapPoli.find('input[name=spo2]').val(spo2.length ? spo2 : '-')

                // const o2 = pemeriksaanByDokter.o2 ? pemeriksaanByDokter.o2:  pemeriksaanByPerawat.o2
                //
                // console.log(o2)
                // formSoapPoli.find('input[name=o2]').val(o2.length ? o2: '-')



                const gcs = pemeriksaanByDokter.gcs ? pemeriksaanByDokter.gcs : pemeriksaanByPerawat.gcs
                formSoapPoli.find('input[name=gcs]').val(gcs.length ? gcs : '-')

                const kesadaran = pemeriksaanByDokter.kesadaran ? pemeriksaanByDokter.kesadaran :
                    pemeriksaanByPerawat.kesadaran
                formSoapPoli.find('select[name=kesadaran]').val(kesadaran.length ? kesadaran : '-')

                const alergi = pemeriksaanByDokter.alergi ? pemeriksaanByDokter.alergi : pemeriksaanByPerawat.alergi
                const alergiDisplay = alergi.length ? alergi : '-';
                formSoapPoli.find('input[name=alergi]').val(alergiDisplay)
                if (typeof syncModalSoapAlergi === 'function') {
                    syncModalSoapAlergi(alergiDisplay);
                }


                const tgl_perawatan = pemeriksaanByDokter.tgl_perawatan ? pemeriksaanByDokter.tgl_perawatan :
                    pemeriksaanByPerawat.tgl_perawatan
                formSoapPoli.find('input[name=tgl_perawatan]').val(tgl_perawatan).trigger('change')
                const jam_rawat = pemeriksaanByDokter.jam_rawat ? pemeriksaanByDokter.jam_rawat :
                    pemeriksaanByPerawat.jam_rawat
                formSoapPoli.find('input[name=jam_rawat]').val(jam_rawat).trigger('change')
            })
        }

        formSoapPoli.find('#nip_pegawai ').select2({
            placeholder: 'Pilih Petugas',
            allowClear: true,
            width: '100%',
            dropdownParent: $('#modalSoapRalan'), // sesuaikan jika di dalam modal
            ajax: {
                url: '/erm/petugas/cari',
                dataType: 'json',
                delay: 250,
                cache: true,
                data: function(params) {
                    return {
                        q: params.term // keyword pencarian
                    };
                },
                processResults: function(data) {
                    return {
                        results: data.map(function(pegawai) {
                            return {
                                id: pegawai.nip,
                                text: pegawai.nama
                            };
                        })
                    };
                }
            }
        });
        formSoapPoli.find('select[name=kd_dokter]').select2({
            ajax: {
                url: '/erm/dokter/cari',
                dataType: 'json',
                processResults: (data) => {
                    return {
                        results: data.map((dokter) => {
                            return {
                                id: dokter.kd_dokter,
                                text: dokter.nm_dokter
                            }
                        })
                    }
                }
            }
        })


        formSoapPoli.find('input[name=alergi]').on('input change', function() {
            if (typeof syncModalSoapAlergi === 'function') {
                syncModalSoapAlergi($(this).val());
            }
        });

        function simpanSoapRalan() {
            const data = getDataForm('#formSoapPoli', ['input', 'textarea', 'select'], ['nm_pasien', 'png_jawab', 'user',
                'nama_user'
            ])
            data['_token'] = "{{ csrf_token() }}";
            const req = $.post('/erm/pemeriksaan/simpan', data).done((response) => {
                console.log('DATA ===', data);

                if (data.ket_pasien) {
                    $.post('/erm/pasien/keterangan', {
                        no_rkm_medis: data.no_rkm_medis,
                        ket_pasien: data.ket_pasien,
                        _token: "{{ csrf_token() }}"
                    })
                }

                swalToast('Data SOAP berhasil disimpan', 'success')
                hitungPanggilan();
                reloadTabelPoli();

                formSoapPoli.find('input:not([type="radio"]):not([type="checkbox"])').val('-')
                formSoapPoli.find('textarea').val('-').trigger('change');
                formSoapPoli.find('input[name=role]').val("{{ session()->get('role') }}")
                closeSideRiwayatSoap();
                Object.keys(sideRiwayatCache).forEach((k) => delete sideRiwayatCache[k]);
                resetRencanaKontrolRalan();
                $('#modalSoapRalan').modal('hide');
            }).fail((request) => {
                Swal.fire({
                    icon: 'error',
                    title: `${request.status} : ${request.statusText ? request.statusText : 'Terjadi Kesalahan'}`,
                    html: request.responseJSON?.message ?? 'Data SOAP gagal disimpan',
                })

            });

            if (typeof ErmLoader !== 'undefined') {
                ErmLoader.button('#modalSoapRalan .btn-soap', req, 'Menyimpan SOAP...');
            }
            return req;
        }

        let bsOffcanvasRiwayatSoap = null;
        let rawRiwayatSoapData = [];
        let sideRiwayatFilterMode = 'all';
        const SIDE_RIWAYAT_PAGE_SIZE = 10;
        let sideRiwayatState = {
            noRm: '',
            kdDokter: '',
            offset: 0,
            totalAll: 0,
            totalDpjp: 0,
            totalFiltered: 0,
            hasMore: false,
            loadingMore: false,
            xhr: null,
        };
        const sideRiwayatCache = {};

        function setSideRiwayatFilter(mode) {
            const nextMode = mode === 'dpjp' ? 'dpjp' : 'all';
            if (sideRiwayatFilterMode === nextMode) return;
            sideRiwayatFilterMode = nextMode;
            if (sideRiwayatState.noRm) {
                $('#bodyOffcanvasRiwayatSoap').scrollTop(0);
                loadSideRiwayatSoap(sideRiwayatState.noRm, { append: false });
            } else {
                renderSideRiwayatSoap();
            }
        }

        function cleanVal(v) {
            if (v === null || v === undefined) return '';
            const str = String(v).trim();
            if (str === '' || str === '-') return '';
            return str;
        }

        function toggleSideRiwayatSoap() {
            const el = document.getElementById('offcanvasRiwayatSoap');
            if (!el) return;

            if (!bsOffcanvasRiwayatSoap) {
                bsOffcanvasRiwayatSoap = new bootstrap.Offcanvas(el);
            }

            if (el.classList.contains('show')) {
                bsOffcanvasRiwayatSoap.hide();
            } else {
                const noRm = $('#no_rm').val() || $('#no_rkm_medis').val() || '';
                if (!noRm) {
                    Swal.fire('Peringatan', 'Nomor Rekam Medis tidak ditemukan', 'warning');
                    return;
                }
                bsOffcanvasRiwayatSoap.show();
                loadSideRiwayatSoap(noRm);
            }
        }

        function closeSideRiwayatSoap() {
            const el = document.getElementById('offcanvasRiwayatSoap');
            if (el && bsOffcanvasRiwayatSoap && el.classList.contains('show')) {
                bsOffcanvasRiwayatSoap.hide();
            }
        }

        function loadSideRiwayatSoap(noRm, opts = {}) {
            const append = Boolean(opts.append);
            const force = Boolean(opts.force);
            const curKdDokter = $('#kd_dokter').val() || '';
            const cacheKey = `${noRm}|${sideRiwayatFilterMode}|${curKdDokter}`;

            if (!append && !force && sideRiwayatCache[cacheKey]) {
                const cached = sideRiwayatCache[cacheKey];
                rawRiwayatSoapData = cached.items.slice();
                sideRiwayatState = {
                    ...sideRiwayatState,
                    noRm,
                    kdDokter: curKdDokter,
                    offset: cached.items.length,
                    totalAll: cached.totalAll,
                    totalDpjp: cached.totalDpjp,
                    totalFiltered: cached.totalFiltered,
                    hasMore: cached.hasMore,
                    loadingMore: false,
                };
                $('#loadingRiwayatSoap').addClass('d-none');
                $('#contentRiwayatSoap').removeClass('d-none');
                renderSideRiwayatSoap();
                return;
            }

            if (sideRiwayatState.xhr && sideRiwayatState.xhr.readyState !== 4) {
                sideRiwayatState.xhr.abort();
            }

            const reqOffset = append ? sideRiwayatState.offset : 0;
            sideRiwayatState.noRm = noRm;
            sideRiwayatState.kdDokter = curKdDokter;

            if (append) {
                sideRiwayatState.loadingMore = true;
                $('#btnLoadMoreRiwayatSoap').prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm me-1"></span>Memuat...'
                );
            } else {
                rawRiwayatSoapData = [];
                sideRiwayatState.offset = 0;
                $('#loadingRiwayatSoap').removeClass('d-none');
                $('#contentRiwayatSoap').addClass('d-none').empty();
            }

            sideRiwayatState.xhr = $.get('/erm/registrasi/riwayat', {
                mode: 'overlay',
                no_rkm_medis: noRm,
                limit: SIDE_RIWAYAT_PAGE_SIZE,
                offset: reqOffset,
                kd_dokter: curKdDokter,
                filter: sideRiwayatFilterMode,
            }).done(function(response) {
                const newItems = response.reg_periksa || [];
                rawRiwayatSoapData = append ? rawRiwayatSoapData.concat(newItems) : newItems;
                sideRiwayatState.offset = rawRiwayatSoapData.length;
                sideRiwayatState.totalAll = Number(response.total_all ?? rawRiwayatSoapData.length);
                sideRiwayatState.totalDpjp = Number(response.total_dpjp ?? 0);
                sideRiwayatState.totalFiltered = Number(response.total_filtered ?? rawRiwayatSoapData.length);
                sideRiwayatState.hasMore = Boolean(response.has_more);
                sideRiwayatState.loadingMore = false;

                sideRiwayatCache[cacheKey] = {
                    items: rawRiwayatSoapData.slice(),
                    totalAll: sideRiwayatState.totalAll,
                    totalDpjp: sideRiwayatState.totalDpjp,
                    totalFiltered: sideRiwayatState.totalFiltered,
                    hasMore: sideRiwayatState.hasMore,
                };

                $('#loadingRiwayatSoap').addClass('d-none');
                $('#contentRiwayatSoap').removeClass('d-none');
                renderSideRiwayatSoap();
            }).fail(function(jqXHR, textStatus) {
                sideRiwayatState.loadingMore = false;
                if (textStatus === 'abort') return;
                $('#loadingRiwayatSoap').addClass('d-none');
                $('#contentRiwayatSoap').removeClass('d-none');
                if (append) {
                    renderSideRiwayatSoap();
                } else {
                    $('#contentRiwayatSoap').html(`
                        <div class="alert alert-danger text-center small my-3">
                            <i class="bi bi-exclamation-triangle me-1"></i> Gagal memuat data riwayat kunjungan.
                        </div>
                    `);
                }
            });
        }

        function loadMoreSideRiwayatSoap() {
            if (!sideRiwayatState.noRm || !sideRiwayatState.hasMore || sideRiwayatState.loadingMore) return;
            loadSideRiwayatSoap(sideRiwayatState.noRm, { append: true });
        }

        function renderSideRiwayatSoap() {
            const container = $('#contentRiwayatSoap');
            container.empty();

            const curKdDokter = sideRiwayatState.kdDokter || $('#kd_dokter').val() || '';
            const totalAll = sideRiwayatState.totalAll || rawRiwayatSoapData.length;
            const totalDpjp = sideRiwayatState.totalDpjp || 0;
            const filteredList = rawRiwayatSoapData || [];

            if (totalAll === 0 && filteredList.length === 0) {
                container.html(`
                    <div class="alert alert-warning text-center small my-3">
                        <i class="bi bi-info-circle me-1"></i> Belum ada data riwayat kunjungan medis untuk pasien ini.
                    </div>
                `);
                return;
            }

            let html = `
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-1 mb-2 pb-2 border-bottom">
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn ${sideRiwayatFilterMode === 'all' ? 'btn-primary' : 'btn-outline-primary'} soap-ov-btn" onclick="setSideRiwayatFilter('all')">
                            Semua (${totalAll})
                        </button>
                        ${curKdDokter ? `
                        <button type="button" class="btn ${sideRiwayatFilterMode === 'dpjp' ? 'btn-primary' : 'btn-outline-primary'} soap-ov-btn" onclick="setSideRiwayatFilter('dpjp')">
                            DPJP Ini (${totalDpjp})
                        </button>` : ''}
                    </div>
                    <span class="text-muted soap-ov-label">
                        Tampil ${filteredList.length} / ${sideRiwayatState.totalFiltered || filteredList.length}
                    </span>
                </div>
            `;

            if (filteredList.length === 0) {
                container.html(html + `
                    <div class="alert alert-info text-center small my-3">
                        <i class="bi bi-info-circle me-1"></i> Belum ada riwayat kunjungan untuk filter yang dipilih.
                    </div>
                `);
                return;
            }

            filteredList.forEach(function(item) {
                const tgl = item.tgl_registrasi ? (typeof formatTanggal === 'function' ? formatTanggal(item
                    .tgl_registrasi) : item.tgl_registrasi) : '-';
                const statusLanjut = item.status_lanjut || 'Ralan';
                const badgeClass = statusLanjut === 'Ranap' ? 'bg-danger' : 'bg-primary';
                const poli = item.poliklinik?.nm_poli || '-';
                const dokter = item.dokter?.nm_dokter || '-';

                // Extract Diagnosa
                let diagnosaHtml = '';
                if (item.diagnosa_pasien && item.diagnosa_pasien.length > 0) {
                    const diagList = item.diagnosa_pasien.map(d => `
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill me-1 mb-1 px-2 py-1 text-wrap text-start soap-ov-text" style="font-weight: 500;">
                            <strong>${d.kd_penyakit}</strong> - ${d.penyakit?.nm_penyakit || ''}
                        </span>
                    `).join('');
                    diagnosaHtml = `
                        <div class="mb-2">
                            <div class="text-muted fw-semibold mb-1 soap-ov-label" style="text-transform: uppercase; letter-spacing: 0.4px;"><i class="bi bi-activity me-1"></i>Diagnosa:</div>
                            <div>${diagList}</div>
                        </div>
                    `;
                }

                // Extract Resep List & Pemberian Obat (Filter non-drug consumables & deduplicate)
                const nonDrugKeywords =
                    /spuit|handscoon|glove|needle|hypafix|leukoplast|kassa|nasal|spalk|infuset|gelang|masker|o2|pot|cover glass|objek glass|tabung|cellpack|sulfolycer|lycer|flourocell|qc xnl|thermal|abocath|pipet|otsu water|wfi|mucus|suction|oneswab|sendok|reagen|reagent|stromatolizer|syphilis|strip|washcloth|tube|tip|cup|sampel|sample|tes|test|sysmex|aim|sinoheart|octenic/i;

                let listObat = [];
                let setObat = new Set();

                if (item.resep_obat && item.resep_obat.length > 0) {
                    item.resep_obat.forEach(r => {
                        if (r.resep_dokter && r.resep_dokter.length > 0) {
                            r.resep_dokter.forEach(d => {
                                const nm = d.data_barang?.nama_brng || d.dataBarang?.nama_brng || d
                                    .databarang?.nama_brng || d.kode_brng || '';
                                const jml = d.jml ? ` (${d.jml})` : '';
                                const aturan = d.aturan_pakai ? ` - ${d.aturan_pakai}` : '';
                                if (nm && !nonDrugKeywords.test(nm) && !setObat.has(nm.trim())) {
                                    setObat.add(nm.trim());
                                    listObat.push(`${nm}${jml}${aturan}`);
                                }
                            });
                        }
                        if (r.resep_racikan && r.resep_racikan.length > 0) {
                            r.resep_racikan.forEach(rc => {
                                const nm = rc.nama_racik ? `Racikan: ${rc.nama_racik}` : 'Racikan';
                                const jml = rc.jml_dr ? ` (${rc.jml_dr})` : '';
                                const aturan = rc.aturan_pakai ? ` - ${rc.aturan_pakai}` : '';
                                if (nm && !setObat.has(nm.trim())) {
                                    setObat.add(nm.trim());
                                    listObat.push(`${nm}${jml}${aturan}`);
                                }
                            });
                        }
                    });
                }

                if (item.detail_pemberian_obat && item.detail_pemberian_obat.length > 0) {
                    item.detail_pemberian_obat.forEach(d => {
                        const nm = d.data_barang?.nama_brng || d.dataBarang?.nama_brng || d.databarang
                            ?.nama_brng || d.kode_brng || '';
                        if (nm && !nonDrugKeywords.test(nm) && !setObat.has(nm.trim())) {
                            setObat.add(nm.trim());
                            const jml = d.jml ? ` (${d.jml})` : '';
                            const aturanStr = d.aturan_pakai?.aturan || (typeof d.aturan_pakai ===
                                'string' ? d.aturan_pakai : '');
                            const aturan = aturanStr ? ` - ${aturanStr}` : '';
                            listObat.push(`${nm}${jml}${aturan}`);
                        }
                    });
                }

                let resepHtml = '';
                if (listObat.length > 0) {
                    const obatUl = listObat.map(o => `<li class="mb-0.5">${o}</li>`).join('');
                    resepHtml = `
                        <div class="mt-2 p-2 rounded-3 border border-success-subtle bg-success-subtle bg-opacity-10">
                            <div class="text-success fw-semibold d-flex align-items-center mb-1 soap-ov-label">
                                <i class="bi bi-capsule me-1"></i> Resep / Pemberian Obat:
                            </div>
                            <ul class="ps-3 mb-0 soap-ov-list">${obatUl}</ul>
                        </div>
                    `;
                }

                // Extract Prosedur / Tindakan (ICD-9)
                let listTindakan = [];
                if (item.prosedur_pasien && item.prosedur_pasien.length > 0) {
                    item.prosedur_pasien.forEach(p => {
                        const desc = p.icd9?.deskripsi_panjang || p.icd9?.deskripsi_pendek || p.kode || '';
                        if (desc) listTindakan.push(desc);
                    });
                }

                // Extract SOAP (Ralan / Ranap)
                let sParts = [],
                    oParts = [],
                    aParts = [],
                    pParts = [];

                let targetSoapList = [];
                if (item.pemeriksaan_ralan && item.pemeriksaan_ralan.length > 0) {
                    targetSoapList = item.pemeriksaan_ralan;
                } else if (item.pemeriksaan_ranap && item.pemeriksaan_ranap.length > 0) {
                    targetSoapList = item.pemeriksaan_ranap;
                }

                if (targetSoapList.length > 0) {
                    let entriesToProcess = [];

                    if (statusLanjut === 'Ranap') {
                        // Khusus Ranap: Murni ambil entri CPPT dari Dokter Spesialis
                        entriesToProcess = targetSoapList.filter(pr => {
                            const nip = String(pr.nip || '').trim();
                            const dpjp = String(item.kd_dokter || '').trim();

                            const docObj = pr.pegawai?.dokter;
                            if (docObj) {
                                const kdSps = String(docObj.kd_sps || '').trim();
                                const nmSps = String(docObj.spesialis?.nm_sps || '').toLowerCase();
                                if (kdSps && kdSps !== '-' && kdSps !== 'S0007' && kdSps !== 'UMUM' && !
                                    nmSps.includes('umum')) {
                                    return true;
                                }
                            } else if (nip && dpjp && nip === dpjp) {
                                return true;
                            }
                            return false;
                        });

                        if (entriesToProcess.length > 2) {
                            entriesToProcess = entriesToProcess.slice(-2);
                        }
                    } else {
                        // Ralan: cocokkan dengan dokter pada kunjungan tersebut (lintas DPJP)
                        const visitKdDokter = String(item.kd_dokter || '').trim();
                        let docEntries = targetSoapList.filter(pr => pr.pegawai?.dokter || (visitKdDokter && String(
                            pr.nip).trim() === visitKdDokter));
                        entriesToProcess = docEntries.length > 0 ? docEntries : targetSoapList;
                    }

                    entriesToProcess.forEach(pr => {
                        const kel = cleanVal(pr.keluhan);
                        if (kel && !sParts.includes(kel)) sParts.push(kel);

                        const prm = cleanVal(pr.pemeriksaan);
                        if (prm && !oParts.includes(prm)) oParts.push(prm);

                        let vitals = [];
                        if (cleanVal(pr.suhu_tubuh)) vitals.push(`Suhu: ${pr.suhu_tubuh}°C`);
                        if (cleanVal(pr.tensi)) vitals.push(`Tensi: ${pr.tensi}`);
                        if (cleanVal(pr.nadi)) vitals.push(`Nadi: ${pr.nadi}`);
                        if (cleanVal(pr.respirasi)) vitals.push(`RR: ${pr.respirasi}`);
                        if (cleanVal(pr.berat) && String(pr.berat) !== '0' && String(pr.berat) !== '0.0' &&
                            String(pr.berat) !== '0.00') vitals.push(`BB: ${pr.berat} kg`);
                        if (cleanVal(pr.tinggi) && String(pr.tinggi) !== '0' && String(pr.tinggi) !==
                            '0.0' && String(pr.tinggi) !== '0.00') vitals.push(`TB: ${pr.tinggi} cm`);
                        if (cleanVal(pr.spo2)) vitals.push(`SpO2: ${pr.spo2}%`);
                        if (cleanVal(pr.gcs)) vitals.push(`GCS: ${pr.gcs}`);
                        if (vitals.length > 0) {
                            const vStr = vitals.join(' | ');
                            if (!oParts.includes(vStr)) oParts.push(vStr);
                        }

                        const pen = cleanVal(pr.penilaian);
                        if (pen && !aParts.includes(pen)) aParts.push(pen);

                        const rtlVal = cleanVal(pr.rtl);
                        const instVal = cleanVal(pr.instruksi);
                        const evalVal = cleanVal(pr.evaluasi);
                        if (rtlVal && !pParts.includes(rtlVal)) pParts.push(rtlVal);
                        if (instVal && !pParts.includes(instVal)) pParts.push(instVal);
                        if (evalVal && !pParts.includes(evalVal)) pParts.push(evalVal);
                    });
                }

                const catVal = cleanVal(item.catatan_perawatan?.catatan);
                if (catVal && !pParts.includes(catVal)) pParts.push(catVal);

                // Fallback for A
                if (aParts.length === 0 && item.diagnosa_pasien && item.diagnosa_pasien.length > 0) {
                    const diagStr = item.diagnosa_pasien.map(d =>
                        `${d.kd_penyakit} - ${d.penyakit?.nm_penyakit || ''}`).join(', ');
                    if (diagStr) aParts.push(diagStr);
                }

                // Plan (P) value extraction (Strictly Plan text only, no fallback to listObat)
                let soapP = pParts.length > 0 ? pParts.join('\n') : '-';

                const soapS = sParts.length > 0 ? sParts.join(' | ') : '-';
                const soapO = oParts.length > 0 ? oParts.join(' | ') : '-';
                const soapA = aParts.length > 0 ? aParts.join(' | ') : '-';

                const jsonS = encodeURIComponent(soapS);
                const jsonO = encodeURIComponent(soapO);
                const jsonA = encodeURIComponent(soapA);
                const jsonP = encodeURIComponent(soapP);

                const borderLeftColor = statusLanjut === 'Ranap' ? '#dc3545' : '#0d6efd';

                html += `
                    <div class="card mb-2 shadow-sm border-0 rounded-3 overflow-hidden" style="border-left: 4px solid ${borderLeftColor} !important; background: #ffffff; user-select: text !important; -webkit-user-select: text !important;">
                        <div class="card-header bg-light bg-gradient py-2 px-2.5 border-bottom d-flex justify-content-between align-items-center gap-2" style="user-select: text !important; -webkit-user-select: text !important;">
                            <div class="d-flex align-items-center gap-2" style="user-select: text !important; -webkit-user-select: text !important;">
                                <span class="badge ${badgeClass} rounded-pill px-2 py-1 soap-ov-badge" style="font-weight: 600; user-select: text !important; -webkit-user-select: text !important;">${statusLanjut}</span>
                                <strong class="text-dark fw-bold soap-ov-text" style="user-select: text !important; -webkit-user-select: text !important;"><i class="bi bi-calendar3 me-1 text-primary"></i>${tgl}</strong>
                            </div>
                            <span class="badge bg-white text-secondary border rounded-pill px-2 py-1 shadow-2xs soap-ov-badge" style="font-weight: 500; user-select: text !important; -webkit-user-select: text !important;"><i class="bi bi-hospital me-1 text-muted"></i>${poli}</span>
                        </div>
                        <div class="card-body p-2.5 soap-ov-text" style="user-select: text !important; -webkit-user-select: text !important;">
                            <div class="text-secondary fw-semibold mb-2 d-flex align-items-center gap-1 soap-ov-text" style="user-select: text !important; -webkit-user-select: text !important;">
                                <i class="bi bi-person-badge text-primary"></i>
                                <span class="text-dark" style="user-select: text !important; -webkit-user-select: text !important;">${dokter}</span>
                            </div>
                            ${diagnosaHtml}
                            <div class="p-2 rounded-3 border mb-2 soap-ov-text" style="background-color: #f8fafc; border-color: #e2e8f0 !important; user-select: text !important; -webkit-user-select: text !important;">
                                <div class="mb-1.5 d-flex align-items-start gap-1.5" style="user-select: text !important; -webkit-user-select: text !important;">
                                    <span class="badge bg-primary text-white me-1 px-1.5 py-0.5 rounded fw-bold soap-ov-badge" style="min-width: 20px; text-align: center; margin-top: 1px; user-select: text !important; -webkit-user-select: text !important;">S</span>
                                    <span class="text-dark soap-ov-text" style="flex:1; user-select: text !important; -webkit-user-select: text !important;">${soapS}</span>
                                </div>
                                <div class="mb-1.5 d-flex align-items-start gap-1.5" style="user-select: text !important; -webkit-user-select: text !important;">
                                    <span class="badge bg-info text-white me-1 px-1.5 py-0.5 rounded fw-bold soap-ov-badge" style="min-width: 20px; text-align: center; margin-top: 1px; user-select: text !important; -webkit-user-select: text !important;">O</span>
                                    <span class="text-dark soap-ov-text" style="flex:1; user-select: text !important; -webkit-user-select: text !important;">${soapO}</span>
                                </div>
                                <div class="mb-1.5 d-flex align-items-start gap-1.5" style="user-select: text !important; -webkit-user-select: text !important;">
                                    <span class="badge bg-warning text-dark me-1 px-1.5 py-0.5 rounded fw-bold soap-ov-badge" style="min-width: 20px; text-align: center; margin-top: 1px; user-select: text !important; -webkit-user-select: text !important;">A</span>
                                    <span class="text-dark soap-ov-text" style="flex:1; user-select: text !important; -webkit-user-select: text !important;">${soapA}</span>
                                </div>
                                <div class="d-flex align-items-start gap-1.5" style="user-select: text !important; -webkit-user-select: text !important;">
                                    <span class="badge bg-success text-white me-1 px-1.5 py-0.5 rounded fw-bold soap-ov-badge" style="min-width: 20px; text-align: center; margin-top: 1px; user-select: text !important; -webkit-user-select: text !important;">P</span>
                                    <span class="text-dark soap-ov-text" style="flex:1; white-space: pre-line; user-select: text !important; -webkit-user-select: text !important;">${soapP}</span>
                                </div>
                            </div>
                            <div class="d-flex gap-1.5 flex-wrap mb-1" style="user-select: none !important;">
                                <button type="button" class="btn btn-xs btn-light border shadow-2xs rounded-pill py-0.5 px-2 text-secondary soap-ov-btn" style="font-weight: 500;" onclick="copySideToSoap('subjek', decodeURIComponent('${jsonS}'))"><i class="bi bi-clipboard-check text-primary me-1"></i>Copy S</button>
                                <button type="button" class="btn btn-xs btn-light border shadow-2xs rounded-pill py-0.5 px-2 text-secondary soap-ov-btn" style="font-weight: 500;" onclick="copySideToSoap('objek', decodeURIComponent('${jsonO}'))"><i class="bi bi-clipboard-check text-info me-1"></i>Copy O</button>
                                <button type="button" class="btn btn-xs btn-light border shadow-2xs rounded-pill py-0.5 px-2 text-secondary soap-ov-btn" style="font-weight: 500;" onclick="copySideToSoap('asesmen', decodeURIComponent('${jsonA}'))"><i class="bi bi-clipboard-check text-warning me-1"></i>Copy A</button>
                                <button type="button" class="btn btn-xs btn-light border shadow-2xs rounded-pill py-0.5 px-2 text-secondary soap-ov-btn" style="font-weight: 500;" onclick="copySideToSoap('plan', decodeURIComponent('${jsonP}'))"><i class="bi bi-clipboard-check text-success me-1"></i>Copy P</button>
                            </div>
                            ${resepHtml}
                        </div>
                    </div>
                `;
            });

            if (sideRiwayatState.hasMore) {
                const sisa = Math.max(0, (sideRiwayatState.totalFiltered || 0) - filteredList.length);
                const nextBatch = Math.min(SIDE_RIWAYAT_PAGE_SIZE, sisa || SIDE_RIWAYAT_PAGE_SIZE);
                html += `
                    <div class="d-grid mt-2 mb-3">
                        <button type="button" id="btnLoadMoreRiwayatSoap" class="btn btn-outline-primary btn-sm soap-ov-btn" onclick="loadMoreSideRiwayatSoap()">
                            <i class="bi bi-arrow-down-circle me-1"></i>Muat ${nextBatch} Kunjungan Berikutnya (sisa ${sisa})
                        </button>
                    </div>
                `;
            }

            container.html(html);
        }

        function copySideToSoap(field, text) {
            if (!text || text === '-') return;
            let target = null;
            if (field === 'subjek') target = $('#subjek');
            else if (field === 'objek') target = $('#objek');
            else if (field === 'asesmen' || field === 'penilaian') target = $('#asesmen');
            else if (field === 'plan') target = $('#rtl');

            if (target && target.length > 0) {
                const cur = target.val();
                if (!cur || cur === '-') {
                    target.val(text);
                } else {
                    target.val(cur + '\n' + text);
                }
                if (typeof swalToast === 'function') {
                    swalToast(`Teks ${field.toUpperCase()} berhasil disalin`, 'success');
                }
            }
        }

        $(document).ready(function() {
            $(document).on('mousedown selectstart pointerdown focusin', '#offcanvasRiwayatSoap', function(e) {
                e.stopPropagation();
            });

            // Shortcut keyboard untuk Buka / Tutup Riwayat Kunjungan Pasien (Alt+R, Alt+H, F2)
            // Catatan: Tombol Escape untuk menutup drawer, dropdown, popup, dan modal ditangani secara global di index.blade.php
            window.addEventListener('keydown', function(e) {
                const modalEl = document.getElementById('modalSoapRalan');
                const isModalSoapOpen = modalEl && (modalEl.classList.contains('show') || modalEl.style
                    .display === 'block');

                // Hanya aktif jika modal Pemeriksaan / SOAP (#modalSoapRalan) sedang terbuka
                if (!isModalSoapOpen) {
                    return;
                }

                const isAltR = e.altKey && (e.key === 'r' || e.key === 'R' || e.keyCode === 82);
                const isAltH = e.altKey && (e.key === 'h' || e.key === 'H' || e.keyCode === 72);
                const isF2 = e.key === 'F2' || e.keyCode === 113;

                if (isAltR || isAltH || isF2) {
                    e.preventDefault();
                    e.stopPropagation();
                    e.stopImmediatePropagation();
                    toggleSideRiwayatSoap();
                    return false;
                }
            }, true);

            // Sinkronisasi status visual tombol saat drawer riwayat dibuka / ditutup
            $('#offcanvasRiwayatSoap').on('show.bs.offcanvas', function() {
                $('#bodyOffcanvasRiwayatSoap').scrollTop(0);
                $('#btnToggleSideRiwayat')
                    .removeClass('btn-outline-primary')
                    .addClass('btn-primary');
            });
            $('#offcanvasRiwayatSoap').on('hidden.bs.offcanvas', function() {
                $('#btnToggleSideRiwayat')
                    .removeClass('btn-primary')
                    .addClass('btn-outline-primary');
            });

            $('#tgl_rencana_kontrol').on('change', function() {
                if ($(this).is(':focus') && $(this).val()) {
                    $('input[name="status_tindak_lanjut"][value="KONTROL"]').prop('checked', true);
                    onChangeStatusTindakLanjut('KONTROL', false);
                }
            });

            $('#modalSkrj').on('hidden.bs.modal', function() {
                $('.modal-backdrop').first().css('z-index', '');
                if (modalSoapRalan.hasClass('show')) {
                    $('body').addClass('modal-open');
                    modalSoapRalan.css('overflow-y', 'auto');
                }
                if (modalSoapRalan.hasClass('show') && currentRegPeriksaSoap?.no_rawat) {
                    getRegPeriksa(currentRegPeriksaSoap.no_rawat).done((res) => {
                        currentRegPeriksaSoap = res;
                        updateSkuBpjsInfo(res);
                        const suratKontrol = res.sep?.surat_kontrol || res.sep?.suratKontrol;
                        if (suratKontrol && suratKontrol.tgl_rencana) {
                            $('#tgl_rencana_kontrol').val(suratKontrol.tgl_rencana);
                        }
                    });
                }
            });
        });
    </script>
@endpush
