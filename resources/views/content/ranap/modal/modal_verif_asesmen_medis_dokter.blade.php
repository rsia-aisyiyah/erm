@push('style')
    <style>
        #modalNotifikasiVerifAsmed .modal-header,
        #modalDetailVerifAsmed .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        #modalNotifikasiVerifAsmed .modal-header .btn-close,
        #modalDetailVerifAsmed .modal-header .btn-close {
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

        #modalNotifikasiVerifAsmed .modal-header .btn-close:hover,
        #modalDetailVerifAsmed .modal-header .btn-close:hover {
            opacity: 1;
            background-color: rgba(255, 255, 255, 0.28);
        }

        #modalDetailVerifAsmed .vam-kv-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px 14px;
            font-size: 12px;
        }

        @media (max-width: 767.98px) {
            #modalDetailVerifAsmed .vam-kv-grid {
                grid-template-columns: 1fr;
            }
        }

        #modalDetailVerifAsmed .vam-lbl {
            display: block;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.35px;
            color: #64748b;
            margin-bottom: 2px;
        }

        #modalDetailVerifAsmed .vam-val {
            color: #0f172a;
            white-space: pre-line;
            word-break: break-word;
        }

        #modalDetailVerifAsmed .vam-organ-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
        }

        #modalDetailVerifAsmed .vam-organ-pill.is-abnormal {
            border-color: #fca5a5;
            background: #fef2f2;
            color: #991b1b;
            font-weight: 700;
        }
    </style>
@endpush

{{-- MODAL 1: DAFTAR ASESMEN MEDIS BELUM DITANDATANGANI / DIVERIFIKASI DOKTER --}}
<div class="modal fade" id="modalNotifikasiVerifAsmed" tabindex="-1" aria-labelledby="modalNotifikasiVerifAsmedLabel"
    aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="height: 92vh;">
            <div class="modal-header text-white flex-shrink-0 justify-content-between align-items-center"
                style="background: linear-gradient(135deg, #1e1b4b 0%, #3730a3 55%, #2563eb 100%);">
                <div class="min-w-0">
                    <h6 class="modal-title mb-0 fw-bold" id="modalNotifikasiVerifAsmedLabel">
                        <i class="bi bi-file-earmark-check-fill me-2"></i>
                        Daftar Asesmen Medis Menunggu Tanda Tangan / Verifikasi Dokter
                    </h6>
                    <small class="text-white-50 d-block" style="font-size: 11px;">
                        Asesmen Medis UGD, Ranap Anak, dan Ranap Ibu / Kandungan yang memerlukan telaah &amp; verifikasi dokter
                    </small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" title="Tutup"></button>
            </div>

            <!-- Bar Ringkasan & Pencarian Cepat -->
            <div class="bg-white border-bottom px-3 py-2 d-flex flex-wrap align-items-center justify-content-between gap-2 flex-shrink-0">
                <div class="d-flex align-items-center gap-1.5 flex-wrap">
                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-2 py-1" id="vam_count_igd">
                        UGD: 0
                    </span>
                    <span class="badge bg-info bg-opacity-10 text-info-emphasis border border-info-subtle px-2 py-1" id="vam_count_anak">
                        Ranap Anak: 0
                    </span>
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-2 py-1" id="vam_count_ibu">
                        Ranap Ibu/Kandungan: 0
                    </span>
                </div>
                <div class="input-group input-group-sm" style="max-width: 280px;">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" id="fil_search_verif_asmed" class="form-control border-start-0"
                        placeholder="Cari pasien / No. RM / Diagnosis...">
                </div>
            </div>

            <div class="modal-body bg-light overflow-auto p-3">
                <div class="row g-3" id="containerNotifikasiVerifAsmed">
                    <div class="col-12 text-center py-5 text-muted">
                        <div class="spinner-border text-primary mb-2" role="status"></div>
                        <br>
                        Memuat daftar asesmen medis...
                    </div>
                </div>
            </div>

            <div class="modal-footer flex-wrap justify-content-between flex-shrink-0 bg-white">
                <div class="d-flex flex-wrap align-items-center gap-2" id="filterVerifAsmed">
                    <div class="d-flex align-items-center">
                        <label class="me-1 small text-muted mb-0">Jenis</label>
                        <select id="fil_jenis_verif_asmed" class="form-select form-select-sm">
                            <option value="semua" selected>Semua Jenis</option>
                            <option value="igd">Asesmen Medis UGD</option>
                            <option value="ranap_anak">Asesmen Medis Anak (Ranap)</option>
                            <option value="ranap_kandungan">Asesmen Medis Ibu / Kandungan</option>
                        </select>
                    </div>
                    <div class="d-flex align-items-center">
                        <label class="me-1 small text-muted mb-0">Bulan</label>
                        <input type="month" id="fil_bulan_verif_asmed" class="form-control form-control-sm"
                            value="{{ date('Y-m') }}">
                    </div>
                    <div class="d-flex align-items-center">
                        <label class="me-1 small text-muted mb-0">Status</label>
                        <select id="fil_status_verif_asmed" class="form-select form-select-sm">
                            <option value="belum" selected>Belum diverifikasi</option>
                            <option value="sudah">Sudah diverifikasi</option>
                            <option value="semua">Semua</option>
                        </select>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" id="btnFilterVerifAsmed">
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

{{-- MODAL 2: DETAIL LENGKAP ASESMEN MEDIS & FORM VERIFIKASI TANDA TANGAN DOKTER --}}
<div class="modal fade" id="modalDetailVerifAsmed" tabindex="-1" aria-labelledby="modalDetailVerifAsmedLabel"
    aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header text-white justify-content-between align-items-center"
                style="background: linear-gradient(135deg, #0f172a 0%, #1d4ed8 100%);">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h6 class="modal-title fw-bold mb-0" id="modalDetailVerifAsmedLabel">
                        <i class="bi bi-clipboard2-pulse-fill me-1"></i>
                        <span id="vam_detail_judul">Detail Asesmen Medis</span>
                    </h6>
                    <span class="badge bg-light text-dark" id="vam_detail_jenis_badge">-</span>
                </div>
                <div class="d-flex align-items-center gap-2 ms-auto flex-shrink-0">
                    <a href="#" target="_blank" class="btn btn-outline-light btn-sm py-0.5 px-2" id="vam_detail_btn_print">
                        <i class="bi bi-printer-fill me-1"></i> Cetak PDF
                    </a>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" title="Tutup"></button>
                </div>
            </div>

            <div class="modal-body bg-light p-3">
                <input type="hidden" id="vam_detail_no_rawat">
                <input type="hidden" id="vam_detail_jenis">

                <div id="vam_detail_loading" class="text-center py-5 text-muted">
                    <div class="spinner-border text-primary mb-2" role="status"></div>
                    <br>Memuat rincian asesmen medis...
                </div>

                <div id="vam_detail_content" style="display: none;">
                    <!-- 1. Identitas Pasien & Dokter -->
                    <div class="card border-0 shadow-sm mb-3 border-start border-primary border-4">
                        <div class="card-body p-3">
                            <div class="row g-2 small">
                                <div class="col-md-4">
                                    <span class="vam-lbl">Nama Pasien &amp; No. RM</span>
                                    <div class="fw-bold text-dark fs-6">
                                        <span id="vam_d_nm_pasien">-</span>
                                        <span class="badge bg-light text-dark border font-monospace ms-1" id="vam_d_no_rm">-</span>
                                    </div>
                                    <div class="text-muted" id="vam_d_tgl_jk">-</div>
                                </div>
                                <div class="col-md-4">
                                    <span class="vam-lbl">No. Rawat &amp; Ruang / Unit</span>
                                    <div class="fw-bold font-monospace text-dark" id="vam_d_no_rawat">-</div>
                                    <div class="text-muted">Ruang: <strong class="text-dark" id="vam_d_ruang">-</strong></div>
                                </div>
                                <div class="col-md-4">
                                    <span class="vam-lbl">Waktu Asesmen &amp; Dokter</span>
                                    <div class="fw-bold font-monospace text-dark" id="vam_d_tanggal">-</div>
                                    <div class="text-muted">
                                        Pengisi: <strong class="text-dark" id="vam_d_dokter_asmed">-</strong><br>
                                        DPJP: <strong class="text-dark" id="vam_d_dpjp">-</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Anamnesis -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white py-2 px-3 fw-bold small text-primary">
                            <i class="bi bi-chat-left-text-fill me-1"></i> I. Anamnesis
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-2" id="vam_d_anamnesis">-</span>
                        </div>
                        <div class="card-body p-3">
                            <div class="vam-kv-grid">
                                <div>
                                    <span class="vam-lbl">Keluhan Utama</span>
                                    <div class="vam-val fw-semibold" id="vam_d_keluhan">-</div>
                                </div>
                                <div>
                                    <span class="vam-lbl">Riwayat Penyakit Sekarang (RPS)</span>
                                    <div class="vam-val" id="vam_d_rps">-</div>
                                </div>
                                <div>
                                    <span class="vam-lbl">Riwayat Penyakit Dahulu (RPD)</span>
                                    <div class="vam-val" id="vam_d_rpd">-</div>
                                </div>
                                <div>
                                    <span class="vam-lbl">Riwayat Penyakit Keluarga (RPK)</span>
                                    <div class="vam-val" id="vam_d_rpk">-</div>
                                </div>
                                <div>
                                    <span class="vam-lbl">Riwayat Penggunaan Obat (RPO)</span>
                                    <div class="vam-val" id="vam_d_rpo">-</div>
                                </div>
                                <div>
                                    <span class="vam-lbl">Riwayat Alergi</span>
                                    <div class="vam-val text-danger fw-semibold" id="vam_d_alergi">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Pemeriksaan Fisik & TTV -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white py-2 px-3 fw-bold small text-info-emphasis">
                            <i class="bi bi-heart-pulse-fill me-1"></i> II. Pemeriksaan Fisik &amp; Tanda Vital
                        </div>
                        <div class="card-body p-3">
                            <div class="d-flex flex-wrap gap-1.5 mb-2.5" id="vam_d_ttv_badges"></div>
                            <div class="d-flex flex-wrap gap-1.5 mb-2.5" id="vam_d_organ_badges"></div>
                            <div class="vam-kv-grid">
                                <div>
                                    <span class="vam-lbl">Keterangan Pemeriksaan Fisik</span>
                                    <div class="vam-val" id="vam_d_ket_fisik">-</div>
                                </div>
                                <div id="vam_d_lokalis_wrap">
                                    <span class="vam-lbl">Status Lokalis</span>
                                    <div class="vam-val" id="vam_d_ket_lokalis">-</div>
                                </div>
                            </div>
                            <!-- Khusus Obstetri / Kandungan -->
                            <div id="vam_d_obs_section" class="mt-3 pt-2.5 border-top" style="display: none;">
                                <div class="fw-bold small text-danger mb-2">
                                    <i class="bi bi-gender-female me-1"></i> Pemeriksaan Obstetri &amp; Ginekologi
                                </div>
                                <div class="d-flex flex-wrap gap-1.5 mb-2" id="vam_d_obs_badges"></div>
                                <div class="vam-kv-grid" id="vam_d_obs_details"></div>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Penunjang, Diagnosis & Tata Laksana -->
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-header bg-white py-2 px-3 fw-bold small text-success">
                            <i class="bi bi-journal-medical me-1"></i> III. Pemeriksaan Penunjang, Diagnosis &amp; Tata Laksana
                        </div>
                        <div class="card-body p-3">
                            <div class="vam-kv-grid">
                                <div>
                                    <span class="vam-lbl">Laboratorium / Radiologi / Penunjang</span>
                                    <div class="vam-val" id="vam_d_penunjang">-</div>
                                </div>
                                <div>
                                    <span class="vam-lbl">Diagnosis Medis</span>
                                    <div class="vam-val fw-bold text-dark" id="vam_d_diagnosis">-</div>
                                </div>
                                <div>
                                    <span class="vam-lbl">Tata Laksana / Terapi</span>
                                    <div class="vam-val" id="vam_d_tata">-</div>
                                </div>
                                <div id="vam_d_edukasi_wrap">
                                    <span class="vam-lbl">Edukasi / Tindak Lanjut</span>
                                    <div class="vam-val" id="vam_d_edukasi">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 5. Panel Verifikasi & Tanda Tangan Dokter -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-primary bg-opacity-10 border-bottom py-2 px-3 d-flex justify-content-between align-items-center">
                            <span class="fw-bold small text-primary">
                                <i class="bi bi-patch-check-fill me-1"></i> Verifikasi &amp; Tanda Tangan Elektronik Dokter
                            </span>
                            <span id="vam_detail_status_badge"></span>
                        </div>
                        <div class="card-body p-3">
                            <!-- Sudah diverifikasi -->
                            <div id="vam_box_sudah_verif" style="display: none;">
                                <div class="alert alert-success border-success mb-0 d-flex align-items-start gap-3">
                                    <i class="bi bi-check-circle-fill fs-3 text-success"></i>
                                    <div class="flex-grow-1">
                                        <div class="fw-bold text-success mb-1">Asesmen Medis Telah Diverifikasi &amp; Ditandatangani Dokter</div>
                                        <div class="small text-dark">
                                            Dokter Verifikator: <strong id="vam_v_nama">-</strong>
                                            <span class="mx-2">&bull;</span>
                                            Waktu Verifikasi: <strong class="font-monospace" id="vam_v_waktu">-</strong>
                                        </div>
                                        <div class="small text-muted mt-1">
                                            Catatan Verifikasi: <strong class="text-dark" id="vam_v_catatan">-</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Belum diverifikasi -->
                            <div id="vam_box_form_verif">
                                <div class="mb-2.5">
                                    <label class="form-label small fw-bold mb-1" for="vam_input_catatan">
                                        Catatan Verifikasi Dokter <span class="text-muted fw-normal">(Opsional)</span>
                                    </label>
                                    <textarea id="vam_input_catatan" rows="2" class="form-control form-control-sm"
                                        placeholder="Tuliskan catatan / arahan tambahan dokter (opsional)..."></textarea>
                                </div>
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-2">
                                    <small class="text-muted">
                                        <i class="bi bi-shield-lock text-primary me-1"></i>
                                        Verifikasi ini akan mencatat waktu &amp; tanda tangan elektronik atas nama
                                        <strong>{{ session()->get('pegawai')->nama ?? '-' }}</strong> ke <code>rsia_verif_asesmen_medis</code> &amp; Audit Log.
                                    </small>
                                    <button type="button" class="btn btn-success btn-sm fw-bold px-4 shadow-sm"
                                        id="btnSubmitVerifAsmed" onclick="submitVerifAsesmenMedis()">
                                        <i class="bi bi-pen-fill me-1"></i> Verifikasi &amp; Tandatangani Sekarang
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer py-2 px-3 bg-white justify-content-between">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Asesmen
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
        (function (window, $) {
            'use strict';

            let vamSearchTimer = null;

            function vamEsc(str) {
                if (str === null || str === undefined || String(str).trim() === '') return '-';
                return String(str)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function vamFmtDateTime(val) {
                if (!val || String(val).startsWith('0000')) return '-';
                if (typeof moment === 'function') {
                    return moment(val).format('DD-MM-YYYY HH:mm');
                }
                return val;
            }

            function vamFmtDate(val) {
                if (!val || String(val).startsWith('0000')) return '-';
                if (typeof moment === 'function') {
                    return moment(val).format('DD-MM-YYYY');
                }
                return val;
            }

            // Multi-modal stacking agar modal detail selalu di atas modal daftar
            $(document).on('show.bs.modal', '#modalDetailVerifAsmed', function () {
                const numOpen = $('.modal.show').not(this).length;
                if (numOpen > 0) {
                    $(this).css('z-index', 1055 + (numOpen * 20));
                }
            });

            $(document).on('shown.bs.modal', '#modalDetailVerifAsmed', function () {
                const numOpen = $('.modal.show').not(this).length;
                if (numOpen > 0) {
                    const modalZ = 1055 + (numOpen * 20);
                    $(this).css('z-index', modalZ);
                    const backdrops = $('.modal-backdrop');
                    if (backdrops.length > 1) {
                        backdrops.last().css('z-index', modalZ - 5);
                    }
                }
            });

            $(document).on('hidden.bs.modal', '#modalDetailVerifAsmed', function () {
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

            $(document).on('hidden.bs.modal', '#modalNotifikasiVerifAsmed', function () {
                if ($('.modal.show').length === 0) {
                    $('.modal-backdrop').remove();
                    $('body').removeClass('modal-open').removeAttr('style');
                }
            });

            function showModalVerifAsesmenMedis() {
                $('#fil_jenis_verif_asmed').val('semua');
                $('#fil_status_verif_asmed').val('belum');
                $('#fil_bulan_verif_asmed').val("{{ date('Y-m') }}");
                $('#fil_search_verif_asmed').val('');
                $('#modalNotifikasiVerifAsmed').modal('show');
                loadDaftarVerifAsmed();
            }

            $('#btnFilterVerifAsmed').on('click', loadDaftarVerifAsmed);
            $('#fil_jenis_verif_asmed, #fil_status_verif_asmed, #fil_bulan_verif_asmed').on('change', loadDaftarVerifAsmed);
            $('#fil_search_verif_asmed').on('input', function () {
                clearTimeout(vamSearchTimer);
                vamSearchTimer = setTimeout(loadDaftarVerifAsmed, 350);
            });

            function loadDaftarVerifAsmed() {
                const jenis = $('#fil_jenis_verif_asmed').val() || 'semua';
                const status = $('#fil_status_verif_asmed').val() || 'belum';
                const bulan = $('#fil_bulan_verif_asmed').val() || '';
                const search = $('#fil_search_verif_asmed').val() || '';

                $('#containerNotifikasiVerifAsmed').html(`
                    <div class="col-12 text-center py-5 text-muted">
                        <div class="spinner-border text-primary mb-2" role="status"></div>
                        <br>Memuat daftar asesmen medis...
                    </div>
                `);

                $.ajax({
                    url: "{{ route('verif-asesmen-medis.list') }}",
                    type: 'GET',
                    data: { jenis, status, bulan, search },
                    dataType: 'json',
                    success: function (res) {
                        const list = res?.data || [];
                        const counts = res?.counts || {};

                        $('#vam_count_igd').text(`UGD: ${counts.igd ?? 0}`);
                        $('#vam_count_anak').text(`Ranap Anak: ${counts.ranap_anak ?? 0}`);
                        $('#vam_count_ibu').text(`Ranap Ibu/Kandungan: ${counts.ranap_kandungan ?? 0}`);

                        if (list.length === 0) {
                            $('#containerNotifikasiVerifAsmed').html(`
                                <div class="col-12 text-center py-5 text-muted">
                                    <i class="bi bi-check-circle text-success" style="font-size: 2.5rem;"></i>
                                    <h6 class="mt-2 fw-bold text-dark">Tidak Ada Asesmen Medis</h6>
                                    <p class="small mb-0">Tidak ditemukan data asesmen medis untuk filter yang dipilih.</p>
                                </div>
                            `);
                            return;
                        }

                        let html = '';
                        list.forEach(function (item) {
                            let jenisBadge = '<span class="badge bg-danger">UGD</span>';
                            if (item.jenis_asesmen === 'ranap_anak') {
                                jenisBadge = '<span class="badge bg-info text-dark">Ranap Anak</span>';
                            } else if (item.jenis_asesmen === 'ranap_kandungan') {
                                jenisBadge = '<span class="badge bg-primary">Ranap Ibu/Kandungan</span>';
                            }

                            const borderClass = item.is_verified
                                ? 'border-start border-success border-3'
                                : 'border-start border-primary border-4 shadow-sm';

                            const statusBadge = item.is_verified
                                ? `<span class="badge bg-success-subtle text-success border border-success rounded-pill px-2">
                                        <i class="bi bi-check-circle-fill me-1"></i>Terverifikasi (${vamFmtDateTime(item.verifikasi?.waktu_verif)})
                                   </span>`
                                : `<span class="badge bg-warning text-dark rounded-pill px-2">
                                        <i class="bi bi-pen-fill me-1"></i>MENUNGGU TANDA TANGAN / VERIFIKASI
                                   </span>`;

                            const safeNoRawat = String(item.no_rawat || '').replace(/'/g, "\\'");
                            const safeJenis = String(item.jenis_asesmen || '').replace(/'/g, "\\'");

                            const btnAksi = item.is_verified
                                ? `<button type="button" class="btn btn-outline-success btn-sm flex-grow-1 fw-semibold"
                                       onclick="bukaDetailVerifAsmed('${safeJenis}', '${safeNoRawat}')">
                                       <i class="bi bi-eye me-1"></i> Lihat Detail
                                   </button>`
                                : `<button type="button" class="btn btn-primary btn-sm flex-grow-1 fw-bold shadow-sm"
                                       onclick="bukaDetailVerifAsmed('${safeJenis}', '${safeNoRawat}')">
                                       <i class="bi bi-clipboard2-check me-1"></i> Buka &amp; Verifikasi
                                   </button>`;

                            const iconJk = item.jk === 'L'
                                ? '<i class="bi bi-gender-male text-primary"></i>'
                                : (item.jk === 'P' ? '<i class="bi bi-gender-female text-danger"></i>' : '');

                            const diagShort = String(item.diagnosis || '-');
                            const kelShort = String(item.keluhan_utama || '-');

                            html += `
                                <div class="col-md-6 col-lg-4">
                                    <div class="card h-100 border-0 ${borderClass}">
                                        <div class="card-header bg-white pb-1 d-flex justify-content-between align-items-start gap-2 border-0">
                                            <div class="min-w-0">
                                                <div class="d-flex align-items-center gap-1 flex-wrap mb-0.5">
                                                    ${jenisBadge}
                                                    <small class="text-muted fw-semibold font-monospace" style="font-size: 10px;">${vamEsc(item.no_rawat)}</small>
                                                </div>
                                                <h6 class="text-dark mb-0 fw-bold mt-1 text-truncate" title="${vamEsc(item.nm_pasien)}">
                                                    ${iconJk} ${vamEsc(item.nm_pasien)}
                                                    <span class="text-muted fw-normal small">(${vamEsc(item.no_rkm_medis)})</span>
                                                </h6>
                                            </div>
                                            <span class="badge bg-secondary-subtle text-dark border small flex-shrink-0">${vamEsc(item.ruang)}</span>
                                        </div>
                                        <div class="card-body py-2">
                                            <div class="p-2 bg-light rounded border mb-2" style="font-size: 11.5px;">
                                                <div class="text-muted" style="font-size: 10px; font-weight: 700; text-transform: uppercase;">Diagnosis Medis</div>
                                                <div class="fw-semibold text-dark text-truncate" title="${vamEsc(diagShort)}">${vamEsc(diagShort)}</div>
                                                <div class="text-muted mt-1" style="font-size: 10px; font-weight: 700; text-transform: uppercase;">Keluhan Utama</div>
                                                <div class="text-secondary text-truncate" title="${vamEsc(kelShort)}">${vamEsc(kelShort)}</div>
                                            </div>
                                            <div class="d-flex flex-column gap-1 small" style="font-size: 11.5px;">
                                                <div class="text-muted"><i class="bi bi-clock me-1 text-primary"></i> Waktu Asesmen: <strong class="text-dark">${vamFmtDateTime(item.tanggal)}</strong></div>
                                                <div class="text-muted"><i class="bi bi-person-badge me-1 text-info"></i> Pengisi: <strong class="text-dark">${vamEsc(item.nm_dokter_asmed)}</strong></div>
                                                <div class="text-muted"><i class="bi bi-person-check me-1 text-success"></i> DPJP: <strong class="text-dark">${vamEsc(item.nm_dpjp)}</strong></div>
                                            </div>
                                            <div class="mt-2 pt-2 border-top text-center">
                                                ${statusBadge}
                                            </div>
                                        </div>
                                        <div class="card-footer bg-white border-0 pt-0 pb-2.5 d-flex gap-1.5">
                                            ${btnAksi}
                                            <a href="${item.print_url}" target="_blank" class="btn btn-outline-secondary btn-sm px-2" title="Cetak PDF Asesmen">
                                                <i class="bi bi-printer"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });

                        $('#containerNotifikasiVerifAsmed').html(html);
                    },
                    error: function (xhr) {
                        $('#containerNotifikasiVerifAsmed').html(`
                            <div class="col-12 text-center text-danger py-5">
                                <i class="bi bi-exclamation-octagon fs-2"></i>
                                <p class="mt-2 small mb-0">${xhr.responseJSON?.message || 'Gagal memuat daftar asesmen medis.'}</p>
                            </div>
                        `);
                    }
                });
            }

            function bukaDetailVerifAsmed(jenis, noRawat) {
                $('#vam_detail_jenis').val(jenis);
                $('#vam_detail_no_rawat').val(noRawat);
                $('#vam_detail_loading').show();
                $('#vam_detail_content').hide();
                $('#modalDetailVerifAsmed').modal('show');

                $.get("{{ route('verif-asesmen-medis.detail') }}", {
                    jenis_asesmen: jenis,
                    no_rawat: noRawat,
                }).done(function (res) {
                    const d = res?.data;
                    if (!d) return;

                    const reg = d.reg_periksa || {};
                    const pasien = reg.pasien || {};
                    const kamarObj = (reg.kamar_inap && reg.kamar_inap.length > 0) ? reg.kamar_inap[0] : null;
                    const ruang = kamarObj
                        ? (kamarObj.kamar?.bangsal?.nm_bangsal || kamarObj.kd_kamar || 'Rawat Inap')
                        : (reg.poliklinik?.nm_poli || (jenis === 'igd' ? 'IGD / UGD' : '-'));

                    $('#vam_detail_judul').text(res.jenis_label || 'Detail Asesmen Medis');
                    $('#vam_detail_jenis_badge').text(res.jenis_short || jenis);
                    $('#vam_detail_btn_print').attr('href', res.print_url || '#');

                    // 1. Identitas
                    $('#vam_d_nm_pasien').text(pasien.nm_pasien || '-');
                    $('#vam_d_no_rm').text(reg.no_rkm_medis || pasien.no_rkm_medis || '-');
                    const jkLabel = pasien.jk === 'L' ? 'Laki-laki' : (pasien.jk === 'P' ? 'Perempuan' : '-');
                    $('#vam_d_tgl_jk').text(`Tgl. Lahir: ${vamFmtDate(pasien.tgl_lahir)} • ${jkLabel}`);
                    $('#vam_d_no_rawat').text(d.no_rawat || '-');
                    $('#vam_d_ruang').text(ruang);
                    $('#vam_d_tanggal').text(vamFmtDateTime(d.tanggal));
                    $('#vam_d_dokter_asmed').text(d.dokter?.nm_dokter || d.kd_dokter || '-');
                    $('#vam_d_dpjp').text(reg.dokter?.nm_dokter || '-');

                    // 2. Anamnesis
                    $('#vam_d_anamnesis').text(`${d.anamnesis || '-'}${d.hubungan ? ' (' + d.hubungan + ')' : ''}`);
                    $('#vam_d_keluhan').text(d.keluhan_utama || '-');
                    $('#vam_d_rps').text(d.rps || '-');
                    $('#vam_d_rpd').text(d.rpd || '-');
                    $('#vam_d_rpk').text(d.rpk || '-');
                    $('#vam_d_rpo').text(d.rpo || '-');
                    $('#vam_d_alergi').text(d.alergi || '-');

                    // 3. TTV & Organ
                    const ttvItems = [
                        ['Keadaan', d.keadaan],
                        ['Kesadaran', d.kesadaran],
                        ['GCS', d.gcs],
                        ['TD', d.td ? d.td + ' mmHg' : ''],
                        ['Nadi', d.nadi ? d.nadi + ' x/m' : ''],
                        ['RR', d.rr ? d.rr + ' x/m' : ''],
                        ['Suhu', d.suhu ? d.suhu + ' °C' : ''],
                        ['SpO2', d.spo ? d.spo + '%' : ''],
                        ['BB', d.bb ? d.bb + ' kg' : ''],
                        ['TB', d.tb ? d.tb + ' cm' : ''],
                    ].filter(x => x[1] && String(x[1]).trim() !== '');

                    $('#vam_d_ttv_badges').html(
                        ttvItems.map(x => `<span class="badge bg-light text-dark border">${vamEsc(x[0])}: <strong>${vamEsc(x[1])}</strong></span>`).join('') || '<span class="text-muted small">-</span>'
                    );

                    const organFields = [
                        ['Kepala', d.kepala], ['Mata', d.mata], ['Gigi', d.gigi], ['THT', d.tht || d.rsia_asmed?.tht],
                        ['Leher', d.leher], ['Thoraks', d.thoraks], ['Jantung', d.jantung || d.rsia_asmed?.jantung],
                        ['Paru', d.paru || d.rsia_asmed?.paru], ['Abdomen', d.abdomen], ['Genital', d.genital],
                        ['Ekstremitas', d.ekstremitas], ['Kulit', d.kulit],
                    ].filter(x => x[1]);

                    $('#vam_d_organ_badges').html(
                        organFields.map(x => {
                            const abn = String(x[1]).toLowerCase() === 'abnormal';
                            return `<span class="vam-organ-pill ${abn ? 'is-abnormal' : ''}">${vamEsc(x[0])}: <strong>${vamEsc(x[1])}</strong></span>`;
                        }).join('')
                    );

                    $('#vam_d_ket_fisik').text(d.ket_fisik || '-');
                    if (d.ket_lokalis !== undefined) {
                        $('#vam_d_lokalis_wrap').show();
                        $('#vam_d_ket_lokalis').text(d.ket_lokalis || '-');
                    } else {
                        $('#vam_d_lokalis_wrap').hide();
                    }

                    // Obstetri (khusus ranap_kandungan)
                    if (jenis === 'ranap_kandungan') {
                        const obsBadges = [
                            ['TFU', d.tfu], ['TBJ', d.tbj], ['HIS', d.his],
                            ['Kontraksi', d.kontraksi], ['DJJ', d.djj],
                        ].filter(x => x[1] && String(x[1]).trim() !== '');
                        $('#vam_d_obs_badges').html(
                            obsBadges.map(x => `<span class="badge bg-danger-subtle text-danger border border-danger-subtle">${vamEsc(x[0])}: <strong>${vamEsc(x[1])}</strong></span>`).join('')
                        );
                        const obsDetails = [
                            ['Inspeksi', d.inspeksi], ['Inspekulo', d.inspekulo], ['VT', d.vt],
                            ['RT', d.rt], ['USG', d.ultra], ['Kardiotokografi', d.kardio],
                        ].map(x => `<div><span class="vam-lbl">${vamEsc(x[0])}</span><div class="vam-val">${vamEsc(x[1])}</div></div>`).join('');
                        $('#vam_d_obs_details').html(obsDetails);
                        $('#vam_d_obs_section').show();
                    } else {
                        $('#vam_d_obs_section').hide();
                    }

                    // 4. Penunjang, Diagnosis, Tata Laksana
                    const penParts = [];
                    if (d.lab && d.lab !== '-') penParts.push('Lab: ' + d.lab);
                    if (d.rad && d.rad !== '-') penParts.push('Radiologi: ' + d.rad);
                    if (d.ekg && d.ekg !== '-') penParts.push('EKG: ' + d.ekg);
                    if (d.penunjang && d.penunjang !== '-') penParts.push('Penunjang Lain: ' + d.penunjang);
                    $('#vam_d_penunjang').text(penParts.length ? penParts.join("\n") : '-');
                    $('#vam_d_diagnosis').text(d.diagnosis || '-');
                    $('#vam_d_tata').text(d.tata || '-');

                    if (d.edukasi) {
                        $('#vam_d_edukasi_wrap').show();
                        $('#vam_d_edukasi').text(d.edukasi);
                    } else if (d.rsia_asmed?.tindak_lanjut) {
                        $('#vam_d_edukasi_wrap').show();
                        $('#vam_d_edukasi').text(`Tindak Lanjut: ${d.rsia_asmed.tindak_lanjut}${d.rsia_asmed.kondisi_pulang ? ' • Kondisi: ' + d.rsia_asmed.kondisi_pulang : ''}`);
                    } else {
                        $('#vam_d_edukasi_wrap').hide();
                    }

                    // 5. Status Verifikasi
                    const verif = d.verifikasi;
                    if (verif) {
                        $('#vam_detail_status_badge').html('<span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i>Terverifikasi</span>');
                        $('#vam_box_form_verif').hide();
                        $('#vam_box_sudah_verif').show();
                        $('#vam_v_nama').text(verif.dokter?.nm_dokter || verif.nm_dokter || verif.kd_dokter || '-');
                        $('#vam_v_waktu').text(vamFmtDateTime(verif.waktu_verif));
                        $('#vam_v_catatan').text(verif.catatan || 'Tidak ada catatan tambahan.');
                    } else {
                        $('#vam_detail_status_badge').html('<span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>Menunggu Verifikasi Dokter</span>');
                        $('#vam_box_sudah_verif').hide();
                        $('#vam_box_form_verif').show();
                        $('#vam_input_catatan').val('');
                    }

                    $('#vam_detail_loading').hide();
                    $('#vam_detail_content').show();
                }).fail(function (xhr) {
                    $('#vam_detail_loading').html(`
                        <div class="text-danger py-4">
                            <i class="bi bi-exclamation-octagon fs-2"></i>
                            <p class="small mt-2 mb-0">${xhr.responseJSON?.message || 'Gagal memuat detail asesmen medis.'}</p>
                        </div>
                    `);
                });
            }

            function submitVerifAsesmenMedis() {
                const noRawat = $('#vam_detail_no_rawat').val();
                const jenis = $('#vam_detail_jenis').val();
                const catatan = $('#vam_input_catatan').val();
                if (!noRawat || !jenis) return;

                Swal.fire({
                    title: 'Verifikasi & Tandatangani Asesmen?',
                    text: 'Waktu verifikasi dan tanda tangan elektronik dokter akan dicatat ke sistem dan Audit Log.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#198754',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Verifikasi Sekarang',
                    cancelButtonText: 'Batal',
                    showLoaderOnConfirm: true,
                    allowOutsideClick: () => !Swal.isLoading(),
                    preConfirm: async () => {
                        try {
                            return await $.ajax({
                                url: "{{ route('verif-asesmen-medis.verifikasi') }}",
                                type: 'POST',
                                data: {
                                    _token: "{{ csrf_token() }}",
                                    no_rawat: noRawat,
                                    jenis_asesmen: jenis,
                                    catatan: catatan,
                                },
                                dataType: 'json',
                            });
                        } catch (err) {
                            Swal.showValidationMessage(err.responseJSON?.message || 'Gagal memverifikasi asesmen medis.');
                            return false;
                        }
                    }
                }).then((result) => {
                    if (result.isConfirmed && result.value) {
                        const newCount = result.value.new_count ?? 0;

                        Swal.fire({
                            icon: 'success',
                            title: 'Terverifikasi!',
                            text: result.value.message || 'Asesmen medis berhasil diverifikasi.',
                            timer: 1800,
                            showConfirmButton: false,
                        });

                        // Perbarui angka badge notifikasi di pojok kanan atas
                        if (newCount > 0) {
                            $('#textCountVerifAsmed').text(newCount);
                        } else {
                            $('#textCountVerifAsmed').remove();
                            $('#alertVerifAsesmenMedis').fadeOut(400, function () {
                                $(this).remove();
                            });
                        }

                        $('#modalDetailVerifAsmed').modal('hide');
                        loadDaftarVerifAsmed();
                    }
                });
            }

            window.showModalVerifAsesmenMedis = showModalVerifAsesmenMedis;
            window.loadDaftarVerifAsmed = loadDaftarVerifAsmed;
            window.bukaDetailVerifAsmed = bukaDetailVerifAsmed;
            window.submitVerifAsesmenMedis = submitVerifAsesmenMedis;
        })(window, jQuery);
    </script>
@endpush
