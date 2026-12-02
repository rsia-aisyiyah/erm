<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>RM 15 - Laporan Tindakan Anestesi</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm 10mm 10mm 10mm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9px;
            color: #111827;
            line-height: 1.3;
            margin: 0;
            padding: 0;
        }
        .page-break {
            page-break-before: always;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
        }
        .kop-title {
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 0.3px;
        }
        .kop-sub {
            font-size: 8.5px;
            color: #374151;
        }
        .rm-code {
            text-align: right;
            font-size: 8px;
            font-weight: bold;
            margin-bottom: 2px;
        }
        table.box {
            width: 100%;
            border-collapse: collapse;
        }
        table.box td, table.box th {
            border: 1px solid #111827;
            padding: 3px 5px;
            vertical-align: top;
        }
        table.box th {
            background: #f3f4f6;
            font-weight: bold;
            text-align: left;
        }
        .title-cell {
            text-align: center !important;
            vertical-align: middle !important;
            font-size: 12px;
            font-weight: bold;
        }
        .lbl {
            font-weight: bold;
            font-size: 8.5px;
        }
        .chart-img {
            width: 100%;
            height: auto;
            display: block;
        }
        .legend-bar {
            font-size: 8px;
            background: #f9fafb;
            border-top: 1px solid #111827;
            padding: 3px 4px;
        }
        .sec-hdr {
            background: #e5e7eb;
            font-weight: bold;
            text-align: center;
            font-size: 9px;
            padding: 3px;
            border: 1px solid #111827;
        }
        .small-list {
            margin: 0;
            padding-left: 13px;
            font-size: 8.5px;
        }
        .small-list li {
            margin-bottom: 2px;
        }
        .ttd-box {
            height: 46px;
        }
    </style>
</head>
<body>
@php
    $pasien = $data->regPeriksa->pasien ?? null;
    $nmPasien = $pasien->nm_pasien ?? '-';
    $noRm = $data->regPeriksa->no_rkm_medis ?? ($pasien->no_rkm_medis ?? '-');
    $tglLahir = !empty($pasien->tgl_lahir) ? date('d-m-Y', strtotime($pasien->tgl_lahir)) : '-';
    $jk = ($pasien->jk ?? '') === 'L' ? 'Laki-laki' : (($pasien->jk ?? '') === 'P' ? 'Perempuan' : '-');
    $kamar = $data->regPeriksa->kamarInap->first() ?? null;
    $ruang = $kamar->kamar->bangsal->nm_bangsal ?? '-';
    $kelas = $kamar->kamar->kelas ?? '-';
    $tglMasuk = !empty($kamar->tgl_masuk) ? date('d-m-Y', strtotime($kamar->tgl_masuk)) : (!empty($data->regPeriksa->tgl_registrasi) ? date('d-m-Y', strtotime($data->regPeriksa->tgl_registrasi)) : '-');
    $dpjp = $data->regPeriksa->dokter->nm_dokter ?? '-';
    $nmOperator = $data->dokterOperator->nm_dokter ?? ($data->kd_operator ?: '-');
    $nmDokAnes = $data->dokterAnestesi->nm_dokter ?? ($data->kd_dokter_anestesi ?: '-');
    $tglTindakan = !empty($data->tanggal) ? date('d-m-Y', strtotime($data->tanggal)) : '-';

    $asAnes = is_array($data->asisten_anestesi) ? $data->asisten_anestesi : [];
    $perawat = is_array($data->perawat) ? $data->perawat : [];
    $cm = is_array($data->cairan_masuk) ? $data->cairan_masuk : [];
    $ck = is_array($data->cairan_keluar) ? $data->cairan_keluar : [];

    $op = $obatPerintah ?? $data->obatPerintah ?? null;
    $pm = $pemulihan ?? $data->pemulihan ?? null;

    $obatSuntikList = $op && is_array($op->pemakaian_obat_suntik) ? $op->pemakaian_obat_suntik : [];
    $obatInhalasiList = $op && is_array($op->pemakaian_obat_inhalasi) ? $op->pemakaian_obat_inhalasi : [];
    $cairanList = $op && is_array($op->pemakaian_cairan) ? $op->pemakaian_cairan : [];
    $alatList = $op && is_array($op->pemakaian_alat) ? $op->pemakaian_alat : [];
    $pr = $op ? [
        'pengawasan_jam' => $op->pengawasan_jam,
        'kegawatan_hubungi' => $op->kegawatan_hubungi,
        'program_cairan' => $op->program_cairan,
        'program_analgetik' => $op->program_analgetik,
        'jika_mual' => $op->jika_mual,
        'jika_menggigil' => $op->jika_menggigil,
        'tensi_batas' => $op->tensi_batas,
        'tensi_lakukan' => $op->tensi_lakukan,
        'catatan_lain' => $op->catatan_lain,
        'nama_asisten' => $op->nama_asisten,
        'jam' => $op->jam_perintah,
    ] : [];

    $ald = $pm && is_array($pm->aldrete_score) ? $pm->aldrete_score : [];
    $stw = $pm && is_array($pm->steward_score) ? $pm->steward_score : [];
    $br = $pm && is_array($pm->bromage_score) ? $pm->bromage_score : [];
    $intraSlots = isset($intraSlots) && is_array($intraSlots) ? $intraSlots : [];

    $catatanGrafik = [];
    foreach ($intraSlots as $sl) {
        if (!empty($sl['catatan'])) {
            $catatanGrafik[] = ($sl['waktu'] ?? '') . ': ' . $sl['catatan'];
        }
    }
@endphp

{{-- =======================================================================
     HALAMAN 1: LAPORAN TINDAKAN ANESTESI & GRAFIK INTRA-OPERATIF (RM 15 Hal 1-3)
     ======================================================================= --}}
<div class="rm-code">REKAM MEDIS KAMAR BEDAH — RM.15 Rev. 1 (Hal 1-3)</div>
<table class="kop-table">
    <tr>
        <td style="width: 52px; text-align: center;">
            @if (file_exists(public_path('img/logo.png')))
                <img src="{{ public_path('img/logo.png') }}" style="width: 42px; height: 42px;" alt="Logo">
            @endif
        </td>
        <td style="text-align: center;">
            <div class="kop-title">RUMAH SAKIT IBU DAN ANAK AISYIYAH PEKAJANGAN</div>
            <div class="kop-sub">Alamat : Jl. Raya Pekajangan No. 610 Pekajangan, Pekalongan, 51172</div>
            <div class="kop-sub">Telp. (0285) 785909 Email : pekajangan@rsiaaisyiyah.com</div>
        </td>
        <td style="width: 52px;"></td>
    </tr>
</table>

<table class="box" style="margin-bottom: 3px;">
    <tr>
        <td class="title-cell" style="width: 34%;" rowspan="3">
            LAPORAN TINDAKAN<br>ANESTESI
        </td>
        <td style="width: 38%;">
            Nama : <strong>{{ $nmPasien }}</strong><br>
            Tgl. Lahir : {{ $tglLahir }}<br>
            No. RM : <strong>{{ $noRm }}</strong>
        </td>
        <td style="width: 28%;">
            Jenis Kelamin : {{ $jk }}<br>
            Ruang / Kelas : {{ $ruang }} / {{ $kelas }}<br>
            Tgl Masuk : {{ $tglMasuk }}
        </td>
    </tr>
    <tr>
        <td>No. Register : {{ $data->no_rawat }}</td>
        <td>DPJP : {{ $dpjp }}</td>
    </tr>
</table>

<table class="box" style="margin-bottom: 3px;">
    <tr>
        <td style="width: 22%;">
            <span class="lbl">Sifat :</span> <strong>{{ $data->sifat_tindakan ?? 'Elektif' }}</strong><br>
            <span class="lbl">Alergi :</span> {{ $data->alergi ?: '-' }}
        </td>
        <td style="width: 14%;">
            <span class="lbl">Tanggal :</span><br>{{ $tglTindakan }}
        </td>
        <td style="width: 64%; padding: 0;">
            <table class="box" style="border: none;">
                <tr>
                    <th style="border-top: none; border-left: none;">Tindakan</th>
                    <th style="border-top: none;">Jam Mulai</th>
                    <th style="border-top: none;">Jam Selesai</th>
                    <th style="border-top: none; border-right: none;">Lama</th>
                </tr>
                <tr>
                    <td style="border-left: none;">Anestesi</td>
                    <td>{{ $data->anestesi_mulai ?: '-' }}</td>
                    <td>{{ $data->anestesi_selesai ?: '-' }}</td>
                    <td style="border-right: none;">{{ $data->anestesi_lama ?: '-' }}</td>
                </tr>
                <tr>
                    <td style="border-left: none; border-bottom: none;">Operasi</td>
                    <td style="border-bottom: none;">{{ $data->operasi_mulai ?: '-' }}</td>
                    <td style="border-bottom: none;">{{ $data->operasi_selesai ?: '-' }}</td>
                    <td style="border-right: none; border-bottom: none;">{{ $data->operasi_lama ?: '-' }}</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<table class="box" style="margin-bottom: 3px;">
    <tr>
        <td style="width: 25%;"><span class="lbl">Diagnosis Awal :</span><br>{{ $data->diagnosis_awal ?: '-' }}</td>
        <td style="width: 25%;"><span class="lbl">Rencana Tindakan :</span><br>{{ $data->rencana_tindakan ?: '-' }}</td>
        <td style="width: 25%;"><span class="lbl">Tindakan Dilakukan :</span><br>{{ $data->tindakan_dilakukan ?: '-' }}</td>
        <td style="width: 25%;"><span class="lbl">Diagnosis Setelah Tindakan :</span><br>{{ $data->diagnosis_setelah_tindakan ?: '-' }}</td>
    </tr>
    <tr>
        <td><span class="lbl">Operator :</span> {{ $nmOperator }}<br><span class="lbl">Asisten :</span> {{ $data->asisten_operator ?: '-' }}</td>
        <td><span class="lbl">Dokter Anestesi :</span> {{ $nmDokAnes }}<br><span class="lbl">Penata :</span> {{ $data->penata_anestesi ?: '-' }}</td>
        <td><span class="lbl">Asisten Anestesi :</span><br>{{ !empty($asAnes) ? implode(', ', $asAnes) : '-' }}</td>
        <td><span class="lbl">Perawat :</span><br>{{ !empty($perawat) ? implode(', ', $perawat) : '-' }}</td>
    </tr>
    <tr>
        <td colspan="4">
            <span class="lbl">Pemeriksaan Pratindakan :</span>
            TD: <strong>{{ $data->pra_td ?: '-' }}</strong> mmHg &nbsp;|&nbsp;
            HR: <strong>{{ $data->pra_hr ?: '-' }}</strong> x/mnt &nbsp;|&nbsp;
            RR: <strong>{{ $data->pra_rr ?: '-' }}</strong> x/mnt &nbsp;|&nbsp;
            Suhu: <strong>{{ $data->pra_suhu ?: '-' }}</strong> °C &nbsp;|&nbsp;
            BB: <strong>{{ $data->pra_bb ?: '-' }}</strong> kg &nbsp;|&nbsp;
            ASA: <strong>{{ $data->pra_asa ?: '-' }}</strong><br>
            Hb: <strong>{{ $data->pra_hb ?: '-' }}</strong> g/dL &nbsp;|&nbsp;
            HT: <strong>{{ $data->pra_ht ?: '-' }}</strong> % &nbsp;|&nbsp;
            Gol. Darah: <strong>{{ $data->pra_gol_darah ?: '-' }}</strong> &nbsp;|&nbsp;
            Kesan EKG: {{ $data->pra_kesan_ekg ?: '-' }} &nbsp;|&nbsp;
            Lain-lain: {{ $data->pra_lain_lain ?: '-' }}
        </td>
    </tr>
</table>

<table class="box" style="margin-bottom: 3px;">
    <tr>
        <td style="width: 22%;">
            <span class="lbl">PREMEDIKASI</span><br>
            Dilakukan di : {{ $data->premedikasi_lokasi ?: '-' }}<br>
            Obat : {{ $data->premedikasi_obat ?: '-' }}<br>
            Oksigenasi : {{ $data->oksigenasi_menit ?: '-' }} mnt / {{ $data->oksigenasi_liter ?: '-' }} L/mnt
        </td>
        <td style="width: 34%;">
            <span class="lbl">TEKNIK ANESTESI</span><br>
            IV : {{ $data->teknik_iv ?: '-' }} | Umum Inhalasi : {{ $data->teknik_umum_inhalasi ?: '-' }}<br>
            Alat Nafas : {{ $data->teknik_alat_nafas ?: '-' }} ({{ $data->teknik_ventilasi ?: '-' }})<br>
            Regional : {{ $data->teknik_regional ?: '-' }} | Posisi : {{ $data->regional_posisi ?: '-' }}<br>
            Level : {{ $data->regional_level ?: '-' }} ({{ $data->regional_pendekatan ?: '-' }})<br>
            Obat/Vol : {{ $data->regional_obat ?: '-' }} {{ $data->regional_volume ?: '' }}
        </td>
        <td style="width: 22%;">
            <span class="lbl">INFUS</span><br>
            Tangan : {{ $data->infus_tangan ?: '-' }}<br>
            Kaki : {{ $data->infus_kaki ?: '-' }}<br>
            Lokasi / Jarum : {{ $data->infus_lokasi ?: '-' }} / {{ $data->infus_jarum ?: '-' }}<br>
            CVC : {{ $data->cvc_terpasang ?: 'Tidak' }} {{ $data->cvc_lokasi ? '(' . $data->cvc_lokasi . ')' : '' }}
        </td>
        <td style="width: 22%;">
            <span class="lbl">Keterangan Lain :</span><br>{{ $data->keterangan_lain ?: '-' }}<br>
            <span class="lbl">Komplikasi Akut :</span><br>{{ $data->komplikasi_akut ?: '-' }}<br>
            <span class="lbl">Penanganan :</span><br>{{ $data->penanganan_komplikasi ?: '-' }}
        </td>
    </tr>
</table>

{{-- GRAFIK PEMANTAUAN STATUS FISIOLOGIS INTRA-OP --}}
<table class="box">
    <tr>
        <th style="width: 74%; text-align: center;">PEMANTAUAN STATUS FISIOLOGIS (INTERVAL {{ $data->interval_menit ?: 5 }} MENIT)</th>
        <th style="width: 26%; text-align: center;">OBAT, POSISI &amp; CAIRAN</th>
    </tr>
    <tr>
        <td style="padding: 2px;">
            <img src="{{ $intraChartDataUri }}" class="chart-img" alt="Grafik Pemantauan Intra-Op">
            <div class="legend-bar">
                <strong>Simbol:</strong>
                <strong>X</strong> = Permulaan/Akhir Anestesi &nbsp;|&nbsp;
                <strong>T</strong> = Intubasi/Ekstubasi &nbsp;|&nbsp;
                <strong>&lt;O&gt;</strong> = Permulaan/Akhir Operasi &nbsp;|&nbsp;
                <strong>v / ^</strong> = Tekanan Darah &nbsp;|&nbsp;
                <strong>●</strong> = Denyut Nadi &nbsp;|&nbsp;
                <strong>○</strong> = Respirasi
            </div>
        </td>
        <td>
            <div class="lbl">OBAT INDUKSI :</div>
            <div style="margin-bottom: 5px;">{{ $data->obat_induksi ?: '-' }}</div>
            <div class="lbl">MAINTENANCE :</div>
            <div style="margin-bottom: 5px;">{{ $data->maintenance_anestesi ?: '-' }}</div>
            <div class="lbl">POSISI PASIEN :</div>
            <div style="margin-bottom: 6px;">{{ $data->posisi_pasien ?: '-' }}</div>
            <div class="lbl">CAIRAN MASUK :</div>
            RL : {{ $cm['rl'] ?? '-' }} cc<br>
            NaCl : {{ $cm['nacl'] ?? '-' }} cc<br>
            Koloid : {{ $cm['koloid'] ?? '-' }} cc<br>
            Darah : {{ $cm['darah'] ?? '-' }} cc<br>
            @if (!empty($cm['lain_nama']) || !empty($cm['lain_cc']))
                {{ $cm['lain_nama'] ?? 'Lain' }} : {{ $cm['lain_cc'] ?? '-' }} cc<br>
            @endif
            <div class="lbl" style="margin-top: 6px;">CAIRAN KELUAR :</div>
            Urine : {{ $ck['urine'] ?? '-' }} cc<br>
            Perdarahan : {{ $ck['perdarahan'] ?? '-' }} cc
        </td>
    </tr>
    <tr>
        <td>
            <span class="lbl">Kejadian Penting Selama Operasi :</span><br>
            {{ $data->kejadian_penting ?: '-' }}
            @if (!empty($catatanGrafik))
                <br><span class="lbl">Catatan Grafik:</span> {{ implode(' | ', $catatanGrafik) }}
            @endif
        </td>
        <td>
            <span class="lbl">Lahir Bayi Jam :</span> {{ $data->bayi_lahir_jam ?: '-' }} WIB<br>
            <span class="lbl">Jenis Kelamin :</span> {{ $data->bayi_jk ?: '-' }}<br>
            <span class="lbl">Berat Badan :</span> {{ $data->bayi_bb ?: '-' }} gram<br>
            <span class="lbl">Apgar Score :</span> {{ $data->bayi_apgar ?: '-' }}
        </td>
    </tr>
</table>

{{-- =======================================================================
     HALAMAN 2: PEMAKAIAN OBAT / BAHAN / ALAT & PERINTAH DI RUANGAN (Hal 2-3)
     ======================================================================= --}}
<div class="page-break"></div>
<div class="rm-code">REKAM MEDIS KAMAR BEDAH — RM.15 Rev. 1 (Hal 2-3)</div>
<div class="sec-hdr">PEMAKAIAN OBAT / BAHAN / ALAT</div>
<table class="box" style="margin-bottom: 6px;">
    <tr>
        <th style="width: 25%; text-align: center;">I. OBAT SUNTIK</th>
        <th style="width: 25%; text-align: center;">II. OBAT INHALASI</th>
        <th style="width: 25%; text-align: center;">III. CAIRAN</th>
        <th style="width: 25%; text-align: center;">IV. ALAT LAIN-LAIN</th>
    </tr>
    <tr>
        <td>
            @if (!empty($obatSuntikList))
                <ol class="small-list">
                    @foreach ($obatSuntikList as $it)
                        <li>{{ $it['nama'] ?? '-' }} : <strong>{{ $it['qty'] ?? '-' }}</strong> {{ $it['satuan'] ?? '' }}</li>
                    @endforeach
                </ol>
            @else
                -
            @endif
        </td>
        <td>
            @if (!empty($obatInhalasiList))
                <ol class="small-list">
                    @foreach ($obatInhalasiList as $it)
                        <li>{{ $it['nama'] ?? '-' }} : <strong>{{ $it['qty'] ?? '-' }}</strong> {{ $it['satuan'] ?? '' }}</li>
                    @endforeach
                </ol>
            @else
                -
            @endif
        </td>
        <td>
            @if (!empty($cairanList))
                <ol class="small-list">
                    @foreach ($cairanList as $it)
                        <li>{{ $it['nama'] ?? '-' }} : <strong>{{ $it['qty'] ?? '-' }}</strong> {{ $it['satuan'] ?? '' }}</li>
                    @endforeach
                </ol>
            @else
                -
            @endif
        </td>
        <td>
            @if (!empty($alatList))
                <ol class="small-list">
                    @foreach ($alatList as $it)
                        <li>{{ $it['nama'] ?? '-' }} : <strong>{{ $it['qty'] ?? '-' }}</strong> {{ $it['satuan'] ?? '' }}</li>
                    @endforeach
                </ol>
            @else
                -
            @endif
        </td>
    </tr>
</table>

<div class="sec-hdr">PERINTAH DI RUANGAN (berlaku 24 jam post operasi)</div>
<table class="box" style="margin-bottom: 6px;">
    <tr>
        <td style="width: 55%;">
            <span class="lbl">Pengawasan:</span> TD / Nadi / RR / Suhu tiap ½ jam selama <strong>{{ $pr['pengawasan_jam'] ?? '......' }}</strong><br><br>
            <span class="lbl">Bila terjadi kegawatan menghubungi :</span><br>
            {{ $pr['kegawatan_hubungi'] ?? '-' }}<br><br>
            <span class="lbl">Program Cairan :</span><br>
            {{ $pr['program_cairan'] ?? '-' }}<br><br>
            <span class="lbl">Program Analgetik :</span><br>
            {{ $pr['program_analgetik'] ?? '-' }}
        </td>
        <td style="width: 45%;">
            <span class="lbl">Jika terjadi mual diberi :</span><br>
            {{ $pr['jika_mual'] ?? '-' }}<br><br>
            <span class="lbl">Jika menggigil diberi :</span><br>
            {{ $pr['jika_menggigil'] ?? '-' }}<br><br>
            <span class="lbl">Jika tensi &lt; {{ $pr['tensi_batas'] ?? '......' }} mmHg lakukan :</span><br>
            {{ $pr['tensi_lakukan'] ?? '-' }}<br><br>
            <span class="lbl">Catatan lain :</span><br>
            {{ $pr['catatan_lain'] ?? '-' }}
        </td>
    </tr>
    <tr>
        <td colspan="2" style="padding: 0;">
            <table class="box" style="border: none;">
                <tr>
                    <td style="width: 34%; text-align: center; border-top: none; border-left: none; border-bottom: none;">
                        <span class="lbl">Tanda Tangan &amp; Nama Terang<br>Dokter Anestesi</span>
                        <div class="ttd-box"></div>
                        <strong>( {{ $nmDokAnes }} )</strong>
                    </td>
                    <td style="width: 34%; text-align: center; border-top: none; border-bottom: none;">
                        <span class="lbl">Tanda Tangan &amp; Nama Terang<br>Dokter Asisten Anestesi</span>
                        <div class="ttd-box"></div>
                        <strong>( {{ $pr['nama_asisten'] ?? '..............................' }} )</strong>
                    </td>
                    <td style="width: 32%; border-top: none; border-right: none; border-bottom: none;">
                        Tanggal : {{ $tglTindakan }}<br>
                        Jam : {{ $pr['jam'] ?? '..........' }} WIB
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

{{-- =======================================================================
     HALAMAN 3: RUANG PEMULIHAN (RR) & SKOR PEMULIHAN (Hal 3-3)
     ======================================================================= --}}
<div class="page-break"></div>
<div class="rm-code">REKAM MEDIS KAMAR BEDAH — RM.15 Rev. 1 (Hal 3-3)</div>
<table class="kop-table">
    <tr>
        <td style="width: 52px; text-align: center;">
            @if (file_exists(public_path('img/logo.png')))
                <img src="{{ public_path('img/logo.png') }}" style="width: 42px; height: 42px;" alt="Logo">
            @endif
        </td>
        <td style="text-align: center;">
            <div class="kop-title">RUMAH SAKIT IBU DAN ANAK AISYIYAH PEKAJANGAN</div>
            <div class="kop-sub">LAPORAN TINDAKAN ANESTESI — RUANG PEMULIHAN (RECOVERY ROOM)</div>
        </td>
        <td style="width: 52px;"></td>
    </tr>
</table>

<table class="box" style="margin-bottom: 4px;">
    <tr>
        <td style="width: 50%;">Nama : <strong>{{ $nmPasien }}</strong> &nbsp;|&nbsp; No. RM : <strong>{{ $noRm }}</strong></td>
        <td style="width: 50%;">Tgl Lahir : {{ $tglLahir }} &nbsp;|&nbsp; No. Rawat : {{ $data->no_rawat }}</td>
    </tr>
    <tr>
        <td>Jam Masuk RR : <strong>{{ $pm->jam_masuk ?? '-' }}</strong> &nbsp;|&nbsp; Jam Keluar RR : <strong>{{ $pm->jam_keluar ?? '-' }}</strong></td>
        <td>Perawat RR : {{ $pm->perawat_rr ?? '-' }} &nbsp;|&nbsp; Dokter RR : {{ $pm->dokter_rr ?? '-' }}</td>
    </tr>
</table>

<table class="box" style="margin-bottom: 4px;">
    <tr>
        <th style="width: 74%; text-align: center;">Pemantauan Status Fisiologis Ruang Pemulihan (Skala Suhu 33–43°C &amp; TTV 0–240)</th>
        <th style="width: 26%; text-align: center;">Catatan Tambahan</th>
    </tr>
    <tr>
        <td style="padding: 2px;">
            <img src="{{ $rrChartDataUri }}" class="chart-img" alt="Grafik Pemantauan Ruang Pemulihan">
            <div class="legend-bar">
                <strong>v / ^</strong> = TD &nbsp;|&nbsp; <strong>●</strong> = Nadi &nbsp;|&nbsp; <strong>○</strong> = Respirasi &nbsp;|&nbsp; <strong>◆</strong> = Suhu (33–43°C)
            </div>
        </td>
        <td>
            {{ $pm->catatan_tambahan ?? '-' }}<br><br>
            <span class="lbl">Obat diberikan di RR :</span><br>
            {{ $pm->obat_diberikan ?? '-' }}
        </td>
    </tr>
</table>

@php
    $usiaTahun = null;
    if (!empty($pasien->tgl_lahir)) {
        try {
            $refDate = !empty($data->tanggal) ? \Carbon\Carbon::parse($data->tanggal) : \Carbon\Carbon::today();
            $usiaTahun = \Carbon\Carbon::parse($pasien->tgl_lahir)->diffInYears($refDate);
        } catch (\Throwable $e) {
            $usiaTahun = null;
        }
    }
    $hasAldreteFilled = !empty(array_filter(is_array($ald['masuk'] ?? null) ? $ald['masuk'] : [], fn ($v) => $v !== '' && $v !== null))
        || !empty(array_filter(is_array($ald['keluar'] ?? null) ? $ald['keluar'] : [], fn ($v) => $v !== '' && $v !== null));
    $hasStewardFilled = !empty(array_filter(is_array($stw['masuk'] ?? null) ? $stw['masuk'] : [], fn ($v) => $v !== '' && $v !== null))
        || !empty(array_filter(is_array($stw['keluar'] ?? null) ? $stw['keluar'] : [], fn ($v) => $v !== '' && $v !== null));
    $pakaiSteward = $hasStewardFilled && !$hasAldreteFilled
        ? true
        : ($hasAldreteFilled && !$hasStewardFilled ? false : ($usiaTahun !== null && $usiaTahun < 14));
@endphp

<table class="box" style="margin-bottom: 4px;">
    @if ($pakaiSteward)
        <tr>
            <th style="width: 52%;">Steward Score (Pasien Anak{{ $usiaTahun !== null ? ' • ' . $usiaTahun . ' Th' : '' }})</th>
            <th style="width: 12%; text-align: center;">Masuk</th>
            <th style="width: 12%; text-align: center;">Keluar</th>
            <th style="width: 24%;">Skor Bromage (Regional)</th>
        </tr>
        <tr>
            <td>Kesadaran (2=bangun, 1=respon rangsang, 0=tdk respon)</td>
            <td style="text-align: center;">{{ $stw['masuk']['kesadaran'] ?? '-' }}</td>
            <td style="text-align: center;">{{ $stw['keluar']['kesadaran'] ?? '-' }}</td>
            <td rowspan="4">
                <span class="lbl">Masuk RR :</span> {{ $br['masuk'] ?? '-' }}<br><br>
                <span class="lbl">Keluar RR :</span> {{ $br['keluar'] ?? '-' }}
            </td>
        </tr>
        <tr>
            <td>Respirasi (2=batuk/menangis, 1=jalan nafas baik, 0=bantuan)</td>
            <td style="text-align: center;">{{ $stw['masuk']['respirasi'] ?? '-' }}</td>
            <td style="text-align: center;">{{ $stw['keluar']['respirasi'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>Motorik (2=gerak bertujuan, 1=tanpa tujuan, 0=tdk gerak)</td>
            <td style="text-align: center;">{{ $stw['masuk']['motorik'] ?? '-' }}</td>
            <td style="text-align: center;">{{ $stw['keluar']['motorik'] ?? '-' }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Jumlah Steward Score (Maks. 6)</td>
            <td style="text-align: center; font-weight: bold;">{{ $stw['total_masuk'] ?? '-' }}</td>
            <td style="text-align: center; font-weight: bold;">{{ $stw['total_keluar'] ?? '-' }}</td>
        </tr>
    @else
        <tr>
            <th style="width: 52%;">Aldrete Score (Pasien Dewasa{{ $usiaTahun !== null ? ' • ' . $usiaTahun . ' Th' : '' }})</th>
            <th style="width: 12%; text-align: center;">Masuk</th>
            <th style="width: 12%; text-align: center;">Keluar</th>
            <th style="width: 24%;">Skor Bromage (Regional)</th>
        </tr>
        <tr>
            <td>Aktifitas motorik</td>
            <td style="text-align: center;">{{ $ald['masuk']['aktifitas'] ?? '-' }}</td>
            <td style="text-align: center;">{{ $ald['keluar']['aktifitas'] ?? '-' }}</td>
            <td rowspan="6">
                <span class="lbl">Masuk RR :</span> {{ $br['masuk'] ?? '-' }}<br><br>
                <span class="lbl">Keluar RR :</span> {{ $br['keluar'] ?? '-' }}
            </td>
        </tr>
        <tr>
            <td>Pernapasan</td>
            <td style="text-align: center;">{{ $ald['masuk']['pernapasan'] ?? '-' }}</td>
            <td style="text-align: center;">{{ $ald['keluar']['pernapasan'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>Tekanan darah</td>
            <td style="text-align: center;">{{ $ald['masuk']['sirkulasi'] ?? '-' }}</td>
            <td style="text-align: center;">{{ $ald['keluar']['sirkulasi'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>Kesadaran</td>
            <td style="text-align: center;">{{ $ald['masuk']['kesadaran'] ?? '-' }}</td>
            <td style="text-align: center;">{{ $ald['keluar']['kesadaran'] ?? '-' }}</td>
        </tr>
        <tr>
            <td>Warna kulit</td>
            <td style="text-align: center;">{{ $ald['masuk']['warna_kulit'] ?? '-' }}</td>
            <td style="text-align: center;">{{ $ald['keluar']['warna_kulit'] ?? '-' }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold;">Jumlah Aldrete Score (Maks. 10)</td>
            <td style="text-align: center; font-weight: bold;">{{ $ald['total_masuk'] ?? '-' }}</td>
            <td style="text-align: center; font-weight: bold;">{{ $ald['total_keluar'] ?? '-' }}</td>
        </tr>
    @endif
    <tr>
        <td colspan="4"><span class="lbl">Keterangan Lain :</span> {{ $pm->keterangan_lain ?? '-' }}</td>
    </tr>
</table>

<div class="sec-hdr">PENANGGUNG JAWAB RUANG PEMULIHAN</div>
<table class="box">
    <tr>
        <td style="width: 33%; text-align: center;">
            <span class="lbl">Dokter Ruang Pemulihan</span>
            <div class="ttd-box"></div>
            <strong>( {{ $pm->dokter_rr ?? '..............................' }} )</strong>
        </td>
        <td style="width: 34%; text-align: center;">
            <span class="lbl">Perawat Ruang Pemulihan</span>
            <div class="ttd-box"></div>
            <strong>( {{ $pm->perawat_rr ?? '..............................' }} )</strong>
        </td>
        <td style="width: 33%; text-align: center;">
            <span class="lbl">Perawat Ruangan</span>
            <div class="ttd-box"></div>
            <strong>( {{ $pm->perawat_ruangan ?? '..............................' }} )</strong>
        </td>
    </tr>
</table>
</body>
</html>
