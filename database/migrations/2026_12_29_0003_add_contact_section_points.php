<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected array $keys = [
        'contact.points_label', 'contact.point1', 'contact.point2', 'contact.point3',
    ];

    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        $now = now();

        $content = config('content', []);

        foreach ($this->keys as $key) {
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

        DB::table('settings')->whereIn('key', $this->keys)->delete();
    }
};
