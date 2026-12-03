@extends('index')

@section('contents')
    <style>
        .audit-page-hdr {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: #ffffff;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 16px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.14);
        }

        .audit-filter-card,
        .audit-panel-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }

        .audit-kpi-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 16px;
        }

        @media (max-width: 1199.98px) {
            .audit-kpi-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 767.98px) {
            .audit-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        .audit-kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-left: 4px solid var(--kpi-accent, #2563eb);
            border-radius: 10px;
            padding: 13px 15px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }

        .audit-kpi-lbl {
            font-size: 11.5px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .audit-kpi-val {
            font-size: 26px;
            font-weight: 800;
            color: var(--kpi-accent, #0f172a);
            line-height: 1.2;
            margin-top: 4px;
            font-variant-numeric: tabular-nums;
        }

        .audit-kpi-sub {
            font-size: 11px;
            color: #64748b;
            margin-top: 4px;
        }

        .audit-chart-box {
            position: relative;
            height: 260px;
        }

        .audit-action-badge {
            font-size: 10.5px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .audit-action-INSERT {
            background: #dcfce7;
            color: #15803d;
        }

        .audit-action-UPDATE {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .audit-action-DELETE {
            background: #fee2e2;
            color: #b91c1c;
        }

        .audit-anomaly-list {
            max-height: 290px;
            overflow-y: auto;
        }

        .audit-diff-old {
            background: #fef2f2;
            color: #b91c1c;
            text-decoration: line-through;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 12px;
            word-break: break-word;
            white-space: pre-wrap;
        }

        .audit-diff-new {
            background: #f0fdf4;
            color: #15803d;
            font-weight: 600;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 12px;
            word-break: break-word;
            white-space: pre-wrap;
        }
    </style>

    <div class="container-fluid py-3">
        {{-- HEADER --}}
        <div class="audit-page-hdr d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-shield-lock-fill fs-4 text-info"></i>
                    <h5 class="mb-0 fw-bold text-white">Dashboard Analisis &amp; Log Audit ERM</h5>
                    <span class="badge bg-info text-dark" style="font-size: 10.5px;">IT &amp; Rekam Medis</span>
                </div>
                <div class="small opacity-75 mt-1">
                    Pemantauan aktivitas pencatatan, perubahan, penghapusan rekam medis, dan deteksi anomali secara realtime.
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button type="button" class="btn btn-sm btn-outline-light fw-semibold" onclick="refreshAuditDashboard()">
                    <i class="bi bi-arrow-clockwise me-1"></i>Refresh
                </button>
                <button type="button" class="btn btn-sm btn-success fw-semibold" onclick="exportAuditCsv()">
                    <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export CSV
                </button>
            </div>
        </div>

        {{-- FILTER GLOBAL --}}
        <div class="audit-filter-card p-3 mb-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                <div class="fw-bold text-dark small">
                    <i class="bi bi-funnel-fill text-primary me-1"></i>Filter Analisis &amp; Pencarian Log
                </div>
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-outline-primary audit-preset-btn" data-days="0" onclick="setAuditPreset(0, this)">Hari Ini</button>
                    <button type="button" class="btn btn-primary audit-preset-btn" data-days="6" onclick="setAuditPreset(6, this)">7 Hari</button>
                    <button type="button" class="btn btn-outline-primary audit-preset-btn" data-days="29" onclick="setAuditPreset(29, this)">30 Hari</button>
                </div>
            </div>
            <div class="row g-2 align-items-end">
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold mb-1">Tanggal Awal</label>
                    <input type="date" id="audit_tgl_awal" class="form-control form-control-sm" value="{{ $defaultStart }}">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold mb-1">Tanggal Akhir</label>
                    <input type="date" id="audit_tgl_akhir" class="form-control form-control-sm" value="{{ $defaultEnd }}">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold mb-1">Modul / Tabel</label>
                    <select id="audit_filter_module" class="form-select form-select-sm">
                        <option value="">Semua Modul</option>
                        @foreach ($modules as $mod)
                            <option value="{{ $mod->module }}">{{ $mod->module }} ({{ $mod->table_name }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-1">
                    <label class="form-label small fw-semibold mb-1">Aksi</label>
                    <select id="audit_filter_action" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        <option value="INSERT">INSERT</option>
                        <option value="UPDATE">UPDATE</option>
                        <option value="DELETE">DELETE</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold mb-1">Petugas / User</label>
                    <select id="audit_filter_user" class="form-select form-select-sm">
                        <option value="">Semua Petugas</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->user_id }}">{{ $u->username ?: $u->user_id }} ({{ $u->user_id }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold mb-1">No. Rawat / RM / IP</label>
                    <input type="text" id="audit_filter_keyword" class="form-control form-control-sm" placeholder="Cari no rawat, RM, IP...">
                </div>
                <div class="col-12 col-md-1">
                    <button type="button" class="btn btn-primary btn-sm w-100 fw-semibold" onclick="refreshAuditDashboard()">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- KPI CARDS --}}
        <div class="audit-kpi-grid">
            <div class="audit-kpi-card" style="--kpi-accent: #1d4ed8;">
                <div class="audit-kpi-lbl">Total Aktivitas</div>
                <div class="audit-kpi-val" id="kpi_total">-</div>
                <div class="audit-kpi-sub" id="kpi_delta">Memuat...</div>
            </div>
            <div class="audit-kpi-card" style="--kpi-accent: #15803d;">
                <div class="audit-kpi-lbl">Insert (Baru)</div>
                <div class="audit-kpi-val" id="kpi_insert">-</div>
                <div class="audit-kpi-sub" id="kpi_insert_pct">-</div>
            </div>
            <div class="audit-kpi-card" style="--kpi-accent: #0284c7;">
                <div class="audit-kpi-lbl">Update (Ubah)</div>
                <div class="audit-kpi-val" id="kpi_update">-</div>
                <div class="audit-kpi-sub" id="kpi_update_pct">-</div>
            </div>
            <div class="audit-kpi-card" style="--kpi-accent: #dc2626;">
                <div class="audit-kpi-lbl">Delete (Hapus)</div>
                <div class="audit-kpi-val" id="kpi_delete">-</div>
                <div class="audit-kpi-sub" id="kpi_delete_pct">-</div>
            </div>
            <div class="audit-kpi-card" style="--kpi-accent: #7c3aed;">
                <div class="audit-kpi-lbl">User &amp; IP Unik</div>
                <div class="audit-kpi-val" id="kpi_users">-</div>
                <div class="audit-kpi-sub" id="kpi_ips_patients">-</div>
            </div>
        </div>

        {{-- GRAFIK ANALISIS --}}
        <div class="row g-3 mb-3">
            <div class="col-12 col-xl-8">
                <div class="audit-panel-card p-3 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 class="mb-0 fw-bold text-dark" style="font-size: 13.5px;">
                            <i class="bi bi-graph-up text-primary me-1"></i>Tren Aktivitas Harian (INSERT / UPDATE / DELETE)
                        </h6>
                        <span class="badge bg-light text-secondary border" id="lblTrendRange">-</span>
                    </div>
                    <div class="audit-chart-box">
                        <canvas id="chartAuditDaily"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-12 col-xl-4">
                <div class="audit-panel-card p-3 h-100">
                    <h6 class="mb-2 fw-bold text-dark" style="font-size: 13.5px;">
                        <i class="bi bi-pie-chart-fill text-info me-1"></i>Proporsi Jenis Aksi
                    </h6>
                    <div class="audit-chart-box">
                        <canvas id="chartAuditAction"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="audit-panel-card p-3 h-100">
                    <h6 class="mb-2 fw-bold text-dark" style="font-size: 13.5px;">
                        <i class="bi bi-layers-fill text-success me-1"></i>Top 10 Modul Paling Aktif
                    </h6>
                    <div class="audit-chart-box">
                        <canvas id="chartAuditModules"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="audit-panel-card p-3 h-100">
                    <h6 class="mb-2 fw-bold text-dark" style="font-size: 13.5px;">
                        <i class="bi bi-clock-fill text-warning me-1"></i>Distribusi Jam Aktivitas (00:00 – 23:00)
                    </h6>
                    <div class="audit-chart-box">
                        <canvas id="chartAuditHourly"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- DETEKSI ANOMALI & TOP USER --}}
        <div class="row g-3 mb-3">
            <div class="col-12 col-xl-7">
                <div class="audit-panel-card p-3 h-100">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                        <h6 class="mb-0 fw-bold text-danger" style="font-size: 13.5px;">
                            <i class="bi bi-exclamation-octagon-fill me-1"></i>Deteksi Anomali &amp; Peringatan Audit
                        </h6>
                        <ul class="nav nav-pills nav-pills-sm" id="tabAnomaly" role="tablist" style="font-size: 11.5px;">
                            <li class="nav-item">
                                <button class="nav-link active py-1 px-2" data-bs-toggle="pill" data-bs-target="#anom-delete" type="button">
                                    Hapus Data <span class="badge bg-danger ms-1" id="bdgAnomDelete">0</span>
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link py-1 px-2" data-bs-toggle="pill" data-bs-target="#anom-freq" type="button">
                                    Edit Berulang <span class="badge bg-warning text-dark ms-1" id="bdgAnomFreq">0</span>
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link py-1 px-2" data-bs-toggle="pill" data-bs-target="#anom-ip" type="button">
                                    Multi-IP <span class="badge bg-info text-dark ms-1" id="bdgAnomIp">0</span>
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link py-1 px-2" data-bs-toggle="pill" data-bs-target="#anom-night" type="button">
                                    Dini Hari <span class="badge bg-secondary ms-1" id="bdgAnomNight">0</span>
                                </button>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content mt-2">
                        <div class="tab-pane fade show active audit-anomaly-list" id="anom-delete"></div>
                        <div class="tab-pane fade audit-anomaly-list" id="anom-freq"></div>
                        <div class="tab-pane fade audit-anomaly-list" id="anom-ip"></div>
                        <div class="tab-pane fade audit-anomaly-list" id="anom-night"></div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-xl-5">
                <div class="audit-panel-card p-3 h-100">
                    <h6 class="mb-2 fw-bold text-dark" style="font-size: 13.5px;">
                        <i class="bi bi-people-fill text-primary me-1"></i>Top 10 Pengguna Paling Aktif
                    </h6>
                    <div class="table-responsive" style="max-height: 290px; overflow-y: auto;">
                        <table class="table table-sm table-hover align-middle mb-0" style="font-size: 12px;">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>Petugas</th>
                                    <th class="text-center text-success">INS</th>
                                    <th class="text-center text-primary">UPD</th>
                                    <th class="text-center text-danger">DEL</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyTopUsers">
                                <tr><td colspan="5" class="text-center text-muted py-3">Memuat...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- EXPLORER LOG AUDIT (DATATABLES SERVER-SIDE) --}}
        <div class="audit-panel-card p-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                <h6 class="mb-0 fw-bold text-dark" style="font-size: 14px;">
                    <i class="bi bi-table text-primary me-1"></i>Explorer Log Audit Detail
                </h6>
                <span class="small text-muted">Klik <strong>Detail Diff</strong> untuk melihat nilai Sebelum vs Sesudah per field</span>
            </div>
            <div class="table-responsive">
                <table id="tbAuditExplorer" class="table table-sm table-hover table-bordered align-middle w-100" style="font-size: 12px;">
                    <thead class="table-light">
                        <tr>
                            <th width="130">Waktu</th>
                            <th width="85" class="text-center">Aksi</th>
                            <th>Modul / Tabel</th>
                            <th width="145">No. Rawat / RM</th>
                            <th>Petugas (NIK)</th>
                            <th width="110">IP Address</th>
                            <th width="70" class="text-center">Field</th>
                            <th width="140" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MODAL DIFF DETAIL PER 1 EVENT --}}
    <div class="modal fade" id="modalAuditDiffDetail" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white py-2.5">
                    <h6 class="modal-title fw-bold mb-0">
                        <i class="bi bi-file-diff me-1 text-info"></i>Detail Perubahan Audit Log #<span id="diffLogId">-</span>
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="diffLogBody">
                    <div class="text-center py-4 text-muted">Memuat detail...</div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    @include('content.ranap.modal.modal_audit_log')
@endsection

@push('script')
    <script>
        let chartAuditDaily = null;
        let chartAuditAction = null;
        let chartAuditModules = null;
        let chartAuditHourly = null;
        let tbAuditExplorer = null;

        function getAuditFilterParams() {
            return {
                tgl_awal: $('#audit_tgl_awal').val(),
                tgl_akhir: $('#audit_tgl_akhir').val(),
                module: $('#audit_filter_module').val(),
                action: $('#audit_filter_action').val(),
                user_id: $('#audit_filter_user').val(),
                keyword: $('#audit_filter_keyword').val(),
            };
        }

        function escAudit(val) {
            return $('<div>').text(val === null || val === undefined ? '' : String(val)).html();
        }

        function fmtAuditDateTime(raw) {
            if (!raw) return '-';
            const s = String(raw).replace('T', ' ').slice(0, 19);
            const parts = s.split(' ');
            const d = parts[0].split('-');
            if (d.length === 3) {
                return `${d[2]}-${d[1]}-${d[0]} ${parts[1] || ''}`.trim();
            }
            return s;
        }

        function actionBadgeHtml(act) {
            const a = String(act || '-').toUpperCase();
            return `<span class="audit-action-badge audit-action-${a}">${escAudit(a)}</span>`;
        }

        function setAuditPreset(daysBack, btnEl) {
            const end = new Date();
            const start = new Date();
            start.setDate(end.getDate() - daysBack);
            const toYmd = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;

            $('#audit_tgl_awal').val(toYmd(start));
            $('#audit_tgl_akhir').val(toYmd(end));

            $('.audit-preset-btn').removeClass('btn-primary').addClass('btn-outline-primary');
            if (btnEl) {
                $(btnEl).removeClass('btn-outline-primary').addClass('btn-primary');
            }
            refreshAuditDashboard();
        }

        function filterByQuickUser(userId) {
            $('#audit_filter_user').val(userId);
            refreshAuditDashboard();
        }

        function filterByQuickKeyword(kw) {
            $('#audit_filter_keyword').val(kw);
            refreshAuditDashboard();
        }

        function renderAuditCharts(res) {
            // 1. Tren Harian
            const dailyLabels = (res.daily_trend || []).map(x => x.label);
            if (chartAuditDaily) chartAuditDaily.destroy();
            chartAuditDaily = new Chart(document.getElementById('chartAuditDaily').getContext('2d'), {
                type: 'line',
                data: {
                    labels: dailyLabels,
                    datasets: [
                        {
                            label: 'INSERT',
                            data: (res.daily_trend || []).map(x => x.insert),
                            borderColor: '#16a34a',
                            backgroundColor: 'rgba(22, 163, 74, 0.12)',
                            fill: true,
                            tension: 0.25,
                            borderWidth: 2,
                        },
                        {
                            label: 'UPDATE',
                            data: (res.daily_trend || []).map(x => x.update),
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(37, 99, 235, 0.10)',
                            fill: true,
                            tension: 0.25,
                            borderWidth: 2,
                        },
                        {
                            label: 'DELETE',
                            data: (res.daily_trend || []).map(x => x.delete),
                            borderColor: '#dc2626',
                            backgroundColor: 'rgba(220, 38, 38, 0.12)',
                            fill: true,
                            tension: 0.25,
                            borderWidth: 2,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'top' } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });

            // 2. Doughnut Proporsi Aksi
            const kpi = res.kpi || {};
            if (chartAuditAction) chartAuditAction.destroy();
            chartAuditAction = new Chart(document.getElementById('chartAuditAction').getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['INSERT', 'UPDATE', 'DELETE'],
                    datasets: [{
                        data: [kpi.insert || 0, kpi.update || 0, kpi.delete || 0],
                        backgroundColor: ['#16a34a', '#2563eb', '#dc2626'],
                        borderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } }
                }
            });

            // 3. Top 10 Modul
            const mods = res.top_modules || [];
            if (chartAuditModules) chartAuditModules.destroy();
            chartAuditModules = new Chart(document.getElementById('chartAuditModules').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: mods.map(m => (m.module_name || m.table_name || '-').slice(0, 28)),
                    datasets: [
                        { label: 'INSERT', data: mods.map(m => Number(m.insert_count || 0)), backgroundColor: '#16a34a' },
                        { label: 'UPDATE', data: mods.map(m => Number(m.update_count || 0)), backgroundColor: '#2563eb' },
                        { label: 'DELETE', data: mods.map(m => Number(m.delete_count || 0)), backgroundColor: '#dc2626' },
                    ]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'top' } },
                    scales: {
                        x: { stacked: true, beginAtZero: true, ticks: { precision: 0 } },
                        y: { stacked: true }
                    }
                }
            });

            // 4. Distribusi Per Jam (00 - 23)
            const hrs = res.hourly_dist || [];
            if (chartAuditHourly) chartAuditHourly.destroy();
            chartAuditHourly = new Chart(document.getElementById('chartAuditHourly').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: hrs.map(h => h.jam),
                    datasets: [
                        {
                            label: 'Total Aktivitas',
                            data: hrs.map(h => h.total),
                            backgroundColor: hrs.map((_, idx) => (idx >= 0 && idx <= 4) ? '#f97316' : '#3b82f6'),
                            borderRadius: 4,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });
        }

        function renderAnomaliesAndUsers(res) {
            const anom = res.anomalies || {};
            const dels = anom.recent_deletes || [];
            const freqs = anom.frequent_edits || [];
            const ips = anom.multi_ip_users || [];
            const nights = anom.after_hours || [];

            $('#bdgAnomDelete').text(dels.length);
            $('#bdgAnomFreq').text(freqs.length);
            $('#bdgAnomIp').text(ips.length);
            $('#bdgAnomNight').text(anom.after_hours_count || nights.length);

            // Tab 1: Recent Deletes
            if (!dels.length) {
                $('#anom-delete').html('<div class="alert alert-success py-2 small mb-0"><i class="bi bi-check-circle me-1"></i>Tidak ada aktivitas DELETE pada periode ini.</div>');
            } else {
                $('#anom-delete').html(`
                    <table class="table table-sm table-hover mb-0" style="font-size: 11.5px;">
                        <thead class="table-light"><tr><th>Waktu</th><th>Modul</th><th>No. Rawat</th><th>Petugas</th><th></th></tr></thead>
                        <tbody>
                            ${dels.map(r => `
                                <tr>
                                    <td class="text-nowrap">${fmtAuditDateTime(r.created_at)}</td>
                                    <td><span class="fw-semibold">${escAudit(r.module || r.table_name)}</span></td>
                                    <td class="font-monospace">${escAudit(r.no_rawat || '-')}</td>
                                    <td>${escAudit(r.username || r.user_id || '-')}</td>
                                    <td class="text-end"><button type="button" class="btn btn-xs btn-outline-danger py-0 px-1.5" onclick="openAuditDiffDetail(${r.id})">Lihat</button></td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                `);
            }

            // Tab 2: Frequent Edits
            if (!freqs.length) {
                $('#anom-freq').html('<div class="alert alert-success py-2 small mb-0"><i class="bi bi-check-circle me-1"></i>Tidak ada rekam medis dengan edit berulang (&ge;3x).</div>');
            } else {
                $('#anom-freq').html(`
                    <table class="table table-sm table-hover mb-0" style="font-size: 11.5px;">
                        <thead class="table-light"><tr><th>No. Rawat</th><th>No. RM</th><th class="text-center">Jml Edit</th><th class="text-center">Editor</th><th></th></tr></thead>
                        <tbody>
                            ${freqs.map(r => `
                                <tr>
                                    <td class="font-monospace fw-semibold">${escAudit(r.no_rawat)}</td>
                                    <td class="font-monospace">${escAudit(r.no_rkm_medis || '-')}</td>
                                    <td class="text-center"><span class="badge bg-warning text-dark">${r.update_count}x</span></td>
                                    <td class="text-center">${r.editor_count} user</td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-xs btn-outline-primary py-0 px-1.5" onclick="openAuditTimelineByNoRawat('${escAudit(r.no_rawat)}')">Timeline</button>
                                    </td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                `);
            }

            // Tab 3: Multi-IP Users
            if (!ips.length) {
                $('#anom-ip').html('<div class="alert alert-success py-2 small mb-0"><i class="bi bi-check-circle me-1"></i>Tidak ditemukan akun multi-IP pada periode ini.</div>');
            } else {
                $('#anom-ip').html(`
                    <table class="table table-sm table-hover mb-0" style="font-size: 11.5px;">
                        <thead class="table-light"><tr><th>Petugas</th><th class="text-center">Jml IP</th><th>Daftar IP</th><th></th></tr></thead>
                        <tbody>
                            ${ips.map(r => `
                                <tr>
                                    <td><strong>${escAudit(r.username || r.user_id)}</strong><br><small class="text-muted">${escAudit(r.user_id)}</small></td>
                                    <td class="text-center"><span class="badge bg-info text-dark">${r.ip_count} IP</span></td>
                                    <td class="font-monospace small">${escAudit(r.ip_list)}</td>
                                    <td class="text-end"><button type="button" class="btn btn-xs btn-outline-secondary py-0 px-1.5" onclick="filterByQuickUser('${escAudit(r.user_id)}')">Filter</button></td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                `);
            }

            // Tab 4: After Hours (00:00 - 04:59)
            if (!nights.length) {
                $('#anom-night').html('<div class="alert alert-success py-2 small mb-0"><i class="bi bi-check-circle me-1"></i>Tidak ada aktivitas dini hari (00:00–04:59).</div>');
            } else {
                $('#anom-night').html(`
                    <table class="table table-sm table-hover mb-0" style="font-size: 11.5px;">
                        <thead class="table-light"><tr><th>Waktu</th><th>Aksi</th><th>Modul</th><th>Petugas</th><th></th></tr></thead>
                        <tbody>
                            ${nights.map(r => `
                                <tr>
                                    <td class="text-nowrap">${fmtAuditDateTime(r.created_at)}</td>
                                    <td>${actionBadgeHtml(r.audit_action)}</td>
                                    <td>${escAudit(r.module || r.table_name)}</td>
                                    <td>${escAudit(r.username || r.user_id || '-')}</td>
                                    <td class="text-end"><button type="button" class="btn btn-xs btn-outline-secondary py-0 px-1.5" onclick="openAuditDiffDetail(${r.id})">Lihat</button></td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                `);
            }

            // Top 10 Users
            const users = res.top_users || [];
            if (!users.length) {
                $('#tbodyTopUsers').html('<tr><td colspan="5" class="text-center text-muted py-3">Tidak ada data aktivitas.</td></tr>');
            } else {
                $('#tbodyTopUsers').html(users.map(u => `
                    <tr style="cursor: pointer;" onclick="filterByQuickUser('${escAudit(u.user_id === '-' ? '' : u.user_id)}')" title="Klik untuk filter log user ini">
                        <td>
                            <div class="fw-semibold text-dark">${escAudit(u.username)}</div>
                            <div class="text-muted" style="font-size: 10.5px;">${escAudit(u.user_id)}</div>
                        </td>
                        <td class="text-center text-success fw-semibold">${Number(u.insert_count || 0)}</td>
                        <td class="text-center text-primary fw-semibold">${Number(u.update_count || 0)}</td>
                        <td class="text-center text-danger fw-semibold">${Number(u.delete_count || 0)}</td>
                        <td class="text-end fw-bold">${Number(u.total || 0)}</td>
                    </tr>
                `).join(''));
            }
        }

        function loadAuditAnalytics() {
            $.get("{{ route('audit-log.analytics') }}", getAuditFilterParams()).done(function(res) {
                const kpi = res.kpi || {};
                const total = Number(kpi.total || 0);
                const pct = (v) => total > 0 ? `${((v / total) * 100).toFixed(1)}% dari total` : '0%';

                $('#kpi_total').text(total.toLocaleString('id-ID'));
                const delta = Number(kpi.delta_pct || 0);
                const deltaIcon = delta >= 0 ? 'bi-arrow-up-short text-success' : 'bi-arrow-down-short text-danger';
                $('#kpi_delta').html(`<i class="bi ${deltaIcon}"></i>${Math.abs(delta)}% vs periode lalu (${Number(kpi.prev_total || 0).toLocaleString('id-ID')})`);

                $('#kpi_insert').text(Number(kpi.insert || 0).toLocaleString('id-ID'));
                $('#kpi_insert_pct').text(pct(kpi.insert || 0));

                $('#kpi_update').text(Number(kpi.update || 0).toLocaleString('id-ID'));
                $('#kpi_update_pct').text(pct(kpi.update || 0));

                $('#kpi_delete').text(Number(kpi.delete || 0).toLocaleString('id-ID'));
                $('#kpi_delete_pct').text(pct(kpi.delete || 0));

                $('#kpi_users').text(`${Number(kpi.unique_users || 0)} User`);
                $('#kpi_ips_patients').text(`${Number(kpi.unique_ips || 0)} IP • ${Number(kpi.unique_patients || 0)} Rawat`);

                $('#lblTrendRange').text(`${res.range?.start || '-'} s/d ${res.range?.end || '-'}`);

                renderAuditCharts(res);
                renderAnomaliesAndUsers(res);
            });
        }

        function initAuditExplorerTable() {
            if (tbAuditExplorer) {
                tbAuditExplorer.ajax.reload();
                return;
            }
            tbAuditExplorer = $('#tbAuditExplorer').DataTable({
                processing: true,
                serverSide: true,
                ordering: false,
                pageLength: 25,
                ajax: {
                    url: "{{ route('audit-log.table') }}",
                    data: function(d) {
                        Object.assign(d, getAuditFilterParams());
                    }
                },
                columns: [
                    {
                        data: 'created_at',
                        render: (d) => `<span class="text-nowrap font-monospace" style="font-size: 11.5px;">${fmtAuditDateTime(d)}</span>`
                    },
                    {
                        data: 'audit_action',
                        className: 'text-center',
                        render: (d) => actionBadgeHtml(d)
                    },
                    {
                        data: 'module',
                        render: (d, t, row) => `
                            <div class="fw-semibold text-dark">${escAudit(d || row.table_name || '-')}</div>
                            <div class="text-muted" style="font-size: 10.5px;">${escAudit(row.table_name || '-')}</div>
                        `
                    },
                    {
                        data: 'no_rawat',
                        render: (d, t, row) => `
                            <div class="font-monospace fw-semibold">${escAudit(d || '-')}</div>
                            ${row.no_rkm_medis ? `<div class="text-muted font-monospace" style="font-size: 10.5px;">RM: ${escAudit(row.no_rkm_medis)}</div>` : ''}
                        `
                    },
                    {
                        data: 'username',
                        render: (d, t, row) => `
                            <div class="fw-semibold">${escAudit(d || '-')}</div>
                            <div class="text-muted" style="font-size: 10.5px;">${escAudit(row.user_id || '-')}</div>
                        `
                    },
                    {
                        data: 'ip_address',
                        render: (d) => `<span class="font-monospace small">${escAudit(d || '-')}</span>`
                    },
                    {
                        data: 'details_count',
                        className: 'text-center',
                        render: (d) => `<span class="badge bg-light text-dark border">${Number(d || 0)}</span>`
                    },
                    {
                        data: 'id',
                        className: 'text-center text-nowrap',
                        render: (id, t, row) => `
                            <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2" style="font-size: 11px;" onclick="openAuditDiffDetail(${id})">
                                <i class="bi bi-file-diff"></i> Diff
                            </button>
                            ${row.no_rawat ? `
                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 ms-1" style="font-size: 11px;" onclick="openAuditTimelineByNoRawat('${escAudit(row.no_rawat)}')" title="Lihat seluruh timeline audit pasien ini">
                                <i class="bi bi-clock-history"></i>
                            </button>` : ''}
                        `
                    }
                ]
            });
        }

        function openAuditDiffDetail(id) {
            $('#diffLogId').text(id);
            $('#diffLogBody').html('<div class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Memuat detail perubahan...</div>');
            $('#modalAuditDiffDetail').modal('show');

            $.get(`{{ url('/audit-log/detail') }}/${id}`).done(function(log) {
                const details = Array.isArray(log.details) ? log.details : [];
                let diffRows = '';
                if (!details.length) {
                    diffRows = `<tr><td colspan="3" class="text-center text-muted py-3">Tidak ada rincian field perubahan (biasanya aksi INSERT baru).</td></tr>`;
                } else {
                    diffRows = details.map(d => `
                        <tr>
                            <td class="fw-semibold font-monospace" style="width: 24%; font-size: 11.5px;">${escAudit(d.field_name)}</td>
                            <td style="width: 38%;"><div class="audit-diff-old">${escAudit(d.old_value ?? '—')}</div></td>
                            <td style="width: 38%;"><div class="audit-diff-new">${escAudit(d.new_value ?? '—')}</div></td>
                        </tr>
                    `).join('');
                }

                $('#diffLogBody').html(`
                    <div class="row g-2 mb-3 small">
                        <div class="col-md-6">
                            <div class="p-2 border rounded bg-light">
                                <div><strong>Waktu:</strong> ${fmtAuditDateTime(log.created_at)}</div>
                                <div><strong>Aksi:</strong> ${actionBadgeHtml(log.audit_action)}</div>
                                <div><strong>Modul / Tabel:</strong> ${escAudit(log.module)} (<code>${escAudit(log.table_name)}</code>)</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-2 border rounded bg-light">
                                <div><strong>Petugas:</strong> ${escAudit(log.username || '-')} (${escAudit(log.user_id || '-')})</div>
                                <div><strong>No. Rawat / RM:</strong> ${escAudit(log.no_rawat || '-')} / ${escAudit(log.no_rkm_medis || '-')}</div>
                                <div><strong>IP Address:</strong> <code>${escAudit(log.ip_address || '-')}</code></div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-2 border rounded bg-white text-muted" style="font-size: 11px; word-break: break-all;">
                                <strong>URL:</strong> ${escAudit(log.url || '-')}
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Field</th>
                                    <th class="text-danger">Nilai Sebelum (Old)</th>
                                    <th class="text-success">Nilai Sesudah (New)</th>
                                </tr>
                            </thead>
                            <tbody>${diffRows}</tbody>
                        </table>
                    </div>
                `);
            }).fail(function() {
                $('#diffLogBody').html('<div class="alert alert-danger mb-0">Gagal memuat detail audit log.</div>');
            });
        }

        function openAuditTimelineByNoRawat(noRawat) {
            if (!noRawat || typeof showAuditLog !== 'function') return;
            showAuditLog({ no_rawat: noRawat }, { no_rawat: noRawat, title: 'Seluruh Riwayat Audit Pasien' });
        }

        function exportAuditCsv() {
            const params = new URLSearchParams(getAuditFilterParams()).toString();
            window.open(`{{ route('audit-log.export') }}?${params}`, '_blank');
        }

        function refreshAuditDashboard() {
            loadAuditAnalytics();
            initAuditExplorerTable();
        }

        $(document).ready(function() {
            refreshAuditDashboard();

            $('#audit_filter_keyword').on('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    refreshAuditDashboard();
                }
            });
            $('#audit_filter_module, #audit_filter_action, #audit_filter_user, #audit_tgl_awal, #audit_tgl_akhir').on('change', function() {
                refreshAuditDashboard();
            });
        });
    </script>
@endpush
