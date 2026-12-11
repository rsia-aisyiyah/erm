# Changelog ERM

Seluruh perubahan penting pada sistem ERM didokumentasikan pada file ini mengikuti format [Semantic Versioning](https://semver.org/).

## [v2.4.2] - 2026-12-05 (PATCH) — Unit Intensif (ICU/PICU/NICU & Keluar ICU), Anestesi RM 15, Audit Log, Verifikasi Dokter, Dropdown OK & Optimasi SOAP/Riwayat

### Fitur Baru
- Modul Laporan Tindakan Anestesi (RM 15) dengan grafik pemantauan 5 menit intra-operatif & ruang pemulihan, skor pemulihan (Aldrete/Steward/Bromage), serta kartu identitas pasien tetap di semua tab.
- Auto-panggil pasien otomatis saat dokter poliklinik yang sesuai membuka SOAP (jika SOAP awal perawat sudah terisi) beserta konfirmasi Ya/Tidak pada tombol Selesai (Enter untuk Ya, Esc untuk Tidak).
- Info Tanggal Lahir dan Alamat (Desa & Kecamatan dengan ellipsis serta detail alamat lengkap saat disorot) pada header SOAP Poliklinik dan Rawat Inap.
- Shortcut keyboard global: Enter untuk OK/Konfirmasi pada popup dialog dan Esc untuk menutup popup, notifikasi toast, dropdown, drawer riwayat, serta modal teratas.
- Fitur Cetak Grafik Tanda Vital (PDF) format A4 landscape dengan grafik SVG dual-axis, tabel tanggal & waktu pengisian tanpa kolom petugas, serta kolom tanda tangan Dokter DPJP.
- Viewer Full Screen interaktif untuk gambar Radiologi (zoom, putar, geser, native fullscreen, tutup dengan Esc).
- Tautan cepat Aplikasi Terkait di sidebar menuju DMS (`/dms`) dan RSIAP V2 (`/rsiap-v2`) yang mengikuti origin/host URL aktif secara dinamis.
- Dashboard Analisis & Log Audit ERM (`/audit-log`) lengkap dengan KPI, grafik tren & distribusi jam, deteksi anomali, diff viewer, export CSV, serta hak akses dinamis khusus IT & Rekam Medis (tanpa bypass Direksi) dan proteksi tombol audit di seluruh modal klinis.
- Form modal & cetak PDF resmi Kriteria Pasien Masuk ICU (RM 4P1), Kriteria Masuk  PICU (RM 4P2 — Kriteria Mayor/Minor & kesimpulan prioritas), Kriteria Masuk  NICU (RM 4P3 — 6 kategori 3 kolom), serta Checklist Pasien Keluar ICU (RM 4Q1) dengan auto-tarik CPPT terakhir & diagnosis asesmen, enable/disable otomatis sesuai usia, dan Audit Log.
- Notifikasi floating & daftar Verifikasi/Validasi Dokter untuk Asesmen Medis (UGD, Ranap Anak, Ranap Ibu/Kandungan — tabel `rsia_verif_asesmen_medis`) dan Checklist Keluar ICU (RM 4Q1) lengkap dengan pencatatan waktu verifikasi dan Audit Log.
- Konten lengkap Asesmen Kebidanan (Rawat Jalan & Rawat Inap) serta Asesmen Keperawatan (Anak/Bayi Ralan, Anak Ranap, Neonatus Ranap, & UGD) lengkap dengan tombol cetak PDF pada Riwayat Pasien (`#modalRiwayatV2` dan Tab Riwayat SOAP Poliklinik) tanpa mengubah layout.

### Peningkatan
- Tombol aksi pada tabel Jadwal & Laporan Kamar Operasi diubah menjadi dropdown bertingkat gaya Rawat Inap (`OperasiDropdownMenu`) mencakup akses cepat CPPT (SOAP), Operasi & Anestesi, Transfusi & Unit Intensif (ICU/PICU/NICU sesuai usia), Riwayat Pasien, Cetak PDF, dan Hapus Jadwal.
- Indikator Alergi pada SOAP Poliklinik dan Rawat Inap diposisikan selalu tampil di header identitas paling atas (dapat diklik ke input Alergi & sinkron 2 arah dengan area Resep), serta menu Kelengkapan Berkas pada SOAP Rawat Inap dipindah ke bawah Pemeriksaan UGD.
- Drawer Overlay Riwayat Kunjungan Poliklinik (`Alt+R`) dioptimalkan dengan paginasi default 10 kunjungan terbaru (`mode=overlay`), tombol Muat Berikutnya, query `aturan_pakai` terindeks per `no_rawat`, cache client-side (~9× lebih cepat), serta profil font yang disamakan dengan isi form SOAP.
- Textarea SOAP Poliklinik (Subjek, Objek, Asesmen, Instruksi, Plan) mendukung resize vertikal bebas (resize horizontal dinonaktifkan) dilengkapi tombol cepat **Perlebar** (editor lebar dengan pintasan Esc), dan posisi scroll modal SOAP otomatis reset ke atas saat modal ditutup/dibuka kembali atau berpindah tab.
- Penyeragaman urutan tampilan identitas pasien menjadi **Tanggal Lahir terlebih dahulu diikuti Usia** di seluruh header SOAP (Poliklinik & Rawat Inap), Modal Riwayat Pasien, dan partial asesmen.
- Modal Cek Status Kepesertaan BPJS di Poliklinik disamakan tampilannya dengan modal BPJS di Rawat Inap.
- Input Perawat Ruang Pemulihan, Dokter Ruang Pemulihan, dan Perawat Ruangan pada Laporan Tindakan Anestesi menggunakan Select2 dengan pencarian.
- Tampilan Hasil Radiologi Rawat Inap diperbarui menjadi 2 kolom (gambar full rasio di kiri + keterangan & hasil bacaan di kanan dengan ukuran font diperbesar).
- Grafik Tanda Vital Rawat Inap diperbarui agar garis Suhu & Nadi tetap saling terhubung meski ada data kosong, dilengkapi warning tidak ada TTV, dual sumbu Y sejajar, serta tabel waktu dan tanggal pengisian di bawah grafik.

### Perbaikan Bug
- Data operasi pada Riwayat Pasien (tampilan lama maupun tampilan baru) diperbaiki agar menggunakan model `RsiaOperasiSafe`.
- Perbaikan error JavaScript saat membuka Asesmen Keperawatan Anak pada Riwayat Pasien (eager loading relasi `regPeriksa.pasien` & *null-safe rendering*).
- Perbaikan posisi dropdown pencarian obat resep Rawat Jalan & UGD agar menempel presisi pada kolom input.
- Perbaikan sinkronisasi tombol PANGGIL / RE-CALL, SELESAI, dan BATAL serta counter panggilan pasien poliklinik.

## [v2.4.1] - 2026-12-02 (PATCH) — Asesmen Pra Anestesi & Sedasi (RM 14c), Akses Transfusi OK & Penyempurnaan UI Modal

### Fitur Baru
- Modul Asesmen Pra Anestesi dan Sedasi (RM 14c) lengkap dengan CRUD, Audit Log, dan cetak PDF RM 14c (akses dari Kamar Operasi, Rawat Inap, dan UGD).
- Fitur tarik otomatis hasil Laboratorium (termasuk pilihan item & keterangan Low/High/Kritis), tarik bacaan Radiologi, serta tarik data CPPT pilihan (Keluhan dari Pemeriksaan Ranap, TTV, Kesadaran, Alergi, dan Diagnosa).
- Select2 Dokter Anestesi dengan auto-select akun dokter yang sedang login, input Puasa numerik (Jam), serta opsi Perawatan Pasca Anestesi (Rawat Jalan, Rawat Inap, ICU, PICU, NICU).
- Tombol Transfusi langsung pada kolom aksi tabel Jadwal Operasi di halaman Kamar Operasi (IBS) untuk membuka modal Monitoring Transfusi Darah (RM.60).
- Tombol pintas Monitoring Transfusi pada header modal Laporan Operasi untuk akses cepat tanpa konflik z-index.

### Perbaikan Bug
- Perbaikan tata letak dan tampilan tombol tutup (X) pada header modal Riwayat Pembaruan (Changelog).

## [v2.4.0] - 2026-12-01 (MINOR) — Pembaruan CPPT UGD, Penunjang & Export JPG Laboratorium

### Fitur Baru
- Tab Pemeriksaan Penunjang (Laboratorium & Berkas) dan Tab Radiologi langsung di dalam modal CPPT UGD.
- Fitur Export JPG instan untuk hasil laboratorium lengkap dengan identitas pasien dan diagnosis (tersedia di CPPT UGD, CPPT Rawat Inap, dan Modal Pemeriksaan Penunjang).
- Pengelompokan dropdown aksi pasien UGD berdasarkan kategori pemeriksaan/input (serupa Rawat Inap).
- Akses Modal Laporan Operasi langsung dari dropdown aksi Rawat Inap (kategori Tindakan Operasi & Anestesi).
- Sistem Changelog & Versi Aplikasi di footer sidebar lengkap dengan Artisan command app:release.

### Peningkatan
- Tampilan modal CPPT UGD diselaraskan dengan CPPT Rawat Inap (Sticky Patient Header, Detail Identitas collapsible, Left Navigation Rail, dan Form SOAP modern).
- Optimasi export JPG laboratorium menggunakan Canvas 2D native sehingga unduhan berlangsung instan tanpa jeda loading lama.

### Perbaikan Bug
- Perbaikan selector tab pada modal Pemeriksaan Penunjang agar tidak menutup tab aktif di modal CPPT saat dibuka bersamaan.

## [v2.3.0] - 2026-11-30 (MINOR) — Monitoring Transfusi Darah (RM.60), Cetak PDF QR & Validasi DPJP

### Fitur Baru
- Cetak PDF dinamis landscape hasil Monitoring Transfusi Darah (RM.60) dengan QR Code tanda tangan elektronik petugas (double check) dan status validasi DPJP.
- Alur notifikasi dan modal khusus Konfirmasi Transfusi Darah oleh DPJP beserta sinkronisasi otomatis golongan darah dari status pasien.
- Akses Monitoring Transfusi Darah langsung dari modul Kamar Operasi dan Modal Laporan Operasi.
- Integrasi Audit Log penuh pada aktivitas Monitoring Transfusi Darah.

### Peningkatan
- Input Nama Penerima Darah menggunakan Select2 data pegawai dengan default petugas yang sedang login.

### Perbaikan Bug
- Perbaikan tata letak tombol tutup (Close) pada modal konfirmasi transfusi milik DPJP.

## [v2.2.0] - 2026-11-28 (MINOR) — Kamar Operasi, Manajemen Menu Dinamis, Monitoring Cairan & Order Kontrol WA

### Fitur Baru
- Modul Kamar Operasi (Jadwal Operasi & Laporan Operasi).
- Manajemen Menu & Hak Akses Dinamis (rsia_erm_menu) dengan mode pengaturan vertikal.
- Modul Monitoring Cairan dan panel floating kelengkapan berkas medis Rawat Inap.
- Order Surat Kontrol BPJS otomatis pada Resume Rawat Inap lengkap dengan kalender libur nasional dan outbox notifikasi WhatsApp.
- Master & bundling Paket Box Obat & BHP untuk Kamar Operasi dan ruangan.
- Integrasi consent dokter pada substitusi obat dan notifikasi konfirmasi di E-MAR serta formulir RM 5A.

### Peningkatan
- Pembaruan antarmuka halaman Login ERM yang lebih modern dan responsif beserta master tipografi.

### Perbaikan Bug
- Sinkronisasi order surat kontrol tetap berjalan saat mengubah resume lama meskipun tidak ada perubahan field.
- Penyesuaian path bootstrap dinamis agar aplikasi berjalan stabil di berbagai subfolder server.

## [v2.1.0] - 2026-10-30 (MINOR) — E-MAR (Obat Harian / UDD), Retur Farmasi, Resep Pulang & Summary SEP

### Fitur Baru
- Modul Permintaan Stok Obat Pasien (Obat Harian / UDD) & Pemberian Obat (E-MAR) untuk Rawat Inap dan UGD lengkap dengan cetak lembar resmi.
- Modul Retur Sisa Stok UDD Rawat Inap, Resep Pulang (termasuk racikan), cetak etiket 5x5.8, dan indikator telaah resep.
- Notifikasi respon Farmasi ke Rawat Inap dan pemisahan display antrean resep racikan vs non-racikan.
- Summary counter dan filter status Surat Kontrol / SKU (Terbit vs Belum Terbit) di menu SEP.

### Peningkatan
- Konsolidasi tab menu Farmasi Resep menjadi 5 tab rapi dalam 1 baris dengan sub-tab retur rawat inap.
- Edit jumlah inline dan edit item order permintaan obat harian pasien.

## [v2.0.0] - 2026-10-02 (MAJOR) — Integrasi SATUSEHAT RME (SSRME V2.0) & Offcanvas Riwayat Kunjungan SOAP

### Fitur Baru
- Integrasi penuh SATUSEHAT Rekam Medis Elektronik (SSRME V2.0) untuk mode Reguler (Consent 4-langkah sesuai juknis) dan mode Emergency khusus UGD.
- Offcanvas side-panel Riwayat Kunjungan Pasien di tab SOAP lengkap dengan shortcut keyboard (Alt+R, Alt+H, F2, Esc) dan tombol Copy A.
- Master 17 diagnosa keperawatan aktif UGD (MasterAskepUgdSeeder).

### Peningkatan
- Kelengkapan tanda vital (BB, TB, RR, GCS) pada ringkasan daftar SOAP.
- Opsi membuka viewer SATUSEHAT RME di tab baru atau jendela popup.

## [v1.9.0] - 2026-08-28 (MINOR) — Triase Pre-Registrasi UGD (ATS), Asesmen Geriatri, Gizi & Transfer Pasien

### Fitur Baru
- Fitur Triase UGD Sebelum Registrasi (Pre-Registration Triage) dengan matriks indikator ATS lengkap, penautan data (linking), dan Tarik Data realtime ke Form Asmed UGD.
- Modul lengkap Asesmen Awal Geriatri (RM 06 K/2015) 4 tab beserta cetak PDF 3 halaman di Ranap & UGD.
- Form Skrining Gizi, Lembar Permintaan Diet Pasien (sinkron master diet SIMRS), dan cetak PDF riwayat diet.
- Menu Transfer Pasien Antar Ruang dan aktivasi Asesmen Keperawatan UGD & Kebidanan di context menu.
- Stempel ASO (Automatic Stop Order) pada SOAP CPPT khusus akun Apoteker/Farmasi.

### Peningkatan
- Validasi otorisasi dokter pada Asmed UGD dan penambahan narasi Rumah Sakit Wahana Pendidikan pada General Consent web & PDF.

## [v1.8.0] - 2026-07-24 (MINOR) — Persetujuan Umum (General Consent), Signpad & Verifikasi Tanda Tangan

### Fitur Baru
- Modul Persetujuan Umum (General Consent) dengan tanda tangan digital (Signpad) dan verifikasi berkas tanda tangan.
- Integrasi tampilan data Pemeriksaan UGD di dalam CPPT Rawat Inap dan sebaliknya.

### Peningkatan
- Pembaruan antarmuka SOAP Poliklinik, UGD, dan Rawat Inap serta penyempurnaan Asesmen Awal Kebidanan.

## [v1.5.0] - 2025-12-30 (MINOR) — Modul EWS, Alert Infeksius & Penguatan Resume Medis / SEP

### Fitur Baru
- Modul Early Warning Score (EWS) Maternal, Dewasa, Anak, dan UGD langsung dari form input EWS.
- Alert otomatis Riwayat Infeksius pasien dan alert hasil kritis/abnormal Laboratorium.
- Akses Surat Kontrol, Rujukan, dan Rawat Inap terintegrasi di menu SEP.

### Perbaikan Bug
- Penyempurnaan parameter diagnosa dan stabilitas form Resume Medis Rawat Inap serta reset input EWS.

## [v1.2.0] - 2024-12-07 (MINOR) — Form Edukasi Obat Pulang, Pemanggilan Pasien & Berkas Penunjang

### Fitur Baru
- Form Edukasi Obat Pulang Rawat Inap dan pencatatan awal Monitoring Cairan Pasien.
- Pelacakan estimasi panggil pasien dan pembaruan konfigurasi antrean.

### Perbaikan Bug
- Perbaikan cetak hasil gambar radiologi dan upload berkas pemeriksaan penunjang.

## [v1.0.0] - 2023-01-05 (MAJOR) — Rilis Perdana Portal ERM SIMRS Khanza

### Fitur Baru
- Portal ERM terintegrasi SIMRS Khanza untuk pelayanan Poliklinik, UGD, dan Rawat Inap.
- Pengisian & monitoring CPPT / SOAP, e-Resep, Pemeriksaan Penunjang (Lab & Radiologi), dan Riwayat Pasien (v1 & v2).
