@php
    $kkpDokterList = \App\Models\Dokter::where('status', '1')
        ->orderBy('nm_dokter', 'asc')
        ->get(['kd_dokter', 'nm_dokter']);
    $kkpCatalog = \App\Http\Controllers\RsiaKriteriaKeluarPicuController::getCatalog();
    $kkpPegawaiLogin = session()->get('pegawai');
    $kkpLoginNik = trim((string) ($kkpPegawaiLogin->nik ?? ''));
    $kkpLoginNama = trim((string) ($kkpPegawaiLogin->nama ?? ''));
    $kkpCanAudit = \App\Models\RsiaErmMenu::canAccessAudit($kkpPegawaiLogin);

    $kkpColGroups = [1 => [], 2 => [], 3 => []];
    $kkpKondisiLain = null;
    foreach ($kkpCatalog as $grpKey => $grpMeta) {
        $col = (int) ($grpMeta['kolom_layout'] ?? 1);
        if ($col === 4 || $grpKey === 'KONDISI_LAIN') {
            $kkpKondisiLain = $grpMeta;
        } else {
            $kkpColGroups[in_array($col, [1, 2, 3], true) ? $col : 1][] = $grpMeta;
        }
    }
@endphp

@push('style')
    <style>
        #modalKriteriaKeluarPicu .modal-content {
            border: none;
            background: #f1f5f9;
            overflow: hidden;
        }

        #modalKriteriaKeluarPicu .kkp-header {
            background: linear-gradient(135deg, #0c4a6e 0%, #0284c7 55%, #0891b2 100%);
            color: #ffffff;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        #modalKriteriaKeluarPicu .kkp-header .btn-close {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.16);
            filter: invert(1) grayscale(100%) brightness(200%);
            opacity: 0.92;
            margin: 0 !important;
        }

        #modalKriteriaKeluarPicu .kkp-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            margin-bottom: 14px;
            overflow: hidden;
        }

        #modalKriteriaKeluarPicu .kkp-card-hdr {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 9px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        #modalKriteriaKeluarPicu .kkp-card-title {
            font-size: 12.5px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: 0.2px;
            margin: 0;
        }

        #modalKriteriaKeluarPicu .kkp-patient-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px 16px;
            font-size: 12px;
        }

        #modalKriteriaKeluarPicu .kkp-col-alamat {
            grid-column: span 2;
        }

        @media (max-width: 991.98px) {
            #modalKriteriaKeluarPicu .kkp-patient-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            #modalKriteriaKeluarPicu .kkp-col-alamat {
                grid-column: span 1;
            }
        }

        @media (max-width: 575.98px) {
            #modalKriteriaKeluarPicu .kkp-patient-grid {
                grid-template-columns: 1fr;
            }
        }

        #modalKriteriaKeluarPicu .kkp-meta-lbl {
            display: block;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #64748b;
            margin-bottom: 1px;
        }

        #modalKriteriaKeluarPicu .kkp-meta-val {
            font-weight: 700;
            color: #0f172a;
        }

        /* Grid 3 kolom checklist RM 4Q2 */
        #modalKriteriaKeluarPicu .kkp-cols-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        @media (max-width: 991.98px) {
            #modalKriteriaKeluarPicu .kkp-cols-grid {
                grid-template-columns: 1fr;
            }
        }

        #modalKriteriaKeluarPicu .kkp-grp-box {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            padding: 10px 12px;
            margin-bottom: 10px;
        }

        #modalKriteriaKeluarPicu .kkp-grp-box:last-child {
            margin-bottom: 0;
        }

        #modalKriteriaKeluarPicu .kkp-grp-title {
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 0.4px;
            color: #0369a1;
            text-transform: uppercase;
            border-bottom: 1px dashed #cbd5e1;
            padding-bottom: 5px;
            margin-bottom: 8px;
        }

        #modalKriteriaKeluarPicu .kkp-check-item {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 7px 10px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.14s ease;
            margin-bottom: 6px;
        }

        #modalKriteriaKeluarPicu .kkp-check-item:last-child {
            margin-bottom: 0;
        }

        #modalKriteriaKeluarPicu .kkp-check-item:hover {
            border-color: #94a3b8;
            background: #f8fafc;
        }

        #modalKriteriaKeluarPicu .kkp-check-item.is-checked {
            border-color: #0284c7;
            background: #f0f9ff;
        }

        #modalKriteriaKeluarPicu .kkp-check-item input[type="checkbox"] {
            width: 17px;
            height: 17px;
            margin-top: 1px;
            flex-shrink: 0;
            cursor: pointer;
        }

        /* Picker CPPT Asesmen */
        #modalKriteriaKeluarPicu .kkp-cppt-picker {
            border: 1px solid #bae6fd;
            background: #f0f9ff;
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 10px;
        }

        #modalKriteriaKeluarPicu .kkp-cppt-list {
            max-height: 195px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        #modalKriteriaKeluarPicu .kkp-cppt-option {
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

        #modalKriteriaKeluarPicu .kkp-cppt-option:hover {
            border-color: #0284c7;
            background: #f8fafc;
        }

        #modalKriteriaKeluarPicu .kkp-cppt-option.is-selected {
            border-color: #0284c7;
            background: #e0f2fe;
        }

        #modalKriteriaKeluarPicu .select2-container--default .select2-selection--single {
            height: 34px;
            border-color: #ced4da;
            border-radius: 6px;
            display: flex;
            align-items: center;
        }

        #modalKriteriaKeluarPicu .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 32px;
            font-size: 12.5px;
        }

        #modalKriteriaKeluarPicu .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 32px;
        }
    </style>
@endpush

<div class="modal fade" id="modalKriteriaKeluarPicu" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-fullscreen-lg-down">
        <div class="modal-content">
            <!-- Header Modal -->
            <div class="kkp-header">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div class="rounded-3 bg-white bg-opacity-10 p-2 d-flex align-items-center justify-content-center"
                        style="width:40px;height:40px;">
                        <i class="bi bi-box-arrow-right fs-5 text-white"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h5 class="mb-0 fw-bold" style="font-size:15.5px;">
                                KRITERIA PASIEN KELUAR PEDIATRIC INTENSIVE CARE UNIT (PICU)
                            </h5>
                            <span class="badge bg-light text-info fw-bold" style="font-size:10.5px;">KELUAR
                                PICU</span>
                            <span class="badge bg-light text-dark font-monospace" style="font-size:10.5px;">RM
                                4Q2</span>
                        </div>
                        <small class="text-white-50" id="kkp_header_subinfo" style="font-size:11.5px;">
                            Memuat data pasien...
                        </small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    @if ($kkpCanAudit)
                        <button type="button" class="btn btn-outline-light btn-sm fw-semibold"
                            onclick="kkpBukaAuditLog()" title="Riwayat Audit Perubahan Data">
                            <i class="bi bi-shield-check me-1"></i> Log Audit
                        </button>
                    @endif
                    <button type="button" class="btn btn-light btn-sm fw-bold text-dark" id="kkp_btn_cetak"
                        onclick="kkpCetakPdf()" disabled title="Simpan formulir terlebih dahulu untuk mencetak dokumen">
                        <i class="bi bi-printer-fill me-1 text-primary"></i> Cetak RM 4Q2
                    </button>
                    <button type="button" class="btn btn-warning text-dark btn-sm fw-bold px-3 shadow-sm"
                        id="kkp_btn_simpan_top" onclick="kkpSimpanData()">
                        <i class="bi bi-save2-fill me-1"></i> Simpan
                    </button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <!-- Body Modal -->
            <div class="modal-body p-3">
                <form id="kkp_form" onsubmit="return false;">
                    <input type="hidden" id="kkp_id" name="id" value="">
                    <input type="hidden" id="kkp_no_rawat" name="no_rawat" value="">
                    <input type="hidden" id="kkp_usia_saat_keluar" name="usia_saat_keluar" value="">

                    <!-- Toolbar Riwayat & Hak Akses Pembuat -->
                    <div class="kkp-card">
                        <div
                            class="p-2 px-3 d-flex align-items-center justify-content-between flex-wrap gap-2 bg-white">
                            <div class="d-flex align-items-center gap-2 flex-wrap flex-grow-1">
                                <span class="badge bg-info bg-opacity-10 text-info fw-bold" style="font-size:11px;">
                                    <i class="bi bi-clock-history me-1"></i> Riwayat Keluar PICU
                                </span>
                                <select id="kkp_riwayat_select" class="form-select form-select-sm"
                                    style="max-width:380px;" onchange="kkpPilihRiwayat(this.value)">
                                    <option value="">-- Pengajuan Keluar Baru --</option>
                                </select>
                                <button type="button" class="btn btn-outline-info btn-sm fw-semibold"
                                    onclick="kkpModeBaru()">
                                    <i class="bi bi-plus-circle me-1"></i> Baru
                                </button>
                                <button type="button" class="btn btn-primary btn-sm fw-semibold" id="kkp_btn_cetak_bar"
                                    onclick="kkpCetakPdf()" disabled
                                    title="Simpan formulir terlebih dahulu untuk mencetak dokumen">
                                    <i class="bi bi-printer-fill me-1"></i> Cetak RM 4Q2
                                </button>
                                @if ($kkpCanAudit)
                                    <button type="button" class="btn btn-outline-secondary btn-sm fw-semibold"
                                        onclick="kkpBukaAuditLog()" title="Lihat Riwayat Audit Log Keluar PICU">
                                        <i class="bi bi-shield-check me-1"></i> Audit Log
                                    </button>
                                @endif
                                <button type="button" class="btn btn-outline-danger btn-sm fw-semibold d-none"
                                    id="kkp_btn_hapus" onclick="kkpHapusData()">
                                    <i class="bi bi-trash me-1"></i> Hapus
                                </button>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border d-none"
                                    id="kkp_owner_locked_badge" style="font-size:10.5px;">
                                    <i class="bi bi-lock-fill me-1"></i><span id="kkp_owner_locked_text">Mode baca saja
                                        (bukan pembuat)</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Banner Status Validasi Dokter -->
                    <div id="kkp_validasi_banner" class="d-none mb-3"></div>

                    <!-- Identitas Pasien -->
                    <div class="kkp-card">
                        <div class="kkp-card-hdr">
                            <h6 class="kkp-card-title">
                                <i class="bi bi-person-vcard-fill text-info me-1"></i> Identitas Pasien
                            </h6>
                            <span class="badge bg-light text-dark border" style="font-size:11px;">
                                <i class="bi bi-person-lock text-info me-1"></i>
                                PPA Pembuat: <strong id="kkp_pengisi_hdr">{{ $kkpLoginNama ?: '-' }}</strong>
                            </span>
                        </div>
                        <div class="p-3">
                            <div class="kkp-patient-grid">
                                <div>
                                    <span class="kkp-meta-lbl">No. Rekam Medis</span>
                                    <span class="kkp-meta-val font-monospace" id="kkp_info_no_rm">-</span>
                                </div>
                                <div>
                                    <span class="kkp-meta-lbl">Nama Pasien</span>
                                    <span class="kkp-meta-val" id="kkp_info_nama">-</span>
                                </div>
                                <div>
                                    <span class="kkp-meta-lbl">Tgl. Lahir &amp; Usia</span>
                                    <span class="kkp-meta-val">
                                        <span id="kkp_info_tgl_lahir">-</span>
                                        <span class="badge bg-info text-dark ms-1" id="kkp_info_usia">-</span>
                                    </span>
                                </div>
                                <div>
                                    <span class="kkp-meta-lbl">Jenis Kelamin</span>
                                    <span class="kkp-meta-val" id="kkp_info_jk">-</span>
                                </div>
                                <div>
                                    <span class="kkp-meta-lbl">No. Rawat</span>
                                    <span class="kkp-meta-val font-monospace" id="kkp_info_no_rawat">-</span>
                                </div>
                                <div>
                                    <span class="kkp-meta-lbl">Ruang / Poli Asal</span>
                                    <span class="kkp-meta-val" id="kkp_info_ruang_asal">-</span>
                                </div>
                                <div class="kkp-col-alamat">
                                    <span class="kkp-meta-lbl">Alamat</span>
                                    <span class="kkp-meta-val fw-normal" id="kkp_info_alamat">-</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 1: DIAGNOSIS MEDIS -->
                    <div class="kkp-card">
                        <div class="kkp-card-hdr">
                            <h6 class="kkp-card-title">
                                <i class="bi bi-clipboard2-pulse-fill text-primary me-1"></i> Diagnosis Medis
                            </h6>
                            <button type="button" class="btn btn-outline-primary btn-sm fw-semibold"
                                id="kkp_btn_toggle_cppt" onclick="kkpToggleCpptPicker()">
                                <i class="bi bi-journal-medical me-1"></i>
                                Pilih dari CPPT (Asesmen)
                                <span class="badge bg-primary ms-1" id="kkp_cppt_count_badge">0</span>
                            </button>
                        </div>
                        <div class="p-3">
                            <div class="kkp-cppt-picker d-none" id="kkp_cppt_picker_box">
                                <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-1">
                                    <span class="fw-bold small text-primary">
                                        <i class="bi bi-ui-radios me-1"></i>
                                        Pilih Salah Satu Asesmen (A) dari CPPT Pasien:
                                    </span>
                                    <button type="button"
                                        class="btn btn-sm btn-link text-muted p-0 text-decoration-none"
                                        style="font-size:11px;" onclick="kkpToggleCpptPicker(false)">
                                        <i class="bi bi-x-lg"></i> Tutup
                                    </button>
                                </div>
                                <div class="kkp-cppt-list" id="kkp_cppt_list">
                                    <div class="small text-muted fst-italic py-2 text-center">
                                        Belum ada data Asesmen (A) pada CPPT pasien ini.
                                    </div>
                                </div>
                            </div>

                            <label for="kkp_diagnosis_medis" class="form-label fw-bold small mb-1">
                                Diagnosis Medis <span class="text-muted fw-normal">(Free text — dapat diisi bebas atau
                                    dipilih dari Asesmen CPPT)</span>
                            </label>
                            <textarea id="kkp_diagnosis_medis" name="diagnosis_medis" rows="3" class="form-control form-control-sm"
                                placeholder="Tuliskan diagnosis medis pasien atau klik 'Pilih dari CPPT (Asesmen)' di atas..."></textarea>
                        </div>
                    </div>

                    <!-- BAGIAN 2: KRITERIA KRITERIA KELUAR PICU (3 KOLOM RM 4Q2) -->
                    <div class="kkp-card">
                        <div class="kkp-card-hdr">
                            <h6 class="kkp-card-title">
                                <i class="bi bi-ui-checks text-info me-1"></i>
                                Kriteria Klinis Keluar PICU
                            </h6>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle"
                                    id="kkp_badge_count_checked" style="font-size:11px;">
                                    0 kriteria dipilih (minimal 1 wajib)
                                </span>
                                <button type="button" class="btn btn-outline-secondary btn-sm"
                                    id="kkp_btn_reset_chk" style="font-size:11px;" onclick="kkpClearAllChecks()">
                                    Reset Checklist
                                </button>
                            </div>
                        </div>
                        <div class="p-3">
                            <div class="kkp-cols-grid">
                                @foreach ([1, 2, 3] as $colIdx)
                                    <div>
                                        @foreach ($kkpColGroups[$colIdx] as $grp)
                                            <div class="kkp-grp-box">
                                                <div class="kkp-grp-title">{{ $grp['judul'] }}</div>
                                                @foreach ($grp['items'] as $kode => $uraian)
                                                    <label class="kkp-check-item" for="kkp_chk_{{ $kode }}">
                                                        <input type="checkbox" class="form-check-input kkp-chk-input"
                                                            id="kkp_chk_{{ $kode }}"
                                                            value="{{ $kode }}"
                                                            onchange="kkpUpdateCheckState()">
                                                        <span class="small text-dark"
                                                            style="font-size:12px;line-height:1.38;">
                                                            {{ $uraian }}
                                                        </span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>

                            <!-- Kondisi Lain (Full Width sesuai RM 4Q2) -->
                            @if ($kkpKondisiLain)
                                <div class="kkp-grp-box mt-3">
                                    <div class="kkp-grp-title">{{ $kkpKondisiLain['judul'] }}</div>
                                    <div class="row g-2">
                                        @foreach ($kkpKondisiLain['items'] as $kode => $uraian)
                                            @php $isLainnya = !empty($kkpKondisiLain['items_meta'][$kode]['has_input']) || $kode === 'kl_lainnya'; @endphp
                                            <div class="{{ $isLainnya ? 'col-12' : 'col-md-6 col-12' }}">
                                                <label class="kkp-check-item h-100" for="kkp_chk_{{ $kode }}">
                                                    <input type="checkbox" class="form-check-input kkp-chk-input"
                                                        id="kkp_chk_{{ $kode }}" value="{{ $kode }}"
                                                        onchange="kkpUpdateCheckState()">
                                                    <span class="small text-dark flex-grow-1"
                                                        style="font-size:12px;line-height:1.38;">
                                                        {{ $uraian }}
                                                        @if ($isLainnya)
                                                            <input type="text" id="kkp_kondisi_lain_teks"
                                                                name="kondisi_lain_teks"
                                                                class="form-control form-control-sm mt-2 d-none"
                                                                placeholder="Sebutkan kondisi lainnya..."
                                                                onclick="event.stopPropagation()">
                                                        @endif
                                                    </span>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="alert alert-danger py-2 px-3 mt-2 mb-0 small d-none" id="kkp_err_checklist">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                Minimal pilih <strong>1 checklist kriteria keluar PICU</strong> sebelum menyimpan.
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 3: KETERANGAN, KESIMPULAN, PPA PEMBUAT & DOKTER PJ PICU -->
                    <div class="kkp-card mb-0">
                        <div class="kkp-card-hdr">
                            <h6 class="kkp-card-title">
                                <i class="bi bi-file-earmark-check-fill text-info me-1"></i>
                                Keterangan, Kesimpulan &amp; Validasi Dokter Penanggung Jawab PICU
                            </h6>
                        </div>
                        <div class="p-3">
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="kkp_keterangan" class="form-label fw-bold small mb-1">
                                        Keterangan:
                                    </label>
                                    <textarea id="kkp_keterangan" name="keterangan" rows="3" class="form-control form-control-sm"
                                        placeholder="Tuliskan keterangan klinis tambahan saat pasien akan keluar dari PICU..."></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label for="kkp_kesimpulan" class="form-label fw-bold small mb-1">
                                        Kesimpulan:
                                    </label>
                                    <input type="text" id="kkp_kesimpulan" name="kesimpulan"
                                        class="form-control form-control-sm mb-2 fw-semibold"
                                        value="Pasien dapat dipindahkan dari PICU">

                                    <label for="kkp_dipindahkan_ke_ruang" class="form-label fw-bold small mb-1">
                                        Dipindahkan ke ruang:
                                    </label>
                                    <input type="text" id="kkp_dipindahkan_ke_ruang" name="dipindahkan_ke_ruang"
                                        class="form-control form-control-sm"
                                        placeholder="Contoh: Ruang Rawat Inap Anak / Bangsal tujuan / Pulang...">
                                </div>
                            </div>

                            <div class="p-3 rounded-3 border bg-light">
                                <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
                                    <span class="fw-bold small text-dark">
                                        <i class="bi bi-patch-check-fill text-info me-1"></i>
                                        Dokter Penanggung Jawab PICU (Penerima Notifikasi Validasi Dokter) &amp; PPA
                                        Pembuat
                                    </span>
                                    <span class="badge bg-info bg-opacity-10 text-primary border"
                                        style="font-size:10.5px;">
                                        <i class="bi bi-bell-fill me-1"></i>Notifikasi validasi dikirim otomatis ke
                                        Dokter PJ PICU
                                    </span>
                                </div>
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-2 col-6">
                                        <label for="kkp_tanggal"
                                            class="form-label small fw-semibold mb-1">Tanggal</label>
                                        <input type="date" id="kkp_tanggal" name="tanggal"
                                            class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
                                    </div>
                                    <div class="col-md-2 col-6">
                                        <label for="kkp_jam" class="form-label small fw-semibold mb-1">Jam
                                            (WIB)</label>
                                        <input type="time" id="kkp_jam" name="jam"
                                            class="form-control form-control-sm" value="{{ date('H:i') }}">
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <label for="kkp_kd_dokter_pj" class="form-label small fw-semibold mb-1">
                                            Dokter Penanggung Jawab PICU <span class="text-danger">*</span>
                                        </label>
                                        <select id="kkp_kd_dokter_pj" name="kd_dokter_pj"
                                            class="form-select form-select-sm" style="width:100%;">
                                            <option value="">-- Pilih Dokter PJ PICU --</option>
                                            @foreach ($kkpDokterList as $dok)
                                                <option value="{{ $dok->kd_dokter }}">{{ $dok->nm_dokter }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <label for="kkp_pengisi_display" class="form-label small fw-semibold mb-1">
                                            <i class="bi bi-lock-fill text-secondary me-1"></i>PPA Pembuat Form
                                        </label>
                                        <input type="text" id="kkp_pengisi_display"
                                            class="form-control form-control-sm bg-white text-dark fw-semibold"
                                            value="{{ $kkpLoginNama ? $kkpLoginNama . ($kkpLoginNik ? ' (' . $kkpLoginNik . ')' : '') : '-' }}"
                                            readonly disabled
                                            title="Otomatis dari akun yang login; hanya pembuat yang dapat mengubah atau menghapus">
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
                    <i class="bi bi-shield-lock me-1"></i>
                    Edit &amp; Hapus hanya dapat dilakukan oleh akun PPA pembuat form. Validasi dilakukan oleh Dokter
                    via Notifikasi Dokter.
                </small>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-light border btn-sm px-3" data-bs-dismiss="modal">
                        Tutup
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm fw-bold" id="kkp_btn_cetak_footer"
                        onclick="kkpCetakPdf()" disabled
                        title="Simpan formulir terlebih dahulu untuk mencetak dokumen">
                        <i class="bi bi-printer-fill me-1"></i> Cetak Dokumen RM 4Q2
                    </button>
                    <button type="button" class="btn btn-info text-white btn-sm fw-bold px-4"
                        id="kkp_btn_simpan_footer" onclick="kkpSimpanData()">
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

            const kkpState = {
                noRawat: '',
                records: [],
                pasien: null,
                prefill: null,
                cpptList: [],
                defaultPj: {
                    kd_dokter: '',
                    nm_dokter: 'dr. Sutrisno'
                },
                currentUser: {
                    nik: @json($kkpLoginNik),
                    nama: @json($kkpLoginNama),
                },
                select2Ready: false,
            };

            function kkpEscapeHtml(str) {
                return String(str || '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function kkpFormatUserLabel(nama, nik) {
                const n = String(nama || '').trim();
                const k = String(nik || '').trim();
                if (n && k) return `${n} (${k})`;
                return n || k || '-';
            }

            function kkpFormatTanggalId(ymd) {
                if (!ymd || String(ymd).startsWith('0000')) return '-';
                const parts = String(ymd).slice(0, 10).split('-');
                if (parts.length !== 3) return ymd;
                return `${parts[2]}-${parts[1]}-${parts[0]}`;
            }

            function kkpSetPengisiDisplay(nama, nik) {
                $('#kkp_pengisi_display').val(kkpFormatUserLabel(nama, nik));
                $('#kkp_pengisi_hdr').text(nama || nik || '-');
            }

            function kkpInitSelect2() {
                if (kkpState.select2Ready || !$.fn.select2) return;
                $('#kkp_kd_dokter_pj').select2({
                    dropdownParent: $('#modalKriteriaKeluarPicu'),
                    width: '100%',
                    placeholder: '-- Pilih Dokter PJ PICU --',
                    allowClear: true,
                });
                kkpState.select2Ready = true;
            }

            function kkpSetSelectVal(selector, val) {
                const $el = $(selector);
                if (val && $el.find(`option[value="${String(val).replace(/"/g, '\\"')}"]`).length === 0) {
                    $el.append(new Option(val, val, true, true));
                }
                $el.val(val || '').trigger('change');
            }

            function kkpRenderCpptPicker(list) {
                kkpState.cpptList = Array.isArray(list) ? list : [];
                $('#kkp_cppt_count_badge').text(kkpState.cpptList.length);

                const $list = $('#kkp_cppt_list');
                $list.empty();

                if (kkpState.cpptList.length === 0) {
                    $list.html(
                        '<div class="small text-muted fst-italic py-2 text-center">Belum ada data Asesmen (A) pada CPPT pasien ini.</div>'
                        );
                    return;
                }

                kkpState.cpptList.forEach(function(item, idx) {
                    const radioId = `kkp_cppt_radio_${idx}`;
                    const $row = $(`
                        <label class="kkp-cppt-option" for="${radioId}">
                            <input type="radio" class="form-check-input mt-1 flex-shrink-0" name="kkp_cppt_asesmen_choice"
                                id="${radioId}" value="${idx}">
                            <div class="flex-grow-1" style="min-width:0;">
                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1" style="font-size:11px;">
                                    <span class="badge bg-primary bg-opacity-10 text-primary">${kkpEscapeHtml(item.sumber)}</span>
                                    <strong class="text-dark font-monospace">${kkpEscapeHtml(item.tgl_label)}</strong>
                                    <span class="text-muted">&bull; ${kkpEscapeHtml(item.petugas_nama)}</span>
                                </div>
                                <div class="small text-dark" style="white-space:pre-line;font-size:12px;">${kkpEscapeHtml(item.asesmen)}</div>
                            </div>
                        </label>
                    `);

                    $row.find('input[type="radio"]').on('change', function() {
                        $('#kkp_cppt_list .kkp-cppt-option').removeClass('is-selected');
                        $row.addClass('is-selected');
                        $('#kkp_diagnosis_medis').val(item.asesmen || '');
                    });

                    $list.append($row);
                });
            }

            function kkpToggleCpptPicker(forceState) {
                const $box = $('#kkp_cppt_picker_box');
                if (typeof forceState === 'boolean') {
                    $box.toggleClass('d-none', !forceState);
                } else {
                    $box.toggleClass('d-none');
                }
            }

            function kkpGetCheckedItems() {
                const selected = [];
                $('#modalKriteriaKeluarPicu .kkp-chk-input:checked').each(function() {
                    selected.push($(this).val());
                });
                return selected;
            }

            function kkpUpdateCheckState() {
                $('#modalKriteriaKeluarPicu .kkp-chk-input').each(function() {
                    $(this).closest('.kkp-check-item').toggleClass('is-checked', this.checked);
                });

                const isLainnya = $('#kkp_chk_kl_lainnya').is(':checked');
                $('#kkp_kondisi_lain_teks').toggleClass('d-none', !isLainnya);
                if (!isLainnya) {
                    $('#kkp_kondisi_lain_teks').val('');
                }

                const selected = kkpGetCheckedItems();
                const $badge = $('#kkp_badge_count_checked');
                if (selected.length > 0) {
                    $badge
                        .removeClass('bg-danger bg-opacity-10 text-danger border-danger-subtle')
                        .addClass('bg-info bg-opacity-10 text-info border-info-subtle')
                        .text(`${selected.length} kriteria dipilih`);
                    $('#kkp_err_checklist').addClass('d-none');
                } else {
                    $badge
                        .removeClass('bg-info bg-opacity-10 text-info border-info-subtle')
                        .addClass('bg-danger bg-opacity-10 text-danger border-danger-subtle')
                        .text('0 kriteria dipilih (minimal 1 wajib)');
                }
            }

            function kkpClearAllChecks() {
                $('#modalKriteriaKeluarPicu .kkp-chk-input').prop('checked', false);
                $('#kkp_kondisi_lain_teks').val('').addClass('d-none');
                kkpUpdateCheckState();
            }

            function kkpSetReadOnlyMode(readOnly, ownerName) {
                const $editableFields = $(
                    '#kkp_diagnosis_medis, #kkp_kondisi_lain_teks, #kkp_keterangan, #kkp_kesimpulan, ' +
                    '#kkp_dipindahkan_ke_ruang, #kkp_tanggal, #kkp_jam, #kkp_kd_dokter_pj, ' +
                    '#modalKriteriaKeluarPicu .kkp-chk-input'
                );
                $editableFields.prop('disabled', !!readOnly);
                $('#kkp_btn_toggle_cppt, #kkp_btn_reset_chk').prop('disabled', !!readOnly);
                $('#kkp_btn_simpan_top, #kkp_btn_simpan_footer').toggleClass('d-none', !!readOnly);

                if (readOnly) {
                    $('#kkp_cppt_picker_box').addClass('d-none');
                    $('#kkp_owner_locked_badge').removeClass('d-none');
                    $('#kkp_owner_locked_text').text(`Edit & Hapus khusus pembuat: ${ownerName || 'PPA lain'}`);
                } else {
                    $('#kkp_owner_locked_badge').addClass('d-none');
                }
            }

            function kkpRenderValidasiBanner(rec) {
                const $banner = $('#kkp_validasi_banner');
                if (!rec || !rec.id) {
                    $banner.addClass('d-none').empty();
                    return;
                }

                const isValidated = rec.status_validasi_dokter === 'Telah Divalidasi Dokter';
                if (isValidated) {
                    const nmDok = rec.nm_dokter_validasi || rec.dokter_validasi?.nm_dokter || '-';
                    const waktu = rec.waktu_validasi_dokter || '-';
                    const catatan = rec.catatan_validasi_dokter || '-';
                    $banner.removeClass('d-none').html(`
                        <div class="alert alert-success border-success py-2 px-3 mb-0 d-flex align-items-start gap-2 shadow-sm">
                            <i class="bi bi-patch-check-fill fs-5 text-success mt-0.5"></i>
                            <div class="small">
                                <div class="fw-bold text-success">Telah Divalidasi oleh Dokter</div>
                                <div>
                                    Dokter Validator: <strong>${kkpEscapeHtml(nmDok)}</strong>
                                    &bull; Waktu: <strong class="font-monospace">${kkpEscapeHtml(waktu)}</strong>
                                </div>
                                ${catatan && catatan !== '-' ? `<div class="mt-1">Catatan Dokter: <strong>${kkpEscapeHtml(catatan)}</strong></div>` : ''}
                            </div>
                        </div>
                    `);
                } else {
                    const nmPj = rec.nm_dokter_pj || rec.dokter_pj?.nm_dokter || 'Dokter PJ PICU';
                    $banner.removeClass('d-none').html(`
                        <div class="alert alert-warning border-warning py-2 px-3 mb-0 d-flex align-items-center gap-2 shadow-sm">
                            <i class="bi bi-hourglass-split fs-5 text-warning"></i>
                            <div class="small text-dark">
                                <strong>Menunggu Validasi Dokter:</strong> Notifikasi validasi telah dikirim ke
                                <strong>${kkpEscapeHtml(nmPj)}</strong> melalui panel Notifikasi Dokter.
                            </div>
                        </div>
                    `);
                }
            }

            function kkpToggleActionButtons(rec) {
                const hasRecord = !!(rec && rec.id);
                $('#kkp_btn_cetak, #kkp_btn_cetak_bar, #kkp_btn_cetak_footer')
                    .prop('disabled', !hasRecord)
                    .attr('title', hasRecord ?
                        'Cetak Checklist Pasien Keluar PICU (RM 4Q2)' :
                        'Simpan formulir terlebih dahulu untuk mencetak dokumen');

                if (!hasRecord) {
                    $('#kkp_btn_hapus').addClass('d-none');
                    kkpSetReadOnlyMode(false, '');
                    return;
                }

                const ownerNik = String(rec.nip_petugas || '').trim();
                const ownerNama = String(rec.nm_petugas || rec.petugas?.nama || ownerNik || 'PPA pembuat').trim();
                const isOwner = kkpState.currentUser.nik !== '' && ownerNik !== '' && ownerNik === kkpState.currentUser
                    .nik;

                $('#kkp_btn_hapus').toggleClass('d-none', !isOwner);
                kkpSetReadOnlyMode(!isOwner, ownerNama);
            }

            function kkpRenderPatientInfo(pasien) {
                if (!pasien) return;
                $('#kkp_info_no_rm').text(pasien.no_rkm_medis || '-');
                $('#kkp_info_nama').text(pasien.nm_pasien || '-');
                $('#kkp_info_tgl_lahir').text(kkpFormatTanggalId(pasien.tgl_lahir));
                $('#kkp_info_usia').text(pasien.usia_label || '-');
                $('#kkp_info_jk').text(pasien.jk === 'L' ? 'Laki-laki (L)' : (pasien.jk === 'P' ? 'Perempuan (P)' :
                    '-'));
                $('#kkp_info_no_rawat').text(pasien.no_rawat || kkpState.noRawat);
                $('#kkp_info_ruang_asal').text(pasien.ruang_asal || '-');
                $('#kkp_info_alamat').text(pasien.alamat || '-');
                $('#kkp_usia_saat_keluar').val(pasien.usia_label || '');
                $('#kkp_header_subinfo').text(
                    `${pasien.nm_pasien || '-'} • RM: ${pasien.no_rkm_medis || '-'} • Usia: ${pasien.usia_label || '-'} • No. Rawat: ${pasien.no_rawat || kkpState.noRawat}`
                );
            }

            function kkpPopulateRiwayatSelect(records, activeId) {
                const $sel = $('#kkp_riwayat_select');
                $sel.empty().append('<option value="">-- Pengajuan Keluar Baru --</option>');
                (records || []).forEach(function(rec, idx) {
                    const tgl = kkpFormatTanggalId(rec.tanggal);
                    const jam = rec.jam ? String(rec.jam).slice(0, 5) : '';
                    const pengisi = rec.nm_petugas || rec.petugas?.nama || rec.nip_petugas || '-';
                    const st = rec.status_validasi_dokter === 'Telah Divalidasi Dokter' ? '[Tervalidasi]' :
                        '[Menunggu Dokter]';
                    const label = `#${records.length - idx} • ${tgl} ${jam} • ${pengisi} • ${st}`;
                    $sel.append(new Option(label, rec.id));
                });
                $sel.val(activeId ? String(activeId) : '');
            }

            function kkpFillFormFromRecord(rec) {
                if (!rec) {
                    kkpModeBaru();
                    return;
                }

                kkpSetReadOnlyMode(false, '');

                $('#kkp_id').val(rec.id || '');
                $('#kkp_no_rawat').val(rec.no_rawat || kkpState.noRawat);
                $('#kkp_usia_saat_keluar').val(rec.usia_saat_keluar || (kkpState.pasien?.usia_label || ''));
                $('#kkp_tanggal').val(rec.tanggal ? String(rec.tanggal).slice(0, 10) : '{{ date('Y-m-d') }}');
                $('#kkp_jam').val(rec.jam ? String(rec.jam).slice(0, 5) : '{{ date('H:i') }}');
                $('#kkp_diagnosis_medis').val(rec.diagnosis_medis || '');

                $('#modalKriteriaKeluarPicu .kkp-chk-input').prop('checked', false);
                const chosen = Array.isArray(rec.kriteria_dipilih) ? rec.kriteria_dipilih : [];
                chosen.forEach(function(kode) {
                    $(`#kkp_chk_${kode}`).prop('checked', true);
                });
                $('#kkp_kondisi_lain_teks').val(rec.kondisi_lain_teks || '');
                kkpUpdateCheckState();

                $('#kkp_keterangan').val(rec.keterangan || '');
                $('#kkp_kesimpulan').val(rec.kesimpulan || 'Pasien dapat dipindahkan dari PICU');
                $('#kkp_dipindahkan_ke_ruang').val(rec.dipindahkan_ke_ruang || '');
                kkpSetSelectVal('#kkp_kd_dokter_pj', rec.kd_dokter_pj || '');

                const pengisiNama = rec.nm_petugas || rec.petugas?.nama || '';
                const pengisiNik = rec.nip_petugas || '';
                kkpSetPengisiDisplay(pengisiNama || kkpState.currentUser.nama, pengisiNik || kkpState.currentUser.nik);

                kkpRenderValidasiBanner(rec);
                kkpToggleActionButtons(rec);
            }

            function kkpModeBaru() {
                const pre = kkpState.prefill || {};
                kkpSetReadOnlyMode(false, '');

                $('#kkp_id').val('');
                $('#kkp_riwayat_select').val('');
                $('#kkp_no_rawat').val(kkpState.noRawat);
                $('#kkp_usia_saat_keluar').val(pre.usia_saat_keluar || kkpState.pasien?.usia_label || '');
                $('#kkp_tanggal').val(pre.tanggal || '{{ date('Y-m-d') }}');
                $('#kkp_jam').val(pre.jam || '{{ date('H:i') }}');
                $('#kkp_diagnosis_medis').val('');
                $('#kkp_cppt_list input[type="radio"]').prop('checked', false);
                $('#kkp_cppt_list .kkp-cppt-option').removeClass('is-selected');

                kkpClearAllChecks();
                $('#kkp_keterangan').val('');
                $('#kkp_kesimpulan').val(pre.kesimpulan || 'Pasien dapat dipindahkan dari PICU');
                $('#kkp_dipindahkan_ke_ruang').val('');

                const defPjKd = pre.kd_dokter_pj || kkpState.defaultPj?.kd_dokter || '';
                kkpSetSelectVal('#kkp_kd_dokter_pj', defPjKd);

                kkpSetPengisiDisplay(kkpState.currentUser.nama, kkpState.currentUser.nik);
                kkpRenderValidasiBanner(null);
                kkpToggleActionButtons(null);
            }

            function kkpResetModal() {
                kkpState.noRawat = '';
                kkpState.records = [];
                kkpState.pasien = null;
                kkpState.prefill = null;
                kkpState.cpptList = [];

                kkpSetReadOnlyMode(false, '');
                $('#kkp_id').val('');
                $('#kkp_no_rawat').val('');
                $('#kkp_usia_saat_keluar').val('');
                $('#kkp_riwayat_select').empty().append('<option value="">-- Pengajuan Keluar Baru --</option>').val(
                '');
                $('#kkp_info_no_rm, #kkp_info_nama, #kkp_info_tgl_lahir, #kkp_info_usia, #kkp_info_jk, #kkp_info_no_rawat, #kkp_info_ruang_asal, #kkp_info_alamat')
                    .text('-');
                $('#kkp_header_subinfo').text('Memuat data pasien...');

                $('#kkp_cppt_picker_box').addClass('d-none');
                $('#kkp_cppt_count_badge').text('0');
                $('#kkp_cppt_list').empty();

                $('#kkp_diagnosis_medis, #kkp_kondisi_lain_teks, #kkp_keterangan, #kkp_dipindahkan_ke_ruang').val('');
                $('#kkp_kesimpulan').val('Pasien dapat dipindahkan dari PICU');
                $('#kkp_tanggal').val('{{ date('Y-m-d') }}');
                $('#kkp_jam').val('{{ date('H:i') }}');
                $('#kkp_kd_dokter_pj').val('').trigger('change');

                kkpClearAllChecks();
                $('#kkp_err_checklist').addClass('d-none');
                kkpSetPengisiDisplay(kkpState.currentUser.nama, kkpState.currentUser.nik);
                kkpRenderValidasiBanner(null);
                kkpToggleActionButtons(null);

                $('#modalKriteriaKeluarPicu .modal-body').scrollTop(0);
            }

            function kkpPilihRiwayat(id) {
                if (!id) {
                    kkpModeBaru();
                    return;
                }
                const found = kkpState.records.find(function(r) {
                    return String(r.id) === String(id);
                });
                if (found) {
                    kkpFillFormFromRecord(found);
                }
            }

            function kkpTarikDataAwal() {
                if (!kkpState.noRawat) return $.Deferred().resolve().promise();
                return $.get("{{ route('kriteria-keluar-picu.tarik-data') }}", {
                    no_rawat: kkpState.noRawat,
                }).done(function(res) {
                    kkpState.pasien = res.pasien || null;
                    kkpState.prefill = res.prefill || null;
                    if (res.default_pj) {
                        kkpState.defaultPj = res.default_pj;
                    }
                    kkpRenderPatientInfo(kkpState.pasien);
                    kkpRenderCpptPicker(res.cppt_asesmen_list || []);
                });
            }

            function kkpLoadRiwayat(selectId) {
                return $.get("{{ route('kriteria-keluar-picu.get') }}", {
                    no_rawat: kkpState.noRawat,
                }).done(function(res) {
                    kkpState.records = Array.isArray(res) ? res : (res ? [res] : []);
                    if (selectId) {
                        const rec = kkpState.records.find(r => String(r.id) === String(selectId));
                        kkpPopulateRiwayatSelect(kkpState.records, rec ? rec.id : '');
                        if (rec) {
                            kkpFillFormFromRecord(rec);
                            return;
                        }
                    }
                    if (kkpState.records.length > 0) {
                        kkpPopulateRiwayatSelect(kkpState.records, kkpState.records[0].id);
                        kkpFillFormFromRecord(kkpState.records[0]);
                    } else {
                        kkpPopulateRiwayatSelect([], '');
                        kkpModeBaru();
                    }
                });
            }

            function showModalKriteriaKeluarPicu(noRawat) {
                kkpInitSelect2();
                kkpResetModal();

                kkpState.noRawat = noRawat || '';
                $('#kkp_no_rawat').val(kkpState.noRawat);
                $('#kkp_header_subinfo').text('Memuat data pasien...');
                $('#modalKriteriaKeluarPicu').modal('show');

                kkpTarikDataAwal().always(function() {
                    kkpLoadRiwayat();
                });
            }

            $(document).on('hidden.bs.modal', '#modalKriteriaKeluarPicu', function() {
                kkpResetModal();
            });

            function kkpSimpanData() {
                const kriteriaDipilih = kkpGetCheckedItems();
                const kdPj = $('#kkp_kd_dokter_pj').val();

                if (kriteriaDipilih.length === 0) {
                    $('#kkp_err_checklist').removeClass('d-none');
                    Swal.fire('Checklist Belum Dipilih',
                        'Minimal pilih 1 checklist kriteria keluar PICU sebelum menyimpan.', 'warning');
                    return;
                }
                if (!kdPj) {
                    Swal.fire('Perhatian',
                        'Dokter Penanggung Jawab PICU wajib dipilih agar notifikasi validasi terkirim.', 'warning');
                    return;
                }

                const payload = {
                    _token: "{{ csrf_token() }}",
                    id: $('#kkp_id').val() || null,
                    no_rawat: $('#kkp_no_rawat').val(),
                    tanggal: $('#kkp_tanggal').val(),
                    jam: $('#kkp_jam').val(),
                    usia_saat_keluar: $('#kkp_usia_saat_keluar').val(),
                    diagnosis_medis: $('#kkp_diagnosis_medis').val(),
                    kriteria_dipilih: kriteriaDipilih,
                    kondisi_lain_teks: $('#kkp_kondisi_lain_teks').val(),
                    keterangan: $('#kkp_keterangan').val(),
                    kesimpulan: $('#kkp_kesimpulan').val(),
                    dipindahkan_ke_ruang: $('#kkp_dipindahkan_ke_ruang').val(),
                    kd_dokter_pj: kdPj,
                };

                const $btns = $('#kkp_btn_simpan_top, #kkp_btn_simpan_footer');
                $btns.prop('disabled', true);

                $.ajax({
                    url: "{{ route('kriteria-keluar-picu.simpan') }}",
                    type: 'POST',
                    data: payload,
                    success: function(res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Tersimpan!',
                            text: res.message || 'Checklist Pasien Keluar PICU berhasil disimpan.',
                            timer: 1800,
                            showConfirmButton: false,
                        });
                        const savedId = res.data?.id || '';
                        kkpLoadRiwayat(savedId);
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

            function kkpHapusData() {
                const id = $('#kkp_id').val();
                if (!id) return;

                Swal.fire({
                    title: 'Hapus Checklist Keluar PICU?',
                    text: 'Data ini akan dihapus permanen (tercatat di Audit Log).',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                }).then(function(result) {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: "{{ route('kriteria-keluar-picu.hapus') }}",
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
                            kkpLoadRiwayat();
                        },
                        error: function(xhr) {
                            Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menghapus data.',
                                'error');
                        },
                    });
                });
            }

            function kkpCetakPdf() {
                const id = $('#kkp_id').val();
                if (!id) {
                    Swal.fire('Perhatian', 'Simpan data terlebih dahulu sebelum mencetak RM 4Q2.', 'warning');
                    return;
                }
                const url = "{{ route('kriteria-keluar-picu.print') }}?id=" + encodeURIComponent(id);
                window.open(url, '_blank');
            }

            function kkpBukaAuditLog() {
                if (typeof window.ERM_CAN_ACCESS_AUDIT !== 'undefined' && !window.ERM_CAN_ACCESS_AUDIT) {
                    Swal.fire('Akses Ditolak', 'Anda tidak memiliki hak akses untuk melihat Audit Log.', 'warning');
                    return;
                }
                if (typeof window.showAuditLog === 'function') {
                    window.showAuditLog({
                        no_rawat: kkpState.noRawat,
                        table: ['rsia_kriteria_keluar_picu', 'rsia_kriteria_keluar_picu_detail'],
                    }, {
                        no_rawat: kkpState.noRawat,
                        title: 'Log Audit Checklist Pasien Keluar PICU (RM 4Q2)',
                    });
                } else {
                    Swal.fire('Info', 'Komponen Audit Log belum termuat di halaman ini.', 'info');
                }
            }

            window.showModalKriteriaKeluarPicu = showModalKriteriaKeluarPicu;
            window.kkpResetModal = kkpResetModal;
            window.kkpToggleCpptPicker = kkpToggleCpptPicker;
            window.kkpUpdateCheckState = kkpUpdateCheckState;
            window.kkpClearAllChecks = kkpClearAllChecks;
            window.kkpPilihRiwayat = kkpPilihRiwayat;
            window.kkpModeBaru = kkpModeBaru;
            window.kkpSimpanData = kkpSimpanData;
            window.kkpHapusData = kkpHapusData;
            window.kkpCetakPdf = kkpCetakPdf;
            window.kkpBukaAuditLog = kkpBukaAuditLog;
        })(window, jQuery);
    </script>
@endpush
