<div class="mb-2">
    <select name="selectRiwayatRadiologi" id="selectRiwayatRadiologi" data-parent-dropdown="#modalSoapRalan"
        style="width: 100%"></select>
</div>
<div class="d-flex justify-content-center w-100">
    <p class="mb-3 px-2 py-1 fw-semibold text-danger bg-danger bg-opacity-10 border border-danger rounded-3 text-center"
        id="alertHasilRadiologi">
        Belum / Tidak dilakukan pemeriksaan radiologi
    </p>
</div>
<div id="viewHasilRadiologi">
    {{-- <table class="table text-sm table-bordered" id="tbHasilRadiologi">
        <thead>
            <tr>
                <th>Tanggal Sampel</th>
                <th>Diagnosa Klinis</th>
                <th>Informasi Medis</th>
                <th>Jenis Pemeriksaan</th>
                <th>Hasil</th>
                <th>Gambar</th>
            </tr>
        </thead>
        <tbody>

        </tbody>
    </table> --}}
</div>
@push('script')
    <script>
        $('button[data-bs-target="#rad-ana"]').on('shown.bs.tab', function () {

            $('.btn-asmed-ranap').addClass('d-none');
            $('.btn-asmed').addClass('d-none');
            $('.btn-soap').addClass('d-none');

            const no_rkm_medis = $('#no_rm').val();

            $('#tbHasilRadiologi tbody').empty();
            $('#viewHasilRadiologi').addClass('d-none');
            $('#alertHasilRadiologi').removeClass('d-none');

            $.get(`/erm/radiologi/riwayat/${no_rkm_medis}`).done((response) => {

                const { data } = response;
                const $select = $('#selectRiwayatRadiologi');

                console.log('RIWAYAT RESPONSE RADIOLOGI ===', data);


                // Destroy Select2 jika sudah ada
                if ($select.hasClass('select2-hidden-accessible')) {
                    $select.select2('destroy');
                }

                // Reset option
                $select.empty();
                $select.append('<option value="">Pilih Riwayat Pemeriksaan Radiologi</option>');

                // Tambahkan option

                const options = data.map((item, index) => {
                    return `<option value="${item.no_rawat}" data-index="${index}">${formatTanggal(item.tgl_permintaan)} - ${item.diagnosa_klinis} (${item.status.toUpperCase()})</option>`;
                }).join('');


                console.log('OPTIONS ===', options);


                $select.append(options);
                // Inisialisasi Select2
                $select.select2({
                    placeholder: 'Pilih Riwayat Pemeriksaan Radiologi',
                    allowClear: true,
                    width: '100%',
                    dropdownParent: $('#modalSoapRalan')
                });

                // Otomatis pilih data terbaru
                if (data.length > 0) {
                    $select.val(data[0].no_rawat).trigger('change');
                }

            });

        });


        $(document).off('change', '#selectRiwayatRadiologi').on('change', '#selectRiwayatRadiologi', function () {

            const no_rawat = $(this).val();

            if (!no_rawat) {
                $('#tbHasilRadiologi tbody').empty();
                $('#viewHasilRadiologi').addClass('d-none');
                $('#alertHasilRadiologi').removeClass('d-none');
                return;
            }

            $('#tbHasilRadiologi tbody').empty();

            getPermintaanRadiologi(no_rawat).done((permintaan) => {

                console.log('PERMINTAAN RADIOLOGI ===', permintaan);
                $('#viewHasilRadiologi').empty();
                let html = ``;
                if (permintaan.length) {

                    permintaan.forEach((prm, index) => {
                        console.log('PRM ===', prm);

                        html = `
                                                                                                <div class="card shadow-sm border-0 mb-3">
                                                                                                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                                                                                        <div>
                                                                                                            <i class="bi bi-calendar-event"></i>
                                                                                                            ${splitTanggal(prm.tgl_hasil)} ${prm.jam_hasil} ${prm.noorder}
                                                                                                        </div>
                                                                                                        <span class="badge bg-light text-dark">
                                                                                                            ${prm.periksa_radiologi.length} Pemeriksaan
                                                                                                        </span>
                                                                                                    </div>

                                                                                                    <div class="card-body">

                                                                                                        <div class="row g-3">

                                                                                                            <div class="col-md-4">
                                                                                                                <div class="border rounded p-3 h-100">
                                                                                                                    <div class="fw-bold text-primary mb-2">
                                                                                                                        <i class="bi bi-clipboard2-pulse"></i>
                                                                                                                        Diagnosa Klinis
                                                                                                                    </div>

                                                                                                                    ${prm.diagnosa_klinis ?? '-'}
                                                                                                                </div>
                                                                                                            </div>

                                                                                                            <div class="col-md-4">
                                                                                                                <div class="border rounded p-3 h-100">
                                                                                                                    <div class="fw-bold text-success mb-2">
                                                                                                                        <i class="bi bi-info-circle"></i>
                                                                                                                        Informasi Medis
                                                                                                                    </div>

                                                                                                                    ${prm.informasi_tambahan ?? '-'}
                                                                                                                </div>
                                                                                                            </div>

                                                                                                            <div class="col-md-4">
                                                                                                                <div class="border rounded p-3">
                                                                                                                    <div class="fw-bold text-danger mb-2">
                                                                                                                        <i class="bi bi-radioactive"></i>
                                                                                                                        Jenis Pemeriksaan
                                                                                                                    </div>
                                                                                                `;

                        prm.periksa_radiologi.forEach((periksa) => {

                            if (
                                periksa.tgl_periksa == prm.tgl_hasil &&
                                periksa.jam == prm.jam_hasil
                            ) {

                                html += `
                                                                                                                <span class="badge bg-primary me-2 mb-2">
                                                                                                                    ${periksa.jns_perawatan.nm_perawatan}
                                                                                                                </span>
                                                                                                            `;

                            }

                        });

                        html += `
                                                                                                            </div>
                                                                                                        </div>

                                                                                                        <div class="col-12 col-lg-6">
                                                                                                            <div class="fw-bold text-primary mb-2" style="font-size: 14px;">
                                                                                                                <i class="bi bi-images me-1"></i>Gambar Radiologi
                                                                                                            </div>
                                                                                             `;

                        let adaGambar = false;
                        const radCap = `${splitTanggal(prm.tgl_hasil)} ${prm.jam_hasil || ''} — Radiologi`.replace(/'/g, "\\'").replace(/"/g, '&quot;');

                        prm.gambar_radiologi.forEach((gambar, gIdx) => {

                            if (
                                gambar.tgl_periksa == prm.tgl_hasil &&
                                gambar.jam == prm.jam_hasil
                            ) {

                                adaGambar = true;

                                const gbr = getBaseUrl(`/webapps/radiologi/${gambar.lokasi_gambar}`);
                                const gbrEsc = gbr.replace(/'/g, "\\'");

                                html += `
                                                                                                            <div class="mb-3 rounded-3 overflow-hidden border shadow-sm" style="background: #0f172a; border-color: #1e293b !important;">
                                                                                                                <div class="position-relative d-flex align-items-center justify-content-center p-2" style="min-height: 220px;">
                                                                                                                    <img
                                                                                                                        src="${gbr}"
                                                                                                                        alt="Gambar Radiologi ${gIdx + 1}"
                                                                                                                        class="img-fluid rounded"
                                                                                                                        style="width: 100%; height: auto; max-height: 480px; object-fit: contain; cursor: zoom-in;"
                                                                                                                        onclick="openRadiologiFullscreen('${gbrEsc}', '${radCap}')"
                                                                                                                        title="Klik untuk tampilan layar penuh (Full Screen)">
                                                                                                                    <button type="button"
                                                                                                                        class="btn btn-dark btn-sm position-absolute top-0 end-0 m-2 d-inline-flex align-items-center gap-1 shadow"
                                                                                                                        style="background: rgba(15, 23, 42, 0.85); border: 1px solid rgba(255,255,255,0.25);"
                                                                                                                        onclick="openRadiologiFullscreen('${gbrEsc}', '${radCap}')">
                                                                                                                        <i class="bi bi-arrows-fullscreen"></i> Full Screen
                                                                                                                    </button>
                                                                                                                </div>
                                                                                                                <div class="px-2.5 py-1.5 d-flex align-items-center justify-content-between gap-2" style="background: #1e293b;">
                                                                                                                    <span class="text-light small opacity-75">Gambar ${gIdx + 1}</span>
                                                                                                                    <button type="button"
                                                                                                                        class="btn btn-success btn-sm fw-semibold d-inline-flex align-items-center gap-1"
                                                                                                                        onclick="openRadiologiFullscreen('${gbrEsc}', '${radCap}')">
                                                                                                                        <i class="bi bi-arrows-fullscreen"></i> Full Screen
                                                                                                                    </button>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                    `;

                            }

                        });

                        if (!adaGambar) {

                            html += `
                                                                                                        <div class="alert alert-secondary text-center py-4 mb-0" style="font-size: 13.5px;">
                                                                                                            <i class="bi bi-image fs-4 d-block mb-1 text-muted"></i>
                                                                                                            Tidak ada gambar radiologi.
                                                                                                        </div>
                                                                                                    `;

                        }

                        html += `
                                                                                                        </div>

                                                                                                        <div class="col-12 col-lg-6">
                                                                                                            <div class="border rounded-3 p-3 h-100 bg-white">
                                                                                                                <div class="fw-bold text-success mb-2" style="font-size: 14.5px;">
                                                                                                                    <i class="bi bi-file-earmark-medical me-1"></i>Keterangan / Hasil Radiologi
                                                                                                                </div>
                                                                                            `;

                        let adaHasilRad = false;
                        prm.hasil_radiologi.forEach((hasil) => {

                            if (
                                hasil.tgl_periksa == prm.tgl_hasil &&
                                hasil.jam == prm.jam_hasil
                            ) {
                                adaHasilRad = true;
                                html += `
                                                                                                                <div class="p-3 rounded-3 border mb-2 text-dark" style="background: #f8fafc; border-color: #cbd5e1 !important; font-size: 15px; line-height: 1.7; color: #0f172a; white-space: pre-wrap;">
                                                                                                                    ${stringPemeriksaan(hasil.hasil)}
                                                                                                                </div>
                                                                                                            `;

                            }

                        });

                        if (!adaHasilRad) {
                            html += `
                                                                                                                <div class="alert alert-warning mb-0" style="font-size: 14px;">
                                                                                                                    Belum ada hasil bacaan radiologi.
                                                                                                                </div>
                                                                                                            `;
                        }

                        html += `
                                                                                                            </div>
                                                                                                        </div>

                                                                                                    </div>

                                                                                                </div>

                                                                                            </div>
                                                                                            `;


                    });
                    $('#viewHasilRadiologi').append(html);

                    $('#viewHasilRadiologi').removeClass('d-none');
                    $('#alertHasilRadiologi').addClass('d-none');

                } else {

                    $('#viewHasilRadiologi').addClass('d-none');
                    $('#alertHasilRadiologi').removeClass('d-none');

                }

            });

        });
    </script>
@endpush