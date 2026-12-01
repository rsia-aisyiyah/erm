@extends('content.print.main')

@section('content')
    <style>
        @page {
            margin: 14px 18px 18px 18px;
            size: A4 landscape;
        }

        body {
            font-family: Arial, Helvetica, 'DejaVu Sans', sans-serif;
            font-size: 8.5px;
            line-height: 1.25;
            color: #111;
        }

        /* Kop & Identitas Pasien */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #000;
            margin-bottom: 0;
        }

        .kop-table td {
            vertical-align: middle;
            padding: 4px 7px;
        }

        .pasien-box-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8.5px;
        }

        .pasien-box-table td {
            padding: 1.5px 3px;
            vertical-align: top;
        }

        .doc-title-bar {
            width: 100%;
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            padding: 4px 6px;
            border-left: 1px solid #000;
            border-right: 1px solid #000;
            border-bottom: 1px solid #000;
            background-color: #f1f5f9;
            letter-spacing: 0.5px;
        }

        .pasien-meta-bar {
            width: 100%;
            border-collapse: collapse;
            border-left: 1px solid #000;
            border-right: 1px solid #000;
            border-bottom: 1px solid #000;
            margin-bottom: 10px;
            font-size: 8.5px;
            background-color: #fafafa;
        }

        .pasien-meta-bar td {
            padding: 3px 6px;
            border-right: 1px solid #cbd5e1;
            vertical-align: top;
        }

        .pasien-meta-bar td:last-child {
            border-right: none;
        }

        /* Blok Kantong Dinamis */
        .kantong-section {
            margin-bottom: 12px;
            border: 1px solid #000;
        }

        .kantong-header-bar {
            width: 100%;
            border-collapse: collapse;
            background-color: #e2e8f0;
            border-bottom: 1px solid #000;
        }

        .kantong-header-bar td {
            padding: 4px 7px;
            vertical-align: middle;
        }

        .kantong-meta-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #f8fafc;
            border-bottom: 1px solid #000;
            font-size: 8px;
        }

        .kantong-meta-table td {
            padding: 3px 7px;
            border-right: 1px solid #cbd5e1;
            vertical-align: top;
        }

        .kantong-meta-table td:last-child {
            border-right: none;
        }

        /* Tabel Observasi Dinamis */
        .obs-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
        }

        .obs-table thead {
            display: table-header-group;
        }

        .obs-table tr {
            page-break-inside: avoid;
        }

        .obs-table th,
        .obs-table td {
            border: 1px solid #334155;
            padding: 3.5px 4.5px;
            vertical-align: top;
        }

        .obs-table th {
            background-color: #f1f5f9;
            text-align: center;
            font-weight: bold;
            font-size: 7.5px;
            text-transform: uppercase;
            color: #0f172a;
        }

        .obs-table tbody tr:nth-child(even) {
            background-color: #fcfcfc;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 1.5px 5px;
            border-radius: 3px;
            font-size: 7.5px;
            font-weight: bold;
            border: 1px solid transparent;
        }

        .badge-dark {
            background-color: #1e293b;
            color: #fff;
        }

        .badge-primary {
            background-color: #dbeafe;
            color: #1e40af;
            border-color: #93c5fd;
        }

        .badge-success {
            background-color: #dcfce7;
            color: #166534;
            border-color: #86efac;
        }

        .badge-warning {
            background-color: #fef9c3;
            color: #854d0e;
            border-color: #fde047;
        }

        .badge-danger {
            background-color: #fee2e2;
            color: #991b1b;
            border-color: #fca5a5;
        }

        .badge-light {
            background-color: #ffffff;
            color: #1e293b;
            border-color: #94a3b8;
        }

        .reaksi-pill {
            display: inline-block;
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #f87171;
            padding: 0.5px 4px;
            border-radius: 2px;
            font-size: 7.5px;
            font-weight: bold;
            margin-right: 2px;
            margin-bottom: 2px;
        }

        /* Blok Tanda Tangan QR Code */
        .sign-table {
            width: 100%;
            border-collapse: collapse;
            border-top: 1px solid #000;
            page-break-inside: avoid;
        }

        .sign-table td {
            padding: 5px 7px;
            vertical-align: middle;
        }

        .doc-footer {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            font-size: 7.5px;
            color: #475569;
        }
    </style>

    @php
        $pasien = $regPeriksa->pasien ?? null;
        $golPasien = $pasien->gol_darah ?? '-';
        $jkText = ($pasien->jk ?? '') == 'L' ? 'Laki-Laki' : (($pasien->jk ?? '') == 'P' ? 'Perempuan' : '-');
        $tglLahir = !empty($pasien->tgl_lahir) ? date('d-m-Y', strtotime($pasien->tgl_lahir)) : '-';
        $ruangDisplay = $kamar->kamar->bangsal->nm_bangsal ?? ($kamar->kd_kamar ?? 'Rawat Inap');
        $diagnosaAwal = $kamar->diagnosa_awal ?? ($regPeriksa->diagnosa_awal ?? '-');

        $alamat = $pasien->alamat ?? '-';
        if (!empty($pasien->kel->nm_kel)) {
            $alamat .= ', ' . $pasien->kel->nm_kel;
        }
        if (!empty($pasien->kec->nm_kec)) {
            $alamat .= ', ' . $pasien->kec->nm_kec;
        }
        if (!empty($pasien->kab->nm_kab)) {
            $alamat .= ', ' . $pasien->kab->nm_kab;
        }
    @endphp

    <!-- KOP RSIA & IDENTITAS PASIEN -->
    <table class="kop-table">
        <tr>
            <td style="width: 55%; border-right: 1px solid #000;">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="width: 54px; padding: 0 6px 0 0; vertical-align: middle;">
                            <img src="{{ asset('img/logo.png') }}" width="50px" alt="Logo">
                        </td>
                        <td style="padding: 0; vertical-align: middle;">
                            <strong style="font-size: 10.5px; color: #0f172a;">RUMAH SAKIT IBU DAN ANAK AISYIYAH</strong><br>
                            <strong style="font-size: 10px; color: #0f172a;">PEKAJANGAN - PEKALONGAN</strong><br>
                            <span style="font-size: 7.5px; color: #334155;">Jl. Raya Pekajangan No. 610 Pekajangan -
                                Pekalongan, 51172</span><br>
                            <span style="font-size: 7.5px; color: #334155;">Telp. (0285) 785909 &bull; Email:
                                pekajangan@rsiaaisyiyah.com &bull; Website: www.rsiaaisyiyah.com</span>
                        </td>
                    </tr>
                </table>
            </td>
            <td style="width: 45%; padding: 3px 7px;">
                <table class="pasien-box-table">
                    <tr>
                        <td style="width: 72px; font-weight: bold;">Nama Pasien</td>
                        <td style="width: 6px;">:</td>
                        <td><strong style="font-size: 9.5px;">{{ $pasien->nm_pasien ?? '-' }}</strong></td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">No. RM / Rawat</td>
                        <td>:</td>
                        <td style="">
                            <strong>{{ $regPeriksa->no_rkm_medis ?? '-' }}</strong> &bull;
                            {{ $regPeriksa->no_rawat ?? '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Tgl. Lahir / JK</td>
                        <td>:</td>
                        <td>{{ $tglLahir }} ({{ $jkText }}) &bull; <strong>Gol. Darah:
                                {{ $golPasien }}</strong></td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold;">Ruang / Kelas</td>
                        <td>:</td>
                        <td>{{ $ruangDisplay }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- JUDUL LAPORAN -->
    <div class="">
        <table class="doc-title-bar">
            <th>LAPORAN MONITORING TRANSFUSI DARAH / PRODUK DARAH [RM. 60]</th>
        </table>
    </div>

    <!-- RINGKASAN KLINIS PASIEN -->
    <table class="pasien-meta-bar">
        <tr>
            <td style="width: 28%;">
                <strong style="color: #475569;">Dokter DPJP:</strong><br>
                <strong>{{ $regPeriksa->dokter->nm_dokter ?? '-' }}</strong>
            </td>
            <td style="width: 30%;">
                <strong style="color: #475569;">Diagnosis Awal:</strong><br>
                {{ $diagnosaAwal }}
            </td>
            <td style="width: 30%;">
                <strong style="color: #475569;">Alamat Pasien:</strong><br>
                {{ $alamat }}
            </td>
            <td style="width: 12%; text-align: center;">
                <strong style="color: #475569;">Total Kantong:</strong><br>
                <span class="badge badge-dark">{{ $daftarKantong->count() }} Kantong</span>
            </td>
        </tr>
    </table>

    <!-- DAFTAR KANTONG & RIWAYAT OBSERVASI DINAMIS -->
    @foreach ($daftarKantong as $kantong)
        @php
            $details = $kantong->details ?? collect();

            $p1Nama = $kantong->petugas1->nama ?? ($kantong->petugas_1 ?? '-');
            $p1Nip = $kantong->petugas_1 ?? '-';
            $p2Nama = $kantong->petugas2->nama ?? ($kantong->petugas_2 ?? '-');
            $p2Nip = $kantong->petugas_2 ?? '-';
            $penerimaNama = $kantong->penerima->nama ?? $kantong->penerima_darah ?: '-';

            $tglPenyerahan = $kantong->waktu_penyerahan
                ? date('d-m-Y H:i', strtotime($kantong->waktu_penyerahan))
                : '-';
            $tglMulai = $kantong->waktu_transfusi ? date('d-m-Y H:i', strtotime($kantong->waktu_transfusi)) : '-';
            $tglExp = $kantong->tgl_kadaluarsa ? date('d-m-Y', strtotime($kantong->tgl_kadaluarsa)) : '-';

            $golDarahDisplay =
                !empty($kantong->golongan_darah) && $kantong->golongan_darah !== '-'
                    ? $kantong->golongan_darah
                    : $golPasien;

            // Timestamp penginputan & double check untuk QR Code
            $tglBuat = $kantong->created_at ? $kantong->created_at->format('d-m-Y H:i:s') : date('d-m-Y H:i:s');
            $tglDoubleCheck = $kantong->updated_at ? $kantong->updated_at->format('d-m-Y H:i:s') : $tglBuat;

            $qrTextPetugas = "Telah dibuat dan ditandatangani secara elektronik oleh {$p1Nama} (NIP. {$p1Nip}) pada {$tglBuat} dan telah dikonfirmasi/double check oleh {$p2Nama} (NIP. {$p2Nip}) pada {$tglDoubleCheck}";

            // Validasi & Konfirmasi Dokter DPJP
            $drNama = $kantong->dokterKonfirmasi->nm_dokter ?? ($regPeriksa->dokter->nm_dokter ?? '-');
            $drKd = $kantong->kd_dokter_konfirmasi ?? ($regPeriksa->kd_dokter ?? '-');
            $isDrConfirmed = $kantong->status_konfirmasi_dokter === 'Telah Dikonfirmasi Dokter';
            $tglKonfirmasiDr = $kantong->waktu_konfirmasi_dokter
                ? date('d-m-Y H:i:s', strtotime($kantong->waktu_konfirmasi_dokter))
                : '-';

            $qrTextDokter = "Telah dilaporkan dan dikonfirmasi secara elektronik oleh Dokter DPJP: {$drNama} ({$drKd}) pada {$tglKonfirmasiDr}";
        @endphp

        <div class="kantong-section">
            <!-- Header Kantong -->
            <table class="kantong-header-bar">
                <tr>
                    <td style="text-align: left;">
                        <span class="badge badge-danger" style="font-size: 8.5px;">TRANSFUSI
                            KE-{{ $kantong->transfusi_ke }}</span>
                        &nbsp;<strong style="font-size: 9.5px; ">No. Kantong: #{{ $kantong->no_kantong }}</strong>
                        &nbsp;&bull;&nbsp;<span class="badge badge-light">{{ $kantong->jenis_darah }}</span>
                        &nbsp;<span class="badge badge-danger">Gol: {{ $golDarahDisplay }} (Rh
                            {{ $kantong->rhesus }})</span>
                    </td>
                    <td style="text-align: right;">
                        Status Transfusi:
                        @if ($kantong->status === 'Selesai')
                            <span class="badge badge-success">SELESAI</span>
                        @elseif($kantong->status === 'Dihentikan Reaksi')
                            <span class="badge badge-danger">DIHENTIKAN REAKSI</span>
                        @else
                            <span class="badge badge-primary">BERJALAN</span>
                        @endif
                        &nbsp;
                        @if ($isDrConfirmed)
                            <span class="badge badge-success m-0">DIKONFIRMASI DPJP</span>
                        @else
                            <span class="badge badge-warning m-0">MENUNGGU KONFIRMASI DPJP</span>
                        @endif
                    </td>
                </tr>
            </table>

            <!-- Metadata Kantong -->
            <table class="kantong-meta-table">
                <tr>
                    <td style="width: 18%;">
                        <strong style="color: #475569;">Waktu Mulai Transfusi:</strong><br>
                        <strong>{{ $tglMulai }} WIB</strong>
                    </td>
                    <td style="width: 14%;">
                        <strong style="color: #475569;">Tgl. Kadaluarsa:</strong><br>
                        {{ $tglExp }}
                    </td>
                    <td style="width: 20%;">
                        <strong style="color: #475569;">Waktu Penyerahan BDRS:</strong><br>
                        {{ $tglPenyerahan }}
                    </td>
                    <td style="width: 20%;">
                        <strong style="color: #475569;">Penerima Darah:</strong><br>
                        {{ $penerimaNama }}
                    </td>
                    <td style="width: 28%;">
                        <strong style="color: #475569;">Perawat Pelaksana (Double Check):</strong><br>
                        1. {{ $p1Nama }} &nbsp;|&nbsp; 2. {{ $p2Nama }}
                    </td>
                </tr>
            </table>

            <!-- Tabel Observasi Berkala Dinamis (Mencetak Semua Baris Observasi Secara Kronologis) -->
            <table class="obs-table">
                <thead>
                    <tr>
                        <th style="width: 22px;">No</th>
                        <th style="width: 78px;">Waktu Monitoring</th>
                        <th style="width: 92px;">Tahap Observasi</th>
                        <th style="width: 66px;">Keadaan Umum</th>
                        <th style="width: 44px;">Suhu (°C)</th>
                        <th style="width: 46px;">Nadi (x/m)</th>
                        <th style="width: 58px;">TD (mmHg)</th>
                        <th style="width: 42px;">RR (x/m)</th>
                        <th style="width: 72px;">Vol &amp; Warna Urin</th>
                        <th style="width: 145px;">Gejala &amp; Tanda Reaksi</th>
                        <th>Evaluasi / Tindakan &amp; Lapor DPJP</th>
                        <th style="width: 88px;">Perawat Pemantau</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($details as $idx => $obs)
                        @php
                            $tglMon = $obs->tgl_monitoring ? date('d-m-Y H:i', strtotime($obs->tgl_monitoring)) : '-';
                            $perawatObs = $obs->petugas->nama ?? ($obs->nip_petugas ?? '-');

                            $urinParts = [];
                            if (!empty($obs->volume_urin)) {
                                $urinParts[] = $obs->volume_urin . ' ml';
                            }
                            if (!empty($obs->warna_urin)) {
                                $urinParts[] = $obs->warna_urin;
                            }

                            $reaksiList = [];
                            if ($obs->reaksi_urtikaria == '1') {
                                $reaksiList[] = 'Urtikaria';
                            }
                            if ($obs->reaksi_demam == '1') {
                                $reaksiList[] = 'Demam';
                            }
                            if ($obs->reaksi_gatal == '1') {
                                $reaksiList[] = 'Gatal';
                            }
                            if ($obs->reaksi_takikardi == '1') {
                                $reaksiList[] = 'Takikardi';
                            }
                            if ($obs->reaksi_nyeri_dada == '1') {
                                $reaksiList[] = 'Nyeri Dada';
                            }
                            if ($obs->reaksi_nyeri_kepala == '1') {
                                $reaksiList[] = 'Nyeri Kepala';
                            }
                            if ($obs->reaksi_syok == '1') {
                                $reaksiList[] = 'Syok**';
                            }
                            if ($obs->reaksi_sesak_napas == '1') {
                                $reaksiList[] = 'Sesak Napas**';
                            }
                            if ($obs->reaksi_hematuria == '1') {
                                $reaksiList[] = 'Hematuria**';
                            }
                            if (!empty($obs->gejala_lain)) {
                                $reaksiList[] = $obs->gejala_lain;
                            }
                        @endphp
                        <tr>
                            <td style="text-align: center; ">{{ $idx + 1 }}</td>
                            <td style="text-align: center;">
                                <strong>{{ $tglMon }}</strong>
                            </td>
                            <td><strong>{{ $obs->waktu_observasi }}</strong></td>
                            <td style="text-align: center;">{{ $obs->keadaan_umum ?: '-' }}</td>
                            <td style="text-align: center;">{{ $obs->suhu ? $obs->suhu : '-' }}</td>
                            <td style="text-align: center;">{{ $obs->nadi ?: '-' }}</td>
                            <td style="text-align: center;">{{ $obs->tensi ?: '-' }}</td>
                            <td style="text-align: center;">{{ $obs->respirasi ?: '-' }}</td>
                            <td style="text-align: center;">{{ count($urinParts) ? implode(' / ', $urinParts) : '-' }}</td>
                            <td>
                                @if (count($reaksiList) > 0)
                                    <ul type="disc" style="margin-left: 6px;padding:0">
                                        @foreach ($reaksiList as $r)
                                            <li style="color: #c20f08; font-weight: bold;">{{ $r }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span style="color: #166534; font-weight: bold;">Aman (Tidak Ada Reaksi)</span>
                                @endif
                            </td>
                            <td>
                                {{ $obs->keterangan_evaluasi ?: '-' }}
                                @if (($obs->lapor_dokter ?? '') === 'Sudah')
                                    <br>
                                    <span style="font-size: 7px; color: #1e40af; font-weight: bold;">
                                        &bull; Dilaporkan ke
                                        DPJP{{ $obs->waktu_lapor ? ' (' . date('d-m-Y H:i', strtotime($obs->waktu_lapor)) . ')' : '' }}
                                    </span>
                                @endif
                            </td>
                            <td><strong>{{ $perawatObs }}</strong></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" style="text-align: center; color: #64748b; padding: 8px;">
                                <em>Belum ada catatan pemantauan observasi klinis berkala untuk kantong darah ini.</em>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- BLOK PENGESAHAN QR CODE PETUGAS (DOUBLE CHECK) & VALIDASI DOKTER DPJP -->
            <table class="sign-table">
                <tr>
                    <!-- Kiri: QR Code Perawat Pelaksana & Double Check -->
                    <td style="width: 50%; border-right: 1px solid #000;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="width: 58px; padding: 0; text-align: center; vertical-align: middle;">
                                    <img src="data:image/png;base64,{!! DNS2D::getBarcodePNG($qrTextPetugas, 'QRCODE', 2.3, 2.3) !!}" height="52" width="52"
                                        style="border: 1px solid #cbd5e1; padding: 1px;" alt="QR Petugas" />
                                </td>
                                <td style="padding: 0 0 0 8px; vertical-align: middle; font-size: 8px;">
                                    <strong style="color: #0f172a;">VERIFIKASI ELEKTRONIK PETUGAS (DOUBLE
                                        CHECK)</strong><br>
                                    1. Pelaksana: <strong>{{ $p1Nama }}</strong> (NIP. {{ $p1Nip }})<br>
                                    2. Double Check: <strong>{{ $p2Nama }}</strong> (NIP. {{ $p2Nip }})<br>
                                    <span style="font-size: 7px; color: #475569;">
                                        Dibuat &amp; dikonfirmasi secara elektronik &bull; {{ $tglBuat }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </td>

                    <!-- Kanan: Validasi & Konfirmasi Dokter DPJP -->
                    <td style="width: 50%; background-color: #fcfcfc;">
                        @if ($isDrConfirmed)
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td style="width: 58px; padding: 0; text-align: center; vertical-align: middle;">
                                        <img src="data:image/png;base64,{!! DNS2D::getBarcodePNG($qrTextDokter, 'QRCODE', 2.3, 2.3) !!}" height="52"
                                            width="52" style="border: 1px solid #cbd5e1; padding: 1px;"
                                            alt="QR Dokter" />
                                    </td>
                                    <td style="padding: 0 0 0 8px; vertical-align: middle; font-size: 8px;">
                                        <strong style="color: #1e3a8a;">STATUS TELAH DIKONFIRMASI DOKTER DPJP</strong><br>
                                        Dokter DPJP: <strong>{{ $drNama }}</strong><br>
                                        <span style="font-size: 7px; color: #166534; font-weight: bold;">
                                            Status transfusi telah dilaporkan &amp; dikonfirmasi DPJP pada
                                            {{ $tglKonfirmasiDr }}
                                        </span>
                                        @if (!empty($kantong->catatan_dokter))
                                            <br><span style="font-size: 7.5px; color: #1e293b; font-style: italic;">Catatan
                                                DPJP: "{{ $kantong->catatan_dokter }}"</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        @else
                            <div style="padding: 4px 2px; font-size: 8px;">
                                <strong style="color: #b45309;">MENUNGGU KONFIRMASI DOKTER DPJP</strong><br>
                                Dokter DPJP: <strong>{{ $drNama }}</strong><br>
                                <span style="font-size: 7px; color: #64748b; font-style: italic;">
                                    Status monitoring transfusi belum dikonfirmasi secara elektronik oleh Dokter DPJP.
                                </span>
                            </div>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    @endforeach

    <!-- CATATAN KAKI & METADATA CETAK -->
    <table class="doc-footer">
        <tr>
            <td style="width: 55%; text-align: left;">
                <span>**) Gejala reaksi berat (Syok, Sesak Napas, Hematuria): segera hentikan transfusi &amp; hubungi
                    DPJP/Dokter jaga.</span>
            </td>
            <td style="width: 45%; text-align: right;">
                <em>Dicetak dari ERM RSIA Aisyiyah Pekajangan pada {{ date('d-m-Y H:i:s') }}</em> &nbsp;|&nbsp; <strong
                    style="color: #000; font-size: 9px;">RM. 60</strong>
            </td>
        </tr>
    </table>
@endsection
