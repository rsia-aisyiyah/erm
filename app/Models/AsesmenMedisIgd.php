<?php

namespace App\Models;


use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsesmenMedisIgd extends Model
{
    use HasFactory, AuditTrail;
    protected $table = 'penilaian_medis_igd';
    protected $fillable =
    ['no_rawat', 'tanggal', 'kd_dokter', 'anamnesis', 'hubungan', 'keluhan_utama', 'rps', 'rpd', 'rpk', 'rpo', 'alergi', 'keadaan', 'gcs', 'kesadaran', 'td', 'nadi', 'rr', 'suhu', 'spo', 'bb', 'tb', 'kepala', 'mata', 'gigi', 'thoraks', 'leher', 'genital', 'ekstremitas', 'ket_fisik', 'ket_lokalis', 'lab', 'rad', 'ekg', 'diagnosis', 'tata'];
    public $timestamps = false;
    protected $guarded = [];

    function regPeriksa()
    {
        return $this->belongsTo(RegPeriksa::class, 'no_rawat', 'no_rawat');
    }
    function dokter()
    {
        return $this->belongsTo(Dokter::class, 'kd_dokter', 'kd_dokter');
    }

    function rsiaAsmed()
    {
        return $this->hasOne(RsiaPenilaianMedisIgd::class, 'no_rawat', 'no_rawat');
    }

    function rsiaPenilaianMedisIgd()
    {
        return $this->hasOne(RsiaPenilaianMedisIgd::class, 'no_rawat', 'no_rawat');
    }

    function verifikasi()
    {
        return $this->hasOne(RsiaVerifAsesmenMedis::class, 'no_rawat', 'no_rawat')
            ->where('jenis_asesmen', RsiaVerifAsesmenMedis::JENIS_IGD);
    }

    protected function getAuditModule(): ?string
    {
        return 'ASESMEN_MEDIS_IGD';
    }
}
