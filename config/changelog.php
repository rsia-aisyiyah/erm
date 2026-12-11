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
  'version' => '2.4.2',

  'releases' => array(
    0 =>
      array(
        'version' => '2.4.2',
        'date' => '2026-12-05',
        'type' => 'patch',
        'title' => 'Unit Intensif (ICU/PICU/NICU & Keluar ICU), Anestesi RM 15, Audit Log & Verifikasi Dokter',
        'modules' =>
          array(
            0 =>
              array(
                'name' => 'Unit Intensif (ICU / PICU / NICU)',
                'icon' => 'bi-hospital-fill',
                'changes' =>
                  array(
                    'added' =>
                      array(
                        0 => 'Form modal & cetak PDF resmi Kriteria Pasien Masuk ICU (RM 4P1), Kriteria Masuk  PICU (RM 4P2 — Kriteria Mayor/Minor & kesimpulan prioritas), serta Kriteria Masuk  NICU (RM 4P3 — 6 kategori 3 kolom) dengan auto-tarik CPPT terakhir & diagnosis asesmen, default PJ dinamis, dan Audit Log (akses dari Ranap, UGD, & Kamar Operasi).',
                        1 => 'Form Checklist Pasien Keluar ICU (RM 4Q1) berbasis master & detail relasional lengkap dengan Diagnosis Medis free text + pilihan radio Asesmen (A) dari CPPT, penguncian nama PPA pembuat (hak edit & hapus khusus akun pembuat), cetak PDF RM 4Q1, dan Audit Log.',
                      ),
                    'improved' =>
                      array(
                        0 => 'Enable/disable otomatis menu Kriteria Masuk ICU/PICU/NICU & Checklist Keluar ICU di dropdown Rawat Inap, UGD, serta tombol aksi Kamar Operasi berdasarkan kriteria usia pasien (NICU 0–28 hari, PICU 29 hari–<17 tahun, ICU ≥17 tahun).',
                        1 => 'Reset otomatis seluruh komponen saat modal ditutup, penyejajaran kolom Alamat dengan Ruang/Poli Asal, serta integrasi penuh Audit Log gabungan tabel header & detail dengan label kolom Bahasa Indonesia.',
                      ),
                  ),
              ),
            1 =>
              array(
                'name' => 'Notifikasi & Validasi Dokter',
                'icon' => 'bi-bell-fill',
                'changes' =>
                  array(
                    'added' =>
                      array(
                        0 => 'Notifikasi floating & modal Validasi Dokter PJ ICU / DPJP untuk Checklist Pasien Keluar ICU (RM 4Q1) lengkap dengan telaah detail kriteria, catatan dokter, cetak PDF, dan tombol Audit Log.',
                        1 => 'Notifikasi floating & daftar Verifikasi/Tanda Tangan Elektronik Dokter untuk Asesmen Medis UGD, Ranap Anak, dan Ranap Ibu/Kandungan (tabel rsia_verif_asesmen_medis) lengkap dengan tampilan detail asesmen, pencatatan waktu verifikasi, dan Audit Log.',
                      ),
                  ),
              ),
            2 =>
              array(
                'name' => 'Audit Log & Keamanan',
                'icon' => 'bi-shield-check',
                'changes' =>
                  array(
                    'added' =>
                      array(
                        0 => 'Dashboard Analisis & Log Audit ERM (/audit-log) lengkap dengan KPI, grafik tren & distribusi jam, deteksi anomali, diff viewer, export CSV, serta hak akses dinamis khusus IT & Rekam Medis (tanpa bypass Direksi) dan proteksi tombol audit di seluruh modal klinis.',
                      ),
                  ),
              ),
            3 =>
              array(
                'name' => 'Kamar Operasi & Anestesi',
                'icon' => 'bi-heart-pulse-fill',
                'changes' =>
                  array(
                    'added' =>
                      array(
                        0 => 'Modul Laporan Tindakan Anestesi (RM 15) dengan grafik pemantauan 5 menit intra-operatif & ruang pemulihan, skor pemulihan (Aldrete/Steward/Bromage), serta kartu identitas pasien tetap di semua tab.',
                      ),
                    'improved' =>
                      array(
                        0 => 'Input Perawat Ruang Pemulihan, Dokter Ruang Pemulihan, dan Perawat Ruangan pada Laporan Tindakan Anestesi menggunakan Select2 dengan pencarian.',
                        1 => 'Tombol aksi pada tabel Jadwal & Laporan Kamar Operasi diubah menjadi dropdown bertingkat gaya Rawat Inap mencakup CPPT (SOAP), Laporan Operasi & Anestesi, Monitoring Transfusi, Kriteria Masuk ICU/PICU/NICU sesuai usia, Riwayat Pasien, Cetak PDF, dan Hapus Jadwal.',
                      ),
                  ),
              ),
            4 =>
              array(
                'name' => 'Rawat Inap & Radiologi',
                'icon' => 'bi-building',
                'changes' =>
                  array(
                    'added' =>
                      array(
                        0 => 'Fitur Cetak Grafik Tanda Vital (PDF) format A4 landscape dengan grafik SVG dual-axis, tabel tanggal & waktu pengisian tanpa kolom petugas, serta kolom tanda tangan Dokter DPJP.',
                        1 => 'Viewer Full Screen interaktif untuk gambar Radiologi (zoom, putar, geser, native fullscreen, tutup dengan Esc).',
                        2 => 'Info Tanggal Lahir dan Alamat (Desa & Kecamatan dengan ellipsis serta detail alamat lengkap saat disorot) di sebelah usia pasien pada header SOAP Rawat Inap.',
                        3 => 'Konten lengkap Asesmen Kebidanan (Ralan & Ranap) dan Asesmen Keperawatan (Anak/Bayi Ralan, Anak Ranap, Neonatus Ranap, & UGD) beserta tombol cetak PDF pada Riwayat Pasien tanpa mengubah layout.',
                      ),
                    'improved' =>
                      array(
                        0 => 'Tampilan Hasil Radiologi Rawat Inap diperbarui menjadi 2 kolom (gambar full rasio di kiri + keterangan & hasil bacaan di kanan dengan ukuran font diperbesar).',
                        1 => 'Grafik Tanda Vital Rawat Inap diperbarui agar garis Suhu & Nadi tetap saling terhubung meski ada data kosong, dilengkapi warning tidak ada TTV, dual sumbu Y sejajar, serta tabel waktu dan tanggal pengisian di bawah grafik.',
                        2 => 'Menu Kelengkapan Berkas pada modal SOAP Rawat Inap dipindahkan ke bawah Pemeriksaan UGD, dan badge Alergi pada header atas Rawat Inap diselaraskan agar selalu tampil, dapat diklik ke input Alergi, serta tersinkron 2 arah dengan tab Resep seperti SOAP Poliklinik.',
                      ),
                    'fixed' =>
                      array(
                        0 => 'Perbaikan error JavaScript saat membuka Asesmen Keperawatan Anak pada Riwayat Pasien (eager loading relasi regPeriksa.pasien & null-safe rendering).',
                      ),
                  ),
              ),
            5 =>
              array(
                'name' => 'Poliklinik & Rawat Jalan',
                'icon' => 'bi-clipboard2-pulse',
                'changes' =>
                  array(
                    'added' =>
                      array(
                        0 => 'Auto-panggil pasien otomatis saat dokter poliklinik yang sesuai membuka SOAP (jika SOAP awal perawat sudah terisi) beserta konfirmasi Ya/Tidak pada tombol Selesai (Enter untuk Ya, Esc untuk Tidak).',
                        1 => 'Info Tanggal Lahir dan Alamat pada header SOAP Poliklinik.',
                      ),
                    'improved' =>
                      array(
                        0 => 'Indikator Alergi pada SOAP Poliklinik dipindahkan ke header identitas paling atas dan area Resep (sinkron 2 arah) agar selalu tampak saat scroll.',
                        1 => 'Drawer Overlay Riwayat Kunjungan (Alt+R) dioptimalkan dengan paginasi default 10 kunjungan terbaru (tombol Muat Berikutnya), query terindeks, cache client-side, filter lintas DPJP/DPJP Ini, serta profil font yang disamakan dengan isi form SOAP.',
                        2 => 'Modal Cek Status Kepesertaan BPJS di Poliklinik disamakan tampilannya dengan modal BPJS di Rawat Inap.',
                        3 => 'Textarea SOAP Poliklinik (Subjek, Objek, Asesmen, Instruksi, Plan) mendukung resize vertikal bebas (resize horizontal dinonaktifkan) dilengkapi tombol Perlebar mode editor dengan pintasan Esc.',
                        4 => 'Posisi scroll modal SOAP Poliklinik otomatis kembali ke paling atas saat modal ditutup/dibuka kembali atau berpindah tab.',
                      ),
                    'fixed' =>
                      array(
                        0 => 'Perbaikan posisi dropdown pencarian obat resep Rawat Jalan & UGD agar menempel presisi pada kolom input.',
                        1 => 'Perbaikan sinkronisasi tombol PANGGIL / RE-CALL, SELESAI, dan BATAL serta counter panggilan pasien poliklinik.',
                      ),
                  ),
              ),
            6 =>
              array(
                'name' => 'Sistem & Antarmuka Umum',
                'icon' => 'bi-sliders',
                'changes' =>
                  array(
                    'added' =>
                      array(
                        0 => 'Shortcut keyboard global: Enter untuk OK/Konfirmasi pada popup dialog dan Esc untuk menutup popup, notifikasi toast, dropdown, drawer riwayat, serta modal teratas.',
                        1 => 'Tautan cepat Aplikasi Terkait di sidebar menuju DMS (/dms) dan RSIAP V2 (/rsiap-v2) yang mengikuti origin/host URL aktif secara dinamis.',
                      ),
                    'improved' =>
                      array(
                        0 => 'Penyeragaman urutan tampilan identitas pasien menjadi Tanggal Lahir terlebih dahulu diikuti Usia di seluruh header SOAP Poliklinik, SOAP Rawat Inap, Modal Riwayat Pasien, dan partial asesmen.',
                      ),
                    'fixed' =>
                      array(
                        0 => 'Data operasi pada Riwayat Pasien (tampilan lama maupun tampilan baru) diperbaiki agar menggunakan model RsiaOperasiSafe.',
                      ),
                  ),
              ),
          ),
      ),
    1 =>
      array(
        'version' => '2.4.1',
        'date' => '2026-12-02',
        'type' => 'patch',
        'title' => 'Asesmen Pra Anestesi & Sedasi (RM 14c), Akses Transfusi OK & Penyempurnaan UI Modal',
        'changes' =>
          array(
            'added' =>
              array(
                0 => 'Modul Asesmen Pra Anestesi dan Sedasi (RM 14c) lengkap dengan CRUD, Audit Log, dan cetak PDF RM 14c (akses dari Kamar Operasi, Rawat Inap, dan UGD).',
                1 => 'Fitur tarik otomatis hasil Laboratorium (termasuk pilihan item & keterangan Low/High/Kritis), tarik bacaan Radiologi, serta tarik data CPPT pilihan (Keluhan dari Pemeriksaan Ranap, TTV, Kesadaran, Alergi, dan Diagnosa).',
                2 => 'Select2 Dokter Anestesi dengan auto-select akun dokter yang sedang login, input Puasa numerik (Jam), serta opsi Perawatan Pasca Anestesi (Rawat Jalan, Rawat Inap, ICU, PICU, NICU).',
                3 => 'Tombol Transfusi langsung pada kolom aksi tabel Jadwal Operasi di halaman Kamar Operasi (IBS) untuk membuka modal Monitoring Transfusi Darah (RM.60).',
                4 => 'Tombol pintas Monitoring Transfusi pada header modal Laporan Operasi untuk akses cepat tanpa konflik z-index.',
              ),
            'fixed' =>
              array(
                0 => 'Perbaikan tata letak dan tampilan tombol tutup (X) pada header modal Riwayat Pembaruan (Changelog).',
              ),
          ),
      ),
    2 =>
      array(
        'version' => '2.4.0',
        'date' => '2026-12-01',
        'type' => 'minor',
        'title' => 'Pembaruan CPPT UGD, Penunjang & Export JPG Laboratorium',
        'changes' =>
          array(
            'added' =>
              array(
                0 => 'Tab Pemeriksaan Penunjang (Laboratorium & Berkas) dan Tab Radiologi langsung di dalam modal CPPT UGD.',
                1 => 'Fitur Export JPG instan untuk hasil laboratorium lengkap dengan identitas pasien dan diagnosis (tersedia di CPPT UGD, CPPT Rawat Inap, dan Modal Pemeriksaan Penunjang).',
                2 => 'Pengelompokan dropdown aksi pasien UGD berdasarkan kategori pemeriksaan/input (serupa Rawat Inap).',
                3 => 'Akses Modal Laporan Operasi langsung dari dropdown aksi Rawat Inap (kategori Tindakan Operasi & Anestesi).',
                4 => 'Sistem Changelog & Versi Aplikasi di footer sidebar lengkap dengan Artisan command app:release.',
              ),
            'improved' =>
              array(
                0 => 'Tampilan modal CPPT UGD diselaraskan dengan CPPT Rawat Inap (Sticky Patient Header, Detail Identitas collapsible, Left Navigation Rail, dan Form SOAP modern).',
                1 => 'Optimasi export JPG laboratorium menggunakan Canvas 2D native sehingga unduhan berlangsung instan tanpa jeda loading lama.',
              ),
            'fixed' =>
              array(
                0 => 'Perbaikan selector tab pada modal Pemeriksaan Penunjang agar tidak menutup tab aktif di modal CPPT saat dibuka bersamaan.',
              ),
          ),
      ),
    3 =>
      array(
        'version' => '2.3.0',
        'date' => '2026-11-30',
        'type' => 'minor',
        'title' => 'Monitoring Transfusi Darah (RM.60), Cetak PDF QR & Validasi DPJP',
        'changes' =>
          array(
            'added' =>
              array(
                0 => 'Cetak PDF dinamis landscape hasil Monitoring Transfusi Darah (RM.60) dengan QR Code tanda tangan elektronik petugas (double check) dan status validasi DPJP.',
                1 => 'Alur notifikasi dan modal khusus Konfirmasi Transfusi Darah oleh DPJP beserta sinkronisasi otomatis golongan darah dari status pasien.',
                2 => 'Akses Monitoring Transfusi Darah langsung dari modul Kamar Operasi dan Modal Laporan Operasi.',
                3 => 'Integrasi Audit Log penuh pada aktivitas Monitoring Transfusi Darah.',
              ),
            'improved' =>
              array(
                0 => 'Input Nama Penerima Darah menggunakan Select2 data pegawai dengan default petugas yang sedang login.',
              ),
            'fixed' =>
              array(
                0 => 'Perbaikan tata letak tombol tutup (Close) pada modal konfirmasi transfusi milik DPJP.',
              ),
          ),
      ),
    4 =>
      array(
        'version' => '2.2.0',
        'date' => '2026-11-28',
        'type' => 'minor',
        'title' => 'Kamar Operasi, Manajemen Menu Dinamis, Monitoring Cairan & Order Kontrol WA',
        'changes' =>
          array(
            'added' =>
              array(
                0 => 'Modul Kamar Operasi (Jadwal Operasi & Laporan Operasi).',
                1 => 'Manajemen Menu & Hak Akses Dinamis (rsia_erm_menu) dengan mode pengaturan vertikal.',
                2 => 'Modul Monitoring Cairan dan panel floating kelengkapan berkas medis Rawat Inap.',
                3 => 'Order Surat Kontrol BPJS otomatis pada Resume Rawat Inap lengkap dengan kalender libur nasional dan outbox notifikasi WhatsApp.',
                4 => 'Master & bundling Paket Box Obat & BHP untuk Kamar Operasi dan ruangan.',
                5 => 'Integrasi consent dokter pada substitusi obat dan notifikasi konfirmasi di E-MAR serta formulir RM 5A.',
              ),
            'improved' =>
              array(
                0 => 'Pembaruan antarmuka halaman Login ERM yang lebih modern dan responsif beserta master tipografi.',
              ),
            'fixed' =>
              array(
                0 => 'Sinkronisasi order surat kontrol tetap berjalan saat mengubah resume lama meskipun tidak ada perubahan field.',
                1 => 'Penyesuaian path bootstrap dinamis agar aplikasi berjalan stabil di berbagai subfolder server.',
              ),
          ),
      ),
    5 =>
      array(
        'version' => '2.1.0',
        'date' => '2026-10-30',
        'type' => 'minor',
        'title' => 'E-MAR (Obat Harian / UDD), Retur Farmasi, Resep Pulang & Summary SEP',
        'changes' =>
          array(
            'added' =>
              array(
                0 => 'Modul Permintaan Stok Obat Pasien (Obat Harian / UDD) & Pemberian Obat (E-MAR) untuk Rawat Inap dan UGD lengkap dengan cetak lembar resmi.',
                1 => 'Modul Retur Sisa Stok UDD Rawat Inap, Resep Pulang (termasuk racikan), cetak etiket 5x5.8, dan indikator telaah resep.',
                2 => 'Notifikasi respon Farmasi ke Rawat Inap dan pemisahan display antrean resep racikan vs non-racikan.',
                3 => 'Summary counter dan filter status Surat Kontrol / SKU (Terbit vs Belum Terbit) di menu SEP.',
              ),
            'improved' =>
              array(
                0 => 'Konsolidasi tab menu Farmasi Resep menjadi 5 tab rapi dalam 1 baris dengan sub-tab retur rawat inap.',
                1 => 'Edit jumlah inline dan edit item order permintaan obat harian pasien.',
              ),
          ),
      ),
    6 =>
      array(
        'version' => '2.0.0',
        'date' => '2026-10-02',
        'type' => 'major',
        'title' => 'Integrasi SATUSEHAT RME (SSRME V2.0) & Offcanvas Riwayat Kunjungan SOAP',
        'changes' =>
          array(
            'added' =>
              array(
                0 => 'Integrasi penuh SATUSEHAT Rekam Medis Elektronik (SSRME V2.0) untuk mode Reguler (Consent 4-langkah sesuai juknis) dan mode Emergency khusus UGD.',
                1 => 'Offcanvas side-panel Riwayat Kunjungan Pasien di tab SOAP lengkap dengan shortcut keyboard (Alt+R, Alt+H, F2, Esc) dan tombol Copy A.',
                2 => 'Master 17 diagnosa keperawatan aktif UGD (MasterAskepUgdSeeder).',
              ),
            'improved' =>
              array(
                0 => 'Kelengkapan tanda vital (BB, TB, RR, GCS) pada ringkasan daftar SOAP.',
                1 => 'Opsi membuka viewer SATUSEHAT RME di tab baru atau jendela popup.',
              ),
          ),
      ),
    7 =>
      array(
        'version' => '1.9.0',
        'date' => '2026-08-28',
        'type' => 'minor',
        'title' => 'Triase Pre-Registrasi UGD (ATS), Asesmen Geriatri, Gizi & Transfer Pasien',
        'changes' =>
          array(
            'added' =>
              array(
                0 => 'Fitur Triase UGD Sebelum Registrasi (Pre-Registration Triage) dengan matriks indikator ATS lengkap, penautan data (linking), dan Tarik Data realtime ke Form Asmed UGD.',
                1 => 'Modul lengkap Asesmen Awal Geriatri (RM 06 K/2015) 4 tab beserta cetak PDF 3 halaman di Ranap & UGD.',
                2 => 'Form Skrining Gizi, Lembar Permintaan Diet Pasien (sinkron master diet SIMRS), dan cetak PDF riwayat diet.',
                3 => 'Menu Transfer Pasien Antar Ruang dan aktivasi Asesmen Keperawatan UGD & Kebidanan di context menu.',
                4 => 'Stempel ASO (Automatic Stop Order) pada SOAP CPPT khusus akun Apoteker/Farmasi.',
              ),
            'improved' =>
              array(
                0 => 'Validasi otorisasi dokter pada Asmed UGD dan penambahan narasi Rumah Sakit Wahana Pendidikan pada General Consent web & PDF.',
              ),
          ),
      ),
    8 =>
      array(
        'version' => '1.8.0',
        'date' => '2026-07-24',
        'type' => 'minor',
        'title' => 'Persetujuan Umum (General Consent), Signpad & Verifikasi Tanda Tangan',
        'changes' =>
          array(
            'added' =>
              array(
                0 => 'Modul Persetujuan Umum (General Consent) dengan tanda tangan digital (Signpad) dan verifikasi berkas tanda tangan.',
                1 => 'Integrasi tampilan data Pemeriksaan UGD di dalam CPPT Rawat Inap dan sebaliknya.',
              ),
            'improved' =>
              array(
                0 => 'Pembaruan antarmuka SOAP Poliklinik, UGD, dan Rawat Inap serta penyempurnaan Asesmen Awal Kebidanan.',
              ),
          ),
      ),
    9 =>
      array(
        'version' => '1.5.0',
        'date' => '2025-12-30',
        'type' => 'minor',
        'title' => 'Modul EWS, Alert Infeksius & Penguatan Resume Medis / SEP',
        'changes' =>
          array(
            'added' =>
              array(
                0 => 'Modul Early Warning Score (EWS) Maternal, Dewasa, Anak, dan UGD langsung dari form input EWS.',
                1 => 'Alert otomatis Riwayat Infeksius pasien dan alert hasil kritis/abnormal Laboratorium.',
                2 => 'Akses Surat Kontrol, Rujukan, dan Rawat Inap terintegrasi di menu SEP.',
              ),
            'fixed' =>
              array(
                0 => 'Penyempurnaan parameter diagnosa dan stabilitas form Resume Medis Rawat Inap serta reset input EWS.',
              ),
          ),
      ),
    10 =>
      array(
        'version' => '1.2.0',
        'date' => '2024-12-07',
        'type' => 'minor',
        'title' => 'Form Edukasi Obat Pulang, Pemanggilan Pasien & Berkas Penunjang',
        'changes' =>
          array(
            'added' =>
              array(
                0 => 'Form Edukasi Obat Pulang Rawat Inap dan pencatatan awal Monitoring Cairan Pasien.',
                1 => 'Pelacakan estimasi panggil pasien dan pembaruan konfigurasi antrean.',
              ),
            'fixed' =>
              array(
                0 => 'Perbaikan cetak hasil gambar radiologi dan upload berkas pemeriksaan penunjang.',
              ),
          ),
      ),
    11 =>
      array(
        'version' => '1.0.0',
        'date' => '2023-01-05',
        'type' => 'major',
        'title' => 'Rilis Perdana Portal ERM SIMRS Khanza',
        'changes' =>
          array(
            'added' =>
              array(
                0 => 'Portal ERM terintegrasi SIMRS Khanza untuk pelayanan Poliklinik, UGD, dan Rawat Inap.',
                1 => 'Pengisian & monitoring CPPT / SOAP, e-Resep, Pemeriksaan Penunjang (Lab & Radiologi), dan Riwayat Pasien (v1 & v2).',
              ),
          ),
      ),
  ),
];
