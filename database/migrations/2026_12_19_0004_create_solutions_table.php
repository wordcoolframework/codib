<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('solutions', function (Blueprint $table) {
            $table->id();
            $table->string('num', 4)->default('01');
            $table->string('slug')->unique();
            $table->string('title_en');
            $table->string('title_fa');
            $table->string('short_en')->nullable();
            $table->string('short_fa')->nullable();
            $table->text('challenge_en')->nullable();
            $table->text('challenge_fa')->nullable();
            $table->text('desc_en')->nullable();
            $table->text('desc_fa')->nullable();
            $table->json('features')->nullable(); // [{en, fa}]
            $table->longText('visual')->nullable(); // inline SVG
            $table->string('cta_en')->nullable();
            $table->string('cta_fa')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solutions');
    }
};