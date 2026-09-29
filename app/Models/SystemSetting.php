<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    use HasFactory;

    protected $table = 'system_settings';

    protected $fillable = [
        'key',
        'value',
        'type',
        'description',
    ];

    /**
     * Ambil nilai pengaturan sistem berdasarkan key.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = static::where('key', $key)->first();

        if (!$setting || $setting->value === null) {
            return $default;
        }

        return match ($setting->type) {
            'integer', 'int' => (int) $setting->value,
            'float', 'double' => (float) $setting->value,
            'boolean', 'bool' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
            'json', 'array' => json_decode($setting->value, true) ?? $default,
            default => $setting->value,
        };
    }

    /**
     * Simpan atau perbarui nilai pengaturan sistem.
     */
    public static function set(string $key, mixed $value, ?string $type = null, ?string $description = null): self
    {
        $setting = static::firstOrNew(['key' => $key]);

        if (is_array($value) || is_object($value)) {
            $setting->value = json_encode($value);
            $setting->type = $type ?? 'json';
        } elseif (is_bool($value)) {
            $setting->value = $value ? '1' : '0';
            $setting->type = $type ?? 'boolean';
        } elseif (is_int($value)) {
            $setting->value = (string) $value;
            $setting->type = $type ?? 'integer';
        } elseif (is_float($value)) {
            $setting->value = (string) $value;
            $setting->type = $type ?? 'float';
        } else {
            $setting->value = (string) $value;
            $setting->type = $type ?? ($setting->type ?: 'string');
        }

        if ($description !== null) {
            $setting->description = $description;
        }

        $setting->save();

        return $setting;
    }
}
