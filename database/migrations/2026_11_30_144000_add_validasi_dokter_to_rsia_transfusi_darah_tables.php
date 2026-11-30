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
        Schema::table('rsia_transfusi_darah', function (Blueprint $table) {
            if (!Schema::hasColumn('rsia_transfusi_darah', 'status_konfirmasi_dokter')) {
                $table->enum('status_konfirmasi_dokter', ['Belum Dikonfirmasi', 'Telah Dikonfirmasi Dokter'])
                    ->default('Belum Dikonfirmasi')
                    ->after('status')
                    ->comment('Status validasi konfirmasi dokter DPJP');
            }
            if (!Schema::hasColumn('rsia_transfusi_darah', 'waktu_konfirmasi_dokter')) {
                $table->dateTime('waktu_konfirmasi_dokter')
                    ->nullable()
                    ->after('status_konfirmasi_dokter')
                    ->comment('Waktu pelaporan dan konfirmasi oleh dokter');
            }
            if (!Schema::hasColumn('rsia_transfusi_darah', 'kd_dokter_konfirmasi')) {
                $table->string('kd_dokter_konfirmasi', 20)
                    ->nullable()
                    ->after('waktu_konfirmasi_dokter')
                    ->comment('Kode dokter yang mengonfirmasi');
            }
            if (!Schema::hasColumn('rsia_transfusi_darah', 'catatan_dokter')) {
                $table->text('catatan_dokter')
                    ->nullable()
                    ->after('kd_dokter_konfirmasi')
                    ->comment('Instruksi atau catatan dari dokter');
            }
        });

        Schema::table('rsia_transfusi_darah_detail', function (Blueprint $table) {
            if (!Schema::hasColumn('rsia_transfusi_darah_detail', 'lapor_dokter')) {
                $table->enum('lapor_dokter', ['Belum', 'Sudah'])
                    ->default('Belum')
                    ->after('keterangan_evaluasi')
                    ->comment('Apakah status pemantauan ini dilaporkan ke dokter');
            }
            if (!Schema::hasColumn('rsia_transfusi_darah_detail', 'waktu_lapor')) {
                $table->dateTime('waktu_lapor')
                    ->nullable()
                    ->after('lapor_dokter')
                    ->comment('Waktu lapor ke dokter');
            }
            if (!Schema::hasColumn('rsia_transfusi_darah_detail', 'catatan_lapor')) {
                $table->string('catatan_lapor', 255)
                    ->nullable()
                    ->after('waktu_lapor')
                    ->comment('Catatan/respon dokter saat dilaporkan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rsia_transfusi_darah', function (Blueprint $table) {
            $table->dropColumn([
                'status_konfirmasi_dokter',
                'waktu_konfirmasi_dokter',
                'kd_dokter_konfirmasi',
                'catatan_dokter',
            ]);
        });

        Schema::table('rsia_transfusi_darah_detail', function (Blueprint $table) {
            $table->dropColumn([
                'lapor_dokter',
                'waktu_lapor',
                'catatan_lapor',
            ]);
        });
    }
};
