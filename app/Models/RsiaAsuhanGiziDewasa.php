<?php

namespace App\Models;


use App\Traits\AuditTrail;
use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class RsiaAsuhanGiziDewasa extends Model
{
    use HasFactory, Compoships, AuditTrail;

    protected $table = 'rsia_asuhan_gizi_dewasa';
    protected $guarded = [];
    public $timestamps = false;

    public function pasien(): HasManyThrough
    {
        return $this->hasOneThrough(Pasien::class, RegPeriksa::class, 'no_rawat', 'no_rkm_medis', 'no_rawat', 'no_rkm_medis');
    }

    function regPeriksa(){
        return $this->belongsTo(RegPeriksa::class, 'no_rawat', 'no_rawat');
    }

    function pegawai(){
        return $this->belongsTo(Pegawai::class, 'nip', 'nik');
    }

    function kamarInap(){
        return $this->belongsTo(KamarInap::class, 'no_rawat', 'no_rawat');
    }

    protected function getAuditModule(): ?string
    {
        return 'ASUHAN_GIZI_DEWASA';
    }
}
