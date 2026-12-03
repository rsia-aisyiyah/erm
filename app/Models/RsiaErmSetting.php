<?php

namespace App\Models;

use App\Traits\AuditTrail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RsiaErmSetting extends Model
{
    use HasFactory, AuditTrail;

    protected $table = 'rsia_erm_settings';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $guarded = ['id'];

    protected function getAuditModule(): string
    {
        return 'PENGATURAN_ERM_DEFAULT';
    }

    protected function getAuditKeys(): array
    {
        return [
            'setting_key' => $this->setting_key,
        ];
    }

    public static function getValue(string $key, $default = null)
    {
        try {
            $row = static::where('setting_key', $key)->first();
            return ($row && $row->setting_value !== null && $row->setting_value !== '')
                ? $row->setting_value
                : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    public static function setValue(string $key, ?string $value, ?string $label = null): self
    {
        $nip = session()->get('pegawai')->nik ?? null;
        $row = static::where('setting_key', $key)->first();
        if ($row) {
            $row->fill([
                'setting_value' => $value,
                'label' => $label ?? $row->label,
                'updated_by' => $nip,
            ]);
            if ($row->isDirty()) {
                $row->save();
            }
            return $row;
        }

        return static::create([
            'setting_key' => $key,
            'setting_value' => $value,
            'label' => $label,
            'updated_by' => $nip,
        ]);
    }
}
