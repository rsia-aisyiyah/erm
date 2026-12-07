@push('style')
    <style>
        #modalPenunjangRanap .mpj-shell {
            display: flex;
            flex-direction: column;
            height: 100%;
            background: #f1f5f9;
        }

        #modalPenunjangRanap .mpj-header {
            background: linear-gradient(135deg, #0f172a 0%, #1d4ed8 100%);
            color: #ffffff;
            padding: 10px 16px;
            flex-shrink: 0;
        }

        #modalPenunjangRanap .mpj-summary-bar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 8px 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            flex-shrink: 0;
        }

        #modalPenunjangRanap .mpj-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            border: 1px solid #bbf7d0;
            background: #f0fdf4;
            color: #15803d;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        #modalPenunjangRanap .mpj-chip:hover,
        #modalPenunjangRanap .mpj-chip.is-active {
            background: #16a34a;
            border-color: #16a34a;
            color: #ffffff;
        }

        #modalPenunjangRanap .mpj-workspace {
            display: flex;
            flex: 1 1 auto;
            min-height: 0;
            overflow: hidden;
        }

        #modalPenunjangRanap .mpj-sidebar {
            width: 268px;
            flex-shrink: 0;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        #modalPenunjangRanap .mpj-cat-list {
            flex: 1 1 auto;
            overflow-y: auto;
            padding: 8px;
        }

        #modalPenunjangRanap .mpj-cat-btn {
            width: 100%;
            text-align: left;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 7px 10px;
            margin-bottom: 3px;
            border: 1px solid transparent;
            border-radius: 8px;
            background: transparent;
            color: #334155;
            font-size: 11.5px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.14s ease;
        }

        #modalPenunjangRanap .mpj-cat-btn:hover {
            background: #f8fafc;
            border-color: #e2e8f0;
        }

        #modalPenunjangRanap .mpj-cat-btn.is-active {
            background: #eff6ff;
            border-color: #93c5fd;
            color: #1d4ed8;
            font-weight: 700;
        }

        #modalPenunjangRanap .mpj-cat-btn.has-files {
            font-weight: 600;
            color: #0f172a;
        }

        #modalPenunjangRanap .mpj-cat-btn.is-active.has-files {
            color: #1d4ed8;
        }

        #modalPenunjangRanap .mpj-main {
            flex: 1 1 auto;
            min-width: 0;
            overflow-y: auto;
            padding: 14px 16px;
        }

        #modalPenunjangRanap .mpj-dropzone {
            border: 2px dashed #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            padding: 12px 14px;
            transition: all 0.15s ease;
        }

        #modalPenunjangRanap .mpj-dropzone.is-dragover {
            border-color: #2563eb;
            background: #eff6ff;
        }

        #modalPenunjangRanap .mpj-file-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        #modalPenunjangRanap .mpj-file-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        }

        #modalPenunjangRanap .mpj-file-thumb {
            height: 148px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            cursor: pointer;
            overflow: hidden;
            border-bottom: 1px solid #f1f5f9;
        }

        #modalPenunjangRanap .mpj-file-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        #modalPenunjangRanap .mpj-file-thumb .mpj-thumb-overlay {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0.42);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 11.5px;
            font-weight: 600;
            opacity: 0;
            transition: opacity 0.15s ease;
        }

        #modalPenunjangRanap .mpj-file-thumb:hover .mpj-thumb-overlay {
            opacity: 1;
        }

        #modalPenunjangRanap .mpj-queue-item {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            border: 1px solid #dbeafe;
            border-radius: 8px;
            padding: 6px 8px;
            font-size: 11px;
        }

        #modalPenunjangRanap .mpj-queue-thumb {
            width: 38px;
            height: 38px;
            border-radius: 6px;
            object-fit: cover;
            background: #f1f5f9;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #modalPenunjangRanap .mpj-group-hdr {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 6px 10px;
            border-radius: 8px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #2563eb;
            margin-bottom: 10px;
            font-size: 12px;
            font-weight: 700;
            color: #0f172a;
        }

        .badge-mpj-purple {
            background-color: #f3e8ff !important;
            color: #6b21a8 !important;
            border: 1px solid #d8b4fe !important;
        }

        @media (max-width: 991.98px) {
            #modalPenunjangRanap .mpj-workspace {
                flex-direction: column;
                overflow-y: auto;
            }

            #modalPenunjangRanap .mpj-sidebar {
                width: 100%;
                max-height: 210px;
                border-right: 0;
                border-bottom: 1px solid #e2e8f0;
            }

            #modalPenunjangRanap .mpj-main {
                overflow-y: visible;
            }
        }
    </style>
@endpush

<div class="modal fade" id="modalPenunjangRanap" tabindex="-1" aria-labelledby="mpjModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content border-0 overflow-hidden">
            <div class="mpj-shell">
                {{-- Header Identitas Pasien --}}
                <div class="mpj-header d-flex align-items-center justify-content-between gap-2 flex-wrap">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <div class="rounded-3 bg-white bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 36px; height: 36px;">
                            <i class="bi bi-folder2-open fs-5 text-white"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <h5 class="modal-title fw-bold mb-0 text-white" id="mpjModalLabel" style="font-size: 14.5px;">
                                    BERKAS PEMERIKSAAN PENUNJANG
                                </h5>
                                <span class="badge bg-light text-dark font-monospace" id="mpjHdrNoRm" style="font-size: 11px;">-</span>
                                <span class="fw-semibold text-white" id="mpjHdrNmPasien" style="font-size: 13px;">-</span>
                                <span class="badge bg-white bg-opacity-25 text-white" id="mpjHdrStatus" style="font-size: 10.5px;">-</span>
                            </div>
                            <div class="text-white-50 d-flex align-items-center gap-2 flex-wrap" id="mpjHdrMeta" style="font-size: 11px;">
                                <span>No. Rawat: <strong class="text-white font-monospace" id="mpjHdrNoRawat">-</strong></span>
                                <span>&bull;</span>
                                <span>Tgl. Lahir / Usia: <strong class="text-white" id="mpjHdrTglLahir">-</strong></span>
                                <span>&bull;</span>
                                <span>Tgl. Reg: <strong class="text-white" id="mpjHdrTglReg">-</strong></span>
                                <span>&bull;</span>
                                <span>Unit: <strong class="text-white" id="mpjHdrUnit">-</strong></span>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        @if (\App\Models\RsiaErmMenu::canAccessAudit(session()->get('pegawai')))
                            <button type="button" class="btn btn-sm btn-outline-warning" id="btnMpjAuditLog"
                                onclick="openMpjAuditLog()" title="Riwayat Audit Upload / Hapus Berkas (IT &amp; RM)">
                                <i class="bi bi-clock-history me-1"></i>Audit Log
                            </button>
                        @endif
                        <button type="button" class="btn btn-sm btn-outline-light d-none" id="btnMpjKelolaKategori"
                            onclick="openModalKelolaKategoriPenunjang()" title="Tambah / Ubah Kategori Berkas Dinamis (IT &amp; RM)">
                            <i class="bi bi-tags-fill me-1"></i>Kelola Kategori
                        </button>
                        <button type="button" class="btn btn-sm btn-light" onclick="refreshMpjSummary()" title="Muat Ulang Berkas">
                            <i class="bi bi-arrow-clockwise"></i>
                        </button>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>

                {{-- Strip Ringkasan Item Berkas yang Sudah Disertakan --}}
                <div class="mpj-summary-bar" id="mpjSummaryBar">
                    <span class="text-muted small"><i class="bi bi-hourglass-split me-1"></i>Memuat ringkasan berkas...</span>
                </div>

                {{-- Workspace 2 Kolom: Sidebar Kategori Dinamis + Area Berkas & Upload --}}
                <div class="mpj-workspace">
                    {{-- Sidebar Kategori --}}
                    <aside class="mpj-sidebar">
                        <div class="p-2 border-bottom bg-light">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" class="form-control border-start-0" id="mpjSearchKategori"
                                    placeholder="Cari kategori berkas..." oninput="renderMpjSidebar()">
                            </div>
                        </div>
                        <div class="mpj-cat-list" id="mpjCategoryList">
                            <div class="text-center text-muted small py-4">Memuat kategori...</div>
                        </div>
                    </aside>

                    {{-- Konten Kanan --}}
                    <main class="mpj-main" id="mpjMainArea">
                        {{-- Panel Upload Multi-File (FormData Multipart) --}}
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-header bg-white py-2 px-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-cloud-arrow-up-fill text-primary fs-6"></i>
                                    <span class="fw-bold text-dark" style="font-size: 12.5px;">Upload Berkas Penunjang Baru</span>
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <label for="mpjUploadKategoriSelect" class="small text-muted mb-0 fw-semibold">Kategori Tujuan:</label>
                                    <select id="mpjUploadKategoriSelect" class="form-select form-select-sm" style="min-width: 200px; max-width: 260px;">
                                        <option value="">-- Pilih Kategori --</option>
                                    </select>
                                </div>
                            </div>
                            <div class="card-body p-2.5">
                                <div class="mpj-dropzone" id="mpjDropzone">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-file-earmark-plus text-primary fs-4"></i>
                                            <div>
                                                <div class="fw-semibold text-dark" style="font-size: 12px;">
                                                    Seret &amp; lepas file ke sini, atau klik tombol <strong>Pilih File</strong>
                                                </div>
                                                <small class="text-muted" style="font-size: 11px;">
                                                    Mendukung multi-file: JPG, PNG, WEBP, GIF, dan PDF (maks. 15 MB per file).
                                                </small>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <input type="file" id="mpjFileInput" class="d-none" multiple
                                                accept="image/jpeg,image/png,image/webp,image/gif,application/pdf"
                                                onchange="mpjHandleFileSelect(this.files)">
                                            <label for="mpjFileInput" class="btn btn-outline-primary btn-sm fw-semibold mb-0" style="cursor:pointer;">
                                                <i class="bi bi-plus-circle me-1"></i>Pilih File
                                            </label>
                                            <button type="button" class="btn btn-primary btn-sm fw-semibold d-none" id="mpjBtnUploadSubmit"
                                                onclick="mpjSubmitUpload()">
                                                <i class="bi bi-upload me-1"></i>Upload (<span id="mpjQueueCount">0</span>)
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm d-none" id="mpjBtnQueueClear"
                                                onclick="mpjClearQueue()" title="Bersihkan antrean">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Antrean File Sebelum Upload --}}
                                    <div id="mpjQueueWrap" class="row g-2 mt-2 d-none"></div>

                                    {{-- Progress Bar Upload --}}
                                    <div id="mpjProgressWrap" class="mt-2 d-none">
                                        <div class="d-flex justify-content-between small text-muted mb-1">
                                            <span>Mengunggah berkas...</span>
                                            <span id="mpjProgressPct">0%</span>
                                        </div>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated" id="mpjProgressBar"
                                                role="progressbar" style="width: 0%;"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Daftar Berkas yang Sudah Ter-upload --}}
                        <div id="mpjFilesContainer">
                            <div class="text-center text-muted py-5">
                                <div class="spinner-border spinner-border-sm text-primary me-1"></div>
                                Memuat daftar berkas penunjang...
                            </div>
                        </div>
                    </main>
                </div>

                {{-- Footer Ringkas --}}
                <div class="modal-footer py-2 px-3 bg-white border-top flex-shrink-0 justify-content-between">
                    <small class="text-muted" id="mpjFooterInfo">Menampilkan seluruh berkas penunjang kunjungan ini.</small>
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Preview Berkas (Zoom Gambar & Viewer PDF) --}}
<div class="modal fade" id="modalPreviewBerkasPenunjang" tabindex="-1" aria-hidden="true" style="z-index: 1085;">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="modal-header py-2 px-3 bg-dark text-white">
                <div class="min-w-0">
                    <h6 class="modal-title fw-bold mb-0 text-truncate" id="mpjPreviewTitle">Preview Berkas</h6>
                    <small class="text-white-50" id="mpjPreviewSub">-</small>
                </div>
                <div class="d-flex align-items-center gap-1 ms-auto">
                    <button type="button" class="btn btn-sm btn-outline-light d-none" id="mpjPrevZoomOut" onclick="mpjAdjustZoom(-0.2)" title="Perkecil"><i class="bi bi-zoom-out"></i></button>
                    <button type="button" class="btn btn-sm btn-outline-light d-none" id="mpjPrevZoomReset" onclick="mpjAdjustZoom(0)" title="Reset">100%</button>
                    <button type="button" class="btn btn-sm btn-outline-light d-none" id="mpjPrevZoomIn" onclick="mpjAdjustZoom(0.2)" title="Perbesar"><i class="bi bi-zoom-in"></i></button>
                    <button type="button" class="btn btn-sm btn-outline-light d-none" id="mpjPrevRotate" onclick="mpjRotatePreview()" title="Putar 90°"><i class="bi bi-arrow-clockwise"></i></button>
                    <a href="#" target="_blank" class="btn btn-sm btn-primary" id="mpjPrevOpenTab" title="Buka di tab baru">
                        <i class="bi bi-box-arrow-up-right me-1"></i>Tab Baru
                    </a>
                    <a href="#" download class="btn btn-sm btn-success" id="mpjPrevDownload" title="Unduh berkas">
                        <i class="bi bi-download"></i>
                    </a>
                    <button type="button" class="btn-close btn-close-white ms-1" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body p-0 bg-dark d-flex align-items-center justify-content-center"
                style="height: 80vh; overflow: auto;" id="mpjPreviewBody">
            </div>
        </div>
    </div>
</div>

{{-- Sub-Modal Kelola Kategori Berkas Dinamis (Khusus IT & Rekam Medis) --}}
<div class="modal fade" id="modalKelolaKategoriPenunjang" tabindex="-1" aria-hidden="true" style="z-index: 1082;">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header py-2 px-3 bg-primary text-white">
                <h6 class="modal-title fw-bold mb-0"><i class="bi bi-tags-fill me-1"></i>Kelola Kategori Berkas Penunjang (Dinamis)</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3 bg-light">
                <form id="formMpjKategori" class="card border-0 shadow-sm p-3 mb-3">
                    <input type="hidden" id="mpjKatId" value="">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong class="text-dark" style="font-size: 12.5px;" id="mpjKatFormTitle">Tambah Kategori Baru</strong>
                        <button type="button" class="btn btn-link btn-sm p-0 text-secondary d-none" id="mpjKatBtnReset" onclick="mpjResetKatForm()">Batal Edit</button>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-5">
                            <label class="form-label mb-1">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" id="mpjKatNama" placeholder="Misal: Echocardiography, Audiometri..." required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label mb-1">Kode (opsional)</label>
                            <input type="text" class="form-control form-control-sm font-monospace" id="mpjKatKode" placeholder="otomatis dari nama">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label mb-1">Lingkup</label>
                            <select class="form-select form-select-sm" id="mpjKatLingkup">
                                <option value="all">Semua</option>
                                <option value="ralan">Ralan</option>
                                <option value="ranap">Ranap</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label mb-1">Urutan</label>
                            <input type="number" class="form-control form-control-sm" id="mpjKatUrutan" value="160" min="0" max="999">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label mb-1">Ikon (Bootstrap Icons)</label>
                            <select class="form-select form-select-sm" id="mpjKatIcon">
                                <option value="bi-file-earmark-medical">Medis (bi-file-earmark-medical)</option>
                                <option value="bi-file-earmark-check">Berkas (bi-file-earmark-check)</option>
                                <option value="bi-eyedropper">Lab (bi-eyedropper)</option>
                                <option value="bi-radioactive">Radiologi (bi-radioactive)</option>
                                <option value="bi-soundwave">USG (bi-soundwave)</option>
                                <option value="bi-activity">EKG / Grafik (bi-activity)</option>
                                <option value="bi-heart-pulse">CTG / Jantung (bi-heart-pulse)</option>
                                <option value="bi-envelope-paper">Rujukan / Surat (bi-envelope-paper)</option>
                                <option value="bi-hospital">ICU / Ranap (bi-hospital)</option>
                                <option value="bi-camera">Foto (bi-camera)</option>
                                <option value="bi-folder2-open">Folder (bi-folder2-open)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label mb-1">Warna Badge</label>
                            <select class="form-select form-select-sm" id="mpjKatWarna">
                                <option value="primary">Biru (Primary)</option>
                                <option value="success">Hijau (Success)</option>
                                <option value="info">Cyan (Info)</option>
                                <option value="warning">Kuning (Warning)</option>
                                <option value="danger">Merah (Danger)</option>
                                <option value="purple">Ungu (Purple)</option>
                                <option value="secondary">Abu-abu (Secondary)</option>
                            </select>
                        </div>
                        <div class="col-md-5 d-flex align-items-end justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary btn-sm fw-semibold" id="mpjKatBtnSave">
                                <i class="bi bi-save me-1"></i>Simpan Kategori
                            </button>
                        </div>
                    </div>
                </form>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle mb-0" style="font-size: 11.5px;">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Urutan</th>
                                        <th>Nama &amp; Kode</th>
                                        <th>Lingkup</th>
                                        <th class="text-center">Dipakai</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-end pe-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="mpjKatTableBody">
                                    <tr><td colspan="6" class="text-center text-muted py-3">Memuat...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('script')
    <script>
        (function (window, $) {
            'use strict';

            const mpjState = {
                noRawat: '',
                noRm: '',
                tglMasuk: '',
                status: 'Ranap',
                activeKategori: 'ALL',
                categories: [],
                files: [],
                queue: [], // Array of { id, file, objectUrl }
                canManage: false,
                zoom: 1,
                rotate: 0,
            };

            function mpjEsc(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }

            function mpjFmtSize(bytes) {
                if (!bytes || bytes <= 0) return '0 B';
                if (bytes < 1024) return bytes + ' B';
                if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
                return (bytes / 1048576).toFixed(2) + ' MB';
            }

            function mpjBadgeClass(warna) {
                if (warna === 'purple') return 'badge-mpj-purple';
                const map = {
                    primary: 'bg-primary-subtle text-primary border border-primary-subtle',
                    success: 'bg-success-subtle text-success border border-success-subtle',
                    danger: 'bg-danger-subtle text-danger border border-danger-subtle',
                    warning: 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                    info: 'bg-info-subtle text-info-emphasis border border-info-subtle',
                    secondary: 'bg-secondary-subtle text-secondary border border-secondary-subtle',
                };
                return map[warna] || map.secondary;
            }

            // Entry point backward-compatible: detailPeriksa(no_rawat, status)
            window.detailPeriksa = function (no_rawat, status = 'Ranap') {
                if (!no_rawat) return;
                mpjState.noRawat = no_rawat;
                mpjState.status = status || 'Ranap';
                mpjState.activeKategori = 'ALL';
                mpjClearQueue();
                $('#mpjSearchKategori').val('');

                $('#modalPenunjangRanap').modal('show');
                refreshMpjSummary();
            };

            window.refreshMpjSummary = function () {
                if (!mpjState.noRawat) return;

                $('#mpjSummaryBar').html('<span class="text-muted small"><span class="spinner-border spinner-border-sm text-primary me-1"></span>Memuat berkas penunjang...</span>');
                $('#mpjFilesContainer').html('<div class="text-center text-muted py-5"><div class="spinner-border spinner-border-sm text-primary me-1"></div>Memuat daftar berkas...</div>');

                $.get('/erm/upload/summary', {
                    no_rawat: mpjState.noRawat,
                    status: mpjState.status,
                }).done(function (res) {
                    if (!res || !res.status) {
                        $('#mpjFilesContainer').html('<div class="alert alert-warning small">Gagal memuat data berkas penunjang.</div>');
                        return;
                    }

                    const reg = res.registrasi || {};
                    const pasien = reg.pasien || {};
                    mpjState.noRm = reg.no_rkm_medis || '';
                    mpjState.tglMasuk = reg.tgl_registrasi || '';
                    mpjState.categories = res.categories || [];
                    mpjState.files = res.files || [];
                    mpjState.canManage = Boolean(res.can_manage_kategori);

                    // Header identitas (Tanggal Lahir dulu baru Usia)
                    $('#mpjHdrNoRm').text(reg.no_rkm_medis || '-');
                    $('#mpjHdrNmPasien').text(`${pasien.nm_pasien || '-'}${pasien.jk ? ' (' + pasien.jk + ')' : ''}`);
                    $('#mpjHdrStatus').text(reg.status_lanjut || mpjState.status);
                    $('#mpjHdrNoRawat').text(reg.no_rawat || mpjState.noRawat);
                    const tglLahirStr = pasien.tgl_lahir
                        ? (typeof formatTanggal === 'function' ? formatTanggal(pasien.tgl_lahir) : pasien.tgl_lahir)
                        : '-';
                    const usiaStr = reg.umurdaftar ? `${reg.umurdaftar} ${reg.sttsumur || ''}`.trim() : '-';
                    $('#mpjHdrTglLahir').text(`${tglLahirStr} • ${usiaStr}`);
                    $('#mpjHdrTglReg').text(reg.tgl_registrasi && typeof formatTanggal === 'function' ? formatTanggal(reg.tgl_registrasi) : (reg.tgl_registrasi || '-'));
                    $('#mpjHdrUnit').text(`${reg.bangsal_poli || '-'} (${reg.nm_dokter || '-'})`);

                    $('#btnMpjKelolaKategori').toggleClass('d-none', !mpjState.canManage);

                    // Validasi activeKategori masih ada
                    if (mpjState.activeKategori !== 'ALL' && !mpjState.categories.some(c => c.kode === mpjState.activeKategori)) {
                        mpjState.activeKategori = 'ALL';
                    }

                    renderMpjSummaryBar();
                    renderMpjCategorySelect();
                    renderMpjSidebar();
                    renderMpjFiles();
                }).fail(function (xhr) {
                    const msg = xhr.responseJSON?.message || 'Gagal memuat data berkas penunjang.';
                    $('#mpjSummaryBar').html(`<span class="text-danger small"><i class="bi bi-exclamation-triangle me-1"></i>${mpjEsc(msg)}</span>`);
                    $('#mpjFilesContainer').html(`<div class="alert alert-danger small">${mpjEsc(msg)}</div>`);
                });
            };

            function renderMpjSummaryBar() {
                const total = mpjState.files.length;
                const filledCats = mpjState.categories.filter(c => c.count > 0);
                let html = `
                    <span class="badge ${total > 0 ? 'bg-primary' : 'bg-secondary'} rounded-pill px-2.5 py-1" style="font-size: 11px; cursor: pointer;" onclick="mpjSelectKategori('ALL')">
                        <i class="bi bi-files me-1"></i>Total: ${total} Berkas (${filledCats.length} Kategori)
                    </span>
                `;

                if (filledCats.length === 0) {
                    html += '<span class="text-muted small ms-1"><i class="bi bi-info-circle me-1"></i>Belum ada berkas penunjang yang di-upload pada kunjungan ini.</span>';
                } else {
                    html += '<span class="text-muted small fw-semibold ms-1" style="font-size: 11px;">Sudah disertakan:</span>';
                    filledCats.forEach(c => {
                        const isAct = mpjState.activeKategori === c.kode ? 'is-active' : '';
                        html += `
                            <button type="button" class="mpj-chip ${isAct}" onclick="mpjSelectKategori('${mpjEsc(c.kode)}')">
                                <i class="bi bi-check-circle-fill"></i>
                                <span>${mpjEsc(c.nama)}</span>
                                <span class="badge bg-white text-success rounded-pill ms-1" style="font-size: 10px;">${c.count}</span>
                            </button>
                        `;
                    });
                }

                $('#mpjSummaryBar').html(html);
            }

            function renderMpjCategorySelect() {
                const $sel = $('#mpjUploadKategoriSelect');
                const prev = mpjState.activeKategori !== 'ALL' ? mpjState.activeKategori : $sel.val();
                let opts = '<option value="">-- Pilih Kategori Upload --</option>';
                mpjState.categories.filter(c => !c.is_legacy).forEach(c => {
                    opts += `<option value="${mpjEsc(c.kode)}">${mpjEsc(c.nama)}${c.count > 0 ? ` (${c.count} file)` : ''}</option>`;
                });
                $sel.html(opts);
                if (prev && $sel.find(`option[value="${CSS.escape(prev)}"]`).length) {
                    $sel.val(prev);
                }
            }

            window.renderMpjSidebar = function () {
                const kw = ($('#mpjSearchKategori').val() || '').trim().toLowerCase();
                const total = mpjState.files.length;

                let html = `
                    <button type="button" class="mpj-cat-btn ${mpjState.activeKategori === 'ALL' ? 'is-active' : ''} ${total > 0 ? 'has-files' : ''}"
                        onclick="mpjSelectKategori('ALL')">
                        <span class="d-flex align-items-center gap-2 text-truncate">
                            <i class="bi bi-grid-fill text-primary"></i>
                            <span class="text-truncate">Semua Berkas</span>
                        </span>
                        <span class="badge ${total > 0 ? 'bg-primary' : 'bg-light text-muted border'} rounded-pill">${total}</span>
                    </button>
                    <hr class="my-1.5">
                `;

                const filtered = mpjState.categories.filter(c => !kw || c.nama.toLowerCase().includes(kw) || c.kode.toLowerCase().includes(kw));
                if (filtered.length === 0) {
                    html += '<div class="text-center text-muted small py-3">Kategori tidak ditemukan.</div>';
                } else {
                    filtered.forEach(c => {
                        const isAct = mpjState.activeKategori === c.kode ? 'is-active' : '';
                        const hasF = c.count > 0 ? 'has-files' : '';
                        const checkIcon = c.count > 0 ? '<i class="bi bi-check-circle-fill text-success me-1" style="font-size:11px;"></i>' : '';
                        html += `
                            <button type="button" class="mpj-cat-btn ${isAct} ${hasF}" onclick="mpjSelectKategori('${mpjEsc(c.kode)}')">
                                <span class="d-flex align-items-center gap-2 text-truncate min-w-0">
                                    <i class="bi ${mpjEsc(c.icon || 'bi-file-earmark')} ${c.count > 0 ? 'text-primary' : 'text-muted'}"></i>
                                    <span class="text-truncate">${mpjEsc(c.nama)}</span>
                                </span>
                                <span class="d-inline-flex align-items-center flex-shrink-0">
                                    ${checkIcon}
                                    <span class="badge ${c.count > 0 ? 'bg-success' : 'bg-light text-muted border'} rounded-pill" style="font-size: 10px;">${c.count}</span>
                                </span>
                            </button>
                        `;
                    });
                }

                $('#mpjCategoryList').html(html);
            };

            window.mpjSelectKategori = function (kode) {
                mpjState.activeKategori = kode || 'ALL';
                if (mpjState.activeKategori !== 'ALL') {
                    const $sel = $('#mpjUploadKategoriSelect');
                    if ($sel.find(`option[value="${CSS.escape(mpjState.activeKategori)}"]`).length) {
                        $sel.val(mpjState.activeKategori);
                    }
                }
                renderMpjSummaryBar();
                renderMpjSidebar();
                renderMpjFiles();
            };

            function renderSingleFileCard(f, idx) {
                const thumbHtml = f.is_pdf
                    ? `<div class="text-center p-3">
                            <i class="bi bi-file-earmark-pdf-fill text-danger" style="font-size: 46px;"></i>
                            <div class="badge bg-danger mt-1">Dokumen PDF</div>
                       </div>`
                    : (f.is_image
                        ? `<img src="${mpjEsc(f.url)}" alt="${mpjEsc(f.file)}" loading="lazy" onerror="this.outerHTML='<div class=\\'text-center text-muted small p-3\\'><i class=\\'bi bi-image-alt fs-2 d-block\\'></i>File tidak ditemukan di server</div>'">`
                        : `<div class="text-center text-secondary p-3"><i class="bi bi-file-earmark fs-1"></i><div class="small text-uppercase">${mpjEsc(f.ext)}</div></div>`);

                const missingWarn = !f.exists
                    ? '<span class="badge bg-warning text-dark" style="font-size:9.5px;" title="File fisik tidak ditemukan di folder public/erm"><i class="bi bi-exclamation-triangle me-1"></i>Hilang</span>'
                    : '';

                return `
                    <div class="col-6 col-md-4 col-xl-3">
                        <div class="mpj-file-card">
                            <div class="mpj-file-thumb" onclick="mpjOpenPreview(${idx})" title="Klik untuk melihat / memperbesar berkas">
                                ${thumbHtml}
                                <div class="mpj-thumb-overlay">
                                    <i class="bi ${f.is_pdf ? 'bi-file-earmark-pdf' : 'bi-zoom-in'}"></i>
                                    <span>${f.is_pdf ? 'Buka PDF' : 'Perbesar'}</span>
                                </div>
                            </div>
                            <div class="p-2 d-flex flex-column flex-grow-1">
                                <div class="d-flex align-items-center justify-content-between gap-1 mb-1">
                                    <span class="badge ${mpjBadgeClass(f.kategori_warna)} text-truncate" style="font-size: 10px; max-width: 75%;">
                                        <i class="bi ${mpjEsc(f.kategori_icon)} me-1"></i>${mpjEsc(f.kategori_nama)}
                                    </span>
                                    ${missingWarn}
                                </div>
                                <div class="text-dark fw-semibold text-truncate mb-1" style="font-size: 11px;" title="${mpjEsc(f.file)}">
                                    ${mpjEsc(f.file)}
                                </div>
                                <div class="text-muted mb-2" style="font-size: 10px;">
                                    <i class="bi bi-person me-1"></i>${mpjEsc(f.uploader_nama)}
                                    ${f.updated_at ? `<br><i class="bi bi-clock me-1"></i>${mpjEsc(f.updated_at)}` : ''}
                                </div>
                                <div class="mt-auto d-flex gap-1">
                                    <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2 flex-fill" style="font-size: 10.5px;" onclick="mpjOpenPreview(${idx})">
                                        <i class="bi bi-eye me-1"></i>Lihat
                                    </button>
                                    <a href="${mpjEsc(f.url)}" download="${mpjEsc(f.file)}" class="btn btn-outline-secondary btn-sm py-0 px-2" style="font-size: 10.5px;" title="Unduh">
                                        <i class="bi bi-download"></i>
                                    </a>
                                    <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2" style="font-size: 10.5px;" title="Hapus berkas"
                                        onclick="mpjDeleteFile(${f.upload_id}, '${mpjEsc(f.file)}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }

            function renderMpjFiles() {
                const $wrap = $('#mpjFilesContainer');
                const list = mpjState.activeKategori === 'ALL'
                    ? mpjState.files.map((f, idx) => ({ f, idx }))
                    : mpjState.files.map((f, idx) => ({ f, idx })).filter(x => x.f.kategori_kode === mpjState.activeKategori);

                if (list.length === 0) {
                    const activeObj = mpjState.categories.find(c => c.kode === mpjState.activeKategori);
                    const lbl = activeObj ? `kategori <strong>${mpjEsc(activeObj.nama)}</strong>` : 'kunjungan ini';
                    $wrap.html(`
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center py-5 text-muted">
                                <i class="bi bi-folder-x fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                <div class="fw-semibold text-dark mb-1">Belum ada berkas pada ${lbl}</div>
                                <small>Pilih kategori di atas lalu klik <strong>Pilih File</strong> atau seret file gambar/PDF untuk mengunggah.</small>
                            </div>
                        </div>
                    `);
                    $('#mpjFooterInfo').text('Belum ada berkas yang ditampilkan.');
                    return;
                }

                let html = '';
                if (mpjState.activeKategori === 'ALL') {
                    // Kelompokkan rapi per kategori agar langsung terbaca item apa saja yang sudah disertakan
                    const grouped = {};
                    list.forEach(item => {
                        const k = item.f.kategori_kode;
                        if (!grouped[k]) {
                            grouped[k] = {
                                nama: item.f.kategori_nama,
                                icon: item.f.kategori_icon,
                                warna: item.f.kategori_warna,
                                items: [],
                            };
                        }
                        grouped[k].items.push(item);
                    });

                    Object.keys(grouped).forEach(k => {
                        const g = grouped[k];
                        html += `
                            <div class="mb-3">
                                <div class="mpj-group-hdr">
                                    <span><i class="bi ${mpjEsc(g.icon)} text-primary me-1"></i>${mpjEsc(g.nama)}</span>
                                    <span class="badge bg-success rounded-pill">${g.items.length} file</span>
                                </div>
                                <div class="row g-2">
                                    ${g.items.map(x => renderSingleFileCard(x.f, x.idx)).join('')}
                                </div>
                            </div>
                        `;
                    });
                } else {
                    const activeObj = mpjState.categories.find(c => c.kode === mpjState.activeKategori);
                    html = `
                        <div class="mpj-group-hdr">
                            <span><i class="bi ${mpjEsc(activeObj?.icon || 'bi-folder2')} text-primary me-1"></i>${mpjEsc(activeObj?.nama || mpjState.activeKategori)}</span>
                            <span class="badge bg-primary rounded-pill">${list.length} file</span>
                        </div>
                        <div class="row g-2">
                            ${list.map(x => renderSingleFileCard(x.f, x.idx)).join('')}
                        </div>
                    `;
                }

                $wrap.html(html);
                $('#mpjFooterInfo').text(`Menampilkan ${list.length} dari total ${mpjState.files.length} berkas penunjang.`);
            }

            // =========================================================================
            // QUEUE & UPLOAD MULTIPART FORMDATA
            // =========================================================================

            window.mpjHandleFileSelect = function (fileList) {
                if (!fileList || !fileList.length) return;
                const allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'application/pdf'];
                const rejected = [];

                Array.from(fileList).forEach(file => {
                    const ext = (file.name.split('.').pop() || '').toLowerCase();
                    const okType = allowed.includes(file.type) || ['jpg', 'jpeg', 'png', 'webp', 'gif', 'pdf'].includes(ext);
                    if (!okType) {
                        rejected.push(`${file.name} (format tidak didukung)`);
                        return;
                    }
                    if (file.size > 15 * 1024 * 1024) {
                        rejected.push(`${file.name} (> 15 MB)`);
                        return;
                    }
                    const objUrl = file.type.startsWith('image/') ? URL.createObjectURL(file) : null;
                    mpjState.queue.push({
                        id: Date.now() + '-' + Math.random().toString(36).slice(2, 7),
                        file: file,
                        objectUrl: objUrl,
                    });
                });

                $('#mpjFileInput').val('');

                if (rejected.length > 0) {
                    Swal.fire('Sebagian file dilewati', rejected.join('<br>'), 'warning');
                }
                renderMpjQueue();
            };

            window.mpjRemoveQueueItem = function (qid) {
                const idx = mpjState.queue.findIndex(q => q.id === qid);
                if (idx >= 0) {
                    if (mpjState.queue[idx].objectUrl) URL.revokeObjectURL(mpjState.queue[idx].objectUrl);
                    mpjState.queue.splice(idx, 1);
                }
                renderMpjQueue();
            };

            window.mpjClearQueue = function () {
                mpjState.queue.forEach(q => {
                    if (q.objectUrl) URL.revokeObjectURL(q.objectUrl);
                });
                mpjState.queue = [];
                $('#mpjFileInput').val('');
                renderMpjQueue();
            };

            function renderMpjQueue() {
                const cnt = mpjState.queue.length;
                $('#mpjQueueCount').text(cnt);
                $('#mpjBtnUploadSubmit').toggleClass('d-none', cnt === 0);
                $('#mpjBtnQueueClear').toggleClass('d-none', cnt === 0);

                if (cnt === 0) {
                    $('#mpjQueueWrap').addClass('d-none').empty();
                    return;
                }

                const html = mpjState.queue.map(q => {
                    const thumb = q.objectUrl
                        ? `<img src="${q.objectUrl}" class="mpj-queue-thumb" alt="">`
                        : `<div class="mpj-queue-thumb text-danger"><i class="bi bi-file-earmark-pdf-fill fs-5"></i></div>`;
                    return `
                        <div class="col-12 col-md-6 col-xl-4">
                            <div class="mpj-queue-item">
                                ${thumb}
                                <div class="min-w-0 flex-grow-1">
                                    <div class="fw-semibold text-dark text-truncate" title="${mpjEsc(q.file.name)}">${mpjEsc(q.file.name)}</div>
                                    <small class="text-muted">${mpjFmtSize(q.file.size)}</small>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-danger py-0 px-1.5" onclick="mpjRemoveQueueItem('${q.id}')" title="Hapus dari antrean">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        </div>
                    `;
                }).join('');

                $('#mpjQueueWrap').removeClass('d-none').html(html);
            }

            window.mpjSubmitUpload = function () {
                const kategori = ($('#mpjUploadKategoriSelect').val() || '').trim();
                if (!kategori) {
                    Swal.fire('Pilih Kategori', 'Silakan pilih kategori tujuan berkas terlebih dahulu.', 'warning');
                    $('#mpjUploadKategoriSelect').focus();
                    return;
                }
                if (mpjState.queue.length === 0) {
                    Swal.fire('Belum Ada File', 'Silakan pilih minimal 1 file gambar atau PDF.', 'warning');
                    return;
                }

                const fd = new FormData();
                fd.append('_token', "{{ csrf_token() }}");
                fd.append('no_rawat', mpjState.noRawat);
                fd.append('no_rkm_medis', mpjState.noRm);
                fd.append('tgl_masuk', mpjState.tglMasuk);
                fd.append('kategori', kategori);
                fd.append('username', "{{ session()->get('pegawai')->nik ?? '' }}");
                mpjState.queue.forEach(q => fd.append('files[]', q.file));

                const $btn = $('#mpjBtnUploadSubmit');
                $btn.prop('disabled', true);
                $('#mpjProgressWrap').removeClass('d-none');
                $('#mpjProgressBar').css('width', '0%');
                $('#mpjProgressPct').text('0%');

                $.ajax({
                    url: '/erm/upload',
                    method: 'POST',
                    data: fd,
                    processData: false,
                    contentType: false,
                    dataType: 'JSON',
                    xhr: function () {
                        const xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener('progress', function (evt) {
                            if (evt.lengthComputable) {
                                const pct = Math.round((evt.loaded / evt.total) * 100);
                                $('#mpjProgressBar').css('width', pct + '%');
                                $('#mpjProgressPct').text(pct + '%');
                            }
                        });
                        return xhr;
                    },
                    success: function (res) {
                        $btn.prop('disabled', false);
                        $('#mpjProgressWrap').addClass('d-none');
                        mpjClearQueue();
                        mpjState.activeKategori = kategori;
                        refreshMpjSummary();

                        if (typeof reloadTabelPoli === 'function' && $('#tb_pasien').length > 0) {
                            reloadTabelPoli();
                        }
                        if (typeof swalToast === 'function') {
                            swalToast(res.message || 'Berkas berhasil di-upload', 'success');
                        }
                    },
                    error: function (xhr) {
                        $btn.prop('disabled', false);
                        $('#mpjProgressWrap').addClass('d-none');
                        const msg = xhr.responseJSON?.message || `Gagal mengunggah berkas (HTTP ${xhr.status || 'Error'}).`;
                        Swal.fire('Upload Gagal', msg, 'error');
                    },
                });
            };

            window.mpjDeleteFile = function (uploadId, fileName) {
                Swal.fire({
                    title: 'Hapus berkas ini?',
                    html: `<small class="text-muted">${mpjEsc(fileName)}</small><br>File yang dihapus tidak dapat dikembalikan.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                }).then((res) => {
                    if (!res.isConfirmed) return;
                    $.ajax({
                        url: '/erm/upload/delete/' + uploadId,
                        method: 'DELETE',
                        dataType: 'JSON',
                        data: {
                            _token: "{{ csrf_token() }}",
                            image: fileName,
                        },
                        success: function (resp) {
                            if (typeof swalToast === 'function') {
                                swalToast(resp.message || 'Berkas berhasil dihapus', 'success');
                            }
                            refreshMpjSummary();
                            if (typeof reloadTabelPoli === 'function' && $('#tb_pasien').length > 0) {
                                reloadTabelPoli();
                            }
                        },
                        error: function (xhr) {
                            Swal.fire('Gagal Menghapus', xhr.responseJSON?.message || 'Terjadi kesalahan saat menghapus berkas.', 'error');
                        },
                    });
                });
            };

            // =========================================================================
            // PREVIEW VIEWER (GAMBAR ZOOM/ROTATE & PDF EMBED)
            // =========================================================================

            window.mpjOpenPreview = function (idx) {
                const f = mpjState.files[idx];
                if (!f) return;

                mpjState.zoom = 1;
                mpjState.rotate = 0;

                $('#mpjPreviewTitle').text(`${f.kategori_nama} — ${f.file}`);
                $('#mpjPreviewSub').text(`Pengupload: ${f.uploader_nama}${f.updated_at ? ' • ' + f.updated_at : ''}`);
                $('#mpjPrevOpenTab').attr('href', f.url);
                $('#mpjPrevDownload').attr('href', f.url).attr('download', f.file);

                const isImg = Boolean(f.is_image);
                $('#mpjPrevZoomOut, #mpjPrevZoomReset, #mpjPrevZoomIn, #mpjPrevRotate').toggleClass('d-none', !isImg);
                $('#mpjPrevZoomReset').text('100%');

                if (f.is_pdf) {
                    $('#mpjPreviewBody').html(
                        `<iframe src="${mpjEsc(f.url)}" style="width:100%; height:100%; border:0; background:#fff;" title="${mpjEsc(f.file)}"></iframe>`
                    );
                } else if (isImg) {
                    $('#mpjPreviewBody').html(
                        `<img id="mpjPrevImgEl" src="${mpjEsc(f.url)}" alt="${mpjEsc(f.file)}" style="max-width:95%; max-height:95%; transition: transform 0.15s ease; transform: scale(1) rotate(0deg);">`
                    );
                } else {
                    $('#mpjPreviewBody').html(
                        `<div class="text-white text-center p-4"><i class="bi bi-file-earmark fs-1 d-block mb-2"></i>Format berkas tidak dapat dipratinjau langsung.<br><a href="${mpjEsc(f.url)}" target="_blank" class="btn btn-primary btn-sm mt-2">Buka / Unduh File</a></div>`
                    );
                }

                $('#modalPreviewBerkasPenunjang').modal('show');
            };

            window.mpjAdjustZoom = function (delta) {
                mpjState.zoom = delta === 0 ? 1 : Math.max(0.4, Math.min(3, mpjState.zoom + delta));
                $('#mpjPrevZoomReset').text(Math.round(mpjState.zoom * 100) + '%');
                $('#mpjPrevImgEl').css('transform', `scale(${mpjState.zoom}) rotate(${mpjState.rotate}deg)`);
            };

            window.mpjRotatePreview = function () {
                mpjState.rotate = (mpjState.rotate + 90) % 360;
                $('#mpjPrevImgEl').css('transform', `scale(${mpjState.zoom}) rotate(${mpjState.rotate}deg)`);
            };

            // =========================================================================
            // KELOLA KATEGORI DINAMIS (KHUSUS IT & REKAM MEDIS)
            // =========================================================================

            window.openMpjAuditLog = function () {
                if (typeof window.showAuditLog !== 'function') {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Info', 'Modal Audit Log belum dimuat di halaman ini. Buka Dashboard Audit Log untuk melihat detail.', 'info');
                    }
                    return;
                }
                window.showAuditLog({
                    table: ['rsia_upload', 'rsia_kategori_berkas_penunjang'],
                    no_rawat: mpjState.noRawat
                }, {
                    no_rawat: mpjState.noRawat,
                    title: 'Riwayat Audit Berkas Penunjang'
                });
            };

            window.openModalKelolaKategoriPenunjang = function () {
                mpjResetKatForm();
                $('#modalKelolaKategoriPenunjang').modal('show');
                loadMpjKategoriTable();
            };

            window.mpjResetKatForm = function () {
                $('#mpjKatId').val('');
                $('#mpjKatNama').val('');
                $('#mpjKatKode').val('').prop('readonly', false);
                $('#mpjKatLingkup').val('all');
                $('#mpjKatUrutan').val('160');
                $('#mpjKatIcon').val('bi-file-earmark-medical');
                $('#mpjKatWarna').val('primary');
                $('#mpjKatFormTitle').text('Tambah Kategori Baru');
                $('#mpjKatBtnReset').addClass('d-none');
            };

            function loadMpjKategoriTable() {
                $('#mpjKatTableBody').html('<tr><td colspan="6" class="text-center text-muted py-3">Memuat kategori...</td></tr>');
                $.get('/erm/upload/kategori').done(function (res) {
                    const list = res.data || [];
                    if (!list.length) {
                        $('#mpjKatTableBody').html('<tr><td colspan="6" class="text-center text-muted py-3">Belum ada kategori.</td></tr>');
                        return;
                    }
                    const rows = list.map(c => {
                        const jsonEnc = encodeURIComponent(JSON.stringify(c));
                        return `
                            <tr class="${c.is_active ? '' : 'table-secondary opacity-75'}">
                                <td class="ps-3 font-monospace">${c.urutan}</td>
                                <td>
                                    <span class="badge ${mpjBadgeClass(c.warna)} me-1"><i class="bi ${mpjEsc(c.icon)}"></i></span>
                                    <strong>${mpjEsc(c.nama)}</strong>
                                    <small class="d-block text-muted font-monospace">${mpjEsc(c.kode)}</small>
                                </td>
                                <td><span class="badge bg-light text-dark border text-uppercase">${mpjEsc(c.lingkup)}</span></td>
                                <td class="text-center font-monospace">${c.usage_count ?? 0}</td>
                                <td class="text-center">
                                    <span class="badge ${c.is_active ? 'bg-success' : 'bg-secondary'}">${c.is_active ? 'Aktif' : 'Nonaktif'}</span>
                                </td>
                                <td class="text-end pe-3 text-nowrap">
                                    <button type="button" class="btn btn-outline-primary btn-sm py-0 px-1.5" onclick="mpjEditKat('${jsonEnc}')" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-${c.is_active ? 'warning' : 'success'} btn-sm py-0 px-1.5"
                                        onclick="mpjToggleKat(${c.id}, ${c.is_active ? 'false' : 'true'})" title="${c.is_active ? 'Nonaktifkan' : 'Aktifkan'}">
                                        <i class="bi ${c.is_active ? 'bi-pause-circle' : 'bi-play-circle'}"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-sm py-0 px-1.5" onclick="mpjDeleteKat(${c.id}, '${mpjEsc(c.nama)}')" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                    }).join('');
                    $('#mpjKatTableBody').html(rows);
                });
            }

            window.mpjEditKat = function (enc) {
                const c = JSON.parse(decodeURIComponent(enc));
                $('#mpjKatId').val(c.id);
                $('#mpjKatNama').val(c.nama);
                $('#mpjKatKode').val(c.kode).prop('readonly', true);
                $('#mpjKatLingkup').val(c.lingkup || 'all');
                $('#mpjKatUrutan').val(c.urutan ?? 100);
                $('#mpjKatIcon').val(c.icon || 'bi-file-earmark-medical');
                $('#mpjKatWarna').val(c.warna || 'primary');
                $('#mpjKatFormTitle').text(`Edit Kategori: ${c.nama}`);
                $('#mpjKatBtnReset').removeClass('d-none');
                $('#mpjKatNama').focus();
            };

            window.mpjToggleKat = function (id, nextActive) {
                $.ajax({
                    url: `/erm/upload/kategori/${id}`,
                    method: 'PUT',
                    data: { _token: "{{ csrf_token() }}", is_active: nextActive },
                    success: function (res) {
                        if (typeof swalToast === 'function') swalToast(res.message || 'Status diperbarui', 'success');
                        loadMpjKategoriTable();
                        refreshMpjSummary();
                    },
                    error: function (xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal mengubah status kategori.', 'error');
                    },
                });
            };

            window.mpjDeleteKat = function (id, nama) {
                Swal.fire({
                    title: `Hapus kategori "${nama}"?`,
                    text: 'Jika sudah dipakai berkas historis, kategori akan otomatis dinonaktifkan agar data lama tetap aman.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Ya, Lanjutkan',
                    cancelButtonText: 'Batal',
                }).then((r) => {
                    if (!r.isConfirmed) return;
                    $.ajax({
                        url: `/erm/upload/kategori/${id}`,
                        method: 'DELETE',
                        data: { _token: "{{ csrf_token() }}" },
                        success: function (res) {
                            if (typeof swalToast === 'function') swalToast(res.message || 'Berhasil', 'success');
                            loadMpjKategoriTable();
                            refreshMpjSummary();
                        },
                        error: function (xhr) {
                            Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menghapus kategori.', 'error');
                        },
                    });
                });
            };

            $(document).ready(function () {
                // Drag & drop upload
                const $dz = $('#mpjDropzone');
                $dz.on('dragover dragenter', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    $dz.addClass('is-dragover');
                }).on('dragleave drop', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    $dz.removeClass('is-dragover');
                }).on('drop', function (e) {
                    const files = e.originalEvent?.dataTransfer?.files;
                    if (files && files.length) {
                        mpjHandleFileSelect(files);
                    }
                });

                // Submit tambah/edit kategori dinamis
                $('#formMpjKategori').on('submit', function (e) {
                    e.preventDefault();
                    const id = $('#mpjKatId').val();
                    const payload = {
                        _token: "{{ csrf_token() }}",
                        nama: $('#mpjKatNama').val(),
                        kode: $('#mpjKatKode').val(),
                        lingkup: $('#mpjKatLingkup').val(),
                        urutan: $('#mpjKatUrutan').val(),
                        icon: $('#mpjKatIcon').val(),
                        warna: $('#mpjKatWarna').val(),
                    };
                    $('#mpjKatBtnSave').prop('disabled', true);
                    $.ajax({
                        url: id ? `/erm/upload/kategori/${id}` : '/erm/upload/kategori',
                        method: id ? 'PUT' : 'POST',
                        data: payload,
                        success: function (res) {
                            $('#mpjKatBtnSave').prop('disabled', false);
                            mpjResetKatForm();
                            if (typeof swalToast === 'function') swalToast(res.message || 'Kategori tersimpan', 'success');
                            loadMpjKategoriTable();
                            refreshMpjSummary();
                        },
                        error: function (xhr) {
                            $('#mpjKatBtnSave').prop('disabled', false);
                            Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menyimpan kategori.', 'error');
                        },
                    });
                });

                $('#modalPenunjangRanap').on('hidden.bs.modal', function () {
                    mpjClearQueue();
                });
            });
        })(window, jQuery);
    </script>
@endpush
