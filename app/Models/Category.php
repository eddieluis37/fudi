<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    // ========================================
    // CONFIGURACIÓN DEL MODELO
    // ========================================

    /**
     * Tabla asociada al modelo
     */
    protected $table = 'categories';

    /**
     * Campos asignables en masa
     */
    protected $fillable = [
        'name',
        'order'
    ];

    /**
     * Casting de atributos
     */
    protected $casts = [
        'order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ========================================
    // RELACIONES
    // ========================================

    /**
     * Relación polimórfica: Una categoría tiene una imagen
     */
    public function image(): MorphOne
    {
        return $this->morphOne(Image::class, 'model');
    }

    /**
     * Relación polimórfica con imágenes (PLURAL)
     */
    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'model');
    }


    /**
     * Relación: Una categoría tiene muchos productos
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // ========================================
    // ACCESSORS
    // ========================================

    /**
     * Accessor: Obtiene la URL de la imagen de la categoría
     * Si no existe, retorna una imagen placeholder
     */
    // public function getImgAttribute(): string
    // {
    //     if ($this->image && $this->image->file) {
    //         $imagePath = 'storage/categories/' . $this->image->file;

    //         // Verificar si el archivo existe
    //         if (file_exists(public_path($imagePath))) {
    //             return asset($imagePath);
    //         }
    //     }

    //     // Retornar imagen placeholder si no existe
    //     return asset('images/placeholder-category.png');
    // }
    // public function getImgAttribute(): string
    // {
    //     // Obtener la primera imagen de la colección
    //     $firstImage = $this->images->first();

    //     if ($firstImage && $firstImage->file) {
    //         $imagePath = 'storage/categories/' . $firstImage->file;

    //         // Verificar existencia (mejorado)
    //         if (file_exists(public_path($imagePath))) {
    //             return asset($imagePath);
    //         }
    //     }

    //     return asset('images/placeholder-category.png');
    // }

    public function getImgAttribute(): string
    {
        $image = $this->images()->latest()->first(); //  Usa images()

        if ($image && $image->file) {
            return asset('storage/categories/' . $image->file);
        }

        return asset('storage/noimage.jpg');
    }



    /**
     * Accessor: Obtiene la URL del thumbnail (si existe)
     */
    public function getThumbAttribute(): string
    {
        if ($this->image && $this->image->file) {
            $thumbPath = 'storage/categories/thumb_' . $this->image->file;

            if (file_exists(public_path($thumbPath))) {
                return asset($thumbPath);
            }
        }

        return $this->img; // Retorna imagen original si no hay thumbnail
    }

    // ========================================
    // REGLAS DE VALIDACIÓN
    // ========================================

    /**
     * Reglas de validación dinámicas
     * 
     * @param int $id ID de la categoría (para validación de unique en updates)
     * @return array
     */
    public static function rules(int $id = 0): array
    {
        return [
            'name' => 'required|min:3|max:50|unique:categories,name,' . $id,
        ];
    }

    /**
     * Mensajes de validación personalizados
     */
    public static array $messages = [
        'name.required' => 'El nombre de la categoría es obligatorio',
        'name.min' => 'El nombre debe tener al menos 3 caracteres',
        'name.max' => 'El nombre no puede exceder los 50 caracteres',
        'name.unique' => 'Esta categoría ya existe en el sistema',
    ];

    // ========================================
    // SCOPES
    // ========================================

    /**
     * Scope: Ordenar por campo 'order'
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc')->orderBy('name', 'asc');
    }

    /**
     * Scope: Categorías con productos
     */
    public function scopeWithProducts($query)
    {
        return $query->has('products');
    }

    /**
     * Scope: Categorías sin productos
     */
    public function scopeWithoutProducts($query)
    {
        return $query->doesntHave('products');
    }

    // ========================================
    // MÉTODOS ESTÁTICOS ÚTILES
    // ========================================

    /**
     * Obtiene el siguiente número de orden disponible
     */
    public static function getNextOrder(): int
    {
        return (self::max('order') ?? 0) + 1;
    }

    /**
     * Reordena todas las categorías secuencialmente
     */
    public static function reorderAll(): void
    {
        $categories = self::ordered()->get();

        foreach ($categories as $index => $category) {
            $category->update(['order' => $index + 1]);
        }
    }
}
