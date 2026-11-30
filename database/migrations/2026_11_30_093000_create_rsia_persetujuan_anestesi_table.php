<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('rsia_persetujuan_anestesi')) {
            Schema::create('rsia_persetujuan_anestesi', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->charset = 'latin1';

                $table->increments('id');
                $table->string('no_rawat', 17);
                $table->date('tanggal');
                $table->time('jam');
                $table->string('kd_dokter_anestesi', 20)->comment('Relasi ke tabel dokter');
                $table->string('pemberi_informasi', 100)->nullable();
                $table->string('penerima_informasi', 100)->nullable();
                $table->text('diagnosis')->nullable();
                $table->string('dasar_diagnosis', 255)->default('Anamnesis, pemeriksaan fisik, dan pemeriksaan penunjang');
                $table->string('tindakan_medis', 255)->default('Regional anestesi (RA) / anestesi spinal');
                $table->string('indikasi_tindakan', 255)->default('Pasien dengan kebutuhan anestesi regional, pasien operasi');
                $table->text('tata_cara')->nullable();
                $table->text('tujuan')->nullable();
                $table->text('risiko')->nullable();
                $table->text('komplikasi')->nullable();
                $table->string('prognosis', 100)->default('Dubia');
                $table->string('alternatif_dan_risiko', 255)->default('Tidak ada');

                $table->enum('check_diagnosis', ['0', '1'])->default('1');
                $table->enum('check_dasar_diagnosis', ['0', '1'])->default('1');
                $table->enum('check_tindakan_medis', ['0', '1'])->default('1');
                $table->enum('check_indikasi_tindakan', ['0', '1'])->default('1');
                $table->enum('check_tata_cara', ['0', '1'])->default('1');
                $table->enum('check_tujuan', ['0', '1'])->default('1');
                $table->enum('check_risiko', ['0', '1'])->default('1');
                $table->enum('check_komplikasi', ['0', '1'])->default('1');
                $table->enum('check_prognosis', ['0', '1'])->default('1');
                $table->enum('check_alternatif', ['0', '1'])->default('1');

                $table->enum('jenis_pernyataan', ['SETUJU', 'MENOLAK'])->default('SETUJU');
                $table->enum('hubungan', [
                    'Diri Sendiri',
                    'Suami',
                    'Istri',
                    'Anak',
                    'Ibu',
                    'Ayah',
                    'Adik',
                    'Kakak',
                    'Keluarga',
                    'Lain-lain',
                ])->default('Diri Sendiri');

                $table->string('nama_pj', 100);
                $table->date('tgl_lahir_pj')->nullable();
                $table->string('umur_pj', 10)->nullable();
                $table->enum('jk_pj', ['L', 'P'])->default('L');
                $table->string('alamat_pj', 255)->nullable();
                $table->string('no_telp_pj', 30)->nullable();
                $table->string('saksi_keluarga', 100)->nullable();
                $table->string('saksi_tenaga_medis', 100)->nullable();
                $table->string('tanda_tangan_pj', 255)->nullable();
                $table->string('tanda_tangan_saksi_keluarga', 255)->nullable();
                $table->string('nip_petugas', 20)->nullable();
                $table->timestamps();

                $table->index('no_rawat', 'idx_no_rawat');
                $table->index('kd_dokter_anestesi', 'idx_kd_dokter');

                $table->foreign('kd_dokter_anestesi', 'fk_anestesi_dokter')
                    ->references('kd_dokter')
                    ->on('dokter')
                    ->onUpdate('cascade');

                $table->foreign('no_rawat', 'fk_anestesi_reg_periksa')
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
        Schema::dropIfExists('rsia_persetujuan_anestesi');
    }
};
