<div class="modal fade" id="modalLabRanap" tabindex="-1" aria-labelledby="#modalLabRanapLabel" aria-hidden="true"
    data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-scrollable modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" id="modalLabRanapLabel">PEMERIKSAAN PENUNJANG</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-2 gy-2" id="formInfoPasienPenunjang">
                    <div class="col-lg-2 col-md-6 col-sm-12">
                        <label for="no_rawat">No. Rawat</label>
                        <input type="text" class="form-control form-control-sm" id="no_rawat" name="no_rawat"
                            placeholder="" readonly>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <label for="">Pasien</label>
                        <div class="input-group">
                            <input type="text" class="form-control form-control-sm" id="no_rkm_medis"
                                name="no_rkm_medis" placeholder="" readonly>
                            <input type="text" class="form-control form-control-sm w-50" id="pasien" name="pasien"
                                placeholder="" readonly>

                        </div>

                    </div>
                    <div class="col-lg-2 col-md-6 col-sm-12">
                        <label for="">Tgl. Lahir/Umur</label>
                        <input type="text" class="form-control form-control-sm" id="tgl_lahir" name="tgl_lahir"
                            placeholder="" readonly>

                    </div>
                    <div class="col-lg-2 col-md-6 col-sm-12">
                        <label for="">Keluarga</label>
                        <x-input id="p_jawab" name="p_jawab" />

                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <label for="">Kamar</label>
                        <x-input id="kamar" name="kamar" readonly></x-input>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <label for="diagnosa_awal">Diagnosa Awal</label>
                        <x-input id="diagnosa_awal" name="diagnosa_awal" readonly />
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <label for="penjab">Pembiayaan</label>
                        <x-input id="penjab" name="penjab" readonly />
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12">
                        <label for="dokter_dpjp">Dokter Perujuk</label>
                        <input type="text" class="form-control form-control-sm" id="dokter_dpjp" name="dokter_dpjp"
                            placeholder="" readonly>
                    </div>
                </div>
                <ul class="nav nav-tabs" id="tabPenunjangRanap" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="laborat-tab" data-bs-toggle="tab"
                            data-bs-target="#laborat-tab-pane" type="button" role="tab" aria-controls="laborat-tab-pane"
                            aria-selected="true">Laboratorium</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="permintaan-laborat-tab" data-bs-toggle="tab"
                            data-bs-target="#permintaan-laborat-tab-pane" type="button" role="tab"
                            aria-controls="permintaan-laborat-tab-pane" aria-selected="true">Permintaan Lab</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="radiologi-tab" data-bs-toggle="tab"
                            data-bs-target="#radiologi-tab-pane" type="button" role="tab"
                            aria-controls="radiologi-tab-pane" aria-selected="false">Radiologi</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="permintaan-radiologi-tab" data-bs-toggle="tab"
                            data-bs-target="#permintaan-radiologi-tab-pane" type="button" role="tab"
                            aria-controls="permintaan-radiologi-tab-pane" aria-selected="true">Permintaan
                            Radiologi</button>
                    </li>
                </ul>
                <div class="tab-content p-2" id="myTabContent" style="height: 70vh">
                    <div class="tab-pane fade h-full show active" id="laborat-tab-pane" role="tabpanel"
                        aria-labelledby="laborat-tab" tabindex="0">

                        <ul class="nav nav-tabs" id="navPeriksaLaborat" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="tabLabPK" data-bs-toggle="tab"
                                    data-bs-target="#paneLabPK" type="button" role="tab" aria-controls="paneLabPK"
                                    aria-selected="true">Patologi Klinik</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tabLabPA" data-bs-toggle="tab" data-bs-target="#paneLabPA"
                                    type="button" role="tab" aria-controls="paneLabPA" aria-selected="true">Patologi
                                    Anatomi</button>
                            </li>
                        </ul>
                        <div class="tab-content p-2" id="tabPeriksaLaborat">
                            <div class="tab-pane fade h-full show active" id="paneLabPK" role="tabpanel"
                                aria-labelledby="tabLabPK" tabindex="0">
                                <div class="row gy-2">
                                    <div class="col-lg-8 col-sm-12">
                                        <h5 class="text-center">HASIL PEMERIKSAAN LAB</h5>
                                        <div id="hasilPermintaanLab">

                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-sm-12 mt-3">
                                        <ul class="list-group text-sm" id='listRiwayatLabPasien'>

                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade h-full" id="paneLabPA" role="tabpanel" aria-labelledby="tabLabPA"
                                tabindex="0">
                                Patologi anatomi
                            </div>
                        </div>

                    </div>
                    <div class="tab-pane fade h-100" id="permintaan-laborat-tab-pane" role="tabpanel"
                        aria-labelledby="permintaan-laborat-tab" tabindex="0">
                        @include('content.ranap.modal.penunjang.permintaan_lab')
                    </div>
                    <div class="tab-pane fade h-100" id="radiologi-tab-pane" role="tabpanel"
                        aria-labelledby="radiologi-tab" tabindex="0">
                        <div class="row gy-2">
                            <div class="col-lg-9 col-md-12 col-sm-12">
                                <div class="row" id="viewHasilRadiologi" style="">
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-12 col-sm-12">
                                <ul class="list-group text-sm" id='listRiwayatRadiologiPasien'>

                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade h-100" id="permintaan-radiologi-tab-pane" role="tabpanel"
                        aria-labelledby="permintaan-radiologi-tab" tabindex="0">
                        @include('content.ranap.modal.penunjang.permintaan_radiologi')
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal"><i
                        class="bi bi-x-circle"></i> Keluar</button>
            </div>
        </div>
    </div>
</div>
@push('script')
    <script>
        const hasilPermintaanLab = $('#hasilPermintaanLab')
        const detailPasien = $('#detailPasien')
        const formInfoPasienPenunjang = $('#formInfoPasienPenunjang')

        function modalPemeriksaanPenunjang(no_rawat) {
            const tabPenunjang = $('#tabPenunjangRanap')
            tabPenunjang.find('.nav-link').removeClass('active')
            tabPenunjang.find('[data-bs-target="#laborat-tab-pane"]').addClass('active')

            const tabContent = $('#modalLabRanap').find('#myTabContent')
            tabContent.find('> .tab-pane').removeClass('show active')
            tabContent.find('#laborat-tab-pane').addClass('show active')
            $('#tabPeriksaLaborat').find('.tab-pane').removeClass('show active')
            $('#tabPeriksaLaborat').find('#paneLabPK').addClass('show active')
            getRegPeriksa(no_rawat).done((regPeriksa) => {
                $('#modalLabRanap').modal('show')
                const kamar = regPeriksa.kamar_inap.filter((item) => {
                    return item.stts_pulang != 'Pindah Kamar'
                }).map((item) => {
                    return {
                        'bangsal': item.kamar ? item.kamar.bangsal.nm_bangsal : '-',
                        'diagnosa_awal': item?.diagnosa_awal
                    }
                })[0]

                setRiwayatLabPasien(regPeriksa.no_rkm_medis)

                formInfoPasienPenunjang.find('#no_rawat').val(no_rawat)
                formInfoPasienPenunjang.find('#pasien').val(`${regPeriksa.pasien.nm_pasien} (${regPeriksa.pasien.jk})`)
                formInfoPasienPenunjang.find('#no_rkm_medis').val(regPeriksa.no_rkm_medis)
                formInfoPasienPenunjang.find('#tgl_lahir').val(`${formatTanggal(regPeriksa.pasien.tgl_lahir)} / ${regPeriksa.umurdaftar} ${regPeriksa.sttsumur}`)
                formInfoPasienPenunjang.find('#p_jawab').val(regPeriksa.p_jawab)
                formInfoPasienPenunjang.find('#kamar').val(`${kamar ? `${kamar.bangsal} / ${hitungLamaHari(regPeriksa.tgl_registrasi)} Hari` : '-'}`)
                formInfoPasienPenunjang.find('#kd_dokter').val(regPeriksa.kd_dokter)
                formInfoPasienPenunjang.find('#dokter_dpjp').val(regPeriksa.dokter.nm_dokter)
                formInfoPasienPenunjang.find('#penjab').val(regPeriksa.penjab.png_jawab)

                detailPasien.find('#no_rawat').html(no_rawat)
                detailPasien.find('#dokter').html(regPeriksa.dokter.nm_dokter)
                formPermintaanLab.find('#no_rawat').val(no_rawat)
                formPermintaanLab.find('#dokter').val(regPeriksa.dokter.nm_dokter)
                formPermintaanLab.find('#kd_dokter').val(regPeriksa.kd_dokter)
                formPermintaanLab.find('#status').val(regPeriksa.status_lanjut.toLowerCase())

                formPermintaanRadiologi.find('#no_rawat').val(no_rawat)
                formPermintaanRadiologi.find('#kd_dokter').val(regPeriksa.kd_dokter)
                formPermintaanRadiologi.find('#dokter').val(regPeriksa.dokter.nm_dokter)
                formPermintaanRadiologi.find('#status').val(regPeriksa.status_lanjut.toLowerCase())

                detailPasien.find('#nama_pasien').html(`${regPeriksa.no_rkm_medis} ${regPeriksa.pasien.nm_pasien} / ${regPeriksa.pasien.jk}`)
                detailPasien.find('#umur').html(`${formatTanggal(regPeriksa.pasien.tgl_lahir)} / ${regPeriksa.umurdaftar} ${regPeriksa.sttsumur}`)
            })

            getHasilPermintaanLab(no_rawat)
        }




        $('#tabPenunjangRanap')
            .find('[data-bs-target="#radiologi-tab-pane"]')
            .on('shown.bs.tab', () => {
                const no_rawat = formInfoPasienPenunjang.find('#no_rawat').val();
                const no_rkm_medis = formInfoPasienPenunjang.find('#no_rkm_medis').val();
                setHasilRadiologiRanap(no_rawat);
                setRiwayatRadiologiPasien(no_rkm_medis)
            });


        function setRiwayatRadiologiPasien(no_rkm_medis) {
            const listRiwayatRadiologiPasien = $('#listRiwayatRadiologiPasien')
            $.get(`/erm/radiologi/riwayat/${no_rkm_medis}`).done((response) => {
                const {
                    data
                } = response;
                listRiwayatRadiologiPasien.empty()
                if (data.length === 0) {
                    return false;
                }

                const list = data.map((item, index) => {
                    return `<li class="list-group-item"  data-no-rawat="${item.no_rawat}" onclick="setHasilRadiologiRanap('${item.no_rawat}')">

                                        <div class="d-flex w-100">
                                            <i class="me-2 bi bi-circle-fill f-5 ${item.status === 'ralan' ? 'text-warning' : 'text-purple'}"></i>
                                            <div class="w-100">
                                                <p class="mb-0">${formatTanggal(item.tgl_permintaan)}</p>
                                                <div class="d-flex w-100 justify-content-between gap-2">
                                                <p class="mb-0" style="font-size: 0.7rem">
                                                       Dx. Klinis : ${item.diagnosa_klinis}
                                                </p>
                                                <p class="mb-0" style="font-size: 0.7rem">
                                                      ${item.informasi_tambahan !== '-' ? `<i class="bi bi-info-circle-fill text-primary"></i> ${item.informasi_tambahan}` : ''}
                                                </p>
                                                </div>
                                            </div>
                                        </div>

                            </li>`
                }).join('')

                listRiwayatRadiologiPasien.on('click', 'li', function() {
                    listRiwayatRadiologiPasien.find('li').removeClass('active');
                    $(this).addClass('active');
                });


                listRiwayatRadiologiPasien.html(list)


            })

        }

        function setRiwayatLabPasien(no_rkm_medis) {
            const listRiwayatLabPasien = $('#listRiwayatLabPasien')
            $.get(`/erm/lab/riwayat/${no_rkm_medis}`).done((response) => {
                const {
                    data
                } = response;
                listRiwayatLabPasien.empty()
                if (data.length === 0) {
                    return false;
                }

                const list = data.map((item, index) => {
                    return `<li class="list-group-item"  data-no-rawat="${item.no_rawat}" onclick="getHasilPermintaanLab('${item.no_rawat}')">
                                        <div class="d-flex w-100">
                                            <i class="me-2 bi bi-circle-fill f-5 ${item.status === 'ralan' ? 'text-warning' : 'text-purple'}"></i>
                                            <div class="w-100">
                                                <p class="mb-0">${formatTanggal(item.tgl_permintaan)}</p>
                                                <div class="d-flex w-100 justify-content-between gap-2">
                                                <p class="mb-0" style="font-size: 0.7rem">
                                                       Dx. Klinis : ${item.diagnosa_klinis}
                                                </p>
                                                <p class="mb-0" style="font-size: 0.7rem">
                                                       ${item.informasi_tambahan !== '-' ? `<i class="bi bi-info-circle-fill text-bg-primary"></i> ${item.informasi_tambahan}` : ''}
                                                </p>
                                                </div>
                                            </div>
                                        </div>

                                    </li>`
                }).join('')

                listRiwayatLabPasien.on('click', 'li', function() {
                    listRiwayatLabPasien.find('li').removeClass('active');
                    $(this).addClass('active');
                });

                listRiwayatLabPasien.html(list)
            })

        }

        function getHasilPermintaanLab(no_rawat) {
            $.get(`/erm/lab/permintaan`, {
                no_rawat: no_rawat
            }).done((response) => {
                if (typeof registerLabExportData === 'function') {
                    registerLabExportData(response);
                }
                let table = '';
                response.forEach((item, index) => {
                    table += `<div id="tablePenunjangLab${item.noorder}">

                        <div class="d-none d-flex align-items-center justify-content-between p-1 border infoPasien" style="font-size:11px">
                            <div class="p-2 bd-highlight fw-bold">No. Rawat : ${item.no_rawat} </div>
                            <div class="p-2 bd-highlight fw-bold">Nama : ${item.pasien.no_rkm_medis} -  ${item.pasien.nm_pasien}</div>
                            <div class="p-2 bd-highlight fw-bold">JK. : ${item.pasien.jk === 'L' ? 'Laki-laki' : 'Perempuan'}</div>
                            <div class="p-2 bd-highlight fw-bold">Tgl. Lahir : ${formatTanggal(item.pasien.tgl_lahir)}</div>
                        </div>
                        <div class="d-flex flex-wrap align-items-center justify-content-between bg-warning p-1 gap-1" style="font-size:12px">
                            <div class="p-2 bd-highlight fw-bold">No. Order : ${item.noorder}</div>
                            <div class="p-2 bd-highlight fw-bold">Diagnosa Klinis : ${item.diagnosa_klinis}</div>
                            <div class="p-2 bd-highlight fw-bold">Informasi : ${item.informasi_tambahan}</div>
                            <div class="p-2 bd-highlight fw-bold d-flex align-items-center gap-2">
                                <span>Tgl. Permintaan : ${splitTanggal(item.tgl_permintaan)} ${item.jam_permintaan}</span>
                                <button type="button" class="btn btn-success btn-sm py-0 px-2" style="font-size:11px" onclick="exportHasilLabToJpg('${item.noorder}')" title="Export hasil lab ke JPG (dengan identitas pasien &amp; diagnosis)">
                                    <i class="bi bi-file-earmark-image me-1"></i>Export JPG
                                </button>
                            </div>
                        </div>
                        <table class='table table-bordered table-hover'>
                            <thead>
                                <tr>
                                    <td width="">Pemeriksaan</td>
                                    <td width="20%">Hasil</td>
                                    <td width="30%">Nilai Rujukan</td>
                                    <td width="20%">Keterangan</td>
                                </tr>
                            </thead>
                            <tbody>
                                    ${renderHasilPermintaanLab(item.hasil)}
                                    <tr>
                                        <td colspan="4" class="">Dokter PJ. Lab : <strong>${item.hasil[0]?.dokter.nm_dokter}</strong></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" class="">Saran : <strong>${item.saran_kesan ? item.saran_kesan.saran : '-'}</strong></td>
                                        <td colspan="2" class="">Kesan : <strong>${item.saran_kesan ? item.saran_kesan.kesan : '-'}</strong></td>
                                    </tr>
                            </tbody>
                        </table>
                        </div>`

                })

                hasilPermintaanLab.html(table);

            })
        }

        function renderHasilPermintaanLab(data) {
            let html = '';
            data.forEach((item) => {
                const detail = item.detail.map((detail, index) => {
                    const labStatus = (typeof getLabelLab === 'function') ? getLabelLab(detail.keterangan) : { badge: '' };
                    return `<tr class="${setWarnaPemeriksaan(detail.keterangan)}" onclick="setTextHasil(this)">
                                    <td>${detail.template.Pemeriksaan}</td>
                                    <td>${detail.nilai} ${detail.template.satuan}</td>
                                    <td>${detail.nilai_rujukan} ${detail.template.satuan}</td>
                                    <td>${labStatus.badge || '-'}</td>
                                </tr>`

                }).join('');
                html += `
                            <tr class="table-secondary">
                                <th colspan="4">${item.jns_perawatan_lab.nm_perawatan}</th>

                            </tr>
                            ${detail}
                        `
            })
            return html

        }

        function renderDetailHasilPemeriksaanLab(data) {
            return data.map((item) => {
                const labStatus = (typeof getLabelLab === 'function') ? getLabelLab(item.keterangan) : { badge: '' };
                return `<tr class="${setWarnaPemeriksaan(item.keterangan)}" onclick="setTextHasil(this)">
                                    <td>${item.template.Pemeriksaan}</td>
                                    <td>${item.nilai} ${item.template.satuan}</td>
                                    <td>${item.nilai_rujukan} ${item.template.satuan}</td>
                                    <td>${labStatus.badge || '-'}</td>
                                </tr>`
            }).join('');
        }


        $('#modalLabRanap').on('hidden.bs.modal', function() {
            $('#tabel-lab').empty()
            $('#tbHasilRadiologi tbody').empty()
            tableHasilPermintaan.find('tbody').empty();
            tableHasilPermintaan.addClass('d-none');

        })

        function setTextHasil(element) {

            const textHasil = $('#formHasilKritis').find('textarea[name="hasil"]');

            if (!textHasil) {
                return false;
            }

            const pemeriksaan = $(element).find('td:nth-child(1)').text()
            const hasil = $(element).find('td:nth-child(2)').text()
            const keterangan = $(element).find('td:nth-child(4)').text()

            let stringHasil = $('#formHasilKritis').find('textarea[name="hasil"]').val();

            stringHasil += `${pemeriksaan} : ${hasil}; \n`

            $('#formHasilKritis').find('textarea[name="hasil"]').val(stringHasil)
        }

        function renderToImagePenunjangLab(index) {
            if (typeof exportHasilLabToJpg === 'function') {
                exportHasilLabToJpg(index);
                return;
            }
            const content = document.getElementById(`tablePenunjangLab${index}`);
            if (!content) return;
            const infoEl = content.querySelector('.infoPasien');
            if (infoEl) infoEl.classList.remove('d-none');

            html2canvas(content, { scale: 2, backgroundColor: '#ffffff' }).then(function(canvas) {
                const imageDataURL = canvas.toDataURL('image/jpeg', 0.95);
                const link = document.createElement('a');
                link.href = imageDataURL;
                link.download = `${index}.jpg`;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);

                Swal.fire({
                    icon: 'success',
                    text: 'Gambar JPG berhasil diunduh',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000
                }).then(() => {
                    if (infoEl) infoEl.classList.add('d-none');
                });
            }).catch(function(error) {
                if (infoEl) infoEl.classList.add('d-none');
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan!',
                    text: error.message
                });
            });
        }

        function setHasilRadiologiRanap(no_rawat) {
            const container = $('#viewHasilRadiologi');
            container.empty();

            getPermintaanRadiologi(no_rawat).done((permintaan) => {
                // if (!Array.isArray(permintaan) || permintaan.length === 0) {
                //     $('#viewHasilRadiologi').hide();
                //     $('#alertHasilRadiologi').show();
                //     return;
                // }
                //
                // $('#viewHasilRadiologi').show();
                // $('#alertHasilRadiologi').hide();

                permintaan.forEach((prm) => {
                    let jenisPemeriksaan = '';
                    let hasilPemeriksaan = '';
                    let gambarHtml = '';
                    let adaGambar = false;

                    // --- Jenis Pemeriksaan ---
                    (prm.periksa_radiologi || []).forEach((periksa) => {
                        if (periksa.tgl_periksa === prm.tgl_hasil && periksa.jam === prm.jam_hasil) {
                            jenisPemeriksaan += `<span class="badge bg-primary me-1 mb-1 px-2 py-1" style="font-size: 12px; font-weight: 500;">${periksa.jns_perawatan?.nm_perawatan || '-'}</span>`;
                        }
                    });

                    // --- Hasil Pemeriksaan ---
                    (prm.hasil_radiologi || []).forEach((hasil) => {
                        if (hasil.tgl_periksa === prm.tgl_hasil && hasil.jam === prm.jam_hasil) {
                            hasilPemeriksaan += `<div class="p-3 rounded-3 border mb-2" style="background: #f8fafc; border-color: #cbd5e1 !important; font-size: 15px; line-height: 1.7; color: #0f172a; white-space: pre-wrap;">${stringPemeriksaan(hasil.hasil)}</div>`;
                        }
                    });

                    const judulCaption = `${splitTanggal(prm.tgl_hasil)} ${prm.jam_hasil || ''} — Radiologi`;
                    const captionEsc = judulCaption.replace(/'/g, "\\'").replace(/"/g, '&quot;');

                    // --- Gambar Radiologi (Full Rasio di Kiri + Full Screen) ---
                    if (prm.gambar_radiologi && prm.gambar_radiologi.length) {
                        prm.gambar_radiologi.forEach((gambar, gIdx) => {
                            if (gambar.tgl_periksa === prm.tgl_hasil && gambar.jam === prm.jam_hasil) {
                                adaGambar = true;
                                const gbr = getBaseUrl(`/webapps/radiologi/${gambar.lokasi_gambar}`);
                                const gbrEsc = gbr.replace(/'/g, "\\'");
                                gambarHtml += `
                                    <div class="mb-2 rounded-3 overflow-hidden border shadow-sm" style="background: #0f172a; border-color: #1e293b !important;">
                                        <div class="position-relative d-flex align-items-center justify-content-center p-2" style="min-height: 220px;">
                                            <img src="${gbr}"
                                                 alt="Gambar Radiologi ${gIdx + 1}"
                                                 class="img-fluid rounded"
                                                 style="width: 100%; height: auto; max-height: 480px; object-fit: contain; cursor: zoom-in;"
                                                 onclick="openRadiologiFullscreen('${gbrEsc}', '${captionEsc}')"
                                                 title="Klik untuk tampilan layar penuh (Full Screen)">
                                            <button type="button"
                                                    class="btn btn-dark btn-sm position-absolute top-0 end-0 m-2 d-inline-flex align-items-center gap-1 shadow"
                                                    style="background: rgba(15, 23, 42, 0.85); border: 1px solid rgba(255,255,255,0.25);"
                                                    onclick="openRadiologiFullscreen('${gbrEsc}', '${captionEsc}')">
                                                <i class="bi bi-arrows-fullscreen"></i> Full Screen
                                            </button>
                                        </div>
                                        <div class="px-2.5 py-1.5 d-flex align-items-center justify-content-between gap-2" style="background: #1e293b;">
                                            <span class="text-light small opacity-75">Gambar ${gIdx + 1}</span>
                                            <button type="button"
                                                    class="btn btn-success btn-sm fw-semibold d-inline-flex align-items-center gap-1"
                                                    onclick="openRadiologiFullscreen('${gbrEsc}', '${captionEsc}')">
                                                <i class="bi bi-arrows-fullscreen"></i> Full Screen
                                            </button>
                                        </div>
                                    </div>`;
                            }
                        });
                    }

                    if (!adaGambar) {
                        gambarHtml = `
                            <div class="alert alert-secondary text-center py-4 mb-0" style="font-size: 13.5px;">
                                <i class="bi bi-eye-slash fs-4 d-block mb-1 text-muted"></i>
                                Gambar radiologi kosong
                            </div>`;
                    }

                    // --- Card Template (Gambar Kiri Full Rasio + Keterangan/Hasil Kanan Font Besar) ---
                    const card = `
                        <div class="col-12 mb-3">
                            <div class="card shadow-sm border">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                                    <h6 class="card-title m-0 fw-bold text-dark" style="font-size: 14.5px;">
                                        <i class="bi bi-calendar-event text-primary me-1"></i> ${splitTanggal(prm.tgl_hasil)} ${prm.jam_hasil || ''}
                                    </h6>
                                </div>
                                <div class="card-body p-3">
                                    <div class="row g-3 align-items-start">
                                        <div class="col-12 col-lg-6">
                                            <div class="fw-bold text-primary mb-2" style="font-size: 13.5px;">
                                                <i class="bi bi-images me-1"></i>Gambar Radiologi
                                            </div>
                                            ${gambarHtml}
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <div class="border rounded-3 p-2.5 mb-3 bg-white" style="font-size: 13.5px; line-height: 1.55;">
                                                <div class="mb-1.5">
                                                    <span class="fw-semibold text-secondary">Diagnosa Klinis:</span>
                                                    <span class="text-dark fw-semibold">${prm.diagnosa_klinis || '-'}</span>
                                                </div>
                                                <div class="mb-1.5">
                                                    <span class="fw-semibold text-secondary">Informasi Medis:</span>
                                                    <span class="text-dark">${prm.informasi_tambahan || '-'}</span>
                                                </div>
                                                <div>
                                                    <span class="fw-semibold text-secondary d-block mb-1">Jenis Pemeriksaan:</span>
                                                    <div>${jenisPemeriksaan || '-'}</div>
                                                </div>
                                            </div>
                                            <div class="hasil-pemeriksaan">
                                                <p class="fw-bold text-success mb-2" style="font-size: 14px;">
                                                    <i class="bi bi-file-earmark-medical me-1"></i>Keterangan / Hasil Pemeriksaan:
                                                </p>
                                                ${hasilPemeriksaan || '<div class="alert alert-warning mb-0" style="font-size: 14px;">Belum ada hasil pemeriksaan.</div>'}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;

                    container.append(card);
                });
            });
        }
    </script>
@endpush
