<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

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
     * Pastikan cache selalu sinkron meski pengaturan diubah langsung
     * melalui model (bukan hanya lewat SystemSetting::set()).
     */
    protected static function booted(): void
    {
        static::saved(fn (self $setting) => Cache::forget(self::cacheKey($setting->key)));
        static::deleted(fn (self $setting) => Cache::forget(self::cacheKey($setting->key)));
    }

    /**
     * Ambil nilai pengaturan sistem berdasarkan key.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        // Simpan hanya data skalar ke cache. Menyimpan objek Eloquent bisa gagal
        // di-unserialize ("incomplete object") saat class belum dimuat, terutama
        // pada cache berbasis file/database di request berikutnya.
        $payload = Cache::rememberForever(
            self::cacheKey($key),
            function () use ($key) {
                $setting = static::query()->where('key', $key)->first(['value', 'type']);

                if (!$setting) {
                    return ['found' => false, 'value' => null, 'type' => null];
                }

                return [
                    'found' => true,
                    'value' => $setting->value,
                    'type' => $setting->type,
                ];
            }
        );

        if (!is_array($payload) || !($payload['found'] ?? false) || $payload['value'] === null) {
            return $default;
        }

        return match ($payload['type']) {
            'integer', 'int' => (int) $payload['value'],
            'float', 'double' => (float) $payload['value'],
            'boolean', 'bool' => filter_var($payload['value'], FILTER_VALIDATE_BOOLEAN),
            'json', 'array' => json_decode($payload['value'], true) ?? $default,
            default => $payload['value'],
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

        Cache::forget(self::cacheKey($key));

        return $setting;
    }

    /**
     * Key cache internal untuk satu pengaturan.
     */
    protected static function cacheKey(string $key): string
    {
        return 'system_setting:v2:' . $key;
    }
}
