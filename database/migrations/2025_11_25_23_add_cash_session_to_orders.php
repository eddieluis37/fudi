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
        Schema::table('orders', function (Blueprint $table) {
            // Relación con sesión de caja
            $table->foreignId('cash_session_id')->nullable()->after('user_id')->constrained()->onDelete('set null');
            
            // Método de pago
            $table->enum('payment_method', ['cash', 'card', 'transfer'])->default('cash')->after('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['cash_session_id']);
            $table->dropColumn(['cash_session_id', 'payment_method']);
        });
    }
};
