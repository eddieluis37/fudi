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
        Schema::create('cash_sessions', function (Blueprint $table) {
            $table->id();

            // Relación con usuario
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Montos de apertura
            $table->decimal('opening_amount', 10, 2)->default(0);
            $table->text('opening_notes')->nullable();

            // Montos de cierre (físico - lo que reporta el cajero)
            $table->decimal('closing_cash', 10, 2)->nullable();
            $table->decimal('closing_card', 10, 2)->nullable();
            $table->decimal('closing_transfer', 10, 2)->nullable();
            $table->decimal('closing_total', 10, 2)->nullable();
            $table->text('closing_notes')->nullable();

            // Montos esperados (calculados por el sistema)
            $table->decimal('expected_cash', 10, 2)->nullable();
            $table->decimal('expected_card', 10, 2)->nullable();
            $table->decimal('expected_transfer', 10, 2)->nullable();
            $table->decimal('expected_total', 10, 2)->nullable();

            // Diferencias
            $table->decimal('difference_cash', 10, 2)->nullable();
            $table->decimal('difference_card', 10, 2)->nullable();
            $table->decimal('difference_transfer', 10, 2)->nullable();
            $table->decimal('difference_total', 10, 2)->nullable();

            // Estado y aprobación
            $table->enum('status', ['open', 'closed', 'approved', 'rejected'])->default('open');
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->text('approval_notes')->nullable();

            // Timestamps
            $table->timestamp('opened_at');
            $table->timestamp('closed_at')->nullable();

            // Auditoría
            $table->string('opening_ip', 45)->nullable();
            $table->string('closing_ip', 45)->nullable();
            $table->text('opening_user_agent')->nullable();
            $table->text('closing_user_agent')->nullable();

            $table->timestamps();

            // Índices
            $table->index('user_id');
            $table->index('status');
            $table->index('opened_at');
            $table->index('closed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_sessions');
    }
};
