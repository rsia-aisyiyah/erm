@php
    $paketList =
        $paketList ?? \App\Models\PaketOperasi::orderBy('nm_perawatan', 'asc')->get(['kode_paket', 'nm_perawatan']);
    $dokterList =
        $dokterList ??
        \App\Models\Dokter::where('status', '1')
            ->orderBy('nm_dokter', 'asc')
            ->get(['kd_dokter', 'nm_dokter']);
    $dokterAnestesiList = \App\Models\Dokter::where('status', '1')
        ->where('kd_sps', 'S0002')
        ->orderBy('nm_dokter', 'asc')
        ->get(['kd_dokter', 'nm_dokter']);
    $pegawaiList =
        $pegawaiList ??
        \App\Models\Petugas::where('status', '1')
            ->orderBy('nama', 'asc')
            ->get(['nip', 'nama']);
@endphp

<!-- Modal Pengisian Laporan Operasi Komprehensif -->
<div class="modal fade" id="modalLaporanOperasi" tabindex="-1" aria-labelledby="modalLaporanOperasiLabel" aria-hidden="true"
    style="z-index: 1060;">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow">

            <!-- Header Modal -->
            <div class="modal-header bg-primary text-white py-2 px-3 justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-file-earmark-medical-fill fs-5"></i>
                    <div>
                        <h6 class="modal-title fw-bold mb-0" id="modalLaporanOperasiLabel">LAPORAN OPERASI</h6>
                        <small class="text-white-50" style="font-size: 11px;">Rekam Medis Laporan Pembedahan Kamar
                            Operasi (IBS)</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 ms-auto">
                    <button type="button" class="btn btn-danger btn-sm py-0.5 px-2" id="btnTransfusiDariLaporanModal"
                        onclick="bukaTransfusiDariLaporanOperasi()" style="font-size: 11.5px;"
                        title="Buka Monitoring Transfusi Darah (RM.60)">
                        <i class="bi bi-droplet-half me-1"></i> Monitoring Transfusi
                    </button>
                    <button type="button" class="btn btn-outline-light btn-sm py-0.5 px-2 d-none"
                        id="btnCetakLaporanModal" onclick="cetakLaporanOperasiAktif()" style="font-size: 11.5px;">
                        <i class="bi bi-printer me-1"></i> Cetak PDF
                    </button>
                    <button type="button" class="btn-close btn-close-white m-0" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
            </div>

            <!-- Body Modal -->
            <div class="modal-body p-3 bg-light" style="max-height: calc(100vh - 160px); overflow-y: auto;">
                <form id="formLaporanOperasi">
                    <input type="hidden" id="laporan_no_rawat" name="no_rawat">

                    <!-- Kartu Identitas Pasien -->
                    <div
                        class="card border-0 shadow-sm rounded-3 mb-2.5 bg-white border-start border-primary border-4 p-2.5">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <h6 class="fw-bold text-dark mb-0.5" id="lblLaporanNamaPasien">-</h6>
                                <div class="text-muted small" style="font-size: 11.5px;">
                                    <span>No. RM: <strong id="lblLaporanNoRm"
                                            class="font-monospace text-primary">-</strong></span> &bull;
                                    <span>No. Rawat: <strong id="lblLaporanNoRawat"
                                            class="font-monospace">-</strong></span> &bull;
                                    <span>Kamar: <span id="lblLaporanKamar" class="badge bg-secondary">-</span></span>
                                    &bull;
                                    <span>JK / Tgl Lahir: <span id="lblLaporanJkLahir">-</span></span>
                                </div>
                            </div>
                            <span
                                class="badge bg-primary-subtle text-primary border border-primary px-2.5 py-1 rounded-pill"
                                style="font-size: 11px;">
                                <i class="bi bi-person-badge me-1"></i> Instalasi Bedah Sentral
                            </span>
                        </div>
                    </div>

                    <!-- Section 1: Informasi Waktu & Kategori -->
                    <div class="card border-0 shadow-sm rounded-3 mb-2.5 bg-white">
                        <div class="card-header bg-light py-1.5 px-3 border-bottom d-flex align-items-center gap-2">
                            <i class="bi bi-clock-history text-primary"></i>
                            <span class="fw-bold small text-dark" style="font-size: 11.5px;">1. Informasi Waktu &amp;
                                Kategori Operasi</span>
                        </div>
                        <div class="card-body p-2.5">
                            <div class="row g-2 mb-2">
                                <div class="col-md-3 col-6">
                                    <label class="form-label small fw-bold mb-1" style="font-size: 11px;">Tgl &amp; Jam
                                        Mulai <span class="text-danger">*</span></label>
                                    <input type="datetime-local" class="form-control form-control-sm"
                                        id="laporan_tgl_operasi" name="tgl_operasi" required>
                                </div>
                                <div class="col-md-3 col-6">
                                    <label class="form-label small fw-bold mb-1" style="font-size: 11px;">Tgl &amp; Jam
                                        Selesai <span class="text-danger">*</span></label>
                                    <input type="datetime-local" class="form-control form-control-sm"
                                        id="laporan_tgl_selesai" name="tgl_selesai" required>
                                </div>
                                <div class="col-md-3 col-6">
                                    <label class="form-label small fw-bold mb-1" style="font-size: 11px;">Kategori
                                        Operasi</label>
                                    <select class="form-select form-select-sm" id="laporan_kategori" name="kategori">
                                        <option value="Elektive" selected>Elektive</option>
                                        <option value="Emergency">Emergency (Cito)</option>
                                        <option value="-">-</option>
                                    </select>
                                </div>
                                <div class="col-md-3 col-6">
                                    <label class="form-label small fw-bold mb-1" style="font-size: 11px;">Jenis Anestesi
                                        <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm"
                                        id="laporan_jenis_anestesi" name="jenis_anestesi"
                                        placeholder="Contoh: GA / Spinal / Lokal" value="GA" required>
                                </div>
                            </div>
                            <div class="row g-2">
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold mb-1" style="font-size: 11px;">Tindakan
                                        Operasi (Paket Operasi) <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-sm" id="laporan_kode_paket"
                                        name="kode_paket" required>
                                        <option value="">-- Pilih Tindakan Operasi --</option>
                                        @foreach ($paketList as $pkt)
                                            <option value="{{ $pkt->kode_paket }}">{{ $pkt->nm_perawatan }}
                                                ({{ $pkt->kode_paket }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Tim Kamar Operasi -->
                    <div class="card border-0 shadow-sm rounded-3 mb-2.5 bg-white">
                        <div class="card-header bg-light py-1.5 px-3 border-bottom d-flex align-items-center gap-2">
                            <i class="bi bi-people-fill text-indigo" style="color: #6366f1;"></i>
                            <span class="fw-bold small text-dark" style="font-size: 11.5px;">2. Tim Kamar
                                Operasi</span>
                        </div>
                        <div class="card-body p-2.5">
                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold mb-1" style="font-size: 11px;">Operator
                                        Utama (DPJP Bedah) <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-sm" id="laporan_operator1"
                                        name="operator1" required>
                                        <option value="">-- Pilih Dokter Operator 1 --</option>
                                        @foreach ($dokterList as $dok)
                                            <option value="{{ $dok->kd_dokter }}">{{ $dok->nm_dokter }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="form-label small fw-bold mb-0" style="font-size: 11px;">Dokter
                                            Anestesi</label>
                                        <div class="d-flex align-items-center gap-1">
                                            <span class="small text-muted" style="font-size: 10px;">Hadir?</span>
                                            <select class="form-select form-select-sm py-0 px-1"
                                                id="laporan_dr_anestesi_hadir" name="dr_anestesi_hadir"
                                                style="font-size: 10px; width: 65px; height: 22px;">
                                                <option value="Ya" selected>Ya</option>
                                                <option value="Tidak">Tidak</option>
                                            </select>
                                        </div>
                                    </div>
                                    <select class="form-select form-select-sm" id="laporan_dokter_anestesi"
                                        name="dokter_anestesi">
                                        <option value="-">- (Tidak Ada)</option>
                                        @foreach ($dokterAnestesiList as $dok)
                                            <option value="{{ $dok->kd_dokter }}">{{ $dok->nm_dokter }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold mb-1" style="font-size: 11px;">Asisten
                                        Operator 1</label>
                                    <select class="form-select form-select-sm" id="laporan_asisten_operator1"
                                        name="asisten_operator1">
                                        <option value="-">-</option>
                                        @foreach ($pegawaiList as $peg)
                                            <option value="{{ $peg->nip }}">{{ $peg->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold mb-1" style="font-size: 11px;">Asisten
                                        Anestesi</label>
                                    <select class="form-select form-select-sm" id="laporan_asisten_anestesi"
                                        name="asisten_anestesi">
                                        <option value="-">-</option>
                                        @foreach ($pegawaiList as $peg)
                                            <option value="{{ $peg->nip }}">{{ $peg->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold mb-1" style="font-size: 11px;">Asisten
                                        Operator 2</label>
                                    <select class="form-select form-select-sm" id="laporan_asisten_operator2"
                                        name="asisten_operator2">
                                        <option value="-">-</option>
                                        @foreach ($pegawaiList as $peg)
                                            <option value="{{ $peg->nip }}">{{ $peg->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="form-label small fw-bold mb-0" style="font-size: 11px;">Dokter
                                            Anak (SC / Persalinan)</label>
                                        <div class="d-flex align-items-center gap-1">
                                            <span class="small text-muted" style="font-size: 10px;">Hadir?</span>
                                            <select class="form-select form-select-sm py-0 px-1"
                                                id="laporan_dr_anak_hadir" name="dr_anak_hadir"
                                                style="font-size: 10px; width: 65px; height: 22px;">
                                                <option value="Tidak" selected>Tidak</option>
                                                <option value="Ya">Ya</option>
                                            </select>
                                        </div>
                                    </div>
                                    <select class="form-select form-select-sm" id="laporan_dokter_anak"
                                        name="dokter_anak">
                                        <option value="-">-</option>
                                        @foreach ($dokterList as $dok)
                                            <option value="{{ $dok->kd_dokter }}">{{ $dok->nm_dokter }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold mb-1" style="font-size: 11px;">Onloop
                                        (Perawat Sirkuler)</label>
                                    <select class="form-select form-select-sm" id="laporan_onloop" name="onloop">
                                        <option value="-">-</option>
                                        @foreach ($pegawaiList as $peg)
                                            <option value="{{ $peg->nip }}">{{ $peg->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Data Klinis & Temuan Pembedahan -->
                    <div class="card border-0 shadow-sm rounded-3 mb-2.5 bg-white">
                        <div class="card-header bg-light py-1.5 px-3 border-bottom d-flex align-items-center gap-2">
                            <i class="bi bi-clipboard2-pulse text-teal" style="color: #0f766e;"></i>
                            <span class="fw-bold small text-dark" style="font-size: 11.5px;">3. Data Klinis, Jaringan
                                &amp; Laporan Tindakan</span>
                        </div>
                        <div class="card-body p-2.5">
                            <div class="row g-2 mb-2">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold mb-1" style="font-size: 11px;">Diagnosa
                                        Pre-Operasi <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm"
                                        id="laporan_diagnosa_preop" name="diagnosa_preop"
                                        placeholder="Diagnosa awal sebelum operasi..." required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold mb-1" style="font-size: 11px;">Diagnosa
                                        Post-Operasi <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm"
                                        id="laporan_diagnosa_postop" name="diagnosa_postop"
                                        placeholder="Diagnosa definitif pasca operasi..." required>
                                </div>
                            </div>

                            <div class="row g-2 mb-2">
                                <div class="col-md-8">
                                    <label class="form-label small fw-bold mb-1" style="font-size: 11px;">Jaringan
                                        Insisi / Dieksekusi</label>
                                    <input type="text" class="form-control form-control-sm"
                                        id="laporan_jaringan_insisi" name="jaringan_insisi"
                                        placeholder="Contoh: Jaringan kuretase / tumor mammae / apendiks">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold mb-1" style="font-size: 11px;">Pemeriksaan
                                        PA (Patologi Anatomi)?</label>
                                    <select class="form-select form-select-sm" id="laporan_pemeriksaan_pa"
                                        name="pemeriksaan_pa">
                                        <option value="Tidak" selected>Tidak</option>
                                        <option value="Ya">Ya</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Editor Laporan Operasi Lengkap -->
                            <div class="row g-2">
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="form-label small fw-bold mb-0" style="font-size: 11px;">Laporan
                                            Jalannya Operasi Lengkap <span class="text-danger">*</span></label>
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary btn-sm py-0 px-2 dropdown-toggle"
                                                type="button" data-bs-toggle="dropdown" style="font-size: 10.5px;">
                                                <i class="bi bi-card-text me-1"></i> Gunakan Template Cepat
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow"
                                                style="font-size: 11px;">
                                                <li><a class="dropdown-item" href="javascript:void(0)"
                                                        onclick="insertTemplateLaporan('sc')">Sectio Caesarea (SC)</a>
                                                </li>
                                                <li><a class="dropdown-item" href="javascript:void(0)"
                                                        onclick="insertTemplateLaporan('kuret')">Kuretase / Abortus</a>
                                                </li>
                                                <li><a class="dropdown-item" href="javascript:void(0)"
                                                        onclick="insertTemplateLaporan('apendiktomi')">Apendiktomi</a>
                                                </li>
                                                <li><a class="dropdown-item" href="javascript:void(0)"
                                                        onclick="insertTemplateLaporan('hernia')">Herniotomi /
                                                        Hernioraphy</a></li>
                                                <li><a class="dropdown-item" href="javascript:void(0)"
                                                        onclick="insertTemplateLaporan('umum')">Prosedur Bedah Umum
                                                        Standar</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <textarea class="form-control form-control-sm font-monospace" id="laporan_narasi_operasi" name="laporan_operasi"
                                        rows="7"
                                        placeholder="Tuliskan jalannya operasi secara lengkap dan kronologis (posisi, desinfeksi, insisi, eksplorasi, tindakan inti, hemostasis, penutupan luka)..."
                                        style="font-size: 11.5px; line-height: 1.5;" required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Footer Modal -->
            <div class="modal-footer py-1.5 px-3 bg-white d-flex justify-content-between">
                <div>
                    <button type="button" class="btn btn-outline-secondary btn-sm"
                        data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-outline-danger btn-sm ms-1 d-none"
                        id="btnHapusLaporanModal" onclick="hapusLaporanOperasiAktif()">
                        <i class="bi bi-trash me-1"></i> Hapus Laporan
                    </button>
                </div>
                <button type="button" class="btn btn-primary btn-sm px-4 fw-bold shadow-sm"
                    id="btnSimpanLaporanOperasi">
                    <i class="bi bi-save2-fill me-1"></i> Simpan Laporan Operasi
                </button>
            </div>

        </div>
    </div>
</div>

@push('script')
    <script>
        let aktifNoRawatLaporan = null;

        $(document).ready(function() {
            // Simpan Laporan Operasi
            $('#btnSimpanLaporanOperasi').off('click').on('click', function() {
                const form = $('#formLaporanOperasi');
                if (!form[0].checkValidity()) {
                    form[0].reportValidity();
                    return;
                }

                const dataPayload = form.serialize() + '&_token={{ csrf_token() }}';

                $.ajax({
                    url: "{{ route('operasi.laporan.simpan') }}",
                    type: "POST",
                    data: dataPayload,
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Menyimpan Laporan Operasi...',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(resp) {
                        Swal.fire('Berhasil!', resp.message ||
                            'Laporan operasi berhasil disimpan.', 'success');
                        $('#modalLaporanOperasi').modal('hide');
                        if (typeof loadDataJadwalOperasi === 'function') {
                            loadDataJadwalOperasi();
                        }
                    },
                    error: function(xhr) {
                        const msg = xhr.responseJSON?.message ||
                            'Gagal menyimpan laporan operasi.';
                        Swal.fire('Gagal!', msg, 'error');
                    }
                });
            });
        });

        // Modal Laporan Operasi
        function bukaModalLaporanOperasi(noRawat) {
            aktifNoRawatLaporan = noRawat;
            $('#formLaporanOperasi')[0].reset();
            $('#laporan_no_rawat').val(noRawat);
            $('#btnCetakLaporanModal').addClass('d-none');
            $('#btnHapusLaporanModal').addClass('d-none');

            Swal.fire({
                title: 'Memuat Laporan Operasi...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.get("{{ route('operasi.laporan.detail') }}", {
                no_rawat: noRawat
            }).done(function(res) {
                Swal.close();
                const data = res?.data || {};
                const isNew = !!res.is_new;

                console.log('DATA ----', data);


                // Info Pasien
                const reg = data.reg_periksa || {};
                const pas = data.pasien || reg.pasien || {};
                $('#lblLaporanNamaPasien').text(pas.nm_pasien || '-');
                $('#lblLaporanNoRm').text(pas.no_rkm_medis || '-');
                $('#lblLaporanNoRawat').text(noRawat);
                $('#lblLaporanJkLahir').text(
                    `${pas.jk === 'L' ? 'Laki-Laki' : 'Perempuan'} / ${pas.tgl_lahir || '-'}`);

                const kamar = reg.kamar_inap && reg.kamar_inap.length > 0 ?
                    (reg.kamar_inap[0]?.kamar?.bangsal?.nm_bangsal || reg.kamar_inap[0]?.kd_kamar || '-') :
                    '-';
                $('#lblLaporanKamar').text(kamar);

                // Populate Form
                $('#laporan_tgl_operasi').val(data.tgl_operasi ? moment(data.tgl_operasi).format(
                    'YYYY-MM-DDTHH:mm') : moment().format('YYYY-MM-DDTHH:mm'));
                $('#laporan_tgl_selesai').val(data.tgl_selesai ? moment(data.tgl_selesai).format(
                    'YYYY-MM-DDTHH:mm') : moment().format('YYYY-MM-DDTHH:mm'));
                $('#laporan_kategori').val(data.kategori || 'Elektive');
                $('#laporan_jenis_anestesi').val(data.jenis_anestesi || 'GA');
                $('#laporan_kode_paket').val(data.kode_paket || '');

                $('#laporan_operator1').val(data.operator1 || '');
                $('#laporan_dokter_anestesi').val(data.dokter_anestesi || '-');
                $('#laporan_dr_anestesi_hadir').val(data.dr_anestesi_hadir || 'Ya');
                $('#laporan_asisten_operator1').val(data.asisten_operator1 || '-');
                $('#laporan_asisten_anestesi').val(data.asisten_anestesi || '-');
                $('#laporan_asisten_operator2').val(data.asisten_operator2 || '-');
                $('#laporan_dokter_anak').val(data.dokter_anak || '-');
                $('#laporan_dr_anak_hadir').val(data.dr_anak_hadir || 'Tidak');
                $('#laporan_onloop').val(data.onloop || '-');

                $('#laporan_diagnosa_preop').val(data.diagnosa_preop || '');
                $('#laporan_diagnosa_postop').val(data.diagnosa_postop || '');
                $('#laporan_jaringan_insisi').val(data.jaringan_insisi || '');
                $('#laporan_pemeriksaan_pa').val(data.pemeriksaan_pa || 'Tidak');
                $('#laporan_narasi_operasi').val(data.laporan_operasi || '');

                if (!isNew) {
                    $('#btnCetakLaporanModal').removeClass('d-none');
                    $('#btnHapusLaporanModal').removeClass('d-none');
                }

                $('#modalLaporanOperasi').modal('show');
            }).fail(function(xhr) {
                Swal.fire('Gagal!', xhr.responseJSON?.message || 'Gagal mengambil data laporan operasi.', 'error');
            });
        }

        function cetakLaporanOperasiAktif() {
            if (!aktifNoRawatLaporan) return;
            const safeRawat = aktifNoRawatLaporan.replace(/\//g, '-');
            const urlTemplate = "{{ route('operasi.laporan.cetak', ['no_rawat' => '__NO_RAWAT__']) }}";
            window.open(urlTemplate.replace('__NO_RAWAT__', encodeURIComponent(safeRawat)), '_blank');
        }

        function hapusLaporanOperasiAktif() {
            if (!aktifNoRawatLaporan) return;
            Swal.fire({
                title: 'Hapus Laporan Operasi?',
                text: 'Data laporan operasi yang sudah tersimpan akan dihapus secara permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Ya, Hapus'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('operasi.laporan.hapus') }}",
                        type: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}",
                            no_rawat: aktifNoRawatLaporan
                        },
                        success: function(res) {
                            Swal.fire('Berhasil!', res.message || 'Laporan operasi berhasil dihapus.',
                                'success');
                            $('#modalLaporanOperasi').modal('hide');
                            if (typeof loadDataJadwalOperasi === 'function') {
                                loadDataJadwalOperasi();
                            }
                        },
                        error: function(xhr) {
                            Swal.fire('Gagal!', xhr.responseJSON?.message ||
                                'Gagal menghapus laporan operasi.', 'error');
                        }
                    });
                }
            });
        }

        // Insert Template Cepat Laporan Operasi
        function insertTemplateLaporan(tipe) {
            let tpl = '';
            if (tipe === 'sc') {
                tpl = `- Pasien posisi terlentang dalam anestesi spinal.
- Dilakukan tindakan asepsis dan antisepsis pada lapangan operasi, kemudian dipasang doek steril.
- Dilakukan insisi pfannenstiel / mediana inferior sepanjang ± 10 cm, menembus kutis, subkutis, fasia.
- Fasia digunting ke kranial dan kaudal. Otot diregangkan secara tumpul.
- Peritoneum dibuka secara tajam kemudian diperlebar.
- Tampak uterus gravida aterm. Dilakukan plika vesikouterina dijepit, digunting melintang dan disisihkan ke kaudal.
- Dilakukan sayatan semilunar pada SBR sampai menembus kavum uteri. Ketuban dipecahkan, jernih.
- Bayi dilahirkan dengan meluksir kepala: Lahir bayi (Laki-laki / Perempuan), BB: ... gram, PB: ... cm, APGAR Score: .../...
- Plasenta dilahirkan secara manual lengkap, insersi normal.
- Kavum uteri dibersihkan dengan kasa steril, kontraksi uterus baik.
- SBR dijahit dua lapis (two-layer). Perdarahan terkontrol.
- Eksplorasi kedua adneksa dalam batas normal.
- Rongga abdomen dibersihkan dari bekuan darah.
- Dinding abdomen dijahit lapis demi lapis.
- Kulit dijahit secara subkutikuler. Operasi selesai.`;
            } else if (tipe === 'kuret') {
                tpl = `- Pasien posisi litotomi dalam anestesi umum / sedasi.
- Asepsis dan antisepsis genitalia eksterna dan vagina, pasang doek steril.
- Pasang spekulum sims anterior dan posterior, portio dijepit dengan tenakulum pada arah jam 11.
- Dilakukan sondase uterus: antefleksi / retrofleksi, ukuran ... cm.
- Dilakukan kuretase secara bertahap dan sistematis searah jarum jam hingga kavum uteri bersih (teraba sensasi krip).
- Didapatkan massa / jaringan konsepsi ± ... gram.
- Tenakulum dan spekulum dilepas, perdarahan minimal.
- Vagina dibersihkan dari sisa darah. Operasi selesai.`;
            } else if (tipe === 'apendiktomi') {
                tpl = `- Pasien posisi supine dalam anestesi general / spinal.
- Tindakan aseptik dan antiseptik, drapping lapangan operasi.
- Insisi McBurney ± 5 cm menembus kutis, subkutis, fasia oblikus eksternus.
- Otot displit secara tumpul, peritoneum dibuka.
- Identifikasi sekum dan apendiks: tampak apendiks inflamasi / perforasi.
- Mesoapendiks diligasi dan dipotong. Basis apendiks diligasi ganda dan diamputasi.
- Stump apendiks diinvaginasi dengan jahitan z-stitch / tabung purse string.
- Perdarahan dirawat dengan baik, rongga abdomen dibersihkan.
- Luka operasi ditutup lapis demi lapis. Operasi selesai.`;
            } else if (tipe === 'hernia') {
                tpl = `- Pasien posisi terlentang dalam anestesi spinal / general.
- Asepsis dan antisepsis daerah inguinal, pasang doek steril.
- Insisi transversal / oblique inguinal menembus kutis dan subkutis.
- Fasia oblikus eksternus dibuka searah seratnya, funikulus spermatikus diidentifikasi dan dibebaskan.
- Kantong hernia diidentifikasi, dibebaskan dari jaringan sekitarnya hingga leher kantong.
- Kantong dibuka, isi dikembalikan ke kavum abdomen. Dilakukan ligasi tinggi kantong hernia.
- Dilakukan hernioplasty / pemasangan mesh (bila diindikasikan).
- Kontrol hemostasis, luka operasi ditutup bertingkat. Operasi selesai.`;
            } else {
                tpl = `- Pasien posisi tidur terlentang dalam narkose umum / regional.
- Tindakan aseptik dan antisepsis lapangan operasi, pasang linen steril.
- Dilakukan insisi lapangan operasi.
- Dilakukan eksplorasi dan tindakan bedah...
- Kontrol hemostasis dengan baik, hitung kasa dan instrumen lengkap.
- Luka ditutup lapis demi lapis sampai kulit. Operasi selesai.`;
            }

            const current = $('#laporan_narasi_operasi').val();
            if (current && current.trim().length > 0) {
                Swal.fire({
                    title: 'Timpa Laporan?',
                    text: 'Area laporan sudah berisi teks. Apakah Anda ingin menggantinya dengan template baru?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Ganti',
                    cancelButtonText: 'Batal'
                }).then((res) => {
                    if (res.isConfirmed) {
                        $('#laporan_narasi_operasi').val(tpl);
                    }
                });
            } else {
                $('#laporan_narasi_operasi').val(tpl);
            }
        }

        function bukaTransfusiDariLaporanOperasi() {
            const noRawat = $('#laporan_no_rawat').val();
            if (!noRawat) {
                Swal.fire('Peringatan', 'No. Rawat pasien tidak ditemukan.', 'warning');
                return;
            }
            if (typeof showModalMonitoringTransfusi !== 'function') {
                Swal.fire('Informasi', 'Modal Monitoring Transfusi belum tersedia pada halaman ini.', 'info');
                return;
            }

            const modalLaporanEl = document.getElementById('modalLaporanOperasi');
            if (modalLaporanEl && $(modalLaporanEl).hasClass('show')) {
                $(modalLaporanEl).one('hidden.bs.modal', function() {
                    showModalMonitoringTransfusi(noRawat);
                });
                bootstrap.Modal.getOrCreateInstance(modalLaporanEl).hide();
            } else {
                showModalMonitoringTransfusi(noRawat);
            }
        }
    </script>
@endpush
