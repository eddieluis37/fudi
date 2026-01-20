<?php

namespace App\Models;

use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;


class User extends Authenticatable
{
    use  HasFactory, Notifiable;
    use HasRoles;


    // ========================================
    // CONFIGURACIÓN DE TABLA
    // ========================================

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'profile',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'avatar',
        'is_admin'
    ];

    // ========================================
    // RELACIONES
    // ========================================

    /**
     * Obtiene las imágenes del usuario (avatar) - Relación polimórfica
     *
     * @return MorphMany
     */
    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'model');
    }

    /**
     * Obtiene las órdenes creadas por este usuario
     *
     * @return HasMany
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    // ========================================
    // ACCESSORS (Atributos Computados)
    // ========================================

    /**
     * Obtiene la URL del avatar del usuario
     *
     * @return string
     */
    public function getAvatarAttribute(): string
    {
        $image = $this->images()->latest()->first();

        if ($image && $image->file) {
            return asset('storage/users/' . $image->file);
        }

        // Avatar por defecto si no hay imagen
        return asset('storage/noavatar.png');
    }

    /**
     * Verifica si el usuario es administrador
     *
     * @return bool
     */
    public function getIsAdminAttribute(): bool
    {
        return $this->profile === 'Admin';
    }

    /**
     * Verifica si el usuario es empleado
     *
     * @return bool
     */
    public function getIsEmployeeAttribute(): bool
    {
        return $this->profile === 'Employee';
    }

    /**
     * Obtiene las iniciales del nombre
     *
     * @return string
     */
    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->name);

        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }

        return strtoupper(substr($this->name, 0, 2));
    }

    /**
     * Obtiene el nombre corto (primer nombre)
     *
     * @return string
     */
    public function getShortNameAttribute(): string
    {
        return explode(' ', $this->name)[0];
    }

    // ========================================
    // SCOPES (Consultas Reutilizables)
    // ========================================

    /**
     * Scope para buscar usuarios por nombre o email
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $search
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        });
    }

    /**
     * Scope para usuarios administradores
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAdmins($query)
    {
        return $query->where('profile', 'Admin');
    }

    /**
     * Scope para usuarios empleados
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeEmployees($query)
    {
        return $query->where('profile', 'Employee');
    }

    /**
     * Scope para cargar relaciones comunes
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithRelations($query)
    {
        return $query->with(['images' => function ($query) {
            $query->latest()->limit(1);
        }]);
    }

    // ========================================
    // MÉTODOS AUXILIARES
    // ========================================

    /**
     * Verifica si el usuario es admin(usamos la columna users.profile)
     *
     * @return bool
     */
    public function profileAdmin(): bool
    {
        return $this->profile === 'Admin';
    }

    /**
     * Verifica si el usuario es employee
     *
     * @return bool
     */
    public function isEmployee(): bool
    {
        return $this->profile === 'Employee';
    }

    /**
     * Obtiene el total de ventas realizadas por el usuario
     *
     * @return float
     */
    public function getTotalSales(): float
    {
        return $this->orders()->sum('total');
    }

    /**
     * Obtiene el número de órdenes del usuario
     *
     * @return int
     */
    public function getTotalOrders(): int
    {
        return $this->orders()->count();
    }

    /**
     * Obtiene el ticket promedio del usuario
     *
     * @return float
     */
    public function getAverageTicket(): float
    {
        $count = $this->getTotalOrders();
        return $count > 0 ? $this->getTotalSales() / $count : 0;
    }

    /**
     * Obtiene la última orden del usuario
     *
     * @return Order|null
     */
    public function getLastOrder()
    {
        return $this->orders()->latest()->first();
    }

    /**
     * Establece el avatar del usuario
     *
     * @param string $fileName
     * @return void
     */
    public function setAvatar(string $fileName): void
    {
        // Eliminar avatar anterior si existe
        if ($this->images()->exists()) {
            foreach ($this->images as $image) {
                $image->delete();
            }
        }

        // Crear nuevo avatar
        $this->images()->create([
            'file' => $fileName
        ]);
    }

    /**
     * Elimina el avatar del usuario
     *
     * @return void
     */
    public function removeAvatar(): void
    {
        if ($this->images()->exists()) {
            foreach ($this->images as $image) {
                $image->deleteFile(); // Elimina el archivo físico
                $image->delete(); // Elimina el registro
            }
        }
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
        // Evento al eliminar usuario
        static::deleting(function ($user) {
            // Eliminar avatar al eliminar usuario
            $user->removeAvatar();
        });
    }




    // ========================================
    // MÉTODOS HELPER PARA ROLES
    // ========================================

    /**
     * Verifica si el usuario es Admin
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('Admin');
    }

    /**
     * Verifica si el usuario es Manager
     */
    public function isManager(): bool
    {
        return $this->hasRole('Manager');
    }

    /**
     * Verifica si el usuario es Cashier
     */
    public function isCashier(): bool
    {
        return $this->hasRole('Cashier');
    }

    /**
     * Obtiene el nombre del rol principal
     */
    public function getRoleName(): string
    {
        return $this->roles->first()?->name ?? 'Sin rol';
    }

    /**
     * Obtiene el badge color según el rol
     */
    public function getRoleBadgeColor(): string
    {
        $roleName = $this->getRoleName();

        return match ($roleName) {
            'Admin' => 'indigo',
            'Manager' => 'purple',
            'Cashier' => 'blue',
            default => 'gray',
        };
    }

    /**
     * Obtiene todos los permisos (directos + de roles)
     */
    public function getAllPermissionsNames(): array
    {
        return $this->getAllPermissions()->pluck('name')->toArray();
    }

    /**
     * Verifica si tiene algún permiso de un array
     */
    public function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->can($permission)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Verifica si tiene todos los permisos de un array
     */
    public function hasAllPermissions(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if (!$this->can($permission)) {
                return false;
            }
        }
        return true;
    }
}
