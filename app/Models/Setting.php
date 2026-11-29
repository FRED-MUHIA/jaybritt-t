<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'type'];

    public static function get(string $key, ?string $default = null): ?string
    {
        return cache()->rememberForever("setting.$key", fn () => static::where('key', $key)->value('value') ?? $default);
    }

    public static function put(string $key, ?string $value, string $type = 'text'): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value, 'type' => $type]);
        cache()->forget("setting.$key");
    }
}
