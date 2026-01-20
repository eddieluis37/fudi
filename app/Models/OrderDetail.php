<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * ========================================
 * ORDER DETAIL MODEL
 * ========================================
 * 
 * Representa un detalle/item de una orden
 * 
 * @package App\Models
 * @property int $id
 * @property int $order_id
 * @property int $product_id
 * @property int $quantity
 * @property string|null $changes
 * @property float $price
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class OrderDetail extends Model
{
    use HasFactory;

    // ========================================
    // CONFIGURACIÓN DE TABLA
    // ========================================

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'order_details';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'changes',
        'price'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'order_id' => 'integer',
        'product_id' => 'integer',
        'quantity' => 'integer',
        'price' => 'decimal:2',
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
        'subtotal',
        'formatted_price',
        'has_changes'
    ];

    // ========================================
    // RELACIONES
    // ========================================

    /**
     * Obtiene la orden a la que pertenece este detalle
     *
     * @return BelongsTo
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    /**
     * Obtiene el producto asociado
     *
     * @return BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    // ========================================
    // MUTATORS (Setters Personalizados)
    // ========================================

    /**
     * CRÍTICO: Convierte strings vacíos a NULL para el campo changes
     * Esto resuelve el error de constraint violation
     *
     * @param string|null $value
     * @return void
     */
    public function setChangesAttribute($value): void
    {
        // Si el valor está vacío, guardamos NULL en lugar de string vacío
        $this->attributes['changes'] = empty($value) ? null : $value;
    }

    // ========================================
    // ACCESSORS (Getters Personalizados)
    // ========================================

    /**
     * Obtiene el subtotal del item (precio * cantidad)
     *
     * @return float
     */
    public function getSubtotalAttribute(): float
    {
        return $this->price * $this->quantity;
    }

    /**
     * Obtiene el precio formateado
     *
     * @return string
     */
    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format($this->price, 2);
    }

    /**
     * Obtiene el subtotal formateado
     *
     * @return string
     */
    public function getFormattedSubtotalAttribute(): string
    {
        return '$' . number_format($this->subtotal, 2);
    }

    /**
     * Verifica si el item tiene cambios/modificaciones
     *
     * @return bool
     */
    public function getHasChangesAttribute(): bool
    {
        return !empty($this->changes);
    }

    /**
     * Obtiene los cambios o un mensaje por defecto
     *
     * @return string
     */
    public function getChangesTextAttribute(): string
    {
        return $this->changes ?? 'Sin cambios';
    }

    // ========================================
    // SCOPES (Consultas Reutilizables)
    // ========================================

    /**
     * Scope para items de una orden específica
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $orderId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByOrder($query, int $orderId)
    {
        return $query->where('order_id', $orderId);
    }

    /**
     * Scope para items de un producto específico
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $productId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    /**
     * Scope para items con cambios/modificaciones
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithChanges($query)
    {
        return $query->whereNotNull('changes')
            ->where('changes', '!=', '');
    }

    /**
     * Scope para cargar relaciones comunes
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithRelations($query)
    {
        return $query->with(['product', 'order']);
    }

    // ========================================
    // MÉTODOS AUXILIARES
    // ========================================

    /**
     * Calcula el subtotal
     *
     * @return float
     */
    public function calculateSubtotal(): float
    {
        return $this->price * $this->quantity;
    }

    /**
     * Actualiza la cantidad y recalcula el subtotal
     *
     * @param int $quantity
     * @return bool
     */
    public function updateQuantity(int $quantity): bool
    {
        $this->quantity = $quantity;
        return $this->save();
    }

    /**
     * Agrega o actualiza modificaciones
     *
     * @param string|null $changes
     * @return bool
     */
    public function updateChanges(?string $changes): bool
    {
        $this->changes = $changes;
        return $this->save();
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
        // Antes de crear, asegurarse que changes no sea string vacío
        static::creating(function ($detail) {
            if (empty($detail->changes)) {
                $detail->changes = null;
            }
        });

        // Antes de actualizar, asegurarse que changes no sea string vacío
        static::updating(function ($detail) {
            if (empty($detail->changes)) {
                $detail->changes = null;
            }
        });

        // Después de crear o actualizar, recalcular totales de la orden
        static::saved(function ($detail) {
            if ($detail->order) {
                $detail->order->recalculateTotal();
            }
        });

        // Después de eliminar, recalcular totales de la orden
        static::deleted(function ($detail) {
            if ($detail->order) {
                $detail->order->recalculateTotal();
            }
        });
    }
}
