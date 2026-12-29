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

        // Contact phone settings: editable in admin > Settings.
        // Values stay empty until the owner fills them; the site hides empty numbers.
        $rows = [
            ['key' => 'site_phone_1', 'value_en' => null, 'value_fa' => null],
            ['key' => 'site_phone_1_label', 'value_en' => 'Mobile', 'value_fa' => 'موبایل'],
            ['key' => 'site_phone_2', 'value_en' => null, 'value_fa' => null],
            ['key' => 'site_phone_2_label', 'value_en' => 'Office', 'value_fa' => 'دفتر'],
        ];

        foreach ($rows as $row) {
            if (DB::table('settings')->where('key', $row['key'])->exists()) {
                continue;
            }

            DB::table('settings')->insert($row + [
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
            'site_phone_1', 'site_phone_1_label', 'site_phone_2', 'site_phone_2_label',
        ])->delete();
    }
};
