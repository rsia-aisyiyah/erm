@push('style')
    <style>
        #modalNotifikasiValidasiKeluarIcu .modal-header,
        #modalDetailValidasiKeluarIcu .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        #modalNotifikasiValidasiKeluarIcu .modal-header .btn-close,
        #modalDetailValidasiKeluarIcu .modal-header .btn-close {
            margin: 0 !important;
            padding: 0 !important;
            width: 28px;
            height: 28px;
            min-width: 28px;
            border-radius: 6px;
            background-color: rgba(255, 255, 255, 0.16);
            background-size: 11px 11px;
            opacity: 0.92;
            filter: invert(1) grayscale(100%) brightness(200%);
            flex-shrink: 0;
        }
    </style>
@endpush

{{-- MODAL 1: DAFTAR NOTIFIKASI VALIDASI KRITERIA KELUAR ICU / PICU / NICU UNTUK DOKTER --}}
<div class="modal fade" id="modalNotifikasiValidasiKeluarIcu" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="height: 90vh;">
            <div class="modal-header text-white flex-shrink-0"
                style="background: linear-gradient(135deg, #065f46 0%, #0d9488 100%);">
                <div class="min-w-0">
                    <h6 class="modal-title mb-0 fw-bold">
                        <i class="bi bi-box-arrow-right me-2"></i>
                        Notifikasi Validasi Checklist Pasien Keluar ICU / PICU / NICU (RM 4Q1 / 4Q2 / 4Q3)
                    </h6>
                    <small class="text-white-50 d-block" style="font-size: 11px;">
                        Daftar pengajuan pasien keluar ICU, PICU, dan NICU yang memerlukan telaah &amp; validasi Dokter
                        PJ / DPJP
                    </small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    title="Tutup"></button>
            </div>

            <div class="modal-body bg-light overflow-auto p-3">
                <div class="row g-3" id="kki_notif_container">
                    <div class="col-12 text-center py-5 text-muted">
                        <div class="spinner-border text-success mb-2" role="status"></div>
                        <br>
                        Memuat data notifikasi keluar ICU / PICU / NICU...
                    </div>
                </div>
            </div>

            <div class="modal-footer flex-wrap justify-content-between flex-shrink-0 bg-white">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <div class="d-flex align-items-center">
                        <label class="me-2 small text-muted mb-0" for="kki_fil_unit_notif">Unit</label>
                        <select id="kki_fil_unit_notif" class="form-select form-select-sm">
                            <option value="ALL" selected>Semua Unit (ICU / PICU / NICU)</option>
                            <option value="ICU">ICU (RM 4Q1)</option>
                            <option value="PICU">PICU (RM 4Q2)</option>
                            <option value="NICU">NICU (RM 4Q3)</option>
                        </select>
                    </div>
                    <div class="d-flex align-items-center">
                        <label class="me-2 small text-muted mb-0" for="kki_fil_bulan_notif">Bulan</label>
                        <input type="month" id="kki_fil_bulan_notif" class="form-control form-control-sm"
                            value="{{ date('Y-m') }}">
                    </div>
                    <div class="d-flex align-items-center">
                        <label class="me-2 small text-muted mb-0" for="kki_fil_status_notif">Status</label>
                        <select id="kki_fil_status_notif" class="form-select form-select-sm">
                            <option value="belum" selected>Belum divalidasi</option>
                            <option value="semua">Semua</option>
                            <option value="sudah">Sudah divalidasi</option>
                        </select>
                    </div>
                    <button type="button" class="btn btn-success btn-sm fw-semibold"
                        onclick="kkiLoadNotifikasiDokter()">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                </div>

                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL 2: DETAIL KRITERIA KELUAR ICU / PICU / NICU & FORM VALIDASI DOKTER --}}
<div class="modal fade" id="modalDetailValidasiKeluarIcu" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header text-white" id="kki_val_modal_hdr"
                style="background: linear-gradient(135deg, #0f172a 0%, #047857 100%);">
                <h6 class="modal-title fw-bold mb-0" id="kki_val_modal_title">
                    <i class="bi bi-clipboard2-check-fill me-2"></i>
                    Detail Checklist Pasien Keluar ICU &amp; Validasi Dokter (RM 4Q1)
                </h6>
                <div class="d-flex align-items-center gap-2 ms-auto">
                    @if (\App\Models\RsiaErmMenu::canAccessAudit(session()->get('pegawai')))
                        <button type="button" class="btn btn-outline-light btn-sm fw-semibold"
                            onclick="kkiBukaAuditDariNotif()" title="Riwayat Audit Perubahan Data">
                            <i class="bi bi-shield-check me-1"></i> Log Audit
                        </button>
                    @endif
                    <button type="button" class="btn btn-light btn-sm fw-bold text-dark" id="kki_val_btn_cetak"
                        onclick="kkiCetakDariNotif()">
                        <i class="bi bi-printer-fill me-1 text-primary"></i> <span id="kki_val_btn_cetak_lbl">Cetak RM
                            4Q1</span>
                    </button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        title="Tutup"></button>
                </div>
            </div>

            <div class="modal-body bg-light p-3">
                <input type="hidden" id="kki_val_record_id" value="">
                <input type="hidden" id="kki_val_record_unit" value="ICU">

                <!-- Ringkasan Pasien & Pengajuan -->
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100 border-start border-success border-4">
                            <div class="card-body p-2.5">
                                <div class="small fw-bold text-success text-uppercase mb-1" style="font-size:10.5px;">
                                    <i class="bi bi-person-vcard me-1"></i> Identitas Pasien
                                </div>
                                <h6 class="fw-bold text-dark mb-1" id="kki_val_nm_pasien">-</h6>
                                <div class="row g-1 small" style="font-size:11.5px;">
                                    <div class="col-6 text-muted">No. RM: <strong class="text-dark font-monospace"
                                            id="kki_val_no_rm">-</strong></div>
                                    <div class="col-6 text-muted">No. Rawat: <strong class="text-dark font-monospace"
                                            id="kki_val_no_rawat">-</strong></div>
                                    <div class="col-6 text-muted">Usia / JK: <strong class="text-dark"
                                            id="kki_val_usia_jk">-</strong></div>
                                    <div class="col-6 text-muted">Ruang Asal: <strong class="text-dark"
                                            id="kki_val_ruang_asal">-</strong></div>
                                    <div class="col-12 text-muted">Alamat: <strong class="text-dark fw-normal"
                                            id="kki_val_alamat">-</strong></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100 border-start border-primary border-4">
                            <div class="card-body p-2.5">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="small fw-bold text-primary text-uppercase" id="kki_val_ringkasan_lbl"
                                        style="font-size:10.5px;">
                                        <i class="bi bi-info-circle me-1"></i> Ringkasan Pengajuan Keluar ICU
                                    </span>
                                    <span id="kki_val_status_badge"></span>
                                </div>
                                <div class="small mb-1" style="font-size:11.5px;">
                                    <span class="text-muted">Waktu Pengajuan:</span>
                                    <strong class="text-dark font-monospace" id="kki_val_waktu_aju">-</strong>
                                </div>
                                <div class="small mb-1" style="font-size:11.5px;">
                                    <span class="text-muted">PPA Pembuat Form:</span>
                                    <strong class="text-dark" id="kki_val_ppa">-</strong>
                                </div>
                                <div class="small mb-1" style="font-size:11.5px;">
                                    <span class="text-muted">Kesimpulan:</span>
                                    <strong class="text-success" id="kki_val_kesimpulan">-</strong>
                                </div>
                                <div class="small" style="font-size:11.5px;">
                                    <span class="text-muted">Dipindahkan ke Ruang:</span>
                                    <strong class="text-primary" id="kki_val_ruang_tujuan">-</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Diagnosis Medis & Keterangan -->
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white py-1.5 px-3 fw-bold small text-dark">
                                <i class="bi bi-clipboard2-pulse text-primary me-1"></i> Diagnosis Medis
                            </div>
                            <div class="card-body p-2.5 small" id="kki_val_diagnosis" style="white-space:pre-line;">-
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white py-1.5 px-3 fw-bold small text-dark">
                                <i class="bi bi-chat-left-text text-warning me-1"></i> Keterangan Tambahan
                            </div>
                            <div class="card-body p-2.5 small" id="kki_val_keterangan" style="white-space:pre-line;">
                                -</div>
                        </div>
                    </div>
                </div>

                <!-- Daftar Kriteria yang Dipilih -->
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-white py-2 px-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold small text-dark" id="kki_val_kriteria_hdr">
                            <i class="bi bi-ui-checks text-success me-1"></i> Kriteria Keluar yang Terpenuhi / Dipilih
                        </span>
                        <span class="badge bg-success rounded-pill" id="kki_val_jml_kriteria">0 Kriteria</span>
                    </div>
                    <div class="card-body p-3" id="kki_val_kriteria_list">
                        <div class="text-muted small">Memuat kriteria...</div>
                    </div>
                </div>

                <!-- Panel Validasi Dokter -->
                <div class="card border-0 shadow-sm">
                    <div
                        class="card-header bg-success bg-opacity-10 border-bottom py-2 px-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold small text-success" id="kki_val_panel_hdr">
                            <i class="bi bi-patch-check-fill me-1"></i> Validasi &amp; Persetujuan Dokter PJ / DPJP
                        </span>
                    </div>
                    <div class="card-body p-3">
                        <div id="kki_val_box_sudah" class="d-none">
                            <div class="alert alert-success border-success mb-0 d-flex align-items-start gap-3">
                                <i class="bi bi-check-circle-fill fs-3 text-success"></i>
                                <div class="flex-grow-1 small">
                                    <div class="fw-bold text-success mb-1" id="kki_val_verified_title">Checklist
                                        Pasien Keluar Telah Divalidasi Dokter</div>
                                    <div>
                                        Dokter Validator: <strong id="kki_val_verified_nama">-</strong>
                                        &bull; Waktu: <strong class="font-monospace"
                                            id="kki_val_verified_waktu">-</strong>
                                    </div>
                                    <div class="mt-1 text-muted">
                                        Catatan Dokter: <strong class="text-dark"
                                            id="kki_val_verified_catatan">-</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="kki_val_box_form">
                            <div class="mb-2">
                                <label class="form-label small fw-bold mb-1" for="kki_val_input_catatan">
                                    Catatan / Instruksi Dokter <span class="text-muted fw-normal">(Opsional)</span>
                                </label>
                                <textarea id="kki_val_input_catatan" rows="3" class="form-control form-control-sm"
                                    placeholder="Tuliskan catatan atau arahan medis perpindahan pasien keluar ruang intensif..."></textarea>
                            </div>
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <small class="text-muted">
                                    <i class="bi bi-shield-lock text-success me-1"></i>
                                    Validasi dicatat atas nama
                                    <strong>{{ session()->get('pegawai')->nama ?? '-' }}</strong> dan terekam di Audit
                                    Log.
                                </small>
                                <button type="button" class="btn btn-success btn-sm fw-bold px-4 shadow-sm"
                                    id="kki_val_btn_submit" onclick="kkiSubmitValidasiDokter()">
                                    <i class="bi bi-check2-circle me-1"></i> <span
                                        id="kki_val_btn_submit_lbl">Validasi &amp; Setujui Keluar</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer py-2 px-3 bg-white justify-content-between">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Notifikasi
                </button>
                <span class="small text-muted">
                    Dokter Login: <strong class="text-dark">{{ session()->get('pegawai')->nama ?? '-' }}</strong>
                </span>
            </div>
        </div>
    </div>
</div>

@push('script')
    <script>
        (function(window, $) {
            'use strict';

            const KKI_UNIT_META = {
                ICU: {
                    label: 'ICU',
                    rm: 'RM 4Q1',
                    badgeCls: 'bg-success text-white',
                    headerBg: 'linear-gradient(135deg, #0f172a 0%, #047857 100%)',
                    notifUrl: "{{ route('kriteria-keluar-icu.notifikasi-dokter') }}",
                    validasiUrl: "{{ route('kriteria-keluar-icu.validasi-dokter', ['id' => '__ID__']) }}",
                    printUrl: "{{ route('kriteria-keluar-icu.print') }}",
                    auditTables: ['rsia_kriteria_keluar_icu', 'rsia_kriteria_keluar_icu_detail'],
                },
                PICU: {
                    label: 'PICU',
                    rm: 'RM 4Q2',
                    badgeCls: 'bg-info text-dark',
                    headerBg: 'linear-gradient(135deg, #0c4a6e 0%, #0284c7 100%)',
                    notifUrl: "{{ route('kriteria-keluar-picu.notifikasi-dokter') }}",
                    validasiUrl: "{{ route('kriteria-keluar-picu.validasi-dokter', ['id' => '__ID__']) }}",
                    printUrl: "{{ route('kriteria-keluar-picu.print') }}",
                    auditTables: ['rsia_kriteria_keluar_picu', 'rsia_kriteria_keluar_picu_detail'],
                },
                NICU: {
                    label: 'NICU',
                    rm: 'RM 4Q3',
                    badgeCls: 'bg-warning text-dark',
                    headerBg: 'linear-gradient(135deg, #78350f 0%, #d97706 100%)',
                    notifUrl: "{{ route('kriteria-keluar-nicu.notifikasi-dokter') }}",
                    validasiUrl: "{{ route('kriteria-keluar-nicu.validasi-dokter', ['id' => '__ID__']) }}",
                    printUrl: "{{ route('kriteria-keluar-nicu.print') }}",
                    auditTables: ['rsia_kriteria_keluar_nicu', 'rsia_kriteria_keluar_nicu_detail'],
                },
            };

            let kkiNotifItems = [];

            function kkiNotifEsc(str) {
                return String(str || '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function kkiNotifFmtDate(ymd) {
                if (!ymd || String(ymd).startsWith('0000')) return '-';
                const p = String(ymd).slice(0, 10).split('-');
                return p.length === 3 ? `${p[2]}-${p[1]}-${p[0]}` : ymd;
            }

            function kkiUpdateAlertCount(cnt) {
                const n = parseInt(cnt, 10) || 0;
                $('#textCountValidasiKeluarIcu').text(n);
                if (n <= 0) {
                    $('#alertValidasiKeluarIcu').fadeOut(250);
                }
            }

            function kkiLoadNotifikasiDokter() {
                const $box = $('#kki_notif_container');
                $box.html(`
                    <div class="col-12 text-center py-5 text-muted">
                        <div class="spinner-border text-success mb-2" role="status"></div>
                        <br>Memuat data notifikasi keluar ICU / PICU / NICU...
                    </div>
                `);

                const selectedUnit = $('#kki_fil_unit_notif').val() || 'ALL';
                const params = {
                    bulan: $('#kki_fil_bulan_notif').val(),
                    status: $('#kki_fil_status_notif').val(),
                };
                const targetUnits = selectedUnit === 'ALL' ? ['ICU', 'PICU', 'NICU'] : [selectedUnit];

                const reqs = targetUnits.map(function(u) {
                    return $.get(KKI_UNIT_META[u].notifUrl, params)
                        .then(function(res) {
                            return {
                                unit: u,
                                res: res
                            };
                        }, function() {
                            return {
                                unit: u,
                                res: {
                                    data: [],
                                    unvalidated_count: null
                                }
                            };
                        });
                });

                $.when.apply($, reqs).done(function() {
                    const results = reqs.length === 1 ? [arguments[0]] : Array.prototype.slice.call(arguments);
                    let merged = [];
                    let latestCount = null;

                    results.forEach(function(entry) {
                        if (!entry || !entry.res) return;
                        if (entry.res.unvalidated_count !== null && entry.res.unvalidated_count !==
                            undefined) {
                            latestCount = entry.res.unvalidated_count;
                        }
                        const list = Array.isArray(entry.res.data) ? entry.res.data : [];
                        list.forEach(function(it) {
                            merged.push(Object.assign({}, it, {
                                _unit: entry.unit
                            }));
                        });
                    });

                    merged.sort(function(a, b) {
                        const dtA = `${a.tanggal || ''} ${a.jam || ''}`;
                        const dtB = `${b.tanggal || ''} ${b.jam || ''}`;
                        if (dtA !== dtB) return dtB.localeCompare(dtA);
                        return (b.id || 0) - (a.id || 0);
                    });

                    kkiNotifItems = merged;
                    if (latestCount !== null) {
                        kkiUpdateAlertCount(latestCount);
                    }

                    $box.empty();
                    if (kkiNotifItems.length === 0) {
                        $box.html(`
                            <div class="col-12 text-center py-5 text-muted">
                                <i class="bi bi-check-circle fs-1 text-success opacity-50 d-block mb-2"></i>
                                <div class="fw-semibold">Tidak ada Checklist Pasien Keluar ICU / PICU / NICU pada filter ini.</div>
                            </div>
                        `);
                        return;
                    }

                    kkiNotifItems.forEach(function(item) {
                        const unit = item._unit || 'ICU';
                        const meta = KKI_UNIT_META[unit] || KKI_UNIT_META.ICU;
                        const pasien = item.reg_periksa?.pasien || {};
                        const nmPasien = pasien.nm_pasien || '-';
                        const noRm = item.reg_periksa?.no_rkm_medis || '-';
                        const kamar = item.reg_periksa?.kamar_inap?.[0]?.kamar?.bangsal?.nm_bangsal ||
                            meta.label;
                        const tgl = kkiNotifFmtDate(item.tanggal);
                        const jam = item.jam ? String(item.jam).slice(0, 5) : '';
                        const ppa = item.nm_petugas || item.petugas?.nama || item.nip_petugas || '-';
                        const jmlKriteria = Array.isArray(item.details) ? item.details.length : (Array
                            .isArray(item.kriteria_dipilih) ? item.kriteria_dipilih.length : 0);
                        const isVal = item.status_validasi_dokter === 'Telah Divalidasi Dokter';
                        const badge = isVal ?
                            '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Tervalidasi</span>' :
                            '<span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>Menunggu Validasi</span>';

                        $box.append(`
                            <div class="col-md-6">
                                <div class="card border-0 shadow-sm h-100 border-start ${isVal ? 'border-success' : 'border-warning'} border-4">
                                    <div class="card-body p-3 d-flex flex-column justify-content-between">
                                        <div>
                                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                                <div>
                                                    <div class="d-flex align-items-center gap-1 flex-wrap mb-0.5">
                                                        <span class="badge ${meta.badgeCls}" style="font-size:10px;">${meta.label} (${meta.rm})</span>
                                                        <h6 class="fw-bold text-dark mb-0">${kkiNotifEsc(nmPasien)}</h6>
                                                    </div>
                                                    <small class="text-muted font-monospace">RM: ${kkiNotifEsc(noRm)} &bull; ${kkiNotifEsc(item.no_rawat)}</small>
                                                </div>
                                                ${badge}
                                            </div>
                                            <div class="small text-muted mb-1" style="font-size:11.5px;">
                                                <i class="bi bi-calendar-event me-1"></i>${kkiNotifEsc(tgl)} ${kkiNotifEsc(jam)} WIB
                                                &bull; Ruang: <strong class="text-dark">${kkiNotifEsc(kamar)}</strong>
                                                &bull; <span class="badge bg-success-subtle text-success border">${jmlKriteria} Kriteria</span>
                                            </div>
                                            <div class="small mb-1" style="font-size:11.5px;">
                                                <span class="text-muted">Diagnosis:</span>
                                                <strong class="text-dark">${kkiNotifEsc(item.diagnosis_medis || '-')}</strong>
                                            </div>
                                            <div class="small mb-2" style="font-size:11.5px;">
                                                <span class="text-muted">Pindah ke:</span>
                                                <strong class="text-primary">${kkiNotifEsc(item.dipindahkan_ke_ruang || '-')}</strong>
                                                &bull; <span class="text-muted">PPA:</span> ${kkiNotifEsc(ppa)}
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                                            <button type="button" class="btn btn-sm ${isVal ? 'btn-outline-success' : 'btn-success'} fw-semibold"
                                                onclick="kkiBukaDetailValidasi(${item.id}, '${unit}')">
                                                <i class="bi bi-clipboard2-check me-1"></i>
                                                ${isVal ? 'Lihat Detail' : 'Telaah & Validasi'}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `);
                    });
                });
            }

            function showModalNotifikasiKeluarIcu() {
                $('#modalNotifikasiValidasiKeluarIcu').modal('show');
                kkiLoadNotifikasiDokter();
            }

            function kkiBukaDetailValidasi(id, unit) {
                const u = unit || 'ICU';
                const item = kkiNotifItems.find(x => String(x.id) === String(id) && (x._unit || 'ICU') === u);
                if (!item) return;

                const meta = KKI_UNIT_META[u] || KKI_UNIT_META.ICU;
                const pasien = item.reg_periksa?.pasien || {};
                const kamar = item.reg_periksa?.kamar_inap?.[0]?.kamar?.bangsal?.nm_bangsal || meta.label;
                const tgl = kkiNotifFmtDate(item.tanggal);
                const jam = item.jam ? String(item.jam).slice(0, 5) : '';
                const isVal = item.status_validasi_dokter === 'Telah Divalidasi Dokter';

                $('#kki_val_record_id').val(item.id);
                $('#kki_val_record_unit').val(u);
                $('#kki_val_modal_hdr').css('background', meta.headerBg);
                $('#kki_val_modal_title').html(
                    `<i class="bi bi-clipboard2-check-fill me-2"></i>Detail Checklist Pasien Keluar ${meta.label} &amp; Validasi Dokter (${meta.rm})`
                    );
                $('#kki_val_btn_cetak_lbl').text(`Cetak ${meta.rm}`);
                $('#kki_val_ringkasan_lbl').html(
                    `<i class="bi bi-info-circle me-1"></i> Ringkasan Pengajuan Keluar ${meta.label}`);
                $('#kki_val_kriteria_hdr').html(
                    `<i class="bi bi-ui-checks text-success me-1"></i> Kriteria Keluar ${meta.label} yang Terpenuhi / Dipilih`
                    );
                $('#kki_val_panel_hdr').html(
                    `<i class="bi bi-patch-check-fill me-1"></i> Validasi &amp; Persetujuan Dokter PJ ${meta.label} / DPJP`
                    );
                $('#kki_val_verified_title').text(`Checklist Pasien Keluar ${meta.label} Telah Divalidasi Dokter`);
                $('#kki_val_btn_submit_lbl').text(`Validasi & Setujui Keluar ${meta.label}`);

                $('#kki_val_nm_pasien').text(pasien.nm_pasien || '-');
                $('#kki_val_no_rm').text(item.reg_periksa?.no_rkm_medis || '-');
                $('#kki_val_no_rawat').text(item.no_rawat || '-');
                $('#kki_val_usia_jk').text(`${item.usia_saat_keluar || '-'} / ${pasien.jk || '-'}`);
                $('#kki_val_ruang_asal').text(kamar);
                $('#kki_val_alamat').text(pasien.alamat || '-');

                $('#kki_val_waktu_aju').text(`${tgl} ${jam} WIB`);
                $('#kki_val_ppa').text(item.nm_petugas || item.petugas?.nama || item.nip_petugas || '-');
                $('#kki_val_kesimpulan').text(item.kesimpulan || `Pasien dapat dipindahkan dari ${meta.label}`);
                $('#kki_val_ruang_tujuan').text(item.dipindahkan_ke_ruang || '-');
                $('#kki_val_status_badge').html(
                    isVal ?
                    '<span class="badge bg-success">Telah Divalidasi Dokter</span>' :
                    '<span class="badge bg-warning text-dark">Belum Divalidasi</span>'
                );

                $('#kki_val_diagnosis').text(item.diagnosis_medis || '-');
                $('#kki_val_keterangan').text(item.keterangan || '-');

                const details = Array.isArray(item.details) ? item.details : [];
                $('#kki_val_jml_kriteria').text(`${details.length} Kriteria`);

                const grouped = {};
                details.forEach(function(d) {
                    const grp = d.kelompok || 'LAIN-LAIN';
                    if (!grouped[grp]) grouped[grp] = [];
                    let text = d.uraian_kriteria || d.kode_kriteria;
                    if (d.kode_kriteria === 'kl_lainnya' && item.kondisi_lain_teks) {
                        text += ': ' + item.kondisi_lain_teks;
                    }
                    grouped[grp].push(text);
                });

                const $kList = $('#kki_val_kriteria_list');
                $kList.empty();
                if (details.length === 0) {
                    $kList.html('<div class="text-muted small fst-italic">Belum ada kriteria tercatat.</div>');
                } else {
                    let html = '<div class="row g-2">';
                    Object.keys(grouped).forEach(function(grp) {
                        html += `
                            <div class="col-md-6">
                                <div class="p-2 rounded-2 border bg-light h-100">
                                    <div class="fw-bold small text-success mb-1">${kkiNotifEsc(grp.replace(/_/g, ' '))}</div>
                                    <ul class="mb-0 ps-3 small">
                                        ${grouped[grp].map(t => `<li>${kkiNotifEsc(t)}</li>`).join('')}
                                    </ul>
                                </div>
                            </div>
                        `;
                    });
                    html += '</div>';
                    $kList.html(html);
                }

                if (isVal) {
                    $('#kki_val_box_sudah').removeClass('d-none');
                    $('#kki_val_box_form').addClass('d-none');
                    $('#kki_val_verified_nama').text(item.nm_dokter_validasi || item.dokter_validasi?.nm_dokter || '-');
                    $('#kki_val_verified_waktu').text(item.waktu_validasi_dokter || '-');
                    $('#kki_val_verified_catatan').text(item.catatan_validasi_dokter || '-');
                } else {
                    $('#kki_val_box_sudah').addClass('d-none');
                    $('#kki_val_box_form').removeClass('d-none');
                    $('#kki_val_input_catatan').val('');
                }

                $('#modalDetailValidasiKeluarIcu').modal('show');
            }

            function kkiSubmitValidasiDokter() {
                const id = $('#kki_val_record_id').val();
                const unit = $('#kki_val_record_unit').val() || 'ICU';
                const meta = KKI_UNIT_META[unit] || KKI_UNIT_META.ICU;
                if (!id) return;

                const $btn = $('#kki_val_btn_submit');
                $btn.prop('disabled', true);

                const url = meta.validasiUrl.replace('__ID__', encodeURIComponent(id));
                $.post(url, {
                    _token: "{{ csrf_token() }}",
                    catatan_validasi_dokter: $('#kki_val_input_catatan').val(),
                }).done(function(res) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Tervalidasi!',
                        text: res.message ||
                            `Checklist Pasien Keluar ${meta.label} berhasil divalidasi.`,
                        timer: 1800,
                        showConfirmButton: false,
                    });
                    kkiUpdateAlertCount(res?.unvalidated_count ?? 0);
                    $('#modalDetailValidasiKeluarIcu').modal('hide');
                    kkiLoadNotifikasiDokter();
                }).fail(function(xhr) {
                    Swal.fire('Gagal Validasi', xhr.responseJSON?.message ||
                        `Gagal memvalidasi checklist keluar ${meta.label}.`, 'error');
                }).always(function() {
                    $btn.prop('disabled', false);
                });
            }

            function kkiCetakDariNotif() {
                const id = $('#kki_val_record_id').val();
                const unit = $('#kki_val_record_unit').val() || 'ICU';
                const meta = KKI_UNIT_META[unit] || KKI_UNIT_META.ICU;
                if (!id) return;
                window.open(meta.printUrl + '?id=' + encodeURIComponent(id), '_blank');
            }

            function kkiBukaAuditDariNotif() {
                if (typeof window.ERM_CAN_ACCESS_AUDIT !== 'undefined' && !window.ERM_CAN_ACCESS_AUDIT) {
                    Swal.fire('Akses Ditolak', 'Anda tidak memiliki hak akses untuk melihat Audit Log.', 'warning');
                    return;
                }
                const noRawat = $('#kki_val_no_rawat').text().trim();
                const unit = $('#kki_val_record_unit').val() || 'ICU';
                const meta = KKI_UNIT_META[unit] || KKI_UNIT_META.ICU;
                if (!noRawat || noRawat === '-') return;
                if (typeof window.showAuditLog === 'function') {
                    window.showAuditLog({
                        no_rawat: noRawat,
                        table: meta.auditTables,
                    }, {
                        no_rawat: noRawat,
                        title: `Log Audit Checklist Pasien Keluar ${meta.label} (${meta.rm})`,
                    });
                } else {
                    Swal.fire('Info', 'Buka Audit Log dari halaman Rawat Inap atau menu Dashboard Audit Log.', 'info');
                }
            }

            window.showModalNotifikasiKeluarIcu = showModalNotifikasiKeluarIcu;
            window.kkiLoadNotifikasiDokter = kkiLoadNotifikasiDokter;
            window.kkiBukaDetailValidasi = kkiBukaDetailValidasi;
            window.kkiSubmitValidasiDokter = kkiSubmitValidasiDokter;
            window.kkiCetakDariNotif = kkiCetakDariNotif;
            window.kkiBukaAuditDariNotif = kkiBukaAuditDariNotif;
        })(window, jQuery);
    </script>
@endpush
