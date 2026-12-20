<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('num', 4)->default('01');
            $table->string('slug')->unique();
            $table->text('icon')->nullable(); // inline SVG
            $table->string('title_en');
            $table->string('title_fa');
            $table->string('short_title_en')->nullable();
            $table->string('short_title_fa')->nullable();
            $table->string('subtitle_en')->nullable();
            $table->string('subtitle_fa')->nullable();
            $table->text('short_en')->nullable();
            $table->text('short_fa')->nullable();
            $table->text('intro_en')->nullable();
            $table->text('intro_fa')->nullable();
            $table->json('features')->nullable();      // [{en, fa}]
            $table->json('deliverables')->nullable();  // [{en, fa}]
            $table->json('tech')->nullable();          // ["Laravel", ...]
            $table->string('cta_en')->nullable();
            $table->string('cta_fa')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};