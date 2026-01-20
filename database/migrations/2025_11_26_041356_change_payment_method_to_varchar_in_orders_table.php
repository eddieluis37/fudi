<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // PEPITA DE ORO  :)
    // Por qué hacemos este cambio?...
    // Flexibilidad: En el futuro podrías agregar:

    // 'crypto' (criptomonedas)
    // 'wallet' (billeteras digitales)
    // 'qr' (pagos QR)
    // Sin tocar la DB cada vez

    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Cambiar de ENUM a VARCHAR
            $table->string('payment_method', 20)->default('cash')->change();
        });
    }


    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Volver a ENUM si se hace rollback
            $table->enum('payment_method', ['cash', 'card', 'transfer', 'mixed'])
                ->default('cash')
                ->change();
        });
    }
};
