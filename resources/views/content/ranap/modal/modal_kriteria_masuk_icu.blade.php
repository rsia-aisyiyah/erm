@php
    $kmiDokterList = \App\Models\Dokter::where('status', '1')
        ->orderBy('nm_dokter', 'asc')
        ->get(['kd_dokter', 'nm_dokter']);
    $kmiCatalog = \App\Http\Controllers\RsiaKriteriaMasukIcuController::getPrioritasCatalog();
    $kmiPegawaiLogin = session()->get('pegawai');
    $kmiLoginNik = trim((string) ($kmiPegawaiLogin->nik ?? ''));
    $kmiLoginNama = trim((string) ($kmiPegawaiLogin->nama ?? ''));
@endphp

@push('style')
    <style>
        #modalKriteriaMasukIcu .modal-content {
            border: none;
            background: #f1f5f9;
            overflow: hidden;
        }

        #modalKriteriaMasukIcu .kmi-header {
            background: linear-gradient(135deg, #0f172a 0%, #1d4ed8 100%);
            color: #ffffff;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        #modalKriteriaMasukIcu .kmi-header .btn-close {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.16);
            filter: invert(1) grayscale(100%) brightness(200%);
            opacity: 0.92;
            margin: 0 !important;
        }

        #modalKriteriaMasukIcu .kmi-unit-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.4px;
        }

        #modalKriteriaMasukIcu .kmi-unit-pill.unit-nicu {
            background: #fef3c7;
            color: #92400e;
        }

        #modalKriteriaMasukIcu .kmi-unit-pill.unit-picu {
            background: #dbeafe;
            color: #1e40af;
        }

        #modalKriteriaMasukIcu .kmi-unit-pill.unit-icu {
            background: #fee2e2;
            color: #991b1b;
        }

        #modalKriteriaMasukIcu .kmi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            margin-bottom: 14px;
            overflow: hidden;
        }

        #modalKriteriaMasukIcu .kmi-card-hdr {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 9px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        #modalKriteriaMasukIcu .kmi-card-title {
            font-size: 12.5px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: 0.2px;
            margin: 0;
        }

        #modalKriteriaMasukIcu .kmi-patient-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px 16px;
            font-size: 12px;
        }

        #modalKriteriaMasukIcu .kmi-col-alamat {
            grid-column: span 2;
        }

        @media (max-width: 991.98px) {
            #modalKriteriaMasukIcu .kmi-patient-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            #modalKriteriaMasukIcu .kmi-col-alamat {
                grid-column: span 1;
            }
        }

        @media (max-width: 575.98px) {
            #modalKriteriaMasukIcu .kmi-patient-grid {
                grid-template-columns: 1fr;
            }
        }

        #modalKriteriaMasukIcu .kmi-meta-lbl {
            display: block;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #64748b;
            margin-bottom: 1px;
        }

        #modalKriteriaMasukIcu .kmi-meta-val {
            font-weight: 700;
            color: #0f172a;
        }

        /* Triage-style Priority Radio Cards (scalable untuk 3 atau lebih prioritas) */
        #modalKriteriaMasukIcu .kmi-prio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 10px;
        }

        #modalKriteriaMasukIcu .kmi-prio-radio {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        #modalKriteriaMasukIcu .kmi-prio-card {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding: 12px 14px;
            border-radius: 11px;
            border: 2px solid #cbd5e1;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.16s ease;
            user-select: none;
            position: relative;
        }

        #modalKriteriaMasukIcu .kmi-prio-card:hover {
            border-color: #94a3b8;
            background: #f8fafc;
        }

        #modalKriteriaMasukIcu .kmi-prio-dot {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 2px solid #94a3b8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.16s ease;
        }

        #modalKriteriaMasukIcu .kmi-prio-dot::after {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: transparent;
            transition: background 0.16s ease;
        }

        /* Active states per triage priority (dengan fallback umum untuk Prioritas 4+) */
        #modalKriteriaMasukIcu .kmi-prio-radio:checked+.kmi-prio-card {
            border-color: #0d9488;
            background: #f0fdfa;
            box-shadow: 0 4px 14px rgba(13, 148, 136, 0.16);
        }

        #modalKriteriaMasukIcu .kmi-prio-radio:checked+.kmi-prio-card .kmi-prio-dot {
            border-color: #0d9488;
        }

        #modalKriteriaMasukIcu .kmi-prio-radio:checked+.kmi-prio-card .kmi-prio-dot::after {
            background: #0d9488;
        }

        #modalKriteriaMasukIcu .kmi-prio-radio[value="1"]:checked+.kmi-prio-card {
            border-color: #dc2626;
            background: #fef2f2;
            box-shadow: 0 4px 14px rgba(220, 38, 38, 0.16);
        }

        #modalKriteriaMasukIcu .kmi-prio-radio[value="1"]:checked+.kmi-prio-card .kmi-prio-dot {
            border-color: #dc2626;
        }

        #modalKriteriaMasukIcu .kmi-prio-radio[value="1"]:checked+.kmi-prio-card .kmi-prio-dot::after {
            background: #dc2626;
        }

        #modalKriteriaMasukIcu .kmi-prio-radio[value="2"]:checked+.kmi-prio-card {
            border-color: #d97706;
            background: #fffbeb;
            box-shadow: 0 4px 14px rgba(217, 119, 6, 0.16);
        }

        #modalKriteriaMasukIcu .kmi-prio-radio[value="2"]:checked+.kmi-prio-card .kmi-prio-dot {
            border-color: #d97706;
        }

        #modalKriteriaMasukIcu .kmi-prio-radio[value="2"]:checked+.kmi-prio-card .kmi-prio-dot::after {
            background: #d97706;
        }

        #modalKriteriaMasukIcu .kmi-prio-radio[value="3"]:checked+.kmi-prio-card {
            border-color: #2563eb;
            background: #eff6ff;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.16);
        }

        #modalKriteriaMasukIcu .kmi-prio-radio[value="3"]:checked+.kmi-prio-card .kmi-prio-dot {
            border-color: #2563eb;
        }

        #modalKriteriaMasukIcu .kmi-prio-radio[value="3"]:checked+.kmi-prio-card .kmi-prio-dot::after {
            background: #2563eb;
        }

        /* Checklist items */
        #modalKriteriaMasukIcu .kmi-prio-panel {
            border-radius: 10px;
            padding: 14px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
        }

        #modalKriteriaMasukIcu .kmi-prio-panel.is-p1 {
            border-left: 5px solid #dc2626;
            background: #fff8f8;
        }

        #modalKriteriaMasukIcu .kmi-prio-panel.is-p2 {
            border-left: 5px solid #d97706;
            background: #fffdf5;
        }

        #modalKriteriaMasukIcu .kmi-prio-panel.is-p3 {
            border-left: 5px solid #2563eb;
            background: #f5f9ff;
        }

        #modalKriteriaMasukIcu .kmi-check-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.14s ease;
            margin-bottom: 7px;
        }

        #modalKriteriaMasukIcu .kmi-check-item:hover {
            border-color: #94a3b8;
            background: #f8fafc;
        }

        #modalKriteriaMasukIcu .kmi-check-item.is-checked {
            border-color: #16a34a;
            background: #f0fdf4;
        }

        #modalKriteriaMasukIcu .kmi-check-item input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-top: 1px;
            flex-shrink: 0;
            cursor: pointer;
        }

        #modalKriteriaMasukIcu .kmi-exception-box {
            background: #fffbeb;
            border: 1px dashed #f59e0b;
            border-radius: 9px;
            padding: 10px 13px;
            font-size: 12px;
            color: #78350f;
            line-height: 1.45;
        }

        #modalKriteriaMasukIcu .select2-container--default .select2-selection--single {
            height: 34px;
            border-color: #ced4da;
            border-radius: 6px;
            display: flex;
            align-items: center;
        }

        #modalKriteriaMasukIcu .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 32px;
            font-size: 12.5px;
        }

        #modalKriteriaMasukIcu .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 32px;
        }

        #modalKriteriaMasukIcu .kmi-cppt-picker {
            border: 1px solid #bae6fd;
            background: #f0f9ff;
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 8px;
        }

        #modalKriteriaMasukIcu .kmi-cppt-list {
            max-height: 210px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        #modalKriteriaMasukIcu .kmi-cppt-option {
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

        #modalKriteriaMasukIcu .kmi-cppt-option:hover {
            border-color: #0284c7;
            background: #f8fafc;
        }

        #modalKriteriaMasukIcu .kmi-cppt-option.is-selected {
            border-color: #0284c7;
            background: #e0f2fe;
        }
    </style>
@endpush

<div class="modal fade" id="modalKriteriaMasukIcu" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-fullscreen-lg-down">
        <div class="modal-content">
            <!-- Header Modal -->
            <div class="kmi-header">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div class="rounded-3 bg-white bg-opacity-10 p-2 d-flex align-items-center justify-content-center"
                        style="width:40px;height:40px;">
                        <i class="bi bi-hospital-fill fs-5 text-white"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h5 class="mb-0 fw-bold" id="kmi_modal_judul" style="font-size:15.5px;">
                                KRITERIA PASIEN MASUK ICU
                            </h5>
                            <span class="kmi-unit-pill unit-icu" id="kmi_header_unit_badge">ICU</span>
                            <span class="badge bg-light text-dark font-monospace" style="font-size:10.5px;">RM
                                4P1</span>
                        </div>
                        <small class="text-white-50" id="kmi_header_subinfo" style="font-size:11.5px;">
                            Memuat data pasien...
                        </small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    @if (\App\Models\RsiaErmMenu::canAccessAudit(session()->get('pegawai')))
                        <button type="button" class="btn btn-outline-light btn-sm fw-semibold"
                            onclick="kmiBukaAuditLog()" title="Riwayat Audit Perubahan Data">
                            <i class="bi bi-shield-check me-1"></i> Log Audit
                        </button>
                    @endif
                    <button type="button" class="btn btn-light btn-sm fw-bold text-dark" id="kmi_btn_cetak"
                        onclick="kmiCetakPdf()" disabled title="Simpan formulir terlebih dahulu untuk mencetak dokumen">
                        <i class="bi bi-printer-fill me-1 text-primary"></i> Cetak Dokumen
                    </button>
                    <button type="button" class="btn btn-success btn-sm fw-bold px-3 shadow-sm" id="kmi_btn_simpan_top"
                        onclick="kmiSimpanData()">
                        <i class="bi bi-save2-fill me-1"></i> Simpan
                    </button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <!-- Body Modal -->
            <div class="modal-body p-3">
                <form id="kmi_form" onsubmit="return false;">
                    <input type="hidden" id="kmi_id" name="id" value="">
                    <input type="hidden" id="kmi_no_rawat" name="no_rawat" value="">
                    <input type="hidden" id="kmi_usia_saat_masuk" name="usia_saat_masuk" value="">
                    <input type="hidden" id="kmi_kategori_unit" name="kategori_unit" value="ICU">

                    <!-- Toolbar Riwayat & Aksi Cepat -->
                    <div class="kmi-card">
                        <div
                            class="p-2 px-3 d-flex align-items-center justify-content-between flex-wrap gap-2 bg-white">
                            <div class="d-flex align-items-center gap-2 flex-wrap flex-grow-1">
                                <span class="badge bg-primary bg-opacity-10 text-primary fw-bold"
                                    style="font-size:11px;">
                                    <i class="bi bi-clock-history me-1"></i> Riwayat Pengajuan
                                </span>
                                <select id="kmi_riwayat_select" class="form-select form-select-sm"
                                    style="max-width:340px;" onchange="kmiPilihRiwayat(this.value)">
                                    <option value="">-- Pengajuan Baru --</option>
                                </select>
                                <button type="button" class="btn btn-outline-primary btn-sm fw-semibold"
                                    onclick="kmiModeBaru()">
                                    <i class="bi bi-plus-circle me-1"></i> Baru
                                </button>
                                <button type="button" class="btn btn-primary btn-sm fw-semibold" id="kmi_btn_cetak_bar"
                                    onclick="kmiCetakPdf()" disabled
                                    title="Simpan formulir terlebih dahulu untuk mencetak dokumen">
                                    <i class="bi bi-printer-fill me-1"></i> Cetak RM 4P1
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-sm fw-semibold d-none"
                                    id="kmi_btn_hapus" onclick="kmiHapusData()">
                                    <i class="bi bi-trash me-1"></i> Hapus
                                </button>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border d-none"
                                    id="kmi_hapus_locked_badge" style="font-size:10.5px;">
                                    <i class="bi bi-lock-fill me-1"></i><span id="kmi_hapus_locked_text">Hanya pengisi
                                        yang dapat menghapus</span>
                                </span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-outline-secondary btn-sm fw-semibold"
                                    onclick="kmiTarikDataAwal(true)"
                                    title="Tarik ulang Kondisi Pasien dari CPPT Ranap & Diagnosis Medis dari Asesmen">
                                    <i class="bi bi-arrow-repeat me-1"></i> Tarik CPPT Ranap &amp; Asesmen
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Identitas Pasien -->
                    <div class="kmi-card">
                        <div class="kmi-card-hdr">
                            <h6 class="kmi-card-title">
                                <i class="bi bi-person-vcard-fill text-primary me-1"></i> Identitas Pasien
                            </h6>
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle"
                                style="font-size:11px;">
                                Unit Intensif: ICU
                            </span>
                        </div>
                        <div class="p-3">
                            <div class="kmi-patient-grid">
                                <div>
                                    <span class="kmi-meta-lbl">No. Rekam Medis</span>
                                    <span class="kmi-meta-val font-monospace" id="kmi_info_no_rm">-</span>
                                </div>
                                <div>
                                    <span class="kmi-meta-lbl">Nama Pasien</span>
                                    <span class="kmi-meta-val" id="kmi_info_nama">-</span>
                                </div>
                                <div>
                                    <span class="kmi-meta-lbl">Tgl. Lahir &amp; Usia</span>
                                    <span class="kmi-meta-val">
                                        <span id="kmi_info_tgl_lahir">-</span>
                                        <span class="badge bg-info text-dark ms-1" id="kmi_info_usia">-</span>
                                    </span>
                                </div>
                                <div>
                                    <span class="kmi-meta-lbl">Jenis Kelamin</span>
                                    <span class="kmi-meta-val" id="kmi_info_jk">-</span>
                                </div>
                                <div>
                                    <span class="kmi-meta-lbl">No. Rawat</span>
                                    <span class="kmi-meta-val font-monospace" id="kmi_info_no_rawat">-</span>
                                </div>
                                <div>
                                    <span class="kmi-meta-lbl">Ruang / Poli Asal</span>
                                    <span class="kmi-meta-val" id="kmi_info_ruang_asal">-</span>
                                </div>
                                <div class="kmi-col-alamat">
                                    <span class="kmi-meta-lbl">Alamat</span>
                                    <span class="kmi-meta-val fw-normal" id="kmi_info_alamat">-</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 1: PENGAJUAN MASUK UNIT INTENSIF + TTD ATAS -->
                    <div class="kmi-card">
                        <div class="kmi-card-hdr">
                            <h6 class="kmi-card-title">
                                <i class="bi bi-file-medical-fill text-danger me-1"></i>
                                Pengajuan Masuk Ruang <span class="kmi-dyn-unit">ICU</span>
                            </h6>
                            <button type="button" class="btn btn-outline-primary btn-sm fw-semibold"
                                id="kmi_btn_toggle_cppt" onclick="kmiToggleCpptPicker()">
                                <i class="bi bi-journal-medical me-1"></i>Pilih dari CPPT
                                <span class="badge bg-primary ms-1" id="kmi_cppt_count_badge">0</span>
                            </button>
                        </div>
                        <div class="p-3">
                            <div class="row g-3">
                                <div class="col-md-7">
                                    <div
                                        class="d-flex align-items-center justify-content-between gap-2 mb-1 flex-wrap">
                                        <label for="kmi_kondisi_pasien" class="form-label fw-bold small mb-0">
                                            Bersama ini kami hadapkan pasien dengan kondisi:
                                        </label>
                                        <span class="badge bg-info bg-opacity-10 text-primary border d-none"
                                            id="kmi_sumber_kondisi_badge" style="font-size:10px;"></span>
                                    </div>
                                    <div class="kmi-cppt-picker d-none" id="kmi_cppt_picker_box">
                                        <div
                                            class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-1">
                                            <span class="fw-bold small text-primary">
                                                <i class="bi bi-ui-radios me-1"></i>
                                                Pilih Item Pemeriksaan CPPT untuk Ditarik:
                                            </span>
                                            <button type="button"
                                                class="btn btn-sm btn-link text-muted p-0 text-decoration-none"
                                                style="font-size:11px;" onclick="kmiToggleCpptPicker(false)">
                                                <i class="bi bi-x-lg"></i> Tutup
                                            </button>
                                        </div>
                                        <div class="kmi-cppt-list" id="kmi_cppt_list">
                                            <div class="small text-muted fst-italic py-2 text-center">
                                                Belum ada data pemeriksaan CPPT pada pasien ini.
                                            </div>
                                        </div>
                                    </div>
                                    <textarea id="kmi_kondisi_pasien" name="kondisi_pasien" rows="4" class="form-control form-control-sm"
                                        placeholder="Default kosong — ketik kondisi pasien atau klik 'Pilih dari CPPT' untuk menarik dari item pemeriksaan..."></textarea>
                                </div>
                                <div class="col-md-5">
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                        <label for="kmi_diagnosis_medis" class="form-label fw-bold small mb-0">
                                            Diagnosis Medis:
                                        </label>
                                        <span class="badge bg-success bg-opacity-10 text-success border d-none"
                                            id="kmi_sumber_diagnosis_badge" style="font-size:10px;"></span>
                                    </div>
                                    <textarea id="kmi_diagnosis_medis" name="diagnosis_medis" rows="4" class="form-control form-control-sm"
                                        placeholder="Otomatis ditarik dari Asesmen Medis (dapat disunting)..."></textarea>
                                </div>
                            </div>

                            <div class="alert alert-light border mt-3 mb-3 py-2 px-3 small">
                                <i class="bi bi-info-circle-fill text-primary me-1"></i>
                                <em>Mohon Penatalaksanaan selanjutnya dapat dilakukan di ruang
                                    <strong>ICU</strong>.</em>
                            </div>

                            <!-- Tanda Tangan Atas (DPJP / Dokter Jaga — Fleksibel) -->
                            <div class="p-3 rounded-3 border bg-light">
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-2 col-6">
                                        <label for="kmi_tanggal"
                                            class="form-label small fw-semibold mb-1">Tanggal</label>
                                        <input type="date" id="kmi_tanggal" name="tanggal"
                                            class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
                                    </div>
                                    <div class="col-md-2 col-6">
                                        <label for="kmi_jam" class="form-label small fw-semibold mb-1">Jam
                                            (WIB)</label>
                                        <input type="time" id="kmi_jam" name="jam"
                                            class="form-control form-control-sm" value="{{ date('H:i') }}">
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <label for="kmi_kd_dokter_pengaju" class="form-label small fw-semibold mb-1">
                                            Dokter Pengaju (DPJP / Dokter Jaga) <span class="text-danger">*</span>
                                        </label>
                                        <select id="kmi_kd_dokter_pengaju" name="kd_dokter_pengaju"
                                            class="form-select form-select-sm" style="width:100%;">
                                            <option value="">-- Pilih Dokter Jaga / DPJP --</option>
                                            @foreach ($kmiDokterList as $dok)
                                                <option value="{{ $dok->kd_dokter }}">{{ $dok->nm_dokter }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <label for="kmi_pengisi_display" class="form-label small fw-semibold mb-1">
                                            <i class="bi bi-lock-fill text-secondary me-1"></i>Pengisi Permohonan
                                        </label>
                                        <input type="text" id="kmi_pengisi_display"
                                            class="form-control form-control-sm bg-white text-dark fw-semibold"
                                            value="{{ $kmiLoginNama ? $kmiLoginNama . ($kmiLoginNik ? ' (' . $kmiLoginNik . ')' : '') : '-' }}"
                                            readonly disabled
                                            title="Otomatis dari akun yang login dan tidak dapat diubah">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 2: PERSETUJUAN PJ ICU — TRIASE PRIORITAS & KRITERIA -->
                    <div class="kmi-card">
                        <div class="kmi-card-hdr">
                            <h6 class="kmi-card-title">
                                <i class="bi bi-ui-checks-grid text-success me-1"></i>
                                PERSETUJUAN DOKTER PENANGGUNG JAWAB <span class="kmi-dyn-unit">ICU</span>
                            </h6>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle"
                                    id="kmi_badge_count_checked" style="font-size:11px;">
                                    0 kriteria dipilih (minimal 1 wajib)
                                </span>
                            </div>
                        </div>
                        <div class="p-3">
                            <label class="form-label fw-bold small mb-2 d-block">
                                Pilih Kategori Prioritas Masuk (pilih salah satu seperti triase, default Prioritas 1):
                                <span class="text-danger">*</span>
                            </label>

                            <!-- Radio Cards Prioritas 1 / 2 / 3 -->
                            <div class="kmi-prio-grid mb-3">
                                @foreach ($kmiCatalog as $prioKey => $prioMeta)
                                    @php
                                        $badgeColor =
                                            $prioKey === 1
                                                ? 'bg-danger'
                                                : ($prioKey === 2
                                                    ? 'bg-warning text-dark'
                                                    : 'bg-primary');
                                    @endphp
                                    <div>
                                        <input type="radio" class="kmi-prio-radio" name="kmi_prioritas"
                                            id="kmi_prio_radio_{{ $prioKey }}" value="{{ $prioKey }}"
                                            {{ $prioKey === 1 ? 'checked' : '' }}
                                            onchange="kmiOnPrioritasChange({{ $prioKey }}, true)">
                                        <label class="kmi-prio-card" for="kmi_prio_radio_{{ $prioKey }}">
                                            <div class="d-flex align-items-center justify-content-between gap-2">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="kmi-prio-dot"></span>
                                                    <span class="fw-bold text-dark" style="font-size:13.5px;">
                                                        {{ $prioMeta['judul'] }}
                                                    </span>
                                                </div>
                                                <span class="badge {{ $badgeColor }}" style="font-size:10px;">
                                                    {{ count($prioMeta['items']) }} Opsi
                                                </span>
                                            </div>
                                            <small class="text-muted fw-semibold"
                                                style="font-size:11px;padding-left:26px;">
                                                {{ $prioMeta['badge_label'] }}
                                            </small>
                                        </label>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Panel Dinamis Deskripsi & Opsi Checklist (Hanya Prioritas Aktif yang Ditampilkan) -->
                            @foreach ($kmiCatalog as $prioKey => $prioMeta)
                                <div class="kmi-prio-panel is-p{{ $prioKey }} {{ $prioKey === 1 ? '' : 'd-none' }}"
                                    id="kmi_prio_panel_{{ $prioKey }}">
                                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                                        <div>
                                            <div class="fw-bold text-dark mb-1" style="font-size:13px;">
                                                {{ $prioMeta['judul'] }} — Keterangan &amp; Checklist Kriteria
                                            </div>
                                            <p class="mb-2 text-secondary" style="font-size:12px;line-height:1.45;">
                                                {{ $prioMeta['deskripsi'] }}
                                            </p>
                                        </div>
                                        <button type="button" class="btn btn-outline-secondary btn-sm text-nowrap"
                                            style="font-size:11px;" onclick="kmiClearChecks({{ $prioKey }})">
                                            Reset Pilihan
                                        </button>
                                    </div>

                                    <div class="kmi-check-list">
                                        @foreach ($prioMeta['items'] as $itemKey => $itemLabel)
                                            <label class="kmi-check-item" for="kmi_chk_{{ $itemKey }}">
                                                <input type="checkbox" class="form-check-input kmi-chk-input"
                                                    id="kmi_chk_{{ $itemKey }}"
                                                    data-prioritas="{{ $prioKey }}" value="{{ $itemKey }}"
                                                    onchange="kmiUpdateCheckState()">
                                                <span class="small text-dark"
                                                    style="font-size:12.5px;line-height:1.4;">
                                                    {{ $itemLabel }}
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach

                            <div class="alert alert-danger py-2 px-3 mt-2 mb-0 small d-none" id="kmi_err_checklist">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                Minimal pilih <strong>1 checklist kriteria</strong> sesuai prioritas yang dipilih
                                sebelum menyimpan.
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 3: PENGECUALIAN (*), KETERANGAN FREE TEXT & TTD BAWAH (PJ ICU DINAMIS) -->
                    <div class="kmi-card mb-0">
                        <div class="kmi-card-hdr">
                            <h6 class="kmi-card-title">
                                <i class="bi bi-chat-square-text-fill text-warning me-1"></i>
                                Pengecualian, Keterangan &amp; Persetujuan PJ <span class="kmi-dyn-unit">ICU</span>
                            </h6>
                        </div>
                        <div class="p-3">
                            <!-- Teks Pengecualian Atas dengan Tanda Bintang (*) -->
                            <div class="kmi-exception-box mb-3">
                                <strong>*) Pengecualian :</strong> pasien memenuhi kriteria masuk tetapi menolak
                                tunjangan hidup yang agresif (DNR), pasien dalam keadaan vegetative, permanen,
                                pasien yang dipastikan mati batang otak.
                            </div>

                            <!-- Keterangan (Free Text sesuai Kondisi Pasien — menggantikan Kesimpulan) -->
                            <div class="mb-3">
                                <label for="kmi_keterangan" class="form-label fw-bold small mb-1">
                                    Keterangan <span class="text-muted fw-normal">(Free text sesuai kondisi pasien /
                                        catatan PJ)</span>
                                </label>
                                <textarea id="kmi_keterangan" name="keterangan" rows="3" class="form-control form-control-sm"
                                    placeholder="Tuliskan keterangan klinis, keputusan masuk/observasi, instruksi awal, atau catatan khusus pasien..."></textarea>
                            </div>

                            <!-- Tanda Tangan Bawah: PJ ICU / PICU / NICU (Default dr. Sutrisno — Dinamis) -->
                            <div class="p-3 rounded-3 border bg-light">
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-2 col-6">
                                        <label for="kmi_tanggal_persetujuan"
                                            class="form-label small fw-semibold mb-1">
                                            Tgl. Persetujuan
                                        </label>
                                        <input type="date" id="kmi_tanggal_persetujuan" name="tanggal_persetujuan"
                                            class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
                                    </div>
                                    <div class="col-md-2 col-6">
                                        <label for="kmi_jam_persetujuan" class="form-label small fw-semibold mb-1">
                                            Jam (WIB)
                                        </label>
                                        <input type="time" id="kmi_jam_persetujuan" name="jam_persetujuan"
                                            class="form-control form-control-sm" value="{{ date('H:i') }}">
                                    </div>
                                    <div class="col-md-5 col-12">
                                        <label for="kmi_kd_dokter_pj" class="form-label small fw-semibold mb-1">
                                            PJ <span class="kmi-dyn-unit">ICU</span> <span
                                                class="text-danger">*</span>
                                        </label>
                                        <select id="kmi_kd_dokter_pj" name="kd_dokter_pj"
                                            class="form-select form-select-sm" style="width:100%;">
                                            <option value="">-- Pilih Dokter PJ ICU --</option>
                                            @foreach ($kmiDokterList as $dok)
                                                <option value="{{ $dok->kd_dokter }}">{{ $dok->nm_dokter }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 col-12">
                                        <button type="button"
                                            class="btn btn-outline-primary btn-sm w-100 fw-semibold"
                                            id="kmi_btn_set_default_pj" onclick="kmiSimpanDefaultPj()"
                                            title="Simpan dokter terpilih sebagai default PJ untuk unit ini (dinamis tersimpan di database)">
                                            <i class="bi bi-star-fill me-1 text-warning"></i>
                                            Jadikan Default PJ <span class="kmi-dyn-unit">ICU</span>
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
                    Checklist minimal 1 kriteria wajib dipilih sesuai Prioritas aktif. Default PJ dapat diubah dinamis
                    per unit.
                </small>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-light border btn-sm px-3" data-bs-dismiss="modal">
                        Tutup
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm fw-bold" id="kmi_btn_cetak_footer"
                        onclick="kmiCetakPdf()" disabled
                        title="Simpan formulir terlebih dahulu untuk mencetak dokumen">
                        <i class="bi bi-printer-fill me-1"></i> Cetak Dokumen RM 4P1
                    </button>
                    <button type="button" class="btn btn-success btn-sm fw-bold px-4" id="kmi_btn_simpan_footer"
                        onclick="kmiSimpanData()">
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

            const kmiState = {
                noRawat: '',
                records: [],
                pasien: null,
                prefill: null,
                currentUser: {
                    nik: @json($kmiLoginNik),
                    nama: @json($kmiLoginNama),
                },
                defaultPj: {
                    ICU: {
                        kd_dokter: '',
                        nm_dokter: 'dr. Sutrisno'
                    },
                    PICU: {
                        kd_dokter: '',
                        nm_dokter: 'dr. Sutrisno'
                    },
                    NICU: {
                        kd_dokter: '',
                        nm_dokter: 'dr. Sutrisno'
                    },
                },
                select2Ready: false,
            };

            function kmiFormatUserLabel(nama, nik) {
                const n = String(nama || '').trim();
                const k = String(nik || '').trim();
                if (n && k) return `${n} (${k})`;
                return n || k || '-';
            }

            function kmiSetPengisiDisplay(nama, nik) {
                const label = kmiFormatUserLabel(nama, nik);
                $('#kmi_pengisi_display').val(label);
                $('#kmi_pengisi_hdr').text(nama || nik || '-');
            }

            function kmiInitSelect2() {
                if (kmiState.select2Ready || !$.fn.select2) return;
                const $modal = $('#modalKriteriaMasukIcu');
                $('#kmi_kd_dokter_pengaju').select2({
                    dropdownParent: $modal,
                    width: '100%',
                    placeholder: '-- Pilih Dokter Jaga / DPJP --',
                    allowClear: true,
                });
                $('#kmi_kd_dokter_pj').select2({
                    dropdownParent: $modal,
                    width: '100%',
                    placeholder: '-- Pilih Dokter PJ --',
                    allowClear: true,
                });
                kmiState.select2Ready = true;
            }

            function kmiGetActiveDefaultPj() {
                const unit = $('#kmi_kategori_unit').val() || 'ICU';
                return kmiState.defaultPj[unit] || kmiState.defaultPj.ICU || {
                    kd_dokter: '',
                    nm_dokter: 'dr. Sutrisno'
                };
            }

            function kmiFormatTanggalId(ymd) {
                if (!ymd || String(ymd).startsWith('0000')) return '-';
                const parts = String(ymd).slice(0, 10).split('-');
                if (parts.length !== 3) return ymd;
                return `${parts[2]}-${parts[1]}-${parts[0]}`;
            }

            function kmiSetSelectVal(selector, val) {
                const $el = $(selector);
                if (val && $el.find(`option[value="${String(val).replace(/"/g, '\\"')}"]`).length === 0) {
                    $el.append(new Option(val, val, true, true));
                }
                $el.val(val || '').trigger('change');
            }

            function kmiUpdateUnitVisuals(applyDefaultPj) {
                const unit = $('#kmi_kategori_unit').val() || 'ICU';
                $('#kmi_modal_judul').text('KRITERIA PASIEN MASUK ' + unit);
                $('.kmi-dyn-unit').text(unit);

                const $pill = $('#kmi_header_unit_badge');
                $pill.removeClass('unit-nicu unit-picu unit-icu')
                    .addClass('unit-' + unit.toLowerCase())
                    .text(unit);

                const defPj = kmiGetActiveDefaultPj();
                $('#kmi_default_pj_nama').text(defPj.nm_dokter || 'dr. Sutrisno');

                if (applyDefaultPj && !$('#kmi_id').val()) {
                    if (defPj.kd_dokter) {
                        kmiSetSelectVal('#kmi_kd_dokter_pj', defPj.kd_dokter);
                    }
                }
            }

            function kmiOnUnitChange(applyDefaultPj) {
                kmiUpdateUnitVisuals(!!applyDefaultPj);
            }

            function kmiOnPrioritasChange(prio, clearOther) {
                const defaultPrio = parseInt($('#modalKriteriaMasukIcu .kmi-prio-radio').first().val(), 10) || 1;
                const p = parseInt(prio, 10) || defaultPrio;
                const $targetRadio = $(`#kmi_prio_radio_${p}`);
                if ($targetRadio.length) {
                    $targetRadio.prop('checked', true);
                } else {
                    $('#modalKriteriaMasukIcu .kmi-prio-radio').first().prop('checked', true);
                }

                $('#modalKriteriaMasukIcu .kmi-prio-panel').each(function() {
                    const $panel = $(this);
                    const panelPrio = parseInt(String($panel.attr('id') || '').replace('kmi_prio_panel_', ''),
                        10);
                    if (panelPrio === p) {
                        $panel.removeClass('d-none');
                    } else {
                        $panel.addClass('d-none');
                        if (clearOther) {
                            $panel.find('.kmi-chk-input').prop('checked', false);
                        }
                    }
                });

                kmiUpdateCheckState();
            }

            function kmiEscapeHtml(str) {
                return String(str || '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function kmiRenderCpptPicker(list) {
                kmiState.cpptList = Array.isArray(list) ? list : [];
                $('#kmi_cppt_count_badge').text(kmiState.cpptList.length);

                const $list = $('#kmi_cppt_list');
                $list.empty();

                if (kmiState.cpptList.length === 0) {
                    $list.html(
                        '<div class="small text-muted fst-italic py-2 text-center">Belum ada data pemeriksaan CPPT pada pasien ini.</div>'
                        );
                    return;
                }

                kmiState.cpptList.forEach(function(item, idx) {
                    const radioId = `kmi_cppt_radio_${idx}`;
                    const $row = $(`
                        <label class="kmi-cppt-option" for="${radioId}">
                            <input type="radio" class="form-check-input mt-1 flex-shrink-0" name="kmi_cppt_kondisi_choice"
                                id="${radioId}" value="${idx}">
                            <div class="flex-grow-1" style="min-width:0;">
                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1" style="font-size:11px;">
                                    <span class="badge bg-primary bg-opacity-10 text-primary">${kmiEscapeHtml(item.sumber)}</span>
                                    <strong class="text-dark font-monospace">${kmiEscapeHtml(item.tgl_label)}</strong>
                                    <span class="text-muted">&bull; ${kmiEscapeHtml(item.petugas_nama)}</span>
                                </div>
                                <div class="small text-dark" style="white-space:pre-line;font-size:11.5px;">${kmiEscapeHtml(item.teks_kondisi)}</div>
                            </div>
                        </label>
                    `);

                    $row.find('input[type="radio"]').on('change', function() {
                        $('#kmi_cppt_list .kmi-cppt-option').removeClass('is-selected');
                        $row.addClass('is-selected');
                        $('#kmi_kondisi_pasien').val(item.teks_kondisi || '');
                        const srcTxt = `${item.sumber || 'CPPT'} (${item.tgl_label || ''})`;
                        $('#kmi_sumber_kondisi_badge').removeClass('d-none').text(`Sumber: ${srcTxt}`);
                    });

                    $list.append($row);
                });
            }

            function kmiToggleCpptPicker(forceState) {
                const $box = $('#kmi_cppt_picker_box');
                if (typeof forceState === 'boolean') {
                    $box.toggleClass('d-none', !forceState);
                } else {
                    $box.toggleClass('d-none');
                }
            }

            function kmiResetModal() {
                kmiState.noRawat = '';
                kmiState.records = [];
                kmiState.cpptList = [];
                $('#kmi_cppt_picker_box').addClass('d-none');
                $('#kmi_cppt_count_badge').text('0');
                $('#kmi_cppt_list').empty();
                kmiState.pasien = null;
                kmiState.prefill = null;

                $('#kmi_id').val('');
                $('#kmi_no_rawat').val('');
                $('#kmi_usia_saat_masuk').val('');
                $('#kmi_kategori_unit').val('ICU');

                $('#kmi_riwayat_select').empty().append('<option value="">-- Pengajuan Baru --</option>').val('');

                $('#kmi_info_no_rm, #kmi_info_nama, #kmi_info_tgl_lahir, #kmi_info_usia, #kmi_info_jk, #kmi_info_no_rawat, #kmi_info_ruang_asal, #kmi_info_alamat')
                    .text('-');
                $('#kmi_header_subinfo').text('Memuat data pasien...');

                $('#kmi_sumber_kondisi_badge, #kmi_sumber_diagnosis_badge').addClass('d-none').text('');
                $('#kmi_kondisi_pasien, #kmi_diagnosis_medis, #kmi_keterangan').val('');

                const nowDate = '{{ date('Y-m-d') }}';
                const nowTime = '{{ date('H:i') }}';
                $('#kmi_tanggal, #kmi_tanggal_persetujuan').val(nowDate);
                $('#kmi_jam, #kmi_jam_persetujuan').val(nowTime);

                $('#kmi_kd_dokter_pengaju').val('').trigger('change');
                $('#kmi_kd_dokter_pj').val('').trigger('change');

                $('#modalKriteriaMasukIcu .kmi-chk-input').prop('checked', false);
                $('#kmi_err_checklist').addClass('d-none');
                kmiOnPrioritasChange(1, true);

                kmiSetPengisiDisplay(kmiState.currentUser.nama, kmiState.currentUser.nik);
                kmiUpdateUnitVisuals(false);
                kmiToggleActionButtons(null);

                $('#modalKriteriaMasukIcu .modal-body').scrollTop(0);
            }

            function kmiClearChecks(prio) {
                $(`#kmi_prio_panel_${prio} .kmi-chk-input`).prop('checked', false);
                kmiUpdateCheckState();
            }

            function kmiGetCheckedItems() {
                const prio = parseInt($('input[name="kmi_prioritas"]:checked').val(), 10) || 1;
                const selected = [];
                $(`#kmi_prio_panel_${prio} .kmi-chk-input:checked`).each(function() {
                    selected.push($(this).val());
                });
                return selected;
            }

            function kmiUpdateCheckState() {
                $('#modalKriteriaMasukIcu .kmi-chk-input').each(function() {
                    $(this).closest('.kmi-check-item').toggleClass('is-checked', this.checked);
                });

                const selected = kmiGetCheckedItems();
                const $badge = $('#kmi_badge_count_checked');
                if (selected.length > 0) {
                    $badge
                        .removeClass('bg-danger bg-opacity-10 text-danger border-danger-subtle')
                        .addClass('bg-success bg-opacity-10 text-success border-success-subtle')
                        .text(`${selected.length} kriteria dipilih`);
                    $('#kmi_err_checklist').addClass('d-none');
                } else {
                    $badge
                        .removeClass('bg-success bg-opacity-10 text-success border-success-subtle')
                        .addClass('bg-danger bg-opacity-10 text-danger border-danger-subtle')
                        .text('0 kriteria dipilih (minimal 1 wajib)');
                }
            }

            function kmiToggleActionButtons(rec) {
                const hasRecord = !!(rec && rec.id);
                const $printBtns = $('#kmi_btn_cetak, #kmi_btn_cetak_bar, #kmi_btn_cetak_footer');
                $printBtns.prop('disabled', !hasRecord)
                    .attr('title', hasRecord ?
                        'Cetak dokumen Kriteria Pasien Masuk ICU (RM 4P1)' :
                        'Simpan formulir terlebih dahulu untuk mencetak dokumen');

                if (!hasRecord) {
                    $('#kmi_btn_hapus').addClass('d-none');
                    $('#kmi_hapus_locked_badge').addClass('d-none');
                    return;
                }

                const ownerNik = String(rec.nip_petugas || '').trim();
                const ownerNama = String(rec.nm_petugas || rec.petugas?.nama || ownerNik || 'pengisi awal').trim();
                const canDelete = kmiState.currentUser.nik !== '' && ownerNik !== '' && ownerNik === kmiState
                    .currentUser.nik;

                $('#kmi_btn_hapus').toggleClass('d-none', !canDelete);
                $('#kmi_hapus_locked_badge').toggleClass('d-none', canDelete);
                if (!canDelete) {
                    $('#kmi_hapus_locked_text').text(`Hapus khusus pengisi: ${ownerNama}`);
                }
            }

            function kmiRenderPatientInfo(pasien) {
                if (!pasien) return;
                $('#kmi_info_no_rm').text(pasien.no_rkm_medis || '-');
                $('#kmi_info_nama').text(pasien.nm_pasien || '-');
                $('#kmi_info_tgl_lahir').text(kmiFormatTanggalId(pasien.tgl_lahir));
                $('#kmi_info_usia').text(pasien.usia_label || '-');
                $('#kmi_info_jk').text(pasien.jk === 'L' ? 'Laki-laki (L)' : (pasien.jk === 'P' ? 'Perempuan (P)' :
                    '-'));
                $('#kmi_info_no_rawat').text(pasien.no_rawat || kmiState.noRawat);
                $('#kmi_info_ruang_asal').text(pasien.ruang_asal || '-');
                $('#kmi_info_alamat').text(pasien.alamat || '-');
                $('#kmi_usia_saat_masuk').val(pasien.usia_label || '');
                $('#kmi_header_subinfo').text(
                    `${pasien.nm_pasien || '-'} • RM: ${pasien.no_rkm_medis || '-'} • Usia: ${pasien.usia_label || '-'} • No. Rawat: ${pasien.no_rawat || kmiState.noRawat}`
                );
            }

            function kmiPopulateRiwayatSelect(records, activeId) {
                const $sel = $('#kmi_riwayat_select');
                $sel.empty().append('<option value="">-- Pengajuan Baru --</option>');
                (records || []).forEach(function(rec, idx) {
                    const tgl = kmiFormatTanggalId(rec.tanggal);
                    const jam = rec.jam ? String(rec.jam).slice(0, 5) : '';
                    const pengisi = rec.nm_petugas || rec.petugas?.nama || rec.nip_petugas || '-';
                    const label =
                        `#${records.length - idx} • ${rec.kategori_unit || 'ICU'} • Prioritas ${rec.prioritas} • ${tgl} ${jam} • ${pengisi}`;
                    $sel.append(new Option(label, rec.id));
                });
                $sel.val(activeId ? String(activeId) : '');
            }

            function kmiFillFormFromRecord(rec) {
                if (!rec) {
                    kmiModeBaru();
                    return;
                }
                $('#kmi_id').val(rec.id || '');
                $('#kmi_no_rawat').val(rec.no_rawat || kmiState.noRawat);
                $('#kmi_usia_saat_masuk').val(rec.usia_saat_masuk || (kmiState.pasien?.usia_label || ''));
                $('#kmi_kategori_unit').val(rec.kategori_unit || 'ICU');
                kmiUpdateUnitVisuals(false);

                $('#kmi_tanggal').val(rec.tanggal ? String(rec.tanggal).slice(0, 10) : '{{ date('Y-m-d') }}');
                $('#kmi_jam').val(rec.jam ? String(rec.jam).slice(0, 5) : '{{ date('H:i') }}');
                $('#kmi_kondisi_pasien').val(rec.kondisi_pasien || '');
                $('#kmi_diagnosis_medis').val(rec.diagnosis_medis || '');
                kmiSetSelectVal('#kmi_kd_dokter_pengaju', rec.kd_dokter_pengaju || '');

                const prio = parseInt(rec.prioritas, 10) || 1;
                $('#modalKriteriaMasukIcu .kmi-chk-input').prop('checked', false);
                kmiOnPrioritasChange(prio, false);

                const chosen = Array.isArray(rec.kriteria_dipilih) ? rec.kriteria_dipilih : [];
                chosen.forEach(function(key) {
                    $(`#kmi_chk_${key}`).prop('checked', true);
                });
                kmiUpdateCheckState();

                $('#kmi_keterangan').val(rec.keterangan || '');
                $('#kmi_tanggal_persetujuan').val(rec.tanggal_persetujuan ? String(rec.tanggal_persetujuan).slice(0,
                    10) : (rec.tanggal || '{{ date('Y-m-d') }}'));
                $('#kmi_jam_persetujuan').val(rec.jam_persetujuan ? String(rec.jam_persetujuan).slice(0, 5) : (rec.jam ?
                    String(rec.jam).slice(0, 5) : '{{ date('H:i') }}'));
                kmiSetSelectVal('#kmi_kd_dokter_pj', rec.kd_dokter_pj || '');

                const pengisiNama = rec.nm_petugas || rec.petugas?.nama || '';
                const pengisiNik = rec.nip_petugas || '';
                kmiSetPengisiDisplay(pengisiNama || kmiState.currentUser.nama, pengisiNik || kmiState.currentUser.nik);

                kmiToggleActionButtons(rec);
            }

            function kmiModeBaru() {
                const pre = kmiState.prefill || {};
                const unit = pre.kategori_unit || kmiState.pasien?.kategori_unit || 'ICU';

                $('#kmi_id').val('');
                $('#kmi_riwayat_select').val('');
                $('#kmi_no_rawat').val(kmiState.noRawat);
                $('#kmi_usia_saat_masuk').val(pre.usia_saat_masuk || kmiState.pasien?.usia_label || '');
                $('#kmi_kategori_unit').val(unit);

                $('#kmi_tanggal').val(pre.tanggal || '{{ date('Y-m-d') }}');
                $('#kmi_jam').val(pre.jam || '{{ date('H:i') }}');
                $('#kmi_kondisi_pasien').val('');
                $('#kmi_sumber_kondisi_badge').addClass('d-none').text('');
                $('#kmi_cppt_picker_box').addClass('d-none');
                $('#kmi_cppt_list input[type="radio"]').prop('checked', false);
                $('#kmi_cppt_list .kmi-cppt-option').removeClass('is-selected');
                $('#kmi_diagnosis_medis').val(pre.diagnosis_medis || '');
                kmiSetSelectVal('#kmi_kd_dokter_pengaju', pre.kd_dokter_pengaju || '');

                // Default Prioritas 1 (radio button) & reset checklist
                $('#modalKriteriaMasukIcu .kmi-chk-input').prop('checked', false);
                kmiOnPrioritasChange(1, true);

                $('#kmi_keterangan').val('');
                $('#kmi_tanggal_persetujuan').val(pre.tanggal || '{{ date('Y-m-d') }}');
                $('#kmi_jam_persetujuan').val(pre.jam || '{{ date('H:i') }}');

                kmiSetPengisiDisplay(kmiState.currentUser.nama, kmiState.currentUser.nik);
                kmiUpdateUnitVisuals(true);
                kmiToggleActionButtons(null);
            }

            function kmiPilihRiwayat(id) {
                if (!id) {
                    kmiModeBaru();
                    return;
                }
                const found = kmiState.records.find(function(r) {
                    return String(r.id) === String(id);
                });
                if (found) {
                    kmiFillFormFromRecord(found);
                }
            }

            function kmiTarikDataAwal(overwriteFields) {
                if (!kmiState.noRawat) return $.Deferred().resolve().promise();
                return $.get("{{ route('kriteria-masuk-icu.tarik-data') }}", {
                    no_rawat: kmiState.noRawat,
                }).done(function(res) {
                    kmiState.pasien = res.pasien || null;
                    kmiState.prefill = res.prefill || null;
                    if (res.default_pj) {
                        kmiState.defaultPj = res.default_pj;
                    }
                    kmiRenderPatientInfo(kmiState.pasien);
                    kmiRenderCpptPicker(res.cppt_kondisi_list || []);

                    const srcDiag = res.prefill?.sumber_diagnosis || '';
                    $('#kmi_sumber_diagnosis_badge')
                        .toggleClass('d-none', !srcDiag)
                        .text(srcDiag ? `Sumber: ${srcDiag}` : '');

                    if (overwriteFields) {
                        $('#kmi_diagnosis_medis').val(res.prefill?.diagnosis_medis || '');
                        if (kmiState.cpptList.length > 0) {
                            kmiToggleCpptPicker(true);
                        }
                        Swal.fire({
                            icon: 'success',
                            title: 'Daftar CPPT & Asesmen Diperbarui',
                            text: kmiState.cpptList.length > 0 ?
                                'Silakan pilih item pemeriksaan CPPT yang ingin ditarik ke kondisi pasien.' :
                                'Diagnosis medis diperbarui. Belum ada data CPPT untuk pasien ini.',
                            timer: 1800,
                            showConfirmButton: false,
                        });
                    }
                });
            }

            function kmiLoadRiwayat(selectId) {
                return $.get("{{ route('kriteria-masuk-icu.get') }}", {
                    no_rawat: kmiState.noRawat,
                }).done(function(res) {
                    kmiState.records = Array.isArray(res) ? res : (res ? [res] : []);
                    if (selectId) {
                        const rec = kmiState.records.find(r => String(r.id) === String(selectId));
                        kmiPopulateRiwayatSelect(kmiState.records, rec ? rec.id : '');
                        if (rec) {
                            kmiFillFormFromRecord(rec);
                            return;
                        }
                    }
                    if (kmiState.records.length > 0) {
                        kmiPopulateRiwayatSelect(kmiState.records, kmiState.records[0].id);
                        kmiFillFormFromRecord(kmiState.records[0]);
                    } else {
                        kmiPopulateRiwayatSelect([], '');
                        kmiModeBaru();
                    }
                });
            }

            function showModalKriteriaMasukIcu(noRawat) {
                kmiInitSelect2();
                kmiResetModal();

                kmiState.noRawat = noRawat || '';
                $('#kmi_no_rawat').val(kmiState.noRawat);
                $('#kmi_header_subinfo').text('Memuat data pasien...');
                $('#modalKriteriaMasukIcu').modal('show');

                kmiTarikDataAwal(false).always(function() {
                    kmiLoadRiwayat();
                });
            }

            // Reset semua komponen otomatis setiap kali modal ditutup agar bersih saat dibuka berikutnya
            $(document).on('hidden.bs.modal', '#modalKriteriaMasukIcu', function() {
                kmiResetModal();
            });

            function kmiSimpanData() {
                const prioritas = parseInt($('input[name="kmi_prioritas"]:checked').val(), 10) || 1;
                const kriteriaDipilih = kmiGetCheckedItems();
                const kdPengaju = $('#kmi_kd_dokter_pengaju').val();
                const kdPj = $('#kmi_kd_dokter_pj').val();

                if (!kdPengaju) {
                    Swal.fire('Perhatian', 'Dokter pengaju (DPJP / Dokter Jaga) wajib dipilih.', 'warning');
                    return;
                }
                if (kriteriaDipilih.length === 0) {
                    $('#kmi_err_checklist').removeClass('d-none');
                    Swal.fire(
                        'Checklist Belum Dipilih',
                        `Minimal pilih 1 checklist kriteria untuk Prioritas ${prioritas}.`,
                        'warning'
                    );
                    return;
                }
                if (!kdPj) {
                    Swal.fire('Perhatian', 'Dokter Penanggung Jawab (PJ ICU) wajib dipilih.', 'warning');
                    return;
                }

                const payload = {
                    _token: "{{ csrf_token() }}",
                    id: $('#kmi_id').val() || null,
                    no_rawat: $('#kmi_no_rawat').val(),
                    tanggal: $('#kmi_tanggal').val(),
                    jam: $('#kmi_jam').val(),
                    kategori_unit: $('#kmi_kategori_unit').val() || 'ICU',
                    usia_saat_masuk: $('#kmi_usia_saat_masuk').val(),
                    kondisi_pasien: $('#kmi_kondisi_pasien').val(),
                    diagnosis_medis: $('#kmi_diagnosis_medis').val(),
                    kd_dokter_pengaju: kdPengaju,
                    prioritas: prioritas,
                    kriteria_dipilih: kriteriaDipilih,
                    keterangan: $('#kmi_keterangan').val(),
                    tanggal_persetujuan: $('#kmi_tanggal_persetujuan').val(),
                    jam_persetujuan: $('#kmi_jam_persetujuan').val(),
                    kd_dokter_pj: kdPj,
                };

                const $btns = $('#kmi_btn_simpan_top, #kmi_btn_simpan_footer');
                $btns.prop('disabled', true);

                $.ajax({
                    url: "{{ route('kriteria-masuk-icu.simpan') }}",
                    type: 'POST',
                    data: payload,
                    success: function(res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Tersimpan!',
                            text: res.message || 'Kriteria Pasien Masuk berhasil disimpan.',
                            timer: 1600,
                            showConfirmButton: false,
                        });
                        const savedId = res.data?.id || '';
                        kmiLoadRiwayat(savedId);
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

            function kmiSimpanDefaultPj() {
                const unit = $('#kmi_kategori_unit').val() || 'ICU';
                const kdDokter = $('#kmi_kd_dokter_pj').val();
                const nmDokter = $('#kmi_kd_dokter_pj option:selected').text() || '';

                if (!kdDokter) {
                    Swal.fire('Perhatian', `Pilih dokter PJ ${unit} terlebih dahulu sebelum menjadikannya default.`,
                        'warning');
                    return;
                }

                Swal.fire({
                    title: `Jadikan Default PJ ${unit}?`,
                    text: `Dokter "${nmDokter}" akan otomatis terpilih sebagai PJ ${unit} untuk semua pengajuan baru berikutnya.`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Simpan Default',
                    cancelButtonText: 'Batal',
                }).then(function(result) {
                    if (!result.isConfirmed) return;

                    $.post("{{ route('kriteria-masuk-icu.setting-pj') }}", {
                        _token: "{{ csrf_token() }}",
                        unit: unit,
                        kd_dokter: kdDokter,
                    }).done(function(res) {
                        kmiState.defaultPj[unit] = {
                            kd_dokter: res.data?.kd_dokter || kdDokter,
                            nm_dokter: res.data?.nm_dokter || nmDokter,
                            from_setting: true,
                        };
                        $('#kmi_default_pj_nama').text(kmiState.defaultPj[unit].nm_dokter);
                        Swal.fire({
                            icon: 'success',
                            title: 'Default PJ Diperbarui',
                            text: res.message || `Default PJ ${unit} berhasil disimpan.`,
                            timer: 1800,
                            showConfirmButton: false,
                        });
                    }).fail(function(xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message ||
                            'Gagal menyimpan pengaturan default PJ.', 'error');
                    });
                });
            }

            function kmiHapusData() {
                const id = $('#kmi_id').val();
                if (!id) return;

                Swal.fire({
                    title: 'Hapus Formulir?',
                    text: 'Data Kriteria Pasien Masuk ini akan dihapus permanen (tercatat di Audit Log).',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                }).then(function(result) {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: "{{ route('kriteria-masuk-icu.hapus') }}",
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
                            kmiLoadRiwayat();
                        },
                        error: function(xhr) {
                            Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menghapus data.',
                                'error');
                        },
                    });
                });
            }

            function kmiCetakPdf() {
                const id = $('#kmi_id').val();
                if (!id) {
                    Swal.fire('Perhatian', 'Simpan data terlebih dahulu sebelum mencetak RM 4P1.', 'warning');
                    return;
                }
                const url = "{{ route('kriteria-masuk-icu.print') }}?id=" + encodeURIComponent(id);
                window.open(url, '_blank');
            }

            function kmiBukaAuditLog() {
                if (typeof window.ERM_CAN_ACCESS_AUDIT !== 'undefined' && !window.ERM_CAN_ACCESS_AUDIT) {
                    Swal.fire('Akses Ditolak', 'Anda tidak memiliki hak akses untuk melihat Audit Log.', 'warning');
                    return;
                }
                if (typeof window.showAuditLog === 'function') {
                    window.showAuditLog({
                        no_rawat: kmiState.noRawat,
                        table: ['rsia_kriteria_masuk_icu', 'rsia_kriteria_masuk_icu_detail'],
                    }, {
                        no_rawat: kmiState.noRawat,
                        title: 'Log Audit Kriteria Pasien Masuk ICU (RM 4P1)',
                    });
                } else {
                    Swal.fire('Info', 'Komponen Audit Log belum termuat di halaman ini.', 'info');
                }
            }

            // Export handlers to global scope
            window.showModalKriteriaMasukIcu = showModalKriteriaMasukIcu;
            window.kmiResetModal = kmiResetModal;
            window.kmiOnUnitChange = kmiOnUnitChange;
            window.kmiOnPrioritasChange = kmiOnPrioritasChange;
            window.kmiClearChecks = kmiClearChecks;
            window.kmiUpdateCheckState = kmiUpdateCheckState;
            window.kmiPilihRiwayat = kmiPilihRiwayat;
            window.kmiModeBaru = kmiModeBaru;
            window.kmiToggleCpptPicker = kmiToggleCpptPicker;
            window.kmiTarikDataAwal = kmiTarikDataAwal;
            window.kmiSimpanData = kmiSimpanData;
            window.kmiSimpanDefaultPj = kmiSimpanDefaultPj;
            window.kmiHapusData = kmiHapusData;
            window.kmiCetakPdf = kmiCetakPdf;
            window.kmiBukaAuditLog = kmiBukaAuditLog;
        })(window, jQuery);
    </script>
@endpush
