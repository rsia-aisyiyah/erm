@php
    $kknDokterList = \App\Models\Dokter::where('status', '1')
        ->orderBy('nm_dokter', 'asc')
        ->get(['kd_dokter', 'nm_dokter']);
    $kknCatalog = \App\Http\Controllers\RsiaKriteriaKeluarNicuController::getCatalog();
    $kknPegawaiLogin = session()->get('pegawai');
    $kknLoginNik = trim((string) ($kknPegawaiLogin->nik ?? ''));
    $kknLoginNama = trim((string) ($kknPegawaiLogin->nama ?? ''));
    $kknCanAudit = \App\Models\RsiaErmMenu::canAccessAudit($kknPegawaiLogin);

    $kknColGroups = [1 => [], 2 => [], 3 => []];
    $kknKondisiLain = null;
    foreach ($kknCatalog as $grpKey => $grpMeta) {
        $col = (int) ($grpMeta['kolom_layout'] ?? 1);
        if ($col === 4 || $grpKey === 'KONDISI_LAIN') {
            $kknKondisiLain = $grpMeta;
        } else {
            $kknColGroups[in_array($col, [1, 2, 3], true) ? $col : 1][] = $grpMeta;
        }
    }
@endphp

@push('style')
    <style>
        #modalKriteriaKeluarNicu .modal-content {
            border: none;
            background: #f1f5f9;
            overflow: hidden;
        }

        #modalKriteriaKeluarNicu .kkn-header {
            background: linear-gradient(135deg, #78350f 0%, #b45309 55%, #d97706 100%);
            color: #ffffff;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        #modalKriteriaKeluarNicu .kkn-header .btn-close {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.16);
            filter: invert(1) grayscale(100%) brightness(200%);
            opacity: 0.92;
            margin: 0 !important;
        }

        #modalKriteriaKeluarNicu .kkn-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            margin-bottom: 14px;
            overflow: hidden;
        }

        #modalKriteriaKeluarNicu .kkn-card-hdr {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 9px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        #modalKriteriaKeluarNicu .kkn-card-title {
            font-size: 12.5px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: 0.2px;
            margin: 0;
        }

        #modalKriteriaKeluarNicu .kkn-patient-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px 16px;
            font-size: 12px;
        }

        #modalKriteriaKeluarNicu .kkn-col-alamat {
            grid-column: span 2;
        }

        @media (max-width: 991.98px) {
            #modalKriteriaKeluarNicu .kkn-patient-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            #modalKriteriaKeluarNicu .kkn-col-alamat {
                grid-column: span 1;
            }
        }

        @media (max-width: 575.98px) {
            #modalKriteriaKeluarNicu .kkn-patient-grid {
                grid-template-columns: 1fr;
            }
        }

        #modalKriteriaKeluarNicu .kkn-meta-lbl {
            display: block;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #64748b;
            margin-bottom: 1px;
        }

        #modalKriteriaKeluarNicu .kkn-meta-val {
            font-weight: 700;
            color: #0f172a;
        }

        /* Grid 3 kolom checklist RM 4Q3 */
        #modalKriteriaKeluarNicu .kkn-cols-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        @media (max-width: 991.98px) {
            #modalKriteriaKeluarNicu .kkn-cols-grid {
                grid-template-columns: 1fr;
            }
        }

        #modalKriteriaKeluarNicu .kkn-grp-box {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            padding: 10px 12px;
            margin-bottom: 10px;
        }

        #modalKriteriaKeluarNicu .kkn-grp-box:last-child {
            margin-bottom: 0;
        }

        #modalKriteriaKeluarNicu .kkn-grp-title {
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 0.4px;
            color: #92400e;
            text-transform: uppercase;
            border-bottom: 1px dashed #cbd5e1;
            padding-bottom: 5px;
            margin-bottom: 8px;
        }

        #modalKriteriaKeluarNicu .kkn-check-item {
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

        #modalKriteriaKeluarNicu .kkn-check-item:last-child {
            margin-bottom: 0;
        }

        #modalKriteriaKeluarNicu .kkn-check-item:hover {
            border-color: #94a3b8;
            background: #f8fafc;
        }

        #modalKriteriaKeluarNicu .kkn-check-item.is-checked {
            border-color: #d97706;
            background: #fffbeb;
        }

        #modalKriteriaKeluarNicu .kkn-check-item input[type="checkbox"] {
            width: 17px;
            height: 17px;
            margin-top: 1px;
            flex-shrink: 0;
            cursor: pointer;
        }

        /* Picker CPPT Asesmen */
        #modalKriteriaKeluarNicu .kkn-cppt-picker {
            border: 1px solid #fde68a;
            background: #fffbeb;
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 10px;
        }

        #modalKriteriaKeluarNicu .kkn-cppt-list {
            max-height: 195px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        #modalKriteriaKeluarNicu .kkn-cppt-option {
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

        #modalKriteriaKeluarNicu .kkn-cppt-option:hover {
            border-color: #d97706;
            background: #f8fafc;
        }

        #modalKriteriaKeluarNicu .kkn-cppt-option.is-selected {
            border-color: #d97706;
            background: #fef3c7;
        }

        #modalKriteriaKeluarNicu .select2-container--default .select2-selection--single {
            height: 34px;
            border-color: #ced4da;
            border-radius: 6px;
            display: flex;
            align-items: center;
        }

        #modalKriteriaKeluarNicu .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 32px;
            font-size: 12.5px;
        }

        #modalKriteriaKeluarNicu .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 32px;
        }
    </style>
@endpush

<div class="modal fade" id="modalKriteriaKeluarNicu" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-fullscreen-lg-down">
        <div class="modal-content">
            <!-- Header Modal -->
            <div class="kkn-header">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div class="rounded-3 bg-white bg-opacity-10 p-2 d-flex align-items-center justify-content-center"
                        style="width:40px;height:40px;">
                        <i class="bi bi-box-arrow-right fs-5 text-white"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h5 class="mb-0 fw-bold" style="font-size:15.5px;">
                                KRITERIA PASIEN KELUAR NEONATUS INTENSIVE CARE UNIT (NICU)
                            </h5>
                            <span class="badge bg-light text-warning-emphasis fw-bold" style="font-size:10.5px;">KELUAR
                                NICU</span>
                            <span class="badge bg-light text-dark font-monospace" style="font-size:10.5px;">RM
                                4Q3</span>
                        </div>
                        <small class="text-white-50" id="kkn_header_subinfo" style="font-size:11.5px;">
                            Memuat data pasien...
                        </small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    @if ($kknCanAudit)
                        <button type="button" class="btn btn-outline-light btn-sm fw-semibold"
                            onclick="kknBukaAuditLog()" title="Riwayat Audit Perubahan Data">
                            <i class="bi bi-shield-check me-1"></i> Log Audit
                        </button>
                    @endif
                    <button type="button" class="btn btn-light btn-sm fw-bold text-dark" id="kkn_btn_cetak"
                        onclick="kknCetakPdf()" disabled title="Simpan formulir terlebih dahulu untuk mencetak dokumen">
                        <i class="bi bi-printer-fill me-1 text-primary"></i> Cetak RM 4Q3
                    </button>
                    <button type="button" class="btn btn-light text-warning-emphasis btn-sm fw-bold px-3 shadow-sm"
                        id="kkn_btn_simpan_top" onclick="kknSimpanData()">
                        <i class="bi bi-save2-fill me-1"></i> Simpan
                    </button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <!-- Body Modal -->
            <div class="modal-body p-3">
                <form id="kkn_form" onsubmit="return false;">
                    <input type="hidden" id="kkn_id" name="id" value="">
                    <input type="hidden" id="kkn_no_rawat" name="no_rawat" value="">
                    <input type="hidden" id="kkn_usia_saat_keluar" name="usia_saat_keluar" value="">

                    <!-- Toolbar Riwayat & Hak Akses Pembuat -->
                    <div class="kkn-card">
                        <div
                            class="p-2 px-3 d-flex align-items-center justify-content-between flex-wrap gap-2 bg-white">
                            <div class="d-flex align-items-center gap-2 flex-wrap flex-grow-1">
                                <span class="badge bg-warning bg-opacity-25 text-warning-emphasis fw-bold"
                                    style="font-size:11px;">
                                    <i class="bi bi-clock-history me-1"></i> Riwayat Keluar NICU
                                </span>
                                <select id="kkn_riwayat_select" class="form-select form-select-sm"
                                    style="max-width:380px;" onchange="kknPilihRiwayat(this.value)">
                                    <option value="">-- Pengajuan Keluar Baru --</option>
                                </select>
                                <button type="button" class="btn btn-outline-warning text-dark btn-sm fw-semibold"
                                    onclick="kknModeBaru()">
                                    <i class="bi bi-plus-circle me-1"></i> Baru
                                </button>
                                <button type="button" class="btn btn-primary btn-sm fw-semibold" id="kkn_btn_cetak_bar"
                                    onclick="kknCetakPdf()" disabled
                                    title="Simpan formulir terlebih dahulu untuk mencetak dokumen">
                                    <i class="bi bi-printer-fill me-1"></i> Cetak RM 4Q3
                                </button>
                                @if ($kknCanAudit)
                                    <button type="button" class="btn btn-outline-secondary btn-sm fw-semibold"
                                        onclick="kknBukaAuditLog()" title="Lihat Riwayat Audit Log Keluar NICU">
                                        <i class="bi bi-shield-check me-1"></i> Audit Log
                                    </button>
                                @endif
                                <button type="button" class="btn btn-outline-danger btn-sm fw-semibold d-none"
                                    id="kkn_btn_hapus" onclick="kknHapusData()">
                                    <i class="bi bi-trash me-1"></i> Hapus
                                </button>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border d-none"
                                    id="kkn_owner_locked_badge" style="font-size:10.5px;">
                                    <i class="bi bi-lock-fill me-1"></i><span id="kkn_owner_locked_text">Mode baca saja
                                        (bukan pembuat)</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Banner Status Validasi Dokter -->
                    <div id="kkn_validasi_banner" class="d-none mb-3"></div>

                    <!-- Identitas Pasien -->
                    <div class="kkn-card">
                        <div class="kkn-card-hdr">
                            <h6 class="kkn-card-title">
                                <i class="bi bi-person-vcard-fill text-warning me-1"></i> Identitas Pasien
                            </h6>
                            <span class="badge bg-light text-dark border" style="font-size:11px;">
                                <i class="bi bi-person-lock text-warning me-1"></i>
                                PPA Pembuat: <strong id="kkn_pengisi_hdr">{{ $kknLoginNama ?: '-' }}</strong>
                            </span>
                        </div>
                        <div class="p-3">
                            <div class="kkn-patient-grid">
                                <div>
                                    <span class="kkn-meta-lbl">No. Rekam Medis</span>
                                    <span class="kkn-meta-val font-monospace" id="kkn_info_no_rm">-</span>
                                </div>
                                <div>
                                    <span class="kkn-meta-lbl">Nama Pasien</span>
                                    <span class="kkn-meta-val" id="kkn_info_nama">-</span>
                                </div>
                                <div>
                                    <span class="kkn-meta-lbl">Tgl. Lahir &amp; Usia</span>
                                    <span class="kkn-meta-val">
                                        <span id="kkn_info_tgl_lahir">-</span>
                                        <span class="badge bg-warning text-dark ms-1" id="kkn_info_usia">-</span>
                                    </span>
                                </div>
                                <div>
                                    <span class="kkn-meta-lbl">Jenis Kelamin</span>
                                    <span class="kkn-meta-val" id="kkn_info_jk">-</span>
                                </div>
                                <div>
                                    <span class="kkn-meta-lbl">No. Rawat</span>
                                    <span class="kkn-meta-val font-monospace" id="kkn_info_no_rawat">-</span>
                                </div>
                                <div>
                                    <span class="kkn-meta-lbl">Ruang / Poli Asal</span>
                                    <span class="kkn-meta-val" id="kkn_info_ruang_asal">-</span>
                                </div>
                                <div class="kkn-col-alamat">
                                    <span class="kkn-meta-lbl">Alamat</span>
                                    <span class="kkn-meta-val fw-normal" id="kkn_info_alamat">-</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 1: DIAGNOSIS MEDIS -->
                    <div class="kkn-card">
                        <div class="kkn-card-hdr">
                            <h6 class="kkn-card-title">
                                <i class="bi bi-clipboard2-pulse-fill text-primary me-1"></i> Diagnosis Medis
                            </h6>
                            <button type="button" class="btn btn-outline-primary btn-sm fw-semibold"
                                id="kkn_btn_toggle_cppt" onclick="kknToggleCpptPicker()">
                                <i class="bi bi-journal-medical me-1"></i>
                                Pilih dari CPPT (Asesmen)
                                <span class="badge bg-primary ms-1" id="kkn_cppt_count_badge">0</span>
                            </button>
                        </div>
                        <div class="p-3">
                            <div class="kkn-cppt-picker d-none" id="kkn_cppt_picker_box">
                                <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-1">
                                    <span class="fw-bold small text-warning-emphasis">
                                        <i class="bi bi-ui-radios me-1"></i>
                                        Pilih Salah Satu Asesmen (A) dari CPPT Pasien:
                                    </span>
                                    <button type="button"
                                        class="btn btn-sm btn-link text-muted p-0 text-decoration-none"
                                        style="font-size:11px;" onclick="kknToggleCpptPicker(false)">
                                        <i class="bi bi-x-lg"></i> Tutup
                                    </button>
                                </div>
                                <div class="kkn-cppt-list" id="kkn_cppt_list">
                                    <div class="small text-muted fst-italic py-2 text-center">
                                        Belum ada data Asesmen (A) pada CPPT pasien ini.
                                    </div>
                                </div>
                            </div>

                            <label for="kkn_diagnosis_medis" class="form-label fw-bold small mb-1">
                                Diagnosis Medis <span class="text-muted fw-normal">(Free text — dapat diisi bebas atau
                                    dipilih dari Asesmen CPPT)</span>
                            </label>
                            <textarea id="kkn_diagnosis_medis" name="diagnosis_medis" rows="3" class="form-control form-control-sm"
                                placeholder="Tuliskan diagnosis medis pasien atau klik 'Pilih dari CPPT (Asesmen)' di atas..."></textarea>
                        </div>
                    </div>

                    <!-- BAGIAN 2: KRITERIA KRITERIA KELUAR NICU (3 KOLOM RM 4Q3) -->
                    <div class="kkn-card">
                        <div class="kkn-card-hdr">
                            <h6 class="kkn-card-title">
                                <i class="bi bi-ui-checks text-warning me-1"></i>
                                Kriteria Klinis Keluar NICU
                            </h6>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle"
                                    id="kkn_badge_count_checked" style="font-size:11px;">
                                    0 kriteria dipilih (minimal 1 wajib)
                                </span>
                                <button type="button" class="btn btn-outline-secondary btn-sm"
                                    id="kkn_btn_reset_chk" style="font-size:11px;" onclick="kknClearAllChecks()">
                                    Reset Checklist
                                </button>
                            </div>
                        </div>
                        <div class="p-3">
                            <div class="kkn-cols-grid">
                                @foreach ([1, 2, 3] as $colIdx)
                                    <div>
                                        @foreach ($kknColGroups[$colIdx] as $grp)
                                            <div class="kkn-grp-box">
                                                <div class="kkn-grp-title">{{ $grp['judul'] }}</div>
                                                @foreach ($grp['items'] as $kode => $uraian)
                                                    <label class="kkn-check-item" for="kkn_chk_{{ $kode }}">
                                                        <input type="checkbox" class="form-check-input kkn-chk-input"
                                                            id="kkn_chk_{{ $kode }}"
                                                            value="{{ $kode }}"
                                                            onchange="kknUpdateCheckState()">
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

                            <!-- Kondisi Lain (Full Width sesuai RM 4Q3) -->
                            @if ($kknKondisiLain)
                                <div class="kkn-grp-box mt-3">
                                    <div class="kkn-grp-title">{{ $kknKondisiLain['judul'] }}</div>
                                    <div class="row g-2">
                                        @foreach ($kknKondisiLain['items'] as $kode => $uraian)
                                            @php $isLainnya = !empty($kknKondisiLain['items_meta'][$kode]['has_input']) || $kode === 'kl_lainnya'; @endphp
                                            <div class="{{ $isLainnya ? 'col-12' : 'col-md-6 col-12' }}">
                                                <label class="kkn-check-item h-100" for="kkn_chk_{{ $kode }}">
                                                    <input type="checkbox" class="form-check-input kkn-chk-input"
                                                        id="kkn_chk_{{ $kode }}" value="{{ $kode }}"
                                                        onchange="kknUpdateCheckState()">
                                                    <span class="small text-dark flex-grow-1"
                                                        style="font-size:12px;line-height:1.38;">
                                                        {{ $uraian }}
                                                        @if ($isLainnya)
                                                            <input type="text" id="kkn_kondisi_lain_teks"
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

                            <div class="alert alert-danger py-2 px-3 mt-2 mb-0 small d-none" id="kkn_err_checklist">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                Minimal pilih <strong>1 checklist kriteria keluar NICU</strong> sebelum menyimpan.
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 3: KETERANGAN, KESIMPULAN, PPA PEMBUAT & DOKTER PJ NICU -->
                    <div class="kkn-card mb-0">
                        <div class="kkn-card-hdr">
                            <h6 class="kkn-card-title">
                                <i class="bi bi-file-earmark-check-fill text-warning me-1"></i>
                                Keterangan, Kesimpulan &amp; Validasi Dokter Penanggung Jawab NICU
                            </h6>
                        </div>
                        <div class="p-3">
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="kkn_keterangan" class="form-label fw-bold small mb-1">
                                        Keterangan:
                                    </label>
                                    <textarea id="kkn_keterangan" name="keterangan" rows="3" class="form-control form-control-sm"
                                        placeholder="Tuliskan keterangan klinis tambahan saat pasien akan keluar dari NICU..."></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label for="kkn_kesimpulan" class="form-label fw-bold small mb-1">
                                        Kesimpulan:
                                    </label>
                                    <input type="text" id="kkn_kesimpulan" name="kesimpulan"
                                        class="form-control form-control-sm mb-2 fw-semibold"
                                        value="Pasien dapat dipindahkan dari NICU">

                                    <label for="kkn_dipindahkan_ke_ruang" class="form-label fw-bold small mb-1">
                                        Dipindahkan ke ruang:
                                    </label>
                                    <input type="text" id="kkn_dipindahkan_ke_ruang" name="dipindahkan_ke_ruang"
                                        class="form-control form-control-sm"
                                        placeholder="Contoh: Ruang Perinatologi / Rawat Gabung / Pulang...">
                                </div>
                            </div>

                            <div class="p-3 rounded-3 border bg-light">
                                <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
                                    <span class="fw-bold small text-dark">
                                        <i class="bi bi-patch-check-fill text-warning me-1"></i>
                                        Dokter Penanggung Jawab NICU (Penerima Notifikasi Validasi Dokter) &amp; PPA
                                        Pembuat
                                    </span>
                                    <span class="badge bg-warning bg-opacity-25 text-warning-emphasis border"
                                        style="font-size:10.5px;">
                                        <i class="bi bi-bell-fill me-1"></i>Notifikasi validasi dikirim otomatis ke
                                        Dokter PJ NICU
                                    </span>
                                </div>
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-2 col-6">
                                        <label for="kkn_tanggal"
                                            class="form-label small fw-semibold mb-1">Tanggal</label>
                                        <input type="date" id="kkn_tanggal" name="tanggal"
                                            class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
                                    </div>
                                    <div class="col-md-2 col-6">
                                        <label for="kkn_jam" class="form-label small fw-semibold mb-1">Jam
                                            (WIB)</label>
                                        <input type="time" id="kkn_jam" name="jam"
                                            class="form-control form-control-sm" value="{{ date('H:i') }}">
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <label for="kkn_kd_dokter_pj" class="form-label small fw-semibold mb-1">
                                            Dokter Penanggung Jawab NICU <span class="text-danger">*</span>
                                        </label>
                                        <select id="kkn_kd_dokter_pj" name="kd_dokter_pj"
                                            class="form-select form-select-sm" style="width:100%;">
                                            <option value="">-- Pilih Dokter PJ NICU --</option>
                                            @foreach ($kknDokterList as $dok)
                                                <option value="{{ $dok->kd_dokter }}">{{ $dok->nm_dokter }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <label for="kkn_pengisi_display" class="form-label small fw-semibold mb-1">
                                            <i class="bi bi-lock-fill text-secondary me-1"></i>PPA Pembuat Form
                                        </label>
                                        <input type="text" id="kkn_pengisi_display"
                                            class="form-control form-control-sm bg-white text-dark fw-semibold"
                                            value="{{ $kknLoginNama ? $kknLoginNama . ($kknLoginNik ? ' (' . $kknLoginNik . ')' : '') : '-' }}"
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
                    <button type="button" class="btn btn-outline-primary btn-sm fw-bold" id="kkn_btn_cetak_footer"
                        onclick="kknCetakPdf()" disabled
                        title="Simpan formulir terlebih dahulu untuk mencetak dokumen">
                        <i class="bi bi-printer-fill me-1"></i> Cetak Dokumen RM 4Q3
                    </button>
                    <button type="button" class="btn btn-warning text-dark btn-sm fw-bold px-4"
                        id="kkn_btn_simpan_footer" onclick="kknSimpanData()">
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

            const kknState = {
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
                    nik: @json($kknLoginNik),
                    nama: @json($kknLoginNama),
                },
                select2Ready: false,
            };

            function kknEscapeHtml(str) {
                return String(str || '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function kknFormatUserLabel(nama, nik) {
                const n = String(nama || '').trim();
                const k = String(nik || '').trim();
                if (n && k) return `${n} (${k})`;
                return n || k || '-';
            }

            function kknFormatTanggalId(ymd) {
                if (!ymd || String(ymd).startsWith('0000')) return '-';
                const parts = String(ymd).slice(0, 10).split('-');
                if (parts.length !== 3) return ymd;
                return `${parts[2]}-${parts[1]}-${parts[0]}`;
            }

            function kknSetPengisiDisplay(nama, nik) {
                $('#kkn_pengisi_display').val(kknFormatUserLabel(nama, nik));
                $('#kkn_pengisi_hdr').text(nama || nik || '-');
            }

            function kknInitSelect2() {
                if (kknState.select2Ready || !$.fn.select2) return;
                $('#kkn_kd_dokter_pj').select2({
                    dropdownParent: $('#modalKriteriaKeluarNicu'),
                    width: '100%',
                    placeholder: '-- Pilih Dokter PJ NICU --',
                    allowClear: true,
                });
                kknState.select2Ready = true;
            }

            function kknSetSelectVal(selector, val) {
                const $el = $(selector);
                if (val && $el.find(`option[value="${String(val).replace(/"/g, '\\"')}"]`).length === 0) {
                    $el.append(new Option(val, val, true, true));
                }
                $el.val(val || '').trigger('change');
            }

            function kknRenderCpptPicker(list) {
                kknState.cpptList = Array.isArray(list) ? list : [];
                $('#kkn_cppt_count_badge').text(kknState.cpptList.length);

                const $list = $('#kkn_cppt_list');
                $list.empty();

                if (kknState.cpptList.length === 0) {
                    $list.html(
                        '<div class="small text-muted fst-italic py-2 text-center">Belum ada data Asesmen (A) pada CPPT pasien ini.</div>'
                        );
                    return;
                }

                kknState.cpptList.forEach(function(item, idx) {
                    const radioId = `kkn_cppt_radio_${idx}`;
                    const $row = $(`
                        <label class="kkn-cppt-option" for="${radioId}">
                            <input type="radio" class="form-check-input mt-1 flex-shrink-0" name="kkn_cppt_asesmen_choice"
                                id="${radioId}" value="${idx}">
                            <div class="flex-grow-1" style="min-width:0;">
                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1" style="font-size:11px;">
                                    <span class="badge bg-warning bg-opacity-25 text-warning-emphasis">${kknEscapeHtml(item.sumber)}</span>
                                    <strong class="text-dark font-monospace">${kknEscapeHtml(item.tgl_label)}</strong>
                                    <span class="text-muted">&bull; ${kknEscapeHtml(item.petugas_nama)}</span>
                                </div>
                                <div class="small text-dark" style="white-space:pre-line;font-size:12px;">${kknEscapeHtml(item.asesmen)}</div>
                            </div>
                        </label>
                    `);

                    $row.find('input[type="radio"]').on('change', function() {
                        $('#kkn_cppt_list .kkn-cppt-option').removeClass('is-selected');
                        $row.addClass('is-selected');
                        $('#kkn_diagnosis_medis').val(item.asesmen || '');
                    });

                    $list.append($row);
                });
            }

            function kknToggleCpptPicker(forceState) {
                const $box = $('#kkn_cppt_picker_box');
                if (typeof forceState === 'boolean') {
                    $box.toggleClass('d-none', !forceState);
                } else {
                    $box.toggleClass('d-none');
                }
            }

            function kknGetCheckedItems() {
                const selected = [];
                $('#modalKriteriaKeluarNicu .kkn-chk-input:checked').each(function() {
                    selected.push($(this).val());
                });
                return selected;
            }

            function kknUpdateCheckState() {
                $('#modalKriteriaKeluarNicu .kkn-chk-input').each(function() {
                    $(this).closest('.kkn-check-item').toggleClass('is-checked', this.checked);
                });

                const isLainnya = $('#kkn_chk_kl_lainnya').is(':checked');
                $('#kkn_kondisi_lain_teks').toggleClass('d-none', !isLainnya);
                if (!isLainnya) {
                    $('#kkn_kondisi_lain_teks').val('');
                }

                const selected = kknGetCheckedItems();
                const $badge = $('#kkn_badge_count_checked');
                if (selected.length > 0) {
                    $badge
                        .removeClass('bg-danger bg-opacity-10 text-danger border-danger-subtle')
                        .addClass('bg-warning bg-opacity-25 text-warning-emphasis border-warning-subtle')
                        .text(`${selected.length} kriteria dipilih`);
                    $('#kkn_err_checklist').addClass('d-none');
                } else {
                    $badge
                        .removeClass('bg-warning bg-opacity-25 text-warning-emphasis border-warning-subtle')
                        .addClass('bg-danger bg-opacity-10 text-danger border-danger-subtle')
                        .text('0 kriteria dipilih (minimal 1 wajib)');
                }
            }

            function kknClearAllChecks() {
                $('#modalKriteriaKeluarNicu .kkn-chk-input').prop('checked', false);
                $('#kkn_kondisi_lain_teks').val('').addClass('d-none');
                kknUpdateCheckState();
            }

            function kknSetReadOnlyMode(readOnly, ownerName) {
                const $editableFields = $(
                    '#kkn_diagnosis_medis, #kkn_kondisi_lain_teks, #kkn_keterangan, #kkn_kesimpulan, ' +
                    '#kkn_dipindahkan_ke_ruang, #kkn_tanggal, #kkn_jam, #kkn_kd_dokter_pj, ' +
                    '#modalKriteriaKeluarNicu .kkn-chk-input'
                );
                $editableFields.prop('disabled', !!readOnly);
                $('#kkn_btn_toggle_cppt, #kkn_btn_reset_chk').prop('disabled', !!readOnly);
                $('#kkn_btn_simpan_top, #kkn_btn_simpan_footer').toggleClass('d-none', !!readOnly);

                if (readOnly) {
                    $('#kkn_cppt_picker_box').addClass('d-none');
                    $('#kkn_owner_locked_badge').removeClass('d-none');
                    $('#kkn_owner_locked_text').text(`Edit & Hapus khusus pembuat: ${ownerName || 'PPA lain'}`);
                } else {
                    $('#kkn_owner_locked_badge').addClass('d-none');
                }
            }

            function kknRenderValidasiBanner(rec) {
                const $banner = $('#kkn_validasi_banner');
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
                                    Dokter Validator: <strong>${kknEscapeHtml(nmDok)}</strong>
                                    &bull; Waktu: <strong class="font-monospace">${kknEscapeHtml(waktu)}</strong>
                                </div>
                                ${catatan && catatan !== '-' ? `<div class="mt-1">Catatan Dokter: <strong>${kknEscapeHtml(catatan)}</strong></div>` : ''}
                            </div>
                        </div>
                    `);
                } else {
                    const nmPj = rec.nm_dokter_pj || rec.dokter_pj?.nm_dokter || 'Dokter PJ NICU';
                    $banner.removeClass('d-none').html(`
                        <div class="alert alert-warning border-warning py-2 px-3 mb-0 d-flex align-items-center gap-2 shadow-sm">
                            <i class="bi bi-hourglass-split fs-5 text-warning"></i>
                            <div class="small text-dark">
                                <strong>Menunggu Validasi Dokter:</strong> Notifikasi validasi telah dikirim ke
                                <strong>${kknEscapeHtml(nmPj)}</strong> melalui panel Notifikasi Dokter.
                            </div>
                        </div>
                    `);
                }
            }

            function kknToggleActionButtons(rec) {
                const hasRecord = !!(rec && rec.id);
                $('#kkn_btn_cetak, #kkn_btn_cetak_bar, #kkn_btn_cetak_footer')
                    .prop('disabled', !hasRecord)
                    .attr('title', hasRecord ?
                        'Cetak Checklist Pasien Keluar NICU (RM 4Q3)' :
                        'Simpan formulir terlebih dahulu untuk mencetak dokumen');

                if (!hasRecord) {
                    $('#kkn_btn_hapus').addClass('d-none');
                    kknSetReadOnlyMode(false, '');
                    return;
                }

                const ownerNik = String(rec.nip_petugas || '').trim();
                const ownerNama = String(rec.nm_petugas || rec.petugas?.nama || ownerNik || 'PPA pembuat').trim();
                const isOwner = kknState.currentUser.nik !== '' && ownerNik !== '' && ownerNik === kknState.currentUser
                    .nik;

                $('#kkn_btn_hapus').toggleClass('d-none', !isOwner);
                kknSetReadOnlyMode(!isOwner, ownerNama);
            }

            function kknRenderPatientInfo(pasien) {
                if (!pasien) return;
                $('#kkn_info_no_rm').text(pasien.no_rkm_medis || '-');
                $('#kkn_info_nama').text(pasien.nm_pasien || '-');
                $('#kkn_info_tgl_lahir').text(kknFormatTanggalId(pasien.tgl_lahir));
                $('#kkn_info_usia').text(pasien.usia_label || '-');
                $('#kkn_info_jk').text(pasien.jk === 'L' ? 'Laki-laki (L)' : (pasien.jk === 'P' ? 'Perempuan (P)' :
                    '-'));
                $('#kkn_info_no_rawat').text(pasien.no_rawat || kknState.noRawat);
                $('#kkn_info_ruang_asal').text(pasien.ruang_asal || '-');
                $('#kkn_info_alamat').text(pasien.alamat || '-');
                $('#kkn_usia_saat_keluar').val(pasien.usia_label || '');
                $('#kkn_header_subinfo').text(
                    `${pasien.nm_pasien || '-'} • RM: ${pasien.no_rkm_medis || '-'} • Usia: ${pasien.usia_label || '-'} • No. Rawat: ${pasien.no_rawat || kknState.noRawat}`
                );
            }

            function kknPopulateRiwayatSelect(records, activeId) {
                const $sel = $('#kkn_riwayat_select');
                $sel.empty().append('<option value="">-- Pengajuan Keluar Baru --</option>');
                (records || []).forEach(function(rec, idx) {
                    const tgl = kknFormatTanggalId(rec.tanggal);
                    const jam = rec.jam ? String(rec.jam).slice(0, 5) : '';
                    const pengisi = rec.nm_petugas || rec.petugas?.nama || rec.nip_petugas || '-';
                    const st = rec.status_validasi_dokter === 'Telah Divalidasi Dokter' ? '[Tervalidasi]' :
                        '[Menunggu Dokter]';
                    const label = `#${records.length - idx} • ${tgl} ${jam} • ${pengisi} • ${st}`;
                    $sel.append(new Option(label, rec.id));
                });
                $sel.val(activeId ? String(activeId) : '');
            }

            function kknFillFormFromRecord(rec) {
                if (!rec) {
                    kknModeBaru();
                    return;
                }

                kknSetReadOnlyMode(false, '');

                $('#kkn_id').val(rec.id || '');
                $('#kkn_no_rawat').val(rec.no_rawat || kknState.noRawat);
                $('#kkn_usia_saat_keluar').val(rec.usia_saat_keluar || (kknState.pasien?.usia_label || ''));
                $('#kkn_tanggal').val(rec.tanggal ? String(rec.tanggal).slice(0, 10) : '{{ date('Y-m-d') }}');
                $('#kkn_jam').val(rec.jam ? String(rec.jam).slice(0, 5) : '{{ date('H:i') }}');
                $('#kkn_diagnosis_medis').val(rec.diagnosis_medis || '');

                $('#modalKriteriaKeluarNicu .kkn-chk-input').prop('checked', false);
                const chosen = Array.isArray(rec.kriteria_dipilih) ? rec.kriteria_dipilih : [];
                chosen.forEach(function(kode) {
                    $(`#kkn_chk_${kode}`).prop('checked', true);
                });
                $('#kkn_kondisi_lain_teks').val(rec.kondisi_lain_teks || '');
                kknUpdateCheckState();

                $('#kkn_keterangan').val(rec.keterangan || '');
                $('#kkn_kesimpulan').val(rec.kesimpulan || 'Pasien dapat dipindahkan dari NICU');
                $('#kkn_dipindahkan_ke_ruang').val(rec.dipindahkan_ke_ruang || '');
                kknSetSelectVal('#kkn_kd_dokter_pj', rec.kd_dokter_pj || '');

                const pengisiNama = rec.nm_petugas || rec.petugas?.nama || '';
                const pengisiNik = rec.nip_petugas || '';
                kknSetPengisiDisplay(pengisiNama || kknState.currentUser.nama, pengisiNik || kknState.currentUser.nik);

                kknRenderValidasiBanner(rec);
                kknToggleActionButtons(rec);
            }

            function kknModeBaru() {
                const pre = kknState.prefill || {};
                kknSetReadOnlyMode(false, '');

                $('#kkn_id').val('');
                $('#kkn_riwayat_select').val('');
                $('#kkn_no_rawat').val(kknState.noRawat);
                $('#kkn_usia_saat_keluar').val(pre.usia_saat_keluar || kknState.pasien?.usia_label || '');
                $('#kkn_tanggal').val(pre.tanggal || '{{ date('Y-m-d') }}');
                $('#kkn_jam').val(pre.jam || '{{ date('H:i') }}');
                $('#kkn_diagnosis_medis').val('');
                $('#kkn_cppt_list input[type="radio"]').prop('checked', false);
                $('#kkn_cppt_list .kkn-cppt-option').removeClass('is-selected');

                kknClearAllChecks();
                $('#kkn_keterangan').val('');
                $('#kkn_kesimpulan').val(pre.kesimpulan || 'Pasien dapat dipindahkan dari NICU');
                $('#kkn_dipindahkan_ke_ruang').val('');

                const defPjKd = pre.kd_dokter_pj || kknState.defaultPj?.kd_dokter || '';
                kknSetSelectVal('#kkn_kd_dokter_pj', defPjKd);

                kknSetPengisiDisplay(kknState.currentUser.nama, kknState.currentUser.nik);
                kknRenderValidasiBanner(null);
                kknToggleActionButtons(null);
            }

            function kknResetModal() {
                kknState.noRawat = '';
                kknState.records = [];
                kknState.pasien = null;
                kknState.prefill = null;
                kknState.cpptList = [];

                kknSetReadOnlyMode(false, '');
                $('#kkn_id').val('');
                $('#kkn_no_rawat').val('');
                $('#kkn_usia_saat_keluar').val('');
                $('#kkn_riwayat_select').empty().append('<option value="">-- Pengajuan Keluar Baru --</option>').val(
                '');
                $('#kkn_info_no_rm, #kkn_info_nama, #kkn_info_tgl_lahir, #kkn_info_usia, #kkn_info_jk, #kkn_info_no_rawat, #kkn_info_ruang_asal, #kkn_info_alamat')
                    .text('-');
                $('#kkn_header_subinfo').text('Memuat data pasien...');

                $('#kkn_cppt_picker_box').addClass('d-none');
                $('#kkn_cppt_count_badge').text('0');
                $('#kkn_cppt_list').empty();

                $('#kkn_diagnosis_medis, #kkn_kondisi_lain_teks, #kkn_keterangan, #kkn_dipindahkan_ke_ruang').val('');
                $('#kkn_kesimpulan').val('Pasien dapat dipindahkan dari NICU');
                $('#kkn_tanggal').val('{{ date('Y-m-d') }}');
                $('#kkn_jam').val('{{ date('H:i') }}');
                $('#kkn_kd_dokter_pj').val('').trigger('change');

                kknClearAllChecks();
                $('#kkn_err_checklist').addClass('d-none');
                kknSetPengisiDisplay(kknState.currentUser.nama, kknState.currentUser.nik);
                kknRenderValidasiBanner(null);
                kknToggleActionButtons(null);

                $('#modalKriteriaKeluarNicu .modal-body').scrollTop(0);
            }

            function kknPilihRiwayat(id) {
                if (!id) {
                    kknModeBaru();
                    return;
                }
                const found = kknState.records.find(function(r) {
                    return String(r.id) === String(id);
                });
                if (found) {
                    kknFillFormFromRecord(found);
                }
            }

            function kknTarikDataAwal() {
                if (!kknState.noRawat) return $.Deferred().resolve().promise();
                return $.get("{{ route('kriteria-keluar-nicu.tarik-data') }}", {
                    no_rawat: kknState.noRawat,
                }).done(function(res) {
                    kknState.pasien = res.pasien || null;
                    kknState.prefill = res.prefill || null;
                    if (res.default_pj) {
                        kknState.defaultPj = res.default_pj;
                    }
                    kknRenderPatientInfo(kknState.pasien);
                    kknRenderCpptPicker(res.cppt_asesmen_list || []);
                });
            }

            function kknLoadRiwayat(selectId) {
                return $.get("{{ route('kriteria-keluar-nicu.get') }}", {
                    no_rawat: kknState.noRawat,
                }).done(function(res) {
                    kknState.records = Array.isArray(res) ? res : (res ? [res] : []);
                    if (selectId) {
                        const rec = kknState.records.find(r => String(r.id) === String(selectId));
                        kknPopulateRiwayatSelect(kknState.records, rec ? rec.id : '');
                        if (rec) {
                            kknFillFormFromRecord(rec);
                            return;
                        }
                    }
                    if (kknState.records.length > 0) {
                        kknPopulateRiwayatSelect(kknState.records, kknState.records[0].id);
                        kknFillFormFromRecord(kknState.records[0]);
                    } else {
                        kknPopulateRiwayatSelect([], '');
                        kknModeBaru();
                    }
                });
            }

            function showModalKriteriaKeluarNicu(noRawat) {
                kknInitSelect2();
                kknResetModal();

                kknState.noRawat = noRawat || '';
                $('#kkn_no_rawat').val(kknState.noRawat);
                $('#kkn_header_subinfo').text('Memuat data pasien...');
                $('#modalKriteriaKeluarNicu').modal('show');

                kknTarikDataAwal().always(function() {
                    kknLoadRiwayat();
                });
            }

            $(document).on('hidden.bs.modal', '#modalKriteriaKeluarNicu', function() {
                kknResetModal();
            });

            function kknSimpanData() {
                const kriteriaDipilih = kknGetCheckedItems();
                const kdPj = $('#kkn_kd_dokter_pj').val();

                if (kriteriaDipilih.length === 0) {
                    $('#kkn_err_checklist').removeClass('d-none');
                    Swal.fire('Checklist Belum Dipilih',
                        'Minimal pilih 1 checklist kriteria keluar NICU sebelum menyimpan.', 'warning');
                    return;
                }
                if (!kdPj) {
                    Swal.fire('Perhatian',
                        'Dokter Penanggung Jawab NICU wajib dipilih agar notifikasi validasi terkirim.', 'warning');
                    return;
                }

                const payload = {
                    _token: "{{ csrf_token() }}",
                    id: $('#kkn_id').val() || null,
                    no_rawat: $('#kkn_no_rawat').val(),
                    tanggal: $('#kkn_tanggal').val(),
                    jam: $('#kkn_jam').val(),
                    usia_saat_keluar: $('#kkn_usia_saat_keluar').val(),
                    diagnosis_medis: $('#kkn_diagnosis_medis').val(),
                    kriteria_dipilih: kriteriaDipilih,
                    kondisi_lain_teks: $('#kkn_kondisi_lain_teks').val(),
                    keterangan: $('#kkn_keterangan').val(),
                    kesimpulan: $('#kkn_kesimpulan').val(),
                    dipindahkan_ke_ruang: $('#kkn_dipindahkan_ke_ruang').val(),
                    kd_dokter_pj: kdPj,
                };

                const $btns = $('#kkn_btn_simpan_top, #kkn_btn_simpan_footer');
                $btns.prop('disabled', true);

                $.ajax({
                    url: "{{ route('kriteria-keluar-nicu.simpan') }}",
                    type: 'POST',
                    data: payload,
                    success: function(res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Tersimpan!',
                            text: res.message || 'Checklist Pasien Keluar NICU berhasil disimpan.',
                            timer: 1800,
                            showConfirmButton: false,
                        });
                        const savedId = res.data?.id || '';
                        kknLoadRiwayat(savedId);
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

            function kknHapusData() {
                const id = $('#kkn_id').val();
                if (!id) return;

                Swal.fire({
                    title: 'Hapus Checklist Keluar NICU?',
                    text: 'Data ini akan dihapus permanen (tercatat di Audit Log).',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                }).then(function(result) {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: "{{ route('kriteria-keluar-nicu.hapus') }}",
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
                            kknLoadRiwayat();
                        },
                        error: function(xhr) {
                            Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menghapus data.',
                                'error');
                        },
                    });
                });
            }

            function kknCetakPdf() {
                const id = $('#kkn_id').val();
                if (!id) {
                    Swal.fire('Perhatian', 'Simpan data terlebih dahulu sebelum mencetak RM 4Q3.', 'warning');
                    return;
                }
                const url = "{{ route('kriteria-keluar-nicu.print') }}?id=" + encodeURIComponent(id);
                window.open(url, '_blank');
            }

            function kknBukaAuditLog() {
                if (typeof window.ERM_CAN_ACCESS_AUDIT !== 'undefined' && !window.ERM_CAN_ACCESS_AUDIT) {
                    Swal.fire('Akses Ditolak', 'Anda tidak memiliki hak akses untuk melihat Audit Log.', 'warning');
                    return;
                }
                if (typeof window.showAuditLog === 'function') {
                    window.showAuditLog({
                        no_rawat: kknState.noRawat,
                        table: ['rsia_kriteria_keluar_nicu', 'rsia_kriteria_keluar_nicu_detail'],
                    }, {
                        no_rawat: kknState.noRawat,
                        title: 'Log Audit Checklist Pasien Keluar NICU (RM 4Q3)',
                    });
                } else {
                    Swal.fire('Info', 'Komponen Audit Log belum termuat di halaman ini.', 'info');
                }
            }

            window.showModalKriteriaKeluarNicu = showModalKriteriaKeluarNicu;
            window.kknResetModal = kknResetModal;
            window.kknToggleCpptPicker = kknToggleCpptPicker;
            window.kknUpdateCheckState = kknUpdateCheckState;
            window.kknClearAllChecks = kknClearAllChecks;
            window.kknPilihRiwayat = kknPilihRiwayat;
            window.kknModeBaru = kknModeBaru;
            window.kknSimpanData = kknSimpanData;
            window.kknHapusData = kknHapusData;
            window.kknCetakPdf = kknCetakPdf;
            window.kknBukaAuditLog = kknBukaAuditLog;
        })(window, jQuery);
    </script>
@endpush
