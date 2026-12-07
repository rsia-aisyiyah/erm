<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RsiaMasterKriteriaKeluarNicu extends Model
{
    use HasFactory, AuditTrail;

    protected $table = 'rsia_master_kriteria_keluar_nicu';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $guarded = ['id'];

    protected $casts = [
        'kolom_layout' => 'integer',
        'urutan' => 'integer',
        'has_input' => 'boolean',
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
        return 'MASTER_KRITERIA_KELUAR_NICU';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('kolom_layout', 'asc')
            ->orderBy('urutan', 'asc')
            ->orderBy('id', 'asc');
    }

    public function details(): HasMany
    {
        return $this->hasMany(RsiaKriteriaKeluarNicuDetail::class, 'master_kriteria_id', 'id');
    }
}
