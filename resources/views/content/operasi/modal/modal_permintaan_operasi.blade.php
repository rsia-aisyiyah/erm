@php
    $mpoDokterList =
        $dokterList ??
        \App\Models\Dokter::where('status', '1')
            ->orderBy('nm_dokter', 'asc')
            ->get(['kd_dokter', 'nm_dokter']);
@endphp

@include('content.operasi.partials._paket_preview_helper')

<!-- Modal Permintaan & Manajemen Jadwal Operasi Pasien -->
<div class="modal fade" id="modalPermintaanOperasi" tabindex="-1" aria-labelledby="modalPermintaanOperasiLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">

            <div class="modal-header bg-danger text-white py-2 px-3 align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-2 bg-white bg-opacity-25 p-1.5 d-flex align-items-center justify-content-center"
                        style="width: 34px; height: 34px;">
                        <i class="bi bi-calendar2-plus-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="modal-title fw-bold mb-0" id="modalPermintaanOperasiLabel">PERMINTAAN JADWAL OPERASI
                        </h6>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 ms-auto">
                    @if (\App\Models\RsiaErmMenu::canAccessAudit(session()->get('pegawai')))
                        <button type="button" class="btn btn-outline-warning btn-sm py-0.5 px-2" id="btnMpoAuditLog"
                            onclick="openPermintaanOperasiAuditLog()"
                            title="Riwayat Audit Create / Update / Delete Jadwal Operasi (IT &amp; RM)"
                            style="font-size: 11.5px;">
                            <i class="bi bi-clock-history me-1"></i>Audit Log
                        </button>
                    @endif
                    <button type="button" class="btn btn-light btn-sm py-0.5 px-2"
                        onclick="reloadModalPermintaanOperasi()" title="Muat Ulang Data">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                    <button type="button" class="btn-close btn-close-white m-0" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
            </div>

            <div class="modal-body p-3 bg-light">
                <!-- Identitas Pasien -->
                <div class="card border-0 shadow-sm rounded-3 mb-3 bg-white border-start border-danger border-4">
                    <div class="card-body p-2.5">
                        <div class="row g-2 align-items-center">
                            <div class="col-lg-4 col-md-6">
                                <span class="text-muted d-block" style="font-size: 10px;">NAMA PASIEN / NO. RM</span>
                                <div class="d-flex align-items-center gap-1 flex-wrap">
                                    <span class="fw-bold text-dark fs-6" id="mpoPasienNama">-</span>
                                    <span class="badge bg-primary font-monospace" id="mpoPasienNoRm">-</span>
                                </div>
                                <small class="text-muted" id="mpoPasienJkTtl" style="font-size: 11px;">-</small>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <span class="text-muted d-block" style="font-size: 10px;">NO. RAWAT &amp;
                                    PEMBIAYAAN</span>
                                <span class="fw-bold font-monospace text-danger d-block" id="mpoPasienNoRawat">-</span>
                                <span class="badge bg-light text-dark border" id="mpoPasienPembiayaan"
                                    style="font-size: 10.5px;">-</span>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <span class="text-muted d-block" style="font-size: 10px;">UNIT / KAMAR / POLI</span>
                                <span class="fw-semibold text-dark d-block" id="mpoPasienUnit"
                                    style="font-size: 12px;">-</span>
                                <span class="badge bg-secondary-subtle text-secondary border" id="mpoPasienStatusLanjut"
                                    style="font-size: 10px;">-</span>
                            </div>
                            <div class="col-lg-2 col-md-6 text-lg-end">
                                <span class="text-muted d-block" style="font-size: 10px;">DPJP PASIEN</span>
                                <span class="fw-semibold text-dark d-block" id="mpoPasienDpjp"
                                    style="font-size: 11.5px;">-</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Pengajuan / Edit Jadwal Operasi -->
                <div class="card border-0 shadow-sm rounded-3 mb-3 bg-white">
                    <div
                        class="card-header bg-white py-2 px-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-pencil-square text-danger"></i>
                            <span class="fw-bold text-dark small" id="mpoFormTitle">Form Permintaan Jadwal Operasi
                                Baru</span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle"
                                id="mpoModeBadge" style="font-size: 10px;">
                                Mode Tambah
                            </span>
                        </div>
                        <div class="btn-group btn-group-sm" role="group" aria-label="Filter kategori paket">
                            <input type="radio" class="btn-check" name="mpo_filter_kategori" id="mpoKatSemua"
                                value="Semua" checked>
                            <label class="btn btn-outline-secondary py-0 px-2" for="mpoKatSemua"
                                style="font-size: 11px;">Semua</label>

                            <input type="radio" class="btn-check" name="mpo_filter_kategori" id="mpoKatKebidanan"
                                value="Kebidanan">
                            <label class="btn btn-outline-secondary py-0 px-2" for="mpoKatKebidanan"
                                style="font-size: 11px;">Kebidanan</label>

                            <input type="radio" class="btn-check" name="mpo_filter_kategori" id="mpoKatOperasi"
                                value="Operasi">
                            <label class="btn btn-outline-secondary py-0 px-2" for="mpoKatOperasi"
                                style="font-size: 11px;">Operasi</label>
                        </div>
                    </div>

                    <div class="card-body p-3">
                        <form id="formPermintaanOperasi" autocomplete="off">
                            <input type="hidden" id="mpo_no_rawat" name="no_rawat">
                            <input type="hidden" id="mpo_is_edit" name="is_edit" value="0">
                            <input type="hidden" id="mpo_orig_tanggal" name="orig_tanggal">
                            <input type="hidden" id="mpo_orig_kode_paket" name="orig_kode_paket">
                            <input type="hidden" id="mpo_orig_jam_mulai" name="orig_jam_mulai">

                            <div class="row g-2 mb-2">
                                <div class="col-12">
                                    <label for="mpo_kode_paket" class="form-label small fw-bold mb-1">
                                        Paket Tindakan Operasi
                                    </label>
                                    <select class="form-select form-select-sm" id="mpo_kode_paket" name="kode_paket"
                                        required>
                                        <option value="">-- Memuat daftar paket operasi... --</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-2 mb-2">
                                <div class="col-md-3 col-6">
                                    <label for="mpo_tanggal" class="form-label small fw-bold mb-1">Tanggal Operasi
                                        <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control form-control-sm" id="mpo_tanggal"
                                        name="tanggal" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-md-3 col-6">
                                    <label for="mpo_jam_mulai" class="form-label small fw-bold mb-1">Perkiraan Jam
                                        Mulai <span class="text-danger">*</span></label>
                                    <input type="time" class="form-control form-control-sm text-center"
                                        id="mpo_jam_mulai" name="jam_mulai" value="08:00" required>
                                </div>
                                <div class="col-md-3 col-6">
                                    <label for="mpo_jam_selesai" class="form-label small fw-bold mb-1">
                                        Perkiraan Jam Selesai <span class="text-danger">*</span>

                                    </label>
                                    <input type="time" class="form-control form-control-sm text-center"
                                        id="mpo_jam_selesai" name="jam_selesai" value="10:00" required>
                                </div>
                                <div class="col-md-3 col-6">
                                    <label for="mpo_status" class="form-label small fw-bold mb-1">Status
                                        Jadwal</label>
                                    <select class="form-select form-select-sm" id="mpo_status" name="status">
                                        <option value="Menunggu" selected>Menunggu</option>
                                        <option value="Proses Operasi">Proses Operasi</option>
                                        <option value="Selesai">Selesai</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row g-2 align-items-end">
                                <div class="col-md-7">
                                    <label for="mpo_kd_dokter" class="form-label small fw-bold mb-1">Dokter Operator
                                        (DPJP Bedah) <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-sm" id="mpo_kd_dokter" name="kd_dokter"
                                        required>
                                        <option value="">-- Pilih Dokter Operator --</option>
                                        @foreach ($mpoDokterList as $dok)
                                            <option value="{{ $dok->kd_dokter }}">{{ $dok->nm_dokter }}
                                                ({{ $dok->kd_dokter }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-5 d-flex justify-content-md-end gap-2">
                                    <button type="button" class="btn btn-outline-secondary btn-sm" id="btnMpoReset"
                                        onclick="resetFormPermintaanOperasi()">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset / Batal Edit
                                    </button>
                                    <button type="button" class="btn btn-danger btn-sm px-3 fw-bold shadow-sm"
                                        id="btnMpoSimpan" onclick="simpanPermintaanOperasi()">
                                        <i class="bi bi-check2-circle me-1"></i>Simpan Permintaan Jadwal
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Daftar Jadwal Operasi Pasien Saat Ini -->
                <div class="card border-0 shadow-sm rounded-3 bg-white">
                    <div
                        class="card-header bg-white py-2 px-3 border-bottom d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark small">
                            <i class="bi bi-list-check text-primary me-1"></i>
                            Daftar Jadwal Operasi Pasien Ini
                        </span>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle"
                            id="mpoCountJadwal" style="font-size: 10.5px;">0 Jadwal</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 11.5px;">
                                <thead class="table-light text-muted text-uppercase" style="font-size: 10px;">
                                    <tr>
                                        <th style="width: 135px;">Tanggal &amp; Jam</th>
                                        <th>Paket Tindakan (<code>paket_operasi</code>)</th>
                                        <th style="width: 170px;">Dokter Operator</th>
                                        <th class="text-center" style="width: 110px;">Status</th>
                                        <th class="text-center" style="width: 120px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="mpo_tbody_booking">
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">Memuat jadwal...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <div class="modal-footer py-1.5 px-3 bg-white d-flex justify-content-between">
                <small class="text-muted" style="font-size: 11px;">
                    <i class="bi bi-shield-check text-success me-1"></i>
                    Setiap aksi tambah, ubah, dan hapus jadwal otomatis tercatat ke <strong>Audit Log</strong>.
                </small>
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
            </div>

        </div>
    </div>
</div>

@push('script')
    <script>
        (function(window, $) {
            'use strict';

            let currentMpoNoRawat = '';
            let currentMpoBookings = [];
            let currentMpoDefaultDokter = '';

            function esc(str) {
                if (str === null || str === undefined) return '';
                return String(str)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function initMpoDokterSelect2() {
                const $dok = $('#mpo_kd_dokter');
                if ($dok.hasClass('select2-hidden-accessible')) {
                    $dok.select2('destroy');
                }
                if ($.fn.select2) {
                    $dok.select2({
                        width: '100%',
                        dropdownParent: $('#modalPermintaanOperasi'),
                        placeholder: '-- Pilih Dokter Operator --',
                    });
                }
            }

            function updateMpoDurasi() {
                const mulai = ($('#mpo_jam_mulai').val() || '').slice(0, 5);
                const selesai = ($('#mpo_jam_selesai').val() || '').slice(0, 5);

                const [h1, m1] = mulai.split(':').map(Number);
                const [h2, m2] = selesai.split(':').map(Number);
                let diff = (h2 * 60 + m2) - (h1 * 60 + m1);
                if (diff < 0) diff += 24 * 60;
            }

            function refreshPaketSelectMpo(selectedKode = '') {
                const kat = $('input[name="mpo_filter_kategori"]:checked').val() || 'Semua';
                return window.OperasiPaketHelper.populateSelect($('#mpo_kode_paket'), {
                    kategoriFilter: kat,
                    selectedKode: selectedKode,
                    dropdownParent: $('#modalPermintaanOperasi'),
                });
            }

            function resetFormPermintaanOperasi(keepDokterDefault = true) {
                $('#mpo_is_edit').val('0');
                $('#mpo_orig_tanggal').val('');
                $('#mpo_orig_kode_paket').val('');
                $('#mpo_orig_jam_mulai').val('');
                $('#mpo_no_rawat').val(currentMpoNoRawat);

                $('#mpoFormTitle').text('Form Permintaan Jadwal Operasi Baru');
                $('#mpoModeBadge')
                    .removeClass('bg-primary-subtle text-primary border-primary-subtle')
                    .addClass('bg-success-subtle text-success border-success-subtle')
                    .text('Mode Tambah');
                $('#btnMpoSimpan').html('<i class="bi bi-check2-circle me-1"></i>Simpan Permintaan Jadwal');

                $('#mpo_tanggal').val(moment().format('YYYY-MM-DD'));
                $('#mpo_jam_mulai').val('08:00');
                $('#mpo_jam_selesai').val('10:00');
                $('#mpo_status').val('Menunggu');
                updateMpoDurasi();

                if (keepDokterDefault && currentMpoDefaultDokter && $(
                        `#mpo_kd_dokter option[value="${currentMpoDefaultDokter}"]`).length) {
                    $('#mpo_kd_dokter').val(currentMpoDefaultDokter).trigger('change');
                } else {
                    $('#mpo_kd_dokter').val('').trigger('change');
                }

                $('#mpo_kode_paket').val('').trigger('change');

            }

            function renderBookingsTable(bookings) {
                currentMpoBookings = Array.isArray(bookings) ? bookings : [];
                $('#mpoCountJadwal').text(`${currentMpoBookings.length} Jadwal`);
                const $tbody = $('#mpo_tbody_booking');

                if (currentMpoBookings.length === 0) {
                    $tbody.html(`
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-calendar-x fs-4 d-block text-secondary mb-1"></i>
                                Belum ada permintaan jadwal operasi untuk kunjungan ini.
                            </td>
                        </tr>
                    `);
                    return;
                }

                let html = '';
                currentMpoBookings.forEach(function(b, idx) {
                    const pkt = b.paket || {};
                    const nmPkt = pkt.nm_perawatan || b.kode_paket || '-';
                    const totalTarif = Number(pkt.total_tarif || 0);
                    const metaBadges = [
                        pkt.kategori && pkt.kategori !== '-' ?
                        `<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle" style="font-size:9.5px;">${esc(pkt.kategori)}</span>` :
                        '',
                        pkt.kelas && pkt.kelas !== '-' ?
                        `<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle" style="font-size:9.5px;">${esc(pkt.kelas)}</span>` :
                        '',
                    ].filter(Boolean).join(' ');

                    let statusBadge = '';
                    if (b.status === 'Menunggu') {
                        statusBadge =
                            '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning">Menunggu</span>';
                    } else if (b.status === 'Proses Operasi') {
                        statusBadge =
                            '<span class="badge bg-primary-subtle text-primary border border-primary">Proses OK</span>';
                    } else {
                        statusBadge =
                            '<span class="badge bg-success-subtle text-success border border-success">Selesai</span>';
                    }

                    html += `
                        <tr>
                            <td>
                                <strong class="text-dark d-block">${esc(b.tanggal)}</strong>
                                <small class="text-muted font-monospace">${esc(String(b.jam_mulai || '').slice(0, 5))} - ${esc(String(b.jam_selesai || '').slice(0, 5))}</small>
                            </td>
                            <td>
                                <strong class="text-dark d-block">${esc(nmPkt)}</strong>
                                <div class="d-flex align-items-center gap-1 flex-wrap mt-0.5">
                                    <span class="badge bg-light text-dark border font-monospace" style="font-size:9.5px;">${esc(b.kode_paket)}</span>
                                    ${metaBadges}
                                </div>
                            </td>
                           
                            <td>
                                <span class="fw-semibold text-dark">${esc(b.nm_dokter || b.kd_dokter || '-')}</span>
                            </td>
                            <td class="text-center">${statusBadge}</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-primary py-0.5 px-1.5" title="Edit Jadwal"
                                        onclick="editBookingPermintaanOperasi(${idx})">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger py-0.5 px-1.5" title="Hapus Jadwal"
                                        onclick="hapusBookingPermintaanOperasi(${idx})">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `;
                });

                $tbody.html(html);
            }

            function refreshHostTables() {
                if (typeof window.loadDataJadwalOperasi === 'function') {
                    window.loadDataJadwalOperasi();
                }
                if ($.fn.DataTable) {
                    if ($('#tb_ranap').length && $.fn.DataTable.isDataTable('#tb_ranap')) {
                        $('#tb_ranap').DataTable().ajax.reload(null, false);
                    }
                    if ($('#tb_ugd').length && $.fn.DataTable.isDataTable('#tb_ugd')) {
                        $('#tb_ugd').DataTable().ajax.reload(null, false);
                    }
                }
            }

            function loadModalPermintaanData(noRawat) {
                $('#mpo_tbody_booking').html(`
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <div class="spinner-border spinner-border-sm text-danger me-1"></div>Memuat data pasien &amp; jadwal operasi...
                        </td>
                    </tr>
                `);

                $.get("{{ route('operasi.booking.by-rawat') }}", {
                    no_rawat: noRawat
                }).done(function(res) {
                    const reg = res?.reg_periksa || {};
                    const pasien = reg.pasien || {};
                    const penjab = reg.penjab || {};
                    const dokter = reg.dokter || {};
                    const kamarInap = Array.isArray(reg.kamar_inap) && reg.kamar_inap.length > 0 ? reg
                        .kamar_inap[0] : null;
                    const unit = kamarInap ?
                        (kamarInap.kamar?.bangsal?.nm_bangsal || kamarInap.kd_kamar || 'Rawat Inap') :
                        (reg.poliklinik?.nm_poli || 'Rawat Jalan');

                    currentMpoDefaultDokter = (reg.kd_dokter || '').trim();

                    $('#mpoPasienNama').text(pasien.nm_pasien || '-');
                    $('#mpoPasienNoRm').text(reg.no_rkm_medis || pasien.no_rkm_medis || '-');
                    $('#mpoPasienJkTtl').text(
                        `${pasien.jk === 'L' ? 'Laki-laki' : (pasien.jk === 'P' ? 'Perempuan' : '-')} • Tgl Lahir: ${pasien.tgl_lahir || '-'} (${reg.umurdaftar || '-'} ${reg.sttsumur || ''})`
                    );
                    $('#mpoPasienNoRawat').text(reg.no_rawat || noRawat);
                    $('#mpoPasienPembiayaan').text(penjab.png_jawab || reg.kd_pj || '-');
                    $('#mpoPasienUnit').text(unit);
                    $('#mpoPasienStatusLanjut').text(reg.status_lanjut || '-');
                    $('#mpoPasienDpjp').text(dokter.nm_dokter || currentMpoDefaultDokter || '-');

                    if ($('#mpo_is_edit').val() !== '1') {
                        resetFormPermintaanOperasi(true);
                    }
                    renderBookingsTable(res?.bookings || []);
                }).fail(function(xhr) {
                    Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal memuat data pasien.', 'error');
                });
            }

            window.showModalPermintaanOperasi = function(noRawat) {
                currentMpoNoRawat = String(noRawat || '').trim();
                if (!currentMpoNoRawat) {
                    Swal.fire('Peringatan', 'Nomor rawat tidak valid.', 'warning');
                    return;
                }

                $('#mpo_is_edit').val('0');
                $('#mpo_no_rawat').val(currentMpoNoRawat);
                $('#mpoKatSemua').prop('checked', true);

                initMpoDokterSelect2();
                $('#modalPermintaanOperasi').modal('show');
                refreshPaketSelectMpo('').done(function() {
                    loadModalPermintaanData(currentMpoNoRawat);
                });
            };

            window.reloadModalPermintaanOperasi = function() {
                if (!currentMpoNoRawat) return;
                loadModalPermintaanData(currentMpoNoRawat);
            };

            window.resetFormPermintaanOperasi = resetFormPermintaanOperasi;
            window.editBookingPermintaanOperasi = function(idx) {
                const b = currentMpoBookings[idx];
                if (!b) return;

                $('#mpo_is_edit').val('1');
                $('#mpo_no_rawat').val(b.no_rawat);
                $('#mpo_orig_tanggal').val(b.tanggal);
                $('#mpo_orig_kode_paket').val(b.kode_paket);
                $('#mpo_orig_jam_mulai').val(b.jam_mulai);

                $('#mpoFormTitle').text('Ubah Permintaan Jadwal Operasi');
                $('#mpoModeBadge')
                    .removeClass('bg-success-subtle text-success border-success-subtle')
                    .addClass('bg-primary-subtle text-primary border-primary-subtle')
                    .text('Mode Edit');
                $('#btnMpoSimpan').html('<i class="bi bi-save2 me-1"></i>Simpan Perubahan Jadwal');

                $('#mpo_tanggal').val(b.tanggal);
                $('#mpo_jam_mulai').val(String(b.jam_mulai || '08:00').slice(0, 5));
                $('#mpo_jam_selesai').val(String(b.jam_selesai || '10:00').slice(0, 5));
                $('#mpo_status').val(b.status || 'Menunggu');
                updateMpoDurasi();

                $('#mpo_kd_dokter').val(b.kd_dokter).trigger('change');
                $('#mpoKatSemua').prop('checked', true);
                refreshPaketSelectMpo(b.kode_paket);

                const modalBody = document.querySelector('#modalPermintaanOperasi .modal-body');
                if (modalBody) modalBody.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            };

            window.simpanPermintaanOperasi = function() {
                const isEdit = $('#mpo_is_edit').val() === '1';
                const noRawat = $('#mpo_no_rawat').val();
                const kodePaket = $('#mpo_kode_paket').val();
                const tanggal = $('#mpo_tanggal').val();
                const jamMulai = $('#mpo_jam_mulai').val();
                const jamSelesai = $('#mpo_jam_selesai').val();
                const kdDokter = $('#mpo_kd_dokter').val();
                const status = $('#mpo_status').val();

                if (!noRawat || !kodePaket || !tanggal || !jamMulai || !jamSelesai || !kdDokter) {
                    Swal.fire('Lengkapi Data',
                        'Paket tindakan, tanggal, jam mulai/selesai, dan dokter operator wajib diisi.',
                        'warning');
                    return;
                }

                const url = isEdit ? "{{ route('operasi.booking.update') }}" :
                    "{{ route('operasi.booking.simpan') }}";
                const payload = {
                    _token: "{{ csrf_token() }}",
                    no_rawat: noRawat,
                    kode_paket: kodePaket,
                    tanggal: tanggal,
                    jam_mulai: jamMulai,
                    jam_selesai: jamSelesai,
                    kd_dokter: kdDokter,
                    status: status,
                };

                if (isEdit) {
                    payload.orig_tanggal = $('#mpo_orig_tanggal').val();
                    payload.orig_kode_paket = $('#mpo_orig_kode_paket').val();
                    payload.orig_jam_mulai = $('#mpo_orig_jam_mulai').val();
                }

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: payload,
                    beforeSend: function() {
                        $('#btnMpoSimpan').prop('disabled', true);
                    },
                    complete: function() {
                        $('#btnMpoSimpan').prop('disabled', false);
                    },
                    success: function(resp) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: resp.message || 'Jadwal operasi berhasil disimpan.',
                            timer: 1600,
                            showConfirmButton: false,
                        });
                        resetFormPermintaanOperasi(true);
                        loadModalPermintaanData(currentMpoNoRawat);
                        refreshHostTables();
                    },
                    error: function(xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message ||
                            'Gagal menyimpan jadwal operasi.', 'error');
                    }
                });
            };

            window.hapusBookingPermintaanOperasi = function(idx) {
                const b = currentMpoBookings[idx];
                if (!b) return;
                const nmPkt = b.paket?.nm_perawatan || b.kode_paket;

                Swal.fire({
                    title: 'Hapus Jadwal Operasi?',
                    html: `Yakin menghapus jadwal <strong>${esc(nmPkt)}</strong> pada <strong>${esc(b.tanggal)}</strong>?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    $.ajax({
                        url: "{{ route('operasi.booking.hapus') }}",
                        type: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}",
                            no_rawat: b.no_rawat,
                            tanggal: b.tanggal,
                            kode_paket: b.kode_paket,
                            jam_mulai: b.jam_mulai,
                        },
                        success: function(resp) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Terhapus',
                                text: resp.message ||
                                    'Jadwal operasi berhasil dihapus.',
                                timer: 1500,
                                showConfirmButton: false,
                            });
                            if ($('#mpo_is_edit').val() === '1' && $('#mpo_orig_tanggal')
                                .val() === b.tanggal && $('#mpo_orig_kode_paket').val() === b
                                .kode_paket) {
                                resetFormPermintaanOperasi(true);
                            }
                            loadModalPermintaanData(currentMpoNoRawat);
                            refreshHostTables();
                        },
                        error: function(xhr) {
                            Swal.fire('Gagal', xhr.responseJSON?.message ||
                                'Gagal menghapus jadwal operasi.', 'error');
                        }
                    });
                });
            };

            window.openPermintaanOperasiAuditLog = function() {
                if (!currentMpoNoRawat || typeof showAuditLog !== 'function') return;
                showAuditLog({
                    table: 'booking_operasi',
                    no_rawat: currentMpoNoRawat,
                }, {
                    no_rawat: currentMpoNoRawat,
                    title: 'Permintaan Jadwal Operasi (booking_operasi)',
                });
            };


            $(document).on('change', 'input[name="mpo_filter_kategori"]', function() {
                const currentVal = $('#mpo_kode_paket').val();
                refreshPaketSelectMpo(currentVal);
            });

            $(document).on('change input', '#mpo_jam_mulai, #mpo_jam_selesai', updateMpoDurasi);
        })(window, jQuery);
    </script>
@endpush
