<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RsiaLaporanAnestesiObatPerintah extends Model
{
    use HasFactory, AuditTrail;

    protected $table = 'rsia_laporan_anestesi_obat_perintah';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $guarded = ['id'];

    protected $casts = [
        'laporan_id' => 'integer',
        'pemakaian_obat_suntik' => 'array',
        'pemakaian_obat_inhalasi' => 'array',
        'pemakaian_cairan' => 'array',
        'pemakaian_alat' => 'array',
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
        return 'LAPORAN_ANESTESI_OBAT_PERINTAH';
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
