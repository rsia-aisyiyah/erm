<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class RsiaKategoriBerkasPenunjang extends Model
{
    use AuditTrail;

    protected $table = 'rsia_kategori_berkas_penunjang';

    protected $fillable = [
        'kode',
        'nama',
        'icon',
        'warna',
        'lingkup',
        'urutan',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'urutan' => 'integer',
    ];

    protected function getAuditKeys(): array
    {
        return ['id' => $this->id];
    }

    protected function getAuditModule(): ?string
    {
        return 'MASTER_KATEGORI_BERKAS_PENUNJANG';
    }

    protected function getAuditNoRm(): ?string
    {
        return null;
    }

    /**
     * Ambil daftar kategori aktif sesuai lingkup ('ralan', 'ranap', atau null untuk semua).
     */
    public static function getActiveForScope(?string $status = null)
    {
        if (!Schema::hasTable('rsia_kategori_berkas_penunjang')) {
            return collect();
        }

        $q = self::where('is_active', true);
        $scope = strtolower(trim((string) $status));
        if ($scope === 'ralan' || $scope === 'ranap') {
            $q->whereIn('lingkup', ['all', $scope]);
        }

        return $q->orderBy('urutan')->orderBy('nama')->get();
    }
}
