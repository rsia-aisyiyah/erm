<?php

namespace App\Models;


use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenilaianMedisRanap extends Model
{
    use HasFactory, AuditTrail;
    protected $table = 'penilaian_medis_ranap';

    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'kd_dokter', 'kd_dokter');
    }
    public function regPeriksa()
    {
        return $this->belongsTo(RegPeriksa::class, 'no_rawat', 'no_rawat');
    }

    protected function getAuditModule(): ?string
    {
        return 'ASESMEN_MEDIS_RANAP';
    }
}
