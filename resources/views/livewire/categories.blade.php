<div>
    <div
        class="min-h-screen bg-gradient-to-br from-slate-50 via-indigo-50 to-purple-50 dark:from-slate-900 dark:via-indigo-950 dark:to-purple-950">

        {{-- ========================================
         HEADER CON ESTADÍSTICAS
    ======================================== --}}
        <div
            class="sticky-header top-0  bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl border-b border-indigo-100 dark:border-indigo-900/50 shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">

                {{-- Header Principal --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
                    <div>
                        <h1
                            class="text-3xl sm:text-4xl font-bold bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">
                            📦 Categorías
                        </h1>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                            Gestiona tus categorías de productos
                        </p>
                    </div>

                    {{-- Botón Crear Nueva Categoría --}}
                    <button wire:click="create"
                        class="group relative inline-flex items-center justify-center px-6 sm:px-8 py-3 sm:py-4 font-bold text-white transition-all duration-300 ease-out bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-2xl shadow-lg hover:shadow-2xl hover:scale-105 active:scale-95 touch-manipulation min-h-[56px]">
                        <span
                            class="absolute inset-0 w-full h-full bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                        <svg class="w-6 h-6 mr-2 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        <span class="relative z-10 text-base sm:text-lg">Nueva Categoría</span>
                    </button>
                </div>

                {{-- Estadísticas Grid --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    {{-- Total Categorías --}}
                    <div
                        class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl sm:rounded-2xl p-4 shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-indigo-100 text-xs sm:text-sm font-medium">Total</p>
                                <p class="text-white text-2xl sm:text-3xl font-bold mt-1">
                                    {{ $this->stats['total_categories'] }}</p>
                            </div>
                            <div class="bg-white/20 rounded-xl p-2 sm:p-3">
                                <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Total Productos --}}
                    <div
                        class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl sm:rounded-2xl p-4 shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-purple-100 text-xs sm:text-sm font-medium">Productos</p>
                                <p class="text-white text-2xl sm:text-3xl font-bold mt-1">
                                    {{ $this->stats['total_products'] }}</p>
                            </div>
                            <div class="bg-white/20 rounded-xl p-2 sm:p-3">
                                <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- Con Productos --}}
                    <div
                        class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl sm:rounded-2xl p-4 shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-green-100 text-xs sm:text-sm font-medium">Activas</p>
                                <p class="text-white text-2xl sm:text-3xl font-bold mt-1">
                                    {{ $this->stats['categories_with_products'] }}</p>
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

                    {{-- Sin Productos --}}
                    <div
                        class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl sm:rounded-2xl p-4 shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-orange-100 text-xs sm:text-sm font-medium">Vacías</p>
                                <p class="text-white text-2xl sm:text-3xl font-bold mt-1">
                                    {{ $this->stats['categories_without_products'] }}</p>
                            </div>
                            <div class="bg-white/20 rounded-xl p-2 sm:p-3">
                                <svg class="w-6 h-6 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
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
                            placeholder="🔍 Buscar categorías..."
                            class="w-full px-6 py-4 sm:py-5 pl-14 pr-12 text-base sm:text-lg bg-white dark:bg-slate-800 border-2 border-indigo-200 dark:border-indigo-800 rounded-2xl focus:ring-4 focus:ring-indigo-300 dark:focus:ring-indigo-700 focus:border-indigo-500 transition-all duration-300 shadow-lg hover:shadow-xl min-h-[56px] touch-manipulation"
                            data-kioskboard-type="all" data-kioskboard-placement="bottom">
                        <svg class="absolute left-5 top-1/2 transform -translate-y-1/2 w-6 h-6 text-indigo-400"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        @if ($search)
                            <button wire:click="clearSearch"
                                class="absolute right-5 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors p-2">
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
         GRID DE CATEGORÍAS (CARDS)
    ======================================== --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

            @if ($categories->count() > 0)
                {{-- @json($categories) --}}
                {{-- Grid Responsive de Cards --}}
                <div id="categories-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6"
                    wire:sortable="updateOrder">
                    @foreach ($categories as $category)
                        <div wire:key="category-{{ $category->id }}" wire:sortable.item="{{ $category->id }}"
                            class="group relative bg-white dark:bg-slate-800 rounded-2xl sm:rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-indigo-300 dark:hover:border-indigo-600 hover:scale-105 cursor-move">
                            {{-- Handle de Drag (visible en hover) --}}
                            <div wire:sortable.handle
                                class="absolute top-3 left-3 z-20 bg-indigo-600 text-white p-2 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 cursor-grab active:cursor-grabbing shadow-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 8h16M4 16h16"></path>
                                </svg>
                            </div>

                            {{-- Badge de Productos --}}
                            <div
                                class="absolute top-3 right-3 z-20 bg-gradient-to-r from-purple-600 to-pink-600 text-white px-3 py-1.5 rounded-full text-xs sm:text-sm font-bold shadow-lg">
                                {{ $category->products_count }} productos
                            </div>

                            {{-- Imagen de Categoría con Lazy Loading --}}
                            <div
                                class="relative h-48 sm:h-56 overflow-hidden bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-900 dark:to-purple-900">
                                <img src="{{ $category->img }}" alt="{{ $category->name }}"
                                    title="{{ $category->img }}"
                                    class="lazy w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                    loading="lazy">
                                {{-- Overlay con acciones (visible en hover) --}}
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end justify-center pb-6 gap-3">
                                    {{-- Botón Editar --}}
                                    <button wire:click="edit({{ $category->id }})"
                                        class="transform translate-y-8 group-hover:translate-y-0 transition-transform duration-300 bg-indigo-600 hover:bg-indigo-700 text-white p-3 sm:p-4 rounded-xl shadow-lg hover:shadow-2xl active:scale-95 min-h-[56px] min-w-[56px] touch-manipulation"
                                        title="Editar">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>
                                        </svg>
                                    </button>

                                    {{-- Botón Eliminar (solo si no tiene productos) --}}
                                    @if ($category->products_count === 0)
                                        <button wire:click="delete({{ $category->id }})"
                                            wire:confirm="¿Estás seguro de eliminar esta categoría?"
                                            class="transform translate-y-8 group-hover:translate-y-0 transition-transform duration-300 delay-75 bg-red-600 hover:bg-red-700 text-white p-3 sm:p-4 rounded-xl shadow-lg hover:shadow-2xl active:scale-95 min-h-[56px] min-w-[56px] touch-manipulation"
                                            title="Eliminar">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                        </button>
                                    @else
                                        <div class="transform translate-y-8 group-hover:translate-y-0 transition-transform duration-300 delay-75 bg-slate-600 text-white p-3 sm:p-4 rounded-xl shadow-lg opacity-50 cursor-not-allowed min-h-[56px] min-w-[56px]"
                                            title="No se puede eliminar (tiene productos)">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                                </path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Info de Categoría --}}
                            <div class="p-5 sm:p-6">
                                <h3
                                    class="text-xl sm:text-2xl font-bold text-slate-800 dark:text-white mb-2 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                    {{ $category->name }}
                                </h3>
                                <div class="flex items-center text-sm text-slate-600 dark:text-slate-400">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                        </path>
                                    </svg>
                                    <span>Orden #{{ $loop->iteration }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Paginación --}}
                <div class="mt-8">
                    {{ $categories->links() }}
                </div>
            @else
                {{-- Estado Vacío --}}
                <div class="text-center py-16 sm:py-20">
                    <div
                        class="inline-block p-8 bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-900 dark:to-purple-900 rounded-full mb-6">
                        <svg class="w-20 h-20 sm:w-24 sm:h-24 text-indigo-600 dark:text-indigo-400" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-2xl sm:text-3xl font-bold text-slate-800 dark:text-white mb-3">
                        @if ($search)
                            No se encontraron resultados
                        @else
                            No hay categorías aún
                        @endif
                    </h3>
                    <p class="text-slate-600 dark:text-slate-400 mb-6 text-base sm:text-lg">
                        @if ($search)
                            Intenta con otro término de búsqueda
                        @else
                            Comienza creando tu primera categoría
                        @endif
                    </p>
                    @if (!$search)
                        <button wire:click="create"
                            class="inline-flex items-center px-6 sm:px-8 py-3 sm:py-4 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white font-bold rounded-2xl shadow-lg hover:shadow-2xl hover:scale-105 active:scale-95 transition-all duration-300 min-h-[56px] touch-manipulation">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M12 4v16m8-8H4"></path>
                            </svg>
                            Crear Primera Categoría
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
                                    {{ $isEditMode ? '✏️ Editar Categoría' : '➕ Nueva Categoría' }}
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
                        <form wire:submit.prevent="store" class="flex-1 overflow-y-auto">
                            <div class="px-6 py-6 sm:px-8 space-y-6">

                                {{-- Campo: Nombre --}}
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                        Nombre de la Categoría *
                                    </label>
                                    <input type="text" wire:model="name" id="category-name"
                                        placeholder="Ej: Pizzas, Hamburguesas..."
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

                                {{-- Campo: Imagen --}}
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                        Imagen {{ $isEditMode ? '(Opcional)' : '*' }}
                                    </label>

                                    {{-- Preview de Imagen Actual (en edición) --}}
                                    @if ($isEditMode && $selected_id)
                                        @php
                                            $currentCategory = \App\Models\Category::find($selected_id);
                                        @endphp
                                        @if ($currentCategory && $currentCategory->image)
                                            <div class="mb-4 relative group">
                                                <img src="{{ $currentCategory->img }}" alt="Imagen actual"
                                                    class="w-full h-64 object-cover rounded-2xl shadow-lg">
                                                <div
                                                    class="absolute inset-0 bg-black/50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                                    <p class="text-white font-medium">Imagen actual</p>
                                                </div>
                                            </div>
                                        @endif
                                    @endif

                                    {{-- Input de Archivo --}}
                                    <div class="relative">
                                        <input type="file" wire:model="photo" id="photo-input" accept="image/*"
                                            class="hidden">
                                        <label for="photo-input"
                                            class="flex flex-col items-center justify-center w-full h-48 border-3 border-dashed border-indigo-300 dark:border-indigo-700 rounded-2xl cursor-pointer bg-slate-50 dark:bg-slate-800 hover:bg-indigo-50 dark:hover:bg-indigo-900/30 transition-all duration-300 group min-h-[192px] touch-manipulation">
                                            <div class="flex flex-col items-center justify-center py-6">
                                                @if ($photo)
                                                    <svg class="w-16 h-16 text-green-500 mb-3 animate-bounce"
                                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    <p class="text-lg font-bold text-green-600 dark:text-green-400">
                                                        Imagen seleccionada</p>
                                                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                                                        {{ $photo->getClientOriginalName() }}</p>
                                                @else
                                                    <svg class="w-16 h-16 text-indigo-400 mb-3 group-hover:scale-110 transition-transform duration-300"
                                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                                        </path>
                                                    </svg>
                                                    <p
                                                        class="text-base font-bold text-slate-700 dark:text-slate-300 mb-1">
                                                        Toca para subir imagen
                                                    </p>
                                                    <p class="text-sm text-slate-500 dark:text-slate-400">
                                                        PNG, JPG, GIF (Max. 2MB)
                                                    </p>
                                                @endif
                                            </div>
                                        </label>
                                    </div>

                                    @error('photo')
                                        <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror

                                    {{-- Preview de Nueva Imagen --}}
                                    @if ($photo)
                                        <div class="mt-4">
                                            <p class="text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">
                                                Vista previa:</p>
                                            <img src="{{ $photo->temporaryUrl() }}" alt="Preview"
                                                class="w-full h-64 object-cover rounded-2xl shadow-lg">
                                        </div>
                                    @endif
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
                                            {{ $isEditMode ? '💾 Actualizar' : '✨ Crear Categoría' }}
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
         SCRIPTS
    ======================================== --}}
        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function() {

                    // =====================================
                    // LAZY LOADING DE IMÁGENES [ te lo dejo como tarea :) ]
                    // =====================================


                    // =====================================
                    // KIOSKBOARD INTEGRATION
                    // =====================================
                    if (typeof KioskBoard !== 'undefined') {
                        KioskBoard.run('.kioskboard-input, [data-kioskboard-type]', {
                            theme: 'flat',
                            capsLockActive: false,
                            allowRealKeyboard: true,
                            allowMobileKeyboard: true,
                            keysArrayOfObjects: null,
                            keysJsonUrl: null,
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

                        // Puedes usar tu librería de notificaciones favorita aquí
                        // Ejemplo con alert nativo (reemplazar con Toast/SweetAlert2/etc)
                        if (type === 'success') {
                            showToast('✅ ' + message, 'success');
                        } else if (type === 'error') {
                            showToast('❌ ' + message, 'error');
                        }
                    });

                    // =====================================
                    // FUNCIÓN DE TOAST (PERSONALIZABLE)
                    // =====================================
                    function showToast(message, type) {
                        // Implementación básica - reemplazar con tu librería preferida
                        const toast = document.createElement('div');
                        toast.className = `fixed top-4 right-4 z-[9999] px-6 py-4 rounded-xl shadow-2xl text-white font-bold transform transition-all duration-300 ${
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
