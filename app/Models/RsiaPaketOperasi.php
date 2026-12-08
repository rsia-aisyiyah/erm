<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RsiaPaketOperasi extends Model
{
    protected $table = 'rsia_paket_operasi';
    protected $primaryKey = 'kode_paket';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['kode_paket'];

    public function paketOperasi()
    {
        return $this->belongsTo(PaketOperasi::class, 'kode_paket', 'kode_paket');
    }
}
