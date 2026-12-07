<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RsiaKriteriaKeluarPicuDetail extends Model
{
    use HasFactory, AuditTrail;

    protected $table = 'rsia_kriteria_keluar_picu_detail';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $guarded = ['id'];

    protected $casts = [
        'kriteria_keluar_picu_id' => 'integer',
        'master_kriteria_id' => 'integer',
    ];

    protected function getAuditKeys(): array
    {
        return [
            'kriteria_keluar_picu_id' => $this->kriteria_keluar_picu_id,
            'kode_kriteria' => $this->kode_kriteria,
        ];
    }

    protected function getAuditModule(): string
    {
        return 'KRITERIA_KELUAR_PICU_DETAIL';
    }

    protected function getAuditNoRawat(): ?string
    {
        return $this->header?->no_rawat;
    }

    protected function getAuditNoRm(): ?string
    {
        return $this->header?->regPeriksa?->no_rkm_medis ?: AuditLog::resolveNoRmByNoRawat($this->getAuditNoRawat());
    }

    public function header(): BelongsTo
    {
        return $this->belongsTo(RsiaKriteriaKeluarPicu::class, 'kriteria_keluar_picu_id', 'id');
    }

    public function masterKriteria(): BelongsTo
    {
        return $this->belongsTo(RsiaMasterKriteriaKeluarPicu::class, 'master_kriteria_id', 'id');
    }
}
