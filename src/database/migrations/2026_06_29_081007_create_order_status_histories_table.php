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
        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->enum('status', [
                'pending',
                'confirmed',
                'boarding',
                'completed',
                'cancelled',
            ]);

            $table->text('condition_note')->nullable();

            $table->string('condition_photo')->nullable();

            $table->timestamp('status_at');

            $table->timestamps();

            $table->index('order_id');
            $table->index('created_by');
            $table->index('status');
            $table->index('status_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');
    }
};