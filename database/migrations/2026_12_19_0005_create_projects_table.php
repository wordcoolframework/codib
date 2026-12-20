<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title_en');
            $table->string('title_fa');
            $table->string('category')->default('enterprise'); // enterprise, ecommerce, ai, operations
            $table->string('meta_en')->nullable();
            $table->string('meta_fa')->nullable();
            $table->json('tags')->nullable(); // [{en, fa}]
            $table->longText('cover')->nullable(); // inline SVG
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_concept')->default(false);
            $table->text('summary_en')->nullable();
            $table->text('summary_fa')->nullable();
            $table->json('case_study')->nullable(); // structured case study sections
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};