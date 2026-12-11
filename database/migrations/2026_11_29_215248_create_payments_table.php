<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')
                ->constrained('reservations')
                ->cascadeOnDelete();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('receipt_number', 30)->unique();
            $table->string('receipt_type', 20)->default('BOLETA'); // BOLETA, FACTURA, RECIBO
            $table->string('payment_method', 30); // efectivo, yape_plin, tarjeta, transferencia
            $table->decimal('amount', 10, 2);
            $table->string('reference', 80)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};