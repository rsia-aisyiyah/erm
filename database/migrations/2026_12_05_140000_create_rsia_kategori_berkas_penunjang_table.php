<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateRsiaKategoriBerkasPenunjangTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('rsia_kategori_berkas_penunjang')) {
            Schema::create('rsia_kategori_berkas_penunjang', function (Blueprint $table) {
                $table->id();
                $table->string('kode', 100)->unique();
                $table->string('nama', 120);
                $table->string('icon', 60)->default('bi-file-earmark-medical');
                $table->string('warna', 30)->default('primary');
                $table->string('lingkup', 20)->default('all')->comment('all, ralan, ranap');
                $table->unsignedSmallInteger('urutan')->default(100);
                $table->boolean('is_active')->default(true);
                $table->string('created_by', 50)->nullable();
                $table->timestamps();

                $table->index(['is_active', 'lingkup', 'urutan'], 'idx_kat_penunjang_active');
            });
        }

        $now = now();
        $defaults = [
            ['kode' => 'klaim',           'nama' => 'Berkas Klaim',      'icon' => 'bi-file-earmark-check',   'warna' => 'primary',   'lingkup' => 'all',   'urutan' => 10],
            ['kode' => 'surat rujukan',   'nama' => 'Surat Rujukan',     'icon' => 'bi-envelope-paper',       'warna' => 'info',      'lingkup' => 'all',   'urutan' => 20],
            ['kode' => 'form-rujukan',    'nama' => 'Form Rujukan',      'icon' => 'bi-send-check',           'warna' => 'info',      'lingkup' => 'all',   'urutan' => 25],
            ['kode' => 'usg',             'nama' => 'USG',               'icon' => 'bi-soundwave',            'warna' => 'purple',    'lingkup' => 'all',   'urutan' => 30],
            ['kode' => 'laborat',         'nama' => 'Laboratorium',      'icon' => 'bi-eyedropper',           'warna' => 'success',   'lingkup' => 'all',   'urutan' => 40],
            ['kode' => 'radiologi',       'nama' => 'Radiologi',         'icon' => 'bi-radioactive',          'warna' => 'warning',   'lingkup' => 'all',   'urutan' => 50],
            ['kode' => 'ekg',             'nama' => 'Berkas EKG',        'icon' => 'bi-activity',             'warna' => 'danger',    'lingkup' => 'all',   'urutan' => 60],
            ['kode' => 'cardiotokografi', 'nama' => 'Berkas CTG',        'icon' => 'bi-heart-pulse',          'warna' => 'danger',    'lingkup' => 'all',   'urutan' => 70],
            ['kode' => 'cppt',            'nama' => 'CPPT',              'icon' => 'bi-journal-medical',      'warna' => 'primary',   'lingkup' => 'all',   'urutan' => 80],
            ['kode' => 'resume',          'nama' => 'Resume Medis',      'icon' => 'bi-file-medical',         'warna' => 'success',   'lingkup' => 'ranap', 'urutan' => 90],
            ['kode' => 'operasi',         'nama' => 'Operasi',           'icon' => 'bi-bandaid',              'warna' => 'danger',    'lingkup' => 'ranap', 'urutan' => 100],
            ['kode' => 'icu',             'nama' => 'ICU',               'icon' => 'bi-hospital',             'warna' => 'warning',   'lingkup' => 'ranap', 'urutan' => 110],
            ['kode' => 'skl',             'nama' => 'SKL',               'icon' => 'bi-award',                'warna' => 'info',      'lingkup' => 'ranap', 'urutan' => 120],
            ['kode' => 'legalisasi',      'nama' => 'Surat Legalisasi',  'icon' => 'bi-patch-check',          'warna' => 'secondary', 'lingkup' => 'all',   'urutan' => 130],
            ['kode' => 'km',              'nama' => 'Foto KM',           'icon' => 'bi-camera',               'warna' => 'secondary', 'lingkup' => 'all',   'urutan' => 140],
            ['kode' => 'lainnya',         'nama' => 'Lainnya',           'icon' => 'bi-folder2-open',         'warna' => 'secondary', 'lingkup' => 'all',   'urutan' => 999],
        ];

        foreach ($defaults as $row) {
            DB::table('rsia_kategori_berkas_penunjang')->insertOrIgnore(array_merge($row, [
                'is_active' => true,
                'created_by' => 'system',
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }

    public function down()
    {
        Schema::dropIfExists('rsia_kategori_berkas_penunjang');
    }
}
