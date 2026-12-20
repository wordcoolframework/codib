<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value_en', 'value_fa'];

    public static function get(string $key, ?string $default = null): ?string
    {
        $setting = static::where('key', $key)->first();

        if (! $setting) {
            return $default;
        }

        $locale = app()->getLocale();
        $value = $setting->{'value_' . $locale};

        if ($value === null || $value === '') {
            $value = $setting->value_en;
        }

        return $value ?? $default;
    }
}
