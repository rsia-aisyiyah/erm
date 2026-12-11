<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Model;

class RsiaAskepPerioperatif extends Model
{
    use AuditTrail;

    protected $table = 'rsia_askep_perioperatifs';
    protected $guarded = [];

    protected function getAuditModule(): ?string
    {
        return 'ASKEP_PERIOPERATIF';
    }

    public function regPeriksa()
    {
        return $this->belongsTo(RegPeriksa::class, 'no_rawat', 'no_rawat');
    }

    public function preOperatif()
    {
        return $this->hasOne(RsiaAskepPerioperatifPre::class, 'askep_id');
    }

    public function duranteOperatif()
    {
        return $this->hasOne(RsiaAskepPerioperatifDurante::class, 'askep_id');
    }

    public function postOperatif()
    {
        return $this->hasOne(RsiaAskepPerioperatifPost::class, 'askep_id');
    }
}
