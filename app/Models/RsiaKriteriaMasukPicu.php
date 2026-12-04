<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RsiaKriteriaMasukPicu extends Model
{
    use HasFactory, AuditTrail;

    protected $table = 'rsia_kriteria_masuk_picu';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $guarded = ['id'];

    protected $casts = [
        'jumlah_mayor' => 'integer',
        'jumlah_minor' => 'integer',
        'memenuhi_indikasi' => 'boolean',
    ];

    protected $appends = ['kriteria_dipilih'];

    protected function getAuditKeys(): array
    {
        return [
            'id' => $this->id,
        ];
    }

    protected function getAuditModule(): string
    {
        return 'KRITERIA_MASUK_PICU';
    }

    protected function getAuditNoRm(): ?string
    {
        return $this->regPeriksa?->no_rkm_medis;
    }

    public function getKriteriaDipilihAttribute(): array
    {
        if ($this->relationLoaded('details')) {
            return $this->details->pluck('kode_kriteria')->values()->all();
        }
        return $this->details()->pluck('kode_kriteria')->values()->all();
    }

    public function details(): HasMany
    {
        return $this->hasMany(RsiaKriteriaMasukPicuDetail::class, 'kriteria_masuk_picu_id', 'id')
            ->orderBy('id', 'asc');
    }

    public function masterKriteria(): BelongsToMany
    {
        return $this->belongsToMany(
            RsiaMasterKriteriaPicu::class,
            'rsia_kriteria_masuk_picu_detail',
            'kriteria_masuk_picu_id',
            'master_kriteria_id'
        )->withPivot(['kelompok', 'sub_kelompok', 'kode_kriteria', 'uraian_kriteria'])->withTimestamps();
    }

    public function regPeriksa(): BelongsTo
    {
        return $this->belongsTo(RegPeriksa::class, 'no_rawat', 'no_rawat');
    }

    public function dokterPengaju(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'kd_dokter_pengaju', 'kd_dokter');
    }

    public function dokterPj(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'kd_dokter_pj', 'kd_dokter');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'nip_petugas', 'nik');
    }
}
