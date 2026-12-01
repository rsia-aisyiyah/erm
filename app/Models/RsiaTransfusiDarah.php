<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RsiaTransfusiDarah extends Model
{
    use HasFactory, AuditTrail;

    protected $table = 'rsia_transfusi_darah';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;

    protected $guarded = ['id'];

    protected $casts = [
        'waktu_penyerahan'         => 'datetime',
        'waktu_transfusi'          => 'datetime',
        'waktu_konfirmasi_dokter'  => 'datetime',
        'tgl_kadaluarsa'           => 'date',
        'transfusi_ke'             => 'integer',
        'created_at'               => 'datetime',
        'updated_at'               => 'datetime',
    ];

    /**
     * Konfigurasi AuditTrail
     */
    protected function getAuditKeys(): array
    {
        return [
            'id' => $this->id,
        ];
    }

    protected function getAuditModule(): string
    {
        return 'TRANSFUSI_DARAH';
    }

    protected function getAuditNoRawat(): ?string
    {
        return $this->no_rawat;
    }

    protected function getAuditNoRm(): ?string
    {
        return $this->regPeriksa?->no_rkm_medis ?? ($this->no_rawat ? RegPeriksa::where('no_rawat', $this->no_rawat)->value('no_rkm_medis') : null);
    }

    /**
     * Relasi One-to-Many ke Detail Pemantauan Observasi Berkala
     */
    public function details(): HasMany
    {
        return $this->hasMany(RsiaTransfusiDarahDetail::class, 'transfusi_id', 'id')
            ->orderBy('tgl_monitoring', 'asc');
    }

    /**
     * Relasi ke RegPeriksa
     */
    public function regPeriksa(): BelongsTo
    {
        return $this->belongsTo(RegPeriksa::class, 'no_rawat', 'no_rawat');
    }

    /**
     * Relasi ke Petugas Pelaksana 1 (Saat Gantung Darah)
     */
    public function petugas1(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'petugas_1', 'nik');
    }

    /**
     * Relasi ke Petugas Double Check 2 (Saat Gantung Darah)
     */
    public function petugas2(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'petugas_2', 'nik');
    }

    /**
     * Relasi ke Petugas Penerima Darah dari BDRS/UTD
     */
    public function penerima(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'penerima_darah', 'nik');
    }

    /**
     * Relasi ke Dokter yang Mengonfirmasi / Memvalidasi Transfusi
     */
    public function dokterKonfirmasi(): BelongsTo
    {
        return $this->belongsTo(Dokter::class, 'kd_dokter_konfirmasi', 'kd_dokter');
    }
}
