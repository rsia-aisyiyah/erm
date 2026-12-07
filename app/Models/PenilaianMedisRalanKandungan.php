<?php

namespace App\Models;


use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenilaianMedisRalanKandungan extends Model
{
    use HasFactory, AuditTrail;
    protected $table = 'penilaian_medis_ralan_kandungan';

    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'kd_dokter', 'kd_dokter');
    }
    public function regPeriksa()
    {
        return $this->belongsTo(RegPeriksa::class, 'no_rawat', 'no_rawat');
    }
    public function semua()
    {
        return $this->with(['dokter', 'regPeriksa']);
    }

    protected function getAuditModule(): ?string
    {
        return 'ASESMEN_MEDIS_RAJAL_KANDUNGAN';
    }
}
