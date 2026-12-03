<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateRsiaKriteriaMasukIcuTables extends Migration
{
    public function up()
    {
        // 1. Tabel Pengaturan Default Dinamis ERM (Default PJ ICU, dll.)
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

        // 2. Master Katalog Kriteria Masuk ICU / PICU / NICU (Scalable & Relasional)
        if (!Schema::hasTable('rsia_master_kriteria_icu')) {
            Schema::create('rsia_master_kriteria_icu', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('kategori_unit', 10)->default('ICU')->index(); // ICU | PICU | NICU
                $table->unsignedTinyInteger('prioritas')->index(); // 1 | 2 | 3 | dst.
                $table->string('judul_prioritas', 60); // PRIORITAS 1, PRIORITAS 2, ...
                $table->string('badge_prioritas', 100)->nullable();
                $table->text('deskripsi_prioritas')->nullable();
                $table->string('kode_kriteria', 80)->unique();
                $table->text('uraian_kriteria');
                $table->unsignedSmallInteger('urutan')->default(1);
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        // Seed master resmi RM 4P1 ICU (idempoten)
        $this->seedMasterKriteriaIcu();

        // 3. Header Transaksi Pengajuan Kriteria Pasien Masuk ICU (RM 4P1)
        if (!Schema::hasTable('rsia_kriteria_masuk_icu')) {
            Schema::create('rsia_kriteria_masuk_icu', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('no_rawat', 20)->index();
                $table->date('tanggal')->index();
                $table->string('jam', 10)->nullable();

                $table->string('kategori_unit', 10)->default('ICU')->index(); // ICU (NICU/PICU menyusul)
                $table->string('usia_saat_masuk', 80)->nullable();

                // Bagian Pengajuan (Atas): kondisi dari CPPT Ranap, diagnosis dari Asesmen Medis
                $table->text('kondisi_pasien')->nullable();
                $table->text('diagnosis_medis')->nullable();
                $table->string('kd_dokter_pengaju', 20)->nullable()->index();
                $table->string('nm_dokter_pengaju', 150)->nullable();

                // Bagian Persetujuan PJ ICU (detail checklist tersimpan relasional di rsia_kriteria_masuk_icu_detail)
                $table->unsignedTinyInteger('prioritas')->default(1)->index();
                $table->text('keterangan')->nullable(); // Free text sesuai kondisi pasien

                // Tanda Tangan Bawah (PJ ICU / DPJP Intensif — default dinamis dari rsia_erm_settings)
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

        // 4. Detail Relasional Checklist Kriteria Terpilih (1 header -> banyak detail kriteria)
        if (!Schema::hasTable('rsia_kriteria_masuk_icu_detail')) {
            Schema::create('rsia_kriteria_masuk_icu_detail', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('kriteria_masuk_icu_id')->index();
                $table->unsignedBigInteger('master_kriteria_id')->nullable()->index();
                $table->string('kode_kriteria', 80)->index();
                $table->text('uraian_kriteria'); // Snapshot redaksi saat pengajuan untuk integritas rekam medis
                $table->timestamps();

                $table->unique(['kriteria_masuk_icu_id', 'kode_kriteria'], 'kmi_detail_header_kode_uniq');
                $table->foreign('kriteria_masuk_icu_id', 'kmi_detail_header_fk')
                    ->references('id')
                    ->on('rsia_kriteria_masuk_icu')
                    ->onDelete('cascade');
                $table->foreign('master_kriteria_id', 'kmi_detail_master_fk')
                    ->references('id')
                    ->on('rsia_master_kriteria_icu')
                    ->onDelete('set null');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('rsia_kriteria_masuk_icu_detail');
        Schema::dropIfExists('rsia_kriteria_masuk_icu');
        Schema::dropIfExists('rsia_master_kriteria_icu');
        Schema::dropIfExists('rsia_erm_settings');
    }

    private function seedMasterKriteriaIcu(): void
    {
        $now = date('Y-m-d H:i:s');
        $groups = [
            1 => [
                'judul' => 'PRIORITAS 1',
                'badge' => 'Kritis / Terapi Intensif Segera',
                'deskripsi' => 'Pasien yang membutuhkan terapi segera dengan keadaan kritis, tidak stabil dan memerlukan bantuan nafas, bantuan pacu jantung, bantuan obat-obatan vasoaktif secara titrasi berlanjut. Keadaan itu seperti yang tersebut dibawah namun tidak terbatas pada :',
                'items' => [
                    'p1_asam_basa' => 'Gangguan asam basa dan gangguan elektrolit mengancam nyawa (Natrium (Na) <110 atau >170; Potassium (K) <2,0 atau >6,5; Calcium (Ca) >15mg/dl)',
                    'p1_sepsis' => 'Sepsis',
                    'p1_gagal_jantung' => 'Gagal jantung dengan tanda bendungan paru',
                    'p1_gagal_nafas' => 'Gagal Nafas',
                    'p1_cedera_kepala' => 'Cedera kepala berat',
                    'p1_gagal_ginjal' => 'Gagal ginjal dengan edema paru',
                    'p1_syok' => 'Syok (hipovolemik, anafilaktik, cardiogenic, sepsis)',
                    'p1_pasca_op' => 'Pasca operasi dengan gangguan napas dan atau hipotensi',
                    'p1_emergensi_obs' => 'Emergensi obstetric (eclampsia, PEB, perdarahan, sepsis)',
                ],
            ],
            2 => [
                'judul' => 'PRIORITAS 2',
                'badge' => 'Pemantauan Alat Canggih',
                'deskripsi' => 'Pasien yang memerlukan pemantauan alat canggih di ICU yang berisiko bila tidak mendapatkan terapi intensif segera. Keadaan itu seperti yang tersebut dibawah ini namun tidak terbatas pada :',
                'items' => [
                    'p2_pasca_op_mayor' => 'Pasca operasi mayor (laparotomi, craniotomi, operasi ginjal dengan gangguan hemodinamik dan atau penurunan kesadaran)',
                    'p2_kejang_berulang' => 'Kejang berulang',
                    'p2_krisis_hipertensi' => 'Krisis hipertensi dengan penurunan kesadaran',
                    'p2_dehidrasi_berat' => 'Dehidrasi berat',
                    'p2_aritmia' => 'Aritmia jantung dengan tanda hemodinamik tidak stabil',
                    'p2_asma' => 'Serangan asma dengan ancaman gagal nafas',
                    'p2_hiperglikemi' => 'Hiperglikemi dengan kadar glukosa >500mg/dl disertai gejala asidosis dan hipoglikemi yang sudah diterapi dan resusitasi tetapi masih penurunan kesadaran',
                ],
            ],
            3 => [
                'judul' => 'PRIORITAS 3',
                'badge' => 'Tidak Stabil / Manfaat Terbatas',
                'deskripsi' => 'Pasien dengan keadaan yang tidak stabil akibat penyakit yang mendasarinya, namun amat kecil manfaat yang diperoleh dari ICU. Keadaan ini seperti yang tersebut dibawah ini namun tidak terbatas pada :',
                'items' => [
                    'p3_keganasan' => 'Penyakit keganasan dengan metastasis',
                    'p3_geriatri' => 'Pasien dengan geriatric dengan fungsi hidup sebelumnya minimal',
                    'p3_gcs3' => 'Pasien dengan GCS 3',
                ],
            ],
        ];

        foreach ($groups as $prio => $meta) {
            $urutan = 1;
            foreach ($meta['items'] as $kode => $uraian) {
                DB::table('rsia_master_kriteria_icu')->updateOrInsert(
                    ['kode_kriteria' => $kode],
                    [
                        'kategori_unit' => 'ICU',
                        'prioritas' => $prio,
                        'judul_prioritas' => $meta['judul'],
                        'badge_prioritas' => $meta['badge'],
                        'deskripsi_prioritas' => $meta['deskripsi'],
                        'uraian_kriteria' => $uraian,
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
