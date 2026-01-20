<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;

class RolesPermissionsSeeder extends Seeder
{
    /**
     * Estructura de permisos agrupados por módulo
     */
    protected array $permissionsByModule = [
        'products' => [
            'label' => 'Productos',
            'icon' => 'package',
            'permissions' => [
                'view-products' => 'Ver productos',
                'create-products' => 'Crear productos',
                'edit-products' => 'Editar productos',
                'delete-products' => 'Eliminar productos',
                'export-products' => 'Exportar productos',
            ],
        ],
        'sales' => [
            'label' => 'Ventas',
            'icon' => 'shopping-cart',
            'permissions' => [
                'view-sales' => 'Ver ventas',
                'create-sales' => 'Crear ventas',
                'cancel-sales' => 'Cancelar ventas',
                'export-sales' => 'Exportar ventas',
            ],
        ],
        'cash-sessions' => [
            'label' => 'Sesiones de Caja',
            'icon' => 'wallet',
            'permissions' => [
                'view-cash-sessions' => 'Ver sesiones',
                'open-cash-session' => 'Abrir caja',
                'close-cash-session' => 'Cerrar caja',
                'approve-cash-session' => 'Aprobar cierre',
                'reject-cash-session' => 'Rechazar cierre',
            ],
        ],
        'customers' => [
            'label' => 'Clientes',
            'icon' => 'users',
            'permissions' => [
                'view-customers' => 'Ver clientes',
                'create-customers' => 'Crear clientes',
                'edit-customers' => 'Editar clientes',
                'delete-customers' => 'Eliminar clientes',
            ],
        ],
        'users' => [
            'label' => 'Usuarios',
            'icon' => 'user',
            'permissions' => [
                'view-users' => 'Ver usuarios',
                'create-users' => 'Crear usuarios',
                'edit-users' => 'Editar usuarios',
                'delete-users' => 'Eliminar usuarios',
                'assign-roles' => 'Asignar roles',
            ],
        ],
        'roles-permissions' => [
            'label' => 'Roles y Permisos',
            'icon' => 'shield',
            'permissions' => [
                'view-roles' => 'Ver roles',
                'create-roles' => 'Crear roles',
                'edit-roles' => 'Editar roles',
                'delete-roles' => 'Eliminar roles',
                'view-permissions' => 'Ver permisos',
                'create-permissions' => 'Crear permisos',
                'edit-permissions' => 'Editar permisos',
                'delete-permissions' => 'Eliminar permisos',
                'assign-permissions' => 'Asignar permisos',
            ],
        ],
        'reports' => [
            'label' => 'Reportes',
            'icon' => 'bar-chart-2',
            'permissions' => [
                'view-reports' => 'Ver reportes',
                'export-reports' => 'Exportar reportes',
                'advanced-reports' => 'Reportes avanzados',
            ],
        ],
        'settings' => [
            'label' => 'Configuración',
            'icon' => 'settings',
            'permissions' => [
                'view-settings' => 'Ver configuración',
                'edit-settings' => 'Editar configuración',
            ],
        ],
    ];

    /**
     * Definición de roles con sus permisos
     */
    protected array $roles = [
        'Admin' => [
            'description' => 'Administrador con acceso total al sistema',
            'permissions' => 'all', // Todos los permisos
        ],
        'Manager' => [
            'description' => 'Gerente con permisos de gestión',
            'permissions' => [
                // Productos
                'view-products',
                'create-products',
                'edit-products',
                'export-products',
                // Ventas
                'view-sales',
                'create-sales',
                'cancel-sales',
                'export-sales',
                // Cash Sessions
                'view-cash-sessions',
                'open-cash-session',
                'close-cash-session',
                'approve-cash-session',
                'reject-cash-session',
                // Clientes
                'view-customers',
                'create-customers',
                'edit-customers',
                // Reportes
                'view-reports',
                'export-reports',
                'advanced-reports',
                // Configuración
                'view-settings',
            ],
        ],
        'Cashier' => [
            'description' => 'Cajero con permisos básicos de operación',
            'permissions' => [
                // Productos
                'view-products',
                // Ventas
                'view-sales',
                'create-sales',
                // Cash Sessions
                'view-cash-sessions',
                'open-cash-session',
                'close-cash-session',
                // Clientes
                'view-customers',
                'create-customers',
                // Reportes
                'view-reports',
            ],
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Resetear cache de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        DB::beginTransaction();

        try {
            // 1. Crear todos los permisos
            $this->createPermissions();

            // 2. Crear roles y asignar permisos
            $this->createRolesWithPermissions();

            // 3. Guardar metadata de módulos (opcional, para la UI)
            $this->saveModuleMetadata();

            DB::commit();

            $this->command->info('✅ Roles y permisos creados exitosamente');
            $this->command->info('📊 Total permisos: ' . Permission::count());
            $this->command->info('👥 Total roles: ' . Role::count());
        } catch (\Exception $e) {
            DB::rollback();
            $this->command->error('❌ Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Crear todos los permisos organizados por módulo
     */
    protected function createPermissions(): void
    {
        $this->command->info('Creando permisos...');

        foreach ($this->permissionsByModule as $module => $data) {
            foreach ($data['permissions'] as $permission => $label) {
                Permission::firstOrCreate(
                    ['name' => $permission, 'guard_name' => 'web'],
                    ['name' => $permission]
                );

                $this->command->info("  ✓ {$permission}");
            }
        }
    }

    /**
     * Crear roles y asignar permisos
     */
    protected function createRolesWithPermissions(): void
    {
        $this->command->info('Creando roles...');

        foreach ($this->roles as $roleName => $roleData) {
            $role = Role::firstOrCreate(
                ['name' => $roleName, 'guard_name' => 'web'],
                ['name' => $roleName]
            );

            // Asignar permisos
            if ($roleData['permissions'] === 'all') {
                // Admin tiene todos los permisos
                $role->syncPermissions(Permission::all());
                $this->command->info("  ✓ {$roleName} (todos los permisos)");
            } else {
                // Asignar permisos específicos
                $role->syncPermissions($roleData['permissions']);
                $this->command->info("  ✓ {$roleName} (" . count($roleData['permissions']) . " permisos)");
            }
        }
    }

    /**
     * Guardar metadata de módulos en config para usar en UI
     */
    protected function saveModuleMetadata(): void
    {
        $configPath = config_path('permissions-modules.php');

        $content = "<?php\n\nreturn " . var_export($this->permissionsByModule, true) . ";\n";

        file_put_contents($configPath, $content);

        $this->command->info('✓ Metadata de módulos guardada en config/permissions-modules.php');
    }

    /**
     * Obtener todos los permisos organizados por módulo (para uso en otros seeders/tests)
     */
    public static function getPermissionsByModule(): array
    {
        return (new self())->permissionsByModule;
    }

    /**
     * Obtener definición de roles (para uso en otros seeders/tests)
     */
    public static function getRolesDefinition(): array
    {
        return (new self())->roles;
    }
}
