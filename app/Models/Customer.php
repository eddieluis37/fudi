<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
    use HasFactory;

    // ========================================
    // CONFIGURACIÓN DEL MODELO
    // ========================================

    /**
     * Tabla asociada al modelo
     */
    protected $table = 'customers';

    /**
     * Campos asignables en masa
     */
    protected $fillable = [
        'name',
        'phone',
        'street',
        'number',
        'colony',
        'city',
        'state',
        'zipcode',
        'country',
        'notes'
    ];

    /**
     * Casting de atributos
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Accessors que se agregan al array/JSON
     */
    protected $appends = [
        'full_address',
        'has_complete_address',
        'formatted_phone',
        'orders_total_amount'
    ];
    
    // ========================================
    // RELACIONES
    // ========================================

    /**
     * Relación: Un cliente tiene muchas órdenes
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
    
    // ========================================
    // ACCESSORS
    // ========================================

    /**
     * Accessor: Dirección completa formateada
     */
    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->street,
            $this->number,
            $this->colony,
            $this->city,
            $this->state,
            $this->zipcode,
            $this->country
        ]);

        return !empty($parts) ? implode(', ', $parts) : 'Sin dirección registrada';
    }

    /**
     * Accessor: Verifica si tiene dirección completa
     */
    public function getHasCompleteAddressAttribute(): bool
    {
        return !empty($this->street)
            && !empty($this->number)
            && !empty($this->colony)
            && !empty($this->city)
            && !empty($this->state)
            && !empty($this->zipcode)
            && !empty($this->country);
    }

    /**
     * Accessor: Cuenta campos vacíos de dirección
     * (Mantiene compatibilidad con código existente)
     */
    public function getCheckAddressAttribute(): int
    {
        $fields = [
            'phone',
            'street',
            'number',
            'colony',
            'city',
            'state',
            'zipcode',
            'country'
        ];

        $emptyCount = 0;
        foreach ($fields as $field) {
            if (empty($this->$field) || trim($this->$field) === '') {
                $emptyCount++;
            }
        }

        return $emptyCount;
    }

    /**
     * Accessor: Teléfono formateado
     */
    public function getFormattedPhoneAttribute(): ?string
    {
        if (empty($this->phone) || strlen($this->phone) !== 10) {
            return $this->phone;
        }

        // Formato: (XXX) XXX-XXXX
        return '(' . substr($this->phone, 0, 3) . ') '
            . substr($this->phone, 3, 3) . '-'
            . substr($this->phone, 6, 4);
    }

    /**
     * Accessor: Total de monto de órdenes del cliente
     */
    public function getOrdersTotalAmountAttribute(): float
    {
        return $this->orders()->sum('total') ?? 0.0;
    }

    /**
     * Accessor: Última orden del cliente
     */
    public function getLastOrderAttribute()
    {
        return $this->orders()->latest()->first();
    }
    
    // ========================================
    // REGLAS DE VALIDACIÓN
    // ========================================

    /**
     * Reglas de validación dinámicas
     * 
     * @param int $id ID del cliente (para validación de unique en updates)
     * @return array
     */
    public static function rules(int $id = 0): array
    {
        return [
            'name' => 'required|string|min:3|max:255|unique:customers,name,' . $id,
            'phone' => 'nullable|string|max:10|regex:/^[0-9]{10}$/',
            'street' => 'nullable|string|max:100',
            'number' => 'nullable|string|max:20',
            'colony' => 'nullable|string|max:60',
            'city' => 'nullable|string|max:65',
            'state' => 'nullable|string|max:70',
            'zipcode' => 'nullable|string|size:5|regex:/^[0-9]{5}$/',
            'country' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:500'
        ];
    }

    /**
     * Mensajes de validación personalizados
     */
    public static array $messages = [
        'name.required' => 'El nombre del cliente es obligatorio',
        'name.min' => 'El nombre debe tener al menos 3 caracteres',
        'name.max' => 'El nombre no puede exceder 255 caracteres',
        'name.unique' => 'Ya existe un cliente con este nombre',
        'phone.max' => 'El teléfono debe tener máximo 10 dígitos',
        'phone.regex' => 'El teléfono debe contener exactamente 10 dígitos numéricos',
        'street.max' => 'La calle no puede exceder 100 caracteres',
        'number.max' => 'El número no puede exceder 20 caracteres',
        'colony.max' => 'La colonia no puede exceder 60 caracteres',
        'city.max' => 'La ciudad no puede exceder 65 caracteres',
        'state.max' => 'El estado no puede exceder 70 caracteres',
        'zipcode.size' => 'El código postal debe tener exactamente 5 dígitos',
        'zipcode.regex' => 'El código postal debe contener solo números',
        'country.max' => 'El país no puede exceder 50 caracteres',
        'notes.max' => 'Las notas no pueden exceder 500 caracteres'
    ];
    
    // ========================================
    // SCOPES
    // ========================================

    /**
     * Scope: Clientes con órdenes
     */
    public function scopeWithOrders($query)
    {
        return $query->has('orders');
    }

    /**
     * Scope: Clientes sin órdenes
     */
    public function scopeWithoutOrders($query)
    {
        return $query->doesntHave('orders');
    }

    /**
     * Scope: Clientes activos (con órdenes recientes)
     */
    public function scopeActive($query, $days = 30)
    {
        return $query->whereHas('orders', function ($q) use ($days) {
            $q->where('created_at', '>=', Carbon::now()->subDays($days));
        });
    }

    /**
     * Scope: Clientes inactivos (sin órdenes recientes)
     */
    public function scopeInactive($query, $days = 90)
    {
        return $query->whereDoesntHave('orders', function ($q) use ($days) {
            $q->where('created_at', '>=', Carbon::now()->subDays($days));
        })->orWhereDoesntHave('orders');
    }

    /**
     * Scope: Clientes nuevos (creados recientemente)
     */
    public function scopeNew($query, $days = 30)
    {
        return $query->where('created_at', '>=', Carbon::now()->subDays($days));
    }

    /**
     * Scope: Buscar por cualquier campo
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', '%' . $search . '%')
                ->orWhere('phone', 'like', '%' . $search . '%')
                ->orWhere('street', 'like', '%' . $search . '%')
                ->orWhere('city', 'like', '%' . $search . '%')
                ->orWhere('state', 'like', '%' . $search . '%')
                ->orWhere('country', 'like', '%' . $search . '%');
        });
    }

    /**
     * Scope: Por ciudad
     */
    public function scopeByCity($query, $city)
    {
        return $query->where('city', $city);
    }

    /**
     * Scope: Por estado
     */
    public function scopeByState($query, $state)
    {
        return $query->where('state', $state);
    }
    
    // ========================================
    // MÉTODOS ESTÁTICOS ÚTILES
    // ========================================

    /**
     * Obtiene clientes VIP (con más órdenes o mayor gasto)
     */
    public static function getVipCustomers(int $limit = 10)
    {
        return self::withCount('orders')
            ->orderBy('orders_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Obtiene estadísticas de clientes por ciudad
     */
    public static function getStatsByCity()
    {
        return self::select('city', DB::raw('count(*) as total'))
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->groupBy('city')
            ->orderBy('total', 'desc')
            ->get();
    }

    /**
     * Obtiene estadísticas de clientes por estado
     */
    public static function getStatsByState()
    {
        return self::select('state', DB::raw('count(*) as total'))
            ->whereNotNull('state')
            ->where('state', '!=', '')
            ->groupBy('state')
            ->orderBy('total', 'desc')
            ->get();
    }
}
