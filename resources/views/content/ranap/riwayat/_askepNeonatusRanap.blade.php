<div class="card position-relative mt-2" id="riwayatAskepNeonatus" style="display: none;">
    <div class="card-header" data-bs-toggle="collapse" href="#collapseAskepNeonatus" role="button" aria-expanded="false"
        aria-controls="collapseAskepNeonatus">
        <div class="card-text">
            <span>Asesmen Awal Keperawatan Rawat Inap Neonatus</span>
        </div>
    </div>
    <div class="card-body collapse" id="collapseAskepNeonatus">
        <div class="card-text">
            <div class="card mb-2">
                <div class="card-body p-2">
                    <div class="card-text" id="infoAskepNeonatus"></div>
                </div>
            </div>
            <div class="card-text" id="contentAskepNeonatus"></div>
        </div>
    </div>
</div>

@push('script')
    <script>
        function setAskepRanapNeonatus(no_rawat) {
            const card = $('#riwayatAskepNeonatus');
            const infoBox = $('#infoAskepNeonatus');
            const contentBox = $('#contentAskepNeonatus');
            card.hide();
            infoBox.empty();
            contentBox.empty();

            return getAskepRanapNeonatus(no_rawat).done((askep) => {
                if (!askep || typeof askep !== 'object' || Array.isArray(askep) || !askep.no_rawat) {
                    return;
                }
                card.show();
                const reg = askep.reg_periksa || {};
                const pasien = reg.pasien || {};
                const pengkaji1 = askep.pengkaji1 ? askep.pengkaji1.nama : _askepVal(askep.nip1);
                const pengkaji2 = askep.pengkaji2 ? askep.pengkaji2.nama : _askepVal(askep.nip2);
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
                                <tr><th>Cara Masuk</th><td>:</td><td>${_askepVal(askep.cara_masuk)}</td></tr>
                                <tr><th>Tiba di Ruang</th><td>:</td><td>${_askepVal(askep.tiba_diruang_rawat)}</td></tr>
                                <tr><th>Anamnesis</th><td>:</td><td>${_askepVal(askep.informasi)} (${_askepVal(askep.ket_informasi)})</td></tr>
                            </table>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <table class="table table-responsive borderless m-0">
                                <tr><th width="38%">Pengkaji 1</th><td width="2%">:</td><td>${pengkaji1}</td></tr>
                                <tr><th>Pengkaji 2</th><td>:</td><td>${pengkaji2}</td></tr>
                                <tr><th>Alergi</th><td>:</td><td>${_askepVal(askep.riwayat_alergi)}</td></tr>
                            </table>
                        </div>
                    </div>
                `);

                const riwayatCard = `
                    <div class="card mb-2">
                        <div class="card-header">1. Riwayat Kesehatan, Kelahiran &amp; APGAR</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <table class="table table-responsive borderless m-0">
                                        <tr><th width="40%">RPS</th><td>: ${_askepVal(askep.rps)}</td></tr>
                                        <tr><th>RPD</th><td>: ${_askepVal(askep.rpd)}</td></tr>
                                        <tr><th>RPK</th><td>: ${_askepVal(askep.rpk)}</td></tr>
                                        <tr><th>RPO</th><td>: ${_askepVal(askep.rpo)}</td></tr>
                                    </table>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <table class="table table-responsive borderless m-0">
                                        <tr><th width="40%">Anak Ke / Umur Lahir</th><td>: ${_askepVal(askep.anakke)} dari ${_askepVal(askep.darisaudara)} | ${_askepVal(askep.umurkelahiran)}</td></tr>
                                        <tr><th>Cara Lahir</th><td>: ${_askepVal(askep.caralahir)} (${_askepVal(askep.ket_caralahir)})</td></tr>
                                        <tr><th>Kelainan Bawaan</th><td>: ${_askepVal(askep.kelainanbawaan)} (${_askepVal(askep.ket_kelainan_bawaan)})</td></tr>
                                        <tr><th>APGAR (1 / 5 / 10 mnt)</th><td>: ${_askepVal(askep.n1)} / ${_askepVal(askep.n5)} / ${_askepVal(askep.n10)}</td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>`;

                const fisikCard = `
                    <div class="card mb-2">
                        <div class="card-header">2. Pemeriksaan Fisik &amp; Tanda Vital</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <table class="table table-responsive borderless m-0">
                                        <tr><th width="45%">Keadaan / Mental</th><td>: ${_askepVal(askep.pemeriksaan_keadaan_umum)} / ${_askepVal(askep.pemeriksaan_mental)}</td></tr>
                                        <tr><th>TD / Nadi</th><td>: ${_askepVal(askep.pemeriksaan_td)} / ${_askepVal(askep.pemeriksaan_nadi)} x/mnt</td></tr>
                                        <tr><th>RR / Suhu / SpO2</th><td>: ${_askepVal(askep.pemeriksaan_rr)} / ${_askepVal(askep.pemeriksaan_suhu)} &deg;C / ${_askepVal(askep.pemeriksaan_spo2)}%</td></tr>
                                        <tr><th>BB / TB / GCS</th><td>: ${_askepVal(askep.pemeriksaan_bb)} / ${_askepVal(askep.pemeriksaan_tb)} / ${_askepVal(askep.pemeriksaan_gcs)}</td></tr>
                                    </table>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <table class="table table-responsive borderless m-0">
                                        <tr><th width="45%">Respirasi</th><td>: ${_askepVal(askep.pemeriksaan_respirasi_pola_nafas)}, Suara: ${_askepVal(askep.pemeriksaan_respirasi_suara_nafas)}, Retraksi: ${_askepVal(askep.pemeriksaan_respirasi_retraksi)}</td></tr>
                                        <tr><th>Kardiovaskuler</th><td>: Nadi: ${_askepVal(askep.pemeriksaan_kardiovaskuler_denyut_nadi)}, Sirkulasi: ${_askepVal(askep.pemeriksaan_kardiovaskuler_sirkulasi)}</td></tr>
                                        <tr><th>Gastrointestinal</th><td>: Abdomen: ${_askepVal(askep.pemeriksaan_gastrointestinal_abdomen)}, Mulut: ${_askepVal(askep.pemeriksaan_gastrointestinal_mulut)}</td></tr>
                                    </table>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-12">
                                    <table class="table table-responsive borderless m-0">
                                        <tr><th width="45%">Integumen</th><td>: Kulit: ${_askepVal(askep.pemeriksaan_integument_kulit)}, Warna: ${_askepVal(askep.pemeriksaan_integument_warnakulit)}, Turgor: ${_askepVal(askep.pemeriksaan_integument_turgor)}</td></tr>
                                        <tr><th>Nyeri / Gizi</th><td>: Nyeri: ${_askepVal(askep.nyeri)} (${_askepVal(askep.hasilnyeri)}) | Gizi: ${_askepVal(askep.nilai_total_gizi)}</td></tr>
                                        <tr><th>BAK / BAB</th><td>: BAK ${_askepVal(askep.pemeriksaan_eliminasi_bak_frekuensi_jumlah)} (${_askepVal(askep.pemeriksaan_eliminasi_bak_warna)}) | BAB ${_askepVal(askep.pemeriksaan_eliminasi_bab_frekuensi_jumlah)}</td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>`;

                let masalahHtml = '';
                let rencanaHtml = '';
                if (Array.isArray(askep.masalah_keperawatan) && askep.masalah_keperawatan.length) {
                    masalahHtml = '<ol class="mb-0">';
                    rencanaHtml = '<ol class="mb-0">';
                    askep.masalah_keperawatan.forEach((m) => {
                        if (m.master_masalah && m.master_masalah.nama_masalah) {
                            masalahHtml += `<li>${m.master_masalah.nama_masalah}</li>`;
                        }
                        if (Array.isArray(m.rencana_keperawatan)) {
                            m.rencana_keperawatan.forEach((r) => {
                                if (r.master_rencana && r.master_rencana.rencana_keperawatan) {
                                    rencanaHtml += `<li>${r.master_rencana.rencana_keperawatan}</li>`;
                                }
                            });
                        }
                    });
                    masalahHtml += '</ol>';
                    rencanaHtml += '</ol>';
                }

                const masalahCard = `
                    <div class="card mb-1">
                        <div class="card-header">3. Masalah, Rencana &amp; Tindakan Keperawatan</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-4 col-md-4 col-sm-12 mb-2">
                                    <div class="text-muted small mb-1">Masalah Keperawatan</div>
                                    <div class="border rounded p-2">${masalahHtml || '-'}</div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12 mb-2">
                                    <div class="text-muted small mb-1">Rencana Keperawatan</div>
                                    <div class="border rounded p-2">${rencanaHtml || '-'}</div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12 mb-2">
                                    <div class="text-muted small mb-1">Tindakan Keperawatan</div>
                                    <div class="border rounded p-2">${typeof stringPemeriksaan === 'function' ? stringPemeriksaan(_askepVal(askep.rencana)) : _askepVal(askep.rencana)}</div>
                                </div>
                            </div>
                        </div>
                    </div>`;

                contentBox.html(riwayatCard + fisikCard + masalahCard).hide().fadeIn();
            });
        }
    </script>
@endpush
