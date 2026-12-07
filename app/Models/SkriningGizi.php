<?php

namespace App\Models;


use App\Traits\AuditTrail;
use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkriningGizi extends Model
{
    use HasFactory, Compoships, AuditTrail;

    protected $table = 'skrining_gizi';
    public $incrementing = false;
    public $timestamps = false;

    protected $guarded = [];

    protected function getAuditModule(): ?string
    {
        return 'SKRINING_GIZI_LANJUTAN';
    }
}
