<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('order_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->enum('payment_method', ['cash', 'card', 'transfer']);
            $table->decimal('amount', 10, 2);
            $table->decimal('received', 10, 2)->nullable(); // Solo para efectivo (puede ser mayor para dar cambio)
            $table->decimal('change', 10, 2)->default(0); // Solo para efectivo
            $table->string('reference')->nullable(); // Referencia de tarjeta o transferencia
            $table->text('notes')->nullable();
            $table->timestamps();

            // Índices
            $table->index('order_id');
            $table->index('payment_method');
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('order_payments');
    }
};
