<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Expression;

trait AuditTrail
{
    protected bool $auditInsideEloquentSave = false;

    protected static function bootAuditTrail()
    {
        static::created(function ($model) {
            $model->writeAudit('INSERT');
        });

        static::updated(function ($model) {
            $model->writeAudit('UPDATE');
        });

        static::deleted(function ($model) {
            $model->writeAudit('DELETE');
        });
    }

    public function newEloquentBuilder($query)
    {
        return new AuditableEloquentBuilder($query);
    }

    public function isInsideAuditEloquentSave(): bool
    {
        return $this->auditInsideEloquentSave;
    }

    protected function performInsert(Builder $query)
    {
        $this->auditInsideEloquentSave = true;
        try {
            return parent::performInsert($query);
        } finally {
            $this->auditInsideEloquentSave = false;
        }
    }

    protected function performUpdate(Builder $query)
    {
        $this->auditInsideEloquentSave = true;
        try {
            return parent::performUpdate($query);
        } finally {
            $this->auditInsideEloquentSave = false;
        }
    }

    protected function performDeleteOnModel()
    {
        $this->auditInsideEloquentSave = true;
        try {
            return parent::performDeleteOnModel();
        } finally {
            $this->auditInsideEloquentSave = false;
        }
    }

    public function recordAuditBuilderInsert(): void
    {
        $this->writeAudit('INSERT');
    }

    public function recordAuditBuilderDelete(): void
    {
        $this->writeAudit('DELETE');
    }

    public function recordAuditBuilderUpdate(array $values): void
    {
        try {
            $ignored = ['updated_at', 'created_at'];
            $tablePrefix = $this->getTable() . '.';
            $diffs = [];

            foreach ($values as $rawField => $newValue) {
                $field = str_starts_with((string) $rawField, $tablePrefix)
                    ? substr((string) $rawField, strlen($tablePrefix))
                    : (string) $rawField;

                if (in_array($field, $ignored, true)) {
                    continue;
                }

                if ($newValue instanceof Expression) {
                    continue;
                }

                $oldVal = $this->getAttributes()[$field] ?? null;
                $oldStr = AuditLog::stringifyValue($oldVal);
                $newStr = AuditLog::stringifyValue($newValue);

                if ($oldStr === $newStr) {
                    continue;
                }

                $diffs[] = [
                    'field_name' => $field,
                    'old_value' => $oldStr,
                    'new_value' => $newStr,
                ];
            }

            if (empty($diffs)) {
                return;
            }

            $pegawai = session()->get('pegawai');

            $audit = AuditLog::create([
                'module' => $this->getAuditModule() ?: strtoupper($this->getTable()),
                'table_name' => $this->getTable(),
                'entity_keys' => $this->getAuditKeys(),
                'no_rawat' => $this->getAuditNoRawat(),
                'no_rkm_medis' => $this->getAuditNoRm(),
                'audit_action' => 'UPDATE',
                'user_id' => $pegawai?->nik,
                'username' => $pegawai?->nama,
                'ip_address' => request()->ip(),
                'url' => request()->fullUrl(),
            ]);

            foreach ($diffs as $diff) {
                $audit->details()->create($diff);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    protected function writeAudit(string $action): void
    {
        try {
            $pegawai = session()->get('pegawai');

            $audit = AuditLog::create([
                'module' => $this->getAuditModule() ?: strtoupper($this->getTable()),
                'table_name' => $this->getTable(),
                'entity_keys' => $this->getAuditKeys(),
                'no_rawat' => $this->getAuditNoRawat(),
                'no_rkm_medis' => $this->getAuditNoRm(),
                'audit_action' => $action,
                'user_id' => $pegawai?->nik,
                'username' => $pegawai?->nama,
                'ip_address' => request()->ip(),
                'url' => request()->fullUrl(),
            ]);

            if ($action === 'INSERT') {
                $attributes = $this->getAttributes();
                foreach ($attributes as $field => $newValue) {
                    if (in_array($field, ['updated_at', 'created_at'], true)) {
                        continue;
                    }

                    $formatted = AuditLog::stringifyValue($newValue);
                    if ($formatted === null || trim($formatted) === '' || $formatted === '[]' || $formatted === '{}') {
                        continue;
                    }

                    $audit->details()->create([
                        'field_name' => $field,
                        'old_value' => null,
                        'new_value' => $formatted,
                    ]);
                }
                return;
            }

            if ($action === 'DELETE') {
                $attributes = !empty($this->getOriginal()) ? $this->getOriginal() : $this->getAttributes();
                foreach ($attributes as $field => $oldValue) {
                    if (in_array($field, ['updated_at', 'created_at'], true)) {
                        continue;
                    }

                    $formatted = AuditLog::stringifyValue($oldValue);
                    if ($formatted === null || trim($formatted) === '' || $formatted === '[]' || $formatted === '{}') {
                        continue;
                    }

                    $audit->details()->create([
                        'field_name' => $field,
                        'old_value' => $formatted,
                        'new_value' => null,
                    ]);
                }
                return;
            }

            if ($action !== 'UPDATE') {
                return;
            }

            foreach ($this->getChanges() as $field => $newValue) {
                if (in_array($field, ['updated_at', 'created_at'], true)) {
                    continue;
                }

                $audit->details()->create([
                    'field_name' => $field,
                    'old_value' => AuditLog::stringifyValue($this->getOriginal($field)),
                    'new_value' => AuditLog::stringifyValue($newValue),
                ]);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /**
     * Override jika ingin nama modul khusus
     */
    protected function getAuditModule(): ?string
    {
        return strtoupper($this->getTable());
    }

    /**
     * Mendukung PK tunggal, composite key (array), maupun tabel Khanza tanpa kolom id
     */
    protected function getAuditKeys(): array
    {
        $keyName = $this->getKeyName();
        if (is_array($keyName)) {
            $keys = [];
            foreach ($keyName as $col) {
                $keys[$col] = $this->getAttribute($col);
            }
            return $keys;
        }

        $val = $this->getAttribute($keyName);
        if ($val !== null) {
            return [$keyName => $val];
        }

        $fallbackCols = [
            'no_rawat',
            'noorder',
            'id_triase',
            'tgl_periksa',
            'tanggal',
            'tgl_perawatan',
            'jam',
            'jam_rawat',
            'kd_jenis_prw',
            'id_template',
            'lokasi_gambar',
            'kode_masalah',
            'kode_rencana',
        ];
        $fallback = [];
        foreach ($fallbackCols as $col) {
            $attr = $this->getAttribute($col);
            if ($attr !== null && $attr !== '') {
                $fallback[$col] = $attr;
            }
        }

        return !empty($fallback) ? $fallback : [$keyName => $val];
    }

    /**
     * Override jika model memiliki no_rawat, atau otomatis resolve via noorder (Lab/Radiologi)
     */
    protected function getAuditNoRawat(): ?string
    {
        $val = $this->getAttribute('no_rawat');
        if ($val !== null && $val !== '') {
            return (string) $val;
        }

        $noOrder = $this->getAttribute('noorder');
        if ($noOrder !== null && trim((string) $noOrder) !== '') {
            return AuditLog::resolveNoRawatByNoOrder((string) $noOrder);
        }

        return null;
    }

    /**
     * Otomatis resolve no_rkm_medis langsung dari atribut atau lookup cached ke reg_periksa via no_rawat
     */
    protected function getAuditNoRm(): ?string
    {
        $direct = $this->getAttribute('no_rkm_medis');
        if ($direct !== null && trim((string) $direct) !== '') {
            return trim((string) $direct);
        }

        $noRawat = $this->getAuditNoRawat();
        if ($noRawat !== null && trim($noRawat) !== '') {
            return AuditLog::resolveNoRmByNoRawat($noRawat);
        }

        return null;
    }
}
