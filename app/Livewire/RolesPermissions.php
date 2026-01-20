<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

/*
//---------------------------------------------------------------
// Recuerda que en livewire 3 definir el layout dentrod el mismo 
    componente es irrelevante la linea donde coloques esta sintaxis
*/

#[Layout('layouts.admin')]


class RolesPermissions extends Component
{
    // ========================================
    // PROPIEDADES PÚBLICAS
    // ========================================

    // Tab activo
    public string $activeTab = 'roles';

    // CRUD Roles
    public bool $showRoleModal = false;
    public ?int $editingRoleId = null;
    public string $roleName = '';
    public string $roleDescription = '';

    // CRUD Permissions
    public bool $showPermissionModal = false;
    public ?int $editingPermissionId = null;
    public string $permissionName = '';
    public string $permissionModule = '';
    public string $permissionLabel = '';

    // Asignar Permisos a Rol
    public bool $showAssignPermissionsModal = false;
    public ?int $assigningRoleId = null;
    public array $selectedPermissions = [];

    // Asignar Roles a Usuario
    public bool $showAssignRolesModal = false;
    public ?int $assigningUserId = null;
    public array $selectedRoles = [];

    // Búsqueda y filtros
    public string $searchRoles = '';
    public string $searchPermissions = '';
    public string $searchUsers = '';
    public string $filterModule = 'all';

    // ========================================
    // LIFECYCLE
    // ========================================

    public function mount(): void
    {
       /*  //Verificar permiso para acceder
        if (!auth()->user()->can('view-roles') && !auth()->user()->can('view-permissions')) {
            abort(403, 'No tienes permiso para acceder a esta sección');
        } */
    }

    // ========================================
    // COMPUTED PROPERTIES
    // ========================================

    #[Computed]
    public function roles()
    {
        $query = Role::query();

        if ($this->searchRoles) {
            $query->where('name', 'like', '%' . $this->searchRoles . '%');
        }

        return $query->withCount('permissions', 'users')->get();
    }

    #[Computed]
    public function permissions()
    {
        return Permission::query()
            ->when($this->searchPermissions, function ($query) {
                $query->where('name', 'like', '%' . $this->searchPermissions . '%');
            })
            ->get()
            ->groupBy(function ($permission) {
                $parts = explode('-', $permission->name);
                array_shift($parts);
                return implode('-', $parts);
            });
    }

    #[Computed]
    public function users()
    {
        return User::query()
            ->with('roles')
            ->when($this->searchUsers, function ($query) {
                $query->where('name', 'like', '%' . $this->searchUsers . '%')
                    ->orWhere('email', 'like', '%' . $this->searchUsers . '%');
            })
            ->get();
    }

    #[Computed]
    public function modules()
    {
        return config('permissions-modules', []);
    }

    // ========================================
    // MÉTODOS DE TAB
    // ========================================

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->resetSearches();
    }

    protected function resetSearches(): void
    {
        $this->searchRoles = '';
        $this->searchPermissions = '';
        $this->searchUsers = '';
        $this->filterModule = 'all';
    }

    // ========================================
    // CRUD ROLES
    // ========================================

    public function openCreateRoleModal(): void
    {
        $this->authorize('create-roles');

        $this->reset(['roleName', 'roleDescription', 'editingRoleId']);
        $this->showRoleModal = true;
    }

    public function openEditRoleModal(int $roleId): void
    {
        $this->authorize('edit-roles');

        $role = Role::findOrFail($roleId);

        $this->editingRoleId = $role->id;
        $this->roleName = $role->name;
        $this->roleDescription = $role->description ?? '';
        $this->showRoleModal = true;
    }

    public function saveRole(): void
    {
        $this->validate([
            'roleName' => 'required|string|max:255|unique:roles,name,' . ($this->editingRoleId ?? 'NULL'),
        ], [
            'roleName.required' => 'El nombre del rol es obligatorio',
            'roleName.unique' => 'Ya existe un rol con este nombre',
        ]);

        DB::beginTransaction();

        try {
            if ($this->editingRoleId) {
                // Editar
                $this->authorize('edit-roles');

                $role = Role::findOrFail($this->editingRoleId);
                $role->update(['name' => $this->roleName]);

                $message = '✅ Rol actualizado exitosamente';
            } else {
                // Crear
                $this->authorize('create-roles');

                Role::create(['name' => $this->roleName, 'guard_name' => 'web']);

                $message = '✅ Rol creado exitosamente';
            }

            DB::commit();

            $this->closeRoleModal();
            $this->dispatch('notify', ['type' => 'success', 'message' => $message]);

            // Limpiar cache
            Cache::forget('spatie.permission.cache');
        } catch (\Exception $e) {
            DB::rollback();
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function deleteRole(int $roleId): void
    {
        $this->authorize('delete-roles');

        try {
            $role = Role::findOrFail($roleId);

            // Verificar que no sea un rol del sistema
            if (in_array($role->name, ['Admin', 'Manager', 'Cashier'])) {
                $this->dispatch('notify', [
                    'type' => 'error',
                    'message' => 'No puedes eliminar roles del sistema'
                ]);
                return;
            }

            // Verificar que no tenga usuarios asignados
            if ($role->users()->count() > 0) {
                $this->dispatch('notify', [
                    'type' => 'error',
                    'message' => 'No puedes eliminar un rol con usuarios asignados'
                ]);
                return;
            }

            $role->delete();

            $this->dispatch('notify', ['type' => 'success', 'message' => '✅ Rol eliminado']);

            Cache::forget('spatie.permission.cache');
        } catch (\Exception $e) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function closeRoleModal(): void
    {
        $this->showRoleModal = false;
        $this->reset(['roleName', 'roleDescription', 'editingRoleId']);
    }

    // ========================================
    // CRUD PERMISSIONS
    // ========================================

    public function openCreatePermissionModal(): void
    {
        $this->authorize('create-permissions');

        $this->reset(['permissionName', 'permissionModule', 'permissionLabel', 'editingPermissionId']);
        $this->showPermissionModal = true;
    }

    public function openEditPermissionModal(int $permissionId): void
    {
        $this->authorize('edit-permissions');

        $permission = Permission::findOrFail($permissionId);

        $this->editingPermissionId = $permission->id;
        $this->permissionName = $permission->name;
        $this->showPermissionModal = true;
    }

    public function savePermission(): void
    {
        $this->validate([
            'permissionName' => 'required|string|max:255|unique:permissions,name,' . ($this->editingPermissionId ?? 'NULL'),
        ], [
            'permissionName.required' => 'El nombre del permiso es obligatorio',
            'permissionName.unique' => 'Ya existe un permiso con este nombre',
        ]);

        DB::beginTransaction();

        try {
            if ($this->editingPermissionId) {
                // Editar
                $this->authorize('edit-permissions');

                $permission = Permission::findOrFail($this->editingPermissionId);
                $permission->update(['name' => $this->permissionName]);

                $message = '✅ Permiso actualizado exitosamente';
            } else {
                // Crear
                $this->authorize('create-permissions');

                Permission::create(['name' => $this->permissionName, 'guard_name' => 'web']);

                $message = '✅ Permiso creado exitosamente';
            }

            DB::commit();

            $this->closePermissionModal();
            $this->dispatch('notify', ['type' => 'success', 'message' => $message]);

            Cache::forget('spatie.permission.cache');
        } catch (\Exception $e) {
            DB::rollback();
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function deletePermission(int $permissionId): void
    {
        $this->authorize('delete-permissions');

        try {
            $permission = Permission::findOrFail($permissionId);
            $permission->delete();

            $this->dispatch('notify', ['type' => 'success', 'message' => '✅ Permiso eliminado']);

            Cache::forget('spatie.permission.cache');
        } catch (\Exception $e) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function closePermissionModal(): void
    {
        $this->showPermissionModal = false;
        $this->reset(['permissionName', 'permissionModule', 'permissionLabel', 'editingPermissionId']);
    }

    // ========================================
    // ASIGNAR PERMISOS A ROL
    // ========================================

    public function openAssignPermissionsModal(int $roleId): void
    {
        $this->authorize('assign-permissions');

        $role = Role::with('permissions')->findOrFail($roleId);

        $this->assigningRoleId = $role->id;
        $this->selectedPermissions = $role->permissions->pluck('name')->toArray();
        $this->showAssignPermissionsModal = true;
    }

    public function togglePermission(string $permission): void
    {
        if (in_array($permission, $this->selectedPermissions)) {
            $this->selectedPermissions = array_diff($this->selectedPermissions, [$permission]);
        } else {
            $this->selectedPermissions[] = $permission;
        }
    }

    public function toggleModulePermissions(string $module): void
    {
        $moduleConfig = $this->modules[$module] ?? null;

        if (!$moduleConfig) return;

        $modulePermissions = array_keys($moduleConfig['permissions']);
        $allSelected = !array_diff($modulePermissions, $this->selectedPermissions);

        if ($allSelected) {
            // Deseleccionar todos del módulo
            $this->selectedPermissions = array_diff($this->selectedPermissions, $modulePermissions);
        } else {
            // Seleccionar todos del módulo
            $this->selectedPermissions = array_unique(array_merge($this->selectedPermissions, $modulePermissions));
        }
    }

    public function toggleAllPermissions(): void
    {
        $allPermissions = Permission::pluck('name')->toArray();

        if (count($this->selectedPermissions) === count($allPermissions)) {
            // Deseleccionar todos
            $this->selectedPermissions = [];
        } else {
            // Seleccionar todos
            $this->selectedPermissions = $allPermissions;
        }
    }

    public function savePermissionsToRole(): void
    {
        $this->authorize('assign-permissions');

        try {
            $role = Role::findOrFail($this->assigningRoleId);
            $role->syncPermissions($this->selectedPermissions);

            $this->closeAssignPermissionsModal();
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => '✅ Permisos asignados exitosamente'
            ]);

            Cache::forget('spatie.permission.cache');
        } catch (\Exception $e) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function closeAssignPermissionsModal(): void
    {
        $this->showAssignPermissionsModal = false;
        $this->reset(['assigningRoleId', 'selectedPermissions']);
    }

    // ========================================
    // ASIGNAR ROLES A USUARIO
    // ========================================

    public function openAssignRolesModal(int $userId): void
    {
        $this->authorize('assign-roles');

        $user = User::with('roles')->findOrFail($userId);

        $this->assigningUserId = $user->id;
        $this->selectedRoles = $user->roles->pluck('name')->toArray();
        $this->showAssignRolesModal = true;
    }

    public function toggleRole(string $role): void
    {
        if (in_array($role, $this->selectedRoles)) {
            $this->selectedRoles = array_diff($this->selectedRoles, [$role]);
        } else {
            $this->selectedRoles[] = $role;
        }
    }

    public function saveRolesToUser(): void
    {
        $this->authorize('assign-roles');

        try {
            $user = User::findOrFail($this->assigningUserId);
            $user->syncRoles($this->selectedRoles);

            $this->closeAssignRolesModal();
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => '✅ Roles asignados exitosamente'
            ]);

            Cache::forget('spatie.permission.cache');
        } catch (\Exception $e) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function closeAssignRolesModal(): void
    {
        $this->showAssignRolesModal = false;
        $this->reset(['assigningUserId', 'selectedRoles']);
    }

    // ========================================
    // HELPERS
    // ========================================

    public function getPermissionIcon(string $permissionName): string
    {
        $action = explode('-', $permissionName)[0];

        return match ($action) {
            'view' => 'eye',
            'create' => 'plus-circle',
            'edit' => 'edit',
            'delete' => 'trash-2',
            'export' => 'download',
            'approve' => 'check-circle',
            'reject' => 'x-circle',
            'assign' => 'user-check',
            'open' => 'unlock',
            'close' => 'lock',
            'cancel' => 'x-octagon',
            'advanced' => 'settings',
            default => 'circle',
        };
    }

    public function isModuleFullySelected(string $module): bool
    {
        $moduleConfig = $this->modules[$module] ?? null;
        if (!$moduleConfig) return false;

        $modulePermissions = array_keys($moduleConfig['permissions']);
        return !array_diff($modulePermissions, $this->selectedPermissions);
    }

    public function render()
    {
        return view('livewire.roles.index');
    }
}
