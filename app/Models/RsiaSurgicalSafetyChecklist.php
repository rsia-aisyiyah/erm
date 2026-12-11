<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Model;

class RsiaSurgicalSafetyChecklist extends Model
{
    use AuditTrail;

    protected $table = 'rsia_surgical_safety_checklists';
    protected $guarded = [];

    protected function getAuditModule(): ?string
    {
        return 'SURGICAL_SAFETY_CHECKLIST';
    }

    public function regPeriksa()
    {
        return $this->belongsTo(RegPeriksa::class, 'no_rawat', 'no_rawat');
    }

    public function signIn()
    {
        return $this->hasOne(RsiaSscSignIn::class, 'checklist_id');
    }

    public function timeOut()
    {
        return $this->hasOne(RsiaSscTimeOut::class, 'checklist_id');
    }

    public function signOut()
    {
        return $this->hasOne(RsiaSscSignOut::class, 'checklist_id');
    }
}
