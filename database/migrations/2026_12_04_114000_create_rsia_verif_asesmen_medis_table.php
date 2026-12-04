<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRsiaVerifAsesmenMedisTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('rsia_verif_asesmen_medis')) {
            Schema::create('rsia_verif_asesmen_medis', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->charset = 'latin1';
                $table->collation = 'latin1_swedish_ci';

                $table->bigIncrements('id');
                $table->string('no_rawat', 17);
                $table->enum('jenis_asesmen', [
                    'igd',
                    'ranap_anak',
                    'ranap_kandungan',
                    'ralan_anak',
                    'ralan_kandungan',
                ]);
                $table->dateTime('tgl_asesmen')->nullable();
                $table->date('tgl_verif');
                $table->time('jam_verif');
                $table->dateTime('waktu_verif');
                $table->string('kd_dokter', 20);
                $table->string('nm_dokter', 100)->nullable();
                $table->text('catatan')->nullable();
                $table->timestamps();

                $table->unique(['no_rawat', 'jenis_asesmen'], 'uniq_verif_asmed_norawat_jenis');
                $table->index(['jenis_asesmen', 'waktu_verif'], 'idx_verif_asmed_jenis_waktu');
                $table->index('kd_dokter', 'idx_verif_asmed_dokter');
                $table->index('tgl_verif', 'idx_verif_asmed_tgl_verif');

                $table->foreign('no_rawat', 'fk_verif_asmed_norawat')
                    ->references('no_rawat')
                    ->on('reg_periksa')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');

                $table->foreign('kd_dokter', 'fk_verif_asmed_dokter')
                    ->references('kd_dokter')
                    ->on('dokter')
                    ->onDelete('restrict')
                    ->onUpdate('cascade');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('rsia_verif_asesmen_medis');
    }
}
