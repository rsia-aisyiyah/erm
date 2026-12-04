<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RsiaKriteriaMasukNicuDetail extends Model
{
    use HasFactory, AuditTrail;

    protected $table = 'rsia_kriteria_masuk_nicu_detail';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $guarded = ['id'];

    protected $casts = [
        'kriteria_masuk_nicu_id' => 'integer',
        'master_kriteria_id' => 'integer',
    ];

    protected function getAuditKeys(): array
    {
        return [
            'kriteria_masuk_nicu_id' => $this->kriteria_masuk_nicu_id,
            'kode_kriteria' => $this->kode_kriteria,
        ];
    }

    protected function getAuditModule(): string
    {
        return 'KRITERIA_MASUK_NICU_DETAIL';
    }

    protected function getAuditNoRawat(): ?string
    {
        return $this->header?->no_rawat;
    }

    protected function getAuditNoRm(): ?string
    {
        return $this->header?->regPeriksa?->no_rkm_medis;
    }

    public function header(): BelongsTo
    {
        return $this->belongsTo(RsiaKriteriaMasukNicu::class, 'kriteria_masuk_nicu_id', 'id');
    }

    public function masterKriteria(): BelongsTo
    {
        return $this->belongsTo(RsiaMasterKriteriaNicu::class, 'master_kriteria_id', 'id');
    }
}
