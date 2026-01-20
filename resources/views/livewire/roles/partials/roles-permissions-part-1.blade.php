{{-- ========================================
         HEADER CON GRADIENTE
    ======================================== --}}
<div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-3xl shadow-2xl p-6 sm:p-8 mb-6">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        {{-- Título y descripción --}}
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <div>
                <h1 class="text-3xl font-black text-white mb-1">Roles y Permisos</h1>
                <p class="text-white/80 text-sm">Gestión completa de accesos y permisos del sistema</p>
            </div>
        </div>

        {{-- Estadísticas rápidas --}}
        <div class="flex gap-3">
            <div class="bg-white/10 backdrop-blur-sm rounded-xl px-4 py-2 border border-white/20">
                <p class="text-white/70 text-xs font-semibold mb-0.5">Roles</p>
                <p class="text-white text-2xl font-bold">{{ $this->roles->count() }}</p>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-xl px-4 py-2 border border-white/20">
                <p class="text-white/70 text-xs font-semibold mb-0.5">Permisos</p>
                <p class="text-white text-2xl font-bold">{{ \Spatie\Permission\Models\Permission::count() }}</p>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-xl px-4 py-2 border border-white/20">
                <p class="text-white/70 text-xs font-semibold mb-0.5">Usuarios</p>
                <p class="text-white text-2xl font-bold">{{ \App\Models\User::count() }}</p>
            </div>
        </div>
    </div>
</div>

{{-- ========================================
         TABS DE NAVEGACIÓN
    ======================================== --}}
<div class="bg-white dark:bg-slate-900 rounded-2xl shadow-lg mb-6 overflow-x-auto">
    <div class="flex gap-2 p-2 min-w-max">
        {{-- Tab Roles --}}
        <button wire:click="setTab('roles')"
            class="flex-1 min-w-[150px] h-14 rounded-xl font-bold transition-all duration-200 flex items-center justify-center gap-2"
            :class="$wire.activeTab === 'roles' ?
                'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg scale-105' :
                'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'">
            <i data-lucide="shield" class="w-5 h-5"></i>
            <span>Roles</span>
            <span class="px-2 py-0.5 bg-white/20 rounded-full text-xs">{{ $this->roles->count() }}</span>
        </button>

        {{-- Tab Permisos --}}
        <button wire:click="setTab('permissions')"
            class="flex-1 min-w-[150px] h-14 rounded-xl font-bold transition-all duration-200 flex items-center justify-center gap-2"
            :class="$wire.activeTab === 'permissions' ?
                'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-lg scale-105' :
                'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
            </svg>
            <span>Permisos</span>
            <span
                class="px-2 py-0.5 bg-white/20 rounded-full text-xs">{{ \Spatie\Permission\Models\Permission::count() }}</span>
        </button>

        {{-- Tab Usuarios --}}
        <button wire:click="setTab('users')"
            class="flex-1 min-w-[150px] h-14 rounded-xl font-bold transition-all duration-200 flex items-center justify-center gap-2"
            :class="$wire.activeTab === 'users' ?
                'bg-gradient-to-r from-pink-600 to-orange-600 text-white shadow-lg scale-105' :
                'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700'">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <span>Usuarios</span>
            <span class="px-2 py-0.5 bg-white/20 rounded-full text-xs">{{ $this->users->count() }}</span>
        </button>
    </div>
</div>

{{-- ========================================
         CONTENIDO DE TABS
    ======================================== --}}

{{-- TAB: ROLES --}}
<div x-show="$wire.activeTab === 'roles'" x-cloak>
    <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-lg overflow-hidden">

        {{-- Header con búsqueda y acciones --}}
        <div class="p-6 border-b border-slate-200 dark:border-slate-700">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                {{-- Búsqueda --}}
                <div class="flex-1 max-w-md">
                    <div class="relative">
                        <input type="text" wire:model.live.debounce.300ms="searchRoles"
                            placeholder="🔍 Buscar roles..."
                            class="w-full h-12 pl-12 pr-4 border-2 border-slate-300 dark:border-slate-600 rounded-xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200 dark:bg-slate-800 dark:text-white transition-all">

                    </div>
                </div>

                {{-- Botón Crear --}}
                @can('create-roles')
                    <button wire:click="openCreateRoleModal"
                        class="h-12 px-6 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Crear Rol</span>
                    </button>
                @endcan
            </div>
        </div>

        {{-- Tabla de Roles --}}
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th
                            class="px-6 py-4 text-left text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                            Rol
                        </th>
                        <th
                            class="px-6 py-4 text-center text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                            Permisos
                        </th>
                        <th
                            class="px-6 py-4 text-center text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                            Usuarios
                        </th>
                        <th
                            class="px-6 py-4 text-right text-xs font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($this->roles as $role)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                            {{-- Nombre del rol --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">

                                    <div>
                                        <p class="font-bold text-slate-900 dark:text-white">{{ $role->name }}</p>
                                        @if (in_array($role->name, ['Admin', 'Manager', 'Cashier']))
                                            <p class="text-xs text-slate-500 dark:text-slate-400">Rol del sistema
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- Contador de permisos --}}
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300">
                                    {{ $role->permissions_count }}
                                </span>
                            </td>

                            {{-- Contador de usuarios --}}
                            <td class="px-6 py-4 text-center">
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300">
                                    {{ $role->users_count }}
                                </span>
                            </td>

                            {{-- Acciones --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- Asignar Permisos --}}
                                    @can('assign-permissions')
                                        <button wire:click="openAssignPermissionsModal({{ $role->id }})"
                                            class="p-2 bg-purple-100 dark:bg-purple-900/30 hover:bg-purple-200 dark:hover:bg-purple-900/50 text-purple-600 dark:text-purple-400 rounded-lg transition-colors"
                                            title="Asignar Permisos">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 24 24" fill="none" stroke="#a855f7" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="7.5" cy="15.5" r="5.5" />
                                                <path d="m21 2-9.6 9.6" />
                                                <path d="m15.5 7.5 3 3L22 7l-3-3" />
                                            </svg>
                                        </button>
                                    @endcan

                                    {{-- Editar --}}
                                    @can('edit-roles')
                                        <button wire:click="openEditRoleModal({{ $role->id }})"
                                            class="p-2 bg-blue-100 dark:bg-blue-900/30 hover:bg-blue-200 dark:hover:bg-blue-900/50 text-blue-600 dark:text-blue-400 rounded-lg transition-colors"
                                            title="Editar">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                    @endcan

                                    {{-- Eliminar --}}
                                    @can('delete-roles')
                                        @if (!in_array($role->name, ['Admin', 'Manager', 'Cashier']))
                                            <button wire:click="deleteRole({{ $role->id }})"
                                                wire:confirm="¿Eliminar el rol {{ $role->name }}?"
                                                class="p-2 bg-red-100 dark:bg-red-900/30 hover:bg-red-200 dark:hover:bg-red-900/50 text-red-600 dark:text-red-400 rounded-lg transition-colors"
                                                title="Eliminar">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center gap-3">
                                    <div
                                        class="w-16 h-16 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center">
                                        <i data-lucide="shield" class="w-8 h-8 text-slate-400"></i>
                                    </div>
                                    <p class="text-slate-600 dark:text-slate-400 font-semibold">No se encontraron
                                        roles</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
