<!-- Modal Asuhan Keperawatan Perioperatif Instalasi Bedah -->
<div class="modal fade" id="modalAskepPerioperatif" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">

            <div class="modal-header bg-success text-white py-2 px-3 align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-clipboard2-pulse-fill fs-5"></i>
                    <div>
                        <h4 class="modal-title fw-bold mb-0">ASUHAN KEPERAWATAN PERIOPERATIF INSTALASI BEDAH</h4>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <div class="modal-body p-3 bg-light">
                <input type="hidden" id="ap_no_rawat">
                <input type="hidden" id="ap_id">

                <!-- Selector Multiple Askep Perioperatif -->
                <div class="card border-0 shadow-sm rounded-3 mb-3 bg-white">
                    <div class="card-body p-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2 flex-grow-1">
                            <span class="small fw-bold text-success text-nowrap"><i
                                    class="bi bi-list-ol me-1"></i>Periode Operasi:</span>
                            <select class="form-select form-select-sm" id="ap_selector" style="max-width: 440px;">
                                <option value="">+ Buat Askep Baru</option>
                            </select>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-outline-danger btn-sm fw-semibold d-none"
                                id="btnHapusAp" onclick="hapusApAktif()">
                                <i class="bi bi-trash3 me-1"></i>Hapus
                            </button>
                            <button type="button" class="btn btn-outline-success btn-sm fw-semibold"
                                onclick="buatApBaru()">
                                <i class="bi bi-plus-circle me-1"></i>+ Askep Baru
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Identitas Pasien & Header -->
                <div class="card border-0 shadow-sm rounded-3 mb-3 bg-white border-start border-success border-4">
                    <div class="card-body p-3">
                        <div class="row g-2 align-items-center mb-2">
                            <div class="col-md-4">
                                <span class="text-muted d-block" style="font-size: 10px;">NAMA PASIEN / NO. RM /
                                    JK</span>
                                <span class="fw-bold text-dark" id="apPasienNama">-</span>
                                <span class="badge bg-primary font-monospace ms-1" id="apPasienNoRm">-</span>
                            </div>
                            <div class="col-md-5">
                                <span class="text-muted d-block" style="font-size: 10px;">NO. RAWAT / TGL LAHIR / UMUR /
                                    GOL. DARAH</span>
                                <span class="fw-bold font-monospace text-success d-block" id="apPasienNoRawat">-</span>
                                <small class="text-muted" id="apPasienMeta">-</small>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold mb-1" for="ap_tgl_operasi">Tanggal Operasi</label>
                                <input type="date" class="form-control form-control-sm" id="ap_tgl_operasi"
                                    value="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold mb-1" for="ap_diagnosa_pre_op">Diagnosa Pre Op</label>
                                <input type="text" class="form-control form-control-sm" id="ap_diagnosa_pre_op"
                                    placeholder="Diagnosa Pre Operatif...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold mb-1" for="ap_diagnosa_post_op">Diagnosa Post Op</label>
                                <input type="text" class="form-control form-control-sm" id="ap_diagnosa_post_op"
                                    placeholder="Diagnosa Post Operatif...">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3 Tab Mandiri -->
                <ul class="nav nav-pills nav-fill mb-3 bg-white p-2 rounded-3 border shadow-sm" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold py-2" data-bs-toggle="pill" data-bs-target="#ap-pane-pre"
                            type="button" role="tab">
                            1. Pre Operatif <span class="badge bg-secondary ms-1" id="apBadgePre"
                                style="font-size: 10px;">Belum</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold py-2" data-bs-toggle="pill" data-bs-target="#ap-pane-durante"
                            type="button" role="tab">
                            2. Durante Operatif <span class="badge bg-secondary ms-1" id="apBadgeDurante"
                                style="font-size: 10px;">Belum</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold py-2" data-bs-toggle="pill" data-bs-target="#ap-pane-post"
                            type="button" role="tab">
                            3. Post Operatif <span class="badge bg-secondary ms-1" id="apBadgePost"
                                style="font-size: 10px;">Belum</span>
                        </button>
                    </li>
                </ul>

                <div class="tab-content">
                    <!-- TAB 1: PRE OPERATIF -->
                    <div class="tab-pane fade show active" id="ap-pane-pre" role="tabpanel">
                        <form id="formApPre" class="card border-0 shadow-sm rounded-3 bg-white">
                            <div
                                class="card-header bg-light py-2 px-3 d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary small">DATA KEPERAWATAN PRE OPERATIF</span>
                                <small class="text-muted" id="apWaktuPre"></small>
                            </div>
                            <div class="card-body p-3" style="font-size: 12px;">
                                <div class="mb-2">
                                    <span class="fw-bold d-block mb-1">a. Kesadaran :</span>
                                    <div class="d-flex flex-wrap gap-3 align-items-center">
                                        @foreach (['Sadar', 'Ngantuk', 'Tidur', 'Sedasi', 'Disorientasi'] as $v)
                                            @php $id = 'ap_pre_kesadaran_' . \Illuminate\Support\Str::slug($v, '_'); @endphp
                                            <div class="form-check mb-0">
                                                <input class="form-check-input ap-pre-cb" type="checkbox"
                                                    data-key="kesadaran" value="{{ $v }}" id="{{ $id }}">
                                                <label class="form-check-label" for="{{ $id }}">{{ $v }}</label>
                                            </div>
                                        @endforeach
                                        <input type="text" class="form-control form-control-sm w-auto ap-pre-txt"
                                            data-key="kesadaran_lain" id="ap_pre_kesadaran_lain"
                                            aria-label="Kesadaran lain-lain" placeholder="Lain-lain...">
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <span class="fw-bold d-block mb-1">b. Status Pernafasan &amp; Saluran Nafas &amp;
                                        Alat Bantu :</span>
                                    <div class="d-flex flex-wrap gap-3">
                                        @foreach (['Normal', 'Sesak', 'Ronkhi', 'Mengi', 'Trakheostomi', 'Terpasang O2', 'Terpasang ETT'] as $v)
                                            @php $id = 'ap_pre_pernafasan_' . \Illuminate\Support\Str::slug($v, '_'); @endphp
                                            <div class="form-check mb-0">
                                                <input class="form-check-input ap-pre-cb" type="checkbox"
                                                    data-key="pernafasan" value="{{ $v }}" id="{{ $id }}">
                                                <label class="form-check-label" for="{{ $id }}">{{ $v }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <span class="fw-bold d-block mb-1">c. Status Kardiopulmonal (Edema &amp; Alat
                                        Bantu) :</span>
                                    <div class="d-flex flex-wrap gap-3 align-items-center">
                                        @foreach (['Edema: Tidak', 'Edema: Ya', 'Terpasang face masker', 'Terpasang kateter jantung/CTT/WSD'] as $v)
                                            @php $id = 'ap_pre_kardiopulmonal_' . \Illuminate\Support\Str::slug($v, '_'); @endphp
                                            <div class="form-check mb-0">
                                                <input class="form-check-input ap-pre-cb" type="checkbox"
                                                    data-key="kardiopulmonal" value="{{ $v }}" id="{{ $id }}">
                                                <label class="form-check-label" for="{{ $id }}">{{ $v }}</label>
                                            </div>
                                        @endforeach
                                        <input type="text" class="form-control form-control-sm w-auto ap-pre-txt"
                                            data-key="edema_lokasi" id="ap_pre_edema_lokasi"
                                            aria-label="Lokasi edema" placeholder="Lokasi edema...">
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <span class="fw-bold d-block mb-1">d. Kulit :</span>
                                    <div class="d-flex flex-wrap gap-3">
                                        @foreach (['Dingin', 'Hangat', 'Utuh', 'Luka', 'Kering', 'Lembab', 'Tato'] as $v)
                                            @php $id = 'ap_pre_kulit_' . \Illuminate\Support\Str::slug($v, '_'); @endphp
                                            <div class="form-check mb-0">
                                                <input class="form-check-input ap-pre-cb" type="checkbox"
                                                    data-key="kulit" value="{{ $v }}" id="{{ $id }}">
                                                <label class="form-check-label" for="{{ $id }}">{{ $v }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-md-4">
                                        <span class="fw-bold d-block mb-1">e. Muskuloskeletal :</span>
                                        <div class="d-flex flex-wrap gap-2 align-items-center">
                                            @foreach (['TAK', 'Paralise', 'Traksi'] as $v)
                                                @php $id = 'ap_pre_muskuloskeletal_' . \Illuminate\Support\Str::slug($v, '_'); @endphp
                                                <div class="form-check mb-0">
                                                    <input class="form-check-input ap-pre-cb" type="checkbox"
                                                        data-key="muskuloskeletal" value="{{ $v }}" id="{{ $id }}">
                                                    <label class="form-check-label" for="{{ $id }}">{{ $v }}</label>
                                                </div>
                                            @endforeach
                                            <input type="text" class="form-control form-control-sm ap-pre-txt"
                                                data-key="muskulo_alat_bantu" id="ap_pre_muskulo_alat_bantu"
                                                aria-label="Alat bantu muskuloskeletal" placeholder="Alat bantu...">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <span class="fw-bold d-block mb-1">f. Sistem Perkemihan :</span>
                                        <div class="d-flex flex-wrap gap-2 align-items-center">
                                            @foreach (['TAK', 'Terpasang kateter'] as $v)
                                                @php $id = 'ap_pre_perkemihan_' . \Illuminate\Support\Str::slug($v, '_'); @endphp
                                                <div class="form-check mb-0">
                                                    <input class="form-check-input ap-pre-cb" type="checkbox"
                                                        data-key="perkemihan" value="{{ $v }}" id="{{ $id }}">
                                                    <label class="form-check-label" for="{{ $id }}">{{ $v }}</label>
                                                </div>
                                            @endforeach
                                            <input type="text" class="form-control form-control-sm ap-pre-txt"
                                                data-key="perkemihan_lain" id="ap_pre_perkemihan_lain"
                                                aria-label="Sistem perkemihan lain-lain" placeholder="Lain-lain...">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <span class="fw-bold d-block mb-1">g. Kerusakan Sensorik :</span>
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach (['Alat dengar', 'Kacamata'] as $v)
                                                @php $id = 'ap_pre_sensorik_' . \Illuminate\Support\Str::slug($v, '_'); @endphp
                                                <div class="form-check mb-0">
                                                    <input class="form-check-input ap-pre-cb" type="checkbox"
                                                        data-key="sensorik" value="{{ $v }}" id="{{ $id }}">
                                                    <label class="form-check-label" for="{{ $id }}">{{ $v }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <h6 class="fw-bold text-primary border-bottom pb-1">Diagnosa Keperawatan Pre Operatif</h6>
                                <div class="row g-2 mb-2">
                                    <div class="col-md-3">
                                        <label class="small fw-bold" for="ap_pre_nyeri_skala">1. Nyeri (Skala 0-10)</label>
                                        <input type="text" class="form-control form-control-sm ap-pre-txt"
                                            data-key="nyeri_skala" id="ap_pre_nyeri_skala">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="small fw-bold" for="ap_pre_nyeri_lokasi">Lokasi Nyeri</label>
                                        <input type="text" class="form-control form-control-sm ap-pre-txt"
                                            data-key="nyeri_lokasi" id="ap_pre_nyeri_lokasi">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="small fw-bold" for="ap_pre_nyeri_meringankan">Yang meringankan</label>
                                        <input type="text" class="form-control form-control-sm ap-pre-txt"
                                            data-key="nyeri_meringankan" id="ap_pre_nyeri_meringankan">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="small fw-bold" for="ap_pre_nyeri_waktu">Waktu</label>
                                        <input type="text" class="form-control form-control-sm ap-pre-txt"
                                            data-key="nyeri_waktu" id="ap_pre_nyeri_waktu">
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <span class="fw-bold d-block mb-1">2. Cemas (Status Psikologis) :</span>
                                    <div class="d-flex flex-wrap gap-3 align-items-center">
                                        @foreach (['Tenang', 'Gelisah', 'Banyak bicara', 'Menangis', 'Lemah'] as $v)
                                            @php $id = 'ap_pre_psikologis_' . \Illuminate\Support\Str::slug($v, '_'); @endphp
                                            <div class="form-check mb-0">
                                                <input class="form-check-input ap-pre-cb" type="checkbox"
                                                    data-key="psikologis" value="{{ $v }}" id="{{ $id }}">
                                                <label class="form-check-label" for="{{ $id }}">{{ $v }}</label>
                                            </div>
                                        @endforeach
                                        <input type="text" class="form-control form-control-sm w-auto ap-pre-txt"
                                            data-key="psikologis_lain" id="ap_pre_psikologis_lain"
                                            aria-label="Status psikologis lain-lain" placeholder="Lain-lain...">
                                    </div>
                                </div>

                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label class="small fw-bold" for="ap_pre_cairan_luka_lokasi">3. Resiko keseimbangan cairan (Lokasi luka jika ada)</label>
                                        <input type="text" class="form-control form-control-sm ap-pre-txt"
                                            data-key="cairan_luka_lokasi" id="ap_pre_cairan_luka_lokasi">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="small fw-bold" for="ap_pre_dx_pre_lain">5. Diagnosa Pre Op Lain-lain</label>
                                        <input type="text" class="form-control form-control-sm ap-pre-txt"
                                            data-key="dx_pre_lain" id="ap_pre_dx_pre_lain">
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-white py-2 px-3 d-flex justify-content-end">
                                <button type="button" class="btn btn-primary btn-sm px-3 fw-bold" id="btnSimpanApPre"
                                    onclick="simpanApPre()">
                                    <i class="bi bi-save2 me-1"></i>Simpan Pre Operatif
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- TAB 2: DURANTE OPERATIF -->
                    <div class="tab-pane fade" id="ap-pane-durante" role="tabpanel">
                        <form id="formApDurante" class="card border-0 shadow-sm rounded-3 bg-white">
                            <div
                                class="card-header bg-light py-2 px-3 d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-warning-emphasis small">DATA KEPERAWATAN DURANTE
                                    OPERATIF</span>
                                <small class="text-muted" id="apWaktuDurante"></small>
                            </div>
                            <div class="card-body p-3" style="font-size: 12px;">
                                <div class="row g-2 mb-3">
                                    <div class="col-md-2">
                                        <label class="small fw-bold" for="ap_dur_ttv_t">TTV T (mmHg)</label>
                                        <input type="text" class="form-control form-control-sm ap-dur-txt"
                                            data-key="ttv_t" id="ap_dur_ttv_t">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="small fw-bold" for="ap_dur_ttv_spo2">SpO2 (%)</label>
                                        <input type="text" class="form-control form-control-sm ap-dur-txt"
                                            data-key="ttv_spo2" id="ap_dur_ttv_spo2">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="small fw-bold" for="ap_dur_ttv_hr">HR (x/mnt)</label>
                                        <input type="text" class="form-control form-control-sm ap-dur-txt"
                                            data-key="ttv_hr" id="ap_dur_ttv_hr">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="small fw-bold" for="ap_dur_perdarahan_kasa">Perdarahan Kasa (lbr)</label>
                                        <input type="text" class="form-control form-control-sm ap-dur-txt"
                                            data-key="perdarahan_kasa" id="ap_dur_perdarahan_kasa">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="small fw-bold" for="ap_dur_perdarahan_suction">Suction (ml)</label>
                                        <input type="text" class="form-control form-control-sm ap-dur-txt"
                                            data-key="perdarahan_suction" id="ap_dur_perdarahan_suction">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="small fw-bold" for="ap_dur_perdarahan_irigasi">Irigasi (ml)</label>
                                        <input type="text" class="form-control form-control-sm ap-dur-txt"
                                            data-key="perdarahan_irigasi" id="ap_dur_perdarahan_irigasi">
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <span class="fw-bold d-block mb-1">1. Resiko Infeksi — Jenis Luka Operasi :</span>
                                    <div class="d-flex flex-wrap gap-3">
                                        @foreach (['Bersih', 'Bersih terkontaminasi', 'Terkontaminasi', 'Kotor/Terinfeksi'] as $v)
                                            @php $id = 'ap_dur_jenis_luka_' . \Illuminate\Support\Str::slug($v, '_'); @endphp
                                            <div class="form-check mb-0">
                                                <input class="form-check-input ap-dur-cb" type="checkbox"
                                                    data-key="jenis_luka" value="{{ $v }}" id="{{ $id }}">
                                                <label class="form-check-label" for="{{ $id }}">{{ $v }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <span class="fw-bold d-block mb-1">2. Resiko Gangguan Integritas Kulit — Posisi :</span>
                                    <div class="d-flex flex-wrap gap-3">
                                        @foreach (['Supine', 'Prone', 'Jack knife', 'Lithotomy', 'Lateral kiri/kanan'] as $v)
                                            @php $id = 'ap_dur_posisi_' . \Illuminate\Support\Str::slug($v, '_'); @endphp
                                            <div class="form-check mb-0">
                                                <input class="form-check-input ap-dur-cb" type="checkbox"
                                                    data-key="posisi" value="{{ $v }}" id="{{ $id }}">
                                                <label class="form-check-label" for="{{ $id }}">{{ $v }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <label class="small fw-bold" for="ap_dur_dx_durante_lain">6. Diagnosa Durante Op Lain-lain / Catatan</label>
                                    <textarea class="form-control form-control-sm ap-dur-txt"
                                        data-key="dx_durante_lain" id="ap_dur_dx_durante_lain" rows="2"></textarea>
                                </div>
                            </div>
                            <div class="card-footer bg-white py-2 px-3 d-flex justify-content-end">
                                <button type="button" class="btn btn-warning btn-sm px-3 fw-bold"
                                    id="btnSimpanApDurante" onclick="simpanApDurante()">
                                    <i class="bi bi-save2 me-1"></i>Simpan Durante Operatif
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- TAB 3: POST OPERATIF -->
                    <div class="tab-pane fade" id="ap-pane-post" role="tabpanel">
                        <form id="formApPost" class="card border-0 shadow-sm rounded-3 bg-white">
                            <div
                                class="card-header bg-light py-2 px-3 d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-success small">DATA KEPERAWATAN POST OPERATIF</span>
                                <small class="text-muted" id="apWaktuPost"></small>
                            </div>
                            <div class="card-body p-3" style="font-size: 12px;">
                                <div class="row g-2 mb-2">
                                    <div class="col-md-4">
                                        <span class="fw-bold d-block mb-1">a. Keluhan Nyeri :</span>
                                        <div class="d-flex flex-wrap gap-3">
                                            @foreach (['Ya', 'Tidak', 'Tidak bisa dinilai'] as $v)
                                                @php $id = 'ap_post_keluhan_nyeri_' . \Illuminate\Support\Str::slug($v, '_'); @endphp
                                                <div class="form-check mb-0">
                                                    <input class="form-check-input ap-post-cb" type="checkbox"
                                                        data-key="keluhan_nyeri" value="{{ $v }}" id="{{ $id }}">
                                                    <label class="form-check-label" for="{{ $id }}">{{ $v }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="small fw-bold" for="ap_post_skala_nyeri">Skala Nyeri (0-10)</label>
                                        <input type="text" class="form-control form-control-sm ap-post-txt"
                                            data-key="skala_nyeri" id="ap_post_skala_nyeri">
                                    </div>

                                    <div class="col-md-6">
                                        <span class="fw-bold d-block mb-1">b. Kondisi Kulit :</span>
                                        <div class="d-flex flex-wrap gap-3">
                                            @foreach (['Dingin', 'Hangat', 'Kering', 'Lembab', 'Utuh'] as $v)
                                                @php $id = 'ap_post_kondisi_kulit_' . \Illuminate\Support\Str::slug($v, '_'); @endphp
                                                <div class="form-check mb-0">
                                                    <input class="form-check-input ap-post-cb" type="checkbox"
                                                        data-key="kondisi_kulit" value="{{ $v }}" id="{{ $id }}">
                                                    <label class="form-check-label" for="{{ $id }}">{{ $v }}</label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <span class="fw-bold d-block mb-1">c. Kesadaran :</span>
                                    <div class="d-flex flex-wrap gap-3">
                                        @foreach (['Sadar', 'Ngantuk', 'Terintubasi'] as $v)
                                            @php $id = 'ap_post_kesadaran_' . \Illuminate\Support\Str::slug($v, '_'); @endphp
                                            <div class="form-check mb-0">
                                                <input class="form-check-input ap-post-cb" type="checkbox"
                                                    data-key="kesadaran" value="{{ $v }}" id="{{ $id }}">
                                                <label class="form-check-label" for="{{ $id }}">{{ $v }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="row g-2 mb-3">
                                    <div class="col-md-2">
                                        <label class="small fw-bold" for="ap_post_ttv_t">TTV T (mmHg)</label>
                                        <input type="text" class="form-control form-control-sm ap-post-txt"
                                            data-key="ttv_t" id="ap_post_ttv_t">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="small fw-bold" for="ap_post_ttv_hr">HR (x/mnt)</label>
                                        <input type="text" class="form-control form-control-sm ap-post-txt"
                                            data-key="ttv_hr" id="ap_post_ttv_hr">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="small fw-bold" for="ap_post_ttv_s">S (°C)</label>
                                        <input type="text" class="form-control form-control-sm ap-post-txt"
                                            data-key="ttv_s" id="ap_post_ttv_s">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="small fw-bold" for="ap_post_ttv_rr">RR (x/mnt)</label>
                                        <input type="text" class="form-control form-control-sm ap-post-txt"
                                            data-key="ttv_rr" id="ap_post_ttv_rr">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="small fw-bold" for="ap_post_ttv_spo2">SpO2 (%)</label>
                                        <input type="text" class="form-control form-control-sm ap-post-txt"
                                            data-key="ttv_spo2" id="ap_post_ttv_spo2">
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <span class="fw-bold d-block mb-1">Post Operasi ke :</span>
                                    <div class="d-flex flex-wrap gap-3">
                                        @foreach (['RR', 'R. Intensif', 'Rumah', 'Ruangan'] as $v)
                                            @php $id = 'ap_post_operasi_ke_' . \Illuminate\Support\Str::slug($v, '_'); @endphp
                                            <div class="form-check mb-0">
                                                <input class="form-check-input ap-post-cb" type="checkbox"
                                                    data-key="post_operasi_ke" value="{{ $v }}" id="{{ $id }}">
                                                <label class="form-check-label" for="{{ $id }}">{{ $v }}</label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <label class="small fw-bold" for="ap_post_dx_tambahan">Diagnosa Keperawatan Tambahan / Catatan Discharge Planning</label>
                                    <textarea class="form-control form-control-sm ap-post-txt"
                                        data-key="dx_tambahan" id="ap_post_dx_tambahan" rows="2"></textarea>
                                </div>
                            </div>
                            <div class="card-footer bg-white py-2 px-3 d-flex justify-content-end">
                                <button type="button" class="btn btn-success btn-sm px-3 fw-bold" id="btnSimpanApPost"
                                    onclick="simpanApPost()">
                                    <i class="bi bi-save2 me-1"></i>Simpan Post Operatif
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal-footer py-2 px-3 bg-white d-flex justify-content-between">
                <small class="text-muted" style="font-size: 11px;">
                    <i class="bi bi-person-badge text-success me-1"></i>Perawat:
                    <strong>{{ session()->get('pegawai')->nama ?? '-' }}</strong>
                </small>
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@push('script')
    <script>
        (function (window, $) {
            'use strict';

            let currentApNoRawat = '';
            let currentApList = [];

            function collectTabData($form, cbClass, txtClass) {
                const out = {};
                $form.find('.' + cbClass + ':checked').each(function () {
                    const k = $(this).data('key');
                    if (!out[k]) out[k] = [];
                    out[k].push($(this).val());
                });
                $form.find('.' + txtClass).each(function () {
                    const k = $(this).data('key');
                    const v = $(this).val();
                    if (v !== '') out[k] = v;
                });
                return out;
            }

            function fillTabData($form, cbClass, txtClass, data) {
                $form.find('.' + cbClass).prop('checked', false);
                $form.find('.' + txtClass).val('');
                if (!data) return;
                Object.entries(data).forEach(([k, v]) => {
                    if (Array.isArray(v)) {
                        v.forEach(val => $form.find(`.${cbClass}[data-key="${k}"][value="${val}"]`).prop('checked', true));
                    } else {
                        $form.find(`.${txtClass}[data-key="${k}"]`).val(v || '');
                    }
                });
            }

            function updateBadge($b, $w, obj) {
                if (obj) {
                    $b.removeClass('bg-secondary').addClass('bg-success').text('Tersimpan');
                    $w.text(obj.waktu_simpan ? `Disimpan: ${obj.waktu_simpan} (${obj.nm_perawat || '-'})` : '');
                } else {
                    $b.removeClass('bg-success').addClass('bg-secondary').text('Belum');
                    $w.text('');
                }
            }

            function loadApIntoForm(rec) {
                $('#ap_id').val(rec?.id || '');
                $('#ap_tgl_operasi').val(rec?.tgl_operasi || "{{ date('Y-m-d') }}");
                $('#ap_diagnosa_pre_op').val(rec?.diagnosa_pre_op || '');
                $('#ap_diagnosa_post_op').val(rec?.diagnosa_post_op || '');

                if (rec?.id) $('#btnHapusAp').removeClass('d-none');
                else $('#btnHapusAp').addClass('d-none');

                fillTabData($('#formApPre'), 'ap-pre-cb', 'ap-pre-txt', rec?.pre_operatif?.data_pre || null);
                updateBadge($('#apBadgePre'), $('#apWaktuPre'), rec?.pre_operatif || null);

                fillTabData($('#formApDurante'), 'ap-dur-cb', 'ap-dur-txt', rec?.durante_operatif?.data_durante || null);
                updateBadge($('#apBadgeDurante'), $('#apWaktuDurante'), rec?.durante_operatif || null);

                fillTabData($('#formApPost'), 'ap-post-cb', 'ap-post-txt', rec?.post_operatif?.data_post || null);
                updateBadge($('#apBadgePost'), $('#apWaktuPost'), rec?.post_operatif || null);
            }

            function renderApSelector(selectedId = '') {
                const $sel = $('#ap_selector');
                $sel.empty().append('<option value="">+ Buat Askep Baru</option>');
                currentApList.forEach((item, idx) => {
                    const p = item.pre_operatif ? 'Pre:✓' : 'Pre:-';
                    const d = item.durante_operatif ? 'Dur:✓' : 'Dur:-';
                    const ps = item.post_operatif ? 'Post:✓' : 'Post:-';
                    $sel.append(`<option value="${item.id}">#${idx + 1} | ${item.tgl_operasi || '-'} (${p} ${d} ${ps})</option>`);
                });
                $sel.val(selectedId ? String(selectedId) : '');
            }

            function fetchApData(selectId = null) {
                return $.get("{{ route('operasi.askep-periop.detail') }}", { no_rawat: currentApNoRawat }).done(function (res) {
                    const reg = res?.reg_periksa || {};
                    const pasien = reg.pasien || {};
                    currentApList = Array.isArray(res?.items) ? res.items : [];

                    let umurText = `${reg.umurdaftar || '-'} ${reg.sttsumur || ''}`.trim();
                    if (typeof hitungUmurDaftar === 'function' && pasien.tgl_lahir && reg.tgl_registrasi) {
                        const u = hitungUmurDaftar(pasien.tgl_lahir, reg.tgl_registrasi);
                        if (u && u.tahun !== undefined) umurText = `${u.tahun} Th ${u.bulan} Bln ${u.hari} Hr`;
                    }
                    const tglLahirFmt = typeof formatTanggal === 'function' && pasien.tgl_lahir ? formatTanggal(pasien.tgl_lahir) : (pasien.tgl_lahir || '-');

                    $('#apPasienNama').text(`${pasien.nm_pasien || '-'} (${pasien.jk || '-'})`);
                    $('#apPasienNoRm').text(reg.no_rkm_medis || '-');
                    $('#apPasienNoRawat').text(reg.no_rawat || currentApNoRawat);
                    $('#apPasienMeta').text(`Tgl Lahir: ${tglLahirFmt} • Umur: ${umurText} • Gol. Darah: ${pasien.gol_darah || '-'}`);

                    const target = selectId ? currentApList.find(x => String(x.id) === String(selectId)) : (currentApList[0] || null);
                    renderApSelector(target?.id || '');
                    loadApIntoForm(target);
                });
            }

            window.showModalAskepPerioperatif = function (noRawat) {
                currentApNoRawat = String(noRawat || '').trim();
                if (!currentApNoRawat) return;
                $('#ap_no_rawat').val(currentApNoRawat);
                $('#modalAskepPerioperatif').modal('show');
                fetchApData(null);
            };

            window.buatApBaru = function () {
                $('#ap_selector').val('');
                loadApIntoForm(null);
            };

            $(document).on('change', '#ap_selector', function () {
                const id = $(this).val();
                const found = id ? currentApList.find(x => String(x.id) === String(id)) : null;
                loadApIntoForm(found || null);
            });

            function submitApTab(url, payloadKey, payloadData, $btn) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        askep_id: $('#ap_id').val() || '',
                        no_rawat: currentApNoRawat,
                        tgl_operasi: $('#ap_tgl_operasi').val(),
                        diagnosa_pre_op: $('#ap_diagnosa_pre_op').val(),
                        diagnosa_post_op: $('#ap_diagnosa_post_op').val(),
                        [payloadKey]: payloadData,
                    },
                    beforeSend: () => $btn.prop('disabled', true),
                    complete: () => $btn.prop('disabled', false),
                    success: function (resp) {
                        Swal.fire({ icon: 'success', title: 'Tersimpan', text: resp.message, timer: 1400, showConfirmButton: false });
                        fetchApData(resp.askep_id || null);
                    },
                    error: function (xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menyimpan data.', 'error');
                    }
                });
            }

            window.simpanApPre = () => submitApTab("{{ route('operasi.askep-periop.pre.simpan') }}", 'data_pre', collectTabData($('#formApPre'), 'ap-pre-cb', 'ap-pre-txt'), $('#btnSimpanApPre'));
            window.simpanApDurante = () => submitApTab("{{ route('operasi.askep-periop.durante.simpan') }}", 'data_durante', collectTabData($('#formApDurante'), 'ap-dur-cb', 'ap-dur-txt'), $('#btnSimpanApDurante'));
            window.simpanApPost = () => submitApTab("{{ route('operasi.askep-periop.post.simpan') }}", 'data_post', collectTabData($('#formApPost'), 'ap-post-cb', 'ap-post-txt'), $('#btnSimpanApPost'));

            window.hapusApAktif = function () {
                const id = $('#ap_id').val();
                if (!id) return;
                Swal.fire({
                    title: 'Hapus Askep Perioperatif?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: 'Ya, Hapus',
                }).then((r) => {
                    if (!r.isConfirmed) return;
                    $.ajax({
                        url: "{{ route('operasi.askep-periop.hapus') }}",
                        type: 'DELETE',
                        data: { _token: "{{ csrf_token() }}", askep_id: id },
                        success: function (resp) {
                            Swal.fire({ icon: 'success', title: 'Terhapus', text: resp.message, timer: 1300, showConfirmButton: false });
                            fetchApData(null);
                        }
                    });
                });
            };
        })(window, jQuery);
    </script>
@endpush