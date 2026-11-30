@extends('content.print.main')

@section('content')
    <style>
        @page {
            margin: 10px 18px 10px 18px;
            size: A4 landscape;
        }

        body {
            font-family: Arial, Helvetica, 'DejaVu Sans', sans-serif;
            font-size: 8.5px;
            line-height: 1.2;
            color: #000;
        }

        .rm-page {
            width: 100%;
            page-break-after: always;
        }

        .rm-page:last-child {
            page-break-after: avoid;
        }

        /* Tabel Kop & Identitas */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #000;
            margin-bottom: 0px;
        }

        .kop-table td {
            vertical-align: middle;
            padding: 3px 6px;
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

        /* Judul Dokumen */
        .rm-title-box {
            width: 100%;
            text-align: center;
            font-size: 11px;
            font-weight: bold;
            padding: 4px;
            border-left: 1px solid #000;
            border-right: 1px solid #000;
            border-bottom: 1px solid #000;
            background-color: #f8fafc;
            letter-spacing: 0.5px;
        }

        /* Subheader Data Transfusi (2 Kolom) */
        .sub-header-table {
            width: 100%;
            border-collapse: collapse;
            border-left: 1px solid #000;
            border-right: 1px solid #000;
            border-bottom: 1px solid #000;
            font-size: 8.5px;
        }

        .sub-header-table td {
            padding: 2.5px 6px;
            vertical-align: top;
        }

        /* Tabel Utama Matriks RM.60 */
        .matrix-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #000;
            margin-top: 0px;
            font-size: 8px;
        }

        .matrix-table th,
        .matrix-table td {
            border: 1px solid #000;
            padding: 2.5px 4px;
            vertical-align: top;
        }

        .matrix-table th {
            text-align: center;
            font-weight: bold;
            background-color: #f1f5f9;
        }

        .col-kondisi {
            width: 16%;
            font-weight: bold;
            background-color: #f8fafc;
            vertical-align: middle !important;
        }

        .col-stage {
            width: 21%;
            text-align: center;
        }

        .col-stage-header {
            font-weight: bold;
            font-size: 8.5px;
        }

        .col-stage-jam {
            font-size: 7.5px;
            color: #333;
            font-family: monospace;
            display: block;
            margin-top: 1px;
        }

        /* Box Gejala Reaksi Transfusi */
        .reaksi-cell-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 7.5px;
            text-align: left;
        }

        .reaksi-cell-table td {
            border: none !important;
            padding: 1px 2px;
            vertical-align: top;
        }

        .reaksi-active {
            font-weight: bold;
            color: #b91c1c;
            background-color: #fee2e2;
            padding: 0.5px 2px;
            border-radius: 2px;
            border: 1px solid #f87171;
            display: inline-block;
        }

        .reaksi-inactive {
            color: #475569;
        }

        .reaksi-circle {
            border: 1.5px solid #dc2626;
            border-radius: 4px;
            padding: 0.5px 3px;
            font-weight: bold;
            color: #dc2626;
            display: inline-block;
        }

        /* QR Code & Signatures */
        .qr-wrapper {
            text-align: center;
            padding: 2px;
        }

        .footer-note-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 3px;
            font-size: 7.5px;
        }

        .footer-note-table td {
            padding: 1px;
            vertical-align: top;
        }
    </style>

    @foreach ($daftarKantong as $kantongIdx => $kantong)
        @php
            $details = $kantong->details ?? collect();

            // Mapping per tahap observasi sesuai form RM.60
            $obsSebelum = $details->firstWhere('waktu_observasi', 'Sebelum Transfusi');
            $obs15m     = $details->firstWhere('waktu_observasi', '15-30 Menit Transfusi');
            $obs2h      = $details->firstWhere('waktu_observasi', '2 Jam Transfusi');
            $obs2hPost  = $details->firstWhere('waktu_observasi', '2 Jam Pasca Transfusi');

            $stages = [
                [
                    'key'    => 'sebelum',
                    'title'  => 'SEBELUM TRANSFUSI *)',
                    'obs'    => $obsSebelum,
                ],
                [
                    'key'    => '15m',
                    'title'  => '15-30 Menit TRANSFUSI',
                    'obs'    => $obs15m,
                ],
                [
                    'key'    => '2h',
                    'title'  => '2 Jam TRANSFUSI',
                    'obs'    => $obs2h,
                ],
                [
                    'key'    => '2hPost',
                    'title'  => '2 JAM PASCA TRANSFUSI',
                    'obs'    => $obs2hPost,
                ],
            ];

            // Petugas Pelaksana (Double Check)
            $p1Nama = $kantong->petugas1->nama ?? $kantong->petugas_1 ?? '-';
            $p1Nip  = $kantong->petugas_1 ?? '-';
            $p2Nama = $kantong->petugas2->nama ?? $kantong->petugas_2 ?? '-';
            $p2Nip  = $kantong->petugas_2 ?? '-';

            // Timestamp penginputan & double check
            $tglBuat = $kantong->created_at ? $kantong->created_at->format('d-m-Y H:i:s') : date('d-m-Y H:i:s');
            $tglDoubleCheck = $kantong->updated_at ? $kantong->updated_at->format('d-m-Y H:i:s') : $tglBuat;

            // QR Code Text Petugas Transfusi Sesuai Permintaan
            $qrTextPetugas = "Telah dibuat dan ditandatangani secara elektronik oleh {$p1Nama} (NIP. {$p1Nip}) pada {$tglBuat} dan telah dikonfirmasi/double check oleh {$p2Nama} (NIP. {$p2Nip}) pada {$tglDoubleCheck}";

            // Validasi / Konfirmasi Dokter DPJP
            $drNama = $kantong->dokterKonfirmasi->nm_dokter ?? $regPeriksa->dokter->nm_dokter ?? '-';
            $drKd   = $kantong->kd_dokter_konfirmasi ?? $regPeriksa->kd_dokter ?? '-';
            $statusKonfirmasiDr = $kantong->status_konfirmasi_dokter ?? 'Telah Dikonfirmasi Dokter';
            $tglKonfirmasiDr = $kantong->waktu_konfirmasi_dokter ? date('d-m-Y H:i:s', strtotime($kantong->waktu_konfirmasi_dokter)) : $tglDoubleCheck;
            
            // QR Code Text Validasi Dokter Sesuai Permintaan
            $qrTextDokter = "Telah dilaporkan dan dikonfirmasi secara elektronik oleh Dokter DPJP: {$drNama} ({$drKd}) pada {$tglKonfirmasiDr}";

            // Format tanggal header
            $tglPenyerahan = $kantong->waktu_penyerahan ? date('d-m-Y H:i', strtotime($kantong->waktu_penyerahan)) : '-';
            $tglMulai = $kantong->waktu_transfusi ? date('d-m-Y H:i', strtotime($kantong->waktu_transfusi)) : '-';
            $tglExp = $kantong->tgl_kadaluarsa ? date('d-m-Y', strtotime($kantong->tgl_kadaluarsa)) : '-';
        @endphp

        <div class="rm-page">
            <!-- KOP RS & KOTAK IDENTITAS PASIEN -->
            <table class="kop-table">
                <tr>
                    <td style="width: 58%; border-right: 1px solid #000;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="width: 55px; vertical-align: middle; padding: 0 4px 0 0;">
                                    <img src="{{ asset('img/logo.png') }}" width="50px" alt="Logo">
                                </td>
                                <td style="vertical-align: middle; padding: 0;">
                                    <strong style="font-size: 10px; color: #111;">RUMAH SAKIT IBU DAN ANAK AISYIYAH</strong><br>
                                    <strong style="font-size: 10px; color: #111;">PEKAJANGAN - PEKALONGAN</strong><br>
                                    <span style="font-size: 7.5px;">Jl. Raya Pekajangan No. 610 Pekajangan - Pekalongan, 51172</span><br>
                                    <span style="font-size: 7.5px;">Telp. (0285) 785909 Email: rba610@gmail.com Website: www.rsiaaisyiyah.com</span>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td style="width: 42%; padding: 2px 6px;">
                        <table class="pasien-box-table">
                            <tr>
                                <td style="width: 75px;">Nama</td>
                                <td style="width: 6px;">:</td>
                                <td><strong>{{ $regPeriksa->pasien->nm_pasien ?? '-' }}</strong></td>
                            </tr>
                            <tr>
                                <td>Tgl. Lahir</td>
                                <td>:</td>
                                <td>
                                    {{ $regPeriksa->pasien->tgl_lahir ? date('d-m-Y', strtotime($regPeriksa->pasien->tgl_lahir)) : '-' }}
                                    ({{ ($regPeriksa->pasien->jk ?? '') == 'L' ? 'Laki-Laki' : (($regPeriksa->pasien->jk ?? '') == 'P' ? 'Perempuan' : '-') }})
                                </td>
                            </tr>
                            <tr>
                                <td>No. RM</td>
                                <td>:</td>
                                <td><strong style="font-family: monospace;">{{ $regPeriksa->no_rkm_medis ?? '-' }}</strong></td>
                            </tr>
                            <tr>
                                <td>Ruang/Kelas</td>
                                <td>:</td>
                                <td>{{ $kamar->kamar->bangsal->nm_bangsal ?? $kamar->kd_kamar ?? 'Rawat Inap' }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <!-- JUDUL DOKUMEN -->
            <div class="rm-title-box">
                MONITORING TRANSFUSI DARAH/PRODUK DARAH
            </div>

            <!-- SUB-HEADER INFORMASI TRANFUSI (KIRI & KANAN SESUAI DOKUMEN FISIK) -->
            <table class="sub-header-table">
                <tr>
                    <!-- Kolom Kiri -->
                    <td style="width: 50%; border-right: 1px solid #000; padding: 3px 6px;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="width: 140px;">Golongan Darah</td>
                                <td style="width: 6px;">:</td>
                                <td><strong>{{ $kantong->golongan_darah }} (Rh {{ $kantong->rhesus }})</strong></td>
                            </tr>
                            <tr>
                                <td>Jenis Darah/ Komponen</td>
                                <td>:</td>
                                <td><strong>{{ $kantong->jenis_darah }}</strong></td>
                            </tr>
                            <tr>
                                <td>Tanggal Kadaluarsa</td>
                                <td>:</td>
                                <td>{{ $tglExp }}</td>
                            </tr>
                            <tr>
                                <td>Transfusi Ke</td>
                                <td>:</td>
                                <td><strong>{{ $kantong->transfusi_ke }}</strong></td>
                            </tr>
                        </table>
                    </td>

                    <!-- Kolom Kanan -->
                    <td style="width: 50%; padding: 3px 6px;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td style="width: 185px;">Waktu Penyerahan (tanggal & jam)</td>
                                <td style="width: 6px;">:</td>
                                <td>{{ $tglPenyerahan }}</td>
                            </tr>
                            <tr>
                                <td>Nomor Kantong Darah</td>
                                <td>:</td>
                                <td><strong style="font-family: monospace; font-size: 9px;">{{ $kantong->no_kantong }}</strong></td>
                            </tr>
                            <tr>
                                <td>Penerima Darah</td>
                                <td>:</td>
                                <td>{{ $kantong->penerima_darah ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td>Nama & Tanda Tangan</td>
                                <td>:</td>
                                <td>{{ $p1Nama }}</td>
                            </tr>
                            <tr>
                                <td>Waktu Transfusi (tanggal & jam)</td>
                                <td>:</td>
                                <td><strong>{{ $tglMulai }} WIB</strong></td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <!-- TABEL UTAMA MATRIKS OBSERVASI (PERSIS SEPERTI DOKUMEN FISIK) -->
            <table class="matrix-table">
                <thead>
                    <tr>
                        <th class="col-kondisi" style="width: 18%;">KONDISI</th>
                        @foreach ($stages as $stg)
                            @php
                                $waktuStr = '-';
                                if ($stg['obs'] && $stg['obs']->tgl_monitoring) {
                                    $waktuStr = date('H:i', strtotime($stg['obs']->tgl_monitoring)) . ' WIB';
                                }
                            @endphp
                            <th class="col-stage">
                                <span class="col-stage-header">{{ $stg['title'] }}</span>
                                <span class="col-stage-jam">({{ $waktuStr }})</span>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <!-- Baris 1: Keadaan Umum -->
                    <tr>
                        <td class="col-kondisi">Keadaan Umum</td>
                        @foreach ($stages as $stg)
                            <td class="text-center" style="text-align: center;">
                                {{ $stg['obs']->keadaan_umum ?: '-' }}
                            </td>
                        @endforeach
                    </tr>

                    <!-- Baris 2: Suhu Tubuh -->
                    <tr>
                        <td class="col-kondisi">Suhu Tubuh</td>
                        @foreach ($stages as $stg)
                            <td class="text-center" style="text-align: center;">
                                {{ $stg['obs'] && $stg['obs']->suhu ? $stg['obs']->suhu . ' °C' : '-' }}
                            </td>
                        @endforeach
                    </tr>

                    <!-- Baris 3: Nadi -->
                    <tr>
                        <td class="col-kondisi">Nadi</td>
                        @foreach ($stages as $stg)
                            <td class="text-center" style="text-align: center;">
                                {{ $stg['obs'] && $stg['obs']->nadi ? $stg['obs']->nadi . ' x/menit' : '-' }}
                            </td>
                        @endforeach
                    </tr>

                    <!-- Baris 4: Tekanan Darah -->
                    <tr>
                        <td class="col-kondisi">Tekanan Darah</td>
                        @foreach ($stages as $stg)
                            <td class="text-center" style="text-align: center;">
                                {{ $stg['obs'] && $stg['obs']->tensi ? $stg['obs']->tensi . ' mmHg' : '-' }}
                            </td>
                        @endforeach
                    </tr>

                    <!-- Baris 5: Respiratory Rate -->
                    <tr>
                        <td class="col-kondisi">Respiratory Rate</td>
                        @foreach ($stages as $stg)
                            <td class="text-center" style="text-align: center;">
                                {{ $stg['obs'] && $stg['obs']->respirasi ? $stg['obs']->respirasi . ' x/menit' : '-' }}
                            </td>
                        @endforeach
                    </tr>

                    <!-- Baris 6: Volume & Warna Urin -->
                    <tr>
                        <td class="col-kondisi">Volume &amp; Warna Urin</td>
                        @foreach ($stages as $stg)
                            <td class="text-center" style="text-align: center;">
                                @php
                                    $urinText = [];
                                    if ($stg['obs'] && $stg['obs']->volume_urin) $urinText[] = $stg['obs']->volume_urin . ' ml';
                                    if ($stg['obs'] && $stg['obs']->warna_urin) $urinText[] = '(' . $stg['obs']->warna_urin . ')';
                                @endphp
                                {{ count($urinText) > 0 ? implode(' ', $urinText) : '-' }}
                            </td>
                        @endforeach
                    </tr>

                    <!-- Baris 7: Gejala & Tanda Reaksi Transfusi yang ditemukan *) -->
                    <tr>
                        <td class="col-kondisi">
                            Gejala &amp; Tanda Reaksi Transfusi yang ditemukan *)
                        </td>
                        @foreach ($stages as $stg)
                            @php
                                $obs = $stg['obs'];
                                $hasUrtikaria = $obs && $obs->reaksi_urtikaria == '1';
                                $hasDemam     = $obs && $obs->reaksi_demam == '1';
                                $hasGatal     = $obs && $obs->reaksi_gatal == '1';
                                $hasTakikardi = $obs && $obs->reaksi_takikardi == '1';
                                $hasHematuria = $obs && $obs->reaksi_hematuria == '1';

                                $hasNyeriDada   = $obs && $obs->reaksi_nyeri_dada == '1';
                                $hasNyeriKepala = $obs && $obs->reaksi_nyeri_kepala == '1';
                                $hasSyok        = $obs && $obs->reaksi_syok == '1';
                                $hasSesak       = $obs && $obs->reaksi_sesak_napas == '1';
                            @endphp
                            <td>
                                <table class="reaksi-cell-table">
                                    <tr>
                                        <!-- Kolom Kiri Gejala -->
                                        <td style="width: 50%;">
                                            <span class="{{ $hasUrtikaria ? 'reaksi-circle' : 'reaksi-inactive' }}">urtikaria</span><br>
                                            <span class="{{ $hasDemam ? 'reaksi-circle' : 'reaksi-inactive' }}">demam</span><br>
                                            <span class="{{ $hasGatal ? 'reaksi-circle' : 'reaksi-inactive' }}">gatal</span><br>
                                            <span class="{{ $hasTakikardi ? 'reaksi-circle' : 'reaksi-inactive' }}">takikardi</span><br>
                                            <span class="{{ $hasHematuria ? 'reaksi-circle' : 'reaksi-inactive' }}">hematuria/hemoglobinuria**</span>
                                        </td>
                                        <!-- Kolom Kanan Gejala -->
                                        <td style="width: 50%;">
                                            <span class="{{ $hasNyeriDada ? 'reaksi-circle' : 'reaksi-inactive' }}">nyeri dada</span><br>
                                            <span class="{{ $hasNyeriKepala ? 'reaksi-circle' : 'reaksi-inactive' }}">nyeri kepala</span><br>
                                            <span class="{{ $hasSyok ? 'reaksi-circle' : 'reaksi-inactive' }}">Syok**</span><br>
                                            <span class="{{ $hasSesak ? 'reaksi-circle' : 'reaksi-inactive' }}">sesak napas**</span>
                                            @if($obs && !empty($obs->gejala_lain))
                                                <br><span class="reaksi-circle" style="margin-top:1px;">{{ $obs->gejala_lain }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        @endforeach
                    </tr>

                    <!-- Baris 8: Tanda Tangan QR Petugas Pelaksana (Double Check) -->
                    <tr>
                        <td class="col-kondisi">
                            Nama Perawat yang melakukan transfusi (double check)
                        </td>
                        <td colspan="2" style="vertical-align: middle; padding: 4px 6px;">
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td style="width: 60px; vertical-align: middle; text-align: center; border: none; padding: 0;">
                                        <img src="data:image/png;base64,{!! DNS2D::getBarcodePNG($qrTextPetugas, 'QRCODE', 2.3, 2.3) !!}" height="52" width="52" style="border: 1px solid #ccc; padding: 1px;" alt="QR Petugas" />
                                    </td>
                                    <td style="vertical-align: middle; padding-left: 6px; border: none; font-size: 8px;">
                                        <strong>1. {{ $p1Nama }}</strong> (NIP: {{ $p1Nip }})<br>
                                        <strong>2. {{ $p2Nama }}</strong> (NIP: {{ $p2Nip }})<br>
                                        <span style="font-size: 7px; color: #475569;">
                                            Ditandatangani secara elektronik &bull; {{ $tglBuat }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>

                        <!-- VALIDASI & KONFIRMASI DOKTER DPJP (TAMBAHAN KOLOM/BARIS SESUAI REQUEST) -->
                        <td colspan="2" style="vertical-align: middle; padding: 4px 6px; background-color: #fcfcfc;">
                            <table style="width: 100%; border-collapse: collapse;">
                                <tr>
                                    <td style="width: 60px; vertical-align: middle; text-align: center; border: none; padding: 0;">
                                        <img src="data:image/png;base64,{!! DNS2D::getBarcodePNG($qrTextDokter, 'QRCODE', 2.3, 2.3) !!}" height="52" width="52" style="border: 1px solid #ccc; padding: 1px;" alt="QR Dokter" />
                                    </td>
                                    <td style="vertical-align: middle; padding-left: 6px; border: none; font-size: 8px;">
                                        <strong style="color: #1e3a8a;">STATUS TELAH DIKONFIRMASI DOKTER</strong><br>
                                        Dokter DPJP: <strong>{{ $drNama }}</strong><br>
                                        <span style="font-size: 7px; color: #166534; font-weight: bold;">
                                            &check; Status transfusi telah dilaporkan &amp; dikonfirmasi DPJP
                                        </span><br>
                                        <span style="font-size: 7px; color: #64748b;">
                                            Waktu Verifikasi: {{ $tglKonfirmasiDr }}
                                        </span>
                                        @if(!empty($kantong->catatan_dokter))
                                            <br><span style="font-size: 7px; color: #333; font-style: italic;">Instruksi: "{{ $kantong->catatan_dokter }}"</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- CATATAN KAKI & NOMOR FORM RM.60 -->
            <table class="footer-note-table">
                <tr>
                    <td style="width: 70%; text-align: left;">
                        <span>*) Lingkari gejala yang ditemukan</span><br>
                        <span>**) Hubungi DPJP/Dokter jaga</span>
                    </td>
                    <td style="width: 30%; text-align: right; vertical-align: bottom;">
                        <strong style="font-size: 10px; font-family: Arial, sans-serif;">RM. 60</strong>
                    </td>
                </tr>
            </table>
        </div>
    @endforeach
@endsection
