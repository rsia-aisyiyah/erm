# ERM RSIA Aisyiyah Pekajangan — Portal Rekam Medis Elektronik

![Version](https://img.shields.io/badge/version-2.4.2-1d4ed8?style=flat-square)
![Laravel](https://img.shields.io/badge/Laravel-8.75-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-7.4%20%7C%208.x-777BB4?style=flat-square&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![Database](https://img.shields.io/badge/Database-MySQL%20%2F%20SIMRS%20Khanza-00758F?style=flat-square&logo=mysql&logoColor=white)

Portal **Electronic Medical Record (ERM)** berbasis web dan *mobile/tablet-responsive* untuk **RSIA Aisyiyah Pekajangan – Pekalongan**. Aplikasi ini berfungsi sebagai sistem pendamping (*companion*) yang terintegrasi langsung dengan database **SIMRS Khanza**, memudahkan Dokter, Perawat, Bidan, Farmasi, Gizi, Rekam Medis, dan PPA lainnya dalam mengisi CPPT, asesmen klinis, dokumen kamar operasi/anestesi, kriteria unit intensif, E-MAR, hingga validasi elektronik secara cepat, terstruktur, dan teraudit.

---

## Daftar Isi

- [Arsitektur & Tech Stack](#arsitektur--tech-stack)
- [Spesifikasi Fitur per Modul](#spesifikasi-fitur-per-modul)
  - [1. Rawat Inap (Ranap)](#1-rawat-inap-ranap)
  - [2. Unit Intensif (ICU / PICU / NICU)](#2-unit-intensif-icu--picu--nicu)
  - [3. UGD / IGD](#3-ugd--igd)
  - [4. Poliklinik & Rawat Jalan](#4-poliklinik--rawat-jalan)
  - [5. Kamar Operasi (IBS) & Anestesi](#5-kamar-operasi-ibs--anestesi)
  - [6. Farmasi & E-MAR (Obat Harian / UDD)](#6-farmasi--e-mar-obat-harian--udd)
  - [7. Penunjang Medis, BPJS & SATUSEHAT](#7-penunjang-medis-bpjs--satusehat)
  - [8. Notifikasi Klinis & Validasi Dokter](#8-notifikasi-klinis--validasi-dokter)
  - [9. Audit Log, Keamanan & Menu Dinamis](#9-audit-log-keamanan--menu-dinamis)
  - [10. Antarmuka & Produktivitas (UX)](#10-antarmuka--produktivitas-ux)
- [Daftar Formulir Rekam Medis (RM) & Cetak PDF](#daftar-formulir-rekam-medis-rm--cetak-pdf)
- [Instalasi & Konfigurasi](#instalasi--konfigurasi)
- [Manajemen Rilis & Changelog](#manajemen-rilis--changelog)
- [Catatan Teknis & Operasional](#catatan-teknis--operasional)

---

## Arsitektur & Tech Stack

| Komponen | Teknologi / Paket |
| :--- | :--- |
| **Backend Framework** | Laravel `8.75` (PHP `^7.3 \| ^8.0`) |
| **Database** | MySQL / MariaDB (terintegrasi tabel SIMRS Khanza + tabel ekstensi `rsia_*`) |
| **Composite Key ORM** | `awobaz/compoships` |
| **Server-Side DataTables** | `yajra/laravel-datatables` |
| **Cetak PDF & Barcode/QR** | `barryvdh/laravel-dompdf`, `milon/barcode` |
| **Bridging & Integrasi** | `virusphp/bridging-bpjs`, `guzzlehttp/guzzle`, `nullpunkt/lz-string-php` |
| **Frontend & UI** | Bootstrap `5.3`, Bootstrap Icons, jQuery, Select2, SweetAlert2, Canvas 2D / SVG Chart |
| **Monitoring & Log** | `opcodesio/log-viewer`, Custom `AuditTrail` (`rsia_audit_logs`) |
| **Asset Bundler** | Laravel Mix `6.x` |

---

## Spesifikasi Fitur per Modul

### 1. Rawat Inap (Ranap)
- **CPPT (SOAP) Modern:** Header pasien 2 baris (*sticky*), info tanggal lahir & alamat lengkap, indikator alergi, *left navigation rail*, dan riwayat pemeriksaan terpadu.
- **Grafik Tanda Vital (TTV) & EWS:** Dual-axis Suhu & Nadi terhubung otomatis, tabel waktu pengisian di bawah grafik, serta **Cetak PDF A4 Landscape** dengan grafik SVG dan kolom TTD DPJP.
- **Asesmen Klinis Lengkap:** Asesmen Medis Anak & Kandungan, Asesmen Keperawatan (Anak, Kandungan, Neonatus), Asesmen Nyeri (Dewasa, Anak, Balita, Batita FLACC, Neonatus), Risiko Jatuh (Dewasa & Anak), Asesmen Geriatri, Skrining TB, Skrining Gizi & Permintaan Diet, Monitoring Cairan, Transfer Pasien Antar Ruang, serta Edukasi & Discharge Planning.
- **Resume Medis & Order Surat Kontrol BPJS:** Integrasi kelengkapan berkas medis (*floating panel* & indikator SKRJ), monitoring rencana pulang, kalender libur nasional, dan *outbox* notifikasi WhatsApp.
- **Radiologi 2 Kolom & Fullscreen Viewer:** Gambar rasio penuh di sisi kiri + bacaan radiologi di kanan, dilengkapi *viewer* layar penuh (zoom, putar, geser, tutup dengan `Esc`).

### 2. Unit Intensif (ICU / PICU / NICU)
- **Klasifikasi Otomatis Berdasarkan Usia Pasien:**
  - **NICU (`RM 4P3`):** Usia `0 – 28 hari`
  - **PICU (`RM 4P2`):** Usia `29 hari – 16 tahun 11 bulan 29 hari`
  - **ICU (`RM 4P1`) & Keluar ICU (`RM 4Q1`):** Usia `≥ 17 tahun`
  - Dropdown aksi di **Rawat Inap**, **UGD**, dan tombol cepat **Kamar Operasi** otomatis *enable/disable* sesuai kriteria usia pasien.
- **Kriteria Masuk ICU (`RM 4P1`):** Model triase radio button (Prioritas 1/2/3, default Prioritas 1), struktur master & detail relasional (`rsia_master_kriteria_icu` & `rsia_kriteria_masuk_icu_detail`) yang *scalable*, tarik otomatis Kondisi Pasien dari CPPT Ranap & Diagnosis Medis dari Asesmen Medis, default PJ ICU dinamis (`rsia_erm_settings`), serta cetak PDF resmi.
- **Kriteria Masuk  PICU (`RM 4P2`) & NICU (`RM 4P3`):** Kriteria Mayor/Minor & kesimpulan prioritas (PICU), serta 6 kategori 3 kolom (NICU), lengkap dengan cetak PDF dan default PJ dinamis.
- **Checklist Pasien Keluar ICU (`RM 4Q1`):**
  - 6 kelompok kriteria klinis 3 kolom (`KESADARAN`, `SIRKULASI`, `PERNAPASAN`, `LAIN-LAIN`, `LABORATORIUM`) + `Kondisi lain` (termasuk input bebas `Lainnya`) berbasis master & detail relasional.
  - **Diagnosis Medis** bersifat *free text* dilengkapi pemilih radio (*pilih salah satu*) khusus bagian **Asesmen (A)** dari CPPT pasien.
  - **Proteksi Kepemilikan PPA:** Nama & NIK PPA pembuat dikunci dari *session login*; hanya akun pembuat yang dapat mengubah (*edit*) atau menghapus (*delete*).
  - **Validasi Dokter via Notifikasi:** Mengirim notifikasi validasi ke Dokter PJ ICU / DPJP dan mencetak stempel validasi elektronik pada PDF `RM 4Q1`.

### 3. UGD / IGD
- **Triase Pre-Registrasi:** Input & tautan triase pra-registrasi pasien IGD.
- **CPPT & Asesmen UGD:** Antarmuka selaras dengan Rawat Inap (SOAP modern, Asesmen Medis IGD, Asesmen Keperawatan IGD & Kebidanan).
- **Penunjang Terintegrasi:** Tab Laboratorium (termasuk *Export JPG* instan), Radiologi, Hasil Kritis, dan Upload Berkas Penunjang langsung di dalam modal CPPT.
- **Dropdown Aksi Bertingkat:** Dikelompokkan berdasarkan alur kerja klinis (Asesmen, Penunjang, Terapi & Obat, Transfer & Triase termasuk Kriteria Masuk ICU/PICU/NICU).

### 4. Poliklinik & Rawat Jalan
- **Auto-Panggil Antrean SOAP:** Panggilan pasien otomatis saat dokter membuka SOAP (jika asesmen awal perawat sudah terisi) beserta konfirmasi `Ya/Tidak` pada tombol Selesai.
- **Indikator Alergi Sinkron 2 Arah:** Tampil permanen di header identitas atas dan area Resep.
- **Drawer Riwayat Kunjungan (`Alt+R`):** Menampilkan riwayat kunjungan lintas DPJP secara *default* dengan opsi filter per DPJP.
- **Cek Kepesertaan BPJS & ICare:** Terintegrasi langsung dari antarmuka poliklinik.

### 5. Kamar Operasi (IBS) & Anestesi
- **Jadwal Booking & Laporan Operasi:** Manajemen status operasi (`Menunggu`, `Proses Operasi`, `Selesai`), pengisian & cetak Laporan Operasi, serta pembacaan riwayat aman melalui `RsiaOperasiSafe`.
- **Persetujuan Tindakan Anestesi & Asesmen Pra Anestesi / Sedasi (`RM 14c`):** Tarik otomatis hasil Laboratorium (termasuk tanda Low/High/Kritis), Radiologi, dan CPPT, lengkap dengan cetak PDF.
- **Laporan Tindakan Anestesi (`RM 15`):**
  - Struktur 4 tabel ternormalisasi (`rsia_laporan_tindakan_anestesi`, `pemantauan`, `obat_perintah`, `pemulihan`).
  - Navigasi tab vertikal di sisi kiri, Select2 asisten operasi/anestesi/petugas ruang pemulihan, praisi data dari Laporan Operasi & Asesmen Pra Anestesi, grafik pemantauan 5 menit intra-operatif, serta pemisahan skor pemulihan **Aldrete** (dewasa), **Steward** (anak), dan **Bromage**.
  - Cetak PDF 3 halaman sesuai formulir fisik `RM 15`.
- **Monitoring Transfusi Darah (`RM.60`):** Pemantauan observasi berkala per kantong darah, *double check* petugas, cetak PDF landscape dengan QR Code TTD elektronik, serta notifikasi konfirmasi DPJP.

### 6. Farmasi & E-MAR (Obat Harian / UDD)
- **E-MAR & Permintaan Stok Obat Pasien (UDD):** Permintaan obat harian, jadwal & pencatatan pemberian obat di Rawat Inap dan UGD, serta cetak lembar resmi.
- **Retur & Resep Pulang:** Pengajuan retur sisa stok UDD, resep pulang (non-racikan & racikan), cetak etiket `5 x 5.8`, telaah resep farmasi, serta substitusi obat dengan *consent* dokter (`RM 5A`).
- **Paket Box Obat & BHP:** Bundling paket obat/BHP untuk Kamar Operasi dan ruangan.
- **Notifikasi Respon Farmasi:** Dropdown notifikasi non-intrusif di navbar dengan *floating toast* dan mode senyap saat petugas sedang mengetik ERM.

### 7. Penunjang Medis, BPJS & SATUSEHAT
- **Laboratorium:** Permintaan & tampilan hasil lab, **Export JPG Instan** (Canvas 2D native lengkap identitas & diagnosis), serta pelaporan **Hasil Kritis** dengan verifikasi multi-peran (Petugas Ruang, DPJP, PJ Lab).
- **SEP & Surat Kontrol:** Ringkasan dan filter status penerbitan SEP / Surat Kontrol (SKRJ).
- **Integrasi SATUSEHAT RME:** Modal pemantauan & sinkronisasi data Rekam Medis Elektronik.

### 8. Notifikasi Klinis & Validasi Dokter
Panel notifikasi *floating* real-time (`App\Services\NotificationService` & `content/notifikasi.blade.php`) khusus untuk dokter/petugas terkait:
1. **Verifikasi SBAR** (CPPT Rawat Inap).
2. **Hasil Kritis Laboratorium / Radiologi**.
3. **Konfirmasi Monitoring Transfusi Darah DPJP (`RM.60`)**.
4. **Verifikasi & TTD Elektronik Asesmen Medis Dokter** (UGD, Ranap Anak, Ranap Ibu/Kandungan).
5. **Validasi Dokter Checklist Pasien Keluar ICU (`RM 4Q1`)**.

### 9. Audit Log, Keamanan & Menu Dinamis
- **General `AuditTrail` Trait:** Mencatat otomatis aksi `INSERT` (lengkap dengan seluruh nilai awal yang diinput), `UPDATE` (nilai sebelum → sesudah), dan `DELETE` pada `rsia_audit_logs` & `rsia_audit_log_details` beserta `no_rawat`, `no_rkm_medis`, `user_id`, `username`, `ip_address`, dan `url`.
- **Dashboard Analisis Audit (`/audit-log`):** KPI ringkas, tren harian, distribusi aktivitas per jam, top modul & pengguna, deteksi anomali (penghapusan terbaru, edit berulang, multi-IP, aktivitas dini hari), *diff viewer*, dan **Export CSV** (UTF-8 BOM).
- **Hak Akses Ketat:** Akses menu & tombol Audit Log dikontrol melalui `RsiaErmMenu::canAccessAudit()` (khusus unit IT, Rekam Medis, atau akun yang diberi izin pada menu `audit-log`, tanpa *bypass* Direksi).
- **Manajemen Menu Dinamis (`rsia_erm_menu`):** Pengaturan menu sidebar dan otorisasi per departemen/pengguna secara dinamis.

### 10. Antarmuka & Produktivitas (UX)
- **Shortcut Keyboard Global:** `Enter` untuk konfirmasi popup dialog SweetAlert2, `Esc` untuk menutup popup/toast/dropdown/drawer/modal teratas, `Alt+R` untuk membuka Drawer Riwayat Kunjungan.
- **Stacked Modal Manager:** Pengaturan `z-index` dan *backdrop* otomatis untuk modal bertumpuk agar tidak terjadi *focus-trap loop*.
- **Dynamic Base URL:** Mendukung penempatan aplikasi di berbagai subfolder (`/erm`, `/erm-dev`, atau root `/`) melalui helper `window.ermUrl()`.
- **Tautan Aplikasi Terkait:** Pintasan dinamis menuju **DMS** (`/dms`) dan **RSIAP V2** (`/rsiap-v2`).

---

## Daftar Formulir Rekam Medis (RM) & Cetak PDF

| Kode RM | Nama Formulir | Akses Modul | Format Cetak |
| :--- | :--- | :--- | :--- |
| **RM 4P1** | Kriteria Pasien Masuk ICU | Ranap, UGD, IBS | PDF A4 Portrait |
| **RM 4P2** | Checklist Pasien Masuk PICU | Ranap, UGD, IBS | PDF A4 Portrait |
| **RM 4P3** | Checklist Pasien Masuk NICU | Ranap, UGD, IBS | PDF A4 Portrait |
| **RM 4Q1** | Checklist Pasien Keluar ICU | Ranap & Notifikasi Dokter | PDF A4 Portrait |
| **RM 5A** | Catatan Pemberian Obat (E-MAR) & Substitusi | Ranap, UGD, Farmasi | PDF |
| **RM 14c** | Asesmen Pra Anestesi & Sedasi | IBS, Ranap, UGD | PDF A4 Portrait |
| **RM 15** | Laporan Tindakan Anestesi (Rev. 1) | IBS, Ranap | PDF A4 Portrait (3 Halaman) |
| **RM.60** | Monitoring Transfusi Darah | IBS, Ranap, Notifikasi DPJP | PDF A4 Landscape + QR Code |
| **Grafik TTV** | Grafik Tanda Vital Rawat Inap | Ranap | PDF A4 Landscape (SVG) |
| **Laporan OK** | Laporan Operasi | IBS, Ranap | PDF A4 Portrait |

---

## Instalasi & Konfigurasi

### Prasyarat
- PHP `7.4` atau `8.x` (ekstensi `pdo_mysql`, `mbstring`, `gd`, `dom`, `xml`, `curl`, `zip`)
- Composer `2.x`
- Node.js `16+` & NPM (untuk kompilasi aset jika mengubah JS/CSS)
- MySQL `5.7+` / MariaDB `10.4+` dengan skema database **SIMRS Khanza**

### Langkah Pemasangan

```bash
# 1. Clone repository
git clone https://github.com/rsia-aisyiyah/erm.git
cd erm

# 2. Install dependensi PHP
composer install

# 3. Salin dan sesuaikan file environment
cp .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database SIMRS Khanza dan bridging pada file `.env`:
```env
APP_NAME="ERM RSIA Aisyiyah"
APP_URL=http://localhost/erm

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sikrsia
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
```

Jalankan migrasi tabel ekstensi ERM (`rsia_*`):
```bash
# Catatan: jika menjalankan di PHP 8.2+, tambahkan -d error_reporting=E_ERROR untuk meredam deprecation notice Laravel 8
php -d error_reporting=E_ERROR artisan migrate
```

(Opsional) Kompilasi aset frontend:
```bash
npm install
npm run prod
```

---

## Manajemen Rilis & Changelog

Riwayat pembaruan aplikasi dikelola secara terpusat pada `config/changelog.php` dan ditampilkan kepada pengguna melalui modal **Riwayat Pembaruan Sistem** di footer sidebar (dengan indikator badge *Baru* berbasis `localStorage`).

- **Format Pengelompokan:** Mendukung struktur `modules` (dikelompokkan per modul lengkap dengan ikon & kategori `added`, `improved`, `fixed`) maupun format datar `changes` untuk versi terdahulu.
- **Perintah Rilis Cepat:**
  ```bash
  php artisan app:release patch   # contoh: 2.4.2 -> 2.4.3
  php artisan app:release minor   # contoh: 2.4.2 -> 2.5.0
  php artisan app:release major   # contoh: 2.4.2 -> 3.0.0
  ```

---

## Catatan Teknis & Operasional

1. **Integrasi Database SIMRS Khanza:**
   Aplikasi ini membaca dan menulis langsung ke tabel inti SIMRS Khanza (`reg_periksa`, `pasien`, `kamar_inap`, `pemeriksaan_ranap`, `pemeriksaan_ralan`, `dokter`, `petugas`, `pegawai`, dll.) serta menambahkan tabel ekstensi berawalan `rsia_*` agar tidak merusak skema bawaan Khanza.
2. **Keamanan Data & Kredensial:**
   - File `.env` tidak boleh di-commit ke repository (pastikan kredensial database, BPJS, SATUSEHAT, dan WhatsApp gateway tersimpan hanya di server lokal/produksi).
   - Hak akses **Audit Log** dan **Hapus/Edit dokumen tertentu** (seperti Checklist Keluar ICU) divalidasi di sisi server (HTTP `403 Forbidden`), bukan hanya disembunyikan di antarmuka.
3. **Pengaturan Default Dinamis (`rsia_erm_settings`):**
   Dokter Penanggung Jawab (PJ) default untuk **ICU / PICU / NICU** tidak *hardcoded* — dapat diubah langsung dari modal formulir (tombol *Jadikan Default PJ*) dan otomatis tersimpan ke tabel `rsia_erm_settings`.
4. **Kompatibilitas PHP 8.x pada Laravel 8.75:**
   Saat menjalankan perintah CLI (`artisan`, `migrate`, skrip verifikasi) di environment PHP 8.2–8.4, gunakan `php -d error_reporting=E_ERROR` untuk menghindari pesan *deprecated nullable parameter* dari vendor Laravel 8.

---

**Dikembangkan oleh Tim IT RSIA Aisyiyah Pekajangan – Pekalongan**
Jl. Raya Pekajangan No. 610, Pekajangan, Pekalongan 51172 | [www.rsiaaisyiyah.com](https://www.rsiaaisyiyah.com)
