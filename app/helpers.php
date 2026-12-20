<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    function setting(string $key, ?string $default = null): ?string
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('text')) {
    /**
     * Get a bilingual page text. Checks the settings table first, then
     * falls back to config/content.php defaults.
     */
    function text(string $key, ?string $default = null): ?string
    {
        $locale = app()->getLocale();

        $setting = Setting::where('key', $key)->first();
        if ($setting) {
            $value = $setting->{'value_' . $locale} ?: $setting->value_en;
            if ($value !== null && $value !== '') {
                return $value;
            }
        }

        $content = config('content.' . $key);
        if (is_array($content)) {
            return $content[$locale] ?? $content['en'] ?? $default;
        }

        return $default;
    }
}

if (! function_exists('is_fa')) {
    function is_fa(): bool
    {
        return app()->getLocale() === 'fa';
    }
}

if (! function_exists('text_dir')) {
    function text_dir(): string
    {
        return is_fa() ? 'rtl' : 'ltr';
    }
}
