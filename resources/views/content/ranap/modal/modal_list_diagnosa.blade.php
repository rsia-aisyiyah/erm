<div class="modal fade" id="modalListDiagnosa" tabindex="-1" aria-labelledby="modalListDiagnosaLabel" aria-hidden="true" style="background-color: rgba(15, 23, 42, 0.6); z-index: 1065;">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-white border-bottom py-2.5 px-3 d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="modal-title fw-bold text-dark mb-0 d-flex align-items-center gap-2" id="modalListDiagnosaLabel">
                        <i class="bi bi-bookmark-plus text-primary fs-5"></i>
                        <span id="modalListDiagnosaTitle">DAFTAR KODE DIAGNOSA / PROSEDUR</span>
                    </h6>
                    <small class="text-muted d-block" style="font-size: 11px;">
                        Pilih dari master kode ICD atau gunakan riwayat Asesmen / Penilaian SOAP dokter
                    </small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3 bg-light">
                <!-- FORM HIDDEN TARGET -->
                <form action="" class="filterListDiagnosa">
                    <input type="hidden" name="kode_diagnosa" id="kode_diagnosa">
                    <input type="hidden" id="nama_diagnosa" name="nama_diagnosa">
                    <input type="hidden" id="dxpx" name="dxpx">
                </form>

                <!-- NAV TABS -->
                <ul class="nav nav-tabs nav-fill mb-2 bg-white rounded-3 p-1 border shadow-sm" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-semibold py-2 d-flex align-items-center justify-content-center gap-1.5" id="dxpx-tab" data-bs-toggle="tab" data-bs-target="#dxpx-tab-pane" type="button" role="tab" aria-controls="dxpx-tab-pane" aria-selected="true" style="font-size: 12.5px;">
                            <i class="bi bi-tag-fill text-primary"></i>
                            <span id="label_tab_dxpx">Pilih Kode Master</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold py-2 d-flex align-items-center justify-content-center gap-1.5" id="pemeriksaan-tab" data-bs-toggle="tab" data-bs-target="#pemeriksaan-tab-pane" type="button" role="tab" aria-controls="pemeriksaan-tab-pane" aria-selected="false" style="font-size: 12.5px;">
                            <i class="bi bi-clipboard2-pulse-fill text-info"></i>
                            <span>Asesmen / Penilaian Dokter (SOAP)</span>
                        </button>
                    </li>
                </ul>

                <!-- TAB CONTENT -->
                <div class="tab-content" id="dxpxTabContent">
                    <!-- TAB 1: PILIH KODE ICD -->
                    <div class="tab-pane fade show active" id="dxpx-tab-pane" role="tabpanel" aria-labelledby="dxpx-tab" tabindex="0">
                        <!-- FILTER SEARCH MASTER KODE -->
                        <div class="p-2 mb-2 bg-white border rounded-3 shadow-sm d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="input-group input-group-sm flex-grow-1" style="max-width: 450px;">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                                <input type="search" class="form-control border-start-0 border-end-0 txt-diagnosa" placeholder="Ketik nama atau kode diagnosa / prosedur..." aria-label="" id="txt-diagnosa" name="txt-diagnosa" autocomplete="off">
                                <button class="btn btn-primary btn-sm px-3 fw-semibold" type="button" id="btn-diagnosa" onclick="cariDiagnosa(this)">
                                    <i class="bi bi-search me-1"></i> Cari
                                </button>
                            </div>
                            <span class="badge bg-light text-secondary border px-2 py-1" style="font-size: 11px;">
                                <i class="bi bi-hand-index-thumb text-primary me-1"></i>Klik Baris = Pilih Kode
                            </span>
                        </div>

                        <!-- TABLE MASTER KODE -->
                        <div class="table-responsive bg-white rounded-3 border shadow-sm p-1" style="max-height: 420px;">
                            <table class="table table-hover align-middle mb-0" id="tbListDiagnosa" style="width: 100%; font-size: 12px;">
                                <thead class="table-light text-secondary border-bottom">
                                    <tr>
                                        <th width="18%" class="dxpx"><i class="bi bi-hash me-1"></i>KODE</th>
                                        <th width="45%"><i class="bi bi-card-heading me-1"></i>NAMA</th>
                                        <th width="37%"><i class="bi bi-info-circle me-1"></i>KETERANGAN</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 2: ASESMEN SOAP DOKTER -->
                    <div class="tab-pane fade" id="pemeriksaan-tab-pane" role="tabpanel" aria-labelledby="pemeriksaan-tab" tabindex="0">
                        <!-- FILTER SOAP -->
                        <div class="p-2 mb-2 bg-white border rounded-3 shadow-sm d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="input-group input-group-sm" style="max-width: 380px;">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-funnel"></i></span>
                                <input type="search" class="form-control border-start-0" id="filter_pemeriksaan_soap" placeholder="Filter penilaian / dokter..." autocomplete="off">
                            </div>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1" id="badge_count_soap" style="font-size: 11px;">0 Asesmen</span>
                        </div>

                        <!-- TABLE SOAP -->
                        <div class="table-responsive bg-white rounded-3 border shadow-sm p-1" style="max-height: 420px;">
                            <table class="table table-hover align-middle mb-0" id="tbPemeriksaanSoap" style="width: 100%; font-size: 12px;">
                                <thead class="table-light text-secondary border-bottom">
                                    <tr>
                                        <th width="18%" class="text-nowrap"><i class="bi bi-calendar3 me-1"></i>TGL. PERIKSA</th>
                                        <th><i class="bi bi-journal-medical me-1"></i>HASIL PENILAIAN / ASESMEN</th>
                                        <th width="25%" class="text-nowrap"><i class="bi bi-person-badge me-1"></i>DOKTER</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-white py-2 px-3 border-top d-flex justify-content-between align-items-center">
                <small class="text-muted" style="font-size: 11px;">
                    <i class="bi bi-check2-circle text-success me-1"></i>Kode & nama akan otomatis terisi ke baris diagnosa / prosedur
                </small>
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">
                    <i class="bi bi-x me-1"></i>Tutup
                </button>
            </div>
        </div>
    </div>
</div>

@push('script')
    <style>
        #tbListDiagnosa tbody tr, #tbPemeriksaanSoap tbody tr {
            cursor: pointer;
            transition: all 0.15s ease;
        }
        #tbListDiagnosa tbody tr:hover, #tbPemeriksaanSoap tbody tr:hover {
            background-color: #f0f7ff !important;
        }
        #tbListDiagnosa tbody tr:hover td, #tbPemeriksaanSoap tbody tr:hover td {
            color: #1d4ed8;
        }
    </style>
    <script>
        // Modal stacking management
        $('#modalListDiagnosa').on('show.bs.modal', function () {
            setTimeout(function() {
                $('.modal-backdrop').last().css('z-index', 1060);
                $('#txt-diagnosa').focus();
            }, 50);
        });

        // Trigger cari saat tekan Enter
        $('#txt-diagnosa').on('keypress', function(e) {
            if (e.which === 13) {
                e.preventDefault();
                cariDiagnosa(this);
            }
        });

        // Live filter untuk Tab Asesmen / Penilaian SOAP
        $('#filter_pemeriksaan_soap').on('keyup input', function() {
            const query = $(this).val().toLowerCase().trim();
            let visibleCount = 0;
            $('#tbPemeriksaanSoap tbody tr').each(function() {
                const text = $(this).text().toLowerCase();
                if (text.indexOf(query) !== -1) {
                    $(this).show();
                    visibleCount++;
                } else {
                    $(this).hide();
                }
            });
            $('#badge_count_soap').text(`${visibleCount} Asesmen`);
        });

        function cariDiagnosa(el) {
            $('#tbListDiagnosa tbody').html('<tr><td colspan="3" class="text-center py-3 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Memuat data...</td></tr>');
            const keyword = $('#modalListDiagnosa input[name=txt-diagnosa]').val();
            const dxpx = $('#modalListDiagnosa input[name=dxpx]').val();

            switch (dxpx) {
                case 'diagnosa':
                    getDiagnosa(keyword).done((response) => {
                        $('#tbListDiagnosa tbody').empty();
                        if (!response || !response.length) {
                            $('#tbListDiagnosa tbody').html('<tr><td colspan="3" class="text-center py-3 text-muted">Tidak ditemukan diagnosa yang sesuai</td></tr>');
                            return;
                        }
                        let no = 1;
                        $.map(response, (dx) => {
                            row = `<tr class="${no}" onclick="setTextRiwayat('diagnosa', ${no})" style="cursor:pointer">`;
                            row += `<td><span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace">${dx.kd_penyakit}</span></td>`;
                            row += `<td><strong class="text-dark">${dx.nm_penyakit}</strong></td>`;
                            row += `<td class="text-muted small">${dx.keterangan || '-'}</td>`;
                            row += `</tr>`;
                            no++;
                            $('#tbListDiagnosa tbody').append(row);
                        });
                    }).fail(() => {
                        $('#tbListDiagnosa tbody').html('<tr><td colspan="3" class="text-center py-3 text-danger">Gagal memuat diagnosa</td></tr>');
                    });
                    break;
                case 'prosedur':
                    getProsedur(keyword).done((response) => {
                        $('#tbListDiagnosa tbody').empty();
                        if (!response || !response.length) {
                            $('#tbListDiagnosa tbody').html('<tr><td colspan="3" class="text-center py-3 text-muted">Tidak ditemukan prosedur yang sesuai</td></tr>');
                            return;
                        }
                        let no = 1;
                        $.map(response, (px) => {
                            row = `<tr class="${no}" onclick="setTextRiwayat('diagnosa', ${no})" style="cursor:pointer">`;
                            row += `<td><span class="badge bg-success-subtle text-success border border-success-subtle font-monospace">${px.kode}</span></td>`;
                            row += `<td><strong class="text-dark">${px.deskripsi_pendek || '-'}</strong></td>`;
                            row += `<td class="text-muted small">${px.deskripsi_panjang || '-'}</td>`;
                            row += `</tr>`;
                            no++;
                            $('#tbListDiagnosa tbody').append(row);
                        });
                    }).fail(() => {
                        $('#tbListDiagnosa tbody').html('<tr><td colspan="3" class="text-center py-3 text-danger">Gagal memuat prosedur</td></tr>');
                    });
                    break;
                default:
                    break;
            }
        }

        $('#txt-diagnosa').on('search', () => {
            const diagnosa = $('#txt-diagnosa').val();
            if (diagnosa.length == 0) {
                $('#tbListDiagnosa tbody').empty();
            }
        });

        $('#modalListDiagnosa').on('hidden.bs.modal', () => {
            $('#tbListDiagnosa tbody').empty();
            $('#tbPemeriksaanSoap tbody').empty();
            $('#modalListDiagnosa input[name=kode_diagnosa]').val('');
            $('#modalListDiagnosa input[name=nama_diagnosa]').val('');
            $('#modalListDiagnosa input[name=dxpx]').val('');
            $('#txt-diagnosa').val('');
            $('#filter_pemeriksaan_soap').val('');
            $('button[data-bs-target="#dxpx-tab-pane"]').trigger('click');
        });

        $('button[data-bs-target="#pemeriksaan-tab-pane"]').on('shown.bs.tab', function(e, x, y) {
            const no_rawat = $('#modalResumeRanap').find('input[name=no_rawat]').val();
            $('#tbPemeriksaanSoap tbody').html('<tr><td colspan="3" class="text-center py-3 text-muted"><div class="spinner-border spinner-border-sm text-info me-2"></div>Memuat data asesmen SOAP...</td></tr>');
            $('#filter_pemeriksaan_soap').val('');

            getPemeriksaanRanap(no_rawat).done((response) => {
                $('#tbPemeriksaanSoap tbody').empty();
                const filtered = response.filter(item => item.pegawai?.dokter !== null && item.penilaian && item.penilaian !== '-');
                if (!filtered.length) {
                    $('#tbPemeriksaanSoap tbody').html('<tr><td colspan="3" class="text-center py-3 text-muted">Belum ada riwayat asesmen/penilaian medis dokter untuk rawat inap ini</td></tr>');
                    $('#badge_count_soap').text('0 Asesmen');
                    return;
                }

                $('#badge_count_soap').text(`${filtered.length} Asesmen`);
                const rows = filtered.map((item, index) => {
                    const text = (item.penilaian || '').replace(/\n/g, ' ');
                    return `<tr onclick="setDiagnosaResumeFromSoap('${encodeURIComponent(text)}')" class="${index}" style="cursor:pointer">` +
                        `<td class="text-nowrap fw-semibold">${formatTanggal(item.tgl_perawatan)} <small class="text-muted d-block">${item.jam_rawat || ''}</small></td>` +
                        `<td><div class="p-1.5 bg-light rounded text-dark" style="white-space: pre-line;">${item.penilaian}</div></td>` +
                        `<td class="text-nowrap"><span class="badge bg-light text-secondary border"><i class="bi bi-person-badge text-primary me-1"></i>${item.pegawai?.dokter?.nm_dokter || '-'}</span></td>` +
                        `</tr>`;
                });
                $('#tbPemeriksaanSoap tbody').append(rows.join(''));
            }).fail(() => {
                $('#tbPemeriksaanSoap tbody').html('<tr><td colspan="3" class="text-center py-3 text-danger">Gagal memuat asesmen SOAP</td></tr>');
            });
        });

        function setDiagnosaResumeFromSoap(encodedPenilaian) {
            const penilaian = decodeURIComponent(encodedPenilaian);
            const namaDxTarget = $('#modalListDiagnosa input[name=nama_diagnosa]').val();
            const kdDxTarget = $('#modalListDiagnosa input[name=kode_diagnosa]').val();

            const dxTarget = penilaian.replace(/\n/g, ' ').trim();

            $(`#modalResumeRanap input[name=${namaDxTarget}]`).val(dxTarget);
            $(`#modalResumeRanap input[name=${kdDxTarget}]`).val('-');

            $('#modalListDiagnosa').modal('hide');
        }
    </script>
@endpush
