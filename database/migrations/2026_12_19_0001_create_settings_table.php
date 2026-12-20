<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value_en')->nullable();
            $table->text('value_fa')->nullable();
            $table->timestamps();
        });

        DB::table('settings')->insert([
            ['key' => 'site_name', 'value_en' => 'CODIB', 'value_fa' => 'CODIB'],
            ['key' => 'site_tagline', 'value_en' => 'Digital Solutions for a Smarter Future', 'value_fa' => 'راهکارهای دیجیتال برای آینده‌ای هوشمندتر'],
            ['key' => 'footer_text', 'value_en' => 'CODIB. All Rights Reserved.', 'value_fa' => 'CODIB. تمامی حقوق محفوظ است'],
            ['key' => 'hero_title', 'value_en' => 'Build Smarter.', 'value_fa' => 'هوشمندانه بسازید.'],
            ['key' => 'hero_subtitle', 'value_en' => 'Grow Further.', 'value_fa' => 'فراتر رشد کنید'],
            ['key' => 'about_title', 'value_en' => 'About CODIB', 'value_fa' => 'درباره CODIB'],
            ['key' => 'mission_title', 'value_en' => "Where we're headed.", 'value_fa' => 'به کجا می‌رویم'],
            ['key' => 'contact_title', 'value_en' => 'Have a Project in Mind?', 'value_fa' => 'پروژه‌ای در ذهن دارید?'],
            ['key' => 'cta_start_project', 'value_en' => 'Start a Project', 'value_fa' => 'ثبت درخواست پروژه'],
            ['key' => 'privacy_policy', 'value_en' => 'Privacy Policy', 'value_fa' => 'حریم خصوصی'],
            ['key' => 'terms_conditions', 'value_en' => 'Terms & Conditions', 'value_fa' => 'قوانین و مقررات'],
            ['key' => 'cookie_policy', 'value_en' => 'Cookie Policy', 'value_fa' => 'سیاست کوکی'],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};