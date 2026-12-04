<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateRsiaKriteriaMasukPicuTables extends Migration
{
    public function up()
    {
        // 1. Pastikan tabel pengaturan dinamis ERM tersedia (Default PJ PICU)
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

        // 2. Master Katalog Checklist Pasien Masuk PICU (RM 4P2)
        if (!Schema::hasTable('rsia_master_kriteria_picu')) {
            Schema::create('rsia_master_kriteria_picu', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('kelompok', 20)->index(); // MAYOR | MINOR
                $table->string('sub_kelompok', 60)->index(); // KRITERIA MAYOR | JALAN NAFAS | PERNAFASAN | SIRKULASI | KRITERIA LAIN
                $table->string('kode_kriteria', 80)->unique();
                $table->text('uraian_kriteria');
                $table->text('keterangan_tambahan')->nullable();
                $table->unsignedSmallInteger('urutan')->default(1);
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        $this->seedMasterKriteriaPicu();

        // 3. Header Transaksi Checklist Pasien Masuk PICU (RM 4P2)
        if (!Schema::hasTable('rsia_kriteria_masuk_picu')) {
            Schema::create('rsia_kriteria_masuk_picu', function (Blueprint $table) {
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

                // Ringkasan Evaluasi Indikasi (1 Mayor atau >= 3 Minor) & Kesimpulan Prioritas Masuk
                $table->unsignedSmallInteger('jumlah_mayor')->default(0);
                $table->unsignedSmallInteger('jumlah_minor')->default(0);
                $table->boolean('memenuhi_indikasi')->default(false);
                $table->string('kesimpulan_prioritas', 40)->default('Prioritas 1')->index(); // Prioritas 1 | Prioritas 2 | Prioritas 3 | Prioritas 4 | Tidak Indikasi Masuk
                $table->text('keterangan')->nullable();

                // Tanda Tangan Bawah (DPJP Intensif / PJ PICU — default dinamis dari rsia_erm_settings)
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

        // 4. Detail Relasional Checklist Kriteria PICU Terpilih (1 header -> banyak detail kriteria)
        if (!Schema::hasTable('rsia_kriteria_masuk_picu_detail')) {
            Schema::create('rsia_kriteria_masuk_picu_detail', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('kriteria_masuk_picu_id')->index();
                $table->unsignedBigInteger('master_kriteria_id')->nullable()->index();
                $table->string('kelompok', 20)->index(); // MAYOR | MINOR
                $table->string('sub_kelompok', 60)->nullable();
                $table->string('kode_kriteria', 80)->index();
                $table->text('uraian_kriteria'); // Snapshot redaksi saat pengajuan untuk integritas rekam medis
                $table->timestamps();

                $table->unique(['kriteria_masuk_picu_id', 'kode_kriteria'], 'kmp_detail_header_kode_uniq');
                $table->foreign('kriteria_masuk_picu_id', 'kmp_detail_header_fk')
                    ->references('id')
                    ->on('rsia_kriteria_masuk_picu')
                    ->onDelete('cascade');
                $table->foreign('master_kriteria_id', 'kmp_detail_master_fk')
                    ->references('id')
                    ->on('rsia_master_kriteria_picu')
                    ->onDelete('set null');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('rsia_kriteria_masuk_picu_detail');
        Schema::dropIfExists('rsia_kriteria_masuk_picu');
        Schema::dropIfExists('rsia_master_kriteria_picu');
    }

    private function seedMasterKriteriaPicu(): void
    {
        $now = date('Y-m-d H:i:s');
        $items = [
            // A. KRITERIA MAYOR
            [
                'kelompok' => 'MAYOR',
                'sub_kelompok' => 'KRITERIA MAYOR',
                'kode_kriteria' => 'picu_mayor_ventilasi_mekanik',
                'uraian_kriteria' => 'Memerlukan dukungan ventilasi mekanik invasive',
                'keterangan_tambahan' => null,
                'urutan' => 1,
            ],
            [
                'kelompok' => 'MAYOR',
                'sub_kelompok' => 'KRITERIA MAYOR',
                'kode_kriteria' => 'picu_mayor_paska_tindakan',
                'uraian_kriteria' => 'Paska Tindakan : Intrakranial, open thorak, instrument spinal, laring, trakea, bronkus, laparatomi, transplantasi organ, multiple trauma',
                'keterangan_tambahan' => null,
                'urutan' => 2,
            ],

            // B. KRITERIA MINOR — JALAN NAFAS
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'JALAN NAFAS',
                'kode_kriteria' => 'picu_minor_jn_ketidakstabilan',
                'uraian_kriteria' => 'Ketidakstabilan jalan nafas dengan menggunakan naso/oropharingeal airway',
                'keterangan_tambahan' => null,
                'urutan' => 1,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'JALAN NAFAS',
                'kode_kriteria' => 'picu_minor_jn_buatan',
                'uraian_kriteria' => 'Memerlukan jalan nafas buatan',
                'keterangan_tambahan' => null,
                'urutan' => 2,
            ],

            // B. KRITERIA MINOR — PERNAFASAN
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'PERNAFASAN',
                'kode_kriteria' => 'picu_minor_nafas_laju',
                'uraian_kriteria' => 'Peningkatan laju nafas >60 x/ mnt',
                'keterangan_tambahan' => null,
                'urutan' => 3,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'PERNAFASAN',
                'kode_kriteria' => 'picu_minor_nafas_apneu',
                'uraian_kriteria' => 'Bradipneu atau Apneu yang tidak kembali spontan',
                'keterangan_tambahan' => null,
                'urutan' => 4,
            ],

            // B. KRITERIA MINOR — SIRKULASI
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'SIRKULASI',
                'kode_kriteria' => 'picu_minor_sirk_nadi',
                'uraian_kriteria' => 'Peningkatan atau penurunan denyut jantung dengan pulsasi lemah',
                'keterangan_tambahan' => 'Usia 1 bulan - 8 tahun: Nadi >180 kali/menit; Usia >8 tahun: Nadi >160 kali/menit. Disertai capillary refill time >3 detik, produksi urine <0,5 ml/KgBB/jam, tekanan darah sistolik < persentil 5 sesuai usia atau < 2 SD.',
                'urutan' => 5,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'SIRKULASI',
                'kode_kriteria' => 'picu_minor_sirk_syok',
                'uraian_kriteria' => 'Syok refrakter cairan dengan kebutuhan obat vaso aktif/inotropik',
                'keterangan_tambahan' => null,
                'urutan' => 6,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'SIRKULASI',
                'kode_kriteria' => 'picu_minor_sirk_irama',
                'uraian_kriteria' => 'Gangguan irama jantung yang mengancam nyawa',
                'keterangan_tambahan' => null,
                'urutan' => 7,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'SIRKULASI',
                'kode_kriteria' => 'picu_minor_sirk_hipertensi',
                'uraian_kriteria' => 'Tekanan darah 50% diatas persentil 95 (kurang dari 6 tahun) atau diatas 180/120 mmHg (diatas 6 tahun)',
                'keterangan_tambahan' => null,
                'urutan' => 8,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'SIRKULASI',
                'kode_kriteria' => 'picu_minor_sirk_dehidrasi',
                'uraian_kriteria' => 'Dehidrasi berat > 15%',
                'keterangan_tambahan' => null,
                'urutan' => 9,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'SIRKULASI',
                'kode_kriteria' => 'picu_minor_sirk_perdarahan',
                'uraian_kriteria' => 'Perdarahan 20-30% EBV',
                'keterangan_tambahan' => null,
                'urutan' => 10,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'SIRKULASI',
                'kode_kriteria' => 'picu_minor_sirk_pasca_rjp',
                'uraian_kriteria' => 'Pasca resusitasi jantung paru',
                'keterangan_tambahan' => null,
                'urutan' => 11,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'SIRKULASI',
                'kode_kriteria' => 'picu_minor_sirk_monitoring',
                'uraian_kriteria' => 'Memerlukan monitoring tekanan arteri, vena sentral atau arteri pulmonalis',
                'keterangan_tambahan' => null,
                'urutan' => 12,
            ],

            // B. KRITERIA MINOR — KRITERIA LAIN
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_sgot',
                'uraian_kriteria' => 'SGOT DAN SGPT > 2000, Bilirubine direk >17 gr/dL, waktu protombin >40 detik',
                'keterangan_tambahan' => null,
                'urutan' => 13,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_lfg',
                'uraian_kriteria' => 'LFG <25 gr/dL',
                'keterangan_tambahan' => null,
                'urutan' => 14,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_ph',
                'uraian_kriteria' => 'PH darah kurang dari <7,1 atau >7,7',
                'keterangan_tambahan' => null,
                'urutan' => 15,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_elektrolit',
                'uraian_kriteria' => 'Gangguan elektrolit',
                'keterangan_tambahan' => "Hiperkalemia, Kalium darah > 7 mmol/L\nHipokalemia: Kalium darah < 2 mmol/L\nHipernatremia : natrium darah >170 mmol/L\nHiponatremia, kadar natrium darah <110 mmol/L",
                'urutan' => 16,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_epilepsy',
                'uraian_kriteria' => 'Status epilepsy / konvulsi yang refrakter dengan pemberian lebih dari 2 macam obat anti kejang intravena',
                'keterangan_tambahan' => null,
                'urutan' => 17,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_hipoglikemia',
                'uraian_kriteria' => 'Hipoglikemia <40 mg/dl',
                'keterangan_tambahan' => null,
                'urutan' => 18,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_hiperglikemia',
                'uraian_kriteria' => 'Hiperglikemia > 300 mg/dl',
                'keterangan_tambahan' => null,
                'urutan' => 19,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_hormonal',
                'uraian_kriteria' => 'Gangguan hormonal melibatkan gangguan fungsi kardio-respirasi',
                'keterangan_tambahan' => null,
                'urutan' => 20,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_pericarditis',
                'uraian_kriteria' => 'Pericarditis / efusi perikardio',
                'keterangan_tambahan' => null,
                'urutan' => 21,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_udeme_pulmo',
                'uraian_kriteria' => 'Udeme pulmo yang tidak responsive dengan pemberian diuretic',
                'keterangan_tambahan' => null,
                'urutan' => 22,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_keracunan',
                'uraian_kriteria' => 'Keracunan atau overdosis obat',
                'keterangan_tambahan' => null,
                'urutan' => 23,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_suhu',
                'uraian_kriteria' => 'Suhu lebih dari 41°C',
                'keterangan_tambahan' => null,
                'urutan' => 24,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_hb',
                'uraian_kriteria' => 'Kadar Hb ≤ 3 gr/dl atau 4-6 gr/dl dengan gangguan kardiorespirasi',
                'keterangan_tambahan' => null,
                'urutan' => 25,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_endoskopi',
                'uraian_kriteria' => 'Paska endoskopi darurat',
                'keterangan_tambahan' => null,
                'urutan' => 26,
            ],
            [
                'kelompok' => 'MINOR',
                'sub_kelompok' => 'KRITERIA LAIN',
                'kode_kriteria' => 'picu_minor_lain_transfusi',
                'uraian_kriteria' => 'Transfusi tukar atau plasma feresis atau leukoferesis dengan kondisi klinnis tidak stabil',
                'keterangan_tambahan' => null,
                'urutan' => 27,
            ],
        ];

        foreach ($items as $item) {
            DB::table('rsia_master_kriteria_picu')->updateOrInsert(
                ['kode_kriteria' => $item['kode_kriteria']],
                [
                    'kelompok' => $item['kelompok'],
                    'sub_kelompok' => $item['sub_kelompok'],
                    'uraian_kriteria' => $item['uraian_kriteria'],
                    'keterangan_tambahan' => $item['keterangan_tambahan'],
                    'urutan' => $item['urutan'],
                    'is_active' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
