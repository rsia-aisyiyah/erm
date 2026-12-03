<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddNmPetugasToRsiaKriteriaMasukIcuTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('rsia_kriteria_masuk_icu')) {
            return;
        }

        // 1. Pastikan master kriteria relasional tersedia & terisi
        if (!Schema::hasTable('rsia_master_kriteria_icu')) {
            Schema::create('rsia_master_kriteria_icu', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('kategori_unit', 10)->default('ICU')->index();
                $table->unsignedTinyInteger('prioritas')->index();
                $table->string('judul_prioritas', 60);
                $table->string('badge_prioritas', 100)->nullable();
                $table->text('deskripsi_prioritas')->nullable();
                $table->string('kode_kriteria', 80)->unique();
                $table->text('uraian_kriteria');
                $table->unsignedSmallInteger('urutan')->default(1);
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        $this->seedMasterKriteriaIcu();

        // 2. Pastikan tabel detail relasional tersedia
        if (!Schema::hasTable('rsia_kriteria_masuk_icu_detail')) {
            Schema::create('rsia_kriteria_masuk_icu_detail', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('kriteria_masuk_icu_id')->index();
                $table->unsignedBigInteger('master_kriteria_id')->nullable()->index();
                $table->string('kode_kriteria', 80)->index();
                $table->text('uraian_kriteria');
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

        // 3. Tambah kolom nm_petugas jika belum ada
        if (!Schema::hasColumn('rsia_kriteria_masuk_icu', 'nm_petugas')) {
            Schema::table('rsia_kriteria_masuk_icu', function (Blueprint $table) {
                $table->string('nm_petugas', 120)->nullable()->after('nip_petugas');
            });
        }

        // 4. Migrasi data lama dari kolom JSON kriteria_dipilih ke tabel relasional detail (jika ada)
        if (Schema::hasColumn('rsia_kriteria_masuk_icu', 'kriteria_dipilih')) {
            $masterMap = DB::table('rsia_master_kriteria_icu')
                ->get(['id', 'kode_kriteria', 'uraian_kriteria'])
                ->keyBy('kode_kriteria');
            $now = date('Y-m-d H:i:s');

            $rows = DB::table('rsia_kriteria_masuk_icu')
                ->whereNotNull('kriteria_dipilih')
                ->get(['id', 'kriteria_dipilih']);

            foreach ($rows as $row) {
                $decoded = json_decode((string) $row->kriteria_dipilih, true);
                if (!is_array($decoded)) {
                    continue;
                }
                foreach ($decoded as $kode) {
                    $kode = trim((string) $kode);
                    if ($kode === '') {
                        continue;
                    }
                    $master = $masterMap->get($kode);
                    DB::table('rsia_kriteria_masuk_icu_detail')->updateOrInsert(
                        [
                            'kriteria_masuk_icu_id' => $row->id,
                            'kode_kriteria' => $kode,
                        ],
                        [
                            'master_kriteria_id' => $master->id ?? null,
                            'uraian_kriteria' => $master->uraian_kriteria ?? $kode,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]
                    );
                }
            }

            Schema::table('rsia_kriteria_masuk_icu', function (Blueprint $table) {
                $table->dropColumn('kriteria_dipilih');
            });
        }

        // 5. Hapus kolom peran_dokter_pengaju yang sudah tidak dipakai
        if (Schema::hasColumn('rsia_kriteria_masuk_icu', 'peran_dokter_pengaju')) {
            Schema::table('rsia_kriteria_masuk_icu', function (Blueprint $table) {
                $table->dropColumn('peran_dokter_pengaju');
            });
        }
    }

    public function down()
    {
        if (!Schema::hasTable('rsia_kriteria_masuk_icu')) {
            return;
        }

        if (!Schema::hasColumn('rsia_kriteria_masuk_icu', 'kriteria_dipilih')) {
            Schema::table('rsia_kriteria_masuk_icu', function (Blueprint $table) {
                $table->text('kriteria_dipilih')->nullable()->after('prioritas');
            });
        }

        if (!Schema::hasColumn('rsia_kriteria_masuk_icu', 'peran_dokter_pengaju')) {
            Schema::table('rsia_kriteria_masuk_icu', function (Blueprint $table) {
                $table->string('peran_dokter_pengaju', 40)->default('Dokter')->after('diagnosis_medis');
            });
        }

        if (Schema::hasColumn('rsia_kriteria_masuk_icu', 'nm_petugas')) {
            Schema::table('rsia_kriteria_masuk_icu', function (Blueprint $table) {
                $table->dropColumn('nm_petugas');
            });
        }

        Schema::dropIfExists('rsia_kriteria_masuk_icu_detail');
        Schema::dropIfExists('rsia_master_kriteria_icu');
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
