<div>
    <div>
        <div class="min-h-screen bg-gradient-to-br from-slate-900 via-indigo-950 to-purple-950">

            {{-- ========================================
         HEADER CON ESTADÍSTICAS
    ======================================== --}}
            <div class="sticky top-0 z-40 bg-slate-900/80 backdrop-blur-xl border-b border-indigo-900/50 shadow-2xl">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">

                    {{-- Header Principal --}}
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
                        <div>
                            <h1
                                class="text-3xl sm:text-4xl font-bold bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 bg-clip-text text-transparent">
                                👥 Usuarios
                            </h1>
                            <p class="text-sm text-slate-400 mt-1">
                                Gestiona los usuarios del sistema
                            </p>
                        </div>

                        {{-- Botón Crear Nuevo Usuario --}}
                        <button wire:click="create"
                            class="group relative inline-flex items-center justify-center px-6 sm:px-8 py-3 sm:py-4 font-bold text-white transition-all duration-300 ease-out bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-2xl shadow-lg hover:shadow-2xl hover:scale-105 active:scale-95 touch-manipulation min-h-[56px]">
                            <span
                                class="absolute inset-0 w-full h-full bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                            <svg class="w-6 h-6 mr-2 relative z-10" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M12 4v16m8-8H4">
                                </path>
                            </svg>
                            <span class="relative z-10 text-base sm:text-lg">Nuevo Usuario</span>
                        </button>
                    </div>

                    {{-- Estadísticas Grid --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">

                        {{-- Total Usuarios --}}
                        <div
                            class="bg-gradient-to-br from-indigo-500/20 to-indigo-600/20 backdrop-blur-lg border border-indigo-500/30 rounded-xl sm:rounded-2xl p-4 shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-105">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-indigo-300 text-xs sm:text-sm font-medium">Total Usuarios</p>
                                    <p class="text-white text-2xl sm:text-3xl font-bold mt-1">
                                        {{ $this->stats['total_users'] }}</p>
                                </div>
                                <div class="bg-indigo-500/30 rounded-xl p-2 sm:p-3">
                                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-indigo-300" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                        </path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- Administradores --}}
                        <div
                            class="bg-gradient-to-br from-purple-500/20 to-purple-600/20 backdrop-blur-lg border border-purple-500/30 rounded-xl sm:rounded-2xl p-4 shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-105">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-purple-300 text-xs sm:text-sm font-medium">Administradores</p>
                                    <p class="text-white text-2xl sm:text-3xl font-bold mt-1">
                                        {{ $this->stats['total_admins'] }}</p>
                                </div>
                                <div class="bg-purple-500/30 rounded-xl p-2 sm:p-3">
                                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-purple-300" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                        </path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- Empleados --}}
                        <div
                            class="bg-gradient-to-br from-pink-500/20 to-pink-600/20 backdrop-blur-lg border border-pink-500/30 rounded-xl sm:rounded-2xl p-4 shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-105">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-pink-300 text-xs sm:text-sm font-medium">Empleados</p>
                                    <p class="text-white text-2xl sm:text-3xl font-bold mt-1">
                                        {{ $this->stats['total_employees'] }}</p>
                                </div>
                                <div class="bg-pink-500/30 rounded-xl p-2 sm:p-3">
                                    <svg class="w-6 h-6 sm:w-8 sm:h-8 text-pink-300" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Barra de Búsqueda --}}
                    <div class="mt-4 relative">
                        <div class="relative">
                            <input type="text" wire:model.live.debounce.300ms="search" id="search-input"
                                placeholder="🔍 Buscar usuarios por nombre o email..."
                                class="w-full px-6 py-4 sm:py-5 pl-14 pr-12 text-base sm:text-lg text-white placeholder-slate-400 bg-slate-800/50 backdrop-blur-lg border-2 border-slate-700 rounded-2xl focus:ring-4 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all duration-300 shadow-lg hover:shadow-xl min-h-[56px] touch-manipulation"
                                data-kioskboard-type="all" data-kioskboard-placement="bottom">
                            <svg class="absolute left-5 top-1/2 transform -translate-y-1/2 w-6 h-6 text-indigo-400"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            @if ($search)
                                <button wire:click="clearSearch"
                                    class="absolute right-5 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-red-400 transition-colors p-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- ========================================
         GRID DE USUARIOS (CARDS)
    ======================================== --}}
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

                @if ($users->count() > 0)
                    {{-- Grid Responsive de Cards --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                        @foreach ($users as $user)
                            <div wire:key="user-{{ $user->id }}"
                                class="group relative bg-slate-800/50 backdrop-blur-lg rounded-2xl sm:rounded-3xl shadow-2xl hover:shadow-indigo-500/20 transition-all duration-300 overflow-hidden border-2 border-slate-700/50 hover:border-indigo-500/50 hover:scale-105">

                                {{-- Badge de Rol --}}
                                <div class="absolute top-3 right-3 z-20">
                                    @if ($user->profile === 'Admin')
                                        <span
                                            class="px-3 py-1.5 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-full text-xs sm:text-sm font-bold shadow-lg">
                                            👑 Admin
                                        </span>
                                    @else
                                        <span
                                            class="px-3 py-1.5 bg-gradient-to-r from-blue-600 to-cyan-600 text-white rounded-full text-xs sm:text-sm font-bold shadow-lg">
                                            👤 Employee
                                        </span>
                                    @endif
                                </div>

                                {{-- Avatar Section --}}
                                <div class="relative p-6 bg-gradient-to-br from-indigo-900/50 to-purple-900/50">
                                    <div class="flex justify-center">
                                        @php
                                            $avatar = $user->images->first()?->url ?? asset('storage/noavatar.png');
                                        @endphp
                                        <img src="{{ $avatar }}" alt="{{ $user->name }}"
                                            onerror="this.src='{{ asset('storage/noavatar.png') }}'"
                                            class="w-32 h-32 rounded-full object-cover border-4 border-indigo-500/50 shadow-2xl group-hover:scale-110 group-hover:border-indigo-400 transition-all duration-300"
                                            loading="lazy">
                                    </div>
                                </div>

                                {{-- Info del Usuario --}}
                                <div class="p-5 sm:p-6">
                                    <h3
                                        class="text-xl sm:text-2xl font-bold text-white mb-1 text-center group-hover:text-indigo-400 transition-colors">
                                        {{ $user->name }}
                                    </h3>
                                    <p class="text-sm text-slate-400 text-center mb-4 truncate">
                                        {{ $user->email }}
                                    </p>

                                    <div class="flex items-center justify-center text-xs text-slate-500 mb-4">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                        Registro: {{ $user->created_at->format('d/m/Y') }}
                                    </div>

                                    {{-- Botones de Acción --}}
                                    <div class="grid grid-cols-3 gap-2">
                                        @if ($user->email !== 'lfax@code.com')
                                            {{-- Editar --}}
                                            @can('edit-users')
                                                <button wire:click="edit({{ $user->id }})"
                                                    class="flex flex-col items-center justify-center p-3 bg-indigo-600/20 hover:bg-indigo-600/40 border border-indigo-500/30 text-indigo-300 rounded-xl transition-all duration-300 hover:scale-105 active:scale-95 min-h-[56px] touch-manipulation"
                                                    title="Editar">
                                                    <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                        </path>
                                                    </svg>
                                                    <span class="text-xs font-semibold">Editar</span>
                                                </button>
                                            @endcan
                                            {{-- Cambiar Contraseña --}}
                                            @can('edit-users')
                                                <button wire:click="openPasswordModal({{ $user->id }})"
                                                    class="flex flex-col items-center justify-center p-3 bg-purple-600/20 hover:bg-purple-600/40 border border-purple-500/30 text-purple-300 rounded-xl transition-all duration-300 hover:scale-105 active:scale-95 min-h-[56px] touch-manipulation"
                                                    title="Cambiar Contraseña">
                                                    <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z">
                                                        </path>
                                                    </svg>
                                                    <span class="text-xs font-semibold">Clave</span>
                                                </button>
                                            @endcan

                                            {{-- Eliminar --}}
                                            @if (auth()->id() !== $user->id)
                                                @can('delete-users')
                                                    <button wire:click="delete({{ $user->id }})"
                                                        wire:confirm="¿Estás seguro de eliminar este usuario?"
                                                        class="flex flex-col items-center justify-center p-3 bg-red-600/20 hover:bg-red-600/40 border border-red-500/30 text-red-300 rounded-xl transition-all duration-300 hover:scale-105 active:scale-95 min-h-[56px] touch-manipulation"
                                                        title="Eliminar">
                                                        <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                            </path>
                                                        </svg>
                                                        <span class="text-xs font-semibold">Eliminar</span>
                                                    </button>
                                                @endcan
                                            @else
                                                <div class="flex flex-col items-center justify-center p-3 bg-slate-700/50 border border-slate-600/30 text-slate-500 rounded-xl opacity-50 cursor-not-allowed min-h-[56px]"
                                                    title="No puedes eliminarte">
                                                    <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                                        </path>
                                                    </svg>
                                                    <span class="text-xs font-semibold">Bloqueado</span>
                                                </div>
                                            @endif
                                        @endif
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Paginación --}}
                    <div class="mt-8">
                        {{ $users->links() }}
                    </div>
                @else
                    {{-- Estado Vacío --}}
                    <div class="text-center py-16 sm:py-20">
                        <div
                            class="inline-block p-8 bg-gradient-to-br from-indigo-900/50 to-purple-900/50 rounded-full mb-6 backdrop-blur-lg">
                            <svg class="w-20 h-20 sm:w-24 sm:h-24 text-indigo-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-bold text-white mb-3">
                            @if ($search)
                                No se encontraron usuarios
                            @else
                                No hay usuarios registrados
                            @endif
                        </h3>
                        <p class="text-slate-400 mb-6 text-base sm:text-lg">
                            @if ($search)
                                Intenta con otro término de búsqueda
                            @else
                                Comienza creando tu primer usuario
                            @endif
                        </p>
                        @if (!$search)
                            <button wire:click="create"
                                class="inline-flex items-center px-6 sm:px-8 py-3 sm:py-4 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white font-bold rounded-2xl shadow-lg hover:shadow-2xl hover:scale-105 active:scale-95 transition-all duration-300 min-h-[56px] touch-manipulation">
                                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M12 4v16m8-8H4"></path>
                                </svg>
                                Crear Primer Usuario
                            </button>
                        @endif
                    </div>
                @endif
            </div>

            {{-- ========================================
         SLIDE-OVER PANEL (FORMULARIO)
    ======================================== --}}
            <div x-data="{ open: @entangle('slideOverOpen') }" x-show="open" x-cloak class="fixed inset-0 z-50 overflow-hidden"
                @keydown.escape.window="open = false">
                {{-- Overlay --}}
                <div x-show="open" x-transition:enter="transition-opacity ease-linear duration-300"
                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                    x-transition:leave="transition-opacity ease-linear duration-300"
                    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                    class="fixed inset-0 bg-black/80 backdrop-blur-sm" @click="open = false"></div>

                {{-- Panel --}}
                <div class="fixed inset-y-0 right-0 flex max-w-full pl-10">
                    <div x-show="open" x-transition:enter="transform transition ease-in-out duration-500"
                        x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                        x-transition:leave="transform transition ease-in-out duration-500"
                        x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                        class="w-screen max-w-md sm:max-w-lg lg:max-w-xl">
                        <div class="flex h-full flex-col bg-slate-900 shadow-2xl border-l border-slate-700">

                            {{-- Header del Panel --}}
                            <div
                                class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 px-6 py-6 sm:px-8 sm:py-8">
                                <div class="flex items-center justify-between">
                                    <h2 class="text-2xl sm:text-3xl font-bold text-white">
                                        {{ $isEditMode ? '✏️ Editar Usuario' : '➕ Nuevo Usuario' }}
                                    </h2>
                                    <button wire:click="closeSlideOver"
                                        class="text-white hover:text-indigo-100 transition-colors p-2 hover:bg-white/20 rounded-xl min-h-[48px] min-w-[48px] touch-manipulation">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {{-- Formulario --}}
                            <form wire:submit.prevent="store" class="flex-1 overflow-y-auto">
                                <div class="px-6 py-6 sm:px-8 space-y-6">

                                    {{-- Campo: Nombre --}}
                                    <div>
                                        <label class="block text-sm font-bold text-slate-300 mb-2">
                                            Nombre Completo *
                                        </label>
                                        <input type="text" wire:model="name" id="user-name"
                                            placeholder="Ej: Juan Pérez"
                                            class="w-full px-5 py-4 text-lg text-white placeholder-slate-500 bg-slate-800/50 border-2 border-slate-700 rounded-xl focus:ring-4 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all duration-300 min-h-[56px] touch-manipulation @error('name') border-red-500 @enderror"
                                            data-kioskboard-type="all" data-kioskboard-placement="bottom">
                                        @error('name')
                                            <p class="mt-2 text-sm text-red-400 flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    {{-- Campo: Email --}}
                                    <div>
                                        <label class="block text-sm font-bold text-slate-300 mb-2">
                                            Email *
                                        </label>
                                        <input type="email" wire:model="email" id="user-email"
                                            placeholder="ejemplo@correo.com"
                                            class="w-full px-5 py-4 text-lg text-white placeholder-slate-500 bg-slate-800/50 border-2 border-slate-700 rounded-xl focus:ring-4 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all duration-300 min-h-[56px] touch-manipulation @error('email') border-red-500 @enderror"
                                            data-kioskboard-type="email" data-kioskboard-placement="bottom">
                                        @error('email')
                                            <p class="mt-2 text-sm text-red-400 flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    {{-- Campo: Perfil --}}
                                    <div>
                                        <label class="block text-sm font-bold text-slate-300 mb-2">
                                            Perfil *
                                        </label>
                                        <select wire:model="profile"
                                            class="w-full px-5 py-4 text-lg text-white bg-slate-800/50 border-2 border-slate-700 rounded-xl focus:ring-4 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all duration-300 min-h-[56px] touch-manipulation @error('profile') border-red-500 @enderror">
                                            <option value="Employee">👤 Employee</option>
                                            <option value="Admin">👑 Admin</option>
                                        </select>
                                        @error('profile')
                                            <p class="mt-2 text-sm text-red-400 flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    {{-- Campo: Contraseña --}}
                                    <div>
                                        <label class="block text-sm font-bold text-slate-300 mb-2">
                                            Contraseña {{ $isEditMode ? '(Dejar vacío para no cambiar)' : '*' }}
                                        </label>
                                        <input type="password" wire:model="password" id="user-password"
                                            placeholder="Mínimo 4 caracteres, 1 mayúscula, 1 número"
                                            class="w-full px-5 py-4 text-lg text-white placeholder-slate-500 bg-slate-800/50 border-2 border-slate-700 rounded-xl focus:ring-4 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all duration-300 min-h-[56px] touch-manipulation @error('password') border-red-500 @enderror">
                                        @error('password')
                                            <p class="mt-2 text-sm text-red-400 flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    {{-- Campo: Confirmar Contraseña --}}
                                    <div>
                                        <label class="block text-sm font-bold text-slate-300 mb-2">
                                            Confirmar Contraseña {{ $isEditMode ? '' : '*' }}
                                        </label>
                                        <input type="password" wire:model="password_confirmation"
                                            placeholder="Repetir contraseña"
                                            class="w-full px-5 py-4 text-lg text-white placeholder-slate-500 bg-slate-800/50 border-2 border-slate-700 rounded-xl focus:ring-4 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all duration-300 min-h-[56px] touch-manipulation">
                                    </div>

                                    {{-- Campo: Avatar --}}
                                    <div>
                                        <label class="block text-sm font-bold text-slate-300 mb-2">
                                            Avatar (Opcional)
                                        </label>

                                        {{-- Preview de Avatar Actual (en edición) --}}
                                        @if ($isEditMode && $selected_id)
                                            @php
                                                $currentUser = \App\Models\User::find($selected_id);
                                                $currentAvatar =
                                                    $currentUser?->images->first()?->url ??
                                                    asset('storage/noavatar.png');
                                            @endphp
                                            <div class="mb-4 flex justify-center">
                                                <img src="{{ $currentAvatar }}" alt="Avatar actual"
                                                    onerror="this.src='{{ asset('storage/noavatar.png') }}'"
                                                    class="w-32 h-32 rounded-full object-cover border-4 border-indigo-500/50 shadow-2xl">
                                            </div>
                                        @endif

                                        {{-- Input de Archivo --}}
                                        <div class="relative">
                                            <input type="file" wire:model="photo" id="photo-input"
                                                accept="image/*" class="hidden">
                                            <label for="photo-input"
                                                class="flex flex-col items-center justify-center w-full h-48 border-3 border-dashed border-indigo-500/30 rounded-2xl cursor-pointer bg-slate-800/30 hover:bg-indigo-900/30 transition-all duration-300 group min-h-[192px] touch-manipulation">
                                                <div class="flex flex-col items-center justify-center py-6">
                                                    @if ($photo)
                                                        <svg class="w-16 h-16 text-green-400 mb-3 animate-bounce"
                                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z">
                                                            </path>
                                                        </svg>
                                                        <p class="text-lg font-bold text-green-400">Imagen seleccionada
                                                        </p>
                                                        <p class="text-sm text-slate-400 mt-1">
                                                            {{ $photo->getClientOriginalName() }}</p>
                                                    @else
                                                        <svg class="w-16 h-16 text-indigo-400 mb-3 group-hover:scale-110 transition-transform duration-300"
                                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                                            </path>
                                                        </svg>
                                                        <p class="text-base font-bold text-slate-300 mb-1">Toca para
                                                            subir avatar</p>
                                                        <p class="text-sm text-slate-400">PNG, JPG (Max. 2MB)</p>
                                                    @endif
                                                </div>
                                            </label>
                                        </div>

                                        @error('photo')
                                            <p class="mt-2 text-sm text-red-400 flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                                {{ $message }}
                                            </p>
                                        @enderror

                                        {{-- Preview de Nuevo Avatar --}}
                                        @if ($photo)
                                            <div class="mt-4 flex justify-center">
                                                <img src="{{ $photo->temporaryUrl() }}" alt="Preview"
                                                    class="w-32 h-32 rounded-full object-cover border-4 border-indigo-500/50 shadow-2xl">
                                            </div>
                                        @endif
                                    </div>

                                </div>

                                {{-- Footer con Botones --}}
                                <div class="border-t border-slate-700 px-6 py-6 sm:px-8 bg-slate-800/50">
                                    <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                                        <button type="button" wire:click="closeSlideOver"
                                            class="w-full sm:w-auto px-6 py-4 bg-slate-700 border-2 border-slate-600 text-slate-300 font-bold rounded-xl hover:bg-slate-600 transition-all duration-300 shadow-lg hover:shadow-xl active:scale-95 min-h-[56px] touch-manipulation">
                                            Cancelar
                                        </button>
                                        <button type="submit"
                                            class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white font-bold rounded-xl shadow-lg hover:shadow-2xl hover:scale-105 active:scale-95 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 min-h-[56px] touch-manipulation"
                                            wire:loading.attr="disabled" wire:target="store">
                                            <span wire:loading.remove wire:target="store">
                                                {{ $isEditMode ? '💾 Actualizar' : '✨ Crear Usuario' }}
                                            </span>
                                            <span wire:loading wire:target="store"
                                                class="flex items-center justify-center">
                                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white"
                                                    xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                                        stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor"
                                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                                    </path>
                                                </svg>
                                                Guardando...
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ========================================
         MODAL CAMBIAR CONTRASEÑA
    ======================================== --}}
            <div x-data="{ open: @entangle('showPasswordModal') }" x-show="open" x-cloak class="fixed inset-0 z-50 overflow-y-auto"
                @keydown.escape.window="open = false">
                <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">

                    {{-- Overlay --}}
                    <div x-show="open" x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                        x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        class="fixed inset-0 transition-opacity bg-black/80 backdrop-blur-sm" @click="open = false">
                    </div>

                    {{-- Modal --}}
                    <div x-show="open" x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave="ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                        class="inline-block w-full max-w-md p-0 my-8 overflow-hidden text-left align-middle transition-all transform bg-slate-900 border-2 border-slate-700 shadow-2xl rounded-3xl">

                        {{-- Header --}}
                        <div class="bg-gradient-to-r from-purple-600 to-pink-600 px-6 py-6">
                            <div class="flex items-center justify-between">
                                <h3 class="text-2xl font-bold text-white">🔑 Cambiar Contraseña</h3>
                                <button wire:click="closePasswordModal"
                                    class="text-white hover:text-purple-100 transition-colors p-2 hover:bg-white/20 rounded-xl">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Form --}}
                        <form wire:submit.prevent="changePassword" class="px-6 py-6 space-y-6">

                            <div>
                                <label class="block text-sm font-bold text-slate-300 mb-2">Nueva Contraseña *</label>
                                <input type="password" wire:model="new_password"
                                    placeholder="Mínimo 4 caracteres, 1 mayúscula, 1 número"
                                    class="w-full px-5 py-4 text-lg text-white placeholder-slate-500 bg-slate-800/50 border-2 border-slate-700 rounded-xl focus:ring-4 focus:ring-purple-500/30 focus:border-purple-500 transition-all duration-300 min-h-[56px] @error('new_password') border-red-500 @enderror">
                                @error('new_password')
                                    <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-slate-300 mb-2">Confirmar Contraseña
                                    *</label>
                                <input type="password" wire:model="new_password_confirmation"
                                    placeholder="Repetir contraseña"
                                    class="w-full px-5 py-4 text-lg text-white placeholder-slate-500 bg-slate-800/50 border-2 border-slate-700 rounded-xl focus:ring-4 focus:ring-purple-500/30 focus:border-purple-500 transition-all duration-300 min-h-[56px]">
                            </div>

                            <div class="flex flex-col-reverse sm:flex-row gap-3 pt-4">
                                <button type="button" wire:click="closePasswordModal"
                                    class="w-full sm:w-auto px-6 py-4 bg-slate-700 border-2 border-slate-600 text-slate-300 font-bold rounded-xl hover:bg-slate-600 transition-all duration-300 min-h-[56px] touch-manipulation">
                                    Cancelar
                                </button>
                                <button type="submit"
                                    class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold rounded-xl shadow-lg hover:shadow-2xl hover:scale-105 active:scale-95 transition-all duration-300 min-h-[56px] touch-manipulation"
                                    wire:loading.attr="disabled" wire:target="changePassword">
                                    <span wire:loading.remove wire:target="changePassword">🔒 Cambiar Contraseña</span>
                                    <span wire:loading wire:target="changePassword">Guardando...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ========================================
         SCRIPTS
    ======================================== --}}
            @push('scripts')
                <script>
                    document.addEventListener('DOMContentLoaded', function() {

                        // =====================================
                        // KIOSKBOARD INTEGRATION
                        // =====================================
                        if (typeof KioskBoard !== 'undefined') {
                            KioskBoard.run('.kioskboard-input, [data-kioskboard-type]', {
                                theme: 'flat',
                                capsLockActive: false,
                                allowRealKeyboard: true,
                                allowMobileKeyboard: true,
                                language: 'es',
                                autoScroll: true,
                            });
                        }

                        // =====================================
                        // NOTIFICACIONES
                        // =====================================
                        Livewire.on('notify', (data) => {
                            const type = data[0].type || 'info';
                            const message = data[0].message || 'Notificación';

                            showToast(message, type);
                        });

                        // =====================================
                        // FUNCIÓN DE TOAST
                        // =====================================
                        function showToast(message, type) {
                            const toast = document.createElement('div');
                            toast.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-xl shadow-2xl text-white font-bold transform transition-all duration-300 ${
                            type === 'success' ? 'bg-gradient-to-r from-green-500 to-green-600' : 'bg-gradient-to-r from-red-500 to-red-600'
                        }`;
                            toast.textContent = message;
                            document.body.appendChild(toast);

                            setTimeout(() => {
                                toast.style.transform = 'translateX(400px)';
                                setTimeout(() => toast.remove(), 300);
                            }, 3000);
                        }
                    });
                </script>
            @endpush

        </div>
    </div>
</div>
