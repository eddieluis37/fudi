<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    // ========================================
    // CONFIGURACIÓN DEL MODELO
    // ========================================

    /**
     * Tabla asociada al modelo
     */
    protected $table = 'products';

    /**
     * Campos asignables en masa
     */
    protected $fillable = [
        'name',
        'code',
        'cost',
        'price',
        'price2',
        'stock',
        'minstock',
        'category_id',
        'changes'
    ];

    /**
     * Casting de atributos
     */
    protected $casts = [
        'cost' => 'decimal:2',
        'price' => 'decimal:2',
        'price2' => 'decimal:2',
        'stock' => 'integer',
        'minstock' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Campos ocultos en serialización
     */
    protected $hidden = [
        'updated_at',
        'created_at'
    ];

    /**
     * Accessors que se agregan al array/JSON
     */
    protected $appends = [
        'img',
        'discount',
        'discount_percentage',
        'is_low_stock',
        'is_out_of_stock',
        'stock_status',
        'profit_margin',
        'has_offer'
    ];
    
    // ========================================
    // RELACIONES
    // ========================================

    /**
     * Relación: Un producto pertenece a una categoría
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relación: Un producto tiene muchas ventas (order details)
     */
    public function sales(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    /**
     * Relación polimórfica: Un producto tiene muchas imágenes
     */
    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'model');
    }

    /**
     * Relación polimórfica: Imagen más reciente del producto
     */
    public function latestImage(): MorphOne
    {
        return $this->morphOne(Image::class, 'model')->latestOfMany();
    }
    
    // ========================================
    // ACCESSORS
    // ========================================

    /**
     * Accessor: URL de la imagen principal del producto
     */
    public function getImgAttribute(): string
    {
        $latestImage = $this->images->last();

        if ($latestImage && $latestImage->file) {
            $imagePath = 'storage/products/' . $latestImage->file;

            if (file_exists(public_path($imagePath))) {
                return asset($imagePath);
            }
        }

        // Imagen por defecto si no tiene
        return asset('storage/noimg.jpg');
    }

    /**
     * Accessor: Descuento en valor monetario
     */
    public function getDiscountAttribute(): float
    {
        if ($this->price2 >= $this->price) {
            return 0;
        }

        return $this->price - $this->price2;
    }

    /**
     * Accessor: Descuento en porcentaje
     */
    public function getDiscountPercentageAttribute(): int
    {
        if ($this->price <= 0 || $this->price2 >= $this->price) {
            return 0;
        }

        return round((($this->price - $this->price2) / $this->price) * 100);
    }

    /**
     * Accessor: Verifica si el stock está bajo
     */
    public function getIsLowStockAttribute(): bool
    {
        return $this->stock > 0 && $this->stock <= $this->minstock;
    }

    /**
     * Accessor: Verifica si está agotado
     */
    public function getIsOutOfStockAttribute(): bool
    {
        return $this->stock === 0;
    }

    /**
     * Accessor: Estado del stock (texto)
     */
    public function getStockStatusAttribute(): string
    {
        if ($this->stock === 0) {
            return 'Agotado';
        }

        if ($this->stock <= $this->minstock) {
            return 'Stock Bajo';
        }

        return 'Disponible';
    }

    /**
     * Accessor: Margen de ganancia en porcentaje
     */
    public function getProfitMarginAttribute(): float
    {
        if ($this->cost <= 0) {
            return 0;
        }

        return round((($this->price - $this->cost) / $this->cost) * 100, 2);
    }

    /**
     * Accessor: Verifica si tiene precio de oferta
     */
    public function getHasOfferAttribute(): bool
    {
        return $this->price2 > 0 && $this->price2 < $this->price;
    }

    /**
     * Accessor: Valor total del inventario (stock * costo)
     */
    public function getInventoryValueAttribute(): float
    {
        return $this->stock * $this->cost;
    }

    /**
     * Accessor: Galería de imágenes como array de URLs
     */
    public function getGalleryAttribute(): array
    {
        return $this->images->map(function ($image) {
            return asset('storage/products/' . $image->file);
        })->toArray();
    }
    
    // ========================================
    // REGLAS DE VALIDACIÓN
    // ========================================

    /**
     * Reglas de validación dinámicas
     * 
     * @param int $id ID del producto (para validación de unique en updates)
     * @return array
     */
    public static function rules(int $id = 0): array
    {
        return [
            'name' => 'required|string|min:3|max:100|unique:products,name,' . $id,
            'code' => 'required|string|max:25|unique:products,code,' . $id,
            'category' => 'required|not_in:elegir',
            'cost' => 'required|numeric|min:0.01',
            'price' => 'required|numeric|min:0.01|gt:cost',
            'price2' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'minstock' => 'required|integer|min:0'
        ];
    }

    /**
     * Mensajes de validación personalizados
     */
    public static array $messages = [
        'name.required' => 'El nombre del producto es obligatorio',
        'name.min' => 'El nombre debe tener al menos 3 caracteres',
        'name.max' => 'El nombre no puede exceder 100 caracteres',
        'name.unique' => 'Ya existe un producto con este nombre',
        'code.required' => 'El código es obligatorio',
        'code.max' => 'El código no puede exceder 25 caracteres',
        'code.unique' => 'Ya existe un producto con este código',
        'category.required' => 'La categoría es obligatoria',
        'category.not_in' => 'Selecciona una categoría válida',
        'cost.required' => 'El costo es obligatorio',
        'cost.min' => 'El costo debe ser mayor a 0',
        'price.required' => 'El precio es obligatorio',
        'price.min' => 'El precio debe ser mayor a 0',
        'price.gt' => 'El precio debe ser mayor al costo',
        'price2.required' => 'El precio de oferta es obligatorio',
        'stock.required' => 'El stock es obligatorio',
        'minstock.required' => 'El stock mínimo es obligatorio'
    ];
    
    // ========================================
    // SCOPES
    // ========================================

    /**
     * Scope: Productos con stock bajo
     */
    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock', '<=', 'minstock')->where('stock', '>', 0);
    }

    /**
     * Scope: Productos agotados
     */
    public function scopeOutOfStock($query)
    {
        return $query->where('stock', 0);
    }

    /**
     * Scope: Productos disponibles
     */
    public function scopeAvailable($query)
    {
        return $query->where('stock', '>', 0);
    }

    /**
     * Scope: Productos con oferta
     */
    public function scopeWithOffer($query)
    {
        return $query->whereColumn('price2', '<', 'price')->where('price2', '>', 0);
    }

    /**
     * Scope: Por categoría
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope: Buscar por nombre o código
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
                ->orWhere('code', 'like', '%' . $search . '%');
        });
    }

    /**
     * Scope: Rango de precios
     */
    public function scopePriceRange($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    /**
     * Scope: Productos más vendidos
     */
    public function scopeBestSellers($query, $limit = 10)
    {
        return $query->withCount('sales')
            ->orderBy('sales_count', 'desc')
            ->limit($limit);
    }

    /**
     * Scope: Productos recientes
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
    
    // ========================================
    // MÉTODOS ESTÁTICOS ÚTILES
    // ========================================

    /**
     * Obtiene el valor total del inventario
     */
    public static function getTotalInventoryValue(): float
    {
        return self::query()
            ->selectRaw('SUM(stock * cost) as total')
            ->value('total') ?? 0.0;
    }

    /**
     * Obtiene el producto más vendido
     */
    public static function getBestSeller()
    {
        $bestSellerId = DB::table('order_details')
            ->select('product_id', DB::raw('SUM(quantity) as total'))
            ->groupBy('product_id')
            ->orderBy('total', 'desc')
            ->value('product_id');

        return $bestSellerId ? self::find($bestSellerId) : null;
    }

    /**
     * Obtiene productos con stock crítico
     */
    public static function getCriticalStock($limit = 20)
    {
        return self::lowStock()
            ->with('category')
            ->orderBy('stock', 'asc')
            ->limit($limit)
            ->get();
    }

    /**
     * Obtiene estadísticas de productos por categoría
     */
    public static function getStatsByCategory()
    {
        return self::select('category_id', DB::raw('count(*) as total'))
            ->groupBy('category_id')
            ->with('category')
            ->get()
            ->map(function ($item) {
                return [
                    'category' => $item->category->name,
                    'total' => $item->total
                ];
            });
    }

    /**
     * Reduce el stock del producto (usado en ventas)
     */
    public function reduceStock(int $quantity): bool
    {
        if ($this->stock < $quantity) {
            return false;
        }

        $this->stock -= $quantity;
        return $this->save();
    }

    /**
     * Incrementa el stock del producto (usado en devoluciones/compras)
     */
    public function increaseStock(int $quantity): bool
    {
        $this->stock += $quantity;
        return $this->save();
    }
}
