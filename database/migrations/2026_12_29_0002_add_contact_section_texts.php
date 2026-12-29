<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        $now = now();
        $keys = [
            'contact.eyebrow', 'contact.title1', 'contact.title2',
            'contact.lead', 'contact.cta_or', 'contact.cta_link',
        ];

        $content = config('content', []);

        foreach ($keys as $key) {
            if (DB::table('settings')->where('key', $key)->exists()) {
                continue;
            }

            // Content keys contain dots, so read the literal array key.
            $row = $content[$key] ?? [];

            DB::table('settings')->insert([
                'key' => $key,
                'value_en' => $row['en'] ?? null,
                'value_fa' => $row['fa'] ?? null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        DB::table('settings')->whereIn('key', [
            'contact.eyebrow', 'contact.title1', 'contact.title2',
            'contact.lead', 'contact.cta_or', 'contact.cta_link',
        ])->delete();
    }
};
