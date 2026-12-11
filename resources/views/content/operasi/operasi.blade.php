@extends('index')

@section('contents')
    <div class="container-fluid px-2 py-2">
        <!-- Header Modul Kamar Operasi -->
        <div class="card border-0 shadow-sm rounded-3 mb-3 bg-white">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 bg-danger bg-opacity-10 text-danger p-2 d-flex align-items-center justify-content-center"
                            style="width: 44px; height: 44px;">
                            <i class="bi bi-heart-pulse-fill fs-4"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-0">KAMAR OPERASI (INSTALASI BEDAH SENTRAL)</h5>
                            <small class="text-muted" style="font-size: 11.5px;">Jadwal Operasi Pasien &amp; Pengisian Rekam
                                Medis Laporan Operasi</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-danger btn-sm px-3 fw-bold shadow-sm"
                            onclick="bukaModalBookingBaru()">
                            <i class="bi bi-calendar-plus-fill me-1"></i> + Tambah Jadwal Operasi
                        </button>
                    </div>
                </div>

                <!-- Counter Ringkasan Status -->
                <div class="row g-2 mt-2 pt-2 border-top">
                    <div class="col-md-3 col-6">
                        <div class="p-2 border rounded-2 bg-light d-flex justify-content-between align-items-center">
                            <span class="small text-muted fw-semibold" style="font-size: 11px;">Total Terjadwal</span>
                            <span class="badge bg-secondary fs-6" id="badgeTotalOperasi">0</span>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="p-2 border rounded-2 bg-light d-flex justify-content-between align-items-center">
                            <span class="small text-muted fw-semibold" style="font-size: 11px;">Menunggu Persiapan</span>
                            <span class="badge bg-warning text-dark fs-6" id="badgeMenungguOperasi">0</span>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="p-2 border rounded-2 bg-light d-flex justify-content-between align-items-center">
                            <span class="small text-muted fw-semibold" style="font-size: 11px;">Sedang Berlangsung</span>
                            <span class="badge bg-primary fs-6" id="badgeProsesOperasi">0</span>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="p-2 border rounded-2 bg-light d-flex justify-content-between align-items-center">
                            <span class="small text-muted fw-semibold" style="font-size: 11px;">Operasi Selesai</span>
                            <span class="badge bg-success fs-6" id="badgeSelesaiOperasi">0</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="card border-0 shadow-sm rounded-3 mb-3 bg-white">
            <div class="card-body p-2.5">
                <div class="row g-2 align-items-end">
                    <div class="col-md-3 col-12">
                        <label class="form-label text-muted small fw-bold mb-1" style="font-size: 10.5px;">PERIODE
                            TANGGAL</label>
                        <div class="input-group">
                            <input type="date" class="form-control form-control-sm" id="fil_tgl_awal"
                                value="{{ date('Y-m-d') }}">
                            <span class="input-group-text bg-light text-muted" style="font-size: 11px;">s.d</span>
                            <input type="date" class="form-control form-control-sm" id="fil_tgl_akhir"
                                value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="col-md-2 col-6">
                        <label class="form-label text-muted small fw-bold mb-1" style="font-size: 10.5px;">STATUS</label>
                        <select class="form-select form-select-sm" id="fil_status">
                            <option value="Semua">Semua Status</option>
                            <option value="Menunggu">Menunggu</option>
                            <option value="Proses Operasi">Proses Operasi</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>
                    <div class="col-md-3 col-6">
                        <label class="form-label text-muted small fw-bold mb-1" style="font-size: 10.5px;">DOKTER
                            OPERATOR</label>
                        <select class="form-select form-select-sm" id="fil_dokter">
                            <option value="">Semua Dokter Operator</option>
                            @foreach ($dokterList as $dok)
                                <option value="{{ $dok->kd_dokter }}">{{ $dok->nm_dokter }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 col-10">
                        <label class="form-label text-muted small fw-bold mb-1" style="font-size: 10.5px;">CARI PASIEN /
                            TINDAKAN</label>
                        <input type="text" class="form-control form-control-sm" id="fil_keyword"
                            placeholder="Nama Pasien / No. RM / No. Rawat...">
                    </div>
                    <div class="col-md-1 col-2">
                        <button type="button" class="btn btn-primary btn-sm w-100 fw-bold shadow-sm" id="btnCariJadwal"
                            style="height: 31px;">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Daftar Jadwal & Laporan Operasi -->
        <div class="card border-0 shadow-sm rounded-3 bg-white">
            <div class="card-body p-0">
                <div class="table-responsive" style="min-height: 350px;">
                    <table class="table table-hover align-middle mb-0" id="tabelJadwalOperasi" style="font-size: 11.5px;">
                        <thead class="table-light text-uppercase text-muted" style="font-size: 10.5px;">
                            <tr>
                                <th class="text-center" style="width: 90px;">Aksi</th>
                                <th style="width: 140px;">Waktu Operasi</th>
                                <th style="width: 220px;">Identitas Pasien</th>
                                <th>Tindakan Operasi</th>
                                <th style="width: 180px;">Dokter Operator</th>
                                <th class="text-center" style="width: 130px;">Status</th>
                                <th class="text-center" style="width: 120px;">Laporan OK</th>

                            </tr>
                        </thead>
                        <tbody id="tbodyJadwalOperasi">
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <div class="spinner-border spinner-border-sm text-danger me-1" role="status"></div>
                                    <span>Memuat data jadwal operasi...</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Sertakan Modal Booking, Laporan Operasi, CPPT (SOAP), Riwayat, Anestesi, Unit Intensif & Monitoring Transfusi Darah -->
    @include('content.operasi.partials.dropdown_aksi_operasi')
    @include('content.operasi.modal.modal_booking_operasi')
    @include('content.operasi.modal.modal_surgical_safety_checklist')
    @include('content.operasi.modal.modal_verifikasi_lokasi_praoperasi')
    @include('content.operasi.modal.modal_askep_perioperatif')
    @include('content.operasi.modal.modal_laporan_operasi')
    @include('content.ranap.modal.modal_soap')
    @include('content.ranap.modal.modal_grafik_harian')
    @include('content.ranap.modal.modal_riwayat')
    @include('content.ranap.modal.modal_asesmen_pra_anestesi')
    @include('content.ranap.modal.modal_laporan_tindakan_anestesi')
    @include('content.ranap.modal.modal_kriteria_masuk_icu')
    @include('content.ranap.modal.modal_kriteria_masuk_picu')
    @include('content.ranap.modal.modal_kriteria_masuk_nicu')
    @include('content.ranap.modal.modal_monitoring_transfusi_darah')
    @include('content.ranap.modal.modal_audit_log')
@endsection

@push('script')
    <script>
        // State aplikasi
        let timeoutSearchPasienBooking = null;
        window._jadwalOperasiList = [];

        $(document).ready(function() {
            loadDataJadwalOperasi();
            initModalBookingSelect2();

            // Event handler filter
            $('#btnCariJadwal').on('click', function() {
                loadDataJadwalOperasi();
            });

            $('#fil_tgl_awal, #fil_tgl_akhir, #fil_status, #fil_dokter').on('change', function() {
                loadDataJadwalOperasi();
            });

            $('#fil_keyword').on('keyup', function(e) {
                if (e.key === 'Enter') {
                    loadDataJadwalOperasi();
                }
            });

            $(document).on('change', '#booking_kode_paket', function() {
                if (window.OperasiPaketHelper) {
                    window.OperasiPaketHelper.loadAndRenderPreview($('#booking_paket_preview'), $(this).val());
                }
            });

            $(document).on('change', 'input[name="booking_filter_kategori"]', function() {
                const kat = $('input[name="booking_filter_kategori"]:checked').val() || 'Semua';
                const currentKode = $('#booking_kode_paket').val();
                if (window.OperasiPaketHelper) {
                    window.OperasiPaketHelper.populateSelect($('#booking_kode_paket'), {
                        kategoriFilter: kat,
                        selectedKode: currentKode,
                        dropdownParent: $('#modalBookingOperasi'),
                    });
                }
            });

            // Live search autocomplete pasien di modal booking
            $('#booking_cari_pasien').on('keyup', function() {
                const query = $(this).val().trim();
                clearTimeout(timeoutSearchPasienBooking);
                if (query.length < 2) {
                    $('#booking_dropdown_pasien').addClass('d-none').empty();
                    return;
                }

                timeoutSearchPasienBooking = setTimeout(function() {
                    $.get("{{ route('operasi.pasien.cari') }}", {
                        keyword: query
                    }).done(function(res) {
                        const data = res?.data || [];
                        const $drop = $('#booking_dropdown_pasien');
                        $drop.empty();

                        if (data.length === 0) {
                            $drop.append(
                                '<div class="list-group-item list-group-item-action text-muted p-2" style="font-size:11px;">Pasien tidak ditemukan.</div>'
                            );
                        } else {
                            data.forEach(function(item) {
                                const nmPasien = item.pasien?.nm_pasien || '-';
                                const noRm = item.no_rkm_medis || '-';
                                const noRawat = item.no_rawat || '-';
                                const kamar = item.kamar_inap && item.kamar_inap
                                    .length > 0 ? (item.kamar_inap[0]?.kamar
                                        ?.bangsal?.nm_bangsal || item.kamar_inap[0]
                                        ?.kd_kamar || '-') : (item.poliklinik
                                        ?.nm_poli || 'Ralan');

                                const a = $(`
                                            <a href="javascript:void(0)" class="list-group-item list-group-item-action p-2" style="font-size:11.5px;">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <strong class="text-dark">${nmPasien}</strong>
                                                    <span class="badge bg-light text-dark border font-monospace">${noRm}</span>
                                                </div>
                                                <div class="d-flex justify-content-between text-muted" style="font-size:10.5px;">
                                                    <span>No. Rawat: ${noRawat}</span>
                                                    <span>${kamar}</span>
                                                </div>
                                            </a>
                                        `);

                                a.on('click', function() {
                                    pilihPasienBooking(item, kamar);
                                });
                                $drop.append(a);
                            });
                        }
                        $drop.removeClass('d-none');
                    });
                }, 300);
            });

            // Simpan / Update Booking
            $('#btnSimpanBookingOperasi').on('click', function() {
                const isEdit = $('#booking_is_edit').val() === '1';
                const noRawat = $('#booking_no_rawat').val();
                const paket = $('#booking_kode_paket').val();
                const tanggal = $('#booking_tanggal').val();
                const jamMulai = $('#booking_jam_mulai').val();
                const jamSelesai = $('#booking_jam_selesai').val();
                const dokter = $('#booking_kd_dokter').val();
                const status = $('#booking_status').val();

                if (!noRawat) {
                    Swal.fire('Peringatan', 'Harap pilih pasien terlebih dahulu.', 'warning');
                    return;
                }
                if (!paket) {
                    Swal.fire('Peringatan', 'Harap pilih paket tindakan operasi.', 'warning');
                    return;
                }
                if (!dokter) {
                    Swal.fire('Peringatan', 'Harap pilih dokter operator.', 'warning');
                    return;
                }

                const url = isEdit ? "{{ route('operasi.booking.update') }}" : "{{ route('operasi.booking.simpan') }}";
                const payload = {
                    _token: "{{ csrf_token() }}",
                    no_rawat: noRawat,
                    kode_paket: paket,
                    tanggal: tanggal,
                    jam_mulai: jamMulai,
                    jam_selesai: jamSelesai,
                    kd_dokter: dokter,
                    status: status
                };
                if (isEdit) {
                    payload.orig_tanggal = $('#booking_orig_tanggal').val();
                    payload.orig_kode_paket = $('#booking_orig_kode_paket').val();
                    payload.orig_jam_mulai = $('#booking_orig_jam_mulai').val();
                }

                $.ajax({
                    url: url,
                    type: "POST",
                    data: payload,
                    beforeSend: function() {
                        Swal.fire({
                            title: isEdit ? 'Memperbarui Jadwal...' : 'Menyimpan Jadwal...',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(resp) {
                        Swal.fire('Berhasil!', resp.message ||
                            'Jadwal operasi berhasil disimpan.', 'success');
                        $('#modalBookingOperasi').modal('hide');
                        loadDataJadwalOperasi();
                    },
                    error: function(xhr) {
                        const msg = xhr.responseJSON?.message ||
                            'Gagal menyimpan jadwal operasi.';
                        Swal.fire('Gagal!', msg, 'error');
                    }
                });
            });
        });

        // Load data jadwal operasi via AJAX
        function loadDataJadwalOperasi() {
            const tglAwal = $('#fil_tgl_awal').val();
            const tglAkhir = $('#fil_tgl_akhir').val();
            const status = $('#fil_status').val();
            const kdDokter = $('#fil_dokter').val();
            const keyword = $('#fil_keyword').val();

            const $tbody = $('#tbodyJadwalOperasi');
            $tbody.html(`
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <div class="spinner-border spinner-border-sm text-danger me-1" role="status"></div>
                                <span>Memuat data jadwal operasi...</span>
                            </td>
                        </tr>
                    `);

            $.get("{{ route('operasi.jadwal') }}", {
                tgl_awal: tglAwal,
                tgl_akhir: tglAkhir,
                status: status,
                kd_dokter: kdDokter,
                keyword: keyword
            }).done(function(res) {
                const list = res?.data || [];
                window._jadwalOperasiList = list;
                $tbody.empty();

                let total = list.length;
                let countMenunggu = 0;
                let countProses = 0;
                let countSelesai = 0;

                if (list.length === 0) {
                    $tbody.html(`
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-2 d-block mb-1 text-secondary"></i>
                                        Tidak ada jadwal operasi pada periode dan filter yang dipilih.
                                    </td>
                                </tr>
                            `);
                } else {
                    list.forEach(function(item, idx) {
                        if (item.status === 'Menunggu') countMenunggu++;
                        else if (item.status === 'Proses Operasi') countProses++;
                        else if (item.status === 'Selesai') countSelesai++;

                        const reg = item.reg_periksa || {};
                        const pasien = reg.pasien || {};
                        const nmPasien = pasien.nm_pasien || '-';
                        const noRm = pasien.no_rkm_medis || '-';
                        const jk = pasien.jk === 'L' ? 'L' : (pasien.jk === 'P' ? 'P' : '-');
                        const kamar = reg.kamar_inap && reg.kamar_inap.length > 0 ?
                            (reg.kamar_inap[0]?.kamar?.bangsal?.nm_bangsal || reg.kamar_inap[0]?.kd_kamar ||
                                '-') :
                            (reg.poliklinik?.nm_poli || 'Ralan');

                        const tindakan = item.paket_operasi?.nm_perawatan || item.kode_paket || '-';
                        const estimasiTarif = Number(item.paket_detail?.total_tarif || 0);
                        const tarifText = typeof formatCurrency === 'function'
                            ? formatCurrency(estimasiTarif)
                            : ('Rp ' + estimasiTarif.toLocaleString('id-ID'));
                        const dokter = item.dokter?.nm_dokter || item.kd_dokter || '-';

                        // Status Badge & Dropdown Action
                        let statusBadge = '';
                        if (item.status === 'Menunggu') {
                            statusBadge =
                                `<span class="badge bg-warning-subtle text-warning-emphasis border border-warning px-2 py-1 rounded-pill"><i class="bi bi-hourglass-split me-1"></i>Menunggu</span>`;
                        } else if (item.status === 'Proses Operasi') {
                            statusBadge =
                                `<span class="badge bg-primary-subtle text-primary border border-primary px-2 py-1 rounded-pill"><i class="bi bi-gear-wide-connected me-1"></i>Proses OK</span>`;
                        } else {
                            statusBadge =
                                `<span class="badge bg-success-subtle text-success border border-success px-2 py-1 rounded-pill"><i class="bi bi-check-circle-fill me-1"></i>Selesai</span>`;
                        }

                        // Status Laporan Operasi
                        const hasLaporan = !!item.laporan_operasi;
                        const badgeLaporan = hasLaporan ?
                            `<span class="badge bg-success text-white py-1 px-1.5 rounded-pill" style="font-size: 10px;"><i class="bi bi-check-all me-0.5"></i>Terisi</span>` :
                            `<span class="badge bg-secondary-subtle text-muted border py-1 px-1.5 rounded-pill" style="font-size: 10px;"><i class="bi bi-dash-circle me-0.5"></i>Belum</span>`;

                        const safeNoRawat = (item.no_rawat || '').replace(/'/g, "\\'");
                        const safeNoRm = (noRm || '').replace(/'/g, "\\'");
                        const safeTanggal = (item.tanggal || '').replace(/'/g, "\\'");
                        const safeKodePaket = (item.kode_paket || '').replace(/'/g, "\\'");
                        const safeJamMulai = (item.jam_mulai || '').replace(/'/g, "\\'");

                        // Kategori unit intensif otomatis berdasarkan usia pasien (NICU 0-28 hr, PICU 29 hr-<17 th, ICU >=17 th)
                        let unitIntensifOp = null;
                        if (pasien.tgl_lahir && !String(pasien.tgl_lahir).startsWith('0000')) {
                            const pDob = String(pasien.tgl_lahir).slice(0, 10).split('-').map(Number);
                            if (pDob.length === 3 && pDob[0] > 1900) {
                                const dobDate = new Date(pDob[0], pDob[1] - 1, pDob[2]);
                                const nowD = new Date();
                                const todayD = new Date(nowD.getFullYear(), nowD.getMonth(), nowD
                                    .getDate());
                                const diffDaysOp = Math.max(0, Math.floor((todayD - dobDate) / 86400000));
                                if (diffDaysOp <= 28) {
                                    unitIntensifOp = 'NICU';
                                } else {
                                    let yrsOp = todayD.getFullYear() - dobDate.getFullYear();
                                    const mOp = todayD.getMonth() - dobDate.getMonth();
                                    if (mOp < 0 || (mOp === 0 && todayD.getDate() < dobDate.getDate()))
                                        yrsOp--;
                                    unitIntensifOp = yrsOp < 17 ? 'PICU' : 'ICU';
                                }
                            }
                        }
                        const opIcuOk = !unitIntensifOp || unitIntensifOp === 'ICU';
                        const opPicuOk = !unitIntensifOp || unitIntensifOp === 'PICU';
                        const opNicuOk = !unitIntensifOp || unitIntensifOp === 'NICU';

                        const tr = `
                                    <tr>
                                       <td class="text-center">
                                            ${window.OperasiDropdownMenu.buildButton(
                                                idx,
                                                safeNoRawat,
                                                window.OperasiDropdownMenu.buildMenu({
                                                    rowIndex: idx,
                                                    noRawat: safeNoRawat,
                                                    noRm: safeNoRm,
                                                    tanggal: safeTanggal,
                                                    kodePaket: safeKodePaket,
                                                    jamMulai: safeJamMulai,
                                                    hasLaporan: hasLaporan,
                                                    unitIntensif: unitIntensifOp,
                                                    opIcuOk: opIcuOk,
                                                    opPicuOk: opPicuOk,
                                                    opNicuOk: opNicuOk,
                                                })
                                            )}
                                        </td>
                                        <td>
                                            <strong class="d-block text-dark">${item.tanggal}</strong>
                                            <small class="text-muted"><i class="bi bi-clock me-0.5"></i>${item.jam_mulai} - ${item.jam_selesai}</small>
                                        </td>
                                        <td>
                                            <strong class="d-block text-primary">${nmPasien}</strong>
                                            <small class="text-muted" style="font-size: 11px;">
                                                RM: <b class="text-dark">${noRm}</b> (${jk}) &bull; <span class="badge bg-light text-dark border">${kamar}</span>
                                            </small>
                                        </td>
                                        <td>
                                            <strong class="text-dark">${tindakan}</strong>
                                            <div class="d-flex align-items-center gap-1 flex-wrap mt-0.5">
                                                <small class="text-muted font-monospace">${item.kode_paket}</small>
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size:10px;">
                                                    Est: ${tarifText}
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="fw-semibold text-dark">${dokter}</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button class="btn btn-sm p-0 border-0 shadow-none dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                    ${statusBadge}
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="font-size: 11.5px;">
                                                    <li><a class="dropdown-item py-1" href="javascript:void(0)" onclick="updateStatusOperasi('${safeNoRawat}', '${safeTanggal}', 'Menunggu', '${safeKodePaket}', '${safeJamMulai}')"><i class="bi bi-hourglass-split text-warning me-1"></i> Set Menunggu</a></li>
                                                    <li><a class="dropdown-item py-1" href="javascript:void(0)" onclick="updateStatusOperasi('${safeNoRawat}', '${safeTanggal}', 'Proses Operasi', '${safeKodePaket}', '${safeJamMulai}')"><i class="bi bi-gear-wide-connected text-primary me-1"></i> Set Proses OK</a></li>
                                                    <li><a class="dropdown-item py-1" href="javascript:void(0)" onclick="updateStatusOperasi('${safeNoRawat}', '${safeTanggal}', 'Selesai', '${safeKodePaket}', '${safeJamMulai}')"><i class="bi bi-check-circle text-success me-1"></i> Set Selesai</a></li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            ${badgeLaporan}
                                        </td>
                                        
                                    </tr>
                                `;
                        $tbody.append(tr);
                    });
                }

                $('#badgeTotalOperasi').text(total);
                $('#badgeMenungguOperasi').text(countMenunggu);
                $('#badgeProsesOperasi').text(countProses);
                $('#badgeSelesaiOperasi').text(countSelesai);
            });
        }

        function initModalBookingSelect2() {
            if ($.fn.select2 && $('#booking_kd_dokter').length) {
                if ($('#booking_kd_dokter').hasClass('select2-hidden-accessible')) {
                    $('#booking_kd_dokter').select2('destroy');
                }
                $('#booking_kd_dokter').select2({
                    width: '100%',
                    dropdownParent: $('#modalBookingOperasi'),
                    placeholder: '-- Pilih Dokter Operator --',
                });
            }
        }

        // Modal Booking Baru
        function bukaModalBookingBaru() {
            $('#formBookingOperasi')[0].reset();
            $('#booking_is_edit').val('0');
            $('#booking_orig_tanggal').val('');
            $('#booking_orig_kode_paket').val('');
            $('#booking_orig_jam_mulai').val('');
            $('#modalBookingOperasiLabel').text('TAMBAH JADWAL OPERASI');
            $('#btnSimpanBookingOperasi').html('<i class="bi bi-check2-circle me-1"></i> Simpan Jadwal Operasi');
            $('#btnBookingAuditLog').addClass('d-none');
            $('#booking_search_pasien_group').removeClass('d-none');
            $('#btnResetPasienBooking').removeClass('d-none');
            $('#bookingKatSemua').prop('checked', true);

            resetPilihanPasienBooking();
            initModalBookingSelect2();
            $('#booking_kd_dokter').val('').trigger('change');
            $('#booking_tanggal').val($('#fil_tgl_awal').val() || moment().format('YYYY-MM-DD'));
            $('#modalBookingOperasi').modal('show');

            if (window.OperasiPaketHelper) {
                window.OperasiPaketHelper.populateSelect($('#booking_kode_paket'), {
                    kategoriFilter: 'Semua',
                    selectedKode: '',
                    dropdownParent: $('#modalBookingOperasi'),
                }).then(function() {
                    window.OperasiPaketHelper.loadAndRenderPreview($('#booking_paket_preview'), '');
                });
            }
        }

        // Modal Edit Booking (dari tabel jadwal IBS)
        function bukaModalEditBooking(idx) {
            const item = (window._jadwalOperasiList || [])[idx];
            if (!item) return;

            const reg = item.reg_periksa || {};
            const pasien = reg.pasien || {};
            const kamar = reg.kamar_inap && reg.kamar_inap.length > 0 ?
                (reg.kamar_inap[0]?.kamar?.bangsal?.nm_bangsal || reg.kamar_inap[0]?.kd_kamar || '-') :
                (reg.poliklinik?.nm_poli || 'Ralan');

            $('#formBookingOperasi')[0].reset();
            $('#booking_is_edit').val('1');
            $('#booking_orig_tanggal').val(item.tanggal);
            $('#booking_orig_kode_paket').val(item.kode_paket);
            $('#booking_orig_jam_mulai').val(item.jam_mulai);
            $('#modalBookingOperasiLabel').text('EDIT JADWAL OPERASI');
            $('#btnSimpanBookingOperasi').html('<i class="bi bi-save2 me-1"></i> Simpan Perubahan Jadwal');
            $('#btnBookingAuditLog').removeClass('d-none');
            $('#booking_search_pasien_group').addClass('d-none');
            $('#btnResetPasienBooking').addClass('d-none');
            $('#bookingKatSemua').prop('checked', true);

            pilihPasienBooking({
                no_rawat: item.no_rawat,
                no_rkm_medis: reg.no_rkm_medis || pasien.no_rkm_medis,
                pasien: pasien,
                kd_dokter: item.kd_dokter,
            }, kamar);

            initModalBookingSelect2();
            $('#booking_tanggal').val(item.tanggal);
            $('#booking_jam_mulai').val(String(item.jam_mulai || '08:00').slice(0, 5));
            $('#booking_jam_selesai').val(String(item.jam_selesai || '10:00').slice(0, 5));
            $('#booking_status').val(item.status || 'Menunggu');
            $('#booking_kd_dokter').val(item.kd_dokter).trigger('change');
            $('#modalBookingOperasi').modal('show');

            if (window.OperasiPaketHelper) {
                window.OperasiPaketHelper.populateSelect($('#booking_kode_paket'), {
                    kategoriFilter: 'Semua',
                    selectedKode: item.kode_paket,
                    dropdownParent: $('#modalBookingOperasi'),
                }).then(function() {
                    window.OperasiPaketHelper.loadAndRenderPreview($('#booking_paket_preview'), item.kode_paket);
                });
            }
        }

        function bukaAuditBookingAktif() {
            const nr = $('#booking_no_rawat').val();
            if (!nr || typeof showAuditLog !== 'function') return;
            showAuditLog({
                table: 'booking_operasi',
                no_rawat: nr,
            }, {
                no_rawat: nr,
                title: 'Jadwal Operasi (booking_operasi)',
            });
        }

        function pilihPasienBooking(item, kamar) {
            $('#booking_no_rawat').val(item.no_rawat);
            $('#lblBookingNamaPasien').text(item.pasien?.nm_pasien || '-');
            $('#lblBookingNoRm').text(item.no_rkm_medis || '-');
            $('#lblBookingNoRawat').text(item.no_rawat);
            $('#lblBookingKamar').text(kamar);
            $('#booking_info_pasien_terpilih').removeClass('d-none');
            $('#booking_dropdown_pasien').addClass('d-none').empty();
            $('#booking_cari_pasien').val('');
            if ($('#booking_is_edit').val() !== '1' && item.kd_dokter && $(`#booking_kd_dokter option[value="${item.kd_dokter}"]`).length) {
                $('#booking_kd_dokter').val(item.kd_dokter).trigger('change');
            }
        }

        function resetPilihanPasienBooking() {
            $('#booking_no_rawat').val('');
            $('#booking_info_pasien_terpilih').addClass('d-none');
            $('#booking_cari_pasien').val('').focus();
        }

        // Update Status Cepat
        function updateStatusOperasi(noRawat, tanggal, status, kodePaket = '', jamMulai = '') {
            $.post("{{ route('operasi.booking.status') }}", {
                _token: "{{ csrf_token() }}",
                no_rawat: noRawat,
                tanggal: tanggal,
                kode_paket: kodePaket,
                jam_mulai: jamMulai,
                status: status
            }).done(function(res) {
                loadDataJadwalOperasi();
            }).fail(function(xhr) {
                Swal.fire('Gagal!', xhr.responseJSON?.message || 'Gagal mengubah status operasi.', 'error');
            });
        }

        // Hapus Booking
        function hapusBookingOperasi(noRawat, tanggal, kodePaket = '', jamMulai = '') {
            Swal.fire({
                title: 'Hapus Jadwal Operasi?',
                text: `Yakin ingin menghapus jadwal operasi pasien ${noRawat} pada ${tanggal}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('operasi.booking.hapus') }}",
                        type: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}",
                            no_rawat: noRawat,
                            tanggal: tanggal,
                            kode_paket: kodePaket,
                            jam_mulai: jamMulai,
                        },
                        success: function(res) {
                            Swal.fire('Terhapus!', res.message || 'Jadwal operasi berhasil dihapus.',
                                'success');
                            loadDataJadwalOperasi();
                        },
                        error: function(xhr) {
                            Swal.fire('Gagal!', xhr.responseJSON?.message ||
                                'Gagal menghapus jadwal operasi.', 'error');
                        }
                    });
                }
            });
        }
    </script>
@endpush
