<div class="modal fade" id="modalResumeRanap" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" id="exampleModalLabel">RESUME MEDIS RAWAT INAP</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="" id="formResumeRanap">
                    <input type="hidden" id="_token" name="_token" value="{{ csrf_token() }}">
                    <!-- Hidden inputs untuk kompatibilitas data form dan Javascript -->
                    <input type="hidden" class="no_rawat" id="no_rawat" name="no_rawat">
                    <input type="hidden" name="no_rkm_medis" id="no_rkm_medis">
                    <input type="hidden" class="pasien" id="pasien" name="pasien">
                    <input type="hidden" class="tgl_lahir" id="tgl_lahir" name="tgl_lahir">
                    <input type="hidden" class="penjab" id="penjab" name="penjab">
                    <input type="hidden" class="no_peserta" id="no_peserta" name="no_peserta">
                    <input type="hidden" class="kamar" id="kamar" name="kamar">
                    <input type="hidden" class="tgl_masuk" id="tgl_masuk" name="tgl_masuk">
                    <input type="hidden" class="tgl_keluar" id="tgl_keluar" name="tgl_keluar">
                    <input type="hidden" class="dokter" id="dokter" name="nm_dokter">

                    <!-- HERO CARD: INFORMASI PASIEN LENGKAP -->
                    <div class="resume-patient-hero">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-3">
                                <div class="resume-avatar" id="resume_avatar_icon">
                                    <i class="bi bi-person-fill text-secondary"></i>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <h5 class="resume-patient-title mb-0" id="lbl_resume_nm_pasien">Memuat data pasien...</h5>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-0.5">
                                            <i class="bi bi-person-vcard me-1"></i>RM: <span id="lbl_resume_no_rkm_medis">-</span>
                                        </span>
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-0.5" id="lbl_resume_badge_jk">
                                            -
                                        </span>
                                        <span class="badge bg-light text-secondary border px-2 py-0.5 font-monospace">
                                            <i class="bi bi-hash"></i><span id="lbl_resume_no_rawat">-</span>
                                        </span>
                                    </div>
                                    <div class="small text-muted mt-1 d-flex align-items-center gap-2 flex-wrap" style="font-size: 12px;">
                                        <span><i class="bi bi-credit-card-2-front text-success me-1"></i>Pembiayaan: <strong class="text-dark" id="lbl_resume_penjab">-</strong></span>
                                        <span class="text-secondary">&bull;</span>
                                        <span id="lbl_resume_no_peserta" class="text-muted">-</span>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                @if (\App\Models\RsiaErmMenu::canAccessAudit(session()->get('pegawai')))
                                <button type="button" class="btn btn-outline-secondary btn-sm px-2.5 py-1" onclick="lihatAuditLogResume()" title="Lihat riwayat perubahan resume ini">
                                    <i class="bi bi-clock-history me-1"></i>Log Perubahan
                                </button>
                                @endif
                                <span class="badge bg-light text-secondary border py-1.5 px-2" style="font-size: 11px;">
                                    <i class="bi bi-shield-check text-success me-1"></i>Resume Medis Ranap
                                </span>
                            </div>
                        </div>

                        <!-- Data Detail Grid -->
                        <div class="resume-info-grid">
                            <div class="resume-info-item">
                                <span class="resume-info-label"><i class="bi bi-gender-ambiguous text-primary"></i> Jenis Kelamin</span>
                                <span class="resume-info-val" id="lbl_resume_jk_text">-</span>
                            </div>
                            <div class="resume-info-item">
                                <span class="resume-info-label"><i class="bi bi-calendar-event text-info"></i> Tgl. Lahir & Usia</span>
                                <span class="resume-info-val">
                                    <span id="lbl_resume_tgl_lahir">-</span>
                                    <span class="text-muted small fw-normal ms-1">(<span id="lbl_resume_umur">-</span>)</span>
                                </span>
                            </div>
                            <div class="resume-info-item">
                                <span class="resume-info-label"><i class="bi bi-door-open text-primary"></i> Kamar Inap / Bangsal</span>
                                <span class="resume-info-val" id="lbl_resume_kamar">-</span>
                            </div>
                            <div class="resume-info-item">
                                <span class="resume-info-label"><i class="bi bi-box-arrow-in-right text-warning"></i> Tanggal Masuk</span>
                                <span class="resume-info-val" id="lbl_resume_tgl_masuk">-</span>
                            </div>
                            <div class="resume-info-item">
                                <span class="resume-info-label"><i class="bi bi-box-arrow-right text-danger"></i> Tanggal Keluar</span>
                                <span class="resume-info-val" id="lbl_resume_tgl_keluar">-</span>
                            </div>
                        </div>
                    </div>

                    <!-- INPUT SECTION: DOKTER DPJP SEBAGAI INPUT, DIAGNOSA AWAL, INDIKASI RAWAT -->
                    <div class="resume-input-section">
                        <div class="row g-2 align-items-end">
                            <div class="col-sm-12 col-md-5 col-lg-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="kd_dokter" class="form-label mb-0 fw-bold text-dark" style="font-size: 12px;">
                                        <i class="bi bi-person-badge text-primary me-1"></i>Dokter DPJP <span class="text-danger">*</span>
                                    </label>
                                    <button class="btn btn-link btn-sm text-decoration-none p-0 text-muted" type="button" title="Muat Ulang Daftar Dokter" onclick="loadDokterResume($('#kd_dokter').val())" style="font-size: 11px;">
                                        <i class="bi bi-arrow-clockwise me-0.5"></i> Muat Ulang
                                    </button>
                                </div>
                                <select class="form-select form-select-sm kd_dokter select2" id="kd_dokter" name="kd_dokter" style="width: 100%;" required>
                                    <option value="">-- Memuat Dokter DPJP... --</option>
                                </select>
                            </div>
                            <div class="col-sm-12 col-md-4 col-lg-4">
                                <label for="diagnosa_awal" class="form-label mb-1 fw-bold text-dark" style="font-size: 12px;">
                                    <i class="bi bi-clipboard-pulse text-info me-1"></i>Diagnosa Awal
                                </label>
                                <input type="text" class="form-control form-control-sm diagnosa_awal"
                                    placeholder="Diagnosa awal saat masuk..." id="diagnosa_awal" name="diagnosa_awal">
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-4">
                                <label for="alasan" class="form-label mb-1 fw-bold text-dark" style="font-size: 12px;">
                                    <i class="bi bi-journal-medical text-warning me-1"></i>Indikasi Rawat Inap/Alasan
                                </label>
                                <input type="text" class="form-control form-control-sm alasan" placeholder="Indikasi rawat inap..."
                                    id="alasan" name="alasan" onfocus="removeZero(this)"
                                    onblur="cekKosong(this)" value="-">
                            </div>
                        </div>
                    </div>
                    <div class="row" style="font-size: 12px">

                        <div class="mb-2 col-sm-12 col-md-12 col-lg-7">
                            <div class="separator m-2">1. Riwayat Kesehatan</div>
                            <div class="row">
                                <div class="mb-2 col-sm-12 col-md-6 col-lg-6">
                                    <label for="keluhan">Keluhan Utama <a href="javascript:void(0)" id="srcKeluhan"
                                            class="badge text-bg-primary"><i
                                                class="bi bi-search"></i></a></label>
                                    <textarea class="form-control" name="keluhan_utama" id="keluhan_utama" cols="30"
                                        rows="10"
                                        onfocus="removeZero(this)"
                                        onblur="cekKosong(this)">-</textarea>
                                </div>
                                <div class="mb-2 col-sm-12 col-md-6 col-lg-6">
                                    <label for="pemeriksaan_fisik">Pemeriksaan Fisik <a href="javascript:void(0)"
                                            id="srcPemeriksaan"
                                            class="badge text-bg-primary"><i
                                                class="bi bi-search"></i></a></label>
                                    <textarea class="form-control" name="pemeriksaan_fisik" id="pemeriksaan_fisik"
                                        cols="30" rows="10"
                                        onfocus="removeZero(this)"
                                        onblur="cekKosong(this)">-</textarea>
                                </div>
                                <div class="mb-2 col-sm-12 col-md-6 col-lg-6">
                                    <label for="pemeriksaan_penunjang" id="srcRadiologi">Pemeriksaan Radiologi
                                        Terpenting <a href="javascript:void(0)" id="srcRadiologi"
                                            class="badge text-bg-primary"><i
                                                class="bi bi-search"></i></a></label>
                                    <textarea class="form-control" name="pemeriksaan_penunjang"
                                        id="pemeriksaan_penunjang" cols="30" rows="10"
                                        onfocus="removeZero(this)"
                                        onblur="cekKosong(this)">-</textarea>
                                </div>
                                <div class="mb-2 col-sm-12 col-md-6 col-lg-6">
                                    <label for="hasil_lanorat">Pemeriksaan Laborat Terpenting <a
                                            href="javascript:void(0)" id="srcLab" class="badge text-bg-primary"><i
                                                class="bi bi-search"></i></a></label>
                                    <textarea class="form-control" name="hasil_laborat" id="hasil_laborat" cols="30"
                                        rows="10"
                                        onfocus="removeZero(this)"
                                        onblur="cekKosong(this)">-</textarea>
                                </div>
                                <div class="mb-2 col-sm-12 col-md-6 col-lg-6">
                                    <label for="tindakan_dan_operasi">Tindakan/Operasi Selama Perawatan </label>
                                    <textarea class="form-control" name="tindakan_dan_operasi" id="tindakan_dan_operasi"
                                        cols="30" rows="10"
                                        onfocus="removeZero(this)"
                                        onblur="cekKosong(this)">-</textarea>
                                </div>
                                <div class="mb-2 col-sm-12 col-md-6 col-lg-6">
                                    <label for="obat_di_rs">Obat-obatan Selama Perwatan <a href="javascript:void(0)"
                                            id="srcObat"
                                            class="badge text-bg-primary"><i
                                                class="bi bi-search"></i></a></label>
                                    <textarea class="form-control" name="obat_di_rs" id="obat_di_rs" cols="30" rows="10"
                                        onfocus="removeZero(this)"
                                        onblur="cekKosong(this)">-</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-12 col-lg-5">
                            <div class="separator m-2">2. Diagnosa Akhir</div>
                            <div class="row">
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="diagnosa_utama" class="mt-2">Diagnosa Utama</label>
                                </div>
                                <div class="col-sm-12 col-md-7 col-lg-6 mb-2">
                                    <input type="search" class="form-control form-control-sm" name="diagnosa_utama"
                                        id="diagnosa_utama" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                        value='-' />
                                </div>
                                <div class="col-sm-12 col-md-2 col-lg-3 mb-2">
                                    <div class="input-group">
                                        <input type="search" class="form-control form-control-sm"
                                            name="kd_diagnosa_utama" id="kd_diagnosa_utama"
                                            onfocus="removeZero(this)" onblur="cekKosong(this)" value='-' />
                                        <button class="btn btn-primary btn-sm btn-diagnosa" type="button" id=""
                                            onclick="listDiagnosaRanap('diagnosa','kd_diagnosa_utama', 'diagnosa_utama')">
                                            <i class="bi bi-search"></i></button>
                                    </div>
                                </div>

                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="diagnosa_sekunder" class="mt-2">Diagnosa sekunder 1</label>
                                </div>
                                <div class="col-sm-12 col-md-7 col-lg-6 mb-2">
                                    <input type="search" class="form-control form-control-sm" name="diagnosa_sekunder"
                                        id="diagnosa_sekunder" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                        value='-' />
                                </div>
                                <div class="col-sm-12 col-md-2 col-lg-3 mb-2">
                                    <div class="input-group">
                                        <input type="search" class="form-control form-control-sm"
                                            name="kd_diagnosa_sekunder" id="kd_diagnosa_sekunder"
                                            onfocus="removeZero(this)" onblur="cekKosong(this)" value='-' />
                                        <button class="btn btn-primary btn-sm btn-diagnosa" type="button" id=""
                                            onclick="listDiagnosaRanap('diagnosa','kd_diagnosa_sekunder', 'diagnosa_sekunder')">
                                            <i class="bi bi-search"></i></button>
                                    </div>
                                </div>

                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="diagnosa_sekunder2" class="mt-2">Diagnosa sekunder 2</label>
                                </div>
                                <div class="col-sm-12 col-md-7 col-lg-6 mb-2">
                                    <input type="search" class="form-control form-control-sm" name="diagnosa_sekunder2"
                                        id="diagnosa_sekunder2" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                        value='-' />
                                </div>
                                <div class="col-sm-12 col-md-2 col-lg-3 mb-2">
                                    <div class="input-group">
                                        <input type="search" class="form-control form-control-sm"
                                            name="kd_diagnosa_sekunder2" id="kd_diagnosa_sekunder2"
                                            onfocus="removeZero(this)" onblur="cekKosong(this)" value='-' />
                                        <button class="btn btn-primary btn-sm btn-diagnosa" type="button" id=""
                                            onclick="listDiagnosaRanap('diagnosa','kd_diagnosa_sekunder2', 'diagnosa_sekunder2')">
                                            <i class="bi bi-search"></i></button>
                                    </div>
                                </div>

                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="diagnosa_sekunder3" class="mt-2">Diagnosa sekunder 3</label>
                                </div>
                                <div class="col-sm-12 col-md-7 col-lg-6 mb-2">
                                    <input type="search" class="form-control form-control-sm" name="diagnosa_sekunder3"
                                        id="diagnosa_sekunder3" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                        value='-' />
                                </div>
                                <div class="col-sm-12 col-md-2 col-lg-3 mb-2">
                                    <div type="search" class="input-group">
                                        <input class="form-control form-control-sm" name="kd_diagnosa_sekunder3"
                                            id="kd_diagnosa_sekunder3" onfocus="removeZero(this)"
                                            onblur="cekKosong(this)" value='-' />
                                        <button class="btn btn-primary btn-sm btn-diagnosa" type="button" id=""
                                            onclick="listDiagnosaRanap('diagnosa','kd_diagnosa_sekunder3', 'diagnosa_sekunder3')">
                                            <i class="bi bi-search"></i></button>
                                    </div>
                                </div>

                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="diagnosa_sekunder4" class="mt-2">Diagnosa sekunder 4</label>
                                </div>
                                <div class="col-sm-12 col-md-7 col-lg-6 mb-2">
                                    <input type="search" class="form-control form-control-sm" name="diagnosa_sekunder4"
                                        id="diagnosa_sekunder4" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                        value='-' />
                                </div>
                                <div class="col-sm-12 col-md-2 col-lg-3 mb-2">
                                    <div class="input-group">
                                        <input type="search" class="form-control form-control-sm"
                                            name="kd_diagnosa_sekunder4" id="kd_diagnosa_sekunder4"
                                            onfocus="removeZero(this)" onblur="cekKosong(this)" value='-' />
                                        <button class="btn btn-primary btn-sm btn-diagnosa" type="button" id=""
                                            onclick="listDiagnosaRanap('diagnosa','kd_diagnosa_sekunder4', 'diagnosa_sekunder4')">
                                            <i class="bi bi-search"></i></button>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="diagnosa_sekunder5" class="mt-2">Diagnosa sekunder 5</label>
                                </div>
                                <div class="col-sm-12 col-md-7 col-lg-6 mb-2">
                                    <input type="search" class="form-control form-control-sm" name="diagnosa_sekunder5"
                                        id="diagnosa_sekunder5" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                        value='-' />
                                </div>
                                <div class="col-sm-12 col-md-2 col-lg-3 mb-2">
                                    <div class="input-group">
                                        <input type="search" class="form-control form-control-sm"
                                            name="kd_diagnosa_sekunder5" id="kd_diagnosa_sekunder5"
                                            onfocus="removeZero(this)" onblur="cekKosong(this)" value='-' />
                                        <button class="btn btn-primary btn-sm btn-diagnosa" type="button" id=""
                                            onclick="listDiagnosaRanap('diagnosa','kd_diagnosa_sekunder5', 'diagnosa_sekunder5')">
                                            <i class="bi bi-search"></i></button>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="diagnosa_sekunder6" class="mt-2">Diagnosa sekunder 6</label>
                                </div>
                                <div class="col-sm-12 col-md-7 col-lg-6 mb-2">
                                    <input type="search" class="form-control form-control-sm" name="diagnosa_sekunder6"
                                        id="diagnosa_sekunder6" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                        value='-' />
                                </div>
                                <div class="col-sm-12 col-md-2 col-lg-3 mb-2">
                                    <div class="input-group">
                                        <input type="search" class="form-control form-control-sm"
                                            name="kd_diagnosa_sekunder6" id="kd_diagnosa_sekunder6"
                                            onfocus="removeZero(this)" onblur="cekKosong(this)" value='-' />
                                        <button class="btn btn-primary btn-sm btn-diagnosa" type="button" id=""
                                            onclick="listDiagnosaRanap('diagnosa','kd_diagnosa_sekunder6', 'diagnosa_sekunder6')">
                                            <i class="bi bi-search"></i></button>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="diagnosa_sekunder7" class="mt-2">Diagnosa sekunder 7</label>
                                </div>
                                <div class="col-sm-12 col-md-7 col-lg-6 mb-2">
                                    <input type="search" class="form-control form-control-sm" name="diagnosa_sekunder7"
                                        id="diagnosa_sekunder7" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                        value='-' />
                                </div>
                                <div class="col-sm-12 col-md-2 col-lg-3 mb-2">
                                    <div class="input-group">
                                        <input type="search" class="form-control form-control-sm"
                                            name="kd_diagnosa_sekunder7" id="kd_diagnosa_sekunder7"
                                            onfocus="removeZero(this)" onblur="cekKosong(this)" value='-' />
                                        <button class="btn btn-primary btn-sm btn-diagnosa" type="button" id=""
                                            onclick="listDiagnosaRanap('diagnosa','kd_diagnosa_sekunder7', 'diagnosa_sekunder7')">
                                            <i class="bi bi-search"></i></button>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="diagnosa_sekunder8" class="mt-2">Diagnosa sekunder 8</label>
                                </div>
                                <div class="col-sm-12 col-md-7 col-lg-6 mb-2">
                                    <input type="search" class="form-control form-control-sm" name="diagnosa_sekunder8"
                                        id="diagnosa_sekunder8" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                        value='-' />
                                </div>
                                <div class="col-sm-12 col-md-2 col-lg-3 mb-2">
                                    <div class="input-group">
                                        <input type="search" class="form-control form-control-sm"
                                            name="kd_diagnosa_sekunder8" id="kd_diagnosa_sekunder8"
                                            onfocus="removeZero(this)" onblur="cekKosong(this)" value='-' />
                                        <button class="btn btn-primary btn-sm btn-diagnosa" type="button" id=""
                                            onclick="listDiagnosaRanap('diagnosa','kd_diagnosa_sekunder8', 'diagnosa_sekunder8')">
                                            <i class="bi bi-search"></i></button>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="diagnosa_sekunder9" class="mt-2">Diagnosa sekunder 9</label>
                                </div>
                                <div class="col-sm-12 col-md-7 col-lg-6 mb-2">
                                    <input type="search" class="form-control form-control-sm" name="diagnosa_sekunder9"
                                        id="diagnosa_sekunder9" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                        value='-' />
                                </div>
                                <div class="col-sm-12 col-md-2 col-lg-3 mb-2">
                                    <div class="input-group">
                                        <input type="search" class="form-control form-control-sm"
                                            name="kd_diagnosa_sekunder9" id="kd_diagnosa_sekunder9"
                                            onfocus="removeZero(this)" onblur="cekKosong(this)" value='-' />
                                        <button class="btn btn-primary btn-sm btn-diagnosa" type="button" id=""
                                            onclick="listDiagnosaRanap('diagnosa','kd_diagnosa_sekunder9', 'diagnosa_sekunder9')">
                                            <i class="bi bi-search"></i></button>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="diagnosa_sekunder10" class="mt-2">Diagnosa sekunder 10</label>
                                </div>
                                <div class="col-sm-12 col-md-7 col-lg-6 mb-2">
                                    <input type="search" class="form-control form-control-sm" name="diagnosa_sekunder10"
                                        id="diagnosa_sekunder10" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                        value='-' />
                                </div>
                                <div class="col-sm-12 col-md-2 col-lg-3 mb-2">
                                    <div class="input-group">
                                        <input type="search" class="form-control form-control-sm"
                                            name="kd_diagnosa_sekunder10" id="kd_diagnosa_sekunder10"
                                            onfocus="removeZero(this)" onblur="cekKosong(this)" value='-' />
                                        <button class="btn btn-primary btn-sm btn-diagnosa" type="button" id=""
                                            onclick="listDiagnosaRanap('diagnosa','kd_diagnosa_sekunder10', 'diagnosa_sekunder10')">
                                            <i class="bi bi-search"></i></button>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="diagnosa_sekunder11" class="mt-2">Diagnosa sekunder 11</label>
                                </div>
                                <div class="col-sm-12 col-md-7 col-lg-6 mb-2">
                                    <input type="search" class="form-control form-control-sm" name="diagnosa_sekunder11"
                                        id="diagnosa_sekunder11" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                        value='-' />
                                </div>
                                <div class="col-sm-12 col-md-2 col-lg-3 mb-2">
                                    <div class="input-group">
                                        <input type="search" class="form-control form-control-sm"
                                            name="kd_diagnosa_sekunder11" id="kd_diagnosa_sekunder11"
                                            onfocus="removeZero(this)" onblur="cekKosong(this)" value='-' />
                                        <button class="btn btn-primary btn-sm btn-diagnosa" type="button" id=""
                                            onclick="listDiagnosaRanap('diagnosa','kd_diagnosa_sekunder11', 'diagnosa_sekunder11')">
                                            <i class="bi bi-search"></i></button>
                                    </div>
                                </div>

                                {{--                                <div class="col-sm-12 col-md-3 col-lg-3"> --}}
                                {{--                                    <label for="diagnosa_sekunder12" class="mt-2">Diagnosa sekunder 12</label> --}}
                                {{--                                </div> --}}
                                {{--                                <div class="col-sm-12 col-md-7 col-lg-6 mb-2"> --}}
                                {{--                                    <input type="search" class="form-control form-control-sm" name="diagnosa_sekunder12" --}}
                                {{--                                           id="diagnosa_sekunder12" onfocus="removeZero(this)" onblur="cekKosong(this)" --}}
                                {{--                                           value='-'/> --}}
                                {{--                                </div> --}}
                                {{--                                <div class="col-sm-12 col-md-2 col-lg-3 mb-2"> --}}
                                {{--                                    <div class="input-group"> --}}
                                {{--                                        <input type="search" class="form-control form-control-sm" --}}
                                {{--                                               name="kd_diagnosa_sekunder12" id="kd_diagnosa_sekunder12" --}}
                                {{--                                               onfocus="removeZero(this)" onblur="cekKosong(this)" value='-'/> --}}
                                {{--                                        <button class="btn btn-primary btn-sm btn-diagnosa" type="button" id="" --}}
                                {{--                                                onclick="listDiagnosaRanap('diagnosa','kd_diagnosa_sekunder12', 'diagnosa_sekunder12')"> --}}
                                {{--                                            <i class="bi bi-search"></i></button> --}}
                                {{--                                    </div> --}}
                                {{--                                </div> --}}
                            </div>
                            <div class="separator m-2">3. Prosedur</div>
                            <div class="row">
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="prosedur_utama" class="mt-2">Prosedur Utama</label>
                                </div>
                                <div class="col-sm-12 col-md-7 col-lg-6 mb-2">
                                    <input type="search" class="form-control form-control-sm" name="prosedur_utama"
                                        id="prosedur_utama" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                        value='-' />
                                </div>
                                <div class="col-sm-12 col-md-2 col-lg-3 mb-2">
                                    <div class="input-group">
                                        <input type="search" class="form-control form-control-sm"
                                            name="kd_prosedur_utama" id="kd_prosedur_utama"
                                            onfocus="removeZero(this)" onblur="cekKosong(this)" value='-' />
                                        <button class="btn btn-primary btn-sm btn-diagnosa" type="button" id=""
                                            onclick="listDiagnosaRanap('prosedur','kd_prosedur_utama', 'prosedur_utama')">
                                            <i class="bi bi-search"></i></button>
                                    </div>
                                </div>

                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="prosedur_sekunder1" class="mt-2">Prosedur sekunder 1</label>
                                </div>
                                <div class="col-sm-12 col-md-7 col-lg-6 mb-2">
                                    <input type="search" class="form-control form-control-sm" name="prosedur_sekunder"
                                        id="prosedur_sekunder" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                        value='-' />
                                </div>
                                <div class="col-sm-12 col-md-2 col-lg-3 mb-2">
                                    <div class="input-group">
                                        <input type="search" class="form-control form-control-sm"
                                            name="kd_prosedur_sekunder" id="kd_prosedur_sekunder"
                                            onfocus="removeZero(this)" onblur="cekKosong(this)" value='-' />
                                        <button class="btn btn-primary btn-sm btn-diagnosa" type="button" id=""
                                            onclick="listDiagnosaRanap('prosedur','kd_prosedur_sekunder', 'prosedur_sekunder')">
                                            <i class="bi bi-search"></i></button>
                                    </div>
                                </div>

                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="prosedur_sekunder2" class="mt-2">Prosedur sekunder 2</label>
                                </div>
                                <div class="col-sm-12 col-md-7 col-lg-6 mb-2">
                                    <input type="search" class="form-control form-control-sm" name="prosedur_sekunder2"
                                        id="prosedur_sekunder2" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                        value='-' />
                                </div>
                                <div class="col-sm-12 col-md-2 col-lg-3 mb-2">
                                    <div class="input-group">
                                        <input type="search" class="form-control form-control-sm"
                                            name="kd_prosedur_sekunder2" id="kd_prosedur_sekunder2"
                                            onfocus="removeZero(this)" onblur="cekKosong(this)" value='-' />
                                        <button class="btn btn-primary btn-sm btn-diagnosa" type="button" id=""
                                            onclick="listDiagnosaRanap('prosedur','kd_prosedur_sekunder2', 'prosedur_sekunder2')">
                                            <i class="bi bi-search"></i></button>
                                    </div>
                                </div>

                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="prosedur_sekunder3" class="mt-2">Prosedur sekunder 3</label>
                                </div>
                                <div class="col-sm-12 col-md-7 col-lg-6 mb-2">
                                    <input type="search" class="form-control form-control-sm" name="prosedur_sekunder3"
                                        id="prosedur_sekunder3" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                        value='-' />
                                </div>
                                <div class="col-sm-12 col-md-2 col-lg-3 mb-2">
                                    <div class="input-group">
                                        <input type="search" class="form-control form-control-sm"
                                            name="kd_prosedur_sekunder3" id="kd_prosedur_sekunder3"
                                            onfocus="removeZero(this)" onblur="cekKosong(this)" value='-' />
                                        <button class="btn btn-primary btn-sm btn-diagnosa" type="button" id=""
                                            onclick="listDiagnosaRanap('prosedur','kd_prosedur_sekunder3', 'prosedur_sekunder3')">
                                            <i class="bi bi-search"></i></button>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="prosedur_sekunder4" class="mt-2">Prosedur sekunder 4</label>
                                </div>
                                <div class="col-sm-12 col-md-7 col-lg-6 mb-2">
                                    <input type="search" class="form-control form-control-sm" name="prosedur_sekunder4"
                                        id="prosedur_sekunder4" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                        value='-' />
                                </div>
                                <div class="col-sm-12 col-md-2 col-lg-3 mb-2">
                                    <div class="input-group">
                                        <input type="search" class="form-control form-control-sm"
                                            name="kd_prosedur_sekunder4" id="kd_prosedur_sekunder4"
                                            onfocus="removeZero(this)" onblur="cekKosong(this)" value='-' />
                                        <button class="btn btn-primary btn-sm btn-diagnosa" type="button" id=""
                                            onclick="listDiagnosaRanap('prosedur','kd_prosedur_sekunder4', 'prosedur_sekunder4')">
                                            <i class="bi bi-search"></i></button>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="prosedur_sekunder5" class="mt-2">Prosedur sekunder 5</label>
                                </div>
                                <div class="col-sm-12 col-md-7 col-lg-6 mb-2">
                                    <input type="search" class="form-control form-control-sm" name="prosedur_sekunder5"
                                        id="prosedur_sekunder5" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                        value='-' />
                                </div>
                                <div class="col-sm-12 col-md-2 col-lg-3 mb-2">
                                    <div class="input-group">
                                        <input type="search" class="form-control form-control-sm"
                                            name="kd_prosedur_sekunder5" id="kd_prosedur_sekunder5"
                                            onfocus="removeZero(this)" onblur="cekKosong(this)" value='-' />
                                        <button class="btn btn-primary btn-sm btn-diagnosa" type="button" id=""
                                            onclick="listDiagnosaRanap('prosedur','kd_prosedur_sekunder5', 'prosedur_sekunder5')">
                                            <i class="bi bi-search"></i></button>
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-3 col-lg-3">
                                    <label for="prosedur_sekunder6" class="mt-2">Prosedur sekunder 6</label>
                                </div>
                                <div class="col-sm-12 col-md-7 col-lg-6 mb-2">
                                    <input type="search" class="form-control form-control-sm" name="prosedur_sekunder6"
                                        id="prosedur_sekunder6" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                        value='-' />
                                </div>
                                <div class="col-sm-12 col-md-2 col-lg-3 mb-2">
                                    <div class="input-group">
                                        <input type="search" class="form-control form-control-sm"
                                            name="kd_prosedur_sekunder6" id="kd_prosedur_sekunder6"
                                            onfocus="removeZero(this)" onblur="cekKosong(this)" value='-' />
                                        <button class="btn btn-primary btn-sm btn-diagnosa" type="button" id=""
                                            onclick="listDiagnosaRanap('prosedur','kd_prosedur_sekunder6', 'prosedur_sekunder6')">
                                            <i class="bi bi-search"></i></button>
                                    </div>
                                </div>

                            </div>

                            <div class="row">
                                <div class="separator mt-2 mb-2"></div>
                                <div class="mb-2 col-sm-12 col-md-12 col-lg-12">
                                    <label for="edukasi">Instruksi/Anjuran dan Edukasi (Follow up)</label>
                                    <textarea class="form-control" name="edukasi" id="edukasi" cols="30" rows="5"
                                        onfocus="removeZero(this)"
                                        onblur="cekKosong(this)">-</textarea>
                                </div>
                                <div class="row">
                                    <div class="mb-2 col-sm-12 col-md-6 col-lg-3">
                                        <label for="keadaan">Kondisi Pulang</label>
                                        <select class="form-select" name="keadaan" id="keadaan">
                                            <option value="Membaik">Membaik</option>
                                            <option value="Sembuh">Sembuh</option>
                                            <option value="Keadaan Khusus">Keadaan Khusus</option>
                                            <option value="Meninggal">Meninggal</option>
                                        </select>
                                    </div>
                                    <div class="mb-2 col-sm-12 col-md-6 col-lg-3">
                                        <label for="ket_keadaan"></label>
                                        <select class="form-select" name="ket_keadaan" id="ket_keadaan">
                                            <option value="SANAM">SANAM</option>
                                            <option value="BONAM">BONAM</option>
                                            <option value="MALAM">MALAM</option>
                                            <option value="BUBIA">BUBIA</option>
                                        </select>
                                    </div>
                                    <div class="mb-2 col-sm-12 col-md-6 col-lg-6">
                                        <label for="cara_keluar">Cara Keluar</label>
                                        <label for="ket_keluar"></label>
                                        <x-input-group>
                                            <select class="form-select" name="cara_keluar" id="cara_keluar">
                                                <option value="Atas Izin Dokter">Atas Izin Dokter</option>
                                                <option value="Pindah RS">Pindah RS</option>
                                                <option value="Pulang Atas Permintaan Sendiri">Pulang Atas Permintaan
                                                    Sendiri
                                                </option>
                                                <option value="Lainnya">Lainnya</option>
                                            </select>
                                            <input class="form-control form-control-sm" name="ket_keluar"
                                                id="ket_keluar"
                                                onfocus="removeZero(this)" onblur="cekKosong(this)" value='-' />
                                        </x-input-group>

                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="mb-2 col-sm-12 col-md-2 col-lg-6">
                                    <label for="dilanjutkan">Dilanjutkan</label>
                                    <label for="ket_dilanjutkan"></label>
                                    <x-input-group>
                                        <select class="form-select" name="dilanjutkan" id="dilanjutkan">
                                            <option value="Kembali Ke RS">Kembali Ke RS</option>
                                            <option value="RS Lain">RS Lain</option>
                                            <option value="Dokter Luar">Dokter Luar</option>
                                            <option value="Puskesmes">Puskesmas</option>
                                            <option value="Lainnya">Lainnya</option>
                                        </select>
                                        <input class="form-control form-control-sm" name="ket_dilanjutkan"
                                            id="ket_dilanjutkan" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                            value='-' />
                                    </x-input-group>
                                </div>
                                <div class="mb-2 col-sm-12 col-md-4 col-lg-5">
                                    <label for="tgl_kontrol">Tanggal Kontrol</label>
                                    <x-input-group>
                                        <span class="input-group-text"><i class="bi bi-calendar"></i> </span>
                                        <input class="form-control form-control-sm" name="tgl_kontrol" id="tgl_kontrol"
                                            onfocus="removeZero(this)" onblur="cekKosong(this)" autocomplete="off" />

                                    </x-input-group>
                                    <div id="info_libur_tgl_kontrol" class="mt-1 d-none" style="font-size: 11px;"></div>
                                    <input name="jam_kontrol" id="jam_kontrol" type="hidden" />
                                </div>
                                {{-- <div class="mb-2 col-sm-12 col-md-3 col-lg-2">
                                    <label for="jam_kontrol">Jam Kontrol</label>
                                    <input class="form-control form-control-sm" name="jam_kontrol" id="jam_kontrol" onfocus="removeZero(this)" onblur="cekKosong(this)" />
                                </div> --}}
                            </div>
                            <div class="row">
                                <div class="mb-2 col-sm-12 col-md-2 col-lg-3">
                                    <label for="shk">SHK</label>
                                    <select class="form-select" name="shk" id="shk">
                                        <option value="-" selected>-</option>
                                        <option value="Belum">Belum</option>
                                        <option value="Sudah">Sudah</option>
                                    </select>
                                </div>
                                <div class="mb-2 col-sm-12 col-md-10 col-lg-9">
                                    <label for="shk_keterangan"></label>
                                    <input class="form-control form-control-sm" name="shk_keterangan"
                                        id="shk_keterangan" onfocus="removeZero(this)" onblur="cekKosong(this)"
                                        value='-' />
                                </div>
                            </div>
                            <div class="row">
                                <div class="mb-2 col-sm-12 col-md-12 col-lg-12">
                                    <label for="obat_pulang">Obat Pulang <a href="javascript:void(0)" id="srcObatPulang"
                                            class="badge text-bg-primary"><i
                                                class="bi bi-search"></i></a></label>
                                    <textarea class="form-control" name="obat_pulang" id="obat_pulang" cols="30"
                                        rows="5"
                                        onfocus="removeZero(this)"
                                        onblur="cekKosong(this)">-</textarea>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" value="-" name="alergi" id="alergi" />
                        <input type="hidden" value="-" name="diet" id="diet" />
                        <input type="hidden" value="-" name="jalannya_penyakit" id="jalannya_penyakit" />
                        <input type="hidden" value="-" name="lab_belum" id="lab_belum" />

                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal" style="font-size: 12px"><i
                        class="bi bi-x-circle"></i> Keluar
                </button>
                <button type="button" class="btn btn-primary btn-sm btn-simpan" onclick="simpanResumeMedis()"
                    style="font-size: 12px"><i class="bi bi-save"></i> Simpan
                </button>
                {{-- <button type="button" class="btn btn-warning btn-sm btn-asmed-anak-ubah" onclick="" style="font-size: 12px"><i class="bi bi-pencil"></i> Ubah</button> --}}
            </div>
        </div>
    </div>
</div>
@push('script')
    <style>
        /* Card Informasi Pasien Resume Medis */
        .resume-patient-hero {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 14px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
        }

        .resume-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
            border: 2px solid #e2e8f0;
        }

        .resume-patient-title {
            font-size: 15.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .resume-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 10px 16px;
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid #f1f5f9;
        }

        .resume-info-item {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .resume-info-label {
            font-size: 10.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .resume-info-val {
            font-size: 12px;
            font-weight: 600;
            color: #1e293b;
            word-break: break-word;
        }

        .resume-input-section {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 14px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }

        /* Select2 Styling inside Modal */
        .select2-container {
            width: 100% !important;
        }
        .select2-container--default .select2-selection--single {
            height: 31px !important;
            padding: 2px 8px !important;
            font-size: 12.5px !important;
            border-color: #cbd5e1 !important;
            border-radius: 6px !important;
            display: flex;
            align-items: center;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 27px !important;
            color: #1e293b !important;
            font-weight: 600 !important;
            padding-left: 0 !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 29px !important;
            top: 1px !important;
        }
        .select2-dropdown {
            z-index: 1060 !important;
            border-color: #cbd5e1 !important;
            border-radius: 8px !important;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12) !important;
            font-size: 12.5px !important;
        }
        .select2-search--dropdown .select2-search__field {
            border-radius: 6px !important;
            border-color: #cbd5e1 !important;
            font-size: 12px !important;
            padding: 5px 8px !important;
        }

        .datepicker table tr td.tgl-merah-libur,
        .datepicker table tr td.tgl-minggu {
            color: #dc2626 !important;
            font-weight: 700 !important;
            background-color: #fef2f2;
            border-radius: 4px;
        }
        .datepicker table tr td.tgl-merah-libur:hover,
        .datepicker table tr td.tgl-minggu:hover {
            background-color: #fee2e2 !important;
            color: #991b1b !important;
        }
        .datepicker table tr td.tgl-merah-libur.active,
        .datepicker table tr td.tgl-minggu.active {
            background-color: #dc2626 !important;
            background-image: none !important;
            color: #ffffff !important;
        }
        .datepicker table tr th.dow:last-child {
            color: #dc2626;
        }
    </style>
    <script>
        window.rsiaHariLiburNasional = window.rsiaHariLiburNasional || {};

        if ($.fn.datepicker && $.fn.datepicker.dates) {
            $.fn.datepicker.dates['id'] = {
                days: ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"],
                daysShort: ["Min", "Sen", "Sel", "Rab", "Kam", "Jum", "Sab"],
                daysMin: ["Mg", "Sn", "Sl", "Rb", "Km", "Jm", "Sb"],
                months: ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"],
                monthsShort: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"],
                today: "Hari Ini",
                clear: "Kosongkan",
                format: "dd-mm-yyyy",
                titleFormat: "MM yyyy",
                weekStart: 1
            };
        }

        function formatYmdFromDateObj(date) {
            const y = date.getFullYear();
            const m = String(date.getMonth() + 1).padStart(2, '0');
            const d = String(date.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        }

        function cekStatusTanggalKontrolResume() {
            const val = ($('#tgl_kontrol').val() || '').trim();
            const $info = $('#info_libur_tgl_kontrol');

            if (!val || val === '-') {
                $info.addClass('d-none').empty();
                return;
            }

            const parts = val.split('-');
            if (parts.length !== 3) {
                $info.addClass('d-none').empty();
                return;
            }

            const d = parseInt(parts[0], 10);
            const m = parseInt(parts[1], 10) - 1;
            const y = parseInt(parts[2], 10);
            const dateObj = new Date(y, m, d);

            if (isNaN(dateObj.getTime())) {
                $info.addClass('d-none').empty();
                return;
            }

            const namaHari = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"][dateObj.getDay()];
            const ymd = formatYmdFromDateObj(dateObj);
            const libur = window.rsiaHariLiburNasional[ymd];

            if (libur) {
                $info.removeClass('d-none').html(`
                    <div class="text-danger fw-semibold d-flex align-items-center gap-1" style="font-size: 11px;">
                        <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
                        <span>${namaHari} &bull; Libur Nasional: ${libur.keterangan}</span>
                    </div>
                `);
            } else if (dateObj.getDay() === 0) {
                $info.removeClass('d-none').html(`
                    <div class="text-danger fw-semibold d-flex align-items-center gap-1" style="font-size: 11px;">
                        <i class="bi bi-exclamation-circle-fill flex-shrink-0"></i>
                        <span>Hari Minggu (Libur / Poli Tutup)</span>
                    </div>
                `);
            } else {
                $info.removeClass('d-none').html(`
                    <div class="text-muted d-flex align-items-center gap-1" style="font-size: 11px;">
                        <i class="bi bi-calendar-check text-success"></i>
                        <span>${namaHari}, Hari Kerja</span>
                    </div>
                `);
            }
        }

        $(document).ready(() => {
            $('#formResumeRanap textarea[name=jalannya_penyakit]').css("display", "none");

            $('#tgl_kontrol').datepicker({
                language: 'id',
                format: 'dd-mm-yyyy',
                orientation: 'bottom',
                autoclose: true,
                todayHighlight: true,
                beforeShowDay: function(date) {
                    const ymd = formatYmdFromDateObj(date);
                    const libur = window.rsiaHariLiburNasional[ymd];

                    if (libur) {
                        return {
                            classes: 'tgl-merah-libur',
                            tooltip: `Libur Nasional: ${libur.keterangan}`
                        };
                    }
                    if (date.getDay() === 0) {
                        return {
                            classes: 'tgl-minggu',
                            tooltip: 'Hari Minggu'
                        };
                    }
                    return true;
                }
            }).on('changeDate change', function() {
                cekStatusTanggalKontrolResume();
            });

            // Muat data hari libur nasional dari server (cache API kalender nasional)
            $.get("{{ route('kalender.hari-libur') }}").done(function(res) {
                if (res && res.data) {
                    window.rsiaHariLiburNasional = res.data;
                    $('#tgl_kontrol').datepicker('update');
                    cekStatusTanggalKontrolResume();
                }
            });
        })

        let listDokterResumeCache = [];
        function initSelect2DokterResume() {
            const $sel = $('#formResumeRanap select[name=kd_dokter]');
            if ($.fn.select2 && $sel.length) {
                if (!$sel.hasClass('select2-hidden-accessible')) {
                    $sel.select2({
                        dropdownParent: $('#modalResumeRanap'),
                        width: '100%',
                        placeholder: '-- Pilih Dokter DPJP --',
                        allowClear: false
                    });
                }
            }
        }

        function loadDokterResume(selectedKdDokter) {
            const $sel = $('#formResumeRanap select[name=kd_dokter]');
            if (listDokterResumeCache.length > 0) {
                renderDropdownDokterResume(selectedKdDokter);
                return $.Deferred().resolve(listDokterResumeCache).promise();
            }

            return $.get("{{ url('/dokter/ambil') }}").done(function(res) {
                listDokterResumeCache = Array.isArray(res) ? res : (res?.data || []);
                renderDropdownDokterResume(selectedKdDokter);
            });
        }

        function renderDropdownDokterResume(selectedKdDokter) {
            const $sel = $('#formResumeRanap select[name=kd_dokter]');
            const curVal = selectedKdDokter || $sel.val();
            $sel.empty().append('<option value="">-- Pilih Dokter DPJP --</option>');
            listDokterResumeCache.forEach(function(d) {
                $sel.append(`<option value="${d.kd_dokter}">${d.nm_dokter}</option>`);
            });
            if (curVal) {
                $sel.val(curVal);
                const selText = $sel.find('option:selected').text();
                if (selText && selText !== '-- Pilih Dokter DPJP --') {
                    $('#formResumeRanap input[name=nm_dokter]').val(selText);
                }
            }
            initSelect2DokterResume();
            if ($.fn.select2 && $sel.hasClass('select2-hidden-accessible')) {
                $sel.trigger('change.select2');
            }
        }

        $(document).on('change select2:select', '#formResumeRanap select[name=kd_dokter]', function() {
            const selText = $(this).find('option:selected').text();
            $('#formResumeRanap input[name=nm_dokter]').val(selText !== '-- Pilih Dokter DPJP --' ? selText : '');
        });

        $('#modalResumeRanap').on('shown.bs.modal', function() {
            initSelect2DokterResume();
        });

        function lihatAuditLogResume() {
            const noRawat = $('#formResumeRanap input[name=no_rawat]').val();
            if (!noRawat) return;
            if (typeof getTrackerLog === 'function') {
                const dummyEl = document.createElement('div');
                $(dummyEl).data('no_rawat', noRawat);
                getTrackerLog('resume_pasien_ranap', dummyEl);
            }
        }

        function resumeMedis(noRawat) {
            $('#formResumeRanap').trigger('reset');
            $('#modalResumeRanap').modal('show');
            getRegPeriksa(noRawat).done((response) => {
                // Set hidden input values untuk form payload dan kompatibilitas
                $('#formResumeRanap input[name=no_rawat]').val(response.no_rawat);
                $('#formResumeRanap input[name=no_rkm_medis]').val(response.no_rkm_medis);
                $('#formResumeRanap input[name=pasien]').val(`${response.pasien.nm_pasien} (${response.pasien.jk})`);
                $('#formResumeRanap input[name=tgl_lahir]').val(`${formatTanggal(response.pasien.tgl_lahir)} / ${hitungUmur(response.pasien.tgl_lahir)}`);
                $('#formResumeRanap input[name=penjab]').val(response.penjab?.png_jawab || '-');
                $('#formResumeRanap input[name=no_peserta]').val(response.pasien.no_peserta || '-');
                $('#formResumeRanap input[name=nm_dokter]').val(`${response.dokter?.nm_dokter || ''}`);

                // Set tampilan Hero Card Informasi Pasien
                const jkVal = response.pasien?.jk || '-';
                const jkText = jkVal === 'L' ? 'Laki-laki' : (jkVal === 'P' ? 'Perempuan' : jkVal);
                const jkBadgeCls = jkVal === 'L' ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle';
                const avatarIcon = jkVal === 'L' ? 'bi-gender-male text-primary' : (jkVal === 'P' ? 'bi-gender-female text-danger' : 'bi-person-fill text-secondary');

                $('#resume_avatar_icon').html(`<i class="bi ${avatarIcon}"></i>`);
                $('#lbl_resume_nm_pasien').text(response.pasien?.nm_pasien || '-');
                $('#lbl_resume_no_rkm_medis').text(response.no_rkm_medis || '-');
                $('#lbl_resume_badge_jk').text(jkText).attr('class', `badge ${jkBadgeCls}`);
                $('#lbl_resume_jk_text').text(jkText);
                $('#lbl_resume_no_rawat').text(response.no_rawat || '-');
                $('#lbl_resume_tgl_lahir').text(response.pasien?.tgl_lahir ? formatTanggal(response.pasien.tgl_lahir) : '-');
                $('#lbl_resume_umur').text(response.pasien?.tgl_lahir ? hitungUmur(response.pasien.tgl_lahir) : (response.umurdaftar ? `${response.umurdaftar} ${response.sttsumur}` : '-'));
                $('#lbl_resume_penjab').text(response.penjab?.png_jawab || '-');
                $('#lbl_resume_no_peserta').text(response.pasien?.no_peserta ? `No. Kartu: ${response.pasien.no_peserta}` : 'Non-Peserta');

                // Load dokter options ke dropdown DPJP
                const defaultDokter = response.kd_dokter || response.dokter?.kd_dokter || '';
                loadDokterResume(defaultDokter);

                $.map(response.diagnosa_pasien, (diagnosa) => {
                    if (diagnosa.prioritas == 1) {
                        $('#formResumeRanap input[name=diagnosa_utama]').val(diagnosa.penyakit.nm_penyakit);
                        $('#formResumeRanap input[name=kd_diagnosa_utama]').val(diagnosa.kd_penyakit);
                    }
                });

                let kamarNama = '-';
                let tglMasuk = `${formatTanggal(response.tgl_registrasi)} ${response.jam_reg || ''}`;
                let tglKeluar = '-';
                let diagnosaAwal = '-';

                if (response.bayi_gabung) {
                    const { kamar_inap } = response.bayi_gabung;
                    const aktifInap = kamar_inap.filter((item) => item.stts_pulang != 'Pindah Kamar');
                    aktifInap.forEach((inap) => {
                        tglKeluar = inap?.tgl_keluar == '0000-00-00' ? `${inap.tgl_keluar} ${inap.jam_keluar}` : `${formatTanggal(inap.tgl_keluar)} ${inap.jam_keluar}`;
                        kamarNama = inap.kamar?.bangsal?.nm_bangsal || inap.kd_kamar || '-';
                        diagnosaAwal = inap.diagnosa_awal || '-';
                    });
                } else if (response.kamar_inap && response.kamar_inap.length) {
                    $.map(response.kamar_inap, (inap) => {
                        tglKeluar = inap.tgl_keluar == '0000-00-00' ? `${inap.tgl_keluar} ${inap.jam_keluar}` : `${formatTanggal(inap.tgl_keluar)} ${inap.jam_keluar}`;
                        kamarNama = inap.kamar?.bangsal?.nm_bangsal || inap.kd_kamar || '-';
                        diagnosaAwal = inap.diagnosa_awal || '-';
                    });
                }

                $('#lbl_resume_kamar').text(kamarNama);
                $('#lbl_resume_tgl_masuk').text(tglMasuk);
                $('#lbl_resume_tgl_keluar').text(tglKeluar);

                $('#formResumeRanap input[name=kamar]').val(kamarNama);
                $('#formResumeRanap input[name=tgl_masuk]').val(tglMasuk);
                $('#formResumeRanap input[name=tgl_keluar]').val(tglKeluar);
                if (!$('#formResumeRanap input[name=diagnosa_awal]').val()) {
                    $('#formResumeRanap input[name=diagnosa_awal]').val(diagnosaAwal !== '-' ? diagnosaAwal : '');
                }

                getResumeMedis(noRawat).done((resume) => {
                    $('#tgl_kontrol').val("{{ date('d-m-Y') }}");
                    $('#jam_kontrol').val("{{ date('H:i:s') }}");
                    if (Object.keys(resume).length) {
                        $.each(resume, (index, value) => {
                            const select = $(`#formResumeRanap select[name=${index}]`);
                            const input = $(`#formResumeRanap input[name=${index}]`);
                            const textarea = $(`#formResumeRanap textarea[name=${index}]`);

                            if (select.length) {
                                select.val(value);
                                if (index === 'kd_dokter') {
                                    const nm = select.find('option:selected').text();
                                    if (nm && nm !== '-- Pilih Dokter DPJP --') {
                                        $('#formResumeRanap input[name=nm_dokter]').val(nm);
                                    }
                                }
                            }
                            else if (input.length) input.val(value ? value : '-');
                            else if (textarea.length) textarea.val(value ? value : '-');

                            const tgl_kontrol = resume.kontrol ? resume.kontrol.split(' ')[0] : '';
                            const jam_kontrol = resume.kontrol ? resume.kontrol.split(' ')[1] : '';
                            if (tgl_kontrol) {
                                $('#formResumeRanap').find('input[name=tgl_kontrol]').val(splitTanggal(tgl_kontrol));
                            }
                            if (jam_kontrol) {
                                $('#formResumeRanap').find('input[name=jam_kontrol]').val(jam_kontrol);
                            }
                        });

                        if (resume.kd_dokter) {
                            loadDokterResume(resume.kd_dokter);
                        }
                    }
                    $('#tgl_kontrol').datepicker('update');
                    cekStatusTanggalKontrolResume();

                    // set action pencarian
                    $('#formResumeRanap #srcKeluhan').attr('onclick', `listRiwayatPemeriksaan('${response.no_rawat}', 'keluhan')`);
                    $('#formResumeRanap #srcPemeriksaan').attr('onclick', `listRiwayatPemeriksaan('${response.no_rawat}', 'pemeriksaan')`);
                    $('#formResumeRanap #srcObat').attr('onclick', `listRiwayatPemeriksaan('${response.no_rawat}', 'obat')`);
                    $('#formResumeRanap #srcObatPulang').attr('onclick', `listRiwayatPemeriksaan('${response.no_rawat}', 'obatpulang')`);
                    $('#formResumeRanap #srcLab').attr('onclick', `listHasilLab('${response.no_rawat}', '${response.no_rkm_medis}', '${response.kd_poli}')`);
                    $('#formResumeRanap #srcRadiologi').attr('onclick', `listHasilRadiologi('${response.no_rawat}', '${response.no_rkm_medis}', '${response.kd_poli}')`);
                    // $('#formResumeRanap #srcObat').attr('onclick', `listPemberianObat('${response.no_rawat}')`);
                });

            })
        }

        function listRiwayatPemeriksaan(noRawat, parameter) {
            pemeriksaan = '';
            $('#tbListResume').DataTable({
                destroy: true,
                processing: true,
                ordering: true,
                paging: false,
                scrollY: true,
                info: false,
                ajax: {
                    url: "/erm/soap/get/table",
                    data: {
                        'no_rawat': noRawat,
                        'parameter': parameter,
                        'pemeriksaan': pemeriksaan,
                    },

                },
                createdRow: function(row, data, dataIndex) {
                    $(row).attr('class', 'row-' + dataIndex);
                    $(row).attr('onclick', `setTextRiwayat('${parameter}', ${dataIndex})`);
                },

                columns: [{
                        data: 'tanggal',
                        render: function(data, type, row, meta) {
                            if (data) {
                                // jika ada tanggal asmed
                                return tanggal = splitTanggal(data)
                            } else {
                                return tanggal = splitTanggal(row.tgl_perawatan)
                            }
                            return tanggal
                        }
                    },
                    {
                        data: 'jam',
                        render: function(data, type, row, meta) {
                            if (data) {
                                jam = data
                            } else {
                                jam = row.jam_rawat
                            }

                            return jam;
                        }
                    },
                    {
                        data: 'hasil',
                        render: function(data, type, row, meta) {
                            if (data) {
                                hasilPeriksa = data;
                            } else {
                                if (parameter == 'pemeriksaan') {
                                    hasilPeriksa = `Kesadaran : ${row.kesadaran} \nTanda Vital  : GCS: ${row.gcs}, TD : ${row.tensi} mmHG, Nadi : ${row.nadi} x/mnt, RR : ${row.respirasi} x/mnt, Suhu : ${row.suhu_tubuh} °C, \nHasil Pemeriksaan : ${row[parameter]}.\n`
                                } else if (parameter == 'obat' || parameter == "obatpulang") {
                                    hasilPeriksa = row['rtl']
                                } else {
                                    hasilPeriksa = row[parameter]
                                }
                            }
                            return hasilPeriksa
                        }
                    },
                    {
                        data: 'nm_petugas',
                        render: function(data, type, row, meta) {
                            if (data) {
                                petugas = data;
                            } else {
                                petugas = row.petugas.nama
                            }
                            return petugas
                        }
                    },

                ],
                "language": {
                    "zeroRecords": "Tidak ada data pemeriksaan",
                    "infoEmpty": "Tidak ada data pemeriksaan",
                    "search": "Cari",
                },
                initComplete: (response) => {
                    //menambahkan baris baru jika untuk mengambil asesmen medis UGD
                    addPemeriksaanByAsmedUgd(parameter, noRawat)

                }
            })
            $('#toolbar_lab_selection').addClass('d-none').removeClass('d-flex');
            $('#badge_petunjuk_list_resume').html('<i class="bi bi-hand-index-thumb text-primary me-1"></i>Klik Baris = Salin');
            $('.parameter').text(`${parameter.toUpperCase()}`)
            $('#modalListResume .modal-title').text(`RIWAYAT ${parameter.toUpperCase()}`)
            $('#modalListResume #modalListResumeTitle').text(`RIWAYAT ${parameter.toUpperCase()}`)
            $('#tbListResume .petugas').css('display', '')
            $('#modalListResume').modal('show')
        }


        function addPemeriksaanByAsmedUgd(parameter, no_rawat) {
            // inisasi table listResume
            const table = new DataTable('#tbListResume');
            getAsmedUgd(no_rawat).done((response) => {
                // memastikan ada data asmed ugd
                if (Object.keys(response).length) {
                    // inisiasi data yanag akan ditambahkan
                    let dataRow = {
                        'tanggal': response.tanggal.split(' ')[0],
                        'jam': response.tanggal.split(' ')[1],
                        'nm_petugas': `${response.dokter.nm_dokter}`,
                    }
                    // pengkondisian parameter data yang dicari
                    if (parameter == 'pemeriksaan') {
                        dataRow['hasil'] = `Kesadaran : ${response.kesadaran} \n Tanda Vital : GCS : ${response.gcs}, TD : ${response.td} mmHg, Nadi : ${response.nadi} x/menit, RR : ${response.rr}, Suhu : ${response.suhu} °C\nHasil Pemeriksaan : ${response.ket_fisik}\n `
                    } else if (parameter == 'obat' || parameter == 'obatpulang') {
                        dataRow['hasil'] = response.tata
                    } else if (parameter == 'keluhan') {
                        dataRow['hasil'] = response.rps
                    }

                    // tambah baris di datatable tbListResume
                    table.row.add(dataRow).draw().node();
                }
            })
        }

        function listHasilRadiologi(no_rawat) {
            getHasilRadiologi(no_rawat).done((response) => {
                if (!response || response.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tidak Ada Pemeriksaan',
                        text: 'Tidak ada data pemeriksaan radiologi untuk pasien ini',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    return;
                }

                $('#toolbar_lab_selection').addClass('d-none').removeClass('d-flex');
                $('#badge_petunjuk_list_resume').html('<i class="bi bi-hand-index-thumb text-primary me-1"></i>Klik Baris = Salin');
                $('.parameter').text(`HASIL RADIOLOGI`);
                $('#modalListResume .modal-title').text(`RIWAYAT RADIOLOGI`);
                $('#modalListResume #modalListResumeTitle').text(`RIWAYAT RADIOLOGI`);
                $('#badge_count_list_resume').text(`${response.length} Data`);
                $('#modalListResume input[name=no_rawat]').val(no_rawat);
                $('#modalListResume input[name=parameter]').val('radiologi');

                $('#tbListResume').DataTable({
                    destroy: true,
                    processing: true,
                    ordering: true,
                    paging: false,
                    scrollY: true,
                    info: false,
                    data: response,
                    createdRow: function(row, data, dataIndex) {
                        $(row).attr('class', 'row-' + dataIndex);
                        $(row).css('cursor', 'pointer');
                        $(row).attr('data-copy', data.hasil || '-');
                        $(row).attr('onclick', `setTextRiwayat('radiologi', ${dataIndex})`);
                    },
                    columns: [{
                            data: 'tgl_periksa',
                            render: function(data, type, row, meta) {
                                return splitTanggal(data);
                            }
                        },
                        {
                            data: 'jam',
                            render: function(data, type, row, meta) {
                                return data || '-';
                            }
                        },
                        {
                            data: 'hasil',
                            render: function(data, type, row, meta) {
                                return data ? data.replaceAll('\n', '<br>') : '-';
                            }
                        },
                        {
                            data: 'periksa_radiologi',
                            render: function(data, type, row, meta) {
                                let dokter = '-';
                                if (Array.isArray(data)) {
                                    data.forEach((item) => {
                                        if (item.tgl_periksa == row.tgl_periksa && item.jam == row.jam && item.dokter) {
                                            dokter = item.dokter.nm_dokter;
                                        }
                                    });
                                }
                                return dokter !== '-' ? `<span class="badge bg-light text-secondary border"><i class="bi bi-person me-1"></i>${dokter}</span>` : '-';
                            }
                        },
                    ],
                    language: {
                        zeroRecords: "Tidak ada data pemeriksaan",
                        infoEmpty: "Tidak ada data pemeriksaan",
                        search: "Cari",
                    }
                });

                $('#modalListResume').modal('show');
            }).fail(() => {
                Swal.fire({
                    icon: 'warning',
                    title: 'Tidak Ada Pemeriksaan',
                    text: 'Tidak ada data pemeriksaan radiologi untuk pasien ini',
                    timer: 2000,
                    showConfirmButton: false
                });
            });
        }

        function listHasilLab(noRawat, noRkmMedis, poli = '') {
            parameter = 'laborat'
            $('#toolbar_lab_selection').removeClass('d-none').addClass('d-flex');
            $('#badge_petunjuk_list_resume').html('<i class="bi bi-check2-square text-primary me-1"></i>Centang Baris & Salin');
            if (typeof updateSelectedLabCount === 'function') updateSelectedLabCount();

            $('#tbListResume').DataTable({
                destroy: true,
                processing: true,
                ordering: true,
                paging: false,
                scrollY: true,
                info: false,
                ajax: {
                    url: "/erm/lab/ambil/table",
                    data: {
                        'no_rawat': noRawat,
                        'no_rkm_medis': noRkmMedis,
                        'kd_poli': poli,
                    },
                },
                createdRow: function(row, data, dataIndex) {
                    const labStatus = (typeof getLabelLab === 'function') ? getLabelLab(data.keterangan) : {
                        label: '',
                        badge: '',
                        class: '',
                        textClass: 'text-dark'
                    };
                    const pemName = data.template?.Pemeriksaan || '-';
                    const pemSatuan = data.template?.satuan || '';
                    const labelSuffix = labStatus.label ? ` [${labStatus.label}]` : '';
                    const copyVal = `${pemName}: ${data.nilai} ${pemSatuan}${labelSuffix}`;

                    $(row).attr('class', 'row-' + dataIndex + (labStatus.class ? ' ' + labStatus.class : ''));
                    $(row).css('cursor', 'pointer');
                    $(row).attr('data-copy', copyVal);
                    $(row).attr('data-status', labStatus.label);
                    $(row).attr('onclick', `handleRowClickLab(this, event, '${parameter}', ${dataIndex})`);
                    $(row).attr('ondblclick', `handleRowDblClickLab(this, '${parameter}', ${dataIndex})`);
                },

                columns: [{
                        data: '',
                        render: function(data, type, row, meta) {
                            const labStatus = (typeof getLabelLab === 'function') ? getLabelLab(row.keterangan) : { label: '' };
                            const pemName = row.template?.Pemeriksaan || '-';
                            const pemSatuan = row.template?.satuan || '';
                            const labelSuffix = labStatus.label ? ` [${labStatus.label}]` : '';
                            const copyVal = `${pemName}: ${row.nilai} ${pemSatuan}${labelSuffix}`;

                            return `
                                <div class="d-flex align-items-center gap-2">
                                    <input type="checkbox" class="form-check-input check-item-lab" value="${copyVal}" data-status="${labStatus.label}" style="cursor: pointer; transform: scale(1.15);">
                                    <div>
                                        <div class="fw-semibold text-nowrap">${splitTanggal(row.tgl_periksa)}</div>
                                        <span class="text-muted" style="font-size:10px;font-style:italic">${row.no_rawat}</span>
                                    </div>
                                </div>
                            `;
                        }
                    },
                    {
                        data: '',
                        render: function(data, type, row, meta) {
                            return `<span class="text-muted">${row.jam}</span>`
                        }
                    },
                    {
                        data: '',
                        render: function(data, type, row, meta) {
                            const labStatus = (typeof getLabelLab === 'function') ? getLabelLab(row.keterangan) : {
                                label: '',
                                badge: '',
                                class: '',
                                textClass: 'text-dark'
                            };
                            const pemName = row.template?.Pemeriksaan || '-';
                            const pemSatuan = row.template?.satuan || '';
                            return `
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <strong class="text-dark">${pemName}</strong> : 
                                        <span class="${labStatus.textClass}">${row.nilai}</span> 
                                        <span class="text-muted small">${pemSatuan}</span>
                                        <div class="text-muted" style="font-size: 11px;">Nilai Rujukan: ${row.nilai_rujukan || '-'} ${pemSatuan}</div>
                                    </div>
                                    <div class="ms-2">
                                        ${labStatus.badge || ''}
                                    </div>
                                </div>
                            `;
                        }
                    },
                    {
                        data: '',
                        render: function(data, type, row, meta) {
                            const petugasNama = row.periksa_lab?.petugas?.nama || row.periksa_lab?.nip || '-';
                            return petugasNama !== '-' ? `<span class="badge bg-light text-secondary border"><i class="bi bi-person me-1"></i>${petugasNama}</span>` : '-';
                        }
                    },

                ],
                drawCallback: function() {
                    if (typeof updateSelectedLabCount === 'function') {
                        updateSelectedLabCount();
                    }
                },
                "language": {
                    "zeroRecords": "Tidak ada data pemeriksaan",
                    "infoEmpty": "Tidak ada data pemeriksaan",
                    "search": "Cari",
                }
            })

            $('.parameter').text(`HASIL LABORATORIUM`)
            $('#modalListResume .modal-title').text(`RIWAYAT LABORATORIUM`)
            $('#modalListResume #modalListResumeTitle').text(`RIWAYAT HASIL LABORATORIUM`)
            $('#modalListResume input[name=no_rawat]').val(noRawat)
            $('#modalListResume input[name=parameter]').val(parameter)
            $('#modalListResume #btn-pemeriksaan').attr(`onclick`, `cariPemeriksaanLab('${noRawat}', this)`)
            $('#modalListResume').modal('show')
        }

        function listPemberianObat(noRawat) {
            parameter = 'obat';
            $('#toolbar_lab_selection').addClass('d-none').removeClass('d-flex');
            $('#badge_petunjuk_list_resume').html('<i class="bi bi-hand-index-thumb text-primary me-1"></i>Klik Baris = Salin');
            $('#tbListResume').DataTable({
                destroy: true,
                processing: true,
                ordering: true,
                paging: false,
                scrollY: true,
                info: false,
                ajax: {
                    url: "/erm/obat/pemberian/table",
                    data: {
                        'no_rawat': noRawat,
                        'parameter': parameter,
                    },
                },
                createdRow: function(row, data, dataIndex) {
                    $(row).attr('class', 'row-' + dataIndex);
                    $(row).attr('onclick', `setTextRiwayat('${parameter}', ${dataIndex})`);
                },

                columns: [{
                        data: '',
                        render: function(data, type, row, meta) {
                            return splitTanggal(row.tgl_perawatan)
                        }
                    },
                    {
                        data: '',
                        render: function(data, type, row, meta) {
                            return row.jam
                        }
                    },
                    {
                        data: '',
                        render: function(data, type, row, meta) {
                            return `${row.databarang.nama_brng} : ${row.jml} ${row.databarang.kode_satuan.satuan}`
                        }
                    },
                    {
                        data: '',
                        render: function(data, type, row, meta) {
                            return '-'
                        }
                    },

                ],
                "language": {
                    "zeroRecords": "Tidak ada data pemeriksaan",
                    "infoEmpty": "Tidak ada data pemeriksaan",
                    "search": "Cari",
                }
            })
            $('.parameter').text(`PEMBERIAN OBAT`)
            $('#modalListResume .modal-title').text(`RIWAYAT PEMBERIAN OBAT`)
            $('#modalListResume #modalListResumeTitle').text(`RIWAYAT PEMBERIAN OBAT`)
            $('#modalListResume input[name=no_rawat]').val(noRawat)
            $('#modalListResume input[name=parameter]').val(parameter)
            $('#modalListResume #btn-pemeriksaan').attr(`onclick`, `cariPemberianObat('${noRawat}', this)`)
            $('#modalListResume').modal('show')
        }

        function listDiagnosaRanap(dxpx, kode, nama) {
            parameter = 'diagnosa';
            const keyword = $('#txt-diagnosa').val() ? $('#txt-diagnosa').val() : '';
            switch (dxpx) {
                case 'diagnosa':
                    getDiagnosa(keyword).done((response) => {
                        let no = 1;
                        $.map(response, (dx) => {
                            row = `<tr class="${no}" onclick="setTextRiwayat('${parameter}', ${no})" style="cursor:pointer">`
                            row += `<td><span class="badge bg-primary-subtle text-primary border border-primary-subtle font-monospace">${dx.kd_penyakit}</span></td>`
                            row += `<td><strong class="text-dark">${dx.nm_penyakit}</strong></td>`
                            row += `<td class="text-muted small">${dx.keterangan || '-'}</td>`
                            row += `</tr>`
                            no++;
                            $('#tbListDiagnosa tbody').append(row);
                        })
                    });
                    break;
                case 'prosedur':
                    getProsedur(keyword).done((response) => {
                        let no = 1;
                        $.map(response, (px) => {
                            row = `<tr class="${no}" onclick="setTextRiwayat('${parameter}', ${no})" style="cursor:pointer">`
                            row += `<td><span class="badge bg-success-subtle text-success border border-success-subtle font-monospace">${px.kode}</span></td>`
                            row += `<td><strong class="text-dark">${px.deskripsi_pendek || '-'}</strong></td>`
                            row += `<td class="text-muted small">${px.deskripsi_panjang || '-'}</td>`
                            row += `</tr>`
                            no++;
                            $('#tbListDiagnosa tbody').append(row);
                        })
                    });
                    break;
                default:
                    break;
            }
            $('#modalListDiagnosa').modal('show')
            $('#modalListDiagnosa #btn-diagnosa').attr(`onclick`, `cariDiagnosa(this)`)
            $('#modalListDiagnosa .modal-title').text(`DAFTAR ${dxpx.toUpperCase()}`)
            $('#modalListDiagnosa #modalListDiagnosaTitle').text(`DAFTAR ${dxpx.toUpperCase()}`)
            $('#modalListDiagnosa #label_tab_dxpx').text(`Pilih Kode ${dxpx.toUpperCase()}`)
            $('#modalListDiagnosa .dxpx').html(`KODE ${dxpx.toUpperCase()}`)
            $('#modalListDiagnosa input[name=kode_diagnosa]').val(kode)
            $('#modalListDiagnosa input[name=nama_diagnosa]').val(nama)
            $('#modalListDiagnosa input[name=dxpx]').val(dxpx)
        }

        function setTextRiwayat(params, no) {
            switch (params) {
                case 'keluhan':
                    element = $('#formResumeRanap textarea[name=keluhan_utama]');
                    value = element.val() != '-' ? element.val().replaceAll('&lt;', '<').replaceAll('&gt;', '>') + '\n' : '';
                    value += $('#tbListResume tbody .row-' + no).find("td").eq(2).html().replaceAll('&lt;', '<').replaceAll('&gt;', '>');
                    element.val(value)
                    $('#modalListResume').modal('hide')
                    break;
                case 'pemeriksaan':
                    element = $('#formResumeRanap textarea[name=pemeriksaan_fisik]');
                    value = element.val() != '-' ? element.val().replaceAll('&lt;', '<').replaceAll('&gt;', '>') + '\n' : '';
                    value += $('#tbListResume tbody .row-' + no).find("td").eq(2).html().replaceAll('&lt;', '<').replaceAll('&gt;', '>');
                    element.val(value)
                    $('#modalListResume').modal('hide')
                    break;
                case 'laborat':
                    element = $('#formResumeRanap textarea[name=hasil_laborat]');
                    value = element.val() != '-' ? element.val() + ', ' : '';
                    let rowEl = $('#tbListResume tbody .row-' + no);
                    let copyText = rowEl.attr('data-copy');
                    if (copyText) {
                        value += copyText;
                    } else {
                        value += rowEl.find("td").eq(2).text().replace(/\s+/g, ' ').trim();
                    }
                    element.val(value)
                    $('#modalListResume').modal('hide')
                    break;
                case 'radiologi':
                    element = $('#formResumeRanap textarea[name=pemeriksaan_penunjang]');
                    value = element.val() != '-' ? element.val() + '\n' : '';
                    let rowRad = $('#tbListResume tbody .row-' + no);
                    let copyRad = rowRad.attr('data-copy');
                    if (copyRad) {
                        value += copyRad;
                    } else {
                        value += rowRad.find("td").eq(2).text().trim();
                    }
                    element.val(value)
                    $('#modalListResume').modal('hide')
                    break;
                case 'obat':
                    element = $('#formResumeRanap textarea[name=obat_di_rs]');
                    value = element.val() != '-' ? element.val() + ', ' : '';
                    value += $('#tbListResume tbody .row-' + no).find("td").eq(2).html();
                    element.val(value)
                    $('#modalListResume').modal('hide')
                    break;
                case 'obatpulang':
                    element = $('#formResumeRanap textarea[name=obat_pulang]');
                    value = element.val() != '-' ? element.val() + ', ' : '';
                    value += $('#tbListResume tbody .row-' + no).find("td").eq(2).html();
                    element.val(value)
                    $('#modalListResume').modal('hide')
                    break;
                case 'diagnosa':
                    valKode = $('#tbListDiagnosa tbody .' + no).find("td").eq(0).html();
                    valNama = $('#tbListDiagnosa tbody .' + no).find("td").eq(1).html();
                    fieldKode = $('.filterListDiagnosa input[name=kode_diagnosa]').val();
                    fieldNama = $('.filterListDiagnosa input[name=nama_diagnosa]').val();
                    $('#' + fieldKode).val(valKode)
                    $('#' + fieldNama).val(valNama)
                    $('#modalListDiagnosa').modal('hide')
                    break;
                default:
                    break;
            }

        }


        function insertResumeMedis(data) {
            const resume = $.ajax({
                url: '/erm/resume/ranap/insert',
                data: data,
                method: 'POST',
                beforeSend: () => {
                    $('#btn-simpan').prop('disabled', true);
                    swal.fire({
                        title: 'Memproses Data',
                        text: 'Mohon Tunggu',
                        showConfirmButton: false,
                        footer: '<img width="25" src="http://192.168.100.33/simrsiav2/assets/gambar/rsiap.ico"><b>&nbsp;RSIA AISYIYAH PEKAJANGAN</b>',
                        didOpen: () => {
                            swal.showLoading();
                        }
                    })
                },
                success: () => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses !',
                        text: 'Data Berhasil Diproses',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        $('#modalResumeRanap').modal('hide');
                    })

                },
                error: (request) => {
                    if (request.status === 401)
                        alertSessionExpired(request.status)
                    alertErrorAjax(request)

                }
            })

            return resume;
        }

        function editResumeMedis(data) {
            const resume = $.ajax({
                url: '/erm/resume/ranap/edit',
                data: data,
                method: 'POST',
                beforeSend: () => {
                    $('#btn-simpan').prop('disabled', true);
                    swal.fire({
                        title: 'Memproses Data',
                        text: 'Mohon Tunggu',
                        showConfirmButton: false,
                        footer: '<img width="25" src="http://192.168.100.33/simrsiav2/assets/gambar/rsiap.ico"><b>&nbsp;RSIA AISYIYAH PEKAJANGAN</b>',
                        didOpen: () => {
                            swal.showLoading();
                        }
                    })
                },
                success: () => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses !',
                        text: 'Data Berhasil Diproses',
                        showConfirmButton: false,
                        timer: 1500
                    })

                },
                error: (request) => {
                    if (request.status == 401)
                        alertSessionExpired(request.status)
                    alertErrorAjax(request)

                }
            })

            return resume;

        }

        function simpanResumeMedis() {
            except = ['tgl_keluar', 'nm_dokter', 'tgl_lahir', 'tgl_masuk', 'pasien', 'kamar'];
            data = getDataForm('#formResumeRanap', ['input', 'textarea', 'select'], except);
            data.kontrol = `${splitTanggal(data.tgl_kontrol)} ${data.jam_kontrol}`;

            if (!data.kd_dokter) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: 'Dokter DPJP wajib dipilih sebelum menyimpan resume medis!'
                });
                $('#kd_dokter').focus();
                return;
            }

            // getResumeMedis(data.no_rawat).done((response) => {
            //
            //     if (Object.keys(response).length == 0) {
            //
            //     } else {
            //         editResumeMedis(data).done(() => {
            //             alertSuccessAjax('Berhasil mengubah resume medis').then(() => {
            //                 $('#tb_ranap').DataTable().destroy();
            //                 tb_ranap();
            //                 $('#modalResumeRanap').modal('hide');
            //             })
            //         })
            //     }
            // })

            insertResumeMedis(data).done(() => {
                // notifSend(
                //     $('#formResumeRanap input[name=kd_dokter]').val(),
                //     "Notifikasi Resume Pasien",
                //     `Resume pasien atas nama ${$('#formResumeRanap input[name=pasien]').val()}. Mohon segera cek dan verifikasi pengisian.`,
                //     $('#formResumeRanap input[name=no_rawat]').val(),
                //     "Ranap",
                //     "resume"
                // );
                // alertSuccessAjax('Berhasil menambahkan resume medis').then(() => {
                //     tb_ranap();
                //     $('#modalResumeRanap').modal('hide');
                // })
            })

        }
    </script>
@endpush
