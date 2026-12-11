@php
    $kmnDokterList = \App\Models\Dokter::where('status', '1')
        ->orderBy('nm_dokter', 'asc')
        ->get(['kd_dokter', 'nm_dokter']);
    $kmnCatalog = \App\Http\Controllers\RsiaKriteriaMasukNicuController::getCatalog();
    $kmnPegawaiLogin = session()->get('pegawai');
    $kmnLoginNik = trim((string) ($kmnPegawaiLogin->nik ?? ''));
    $kmnLoginNama = trim((string) ($kmnPegawaiLogin->nama ?? ''));
    $kmnCanAudit = \App\Models\RsiaErmMenu::canAccessAudit($kmnPegawaiLogin);

    $kmnGroupIcons = [
        'KESADARAN' => 'bi-emoji-dizzy',
        'AIRWAY' => 'bi-lungs',
        'BREATHING' => 'bi-wind',
        'CIRCULATION' => 'bi-activity',
        'PEMERIKSAAN PENUNJANG' => 'bi-eyedropper',
        'KRITERIA LAIN' => 'bi-clipboard2-pulse',
    ];
@endphp

@push('style')
    <style>
        #modalKriteriaMasukNicu .modal-content {
            border: none;
            background: #f1f5f9;
            overflow: hidden;
        }

        #modalKriteriaMasukNicu .kmn-header {
            background: linear-gradient(135deg, #431407 0%, #b45309 55%, #d97706 100%);
            color: #ffffff;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        #modalKriteriaMasukNicu .kmn-header .btn-close {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.16);
            filter: invert(1) grayscale(100%) brightness(200%);
            opacity: 0.92;
            margin: 0 !important;
        }

        #modalKriteriaMasukNicu .kmn-unit-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.4px;
            background: #fef3c7;
            color: #92400e;
        }

        #modalKriteriaMasukNicu .kmn-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            margin-bottom: 14px;
            overflow: hidden;
        }

        #modalKriteriaMasukNicu .kmn-card-hdr {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 9px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        #modalKriteriaMasukNicu .kmn-card-title {
            font-size: 12.5px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: 0.2px;
            margin: 0;
        }

        #modalKriteriaMasukNicu .kmn-patient-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px 16px;
            font-size: 12px;
        }

        #modalKriteriaMasukNicu .kmn-col-alamat {
            grid-column: span 2;
        }

        @media (max-width: 991.98px) {
            #modalKriteriaMasukNicu .kmn-patient-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            #modalKriteriaMasukNicu .kmn-col-alamat {
                grid-column: span 1;
            }
        }

        @media (max-width: 575.98px) {
            #modalKriteriaMasukNicu .kmn-patient-grid {
                grid-template-columns: 1fr;
            }
        }

        #modalKriteriaMasukNicu .kmn-meta-lbl {
            display: block;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #64748b;
            margin-bottom: 1px;
        }

        #modalKriteriaMasukNicu .kmn-meta-val {
            font-weight: 700;
            color: #0f172a;
        }

        #modalKriteriaMasukNicu .kmn-col-box {
            border-radius: 10px;
            border: 1px solid #fde68a;
            border-top: 4px solid #d97706;
            background: #fffdf7;
            padding: 12px;
            height: 100%;
        }

        #modalKriteriaMasukNicu .kmn-subgrp-hdr {
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            color: #92400e;
            padding: 5px 9px;
            border-radius: 6px;
            background: #fef3c7;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        #modalKriteriaMasukNicu .kmn-check-item {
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

        #modalKriteriaMasukNicu .kmn-check-item:last-child {
            margin-bottom: 0;
        }

        #modalKriteriaMasukNicu .kmn-check-item:hover {
            border-color: #f59e0b;
            background: #fffbeb;
        }

        #modalKriteriaMasukNicu .kmn-check-item.is-checked {
            border-color: #16a34a;
            background: #f0fdf4;
        }

        #modalKriteriaMasukNicu .kmn-check-item input[type="checkbox"] {
            width: 17px;
            height: 17px;
            margin-top: 2px;
            flex-shrink: 0;
            cursor: pointer;
        }

        #modalKriteriaMasukNicu .select2-container--default .select2-selection--single {
            height: 34px;
            border-color: #ced4da;
            border-radius: 6px;
            display: flex;
            align-items: center;
        }

        #modalKriteriaMasukNicu .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 32px;
            font-size: 12.5px;
        }

        #modalKriteriaMasukNicu .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 32px;
        }

        #modalKriteriaMasukNicu .kmn-cppt-picker {
            border: 1px solid #fde68a;
            background: #fffbeb;
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 8px;
        }

        #modalKriteriaMasukNicu .kmn-cppt-list {
            max-height: 210px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        #modalKriteriaMasukNicu .kmn-cppt-option {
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

        #modalKriteriaMasukNicu .kmn-cppt-option:hover {
            border-color: #d97706;
            background: #f8fafc;
        }

        #modalKriteriaMasukNicu .kmn-cppt-option.is-selected {
            border-color: #d97706;
            background: #fef3c7;
        }
    </style>
@endpush

<div class="modal fade" id="modalKriteriaMasukNicu" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-fullscreen-lg-down">
        <div class="modal-content">
            <!-- Header Modal -->
            <div class="kmn-header">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div class="rounded-3 bg-white bg-opacity-10 p-2 d-flex align-items-center justify-content-center"
                        style="width:40px;height:40px;">
                        <i class="bi bi-bandaid-fill fs-5 text-white"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h5 class="mb-0 fw-bold" style="font-size:15.5px;">
                                KRITERIA PASIEN MASUK NICU
                            </h5>
                            <span class="kmn-unit-pill">NICU</span>
                            <span class="badge bg-light text-dark font-monospace" style="font-size:10.5px;">RM
                                4P3</span>
                        </div>
                        <small class="text-white-50" id="kmn_header_subinfo" style="font-size:11.5px;">
                            Memuat data pasien...
                        </small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    @if ($kmnCanAudit)
                        <button type="button" class="btn btn-outline-light btn-sm fw-semibold"
                            onclick="kmnBukaAuditLog()" title="Riwayat Audit Perubahan Data NICU">
                            <i class="bi bi-shield-check me-1"></i> Log Audit
                        </button>
                    @endif
                    <button type="button" class="btn btn-light btn-sm fw-bold text-dark" id="kmn_btn_cetak"
                        onclick="kmnCetakPdf()" disabled title="Simpan formulir terlebih dahulu untuk mencetak dokumen">
                        <i class="bi bi-printer-fill me-1 text-primary"></i> Cetak Dokumen
                    </button>
                    <button type="button" class="btn btn-success btn-sm fw-bold px-3 shadow-sm" id="kmn_btn_simpan_top"
                        onclick="kmnSimpanData()">
                        <i class="bi bi-save2-fill me-1"></i> Simpan
                    </button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <!-- Body Modal -->
            <div class="modal-body p-3">
                <form id="kmn_form" onsubmit="return false;">
                    <input type="hidden" id="kmn_id" name="id" value="">
                    <input type="hidden" id="kmn_no_rawat" name="no_rawat" value="">
                    <input type="hidden" id="kmn_usia_saat_masuk" name="usia_saat_masuk" value="">

                    <!-- Toolbar Riwayat & Aksi Cepat -->
                    <div class="kmn-card">
                        <div
                            class="p-2 px-3 d-flex align-items-center justify-content-between flex-wrap gap-2 bg-white">
                            <div class="d-flex align-items-center gap-2 flex-wrap flex-grow-1">
                                <span
                                    class="badge bg-warning bg-opacity-10 text-warning-emphasis border border-warning-subtle fw-bold"
                                    style="font-size:11px;">
                                    <i class="bi bi-clock-history me-1"></i> Riwayat Pengajuan NICU
                                </span>
                                <select id="kmn_riwayat_select" class="form-select form-select-sm"
                                    style="max-width:360px;" onchange="kmnPilihRiwayat(this.value)">
                                    <option value="">-- Pengajuan Baru --</option>
                                </select>
                                <button type="button" class="btn btn-outline-primary btn-sm fw-semibold"
                                    onclick="kmnModeBaru()">
                                    <i class="bi bi-plus-circle me-1"></i> Baru
                                </button>
                                <button type="button" class="btn btn-primary btn-sm fw-semibold" id="kmn_btn_cetak_bar"
                                    onclick="kmnCetakPdf()" disabled
                                    title="Simpan formulir terlebih dahulu untuk mencetak dokumen">
                                    <i class="bi bi-printer-fill me-1"></i> Cetak RM 4P3
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-sm fw-semibold d-none"
                                    id="kmn_btn_hapus" onclick="kmnHapusData()">
                                    <i class="bi bi-trash me-1"></i> Hapus
                                </button>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border d-none"
                                    id="kmn_hapus_locked_badge" style="font-size:10.5px;">
                                    <i class="bi bi-lock-fill me-1"></i><span id="kmn_hapus_locked_text">Hanya pengisi
                                        yang dapat menghapus</span>
                                </span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-outline-secondary btn-sm fw-semibold"
                                    onclick="kmnTarikDataAwal(true)"
                                    title="Tarik ulang Kondisi Pasien dari CPPT terakhir & Diagnosis Medis dari Pemeriksaan/Asesmen">
                                    <i class="bi bi-arrow-repeat me-1"></i> Tarik CPPT &amp; Asesmen
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Identitas Pasien -->
                    <div class="kmn-card">
                        <div class="kmn-card-hdr">
                            <h6 class="kmn-card-title">
                                <i class="bi bi-person-vcard-fill text-warning me-1"></i> Identitas Pasien
                            </h6>
                            <span
                                class="badge bg-warning bg-opacity-10 text-warning-emphasis border border-warning-subtle"
                                style="font-size:11px;">
                                Unit Intensif: NICU (Neonatus Intensive Care Unit)
                            </span>
                        </div>
                        <div class="p-3">
                            <div class="kmn-patient-grid">
                                <div>
                                    <span class="kmn-meta-lbl">No. Rekam Medis</span>
                                    <span class="kmn-meta-val font-monospace" id="kmn_info_no_rm">-</span>
                                </div>
                                <div>
                                    <span class="kmn-meta-lbl">Nama Pasien</span>
                                    <span class="kmn-meta-val" id="kmn_info_nama">-</span>
                                </div>
                                <div>
                                    <span class="kmn-meta-lbl">Tgl. Lahir &amp; Usia</span>
                                    <span class="kmn-meta-val">
                                        <span id="kmn_info_tgl_lahir">-</span>
                                        <span class="badge bg-warning text-dark ms-1" id="kmn_info_usia">-</span>
                                    </span>
                                </div>
                                <div>
                                    <span class="kmn-meta-lbl">Jenis Kelamin</span>
                                    <span class="kmn-meta-val" id="kmn_info_jk">-</span>
                                </div>
                                <div>
                                    <span class="kmn-meta-lbl">No. Rawat</span>
                                    <span class="kmn-meta-val font-monospace" id="kmn_info_no_rawat">-</span>
                                </div>
                                <div>
                                    <span class="kmn-meta-lbl">Ruang / Poli Asal</span>
                                    <span class="kmn-meta-val" id="kmn_info_ruang_asal">-</span>
                                </div>
                                <div class="kmn-col-alamat">
                                    <span class="kmn-meta-lbl">Alamat</span>
                                    <span class="kmn-meta-val fw-normal" id="kmn_info_alamat">-</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 1: PENGAJUAN MASUK RUANG NICU -->
                    <div class="kmn-card">
                        <div class="kmn-card-hdr">
                            <h6 class="kmn-card-title">
                                <i class="bi bi-file-medical-fill text-warning me-1"></i>
                                Pengajuan Masuk Ruang NICU
                            </h6>
                            <button type="button" class="btn btn-outline-primary btn-sm fw-semibold"
                                id="kmn_btn_toggle_cppt" onclick="kmnToggleCpptPicker()">
                                <i class="bi bi-journal-medical me-1"></i>Pilih dari CPPT
                                <span class="badge bg-primary ms-1" id="kmn_cppt_count_badge">0</span>
                            </button>
                        </div>
                        <div class="p-3">
                            <div class="row g-3">
                                <div class="col-md-7">
                                    <div
                                        class="d-flex align-items-center justify-content-between gap-2 mb-1 flex-wrap">
                                        <label for="kmn_kondisi_pasien" class="form-label fw-bold small mb-0">
                                            Bersama ini kami hadapkan pasien dengan kondisi:
                                        </label>
                                        <span class="badge bg-info bg-opacity-10 text-primary border d-none"
                                            id="kmn_sumber_kondisi_badge" style="font-size:10px;"></span>
                                    </div>
                                    <div class="kmn-cppt-picker d-none" id="kmn_cppt_picker_box">
                                        <div
                                            class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-1">
                                            <span class="fw-bold small text-warning-emphasis">
                                                <i class="bi bi-ui-radios me-1"></i>
                                                Pilih Item Pemeriksaan CPPT untuk Ditarik:
                                            </span>
                                            <button type="button"
                                                class="btn btn-sm btn-link text-muted p-0 text-decoration-none"
                                                style="font-size:11px;" onclick="kmnToggleCpptPicker(false)">
                                                <i class="bi bi-x-lg"></i> Tutup
                                            </button>
                                        </div>
                                        <div class="kmn-cppt-list" id="kmn_cppt_list">
                                            <div class="small text-muted fst-italic py-2 text-center">
                                                Belum ada data pemeriksaan CPPT pada pasien ini.
                                            </div>
                                        </div>
                                    </div>
                                    <textarea id="kmn_kondisi_pasien" name="kondisi_pasien" rows="4" class="form-control form-control-sm"
                                        placeholder="Default kosong — ketik kondisi pasien atau klik 'Pilih dari CPPT' untuk menarik dari item pemeriksaan..."></textarea>
                                </div>
                                <div class="col-md-5">
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                        <label for="kmn_diagnosis_medis" class="form-label fw-bold small mb-0">
                                            Diagnosis Medis:
                                        </label>
                                        <span class="badge bg-success bg-opacity-10 text-success border d-none"
                                            id="kmn_sumber_diagnosis_badge" style="font-size:10px;"></span>
                                    </div>
                                    <textarea id="kmn_diagnosis_medis" name="diagnosis_medis" rows="4" class="form-control form-control-sm"
                                        placeholder="Otomatis ditarik dari pemeriksaan / asesmen (dapat disunting)..."></textarea>
                                </div>
                            </div>

                            <div class="alert alert-light border mt-3 mb-3 py-2 px-3 small">
                                <i class="bi bi-info-circle-fill text-warning me-1"></i>
                                <em>Mohon Penatalaksanaan selanjutnya dapat dilakukan di ruang
                                    <strong>NICU</strong>.</em>
                            </div>

                            <!-- Tanda Tangan Atas: Dokter Pengaju & Pengisi Permohonan -->
                            <div class="p-3 rounded-3 border bg-light">
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-2 col-6">
                                        <label for="kmn_tanggal"
                                            class="form-label small fw-semibold mb-1">Tanggal</label>
                                        <input type="date" id="kmn_tanggal" name="tanggal"
                                            class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
                                    </div>
                                    <div class="col-md-2 col-6">
                                        <label for="kmn_jam" class="form-label small fw-semibold mb-1">Jam
                                            (WIB)</label>
                                        <input type="time" id="kmn_jam" name="jam"
                                            class="form-control form-control-sm" value="{{ date('H:i') }}">
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <label for="kmn_kd_dokter_pengaju" class="form-label small fw-semibold mb-1">
                                            Dokter Pengaju (DPJP / Dokter Jaga) <span class="text-danger">*</span>
                                        </label>
                                        <select id="kmn_kd_dokter_pengaju" name="kd_dokter_pengaju"
                                            class="form-select form-select-sm" style="width:100%;">
                                            <option value="">-- Pilih Dokter Jaga / DPJP --</option>
                                            @foreach ($kmnDokterList as $dok)
                                                <option value="{{ $dok->kd_dokter }}">{{ $dok->nm_dokter }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <label for="kmn_pengisi_display" class="form-label small fw-semibold mb-1">
                                            <i class="bi bi-lock-fill text-secondary me-1"></i>Pengisi Permohonan
                                        </label>
                                        <input type="text" id="kmn_pengisi_display"
                                            class="form-control form-control-sm bg-white text-dark fw-semibold"
                                            value="{{ $kmnLoginNama ? $kmnLoginNama . ($kmnLoginNik ? ' (' . $kmnLoginNik . ')' : '') : '-' }}"
                                            readonly disabled
                                            title="Otomatis dari akun yang login dan tidak dapat diubah">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 2: PERSETUJUAN DOKTER PENANGGUNG JAWAB NICU (3 KOLOM RESMI RM 4P3) -->
                    <div class="kmn-card">
                        <div class="kmn-card-hdr">
                            <h6 class="kmn-card-title">
                                <i class="bi bi-ui-checks text-success me-1"></i>
                                PERSETUJUAN DOKTER PENANGGUNG JAWAB NICU
                            </h6>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle"
                                    id="kmn_badge_count_checked" style="font-size:11px;">
                                    0 kriteria dipilih (minimal 1 wajib)
                                </span>
                                <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2"
                                    style="font-size:11px;" onclick="kmnClearAllChecks()">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Checklist
                                </button>
                            </div>
                        </div>
                        <div class="p-3">
                            <div class="row g-3">
                                @foreach ([1, 2, 3] as $colNum)
                                    @php $colGroups = $kmnCatalog['columns'][$colNum] ?? []; @endphp
                                    <div class="col-lg-4">
                                        <div class="kmn-col-box">
                                            @foreach ($colGroups as $grpName => $grpItems)
                                                @if (!empty($grpItems))
                                                    <div class="mb-3">
                                                        <div class="kmn-subgrp-hdr">
                                                            <span>
                                                                <i
                                                                    class="bi {{ $kmnGroupIcons[$grpName] ?? 'bi-check2-square' }} me-1"></i>
                                                                {{ $grpName }}
                                                            </span>
                                                            <span
                                                                class="badge bg-white text-warning-emphasis border">{{ count($grpItems) }}</span>
                                                        </div>
                                                        @foreach ($grpItems as $item)
                                                            <label class="kmn-check-item"
                                                                for="kmn_chk_{{ $item['kode_kriteria'] }}">
                                                                <input type="checkbox"
                                                                    class="form-check-input kmn-chk-input"
                                                                    id="kmn_chk_{{ $item['kode_kriteria'] }}"
                                                                    data-kelompok="{{ $item['kelompok'] }}"
                                                                    value="{{ $item['kode_kriteria'] }}"
                                                                    onchange="kmnUpdateCheckState()">
                                                                <span class="small text-dark"
                                                                    style="font-size:12.2px;line-height:1.38;">
                                                                    {{ $item['uraian_kriteria'] }}
                                                                </span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="alert alert-danger py-2 px-3 mt-2 mb-0 small d-none" id="kmn_err_checklist">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                Minimal pilih <strong>1 checklist kriteria masuk NICU</strong> sebelum menyimpan.
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 3: KETERANGAN & PERSETUJUAN DPJP INTENSIF / PJ NICU -->
                    <div class="kmn-card mb-0">
                        <div class="kmn-card-hdr">
                            <h6 class="kmn-card-title">
                                <i class="bi bi-chat-square-text-fill text-warning me-1"></i>
                                Keterangan &amp; Persetujuan DPJP Intensif
                            </h6>
                        </div>
                        <div class="p-3">
                            <div class="mb-3">
                                <label for="kmn_keterangan" class="form-label fw-bold small mb-1">
                                    Keterangan <span class="text-muted fw-normal">(Catatan klinis / instruksi DPJP
                                        Intensif)</span>
                                </label>
                                <textarea id="kmn_keterangan" name="keterangan" rows="3" class="form-control form-control-sm"
                                    placeholder="Tuliskan keterangan klinis, keputusan masuk/observasi, instruksi awal, atau catatan khusus bayi..."></textarea>
                            </div>

                            <!-- Tanda Tangan Bawah: DPJP Intensif / PJ NICU (Default Dinamis) -->
                            <div class="p-3 rounded-3 border bg-light">
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-2 col-6">
                                        <label for="kmn_tanggal_persetujuan"
                                            class="form-label small fw-semibold mb-1">
                                            Tgl. Persetujuan
                                        </label>
                                        <input type="date" id="kmn_tanggal_persetujuan" name="tanggal_persetujuan"
                                            class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
                                    </div>
                                    <div class="col-md-2 col-6">
                                        <label for="kmn_jam_persetujuan" class="form-label small fw-semibold mb-1">
                                            Jam (WIB)
                                        </label>
                                        <input type="time" id="kmn_jam_persetujuan" name="jam_persetujuan"
                                            class="form-control form-control-sm" value="{{ date('H:i') }}">
                                    </div>
                                    <div class="col-md-5 col-12">
                                        <label for="kmn_kd_dokter_pj" class="form-label small fw-semibold mb-1">
                                            DPJP Intensif / Dokter PJ NICU <span class="text-danger">*</span>
                                        </label>
                                        <select id="kmn_kd_dokter_pj" name="kd_dokter_pj"
                                            class="form-select form-select-sm" style="width:100%;">
                                            <option value="">-- Pilih Dokter PJ NICU --</option>
                                            @foreach ($kmnDokterList as $dok)
                                                <option value="{{ $dok->kd_dokter }}">{{ $dok->nm_dokter }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 col-12">
                                        <button type="button"
                                            class="btn btn-outline-primary btn-sm w-100 fw-semibold"
                                            id="kmn_btn_set_default_pj" onclick="kmnSimpanDefaultPj()"
                                            title="Simpan dokter terpilih sebagai default PJ NICU (dinamis tersimpan di database)">
                                            <i class="bi bi-star-fill me-1 text-warning"></i>
                                            Jadikan Default PJ NICU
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
                    Checklist minimal 1 kriteria wajib dipilih.
                </small>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-light border btn-sm px-3" data-bs-dismiss="modal">
                        Tutup
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm fw-bold" id="kmn_btn_cetak_footer"
                        onclick="kmnCetakPdf()" disabled
                        title="Simpan formulir terlebih dahulu untuk mencetak dokumen">
                        <i class="bi bi-printer-fill me-1"></i> Cetak Dokumen RM 4P3
                    </button>
                    <button type="button" class="btn btn-success btn-sm fw-bold px-4" id="kmn_btn_simpan_footer"
                        onclick="kmnSimpanData()">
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

            const kmnState = {
                noRawat: '',
                records: [],
                pasien: null,
                prefill: null,
                currentUser: {
                    nik: @json($kmnLoginNik),
                    nama: @json($kmnLoginNama),
                },
                defaultPj: {
                    kd_dokter: '',
                    nm_dokter: 'dr. Sutrisno',
                },
                select2Ready: false,
            };

            function kmnFormatUserLabel(nama, nik) {
                const n = String(nama || '').trim();
                const k = String(nik || '').trim();
                if (n && k) return `${n} (${k})`;
                return n || k || '-';
            }

            function kmnSetPengisiDisplay(nama, nik) {
                $('#kmn_pengisi_display').val(kmnFormatUserLabel(nama, nik));
            }

            function kmnSyncYthPjLabel() {
                const selectedText = $('#kmn_kd_dokter_pj option:selected').text() || '';
                const val = $('#kmn_kd_dokter_pj').val() || '';
                $('#kmn_yth_dokter_pj').text(val ? selectedText : (kmnState.defaultPj?.nm_dokter || '-'));
            }

            function kmnInitSelect2() {
                if (kmnState.select2Ready || !$.fn.select2) return;
                const $modal = $('#modalKriteriaMasukNicu');
                $('#kmn_kd_dokter_pengaju').select2({
                    dropdownParent: $modal,
                    width: '100%',
                    placeholder: '-- Pilih Dokter Jaga / DPJP --',
                    allowClear: true,
                });
                $('#kmn_kd_dokter_pj').select2({
                    dropdownParent: $modal,
                    width: '100%',
                    placeholder: '-- Pilih Dokter PJ NICU --',
                    allowClear: true,
                }).on('change', function() {
                    kmnSyncYthPjLabel();
                });
                kmnState.select2Ready = true;
            }

            function kmnFormatTanggalId(ymd) {
                if (!ymd || String(ymd).startsWith('0000')) return '-';
                const parts = String(ymd).slice(0, 10).split('-');
                if (parts.length !== 3) return ymd;
                return `${parts[2]}-${parts[1]}-${parts[0]}`;
            }

            function kmnSetSelectVal(selector, val) {
                const $el = $(selector);
                if (val && $el.find(`option[value="${String(val).replace(/"/g, '\\"')}"]`).length === 0) {
                    $el.append(new Option(val, val, true, true));
                }
                $el.val(val || '').trigger('change');
            }

            function kmnEscapeHtml(str) {
                return String(str || '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function kmnRenderCpptPicker(list) {
                kmnState.cpptList = Array.isArray(list) ? list : [];
                $('#kmn_cppt_count_badge').text(kmnState.cpptList.length);

                const $list = $('#kmn_cppt_list');
                $list.empty();

                if (kmnState.cpptList.length === 0) {
                    $list.html(
                        '<div class="small text-muted fst-italic py-2 text-center">Belum ada data pemeriksaan CPPT pada pasien ini.</div>'
                        );
                    return;
                }

                kmnState.cpptList.forEach(function(item, idx) {
                    const radioId = `kmn_cppt_radio_${idx}`;
                    const $row = $(`
                        <label class="kmn-cppt-option" for="${radioId}">
                            <input type="radio" class="form-check-input mt-1 flex-shrink-0" name="kmn_cppt_kondisi_choice"
                                id="${radioId}" value="${idx}">
                            <div class="flex-grow-1" style="min-width:0;">
                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1" style="font-size:11px;">
                                    <span class="badge bg-warning bg-opacity-25 text-warning-emphasis">${kmnEscapeHtml(item.sumber)}</span>
                                    <strong class="text-dark font-monospace">${kmnEscapeHtml(item.tgl_label)}</strong>
                                    <span class="text-muted">&bull; ${kmnEscapeHtml(item.petugas_nama)}</span>
                                </div>
                                <div class="small text-dark" style="white-space:pre-line;font-size:11.5px;">${kmnEscapeHtml(item.teks_kondisi)}</div>
                            </div>
                        </label>
                    `);

                    $row.find('input[type="radio"]').on('change', function() {
                        $('#kmn_cppt_list .kmn-cppt-option').removeClass('is-selected');
                        $row.addClass('is-selected');
                        $('#kmn_kondisi_pasien').val(item.teks_kondisi || '');
                        const srcTxt = `${item.sumber || 'CPPT'} (${item.tgl_label || ''})`;
                        $('#kmn_sumber_kondisi_badge').removeClass('d-none').text(`Sumber: ${srcTxt}`);
                    });

                    $list.append($row);
                });
            }

            function kmnToggleCpptPicker(forceState) {
                const $box = $('#kmn_cppt_picker_box');
                if (typeof forceState === 'boolean') {
                    $box.toggleClass('d-none', !forceState);
                } else {
                    $box.toggleClass('d-none');
                }
            }

            function kmnResetModal() {
                kmnState.noRawat = '';
                kmnState.records = [];
                kmnState.pasien = null;
                kmnState.prefill = null;
                kmnState.cpptList = [];
                $('#kmn_cppt_picker_box').addClass('d-none');
                $('#kmn_cppt_count_badge').text('0');
                $('#kmn_cppt_list').empty();

                $('#kmn_id').val('');
                $('#kmn_no_rawat').val('');
                $('#kmn_usia_saat_masuk').val('');

                $('#kmn_riwayat_select').empty().append('<option value="">-- Pengajuan Baru --</option>').val('');
                $('#kmn_info_no_rm, #kmn_info_nama, #kmn_info_tgl_lahir, #kmn_info_usia, #kmn_info_jk, #kmn_info_no_rawat, #kmn_info_ruang_asal, #kmn_info_alamat')
                    .text('-');
                $('#kmn_header_subinfo').text('Memuat data pasien...');

                $('#kmn_sumber_kondisi_badge, #kmn_sumber_diagnosis_badge').addClass('d-none').text('');
                $('#kmn_kondisi_pasien, #kmn_diagnosis_medis, #kmn_keterangan').val('');

                const nowDate = '{{ date('Y-m-d') }}';
                const nowTime = '{{ date('H:i') }}';
                $('#kmn_tanggal, #kmn_tanggal_persetujuan').val(nowDate);
                $('#kmn_jam, #kmn_jam_persetujuan').val(nowTime);

                $('#kmn_kd_dokter_pengaju').val('').trigger('change');
                $('#kmn_kd_dokter_pj').val('').trigger('change');

                $('#modalKriteriaMasukNicu .kmn-chk-input').prop('checked', false);
                $('#kmn_err_checklist').addClass('d-none');

                kmnUpdateCheckState();
                kmnSetPengisiDisplay(kmnState.currentUser.nama, kmnState.currentUser.nik);
                kmnSyncYthPjLabel();
                kmnToggleActionButtons(null);

                $('#modalKriteriaMasukNicu .modal-body').scrollTop(0);
            }

            function kmnClearAllChecks() {
                $('#modalKriteriaMasukNicu .kmn-chk-input').prop('checked', false);
                kmnUpdateCheckState();
            }

            function kmnGetCheckedItems() {
                const selected = [];
                $('#modalKriteriaMasukNicu .kmn-chk-input:checked').each(function() {
                    selected.push($(this).val());
                });
                return selected;
            }

            function kmnUpdateCheckState() {
                $('#modalKriteriaMasukNicu .kmn-chk-input').each(function() {
                    $(this).closest('.kmn-check-item').toggleClass('is-checked', this.checked);
                });

                const selected = kmnGetCheckedItems();
                const $badge = $('#kmn_badge_count_checked');
                if (selected.length > 0) {
                    $badge
                        .removeClass('bg-danger bg-opacity-10 text-danger border-danger-subtle')
                        .addClass('bg-success bg-opacity-10 text-success border-success-subtle')
                        .text(`${selected.length} kriteria dipilih`);
                    $('#kmn_err_checklist').addClass('d-none');
                } else {
                    $badge
                        .removeClass('bg-success bg-opacity-10 text-success border-success-subtle')
                        .addClass('bg-danger bg-opacity-10 text-danger border-danger-subtle')
                        .text('0 kriteria dipilih (minimal 1 wajib)');
                }
            }

            function kmnToggleActionButtons(rec) {
                const hasRecord = !!(rec && rec.id);
                const $printBtns = $('#kmn_btn_cetak, #kmn_btn_cetak_bar, #kmn_btn_cetak_footer');
                $printBtns.prop('disabled', !hasRecord)
                    .attr('title', hasRecord ?
                        'Cetak dokumen Checklist Pasien Masuk NICU (RM 4P3)' :
                        'Simpan formulir terlebih dahulu untuk mencetak dokumen');

                if (!hasRecord) {
                    $('#kmn_btn_hapus').addClass('d-none');
                    $('#kmn_hapus_locked_badge').addClass('d-none');
                    return;
                }

                const ownerNik = String(rec.nip_petugas || '').trim();
                const ownerNama = String(rec.nm_petugas || rec.petugas?.nama || ownerNik || 'pengisi awal').trim();
                const canDelete = kmnState.currentUser.nik !== '' && ownerNik !== '' && ownerNik === kmnState
                    .currentUser.nik;

                $('#kmn_btn_hapus').toggleClass('d-none', !canDelete);
                $('#kmn_hapus_locked_badge').toggleClass('d-none', canDelete);
                if (!canDelete) {
                    $('#kmn_hapus_locked_text').text(`Hapus khusus pengisi: ${ownerNama}`);
                }
            }

            function kmnRenderPatientInfo(pasien) {
                if (!pasien) return;
                $('#kmn_info_no_rm').text(pasien.no_rkm_medis || '-');
                $('#kmn_info_nama').text(pasien.nm_pasien || '-');
                $('#kmn_info_tgl_lahir').text(kmnFormatTanggalId(pasien.tgl_lahir));
                $('#kmn_info_usia').text(pasien.usia_label || '-');
                $('#kmn_info_jk').text(pasien.jk === 'L' ? 'Laki-laki (L)' : (pasien.jk === 'P' ? 'Perempuan (P)' :
                    '-'));
                $('#kmn_info_no_rawat').text(pasien.no_rawat || kmnState.noRawat);
                $('#kmn_info_ruang_asal').text(pasien.ruang_asal || '-');
                $('#kmn_info_alamat').text(pasien.alamat || '-');
                $('#kmn_usia_saat_masuk').val(pasien.usia_label || '');
                $('#kmn_header_subinfo').text(
                    `${pasien.nm_pasien || '-'} • RM: ${pasien.no_rkm_medis || '-'} • Usia: ${pasien.usia_label || '-'} • No. Rawat: ${pasien.no_rawat || kmnState.noRawat}`
                );
            }

            function kmnPopulateRiwayatSelect(records, activeId) {
                const $sel = $('#kmn_riwayat_select');
                $sel.empty().append('<option value="">-- Pengajuan Baru --</option>');
                (records || []).forEach(function(rec, idx) {
                    const tgl = kmnFormatTanggalId(rec.tanggal);
                    const jam = rec.jam ? String(rec.jam).slice(0, 5) : '';
                    const pengisi = rec.nm_petugas || rec.petugas?.nama || rec.nip_petugas || '-';
                    const jml = rec.jumlah_kriteria ?? (Array.isArray(rec.kriteria_dipilih) ? rec
                        .kriteria_dipilih.length : 0);
                    const label =
                        `#${records.length - idx} • NICU (${jml} kriteria) • ${tgl} ${jam} • ${pengisi}`;
                    $sel.append(new Option(label, rec.id));
                });
                $sel.val(activeId ? String(activeId) : '');
            }

            function kmnFillFormFromRecord(rec) {
                if (!rec) {
                    kmnModeBaru();
                    return;
                }
                $('#kmn_id').val(rec.id || '');
                $('#kmn_no_rawat').val(rec.no_rawat || kmnState.noRawat);
                $('#kmn_usia_saat_masuk').val(rec.usia_saat_masuk || (kmnState.pasien?.usia_label || ''));

                $('#kmn_tanggal').val(rec.tanggal ? String(rec.tanggal).slice(0, 10) : '{{ date('Y-m-d') }}');
                $('#kmn_jam').val(rec.jam ? String(rec.jam).slice(0, 5) : '{{ date('H:i') }}');
                $('#kmn_kondisi_pasien').val(rec.kondisi_pasien || '');
                $('#kmn_diagnosis_medis').val(rec.diagnosis_medis || '');
                kmnSetSelectVal('#kmn_kd_dokter_pengaju', rec.kd_dokter_pengaju || '');

                $('#modalKriteriaMasukNicu .kmn-chk-input').prop('checked', false);
                const chosen = Array.isArray(rec.kriteria_dipilih) ? rec.kriteria_dipilih : [];
                chosen.forEach(function(key) {
                    $(`#kmn_chk_${key}`).prop('checked', true);
                });
                kmnUpdateCheckState();

                $('#kmn_keterangan').val(rec.keterangan || '');
                $('#kmn_tanggal_persetujuan').val(rec.tanggal_persetujuan ? String(rec.tanggal_persetujuan).slice(0,
                    10) : (rec.tanggal || '{{ date('Y-m-d') }}'));
                $('#kmn_jam_persetujuan').val(rec.jam_persetujuan ? String(rec.jam_persetujuan).slice(0, 5) : (rec.jam ?
                    String(rec.jam).slice(0, 5) : '{{ date('H:i') }}'));
                kmnSetSelectVal('#kmn_kd_dokter_pj', rec.kd_dokter_pj || '');
                kmnSyncYthPjLabel();

                const pengisiNama = rec.nm_petugas || rec.petugas?.nama || '';
                const pengisiNik = rec.nip_petugas || '';
                kmnSetPengisiDisplay(pengisiNama || kmnState.currentUser.nama, pengisiNik || kmnState.currentUser.nik);

                kmnToggleActionButtons(rec);
            }

            function kmnModeBaru() {
                const pre = kmnState.prefill || {};

                $('#kmn_id').val('');
                $('#kmn_riwayat_select').val('');
                $('#kmn_no_rawat').val(kmnState.noRawat);
                $('#kmn_usia_saat_masuk').val(pre.usia_saat_masuk || kmnState.pasien?.usia_label || '');

                $('#kmn_tanggal').val(pre.tanggal || '{{ date('Y-m-d') }}');
                $('#kmn_jam').val(pre.jam || '{{ date('H:i') }}');
                $('#kmn_kondisi_pasien').val('');
                $('#kmn_sumber_kondisi_badge').addClass('d-none').text('');
                $('#kmn_cppt_picker_box').addClass('d-none');
                $('#kmn_cppt_list input[type="radio"]').prop('checked', false);
                $('#kmn_cppt_list .kmn-cppt-option').removeClass('is-selected');
                $('#kmn_diagnosis_medis').val(pre.diagnosis_medis || '');
                kmnSetSelectVal('#kmn_kd_dokter_pengaju', pre.kd_dokter_pengaju || '');

                $('#modalKriteriaMasukNicu .kmn-chk-input').prop('checked', false);
                kmnUpdateCheckState();

                $('#kmn_keterangan').val('');
                $('#kmn_tanggal_persetujuan').val(pre.tanggal || '{{ date('Y-m-d') }}');
                $('#kmn_jam_persetujuan').val(pre.jam || '{{ date('H:i') }}');

                if (kmnState.defaultPj?.kd_dokter) {
                    kmnSetSelectVal('#kmn_kd_dokter_pj', kmnState.defaultPj.kd_dokter);
                } else {
                    $('#kmn_kd_dokter_pj').val('').trigger('change');
                }
                kmnSyncYthPjLabel();

                kmnSetPengisiDisplay(kmnState.currentUser.nama, kmnState.currentUser.nik);
                kmnToggleActionButtons(null);
            }

            function kmnPilihRiwayat(id) {
                if (!id) {
                    kmnModeBaru();
                    return;
                }
                const found = kmnState.records.find(function(r) {
                    return String(r.id) === String(id);
                });
                if (found) {
                    kmnFillFormFromRecord(found);
                }
            }

            function kmnTarikDataAwal(overwriteFields) {
                if (!kmnState.noRawat) return $.Deferred().resolve().promise();
                return $.get("{{ route('kriteria-masuk-nicu.tarik-data') }}", {
                    no_rawat: kmnState.noRawat,
                }).done(function(res) {
                    kmnState.pasien = res.pasien || null;
                    kmnState.prefill = res.prefill || null;
                    if (res.default_pj) {
                        kmnState.defaultPj = res.default_pj;
                    }
                    kmnRenderPatientInfo(kmnState.pasien);
                    kmnRenderCpptPicker(res.cppt_kondisi_list || []);

                    const srcDiag = res.prefill?.sumber_diagnosis || '';
                    $('#kmn_sumber_diagnosis_badge')
                        .toggleClass('d-none', !srcDiag)
                        .text(srcDiag ? `Sumber: ${srcDiag}` : '');

                    if (overwriteFields) {
                        $('#kmn_diagnosis_medis').val(res.prefill?.diagnosis_medis || '');
                        if (kmnState.cpptList.length > 0) {
                            kmnToggleCpptPicker(true);
                        }
                        Swal.fire({
                            icon: 'success',
                            title: 'Daftar CPPT & Asesmen Diperbarui',
                            text: kmnState.cpptList.length > 0 ?
                                'Silakan pilih item pemeriksaan CPPT yang ingin ditarik ke kondisi pasien.' :
                                'Diagnosis medis diperbarui. Belum ada data CPPT untuk pasien ini.',
                            timer: 1800,
                            showConfirmButton: false,
                        });
                    }
                });
            }

            function kmnLoadRiwayat(selectId) {
                return $.get("{{ route('kriteria-masuk-nicu.get') }}", {
                    no_rawat: kmnState.noRawat,
                }).done(function(res) {
                    kmnState.records = Array.isArray(res) ? res : (res ? [res] : []);
                    if (selectId) {
                        const rec = kmnState.records.find(r => String(r.id) === String(selectId));
                        kmnPopulateRiwayatSelect(kmnState.records, rec ? rec.id : '');
                        if (rec) {
                            kmnFillFormFromRecord(rec);
                            return;
                        }
                    }
                    if (kmnState.records.length > 0) {
                        kmnPopulateRiwayatSelect(kmnState.records, kmnState.records[0].id);
                        kmnFillFormFromRecord(kmnState.records[0]);
                    } else {
                        kmnPopulateRiwayatSelect([], '');
                        kmnModeBaru();
                    }
                });
            }

            function showModalKriteriaMasukNicu(noRawat) {
                kmnInitSelect2();
                kmnResetModal();

                kmnState.noRawat = noRawat || '';
                $('#kmn_no_rawat').val(kmnState.noRawat);
                $('#kmn_header_subinfo').text('Memuat data pasien...');
                $('#modalKriteriaMasukNicu').modal('show');

                kmnTarikDataAwal(false).always(function() {
                    kmnLoadRiwayat();
                });
            }

            $(document).on('hidden.bs.modal', '#modalKriteriaMasukNicu', function() {
                kmnResetModal();
            });

            function kmnSimpanData() {
                const kriteriaDipilih = kmnGetCheckedItems();
                const kdPengaju = $('#kmn_kd_dokter_pengaju').val();
                const kdPj = $('#kmn_kd_dokter_pj').val();

                if (!kdPengaju) {
                    Swal.fire('Perhatian', 'Dokter pengaju (DPJP / Dokter Jaga) wajib dipilih.', 'warning');
                    return;
                }
                if (kriteriaDipilih.length === 0) {
                    $('#kmn_err_checklist').removeClass('d-none');
                    Swal.fire(
                        'Checklist Belum Dipilih',
                        'Minimal pilih 1 checklist kriteria masuk NICU sebelum menyimpan.',
                        'warning'
                    );
                    return;
                }
                if (!kdPj) {
                    Swal.fire('Perhatian', 'DPJP Intensif / Dokter Penanggung Jawab NICU wajib dipilih.', 'warning');
                    return;
                }

                const payload = {
                    _token: "{{ csrf_token() }}",
                    id: $('#kmn_id').val() || null,
                    no_rawat: $('#kmn_no_rawat').val(),
                    tanggal: $('#kmn_tanggal').val(),
                    jam: $('#kmn_jam').val(),
                    usia_saat_masuk: $('#kmn_usia_saat_masuk').val(),
                    kondisi_pasien: $('#kmn_kondisi_pasien').val(),
                    diagnosis_medis: $('#kmn_diagnosis_medis').val(),
                    kd_dokter_pengaju: kdPengaju,
                    kriteria_dipilih: kriteriaDipilih,
                    keterangan: $('#kmn_keterangan').val(),
                    tanggal_persetujuan: $('#kmn_tanggal_persetujuan').val(),
                    jam_persetujuan: $('#kmn_jam_persetujuan').val(),
                    kd_dokter_pj: kdPj,
                };

                const $btns = $('#kmn_btn_simpan_top, #kmn_btn_simpan_footer');
                $btns.prop('disabled', true);

                $.ajax({
                    url: "{{ route('kriteria-masuk-nicu.simpan') }}",
                    type: 'POST',
                    data: payload,
                    success: function(res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Tersimpan!',
                            text: res.message || 'Checklist Pasien Masuk NICU berhasil disimpan.',
                            timer: 1600,
                            showConfirmButton: false,
                        });
                        const savedId = res.data?.id || '';
                        kmnLoadRiwayat(savedId);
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

            function kmnSimpanDefaultPj() {
                const kdDokter = $('#kmn_kd_dokter_pj').val();
                const nmDokter = $('#kmn_kd_dokter_pj option:selected').text() || '';

                if (!kdDokter) {
                    Swal.fire('Perhatian', 'Pilih dokter PJ NICU terlebih dahulu sebelum menjadikannya default.',
                        'warning');
                    return;
                }

                Swal.fire({
                    title: 'Jadikan Default PJ NICU?',
                    text: `Dokter "${nmDokter}" akan otomatis terpilih sebagai PJ NICU untuk semua pengajuan baru berikutnya.`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Simpan Default',
                    cancelButtonText: 'Batal',
                }).then(function(result) {
                    if (!result.isConfirmed) return;

                    $.post("{{ route('kriteria-masuk-nicu.setting-pj') }}", {
                        _token: "{{ csrf_token() }}",
                        kd_dokter: kdDokter,
                    }).done(function(res) {
                        kmnState.defaultPj = {
                            kd_dokter: res.data?.kd_dokter || kdDokter,
                            nm_dokter: res.data?.nm_dokter || nmDokter,
                            from_setting: true,
                        };
                        kmnSyncYthPjLabel();
                        Swal.fire({
                            icon: 'success',
                            title: 'Default PJ Diperbarui',
                            text: res.message || 'Default PJ NICU berhasil disimpan.',
                            timer: 1800,
                            showConfirmButton: false,
                        });
                    }).fail(function(xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message ||
                            'Gagal menyimpan pengaturan default PJ NICU.', 'error');
                    });
                });
            }

            function kmnHapusData() {
                const id = $('#kmn_id').val();
                if (!id) return;

                Swal.fire({
                    title: 'Hapus Formulir NICU?',
                    text: 'Data Checklist Pasien Masuk NICU ini akan dihapus permanen (tercatat di Audit Log).',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                }).then(function(result) {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: "{{ route('kriteria-masuk-nicu.hapus') }}",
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
                            kmnLoadRiwayat();
                        },
                        error: function(xhr) {
                            Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menghapus data.',
                                'error');
                        },
                    });
                });
            }

            function kmnCetakPdf() {
                const id = $('#kmn_id').val();
                if (!id) {
                    Swal.fire('Perhatian', 'Simpan data terlebih dahulu sebelum mencetak RM 4P3.', 'warning');
                    return;
                }
                const url = "{{ route('kriteria-masuk-nicu.print') }}?id=" + encodeURIComponent(id);
                window.open(url, '_blank');
            }

            function kmnBukaAuditLog() {
                if (!window.ERM_CAN_ACCESS_AUDIT) {
                    Swal.fire('Akses Ditolak', 'Anda tidak memiliki hak akses untuk melihat Audit Log.', 'warning');
                    return;
                }
                if (typeof window.showAuditLog === 'function') {
                    window.showAuditLog({
                        no_rawat: kmnState.noRawat,
                        table: ['rsia_kriteria_masuk_nicu', 'rsia_kriteria_masuk_nicu_detail'],
                    }, {
                        no_rawat: kmnState.noRawat,
                        title: 'Log Audit Checklist Pasien Masuk NICU (RM 4P3)',
                    });
                } else {
                    Swal.fire('Info', 'Komponen Audit Log belum termuat di halaman ini.', 'info');
                }
            }

            // Export handlers to global scope
            window.showModalKriteriaMasukNicu = showModalKriteriaMasukNicu;
            window.kmnResetModal = kmnResetModal;
            window.kmnClearAllChecks = kmnClearAllChecks;
            window.kmnUpdateCheckState = kmnUpdateCheckState;
            window.kmnPilihRiwayat = kmnPilihRiwayat;
            window.kmnModeBaru = kmnModeBaru;
            window.kmnToggleCpptPicker = kmnToggleCpptPicker;
            window.kmnTarikDataAwal = kmnTarikDataAwal;
            window.kmnSimpanData = kmnSimpanData;
            window.kmnSimpanDefaultPj = kmnSimpanDefaultPj;
            window.kmnHapusData = kmnHapusData;
            window.kmnCetakPdf = kmnCetakPdf;
            window.kmnBukaAuditLog = kmnBukaAuditLog;
        })(window, jQuery);
    </script>
@endpush
