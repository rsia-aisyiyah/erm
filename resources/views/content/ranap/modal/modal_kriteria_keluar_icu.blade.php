@php
    $kkiDokterList = \App\Models\Dokter::where('status', '1')
        ->orderBy('nm_dokter', 'asc')
        ->get(['kd_dokter', 'nm_dokter']);
    $kkiCatalog = \App\Http\Controllers\RsiaKriteriaKeluarIcuController::getCatalog();
    $kkiPegawaiLogin = session()->get('pegawai');
    $kkiLoginNik = trim((string) ($kkiPegawaiLogin->nik ?? ''));
    $kkiLoginNama = trim((string) ($kkiPegawaiLogin->nama ?? ''));
    $kkiCanAudit = \App\Models\RsiaErmMenu::canAccessAudit($kkiPegawaiLogin);

    $kkiColGroups = [1 => [], 2 => [], 3 => []];
    $kkiKondisiLain = null;
    foreach ($kkiCatalog as $grpKey => $grpMeta) {
        $col = (int) ($grpMeta['kolom_layout'] ?? 1);
        if ($col === 4 || $grpKey === 'KONDISI_LAIN') {
            $kkiKondisiLain = $grpMeta;
        } else {
            $kkiColGroups[in_array($col, [1, 2, 3], true) ? $col : 1][] = $grpMeta;
        }
    }
@endphp

@push('style')
    <style>
        #modalKriteriaKeluarIcu .modal-content {
            border: none;
            background: #f1f5f9;
            overflow: hidden;
        }

        #modalKriteriaKeluarIcu .kki-header {
            background: linear-gradient(135deg, #064e3b 0%, #047857 55%, #0d9488 100%);
            color: #ffffff;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        #modalKriteriaKeluarIcu .kki-header .btn-close {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.16);
            filter: invert(1) grayscale(100%) brightness(200%);
            opacity: 0.92;
            margin: 0 !important;
        }

        #modalKriteriaKeluarIcu .kki-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            margin-bottom: 14px;
            overflow: hidden;
        }

        #modalKriteriaKeluarIcu .kki-card-hdr {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 9px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        #modalKriteriaKeluarIcu .kki-card-title {
            font-size: 12.5px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: 0.2px;
            margin: 0;
        }

        #modalKriteriaKeluarIcu .kki-patient-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px 16px;
            font-size: 12px;
        }

        #modalKriteriaKeluarIcu .kki-col-alamat {
            grid-column: span 2;
        }

        @media (max-width: 991.98px) {
            #modalKriteriaKeluarIcu .kki-patient-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            #modalKriteriaKeluarIcu .kki-col-alamat {
                grid-column: span 1;
            }
        }

        @media (max-width: 575.98px) {
            #modalKriteriaKeluarIcu .kki-patient-grid {
                grid-template-columns: 1fr;
            }
        }

        #modalKriteriaKeluarIcu .kki-meta-lbl {
            display: block;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #64748b;
            margin-bottom: 1px;
        }

        #modalKriteriaKeluarIcu .kki-meta-val {
            font-weight: 700;
            color: #0f172a;
        }

        /* Grid 3 kolom checklist RM 4Q1 */
        #modalKriteriaKeluarIcu .kki-cols-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        @media (max-width: 991.98px) {
            #modalKriteriaKeluarIcu .kki-cols-grid {
                grid-template-columns: 1fr;
            }
        }

        #modalKriteriaKeluarIcu .kki-grp-box {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            padding: 10px 12px;
            margin-bottom: 10px;
        }

        #modalKriteriaKeluarIcu .kki-grp-box:last-child {
            margin-bottom: 0;
        }

        #modalKriteriaKeluarIcu .kki-grp-title {
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 0.4px;
            color: #065f46;
            text-transform: uppercase;
            border-bottom: 1px dashed #cbd5e1;
            padding-bottom: 5px;
            margin-bottom: 8px;
        }

        #modalKriteriaKeluarIcu .kki-check-item {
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

        #modalKriteriaKeluarIcu .kki-check-item:last-child {
            margin-bottom: 0;
        }

        #modalKriteriaKeluarIcu .kki-check-item:hover {
            border-color: #94a3b8;
            background: #f8fafc;
        }

        #modalKriteriaKeluarIcu .kki-check-item.is-checked {
            border-color: #059669;
            background: #ecfdf5;
        }

        #modalKriteriaKeluarIcu .kki-check-item input[type="checkbox"] {
            width: 17px;
            height: 17px;
            margin-top: 1px;
            flex-shrink: 0;
            cursor: pointer;
        }

        /* Picker CPPT Asesmen (Pilih Salah Satu) */
        #modalKriteriaKeluarIcu .kki-cppt-picker {
            border: 1px solid #bae6fd;
            background: #f0f9ff;
            border-radius: 10px;
            padding: 10px 12px;
            margin-bottom: 10px;
        }

        #modalKriteriaKeluarIcu .kki-cppt-list {
            max-height: 195px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        #modalKriteriaKeluarIcu .kki-cppt-option {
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

        #modalKriteriaKeluarIcu .kki-cppt-option:hover {
            border-color: #0284c7;
            background: #f8fafc;
        }

        #modalKriteriaKeluarIcu .kki-cppt-option.is-selected {
            border-color: #0284c7;
            background: #e0f2fe;
        }

        #modalKriteriaKeluarIcu .select2-container--default .select2-selection--single {
            height: 34px;
            border-color: #ced4da;
            border-radius: 6px;
            display: flex;
            align-items: center;
        }

        #modalKriteriaKeluarIcu .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 32px;
            font-size: 12.5px;
        }

        #modalKriteriaKeluarIcu .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 32px;
        }
    </style>
@endpush

<div class="modal fade" id="modalKriteriaKeluarIcu" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-fullscreen-lg-down">
        <div class="modal-content">
            <!-- Header Modal -->
            <div class="kki-header">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div class="rounded-3 bg-white bg-opacity-10 p-2 d-flex align-items-center justify-content-center"
                        style="width:40px;height:40px;">
                        <i class="bi bi-box-arrow-right fs-5 text-white"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h5 class="mb-0 fw-bold" style="font-size:15.5px;">
                                KRITERIA PASIEN KELUAR INTENSIVE CARE UNIT (ICU)
                            </h5>
                            <span class="badge bg-light text-success fw-bold" style="font-size:10.5px;">KELUAR
                                ICU</span>
                            <span class="badge bg-light text-dark font-monospace" style="font-size:10.5px;">RM
                                4Q1</span>
                        </div>
                        <small class="text-white-50" id="kki_header_subinfo" style="font-size:11.5px;">
                            Memuat data pasien...
                        </small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    @if ($kkiCanAudit)
                        <button type="button" class="btn btn-outline-light btn-sm fw-semibold"
                            onclick="kkiBukaAuditLog()" title="Riwayat Audit Perubahan Data">
                            <i class="bi bi-shield-check me-1"></i> Log Audit
                        </button>
                    @endif
                    <button type="button" class="btn btn-light btn-sm fw-bold text-dark" id="kki_btn_cetak"
                        onclick="kkiCetakPdf()" disabled title="Simpan formulir terlebih dahulu untuk mencetak dokumen">
                        <i class="bi bi-printer-fill me-1 text-primary"></i> Cetak RM 4Q1
                    </button>
                    <button type="button" class="btn btn-warning text-dark btn-sm fw-bold px-3 shadow-sm"
                        id="kki_btn_simpan_top" onclick="kkiSimpanData()">
                        <i class="bi bi-save2-fill me-1"></i> Simpan
                    </button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <!-- Body Modal -->
            <div class="modal-body p-3">
                <form id="kki_form" onsubmit="return false;">
                    <input type="hidden" id="kki_id" name="id" value="">
                    <input type="hidden" id="kki_no_rawat" name="no_rawat" value="">
                    <input type="hidden" id="kki_usia_saat_keluar" name="usia_saat_keluar" value="">

                    <!-- Toolbar Riwayat & Hak Akses Pembuat -->
                    <div class="kki-card">
                        <div
                            class="p-2 px-3 d-flex align-items-center justify-content-between flex-wrap gap-2 bg-white">
                            <div class="d-flex align-items-center gap-2 flex-wrap flex-grow-1">
                                <span class="badge bg-success bg-opacity-10 text-success fw-bold"
                                    style="font-size:11px;">
                                    <i class="bi bi-clock-history me-1"></i> Riwayat Keluar ICU
                                </span>
                                <select id="kki_riwayat_select" class="form-select form-select-sm"
                                    style="max-width:380px;" onchange="kkiPilihRiwayat(this.value)">
                                    <option value="">-- Pengajuan Keluar Baru --</option>
                                </select>
                                <button type="button" class="btn btn-outline-success btn-sm fw-semibold"
                                    onclick="kkiModeBaru()">
                                    <i class="bi bi-plus-circle me-1"></i> Baru
                                </button>
                                <button type="button" class="btn btn-primary btn-sm fw-semibold" id="kki_btn_cetak_bar"
                                    onclick="kkiCetakPdf()" disabled
                                    title="Simpan formulir terlebih dahulu untuk mencetak dokumen">
                                    <i class="bi bi-printer-fill me-1"></i> Cetak RM 4Q1
                                </button>
                                @if ($kkiCanAudit)
                                    <button type="button" class="btn btn-outline-secondary btn-sm fw-semibold"
                                        onclick="kkiBukaAuditLog()" title="Lihat Riwayat Audit Log Keluar ICU">
                                        <i class="bi bi-shield-check me-1"></i> Audit Log
                                    </button>
                                @endif
                                <button type="button" class="btn btn-outline-danger btn-sm fw-semibold d-none"
                                    id="kki_btn_hapus" onclick="kkiHapusData()">
                                    <i class="bi bi-trash me-1"></i> Hapus
                                </button>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border d-none"
                                    id="kki_owner_locked_badge" style="font-size:10.5px;">
                                    <i class="bi bi-lock-fill me-1"></i><span id="kki_owner_locked_text">Mode baca saja
                                        (bukan pembuat)</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Banner Status Validasi Dokter -->
                    <div id="kki_validasi_banner" class="d-none mb-3"></div>

                    <!-- Identitas Pasien -->
                    <div class="kki-card">
                        <div class="kki-card-hdr">
                            <h6 class="kki-card-title">
                                <i class="bi bi-person-vcard-fill text-success me-1"></i> Identitas Pasien
                            </h6>
                            <span class="badge bg-light text-dark border" style="font-size:11px;">
                                <i class="bi bi-person-lock text-success me-1"></i>
                                PPA Pembuat: <strong id="kki_pengisi_hdr">{{ $kkiLoginNama ?: '-' }}</strong>
                            </span>
                        </div>
                        <div class="p-3">
                            <div class="kki-patient-grid">
                                <div>
                                    <span class="kki-meta-lbl">No. Rekam Medis</span>
                                    <span class="kki-meta-val font-monospace" id="kki_info_no_rm">-</span>
                                </div>
                                <div>
                                    <span class="kki-meta-lbl">Nama Pasien</span>
                                    <span class="kki-meta-val" id="kki_info_nama">-</span>
                                </div>
                                <div>
                                    <span class="kki-meta-lbl">Tgl. Lahir &amp; Usia</span>
                                    <span class="kki-meta-val">
                                        <span id="kki_info_tgl_lahir">-</span>
                                        <span class="badge bg-info text-dark ms-1" id="kki_info_usia">-</span>
                                    </span>
                                </div>
                                <div>
                                    <span class="kki-meta-lbl">Jenis Kelamin</span>
                                    <span class="kki-meta-val" id="kki_info_jk">-</span>
                                </div>
                                <div>
                                    <span class="kki-meta-lbl">No. Rawat</span>
                                    <span class="kki-meta-val font-monospace" id="kki_info_no_rawat">-</span>
                                </div>
                                <div>
                                    <span class="kki-meta-lbl">Ruang / Poli Asal</span>
                                    <span class="kki-meta-val" id="kki_info_ruang_asal">-</span>
                                </div>
                                <div class="kki-col-alamat">
                                    <span class="kki-meta-lbl">Alamat</span>
                                    <span class="kki-meta-val fw-normal" id="kki_info_alamat">-</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 1: DIAGNOSIS MEDIS (FREE TEXT + PILIH SALAH SATU DARI CPPT ASESMEN) -->
                    <div class="kki-card">
                        <div class="kki-card-hdr">
                            <h6 class="kki-card-title">
                                <i class="bi bi-clipboard2-pulse-fill text-primary me-1"></i> Diagnosis Medis
                            </h6>
                            <button type="button" class="btn btn-outline-primary btn-sm fw-semibold"
                                id="kki_btn_toggle_cppt" onclick="kkiToggleCpptPicker()">
                                <i class="bi bi-journal-medical me-1"></i>
                                Pilih dari CPPT (Asesmen)
                                <span class="badge bg-primary ms-1" id="kki_cppt_count_badge">0</span>
                            </button>
                        </div>
                        <div class="p-3">
                            <!-- Panel Pilih Salah Satu CPPT Asesmen -->
                            <div class="kki-cppt-picker d-none" id="kki_cppt_picker_box">
                                <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-1">
                                    <span class="fw-bold small text-primary">
                                        <i class="bi bi-ui-radios me-1"></i>
                                        Pilih Salah Satu Asesmen (A) dari CPPT Pasien:
                                    </span>
                                    <button type="button"
                                        class="btn btn-sm btn-link text-muted p-0 text-decoration-none"
                                        style="font-size:11px;" onclick="kkiToggleCpptPicker(false)">
                                        <i class="bi bi-x-lg"></i> Tutup
                                    </button>
                                </div>
                                <div class="kki-cppt-list" id="kki_cppt_list">
                                    <div class="small text-muted fst-italic py-2 text-center">
                                        Belum ada data Asesmen (A) pada CPPT pasien ini.
                                    </div>
                                </div>
                            </div>

                            <label for="kki_diagnosis_medis" class="form-label fw-bold small mb-1">
                                Diagnosis Medis <span class="text-muted fw-normal">(Free text — dapat diisi bebas atau
                                    dipilih dari Asesmen CPPT)</span>
                            </label>
                            <textarea id="kki_diagnosis_medis" name="diagnosis_medis" rows="3" class="form-control form-control-sm"
                                placeholder="Tuliskan diagnosis medis pasien atau klik 'Pilih dari CPPT (Asesmen)' di atas..."></textarea>
                        </div>
                    </div>

                    <!-- BAGIAN 2: KRITERIA KRITERIA KELUAR ICU (3 KOLOM RM 4Q1) -->
                    <div class="kki-card">
                        <div class="kki-card-hdr">
                            <h6 class="kki-card-title">
                                <i class="bi bi-ui-checks text-success me-1"></i>
                                Kriteria Klinis Keluar ICU
                            </h6>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle"
                                    id="kki_badge_count_checked" style="font-size:11px;">
                                    0 kriteria dipilih (minimal 1 wajib)
                                </span>
                                <button type="button" class="btn btn-outline-secondary btn-sm"
                                    id="kki_btn_reset_chk" style="font-size:11px;" onclick="kkiClearAllChecks()">
                                    Reset Checklist
                                </button>
                            </div>
                        </div>
                        <div class="p-3">
                            <div class="kki-cols-grid">
                                @foreach ([1, 2, 3] as $colIdx)
                                    <div>
                                        @foreach ($kkiColGroups[$colIdx] as $grp)
                                            <div class="kki-grp-box">
                                                <div class="kki-grp-title">{{ $grp['judul'] }}</div>
                                                @foreach ($grp['items'] as $kode => $uraian)
                                                    <label class="kki-check-item" for="kki_chk_{{ $kode }}">
                                                        <input type="checkbox" class="form-check-input kki-chk-input"
                                                            id="kki_chk_{{ $kode }}"
                                                            value="{{ $kode }}"
                                                            onchange="kkiUpdateCheckState()">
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

                            <!-- Kondisi Lain (Full Width sesuai RM 4Q1) -->
                            @if ($kkiKondisiLain)
                                <div class="kki-grp-box mt-3">
                                    <div class="kki-grp-title">{{ $kkiKondisiLain['judul'] }}</div>
                                    <div class="row g-2">
                                        @foreach ($kkiKondisiLain['items'] as $kode => $uraian)
                                            @php $isLainnya = !empty($kkiKondisiLain['items_meta'][$kode]['has_input']) || $kode === 'kl_lainnya'; @endphp
                                            <div class="{{ $isLainnya ? 'col-12' : 'col-md-6 col-12' }}">
                                                <label class="kki-check-item h-100" for="kki_chk_{{ $kode }}">
                                                    <input type="checkbox" class="form-check-input kki-chk-input"
                                                        id="kki_chk_{{ $kode }}" value="{{ $kode }}"
                                                        onchange="kkiUpdateCheckState()">
                                                    <span class="small text-dark flex-grow-1"
                                                        style="font-size:12px;line-height:1.38;">
                                                        {{ $uraian }}
                                                        @if ($isLainnya)
                                                            <input type="text" id="kki_kondisi_lain_teks"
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

                            <div class="alert alert-danger py-2 px-3 mt-2 mb-0 small d-none" id="kki_err_checklist">
                                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                Minimal pilih <strong>1 checklist kriteria keluar ICU</strong> sebelum menyimpan.
                            </div>
                        </div>
                    </div>

                    <!-- BAGIAN 3: KETERANGAN, KESIMPULAN, PPA PEMBUAT & Dokter PJ ICU (VALIDASI DOKTER) -->
                    <div class="kki-card mb-0">
                        <div class="kki-card-hdr">
                            <h6 class="kki-card-title">
                                <i class="bi bi-file-earmark-check-fill text-success me-1"></i>
                                Keterangan, Kesimpulan &amp; Validasi Dokter Penanggung Jawab ICU
                            </h6>
                        </div>
                        <div class="p-3">
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="kki_keterangan" class="form-label fw-bold small mb-1">
                                        Keterangan:
                                    </label>
                                    <textarea id="kki_keterangan" name="keterangan" rows="3" class="form-control form-control-sm"
                                        placeholder="Tuliskan keterangan klinis tambahan saat pasien akan keluar dari ICU..."></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label for="kki_kesimpulan" class="form-label fw-bold small mb-1">
                                        Kesimpulan:
                                    </label>
                                    <input type="text" id="kki_kesimpulan" name="kesimpulan"
                                        class="form-control form-control-sm mb-2 fw-semibold"
                                        value="Pasien dapat dipindahkan dari ICU">

                                    <label for="kki_dipindahkan_ke_ruang" class="form-label fw-bold small mb-1">
                                        Dipindahkan ke ruang:
                                    </label>
                                    <input type="text" id="kki_dipindahkan_ke_ruang" name="dipindahkan_ke_ruang"
                                        class="form-control form-control-sm"
                                        placeholder="Contoh: Ruang Rawat Inap / Bangsal tujuan / Pulang...">
                                </div>
                            </div>

                            <div class="p-3 rounded-3 border bg-light">
                                <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
                                    <span class="fw-bold small text-dark">
                                        <i class="bi bi-patch-check-fill text-success me-1"></i>
                                        Dokter Penanggung Jawab ICU (Penerima Notifikasi Validasi Dokter) &amp; PPA
                                        Pembuat
                                    </span>
                                    <span class="badge bg-info bg-opacity-10 text-primary border"
                                        style="font-size:10.5px;">
                                        <i class="bi bi-bell-fill me-1"></i>Notifikasi validasi dikirim otomatis ke
                                        Dokter PJ ICU
                                    </span>
                                </div>
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-2 col-6">
                                        <label for="kki_tanggal"
                                            class="form-label small fw-semibold mb-1">Tanggal</label>
                                        <input type="date" id="kki_tanggal" name="tanggal"
                                            class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
                                    </div>
                                    <div class="col-md-2 col-6">
                                        <label for="kki_jam" class="form-label small fw-semibold mb-1">Jam
                                            (WIB)</label>
                                        <input type="time" id="kki_jam" name="jam"
                                            class="form-control form-control-sm" value="{{ date('H:i') }}">
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <label for="kki_kd_dokter_pj" class="form-label small fw-semibold mb-1">
                                            Dokter Penanggung Jawab ICU <span class="text-danger">*</span>
                                        </label>
                                        <select id="kki_kd_dokter_pj" name="kd_dokter_pj"
                                            class="form-select form-select-sm" style="width:100%;">
                                            <option value="">-- Pilih Dokter PJ ICU --</option>
                                            @foreach ($kkiDokterList as $dok)
                                                <option value="{{ $dok->kd_dokter }}">{{ $dok->nm_dokter }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <label for="kki_pengisi_display" class="form-label small fw-semibold mb-1">
                                            <i class="bi bi-lock-fill text-secondary me-1"></i>PPA Pembuat Form
                                        </label>
                                        <input type="text" id="kki_pengisi_display"
                                            class="form-control form-control-sm bg-white text-dark fw-semibold"
                                            value="{{ $kkiLoginNama ? $kkiLoginNama . ($kkiLoginNik ? ' (' . $kkiLoginNik . ')' : '') : '-' }}"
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
                    <button type="button" class="btn btn-outline-primary btn-sm fw-bold" id="kki_btn_cetak_footer"
                        onclick="kkiCetakPdf()" disabled
                        title="Simpan formulir terlebih dahulu untuk mencetak dokumen">
                        <i class="bi bi-printer-fill me-1"></i> Cetak Dokumen RM 4Q1
                    </button>
                    <button type="button" class="btn btn-success btn-sm fw-bold px-4" id="kki_btn_simpan_footer"
                        onclick="kkiSimpanData()">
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

            const kkiState = {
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
                    nik: @json($kkiLoginNik),
                    nama: @json($kkiLoginNama),
                },
                select2Ready: false,
            };

            function kkiEscapeHtml(str) {
                return String(str || '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function kkiFormatUserLabel(nama, nik) {
                const n = String(nama || '').trim();
                const k = String(nik || '').trim();
                if (n && k) return `${n} (${k})`;
                return n || k || '-';
            }

            function kkiFormatTanggalId(ymd) {
                if (!ymd || String(ymd).startsWith('0000')) return '-';
                const parts = String(ymd).slice(0, 10).split('-');
                if (parts.length !== 3) return ymd;
                return `${parts[2]}-${parts[1]}-${parts[0]}`;
            }

            function kkiSetPengisiDisplay(nama, nik) {
                $('#kki_pengisi_display').val(kkiFormatUserLabel(nama, nik));
                $('#kki_pengisi_hdr').text(nama || nik || '-');
            }

            function kkiInitSelect2() {
                if (kkiState.select2Ready || !$.fn.select2) return;
                $('#kki_kd_dokter_pj').select2({
                    dropdownParent: $('#modalKriteriaKeluarIcu'),
                    width: '100%',
                    placeholder: '-- Pilih Dokter PJ ICU --',
                    allowClear: true,
                });
                kkiState.select2Ready = true;
            }

            function kkiSetSelectVal(selector, val) {
                const $el = $(selector);
                if (val && $el.find(`option[value="${String(val).replace(/"/g, '\\"')}"]`).length === 0) {
                    $el.append(new Option(val, val, true, true));
                }
                $el.val(val || '').trigger('change');
            }

            function kkiRenderCpptPicker(list) {
                kkiState.cpptList = Array.isArray(list) ? list : [];
                $('#kki_cppt_count_badge').text(kkiState.cpptList.length);

                const $list = $('#kki_cppt_list');
                $list.empty();

                if (kkiState.cpptList.length === 0) {
                    $list.html(
                        '<div class="small text-muted fst-italic py-2 text-center">Belum ada data Asesmen (A) pada CPPT pasien ini.</div>'
                        );
                    return;
                }

                kkiState.cpptList.forEach(function(item, idx) {
                    const radioId = `kki_cppt_radio_${idx}`;
                    const $row = $(`
                                    <label class="kki-cppt-option" for="${radioId}">
                                        <input type="radio" class="form-check-input mt-1 flex-shrink-0" name="kki_cppt_asesmen_choice"
                                            id="${radioId}" value="${idx}">
                                        <div class="flex-grow-1" style="min-width:0;">
                                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1" style="font-size:11px;">
                                                <span class="badge bg-primary bg-opacity-10 text-primary">${kkiEscapeHtml(item.sumber)}</span>
                                                <strong class="text-dark font-monospace">${kkiEscapeHtml(item.tgl_label)}</strong>
                                                <span class="text-muted">&bull; ${kkiEscapeHtml(item.petugas_nama)}</span>
                                            </div>
                                            <div class="small text-dark" style="white-space:pre-line;font-size:12px;">${kkiEscapeHtml(item.asesmen)}</div>
                                        </div>
                                    </label>
                                `);

                    $row.find('input[type="radio"]').on('change', function() {
                        $('#kki_cppt_list .kki-cppt-option').removeClass('is-selected');
                        $row.addClass('is-selected');
                        $('#kki_diagnosis_medis').val(item.asesmen || '');
                    });

                    $list.append($row);
                });
            }

            function kkiToggleCpptPicker(forceState) {
                const $box = $('#kki_cppt_picker_box');
                if (typeof forceState === 'boolean') {
                    $box.toggleClass('d-none', !forceState);
                } else {
                    $box.toggleClass('d-none');
                }
            }

            function kkiGetCheckedItems() {
                const selected = [];
                $('#modalKriteriaKeluarIcu .kki-chk-input:checked').each(function() {
                    selected.push($(this).val());
                });
                return selected;
            }

            function kkiUpdateCheckState() {
                $('#modalKriteriaKeluarIcu .kki-chk-input').each(function() {
                    $(this).closest('.kki-check-item').toggleClass('is-checked', this.checked);
                });

                const isLainnya = $('#kki_chk_kl_lainnya').is(':checked');
                $('#kki_kondisi_lain_teks').toggleClass('d-none', !isLainnya);
                if (!isLainnya) {
                    $('#kki_kondisi_lain_teks').val('');
                }

                const selected = kkiGetCheckedItems();
                const $badge = $('#kki_badge_count_checked');
                if (selected.length > 0) {
                    $badge
                        .removeClass('bg-danger bg-opacity-10 text-danger border-danger-subtle')
                        .addClass('bg-success bg-opacity-10 text-success border-success-subtle')
                        .text(`${selected.length} kriteria dipilih`);
                    $('#kki_err_checklist').addClass('d-none');
                } else {
                    $badge
                        .removeClass('bg-success bg-opacity-10 text-success border-success-subtle')
                        .addClass('bg-danger bg-opacity-10 text-danger border-danger-subtle')
                        .text('0 kriteria dipilih (minimal 1 wajib)');
                }
            }

            function kkiClearAllChecks() {
                $('#modalKriteriaKeluarIcu .kki-chk-input').prop('checked', false);
                $('#kki_kondisi_lain_teks').val('').addClass('d-none');
                kkiUpdateCheckState();
            }

            function kkiSetReadOnlyMode(readOnly, ownerName) {
                const $editableFields = $(
                    '#kki_diagnosis_medis, #kki_kondisi_lain_teks, #kki_keterangan, #kki_kesimpulan, ' +
                    '#kki_dipindahkan_ke_ruang, #kki_tanggal, #kki_jam, #kki_kd_dokter_pj, ' +
                    '#modalKriteriaKeluarIcu .kki-chk-input'
                );
                $editableFields.prop('disabled', !!readOnly);
                $('#kki_btn_toggle_cppt, #kki_btn_reset_chk').prop('disabled', !!readOnly);
                $('#kki_btn_simpan_top, #kki_btn_simpan_footer').toggleClass('d-none', !!readOnly);

                if (readOnly) {
                    $('#kki_cppt_picker_box').addClass('d-none');
                    $('#kki_owner_locked_badge').removeClass('d-none');
                    $('#kki_owner_locked_text').text(`Edit & Hapus khusus pembuat: ${ownerName || 'PPA lain'}`);
                } else {
                    $('#kki_owner_locked_badge').addClass('d-none');
                }
            }

            function kkiRenderValidasiBanner(rec) {
                const $banner = $('#kki_validasi_banner');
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
                                                Dokter Validator: <strong>${kkiEscapeHtml(nmDok)}</strong>
                                                &bull; Waktu: <strong class="font-monospace">${kkiEscapeHtml(waktu)}</strong>
                                            </div>
                                            ${catatan && catatan !== '-' ? `<div class="mt-1">Catatan Dokter: <strong>${kkiEscapeHtml(catatan)}</strong></div>` : ''}
                                        </div>
                                    </div>
                                `);
                } else {
                    const nmPj = rec.nm_dokter_pj || rec.dokter_pj?.nm_dokter || 'Dokter PJ ICU';
                    $banner.removeClass('d-none').html(`
                                    <div class="alert alert-warning border-warning py-2 px-3 mb-0 d-flex align-items-center gap-2 shadow-sm">
                                        <i class="bi bi-hourglass-split fs-5 text-warning"></i>
                                        <div class="small text-dark">
                                            <strong>Menunggu Validasi Dokter:</strong> Notifikasi validasi telah dikirim ke
                                            <strong>${kkiEscapeHtml(nmPj)}</strong> melalui panel Notifikasi Dokter.
                                        </div>
                                    </div>
                                `);
                }
            }

            function kkiToggleActionButtons(rec) {
                const hasRecord = !!(rec && rec.id);
                $('#kki_btn_cetak, #kki_btn_cetak_bar, #kki_btn_cetak_footer')
                    .prop('disabled', !hasRecord)
                    .attr('title', hasRecord ?
                        'Cetak Checklist Pasien Keluar ICU (RM 4Q1)' :
                        'Simpan formulir terlebih dahulu untuk mencetak dokumen');

                if (!hasRecord) {
                    $('#kki_btn_hapus').addClass('d-none');
                    kkiSetReadOnlyMode(false, '');
                    return;
                }

                const ownerNik = String(rec.nip_petugas || '').trim();
                const ownerNama = String(rec.nm_petugas || rec.petugas?.nama || ownerNik || 'PPA pembuat').trim();
                const isOwner = kkiState.currentUser.nik !== '' && ownerNik !== '' && ownerNik === kkiState.currentUser
                    .nik;

                $('#kki_btn_hapus').toggleClass('d-none', !isOwner);
                kkiSetReadOnlyMode(!isOwner, ownerNama);
            }

            function kkiRenderPatientInfo(pasien) {
                if (!pasien) return;
                $('#kki_info_no_rm').text(pasien.no_rkm_medis || '-');
                $('#kki_info_nama').text(pasien.nm_pasien || '-');
                $('#kki_info_tgl_lahir').text(kkiFormatTanggalId(pasien.tgl_lahir));
                $('#kki_info_usia').text(pasien.usia_label || '-');
                $('#kki_info_jk').text(pasien.jk === 'L' ? 'Laki-laki (L)' : (pasien.jk === 'P' ? 'Perempuan (P)' :
                    '-'));
                $('#kki_info_no_rawat').text(pasien.no_rawat || kkiState.noRawat);
                $('#kki_info_ruang_asal').text(pasien.ruang_asal || '-');
                $('#kki_info_alamat').text(pasien.alamat || '-');
                $('#kki_usia_saat_keluar').val(pasien.usia_label || '');
                $('#kki_header_subinfo').text(
                    `${pasien.nm_pasien || '-'} • RM: ${pasien.no_rkm_medis || '-'} • Usia: ${pasien.usia_label || '-'} • No. Rawat: ${pasien.no_rawat || kkiState.noRawat}`
                );
            }

            function kkiPopulateRiwayatSelect(records, activeId) {
                const $sel = $('#kki_riwayat_select');
                $sel.empty().append('<option value="">-- Pengajuan Keluar Baru --</option>');
                (records || []).forEach(function(rec, idx) {
                    const tgl = kkiFormatTanggalId(rec.tanggal);
                    const jam = rec.jam ? String(rec.jam).slice(0, 5) : '';
                    const pengisi = rec.nm_petugas || rec.petugas?.nama || rec.nip_petugas || '-';
                    const st = rec.status_validasi_dokter === 'Telah Divalidasi Dokter' ? '[Tervalidasi]' :
                        '[Menunggu Dokter]';
                    const label = `#${records.length - idx} • ${tgl} ${jam} • ${pengisi} • ${st}`;
                    $sel.append(new Option(label, rec.id));
                });
                $sel.val(activeId ? String(activeId) : '');
            }

            function kkiFillFormFromRecord(rec) {
                if (!rec) {
                    kkiModeBaru();
                    return;
                }

                // Aktifkan input sementara sebelum mengisi nilai
                kkiSetReadOnlyMode(false, '');

                $('#kki_id').val(rec.id || '');
                $('#kki_no_rawat').val(rec.no_rawat || kkiState.noRawat);
                $('#kki_usia_saat_keluar').val(rec.usia_saat_keluar || (kkiState.pasien?.usia_label || ''));
                $('#kki_tanggal').val(rec.tanggal ? String(rec.tanggal).slice(0, 10) : '{{ date('Y-m-d') }}');
                $('#kki_jam').val(rec.jam ? String(rec.jam).slice(0, 5) : '{{ date('H:i') }}');
                $('#kki_diagnosis_medis').val(rec.diagnosis_medis || '');

                $('#modalKriteriaKeluarIcu .kki-chk-input').prop('checked', false);
                const chosen = Array.isArray(rec.kriteria_dipilih) ? rec.kriteria_dipilih : [];
                chosen.forEach(function(kode) {
                    $(`#kki_chk_${kode}`).prop('checked', true);
                });
                $('#kki_kondisi_lain_teks').val(rec.kondisi_lain_teks || '');
                kkiUpdateCheckState();

                $('#kki_keterangan').val(rec.keterangan || '');
                $('#kki_kesimpulan').val(rec.kesimpulan || 'Pasien dapat dipindahkan dari ICU');
                $('#kki_dipindahkan_ke_ruang').val(rec.dipindahkan_ke_ruang || '');
                kkiSetSelectVal('#kki_kd_dokter_pj', rec.kd_dokter_pj || '');

                const pengisiNama = rec.nm_petugas || rec.petugas?.nama || '';
                const pengisiNik = rec.nip_petugas || '';
                kkiSetPengisiDisplay(pengisiNama || kkiState.currentUser.nama, pengisiNik || kkiState.currentUser.nik);

                kkiRenderValidasiBanner(rec);
                kkiToggleActionButtons(rec);
            }

            function kkiModeBaru() {
                const pre = kkiState.prefill || {};
                kkiSetReadOnlyMode(false, '');

                $('#kki_id').val('');
                $('#kki_riwayat_select').val('');
                $('#kki_no_rawat').val(kkiState.noRawat);
                $('#kki_usia_saat_keluar').val(pre.usia_saat_keluar || kkiState.pasien?.usia_label || '');
                $('#kki_tanggal').val(pre.tanggal || '{{ date('Y-m-d') }}');
                $('#kki_jam').val(pre.jam || '{{ date('H:i') }}');
                $('#kki_diagnosis_medis').val('');
                $('#kki_cppt_list input[type="radio"]').prop('checked', false);
                $('#kki_cppt_list .kki-cppt-option').removeClass('is-selected');

                kkiClearAllChecks();
                $('#kki_keterangan').val('');
                $('#kki_kesimpulan').val(pre.kesimpulan || 'Pasien dapat dipindahkan dari ICU');
                $('#kki_dipindahkan_ke_ruang').val('');

                const defPjKd = pre.kd_dokter_pj || kkiState.defaultPj?.kd_dokter || '';
                kkiSetSelectVal('#kki_kd_dokter_pj', defPjKd);

                kkiSetPengisiDisplay(kkiState.currentUser.nama, kkiState.currentUser.nik);
                kkiRenderValidasiBanner(null);
                kkiToggleActionButtons(null);
            }

            function kkiResetModal() {
                kkiState.noRawat = '';
                kkiState.records = [];
                kkiState.pasien = null;
                kkiState.prefill = null;
                kkiState.cpptList = [];

                kkiSetReadOnlyMode(false, '');
                $('#kki_id').val('');
                $('#kki_no_rawat').val('');
                $('#kki_usia_saat_keluar').val('');
                $('#kki_riwayat_select').empty().append('<option value="">-- Pengajuan Keluar Baru --</option>').val(
                '');
                $('#kki_info_no_rm, #kki_info_nama, #kki_info_tgl_lahir, #kki_info_usia, #kki_info_jk, #kki_info_no_rawat, #kki_info_ruang_asal, #kki_info_alamat')
                    .text('-');
                $('#kki_header_subinfo').text('Memuat data pasien...');

                $('#kki_cppt_picker_box').addClass('d-none');
                $('#kki_cppt_count_badge').text('0');
                $('#kki_cppt_list').empty();

                $('#kki_diagnosis_medis, #kki_kondisi_lain_teks, #kki_keterangan, #kki_dipindahkan_ke_ruang').val('');
                $('#kki_kesimpulan').val('Pasien dapat dipindahkan dari ICU');
                $('#kki_tanggal').val('{{ date('Y-m-d') }}');
                $('#kki_jam').val('{{ date('H:i') }}');
                $('#kki_kd_dokter_pj').val('').trigger('change');

                kkiClearAllChecks();
                $('#kki_err_checklist').addClass('d-none');
                kkiSetPengisiDisplay(kkiState.currentUser.nama, kkiState.currentUser.nik);
                kkiRenderValidasiBanner(null);
                kkiToggleActionButtons(null);

                $('#modalKriteriaKeluarIcu .modal-body').scrollTop(0);
            }

            function kkiPilihRiwayat(id) {
                if (!id) {
                    kkiModeBaru();
                    return;
                }
                const found = kkiState.records.find(function(r) {
                    return String(r.id) === String(id);
                });
                if (found) {
                    kkiFillFormFromRecord(found);
                }
            }

            function kkiTarikDataAwal() {
                if (!kkiState.noRawat) return $.Deferred().resolve().promise();
                return $.get("{{ route('kriteria-keluar-icu.tarik-data') }}", {
                    no_rawat: kkiState.noRawat,
                }).done(function(res) {
                    kkiState.pasien = res.pasien || null;
                    kkiState.prefill = res.prefill || null;
                    if (res.default_pj) {
                        kkiState.defaultPj = res.default_pj;
                    }
                    kkiRenderPatientInfo(kkiState.pasien);
                    kkiRenderCpptPicker(res.cppt_asesmen_list || []);
                });
            }

            function kkiLoadRiwayat(selectId) {
                return $.get("{{ route('kriteria-keluar-icu.get') }}", {
                    no_rawat: kkiState.noRawat,
                }).done(function(res) {
                    kkiState.records = Array.isArray(res) ? res : (res ? [res] : []);
                    if (selectId) {
                        const rec = kkiState.records.find(r => String(r.id) === String(selectId));
                        kkiPopulateRiwayatSelect(kkiState.records, rec ? rec.id : '');
                        if (rec) {
                            kkiFillFormFromRecord(rec);
                            return;
                        }
                    }
                    if (kkiState.records.length > 0) {
                        kkiPopulateRiwayatSelect(kkiState.records, kkiState.records[0].id);
                        kkiFillFormFromRecord(kkiState.records[0]);
                    } else {
                        kkiPopulateRiwayatSelect([], '');
                        kkiModeBaru();
                    }
                });
            }

            function showModalKriteriaKeluarIcu(noRawat) {
                kkiInitSelect2();
                kkiResetModal();

                kkiState.noRawat = noRawat || '';
                $('#kki_no_rawat').val(kkiState.noRawat);
                $('#kki_header_subinfo').text('Memuat data pasien...');
                $('#modalKriteriaKeluarIcu').modal('show');

                kkiTarikDataAwal().always(function() {
                    kkiLoadRiwayat();
                });
            }

            $(document).on('hidden.bs.modal', '#modalKriteriaKeluarIcu', function() {
                kkiResetModal();
            });

            function kkiSimpanData() {
                const kriteriaDipilih = kkiGetCheckedItems();
                const kdPj = $('#kki_kd_dokter_pj').val();

                if (kriteriaDipilih.length === 0) {
                    $('#kki_err_checklist').removeClass('d-none');
                    Swal.fire('Checklist Belum Dipilih',
                        'Minimal pilih 1 checklist kriteria keluar ICU sebelum menyimpan.', 'warning');
                    return;
                }
                if (!kdPj) {
                    Swal.fire('Perhatian',
                        'Dokter Penanggung Jawab ICU wajib dipilih agar notifikasi validasi terkirim.', 'warning');
                    return;
                }

                const payload = {
                    _token: "{{ csrf_token() }}",
                    id: $('#kki_id').val() || null,
                    no_rawat: $('#kki_no_rawat').val(),
                    tanggal: $('#kki_tanggal').val(),
                    jam: $('#kki_jam').val(),
                    usia_saat_keluar: $('#kki_usia_saat_keluar').val(),
                    diagnosis_medis: $('#kki_diagnosis_medis').val(),
                    kriteria_dipilih: kriteriaDipilih,
                    kondisi_lain_teks: $('#kki_kondisi_lain_teks').val(),
                    keterangan: $('#kki_keterangan').val(),
                    kesimpulan: $('#kki_kesimpulan').val(),
                    dipindahkan_ke_ruang: $('#kki_dipindahkan_ke_ruang').val(),
                    kd_dokter_pj: kdPj,
                };

                const $btns = $('#kki_btn_simpan_top, #kki_btn_simpan_footer');
                $btns.prop('disabled', true);

                $.ajax({
                    url: "{{ route('kriteria-keluar-icu.simpan') }}",
                    type: 'POST',
                    data: payload,
                    success: function(res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Tersimpan!',
                            text: res.message || 'Checklist Pasien Keluar ICU berhasil disimpan.',
                            timer: 1800,
                            showConfirmButton: false,
                        });
                        const savedId = res.data?.id || '';
                        kkiLoadRiwayat(savedId);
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

            function kkiHapusData() {
                const id = $('#kki_id').val();
                if (!id) return;

                Swal.fire({
                    title: 'Hapus Checklist Keluar ICU?',
                    text: 'Data ini akan dihapus permanen (tercatat di Audit Log).',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                }).then(function(result) {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: "{{ route('kriteria-keluar-icu.hapus') }}",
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
                            kkiLoadRiwayat();
                        },
                        error: function(xhr) {
                            Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menghapus data.',
                                'error');
                        },
                    });
                });
            }

            function kkiCetakPdf() {
                const id = $('#kki_id').val();
                if (!id) {
                    Swal.fire('Perhatian', 'Simpan data terlebih dahulu sebelum mencetak RM 4Q1.', 'warning');
                    return;
                }
                const url = "{{ route('kriteria-keluar-icu.print') }}?id=" + encodeURIComponent(id);
                window.open(url, '_blank');
            }

            function kkiBukaAuditLog() {
                if (typeof window.ERM_CAN_ACCESS_AUDIT !== 'undefined' && !window.ERM_CAN_ACCESS_AUDIT) {
                    Swal.fire('Akses Ditolak', 'Anda tidak memiliki hak akses untuk melihat Audit Log.', 'warning');
                    return;
                }
                if (typeof window.showAuditLog === 'function') {
                    window.showAuditLog({
                        no_rawat: kkiState.noRawat,
                        table: ['rsia_kriteria_keluar_icu', 'rsia_kriteria_keluar_icu_detail'],
                    }, {
                        no_rawat: kkiState.noRawat,
                        title: 'Log Audit Checklist Pasien Keluar ICU (RM 4Q1)',
                    });
                } else {
                    Swal.fire('Info', 'Komponen Audit Log belum termuat di halaman ini.', 'info');
                }
            }

            window.showModalKriteriaKeluarIcu = showModalKriteriaKeluarIcu;
            window.kkiResetModal = kkiResetModal;
            window.kkiToggleCpptPicker = kkiToggleCpptPicker;
            window.kkiUpdateCheckState = kkiUpdateCheckState;
            window.kkiClearAllChecks = kkiClearAllChecks;
            window.kkiPilihRiwayat = kkiPilihRiwayat;
            window.kkiModeBaru = kkiModeBaru;
            window.kkiSimpanData = kkiSimpanData;
            window.kkiHapusData = kkiHapusData;
            window.kkiCetakPdf = kkiCetakPdf;
            window.kkiBukaAuditLog = kkiBukaAuditLog;
        })(window, jQuery);
    </script>
@endpush
