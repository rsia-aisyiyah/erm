<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>RM 4P2 - Checklist Pasien Masuk PICU</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 8mm 10mm 8mm 10mm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.3px;
            color: #111827;
            line-height: 1.28;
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
            font-size: 10.5px;
            font-weight: bold;
            letter-spacing: 0.2px;
        }

        .kop-addr {
            font-size: 7.7px;
            color: #374151;
            line-height: 1.3;
        }

        .id-box {
            border: 1px solid #111827;
            border-radius: 3px;
            padding: 3px 6px;
            font-size: 8px;
        }

        .id-table td {
            padding: 1px 2px;
            vertical-align: top;
        }

        .form-title-bar {
            text-align: center;
            font-size: 10.5px;
            font-weight: bold;
            padding: 4px 6px;
            margin-top: 4px;
            border: 1.2px solid #111827;
            border-bottom: none;
            background: #f3f4f6;
            letter-spacing: 0.25px;
        }

        .main-frame {
            border: 1.2px solid #111827;
        }

        .sec-pad {
            padding: 5px 8px;
        }

        .field-lbl {
            font-weight: bold;
            font-size: 8.3px;
            margin-bottom: 1.5px;
        }

        .field-box {
            border: 0.7px solid #9ca3af;
            border-radius: 2px;
            padding: 3px 5px;
            min-height: 20px;
            white-space: pre-line;
            font-size: 8.1px;
            margin-bottom: 4px;
        }

        .ttd-wrap {
            width: 100%;
            margin-top: 2px;
        }

        .ttd-col {
            width: 45%;
            text-align: center;
            font-size: 8.1px;
        }

        .ttd-space {
            height: 28px;
        }

        .persetujuan-hdr {
            text-align: center;
            font-size: 9.2px;
            font-weight: bold;
            padding: 4px 6px;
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
            padding: 4px 5px;
            border-right: 1px solid #111827;
            border-bottom: 1px solid #111827;
            font-size: 7.5px;
            line-height: 1.26;
        }

        .grid-3col>tbody>tr>td:last-child {
            border-right: none;
        }

        .grp-title {
            font-weight: bold;
            font-size: 7.9px;
            margin-top: 2px;
            margin-bottom: 3px;
            text-transform: uppercase;
        }

        .subgrp-title {
            font-weight: bold;
            font-size: 7.6px;
            margin-top: 4px;
            margin-bottom: 2px;
            text-transform: uppercase;
        }

        .chk-row {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2.5px;
        }

        .chk-row td {
            border: none !important;
            padding: 0.5px 0 !important;
            vertical-align: top;
            font-size: 7.45px;
            line-height: 1.25;
        }

        .chk-box {
            display: inline-block;
            width: 9px;
            height: 9px;
            border: 1px solid #111827;
            text-align: center;
            line-height: 9px;
            font-size: 7.3px;
            font-weight: bold;
            margin-right: 2px;
        }

        .chk-box.checked {
            background: #111827;
            color: #ffffff;
        }

        .nadi-tbl {
            width: 95%;
            border-collapse: collapse;
            margin: 3px 0 3px 12px;
        }

        .nadi-tbl th,
        .nadi-tbl td {
            border: 0.8px solid #111827;
            padding: 1.5px 3px;
            text-align: center;
            font-size: 7.1px;
        }

        .nadi-tbl th {
            background: #f3f4f6;
            font-weight: bold;
        }

        .dash-item {
            padding-left: 14px;
            text-indent: -8px;
            font-size: 7.3px;
            margin-bottom: 1.5px;
        }

        .kesimpulan-tbl {
            width: 100%;
            border-collapse: collapse;
            margin-top: 3px;
            margin-bottom: 5px;
        }

        .kesimpulan-tbl td {
            padding: 2px 4px;
            font-size: 8px;
            vertical-align: middle;
        }

        .footer-bar {
            width: 100%;
            margin-top: 4px;
            font-size: 7.6px;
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

        $mayorItems = $catalog['mayor'] ?? [];
        $minorGroups = $catalog['minor_groups'] ?? [];
        $jnItems = $minorGroups['JALAN NAFAS'] ?? [];
        $nafasItems = $minorGroups['PERNAFASAN'] ?? [];
        $sirkItems = $minorGroups['SIRKULASI'] ?? [];
        $lainItems = $minorGroups['KRITERIA LAIN'] ?? [];

        // Pembagian 3 kolom persis seperti formulir fisik RM 4P2
        $sirkCol1 = array_slice($sirkItems, 0, 1);
        $sirkCol2 = array_slice($sirkItems, 1);

        $lainCol2 = array_slice($lainItems, 0, 4); // SGOT/SGPT, LFG, PH, Gangguan elektrolit
        $lainCol3 = array_slice($lainItems, 4); // Status epilepsy .. Transfusi tukar (+ item tambahan jika ada)

        $logoPath = public_path('img/logo.png');
    @endphp

    <!-- KOP SURAT + KOTAK IDENTITAS PASIEN -->
    <table class="kop-table">
        <tr>
            <td style="width: 55%; padding-right: 8px;">
                <table>
                    <tr>
                        <td style="width: 44px; vertical-align: middle;">
                            @if (file_exists($logoPath))
                                <img src="{{ $logoPath }}" alt="Logo" style="width: 40px; height: auto;">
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
                            <td style="width: 54px;">No. RM</td>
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
        KRITERIA PASIEN MASUK PEDIATRIC INTENSIVE CARE UNIT (PICU)
    </div>

    <!-- BINGKAI UTAMA RM 4P2 -->
    <div class="main-frame">
        <!-- BAGIAN PENGAJUAN ATAS -->
        <div class="sec-pad">
            <div style="margin-bottom: 3px;">
                Yth. Dokter Penanggung Jawab PICU :<br>
                <strong>{{ $nmDokPj }}</strong>
                <span style="float:right;font-size:7.6px;color:#4b5563;">No. Rawat: {{ $data->no_rawat }}</span>
            </div>

            <div class="field-lbl">Bersama ini kami hadapkan pasien dengan kondisi :</div>
            <div class="field-box">{{ $data->kondisi_pasien ?: '-' }}</div>

            <div class="field-lbl">Diagnosis Medis :</div>
            <div class="field-box" style="min-height: 16px;">{{ $data->diagnosis_medis ?: '-' }}</div>

            <div style="margin-top: 2px;">
                Mohon Penatalaksanaan selanjutnya dapat dilakukan di ruang <strong>PICU</strong>.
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
                        <span style="font-size:7.2px;color:#4b5563;">Tanda tangan dan nama terang</span>
                    </td>
                </tr>
            </table>
        </div>

        <!-- HEADER PERSETUJUAN DOKTER PENANGGUNG JAWAB PICU -->
        <div class="persetujuan-hdr">
            PERSETUJUAN DOKTER PENANGGUNG JAWAB PICU
        </div>

        <!-- TABEL KRITERIA 3 KOLOM SESUAI RM 4P2 -->
        <table class="grid-3col">
            <tbody>
                <tr>
                    <!-- KOLOM 1: A. KRITERIA MAYOR + B. KRITERIA MINOR (JALAN NAFAS, PERNAFASAN, SIRKULASI ITEM 1) -->
                    <td>
                        <div class="grp-title">A. KRITERIA MAYOR</div>
                        @foreach ($mayorItems as $item)
                            @php $isChecked = in_array($item['kode_kriteria'], $kriteriaDipilih, true); @endphp
                            <table class="chk-row">
                                <tr>
                                    <td style="width: 13px;">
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

                        <div class="grp-title" style="margin-top: 6px;">B. KRITERIA MINOR</div>

                        <div class="subgrp-title">JALAN NAFAS</div>
                        @foreach ($jnItems as $item)
                            @php $isChecked = in_array($item['kode_kriteria'], $kriteriaDipilih, true); @endphp
                            <table class="chk-row">
                                <tr>
                                    <td style="width: 13px;">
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

                        <div class="subgrp-title">PERNAFASAN</div>
                        @foreach ($nafasItems as $item)
                            @php $isChecked = in_array($item['kode_kriteria'], $kriteriaDipilih, true); @endphp
                            <table class="chk-row">
                                <tr>
                                    <td style="width: 13px;">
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

                        <div class="subgrp-title">SIRKULASI</div>
                        @foreach ($sirkCol1 as $item)
                            @php $isChecked = in_array($item['kode_kriteria'], $kriteriaDipilih, true); @endphp
                            <table class="chk-row">
                                <tr>
                                    <td style="width: 13px;">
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
                            @if ($item['kode_kriteria'] === 'picu_minor_sirk_nadi')
                                <table class="nadi-tbl">
                                    <thead>
                                        <tr>
                                            <th>Usia</th>
                                            <th>Nadi (kali/menit)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1 bulan - 8 tahun</td>
                                            <td>&gt;180</td>
                                        </tr>
                                        <tr>
                                            <td>&gt;8 tahun</td>
                                            <td>&gt;160</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div style="font-size:7.1px;line-height:1.25;margin-top:2px;">
                                    Disertai <em>capillary refill time</em> &gt;3 detik, produksi urine &lt;0,5
                                    ml/KgBB/jam, tekanan darah sistolik &lt; persentil 5 sesuai usia atau &lt; 2 SD
                                </div>
                            @endif
                        @endforeach
                    </td>

                    <!-- KOLOM 2: LANJUTAN SIRKULASI + KRITERIA LAIN (BAGIAN 1) -->
                    <td>
                        @foreach ($sirkCol2 as $item)
                            @php $isChecked = in_array($item['kode_kriteria'], $kriteriaDipilih, true); @endphp
                            <table class="chk-row">
                                <tr>
                                    <td style="width: 13px;">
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

                        <div class="subgrp-title" style="margin-top: 5px;">KRITERIA LAIN</div>
                        @foreach ($lainCol2 as $item)
                            @php $isChecked = in_array($item['kode_kriteria'], $kriteriaDipilih, true); @endphp
                            <table class="chk-row">
                                <tr>
                                    <td style="width: 13px;">
                                        <span
                                            class="chk-box {{ $isChecked ? 'checked' : '' }}">{{ $isChecked ? 'V' : '' }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $labelText =
                                                $item['uraian_kriteria'] .
                                                ($item['kode_kriteria'] === 'picu_minor_lain_elektrolit' ? ' :' : '');
                                        @endphp
                                        @if ($isChecked)
                                            <strong>{{ $labelText }}</strong>
                                        @else
                                            {{ $labelText }}
                                        @endif
                                    </td>
                                </tr>
                            </table>
                            @if ($item['kode_kriteria'] === 'picu_minor_lain_elektrolit')
                                <div class="dash-item">&ndash; Hiperkalemia, Kalium darah &gt; 7 mmol/L</div>
                                <div class="dash-item">&ndash; Hipokalemia: Kalium darah &lt; 2 mmol/L</div>
                            @endif
                        @endforeach
                    </td>

                    <!-- KOLOM 3: LANJUTAN ELEKTROLIT + KRITERIA LAIN (BAGIAN 2) -->
                    <td>
                        <div class="dash-item">&ndash; Hipernatremia : natrium darah &gt;170 mmol/L</div>
                        <div class="dash-item" style="margin-bottom: 3px;">&ndash; Hiponatremia, kadar natrium darah
                            &lt;110 mmol/L</div>

                        @foreach ($lainCol3 as $item)
                            @php $isChecked = in_array($item['kode_kriteria'], $kriteriaDipilih, true); @endphp
                            <table class="chk-row">
                                <tr>
                                    <td style="width: 13px;">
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
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- BAGIAN BAWAH: ATURAN INDIKASI, KESIMPULAN PRIORITAS, KETERANGAN & TTD DPJP INTENSIF -->
        <div class="sec-pad">
            <div style="font-size: 8px; margin-bottom: 4px;">
                <strong>Keterangan :</strong> Indikasi masuk PICU jika memenuhi <strong>1 Kriteria Mayor</strong> atau
                <strong>3 Kriteria Minor</strong>
                <span style="float:right;">
                    Terpilih: <strong>{{ $data->jumlah_mayor }} Mayor</strong>, <strong>{{ $data->jumlah_minor }}
                        Minor</strong>
                    ({{ $data->memenuhi_indikasi ? 'Memenuhi Indikasi' : 'Belum Memenuhi Indikasi' }})
                </span>
            </div>

            <div style="font-size: 8.1px; font-weight: bold;">Kesimpulan prioritas pasien masuk :</div>
            <table class="kesimpulan-tbl">
                <tr>
                    @foreach ($kesimpulanOptions as $opt)
                        @php $isSel = ($data->kesimpulan_prioritas === $opt); @endphp
                        <td>
                            <span class="chk-box {{ $isSel ? 'checked' : '' }}">{{ $isSel ? 'V' : '' }}</span>
                            @if ($isSel)
                                <strong>{{ $opt }}</strong>
                            @else
                                {{ $opt }}
                            @endif
                        </td>
                    @endforeach
                </tr>
            </table>

            <div class="field-lbl">Keterangan :</div>
            <div class="field-box" style="min-height: 24px;">{{ $data->keterangan ?: '-' }}</div>

            <!-- TTD BAWAH: DPJP INTENSIF -->
            <table class="ttd-wrap">
                <tr>
                    <td style="width: 55%;"></td>
                    <td class="ttd-col">
                        Pekalongan, Tanggal {{ $tglPersetujuan }} &nbsp; Jam {{ $jamPersetujuan }} WIB<br>
                        <strong>DPJP Intensif</strong>
                        <div class="ttd-space"></div>
                        <strong>( {{ $nmDokPj }} )</strong><br>
                        <span style="font-size:7.2px;color:#4b5563;">Tanda tangan dan nama terang</span>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <!-- FOOTER RM 4P2 -->
    <table class="footer-bar">
        <tr>
            <td style="text-align: left; width: 48%;">
                Isi dengan lengkap jelas dan terbaca. &nbsp;|&nbsp; Pengisi: <strong>{{ $nmPengisi }}</strong>
            </td>
            <td style="text-align: center; width: 22%;">2023-11-1</td>
            <td style="text-align: right; width: 30%;"><strong>RM 4P2</strong></td>
        </tr>
    </table>
</body>

</html>
