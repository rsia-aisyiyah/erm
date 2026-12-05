<div class="card position-relative mt-2" id="riwayatAskepRalanKandungan" style="display: none;">
    <div class="card-header d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
        href="#collapseAskepRalanKandungan" role="button" aria-expanded="false"
        aria-controls="collapseAskepRalanKandungan">
        <div class="card-text mb-0">
            <span>Asesmen Awal Kebidanan Rawat Jalan</span>
        </div>
        <a href="#" target="_blank" id="btnPrintAskepRalanKandungan"
            class="btn btn-outline-secondary btn-sm py-0 px-2" style="font-size:11px"
            onclick="event.stopPropagation()">
            <i class="bi bi-printer"></i> Cetak
        </a>
    </div>
    <div class="card-body collapse" id="collapseAskepRalanKandungan">
        <div class="card-text">
            <div class="card mb-2">
                <div class="card-body p-2">
                    <div class="card-text" id="infoAskepRalanKandungan"></div>
                </div>
            </div>
            <div class="card-text" id="contentAskepRalanKandungan"></div>
        </div>
    </div>
</div>

@push('script')
    <script>
        function _askepVal(v) {
            return (v !== null && v !== undefined && String(v).trim() !== '') ? String(v) : '-';
        }

        function _askepFmtTglJam(tgl) {
            if (!tgl) return '-';
            const parts = String(tgl).split(' ');
            const d = typeof formatTanggal === 'function' ? formatTanggal(parts[0]) : parts[0];
            return parts[1] ? `${d} ${parts[1]}` : d;
        }

        function setAskepRalanKandungan(no_rawat) {
            const card = $('#riwayatAskepRalanKandungan');
            const infoBox = $('#infoAskepRalanKandungan');
            const contentBox = $('#contentAskepRalanKandungan');
            card.hide();
            infoBox.empty();
            contentBox.empty();

            return getAskepRalanKandungan(no_rawat).done((askep) => {
                if (!askep || typeof askep !== 'object' || Array.isArray(askep) || !askep.no_rawat) {
                    return;
                }
                card.show();
                $('#btnPrintAskepRalanKandungan').attr('href', `/erm/asesmen-keperawatan/kandungan/print?no_rawat=${encodeURIComponent(no_rawat)}`);

                const reg = askep.reg_periksa || {};
                const pasien = reg.pasien || {};
                const petugas = askep.petugas ? askep.petugas.nama : _askepVal(askep.nip);
                const tglLahir = pasien.tgl_lahir ? formatTanggal(pasien.tgl_lahir) : '-';
                const usia = reg.umurdaftar ? `${reg.umurdaftar} ${reg.sttsumur || ''}`.trim() : '-';

                infoBox.html(`
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <table class="table table-responsive borderless m-0">
                                <tr><th width="35%">No. Rawat</th><td width="2%">:</td><td>${_askepVal(askep.no_rawat)}</td></tr>
                                <tr><th>No. Rekam Medis</th><td>:</td><td>${_askepVal(reg.no_rkm_medis)}</td></tr>
                                <tr><th>Nama / JK</th><td>:</td><td>${_askepVal(pasien.nm_pasien)} (${_askepVal(pasien.jk)})</td></tr>
                                <tr><th>Tgl. Lahir / Usia</th><td>:</td><td>${tglLahir} / ${usia}</td></tr>
                            </table>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <table class="table table-responsive borderless m-0">
                                <tr><th width="35%">Tgl. Asesmen</th><td width="2%">:</td><td>${_askepFmtTglJam(askep.tanggal)}</td></tr>
                                <tr><th>Anamnesis</th><td>:</td><td>${_askepVal(askep.informasi)}</td></tr>
                                <tr><th>Petugas / Bidan</th><td>:</td><td>${_askepVal(petugas)}</td></tr>
                            </table>
                        </div>
                    </div>
                `);

                const ttvCard = `
                    <div class="card mb-2">
                        <div class="card-header">1. Keadaan Umum &amp; Tanda Vital</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <table class="table table-responsive borderless m-0">
                                        <tr><th width="45%">TD</th><td>: ${_askepVal(askep.td)} mmHg</td></tr>
                                        <tr><th>Nadi</th><td>: ${_askepVal(askep.nadi)} x/mnt</td></tr>
                                        <tr><th>RR</th><td>: ${_askepVal(askep.rr)} x/mnt</td></tr>
                                    </table>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <table class="table table-responsive borderless m-0">
                                        <tr><th width="45%">Suhu</th><td>: ${_askepVal(askep.suhu)} &deg;C</td></tr>
                                        <tr><th>GCS</th><td>: ${_askepVal(askep.gcs)}</td></tr>
                                        <tr><th>LILA</th><td>: ${_askepVal(askep.lila)} cm</td></tr>
                                    </table>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <table class="table table-responsive borderless m-0">
                                        <tr><th width="45%">BB / TB</th><td>: ${_askepVal(askep.bb)} Kg / ${_askepVal(askep.tb)} cm</td></tr>
                                        <tr><th>BMI</th><td>: ${_askepVal(askep.bmi)}</td></tr>
                                        <tr><th>Skor Gizi</th><td>: ${_askepVal(askep.total_hasil)}</td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>`;

                const kebidananCard = `
                    <div class="card mb-2">
                        <div class="card-header">2. Keluhan Utama, Riwayat Obstetri &amp; Pemeriksaan Kebidanan</div>
                        <div class="card-body">
                            <div class="mb-2"><strong>Keluhan Utama :</strong><br>${typeof stringPemeriksaan === 'function' ? stringPemeriksaan(_askepVal(askep.keluhan_utama)) : _askepVal(askep.keluhan_utama)}</div>
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <p class="text-muted mb-1">Riwayat Haid, Kehamilan &amp; KB</p>
                                    <table class="table table-responsive borderless m-0">
                                        <tr><th width="42%">G / P / A / Hidup</th><td>: G${_askepVal(askep.g)} P${_askepVal(askep.p)} A${_askepVal(askep.a)} / Hidup: ${_askepVal(askep.hidup)}</td></tr>
                                        <tr><th>HPHT / HPL (TP)</th><td>: ${_askepVal(askep.hpht)} / ${_askepVal(askep.tp)}</td></tr>
                                        <tr><th>Usia Kehamilan</th><td>: ${_askepVal(askep.usia_kehamilan)}</td></tr>
                                        <tr><th>Riwayat Haid</th><td>: Menarche ${_askepVal(askep.umur)} th, Siklus ${_askepVal(askep.siklus)} (${_askepVal(askep.ket_siklus)}), Lama ${_askepVal(askep.lama)} hr, ${_askepVal(askep.banyaknya)}</td></tr>
                                        <tr><th>Imunisasi</th><td>: ${_askepVal(askep.imunisasi)} (${_askepVal(askep.ket_imunisasi)})</td></tr>
                                        <tr><th>Riwayat KB</th><td>: ${_askepVal(askep.kb)} (${_askepVal(askep.ket_kb)}), Komplikasi: ${_askepVal(askep.komplikasi)} (${_askepVal(askep.ket_komplikasi)})</td></tr>
                                        <tr><th>Riwayat Ginekologi</th><td>: ${_askepVal(askep.ginekologi)}</td></tr>
                                        <tr><th>Kebiasaan</th><td>: Obat: ${_askepVal(askep.kebiasaan)} (${_askepVal(askep.ket_kebiasaan)}), Merokok: ${_askepVal(askep.kebiasaan1)}, Alkohol: ${_askepVal(askep.kebiasaan2)}, Narkoba: ${_askepVal(askep.kebiasaan3)}</td></tr>
                                    </table>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <p class="text-muted mb-1">Pemeriksaan Kebidanan &amp; Penunjang</p>
                                    <table class="table table-responsive borderless m-0">
                                        <tr><th width="42%">TFU / TBJ</th><td>: ${_askepVal(askep.tfu)} cm / ${_askepVal(askep.tbj)} gr</td></tr>
                                        <tr><th>Letak / Presentasi</th><td>: ${_askepVal(askep.letak)} / ${_askepVal(askep.presentasi)} (Penurunan: ${_askepVal(askep.penurunan)})</td></tr>
                                        <tr><th>His / Kontraksi</th><td>: ${_askepVal(askep.his)}, Kekuatan: ${_askepVal(askep.kekuatan)}, Lamanya: ${_askepVal(askep.lamanya)}</td></tr>
                                        <tr><th>DJJ / BJJ</th><td>: ${_askepVal(askep.bjj)} (${_askepVal(askep.ket_bjj)})</td></tr>
                                        <tr><th>VT (Portio / Serviks)</th><td>: Portio: ${_askepVal(askep.portio)}, Serviks: ${_askepVal(askep.serviks)}, Ketuban: ${_askepVal(askep.ketuban)}, Hodge: ${_askepVal(askep.hodge)}, Panggul: ${_askepVal(askep.panggul)}</td></tr>
                                        <tr><th>Inspekulo</th><td>: ${_askepVal(askep.inspekulo)} (${_askepVal(askep.ket_inspekulo)})</td></tr>
                                        <tr><th>CTG / USG</th><td>: CTG: ${_askepVal(askep.ctg)} (${_askepVal(askep.ket_ctg)}) | USG: ${_askepVal(askep.usg)} (${_askepVal(askep.ket_usg)})</td></tr>
                                        <tr><th>Lab / Lakmus</th><td>: Lab: ${_askepVal(askep.lab)} (${_askepVal(askep.ket_lab)}) | Lakmus: ${_askepVal(askep.lakmus)} (${_askepVal(askep.ket_lakmus)})</td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>`;

                const fungsionalCard = `
                    <div class="card mb-2">
                        <div class="card-header">3. Fungsional, Nyeri, Risiko Jatuh &amp; Psikososial</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <table class="table table-responsive borderless m-0">
                                        <tr><th width="42%">Alat Bantu / Prothesa</th><td>: ${_askepVal(askep.alat_bantu)} (${_askepVal(askep.ket_bantu)}) / ${_askepVal(askep.prothesa)} (${_askepVal(askep.ket_pro)})</td></tr>
                                        <tr><th>ADL</th><td>: ${_askepVal(askep.adl)}</td></tr>
                                        <tr><th>Nyeri</th><td>: ${_askepVal(askep.nyeri)} | Skala: ${_askepVal(askep.skala_nyeri)} | Lokasi: ${_askepVal(askep.lokasi)} | Durasi: ${_askepVal(askep.durasi)}</td></tr>
                                        <tr><th>Risiko Jatuh</th><td>: ${_askepVal(askep.hasil)} (Lapor: ${_askepVal(askep.lapor)} ${_askepVal(askep.ket_lapor)})</td></tr>
                                    </table>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <table class="table table-responsive borderless m-0">
                                        <tr><th width="42%">Status Psikologis</th><td>: ${_askepVal(askep.status_psiko)} (${_askepVal(askep.ket_psiko)})</td></tr>
                                        <tr><th>Hubungan Keluarga</th><td>: ${_askepVal(askep.hub_keluarga)} | Tinggal dgn: ${_askepVal(askep.tinggal_dengan)}</td></tr>
                                        <tr><th>Ekonomi / Budaya</th><td>: ${_askepVal(askep.ekonomi)} / ${_askepVal(askep.budaya)} (${_askepVal(askep.ket_budaya)})</td></tr>
                                        <tr><th>Edukasi</th><td>: ${_askepVal(askep.edukasi)} (${_askepVal(askep.ket_edukasi)})</td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>`;

                const masalahCard = `
                    <div class="card mb-1">
                        <div class="card-header">4. Masalah &amp; Tindakan Kebidanan</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-12 mb-2">
                                    <div class="text-muted small mb-1">Masalah Kebidanan</div>
                                    <div class="border rounded p-2">${typeof stringPemeriksaan === 'function' ? stringPemeriksaan(_askepVal(askep.masalah)) : _askepVal(askep.masalah)}</div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 mb-2">
                                    <div class="text-muted small mb-1">Tindakan / Rencana Kebidanan</div>
                                    <div class="border rounded p-2">${typeof stringPemeriksaan === 'function' ? stringPemeriksaan(_askepVal(askep.tindakan)) : _askepVal(askep.tindakan)}</div>
                                </div>
                            </div>
                        </div>
                    </div>`;

                contentBox.html(ttvCard + kebidananCard + fungsionalCard + masalahCard).hide().fadeIn();
            });
        }
    </script>
@endpush
