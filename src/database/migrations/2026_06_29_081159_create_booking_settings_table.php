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
        Schema::create('booking_settings', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('daily_capacity')->default(20);

            $table->time('booking_deadline')->default('17:00:00');

            $table->boolean('close_saturday')->default(false);

            $table->boolean('close_sunday')->default(false);

            $table->boolean('close_public_holiday')->default(false);

            $table->unsignedTinyInteger('minimum_day')->default(1);

            $table->unsignedTinyInteger('maximum_day')->default(30);

            $table->decimal('additional_fee', 12, 2)->default(0);

            $table->text('booking_note')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_settings');
    }
};