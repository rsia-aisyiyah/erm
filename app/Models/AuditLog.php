<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AuditLog extends Model
{
    protected $table = "rsia_audit_logs";
    protected $guarded = [];
    protected $casts = [
        'entity_keys' => 'array',
    ];
    protected array $ignoredFields = [
        'updated_at',
        'created_at'
    ];

    protected static array $noRmCache = [];
    protected static array $noRawatByOrderCache = [];

    public function details()
    {
        return $this->hasMany(
            AuditLogDetail::class
        );
    }

    public static function resolveNoRawatByNoOrder(?string $noOrder): ?string
    {
        if ($noOrder === null || trim($noOrder) === '') {
            return null;
        }
        $key = trim($noOrder);
        if (!array_key_exists($key, static::$noRawatByOrderCache)) {
            $tables = ['permintaan_lab', 'permintaan_radiologi', 'permintaan_labpa'];
            if (str_starts_with(strtoupper($key), 'PR')) {
                $tables = ['permintaan_radiologi', 'permintaan_lab', 'permintaan_labpa'];
            } elseif (str_starts_with(strtoupper($key), 'PA')) {
                $tables = ['permintaan_labpa', 'permintaan_lab', 'permintaan_radiologi'];
            }

            $found = null;
            foreach ($tables as $tbl) {
                try {
                    $val = DB::table($tbl)->where('noorder', $key)->value('no_rawat');
                    if ($val) {
                        $found = $val;
                        break;
                    }
                } catch (\Throwable $e) {
                    // abaikan jika tabel tidak ada
                }
            }
            static::$noRawatByOrderCache[$key] = $found;
        }
        return static::$noRawatByOrderCache[$key] ?: null;
    }

    public static function resolveNoRmByNoRawat(?string $noRawat): ?string
    {
        if ($noRawat === null || trim($noRawat) === '') {
            return null;
        }
        $key = trim($noRawat);
        if (!array_key_exists($key, static::$noRmCache)) {
            static::$noRmCache[$key] = DB::table('reg_periksa')
                ->where('no_rawat', $key)
                ->value('no_rkm_medis');
        }
        return static::$noRmCache[$key] ?: null;
    }

    public static function stringifyValue($val): ?string
    {
        if (is_null($val)) {
            return null;
        }
        if (is_bool($val)) {
            return $val ? '1' : '0';
        }
        if (is_array($val) || is_object($val)) {
            return json_encode($val, JSON_UNESCAPED_UNICODE);
        }
        return (string) $val;
    }

    /**
     * Pencatatan manual untuk operasi raw DB::table(...) yang tidak melewati Eloquent Model.
     */
    public static function recordManual(
        string $module,
        string $tableName,
        string $action,
        array $entityKeys,
        ?string $noRawat = null,
        ?string $noRm = null,
        ?array $oldData = null,
        ?array $newData = null
    ): void {
        try {
            $action = strtoupper($action);
            $ignored = ['updated_at', 'created_at'];
            $details = [];

            if ($action === 'INSERT') {
                foreach (($newData ?? []) as $field => $val) {
                    if (in_array($field, $ignored, true)) {
                        continue;
                    }
                    $formatted = static::stringifyValue($val);
                    if ($formatted === null || trim($formatted) === '' || $formatted === '[]' || $formatted === '{}') {
                        continue;
                    }
                    $details[] = [
                        'field_name' => $field,
                        'old_value' => null,
                        'new_value' => $formatted,
                    ];
                }
            } elseif ($action === 'DELETE') {
                foreach (($oldData ?? []) as $field => $val) {
                    if (in_array($field, $ignored, true)) {
                        continue;
                    }
                    $formatted = static::stringifyValue($val);
                    if ($formatted === null || trim($formatted) === '' || $formatted === '[]' || $formatted === '{}') {
                        continue;
                    }
                    $details[] = [
                        'field_name' => $field,
                        'old_value' => $formatted,
                        'new_value' => null,
                    ];
                }
            } elseif ($action === 'UPDATE') {
                $oldArr = $oldData ?? [];
                foreach (($newData ?? []) as $field => $val) {
                    if (in_array($field, $ignored, true)) {
                        continue;
                    }
                    $oldStr = static::stringifyValue($oldArr[$field] ?? null);
                    $newStr = static::stringifyValue($val);
                    if ($oldStr === $newStr) {
                        continue;
                    }
                    $details[] = [
                        'field_name' => $field,
                        'old_value' => $oldStr,
                        'new_value' => $newStr,
                    ];
                }
                if (empty($details)) {
                    return;
                }
            }

            $resolvedNoRm = $noRm ?: static::resolveNoRmByNoRawat($noRawat);
            $pegawai = session()->get('pegawai');

            $audit = static::create([
                'module' => $module,
                'table_name' => $tableName,
                'entity_keys' => $entityKeys,
                'no_rawat' => $noRawat,
                'no_rkm_medis' => $resolvedNoRm,
                'audit_action' => $action,
                'user_id' => $pegawai?->nik,
                'username' => $pegawai?->nama,
                'ip_address' => request()->ip(),
                'url' => request()->fullUrl(),
            ]);

            foreach ($details as $row) {
                $audit->details()->create($row);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
