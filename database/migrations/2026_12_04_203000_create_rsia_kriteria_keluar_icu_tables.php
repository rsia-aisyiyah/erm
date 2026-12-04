<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateRsiaKriteriaKeluarIcuTables extends Migration
{
    public function up()
    {
        // 1. Master Katalog Checklist Pasien Keluar ICU (RM 4Q1) — Scalable & Relasional
        if (!Schema::hasTable('rsia_master_kriteria_keluar_icu')) {
            Schema::create('rsia_master_kriteria_keluar_icu', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('kelompok', 40)->index(); // KESADARAN | SIRKULASI | PERNAPASAN | LAIN-LAIN | LABORATORIUM | KONDISI_LAIN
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

        $this->seedMasterKriteriaKeluarIcu();

        // 2. Header Transaksi Checklist Pasien Keluar ICU (RM 4Q1)
        if (!Schema::hasTable('rsia_kriteria_keluar_icu')) {
            Schema::create('rsia_kriteria_keluar_icu', function (Blueprint $table) {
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
                $table->string('kesimpulan', 150)->default('Pasien dapat dipindahkan dari ICU');
                $table->string('dipindahkan_ke_ruang', 150)->nullable();

                // DPJP Penanggung Jawab ICU (default dinamis dari rsia_erm_settings)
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

        // 3. Detail Relasional Checklist Kriteria Keluar ICU Terpilih
        if (!Schema::hasTable('rsia_kriteria_keluar_icu_detail')) {
            Schema::create('rsia_kriteria_keluar_icu_detail', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('kriteria_keluar_icu_id')->index();
                $table->unsignedBigInteger('master_kriteria_id')->nullable()->index();
                $table->string('kelompok', 40)->index();
                $table->string('kode_kriteria', 80)->index();
                $table->text('uraian_kriteria'); // Snapshot redaksi saat pengajuan untuk integritas rekam medis
                $table->timestamps();

                $table->unique(['kriteria_keluar_icu_id', 'kode_kriteria'], 'kki_detail_header_kode_uniq');
                $table->foreign('kriteria_keluar_icu_id', 'kki_detail_header_fk')
                    ->references('id')
                    ->on('rsia_kriteria_keluar_icu')
                    ->onDelete('cascade');
                $table->foreign('master_kriteria_id', 'kki_detail_master_fk')
                    ->references('id')
                    ->on('rsia_master_kriteria_keluar_icu')
                    ->onDelete('set null');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('rsia_kriteria_keluar_icu_detail');
        Schema::dropIfExists('rsia_kriteria_keluar_icu');
        Schema::dropIfExists('rsia_master_kriteria_keluar_icu');
    }

    private function seedMasterKriteriaKeluarIcu(): void
    {
        $now = date('Y-m-d H:i:s');
        $groups = [
            'KESADARAN' => [
                'judul' => 'KESADARAN',
                'kolom' => 1,
                'items' => [
                    ['kode' => 'kes_composmentis', 'uraian' => 'Composmentis'],
                ],
            ],
            'SIRKULASI' => [
                'judul' => 'SIRKULASI',
                'kolom' => 1,
                'items' => [
                    ['kode' => 'sir_nadi', 'uraian' => 'Denyut jantung 50-120 kali/menit dengan pulsasi kuat'],
                    ['kode' => 'sir_sistolik', 'uraian' => 'Tekanan darah sistolik ≥80 mmHg atau tanpa penurunan 20mmHg dari tekanan sistolik biasanya'],
                    ['kode' => 'sir_map', 'uraian' => 'Mean arterial pressure (MAP) 65-120mmHg'],
                    ['kode' => 'sir_crt', 'uraian' => 'CRT <2 detik'],
                ],
            ],
            'PERNAPASAN' => [
                'judul' => 'PERNAPASAN',
                'kolom' => 2,
                'items' => [
                    ['kode' => 'per_jalan_nafas', 'uraian' => 'Jalan nafas paten'],
                    ['kode' => 'per_rr', 'uraian' => 'Frekuensi nafas 16-24 kali/menit'],
                    ['kode' => 'per_spo2', 'uraian' => 'Saturasi oksigen >95%'],
                    ['kode' => 'per_tanpa_o2', 'uraian' => 'Tidak memerlukan terapi oksigen yang adekuat'],
                ],
            ],
            'LAIN-LAIN' => [
                'judul' => 'LAIN-LAIN',
                'kolom' => 2,
                'items' => [
                    ['kode' => 'll_sinus', 'uraian' => 'Irama sinus tanpa aritmia'],
                    ['kode' => 'll_urin', 'uraian' => 'Produksi urin 0,5-1 cc/kgBB'],
                ],
            ],
            'LABORATORIUM' => [
                'judul' => 'LABORATORIUM',
                'kolom' => 3,
                'items' => [
                    ['kode' => 'lab_natrium', 'uraian' => 'Kadar Natrium Serum >110 mEq/L atau <150 mEq/L'],
                    ['kode' => 'lab_kalium', 'uraian' => 'Kadar Kalium Serum >3,0 mEq/L atau <5 mEq/L'],
                    ['kode' => 'lab_pao2', 'uraian' => 'PaO2 >90 mmHg pada oksigen ruangan'],
                    ['kode' => 'lab_ph', 'uraian' => 'pH 7,33-7,49'],
                    ['kode' => 'lab_pco2', 'uraian' => 'PCO2 <50mmHg'],
                    ['kode' => 'lab_hco3', 'uraian' => 'HCO3 23-31 mmHg'],
                    ['kode' => 'lab_glukosa', 'uraian' => 'Serum glukosa <200 mg/dl'],
                    ['kode' => 'lab_hematokrit', 'uraian' => 'Hematokrit 30-45,9%'],
                ],
            ],
            'KONDISI_LAIN' => [
                'judul' => 'Kondisi lain :',
                'kolom' => 4,
                'items' => [
                    ['kode' => 'kl_membaik', 'uraian' => 'Keluar ICU jika kondisi pasien membaik untuk pindah ke ruangan'],
                    ['kode' => 'kl_menolak', 'uraian' => 'Menolak intervensi aktif dan terapi bantuan hidup (menandatangani form penolakan Tindakan)'],
                    ['kode' => 'kl_kehendak_keluarga', 'uraian' => 'Pasien/keluarga pasien menghendaki di rawat di luar ICU'],
                    ['kode' => 'kl_tidak_perlu_intensif', 'uraian' => 'Pasien tidak memerlukan terapi atau pemantauan yang intensive lebih lanjut'],
                    ['kode' => 'kl_perburukan', 'uraian' => 'Bila kondisi fisiologik pasien telah mengalami perburukan dan intervensi aktif tidak direncanakan lagi'],
                    ['kode' => 'kl_observasi_saja', 'uraian' => 'Pasien hanya memerlukan observasi secara intensive saja, sedangkan ada pasien lain yang lebih gawat yang memerlukan terapi dan observasi yang lebih Intensif'],
                    ['kode' => 'kl_lainnya', 'uraian' => 'Lainnya', 'has_input' => true],
                ],
            ],
        ];

        foreach ($groups as $kelompok => $meta) {
            $urutan = 1;
            foreach ($meta['items'] as $item) {
                DB::table('rsia_master_kriteria_keluar_icu')->updateOrInsert(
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
