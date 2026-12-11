<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Lembar Verifikasi & Penandaan Lokasi Pasien Praoperasi (multiple per no_rawat)
        Schema::create('rsia_verifikasi_lokasi_praoperasis', function (Blueprint $table) {
            $table->id();
            $table->string('no_rawat', 20)->index();
            $table->string('ruang', 100)->nullable();
            $table->date('tanggal_asesmen')->nullable();
            $table->time('jam_asesmen')->nullable();
            $table->json('data_form')->nullable();
            $table->longText('img_depan')->nullable();
            $table->longText('img_belakang')->nullable();
            $table->longText('img_kanan')->nullable();
            $table->longText('img_kiri')->nullable();
            $table->text('deskripsi_singkat')->nullable();
            $table->string('nama_pasien_keluarga', 120)->nullable();
            $table->string('kd_dokter_operator', 30)->nullable()->index();
            $table->string('nm_dokter_operator', 120)->nullable();
            $table->enum('status_verif_operator', ['Belum', 'Terverifikasi'])->default('Belum');
            $table->dateTime('waktu_verif_operator')->nullable();
            $table->string('kd_dokter_anestesi', 30)->nullable()->index();
            $table->string('nm_dokter_anestesi', 120)->nullable();
            $table->enum('status_verif_anestesi', ['Belum', 'Terverifikasi'])->default('Belum');
            $table->dateTime('waktu_verif_anestesi')->nullable();
            $table->string('nip_perawat', 30)->nullable();
            $table->string('nm_perawat', 120)->nullable();
            $table->timestamps();
        });

        // 2. Asuhan Keperawatan Perioperatif Instalasi Bedah (multiple per no_rawat, 3 tab mandiri)
        Schema::create('rsia_askep_perioperatifs', function (Blueprint $table) {
            $table->id();
            $table->string('no_rawat', 20)->index();
            $table->date('tgl_operasi')->nullable();
            $table->text('diagnosa_pre_op')->nullable();
            $table->text('diagnosa_post_op')->nullable();
            $table->string('nip_perawat', 30)->nullable();
            $table->string('nm_perawat', 120)->nullable();
            $table->timestamps();
        });

        Schema::create('rsia_askep_perioperatif_pres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('askep_id')->constrained('rsia_askep_perioperatifs')->onDelete('cascade')->unique();
            $table->json('data_pre')->nullable();
            $table->string('nip_perawat', 30)->nullable();
            $table->string('nm_perawat', 120)->nullable();
            $table->dateTime('waktu_simpan')->nullable();
            $table->timestamps();
        });

        Schema::create('rsia_askep_perioperatif_durantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('askep_id')->constrained('rsia_askep_perioperatifs')->onDelete('cascade')->unique();
            $table->json('data_durante')->nullable();
            $table->string('nip_perawat', 30)->nullable();
            $table->string('nm_perawat', 120)->nullable();
            $table->dateTime('waktu_simpan')->nullable();
            $table->timestamps();
        });

        Schema::create('rsia_askep_perioperatif_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('askep_id')->constrained('rsia_askep_perioperatifs')->onDelete('cascade')->unique();
            $table->json('data_post')->nullable();
            $table->string('nip_perawat', 30)->nullable();
            $table->string('nm_perawat', 120)->nullable();
            $table->dateTime('waktu_simpan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rsia_askep_perioperatif_posts');
        Schema::dropIfExists('rsia_askep_perioperatif_durantes');
        Schema::dropIfExists('rsia_askep_perioperatif_pres');
        Schema::dropIfExists('rsia_askep_perioperatifs');
        Schema::dropIfExists('rsia_verifikasi_lokasi_praoperasis');
    }
};
