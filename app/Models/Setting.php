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

    protected function casts(): array
    {
        return ['value' => 'array'];
    }
}
