<?php

namespace App\Models\Concerns;

trait HasTranslations
{
    /**
     * Return the value of a bilingual field for the current locale.
     * Fields are stored as {field}_en and {field}_fa.
     */
    public function tr(string $field, ?string $locale = null): ?string
    {
        $locale = $locale ?: app()->getLocale();
        $value = $this->getAttribute($field . '_' . $locale);

        if ($value === null || $value === '') {
            $fallback = config('app.fallback_locale', 'en');
            $value = $this->getAttribute($field . '_' . $fallback);
        }

        return $value;
    }

    /**
     * Return a JSON list field (array of {en, fa} or plain strings) localized.
     */
    public function trList(string $field, ?string $locale = null): array
    {
        $locale = $locale ?: app()->getLocale();
        $items = $this->getAttribute($field);

        if (is_string($items)) {
            $items = json_decode($items, true) ?: [];
        }

        if (! is_array($items)) {
            return [];
        }

        return array_map(function ($item) use ($locale) {
            if (is_array($item)) {
                return $item[$locale] ?? $item['en'] ?? reset($item);
            }
            return $item;
        }, $items);
    }
}
