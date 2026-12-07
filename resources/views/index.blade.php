<!doctype html>
<html lang="en">
<meta charset="utf-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
@include('layout.head')
@stack('style')

<body>
    <header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow" style="border-radius:0px;">
        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-5" href="#"
            style="background-color: rgba(0,0,0,0); box-shadow: 0 0 0 transparent;">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" style="max-width: 30px" />
            {{ config('app.name') }}
        </a>
        <div class="d-flex align-items-center ms-auto pe-3 gap-2">
            @include('layout.notifikasi_respon_farmasi')
            <button class="navbar-toggler border-0 d-md-none collapsed d-flex align-items-center justify-content-center p-0" 
                type="button"
                data-bs-toggle="collapse" 
                data-bs-target="#sidebarMenu" 
                aria-controls="sidebarMenu" 
                aria-expanded="false"
                aria-label="Toggle navigation"
                style="width: 38px; height: 38px; min-width: 38px; background: rgba(255, 255, 255, 0.08); border-radius: 10px; transition: all 0.2s;">
                <i class="bi bi-list text-light fs-4"></i>
            </button>
        </div>
    </header>

    <div class="container-fluid">
        <div class="row">
            @include('layout.sidebar')
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div
                    class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">
                        @php
                            $seg = Request::segment(1) == 'erm' ? Request::segment(2) : Request::segment(1);
                            $titles = [
                                'ugd' => 'UGD',
                                'ranap' => 'Rawat Inap',
                                'poliklinik' => 'Poliklinik',
                                'pasien' => 'Pasien',
                                'registrasi' => 'Pendaftaran',
                                'sep' => 'SEP Terbit',
                                'obat' => 'Obat & BHP',
                                'resep' => 'Resep',
                                'radiologi' => 'Radiologi',
                                'lab' => 'Laboratorium',
                                'racikan' => 'Template Racikan',
                            ];
                        @endphp
                        {{ $titles[strtolower($seg)] ?? (empty($seg) ? 'DASHBOARD' : strtoupper($seg)) }}
                    </h1>
                </div>
                @yield('contents')
            </main>
        </div>
    </div>
    @include('content.notifikasi')
    @include('layout.modal_changelog')
    @include('content.ranap.modal.modal_riwayat_infeksi')
    @include('content.poliklinik.modal.modal_riwayat_persalinan')
    @include('content.poliklinik.modal.pemeriksaan.modal_satusehat_rme')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script>
        // Dynamic Base URL agar ERM berjalan di subfolder/path apapun (misal /erm, /erm-dev, atau /)
        window.ERM_BASE_URL = "{{ rtrim(url('/'), '/') }}";
        window.ERM_CAN_ACCESS_AUDIT = {{ \App\Models\RsiaErmMenu::canAccessAudit(session()->get('pegawai')) ? 'true' : 'false' }};
        window.ermUrl = function(path) {
            if (!path) return window.ERM_BASE_URL || '/';
            var str = String(path);
            if (/^https?:\/\//i.test(str)) return str;
            var clean = str.replace(/^\/erm(\/|$)/i, '/');
            if (!clean.startsWith('/')) clean = '/' + clean;
            return window.ERM_BASE_URL + clean;
        };

        if (window.jQuery) {
            $.ajaxPrefilter(function(options) {
                if (options.url && /^\/erm(\/|$)/i.test(options.url)) {
                    options.url = window.ermUrl(options.url);
                }
            });
        }

        if (typeof window.fetch === 'function') {
            var _origFetch = window.fetch.bind(window);
            window.fetch = function(input, init) {
                if (typeof input === 'string' && /^\/erm(\/|$)/i.test(input)) {
                    input = window.ermUrl(input);
                }
                return _origFetch(input, init);
            };
        }
    </script>
    {{--
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO"
        crossorigin="anonymous"></script>
    <script>
        // Mencegah infinite focus loop pada modal bertumpuk (stacked modals) di Bootstrap 5
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            try {
                Object.defineProperty(bootstrap.Modal, 'Default', {
                    get: function() {
                        return {
                            backdrop: true,
                            focus: false,
                            keyboard: true
                        };
                    }
                });
            } catch (err) {}

            bootstrap.Modal.prototype._initializeFocusTrap = function() {
                return {
                    activate: function() {},
                    deactivate: function() {},
                    _handleFocusin: function() {},
                    _handleKeydown: function() {}
                };
            };
        }
        if (typeof jQuery !== 'undefined' && jQuery.fn && jQuery.fn.modal && jQuery.fn.modal.Constructor) {
            if (jQuery.fn.modal.Constructor.prototype) {
                jQuery.fn.modal.Constructor.prototype._initializeFocusTrap = function() {
                    return {
                        activate: function() {},
                        deactivate: function() {},
                        _handleFocusin: function() {},
                        _handleKeydown: function() {}
                    };
                };
                jQuery.fn.modal.Constructor.prototype._enforceFocus = function() {};
                jQuery.fn.modal.Constructor.prototype.enforceFocus = function() {};
            }
        }

        // Matikan event listener focusin focus-trap di document saat modal ditampilkan
        document.addEventListener('show.bs.modal', function() {
            if (typeof jQuery !== 'undefined') {
                $(document).off('focusin.bs.focustrap focusin.bs.modal');
            }
        }, true);

        // Capture phase focusin: jangan biarkan bubbling focus event memicu loop saat modal aktif
        window.addEventListener('focusin', function(e) {
            if (document.querySelectorAll('.modal.show').length > 1) {
                e.stopImmediatePropagation();
            }
        }, true);

        // Global Stacked Modal Manager: Menangani z-index dan backdrop untuk modal bertumpuk di seluruh modul
        function adjustModalZIndex() {
            if (typeof jQuery === 'undefined') return;
            const openModals = $('.modal.show');
            const backdrops = $('.modal-backdrop');
            const numModals = openModals.length;
            const numBackdrops = backdrops.length;

            openModals.each(function(index) {
                const modalZ = 1055 + (index * 20);
                this.style.setProperty('z-index', modalZ, 'important');
            });

            backdrops.each(function(bIndex) {
                const modalIndex = numModals - numBackdrops + bIndex;
                const targetModalIndex = modalIndex >= 0 ? modalIndex : bIndex;
                const backdropZ = 1050 + (targetModalIndex * 20);
                this.style.setProperty('z-index', backdropZ, 'important');
            });
        }

        if (typeof jQuery !== 'undefined') {
            $(document).on('show.bs.modal', '.modal', function() {
                const numOpen = $('.modal.show').not(this).length;
                const modalZ = 1055 + (numOpen * 20);
                this.style.setProperty('z-index', modalZ, 'important');
                setTimeout(adjustModalZIndex, 0);
            });

            $(document).on('shown.bs.modal', '.modal', function() {
                adjustModalZIndex();
            });

            $(document).on('hidden.bs.modal', '.modal', function() {
                this.style.removeProperty('z-index');
                const openModals = $('.modal.show');
                const backdrops = $('.modal-backdrop');

                if (openModals.length > 0) {
                    $('body').addClass('modal-open');
                    if (backdrops.length > openModals.length) {
                        backdrops.slice(openModals.length).remove();
                    }
                    adjustModalZIndex();
                } else {
                    $('.modal-backdrop').remove();
                    $('body').removeClass('modal-open').css('overflow', '');
                }
            });
        }

        // Global Keyboard Shortcuts untuk Popup, Konfirmasi, Notifikasi & Modal:
        // - Enter : Trigger OK / Konfirmasi pada popup dialog (SweetAlert2)
        // - Esc   : Tutup popup / notifikasi toast / dropdown / offcanvas / modal teratas
        (function() {
            const styleEl = document.createElement('style');
            styleEl.textContent = '.swal2-container { z-index: 20050 !important; } .jq-toast-wrap { z-index: 20060 !important; }';
            document.head.appendChild(styleEl);

            function isElementVisible(el) {
                if (!el) return false;
                const style = window.getComputedStyle(el);
                return style.display !== 'none' && style.visibility !== 'hidden' && el.offsetParent !== null;
            }

            window.addEventListener('keydown', function(e) {
                const isEsc = (e.key === 'Escape' || e.keyCode === 27);
                const isEnter = (e.key === 'Enter' || e.keyCode === 13) && !e.shiftKey && !e.ctrlKey && !e.altKey && !e.metaKey;

                if (!isEsc && !isEnter) return;

                // 1. ENTER -> Trigger OK / Confirm pada SweetAlert2 dialog (bukan toast)
                if (isEnter) {
                    const swalPopup = document.querySelector('.swal2-container .swal2-popup:not(.swal2-toast)');
                    const isSwalDialogOpen = swalPopup && isElementVisible(swalPopup) &&
                        (typeof Swal === 'undefined' || typeof Swal.isVisible !== 'function' || Swal.isVisible());

                    if (isSwalDialogOpen) {
                        if (typeof Swal !== 'undefined' && typeof Swal.isLoading === 'function' && Swal.isLoading()) {
                            return;
                        }

                        const activeEl = document.activeElement;
                        if (activeEl && swalPopup.contains(activeEl)) {
                            if (activeEl.tagName === 'TEXTAREA') {
                                return;
                            }
                            if (activeEl.classList.contains('swal2-cancel') || activeEl.classList.contains('swal2-deny')) {
                                return;
                            }
                        }

                        const confirmBtn = swalPopup.querySelector('.swal2-confirm');
                        if (confirmBtn && isElementVisible(confirmBtn) && !confirmBtn.disabled) {
                            e.preventDefault();
                            e.stopPropagation();
                            e.stopImmediatePropagation();
                            confirmBtn.click();
                            return false;
                        }
                    }
                    return;
                }

                // 2. ESCAPE -> Tutup popup/notifikasi/modal dari lapisan paling atas
                if (isEsc) {
                    // 2.0. Fullscreen Viewer Gambar Radiologi
                    const radViewer = document.getElementById('ermRadiologiFullscreenViewer');
                    if (radViewer && radViewer.classList.contains('is-open')) {
                        e.preventDefault();
                        e.stopPropagation();
                        e.stopImmediatePropagation();
                        if (typeof closeRadiologiFullscreen === 'function') {
                            closeRadiologiFullscreen();
                        }
                        return false;
                    }

                    // 2a. SweetAlert2 (dialog maupun toast)
                    const swalPopupAny = document.querySelector('.swal2-container .swal2-popup');
                    const isSwalVisible = (typeof Swal !== 'undefined' && typeof Swal.isVisible === 'function' && Swal.isVisible()) ||
                        (swalPopupAny && isElementVisible(swalPopupAny));

                    if (isSwalVisible) {
                        if (typeof Swal !== 'undefined' && typeof Swal.isLoading === 'function' && Swal.isLoading()) {
                            return;
                        }
                        e.preventDefault();
                        e.stopPropagation();
                        e.stopImmediatePropagation();
                        if (typeof Swal !== 'undefined' && typeof Swal.close === 'function') {
                            Swal.close();
                        } else {
                            document.querySelectorAll('.swal2-container').forEach(el => el.remove());
                        }
                        return false;
                    }

                    // 2b. jQuery Toast notifications (.jq-toast-single)
                    const visibleJqToasts = Array.from(document.querySelectorAll('.jq-toast-single')).filter(isElementVisible);
                    if (visibleJqToasts.length > 0) {
                        e.preventDefault();
                        e.stopPropagation();
                        e.stopImmediatePropagation();
                        if (typeof jQuery !== 'undefined' && typeof jQuery.toast === 'function') {
                            try {
                                jQuery.toast().reset('all');
                            } catch (err) {}
                        }
                        visibleJqToasts.forEach(el => el.remove());
                        document.querySelectorAll('.jq-toast-wrap').forEach(el => {
                            if (!el.querySelector('.jq-toast-single')) {
                                el.style.display = 'none';
                            }
                        });
                        return false;
                    }

                    // 2c. Bootstrap Toasts (.toast.show)
                    const visibleBsToasts = Array.from(document.querySelectorAll('.toast.show')).filter(isElementVisible);
                    if (visibleBsToasts.length > 0) {
                        e.preventDefault();
                        e.stopPropagation();
                        e.stopImmediatePropagation();
                        visibleBsToasts.forEach(el => {
                            if (typeof bootstrap !== 'undefined' && bootstrap.Toast) {
                                bootstrap.Toast.getOrCreateInstance(el).hide();
                            } else {
                                el.classList.remove('show');
                            }
                        });
                        return false;
                    }

                    // 2d. Jika Select2 dropdown sedang terbuka, biarkan Select2 menutup dropdown-nya saja
                    if (document.querySelector('.select2-container--open')) {
                        return;
                    }

                    // 2e. Dropdown pencarian obat/aturan resep
                    if (typeof jQuery !== 'undefined') {
                        const $openResepDd = jQuery('.list_obat:visible, .list_aturan:visible, .list_racik:visible, [class^="list_obat_"]:visible');
                        if ($openResepDd.length > 0) {
                            e.preventDefault();
                            e.stopPropagation();
                            e.stopImmediatePropagation();
                            $openResepDd.hide();
                            return false;
                        }
                    }

                    // 2f. Offcanvas yang sedang terbuka (misal drawer Riwayat SOAP)
                    const openOffcanvases = Array.from(document.querySelectorAll('.offcanvas.show'));
                    if (openOffcanvases.length > 0) {
                        const topOffcanvas = openOffcanvases[openOffcanvases.length - 1];
                        e.preventDefault();
                        e.stopPropagation();
                        e.stopImmediatePropagation();
                        if (topOffcanvas.id === 'offcanvasRiwayatSoap' && typeof closeSideRiwayatSoap === 'function') {
                            closeSideRiwayatSoap();
                        } else if (typeof bootstrap !== 'undefined' && bootstrap.Offcanvas) {
                            bootstrap.Offcanvas.getOrCreateInstance(topOffcanvas).hide();
                        }
                        return false;
                    }

                    // 2g. Bootstrap Modal teratas (.modal.show)
                    const openModals = Array.from(document.querySelectorAll('.modal.show')).filter(isElementVisible);
                    if (openModals.length > 0) {
                        let topModal = openModals[openModals.length - 1];
                        let maxZ = -1;
                        openModals.forEach(m => {
                            const z = parseInt(window.getComputedStyle(m).zIndex, 10) || 0;
                            if (z >= maxZ) {
                                maxZ = z;
                                topModal = m;
                            }
                        });

                        e.preventDefault();
                        e.stopPropagation();
                        e.stopImmediatePropagation();
                        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                            bootstrap.Modal.getOrCreateInstance(topModal).hide();
                        } else if (typeof jQuery !== 'undefined') {
                            jQuery(topModal).modal('hide');
                        }
                        return false;
                    }
                }
            }, true);
        })();
    </script>
    {{--
    <script src="{{ asset('js/select2/select2.full.min.js') }}"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <script src="https://cdn.datatables.net/fixedcolumns/4.2.1/js/dataTables.fixedColumns.min.js"></script>
    <script src="https://cdn.datatables.net/select/1.6.0/js/dataTables.select.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

    <script src="{{ asset('js/jquery.toast.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.0.0/chart.min.js"></script>
    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/chartjs-plugin-datalabels/2.0.0/chartjs-plugin-datalabels.min.js"></script>
    <script src="{{ asset('js/dashboard.js') }}"></script>
    <script src="{{ asset('js/qrcode.min.js') }}"></script>
    <script src="{{ asset('js/erm-ajax-loader.js') }}"></script>

    {{-- Context Menu --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-contextmenu/2.7.1/jquery.contextMenu.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-contextmenu/2.7.1/jquery.ui.position.js"></script>

    <!-- Magnify Image Viewer JS -->
    <script src="{{ asset('js/magnifier/jquery.magnify.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.9.0/moment.min.js"></script>
    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.full.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.3.2/jspdf.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="{{ asset('js/lab-export-jpg.js') }}?v={{ config('changelog.version', '1.0.0') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script src="{{ asset('/js/wacom/wgssSigCaptX.js') }}"></script>
    <script src="{{ asset('/js/wacom/base64.js') }}"></script>

    @stack('js')

    <script type="text/javascript">
        const role = '{{ session()->get('role') }}'
        const APIURL = 'http://sim.rsiaaisyiyah.com/rsiap-api/api';
        let url = '{{ url('/') }}';
        // var qrcode = new QRCode("qrcode");

        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        window.onerror = function (msg, url, linenumber, colno, error) {
            console.error('GLOBAL JS ERROR:', msg, 'at', url, ':', linenumber, error);
            if (msg && msg.toString().toLowerCase().includes('call stack')) {
                console.error('Call stack error suppressed from SweetAlert loop:', error ? error.stack : msg);
                return true;
            }
            const messageError = 'Error message : ' + msg + '<br/>Muat ulang halaman ?';
            Swal.fire({
                title: 'Terjadi Masalah!',
                icon: 'error',
                html: messageError,
                showConfirmButton: true,
                confirmButtonColor: '#3085d6',
                showDenyButton: true,
                confirmButtonText: 'Ya, Muat ulang',
                denyButtonText: 'Tidak',
                denyButtonColor: '#d33',
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.reload();
                }
            })
        }

        $(document).ready(() => {
            $('.datetimepicker').datetimepicker({
                format: 'd-m-Y H:i:s',
            })
        })


        function cekSep(sep) {
            sep = $.ajax({
                url: '/erm/sep/' + sep,
                dataType: 'JSON',
            });
            return sep;
        }
        function tbMasalahKeperawatan() {
            $('#tbMasalahKeperawatan').dataTable({
                destroy: true,
                processing: true,
                ordering: false,
                paging: false,
                scrollY: 250,
                info: false,
                ajax: {
                    url: '/erm/master/masalah/keperawatan/table',
                },
                columns: [{
                    data: '',
                    render: (data, type, row) => {
                        return `<div class="form-check masalahKeperawatan">
                                    <input class="form-check-input listMasalahKeperawatan" type="checkbox" id="kodeMasalah${row.kode_masalah}" onclick="cekMasalahKeperawatan(this,'${row.kode_masalah}')" value="${row.kode_masalah}">
                                </div>`
                    }
                }, {
                    data: '',
                    render: (data, type, row) => {
                        return `<label onclick="cekMasalahKeperawatan(this,'${row.kode_masalah}')">${row.nama_masalah}</label>`
                    }
                }]
            })
        }

        function getRujukanPcarePeserta(noka) {
            let rujukan = $.ajax({
                url: '/erm/bridging/rujukan/pcare/peserta/' + noka,
                dataType: 'JSON',
                method: 'GET',
            });

            return rujukan;
        }


        function getPoliBpjs(kdPoli) {
            let poli = $.ajax({
                url: '/erm/poliklinik/bpjs/' + kdPoli,
                dataType: 'JSON',
                error: (request) => {
                    alertSessionExpired(request.status)
                },
            });

            return poli;
        }

        function cariDokterPoli(kdPoli) {

            getPoliBpjs(kdPoli).done(function (response) {
                no = 1;
                html = '';
                kd_dokter = '';
                $.map(response, function (res) {
                    $.map(res.poliklinik.mapping_poli, function (data) {
                        if (kd_dokter != data.dokter.kd_dokter) {
                            html += '<tr>'
                            html += '<td>' + no + '</td>'
                            html += '<td><a href="javascript:void(0)" onclick="setDokterSpesialis(\'' + data.dokter.mapping_dokter.kd_dokter_bpjs + '\', \'' + data.dokter.mapping_dokter.nm_dokter_bpjs + '\')"><span style="font-size:12px" class="badge text-bg-primary">' + data.dokter.mapping_dokter.kd_dokter_bpjs + '</span></a></td>'
                            html += '<td>' + data.dokter.nm_dokter + '</td>'
                            html += '</tr>'
                            no++;
                            kd_dokter = data.dokter.kd_dokter;
                        }
                    })
                })
                $('.table-dokter tbody').append(html)
                $('#modalDokter').modal('show');
                tanggalKontrol = $('#tgl_kontrol').val();
                $('#modalSkrj').modal('hide');
            })


        }


        function getBaseUrl(urlSegments = '') {
            const getUrl = "{{ url('') }}"
            const arrDomain = getUrl.split('/');
            const segment = urlSegments ? `/${urlSegments}` : ''

            if (arrDomain[2] == 'sim.rsiaaisyiyah.com') {
                return 'https://sim.rsiaaisyiyah.com' + segment;
            } else {
                return `${arrDomain[0]}//192.168.100.33${segment}`
            }
        }

        function setFormData(data) {
            for (let key in data) {
                if (data.hasOwnProperty(key)) {
                    let fields = document.querySelectorAll(`[name="${key}"]`);

                    if (fields.length > 0) {
                        fields.forEach(field => {
                            if (field.type === 'checkbox' || field.type === 'radio') {
                                field.checked = data[key] == field.value;
                            } else {
                                field.value = data[key];
                            }
                        });
                    }
                }
            }
        }

        function ambilNoRawat(no_rawat) {
            id = no_rawat;
        }

        function ambilNoRm(no_rkm_medis) {
            no_rm = no_rkm_medis;
        }

        function removeZero(input) {
            if (input.value == '-' || input.value == '0') {
                $(input).val('');
            }
        }

        function cekKosong(input) {
            if (input.value == '') {
                $(input).val('-');
            }
        }

        function isEmptyNumber(input) {
            if (input.value == '') {
                $(input).val('0');
            }
        }

        function toRupiah(number) {
            return rupiahFormat = number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function hanyaAngka(evt) {
            var charCode = (evt.which) ? evt.which : event.keyCode
            if (charCode != 46 && charCode > 31 && (charCode < 48 || charCode > 57))

                return false;
            return true;
        }

        function splitTanggal(tanggal) {
            if (!tanggal) {
                return null;
            }

            // 1. Pisahkan antara Tanggal dan Jam (jika ada) berdasarkan spasi
            const parts = tanggal.split(' ');
            const tglSaja = parts[0]; // "yyyy-mm-dd"
            const jamSaja = parts[1]; // "H:i:s" atau undefined

            // 2. Pecah bagian tanggal berdasarkan strip
            const arrTgl = tglSaja.split('-');

            if (arrTgl.length !== 3) {
                return null;
            }

            // 3. Susun ulang menjadi dd-mm-yyyy
            const tglBaru = `${arrTgl[2]}-${arrTgl[1]}-${arrTgl[0]}`;

            // 4. Gabungkan kembali dengan jam jika jamnya ada
            return jamSaja ? `${tglBaru} ${jamSaja}` : tglBaru;
        }

        function formatRupiah(angka) {
            const num = parseFloat(angka) || 0;
            return 'Rp ' + num.toLocaleString('id-ID');
        }

        function hitungLamaHari(d1, d2) {

            const date2 = d2 ? new Date(d2) : new Date();
            const date1 = new Date(d1);

            const timeDiff = Math.abs(date1.getTime() - date2.getTime());
            const diffDays = Math.ceil(timeDiff / (1000 * 3600 * 24));

            const hari = ('0' + (diffDays)).slice(-2);

            return diffDays;

        }

        // function getDataForm(form, element, except = []) {
        //     let data = {};
        //     // get all data from input
        //     for (let index = 0; index < element.length; index++) {
        //         const e = element[index];
        //         $(`${form} ${e}`).each((index, el) => {
        //             keys = $(el).prop('name');
        //             data[keys] = $(el).val();
        //         })
        //     }
        //     // remove items on array data
        //     for (let i = 0; i < except.length; i++) {
        //         cek = data.hasOwnProperty(except[i])
        //         if (cek) {
        //             delete data[except[i]]
        //         }
        //     }

        //     return data;
        // }
        function getDataForm(form, element, except = []) {
            let data = {};
            // get all data from input
            for (let index = 0; index < element.length; index++) {
                const e = element[index];
                $(`${form} ${e}`).each((index, el) => {
                    const name = $(el).prop('name');
                    const type = $(el).attr('type');

                    if (type === 'radio') {
                        // Handle radio buttons: only add the selected radio button's value
                        if ($(el).is(':checked')) {
                            data[name] = $(el).val();
                        }
                    } else if (type === 'checkbox') {
                        // Handle checkboxes: add all checked checkboxes with the same name
                        if ($(el).is(':checked')) {
                            if (!data[name]) {
                                data[name] = [];
                            }
                            data[name].push($(el).val());
                        }
                    } else {
                        // Handle other input types
                        data[name] = $(el).val();
                    }
                });
            }

            // remove items on array data
            for (let i = 0; i < except.length; i++) {
                if (data.hasOwnProperty(except[i])) {
                    delete data[except[i]];
                }
            }

            return data;
        }


        function toastReload(message, timer) {
            Swal.fire({
                text: message,
                position: 'top-end',
                toast: true,
                icon: 'success',
                timerProgressBar: true,
                showConfirmButton: false,
                timer: timer
            })
        }

        function alertErrorAjax(request) {
            Swal.fire(
                'Gagal',
                'Terjadi kesalahan <br/> Error Code : ' + request?.status + ', ' + request?.statusText + '<br/> <p style="padding:0 15px 0 15px;font-size:13px;color:red">' + request?.responseJSON?.message.split('(SQL')[0] + '</p>',
                'error'
            );
        }

        function cekList(parameter) {
            let isCheck = '';
            if (parameter) {
                isCheck = parameter ? '<i class="bi bi-check-circle text-success"></i>' : '';
            }
            return isCheck;
        }

        function alertSuccessAjax(message) {
            return Swal.fire({
                title: 'Berhasil',
                text: message,
                showConfirmButton: false,
                icon: 'success',
                timer: 1200,
            })

        }

        function alertSessionExpired(requestStatus) {
            if (requestStatus == 401) {
                Swal.fire({
                    title: 'Sesi login berakhir !',
                    icon: 'info',
                    text: 'Silahkan login kembali ',
                    showConfirmButton: true,
                    confirmButtonText: 'OK',
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = window.ERM_BASE_URL || "{{ url('/') }}";
                    }
                })
            }
        }


        function swalToast(message, status = 'success') {
            let toastColor = '';
            let toastIcon = '';
            switch (status) {
                case 'success':
                    toastColor = 'bg-success';
                    toastIcon = 'success';
                    break;
                case 'error':
                    toastColor = 'bg-danger';
                    toastIcon = 'error';
                    break;
                case 'info':
                    toastColor = 'bg-info';
                    toastIcon = 'info';
                    break;
                case 'warning':
                    toastColor = 'bg-warning';
                    toastIcon = 'warning';
                    break;
                default:
                    toastColor = 'bg-success';
                    toastIcon = 'success';
            }

            const Toast = Swal.mixin({
                toast: true,
                position: "top-end",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
            Toast.fire({
                icon: toastIcon,
                text: message,
            });

        }
        function kalkulasiIntiUmur(tanggalLahir, tanggalTarget) {
            // Fungsi pembantu untuk parsing string 'YYYY-MM-DD' atau 'YYYY-MM-DD HH:mm:ss' agar aman dari bias timezone
            const parseData = (tgl) => {
                if (tgl instanceof Date) return tgl;
                let parts = tgl.split(' ')[0].split('-');
                return new Date(parts[0], parts[1] - 1, parts[2]);
            };

            let lahir = parseData(tanggalLahir);
            let target = parseData(tanggalTarget);

            if (target < lahir) {
                return { tahun: 0, bulan: 0, hari: 0 };
            }

            let tahun = target.getFullYear() - lahir.getFullYear();
            let bulan = target.getMonth() - lahir.getMonth();
            let hari = target.getDate() - lahir.getDate();

            // Logika Pinjam Hari (Selalu jalan jika hari negatif, tidak peduli bulannya berapapun)
            if (hari < 0) {
                // Ambil hari terakhir dari bulan sebelumnya dari tanggal target
                let bulanSebelumnya = new Date(target.getFullYear(), target.getMonth(), 0);
                hari += bulanSebelumnya.getDate();
                bulan--;
            }

            // Logika Pinjam Bulan
            if (bulan < 0) {
                bulan += 12;
                tahun--;
            }

            return {
                tahun: Math.max(tahun, 0),
                bulan: Math.max(bulan, 0),
                hari: Math.max(hari, 0)
            };
        }

        function hitungUmur(tgl_lahir) {
            let hariIni = new Date();
            let hasil = kalkulasiIntiUmur(tgl_lahir, hariIni);

            return `${hasil.tahun} Th ${hasil.bulan} Bln ${hasil.hari} Hari`;
        }

        function hitungUmurDaftar(tanggalLahir, tanggalUmur) {
            return kalkulasiIntiUmur(tanggalLahir, tanggalUmur);
        }


        // merapikan enter teks soap
        function stringPemeriksaan(value) {
            if (value) {
                const arrValue = value.split('\n');
                let string = '';
                for (let index = 0; index < arrValue.length; index++) {
                    string += `${arrValue[index]} <br/>`;
                }
                return string

            }
            return false;
        }

        function setDataForm($form, data) {
            Object.entries(data).forEach(([key, value]) => {
                const $el = $form.find(`[name="${key}"]`);

                if (!$el.length) return;

                const type = $el.attr('type');

                if (type === 'radio') {
                    // radio: cari yang value-nya cocok lalu check
                    $form.find(`[name="${key}"][value="${value}"]`).prop('checked', true).trigger('change');

                } else if (type === 'checkbox') {
                    $el.prop('checked', !!value);

                } else {
                    // input text, select, textarea, date, time, range, dll
                    $el.val(value).trigger('change');
                }
            });
        }

        function getPetugas(nama, no = '') {
            const petugas = $.ajax({
                url: '/erm/petugas/cari',
                data: {
                    'q': nama
                },
            });

            return petugas;
        }

        function setWarnaPemeriksaan(keterangan) {
            let warna = '';
            if (!keterangan) return '';
            let ket = keterangan.toString().trim().toUpperCase();
            if (ket.includes('KRITIS') || ket === 'K' || ket === '*' || ket === '**') {
                warna = 'row-warning';
            } else if (ket.includes('H') || ket === 'H') {
                warna = 'row-danger';
            } else if (ket.includes('L') || ket === 'L') {
                warna = 'row-primary';
            }
            return warna;
        }

        function getLabelLab(keterangan) {
            let ket = (keterangan || '').toString().trim().toUpperCase();
            if (ket.includes('KRITIS') || ket === 'K' || ket === '*' || ket === '**') {
                return {
                    label: 'K',
                    badge: '<span class="badge bg-warning text-dark fw-bold px-2 py-1" title="Kritis">K</span>',
                    class: 'row-warning',
                    textClass: 'text-warning fw-bold',
                    status: 'Kritis'
                };
            } else if (ket.includes('H') || ket === 'H') {
                return {
                    label: 'H',
                    badge: '<span class="badge bg-danger text-white fw-bold px-2 py-1" title="High (Tinggi)">H</span>',
                    class: 'row-danger',
                    textClass: 'text-danger fw-bold',
                    status: 'High (Tinggi)'
                };
            } else if (ket.includes('L') || ket === 'L') {
                return {
                    label: 'L',
                    badge: '<span class="badge bg-primary text-white fw-bold px-2 py-1" title="Low (Rendah)">L</span>',
                    class: 'row-primary',
                    textClass: 'text-primary fw-bold',
                    status: 'Low (Rendah)'
                };
            } else {
                return {
                    label: '',
                    badge: '',
                    class: '',
                    textClass: 'text-dark',
                    status: 'Normal'
                };
            }
        }

        function cariPetugas(nama) {
            $.ajax({
                url: '/erm/petugas/cari',
                data: {
                    'q': nama.value
                },
                success: function (response) {

                    html =
                        '<ul class="dropdown-menu" style="width:auto;display:block;position:absolute;font-size:12px">';
                    $.map(response, function (data) {
                        html += '<li>'
                        html += '<a data-id="' + data.nip +
                            '" class="dropdown-item" onclick="setPetugas(this)">' + data
                                .nama +
                            '</a>'
                        html += '</li>'
                    })
                    html += '</ul>';
                    $('.list_petugas').fadeIn();
                    $('.list_petugas').html(html);
                },
            })
        }

        function setPetugas(param) {
            $('#nik').val($(param).data('id'));
            $('#user').val($(param).data('id'));
            $('#nama').val($(param).text());
            $('#nama_user').val($(param).text());
            $('.list_petugas').fadeOut();
        }

        function formatTanggal(oldTgl) {
            if (!oldTgl || oldTgl === '0000-00-00' || oldTgl === '0000-00-00 00:00:00') {
                return '-';
            }
            if (typeof oldTgl !== 'string') {
                oldTgl = String(oldTgl);
            }
            let t = new Date(oldTgl);
            if (isNaN(t.getTime())) {
                return oldTgl;
            }
            let bulan = '';
            switch ((t.getMonth() + 1)) {
                case 1:
                    bulan = "Januari";
                    break;
                case 2:
                    bulan = "Februari";
                    break;
                case 3:
                    bulan = "Maret";
                    break;
                case 4:
                    bulan = "April";
                    break;
                case 5:
                    bulan = "Mei";
                    break;
                case 6:
                    bulan = "Juni";
                    break;
                case 7:
                    bulan = "Juli";
                    break;
                case 8:
                    bulan = "Agustus";
                    break;
                case 9:
                    bulan = "September";
                    break;
                case 10:
                    bulan = "Oktober";
                    break;
                case 11:
                    bulan = "November";
                    break;
                case 12:
                    bulan = "Desember";
                    break;
                default:
                    break;
            }

            if (oldTgl.split(' ').length > 1) {

                return t.getDate() + ' ' + bulan + ' ' + t.getFullYear() + ' ' + oldTgl.split(' ')[1];
            }
            return t.getDate() + ' ' + bulan + ' ' + t.getFullYear();
        }

        function isKosong(x, satuan = '') {
            return x ? x + satuan : '-';
        }


        function textRawat(no_rawat, symbol = '') {
            let splitNoRawat = no_rawat.split('/');
            let textNoRawat = symbol ? splitNoRawat.join(symbol) : splitNoRawat.join('');
            return textNoRawat;
        }


        function getPemeriksaanPoli(no_rawat, kd_poli = '') {
            const pemeriksaan = $.ajax({
                url: '/erm/pemeriksaan',
                method: 'GET',
                dataType: 'JSON',
                data: {
                    no_rawat: no_rawat,
                    kd_poli: kd_poli,
                },
                error: (request) => {
                    alertSessionExpired(request.status)
                },
            });
            return pemeriksaan
        }

        function getPemeriksaanRanap(no_rawat, parameter = '', pemeriksaan = '') {
            let perawatan = $.ajax({
                url: '/erm/soap/get',
                data: {
                    'no_rawat': no_rawat,
                    'parameter': parameter,
                    'pemeriksaan': pemeriksaan,
                },
                error: (request) => {
                    alertSessionExpired(request.status)
                },
            })

            return perawatan;
        }

        $("[data-magnify=gallery]").magnify({
            initMaximized: true,
            multiInstances: false,
        });




        function showForm(no_rawat = '', kategori = '') {
            $('#submit').hide()
            if (!no_rawat && !kategori) {
                no_rawat = $('.td_no_rawat').text();
                kategori = event.target.value;
            }

            var img = '';
            $('#image .tmb').detach()
            $.ajax({
                url: '/erm/upload/show',
                data: {
                    'no_rawat': no_rawat,
                    'kategori': kategori,
                },

                method: 'GET',
                dataType: 'JSON',
                success: function (data) {
                    countData = Object.keys(data).length
                    if (countData > 0) {
                        img = data.file.split(',');
                        $.map(img, function (file) {
                            splitNamaFile = file.split('.');
                            // console.log(splitNamaFile[1])
                            if (splitNamaFile[1] != 'pdf') {
                                fileName = '{{ asset('erm') }}/' + file;
                            } else {
                                fileName = "{{ asset('img/pdf-icon.png') }}";
                            }
                            $('#image').append(
                                '<div class="tmb col-md-4 col-lg-3 col-sm-12"><img class="img-thumbnail position-relative" src="' +
                                fileName +
                                '"/><span style="cursor:pointer" class="badge text-bg-danger" onclick="deleteImage(' +
                                data.id + ',\'' + file + '\')">Hapus</span></div>')
                        })
                    }
                    $('#upload-image').css('visibility', 'visible')
                }
            })

        }

        function previewImage(input) {
            if (input.files && input.files[0]) {

                $('input[name="kategori"]').each(function (index) {
                    if ($(this).prop('checked') != true) {
                        $(this).prop('disabled', true);
                    }
                })
                $('#submit').show()
                countImage = input.files.length;
                for (let index = 0; index < countImage; index++) {
                    var reader = new FileReader();
                    reader.readAsDataURL(input.files[index]);
                    reader.onload = function (e) {
                        var file = e.target;
                        var fileName = input.files[index].name;
                        var filePreview = '';
                        // console.log(input.files[index].type);
                        if (input.files[index].type == 'application/pdf') {
                            filePreview = "{{ asset('img/pdf-icon.png') }}";
                        } else {
                            filePreview = file.result;
                        }
                        $('#preview').append(
                            '<div class="pip col-md-3 col-lg-3 col-sm-12"><input type="hidden" name="images" value="' +
                            file.result + '" class="images"><img width="75%" src="' + filePreview +
                            '" title="' +
                            fileName + '" alt="' + fileName +
                            '"/><br /><span class="remove badge text-bg-danger">Batal Upload</span></div>')
                        $(".remove").click(function () {
                            $('input[type="file"]').val('');
                            $(this).parent(".pip").remove();
                            if ($('.pip').length == 0) {
                                $('#images').val("");
                                $('#submit').hide()
                                $('input[name="kategori"]').each(function (index) {
                                    $(this).prop('disabled', false);
                                })
                            }
                            return false;
                        });
                    };
                }
            }
        }
        var data = {};

        function getDokter(dokter) {
            let resDokter = $.ajax({
                url: '/erm/dokter/cari',
                data: {
                    'nm_dokter': dokter,
                },
            });

            return resDokter;
        }

        $('#submit').click(function () { })

        function hiddenForm() {
            $('#upload-image').css('visibility', 'hidden')
        }

        function getHasilLab(no_rawat, pemeriksaan = '') {
            let lab = $.ajax({
                url: '/erm/lab/ambil',
                data: {
                    no_rawat: no_rawat,
                    pemeriksaan: pemeriksaan
                },
            })

            return lab;
        }

        function getPermintaanRadiologi(no_rawat, tgl_permintaan = '', jam_permintaan = '') {
            const periksa = $.get('/erm/radiologi/permintaan', {
                no_rawat: no_rawat,
                tgl_permintaan: tgl_permintaan,
                jam_permintaan: jam_permintaan,
            }).fail((request) => {
                alertErrorAjax(request)
            })
            return periksa;
        }

        function getPeriksaRadiologi(no_rawat, tgl_periksa = '', jam = '') {
            const periksa = $.get('/erm/radiologi/periksa', {
                no_rawat: no_rawat,
                tgl_periksa: tgl_periksa,
                jam: jam,
            }).fail((request) => {
                alertErrorAjax(request)
            })
            return periksa;
        }

        function getHasilRadiologi(no_rawat, tgl_periksa = '', jam = '') {
            const periksa = $.get('/erm/radiologi/hasil', {
                no_rawat: no_rawat,
                tgl_periksa: tgl_periksa,
                jam: jam,
            }).fail((request) => {
                alertErrorAjax(request)
            })
            return periksa;
        }

        function getPemberianObat(no_rawat, obat = '') {
            let pemberian = $.ajax({
                url: '/erm/obat/pemberian',
                data: {
                    no_rawat: no_rawat,
                    obat: obat
                },
            })

            return pemberian;

        }

        function getPasienPeriksa(no_rkm_medis, tanggal) {

            paramUrl = tanggal ? no_rkm_medis + '/' + tanggal : no_rkm_medis;
            let pasien = $.ajax({
                url: '/erm/periksa/show/' + paramUrl,
                dataType: 'JSON',
            });

            return pasien;
        }

        function getDiagnosaPasien(no_rawat) {
            let diagnosa = $.ajax({
                url: '/erm/penyakit/pasien/ambil',
                data: {
                    no_rawat: no_rawat
                },
            });

            return diagnosa;
        }

        function getProsedurPasien(no_rawat) {
            let prosedur = $.get('/erm/prosedur/pasien/ambil', {
                no_rawat: no_rawat
            });
            return prosedur;
        }


        function getDiagnosa(diagnosa = '-') {
            let dx = $.ajax({
                url: '/erm/penyakit/cari',
                data: {
                    'kd_penyakit': diagnosa,
                },
                dataType: 'JSON',
                error: (request) => {
                    alertSessionExpired(request.status)
                },
            })
            return dx
        }

        function getProsedur(prosedur = '') {
            let px = $.ajax({
                url: '/erm/prosedur/cari',
                data: {
                    'kode': prosedur,
                },
                dataType: 'JSON',
                error: (request) => {
                    alertSessionExpired(request.status)
                },
            })
            return px
        }

        function getResumeMedis(noRawat) {
            const resume = $.ajax({
                url: '/erm/resume/ranap/get',
                data: {
                    no_rawat: noRawat,
                }
            });

            return resume;
        }

        function getRegPeriksa(noRawat) {
            let regPeriksa = $.ajax({
                url: '/erm/periksa/detail',
                data: {
                    no_rawat: noRawat
                },
            });

            return regPeriksa;
        }

        function getRanapPasien(no_rawat) {
            return $.get(`${url}/ranap/pasien/get`, {
                no_rawat: no_rawat
            })
        }

        function showHistory(no_rm = '') {
            var selected = $('.search option:selected').val();
            const no_rkm_medis = no_rm ? no_rm : selected;
            $('#upload-image').css('visibility', 'hidden');
            getPasienPeriksa(no_rkm_medis).done(function (data) {
                $('#ralan tbody').empty();
                $('#ranap tbody').empty();
                $.map(data, function (item) {
                    if (item.upload.length > 0) {
                        button = '<a href="#form-upload" onclick="detailPeriksa(\'' + item
                            .no_rawat
                            .toString() + '\',\'' + item.status_lanjut +
                            '\')" class="btn btn-success btn-sm"><i class="bi bi-check2-circle"></i></a>'


                    } else {
                        button = '<a href="#form-upload" onclick="detailPeriksa(\'' + item
                            .no_rawat
                            .toString() + '\',\'' + item.status_lanjut +
                            '\')" class="btn btn-primary btn-sm"><i class="bi bi-cloud-upload"></i></a>'
                    }
                    button += `<button type="button" class="btn btn-info btn-sm" onclick="confirmRiwayat('${no_rkm_medis}')"><i class="bi bi-info"></i></button>`;
                    html = '<tr>' +
                        '<td>' + item.no_rawat + '</td>' +
                        '<td>' + item.tgl_registrasi + '</td>' +
                        '<td>' + button + '</td>' +
                        '</tr>'

                    if (item.status_lanjut == 'Ralan') {
                        $('#ralan').append(html);
                    } else {
                        $('#ranap').append(html);
                    }
                })
            })

        }





        function hiddenForm() {
            $('#upload-image').css('visibility', 'hidden')
        }

        // function cariObatRacikan(obat, no) {
        //     $.ajax({
        //         url: '/erm/obat/cari',
        //         data: {
        //             'nama': obat.value,
        //         },
        //         success: function(response) {
        //             html =
        //                 '<ul class="dropdown-menu" style="width:auto;display:block;position:absolute;font-size:12px">';
        //             $.map(response.data, function(data) {
        //                 $.map(data.gudang_barang, function(item) {
        //                     if (data) {
        //                         if (data.status != "0") {
        //                             if (item.stok != "0") {
        //                                 html +=
        //                                     '<li data-id="' +
        //                                     data.kode_brng +
        //                                     '" data-stok="' + item.stok +
        //                                     '" data-kapasitas="' + data.kapasitas + '" data-nama ="' + data.nama_brng + '" data-stok ="' + item.stok + '" onclick="setObat(this, ' + no + ')"><a class="dropdown-item" href="#" style="overflow:hidden">' +
        //                                     data.nama_brng + ' - <span class="text-primary">- Rp. ' + toRupiah(data.ralan) + ' - <i><b>Stok (' + item.stok + ')</b></i></span></a></li>'
        //                             } else {
        //                                 html +=
        //                                     '<li class="disable" data-id="' + data
        //                                     .kode_brng +
        //                                     '" data-kapasitas="' + data.kapasitas + '" data-nama ="' + data.nama_brng + '" data-stok="' + item.stok + '" onclick="setObat(this, ' + no + ')"><i><a class="dropdown-item" href="#" style="overflow:hidden;color:red">' +
        //                                     data.nama_brng + ' - Rp. ' + toRupiah(data.ralan) + ' - <b>Stok Kosong' +
        //                                     '</a></i></li>'
        //                             }
        //                         }
        //                     }
        //                 })
        //             })
        //             html += '</ul>';
        //             $('.list_obat_' + no).fadeIn();
        //             $('.list_obat_' + no).html(html);
        //         }
        //     })
        // }

        window._activeResepDropdown = null;

        window.positionResepDropdown = function (inputEl, $listContainer) {
            if (!inputEl || !$listContainer || !$listContainer.length) return;
            const $menu = $listContainer.find('ul.dropdown-menu').first();
            if (!$menu.length) return;

            const rect = inputEl.getBoundingClientRect();
            const vw = window.innerWidth || document.documentElement.clientWidth;
            const vh = window.innerHeight || document.documentElement.clientHeight;

            // Jika input tidak terlihat di layar (misal ter-scroll keluar modal), tutup dropdown
            if (rect.width === 0 && rect.height === 0) {
                $listContainer.hide();
                return;
            }
            if (rect.bottom < 0 || rect.top > vh) {
                $listContainer.hide();
                return;
            }

            const spaceBelow = vh - rect.bottom - 12;
            const spaceAbove = rect.top - 12;
            const openAbove = spaceBelow < 180 && spaceAbove > spaceBelow;
            const maxH = Math.max(120, Math.min(260, openAbove ? spaceAbove : spaceBelow));
            const maxW = Math.min(520, vw - 24);
            const minW = Math.min(Math.max(rect.width, 280), maxW);

            $menu.css({
                position: 'fixed',
                display: 'block',
                margin: '0',
                zIndex: 2050,
                minWidth: minW + 'px',
                maxWidth: maxW + 'px',
                width: 'auto',
                maxHeight: maxH + 'px',
                overflowY: 'auto',
                boxShadow: '0 8px 24px rgba(15, 23, 42, 0.16)',
                borderColor: '#cbd5e1',
                left: '0px',
                top: '0px',
                bottom: 'auto',
                right: 'auto',
                transform: 'none'
            });

            const menuWidth = $menu.outerWidth() || minW;
            let leftPos = rect.left;
            if (leftPos + menuWidth > vw - 12) {
                leftPos = Math.max(12, vw - menuWidth - 12);
            }
            if (leftPos < 12) leftPos = 12;

            if (openAbove) {
                $menu.css({
                    left: leftPos + 'px',
                    top: 'auto',
                    bottom: (vh - rect.top + 2) + 'px'
                });
            } else {
                $menu.css({
                    left: leftPos + 'px',
                    top: (rect.bottom + 2) + 'px',
                    bottom: 'auto'
                });
            }

            window._activeResepDropdown = {
                inputEl: inputEl,
                $listContainer: $listContainer
            };
        };

        (function bindResepDropdownReposition() {
            if (window._resepDropdownRepositionBound) return;
            window._resepDropdownRepositionBound = true;

            const reposition = function (ev) {
                const active = window._activeResepDropdown;
                if (!active || !active.inputEl || !active.$listContainer || !active.$listContainer.is(':visible')) {
                    return;
                }
                // Jangan reposisikan ulang ketika user sedang scroll di dalam menu dropdown itu sendiri
                if (ev && ev.target && active.$listContainer[0] && active.$listContainer[0].contains(ev.target)) {
                    return;
                }
                window.positionResepDropdown(active.inputEl, active.$listContainer);
            };

            window.addEventListener('scroll', reposition, true);
            window.addEventListener('resize', reposition, false);
        })();

        function cariObatRacikan(obat, no, event) {
            let $list = $('.list_obat_' + no);
            const kdBangsal = $('#formInfoPasienResep').find('input[name="kd_bangsal"]').val();
            const statusLanjut = $('#formInfoPasienResep').find('input[name="status_lanjut"]').val();
            const gudang = kdBangsal || (statusLanjut === 'ranap' ? 'RM' : 'RM7');
            const cariKandungan = $('#formInfoPasienResep').find('input[name="cari_kandungan"]').val() || ($('#modalSoapUgd').hasClass('show') ? 1 : 0);
            // Handle navigasi panah & enter
            if (event) {
                let $items = $list.find('.dropdown-item');
                let $active = $list.find('.dropdown-item.active');
                let index = $items.index($active);

                if (event.key === "ArrowDown") {
                    event.preventDefault();
                    if (index < $items.length - 1) {
                        $items.removeClass('active');
                        $items.eq(index + 1).addClass('active');
                    } else {
                        $items.removeClass('active');
                        $items.eq(0).addClass('active');
                    }
                    return;
                } else if (event.key === "ArrowUp") {
                    event.preventDefault();
                    if (index > 0) {
                        $items.removeClass('active');
                        $items.eq(index - 1).addClass('active');
                    } else {
                        $items.removeClass('active');
                        $items.eq($items.length - 1).addClass('active');
                    }
                    return;
                } else if (event.key === "Enter") {
                    event.preventDefault();
                    if ($active.length) {
                        $active.parent().trigger('click');
                    }
                    return;
                }
            }

            // Ajax pencarian obat
            $.ajax({
                url: '/erm/obat/cari',
                data: {
                    'nama': obat.value,
                    'gudang': gudang,
                    'cari_kandungan': cariKandungan,
                },
                success: function (response) {
                    let html = `
                            <ul class="dropdown-menu show" style="font-size:12px;">
                            `;

                    response.data.forEach(data => {
                        if (data && data.status != "0") {
                            data.gudang_barang.forEach(item => {
                                const stok = parseInt(item.stok);
                                if (stok > 0) {
                                    html += `
                    <li data-id="${data.kode_brng}"
                        data-stok="${stok}"
                        data-kapasitas="${data.kapasitas}"
                        data-nama="${data.nama_brng}"
                        data-harga="${data.ralan}"
                        onclick="setObat(this, ${no})">
                        <a class="dropdown-item" href="javascript:void(0)" style="overflow:hidden">
                            ${data.nama_brng} -
                            <span class="text-primary">
                                Rp. ${toRupiah(data.ralan)}
                                <i><b>Stok (${stok})</b></i>
                            </span><br/>
                            <span class="text-disable" style="font-size:9px;color:#8b8b8b">
                                Kandungan : ${data.letak_barang}
                            </span>
                        </a>
                    </li>
                `;
                                } else {
                                    html += `
                    <li class="disable"
                        data-id="${data.kode_brng}"
                        data-kapasitas="${data.kapasitas}"
                        data-nama="${data.nama_brng}"
                        data-harga="${data.ralan}"
                        onclick="setObat(this, ${no})">
                        <a class="dropdown-item" href="javascript:void(0)" style="overflow:hidden;color:red">
                            ${data.nama_brng} - Rp. ${toRupiah(data.ralan)} -
                            <b>Stok Kosong</b>
                            <br/>
                            <span class="text-disable" style="font-size:9px;color:#8b8b8b">
                                Kandungan : ${data.letak_barang}
                            </span>
                        </a>
                    </li>
                `;
                                }
                            });
                        }
                    });

                    html += `</ul>`;
                    $list.html(html).show();
                    if (typeof window.positionResepDropdown === 'function') {
                        window.positionResepDropdown(obat, $list);
                    }

                }
            });
        }



        function hitungJumlahObat(kps, p1, p2, jumlah) {
            // jumlah = $('.jml_dr').val();
            kandungan = parseFloat(kps) * (parseFloat(p1) / parseFloat(p2));
            jml_obat = (parseFloat(kandungan) * parseFloat(jumlah)) / parseFloat(kps)
            return parseFloat(jml_obat).toFixed(2);
        }

        function hitungObatRacik(no) {

            kps = $('#kps' + no).val();
            p2 = $('#p2' + no).val();
            p1 = $('#p1' + no).val();
            jumlah = $('.jml_dr').val();

            if (p1 != 0 && p2 != 0) {
                kandungan = parseFloat(kps) * (parseFloat(p1) / parseFloat(p2));
                jml_obat = (parseFloat(kandungan) * parseFloat(jumlah)) / parseFloat(kps)
                $('#kandungan' + no).val(kandungan.toFixed(1));
                $('#jml_obat' + no).val(jml_obat.toFixed(1));
            }

        }

        function setNilaiPembagi(e) {
            console.log('pembagi ===', e);

            pembagi = $(e).val();
            if (pembagi == '' || pembagi == 0) {
                $(e).val(1);
            }

        }

        function setObat(param, no) {
            const nama = $(param).data('nama');
            const kode_brng = $(param).data('id');
            const kps = $(param).data('kapasitas');
            const jumlahRacikan = $('input[name="jml_dr"]').val();
            const harga = $(param).data('harga');
            const subTotal = (harga * jumlahRacikan);
            $('.nama_obat_' + no).val(nama);
            $('#kode_brng' + no).val(kode_brng)
            $('#labelHargaBarang' + no).text(formatCurrency(harga)).data('number', harga)
            $('#labelSubTotalBarang' + no).text(formatCurrency(subTotal)).data('number', subTotal)
            $('#kps' + no).val(kps)
            $('#p1' + no).val(1)
            $('#p2' + no).val(1)
            $('#jml_obat' + no).val(jumlahRacikan)
            $('#kandungan' + no).val(kps)
            $('#stok' + no).val($(param).data('stok'))
            $('.list_obat_' + no).fadeOut()

            subtotalRacikan(no)
        }

        function ambilTemplateRacikan(kd_dokter = '', nm_racik = '', id = '') {
            let template = '';
            $.ajax({
                url: '/erm/resep/racik/template/ambil',
                async: false,
                data: {
                    id: id,
                    kd_dokter: kd_dokter,
                    nm_racik: nm_racik,
                },
                success: function (response) {
                    res = response;
                }
            })
            template = res;
            return template;
        }


        function getTemplateRacikan(kd_dokter = '', nm_racik = '', id = '') {
            let template = $.ajax({
                url: '/erm/resep/racik/template/ambil',
                data: {
                    id: id,
                    kd_dokter: kd_dokter,
                    nm_racik: nm_racik,
                }
            })
            return template;
        }

        function hapusResepRacikan(no_resep, no_racik) {
            let racikan = $.ajax({
                url: '/erm/resep/racik/hapus',
                data: {
                    _token: "{{ csrf_token() }}",
                    no_resep: no_resep,
                    no_racik: no_racik,
                },
                method: 'DELETE',
            });

            return racikan;
        }


        function getPeserta(noka, tglSep = '') {
            let tanggal = tglSep ? tglSep : "{{ date('Y-m-d') }}";
            let peserta = $.ajax({
                beforeSend: function () {
                    swal.fire({
                        title: 'Sedang mengabil data peserta',
                        text: 'Mohon Tunggu',
                        showConfirmButton: false,
                        didOpen: () => {
                            swal.showLoading();
                        }
                    })
                },
                url: '/erm/bridging/peserta/noka/' + noka + '/' + tanggal,
                dataType: 'JSON',
                method: 'GET',
                success: function (response) {
                    if (response.metaData.code == 200 && response.metaData.message == 'OK') {
                        swal.fire({
                            title: 'Berhasil',
                            text: 'Data menampilkan data peserta',
                            showConfirmButton: false,
                            icon: 'success',
                            timer: 500,
                        })

                    } else {
                        swal.fire({
                            title: 'Tidak Ditemukam',
                            text: 'Pasien tidak terdaftar sebagai peserta BPJS / ' + response.metaData.message,
                            showConfirmButton: true,
                            icon: 'error',
                        })
                    }
                },
                error: (request) => {
                    alertSessionExpired(request.status)
                },
            });

            return peserta;
        }

        // Global Fullscreen Image Viewer untuk Gambar Radiologi (full ratio, zoom, rotate, drag, native fullscreen)
        (function() {
            let radScale = 1;
            let radRotate = 0;
            let radTx = 0;
            let radTy = 0;
            let isDragging = false;
            let dragStartX = 0;
            let dragStartY = 0;

            function ensureRadiologiViewerDom() {
                let viewer = document.getElementById('ermRadiologiFullscreenViewer');
                if (viewer) return viewer;

                const style = document.createElement('style');
                style.textContent = `
                    #ermRadiologiFullscreenViewer {
                        display: none;
                        position: fixed;
                        inset: 0;
                        z-index: 20100;
                        background: rgba(2, 6, 23, 0.96);
                        flex-direction: column;
                        user-select: none;
                    }
                    #ermRadiologiFullscreenViewer.is-open {
                        display: flex;
                    }
                    #ermRadiologiFullscreenViewer .rad-fs-toolbar {
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        gap: 10px;
                        padding: 10px 16px;
                        background: rgba(15, 23, 42, 0.92);
                        border-bottom: 1px solid rgba(148, 163, 184, 0.2);
                        color: #f8fafc;
                        flex-wrap: wrap;
                    }
                    #ermRadiologiFullscreenViewer .rad-fs-title {
                        font-size: 13.5px;
                        font-weight: 600;
                        color: #f8fafc;
                        overflow: hidden;
                        text-overflow: ellipsis;
                        white-space: nowrap;
                        max-width: 45vw;
                    }
                    #ermRadiologiFullscreenViewer .rad-fs-stage {
                        flex: 1;
                        min-height: 0;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        overflow: hidden;
                        position: relative;
                        cursor: grab;
                    }
                    #ermRadiologiFullscreenViewer .rad-fs-stage.is-dragging {
                        cursor: grabbing;
                    }
                    #ermRadiologiFullscreenViewer .rad-fs-img {
                        max-width: 96%;
                        max-height: 94%;
                        width: auto;
                        height: auto;
                        object-fit: contain;
                        transition: transform 0.12s ease-out;
                        transform-origin: center center;
                        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.6);
                    }
                    #ermRadiologiFullscreenViewer .rad-fs-stage.is-dragging .rad-fs-img {
                        transition: none;
                    }
                `;
                document.head.appendChild(style);

                viewer = document.createElement('div');
                viewer.id = 'ermRadiologiFullscreenViewer';
                viewer.innerHTML = `
                    <div class="rad-fs-toolbar">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                            <i class="bi bi-radioactive text-info"></i>
                            <span class="rad-fs-title" id="radFsTitle">Gambar Radiologi</span>
                            <span class="badge bg-secondary" id="radFsZoomBadge">100%</span>
                        </div>
                        <div class="d-flex align-items-center gap-1 flex-wrap">
                            <button type="button" class="btn btn-sm btn-outline-light" id="radFsZoomOut" title="Perkecil"><i class="bi bi-zoom-out"></i></button>
                            <button type="button" class="btn btn-sm btn-outline-light" id="radFsZoomIn" title="Perbesar"><i class="bi bi-zoom-in"></i></button>
                            <button type="button" class="btn btn-sm btn-outline-light" id="radFsRotateLeft" title="Putar Kiri"><i class="bi bi-arrow-counterclockwise"></i></button>
                            <button type="button" class="btn btn-sm btn-outline-light" id="radFsRotateRight" title="Putar Kanan"><i class="bi bi-arrow-clockwise"></i></button>
                            <button type="button" class="btn btn-sm btn-outline-light" id="radFsReset" title="Reset Tampilan"><i class="bi bi-aspect-ratio"></i> Reset</button>
                            <button type="button" class="btn btn-sm btn-outline-info" id="radFsNativeToggle" title="Layar Penuh Browser"><i class="bi bi-arrows-fullscreen"></i> Fullscreen</button>
                            <a href="#" target="_blank" rel="noopener" class="btn btn-sm btn-outline-light" id="radFsOpenTab" title="Buka di Tab Baru"><i class="bi bi-box-arrow-up-right"></i></a>
                            <button type="button" class="btn btn-sm btn-danger ms-1" id="radFsClose" title="Tutup (Esc)"><i class="bi bi-x-lg"></i> Tutup</button>
                        </div>
                    </div>
                    <div class="rad-fs-stage" id="radFsStage">
                        <img src="" alt="Gambar Radiologi" class="rad-fs-img" id="radFsImg" draggable="false">
                    </div>
                `;
                document.body.appendChild(viewer);

                const applyTransform = () => {
                    const img = document.getElementById('radFsImg');
                    const badge = document.getElementById('radFsZoomBadge');
                    if (img) {
                        img.style.transform = `translate(${radTx}px, ${radTy}px) scale(${radScale}) rotate(${radRotate}deg)`;
                    }
                    if (badge) {
                        badge.textContent = `${Math.round(radScale * 100)}%`;
                    }
                };

                const resetTransform = () => {
                    radScale = 1;
                    radRotate = 0;
                    radTx = 0;
                    radTy = 0;
                    applyTransform();
                };

                viewer._applyTransform = applyTransform;
                viewer._resetTransform = resetTransform;

                document.getElementById('radFsZoomIn').addEventListener('click', () => {
                    radScale = Math.min(5, +(radScale + 0.25).toFixed(2));
                    applyTransform();
                });
                document.getElementById('radFsZoomOut').addEventListener('click', () => {
                    radScale = Math.max(0.5, +(radScale - 0.25).toFixed(2));
                    applyTransform();
                });
                document.getElementById('radFsRotateLeft').addEventListener('click', () => {
                    radRotate = (radRotate - 90) % 360;
                    applyTransform();
                });
                document.getElementById('radFsRotateRight').addEventListener('click', () => {
                    radRotate = (radRotate + 90) % 360;
                    applyTransform();
                });
                document.getElementById('radFsReset').addEventListener('click', resetTransform);
                document.getElementById('radFsClose').addEventListener('click', () => window.closeRadiologiFullscreen());

                document.getElementById('radFsNativeToggle').addEventListener('click', () => {
                    if (!document.fullscreenElement) {
                        if (viewer.requestFullscreen) viewer.requestFullscreen().catch(() => {});
                    } else if (document.exitFullscreen) {
                        document.exitFullscreen().catch(() => {});
                    }
                });

                const stage = document.getElementById('radFsStage');
                stage.addEventListener('wheel', (e) => {
                    e.preventDefault();
                    const delta = e.deltaY < 0 ? 0.15 : -0.15;
                    radScale = Math.max(0.5, Math.min(5, +(radScale + delta).toFixed(2)));
                    applyTransform();
                }, { passive: false });

                stage.addEventListener('mousedown', (e) => {
                    if (e.target === stage) {
                        window.closeRadiologiFullscreen();
                        return;
                    }
                    isDragging = true;
                    dragStartX = e.clientX - radTx;
                    dragStartY = e.clientY - radTy;
                    stage.classList.add('is-dragging');
                });
                window.addEventListener('mousemove', (e) => {
                    if (!isDragging) return;
                    radTx = e.clientX - dragStartX;
                    radTy = e.clientY - dragStartY;
                    applyTransform();
                });
                window.addEventListener('mouseup', () => {
                    if (!isDragging) return;
                    isDragging = false;
                    stage.classList.remove('is-dragging');
                });

                return viewer;
            }

            window.openRadiologiFullscreen = function(url, title = 'Gambar Radiologi') {
                if (!url) return;
                const viewer = ensureRadiologiViewerDom();
                const img = document.getElementById('radFsImg');
                const titleEl = document.getElementById('radFsTitle');
                const openTab = document.getElementById('radFsOpenTab');

                if (img) img.src = url;
                if (titleEl) titleEl.textContent = title || 'Gambar Radiologi';
                if (openTab) openTab.href = url;
                if (typeof viewer._resetTransform === 'function') viewer._resetTransform();

                viewer.classList.add('is-open');
            };

            window.closeRadiologiFullscreen = function() {
                const viewer = document.getElementById('ermRadiologiFullscreenViewer');
                if (!viewer) return;
                if (document.fullscreenElement === viewer && document.exitFullscreen) {
                    document.exitFullscreen().catch(() => {});
                }
                viewer.classList.remove('is-open');
            };
        })();

        function formatAlamatHeaderPasien(pasien) {
            if (!pasien || typeof pasien !== 'object') {
                return { shortText: '', fullText: '' };
            }
            const cleanPart = (val) => {
                const s = (val === null || val === undefined) ? '' : String(val).trim();
                if (!s || s === '-' || s === '--') return '';
                return s;
            };

            const jalan = cleanPart(pasien.alamat);
            const kel = cleanPart(pasien.kel?.nm_kel || pasien.kelurahan?.nm_kel);
            const kec = cleanPart(pasien.kec?.nm_kec || pasien.kecamatan?.nm_kec);
            const kab = cleanPart(pasien.kab?.nm_kab || pasien.kabupaten?.nm_kab);

            const shortParts = [];
            if (kel) shortParts.push(kel);
            if (kec && (!kel || kec.toLowerCase() !== kel.toLowerCase())) {
                shortParts.push(kec);
            }
            const shortText = shortParts.length > 0 ? shortParts.join(', ') : jalan;

            const fullParts = [];
            if (jalan) fullParts.push(jalan);
            const jalanLower = jalan.toLowerCase();
            if (kel && !jalanLower.includes(kel.toLowerCase())) {
                fullParts.push('Ds/Kel. ' + kel);
            }
            if (kec && !jalanLower.includes(kec.toLowerCase())) {
                fullParts.push('Kec. ' + kec);
            }
            if (kab && !jalanLower.includes(kab.toLowerCase())) {
                fullParts.push(kab);
            }
            const fullText = fullParts.length > 0 ? fullParts.join(', ') : shortText;

            return { shortText, fullText };
        }

        function showModalStatusBpjs(p, options = {}) {
            if (!p) return;
            const isAktif = String(p.statusPeserta?.kode) === '0';
            const statusKet = p.statusPeserta?.keterangan || (isAktif ? 'AKTIF' : 'NON AKTIF');
            const statusColor = isAktif ? '#16a34a' : '#dc2626';
            const isUmum = !!options.is_umum;
            const sourceLabel = options.sourceLabel || 'No. Kartu';
            const infoUmumBanner = (isAktif && isUmum)
                ? `<div class="alert alert-info py-2 px-3 small text-start mb-2"><i class="bi bi-info-circle-fill me-1"></i>Pasien terdaftar <strong>UMUM</strong>, namun kepesertaan BPJS Kesehatan <strong>AKTIF</strong> (dicek via ${sourceLabel}).</div>`
                : '';

            Swal.fire({
                title: 'Status Kepesertaan BPJS Kesehatan',
                width: 540,
                html: `
                    ${infoUmumBanner}
                    <table class="table table-sm table-bordered text-start small mb-0">
                        <tr><th width="38%">Nama Peserta</th><td>${p.nama || '-'} (${p.sex === 'L' ? 'Laki-laki' : 'Perempuan'})</td></tr>
                        <tr><th>Status</th><td><strong style="color:${statusColor}">${statusKet}</strong></td></tr>
                        <tr><th>No. Kartu / NIK</th><td>${p.noKartu || '-'} / ${p.nik || '-'}</td></tr>
                        <tr><th>Hak Kelas</th><td>${p.hakKelas ? `${p.hakKelas.kode}. ${p.hakKelas.keterangan}` : '-'}</td></tr>
                        <tr><th>Jenis Peserta</th><td>${p.jenisPeserta ? `${p.jenisPeserta.kode}. ${p.jenisPeserta.keterangan}` : '-'}</td></tr>
                        <tr><th>Faskes Tingkat 1</th><td>${p.provUmum ? `${p.provUmum.kdProvider}. ${p.provUmum.nmProvider}` : '-'}</td></tr>
                        <tr><th>TMT / TAT</th><td>${p.tglTMT ? formatTanggal(p.tglTMT) : '-'} s/d ${p.tglTAT ? formatTanggal(p.tglTAT) : '-'}</td></tr>
                    </table>
                `,
                confirmButtonText: 'Tutup',
            });
        }

        function getPesertaDetail(noka, tglSep) {
            getPeserta(noka, tglSep).done(function (response) {
                const p = response?.response?.peserta || (response?.response && typeof response.response === 'object' ? Object.values(response.response)[0] : null);
                if (response?.metaData?.code == 200 && p) {
                    showModalStatusBpjs(p);
                } else {
                    Swal.fire('Tidak Ditemukan di BPJS', response?.metaData?.message || 'Data kepesertaan BPJS tidak ditemukan.', 'info');
                }
            })
        }
        $('#modalPesertaBpjs').on('bs.modal.hidden', function () {
            $('.namaPeserta').text('');
            $('.nikPeserta').text('');
            $('.tglLahirPeserta').text('');
            $('.nokaPeserta').text('');
            $('.nokaPeserta').text('');
            $('.pisaPeserta').text('');
            $('.teleponPeserta').text('');
            $('.kelasPeserta').text('');
            $('.jenisPeserta').text('');
            $('.fktpPeserta').text('');
            $('.tglKartuPeserta').text('');
            $('.tglTMTpeserta').text('');
            $('.tglTATpeserta').text('');
            $('.umurSekarangPeserta').text('');
            $('.umurPelayananPeserta').text('');
        });



        function getRiwayatPasien(no_rkm_medis, sortir = '', mode = 'ringkas') {
            const riwayat = $.get('/erm/registrasi/riwayat', {
                no_rkm_medis: no_rkm_medis,
                sortir: sortir,
                mode: mode
            })
            return riwayat;
        }

        function getJam() {
            const waktu = new Date();
            jam = waktu.getHours() >= 10 ? waktu.getHours() : '0' + waktu.getHours();
            menit = waktu.getMinutes() >= 10 ? waktu.getMinutes() : '0' + waktu.getMinutes();
            detik = waktu.getSeconds() >= 10 ? waktu.getSeconds() : '0' + waktu.getSeconds();
            return `${jam}:${menit}:${detik}`;
        }





        function getListAsmedRajalKandungan(no_rkm_medis) {
            const asmed = $.ajax({
                url: `/erm/poliklinik/asmed/kandungan/riwayat/${no_rkm_medis}`,
                method: 'GET',
                error: (request) => {
                    alertSessionExpired(request.status)
                },
            })
            return asmed;
        }


        function getLaporanOperasi(no_rawat) {
            const laporan = $.get('/erm/operasi/laporan/detail', {
                no_rawat: no_rawat,
            });
            return laporan
        }

        function listAsmedRajalKandungan(data) {
            $('#listAsmedKandungan').empty()
            $.map(data, (a) => {
                html = `<div class="mb-3 col-lg-3 col-md-4 col-sm-12">
                       <div class="card card-shadow">
                        <p class="card-header" style="font-size:12px">Tgl. Asesmen ${formatTanggal(a.tanggal)} ${a.tanggal.split(' ')[1]} </p>
                        <div class="card-body">
                            <h6 class="card-title">${a.dokter.nm_dokter}</h6>
                            <p class="card-text"><b>(${a.reg_periksa.no_rkm_medis} ) - ${a.reg_periksa.pasien.nm_pasien} </b> <br> ${a.no_rawat} <br/> Tgl. Periksa ${formatTanggal(a.reg_periksa.tgl_registrasi)}</p>
                            <a href="{{ url('/poliklinik/asmed/kandungan/print') }}/${textRawat(a.no_rawat, '-')}" target="_blank" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i> Lihat</a>
                            <a href="javascript:void(0)" onclick="setAsmedRajalKandungan('${a.no_rawat}')" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Edit</a>
                            </div>
                            </div>
                         </div>`
                $('#listAsmedKandungan').append(html)
            })
        }

        function getAsmedRanapKandungan(noRawat) {
            const asmedKebidanan = $.ajax({
                url: '/erm/asmed/ranap/kandungan/' + textRawat(noRawat, '-'),
                dataType: 'JSON',
                method: 'GET',
                error: (request) => {
                    alertSessionExpired(request.status)
                },
            });

            return asmedKebidanan;
        }

        function getAsmedRanapAnak(noRawat) {
            const asmed = $.ajax({
                url: '/erm/asmed/ranap/anak/' + textRawat(noRawat, '-'),
                dataType: 'JSON',
                method: 'GET',
                error: (request) => {
                    alertSessionExpired(request.status)
                },
            })

            return asmed;
        }

        function getAsmedUgd(no_rawat) {
            const txtNoRawat = textRawat(no_rawat, '-');
            const asmed = $.get(`/erm/ugd/asesmen/medis/${txtNoRawat}`).fail((request) => {
                alertSessionExpired(request.status)
            })
            return asmed;
        }

        @php
            $__ermLoginPegawai = session()->get('pegawai');
            $__ermLoginNik = trim((string) ($__ermLoginPegawai->nik ?? ''));
            $__ermIsDokter = $__ermLoginNik !== '' && (
                !empty($__ermLoginPegawai->dokter)
                || \App\Models\Dokter::where('kd_dokter', $__ermLoginNik)->exists()
            );
        @endphp
        window.ERM_LOGIN_NIK = @json($__ermLoginNik);
        window.ERM_IS_DOKTER_LOGIN = @json($__ermIsDokter);

        window.renderAsmedVerifBanner = function(containerSelector, jenisAsesmen, response) {
            const $box = $(containerSelector);
            if (!$box.length) return;

            if (!response || typeof response !== 'object' || !response.no_rawat) {
                $box.addClass('d-none').empty();
                return;
            }

            const esc = (s) => String(s ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');

            const fmtWaktu = (w) => {
                if (!w || String(w).startsWith('0000')) return '-';
                const str = String(w).replace('T', ' ').slice(0, 19);
                const parts = str.split(' ');
                const d = (parts[0] || '').split('-');
                const tgl = d.length === 3 ? `${d[2]}-${d[1]}-${d[0]}` : (parts[0] || '');
                const jam = parts[1] ? parts[1].slice(0, 5) : '';
                return jam ? `${tgl} ${jam} WIB` : tgl;
            };

            const verif = response.verifikasi || null;
            const noRawat = response.no_rawat;
            const kdDokAsmed = String(response.kd_dokter || '').trim();
            const nmDokAsmed = response.dokter?.nm_dokter || kdDokAsmed || '-';
            const kdDpjp = String(response.reg_periksa?.kd_dokter || '').trim();
            const nmDpjp = response.reg_periksa?.dokter?.nm_dokter || '';

            if (verif && (verif.waktu_verif || verif.tgl_verif || verif.kd_dokter)) {
                const nmValidator = verif.dokter?.nm_dokter || verif.nm_dokter || verif.kd_dokter || '-';
                const waktuStr = verif.waktu_verif
                    ? fmtWaktu(verif.waktu_verif)
                    : fmtWaktu(`${verif.tgl_verif || ''} ${verif.jam_verif || ''}`.trim());
                const catatanHtml = verif.catatan
                    ? `<div class="mt-1 text-dark">Catatan Verifikasi: <strong>${esc(verif.catatan)}</strong></div>`
                    : '';

                $box.removeClass('d-none').html(`
                    <div class="alert alert-success border-success py-2 px-3 mb-0 d-flex align-items-center justify-content-between flex-wrap gap-2 shadow-sm">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-patch-check-fill fs-5 text-success mt-0.5"></i>
                            <div style="font-size:12px;">
                                <div class="fw-bold text-success">
                                    Status Verifikasi Dokter: Telah Diverifikasi &amp; Ditandatangani Elektronik
                                </div>
                                <div class="text-dark">
                                    Dokter Validator: <strong>${esc(nmValidator)}</strong>
                                    &bull; Waktu Verifikasi: <strong class="font-monospace">${esc(waktuStr)}</strong>
                                </div>
                                ${catatanHtml}
                            </div>
                        </div>
                        <span class="badge bg-success px-2.5 py-1.5" style="font-size:11px;">
                            <i class="bi bi-check-circle-fill me-1"></i>TERVERIFIKASI
                        </span>
                    </div>
                `);
                return;
            }

            const loginNik = String(window.ERM_LOGIN_NIK || '').trim();
            const canVerify = !!window.ERM_IS_DOKTER_LOGIN && loginNik !== '' && (loginNik === kdDokAsmed || loginNik === kdDpjp);
            const dpjpInfo = (nmDpjp && kdDpjp && kdDpjp !== kdDokAsmed)
                ? ` &bull; DPJP: <strong>${esc(nmDpjp)}</strong>`
                : '';

            const actionBtn = canVerify
                ? `<button type="button" class="btn btn-success btn-sm fw-bold px-3 shadow-sm"
                        onclick="verifikasiAsmedDariForm('${esc(containerSelector)}', '${esc(jenisAsesmen)}', '${esc(noRawat)}')">
                        <i class="bi bi-patch-check-fill me-1"></i>Verifikasi &amp; TTD Sekarang
                   </button>`
                : `<span class="badge bg-warning text-dark border border-warning-subtle px-2.5 py-1.5" style="font-size:11px;">
                        <i class="bi bi-hourglass-split me-1"></i>MENUNGGU VERIFIKASI DOKTER
                   </span>`;

            $box.removeClass('d-none').html(`
                <div class="alert alert-warning border-warning py-2 px-3 mb-0 d-flex align-items-center justify-content-between flex-wrap gap-2 shadow-sm">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-exclamation-circle-fill fs-5 text-warning mt-0.5"></i>
                        <div style="font-size:12px;" class="text-dark">
                            <div class="fw-bold text-warning-emphasis">
                                Status Verifikasi Dokter: Belum Diverifikasi
                            </div>
                            <div>
                                Dokter Pemeriksa: <strong>${esc(nmDokAsmed)}</strong>${dpjpInfo}
                            </div>
                        </div>
                    </div>
                    <div>${actionBtn}</div>
                </div>
            `);
        };

        window.verifikasiAsmedDariForm = function(containerSelector, jenisAsesmen, noRawat) {
            if (!noRawat || !jenisAsesmen) return;

            Swal.fire({
                title: 'Verifikasi & TTD Elektronik Asesmen Medis?',
                html: `
                    <div class="text-start small">
                        <p class="mb-2">Anda akan menandatangani dan memverifikasi asesmen medis untuk No. Rawat <strong class="font-monospace">${noRawat}</strong>.</p>
                        <label class="form-label fw-semibold mb-1">Catatan Verifikasi (Opsional):</label>
                        <textarea id="swalAsmedVerifCatatan" class="form-control form-control-sm" rows="2" placeholder="Tuliskan catatan bila perlu..."></textarea>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#15803d',
                confirmButtonText: '<i class="bi bi-patch-check-fill me-1"></i>Ya, Verifikasi',
                cancelButtonText: 'Batal',
                preConfirm: () => {
                    return document.getElementById('swalAsmedVerifCatatan')?.value || '';
                }
            }).then((result) => {
                if (!result.isConfirmed) return;

                $.post("{{ route('verif-asesmen-medis.verifikasi') }}", {
                    _token: "{{ csrf_token() }}",
                    no_rawat: noRawat,
                    jenis_asesmen: jenisAsesmen,
                    catatan: result.value || '',
                }).done((res) => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Terverifikasi!',
                        text: res.message || 'Asesmen medis berhasil diverifikasi.',
                        timer: 1600,
                        showConfirmButton: false,
                    });

                    if (typeof res.new_count !== 'undefined') {
                        $('#textCountVerifAsmed').text(res.new_count);
                        if (parseInt(res.new_count, 10) <= 0) {
                            $('#alertVerifAsesmenMedis').fadeOut(250);
                        }
                    }

                    window.renderAsmedVerifBanner(containerSelector, jenisAsesmen, {
                        no_rawat: noRawat,
                        verifikasi: res.data || {
                            waktu_verif: new Date().toISOString().slice(0, 19).replace('T', ' '),
                            nm_dokter: "{{ session()->get('pegawai')->nama ?? '' }}",
                            catatan: result.value || '',
                        }
                    });
                }).fail((xhr) => {
                    Swal.fire('Gagal Verifikasi', xhr.responseJSON?.message || 'Gagal memverifikasi asesmen medis.', 'error');
                });
            });
        };

        function getAskepRanapAnak(no_rawat) {
            const askep = $.ajax({
                url: '/erm/ranap/askep/anak',
                method: 'GET',
                data: {
                    no_rawat: no_rawat,
                },
            })

            return askep;
        }

        function getAskepUgd(no_rawat) {
            const askep = $.get('/erm/ugd/asesmen/keperawatan', {
                no_rawat: no_rawat
            });

            return askep;
        }

        function getTriase(no_rawat) {
            const triase = $.get('/erm/triase/get', {
                no_rawat: no_rawat
            });
            return triase;
        }

        function getAskepRalanAnak(no_rawat) {
            const askep = $.get('/erm/poliklinik/askep/anak/detail', {
                no_rawat: no_rawat
            });
            return askep;
        }

        function getAskepRalanKandungan(no_rawat) {
            const askep = $.get(`/erm/poliklinik/askep/kebidanan/${textRawat(no_rawat)}`);
            return askep;
        }

        function getAskepRanapKandungan(no_rawat) {
            const askep = $.get('/erm/ranap/askep/kandungan', {
                no_rawat: no_rawat
            });
            return askep;
        }

        function getAskepRanapNeonatus(no_rawat) {
            const askep = $.get('/erm/ranap/askep/neonatus', {
                no_rawat: no_rawat
            });
            return askep;
        }

        function notifSend(topics, title, body, no_rawat, kategori) {
            $.ajax({
                url: APIURL + '/notification/send',
                data: {
                    "topic": topics,
                    "title": title,
                    "body": body,
                    "data": {
                        "no_rawat": no_rawat,
                        "kategori": kategori,
                    }
                },
                method: 'POST',
                dataType: 'JSON',
                error: (request) => {
                    console.log(request);
                },
                success: (response) => {
                    console.log(response);
                }
            });
        }

        function renderListsAsesmenNyeri(tgl_lahir, tgl_daftar, no_rawat) {

            const umur = hitungUmurDaftar(tgl_lahir, tgl_daftar)

            const totalHari = Number((umur.tahun * 365)) + Number((umur.bulan * 28)) + Number(umur.hari)
            let list = '';
            if (totalHari <= 28) {
                list = `<li><a class="dropdown-item" href="javascript:void(0)" onclick="showModalAsesmenNyeriNeonatus('${no_rawat}')"><i class="bi bi-emoji-expressionless text-danger me-1"></i> Asesmen Nyeri Neonatus</a></li>`;
            } else if (totalHari <= 3 * 365) {
                // Batita
                list = `<li><a class="dropdown-item" href="javascript:void(0)" onclick="showModalAsesmenNyeriBatita('${no_rawat}')"><i class="bi bi-emoji-smile text-warning me-1"></i> Asesmen Nyeri Anak</a></li>`;
            } else if (totalHari <= 7 * 365) {
                // Balita
                list = `<li><a class="dropdown-item" href="javascript:void(0)" onclick="showModalAsesmenNyeriBalita('${no_rawat}')"><i class="bi bi-emoji-smile text-warning me-1"></i> Asesmen Nyeri Anak</a></li>`;
            } else if (totalHari <= 13 * 365) {
                // Anak
                list = `<li><a class="dropdown-item" href="javascript:void(0)" onclick="showModalAsesmenNyeriAnak('${no_rawat}')"><i class="bi bi-emoji-smile text-warning me-1"></i> Asesmen Nyeri Anak</a></li>`;
            } else {
                // Dewasa
                list = `<li><a class="dropdown-item" href="javascript:void(0)" onclick="showModalAsesmenNyeriDewasa('${no_rawat}')"><i class="bi bi-emoji-frown text-warning me-1"></i> Asesmen Nyeri Dewasa</a></li>`;
            }

            return list;
        }

        function formatCurrency(number) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0,
            }).format(number);
        }

        function formatFloat(number) {
            return new Intl.NumberFormat('id-ID', {
                style: 'decimal',
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(number);
        }

        function floatWithCommas(x) {
            return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }

        function floatWithDot(x) {
            return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
        $('.select2').select2({})

        function renderInfectionAlertRow(container, alertData, no_rkm_medis = null) {

            if (!alertData || alertData.infection_alert !== true) {
                return;
            }

            const badgeClass = alertData.highest_risk === 'MODERATE'
                ? 'badge-warning'
                : 'badge-danger';

            const title = alertData.highest_risk === 'MODERATE'
                ? '⚠️ Risiko Infeksi Sedang'
                : '⚠️Risiko Infeksi Tinggi';

            let html = `
        <div class="alert alert-danger p-2" style="cursor: pointer" onclick="showLabInfectionAlert('${no_rkm_medis}')">
            <strong>${title}</strong>
        </div>`;
            container.html(html);
        }

        function setIconGender(jk) {
            if (jk === 'L') {
                return `<span class="badge bg-info"><i class="bi bi-gender-male "></i></span> `
            }
            return `<span class="badge" style="background-color: #ff6aaf;"><i class="bi bi-gender-female "></i></span> `

        }

        function renderStempelVerifikasi(isVerified) {

            if (!isVerified) {
                return '';
            }

            return `
                        <img
                            src="{{ asset('img/tulbakon.png') }}"
                            width="90"
                            style="
                                padding:10px;
                                position:absolute;
                                top:50%;
                                right:70%;
                                transform:translateY(-50%);
                                opacity:0.4;
                                pointer-events:none;
                                z-index:2;
                            "
                        />
                    `;
        }

        function renderTextWithStempel(content, isVerified) {
            return `
                            <div style="position:relative;">
                                ${renderStempelVerifikasi(isVerified)}

                                <div style="position:relative; z-index:1;">
                                    ${content}
                                </div>
                            </div>
                        `;
        }
        function handleValidationError(request) {
            if (request.status !== 422) return;

            const { responseJSON } = request;
            const errors = responseJSON.errors;

            // Mengambil semua pesan error dan menggabungkannya dengan koma
            const allMessages = Object.values(errors).flat().join(', ');

            Swal.fire({
                icon: 'error',
                title: 'Input Tidak Valid',
                html: `<small class="text-danger">${allMessages}</small>`, // Gunakan 'text' daripada 'html' agar lebih bersih
                confirmButtonText: 'Perbaiki',
            });
        }

    </script>
    <script type="text/javascript" src="{{ asset('js/context-menu/items.js') }}"></script>
    @stack('script')
</body>

</html>