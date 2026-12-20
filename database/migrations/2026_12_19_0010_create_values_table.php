<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('values', function (Blueprint $table) {
            $table->id();
            $table->string('num', 4)->default('01');
            $table->string('title_en');
            $table->string('title_fa');
            $table->string('subtitle_en')->nullable();
            $table->string('subtitle_fa')->nullable();
            $table->text('desc_en')->nullable();
            $table->text('desc_fa')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('values');
    }
};