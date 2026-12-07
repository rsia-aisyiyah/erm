<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateRsiaKriteriaKeluarNicuTables extends Migration
{
    public function up()
    {
        // 1. Master Katalog Checklist Pasien Keluar NICU (RM 4Q3) — Scalable & Relasional
        if (!Schema::hasTable('rsia_master_kriteria_keluar_nicu')) {
            Schema::create('rsia_master_kriteria_keluar_nicu', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('kelompok', 40)->index(); // KESADARAN | JALAN_NAPAS | PERNAPASAN | SIRKULASI | KONDISI_LAIN
                $table->string('judul_kelompok', 80);
                $table->unsignedTinyInteger('kolom_layout')->default(1); // 1, 2, 3 = grid 3 kolom atas; 4 = bagian Kondisi lain
                $table->string('kode_kriteria', 80)->unique();
                $table->text('uraian_kriteria');
                $table->boolean('has_input')->default(false); // true untuk "Lainnya..."
                $table->unsignedSmallInteger('urutan')->default(1);
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        $this->seedMasterKriteriaKeluarNicu();

        // 2. Header Transaksi Checklist Pasien Keluar NICU (RM 4Q3)
        if (!Schema::hasTable('rsia_kriteria_keluar_nicu')) {
            Schema::create('rsia_kriteria_keluar_nicu', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('no_rawat', 20)->index();
                $table->date('tanggal')->index();
                $table->string('jam', 10)->nullable();
                $table->string('usia_saat_keluar', 80)->nullable();

                // Diagnosis Medis (free text, dapat dipilih dari CPPT bagian Asesmen)
                $table->text('diagnosis_medis')->nullable();

                // Tambahan teks bila "Lainnya..." dicentang pada Kondisi lain
                $table->text('kondisi_lain_teks')->nullable();

                // Keterangan & Kesimpulan
                $table->text('keterangan')->nullable();
                $table->string('kesimpulan', 150)->default('Pasien dapat dipindahkan dari NICU');
                $table->string('dipindahkan_ke_ruang', 150)->nullable();

                // DPJP Penanggung Jawab NICU (default dinamis dari rsia_erm_settings)
                $table->string('kd_dokter_pj', 20)->nullable()->index();
                $table->string('nm_dokter_pj', 150)->nullable();

                // PPA / Petugas pembuat form (session login — terkunci & satu-satunya yang boleh edit/hapus)
                $table->string('nip_petugas', 30)->nullable()->index();
                $table->string('nm_petugas', 120)->nullable();

                // Validasi oleh Dokter (ditampilkan via Notifikasi Dokter)
                $table->enum('status_validasi_dokter', ['Belum Divalidasi', 'Telah Divalidasi Dokter'])
                    ->default('Belum Divalidasi')
                    ->index();
                $table->dateTime('waktu_validasi_dokter')->nullable();
                $table->string('kd_dokter_validasi', 20)->nullable()->index();
                $table->string('nm_dokter_validasi', 150)->nullable();
                $table->text('catatan_validasi_dokter')->nullable();

                $table->timestamps();
            });
        }

        // 3. Detail Relasional Checklist Kriteria Keluar NICU Terpilih
        if (!Schema::hasTable('rsia_kriteria_keluar_nicu_detail')) {
            Schema::create('rsia_kriteria_keluar_nicu_detail', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('kriteria_keluar_nicu_id')->index();
                $table->unsignedBigInteger('master_kriteria_id')->nullable()->index();
                $table->string('kelompok', 40)->index();
                $table->string('kode_kriteria', 80)->index();
                $table->text('uraian_kriteria'); // Snapshot redaksi saat pengajuan untuk integritas rekam medis
                $table->timestamps();

                $table->unique(['kriteria_keluar_nicu_id', 'kode_kriteria'], 'kkn_detail_header_kode_uniq');
                $table->foreign('kriteria_keluar_nicu_id', 'kkn_detail_header_fk')
                    ->references('id')
                    ->on('rsia_kriteria_keluar_nicu')
                    ->onDelete('cascade');
                $table->foreign('master_kriteria_id', 'kkn_detail_master_fk')
                    ->references('id')
                    ->on('rsia_master_kriteria_keluar_nicu')
                    ->onDelete('set null');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('rsia_kriteria_keluar_nicu_detail');
        Schema::dropIfExists('rsia_kriteria_keluar_nicu');
        Schema::dropIfExists('rsia_master_kriteria_keluar_nicu');
    }

    private function seedMasterKriteriaKeluarNicu(): void
    {
        $now = date('Y-m-d H:i:s');
        $groups = [
            'KESADARAN' => [
                'judul' => 'KESADARAN',
                'kolom' => 1,
                'items' => [
                    ['kode' => 'kes_gcs_gt_8', 'uraian' => 'GCS > 8'],
                ],
            ],
            'JALAN_NAPAS' => [
                'judul' => 'JALAN NAPAS',
                'kolom' => 1,
                'items' => [
                    ['kode' => 'jn_paten', 'uraian' => 'Jalan napas paten'],
                    ['kode' => 'jn_buatan_no_suction', 'uraian' => 'Pasien dengan jalan napas buatan tidak memerlukan suctioning < 1 jam'],
                ],
            ],
            'PERNAPASAN' => [
                'judul' => 'PERNAPASAN',
                'kolom' => 2,
                'items' => [
                    ['kode' => 'per_ventilator_lepas', 'uraian' => 'Dukungan ventilator mekanik invasive sudah dilepas >24 jam'],
                    ['kode' => 'per_spo2_95', 'uraian' => 'Saturasi oksigen >95% dengan fraksi oksigen >50% (dengan masker)'],
                ],
            ],
            'SIRKULASI' => [
                'judul' => 'SIRKULASI',
                'kolom' => 3,
                'items' => [
                    ['kode' => 'sir_stabil_obat', 'uraian' => 'Pasien stabil dengan obat inotropik, vasodilator, dan anti aritmia dosis rendah atau tanpa penggunaan ketiga obat tersebut'],
                    ['kode' => 'sir_irama_stabil', 'uraian' => 'Gangguan irama jantung yang telah stabil'],
                    ['kode' => 'sir_hemodinamik_lepas', 'uraian' => 'Pemantauan hemodinamik sentral telah dilepas'],
                ],
            ],
            'KONDISI_LAIN' => [
                'judul' => 'Kondisi lain :',
                'kolom' => 4,
                'items' => [
                    ['kode' => 'kl_meninggal', 'uraian' => 'Pasien meninggal/ dinyatakan mati batang otak, dalam keadaan vegetative permanen'],
                    ['kode' => 'kl_menolak', 'uraian' => 'Menolak intervensi aktif, terapi bantuan hidup (menanda tangani form penolakan tindakan)'],
                    ['kode' => 'kl_kehendak_keluarga', 'uraian' => 'Pasien / keluarga menghendaki dirawat diluar ruang intensif'],
                    ['kode' => 'kl_lainnya', 'uraian' => 'Lainnya', 'has_input' => true],
                ],
            ],
        ];

        foreach ($groups as $kelompok => $meta) {
            $urutan = 1;
            foreach ($meta['items'] as $item) {
                DB::table('rsia_master_kriteria_keluar_nicu')->updateOrInsert(
                    ['kode_kriteria' => $item['kode']],
                    [
                        'kelompok' => $kelompok,
                        'judul_kelompok' => $meta['judul'],
                        'kolom_layout' => $meta['kolom'],
                        'uraian_kriteria' => $item['uraian'],
                        'has_input' => !empty($item['has_input']) ? 1 : 0,
                        'urutan' => $urutan++,
                        'is_active' => 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }
    }
}
