<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

#[Fillable(['groups', 'options', 'value'])]
class Setting extends Model
{
    protected $primaryKey = 'id_setting';

    private const CACHE_KEY = 'pmb.settings.all';

    /**
     * Get a setting value by option name. Uses cache.
     */
    public static function getValue(string $option, mixed $default = null): mixed
    {
        $all = self::cached();

        return $all[$option] ?? $default;
    }

    /**
     * Set a setting value (creates if missing). Invalidates cache.
     */
    public static function setValue(string $option, mixed $value, string $group = 'general'): void
    {
        self::query()->updateOrCreate(
            ['options' => $option],
            ['value' => is_string($value) || is_null($value) ? $value : (string) $value, 'groups' => $group]
        );
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Get all settings as flat key => value map (cached).
     *
     * @return array<string, ?string>
     */
    public static function cached(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => self::query()
            ->pluck('value', 'options')
            ->toArray());
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Get settings grouped by 'groups' column.
     */
    public static function getAllGrouped(): \Illuminate\Support\Collection
    {
        return self::all()->groupBy('groups');
    }

    protected static function booted(): void
    {
        static::saved(fn () => self::flushCache());
        static::deleted(fn () => self::flushCache());
    }
}
