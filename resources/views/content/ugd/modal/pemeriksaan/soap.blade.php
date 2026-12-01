<form action="" method="POST" class="" id="formSoapUgd">
    <input type="hidden" name="jam_rawat" id="jam_rawat" value="{{ date('H:i:s') }}">
    <input type="hidden" name="tgl_perawatan" id="tgl_perawatan" value="{{ date('Y-m-d') }}">
    <input type="hidden" name="lingkar_perut" id="lingkar_perut" value="-">
    <input type="hidden" name="spesialis" id="spesialis">

    {{-- Kartu Petugas, Pasien & Alergi (Serupa dengan CPPT Rawat Inap) --}}
    <div class="erm-section-card">
        <div class="erm-section-title">
            <span><i class="bi bi-person-check me-1"></i>Petugas (PPA), Pasien &amp; Alergi</span>
        </div>
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-6 col-xl-4">
                <label for="nm_pasien" class="form-label mb-1 fw-semibold"><i class="bi bi-person-vcard text-secondary me-1"></i>Pasien</label>
                <div class="input-group input-group-sm">
                    <input type="text" class="form-control" id="no_rawat" name="no_rawat" placeholder="" readonly style="max-width: 135px;">
                    <input type="text" class="form-control" id="nm_pasien" name="nm_pasien" placeholder="" readonly>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-4">
                <label for="nama" class="form-label mb-1 fw-semibold"><i class="bi bi-person text-primary me-1"></i>Dilakukan Oleh (PPA)</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                    <input type="text" class="form-control" id="nik" name="nik" placeholder="" readonly style="max-width: 115px;">
                    <input type="text" class="form-control" id="nama" name="nama" placeholder="" autocomplete="off" readonly>
                </div>
            </div>
            <div class="col-12 col-md-12 col-xl-4">
                <label for="alergi" class="form-label mb-1 fw-semibold"><i class="bi bi-exclamation-triangle-fill text-danger me-1"></i>Alergi</label>
                <input type="text" class="form-control form-control-sm" id="alergi" name="alergi"
                    placeholder="Riwayat alergi obat / makanan..."
                    onfocus="removeZero(this)"
                    onblur="cekKosong(this); if (typeof syncModalSoapUgdAlergi === 'function') syncModalSoapUgdAlergi(this.value);"
                    value="-" autocomplete="off">
            </div>
        </div>
    </div>

    {{-- Grid 2 Kolom: Kiri (Subjek, Objek, TTV & EWS) & Kanan (Asesmen, Instruksi, Plan & Resep) --}}
    <div class="row g-3">
        {{-- KOLOM KIRI: Subjek (S), Objek (O) & Tanda-Tanda Vital (TTV) --}}
        <div class="col-12 col-xl-6">
            {{-- Card 1: Subjek (S) & Objek (O) --}}
            <div class="erm-section-card">
                <div class="row g-2">
                    <div class="col-12">
                        <label for="subjek" class="form-label mb-1 fw-semibold">
                            <span class="badge bg-primary me-1">S</span>Subjek (Keluhan Pasien)
                        </label>
                        <textarea class="form-control form-control-sm" name="subjek" id="subjek" cols="30" rows="5"
                            placeholder="Keluhan utama / anamnesis pasien..." onfocus="removeZero(this)" onblur="cekKosong(this)">-</textarea>
                    </div>
                    <div class="col-12">
                        <label for="objek" class="form-label mb-1 fw-semibold">
                            <span class="badge bg-success me-1">O</span>Objek (Pemeriksaan Fisik)
                        </label>
                        <textarea class="form-control form-control-sm" name="objek" id="objek" cols="30" rows="5"
                            placeholder="Hasil pemeriksaan fisik / status lokalis..." onfocus="removeZero(this)" onblur="cekKosong(this)">-</textarea>
                    </div>
                </div>
            </div>

            {{-- Card 2: Tanda-Tanda Vital (TTV) & Antropometri --}}
            <div class="erm-section-card">
                <div class="erm-section-title">
                    <span><i class="bi bi-activity me-1"></i>Tanda-Tanda Vital (TTV) &amp; Antropometri</span>
                </div>
                <div class="row g-2">
                    <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                        <label for="suhu" class="form-label mb-1">Suhu (<sup>o</sup>C)</label>
                        <input type="text" class="form-control form-control-sm" id="suhu"
                            name="suhu" placeholder="" maxlength="5" value="-" onfocus="removeZero(this)"
                            onblur="cekKosong(this)" autocomplete="off">
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                        <label for="tensi" class="form-label mb-1">Tensi (mmHg)</label>
                        <input type="text" class="form-control form-control-sm" id="tensi" name="tensi"
                            placeholder="" maxlength="8" onfocus="removeZero(this)" onblur="cekKosong(this)"
                            value="-" autocomplete="off">
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                        <label for="nadi" class="form-label mb-1">Nadi (/mnt)</label>
                        <input type="text" class="form-control form-control-sm" id="nadi"
                            name="nadi" placeholder="" maxlength="3" onfocus="removeZero(this)"
                            onblur="cekKosong(this)" value="-" autocomplete="off">
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                        <label for="respirasi" class="form-label mb-1">Respirasi (/mnt)</label>
                        <input type="text" class="form-control form-control-sm" id="respirasi"
                            name="respirasi" placeholder="" maxlength="3" onfocus="removeZero(this)"
                            onblur="cekKosong(this)" value="-" autocomplete="off">
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                        <label for="spo2" class="form-label mb-1">SpO2 (%)</label>
                        <input type="text" class="form-control form-control-sm" id="spo2" name="spo2"
                            placeholder="" maxlength="3" onfocus="removeZero(this)" onblur="cekKosong(this)"
                            value="-" autocomplete="off">
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                        <label for="o2" class="form-label mb-1">O2 (Lpm)</label>
                        <input type="text" class="form-control form-control-sm" id="o2" name="o2"
                            placeholder="" maxlength="10" onfocus="removeZero(this)" onblur="cekKosong(this)"
                            value="-" autocomplete="off">
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                        <label for="tinggi" class="form-label mb-1">Tinggi (Cm)</label>
                        <input type="text" class="form-control form-control-sm" id="tinggi"
                            name="tinggi" placeholder="" maxlength="5" onfocus="removeZero(this)"
                            onblur="cekKosong(this)" value="-" autocomplete="off">
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                        <label for="berat" class="form-label mb-1">Berat (Kg)</label>
                        <input type="text" class="form-control form-control-sm" id="berat"
                            name="berat" placeholder="" maxlength="5" onfocus="removeZero(this)"
                            onblur="cekKosong(this)" value="-" autocomplete="off">
                    </div>
                    <div class="col-6 col-sm-4 col-md-3 col-xl-2">
                        <label for="gcs" class="form-label mb-1">GCS (E,V,M)</label>
                        <input type="text" class="form-control form-control-sm" id="gcs" name="gcs"
                            placeholder="" maxlength="10" onfocus="removeZero(this)" onblur="cekKosong(this)"
                            value="-" autocomplete="off">
                    </div>
                    <div class="col-12 col-sm-8 col-md-6 col-xl-4">
                        <label for="kesadaran" class="form-label mb-1">Kesadaran</label>
                        <select class="form-select form-select-sm" name="kesadaran" id="kesadaran">
                            <option value="Compos Mentis">Compos Mentis</option>
                            <option value="Apatis">Apatis</option>
                            <option value="Somnolence">Somnolence</option>
                            <option value="Sopor">Sopor</option>
                            <option value="Coma">Coma</option>
                        </select>
                    </div>
                </div>

                {{-- Parameter Tambahan EWS Maternal (tampil otomatis untuk spesialis S0001 / Obgyn) --}}
                <div class="formEws mt-3 pt-2 border-top">
                    <div class="small fw-semibold text-primary mb-2">
                        <i class="bi bi-activity me-1"></i>Parameter EWS Maternal
                    </div>
                    <div class="row g-2">
                        <div class="col-6 col-sm-4 col-lg-2">
                            <label for="keluaran_urin" class="form-label mb-1">Keluaran Urin</label>
                            <select class="form-select form-select-sm" name="keluaran_urin" id="keluaran_urin">
                                <option value="" style="display:none"></option>
                                <option value="-" selected>-</option>
                                <option value="Y">Y</option>
                                <option value="T">T</option>
                            </select>
                        </div>
                        <div class="col-6 col-sm-4 col-lg-2">
                            <label for="proteinuria" class="form-label mb-1">Proteinuria</label>
                            <select class="form-select form-select-sm" name="proteinuria" id="proteinuria">
                                <option value="" style="display:none"></option>
                                <option value="-" selected>-</option>
                                <option value="++">++</option>
                                <option value="+++">+++</option>
                            </select>
                        </div>
                        <div class="col-6 col-sm-4 col-lg-2">
                            <label for="air_ketuban" class="form-label mb-1">Air Ketuban</label>
                            <select class="form-select form-select-sm" name="air_ketuban" id="air_ketuban">
                                <option value="" style="display:none"></option>
                                <option value="-" selected>-</option>
                                <option value="Jernih">Jernih/Pink</option>
                                <option value="Hijau">Hijau</option>
                            </select>
                        </div>
                        <div class="col-6 col-sm-4 col-lg-2">
                            <label for="skala_nyeri" class="form-label mb-1">Skala Nyeri</label>
                            <select class="form-select form-select-sm" name="skala_nyeri" id="skala_nyeri">
                                <option value="" style="display:none"></option>
                                <option value="-" selected>-</option>
                                <option value="0">0</option>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3">3</option>
                            </select>
                        </div>
                        <div class="col-6 col-sm-4 col-lg-2">
                            <label for="lochia" class="form-label mb-1">Lochia</label>
                            <select class="form-select form-select-sm" name="lochia" id="lochia">
                                <option value="" style="display:none"></option>
                                <option value="-" selected>-</option>
                                <option value="Normal">Normal</option>
                                <option value="Banyak">Banyak</option>
                            </select>
                        </div>
                        <div class="col-6 col-sm-4 col-lg-2">
                            <label for="terlihat_tidak_sehat" class="form-label mb-1">Tidak Sehat</label>
                            <select class="form-select form-select-sm" name="terlihat_tidak_sehat" id="terlihat_tidak_sehat">
                                <option value="" style="display:none"></option>
                                <option value="-" selected>-</option>
                                <option value="Tidak">Tidak</option>
                                <option value="Ya">Ya</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: Asesmen (A), Instruksi (I), Plan (P) & Resep Obat --}}
        <div class="col-12 col-xl-6">
            @php
                $isUserDokter = session()->get('role') === 'dokter' ||
                                !empty(session()->get('pegawai')->dokter) ||
                                session()->get('pegawai')->bidang === 'Spesialis' ||
                                str_contains(session()->get('pegawai')->jbtn ?? '', 'Dokter') ||
                                str_contains(session()->get('pegawai')->jnj_jabatan ?? '', 'Dokter');
            @endphp

            {{-- Card 3: Asesmen (A), Instruksi (I) & Plan (P) --}}
            <div class="erm-section-card">
                <div class="row g-2">
                    <div class="col-12">
                        <label for="asesmen" class="form-label mb-1 fw-semibold">
                            <span class="badge bg-warning text-dark me-1">A</span>Asesmen (Diagnosis / Masalah)
                        </label>
                        <textarea class="form-control form-control-sm" name="asesmen" id="asesmen" rows="4"
                            placeholder="Diagnosis kerja / masalah klinis..." onfocus="removeZero(this)" onblur="cekKosong(this)">-</textarea>
                    </div>

                    <div class="col-12">
                        <label for="instruksi" class="form-label mb-1 fw-semibold">
                            <span class="badge bg-info text-dark me-1">I</span>Instruksi Medis / Tindakan
                        </label>
                        <textarea class="form-control form-control-sm" name="instruksi" id="instruksi" rows="3"
                            placeholder="Instruksi dokter / tindakan segera..." onfocus="removeZero(this)" onblur="cekKosong(this)">-</textarea>
                    </div>

                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-1 mb-1">
                            <label for="plan" class="form-label mb-0 fw-semibold">
                                <span class="badge bg-danger me-1">P</span>Plan (Rencana Penatalaksanaan)
                            </label>
                            @if ($isUserDokter)
                                <span class="text-muted" style="font-size: 10.5px;">
                                    <i class="bi bi-arrow-repeat text-primary me-1"></i>Otomatis tersinkron dari resep di bawah
                                </span>
                            @else
                                <div class="d-flex align-items-center gap-1">
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle" style="font-size: 10px;" title="Akun Petugas/Perawat: Isi Plan dengan rencana asuhan keperawatan / monitoring">
                                        <i class="bi bi-person-heart me-1 text-danger"></i>Plan Keperawatan
                                    </span>
                                    <button type="button" class="btn btn-xs btn-outline-primary py-0 px-2 fw-semibold" onclick="salinResepKePlanUgd()" style="font-size: 10.5px;" title="Salin resep obat dokter DPJP ke kolom Plan ini sebagai catatan kolaborasi">
                                        <i class="bi bi-clipboard-plus me-1"></i>Salin Terapi Dokter
                                    </button>
                                </div>
                            @endif
                        </div>
                        <textarea class="form-control form-control-sm" name="plan" id="plan" rows="4"
                            placeholder="{{ $isUserDokter ? 'Terapi, rencana tindak lanjut, edukasi...' : 'Rencana asuhan keperawatan, monitoring, observasi...' }}" onfocus="removeZero(this)" onblur="cekKosong(this)">-</textarea>
                    </div>
                </div>

                {{-- Tombol Aksi SOAP --}}
                <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center gap-2">
                    <button type="button" class="btn btn-primary btn-sm btn-simpan shadow-sm px-3" onclick="simpanSoapRalan()">
                        <i class="bi bi-save me-1"></i> Simpan SOAP
                    </button>
                    <button type="button" class="btn btn-warning btn-sm shadow-sm" id="btn-reset" style="font-size:12px; display: none">
                        <i class="bi bi-arrow-clockwise me-1"></i> Baru
                    </button>
                    <button type="button" class="btn btn-success btn-sm shadow-sm" onclick="editSoapRalan()" id="btn-ubah" style="font-size:12px; display: none">
                        <i class="bi bi-pencil-square me-1"></i> Ubah
                    </button>
                </div>
            </div>

            {{-- Card 4: Resep Obat Terintegrasi (Non-Racikan, Racikan, Riwayat Resep) --}}
            <div class="erm-section-card">
                <div class="erm-section-title">
                    <span><i class="bi bi-capsule me-1"></i>Resep Obat Terintegrasi (UGD)</span>
                </div>
                @include('content.poliklinik.modal.pemeriksaan.resepRalan')
            </div>
        </div>
    </div>
</form>

<script>
    function salinResepKePlanUgd() {
        const teks = (window.teksResepAktif || '').trim();
        if (!teks || teks === '-') {
            Swal.fire('Info', 'Belum ada resep obat dokter yang tersimpan untuk kunjungan ini.', 'info');
            return;
        }
        const $plan = $('#formSoapUgd').find('textarea[name=plan]');
        const currentVal = $plan.val().trim();
        if (currentVal && currentVal !== '-') {
            $plan.val(currentVal + '\n\n[Terapi Dokter DPJP]:\n' + teks);
        } else {
            $plan.val('[Terapi Dokter DPJP]:\n' + teks);
        }
        if (typeof swalToast === 'function') {
            swalToast('Terapi dokter disalin ke Plan');
        }
    }
</script>
