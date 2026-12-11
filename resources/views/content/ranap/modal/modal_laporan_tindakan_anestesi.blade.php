@php
    $ltaDokterList = \App\Models\Dokter::with('spesialis')
        ->where('status', '1')
        ->orderBy('nm_dokter', 'asc')
        ->get(['kd_dokter', 'nm_dokter', 'kd_sps']);
    $ltaDokterAnestesiList = \App\Models\Dokter::where('status', '1')
        ->where('kd_sps', 'S0002')
        ->orderBy('nm_dokter', 'asc')
        ->get(['kd_dokter', 'nm_dokter']);
    $ltaPetugasList = \App\Models\Petugas::where('status', '1')
        ->orderBy('nama', 'asc')
        ->get(['nip', 'nama']);
    $ltaPegawaiLogin = session()->get('pegawai');
    $ltaIsDokterLogin = !empty($ltaPegawaiLogin->dokter);
    $ltaKdDokterLogin = $ltaIsDokterLogin ? $ltaPegawaiLogin->dokter->kd_dokter ?? ($ltaPegawaiLogin->nik ?? '') : '';
@endphp

@push('style')
    <style>
        #modalLaporanTindakanAnestesi .modal-content {
            border: none;
            background: #f1f5f9;
            overflow: hidden;
        }

        #modalLaporanTindakanAnestesi .lta-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: #ffffff;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        #modalLaporanTindakanAnestesi .lta-header .btn-close {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.16);
            filter: invert(1) grayscale(100%) brightness(200%);
            opacity: 0.9;
            margin: 0 !important;
        }

        #modalLaporanTindakanAnestesi .lta-touch-btn {
            min-height: 44px;
            min-width: 44px;
            touch-action: manipulation;
            user-select: none;
            font-weight: 600;
        }

        #modalLaporanTindakanAnestesi .lta-body-split {
            display: flex;
            flex-direction: row;
            flex: 1 1 auto;
            min-height: 0;
            overflow: hidden;
            padding: 0 !important;
        }

        #modalLaporanTindakanAnestesi .lta-sidebar {
            width: 228px;
            flex: 0 0 228px;
            background: #ffffff;
            border-right: 1px solid #cbd5e1;
            display: flex;
            flex-direction: column;
            padding: 10px 8px;
            overflow-y: auto;
            transition: width 0.2s ease, flex-basis 0.2s ease;
        }

        #modalLaporanTindakanAnestesi .lta-sidebar.is-collapsed {
            width: 64px;
            flex: 0 0 64px;
            padding: 10px 6px;
        }

        #modalLaporanTindakanAnestesi .lta-sidebar-hdr {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 2px 6px 8px 6px;
            margin-bottom: 6px;
            border-bottom: 1px dashed #e2e8f0;
        }

        #modalLaporanTindakanAnestesi .lta-sidebar.is-collapsed .lta-sidebar-title,
        #modalLaporanTindakanAnestesi .lta-sidebar.is-collapsed .lta-tab-text {
            display: none;
        }

        #modalLaporanTindakanAnestesi .lta-nav-tabs {
            display: flex;
            flex-direction: column;
            gap: 5px;
            border-bottom: 0;
            width: 100%;
        }

        #modalLaporanTindakanAnestesi .lta-nav-tabs .nav-item {
            width: 100%;
        }

        #modalLaporanTindakanAnestesi .lta-nav-tabs .nav-link {
            width: 100%;
            min-height: 46px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            border: 1px solid transparent;
            padding: 9px 10px;
            display: flex;
            align-items: center;
            gap: 9px;
            text-align: left;
            position: relative;
            transition: all 0.15s ease;
            touch-action: manipulation;
        }

        #modalLaporanTindakanAnestesi .lta-nav-tabs .nav-link i {
            font-size: 16px;
            flex-shrink: 0;
        }

        #modalLaporanTindakanAnestesi .lta-nav-tabs .nav-link:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        #modalLaporanTindakanAnestesi .lta-nav-tabs .nav-link.active {
            color: #1d4ed8;
            background: #eff6ff;
            border-color: #93c5fd;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.12);
        }

        #modalLaporanTindakanAnestesi .lta-tab-badge {
            margin-left: auto;
            font-size: 10px;
            padding: 2px 6px;
        }

        #modalLaporanTindakanAnestesi .lta-sidebar.is-collapsed .lta-nav-tabs .nav-link {
            justify-content: center;
            padding: 10px 6px;
        }

        #modalLaporanTindakanAnestesi .lta-sidebar.is-collapsed .lta-tab-badge {
            position: absolute;
            top: 3px;
            right: 3px;
            margin-left: 0;
            font-size: 9px;
            padding: 1px 4px;
        }

        #modalLaporanTindakanAnestesi .lta-workspace {
            flex: 1 1 auto;
            min-width: 0;
            overflow-y: auto;
            padding: 12px 14px;
        }

        @media (max-width: 991.98px) {
            #modalLaporanTindakanAnestesi .lta-body-split {
                flex-direction: column;
            }

            #modalLaporanTindakanAnestesi .lta-sidebar,
            #modalLaporanTindakanAnestesi .lta-sidebar.is-collapsed {
                width: 100%;
                flex: 0 0 auto;
                border-right: 0;
                border-bottom: 1px solid #cbd5e1;
                padding: 6px 10px;
            }

            #modalLaporanTindakanAnestesi .lta-sidebar-hdr {
                display: none;
            }

            #modalLaporanTindakanAnestesi .lta-nav-tabs {
                flex-direction: row;
                flex-wrap: nowrap;
                overflow-x: auto;
                gap: 6px;
            }

            #modalLaporanTindakanAnestesi .lta-nav-tabs .nav-item {
                width: auto;
                flex: 0 0 auto;
            }

            #modalLaporanTindakanAnestesi .lta-nav-tabs .nav-link {
                white-space: nowrap;
                min-height: 40px;
                padding: 7px 11px;
            }

            #modalLaporanTindakanAnestesi .lta-sidebar.is-collapsed .lta-tab-text {
                display: inline;
            }
        }

        #modalLaporanTindakanAnestesi .lta-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 12px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }

        #modalLaporanTindakanAnestesi .lta-card-hdr {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #1e3a8a;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            padding-bottom: 8px;
            margin-bottom: 10px;
            border-bottom: 1px dashed #cbd5e1;
        }

        #modalLaporanTindakanAnestesi .lta-lbl {
            font-size: 11.5px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 3px;
            display: block;
        }

        #modalLaporanTindakanAnestesi .lta-chart-scroll {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
        }

        #modalLaporanTindakanAnestesi .lta-svg {
            display: block;
            user-select: none;
            touch-action: pan-x pan-y;
            cursor: crosshair;
        }

        #modalLaporanTindakanAnestesi .lta-kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 8px 10px;
        }

        #modalLaporanTindakanAnestesi .lta-stepper-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 9px 10px;
        }

        #modalLaporanTindakanAnestesi .lta-timer-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 4px 10px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff;
        }

        #modalLaporanTindakanAnestesi .lta-timer-pill.is-due {
            background: #dc2626;
            border-color: #fca5a5;
            animation: ltaPulse 1.4s infinite;
        }

        @keyframes ltaPulse {
            0% {
                box-shadow: 0 0 0 0 rgba(252, 165, 165, 0.8);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(252, 165, 165, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(252, 165, 165, 0);
            }
        }

        #modalLaporanTindakanAnestesi .lta-due-banner {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            border-left: 5px solid #dc2626;
            border-radius: 10px;
            padding: 10px 14px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        #modalLaporanTindakanAnestesi .lta-ev-btn {
            min-height: 48px;
            border-radius: 9px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            line-height: 1.15;
            font-size: 11px;
            font-weight: 700;
            color: #334155;
            touch-action: manipulation;
        }

        #modalLaporanTindakanAnestesi .lta-ev-btn.is-active-anes {
            background: #f3e8ff;
            border-color: #7c3aed;
            color: #5b21b6;
        }

        #modalLaporanTindakanAnestesi .lta-ev-btn.is-active-tube {
            background: #fef3c7;
            border-color: #d97706;
            color: #92400e;
        }

        #modalLaporanTindakanAnestesi .lta-ev-btn.is-active-op {
            background: #d1fae5;
            border-color: #059669;
            color: #065f46;
        }

        #modalLaporanTindakanAnestesi .lta-brush-btn.is-active {
            background: #1d4ed8 !important;
            border-color: #1d4ed8 !important;
            color: #ffffff !important;
        }

        #modalLaporanTindakanAnestesi .lta-history-bar {
            background: #eff6ff;
            border-bottom: 1px solid #bfdbfe;
            padding: 6px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 12px;
        }

        #modalLaporanTindakanAnestesi .modal-body {
            padding: 12px 14px;
            overflow-y: auto;
        }

        /* Kartu Identitas Pasien Tetap di Konten Utama (Persisten di Semua Tab) */
        #modalLaporanTindakanAnestesi .lta-patient-card {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-left: 5px solid #1d4ed8;
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 12px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05);
        }

        #modalLaporanTindakanAnestesi .lta-patient-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding-bottom: 10px;
            margin-bottom: 10px;
            border-bottom: 1px dashed #e2e8f0;
        }

        #modalLaporanTindakanAnestesi .lta-patient-avatar {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        #modalLaporanTindakanAnestesi .lta-patient-avatar.is-female {
            background: #fdf2f8;
            color: #db2777;
            border-color: #fbcfe8;
        }

        #modalLaporanTindakanAnestesi .lta-patient-name {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
            letter-spacing: 0.1px;
        }

        #modalLaporanTindakanAnestesi .lta-patient-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 8px 12px;
        }

        #modalLaporanTindakanAnestesi .lta-patient-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 6px 10px;
            min-width: 0;
        }

        #modalLaporanTindakanAnestesi .lta-patient-item-lbl {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #64748b;
            line-height: 1.2;
            margin-bottom: 2px;
        }

        #modalLaporanTindakanAnestesi .lta-patient-item-val {
            font-size: 12.5px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        @media (max-width: 1199.98px) {
            #modalLaporanTindakanAnestesi .lta-patient-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 575.98px) {
            #modalLaporanTindakanAnestesi .lta-patient-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
    </style>
@endpush

<div class="modal fade" id="modalLaporanTindakanAnestesi" tabindex="-1" data-bs-backdrop="static"
    aria-labelledby="modalLaporanTindakanAnestesiLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            {{-- STICKY HEADER + LIVE 5-MINUTE SURGICAL TIMER --}}
            <div class="lta-header">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <div class="min-w-0">
                        <h6 class="modal-title fw-bold mb-0 text-white" id="modalLaporanTindakanAnestesiLabel"
                            style="font-size: 14.5px;">
                            LAPORAN TINDAKAN ANESTESI (RM 15)
                        </h6>
                        <div class="text-white-50 text-truncate" style="font-size: 11px;" id="lta_hdr_pasien_strip">
                            Pemantauan Tindakan Anestesi, Intra-Operatif &amp; Pemulihan
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center flex-wrap gap-2">
                    {{-- Live 5-Minute Reminder Timer --}}
                    <div id="lta_timer_pill" class="lta-timer-pill" title="Timer pengingat pemantauan setiap 5 menit">
                        <div>
                            <div style="font-size: 9.5px; opacity: 0.85; line-height: 1;">Pengingat 5 Mnt</div>
                            <div id="lta_timer_display" class="font-monospace fw-bold"
                                style="font-size: 15px; line-height: 1.15;">05:00</div>
                        </div>
                        <button type="button" id="lta_btn_timer_toggle"
                            class="btn btn-sm btn-light py-1 px-2 fw-semibold" style="font-size: 11px;"
                            onclick="ltaToggleTimer()">
                            <i class="bi bi-play-fill"></i> Mulai
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-light py-1 px-2" style="font-size: 11px;"
                            onclick="ltaResetTimer()" title="Reset 05:00">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </button>
                    </div>

                    @if (\App\Models\RsiaErmMenu::canAccessAudit(session()->get('pegawai')))
                        <button type="button" class="btn btn-outline-light btn-sm fw-semibold px-2.5"
                            style="min-height: 36px;" onclick="ltaBukaAuditLog()"
                            title="Lihat Riwayat Audit Log Perubahan (Semua Bagian RM 15)">
                            <i class="bi bi-clock-history me-1"></i>Log Audit
                        </button>
                    @endif
                    <button type="button" class="btn btn-success btn-sm fw-bold px-3 lta-touch-btn"
                        style="min-height: 36px;" onclick="simpanLaporanTindakanAnestesi(false)">
                        <i class="bi bi-save me-1"></i>Simpan
                    </button>
                    <button type="button" id="lta_btn_print_hdr" class="btn btn-warning btn-sm fw-bold px-3 d-none"
                        style="min-height: 36px;" onclick="cetakLaporanTindakanAnestesi()">
                        <i class="bi bi-printer me-1"></i>Cetak RM 15
                    </button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            {{-- BAR RIWAYAT LAPORAN PASIEN + TARIK DATA AWAL --}}
            <div class="lta-history-bar">
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <span class="fw-bold text-primary"><i class="bi bi-clock-history me-1"></i>Riwayat Laporan:</span>
                    <select id="lta_riwayat_select" class="form-select form-select-sm"
                        style="width: auto; min-width: 220px;" onchange="ltaPilihRiwayat(this.value)">
                        <option value="">+ Buat Laporan Baru</option>
                    </select>
                    <button type="button" class="btn btn-outline-primary btn-sm py-1 px-2 fw-semibold"
                        onclick="ltaBuatBaru()">
                        <i class="bi bi-plus-circle me-1"></i>Baru
                    </button>
                    <button type="button" id="lta_btn_hapus" class="btn btn-outline-danger btn-sm py-1 px-2 d-none"
                        onclick="hapusLaporanTindakanAnestesi()">
                        <i class="bi bi-trash me-1"></i>Hapus
                    </button>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span id="lta_save_status" class="text-muted small"></span>
                    <button type="button" class="btn btn-primary btn-sm py-1 px-2.5 fw-semibold"
                        onclick="ltaTarikDataAwal(true)">
                        <i class="bi bi-cloud-download me-1"></i>Tarik Data Pra-Anestesi / CPPT / Lab
                    </button>
                </div>
            </div>

            <div class="modal-body lta-body-split">
                {{-- TABULASI VERTIKAL DI SEBELAH KIRI (TAB 1: IDENTITAS, TIM & TEKNIK) --}}
                <aside class="lta-sidebar" id="ltaSidebarRail">
                    <div class="lta-sidebar-hdr">
                        <span class="lta-sidebar-title fw-bold text-uppercase text-muted"
                            style="font-size: 10.5px; letter-spacing: 0.5px;">
                            <i class="bi bi-grid-1x2 me-1 text-primary"></i>Navigasi RM 15
                        </span>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1.5"
                            onclick="ltaToggleSidebar()" title="Perkecil / Perlebar Sidebar">
                            <i class="bi bi-layout-sidebar-inset" id="ltaSidebarToggleIco"></i>
                        </button>
                    </div>
                    <ul class="nav nav-tabs lta-nav-tabs" id="ltaTabList" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="lta-tab-identitas" data-bs-toggle="tab"
                                data-bs-target="#lta-pane-identitas" type="button" role="tab"
                                title="Identitas, Tim &amp; Teknik">
                                <i class="bi bi-person-vcard text-primary"></i>
                                <span class="lta-tab-text">1. Identitas, Tim &amp; Teknik</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="lta-tab-grafik" data-bs-toggle="tab"
                                data-bs-target="#lta-pane-grafik" type="button" role="tab"
                                title="Pemantauan Fisiologis">
                                <i class="bi bi-activity text-danger"></i>
                                <span class="lta-tab-text">2. Pemantauan Fisiologis</span>
                                <span class="badge rounded-pill text-bg-danger lta-tab-badge"
                                    id="lta_tab_badge_intra">0</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="lta-tab-obat" data-bs-toggle="tab"
                                data-bs-target="#lta-pane-obat" type="button" role="tab"
                                title="Obat, Alat &amp; Perintah Ruangan">
                                <i class="bi bi-capsule text-success"></i>
                                <span class="lta-tab-text">3. Obat, Alat &amp; Perintah</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="lta-tab-rr" data-bs-toggle="tab"
                                data-bs-target="#lta-pane-rr" type="button" role="tab"
                                title="Pemantauan Fisiologis Pemulihan &amp; Skor">
                                <i class="bi bi-heart-pulse text-warning"></i>
                                <span class="lta-tab-text">4. Pemantauan Fisiologis Pemulihan &amp;</span>
                                <span class="badge rounded-pill text-bg-warning text-dark lta-tab-badge"
                                    id="lta_tab_badge_rr">0</span>
                            </button>
                        </li>
                    </ul>
                </aside>

                <div class="lta-workspace">
                    <form id="formLaporanTindakanAnestesi" onsubmit="return false;">
                        <input type="hidden" id="lta_id" name="id" value="">
                        <input type="hidden" id="lta_no_rawat" name="no_rawat" value="">

                        {{-- BANNER PENGINGAT 5 MENIT JATUH TEMPO --}}
                        <div id="lta_due_banner" class="lta-due-banner d-none">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-alarm-fill text-danger fs-4"></i>
                                <div>
                                    <div class="fw-bold text-danger" style="font-size: 13px;">Waktunya Update
                                        Pemantauan
                                        5
                                        Menit!</div>
                                    <div class="text-muted small">Tekan tombol di kanan untuk langsung pindah ke slot 5
                                        menit berikutnya sambil menyalin nilai terakhir.</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-danger btn-sm fw-bold lta-touch-btn px-3"
                                    onclick="ltaAdvanceAndCopyFromDue()">
                                    <i class="bi bi-plus-circle me-1"></i>Catat &amp; Salin Nilai Terakhir
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm lta-touch-btn px-3"
                                    onclick="ltaDismissDue()">
                                    Tutup
                                </button>
                            </div>
                        </div>

                        {{-- KARTU IDENTITAS PASIEN TETAP DI KONTEN UTAMA (TIDAK BERGANTI SAAT PINDAH TAB) --}}
                        <div id="lta_patient_identity_card" class="lta-patient-card">
                            <div class="lta-patient-top">
                                <div class="d-flex align-items-center gap-2.5 min-w-0">
                                    <div id="lta_pat_avatar" class="lta-patient-avatar">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span id="lta_pat_nama" class="lta-patient-name">Memuat identitas
                                                pasien...</span>
                                            <span id="lta_pat_jk_badge"
                                                class="badge rounded-pill text-bg-light border text-dark d-none"
                                                style="font-size: 11px;">-</span>
                                            <span id="lta_pat_goldar_badge"
                                                class="badge rounded-pill text-bg-danger-subtle text-danger border border-danger-subtle d-none"
                                                style="font-size: 11px;">
                                                <i class="bi bi-droplet-fill me-1"></i>Gol: <span
                                                    id="lta_pat_goldar_val">-</span>
                                            </span>
                                        </div>
                                        <div class="text-muted mt-0.5" style="font-size: 11.5px;">
                                            Identitas pasien tetap tampil di semua tab pemantauan RM 15
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center flex-wrap gap-1.5">
                                    <span id="lta_pat_sifat_badge"
                                        class="badge rounded-pill text-bg-primary px-2.5 py-1.5"
                                        style="font-size: 11px;">
                                        Elektif
                                    </span>
                                    <span id="lta_pat_alergi_badge"
                                        class="badge rounded-pill text-bg-danger px-2.5 py-1.5 d-none"
                                        style="font-size: 11px;">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i>Alergi: <span
                                            id="lta_pat_alergi_val">-</span>
                                    </span>
                                </div>
                            </div>

                            <div class="lta-patient-grid">
                                <div class="lta-patient-item">
                                    <div class="lta-patient-item-lbl"><i
                                            class="bi bi-folder2-open me-1 text-primary"></i>No. RM</div>
                                    <div id="lta_pat_no_rm" class="lta-patient-item-val font-monospace text-primary">-
                                    </div>
                                </div>
                                <div class="lta-patient-item">
                                    <div class="lta-patient-item-lbl"><i
                                            class="bi bi-hash me-1 text-secondary"></i>No.
                                        Rawat</div>
                                    <div id="lta_pat_no_rawat" class="lta-patient-item-val font-monospace">-</div>
                                </div>
                                <div class="lta-patient-item">
                                    <div class="lta-patient-item-lbl"><i class="bi bi-cake2 me-1 text-info"></i>Tgl.
                                        Lahir / Umur</div>
                                    <div id="lta_pat_tgl_lahir" class="lta-patient-item-val" title="-">-</div>
                                </div>
                                <div class="lta-patient-item">
                                    <div class="lta-patient-item-lbl"><i
                                            class="bi bi-door-open me-1 text-success"></i>Ruang / Kelas</div>
                                    <div id="lta_pat_ruang" class="lta-patient-item-val" title="-">-</div>
                                </div>
                                <div class="lta-patient-item">
                                    <div class="lta-patient-item-lbl"><i
                                            class="bi bi-person-badge me-1 text-primary"></i>Dokter DPJP</div>
                                    <div id="lta_pat_dpjp" class="lta-patient-item-val" title="-">-</div>
                                </div>
                                <div class="lta-patient-item">
                                    <div class="lta-patient-item-lbl"><i
                                            class="bi bi-calendar-event me-1 text-warning"></i>Tgl. Masuk</div>
                                    <div id="lta_pat_tgl_masuk" class="lta-patient-item-val">-</div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-content">
                            {{-- =================================================================
                            TAB 2: PEMANTAUAN GRAFIK 5-MENIT INTRA-OPERATIF (RM 15 HAL. 1)
                            ================================================================= --}}
                            <div class="tab-pane fade" id="lta-pane-grafik" role="tabpanel">
                                {{-- Live KPI Strip --}}
                                <div class="row g-2 mb-2">
                                    <div class="col-6 col-md-2">
                                        <div class="lta-kpi-card">
                                            <div class="d-flex justify-content-between text-muted"
                                                style="font-size: 11px;">
                                                <span>Slot Aktif</span>
                                                <span id="lta_intra_kpi_offset"
                                                    class="font-monospace fw-bold text-primary">+00m</span>
                                            </div>
                                            <div id="lta_intra_kpi_time"
                                                class="fs-5 font-monospace fw-bold text-dark">
                                                08:00
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-2">
                                        <div class="lta-kpi-card">
                                            <div class="d-flex justify-content-between text-muted"
                                                style="font-size: 11px;">
                                                <span>TD (∨ / ∧)</span>
                                                <span id="lta_intra_kpi_map" class="font-monospace">MAP -</span>
                                            </div>
                                            <div id="lta_intra_kpi_bp"
                                                class="fs-5 font-monospace fw-bold text-primary">
                                                -/-
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-4 col-md-2">
                                        <div class="lta-kpi-card">
                                            <div class="d-flex justify-content-between text-muted"
                                                style="font-size: 11px;">
                                                <span>Nadi</span>
                                                <span class="text-danger fw-bold">●</span>
                                            </div>
                                            <div class="fs-5 font-monospace fw-bold text-danger"><span
                                                    id="lta_intra_kpi_hr">-</span> <small
                                                    class="text-muted fs-6">x/m</small></div>
                                        </div>
                                    </div>
                                    <div class="col-4 col-md-2">
                                        <div class="lta-kpi-card">
                                            <div class="d-flex justify-content-between text-muted"
                                                style="font-size: 11px;">
                                                <span>Respirasi</span>
                                                <span class="text-success fw-bold">○</span>
                                            </div>
                                            <div class="fs-5 font-monospace fw-bold text-success"><span
                                                    id="lta_intra_kpi_rr">-</span> <small
                                                    class="text-muted fs-6">x/m</small></div>
                                        </div>
                                    </div>
                                    <div class="col-4 col-md-2">
                                        <div class="lta-kpi-card">
                                            <div class="d-flex justify-content-between text-muted"
                                                style="font-size: 11px;">
                                                <span>SpO₂</span>
                                                <span class="text-info fw-bold">%</span>
                                            </div>
                                            <div class="fs-5 font-monospace fw-bold text-info"><span
                                                    id="lta_intra_kpi_spo2">-</span><small
                                                    class="text-muted fs-6">%</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-2">
                                        <div class="lta-kpi-card">
                                            <div class="text-muted" style="font-size: 11px;">Status Klinis</div>
                                            <div id="lta_intra_kpi_status"
                                                class="fw-bold text-secondary mt-1 text-truncate"
                                                style="font-size: 13px;">Belum Diisi</div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Workspace Grafik + Touch Dock --}}
                                <div class="row g-3 align-items-start">
                                    {{-- Kolom Kiri: Grafik SVG 5 Menit --}}
                                    <div class="col-12 col-xl-8">
                                        <div class="lta-card mb-2">
                                            <div
                                                class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-2 mb-2 border-bottom">
                                                <div class="d-flex flex-wrap align-items-center gap-2">
                                                    <div class="d-flex align-items-center gap-1">
                                                        <label for="lta_jam_mulai_grafik"
                                                            class="small fw-bold text-muted mb-0">Jam Mulai:</label>
                                                        <input type="time" id="lta_jam_mulai_grafik"
                                                            name="jam_mulai_grafik" value="08:00"
                                                            class="form-control form-control-sm font-monospace fw-bold"
                                                            style="width: 105px;"
                                                            onchange="LtaChart.setStartTime('intra', this.value)">
                                                    </div>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <button type="button" id="lta_intra_mode_panel"
                                                            class="btn btn-primary lta-touch-btn px-2.5"
                                                            style="min-height: 36px; font-size: 11.5px;"
                                                            onclick="LtaChart.setInputMode('intra', 'panel')">
                                                            <i class="bi bi-sliders me-1"></i>Kolom + Stepper (Jari)
                                                        </button>
                                                        <button type="button" id="lta_intra_mode_direct"
                                                            class="btn btn-outline-primary lta-touch-btn px-2.5"
                                                            style="min-height: 36px; font-size: 11.5px;"
                                                            onclick="LtaChart.setInputMode('intra', 'direct')">
                                                            <i class="bi bi-pen me-1"></i>Ketuk Grid (Stylus)
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center gap-1">
                                                    <button type="button"
                                                        class="btn btn-outline-secondary btn-sm fw-semibold"
                                                        style="min-height: 36px;"
                                                        onclick="LtaChart.addColumns('intra', 6)">
                                                        +30 Menit
                                                    </button>
                                                </div>
                                            </div>

                                            {{-- Brush Bar (Mode Stylus / Ketuk Langsung) --}}
                                            <div id="lta_intra_brush_bar"
                                                class="d-none p-2 mb-2 rounded-3 bg-light border d-flex flex-wrap align-items-center gap-1">
                                                <span class="small fw-bold text-muted me-1">Kuas Simbol:</span>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-primary lta-touch-btn lta-brush-btn is-active"
                                                    style="min-height: 36px;" data-phase="intra" data-brush="sbp"
                                                    onclick="LtaChart.setBrush('intra','sbp',this)">∨ Sistolik</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-primary lta-touch-btn lta-brush-btn"
                                                    style="min-height: 36px;" data-phase="intra" data-brush="dbp"
                                                    onclick="LtaChart.setBrush('intra','dbp',this)">∧
                                                    Diastolik</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-danger lta-touch-btn lta-brush-btn"
                                                    style="min-height: 36px;" data-phase="intra" data-brush="hr"
                                                    onclick="LtaChart.setBrush('intra','hr',this)">● Nadi</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-success lta-touch-btn lta-brush-btn"
                                                    style="min-height: 36px;" data-phase="intra" data-brush="rr"
                                                    onclick="LtaChart.setBrush('intra','rr',this)">○ Respirasi</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-secondary lta-touch-btn lta-brush-btn"
                                                    style="min-height: 36px;" data-phase="intra" data-brush="ev_anes"
                                                    onclick="LtaChart.setBrush('intra','ev_anes',this)">X
                                                    Anestesi</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-warning text-dark lta-touch-btn lta-brush-btn"
                                                    style="min-height: 36px;" data-phase="intra" data-brush="ev_tube"
                                                    onclick="LtaChart.setBrush('intra','ev_tube',this)">T
                                                    Int/Ekst</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-success lta-touch-btn lta-brush-btn"
                                                    style="min-height: 36px;" data-phase="intra" data-brush="ev_op"
                                                    onclick="LtaChart.setBrush('intra','ev_op',this)">◀O▶
                                                    Operasi</button>
                                            </div>

                                            {{-- SVG Chart Intra-Op --}}
                                            <div id="lta_intra_scroll" class="lta-chart-scroll">
                                                <svg id="lta_intra_svg" class="lta-svg"
                                                    xmlns="http://www.w3.org/2000/svg"></svg>
                                            </div>

                                            {{-- Legenda Resmi RM 15 --}}
                                            <div
                                                class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 mt-2 border-top small">
                                                <div class="d-flex flex-wrap gap-3">
                                                    <span><strong style="color:#7c3aed;">X</strong> Permulaan/Akhir
                                                        Anestesi</span>
                                                    <span><strong style="color:#d97706;">T</strong>
                                                        Intubasi/Ekstubasi</span>
                                                    <span><strong style="color:#059669;">◀O▶</strong> Permulaan/Akhir
                                                        Operasi</span>
                                                    <span><strong style="color:#2563eb;">∨ ∧</strong> Tekanan
                                                        Darah</span>
                                                    <span><strong style="color:#dc2626;">●</strong> Denyut Nadi</span>
                                                    <span><strong style="color:#0d9488;">○</strong> Respirasi</span>
                                                </div>
                                                <span class="text-muted">Ketuk kolom 5-menit untuk edit</span>
                                            </div>

                                            {{-- Log Marker & Catatan per Menit --}}
                                            <div class="mt-2 p-2 rounded-3 bg-light border">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <span class="small fw-bold text-dark">Log Marker &amp; Catatan per
                                                        Menit</span>
                                                    <span id="lta_intra_ev_cnt" class="small text-muted">0
                                                        catatan</span>
                                                </div>
                                                <div id="lta_intra_ev_list" class="d-flex flex-wrap gap-1 small">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Kolom Kanan: Touch Stepper Dock (Ramah Jari / Sarung Tangan) --}}
                                    <div class="col-12 col-xl-4">
                                        <div class="lta-card mb-2">
                                            <div
                                                class="d-flex align-items-center justify-content-between gap-2 pb-2 mb-2 border-bottom">
                                                <button type="button"
                                                    class="btn btn-outline-secondary lta-touch-btn px-3"
                                                    onclick="LtaChart.stepSlot('intra', -1)">◀ -5m</button>
                                                <div class="text-center">
                                                    <div class="text-muted" style="font-size: 11px;">Slot Intra-Op
                                                    </div>
                                                    <div class="fw-bold font-monospace fs-5 text-dark">
                                                        <span id="lta_intra_dock_time">08:00</span>
                                                        <span id="lta_intra_dock_off"
                                                            class="badge text-bg-primary ms-1"
                                                            style="font-size: 11px;">+00m</span>
                                                    </div>
                                                </div>
                                                <button type="button"
                                                    class="btn btn-outline-secondary lta-touch-btn px-3"
                                                    onclick="LtaChart.stepSlot('intra', 1)">+5m ▶</button>
                                            </div>

                                            <div class="row g-2 mb-2">
                                                <div class="col-7">
                                                    <button type="button" class="btn btn-primary w-100 lta-touch-btn"
                                                        style="font-size: 12px;" onclick="LtaChart.copyPrev('intra')">
                                                        <i class="bi bi-copy me-1"></i>Salin Slot Sebelumnya
                                                    </button>
                                                </div>
                                                <div class="col-5">
                                                    <button type="button"
                                                        class="btn btn-outline-danger w-100 lta-touch-btn"
                                                        style="font-size: 12px;"
                                                        onclick="LtaChart.clearSlot('intra')">
                                                        <i class="bi bi-eraser me-1"></i>Hapus Titik
                                                    </button>
                                                </div>
                                            </div>

                                            {{-- 1-Tap Event Marker RM 15 --}}
                                            <div class="lta-stepper-box mb-2">
                                                <div class="small fw-bold text-dark mb-1">Simbol Marker Waktu (1-Tap)
                                                </div>
                                                <div class="row g-1 mb-2">
                                                    <div class="col-4">
                                                        <button type="button" id="lta_intra_ev_anes"
                                                            class="w-100 lta-ev-btn"
                                                            onclick="LtaChart.toggleEvent('intra','anes')">
                                                            <span style="color:#7c3aed; font-size:15px;">X</span>
                                                            <span>Anestesi</span>
                                                        </button>
                                                    </div>
                                                    <div class="col-4">
                                                        <button type="button" id="lta_intra_ev_tube"
                                                            class="w-100 lta-ev-btn"
                                                            onclick="LtaChart.toggleEvent('intra','tube')">
                                                            <span style="color:#d97706; font-size:15px;">T</span>
                                                            <span>Int / Ekst</span>
                                                        </button>
                                                    </div>
                                                    <div class="col-4">
                                                        <button type="button" id="lta_intra_ev_op"
                                                            class="w-100 lta-ev-btn"
                                                            onclick="LtaChart.toggleEvent('intra','op')">
                                                            <span style="color:#059669; font-size:14px;">◀O▶</span>
                                                            <span>Operasi</span>
                                                        </button>
                                                    </div>
                                                </div>
                                                <input type="text" id="lta_intra_note"
                                                    class="form-control form-control-sm" style="min-height: 38px;"
                                                    placeholder="Catatan menit ini (mis. Induksi, Bayi lahir, Efedrin 10mg)..."
                                                    oninput="LtaChart.setNote('intra', this.value)">
                                            </div>

                                            {{-- Gas O2 / N2O / F / E --}}
                                            <div class="lta-stepper-box mb-2">
                                                <div class="small fw-bold text-dark mb-1">Gas &amp; Inhalasi (Baris
                                                    Atas
                                                    Grafik)</div>
                                                <div class="row g-1">
                                                    <div class="col-3">
                                                        <label class="lta-lbl text-center">O₂</label>
                                                        <input type="text" id="lta_intra_gas_o2"
                                                            class="form-control form-control-sm text-center font-monospace fw-bold"
                                                            style="min-height: 38px;" placeholder="L/m"
                                                            oninput="LtaChart.setGas('intra','o2',this.value)">
                                                    </div>
                                                    <div class="col-3">
                                                        <label class="lta-lbl text-center">N₂O</label>
                                                        <input type="text" id="lta_intra_gas_n2o"
                                                            class="form-control form-control-sm text-center font-monospace fw-bold"
                                                            style="min-height: 38px;" placeholder="L/m"
                                                            oninput="LtaChart.setGas('intra','n2o',this.value)">
                                                    </div>
                                                    <div class="col-3">
                                                        <label class="lta-lbl text-center">F</label>
                                                        <input type="text" id="lta_intra_gas_f"
                                                            class="form-control form-control-sm text-center font-monospace fw-bold"
                                                            style="min-height: 38px;" placeholder="%"
                                                            oninput="LtaChart.setGas('intra','f',this.value)">
                                                    </div>
                                                    <div class="col-3">
                                                        <label class="lta-lbl text-center">E</label>
                                                        <input type="text" id="lta_intra_gas_e"
                                                            class="form-control form-control-sm text-center font-monospace fw-bold"
                                                            style="min-height: 38px;" placeholder="-"
                                                            oninput="LtaChart.setGas('intra','e',this.value)">
                                                    </div>
                                                </div>
                                            </div>


                                            {{-- TD Sistolik & Diastolik --}}
                                            <div class="lta-stepper-box mb-2">
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span class="small fw-bold text-primary">∨ TD Sistolik
                                                        (mmHg)</span>
                                                    <span id="lta_intra_lbl_sbp"
                                                        class="font-monospace fw-bold">-</span>
                                                </div>
                                                <div class="row g-1 mb-2">
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('intra','sbp',-10)">-10</button>
                                                    </div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('intra','sbp',-5)">-5</button>
                                                    </div>
                                                    <div class="col-3"><input type="number" id="lta_intra_inp_sbp"
                                                            class="form-control text-center font-monospace fw-bold lta-touch-btn px-1"
                                                            min="40" max="240" step="5"
                                                            onchange="LtaChart.setVal('intra','sbp',this.value)"></div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('intra','sbp',5)">+5</button>
                                                    </div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('intra','sbp',10)">+10</button>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-between mb-1 pt-1 border-top">
                                                    <span class="small fw-bold text-primary">∧ TD Diastolik
                                                        (mmHg)</span>
                                                    <span id="lta_intra_lbl_dbp"
                                                        class="font-monospace fw-bold">-</span>
                                                </div>
                                                <div class="row g-1">
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('intra','dbp',-10)">-10</button>
                                                    </div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('intra','dbp',-5)">-5</button>
                                                    </div>
                                                    <div class="col-3"><input type="number" id="lta_intra_inp_dbp"
                                                            class="form-control text-center font-monospace fw-bold lta-touch-btn px-1"
                                                            min="20" max="180" step="5"
                                                            onchange="LtaChart.setVal('intra','dbp',this.value)"></div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('intra','dbp',5)">+5</button>
                                                    </div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('intra','dbp',10)">+10</button>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Denyut Nadi --}}
                                            <div class="lta-stepper-box mb-2">
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span class="small fw-bold text-danger">● Denyut Nadi
                                                        (x/mnt)</span>
                                                    <span id="lta_intra_lbl_hr"
                                                        class="font-monospace fw-bold">-</span>
                                                </div>
                                                <div class="row g-1">
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('intra','hr',-10)">-10</button>
                                                    </div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('intra','hr',-5)">-5</button>
                                                    </div>
                                                    <div class="col-3"><input type="number" id="lta_intra_inp_hr"
                                                            class="form-control text-center font-monospace fw-bold lta-touch-btn px-1"
                                                            min="30" max="220"
                                                            onchange="LtaChart.setVal('intra','hr',this.value)"></div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('intra','hr',5)">+5</button></div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('intra','hr',10)">+10</button>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Respirasi & SpO2 --}}
                                            <div class="lta-stepper-box mb-2">
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span class="small fw-bold text-success">○ Respirasi (x/mnt)</span>
                                                    <span id="lta_intra_lbl_rr"
                                                        class="font-monospace fw-bold">-</span>
                                                </div>
                                                <div class="row g-1 mb-2">
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('intra','rr',-4)">-4</button>
                                                    </div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('intra','rr',-2)">-2</button>
                                                    </div>
                                                    <div class="col-3"><input type="number" id="lta_intra_inp_rr"
                                                            class="form-control text-center font-monospace fw-bold lta-touch-btn px-1"
                                                            min="4" max="60"
                                                            onchange="LtaChart.setVal('intra','rr',this.value)"></div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('intra','rr',2)">+2</button></div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('intra','rr',4)">+4</button></div>
                                                </div>
                                                <div class="d-flex justify-content-between mb-1 pt-1 border-top">
                                                    <span class="small fw-bold text-info">SpO₂ (%)</span>
                                                    <span id="lta_intra_lbl_spo2"
                                                        class="font-monospace fw-bold">-</span>
                                                </div>
                                                <div class="row g-1">
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.setVal('intra','spo2',100)">100</button>
                                                    </div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.setVal('intra','spo2',99)">99</button>
                                                    </div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.setVal('intra','spo2',98)">98</button>
                                                    </div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('intra','spo2',-1)">-1</button>
                                                    </div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('intra','spo2',1)">+1</button>
                                                    </div>
                                                </div>
                                            </div>



                                            <button type="button" class="btn btn-success w-100 lta-touch-btn fw-bold"
                                                onclick="ltaSimpanDanLanjutSlot()">
                                                <i class="bi bi-check2-circle me-1"></i>Simpan Draft &amp; Lanjut +5
                                                Menit
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                {{-- Ringkasan Sisi Kanan & Bawah Grafik (Hal. 1 RM 15) --}}
                                <div class="row g-3 mt-1">
                                    <div class="col-md-4">
                                        <div class="lta-card h-100 mb-0">
                                            <div class="lta-card-hdr"><span>Obat Induksi, Maintenance &amp;
                                                    Posisi</span>
                                            </div>
                                            <div class="mb-2">
                                                <label class="lta-lbl" for="lta_obat_induksi">Obat Induksi</label>
                                                <textarea id="lta_obat_induksi" name="obat_induksi" rows="2" class="form-control form-control-sm"
                                                    placeholder="Contoh: Propofol 100mg, Fentanyl 100mcg..."></textarea>
                                            </div>
                                            <div class="mb-2">
                                                <label class="lta-lbl" for="lta_maintenance_anestesi">Maintenance
                                                    (Halothane
                                                    / Enflurane / Sevo / Des / Iso / N2O / O2)</label>
                                                <textarea id="lta_maintenance_anestesi" name="maintenance_anestesi" rows="2"
                                                    class="form-control form-control-sm" placeholder="Contoh: Sevoflurane 2%, O2 2 L/mnt, N2O 2 L/mnt"></textarea>
                                            </div>
                                            <div>
                                                <label class="lta-lbl" for="lta_posisi_pasien">Posisi Pasien</label>
                                                <select id="lta_posisi_pasien" name="posisi_pasien"
                                                    class="form-select form-select-sm">
                                                    <option value="">-- Pilih Posisi --</option>
                                                    <option value="Terlentang">Terlentang (Supine)</option>
                                                    <option value="Tengkurap">Tengkurap (Prone)</option>
                                                    <option value="Litotomi">Litotomi</option>
                                                    <option value="Miring">Miring (Lateral)</option>
                                                    <option value="Duduk">Duduk</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="lta-card h-100 mb-0">
                                            <div class="lta-card-hdr"><span>Cairan Masuk &amp; Keluar (cc)</span></div>
                                            <div class="row g-2 mb-2">
                                                <div class="col-6">
                                                    <label class="lta-lbl">RL (cc)</label>
                                                    <input type="number" id="lta_cm_rl"
                                                        class="form-control form-control-sm" min="0"
                                                        placeholder="0">
                                                </div>
                                                <div class="col-6">
                                                    <label class="lta-lbl">NaCl (cc)</label>
                                                    <input type="number" id="lta_cm_nacl"
                                                        class="form-control form-control-sm" min="0"
                                                        placeholder="0">
                                                </div>
                                                <div class="col-6">
                                                    <label class="lta-lbl">Koloid (cc)</label>
                                                    <input type="number" id="lta_cm_koloid"
                                                        class="form-control form-control-sm" min="0"
                                                        placeholder="0">
                                                </div>
                                                <div class="col-6">
                                                    <label class="lta-lbl">Darah (cc)</label>
                                                    <input type="number" id="lta_cm_darah"
                                                        class="form-control form-control-sm" min="0"
                                                        placeholder="0">
                                                </div>
                                                <div class="col-6">
                                                    <label class="lta-lbl">Lainnya (Nama)</label>
                                                    <input type="text" id="lta_cm_lain_nama"
                                                        class="form-control form-control-sm"
                                                        placeholder="mis. Ringer Asetat">
                                                </div>
                                                <div class="col-6">
                                                    <label class="lta-lbl">Lainnya (cc)</label>
                                                    <input type="number" id="lta_cm_lain_cc"
                                                        class="form-control form-control-sm" min="0"
                                                        placeholder="0">
                                                </div>
                                            </div>
                                            <div class="row g-2 pt-2 border-top">
                                                <div class="col-6">
                                                    <label class="lta-lbl text-danger">Urine (cc)</label>
                                                    <input type="number" id="lta_ck_urine"
                                                        class="form-control form-control-sm" min="0"
                                                        placeholder="0">
                                                </div>
                                                <div class="col-6">
                                                    <label class="lta-lbl text-danger">Perdarahan (cc)</label>
                                                    <input type="number" id="lta_ck_perdarahan"
                                                        class="form-control form-control-sm" min="0"
                                                        placeholder="0">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="lta-card h-100 mb-0">
                                            <div class="lta-card-hdr"><span>Kejadian Penting &amp; Lahir Bayi
                                                    (SC)</span>
                                            </div>
                                            <div class="mb-2">
                                                <label class="lta-lbl" for="lta_kejadian_penting">Kejadian Penting
                                                    Selama
                                                    Operasi</label>
                                                <textarea id="lta_kejadian_penting" name="kejadian_penting" rows="2" class="form-control form-control-sm"
                                                    placeholder="Ringkasan kejadian penting..."></textarea>
                                            </div>
                                            <div class="row g-2 pt-2 border-top">
                                                <div class="col-6">
                                                    <label class="lta-lbl">Lahir Bayi Jam (WIB)</label>
                                                    <input type="time" id="lta_bayi_lahir_jam"
                                                        name="bayi_lahir_jam" class="form-control form-control-sm">
                                                </div>
                                                <div class="col-6">
                                                    <label class="lta-lbl">Jenis Kelamin</label>
                                                    <select id="lta_bayi_jk" name="bayi_jk"
                                                        class="form-select form-select-sm">
                                                        <option value="">-</option>
                                                        <option value="L">Laki-laki (L)</option>
                                                        <option value="P">Perempuan (P)</option>
                                                    </select>
                                                </div>
                                                <div class="col-6">
                                                    <label class="lta-lbl">Berat Badan (gram)</label>
                                                    <input type="text" id="lta_bayi_bb" name="bayi_bb"
                                                        class="form-control form-control-sm" placeholder="mis. 3100">
                                                </div>
                                                <div class="col-6">
                                                    <label class="lta-lbl">Apgar Score</label>
                                                    <input type="text" id="lta_bayi_apgar" name="bayi_apgar"
                                                        class="form-control form-control-sm" placeholder="mis. 8 / 9">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- =================================================================
                            TAB 1 (DEFAULT): IDENTITAS, TIM, PRATINDAKAN & TEKNIK ANESTESI (HAL. 1)
                            ================================================================= --}}
                            <div class="tab-pane fade show active" id="lta-pane-identitas" role="tabpanel">
                                <div class="lta-card">
                                    <div class="lta-card-hdr"><span>Informasi Tindakan, Waktu &amp; Tim</span></div>
                                    <div class="row g-2 mb-2">
                                        <div class="col-6 col-md-2">
                                            <label class="lta-lbl">Sifat Tindakan</label>
                                            <select id="lta_sifat_tindakan" name="sifat_tindakan"
                                                class="form-select form-select-sm">
                                                <option value="Elektif">Elektif</option>
                                                <option value="Cito">Cito</option>
                                            </select>
                                        </div>
                                        <div class="col-6 col-md-2">
                                            <label class="lta-lbl">Tanggal</label>
                                            <input type="date" id="lta_tanggal" name="tanggal"
                                                class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <label class="lta-lbl">Alergi</label>
                                            <input type="text" id="lta_alergi" name="alergi"
                                                class="form-control form-control-sm"
                                                placeholder="Tidak ada / sebutkan...">
                                        </div>
                                        <div class="col-6 col-md-2">
                                            <label class="lta-lbl">Anestesi Mulai</label>
                                            <input type="time" id="lta_anestesi_mulai" name="anestesi_mulai"
                                                class="form-control form-control-sm" onchange="ltaHitungDurasi()">
                                        </div>
                                        <div class="col-6 col-md-2">
                                            <label class="lta-lbl">Anestesi Selesai</label>
                                            <input type="time" id="lta_anestesi_selesai" name="anestesi_selesai"
                                                class="form-control form-control-sm" onchange="ltaHitungDurasi()">
                                        </div>
                                        <div class="col-6 col-md-2">
                                            <label class="lta-lbl">Lama Anestesi</label>
                                            <input type="text" id="lta_anestesi_lama" name="anestesi_lama"
                                                class="form-control form-control-sm" placeholder="Auto">
                                        </div>
                                        <div class="col-6 col-md-2">
                                            <label class="lta-lbl">Operasi Mulai</label>
                                            <input type="time" id="lta_operasi_mulai" name="operasi_mulai"
                                                class="form-control form-control-sm" onchange="ltaHitungDurasi()">
                                        </div>
                                        <div class="col-6 col-md-2">
                                            <label class="lta-lbl">Operasi Selesai</label>
                                            <input type="time" id="lta_operasi_selesai" name="operasi_selesai"
                                                class="form-control form-control-sm" onchange="ltaHitungDurasi()">
                                        </div>
                                        <div class="col-6 col-md-2">
                                            <label class="lta-lbl">Lama Operasi</label>
                                            <input type="text" id="lta_operasi_lama" name="operasi_lama"
                                                class="form-control form-control-sm" placeholder="Auto">
                                        </div>
                                    </div>

                                    <div class="row g-2 mb-2">
                                        <div class="col-md-3">
                                            <label class="lta-lbl">Diagnosis Awal</label>
                                            <textarea id="lta_diagnosis_awal" name="diagnosis_awal" rows="2" class="form-control form-control-sm"></textarea>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="lta-lbl">Rencana Tindakan</label>
                                            <textarea id="lta_rencana_tindakan" name="rencana_tindakan" rows="2" class="form-control form-control-sm"></textarea>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="lta-lbl">Tindakan yang Dilakukan</label>
                                            <textarea id="lta_tindakan_dilakukan" name="tindakan_dilakukan" rows="2" class="form-control form-control-sm"></textarea>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="lta-lbl">Diagnosis Setelah Tindakan</label>
                                            <textarea id="lta_diagnosis_setelah_tindakan" name="diagnosis_setelah_tindakan" rows="2"
                                                class="form-control form-control-sm"></textarea>
                                        </div>
                                    </div>

                                    <div
                                        class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-2 mt-2 border-top mb-2">
                                        <span class="small fw-bold text-primary text-uppercase"><i
                                                class="bi bi-people-fill me-1"></i>Tim Operasi &amp; Anestesi</span>
                                        <button type="button"
                                            class="btn btn-outline-primary btn-sm py-0.5 px-2 fw-semibold"
                                            style="font-size: 11px;" onclick="ltaTarikTimDariLaporanOperasi()">
                                            <i class="bi bi-arrow-down-circle me-1"></i>Tarik Tim dari Laporan Operasi
                                        </button>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-md-3">
                                            <label class="lta-lbl">Dokter Operator</label>
                                            <select id="lta_kd_operator" name="kd_operator"
                                                class="form-select form-select-sm lta-select2-dokter">
                                                <option value="">-- Pilih Operator --</option>
                                                @foreach ($ltaDokterList as $d)
                                                    <option value="{{ $d->kd_dokter }}">{{ $d->nm_dokter }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="lta-lbl">Asisten Operator</label>
                                            <select id="lta_asisten_operator" name="asisten_operator"
                                                class="form-select form-select-sm lta-select2-petugas">
                                                <option value="">-- Cari Asisten Operator --</option>
                                                @foreach ($ltaPetugasList as $ptg)
                                                    <option value="{{ $ptg->nama }}">{{ $ptg->nama }}
                                                        ({{ $ptg->nip }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="lta-lbl">Dokter Anestesi</label>
                                            <select id="lta_kd_dokter_anestesi" name="kd_dokter_anestesi"
                                                class="form-select form-select-sm lta-select2-dokter">
                                                <option value="">-- Pilih Dokter Anestesi --</option>
                                                @foreach ($ltaDokterAnestesiList as $d)
                                                    <option value="{{ $d->kd_dokter }}">{{ $d->nm_dokter }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="lta-lbl">Penata Anestesi</label>
                                            <select id="lta_penata_anestesi" name="penata_anestesi"
                                                class="form-select form-select-sm lta-select2-petugas">
                                                <option value="">-- Cari Penata Anestesi --</option>
                                                @foreach ($ltaPetugasList as $ptg)
                                                    <option value="{{ $ptg->nama }}">{{ $ptg->nama }}
                                                        ({{ $ptg->nip }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="lta-lbl">Asisten Dokter Anestesi 1</label>
                                            <select id="lta_as_anes_1"
                                                class="form-select form-select-sm lta-select2-petugas">
                                                <option value="">-- Cari Asisten Anestesi 1 --</option>
                                                @foreach ($ltaPetugasList as $ptg)
                                                    <option value="{{ $ptg->nama }}">{{ $ptg->nama }}
                                                        ({{ $ptg->nip }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="lta-lbl">Asisten Dokter Anestesi 2</label>
                                            <select id="lta_as_anes_2"
                                                class="form-select form-select-sm lta-select2-petugas">
                                                <option value="">-- Cari Asisten Anestesi 2 --</option>
                                                @foreach ($ltaPetugasList as $ptg)
                                                    <option value="{{ $ptg->nama }}">{{ $ptg->nama }}
                                                        ({{ $ptg->nip }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="lta-lbl">Perawat 1 (Onloop / Sirkuler)</label>
                                            <select id="lta_perawat_1"
                                                class="form-select form-select-sm lta-select2-petugas">
                                                <option value="">-- Cari Perawat 1 --</option>
                                                @foreach ($ltaPetugasList as $ptg)
                                                    <option value="{{ $ptg->nama }}">{{ $ptg->nama }}
                                                        ({{ $ptg->nip }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="lta-lbl">Perawat 2</label>
                                            <select id="lta_perawat_2"
                                                class="form-select form-select-sm lta-select2-petugas">
                                                <option value="">-- Cari Perawat 2 --</option>
                                                @foreach ($ltaPetugasList as $ptg)
                                                    <option value="{{ $ptg->nama }}">{{ $ptg->nama }}
                                                        ({{ $ptg->nip }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                {{-- Pemeriksaan Pratindakan --}}
                                <div class="lta-card">
                                    <div class="lta-card-hdr">
                                        <span>Pemeriksaan Pratindakan</span>
                                        <button type="button"
                                            class="btn btn-outline-info btn-sm py-0.5 px-2 fw-semibold"
                                            style="font-size: 11px;" onclick="ltaTarikPraTindakanDariAsesmen()">
                                            <i class="bi bi-clipboard2-pulse me-1"></i>Tarik dari Asesmen Pra-Anestesi
                                            (RM 14c)
                                        </button>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-4 col-md-2"><label class="lta-lbl">TD (mmHg)</label><input
                                                type="text" id="lta_pra_td" name="pra_td"
                                                class="form-control form-control-sm" placeholder="120/80"></div>
                                        <div class="col-4 col-md-2"><label class="lta-lbl">HR (x/mnt)</label><input
                                                type="text" id="lta_pra_hr" name="pra_hr"
                                                class="form-control form-control-sm" placeholder="80"></div>
                                        <div class="col-4 col-md-2"><label class="lta-lbl">RR (x/mnt)</label><input
                                                type="text" id="lta_pra_rr" name="pra_rr"
                                                class="form-control form-control-sm" placeholder="18"></div>
                                        <div class="col-4 col-md-2"><label class="lta-lbl">Suhu (°C)</label><input
                                                type="text" id="lta_pra_suhu" name="pra_suhu"
                                                class="form-control form-control-sm" placeholder="36.5"></div>
                                        <div class="col-4 col-md-2"><label class="lta-lbl">BB (kg)</label><input
                                                type="text" id="lta_pra_bb" name="pra_bb"
                                                class="form-control form-control-sm"></div>
                                        <div class="col-4 col-md-2"><label class="lta-lbl">ASA</label>
                                            <select id="lta_pra_asa" name="pra_asa"
                                                class="form-select form-select-sm">
                                                <option value="">-</option>
                                                <option value="ASA I">ASA I</option>
                                                <option value="ASA II">ASA II</option>
                                                <option value="ASA III">ASA III</option>
                                                <option value="ASA IV">ASA IV</option>
                                                <option value="ASA V">ASA V</option>
                                                <option value="ASA I E">ASA I E</option>
                                                <option value="ASA II E">ASA II E</option>
                                                <option value="ASA III E">ASA III E</option>
                                            </select>
                                        </div>
                                        <div class="col-4 col-md-2"><label class="lta-lbl">Hb (g/dL)</label><input
                                                type="text" id="lta_pra_hb" name="pra_hb"
                                                class="form-control form-control-sm"></div>
                                        <div class="col-4 col-md-2"><label class="lta-lbl">HT (%)</label><input
                                                type="text" id="lta_pra_ht" name="pra_ht"
                                                class="form-control form-control-sm"></div>
                                        <div class="col-4 col-md-2"><label class="lta-lbl">Gol. Darah</label><input
                                                type="text" id="lta_pra_gol_darah" name="pra_gol_darah"
                                                class="form-control form-control-sm"></div>
                                        <div class="col-md-3"><label class="lta-lbl">Kesan EKG</label><input
                                                type="text" id="lta_pra_kesan_ekg" name="pra_kesan_ekg"
                                                class="form-control form-control-sm"></div>
                                        <div class="col-md-3"><label class="lta-lbl">Lain-lain</label><input
                                                type="text" id="lta_pra_lain_lain" name="pra_lain_lain"
                                                class="form-control form-control-sm"></div>
                                    </div>
                                </div>

                                {{-- Premedikasi, Teknik Anestesi, Infus & Komplikasi --}}
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="lta-card h-100 mb-0">
                                            <div class="lta-card-hdr"><span>Premedikasi &amp; Oksigenasi</span></div>
                                            <div class="mb-2"><label class="lta-lbl">Dilakukan di</label><input
                                                    type="text" id="lta_premedikasi_lokasi"
                                                    name="premedikasi_lokasi" class="form-control form-control-sm"
                                                    placeholder="Ruang Persiapan / OK">
                                            </div>
                                            <div class="mb-2"><label class="lta-lbl">Obat Premedikasi</label>
                                                <textarea id="lta_premedikasi_obat" name="premedikasi_obat" rows="2" class="form-control form-control-sm"></textarea>
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-6"><label class="lta-lbl">Oksigenasi
                                                        (mnt)</label><input type="text" id="lta_oksigenasi_menit"
                                                        name="oksigenasi_menit"
                                                        class="form-control form-control-sm">
                                                </div>
                                                <div class="col-6"><label class="lta-lbl">Aliran
                                                        (L/mnt)</label><input type="text"
                                                        id="lta_oksigenasi_liter" name="oksigenasi_liter"
                                                        class="form-control form-control-sm">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="lta-card h-100 mb-0">
                                            <div class="lta-card-hdr"><span>Teknik Anestesi</span></div>
                                            <div class="row g-2">
                                                <div class="col-6"><label class="lta-lbl">IV</label>
                                                    <select id="lta_teknik_iv" name="teknik_iv"
                                                        class="form-select form-select-sm">
                                                        <option value="">-</option>
                                                        <option value="drip">Drip</option>
                                                        <option value="intermiten">Intermiten</option>
                                                    </select>
                                                </div>
                                                <div class="col-6"><label class="lta-lbl">Umum Inhalasi</label>
                                                    <select id="lta_teknik_umum_inhalasi"
                                                        name="teknik_umum_inhalasi"
                                                        class="form-select form-select-sm">
                                                        <option value="">-</option>
                                                        <option value="semi closed">Semi Closed</option>
                                                        <option value="semi open">Semi Open</option>
                                                        <option value="closed">Closed</option>
                                                    </select>
                                                </div>
                                                <div class="col-7"><label class="lta-lbl">SR/AR/RK
                                                        (ET/NT/No/Masker)</label><input type="text"
                                                        id="lta_teknik_alat_nafas" name="teknik_alat_nafas"
                                                        class="form-control form-control-sm"
                                                        placeholder="ET No. 7.0">
                                                </div>
                                                <div class="col-5"><label class="lta-lbl">Ventilasi</label>
                                                    <select id="lta_teknik_ventilasi" name="teknik_ventilasi"
                                                        class="form-select form-select-sm">
                                                        <option value="">-</option>
                                                        <option value="mesin">Mesin</option>
                                                        <option value="tangan">Tangan</option>
                                                    </select>
                                                </div>
                                                <div class="col-6"><label class="lta-lbl">Regional</label>
                                                    <select id="lta_teknik_regional" name="teknik_regional"
                                                        class="form-select form-select-sm">
                                                        <option value="">-</option>
                                                        <option value="Spinal">Spinal</option>
                                                        <option value="Epidural">Epidural</option>
                                                        <option value="Blok">Blok</option>
                                                    </select>
                                                </div>
                                                <div class="col-6"><label class="lta-lbl">Posisi
                                                        Puncture</label><input type="text"
                                                        id="lta_regional_posisi" name="regional_posisi"
                                                        class="form-control form-control-sm"
                                                        placeholder="Duduk / LLD">
                                                </div>
                                                <div class="col-6"><label class="lta-lbl">Level</label><input
                                                        type="text" id="lta_regional_level"
                                                        name="regional_level" class="form-control form-control-sm"
                                                        placeholder="L3-L4"></div>
                                                <div class="col-6"><label class="lta-lbl">Pendekatan</label>
                                                    <select id="lta_regional_pendekatan" name="regional_pendekatan"
                                                        class="form-select form-select-sm">
                                                        <option value="">-</option>
                                                        <option value="Median">Median</option>
                                                        <option value="Paramedian">Paramedian</option>
                                                    </select>
                                                </div>
                                                <div class="col-7"><label class="lta-lbl">Obat
                                                        Regional</label><input type="text" id="lta_regional_obat"
                                                        name="regional_obat" class="form-control form-control-sm"
                                                        placeholder="Bupivacaine 0.5%">
                                                </div>
                                                <div class="col-5"><label class="lta-lbl">Volume (cc)</label><input
                                                        type="text" id="lta_regional_volume"
                                                        name="regional_volume" class="form-control form-control-sm"
                                                        placeholder="2.5 cc"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="lta-card h-100 mb-0">
                                            <div class="lta-card-hdr"><span>Infus, CVC &amp; Komplikasi</span></div>
                                            <div class="row g-2 mb-2">
                                                <div class="col-6"><label class="lta-lbl">Infus Tangan</label>
                                                    <select id="lta_infus_tangan" name="infus_tangan"
                                                        class="form-select form-select-sm">
                                                        <option value="">-</option>
                                                        <option value="Kanan">Kanan</option>
                                                        <option value="Kiri">Kiri</option>
                                                        <option value="Kanan & Kiri">Kanan &amp; Kiri</option>
                                                    </select>
                                                </div>
                                                <div class="col-6"><label class="lta-lbl">Infus Kaki</label>
                                                    <select id="lta_infus_kaki" name="infus_kaki"
                                                        class="form-select form-select-sm">
                                                        <option value="">-</option>
                                                        <option value="Kanan">Kanan</option>
                                                        <option value="Kiri">Kiri</option>
                                                    </select>
                                                </div>
                                                <div class="col-6"><label class="lta-lbl">Lokasi
                                                        Infus</label><input type="text" id="lta_infus_lokasi"
                                                        name="infus_lokasi" class="form-control form-control-sm">
                                                </div>
                                                <div class="col-6"><label class="lta-lbl">Jarum Infus
                                                        No.</label><input type="text" id="lta_infus_jarum"
                                                        name="infus_jarum" class="form-control form-control-sm"
                                                        placeholder="18G / 20G">
                                                </div>
                                                <div class="col-5"><label class="lta-lbl">CVC</label>
                                                    <select id="lta_cvc_terpasang" name="cvc_terpasang"
                                                        class="form-select form-select-sm">
                                                        <option value="Tidak">Tidak</option>
                                                        <option value="Ya">Ya</option>
                                                    </select>
                                                </div>
                                                <div class="col-7"><label class="lta-lbl">CVC Terpasang
                                                        di</label><input type="text" id="lta_cvc_lokasi"
                                                        name="cvc_lokasi" class="form-control form-control-sm">
                                                </div>
                                            </div>
                                            <div class="mb-2"><label class="lta-lbl">Komplikasi Akut
                                                    Anestesi</label><input type="text" id="lta_komplikasi_akut"
                                                    name="komplikasi_akut" class="form-control form-control-sm">
                                            </div>
                                            <div class="mb-2"><label class="lta-lbl">Penanganan
                                                    Komplikasi</label><input type="text"
                                                    id="lta_penanganan_komplikasi" name="penanganan_komplikasi"
                                                    class="form-control form-control-sm">
                                            </div>
                                            <div><label class="lta-lbl">Keterangan Lain</label><input type="text"
                                                    id="lta_keterangan_lain" name="keterangan_lain"
                                                    class="form-control form-control-sm"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- =================================================================
                            TAB 3: PEMAKAIAN OBAT/BAHAN/ALAT & PERINTAH DI RUANGAN (HAL. 2)
                            ================================================================= --}}
                            <div class="tab-pane fade" id="lta-pane-obat" role="tabpanel">
                                <!--  -->
                                <div class="lta-card">
                                    <div class="lta-card-hdr"><span>Perintah di Ruangan (Berlaku 24 Jam Post
                                            Operasi)</span>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <label class="lta-lbl">Pengawasan TD/Nadi/RR/Suhu tiap ½ jam
                                                        selama
                                                        (jam)</label>
                                                    <input type="text" id="lta_pr_pengawasan_jam"
                                                        class="form-control form-control-sm"
                                                        placeholder="mis. 2 jam">
                                                </div>
                                                <div class="col-6">
                                                    <label class="lta-lbl">Bila terjadi kegawatan menghubungi</label>
                                                    <input type="text" id="lta_pr_kegawatan"
                                                        class="form-control form-control-sm"
                                                        placeholder="Dokter Jaga / Dokter Anestesi">
                                                </div>
                                                <div class="col-12">
                                                    <label class="lta-lbl">Program Cairan</label>
                                                    <textarea id="lta_pr_program_cairan" rows="2" class="form-control form-control-sm"
                                                        placeholder="mis. RL 20 tpm..."></textarea>
                                                </div>
                                                <div class="col-12">
                                                    <label class="lta-lbl">Program Analgetik</label>
                                                    <textarea id="lta_pr_program_analgetik" rows="2" class="form-control form-control-sm"
                                                        placeholder="mis. Ketorolac 30mg/8 jam IV..."></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="row g-2">
                                                <div class="col-12">
                                                    <label class="lta-lbl">Jika terjadi mual diberi</label>
                                                    <input type="text" id="lta_pr_jika_mual"
                                                        class="form-control form-control-sm"
                                                        placeholder="mis. Ondansetron 4mg IV">
                                                </div>
                                                <div class="col-12">
                                                    <label class="lta-lbl">Jika menggigil diberi</label>
                                                    <input type="text" id="lta_pr_jika_menggigil"
                                                        class="form-control form-control-sm"
                                                        placeholder="mis. Petidin 25mg IV / selimut hangat">
                                                </div>
                                                <div class="col-4">
                                                    <label class="lta-lbl">Jika Tensi &lt; (mmHg)</label>
                                                    <input type="text" id="lta_pr_tensi_batas"
                                                        class="form-control form-control-sm" placeholder="90/60">
                                                </div>
                                                <div class="col-8">
                                                    <label class="lta-lbl">Lakukan</label>
                                                    <input type="text" id="lta_pr_tensi_lakukan"
                                                        class="form-control form-control-sm"
                                                        placeholder="Loading RL 500cc, lapor dr. Anestesi">
                                                </div>
                                                <div class="col-12">
                                                    <label class="lta-lbl">Catatan Lain</label>
                                                    <input type="text" id="lta_pr_catatan_lain"
                                                        class="form-control form-control-sm">
                                                </div>
                                                <div class="col-6">
                                                    <label class="lta-lbl">Asisten/Penata Anestesi</label>
                                                    <input type="text" id="lta_pr_asisten"
                                                        class="form-control form-control-sm">
                                                </div>
                                                <div class="col-6">
                                                    <label class="lta-lbl">Jam Perintah (WIB)</label>
                                                    <input type="time" id="lta_pr_jam"
                                                        class="form-control form-control-sm">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- =================================================================
                            TAB 4: Pemantauan Fisiologis Pemulihan + GRAFIK SUHU 33-43°C + SKOR (HAL. 3)
                            ================================================================= --}}
                            <div class="tab-pane fade" id="lta-pane-rr" role="tabpanel">
                                <div class="lta-card">
                                    <div class="lta-card-hdr"><span>Ruang Pemulihan (Recovery Room)</span></div>
                                    <div class="row g-2">
                                        <div class="col-6 col-md-2">
                                            <label class="lta-lbl">Jam Masuk RR</label>
                                            <input type="time" id="lta_rr_jam_masuk" name="rr_jam_masuk"
                                                class="form-control form-control-sm"
                                                onchange="LtaChart.setStartTime('recovery', this.value)">
                                        </div>
                                        <div class="col-6 col-md-2">
                                            <label class="lta-lbl">Jam Keluar RR</label>
                                            <input type="time" id="lta_rr_jam_keluar" name="rr_jam_keluar"
                                                class="form-control form-control-sm">
                                        </div>
                                        <div class="col-12 col-md-8">
                                            <div class="row g-2">
                                                <div class="col-12 col-md-4">
                                                    <label class="lta-lbl">Perawat Ruang Pemulihan</label>
                                                    <select id="lta_rr_perawat" name="rr_perawat"
                                                        class="form-select form-select-sm lta-select2-petugas">
                                                        <option value="">-- Cari Perawat RR --</option>
                                                        @foreach ($ltaPetugasList as $ptg)
                                                            <option value="{{ $ptg->nama }}">{{ $ptg->nama }}
                                                                ({{ $ptg->nip }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <label class="lta-lbl">Dokter Ruang Pemulihan</label>
                                                    <select id="lta_rr_dokter" name="rr_dokter" data-tags="1"
                                                        class="form-select form-select-sm lta-select2-dokter">
                                                        <option value="">-- Cari Dokter RR --</option>
                                                        @foreach ($ltaDokterList as $d)
                                                            <option value="{{ $d->nm_dokter }}">{{ $d->nm_dokter }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-12 col-md-4">
                                                    <label class="lta-lbl">Perawat Ruangan</label>
                                                    <select id="lta_rr_perawat_ruangan" name="rr_perawat_ruangan"
                                                        class="form-select form-select-sm lta-select2-petugas">
                                                        <option value="">-- Cari Perawat Ruangan --</option>
                                                        @foreach ($ltaPetugasList as $ptg)
                                                            <option value="{{ $ptg->nama }}">{{ $ptg->nama }}
                                                                ({{ $ptg->nip }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Grafik Pemantauan Ruang Pemulihan (Dual Scale 33-43°C & 0-240) --}}
                                <div class="row g-3 align-items-start mb-3">
                                    <div class="col-12 col-xl-8">
                                        <div class="lta-card mb-0">
                                            <div
                                                class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-2 mb-2 border-bottom">
                                                <div class="d-flex flex-wrap align-items-center gap-2">
                                                    <div class="d-flex align-items-center gap-1">
                                                        <label for="lta_rr_jam_mulai_grafik"
                                                            class="small fw-bold text-muted mb-0">Jam Mulai
                                                            RR:</label>
                                                        <input type="time" id="lta_rr_jam_mulai_grafik"
                                                            name="rr_jam_mulai_grafik" value="09:00"
                                                            class="form-control form-control-sm font-monospace fw-bold"
                                                            style="width: 105px;"
                                                            onchange="LtaChart.setStartTime('recovery', this.value)">
                                                    </div>
                                                    <div class="btn-group btn-group-sm">
                                                        <button type="button" id="lta_recovery_mode_panel"
                                                            class="btn btn-primary lta-touch-btn px-2.5"
                                                            style="min-height: 36px; font-size: 11.5px;"
                                                            onclick="LtaChart.setInputMode('recovery', 'panel')">Kolom
                                                            +
                                                            Stepper</button>
                                                        <button type="button" id="lta_recovery_mode_direct"
                                                            class="btn btn-outline-primary lta-touch-btn px-2.5"
                                                            style="min-height: 36px; font-size: 11.5px;"
                                                            onclick="LtaChart.setInputMode('recovery', 'direct')">Ketuk
                                                            Grid</button>
                                                    </div>
                                                </div>
                                                <button type="button"
                                                    class="btn btn-outline-secondary btn-sm fw-semibold"
                                                    style="min-height: 36px;"
                                                    onclick="LtaChart.addColumns('recovery', 6)">+30 Menit</button>
                                            </div>

                                            <div id="lta_recovery_brush_bar"
                                                class="d-none p-2 mb-2 rounded-3 bg-light border d-flex flex-wrap align-items-center gap-1">
                                                <span class="small fw-bold text-muted me-1">Kuas Simbol RR:</span>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-primary lta-touch-btn lta-brush-btn is-active"
                                                    style="min-height: 36px;" data-phase="recovery"
                                                    data-brush="sbp"
                                                    onclick="LtaChart.setBrush('recovery','sbp',this)">∨
                                                    Sistolik</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-primary lta-touch-btn lta-brush-btn"
                                                    style="min-height: 36px;" data-phase="recovery"
                                                    data-brush="dbp"
                                                    onclick="LtaChart.setBrush('recovery','dbp',this)">∧
                                                    Diastolik</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-danger lta-touch-btn lta-brush-btn"
                                                    style="min-height: 36px;" data-phase="recovery"
                                                    data-brush="hr"
                                                    onclick="LtaChart.setBrush('recovery','hr',this)">● Nadi</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-success lta-touch-btn lta-brush-btn"
                                                    style="min-height: 36px;" data-phase="recovery"
                                                    data-brush="rr"
                                                    onclick="LtaChart.setBrush('recovery','rr',this)">○
                                                    Respirasi</button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-warning text-dark lta-touch-btn lta-brush-btn"
                                                    style="min-height: 36px;" data-phase="recovery"
                                                    data-brush="temp"
                                                    onclick="LtaChart.setBrush('recovery','temp',this)">◆ Suhu
                                                    (°C)</button>
                                            </div>

                                            <div id="lta_recovery_scroll" class="lta-chart-scroll">
                                                <svg id="lta_recovery_svg" class="lta-svg"
                                                    xmlns="http://www.w3.org/2000/svg"></svg>
                                            </div>
                                            <div class="d-flex flex-wrap gap-3 pt-2 mt-2 border-top small">
                                                <span><strong style="color:#2563eb;">∨ ∧</strong> Tekanan Darah</span>
                                                <span><strong style="color:#dc2626;">●</strong> Nadi</span>
                                                <span><strong style="color:#0d9488;">○</strong> Respirasi</span>
                                                <span><strong style="color:#ea580c;">◆</strong> Suhu (Skala
                                                    33–43°C)</span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Touch Dock RR --}}
                                    <div class="col-12 col-xl-4">
                                        <div class="lta-card mb-0">
                                            <div
                                                class="d-flex align-items-center justify-content-between gap-2 pb-2 mb-2 border-bottom">
                                                <button type="button"
                                                    class="btn btn-outline-secondary lta-touch-btn px-3"
                                                    onclick="LtaChart.stepSlot('recovery', -1)">◀ -5m</button>
                                                <div class="text-center">
                                                    <div class="text-muted" style="font-size: 11px;">Slot Ruang
                                                        Pemulihan
                                                    </div>
                                                    <div class="fw-bold font-monospace fs-5 text-dark">
                                                        <span id="lta_recovery_dock_time">09:00</span>
                                                        <span id="lta_recovery_dock_off"
                                                            class="badge text-bg-warning text-dark ms-1"
                                                            style="font-size: 11px;">+00m</span>
                                                    </div>
                                                </div>
                                                <button type="button"
                                                    class="btn btn-outline-secondary lta-touch-btn px-3"
                                                    onclick="LtaChart.stepSlot('recovery', 1)">+5m ▶</button>
                                            </div>

                                            <div class="row g-2 mb-2">
                                                <div class="col-7">
                                                    <button type="button"
                                                        class="btn btn-primary w-100 lta-touch-btn"
                                                        style="font-size: 12px;"
                                                        onclick="LtaChart.copyPrev('recovery')">
                                                        <i class="bi bi-copy me-1"></i>Salin Slot Sebelumnya
                                                    </button>
                                                </div>
                                                <div class="col-5">
                                                    <button type="button"
                                                        class="btn btn-outline-danger w-100 lta-touch-btn"
                                                        style="font-size: 12px;"
                                                        onclick="LtaChart.clearSlot('recovery')">Hapus</button>
                                                </div>
                                            </div>

                                            <div class="lta-stepper-box mb-2">
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span class="small fw-bold text-primary">∨ Sistolik / ∧
                                                        Diastolik</span>
                                                    <span id="lta_recovery_lbl_bp"
                                                        class="font-monospace fw-bold">-/-</span>
                                                </div>
                                                <div class="row g-1 mb-1">
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('recovery','sbp',-5)">S-5</button>
                                                    </div>
                                                    <div class="col-3"><input type="number"
                                                            id="lta_recovery_inp_sbp"
                                                            class="form-control text-center font-monospace fw-bold lta-touch-btn px-1"
                                                            placeholder="Sys"
                                                            onchange="LtaChart.setVal('recovery','sbp',this.value)">
                                                    </div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('recovery','sbp',5)">S+5</button>
                                                    </div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('recovery','dbp',-5)">D-5</button>
                                                    </div>
                                                    <div class="col-3"><input type="number"
                                                            id="lta_recovery_inp_dbp"
                                                            class="form-control text-center font-monospace fw-bold lta-touch-btn px-1"
                                                            placeholder="Dia"
                                                            onchange="LtaChart.setVal('recovery','dbp',this.value)">
                                                    </div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('recovery','dbp',5)">D+5</button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="lta-stepper-box mb-2">
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span class="small fw-bold text-danger">● Nadi</span>
                                                    <span class="small fw-bold text-success">○ Respirasi</span>
                                                </div>
                                                <div class="row g-1">
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('recovery','hr',-5)">-5</button>
                                                    </div>
                                                    <div class="col-3"><input type="number"
                                                            id="lta_recovery_inp_hr"
                                                            class="form-control text-center font-monospace fw-bold lta-touch-btn px-1"
                                                            placeholder="HR"
                                                            onchange="LtaChart.setVal('recovery','hr',this.value)">
                                                    </div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('recovery','hr',5)">+5</button>
                                                    </div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('recovery','rr',-2)">-2</button>
                                                    </div>
                                                    <div class="col-3"><input type="number"
                                                            id="lta_recovery_inp_rr"
                                                            class="form-control text-center font-monospace fw-bold lta-touch-btn px-1"
                                                            placeholder="RR"
                                                            onchange="LtaChart.setVal('recovery','rr',this.value)">
                                                    </div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('recovery','rr',2)">+2</button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="lta-stepper-box mb-2">
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span class="small fw-bold" style="color:#ea580c;">◆ Suhu Tubuh
                                                        (33–43°C)</span>
                                                    <span id="lta_recovery_lbl_temp"
                                                        class="font-monospace fw-bold">-</span>
                                                </div>
                                                <div class="row g-1">
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('recovery','temp',-0.5)">-0.5</button>
                                                    </div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('recovery','temp',-0.2)">-0.2</button>
                                                    </div>
                                                    <div class="col-3"><input type="number"
                                                            id="lta_recovery_inp_temp"
                                                            class="form-control text-center font-monospace fw-bold lta-touch-btn px-1"
                                                            step="0.1" min="33" max="43"
                                                            onchange="LtaChart.setVal('recovery','temp',this.value)">
                                                    </div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('recovery','temp',0.2)">+0.2</button>
                                                    </div>
                                                    <div class="col"><button type="button"
                                                            class="btn btn-outline-secondary w-100 lta-touch-btn px-1"
                                                            onclick="LtaChart.adjust('recovery','temp',0.5)">+0.5</button>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-2">
                                                <label class="lta-lbl">Obat Diberikan di Ruang Pemulihan</label>
                                                <textarea id="lta_rr_obat_diberikan" name="rr_obat_diberikan" rows="2"
                                                    class="form-control form-control-sm"></textarea>
                                            </div>
                                            <div>
                                                <label class="lta-lbl">Catatan Tambahan RR</label>
                                                <textarea id="lta_rr_catatan_tambahan" name="rr_catatan_tambahan" rows="2"
                                                    class="form-control form-control-sm"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Skor Pemulihan: Dipisahkan Otomatis Berdasarkan Usia (Dewasa >= 14 Th: Aldrete |
                                Anak < 14 Th: Steward) --}} <div
                                    class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 px-2 py-2 rounded-3 bg-white border">
                                    <div class="d-flex align-items-center flex-wrap gap-2 small">
                                        <i class="bi bi-person-check-fill text-primary"></i>
                                        <span class="fw-bold text-dark">Skor Pemulihan Pasien:</span>
                                        <span id="lta_rr_age_badge" class="badge text-bg-primary">Dewasa — Aldrete
                                            Score</span>
                                        <span id="lta_rr_age_desc" class="text-muted">Otomatis berdasarkan usia
                                            pasien
                                            (Anak &lt; 14 Th: Steward, Dewasa ≥ 14 Th: Aldrete)</span>
                                    </div>
                                    <div class="btn-group btn-group-sm" role="group"
                                        aria-label="Pilih Jenis Skor Pemulihan">
                                        <button type="button" class="btn btn-primary py-1 px-2 lta-score-mode-btn"
                                            data-mode="auto" onclick="ltaSetScoreMode('auto')">Otomatis</button>
                                        <button type="button"
                                            class="btn btn-outline-primary py-1 px-2 lta-score-mode-btn"
                                            data-mode="aldrete" onclick="ltaSetScoreMode('aldrete')">Aldrete
                                            (Dewasa)</button>
                                        <button type="button"
                                            class="btn btn-outline-primary py-1 px-2 lta-score-mode-btn"
                                            data-mode="steward" onclick="ltaSetScoreMode('steward')">Steward
                                            (Anak)</button>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-lg-8" id="lta_wrap_aldrete">
                                        <div class="lta-card h-100 mb-0">
                                            <div class="lta-card-hdr">
                                                <span>Aldrete Score (Dewasa ≥ 14 Th)</span>
                                                <span class="badge text-bg-primary">Masuk: <span
                                                        id="lta_aldrete_tot_masuk">0</span>/10 | Keluar: <span
                                                        id="lta_aldrete_tot_keluar">0</span>/10</span>
                                            </div>
                                            <table class="table table-sm table-bordered mb-0"
                                                style="font-size: 11.5px;">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Kriteria (0–2)</th>
                                                        <th class="text-center" width="76">Masuk</th>
                                                        <th class="text-center" width="76">Keluar</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ([
        'aktifitas' => 'Aktifitas Motorik (2=4 eks, 1=2 eks, 0=tdk gerak)',
        'pernapasan' => 'Pernapasan (2=nafas dlm/batuk, 1=dyspneu, 0=apneu)',
        'sirkulasi' => 'Tekanan Darah (2=±20, 1=±20-50, 0=±50 mmHg)',
        'kesadaran' => 'Kesadaran (2=sadar penuh, 1=bangun dipanggil, 0=tdk respon)',
        'warna_kulit' => 'Warna Kulit (2=pink, 1=pucat, 0=sianosis)',
    ] as $k => $lbl)
                                                        <tr>
                                                            <td>{{ $lbl }}</td>
                                                            <td>
                                                                <select id="lta_ald_m_{{ $k }}"
                                                                    class="form-select form-select-sm text-center"
                                                                    onchange="ltaHitungSkorRr()">
                                                                    <option value="">-</option>
                                                                    <option value="2">2</option>
                                                                    <option value="1">1</option>
                                                                    <option value="0">0</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select id="lta_ald_k_{{ $k }}"
                                                                    class="form-select form-select-sm text-center"
                                                                    onchange="ltaHitungSkorRr()">
                                                                    <option value="">-</option>
                                                                    <option value="2">2</option>
                                                                    <option value="1">1</option>
                                                                    <option value="0">0</option>
                                                                </select>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="col-lg-8 d-none" id="lta_wrap_steward">
                                        <div class="lta-card h-100 mb-0">
                                            <div class="lta-card-hdr">
                                                <span>Steward Score (Anak &lt; 14 Th)</span>
                                                <span class="badge text-bg-info">Masuk: <span
                                                        id="lta_steward_tot_masuk">0</span>/6 | Keluar: <span
                                                        id="lta_steward_tot_keluar">0</span>/6</span>
                                            </div>
                                            <table class="table table-sm table-bordered mb-0"
                                                style="font-size: 11.5px;">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Kriteria (0–2)</th>
                                                        <th class="text-center" width="76">Masuk</th>
                                                        <th class="text-center" width="76">Keluar</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ([
        'kesadaran' => 'Kesadaran (2=bangun, 1=respon rangsang, 0=tdk respon)',
        'respirasi' => 'Respirasi (2=batuk/menangis, 1=pertahankan jalan nafas, 0=perlu bantuan)',
        'motorik' => 'Motorik (2=gerak bertujuan, 1=tanpa tujuan, 0=tdk ada gerak)',
    ] as $k => $lbl)
                                                        <tr>
                                                            <td>{{ $lbl }}</td>
                                                            <td>
                                                                <select id="lta_stw_m_{{ $k }}"
                                                                    class="form-select form-select-sm text-center"
                                                                    onchange="ltaHitungSkorRr()">
                                                                    <option value="">-</option>
                                                                    <option value="2">2</option>
                                                                    <option value="1">1</option>
                                                                    <option value="0">0</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select id="lta_stw_k_{{ $k }}"
                                                                    class="form-select form-select-sm text-center"
                                                                    onchange="ltaHitungSkorRr()">
                                                                    <option value="">-</option>
                                                                    <option value="2">2</option>
                                                                    <option value="1">1</option>
                                                                    <option value="0">0</option>
                                                                </select>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="col-lg-4">
                                        <div class="lta-card h-100 mb-0">
                                            <div class="lta-card-hdr"><span>Bromage Score (Regional)</span></div>
                                            <div class="mb-2">
                                                <label class="lta-lbl">Skor Masuk RR</label>
                                                <select id="lta_bromage_masuk" class="form-select form-select-sm">
                                                    <option value="">-</option>
                                                    <option value="0">0 - Gerakan penuh di tungkai</option>
                                                    <option value="1">1 - Tdk mampu ekstensi tungkai</option>
                                                    <option value="2">2 - Tdk mampu fleksi lutut</option>
                                                    <option value="3">3 - Tdk mampu fleksi pergelangan kaki
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="mb-2">
                                                <label class="lta-lbl">Skor Keluar RR</label>
                                                <select id="lta_bromage_keluar" class="form-select form-select-sm">
                                                    <option value="">-</option>
                                                    <option value="0">0 - Gerakan penuh di tungkai</option>
                                                    <option value="1">1 - Tdk mampu ekstensi tungkai</option>
                                                    <option value="2">2 - Tdk mampu fleksi lutut</option>
                                                    <option value="3">3 - Tdk mampu fleksi pergelangan kaki
                                                    </option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="lta-lbl">Keterangan Lain RR</label>
                                                <textarea id="lta_rr_keterangan_lain" name="rr_keterangan_lain" rows="2"
                                                    class="form-control form-control-sm"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('script')
    <script>
        (function(window, $) {
            'use strict';

            const LTA_DEFAULT_OBAT_SUNTIK = [{
                    nama: 'Propofol',
                    satuan: 'amp'
                }, {
                    nama: 'Ketamin HCl',
                    satuan: 'cc'
                },
                {
                    nama: 'Atracurium',
                    satuan: 'amp'
                }, {
                    nama: 'Vecuronium',
                    satuan: 'amp'
                },
                {
                    nama: 'Rocuronium',
                    satuan: 'amp'
                }, {
                    nama: 'Sulfas Atropin',
                    satuan: 'amp'
                },
                {
                    nama: 'Neostigmin',
                    satuan: 'amp'
                }, {
                    nama: 'Bupivacain HCl 0,5%',
                    satuan: 'amp'
                },
                {
                    nama: 'Ropivacain 0,75%',
                    satuan: 'amp'
                }, {
                    nama: 'Lidocaine',
                    satuan: 'amp'
                },
                {
                    nama: 'Ondansetron',
                    satuan: 'amp'
                }, {
                    nama: 'Midazolam',
                    satuan: 'amp'
                },
                {
                    nama: 'Meperidine HCl',
                    satuan: 'amp'
                }, {
                    nama: 'Fentanyl',
                    satuan: 'amp'
                },
                {
                    nama: 'Lainnya 1',
                    satuan: 'amp',
                    custom: true
                }, {
                    nama: 'Lainnya 2',
                    satuan: 'amp',
                    custom: true
                },
            ];
            const LTA_DEFAULT_INHALASI = [{
                    nama: 'Isoflurane',
                    satuan: 'cc'
                }, {
                    nama: 'Halothane',
                    satuan: 'cc'
                },
                {
                    nama: 'Sevoflurane',
                    satuan: 'cc'
                }, {
                    nama: 'Desflurane',
                    satuan: 'cc'
                },
                {
                    nama: 'N2O (L/mnt)',
                    satuan: 'L/mnt'
                }, {
                    nama: 'N2O Total',
                    satuan: 'L'
                },
                {
                    nama: 'O2 Anestesi',
                    satuan: 'L/mnt'
                }, {
                    nama: 'O2 Ventilator',
                    satuan: 'L/mnt'
                },
                {
                    nama: 'O2 Total',
                    satuan: 'L'
                },
            ];
            const LTA_DEFAULT_CAIRAN = [{
                    nama: 'NaCl',
                    satuan: 'btl'
                }, {
                    nama: 'RL',
                    satuan: 'btl'
                },
                {
                    nama: 'Ringer Asetat',
                    satuan: 'btl'
                }, {
                    nama: 'D5%',
                    satuan: 'btl'
                },
                {
                    nama: 'D5% 1/2 N',
                    satuan: 'btl'
                }, {
                    nama: 'D5% 1/4 N',
                    satuan: 'btl'
                },
                {
                    nama: 'Lainnya 1',
                    satuan: 'btl',
                    custom: true
                }, {
                    nama: 'Lainnya 2',
                    satuan: 'btl',
                    custom: true
                },
            ];
            const LTA_DEFAULT_ALAT = [{
                    nama: 'Spuit 3 cc',
                    satuan: 'buah'
                }, {
                    nama: 'Spuit 5 cc',
                    satuan: 'buah'
                },
                {
                    nama: 'Spuit 10 cc',
                    satuan: 'buah'
                }, {
                    nama: 'Spuit 20 cc',
                    satuan: 'buah'
                },
                {
                    nama: 'Spuit mantoux',
                    satuan: 'buah'
                }, {
                    nama: 'Transfusi set',
                    satuan: 'buah'
                },
                {
                    nama: 'Infus set',
                    satuan: 'buah'
                }, {
                    nama: 'IV catheter',
                    satuan: 'buah'
                },
                {
                    nama: 'Jarum Spinal (fr)',
                    satuan: 'buah'
                }, {
                    nama: 'Jarum Epidural + cath',
                    satuan: 'buah'
                },
                {
                    nama: 'ET (No / Jenis)',
                    satuan: 'buah'
                }, {
                    nama: 'CVP No',
                    satuan: 'buah'
                },
                {
                    nama: 'Lainnya',
                    satuan: 'buah',
                    custom: true
                },
            ];

            function renderChecklistInputs(containerId, list, prefix) {
                const html = list.map((it, idx) => `
                                            <div class="input-group input-group-sm mb-1">
                                                ${it.custom
                        ? `<input type="text" class="form-control" id="lta_${prefix}_nm_${idx}" placeholder="${it.nama}" style="max-width:55%;">`
                        : `<span class="input-group-text bg-light text-dark text-start text-truncate" style="width:58%;font-size:11px;" title="${it.nama}">${idx + 1}. ${it.nama}</span>`}
                                                <input type="text" class="form-control text-center font-monospace" id="lta_${prefix}_qty_${idx}" placeholder="0">
                                                <span class="input-group-text bg-white text-muted" style="font-size:10.5px;">${it.satuan}</span>
                                            </div>
                                        `).join('');
                $('#' + containerId).html(html);
            }

            function collectChecklist(list, prefix) {
                const out = [];
                list.forEach((it, idx) => {
                    const nama = it.custom ? ($(`#lta_${prefix}_nm_${idx}`).val() || '').trim() : it.nama;
                    const qty = ($(`#lta_${prefix}_qty_${idx}`).val() || '').trim();
                    if (qty !== '') {
                        out.push({
                            nama: nama || it.nama,
                            qty: qty,
                            satuan: it.satuan
                        });
                    }
                });
                return out;
            }

            function populateChecklist(list, prefix, savedArr) {
                const arr = Array.isArray(savedArr) ? savedArr : [];
                let customIdx = list.findIndex(x => x.custom);
                list.forEach((it, idx) => {
                    $(`#lta_${prefix}_qty_${idx}`).val('');
                    if (it.custom) $(`#lta_${prefix}_nm_${idx}`).val('');
                });
                arr.forEach((row) => {
                    const matchIdx = list.findIndex(x => !x.custom && x.nama === row.nama);
                    if (matchIdx >= 0) {
                        $(`#lta_${prefix}_qty_${matchIdx}`).val(row.qty ?? '');
                    } else if (customIdx >= 0 && customIdx < list.length) {
                        $(`#lta_${prefix}_nm_${customIdx}`).val(row.nama ?? '');
                        $(`#lta_${prefix}_qty_${customIdx}`).val(row.qty ?? '');
                        customIdx++;
                    }
                });
            }

            // =====================================================================
            // TABLET-FIRST SVG 5-MINUTE CHART ENGINE (INTRA-OP & RUANG PEMULIHAN)
            // =====================================================================
            const COL_W = 42;
            const LEFT_W = 68;
            const RIGHT_PAD = 16;
            const GAS_ROW_H = 26;
            const EV_H = 28;
            const GRID_H = 336; // 12 * 28px (0..240 step 20)
            const BOT_PAD = 22;

            function makePhaseState(phase) {
                return {
                    phase: phase,
                    startTime: phase === 'intra' ? '08:00' : '09:00',
                    interval: 5,
                    totalSlots: phase === 'intra' ? 24 : 20,
                    selectedSlot: 0,
                    inputMode: 'panel',
                    activeBrush: 'sbp',
                    slots: {},
                };
            }

            const chartStates = {
                intra: makePhaseState('intra'),
                recovery: makePhaseState('recovery'),
            };

            function parseStartMins(hhmm) {
                const p = String(hhmm || '08:00').split(':');
                return (parseInt(p[0], 10) || 0) * 60 + (parseInt(p[1], 10) || 0);
            }

            function fmtTime(st, idx) {
                const tot = parseStartMins(st.startTime) + idx * st.interval;
                const hh = String(Math.floor(tot / 60) % 24).padStart(2, '0');
                const mm = String(tot % 60).padStart(2, '0');
                return `${hh}:${mm}`;
            }

            function ensureSlot(st, idx) {
                if (!st.slots[idx]) {
                    st.slots[idx] = {
                        sbp: null,
                        dbp: null,
                        hr: null,
                        rr: null,
                        spo2: null,
                        temp: null,
                        o2: '',
                        n2o: '',
                        f: '',
                        e: '',
                        events: {
                            anes: false,
                            tube: false,
                            op: false
                        },
                        note: '',
                    };
                }
                return st.slots[idx];
            }

            function valToY(v, gridTop) {
                const c = Math.max(0, Math.min(240, Number(v)));
                return gridTop + GRID_H - (c / 240) * GRID_H;
            }

            function tempToY(t, gridTop) {
                return valToY(20 + (Number(t) - 33) * 20, gridTop);
            }

            function yToVal(y, gridTop) {
                const r = ((gridTop + GRID_H - y) / GRID_H) * 240;
                return Math.max(0, Math.min(240, Math.round(r / 5) * 5));
            }

            function yToTemp(y, gridTop) {
                const equiv = yToVal(y, gridTop);
                const t = 33 + (equiv - 20) / 20;
                return Math.max(33, Math.min(43, Math.round(t * 10) / 10));
            }

            function escHtml(s) {
                return String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g,
                    '&quot;');
            }

            function renderSvg(phase) {
                const st = chartStates[phase];
                const isIntra = phase === 'intra';
                const svg = document.getElementById(`lta_${phase}_svg`);
                if (!svg) return;

                const gridTop = isIntra ? (26 + GAS_ROW_H * 4 + EV_H) : (26 + EV_H);
                const totalW = LEFT_W + st.totalSlots * COL_W + RIGHT_PAD;
                const totalH = gridTop + GRID_H + BOT_PAD;

                svg.setAttribute('width', totalW);
                svg.setAttribute('height', totalH);
                svg.setAttribute('viewBox', `0 0 ${totalW} ${totalH}`);

                const out = [];
                out.push(`<rect x="0" y="0" width="${totalW}" height="${totalH}" fill="#ffffff"/>`);

                // Selected column highlight
                const selX = LEFT_W + st.selectedSlot * COL_W;
                out.push(
                    `<rect x="${selX}" y="0" width="${COL_W}" height="${gridTop + GRID_H}" fill="#2563eb" opacity="0.11"/>`
                );
                out.push(`<rect x="${selX}" y="0" width="${COL_W}" height="3" fill="#2563eb"/>`);

                // Time row
                out.push(`<rect x="0" y="0" width="${totalW}" height="26" fill="#f8fafc"/>`);
                out.push(
                    `<text x="${LEFT_W - 6}" y="17" text-anchor="end" font-size="11" font-weight="700" fill="#475569">JAM</text>`
                );
                for (let i = 0; i < st.totalSlots; i++) {
                    const cx = LEFT_W + i * COL_W + COL_W / 2;
                    const isSel = i === st.selectedSlot;
                    out.push(
                        `<text x="${cx}" y="17" text-anchor="middle" font-size="11" font-family="monospace" font-weight="${isSel ? '700' : '500'}" fill="${isSel ? '#1d4ed8' : '#475569'}">${fmtTime(st, i)}</text>`
                    );
                }

                // Gas rows (Intra-Op)
                if (isIntra) {
                    const gases = [{
                            key: 'o2',
                            lbl: 'O₂'
                        },
                        {
                            key: 'n2o',
                            lbl: 'N₂O'
                        },
                        {
                            key: 'f',
                            lbl: 'F'
                        },
                        {
                            key: 'e',
                            lbl: 'E'
                        },
                    ];
                    gases.forEach((g, rIdx) => {
                        const ry = 26 + rIdx * GAS_ROW_H;
                        out.push(
                            `<line x1="0" y1="${ry}" x2="${totalW - RIGHT_PAD}" y2="${ry}" stroke="#cbd5e1" stroke-width="1"/>`
                        );
                        out.push(
                            `<text x="${LEFT_W - 8}" y="${ry + 17}" text-anchor="end" font-size="12" font-weight="700" fill="#0f172a">${g.lbl}</text>`
                        );
                        for (let i = 0; i < st.totalSlots; i++) {
                            const gv = st.slots[i]?.[g.key] || '';
                            if (gv) {
                                const cx = LEFT_W + i * COL_W + COL_W / 2;
                                out.push(
                                    `<text x="${cx}" y="${ry + 17}" text-anchor="middle" font-size="11.5" font-family="monospace" font-weight="700" fill="#1d4ed8">${escHtml(gv)}</text>`
                                );
                            }
                        }
                    });
                }

                // Event strip
                const evY = gridTop - EV_H;
                out.push(`<rect x="0" y="${evY}" width="${totalW - RIGHT_PAD}" height="${EV_H}" fill="#f8fafc"/>`);
                out.push(
                    `<line x1="0" y1="${evY}" x2="${totalW - RIGHT_PAD}" y2="${evY}" stroke="#94a3b8" stroke-width="1.1"/>`
                );
                out.push(
                    `<text x="${LEFT_W - 6}" y="${evY + 18}" text-anchor="end" font-size="11" font-weight="700" fill="#475569">EVENT</text>`
                );

                // Horizontal lines 0..240
                for (let v = 0; v <= 240; v += 10) {
                    const y = valToY(v, gridTop);
                    const major = v % 20 === 0;
                    out.push(
                        `<line x1="${LEFT_W}" y1="${y}" x2="${totalW - RIGHT_PAD}" y2="${y}" stroke="${major ? '#94a3b8' : '#e2e8f0'}" stroke-width="${major ? '1' : '0.7'}" ${major ? '' : 'stroke-dasharray="3 3"'}/>`
                    );
                    if (major) {
                        out.push(
                            `<text x="${LEFT_W - 6}" y="${y + 4}" text-anchor="end" font-size="11.5" font-family="monospace" font-weight="600" fill="#1e293b">${v}</text>`
                        );
                        if (!isIntra && v >= 20 && v <= 220) {
                            const tLbl = 33 + (v - 20) / 20;
                            out.push(
                                `<text x="${LEFT_W - 38}" y="${y + 4}" text-anchor="end" font-size="11.5" font-family="monospace" font-weight="700" fill="#ea580c">${tLbl}°</text>`
                            );
                        }
                    }
                }

                // Vertical lines
                for (let i = 0; i <= st.totalSlots; i++) {
                    const x = LEFT_W + i * COL_W;
                    const qtr = i % 3 === 0;
                    out.push(
                        `<line x1="${x}" y1="26" x2="${x}" y2="${gridTop + GRID_H}" stroke="${qtr ? '#94a3b8' : '#cbd5e1'}" stroke-width="${qtr ? '1.2' : '0.75'}"/>`
                    );
                }

                // Curves
                const hrPts = [],
                    rrPts = [],
                    tmpPts = [];
                for (let i = 0; i < st.totalSlots; i++) {
                    const s = st.slots[i];
                    if (!s) continue;
                    const cx = LEFT_W + i * COL_W + COL_W / 2;
                    if (s.events?.anes) out.push(
                        `<line x1="${cx}" y1="${gridTop}" x2="${cx}" y2="${gridTop + GRID_H}" stroke="#7c3aed" stroke-width="1.2" stroke-dasharray="4 3" opacity="0.55"/>`
                    );
                    if (s.events?.op) out.push(
                        `<line x1="${cx}" y1="${gridTop}" x2="${cx}" y2="${gridTop + GRID_H}" stroke="#059669" stroke-width="1.2" stroke-dasharray="4 3" opacity="0.55"/>`
                    );
                    if (s.events?.tube) out.push(
                        `<line x1="${cx}" y1="${gridTop}" x2="${cx}" y2="${gridTop + GRID_H}" stroke="#d97706" stroke-width="1.2" stroke-dasharray="2 3" opacity="0.55"/>`
                    );
                    if (s.hr !== null) hrPts.push(`${cx},${valToY(s.hr, gridTop)}`);
                    if (s.rr !== null) rrPts.push(`${cx},${valToY(s.rr, gridTop)}`);
                    if (!isIntra && s.temp !== null) tmpPts.push(`${cx},${tempToY(s.temp, gridTop)}`);
                }
                if (hrPts.length > 1) out.push(
                    `<polyline points="${hrPts.join(' ')}" fill="none" stroke="#dc2626" stroke-width="2"/>`);
                if (rrPts.length > 1) out.push(
                    `<polyline points="${rrPts.join(' ')}" fill="none" stroke="#0d9488" stroke-width="1.8" stroke-dasharray="5 3"/>`
                );
                if (!isIntra && tmpPts.length > 1) out.push(
                    `<polyline points="${tmpPts.join(' ')}" fill="none" stroke="#ea580c" stroke-width="2"/>`);

                // Symbols
                let noteNo = 0;
                for (let i = 0; i < st.totalSlots; i++) {
                    const s = st.slots[i];
                    if (!s) continue;
                    const cx = LEFT_W + i * COL_W + COL_W / 2;

                    const evs = [];
                    if (s.events?.anes) evs.push({
                        t: 'X',
                        c: '#7c3aed'
                    });
                    if (s.events?.tube) evs.push({
                        t: 'T',
                        c: '#d97706'
                    });
                    if (s.events?.op) evs.push({
                        t: '◀O▶',
                        c: '#059669'
                    });
                    if (evs.length) {
                        out.push(
                            `<text x="${cx}" y="${evY + 19}" text-anchor="middle" font-size="12" font-weight="800" fill="${evs[0].c}">${evs.map(e => e.t).join(' ')}</text>`
                        );
                    }

                    if (s.sbp !== null && s.dbp !== null) {
                        out.push(
                            `<line x1="${cx}" y1="${valToY(s.sbp, gridTop)}" x2="${cx}" y2="${valToY(s.dbp, gridTop)}" stroke="#2563eb" stroke-width="1.8" opacity="0.75"/>`
                        );
                    }
                    if (s.sbp !== null) {
                        const yS = valToY(s.sbp, gridTop);
                        out.push(
                            `<path d="M ${cx - 6} ${yS - 6} L ${cx} ${yS + 1} L ${cx + 6} ${yS - 6}" fill="none" stroke="#2563eb" stroke-width="2.3" stroke-linecap="round"/>`
                        );
                    }
                    if (s.dbp !== null) {
                        const yD = valToY(s.dbp, gridTop);
                        out.push(
                            `<path d="M ${cx - 6} ${yD + 6} L ${cx} ${yD - 1} L ${cx + 6} ${yD + 6}" fill="none" stroke="#2563eb" stroke-width="2.3" stroke-linecap="round"/>`
                        );
                    }
                    if (s.hr !== null) {
                        out.push(
                            `<circle cx="${cx}" cy="${valToY(s.hr, gridTop)}" r="4.8" fill="#dc2626" stroke="#ffffff" stroke-width="1.2"/>`
                        );
                    }
                    if (s.rr !== null) {
                        out.push(
                            `<circle cx="${cx}" cy="${valToY(s.rr, gridTop)}" r="4.8" fill="#ffffff" stroke="#0d9488" stroke-width="2.2"/>`
                        );
                    }
                    if (!isIntra && s.temp !== null) {
                        const yT = tempToY(s.temp, gridTop);
                        out.push(
                            `<polygon points="${cx},${yT - 5.5} ${cx + 5.5},${yT} ${cx},${yT + 5.5} ${cx - 5.5},${yT}" fill="#ea580c" stroke="#ffffff" stroke-width="1"/>`
                        );
                    }
                    if (s.note && s.note.trim()) {
                        noteNo++;
                        out.push(`<circle cx="${cx}" cy="${gridTop + GRID_H + 12}" r="8" fill="#1d4ed8"/>`);
                        out.push(
                            `<text x="${cx}" y="${gridTop + GRID_H + 16}" text-anchor="middle" font-size="11" font-weight="700" fill="#ffffff">${noteNo}</text>`
                        );
                    }
                }

                svg.innerHTML = out.join('');
            }

            function getPraBaselineVitals() {
                const tdRaw = String($('#lta_pra_td').val() || '').trim();
                let sbp = null,
                    dbp = null;
                const tdMatch = tdRaw.match(/(\d{2,3})\s*[\/\\-]\s*(\d{2,3})/);
                if (tdMatch) {
                    const s = parseInt(tdMatch[1], 10);
                    const d = parseInt(tdMatch[2], 10);
                    if (!Number.isNaN(s) && s >= 40 && s <= 240) sbp = s;
                    if (!Number.isNaN(d) && d >= 20 && d <= 200) dbp = d;
                }

                const parseNum = (sel, lo, hi, isFloat) => {
                    const raw = String($(sel).val() || '').replace(',', '.').trim();
                    const m = raw.match(/\d+(?:\.\d+)?/);
                    if (!m) return null;
                    const v = isFloat ? parseFloat(m[0]) : Math.round(parseFloat(m[0]));
                    if (Number.isNaN(v) || v < lo || v > hi) return null;
                    return isFloat ? Math.round(v * 10) / 10 : v;
                };

                const hr = parseNum('#lta_pra_hr', 30, 230, false);
                const rr = parseNum('#lta_pra_rr', 4, 60, false);
                const temp = parseNum('#lta_pra_suhu', 33, 43, true);
                const o2Raw = String($('#lta_oksigenasi_liter').val() || '').trim().slice(0, 6);

                return {
                    sbp: sbp ?? 120,
                    dbp: dbp ?? 80,
                    hr: hr ?? 80,
                    rr: rr ?? 16,
                    spo2: 99,
                    temp: temp ?? 36.6,
                    o2: o2Raw,
                };
            }

            function getSlotFallbackVitals(phase) {
                const st = chartStates[phase];
                const pra = getPraBaselineVitals();
                for (let i = st.selectedSlot - 1; i >= 0; i--) {
                    const prev = st.slots[i];
                    if (prev && (prev.sbp !== null || prev.hr !== null || prev.rr !== null || prev.temp !== null)) {
                        return {
                            sbp: prev.sbp ?? pra.sbp,
                            dbp: prev.dbp ?? pra.dbp,
                            hr: prev.hr ?? pra.hr,
                            rr: prev.rr ?? pra.rr,
                            spo2: prev.spo2 ?? pra.spo2,
                            temp: prev.temp ?? pra.temp,
                            o2: prev.o2 || pra.o2,
                            n2o: prev.n2o || '',
                            f: prev.f || '',
                            e: prev.e || '',
                        };
                    }
                }
                return {
                    ...pra,
                    n2o: '',
                    f: '',
                    e: ''
                };
            }

            function renderDock(phase) {
                const st = chartStates[phase];
                const idx = st.selectedSlot;
                const s = st.slots[idx] || {
                    sbp: null,
                    dbp: null,
                    hr: null,
                    rr: null,
                    spo2: null,
                    temp: null,
                    o2: '',
                    n2o: '',
                    f: '',
                    e: '',
                    events: {
                        anes: false,
                        tube: false,
                        op: false
                    },
                    note: ''
                };
                const base = getSlotFallbackVitals(phase);
                const timeStr = fmtTime(st, idx);
                const offStr = `+${String(idx * st.interval).padStart(2, '0')}m`;

                $(`#lta_${phase}_dock_time`).text(timeStr);
                $(`#lta_${phase}_dock_off`).text(offStr);

                if (phase === 'intra') {
                    $('#lta_intra_kpi_time').text(timeStr);
                    $('#lta_intra_kpi_offset').text(offStr);
                    const bpTxt = (s.sbp !== null && s.dbp !== null) ? `${s.sbp}/${s.dbp}` : (s.sbp !== null ?
                        `${s.sbp}/-` : '-/-');
                    $('#lta_intra_kpi_bp').text(bpTxt);
                    const mapVal = (s.sbp !== null && s.dbp !== null) ? Math.round((s.sbp + 2 * s.dbp) / 3) : null;
                    $('#lta_intra_kpi_map').text(mapVal !== null ? `MAP ${mapVal}` : 'MAP -');
                    $('#lta_intra_kpi_hr').text(s.hr ?? '-');
                    $('#lta_intra_kpi_rr').text(s.rr ?? '-');
                    $('#lta_intra_kpi_spo2').text(s.spo2 ?? '-');

                    const alerts = [];
                    if (s.sbp !== null && s.sbp < 90) alerts.push('Hipotensi');
                    if (s.sbp !== null && s.sbp >= 160) alerts.push('Hipertensi');
                    if (s.hr !== null && s.hr > 120) alerts.push('Takikardia');
                    if (s.hr !== null && s.hr < 55) alerts.push('Bradikardia');
                    if (s.spo2 !== null && s.spo2 < 94) alerts.push('Desaturasi');

                    const $st = $('#lta_intra_kpi_status');
                    if (alerts.length) {
                        $st.text(alerts.join(' • ')).removeClass('text-secondary text-success').addClass('text-danger');
                    } else if (s.sbp !== null || s.hr !== null) {
                        $st.text('Stabil').removeClass('text-secondary text-danger').addClass('text-success');
                    } else {
                        $st.text('Belum Diisi').removeClass('text-success text-danger').addClass('text-secondary');
                    }

                    $('#lta_intra_lbl_sbp').text(s.sbp ?? `(${base.sbp})`);
                    $('#lta_intra_inp_sbp').val(s.sbp ?? base.sbp).toggleClass('text-muted', s.sbp === null);
                    $('#lta_intra_lbl_dbp').text(s.dbp ?? `(${base.dbp})`);
                    $('#lta_intra_inp_dbp').val(s.dbp ?? base.dbp).toggleClass('text-muted', s.dbp === null);
                    $('#lta_intra_lbl_hr').text(s.hr ?? `(${base.hr})`);
                    $('#lta_intra_inp_hr').val(s.hr ?? base.hr).toggleClass('text-muted', s.hr === null);
                    $('#lta_intra_lbl_rr').text(s.rr ?? `(${base.rr})`);
                    $('#lta_intra_inp_rr').val(s.rr ?? base.rr).toggleClass('text-muted', s.rr === null);
                    $('#lta_intra_lbl_spo2').text(s.spo2 !== null ? `${s.spo2}%` : `(${base.spo2}%)`);

                    $('#lta_intra_gas_o2').val(s.o2 || '');
                    $('#lta_intra_gas_n2o').val(s.n2o || '');
                    $('#lta_intra_gas_f').val(s.f || '');
                    $('#lta_intra_gas_e').val(s.e || '');
                    $('#lta_intra_note').val(s.note || '');

                    $('#lta_intra_ev_anes').toggleClass('is-active-anes', !!s.events?.anes);
                    $('#lta_intra_ev_tube').toggleClass('is-active-tube', !!s.events?.tube);
                    $('#lta_intra_ev_op').toggleClass('is-active-op', !!s.events?.op);

                    // Event list
                    const evItems = [];
                    let n = 0;
                    for (let i = 0; i < st.totalSlots; i++) {
                        const row = st.slots[i];
                        if (!row) continue;
                        const bdg = [];
                        if (row.events?.anes) bdg.push('X Anestesi');
                        if (row.events?.tube) bdg.push('T Int/Ekst');
                        if (row.events?.op) bdg.push('◀O▶ Operasi');
                        const hasNote = row.note && row.note.trim();
                        if (!bdg.length && !hasNote) continue;
                        if (hasNote) n++;
                        evItems.push(`
                                                    <button type="button" class="btn btn-sm btn-outline-secondary bg-white text-dark py-0.5 px-2" style="font-size:11px;" onclick="LtaChart.selectSlot('intra', ${i})">
                                                        <strong class="font-monospace text-primary">${fmtTime(st, i)}</strong>
                                                        ${bdg.length ? ` <span class="fw-semibold">${bdg.join(', ')}</span>` : ''}
                                                        ${hasNote ? ` <span class="text-muted">(${n}) ${escHtml(row.note)}</span>` : ''}
                                                    </button>
                                                `);
                    }
                    $('#lta_intra_ev_cnt').text(`${evItems.length} catatan`);
                    $('#lta_intra_ev_list').html(evItems.length ? evItems.join('') :
                        '<span class="text-muted">Belum ada marker atau catatan menit.</span>');
                } else {
                    const bpTxt = (s.sbp !== null && s.dbp !== null) ? `${s.sbp}/${s.dbp}` : (s.sbp !== null ?
                        `${s.sbp}/-` : '-/-');
                    $('#lta_recovery_lbl_bp').text(bpTxt);
                    $('#lta_recovery_inp_sbp').val(s.sbp ?? base.sbp).toggleClass('text-muted', s.sbp === null);
                    $('#lta_recovery_inp_dbp').val(s.dbp ?? base.dbp).toggleClass('text-muted', s.dbp === null);
                    $('#lta_recovery_inp_hr').val(s.hr ?? base.hr).toggleClass('text-muted', s.hr === null);
                    $('#lta_recovery_inp_rr').val(s.rr ?? base.rr).toggleClass('text-muted', s.rr === null);
                    $('#lta_recovery_lbl_temp').text(s.temp !== null ? `${Number(s.temp).toFixed(1)}°C` :
                        `(${Number(base.temp).toFixed(1)}°C)`);
                    $('#lta_recovery_inp_temp').val(s.temp ?? base.temp).toggleClass('text-muted', s.temp === null);
                }
            }

            function renderPhase(phase) {
                renderSvg(phase);
                renderDock(phase);
                if (typeof LtaChart !== 'undefined') {
                    updateLtaTabBadges();
                }
            }

            function attachSvgClick(phase) {
                const svg = document.getElementById(`lta_${phase}_svg`);
                if (!svg || svg.dataset.bound) return;
                svg.dataset.bound = '1';
                svg.addEventListener('click', function(e) {
                    const st = chartStates[phase];
                    const rect = svg.getBoundingClientRect();
                    const x = (e.clientX - rect.left) * (svg.viewBox.baseVal.width / rect.width);
                    const y = (e.clientY - rect.top) * (svg.viewBox.baseVal.height / rect.height);
                    const slotIdx = Math.floor((x - LEFT_W) / COL_W);
                    if (slotIdx < 0 || slotIdx >= st.totalSlots) return;

                    st.selectedSlot = slotIdx;
                    const gridTop = phase === 'intra' ? (26 + GAS_ROW_H * 4 + EV_H) : (26 + EV_H);

                    if (st.inputMode === 'direct') {
                        const b = st.activeBrush;
                        if (b === 'ev_anes') LtaChart.toggleEvent(phase, 'anes');
                        else if (b === 'ev_tube') LtaChart.toggleEvent(phase, 'tube');
                        else if (b === 'ev_op') LtaChart.toggleEvent(phase, 'op');
                        else if (y >= gridTop - 10 && y <= gridTop + GRID_H + 10) {
                            if (b === 'temp' && phase === 'recovery') {
                                LtaChart.setVal(phase, 'temp', yToTemp(y, gridTop));
                            } else {
                                LtaChart.setVal(phase, b, yToVal(y, gridTop));
                            }
                            return;
                        }
                    }
                    renderPhase(phase);
                });
            }

            window.LtaChart = {
                reset: function(phase, startTime) {
                    chartStates[phase] = makePhaseState(phase);
                    if (startTime) chartStates[phase].startTime = startTime;
                    renderPhase(phase);
                },
                loadFromArray: function(phase, arr, startTime) {
                    const st = makePhaseState(phase);
                    if (startTime) st.startTime = startTime;
                    const list = Array.isArray(arr) ? arr : [];
                    let maxIdx = 0;
                    list.forEach((row) => {
                        const idx = row.slot !== undefined ? Number(row.slot) : Math.round((Number(row
                            .menit_ke) || 0) / 5);
                        if (idx < 0 || Number.isNaN(idx)) return;
                        maxIdx = Math.max(maxIdx, idx);
                        st.slots[idx] = {
                            sbp: row.td_sistolik ?? null,
                            dbp: row.td_diastolik ?? null,
                            hr: row.nadi ?? null,
                            rr: row.respirasi ?? null,
                            spo2: row.spo2 ?? null,
                            temp: row.suhu ?? null,
                            o2: row.gas?.o2 ?? '',
                            n2o: row.gas?.n2o ?? '',
                            f: row.gas?.f ?? '',
                            e: row.gas?.e ?? '',
                            events: {
                                anes: !!row.simbol?.anestesi_x,
                                tube: !!row.simbol?.intubasi_ekstubasi_t,
                                op: !!row.simbol?.operasi_o,
                            },
                            note: row.catatan ?? '',
                        };
                    });
                    if (maxIdx >= st.totalSlots) {
                        st.totalSlots = Math.ceil((maxIdx + 2) / 6) * 6;
                    }
                    st.selectedSlot = list.length ? maxIdx : 0;
                    chartStates[phase] = st;
                    renderPhase(phase);
                },
                serialize: function(phase) {
                    const st = chartStates[phase];
                    const out = [];
                    for (let i = 0; i < st.totalSlots; i++) {
                        const s = st.slots[i];
                        if (!s) continue;
                        const hasAny = s.sbp !== null || s.dbp !== null || s.hr !== null || s.rr !== null ||
                            s.spo2 !== null || s.temp !== null || s.o2 || s.n2o || s.f || s.e ||
                            s.note || s.events?.anes || s.events?.tube || s.events?.op;
                        if (!hasAny) continue;
                        out.push({
                            slot: i,
                            menit_ke: i * st.interval,
                            waktu: fmtTime(st, i),
                            td_sistolik: s.sbp,
                            td_diastolik: s.dbp,
                            nadi: s.hr,
                            respirasi: s.rr,
                            spo2: s.spo2,
                            suhu: s.temp,
                            gas: {
                                o2: s.o2 || null,
                                n2o: s.n2o || null,
                                f: s.f || null,
                                e: s.e || null
                            },
                            simbol: {
                                anestesi_x: !!s.events?.anes,
                                intubasi_ekstubasi_t: !!s.events?.tube,
                                operasi_o: !!s.events?.op,
                            },
                            catatan: s.note || null,
                        });
                    }
                    return out;
                },
                setStartTime: function(phase, val) {
                    if (!val) return;
                    chartStates[phase].startTime = val;
                    if (phase === 'intra') $('#lta_jam_mulai_grafik').val(val);
                    else $('#lta_rr_jam_mulai_grafik').val(val);
                    renderPhase(phase);
                },
                setInputMode: function(phase, mode) {
                    chartStates[phase].inputMode = mode;
                    const isPanel = mode === 'panel';
                    $(`#lta_${phase}_mode_panel`).toggleClass('btn-primary', isPanel).toggleClass(
                        'btn-outline-primary', !isPanel);
                    $(`#lta_${phase}_mode_direct`).toggleClass('btn-primary', !isPanel).toggleClass(
                        'btn-outline-primary', isPanel);
                    $(`#lta_${phase}_brush_bar`).toggleClass('d-none', isPanel);
                },
                setBrush: function(phase, brush, btnEl) {
                    chartStates[phase].activeBrush = brush;
                    $(`.lta-brush-btn[data-phase="${phase}"]`).removeClass('is-active');
                    if (btnEl) $(btnEl).addClass('is-active');
                },
                selectSlot: function(phase, idx) {
                    const st = chartStates[phase];
                    st.selectedSlot = Math.max(0, Math.min(st.totalSlots - 1, idx));
                    renderPhase(phase);
                },
                stepSlot: function(phase, delta) {
                    const st = chartStates[phase];
                    const next = st.selectedSlot + delta;
                    if (next >= st.totalSlots) st.totalSlots += 6;
                    st.selectedSlot = Math.max(0, next);
                    renderPhase(phase);
                    const sc = document.getElementById(`lta_${phase}_scroll`);
                    if (sc) sc.scrollTo({
                        left: Math.max(0, st.selectedSlot * COL_W - 180),
                        behavior: 'smooth'
                    });
                },
                addColumns: function(phase, count) {
                    chartStates[phase].totalSlots += count;
                    renderPhase(phase);
                },
                copyPrev: function(phase) {
                    const st = chartStates[phase];
                    const base = getSlotFallbackVitals(phase);
                    const cur = ensureSlot(st, st.selectedSlot);
                    cur.sbp = base.sbp;
                    cur.dbp = base.dbp;
                    cur.hr = base.hr;
                    cur.rr = base.rr;
                    cur.spo2 = base.spo2;
                    if (phase === 'recovery') cur.temp = base.temp;
                    cur.o2 = base.o2 || '';
                    cur.n2o = base.n2o || '';
                    cur.f = base.f || '';
                    cur.e = base.e || '';
                    renderPhase(phase);
                },
                clearSlot: function(phase) {
                    const st = chartStates[phase];
                    delete st.slots[st.selectedSlot];
                    renderPhase(phase);
                },
                adjust: function(phase, field, delta) {
                    const st = chartStates[phase];
                    const cur = ensureSlot(st, st.selectedSlot);
                    const defs = getSlotFallbackVitals(phase);
                    let v = cur[field] !== null ? Number(cur[field]) : defs[field];
                    v = field === 'temp' ? Math.round((v + delta) * 10) / 10 : Math.round(v + delta);
                    this.setVal(phase, field, v);
                },
                ensureActiveSlotFilled: function(phase) {
                    const st = chartStates[phase];
                    const s = st.slots[st.selectedSlot];
                    const hasVital = s && (s.sbp !== null || s.dbp !== null || s.hr !== null || s.rr !== null ||
                        s.temp !== null);
                    if (!hasVital) {
                        this.copyPrev(phase);
                    }
                },
                setVal: function(phase, field, raw) {
                    const st = chartStates[phase];
                    const cur = ensureSlot(st, st.selectedSlot);
                    if (raw === '' || raw === null || Number.isNaN(Number(raw))) {
                        cur[field] = null;
                        renderPhase(phase);
                        return;
                    }
                    const bounds = {
                        sbp: [40, 240],
                        dbp: [20, 200],
                        hr: [30, 230],
                        rr: [4, 60],
                        spo2: [50, 100],
                        temp: [33, 43]
                    };
                    const [lo, hi] = bounds[field];
                    let v = Math.max(lo, Math.min(hi, Number(raw)));
                    v = field === 'temp' ? Math.round(v * 10) / 10 : Math.round(v);
                    cur[field] = v;
                    if (field === 'sbp' && cur.dbp !== null && cur.sbp <= cur.dbp) cur.dbp = Math.max(20, cur
                        .sbp - 10);
                    if (field === 'dbp' && cur.sbp !== null && cur.dbp >= cur.sbp) cur.sbp = Math.min(240, cur
                        .dbp + 10);
                    renderPhase(phase);
                },
                setGas: function(phase, key, val) {
                    const st = chartStates[phase];
                    const cur = ensureSlot(st, st.selectedSlot);
                    cur[key] = String(val || '').trim().slice(0, 6);
                    renderSvg(phase);
                },
                toggleEvent: function(phase, evKey) {
                    const st = chartStates[phase];
                    const cur = ensureSlot(st, st.selectedSlot);
                    cur.events[evKey] = !cur.events[evKey];
                    renderPhase(phase);
                },
                setNote: function(phase, val) {
                    const st = chartStates[phase];
                    const cur = ensureSlot(st, st.selectedSlot);
                    cur.note = val;
                    renderSvg(phase);
                    renderDock(phase);
                },
                advanceToNextEmpty: function(phase) {
                    const st = chartStates[phase];
                    let maxIdx = -1;
                    Object.keys(st.slots).forEach(k => {
                        const i = Number(k);
                        if (st.slots[i] && (st.slots[i].sbp !== null || st.slots[i].hr !== null))
                            maxIdx = Math.max(maxIdx, i);
                    });
                    const nextIdx = maxIdx + 1;
                    if (nextIdx >= st.totalSlots) st.totalSlots += 6;
                    st.selectedSlot = nextIdx;
                    this.copyPrev(phase);
                },
            };

            // =====================================================================
            // LIVE 5-MINUTE SURGICAL TIMER
            // =====================================================================
            let ltaTimerSec = 300;
            let ltaTimerHandle = null;
            let ltaRiwayatCache = [];

            function updateLtaTimerUI() {
                const m = String(Math.floor(ltaTimerSec / 60)).padStart(2, '0');
                const s = String(ltaTimerSec % 60).padStart(2, '0');
                $('#lta_timer_display').text(`${m}:${s}`);
                $('#lta_timer_pill').toggleClass('is-due', ltaTimerSec <= 30);
            }

            window.ltaToggleTimer = function() {
                if (ltaTimerHandle) {
                    clearInterval(ltaTimerHandle);
                    ltaTimerHandle = null;
                    $('#lta_btn_timer_toggle').html('<i class="bi bi-play-fill"></i> Mulai');
                } else {
                    if (ltaTimerSec <= 0) ltaTimerSec = 300;
                    ltaTimerHandle = setInterval(() => {
                        if (ltaTimerSec > 0) {
                            ltaTimerSec--;
                            updateLtaTimerUI();
                            if (ltaTimerSec === 0) {
                                $('#lta_due_banner').removeClass('d-none');
                            }
                        }
                    }, 1000);
                    $('#lta_btn_timer_toggle').html('<i class="bi bi-pause-fill"></i> Jeda');
                }
            };

            window.ltaResetTimer = function() {
                ltaTimerSec = 300;
                updateLtaTimerUI();
                $('#lta_due_banner').addClass('d-none');
            };

            window.ltaDismissDue = function() {
                $('#lta_due_banner').addClass('d-none');
            };

            window.ltaAdvanceAndCopyFromDue = function() {
                bootstrap.Tab.getOrCreateInstance(document.getElementById('lta-tab-grafik')).show();
                LtaChart.advanceToNextEmpty('intra');
                ltaResetTimer();
            };

            window.ltaHitungDurasi = function() {
                const calc = (sId, eId, outId) => {
                    const s = $('#' + sId).val();
                    const e = $('#' + eId).val();
                    if (!s || !e) return;
                    const sm = parseStartMins(s);
                    let em = parseStartMins(e);
                    if (em < sm) em += 24 * 60;
                    const diff = em - sm;
                    const j = Math.floor(diff / 60);
                    const m = diff % 60;
                    $('#' + outId).val(j > 0 ? `${j} jam ${m} menit` : `${m} menit`);
                };
                calc('lta_anestesi_mulai', 'lta_anestesi_selesai', 'lta_anestesi_lama');
                calc('lta_operasi_mulai', 'lta_operasi_selesai', 'lta_operasi_lama');

                const am = $('#lta_anestesi_mulai').val();
                if (am) LtaChart.setStartTime('intra', am);
            };

            window.ltaHitungSkorRr = function() {
                const aldKeys = ['aktifitas', 'pernapasan', 'sirkulasi', 'kesadaran', 'warna_kulit'];
                let am = 0,
                    ak = 0;
                aldKeys.forEach(k => {
                    am += parseInt($(`#lta_ald_m_${k}`).val() || '0', 10);
                    ak += parseInt($(`#lta_ald_k_${k}`).val() || '0', 10);
                });
                $('#lta_aldrete_tot_masuk').text(am);
                $('#lta_aldrete_tot_keluar').text(ak);

                const stwKeys = ['kesadaran', 'respirasi', 'motorik'];
                let sm = 0,
                    sk = 0;
                stwKeys.forEach(k => {
                    sm += parseInt($(`#lta_stw_m_${k}`).val() || '0', 10);
                    sk += parseInt($(`#lta_stw_k_${k}`).val() || '0', 10);
                });
                $('#lta_steward_tot_masuk').text(sm);
                $('#lta_steward_tot_keluar').text(sk);
            };

            function resetFormLta() {
                $('#formLaporanTindakanAnestesi')[0].reset();
                $('#lta_id').val('');
                $('#lta_tanggal').val(new Date().toISOString().slice(0, 10));
                $('#lta_jam_mulai_grafik').val('08:00');
                $('#lta_rr_jam_mulai_grafik').val('09:00');
                $('#modalLaporanTindakanAnestesi .lta-select2-dokter, #modalLaporanTindakanAnestesi .lta-select2-petugas')
                    .val('').trigger('change');
                $('#lta_btn_print_hdr, #lta_btn_hapus').addClass('d-none');
                $('#lta_save_status').text('');
                LtaChart.reset('intra', '08:00');
                LtaChart.reset('recovery', '09:00');
                populateChecklist(LTA_DEFAULT_OBAT_SUNTIK, 'suntik', []);
                populateChecklist(LTA_DEFAULT_INHALASI, 'inhalasi', []);
                populateChecklist(LTA_DEFAULT_CAIRAN, 'cairan', []);
                populateChecklist(LTA_DEFAULT_ALAT, 'alat', []);
                ltaHitungSkorRr();
            }

            function populateFormLta(rec) {
                resetFormLta();
                if (!rec) return;
                $('#lta_id').val(rec.id || '');
                $('#lta_no_rawat').val(rec.no_rawat || $('#lta_no_rawat').val());

                const simpleFields = [
                    'tanggal', 'sifat_tindakan', 'alergi',
                    'anestesi_mulai', 'anestesi_selesai', 'anestesi_lama',
                    'operasi_mulai', 'operasi_selesai', 'operasi_lama',
                    'diagnosis_awal', 'rencana_tindakan', 'tindakan_dilakukan', 'diagnosis_setelah_tindakan',
                    'kd_operator', 'asisten_operator', 'kd_dokter_anestesi', 'penata_anestesi',
                    'pra_td', 'pra_hr', 'pra_rr', 'pra_suhu', 'pra_bb', 'pra_asa', 'pra_hb', 'pra_ht',
                    'pra_gol_darah', 'pra_kesan_ekg', 'pra_lain_lain',
                    'premedikasi_lokasi', 'premedikasi_obat', 'oksigenasi_menit', 'oksigenasi_liter',
                    'teknik_iv', 'teknik_umum_inhalasi', 'teknik_alat_nafas', 'teknik_ventilasi',
                    'teknik_regional', 'regional_posisi', 'regional_level', 'regional_pendekatan', 'regional_obat',
                    'regional_volume',
                    'infus_tangan', 'infus_kaki', 'infus_lokasi', 'infus_jarum', 'cvc_terpasang', 'cvc_lokasi',
                    'keterangan_lain', 'komplikasi_akut', 'penanganan_komplikasi',
                    'jam_mulai_grafik', 'obat_induksi', 'maintenance_anestesi', 'posisi_pasien', 'kejadian_penting',
                    'bayi_lahir_jam', 'bayi_jk', 'bayi_bb', 'bayi_apgar',
                    'rr_jam_masuk', 'rr_jam_keluar', 'rr_perawat', 'rr_dokter', 'rr_perawat_ruangan',
                    'rr_jam_mulai_grafik', 'rr_catatan_tambahan', 'rr_obat_diberikan', 'rr_keterangan_lain',
                ];
                simpleFields.forEach(f => {
                    if (rec[f] !== undefined && rec[f] !== null) {
                        $(`#lta_${f}`).val(rec[f]);
                    }
                });

                const asAnes = Array.isArray(rec.asisten_anestesi) ? rec.asisten_anestesi : [];
                ltaSetSelectValue('#lta_kd_operator', rec.kd_operator || '');
                ltaSetSelectValue('#lta_kd_dokter_anestesi', rec.kd_dokter_anestesi || '');
                ltaSetSelectValue('#lta_asisten_operator', rec.asisten_operator || '');
                ltaSetSelectValue('#lta_penata_anestesi', rec.penata_anestesi || '');
                ltaSetSelectValue('#lta_as_anes_1', asAnes[0] || '');
                ltaSetSelectValue('#lta_as_anes_2', asAnes[1] || '');
                const prw = Array.isArray(rec.perawat) ? rec.perawat : [];
                ltaSetSelectValue('#lta_perawat_1', prw[0] || '');
                ltaSetSelectValue('#lta_perawat_2', prw[1] || '');
                ltaSetSelectValue('#lta_rr_perawat', rec.rr_perawat || '');
                ltaSetSelectValue('#lta_rr_dokter', rec.rr_dokter || '');
                ltaSetSelectValue('#lta_rr_perawat_ruangan', rec.rr_perawat_ruangan || '');

                const cm = rec.cairan_masuk || {};
                $('#lta_cm_rl').val(cm.rl ?? '');
                $('#lta_cm_nacl').val(cm.nacl ?? '');
                $('#lta_cm_koloid').val(cm.koloid ?? '');
                $('#lta_cm_darah').val(cm.darah ?? '');
                $('#lta_cm_lain_nama').val(cm.lain_nama ?? '');
                $('#lta_cm_lain_cc').val(cm.lain_cc ?? '');

                const ck = rec.cairan_keluar || {};
                $('#lta_ck_urine').val(ck.urine ?? '');
                ltaSyncPatientMetaBadges();
                $('#lta_ck_perdarahan').val(ck.perdarahan ?? '');

                populateChecklist(LTA_DEFAULT_OBAT_SUNTIK, 'suntik', rec.pemakaian_obat_suntik);
                populateChecklist(LTA_DEFAULT_INHALASI, 'inhalasi', rec.pemakaian_obat_inhalasi);
                populateChecklist(LTA_DEFAULT_CAIRAN, 'cairan', rec.pemakaian_cairan);
                populateChecklist(LTA_DEFAULT_ALAT, 'alat', rec.pemakaian_alat);

                const pr = rec.perintah_ruangan || {};
                $('#lta_pr_pengawasan_jam').val(pr.pengawasan_jam ?? '');
                $('#lta_pr_kegawatan').val(pr.kegawatan_hubungi ?? '');
                $('#lta_pr_program_cairan').val(pr.program_cairan ?? '');
                $('#lta_pr_program_analgetik').val(pr.program_analgetik ?? '');
                $('#lta_pr_jika_mual').val(pr.jika_mual ?? '');
                $('#lta_pr_jika_menggigil').val(pr.jika_menggigil ?? '');
                $('#lta_pr_tensi_batas').val(pr.tensi_batas ?? '');
                $('#lta_pr_tensi_lakukan').val(pr.tensi_lakukan ?? '');
                $('#lta_pr_catatan_lain').val(pr.catatan_lain ?? '');
                $('#lta_pr_asisten').val(pr.nama_asisten ?? '');
                $('#lta_pr_jam').val(pr.jam ?? '');

                const ald = rec.aldrete_score || {};
                ['aktifitas', 'pernapasan', 'sirkulasi', 'kesadaran', 'warna_kulit'].forEach(k => {
                    $(`#lta_ald_m_${k}`).val(ald.masuk?.[k] ?? '');
                    $(`#lta_ald_k_${k}`).val(ald.keluar?.[k] ?? '');
                });
                const stw = rec.steward_score || {};
                ['kesadaran', 'respirasi', 'motorik'].forEach(k => {
                    $(`#lta_stw_m_${k}`).val(stw.masuk?.[k] ?? '');
                    $(`#lta_stw_k_${k}`).val(stw.keluar?.[k] ?? '');
                });
                const br = rec.bromage_score || {};
                $('#lta_bromage_masuk').val(br.masuk ?? '');
                $('#lta_bromage_keluar').val(br.keluar ?? '');
                ltaHitungSkorRr();

                LtaChart.loadFromArray('intra', rec.pemantauan_intra || [], rec.jam_mulai_grafik || rec
                    .anestesi_mulai || '08:00');
                LtaChart.loadFromArray('recovery', rec.pemantauan_rr || [], rec.rr_jam_mulai_grafik || rec
                    .rr_jam_masuk || '09:00');
                updateLtaTabBadges();

                if (rec.reg_periksa?.pasien?.tgl_lahir) {
                    const age = calcAgeInfo(rec.reg_periksa.pasien.tgl_lahir, rec.tanggal);
                    ltaPatientAgeYears = age.years;
                    ltaPatientAgeLabel = age.label;
                    renderAgeScoringVisibility();
                }

                if (rec.id) {
                    $('#lta_btn_print_hdr, #lta_btn_hapus').removeClass('d-none');
                }
            }

            let ltaPatientAgeYears = null;
            let ltaPatientAgeLabel = '-';
            let ltaScoreMode = 'auto'; // 'auto' | 'aldrete' | 'steward'

            function calcAgeInfo(tglLahir, refDateStr) {
                if (!tglLahir) return {
                    years: null,
                    label: '-'
                };
                const dob = new Date(String(tglLahir).slice(0, 10) + 'T00:00:00');
                const ref = refDateStr ? new Date(String(refDateStr).slice(0, 10) + 'T00:00:00') : new Date();
                if (Number.isNaN(dob.getTime()) || Number.isNaN(ref.getTime())) return {
                    years: null,
                    label: '-'
                };
                let years = ref.getFullYear() - dob.getFullYear();
                let months = ref.getMonth() - dob.getMonth();
                if (ref.getDate() < dob.getDate()) months--;
                if (months < 0) {
                    years--;
                    months += 12;
                }
                const days = Math.max(0, Math.floor((ref - dob) / 86400000));
                let label = '';
                if (years > 0) label = `${years} Th${months > 0 ? ' ' + months + ' Bln' : ''}`;
                else if (months > 0) label = `${months} Bln`;
                else label = `${days} Hr`;
                return {
                    years: Math.max(0, years),
                    label
                };
            }

            function renderAgeScoringVisibility() {
                const isAnakAuto = ltaPatientAgeYears !== null && ltaPatientAgeYears < 14;
                const useSteward = ltaScoreMode === 'steward' || (ltaScoreMode === 'auto' && isAnakAuto);

                $('#lta_wrap_aldrete').toggleClass('d-none', useSteward);
                $('#lta_wrap_steward').toggleClass('d-none', !useSteward);

                const $bdg = $('#lta_rr_age_badge');
                if (useSteward) {
                    $bdg.text(`Anak (${ltaPatientAgeLabel}) — Steward Score`)
                        .removeClass('text-bg-primary').addClass('text-bg-info');
                } else {
                    $bdg.text(`Dewasa (${ltaPatientAgeLabel}) — Aldrete Score`)
                        .removeClass('text-bg-info').addClass('text-bg-primary');
                }

                $('.lta-score-mode-btn').each(function() {
                    const active = $(this).data('mode') === ltaScoreMode;
                    $(this).toggleClass('btn-primary', active).toggleClass('btn-outline-primary', !active);
                });
            }

            window.ltaSetScoreMode = function(mode) {
                ltaScoreMode = mode || 'auto';
                renderAgeScoringVisibility();
            };

            window.ltaToggleSidebar = function() {
                const $sb = $('#ltaSidebarRail');
                $sb.toggleClass('is-collapsed');
                const collapsed = $sb.hasClass('is-collapsed');
                $('#ltaSidebarToggleIco')
                    .toggleClass('bi-layout-sidebar-inset', !collapsed)
                    .toggleClass('bi-layout-sidebar', collapsed);
            };

            function updateLtaTabBadges() {
                const cIntra = LtaChart.serialize('intra').length;
                const cRr = LtaChart.serialize('recovery').length;
                $('#lta_tab_badge_intra').text(cIntra);
                $('#lta_tab_badge_rr').text(cRr);
            }

            let ltaLastPrefillResp = null;

            function ltaInitSelect2() {
                if (!$.fn.select2) return;
                $('#modalLaporanTindakanAnestesi .lta-select2-dokter').each(function() {
                    if ($(this).hasClass('select2-hidden-accessible')) return;
                    $(this).select2({
                        dropdownParent: $('#modalLaporanTindakanAnestesi'),
                        width: '100%',
                        allowClear: true,
                        tags: String($(this).data('tags')) === '1',
                        placeholder: $(this).find('option:first').text() || '-- Pilih Dokter --',
                    });
                });
                $('#modalLaporanTindakanAnestesi .lta-select2-petugas').each(function() {
                    if ($(this).hasClass('select2-hidden-accessible')) return;
                    $(this).select2({
                        dropdownParent: $('#modalLaporanTindakanAnestesi'),
                        width: '100%',
                        allowClear: true,
                        tags: true,
                        placeholder: $(this).find('option:first').text() || '-- Cari Nama Petugas --',
                    });
                });
            }

            function ltaSetSelectValue(sel, val) {
                const $el = $(sel);
                if (!$el.length) return;
                const v = (val === null || val === undefined) ? '' : String(val).trim();
                if (v !== '' && $el.find('option').filter(function() {
                        return $(this).val() === v;
                    }).length === 0) {
                    $el.append(new Option(v, v, true, true));
                }
                $el.val(v).trigger('change');
            }

            function ltaApplyPrefillData(res, opts) {
                const options = opts || {};
                const p = res.pasien || {};
                const pf = res.prefill || {};
                const forceTeam = !!options.forceTeam;
                const forcePra = !!options.forcePra;
                const forceAll = !!options.forceAll;

                const setVal = (sel, val, force) => {
                    if (!val) return;
                    if (force || !$(sel).val()) $(sel).val(val);
                };
                const setSel2 = (sel, val, force) => {
                    if (!val) return;
                    if (force || !$(sel).val()) ltaSetSelectValue(sel, val);
                };

                if (!options.onlyPra) {
                    setVal('#lta_tanggal', pf.tanggal, forceAll);
                    setVal('#lta_sifat_tindakan', pf.sifat_tindakan, forceAll);
                    setVal('#lta_operasi_mulai', pf.operasi_mulai, forceTeam || forceAll);
                    setVal('#lta_operasi_selesai', pf.operasi_selesai, forceTeam || forceAll);
                    setSel2('#lta_kd_operator', pf.kd_operator, forceTeam || forceAll);
                    setSel2('#lta_asisten_operator', pf.asisten_operator, forceTeam || forceAll);
                    setSel2('#lta_kd_dokter_anestesi', pf.kd_dokter_anestesi || "{{ $ltaKdDokterLogin }}", forceTeam ||
                        forceAll);
                    setSel2('#lta_penata_anestesi', pf.penata_anestesi, forceTeam || forceAll);
                    setSel2('#lta_as_anes_1', pf.asisten_anestesi_1, forceTeam || forceAll);
                    setSel2('#lta_perawat_1', pf.perawat_1, forceTeam || forceAll);
                    setVal('#lta_tindakan_dilakukan', pf.tindakan_dilakukan, forceTeam || forceAll);
                    setVal('#lta_diagnosis_setelah_tindakan', pf.diagnosis_setelah_tindakan, forceTeam || forceAll);
                }

                if (!options.onlyTeam) {
                    setVal('#lta_diagnosis_awal', pf.diagnosis_awal, forcePra || forceAll);
                    setVal('#lta_rencana_tindakan', pf.rencana_tindakan, forcePra || forceAll);
                    setVal('#lta_alergi', pf.alergi, forcePra || forceAll);
                    setVal('#lta_pra_td', pf.pra_td, forcePra || forceAll);
                    setVal('#lta_pra_hr', pf.pra_hr, forcePra || forceAll);
                    setVal('#lta_pra_rr', pf.pra_rr, forcePra || forceAll);
                    setVal('#lta_pra_suhu', pf.pra_suhu, forcePra || forceAll);
                    setVal('#lta_pra_bb', pf.pra_bb, forcePra || forceAll);
                    setVal('#lta_pra_asa', pf.pra_asa, forcePra || forceAll);
                    setVal('#lta_pra_hb', pf.pra_hb, forcePra || forceAll);
                    setVal('#lta_pra_ht', pf.pra_ht, forcePra || forceAll);
                    setVal('#lta_pra_gol_darah', pf.pra_gol_darah, forcePra || forceAll);
                    setVal('#lta_pra_kesan_ekg', pf.pra_kesan_ekg, forcePra || forceAll);
                    setVal('#lta_pra_lain_lain', pf.pra_lain_lain, forcePra || forceAll);
                    setVal('#lta_premedikasi_obat', pf.premedikasi_obat, forcePra || forceAll);
                }

                ltaHitungDurasi();
                renderPhase('intra');
                renderPhase('recovery');
            }

            window.ltaTarikTimDariLaporanOperasi = function() {
                const noRawat = $('#lta_no_rawat').val();
                if (!noRawat) return;
                $.get("{{ route('laporan-tindakan-anestesi.tarik-data') }}", {
                    no_rawat: noRawat
                }).done(function(res) {
                    ltaLastPrefillResp = res;
                    if (!res.has_laporan_operasi) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'info',
                                title: 'Belum ada data Laporan Operasi untuk pasien ini',
                                showConfirmButton: false,
                                timer: 2200
                            });
                        }
                        return;
                    }
                    ltaApplyPrefillData(res, {
                        forceTeam: true,
                        onlyTeam: true
                    });
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Data Tim berhasil ditarik dari Laporan Operasi',
                            showConfirmButton: false,
                            timer: 2000
                        });
                    }
                });
            };

            window.ltaTarikPraTindakanDariAsesmen = function() {
                const noRawat = $('#lta_no_rawat').val();
                if (!noRawat) return;
                $.get("{{ route('laporan-tindakan-anestesi.tarik-data') }}", {
                    no_rawat: noRawat
                }).done(function(res) {
                    ltaLastPrefillResp = res;
                    if (!res.has_pra_anestesi) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: 'info',
                                title: 'Belum ada Asesmen Pra-Anestesi (RM 14c) — diisi dari CPPT/Lab',
                                showConfirmButton: false,
                                timer: 2400
                            });
                        }
                    }
                    ltaApplyPrefillData(res, {
                        forcePra: true,
                        onlyPra: true
                    });
                    if (res.has_pra_anestesi && typeof Swal !== 'undefined') {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Pemeriksaan Pratindakan ditarik dari Asesmen Pra-Anestesi',
                            showConfirmButton: false,
                            timer: 2000
                        });
                    }
                });
            };

            function ltaFormatTanggalIndo(tgl) {
                if (!tgl || tgl === '0000-00-00') return '-';
                if (typeof formatTanggal === 'function') {
                    try {
                        return formatTanggal(tgl);
                    } catch (e) {}
                }
                const parts = String(tgl).slice(0, 10).split('-');
                return parts.length === 3 ? `${parts[2]}-${parts[1]}-${parts[0]}` : String(tgl);
            }

            function ltaSyncPatientMetaBadges() {
                const sifat = ($('#lta_sifat_tindakan').val() || 'Elektif').trim();
                const $sifat = $('#lta_pat_sifat_badge');
                $sifat.text(sifat);
                if (sifat.toLowerCase() === 'cito') {
                    $sifat.removeClass('text-bg-primary').addClass('text-bg-danger');
                } else {
                    $sifat.removeClass('text-bg-danger').addClass('text-bg-primary');
                }

                const alergiRaw = String($('#lta_alergi').val() || '').trim();
                const hasAlergi = alergiRaw !== '' && alergiRaw !== '-' && !/^tidak(\s+ada)?$/i.test(alergiRaw);
                if (hasAlergi) {
                    $('#lta_pat_alergi_val').text(alergiRaw);
                    $('#lta_pat_alergi_badge').removeClass('d-none');
                } else {
                    $('#lta_pat_alergi_val').text('');
                    $('#lta_pat_alergi_badge').addClass('d-none');
                }

                const golDar = String($('#lta_pra_gol_darah').val() || '').trim();
                if (golDar && golDar !== '-') {
                    $('#lta_pat_goldar_val').text(golDar);
                    $('#lta_pat_goldar_badge').removeClass('d-none');
                }
            }

            function ltaSyncPatientIdentityCard(p, age, noRawat) {
                const nm = p?.nm_pasien || '-';
                const noRm = p?.no_rkm_medis || '-';
                const nr = p?.no_rawat || noRawat || '-';
                const jk = p?.jk || '-';
                const jkLabel = jk === 'L' ? 'Laki-laki' : (jk === 'P' ? 'Perempuan' : jk);
                const tglLahirStr = ltaFormatTanggalIndo(p?.tgl_lahir);
                const umurStr = age?.label || '-';
                const tglUmur = tglLahirStr !== '-' ? `${tglLahirStr} (${umurStr})` : umurStr;
                const ruangBase = p?.ruang || '-';
                const kelas = p?.kelas && p.kelas !== '-' ? ` (${p.kelas})` : '';
                const ruangText = ruangBase !== '-' ? `${ruangBase}${kelas}` : '-';
                const dpjp = p?.dpjp || '-';
                const tglMasuk = ltaFormatTanggalIndo(p?.tgl_masuk);
                const golDar = String(p?.gol_darah || '').trim();

                $('#lta_pat_nama').text(nm);
                $('#lta_pat_no_rm').text(noRm);
                $('#lta_pat_no_rawat').text(nr);
                $('#lta_pat_tgl_lahir').text(tglUmur).attr('title', tglUmur);
                $('#lta_pat_ruang').text(ruangText).attr('title', ruangText);
                $('#lta_pat_dpjp').text(dpjp).attr('title', dpjp);
                $('#lta_pat_tgl_masuk').text(tglMasuk);

                const $avatar = $('#lta_pat_avatar');
                const $jkBadge = $('#lta_pat_jk_badge');
                if (jk === 'P') {
                    $avatar.addClass('is-female').html('<i class="bi bi-gender-female"></i>');
                    $jkBadge.removeClass('d-none text-bg-primary-subtle text-primary')
                        .addClass('text-bg-danger-subtle text-danger')
                        .html('<i class="bi bi-gender-female me-1"></i>Perempuan');
                } else if (jk === 'L') {
                    $avatar.removeClass('is-female').html('<i class="bi bi-gender-male"></i>');
                    $jkBadge.removeClass('d-none text-bg-danger-subtle text-danger')
                        .addClass('text-bg-primary-subtle text-primary')
                        .html('<i class="bi bi-gender-male me-1"></i>Laki-laki');
                } else {
                    $avatar.removeClass('is-female').html('<i class="bi bi-person-fill"></i>');
                    $jkBadge.text(jkLabel).toggleClass('d-none', !jk || jk === '-');
                }

                if (golDar && golDar !== '-') {
                    $('#lta_pat_goldar_val').text(golDar);
                    $('#lta_pat_goldar_badge').removeClass('d-none');
                } else {
                    $('#lta_pat_goldar_badge').addClass('d-none');
                }

                ltaSyncPatientMetaBadges();
            }

            window.ltaTarikDataAwal = function(showToast) {
                const noRawat = $('#lta_no_rawat').val();
                if (!noRawat) return;

                $.get("{{ route('laporan-tindakan-anestesi.tarik-data') }}", {
                    no_rawat: noRawat
                }).done(function(res) {
                    ltaLastPrefillResp = res;
                    const p = res.pasien || {};
                    const pf = res.prefill || {};
                    const age = calcAgeInfo(p.tgl_lahir, $('#lta_tanggal').val() || pf.tanggal);
                    ltaPatientAgeYears = age.years;
                    ltaPatientAgeLabel = age.label;
                    renderAgeScoringVisibility();

                    ltaSyncPatientIdentityCard(p, age, noRawat);

                    ltaApplyPrefillData(res, {
                        forceAll: !!showToast
                    });
                    ltaSyncPatientMetaBadges();

                    if (showToast && typeof Swal !== 'undefined') {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Data Laporan Operasi, Pra-Anestesi, CPPT & Lab berhasil ditarik',
                            showConfirmButton: false,
                            timer: 2000
                        });
                    }
                });
            };

            function loadRiwayatLta(noRawat, selectIdAfter) {
                $.get("{{ route('laporan-tindakan-anestesi.get') }}", {
                    no_rawat: noRawat
                }).done(function(list) {
                    ltaRiwayatCache = Array.isArray(list) ? list : [];
                    const $sel = $('#lta_riwayat_select');
                    $sel.empty().append('<option value="">+ Buat Laporan Baru</option>');
                    ltaRiwayatCache.forEach((r) => {
                        const pts = Array.isArray(r.pemantauan_intra) ? r.pemantauan_intra.length : 0;
                        const label =
                            `#${r.id} • ${r.tanggal} (${r.sifat_tindakan || 'Elektif'}) • ${pts} titik grafik`;
                        $sel.append(`<option value="${r.id}">${escHtml(label)}</option>`);
                    });

                    if (selectIdAfter) {
                        const found = ltaRiwayatCache.find(x => String(x.id) === String(selectIdAfter));
                        if (found) {
                            $sel.val(found.id);
                            populateFormLta(found);
                            return;
                        }
                    }

                    if (ltaRiwayatCache.length > 0) {
                        $sel.val(ltaRiwayatCache[0].id);
                        populateFormLta(ltaRiwayatCache[0]);
                    } else {
                        resetFormLta();
                        $('#lta_no_rawat').val(noRawat);
                        ltaTarikDataAwal(false);
                    }
                });
            }

            window.ltaPilihRiwayat = function(idVal) {
                const noRawat = $('#lta_no_rawat').val();
                if (!idVal) {
                    resetFormLta();
                    $('#lta_no_rawat').val(noRawat);
                    ltaTarikDataAwal(false);
                    return;
                }
                const rec = ltaRiwayatCache.find(x => String(x.id) === String(idVal));
                if (rec) populateFormLta(rec);
            };

            window.ltaBuatBaru = function() {
                const noRawat = $('#lta_no_rawat').val();
                $('#lta_riwayat_select').val('');
                resetFormLta();
                $('#lta_no_rawat').val(noRawat);
                ltaTarikDataAwal(false);
            };

            window.showModalLaporanAnestesi = function(noRawat) {
                if (!noRawat) return;
                ltaScoreMode = 'auto';
                resetFormLta();
                $('#lta_no_rawat').val(noRawat);
                $('#lta_pat_nama').text('Memuat data pasien...');
                $('#lta_pat_no_rm, #lta_pat_tgl_lahir, #lta_pat_ruang, #lta_pat_dpjp, #lta_pat_tgl_masuk').text(
                    '-');
                $('#lta_pat_no_rawat').text(noRawat);
                $('#lta_pat_jk_badge, #lta_pat_goldar_badge, #lta_pat_alergi_badge').addClass('d-none');
                ltaSyncPatientMetaBadges();
                bootstrap.Tab.getOrCreateInstance(document.getElementById('lta-tab-identitas')).show();
                $('#modalLaporanTindakanAnestesi').modal('show');
                ltaTarikDataAwal(false);
                loadRiwayatLta(noRawat);
            };

            function collectPayloadLta() {
                const aldM = {},
                    aldK = {};
                ['aktifitas', 'pernapasan', 'sirkulasi', 'kesadaran', 'warna_kulit'].forEach(k => {
                    aldM[k] = $(`#lta_ald_m_${k}`).val();
                    aldK[k] = $(`#lta_ald_k_${k}`).val();
                });
                const stwM = {},
                    stwK = {};
                ['kesadaran', 'respirasi', 'motorik'].forEach(k => {
                    stwM[k] = $(`#lta_stw_m_${k}`).val();
                    stwK[k] = $(`#lta_stw_k_${k}`).val();
                });

                return {
                    _token: "{{ csrf_token() }}",
                    id: $('#lta_id').val() || null,
                    no_rawat: $('#lta_no_rawat').val(),
                    tanggal: $('#lta_tanggal').val() || new Date().toISOString().slice(0, 10),
                    sifat_tindakan: $('#lta_sifat_tindakan').val(),
                    alergi: $('#lta_alergi').val(),
                    anestesi_mulai: $('#lta_anestesi_mulai').val(),
                    anestesi_selesai: $('#lta_anestesi_selesai').val(),
                    anestesi_lama: $('#lta_anestesi_lama').val(),
                    operasi_mulai: $('#lta_operasi_mulai').val(),
                    operasi_selesai: $('#lta_operasi_selesai').val(),
                    operasi_lama: $('#lta_operasi_lama').val(),
                    diagnosis_awal: $('#lta_diagnosis_awal').val(),
                    rencana_tindakan: $('#lta_rencana_tindakan').val(),
                    tindakan_dilakukan: $('#lta_tindakan_dilakukan').val(),
                    diagnosis_setelah_tindakan: $('#lta_diagnosis_setelah_tindakan').val(),
                    kd_operator: $('#lta_kd_operator').val(),
                    asisten_operator: $('#lta_asisten_operator').val(),
                    kd_dokter_anestesi: $('#lta_kd_dokter_anestesi').val(),
                    penata_anestesi: $('#lta_penata_anestesi').val(),
                    asisten_anestesi: JSON.stringify([$('#lta_as_anes_1').val(), $('#lta_as_anes_2').val()].filter(
                        Boolean)),
                    perawat: JSON.stringify([$('#lta_perawat_1').val(), $('#lta_perawat_2').val()].filter(Boolean)),
                    pra_td: $('#lta_pra_td').val(),
                    pra_hr: $('#lta_pra_hr').val(),
                    pra_rr: $('#lta_pra_rr').val(),
                    pra_suhu: $('#lta_pra_suhu').val(),
                    pra_bb: $('#lta_pra_bb').val(),
                    pra_asa: $('#lta_pra_asa').val(),
                    pra_hb: $('#lta_pra_hb').val(),
                    pra_ht: $('#lta_pra_ht').val(),
                    pra_gol_darah: $('#lta_pra_gol_darah').val(),
                    pra_kesan_ekg: $('#lta_pra_kesan_ekg').val(),
                    pra_lain_lain: $('#lta_pra_lain_lain').val(),
                    premedikasi_lokasi: $('#lta_premedikasi_lokasi').val(),
                    premedikasi_obat: $('#lta_premedikasi_obat').val(),
                    oksigenasi_menit: $('#lta_oksigenasi_menit').val(),
                    oksigenasi_liter: $('#lta_oksigenasi_liter').val(),
                    teknik_iv: $('#lta_teknik_iv').val(),
                    teknik_umum_inhalasi: $('#lta_teknik_umum_inhalasi').val(),
                    teknik_alat_nafas: $('#lta_teknik_alat_nafas').val(),
                    teknik_ventilasi: $('#lta_teknik_ventilasi').val(),
                    teknik_regional: $('#lta_teknik_regional').val(),
                    regional_posisi: $('#lta_regional_posisi').val(),
                    regional_level: $('#lta_regional_level').val(),
                    regional_pendekatan: $('#lta_regional_pendekatan').val(),
                    regional_obat: $('#lta_regional_obat').val(),
                    regional_volume: $('#lta_regional_volume').val(),
                    infus_tangan: $('#lta_infus_tangan').val(),
                    infus_kaki: $('#lta_infus_kaki').val(),
                    infus_lokasi: $('#lta_infus_lokasi').val(),
                    infus_jarum: $('#lta_infus_jarum').val(),
                    cvc_terpasang: $('#lta_cvc_terpasang').val(),
                    cvc_lokasi: $('#lta_cvc_lokasi').val(),
                    keterangan_lain: $('#lta_keterangan_lain').val(),
                    komplikasi_akut: $('#lta_komplikasi_akut').val(),
                    penanganan_komplikasi: $('#lta_penanganan_komplikasi').val(),
                    jam_mulai_grafik: $('#lta_jam_mulai_grafik').val() || '08:00',
                    interval_menit: 5,
                    pemantauan_intra: JSON.stringify(LtaChart.serialize('intra')),
                    obat_induksi: $('#lta_obat_induksi').val(),
                    maintenance_anestesi: $('#lta_maintenance_anestesi').val(),
                    posisi_pasien: $('#lta_posisi_pasien').val(),
                    cairan_masuk: JSON.stringify({
                        rl: $('#lta_cm_rl').val(),
                        nacl: $('#lta_cm_nacl').val(),
                        koloid: $('#lta_cm_koloid').val(),
                        darah: $('#lta_cm_darah').val(),
                        lain_nama: $('#lta_cm_lain_nama').val(),
                        lain_cc: $('#lta_cm_lain_cc').val(),
                    }),
                    cairan_keluar: JSON.stringify({
                        urine: $('#lta_ck_urine').val(),
                        perdarahan: $('#lta_ck_perdarahan').val(),
                    }),
                    kejadian_penting: $('#lta_kejadian_penting').val(),
                    bayi_lahir_jam: $('#lta_bayi_lahir_jam').val(),
                    bayi_jk: $('#lta_bayi_jk').val(),
                    bayi_bb: $('#lta_bayi_bb').val(),
                    bayi_apgar: $('#lta_bayi_apgar').val(),
                    pemakaian_obat_suntik: JSON.stringify(collectChecklist(LTA_DEFAULT_OBAT_SUNTIK, 'suntik')),
                    pemakaian_obat_inhalasi: JSON.stringify(collectChecklist(LTA_DEFAULT_INHALASI, 'inhalasi')),
                    pemakaian_cairan: JSON.stringify(collectChecklist(LTA_DEFAULT_CAIRAN, 'cairan')),
                    pemakaian_alat: JSON.stringify(collectChecklist(LTA_DEFAULT_ALAT, 'alat')),
                    perintah_ruangan: JSON.stringify({
                        pengawasan_jam: $('#lta_pr_pengawasan_jam').val(),
                        kegawatan_hubungi: $('#lta_pr_kegawatan').val(),
                        program_cairan: $('#lta_pr_program_cairan').val(),
                        program_analgetik: $('#lta_pr_program_analgetik').val(),
                        jika_mual: $('#lta_pr_jika_mual').val(),
                        jika_menggigil: $('#lta_pr_jika_menggigil').val(),
                        tensi_batas: $('#lta_pr_tensi_batas').val(),
                        tensi_lakukan: $('#lta_pr_tensi_lakukan').val(),
                        catatan_lain: $('#lta_pr_catatan_lain').val(),
                        nama_asisten: $('#lta_pr_asisten').val(),
                        jam: $('#lta_pr_jam').val(),
                    }),
                    rr_jam_masuk: $('#lta_rr_jam_masuk').val(),
                    rr_jam_keluar: $('#lta_rr_jam_keluar').val(),
                    rr_perawat: $('#lta_rr_perawat').val(),
                    rr_dokter: $('#lta_rr_dokter').val(),
                    rr_perawat_ruangan: $('#lta_rr_perawat_ruangan').val(),
                    rr_jam_mulai_grafik: $('#lta_rr_jam_mulai_grafik').val() || '09:00',
                    pemantauan_rr: JSON.stringify(LtaChart.serialize('recovery')),
                    rr_catatan_tambahan: $('#lta_rr_catatan_tambahan').val(),
                    rr_obat_diberikan: $('#lta_rr_obat_diberikan').val(),
                    aldrete_score: JSON.stringify({
                        masuk: aldM,
                        keluar: aldK,
                        total_masuk: parseInt($('#lta_aldrete_tot_masuk').text() || '0', 10),
                        total_keluar: parseInt($('#lta_aldrete_tot_keluar').text() || '0', 10),
                    }),
                    steward_score: JSON.stringify({
                        masuk: stwM,
                        keluar: stwK,
                        total_masuk: parseInt($('#lta_steward_tot_masuk').text() || '0', 10),
                        total_keluar: parseInt($('#lta_steward_tot_keluar').text() || '0', 10),
                    }),
                    bromage_score: JSON.stringify({
                        masuk: $('#lta_bromage_masuk').val(),
                        keluar: $('#lta_bromage_keluar').val(),
                    }),
                    rr_keterangan_lain: $('#lta_rr_keterangan_lain').val(),
                };
            }

            window.simpanLaporanTindakanAnestesi = function(silentToast) {
                const payload = collectPayloadLta();
                if (!payload.no_rawat) return;

                $('#lta_save_status').html(
                    '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...');

                $.ajax({
                    url: "{{ route('laporan-tindakan-anestesi.simpan') }}",
                    method: 'POST',
                    data: payload,
                }).done(function(res) {
                    const saved = res.data || {};
                    if (saved.id) {
                        $('#lta_id').val(saved.id);
                        $('#lta_btn_print_hdr, #lta_btn_hapus').removeClass('d-none');
                    }
                    const nowStr = new Date().toTimeString().slice(0, 5);
                    $('#lta_save_status').html(
                        `<span class="text-success fw-semibold"><i class="bi bi-check-circle me-1"></i>Tersimpan ${nowStr}</span>`
                    );

                    // Refresh dropdown riwayat tanpa mereset posisi slot aktif
                    $.get("{{ route('laporan-tindakan-anestesi.get') }}", {
                        no_rawat: payload.no_rawat
                    }).done(function(list) {
                        ltaRiwayatCache = Array.isArray(list) ? list : [];
                        const $sel = $('#lta_riwayat_select');
                        $sel.empty().append('<option value="">+ Buat Laporan Baru</option>');
                        ltaRiwayatCache.forEach((r) => {
                            const pts = Array.isArray(r.pemantauan_intra) ? r
                                .pemantauan_intra.length : 0;
                            $sel.append(
                                `<option value="${r.id}">${escHtml(`#${r.id} • ${r.tanggal} (${r.sifat_tindakan || 'Elektif'}) • ${pts} titik grafik`)}</option>`
                            );
                        });
                        if (saved.id) $sel.val(saved.id);
                    });

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: silentToast ? 'Titik grafik tersimpan!' : (res.message ||
                                'Laporan Tindakan Anestesi tersimpan.'),
                            showConfirmButton: false,
                            timer: 1800,
                        });
                    }
                }).fail(function(xhr) {
                    $('#lta_save_status').html(
                        '<span class="text-danger fw-semibold">Gagal menyimpan</span>');
                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Gagal!', xhr.responseJSON?.message ||
                            'Gagal menyimpan Laporan Tindakan Anestesi.', 'error');
                    }
                });
            };

            window.ltaSimpanDanLanjutSlot = function() {
                LtaChart.ensureActiveSlotFilled('intra');
                simpanLaporanTindakanAnestesi(true);
                ltaResetTimer();
                LtaChart.stepSlot('intra', 1);
            };

            window.hapusLaporanTindakanAnestesi = function() {
                const id = $('#lta_id').val();
                const noRawat = $('#lta_no_rawat').val();
                if (!id) return;

                Swal.fire({
                    title: 'Hapus Laporan Tindakan Anestesi?',
                    text: 'Data grafik & catatan tindakan anestesi ini akan dihapus permanen.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                }).then(function(r) {
                    if (!r.isConfirmed) return;
                    $.ajax({
                        url: "{{ route('laporan-tindakan-anestesi.hapus') }}",
                        method: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}",
                            id: id
                        },
                    }).done(function(res) {
                        Swal.fire('Terhapus!', res.message || 'Berhasil dihapus.', 'success');
                        loadRiwayatLta(noRawat);
                    }).fail(function(xhr) {
                        Swal.fire('Gagal!', xhr.responseJSON?.message || 'Gagal menghapus data.',
                            'error');
                    });
                });
            };

            window.cetakLaporanTindakanAnestesi = function() {
                const id = $('#lta_id').val();
                if (!id) return;
                window.open(`{{ route('laporan-tindakan-anestesi.print') }}?id=${encodeURIComponent(id)}`,
                    '_blank');
            };

            window.ltaBukaAuditLog = function() {
                const noRawat = $('#lta_no_rawat').val();
                if (!noRawat) return;
                if (typeof showAuditLog !== 'function') {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Info', 'Komponen modal Audit Log belum dimuat pada halaman ini.', 'info');
                    }
                    return;
                }
                showAuditLog({
                    no_rawat: noRawat,
                    table: [
                        'rsia_laporan_tindakan_anestesi',
                        'rsia_laporan_anestesi_pemantauan',
                        'rsia_laporan_anestesi_obat_perintah',
                        'rsia_laporan_anestesi_pemulihan',
                    ],
                }, {
                    no_rawat: noRawat,
                    title: 'Laporan Tindakan Anestesi (RM 15 — Semua Bagian)',
                });
            };

            $(document).ready(function() {
                ltaInitSelect2();
                renderChecklistInputs('lta_list_obat_suntik', LTA_DEFAULT_OBAT_SUNTIK, 'suntik');
                renderChecklistInputs('lta_list_obat_inhalasi', LTA_DEFAULT_INHALASI, 'inhalasi');
                renderChecklistInputs('lta_list_cairan', LTA_DEFAULT_CAIRAN, 'cairan');
                renderChecklistInputs('lta_list_alat', LTA_DEFAULT_ALAT, 'alat');

                attachSvgClick('intra');
                attachSvgClick('recovery');
                renderPhase('intra');
                renderPhase('recovery');
                updateLtaTimerUI();

                $('#lta_pra_td, #lta_pra_hr, #lta_pra_rr, #lta_pra_suhu, #lta_oksigenasi_liter').on(
                    'input change',
                    function() {
                        renderDock('intra');
                        renderDock('recovery');
                    });

                $('#lta_sifat_tindakan, #lta_alergi, #lta_pra_gol_darah').on('input change', function() {
                    ltaSyncPatientMetaBadges();
                });

                $('#modalLaporanTindakanAnestesi').on('hidden.bs.modal', function() {
                    if (ltaTimerHandle) {
                        clearInterval(ltaTimerHandle);
                        ltaTimerHandle = null;
                        $('#lta_btn_timer_toggle').html('<i class="bi bi-play-fill"></i> Mulai');
                    }
                });
            });
        })(window, jQuery);
    </script>
@endpush
