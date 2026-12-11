@php
    $apaDokterList = \App\Models\Dokter::with('spesialis')
        ->where('status', '1')
        ->where('kd_sps', 'S0002')
        ->orderBy('nm_dokter', 'asc')
        ->get(['kd_dokter', 'nm_dokter', 'kd_sps']);
    $apaPegawaiLogin = session()->get('pegawai');
    $apaIsDokterLogin = !empty($apaPegawaiLogin->dokter);
    $apaKdDokterLogin = $apaIsDokterLogin ? $apaPegawaiLogin->dokter->kd_dokter ?? ($apaPegawaiLogin->nik ?? '') : '';
    $apaNmDokterLogin = $apaIsDokterLogin ? $apaPegawaiLogin->dokter->nm_dokter ?? ($apaPegawaiLogin->nama ?? '') : '';
@endphp

@push('style')
    <style>
        #modalAsesmenPraAnestesi .modal-content {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            background: #f4f6f9;
        }

        #modalAsesmenPraAnestesi .modal-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 16px;
        }

        #modalAsesmenPraAnestesi .modal-header .btn-close {
            margin: 0 !important;
            padding: 0 !important;
            width: 30px;
            height: 30px;
            min-width: 30px;
            border-radius: 7px;
            background-color: rgba(255, 255, 255, 0.16);
            background-size: 11px 11px;
            opacity: 0.9;
            filter: invert(1) grayscale(100%) brightness(200%);
            flex-shrink: 0;
        }

        #modalAsesmenPraAnestesi .modal-header .btn-close:hover {
            opacity: 1;
            background-color: rgba(255, 255, 255, 0.28);
        }

        #modalAsesmenPraAnestesi .apa-section {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 12px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
        }

        #modalAsesmenPraAnestesi .apa-section-hdr {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #1e3a8a;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            padding-bottom: 7px;
            margin-bottom: 10px;
            border-bottom: 1px dashed #cbd5e1;
        }

        #modalAsesmenPraAnestesi .apa-lbl {
            font-size: 11.5px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 3px;
        }

        #modalAsesmenPraAnestesi .apa-check-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #f8fafc;
            font-size: 12px;
            font-weight: 600;
            color: #334155;
            cursor: pointer;
            transition: all 0.15s ease;
            user-select: none;
        }

        #modalAsesmenPraAnestesi .apa-check-pill:hover {
            border-color: #93c5fd;
            background: #eff6ff;
        }

        #modalAsesmenPraAnestesi .apa-check-pill input:checked+span {
            color: #1d4ed8;
        }

        #modalAsesmenPraAnestesi .apa-pasca-btn {
            font-size: 12px;
            font-weight: 600;
            border-radius: 8px !important;
            padding: 6px 14px;
        }

        #modalAsesmenPraAnestesi .apa-picker-box {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 10px;
            margin-top: 8px;
            max-height: 240px;
            overflow-y: auto;
        }

        #modalAsesmenPraAnestesi .select2-container--default .select2-selection--single {
            height: 31px;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            font-size: 12px;
        }

        #modalAsesmenPraAnestesi .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 29px;
            padding-left: 8px;
            color: #212529;
        }

        #modalAsesmenPraAnestesi .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 29px;
        }
    </style>
@endpush

<div class="modal fade" id="modalAsesmenPraAnestesi" tabindex="-1" aria-labelledby="modalAsesmenPraAnestesiLabel"
    aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content shadow-lg">
            {{-- Header Modal --}}
            <div class="modal-header">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <span
                        class="d-inline-flex align-items-center justify-content-center rounded-3 bg-white bg-opacity-10 flex-shrink-0"
                        style="width: 36px; height: 36px; font-size: 18px;">
                        <i class="bi bi-clipboard2-pulse-fill text-info"></i>
                    </span>
                    <div class="min-w-0">
                        <h6 class="modal-title fw-bold mb-0 text-white" id="modalAsesmenPraAnestesiLabel">
                            ASESMEN PRA ANESTESI DAN SEDASI (RM 14c)
                        </h6>
                        <small class="text-white-50 d-block" style="font-size: 11px;">
                            Evaluasi pra-anestesi, riwayat klinis, penunjang lab/radiologi, dan perencanaan anestesi
                        </small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    title="Tutup"></button>
            </div>

            {{-- Body Modal --}}
            <div class="modal-body p-3">
                {{-- Identitas Pasien Ringkas --}}
                <div class="apa-section border-start border-primary border-1 mb-2">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <div class="fw-bold text-dark" style="font-size: 14px;" id="apa_info_nm_pasien">-</div>
                            <div class="text-muted" style="font-size: 11.5px;">
                                No. RM: <strong class="text-primary font-monospace" id="apa_info_no_rm">-</strong>
                                &bull;
                                No. Rawat: <strong class="text-dark font-monospace" id="apa_info_no_rawat">-</strong>
                                &bull;
                                Tgl. Lahir / Umur: <strong class="text-dark" id="apa_info_tgl_lahir">-</strong> &bull;
                                JK: <strong class="text-dark" id="apa_info_jk">-</strong> &bull;
                                Ruang: <span class="badge bg-light text-dark border" id="apa_info_ruang">-</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            <button type="button" class="btn btn-outline-primary btn-sm" style="font-size: 11.5px;"
                                onclick="resetFormAsesmenPraAnestesi(true)">
                                <i class="bi bi-plus-circle me-1"></i>Form Baru
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm d-none" id="btnCetakApaAktif"
                                style="font-size: 11.5px;" onclick="cetakAsesmenPraAnestesiAktif()">
                                <i class="bi bi-printer me-1"></i>Cetak PDF RM 14c
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Daftar Riwayat Asesmen Pasien --}}
                <div class="apa-section d-none" id="wrapRiwayatApa">
                    <div class="apa-section-hdr mb-2">
                        <span><i class="bi bi-clock-history me-1"></i>Riwayat Asesmen Pra Anestesi Pasien Ini</span>
                        <span class="badge bg-primary rounded-pill" id="badgeCountRiwayatApa">0</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover table-bordered align-middle mb-0"
                            style="font-size: 11.5px;">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 130px;">Tanggal &amp; Jam</th>
                                    <th>Dokter Anestesi</th>
                                    <th>Diagnosa / Rencana Tindakan</th>
                                    <th style="width: 75px;">ASA</th>
                                    <th style="width: 115px;">Pasca Anestesi</th>
                                    <th class="text-center" style="width: 130px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tbodyRiwayatApa"></tbody>
                        </table>
                    </div>
                </div>

                <form id="formAsesmenPraAnestesi" autocomplete="off">
                    @csrf
                    <input type="hidden" name="id" id="apa_id">
                    <input type="hidden" name="no_rawat" id="apa_no_rawat">

                    {{-- Meta Asesmen (Tanggal, Jam, Dokter Anestesi) --}}
                    <div class="apa-section">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-3 col-6">
                                <label class="apa-lbl" for="apa_tanggal">Tanggal Asesmen <span
                                        class="text-danger">*</span></label>
                                <input type="date" class="form-control form-control-sm" name="tanggal"
                                    id="apa_tanggal" required>
                            </div>
                            <div class="col-md-2 col-6">
                                <label class="apa-lbl" for="apa_jam">Jam <span class="text-danger">*</span></label>
                                <input type="time" step="1" class="form-control form-control-sm" name="jam"
                                    id="apa_jam" required>
                            </div>
                            <div class="col-md-7 col-12">
                                <label class="apa-lbl" for="apa_kd_dokter_anestesi">Dokter Anestesi <span
                                        class="text-danger">*</span></label>
                                <select class="form-select form-select-sm" name="kd_dokter_anestesi"
                                    id="apa_kd_dokter_anestesi" required>
                                    <option value="">-- Pilih Dokter Anestesi --</option>
                                    @foreach ($apaDokterList as $dok)
                                        <option value="{{ $dok->kd_dokter }}">
                                            {{ $dok->nm_dokter }}{{ $dok->spesialis ? ' (' . $dok->spesialis->nm_sps . ')' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- 1. SUBYEKTIF --}}
                    <div class="apa-section">
                        <div class="apa-section-hdr">
                            <span><i class="bi bi-chat-left-text me-1"></i>1. SUBYEKTIF</span>
                            <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2"
                                style="font-size: 11px;" onclick="togglePickerCpptApa()">
                                <i class="bi bi-download me-1"></i>Tarik dari CPPT (Pilih Opsi)
                            </button>
                        </div>

                        {{-- Panel Picker Tarik Data dari CPPT (Pilih Field & Pilih Baris CPPT) --}}
                        <div id="apaCpptPickerBox" class="apa-picker-box d-none mb-3" style="max-height: 330px;">
                            <div
                                class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2 pb-2 border-bottom">
                                <strong class="small text-primary">
                                    <i class="bi bi-journal-medical me-1"></i>Tarik Data dari CPPT (Pemeriksaan Ranap /
                                    UGD)
                                </strong>
                                <div class="d-flex flex-wrap gap-1">
                                    <button type="button" class="btn btn-primary btn-sm py-0 px-2"
                                        style="font-size: 10.5px;" onclick="tarikCpptByIndexApa(0)">
                                        <i class="bi bi-lightning-charge-fill me-1"></i>Tarik CPPT Terbaru
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2"
                                        style="font-size: 10.5px;"
                                        onclick="$('#apaCpptPickerBox').addClass('d-none')">
                                        Tutup
                                    </button>
                                </div>
                            </div>

                            <div class="mb-2">
                                <div class="small fw-semibold text-secondary mb-1" style="font-size: 11px;">
                                    Pilih data yang ingin ditarik:
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    <label class="apa-check-pill py-1 px-2" style="font-size: 11px;">
                                        <input type="checkbox" class="form-check-input m-0" id="apa_cppt_opt_keluhan"
                                            checked>
                                        <span>Keluhan (Subyektif)</span>
                                    </label>
                                    <label class="apa-check-pill py-1 px-2" style="font-size: 11px;">
                                        <input type="checkbox" class="form-check-input m-0" id="apa_cppt_opt_ttv"
                                            checked>
                                        <span>Tanda Vital (TD, N, RR, t)</span>
                                    </label>
                                    <label class="apa-check-pill py-1 px-2" style="font-size: 11px;">
                                        <input type="checkbox" class="form-check-input m-0" id="apa_cppt_opt_ku">
                                        <span>Keadaan Umum / Kesadaran</span>
                                    </label>
                                    <label class="apa-check-pill py-1 px-2" style="font-size: 11px;">
                                        <input type="checkbox" class="form-check-input m-0" id="apa_cppt_opt_alergi">
                                        <span>Alergi</span>
                                    </label>
                                    <label class="apa-check-pill py-1 px-2" style="font-size: 11px;">
                                        <input type="checkbox" class="form-check-input m-0"
                                            id="apa_cppt_opt_diagnosa">
                                        <span>Diagnosa / Asesmen</span>
                                    </label>
                                </div>
                            </div>

                            <div id="apaCpptPickerList" class="small text-muted">Memuat riwayat CPPT...</div>
                        </div>

                        <div class="mb-3">
                            <label class="apa-lbl" for="apa_keluhan">Keluhan</label>
                            <textarea class="form-control form-control-sm" name="keluhan" id="apa_keluhan" rows="2"
                                placeholder="Tuliskan keluhan utama / keluhan pasien..."></textarea>
                        </div>

                        <div class="fw-bold text-secondary mb-2" style="font-size: 11.5px;">Anamnesis (Default: Tidak)
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-3 col-6">
                                <label class="apa-lbl" for="apa_riwayat_asma">Riwayat Asma</label>
                                <select class="form-select form-select-sm" name="riwayat_asma" id="apa_riwayat_asma">
                                    <option value="Tidak" selected>Tidak</option>
                                    <option value="Ya">Ya</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="apa-lbl" for="apa_alergi">Alergi</label>
                                <select class="form-select form-select-sm" name="alergi" id="apa_alergi">
                                    <option value="Tidak" selected>Tidak</option>
                                    <option value="Ya">Ya</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="apa-lbl" for="apa_dm">DM (Diabetes Melitus)</label>
                                <select class="form-select form-select-sm" name="dm" id="apa_dm">
                                    <option value="Tidak" selected>Tidak</option>
                                    <option value="Ya">Ya</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="apa-lbl" for="apa_hipertensi">Hipertensi</label>
                                <select class="form-select form-select-sm" name="hipertensi" id="apa_hipertensi">
                                    <option value="Tidak" selected>Tidak</option>
                                    <option value="Ya">Ya</option>
                                </select>
                            </div>

                            <div class="col-md-3 col-6">
                                <label class="apa-lbl" for="apa_nyeri_dada_jantung">Nyeri Dada / Peny. Jantung</label>
                                <select class="form-select form-select-sm" name="nyeri_dada_jantung"
                                    id="apa_nyeri_dada_jantung">
                                    <option value="Tidak" selected>Tidak</option>
                                    <option value="Ya">Ya</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="apa-lbl" for="apa_stroke_tia">Stroke / TIA</label>
                                <select class="form-select form-select-sm" name="stroke_tia" id="apa_stroke_tia">
                                    <option value="Tidak" selected>Tidak</option>
                                    <option value="Ya">Ya</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="apa-lbl" for="apa_tbc_ppok">TBC / PPOK</label>
                                <select class="form-select form-select-sm" name="tbc_ppok" id="apa_tbc_ppok">
                                    <option value="Tidak" selected>Tidak</option>
                                    <option value="Ya">Ya</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="apa-lbl" for="apa_merokok">Merokok</label>
                                <select class="form-select form-select-sm" name="merokok" id="apa_merokok"
                                    onchange="toggleMerokokKetApa()">
                                    <option value="Tidak" selected>Tidak</option>
                                    <option value="Ya">Ya</option>
                                </select>
                            </div>

                            <div class="col-md-4 col-12">
                                <label class="apa-lbl" for="apa_merokok_btg_hari">Keterangan Merokok (aktif jika
                                    Ya)</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" class="form-control" name="merokok_btg_hari"
                                        id="apa_merokok_btg_hari" placeholder="Jumlah batang..." disabled>
                                    <span class="input-group-text">btg/hari</span>
                                </div>
                            </div>
                            <div class="col-md-8 col-12">
                                <label class="apa-lbl" for="apa_penyakit_lain">Penyakit Lain</label>
                                <input type="text" class="form-control form-control-sm" name="penyakit_lain"
                                    id="apa_penyakit_lain" placeholder="Tuliskan penyakit penyerta lain jika ada...">
                            </div>
                        </div>

                        <div class="row g-2 pt-2 border-top">
                            <div class="col-md-4 col-12">
                                <label class="apa-lbl" for="apa_riwayat_operasi">Riwayat Operasi</label>
                                <input type="text" class="form-control form-control-sm" name="riwayat_operasi"
                                    id="apa_riwayat_operasi" placeholder="Contoh: SC 2023 / Tidak ada">
                            </div>
                            <div class="col-md-4 col-12">
                                <label class="apa-lbl" for="apa_jenis_anestesi_riwayat">Jenis Anestesi
                                    (Riwayat)</label>
                                <input type="text" class="form-control form-control-sm"
                                    name="jenis_anestesi_riwayat" id="apa_jenis_anestesi_riwayat"
                                    placeholder="Contoh: Spinal / GA / -">
                            </div>
                            <div class="col-md-4 col-12">
                                <label class="apa-lbl" for="apa_komplikasi_riwayat">Komplikasi (Riwayat)</label>
                                <input type="text" class="form-control form-control-sm" name="komplikasi_riwayat"
                                    id="apa_komplikasi_riwayat" placeholder="Contoh: Tidak ada / PONV">
                            </div>
                        </div>
                    </div>

                    {{-- 2. OBYEKTIF --}}
                    <div class="apa-section">
                        <div class="apa-section-hdr">
                            <span><i class="bi bi-heart-pulse me-1"></i>2. OBYEKTIF</span>
                            <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2"
                                style="font-size: 11px;" onclick="togglePickerCpptApa(true)">
                                <i class="bi bi-download me-1"></i>Tarik TTV / Data dari CPPT
                            </button>
                        </div>

                        {{-- Pemeriksaan Fisik --}}
                        <div class="row g-2 mb-2">
                            <div class="col-md-4 col-12">
                                <label class="apa-lbl" for="apa_keadaan_umum">Keadaan Umum</label>
                                <input type="text" class="form-control form-control-sm" name="keadaan_umum"
                                    id="apa_keadaan_umum" placeholder="Contoh: Baik / Cukup / Lemah">
                            </div>
                            <div class="col-md-2 col-6">
                                <label class="apa-lbl" for="apa_td">TD</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" class="form-control" name="td" id="apa_td"
                                        placeholder="120/80">
                                    <span class="input-group-text">mmHg</span>
                                </div>
                            </div>
                            <div class="col-md-2 col-6">
                                <label class="apa-lbl" for="apa_nadi">Nadi (N)</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" class="form-control" name="nadi" id="apa_nadi"
                                        placeholder="80">
                                    <span class="input-group-text">x/mnt</span>
                                </div>
                            </div>
                            <div class="col-md-2 col-6">
                                <label class="apa-lbl" for="apa_rr">RR</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" class="form-control" name="rr" id="apa_rr"
                                        placeholder="20">
                                    <span class="input-group-text">x/mnt</span>
                                </div>
                            </div>
                            <div class="col-md-2 col-6">
                                <label class="apa-lbl" for="apa_suhu">Suhu (t)</label>
                                <div class="input-group input-group-sm">
                                    <input type="text" class="form-control" name="suhu" id="apa_suhu"
                                        placeholder="36.5">
                                    <span class="input-group-text">&deg;C</span>
                                </div>
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-4 col-12">
                                <label class="apa-lbl" for="apa_conjunctiva">Kepala Leher — Conjunctiva</label>
                                <input type="text" class="form-control form-control-sm" name="conjunctiva"
                                    id="apa_conjunctiva" placeholder="Contoh: Anemis (-/-), Ikterik (-/-)">
                            </div>
                            <div class="col-md-2 col-6">
                                <label class="apa-lbl" for="apa_level_mallapati">Level Mallampati</label>
                                <select class="form-select form-select-sm" name="level_mallapati"
                                    id="apa_level_mallapati">
                                    <option value="">- Pilih -</option>
                                    <option value="I">I</option>
                                    <option value="II">II</option>
                                    <option value="III">III</option>
                                    <option value="IV">IV</option>
                                </select>
                            </div>
                            <div class="col-md-2 col-6">
                                <label class="apa-lbl" for="apa_thorax">Thorax</label>
                                <input type="text" class="form-control form-control-sm" name="thorax"
                                    id="apa_thorax" placeholder="Simetris, ves (+/+)">
                            </div>
                            <div class="col-md-2 col-6">
                                <label class="apa-lbl" for="apa_abdomen">Abdomen</label>
                                <input type="text" class="form-control form-control-sm" name="abdomen"
                                    id="apa_abdomen" placeholder="Supel, BU (+)">
                            </div>
                            <div class="col-md-2 col-6">
                                <label class="apa-lbl" for="apa_extremitas">Extremitas</label>
                                <input type="text" class="form-control form-control-sm" name="extremitas"
                                    id="apa_extremitas" placeholder="Akral hangat, edema (-)">
                            </div>
                        </div>

                        {{-- Laboratorium (Tarik hasil lab + keterangan Low/High) --}}
                        <div class="mb-3 pt-2 border-top">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                                <label class="apa-lbl mb-0" for="apa_laboratorium">
                                    Laboratorium <span class="text-muted fw-normal">(ditulis yang tidak normal saja —
                                        termasuk keterangan Low / High)</span>
                                </label>
                                <div class="d-flex flex-wrap gap-1">
                                    <button type="button" class="btn btn-warning btn-sm py-0 px-2 fw-semibold"
                                        style="font-size: 11px;" onclick="tarikLabAbnormalOtomatisApa()"
                                        title="Tarik otomatis hasil lab dengan keterangan Low / High / Kritis">
                                        <i class="bi bi-lightning-charge-fill me-1"></i>Tarik Lab Abnormal (Low/High)
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2"
                                        style="font-size: 11px;" onclick="togglePickerLabApa()"
                                        title="Pilih manual dari seluruh hasil lab pasien">
                                        <i class="bi bi-list-check me-1"></i>Pilih Item Lab
                                    </button>
                                </div>
                            </div>
                            <textarea class="form-control form-control-sm" name="laboratorium" id="apa_laboratorium" rows="5"
                                placeholder="Klik 'Tarik Lab Abnormal (Low/High)' untuk menarik otomatis hasil lab tidak normal"></textarea>

                            {{-- Inline Picker Hasil Lab --}}
                            <div id="apaLabPickerBox" class="apa-picker-box d-none">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                    <strong class="small text-primary"><i class="bi bi-eyedropper me-1"></i>Daftar
                                        Hasil Lab Pasien</strong>
                                    <div class="d-flex gap-1">
                                        <button type="button" class="btn btn-outline-warning btn-sm py-0 px-2"
                                            style="font-size: 10.5px;" onclick="centangLabApa('abnormal')">Centang
                                            Abnormal</button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2"
                                            style="font-size: 10.5px;" onclick="centangLabApa('all')">Semua</button>
                                        <button type="button" class="btn btn-primary btn-sm py-0 px-2"
                                            style="font-size: 10.5px;" onclick="terapkanPilihanLabApa()">
                                            <i class="bi bi-check2-all me-1"></i>Masukkan ke Textarea
                                        </button>
                                    </div>
                                </div>
                                <div id="apaLabPickerList" class="small text-muted">Memuat hasil lab...</div>
                            </div>
                        </div>

                        {{-- EKG, Foto Rontgen (Tarik Bacaan Radiologi), Penunjang Lain --}}
                        <div class="row g-2">
                            <div class="col-md-4 col-12">
                                <label class="apa-lbl" for="apa_ekg">EKG <span class="text-muted fw-normal">(Hasil
                                        Bacaan)</span></label>
                                <textarea class="form-control form-control-sm" name="ekg" id="apa_ekg" rows="5"
                                    placeholder="Tuliskan hasil bacaan EKG..."></textarea>
                            </div>
                            <div class="col-md-4 col-12">
                                <div class="d-flex align-items-center justify-content-between gap-1 mb-1">
                                    <label class="apa-lbl mb-0" for="apa_foto_rontgen">Foto Rontgen <span
                                            class="text-muted fw-normal">(Bacaan Radiologi)</span></label>
                                    <div class="text-info fw-semibold" style="font-size: 10.5px;cursor: pointer;"
                                        onclick="tarikBacaanRadiologiApa()"
                                        title="Tarik bacaan hasil radiologi pasien">
                                        <i class="bi bi-radioactive me-1"></i>Tarik Bacaan
                                    </div>
                                </div>
                                <textarea class="form-control form-control-sm" name="foto_rontgen" id="apa_foto_rontgen" rows="5"
                                    placeholder="Klik 'Tarik Bacaan' untuk menarik hasil bacaan foto rontgen/radiologi..."></textarea>
                            </div>
                            <div class="col-md-4 col-12">
                                <label class="apa-lbl" for="apa_penunjang_lain">Pemeriksaan Penunjang Lain</label>
                                <textarea class="form-control form-control-sm" name="penunjang_lain" id="apa_penunjang_lain" rows="5"
                                    placeholder="USG / CTG / penunjang lainnya..."></textarea>
                            </div>
                        </div>
                    </div>

                    {{-- 3. ASESMENT --}}
                    <div class="apa-section">
                        <div class="apa-section-hdr">
                            <span><i class="bi bi-clipboard2-check me-1"></i>3. ASESMENT</span>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-8 col-12">
                                <label class="apa-lbl" for="apa_diagnosa">Diagnosa</label>
                                <input type="text" class="form-control form-control-sm" name="diagnosa"
                                    id="apa_diagnosa" placeholder="Diagnosa pasien...">
                            </div>
                            <div class="col-md-4 col-12">
                                <label class="apa-lbl" for="apa_asa">Status Fisik ASA</label>
                                <select class="form-select form-select-sm" name="asa" id="apa_asa">
                                    <option value="">- Pilih ASA -</option>
                                    <option value="ASA I">ASA I</option>
                                    <option value="ASA II">ASA II</option>
                                    <option value="ASA III">ASA III</option>
                                    <option value="ASA IV">ASA IV</option>
                                    <option value="ASA V">ASA V</option>
                                    <option value="ASA I E">ASA I E (Emergency)</option>
                                    <option value="ASA II E">ASA II E (Emergency)</option>
                                    <option value="ASA III E">ASA III E (Emergency)</option>
                                    <option value="ASA IV E">ASA IV E (Emergency)</option>
                                    <option value="ASA V E">ASA V E (Emergency)</option>
                                </select>
                            </div>
                            <div class="col-md-6 col-12">
                                <label class="apa-lbl" for="apa_rencana_tindakan">Rencana Tindakan</label>
                                <input type="text" class="form-control form-control-sm" name="rencana_tindakan"
                                    id="apa_rencana_tindakan" placeholder="Contoh: Sectio Caesarea / Laparatomi...">
                            </div>
                            <div class="col-md-6 col-12">
                                <label class="apa-lbl" for="apa_masalah">Masalah</label>
                                <input type="text" class="form-control form-control-sm" name="masalah"
                                    id="apa_masalah" placeholder="Masalah klinis pra-anestesi jika ada...">
                            </div>
                        </div>
                    </div>

                    {{-- 4. PLANNING --}}
                    <div class="apa-section">
                        <div class="apa-section-hdr">
                            <span><i class="bi bi-journal-check me-1"></i>4. PLANNING</span>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-8 col-12">
                                <label class="apa-lbl" for="apa_premedikasi">Premedikasi</label>
                                <input type="text" class="form-control form-control-sm" name="premedikasi"
                                    id="apa_premedikasi"
                                    placeholder="Contoh: Ondansetron 4 mg IV, Ranitidin 50 mg IV...">
                            </div>
                            <div class="col-md-4 col-12">
                                <label class="apa-lbl" for="apa_puasa_jam">Puasa</label>
                                <div class="input-group input-group-sm">
                                    <input type="number" min="0" max="240" step="1"
                                        class="form-control" name="puasa_jam" id="apa_puasa_jam"
                                        placeholder="Contoh: 6">
                                    <span class="input-group-text fw-semibold">Jam</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 5. PERENCANAAN ANESTESI DAN SEDASI --}}
                    <div class="apa-section">
                        <div class="apa-section-hdr">
                            <span><i class="bi bi-sliders me-1"></i>5. PERENCANAAN ANESTESI DAN SEDASI</span>
                        </div>

                        {{-- Teknik Anestesi dan Sedasi --}}
                        <div class="row g-2 mb-3">
                            <div class="col-md-6 col-12">
                                <label class="apa-lbl d-block">Teknik Anestesi &amp; Sedasi — Sedasi</label>
                                <div class="input-group input-group-sm">
                                    <div class="input-group-text">
                                        <input class="form-check-input mt-0" type="checkbox" name="teknik_sedasi"
                                            id="apa_teknik_sedasi" value="1"
                                            onchange="toggleApaInputByCheck('apa_teknik_sedasi', 'apa_teknik_sedasi_ket')">
                                        <label class="ms-1 mb-0 fw-semibold" for="apa_teknik_sedasi">Sedasi</label>
                                    </div>
                                    <input type="text" class="form-control" name="teknik_sedasi_ket"
                                        id="apa_teknik_sedasi_ket" placeholder="Keterangan sedasi..." disabled>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <label class="apa-lbl d-block">Teknik Anestesi &amp; Sedasi — GA</label>
                                <div class="input-group input-group-sm">
                                    <div class="input-group-text">
                                        <input class="form-check-input mt-0" type="checkbox" name="teknik_ga"
                                            id="apa_teknik_ga" value="1"
                                            onchange="toggleApaInputByCheck('apa_teknik_ga', 'apa_teknik_ga_ket')">
                                        <label class="ms-1 mb-0 fw-semibold" for="apa_teknik_ga">GA</label>
                                    </div>
                                    <input type="text" class="form-control" name="teknik_ga_ket"
                                        id="apa_teknik_ga_ket" placeholder="Keterangan GA (ETT / LMA / TIVA)..."
                                        disabled>
                                </div>
                            </div>
                        </div>

                        {{-- Regional & Persediaan Darah --}}
                        <div class="row g-2 mb-3">
                            <div class="col-md-7 col-12">
                                <label class="apa-lbl d-block">Regional</label>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach (['Spinal', 'Epidural', 'Kaudal', 'Blok perifer'] as $regOpt)
                                        <label class="apa-check-pill">
                                            <input type="checkbox" class="form-check-input m-0 apa-regional-cb"
                                                name="regional[]" value="{{ $regOpt }}">
                                            <span>{{ $regOpt }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-md-5 col-12">
                                <label class="apa-lbl" for="apa_persediaan_darah">Persediaan Darah</label>
                                <input type="text" class="form-control form-control-sm" name="persediaan_darah"
                                    id="apa_persediaan_darah" placeholder="Contoh: PRC 2 kolf / Tidak perlu">
                            </div>
                        </div>

                        {{-- Teknis Khusus --}}
                        <div class="mb-3">
                            <label class="apa-lbl d-block">Teknis Khusus</label>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                @foreach (['Hipotensi', 'Ventilasi satu paru', 'TCI'] as $tkOpt)
                                    <label class="apa-check-pill">
                                        <input type="checkbox" class="form-check-input m-0 apa-tk-cb"
                                            name="teknis_khusus[]" value="{{ $tkOpt }}">
                                        <span>{{ $tkOpt }}</span>
                                    </label>
                                @endforeach
                                <div class="input-group input-group-sm" style="max-width: 280px;">
                                    <div class="input-group-text">
                                        <input class="form-check-input mt-0 apa-tk-cb" type="checkbox"
                                            name="teknis_khusus[]" id="apa_tk_lain_cb" value="Lain-lain"
                                            onchange="toggleApaInputByCheck('apa_tk_lain_cb', 'apa_teknis_khusus_lain')">
                                        <label class="ms-1 mb-0 fw-semibold" for="apa_tk_lain_cb">Lain2</label>
                                    </div>
                                    <input type="text" class="form-control" name="teknis_khusus_lain"
                                        id="apa_teknis_khusus_lain" placeholder="Sebutkan..." disabled>
                                </div>
                            </div>
                        </div>

                        {{-- Monitoring --}}
                        <div class="mb-3">
                            <label class="apa-lbl d-block">Monitoring</label>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                @foreach (['SpO2', 'NIBP', 'Temperatur', 'CVP', 'EtCO2', 'BIS'] as $monOpt)
                                    <label class="apa-check-pill">
                                        <input type="checkbox" class="form-check-input m-0 apa-mon-cb"
                                            name="monitoring[]" value="{{ $monOpt }}">
                                        <span>{{ $monOpt }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <div class="row g-2">
                                <div class="col-md-4 col-12">
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-text">
                                            <input class="form-check-input mt-0 apa-mon-cb" type="checkbox"
                                                name="monitoring[]" id="apa_mon_ekg_cb" value="EKG Lead"
                                                onchange="toggleApaInputByCheck('apa_mon_ekg_cb', 'apa_monitoring_ekg_ket')">
                                            <label class="ms-1 mb-0 fw-semibold" for="apa_mon_ekg_cb">EKG Lead</label>
                                        </div>
                                        <input type="text" class="form-control" name="monitoring_ekg_ket"
                                            id="apa_monitoring_ekg_ket" placeholder="Contoh: Lead II / 5 Lead"
                                            disabled>
                                    </div>
                                </div>
                                <div class="col-md-4 col-12">
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-text">
                                            <input class="form-check-input mt-0 apa-mon-cb" type="checkbox"
                                                name="monitoring[]" id="apa_mon_arteri_cb" value="Arteri line"
                                                onchange="toggleApaInputByCheck('apa_mon_arteri_cb', 'apa_monitoring_arteri_ket')">
                                            <label class="ms-1 mb-0 fw-semibold" for="apa_mon_arteri_cb">Arteri
                                                line</label>
                                        </div>
                                        <input type="text" class="form-control" name="monitoring_arteri_ket"
                                            id="apa_monitoring_arteri_ket" placeholder="Lokasi / keterangan..."
                                            disabled>
                                    </div>
                                </div>
                                <div class="col-md-4 col-12">
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-text">
                                            <input class="form-check-input mt-0 apa-mon-cb" type="checkbox"
                                                name="monitoring[]" id="apa_mon_lain_cb" value="Lain-lain"
                                                onchange="toggleApaInputByCheck('apa_mon_lain_cb', 'apa_monitoring_lain_ket')">
                                            <label class="ms-1 mb-0 fw-semibold"
                                                for="apa_mon_lain_cb">Lain-lain</label>
                                        </div>
                                        <input type="text" class="form-control" name="monitoring_lain_ket"
                                            id="apa_monitoring_lain_ket" placeholder="Sebutkan..." disabled>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Perawatan Pasca Anestesi (HCU diganti ICU + PICU + NICU) --}}
                        <div class="pt-2 border-top">
                            <label class="apa-lbl d-block mb-2">Perawatan Pasca Anestesi</label>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ([
        'Rawat Jalan' => 'btn-outline-secondary',
        'Rawat Inap' => 'btn-outline-primary',
        'ICU' => 'btn-outline-danger',
        'PICU' => 'btn-outline-warning',
        'NICU' => 'btn-outline-info',
    ] as $pascaOpt => $btnColor)
                                    @php $optId = 'apa_pasca_' . \Illuminate\Support\Str::slug($pascaOpt, '_'); @endphp
                                    <input type="radio" class="btn-check" name="perawatan_pasca_anestesi"
                                        id="{{ $optId }}" value="{{ $pascaOpt }}" autocomplete="off">
                                    <label class="btn {{ $btnColor }} btn-sm apa-pasca-btn"
                                        for="{{ $optId }}">
                                        {{ $pascaOpt }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Footer Modal --}}
            <div class="modal-footer bg-white justify-content-end align-items-center py-2 px-3">
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Tutup
                    </button>
                    <button type="button" class="btn btn-primary btn-sm px-3 fw-semibold" id="btnSimpanApa"
                        onclick="simpanAsesmenPraAnestesi()">
                        <i class="bi bi-save me-1"></i>Simpan Asesmen
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('script')
    <script>
        let _apaPenunjangCache = {
            no_rawat: '',
            lab: [],
            radiologi: [],
            ttv: null,
            cppt_list: [],
            diagnosa: '',
            rencana_tindakan: ''
        };
        let _apaRiwayatList = [];
        const _apaIsDokterLogin = @json($apaIsDokterLogin);
        const _apaKdDokterLogin = @json($apaKdDokterLogin);
        const _apaNmDokterLogin = @json($apaNmDokterLogin);

        function initSelect2DokterAnestesiApa() {
            const $el = $('#apa_kd_dokter_anestesi');
            if (!$el.length || typeof $.fn.select2 !== 'function') return;
            if ($el.hasClass('select2-hidden-accessible')) {
                $el.select2('destroy');
            }
            $el.select2({
                dropdownParent: $('#modalAsesmenPraAnestesi'),
                width: '100%',
                placeholder: '-- Pilih Dokter Anestesi --',
                allowClear: true
            });
        }

        function setDokterAnestesiApaValue(kdDokter, nmDokter = '') {
            const $el = $('#apa_kd_dokter_anestesi');
            if (!$el.length) return;
            if (kdDokter) {
                if (!$el.find(`option[value="${kdDokter}"]`).length) {
                    const label = nmDokter || kdDokter;
                    $el.append(new Option(label, kdDokter, true, true));
                }
                $el.val(kdDokter).trigger('change');
            } else {
                $el.val('').trigger('change');
            }
        }

        $(document).ready(function() {
            initSelect2DokterAnestesiApa();
        });

        function toggleMerokokKetApa() {
            const isYa = $('#apa_merokok').val() === 'Ya';
            const $input = $('#apa_merokok_btg_hari');
            $input.prop('disabled', !isYa);
            if (isYa) {
                $input.focus();
            } else {
                $input.val('');
            }
        }

        function toggleApaInputByCheck(cbId, inputId) {
            const checked = $('#' + cbId).is(':checked');
            const $input = $('#' + inputId);
            $input.prop('disabled', !checked);
            if (!checked) {
                $input.val('');
            }
        }

        function resetFormAsesmenPraAnestesi(keepNoRawat = true) {
            const noRawat = keepNoRawat ? $('#apa_no_rawat').val() : '';
            $('#formAsesmenPraAnestesi')[0].reset();
            $('#apa_id').val('');
            $('#apa_no_rawat').val(noRawat);

            const now = new Date();
            const yyyy = now.getFullYear();
            const mm = String(now.getMonth() + 1).padStart(2, '0');
            const dd = String(now.getDate()).padStart(2, '0');
            const hh = String(now.getHours()).padStart(2, '0');
            const mi = String(now.getMinutes()).padStart(2, '0');
            const ss = String(now.getSeconds()).padStart(2, '0');

            $('#apa_tanggal').val(`${yyyy}-${mm}-${dd}`);
            $('#apa_jam').val(`${hh}:${mi}:${ss}`);

            // Default semua select anamnesis = Tidak
            $('#apa_riwayat_asma, #apa_alergi, #apa_dm, #apa_hipertensi, #apa_merokok, #apa_nyeri_dada_jantung, #apa_stroke_tia, #apa_tbc_ppok')
                .val('Tidak');
            toggleMerokokKetApa();

            // Reset checkbox & dependent inputs
            $('#formAsesmenPraAnestesi input[type="checkbox"]').prop('checked', false);
            $('#formAsesmenPraAnestesi input[type="radio"]').prop('checked', false);
            ['apa_teknik_sedasi_ket', 'apa_teknik_ga_ket', 'apa_teknis_khusus_lain', 'apa_monitoring_ekg_ket',
                'apa_monitoring_arteri_ket', 'apa_monitoring_lain_ket'
            ]
            .forEach(id => $('#' + id).val('').prop('disabled', true));

            $('#apaLabPickerBox').addClass('d-none');
            $('#apaCpptPickerBox').addClass('d-none');
            $('#btnCetakApaAktif').addClass('d-none');
            $('#btnSimpanApa').html('<i class="bi bi-save me-1"></i>Simpan Asesmen');

            // Auto-select akun dokter jika user yang login adalah dokter
            initSelect2DokterAnestesiApa();
            if (_apaIsDokterLogin && _apaKdDokterLogin) {
                setDokterAnestesiApaValue(_apaKdDokterLogin, _apaNmDokterLogin);
            } else {
                setDokterAnestesiApaValue('');
            }

            // Prefill diagnosa & rencana tindakan dari cache penunjang jika form baru
            if (keepNoRawat && _apaPenunjangCache.no_rawat === noRawat) {
                if (_apaPenunjangCache.diagnosa) $('#apa_diagnosa').val(_apaPenunjangCache.diagnosa);
                if (_apaPenunjangCache.rencana_tindakan) $('#apa_rencana_tindakan').val(_apaPenunjangCache
                    .rencana_tindakan);
            }
        }

        function showModalAsesmenPraAnestesi(no_rawat) {
            if (!no_rawat) return;

            resetFormAsesmenPraAnestesi(false);
            $('#apa_no_rawat').val(no_rawat);
            $('#apa_info_nm_pasien').text('Memuat data pasien...');
            $('#apa_info_no_rm, #apa_info_no_rawat, #apa_info_tgl_lahir, #apa_info_jk, #apa_info_ruang').text('-');
            $('#apa_info_no_rawat').text(no_rawat);
            $('#wrapRiwayatApa').addClass('d-none');
            $('#tbodyRiwayatApa').empty();

            _apaPenunjangCache = {
                no_rawat: '',
                lab: [],
                radiologi: [],
                ttv: null,
                cppt_list: [],
                diagnosa: '',
                rencana_tindakan: ''
            };

            $('#modalAsesmenPraAnestesi').modal('show');

            // 1. Ambil identitas pasien
            if (typeof getRegPeriksa === 'function') {
                getRegPeriksa(no_rawat).done((res) => {
                    const pasien = res?.pasien || {};
                    const tglLahir = pasien.tgl_lahir ? (typeof formatTanggal === 'function' ? formatTanggal(pasien
                        .tgl_lahir) : pasien.tgl_lahir) : '-';
                    const umur = res?.umurdaftar ? `${res.umurdaftar} ${res.sttsumur || 'Th'}` : '';
                    const kamar = (res?.kamar_inap && res.kamar_inap.length) ?
                        (res.kamar_inap[0]?.kamar?.bangsal?.nm_bangsal || res.kamar_inap[0]?.kd_kamar || '-') :
                        (res?.poliklinik?.nm_poli || '-');

                    $('#apa_info_nm_pasien').text(pasien.nm_pasien || '-');
                    $('#apa_info_no_rm').text(res?.no_rkm_medis || pasien.no_rkm_medis || '-');
                    $('#apa_info_no_rawat').text(no_rawat);
                    $('#apa_info_tgl_lahir').text(umur ? `${tglLahir} (${umur})` : tglLahir);
                    $('#apa_info_jk').text(pasien.jk === 'L' ? 'Laki-laki' : (pasien.jk === 'P' ? 'Perempuan' :
                        '-'));
                    $('#apa_info_ruang').text(kamar);
                });
            }

            // 2. Load data penunjang (Lab, Radiologi, TTV, Diagnosa, Rencana Tindakan)
            loadPenunjangApa(no_rawat, () => {
                if (!$('#apa_id').val()) {
                    if (!$('#apa_diagnosa').val() && _apaPenunjangCache.diagnosa) {
                        $('#apa_diagnosa').val(_apaPenunjangCache.diagnosa);
                    }
                    if (!$('#apa_rencana_tindakan').val() && _apaPenunjangCache.rencana_tindakan) {
                        $('#apa_rencana_tindakan').val(_apaPenunjangCache.rencana_tindakan);
                    }
                }
            });

            // 3. Load riwayat asesmen pra anestesi pasien
            loadRiwayatAsesmenPraAnestesi(no_rawat);
        }

        function loadPenunjangApa(no_rawat, callback) {
            $.get("{{ route('asesmen-pra-anestesi.tarik-penunjang') }}", {
                    no_rawat: no_rawat
                })
                .done((res) => {
                    _apaPenunjangCache = {
                        no_rawat: no_rawat,
                        lab: res?.lab || [],
                        radiologi: res?.radiologi || [],
                        ttv: res?.ttv || null,
                        cppt_list: res?.cppt_list || [],
                        diagnosa: res?.diagnosa || '',
                        rencana_tindakan: res?.rencana_tindakan || ''
                    };
                    renderPickerLabApa();
                    renderPickerCpptApa();
                    if (typeof callback === 'function') callback(_apaPenunjangCache);
                });
        }

        function loadRiwayatAsesmenPraAnestesi(no_rawat) {
            $.get("{{ route('asesmen-pra-anestesi.get') }}", {
                    no_rawat: no_rawat
                })
                .done((list) => {
                    _apaRiwayatList = Array.isArray(list) ? list : [];
                    const $tbody = $('#tbodyRiwayatApa');
                    $tbody.empty();

                    if (!_apaRiwayatList.length) {
                        $('#wrapRiwayatApa').addClass('d-none');
                        return;
                    }

                    $('#badgeCountRiwayatApa').text(_apaRiwayatList.length);
                    $('#wrapRiwayatApa').removeClass('d-none');

                    _apaRiwayatList.forEach((item) => {
                        const tgl = typeof formatTanggal === 'function' ? formatTanggal(item.tanggal) : item
                            .tanggal;
                        const dokter = item.dokter_anestesi?.nm_dokter || item.kd_dokter_anestesi || '-';
                        const printUrl = `{{ route('asesmen-pra-anestesi.print') }}?id=${item.id}`;
                        $tbody.append(`
                            <tr>
                                <td><strong>${tgl}</strong><br><small class="text-muted">${item.jam || ''}</small></td>
                                <td>${dokter}</td>
                                <td>
                                    <div class="fw-semibold text-dark">${item.diagnosa || '-'}</div>
                                    <small class="text-muted">${item.rencana_tindakan || '-'}</small>
                                </td>
                                <td><span class="badge bg-info-subtle text-info-emphasis border">${item.asa || '-'}</span></td>
                                <td><span class="badge bg-secondary-subtle text-dark border">${item.perawatan_pasca_anestesi || '-'}</span></td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <button type="button" class="btn btn-outline-primary btn-sm py-0 px-1.5" onclick="editAsesmenPraAnestesi(${item.id})" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <a href="${printUrl}" target="_blank" class="btn btn-outline-secondary btn-sm py-0 px-1.5" title="Cetak PDF RM 14c">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger btn-sm py-0 px-1.5" onclick="hapusAsesmenPraAnestesi(${item.id})" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        `);
                    });
                });
        }

        function editAsesmenPraAnestesi(id) {
            const item = _apaRiwayatList.find(r => Number(r.id) === Number(id));
            if (!item) return;

            resetFormAsesmenPraAnestesi(true);
            $('#apa_id').val(item.id);
            $('#apa_no_rawat').val(item.no_rawat);
            $('#apa_tanggal').val(item.tanggal || '');
            $('#apa_jam').val(item.jam || '');
            setDokterAnestesiApaValue(item.kd_dokter_anestesi || '', item.dokter_anestesi?.nm_dokter || '');

            // Subyektif
            $('#apa_keluhan').val(item.keluhan || '');
            $('#apa_riwayat_asma').val(item.riwayat_asma || 'Tidak');
            $('#apa_alergi').val(item.alergi || 'Tidak');
            $('#apa_dm').val(item.dm || 'Tidak');
            $('#apa_hipertensi').val(item.hipertensi || 'Tidak');
            $('#apa_penyakit_lain').val(item.penyakit_lain || '');
            $('#apa_merokok').val(item.merokok || 'Tidak');
            toggleMerokokKetApa();
            $('#apa_merokok_btg_hari').val(item.merokok_btg_hari || '');
            $('#apa_nyeri_dada_jantung').val(item.nyeri_dada_jantung || 'Tidak');
            $('#apa_stroke_tia').val(item.stroke_tia || 'Tidak');
            $('#apa_tbc_ppok').val(item.tbc_ppok || 'Tidak');
            $('#apa_riwayat_operasi').val(item.riwayat_operasi || '');
            $('#apa_jenis_anestesi_riwayat').val(item.jenis_anestesi_riwayat || '');
            $('#apa_komplikasi_riwayat').val(item.komplikasi_riwayat || '');

            // Obyektif
            $('#apa_keadaan_umum').val(item.keadaan_umum || '');
            $('#apa_td').val(item.td || '');
            $('#apa_nadi').val(item.nadi || '');
            $('#apa_rr').val(item.rr || '');
            $('#apa_suhu').val(item.suhu || '');
            $('#apa_conjunctiva').val(item.conjunctiva || '');
            $('#apa_level_mallapati').val(item.level_mallapati || '');
            $('#apa_thorax').val(item.thorax || '');
            $('#apa_abdomen').val(item.abdomen || '');
            $('#apa_extremitas').val(item.extremitas || '');
            $('#apa_laboratorium').val(item.laboratorium || '');
            $('#apa_ekg').val(item.ekg || '');
            $('#apa_foto_rontgen').val(item.foto_rontgen || '');
            $('#apa_penunjang_lain').val(item.penunjang_lain || '');

            // Asesment & Planning
            $('#apa_diagnosa').val(item.diagnosa || '');
            $('#apa_asa').val(item.asa || '');
            $('#apa_rencana_tindakan').val(item.rencana_tindakan || '');
            $('#apa_masalah').val(item.masalah || '');
            $('#apa_premedikasi').val(item.premedikasi || '');
            $('#apa_puasa_jam').val(item.puasa_jam !== null && item.puasa_jam !== undefined ? item.puasa_jam : '');

            // Perencanaan Anestesi
            $('#apa_teknik_sedasi').prop('checked', !!item.teknik_sedasi);
            toggleApaInputByCheck('apa_teknik_sedasi', 'apa_teknik_sedasi_ket');
            $('#apa_teknik_sedasi_ket').val(item.teknik_sedasi_ket || '');

            $('#apa_teknik_ga').prop('checked', !!item.teknik_ga);
            toggleApaInputByCheck('apa_teknik_ga', 'apa_teknik_ga_ket');
            $('#apa_teknik_ga_ket').val(item.teknik_ga_ket || '');

            const regional = Array.isArray(item.regional) ? item.regional : [];
            $('.apa-regional-cb').each(function() {
                $(this).prop('checked', regional.includes($(this).val()));
            });

            $('#apa_persediaan_darah').val(item.persediaan_darah || '');

            const tk = Array.isArray(item.teknis_khusus) ? item.teknis_khusus : [];
            $('.apa-tk-cb').each(function() {
                $(this).prop('checked', tk.includes($(this).val()));
            });
            toggleApaInputByCheck('apa_tk_lain_cb', 'apa_teknis_khusus_lain');
            $('#apa_teknis_khusus_lain').val(item.teknis_khusus_lain || '');

            const mon = Array.isArray(item.monitoring) ? item.monitoring : [];
            $('.apa-mon-cb').each(function() {
                $(this).prop('checked', mon.includes($(this).val()));
            });
            toggleApaInputByCheck('apa_mon_ekg_cb', 'apa_monitoring_ekg_ket');
            $('#apa_monitoring_ekg_ket').val(item.monitoring_ekg_ket || '');
            toggleApaInputByCheck('apa_mon_arteri_cb', 'apa_monitoring_arteri_ket');
            $('#apa_monitoring_arteri_ket').val(item.monitoring_arteri_ket || '');
            toggleApaInputByCheck('apa_mon_lain_cb', 'apa_monitoring_lain_ket');
            $('#apa_monitoring_lain_ket').val(item.monitoring_lain_ket || '');

            if (item.perawatan_pasca_anestesi) {
                $(`input[name="perawatan_pasca_anestesi"][value="${item.perawatan_pasca_anestesi}"]`).prop('checked', true);
            }

            $('#btnCetakApaAktif').removeClass('d-none');
            $('#btnSimpanApa').html('<i class="bi bi-save me-1"></i>Update Asesmen');
        }

        function escApaHtml(str) {
            return String(str === null || str === undefined ? '' : str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function renderPickerCpptApa() {
            const list = _apaPenunjangCache.cppt_list || [];
            const $box = $('#apaCpptPickerList');
            if (!list.length) {
                $box.html(
                    '<div class="text-muted text-center py-2">Belum ada data CPPT (Pemeriksaan Ranap / UGD) pada kunjungan ini.</div>'
                );
                return;
            }

            let html = '<div class="list-group list-group-flush">';
            list.forEach((row, idx) => {
                const tgl = typeof formatTanggal === 'function' ? formatTanggal(row.tgl) : (row.tgl || '-');
                const badgeSrc = row.sumber === 'CPPT Ranap' ?
                    '<span class="badge bg-primary-subtle text-primary border">CPPT Ranap</span>' :
                    '<span class="badge bg-warning-subtle text-warning-emphasis border">CPPT Ralan/UGD</span>';
                const keluhanPreview = (row.keluhan && row.keluhan !== '-') ? escApaHtml(row.keluhan) :
                    '<span class="text-muted fst-italic">-</span>';
                const ttvText =
                    `TD: ${escApaHtml(row.td || '-')} | N: ${escApaHtml(row.nadi || '-')} | RR: ${escApaHtml(row.rr || '-')} | t: ${escApaHtml(row.suhu || '-')}`;

                html += `
                    <div class="list-group-item py-1.5 px-2 d-flex flex-wrap align-items-start justify-content-between gap-2" style="font-size: 11.5px;">
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex flex-wrap align-items-center gap-1 mb-0.5">
                                ${badgeSrc}
                                <strong>${tgl} ${escApaHtml(row.jam || '')}</strong>
                                <span class="text-muted">&bull; ${escApaHtml(row.petugas || '-')}</span>
                            </div>
                            <div class="text-dark" style="font-size: 11.5px;">
                                <span class="text-muted fw-semibold">Keluhan:</span> ${keluhanPreview}
                            </div>
                            <div class="text-muted" style="font-size: 10.5px;">
                                ${ttvText}
                                ${row.kesadaran && row.kesadaran !== '-' ? ` | Kesadaran: ${escApaHtml(row.kesadaran)}` : ''}
                                ${row.alergi && row.alergi !== '-' ? ` | Alergi: ${escApaHtml(row.alergi)}` : ''}
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm py-0.5 px-2 flex-shrink-0" style="font-size: 11px;"
                            onclick="tarikCpptByIndexApa(${idx})">
                            <i class="bi bi-download me-1"></i>Tarik
                        </button>
                    </div>
                `;
            });
            html += '</div>';
            $box.html(html);
        }

        function togglePickerCpptApa(scrollToBox = false) {
            const $box = $('#apaCpptPickerBox');
            const noRawat = $('#apa_no_rawat').val();

            const openBox = () => {
                $box.removeClass('d-none');
                renderPickerCpptApa();
                if (scrollToBox && $box[0]) {
                    $box[0].scrollIntoView({
                        behavior: 'smooth',
                        block: 'nearest'
                    });
                }
            };

            if ($box.hasClass('d-none') || scrollToBox) {
                if (_apaPenunjangCache.no_rawat !== noRawat) {
                    loadPenunjangApa(noRawat, openBox);
                } else {
                    openBox();
                }
            } else {
                $box.addClass('d-none');
            }
        }

        function tarikCpptByIndexApa(idx) {
            const noRawat = $('#apa_no_rawat').val();
            const execute = (list) => {
                if (!list || !list.length) {
                    Swal.fire('Informasi', 'Belum ada data CPPT pada kunjungan ini.', 'info');
                    return;
                }
                const row = list[idx] || list[0];
                const pullKeluhan = $('#apa_cppt_opt_keluhan').is(':checked');
                const pullTtv = $('#apa_cppt_opt_ttv').is(':checked');
                const pullKu = $('#apa_cppt_opt_ku').is(':checked');
                const pullAlergi = $('#apa_cppt_opt_alergi').is(':checked');
                const pullDiagnosa = $('#apa_cppt_opt_diagnosa').is(':checked');

                if (!pullKeluhan && !pullTtv && !pullKu && !pullAlergi && !pullDiagnosa) {
                    Swal.fire('Peringatan', 'Centang minimal satu opsi data yang ingin ditarik dari CPPT.', 'warning');
                    return;
                }

                const pulled = [];

                if (pullKeluhan && row.keluhan && row.keluhan !== '-') {
                    $('#apa_keluhan').val(row.keluhan);
                    pulled.push('Keluhan');
                }
                if (pullTtv) {
                    if (row.td && row.td !== '-') $('#apa_td').val(row.td);
                    if (row.nadi && row.nadi !== '-') $('#apa_nadi').val(row.nadi);
                    if (row.rr && row.rr !== '-') $('#apa_rr').val(row.rr);
                    if (row.suhu && row.suhu !== '-') $('#apa_suhu').val(row.suhu);
                    pulled.push('TTV');
                }
                if (pullKu && row.kesadaran && row.kesadaran !== '-') {
                    $('#apa_keadaan_umum').val(row.kesadaran);
                    pulled.push('Keadaan Umum');
                }
                if (pullAlergi) {
                    const alergiVal = String(row.alergi || '').trim();
                    const hasAlergi = alergiVal !== '' && alergiVal !== '-' && !/^tidak(\s+ada)?$/i.test(alergiVal);
                    $('#apa_alergi').val(hasAlergi ? 'Ya' : 'Tidak');
                    pulled.push('Alergi');
                }
                if (pullDiagnosa && row.penilaian && row.penilaian !== '-') {
                    $('#apa_diagnosa').val(row.penilaian);
                    pulled.push('Diagnosa');
                }

                $('#apaCpptPickerBox').addClass('d-none');
                Swal.fire({
                    icon: 'success',
                    title: `${pulled.length ? pulled.join(', ') : 'Data'} ditarik dari ${row.sumber}`,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000
                });
            };

            if (_apaPenunjangCache.no_rawat === noRawat) {
                execute(_apaPenunjangCache.cppt_list);
            } else {
                loadPenunjangApa(noRawat, (cache) => execute(cache.cppt_list));
            }
        }

        function tarikTtvTerakhirApa() {
            togglePickerCpptApa(true);
        }

        function formatLabItemLineApa(it) {
            const satuan = it.satuan ? ` ${it.satuan}` : '';
            return `${it.pemeriksaan}: ${it.nilai}${satuan}`;
        }

        function tarikLabAbnormalOtomatisApa() {
            const noRawat = $('#apa_no_rawat').val();
            const execute = (labList) => {
                if (!labList.length) {
                    Swal.fire('Informasi', 'Belum ada hasil pemeriksaan laboratorium untuk pasien ini.', 'info');
                    return;
                }
                const abnormal = labList.filter(i => i.is_abnormal);
                if (!abnormal.length) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Semua Hasil Lab Normal',
                        text: 'Tidak ditemukan nilai Low/High/Kritis. Anda dapat klik "Pilih Item Lab" jika ingin memasukkan hasil lab normal.'
                    });
                    return;
                }
                const teks = abnormal.map(formatLabItemLineApa).join('\n');
                $('#apa_laboratorium').val(teks);
                Swal.fire({
                    icon: 'success',
                    title: `${abnormal.length} hasil lab abnormal ditarik`,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 1800
                });
            };

            if (_apaPenunjangCache.no_rawat === noRawat) {
                execute(_apaPenunjangCache.lab);
            } else {
                loadPenunjangApa(noRawat, (cache) => execute(cache.lab));
            }
        }

        function renderPickerLabApa() {
            const list = _apaPenunjangCache.lab || [];
            const $box = $('#apaLabPickerList');
            if (!list.length) {
                $box.html(
                    '<div class="text-muted text-center py-2">Belum ada hasil laboratorium untuk kunjungan ini.</div>');
                return;
            }

            let html = '<div class="list-group list-group-flush">';
            list.forEach((it, idx) => {
                let badgeClass = 'bg-secondary-subtle text-secondary';
                if (it.status_label.includes('Kritis')) badgeClass = 'bg-danger text-white';
                else if (it.status_label.includes('High')) badgeClass = 'bg-warning text-dark';
                else if (it.status_label.includes('Low')) badgeClass = 'bg-primary text-white';
                else if (it.is_abnormal) badgeClass = 'bg-warning-subtle text-warning-emphasis';

                const satuan = it.satuan ? ` ${it.satuan}` : '';
                html += `
                    <label class="list-group-item list-group-item-action py-1 px-2 d-flex align-items-center justify-content-between gap-2" style="font-size: 11.5px; cursor: pointer;">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                            <input type="checkbox" class="form-check-input m-0 apa-lab-item-cb" data-idx="${idx}" data-abnormal="${it.is_abnormal ? '1' : '0'}" ${it.is_abnormal ? 'checked' : ''}>
                            <span class="text-truncate">
                                <strong>${it.pemeriksaan}</strong>: ${it.nilai}${satuan}
                                <small class="text-muted">(Rujukan: ${it.nilai_rujukan || '-'}${satuan})</small>
                            </span>
                        </div>
                        <span class="badge ${badgeClass} flex-shrink-0">${it.status_label}</span>
                    </label>
                `;
            });
            html += '</div>';
            $box.html(html);
        }

        function togglePickerLabApa() {
            const $box = $('#apaLabPickerBox');
            const noRawat = $('#apa_no_rawat').val();
            if ($box.hasClass('d-none')) {
                $box.removeClass('d-none');
                if (_apaPenunjangCache.no_rawat !== noRawat) {
                    loadPenunjangApa(noRawat);
                } else {
                    renderPickerLabApa();
                }
            } else {
                $box.addClass('d-none');
            }
        }

        function centangLabApa(mode) {
            $('.apa-lab-item-cb').each(function() {
                if (mode === 'all') {
                    $(this).prop('checked', true);
                } else {
                    $(this).prop('checked', $(this).attr('data-abnormal') === '1');
                }
            });
        }

        function terapkanPilihanLabApa() {
            const selected = [];
            $('.apa-lab-item-cb:checked').each(function() {
                const idx = Number($(this).attr('data-idx'));
                const it = _apaPenunjangCache.lab[idx];
                if (it) selected.push(formatLabItemLineApa(it));
            });

            if (!selected.length) {
                Swal.fire('Peringatan', 'Pilih minimal satu item pemeriksaan laboratorium.', 'warning');
                return;
            }
            $('#apa_laboratorium').val(selected.join('\n'));
            $('#apaLabPickerBox').addClass('d-none');
        }

        function tarikBacaanRadiologiApa() {
            const noRawat = $('#apa_no_rawat').val();
            const applyRad = (radList) => {
                if (!radList.length) {
                    Swal.fire('Informasi', 'Belum ada hasil bacaan radiologi/rontgen untuk kunjungan ini.', 'info');
                    return;
                }
                const teks = radList.map((r) => {
                    const tgl = typeof formatTanggal === 'function' ? formatTanggal(r.tgl_periksa) : (r
                        .tgl_periksa || '-');
                    return `[${tgl}] ${r.jenis}:\n${r.hasil || '-'}`;
                }).join('\n\n');

                $('#apa_foto_rontgen').val(teks);
                Swal.fire({
                    icon: 'success',
                    title: `${radList.length} bacaan radiologi ditarik`,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 1800
                });
            };

            if (_apaPenunjangCache.no_rawat === noRawat) {
                applyRad(_apaPenunjangCache.radiologi);
            } else {
                loadPenunjangApa(noRawat, (cache) => applyRad(cache.radiologi));
            }
        }

        function simpanAsesmenPraAnestesi() {
            const noRawat = $('#apa_no_rawat').val();
            const dokter = $('#apa_kd_dokter_anestesi').val();
            if (!noRawat) {
                Swal.fire('Peringatan', 'No. Rawat pasien tidak valid.', 'warning');
                return;
            }
            if (!dokter) {
                Swal.fire('Peringatan', 'Harap pilih Dokter Anestesi terlebih dahulu.', 'warning');
                $('#apa_kd_dokter_anestesi').focus();
                return;
            }

            const formData = $('#formAsesmenPraAnestesi').serialize();
            $.ajax({
                url: "{{ route('asesmen-pra-anestesi.simpan') }}",
                type: 'POST',
                data: formData,
                beforeSend: () => {
                    Swal.fire({
                        title: 'Menyimpan Asesmen...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                },
                success: (res) => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message || 'Data tersimpan.',
                        timer: 1600,
                        showConfirmButton: false
                    });
                    if (res.data?.id) {
                        $('#apa_id').val(res.data.id);
                        $('#btnCetakApaAktif').removeClass('d-none');
                        $('#btnSimpanApa').html('<i class="bi bi-save me-1"></i>Update Asesmen');
                    }
                    loadRiwayatAsesmenPraAnestesi(noRawat);
                },
                error: (xhr) => {
                    const msg = xhr.responseJSON?.message || 'Gagal menyimpan data asesmen pra anestesi.';
                    Swal.fire('Gagal', msg, 'error');
                }
            });
        }

        function hapusAsesmenPraAnestesi(id) {
            const noRawat = $('#apa_no_rawat').val();
            Swal.fire({
                title: 'Hapus Asesmen Ini?',
                text: 'Data asesmen pra anestesi yang dihapus tidak dapat dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (!result.isConfirmed) return;
                $.ajax({
                    url: "{{ route('asesmen-pra-anestesi.hapus') }}",
                    type: 'DELETE',
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: id
                    },
                    success: (res) => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus',
                            text: res.message || 'Data berhasil dihapus.',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        if (Number($('#apa_id').val()) === Number(id)) {
                            resetFormAsesmenPraAnestesi(true);
                        }
                        loadRiwayatAsesmenPraAnestesi(noRawat);
                    },
                    error: (xhr) => {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menghapus data.',
                            'error');
                    }
                });
            });
        }

        function cetakAsesmenPraAnestesiAktif() {
            const id = $('#apa_id').val();
            if (!id) return;
            window.open(`{{ route('asesmen-pra-anestesi.print') }}?id=${id}`, '_blank');
        }
    </script>
@endpush
