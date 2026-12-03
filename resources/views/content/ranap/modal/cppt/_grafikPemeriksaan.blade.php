<style>
    .ttv-sheet-card {
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        background: #ffffff;
        overflow: hidden;
    }

    .ttv-sheet-header {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .ttv-chart-scroll {
        overflow-x: auto;
        padding: 12px 14px 6px 14px;
        background: #ffffff;
    }

    .ttv-chart-inner {
        position: relative;
        height: 360px;
        min-width: 100%;
    }

    .ttv-table-wrap {
        overflow-x: auto;
        border-top: 2px solid #cbd5e1;
        background: #ffffff;
    }

    .ttv-grid-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        margin-bottom: 0;
    }

    .ttv-grid-table th,
    .ttv-grid-table td {
        border: 1px solid #cbd5e1;
        padding: 5px 8px;
        text-align: center;
        vertical-align: middle;
        white-space: nowrap;
    }

    .ttv-grid-table .ttv-sticky-col {
        position: sticky;
        left: 0;
        z-index: 3;
        text-align: left;
        font-weight: 700;
        background: #f1f5f9;
        color: #1e293b;
        min-width: 148px;
        box-shadow: 2px 0 4px rgba(15, 23, 42, 0.06);
    }

    .ttv-grid-table thead .ttv-sticky-col {
        z-index: 4;
        background: #e2e8f0;
    }

    .ttv-date-even {
        background: #eff6ff !important;
        color: #1e3a8a;
        font-weight: 700;
    }

    .ttv-date-odd {
        background: #f8fafc !important;
        color: #0f172a;
        font-weight: 700;
    }

    .ttv-time-cell {
        background: #ffffff;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-weight: 600;
        color: #334155;
        font-size: 11.5px;
    }

    .ttv-cell-missing {
        background: #fef9c3 !important;
        color: #854d0e !important;
        font-weight: 600;
    }

    .ttv-cell-alert {
        background: #fee2e2 !important;
        color: #b91c1c !important;
        font-weight: 700;
    }

    .ttv-cell-suhu {
        color: #1d4ed8;
        font-weight: 700;
    }

    .ttv-cell-nadi {
        color: #dc2626;
        font-weight: 700;
    }
</style>

<div class="ttv-sheet-card">
    <div class="ttv-sheet-header">
        <div class="d-flex align-items-center flex-wrap gap-2">
            <h6 class="mb-0 fw-bold text-dark" style="font-size: 14px; letter-spacing: 0.3px;">
                <i class="bi bi-activity text-primary me-1"></i>GRAFIK TANDA VITAL
            </h6>
            <span class="badge rounded-pill text-bg-danger" style="font-size: 11px;">
                <i class="bi bi-circle-fill me-1" style="font-size: 7px;"></i>Nadi (N): 40–180 x/mnt
            </span>
            <span class="badge rounded-pill text-bg-primary" style="font-size: 11px;">
                <i class="bi bi-circle-fill me-1" style="font-size: 7px;"></i>Suhu (S): 35–42 °C
            </span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="javascript:void(0)" target="_blank" id="btnCetakGrafikTtv"
                class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1 fw-semibold"
                onclick="return cetakGrafikTtv();" style="font-size: 12px"
                title="Cetak Grafik Tanda Vital (PDF)">
                <i class="bi bi-printer"></i>Cetak Tanda Vital
            </a>
            <button type="button" class="btn btn-success btn-sm btn-tambah-grafik-harin" onclick="modalGrafikHarian()"
                style="font-size: 12px"><i class="bi bi-bar-chart-line me-1"></i>Tambah Grafik</button>
        </div>
    </div>

    <div id="grafikTtvWarning" class="px-3 pt-2 d-none"></div>

    <div class="ttv-chart-scroll" id="grafikTtvChartWrap">
        <div class="ttv-chart-inner" id="grafikTtvChartInner">
            <canvas id="grafik-suhu" class="grafikPemeriksaan"></canvas>
        </div>
    </div>

    <div class="ttv-table-wrap" id="tabelGrafikTtvWrap">
        <div class="text-center text-muted py-3 small">Memuat rincian waktu &amp; tanda vital...</div>
    </div>
</div>
@push('script')
    <script>
        var ctx = document.getElementById('grafik-suhu').getContext('2d');
        var grafikPemeriksaan;
        var tableGrafikHarian;
        var currentGrafikTtvNoRawat = '';

        function cetakGrafikTtv() {
            const noRawat = currentGrafikTtvNoRawat || $('#formInfoPasien input[name="no_rawat"]').val() || '';
            if (!noRawat) {
                Swal.fire('Perhatian', 'Nomor rawat pasien tidak ditemukan.', 'warning');
                return false;
            }
            const printUrl = `{{ route('soap.grafik.print') }}?no_rawat=${encodeURIComponent(noRawat)}`;
            window.open(printUrl, '_blank');
            return false;
        }

        function parseTtvNumeric(raw, minValid, maxValid) {
            if (raw === null || raw === undefined) return null;
            const cleaned = String(raw).trim().replace(',', '.').replace(/[^0-9.\-]/g, '');
            if (cleaned === '' || cleaned === '-' || cleaned === '.') return null;
            const num = parseFloat(cleaned);
            if (!Number.isFinite(num) || num <= 0) return null;
            if (typeof minValid === 'number' && num < minValid) return null;
            if (typeof maxValid === 'number' && num > maxValid) return null;
            return num;
        }

        function cleanTtvText(raw) {
            if (raw === null || raw === undefined) return '';
            const s = String(raw).trim();
            if (s === '' || s === '-' || s === '--') return '';
            return s;
        }

        function formatTtvDateShort(tgl) {
            if (!tgl) return '-';
            const p = String(tgl).slice(0, 10).split('-');
            return p.length === 3 ? `${p[2]}-${p[1]}-${p[0]}` : String(tgl);
        }

        function formatTtvDateMini(tgl) {
            if (!tgl) return '-';
            const p = String(tgl).slice(0, 10).split('-');
            return p.length === 3 ? `${p[2]}/${p[1]}` : String(tgl);
        }

        function renderTabelGrafikTtv(rows) {
            const $wrap = $('#tabelGrafikTtvWrap');
            if (!Array.isArray(rows) || rows.length === 0) {
                $wrap.html(`
                    <div class="text-center text-muted py-3 small">
                        <i class="bi bi-calendar-x me-1"></i>Belum ada data pengisian TTV pada tabel waktu &amp; tanggal.
                    </div>
                `);
                return;
            }

            // Kelompokkan kolom berdasarkan tanggal (seperti lembar Grafik Tanda Vital)
            const dateGroups = [];
            rows.forEach((item) => {
                const tglKey = String(item.tgl_perawatan || '-').slice(0, 10);
                const last = dateGroups[dateGroups.length - 1];
                if (last && last.tgl === tglKey) {
                    last.count += 1;
                } else {
                    dateGroups.push({ tgl: tglKey, count: 1 });
                }
            });

            let dateHeaderCells = '';
            dateGroups.forEach((g, idx) => {
                const cls = idx % 2 === 0 ? 'ttv-date-even' : 'ttv-date-odd';
                dateHeaderCells += `<th colspan="${g.count}" class="${cls}">${formatTtvDateShort(g.tgl)}</th>`;
            });

            let jamCells = '';
            let suhuCells = '';
            let nadiCells = '';
            let rrCells = '';
            let tdCells = '';
            let spo2Cells = '';
            let o2Cells = '';
            let gcsCells = '';
            let kesadaranCells = '';
            let petugasCells = '';

            rows.forEach((item) => {
                const jamStr = String(item.jam_rawat || '-').slice(0, 5);
                const suhuNum = parseTtvNumeric(item.suhu_tubuh, 30, 45);
                const nadiNum = parseTtvNumeric(item.nadi, 20, 250);
                const rrTxt = cleanTtvText(item.respirasi);
                const tdTxt = cleanTtvText(item.tensi);
                const spo2Txt = cleanTtvText(item.spo2);
                const o2Txt = cleanTtvText(item.o2);
                const gcsTxt = cleanTtvText(item.gcs);
                const kesTxt = cleanTtvText(item.kesadaran);
                const petTxt = cleanTtvText(item.pegawai?.nama || item.nip);

                const isIncomplete = (suhuNum === null || nadiNum === null);
                const jamWarnIcon = isIncomplete
                    ? ` <i class="bi bi-exclamation-triangle-fill text-warning" title="Data Suhu atau Nadi tidak terisi pada jam ini"></i>`
                    : '';

                jamCells += `<th class="ttv-time-cell" title="Tanggal ${formatTtvDateShort(item.tgl_perawatan)} Jam ${item.jam_rawat || '-'}">${jamStr}${jamWarnIcon}</th>`;

                if (suhuNum === null) {
                    suhuCells += `<td class="ttv-cell-missing" title="Tidak ada data Suhu">-</td>`;
                } else {
                    const isSuhuAlert = (suhuNum >= 38 || suhuNum < 36);
                    suhuCells += `<td class="${isSuhuAlert ? 'ttv-cell-alert' : 'ttv-cell-suhu'}">${suhuNum}</td>`;
                }

                if (nadiNum === null) {
                    nadiCells += `<td class="ttv-cell-missing" title="Tidak ada data Nadi">-</td>`;
                } else {
                    const isNadiAlert = (nadiNum > 120 || nadiNum < 50);
                    nadiCells += `<td class="${isNadiAlert ? 'ttv-cell-alert' : 'ttv-cell-nadi'}">${nadiNum}</td>`;
                }

                rrCells += `<td>${rrTxt || '<span class="text-muted">-</span>'}</td>`;
                tdCells += `<td>${tdTxt || '<span class="text-muted">-</span>'}</td>`;
                spo2Cells += `<td>${spo2Txt ? spo2Txt + '%' : '<span class="text-muted">-</span>'}</td>`;
                o2Cells += `<td>${o2Txt || '<span class="text-muted">-</span>'}</td>`;
                gcsCells += `<td>${gcsTxt || '<span class="text-muted">-</span>'}</td>`;
                kesadaranCells += `<td style="font-size: 11px;">${kesTxt || '<span class="text-muted">-</span>'}</td>`;
                petugasCells += `<td style="font-size: 11px;" class="text-muted" title="${$('<div>').text(petTxt || '-').html()}">${petTxt ? (petTxt.length > 14 ? $('<div>').text(petTxt.slice(0, 14) + '...').html() : $('<div>').text(petTxt).html()) : '-'}</td>`;
            });

            $wrap.html(`
                <table class="ttv-grid-table">
                    <thead>
                        <tr>
                            <th class="ttv-sticky-col"><i class="bi bi-calendar3 me-1 text-primary"></i>Tanggal</th>
                            ${dateHeaderCells}
                        </tr>
                        <tr>
                            <th class="ttv-sticky-col"><i class="bi bi-clock me-1 text-secondary"></i>Waktu / Jam</th>
                            ${jamCells}
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th class="ttv-sticky-col text-primary">Suhu (°C)</th>
                            ${suhuCells}
                        </tr>
                        <tr>
                            <th class="ttv-sticky-col text-danger">Nadi (x/mnt)</th>
                            ${nadiCells}
                        </tr>
                        <tr>
                            <th class="ttv-sticky-col">Pernapasan (x/mnt)</th>
                            ${rrCells}
                        </tr>
                        <tr>
                            <th class="ttv-sticky-col">Tekanan Darah</th>
                            ${tdCells}
                        </tr>
                        <tr>
                            <th class="ttv-sticky-col">SpO₂ (%)</th>
                            ${spo2Cells}
                        </tr>
                        <tr>
                            <th class="ttv-sticky-col">O₂ (L/mnt)</th>
                            ${o2Cells}
                        </tr>
                        <tr>
                            <th class="ttv-sticky-col">GCS</th>
                            ${gcsCells}
                        </tr>
                        <tr>
                            <th class="ttv-sticky-col">Kesadaran</th>
                            ${kesadaranCells}
                        </tr>
                        <tr>
                            <th class="ttv-sticky-col text-muted">Petugas</th>
                            ${petugasCells}
                        </tr>
                    </tbody>
                </table>
            `);
        }

        function buildGrafik(no_rawat) {
            currentGrafikTtvNoRawat = no_rawat || '';
            if (typeof grafikPemeriksaan !== 'undefined' && grafikPemeriksaan) {
                grafikPemeriksaan.destroy();
                grafikPemeriksaan = null;
            }
            const $warning = $('#grafikTtvWarning');
            const $chartWrap = $('#grafikTtvChartWrap');
            const $chartInner = $('#grafikTtvChartInner');

            $warning.addClass('d-none').empty();

            $.ajax({
                url: 'soap/chart',
                data: {
                    'no_rawat': no_rawat
                },
                success: function (response) {
                    const rows = Array.isArray(response) ? response : [];

                    // Pastikan urutan kronologis (tanggal & jam naik)
                    rows.sort((a, b) => {
                        const ka = `${a.tgl_perawatan || ''} ${a.jam_rawat || ''}`;
                        const kb = `${b.tgl_perawatan || ''} ${b.jam_rawat || ''}`;
                        return ka.localeCompare(kb);
                    });

                    renderTabelGrafikTtv(rows);

                    const suhuData = rows.map(e => parseTtvNumeric(e.suhu_tubuh, 30, 45));
                    const nadiData = rows.map(e => parseTtvNumeric(e.nadi, 20, 250));
                    const validSuhuCount = suhuData.filter(v => v !== null).length;
                    const validNadiCount = nadiData.filter(v => v !== null).length;
                    const missingCount = rows.filter((_, idx) => suhuData[idx] === null || nadiData[idx] === null).length;

                    if (rows.length === 0 || (validSuhuCount === 0 && validNadiCount === 0)) {
                        $chartWrap.addClass('d-none');
                        $warning.removeClass('d-none').html(`
                            <div class="alert alert-warning d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-exclamation-triangle-fill fs-5 text-warning"></i>
                                    <div>
                                        <strong>Tidak Ada Data TTV (Tanda-Tanda Vital)</strong>
                                        <div class="small text-muted">Belum ada catatan Suhu maupun Nadi yang valid untuk ditampilkan pada grafik pasien ini.</div>
                                    </div>
                                </div>
                            </div>
                        `);
                        return;
                    }

                    $chartWrap.removeClass('d-none');

                    if (missingCount > 0) {
                        $warning.removeClass('d-none').html(`
                            <div class="alert alert-warning py-2 px-3 mb-2 d-flex align-items-center gap-2 small">
                                <i class="bi bi-exclamation-triangle-fill text-warning flex-shrink-0"></i>
                                <span>
                                    Terdapat <strong>${missingCount}</strong> pencatatan dengan data <strong>Suhu / Nadi kosong (tidak ada TTV)</strong>.
                                    Garis grafik tetap dihubungkan otomatis antar titik yang terisi (lihat sel berwarna kuning pada tabel di bawah).
                                </span>
                            </div>
                        `);
                    }

                    // Atur lebar minimum canvas jika jumlah titik banyak agar mudah di-scroll dan tidak bertumpuk
                    const minChartWidth = Math.max(640, rows.length * 64);
                    $chartInner.css('min-width', rows.length > 10 ? `${minChartWidth}px` : '100%');

                    const labels = rows.map(e => `${formatTtvDateMini(e.tgl_perawatan)} ${String(e.jam_rawat || '').slice(0, 5)}`);

                    grafikPemeriksaan = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Suhu Tubuh (°C)',
                                yAxisID: 'yAxis1',
                                data: suhuData,
                                spanGaps: true,
                                backgroundColor: 'rgba(37, 99, 235, 1)',
                                borderColor: 'rgba(37, 99, 235, 1)',
                                pointBackgroundColor: '#ffffff',
                                pointBorderColor: 'rgba(37, 99, 235, 1)',
                                pointBorderWidth: 2.5,
                                pointRadius: 5,
                                pointHoverRadius: 8,
                                borderWidth: 3,
                                tension: 0,
                            }, {
                                label: 'Nadi (x/mnt)',
                                yAxisID: 'yAxis2',
                                data: nadiData,
                                spanGaps: true,
                                backgroundColor: 'rgba(220, 38, 38, 1)',
                                borderColor: 'rgba(220, 38, 38, 1)',
                                pointBackgroundColor: '#ffffff',
                                pointBorderColor: 'rgba(220, 38, 38, 1)',
                                pointBorderWidth: 2.5,
                                pointRadius: 5,
                                pointHoverRadius: 8,
                                borderWidth: 3,
                                tension: 0,
                            }],
                        },
                        options: {
                            maintainAspectRatio: false,
                            responsive: true,
                            interaction: {
                                mode: 'index',
                                intersect: false,
                            },
                            plugins: {
                                legend: {
                                    position: 'top',
                                    align: 'end',
                                    labels: {
                                        usePointStyle: true,
                                        boxWidth: 8,
                                        font: {
                                            size: 12,
                                            weight: '600',
                                        }
                                    }
                                },
                                tooltip: {
                                    callbacks: {
                                        title: function(items) {
                                            if (!items || !items.length) return '';
                                            const row = rows[items[0].dataIndex];
                                            if (!row) return items[0].label;
                                            return `${formatTtvDateShort(row.tgl_perawatan)} — Jam ${String(row.jam_rawat || '-').slice(0, 5)}`;
                                        },
                                        afterBody: function(items) {
                                            if (!items || !items.length) return [];
                                            const row = rows[items[0].dataIndex];
                                            if (!row) return [];
                                            const extra = [];
                                            if (cleanTtvText(row.respirasi)) extra.push(`Pernapasan : ${row.respirasi} x/mnt`);
                                            if (cleanTtvText(row.tensi)) extra.push(`Tekanan Darah : ${row.tensi} mmHg`);
                                            if (cleanTtvText(row.spo2)) extra.push(`SpO₂ : ${row.spo2}%`);
                                            if (cleanTtvText(row.o2)) extra.push(`O₂ : ${row.o2} L/mnt`);
                                            if (cleanTtvText(row.gcs)) extra.push(`GCS : ${row.gcs}`);
                                            if (cleanTtvText(row.kesadaran)) extra.push(`Kesadaran : ${row.kesadaran}`);
                                            if (cleanTtvText(row.pegawai?.nama)) extra.push(`Petugas : ${row.pegawai.nama}`);
                                            return extra;
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    grid: {
                                        color: 'rgba(148, 163, 184, 0.35)',
                                    },
                                    ticks: {
                                        display: true,
                                        maxRotation: 45,
                                        minRotation: 0,
                                        font: {
                                            size: 11,
                                            weight: '600',
                                        },
                                        color: '#334155',
                                    }
                                },
                                yAxis2: {
                                    type: 'linear',
                                    position: 'left',
                                    min: 40,
                                    max: 180,
                                    ticks: {
                                        stepSize: 20,
                                        color: '#dc2626',
                                        font: {
                                            size: 11.5,
                                            weight: '700',
                                        }
                                    },
                                    title: {
                                        display: true,
                                        text: 'N (Nadi)',
                                        color: '#dc2626',
                                        font: {
                                            size: 11.5,
                                            weight: '700',
                                        }
                                    },
                                    grid: {
                                        color: 'rgba(148, 163, 184, 0.45)',
                                    }
                                },
                                yAxis1: {
                                    type: 'linear',
                                    position: 'left',
                                    min: 35,
                                    max: 42,
                                    ticks: {
                                        stepSize: 1,
                                        color: '#2563eb',
                                        font: {
                                            size: 11.5,
                                            weight: '700',
                                        }
                                    },
                                    title: {
                                        display: true,
                                        text: 'S (Suhu °C)',
                                        color: '#2563eb',
                                        font: {
                                            size: 11.5,
                                            weight: '700',
                                        }
                                    },
                                    grid: {
                                        drawOnChartArea: false,
                                    }
                                },
                            }
                        }
                    });
                },
                error: function() {
                    $chartWrap.addClass('d-none');
                    $warning.removeClass('d-none').html(`
                        <div class="alert alert-danger py-2 px-3 mb-2 small">
                            <i class="bi bi-x-circle me-1"></i>Gagal memuat data grafik tanda vital.
                        </div>
                    `);
                }
            });
        }

        // Pastikan grafik me-resize sempurna saat tab Grafik dibuka
        $(document).on('shown.bs.tab', '#tab-grafik, button[data-bs-target="#tab-grafik-pane"]', function() {
            if (typeof grafikPemeriksaan !== 'undefined' && grafikPemeriksaan) {
                grafikPemeriksaan.resize();
            }
        });

        function appendDataGrafikHarian(no_rawat) {

            tableGrafikHarian = $("#tableGrafikHarian").dataTable({
                processing: true,
                serverSide: true,
                paging: true,
                lengthChange: true,
                destroy: true,
                lengthMenu: [
                    [7, 10, 25],
                    [7, 10, 25]
                ],
                pageLength: 7,
                stateSave: false,
                searching: false,
                ordering: false,
                info: true,
                autoWidth: false,
                responsive: true,
                ajax: {
                    url: 'soap/grafik/data',
                    type: 'GET',
                    data: function (data) {
                        data.no_rawat = no_rawat;
                    },
                    "language": {
                        "emptyTable": "data grafik harian kosong"
                    }
                },
                columns: [
                    // waktu perawatan, suhu, tensi, nadi, respirasi, spo2, o2, GCS, kesadaran
                    {
                        data: null,
                        render: function (data, type, row) {
                            return data.tgl_perawatan + ' ' + data.jam_rawat;
                        },
                        name: 'tgl_perawatan'
                    },
                    {
                        data: 'suhu_tubuh',
                        name: 'suhu_tubuh'
                    },
                    {
                        data: 'tensi',
                        name: 'tensi'
                    },
                    {
                        data: 'nadi',
                        name: 'nadi'
                    },
                    {
                        data: 'respirasi',
                        name: 'respirasi'
                    },
                    {
                        data: 'spo2',
                        name: 'spo2'
                    },
                    {
                        data: 'o2',
                        name: 'o2'
                    },
                    {
                        data: 'gcs',
                        name: 'gcs'
                    },
                    {
                        data: 'kesadaran',
                        name: 'kesadaran'
                    },
                    {
                        data: null,
                        render: function (data, type, row) {
                            var htmlButton = `<button type="button" class="btn btn-sm btn-danger btn-hapus-grafik-harian" onClick="deleteGrafikHarian('` + data.no_rawat + `','` + data.tgl_perawatan + `','` + data.jam_rawat + `')"><i class="bi bi-trash"></i></button>`;
                            htmlButton += `<button type="button" class="btn btn-sm btn-warning btn-edit-grafik-harian" onClick="editGrafikHarian('` + data.no_rawat + `','` + data.tgl_perawatan + `','` + data.jam_rawat + `','` + data.suhu_tubuh + `','` + data.tensi + `','` + data.nadi + `','` + data.respirasi + `','` + data.spo2 + `','` + data.o2 + `','` + data.gcs + `','` + data.kesadaran + `')"><i class="bi bi-pencil-square"></i></button>`;

                            return htmlButton;
                        },
                        name: 'aksi'
                    }
                ],
            });
        }

        $('#modalSoapRanap').on('hidden.bs.modal', function () {
            $('#ubah_soap').empty();
            $('#suhu').val("-");
            $('#tinggi').val("-");
            $('#berat').val("-");
            $('#tensi').val("-");
            $('#respirasi').val("-");
            $('#nadi').val("-");
            $('#spo2').val("-");
            $('#gcs').val("-");
            $('#alergi').val("-");
            $('#asesmen').val("-");
            $('#plan').val("-");
            $('#instruksi').val("-");
            $('#evaluasi').val("-");
            $('#subjek').val("-");
            $('#objek').val("-");
            $('#btn-reset').css('display', 'none');
            $('#btn-ubah').css('display', 'none');
            $('#table-ews tbody').empty();
            $('.td-jam').remove();
            $('.td-tanggal').remove();
        });


        // modal tambah grafik harian
        function modalGrafikHarian(no_rawat, nm_pasien) {
            $('#modalGrafikHarian').modal('toggle');

            // set data to modal
            $('#formSaveGrafikHarian input[name="no_rawat"]').val(no_rawat);
            $('#formSaveGrafikHarian input[name="nm_pasien"]').val(nm_pasien);
        }

        // form tambah grafik harian submit
        $('#formSaveGrafikHarian').on('submit', function (e) {
            e.preventDefault();

            var kd_dokter = $('#formSaveGrafikHarian #kdDokter').data('kd-dokter');
            var spesialis = $('#formSaveGrafikHarian #spesialisDokter').data('spesialis');
            var nm_pasien = $('#formSaveGrafikHarian #nmPasien').data('nm-pasien');

            var suhu_tubuh = $('#formSaveGrafikHarian input[name="suhu_tubuh"]').val();
            var no_rawat = $('#formSaveGrafikHarian input[name="no_rawat"]').val();

            $.ajax({
                url: '/erm/soap/grafik/store',
                data: {
                    "_token": "{{ csrf_token() }}",
                    'no_rawat': $('#formSaveGrafikHarian input[name="no_rawat"]').val(),
                    'suhu_tubuh': $('#formSaveGrafikHarian input[name="suhu_tubuh"]').val(),
                    'tensi': $('#formSaveGrafikHarian input[name="tensi"]').val(),
                    'nadi': $('#formSaveGrafikHarian input[name="nadi"]').val(),
                    'respirasi': $('#formSaveGrafikHarian input[name="respirasi"]').val(),
                    'spo2': $('#formSaveGrafikHarian input[name="spo2"]').val(),
                    'o2': $('#formSaveGrafikHarian input[name="o2"]').val(),
                    'gcs': $('#formSaveGrafikHarian input[name="gcs"]').val(),
                    'kesadaran': $('#formSaveGrafikHarian select[name="kesadaran"]').val(),
                    'action': $('#formSaveGrafikHarian input[name="action"]').val(),
                    'tgl_perawatan': $('#formSaveGrafikHarian input[name="tgl_perawatan"]').val(),
                    'jam_rawat': $('#formSaveGrafikHarian input[name="jam_rawat"]').val(),
                },
                type: 'POST',
                beforeSend: function () {
                    swal.fire({
                        title: 'Sedang mengirim data',
                        text: 'Mohon Tunggu',
                        showConfirmButton: false,
                        didOpen: () => {
                            swal.showLoading();
                        }
                    })
                },
                success: function (response) {
                    if (response.success) {
                        if (suhu_tubuh.includes(',')) {
                            suhu_tubuh = suhu_tubuh.replace(',', '.')
                        }
                        if (spesialis.toLowerCase().includes('anak')) {
                            if (suhu_tubuh < 35.5 || suhu_tubuh > 39.5) {
                                notifSend(
                                    kd_dokter,
                                    'Notifikasi Kondisi Pasien',
                                    'Suhu tubuh ' + suhu_tubuh + '°, pasien atas nama : ' + nm_pasien,
                                    no_rawat,
                                    'Ranap',
                                    'detail'
                                );
                            }
                        } else {
                            if (suhu_tubuh < 36 || suhu_tubuh > 38) {
                                notifSend(
                                    kd_dokter,
                                    'Notifikasi Kondisi Pasien',
                                    'Suhu tubuh ' + suhu_tubuh + '°, pasien atas nama : ' + nm_pasien,
                                    no_rawat,
                                    'Ranap',
                                    'detail'
                                );
                            }
                        }

                        $('#modalGrafikHarian').modal('toggle');
                        if (typeof grafikPemeriksaan !== 'undefined' && grafikPemeriksaan) {
                            grafikPemeriksaan.destroy();
                        }

                        swal.fire({
                            title: 'Berhasil',
                            text: response.message,
                            icon: 'success',
                            showConfirmButton: false,
                            timer: 1500
                        });

                        $("#tableGrafikHarian").DataTable().destroy();

                        buildGrafik(response.no_rawat);
                        appendDataGrafikHarian(response.no_rawat);
                        clearFormGrafikHarian();
                    }

                },
                error: function (request, status, error) {
                    alertErrorAjax(request)
                }
            })
        });

        $('#modalGrafikHarian').on('hidden.bs.modal', function () {
            clearFormGrafikHarian();

            $('#formSaveGrafikHarian input[name="action"]').remove();
            $('#formSaveGrafikHarian input[name="tgl_perawatan"]').remove();
            $('#formSaveGrafikHarian input[name="jam_rawat"]').remove();

            // reset data-*
            $('#formSaveGrafikHarian #kdDokter').attr('data-kd-dokter', '');
            $('#formSaveGrafikHarian #spesialisSpesialis').attr('data-spesialis', '');
        });

        function deleteGrafikHarian(no_rawat, tgl_perawatan, jam_rawat) {
            swal.fire({
                title: 'Apakah anda yakin?',
                text: "Data grafik harian akan dihapus",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: 'soap/grafik/delete',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            'no_rawat': no_rawat,
                            'tgl_perawatan': tgl_perawatan,
                            'jam_rawat': jam_rawat
                        },
                        type: 'DELETE',
                        beforeSend: function () {
                            $("#tableGrafikHarian").DataTable().destroy();
                            swal.fire({
                                title: 'Sedang menghapus data',
                                text: 'Mohon Tunggu',
                                showConfirmButton: false,
                                didOpen: () => {
                                    swal.showLoading();
                                }
                            })
                        },
                        success: function (response) {
                            if (response.success) {
                                if (typeof tableGrafikHarian !== 'undefined' && tableGrafikHarian && typeof tableGrafikHarian.fnDestroy === 'function') {
                                    tableGrafikHarian.fnDestroy();
                                }
                                if (typeof grafikPemeriksaan !== 'undefined' && grafikPemeriksaan) {
                                    grafikPemeriksaan.destroy();
                                    grafikPemeriksaan = null;
                                }
                                swal.fire({
                                    title: 'Berhasil',
                                    text: response.message,
                                    icon: 'success',
                                    showConfirmButton: false,
                                    timer: 1500
                                });
                                $("#tableGrafikHarian").DataTable().destroy();
                                buildGrafik(no_rawat);
                                appendDataGrafikHarian(no_rawat);
                                clearFormGrafikHarian();
                            } else {
                                console.log(response);
                            }
                        },
                        error: function (request, status, error) {
                            console.log(request.responseText);
                        }
                    });
                }
            });
        }

        function editGrafikHarian(no_rawat, tgl_perawatan, jam_rawat, suhu_tubuh, tensi, nadi, respirasi, spo2, o2, gcs, kesadaran) {
            $('#formSaveGrafikHarian input[name="suhu_tubuh"]').val(suhu_tubuh);
            $('#formSaveGrafikHarian input[name="tensi"]').val(tensi);
            $('#formSaveGrafikHarian input[name="nadi"]').val(nadi);
            $('#formSaveGrafikHarian input[name="respirasi"]').val(respirasi);
            $('#formSaveGrafikHarian input[name="spo2"]').val(spo2);
            $('#formSaveGrafikHarian input[name="o2"]').val(o2);
            $('#formSaveGrafikHarian input[name="gcs"]').val(gcs);
            $('#formSaveGrafikHarian select[name="kesadaran"]').val(kesadaran);

            var htmlEdit = `<input type="hidden" name="action" value="update">
                                    <input type="hidden" name="tgl_perawatan" value="${tgl_perawatan}">
                                    <input type="hidden" name="jam_rawat" value="${jam_rawat}">`;

            // clear hidden input
            $('#formSaveGrafikHarian input[name="action"]').remove();
            $('#formSaveGrafikHarian input[name="tgl_perawatan"]').remove();
            $('#formSaveGrafikHarian input[name="jam_rawat"]').remove();

            $('#formSaveGrafikHarian').append(htmlEdit);
        }

        function clearFormGrafikHarian() {
            $('#formSaveGrafikHarian input[name="suhu_tubuh"]').val('-');
            $('#formSaveGrafikHarian input[name="tensi"]').val('-');
            $('#formSaveGrafikHarian input[name="nadi"]').val('-');
            $('#formSaveGrafikHarian input[name="respirasi"]').val('-');
            $('#formSaveGrafikHarian input[name="spo2"]').val('-');
            $('#formSaveGrafikHarian input[name="o2"]').val('-');
            $('#formSaveGrafikHarian input[name="gcs"]').val('-');
        }
    </script>
@endpush