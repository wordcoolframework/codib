<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('content', []) as $key => $values) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value_en' => $values['en'] ?? null, 'value_fa' => $values['fa'] ?? null]
            );
        }

        // SEO override rows (empty = use the built-in defaults from App\Support\Seo).
        // They are visible and editable in the admin: Settings screen.
        $seoKeys = [
            'seo.home.title', 'seo.home.description',
            'seo.about.title', 'seo.about.description',
            'seo.services.title', 'seo.services.description',
            'seo.solutions.title', 'seo.solutions.description',
            'seo.work.title', 'seo.work.description',
            'seo.start.title', 'seo.start.description',
        ];

        foreach ($seoKeys as $key) {
            Setting::firstOrCreate(['key' => $key], ['value_en' => null, 'value_fa' => null]);
        }
    }
}
