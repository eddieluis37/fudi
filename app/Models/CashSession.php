<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'opening_amount',
        'opening_notes',
        'closing_cash',
        'closing_card',
        'closing_transfer',
        'closing_total',
        'closing_notes',
        'expected_cash',
        'expected_card',
        'expected_transfer',
        'expected_total',
        'difference_cash',
        'difference_card',
        'difference_transfer',
        'difference_total',
        'status',
        'approved_by',
        'approved_at',
        'approval_notes',
        'opened_at',
        'closed_at',
        'opening_ip',
        'closing_ip',
        'opening_user_agent',
        'closing_user_agent',
    ];

    protected $casts = [
        'opening_amount' => 'decimal:2',
        'closing_cash' => 'decimal:2',
        'closing_card' => 'decimal:2',
        'closing_transfer' => 'decimal:2',
        'closing_total' => 'decimal:2',
        'expected_cash' => 'decimal:2',
        'expected_card' => 'decimal:2',
        'expected_transfer' => 'decimal:2',
        'expected_total' => 'decimal:2',
        'difference_cash' => 'decimal:2',
        'difference_card' => 'decimal:2',
        'difference_transfer' => 'decimal:2',
        'difference_total' => 'decimal:2',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    /**
     * Relación con el usuario que abrió la caja
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación con el usuario que aprobó el cierre
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Relación con las órdenes de esta sesión
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Scope para sesiones abiertas
     */
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    /**
     * Scope para sesiones cerradas
     */
    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    /**
     * Scope para sesiones del usuario actual
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Verifica si la sesión está abierta
     */
    public function isOpen(): bool
    {
        return $this->status === 'open';
    }

    /**
     * Verifica si la sesión está cerrada
     */
    public function isClosed(): bool
    {
        return in_array($this->status, ['closed', 'approved', 'rejected']);
    }

    /**
     * Calcula los totales esperados basados en los pagos de las órdenes
     */
    public function calculateExpectedAmounts(): array
    {
        $orders = $this->orders()
            ->where('status', '!=', 'Cancelled')
            ->with('payments') // Eager load payments
            ->get();

        $expected = [
            'cash' => $this->opening_amount, // Inicia con el monto de apertura
            'card' => 0,
            'transfer' => 0,
        ];

        foreach ($orders as $order) {
            // Sumar los montos de cada método de pago desde order_payments
            foreach ($order->payments as $payment) {
                switch ($payment->payment_method) {
                    case 'cash':
                        $expected['cash'] += $payment->amount; // Solo el monto aplicado (sin excedente)
                        break;
                    case 'card':
                        $expected['card'] += $payment->amount;
                        break;
                    case 'transfer':
                        $expected['transfer'] += $payment->amount;
                        break;
                }
            }
        }

        $expected['total'] = $expected['cash'] + $expected['card'] + $expected['transfer'];

        return $expected;
    }


    /**
     * Calcula las diferencias entre esperado y físico
     */
    public function calculateDifferences(): array
    {
        return [
            'cash' => $this->closing_cash - $this->expected_cash,
            'card' => $this->closing_card - $this->expected_card,
            'transfer' => $this->closing_transfer - $this->expected_transfer,
            'total' => $this->closing_total - $this->expected_total,
        ];
    }

    /**
     * Verifica si hay diferencias
     */
    public function hasDifferences(): bool
    {
        return abs($this->difference_total) > 0.01; // Tolerancia de 1 centavo
    }

    /**
     * Obtiene el color del badge según el status
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'open' => 'green',
            'closed' => 'yellow',
            'approved' => 'blue',
            'rejected' => 'red',
            default => 'gray',
        };
    }

    /**
     * Obtiene el texto del status
     */
    public function getStatusTextAttribute(): string
    {
        return match ($this->status) {
            'open' => 'Abierta',
            'closed' => 'Cerrada',
            'approved' => 'Aprobada',
            'rejected' => 'Rechazada',
            default => 'Desconocido',
        };
    }
}
