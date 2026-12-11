<div class="modal fade" id="modalListResume" tabindex="-1" aria-labelledby="modalListResumeLabel" aria-hidden="true"
    style="background-color: rgba(15, 23, 42, 0.6); z-index: 1065;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div
                class="modal-header bg-white border-bottom py-2.5 px-3 d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="modal-title fw-bold text-dark mb-0 d-flex align-items-center gap-2"
                        id="modalListResumeLabel">
                        <i class="bi bi-clock-history text-primary fs-5"></i>
                        <span id="modalListResumeTitle">RIWAYAT PEMERIKSAAN</span>
                    </h6>
                    <small class="text-muted d-block" style="font-size: 11px;">
                        <i class="bi bi-info-circle me-1"></i>Klik pada salah satu baris untuk menyalin data ke formulir
                        resume medis
                    </small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3 bg-light">
                <!-- FILTER & SEARCH BAR -->
                <div
                    class="p-2 mb-2 bg-white border rounded-3 d-flex align-items-center justify-content-between flex-wrap gap-2 shadow-sm">
                    <div class="input-group input-group-sm" style="max-width: 380px;">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i
                                class="bi bi-search"></i></span>
                        <input type="search" class="form-control border-start-0" id="filter_pemeriksaan_keyword"
                            placeholder="Cari data dalam riwayat ini..." autocomplete="off">
                        <button class="btn btn-outline-secondary" type="button" id="btn_clear_filter_pemeriksaan"
                            title="Reset filter pencarian">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1"
                            id="badge_count_list_resume" style="font-size: 11px;">0 Data</span>
                        <span class="badge bg-light text-secondary border px-2 py-1" id="badge_petunjuk_list_resume"
                            style="font-size: 11px;">
                            <i class="bi bi-hand-index-thumb text-primary me-1"></i>Klik Baris = Salin
                        </span>
                    </div>
                </div>

                <!-- TOOLBAR KHUSUS LAB (KRITERIA & MULTI-COPY) -->
                <div id="toolbar_lab_selection"
                    class="p-2 mb-2 bg-white border border-primary-subtle rounded-3 d-none align-items-center justify-content-between flex-wrap gap-2 shadow-sm"
                    style="background-color: #f0f7ff !important;">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <div class="form-check form-check-inline mb-0 ms-1">
                            <input class="form-check-input" type="checkbox" id="check_all_lab"
                                style="cursor: pointer; transform: scale(1.15);">
                            <label class="form-check-label fw-bold small text-dark ms-1" for="check_all_lab"
                                style="cursor: pointer;">Pilih Semua</label>
                        </div>
                        <button type="button" class="btn btn-outline-danger btn-xs py-1 px-2 rounded-2 fw-semibold"
                            id="btn_select_abnormal_lab" style="font-size: 11px;">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>Hanya Abnormal (H/L/K)
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-xs py-1 px-2 rounded-2"
                            id="btn_uncheck_all_lab" style="font-size: 11px;">
                            <i class="bi bi-dash-square me-1"></i>Batal Pilih
                        </button>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary text-white px-2.5 py-1.5" id="count_selected_lab"
                            style="font-size: 11px;">0 Dipilih</span>
                        <button type="button" class="btn btn-primary btn-sm px-3 fw-semibold shadow-sm"
                            id="btn_copy_selected_lab" disabled>
                            <i class="bi bi-clipboard-check me-1"></i>Salin ke Resume
                        </button>
                    </div>
                </div>

                <!-- TABLE RIWAYAT -->
                <div class="table-responsive bg-white rounded-3 border shadow-sm p-1" style="max-height: 480px;">
                    <table class="table table-hover align-middle mb-0" id="tbListResume"
                        style="width: 100%; font-size: 12px;">
                        <thead class="table-light text-secondary border-bottom">
                            <tr>
                                <th width="15%" class="text-nowrap"><i class="bi bi-calendar3 me-1"></i>TANGGAL</th>
                                <th width="10%" class="text-nowrap"><i class="bi bi-clock me-1"></i>JAM</th>
                                <th class="parameter"><i class="bi bi-card-text me-1"></i>HASIL / KETERANGAN</th>
                                <th width="22%" class="petugas text-nowrap"><i class="bi bi-person me-1"></i>PETUGAS
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">

                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-white py-2 px-3 border-top d-flex justify-content-between align-items-center">
                <small class="text-muted" style="font-size: 11px;">
                    <i class="bi bi-check2-circle text-success me-1"></i>Data yang dipilih otomatis ditambahkan ke field
                    teks resume
                </small>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-primary btn-sm px-3 fw-semibold shadow-sm d-none"
                        id="btn_copy_selected_lab_footer">
                        <i class="bi bi-clipboard-check me-1"></i>Salin Terpilih ke Resume
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">
                        <i class="bi bi-x me-1"></i>Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('script')
    <style>
        #tbListResume tbody tr {
            cursor: pointer;
            transition: all 0.15s ease;
        }

        #tbListResume tbody tr:hover {
            background-color: #f0f7ff !important;
        }

        #tbListResume tbody tr:hover td {
            color: #1d4ed8;
        }

        #tbListResume tbody tr.table-primary {
            background-color: #e0f2fe !important;
        }

        #tbListResume tbody tr.table-primary td {
            color: #0369a1 !important;
        }
    </style>
    <script>
        // Modal stacking management
        $('#modalListResume').on('show.bs.modal', function() {
            setTimeout(function() {
                $('.modal-backdrop').last().css('z-index', 1060);
                $('#filter_pemeriksaan_keyword').val('').focus();
            }, 50);
        });

        $('#modalListResume').on('hidden.bs.modal', () => {
            $('#tbListResume tbody').empty();
            $('#filter_pemeriksaan_keyword').val('');
            $('#toolbar_lab_selection').addClass('d-none').removeClass('d-flex');
            $('#check_all_lab').prop('checked', false);
            $('#count_selected_lab').text('0 Dipilih');
            $('#btn_copy_selected_lab').prop('disabled', true);
            $('#btn_copy_selected_lab_footer').addClass('d-none');
            $('#badge_petunjuk_list_resume').html(
                '<i class="bi bi-hand-index-thumb text-primary me-1"></i>Klik Baris = Salin');
        });

        // Live filter pencarian DataTable
        $('#filter_pemeriksaan_keyword').on('keyup input', function() {
            if ($.fn.DataTable.isDataTable('#tbListResume')) {
                $('#tbListResume').DataTable().search($(this).val()).draw();
            }
        });

        $('#btn_clear_filter_pemeriksaan').on('click', function() {
            $('#filter_pemeriksaan_keyword').val('').trigger('input').focus();
        });

        function updateSelectedLabCount() {
            let checkedCount = $('.check-item-lab:checked').length;
            $('#count_selected_lab').text(`${checkedCount} Dipilih`);
            if (checkedCount > 0) {
                $('#btn_copy_selected_lab').prop('disabled', false).html(
                    `<i class="bi bi-clipboard-check me-1"></i>Salin ke Resume (${checkedCount})`);
                $('#btn_copy_selected_lab_footer').removeClass('d-none').html(
                    `<i class="bi bi-clipboard-check me-1"></i>Salin Terpilih ke Resume (${checkedCount} Item)`);
            } else {
                $('#btn_copy_selected_lab').prop('disabled', true).html(
                    `<i class="bi bi-clipboard-check me-1"></i>Salin ke Resume`);
                $('#btn_copy_selected_lab_footer').addClass('d-none');
            }

            let totalCheckboxes = $('.check-item-lab').length;
            $('#check_all_lab').prop('checked', totalCheckboxes > 0 && checkedCount === totalCheckboxes);
        }

        function handleRowClickLab(rowEl, e, parameter, dataIndex) {
            if (parameter === 'laborat') {
                let checkbox = $(rowEl).find('.check-item-lab');
                if (!$(e.target).is(':checkbox')) {
                    checkbox.prop('checked', !checkbox.prop('checked'));
                }
                if (checkbox.prop('checked')) {
                    $(rowEl).addClass('table-primary');
                } else {
                    $(rowEl).removeClass('table-primary');
                }
                updateSelectedLabCount();
            } else {
                setTextRiwayat(parameter, dataIndex);
            }
        }

        function handleRowDblClickLab(rowEl, parameter, dataIndex) {
            if (parameter === 'laborat') {
                let copyVal = $(rowEl).attr('data-copy');
                if (copyVal) {
                    let element = $('#formResumeRanap textarea[name=hasil_laborat]');
                    let currentVal = element.val().trim();
                    if (!currentVal || currentVal === '-') {
                        element.val(copyVal);
                    } else {
                        element.val(currentVal + ', ' + copyVal);
                    }
                    $('#modalListResume').modal('hide');
                }
            }
        }

        function copySelectedLabToResume() {
            let selectedValues = [];
            $('.check-item-lab:checked').each(function() {
                let copyVal = $(this).val() || $(this).closest('tr').attr('data-copy');
                if (copyVal && !selectedValues.includes(copyVal)) {
                    selectedValues.push(copyVal);
                }
            });

            if (selectedValues.length === 0) {
                if (typeof Swal === 'function') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian',
                        text: 'Silakan pilih setidaknya satu hasil laboratorium untuk disalin.',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    alert('Silakan pilih setidaknya satu hasil laboratorium untuk disalin.');
                }
                return;
            }

            let element = $('#formResumeRanap textarea[name=hasil_laborat]');
            let currentVal = element.val().trim();
            let textToInsert = selectedValues.join(', ');

            if (!currentVal || currentVal === '-') {
                element.val(textToInsert);
            } else {
                element.val(currentVal + ', ' + textToInsert);
            }

            $('#modalListResume').modal('hide');

            if (typeof alertSuccess === 'function') {
                alertSuccess(`${selectedValues.length} pemeriksaan laboratorium berhasil disalin ke resume medis`);
            } else if (typeof Swal === 'function') {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil Disalin',
                    text: `${selectedValues.length} pemeriksaan laboratorium berhasil disalin ke resume medis`,
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        }

        $(document).on('change', '#check_all_lab', function() {
            let isChecked = $(this).is(':checked');
            $('.check-item-lab').each(function() {
                $(this).prop('checked', isChecked);
                if (isChecked) {
                    $(this).closest('tr').addClass('table-primary');
                } else {
                    $(this).closest('tr').removeClass('table-primary');
                }
            });
            updateSelectedLabCount();
        });

        $(document).on('click', '#btn_select_abnormal_lab', function() {
            $('.check-item-lab').each(function() {
                let status = $(this).attr('data-status') || $(this).closest('tr').attr('data-status');
                let isAbnormal = (status === 'H' || status === 'L' || status === 'K');
                $(this).prop('checked', isAbnormal);
                if (isAbnormal) {
                    $(this).closest('tr').addClass('table-primary');
                } else {
                    $(this).closest('tr').removeClass('table-primary');
                }
            });
            updateSelectedLabCount();
        });

        $(document).on('click', '#btn_uncheck_all_lab', function() {
            $('.check-item-lab').prop('checked', false).closest('tr').removeClass('table-primary');
            $('#check_all_lab').prop('checked', false);
            updateSelectedLabCount();
        });

        $(document).on('click', '#btn_copy_selected_lab, #btn_copy_selected_lab_footer', function() {
            copySelectedLabToResume();
        });

        function cariPemeriksaanLab(noRawat, el) {
            $('#tbListResume tbody').empty();
            let keyword = ($('#filter_pemeriksaan_keyword').val() || '').toLowerCase();
            $('#toolbar_lab_selection').removeClass('d-none').addClass('d-flex');
            $('#badge_petunjuk_list_resume').html(
                '<i class="bi bi-check2-square text-primary me-1"></i>Centang Baris & Salin');

            getHasilLab(noRawat).done((response) => {
                let no = 1;
                let totalData = 0;
                $.map(response, (item) => {
                    const details = item.detail || [];
                    const petugasNama = item.petugas?.nama || '-';
                    details.forEach((detail) => {
                        const pemName = detail.template?.Pemeriksaan || '-';
                        const pemSatuan = detail.template?.satuan || '';

                        // Filter keyword pada item lab
                        if (keyword && !pemName.toLowerCase().includes(keyword) && !detail.nilai
                            .toLowerCase().includes(keyword)) {
                            return;
                        }

                        const labStatus = (typeof getLabelLab === 'function') ? getLabelLab(detail
                            .keterangan) : {
                            label: '',
                            badge: '',
                            class: '',
                            textClass: 'text-dark'
                        };
                        const labelSuffix = labStatus.label ? ` [${labStatus.label}]` : '';
                        const copyVal = `${pemName}: ${detail.nilai} ${pemSatuan}${labelSuffix}`;

                        let row =
                            `<tr class="row-${no} ${labStatus.class}" data-copy="${copyVal}" data-status="${labStatus.label}" onclick="handleRowClickLab(this, event, 'laborat', ${no})" ondblclick="handleRowDblClickLab(this, 'laborat', ${no})" style="cursor:pointer">`;
                        row += `<td>
                            <div class="d-flex align-items-center gap-2">
                                <input type="checkbox" class="form-check-input check-item-lab" value="${copyVal}" data-status="${labStatus.label}" style="cursor: pointer; transform: scale(1.15);">
                                <div>
                                    <div class="fw-semibold text-nowrap">${formatTanggal(item.tgl_periksa)}</div>
                                    <span class="text-muted" style="font-size:10px;font-style:italic">${item.no_rawat}</span>
                                </div>
                            </div>
                        </td>`;
                        row += `<td class="text-nowrap text-muted">${item.jam}</td>`;
                        row += `<td>
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <strong class="text-dark">${pemName}</strong> : 
                                    <span class="${labStatus.textClass}">${detail.nilai}</span> 
                                    <span class="text-muted small">${pemSatuan}</span>
                                    <div class="text-muted" style="font-size: 11px;">Rujukan: ${detail.nilai_rujukan || '-'} ${pemSatuan}</div>
                                </div>
                                <div class="ms-2">
                                    ${labStatus.badge || ''}
                                </div>
                            </div>
                        </td>`;
                        row +=
                            `<td><span class="badge bg-light text-secondary border"><i class="bi bi-person me-1"></i>${petugasNama}</span></td>`;
                        row += `</tr>`;
                        no++;
                        totalData++;
                        $('#tbListResume tbody').append(row);
                    });
                });
                $('#badge_count_list_resume').text(`${totalData} Data`);
                updateSelectedLabCount();
            });
        }

        function cariPemeriksaan(noRawat, parameter, el) {
            $('#tbListResume tbody').empty();
            keyword = $('#filter_pemeriksaan_keyword').val();
            getPemeriksaanRanap(noRawat, parameter, keyword).done((response) => {
                no = 1;
                $.map(response, (pem) => {
                    row =
                        `<tr class="row-${no}" onclick="setTextRiwayat('${parameter}', ${no})" style="cursor:pointer">`;
                    row += `<td class="text-nowrap fw-semibold">${formatTanggal(pem.tgl_perawatan)}</td>`;
                    row += `<td class="text-nowrap text-muted">${pem.jam_rawat}</td>`;
                    if (parameter == 'pemeriksaan') {
                        row +=
                            `<td>${pem[parameter]} <br><small class="text-muted fst-italic">Tanda Vital: TD ${pem.tensi} mmHg, Nadi ${pem.nadi}/mnt, RR ${pem.respirasi}/mnt, Suhu ${pem.suhu_tubuh} °C, Kesadaran ${pem.kesadaran}</small></td>`;
                    } else {
                        row += `<td>${pem[parameter]}</td>`;
                    }
                    row +=
                        `<td><span class="badge bg-light text-secondary border"><i class="bi bi-person me-1"></i>${pem.petugas?.nama || pem.nip || '-'}</span></td>`;
                    row += `</tr>`;
                    no++;
                    $('#tbListResume tbody').append(row);
                });
                $('#badge_count_list_resume').text(`${response.length || 0} Data`);
            });
        }

        function cariPemberianObat(noRawat, el) {
            $('#tbListResume tbody').empty();
            keyword = $('#filter_pemeriksaan_keyword').val();
            getPemberianObat(noRawat, keyword).done((response) => {
                no = 1;
                $.map(response, (obat) => {
                    row =
                        `<tr class="row-${no}" onclick="setTextRiwayat('obat', ${no})" style="cursor:pointer">`;
                    row += `<td class="text-nowrap fw-semibold">${formatTanggal(obat.tgl_perawatan)}</td>`;
                    row += `<td class="text-nowrap text-muted">${obat.jam}</td>`;
                    row +=
                        `<td><strong class="text-primary">${obat.databarang?.nama_brng || '-'}</strong> : <span class="badge bg-primary-subtle text-primary border">${obat.jml} ${obat.databarang?.kode_satuan?.satuan || ''}</span></td>`;
                    row +=
                        `<td><span class="badge bg-light text-secondary border"><i class="bi bi-capsule me-1"></i>Farmasi</span></td>`;
                    row += `</tr>`;
                    no++;
                    $('#tbListResume tbody').append(row);
                });
                $('#badge_count_list_resume').text(`${response.length || 0} Data`);
            });
        }
    </script>
@endpush
