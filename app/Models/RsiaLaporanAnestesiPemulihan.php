<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RsiaLaporanAnestesiPemulihan extends Model
{
    use HasFactory, AuditTrail;

    protected $table = 'rsia_laporan_anestesi_pemulihan';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $guarded = ['id'];

    protected $casts = [
        'laporan_id' => 'integer',
        'aldrete_score' => 'array',
        'steward_score' => 'array',
        'bromage_score' => 'array',
    ];

    protected function getAuditKeys(): array
    {
        return [
            'id' => $this->id,
            'laporan_id' => $this->laporan_id,
        ];
    }

    protected function getAuditModule(): string
    {
        return 'LAPORAN_ANESTESI_PEMULIHAN';
    }

    protected function getAuditNoRawat(): ?string
    {
        return $this->no_rawat ?: $this->laporan?->no_rawat;
    }

    protected function getAuditNoRm(): ?string
    {
        return $this->laporan?->regPeriksa?->no_rkm_medis;
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(RsiaLaporanTindakanAnestesi::class, 'laporan_id', 'id');
    }
}
