<?php

use App\Models\Setting;
use App\Models\ThemeSetting;

if (! function_exists('setting')) {
    function setting(string $key, ?string $default = null): ?string
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('theme_setting')) {
    function theme_setting(string $key, ?string $default = null): ?string
    {
        $value = ThemeSetting::where('key', $key)->first();

        if ($value) {
            $locale = app()->getLocale();
            $result = $value->{'value_' . $locale} ?? $value->value_en;

            return $result;
        }

        return $default;
    }
}

if (! function_exists('text')) {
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

        $content = config('content', []);
        $entry = is_array($content) ? ($content[$key] ?? null) : null;
        if (! is_array($entry)) {
            $entry = config('content.' . $key);
        }
        if (is_array($entry)) {
            return $entry[$locale] ?? $entry['en'] ?? $default;
        }

        return $default;
    }
}

if (! function_exists('contact_phones')) {
    function contact_phones(): array
    {
        $digits = [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ];

        $phones = [];

        foreach ([1, 2] as $i) {
            $display = trim((string) setting('site_phone_' . $i, ''));
            if ($display === '') {
                continue;
            }

            $latin = strtr($display, $digits);
            $tel = preg_replace('/[^0-9+]/', '', $latin);
            if ($tel === '' || strlen($tel) < 5) {
                continue;
            }

            $label = trim((string) setting('site_phone_' . $i . '_label', $i === 1 ? 'Mobile' : 'Office'));

            $phones[] = [
                'label' => $label,
                'display' => $display,
                'tel' => $tel,
            ];
        }

        return $phones;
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