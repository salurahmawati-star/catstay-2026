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
        Schema::create('cats', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->string('name', 100);

            $table->string('breed', 100);

            $table->unsignedTinyInteger('age');

            $table->enum('age_type', [
                'month',
                'year',
            ])->default('year');

            $table->enum('gender', [
                'male',
                'female',
            ]);

            $table->decimal('weight', 5, 2);

            $table->text('health_condition')->nullable();

            $table->text('special_note')->nullable();

            $table->string('photo')->nullable();

            $table->timestamps();

            $table->index('user_id');
            $table->index('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cats');
    }
};