<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Editable key/value configuration consumed by the public API
 * (Telegram links, notification banners, contact handles, etc).
 *
 * @property int     $id
 * @property string  $key
 * @property ?string $value
 */
class SiteSetting extends Model
{
    protected $table = 'site_settings';

    protected $fillable = ['key', 'value'];

    /**
     * Resolve a single setting value with a sensible default.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        return static::query()->where('key', $key)->value('value') ?? $default;
    }

    /**
     * Upsert a setting by key.
     */
    public static function put(string $key, ?string $value): self
    {
        return static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /**
     * Flatten all settings into a [key => value] map, cached for the request
     * lifecycle to avoid repeated lookups across the public endpoints.
     *
     * @return array<string, ?string>
     */
    public static function map(): array
    {
        return Cache::remember('site_settings.map', now()->addMinutes(10), function (): array {
            return static::query()->pluck('value', 'key')->toArray();
        });
    }

    /**
     * Bust the cached settings map. Called whenever a setting is written.
     */
    public static function flushCache(): void
    {
        Cache::forget('site_settings.map');
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::flushCache());
        static::deleted(fn () => static::flushCache());
    }
}
