<?php

namespace App\Models;

use App\Models\AuditLog;
use App\Models\Dokter;
use App\Models\KamarInap;
use App\Models\Pasien;
use App\Models\RanapGabung;
use App\Models\RegPeriksa;
use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResumePasienRanap extends Model
{
    use HasFactory, AuditTrail;

    protected $table = 'resume_pasien_ranap';
    protected $primaryKey = 'no_rawat';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;
    protected $guarded = [];

    /**
     * Konfigurasi Primary Key untuk AuditTrail
     */
    protected function getAuditKeys(): array
    {
        return [
            'no_rawat' => $this->no_rawat,
        ];
    }

    /**
     * Modul AuditTrail
     */
    protected function getAuditModule(): string
    {
        return 'RESUME_PASIEN_RANAP';
    }

    /**
     * Identifikasi No Rawat untuk AuditTrail
     */
    protected function getAuditNoRawat(): ?string
    {
        return $this->no_rawat;
    }

    /**
     * Identifikasi No Rekam Medis untuk AuditTrail
     */
    protected function getAuditNoRm(): ?string
    {
        return $this->regPeriksa?->no_rkm_medis;
    }

    /**
     * Relasi ke Dokter Penanggung Jawab
     */
    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'kd_dokter', 'kd_dokter');
    }

    /**
     * Relasi ke Kamar Inap
     */
    public function kamarInap()
    {
        return $this->belongsTo(KamarInap::class, 'no_rawat', 'no_rawat');
    }

    /**
     * Relasi ke Registrasi Periksa
     */
    public function regPeriksa()
    {
        return $this->belongsTo(RegPeriksa::class, 'no_rawat', 'no_rawat');
    }

    /**
     * Relasi ke Pasien via RegPeriksa
     */
    public function pasien()
    {
        return $this->hasOneThrough(Pasien::class, RegPeriksa::class, 'no_rawat', 'no_rkm_medis', 'no_rawat', 'no_rkm_medis');
    }

    /**
     * Relasi ke Bayi/Ranap Gabung
     */
    public function bayiGabung()
    {
        return $this->belongsTo(RanapGabung::class, 'no_rawat', 'no_rawat2');
    }

    /**
     * Relasi ke Riwayat Audit Log
     */
    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class, 'no_rawat', 'no_rawat')
            ->where('table_name', 'resume_pasien_ranap');
    }
}
