<?php

namespace App\Models;


use App\Traits\AuditTrail;
use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GambarRadiologi extends Model
{
    use HasFactory, Compoships, AuditTrail;
    protected $table = 'gambar_radiologi';
    protected $guarded = [];
    public $timestamps = false;

    protected function getAuditModule(): ?string
    {
        return 'GAMBAR_RADIOLOGI';
    }
}
