<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>RM 4P3 - Checklist Pasien Masuk NICU</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm 11mm 10mm 11mm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9px;
            color: #111827;
            line-height: 1.32;
            margin: 0;
            padding: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .kop-table td {
            vertical-align: top;
        }

        .kop-rs {
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 0.2px;
        }

        .kop-addr {
            font-size: 8px;
            color: #374151;
            line-height: 1.35;
        }

        .id-box {
            border: 1px solid #111827;
            border-radius: 3px;
            padding: 4px 6px;
            font-size: 8.4px;
        }

        .id-table td {
            padding: 1.2px 2px;
            vertical-align: top;
        }

        .form-title-bar {
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            padding: 5px 8px;
            margin-top: 6px;
            border: 1.2px solid #111827;
            border-bottom: none;
            background: #f3f4f6;
            letter-spacing: 0.25px;
        }

        .main-frame {
            border: 1.2px solid #111827;
        }

        .sec-pad {
            padding: 7px 9px;
        }

        .field-lbl {
            font-weight: bold;
            font-size: 9px;
            margin-bottom: 2px;
        }

        .field-box {
            border: 0.8px solid #9ca3af;
            border-radius: 2px;
            padding: 4px 6px;
            min-height: 28px;
            white-space: pre-line;
            font-size: 8.7px;
            margin-bottom: 6px;
        }

        .ttd-wrap {
            width: 100%;
            margin-top: 6px;
        }

        .ttd-col {
            width: 45%;
            text-align: center;
            font-size: 8.7px;
        }

        .ttd-space {
            height: 40px;
        }

        .persetujuan-hdr {
            text-align: center;
            font-size: 9.8px;
            font-weight: bold;
            padding: 5px 6px;
            border-top: 1.2px solid #111827;
            border-bottom: 1.2px solid #111827;
            background: #e5e7eb;
        }

        .grid-3col {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .grid-3col>tbody>tr>td {
            width: 33.33%;
            vertical-align: top;
            padding: 6px 7px;
            border-right: 1px solid #111827;
            border-bottom: 1px solid #111827;
            font-size: 8.4px;
            line-height: 1.35;
        }

        .grid-3col>tbody>tr>td:last-child {
            border-right: none;
        }

        .grp-title {
            font-weight: bold;
            font-size: 8.6px;
            margin-top: 6px;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .grp-title:first-child {
            margin-top: 0;
        }

        .chk-row {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
        }

        .chk-row td {
            border: none !important;
            padding: 0.5px 0 !important;
            vertical-align: top;
            font-size: 8.3px;
            line-height: 1.34;
        }

        .chk-box {
            display: inline-block;
            width: 10px;
            height: 10px;
            border: 1px solid #111827;
            text-align: center;
            line-height: 10px;
            font-size: 8px;
            font-weight: bold;
            margin-right: 3px;
        }

        .chk-box.checked {
            background: #111827;
            color: #ffffff;
        }

        .footer-bar {
            width: 100%;
            margin-top: 6px;
            font-size: 8px;
            color: #374151;
        }
    </style>
</head>

<body>
    @php
        $pasien = $data->regPeriksa->pasien ?? null;
        $noRm = $data->regPeriksa->no_rkm_medis ?? ($pasien->no_rkm_medis ?? '-');
        $nmPasien = $pasien->nm_pasien ?? '-';
        $tglLahir =
            !empty($pasien->tgl_lahir) && !str_starts_with((string) $pasien->tgl_lahir, '0000')
                ? date('d-m-Y', strtotime($pasien->tgl_lahir))
                : '-';
        $usia = $data->usia_saat_masuk ?: '-';
        $jk = strtoupper((string) ($pasien->jk ?? ''));
        $alamat = $pasien->alamat ?? '-';

        $tglPengajuan = !empty($data->tanggal) ? date('d-m-Y', strtotime($data->tanggal)) : '-';
        $jamPengajuan = !empty($data->jam) ? substr((string) $data->jam, 0, 5) : '-';
        $nmDokPengaju = $data->dokterPengaju->nm_dokter ?? ($data->nm_dokter_pengaju ?: '-');

        $tglPersetujuan = !empty($data->tanggal_persetujuan)
            ? date('d-m-Y', strtotime($data->tanggal_persetujuan))
            : $tglPengajuan;
        $jamPersetujuan = !empty($data->jam_persetujuan)
            ? substr((string) $data->jam_persetujuan, 0, 5)
            : $jamPengajuan;
        $nmDokPj = $data->dokterPj->nm_dokter ?? ($data->nm_dokter_pj ?: 'dr. Sutrisno');
        $nmPengisi = $data->nm_petugas ?: $data->petugas->nama ?? ($data->nip_petugas ?: '-');

        $kriteriaDipilih =
            $data->relationLoaded('details') && $data->details->isNotEmpty()
                ? $data->details->pluck('kode_kriteria')->values()->all()
                : (is_array($data->kriteria_dipilih)
                    ? $data->kriteria_dipilih
                    : []);

        $columns = $catalog['columns'] ?? [];
        $logoPath = public_path('img/logo.png');
    @endphp

    <!-- KOP SURAT + KOTAK IDENTITAS PASIEN -->
    <table class="kop-table">
        <tr>
            <td style="width: 55%; padding-right: 8px;">
                <table>
                    <tr>
                        <td style="width: 46px; vertical-align: middle;">
                            @if (file_exists($logoPath))
                                <img src="{{ $logoPath }}" alt="Logo" style="width: 42px; height: auto;">
                            @endif
                        </td>
                        <td style="vertical-align: middle;">
                            <div class="kop-rs">RUMAH SAKIT IBU DAN ANAK AISYIYAH<br>PEKAJANGAN - PEKALONGAN</div>
                            <div class="kop-addr">
                                Jl. Raya Pekajangan No. 610 Pekajangan, Pekalongan, 51172<br>
                                Telp. (0285) 785909 Email: pekajangan@rsiaaisyiyah.com<br>
                                Website: www.rsiaaisyiyah.com
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
            <td style="width: 45%;">
                <div class="id-box">
                    <table class="id-table">
                        <tr>
                            <td style="width: 56px;">No. RM</td>
                            <td style="width: 6px;">:</td>
                            <td><strong>{{ $noRm }}</strong></td>
                        </tr>
                        <tr>
                            <td>Nama</td>
                            <td>:</td>
                            <td><strong>{{ $nmPasien }}</strong></td>
                        </tr>
                        <tr>
                            <td>Tgl. Lahir</td>
                            <td>:</td>
                            <td>
                                {{ $tglLahir }} ({{ $usia }}) &nbsp;
                                @if ($jk === 'L')
                                    <strong><u>L</u></strong> / <span style="color:#9ca3af;">P</span>
                                @elseif ($jk === 'P')
                                    <span style="color:#9ca3af;">L</span> / <strong><u>P</u></strong>
                                @else
                                    L/P
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td>Alamat</td>
                            <td>:</td>
                            <td>{{ $alamat }}</td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>

    <div class="form-title-bar">
        KRITERIA PASIEN MASUK NEONATUS INTENSIVE CARE UNIT (NICU)
    </div>

    <!-- BINGKAI UTAMA RM 4P3 -->
    <div class="main-frame">
        <!-- BAGIAN PENGAJUAN ATAS -->
        <div class="sec-pad">
            <div style="margin-bottom: 4px;">
                Yth. Dokter Penanggung Jawab NICU :<br>
                <strong>{{ $nmDokPj }}</strong>
                <span style="float:right;font-size:8px;color:#4b5563;">No. Rawat: {{ $data->no_rawat }}</span>
            </div>

            <div class="field-lbl">Bersama ini kami hadapkan pasien dengan kondisi :</div>
            <div class="field-box">{{ $data->kondisi_pasien ?: '-' }}</div>

            <div class="field-lbl">Diagnosis Medis :</div>
            <div class="field-box" style="min-height: 22px;">{{ $data->diagnosis_medis ?: '-' }}</div>

            <div style="margin-top: 2px;">
                Mohon Penatalaksanaan selanjutnya dapat dilakukan di ruang <strong>NICU</strong>.
            </div>

            <!-- TTD ATAS (DOKTER) -->
            <table class="ttd-wrap">
                <tr>
                    <td style="width: 55%;"></td>
                    <td class="ttd-col">
                        Pekalongan, Tanggal {{ $tglPengajuan }} &nbsp; Jam {{ $jamPengajuan }} WIB<br>
                        <strong>Dokter</strong>
                        <div class="ttd-space"></div>
                        <strong>( {{ $nmDokPengaju }} )</strong><br>
                        <span style="font-size:7.6px;color:#4b5563;">Tanda tangan dan nama terang</span>
                    </td>
                </tr>
            </table>
        </div>

        <!-- HEADER PERSETUJUAN DOKTER PENANGGUNG JAWAB NICU -->
        <div class="persetujuan-hdr">
            PERSETUJUAN DOKTER PENANGGUNG JAWAB NICU
        </div>

        <!-- TABEL KRITERIA 3 KOLOM SESUAI RM 4P3 -->
        <table class="grid-3col">
            <tbody>
                <tr>
                    @foreach ([1, 2, 3] as $colNum)
                        @php $colGroups = $columns[$colNum] ?? []; @endphp
                        <td>
                            @foreach ($colGroups as $grpName => $grpItems)
                                @if (!empty($grpItems))
                                    <div class="grp-title">{{ $grpName }}</div>
                                    @foreach ($grpItems as $item)
                                        @php
                                            $isChecked = in_array($item['kode_kriteria'], $kriteriaDipilih, true);
                                        @endphp
                                        <table class="chk-row">
                                            <tr>
                                                <td style="width: 15px;">
                                                    <span
                                                        class="chk-box {{ $isChecked ? 'checked' : '' }}">{{ $isChecked ? 'V' : '' }}</span>
                                                </td>
                                                <td>
                                                    @if ($isChecked)
                                                        <strong>{{ $item['uraian_kriteria'] }}</strong>
                                                    @else
                                                        {{ $item['uraian_kriteria'] }}
                                                    @endif
                                                </td>
                                            </tr>
                                        </table>
                                    @endforeach
                                @endif
                            @endforeach
                        </td>
                    @endforeach
                </tr>
            </tbody>
        </table>

        <!-- BAGIAN BAWAH: KETERANGAN & TTD DPJP INTENSIF -->
        <div class="sec-pad">
            <div class="field-lbl">
                Keterangan :
                <span style="float:right;font-weight:normal;font-size:8px;color:#4b5563;">
                    Total Kriteria Terpilih: <strong>{{ $data->jumlah_kriteria }}</strong>
                </span>
            </div>
            <div class="field-box" style="min-height: 70px;">{{ $data->keterangan ?: '-' }}</div>

            <!-- TTD BAWAH: DPJP INTENSIF -->
            <table class="ttd-wrap">
                <tr>
                    <td style="width: 55%;"></td>
                    <td class="ttd-col">
                        Pekalongan, Tanggal {{ $tglPersetujuan }} &nbsp; Jam {{ $jamPersetujuan }} WIB<br>
                        <strong>DPJP Intensif</strong>
                        <div class="ttd-space"></div>
                        <strong>( {{ $nmDokPj }} )</strong><br>
                        <span style="font-size:7.6px;color:#4b5563;">Tanda tangan dan nama terang</span>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <!-- FOOTER RM 4P3 -->
    <table class="footer-bar">
        <tr>
            <td style="text-align: left; width: 48%;">
                Isi dengan lengkap jelas dan terbaca. &nbsp;|&nbsp; Pengisi: <strong>{{ $nmPengisi }}</strong>
            </td>
            <td style="text-align: center; width: 22%;">2023-11-1</td>
            <td style="text-align: right; width: 30%;"><strong>RM 4P3</strong></td>
        </tr>
    </table>
</body>

</html>
