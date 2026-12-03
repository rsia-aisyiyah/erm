@push('style')
    <style>
        #modalSampahSoap .modal-content {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            overflow: hidden;
        }

        #modalSampahSoap .modal-header {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        #modalSampahSoap .modal-header .btn-close {
            margin: 0 0 0 auto !important;
            padding: 8px !important;
            opacity: 0.7;
            transition: opacity 0.2s ease;
        }

        #modalSampahSoap .modal-header .btn-close:hover {
            opacity: 1;
        }

        #modalSampahSoap .modal-body {
            background-color: #f8fafc;
            padding: 16px;
            max-height: calc(85vh - 125px);
            overflow-y: auto;
        }

        #modalSampahSoap .modal-footer {
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            padding: 10px 18px;
        }

        /* Card Sampah SOAP */
        .erm-trash-card {
            background: #ffffff;
            border: 1px solid #fee2e2;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .erm-trash-card:hover {
            border-color: #fca5a5;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.08);
        }

        .erm-trash-card-header {
            background: #fff5f5;
            border-bottom: 1px solid #fee2e2;
            padding: 8px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        .erm-trash-card-body {
            padding: 12px 14px;
        }

        .erm-trash-field-box {
            padding: 8px 10px;
            border-radius: 6px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 11.5px;
            height: 100%;
        }

        .erm-trash-field-title {
            font-weight: 700;
            font-size: 10.5px;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 4px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
    </style>
@endpush

<div class="modal fade" id="modalSampahSoap" tabindex="-1" aria-labelledby="modalSampahSoapLabel" aria-hidden="true" data-bs-backdrop="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                        style="width: 36px; height: 36px; font-size: 18px;">
                        <i class="bi bi-trash3-fill"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h5 class="modal-title fw-bold text-dark fs-6 mb-0" id="modalSampahSoapLabel">
                                Data Pemeriksaan Dihapus (Sampah Audit)
                            </h5>
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-0.5" id="trashSoapCountBadge" style="font-size: 11px;">
                                0 Data
                            </span>
                        </div>
                        <div class="small text-muted mt-0.5">
                            <span><i class="bi bi-person-vcard me-1"></i>No. Rawat: <strong class="text-dark" id="trashSoapNoRawat">-</strong></span>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-close ms-auto flex-shrink-0" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div id="trashSoapList"></div>
            </div>

            <div class="modal-footer d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    <i class="bi bi-shield-check text-success me-1"></i>Data bersumber murni dari rekam jejak Audit Log (<code>rsia_audit_logs</code>) saat data dihapus.
                </small>
                <button type="button" class="btn btn-secondary btn-sm px-3 ms-auto" data-bs-dismiss="modal">
                    <i class="bi bi-x me-1"></i>Tutup
                </button>
            </div>
        </div>
    </div>
</div>

@push('script')
    <script>
        $(document).ready(function() {
            // Pindahkan modal ke direct body agar tidak terjebak dalam stacking context modal induk
            if ($('#modalSampahSoap').parent().prop('tagName') !== 'BODY') {
                $('#modalSampahSoap').appendTo('body');
            }
        });

        // Event listener saat modal sampah akan dibuka
        $(document).on('show.bs.modal', '#modalSampahSoap', function() {
            if ($(this).parent().prop('tagName') !== 'BODY') {
                $(this).appendTo('body');
            }
            const numOpen = $('.modal.show').not(this).length;
            if (numOpen > 0) {
                const zIndex = 1055 + (numOpen * 20);
                $(this).css('z-index', zIndex);
            }
        });

        // Event listener saat modal sampah telah terbuka: sinkronkan overlay backdrop
        $(document).on('shown.bs.modal', '#modalSampahSoap', function() {
            const numOpen = $('.modal.show').not(this).length;
            if (numOpen > 0) {
                const modalZ = 1055 + (numOpen * 20);
                const backdropZ = modalZ - 5;
                $(this).css('z-index', modalZ);
                const backdrops = $('.modal-backdrop');
                if (backdrops.length > 1) {
                    backdrops.last().css('z-index', backdropZ);
                }
            }
        });

        // Event listener saat modal sampah ditutup: pulihkan scroll dan modal-open body
        $(document).on('hidden.bs.modal', '#modalSampahSoap', function() {
            $(this).css('z-index', '');
            if ($('.modal.show').length > 0) {
                $('body').addClass('modal-open');
                // Hapus backdrop yang berlebih jika ada
                const openModals = $('.modal.show');
                const backdrops = $('.modal-backdrop');
                if (backdrops.length > openModals.length) {
                    backdrops.slice(openModals.length).remove();
                }
            }
        });

        function escapeTrashHtml(str) {
            if (!str) return '-';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function updateCountSampahSoap(no_rawat) {
            if (!window.ERM_CAN_ACCESS_AUDIT || !no_rawat) return;
            $.get(`${url}/soap/trash`, { no_rawat: no_rawat }).done(function(res) {
                const count = res ? res.length : 0;
                $('#badgeCountSampah').text(count);
                if (count > 0) {
                    $('#btnLihatTrashSoap').removeClass('btn-outline-secondary').addClass('btn-outline-danger');
                } else {
                    $('#btnLihatTrashSoap').removeClass('btn-outline-danger').addClass('btn-outline-secondary');
                }
            }).fail(function() {
                $('#badgeCountSampah').text('0');
            });
        }

        function bukaModalSampahSoap() {
            if (!window.ERM_CAN_ACCESS_AUDIT) {
                Swal.fire('Akses Ditolak', 'Fitur Sampah Audit Log hanya dapat diakses oleh petugas yang memiliki hak akses Audit Log.', 'warning');
                return;
            }
            const no_rawat = (typeof formInfoPasien !== 'undefined' ? formInfoPasien.find('input[name=no_rawat]').val() : '') ||
                             $('#formSoapRanap input[name=no_rawat]').val() ||
                             (typeof no_rawat_soap !== 'undefined' ? no_rawat_soap : '');

            if (!no_rawat) {
                Swal.fire('Perhatian', 'Nomor Rawat belum dipilih', 'warning');
                return;
            }

            // Pastikan elemen berada di direct body sebelum ditampilkan
            if ($('#modalSampahSoap').parent().prop('tagName') !== 'BODY') {
                $('#modalSampahSoap').appendTo('body');
            }

            $('#trashSoapNoRawat').text(no_rawat);
            $('#trashSoapCountBadge').text('Memuat...');
            $('#trashSoapList').html(`
                <div class="text-center py-5 text-muted">
                    <div class="spinner-border text-danger spinner-border-sm me-2" role="status"></div>
                    <span>Memuat data sampah pemeriksaan dari audit log...</span>
                </div>
            `);

            $('#modalSampahSoap').modal('show');
            loadDataSampahSoap(no_rawat);
        }

        function loadDataSampahSoap(no_rawat) {
            $.get(`${url}/soap/trash`, { no_rawat: no_rawat }).done(function(response) {
                if (!response || !response.length) {
                    $('#trashSoapCountBadge').text('0 Data');
                    $('#badgeCountSampah').text('0');
                    $('#trashSoapList').html(`
                        <div class="text-center py-5">
                            <i class="bi bi-trash3 fs-1 text-secondary opacity-50 d-block mb-2"></i>
                            <h6 class="fw-bold text-dark mb-1">Tidak Ada Data Sampah</h6>
                            <p class="small text-muted mb-0">Tidak ditemukan riwayat pemeriksaan ranap yang dihapus pada pasien ini.</p>
                        </div>
                    `);
                    return;
                }

                $('#trashSoapCountBadge').text(`${response.length} Dihapus`);
                $('#badgeCountSampah').text(response.length);

                let html = '<div class="d-flex flex-column gap-3">';
                response.forEach(function(item) {
                    html += renderCardSampahSoap(item);
                });
                html += '</div>';

                $('#trashSoapList').html(html);
            }).fail(function(err) {
                $('#trashSoapCountBadge').text('Gagal');
                $('#trashSoapList').html(`
                    <div class="alert alert-danger py-2 px-3 mb-0 small">
                        <i class="bi bi-exclamation-circle me-1"></i>Gagal memuat data sampah dari audit log.
                    </div>
                `);
            });
        }

        function renderCardSampahSoap(item) {
            const tglPemeriksaan = typeof splitTanggal === 'function' && item.tgl_perawatan ? splitTanggal(item.tgl_perawatan) : (item.tgl_perawatan || '-');
            return `
                <div class="erm-trash-card">
                    <div class="erm-trash-card-header">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="badge bg-danger text-white px-2 py-1" style="font-size:11px;">
                                <i class="bi bi-trash3-fill me-1"></i>DIHAPUS
                            </span>
                            <span class="fw-bold text-dark" style="font-size:12.5px;">
                                <i class="bi bi-calendar-event me-1 text-danger"></i>${tglPemeriksaan} ${item.jam_rawat || ''}
                            </span>
                            <span class="text-muted small">
                                &bull; Dihapus oleh: <strong class="text-dark">${escapeTrashHtml(item.dihapus_oleh || '-')}</strong> (${escapeTrashHtml(item.dihapus_oleh_nik || '-')})
                                pada <span class="text-dark">${item.waktu_dihapus}</span>
                            </span>
                        </div>
                        <div>
                            <button type="button" class="btn btn-sm btn-success px-2 py-1" style="font-size:11.5px;" onclick="pulihkanSoap(${item.audit_id})" title="Kembalikan ke CPPT Aktif">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Pulihkan Data
                            </button>
                        </div>
                    </div>
                    <div class="erm-trash-card-body bg-white">
                        <div class="d-flex flex-wrap gap-1 mb-2 pb-2 border-bottom">
                            <span class="badge bg-light text-dark border">Suhu: <strong>${escapeTrashHtml(item.suhu_tubuh)} °C</strong></span>
                            <span class="badge bg-light text-dark border">Tensi: <strong>${escapeTrashHtml(item.tensi)} mmHg</strong></span>
                            <span class="badge bg-light text-dark border">Nadi: <strong>${escapeTrashHtml(item.nadi)} /mnt</strong></span>
                            <span class="badge bg-light text-dark border">Respirasi: <strong>${escapeTrashHtml(item.respirasi)} /mnt</strong></span>
                            <span class="badge bg-light text-dark border">SpO2: <strong>${escapeTrashHtml(item.spo2)} %</strong></span>
                            <span class="badge bg-light text-dark border">GCS: <strong>${escapeTrashHtml(item.gcs)}</strong></span>
                            <span class="badge bg-light text-dark border">Kesadaran: <strong>${escapeTrashHtml(item.kesadaran)}</strong></span>
                            <span class="badge bg-light text-dark border">TB/BB: <strong>${escapeTrashHtml(item.tinggi)} cm / ${escapeTrashHtml(item.berat)} kg</strong></span>
                            ${item.alergi && item.alergi !== '-' ? `<span class="badge bg-warning-subtle text-danger border border-warning-subtle">Alergi: <strong>${escapeTrashHtml(item.alergi)}</strong></span>` : ''}
                        </div>

                        <div class="row g-2" style="font-size:12px;">
                            <div class="col-md-6">
                                <div class="erm-trash-field-box">
                                    <div class="erm-trash-field-title text-primary"><i class="bi bi-chat-left-text me-1"></i>Subjek (S)</div>
                                    <div style="white-space:pre-wrap; word-break:break-word;">${escapeTrashHtml(item.keluhan)}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="erm-trash-field-box">
                                    <div class="erm-trash-field-title text-info"><i class="bi bi-clipboard2-pulse me-1"></i>Objek (O)</div>
                                    <div style="white-space:pre-wrap; word-break:break-word;">${escapeTrashHtml(item.pemeriksaan)}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="erm-trash-field-box">
                                    <div class="erm-trash-field-title text-warning-emphasis"><i class="bi bi-journal-medical me-1"></i>Asesmen (A)</div>
                                    <div style="white-space:pre-wrap; word-break:break-word;">${escapeTrashHtml(item.penilaian)}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="erm-trash-field-box">
                                    <div class="erm-trash-field-title text-success"><i class="bi bi-file-earmark-medical me-1"></i>Plan (P)</div>
                                    <div style="white-space:pre-wrap; word-break:break-word;">${escapeTrashHtml(item.rtl)}</div>
                                </div>
                            </div>
                            ${item.instruksi && item.instruksi !== '-' ? `
                            <div class="col-12">
                                <div class="erm-trash-field-box">
                                    <div class="erm-trash-field-title text-secondary"><i class="bi bi-card-checklist me-1"></i>Instruksi</div>
                                    <div style="white-space:pre-wrap; word-break:break-word;">${escapeTrashHtml(item.instruksi)}</div>
                                </div>
                            </div>` : ''}
                        </div>
                    </div>
                </div>
            `;
        }

        function pulihkanSoap(auditId) {
            if (!window.ERM_CAN_ACCESS_AUDIT) return;
            const containerTarget = document.getElementById('modalSampahSoap') || 'body';
            Swal.fire({
                target: containerTarget,
                title: 'Pulihkan Pemeriksaan?',
                text: "Data pemeriksaan ini akan dikembalikan ke daftar pemeriksaan aktif.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="bi bi-arrow-counterclockwise me-1"></i> Ya, Pulihkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post(`${url}/soap/restore`, {
                        audit_id: auditId,
                        _token: '{{ csrf_token() }}'
                    }).done(function(res) {
                        Swal.fire({
                            target: containerTarget,
                            icon: 'success',
                            title: 'Berhasil',
                            text: res.message || 'Data pemeriksaan berhasil dipulihkan.',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        const no_rawat = (typeof formInfoPasien !== 'undefined' ? formInfoPasien.find('input[name=no_rawat]').val() : '') ||
                                         $('#formSoapRanap input[name=no_rawat]').val() ||
                                         (typeof no_rawat_soap !== 'undefined' ? no_rawat_soap : '');
                        loadDataSampahSoap(no_rawat);
                        if (typeof tbSoapRanap === 'function') {
                            tbSoapRanap(no_rawat);
                        }
                    }).fail(function(err) {
                        const msg = err.responseJSON && err.responseJSON.message ? err.responseJSON.message : 'Gagal memulihkan pemeriksaan';
                        Swal.fire({
                            target: containerTarget,
                            icon: 'error',
                            title: 'Gagal',
                            text: msg
                        });
                    });
                }
            });
        }
    </script>
@endpush
