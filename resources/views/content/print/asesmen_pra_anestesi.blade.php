<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>RM 14c - Asesmen Pra Anestesi dan Sedasi</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 12mm 12mm 12mm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #111827;
            line-height: 1.35;
            margin: 0;
            padding: 0;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }
        .kop-title {
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 0.3px;
        }
        .kop-sub {
            font-size: 9px;
            color: #374151;
        }
        .main-box {
            border: 1.5px solid #111827;
        }
        .hdr-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 1.5px solid #111827;
        }
        .hdr-table td {
            padding: 5px 8px;
            vertical-align: middle;
        }
        .title-cell {
            width: 32%;
            text-align: center;
            font-size: 12px;
            font-weight: bold;
            border-right: 1.5px solid #111827;
            line-height: 1.25;
        }
        .content-wrap {
            padding: 8px 10px;
        }
        .sec-title {
            font-weight: bold;
            text-decoration: underline;
            font-size: 10.5px;
            margin-top: 7px;
            margin-bottom: 4px;
        }
        .sec-title:first-child {
            margin-top: 0;
        }
        .tbl-grid {
            width: 100%;
            border-collapse: collapse;
        }
        .tbl-grid td {
            padding: 2px 3px;
            vertical-align: top;
        }
        .cb {
            display: inline-block;
            width: 10px;
            height: 10px;
            border: 1px solid #111827;
            text-align: center;
            line-height: 9px;
            font-size: 9px;
            font-weight: bold;
            margin-right: 3px;
            vertical-align: middle;
        }
        .val-box {
            border-bottom: 1px dotted #6b7280;
            padding: 1px 2px;
            min-height: 13px;
        }
        .multiline {
            white-space: pre-wrap;
            border: 1px solid #d1d5db;
            background: #fafafa;
            padding: 4px 6px;
            border-radius: 3px;
            min-height: 20px;
        }
        .ttd-wrap {
            width: 100%;
            margin-top: 14px;
        }
        .footer-bar {
            width: 100%;
            margin-top: 5px;
            font-size: 8.5px;
            color: #374151;
        }
    </style>
</head>
<body>
    @php
        $pasien = $data->regPeriksa->pasien ?? null;
        $nmPasien = $pasien->nm_pasien ?? '-';
        $noRm = $data->regPeriksa->no_rkm_medis ?? ($pasien->no_rkm_medis ?? '-');
        $tglLahir = !empty($pasien->tgl_lahir) ? date('d-m-Y', strtotime($pasien->tgl_lahir)) : '-';
        $tglAsesmen = !empty($data->tanggal) ? date('d-m-Y', strtotime($data->tanggal)) : '-';
        $dokterAnestesi = $data->dokterAnestesi->nm_dokter ?? ($data->kd_dokter_anestesi ?? '-');
        $regional = is_array($data->regional) ? $data->regional : [];
        $teknisKhusus = is_array($data->teknis_khusus) ? $data->teknis_khusus : [];
        $monitoring = is_array($data->monitoring) ? $data->monitoring : [];
        $cb = function ($cond) {
            return '<span class="cb">' . ($cond ? 'V' : '&nbsp;') . '</span>';
        };
    @endphp

    <table class="kop-table">
        <tr>
            <td style="width: 60px; text-align: center;">
                @if (file_exists(public_path('img/logo.png')))
                    <img src="{{ public_path('img/logo.png') }}" style="width: 48px; height: 48px;" alt="Logo">
                @endif
            </td>
            <td style="text-align: center;">
                <div class="kop-title">RUMAH SAKIT IBU DAN ANAK AISYIYAH PEKAJANGAN</div>
                <div class="kop-sub">Alamat : Jl. Raya Pekajangan No. 610 Pekajangan, Pekalongan, 51172</div>
                <div class="kop-sub">Telp. (0285) 785909 Email : pekajangan@rsiaaisyiyah.com</div>
            </td>
            <td style="width: 60px;"></td>
        </tr>
    </table>

    <div class="main-box">
        <table class="hdr-table">
            <tr>
                <td class="title-cell" rowspan="2">
                    ASESMEN PRA<br>ANESTESI<br>DAN SEDASI
                </td>
                <td style="width: 44%; border-right: 1px solid #111827; border-bottom: 1px solid #111827;">
                    Nama : <strong>{{ $nmPasien }}</strong>
                </td>
                <td style="width: 24%; border-bottom: 1px solid #111827;">
                    No. RM : <strong>{{ $noRm }}</strong>
                </td>
            </tr>
            <tr>
                <td style="border-right: 1px solid #111827;">
                    Tgl. Lahir : <strong>{{ $tglLahir }}</strong>
                </td>
                <td>
                    No. Rawat : {{ $data->no_rawat }}
                </td>
            </tr>
        </table>

        <div class="content-wrap">
            {{-- SUBYEKTIF --}}
            <div class="sec-title">SUBYEKTIF:</div>
            <table class="tbl-grid" style="margin-bottom: 5px;">
                <tr>
                    <td style="width: 15%; font-weight: bold;">Keluhan</td>
                    <td style="width: 2%;">:</td>
                    <td><div class="multiline">{{ $data->keluhan ?: '-' }}</div></td>
                </tr>
            </table>

            <div style="font-weight: bold; margin-bottom: 2px;">Anamnesis :</div>
            <table class="tbl-grid" style="margin-bottom: 4px;">
                <tr>
                    <td style="width: 18%;">• Riwayat Asma</td>
                    <td style="width: 30%;">: {!! $cb($data->riwayat_asma === 'Ya') !!} Ya &nbsp;&nbsp; {!! $cb($data->riwayat_asma !== 'Ya') !!} Tidak</td>
                    <td style="width: 24%;">* Merokok</td>
                    <td style="width: 28%;">: {!! $cb($data->merokok === 'Ya') !!} Ya ({{ $data->merokok === 'Ya' ? ($data->merokok_btg_hari ?: '-') : '-' }} btg/hr) &nbsp; {!! $cb($data->merokok !== 'Ya') !!} Tidak</td>
                </tr>
                <tr>
                    <td>• Alergi</td>
                    <td>: {!! $cb($data->alergi === 'Ya') !!} Ya &nbsp;&nbsp; {!! $cb($data->alergi !== 'Ya') !!} Tidak</td>
                    <td>* Nyeri dada / Peny. Jantung</td>
                    <td>: {!! $cb($data->nyeri_dada_jantung === 'Ya') !!} Ya &nbsp;&nbsp; {!! $cb($data->nyeri_dada_jantung !== 'Ya') !!} Tidak</td>
                </tr>
                <tr>
                    <td>• DM</td>
                    <td>: {!! $cb($data->dm === 'Ya') !!} Ya &nbsp;&nbsp; {!! $cb($data->dm !== 'Ya') !!} Tidak</td>
                    <td>* Stroke / TIA</td>
                    <td>: {!! $cb($data->stroke_tia === 'Ya') !!} Ya &nbsp;&nbsp; {!! $cb($data->stroke_tia !== 'Ya') !!} Tidak</td>
                </tr>
                <tr>
                    <td>• Hipertensi</td>
                    <td>: {!! $cb($data->hipertensi === 'Ya') !!} Ya &nbsp;&nbsp; {!! $cb($data->hipertensi !== 'Ya') !!} Tidak</td>
                    <td>* Tbc / PPOK</td>
                    <td>: {!! $cb($data->tbc_ppok === 'Ya') !!} Ya &nbsp;&nbsp; {!! $cb($data->tbc_ppok !== 'Ya') !!} Tidak</td>
                </tr>
                <tr>
                    <td>• Penyakit lain</td>
                    <td colspan="3">: {{ $data->penyakit_lain ?: '-' }}</td>
                </tr>
                <tr>
                    <td>Riwayat Operasi</td>
                    <td>: {{ $data->riwayat_operasi ?: '-' }}</td>
                    <td>Jenis Anestesi</td>
                    <td>: {{ $data->jenis_anestesi_riwayat ?: '-' }}</td>
                </tr>
                <tr>
                    <td>Komplikasi</td>
                    <td colspan="3">: {{ $data->komplikasi_riwayat ?: '-' }}</td>
                </tr>
            </table>

            {{-- OBYEKTIF --}}
            <div class="sec-title">OBYEKTIF :</div>
            <table class="tbl-grid" style="margin-bottom: 4px;">
                <tr>
                    <td style="width: 22%;"><strong>Pemeriksaan Fisik</strong> — Keadaan umum</td>
                    <td style="width: 2%;">:</td>
                    <td colspan="3">{{ $data->keadaan_umum ?: '-' }}</td>
                </tr>
                <tr>
                    <td>Tanda vital</td>
                    <td>:</td>
                    <td colspan="3">
                        TD: <strong>{{ $data->td ?: '-' }}</strong> mmHg &nbsp;|&nbsp;
                        N: <strong>{{ $data->nadi ?: '-' }}</strong> x/mnt &nbsp;|&nbsp;
                        RR: <strong>{{ $data->rr ?: '-' }}</strong> x/mnt &nbsp;|&nbsp;
                        t: <strong>{{ $data->suhu ?: '-' }}</strong> °C
                    </td>
                </tr>
                <tr>
                    <td>Kepala leher — Conjunctiva</td>
                    <td>:</td>
                    <td style="width: 34%;">{{ $data->conjunctiva ?: '-' }}</td>
                    <td style="width: 17%;">Level Mallampati</td>
                    <td>: <strong>{{ $data->level_mallapati ?: '-' }}</strong></td>
                </tr>
                <tr>
                    <td>Thorax / Abdomen / Extremitas</td>
                    <td>:</td>
                    <td colspan="3">
                        <strong>Thorax:</strong> {{ $data->thorax ?: '-' }} &nbsp;|&nbsp;
                        <strong>Abdomen:</strong> {{ $data->abdomen ?: '-' }} &nbsp;|&nbsp;
                        <strong>Extremitas:</strong> {{ $data->extremitas ?: '-' }}
                    </td>
                </tr>
                <tr>
                    <td><strong>Laboratorium</strong> <br><span style="font-size:8.5px;">(yang tidak normal)</span></td>
                    <td>:</td>
                    <td colspan="3"><div class="multiline">{{ $data->laboratorium ?: '-' }}</div></td>
                </tr>
                <tr>
                    <td>EKG (Bacaan)</td>
                    <td>:</td>
                    <td colspan="3"><div class="multiline">{{ $data->ekg ?: '-' }}</div></td>
                </tr>
                <tr>
                    <td>Foto Rontgen (Bacaan)</td>
                    <td>:</td>
                    <td colspan="3"><div class="multiline">{{ $data->foto_rontgen ?: '-' }}</div></td>
                </tr>
                <tr>
                    <td>Pemeriksaan penunjang lain</td>
                    <td>:</td>
                    <td colspan="3">{{ $data->penunjang_lain ?: '-' }}</td>
                </tr>
            </table>

            {{-- ASESMENT --}}
            <div class="sec-title">ASESMENT</div>
            <table class="tbl-grid" style="margin-bottom: 4px;">
                <tr>
                    <td style="width: 20%;">• Diagnosa</td>
                    <td style="width: 55%;">: <strong>{{ $data->diagnosa ?: '-' }}</strong></td>
                    <td style="width: 8%;">ASA</td>
                    <td style="width: 17%;">: <strong>{{ $data->asa ?: '-' }}</strong></td>
                </tr>
                <tr>
                    <td>• Rencana tindakan</td>
                    <td colspan="3">: {{ $data->rencana_tindakan ?: '-' }}</td>
                </tr>
                <tr>
                    <td>• Masalah</td>
                    <td colspan="3">: {{ $data->masalah ?: '-' }}</td>
                </tr>
            </table>

            {{-- PLANNING --}}
            <div class="sec-title">PLANNING</div>
            <table class="tbl-grid" style="margin-bottom: 4px;">
                <tr>
                    <td style="width: 16%;">Premedikasi</td>
                    <td style="width: 58%;">: {{ $data->premedikasi ?: '-' }}</td>
                    <td style="width: 10%;">Puasa</td>
                    <td style="width: 16%;">: <strong>{{ $data->puasa_jam !== null ? $data->puasa_jam : '-' }}</strong> Jam</td>
                </tr>
            </table>

            {{-- PERENCANAAN ANESTESI DAN SEDASI --}}
            <div class="sec-title">PERENCANAAN ANESTESI DAN SEDASI</div>
            <table class="tbl-grid">
                <tr>
                    <td style="width: 24%;">Teknik anestesi &amp; sedasi</td>
                    <td>
                        : {!! $cb($data->teknik_sedasi) !!} Sedasi {{ $data->teknik_sedasi && $data->teknik_sedasi_ket ? '(' . $data->teknik_sedasi_ket . ')' : '' }}
                        &nbsp;&nbsp;&nbsp;
                        {!! $cb($data->teknik_ga) !!} GA {{ $data->teknik_ga && $data->teknik_ga_ket ? '(' . $data->teknik_ga_ket . ')' : '' }}
                    </td>
                </tr>
                <tr>
                    <td>Regional</td>
                    <td>
                        : {!! $cb(in_array('Spinal', $regional)) !!} Spinal &nbsp;&nbsp;
                        {!! $cb(in_array('Epidural', $regional)) !!} Epidural &nbsp;&nbsp;
                        {!! $cb(in_array('Kaudal', $regional)) !!} Kaudal &nbsp;&nbsp;
                        {!! $cb(in_array('Blok perifer', $regional)) !!} Blok perifer
                    </td>
                </tr>
                <tr>
                    <td>Persediaan Darah</td>
                    <td>: {{ $data->persediaan_darah ?: '-' }}</td>
                </tr>
                <tr>
                    <td>Teknis Khusus</td>
                    <td>
                        : {!! $cb(in_array('Hipotensi', $teknisKhusus)) !!} Hipotensi &nbsp;&nbsp;
                        {!! $cb(in_array('Ventilasi satu paru', $teknisKhusus)) !!} Ventilasi satu paru &nbsp;&nbsp;
                        {!! $cb(in_array('TCI', $teknisKhusus)) !!} TCI &nbsp;&nbsp;
                        {!! $cb(in_array('Lain-lain', $teknisKhusus)) !!} Lain2 {{ in_array('Lain-lain', $teknisKhusus) && $data->teknis_khusus_lain ? ': ' . $data->teknis_khusus_lain : '' }}
                    </td>
                </tr>
                <tr>
                    <td>Monitoring</td>
                    <td>
                        : {!! $cb(in_array('EKG Lead', $monitoring)) !!} EKG Lead {{ in_array('EKG Lead', $monitoring) && $data->monitoring_ekg_ket ? '(' . $data->monitoring_ekg_ket . ')' : '' }} &nbsp;
                        {!! $cb(in_array('SpO2', $monitoring)) !!} SpO2 &nbsp;
                        {!! $cb(in_array('NIBP', $monitoring)) !!} NIBP &nbsp;
                        {!! $cb(in_array('Temperatur', $monitoring)) !!} Temperatur<br>
                        &nbsp; {!! $cb(in_array('Arteri line', $monitoring)) !!} Arteri line {{ in_array('Arteri line', $monitoring) && $data->monitoring_arteri_ket ? '(' . $data->monitoring_arteri_ket . ')' : '' }} &nbsp;
                        {!! $cb(in_array('CVP', $monitoring)) !!} CVP &nbsp;
                        {!! $cb(in_array('EtCO2', $monitoring)) !!} EtCO2 &nbsp;
                        {!! $cb(in_array('BIS', $monitoring)) !!} BIS &nbsp;
                        {!! $cb(in_array('Lain-lain', $monitoring)) !!} Lain-lain {{ in_array('Lain-lain', $monitoring) && $data->monitoring_lain_ket ? '(' . $data->monitoring_lain_ket . ')' : '' }}
                    </td>
                </tr>
                <tr>
                    <td>Perawatan pasca anestesi</td>
                    <td>
                        : {!! $cb($data->perawatan_pasca_anestesi === 'Rawat Jalan') !!} Rawat Jalan &nbsp;&nbsp;
                        {!! $cb($data->perawatan_pasca_anestesi === 'Rawat Inap') !!} Rawat Inap &nbsp;&nbsp;
                        {!! $cb($data->perawatan_pasca_anestesi === 'ICU') !!} ICU &nbsp;&nbsp;
                        {!! $cb($data->perawatan_pasca_anestesi === 'PICU') !!} PICU &nbsp;&nbsp;
                        {!! $cb($data->perawatan_pasca_anestesi === 'NICU') !!} NICU
                    </td>
                </tr>
            </table>

            {{-- Tanda Tangan Dokter Anestesi --}}
            <table class="ttd-wrap">
                <tr>
                    <td style="width: 58%;"></td>
                    <td style="width: 42%; text-align: center;">
                        <div>Pekajangan, {{ $tglAsesmen }} {{ $data->jam }}</div>
                        <div style="font-weight: bold;">Dokter Anestesi</div>
                        <div style="height: 46px;"></div>
                        <div><strong>( {{ $dokterAnestesi }} )</strong></div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <table class="footer-bar">
        <tr>
            <td><em>Isi dengan lengkap, jelas dan terbaca</em></td>
            <td style="text-align: right;"><strong>RM 14c</strong></td>
        </tr>
    </table>
</body>
</html>
