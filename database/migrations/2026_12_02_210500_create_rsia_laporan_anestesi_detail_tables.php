<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRsiaLaporanAnestesiDetailTables extends Migration
{
    public function up()
    {
        // 1. TABEL PEMANTAUAN FISIOLOGIS (5 Menit — Intra-Op & Ruang Pemulihan, 1 baris per titik waktu)
        if (!Schema::hasTable('rsia_laporan_anestesi_pemantauan')) {
            Schema::create('rsia_laporan_anestesi_pemantauan', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('laporan_id')->index();
                $table->string('no_rawat', 20)->index();
                $table->string('fase', 20)->default('intra'); // intra | recovery
                $table->unsignedSmallInteger('slot')->default(0);
                $table->unsignedSmallInteger('menit_ke')->default(0);
                $table->string('waktu', 10)->nullable();

                // Tanda Vital
                $table->unsignedSmallInteger('td_sistolik')->nullable();
                $table->unsignedSmallInteger('td_diastolik')->nullable();
                $table->unsignedSmallInteger('nadi')->nullable();
                $table->unsignedSmallInteger('respirasi')->nullable();
                $table->unsignedTinyInteger('spo2')->nullable();
                $table->decimal('suhu', 4, 1)->nullable();

                // Gas & Inhalasi Baris Atas Grafik
                $table->string('gas_o2', 20)->nullable();
                $table->string('gas_n2o', 20)->nullable();
                $table->string('gas_f', 20)->nullable();
                $table->string('gas_e', 20)->nullable();

                // Simbol Marker Resmi RM 15
                $table->boolean('anestesi_x')->default(false);
                $table->boolean('intubasi_ekstubasi_t')->default(false);
                $table->boolean('operasi_o')->default(false);

                $table->text('catatan')->nullable();
                $table->string('nip_petugas', 30)->nullable()->index();
                $table->timestamps();

                $table->unique(['laporan_id', 'fase', 'slot'], 'lta_pemantauan_unique_slot');
                $table->foreign('laporan_id', 'fk_lta_pemantauan_laporan')
                    ->references('id')
                    ->on('rsia_laporan_tindakan_anestesi')
                    ->onDelete('cascade');
            });
        }

        // 2. TABEL PEMAKAIAN OBAT / BAHAN / ALAT & PERINTAH DI RUANGAN (RM 15 Hal. 2)
        if (!Schema::hasTable('rsia_laporan_anestesi_obat_perintah')) {
            Schema::create('rsia_laporan_anestesi_obat_perintah', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('laporan_id')->unique();
                $table->string('no_rawat', 20)->index();

                // 4 Kelompok Pemakaian Obat/Alat (JSON terstruktur)
                $table->longText('pemakaian_obat_suntik')->nullable();
                $table->longText('pemakaian_obat_inhalasi')->nullable();
                $table->longText('pemakaian_cairan')->nullable();
                $table->longText('pemakaian_alat')->nullable();

                // Perintah di Ruangan (berlaku 24 jam post operasi)
                $table->string('pengawasan_jam', 100)->nullable();
                $table->string('kegawatan_hubungi', 255)->nullable();
                $table->text('program_cairan')->nullable();
                $table->text('program_analgetik')->nullable();
                $table->string('jika_mual', 255)->nullable();
                $table->string('jika_menggigil', 255)->nullable();
                $table->string('tensi_batas', 50)->nullable();
                $table->string('tensi_lakukan', 255)->nullable();
                $table->text('catatan_lain')->nullable();
                $table->string('nama_asisten', 150)->nullable();
                $table->string('jam_perintah', 10)->nullable();

                $table->string('nip_petugas', 30)->nullable()->index();
                $table->timestamps();

                $table->foreign('laporan_id', 'fk_lta_obat_perintah_laporan')
                    ->references('id')
                    ->on('rsia_laporan_tindakan_anestesi')
                    ->onDelete('cascade');
            });
        }

        // 3. TABEL RUANG PEMULIHAN (RR) & SCORING ALDRETE / STEWARD / BROMAGE (RM 15 Hal. 3)
        if (!Schema::hasTable('rsia_laporan_anestesi_pemulihan')) {
            Schema::create('rsia_laporan_anestesi_pemulihan', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('laporan_id')->unique();
                $table->string('no_rawat', 20)->index();

                $table->string('jam_masuk', 10)->nullable();
                $table->string('jam_keluar', 10)->nullable();
                $table->string('perawat_rr', 150)->nullable();
                $table->string('dokter_rr', 150)->nullable();
                $table->string('perawat_ruangan', 150)->nullable();
                $table->string('jam_mulai_grafik', 10)->nullable();
                $table->text('catatan_tambahan')->nullable();
                $table->text('obat_diberikan')->nullable();

                // Scoring Pasca Anestesi (JSON)
                $table->text('aldrete_score')->nullable();
                $table->text('steward_score')->nullable();
                $table->text('bromage_score')->nullable();
                $table->text('keterangan_lain')->nullable();

                $table->string('nip_petugas', 30)->nullable()->index();
                $table->timestamps();

                $table->foreign('laporan_id', 'fk_lta_pemulihan_laporan')
                    ->references('id')
                    ->on('rsia_laporan_tindakan_anestesi')
                    ->onDelete('cascade');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('rsia_laporan_anestesi_pemulihan');
        Schema::dropIfExists('rsia_laporan_anestesi_obat_perintah');
        Schema::dropIfExists('rsia_laporan_anestesi_pemantauan');
    }
}
