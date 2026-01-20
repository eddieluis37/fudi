<div>
    <div
        class="min-h-screen bg-gradient-to-br from-slate-50 via-indigo-50 to-purple-50 dark:from-slate-900 dark:via-indigo-950 dark:to-purple-950">

        {{-- ========================================
         HEADER CON ESTADÍSTICAS
    ======================================== --}}
        <div
            class="sticky top-0 z-40 bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl border-b border-indigo-100 dark:border-indigo-900/50 shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">

                {{-- Header Principal --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
                    <div>
                        <h1
                            class="text-3xl sm:text-4xl font-bold bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">
                            👥 Clientes
                        </h1>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                            Gestiona tu base de clientes
                        </p>
                    </div>

                    {{-- Botón Crear Nuevo Cliente --}}
                    <button wire:click="create"
                        class="group relative inline-flex items-center justify-center px-6 sm:px-8 py-3 sm:py-4 font-bold text-white transition-all duration-300 ease-out bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-2xl shadow-lg hover:shadow-2xl hover:scale-105 active:scale-95 touch-manipulation min-h-[56px]">
                        <span
                            class="absolute inset-0 w-full h-full bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                        <svg class="w-6 h-6 mr-2 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        <span class="relative z-10 text-base sm:text-lg">Nuevo Cliente</span>
                    </button>
                </div>

                {{-- Estadísticas Grid --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    {{-- Total Clientes --}}
                    <div
                        class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl sm:rounded-2xl p-4 shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-indigo-100 text-xs sm:text-sm font-medium">Total Clientes</p>
                                <p class="text-white text-2xl sm:text-3xl font-bold mt-1">
                                    {{ $this->stats['total_customers'] }}</p>
                            </div>
                            <div class="bg-white/20 rounded-xl p-2 sm:p-3">
                                <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Con Órdenes --}}
                    <div
                        class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl sm:rounded-2xl p-4 shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-green-100 text-xs sm:text-sm font-medium">Con Órdenes</p>
                                <p class="text-white text-2xl sm:text-3xl font-bold mt-1">
                                    {{ $this->stats['with_orders'] }}</p>
                            </div>
                            <div class="bg-white/20 rounded-xl p-2 sm:p-3">
                                <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Sin Órdenes --}}
                    <div
                        class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl sm:rounded-2xl p-4 shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-orange-100 text-xs sm:text-sm font-medium">Sin Órdenes</p>
                                <p class="text-white text-2xl sm:text-3xl font-bold mt-1">
                                    {{ $this->stats['without_orders'] }}</p>
                            </div>
                            <div class="bg-white/20 rounded-xl p-2 sm:p-3">
                                <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Nuevos Este Mes --}}
                    <div
                        class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl sm:rounded-2xl p-4 shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-purple-100 text-xs sm:text-sm font-medium">Nuevos (Mes)</p>
                                <p class="text-white text-2xl sm:text-3xl font-bold mt-1">
                                    {{ $this->stats['new_this_month'] }}</p>
                            </div>
                            <div class="bg-white/20 rounded-xl p-2 sm:p-3">
                                <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Barra de Búsqueda y Filtros --}}
                <div class="mt-4 space-y-3">
                    {{-- Búsqueda --}}
                    <div class="relative">
                        <input type="text" wire:model.live.debounce.300ms="search" id="search-input"
                            placeholder="🔍 Buscar clientes..."
                            class="w-full px-6 py-4 sm:py-5 pl-14 pr-12 text-base sm:text-lg bg-white dark:bg-slate-800 border-2 border-indigo-200 dark:border-indigo-800 rounded-2xl focus:ring-4 focus:ring-indigo-300 dark:focus:ring-indigo-700 focus:border-indigo-500 transition-all duration-300 shadow-lg hover:shadow-xl min-h-[56px] touch-manipulation"
                            data-kioskboard-type="all" data-kioskboard-placement="bottom">
                        <svg class="absolute left-5 top-1/2 transform -translate-y-1/2 w-6 h-6 text-indigo-400"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        @if ($search)
                            <button wire:click="clearFilters"
                                class="absolute right-5 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors p-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        @endif
                    </div>

                    {{-- Filtros Rápidos --}}
                    <div class="flex gap-2 overflow-x-auto pb-2">
                        <button wire:click="$set('filterByOrders', 'all')"
                            class="flex-shrink-0 px-4 py-2 rounded-xl font-medium transition-all duration-300 min-h-[48px] touch-manipulation {{ $filterByOrders === 'all' ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700' }}">
                            Todos
                        </button>
                        <button wire:click="$set('filterByOrders', 'with_orders')"
                            class="flex-shrink-0 px-4 py-2 rounded-xl font-medium transition-all duration-300 min-h-[48px] touch-manipulation {{ $filterByOrders === 'with_orders' ? 'bg-gradient-to-r from-green-500 to-green-600 text-white shadow-lg' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700' }}">
                            Con Órdenes
                        </button>
                        <button wire:click="$set('filterByOrders', 'without_orders')"
                            class="flex-shrink-0 px-4 py-2 rounded-xl font-medium transition-all duration-300 min-h-[48px] touch-manipulation {{ $filterByOrders === 'without_orders' ? 'bg-gradient-to-r from-orange-500 to-orange-600 text-white shadow-lg' : 'bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700' }}">
                            Sin Órdenes
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========================================
         GRID DE CLIENTES (CARDS)
    ======================================== --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

            @if ($customers->count() > 0)
                {{-- Grid Responsive de Cards --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                    @foreach ($customers as $customer)
                        <div wire:key="customer-{{ $customer->id }}"
                            class="group relative bg-white dark:bg-slate-800 rounded-2xl sm:rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-indigo-300 dark:hover:border-indigo-600 hover:scale-105">
                            {{-- Badge de Órdenes --}}
                            <div
                                class="absolute top-3 right-3 z-20 bg-gradient-to-r from-purple-600 to-pink-600 text-white px-3 py-1.5 rounded-full text-xs sm:text-sm font-bold shadow-lg">
                                {{ $customer->orders_count }} {{ $customer->orders_count === 1 ? 'orden' : 'órdenes' }}
                            </div>

                            {{-- Header del Card con Avatar --}}
                            <div class="relative bg-gradient-to-br from-indigo-500 to-purple-600 p-6">
                                <div class="flex items-center gap-4">
                                    {{-- Avatar --}}
                                    <div
                                        class="flex-shrink-0 w-16 h-16 bg-white rounded-full flex items-center justify-center text-2xl font-bold text-indigo-600 shadow-lg">
                                        {{ strtoupper(substr($customer->name, 0, 1)) }}
                                    </div>
                                    {{-- Nombre --}}
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-xl font-bold text-white truncate">
                                            {{ $customer->name }}
                                        </h3>
                                        @if ($customer->phone)
                                            <p class="text-indigo-100 text-sm mt-1">
                                                📞 {{ $customer->formatted_phone }}
                                            </p>
                                        @else
                                            <p class="text-indigo-200 text-sm italic mt-1">Sin teléfono</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Info del Cliente --}}
                            <div class="p-5">
                                {{-- Dirección --}}
                                <div class="mb-4">
                                    <div class="flex items-start gap-2">
                                        <svg class="w-5 h-5 text-slate-400 mt-0.5 flex-shrink-0" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                            </path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        <div class="flex-1 min-w-0">
                                            @if ($customer->city || $customer->state)
                                                <p class="text-sm text-slate-700 dark:text-slate-300">
                                                    {{ $customer->city }}{{ $customer->city && $customer->state ? ', ' : '' }}{{ $customer->state }}
                                                </p>
                                            @else
                                                <p class="text-sm text-slate-400 italic">Sin ubicación</p>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- Última Orden --}}
                                @if ($customer->orders_count > 0 && $customer->orders->first())
                                    <div
                                        class="bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-indigo-900/30 dark:to-purple-900/30 rounded-xl p-3 mb-4">
                                        <p class="text-xs text-slate-600 dark:text-slate-400 mb-1">Última orden</p>
                                        <div class="flex items-center justify-between">
                                            <span class="text-lg font-bold text-indigo-600 dark:text-indigo-400">
                                                ${{ number_format($customer->orders->first()->total, 2) }}
                                            </span>
                                            <span class="text-xs text-slate-500 dark:text-slate-400">
                                                {{ $customer->orders->first()->created_at->diffForHumans() }}
                                            </span>
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-orange-50 dark:bg-orange-900/30 rounded-xl p-3 mb-4">
                                        <p
                                            class="text-sm text-orange-600 dark:text-orange-400 font-medium text-center">
                                            Sin órdenes registradas
                                        </p>
                                    </div>
                                @endif

                                {{-- Acciones --}}
                                <div class="flex gap-2">
                                    {{-- Ver Detalle --}}
                                    <button wire:click="viewDetail({{ $customer->id }})"
                                        class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white py-3 rounded-xl font-medium shadow-lg hover:shadow-xl transition-all duration-300 active:scale-95 min-h-[48px] touch-manipulation">
                                        👁️ Ver Detalle
                                    </button>

                                    {{-- Editar --}}
                                    <button wire:click="edit({{ $customer->id }})"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white p-3 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 active:scale-95 min-h-[48px] min-w-[48px] touch-manipulation"
                                        title="Editar">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>
                                        </svg>
                                    </button>

                                    {{-- Eliminar (solo si no tiene órdenes) --}}
                                    @if ($customer->orders_count === 0)
                                        <button wire:click="delete({{ $customer->id }})"
                                            wire:confirm="¿Estás seguro de eliminar este cliente?"
                                            class="bg-red-500 hover:bg-red-600 text-white p-3 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 active:scale-95 min-h-[48px] min-w-[48px] touch-manipulation"
                                            title="Eliminar">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Paginación --}}
                <div class="mt-8">
                    {{ $customers->links() }}
                </div>
            @else
                {{-- Estado Vacío --}}
                <div class="text-center py-16 sm:py-20">
                    <div
                        class="inline-block p-8 bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-900 dark:to-purple-900 rounded-full mb-6">
                        <svg class="w-20 h-20 sm:w-24 sm:h-24 text-indigo-600 dark:text-indigo-400" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-bold text-slate-800 dark:text-white mb-3">
                        @if ($search || $filterByOrders !== 'all')
                            No se encontraron resultados
                        @else
                            No hay clientes aún
                        @endif
                    </h3>
                    <p class="text-slate-600 dark:text-slate-400 mb-6 text-base sm:text-lg">
                        @if ($search || $filterByOrders !== 'all')
                            Intenta con otros criterios de búsqueda
                        @else
                            Comienza registrando tu primer cliente
                        @endif
                    </p>
                    @if (!$search && $filterByOrders === 'all')
                        <button wire:click="create"
                            class="inline-flex items-center px-6 sm:px-8 py-3 sm:py-4 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white font-bold rounded-2xl shadow-lg hover:shadow-2xl hover:scale-105 active:scale-95 transition-all duration-300 min-h-[56px] touch-manipulation">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M12 4v16m8-8H4"></path>
                            </svg>
                            Registrar Primer Cliente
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
                class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="open = false"></div>

            {{-- Panel --}}
            <div class="fixed inset-y-0 right-0 flex max-w-full pl-10">
                <div x-show="open" x-transition:enter="transform transition ease-in-out duration-500"
                    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transform transition ease-in-out duration-500"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                    class="w-screen max-w-md sm:max-w-lg lg:max-w-xl">
                    <div class="flex h-full flex-col bg-white dark:bg-slate-900 shadow-2xl">

                        {{-- Header del Panel --}}
                        <div
                            class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 px-6 py-6 sm:px-8 sm:py-8">
                            <div class="flex items-center justify-between">
                                <h2 class="text-2xl sm:text-3xl font-bold text-white">
                                    {{ $isEditMode ? '✏️ Editar Cliente' : '➕ Nuevo Cliente' }}
                                </h2>
                                <button wire:click="closeSlideOver"
                                    class="text-white hover:text-indigo-100 transition-colors p-2 hover:bg-white/20 rounded-xl min-h-[48px] min-w-[48px] touch-manipulation">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Formulario --}}
                        <form wire:submit.prevent="store" class="flex-1 overflow-y-auto custom-scrollbar">
                            <div class="px-6 py-6 sm:px-8 space-y-6">

                                {{-- Nombre (Obligatorio) --}}
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                        Nombre del Cliente *
                                    </label>
                                    <input type="text" wire:model="name" id="customer-name"
                                        placeholder="Ej: Juan Pérez"
                                        class="w-full px-5 py-4 text-lg bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-indigo-300 dark:focus:ring-indigo-700 focus:border-indigo-500 transition-all duration-300 min-h-[56px] touch-manipulation @error('name') border-red-500 @enderror"
                                        data-kioskboard-type="all" data-kioskboard-placement="bottom">
                                    @error('name')
                                        <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Teléfono --}}
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                        Teléfono (10 dígitos)
                                    </label>
                                    <input type="tel" wire:model="phone" placeholder="3511234567" maxlength="10"
                                        class="w-full px-5 py-4 text-lg bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-indigo-300 dark:focus:ring-indigo-700 focus:border-indigo-500 transition-all duration-300 min-h-[56px] touch-manipulation @error('phone') border-red-500 @enderror"
                                        data-kioskboard-type="numpad" data-kioskboard-placement="bottom">
                                    @error('phone')
                                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Dirección Completa (Opcional) --}}
                                <div class="border-t border-slate-200 dark:border-slate-700 pt-6">
                                    <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-4">
                                        📍 Dirección (Opcional)
                                    </h3>

                                    <div class="space-y-4">
                                        {{-- Calle y Número --}}
                                        <div class="grid grid-cols-2 gap-3">
                                            <div>
                                                <label
                                                    class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                                    Calle
                                                </label>
                                                <input type="text" wire:model="street" placeholder="Av. Principal"
                                                    class="w-full px-4 py-3 text-base bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-300 focus:border-indigo-500 transition-all min-h-[48px] touch-manipulation"
                                                    data-kioskboard-type="all">
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                                    Número
                                                </label>
                                                <input type="text" wire:model="number" placeholder="123"
                                                    class="w-full px-4 py-3 text-base bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-300 focus:border-indigo-500 transition-all min-h-[48px] touch-manipulation"
                                                    data-kioskboard-type="all">
                                            </div>
                                        </div>

                                        {{-- Colonia --}}
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                                Colonia
                                            </label>
                                            <input type="text" wire:model="colony" placeholder="Centro"
                                                class="w-full px-4 py-3 text-base bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-300 focus:border-indigo-500 transition-all min-h-[48px] touch-manipulation"
                                                data-kioskboard-type="all">
                                        </div>

                                        {{-- Ciudad y Estado --}}
                                        <div class="grid grid-cols-2 gap-3">
                                            <div>
                                                <label
                                                    class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                                    Ciudad
                                                </label>
                                                <input type="text" wire:model="city" placeholder="Zamora"
                                                    class="w-full px-4 py-3 text-base bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-300 focus:border-indigo-500 transition-all min-h-[48px] touch-manipulation"
                                                    data-kioskboard-type="all">
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                                    Estado
                                                </label>
                                                <input type="text" wire:model="state" placeholder="Michoacán"
                                                    class="w-full px-4 py-3 text-base bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-300 focus:border-indigo-500 transition-all min-h-[48px] touch-manipulation"
                                                    data-kioskboard-type="all">
                                            </div>
                                        </div>

                                        {{-- C.P. y País --}}
                                        <div class="grid grid-cols-2 gap-3">
                                            <div>
                                                <label
                                                    class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                                    C.P.
                                                </label>
                                                <input type="text" wire:model="zipcode" placeholder="59600"
                                                    maxlength="5"
                                                    class="w-full px-4 py-3 text-base bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-300 focus:border-indigo-500 transition-all min-h-[48px] touch-manipulation @error('zipcode') border-red-500 @enderror"
                                                    data-kioskboard-type="numpad">
                                                @error('zipcode')
                                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            <div>
                                                <label
                                                    class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                                    País
                                                </label>
                                                <input type="text" wire:model="country" placeholder="México"
                                                    class="w-full px-4 py-3 text-base bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-2 focus:ring-indigo-300 focus:border-indigo-500 transition-all min-h-[48px] touch-manipulation"
                                                    data-kioskboard-type="all">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Notas --}}
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                        📝 Notas u Observaciones
                                    </label>
                                    <textarea wire:model="notes" rows="3" placeholder="Información adicional..."
                                        class="w-full px-5 py-4 text-base bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-indigo-300 dark:focus:ring-indigo-700 focus:border-indigo-500 transition-all duration-300 resize-none touch-manipulation"
                                        data-kioskboard-type="all" data-kioskboard-placement="bottom"></textarea>
                                    @error('notes')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>

                            {{-- Footer con Botones --}}
                            <div
                                class="border-t border-slate-200 dark:border-slate-700 px-6 py-6 sm:px-8 bg-slate-50 dark:bg-slate-800/50">
                                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                                    <button type="button" wire:click="closeSlideOver"
                                        class="w-full sm:w-auto px-6 py-4 bg-white dark:bg-slate-800 border-2 border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 font-bold rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-all duration-300 shadow-lg hover:shadow-xl active:scale-95 min-h-[56px] touch-manipulation">
                                        Cancelar
                                    </button>
                                    <button type="submit"
                                        class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white font-bold rounded-xl shadow-lg hover:shadow-2xl hover:scale-105 active:scale-95 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 min-h-[56px] touch-manipulation"
                                        wire:loading.attr="disabled" wire:target="store">
                                        <span wire:loading.remove wire:target="store">
                                            {{ $isEditMode ? '💾 Actualizar' : '✨ Registrar Cliente' }}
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
         PANEL DE DETALLE DEL CLIENTE
    ======================================== --}}
        <div x-data="{ open: @entangle('detailPanelOpen') }" x-show="open" x-cloak class="fixed inset-0 z-50 overflow-hidden"
            @keydown.escape.window="open = false">
            {{-- Overlay --}}
            <div x-show="open" x-transition:enter="transition-opacity ease-linear duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-linear duration-300"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="open = false"></div>

            {{-- Panel --}}
            <div class="fixed inset-y-0 right-0 flex max-w-full pl-10">
                <div x-show="open" x-transition:enter="transform transition ease-in-out duration-500"
                    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transform transition ease-in-out duration-500"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                    class="w-screen max-w-md sm:max-w-lg lg:max-w-2xl">
                    @if ($selectedCustomer)
                        <div class="flex h-full flex-col bg-white dark:bg-slate-900 shadow-2xl">

                            {{-- Header --}}
                            <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 px-6 py-6 sm:px-8">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="w-16 h-16 bg-white rounded-full flex items-center justify-center text-2xl font-bold text-indigo-600">
                                            {{ strtoupper(substr($selectedCustomer->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <h2 class="text-2xl font-bold text-white">{{ $selectedCustomer->name }}
                                            </h2>
                                            @if ($selectedCustomer->phone)
                                                <p class="text-indigo-100">📞 {{ $selectedCustomer->formatted_phone }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                    <button wire:click="closeDetail"
                                        class="text-white hover:text-indigo-100 transition-colors p-2 hover:bg-white/20 rounded-xl min-h-[48px] min-w-[48px]">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {{-- Contenido --}}
                            <div class="flex-1 overflow-y-auto custom-scrollbar p-6 sm:p-8">

                                {{-- Info del Cliente --}}
                                <div
                                    class="bg-gradient-to-br from-slate-50 to-indigo-50 dark:from-slate-800 dark:to-indigo-900/30 rounded-2xl p-6 mb-6">
                                    <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-4">📋 Información
                                    </h3>

                                    @if ($selectedCustomer->full_address !== 'Sin dirección registrada')
                                        <div class="mb-3">
                                            <p class="text-sm text-slate-600 dark:text-slate-400 mb-1">Dirección:</p>
                                            <p class="text-slate-800 dark:text-white">
                                                {{ $selectedCustomer->full_address }}</p>
                                        </div>
                                    @endif

                                    @if ($selectedCustomer->notes)
                                        <div>
                                            <p class="text-sm text-slate-600 dark:text-slate-400 mb-1">Notas:</p>
                                            <p class="text-slate-800 dark:text-white">{{ $selectedCustomer->notes }}
                                            </p>
                                        </div>
                                    @endif
                                </div>

                                {{-- Órdenes --}}
                                <div>
                                    <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-4">
                                        🛒 Historial de Órdenes ({{ $selectedCustomer->orders->count() }})
                                    </h3>

                                    @if ($selectedCustomer->orders->count() > 0)
                                        <div class="space-y-3">
                                            @foreach ($selectedCustomer->orders as $order)
                                                <div
                                                    class="bg-white dark:bg-slate-800 rounded-xl p-4 border-2 border-slate-200 dark:border-slate-700 hover:border-indigo-300 dark:hover:border-indigo-600 transition-all">
                                                    <div class="flex justify-between items-start mb-2">
                                                        <div>
                                                            <p class="font-bold text-slate-800 dark:text-white">
                                                                Orden #{{ $order->id }}
                                                            </p>
                                                            <p class="text-sm text-slate-600 dark:text-slate-400">
                                                                {{ $order->created_at->format('d/m/Y H:i') }}
                                                            </p>
                                                        </div>
                                                        <span
                                                            class="px-3 py-1 rounded-full text-xs font-bold
                                            {{ $order->status === 'Delivered' ? 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300' : 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300' }}">
                                                            {{ $order->status === 'Delivered' ? '✅ Entregada' : '⏳ Pendiente' }}
                                                        </span>
                                                    </div>
                                                    <div class="flex justify-between items-center">
                                                        <span class="text-sm text-slate-600 dark:text-slate-400">
                                                            {{ $order->items }}
                                                            {{ $order->items === 1 ? 'artículo' : 'artículos' }}
                                                        </span>
                                                        <span
                                                            class="text-lg font-bold text-indigo-600 dark:text-indigo-400">
                                                            ${{ number_format($order->total, 2) }}
                                                        </span>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-center py-8 bg-slate-50 dark:bg-slate-800 rounded-xl">
                                            <p class="text-slate-600 dark:text-slate-400">
                                                Este cliente aún no tiene órdenes registradas
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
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
                        KioskBoard.run('[data-kioskboard-type]', {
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
                        const eventData = Array.isArray(data) ? data[0] : data;
                        showNotification(
                            eventData.message || 'Notificación',
                            eventData.type || 'info',
                            3000
                        );
                    });

                    // =====================================
                    // FUNCIÓN DE NOTIFICACIONES
                    // =====================================
                    function showNotification(message, type) {
                        const toast = document.createElement('div');
                        const icons = {
                            success: '✅',
                            error: '❌',
                            warning: '⚠️',
                            info: 'ℹ️'
                        };

                        toast.className = `fixed top-4 right-4 z-50 px-6 py-4 rounded-xl shadow-2xl text-white font-bold transform transition-all duration-300 ${
                    type === 'success' ? 'bg-gradient-to-r from-green-500 to-green-600' : 
                    type === 'error' ? 'bg-gradient-to-r from-red-500 to-red-600' :
                    type === 'warning' ? 'bg-gradient-to-r from-yellow-500 to-yellow-600' :
                    'bg-gradient-to-r from-blue-500 to-blue-600'
                }`;

                        toast.innerHTML = `
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">${icons[type] || icons.info}</span>
                        <span>${message}</span>
                    </div>
                `;

                        document.body.appendChild(toast);

                        setTimeout(() => {
                            toast.style.transform = 'translateX(400px)';
                            toast.style.opacity = '0';
                            setTimeout(() => toast.remove(), 300);
                        }, 3000);
                    }

                    // =====================================
                    // ACTUALIZAR KIOSKBOARD EN LIVEWIRE UPDATE
                    // =====================================
                    Livewire.hook('message.processed', (message, component) => {
                        if (typeof KioskBoard !== 'undefined') {
                            KioskBoard.merge();
                        }
                    });
                });
            </script>
        @endpush
    </div>
</div>
