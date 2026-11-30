<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Monitoring Transfusi Darah / Produk Darah (RM.60)
     */
    public function up(): void
    {
        if (!Schema::hasTable('rsia_monitoring_transfusi_darah')) {
            Schema::create('rsia_monitoring_transfusi_darah', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->charset = 'latin1';
                $table->collation = 'latin1_swedish_ci';

                $table->increments('id');
                $table->string('no_rawat', 17);

                // Bagian Informasi Kantong / Produk Darah (Atas RM.60)
                $table->enum('golongan_darah', ['A', 'B', 'AB', 'O', '-'])->default('-');
                $table->enum('rhesus', ['+', '-', 'Tidak Tahu'])->default('+');
                $table->string('jenis_darah', 50)->comment('Jenis darah / komponen: WB, PRC, TC, FFP, Cryoprecipitate, dll');
                $table->string('no_kantong', 50)->comment('Nomor kantong darah');
                $table->date('tgl_kadaluarsa')->nullable()->comment('Tanggal kadaluarsa darah');
                $table->integer('transfusi_ke')->default(1)->comment('Transfusi kantong ke-');

                $table->dateTime('waktu_penyerahan')->nullable()->comment('Waktu penyerahan tanggal & jam dari BDRS/UTD');
                $table->string('penerima_darah', 100)->nullable()->comment('Nama penerima darah');
                $table->dateTime('waktu_transfusi')->nullable()->comment('Waktu transfusi tanggal & jam');

                // Bagian Waktu & Periode Monitoring Observasi (RM.60)
                $table->dateTime('tgl_monitoring')->comment('Tanggal & jam pelaksanaan monitoring (input manual user)');
                $table->enum('waktu_observasi', [
                    'Sebelum Transfusi',
                    '15-30 Menit Transfusi',
                    '2 Jam Transfusi',
                    '2 Jam Pasca Transfusi',
                    'Lainnya',
                ])->default('Sebelum Transfusi')->comment('Periode tahapan observasi transfusi');

                // Kondisi / Tanda Vital Pasien
                $table->string('keadaan_umum', 50)->nullable()->default('Baik');
                $table->decimal('suhu', 4, 1)->nullable()->comment('Suhu tubuh (°C)');
                $table->string('nadi', 10)->nullable()->comment('Frekuensi nadi (x/menit)');
                $table->string('tensi', 15)->nullable()->comment('Tekanan darah (mmHg)');
                $table->string('respirasi', 10)->nullable()->comment('Frekuensi napas (x/menit)');
                $table->string('volume_urin', 30)->nullable()->comment('Volume urin (ml)');
                $table->string('warna_urin', 50)->nullable()->comment('Warna urin');

                // Gejala & Tanda Reaksi Transfusi yang Ditemukan (*)
                $table->enum('reaksi_urtikaria', ['0', '1'])->default('0');
                $table->enum('reaksi_demam', ['0', '1'])->default('0');
                $table->enum('reaksi_gatal', ['0', '1'])->default('0');
                $table->enum('reaksi_takikardi', ['0', '1'])->default('0');
                $table->enum('reaksi_nyeri_dada', ['0', '1'])->default('0');
                $table->enum('reaksi_nyeri_kepala', ['0', '1'])->default('0');
                $table->enum('reaksi_syok', ['0', '1'])->default('0')->comment('**) Hubungi DPJP/Dokter Jaga');
                $table->enum('reaksi_sesak_napas', ['0', '1'])->default('0')->comment('**) Hubungi DPJP/Dokter Jaga');
                $table->enum('reaksi_hematuria', ['0', '1'])->default('0')->comment('**) Hubungi DPJP/Dokter Jaga');
                $table->text('gejala_lain')->nullable()->comment('Gejala reaksi transfusi lainnya');
                $table->text('keterangan_evaluasi')->nullable()->comment('Tindakan / instruksi dokter bila ada reaksi');

                // Nama Perawat yang Melakukan Transfusi (Double Check)
                $table->string('petugas_1', 20)->nullable()->comment('NIP Perawat pelaksana 1');
                $table->string('petugas_2', 20)->nullable()->comment('NIP Perawat pelaksana 2 (Double check)');

                // Timestamps (Waktu penginputan record oleh Laravel)
                $table->timestamps();

                // Indeks & Foreign Key
                $table->index('no_rawat', 'idx_transfusi_no_rawat');
                $table->index('tgl_monitoring', 'idx_transfusi_tgl_monitoring');
                $table->index('no_kantong', 'idx_transfusi_no_kantong');

                $table->foreign('no_rawat', 'fk_transfusi_reg_periksa')
                    ->references('no_rawat')
                    ->on('reg_periksa')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rsia_monitoring_transfusi_darah');
    }
};
