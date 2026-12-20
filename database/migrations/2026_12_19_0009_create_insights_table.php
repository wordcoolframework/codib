<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('insights', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('category_en');
            $table->string('category_fa');
            $table->string('date_en')->nullable();
            $table->string('date_fa')->nullable();
            $table->string('title_en');
            $table->string('title_fa');
            $table->text('excerpt_en')->nullable();
            $table->text('excerpt_fa')->nullable();
            $table->longText('body_en')->nullable();
            $table->longText('body_fa')->nullable();
            $table->longText('cover')->nullable(); // inline SVG
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insights');
    }
};