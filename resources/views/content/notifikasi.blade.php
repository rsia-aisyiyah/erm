@inject('notification', 'App\Services\NotificationService')

@include('content.ranap.modal.modal_tabel_hasil_kritis')
@include('content.lab.modal_hasil_permintaan_lab')
@include('content.ranap.modal.modal_konfirmasi_transfusi_dpjp')
@include('content.ranap.modal.modal_verif_asesmen_medis_dokter')
@include('content.ranap.modal.modal_validasi_keluar_icu_dokter')

<div class="modal fade" id="modalNotifVerifLokasiPraop" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning text-dark py-2 px-3">
                <h6 class="modal-title fw-bold mb-0"><i class="bi bi-geo-alt-fill me-1"></i>Verifikasi Lokasi Pasien Praoperasi</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0" style="font-size: 12px;">
                        <thead class="table-light">
                            <tr>
                                <th>Pasien &amp; No. Rawat</th>
                                <th>Tanggal / Ruang</th>
                                <th>Peran Verifikasi</th>
                                <th class="text-center" style="width: 110px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyNotifVerifLokasiPraop">
                            <tr><td colspan="4" class="text-center py-3 text-muted">Memuat...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('script')
    <script>
        window.showModalNotifVerifLokasiPraop = function() {
            $('#modalNotifVerifLokasiPraop').modal('show');
            loadNotifVerifLokasiPraop();
        };

        window.loadNotifVerifLokasiPraop = function() {
            $.get("{{ route('operasi.verif-lokasi.notif') }}").done(function(res) {
                const list = res?.data || [];
                $('#textCountVerifLokasiPraop').text(list.length);
                if (list.length === 0) {
                    $('#alertVerifLokasiPraop').fadeOut();
                    $('#tbodyNotifVerifLokasiPraop').html('<tr><td colspan="4" class="text-center py-3 text-muted">Semua verifikasi telah selesai.</td></tr>');
                    return;
                }
                let html = '';
                list.forEach(function(item) {
                    const nm = item.reg_periksa?.pasien?.nm_pasien || '-';
                    html += `
                        <tr>
                            <td>
                                <strong class="d-block">${nm}</strong>
                                <small class="text-muted font-monospace">${item.no_rawat}</small>
                            </td>
                            <td>
                                <span class="d-block">${item.tanggal_asesmen || '-'}</span>
                                <small class="text-muted">${item.ruang || '-'}</small>
                            </td>
                            <td><span class="badge bg-warning-subtle text-warning-emphasis border border-warning">${item.peran_verifikasi || '-'}</span></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-success btn-sm fw-bold" onclick="verifLokasiDariNotif(${item.id})">
                                    <i class="bi bi-check2-circle me-1"></i>Verifikasi
                                </button>
                            </td>
                        </tr>
                    `;
                });
                $('#tbodyNotifVerifLokasiPraop').html(html);
            });
        };

        window.verifLokasiDariNotif = function(id) {
            $.post("{{ route('operasi.verif-lokasi.verifikasi') }}", {
                _token: "{{ csrf_token() }}",
                id: id
            }).done(function(resp) {
                Swal.fire({ icon: 'success', title: 'Terverifikasi', text: resp.message, timer: 1300, showConfirmButton: false });
                loadNotifVerifLokasiPraop();
            }).fail(function(xhr) {
                Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal memverifikasi.', 'error');
            });
        };
    </script>
@endpush

<div class="position-fixed top-0 end-0 pt-3 pe-3 pb-3"
    style="z-index: 1000; margin-top: 50px; max-width: 360px; width: 100%;">

    {{-- 1. Alert SBAR --}}
    @if($notification->getSbarCount() > 0)
        <div id="alertSbar"
            class="alert alert-warning alert-dismissible fade show shadow-sm border-start border-warning border-3 p-2 mb-2 w-100"
            role="alert"
            style="background-color: rgba(255, 243, 205, 0.85) !important; backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); font-size: 0.85rem;">

            <div class="d-flex align-items-center justify-content-between pe-4">
                <div class="d-flex align-items-center me-2">
                    <i class="bi bi-bell-fill text-warning me-2 fs-6"></i>
                    <div>
                        <span class="fw-bold">SBAR Baru!</span> Mohon verif segera.
                    </div>
                </div>

                <div>
                    <a href="{{ route('ranap.pemeriksaan-ranap.index', ['pemeriksaan' => 'sbar', 'dokter' => session()->get('pegawai')->nik]) }}"
                        class="btn btn-xs btn-warning fw-bold px-2 py-05 text-dark text-nowrap position-relative"
                        style="font-size: 0.75rem; padding-top: 2px; padding-bottom: 2px;">
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <span id="textCountSbar">{{ $notification->getSbarCount() }}</span>
                        </span>
                        Cek
                    </a>
                </div>
            </div>
            <button type="button" class="btn-close p-2" data-bs-dismiss="alert" aria-label="Close"
                style="font-size: 0.65rem; top: 7px;"></button>
        </div>
    @endif

    {{-- 2. Alert Hasil Kritis --}}
    @if($notification->getHasilKritisCount() > 0)
        <div id="alertHasilKritis"
            class="alert alert-danger alert-dismissible fade show shadow-sm border-start border-danger border-2 p-2 mb-2 w-100"
            role="alert"
            style="background-color: rgba(255, 205, 210, 0.75) !important; backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); font-size: 0.85rem;">

            <div class="d-flex align-items-center justify-content-between pe-4">
                <div class="d-flex align-items-center me-2">
                    <i class="bi bi-exclamation-triangle-fill text-danger me-2 fs-6"></i>
                    <div>
                        <span class="fw-bold">Hasil Kritis!</span> Silahkan cek segera.
                    </div>
                </div>

                <div>
                    <button class="btn btn-sm btn-danger fw-bold px-2 py-05 text-white text-nowrap position-relative"
                        onclick="showTabelHasilKritis()">
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <span id="textCountHasilKritis">{{ $notification->getHasilKritisCount() }}</span>
                        </span>
                        Cek
                    </button>
                </div>
            </div>
            <button type="button" class="btn-close p-2" data-bs-dismiss="alert" aria-label="Close"
                style="font-size: 0.65rem; top: 7px;"></button>
        </div>
    @endif

    {{-- 3. Alert Monitoring Transfusi Darah (Konfirmasi DPJP) --}}
    @if($notification->getTransfusiDarahCount() > 0)
        <div id="alertTransfusiDpjp"
            class="alert alert-danger alert-dismissible fade show shadow-sm border-start border-danger border-3 p-2 mb-2 w-100"
            role="alert"
            style="background-color: rgba(254, 226, 226, 0.88) !important; backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); font-size: 0.85rem;">

            <div class="d-flex align-items-center justify-content-between pe-4">
                <div class="d-flex align-items-center me-2">
                    <i class="bi bi-droplet-half text-danger me-2 fs-6"></i>
                    <div>
                        <span class="fw-bold">Transfusi Darah!</span> Mohon konfirmasi DPJP.
                    </div>
                </div>

                <div>
                    <button type="button" class="btn btn-sm btn-danger fw-bold px-2 py-05 text-white text-nowrap position-relative"
                        onclick="showModalKonfirmasiTransfusiDpjp()">
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark">
                            <span id="textCountTransfusiDpjp">{{ $notification->getTransfusiDarahCount() }}</span>
                        </span>
                        Cek
                    </button>
                </div>
            </div>
            <button type="button" class="btn-close p-2" data-bs-dismiss="alert" aria-label="Close"
                style="font-size: 0.65rem; top: 7px;"></button>
        </div>
    @endif

    {{-- 4. Alert Verifikasi Asesmen Medis (UGD, Anak, Ibu/Kandungan) --}}
    @if($notification->getAsesmenMedisUnverifiedCount() > 0)
        <div id="alertVerifAsesmenMedis"
            class="alert alert-primary alert-dismissible fade show shadow-sm border-start border-primary border-3 p-2 mb-2 w-100"
            role="alert"
            style="background-color: rgba(219, 234, 254, 0.90) !important; backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); font-size: 0.85rem;">

            <div class="d-flex align-items-center justify-content-between pe-4">
                <div class="d-flex align-items-center me-2">
                    <i class="bi bi-file-earmark-check-fill text-primary me-2 fs-6"></i>
                    <div class="text-dark">
                        <span class="fw-bold">Asesmen Belum Verif!</span> Mohon TTD/verif dokter.
                    </div>
                </div>

                <div>
                    <button type="button" class="btn btn-sm btn-primary fw-bold px-2 py-05 text-white text-nowrap position-relative"
                        onclick="showModalVerifAsesmenMedis()">
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <span id="textCountVerifAsmed">{{ $notification->getAsesmenMedisUnverifiedCount() }}</span>
                        </span>
                        Cek
                    </button>
                </div>
            </div>
            <button type="button" class="btn-close p-2" data-bs-dismiss="alert" aria-label="Close"
                style="font-size: 0.65rem; top: 7px;"></button>
        </div>
    @endif

    {{-- 4b. Alert Validasi Checklist Pasien Keluar ICU / PICU / NICU (RM 4Q1 / 4Q2 / 4Q3) --}}
    @if($notification->getKriteriaKeluarIntensifCount() > 0)
        <div id="alertValidasiKeluarIcu"
            class="alert alert-success alert-dismissible fade show shadow-sm border-start border-success border-3 p-2 mb-2 w-100"
            role="alert"
            style="background-color: rgba(209, 250, 229, 0.92) !important; backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); font-size: 0.85rem;">

            <div class="d-flex align-items-center justify-content-between pe-4">
                <div class="d-flex align-items-center me-2">
                    <i class="bi bi-box-arrow-right text-success me-2 fs-6"></i>
                    <div class="text-dark">
                        <span class="fw-bold">Keluar ICU / PICU / NICU!</span> Mohon validasi dokter.
                    </div>
                </div>

                <div>
                    <button type="button" class="btn btn-sm btn-success fw-bold px-2 py-05 text-white text-nowrap position-relative"
                        onclick="showModalNotifikasiKeluarIcu()">
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <span id="textCountValidasiKeluarIcu">{{ $notification->getKriteriaKeluarIntensifCount() }}</span>
                        </span>
                        Cek
                    </button>
                </div>
            </div>
            <button type="button" class="btn-close p-2" data-bs-dismiss="alert" aria-label="Close"
                style="font-size: 0.65rem; top: 7px;"></button>
        </div>
    @endif

    {{-- 4b. Alert Verifikasi Lokasi Praoperasi (DPJP Operator & DPJP Anestesi) --}}
    @if ($notification->getVerifLokasiPraopCount() > 0)
        <div id="alertVerifLokasiPraop"
            class="alert alert-warning alert-dismissible fade show shadow-sm border-start border-warning border-3 p-2 mb-2 w-100"
            role="alert"
            style="background-color: rgba(254, 243, 199, 0.94) !important; backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); font-size: 0.85rem;">
            <div class="d-flex align-items-center justify-content-between pe-4">
                <div class="d-flex align-items-center me-2">
                    <i class="bi bi-geo-alt-fill text-warning me-2 fs-6"></i>
                    <div class="text-dark">
                        <span class="fw-bold">Verifikasi Lokasi Praoperasi!</span> Mohon verifikasi penandaan lokasi.
                    </div>
                </div>
                <div>
                    <button type="button" class="btn btn-sm btn-warning fw-bold px-2 py-1 text-dark text-nowrap position-relative"
                        onclick="showModalNotifVerifLokasiPraop()">
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <span id="textCountVerifLokasiPraop">{{ $notification->getVerifLokasiPraopCount() }}</span>
                        </span>
                        Cek
                    </button>
                </div>
            </div>
            <button type="button" class="btn-close p-2" data-bs-dismiss="alert" aria-label="Close"
                style="font-size: 0.65rem; top: 7px;"></button>
        </div>
    @endif

    {{-- 5. Alert Hasil Lab Baru --}}
    {{-- @if($notification->getPermintaanLabDoesntHaveSaran() > 0)
    <div id="alertPermintaanLab"
        class="alert alert-info alert-dismissible fade show shadow-sm border-start border-info border-2 p-2 mb-2 w-100"
        role="alert"
        style="background-color: rgba(205, 249, 255, 0.75) !important; backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); font-size: 0.85rem;">

        <div class="d-flex align-items-center justify-content-between pe-4">
            <div class="d-flex align-items-center me-2">
                <i class="bi bi-info-circle-fill text-info me-2 fs-6"></i>
                <div class="text-dark">
                    <span class="fw-bold">Hasil Lab Baru!</span> Silahkan cek segera.
                </div>
            </div>

            <div>
                <button class="btn btn-sm btn-info fw-bold px-2 py-05 text-white text-nowrap position-relative"
                    onclick="showHasilPermintaanLab()">
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <span id="textCountPermintaanLab">{{ $notification->getPermintaanLabDoesntHaveSaran() }}</span>
                    </span>
                    Cek
                </button>
            </div>
        </div>
        <button type="button" class="btn-close p-2" data-bs-dismiss="alert" aria-label="Close"
            style="font-size: 0.65rem; top: 7px;"></button>
    </div>
    @endif --}}

</div>