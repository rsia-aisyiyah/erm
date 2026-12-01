<style>
    /* ======================================================
       SCOPED UX & RESPONSIVE STYLES: #modalSoapUgd
       Diselaraskan dengan tampilan CPPT Rawat Inap (#modalSoapRanap)
       ====================================================== */
    #modalSoapUgd .modal-content {
        background-color: #f4f6f9;
    }

    #modalSoapUgd .erm-modal-header {
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        padding: 10px 16px !important;
        gap: 10px;
        flex-wrap: wrap;
        position: sticky;
        top: 0;
        z-index: 30;
    }

    #modalSoapUgd .erm-patient-strip {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px 12px;
        min-width: 0;
        flex: 1 1 auto;
    }

    #modalSoapUgd .erm-patient-avatar {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #fef2f2;
        color: #dc2626;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
        border: 1px solid #fecaca;
    }

    #modalSoapUgd .erm-patient-name {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.2;
    }

    #modalSoapUgd .erm-patient-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 5px 6px;
        font-size: 11.5px;
        color: #475569;
        margin-top: 3px;
    }

    #modalSoapUgd .erm-meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 8px;
        border-radius: 999px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        font-size: 11px;
        font-weight: 600;
        color: #334155;
        white-space: nowrap;
        max-width: 260px;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #modalSoapUgd .erm-header-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        flex-shrink: 0;
    }

    #modalSoapUgd .erm-detail-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        display: inline-block;
        background-color: #94a3b8;
        transition: background-color 0.2s ease, box-shadow 0.2s ease;
    }

    #modalSoapUgd #btnToggleDetailPasienUgdHdr.is-open {
        background-color: #2563eb !important;
        border-color: #2563eb !important;
        color: #ffffff !important;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.28);
    }

    #modalSoapUgd #btnToggleDetailPasienUgdHdr.is-open .erm-detail-dot {
        background-color: #4ade80;
        box-shadow: 0 0 0 3px rgba(74, 222, 128, 0.35);
    }

    /* Split Body Layout: Left Tab Rail + Right Main Workspace */
    #modalSoapUgd .modal-body {
        padding: 0 !important;
        display: flex;
        flex-direction: row;
        overflow: hidden;
        min-height: 0;
        background-color: #f4f6f9;
    }

    /* Left Vertical Tab Navigation Rail (Desktop >= 992px) */
    #modalSoapUgd .erm-tab-bar-wrap {
        width: 226px;
        flex: 0 0 226px;
        background: #ffffff;
        border-right: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        z-index: 20;
        box-shadow: 2px 0 8px rgba(15, 23, 42, 0.03);
        transition: width 0.2s ease, flex-basis 0.2s ease;
    }

    #modalSoapUgd .erm-rail-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 12px 8px 12px;
        border-bottom: 1px solid #f1f5f9;
        gap: 6px;
        flex-shrink: 0;
    }

    #modalSoapUgd .erm-rail-title {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #64748b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #modalSoapUgd .erm-rail-toggle-btn {
        width: 28px;
        height: 28px;
        padding: 0;
        border-radius: 7px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }

    #modalSoapUgd .erm-rail-toggle-btn:hover {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #2563eb;
    }

    #modalSoapUgd #navTabUgd {
        display: flex;
        flex-direction: column;
        flex-wrap: nowrap;
        overflow-y: auto;
        overflow-x: hidden;
        flex: 1 1 auto;
        gap: 3px;
        border-bottom: 0;
        padding: 8px;
        margin-top: 0 !important;
        scrollbar-width: thin;
        -webkit-overflow-scrolling: touch;
    }

    #modalSoapUgd #navTabUgd::-webkit-scrollbar {
        width: 4px;
        height: 4px;
    }

    #modalSoapUgd #navTabUgd::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 999px;
    }

    #modalSoapUgd .erm-rail-group-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.7px;
        color: #94a3b8;
        padding: 8px 10px 3px 10px;
        list-style: none;
        user-select: none;
    }

    #modalSoapUgd .erm-rail-group-label:first-child {
        padding-top: 2px;
    }

    #modalSoapUgd #navTabUgd > .nav-item {
        flex: 0 0 auto;
        width: 100%;
    }

    #modalSoapUgd #navTabUgd .nav-link {
        position: relative;
        width: 100%;
        text-align: left;
        white-space: nowrap;
        border: 1px solid transparent;
        border-radius: 8px;
        padding: 8px 10px;
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        display: flex;
        align-items: center;
        gap: 9px;
        transition: all 0.15s ease;
    }

    #modalSoapUgd #navTabUgd .nav-link > * {
        pointer-events: none;
    }

    #modalSoapUgd #navTabUgd .nav-link i {
        font-size: 14px;
        width: 18px;
        text-align: center;
        flex-shrink: 0;
    }

    #modalSoapUgd #navTabUgd .nav-link .erm-tab-label {
        flex: 1 1 auto;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #modalSoapUgd #navTabUgd .nav-link:hover {
        background-color: #f1f5f9;
        color: #0f172a;
    }

    #modalSoapUgd #navTabUgd .nav-link.active {
        background-color: #2563eb;
        color: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
    }

    /* Collapsed Mini Icon Rail Mode (Desktop) */
    #modalSoapUgd.erm-rail-collapsed .erm-tab-bar-wrap {
        width: 64px;
        flex: 0 0 64px;
    }

    #modalSoapUgd.erm-rail-collapsed .erm-rail-header {
        justify-content: center;
        padding: 10px 6px 8px 6px;
    }

    #modalSoapUgd.erm-rail-collapsed .erm-rail-title,
    #modalSoapUgd.erm-rail-collapsed .erm-rail-group-label,
    #modalSoapUgd.erm-rail-collapsed #navTabUgd .nav-link .erm-tab-label {
        display: none !important;
    }

    #modalSoapUgd.erm-rail-collapsed #navTabUgd {
        padding: 8px 6px;
    }

    #modalSoapUgd.erm-rail-collapsed #navTabUgd .nav-link {
        justify-content: center;
        padding: 10px 0;
        gap: 0;
    }

    #modalSoapUgd.erm-rail-collapsed #navTabUgd .nav-link i {
        font-size: 17px;
    }

    /* Right Main Content Workspace (Independent Scroll) */
    #modalSoapUgd .erm-ugd-workspace {
        flex: 1 1 auto;
        min-width: 0;
        overflow-y: auto;
        overflow-x: hidden;
        background-color: #f4f6f9;
        padding: 14px 16px;
    }

    #modalSoapUgd .erm-section-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 14px;
        margin-bottom: 12px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }

    #modalSoapUgd .erm-section-title {
        font-size: 12px;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        margin-bottom: 10px;
        padding-bottom: 6px;
        border-bottom: 1px dashed #e2e8f0;
    }

    #modalSoapUgd .erm-section-title i {
        color: #2563eb;
        font-size: 14px;
    }

    #modalSoapUgd #myTabContent > .tab-pane {
        padding: 0 !important;
        margin: 0 !important;
    }

    #modalSoapUgd .erm-modal-footer {
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        padding: 9px 16px !important;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
    }

    #modalSoapUgd textarea.form-control {
        resize: vertical;
    }

    .btn-ssrme-emergency:hover {
        background: linear-gradient(135deg, #991b1b 0%, #b91c1c 100%) !important;
        box-shadow: 0 4px 10px rgba(220, 38, 38, 0.35) !important;
        transform: translateY(-1px);
    }

    .btn-ssrme-reguler:hover {
        background-color: #00877a !important;
        color: #ffffff !important;
        box-shadow: 0 4px 10px rgba(0, 135, 122, 0.25) !important;
        transform: translateY(-1px);
    }

    .btn-ssrme-reguler:hover i {
        color: #ffffff !important;
    }

    /* Tablet & Mobile (< 992px): otomatis berubah menjadi Top Horizontal Scrollable Tab Bar */
    @media (max-width: 991.98px) {
        #modalSoapUgd .modal-body {
            flex-direction: column;
            overflow-y: auto;
        }

        #modalSoapUgd .erm-tab-bar-wrap,
        #modalSoapUgd.erm-rail-collapsed .erm-tab-bar-wrap {
            width: 100%;
            flex: 0 0 auto;
            position: sticky;
            top: 0;
            border-right: 0;
            border-bottom: 1px solid #e2e8f0;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }

        #modalSoapUgd .erm-rail-header,
        #modalSoapUgd .erm-rail-group-label {
            display: none !important;
        }

        #modalSoapUgd #navTabUgd,
        #modalSoapUgd.erm-rail-collapsed #navTabUgd {
            flex-direction: row;
            overflow-x: auto;
            overflow-y: hidden;
            padding: 6px 10px;
            gap: 4px;
        }

        #modalSoapUgd #navTabUgd > .nav-item {
            width: auto;
        }

        #modalSoapUgd #navTabUgd .nav-link,
        #modalSoapUgd.erm-rail-collapsed #navTabUgd .nav-link {
            width: auto;
            justify-content: flex-start;
            padding: 6px 11px;
            gap: 6px;
        }

        #modalSoapUgd.erm-rail-collapsed #navTabUgd .nav-link .erm-tab-label {
            display: inline !important;
        }

        #modalSoapUgd .erm-ugd-workspace {
            overflow-y: visible;
            padding: 10px;
        }
    }

    @media (max-width: 767.98px) {
        #modalSoapUgd .erm-modal-header {
            padding: 8px 12px !important;
        }

        #modalSoapUgd .erm-patient-avatar {
            display: none;
        }

        #modalSoapUgd .erm-patient-name {
            font-size: 13px;
        }

        #modalSoapUgd .erm-header-actions {
            width: 100%;
            justify-content: flex-start;
        }
    }
</style>

<div class="modal fade" id="modalSoapUgd" data-bs-focus="false" tabindex="-1" aria-labelledby="modalSoapUgdLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            {{-- Sticky Patient Identity Header Card (Serupa dengan CPPT Rawat Inap) --}}
            <div class="modal-header erm-modal-header">
                <div class="erm-patient-strip">
                    <div class="erm-patient-avatar">
                        <i class="bi bi-hospital"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="d-flex align-items-center flex-wrap gap-2">
                            <span class="erm-patient-name text-truncate" id="ermUgdHdrNmPasien">PEMERIKSAAN &amp; RESEP PASIEN UGD</span>
                            <span class="badge rounded-pill text-bg-danger" style="font-size: 10px;">IGD / UGD</span>
                            <span class="badge rounded-pill text-bg-secondary d-none" id="ermUgdHdrPenjab" style="font-size: 10.5px;"></span>
                            <span class="badge rounded-pill text-bg-danger d-none" id="ermUgdHdrAlergiBadge" style="font-size: 10.5px;">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>Alergi: <span id="ermUgdHdrAlergiText"></span>
                            </span>
                        </div>
                        <div class="erm-patient-meta">
                            <span class="erm-meta-chip d-none" id="ermUgdHdrNoRmWrap" title="Nomor Rekam Medis"><i class="bi bi-folder2-open text-primary"></i>RM: <span id="ermUgdHdrNoRm">-</span></span>
                            <span class="erm-meta-chip d-none" id="ermUgdHdrNoRawatWrap" title="Nomor Rawat"><i class="bi bi-hash text-secondary"></i><span id="ermUgdHdrNoRawat">-</span></span>
                            <span class="erm-meta-chip d-none" id="ermUgdHdrUmurWrap" title="Tanggal Lahir / Umur"><i class="bi bi-cake2 text-info"></i><span id="ermUgdHdrUmur">-</span></span>
                            <span class="erm-meta-chip d-none" id="ermUgdHdrPjawabWrap" title="Penanggung Jawab / Keluarga"><i class="bi bi-people-fill text-warning"></i>PJ: <span id="ermUgdHdrPjawab">-</span></span>
                            <span class="erm-meta-chip d-none" id="ermUgdHdrKamarWrap" title="Bangsal / Ruang"><i class="bi bi-door-open text-primary"></i><span id="ermUgdHdrKamar">-</span></span>
                            <span class="erm-meta-chip d-none" id="ermUgdHdrDokterWrap" title="Dokter DPJP"><i class="bi bi-person-badge text-success"></i><span id="ermUgdHdrDokter">-</span></span>
                            <span class="erm-meta-chip d-none" id="ermUgdHdrDiagAwalWrap" title="Diagnosa Awal"><i class="bi bi-clipboard2-pulse text-danger"></i>Dx: <span id="ermUgdHdrDiagAwal">-</span></span>
                        </div>
                    </div>
                </div>
                <div class="erm-header-actions">
                    <button type="button" class="btn btn-sm btn-danger fw-semibold d-inline-flex align-items-center rounded-pill px-2.5 shadow-xs btn-ssrme-emergency" onclick="openSatuSehatRmeUgd(1)" style="height: 28px; background: linear-gradient(135deg, #b91c1c 0%, #dc2626 100%); border-color: #b91c1c; font-size: 11px; transition: all 0.2s ease;" title="Akses Emergency RME SATUSEHAT (Bypass Kode Akses Pasien)">
                        <i class="bi bi-shield-fill-exclamation me-1"></i>
                        <span>SSRME Emergency</span>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success fw-semibold d-inline-flex align-items-center rounded-pill px-2.5 shadow-xs btn-ssrme-reguler" onclick="openSatuSehatRmeUgd(0)" style="height: 28px; border: 1.5px solid #00877a; color: #007a6c; background-color: #ffffff; font-size: 11px; transition: all 0.2s ease;" title="Akses Reguler RME SATUSEHAT (Persetujuan Consent Pasien)">
                        <i class="bi bi-shield-check me-1" style="color: #00877a;"></i>
                        <span>Reguler (Consent)</span>
                    </button>
                    <button type="button" id="btnToggleDetailPasienUgdHdr" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center justify-content-center gap-1" onclick="toggleDetailPasienUgd()" aria-expanded="false" aria-controls="collapseUgdIdentitas" title="Tampilkan / sembunyikan kartu detail lengkap identitas pasien">
                        <span class="erm-detail-dot" id="ermUgdDetailStatusDot"></span>
                        <i class="bi bi-person-lines-fill"></i>
                        <span id="ermUgdDetailStatusText">Detail Pasien</span>
                        <i class="bi bi-chevron-down ms-1" id="ermUgdDetailChevron" style="font-size: 10px;"></i>
                    </button>
                    <button type="button" class="btn-close ms-1" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <div class="modal-body">
                {{-- Left Vertical Tab Navigation Rail (Desktop >= 992px) / Sticky Top Scrollable Bar (< 992px) --}}
                <div class="erm-tab-bar-wrap">
                    <div class="erm-rail-header">
                        <span class="erm-rail-title"><i class="bi bi-grid-1x2 me-1 text-primary"></i>Menu CPPT UGD</span>
                        <button type="button" class="erm-rail-toggle-btn" id="btnToggleErmUgdRail" onclick="toggleErmUgdRail()" title="Perkecil / Perlebar Menu Samping">
                            <i class="bi bi-layout-sidebar-inset" id="iconToggleErmUgdRail"></i>
                        </button>
                    </div>
                    <ul class="nav nav-tabs" id="navTabUgd" role="tablist">
                        <li class="erm-rail-group-label">Catatan Klinis</li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="tabSoapUgd" data-bs-toggle="tab"
                                data-bs-target="#tabSoapPaneUgd" type="button" role="tab" aria-controls="tabSoapPaneUgd"
                                aria-selected="true" title="SOAP UGD"><i class="bi bi-clipboard2-pulse"></i><span class="erm-tab-label">SOAP</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tabSbar" data-bs-toggle="tab" data-bs-target="#tabSbar-pane"
                                type="button" role="tab" aria-controls="tabSbar-pane" aria-selected="false" title="SBAR"><i class="bi bi-chat-left-text"></i><span class="erm-tab-label">SBAR</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tabPemeriksaanUgd-tabel" data-bs-toggle="tab"
                                data-bs-target="#tabPemeriksaanUgd-pane" type="button" role="tab"
                                aria-controls="tabPemeriksaanUgd-pane" aria-selected="false" title="Data Pemeriksaan UGD"><i class="bi bi-truck-front"></i><span class="erm-tab-label">Data Pemeriksaan</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-tabel" data-bs-toggle="tab" data-bs-target="#tab-tabel-pane"
                                type="button" role="tab" aria-controls="tab-tabel-pane" aria-selected="false" title="CPPT Ranap"><i class="bi bi-journal-medical"></i><span class="erm-tab-label">CPPT Ranap</span>
                            </button>
                        </li>

                        <li class="erm-rail-group-label">Tindakan &amp; Monitoring</li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tabTindakan" data-bs-toggle="tab"
                                data-bs-target="#tabTindakan-pane" type="button" role="tab" aria-controls="tabTindakan-pane"
                                aria-selected="false" title="Tindakan"><i class="bi bi-bandaid"></i><span class="erm-tab-label">Tindakan</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-ews" data-bs-toggle="tab" data-bs-target="#tab-ews-pane"
                                type="button" role="tab" aria-controls="tab-ews-pane" aria-selected="false" title="EWS"><i class="bi bi-activity"></i><span class="erm-tab-label">EWS</span>
                            </button>
                        </li>

                        <li class="erm-rail-group-label">Penunjang &amp; Radiologi</li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-penunjang-ugd" data-bs-toggle="tab"
                                data-bs-target="#tab-penunjang-ugd-pane" type="button" role="tab"
                                aria-controls="tab-penunjang-ugd-pane" aria-selected="false" title="Pemeriksaan Penunjang (Lab &amp; Berkas)"><i class="bi bi-eyedropper"></i><span class="erm-tab-label">Penunjang / Lab</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-radiologi-ugd" data-bs-toggle="tab"
                                data-bs-target="#tab-radiologi-ugd-pane" type="button" role="tab"
                                aria-controls="tab-radiologi-ugd-pane" aria-selected="false" title="Pemeriksaan Radiologi"><i class="bi bi-radioactive"></i><span class="erm-tab-label">Radiologi</span>
                            </button>
                        </li>
                    </ul>
                </div>

                {{-- Right Main Workspace: Collapsible Patient Identity Card (#formInfoPasien intact & reusable across all tabs!) + Tab Panes --}}
                <div class="erm-ugd-workspace" id="ermUgdWorkspace">
                    <div class="collapse" id="collapseUgdIdentitas">
                        <div class="erm-section-card border-primary-subtle">
                            <div class="erm-section-title">
                                <span><i class="bi bi-person-vcard me-1"></i>Identitas &amp; Detail Perawatan Pasien UGD</span>
                                <button type="button" class="btn btn-sm btn-link text-muted text-decoration-none p-0" style="font-size: 11px;" onclick="toggleDetailPasienUgd()">
                                    <i class="bi bi-chevron-up me-1"></i>Sembunyikan
                                </button>
                            </div>
                            <div class="row g-2" id="formInfoPasien">
                                <div class="col-6 col-md-4 col-lg-2">
                                    <label for="no_rawat" class="form-label mb-1">No. Rawat</label>
                                    <input type="text" class="form-control form-control-sm" id="no_rawat" name="no_rawat"
                                        placeholder="" readonly>
                                </div>
                                <div class="col-12 col-md-8 col-lg-4">
                                    <label for="pasien" class="form-label mb-1">Pasien (No. RM &amp; Nama)</label>
                                    <div class="input-group input-group-sm">
                                        <input type="text" class="form-control" id="no_rkm_medis"
                                            name="no_rkm_medis" placeholder="" readonly>
                                        <input type="text" class="form-control w-50" id="pasien" name="pasien"
                                            placeholder="" readonly>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4 col-lg-2">
                                    <label for="tgl_lahir" class="form-label mb-1">Tgl. Lahir</label>
                                    <input type="text" class="form-control form-control-sm" id="tgl_lahir" name="tgl_lahir"
                                        placeholder="" readonly>
                                </div>
                                <div class="col-6 col-md-4 col-lg-2">
                                    <label for="p_jawab" class="form-label mb-1">Keluarga / PJ</label>
                                    <x-input id="p_jawab" name="p_jawab" />
                                </div>
                                <div class="col-6 col-md-4 col-lg-2">
                                    <label for="kamar" class="form-label mb-1">Kamar / Lama</label>
                                    <x-input-group>
                                        <x-input id="kamar" name="kamar" readonly class="w-50" />
                                        <x-input id="lama" name="lama" readonly />
                                    </x-input-group>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <label for="penjab" class="form-label mb-1">Pembiayaan / No. Kartu</label>
                                    <x-input-group>
                                        <x-input id="penjab" name="penjab" readonly class="w-50" />
                                        <x-input id="no_kartu" name="no_kartu" readonly />
                                    </x-input-group>
                                </div>
                                <div class="col-6 col-md-3 col-lg-4">
                                    <label for="diagnosa_awal" class="form-label mb-1">Diagnosa Awal</label>
                                    <x-input id="diagnosa_awal" name="diagnosa_awal" readonly />
                                </div>
                                <div class="col-6 col-md-3 col-lg-4">
                                    <label for="dokter_dpjp" class="form-label mb-1">Dokter DPJP</label>
                                    <input type="text" class="form-control form-control-sm" id="dokter_dpjp" name="dokter_dpjp"
                                        placeholder="" readonly>
                                    <input type="hidden" id="kd_dokter_dpjp" name="kd_dokter_dpjp">
                                    <input type="hidden" id="kd_sps_dokter" name="kd_sps_dokter">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="tabSoapPaneUgd" role="tabpanel"
                            aria-labelledby="tabSoapUgd" tabindex="0">
                            @include('content.ugd.modal.pemeriksaan.soap')
                        </div>
                        <div class="tab-pane fade" id="tabSbar-pane" role="tabpanel" aria-labelledby="tabSbar"
                            tabindex="0">
                            <div class="erm-section-card">
                                @include('content.ranap.modal.cppt._sbar')
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tabPemeriksaanUgd-pane" role="tabpanel"
                            aria-labelledby="tabPemeriksaanUgd-tabel" tabindex="0">
                            <div class="erm-section-card">
                                @include('content.ugd.modal.pemeriksaan.data')
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab-ews-pane" role="tabpanel" aria-labelledby="tab-ews"
                            tabindex="0">
                            <div class="erm-section-card">
                                @include('content.ranap.modal.cppt._ewsRanap')
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab-tabel-pane" role="tabpanel" aria-labelledby="tab-tabel"
                            tabindex="0">
                            <div class="erm-section-card">
                                @include('content.ranap.modal.cppt._table_soap')
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tabTindakan-pane" role="tabpanel"
                            aria-labelledby="tabTindakan" tabindex="0">
                            <div class="erm-section-card">
                                @include('content.poliklinik.modal.tab-tindakan')
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab-penunjang-ugd-pane" role="tabpanel"
                            aria-labelledby="tab-penunjang-ugd" tabindex="0">
                            <div class="erm-section-card">
                                <div class="erm-section-title flex-wrap">
                                    <span><i class="bi bi-eyedropper me-1"></i>Pemeriksaan Penunjang &amp; Hasil Laboratorium</span>
                                    <div class="d-flex align-items-center flex-wrap gap-1">
                                        <button type="button" class="btn btn-outline-secondary btn-sm" style="font-size: 11px;"
                                            onclick="loadHasilLabUgd()">
                                            <i class="bi bi-arrow-clockwise me-1"></i>Refresh
                                        </button>
                                        <button type="button" class="btn btn-primary btn-sm" style="font-size: 11px;"
                                            onclick="bukaModalPenunjangDariUgd('permintaan-lab')">
                                            <i class="bi bi-plus-circle me-1"></i>Permintaan Lab
                                        </button>
                                        <button type="button" class="btn btn-outline-primary btn-sm" style="font-size: 11px;"
                                            onclick="bukaUploadPenunjangDariUgd()">
                                            <i class="bi bi-file-earmark-arrow-up me-1"></i>Berkas Penunjang
                                        </button>
                                    </div>
                                </div>
                                <div id="hasilPermintaanLabUgd">
                                    <div class="text-muted text-center py-4 small">
                                        Memuat data pemeriksaan penunjang...
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab-radiologi-ugd-pane" role="tabpanel"
                            aria-labelledby="tab-radiologi-ugd" tabindex="0">
                            <div class="erm-section-card">
                                <div class="erm-section-title flex-wrap">
                                    <span><i class="bi bi-radioactive me-1"></i>Hasil Pemeriksaan Radiologi</span>
                                    <div class="d-flex align-items-center flex-wrap gap-1">
                                        <button type="button" class="btn btn-outline-secondary btn-sm" style="font-size: 11px;"
                                            onclick="loadHasilRadiologiUgd()">
                                            <i class="bi bi-arrow-clockwise me-1"></i>Refresh
                                        </button>
                                        <button type="button" class="btn btn-primary btn-sm" style="font-size: 11px;"
                                            onclick="bukaModalPenunjangDariUgd('permintaan-radiologi')">
                                            <i class="bi bi-plus-circle me-1"></i>Permintaan Radiologi
                                        </button>
                                    </div>
                                </div>
                                <div id="hasilPermintaanRadiologiUgd">
                                    <div class="text-muted text-center py-4 small">
                                        Memuat data radiologi...
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer erm-modal-footer">
                <div class="small text-muted d-flex align-items-center gap-2">
                    <i class="bi bi-person-check text-primary"></i>
                    <span>Petugas login: <strong class="text-dark">{{ session()->get('pegawai')->nama ?? '-' }}</strong></span>
                </div>
                <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal" style="font-size: 12px">
                    <i class="bi bi-x-circle me-1"></i> Keluar
                </button>
            </div>
        </div>
    </div>
</div>
{{-- @include('content.poliklinik.modal.moda_detail_resep') --}}
@include('content.poliklinik.modal.modal_resep')
@push('script')
    <script type="text/javascript">
        const formSoapPoli = $('#formSoapPoli');
        const formInfoPasien = $('#formInfoPasien');

        // Toggle Collapse Detail Identitas Pasien di Header CPPT UGD
        function toggleDetailPasienUgd() {
            const el = document.getElementById('collapseUgdIdentitas');
            if (!el) return;
            bootstrap.Collapse.getOrCreateInstance(el).toggle();
        }

        $('#collapseUgdIdentitas').on('show.bs.collapse', function() {
            $('#btnToggleDetailPasienUgdHdr').addClass('is-open').attr('aria-expanded', 'true');
            $('#ermUgdDetailChevron').removeClass('bi-chevron-down').addClass('bi-chevron-up');
        }).on('hide.bs.collapse', function() {
            $('#btnToggleDetailPasienUgdHdr').removeClass('is-open').attr('aria-expanded', 'false');
            $('#ermUgdDetailChevron').removeClass('bi-chevron-up').addClass('bi-chevron-down');
        });

        // Toggle Sidebar Rail CPPT UGD (Desktop)
        function toggleErmUgdRail() {
            const $modal = $('#modalSoapUgd');
            $modal.toggleClass('erm-rail-collapsed');
            const isCollapsed = $modal.hasClass('erm-rail-collapsed');
            localStorage.setItem('erm_ugd_rail_collapsed', isCollapsed ? '1' : '0');
            $('#iconToggleErmUgdRail')
                .toggleClass('bi-layout-sidebar-inset', !isCollapsed)
                .toggleClass('bi-layout-sidebar-inset-reverse', isCollapsed);
        }

        $(document).ready(function() {
            if (localStorage.getItem('erm_ugd_rail_collapsed') === '1') {
                $('#modalSoapUgd').addClass('erm-rail-collapsed');
                $('#iconToggleErmUgdRail')
                    .removeClass('bi-layout-sidebar-inset')
                    .addClass('bi-layout-sidebar-inset-reverse');
            }
        });

        // Sinkronisasi Badge Alergi di Header CPPT UGD
        function syncModalSoapUgdAlergi(alergiVal) {
            const clean = String(alergiVal || '').trim();
            if (clean && clean !== '-' && clean.toLowerCase() !== 'tidak ada') {
                $('#ermUgdHdrAlergiText').text(clean);
                $('#ermUgdHdrAlergiBadge').removeClass('d-none');
            } else {
                $('#ermUgdHdrAlergiText').text('');
                $('#ermUgdHdrAlergiBadge').addClass('d-none');
            }
        }

        // Sinkronisasi Identitas Pasien ke Sticky Header CPPT UGD
        function syncModalSoapUgdHeader(response) {
            const noRawat = response?.no_rawat || formInfoPasien.find('input[name=no_rawat]').val() || '-';
            const noRm = response?.no_rkm_medis || formInfoPasien.find('input[name=no_rkm_medis]').val() || '-';
            const nmPasien = response?.pasien?.nm_pasien || formInfoPasien.find('input[name=pasien]').val() || 'PEMERIKSAAN & RESEP PASIEN UGD';
            const tglLahir = formInfoPasien.find('input[name=tgl_lahir]').val() || '-';
            const pJawab = formInfoPasien.find('input[name=p_jawab]').val() || '';
            const kamar = formInfoPasien.find('input[name=kamar]').val() || '';
            const penjab = formInfoPasien.find('input[name=penjab]').val() || '';
            const dokter = formInfoPasien.find('input[name=dokter_dpjp]').val() || '';
            const diagAwal = formInfoPasien.find('input[name=diagnosa_awal]').val() || '';

            $('#ermUgdHdrNmPasien').text(nmPasien);

            if (penjab && penjab !== '-') {
                $('#ermUgdHdrPenjab').text(penjab).removeClass('d-none');
            } else {
                $('#ermUgdHdrPenjab').addClass('d-none');
            }

            $('#ermUgdHdrNoRm').text(noRm);
            $('#ermUgdHdrNoRmWrap').toggleClass('d-none', !noRm || noRm === '-');

            $('#ermUgdHdrNoRawat').text(noRawat);
            $('#ermUgdHdrNoRawatWrap').toggleClass('d-none', !noRawat || noRawat === '-');

            $('#ermUgdHdrUmur').text(tglLahir);
            $('#ermUgdHdrUmurWrap').toggleClass('d-none', !tglLahir || tglLahir === '-');

            $('#ermUgdHdrPjawab').text(pJawab);
            $('#ermUgdHdrPjawabWrap').toggleClass('d-none', !pJawab || pJawab === '-');

            $('#ermUgdHdrKamar').text(kamar);
            $('#ermUgdHdrKamarWrap').toggleClass('d-none', !kamar || kamar === '-');

            $('#ermUgdHdrDokter').text(dokter);
            $('#ermUgdHdrDokterWrap').toggleClass('d-none', !dokter || dokter === '-');

            $('#ermUgdHdrDiagAwal').text(diagAwal);
            $('#ermUgdHdrDiagAwalWrap').toggleClass('d-none', !diagAwal || diagAwal === '-');

            syncModalSoapUgdAlergi($('#formSoapUgd [name="alergi"]').val());
        }

        function ambilSoapRalan(no_rawat, tgl_pemeriksaan, jam_rawat) {
            $.ajax({
                url: '/erm/pemeriksaan/get',
                data: {
                    no_rawat: no_rawat,
                    tgl_perawatan: tgl_pemeriksaan,
                    jam_rawat: jam_rawat,
                },
            }).done((response) => {
                if (response.pegawai.nik === "{{ session()->get('pegawai')->nik }}" || response.reg_periksa.kd_dokter === "{{ session()->get('pegawai')->nik }}") {
                    $('#btn-ubah').css('display', 'inline-flex');
                    $('#btn-reset').css('display', 'inline-flex');
                    $('#btn-reset').attr('onclick', `resetSoap('${response.no_rawat}')`);
                    $('#formSoapUgd input[name="nik"]').val(response.pegawai.nik)
                    $('#formSoapUgd input[name="nama"]').val(response.pegawai.nama)
                } else {
                    $('#btn-ubah').css('display', 'none');
                    $('#btn-reset').css('display', 'inline-flex');
                    $('#btn-reset').attr('onclick', `resetSoap('${response.no_rawat}')`);
                }
                $('#formSoapUgd textarea[name="subjek"]').val(response.keluhan)
                $('#formSoapUgd textarea[name="objek"]').val(response.pemeriksaan)
                $('#formSoapUgd input[name="suhu"]').val(response.suhu_tubuh)
                $('#formSoapUgd input[name="tinggi"]').val(response.tinggi)
                $('#formSoapUgd input[name="berat"]').val(response.berat)
                $('#formSoapUgd input[name="tensi"]').val(response.tensi)
                $('#formSoapUgd input[name="respirasi"]').val(response.respirasi)
                $('#formSoapUgd input[name="nadi"]').val(response.nadi)
                $('#formSoapUgd input[name="spo2"]').val(response.spo2)
                $('#formSoapUgd input[name="gcs"]').val(response.gcs)
                $('#formSoapUgd select[name="kesadaran"]').val(response.kesadaran).change()
                $('#formSoapUgd [name="alergi"]').val(response.alergi)
                syncModalSoapUgdAlergi(response.alergi)
                $('#formSoapUgd textarea[name="asesmen"]').val(response.penilaian)
                $('#formSoapUgd textarea[name="plan"]').val(response.rtl)
                $('#formSoapUgd textarea[name="instruksi"]').val(response.instruksi)
                $('#jam_rawat').val(response.jam_rawat)
                $('#tgl_perawatan').val(response.tgl_perawatan)

                $.map(response.grafik, (grafik) => {
                    if (grafik.tgl_perawatan == tgl_pemeriksaan && grafik.jam_rawat == jam_rawat) {
                        $('#formSoapUgd input[name="o2"]').val(grafik.o2)
                    }
                })

                const tabSoapEl = document.querySelector('#tabSoapUgd');
                if (tabSoapEl) {
                    bootstrap.Tab.getOrCreateInstance(tabSoapEl).show();
                }
            })
        }

        function resetSoap(no_rawat) {
            $('#formSoapUgd input:not([type="hidden"])').each((index, element) => {
                $(element).val('-');
                $(element).removeAttr('readonly');
            })
            $('#jam_rawat').val("{{ date('H:i:s') }}");
            $('#tgl_perawatan').val("{{ date('Y-m-d') }}");
            $('#lingkar_perut').val("-");
            $('#formSoapUgd textarea').each((index, element) => {
                $(element).val('-')
            });

            $('#formSoapUgd textarea').removeAttr('readonly')
            $('#formSoapUgd select').removeAttr('disabled', false)
            $('#formSoapUgd .formEws select').val('-').change()
            syncModalSoapUgdAlergi('-');

            if (no_rawat && no_rawat !== '-') {
                getRegPeriksa(no_rawat).done((response) => {
                    if (!response) return;
                    const pasien = response.pasien || {};
                    const dokter = response.dokter || {};

                    $('#formSoapUgd input[name="no_rawat"]').val(response.no_rawat || no_rawat)
                    $('#formSoapUgd input[name="nm_pasien"]').val(pasien.nm_pasien || '-')
                    $('#formSoapUgd input[name="spesialis"]').val(dokter.kd_sps || '')
                    $('#formSoapUgd input[name="nama"]').val("{{ session()->get('pegawai')->nama }}")
                    $('#formSoapUgd input[name="nik"]').val("{{ session()->get('pegawai')->nik }}")

                    $('#formSoapUgd input[name="no_rawat"]').attr('readonly', true)
                    $('#formSoapUgd input[name="nm_pasien"]').attr('readonly', true)
                    $('#formSoapUgd input[name="nama"]').attr('readonly', true)
                    $('#formSoapUgd input[name="nik"]').attr('readonly', true)
                })
            }

            $('#btn-reset').css('display', 'none')
            $('#btn-ubah').css('display', 'none')
        }

        $('#modalSoapUgd').on('hidden.bs.modal', () => {
            const no_rawat = $('#formSoapUgd input[name="no_rawat"]').val();
            resetSoap(no_rawat);
            $('#hasilPermintaanLabUgd').empty();
            $('#hasilPermintaanRadiologiUgd').empty();
        })

        function editSoapRalan() {
            $.ajax({
                url: '/erm/pemeriksaan/edit',
                method: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    no_rawat: $('#formSoapUgd input[name="no_rawat"]').val(),
                    nip: $('#formSoapUgd input[name="nik"]').val(),
                    keluhan: $('#formSoapUgd textarea[name="subjek"]').val(),
                    pemeriksaan: $('#formSoapUgd textarea[name="objek"]').val(),
                    suhu_tubuh: $('#formSoapUgd input[name="suhu"]').val(),
                    tinggi: $('#formSoapUgd input[name="tinggi"]').val(),
                    berat: $('#formSoapUgd input[name="berat"]').val(),
                    tensi: $('#formSoapUgd input[name="tensi"]').val(),
                    respirasi: $('#formSoapUgd input[name="respirasi"]').val(),
                    nadi: $('#formSoapUgd input[name="nadi"]').val(),
                    spo2: $('#formSoapUgd input[name="spo2"]').val(),
                    gcs: $('#formSoapUgd input[name="gcs"]').val(),
                    o2: $('#formSoapUgd input[name="o2"]').val(),
                    kesadaran: $('#formSoapUgd select[name="kesadaran"] option:selected').val(),
                    alergi: $('#formSoapUgd input[name="alergi"]').val(),
                    penilaian: $('#formSoapUgd textarea[name="asesmen"]').val(),
                    rtl: $('#formSoapUgd textarea[name="plan"]').val(),
                    instruksi: $('#formSoapUgd textarea[name="instruksi"]').val(),
                    tgl_perawatan: $('#formSoapUgd input[name="tgl_perawatan"]').val(),
                    jam_rawat: $('#formSoapUgd input[name="jam_rawat"]').val(),
                    evaluasi: '-',
                    lingkar_perut: '-',
                    keluaran_urin: $('#formSoapUgd select[name="keluaran_urin"] option:selected').val(),
                    proteinuria: $('#formSoapUgd select[name="proteinuria"] option:selected').val(),
                    air_ketuban: $('#formSoapUgd select[name="air_ketuban"] option:selected').val(),
                    skala_nyeri: $('#formSoapUgd select[name="skala_nyeri"] option:selected').val(),
                    lochia: $('#formSoapUgd select[name="lochia"] option:selected').val(),
                    terlihat_tidak_sehat: $('#formSoapUgd select[name="terlihat_tidak_sehat"] option:selected').val(),
                    kd_poli: 'IGDK',
                },
                beforeSend: () => {
                    swal.fire({
                        title: 'Sedang mengirim data',
                        text: 'Mohon Tunggu',
                        showConfirmButton: false,
                        didOpen: () => {
                            swal.showLoading();
                        }
                    })
                },
                error: () => {
                    swal.fire({
                        title: 'Gagal',
                        text: 'Tidak berhasil mengirim data',
                        icon: 'error',
                        timer: 1500,
                    })
                },
            }).done((response) => {
                $('#tbSoapUgd').DataTable().destroy();
                const no_rawat = $('#formSoapUgd input[name="no_rawat"]').val();
                const spesialis = $('#formSoapUgd input[name="spesialis"]').val();
                setEws(no_rawat, 'ralan', spesialis)
                tbSoapUgd(no_rawat);
                const tabDataEl = document.querySelector('#tabPemeriksaanUgd-tabel');
                if (tabDataEl) {
                    bootstrap.Tab.getOrCreateInstance(tabDataEl).show();
                } else if (getInstance) {
                    getInstance.show();
                }
                swalToast('Berhasil', 'Data berhasil dikirim', 'success')
                resetSoap(no_rawat);
            })
        }

        function simpanSoapRalan() {
            $('#formSoapUgd input[name="jam_rawat"]').val("{{ date('H:i:s') }}");
            $('#formSoapUgd input[name="tgl_perawatan"]').val("{{ date('Y-m-d') }}");
            $.ajax({
                url: '/erm/pemeriksaan/simpan',
                method: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    no_rawat: $('#formSoapUgd input[name="no_rawat"]').val(),
                    keluhan: $('#formSoapUgd textarea[name="subjek"]').val(),
                    pemeriksaan: $('#formSoapUgd textarea[name="objek"]').val(),
                    suhu_tubuh: $('#formSoapUgd input[name="suhu"]').val(),
                    tinggi: $('#formSoapUgd input[name="tinggi"]').val(),
                    berat: $('#formSoapUgd input[name="berat"]').val(),
                    tensi: $('#formSoapUgd input[name="tensi"]').val(),
                    respirasi: $('#formSoapUgd input[name="respirasi"]').val(),
                    nadi: $('#formSoapUgd input[name="nadi"]').val(),
                    spo2: $('#formSoapUgd input[name="spo2"]').val(),
                    gcs: $('#formSoapUgd input[name="gcs"]').val(),
                    o2: $('#formSoapUgd input[name="o2"]').val(),
                    kesadaran: $('#formSoapUgd select[name="kesadaran"] option:selected').val(),
                    alergi: $('#formSoapUgd input[name="alergi"]').val(),
                    penilaian: $('#formSoapUgd textarea[name="asesmen"]').val(),
                    rtl: $('#formSoapUgd textarea[name="plan"]').val(),
                    instruksi: $('#formSoapUgd textarea[name="instruksi"]').val(),
                    jam_rawat: $('#formSoapUgd input[name="jam_rawat"]').val(),
                    tgl_perawatan: $('#formSoapUgd input[name="tgl_perawatan"]').val(),
                    lingkar_perut: '-',
                    evaluasi: '-',
                    keluaran_urin: $('#formSoapUgd select[name="keluaran_urin"] option:selected').val(),
                    proteinuria: $('#formSoapUgd select[name="proteinuria"] option:selected').val(),
                    air_ketuban: $('#formSoapUgd select[name="air_ketuban"] option:selected').val(),
                    skala_nyeri: $('#formSoapUgd select[name="skala_nyeri"] option:selected').val(),
                    lochia: $('#formSoapUgd select[name="lochia"] option:selected').val(),
                    terlihat_tidak_sehat: $('#formSoapUgd select[name="terlihat_tidak_sehat"] option:selected').val(),
                    kd_poli: 'IGDK',
                },
                beforeSend: () => {
                    swal.fire({
                        title: 'Sedang mengirim data',
                        text: 'Mohon Tunggu',
                        showConfirmButton: false,
                        didOpen: () => {
                            swal.showLoading();
                        }
                    })
                },
                error: () => {
                    swal.fire({
                        title: 'Gagal',
                        text: 'Tidak berhasil mengirim data',
                        icon: 'error',
                        timer: 1500,
                    })
                },
            }).done((response) => {
                $('#tbSoapUgd').DataTable().destroy();
                const no_rawat = $('#formSoapUgd input[name="no_rawat"]').val();
                const spesialis = $('#formSoapUgd input[name="spesialis"]').val();
                setEws(no_rawat, 'ralan', spesialis)
                tbSoapUgd(no_rawat);
                swalToast('Berhasil', 'Data berhasil dikirim', 'success')
                const tabDataEl = document.querySelector('#tabPemeriksaanUgd-tabel');
                if (tabDataEl) {
                    bootstrap.Tab.getOrCreateInstance(tabDataEl).show();
                } else if (getInstance) {
                    getInstance.show();
                }
                resetSoap(no_rawat);
            })
        }

        function hapusSoapRalan(no_rawat, tgl_perawatan, jam_rawat) {
            Swal.fire({
                title: 'Yakin hapus file ini ?',
                text: "anda tidak bisa mengembalikan file yang dihapus",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/erm/pemeriksaan/delete',
                        data: {
                            _token: "{{ csrf_token() }}",
                            no_rawat: no_rawat,
                            tgl_perawatan: tgl_perawatan,
                            jam_rawat: jam_rawat,
                        },
                        method: 'DELETE',
                        error: () => {
                            swal.fire({
                                title: 'Gagal',
                                text: 'Tidak berhasil menghapus data',
                                icon: 'error',
                                showConfirmButton: false,
                                timer: 1500,
                            })
                        }
                    }).done(() => {
                        const spesialis = $('#formSoapUgd input[name="spesialis"]').val();
                        setEws(no_rawat, 'ralan', spesialis)
                        $('#tbSoapUgd').DataTable().destroy();
                        tbSoapUgd(no_rawat);
                        swalToast('Berhasil', 'Data berhasil dihapus', 'success')
                    })
                }
            })
        }

        $('button[data-bs-toggle="tab"][data-bs-target="#tab-tabel-pane"]').on('shown.bs.tab', function() {
            const no_rawat = $('#formSoapUgd input[name="no_rawat"]').val()
            tbSoapRanap(no_rawat);
        });

        function getNoRawatUgdAktif() {
            return $('#formInfoPasien input[name="no_rawat"]').val() || $('#formSoapUgd input[name="no_rawat"]').val() || '';
        }

        function renderHasilLabUgdRows(hasilList) {
            if (!Array.isArray(hasilList) || !hasilList.length) {
                return `<tr><td colspan="4" class="text-center text-muted py-2">Belum ada hasil pemeriksaan yang diinput.</td></tr>`;
            }
            if (typeof renderHasilPermintaanLab === 'function') {
                return renderHasilPermintaanLab(hasilList);
            }
            let html = '';
            hasilList.forEach((item) => {
                const detailRows = (item.detail || []).map((detail) => {
                    const labStatus = (typeof getLabelLab === 'function') ? getLabelLab(detail.keterangan) : { badge: detail.keterangan || '-' };
                    const rowClass = (typeof setWarnaPemeriksaan === 'function') ? setWarnaPemeriksaan(detail.keterangan) : '';
                    const satuan = detail.template?.satuan || '';
                    return `<tr class="${rowClass}">
                        <td>${detail.template?.Pemeriksaan || '-'}</td>
                        <td>${detail.nilai || '-'} ${satuan}</td>
                        <td>${detail.nilai_rujukan || '-'} ${satuan}</td>
                        <td>${labStatus.badge || '-'}</td>
                    </tr>`;
                }).join('');
                html += `<tr class="table-secondary">
                    <th colspan="4">${item.jns_perawatan_lab?.nm_perawatan || '-'}</th>
                </tr>${detailRows}`;
            });
            return html;
        }

        function loadHasilLabUgd() {
            const no_rawat = getNoRawatUgdAktif();
            const container = $('#hasilPermintaanLabUgd');
            if (!no_rawat) {
                container.html(`<div class="alert alert-warning text-center mb-0">No. Rawat pasien tidak ditemukan.</div>`);
                return;
            }

            container.html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary spinner-border-sm"></div>
                    <div class="mt-2 small text-muted">Memuat data laboratorium &amp; pemeriksaan penunjang...</div>
                </div>
            `);

            $.get('/erm/lab/permintaan', {
                no_rawat: no_rawat
            }).done((response) => {
                const data = Array.isArray(response) ? response : (response?.data || []);
                if (!data.length) {
                    container.html(`
                        <div class="alert alert-warning text-center mb-0">
                            <i class="bi bi-exclamation-circle me-1"></i>
                            Belum ada permintaan / hasil pemeriksaan laboratorium untuk kunjungan ini.
                        </div>
                    `);
                    return;
                }

                if (typeof registerLabExportData === 'function') {
                    registerLabExportData(data);
                }

                let html = '';
                data.forEach((item) => {
                    const tglPermintaan = typeof splitTanggal === 'function' ? splitTanggal(item.tgl_permintaan) : (item.tgl_permintaan || '-');
                    const dokterPj = item.hasil?.[0]?.dokter?.nm_dokter || '-';
                    const saran = item.saran_kesan?.saran || '-';
                    const kesan = item.saran_kesan?.kesan || '-';

                    html += `
                        <div class="card border mb-3 shadow-xs">
                            <div class="d-flex flex-wrap align-items-center justify-content-between bg-warning-subtle border-bottom px-3 py-2" style="font-size: 12px; gap: 6px 14px;">
                                <div class="fw-bold text-dark"><i class="bi bi-receipt me-1 text-warning"></i>No. Order : ${item.noorder || '-'}</div>
                                <div class="fw-semibold">Diagnosa Klinis : <span class="text-dark">${item.diagnosa_klinis || '-'}</span></div>
                                <div class="fw-semibold">Informasi : <span class="text-dark">${item.informasi_tambahan || '-'}</span></div>
                                <div class="d-flex align-items-center gap-2 ms-auto">
                                    <span class="fw-semibold"><i class="bi bi-clock me-1"></i>${tglPermintaan} ${item.jam_permintaan || ''}</span>
                                    <button type="button" class="btn btn-success btn-sm py-0 px-2" style="font-size: 11px;"
                                        onclick="exportHasilLabToJpg('${item.noorder}')" title="Export hasil lab ke JPG (dengan identitas pasien &amp; diagnosis)">
                                        <i class="bi bi-file-earmark-image me-1"></i>Export JPG
                                    </button>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-sm mb-0" style="font-size: 12px;">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Pemeriksaan</th>
                                            <th style="width: 20%;">Hasil</th>
                                            <th style="width: 30%;">Nilai Rujukan</th>
                                            <th style="width: 20%;">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${renderHasilLabUgdRows(item.hasil)}
                                        <tr>
                                            <td colspan="4">Dokter PJ. Lab : <strong>${dokterPj}</strong></td>
                                        </tr>
                                        <tr>
                                            <td colspan="2">Saran : <strong>${saran}</strong></td>
                                            <td colspan="2">Kesan : <strong>${kesan}</strong></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    `;
                });

                container.html(html);
            }).fail(() => {
                container.html(`
                    <div class="alert alert-danger text-center mb-0">
                        <i class="bi bi-x-circle me-1"></i>
                        Gagal mengambil data pemeriksaan laboratorium.
                    </div>
                `);
            });
        }

        function loadHasilRadiologiUgd() {
            const no_rawat = getNoRawatUgdAktif();
            const container = $('#hasilPermintaanRadiologiUgd');
            if (!no_rawat) {
                container.html(`<div class="alert alert-warning text-center mb-0">No. Rawat pasien tidak ditemukan.</div>`);
                return;
            }

            container.html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary spinner-border-sm"></div>
                    <div class="mt-2 small text-muted">Memuat data pemeriksaan radiologi...</div>
                </div>
            `);

            $.get('/erm/radiologi/permintaan', {
                no_rawat: no_rawat
            }).done((response) => {
                const data = Array.isArray(response) ? response : (response?.data || []);
                if (!data.length) {
                    container.html(`
                        <div class="alert alert-warning text-center mb-0">
                            <i class="bi bi-exclamation-circle me-1"></i>
                            Belum ada permintaan pemeriksaan radiologi untuk kunjungan ini.
                        </div>
                    `);
                    return;
                }

                let html = '';
                data.forEach((item) => {
                    const tglPermintaan = typeof formatTanggal === 'function' ? formatTanggal(item.tgl_permintaan) : (item.tgl_permintaan || '-');
                    const statusLabel = (item.status || '-').toString().toUpperCase();
                    const jenisList = Array.isArray(item.permintaan_pemeriksaan) ? item.permintaan_pemeriksaan : [];
                    const hasilList = Array.isArray(item.hasil_radiologi) ? item.hasil_radiologi : [];
                    const gambarList = Array.isArray(item.gambar_radiologi) ? item.gambar_radiologi : [];

                    let jenisHtml = '';
                    if (jenisList.length) {
                        jenisList.forEach((p) => {
                            jenisHtml += `<span class="badge bg-primary me-2 mb-2 p-2">${p.jns_pemeriksaan?.nm_perawatan || '-'}</span>`;
                        });
                    } else {
                        jenisHtml = `<span class="text-muted small">-</span>`;
                    }

                    let hasilHtml = '';
                    if (hasilList.length) {
                        hasilList.forEach((hasil) => {
                            hasilHtml += `
                                <div class="alert alert-light border mb-2">
                                    <pre class="mb-0" style="white-space: pre-wrap; font-family: inherit;">${hasil.hasil || '-'}</pre>
                                </div>
                            `;
                        });
                    } else {
                        hasilHtml = `<div class="alert alert-warning mb-0 py-2">Belum ada hasil radiologi.</div>`;
                    }

                    let gambarHtml = '';
                    if (gambarList.length) {
                        gambarList.forEach((gambar) => {
                            const url = typeof getBaseUrl === 'function'
                                ? getBaseUrl(`/webapps/radiologi/${gambar.lokasi_gambar}`)
                                : `/webapps/radiologi/${gambar.lokasi_gambar}`;
                            gambarHtml += `
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="card h-100">
                                        <img src="${url}" class="card-img-top" style="height: 180px; object-fit: cover;" alt="Gambar Radiologi">
                                        <div class="card-body p-2">
                                            <a class="btn btn-success btn-sm w-100" data-magnify="gallery" data-src="${url}">
                                                <i class="bi bi-eye me-1"></i>Lihat Gambar
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                    } else {
                        gambarHtml = `
                            <div class="col-12">
                                <div class="alert alert-danger mb-0 py-2">Tidak ada gambar radiologi.</div>
                            </div>
                        `;
                    }

                    html += `
                        <div class="card shadow-sm border mb-3">
                            <div class="card-header bg-primary text-white py-2">
                                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                    <div>
                                        <h6 class="mb-1" style="font-size: 13px;">
                                            <i class="bi bi-calendar-event me-1"></i>
                                            ${tglPermintaan} ${item.jam_permintaan || ''}
                                        </h6>
                                        <small>No. Order : <strong>${item.noorder || '-'}</strong></small>
                                    </div>
                                    <span class="badge bg-light text-dark">${statusLabel}</span>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <div class="border rounded p-2 h-100">
                                            <small class="text-muted">Dokter Perujuk</small>
                                            <div class="fw-semibold">${item.dokter_rujuk?.nm_dokter ?? '-'}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="border rounded p-2 h-100">
                                            <small class="text-muted">Diagnosa Klinis</small>
                                            <div class="fw-semibold">${item.diagnosa_klinis || '-'}</div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="border rounded p-2">
                                            <small class="text-muted">Informasi Medis</small>
                                            <div class="fw-semibold">${item.informasi_tambahan || '-'}</div>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-2">
                                        <label class="fw-bold text-primary mb-2 d-block">
                                            <i class="bi bi-radioactive me-1"></i>Jenis Pemeriksaan
                                        </label>
                                        <div>${jenisHtml}</div>
                                    </div>
                                    <div class="col-12 mt-2">
                                        <label class="fw-bold text-success mb-2 d-block">
                                            <i class="bi bi-file-earmark-medical me-1"></i>Hasil Radiologi
                                        </label>
                                        ${hasilHtml}
                                    </div>
                                    <div class="col-12 mt-2">
                                        <label class="fw-bold text-danger mb-2 d-block">
                                            <i class="bi bi-images me-1"></i>Gambar Radiologi
                                        </label>
                                        <div class="row">${gambarHtml}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });

                container.html(html);
            }).fail(() => {
                container.html(`
                    <div class="alert alert-danger text-center mb-0">
                        <i class="bi bi-x-circle me-1"></i>
                        Gagal mengambil data radiologi.
                    </div>
                `);
            });
        }

        function bukaModalPenunjangDariUgd(targetTab) {
            const no_rawat = getNoRawatUgdAktif();
            if (!no_rawat) return;

            if (typeof modalPemeriksaanPenunjang === 'function') {
                modalPemeriksaanPenunjang(no_rawat);
                if (targetTab === 'permintaan-lab' || targetTab === 'permintaan-radiologi') {
                    const selector = targetTab === 'permintaan-lab'
                        ? '#permintaan-laborat-tab'
                        : '#permintaan-radiologi-tab';
                    $('#modalLabRanap').one('shown.bs.modal', function() {
                        const tabBtn = document.querySelector(selector);
                        if (tabBtn) {
                            bootstrap.Tab.getOrCreateInstance(tabBtn).show();
                        }
                    });
                }
            }
        }

        function bukaUploadPenunjangDariUgd() {
            const no_rawat = getNoRawatUgdAktif();
            if (!no_rawat) return;
            if (typeof detailPeriksa === 'function') {
                detailPeriksa(no_rawat, 'Ralan');
            }
        }

        $('button[data-bs-toggle="tab"][data-bs-target="#tab-penunjang-ugd-pane"]').on('shown.bs.tab', function() {
            loadHasilLabUgd();
        });

        $('button[data-bs-toggle="tab"][data-bs-target="#tab-radiologi-ugd-pane"]').on('shown.bs.tab', function() {
            loadHasilRadiologiUgd();
        });

        $('#modalLabRanap').on('hidden.bs.modal', function() {
            if (!$('#modalSoapUgd').hasClass('show')) return;
            if ($('#tab-penunjang-ugd').hasClass('active')) {
                loadHasilLabUgd();
            } else if ($('#tab-radiologi-ugd').hasClass('active')) {
                loadHasilRadiologiUgd();
            }
        });
    </script>
@endpush
