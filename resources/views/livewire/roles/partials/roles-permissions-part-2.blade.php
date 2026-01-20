{{-- ========================================
     TAB: PERMISOS
======================================== --}}
<div x-show="$wire.activeTab === 'permissions'" x-cloak>
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-lg overflow-hidden">

        {{-- Header con búsqueda y acciones --}}
        <div class="p-6 border-b border-slate-200 dark:border-slate-700">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                {{-- Búsqueda --}}
                <div class="flex-1 max-w-md">
                    <div class="relative">
                        <input type="text" wire:model.live.debounce.300ms="searchPermissions"
                            placeholder="🔍 Buscar permisos..."
                            class="w-full h-12 pl-12 pr-4 border-2 border-slate-300 dark:border-slate-600 rounded-xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 dark:bg-slate-800 dark:text-white transition-all">
                        <i data-lucide="search" class="w-5 h-5 text-slate-400 absolute left-4 top-3.5"></i>
                    </div>
                </div>

                {{-- Botón Crear --}}
                @can('create-permissions')
                    <button wire:click="openCreatePermissionModal"
                        class="h-12 px-6 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 flex items-center gap-2">
                        <i data-lucide="plus-circle" class="w-5 h-5"></i>
                        <span>Crear Permiso</span>
                    </button>
                @endcan
            </div>
        </div>

        {{-- Permisos agrupados por módulo --}}
        <div class="p-6">
            @forelse($this->permissions as $module => $modulePermissions)
                @php
                    $moduleConfig = $this->modules[$module] ?? null;
                    $moduleLabel = $moduleConfig['label'] ?? ucfirst($module);
                    $moduleIcon = $moduleConfig['icon'] ?? 'circle';
                @endphp

                <div class="mb-4 last:mb-0 border border-slate-200 dark:border-slate-700 rounded-xl overflow-hidden">
                    {{-- Header del módulo --}}
                    <div
                        class="bg-gradient-to-r from-slate-50 to-slate-100 dark:from-slate-800 dark:to-slate-700 px-6 py-4 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 bg-white dark:bg-slate-900 rounded-xl flex items-center justify-center shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="7" height="7" x="3" y="3" rx="1" />
                                    <rect width="7" height="7" x="14" y="3" rx="1" />
                                    <rect width="7" height="7" x="14" y="14" rx="1" />
                                    <rect width="7" height="7" x="3" y="14" rx="1" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 dark:text-white">{{ $moduleLabel }}</h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $modulePermissions->count() }}
                                    permisos</p>
                            </div>
                        </div>
                        <span
                            class="px-3 py-1 bg-white dark:bg-slate-900 rounded-full text-sm font-bold text-purple-600 dark:text-purple-400">
                            {{ $modulePermissions->count() }}
                        </span>
                    </div>

                    {{-- Lista de permisos del módulo --}}
                    <div class="divide-y divide-slate-200 dark:divide-slate-700">
                        @foreach ($modulePermissions as $permission)
                            <div
                                class="px-6 py-4 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="7.5" cy="15.5" r="5.5" />
                                            <path d="m21 2-9.6 9.6" />
                                            <path d="m15.5 7.5 3 3L22 7l-3-3" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-900 dark:text-white">{{ $permission->name }}
                                        </p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">
                                            {{ $moduleConfig['permissions'][$permission->name] ?? 'Permiso personalizado' }}
                                        </p>
                                    </div>

                                </div>

                                <div class="flex items-center gap-2">
                                    {{-- Editar --}}
                                    @can('edit-permissions')
                                        <button wire:click="openEditPermissionModal({{ $permission->id }})"
                                            class="p-2 bg-blue-100 dark:bg-blue-900/30 hover:bg-blue-200 dark:hover:bg-blue-900/50 text-blue-600 dark:text-blue-400 rounded-lg transition-colors"
                                            title="Editar">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                    @endcan

                                    {{-- Eliminar --}}
                                    @can('delete-permissions')
                                        <button wire:click="deletePermission({{ $permission->id }})"
                                            wire:confirm="¿Eliminar el permiso {{ $permission->name }}?"
                                            class="p-2 bg-red-100 dark:bg-red-900/30 hover:bg-red-200 dark:hover:bg-red-900/50 text-red-600 dark:text-red-400 rounded-lg transition-colors"
                                            title="Eliminar">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 6h18" />
                                                <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                            </svg>
                                        </button>
                                    @endcan
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="py-12 text-center">
                    <div class="flex flex-col items-center gap-3">
                        <div
                            class="w-16 h-16 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center">
                            <i data-lucide="key" class="w-8 h-8 text-slate-400"></i>
                        </div>
                        <p class="text-slate-600 dark:text-slate-400 font-semibold">No se encontraron permisos</p>
                    </div>
                </div>
            @endforelse
        </div>

    </div>
</div>

{{-- ========================================
         TAB: USUARIOS
    ======================================== --}}
<div x-show="$wire.activeTab === 'users'" x-cloak>
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-lg overflow-hidden">

        {{-- Header con búsqueda --}}
        <div class="p-6 border-b border-slate-200 dark:border-slate-700">
            <div class="flex-1 max-w-md">
                <div class="relative">
                    <input type="text" wire:model.live.debounce.300ms="searchUsers"
                        placeholder="🔍 Buscar usuarios por nombre o email..."
                        class="w-full h-12 pl-12 pr-4 border-2 border-slate-300 dark:border-slate-600 rounded-xl focus:border-pink-500 focus:ring-4 focus:ring-pink-200 dark:bg-slate-800 dark:text-white transition-all">
                    <i data-lucide="search" class="w-5 h-5 text-slate-400 absolute left-4 top-3.5"></i>
                </div>
            </div>
        </div>

        {{-- Tabla de Usuarios --}}
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th
                            class="px-6 py-4 text-left text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                            Usuario
                        </th>
                        <th
                            class="px-6 py-4 text-center text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                            Roles
                        </th>
                        <th
                            class="px-6 py-4 text-right text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($this->users as $user)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                            {{-- Usuario --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 bg-gradient-to-br from-pink-500 to-orange-500 rounded-xl flex items-center justify-center text-white font-bold">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900 dark:text-white">{{ $user->name }}</p>
                                        <p class="text-sm text-slate-500 dark:text-slate-400">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- Roles --}}
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap items-center justify-center gap-2">
                                    @forelse($user->roles as $role)
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold
                                                {{ $role->name === 'Admin' ? 'bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300' : '' }}
                                                {{ $role->name === 'Manager' ? 'bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300' : '' }}
                                                {{ $role->name === 'Cashier' ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300' : '' }}
                                                {{ !in_array($role->name, ['Admin', 'Manager', 'Cashier']) ? 'bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300' : '' }}">
                                            <i data-lucide="shield" class="w-3 h-3 mr-1"></i>
                                            {{ $role->name }}
                                        </span>
                                    @empty
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 dark:bg-slate-700 text-slate-500 dark:text-slate-400">
                                            Sin rol
                                        </span>
                                    @endforelse
                                </div>
                            </td>

                            {{-- Acciones --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    @can('assign-roles')
                                        <button wire:click="openAssignRolesModal({{ $user->id }})"
                                            class="px-4 py-2 bg-gradient-to-r from-pink-600 to-orange-600 hover:from-pink-700 hover:to-orange-700 text-white text-sm font-bold rounded-lg transition-all duration-200 flex items-center gap-2">
                                            <i data-lucide="user-check" class="w-4 h-4"></i>
                                            <span>Asignar Roles</span>
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div
                                        class="w-16 h-16 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center">
                                        <i data-lucide="users" class="w-8 h-8 text-slate-400"></i>
                                    </div>
                                    <p class="text-slate-600 dark:text-slate-400 font-semibold">No se encontraron
                                        usuarios</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

{{-- Continúa en la siguiente parte con los modales... --}}
