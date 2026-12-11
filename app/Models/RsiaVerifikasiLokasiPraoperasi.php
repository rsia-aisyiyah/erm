<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Model;

class RsiaVerifikasiLokasiPraoperasi extends Model
{
    use AuditTrail;

    protected $table = 'rsia_verifikasi_lokasi_praoperasis';
    protected $guarded = [];
    protected $casts = [
        'data_form' => 'array',
    ];

    protected function getAuditModule(): ?string
    {
        return 'VERIFIKASI_LOKASI_PRAOPERASI';
    }

    public function regPeriksa()
    {
        return $this->belongsTo(RegPeriksa::class, 'no_rawat', 'no_rawat');
    }

    public function dokterOperator()
    {
        return $this->belongsTo(Dokter::class, 'kd_dokter_operator', 'kd_dokter');
    }

    public function dokterAnestesi()
    {
        return $this->belongsTo(Dokter::class, 'kd_dokter_anestesi', 'kd_dokter');
    }
}
