@php
    $vlpDokterList =
        $dokterList ??
        \App\Models\Dokter::where('status', '1')
            ->orderBy('nm_dokter', 'asc')
            ->get(['kd_dokter', 'nm_dokter']);
    $vlpDokterAnestesiList = \App\Models\Dokter::where('status', '1')
        ->where('kd_sps', 'S0002')
        ->orderBy('nm_dokter', 'asc')
        ->get(['kd_dokter', 'nm_dokter']);
@endphp

<!-- Modal Lembar Verifikasi & Penandaan Lokasi Pasien Praoperasi -->
<div class="modal fade" id="modalVerifikasiLokasiPraoperasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">

            <div class="modal-header bg-dark text-white py-2 px-3 align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-geo-alt-fill fs-5 text-warning"></i>
                    <div>
                        <h6 class="modal-title fw-bold mb-0">LEMBAR VERIFIKASI &amp; PENANDAAN LOKASI PASIEN PRAOPERASI
                        </h6>
                        <small class="text-white-50" style="font-size: 11px;">Penandaan Lokasi Insisi (Depan, Belakang,
                            Sisi Kanan, Sisi Kiri) &amp; Notifikasi Verifikasi DPJP</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <div class="modal-body p-3 bg-light">
                <input type="hidden" id="vlp_no_rawat">
                <input type="hidden" id="vlp_id">

                <!-- Selector Multiple Form -->
                <div class="card border-0 shadow-sm rounded-3 mb-3 bg-white">
                    <div class="card-body p-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2 flex-grow-1">
                            <span class="small fw-bold text-dark text-nowrap"><i class="bi bi-list-ol me-1"></i>Riwayat
                                Lembar:</span>
                            <select class="form-select form-select-sm" id="vlp_selector" style="max-width: 440px;">
                                <option value="">+ Buat Lembar Baru</option>
                            </select>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-outline-danger btn-sm fw-semibold d-none"
                                id="btnHapusVlp" onclick="hapusVlpAktif()">
                                <i class="bi bi-trash3 me-1"></i>Hapus
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm fw-semibold"
                                onclick="buatVlpBaru()">
                                <i class="bi bi-plus-circle me-1"></i>+ Lembar Baru
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Identitas Pasien Lengkap -->
                <div class="card border-0 shadow-sm rounded-3 mb-3 bg-white border-start border-warning border-4">
                    <div class="card-body p-3">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-4">
                                <span class="text-muted d-block" style="font-size: 10px;">NAMA PASIEN / NO. RM /
                                    JK</span>
                                <span class="fw-bold text-dark" id="vlpPasienNama">-</span>
                                <span class="badge bg-primary font-monospace ms-1" id="vlpPasienNoRm">-</span>
                            </div>
                            <div class="col-md-5">
                                <span class="text-muted d-block" style="font-size: 10px;">NO. RAWAT / TGL LAHIR / UMUR /
                                    GOL. DARAH</span>
                                <span class="fw-bold font-monospace text-danger d-block" id="vlpPasienNoRawat">-</span>
                                <small class="text-muted" id="vlpPasienMeta">-</small>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold mb-1">Ruang</label>
                                <input type="text" class="form-control form-control-sm" id="vlp_ruang"
                                    placeholder="Ruang...">
                            </div>
                        </div>
                    </div>
                </div>

                <form id="formVerifLokasiPraop" autocomplete="off">
                    <!-- Assesmen Pra Operasi & Riwayat Penyakit -->
                    <div class="card border-0 shadow-sm rounded-3 mb-3 bg-white">
                        <div class="card-body p-3">
                            <div class="row g-2 mb-3">
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold mb-1">Tanggal Assesmen</label>
                                    <input type="date" class="form-control form-control-sm" id="vlp_tanggal_asesmen"
                                        value="{{ date('Y-m-d') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold mb-1">Jam Assesmen (WIB)</label>
                                    <input type="time" class="form-control form-control-sm" id="vlp_jam_asesmen"
                                        value="{{ date('H:i') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold mb-1">Data Subyektif (Anamnesis)</label>
                                    <div class="d-flex flex-wrap gap-3">
                                        @foreach (['Batuk', 'Pusing', 'Sesak nafas', 'Mual'] as $sub)
                                            <div class="form-check">
                                                <input class="form-check-input vlp-df" type="checkbox"
                                                    data-key="subyektif" value="{{ $sub }}"
                                                    id="vlp_sub_{{ Str::slug($sub) }}">
                                                <label class="form-check-label small"
                                                    for="vlp_sub_{{ Str::slug($sub) }}">{{ $sub }}</label>
                                            </div>
                                        @endforeach
                                        <input type="text" class="form-control form-control-sm w-auto vlp-df-text"
                                            data-key="subyektif_lain" placeholder="Lainnya...">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold mb-1">Riwayat Penyakit</label>
                                <div class="d-flex flex-wrap gap-3">
                                    @foreach (['DM', 'TB Paru', 'Hepatitis B-C', 'Hipertensi', 'AMI', 'HIV/AIDS', 'Asma', 'CHF'] as $rp)
                                        <div class="form-check">
                                            <input class="form-check-input vlp-df" type="checkbox"
                                                data-key="riwayat_penyakit" value="{{ $rp }}"
                                                id="vlp_rp_{{ Str::slug($rp) }}">
                                            <label class="form-check-label small"
                                                for="vlp_rp_{{ Str::slug($rp) }}">{{ $rp }}</label>
                                        </div>
                                    @endforeach
                                    <input type="text" class="form-control form-control-sm w-auto vlp-df-text"
                                        data-key="riwayat_penyakit_lain" placeholder="Lainnya...">
                                </div>
                            </div>

                            <!-- Data Obyektif & Penunjang -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-7">
                                    <label class="form-label small fw-bold mb-1">Data Obyektif (Pemeriksaan
                                        Fisik)</label>
                                    <table class="table table-bordered table-sm mb-2" style="font-size: 11.5px;">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Pemeriksaan</th>
                                                <th>Jam 1: <input type="time"
                                                        class="form-control form-control-sm d-inline w-auto vlp-df-text"
                                                        data-key="obj_jam_1"></th>
                                                <th>Jam 2: <input type="time"
                                                        class="form-control form-control-sm d-inline w-auto vlp-df-text"
                                                        data-key="obj_jam_2"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach (['tekanan_darah' => 'Tekanan darah', 'frekuensi_napas' => 'Frekuensi napas', 'suhu_aksila' => 'Suhu aksila', 'nadi' => 'Nadi'] as $k => $lbl)
                                                <tr>
                                                    <td class="fw-semibold">{{ $lbl }}</td>
                                                    <td><input type="text"
                                                            class="form-control form-control-sm vlp-df-text"
                                                            data-key="{{ $k }}_1"></td>
                                                    <td><input type="text"
                                                            class="form-control form-control-sm vlp-df-text"
                                                            data-key="{{ $k }}_2"></td>
                                                </tr>
                                            @endforeach
                                            @foreach (['inspeksi' => 'Inspeksi', 'auskultasi' => 'Auskultasi', 'palpasi' => 'Palpasi', 'perkusi' => 'Perkusi'] as $k => $lbl)
                                                <tr>
                                                    <td class="fw-semibold">{{ $lbl }}</td>
                                                    <td colspan="2"><input type="text"
                                                            class="form-control form-control-sm vlp-df-text"
                                                            data-key="{{ $k }}"></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label small fw-bold mb-1">Hasil Pemeriksaan Penunjang
                                        Teridentifikasi</label>
                                    <div class="d-flex flex-column gap-1 mb-2">
                                        @foreach (['Foto Ro', 'Laboratorium', 'CT-Scan', 'MRI', 'USG', 'EKG'] as $pj)
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="form-check mb-0" style="min-width: 115px;">
                                                    <input class="form-check-input vlp-df" type="checkbox"
                                                        data-key="penunjang" value="{{ $pj }}"
                                                        id="vlp_pj_{{ Str::slug($pj) }}">
                                                    <label class="form-check-label small"
                                                        for="vlp_pj_{{ Str::slug($pj) }}">{{ $pj }}</label>
                                                </div>
                                                <input type="text" class="form-control form-control-sm vlp-df-text"
                                                    data-key="penunjang_ket_{{ Str::slug($pj) }}"
                                                    placeholder="Keterangan...">
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small fw-bold mb-1">Riwayat Operasi Sebelumnya</label>
                                        <input type="text" class="form-control form-control-sm vlp-df-text"
                                            data-key="riwayat_operasi_sebelumnya">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small fw-bold mb-1">Riwayat Alergi</label>
                                        <input type="text" class="form-control form-control-sm vlp-df-text"
                                            data-key="riwayat_alergi">
                                    </div>
                                </div>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold mb-1">Catatan Penting</label>
                                    <textarea class="form-control form-control-sm vlp-df-text" data-key="catatan_penting" rows="2"></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold mb-1">Dokumen Rekam Medik Terkait</label>
                                    <div class="d-flex flex-column gap-1">
                                        @foreach (['Informed consent tindakan bedah', 'Informed consent tindakan anestesi'] as $doc)
                                            <div class="form-check">
                                                <input class="form-check-input vlp-df" type="checkbox"
                                                    data-key="dokumen_terkait" value="{{ $doc }}"
                                                    id="vlp_doc_{{ Str::slug($doc) }}">
                                                <label class="form-check-label small"
                                                    for="vlp_doc_{{ Str::slug($doc) }}">{{ $doc }}</label>
                                            </div>
                                        @endforeach
                                        <input type="text" class="form-control form-control-sm vlp-df-text"
                                            data-key="dokumen_terkait_lain" placeholder="Dokumen lainnya...">
                                    </div>
                                </div>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-md-6"><label class="form-label small fw-bold mb-1">Diagnosa
                                        Praoperasi</label><input type="text"
                                        class="form-control form-control-sm vlp-df-text"
                                        data-key="diagnosa_praoperasi"></div>
                                <div class="col-md-6"><label class="form-label small fw-bold mb-1">Rencana
                                        Operasi</label><input type="text"
                                        class="form-control form-control-sm vlp-df-text" data-key="rencana_operasi">
                                </div>
                                <div class="col-md-6"><label
                                        class="form-label small fw-bold mb-1">Profilaksis</label><input type="text"
                                        class="form-control form-control-sm vlp-df-text" data-key="profilaksis"></div>
                                <div class="col-md-6"><label class="form-label small fw-bold mb-1">Rencana
                                        Anestesi</label><input type="text"
                                        class="form-control form-control-sm vlp-df-text" data-key="rencana_anestesi">
                                </div>
                                <div class="col-md-6"><label class="form-label small fw-bold mb-1">Posisi Pasien dalam
                                        Operasi</label><input type="text"
                                        class="form-control form-control-sm vlp-df-text" data-key="posisi_pasien">
                                </div>
                                <div class="col-md-6"><label class="form-label small fw-bold mb-1">Alat Khusus /
                                        Darah</label><input type="text"
                                        class="form-control form-control-sm vlp-df-text" data-key="alat_khusus_darah">
                                </div>
                                <div class="col-md-4"><label class="form-label small fw-bold mb-1">Perkiraan Lama
                                        Operasi</label><input type="text"
                                        class="form-control form-control-sm vlp-df-text"
                                        data-key="perkiraan_lama_operasi"></div>
                                <div class="col-md-4"><label class="form-label small fw-bold mb-1">Level
                                        ASA</label><input type="text"
                                        class="form-control form-control-sm vlp-df-text" data-key="level_asa"></div>
                                <div class="col-md-4"><label class="form-label small fw-bold mb-1">Level
                                        Mallapati</label><input type="text"
                                        class="form-control form-control-sm vlp-df-text" data-key="level_mallapati">
                                </div>
                            </div>

                            <!-- Pilihan DPJP Operator & DPJP Anestesi + Status Verifikasi -->
                            <div class="row g-2 p-2 bg-light rounded border">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold mb-1">DPJP Operator (Notifikasi
                                        Verifikasi)</label>
                                    <select class="form-select form-select-sm vlp-select2"
                                        id="vlp_kd_dokter_operator">
                                        <option value="">-- Pilih DPJP Operator --</option>
                                        @foreach ($vlpDokterList as $dok)
                                            <option value="{{ $dok->kd_dokter }}">{{ $dok->nm_dokter }}</option>
                                        @endforeach
                                    </select>
                                    <small class="d-block mt-1" id="vlpStatusVerifOperator"></small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold mb-1">DPJP Anestesi (Notifikasi
                                        Verifikasi)</label>
                                    <select class="form-select form-select-sm vlp-select2"
                                        id="vlp_kd_dokter_anestesi">
                                        <option value="">-- Pilih DPJP Anestesi --</option>
                                        @foreach ($vlpDokterAnestesiList as $dok)
                                            <option value="{{ $dok->kd_dokter }}">{{ $dok->nm_dokter }}</option>
                                        @endforeach
                                    </select>
                                    <small class="d-block mt-1" id="vlpStatusVerifAnestesi"></small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Penandaan Lokasi Operasi (4 Canvas Overlay Terpisah) -->
                    <div class="card border-0 shadow-sm rounded-3 mb-3 bg-white">
                        <div class="card-header bg-light py-2 px-3 border-bottom">
                            <span class="fw-bold text-dark small">
                                <i class="bi bi-bullseye text-danger me-1"></i>Penandaan Area Tempat Insisi Luka
                                (Klik/Seret untuk memberi tanda lingkaran <strong class="text-danger">O</strong>)
                            </span>
                        </div>
                        <div class="card-body p-3">
                            <div class="row g-3">
                                <div class="col-lg-12">
                                    <div class="row g-2">
                                        @foreach (['depan' => 'Tampak Depan', 'belakang' => 'Tampak Belakang', 'kanan' => 'Sisi Kanan', 'kiri' => 'Sisi Kiri'] as $viewKey => $viewLabel)
                                            <div class="col-6 col-md-3 text-center">
                                                <div class="border rounded p-2 bg-light">
                                                    <div
                                                        class="d-flex justify-content-between align-items-center mb-1">
                                                        <span class="small fw-bold">{{ $viewLabel }}</span>
                                                        <button type="button"
                                                            class="btn btn-outline-secondary btn-sm py-0 px-1"
                                                            style="font-size: 10px;"
                                                            onclick="clearVlpCanvas('{{ $viewKey }}')">Hapus</button>
                                                    </div>
                                                    <canvas id="vlp_canvas_{{ $viewKey }}" width="170"
                                                        height="240" class="border bg-white rounded w-100"
                                                        style="cursor: crosshair; touch-action: none;"></canvas>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="col-lg-12 d-flex flex-column justify-content-between">
                                    <div>
                                        <label class="form-label small fw-bold mb-1">Deskripsi Singkat</label>
                                        <textarea class="form-control form-control-sm" id="vlp_deskripsi_singkat" rows="7"
                                            placeholder="Deskripsi lokasi insisi..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer py-2 px-3 bg-white d-flex justify-content-between">
                <small class="text-muted" style="font-size: 11px;">
                    <i class="bi bi-bell-fill text-warning me-1"></i>Notifikasi verifikasi otomatis dikirim ke DPJP
                    Operator &amp; DPJP Anestesi terpilih.
                </small>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-secondary btn-sm px-3"
                        data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary btn-sm px-3 fw-bold" id="btnSimpanVlp"
                        onclick="simpanVerifLokasiPraop()">
                        <i class="bi bi-save2 me-1"></i>Simpan Lembar Verifikasi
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

            let currentVlpNoRawat = '';
            let currentVlpList = [];
            let defaultVlpRuang = '';
            let currentVlpGender = 'L';
            const vlpCanvases = {};
            const vlpImgBaseUrl = "{{ parse_url(asset('img/site_marking'), PHP_URL_PATH) }}";

            // Ubah URL yang sama-origin secara logika (mis. domain di .env vs IP lokal)
            // menjadi path relatif agar tetap same-origin tanpa mengubah .env.
            function toSameOriginUrl(rawUrl) {
                if (!rawUrl || typeof rawUrl !== 'string') return rawUrl;
                const trimmed = rawUrl.trim();
                if (trimmed.startsWith('data:') || trimmed.startsWith('blob:')) {
                    return trimmed;
                }
                try {
                    const parsed = new URL(trimmed, window.location.origin);
                    if (parsed.origin === window.location.origin) {
                        return parsed.pathname + parsed.search;
                    }
                    // Jika host berbeda dari host aktif (mis. domain .env vs IP server lokal),
                    // paksa ke pathname jika aset memang ada di server yang sama.
                    if (parsed.hostname !== window.location.hostname) {
                        return parsed.pathname + parsed.search;
                    }
                    return parsed.href;
                } catch (_) {
                    return trimmed;
                }
            }

            function drawBaseBodyImage(ctx, viewKey, w, h, onDone) {
                const prefix = currentVlpGender === 'P' ? 'female' : 'male';
                const img = new Image();
                const srcUrl = toSameOriginUrl(`${vlpImgBaseUrl}/${prefix}_${viewKey}.png`);

                if (!srcUrl.startsWith('data:') && !srcUrl.startsWith('blob:')) {
                    img.crossOrigin = 'anonymous';
                }

                img.onload = function() {
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, w, h);
                    const scale = Math.min(w / img.width, h / img.height);
                    const dw = img.width * scale;
                    const dh = img.height * scale;
                    const dx = (w - dw) / 2;
                    const dy = (h - dh) / 2;
                    ctx.drawImage(img, dx, dy, dw, dh);
                    if (typeof onDone === 'function') onDone();
                };
                img.src = srcUrl;
            }

            function initVlpCanvases() {
                ['depan', 'belakang', 'kanan', 'kiri'].forEach(function(key) {
                    const canvas = document.getElementById('vlp_canvas_' + key);
                    if (!canvas) return;
                    const ctx = canvas.getContext('2d');
                    vlpCanvases[key] = {
                        canvas,
                        ctx,
                        drawing: false
                    };

                    if (!canvas.dataset.bound) {
                        canvas.dataset.bound = '1';
                        const getPos = (e) => {
                            const rect = canvas.getBoundingClientRect();
                            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
                            const clientY = e.touches ? e.touches[0].clientY : e.clientY;
                            return {
                                x: (clientX - rect.left) * (canvas.width / rect.width),
                                y: (clientY - rect.top) * (canvas.height / rect.height),
                            };
                        };

                        const start = (e) => {
                            e.preventDefault();
                            const p = getPos(e);
                            vlpCanvases[key].drawing = true;
                            ctx.beginPath();
                            ctx.strokeStyle = '#dc2626';
                            ctx.lineWidth = 2.5;
                            ctx.lineCap = 'round';
                            ctx.moveTo(p.x, p.y);
                        };
                        const move = (e) => {
                            if (!vlpCanvases[key].drawing) return;
                            e.preventDefault();
                            const p = getPos(e);
                            ctx.lineTo(p.x, p.y);
                            ctx.stroke();
                        };
                        const end = () => {
                            vlpCanvases[key].drawing = false;
                        };

                        canvas.addEventListener('mousedown', start);
                        canvas.addEventListener('mousemove', move);
                        window.addEventListener('mouseup', end);
                        canvas.addEventListener('touchstart', start, {
                            passive: false
                        });
                        canvas.addEventListener('touchmove', move, {
                            passive: false
                        });
                        window.addEventListener('touchend', end);
                    }
                    clearVlpCanvas(key);
                });
            }

            window.clearVlpCanvas = function(key) {
                const obj = vlpCanvases[key];
                if (!obj) return;
                obj.ctx.clearRect(0, 0, obj.canvas.width, obj.canvas.height);
                drawBaseBodyImage(obj.ctx, key, obj.canvas.width, obj.canvas.height);
            };

            function loadImageToCanvas(key, dataUrl) {
                const obj = vlpCanvases[key];
                if (!obj) return;
                if (!dataUrl) {
                    clearVlpCanvas(key);
                    return;
                }
                const img = new Image();
                const srcUrl = toSameOriginUrl(dataUrl);

                if (!srcUrl.startsWith('data:') && !srcUrl.startsWith('blob:')) {
                    img.crossOrigin = 'anonymous';
                }

                img.onload = function() {
                    obj.ctx.clearRect(0, 0, obj.canvas.width, obj.canvas.height);
                    obj.ctx.drawImage(img, 0, 0, obj.canvas.width, obj.canvas.height);
                };
                img.onerror = function() {
                    clearVlpCanvas(key);
                };
                img.src = srcUrl;
            }

            function safeCanvasToDataURL(key) {
                const obj = vlpCanvases[key];
                if (!obj || !obj.canvas) return '';
                try {
                    return obj.canvas.toDataURL('image/png');
                } catch (err) {
                    console.warn(`Canvas ${key} tainted saat toDataURL:`, err);
                    return '';
                }
            }

            function initVlpSelect2() {
                if (!$.fn.select2) return;
                $('#modalVerifikasiLokasiPraoperasi .vlp-select2').each(function() {
                    const $el = $(this);
                    if ($el.hasClass('select2-hidden-accessible')) $el.select2('destroy');
                    $el.select2({
                        width: '100%',
                        dropdownParent: $('#modalVerifikasiLokasiPraoperasi'),
                        allowClear: true
                    });
                });
            }

            function loadRecordIntoVlpForm(rec) {
                $('#vlp_id').val(rec?.id || '');
                $('#vlp_ruang').val(rec?.ruang || defaultVlpRuang);
                $('#vlp_tanggal_asesmen').val(rec?.tanggal_asesmen || "{{ date('Y-m-d') }}");
                $('#vlp_jam_asesmen').val(rec?.jam_asesmen ? String(rec.jam_asesmen).slice(0, 5) :
                    "{{ date('H:i') }}");
                $('#vlp_deskripsi_singkat').val(rec?.deskripsi_singkat || '');
                $('#vlp_nama_pasien_keluarga').val(rec?.nama_pasien_keluarga || '');

                $('#formVerifLokasiPraop .vlp-df').prop('checked', false);
                $('#formVerifLokasiPraop .vlp-df-text').val('');

                const df = rec?.data_form || {};
                Object.entries(df).forEach(([k, v]) => {
                    if (Array.isArray(v)) {
                        v.forEach(val => {
                            $(`#formVerifLokasiPraop .vlp-df[data-key="${k}"][value="${val}"]`).prop(
                                'checked', true);
                        });
                    } else {
                        $(`#formVerifLokasiPraop .vlp-df-text[data-key="${k}"]`).val(v || '');
                    }
                });

                $('#vlp_kd_dokter_operator').val(rec?.kd_dokter_operator || '').trigger('change');
                $('#vlp_kd_dokter_anestesi').val(rec?.kd_dokter_anestesi || '').trigger('change');

                const opBadge = rec?.status_verif_operator === 'Terverifikasi' ?
                    `<span class="badge bg-success">Terverifikasi (${rec.waktu_verif_operator || ''})</span>` :
                    '<span class="badge bg-warning text-dark">Belum Diverifikasi</span>';
                const anBadge = rec?.status_verif_anestesi === 'Terverifikasi' ?
                    `<span class="badge bg-success">Terverifikasi (${rec.waktu_verif_anestesi || ''})</span>` :
                    '<span class="badge bg-warning text-dark">Belum Diverifikasi</span>';
                $('#vlpStatusVerifOperator').html(rec ? opBadge : '');
                $('#vlpStatusVerifAnestesi').html(rec ? anBadge : '');

                if (rec?.id) $('#btnHapusVlp').removeClass('d-none');
                else $('#btnHapusVlp').addClass('d-none');

                loadImageToCanvas('depan', rec?.img_depan || null);
                loadImageToCanvas('belakang', rec?.img_belakang || null);
                loadImageToCanvas('kanan', rec?.img_kanan || null);
                loadImageToCanvas('kiri', rec?.img_kiri || null);
            }

            function renderVlpSelector(selectedId = '') {
                const $sel = $('#vlp_selector');
                $sel.empty().append('<option value="">+ Buat Lembar Baru</option>');
                currentVlpList.forEach((item, idx) => {
                    const op = item.status_verif_operator === 'Terverifikasi' ? 'Op:✓' : 'Op:-';
                    const an = item.status_verif_anestesi === 'Terverifikasi' ? 'An:✓' : 'An:-';
                    $sel.append(
                        `<option value="${item.id}">#${idx + 1} | ${item.tanggal_asesmen || '-'} | ${item.ruang || '-'} (${op} ${an})</option>`
                    );
                });
                $sel.val(selectedId ? String(selectedId) : '');
            }

            function fetchVlpData(selectId = null) {
                return $.get("{{ route('operasi.verif-lokasi.detail') }}", {
                    no_rawat: currentVlpNoRawat
                }).done(function(res) {
                    const reg = res?.reg_periksa || {};
                    const pasien = reg.pasien || {};
                    currentVlpGender = (pasien.jk || 'L').toUpperCase() === 'P' ? 'P' : 'L';
                    const kamarInap = Array.isArray(reg.kamar_inap) && reg.kamar_inap.length > 0 ? reg
                        .kamar_inap[0] : null;
                    defaultVlpRuang = kamarInap ? (kamarInap.kamar?.bangsal?.nm_bangsal || kamarInap.kd_kamar ||
                        '') : (reg.poliklinik?.nm_poli || '');
                    currentVlpList = Array.isArray(res?.items) ? res.items : [];

                    let umurText = `${reg.umurdaftar || '-'} ${reg.sttsumur || ''}`.trim();
                    if (typeof hitungUmurDaftar === 'function' && pasien.tgl_lahir && reg.tgl_registrasi) {
                        const u = hitungUmurDaftar(pasien.tgl_lahir, reg.tgl_registrasi);
                        if (u && u.tahun !== undefined) umurText = `${u.tahun} Th ${u.bulan} Bln ${u.hari} Hr`;
                    }
                    const tglLahirFmt = typeof formatTanggal === 'function' && pasien.tgl_lahir ? formatTanggal(
                        pasien.tgl_lahir) : (pasien.tgl_lahir || '-');

                    $('#vlpPasienNama').text(`${pasien.nm_pasien || '-'} (${pasien.jk || '-'})`);
                    $('#vlpPasienNoRm').text(reg.no_rkm_medis || '-');
                    $('#vlpPasienNoRawat').text(reg.no_rawat || currentVlpNoRawat);
                    $('#vlpPasienMeta').text(
                        `Tgl Lahir: ${tglLahirFmt} • Umur: ${umurText} • Gol. Darah: ${pasien.gol_darah || '-'}`
                    );

                    const target = selectId ? currentVlpList.find(x => String(x.id) === String(selectId)) : (
                        currentVlpList[0] || null);
                    renderVlpSelector(target?.id || '');
                    loadRecordIntoVlpForm(target);
                });
            }

            window.showModalVerifikasiLokasiPraoperasi = function(noRawat) {
                currentVlpNoRawat = String(noRawat || '').trim();
                if (!currentVlpNoRawat) return;
                $('#vlp_no_rawat').val(currentVlpNoRawat);
                initVlpSelect2();
                initVlpCanvases();
                $('#modalVerifikasiLokasiPraoperasi').modal('show');
                fetchVlpData(null);
            };

            window.buatVlpBaru = function() {
                $('#vlp_selector').val('');
                loadRecordIntoVlpForm(null);
            };

            $(document).on('change', '#vlp_selector', function() {
                const id = $(this).val();
                const found = id ? currentVlpList.find(x => String(x.id) === String(id)) : null;
                loadRecordIntoVlpForm(found || null);
            });

            window.simpanVerifLokasiPraop = function() {
                const dataForm = {};
                $('#formVerifLokasiPraop .vlp-df:checked').each(function() {
                    const k = $(this).data('key');
                    if (!dataForm[k]) dataForm[k] = [];
                    dataForm[k].push($(this).val());
                });
                $('#formVerifLokasiPraop .vlp-df-text').each(function() {
                    const k = $(this).data('key');
                    const v = $(this).val();
                    if (v !== '') dataForm[k] = v;
                });

                const imgDepan = safeCanvasToDataURL('depan');
                const imgBelakang = safeCanvasToDataURL('belakang');
                const imgKanan = safeCanvasToDataURL('kanan');
                const imgKiri = safeCanvasToDataURL('kiri');

                if (!imgDepan || !imgBelakang || !imgKanan || !imgKiri) {
                    Swal.fire(
                        'Peringatan Canvas',
                        'Gambar diagram tidak dapat diekspor karena lintas origin. Periksa akses host/CORS aset gambar.',
                        'warning'
                    );
                    return;
                }

                $.ajax({
                    url: "{{ route('operasi.verif-lokasi.simpan') }}",
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: $('#vlp_id').val() || '',
                        no_rawat: currentVlpNoRawat,
                        ruang: $('#vlp_ruang').val(),
                        tanggal_asesmen: $('#vlp_tanggal_asesmen').val(),
                        jam_asesmen: $('#vlp_jam_asesmen').val(),
                        data_form: dataForm,
                        img_depan: imgDepan,
                        img_belakang: imgBelakang,
                        img_kanan: imgKanan,
                        img_kiri: imgKiri,
                        deskripsi_singkat: $('#vlp_deskripsi_singkat').val(),
                        nama_pasien_keluarga: $('#vlp_nama_pasien_keluarga').val(),
                        kd_dokter_operator: $('#vlp_kd_dokter_operator').val(),
                        kd_dokter_anestesi: $('#vlp_kd_dokter_anestesi').val(),
                    },
                    beforeSend: () => $('#btnSimpanVlp').prop('disabled', true),
                    complete: () => $('#btnSimpanVlp').prop('disabled', false),
                    success: function(resp) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Tersimpan',
                            text: resp.message,
                            timer: 1400,
                            showConfirmButton: false
                        });
                        fetchVlpData(resp.data?.id || null);
                    },
                    error: function(xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menyimpan data.',
                            'error');
                    }
                });
            };

            window.hapusVlpAktif = function() {
                const id = $('#vlp_id').val();
                if (!id) return;
                Swal.fire({
                    title: 'Hapus Lembar Verifikasi?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: 'Ya, Hapus',
                }).then((r) => {
                    if (!r.isConfirmed) return;
                    $.ajax({
                        url: "{{ route('operasi.verif-lokasi.hapus') }}",
                        type: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}",
                            id: id
                        },
                        success: function(resp) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Terhapus',
                                text: resp.message,
                                timer: 1300,
                                showConfirmButton: false
                            });
                            fetchVlpData(null);
                        }
                    });
                });
            };
        })(window, jQuery);
    </script>
@endpush
