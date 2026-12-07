<?php

namespace App\Models;


use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RsiaDataTriaseUgdDetailSkala4 extends Model
{
    use HasFactory, AuditTrail;

    protected $table = 'rsia_data_triase_ugddetail_skala4';

    protected $fillable = [
        'no_rawat',
        'kode_skala4',
    ];

    public $timestamps = false;
    function skala4()
    {
        return $this->belongsTo(RsiaMasterTriaseSkala4::class, 'kode_skala4', 'kode_skala4');
    }

    protected function getAuditModule(): ?string
    {
        return 'TRIASE_IGD_SKALA_4';
    }
}
