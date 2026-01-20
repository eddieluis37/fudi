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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->decimal('total', 12, 2)->default(0.00);
            $table->decimal('shipping', 10, 2)->default(0.00);
            $table->integer('items')->default(0); // total de artículos en la orden
            $table->decimal('discount', 10, 2)->default(0.00);
            $table->string('type', 20)->default('delivery'); // ej: 'delivery', 'pickup', 'online'
            $table->string('status', 20)->default('pending'); // ej: 'pending', 'paid', 'shipped', 'completed', 'canceled'
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('customer_id')->constrained('customers');
            $table->text('notes')->nullable();
            $table->date('delivery_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
