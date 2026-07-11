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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->enum('payment_method', [
                'bank_transfer',
                'e_wallet',
                'qris',
            ]);

            $table->decimal('amount', 12, 2);

            $table->string('payment_proof');

            $table->enum('status', [
                'pending',
                'paid',
                'rejected',
            ])->default('pending');

            $table->text('rejection_reason')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            $table->index('order_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};