<?php

namespace App\Models;


use App\Traits\AuditTrail;
use App\Models\MasterRencanaAskepUgd;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RencanaAskepUgd extends Model
{
    use HasFactory, AuditTrail;
    protected $table = 'penilaian_awal_keperawatan_ralan_rencana_igd';
    protected $guarded = [];
    public $timestamps = false;

    function masterRencana()
    {
        return $this->belongsTo(MasterRencanaAskepUgd::class, 'kode_rencana', 'kode_rencana');
    }

    protected function getAuditModule(): ?string
    {
        return 'RENCANA_ASKEP_IGD';
    }
}
