<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RsiaTransfusiDarahDetail extends Model
{
    use HasFactory, AuditTrail;

    protected $table = 'rsia_transfusi_darah_detail';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_monitoring' => 'datetime',
        'waktu_lapor'    => 'datetime',
        'suhu'           => 'decimal:1',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
    ];

    /**
     * Konfigurasi AuditTrail
     */
    protected function getAuditKeys(): array
    {
        return [
            'id' => $this->id,
        ];
    }

    protected function getAuditModule(): string
    {
        return 'TRANSFUSI_DARAH_OBSERVASI';
    }

    protected function getAuditNoRawat(): ?string
    {
        return $this->transfusi?->no_rawat ?? RsiaTransfusiDarah::where('id', $this->transfusi_id)->value('no_rawat');
    }

    protected function getAuditNoRm(): ?string
    {
        $noRawat = $this->getAuditNoRawat();
        return $this->transfusi?->regPeriksa?->no_rkm_medis ?? ($noRawat ? RegPeriksa::where('no_rawat', $noRawat)->value('no_rkm_medis') : null);
    }

    /**
     * Relasi ke Parent / Master Kantong Transfusi
     */
    public function transfusi(): BelongsTo
    {
        return $this->belongsTo(RsiaTransfusiDarah::class, 'transfusi_id', 'id');
    }

    /**
     * Relasi ke Petugas yang Observasi
     */
    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'nip_petugas', 'nik');
    }
}
