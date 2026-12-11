<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surgical Safety Checklist - {{ $regPeriksa->no_rawat }}</title>
    <style>
        @page {
            margin: 8mm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9px;
            color: #111;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #222;
            padding: 2px 4px;
            vertical-align: top;
        }

        .hdr-tbl td {
            border: none;
            padding: 2px 4px;
        }

        .title {
            text-align: center;
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 4px;
            letter-spacing: 0.5px;
        }

        .sec-hdr {
            text-align: center;
            font-weight: bold;
            font-size: 10px;
            background: #e9ecef;
        }

        .center {
            text-align: center;
        }

        .sub-tbl th,
        .sub-tbl td {
            font-size: 8px;
            padding: 1.5px 3px;
        }

        .sig-box {
            height: 34px;
        }
    </style>
</head>

<body>
    @php
        $si = $checklist->signIn ?? null;
        $to = $checklist->timeOut ?? null;
        $so = $checklist->signOut ?? null;
        $chk = fn($val, $target) => $val === $target ? '&#10004;' : '';
    @endphp

    <div class="title">SURGICAL SAFETY KRITERIA</div>

    <table class="hdr-tbl" style="margin-bottom: 4px;">
        <tr>
            <td style="width: 34%;">
                <strong>Nama:</strong> {{ $pasien->nm_pasien ?? '-' }} ({{ $pasien->jk ?? '-' }})<br>
                <strong>Tanggal Lahir:</strong> {{ $pasien->tgl_lahir ?? '-' }}
            </td>
            <td style="width: 33%;">
                <strong>No. RM:</strong> {{ $regPeriksa->no_rkm_medis ?? '-' }}<br>
                <strong>Tanggal Operasi:</strong> {{ $checklist->tanggal_operasi ?? '-' }}
            </td>
            <td style="width: 33%;">
                <strong>Ruang:</strong> {{ $checklist->ruang ?? '-' }}<br>
                <strong>Diagnosa:</strong> {{ $checklist->diagnosa ?? '-' }}
            </td>
        </tr>
    </table>

    <table>
        <tr>
            <!-- KOLOM 1: SIGN IN -->
            <td style="width: 33.3%; padding: 0;">
                <table>
                    <tr>
                        <td colspan="3" class="sec-hdr">SIGN IN</td>
                    </tr>
                    <tr>
                        <td colspan="3"><em>Dilakukan sebelum induksi anestesi, dihadiri minimal oleh perawat &amp;
                                ahli anestesi</em></td>
                    </tr>
                    <tr>
                        <th>Indikator</th>
                        <th class="center" style="width: 24px;">Ya</th>
                        <th class="center" style="width: 28px;">Tidak</th>
                    </tr>
                    <tr>
                        <td colspan="3"><strong>1. Pasien telah dikonfirmasi meliputi :</strong></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;a. Identitas dan gelang pasien</td>
                        <td class="center">{!! $chk($si?->konfirmasi_identitas_gelang, 'Ya') !!}</td>
                        <td class="center">{!! $chk($si?->konfirmasi_identitas_gelang, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;b. Lokasi operasi</td>
                        <td class="center">{!! $chk($si?->konfirmasi_lokasi_operasi, 'Ya') !!}</td>
                        <td class="center">{!! $chk($si?->konfirmasi_lokasi_operasi, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;c. Prosedur</td>
                        <td class="center">{!! $chk($si?->konfirmasi_prosedur, 'Ya') !!}</td>
                        <td class="center">{!! $chk($si?->konfirmasi_prosedur, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;d. Persetujuan operasi</td>
                        <td class="center">{!! $chk($si?->konfirmasi_persetujuan_operasi, 'Ya') !!}</td>
                        <td class="center">{!! $chk($si?->konfirmasi_persetujuan_operasi, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td colspan="3"><strong>2. Lokasi operasi</strong></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;a. Sudah diberi tanda</td>
                        <td class="center">{!! $chk($si?->lokasi_operasi_diberi_tanda, 'Ya') !!}</td>
                        <td class="center">{!! $chk($si?->lokasi_operasi_diberi_tanda, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;b. Tidak dapat dilakukan</td>
                        <td class="center">{!! $chk($si?->lokasi_operasi_tidak_dapat_dilakukan, 'Ya') !!}</td>
                        <td class="center">{!! $chk($si?->lokasi_operasi_tidak_dapat_dilakukan, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td>3. Mesin dan obat-obat anestesi sudah dicek lengkap</td>
                        <td class="center">{!! $chk($si?->mesin_obat_anestesi_lengkap, 'Ya') !!}</td>
                        <td class="center">{!! $chk($si?->mesin_obat_anestesi_lengkap, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td>4. Pulse oximeter sudah dicek dan berfungsi baik</td>
                        <td class="center">{!! $chk($si?->pulse_oximeter_berfungsi, 'Ya') !!}</td>
                        <td class="center">{!! $chk($si?->pulse_oximeter_berfungsi, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td>5. Apakah pasien mempunyai riwayat alergi</td>
                        <td class="center">{!! $chk($si?->riwayat_alergi, 'Ya') !!}</td>
                        <td class="center">{!! $chk($si?->riwayat_alergi, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td>6. Kesulitan bernapas/risiko aspirasi : Tersediakan peralatan/bantuan</td>
                        <td class="center">{!! $chk($si?->kesulitan_bernapas_risiko_aspirasi, 'Ya') !!}</td>
                        <td class="center">{!! $chk($si?->kesulitan_bernapas_risiko_aspirasi, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td>7. Risiko kehilangan darah &gt; 500 ml (7 ml/kg BB pada anak)</td>
                        <td class="center">{!! $chk($si?->risiko_kehilangan_darah, 'Ya') !!}</td>
                        <td class="center">{!! $chk($si?->risiko_kehilangan_darah, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td>8. Dua akses intravena/akses sentral dan rencana terapi cairan</td>
                        <td class="center">{!! $chk($si?->dua_akses_intravena, 'Ya') !!}</td>
                        <td class="center">{!! $chk($si?->dua_akses_intravena, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <table class="hdr-tbl">
                                <tr>
                                    <td class="center" style="width: 50%;"><strong>Anestesi</strong>
                                        <div class="sig-box"></div>({{ $si?->nm_anestesi ?: '....................' }})
                                    </td>
                                    <td class="center" style="width: 50%;"><strong>Perawat Sirkuler</strong>
                                        <div class="sig-box"></div>
                                        ({{ $si?->nm_perawat_sirkuler ?: '....................' }})
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>

            <!-- KOLOM 2: TIME OUT -->
            <td style="width: 33.3%; padding: 0;">
                <table>
                    <tr>
                        <td colspan="3" class="sec-hdr">TIME OUT</td>
                    </tr>
                    <tr>
                        <td colspan="3"><em>Dilakukan sebelum insisi, dihadiri minimal oleh perawat, ahli anestesi,
                                operator</em></td>
                    </tr>
                    <tr>
                        <th>Indikator</th>
                        <th class="center" style="width: 24px;">Ya</th>
                        <th class="center" style="width: 28px;">Tidak</th>
                    </tr>
                    <tr>
                        <td>1. Menyebutkan nama dan peran masing2 anggota tim</td>
                        <td class="center">{!! $chk($to?->menyebutkan_nama_peran_tim, 'Ya') !!}</td>
                        <td class="center">{!! $chk($to?->menyebutkan_nama_peran_tim, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td colspan="3"><strong>2. Konfirmasi meliputi :</strong></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;a. Nama pasien</td>
                        <td class="center">{!! $chk($to?->konfirmasi_nama_pasien, 'Ya') !!}</td>
                        <td class="center">{!! $chk($to?->konfirmasi_nama_pasien, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;b. Prosedur</td>
                        <td class="center">{!! $chk($to?->konfirmasi_prosedur, 'Ya') !!}</td>
                        <td class="center">{!! $chk($to?->konfirmasi_prosedur, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;c. Lokasi insisi</td>
                        <td class="center">{!! $chk($to?->konfirmasi_lokasi_insisi, 'Ya') !!}</td>
                        <td class="center">{!! $chk($to?->konfirmasi_lokasi_insisi, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td colspan="3"><strong>3. Profilaksis antibiotik</strong></td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;a. Sudahkah diberikan 30 menit sebelumnya?</td>
                        <td class="center">{!! $chk($to?->profilaksis_antibiotik_30_menit, 'Ya') !!}</td>
                        <td class="center">{!! $chk($to?->profilaksis_antibiotik_30_menit, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td colspan="3">&nbsp;&nbsp;b. Diberikan oleh:
                            {{ $to?->profilaksis_diberikan_oleh ?: '....................' }}</td>
                    </tr>
                    <tr>
                        <td colspan="3"><strong>4. Pencegahan Kejadian Tidak Diharapkan (KTD) — Bidang Bedah</strong>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;a. Adakah kemungkinan timbul kesulitan dalam operasi? Adakah tindakan untuk
                            antisipasi</td>
                        <td class="center">{!! $chk($to?->bedah_kesulitan_antisipasi, 'Ya') !!}</td>
                        <td class="center">{!! $chk($to?->bedah_kesulitan_antisipasi, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td colspan="3">&nbsp;&nbsp;b. Estimasi lama operasi =
                            {{ $to?->bedah_estimasi_lama_jam ?: '......' }} jam</td>
                    </tr>
                    <tr>
                        <td colspan="3">&nbsp;&nbsp;c. Perkiraan kehilangan darah =
                            {{ $to?->bedah_perkiraan_kehilangan_darah_cc ?: '......' }} cc</td>
                    </tr>
                    <tr>
                        <td colspan="3"><strong>Bidang Anestesi</strong></td>
                    </tr>
                    <tr>
                        <td>Adakah masalah khusus pada pasien ini dan langkah antisipasi?</td>
                        <td class="center">{!! $chk($to?->anestesi_masalah_khusus, 'Ya') !!}</td>
                        <td class="center">{!! $chk($to?->anestesi_masalah_khusus, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;a. Sudahkah cek alat steril</td>
                        <td class="center">{!! $chk($to?->anestesi_cek_alat_steril, 'Ya') !!}</td>
                        <td class="center">{!! $chk($to?->anestesi_cek_alat_steril, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td>&nbsp;&nbsp;b. Adakah alat khusus</td>
                        <td class="center">{!! $chk($to?->anestesi_alat_khusus, 'Ya') !!}</td>
                        <td class="center">{!! $chk($to?->anestesi_alat_khusus, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="center">
                            <strong>Perawat Sirkuler</strong>
                            <div class="sig-box"></div>({{ $to?->nm_perawat_sirkuler ?: '....................' }})
                        </td>
                    </tr>
                </table>
            </td>

            <!-- KOLOM 3: SIGN OUT -->
            <td style="width: 33.4%; padding: 0;">
                <table>
                    <tr>
                        <td colspan="3" class="sec-hdr">SIGN OUT</td>
                    </tr>
                    <tr>
                        <td colspan="3"><em>Dilakukan sebelum pasien meninggalkan OK, dihadiri oleh perawat, ahli
                                anestesi, operator</em></td>
                    </tr>
                    <tr>
                        <th>Indikator</th>
                        <th class="center" style="width: 24px;">Ya</th>
                        <th class="center" style="width: 28px;">Tidak</th>
                    </tr>
                    <tr>
                        <td>1. Konfirmasi secara verbal tentang nama prosedur/tindakan:
                            {{ $so?->nama_prosedur_tindakan ?: '-' }}</td>
                        <td class="center">{!! $chk($so?->konfirmasi_nama_prosedur, 'Ya') !!}</td>
                        <td class="center">{!! $chk($so?->konfirmasi_nama_prosedur, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td>2. Jumlah instrumen, kassa, jarum sesuai?</td>
                        <td class="center">{!! $chk($so?->jumlah_instrumen_kassa_jarum_sesuai, 'Ya') !!}</td>
                        <td class="center">{!! $chk($so?->jumlah_instrumen_kassa_jarum_sesuai, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="padding: 2px;">
                            <table class="sub-tbl">
                                <tr>
                                    <th>Item</th>
                                    <th class="center">Pra</th>
                                    <th class="center">Intra</th>
                                    <th class="center">+</th>
                                    <th class="center">Pasca</th>
                                </tr>
                                <tr>
                                    <td>Instrumen</td>
                                    <td class="center">{{ $so?->instrumen_pra }}</td>
                                    <td class="center">{{ $so?->instrumen_intra }}</td>
                                    <td class="center">{{ $so?->instrumen_tambah }}</td>
                                    <td class="center">{{ $so?->instrumen_pasca }}</td>
                                </tr>
                                <tr>
                                    <td>Kassa lipat (kecil)</td>
                                    <td class="center">{{ $so?->kassa_lipat_pra }}</td>
                                    <td class="center">{{ $so?->kassa_lipat_intra }}</td>
                                    <td class="center">{{ $so?->kassa_lipat_tambah }}</td>
                                    <td class="center">{{ $so?->kassa_lipat_pasca }}</td>
                                </tr>
                                <tr>
                                    <td>Kassa usus (darm)</td>
                                    <td class="center">{{ $so?->kassa_usus_pra }}</td>
                                    <td class="center">{{ $so?->kassa_usus_intra }}</td>
                                    <td class="center">{{ $so?->kassa_usus_tambah }}</td>
                                    <td class="center">{{ $so?->kassa_usus_pasca }}</td>
                                </tr>
                                <tr>
                                    <td>Jarum</td>
                                    <td class="center">{{ $so?->jarum_pra }}</td>
                                    <td class="center">{{ $so?->jarum_intra }}</td>
                                    <td class="center">{{ $so?->jarum_tambah }}</td>
                                    <td class="center">{{ $so?->jarum_pasca }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td>3. Spesimen telah diberi label (minimal nama, alamat, No. RM dan asal jaringan spesimen)
                        </td>
                        <td class="center">{!! $chk($so?->spesimen_diberi_label, 'Ya') !!}</td>
                        <td class="center">{!! $chk($so?->spesimen_diberi_label, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td>4. Adakah masalah dengan peralatan selama operasi</td>
                        <td class="center">{!! $chk($so?->masalah_peralatan_operasi, 'Ya') !!}</td>
                        <td class="center">{!! $chk($so?->masalah_peralatan_operasi, 'Tidak') !!}</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="height: 46px;"><strong>5. Pesan khusus untuk perawatan di
                                RR:</strong><br>{{ $so?->pesan_khusus_rr ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td colspan="3">
                            <table class="hdr-tbl">
                                <tr>
                                    <td colspan="3" class="center"><strong>Tanda Tangan</strong></td>
                                </tr>
                                <tr>
                                    <td class="center" style="width: 33%;">Anestesi<div class="sig-box"></div>
                                        ({{ $so?->nm_anestesi ?: '...........' }})</td>
                                    <td class="center" style="width: 34%;">Operator<div class="sig-box"></div>
                                        ({{ $so?->nm_operator ?: '...........' }})</td>
                                    <td class="center" style="width: 33%;">Perawat Sirkuler<div class="sig-box">
                                        </div>({{ $so?->nm_perawat_sirkuler ?: '...........' }})</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
