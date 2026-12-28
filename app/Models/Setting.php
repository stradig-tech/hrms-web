<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class Setting extends Model
{
    public const SITE_LOGO_KEY = 'site_logo';
    public const DEFAULT_LOGO_PATH = 'images/logo.png';

    protected $fillable = [
        'key',
        'value',
    ];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        if (! Schema::hasTable('settings')) {
            return $default;
        }

        $value = static::query()->where('key', $key)->value('value');

        return $value !== null && $value !== '' ? $value : $default;
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    public static function customLogoPath(): ?string
    {
        $path = static::getValue(static::SITE_LOGO_KEY);

        if (! $path) {
            return null;
        }

        return Storage::disk('public')->exists($path) ? $path : null;
    }

    public static function hasCustomLogo(): bool
    {
        return static::customLogoPath() !== null;
    }

    public static function brandLogoUrl(): string
    {
        $path = static::customLogoPath();

        if ($path !== null) {
            return asset('storage/' . $path);
        }

        return asset(static::DEFAULT_LOGO_PATH);
    }
}
