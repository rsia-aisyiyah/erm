<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Arsitektur One-to-Many Transfusi Darah (RM.60)
     * Master: rsia_transfusi_darah (Data Kantong / Pemberian Transfusi)
     * Detail: rsia_transfusi_darah_detail (Pemantauan Observasi Berkala)
     */
    public function up(): void
    {
        // Bersihkan tabel flat sementara jika ada
        Schema::dropIfExists('rsia_monitoring_transfusi_darah');

        // 1. TABEL MASTER: KANTONG / PEMBERIAN TRANSFUSI DARAH
        if (!Schema::hasTable('rsia_transfusi_darah')) {
            Schema::create('rsia_transfusi_darah', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->charset = 'latin1';
                $table->collation = 'latin1_swedish_ci';

                $table->increments('id');
                $table->string('no_rawat', 17);

                // Identitas Kantong & Komponen Darah
                $table->integer('transfusi_ke')->default(1)->comment('Pemberian transfusi kantong ke- (1, 2, 3...)');
                $table->string('no_kantong', 50)->comment('Nomor barcode / kantong darah');
                $table->string('jenis_darah', 50)->comment('Jenis darah: PRC, WB, TC, FFP, Cryoprecipitate, dll');
                $table->enum('golongan_darah', ['A', 'B', 'AB', 'O', '-'])->default('-');
                $table->enum('rhesus', ['+', '-', 'Tidak Tahu'])->default('+');
                $table->date('tgl_kadaluarsa')->nullable()->comment('Tanggal kadaluarsa darah');

                // Penyerahan BDRS & Waktu Mulai
                $table->dateTime('waktu_penyerahan')->nullable()->comment('Waktu penyerahan dari BDRS/UTD');
                $table->string('penerima_darah', 100)->nullable()->comment('Nama petugas/perawat penerima darah');
                $table->dateTime('waktu_transfusi')->nullable()->comment('Waktu mulai darah ditransfusikan ke pasien');

                // Status Transfusi Kantong Ini
                $table->enum('status', ['Berjalan', 'Selesai', 'Dihentikan Reaksi'])->default('Berjalan');

                // Double Check Petugas Pelaksana Awal (Saat Gantung Darah)
                $table->string('petugas_1', 20)->nullable()->comment('NIP Perawat pelaksana 1');
                $table->string('petugas_2', 20)->nullable()->comment('NIP Perawat pelaksana 2 (Double Check)');

                // Timestamps (Waktu penginputan sistem)
                $table->timestamps();

                // Indeks & Foreign Key
                $table->index('no_rawat', 'idx_td_no_rawat');
                $table->index('no_kantong', 'idx_td_no_kantong');

                $table->foreign('no_rawat', 'fk_td_reg_periksa')
                    ->references('no_rawat')
                    ->on('reg_periksa')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            });
        }

        // 2. TABEL DETAIL: OBSERVASI BERKALA (RM.60)
        if (!Schema::hasTable('rsia_transfusi_darah_detail')) {
            Schema::create('rsia_transfusi_darah_detail', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->charset = 'latin1';
                $table->collation = 'latin1_swedish_ci';

                $table->increments('id');
                $table->unsignedInteger('transfusi_id')->comment('Relasi ke rsia_transfusi_darah.id');

                // Waktu & Periode Observasi
                $table->dateTime('tgl_monitoring')->comment('Tanggal & jam pelaksanaan monitoring (input manual/auto user)');
                $table->enum('waktu_observasi', [
                    'Sebelum Transfusi',
                    '15-30 Menit Transfusi',
                    '2 Jam Transfusi',
                    '2 Jam Pasca Transfusi',
                    'Lainnya',
                ])->default('Sebelum Transfusi');

                // Tanda-Tanda Vital & Keadaan Umum
                $table->string('keadaan_umum', 50)->nullable()->default('Baik');
                $table->decimal('suhu', 4, 1)->nullable()->comment('Suhu tubuh (°C)');
                $table->string('nadi', 10)->nullable()->comment('Frekuensi nadi (x/menit)');
                $table->string('tensi', 15)->nullable()->comment('Tekanan darah (mmHg)');
                $table->string('respirasi', 10)->nullable()->comment('Frekuensi napas (x/menit)');
                $table->string('volume_urin', 30)->nullable()->comment('Volume urin (ml)');
                $table->string('warna_urin', 50)->nullable()->comment('Warna urin');

                // Checklist Gejala & Tanda Reaksi Transfusi (*)
                $table->enum('reaksi_urtikaria', ['0', '1'])->default('0');
                $table->enum('reaksi_demam', ['0', '1'])->default('0');
                $table->enum('reaksi_gatal', ['0', '1'])->default('0');
                $table->enum('reaksi_takikardi', ['0', '1'])->default('0');
                $table->enum('reaksi_nyeri_dada', ['0', '1'])->default('0');
                $table->enum('reaksi_nyeri_kepala', ['0', '1'])->default('0');
                $table->enum('reaksi_syok', ['0', '1'])->default('0')->comment('**) Hubungi DPJP/Dokter Jaga');
                $table->enum('reaksi_sesak_napas', ['0', '1'])->default('0')->comment('**) Hubungi DPJP/Dokter Jaga');
                $table->enum('reaksi_hematuria', ['0', '1'])->default('0')->comment('**) Hubungi DPJP/Dokter Jaga');
                $table->text('gejala_lain')->nullable();
                $table->text('keterangan_evaluasi')->nullable();

                // Petugas Observasi
                $table->string('nip_petugas', 20)->nullable()->comment('NIP Perawat yang melakukan observasi pada jam ini');

                // Timestamps (Waktu penginputan sistem)
                $table->timestamps();

                // Indeks & Foreign Key
                $table->index('transfusi_id', 'idx_tdd_transfusi_id');
                $table->index('tgl_monitoring', 'idx_tdd_tgl_monitoring');

                $table->foreign('transfusi_id', 'fk_tdd_transfusi')
                    ->references('id')
                    ->on('rsia_transfusi_darah')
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
        Schema::dropIfExists('rsia_transfusi_darah_detail');
        Schema::dropIfExists('rsia_transfusi_darah');
    }
};
