<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateRsiaKriteriaMasukNicuTables extends Migration
{
    public function up()
    {
        // 1. Pastikan tabel pengaturan dinamis ERM tersedia (Default PJ NICU)
        if (!Schema::hasTable('rsia_erm_settings')) {
            Schema::create('rsia_erm_settings', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('setting_key', 100)->unique();
                $table->text('setting_value')->nullable();
                $table->string('label', 150)->nullable();
                $table->string('updated_by', 30)->nullable();
                $table->timestamps();
            });
        }

        // 2. Master Katalog Checklist Pasien Masuk NICU (RM 4P3)
        if (!Schema::hasTable('rsia_master_kriteria_nicu')) {
            Schema::create('rsia_master_kriteria_nicu', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('kelompok', 50)->index(); // KESADARAN | AIRWAY | BREATHING | CIRCULATION | PEMERIKSAAN PENUNJANG | KRITERIA LAIN
                $table->unsignedTinyInteger('kolom')->default(1)->index(); // 1 | 2 | 3 (tata letak 3 kolom resmi RM 4P3)
                $table->string('kode_kriteria', 80)->unique();
                $table->text('uraian_kriteria');
                $table->unsignedSmallInteger('urutan')->default(1);
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        $this->seedMasterKriteriaNicu();

        // 3. Header Transaksi Checklist Pasien Masuk NICU (RM 4P3)
        if (!Schema::hasTable('rsia_kriteria_masuk_nicu')) {
            Schema::create('rsia_kriteria_masuk_nicu', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('no_rawat', 20)->index();
                $table->date('tanggal')->index();
                $table->string('jam', 10)->nullable();
                $table->string('usia_saat_masuk', 80)->nullable();

                // Bagian Pengajuan (Atas): kondisi dari CPPT terakhir, diagnosis dari pemeriksaan/asesmen
                $table->text('kondisi_pasien')->nullable();
                $table->text('diagnosis_medis')->nullable();
                $table->string('kd_dokter_pengaju', 20)->nullable()->index();
                $table->string('nm_dokter_pengaju', 150)->nullable();

                // Ringkasan jumlah kriteria terpilih & Keterangan bebas
                $table->unsignedSmallInteger('jumlah_kriteria')->default(0);
                $table->text('keterangan')->nullable();

                // Tanda Tangan Bawah (DPJP Intensif / PJ NICU — default dinamis dari rsia_erm_settings)
                $table->date('tanggal_persetujuan')->nullable();
                $table->string('jam_persetujuan', 10)->nullable();
                $table->string('kd_dokter_pj', 20)->nullable()->index();
                $table->string('nm_dokter_pj', 150)->nullable();

                // Pengisi permohonan (user login — terkunci & penentu hak hapus)
                $table->string('nip_petugas', 30)->nullable()->index();
                $table->string('nm_petugas', 120)->nullable();
                $table->timestamps();
            });
        }

        // 4. Detail Relasional Checklist Kriteria NICU Terpilih (1 header -> banyak detail kriteria)
        if (!Schema::hasTable('rsia_kriteria_masuk_nicu_detail')) {
            Schema::create('rsia_kriteria_masuk_nicu_detail', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('kriteria_masuk_nicu_id')->index();
                $table->unsignedBigInteger('master_kriteria_id')->nullable()->index();
                $table->string('kelompok', 50)->index();
                $table->string('kode_kriteria', 80)->index();
                $table->text('uraian_kriteria'); // Snapshot redaksi saat pengajuan untuk integritas rekam medis
                $table->timestamps();

                $table->unique(['kriteria_masuk_nicu_id', 'kode_kriteria'], 'kmn_detail_header_kode_uniq');
                $table->foreign('kriteria_masuk_nicu_id', 'kmn_detail_header_fk')
                    ->references('id')
                    ->on('rsia_kriteria_masuk_nicu')
                    ->onDelete('cascade');
                $table->foreign('master_kriteria_id', 'kmn_detail_master_fk')
                    ->references('id')
                    ->on('rsia_master_kriteria_nicu')
                    ->onDelete('set null');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('rsia_kriteria_masuk_nicu_detail');
        Schema::dropIfExists('rsia_kriteria_masuk_nicu');
        Schema::dropIfExists('rsia_master_kriteria_nicu');
    }

    private function seedMasterKriteriaNicu(): void
    {
        $now = date('Y-m-d H:i:s');
        $items = [
            // KOLOM 1 — KESADARAN
            [
                'kelompok' => 'KESADARAN',
                'kolom' => 1,
                'kode_kriteria' => 'nicu_kesadaran_s_lt_4',
                'uraian_kriteria' => 'S kurang dari 4',
                'urutan' => 1,
            ],
            [
                'kelompok' => 'KESADARAN',
                'kolom' => 1,
                'kode_kriteria' => 'nicu_kesadaran_konvulsivus',
                'uraian_kriteria' => 'Status konvulsivus',
                'urutan' => 2,
            ],
            [
                'kelompok' => 'KESADARAN',
                'kolom' => 1,
                'kode_kriteria' => 'nicu_kesadaran_nyeri_gt_4',
                'uraian_kriteria' => 'Skor nyeri >4',
                'urutan' => 3,
            ],

            // KOLOM 1 — AIRWAY
            [
                'kelompok' => 'AIRWAY',
                'kolom' => 1,
                'kode_kriteria' => 'nicu_airway_sumbatan',
                'uraian_kriteria' => 'Sumbatan di jalan nafas (grunting atau merintih)',
                'urutan' => 4,
            ],

            // KOLOM 1 — BREATHING
            [
                'kelompok' => 'BREATHING',
                'kolom' => 1,
                'kode_kriteria' => 'nicu_breathing_downe_gt_6',
                'uraian_kriteria' => 'Skor downe lebih dari 6',
                'urutan' => 5,
            ],
            [
                'kelompok' => 'BREATHING',
                'kolom' => 1,
                'kode_kriteria' => 'nicu_breathing_spo2_lt_88',
                'uraian_kriteria' => 'SpO2 <88%',
                'urutan' => 6,
            ],

            // KOLOM 2 — CIRCULATION
            [
                'kelompok' => 'CIRCULATION',
                'kolom' => 2,
                'kode_kriteria' => 'nicu_circ_hr',
                'uraian_kriteria' => 'HR >180 atau <80 x/ menit',
                'urutan' => 7,
            ],
            [
                'kelompok' => 'CIRCULATION',
                'kolom' => 2,
                'kode_kriteria' => 'nicu_circ_suhu',
                'uraian_kriteria' => 'Suhu <35,9°C',
                'urutan' => 8,
            ],
            [
                'kelompok' => 'CIRCULATION',
                'kolom' => 2,
                'kode_kriteria' => 'nicu_circ_crt',
                'uraian_kriteria' => 'CRT >3 detik',
                'urutan' => 9,
            ],
            [
                'kelompok' => 'CIRCULATION',
                'kolom' => 2,
                'kode_kriteria' => 'nicu_circ_urine',
                'uraian_kriteria' => 'Produksi Urine <0,5 ml/kg/jam',
                'urutan' => 10,
            ],

            // KOLOM 2 — PEMERIKSAAN PENUNJANG
            [
                'kelompok' => 'PEMERIKSAAN PENUNJANG',
                'kolom' => 2,
                'kode_kriteria' => 'nicu_penunjang_po2',
                'uraian_kriteria' => 'PO2 <60',
                'urutan' => 11,
            ],
            [
                'kelompok' => 'PEMERIKSAAN PENUNJANG',
                'kolom' => 2,
                'kode_kriteria' => 'nicu_penunjang_pco2',
                'uraian_kriteria' => 'PCO2 >50',
                'urutan' => 12,
            ],
            [
                'kelompok' => 'PEMERIKSAAN PENUNJANG',
                'kolom' => 2,
                'kode_kriteria' => 'nicu_penunjang_be',
                'uraian_kriteria' => 'BE <-3',
                'urutan' => 13,
            ],
            [
                'kelompok' => 'PEMERIKSAAN PENUNJANG',
                'kolom' => 2,
                'kode_kriteria' => 'nicu_penunjang_gds',
                'uraian_kriteria' => 'GDS <15 mg/dl',
                'urutan' => 14,
            ],

            // KOLOM 3 — KRITERIA LAIN
            [
                'kelompok' => 'KRITERIA LAIN',
                'kolom' => 3,
                'kode_kriteria' => 'nicu_lain_pasca_op',
                'uraian_kriteria' => 'Pasca operasi mayor (post operasi laparotomy, open trakotomi, intracranial, Instrumentasi ; spinal trakea, bronkus, transplantasi organ; trauma multiple, tindakan operasi dengan faktor komorbid seperti penyakit jantung bawaan)',
                'urutan' => 15,
            ],
            [
                'kelompok' => 'KRITERIA LAIN',
                'kolom' => 3,
                'kode_kriteria' => 'nicu_lain_bb_lahir',
                'uraian_kriteria' => 'Berat lahir < 1500 gram',
                'urutan' => 16,
            ],
            [
                'kelompok' => 'KRITERIA LAIN',
                'kolom' => 3,
                'kode_kriteria' => 'nicu_lain_umur_kehamilan',
                'uraian_kriteria' => 'Umur kehamilan < 32 minggu',
                'urutan' => 17,
            ],
        ];

        foreach ($items as $item) {
            DB::table('rsia_master_kriteria_nicu')->updateOrInsert(
                ['kode_kriteria' => $item['kode_kriteria']],
                [
                    'kelompok' => $item['kelompok'],
                    'kolom' => $item['kolom'],
                    'uraian_kriteria' => $item['uraian_kriteria'],
                    'urutan' => $item['urutan'],
                    'is_active' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
