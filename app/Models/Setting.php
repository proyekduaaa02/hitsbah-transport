<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $table = 'settings';

    protected $fillable = ['key', 'value'];

    /** Cache per-request agar tidak query berulang. */
    protected static ?array $cache = null;

    public static function semua(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $cached = Cache::get('site_settings_all');
        if (! is_array($cached)) {
            Cache::forget('site_settings_all');
            $cached = Cache::remember(
                'site_settings_all',
                3600,
                fn (): array => static::query()->pluck('value', 'key')->all()
            );
        }

        return self::$cache = $cached;
    }

    public static function ambil(string $key, mixed $default = null): mixed
    {
        return self::semua()[$key] ?? $default;
    }

    public static function simpan(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        self::lupakanCache();
    }

    public static function lupakanCache(): void
    {
        self::$cache = null;
        Cache::forget('site_settings_all');
    }
}
