<?php

return array (
  'products' => 
  array (
    'label' => 'Productos',
    'icon' => 'package',
    'permissions' => 
    array (
      'view-products' => 'Ver productos',
      'create-products' => 'Crear productos',
      'edit-products' => 'Editar productos',
      'delete-products' => 'Eliminar productos',
      'export-products' => 'Exportar productos',
    ),
  ),
  'sales' => 
  array (
    'label' => 'Ventas',
    'icon' => 'shopping-cart',
    'permissions' => 
    array (
      'view-sales' => 'Ver ventas',
      'create-sales' => 'Crear ventas',
      'cancel-sales' => 'Cancelar ventas',
      'export-sales' => 'Exportar ventas',
    ),
  ),
  'cash-sessions' => 
  array (
    'label' => 'Sesiones de Caja',
    'icon' => 'wallet',
    'permissions' => 
    array (
      'view-cash-sessions' => 'Ver sesiones',
      'open-cash-session' => 'Abrir caja',
      'close-cash-session' => 'Cerrar caja',
      'approve-cash-session' => 'Aprobar cierre',
      'reject-cash-session' => 'Rechazar cierre',
    ),
  ),
  'customers' => 
  array (
    'label' => 'Clientes',
    'icon' => 'users',
    'permissions' => 
    array (
      'view-customers' => 'Ver clientes',
      'create-customers' => 'Crear clientes',
      'edit-customers' => 'Editar clientes',
      'delete-customers' => 'Eliminar clientes',
    ),
  ),
  'users' => 
  array (
    'label' => 'Usuarios',
    'icon' => 'user',
    'permissions' => 
    array (
      'view-users' => 'Ver usuarios',
      'create-users' => 'Crear usuarios',
      'edit-users' => 'Editar usuarios',
      'delete-users' => 'Eliminar usuarios',
      'assign-roles' => 'Asignar roles',
    ),
  ),
  'roles-permissions' => 
  array (
    'label' => 'Roles y Permisos',
    'icon' => 'shield',
    'permissions' => 
    array (
      'view-roles' => 'Ver roles',
      'create-roles' => 'Crear roles',
      'edit-roles' => 'Editar roles',
      'delete-roles' => 'Eliminar roles',
      'view-permissions' => 'Ver permisos',
      'create-permissions' => 'Crear permisos',
      'edit-permissions' => 'Editar permisos',
      'delete-permissions' => 'Eliminar permisos',
      'assign-permissions' => 'Asignar permisos',
    ),
  ),
  'reports' => 
  array (
    'label' => 'Reportes',
    'icon' => 'bar-chart-2',
    'permissions' => 
    array (
      'view-reports' => 'Ver reportes',
      'export-reports' => 'Exportar reportes',
      'advanced-reports' => 'Reportes avanzados',
    ),
  ),
  'settings' => 
  array (
    'label' => 'Configuración',
    'icon' => 'settings',
    'permissions' => 
    array (
      'view-settings' => 'Ver configuración',
      'edit-settings' => 'Editar configuración',
    ),
  ),
);
