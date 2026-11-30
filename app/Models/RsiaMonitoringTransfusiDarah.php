<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RsiaMonitoringTransfusiDarah extends Model
{
    use HasFactory, AuditTrail;

    protected $table = 'rsia_monitoring_transfusi_darah';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;

    protected $guarded = ['id'];

    protected $casts = [
        'tgl_monitoring'   => 'datetime',
        'waktu_penyerahan' => 'datetime',
        'waktu_transfusi'  => 'datetime',
        'tgl_kadaluarsa'   => 'date',
        'created_at'       => 'datetime',
        'updated_at'       => 'datetime',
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
        return 'MONITORING_TRANSFUSI_DARAH';
    }

    protected function getAuditNoRawat(): ?string
    {
        return $this->no_rawat;
    }

    protected function getAuditNoRm(): ?string
    {
        return $this->regPeriksa?->no_rkm_medis;
    }

    /**
     * Relasi ke RegPeriksa
     */
    public function regPeriksa(): BelongsTo
    {
        return $this->belongsTo(RegPeriksa::class, 'no_rawat', 'no_rawat');
    }

    /**
     * Relasi ke Petugas Pelaksana 1
     */
    public function petugas1(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'petugas_1', 'nik');
    }

    /**
     * Relasi ke Petugas Pelaksana 2 (Double Check)
     */
    public function petugas2(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'petugas_2', 'nik');
    }
}
