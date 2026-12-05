<div class="card position-relative mt-2" id="riwayatAskepRanapKandungan" style="display: none;">
    <div class="card-header d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
        href="#collapseAskepRanapKandungan" role="button" aria-expanded="false"
        aria-controls="collapseAskepRanapKandungan">
        <div class="card-text mb-0">
            <span>Asesmen Awal Kebidanan Rawat Inap</span>
        </div>
        <a href="#" target="_blank" id="btnPrintAskepRanapKandungan"
            class="btn btn-outline-secondary btn-sm py-0 px-2" style="font-size:11px"
            onclick="event.stopPropagation()">
            <i class="bi bi-printer"></i> Cetak
        </a>
    </div>
    <div class="card-body collapse" id="collapseAskepRanapKandungan">
        <div class="card-text">
            <div class="card mb-2">
                <div class="card-body p-2">
                    <div class="card-text" id="infoAskepRanapKandungan"></div>
                </div>
            </div>
            <div class="card-text" id="contentAskepRanapKandungan"></div>
        </div>
    </div>
</div>

@push('script')
    <script>
        function setAskepRanapKandungan(no_rawat) {
            const card = $('#riwayatAskepRanapKandungan');
            const infoBox = $('#infoAskepRanapKandungan');
            const contentBox = $('#contentAskepRanapKandungan');
            card.hide();
            infoBox.empty();
            contentBox.empty();

            return getAskepRanapKandungan(no_rawat).done((askep) => {
                if (!askep || typeof askep !== 'object' || Array.isArray(askep) || !askep.no_rawat) {
                    return;
                }
                card.show();
                $('#btnPrintAskepRanapKandungan').attr('href', `/erm/ranap/askep/kandungan/print?no_rawat=${encodeURIComponent(no_rawat)}`);

                const reg = askep.reg_periksa || {};
                const pasien = reg.pasien || {};
                const pengkaji1 = askep.pengkaji1 ? askep.pengkaji1.nama : _askepVal(askep.nip1);
                const pengkaji2 = askep.pengkaji2 ? askep.pengkaji2.nama : _askepVal(askep.nip2);
                const dokter = reg.dokter ? reg.dokter.nm_dokter : _askepVal(askep.kd_dokter);
                const tglLahir = pasien.tgl_lahir ? formatTanggal(pasien.tgl_lahir) : '-';
                const usia = reg.umurdaftar ? `${reg.umurdaftar} ${reg.sttsumur || ''}`.trim() : '-';

                infoBox.html(`
                    <div class="row">
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <table class="table table-responsive borderless m-0">
                                <tr><th width="38%">No. Rawat</th><td width="2%">:</td><td>${_askepVal(askep.no_rawat)}</td></tr>
                                <tr><th>No. RM</th><td>:</td><td>${_askepVal(reg.no_rkm_medis)}</td></tr>
                                <tr><th>Nama / JK</th><td>:</td><td>${_askepVal(pasien.nm_pasien)} (${_askepVal(pasien.jk)})</td></tr>
                                <tr><th>Tgl. Lahir / Usia</th><td>:</td><td>${tglLahir} / ${usia}</td></tr>
                            </table>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <table class="table table-responsive borderless m-0">
                                <tr><th width="38%">Tgl. Asesmen</th><td width="2%">:</td><td>${_askepFmtTglJam(askep.tanggal)}</td></tr>
                                <tr><th>Tiba di Ruang</th><td>:</td><td>${_askepVal(askep.tiba_diruang_rawat)}</td></tr>
                                <tr><th>Cara Masuk</th><td>:</td><td>${_askepVal(askep.cara_masuk)}</td></tr>
                                <tr><th>Anamnesis</th><td>:</td><td>${_askepVal(askep.informasi)}</td></tr>
                            </table>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <table class="table table-responsive borderless m-0">
                                <tr><th width="38%">Dokter DPJP</th><td width="2%">:</td><td>${dokter}</td></tr>
                                <tr><th>Pengkaji 1</th><td>:</td><td>${pengkaji1}</td></tr>
                                <tr><th>Pengkaji 2</th><td>:</td><td>${pengkaji2}</td></tr>
                                <tr><th>Alergi</th><td>:</td><td>${_askepVal(askep.alergi)}</td></tr>
                            </table>
                        </div>
                    </div>
                `);

                const riwayatCard = `
                    <div class="card mb-2">
                        <div class="card-header">1. Keluhan, Riwayat Kesehatan &amp; Obstetri / Ginekologi</div>
                        <div class="card-body">
                            <div class="row mb-2">
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <strong>Keluhan Utama :</strong><br>${typeof stringPemeriksaan === 'function' ? stringPemeriksaan(_askepVal(askep.keluhan)) : _askepVal(askep.keluhan)}
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <strong>Riwayat Penyakit (RP / RPK) :</strong><br>RP: ${_askepVal(askep.rp)} | RPK: ${_askepVal(askep.rpk)} | PSK: ${_askepVal(askep.psk)}
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <p class="text-muted mb-1">Riwayat Kehamilan &amp; Persalinan</p>
                                    <table class="table table-responsive borderless m-0">
                                        <tr><th width="42%">G / P / A / Hidup</th><td>: G${_askepVal(askep.riwayat_persalinan_g)} P${_askepVal(askep.riwayat_persalinan_p)} A${_askepVal(askep.riwayat_persalinan_a)} / Hidup: ${_askepVal(askep.riwayat_persalinan_hidup)}</td></tr>
                                        <tr><th>HPHT / HPL (TP)</th><td>: ${_askepVal(askep.riwayat_hamil_hpht)} / ${_askepVal(askep.riwayat_hamil_tp)}</td></tr>
                                        <tr><th>Usia Kehamilan</th><td>: ${_askepVal(askep.riwayat_hamil_usiahamil)}</td></tr>
                                        <tr><th>ANC / Imunisasi</th><td>: ${_askepVal(askep.riwayat_hamil_anc)} (${_askepVal(askep.riwayat_hamil_ancke)}x ${_askepVal(askep.riwayat_hamil_ket_ancke)}) / ${_askepVal(askep.riwayat_hamil_imunisasi)}</td></tr>
                                        <tr><th>Keluhan Hamil Muda / Tua</th><td>: ${_askepVal(askep.riwayat_hamil_keluhan_hamil_muda)} / ${_askepVal(askep.riwayat_hamil_keluhan_hamil_tua)}</td></tr>
                                        <tr><th>Komplikasi Sebelumnya</th><td>: ${_askepVal(askep.komplikasi_sebelumnya)} (${_askepVal(askep.keterangan_komplikasi_sebelumnya)})</td></tr>
                                    </table>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <p class="text-muted mb-1">Riwayat Menstruasi, KB &amp; Ginekologi</p>
                                    <table class="table table-responsive borderless m-0">
                                        <tr><th width="42%">Menstruasi</th><td>: Menarche ${_askepVal(askep.riwayat_mens_umur)} th, Siklus ${_askepVal(askep.riwayat_mens_siklus)} (${_askepVal(askep.riwayat_mens_ket_siklus)}), Lama ${_askepVal(askep.riwayat_mens_lamanya)} hr, ${_askepVal(askep.riwayat_mens_banyaknya)}</td></tr>
                                        <tr><th>Riwayat KB</th><td>: ${_askepVal(askep.riwayat_kb)} (Lama: ${_askepVal(askep.riwayat_kb_lamanya)}, Komplikasi: ${_askepVal(askep.riwayat_kb_komplikasi)} ${_askepVal(askep.riwayat_kb_ket_komplikasi)})</td></tr>
                                        <tr><th>Riwayat Ginekologi</th><td>: ${_askepVal(askep.riwayat_genekologi)}</td></tr>
                                        <tr><th>Status Perkawinan</th><td>: ${_askepVal(askep.riwayat_perkawinan_status)} (${_askepVal(askep.riwayat_perkawinan_ket_status)})</td></tr>
                                        <tr><th>Kebiasaan</th><td>: Obat: ${_askepVal(askep.riwayat_kebiasaan_obat)}, Merokok: ${_askepVal(askep.riwayat_kebiasaan_merokok)}, Alkohol: ${_askepVal(askep.riwayat_kebiasaan_alkohol)}, Narkoba: ${_askepVal(askep.riwayat_kebiasaan_narkoba)}</td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>`;

                const fisikCard = `
                    <div class="card mb-2">
                        <div class="card-header">2. Tanda Vital, Pemeriksaan Umum &amp; Pemeriksaan Kebidanan</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <p class="text-muted mb-1">Tanda Vital &amp; Antropometri</p>
                                    <table class="table table-responsive borderless m-0">
                                        <tr><th width="45%">Keadaan / Mental</th><td>: ${_askepVal(askep.pemeriksaan_kebidanan_keadaan_umum)} / ${_askepVal(askep.pemeriksaan_kebidanan_mental)}</td></tr>
                                        <tr><th>TD / Nadi</th><td>: ${_askepVal(askep.pemeriksaan_kebidanan_td)} mmHg / ${_askepVal(askep.pemeriksaan_kebidanan_nadi)} x/mnt</td></tr>
                                        <tr><th>RR / Suhu / SpO2</th><td>: ${_askepVal(askep.pemeriksaan_kebidanan_rr)} / ${_askepVal(askep.pemeriksaan_kebidanan_suhu)} &deg;C / ${_askepVal(askep.pemeriksaan_kebidanan_spo2)}%</td></tr>
                                        <tr><th>GCS</th><td>: ${_askepVal(askep.pemeriksaan_kebidanan_gcs)}</td></tr>
                                        <tr><th>BB / TB / LILA</th><td>: ${_askepVal(askep.pemeriksaan_kebidanan_bb)} Kg / ${_askepVal(askep.pemeriksaan_kebidanan_tb)} cm / ${_askepVal(askep.pemeriksaan_kebidanan_lila)} cm</td></tr>
                                    </table>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <p class="text-muted mb-1">Pemeriksaan Kebidanan</p>
                                    <table class="table table-responsive borderless m-0">
                                        <tr><th width="45%">TFU / TBJ</th><td>: ${_askepVal(askep.pemeriksaan_kebidanan_tfu)} cm / ${_askepVal(askep.pemeriksaan_kebidanan_tbj)} gr</td></tr>
                                        <tr><th>Letak / Presentasi</th><td>: ${_askepVal(askep.pemeriksaan_kebidanan_letak)} / ${_askepVal(askep.pemeriksaan_kebidanan_presentasi)} (Penurunan: ${_askepVal(askep.pemeriksaan_kebidanan_penurunan)})</td></tr>
                                        <tr><th>His / Kekuatan</th><td>: ${_askepVal(askep.pemeriksaan_kebidanan_his)} / ${_askepVal(askep.pemeriksaan_kebidanan_kekuatan)} (${_askepVal(askep.pemeriksaan_kebidanan_lamanya)})</td></tr>
                                        <tr><th>DJJ</th><td>: ${_askepVal(askep.pemeriksaan_kebidanan_djj)} (${_askepVal(askep.pemeriksaan_kebidanan_ket_djj)})</td></tr>
                                        <tr><th>VT</th><td>: Portio: ${_askepVal(askep.pemeriksaan_kebidanan_portio)}, Pembukaan: ${_askepVal(askep.pemeriksaan_kebidanan_pembukaan)}, Ketuban: ${_askepVal(askep.pemeriksaan_kebidanan_ketuban)}, Hodge: ${_askepVal(askep.pemeriksaan_kebidanan_hodge)}</td></tr>
                                        <tr><th>CTG / Lakmus / Inspekulo</th><td>: CTG: ${_askepVal(askep.pemeriksaan_kebidanan_ctg)} | Lakmus: ${_askepVal(askep.pemeriksaan_kebidanan_lakmus)} | Inspekulo: ${_askepVal(askep.pemeriksaan_kebidanan_inspekulo)}</td></tr>
                                    </table>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <p class="text-muted mb-1">Pemeriksaan Umum</p>
                                    <table class="table table-responsive borderless m-0">
                                        <tr><th width="42%">Kepala / Muka</th><td>: ${_askepVal(askep.pemeriksaan_umum_kepala)} / ${_askepVal(askep.pemeriksaan_umum_muka)}</td></tr>
                                        <tr><th>Mata / Hidung / Telinga</th><td>: ${_askepVal(askep.pemeriksaan_umum_mata)} / ${_askepVal(askep.pemeriksaan_umum_hidung)} / ${_askepVal(askep.pemeriksaan_umum_telinga)}</td></tr>
                                        <tr><th>Mulut / Leher</th><td>: ${_askepVal(askep.pemeriksaan_umum_mulut)} / ${_askepVal(askep.pemeriksaan_umum_leher)}</td></tr>
                                        <tr><th>Dada / Perut</th><td>: ${_askepVal(askep.pemeriksaan_umum_dada)} / ${_askepVal(askep.pemeriksaan_umum_perut)}</td></tr>
                                        <tr><th>Genitalia / Ekstremitas</th><td>: ${_askepVal(askep.pemeriksaan_umum_genitalia)} / ${_askepVal(askep.pemeriksaan_umum_ekstrimitas)}</td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>`;

                const pengkajianCard = `
                    <div class="card mb-2">
                        <div class="card-header">3. Pengkajian Nyeri, Risiko Jatuh, Gizi &amp; Psikososial</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <table class="table table-responsive borderless m-0">
                                        <tr><th width="42%">Penilaian Nyeri</th><td>: ${_askepVal(askep.penilaian_nyeri)} | Skala: ${_askepVal(askep.penilaian_nyeri_skala)} | Lokasi: ${_askepVal(askep.penilaian_nyeri_lokasi)}</td></tr>
                                        <tr><th>Risiko Jatuh</th><td>: Total Skor ${_askepVal(askep.penilaian_jatuh_totalnilai)}</td></tr>
                                        <tr><th>Skrining Gizi</th><td>: Total Skor ${_askepVal(askep.nilai_total_gizi)} | Dx Khusus: ${_askepVal(askep.skrining_gizi_diagnosa_khusus)}</td></tr>
                                        <tr><th>Pengkajian Fungsi</th><td>: Kemampuan: ${_askepVal(askep.pengkajian_fungsi_kemampuan_aktifitas)}, Aktivitas: ${_askepVal(askep.pengkajian_fungsi_aktivitas)}</td></tr>
                                    </table>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <table class="table table-responsive borderless m-0">
                                        <tr><th width="42%">Kondisi Psikologis</th><td>: ${_askepVal(askep.riwayat_psiko_kondisipsiko)}</td></tr>
                                        <tr><th>Hubungan / Tinggal dgn</th><td>: ${_askepVal(askep.riwayat_psiko_hubungan_pasien)} / ${_askepVal(askep.riwayat_psiko_tinggal_dengan)}</td></tr>
                                        <tr><th>Budaya / Gangguan Jiwa</th><td>: ${_askepVal(askep.riwayat_psiko_budaya)} / ${_askepVal(askep.riwayat_psiko_gangguan_jiwa)}</td></tr>
                                        <tr><th>Edukasi Pada</th><td>: ${_askepVal(askep.riwayat_psiko_edukasi_pada)} (${_askepVal(askep.riwayat_psiko_ket_edukasi_pada)})</td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>`;

                const masalahCard = `
                    <div class="card mb-1">
                        <div class="card-header">4. Masalah &amp; Rencana Kebidanan</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-12 mb-2">
                                    <div class="text-muted small mb-1">Masalah Kebidanan</div>
                                    <div class="border rounded p-2">${typeof stringPemeriksaan === 'function' ? stringPemeriksaan(_askepVal(askep.masalah)) : _askepVal(askep.masalah)}</div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 mb-2">
                                    <div class="text-muted small mb-1">Rencana / Asuhan Kebidanan</div>
                                    <div class="border rounded p-2">${typeof stringPemeriksaan === 'function' ? stringPemeriksaan(_askepVal(askep.rencana)) : _askepVal(askep.rencana)}</div>
                                </div>
                            </div>
                        </div>
                    </div>`;

                contentBox.html(riwayatCard + fisikCard + pengkajianCard + masalahCard).hide().fadeIn();
            });
        }
    </script>
@endpush
