<?php

namespace App\Models;


use App\Traits\AuditTrail;
use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RsiaSkriningGizi extends Model
{
    use HasFactory, Compoships, AuditTrail;

    protected $table = 'rsia_skrining_gizi';
    protected $primaryKey = 'no_rawat';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $guarded = [];

    protected function getAuditModule(): ?string
    {
        return 'SKRINING_GIZI';
    }
}
