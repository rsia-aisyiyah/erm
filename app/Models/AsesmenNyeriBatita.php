<?php

namespace App\Models;


use App\Traits\AuditTrail;
use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsesmenNyeriBatita extends Model
{
    use HasFactory, Compoships, AuditTrail;

    protected $table = 'rsia_asesmen_nyeri_anak_1bl3th';

    protected $guarded = [];

    public $timestamps = false;

    function petugas(){
        return $this->belongsTo(Petugas::class, 'nip', 'nip');  
    }


    protected function getAuditModule(): ?string
    {
        return 'ASESMEN_NYERI_BATITA';
    }
}
