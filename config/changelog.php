<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Versi Aplikasi ERM (Semantic Versioning: MAJOR.MINOR.PATCH)
    |--------------------------------------------------------------------------
    | MAJOR : Perubahan arsitektur / modul besar yang mengubah alur kerja utama
    | MINOR : Penambahan fitur baru yang kompatibel dengan versi sebelumnya
    | PATCH : Perbaikan bug, penyempurnaan UI ringan, atau optimasi performa
    |
    | Gunakan perintah: php artisan app:release [patch|minor|major]
    */
    'version' => '2.4.0',

    'releases' => [
        [
            'version' => '2.4.0',
            'date' => '2026-12-01',
            'type' => 'minor',
            'title' => 'Pembaruan CPPT UGD, Penunjang & Export JPG Laboratorium',
            'changes' => [
                'added' => [
                    'Tab Pemeriksaan Penunjang (Laboratorium & Berkas) dan Tab Radiologi langsung di dalam modal CPPT UGD.',
                    'Fitur Export JPG instan untuk hasil laboratorium lengkap dengan identitas pasien dan diagnosis (tersedia di CPPT UGD, CPPT Rawat Inap, dan Modal Pemeriksaan Penunjang).',
                    'Pengelompokan dropdown aksi pasien UGD berdasarkan kategori pemeriksaan/input (serupa Rawat Inap).',
                    'Akses Modal Laporan Operasi langsung dari dropdown aksi Rawat Inap (kategori Tindakan Operasi & Anestesi).',
                    'Sistem Changelog & Versi Aplikasi di footer sidebar lengkap dengan Artisan command app:release.',
                ],
                'improved' => [
                    'Tampilan modal CPPT UGD diselaraskan dengan CPPT Rawat Inap (Sticky Patient Header, Detail Identitas collapsible, Left Navigation Rail, dan Form SOAP modern).',
                    'Optimasi export JPG laboratorium menggunakan Canvas 2D native sehingga unduhan berlangsung instan tanpa jeda loading lama.',
                ],
                'fixed' => [
                    'Perbaikan selector tab pada modal Pemeriksaan Penunjang agar tidak menutup tab aktif di modal CPPT saat dibuka bersamaan.',
                ],
            ],
        ],
        [
            'version' => '2.3.0',
            'date' => '2026-11-30',
            'type' => 'minor',
            'title' => 'Monitoring Transfusi Darah (RM.60), Cetak PDF QR & Validasi DPJP',
            'changes' => [
                'added' => [
                    'Cetak PDF dinamis landscape hasil Monitoring Transfusi Darah (RM.60) dengan QR Code tanda tangan elektronik petugas (double check) dan status validasi DPJP.',
                    'Alur notifikasi dan modal khusus Konfirmasi Transfusi Darah oleh DPJP beserta sinkronisasi otomatis golongan darah dari status pasien.',
                    'Akses Monitoring Transfusi Darah langsung dari modul Kamar Operasi dan Modal Laporan Operasi.',
                    'Integrasi Audit Log penuh pada aktivitas Monitoring Transfusi Darah.',
                ],
                'improved' => [
                    'Input Nama Penerima Darah menggunakan Select2 data pegawai dengan default petugas yang sedang login.',
                ],
                'fixed' => [
                    'Perbaikan tata letak tombol tutup (Close) pada modal konfirmasi transfusi milik DPJP.',
                ],
            ],
        ],
        [
            'version' => '2.2.0',
            'date' => '2026-11-28',
            'type' => 'minor',
            'title' => 'Kamar Operasi, Manajemen Menu Dinamis, Monitoring Cairan & Order Kontrol WA',
            'changes' => [
                'added' => [
                    'Modul Kamar Operasi (Jadwal Operasi & Laporan Operasi).',
                    'Manajemen Menu & Hak Akses Dinamis (rsia_erm_menu) dengan mode pengaturan vertikal.',
                    'Modul Monitoring Cairan dan panel floating kelengkapan berkas medis Rawat Inap.',
                    'Order Surat Kontrol BPJS otomatis pada Resume Rawat Inap lengkap dengan kalender libur nasional dan outbox notifikasi WhatsApp.',
                    'Master & bundling Paket Box Obat & BHP untuk Kamar Operasi dan ruangan.',
                    'Integrasi consent dokter pada substitusi obat dan notifikasi konfirmasi di E-MAR serta formulir RM 5A.',
                ],
                'improved' => [
                    'Pembaruan antarmuka halaman Login ERM yang lebih modern dan responsif beserta master tipografi.',
                ],
                'fixed' => [
                    'Sinkronisasi order surat kontrol tetap berjalan saat mengubah resume lama meskipun tidak ada perubahan field.',
                    'Penyesuaian path bootstrap dinamis agar aplikasi berjalan stabil di berbagai subfolder server.',
                ],
            ],
        ],
        [
            'version' => '2.1.0',
            'date' => '2026-10-30',
            'type' => 'minor',
            'title' => 'E-MAR (Obat Harian / UDD), Retur Farmasi, Resep Pulang & Summary SEP',
            'changes' => [
                'added' => [
                    'Modul Permintaan Stok Obat Pasien (Obat Harian / UDD) & Pemberian Obat (E-MAR) untuk Rawat Inap dan UGD lengkap dengan cetak lembar resmi.',
                    'Modul Retur Sisa Stok UDD Rawat Inap, Resep Pulang (termasuk racikan), cetak etiket 5x5.8, dan indikator telaah resep.',
                    'Notifikasi respon Farmasi ke Rawat Inap dan pemisahan display antrean resep racikan vs non-racikan.',
                    'Summary counter dan filter status Surat Kontrol / SKU (Terbit vs Belum Terbit) di menu SEP.',
                ],
                'improved' => [
                    'Konsolidasi tab menu Farmasi Resep menjadi 5 tab rapi dalam 1 baris dengan sub-tab retur rawat inap.',
                    'Edit jumlah inline dan edit item order permintaan obat harian pasien.',
                ],
            ],
        ],
        [
            'version' => '2.0.0',
            'date' => '2026-10-02',
            'type' => 'major',
            'title' => 'Integrasi SATUSEHAT RME (SSRME V2.0) & Offcanvas Riwayat Kunjungan SOAP',
            'changes' => [
                'added' => [
                    'Integrasi penuh SATUSEHAT Rekam Medis Elektronik (SSRME V2.0) untuk mode Reguler (Consent 4-langkah sesuai juknis) dan mode Emergency khusus UGD.',
                    'Offcanvas side-panel Riwayat Kunjungan Pasien di tab SOAP lengkap dengan shortcut keyboard (Alt+R, Alt+H, F2, Esc) dan tombol Copy A.',
                    'Master 17 diagnosa keperawatan aktif UGD (MasterAskepUgdSeeder).',
                ],
                'improved' => [
                    'Kelengkapan tanda vital (BB, TB, RR, GCS) pada ringkasan daftar SOAP.',
                    'Opsi membuka viewer SATUSEHAT RME di tab baru atau jendela popup.',
                ],
            ],
        ],
        [
            'version' => '1.9.0',
            'date' => '2026-08-28',
            'type' => 'minor',
            'title' => 'Triase Pre-Registrasi UGD (ATS), Asesmen Geriatri, Gizi & Transfer Pasien',
            'changes' => [
                'added' => [
                    'Fitur Triase UGD Sebelum Registrasi (Pre-Registration Triage) dengan matriks indikator ATS lengkap, penautan data (linking), dan Tarik Data realtime ke Form Asmed UGD.',
                    'Modul lengkap Asesmen Awal Geriatri (RM 06 K/2015) 4 tab beserta cetak PDF 3 halaman di Ranap & UGD.',
                    'Form Skrining Gizi, Lembar Permintaan Diet Pasien (sinkron master diet SIMRS), dan cetak PDF riwayat diet.',
                    'Menu Transfer Pasien Antar Ruang dan aktivasi Asesmen Keperawatan UGD & Kebidanan di context menu.',
                    'Stempel ASO (Automatic Stop Order) pada SOAP CPPT khusus akun Apoteker/Farmasi.',
                ],
                'improved' => [
                    'Validasi otorisasi dokter pada Asmed UGD dan penambahan narasi Rumah Sakit Wahana Pendidikan pada General Consent web & PDF.',
                ],
            ],
        ],
        [
            'version' => '1.8.0',
            'date' => '2026-07-24',
            'type' => 'minor',
            'title' => 'Persetujuan Umum (General Consent), Signpad & Verifikasi Tanda Tangan',
            'changes' => [
                'added' => [
                    'Modul Persetujuan Umum (General Consent) dengan tanda tangan digital (Signpad) dan verifikasi berkas tanda tangan.',
                    'Integrasi tampilan data Pemeriksaan UGD di dalam CPPT Rawat Inap dan sebaliknya.',
                ],
                'improved' => [
                    'Pembaruan antarmuka SOAP Poliklinik, UGD, dan Rawat Inap serta penyempurnaan Asesmen Awal Kebidanan.',
                ],
            ],
        ],
        [
            'version' => '1.5.0',
            'date' => '2025-12-30',
            'type' => 'minor',
            'title' => 'Modul EWS, Alert Infeksius & Penguatan Resume Medis / SEP',
            'changes' => [
                'added' => [
                    'Modul Early Warning Score (EWS) Maternal, Dewasa, Anak, dan UGD langsung dari form input EWS.',
                    'Alert otomatis Riwayat Infeksius pasien dan alert hasil kritis/abnormal Laboratorium.',
                    'Akses Surat Kontrol, Rujukan, dan Rawat Inap terintegrasi di menu SEP.',
                ],
                'fixed' => [
                    'Penyempurnaan parameter diagnosa dan stabilitas form Resume Medis Rawat Inap serta reset input EWS.',
                ],
            ],
        ],
        [
            'version' => '1.2.0',
            'date' => '2024-12-07',
            'type' => 'minor',
            'title' => 'Form Edukasi Obat Pulang, Pemanggilan Pasien & Berkas Penunjang',
            'changes' => [
                'added' => [
                    'Form Edukasi Obat Pulang Rawat Inap dan pencatatan awal Monitoring Cairan Pasien.',
                    'Pelacakan estimasi panggil pasien dan pembaruan konfigurasi antrean.',
                ],
                'fixed' => [
                    'Perbaikan cetak hasil gambar radiologi dan upload berkas pemeriksaan penunjang.',
                ],
            ],
        ],
        [
            'version' => '1.0.0',
            'date' => '2023-01-05',
            'type' => 'major',
            'title' => 'Rilis Perdana Portal ERM SIMRS Khanza',
            'changes' => [
                'added' => [
                    'Portal ERM terintegrasi SIMRS Khanza untuk pelayanan Poliklinik, UGD, dan Rawat Inap.',
                    'Pengisian & monitoring CPPT / SOAP, e-Resep, Pemeriksaan Penunjang (Lab & Radiologi), dan Riwayat Pasien (v1 & v2).',
                ],
            ],
        ],
    ],
];
