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
        Schema::create('cat_reports', function (Blueprint $table) {

            $table->id();

            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->date('report_date');

            $table->enum('session', [
                'morning',
                'afternoon',
                'evening',
            ]);

            $table->string('photo')->nullable();

            $table->boolean('food_status')
                ->default(false);

            $table->boolean('water_status')
                ->default(false);

            $table->string('toilet_status')
                ->nullable();

            $table->string('condition');

            $table->text('note')
                ->nullable();

            $table->timestamps();

            $table->index('order_id');
            $table->index('report_date');
            $table->index('session');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cat_reports');
    }
};