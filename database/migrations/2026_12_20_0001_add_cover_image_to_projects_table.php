<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (! Schema::hasColumn('projects', 'cover_image')) {
                $table->string('cover_image')->nullable()->after('cover');
            }
            if (! Schema::hasColumn('projects', 'cover_alt')) {
                $table->string('cover_alt')->nullable()->after('cover_image');
            }
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'cover_image')) {
                $table->dropColumn('cover_image');
            }
            if (Schema::hasColumn('projects', 'cover_alt')) {
                $table->dropColumn('cover_alt');
            }
        });
    }
};
