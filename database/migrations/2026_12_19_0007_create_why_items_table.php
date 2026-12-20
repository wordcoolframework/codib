<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('why_items', function (Blueprint $table) {
            $table->id();
            $table->string('title_en');
            $table->string('title_fa');
            $table->text('desc_en')->nullable();
            $table->text('desc_fa')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('why_items');
    }
};