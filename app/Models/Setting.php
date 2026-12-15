<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function getValue(string $key): mixed
    {
        $setting = static::where('key', $key)->first();

        return $setting?->value;
    }

    public static function getString(string $key, ?string $default = null): ?string
    {
        $value = static::getValue($key);

        if (is_array($value)) {
            $value = $value['value'] ?? null;
        }

        $value = $value !== null ? trim((string) $value) : '';

        return $value !== '' ? $value : $default;
    }

    protected function casts(): array
    {
        return ['value' => 'array'];
    }
}
