<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRsiaAsesmenPraAnestesiTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('rsia_asesmen_pra_anestesi')) {
            Schema::create('rsia_asesmen_pra_anestesi', function (Blueprint $table) {
                $table->id();
                $table->string('no_rawat', 20)->index();
                $table->date('tanggal');
                $table->time('jam');
                $table->string('kd_dokter_anestesi', 20)->nullable()->index();
                $table->string('nip_petugas', 20)->nullable();

                // SUBYEKTIF
                $table->text('keluhan')->nullable();
                $table->enum('riwayat_asma', ['Tidak', 'Ya'])->default('Tidak');
                $table->enum('alergi', ['Tidak', 'Ya'])->default('Tidak');
                $table->enum('dm', ['Tidak', 'Ya'])->default('Tidak');
                $table->enum('hipertensi', ['Tidak', 'Ya'])->default('Tidak');
                $table->string('penyakit_lain', 255)->nullable();
                $table->enum('merokok', ['Tidak', 'Ya'])->default('Tidak');
                $table->string('merokok_btg_hari', 100)->nullable();
                $table->enum('nyeri_dada_jantung', ['Tidak', 'Ya'])->default('Tidak');
                $table->enum('stroke_tia', ['Tidak', 'Ya'])->default('Tidak');
                $table->enum('tbc_ppok', ['Tidak', 'Ya'])->default('Tidak');
                $table->string('riwayat_operasi', 255)->nullable();
                $table->string('jenis_anestesi_riwayat', 255)->nullable();
                $table->string('komplikasi_riwayat', 255)->nullable();

                // OBYEKTIF
                $table->string('keadaan_umum', 150)->nullable();
                $table->string('td', 30)->nullable();
                $table->string('nadi', 30)->nullable();
                $table->string('rr', 30)->nullable();
                $table->string('suhu', 30)->nullable();
                $table->string('conjunctiva', 150)->nullable();
                $table->string('level_mallapati', 30)->nullable();
                $table->string('thorax', 255)->nullable();
                $table->string('abdomen', 255)->nullable();
                $table->string('extremitas', 255)->nullable();
                $table->text('laboratorium')->nullable();
                $table->text('ekg')->nullable();
                $table->text('foto_rontgen')->nullable();
                $table->text('penunjang_lain')->nullable();

                // ASESMENT
                $table->text('diagnosa')->nullable();
                $table->string('asa', 30)->nullable();
                $table->text('rencana_tindakan')->nullable();
                $table->text('masalah')->nullable();

                // PLANNING
                $table->text('premedikasi')->nullable();
                $table->integer('puasa_jam')->nullable();

                // PERENCANAAN ANESTESI DAN SEDASI
                $table->boolean('teknik_sedasi')->default(false);
                $table->string('teknik_sedasi_ket', 255)->nullable();
                $table->boolean('teknik_ga')->default(false);
                $table->string('teknik_ga_ket', 255)->nullable();
                $table->text('regional')->nullable(); // JSON array: Spinal, Epidural, Kaudal, Blok perifer
                $table->string('persediaan_darah', 255)->nullable();
                $table->text('teknis_khusus')->nullable(); // JSON array: Hipotensi, Ventilasi satu paru, TCI, Lain-lain
                $table->string('teknis_khusus_lain', 255)->nullable();
                $table->text('monitoring')->nullable(); // JSON array: EKG Lead, SpO2, NIBP, Temperatur, Arteri line, CVP, EtCO2, BIS, Lain-lain
                $table->string('monitoring_ekg_ket', 150)->nullable();
                $table->string('monitoring_arteri_ket', 150)->nullable();
                $table->string('monitoring_lain_ket', 255)->nullable();
                $table->string('perawatan_pasca_anestesi', 50)->nullable(); // Rawat Jalan, Rawat Inap, ICU, PICU, NICU

                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('rsia_asesmen_pra_anestesi');
    }
}
