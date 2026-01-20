<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'payment_method',
        'amount',
        'received',
        'change',
        'reference',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'received' => 'decimal:2',
        'change' => 'decimal:2',
    ];

    /**
     * Relación con la orden
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Obtiene el icono según el método de pago
     */
    public function getIconAttribute(): string
    {
        return match ($this->payment_method) {
            'cash' => '💵',
            'card' => '💳',
            'transfer' => '🔄',
            default => '💰',
        };
    }

    /**
     * Obtiene el nombre del método de pago
     */
    public function getMethodNameAttribute(): string
    {
        return match ($this->payment_method) {
            'cash' => 'Efectivo',
            'card' => 'Tarjeta',
            'transfer' => 'Transferencia',
            default => 'Otro',
        };
    }
}
