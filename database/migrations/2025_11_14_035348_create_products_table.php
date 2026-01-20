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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);            // validación: max:100
            $table->string('code', 25)->unique();   // validación: max:25, unique
            $table->decimal('cost', 10, 2);         // casting: decimal:2
            $table->decimal('price', 10, 2);        // casting: decimal:2
            $table->decimal('price2', 10, 2)->default(0.00); // precio de oferta
            $table->integer('stock')->default(0);   // casting: integer
            $table->integer('minstock')->default(0); // casting: integer
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->boolean('changes')->default(false); // asume que 'changes' es un flag (ajusta si es otro tipo)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
