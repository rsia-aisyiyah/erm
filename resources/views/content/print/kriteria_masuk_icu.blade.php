<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>RM 4P1 - Kriteria Pasien Masuk {{ $data->kategori_unit ?: 'ICU' }}</title>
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
            border-radius: 4px;
            padding: 4px 6px;
            font-size: 8.5px;
        }
        .id-table td {
            padding: 1px 2px;
            vertical-align: top;
        }
        .main-frame {
            border: 1.2px solid #111827;
            margin-top: 6px;
        }
        .form-title {
            text-align: center;
            font-size: 11.5px;
            font-weight: bold;
            padding: 6px 8px;
            border-bottom: 1.2px solid #111827;
            background: #f3f4f6;
            letter-spacing: 0.3px;
        }
        .form-subtitle {
            font-size: 8.5px;
            font-weight: normal;
            color: #374151;
            margin-top: 2px;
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
            min-height: 26px;
            white-space: pre-line;
            font-size: 8.8px;
            margin-bottom: 6px;
        }
        .ttd-wrap {
            width: 100%;
            margin-top: 4px;
        }
        .ttd-col {
            width: 44%;
            text-align: center;
            font-size: 8.8px;
        }
        .ttd-space {
            height: 36px;
        }
        .persetujuan-hdr {
            text-align: center;
            font-size: 10px;
            font-weight: bold;
            padding: 5px 6px;
            border-top: 1.2px solid #111827;
            border-bottom: 1.2px solid #111827;
            background: #e5e7eb;
        }
        .prio-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        .prio-table th {
            border-bottom: 1px solid #111827;
            border-right: 1px solid #111827;
            padding: 5px 5px;
            font-size: 9px;
            font-weight: bold;
            text-align: center;
            background: #f9fafb;
        }
        .prio-table th:last-child,
        .prio-table td:last-child {
            border-right: none;
        }
        .prio-table th.is-selected {
            background: #111827;
            color: #ffffff;
        }
        .prio-table td {
            border-right: 1px solid #111827;
            border-bottom: 1px solid #111827;
            padding: 5px 6px;
            vertical-align: top;
            font-size: 8.2px;
            line-height: 1.3;
        }
        .prio-desc {
            font-size: 8px;
            color: #1f2937;
            margin-bottom: 5px;
            text-align: justify;
        }
        .chk-row {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 3px;
        }
        .chk-row td {
            border: none !important;
            padding: 1px 0 !important;
            vertical-align: top;
            font-size: 8.1px;
            line-height: 1.28;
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
        .exception-note {
            font-size: 8.3px;
            font-style: italic;
            margin-bottom: 6px;
            padding: 4px 6px;
            background: #f9fafb;
            border: 0.7px dashed #6b7280;
        }
        .footer-bar {
            width: 100%;
            margin-top: 5px;
            font-size: 8px;
            color: #374151;
        }
    </style>
</head>
<body>
@php
    $unit = strtoupper($data->kategori_unit ?: 'ICU');
    $unitFullMap = [
        'NICU' => 'NEONATAL INTENSIVE CARE UNIT (NICU)',
        'PICU' => 'PEDIATRIC INTENSIVE CARE UNIT (PICU)',
        'ICU'  => 'INTENSIVE CARE UNIT (ICU)',
    ];
    $unitFull = $unitFullMap[$unit] ?? 'INTENSIVE CARE UNIT (ICU)';

    $pasien = $data->regPeriksa->pasien ?? null;
    $noRm = $data->regPeriksa->no_rkm_medis ?? ($pasien->no_rkm_medis ?? '-');
    $nmPasien = $pasien->nm_pasien ?? '-';
    $tglLahir = (!empty($pasien->tgl_lahir) && !str_starts_with((string) $pasien->tgl_lahir, '0000'))
        ? date('d-m-Y', strtotime($pasien->tgl_lahir))
        : '-';
    $usia = $data->usia_saat_masuk ?: '-';
    $jk = strtoupper((string) ($pasien->jk ?? ''));
    $alamat = $pasien->alamat ?? '-';

    $tglPengajuan = !empty($data->tanggal) ? date('d-m-Y', strtotime($data->tanggal)) : '-';
    $jamPengajuan = !empty($data->jam) ? substr((string) $data->jam, 0, 5) : '-';
    $nmDokPengaju = $data->dokterPengaju->nm_dokter ?? ($data->nm_dokter_pengaju ?: '-');

    $tglPersetujuan = !empty($data->tanggal_persetujuan) ? date('d-m-Y', strtotime($data->tanggal_persetujuan)) : $tglPengajuan;
    $jamPersetujuan = !empty($data->jam_persetujuan) ? substr((string) $data->jam_persetujuan, 0, 5) : $jamPengajuan;
    $nmDokPj = $data->dokterPj->nm_dokter ?? ($data->nm_dokter_pj ?: 'dr. Sutrisno');
    $nmPengisi = $data->nm_petugas ?: ($data->petugas->nama ?? ($data->nip_petugas ?: '-'));

    $prioDipilih = (int) ($data->prioritas ?: 1);
    $kriteriaDipilih = ($data->relationLoaded('details') && $data->details->isNotEmpty())
        ? $data->details->pluck('kode_kriteria')->values()->all()
        : (is_array($data->kriteria_dipilih) ? $data->kriteria_dipilih : []);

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
                        <div class="kop-rs">RUMAH SAKIT IBU DAN ANAK<br>AISYIYAH PEKAJANGAN</div>
                        <div class="kop-addr">
                            Jl. Raya Pekajangan No. 610 Pekajangan, Pekalongan 51172<br>
                            Telp. (0285) 785909 &bull; Email: pekajangan@rsiaaisyiyah.com<br>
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
                        <td style="width: 58px;">No. RM</td>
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
                        <td>{{ $tglLahir }} &nbsp;(Usia: <strong>{{ $usia }}</strong>)</td>
                    </tr>
                    <tr>
                        <td>L / P</td>
                        <td>:</td>
                        <td>
                            @if ($jk === 'L')
                                <strong><u>Laki-laki (L)</u></strong> / <span style="color:#9ca3af;">P</span>
                            @elseif ($jk === 'P')
                                <span style="color:#9ca3af;">L</span> / <strong><u>Perempuan (P)</u></strong>
                            @else
                                L / P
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

<!-- BINGKAI UTAMA RM 4P1 -->
<div class="main-frame">
    <!-- JUDUL FORMULIR -->
    <div class="form-title">
        KRITERIA PASIEN MASUK {{ $unitFull }}
        <div class="form-subtitle">
            No. Rawat: {{ $data->no_rawat }}
        </div>
    </div>

    <!-- BAGIAN PENGAJUAN ATAS -->
    <div class="sec-pad">
        <div class="field-lbl">Bersama ini kami hadapkan pasien dengan kondisi :</div>
        <div class="field-box">{{ $data->kondisi_pasien ?: '-' }}</div>

        <div class="field-lbl">Diagnosis Medis :</div>
        <div class="field-box" style="min-height: 20px;">{{ $data->diagnosis_medis ?: '-' }}</div>

        <div style="margin-top: 2px;">
            Mohon Penatalaksanaan selanjutnya dapat dilakukan di ruang <strong>{{ $unit }}</strong>.
        </div>

        <!-- TTD ATAS (DOKTER PENGAJU / DPJP / DOKTER JAGA) -->
        <table class="ttd-wrap">
            <tr>
                <td style="width: 56%;"></td>
                <td class="ttd-col">
                    Pekalongan, Tanggal {{ $tglPengajuan }} &nbsp; Jam {{ $jamPengajuan }} WIB<br>
                    <strong>Dokter Pengaju</strong>
                    <div class="ttd-space"></div>
                    <strong>( {{ $nmDokPengaju }} )</strong>
                </td>
            </tr>
        </table>
    </div>

    <!-- BAGIAN PERSETUJUAN PJ ICU: TABEL PRIORITAS 1 / 2 / 3 -->
    <div class="persetujuan-hdr">
        PERSETUJUAN DOKTER PENANGGUNG JAWAB {{ $unit }}
        (PRIORITAS {{ $prioDipilih }} DIPILIH)
    </div>

    <table class="prio-table">
        <thead>
            <tr>
                @foreach ($catalog as $pKey => $pMeta)
                    <th class="{{ $pKey === $prioDipilih ? 'is-selected' : '' }}">
                        @if ($pKey === $prioDipilih)
                            [V] {{ $pMeta['judul'] }} (DIPILIH)
                        @else
                            {{ $pMeta['judul'] }}
                        @endif
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            <tr>
                @foreach ($catalog as $pKey => $pMeta)
                    <td>
                        <div class="prio-desc">{{ $pMeta['deskripsi'] }}</div>
                        @foreach ($pMeta['items'] as $itemKey => $itemLabel)
                            @php
                                $isChecked = ($pKey === $prioDipilih) && in_array($itemKey, $kriteriaDipilih, true);
                            @endphp
                            <table class="chk-row">
                                <tr>
                                    <td style="width: 15px;">
                                        <span class="chk-box {{ $isChecked ? 'checked' : '' }}">{{ $isChecked ? 'V' : '' }}</span>
                                    </td>
                                    <td>
                                        @if ($isChecked)
                                            <strong>{{ $itemLabel }}</strong>
                                        @else
                                            {{ $itemLabel }}
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        @endforeach
                    </td>
                @endforeach
            </tr>
        </tbody>
    </table>

    <!-- BAGIAN BAWAH: PENGECUALIAN (*), KETERANGAN FREE TEXT & TTD PJ ICU -->
    <div class="sec-pad">
        <div class="exception-note">
            <strong>*) Pengecualian :</strong> pasien memenuhi kriteria masuk tetapi menolak tunjangan hidup
            yang agresif (DNR), pasien dalam keadaan vegetative, permanen, pasien yang dipastikan mati batang otak.
        </div>

        <div class="field-lbl">Keterangan :</div>
        <div class="field-box" style="min-height: 36px;">{{ $data->keterangan ?: '-' }}</div>

        <!-- TTD BAWAH: PJ ICU / DPJP INTENSIF -->
        <table class="ttd-wrap">
            <tr>
                <td style="width: 56%;"></td>
                <td class="ttd-col">
                    Pekalongan, Tanggal {{ $tglPersetujuan }} &nbsp; Jam {{ $jamPersetujuan }} WIB<br>
                    <strong>DPJP Intensif / PJ {{ $unit }}</strong>
                    <div class="ttd-space"></div>
                    <strong>( {{ $nmDokPj }} )</strong>
                </td>
            </tr>
        </table>
    </div>
</div>

<!-- FOOTER RM 4P1 -->
<table class="footer-bar">
    <tr>
        <td style="text-align: left;">
            Isi dengan lengkap jelas dan terbaca. &nbsp;|&nbsp; Pengisi Permohonan: <strong>{{ $nmPengisi }}</strong>
        </td>
        <td style="text-align: right;"><strong>RM 4P1</strong></td>
    </tr>
</table>
</body>
</html>
