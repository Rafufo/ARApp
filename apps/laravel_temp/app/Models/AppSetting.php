<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AppSetting extends Model
{
    protected $fillable = ['key', 'value', 'type', 'label', 'group', 'description'];

    // ── Static helpers ────────────────────────────────────────────────────

    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = static::where('key', $key)->first();
        if (! $setting) return $default;
        return static::cast($setting->value, $setting->type);
    }

    public static function set(string $key, mixed $value): void
    {
        static::where('key', $key)->update(['value' => (string) $value]);
    }

    /** Returns all settings as a flat key→typed-value array. */
    public static function allAsArray(): array
    {
        return static::all()
            ->mapWithKeys(fn ($s) => [$s->key => static::cast($s->value, $s->type)])
            ->toArray();
    }

    /** Returns settings grouped by group name. */
    public static function grouped(): array
    {
        return static::orderBy('group')->orderBy('id')
            ->get()
            ->groupBy('group')
            ->toArray();
    }

    // ── Type casting ──────────────────────────────────────────────────────

    private static function cast(mixed $value, string $type): mixed
    {
        return match ($type) {
            'boolean' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $value,
            'float'   => (float) $value,
            default   => $value,
        };
    }
}
