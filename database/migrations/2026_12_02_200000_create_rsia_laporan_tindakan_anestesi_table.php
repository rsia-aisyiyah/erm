<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRsiaLaporanTindakanAnestesiTable extends Migration
{
    public function up()
    {
        // TABEL UTAMA: Informasi, Identitas, Tim, Pratindakan, Teknik & Ringkasan Intra-Op
        if (!Schema::hasTable('rsia_laporan_tindakan_anestesi')) {
            Schema::create('rsia_laporan_tindakan_anestesi', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('no_rawat', 20)->index();
                $table->date('tanggal')->index();

                // Header & Waktu Tindakan (RM 15 Hal. 1)
                $table->string('sifat_tindakan', 20)->default('Elektif'); // Cito / Elektif
                $table->string('alergi', 255)->nullable();
                $table->string('anestesi_mulai', 10)->nullable();
                $table->string('anestesi_selesai', 10)->nullable();
                $table->string('anestesi_lama', 50)->nullable();
                $table->string('operasi_mulai', 10)->nullable();
                $table->string('operasi_selesai', 10)->nullable();
                $table->string('operasi_lama', 50)->nullable();

                // Diagnosis & Tindakan
                $table->text('diagnosis_awal')->nullable();
                $table->text('rencana_tindakan')->nullable();
                $table->text('tindakan_dilakukan')->nullable();
                $table->text('diagnosis_setelah_tindakan')->nullable();

                // Tim Operasi & Anestesi
                $table->string('kd_operator', 20)->nullable()->index();
                $table->string('asisten_operator', 255)->nullable();
                $table->string('kd_dokter_anestesi', 20)->nullable()->index();
                $table->string('penata_anestesi', 255)->nullable();
                $table->text('asisten_anestesi')->nullable(); // JSON array
                $table->text('perawat')->nullable(); // JSON array

                // Pemeriksaan Pratindakan
                $table->string('pra_td', 30)->nullable();
                $table->string('pra_hr', 30)->nullable();
                $table->string('pra_rr', 30)->nullable();
                $table->string('pra_suhu', 30)->nullable();
                $table->string('pra_bb', 30)->nullable();
                $table->string('pra_asa', 30)->nullable();
                $table->string('pra_hb', 30)->nullable();
                $table->string('pra_ht', 30)->nullable();
                $table->string('pra_gol_darah', 20)->nullable();
                $table->string('pra_kesan_ekg', 255)->nullable();
                $table->string('pra_lain_lain', 255)->nullable();

                // Premedikasi
                $table->string('premedikasi_lokasi', 150)->nullable();
                $table->text('premedikasi_obat')->nullable();
                $table->string('oksigenasi_menit', 30)->nullable();
                $table->string('oksigenasi_liter', 30)->nullable();

                // Teknik Anestesi
                $table->string('teknik_iv', 50)->nullable();
                $table->string('teknik_umum_inhalasi', 80)->nullable();
                $table->string('teknik_alat_nafas', 150)->nullable();
                $table->string('teknik_ventilasi', 50)->nullable();
                $table->string('teknik_regional', 80)->nullable();
                $table->string('regional_posisi', 100)->nullable();
                $table->string('regional_level', 80)->nullable();
                $table->string('regional_pendekatan', 50)->nullable();
                $table->string('regional_obat', 150)->nullable();
                $table->string('regional_volume', 50)->nullable();

                // Infus & CVC
                $table->string('infus_tangan', 30)->nullable();
                $table->string('infus_kaki', 30)->nullable();
                $table->string('infus_lokasi', 150)->nullable();
                $table->string('infus_jarum', 80)->nullable();
                $table->string('cvc_terpasang', 20)->nullable();
                $table->string('cvc_lokasi', 150)->nullable();

                // Keterangan & Komplikasi
                $table->text('keterangan_lain')->nullable();
                $table->text('komplikasi_akut')->nullable();
                $table->text('penanganan_komplikasi')->nullable();

                // Pengaturan Grafik & Ringkasan Intra-Op (Hal. 1)
                $table->string('jam_mulai_grafik', 10)->default('08:00');
                $table->unsignedSmallInteger('interval_menit')->default(5);
                $table->text('obat_induksi')->nullable();
                $table->text('maintenance_anestesi')->nullable();
                $table->string('posisi_pasien', 120)->nullable();
                $table->text('cairan_masuk')->nullable(); // JSON
                $table->text('cairan_keluar')->nullable(); // JSON
                $table->text('kejadian_penting')->nullable();

                // Data Lahir Bayi (Khusus SC / Obstetri RSIA)
                $table->string('bayi_lahir_jam', 20)->nullable();
                $table->string('bayi_jk', 10)->nullable();
                $table->string('bayi_bb', 30)->nullable();
                $table->string('bayi_apgar', 30)->nullable();

                $table->string('nip_petugas', 30)->nullable()->index();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('rsia_laporan_tindakan_anestesi');
    }
}
