<?php

namespace App\Models;


use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasalahAskepUgd extends Model
{
    use HasFactory, AuditTrail;
    protected $table = 'penilaian_awal_keperawatan_igd_masalah';
    protected $guarded = [];
    public $timestamps = false;

    function masterMasalah()
    {
        return $this->belongsTo(MasterMasalahAskepUgd::class, 'kode_masalah', 'kode_masalah');
    }

    function rencanaKeperawatan()
    {
        return $this->hasMany(RencanaAskepUgd::class, 'no_rawat', 'no_rawat');
    }

    protected function getAuditModule(): ?string
    {
        return 'MASALAH_ASKEP_IGD';
    }
}
