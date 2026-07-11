<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();

            $table->string('site_name', 100);

            $table->string('logo')->nullable();

            $table->string('hero_title')->nullable();

            $table->text('hero_subtitle')->nullable();

            $table->string('hero_image')->nullable();

            $table->string('phone', 20);

            $table->string('email');

            $table->text('address');

            $table->string('operational_hours');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('website_settings');
    }
};