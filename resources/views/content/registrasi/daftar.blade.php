@extends('index')

@section('contents')
    <!-- Statistik Pendaftaran di Luar Card Registrasi -->
    <div class="row g-2 mb-3" id="daftarStatsRow">
        @foreach ([
            ['key' => 'total', 'label' => 'Total Registrasi', 'icon' => 'bi-people-fill', 'color' => '#2563eb', 'bg' => '#eff6ff', 'border' => '#bfdbfe', 'valId' => 'statDaftarTotal', 'deltaId' => 'deltaDaftarTotal'],
            ['key' => 'selesai', 'label' => 'Selesai', 'icon' => 'bi-check-circle-fill', 'color' => '#16a34a', 'bg' => '#f0fdf4', 'border' => '#bbf7d0', 'valId' => 'statDaftarSelesai', 'deltaId' => 'deltaDaftarSelesai'],
            ['key' => 'belum', 'label' => 'Belum / Proses', 'icon' => 'bi-hourglass-split', 'color' => '#d97706', 'bg' => '#fffbeb', 'border' => '#fde68a', 'valId' => 'statDaftarBelum', 'deltaId' => 'deltaDaftarBelum'],
            ['key' => 'pulang', 'label' => 'Pulang', 'icon' => 'bi-box-arrow-right', 'color' => '#0284c7', 'bg' => '#f0f9ff', 'border' => '#bae6fd', 'valId' => 'statDaftarPulang', 'deltaId' => 'deltaDaftarPulang'],
            ['key' => 'batal', 'label' => 'Batal', 'icon' => 'bi-x-circle-fill', 'color' => '#dc2626', 'bg' => '#fef2f2', 'border' => '#fecaca', 'valId' => 'statDaftarBatal', 'deltaId' => 'deltaDaftarBatal'],
        ] as $stCard)
            <div class="col-6 col-md-4 col-lg">
                <div class="p-3 rounded-3 shadow-sm h-100" style="background: {{ $stCard['bg'] }}; border: 1px solid {{ $stCard['border'] }};">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="small fw-bold" style="color: {{ $stCard['color'] }};">{{ $stCard['label'] }}</span>
                        <i class="bi {{ $stCard['icon'] }} fs-5" style="color: {{ $stCard['color'] }};"></i>
                    </div>
                    <div class="d-flex align-items-baseline justify-content-between gap-2">
                        <span class="fs-4 fw-bold text-dark" id="{{ $stCard['valId'] }}">0</span>
                        <span class="badge bg-white border text-muted" id="{{ $stCard['deltaId'] }}" style="font-size: 10.5px;">0%</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row gy-2">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header text-bg-primary">
                    Registrasi Pasien Hari ini
                </div>
                <div class="card-body">
                    <div class="row g-2 mb-3" id="filterTbRegistrasi">

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Periode Tanggal</label>
                            <div class="input-group input-group-sm">
                                <input type="date" class="form-control" id="tgl_awal" value="{{ date('Y-m-d') }}">
                                <span class="input-group-text">s.d</span>
                                <input type="date" class="form-control" id="tgl_akhir" value="{{ date('Y-m-d') }}">
                            </div>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Status</label>
                            <select class="form-select form-select-sm" id="fil_status">
                                <option value="Semua">Semua Status</option>
                                <option value="Selesai">Selesai</option>
                                <option value="Belum">Belum</option>
                                <option value="Pulang">Pulang</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Jenis Rawat</label>
                            <select class="form-select form-select-sm" id="fil_status_lanjut">
                                <option value="Semua">Ralan &amp; Ranap</option>
                                <option value="Ralan">Rawat Jalan</option>
                                <option value="Ranap">Rawat Inap</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Poliklinik</label>
                            <select class="form-select form-select-sm select2" id="kd_poli">
                                <option value="">Semua Poli</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Dokter</label>
                            <select class="form-select form-select-sm select2" id="kd_dokter">
                                <option value="">Semua Dokter</option>
                            </select>
                        </div>

                        <div class="col-md-1 d-flex align-items-end">
                            <button class="btn btn-primary btn-sm w-100" id="btnFilter">
                                Cari
                            </button>
                        </div>

                    </div>
                    <table class="table table-striped table-responsive text-sm table-sm" id="tb_daftar_pasien" width="100%">

                    </table>

                </div>
            </div>

        </div>
    </div>
    <div class="modal fade" id="modalGeneralConsent" tabindex="-1" aria-labelledby="modalGeneralConsentLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content shadow">

                <div class="modal-header">
                    <h5 class="modal-title" id="modalGeneralConsentLabel">
                        <i class="bi bi-pen me-2"></i> Tanda Tangan Persetujuan
                    </h5>
                    <!-- Tambahkan fungsi klik manual sebagai cadangan -->
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>

                <div class="modal-body">
                    <form action="" id="formInfoAdministrasiPasien" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <label class="form-label">No. Rawat</label>
                                <x-input type="text" id="no_rawat" readonly />
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Nama Pasien</label>
                                <x-input-group>
                                    <x-input id="tgl_lahir" name="no_rkm_medis" readonly></x-input>
                                    <x-input id="umurdaftar" name="nm_pasien" readonly class="w-50"></x-input>
                                </x-input-group>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Tgl. Lahir/Umur</label>
                                <x-input-group>
                                    <x-input id="tgl_lahir" name="tgl_lahir" readonly></x-input>
                                    <x-input id="umurdaftar" name="umurdaftar" readonly class="w-25"></x-input>
                                </x-input-group>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Penanggung Jawab</label>
                                <x-input-group>
                                    <x-input id="hubunganpj" name="hubunganpj"></x-input>
                                    <x-input id="p_jawab" name="p_jawab" readonly class="w-50" readonly></x-input>
                                </x-input-group>
                            </div>
                        </div>
                    </form>
                    <ul class="nav nav-tabs" id="tabAdministrasiPendaftaran">
                        <li class="nav-item">
                            <a href="#umum" class="nav-link active" data-bs-toggle="tab">Persetujuan Umum</a>
                        </li>
                        <li class="nav-item">
                            <a href="#pembiayaan" class="nav-link" data-bs-toggle="tab">Persetujuan Pembiayaan</a>
                        </li>
                        <li class="nav-item">
                            <a href="#dokter" class="nav-link" data-bs-toggle="tab">Dokter</a>
                        </li>
                        <li class="nav-item">
                            <a href="#kamar" class="nav-link" data-bs-toggle="tab">Kamar</a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="umum">
                            @include('content.registrasi.persetujuan_umum')
                        </div>
                        <div class="tab-pane fade" id="pembiayaan">
                            @include('content.registrasi.persetujuan_pembiayaan')
                        </div>
                        <div class="tab-pane fade" id="dokter">
                            <div class="row row-cols-1 row-cols-md-2 g-4 dokter mt-4">
                            </div>
                        </div>
                        <div class="tab-pane fade" id="kamar">
                            @include('content.registrasi.kamar')
                        </div>
                    </div>



                </div>

                <div class="modal-footer justify-content-between">

                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                        Tutup
                    </button>

                    <div class="d-flex gap-2">

                        <button type="button" id="btnCapture" class="btn btn-primary btn-sm">
                            <i class="bi bi-pencil-square me-1"></i>
                            Ambil Tanda Tangan
                        </button>

                    </div>

                </div>

            </div>
        </div>
    </div>
    <div class="modal fade" id="modalSignature" tabindex="-1" aria-labelledby="modalSignatureLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content shadow">

                <div class="modal-header">
                    <h5 class="modal-title" id="modalSignatureLabel">
                        <i class="bi bi-pen me-2"></i>
                        Tanda Tangan Digital
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>

                <div class="modal-body">
                    <div class="row">

                        <!-- Preview -->
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Preview Tanda Tangan
                            </label>

                            <div id="imageBox"
                                class="border rounded bg-light d-flex justify-content-center align-items-center"
                                style="height:220px;">

                                <img class="img-fluid previewSignature d-none" style="max-height:200px;"
                                    alt="Preview Tanda Tangan" src="">

                                {{-- <img class="img-fluid previewSignature" style="max-height:200px;"
                                    alt="Preview Tanda Tangan"
                                    src="data:image/png;base64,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">
                                --}}



                                <span class="placeholderSignature text-muted d-none">
                                    Belum ada tanda tangan
                                </span>

                            </div>

                        </div>

                        <!-- Informasi -->
                        <div class="col-md-6">

                            <div class="card border-0 bg-light">

                                <div class="card-body">

                                    <h6 class="card-title">
                                        Informasi
                                    </h6>

                                    <table class="table table-sm mb-0">

                                        <tr>
                                            <th width="40%">No. Rekam Medis</th>
                                            <td class="lblNoRkmMedis">12345</td>
                                        </tr>
                                        <tr>
                                            <th width="40%">No. Rawat</th>
                                            <td class="lblNoRawat">12345</td>
                                        </tr>
                                        <tr>
                                            <th width="40%">Penanda Tangan</th>
                                            <td class="lblSigner">Nama Pasien</td>
                                        </tr>

                                        <tr>
                                            <th>Keperluan</th>
                                            <td class="lblReason">

                                            </td>
                                        </tr>

                                    </table>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- <input type="hidden" class="signature_base64"
                        value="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">
                    --}}

                    <input type="hidden" class="signature_base64" value="">
                    <input type="hidden" class="reference_id" id="reference_id" value="12345">
                    <input type="hidden" class="signed_at" value="{{ now() }}">
                    <input type="hidden" class="signatory_first" value="Nama Pasien">
                    <input type="hidden" class="reason" value="Persetujuan Tindakan">
                </div>
                <div class="modal-footer">

                    <button type="button" id="btnSaveSignature" class="btn btn-success btn-sm">
                        <i class="bi bi-check-circle me-1"></i>
                        Simpan
                    </button>
                    <button type="button" id="btnCaptureSignature" class="btn btn-warning btn-sm"
                        onclick="captureSignature()">
                        <i class="bi bi-pen me-1"></i>
                        Capture
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal"
                        aria-label="Close">
                        Tutup
                    </button>


                </div>
            </div>
        </div>
    </div>
    @include('content.poliklinik.modal.modal_pemeriksaan')
    @include('content.poliklinik.modal.modal_catatan')
    @include('content.ranap.modal.modal_list_diagnosa')
    @include('content.ranap.modal.modal_riwayat')
    @include('content.ranap.modal.modal_penunjang')
    @include('content.ranap.modal.modal_audit_log')
@endsection


@push('script')
    <script>
        // ==========================================================
        // GLOBAL
        // ==========================================================
        let wgssSignatureSDK = null;
        let sigCtl = null;
        let dynCapt = null;
        let sigObj = null;

        // ==========================================================
        // INIT
        // ==========================================================
        window.onload = function() {

            wgssSignatureSDK = new WacomGSS_SignatureSDK(function() {

                if (!wgssSignatureSDK.running) {
                    alert("Service SigCaptX tidak berjalan.");
                    return;
                }

                console.log("Connected to SigCaptX Service");

                initSigCtl();

            }, 8000);

        };

        // ==========================================================
        // MEMBUAT SigCtl
        // ==========================================================
        function initSigCtl() {

            sigCtl = new wgssSignatureSDK.SigCtl(function(sigCtlV, status) {

                if (status !== wgssSignatureSDK.ResponseStatus.OK) {
                    console.error("SigCtl gagal dibuat", status);
                    return;
                }

                sigCtl = sigCtlV;

                console.log("SigCtl OK");

                sigCtl.PutLicence(
                    "eyJhbGciOiJSUzUxMiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiI3YmM5Y2IxYWIxMGE0NmUxODI2N2E5MTJkYTA2ZTI3NiIsImV4cCI6MjE0NzQ4MzY0NywiaWF0IjoxNTYwOTUwMjcyLCJyaWdodHMiOlsiU0lHX1NES19DT1JFIiwiU0lHQ0FQVFhfQUNDRVNTIl0sImRldmljZXMiOlsiV0FDT01fQU5ZIl0sInR5cGUiOiJwcm9kIiwibGljX25hbWUiOiJTaWduYXR1cmUgU0RLIiwid2Fjb21faWQiOiI3YmM5Y2IxYWIxMGE0NmUxODI2N2E5MTJkYTA2ZTI3NiIsImxpY191aWQiOiJiODUyM2ViYi0xOGI3LTQ3OGEtYTlkZS04NDlmZTIyNmIwMDIiLCJhcHBzX3dpbmRvd3MiOltdLCJhcHBzX2lvcyI6W10sImFwcHNfYW5kcm9pZCI6W10sIm1hY2hpbmVfaWRzIjpbXX0.ONy3iYQ7lC6rQhou7rz4iJT_OJ20087gWz7GtCgYX3uNtKjmnEaNuP3QkjgxOK_vgOrTdwzD-nm-ysiTDs2GcPlOdUPErSp_bcX8kFBZVmGLyJtmeInAW6HuSp2-57ngoGFivTH_l1kkQ1KMvzDKHJbRglsPpd4nVHhx9WkvqczXyogldygvl0LRidyPOsS5H2GYmaPiyIp9In6meqeNQ1n9zkxSHo7B11mp_WXJXl0k1pek7py8XYCedCNW5qnLi4UCNlfTd6Mk9qz31arsiWsesPeR9PN121LBJtiPi023yQU8mgb9piw_a-ccciviJuNsEuRDN3sGnqONG3dMSA",
                    function(sigCtlV, status) {

                        if (status !== wgssSignatureSDK.ResponseStatus.OK) {
                            console.error("Licence gagal", status);
                            return;
                        }

                        console.log("Licence OK");

                        initDynamicCapture();

                    });

            });

        }

        // ==========================================================
        // MEMBUAT DynamicCapture
        // ==========================================================
        function initDynamicCapture() {

            dynCapt = new wgssSignatureSDK.DynamicCapture(function(dynCaptV, status) {

                if (status !== wgssSignatureSDK.ResponseStatus.OK) {
                    console.error("DynamicCapture gagal dibuat", status);
                    return;
                }

                console.log("DynamicCapture OK");

                dynCapt = dynCaptV;

                sigCtl.GetSignature(function(sigCtlV, sigObjV, status) {

                    if (status !== wgssSignatureSDK.ResponseStatus.OK) {
                        console.error("GetSignature gagal", status);
                        return;
                    }

                    sigObj = sigObjV;

                    console.log("SigObj siap");

                });

            });

        }

        function captureSignature() {
            if (!wgssSignatureSDK || !wgssSignatureSDK.running) {
                alert("Service SigCaptX belum berjalan.");
                return;
            }
            if (!sigCtl || !dynCapt) {
                alert("Wacom belum diinisialisasi sepenuhnya.");
                return;
            }

            const nama = $('.lblSigner').text() || "Pasien";
            const alasan = "Harap tanda tangan";
            console.log("Memulai Capture...");

            dynCapt.Capture(
                sigCtl, nama, alasan, null, null,
                function(dynCaptV, sigObjV, status) {
                    console.log("Capture callback :", status);
                    if (status === wgssSignatureSDK.DynamicCaptureResult.DynCaptOK) {
                        const flags = wgssSignatureSDK.RBFlags.RenderOutputBase64 |
                            wgssSignatureSDK.RBFlags.RenderBackgroundTransparent |
                            wgssSignatureSDK.RBFlags.RenderColor32BPP |
                            wgssSignatureSDK.RBFlags.RenderColorAntiAlias;

                        sigObjV.RenderBitmap(
                            "png", 400, 180, 0.6, 0x00000000, 0x00FFFFFF, flags, 0, 0,
                            function(sigObj, bmpObj, renderStatus) {
                                if (renderStatus === wgssSignatureSDK.ResponseStatus.OK) {
                                    $(".signature_base64").val(bmpObj);
                                    $(".previewSignature").attr("src", "data:image/png;base64," + bmpObj).removeClass('d-none');
                                    $(".placeholderSignature").addClass("d-none");
                                } else {
                                    alert("Render Bitmap gagal.");
                                }
                            }
                        );
                    } else if (status === wgssSignatureSDK.DynamicCaptureResult.DynCaptCancel) {
                        console.log('Tanda Tangan Dibatalkan');
                    } else {
                        alert("Capture gagal. Status = " + status);
                    }
                }
            );

        }

        function invertImageBase64(base64String, callback) {

            const img = new Image();

            img.onload = function() {

                const canvas = document.createElement("canvas");
                const ctx = canvas.getContext("2d");

                canvas.width = img.width;
                canvas.height = img.height;

                ctx.drawImage(img, 0, 0);

                const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                const data = imageData.data;

                for (let i = 0; i < data.length; i += 4) {

                    const r = data[i];
                    const g = data[i + 1];
                    const b = data[i + 2];

                    // luminance
                    const gray = (r + g + b) / 3;

                    // Putih -> transparan
                    // Hitam -> opaque
                    const alpha = 255 - gray;

                    data[i] = 0; // Hitam
                    data[i + 1] = 0;
                    data[i + 2] = 0;
                    data[i + 3] = alpha;

                }

                ctx.putImageData(imageData, 0, 0);

                callback(canvas.toDataURL("image/png"));

            };

            img.src = base64String;

        }
    </script>
    <script>
        let tbPasien;

        // let wgssSignatureSDK = null;
        // let sigCtl = null;
        // let dynCapt = null;

        const tabPersetujuanUmum = $('a[href="#umum"]');


        $(document).ready(function() {

            tbDaftarPasien();

            $('#btnFilter').click(function() {
                tbPasien.ajax.reload();
            });

            $('#tgl_registrasi,#kd_poli,#kd_dokter').change(function() {
                localStorage.setItem('tgl_registrasi', $('#tgl_registrasi').val());
            });

            $('#tgl_registrasi').val(localStorage.getItem('tgl_registrasi'));

        });

        $('#modalGeneralConsent').on('hidden.bs.modal', function() {
            $('#formInfoAdministrasiPasien')[0].reset();
            $('#tabAdministrasiPendaftaran a[href="#umum"]').tab('show'); // Kembalikan ke tab awal
            $('#pdfFrame').attr('src', '');

            // Tampilkan kembali tombol proses (kondisi awal)
            $('.previewPersetujuanUmum').removeClass('d-none');
            $('.documentPersetujuanUmum').addClass('d-none');
            tbPasien.ajax.reload(null, false);
        });

        $('#btnFilter').click(function() {
            tbPasien.ajax.reload();
        });

        function resetSignatureState() {
            $('.signature_base64').val('');
            $('.previewSignature').attr('src', '').addClass('d-none');
            $('.placeholderSignature').removeClass('d-none');
        }

        // 2. Reset state otomatis setiap kali modal ditutup
        $('#modalSignature').on('hidden.bs.modal', function() {
            resetSignatureState();
        });


        $('#btnCapture').off('click').on('click', function() {
            $('#modalSignature').modal('show');
            let tabActive = $('#tabAdministrasiPendaftaran').find('.nav-link.active');
            $('.lblReason').text(tabActive.text());

            captureSignature();
        });

        // 6. Perbaikan bagian Simpan Data
        $('#btnSaveSignature').off('click').on('click', function() {
            const no_rawat = $('#formInfoAdministrasiPasien').find('#no_rawat').val();
            const signatureBase64 = $(".signature_base64").val();
            const signedAt = $('#signed_at').val();

            if (!signatureBase64) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian',
                    text: 'Tanda tangan belum diambil.'
                });
                return;
            }

            Swal.fire({
                title: 'Menyimpan...',
                html: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                    url: "{{ route('persetujuan-umum.save') }}",
                    method: "POST",
                    data: {
                        signature: signatureBase64,
                        no_rawat: no_rawat,
                        signed_at: signedAt,
                    }
                })
                .done(function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.message
                    });

                    $('.previewPersetujuanUmum').addClass('d-none');
                    // Reload atau update src iframe agar file baru muncul
                    updateViewPersetujuan(no_rawat);
                    // Hapus kode .empty() yang merusak DOM
                    $('#modalSignature').modal('hide');
                    // $('#modalGeneralConsent').modal('hide');

                    // Cukup reload datatable, tidak perlu di-destroy lalu dirender ulang dari 0
                    $('#tb_daftar_pasien').DataTable().ajax.reload(null, false);
                })
                .fail(function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: xhr.responseJSON?.message ?? 'Terjadi kesalahan.'
                    });
                });
        });

        // Auto-focus ke input pencarian Select2 saat dibuka
        $(document).on('select2:open', function() {
            setTimeout(function() {
                const el = document.querySelector('.select2-container--open .select2-search__field');
                if (el) el.focus();
            }, 10);
        });

        function saveDaftarFiltersToStorage() {
            localStorage.setItem('daftar_tgl_awal', $('#tgl_awal').val() || '');
            localStorage.setItem('daftar_tgl_akhir', $('#tgl_akhir').val() || '');
            localStorage.setItem('daftar_status', $('#fil_status').val() || 'Semua');
            localStorage.setItem('daftar_status_lanjut', $('#fil_status_lanjut').val() || 'Semua');
            localStorage.setItem('daftar_kd_poli', $('#kd_poli').val() || '');
            localStorage.setItem('daftar_kd_dokter', $('#kd_dokter').val() || '');
        }

        function restoreDaftarFiltersFromStorage() {
            const tAwal = localStorage.getItem('daftar_tgl_awal');
            const tAkhir = localStorage.getItem('daftar_tgl_akhir');
            const st = localStorage.getItem('daftar_status');
            const stl = localStorage.getItem('daftar_status_lanjut');
            const poli = localStorage.getItem('daftar_kd_poli');
            const dok = localStorage.getItem('daftar_kd_dokter');
            if (tAwal) $('#tgl_awal').val(tAwal);
            if (tAkhir) $('#tgl_akhir').val(tAkhir);
            if (st) $('#fil_status').val(st);
            if (stl) $('#fil_status_lanjut').val(stl);
            if (poli && $(`#kd_poli option[value="${poli}"]`).length) $('#kd_poli').val(poli).trigger('change.select2');
            if (dok && $(`#kd_dokter option[value="${dok}"]`).length) $('#kd_dokter').val(dok).trigger('change.select2');
        }

        $(document).ready(function() {
            restoreDaftarFiltersFromStorage();
            $('#tgl_awal, #tgl_akhir, #fil_status, #fil_status_lanjut, #kd_poli, #kd_dokter').on('change', function() {
                saveDaftarFiltersToStorage();
                if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tb_daftar_pasien')) {
                    $('#tb_daftar_pasien').DataTable().ajax.reload();
                }
            });
            $('#btnFilter').on('click', function() {
                saveDaftarFiltersToStorage();
            });
            function renderDeltaBadge(elId, delta) {
                const diff = Number(delta?.diff || 0);
                const pct = Number(delta?.pct || 0);
                const $el = $('#' + elId);
                if (diff > 0) {
                    $el.removeClass('text-muted text-danger').addClass('text-success border-success-subtle')
                        .html(`<i class="bi bi-arrow-up-short"></i>+${diff} (${pct}%)`);
                } else if (diff < 0) {
                    $el.removeClass('text-muted text-success').addClass('text-danger border-danger-subtle')
                        .html(`<i class="bi bi-arrow-down-short"></i>${diff} (${pct}%)`);
                } else {
                    $el.removeClass('text-success text-danger').addClass('text-muted')
                        .html(`<i class="bi bi-dash"></i>0 (0%)`);
                }
            }

            $('#tb_daftar_pasien').on('xhr.dt', function(e, settings, json) {
                const s = json?.stats || {};
                const d = s.delta || {};
                $('#statDaftarTotal').text(s.total ?? 0);
                $('#statDaftarSelesai').text(s.selesai ?? 0);
                $('#statDaftarBelum').text(s.belum ?? 0);
                $('#statDaftarPulang').text(s.pulang ?? 0);
                $('#statDaftarBatal').text(s.batal ?? 0);
                renderDeltaBadge('deltaDaftarTotal', d.total);
                renderDeltaBadge('deltaDaftarSelesai', d.selesai);
                renderDeltaBadge('deltaDaftarBelum', d.belum);
                renderDeltaBadge('deltaDaftarPulang', d.pulang);
                renderDeltaBadge('deltaDaftarBatal', d.batal);
            });
            if ($.fn.DataTable && $.fn.DataTable.isDataTable('#tb_daftar_pasien')) {
                $('#tb_daftar_pasien').DataTable().ajax.reload();
            }
        });

        window.reloadTabelPoli = function() {
            if ($.fn.DataTable && $('#tb_daftar_pasien').length && $.fn.DataTable.isDataTable('#tb_daftar_pasien')) {
                $('#tb_daftar_pasien').DataTable().ajax.reload(null, false);
            }
        };

        function showSoapRalanDaftar(no_rawat) {
            if (typeof window.showSoapRalan === 'function') {
                window.showSoapRalan(no_rawat);
                return;
            }
            window.id = no_rawat;
            if ($('#no_rawat').length) $('#no_rawat').val(no_rawat);
            if ($('#modal').length) $('#modal').modal('show');
        }

        function tbDaftarPasien() {

            tbPasien = $('#tb_daftar_pasien').DataTable({
                processing: false,
                serverSide: true,
                stateSave: false,
                searching: true,
                ordering: true,
                order: [],
                paging: true,
                info: false,
                scrollX: true,

                ajax: {
                    url: "registrasi/ambil/table",
                    data: function(d) {
                        d.tgl_awal = $('#tgl_awal').val();
                        d.tgl_akhir = $('#tgl_akhir').val();
                        d.status = $('#fil_status').val();
                        d.status_lanjut = $('#fil_status_lanjut').val();
                        d.kd_poli = $('#kd_poli').val();
                        d.kd_dokter = $('#kd_dokter').val();

                    }
                },

                columns: [
                    {
                        data: null,
                        title: 'Menu',
                        orderable: false,
                        className: 'text-center',
                        render: function(data, type, row, meta) {
                            const hasUpload = Array.isArray(row.upload) && row.upload.length > 0;
                            const hasSoap = Array.isArray(row.pemeriksaan_ralan) && row.pemeriksaan_ralan.length > 0;
                            const statusLanjut = row.status_lanjut || 'Ralan';
                            const soapCheck = hasSoap ? ' <i class="bi bi-check-circle-fill text-success ms-1"></i>' : '';
                            const uploadCheck = hasUpload ? ' <i class="bi bi-check-circle-fill text-success ms-1"></i>' : '';

                            return `
                                <div class="dropdown">
                                    <button class="btn btn-primary btn-sm dropdown-toggle shadow-sm px-2 py-1" type="button"
                                        data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}'
                                        aria-expanded="false" id="dropdownMenuDaftar${meta.row}">
                                        <i class="bi bi-list-task"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="font-size: 12px; min-width: 210px;">
                                        <li>
                                            <a class="dropdown-item py-1 fw-semibold text-primary" href="javascript:void(0)"
                                                onclick="showSoapRalanDaftar('${row.no_rawat}')">
                                                <i class="bi bi-journal-medical me-2"></i>SOAP &amp; Pemeriksaan${soapCheck}
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item py-1" href="javascript:void(0)"
                                                onclick="listRiwayatPasien('${row.no_rkm_medis}')">
                                                <i class="bi bi-clock-history text-info me-2"></i>Riwayat Pasien
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item py-1" href="javascript:void(0)"
                                                onclick="detailPeriksa('${row.no_rawat}', '${statusLanjut}')">
                                                <i class="bi bi-cloud-upload-fill text-secondary me-2"></i>Upload Berkas Penunjang${uploadCheck}
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            `;
                        }
                    },{
                        data: 'no_rawat',
                        title: 'No. Rawat'
                    },
                    {
                        data: null,
                        title: 'Pasien',
                        render: function(data, type, row) {
                            const colorPembiayaan = row.penjab.png_jawab.includes('BPJS') ? 'text-success' : 'text-danger';
                            return `
                                <div class="d-flex align-items-center">
                                            ${setIconGender(row.pasien.jk)}
                                            <div class="ms-2">
                                                <small>${row.no_rkm_medis}</small><br>
                                                <b>${row.pasien.nm_pasien}</b><br>
                                                <strong class="${colorPembiayaan}">${row.penjab.png_jawab}</strong>
                                            </div>
                                </div>`;
                        }
                    },
                    {
                        data: 'p_jawab',
                        title: 'Keluarga'
                    },
                    {
                        data: 'poliklinik.nm_poli',
                        title: 'Poli'
                    },
                    {
                        data: 'tgl_registrasi',
                        title: 'Tgl. Registrasi'
                    },
                    {
                        data: 'dokter.nm_dokter',
                        title: 'Dokter'
                    },
                    {
                        data : 'status_lanjut',
                        title : 'Kategori',
                        render : function(data, type, row){
                             const rawatBadge = row.status_lanjut === 'Ranap'
                                ? '<span class="badge bg-purple text-white" style="background-color:#6f42c1;">Rawat Inap</span>'
                                : '<span class="badge bg-light text-primary border border-primary-subtle">Rawat Jalan</span>';
                                return rawatBadge
                        }

                    },
                    {
                        data: null,
                        title: 'Status',
                        className: 'text-center',
                        render: function(data, type, row) {
                           
                            const hasPulang = Array.isArray(row.kamar_inap) && row.kamar_inap.some(k => k.stts_pulang && k.stts_pulang !== '-' && k.stts_pulang !== 'Pindah Kamar');
                            let sttsBadge = `<span class="badge bg-warning text-dark">${row.stts || 'Belum'}</span>`;
                            if (hasPulang || row.stts === 'Pulang Paksa') {
                                sttsBadge = '<span class="badge bg-info text-dark">Pulang</span>';
                            } else if (row.stts === 'Sudah') {
                                sttsBadge = '<span class="badge bg-success">Selesai</span>';
                            } else if (row.stts === 'Batal') {
                                sttsBadge = '<span class="badge bg-danger">Batal</span>';
                            }
                            return `${sttsBadge}`;
                        }
                    },
                    
                    {
                        data: null,
                        title: 'Persetujuan',
                        className: 'text-center',
                        render: function(data, type, row) {

                            if (row.general_consent?.ttd) {
                                return '<span class="badge bg-success">Selesai</span>';
                            }

                            if (row.general_consent) {
                                return '<span class="badge bg-warning">Proses</span>';
                            }

                            return `
                                                                                                                                                                                <button class="btn btn-primary btn-sm"
                                                                                                                                                                                    onclick="modalGeneralConsent('${row.no_rawat}')"
                                                                                                                                                                                    data-id="${row.no_rawat}"
                                                                                                                                                                                    data-rm="${row.no_rkm_medis}">
                                                                                                                                                                                    Proses
                                                                                                                                                                                </button>
                                                                                                                                                                            `;
                        }
                    }
                    
                ],

                language: {
                    zeroRecords: "Tidak ada pasien terdaftar",
                    infoEmpty: "Tidak ada pasien terdaftar"
                }
            });
        }

        // memeriksa apakah ada proses general yang gantung ?
        function cekProses(loket) {
            // loket = "{{ Request::segment(3) }}";
            hasil = '';
            $.ajax({
                url: '/erm/persetujuan/ambil',
                data: {
                    loket: loket,
                },
                async: false,
                success: function(response) {
                    // console.log('Cek Proses', response);
                    hasil = response;

                },
                error: function(request, status, error) {
                    swal.fire(
                        'Peringatan',
                        request.responseJSON.message,
                        'error',
                    )
                }

            })
            return hasil;
        }

        function hapusPersetujuan(no_rawat) {
            $.ajax({
                url: 'persetujuan/hapus',
                data: {
                    _token: "{{ csrf_token() }}",
                    no_rawat: no_rawat,
                },
                method: 'DELETE',
                success: function(response) {
                    $('#tb_daftar_pasien').DataTable().destroy();
                    tbDaftarPasien()
                }
            })
        }

        function buka(p, loket) {
            no_rawat = $(p).data('id');
            no_rkm_medis = $(p).data('rm');
            nik = "{{ session()->get('pegawai')->nik }}"
            if (Object.keys(cekProses(loket)).length == 0) {
                $.ajax({
                    url: 'persetujuan/tambah',
                    method: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        no_rawat: no_rawat,
                        no_rkm_medis: no_rkm_medis,
                        nik: nik,
                        loket: loket,
                    },
                    success: function(response) {
                        $('#tb_daftar_pasien').DataTable().destroy();
                        tbDaftarPasien()
                    },
                    error: function(request, status, error) {
                        swal.fire(
                            'Gagal',
                            request.responseJSON.message,
                            'error'
                        )
                    }
                })
            } else {
                swal.fire(
                    'Peringatan',
                    'Sedang ada antrian',
                    'warning'
                )
            }
        }

        function modalGeneralConsent(no_rawat) {

            getRegPeriksa(no_rawat).done((response) => {
                const formInfoAdministrasiPasien = $('#formInfoAdministrasiPasien');
                const objUmurDaftar = hitungUmurDaftar(response.pasien.tgl_lahir, response.tgl_registrasi);

                const umurDaftar = objUmurDaftar ?
                    `${objUmurDaftar.tahun} Thn ${objUmurDaftar.bulan} Bln ${objUmurDaftar.hari} Hr` :
                    '';

                console.log(formInfoAdministrasiPasien);


                formInfoAdministrasiPasien.find('input[name=no_rawat]').val(no_rawat);
                formInfoAdministrasiPasien.find('input[name=no_rkm_medis]').val(response.no_rkm_medis);
                formInfoAdministrasiPasien.find('input[name=nm_pasien]').val(response.pasien.nm_pasien);
                formInfoAdministrasiPasien.find('input[name=tgl_lahir]').val(response.pasien.tgl_lahir);
                formInfoAdministrasiPasien.find('input[name=umurdaftar]').val(umurDaftar);
                formInfoAdministrasiPasien.find('input[name=p_jawab]').val(response.p_jawab);
                formInfoAdministrasiPasien.find('input[name=hubunganpj]').val(response.hubunganpj);

                $('.lblNoRkmMedis').text(response.no_rkm_medis);
                $('.lblSigner').text(response.p_jawab);
                $('.lblNoRawat').text(no_rawat);

                updateViewPersetujuan(no_rawat)

            });

            $('#modalGeneralConsent').modal('show');


        }

        function updateViewPersetujuan(no_rawat) {

            $('#loadingPersetujuan').removeClass('d-none');
            $('.documentPersetujuanUmum').addClass('d-none');
            $('.previewPersetujuanUmum').addClass('d-none');

            // Kosongkan iframe terlebih dahulu
            $('#pdfFrame').attr('src', '');

            $.ajax({
                url: "{{ route('persetujuan-umum.get') }}",
                type: "GET",
                cache: false,
                data: {
                    no_rawat: no_rawat
                },
                success: function(response) {

                    if (response.exists && response.file_url) {

                        // Tambahkan timestamp agar browser tidak memakai cache
                        const url = new URL(response.file_url, window.location.origin);
                        url.searchParams.set('t', Date.now());

                        $('#pdfFrame').attr('src', url.toString());

                        $('.documentPersetujuanUmum').removeClass('d-none');

                    } else {

                        $('.previewPersetujuanUmum').removeClass('d-none');

                    }

                },
                error: function(xhr) {
                    console.error(xhr);
                    alert('Gagal memuat data.');
                },
                complete: function() {
                    $('#loadingPersetujuan').addClass('d-none');
                }
            });

        }

        $('#filterTbRegistrasi #kd_poli').select2({
            placeholder: 'Pilih Poliklinik / Semua Poli',
            allowClear: true,
            ajax: {
                url: "{{ route('poliklinik.get') }}",
                dataType: 'JSON',
                data: function(params) {
                    return {
                        params: params.term
                    };
                },
                processResults: function(data) {
                    return {
                        results: $.map(data, function(item) {
                            return {
                                id: item.kd_poli,
                                text: item.nm_poli
                            };
                        })
                    };
                }
            }
        });
        $('#filterTbRegistrasi #kd_dokter').select2({
            placeholder: 'Pilih Dokter',
            allowClear: true,
            ajax: {
                url: "{{ route('dokter.cari') }}",
                dataType: 'JSON',
                data: function(params) {
                    return {
                        nm_dokter: params.term
                    };
                },
                processResults: function(data) {
                    return {
                        results: $.map(data, function(item) {
                            return {
                                id: item.kd_dokter,
                                text: item.nm_dokter
                            };
                        })
                    };
                }
            }
        })
    </script>
@endpush
