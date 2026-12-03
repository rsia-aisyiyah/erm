<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Grafik Tanda Vital — {{ $regPeriksa->no_rawat }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 8mm 10mm 8mm 10mm;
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
            margin-bottom: 5px;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 4px;
        }

        .kop-title {
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 0.3px;
            color: #0f172a;
        }

        .kop-sub {
            font-size: 8.5px;
            color: #374151;
        }

        .doc-title {
            text-align: center;
            font-size: 12.5px;
            font-weight: bold;
            letter-spacing: 0.6px;
            margin: 4px 0 5px 0;
            text-transform: uppercase;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        .info-table td {
            padding: 2px 4px;
            font-size: 9px;
            vertical-align: top;
        }

        .info-lbl {
            font-weight: bold;
            color: #334155;
            white-space: nowrap;
        }

        .chart-box {
            width: 100%;
            border: 1px solid #1e293b;
            margin-bottom: 4px;
            padding: 2px;
            background: #ffffff;
        }

        .chart-img {
            width: 100%;
            height: auto;
            display: block;
        }

        .legend-bar {
            font-size: 8px;
            padding: 3px 6px;
            background: #f8fafc;
            border-top: 1px solid #cbd5e1;
        }

        .dot-nadi {
            color: #dc2626;
            font-weight: bold;
        }

        .dot-suhu {
            color: #2563eb;
            font-weight: bold;
        }

        table.ttv-tbl {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
            table-layout: fixed;
        }

        table.ttv-tbl th,
        table.ttv-tbl td {
            border: 1px solid #334155;
            padding: 2.5px 3px;
            text-align: center;
            vertical-align: middle;
            font-size: 8px;
            word-wrap: break-word;
        }

        table.ttv-tbl th.lbl-col {
            text-align: left;
            padding-left: 5px;
            background: #f1f5f9;
            font-weight: bold;
            width: 112px;
        }

        .date-even {
            background: #eff6ff;
            font-weight: bold;
            color: #1e3a8a;
        }

        .date-odd {
            background: #f8fafc;
            font-weight: bold;
            color: #0f172a;
        }

        .jam-row th {
            background: #ffffff;
            font-weight: bold;
            color: #1e293b;
        }

        .val-suhu {
            color: #1d4ed8;
            font-weight: bold;
        }

        .val-nadi {
            color: #dc2626;
            font-weight: bold;
        }

        .val-missing {
            background: #fef9c3;
            color: #854d0e;
        }

        .empty-box {
            border: 1px dashed #94a3b8;
            background: #fffbeb;
            color: #92400e;
            text-align: center;
            padding: 18px 12px;
            font-size: 10px;
            font-weight: bold;
            margin: 10px 0;
        }

        .ttd-wrap {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .ttd-wrap td {
            vertical-align: top;
            font-size: 9px;
        }

        .ttd-space {
            height: 52px;
        }
    </style>
</head>

<body>
    @php
        $nmPasien = $pasien->nm_pasien ?? '-';
        $noRm = $regPeriksa->no_rkm_medis ?? '-';
        $jk = ($pasien->jk ?? '') === 'L' ? 'Laki-laki' : (($pasien->jk ?? '') === 'P' ? 'Perempuan' : '-');
        $tglLahir = '-';
        if (!empty($pasien->tgl_lahir) && $pasien->tgl_lahir !== '0000-00-00') {
            try {
                $tglLahir = \Carbon\Carbon::parse($pasien->tgl_lahir)->format('d-m-Y');
            } catch (\Throwable $e) {
                $tglLahir = $pasien->tgl_lahir;
            }
        }
        $umur = trim(($regPeriksa->umurdaftar ?? '') . ' ' . ($regPeriksa->sttsumur ?? ''));
        $totalPages = count($pages);

        $cleanCell = function ($v): string {
            $s = trim((string) ($v ?? ''));
            return $s === '' || $s === '-' || $s === '--' ? '-' : $s;
        };

        $fmtTgl = function ($tgl): string {
            $s = substr((string) ($tgl ?? ''), 0, 10);
            $p = explode('-', $s);
            return count($p) === 3 ? "{$p[2]}-{$p[1]}-{$p[0]}" : ($s ?: '-');
        };
    @endphp

    @foreach ($pages as $pageIdx => $page)
        @if ($pageIdx > 0)
            <div class="page-break"></div>
        @endif

        <table class="kop-table">
            <tr>
                <td style="width: 48px; text-align: center; vertical-align: middle; padding-bottom: 4px;">
                    @if (file_exists(public_path('img/logo.png')))
                        <img src="{{ public_path('img/logo.png') }}" style="width: 40px; height: 40px;" alt="Logo">
                    @endif
                </td>
                <td style="text-align: center; vertical-align: middle; padding-bottom: 4px;">
                    <div class="kop-title">RUMAH SAKIT IBU DAN ANAK AISYIYAH PEKAJANGAN</div>
                    <div class="kop-sub">Jl. Raya Pekajangan No. 610, Kedungwuni, Pekalongan — Telp. (0285) 785909</div>
                </td>
                <td style="width: 110px; text-align: right; vertical-align: top; font-size: 8px; color: #475569;">
                    Hal. {{ $pageIdx + 1 }} / {{ $totalPages }}
                </td>
            </tr>
        </table>

        <table class="info-table">
            <tr>
                <td class="info-lbl" style="width: 12%;">Nama Pasien</td>
                <td style="width: 1%;">:</td>
                <td style="width: 37%;"><strong>{{ $nmPasien }}</strong> ({{ $jk }})</td>
                <td class="info-lbl" style="width: 13%;">Diagnosa Medis</td>
                <td style="width: 1%;">:</td>
                <td style="width: 36%;">{{ $diagnosaMedis }}</td>
            </tr>
            <tr>
                <td class="info-lbl">No. RM / Rawat</td>
                <td>:</td>
                <td><strong>{{ $noRm }}</strong> &nbsp;/&nbsp; {{ $regPeriksa->no_rawat }}</td>
                <td class="info-lbl">Ruang / Kamar</td>
                <td>:</td>
                <td>{{ $kamarNama }}</td>
            </tr>
            <tr>
                <td class="info-lbl">Tgl. Lahir / Umur</td>
                <td>:</td>
                <td>{{ $tglLahir }} @if ($umur !== '')
                        ({{ $umur }})
                    @endif
                </td>
                <td class="info-lbl">Dokter DPJP</td>
                <td>:</td>
                <td><strong>{{ $dokterDpjp }}</strong></td>
            </tr>
        </table>

        <div class="doc-title">GRAFIK TANDA VITAL</div>

        @if (empty($page['rows']))
            <div class="empty-box">
                Tidak ada data Tanda-Tanda Vital (TTV) yang tercatat untuk pasien ini.
            </div>
        @else
            @if (!empty($page['chartSvg']))
                <div class="chart-box">
                    <img src="{{ $page['chartSvg'] }}" class="chart-img" alt="Grafik Tanda Vital">
                    <div class="legend-bar">
                        <span class="dot-nadi">Nadi (N): 40 – 180 x/mnt (Merah)</span>
                        &nbsp;&nbsp;|&nbsp;&nbsp;
                        <span class="dot-suhu">Suhu (S): 35 – 42 °C (Biru)</span>
                    </div>
                </div>
            @endif

            <table class="ttv-tbl">
                <thead>
                    <tr>
                        <th class="lbl-col">Tanggal</th>
                        @foreach ($page['dateGroups'] as $gIdx => $g)
                            <th colspan="{{ $g['count'] }}"
                                class="{{ $gIdx % 2 === 0 ? 'date-even' : 'date-odd' }}">
                                {{ $fmtTgl($g['tgl']) }}
                            </th>
                        @endforeach
                    </tr>
                    <tr class="jam-row">
                        <th class="lbl-col">Waktu / Jam</th>
                        @foreach ($page['rows'] as $row)
                            <th>{{ substr((string) ($row['jam_rawat'] ?? '-'), 0, 5) }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th class="lbl-col" style="color: #1d4ed8;">Suhu (°C)</th>
                        @foreach ($page['rows'] as $row)
                            @php $v = $cleanCell($row['suhu_tubuh'] ?? ''); @endphp
                            <td class="{{ $v === '-' ? 'val-missing' : 'val-suhu' }}">{{ $v }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="lbl-col" style="color: #dc2626;">Nadi (x/mnt)</th>
                        @foreach ($page['rows'] as $row)
                            @php $v = $cleanCell($row['nadi'] ?? ''); @endphp
                            <td class="{{ $v === '-' ? 'val-missing' : 'val-nadi' }}">{{ $v }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="lbl-col">Pernapasan (x/mnt)</th>
                        @foreach ($page['rows'] as $row)
                            <td>{{ $cleanCell($row['respirasi'] ?? '') }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="lbl-col">Tekanan Darah</th>
                        @foreach ($page['rows'] as $row)
                            <td>{{ $cleanCell($row['tensi'] ?? '') }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="lbl-col">SpO<sup>2</sup> (%)</th>
                        @foreach ($page['rows'] as $row)
                            @php $v = $cleanCell($row['spo2'] ?? ''); @endphp
                            <td>{{ $v !== '-' ? $v . '%' : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="lbl-col">O<sup>2</sup> (L/mnt)</th>
                        @foreach ($page['rows'] as $row)
                            <td>{{ $cleanCell($row['o2'] ?? '') }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="lbl-col">GCS</th>
                        @foreach ($page['rows'] as $row)
                            <td>{{ $cleanCell($row['gcs'] ?? '') }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th class="lbl-col">Kesadaran</th>
                        @foreach ($page['rows'] as $row)
                            <td style="font-size: 7.3px;">{{ $cleanCell($row['kesadaran'] ?? '') }}</td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        @endif

        @if ($pageIdx === $totalPages - 1)
            <table class="ttd-wrap">
                <tr>
                    <td style="width: 65%; color: #475569; font-size: 8px; padding-top: 6px;">
                        Dicetak melalui ERM RSIA Aisyiyah Pekajangan pada {{ $tanggalCetak }}.
                    </td>
                    <td style="width: 35%; text-align: center;">
                        <div>Pekajangan, {{ $tanggalCetak }}</div>
                        <div style="font-weight: bold; margin-top: 2px;">Dokter Penanggung Jawab Pelayanan (DPJP)</div>
                        <div class="ttd-space"></div>
                        <div style="font-weight: bold; text-decoration: underline;">( {{ $dokterDpjp }} )</div>
                    </td>
                </tr>
            </table>
        @endif
    @endforeach
</body>

</html>
