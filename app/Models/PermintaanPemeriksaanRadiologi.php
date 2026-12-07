<?php

namespace App\Models;


use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermintaanPemeriksaanRadiologi extends Model
{
    use HasFactory, AuditTrail;
    protected $table = 'permintaan_pemeriksaan_radiologi';
    protected $guarded = [];
    public $timestamps = false;
    function jnsPemeriksaan()
    {
        return $this->belongsTo(JenisPerawatanRadiologi::class, 'kd_jenis_prw', 'kd_jenis_prw');
    }

    protected function getAuditModule(): ?string
    {
        return 'PERMINTAAN_PEMERIKSAAN_RADIOLOGI';
    }
}
