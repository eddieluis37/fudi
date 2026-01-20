<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

/**
 * ========================================
 * IMAGE MODEL
 * ========================================
 * 
 * Representa una imagen asociada a un modelo (polimórfica)
 * 
 * @package App\Models
 */
class Image extends Model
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
    protected $table = 'images';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'model_id',
        'model_type',
        'file'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'model_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'url',
        'full_path'
    ];

    // ========================================
    // RELACIONES
    // ========================================

    /**
     * Obtiene el modelo padre (polimórfica)
     *
     * @return MorphTo
     */
    public function model(): MorphTo
    {
        return $this->morphTo();
    }

    // ========================================
    // ACCESSORS
    // ========================================

    /**
     * Obtiene la URL completa de la imagen
     *
     * @return string
     */
    public function getUrlAttribute(): string
    {
        if (!$this->file) {
            return asset('images/no-image.png');
        }

        // Determinar la carpeta según el tipo de modelo
        $folder = match ($this->model_type) {
            'App\\Models\\Product' => 'products',
            'App\\Models\\Category' => 'categories',
            'App\\Models\\User' => 'users',
            default => 'images'
        };

        return asset("storage/{$folder}/{$this->file}");
    }

    /**
     * Obtiene el path completo en el storage
     *
     * @return string
     */
    public function getFullPathAttribute(): string
    {
        if (!$this->file) {
            return '';
        }

        $folder = match ($this->model_type) {
            'App\\Models\\Product' => 'products',
            'App\\Models\\Category' => 'categories',
            default => 'images'
        };

        return storage_path("app/public/{$folder}/{$this->file}");
    }

    // ========================================
    // SCOPES
    // ========================================

    /**
     * Scope para imágenes de un tipo de modelo específico
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $modelType
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForModel($query, string $modelType)
    {
        return $query->where('model_type', $modelType);
    }

    /**
     * Scope para imágenes de productos
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeProducts($query)
    {
        return $query->where('model_type', 'App\\Models\\Product');
    }

    /**
     * Scope para imágenes de categorías
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCategories($query)
    {
        return $query->where('model_type', 'App\\Models\\Category');
    }

    // ========================================
    // MÉTODOS AUXILIARES
    // ========================================

    /**
     * Verifica si el archivo existe en el storage
     *
     * @return bool
     */
    public function fileExists(): bool
    {
        if (!$this->file) {
            return false;
        }

        $folder = match ($this->model_type) {
            'App\\Models\\Product' => 'products',
            'App\\Models\\Category' => 'categories',
            default => 'images'
        };

        return Storage::disk('public')->exists("{$folder}/{$this->file}");
    }

    /**
     * Elimina el archivo físico del storage
     *
     * @return bool
     */
    public function deleteFile(): bool
    {
        if (!$this->file) {
            return false;
        }

        $folder = match ($this->model_type) {
            'App\\Models\\Product' => 'products',
            'App\\Models\\Category' => 'categories',
            default => 'images'
        };

        if (Storage::disk('public')->exists("{$folder}/{$this->file}")) {
            return Storage::disk('public')->delete("{$folder}/{$this->file}");
        }

        return false;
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
        // Al eliminar el modelo, también elimina el archivo físico
        static::deleting(function ($image) {
            $image->deleteFile();
        });
    }
}
