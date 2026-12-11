@push('style')
    <style>
        #modalMonitoringTransfusiDarah .modal-content {
            border: none;
            border-radius: 14px;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.18);
            overflow: hidden;
        }

        #modalMonitoringTransfusiDarah .modal-header {
            background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            padding: 12px 20px;
        }

        /* Hero Patient Card */
        .transfusi-patient-hero {
            background: #ffffff;
            border: 1px solid #fee2e2;
            border-left: 4px solid #dc2626 !important;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(220, 38, 38, 0.05);
            padding: 14px 18px;
            margin-bottom: 14px;
        }

        .transfusi-avatar {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #fef2f2;
            color: #dc2626;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
            border: 1px solid #fecaca;
        }

        .transfusi-patient-title {
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.25;
        }

        .transfusi-info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px 14px;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px dashed #fee2e2;
        }

        .transfusi-info-item {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .transfusi-info-label {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 2px;
            display: flex;
            align-items: center;
            gap: 4px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .transfusi-info-val {
            font-size: 12.5px;
            font-weight: 600;
            color: #1e293b;
            word-break: break-word;
        }

        /* Notification Card */
        .transfusi-notif-box {
            border-radius: 9px;
            padding: 10px 14px;
            margin-bottom: 14px;
            border: 1px solid transparent;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        .transfusi-notif-box.is-warning {
            background-color: #fffbeb;
            border-color: #fde68a;
            color: #92400e;
        }

        .transfusi-notif-box.is-info {
            background-color: #eff6ff;
            border-color: #bfdbfe;
            color: #1e40af;
        }

        .transfusi-notif-box.is-success {
            background-color: #f0fdf4;
            border-color: #bbf7d0;
            color: #166534;
        }

        .transfusi-notif-box.is-empty {
            background-color: #f8fafc;
            border-color: #e2e8f0;
            color: #475569;
        }

        /* Master Kantong Card Styling */
        .card-kantong-transfusi {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #ffffff;
            margin-bottom: 16px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
            overflow: hidden;
            transition: all 0.2s ease;
        }

        .card-kantong-transfusi:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
        }

        .card-kantong-header {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        .kantong-badge-ke {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: #ffffff;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            letter-spacing: 0.3px;
        }

        .kantong-meta-item {
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-right: 14px;
            color: #475569;
        }

        .kantong-meta-item strong {
            color: #0f172a;
        }

        /* Timeline Tracker Tahapan */
        .tahap-tracker {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
            padding: 8px 16px;
            background: #fafafa;
            border-bottom: 1px dashed #e2e8f0;
            font-size: 11px;
        }

        .tahap-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 8px;
            border-radius: 999px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #64748b;
            font-weight: 600;
        }

        .tahap-pill.is-done {
            background: #dcfce7;
            border-color: #86efac;
            color: #166534;
        }

        .tahap-pill.is-active {
            background: #fef3c7;
            border-color: #fde047;
            color: #854d0e;
            animation: pulse 2s infinite;
        }

        /* Checkbox Reaksi Styling */
        .reaksi-check-card {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 6px 10px;
            background: #fafafa;
            transition: all 0.15s ease-in-out;
            cursor: pointer;
            display: flex;
            align-items: center;
            margin-bottom: 6px;
        }

        .reaksi-check-card:hover {
            border-color: #cbd5e1;
            background: #f1f5f9;
        }

        .reaksi-check-card.danger-alert {
            background: #fff5f5;
            border-color: #fecaca;
        }

        .reaksi-check-card.danger-alert:hover {
            border-color: #fca5a5;
            background: #fee2e2;
        }

        .reaksi-check-card input[type="checkbox"] {
            cursor: pointer;
            margin-top: 0;
            margin-right: 8px;
        }

        .table-transfusi-obs th {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background-color: #f8fafc;
            color: #475569;
            font-weight: 700;
            vertical-align: middle;
            border-top: none;
        }

        .table-transfusi-obs td {
            font-size: 12px;
            vertical-align: middle;
        }

        .badge-vital {
            font-size: 11px;
            font-weight: 600;
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
            padding: 2px 6px;
            border-radius: 4px;
            display: inline-block;
            margin-right: 4px;
            margin-bottom: 2px;
        }
    </style>
@endpush

{{-- MODAL UTAMA MONITORING TRANSFUSI DARAH (RM.60) --}}
<div class="modal fade" id="modalMonitoringTransfusiDarah" tabindex="-1" aria-labelledby="modalMonitoringTransfusiLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fs-6 fw-bold text-white mb-0" id="modalMonitoringTransfusiLabel">
                        <i class="bi bi-droplet-half me-2"></i> MONITORING TRANSFUSI DARAH / PRODUK DARAH [RM.60]
                    </h5>
                    <small class="text-white-50 d-block mt-0.5" style="font-size: 11px;">
                        Pencatatan pemberian kantong darah dan pemantauan klinis berkala
                    </small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-3 bg-light">
                <!-- HERO CARD PASIEN -->
                <div class="transfusi-patient-hero">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="transfusi-avatar" id="info_transfusi_avatar">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <div>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="transfusi-patient-title" id="info_transfusi_nm_pasien">-</span>
                                    <span class="badge border py-1 px-2" id="info_transfusi_badge_jk"
                                        style="font-size: 11px; display: none;"></span>
                                </div>
                                <div class="text-muted small mt-0.5">
                                    No. Rawat: <strong class="text-dark" id="info_transfusi_no_rawat">-</strong>
                                    <span class="mx-1">•</span>
                                    No. RM: <strong class="text-dark" id="info_transfusi_no_rkm_medis">-</strong>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-danger text-white py-1.5 px-2" style="font-size: 11px;">
                                <i class="bi bi-droplet-fill me-1"></i> Gol. Darah: <span
                                    id="info_transfusi_gol_darah">-</span>
                            </span>
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle py-1.5 px-2"
                                style="font-size: 11px;">
                                <i class="bi bi-shield-plus me-1"></i> Form RM.60
                            </span>
                        </div>
                    </div>

                    <!-- Grid Informasi Detail Pasien Sesuai Request -->
                    <div class="transfusi-info-grid">
                        <div class="transfusi-info-item">
                            <span class="transfusi-info-label"><i class="bi bi-gender-ambiguous text-danger"></i> Jenis
                                Kelamin</span>
                            <span class="transfusi-info-val" id="info_transfusi_jk">-</span>
                        </div>
                        <div class="transfusi-info-item">
                            <span class="transfusi-info-label"><i class="bi bi-calendar-heart text-danger"></i> Tanggal
                                Lahir</span>
                            <span class="transfusi-info-val" id="info_transfusi_tgl_lahir">-</span>
                        </div>
                        <div class="transfusi-info-item">
                            <span class="transfusi-info-label"><i class="bi bi-hourglass-split text-danger"></i> Usia
                                Saat Dirawat</span>
                            <span class="transfusi-info-val" id="info_transfusi_usia_rawat">-</span>
                        </div>
                        <div class="transfusi-info-item">
                            <span class="transfusi-info-label"><i class="bi bi-person-badge text-danger"></i> Dokter
                                DPJP</span>
                            <span class="transfusi-info-val text-primary" id="info_transfusi_dpjp">-</span>
                        </div>
                        <div class="transfusi-info-item" style="grid-column: span 2;">
                            <span class="transfusi-info-label"><i class="bi bi-geo-alt text-danger"></i> Alamat</span>
                            <span class="transfusi-info-val" id="info_transfusi_alamat">-</span>
                        </div>
                        <div class="transfusi-info-item" style="grid-column: span 2;">
                            <span class="transfusi-info-label"><i class="bi bi-clipboard2-pulse text-danger"></i>
                                Diagnosis Awal</span>
                            <span class="transfusi-info-val text-dark" id="info_transfusi_diagnosa_awal">-</span>
                        </div>
                    </div>
                </div>

                <!-- NOTIFIKASI KETERLAMBATAN & JADWAL MONITORING BERIKUTNYA -->
                <div id="transfusi_notif_container"></div>

                <!-- BARIS AKSI ATAS: JUMLAH KANTONG & TOMBOL TAMBAH KANTONG -->
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-bold text-dark fs-6">
                            <i class="bi bi-collection-fill text-danger me-1"></i> Riwayat Kantong Darah Pasien
                        </span>
                        <span class="badge bg-secondary rounded-pill" id="badge_total_kantong">0 Kantong</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="cetakPdfTransfusi()"
                            title="Cetak Lembar Monitoring Transfusi Darah (RM.60) ke PDF">
                            <i class="bi bi-printer me-1"></i> Cetak PDF
                        </button>
                        @if (\App\Models\RsiaErmMenu::canAccessAudit(session()->get('pegawai')))
                            <button type="button" class="btn btn-outline-secondary btn-sm"
                                onclick="lihatAuditLogTransfusi()"
                                title="Lihat Rekam Jejak / Log Perubahan Transfusi Pasien Ini">
                                <i class="bi bi-clock-history me-1"></i> Log Perubahan
                            </button>
                        @endif
                        <button type="button" class="btn btn-outline-secondary btn-sm"
                            onclick="loadRiwayatTransfusi($('#info_transfusi_no_rawat').text())">
                            <i class="bi bi-arrow-clockwise me-1"></i> Refresh
                        </button>
                        <button type="button" class="btn btn-primary btn-sm fw-bold px-3 shadow-sm"
                            onclick="bukaModalFormKantong()">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Kantong Darah Baru
                        </button>
                    </div>
                </div>

                <!-- DAFTAR KARTU MASTER KANTONG (ONE-TO-MANY LIST) -->
                <div id="container_list_kantong_transfusi">
                    <div class="text-center py-5 bg-white rounded-3 border">
                        <div class="spinner-border text-danger" role="status"></div>
                        <p class="text-muted small mt-2 mb-0">Memuat riwayat transfusi darah...</p>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer justify-content-between py-2 px-3 bg-white border-top">
                <div class="small text-muted">
                    <i class="bi bi-person-check text-primary me-1"></i>Petugas login: <strong
                        class="text-dark">{{ session()->get('pegawai')->nama ?? '-' }}</strong>
                    ({{ session()->get('pegawai')->nik ?? '-' }})
                </div>
                <div>
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL FORM KANTONG DARAH (MASTER) --}}
<div class="modal fade" id="modalFormKantongTransfusi" data-bs-focus="false" tabindex="-1"
    aria-labelledby="modalFormKantongTransfusiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white py-2 px-3">
                <h5 class="modal-title fs-6 fw-bold" id="modalFormKantongTransfusiLabel">
                    <i class="bi bi-droplet-fill me-1"></i> Registrasi Kantong Darah (Transfusi)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <form id="formKantongTransfusi" autocomplete="off">
                    <input type="hidden" name="id" id="kantong_id">
                    <input type="hidden" name="no_rawat" id="kantong_no_rawat">

                    <div class="row g-2">
                        <div class="col-md-3 col-6">
                            <label class="form-label small fw-bold mb-1">Transfusi Ke- <span
                                    class="text-danger">*</span></label>
                            <input type="number" min="1" name="transfusi_ke" id="kantong_transfusi_ke"
                                class="form-control form-control-sm  fw-bold" value="1" required>
                        </div>
                        <div class="col-md-5 col-6">
                            <label class="form-label small fw-bold mb-1">Nomor Kantong Darah <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="no_kantong" id="kantong_no_kantong"
                                class="form-control form-control-sm  fw-bold" placeholder="Nomor barcode / kantong"
                                required>
                        </div>
                        <div class="col-md-4 col-12">
                            <label class="form-label small fw-bold mb-1">Status Transfusi <span
                                    class="text-danger">*</span></label>
                            <select name="status" id="kantong_status" class="form-select form-select-sm" required>
                                <option value="Berjalan">Berjalan (Sedang Transfusi)</option>
                                <option value="Selesai">Selesai</option>
                                <option value="Dihentikan Reaksi">Dihentikan Karena Reaksi</option>
                            </select>
                        </div>

                        <div class="col-md-6 col-12">
                            <label class="form-label small fw-bold mb-1">Jenis Darah / Komponen <span
                                    class="text-danger">*</span></label>
                            <input list="list_jenis_darah_master" name="jenis_darah" id="kantong_jenis_darah"
                                class="form-control form-control-sm" placeholder="Contoh: PRC / WB / TC" required>
                            <datalist id="list_jenis_darah_master">
                                <option value="PRC (Packed Red Cells)">
                                <option value="WB (Whole Blood)">
                                <option value="TC (Thrombocyte Concentrate)">
                                <option value="FFP (Fresh Frozen Plasma)">
                                <option value="Cryoprecipitate">
                                <option value="Leucodepleted PRC">
                            </datalist>
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label small fw-bold mb-1">Golongan Darah <span
                                    class="text-danger">*</span></label>
                            <select name="golongan_darah" id="kantong_golongan_darah"
                                class="form-select form-select-sm" required>
                                <option value="-">-</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="AB">AB</option>
                                <option value="O">O</option>
                            </select>
                            <small class="text-muted d-block mt-0.5" id="info_gol_darah_status_pasien"
                                style="font-size: 10px;"></small>
                        </div>
                        <div class="col-md-3 col-6">
                            <label class="form-label small fw-bold mb-1">Rhesus <span
                                    class="text-danger">*</span></label>
                            <select name="rhesus" id="kantong_rhesus" class="form-select form-select-sm" required>
                                <option value="+">Positif (+)</option>
                                <option value="-">Negatif (-)</option>
                                <option value="Tidak Tahu">Tidak Tahu</option>
                            </select>
                        </div>

                        <div class="col-md-4 col-12">
                            <label class="form-label small mb-1">Tgl. Kadaluarsa Darah</label>
                            <input type="date" name="tgl_kadaluarsa" id="kantong_tgl_kadaluarsa"
                                class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4 col-12">
                            <label class="form-label small mb-1">Waktu Penyerahan BDRS/UTD</label>
                            <input type="datetime-local" name="waktu_penyerahan" id="kantong_waktu_penyerahan"
                                class="form-control form-control-sm" placeholder="DD-MM-YYYY HH:mm">
                        </div>
                        <div class="col-md-4 col-12">
                            <label class="form-label small mb-1">Nama Penerima Darah</label>
                            <select name="penerima_darah" id="kantong_penerima_darah" class="select2 w-100"
                                data-dropdown-parent="#modalFormKantongTransfusi"></select>
                        </div>

                        <div class="col-md-6 col-12">
                            <label class="form-label small fw-bold mb-1 text-danger">
                                <i class="bi bi-clock me-1"></i> Waktu Mulai Transfusi Digantung <span
                                    class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-sm">
                                <input type="text" name="waktu_transfusi" id="kantong_waktu_transfusi"
                                    class="form-control form-control-sm  fw-bold" placeholder="DD-MM-YYYY HH:mm"
                                    required>
                                <button class="btn btn-outline-danger" type="button"
                                    onclick="setWaktuMulaiKantongSekarang()">
                                    <i class="bi bi-arrow-clockwise"></i> Sekarang
                                </button>
                            </div>
                        </div>

                        <div class="col-12 mt-2">
                            <div class="p-2.5 rounded bg-light border p-3">
                                <div class="fw-bold small text-secondary mb-2">
                                    <i class="bi bi-people-fill text-primary me-1"></i> Verifikasi Double Check Saat
                                    Gantung Kantong Darah:
                                </div>
                                <div class="row g-2">
                                    <div class="col-md-6 col-12">
                                        <label class="form-label small mb-1">Perawat Pelaksana 1 <span
                                                class="text-danger">*</span></label>
                                        <select name="petugas_1" id="kantong_petugas_1" class="select2 w-100"
                                            data-dropdown-parent="#modalFormKantongTransfusi"></select>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <label class="form-label small mb-1">Perawat Double Check 2 <span
                                                class="text-danger">*</span></label>
                                        <select name="petugas_2" id="kantong_petugas_2" class="select2 w-100"
                                            data-dropdown-parent="#modalFormKantongTransfusi"></select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Status Validasi / Konfirmasi Dokter DPJP (Read-Only, dilakukan oleh DPJP via Notifikasi) -->
                        <div class="col-12 mt-2">
                            <div class="rounded bg-primary bg-opacity-10 border border-primary border-opacity-25 p-2.5"
                                id="box_status_konfirmasi_dpjp_form">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="fw-bold small text-primary">
                                        <i class="bi bi-shield-check me-1"></i> Status Validasi Dokter DPJP
                                    </div>
                                    <span class="badge bg-warning text-dark" id="badge_status_dpjp_form">Menunggu
                                        Konfirmasi DPJP</span>
                                </div>
                                <div class="small text-muted mt-1" id="ket_status_dpjp_form"
                                    style="font-size: 11px;">
                                    Setelah kantong disimpan, notifikasi otomatis akan dikirim ke akun Dokter DPJP
                                    pasien untuk melakukan konfirmasi &amp; validasi elektronik.
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer py-2 px-3 bg-light justify-content-between">
                <button type="button" class="btn btn-outline-danger btn-sm" id="btnHapusKantongForm"
                    onclick="hapusKantongDariForm()" style="display:none;">
                    <i class="bi bi-trash me-1"></i> Hapus Kantong Ini
                </button>
                <div class="d-flex align-items-center gap-2 ms-auto">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary btn-sm fw-bold px-3"
                        onclick="simpanKantongTransfusi()">
                        <i class="bi bi-save me-1"></i> Simpan Kantong
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL FORM OBSERVASI BERKALA (DETAIL) --}}
<div class="modal fade" id="modalFormObservasiTransfusi" data-bs-focus="false" tabindex="-1"
    aria-labelledby="modalFormObservasiTransfusiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white py-2 px-3">
                <div>
                    <h5 class="modal-title fs-6 fw-bold" id="modalFormObservasiTransfusiLabel">
                        <i class="bi bi-activity text-danger me-1"></i> Input Pemantauan Klinis Observasi (RM.60)
                    </h5>
                    <small class="text-white-50" id="obs_header_kantong_info">Kantong: -</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <form id="formObservasiTransfusi" autocomplete="off">
                    <input type="hidden" name="id" id="obs_id">
                    <input type="hidden" name="transfusi_id" id="obs_transfusi_id">

                    <!-- Waktu & Periode Observasi -->
                    <div class="row g-2 mb-3">
                        <div class="col-md-5 col-12">
                            <label class="form-label small fw-bold mb-1 text-danger">
                                <i class="bi bi-calendar-event me-1"></i> Tanggal & Jam Monitoring <span
                                    class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-sm">
                                <input type="text" name="tgl_monitoring" id="obs_tgl_monitoring"
                                    class="form-control form-control-sm  fw-bold" placeholder="DD-MM-YYYY HH:mm:ss"
                                    required>
                                <button class="btn btn-outline-danger" type="button"
                                    onclick="setWaktuObservasiSekarang()">
                                    <i class="bi bi-arrow-clockwise"></i> Sekarang
                                </button>
                            </div>
                        </div>
                        <div class="col-md-4 col-12">
                            <label class="form-label small fw-bold mb-1">Periode / Waktu Observasi <span
                                    class="text-danger">*</span></label>
                            <select name="waktu_observasi" id="obs_waktu_observasi"
                                class="form-select form-select-sm fw-bold" required>
                                <option value="Sebelum Transfusi">Sebelum Transfusi (Baseline)</option>
                                <option value="15-30 Menit Transfusi">15 - 30 Menit Transfusi (Kritis)</option>
                                <option value="2 Jam Transfusi">2 Jam Transfusi</option>
                                <option value="2 Jam Pasca Transfusi">2 Jam Pasca Transfusi (Selesai)</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-3 col-12">
                            <label class="form-label small fw-bold mb-1">Keadaan Umum</label>
                            <select name="keadaan_umum" id="obs_keadaan_umum" class="form-select form-select-sm">
                                <option value="Baik" selected>Baik</option>
                                <option value="Sedang">Sedang</option>
                                <option value="Lemah">Lemah</option>
                                <option value="Gelisah">Gelisah</option>
                                <option value="Memburuk">Memburuk</option>
                            </select>
                        </div>
                    </div>

                    <!-- Tanda-Tanda Vital Pasien -->
                    <div class="p-2.5 rounded-3 bg-light border mb-3">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2 p-2">
                            <div class="fw-bold small text-secondary">
                                <i class="bi bi-heart-pulse-fill text-danger me-1"></i> Tanda-Tanda Vital & Pengukuran
                                Cairan:
                            </div>
                            {{-- <button type="button" class="btn btn-outline-primary btn-sm py-0.5 px-2" onclick="bukaModalPilihTtvTransfusi()" style="font-size: 11px;">
                                <i class="bi bi-search me-1"></i> Tarik TTV dari CPPT
                            </button> --}}
                        </div>
                        <div class="row g-2 p-2">
                            <div class="col-md-2 col-6">
                                <label class="form-label small mb-1">Suhu (°C)</label>
                                <div class="input-group input-group-sm">
                                    <input type="number" step="0.1" name="suhu" id="obs_suhu"
                                        class="form-control form-control-sm" placeholder="36.5">
                                    <span class="input-group-text">°C</span>
                                </div>
                            </div>
                            <div class="col-md-2 col-6">
                                <label class="form-label small mb-1">Nadi (x/mnt)</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" name="nadi" id="obs_nadi"
                                        class="form-control form-control-sm" placeholder="80">
                                    <span class="input-group-text">x/m</span>
                                </div>
                            </div>
                            <div class="col-md-2 col-6">
                                <label class="form-label small mb-1">Tekanan Darah</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" name="tensi" id="obs_tensi"
                                        class="form-control form-control-sm" placeholder="120/80">
                                    <span class="input-group-text">mmHg</span>
                                </div>
                            </div>
                            <div class="col-md-2 col-6">
                                <label class="form-label small mb-1">Respirasi (x/mnt)</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" name="respirasi" id="obs_respirasi"
                                        class="form-control form-control-sm" placeholder="20">
                                    <span class="input-group-text">x/m</span>
                                </div>
                            </div>
                            <div class="col-md-2 col-6">
                                <label class="form-label small mb-1">Volume Urin</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" name="volume_urin" id="obs_volume_urin"
                                        class="form-control form-control-sm" placeholder="100">
                                    <span class="input-group-text">ml</span>
                                </div>
                            </div>
                            <div class="col-md-2 col-6">
                                <label class="form-label small mb-1">Warna Urin</label>
                                <input type="text" name="warna_urin" id="obs_warna_urin"
                                    class="form-control form-control-sm" placeholder="Kuning jernih">
                            </div>
                        </div>
                    </div>

                    <!-- Gejala & Tanda Reaksi Transfusi -->
                    <div class="transfusi-section-card mb-3">
                        <div class="transfusi-section-header">
                            <span><i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> Gejala & Tanda
                                Reaksi Transfusi yang Ditemukan (*)</span>
                            <span class="text-danger small fw-normal"><strong class="text-danger">(**)</strong>
                                Hubungi DPJP Segera</span>
                        </div>
                        <div class="transfusi-section-body">
                            <div class="row g-2">
                                <div class="col-md-4 col-sm-6">
                                    <label class="reaksi-check-card w-100">
                                        <input type="checkbox" name="reaksi_urtikaria" id="obs_reaksi_urtikaria"
                                            value="1">
                                        <span class="small">Urtikaria / Biduran</span>
                                    </label>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label class="reaksi-check-card w-100">
                                        <input type="checkbox" name="reaksi_demam" id="obs_reaksi_demam"
                                            value="1">
                                        <span class="small">Demam / Menggigil</span>
                                    </label>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label class="reaksi-check-card w-100">
                                        <input type="checkbox" name="reaksi_gatal" id="obs_reaksi_gatal"
                                            value="1">
                                        <span class="small">Gatal-gatal (Pruritus)</span>
                                    </label>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label class="reaksi-check-card w-100">
                                        <input type="checkbox" name="reaksi_takikardi" id="obs_reaksi_takikardi"
                                            value="1">
                                        <span class="small">Takikardi (Nadi Cepat)</span>
                                    </label>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label class="reaksi-check-card w-100">
                                        <input type="checkbox" name="reaksi_nyeri_dada" id="obs_reaksi_nyeri_dada"
                                            value="1">
                                        <span class="small">Nyeri Dada</span>
                                    </label>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label class="reaksi-check-card w-100">
                                        <input type="checkbox" name="reaksi_nyeri_kepala"
                                            id="obs_reaksi_nyeri_kepala" value="1">
                                        <span class="small">Nyeri Kepala / Pusing</span>
                                    </label>
                                </div>

                                <!-- Reaksi Berat (**) -->
                                <div class="col-md-4 col-sm-6">
                                    <label class="reaksi-check-card danger-alert w-100">
                                        <input type="checkbox" name="reaksi_syok" id="obs_reaksi_syok"
                                            value="1">
                                        <span class="small fw-bold text-danger">Syok (**)</span>
                                    </label>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label class="reaksi-check-card danger-alert w-100">
                                        <input type="checkbox" name="reaksi_sesak_napas" id="obs_reaksi_sesak_napas"
                                            value="1">
                                        <span class="small fw-bold text-danger">Sesak Napas (**)</span>
                                    </label>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <label class="reaksi-check-card danger-alert w-100">
                                        <input type="checkbox" name="reaksi_hematuria" id="obs_reaksi_hematuria"
                                            value="1">
                                        <span class="small fw-bold text-danger">Hematuria / Urine Merah (**)</span>
                                    </label>
                                </div>

                                <div class="col-md-6 mt-2">
                                    <label class="form-label small mb-1">Gejala Reaksi Lainnya</label>
                                    <textarea name="gejala_lain" id="obs_gejala_lain" rows="2" class="form-control form-control-sm"
                                        placeholder="Tuliskan tanda atau keluhan lain jika ada..."></textarea>
                                </div>
                                <div class="col-md-6 mt-2">
                                    <label class="form-label small mb-1">Keterangan Evaluasi / Instruksi Dokter</label>
                                    <textarea name="keterangan_evaluasi" id="obs_keterangan_evaluasi" rows="2"
                                        class="form-control form-control-sm" placeholder="Instruksi penanganan dokter bila ditemukan reaksi..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Petugas Pelaksana Observasi & Pelaporan ke DPJP -->
                    <div class="row g-2 mb-3">
                        <div class="col-md-6 col-12">
                            <label class="form-label small fw-bold mb-1">Petugas / Perawat Pelaksana Observasi</label>
                            <select name="nip_petugas" id="obs_nip_petugas" class="select2 w-100"
                                data-dropdown-parent="#modalFormObservasiTransfusi"></select>
                        </div>
                        <div class="col-md-6 col-12">
                            <label class="form-label small fw-bold mb-1">Pelaporan ke Dokter DPJP</label>
                            <div class="input-group input-group-sm">
                                <div class="input-group-text">
                                    <input class="form-check-input mt-0" type="checkbox" name="lapor_dokter"
                                        id="obs_lapor_dokter" value="Sudah"
                                        onchange="toggleLaporDokterObs(this.checked)">
                                </div>
                                <span class="input-group-text bg-light text-dark small">Telah Lapor DPJP</span>
                                <input type="datetime-local" name="waktu_lapor" id="obs_waktu_lapor"
                                    class="form-control " placeholder="dd-mm-yyyy hh:ii">
                            </div>
                        </div>
                    </div>

                    <!-- Switch Sinkron CPPT -->
                    <div class="p-2.5 rounded-3 bg-light border">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="sinkron_cppt"
                                id="obs_sinkron_cppt" value="1" checked>
                            <label class="form-check-label small fw-bold text-dark" for="obs_sinkron_cppt">
                                <i class="bi bi-journal-medical text-primary me-1"></i> Salin dan sinkronkan hasil
                                observasi ini ke CPPT Ranap (SOAP)
                            </label>
                            <div class="text-muted small" style="font-size: 11px;">
                                Menyimpan ringkasan S-O-A-P monitoring transfusi ke lembar CPPT agar terbaca langsung
                                oleh Dokter DPJP.
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer py-2 px-3 bg-light justify-content-between">
                <button type="button" class="btn btn-outline-danger btn-sm" id="btnHapusObsForm"
                    onclick="hapusObservasiDariForm()" style="display:none;">
                    <i class="bi bi-trash me-1"></i> Hapus Observasi Ini
                </button>
                <div class="d-flex align-items-center gap-2 ms-auto">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary btn-sm fw-bold px-3"
                        onclick="simpanObservasiTransfusi()">
                        <i class="bi bi-save me-1"></i> Simpan Observasi
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL PILIH TTV DARI CPPT RANAP --}}
<div class="modal fade" id="modalPilihTtvTransfusi" data-bs-focus="false" tabindex="-1"
    aria-labelledby="modalPilihTtvTransfusiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light py-2 px-3">
                <h5 class="modal-title fs-6 fw-bold" id="modalPilihTtvTransfusiLabel">
                    <i class="bi bi-clipboard2-pulse text-danger me-1"></i> Pilih TTV dari Catatan CPPT Ranap
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Suhu</th>
                                <th>Nadi</th>
                                <th>Tensi</th>
                                <th>Respirasi</th>
                                <th>Petugas</th>
                                <th class="text-center" style="width: 70px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyPemeriksaanRanapTransfusi">
                            <tr>
                                <td colspan="8" class="text-center text-muted py-3">Memuat data pemeriksaan CPPT...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer py-1.5 px-3 bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('script')
    <script>
        let daftarMasterTransfusi = [];
        let dataPasienTransfusi = null;

        function getWaktuSekarangFormatted() {
            if (typeof moment === 'function') {
                return moment().format('DD-MM-YYYY HH:mm:ss');
            }
            const now = new Date();
            const pad = (n) => String(n).padStart(2, '0');
            return `${pad(now.getDate())}-${pad(now.getMonth() + 1)}-${now.getFullYear()} ${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
        }

        function setWaktuMulaiKantongSekarang() {
            if (typeof moment === 'function') {
                $('#kantong_waktu_transfusi').val(moment().format('DD-MM-YYYY HH:mm'));
            } else {
                $('#kantong_waktu_transfusi').val(getWaktuSekarangFormatted().substring(0, 16));
            }
        }

        function setWaktuObservasiSekarang() {
            $('#obs_tgl_monitoring').val(getWaktuSekarangFormatted());
        }

        function initSelect2PetugasGeneric(elemId, dropdownParentId, defaultNik = '', defaultNama = '') {
            $(elemId).select2({
                dropdownParent: $(dropdownParentId),
                ajax: {
                    url: "{{ route('petugas.cari') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: $.map(data, function(item) {
                                return {
                                    id: item.nip,
                                    text: item.nama + ' (' + (item.departemen || item.nip) + ')'
                                };
                            })
                        };
                    },
                    cache: true
                },
                placeholder: 'Pilih Perawat / Petugas',
                allowClear: true
            });

            if (defaultNik && defaultNama) {
                let opt = new Option(defaultNama, defaultNik, true, true);
                $(elemId).empty().append(opt).trigger('change');
            } else {
                $(elemId).empty().val(null).trigger('change');
            }
        }

        /**
         * Buka Modal Utama Monitoring Transfusi Darah
         */
        function showModalMonitoringTransfusi(no_rawat) {
            $('#info_transfusi_no_rawat').text(no_rawat || '-');
            $('#info_transfusi_nm_pasien').text('Memuat data...');
            $('#info_transfusi_no_rkm_medis').text('-');
            $('#info_transfusi_jk').text('-');
            $('#info_transfusi_tgl_lahir').text('-');
            $('#info_transfusi_usia_rawat').text('-');
            $('#info_transfusi_alamat').text('-');
            $('#info_transfusi_dpjp').text('-');
            $('#info_transfusi_diagnosa_awal').text('-');
            $('#info_transfusi_gol_darah').text('-');

            getRegPeriksa(no_rawat).done((response) => {
                const {
                    pasien,
                    tgl_registrasi,
                    dokter
                } = response;

                let umurObj = (pasien && pasien.tgl_lahir) ? hitungUmurDaftar(pasien.tgl_lahir, tgl_registrasi) : {
                    tahun: 0,
                    bulan: 0,
                    hari: 0
                };
                let umurText = `${umurObj.tahun} Th ${umurObj.bulan} Bln ${umurObj.hari} Hari`;

                const golDarahPasien = (pasien?.gol_darah || '-').trim();
                dataPasienTransfusi = {
                    ...pasien,
                    gol_darah: golDarahPasien,
                    kd_dokter: response.kd_dokter || dokter?.kd_dokter || '',
                    nm_dokter: dokter?.nm_dokter || '',
                    umurText: umurText
                };

                $('#info_transfusi_gol_darah').text(golDarahPasien || '-');

                $('#info_transfusi_no_rawat').text(no_rawat || '-');
                $('#info_transfusi_no_rkm_medis').text(pasien?.no_rkm_medis || response.no_rkm_medis || '-');
                $('#info_transfusi_nm_pasien').text(pasien?.nm_pasien || '-');

                const jk = pasien?.jk || '';
                const jkLabel = jk === 'L' ? 'Laki-laki' : (jk === 'P' ? 'Perempuan' : (jk || '-'));
                $('#info_transfusi_jk').text(jkLabel);

                if (jk === 'L') {
                    $('#info_transfusi_avatar').html('<i class="bi bi-gender-male text-primary"></i>');
                    $('#info_transfusi_badge_jk')
                        .removeClass('bg-danger-subtle text-danger border-danger-subtle')
                        .addClass('bg-primary-subtle text-primary border-primary-subtle')
                        .html('<i class="bi bi-gender-male me-1"></i>Laki-laki')
                        .show();
                } else if (jk === 'P') {
                    $('#info_transfusi_avatar').html('<i class="bi bi-gender-female text-danger"></i>');
                    $('#info_transfusi_badge_jk')
                        .removeClass('bg-primary-subtle text-primary border-primary-subtle')
                        .addClass('bg-danger-subtle text-danger border-danger-subtle')
                        .html('<i class="bi bi-gender-female me-1"></i>Perempuan')
                        .show();
                } else {
                    $('#info_transfusi_avatar').html('<i class="bi bi-person-fill text-secondary"></i>');
                    $('#info_transfusi_badge_jk').hide();
                }

                let tglLahirFormatted = '-';
                if (pasien?.tgl_lahir) {
                    tglLahirFormatted = (typeof formatTanggal === 'function') ? formatTanggal(pasien.tgl_lahir) : (
                        typeof splitTanggal === 'function' ? splitTanggal(pasien.tgl_lahir) : pasien.tgl_lahir);
                }
                $('#info_transfusi_tgl_lahir').text(tglLahirFormatted);
                $('#info_transfusi_usia_rawat').text(umurText);

                let fullAlamat = pasien?.alamat || '-';
                if (pasien?.kelurahan?.nm_kel) fullAlamat += ', ' + pasien.kelurahan.nm_kel;
                if (pasien?.kecamatan?.nm_kec) fullAlamat += ', ' + pasien.kecamatan.nm_kec;
                if (pasien?.kabupaten?.nm_kab) fullAlamat += ', ' + pasien.kabupaten.nm_kab;
                $('#info_transfusi_alamat').text(fullAlamat);

                let dpjpNama = dokter?.nm_dokter || response.dokter?.nm_dokter || '-';
                $('#info_transfusi_dpjp').text(dpjpNama);

                let diagnosaAwal = '-';
                if (response.kamar_inap && response.kamar_inap.length > 0) {
                    diagnosaAwal = response.kamar_inap[0].diagnosa_awal || '-';
                }
                if (diagnosaAwal === '-' && response.diagnosa_awal) {
                    diagnosaAwal = response.diagnosa_awal;
                }
                $('#info_transfusi_diagnosa_awal').text(diagnosaAwal);
            });

            loadRiwayatTransfusi(no_rawat);
            $('#modalMonitoringTransfusiDarah').modal('show');
        }

        /**
         * Load Riwayat Transfusi (Master-Detail One-to-Many)
         */
        function loadRiwayatTransfusi(no_rawat) {
            $('#container_list_kantong_transfusi').html(`
                <div class="text-center py-5 bg-white rounded-3 border">
                    <div class="spinner-border text-danger" role="status"></div>
                    <p class="text-muted small mt-2 mb-0">Memuat riwayat kantong dan observasi transfusi...</p>
                </div>
            `);

            $.ajax({
                url: "{{ route('transfusi-darah.get') }}",
                type: 'GET',
                data: {
                    no_rawat: no_rawat
                },
                dataType: 'json',
                success: function(data) {
                    daftarMasterTransfusi = data || [];
                    $('#badge_total_kantong').text(`${daftarMasterTransfusi.length} Kantong`);
                    renderMasterDetailKantong(daftarMasterTransfusi);
                    evaluasiNotifikasiOneToMany(daftarMasterTransfusi);
                },
                error: function(xhr) {
                    $('#container_list_kantong_transfusi').html(`
                        <div class="alert alert-danger py-3 text-center mb-0">
                            <i class="bi bi-exclamation-triangle me-1"></i> Gagal memuat data transfusi darah.
                        </div>
                    `);
                }
            });
        }

        /**
         * Evaluasi Notifikasi Keterlambatan dan Status Transfusi
         */
        function evaluasiNotifikasiOneToMany(kantongList) {
            const container = $('#transfusi_notif_container');

            if (!kantongList || kantongList.length === 0) {
                container.html(`
                    <div class="transfusi-notif-box is-empty">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-info-circle text-primary fs-5"></i>
                            <div>
                                <strong class="small d-block">Belum Ada Transfusi Darah</strong>
                                <span class="small text-muted">Pasien ini belum memiliki riwayat kantong transfusi darah. Klik tombol <strong>"Tambah Kantong Darah Baru"</strong> untuk memulai.</span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm fw-bold" onclick="bukaModalFormKantong()">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Kantong ke-1
                        </button>
                    </div>
                `);
                return;
            }

            // Cari kantong yang statusnya 'Berjalan' atau kantong terakhir
            const activeKantong = kantongList.find(k => k.status === 'Berjalan') || kantongList[kantongList.length - 1];
            const details = activeKantong.details || [];
            const stages = details.map(d => d.waktu_observasi);

            const hasSebelum = stages.includes('Sebelum Transfusi');
            const has15m = stages.includes('15-30 Menit Transfusi');
            const has2h = stages.includes('2 Jam Transfusi');
            const has2hPost = stages.includes('2 Jam Pasca Transfusi');

            let html = '';
            if (!hasSebelum) {
                html = `
                    <div class="transfusi-notif-box is-warning shadow-sm">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-exclamation-triangle-fill text-warning fs-4"></i>
                            <div>
                                <strong class="small d-block text-danger">PERHATIAN: Transfusi ke-${activeKantong.transfusi_ke} (Kantong: ${activeKantong.no_kantong})</strong>
                                <span class="small">Observasi baseline <strong>Sebelum Transfusi</strong> belum diinput.</span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-danger btn-sm fw-bold px-3 py-1" onclick="bukaModalFormObservasi(${activeKantong.id}, 'Sebelum Transfusi')">
                            <i class="bi bi-stopwatch me-1"></i> Input Sebelum Transfusi
                        </button>
                    </div>
                `;
            } else if (!has15m) {
                html = `
                    <div class="transfusi-notif-box is-warning shadow-sm">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-exclamation-triangle-fill text-danger fs-4"></i>
                            <div>
                                <strong class="small d-block text-danger">PERHATIAN KRITIS: Transfusi ke-${activeKantong.transfusi_ke} (Kantong: ${activeKantong.no_kantong})</strong>
                                <span class="small">Observasi krusial <strong>15–30 Menit Transfusi</strong> belum dicatat. Segera evaluasi tanda vital dan reaksi akut pasien.</span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-danger btn-sm fw-bold px-3 py-1" onclick="bukaModalFormObservasi(${activeKantong.id}, '15-30 Menit Transfusi')">
                            <i class="bi bi-stopwatch me-1"></i> Input Observasi 15-30 Mnt
                        </button>
                    </div>
                `;
            } else if (!has2h) {
                html = `
                    <div class="transfusi-notif-box is-info shadow-sm">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-clock-history text-primary fs-4"></i>
                            <div>
                                <strong class="small d-block">Jadwal Monitoring: Transfusi ke-${activeKantong.transfusi_ke} (Kantong: ${activeKantong.no_kantong})</strong>
                                <span class="small">Observasi 15-30 menit telah tercatat. Jadwal berikutnya: <strong>2 Jam Saat Transfusi</strong>.</span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary btn-sm fw-bold px-3 py-1" onclick="bukaModalFormObservasi(${activeKantong.id}, '2 Jam Transfusi')">
                            <i class="bi bi-stopwatch me-1"></i> Input Observasi 2 Jam
                        </button>
                    </div>
                `;
            } else if (!has2hPost) {
                html = `
                    <div class="transfusi-notif-box is-info shadow-sm">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-clock-history text-primary fs-4"></i>
                            <div>
                                <strong class="small d-block">Jadwal Evaluasi Akhir: Transfusi ke-${activeKantong.transfusi_ke} (Kantong: ${activeKantong.no_kantong})</strong>
                                <span class="small">Transfusi telah berjalan. Jadwal berikutnya: <strong>2 Jam Pasca Transfusi</strong> untuk menutup pemantauan kantong ini.</span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary btn-sm fw-bold px-3 py-1" onclick="bukaModalFormObservasi(${activeKantong.id}, '2 Jam Pasca Transfusi')">
                            <i class="bi bi-check2-circle me-1"></i> Input 2 Jam Pasca Transfusi
                        </button>
                    </div>
                `;
            } else {
                html = `
                    <div class="transfusi-notif-box is-success shadow-sm">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-success fs-4"></i>
                            <div>
                                <strong class="small d-block text-success">Transfusi ke-${activeKantong.transfusi_ke} (Kantong: ${activeKantong.no_kantong}) Observasi Lengkap</strong>
                                <span class="small">Seluruh 4 tahapan observasi telah lengkap dipantau. Siap untuk transfusi kantong berikutnya jika diperlukan.</span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-success btn-sm fw-bold px-3 py-1" onclick="bukaModalFormKantong(${activeKantong.transfusi_ke + 1})">
                            <i class="bi bi-plus-circle me-1"></i> Mulai Kantong Ke-${activeKantong.transfusi_ke + 1}
                        </button>
                    </div>
                `;
            }

            container.html(html);
        }

        /**
         * Render Kartu Master Kantong beserta Detail Observasi
         */
        function renderMasterDetailKantong(kantongList) {
            const container = $('#container_list_kantong_transfusi');

            if (!kantongList || kantongList.length === 0) {
                container.html(`
                    <div class="text-center py-5 bg-white rounded-3 border">
                        <i class="bi bi-droplet text-danger" style="font-size: 3rem;"></i>
                        <h6 class="fw-bold mt-2 text-dark">Belum Ada Transfusi Darah Terdaftar</h6>
                        <p class="text-muted small">Klik tombol "Tambah Kantong Darah Baru" di atas untuk mendaftarkan transfusi darah pertama pasien.</p>
                        <button type="button" class="btn btn-danger btn-sm fw-bold px-3" onclick="bukaModalFormKantong(1)">
                            <i class="bi bi-plus-circle me-1"></i> Daftarkan Kantong Pertama
                        </button>
                    </div>
                `);
                return;
            }

            let html = '';
            kantongList.forEach(function(kantong) {
                const details = kantong.details || [];
                const stages = details.map(d => d.waktu_observasi);

                // Status kantong badge
                let statusBadge = '<span class="badge bg-primary">Berjalan</span>';
                if (kantong.status === 'Selesai') statusBadge =
                    '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Selesai</span>';
                if (kantong.status === 'Dihentikan Reaksi') statusBadge =
                    '<span class="badge bg-danger"><i class="bi bi-exclamation-triangle me-1"></i>Dihentikan (Reaksi)</span>';

                // Format Waktu
                const tglMulai = kantong.waktu_transfusi ? (typeof moment === 'function' ? moment(kantong
                    .waktu_transfusi).format('DD-MM-YYYY HH:mm') : kantong.waktu_transfusi) : '-';
                const tglExpired = kantong.tgl_kadaluarsa ? (typeof moment === 'function' ? moment(kantong
                    .tgl_kadaluarsa).format('DD-MM-YYYY') : kantong.tgl_kadaluarsa) : '-';
                const p1 = kantong.petugas1?.nama || kantong.petugas_1 || '-';
                const p2 = kantong.petugas2?.nama || kantong.petugas_2 || '-';

                // Render Baris Observasi
                let obsRows = '';
                if (details.length === 0) {
                    obsRows =
                        `<tr><td colspan="7" class="text-center text-muted py-3">Belum ada baris observasi untuk kantong ini. Klik tombol <strong>+ Input Observasi</strong> di kanan atas kartu.</td></tr>`;
                } else {
                    details.forEach(function(obs, idx) {
                        const tglMon = obs.tgl_monitoring ? (typeof moment === 'function' ? moment(obs
                            .tgl_monitoring).format('DD-MM-YYYY HH:mm:ss') : obs.tgl_monitoring) : '-';
                        const tglIn = obs.created_at ? (typeof moment === 'function' ? moment(obs
                            .created_at).format('DD-MM-YYYY HH:mm') : obs.created_at) : '-';

                        // Vitals
                        let vitals = [];
                        if (obs.tensi) vitals.push(`<span class="badge-vital">TD: ${obs.tensi}</span>`);
                        if (obs.nadi) vitals.push(`<span class="badge-vital">N: ${obs.nadi}x/m</span>`);
                        if (obs.suhu) vitals.push(`<span class="badge-vital">S: ${obs.suhu}°C</span>`);
                        if (obs.respirasi) vitals.push(
                            `<span class="badge-vital">RR: ${obs.respirasi}x/m</span>`);
                        if (obs.volume_urin) vitals.push(
                            `<span class="badge-vital">Urin: ${obs.volume_urin}ml</span>`);
                        let vitalHtml = vitals.length > 0 ? vitals.join('') :
                            '<span class="text-muted">-</span>';

                        // Reaksi
                        let hasReaksi = (
                            obs.reaksi_urtikaria == '1' || obs.reaksi_demam == '1' || obs
                            .reaksi_gatal == '1' ||
                            obs.reaksi_takikardi == '1' || obs.reaksi_nyeri_dada == '1' || obs
                            .reaksi_nyeri_kepala == '1' ||
                            obs.reaksi_syok == '1' || obs.reaksi_sesak_napas == '1' || obs
                            .reaksi_hematuria == '1' ||
                            (obs.gejala_lain && obs.gejala_lain.trim() !== '')
                        );

                        let reaksiBadge = hasReaksi ?
                            '<span class="badge bg-danger text-white"><i class="bi bi-exclamation-triangle-fill me-1"></i>Ada Reaksi</span>' :
                            '<span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-check-circle me-1"></i>Aman</span>';

                        const perawatObs = obs.petugas?.nama || obs.nip_petugas || '-';

                        // Badge Periode
                        let badgeClass = 'bg-secondary';
                        if (obs.waktu_observasi === 'Sebelum Transfusi') badgeClass = 'bg-info text-dark';
                        else if (obs.waktu_observasi === '15-30 Menit Transfusi') badgeClass = 'bg-primary';
                        else if (obs.waktu_observasi === '2 Jam Transfusi') badgeClass =
                            'bg-warning text-dark';
                        else if (obs.waktu_observasi === '2 Jam Pasca Transfusi') badgeClass = 'bg-success';

                        obsRows += `
                            <tr>
                                <td class="text-center ">${idx + 1}</td>
                                <td>
                                    <strong class=" text-dark">${tglMon}</strong>
                                    <div class="small text-muted " style="font-size: 10.5px;">Input: ${tglIn}</div>
                                </td>
                                <td>
                                    <span class="badge ${badgeClass} badge-tahap">${obs.waktu_observasi}</span>
                                </td>
                                <td>${vitalHtml}</td>
                                <td>${reaksiBadge}</td>
                                <td class="small"><strong>${perawatObs}</strong></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-outline-primary btn-sm py-0.5 px-1.5" onclick="editObservasi(${obs.id})" title="Edit Observasi">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm py-0.5 px-1.5 ms-1" onclick="konfirmasiHapusObservasi(${obs.id})" title="Hapus Observasi">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                    });
                }

                // Tracker Status Tahapan
                const pillSebelum = stages.includes('Sebelum Transfusi') ? 'is-done' : 'is-active';
                const pill15m = stages.includes('15-30 Menit Transfusi') ? 'is-done' : (stages.includes(
                    'Sebelum Transfusi') ? 'is-active' : '');
                const pill2h = stages.includes('2 Jam Transfusi') ? 'is-done' : (stages.includes(
                    '15-30 Menit Transfusi') ? 'is-active' : '');
                const pill2hPost = stages.includes('2 Jam Pasca Transfusi') ? 'is-done' : (stages.includes(
                    '2 Jam Transfusi') ? 'is-active' : '');

                // Status konfirmasi dokter badge
                let dokterBadge =
                    '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle"><i class="bi bi-clock me-1"></i>Belum Konfirmasi DPJP</span>';
                if (kantong.status_konfirmasi_dokter === 'Telah Dikonfirmasi Dokter') {
                    dokterBadge =
                        '<span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-check-circle-fill me-1"></i>Dikonfirmasi DPJP</span>';
                }

                html += `
                    <div class="card-kantong-transfusi" id="card_kantong_${kantong.id}">
                        <!-- Header Kantong -->
                        <div class="card-kantong-header">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="kantong-badge-ke">Transfusi Ke-${kantong.transfusi_ke}</span>
                                <span class="fs-6 fw-bold  text-danger">#${kantong.no_kantong}</span>
                                <span class="badge bg-light text-dark border">${kantong.jenis_darah}</span>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Gol: ${kantong.golongan_darah} (Rh ${kantong.rhesus})</span>
                                ${statusBadge}
                                ${dokterBadge}
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-primary btn-sm fw-bold px-2.5 py-1" onclick="bukaModalFormObservasi(${kantong.id})">
                                    <i class="bi bi-plus-circle me-1"></i> Input Observasi
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm py-1 px-2" onclick="editKantong(${kantong.id})" title="Edit Data Kantong">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-sm py-1 px-2" onclick="cetakPdfTransfusi(${kantong.id})" title="Cetak PDF Kantong Transfusi Ini">
                                    <i class="bi bi-printer"></i>
                                </button>
                                ${window.ERM_CAN_ACCESS_AUDIT ? `<button type="button" class="btn btn-outline-info btn-sm py-1 px-2" onclick="lihatAuditLogTransfusi(${kantong.id})" title="Log Perubahan Kantong Ini">
                                                <i class="bi bi-clock-history"></i>
                                            </button>` : ''}
                                <button type="button" class="btn btn-outline-danger btn-sm py-1 px-2" onclick="konfirmasiHapusKantong(${kantong.id})" title="Hapus Kantong">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Info Meta Kantong -->
                        <div class="px-3 py-2 bg-white border-bottom small text-muted d-flex align-items-center flex-wrap">
                            <div class="kantong-meta-item">
                                <i class="bi bi-clock-play text-primary"></i> Mulai Transfusi: <strong>${tglMulai}</strong>
                            </div>
                            <div class="kantong-meta-item">
                                <i class="bi bi-calendar-x text-warning"></i> Expired: <strong>${tglExpired}</strong>
                            </div>
                            <div class="kantong-meta-item">
                                <i class="bi bi-person-check text-info"></i> Penerima: <strong>${kantong.penerima?.nama || kantong.penerima_darah || '-'}</strong>
                            </div>
                            <div class="kantong-meta-item">
                                <i class="bi bi-shield-check text-success"></i> Double Check: <strong>${p1}</strong> & <strong>${p2}</strong>
                            </div>
                        </div>
                        ${kantong.status_konfirmasi_dokter === 'Telah Dikonfirmasi Dokter' ? `
                                        <div class="px-3 py-1.5 bg-success-subtle border-bottom small text-success d-flex align-items-center flex-wrap gap-2">
                                            <span><i class="bi bi-patch-check-fill me-1"></i> Dikonfirmasi DPJP: <strong>${kantong.dokter_konfirmasi?.nm_dokter || $('#info_transfusi_dpjp').text()}</strong> (${kantong.waktu_konfirmasi_dokter ? moment(kantong.waktu_konfirmasi_dokter).format('DD-MM-YYYY HH:mm') : '-'})</span>
                                            ${kantong.catatan_dokter ? `<span class="text-dark">&bull; Catatan: <em>"${kantong.catatan_dokter}"</em></span>` : ''}
                                        </div>
                                    ` : ''}

                        <!-- Timeline Tracker Tahapan -->
                        <div class="tahap-tracker">
                            <span class="text-muted fw-bold me-1">Tahapan Monitoring:</span>
                            <span class="tahap-pill ${pillSebelum}"><i class="bi ${stages.includes('Sebelum Transfusi') ? 'bi-check-circle-fill text-success' : 'bi-circle'}"></i>Sebelum Transfusi</span>
                            <i class="bi bi-arrow-right text-muted small"></i>
                            <span class="tahap-pill ${pill15m}"><i class="bi ${stages.includes('15-30 Menit Transfusi') ? 'bi-check-circle-fill text-success' : 'bi-circle'}"></i>15-30 Menit</span>
                            <i class="bi bi-arrow-right text-muted small"></i>
                            <span class="tahap-pill ${pill2h}"><i class="bi ${stages.includes('2 Jam Transfusi') ? 'bi-check-circle-fill text-success' : 'bi-circle'}"></i>2 Jam Transfusi</span>
                            <i class="bi bi-arrow-right text-muted small"></i>
                            <span class="tahap-pill ${pill2hPost}"><i class="bi ${stages.includes('2 Jam Pasca Transfusi') ? 'bi-check-circle-fill text-success' : 'bi-circle'}"></i> 2 Jam Pasca</span>
                        </div>

                        <!-- Tabel Observasi (Detail) -->
                        <div class="table-responsive">
                            <table class="table table-hover table-striped table-sm align-middle mb-0 table-transfusi-obs">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 40px;">No</th>
                                        <th>Waktu Monitoring</th>
                                        <th>Tahap Observasi</th>
                                        <th>Tanda-Tanda Vital</th>
                                        <th>Status Reaksi</th>
                                        <th>Perawat Observasi</th>
                                        <th class="text-center" style="width: 80px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${obsRows}
                                </tbody>
                            </table>
                        </div>
                    </div>
                `;
            });

            container.html(html);
        }

        /**
         * Buka Form Registrasi Kantong Baru
         */
        function bukaModalFormKantong(transfusiKe = null) {
            $('#kantong_id').val('');
            $('#kantong_no_rawat').val($('#info_transfusi_no_rawat').text());
            $('#formKantongTransfusi')[0].reset();

            // Tentukan nomor transfusi ke-
            if (transfusiKe) {
                $('#kantong_transfusi_ke').val(transfusiKe);
            } else {
                const nextKe = daftarMasterTransfusi.length > 0 ? (Math.max(...daftarMasterTransfusi.map(k => k
                    .transfusi_ke || 1)) + 1) : 1;
                $('#kantong_transfusi_ke').val(nextKe);
            }

            $('#kantong_status').val('Berjalan');

            // Ambil Golongan Darah otomatis berdasarkan golongan darah di status pasien
            const golStatusPasien = (dataPasienTransfusi?.gol_darah || '-').trim();
            const validGol = ['A', 'B', 'AB', 'O', '-'].includes(golStatusPasien) ? golStatusPasien : '-';
            $('#kantong_golongan_darah').val(validGol);
            if (validGol !== '-') {
                $('#info_gol_darah_status_pasien').html(
                    `<i class="bi bi-check-circle text-success"></i> Dari status pasien (${validGol})`);
            } else {
                $('#info_gol_darah_status_pasien').html(
                    `<i class="bi bi-info-circle"></i> Status pasien belum tercatat (-)`);
            }

            $('#kantong_rhesus').val('+');
            setWaktuMulaiKantongSekarang();

            // Info Read-Only Status Validasi Dokter DPJP
            $('#badge_status_dpjp_form')
                .removeClass('bg-success text-white')
                .addClass('bg-warning text-dark')
                .text('Menunggu Konfirmasi DPJP');
            $('#ket_status_dpjp_form').html(
                'Setelah kantong disimpan, notifikasi otomatis akan dikirim ke akun Dokter DPJP pasien untuk melakukan konfirmasi &amp; validasi elektronik.'
            );

            $('#btnHapusKantongForm').hide();

            // Inisialisasi Petugas & Penerima
            const sessionNik = "{{ session()->get('pegawai')->nik ?? '' }}";
            const sessionNama = "{{ session()->get('pegawai')->nama ?? '' }}";
            initSelect2PetugasGeneric('#kantong_penerima_darah', '#modalFormKantongTransfusi', sessionNik, sessionNama);
            initSelect2PetugasGeneric('#kantong_petugas_1', '#modalFormKantongTransfusi', sessionNik, sessionNama);
            initSelect2PetugasGeneric('#kantong_petugas_2', '#modalFormKantongTransfusi');

            $('#modalFormKantongTransfusi').modal('show');
        }

        /**
         * Edit Data Kantong Darah
         */
        function editKantong(id) {
            const kantong = daftarMasterTransfusi.find(k => k.id == id);
            if (!kantong) return;

            $('#kantong_id').val(kantong.id);
            $('#kantong_no_rawat').val(kantong.no_rawat);
            $('#kantong_transfusi_ke').val(kantong.transfusi_ke);
            $('#kantong_no_kantong').val(kantong.no_kantong);
            $('#kantong_status').val(kantong.status || 'Berjalan');
            $('#kantong_jenis_darah').val(kantong.jenis_darah);

            const golStatusPasien = (dataPasienTransfusi?.gol_darah || '-').trim();
            const golKantong = (kantong.golongan_darah && kantong.golongan_darah !== '-') ? kantong.golongan_darah : (['A',
                'B', 'AB', 'O', '-'
            ].includes(golStatusPasien) ? golStatusPasien : '-');
            $('#kantong_golongan_darah').val(golKantong);
            $('#info_gol_darah_status_pasien').html(`Status pasien: <strong>${golStatusPasien}</strong>`);

            $('#kantong_rhesus').val(kantong.rhesus);

            if (kantong.tgl_kadaluarsa) {
                $('#kantong_tgl_kadaluarsa').val(moment(kantong.tgl_kadaluarsa).format('YYYY-MM-DD'));
            } else {
                $('#kantong_tgl_kadaluarsa').val('');
            }

            if (kantong.waktu_penyerahan) {
                $('#kantong_waktu_penyerahan').val(moment(kantong.waktu_penyerahan).format('YYYY-MM-DDTHH:mm'));
            } else {
                $('#kantong_waktu_penyerahan').val('');
            }

            if (kantong.waktu_transfusi) {
                $('#kantong_waktu_transfusi').val(moment(kantong.waktu_transfusi).format('DD-MM-YYYY HH:mm'));
            } else {
                $('#kantong_waktu_transfusi').val('');
            }

            // Status Read-Only Validasi Dokter DPJP
            const isConfirmed = kantong.status_konfirmasi_dokter === 'Telah Dikonfirmasi Dokter';
            if (isConfirmed) {
                const tglKonf = kantong.waktu_konfirmasi_dokter ? moment(kantong.waktu_konfirmasi_dokter).format(
                    'DD-MM-YYYY HH:mm:ss') : '-';
                const drKonf = kantong.dokter_konfirmasi?.nm_dokter || $('#info_transfusi_dpjp').text();
                $('#badge_status_dpjp_form')
                    .removeClass('bg-warning text-dark')
                    .addClass('bg-success text-white')
                    .text('Telah Dikonfirmasi DPJP');
                $('#ket_status_dpjp_form').html(
                    `Telah divalidasi oleh <strong>${drKonf}</strong> pada <strong class="font-monospace">${tglKonf}</strong>.` +
                    (kantong.catatan_dokter ? `<br>Catatan Dokter: <em>"${kantong.catatan_dokter}"</em>` : '')
                );
            } else {
                $('#badge_status_dpjp_form')
                    .removeClass('bg-success text-white')
                    .addClass('bg-warning text-dark')
                    .text('Menunggu Konfirmasi DPJP');
                $('#ket_status_dpjp_form').html(
                    'Validasi konfirmasi dilakukan oleh Dokter DPJP melalui notifikasi monitoring transfusi darah.');
            }

            // Petugas & Penerima Darah
            initSelect2PetugasGeneric('#kantong_penerima_darah', '#modalFormKantongTransfusi', kantong.penerima_darah,
                kantong.penerima?.nama || kantong.penerima_darah);
            initSelect2PetugasGeneric('#kantong_petugas_1', '#modalFormKantongTransfusi', kantong.petugas_1, kantong
                .petugas1?.nama);
            initSelect2PetugasGeneric('#kantong_petugas_2', '#modalFormKantongTransfusi', kantong.petugas_2, kantong
                .petugas2?.nama);

            $('#btnHapusKantongForm').show();
            $('#modalFormKantongTransfusi').modal('show');
        }

        function toggleKonfirmasiDokter(checked) {
            $('#kantong_status_konfirmasi_dokter').val(checked ? 'Telah Dikonfirmasi Dokter' : 'Belum Dikonfirmasi');
            if (checked && !$('#kantong_waktu_konfirmasi_dokter').val()) {
                $('#kantong_waktu_konfirmasi_dokter').val(moment().format('DD-MM-YYYY HH:mm'));
            }
        }

        function toggleLaporDokterObs(checked) {
            if (checked && !$('#obs_waktu_lapor').val()) {
                $('#obs_waktu_lapor').val(moment().format('DD-MM-YYYY HH:mm'));
            }
        }

        /**
         * Simpan Kantong Transfusi (Master)
         */
        function simpanKantongTransfusi() {
            const form = $('#formKantongTransfusi');
            if (!form[0].checkValidity()) {
                form[0].reportValidity();
                return;
            }

            const formData = form.serialize();

            Swal.fire({
                title: 'Menyimpan Kantong Darah...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "{{ route('transfusi-darah.kantong.simpan') }}",
                type: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        $('#modalFormKantongTransfusi').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: res.message,
                            timer: 1500,
                            showConfirmButton: false
                        });
                        loadRiwayatTransfusi($('#info_transfusi_no_rawat').text());
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: res.message
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON?.message || 'Gagal menyimpan kantong darah.'
                    });
                }
            });
        }

        /**
         * Hapus Kantong Transfusi
         */
        function konfirmasiHapusKantong(id) {
            Swal.fire({
                title: 'Hapus Kantong Transfusi?',
                text: 'Menghapus kantong darah ini akan menghapus SELURUH riwayat observasi di dalamnya!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="bi bi-trash"></i> Ya, Hapus Kantong',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    eksekusiHapusKantong(id);
                }
            });
        }

        function hapusKantongDariForm() {
            const id = $('#kantong_id').val();
            if (id) konfirmasiHapusKantong(id);
        }

        function eksekusiHapusKantong(id) {
            Swal.fire({
                title: 'Menghapus...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "{{ route('transfusi-darah.kantong.hapus') }}",
                type: 'DELETE',
                data: {
                    id: id
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        $('#modalFormKantongTransfusi').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus',
                            text: res.message,
                            timer: 1500,
                            showConfirmButton: false
                        });
                        loadRiwayatTransfusi($('#info_transfusi_no_rawat').text());
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: res.message
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON?.message || 'Gagal menghapus kantong.'
                    });
                }
            });
        }

        /**
         * Buka Form Observasi untuk Kantong Tertentu
         */
        function bukaModalFormObservasi(transfusiId, tahapDefault = null) {
            const kantong = daftarMasterTransfusi.find(k => k.id == transfusiId);
            if (!kantong) return;

            $('#obs_id').val('');
            $('#obs_transfusi_id').val(transfusiId);
            $('#formObservasiTransfusi')[0].reset();

            // Set Header Info
            $('#obs_header_kantong_info').html(
                `Transfusi Ke-<strong>${kantong.transfusi_ke}</strong> (Kantong: <strong>#${kantong.no_kantong}</strong> - ${kantong.jenis_darah})`
            );

            // Auto aktif waktu sekarang
            setWaktuObservasiSekarang();

            // Tentukan tahap observasi otomatis berikutnya
            if (tahapDefault) {
                $('#obs_waktu_observasi').val(tahapDefault);
            } else {
                const stages = (kantong.details || []).map(d => d.waktu_observasi);
                if (!stages.includes('Sebelum Transfusi')) {
                    $('#obs_waktu_observasi').val('Sebelum Transfusi');
                } else if (!stages.includes('15-30 Menit Transfusi')) {
                    $('#obs_waktu_observasi').val('15-30 Menit Transfusi');
                } else if (!stages.includes('2 Jam Transfusi')) {
                    $('#obs_waktu_observasi').val('2 Jam Transfusi');
                } else if (!stages.includes('2 Jam Pasca Transfusi')) {
                    $('#obs_waktu_observasi').val('2 Jam Pasca Transfusi');
                } else {
                    $('#obs_waktu_observasi').val('Lainnya');
                }
            }

            $('#obs_keadaan_umum').val('Baik');
            $('#obs_sinkron_cppt').prop('checked', true);
            $('#formObservasiTransfusi input[type="checkbox"]:not(#obs_sinkron_cppt)').prop('checked', false);
            $('#obs_waktu_lapor').val('');

            $('#btnHapusObsForm').hide();

            // Petugas login
            const sessionNik = "{{ session()->get('pegawai')->nik ?? '' }}";
            const sessionNama = "{{ session()->get('pegawai')->nama ?? '' }}";
            initSelect2PetugasGeneric('#obs_nip_petugas', '#modalFormObservasiTransfusi', sessionNik, sessionNama);

            $('#modalFormObservasiTransfusi').modal('show');
        }

        /**
         * Edit Baris Observasi
         */
        function editObservasi(detailId) {
            $.ajax({
                url: "{{ route('transfusi-darah.get') }}",
                type: 'GET',
                data: {
                    detail_id: detailId
                },
                dataType: 'json',
                success: function(obs) {
                    if (!obs) return;

                    $('#obs_id').val(obs.id);
                    $('#obs_transfusi_id').val(obs.transfusi_id);

                    const kantong = obs.transfusi;
                    if (kantong) {
                        $('#obs_header_kantong_info').html(
                            `Transfusi Ke-<strong>${kantong.transfusi_ke}</strong> (Kantong: <strong>#${kantong.no_kantong}</strong> - ${kantong.jenis_darah})`
                        );
                    }

                    if (obs.tgl_monitoring) {
                        $('#obs_tgl_monitoring').val(moment(obs.tgl_monitoring).format('DD-MM-YYYY HH:mm:ss'));
                    }

                    $('#obs_waktu_observasi').val(obs.waktu_observasi);
                    $('#obs_keadaan_umum').val(obs.keadaan_umum || 'Baik');
                    $('#obs_suhu').val(obs.suhu || '');
                    $('#obs_nadi').val(obs.nadi || '');
                    $('#obs_tensi').val(obs.tensi || '');
                    $('#obs_respirasi').val(obs.respirasi || '');
                    $('#obs_volume_urin').val(obs.volume_urin || '');
                    $('#obs_warna_urin').val(obs.warna_urin || '');

                    // Checkboxes
                    $('#obs_reaksi_urtikaria').prop('checked', obs.reaksi_urtikaria == '1');
                    $('#obs_reaksi_demam').prop('checked', obs.reaksi_demam == '1');
                    $('#obs_reaksi_gatal').prop('checked', obs.reaksi_gatal == '1');
                    $('#obs_reaksi_takikardi').prop('checked', obs.reaksi_takikardi == '1');
                    $('#obs_reaksi_nyeri_dada').prop('checked', obs.reaksi_nyeri_dada == '1');
                    $('#obs_reaksi_nyeri_kepala').prop('checked', obs.reaksi_nyeri_kepala == '1');
                    $('#obs_reaksi_syok').prop('checked', obs.reaksi_syok == '1');
                    $('#obs_reaksi_sesak_napas').prop('checked', obs.reaksi_sesak_napas == '1');
                    $('#obs_reaksi_hematuria').prop('checked', obs.reaksi_hematuria == '1');

                    $('#obs_gejala_lain').val(obs.gejala_lain || '');
                    $('#obs_keterangan_evaluasi').val(obs.keterangan_evaluasi || '');

                    // Lapor Dokter
                    $('#obs_lapor_dokter').prop('checked', obs.lapor_dokter === 'Sudah');
                    if (obs.waktu_lapor) {
                        $('#obs_waktu_lapor').val(moment(obs.waktu_lapor).format('DD-MM-YYYY HH:mm'));
                    } else {
                        $('#obs_waktu_lapor').val('');
                    }

                    // Petugas
                    initSelect2PetugasGeneric('#obs_nip_petugas', '#modalFormObservasiTransfusi', obs
                        .nip_petugas, obs.petugas?.nama);

                    $('#btnHapusObsForm').show();
                    $('#modalFormObservasiTransfusi').modal('show');
                }
            });
        }

        /**
         * Simpan Observasi Transfusi (Detail)
         */
        function simpanObservasiTransfusi() {
            const form = $('#formObservasiTransfusi');
            if (!form[0].checkValidity()) {
                form[0].reportValidity();
                return;
            }

            const formData = form.serialize();

            Swal.fire({
                title: 'Menyimpan Observasi...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "{{ route('transfusi-darah.observasi.simpan') }}",
                type: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        $('#modalFormObservasiTransfusi').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: res.message,
                            timer: 1600,
                            showConfirmButton: false
                        });
                        loadRiwayatTransfusi($('#info_transfusi_no_rawat').text());
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: res.message
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON?.message || 'Gagal menyimpan observasi.'
                    });
                }
            });
        }

        /**
         * Hapus Baris Observasi
         */
        function konfirmasiHapusObservasi(id) {
            Swal.fire({
                title: 'Hapus Observasi Ini?',
                text: 'Data pemantauan yang dihapus tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="bi bi-trash"></i> Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    eksekusiHapusObservasi(id);
                }
            });
        }

        function hapusObservasiDariForm() {
            const id = $('#obs_id').val();
            if (id) konfirmasiHapusObservasi(id);
        }

        function eksekusiHapusObservasi(id) {
            Swal.fire({
                title: 'Menghapus...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "{{ route('transfusi-darah.observasi.hapus') }}",
                type: 'DELETE',
                data: {
                    id: id
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        $('#modalFormObservasiTransfusi').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus',
                            text: res.message,
                            timer: 1500,
                            showConfirmButton: false
                        });
                        loadRiwayatTransfusi($('#info_transfusi_no_rawat').text());
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: res.message
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON?.message || 'Gagal menghapus observasi.'
                    });
                }
            });
        }

        /**
         * Buka Dialog Pilih TTV dari CPPT Ranap
         */
        function bukaModalPilihTtvTransfusi() {
            const no_rawat = $('#info_transfusi_no_rawat').text();
            if (!no_rawat) return;

            $('#tbodyPemeriksaanRanapTransfusi').html(
                '<tr><td colspan="8" class="text-center text-muted py-3"><div class="spinner-border spinner-border-sm text-danger me-1"></div> Mengambil data TTV CPPT...</td></tr>'
            );
            $('#modalPilihTtvTransfusi').modal('show');

            if (typeof getPemeriksaanRanap === 'function') {
                getPemeriksaanRanap(no_rawat).done((response) => {
                    const rows = Array.isArray(response) ? response : [];
                    if (!rows.length) {
                        $('#tbodyPemeriksaanRanapTransfusi').html(
                            '<tr><td colspan="8" class="text-center text-muted py-3">Belum ada catatan pemeriksaan CPPT Ranap.</td></tr>'
                        );
                        return;
                    }

                    let html = '';
                    rows.forEach((item) => {
                        const suhu = item.suhu_tubuh || '-';
                        const nadi = item.nadi || '-';
                        const tensi = item.tensi || '-';
                        const respirasi = item.respirasi || '-';
                        const petugas = item.petugas?.nama || item.nip || '-';
                        const tgl = (typeof splitTanggal === 'function') ? splitTanggal(item
                            .tgl_perawatan) : item.tgl_perawatan;

                        html += `
                            <tr>
                                <td class="text-nowrap">${tgl}</td>
                                <td class="text-nowrap">${item.jam_rawat || '-'}</td>
                                <td class="text-nowrap fw-bold text-danger">${suhu} °C</td>
                                <td class="text-nowrap">${nadi} x/m</td>
                                <td class="text-nowrap">${tensi} mmHg</td>
                                <td class="text-nowrap">${respirasi} x/m</td>
                                <td class="small">${petugas}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-danger btn-sm py-0 px-2" style="font-size: 11px;" onclick="pilihTtvCppt('${suhu}', '${nadi}', '${tensi}', '${respirasi}')">
                                        Pilih
                                    </button>
                                </td>
                            </tr>
                        `;
                    });

                    $('#tbodyPemeriksaanRanapTransfusi').html(html);
                });
            } else {
                $('#tbodyPemeriksaanRanapTransfusi').html(
                    '<tr><td colspan="8" class="text-center text-danger py-3">Fungsi CPPT tidak tersedia.</td></tr>');
            }
        }

        function pilihTtvCppt(suhu, nadi, tensi, respirasi) {
            if (suhu && suhu !== '-') $('#obs_suhu').val(parseFloat(suhu) || suhu);
            if (nadi && nadi !== '-') $('#obs_nadi').val(nadi);
            if (tensi && tensi !== '-') $('#obs_tensi').val(tensi);
            if (respirasi && respirasi !== '-') $('#obs_respirasi').val(respirasi);

            $('#modalPilihTtvTransfusi').modal('hide');

            Swal.fire({
                icon: 'success',
                title: 'TTV Berhasil Ditarik',
                text: `S: ${suhu}°C, N: ${nadi}x/m, TD: ${tensi}mmHg, RR: ${respirasi}x/m`,
                timer: 1200,
                showConfirmButton: false
            });
        }

        /**
         * Tampilkan Rekam Jejak / Audit Log Transfusi Darah
         */
        function lihatAuditLogTransfusi(transfusiId = null) {
            const noRawat = $('#info_transfusi_no_rawat').text();
            if (!noRawat || noRawat === '-') {
                Swal.fire('Perhatian', 'No. Rawat tidak valid', 'warning');
                return;
            }

            const params = {
                no_rawat: noRawat,
                table: ['rsia_transfusi_darah', 'rsia_transfusi_darah_detail']
            };

            let titleMeta = 'Log Transfusi Darah (RM.60)';
            if (transfusiId) {
                params.keys = {
                    id: parseInt(transfusiId)
                };
                params.table = 'rsia_transfusi_darah';
                titleMeta = `Log Transfusi Kantong ID #${transfusiId}`;
            }

            if (typeof showAuditLog === 'function') {
                showAuditLog(params, {
                    no_rawat: noRawat,
                    title: titleMeta
                });
            } else {
                Swal.fire('Informasi', 'Modal Audit Log belum dimuat di halaman ini.', 'info');
            }
        }

        /**
         * Cetak Lembar Monitoring Transfusi Darah (RM.60) ke Format PDF
         */
        function cetakPdfTransfusi(transfusiId = null) {
            const noRawat = $('#info_transfusi_no_rawat').text();
            if (!noRawat || noRawat === '-') {
                Swal.fire('Perhatian', 'No. Rawat tidak valid atau belum dipilih.', 'warning');
                return;
            }

            const cleanRawat = noRawat.replace(/\//g, '-');
            let url = `{{ route('transfusi-darah.print') }}?no_rawat=${encodeURIComponent(cleanRawat)}`;
            if (transfusiId) {
                url += `&transfusi_id=${encodeURIComponent(transfusiId)}`;
            }

            window.open(url, '_blank');
        }
    </script>
@endpush
