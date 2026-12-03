<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RsiaMasterKriteriaIcu extends Model
{
    use HasFactory, AuditTrail;

    protected $table = 'rsia_master_kriteria_icu';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $guarded = ['id'];

    protected $casts = [
        'prioritas' => 'integer',
        'urutan' => 'integer',
        'is_active' => 'boolean',
    ];

    protected function getAuditKeys(): array
    {
        return [
            'id' => $this->id,
            'kode_kriteria' => $this->kode_kriteria,
        ];
    }

    protected function getAuditModule(): string
    {
        return 'MASTER_KRITERIA_MASUK_ICU';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForUnit($query, string $unit = 'ICU')
    {
        return $query->where('kategori_unit', strtoupper($unit));
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('prioritas', 'asc')
            ->orderBy('urutan', 'asc')
            ->orderBy('id', 'asc');
    }

    public function details(): HasMany
    {
        return $this->hasMany(RsiaKriteriaMasukIcuDetail::class, 'master_kriteria_id', 'id');
    }
}
