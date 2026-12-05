<div class="row">
    <div class="col-md-12 col-sm-12 col-lg-2 mb-2">
        <nav class="navbar navbar-expand-lg bg-light">
            <div class="container-fluid">
                <a href="javascript:void(0)" class="nav-brand"></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target=".navbarListRiwayatPemeriksaan" aria-controls="navbarListRiwayatPemeriksaan" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarListRiwayatPemeriksaan">
                    <ul class="navbar-nav nav flex-column me-auto mb-2 mb-lg-0 nav-tab-riwayat navTabRiwayatPemeriksaan" id="">

                    </ul>
                </div>
            </div>
        </nav>
    </div>
    <div class="col-md-12 col-sm-12 col-lg-10">
        <div class="card">
            <div class="card-body">
                <nav class="card-text">
                    <div class="nav nav-tabs" id="nav-tab-riwayat-pemeriksaan" role="tablist">
                        <button class="nav-link nav-pemeriksaan-tab active" id="" data-bs-toggle="tab" data-bs-target=".nav-pemeriksaan" type="button" role="tab" aria-controls=".nav-pemeriksaan" aria-selected="true">Pemeriksaan</button>
                        <button class="nav-link nav-resume-tab" id="" data-bs-toggle="tab" data-bs-target=".nav-resume" type="button" role="tab" aria-controls=".nav-resume" aria-selected="false">Resume Medis</button>
                        <button class="nav-link nav-penunjang-tab" id="" data-bs-toggle="tab" data-bs-target=".nav-penunjang" type="button" role="tab" aria-controls=".nav-penunjang" aria-selected="false">Penunjang</button>
                        <button class="nav-link nav-askep-poli-tab" id="" data-bs-toggle="tab" data-bs-target=".nav-askep-poli" type="button" role="tab" aria-controls=".nav-askep-poli" aria-selected="false">Asesmen Keperawatan &amp; Kebidanan</button>
                    </div>
                </nav>
                <div class="tab-content p-2 content-scrolled nav-tabContent" id="">
                    <div class="card mb-2 infoRegistrasi">
                        <div class="card-body" id="">
                            <div class="row">
                                <div class="col-md-6 col-lg-6 col-sm-12">
                                    <table class="table table-sm">
                                        <tbody>
                                            <tr>
                                                <th width="35%">Tgl. Registrasi</th>
                                                <td width="1%">:</td>
                                                <td class="tgl_registrasi">23 September 2025 14:52:36</td>
                                            </tr>
                                            <tr>
                                                <th>No Rawat</th>
                                                <td width="1%">:</td>
                                                <td class="no_rawat"></td>
                                            </tr>
                                            <tr>
                                                <th>Nama (No. RM)</th>
                                                <td width="1%">:</td>
                                                <td class="nm_pasien"></td>
                                            </tr>
                                            <tr>
                                                <th>Tgl. Lahir / Umur</th>
                                                <td width="1%">:</td>
                                                <td class="tgl_lahir"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="col-md-6 col-lg-6 col-sm-12">
                                    <table class="table table-sm">
                                        <tbody>
                                            <tr>
                                                <th width="35%">Unit / Poliklinik</th>
                                                <td width="1%">:</td>
                                                <td class="poliklinik"></td>
                                            </tr>
                                            <tr>
                                                <th>Dokter</th>
                                                <td width="1%">:</td>
                                                <td class="dokter"></td>
                                            </tr>
                                            <tr>
                                                <th>Cara Bayar</th>
                                                <td width="1%">:</td>
                                                <td class="penjab"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade nav-pemeriksaan show active" id="" role="tabpanel" aria-labelledby="nav-pemeriksaan-tab" tabindex="0">
                        <div class="card-text">

                            <div class="dxpxPasien" id="">
                                <div class="card position-relative mt-2">
                                    <div class="card-header">
                                        <span>Diagnosa & Prosedur</span>
                                    </div>
                                    <div class="card-body" id="">
                                        <div class="row">
                                            <div class="col-sm-12 col-md-6 col-lg-6">
                                                <div class="card cardDiagnosaPasien" id="">
                                                    <div class="card-header">
                                                        Diagnosa
                                                    </div>
                                                    <div class="card-body bodyDiagnosaPasien">
                                                        <div class="card-text">

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-12 col-md-6 col-lg-6">
                                                <div class="card">
                                                    <div class="card-header">
                                                        Prosedur
                                                    </div>
                                                    <div class="card-body bodyProsedurPasien">
                                                        <div class="card-text">

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="" id="laporanOperasi" style="display:none">
                                 <div class="card position-relative mt-2">
                                     <div class="card-header" aria-controls="collapseLaporanOperasi" data-bs-toggle="collapse" data-bs-target="#collapseLaporanOperasi">
                                         <span>Laporan Operasi</span>
                                         <a class="position-absolute top-0 end-0 me-2 mt-2" style="color:#000" data-bs-toggle="collapse" href="#collapseLaporanOperasi" role="button" aria-expanded="false" aria-controls="collapseLaporanOperasi"><i class="bi bi-x"></i></a>
                                     </div>
                                     <div class="card-body collapse show" id="collapseLaporanOperasi">

                                     </div>
                                 </div>
                             </div> --}}
                            <div class="periksaRawatJalan d-none" id="">
                                <div class="card mt-2">
                                    <div class="card-header">
                                        <span>Pemeriksaan Rawat Jalan</span>
                                    </div>
                                    <div class="card-body">
                                        <div class="row container-periksa">
                                            <div class="col-md-6 col-lg-5 col-sm-12 mb-1 template-periksa-fisik d-none">
                                                <div class="card">
                                                    <div class="card-header card-text">

                                                    </div>
                                                    <div class="card-body">
                                                        <table class="table borderless table-sm table-responsive" cellpadding="5" cellspacing="0">
                                                            <tbody>
                                                                <tr>
                                                                    <th width="20%">Tinggi</th>
                                                                    <td>:</td>
                                                                    <td class="tinggi"></td>
                                                                    <th width="10%">Berat</th>
                                                                    <td>:</td>
                                                                    <td class="berat"></td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="20%">Suhu</th>
                                                                    <td>:</td>
                                                                    <td class="suhu_tubuh"></td>
                                                                    <th width="10%">Tensi</th>
                                                                    <td>:</td>
                                                                    <td class="tensi"></td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="10%">Kesadaran</th>
                                                                    <td>:</td>
                                                                    <td class="kesadaran"></td>
                                                                    <th width="10%">GCS</th>
                                                                    <td>:</td>
                                                                    <td class="gcs"></td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="10%">Respirasi</th>
                                                                    <td>:</td>
                                                                    <td class="respirasi"></td>
                                                                    <th width="10%">Nadi</th>
                                                                    <td>:</td>
                                                                    <td class="nadi"></td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="10%">SpO2</th>
                                                                    <td>:</td>
                                                                    <td class="spo2">100 %</td>
                                                                    <th width="10%">Alergi</th>
                                                                    <td>:</td>
                                                                    <td class="alergi">-</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-lg-7 col-sm-12 mb-1 template-periksa-soap d-none">
                                                <div class="card">
                                                    <div class="card-header card-text">

                                                    </div>
                                                    <div class="card-body">
                                                        <table class="table table-sm table-responsive borderless" cellpadding="5" cellspacing="0">
                                                            <tbody>
                                                                <tr>
                                                                    <th width="20%">Subyek</th>
                                                                    <td>:</td>
                                                                    <td class="keluhan"></td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="20%">Obyek</th>
                                                                    <td>:</td>
                                                                    <td class="pemeriksaan"></td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="20%">Asesmen</th>
                                                                    <td>:</td>
                                                                    <td class="penilaian"></td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="20%">Plan</th>
                                                                    <td>:</td>
                                                                    <td class="rtl"></td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="20%">Instruksi</th>
                                                                    <td>:</td>
                                                                    <td class="instruksi"></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="periksaRawatInap d-none" id="">
                                <div class="card mt-2">
                                    <div class="card-header">
                                        <span>Pemeriksaan Rawat Inap</span>
                                    </div>
                                    <div class="card-body">
                                        <div class="row container-periksa-inap">
                                            <div class="col-md-6 col-lg-5 col-sm-12 mb-1 template-periksa-fisik d-none">
                                                <div class="card">
                                                    <div class="card-header card-text">

                                                    </div>
                                                    <div class="card-body">
                                                        <table class="table borderless table-sm table-responsive" cellpadding="5" cellspacing="0">
                                                            <tbody>
                                                                <tr>
                                                                    <th width="20%">Tinggi</th>
                                                                    <td>:</td>
                                                                    <td class="tinggi"></td>
                                                                    <th width="10%">Berat</th>
                                                                    <td>:</td>
                                                                    <td class="berat"></td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="20%">Suhu</th>
                                                                    <td>:</td>
                                                                    <td class="suhu_tubuh"></td>
                                                                    <th width="10%">Tensi</th>
                                                                    <td>:</td>
                                                                    <td class="tensi"></td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="10%">Kesadaran</th>
                                                                    <td>:</td>
                                                                    <td class="kesadaran"></td>
                                                                    <th width="10%">GCS</th>
                                                                    <td>:</td>
                                                                    <td class="gcs"></td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="10%">Respirasi</th>
                                                                    <td>:</td>
                                                                    <td class="respirasi"></td>
                                                                    <th width="10%">Nadi</th>
                                                                    <td>:</td>
                                                                    <td class="nadi"></td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="10%">SpO2</th>
                                                                    <td>:</td>
                                                                    <td class="spo2">100 %</td>
                                                                    <th width="10%">Alergi</th>
                                                                    <td>:</td>
                                                                    <td class="alergi">-</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6 col-lg-7 col-sm-12 mb-1 template-periksa-soap d-none">
                                                <div class="card">
                                                    <div class="card-header card-text">

                                                    </div>
                                                    <div class="card-body">
                                                        <table class="table table-sm table-responsive borderless" cellpadding="5" cellspacing="0">
                                                            <tbody>
                                                                <tr>
                                                                    <th width="20%">Subyek</th>
                                                                    <td>:</td>
                                                                    <td class="keluhan"></td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="20%">Obyek</th>
                                                                    <td>:</td>
                                                                    <td class="pemeriksaan"></td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="20%">Asesmen</th>
                                                                    <td>:</td>
                                                                    <td class="penilaian"></td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="20%">Plan</th>
                                                                    <td>:</td>
                                                                    <td class="rtl"></td>
                                                                </tr>
                                                                <tr>
                                                                    <th width="20%">Instruksi</th>
                                                                    <td>:</td>
                                                                    <td class="instruksi"></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="" id="obat" style="display:none">
                                 <div class="card position-relative mt-2">
                                     <div class="card-header" aria-controls="collapsePemberianObat" data-bs-toggle="collapse" data-bs-target="#collapsePemberianObat">
                                         <span>Pemberian Obat</span>
                                         <a class="position-absolute top-0 end-0 me-2 mt-2" style="color:#000" data-bs-toggle="collapse" href="#collapsePemberianObat" role="button" aria-expanded="false" aria-controls="collapsePemberianObat"><i class="bi bi-x"></i></a>
                                     </div>
                                     <div class="card-body collapse" id="collapsePemberianObat">

                                     </div>
                                 </div>
                             </div> --}}
                        </div>
                    </div>
                    <div class="tab-pane fade nav-resume" id="" role="tabpanel" aria-labelledby=".nav-resume-tab" tabindex="0">
                        <div class="card resumeMedis" id="" style="display: none">
                            <div class="card-header">
                                <small>Resume Medis</small>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6 col-lg-6 mt-2">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="card-text" id="resume-info-left">

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-lg-6 mt-2">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="card-text" id="resume-info-right">

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-12 col-lg-12 mt-2">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="card-text" id="resume-content">

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade nav-penunjang" id="" role="tabpanel" aria-labelledby="nav-penunjang-tab" tabindex="0">
                        {{-- <div class="" id="berkasPenunjang">
                             @include('content.ranap.modal.riwayat._berkas')
                         </div>

                         <div class="" id="catatanPerawatan">
                             <div class="card position-relative mt-2">
                                 <div class="card-header" aria-controls="collapseCatatanPerawatan" data-bs-toggle="collapse" data-bs-target="#collapseCatatanPerawatan">
                                     <div class="card-text">
                                         <span>Catatan Keperawatan</span>
                                     </div>

                                 </div>
                                 <div class="card-body card-text collapse" id="collapseCatatanPerawatan">
                                     <div class="card">
                                         <div class="card-body">
                                             <div class="mt-2" id="contentCatatanPerawatan"></div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div> --}}
                        {{-- <div class="" id="hasilLab">
                             @include('content.ranap.modal.riwayat._lab')
                         </div>
                         <div class="" id="hasilRadiologi">
                             @include('content.ranap.modal.riwayat._radiologi')
                         </div>
                         <div class="" id="riwayatSkriningTb">
                             @include('content.ranap.modal.riwayat._skriningTB')
                         </div> --}}
                    </div>
                    <div class="tab-pane fade nav-askep-poli" id="" role="tabpanel" aria-labelledby="nav-askep-poli-tab" tabindex="0">
                        <div id="containerRiwayatAskepPoli" class="mt-2">
                            <div class="alert alert-light border text-muted text-center small mb-0">
                                Memuat data asesmen keperawatan &amp; kebidanan...
                            </div>
                        </div>
                    </div>


                </div>

            </div>
        </div>
    </div>
</div>



@push('script')
    <script>
        const navTabRiwayatPemeriksaan = $('.navTabRiwayatPemeriksaan');

        const btnTabRiwayatPemeriksaan = $('button[data-bs-target="#tab-riwayat-pane"]');

        btnTabRiwayatPemeriksaan.on('shown.bs.tab', function(e, x, y) {
            const no_rkm_medis = formSoapPoli.find('input[name=no_rkm_medis]').val();
            setRiwayatPemeriksaan(no_rkm_medis);
            if (typeof updateActionButtons === 'function') {
                updateActionButtons('');
            } else {
                $('.btnAction').addClass('d-none');
            }
        })


        function setRiwayatPemeriksaan(no_rkm_medis) {
            getRiwayatPasien(no_rkm_medis, 'DESC').done((response) => {
                const regPeriksa = response.reg_periksa.map((item, index) => {
                    if (index == 0) {
                        active = 'active';
                        setDetailRiwayat(item.no_rawat, item.kd_poli)
                    } else {
                        active = '';
                    }
                    return `<li class="nav-item list">
                            <a class="nav-link link-riwayat ${active}" aria-current="page" href="#" onclick="setDetailRiwayat('${item.no_rawat}', '${item.kd_poli}', this)">
                                ${item.status_lanjut.toUpperCase() == 'RALAN' ? '<i class="bi bi-circle-fill text-warning"></i>' : '<i class="bi bi-circle-fill text-purple"></i>'} ${item.status_lanjut.toUpperCase() } : ${splitTanggal(item.tgl_registrasi)} 
                                <br><small class="text-muted">${item.poliklinik.nm_poli.length > 20 ? item.poliklinik.nm_poli.substring(0, 20) + '...' : item.poliklinik.nm_poli}</small>
                                </a>
                        </li>`;
                })
                navTabRiwayatPemeriksaan.html(regPeriksa)
            })
        }

        function setDetailRiwayat(no_rawat, kd_poli, e) {

            navTabRiwayatPemeriksaan.find('.link-riwayat').removeClass('active');
            if (e) $(e).addClass('active');
            const infoRegistrasi = $('.infoRegistrasi')

            getRegPeriksa(no_rawat).done((response) => {
                const hitung = hitungUmurDaftar(response.pasien?.tgl_lahir, response.tgl_registrasi);

                const umur = `${hitung.tahun} Thn ${hitung.bulan} Bln ${hitung.hari} Hr`

                infoRegistrasi.find('.tgl_registrasi').text(`${formatTanggal(response.tgl_registrasi)} ${response.jam_reg}` || '-')
                infoRegistrasi.find('.no_rawat').text(response.no_rawat || '-')
                infoRegistrasi.find('.nm_pasien').text(`${response.pasien?.nm_pasien || '-'} (${response.no_rkm_medis || '-'})`)
                infoRegistrasi.find('.tgl_lahir').text(`${formatTanggal(response.pasien?.tgl_lahir) || '-'} / ${ umur || '-'}`)
                infoRegistrasi.find('.poliklinik').text(response.poliklinik?.nm_poli || '-')
                infoRegistrasi.find('.dokter').text(response.dokter?.nm_dokter || '-')
                infoRegistrasi.find('.penjab').text(response.penjab?.png_jawab || '-')

            })

            setPemeriksaanRawatJalan(no_rawat, kd_poli)
            setICDPasien(no_rawat)
            setPemeriksaanRawatInap(no_rawat)
            setRiwayatAskepPoli(no_rawat)

        }
        btnTabRiwayatPemeriksaan.on('hide.bs.tab', function(e, x, y) {
            navTabRiwayatPemeriksaan.empty()
        })

        function setPemeriksaanRawatJalan(no_rawat, kd_poli) {
            const periksaRawatJalan = $('.periksaRawatJalan')
            const container = $('.container-periksa')

            getPemeriksaanPoli(no_rawat, kd_poli).done((response) => {
                // bersihkan hasil sebelumnya (kecuali template)
                container.find('.col-md-6:not(.template-periksa-fisik):not(.template-periksa-soap)').remove()

                if (!response.length) {
                    periksaRawatJalan.addClass('d-none')
                    return
                }

                periksaRawatJalan.removeClass('d-none')

                response.forEach((item, index) => {
                    // clone fisik
                    const fisik = container.find('.template-periksa-fisik')
                        .clone()
                        .removeClass('template-periksa-fisik d-none')

                    fisik.find(".card-header").html(`${formatTanggal(item.tgl_perawatan) || '-'}`).addClass(`header-${index}`)

                    fisik.find(".tinggi").text(item.tinggi || "-")
                    fisik.find(".berat").text(item.berat || "-")
                    fisik.find(".suhu_tubuh").text(item.suhu_tubuh || "-")
                    fisik.find(".tensi").text(item.tensi || "-")
                    fisik.find(".kesadaran").text(item.kesadaran || "-")
                    fisik.find(".gcs").text(item.gcs || "-")
                    fisik.find(".respirasi").text(item.respirasi || "-")
                    fisik.find(".nadi").text(item.nadi || "-")
                    fisik.find(".spo2").text(item.spo2 || "-")
                    fisik.find(".alergi").text(item.alergi || "-")

                    // clone soap
                    const soap = container.find('.template-periksa-soap')
                        .clone()
                        .removeClass('template-periksa-soap d-none')

                    soap.find(".card-header").html(`<i class="bi bi-user"></i>${item.pegawai?.nama}`).addClass(`header-${index}`)

                    soap.find(".keluhan").text(item.keluhan || "-")
                    soap.find(".pemeriksaan").text(item.pemeriksaan || "-")
                    soap.find(".penilaian").text(item.penilaian || "-")
                    soap.find(".rtl").text(item.rtl || "-")
                    soap.find(".instruksi").text(item.instruksi || "-")

                    const headerClass = item.nip?.startsWith("1.") ? "bg-primary text-white" : "bg-warning text-dark";

                    fisik.find(`.header-${index}`).addClass(headerClass)
                    soap.find(`.header-${index}`).addClass(headerClass)

                    // append ke container
                    container.append(fisik).append(soap)
                })
            })
        }

        function setPemeriksaanRawatInap(no_rawat) {
            const periksaRawatInap = $('.periksaRawatInap')
            const container = $('.container-periksa-inap')

            getPemeriksaanRanap(no_rawat).done((response) => {
                // bersihkan hasil sebelumnya (kecuali template)
                container.find('.col-md-6:not(.template-periksa-fisik):not(.template-periksa-soap)').remove()

                if (!response.length) {
                    periksaRawatInap.addClass('d-none')
                    return
                }

                periksaRawatInap.removeClass('d-none')

                response.forEach((item, index) => {
                    // clone fisik
                    const fisik = container.find('.template-periksa-fisik')
                        .clone()
                        .removeClass('template-periksa-fisik d-none')

                    fisik.find(".card-header").html(`${formatTanggal(item.tgl_perawatan) || '-'}`).addClass(`header-${index}`)

                    fisik.find(".tinggi").text(item.tinggi || "-")
                    fisik.find(".berat").text(item.berat || "-")
                    fisik.find(".suhu_tubuh").text(item.suhu_tubuh || "-")
                    fisik.find(".tensi").text(item.tensi || "-")
                    fisik.find(".kesadaran").text(item.kesadaran || "-")
                    fisik.find(".gcs").text(item.gcs || "-")
                    fisik.find(".respirasi").text(item.respirasi || "-")
                    fisik.find(".nadi").text(item.nadi || "-")
                    fisik.find(".spo2").text(item.spo2 || "-")
                    fisik.find(".alergi").text(item.alergi || "-")

                    // clone soap
                    const soap = container.find('.template-periksa-soap')
                        .clone()
                        .removeClass('template-periksa-soap d-none')

                    soap.find(".card-header").html(`<i class="bi bi-user"></i>${item.pegawai?.nama}`).addClass(`header-${index}`)

                    soap.find(".keluhan").text(item.keluhan || "-")
                    soap.find(".pemeriksaan").text(item.pemeriksaan || "-")
                    soap.find(".penilaian").text(item.penilaian || "-")
                    soap.find(".rtl").text(item.rtl || "-")
                    soap.find(".instruksi").text(item.instruksi || "-")
                    const headerClass = item.nip?.startsWith("1.") ? "bg-warning text-dark" : "bg-primary text-white";


                    fisik.find(`.header-${index}`).addClass(headerClass)
                    soap.find(`.header-${index}`).addClass(headerClass)
                    // append ke container
                    container.append(fisik).append(soap)
                })
            })
        }




        function setICDPasien(no_rawat) {
            getDiagnosaPasien(no_rawat).done((response) => {
                const bodyDiagnosaPasien = $('.bodyDiagnosaPasien .card-text')
                bodyDiagnosaPasien.empty()
                if (!response.length) {
                    bodyDiagnosaPasien.html('<p class="text-center fw-bold text-danger">Tidak ada diagnosa</p>')
                    return
                }
                const listDiagnosa = response.map((item, index) => {
                    return `<p class="mb-1 ${item.prioritas ===1 ? 'fw-bold' : '' }">${item.prioritas}. ${item.kd_penyakit} - ${item.penyakit.nm_penyakit} ${ item.prioritas===1 ? '<span class="text-danger">*</span>' : ''  }</p>`;
                })
                bodyDiagnosaPasien.html(listDiagnosa)
            })

            getProsedurPasien(no_rawat).done((response) => {
                const bodyProsedurPasien = $('.bodyProsedurPasien .card-text')
                bodyProsedurPasien.empty()
                if (!response.length) {
                    bodyProsedurPasien.html('<p class="text-center fw-bold text-danger">Tidak ada prosedur</p>')
                    return
                }
                const listProsedur = response.map((item, index) => {
                    return `<p class="mb-1">${index + 1}. ${item.kode} - ${item.icd9.deskripsi_pendek}</p>`;
                })
                bodyProsedurPasien.html(listProsedur)
            })

        }

        function _rpVal(v) {
            return (v !== null && v !== undefined && String(v).trim() !== '') ? String(v) : '-';
        }

        function _rpTglJam(tgl) {
            if (!tgl) return '-';
            const p = String(tgl).split(' ');
            return p[1] ? `${formatTanggal(p[0])} ${p[1]}` : formatTanggal(p[0]);
        }

        function _rpCardAskep(uid, title, printUrl, petugas, tgl, bodyHtml) {
            const btnCetak = printUrl
                ? `<a href="${printUrl}" target="_blank" class="btn btn-outline-secondary btn-sm py-0 px-2" style="font-size:11px" onclick="event.stopPropagation()"><i class="bi bi-printer"></i> Cetak</a>`
                : '';
            return `
                <div class="card position-relative mb-2">
                    <div class="card-header d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#${uid}" role="button" aria-expanded="true" aria-controls="${uid}">
                        <div>
                            <strong>${title}</strong>
                            <small class="text-muted ms-2">${tgl} &bull; ${petugas}</small>
                        </div>
                        ${btnCetak}
                    </div>
                    <div class="card-body collapse show" id="${uid}">
                        ${bodyHtml}
                    </div>
                </div>`;
        }

        function setRiwayatAskepPoli(no_rawat) {
            const $box = $('#containerRiwayatAskepPoli');
            if (!$box.length || !no_rawat) return;
            $box.html('<div class="alert alert-light border text-muted text-center small mb-0">Memuat data asesmen keperawatan &amp; kebidanan...</div>');

            const isValidObj = (d) => d && typeof d === 'object' && !Array.isArray(d) && d.no_rawat;
            const safeReq = (fn) => {
                const dfd = $.Deferred();
                if (typeof fn !== 'function') return dfd.resolve(null).promise();
                try {
                    fn(no_rawat).done((res) => dfd.resolve(res)).fail(() => dfd.resolve(null));
                } catch (e) {
                    dfd.resolve(null);
                }
                return dfd.promise();
            };

            $.when(
                safeReq(typeof getAskepRalanKandungan === 'function' ? getAskepRalanKandungan : null),
                safeReq(typeof getAskepRanapKandungan === 'function' ? getAskepRanapKandungan : null),
                safeReq(typeof getAskepRalanAnak === 'function' ? getAskepRalanAnak : null),
                safeReq(typeof getAskepRanapAnak === 'function' ? getAskepRanapAnak : null),
                safeReq(typeof getAskepRanapNeonatus === 'function' ? getAskepRanapNeonatus : null),
                safeReq(typeof getAskepUgd === 'function' ? getAskepUgd : null)
            ).done((dKebRalan, dKebRanap, dAnakRalan, dAnakRanap, dNeoRanap, dUgd) => {

                let cards = '';
                const enc = encodeURIComponent(no_rawat);

                if (isValidObj(dKebRalan)) {
                    const petugas = dKebRalan.petugas ? dKebRalan.petugas.nama : _rpVal(dKebRalan.nip);
                    cards += _rpCardAskep('rpAskepKebRalan', 'Asesmen Awal Kebidanan Rawat Jalan', `/erm/asesmen-keperawatan/kandungan/print?no_rawat=${enc}`, petugas, _rpTglJam(dKebRalan.tanggal), `
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-sm table-responsive borderless m-0">
                                    <tr><th width="38%">TTV</th><td>: TD ${_rpVal(dKebRalan.td)} | Nadi ${_rpVal(dKebRalan.nadi)} | RR ${_rpVal(dKebRalan.rr)} | Suhu ${_rpVal(dKebRalan.suhu)}&deg;C | BB/TB ${_rpVal(dKebRalan.bb)}/${_rpVal(dKebRalan.tb)}</td></tr>
                                    <tr><th>Keluhan Utama</th><td>: ${_rpVal(dKebRalan.keluhan_utama)}</td></tr>
                                    <tr><th>Obstetri</th><td>: G${_rpVal(dKebRalan.g)} P${_rpVal(dKebRalan.p)} A${_rpVal(dKebRalan.a)} | HPHT: ${_rpVal(dKebRalan.hpht)} | TP: ${_rpVal(dKebRalan.tp)} | UK: ${_rpVal(dKebRalan.usia_kehamilan)}</td></tr>
                                    <tr><th>Riwayat KB / Ginekologi</th><td>: KB: ${_rpVal(dKebRalan.kb)} (${_rpVal(dKebRalan.ket_kb)}) | Ginekologi: ${_rpVal(dKebRalan.ginekologi)}</td></tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm table-responsive borderless m-0">
                                    <tr><th width="38%">TFU / TBJ / DJJ</th><td>: TFU ${_rpVal(dKebRalan.tfu)} cm | TBJ ${_rpVal(dKebRalan.tbj)} gr | DJJ ${_rpVal(dKebRalan.bjj)} (${_rpVal(dKebRalan.ket_bjj)})</td></tr>
                                    <tr><th>Letak / His / VT</th><td>: ${_rpVal(dKebRalan.letak)} / ${_rpVal(dKebRalan.presentasi)} | His: ${_rpVal(dKebRalan.his)} | Portio: ${_rpVal(dKebRalan.portio)}, Serviks: ${_rpVal(dKebRalan.serviks)}</td></tr>
                                    <tr><th>Masalah Kebidanan</th><td>: ${_rpVal(dKebRalan.masalah)}</td></tr>
                                    <tr><th>Tindakan / Rencana</th><td>: ${_rpVal(dKebRalan.tindakan)}</td></tr>
                                </table>
                            </div>
                        </div>
                    `);
                }

                if (isValidObj(dKebRanap)) {
                    const petugas = [dKebRanap.pengkaji1?.nama, dKebRanap.pengkaji2?.nama].filter(Boolean).join(', ') || _rpVal(dKebRanap.nip1);
                    cards += _rpCardAskep('rpAskepKebRanap', 'Asesmen Awal Kebidanan Rawat Inap', `/erm/ranap/askep/kandungan/print?no_rawat=${enc}`, petugas, _rpTglJam(dKebRanap.tanggal), `
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-sm table-responsive borderless m-0">
                                    <tr><th width="38%">TTV</th><td>: TD ${_rpVal(dKebRanap.pemeriksaan_kebidanan_td)} | Nadi ${_rpVal(dKebRanap.pemeriksaan_kebidanan_nadi)} | RR ${_rpVal(dKebRanap.pemeriksaan_kebidanan_rr)} | Suhu ${_rpVal(dKebRanap.pemeriksaan_kebidanan_suhu)}&deg;C | SpO2 ${_rpVal(dKebRanap.pemeriksaan_kebidanan_spo2)}%</td></tr>
                                    <tr><th>Keluhan &amp; Alergi</th><td>: ${_rpVal(dKebRanap.keluhan)} (Alergi: ${_rpVal(dKebRanap.alergi)})</td></tr>
                                    <tr><th>Obstetri</th><td>: G${_rpVal(dKebRanap.riwayat_persalinan_g)} P${_rpVal(dKebRanap.riwayat_persalinan_p)} A${_rpVal(dKebRanap.riwayat_persalinan_a)} | HPHT: ${_rpVal(dKebRanap.riwayat_hamil_hpht)} | TP: ${_rpVal(dKebRanap.riwayat_hamil_tp)} | UK: ${_rpVal(dKebRanap.riwayat_hamil_usiahamil)}</td></tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm table-responsive borderless m-0">
                                    <tr><th width="38%">Kebidanan</th><td>: TFU ${_rpVal(dKebRanap.pemeriksaan_kebidanan_tfu)} | TBJ ${_rpVal(dKebRanap.pemeriksaan_kebidanan_tbj)} | DJJ ${_rpVal(dKebRanap.pemeriksaan_kebidanan_djj)} | Letak ${_rpVal(dKebRanap.pemeriksaan_kebidanan_letak)}</td></tr>
                                    <tr><th>Masalah Kebidanan</th><td>: ${_rpVal(dKebRanap.masalah)}</td></tr>
                                    <tr><th>Rencana Kebidanan</th><td>: ${_rpVal(dKebRanap.rencana)}</td></tr>
                                </table>
                            </div>
                        </div>
                    `);
                }

                if (isValidObj(dAnakRalan)) {
                    const petugas = dAnakRalan.pegawai ? dAnakRalan.pegawai.nama : _rpVal(dAnakRalan.nip);
                    const mList = Array.isArray(dAnakRalan.masalah) && dAnakRalan.masalah.length
                        ? dAnakRalan.masalah.map(m => m.nama_masalah || m.kode_masalah).join('; ') : '-';
                    const rList = Array.isArray(dAnakRalan.rencana_masalah) && dAnakRalan.rencana_masalah.length
                        ? dAnakRalan.rencana_masalah.map(r => r.rencana_keperawatan || r.kode_rencana).join('; ') : '-';
                    cards += _rpCardAskep('rpAskepAnakRalan', 'Asesmen Awal Keperawatan Rawat Jalan Anak / Bayi', `/erm/asesmen-keperawatan/anak/print?no_rawat=${enc}`, petugas, _rpTglJam(dAnakRalan.tanggal), `
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-sm table-responsive borderless m-0">
                                    <tr><th width="38%">TTV &amp; Antropometri</th><td>: TD ${_rpVal(dAnakRalan.td)} | Nadi ${_rpVal(dAnakRalan.nadi)} | RR ${_rpVal(dAnakRalan.rr)} | Suhu ${_rpVal(dAnakRalan.suhu)}&deg;C | BB/TB ${_rpVal(dAnakRalan.bb)}/${_rpVal(dAnakRalan.tb)}</td></tr>
                                    <tr><th>Keluhan Utama</th><td>: ${_rpVal(dAnakRalan.keluhan_utama)}</td></tr>
                                    <tr><th>RPD / RPK / RPO / Alergi</th><td>: RPD: ${_rpVal(dAnakRalan.rpd)} | RPK: ${_rpVal(dAnakRalan.rpk)} | Alergi: ${_rpVal(dAnakRalan.alergi)}</td></tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm table-responsive borderless m-0">
                                    <tr><th width="38%">Masalah Keperawatan</th><td>: ${mList}</td></tr>
                                    <tr><th>Rencana Keperawatan</th><td>: ${rList}</td></tr>
                                    <tr><th>Tindakan / Catatan</th><td>: ${_rpVal(dAnakRalan.rencana)}</td></tr>
                                </table>
                            </div>
                        </div>
                    `);
                }

                if (isValidObj(dAnakRanap)) {
                    const petugas = [dAnakRanap.pengkaji1?.nama, dAnakRanap.pengkaji2?.nama].filter(Boolean).join(', ') || _rpVal(dAnakRanap.nip1);
                    const mList = Array.isArray(dAnakRanap.masalah_keperawatan) && dAnakRanap.masalah_keperawatan.length
                        ? dAnakRanap.masalah_keperawatan.map(m => m.master_masalah?.nama_masalah).filter(Boolean).join('; ') : '-';
                    cards += _rpCardAskep('rpAskepAnakRanap', 'Asesmen Awal Keperawatan Rawat Inap Anak', `/erm/ranap/askep/anak/print?no_rawat=${enc}`, petugas, _rpTglJam(dAnakRanap.tanggal), `
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-sm table-responsive borderless m-0">
                                    <tr><th width="38%">TTV</th><td>: TD ${_rpVal(dAnakRanap.pemeriksaan_td)} | Nadi ${_rpVal(dAnakRanap.pemeriksaan_nadi)} | RR ${_rpVal(dAnakRanap.pemeriksaan_rr)} | Suhu ${_rpVal(dAnakRanap.pemeriksaan_suhu)}&deg;C | SpO2 ${_rpVal(dAnakRanap.pemeriksaan_spo2)}%</td></tr>
                                    <tr><th>RPS / RPD / Alergi</th><td>: RPS: ${_rpVal(dAnakRanap.rps)} | RPD: ${_rpVal(dAnakRanap.rpd)} | Alergi: ${_rpVal(dAnakRanap.riwayat_alergi)}</td></tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm table-responsive borderless m-0">
                                    <tr><th width="38%">Masalah Keperawatan</th><td>: ${mList}</td></tr>
                                    <tr><th>Tindakan / Rencana</th><td>: ${_rpVal(dAnakRanap.rencana)}</td></tr>
                                </table>
                            </div>
                        </div>
                    `);
                }

                if (isValidObj(dNeoRanap)) {
                    const petugas = [dNeoRanap.pengkaji1?.nama, dNeoRanap.pengkaji2?.nama].filter(Boolean).join(', ') || _rpVal(dNeoRanap.nip1);
                    cards += _rpCardAskep('rpAskepNeoRanap', 'Asesmen Awal Keperawatan Rawat Inap Neonatus', null, petugas, _rpTglJam(dNeoRanap.tanggal), `
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-sm table-responsive borderless m-0">
                                    <tr><th width="38%">TTV</th><td>: Nadi ${_rpVal(dNeoRanap.pemeriksaan_nadi)} | RR ${_rpVal(dNeoRanap.pemeriksaan_rr)} | Suhu ${_rpVal(dNeoRanap.pemeriksaan_suhu)}&deg;C | SpO2 ${_rpVal(dNeoRanap.pemeriksaan_spo2)}% | BB ${_rpVal(dNeoRanap.pemeriksaan_bb)}</td></tr>
                                    <tr><th>APGAR (1/5/10)</th><td>: ${_rpVal(dNeoRanap.n1)} / ${_rpVal(dNeoRanap.n5)} / ${_rpVal(dNeoRanap.n10)} | Cara Lahir: ${_rpVal(dNeoRanap.caralahir)}</td></tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm table-responsive borderless m-0">
                                    <tr><th width="38%">RPS / RPD</th><td>: RPS: ${_rpVal(dNeoRanap.rps)} | RPD: ${_rpVal(dNeoRanap.rpd)}</td></tr>
                                    <tr><th>Tindakan / Rencana</th><td>: ${_rpVal(dNeoRanap.rencana)}</td></tr>
                                </table>
                            </div>
                        </div>
                    `);
                }

                if (isValidObj(dUgd)) {
                    const petugas = dUgd.pengkaji ? dUgd.pengkaji.nama : _rpVal(dUgd.nip);
                    const mList = Array.isArray(dUgd.masalah_keperawatan) && dUgd.masalah_keperawatan.length
                        ? dUgd.masalah_keperawatan.map(m => m.master_masalah?.nama_masalah).filter(Boolean).join('; ') : '-';
                    cards += _rpCardAskep('rpAskepUgd', 'Asesmen Awal Keperawatan UGD', `/erm/ugd/asesmen/keperawatan/print?no_rawat=${enc}`, petugas, _rpTglJam(dUgd.tanggal), `
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-sm table-responsive borderless m-0">
                                    <tr><th width="38%">Keluhan Utama</th><td>: ${_rpVal(dUgd.keluhan_utama)}</td></tr>
                                    <tr><th>RPD / RPO</th><td>: RPD: ${_rpVal(dUgd.rpd)} | RPO: ${_rpVal(dUgd.rpo)}</td></tr>
                                    <tr><th>Kehamilan</th><td>: ${_rpVal(dUgd.status_kehamilan)} (G${_rpVal(dUgd.gravida)} P${_rpVal(dUgd.para)} A${_rpVal(dUgd.abortus)})</td></tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm table-responsive borderless m-0">
                                    <tr><th width="38%">Masalah Keperawatan</th><td>: ${mList}</td></tr>
                                    <tr><th>Tindakan / Rencana</th><td>: ${_rpVal(dUgd.rencana)}</td></tr>
                                </table>
                            </div>
                        </div>
                    `);
                }

                if (!cards) {
                    $box.html('<div class="alert alert-light border text-muted text-center small mb-0">Belum terdapat data asesmen keperawatan atau kebidanan pada kunjungan ini.</div>');
                } else {
                    $box.html(cards);
                }
            }).fail(() => {
                $box.html('<div class="alert alert-warning small mb-0">Sebagian data asesmen gagal dimuat.</div>');
            });
        }
    </script>
@endpush
