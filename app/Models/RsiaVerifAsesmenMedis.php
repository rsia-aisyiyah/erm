<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RsiaVerifAsesmenMedis extends Model
{
    use HasFactory, AuditTrail;

    public const JENIS_IGD = 'igd';
    public const JENIS_RANAP_ANAK = 'ranap_anak';
    public const JENIS_RANAP_KANDUNGAN = 'ranap_kandungan';
    public const JENIS_RALAN_ANAK = 'ralan_anak';
    public const JENIS_RALAN_KANDUNGAN = 'ralan_kandungan';

    public const JENIS_LIST = [
        self::JENIS_IGD => 'Asesmen Medis UGD',
        self::JENIS_RANAP_ANAK => 'Asesmen Medis Ranap Anak',
        self::JENIS_RANAP_KANDUNGAN => 'Asesmen Medis Ranap Ibu / Kandungan',
        self::JENIS_RALAN_ANAK => 'Asesmen Medis Ralan Anak',
        self::JENIS_RALAN_KANDUNGAN => 'Asesmen Medis Ralan Ibu / Kandungan',
    ];

    protected $table = 'rsia_verif_asesmen_medis';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $guarded = ['id'];

    protected function getAuditKeys(): array
    {
        return [
            'id' => $this->id,
            'no_rawat' => $this->no_rawat,
            'jenis_asesmen' => $this->jenis_asesmen,
        ];
    }

    protected function getAuditModule(): string
    {
        return 'VERIF_ASESMEN_MEDIS';
    }

    protected function getAuditNoRm(): ?string
    {
        return $this->regPeriksa?->no_rkm_medis;
    }

    public function regPeriksa(): BelongsTo
    {
        return $this->belongsTo(RegPeriksa::class, 'no_rawat', 'no_rawat');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'kd_dokter', 'kd_dokter')
            ->select('kd_dokter', 'nm_dokter');
    }

    public function scopeJenis($query, string $jenis)
    {
        return $query->where('jenis_asesmen', $jenis);
    }
}
