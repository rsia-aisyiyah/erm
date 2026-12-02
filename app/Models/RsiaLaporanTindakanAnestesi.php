<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RsiaLaporanTindakanAnestesi extends Model
{
    use HasFactory, AuditTrail;

    protected $table = 'rsia_laporan_tindakan_anestesi';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $guarded = ['id'];

    protected $casts = [
        'interval_menit' => 'integer',
        'asisten_anestesi' => 'array',
        'perawat' => 'array',
        'cairan_masuk' => 'array',
        'cairan_keluar' => 'array',
    ];

    protected function getAuditKeys(): array
    {
        return [
            'id' => $this->id,
        ];
    }

    protected function getAuditModule(): string
    {
        return 'LAPORAN_ANESTESI_INFORMASI';
    }

    protected function getAuditNoRm(): ?string
    {
        return $this->regPeriksa?->no_rkm_medis;
    }

    public function regPeriksa(): BelongsTo
    {
        return $this->belongsTo(RegPeriksa::class, 'no_rawat', 'no_rawat');
    }

    public function dokterAnestesi(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'kd_dokter_anestesi', 'kd_dokter');
    }

    public function dokterOperator(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'kd_operator', 'kd_dokter');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'nip_petugas', 'nik');
    }

    public function pemantauan(): HasMany
    {
        return $this->hasMany(RsiaLaporanAnestesiPemantauan::class, 'laporan_id', 'id')
            ->orderBy('fase', 'asc')
            ->orderBy('slot', 'asc');
    }

    public function pemantauanIntra(): HasMany
    {
        return $this->hasMany(RsiaLaporanAnestesiPemantauan::class, 'laporan_id', 'id')
            ->where('fase', 'intra')
            ->orderBy('slot', 'asc');
    }

    public function pemantauanRr(): HasMany
    {
        return $this->hasMany(RsiaLaporanAnestesiPemantauan::class, 'laporan_id', 'id')
            ->where('fase', 'recovery')
            ->orderBy('slot', 'asc');
    }

    public function obatPerintah(): HasOne
    {
        return $this->hasOne(RsiaLaporanAnestesiObatPerintah::class, 'laporan_id', 'id');
    }

    public function pemulihan(): HasOne
    {
        return $this->hasOne(RsiaLaporanAnestesiPemulihan::class, 'laporan_id', 'id');
    }
}
