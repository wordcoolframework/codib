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

if (! function_exists('contact_phones')) {
    /**
     * Phone numbers from settings (site_phone_1 / site_phone_2).
     * Empty or invalid numbers are skipped.
     *
     * @return array<int, array{label:string, display:string, tel:string}>
     */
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
