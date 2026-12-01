@push('style')
    <style>
        #modalNotifikasiTransfusiDpjp .modal-header,
        #modalDetailKonfirmasiTransfusiDpjp .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        #modalNotifikasiTransfusiDpjp .modal-header .btn-close,
        #modalDetailKonfirmasiTransfusiDpjp .modal-header .btn-close {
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
            transition: all 0.15s ease-in-out;
        }

        #modalNotifikasiTransfusiDpjp .modal-header .btn-close:hover,
        #modalDetailKonfirmasiTransfusiDpjp .modal-header .btn-close:hover {
            opacity: 1;
            background-color: rgba(255, 255, 255, 0.28);
        }

        #modalNotifikasiTransfusiDpjp .modal-header .btn-close:focus,
        #modalDetailKonfirmasiTransfusiDpjp .modal-header .btn-close:focus {
            box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.35);
        }
    </style>
@endpush

{{-- MODAL 1: DAFTAR NOTIFIKASI MONITORING TRANSFUSI DARAH UNTUK DPJP --}}
<div class="modal fade" id="modalNotifikasiTransfusiDpjp" tabindex="-1" aria-labelledby="modalNotifikasiTransfusiDpjpLabel"
    aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="height: 92vh;">
            <div class="modal-header text-white flex-shrink-0 justify-content-between align-items-center" style="background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%);">
                <div class="min-w-0">
                    <h6 class="modal-title mb-0 fw-bold" id="modalNotifikasiTransfusiDpjpLabel">
                        <i class="bi bi-droplet-half me-2"></i>
                        Notifikasi Monitoring Transfusi Darah (Konfirmasi DPJP)
                    </h6>
                    <small class="text-white-50 d-block" style="font-size: 11px;">
                        Daftar pemantauan transfusi darah pasien yang memerlukan telaah dan validasi Dokter DPJP
                    </small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" title="Tutup"></button>
            </div>

            <div class="modal-body bg-light overflow-auto p-3">
                <div class="row g-3" id="containerNotifikasiTransfusiDpjp">
                    <div class="col-12 text-center py-5 text-muted">
                        <div class="spinner-border text-danger mb-2" role="status"></div>
                        <br>
                        Memuat data notifikasi transfusi darah...
                    </div>
                </div>
            </div>

            <div class="modal-footer flex-wrap justify-content-between flex-shrink-0 bg-white">
                <div class="d-flex flex-wrap align-items-center gap-2" id="filterTransfusiDpjp">
                    <div class="d-flex align-items-center">
                        <label class="me-2 small text-muted mb-0">Bulan</label>
                        <input type="month" id="fil_bulan_transfusi_dpjp" class="form-control form-control-sm"
                            value="{{ date('Y-m') }}">
                    </div>
                    <div class="d-flex align-items-center">
                        <label class="me-2 small text-muted mb-0">Status</label>
                        <select id="fil_status_transfusi_dpjp" class="form-select form-select-sm">
                            <option value="belum" selected>Belum dikonfirmasi</option>
                            <option value="semua">Semua</option>
                            <option value="sudah">Sudah dikonfirmasi</option>
                        </select>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" id="btnFilterTransfusiDpjp">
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

{{-- MODAL 2: DETAIL MONITORING TRANSFUSI DARAH & FORM VALIDASI KONFIRMASI DPJP --}}
<div class="modal fade" id="modalDetailKonfirmasiTransfusiDpjp" tabindex="-1" aria-labelledby="modalDetailKonfirmasiTransfusiDpjpLabel"
    aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header text-white justify-content-between align-items-center" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                <div>
                    <h6 class="modal-title fw-bold mb-0" id="modalDetailKonfirmasiTransfusiDpjpLabel">
                        <i class="bi bi-clipboard2-pulse-fill me-2"></i>
                        Detail Monitoring Transfusi Darah &amp; Konfirmasi DPJP [RM.60]
                    </h6>
                </div>
                <div class="d-flex align-items-center gap-2 ms-auto flex-shrink-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" title="Tutup"></button>
                </div>
            </div>

            <div class="modal-body bg-light p-3">
                <input type="hidden" id="dpjp_detail_kantong_id">
                <input type="hidden" id="dpjp_detail_no_rawat">

                <!-- 1. Identitas Pasien & Ringkasan Kantong -->
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100 border-start border-primary border-4">
                            <div class="card-body p-2.5">
                                <div class="small fw-bold text-primary text-uppercase mb-1.5" style="font-size: 10.5px; letter-spacing: 0.4px;">
                                    <i class="bi bi-person-vcard me-1"></i> Identitas Pasien
                                </div>
                                <h6 class="fw-bold text-dark mb-1" id="dpjp_detail_nm_pasien">-</h6>
                                <div class="row g-1 small" style="font-size: 11.5px;">
                                    <div class="col-6 text-muted">No. RM: <strong class="text-dark font-monospace" id="dpjp_detail_no_rm">-</strong></div>
                                    <div class="col-6 text-muted">No. Rawat: <strong class="text-dark font-monospace" id="dpjp_detail_no_rawat_txt">-</strong></div>
                                    <div class="col-6 text-muted">Tgl Lahir / JK: <strong class="text-dark" id="dpjp_detail_tgl_jk">-</strong></div>
                                    <div class="col-6 text-muted">Gol. Darah Pasien: <span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-bold" id="dpjp_detail_gol_pasien">-</span></div>
                                    <div class="col-6 text-muted">Ruang / Kamar: <strong class="text-dark" id="dpjp_detail_kamar">-</strong></div>
                                    <div class="col-6 text-muted">Diagnosa Awal: <strong class="text-dark" id="dpjp_detail_diagnosa">-</strong></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100 border-start border-danger border-4">
                            <div class="card-body p-2.5">
                                <div class="d-flex justify-content-between align-items-center mb-1.5">
                                    <span class="small fw-bold text-danger text-uppercase" style="font-size: 10.5px; letter-spacing: 0.4px;">
                                        <i class="bi bi-droplet-fill me-1"></i> Informasi Kantong Darah
                                    </span>
                                    <span id="dpjp_detail_status_kantong_badge"></span>
                                </div>
                                <div class="d-flex align-items-center gap-2 mb-1.5 flex-wrap">
                                    <span class="badge bg-danger" id="dpjp_detail_transfusi_ke">Transfusi Ke-1</span>
                                    <span class="fw-bold font-monospace text-dark fs-6" id="dpjp_detail_no_kantong">-</span>
                                    <span class="badge bg-light text-dark border" id="dpjp_detail_jenis_darah">-</span>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle" id="dpjp_detail_gol_kantong">-</span>
                                </div>
                                <div class="row g-1 small" style="font-size: 11.5px;">
                                    <div class="col-6 text-muted">Mulai Transfusi: <strong class="text-dark" id="dpjp_detail_waktu_mulai">-</strong></div>
                                    <div class="col-6 text-muted">Tgl. Kadaluarsa: <strong class="text-dark" id="dpjp_detail_tgl_exp">-</strong></div>
                                    <div class="col-6 text-muted">Penyerahan BDRS: <strong class="text-dark" id="dpjp_detail_waktu_serah">-</strong></div>
                                    <div class="col-6 text-muted">Penerima Darah: <strong class="text-dark" id="dpjp_detail_penerima">-</strong></div>
                                    <div class="col-12 text-muted border-top pt-1 mt-1">
                                        <i class="bi bi-shield-check text-success me-1"></i>
                                        Double Check: <strong class="text-dark" id="dpjp_detail_double_check">-</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alert Reaksi Jika Ada -->
                <div id="dpjp_detail_reaksi_alert_box" class="mb-3" style="display: none;"></div>

                <!-- 2. Tabel Rincian Pemantauan Observasi Berkala (RM.60) -->
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-white py-2 px-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold small text-dark">
                            <i class="bi bi-activity text-danger me-1"></i> Riwayat Pemantauan Observasi Klinis Berkala (RM.60)
                        </span>
                        <span class="badge bg-secondary rounded-pill" id="dpjp_detail_jml_obs">0 Observasi</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped table-sm align-middle mb-0" style="font-size: 11.5px;">
                            <thead class="table-light text-uppercase text-muted" style="font-size: 10.5px;">
                                <tr>
                                    <th class="text-center" style="width: 35px;">No</th>
                                    <th style="width: 130px;">Waktu Monitoring</th>
                                    <th style="width: 140px;">Tahap Observasi</th>
                                    <th style="width: 95px;">Keadaan Umum</th>
                                    <th>Tanda-Tanda Vital</th>
                                    <th style="width: 160px;">Gejala &amp; Reaksi</th>
                                    <th>Evaluasi / Tindakan</th>
                                    <th style="width: 120px;">Perawat</th>
                                </tr>
                            </thead>
                            <tbody id="dpjp_detail_tbody_obs">
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-3">Memuat rincian observasi...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 3. Panel Validasi & Konfirmasi Dokter DPJP -->
                <div class="card border-0 shadow-sm" id="dpjp_detail_panel_konfirmasi">
                    <div class="card-header bg-primary bg-opacity-10 border-bottom py-2 px-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold small text-primary">
                            <i class="bi bi-patch-check-fill me-1"></i> Validasi &amp; Konfirmasi Dokter DPJP
                        </span>
                        <span id="dpjp_detail_badge_konfirmasi"></span>
                    </div>
                    <div class="card-body p-3">
                        <!-- Mode Sudah Dikonfirmasi -->
                        <div id="dpjp_box_sudah_konfirmasi" style="display: none;">
                            <div class="alert alert-success border-success mb-0 d-flex align-items-start gap-3">
                                <i class="bi bi-check-circle-fill fs-3 text-success"></i>
                                <div class="flex-grow-1">
                                    <div class="fw-bold text-success mb-1">Monitoring Transfusi Darah Telah Dikonfirmasi oleh Dokter DPJP</div>
                                    <div class="small text-dark">
                                        Dokter DPJP: <strong id="dpjp_verified_nama">-</strong>
                                        <span class="mx-2">&bull;</span>
                                        Waktu Konfirmasi: <strong class="font-monospace" id="dpjp_verified_waktu">-</strong>
                                    </div>
                                    <div class="small text-muted mt-1">
                                        Catatan / Instruksi Dokter: <strong class="text-dark" id="dpjp_verified_catatan">-</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Mode Belum Dikonfirmasi (Form Konfirmasi DPJP) -->
                        <div id="dpjp_box_form_konfirmasi">
                            <div class="mb-2.5">
                                <label class="form-label small fw-bold mb-1" for="dpjp_input_catatan_dokter">
                                    Catatan / Arahan / Instruksi Dokter DPJP <span class="text-muted fw-normal">(Opsional)</span>
                                </label>
                                <textarea id="dpjp_input_catatan_dokter" rows="3" class="form-control form-control-sm"
                                    placeholder="Tuliskan arahan / catatan medis DPJP (misal: Acc lanjutkan transfusi, evaluasi Hb post transfusi, atau instruksi penanganan reaksi)..."></textarea>
                            </div>
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <small class="text-muted">
                                    <i class="bi bi-shield-lock text-primary me-1"></i>
                                    Konfirmasi ini akan mencatat tanda tangan elektronik (QR Code) atas nama <strong>{{ session()->get('pegawai')->nama ?? '-' }}</strong> secara otomatis.
                                </small>
                                <button type="button" class="btn btn-success btn-sm fw-bold px-4 shadow-sm mt-3" id="btnSubmitKonfirmasiTransfusiDpjp" onclick="submitKonfirmasiTransfusiDpjp()">
                                    <i class="bi bi-check2-circle me-1"></i> Konfirmasi &amp; Validasi Monitoring Transfusi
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
                    DPJP Login: <strong class="text-dark">{{ session()->get('pegawai')->nama ?? '-' }}</strong>
                </span>
            </div>
        </div>
    </div>
</div>

@push('script')
    <script>
        let daftarNotifTransfusiDpjp = [];

        // Multi-modal stacking agar modal detail DPJP selalu berada di atas daftar notifikasi
        $(document).on('show.bs.modal', '#modalDetailKonfirmasiTransfusiDpjp', function() {
            const numOpen = $('.modal.show').not(this).length;
            if (numOpen > 0) {
                const zIndex = 1055 + (numOpen * 20);
                $(this).css('z-index', zIndex);
            }
        });

        $(document).on('shown.bs.modal', '#modalDetailKonfirmasiTransfusiDpjp', function() {
            const numOpen = $('.modal.show').not(this).length;
            if (numOpen > 0) {
                const modalZ = 1055 + (numOpen * 20);
                const backdropZ = modalZ - 5;
                $(this).css('z-index', modalZ);
                const backdrops = $('.modal-backdrop');
                if (backdrops.length > 1) {
                    backdrops.last().css('z-index', backdropZ);
                }
            }
        });

        $(document).on('hidden.bs.modal', '#modalDetailKonfirmasiTransfusiDpjp', function() {
            $(this).css('z-index', '');
            const openModals = $('.modal.show');
            if (openModals.length > 0) {
                $('body').addClass('modal-open');
                const backdrops = $('.modal-backdrop');
                if (backdrops.length > openModals.length) {
                    backdrops.slice(openModals.length).remove();
                }
            } else {
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open').removeAttr('style');
            }
        });

        $(document).on('hidden.bs.modal', '#modalNotifikasiTransfusiDpjp', function() {
            if ($('.modal.show').length === 0) {
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open').removeAttr('style');
            }
        });

        function showModalKonfirmasiTransfusiDpjp() {
            $('#fil_status_transfusi_dpjp').val('belum');
            $('#fil_bulan_transfusi_dpjp').val("{{ date('Y-m') }}");
            $('#modalNotifikasiTransfusiDpjp').modal('show');
            loadNotifikasiTransfusiDpjp('belum', $('#fil_bulan_transfusi_dpjp').val(), false);
        }

        $('#btnFilterTransfusiDpjp').on('click', function() {
            const status = $('#fil_status_transfusi_dpjp').val() || 'belum';
            const bulan = $('#fil_bulan_transfusi_dpjp').val() || '';
            loadNotifikasiTransfusiDpjp(status, bulan, true);
        });

        $('#fil_status_transfusi_dpjp').on('change', function() {
            const status = $(this).val() || 'belum';
            const bulan = $('#fil_bulan_transfusi_dpjp').val() || '';
            loadNotifikasiTransfusiDpjp(status, bulan, status !== 'belum');
        });

        function extractReaksiListTransfusi(obs) {
            const list = [];
            if (!obs) return list;
            if (obs.reaksi_urtikaria == '1') list.push('Urtikaria');
            if (obs.reaksi_demam == '1') list.push('Demam');
            if (obs.reaksi_gatal == '1') list.push('Gatal');
            if (obs.reaksi_takikardi == '1') list.push('Takikardi');
            if (obs.reaksi_nyeri_dada == '1') list.push('Nyeri Dada');
            if (obs.reaksi_nyeri_kepala == '1') list.push('Nyeri Kepala');
            if (obs.reaksi_syok == '1') list.push('Syok (**)');
            if (obs.reaksi_sesak_napas == '1') list.push('Sesak Napas (**)');
            if (obs.reaksi_hematuria == '1') list.push('Hematuria (**)');
            if (obs.gejala_lain && obs.gejala_lain.trim() !== '') list.push(obs.gejala_lain.trim());
            return list;
        }

        function loadNotifikasiTransfusiDpjp(status = 'belum', bulan = '', filterBulan = false) {
            $('#containerNotifikasiTransfusiDpjp').html(`
                <div class="col-12 text-center py-5 text-muted">
                    <div class="spinner-border text-danger mb-2" role="status"></div>
                    <br>Memuat daftar monitoring transfusi darah...
                </div>
            `);

            $.ajax({
                url: "{{ route('transfusi-darah.notifikasi-dpjp') }}",
                type: 'GET',
                data: {
                    status: status,
                    bulan: bulan,
                    filter_bulan: filterBulan ? 1 : 0
                },
                dataType: 'json',
                success: function(res) {
                    const list = res?.data || [];
                    daftarNotifTransfusiDpjp = list;

                    if (list.length === 0) {
                        $('#containerNotifikasiTransfusiDpjp').html(`
                            <div class="col-12 text-center py-5 text-muted">
                                <i class="bi bi-check-circle text-success" style="font-size: 2.5rem;"></i>
                                <h6 class="mt-2 fw-bold text-dark">Tidak Ada Data Monitoring Transfusi</h6>
                                <p class="small mb-0">Tidak ditemukan data monitoring transfusi darah untuk filter yang dipilih.</p>
                            </div>
                        `);
                        return;
                    }

                    let html = '';
                    list.forEach(function(item) {
                        const reg = item.reg_periksa || {};
                        const pasien = reg.pasien || {};
                        const nmPasien = pasien.nm_pasien || 'Tidak Diketahui';
                        const noRm = pasien.no_rkm_medis || '-';
                        const kamar = (reg.kamar_inap && reg.kamar_inap.length > 0)
                            ? (reg.kamar_inap[0]?.kamar?.bangsal?.nm_bangsal || reg.kamar_inap[0]?.kd_kamar || '-')
                            : 'Rawat Inap';
                        const golPasien = (pasien.gol_darah && pasien.gol_darah !== '-') ? pasien.gol_darah : (item.golongan_darah || '-');

                        const details = item.details || [];
                        const isConfirmed = item.status_konfirmasi_dokter === 'Telah Dikonfirmasi Dokter';

                        // Kumpulkan semua reaksi yang muncul di seluruh observasi kantong ini
                        let allReaksi = [];
                        details.forEach(function(obs) {
                            const r = extractReaksiListTransfusi(obs);
                            r.forEach(x => { if (!allReaksi.includes(x)) allReaksi.push(x); });
                        });

                        const tglMulai = item.waktu_transfusi
                            ? (typeof moment === 'function' ? moment(item.waktu_transfusi).format('DD-MM-YYYY HH:mm') : item.waktu_transfusi)
                            : '-';
                        const tglKonfirm = item.waktu_konfirmasi_dokter
                            ? (typeof moment === 'function' ? moment(item.waktu_konfirmasi_dokter).format('DD-MM-YYYY HH:mm') : item.waktu_konfirmasi_dokter)
                            : '-';

                        const p1 = item.petugas1?.nama || item.petugas_1 || '-';
                        const p2 = item.petugas2?.nama || item.petugas_2 || '-';
                        const penerima = item.penerima?.nama || item.penerima_darah || '-';

                        const borderClass = isConfirmed
                            ? 'border-start border-success border-3'
                            : (allReaksi.length > 0 ? 'border-start border-danger border-4 shadow-sm' : 'border-start border-warning border-3 shadow-sm');

                        let statusKantongBadge = '<span class="badge bg-primary">Berjalan</span>';
                        if (item.status === 'Selesai') statusKantongBadge = '<span class="badge bg-success">Selesai</span>';
                        if (item.status === 'Dihentikan Reaksi') statusKantongBadge = '<span class="badge bg-danger">Dihentikan Reaksi</span>';

                        let reaksiSummaryBox = '';
                        if (allReaksi.length > 0) {
                            reaksiSummaryBox = `
                                <div class="p-2 bg-danger-subtle text-danger rounded border border-danger-subtle mb-2">
                                    <small class="fw-bold d-block text-uppercase" style="font-size: 9.5px;">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Ditemukan Reaksi Transfusi:
                                    </small>
                                    <span class="small fw-bold">${allReaksi.join(', ')}</span>
                                </div>
                            `;
                        } else {
                            reaksiSummaryBox = `
                                <div class="p-2 bg-light text-dark rounded border mb-2 d-flex justify-content-between align-items-center">
                                    <small class="text-muted"><i class="bi bi-activity text-primary me-1"></i> Observasi Tercatat:</small>
                                    <span class="badge ${details.length > 0 ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary'}">
                                        ${details.length} Tahap (${details.length > 0 ? 'Aman / Tanpa Reaksi' : 'Belum Observasi'})
                                    </span>
                                </div>
                            `;
                        }

                        const badgeKonfirmasi = isConfirmed
                            ? `<span class="badge bg-success-subtle text-success border border-success rounded-pill px-2"><i class="bi bi-check-circle-fill me-1"></i>Terkonfirmasi (${tglKonfirm})</span>`
                            : `<span class="badge bg-danger text-white rounded-pill px-2"><i class="bi bi-bell-fill me-1"></i>MENUNGGU KONFIRMASI DPJP</span>`;

                        const btnAksi = isConfirmed
                            ? `<button type="button" class="btn btn-outline-success btn-sm w-100 fw-semibold" onclick="bukaDetailKonfirmasiTransfusiDpjp(${item.id})">
                                   <i class="bi bi-eye me-1"></i> Lihat Detail Monitoring
                               </button>`
                            : `<button type="button" class="btn btn-danger btn-sm w-100 fw-bold shadow-sm" onclick="bukaDetailKonfirmasiTransfusiDpjp(${item.id})">
                                   <i class="bi bi-clipboard2-check me-1"></i> Detail &amp; Konfirmasi DPJP
                               </button>`;

                        const iconJk = (typeof setIconGender === 'function')
                            ? setIconGender(pasien.jk)
                            : (pasien.jk === 'L' ? '<i class="bi bi-gender-male text-primary"></i>' : '<i class="bi bi-gender-female text-danger"></i>');

                        html += `
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border-0 ${borderClass}">
                                    <div class="card-header bg-white pb-1 d-flex justify-content-between align-items-start border-0">
                                        <div class="d-flex flex-column">
                                            <small class="text-muted fw-semibold font-monospace" style="font-size: 10px;">NO. RAWAT: ${item.no_rawat}</small>
                                            <h6 class="text-primary mb-0 fw-bold mt-0.5">${iconJk} ${nmPasien} <span class="text-muted fw-normal small">(${noRm})</span></h6>
                                        </div>
                                        <span class="badge bg-secondary-subtle text-dark border small">${kamar}</span>
                                    </div>
                                    <div class="card-body py-2">
                                        <div class="d-flex align-items-center gap-1 flex-wrap mb-2">
                                            <span class="badge bg-danger">Ke-${item.transfusi_ke}</span>
                                            <span class="badge bg-light text-danger border font-monospace">#${item.no_kantong}</span>
                                            <span class="badge bg-light text-dark border">${item.jenis_darah}</span>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Gol: ${golPasien} (Rh ${item.rhesus})</span>
                                            ${statusKantongBadge}
                                        </div>

                                        ${reaksiSummaryBox}

                                        <div class="d-flex flex-column gap-1 small" style="font-size: 11.5px;">
                                            <div class="text-muted"><i class="bi bi-clock me-1 text-primary"></i> Mulai Transfusi: <strong class="text-dark">${tglMulai}</strong></div>
                                            <div class="text-muted"><i class="bi bi-person-check me-1 text-info"></i> Penerima: <strong class="text-dark">${penerima}</strong></div>
                                            <div class="text-muted"><i class="bi bi-shield-check me-1 text-success"></i> Double Check: <strong class="text-dark">${p1}</strong> &amp; <strong class="text-dark">${p2}</strong></div>
                                        </div>

                                        <div class="mt-2 pt-2 border-top text-center">
                                            ${badgeKonfirmasi}
                                        </div>
                                    </div>
                                    <div class="card-footer bg-white border-0 pt-0 pb-2.5">
                                        ${btnAksi}
                                    </div>
                                </div>
                            </div>
                        `;
                    });

                    $('#containerNotifikasiTransfusiDpjp').html(html);
                },
                error: function(xhr) {
                    $('#containerNotifikasiTransfusiDpjp').html(`
                        <div class="col-12 text-center text-danger py-5">
                            <i class="bi bi-exclamation-octagon fs-2"></i>
                            <p class="mt-2 small mb-0">${xhr.responseJSON?.message || 'Gagal memuat data notifikasi transfusi darah.'}</p>
                        </div>
                    `);
                }
            });
        }

        function bukaDetailKonfirmasiTransfusiDpjp(kantongId) {
            const item = daftarNotifTransfusiDpjp.find(x => x.id == kantongId);
            if (!item) return;

            const reg = item.reg_periksa || {};
            const pasien = reg.pasien || {};
            const kamarObj = (reg.kamar_inap && reg.kamar_inap.length > 0) ? reg.kamar_inap[0] : null;
            const kamar = kamarObj ? (kamarObj.kamar?.bangsal?.nm_bangsal || kamarObj.kd_kamar || '-') : 'Rawat Inap';
            const diagnosa = kamarObj?.diagnosa_awal || reg.diagnosa_awal || '-';

            const tglLahir = pasien.tgl_lahir
                ? (typeof moment === 'function' ? moment(pasien.tgl_lahir).format('DD-MM-YYYY') : pasien.tgl_lahir)
                : '-';
            const jkLabel = pasien.jk === 'L' ? 'Laki-laki' : (pasien.jk === 'P' ? 'Perempuan' : '-');
            const golPasien = pasien.gol_darah || '-';

            $('#dpjp_detail_kantong_id').val(item.id);


            // Identitas Pasien
            $('#dpjp_detail_nm_pasien').text(pasien.nm_pasien || '-');
            $('#dpjp_detail_no_rm').text(pasien.no_rkm_medis || '-');
            $('#dpjp_detail_no_rawat_txt').text(item.no_rawat || '-');
            $('#dpjp_detail_tgl_jk').text(`${tglLahir} / ${jkLabel}`);
            $('#dpjp_detail_gol_pasien').text(golPasien);
            $('#dpjp_detail_kamar').text(kamar);
            $('#dpjp_detail_diagnosa').text(diagnosa);

            // Info Kantong
            $('#dpjp_detail_transfusi_ke').text(`Transfusi Ke-${item.transfusi_ke}`);
            $('#dpjp_detail_no_kantong').text(`#${item.no_kantong}`);
            $('#dpjp_detail_jenis_darah').text(item.jenis_darah || '-');
            $('#dpjp_detail_gol_kantong').text(`Gol: ${item.golongan_darah || '-'} (Rh ${item.rhesus || '+'})`);

            let stBadge = '<span class="badge bg-primary">Berjalan</span>';
            if (item.status === 'Selesai') stBadge = '<span class="badge bg-success">Selesai</span>';
            if (item.status === 'Dihentikan Reaksi') stBadge = '<span class="badge bg-danger">Dihentikan Reaksi</span>';
            $('#dpjp_detail_status_kantong_badge').html(stBadge);

            $('#dpjp_detail_waktu_mulai').text(item.waktu_transfusi ? moment(item.waktu_transfusi).format('DD-MM-YYYY HH:mm') : '-');
            $('#dpjp_detail_tgl_exp').text(item.tgl_kadaluarsa ? moment(item.tgl_kadaluarsa).format('DD-MM-YYYY') : '-');
            $('#dpjp_detail_waktu_serah').text(item.waktu_penyerahan ? moment(item.waktu_penyerahan).format('DD-MM-YYYY HH:mm') : '-');
            $('#dpjp_detail_penerima').text(item.penerima?.nama || item.penerima_darah || '-');
            $('#dpjp_detail_double_check').text(`${item.petugas1?.nama || item.petugas_1 || '-'} & ${item.petugas2?.nama || item.petugas_2 || '-'}`);

            // Tabel Observasi Berkala
            const details = item.details || [];
            $('#dpjp_detail_jml_obs').text(`${details.length} Observasi`);

            let allReaksi = [];
            let rowsHtml = '';
            if (details.length === 0) {
                rowsHtml = `<tr><td colspan="8" class="text-center text-muted py-3">Belum ada catatan pemantauan observasi berkala untuk kantong darah ini.</td></tr>`;
            } else {
                details.forEach(function(obs, idx) {
                    const tglMon = obs.tgl_monitoring ? moment(obs.tgl_monitoring).format('DD-MM-YYYY HH:mm') : '-';
                    const vitals = [];
                    if (obs.tensi) vitals.push(`<span class="badge bg-light text-dark border me-1">TD: ${obs.tensi}</span>`);
                    if (obs.nadi) vitals.push(`<span class="badge bg-light text-dark border me-1">N: ${obs.nadi}x/m</span>`);
                    if (obs.suhu) vitals.push(`<span class="badge bg-light text-dark border me-1">S: ${obs.suhu}°C</span>`);
                    if (obs.respirasi) vitals.push(`<span class="badge bg-light text-dark border me-1">RR: ${obs.respirasi}x/m</span>`);
                    if (obs.volume_urin) vitals.push(`<span class="badge bg-light text-dark border me-1">Urin: ${obs.volume_urin}ml${obs.warna_urin ? ' (' + obs.warna_urin + ')' : ''}</span>`);

                    const reaksiArr = extractReaksiListTransfusi(obs);
                    reaksiArr.forEach(r => { if (!allReaksi.includes(r)) allReaksi.push(r); });

                    const reaksiHtml = reaksiArr.length > 0
                        ? reaksiArr.map(r => `<span class="badge bg-danger me-1 mb-1">${r}</span>`).join('')
                        : `<span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-check-circle me-1"></i>Aman</span>`;

                    let tahapCls = 'bg-secondary';
                    if (obs.waktu_observasi === 'Sebelum Transfusi') tahapCls = 'bg-info text-dark';
                    else if (obs.waktu_observasi === '15-30 Menit Transfusi') tahapCls = 'bg-primary';
                    else if (obs.waktu_observasi === '2 Jam Transfusi') tahapCls = 'bg-warning text-dark';
                    else if (obs.waktu_observasi === '2 Jam Pasca Transfusi') tahapCls = 'bg-success';

                    rowsHtml += `
                        <tr>
                            <td class="text-center font-monospace">${idx + 1}</td>
                            <td class="font-monospace fw-semibold">${tglMon}</td>
                            <td><span class="badge ${tahapCls}">${obs.waktu_observasi}</span></td>
                            <td>${obs.keadaan_umum || '-'}</td>
                            <td>${vitals.length ? vitals.join('') : '-'}</td>
                            <td>${reaksiHtml}</td>
                            <td>${obs.keterangan_evaluasi || '-'}</td>
                            <td class="fw-semibold">${obs.petugas?.nama || obs.nip_petugas || '-'}</td>
                        </tr>
                    `;
                });
            }
            $('#dpjp_detail_tbody_obs').html(rowsHtml);

            if (allReaksi.length > 0) {
                $('#dpjp_detail_reaksi_alert_box').html(`
                    <div class="alert alert-danger border-danger mb-0 py-2 px-3 d-flex align-items-center gap-2">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                        <div class="small">
                            <strong>PERHATIAN KLINIS — Ditemukan Gejala Reaksi Transfusi:</strong> ${allReaksi.join(', ')}. Mohon evaluasi segera dan berikan instruksi tindak lanjut.
                        </div>
                    </div>
                `).show();
            } else {
                $('#dpjp_detail_reaksi_alert_box').hide().empty();
            }

            // Panel Konfirmasi DPJP
            const isConfirmed = item.status_konfirmasi_dokter === 'Telah Dikonfirmasi Dokter';
            if (isConfirmed) {
                $('#dpjp_detail_badge_konfirmasi').html('<span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i>Telah Dikonfirmasi</span>');
                $('#dpjp_box_form_konfirmasi').hide();
                $('#dpjp_box_sudah_konfirmasi').show();
                $('#dpjp_verified_nama').text(item.dokter_konfirmasi?.nm_dokter || reg.dokter?.nm_dokter || '-');
                $('#dpjp_verified_waktu').text(item.waktu_konfirmasi_dokter ? moment(item.waktu_konfirmasi_dokter).format('DD-MM-YYYY HH:mm:ss') : '-');
                $('#dpjp_verified_catatan').text(item.catatan_dokter || 'Tidak ada catatan tambahan.');
            } else {
                $('#dpjp_detail_badge_konfirmasi').html('<span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>Menunggu Konfirmasi DPJP</span>');
                $('#dpjp_box_sudah_konfirmasi').hide();
                $('#dpjp_box_form_konfirmasi').show();
                $('#dpjp_input_catatan_dokter').val(item.catatan_dokter || '');
            }

            $('#modalDetailKonfirmasiTransfusiDpjp').modal('show');
        }

        function cetakPdfTransfusiDariDetailDpjp() {
            const noRawat = $('#dpjp_detail_no_rawat').val();
            const kantongId = $('#dpjp_detail_kantong_id').val();
            if (!noRawat) return;

            const cleanRawat = noRawat.replace(/\//g, '-');
            const url = `{{ route('transfusi-darah.print') }}?no_rawat=${encodeURIComponent(cleanRawat)}&transfusi_id=${encodeURIComponent(kantongId)}`;
            window.open(url, '_blank');
        }

        function submitKonfirmasiTransfusiDpjp() {
            const kantongId = $('#dpjp_detail_kantong_id').val();
            const catatanDokter = $('#dpjp_input_catatan_dokter').val();
            if (!kantongId) return;

            Swal.fire({
                title: 'Konfirmasi Monitoring Transfusi?',
                text: 'Dengan mengonfirmasi, Anda menyatakan telah menelaah dan memvalidasi status monitoring transfusi darah pasien ini secara elektronik.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Konfirmasi Sekarang',
                cancelButtonText: 'Batal',
                showLoaderOnConfirm: true,
                allowOutsideClick: () => !Swal.isLoading(),
                preConfirm: async () => {
                    try {
                        const res = await $.ajax({
                            url: "{{ route('transfusi-darah.konfirmasi-dpjp', '') }}/" + kantongId,
                            type: 'POST',
                            data: {
                                _token: "{{ csrf_token() }}",
                                catatan_dokter: catatanDokter
                            },
                            dataType: 'json'
                        });
                        return res;
                    } catch (err) {
                        Swal.showValidationMessage(err.responseJSON?.message || 'Gagal melakukan konfirmasi DPJP.');
                        return false;
                    }
                }
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    const newCount = result.value.new_count ?? 0;

                    Swal.fire({
                        icon: 'success',
                        title: 'Terkonfirmasi!',
                        text: result.value.message || 'Monitoring transfusi darah berhasil dikonfirmasi oleh DPJP.',
                        timer: 2000,
                        showConfirmButton: false
                    });

                    // Perbarui angka badge notifikasi di sudut kanan atas
                    if (newCount > 0) {
                        $('#textCountTransfusiDpjp').text(newCount);
                    } else {
                        $('#textCountTransfusiDpjp').remove();
                        $('#alertTransfusiDpjp').fadeOut(400, function() {
                            $(this).remove();
                        });
                    }

                    // Tutup modal detail & muat ulang daftar notifikasi
                    $('#modalDetailKonfirmasiTransfusiDpjp').modal('hide');
                    const status = $('#fil_status_transfusi_dpjp').val() || 'belum';
                    const bulan = $('#fil_bulan_transfusi_dpjp').val() || '';
                    loadNotifikasiTransfusiDpjp(status, bulan, status !== 'belum');

                    // Jika modal utama monitoring transfusi sedang terbuka, ikut refresh
                    if ($('#modalMonitoringTransfusiDarah').hasClass('show') && typeof loadRiwayatTransfusi === 'function') {
                        loadRiwayatTransfusi($('#info_transfusi_no_rawat').text());
                    }
                }
            });
        }
    </script>
@endpush
