<?php

namespace App\Models;


use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Upload extends Model
{
    use HasFactory, AuditTrail;
    protected $table = 'rsia_upload';
    protected $guarded = ['id'];

    public function regPeriksa()
    {
        return $this->belongsTo(RegPeriksa::class, 'no_rawat', 'no_rawat');
    }

    protected function getAuditModule(): ?string
    {
        return 'UPLOAD_BERKAS_PENUNJANG';
    }
}
