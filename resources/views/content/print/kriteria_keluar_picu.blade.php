<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>RM 4Q2 - Checklist Pasien Keluar PICU</title>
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

        .sec-box {
            padding: 6px 8px;
            border-bottom: 1px solid #111827;
        }

        .sec-lbl {
            font-weight: bold;
            font-size: 9px;
            margin-bottom: 3px;
        }

        .diag-val {
            white-space: pre-line;
            min-height: 22px;
            font-size: 8.8px;
        }

        .cols-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            border-bottom: 1px solid #111827;
        }

        .cols-table>tbody>tr>td {
            border-right: 1px solid #111827;
            padding: 6px 6px;
            vertical-align: top;
        }

        .cols-table>tbody>tr>td:last-child {
            border-right: none;
        }

        .grp-title {
            font-weight: bold;
            font-size: 8.8px;
            margin-bottom: 4px;
            margin-top: 6px;
            text-transform: uppercase;
        }

        .grp-title.first {
            margin-top: 0;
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
            font-size: 8.2px;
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

        .ttd-wrap {
            width: 100%;
            margin-top: 6px;
        }

        .ttd-col {
            width: 46%;
            text-align: center;
            font-size: 8.8px;
        }

        .ttd-space {
            height: 38px;
        }

        .val-stamp {
            border: 1px solid #0369a1;
            background: #f0f9ff;
            color: #0c4a6e;
            padding: 4px 6px;
            border-radius: 3px;
            font-size: 8px;
            margin-top: 4px;
            text-align: left;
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
        $pasien = $data->regPeriksa->pasien ?? null;
        $noRm = $data->regPeriksa->no_rkm_medis ?? ($pasien->no_rkm_medis ?? '-');
        $nmPasien = $pasien->nm_pasien ?? '-';
        $tglLahir =
            !empty($pasien->tgl_lahir) && !str_starts_with((string) $pasien->tgl_lahir, '0000')
                ? date('d-m-Y', strtotime($pasien->tgl_lahir))
                : '-';
        $usia = $data->usia_saat_keluar ?: '-';
        $jk = strtoupper((string) ($pasien->jk ?? ''));
        $alamat = $pasien->alamat ?? '-';

        $tglKeluar = !empty($data->tanggal) ? date('d-m-Y', strtotime($data->tanggal)) : '-';
        $jamKeluar = !empty($data->jam) ? substr((string) $data->jam, 0, 5) : '-';
        $nmDokPj = $data->dokterPj->nm_dokter ?? ($data->nm_dokter_pj ?: 'dr. Sutrisno');
        $nmPengisi = $data->nm_petugas ?: $data->petugas->nama ?? ($data->nip_petugas ?: '-');

        $isValidated = $data->status_validasi_dokter === 'Telah Divalidasi Dokter';
        $nmValidator = $data->nm_dokter_validasi ?: $data->dokterValidasi->nm_dokter ?? $nmDokPj;
        $waktuValidasi = !empty($data->waktu_validasi_dokter)
            ? date('d-m-Y H:i', strtotime($data->waktu_validasi_dokter)) . ' WIB'
            : '-';

        $kriteriaDipilih =
            $data->relationLoaded('details') && $data->details->isNotEmpty()
                ? $data->details->pluck('kode_kriteria')->values()->all()
                : (is_array($data->kriteria_dipilih)
                    ? $data->kriteria_dipilih
                    : []);

        $colGroups = [1 => [], 2 => [], 3 => []];
        $kondisiLain = null;
        foreach ($catalog as $grpKey => $grpMeta) {
            $col = (int) ($grpMeta['kolom_layout'] ?? 1);
            if ($col === 4 || $grpKey === 'KONDISI_LAIN') {
                $kondisiLain = $grpMeta;
            } else {
                $colGroups[in_array($col, [1, 2, 3], true) ? $col : 1][] = $grpMeta;
            }
        }

        $logoPath = public_path('img/logo.png');
    @endphp

    <!-- KOP SURAT + IDENTITAS PASIEN -->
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
                            <div class="kop-rs">RUMAH SAKIT IBU DAN ANAK<br>AISYIYAH PEKAJANGAN – PEKALONGAN</div>
                            <div class="kop-addr">
                                Jl. Raya Pekajangan No. 610 Pekajangan, Pekalongan, 51172<br>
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
                            <td>{{ $tglLahir }} ({{ $usia }}) &nbsp;
                                <strong>{{ $jk ?: 'L/P' }}</strong>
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

    <!-- BINGKAI UTAMA RM 4Q2 -->
    <div class="main-frame">
        <div class="form-title">
            KRITERIA PASIEN KELUAR <em>PEDIATRIC INTENSIVE CARE UNIT (PICU)</em>
        </div>

        <!-- Diagnosis Medis -->
        <div class="sec-box">
            <div class="sec-lbl">Diagnosis Medis :</div>
            <div class="diag-val">{{ $data->diagnosis_medis ?: '-' }}</div>
        </div>

        <!-- Grid 3 Kolom Kriteria Klinis -->
        <table class="cols-table">
            <tbody>
                <tr>
                    @foreach ([1, 2, 3] as $colIdx)
                        <td>
                            @foreach ($colGroups[$colIdx] as $gIdx => $grp)
                                <div class="grp-title {{ $gIdx === 0 ? 'first' : '' }}">{{ $grp['judul'] }}</div>
                                @foreach ($grp['items'] as $kode => $uraian)
                                    @php $checked = in_array($kode, $kriteriaDipilih, true); @endphp
                                    <table class="chk-row">
                                        <tr>
                                            <td style="width: 15px;">
                                                <span
                                                    class="chk-box {{ $checked ? 'checked' : '' }}">{{ $checked ? 'V' : '' }}</span>
                                            </td>
                                            <td>
                                                @if ($checked)
                                                    <strong>{{ $uraian }}</strong>
                                                @else
                                                    {{ $uraian }}
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                @endforeach
                            @endforeach
                        </td>
                    @endforeach
                </tr>
            </tbody>
        </table>

        <!-- Kondisi Lain -->
        @if ($kondisiLain)
            <div class="sec-box">
                <div class="sec-lbl">{{ $kondisiLain['judul'] }}</div>
                @foreach ($kondisiLain['items'] as $kode => $uraian)
                    @php
                        $checked = in_array($kode, $kriteriaDipilih, true);
                        $isLainnya = !empty($kondisiLain['items_meta'][$kode]['has_input']) || $kode === 'kl_lainnya';
                    @endphp
                    <table class="chk-row">
                        <tr>
                            <td style="width: 15px;">
                                <span class="chk-box {{ $checked ? 'checked' : '' }}">{{ $checked ? 'V' : '' }}</span>
                            </td>
                            <td>
                                @if ($checked)
                                    <strong>{{ $uraian }}</strong>
                                    @if ($isLainnya && !empty($data->kondisi_lain_teks))
                                        : <strong>{{ $data->kondisi_lain_teks }}</strong>
                                    @endif
                                @else
                                    {{ $uraian }}@if ($isLainnya)
                                        ........................................
                                    @endif
                                @endif
                            </td>
                        </tr>
                    </table>
                @endforeach
            </div>
        @endif

        <!-- Keterangan -->
        <div class="sec-box">
            <div class="sec-lbl">Keterangan :</div>
            <div class="diag-val" style="min-height: 44px;">{{ $data->keterangan ?: '-' }}</div>
        </div>

        <!-- Kesimpulan & Tanda Tangan DPJP PJ PICU -->
        <div class="sec-box" style="border-bottom: none;">
            <div class="sec-lbl">Kesimpulan :</div>
            <div style="margin-bottom: 3px;">{{ $data->kesimpulan ?: 'Pasien dapat dipindahkan dari PICU' }}</div>
            <div style="margin-bottom: 6px;">
                Dipindahkan ke ruang :
                <strong>{{ $data->dipindahkan_ke_ruang ?: '........................................' }}</strong>
            </div>

            <table class="ttd-wrap">
                <tr>
                    <td style="width: 54%; vertical-align: bottom; padding-right: 10px;">
                        @if ($isValidated)
                            <div class="val-stamp">
                                <strong>TERVALIDASI ELEKTRONIK OLEH DOKTER</strong><br>
                                Validator: {{ $nmValidator }}<br>
                                Waktu: {{ $waktuValidasi }}
                                @if (!empty($data->catatan_validasi_dokter))
                                    <br>Catatan: {{ $data->catatan_validasi_dokter }}
                                @endif
                            </div>
                        @else
                            <div style="font-size: 8px; color: #6b7280; font-style: italic;">
                                Status Validasi Dokter: Menunggu Validasi Dokter
                            </div>
                        @endif
                    </td>
                    <td class="ttd-col">
                        Pekalongan, Tanggal {{ $tglKeluar }} &nbsp; Jam {{ $jamKeluar }} WIB<br>
                        <strong>DPJP Penanggung jawab PICU</strong>
                        <div class="ttd-space"></div>
                        <strong>( {{ $nmDokPj }} )</strong><br>
                        <span style="font-size: 7.5px; color: #4b5563;">Tanda tangan dan nama terang</span>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <!-- FOOTER RM 4Q2 -->
    <table class="footer-bar">
        <tr>
            <td style="text-align: left; width: 55%;">
                Isi dengan lengkap jelas dan terbaca. &nbsp;|&nbsp; PPA Pembuat: <strong>{{ $nmPengisi }}</strong>
            </td>
            <td style="text-align: center; width: 20%;">2023-11-1</td>
            <td style="text-align: right; width: 25%;"><strong>RM 4Q2</strong></td>
        </tr>
    </table>
</body>

</html>
