<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Order extends Model
{
    use HasFactory;

    // Constantes para métodos de pago
    public const PAYMENT_METHOD_CASH = 'cash';
    public const PAYMENT_METHOD_CARD = 'card';
    public const PAYMENT_METHOD_TRANSFER = 'transfer';
    public const PAYMENT_METHOD_MIXED = 'mixed';

    public const PAYMENT_METHODS = [
        self::PAYMENT_METHOD_CASH,
        self::PAYMENT_METHOD_CARD,
        self::PAYMENT_METHOD_TRANSFER,
        self::PAYMENT_METHOD_MIXED,
    ];



    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'orders';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'total',
        'shipping',
        'items',
        'discount',
        'type',
        'status',
        'user_id',
        'customer_id',
        'notes',
        'delivery_date',
        'cash_session_id',
        'payment_method'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'total' => 'decimal:2',
        'shipping' => 'decimal:2',
        'discount' => 'decimal:2',
        'items' => 'integer',
        'user_id' => 'integer',
        'customer_id' => 'integer',
        'delivery_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'formatted_total',
        'formatted_date',
        'status_badge_color'
    ];

    // ========================================
    // RELACIONES
    // ========================================

    /**
     * Obtiene los detalles de la orden
     *
     * @return HasMany
     */
    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class, 'order_id');
    }

    /**
     * Obtiene el usuario que creó la orden
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Obtiene el cliente asociado a la orden
     *
     * @return BelongsTo
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }



    /**
     * Relación con los pagos de esta orden
     */
    public function payments(): HasMany
    {
        return $this->hasMany(OrderPayment::class);
    }

    /**
     * Obtiene el total pagado en efectivo
     */
    public function getCashPaidAttribute(): float
    {
        return $this->payments()
            ->where('payment_method', 'cash')
            ->sum('amount');
    }

    /**
     * Obtiene el total pagado con tarjeta
     */
    public function getCardPaidAttribute(): float
    {
        return $this->payments()
            ->where('payment_method', 'card')
            ->sum('amount');
    }

    /**
     * Obtiene el total pagado por transferencia
     */
    public function getTransferPaidAttribute(): float
    {
        return $this->payments()
            ->where('payment_method', 'transfer')
            ->sum('amount');
    }

    /**
     * Obtiene el cambio total (solo efectivo)
     */
    public function getTotalChangeAttribute(): float
    {
        return $this->payments()
            ->where('payment_method', 'cash')
            ->sum('change');
    }

    /**
     * Verifica si la orden tiene múltiples métodos de pago
     */
    public function hasMultiplePaymentMethods(): bool
    {
        return $this->payments()->count() > 1;
    }




    // ========================================
    // ACCESSORS (Atributos Computados)
    // ========================================

    /**
     * Obtiene el total formateado con símbolo de moneda
     *
     * @return string
     */
    public function getFormattedTotalAttribute(): string
    {
        return '$' . number_format($this->total, 2);
    }

    /**
     * Obtiene la fecha formateada
     *
     * @return string
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->created_at?->format('d/m/Y H:i') ?? '';
    }

    /**
     * Obtiene el color del badge según el estado
     *
     * @return string
     */
    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            'Delivered' => 'green',
            'Pending' => 'yellow',
            default => 'gray'
        };
    }

    /**
     * Obtiene el subtotal (total - envío)
     *
     * @return float
     */
    public function getSubtotalAttribute(): float
    {
        return $this->total - $this->shipping;
    }

    /**
     * Obtiene el total con descuento aplicado
     *
     * @return float
     */
    public function getTotalWithDiscountAttribute(): float
    {
        return $this->total - $this->discount;
    }

    // ========================================
    // SCOPES (Consultas Reutilizables)
    // ========================================

    /**
     * Scope para órdenes pendientes
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePending($query)
    {
        return $query->where('status', 'Pending');
    }

    /**
     * Scope para órdenes entregadas
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDelivered($query)
    {
        return $query->where('status', 'Delivered');
    }

    /**
     * Scope para órdenes del día
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    /**
     * Scope para órdenes del mes actual
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);
    }

    /**
     * Scope para órdenes de un usuario específico
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $userId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope para órdenes de un cliente específico
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $customerId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByCustomer($query, int $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    /**
     * Scope para cargar relaciones comunes
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithRelations($query)
    {
        return $query->with(['details.product', 'user', 'customer']);
    }

    // ========================================
    // MÉTODOS AUXILIARES
    // ========================================

    /**
     * Verifica si la orden está pendiente
     *
     * @return bool
     */
    public function isPending(): bool
    {
        return $this->status === 'Pending';
    }

    /**
     * Verifica si la orden está entregada
     *
     * @return bool
     */
    public function isDelivered(): bool
    {
        return $this->status === 'Delivered';
    }

    /**
     * Marca la orden como entregada
     *
     * @return bool
     */
    public function markAsDelivered(): bool
    {
        $this->status = 'Delivered';
        $this->delivery_date = now();
        return $this->save();
    }

    /**
     * Calcula el total de la orden basado en sus detalles
     *
     * @return float
     */
    public function calculateTotal(): float
    {
        return $this->details->sum(function ($detail) {
            return $detail->price * $detail->quantity;
        });
    }

    /**
     * Recalcula y actualiza el total de la orden
     *
     * @return bool
     */
    public function recalculateTotal(): bool
    {
        $this->total = $this->calculateTotal() + $this->shipping - $this->discount;
        $this->items = $this->details->sum('quantity');
        return $this->save();
    }


    /**
     * ESTOS MÉTODOS SON MUY ÚTILES PARA REPORTES Y AYUDA VISUAL
     * Verifica si el pago es solo en efectivo
     */
    public function isCashPayment(): bool
    {
        return $this->payment_method === self::PAYMENT_METHOD_CASH;
    }

    /**
     * Verifica si el pago es solo con tarjeta
     */
    public function isCardPayment(): bool
    {
        return $this->payment_method === self::PAYMENT_METHOD_CARD;
    }

    /**
     * Verifica si el pago es solo por transferencia
     */
    public function isTransferPayment(): bool
    {
        return $this->payment_method === self::PAYMENT_METHOD_TRANSFER;
    }

    /**
     * Verifica si el pago usa múltiples métodos
     */
    public function isMixedPayment(): bool
    {
        return $this->payment_method === self::PAYMENT_METHOD_MIXED;
    }

    /**
     * Obtiene el icono del método de pago
     */
    public function getPaymentMethodIconAttribute(): string
    {
        return match ($this->payment_method) {
            self::PAYMENT_METHOD_CASH => '💵',
            self::PAYMENT_METHOD_CARD => '💳',
            self::PAYMENT_METHOD_TRANSFER => '🔄',
            self::PAYMENT_METHOD_MIXED => '🎯',
            default => '💰',
        };
    }

    /**
     * Obtiene el nombre legible del método de pago
     */
    public function getPaymentMethodNameAttribute(): string
    {
        return match ($this->payment_method) {
            self::PAYMENT_METHOD_CASH => 'Efectivo',
            self::PAYMENT_METHOD_CARD => 'Tarjeta',
            self::PAYMENT_METHOD_TRANSFER => 'Transferencia',
            self::PAYMENT_METHOD_MIXED => 'Pago Mixto',
            default => 'Desconocido',
        };
    }


    // ========================================
    // EVENTOS DEL MODELO
    // ========================================

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted(): void
    {
        // Evento al crear una orden
        static::creating(function ($order) {
            // Puedes agregar lógica aquí si es necesario
        });

        // Evento al actualizar una orden
        static::updating(function ($order) {
            // Puedes agregar lógica aquí si es necesario
        });
    }
}
