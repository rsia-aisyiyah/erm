<?php

namespace App\Models;


use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RencanaAskepRanap extends Model
{
    use HasFactory, AuditTrail;
    protected $table = 'penilaian_awal_keperawatan_ranap_rencana';
    protected $guarded = [];
    public $timestamps = false;

    function masterRencana()
    {
        return $this->belongsTo(MasterRencanaKeperawatan::class, 'kode_rencana', 'kode_rencana');
    }
    function masterMasalah()
    {
        return $this->belongsTo(MasterMasalahKeperawatan::class, 'kode_masalah', 'kode_masalah');
    }

    protected function getAuditModule(): ?string
    {
        return 'RENCANA_ASKEP_RANAP';
    }
}
