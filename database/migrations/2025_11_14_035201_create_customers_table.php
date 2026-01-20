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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('phone', 10)->nullable(); // validado como 10 dígitos numéricos
            $table->string('street', 100)->nullable();
            $table->string('number', 20)->nullable();
            $table->string('colony', 60)->nullable();
            $table->string('city', 65)->nullable();
            $table->string('state', 70)->nullable();
            $table->string('zipcode', 5)->nullable(); // exactamente 5 dígitos
            $table->string('country', 50)->nullable();
            $table->string('notes', 500)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
