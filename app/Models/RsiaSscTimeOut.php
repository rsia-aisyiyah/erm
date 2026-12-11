<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Model;

class RsiaSscTimeOut extends Model
{
    use AuditTrail;

    protected $table = 'rsia_ssc_time_outs';
    protected $guarded = [];

    protected function getAuditModule(): ?string
    {
        return 'SSC_TIME_OUT';
    }

    protected function getAuditNoRawat(): ?string
    {
        return $this->checklist?->no_rawat ?? parent::getAuditNoRawat();
    }

    public function checklist()
    {
        return $this->belongsTo(RsiaSurgicalSafetyChecklist::class, 'checklist_id');
    }
}
