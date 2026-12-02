<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RsiaLaporanAnestesiPemantauan extends Model
{
    use HasFactory, AuditTrail;

    protected $table = 'rsia_laporan_anestesi_pemantauan';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $guarded = ['id'];

    protected $casts = [
        'laporan_id' => 'integer',
        'slot' => 'integer',
        'menit_ke' => 'integer',
        'td_sistolik' => 'integer',
        'td_diastolik' => 'integer',
        'nadi' => 'integer',
        'respirasi' => 'integer',
        'spo2' => 'integer',
        'suhu' => 'float',
        'anestesi_x' => 'boolean',
        'intubasi_ekstubasi_t' => 'boolean',
        'operasi_o' => 'boolean',
    ];

    protected function getAuditKeys(): array
    {
        return [
            'id' => $this->id,
            'laporan_id' => $this->laporan_id,
            'fase' => $this->fase,
            'slot' => $this->slot,
        ];
    }

    protected function getAuditModule(): string
    {
        return 'LAPORAN_ANESTESI_PEMANTAUAN';
    }

    protected function getAuditNoRawat(): ?string
    {
        return $this->no_rawat ?: $this->laporan?->no_rawat;
    }

    protected function getAuditNoRm(): ?string
    {
        return $this->laporan?->regPeriksa?->no_rkm_medis;
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(RsiaLaporanTindakanAnestesi::class, 'laporan_id', 'id');
    }

    public function toSlotPayload(): array
    {
        return [
            'slot' => (int) $this->slot,
            'menit_ke' => (int) $this->menit_ke,
            'waktu' => $this->waktu,
            'td_sistolik' => $this->td_sistolik,
            'td_diastolik' => $this->td_diastolik,
            'nadi' => $this->nadi,
            'respirasi' => $this->respirasi,
            'spo2' => $this->spo2,
            'suhu' => $this->suhu,
            'gas' => [
                'o2' => $this->gas_o2,
                'n2o' => $this->gas_n2o,
                'f' => $this->gas_f,
                'e' => $this->gas_e,
            ],
            'simbol' => [
                'anestesi_x' => (bool) $this->anestesi_x,
                'intubasi_ekstubasi_t' => (bool) $this->intubasi_ekstubasi_t,
                'operasi_o' => (bool) $this->operasi_o,
            ],
            'catatan' => $this->catatan,
        ];
    }
}
