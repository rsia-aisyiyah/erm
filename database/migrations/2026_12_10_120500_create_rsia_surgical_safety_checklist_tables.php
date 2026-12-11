<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rsia_surgical_safety_checklists', function (Blueprint $table) {
            $table->id();
            $table->string('no_rawat', 20)->unique();
            $table->date('tanggal_operasi')->nullable();
            $table->string('ruang', 100)->nullable();
            $table->text('diagnosa')->nullable();
            $table->string('created_by', 30)->nullable();
            $table->string('updated_by', 30)->nullable();
            $table->timestamps();
        });

        Schema::create('rsia_ssc_sign_ins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('checklist_id')
                ->constrained('rsia_surgical_safety_checklists')
                ->onDelete('cascade');
            $table->enum('konfirmasi_identitas_gelang', ['Ya', 'Tidak'])->nullable();
            $table->enum('konfirmasi_lokasi_operasi', ['Ya', 'Tidak'])->nullable();
            $table->enum('konfirmasi_prosedur', ['Ya', 'Tidak'])->nullable();
            $table->enum('konfirmasi_persetujuan_operasi', ['Ya', 'Tidak'])->nullable();
            $table->enum('lokasi_operasi_diberi_tanda', ['Ya', 'Tidak'])->nullable();
            $table->enum('lokasi_operasi_tidak_dapat_dilakukan', ['Ya', 'Tidak'])->nullable();
            $table->enum('mesin_obat_anestesi_lengkap', ['Ya', 'Tidak'])->nullable();
            $table->enum('pulse_oximeter_berfungsi', ['Ya', 'Tidak'])->nullable();
            $table->enum('riwayat_alergi', ['Ya', 'Tidak'])->nullable();
            $table->enum('kesulitan_bernapas_risiko_aspirasi', ['Ya', 'Tidak'])->nullable();
            $table->enum('risiko_kehilangan_darah', ['Ya', 'Tidak'])->nullable();
            $table->enum('dua_akses_intravena', ['Ya', 'Tidak'])->nullable();
            $table->string('kd_anestesi', 30)->nullable();
            $table->string('nm_anestesi', 120)->nullable();
            $table->string('nip_perawat_sirkuler', 30)->nullable();
            $table->string('nm_perawat_sirkuler', 120)->nullable();
            $table->dateTime('waktu_simpan')->nullable();
            $table->timestamps();

            $table->unique('checklist_id');
        });

        Schema::create('rsia_ssc_time_outs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('checklist_id')
                ->constrained('rsia_surgical_safety_checklists')
                ->onDelete('cascade');
            $table->enum('menyebutkan_nama_peran_tim', ['Ya', 'Tidak'])->nullable();
            $table->enum('konfirmasi_nama_pasien', ['Ya', 'Tidak'])->nullable();
            $table->enum('konfirmasi_prosedur', ['Ya', 'Tidak'])->nullable();
            $table->enum('konfirmasi_lokasi_insisi', ['Ya', 'Tidak'])->nullable();
            $table->enum('profilaksis_antibiotik_30_menit', ['Ya', 'Tidak'])->nullable();
            $table->string('profilaksis_diberikan_oleh', 120)->nullable();
            $table->enum('bedah_kesulitan_antisipasi', ['Ya', 'Tidak'])->nullable();
            $table->string('bedah_estimasi_lama_jam', 30)->nullable();
            $table->string('bedah_perkiraan_kehilangan_darah_cc', 30)->nullable();
            $table->enum('anestesi_masalah_khusus', ['Ya', 'Tidak'])->nullable();
            $table->enum('anestesi_cek_alat_steril', ['Ya', 'Tidak'])->nullable();
            $table->enum('anestesi_alat_khusus', ['Ya', 'Tidak'])->nullable();
            $table->string('nip_perawat_sirkuler', 30)->nullable();
            $table->string('nm_perawat_sirkuler', 120)->nullable();
            $table->dateTime('waktu_simpan')->nullable();
            $table->timestamps();

            $table->unique('checklist_id');
        });

        Schema::create('rsia_ssc_sign_outs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('checklist_id')
                ->constrained('rsia_surgical_safety_checklists')
                ->onDelete('cascade');
            $table->enum('konfirmasi_nama_prosedur', ['Ya', 'Tidak'])->nullable();
            $table->string('nama_prosedur_tindakan', 255)->nullable();
            $table->enum('jumlah_instrumen_kassa_jarum_sesuai', ['Ya', 'Tidak'])->nullable();
            $table->string('instrumen_pra', 30)->nullable();
            $table->string('instrumen_intra', 30)->nullable();
            $table->string('instrumen_tambah', 30)->nullable();
            $table->string('instrumen_pasca', 30)->nullable();
            $table->string('kassa_lipat_pra', 30)->nullable();
            $table->string('kassa_lipat_intra', 30)->nullable();
            $table->string('kassa_lipat_tambah', 30)->nullable();
            $table->string('kassa_lipat_pasca', 30)->nullable();
            $table->string('kassa_usus_pra', 30)->nullable();
            $table->string('kassa_usus_intra', 30)->nullable();
            $table->string('kassa_usus_tambah', 30)->nullable();
            $table->string('kassa_usus_pasca', 30)->nullable();
            $table->string('jarum_pra', 30)->nullable();
            $table->string('jarum_intra', 30)->nullable();
            $table->string('jarum_tambah', 30)->nullable();
            $table->string('jarum_pasca', 30)->nullable();
            $table->enum('spesimen_diberi_label', ['Ya', 'Tidak'])->nullable();
            $table->enum('masalah_peralatan_operasi', ['Ya', 'Tidak'])->nullable();
            $table->text('pesan_khusus_rr')->nullable();
            $table->string('kd_anestesi', 30)->nullable();
            $table->string('nm_anestesi', 120)->nullable();
            $table->string('kd_operator', 30)->nullable();
            $table->string('nm_operator', 120)->nullable();
            $table->string('nip_perawat_sirkuler', 30)->nullable();
            $table->string('nm_perawat_sirkuler', 120)->nullable();
            $table->dateTime('waktu_simpan')->nullable();
            $table->timestamps();

            $table->unique('checklist_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rsia_ssc_sign_outs');
        Schema::dropIfExists('rsia_ssc_time_outs');
        Schema::dropIfExists('rsia_ssc_sign_ins');
        Schema::dropIfExists('rsia_surgical_safety_checklists');
    }
};
