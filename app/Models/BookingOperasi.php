<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingOperasi extends Model
{
    use HasFactory, AuditTrail;

    protected $table = 'booking_operasi';
    public $timestamps = false;
    public $incrementing = false;
    protected $guarded = [];

    protected function getAuditModule(): ?string
    {
        return 'BOOKING_OPERASI';
    }

    protected function getAuditKeys(): array
    {
        return array_filter([
            'no_rawat' => $this->getAttribute('no_rawat'),
            'kode_paket' => $this->getAttribute('kode_paket'),
            'tanggal' => $this->getAttribute('tanggal'),
            'jam_mulai' => $this->getAttribute('jam_mulai'),
        ], fn($val) => $val !== null && $val !== '');
    }

    public function regPeriksa()
    {
        return $this->belongsTo(RegPeriksa::class, 'no_rawat', 'no_rawat');
    }

    public function paketOperasi()
    {
        return $this->belongsTo(PaketOperasi::class, 'kode_paket', 'kode_paket');
    }

    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'kd_dokter', 'kd_dokter');
    }

    public function laporanOperasi()
    {
        return $this->hasOne(RsiaOperasiSafe::class, 'no_rawat', 'no_rawat');
    }

    public function laporanOperasiSafe()
    {
        return $this->hasOne(RsiaOperasiSafe::class, 'no_rawat', 'no_rawat');
    }

    public function laporanOperasiKhanza()
    {
        return $this->hasOne(LaporanOperasi::class, 'no_rawat', 'no_rawat');
    }

    public function operasiKhanza()
    {
        return $this->hasOne(Operasi::class, 'no_rawat', 'no_rawat');
    }
}
