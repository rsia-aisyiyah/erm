@php
    $kmpDokterList = \App\Models\Dokter::where('status', '1')
        ->orderBy('nm_dokter', 'asc')
        ->get(['kd_dokter', 'nm_dokter']);
    $kmpCatalog = \App\Http\Controllers\RsiaKriteriaMasukPicuController::getCatalog();
    $kmpKesimpulanOptions = \App\Http\Controllers\RsiaKriteriaMasukPicuController::KESIMPULAN_OPTIONS;
    $kmpPegawaiLogin = session()->get('pegawai');
    $kmpLoginNik = trim((string) ($kmpPegawaiLogin->nik ?? ''));
    $kmpLoginNama = trim((string) ($kmpPegawaiLogin->nama ?? ''));
    $kmpCanAudit = \App\Models\RsiaErmMenu::canAccessAudit($kmpPegawaiLogin);
@endphp

@push('style')
    <style>
        #modalKriteriaMasukPicu .modal-content {
            border: none;
            background: #f1f5f9;
            overflow: hidden;
        }

        #modalKriteriaMasukPicu .kmp-header {
            background: linear-gradient(135deg, #0f172a 0%, #0369a1 55%, #0d9488 100%);
            color: #ffffff;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        #modalKriteriaMasukPicu .kmp-header .btn-close {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.16);
            filter: invert(1) grayscale(100%) brightness(200%);
            opacity: 0.92;
            margin: 0 !important;
        }

        #modalKriteriaMasukPicu .kmp-unit-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.4px;
            background: #cffafe;
            color: #155e75;
        }

        #modalKriteriaMasukPicu .kmp-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            margin-bottom: 14px;
            overflow: hidden;
        }

        #modalKriteriaMasukPicu .kmp-card-hdr {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 9px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        #modalKriteriaMasukPicu .kmp-card-title {
            font-size: 12.5px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: 0.2px;
            margin: 0;
        }

        #modalKriteriaMasukPicu .kmp-patient-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px 16px;
            font-size: 12px;
        }

        #modalKriteriaMasukPicu .kmp-col-alamat {
            grid-column: span 2;
        }

        @media (max-width: 991.98px) {
            #modalKriteriaMasukPicu .kmp-patient-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            #modalKriteriaMasukPicu .kmp-col-alamat {
                grid-column: span 1;
            }
        }

        @media (max-width: 575.98px) {
            #modalKriteriaMasukPicu .kmp-patient-grid {
                grid-template-columns: 1fr;
            }
        }

        #modalKriteriaMasukPicu .kmp-meta-lbl {
            display: block;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #64748b;
            margin-bottom: 1px;
        }

        #modalKriteriaMasukPicu .kmp-meta-val {
            font-weight: 700;
            color: #0f172a;
        }

        /* Live Indikasi Banner */
        #modalKriteriaMasukPicu .kmp-indikasi-banner {
            border-radius: 10px;
            padding: 10px 14px;
            border: 1.5px solid #cbd5e1;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            transition: all 0.2s ease;
        }

        #modalKriteriaMasukPicu .kmp-indikasi-banner.is-met {
            border-color: #16a34a;
            background: #f0fdf4;
        }

        #modalKriteriaMasukPicu .kmp-indikasi-banner.is-not-met {
            border-color: #f59e0b;
            background: #fffbeb;
        }

        /* Group Panels */
        #modalKriteriaMasukPicu .kmp-group-box {
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            padding: 12px;
            height: 100%;
        }

        #modalKriteriaMasukPicu .kmp-group-box.is-mayor {
            border-left: 5px solid #dc2626;
            background: #fff7f7;
            border-color: #fecaca;
            border-left-color: #dc2626;
        }

        #modalKriteriaMasukPicu .kmp-group-box.is-minor {
            border-left: 5px solid #0284c7;
            background: #f8fbff;
            border-color: #bae6fd;
            border-left-color: #0284c7;
        }

        #modalKriteriaMasukPicu .kmp-subgrp-hdr {
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            color: #0369a1;
            padding: 5px 9px;
            border-radius: 6px;
            background: #e0f2fe;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        #modalKriteriaMasukPicu .kmp-check-item {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 8px 11px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.14s ease;
            margin-bottom: 7px;
        }

        #modalKriteriaMasukPicu .kmp-check-item:last-child {
            margin-bottom: 0;
        }

        #modalKriteriaMasukPicu .kmp-check-item:hover {
            border-color: #94a3b8;
            background: #f8fafc;
        }

        #modalKriteriaMasukPicu .kmp-check-item.is-checked {
            border-color: #16a34a;
            background: #f0fdf4;
        }

        #modalKriteriaMasukPicu .kmp-check-item.is-mayor-checked {
            border-color: #dc2626;
            background: #fef2f2;
        }

        #modalKriteriaMasukPicu .kmp-check-item input[type="checkbox"] {
            width: 17px;
            height: 17px;
            margin-top: 2px;
            flex-shrink: 0;
            cursor: pointer;
        }

        #modalKriteriaMasukPicu .kmp-ref-table {
            width: 100%;
            max-width: 290px;
            border-collapse: collapse;
            font-size: 11px;
            margin: 6px 0 4px 0;
            background: #ffffff;
        }

        #modalKriteriaMasukPicu .kmp-ref-table th,
        #modalKriteriaMasukPicu .kmp-ref-table td {
            border: 1px solid #cbd5e1;
            padding: 3px 8px;
            text-align: center;
        }

        #modalKriteriaMasukPicu .kmp-ref-table th {
            background: #f1f5f9;
            font-weight: 700;
            color: #334155;
        }

        /* Kesimpulan Prioritas Radio Cards (5 opsi resmi RM 4P2) */
        #modalKriteriaMasukPicu .kmp-kesimpulan-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 8px;
        }

        @media (max-width: 991.98px) {
            #modalKriteriaMasukPicu .kmp-kesimpulan-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 575.98px) {
            #modalKriteriaMasukPicu .kmp-kesimpulan-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        #modalKriteriaMasukPicu .kmp-kes-radio {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        #modalKriteriaMasukPicu .kmp-kes-card {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 11px;
            border-radius: 10px;
            border: 2px solid #cbd5e1;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.15s ease;
            user-select: none;
            font-size: 12.5px;
            font-weight: 700;
            color: #1e293b;
        }

        #modalKriteriaMasukPicu .kmp-kes-card:hover {
            border-color: #94a3b8;
            background: #f8fafc;
        }

        #modalKriteriaMasukPicu .kmp-kes-dot {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 2px solid #94a3b8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        #modalKriteriaMasukPicu .kmp-kes-dot::after {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: transparent;
        }

        #modalKriteriaMasukPicu .kmp-kes-radio[value="Prioritas 1"]:checked+.kmp-kes-card {
            border-color: #dc2626;
            background: #fef2f2;
            color: #991b1b;
        }

        #modalKriteriaMasukPicu .kmp-kes-radio[value="Prioritas 1"]:checked+.kmp-kes-card .kmp-kes-dot {
            border-color: #dc2626;
        }

        #modalKriteriaMasukPicu .kmp-kes-radio[value="Prioritas 1"]:checked+.kmp-kes-card .kmp-kes-dot::after {
            background: #dc2626;
        }

        #modalKriteriaMasukPicu .kmp-kes-radio[value="Prioritas 2"]:checked+.kmp-kes-card {
            border-color: #d97706;
            background: #fffbeb;
            color: #92400e;
        }

        #modalKriteriaMasukPicu .kmp-kes-radio[value="Prioritas 2"]:checked+.kmp-kes-card .kmp-kes-dot {
            border-color: #d97706;
        }

        #modalKriteriaMasukPicu .kmp-kes-radio[value="Prioritas 2"]:checked+.kmp-kes-card .kmp-kes-dot::after {
            background: #d97706;
        }

        #modalKriteriaMasukPicu .kmp-kes-radio[value="Prioritas 3"]:checked+.kmp-kes-card {
            border-color: #2563eb;
            background: #eff6ff;
            color: #1e40af;
        }

        #modalKriteriaMasukPicu .kmp-kes-radio[value="Prioritas 3"]:checked+.kmp-kes-card .kmp-kes-dot {
            border-color: #2563eb;
        }

        #modalKriteriaMasukPicu .kmp-kes-radio[value="Prioritas 3"]:checked+.kmp-kes-card .kmp-kes-dot::after {
            background: #2563eb;
        }

        #modalKriteriaMasukPicu .kmp-kes-radio[value="Prioritas 4"]:checked+.kmp-kes-card {
            border-color: #0d9488;
            background: #f0fdfa;
            color: #115e59;
        }

        #modalKriteriaMasukPicu .kmp-kes-radio[value="Prioritas 4"]:checked+.kmp-kes-card .kmp-kes-dot {
            border-color: #0d9488;
        }

        #modalKriteriaMasukPicu .kmp-kes-radio[value="Prioritas 4"]:checked+.kmp-kes-card .kmp-kes-dot::after {
            background: #0d9488;
        }

        #modalKriteriaMasukPicu .kmp-kes-radio[value="Tidak Indikasi Masuk"]:checked+.kmp-kes-card {
            border-color: #475569;
            background: #f1f5f9;
            color: #0f172a;
        }

        #modalKriteriaMasukPicu .kmp-kes-radio[value="Tidak Indikasi Masuk"]:checked+.kmp-kes-card .kmp-kes-dot {
            border-color: #475569;
        }

        #modalKriteriaMasukPicu .kmp-kes-radio[value="Tidak Indikasi Masuk"]:checked+.kmp-kes-card .kmp-kes-dot::after {
            background: #475569;
        }

        #modalKriteriaMasukPicu .select2-container--default .select2-selection--single {
            height: 34px;
            border-color: #ced4da;
            border-radius: 6px;
            display: flex;
            align-items: center;
        }

        #modalKriteriaMasukPicu .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 32px;
            font-size: 12.5px;
        }

        #modalKriteriaMasukPicu .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 32px;
        }

        #modalKriteriaMasukPicu .kmp-cppt-picker {
            border: 1px solid #bae6fd;
            background: #f0f9ff;
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 8px;
        }

        #modalKriteriaMasukPicu .kmp-cppt-list {
            max-height: 210px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        #modalKriteriaMasukPicu .kmp-cppt-option {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 8px 10px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.14s ease;
        }

        #modalKriteriaMasukPicu .kmp-cppt-option:hover {
            border-color: #0284c7;
            background: #f8fafc;
        }

        #modalKriteriaMasukPicu .kmp-cppt-option.is-selected {
            border-color: #0284c7;
            background: #e0f2fe;
        }
    </style>
@endpush

<div class="modal fade" id="modalKriteriaMasukPicu" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-fullscreen-lg-down">
        <div class="modal-content">
            <!-- Header Modal -->
            <div class="kmp-header">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div class="rounded-3 bg-white bg-opacity-10 p-2 d-flex align-items-center justify-content-center"
                        style="width:40px;height:40px;">
                        <i class="bi bi-heart-pulse-fill fs-5 text-white"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h5 class="mb-0 fw-bold" style="font-size:15.5px;">
                                KRITERIA PASIEN MASUK PICU
                            </h5>
                            <span class="kmp-unit-pill">PICU</span>
                            <span class="badge bg-light text-dark font-monospace" style="font-size:10.5px;">RM
                                4P2</span>
                        </div>
                        <small class="text-white-50" id="kmp_header_subinfo" style="font-size:11.5px;">
                            Memuat data pasien...
                        </small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    @if ($kmpCanAudit)
                        <button type="button" class="btn btn-outline-light btn-sm fw-semibold"
                            onclick="kmpBukaAuditLog()" title="Riwayat Audit Perubahan Data PICU">
                            <i class="bi bi-shield-check me-1"></i> Log Audit
                        </button>
                    @endif
                    <button type="button" class="btn btn-light btn-sm fw-bold text-dark" id="kmp_btn_cetak"
                        onclick="kmpCetakPdf()" disabled title="Simpan formulir terlebih dahulu untuk mencetak dokumen">
                        <i class="bi bi-printer-fill me-1 text-primary"></i> Cetak Dokumen
                    </button>
                    <button type="button" class="btn btn-success btn-sm fw-bold px-3 shadow-sm" id="kmp_btn_simpan_top"
                        onclick="kmpSimpanData()">
                        <i class="bi bi-save2-fill me-1"></i> Simpan
                    </button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <!-- Body Modal -->
            <div class="modal-body p-3">
                <form id="kmp_form" onsubmit="return false;">
                    <input type="hidden" id="kmp_id" name="id" value="">
                    <input type="hidden" id="kmp_no_rawat" name="no_rawat" value="">
                    <input type="hidden" id="kmp_usia_saat_masuk" name="usia_saat_masuk" value="">

                    <!-- Toolbar Riwayat & Aksi Cepat -->
                    <div class="kmp-card">
                        <div
                            class="p-2 px-3 d-flex align-items-center justify-content-between flex-wrap gap-2 bg-white">
                            <div class="d-flex align-items-center gap-2 flex-wrap flex-grow-1">
                                <span class="badge bg-info bg-opacity-10 text-primary fw-bold" style="font-size:11px;">
                                    <i class="bi bi-clock-history me-1"></i> Riwayat Pengajuan PICU
                                </span>
                                <select id="kmp_riwayat_select" class="form-select form-select-sm"
                                    style="max-width:360px;" onchange="kmpPilihRiwayat(this.value)">
                                    <option value="">-- Pengajuan Baru --</option>
                                </select>
                                <button type="button" class="btn btn-outline-primary btn-sm fw-semibold"
                                    onclick="kmpModeBaru()">
                                    <i class="bi bi-plus-circle me-1"></i> Baru
                                </button>
                                <button type="button" class="btn btn-primary btn-sm fw-semibold" id="kmp_btn_cetak_bar"
                                    onclick="kmpCetakPdf()" disabled
                                    title="Simpan formulir terlebih dahulu untuk mencetak dokumen">
                                    <i class="bi bi-printer-fill me-1"></i> Cetak RM 4P2
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-sm fw-semibold d-none"
                                    id="kmp_btn_hapus" onclick="kmpHapusData()">
                                    <i class="bi bi-trash me-1"></i> Hapus
                                </button>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border d-none"
                                    id="kmp_hapus_locked_badge" style="font-size:10.5px;">
                                    <i class="bi bi-lock-fill me-1"></i><span id="kmp_hapus_locked_text">Hanya pengisi
                                        yang dapat menghapus</span>
                                </span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-outline-secondary btn-sm fw-semibold"
                                    onclick="kmpTarikDataAwal(true)"
                                    title="Tarik ulang Kondisi Pasien dari CPPT terakhir & Diagnosis Medis dari Pemeriksaan/Asesmen">
                                    <i class="bi bi-arrow-repeat me-1"></i> Tarik CPPT &amp; Asesmen
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Identitas Pasien -->
                    <div class="kmp-card">
                        <div class="kmp-card-hdr">
                            <h6 class="kmp-card-title">
                                <i class="bi bi-person-vcard-fill text-primary me-1"></i> Identitas Pasien
                            </h6>
                            <span class="badge bg-info bg-opacity-10 text-info-emphasis border border-info-subtle"
                                style="font-size:11px;">
                                Unit Intensif: PICU (Pediatric Intensive Care Unit)
                            </span>
                        </div>
                        <div class="p-3">
                            <div class="kmp-patient-grid">
                                <div>
                                    <span class="kmp-meta-lbl">No. Rekam Medis</span>
                                    <span class="kmp-meta-val font-monospace" id="kmp_info_no_rm">-</span>
                                </div>
                                <div>
                                    <span class="kmp-meta-lbl">Nama Pasien</span>
                                    <span class="kmp-meta-val" id="kmp_info_nama">-</span>
                                </div>
                                <div>
                                    <span class="kmp-meta-lbl">Tgl. Lahir &amp; Usia</span>
                                    <span class="kmp-meta-val">
                                        <span id="kmp_info_tgl_lahir">-</span>
                                        <span class="badge bg-info text-dark ms-1" id="kmp_info_usia">-</span>
                                    </span>
                                </div>
                                <div>
                                    <span class="kmp-meta-lbl">Jenis Kelamin</span>
                                    <span class="kmp-meta-val" id="kmp_info_jk">-</span>
                                </div>
                                <div>
                                    <span class="kmp-meta-lbl">No. Rawat</span>
                                    <span class="kmp-meta-val font-monospace" id="kmp_info_no_rawat">-</span>
                                </div>
                                <div>
                                    <span class="kmp-meta-lbl">Ruang / Poli Asal</span>
                                    <span class="kmp-meta-val" id="kmp_info_ruang_asal">-</span>
                                </div>
                                <div class="kmp-col-alamat">
                                    <span class="kmp-meta-lbl">Alamat</span>
                                    <span class="kmp-meta-val fw-normal" id="kmp_info_alamat">-</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 1: PENGAJUAN MASUK RUANG PICU -->
                    <div class="kmp-card">
                        <div class="kmp-card-hdr">
                            <h6 class="kmp-card-title">
                                <i class="bi bi-file-medical-fill text-info me-1"></i>
                                Pengajuan Masuk Ruang PICU
                            </h6>
                            <button type="button" class="btn btn-outline-primary btn-sm fw-semibold"
                                id="kmp_btn_toggle_cppt" onclick="kmpToggleCpptPicker()">
                                <i class="bi bi-journal-medical me-1"></i>Pilih dari CPPT
                                <span class="badge bg-primary ms-1" id="kmp_cppt_count_badge">0</span>
                            </button>
                        </div>
                        <div class="p-3">
                            <div class="row g-3">
                                <div class="col-md-7">
                                    <div
                                        class="d-flex align-items-center justify-content-between gap-2 mb-1 flex-wrap">
                                        <label for="kmp_kondisi_pasien" class="form-label fw-bold small mb-0">
                                            Bersama ini kami hadapkan pasien dengan kondisi:
                                        </label>
                                        <span class="badge bg-info bg-opacity-10 text-primary border d-none"
                                            id="kmp_sumber_kondisi_badge" style="font-size:10px;"></span>
                                    </div>
                                    <div class="kmp-cppt-picker d-none" id="kmp_cppt_picker_box">
                                        <div
                                            class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-1">
                                            <span class="fw-bold small text-primary">
                                                <i class="bi bi-ui-radios me-1"></i>
                                                Pilih Item Pemeriksaan CPPT untuk Ditarik:
                                            </span>
                                            <button type="button"
                                                class="btn btn-sm btn-link text-muted p-0 text-decoration-none"
                                                style="font-size:11px;" onclick="kmpToggleCpptPicker(false)">
                                                <i class="bi bi-x-lg"></i> Tutup
                                            </button>
                                        </div>
                                        <div class="kmp-cppt-list" id="kmp_cppt_list">
                                            <div class="small text-muted fst-italic py-2 text-center">
                                                Belum ada data pemeriksaan CPPT pada pasien ini.
                                            </div>
                                        </div>
                                    </div>
                                    <textarea id="kmp_kondisi_pasien" name="kondisi_pasien" rows="4" class="form-control form-control-sm"
                                        placeholder="Default kosong — ketik kondisi pasien atau klik 'Pilih dari CPPT' untuk menarik dari item pemeriksaan..."></textarea>
                                </div>
                                <div class="col-md-5">
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                        <label for="kmp_diagnosis_medis" class="form-label fw-bold small mb-0">
                                            Diagnosis Medis:
                                        </label>
                                        <span class="badge bg-success bg-opacity-10 text-success border d-none"
                                            id="kmp_sumber_diagnosis_badge" style="font-size:10px;"></span>
                                    </div>
                                    <textarea id="kmp_diagnosis_medis" name="diagnosis_medis" rows="4" class="form-control form-control-sm"
                                        placeholder="Otomatis ditarik dari pemeriksaan / asesmen (dapat disunting)..."></textarea>
                                </div>
                            </div>

                            <div class="alert alert-light border mt-3 mb-3 py-2 px-3 small">
                                <i class="bi bi-info-circle-fill text-info me-1"></i>
                                <em>Mohon Penatalaksanaan selanjutnya dapat dilakukan di ruang
                                    <strong>PICU</strong>.</em>
                            </div>

                            <!-- Tanda Tangan Atas: Dokter Pengaju & Pengisi Permohonan -->
                            <div class="p-3 rounded-3 border bg-light">
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-2 col-6">
                                        <label for="kmp_tanggal"
                                            class="form-label small fw-semibold mb-1">Tanggal</label>
                                        <input type="date" id="kmp_tanggal" name="tanggal"
                                            class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
                                    </div>
                                    <div class="col-md-2 col-6">
                                        <label for="kmp_jam" class="form-label small fw-semibold mb-1">Jam
                                            (WIB)</label>
                                        <input type="time" id="kmp_jam" name="jam"
                                            class="form-control form-control-sm" value="{{ date('H:i') }}">
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <label for="kmp_kd_dokter_pengaju" class="form-label small fw-semibold mb-1">
                                            Dokter Pengaju (DPJP / Dokter Jaga) <span class="text-danger">*</span>
                                        </label>
                                        <select id="kmp_kd_dokter_pengaju" name="kd_dokter_pengaju"
                                            class="form-select form-select-sm" style="width:100%;">
                                            <option value="">-- Pilih Dokter Jaga / DPJP --</option>
                                            @foreach ($kmpDokterList as $dok)
                                                <option value="{{ $dok->kd_dokter }}">{{ $dok->nm_dokter }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <label for="kmp_pengisi_display" class="form-label small fw-semibold mb-1">
                                            <i class="bi bi-lock-fill text-secondary me-1"></i>Pengisi Permohonan
                                        </label>
                                        <input type="text" id="kmp_pengisi_display"
                                            class="form-control form-control-sm bg-white text-dark fw-semibold"
                                            value="{{ $kmpLoginNama ? $kmpLoginNama . ($kmpLoginNik ? ' (' . $kmpLoginNik . ')' : '') : '-' }}"
                                            readonly disabled
                                            title="Otomatis dari akun yang login dan tidak dapat diubah">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 2: PERSETUJUAN DOKTER PENANGGUNG JAWAB PICU (A. MAYOR & B. MINOR) -->
                    <div class="kmp-card">
                        <div class="kmp-card-hdr">
                            <h6 class="kmp-card-title">
                                <i class="bi bi-ui-checks text-success me-1"></i>
                                PERSETUJUAN DOKTER PENANGGUNG JAWAB PICU
                            </h6>
                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2"
                                style="font-size:11px;" onclick="kmpClearAllChecks()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Checklist
                            </button>
                        </div>
                        <div class="p-3">
                            <!-- Live Evaluator Banner (Aturan: >=1 Mayor ATAU >=3 Minor) -->
                            <div class="kmp-indikasi-banner is-not-met mb-3" id="kmp_indikasi_banner">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="badge bg-danger px-2 py-1" id="kmp_badge_mayor"
                                        style="font-size:11.5px;">
                                        Kriteria Mayor: 0
                                    </span>
                                    <span class="badge bg-primary px-2 py-1" id="kmp_badge_minor"
                                        style="font-size:11.5px;">
                                        Kriteria Minor: 0
                                    </span>
                                    <span class="small text-muted">
                                        &bull; Aturan RM 4P2: <strong>Indikasi masuk PICU jika memenuhi 1 Kriteria Mayor
                                            atau 3 Kriteria Minor</strong>
                                    </span>
                                </div>
                                <span class="badge bg-warning text-dark px-3 py-2" id="kmp_badge_indikasi_status"
                                    style="font-size:11.5px;">
                                    <i class="bi bi-exclamation-circle-fill me-1"></i> Belum Memenuhi Indikasi
                                </span>
                            </div>

                            <!-- A. KRITERIA MAYOR -->
                            <div class="kmp-group-box is-mayor mb-3">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div class="fw-bold text-danger" style="font-size:13px;">
                                        <i class="bi bi-exclamation-octagon-fill me-1"></i> A. KRITERIA MAYOR
                                    </div>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle"
                                        style="font-size:10.5px;">
                                        Minimal 1 item = Indikasi Masuk PICU
                                    </span>
                                </div>
                                <div class="row g-2">
                                    @foreach ($kmpCatalog['mayor'] as $item)
                                        <div class="col-md-6">
                                            <label class="kmp-check-item h-100"
                                                for="kmp_chk_{{ $item['kode_kriteria'] }}">
                                                <input type="checkbox" class="form-check-input kmp-chk-input"
                                                    id="kmp_chk_{{ $item['kode_kriteria'] }}" data-kelompok="MAYOR"
                                                    value="{{ $item['kode_kriteria'] }}"
                                                    onchange="kmpUpdateCheckState()">
                                                <span class="small text-dark fw-semibold"
                                                    style="font-size:12.5px;line-height:1.4;">
                                                    {{ $item['uraian_kriteria'] }}
                                                </span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- B. KRITERIA MINOR (4 Sub-kelompok resmi RM 4P2) -->
                            <div class="kmp-group-box is-minor">
                                <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-1">
                                    <div class="fw-bold text-primary" style="font-size:13px;">
                                        <i class="bi bi-list-check me-1"></i> B. KRITERIA MINOR
                                    </div>
                                    <span
                                        class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle"
                                        style="font-size:10.5px;">
                                        Minimal 3 item = Indikasi Masuk PICU
                                    </span>
                                </div>

                                <div class="row g-3">
                                    <!-- Kolom Kiri Minor: JALAN NAFAS, PERNAFASAN, SIRKULASI -->
                                    <div class="col-lg-6">
                                        <!-- JALAN NAFAS -->
                                        @if (!empty($kmpCatalog['minor_groups']['JALAN NAFAS']))
                                            <div class="mb-3">
                                                <div class="kmp-subgrp-hdr">
                                                    <span><i class="bi bi-lungs me-1"></i>Airway/Jalan Nafas</span>
                                                    <span
                                                        class="badge bg-white text-primary border">{{ count($kmpCatalog['minor_groups']['JALAN NAFAS']) }}</span>
                                                </div>
                                                @foreach ($kmpCatalog['minor_groups']['JALAN NAFAS'] as $item)
                                                    <label class="kmp-check-item"
                                                        for="kmp_chk_{{ $item['kode_kriteria'] }}">
                                                        <input type="checkbox" class="form-check-input kmp-chk-input"
                                                            id="kmp_chk_{{ $item['kode_kriteria'] }}"
                                                            data-kelompok="MINOR"
                                                            value="{{ $item['kode_kriteria'] }}"
                                                            onchange="kmpUpdateCheckState()">
                                                        <span class="small text-dark"
                                                            style="font-size:12.2px;line-height:1.38;">
                                                            {{ $item['uraian_kriteria'] }}
                                                        </span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        @endif

                                        <!-- PERNAFASAN -->
                                        @if (!empty($kmpCatalog['minor_groups']['PERNAFASAN']))
                                            <div class="mb-3">
                                                <div class="kmp-subgrp-hdr">
                                                    <span><i class="bi bi-wind me-1"></i> Breath/Pernafasan</span>
                                                    <span
                                                        class="badge bg-white text-primary border">{{ count($kmpCatalog['minor_groups']['PERNAFASAN']) }}</span>
                                                </div>
                                                @foreach ($kmpCatalog['minor_groups']['PERNAFASAN'] as $item)
                                                    <label class="kmp-check-item"
                                                        for="kmp_chk_{{ $item['kode_kriteria'] }}">
                                                        <input type="checkbox" class="form-check-input kmp-chk-input"
                                                            id="kmp_chk_{{ $item['kode_kriteria'] }}"
                                                            data-kelompok="MINOR"
                                                            value="{{ $item['kode_kriteria'] }}"
                                                            onchange="kmpUpdateCheckState()">
                                                        <span class="small text-dark"
                                                            style="font-size:12.2px;line-height:1.38;">
                                                            {{ $item['uraian_kriteria'] }}
                                                        </span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        @endif

                                        <!-- SIRKULASI -->
                                        @if (!empty($kmpCatalog['minor_groups']['SIRKULASI']))
                                            <div>
                                                <div class="kmp-subgrp-hdr">
                                                    <span><i
                                                            class="bi bi-activity me-1"></i>Circulation/Sirkulasi</span>
                                                    <span
                                                        class="badge bg-white text-primary border">{{ count($kmpCatalog['minor_groups']['SIRKULASI']) }}</span>
                                                </div>
                                                @foreach ($kmpCatalog['minor_groups']['SIRKULASI'] as $item)
                                                    <label class="kmp-check-item"
                                                        for="kmp_chk_{{ $item['kode_kriteria'] }}">
                                                        <input type="checkbox" class="form-check-input kmp-chk-input"
                                                            id="kmp_chk_{{ $item['kode_kriteria'] }}"
                                                            data-kelompok="MINOR"
                                                            value="{{ $item['kode_kriteria'] }}"
                                                            onchange="kmpUpdateCheckState()">
                                                        <div class="small text-dark"
                                                            style="font-size:12.2px;line-height:1.38;">
                                                            <div>{{ $item['uraian_kriteria'] }}</div>
                                                            @if ($item['kode_kriteria'] === 'picu_minor_sirk_nadi')
                                                                <table class="kmp-ref-table">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Usia</th>
                                                                            <th>Nadi (kali/menit)</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <tr>
                                                                            <td>1 bulan - 8 tahun</td>
                                                                            <td>&gt;180</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <td>&gt;8 tahun</td>
                                                                            <td>&gt;160</td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                                <div class="text-muted"
                                                                    style="font-size:11px;line-height:1.35;">
                                                                    Disertai <em>capillary refill time</em> &gt;3 detik,
                                                                    produksi urine &lt;0,5 ml/KgBB/jam, tekanan darah
                                                                    sistolik &lt; persentil 5 sesuai usia atau &lt; 2
                                                                    SD.
                                                                </div>
                                                            @elseif (!empty($item['keterangan_tambahan']))
                                                                <div class="text-muted mt-1" style="font-size:11px;">
                                                                    {{ $item['keterangan_tambahan'] }}
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </label>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Kolom Kanan Minor: KRITERIA LAIN -->
                                    <div class="col-lg-6">
                                        @if (!empty($kmpCatalog['minor_groups']['KRITERIA LAIN']))
                                            <div>
                                                <div class="kmp-subgrp-hdr">
                                                    <span><i class="bi bi-clipboard2-pulse me-1"></i> Kriteria
                                                        Lain</span>
                                                    <span
                                                        class="badge bg-white text-primary border">{{ count($kmpCatalog['minor_groups']['KRITERIA LAIN']) }}</span>
                                                </div>
                                                @foreach ($kmpCatalog['minor_groups']['KRITERIA LAIN'] as $item)
                                                    <label class="kmp-check-item"
                                                        for="kmp_chk_{{ $item['kode_kriteria'] }}">
                                                        <input type="checkbox" class="form-check-input kmp-chk-input"
                                                            id="kmp_chk_{{ $item['kode_kriteria'] }}"
                                                            data-kelompok="MINOR"
                                                            value="{{ $item['kode_kriteria'] }}"
                                                            onchange="kmpUpdateCheckState()">
                                                        <div class="small text-dark"
                                                            style="font-size:12.2px;line-height:1.38;">
                                                            <div>
                                                                {{ $item['uraian_kriteria'] }}@if ($item['kode_kriteria'] === 'picu_minor_lain_elektrolit')
                                                                    :
                                                                @endif
                                                            </div>
                                                            @if ($item['kode_kriteria'] === 'picu_minor_lain_elektrolit')
                                                                <ul class="mb-0 mt-1 ps-3 text-muted"
                                                                    style="font-size:11.2px;line-height:1.38;">
                                                                    <li>Hiperkalemia, Kalium darah &gt; 7 mmol/L</li>
                                                                    <li>Hipokalemia: Kalium darah &lt; 2 mmol/L</li>
                                                                    <li>Hipernatremia : natrium darah &gt;170 mmol/L
                                                                    </li>
                                                                    <li>Hiponatremia, kadar natrium darah &lt;110 mmol/L
                                                                    </li>
                                                                </ul>
                                                            @elseif (!empty($item['keterangan_tambahan']))
                                                                <div class="text-muted mt-1"
                                                                    style="font-size:11px;white-space:pre-line;">
                                                                    {{ $item['keterangan_tambahan'] }}
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </label>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-danger py-2 px-3 mt-2 mb-0 small d-none" id="kmp_err_checklist">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                Minimal pilih <strong>1 checklist kriteria (Mayor / Minor)</strong> sebelum menyimpan,
                                kecuali jika kesimpulan <strong>Tidak Indikasi Masuk</strong>.
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 3: KESIMPULAN PRIORITAS PASIEN MASUK, KETERANGAN & TTD DPJP INTENSIF -->
                    <div class="kmp-card mb-0">
                        <div class="kmp-card-hdr">
                            <h6 class="kmp-card-title">
                                <i class="bi bi-check2-circle text-primary me-1"></i>
                                Kesimpulan Prioritas Masuk, Keterangan &amp; Persetujuan DPJP Intensif
                            </h6>
                        </div>
                        <div class="p-3">
                            <!-- Kesimpulan Prioritas Pasien Masuk (5 opsi resmi RM 4P2) -->
                            <div class="mb-3">
                                <label class="form-label fw-bold small mb-2 d-block">
                                    Kesimpulan prioritas pasien masuk: <span class="text-danger">*</span>
                                </label>
                                <div class="kmp-kesimpulan-grid">
                                    @foreach ($kmpKesimpulanOptions as $idx => $opt)
                                        @php $optId = 'kmp_kes_' . $idx; @endphp
                                        <div>
                                            <input type="radio" class="kmp-kes-radio"
                                                name="kmp_kesimpulan_prioritas" id="{{ $optId }}"
                                                value="{{ $opt }}" {{ $idx === 0 ? 'checked' : '' }}
                                                onchange="kmpUpdateCheckState()">
                                            <label class="kmp-kes-card" for="{{ $optId }}">
                                                <span class="kmp-kes-dot"></span>
                                                <span>{{ $opt }}</span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Keterangan -->
                            <div class="mb-3">
                                <label for="kmp_keterangan" class="form-label fw-bold small mb-1">
                                    Keterangan <span class="text-muted fw-normal">(Catatan klinis / instruksi DPJP
                                        Intensif)</span>
                                </label>
                                <textarea id="kmp_keterangan" name="keterangan" rows="3" class="form-control form-control-sm"
                                    placeholder="Tuliskan keterangan klinis, keputusan masuk/observasi, instruksi awal, atau catatan khusus pasien..."></textarea>
                            </div>

                            <!-- Tanda Tangan Bawah: DPJP Intensif / PJ PICU (Default Dinamis) -->
                            <div class="p-3 rounded-3 border bg-light">
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-2 col-6">
                                        <label for="kmp_tanggal_persetujuan"
                                            class="form-label small fw-semibold mb-1">
                                            Tgl. Persetujuan
                                        </label>
                                        <input type="date" id="kmp_tanggal_persetujuan" name="tanggal_persetujuan"
                                            class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
                                    </div>
                                    <div class="col-md-2 col-6">
                                        <label for="kmp_jam_persetujuan" class="form-label small fw-semibold mb-1">
                                            Jam (WIB)
                                        </label>
                                        <input type="time" id="kmp_jam_persetujuan" name="jam_persetujuan"
                                            class="form-control form-control-sm" value="{{ date('H:i') }}">
                                    </div>
                                    <div class="col-md-5 col-12">
                                        <label for="kmp_kd_dokter_pj" class="form-label small fw-semibold mb-1">
                                            DPJP Intensif / Dokter PJ PICU <span class="text-danger">*</span>
                                        </label>
                                        <select id="kmp_kd_dokter_pj" name="kd_dokter_pj"
                                            class="form-select form-select-sm" style="width:100%;">
                                            <option value="">-- Pilih Dokter PJ PICU --</option>
                                            @foreach ($kmpDokterList as $dok)
                                                <option value="{{ $dok->kd_dokter }}">{{ $dok->nm_dokter }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 col-12">
                                        <button type="button"
                                            class="btn btn-outline-primary btn-sm w-100 fw-semibold"
                                            id="kmp_btn_set_default_pj" onclick="kmpSimpanDefaultPj()"
                                            title="Simpan dokter terpilih sebagai default PJ PICU (dinamis tersimpan di database)">
                                            <i class="bi bi-star-fill me-1 text-warning"></i>
                                            Jadikan Default PJ PICU
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Footer Modal -->
            <div
                class="modal-footer bg-white border-top py-2 px-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-muted" style="font-size:11px;">
                    <i class="bi bi-info-circle me-1"></i>
                    Indikasi masuk PICU: <strong>1 Kriteria Mayor atau 3 Kriteria Minor</strong>
                </small>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-light border btn-sm px-3" data-bs-dismiss="modal">
                        Tutup
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm fw-bold" id="kmp_btn_cetak_footer"
                        onclick="kmpCetakPdf()" disabled
                        title="Simpan formulir terlebih dahulu untuk mencetak dokumen">
                        <i class="bi bi-printer-fill me-1"></i> Cetak Dokumen RM 4P2
                    </button>
                    <button type="button" class="btn btn-success btn-sm fw-bold px-4" id="kmp_btn_simpan_footer"
                        onclick="kmpSimpanData()">
                        <i class="bi bi-save2-fill me-1"></i> Simpan Formulir
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('script')
    <script>
        (function(window, $) {
            'use strict';

            const kmpState = {
                noRawat: '',
                records: [],
                pasien: null,
                prefill: null,
                currentUser: {
                    nik: @json($kmpLoginNik),
                    nama: @json($kmpLoginNama),
                },
                defaultPj: {
                    kd_dokter: '',
                    nm_dokter: 'dr. Sutrisno',
                },
                select2Ready: false,
            };

            function kmpFormatUserLabel(nama, nik) {
                const n = String(nama || '').trim();
                const k = String(nik || '').trim();
                if (n && k) return `${n} (${k})`;
                return n || k || '-';
            }

            function kmpSetPengisiDisplay(nama, nik) {
                $('#kmp_pengisi_display').val(kmpFormatUserLabel(nama, nik));
            }

            function kmpSyncYthPjLabel() {
                const selectedText = $('#kmp_kd_dokter_pj option:selected').text() || '';
                const val = $('#kmp_kd_dokter_pj').val() || '';
                $('#kmp_yth_dokter_pj').text(val ? selectedText : (kmpState.defaultPj?.nm_dokter || '-'));
            }

            function kmpInitSelect2() {
                if (kmpState.select2Ready || !$.fn.select2) return;
                const $modal = $('#modalKriteriaMasukPicu');
                $('#kmp_kd_dokter_pengaju').select2({
                    dropdownParent: $modal,
                    width: '100%',
                    placeholder: '-- Pilih Dokter Jaga / DPJP --',
                    allowClear: true,
                });
                $('#kmp_kd_dokter_pj').select2({
                    dropdownParent: $modal,
                    width: '100%',
                    placeholder: '-- Pilih Dokter PJ PICU --',
                    allowClear: true,
                }).on('change', function() {
                    kmpSyncYthPjLabel();
                });
                kmpState.select2Ready = true;
            }

            function kmpFormatTanggalId(ymd) {
                if (!ymd || String(ymd).startsWith('0000')) return '-';
                const parts = String(ymd).slice(0, 10).split('-');
                if (parts.length !== 3) return ymd;
                return `${parts[2]}-${parts[1]}-${parts[0]}`;
            }

            function kmpSetSelectVal(selector, val) {
                const $el = $(selector);
                if (val && $el.find(`option[value="${String(val).replace(/"/g, '\\"')}"]`).length === 0) {
                    $el.append(new Option(val, val, true, true));
                }
                $el.val(val || '').trigger('change');
            }

            function kmpEscapeHtml(str) {
                return String(str || '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function kmpRenderCpptPicker(list) {
                kmpState.cpptList = Array.isArray(list) ? list : [];
                $('#kmp_cppt_count_badge').text(kmpState.cpptList.length);

                const $list = $('#kmp_cppt_list');
                $list.empty();

                if (kmpState.cpptList.length === 0) {
                    $list.html(
                        '<div class="small text-muted fst-italic py-2 text-center">Belum ada data pemeriksaan CPPT pada pasien ini.</div>'
                        );
                    return;
                }

                kmpState.cpptList.forEach(function(item, idx) {
                    const radioId = `kmp_cppt_radio_${idx}`;
                    const $row = $(`
                        <label class="kmp-cppt-option" for="${radioId}">
                            <input type="radio" class="form-check-input mt-1 flex-shrink-0" name="kmp_cppt_kondisi_choice"
                                id="${radioId}" value="${idx}">
                            <div class="flex-grow-1" style="min-width:0;">
                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1" style="font-size:11px;">
                                    <span class="badge bg-primary bg-opacity-10 text-primary">${kmpEscapeHtml(item.sumber)}</span>
                                    <strong class="text-dark font-monospace">${kmpEscapeHtml(item.tgl_label)}</strong>
                                    <span class="text-muted">&bull; ${kmpEscapeHtml(item.petugas_nama)}</span>
                                </div>
                                <div class="small text-dark" style="white-space:pre-line;font-size:11.5px;">${kmpEscapeHtml(item.teks_kondisi)}</div>
                            </div>
                        </label>
                    `);

                    $row.find('input[type="radio"]').on('change', function() {
                        $('#kmp_cppt_list .kmp-cppt-option').removeClass('is-selected');
                        $row.addClass('is-selected');
                        $('#kmp_kondisi_pasien').val(item.teks_kondisi || '');
                        const srcTxt = `${item.sumber || 'CPPT'} (${item.tgl_label || ''})`;
                        $('#kmp_sumber_kondisi_badge').removeClass('d-none').text(`Sumber: ${srcTxt}`);
                    });

                    $list.append($row);
                });
            }

            function kmpToggleCpptPicker(forceState) {
                const $box = $('#kmp_cppt_picker_box');
                if (typeof forceState === 'boolean') {
                    $box.toggleClass('d-none', !forceState);
                } else {
                    $box.toggleClass('d-none');
                }
            }

            function kmpResetModal() {
                kmpState.noRawat = '';
                kmpState.records = [];
                kmpState.pasien = null;
                kmpState.prefill = null;
                kmpState.cpptList = [];
                $('#kmp_cppt_picker_box').addClass('d-none');
                $('#kmp_cppt_count_badge').text('0');
                $('#kmp_cppt_list').empty();

                $('#kmp_id').val('');
                $('#kmp_no_rawat').val('');
                $('#kmp_usia_saat_masuk').val('');

                $('#kmp_riwayat_select').empty().append('<option value="">-- Pengajuan Baru --</option>').val('');
                $('#kmp_info_no_rm, #kmp_info_nama, #kmp_info_tgl_lahir, #kmp_info_usia, #kmp_info_jk, #kmp_info_no_rawat, #kmp_info_ruang_asal, #kmp_info_alamat')
                    .text('-');
                $('#kmp_header_subinfo').text('Memuat data pasien...');

                $('#kmp_sumber_kondisi_badge, #kmp_sumber_diagnosis_badge').addClass('d-none').text('');
                $('#kmp_kondisi_pasien, #kmp_diagnosis_medis, #kmp_keterangan').val('');

                const nowDate = '{{ date('Y-m-d') }}';
                const nowTime = '{{ date('H:i') }}';
                $('#kmp_tanggal, #kmp_tanggal_persetujuan').val(nowDate);
                $('#kmp_jam, #kmp_jam_persetujuan').val(nowTime);

                $('#kmp_kd_dokter_pengaju').val('').trigger('change');
                $('#kmp_kd_dokter_pj').val('').trigger('change');

                $('#modalKriteriaMasukPicu .kmp-chk-input').prop('checked', false);
                $('#modalKriteriaMasukPicu .kmp-kes-radio').first().prop('checked', true);
                $('#kmp_err_checklist').addClass('d-none');

                kmpUpdateCheckState();
                kmpSetPengisiDisplay(kmpState.currentUser.nama, kmpState.currentUser.nik);
                kmpSyncYthPjLabel();
                kmpToggleActionButtons(null);

                $('#modalKriteriaMasukPicu .modal-body').scrollTop(0);
            }

            function kmpClearAllChecks() {
                $('#modalKriteriaMasukPicu .kmp-chk-input').prop('checked', false);
                kmpUpdateCheckState();
            }

            function kmpGetCheckedSummary() {
                const selected = [];
                let mayorCount = 0;
                let minorCount = 0;

                $('#modalKriteriaMasukPicu .kmp-chk-input:checked').each(function() {
                    selected.push($(this).val());
                    if ($(this).data('kelompok') === 'MAYOR') {
                        mayorCount++;
                    } else {
                        minorCount++;
                    }
                });

                return {
                    selected: selected,
                    mayorCount: mayorCount,
                    minorCount: minorCount,
                    memenuhiIndikasi: mayorCount >= 1 || minorCount >= 3,
                };
            }

            function kmpUpdateCheckState() {
                $('#modalKriteriaMasukPicu .kmp-chk-input').each(function() {
                    const $lbl = $(this).closest('.kmp-check-item');
                    const isMayor = $(this).data('kelompok') === 'MAYOR';
                    $lbl.toggleClass('is-mayor-checked', this.checked && isMayor);
                    $lbl.toggleClass('is-checked', this.checked && !isMayor);
                });

                const summary = kmpGetCheckedSummary();
                $('#kmp_badge_mayor').text(`Kriteria Mayor: ${summary.mayorCount}`);
                $('#kmp_badge_minor').text(`Kriteria Minor: ${summary.minorCount}`);

                const $banner = $('#kmp_indikasi_banner');
                const $status = $('#kmp_badge_indikasi_status');
                if (summary.memenuhiIndikasi) {
                    $banner.removeClass('is-not-met').addClass('is-met');
                    $status
                        .removeClass('bg-warning text-dark')
                        .addClass('bg-success text-white')
                        .html('<i class="bi bi-check-circle-fill me-1"></i> MEMENUHI INDIKASI MASUK PICU');
                } else {
                    $banner.removeClass('is-met').addClass('is-not-met');
                    $status
                        .removeClass('bg-success text-white')
                        .addClass('bg-warning text-dark')
                        .html('<i class="bi bi-exclamation-circle-fill me-1"></i> Belum Memenuhi Indikasi');
                }

                const kesimpulan = $('input[name="kmp_kesimpulan_prioritas"]:checked').val() || '';
                if (summary.selected.length > 0 || kesimpulan === 'Tidak Indikasi Masuk') {
                    $('#kmp_err_checklist').addClass('d-none');
                }
            }

            function kmpToggleActionButtons(rec) {
                const hasRecord = !!(rec && rec.id);
                const $printBtns = $('#kmp_btn_cetak, #kmp_btn_cetak_bar, #kmp_btn_cetak_footer');
                $printBtns.prop('disabled', !hasRecord)
                    .attr('title', hasRecord ?
                        'Cetak dokumen Checklist Pasien Masuk PICU (RM 4P2)' :
                        'Simpan formulir terlebih dahulu untuk mencetak dokumen');

                if (!hasRecord) {
                    $('#kmp_btn_hapus').addClass('d-none');
                    $('#kmp_hapus_locked_badge').addClass('d-none');
                    return;
                }

                const ownerNik = String(rec.nip_petugas || '').trim();
                const ownerNama = String(rec.nm_petugas || rec.petugas?.nama || ownerNik || 'pengisi awal').trim();
                const canDelete = kmpState.currentUser.nik !== '' && ownerNik !== '' && ownerNik === kmpState
                    .currentUser.nik;

                $('#kmp_btn_hapus').toggleClass('d-none', !canDelete);
                $('#kmp_hapus_locked_badge').toggleClass('d-none', canDelete);
                if (!canDelete) {
                    $('#kmp_hapus_locked_text').text(`Hapus khusus pengisi: ${ownerNama}`);
                }
            }

            function kmpRenderPatientInfo(pasien) {
                if (!pasien) return;
                $('#kmp_info_no_rm').text(pasien.no_rkm_medis || '-');
                $('#kmp_info_nama').text(pasien.nm_pasien || '-');
                $('#kmp_info_tgl_lahir').text(kmpFormatTanggalId(pasien.tgl_lahir));
                $('#kmp_info_usia').text(pasien.usia_label || '-');
                $('#kmp_info_jk').text(pasien.jk === 'L' ? 'Laki-laki (L)' : (pasien.jk === 'P' ? 'Perempuan (P)' :
                    '-'));
                $('#kmp_info_no_rawat').text(pasien.no_rawat || kmpState.noRawat);
                $('#kmp_info_ruang_asal').text(pasien.ruang_asal || '-');
                $('#kmp_info_alamat').text(pasien.alamat || '-');
                $('#kmp_usia_saat_masuk').val(pasien.usia_label || '');
                $('#kmp_header_subinfo').text(
                    `${pasien.nm_pasien || '-'} • RM: ${pasien.no_rkm_medis || '-'} • Usia: ${pasien.usia_label || '-'} • No. Rawat: ${pasien.no_rawat || kmpState.noRawat}`
                );
            }

            function kmpPopulateRiwayatSelect(records, activeId) {
                const $sel = $('#kmp_riwayat_select');
                $sel.empty().append('<option value="">-- Pengajuan Baru --</option>');
                (records || []).forEach(function(rec, idx) {
                    const tgl = kmpFormatTanggalId(rec.tanggal);
                    const jam = rec.jam ? String(rec.jam).slice(0, 5) : '';
                    const pengisi = rec.nm_petugas || rec.petugas?.nama || rec.nip_petugas || '-';
                    const mayor = rec.jumlah_mayor ?? 0;
                    const minor = rec.jumlah_minor ?? 0;
                    const label =
                        `#${records.length - idx} • ${rec.kesimpulan_prioritas || '-'} (M:${mayor}/m:${minor}) • ${tgl} ${jam} • ${pengisi}`;
                    $sel.append(new Option(label, rec.id));
                });
                $sel.val(activeId ? String(activeId) : '');
            }

            function kmpFillFormFromRecord(rec) {
                if (!rec) {
                    kmpModeBaru();
                    return;
                }
                $('#kmp_id').val(rec.id || '');
                $('#kmp_no_rawat').val(rec.no_rawat || kmpState.noRawat);
                $('#kmp_usia_saat_masuk').val(rec.usia_saat_masuk || (kmpState.pasien?.usia_label || ''));

                $('#kmp_tanggal').val(rec.tanggal ? String(rec.tanggal).slice(0, 10) : '{{ date('Y-m-d') }}');
                $('#kmp_jam').val(rec.jam ? String(rec.jam).slice(0, 5) : '{{ date('H:i') }}');
                $('#kmp_kondisi_pasien').val(rec.kondisi_pasien || '');
                $('#kmp_diagnosis_medis').val(rec.diagnosis_medis || '');
                kmpSetSelectVal('#kmp_kd_dokter_pengaju', rec.kd_dokter_pengaju || '');

                $('#modalKriteriaMasukPicu .kmp-chk-input').prop('checked', false);
                const chosen = Array.isArray(rec.kriteria_dipilih) ? rec.kriteria_dipilih : [];
                chosen.forEach(function(key) {
                    $(`#kmp_chk_${key}`).prop('checked', true);
                });

                const kesimpulan = rec.kesimpulan_prioritas || 'Prioritas 1';
                const $targetRadio = $(
                    `#modalKriteriaMasukPicu .kmp-kes-radio[value="${String(kesimpulan).replace(/"/g, '\\"')}"]`);
                if ($targetRadio.length) {
                    $targetRadio.prop('checked', true);
                } else {
                    $('#modalKriteriaMasukPicu .kmp-kes-radio').first().prop('checked', true);
                }
                kmpUpdateCheckState();

                $('#kmp_keterangan').val(rec.keterangan || '');
                $('#kmp_tanggal_persetujuan').val(rec.tanggal_persetujuan ? String(rec.tanggal_persetujuan).slice(0,
                    10) : (rec.tanggal || '{{ date('Y-m-d') }}'));
                $('#kmp_jam_persetujuan').val(rec.jam_persetujuan ? String(rec.jam_persetujuan).slice(0, 5) : (rec.jam ?
                    String(rec.jam).slice(0, 5) : '{{ date('H:i') }}'));
                kmpSetSelectVal('#kmp_kd_dokter_pj', rec.kd_dokter_pj || '');
                kmpSyncYthPjLabel();

                const pengisiNama = rec.nm_petugas || rec.petugas?.nama || '';
                const pengisiNik = rec.nip_petugas || '';
                kmpSetPengisiDisplay(pengisiNama || kmpState.currentUser.nama, pengisiNik || kmpState.currentUser.nik);

                kmpToggleActionButtons(rec);
            }

            function kmpModeBaru() {
                const pre = kmpState.prefill || {};

                $('#kmp_id').val('');
                $('#kmp_riwayat_select').val('');
                $('#kmp_no_rawat').val(kmpState.noRawat);
                $('#kmp_usia_saat_masuk').val(pre.usia_saat_masuk || kmpState.pasien?.usia_label || '');

                $('#kmp_tanggal').val(pre.tanggal || '{{ date('Y-m-d') }}');
                $('#kmp_jam').val(pre.jam || '{{ date('H:i') }}');
                $('#kmp_kondisi_pasien').val('');
                $('#kmp_sumber_kondisi_badge').addClass('d-none').text('');
                $('#kmp_cppt_picker_box').addClass('d-none');
                $('#kmp_cppt_list input[type="radio"]').prop('checked', false);
                $('#kmp_cppt_list .kmp-cppt-option').removeClass('is-selected');
                $('#kmp_diagnosis_medis').val(pre.diagnosis_medis || '');
                kmpSetSelectVal('#kmp_kd_dokter_pengaju', pre.kd_dokter_pengaju || '');

                $('#modalKriteriaMasukPicu .kmp-chk-input').prop('checked', false);
                $('#modalKriteriaMasukPicu .kmp-kes-radio').first().prop('checked', true);
                kmpUpdateCheckState();

                $('#kmp_keterangan').val('');
                $('#kmp_tanggal_persetujuan').val(pre.tanggal || '{{ date('Y-m-d') }}');
                $('#kmp_jam_persetujuan').val(pre.jam || '{{ date('H:i') }}');

                if (kmpState.defaultPj?.kd_dokter) {
                    kmpSetSelectVal('#kmp_kd_dokter_pj', kmpState.defaultPj.kd_dokter);
                } else {
                    $('#kmp_kd_dokter_pj').val('').trigger('change');
                }
                kmpSyncYthPjLabel();

                kmpSetPengisiDisplay(kmpState.currentUser.nama, kmpState.currentUser.nik);
                kmpToggleActionButtons(null);
            }

            function kmpPilihRiwayat(id) {
                if (!id) {
                    kmpModeBaru();
                    return;
                }
                const found = kmpState.records.find(function(r) {
                    return String(r.id) === String(id);
                });
                if (found) {
                    kmpFillFormFromRecord(found);
                }
            }

            function kmpTarikDataAwal(overwriteFields) {
                if (!kmpState.noRawat) return $.Deferred().resolve().promise();
                return $.get("{{ route('kriteria-masuk-picu.tarik-data') }}", {
                    no_rawat: kmpState.noRawat,
                }).done(function(res) {
                    kmpState.pasien = res.pasien || null;
                    kmpState.prefill = res.prefill || null;
                    if (res.default_pj) {
                        kmpState.defaultPj = res.default_pj;
                    }
                    kmpRenderPatientInfo(kmpState.pasien);
                    kmpRenderCpptPicker(res.cppt_kondisi_list || []);

                    const srcDiag = res.prefill?.sumber_diagnosis || '';
                    $('#kmp_sumber_diagnosis_badge')
                        .toggleClass('d-none', !srcDiag)
                        .text(srcDiag ? `Sumber: ${srcDiag}` : '');

                    if (overwriteFields) {
                        $('#kmp_diagnosis_medis').val(res.prefill?.diagnosis_medis || '');
                        if (kmpState.cpptList.length > 0) {
                            kmpToggleCpptPicker(true);
                        }
                        Swal.fire({
                            icon: 'success',
                            title: 'Daftar CPPT & Asesmen Diperbarui',
                            text: kmpState.cpptList.length > 0 ?
                                'Silakan pilih item pemeriksaan CPPT yang ingin ditarik ke kondisi pasien.' :
                                'Diagnosis medis diperbarui. Belum ada data CPPT untuk pasien ini.',
                            timer: 1800,
                            showConfirmButton: false,
                        });
                    }
                });
            }

            function kmpLoadRiwayat(selectId) {
                return $.get("{{ route('kriteria-masuk-picu.get') }}", {
                    no_rawat: kmpState.noRawat,
                }).done(function(res) {
                    kmpState.records = Array.isArray(res) ? res : (res ? [res] : []);
                    if (selectId) {
                        const rec = kmpState.records.find(r => String(r.id) === String(selectId));
                        kmpPopulateRiwayatSelect(kmpState.records, rec ? rec.id : '');
                        if (rec) {
                            kmpFillFormFromRecord(rec);
                            return;
                        }
                    }
                    if (kmpState.records.length > 0) {
                        kmpPopulateRiwayatSelect(kmpState.records, kmpState.records[0].id);
                        kmpFillFormFromRecord(kmpState.records[0]);
                    } else {
                        kmpPopulateRiwayatSelect([], '');
                        kmpModeBaru();
                    }
                });
            }

            function showModalKriteriaMasukPicu(noRawat) {
                kmpInitSelect2();
                kmpResetModal();

                kmpState.noRawat = noRawat || '';
                $('#kmp_no_rawat').val(kmpState.noRawat);
                $('#kmp_header_subinfo').text('Memuat data pasien...');
                $('#modalKriteriaMasukPicu').modal('show');

                kmpTarikDataAwal(false).always(function() {
                    kmpLoadRiwayat();
                });
            }

            $(document).on('hidden.bs.modal', '#modalKriteriaMasukPicu', function() {
                kmpResetModal();
            });

            function kmpSimpanData() {
                const summary = kmpGetCheckedSummary();
                const kesimpulan = $('input[name="kmp_kesimpulan_prioritas"]:checked').val() || '';
                const kdPengaju = $('#kmp_kd_dokter_pengaju').val();
                const kdPj = $('#kmp_kd_dokter_pj').val();

                if (!kdPengaju) {
                    Swal.fire('Perhatian', 'Dokter pengaju (DPJP / Dokter Jaga) wajib dipilih.', 'warning');
                    return;
                }
                if (!kesimpulan) {
                    Swal.fire('Perhatian', 'Kesimpulan prioritas pasien masuk wajib dipilih.', 'warning');
                    return;
                }
                if (kesimpulan !== 'Tidak Indikasi Masuk' && summary.selected.length === 0) {
                    $('#kmp_err_checklist').removeClass('d-none');
                    Swal.fire(
                        'Checklist Belum Dipilih',
                        'Minimal pilih 1 checklist kriteria (Mayor / Minor) sebelum menyimpan, kecuali jika kesimpulan "Tidak Indikasi Masuk".',
                        'warning'
                    );
                    return;
                }
                if (!kdPj) {
                    Swal.fire('Perhatian', 'DPJP Intensif / Dokter Penanggung Jawab PICU wajib dipilih.', 'warning');
                    return;
                }

                const payload = {
                    _token: "{{ csrf_token() }}",
                    id: $('#kmp_id').val() || null,
                    no_rawat: $('#kmp_no_rawat').val(),
                    tanggal: $('#kmp_tanggal').val(),
                    jam: $('#kmp_jam').val(),
                    usia_saat_masuk: $('#kmp_usia_saat_masuk').val(),
                    kondisi_pasien: $('#kmp_kondisi_pasien').val(),
                    diagnosis_medis: $('#kmp_diagnosis_medis').val(),
                    kd_dokter_pengaju: kdPengaju,
                    kriteria_dipilih: summary.selected,
                    kesimpulan_prioritas: kesimpulan,
                    keterangan: $('#kmp_keterangan').val(),
                    tanggal_persetujuan: $('#kmp_tanggal_persetujuan').val(),
                    jam_persetujuan: $('#kmp_jam_persetujuan').val(),
                    kd_dokter_pj: kdPj,
                };

                const $btns = $('#kmp_btn_simpan_top, #kmp_btn_simpan_footer');
                $btns.prop('disabled', true);

                $.ajax({
                    url: "{{ route('kriteria-masuk-picu.simpan') }}",
                    type: 'POST',
                    data: payload,
                    success: function(res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Tersimpan!',
                            text: res.message || 'Checklist Pasien Masuk PICU berhasil disimpan.',
                            timer: 1600,
                            showConfirmButton: false,
                        });
                        const savedId = res.data?.id || '';
                        kmpLoadRiwayat(savedId);
                    },
                    error: function(xhr) {
                        let msg = xhr.responseJSON?.message || 'Gagal menyimpan data.';
                        if (xhr.responseJSON?.errors) {
                            const firstKey = Object.keys(xhr.responseJSON.errors)[0];
                            if (firstKey) msg = xhr.responseJSON.errors[firstKey][0];
                        }
                        Swal.fire('Gagal Menyimpan', msg, 'error');
                    },
                    complete: function() {
                        $btns.prop('disabled', false);
                    },
                });
            }

            function kmpSimpanDefaultPj() {
                const kdDokter = $('#kmp_kd_dokter_pj').val();
                const nmDokter = $('#kmp_kd_dokter_pj option:selected').text() || '';

                if (!kdDokter) {
                    Swal.fire('Perhatian', 'Pilih dokter PJ PICU terlebih dahulu sebelum menjadikannya default.',
                        'warning');
                    return;
                }

                Swal.fire({
                    title: 'Jadikan Default PJ PICU?',
                    text: `Dokter "${nmDokter}" akan otomatis terpilih sebagai PJ PICU untuk semua pengajuan baru berikutnya.`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Simpan Default',
                    cancelButtonText: 'Batal',
                }).then(function(result) {
                    if (!result.isConfirmed) return;

                    $.post("{{ route('kriteria-masuk-picu.setting-pj') }}", {
                        _token: "{{ csrf_token() }}",
                        kd_dokter: kdDokter,
                    }).done(function(res) {
                        kmpState.defaultPj = {
                            kd_dokter: res.data?.kd_dokter || kdDokter,
                            nm_dokter: res.data?.nm_dokter || nmDokter,
                            from_setting: true,
                        };
                        kmpSyncYthPjLabel();
                        Swal.fire({
                            icon: 'success',
                            title: 'Default PJ Diperbarui',
                            text: res.message || 'Default PJ PICU berhasil disimpan.',
                            timer: 1800,
                            showConfirmButton: false,
                        });
                    }).fail(function(xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message ||
                            'Gagal menyimpan pengaturan default PJ PICU.', 'error');
                    });
                });
            }

            function kmpHapusData() {
                const id = $('#kmp_id').val();
                if (!id) return;

                Swal.fire({
                    title: 'Hapus Formulir PICU?',
                    text: 'Data Checklist Pasien Masuk PICU ini akan dihapus permanen (tercatat di Audit Log).',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                }).then(function(result) {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: "{{ route('kriteria-masuk-picu.hapus') }}",
                        type: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}",
                            id: id,
                        },
                        success: function(res) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Terhapus',
                                text: res.message || 'Data berhasil dihapus.',
                                timer: 1400,
                                showConfirmButton: false,
                            });
                            kmpLoadRiwayat();
                        },
                        error: function(xhr) {
                            Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menghapus data.',
                                'error');
                        },
                    });
                });
            }

            function kmpCetakPdf() {
                const id = $('#kmp_id').val();
                if (!id) {
                    Swal.fire('Perhatian', 'Simpan data terlebih dahulu sebelum mencetak RM 4P2.', 'warning');
                    return;
                }
                const url = "{{ route('kriteria-masuk-picu.print') }}?id=" + encodeURIComponent(id);
                window.open(url, '_blank');
            }

            function kmpBukaAuditLog() {
                if (!window.ERM_CAN_ACCESS_AUDIT) {
                    Swal.fire('Akses Ditolak', 'Anda tidak memiliki hak akses untuk melihat Audit Log.', 'warning');
                    return;
                }
                if (typeof window.showAuditLog === 'function') {
                    window.showAuditLog({
                        no_rawat: kmpState.noRawat,
                        table: ['rsia_kriteria_masuk_picu', 'rsia_kriteria_masuk_picu_detail'],
                    }, {
                        no_rawat: kmpState.noRawat,
                        title: 'Log Audit Checklist Pasien Masuk PICU (RM 4P2)',
                    });
                } else {
                    Swal.fire('Info', 'Komponen Audit Log belum termuat di halaman ini.', 'info');
                }
            }

            // Export handlers to global scope
            window.showModalKriteriaMasukPicu = showModalKriteriaMasukPicu;
            window.kmpResetModal = kmpResetModal;
            window.kmpClearAllChecks = kmpClearAllChecks;
            window.kmpUpdateCheckState = kmpUpdateCheckState;
            window.kmpPilihRiwayat = kmpPilihRiwayat;
            window.kmpModeBaru = kmpModeBaru;
            window.kmpToggleCpptPicker = kmpToggleCpptPicker;
            window.kmpTarikDataAwal = kmpTarikDataAwal;
            window.kmpSimpanData = kmpSimpanData;
            window.kmpSimpanDefaultPj = kmpSimpanDefaultPj;
            window.kmpHapusData = kmpHapusData;
            window.kmpCetakPdf = kmpCetakPdf;
            window.kmpBukaAuditLog = kmpBukaAuditLog;
        })(window, jQuery);
    </script>
@endpush
