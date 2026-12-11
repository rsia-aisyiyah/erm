<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Model;

class RsiaAskepPerioperatifPre extends Model
{
    use AuditTrail;

    protected $table = 'rsia_askep_perioperatif_pres';
    protected $guarded = [];
    protected $casts = [
        'data_pre' => 'array',
    ];

    protected function getAuditModule(): ?string
    {
        return 'ASKEP_PERIOPERATIF_PRE';
    }

    protected function getAuditNoRawat(): ?string
    {
        return $this->askep?->no_rawat ?? parent::getAuditNoRawat();
    }

    public function askep()
    {
        return $this->belongsTo(RsiaAskepPerioperatif::class, 'askep_id');
    }
}
