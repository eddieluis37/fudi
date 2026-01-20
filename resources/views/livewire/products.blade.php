<div>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">

        {{-- ========================================
         HEADER: 6 ESTADÍSTICAS
         Mobile: 1 col | Tablet: 2 cols | Desktop: 3 cols
         Touch targets: 56px mínimo
    ========================================= --}}
        <div class="sticky top-0 z-40 bg-white/80 backdrop-blur-lg shadow-lg border-b border-indigo-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

                {{-- Título principal --}}
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h1
                            class="text-3xl font-bold bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">
                            Productos
                        </h1>
                        <p class="text-sm text-gray-600 mt-1">Gestión completa del catálogo</p>
                    </div>

                    {{-- Botón crear producto (touch-optimized: 56px) --}}
                    <button wire:click="create"
                        class="h-14 px-6 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-2xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 flex items-center gap-2 touch-manipulation">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span class="hidden sm:inline">Nuevo Producto</span>
                    </button>
                </div>

                {{-- Grid de estadísticas --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                    {{-- 1. Total Productos (Indigo) --}}
                    <div
                        class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-indigo-100 text-sm font-medium">Total Productos</p>
                                <p class="text-3xl font-bold mt-2">{{ $this->stats['total_products'] }}</p>
                            </div>
                            <div class="bg-white/20 rounded-xl p-3">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Total Categorías (Purple) --}}
                    <div
                        class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-purple-100 text-sm font-medium">Categorías Activas</p>
                                <p class="text-3xl font-bold mt-2">{{ $this->stats['total_categories'] }}</p>
                            </div>
                            <div class="bg-white/20 rounded-xl p-3">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- 3. Stock Bajo (Orange) --}}
                    <div
                        class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-orange-100 text-sm font-medium">Stock Bajo</p>
                                <p class="text-3xl font-bold mt-2">{{ $this->stats['low_stock'] }}</p>
                            </div>
                            <div class="bg-white/20 rounded-xl p-3">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- 4. Agotados (Red) --}}
                    <div
                        class="bg-gradient-to-br from-red-500 to-red-600 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-red-100 text-sm font-medium">Agotados</p>
                                <p class="text-3xl font-bold mt-2">{{ $this->stats['out_of_stock'] }}</p>
                            </div>
                            <div class="bg-white/20 rounded-xl p-3">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- 5. Valor Inventario (Green) --}}
                    <div
                        class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-green-100 text-sm font-medium">Valor Inventario</p>
                                <p class="text-3xl font-bold mt-2">
                                    ${{ number_format($this->stats['inventory_value'], 2) }}</p>
                            </div>
                            <div class="bg-white/20 rounded-xl p-3">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    {{-- 6. Producto Estrella (Pink con imagen) --}}
                    @if ($this->stats['best_seller'])
                        <div
                            class="bg-gradient-to-br from-pink-500 to-pink-600 rounded-2xl p-6 text-white shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                            <div class="flex items-center gap-4">
                                <img src="{{ $this->stats['best_seller']->img }}"
                                    alt="{{ $this->stats['best_seller']->name }}"
                                    class="w-16 h-16 rounded-xl object-cover border-2 border-white/50 shadow-lg"
                                    loading="lazy">
                                <div class="flex-1 min-w-0">
                                    <p class="text-pink-100 text-sm font-medium">Producto Estrella</p>
                                    <p class="text-lg font-bold truncate mt-1">{{ $this->stats['best_seller']->name }}
                                    </p>
                                    <p class="text-sm text-pink-100 mt-1">{{ $this->stats['best_seller_quantity'] }}
                                        vendidos</p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="bg-gradient-to-br from-pink-500 to-pink-600 rounded-2xl p-6 text-white shadow-lg">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-pink-100 text-sm font-medium">Producto Estrella</p>
                                    <p class="text-lg font-bold mt-2">Sin ventas aún</p>
                                </div>
                                <div class="bg-white/20 rounded-xl p-3">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- ========================================
         BARRA DE BÚSQUEDA Y FILTROS
         Touch-optimized con Kioskboard
    ========================================= --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

            {{-- Búsqueda con Kioskboard --}}
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <div class="relative">
                    <input type="text" wire:model.live.debounce.300ms="search" data-kioskboard-type="keyboard"
                        data-kioskboard-placement="bottom" placeholder="Buscar por nombre, código o categoría..."
                        class="w-full h-14 pl-12 pr-4 text-lg border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200 transition-all duration-200 touch-manipulation">
                    <svg class="w-6 h-6 text-gray-400 absolute left-4 top-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>

                    {{-- Indicador de búsqueda activa --}}
                    @if ($search)
                        <button wire:click="$set('search', '')"
                            class="absolute right-4 top-4 text-gray-400 hover:text-red-500 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    @endif
                </div>
            </div>

            {{-- Filtros --}}
            <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">

                    {{-- Filtro por Categoría --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Categoría</label>
                        <select wire:model.live="filterByCategory"
                            class="w-full h-14 px-4 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 transition-all duration-200 touch-manipulation">
                            <option value="all">Todas las categorías</option>
                            @foreach ($this->categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filtro por Stock (Botones) --}}
                    <div class="lg:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Estado de Stock</label>
                        <div class="flex gap-2">
                            <button wire:click="$set('filterByStock', 'all')"
                                class="flex-1 h-14 px-4 rounded-xl font-semibold transition-all duration-200 touch-manipulation
                                {{ $filterByStock === 'all'
                                    ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg'
                                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                                Todos
                            </button>
                            <button wire:click="$set('filterByStock', 'low_stock')"
                                class="flex-1 h-14 px-4 rounded-xl font-semibold transition-all duration-200 touch-manipulation
                                {{ $filterByStock === 'low_stock'
                                    ? 'bg-gradient-to-r from-orange-500 to-orange-600 text-white shadow-lg'
                                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                                Stock Bajo
                            </button>
                            <button wire:click="$set('filterByStock', 'out_of_stock')"
                                class="flex-1 h-14 px-4 rounded-xl font-semibold transition-all duration-200 touch-manipulation
                                {{ $filterByStock === 'out_of_stock'
                                    ? 'bg-gradient-to-r from-red-500 to-red-600 text-white shadow-lg'
                                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                                Agotados
                            </button>
                        </div>
                    </div>

                    {{-- Filtro por Rango de Precios --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Rango de Precio</label>
                        <div class="flex gap-2">
                            <input type="number" wire:model="minPriceFilter" placeholder="Min"
                                class="w-1/2 h-14 px-3 border-2 border-gray-200 rounded-xl focus:border-green-500 focus:ring-4 focus:ring-green-200 transition-all duration-200 touch-manipulation">
                            <input type="number" wire:model="maxPriceFilter" placeholder="Max"
                                class="w-1/2 h-14 px-3 border-2 border-gray-200 rounded-xl focus:border-green-500 focus:ring-4 focus:ring-green-200 transition-all duration-200 touch-manipulation">
                        </div>
                    </div>

                </div>

                {{-- Botones de acción de filtros --}}
                <div class="flex gap-3 mt-4">
                    <button wire:click="applyPriceFilter"
                        class="h-12 px-6 bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 touch-manipulation">
                        Aplicar Filtros
                    </button>
                    <button wire:click="clearFilters"
                        class="h-12 px-6 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl transition-all duration-200 touch-manipulation">
                        Limpiar
                    </button>
                </div>
            </div>

            {{-- ========================================
             GRID DE PRODUCTOS (Cards)
             Mobile: 1 col | Tablet: 2 cols | Desktop: 4 cols
        ========================================= --}}
            @if ($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    @foreach ($products as $product)
                        <div
                            class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transform hover:scale-105 transition-all duration-300 overflow-hidden group">

                            {{-- Imagen del producto con lazy loading --}}
                            <div class="relative h-48 bg-gradient-to-br from-gray-100 to-gray-200 overflow-hidden">
                                <img data-src="{{ $product->img }}" alt="{{ $product->name }}"
                                    class="lazy-image w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                    loading="lazy">

                                {{-- Badge de categoría (top-left) --}}
                                <div class="absolute top-3 left-3">
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-purple-500 to-pink-500 text-white shadow-lg">
                                        {{ $product->category->name }}
                                    </span>
                                </div>

                                {{-- Badge de stock (top-right) --}}
                                <div class="absolute top-3 right-3">
                                    @if ($product->stock === 0)
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-500 text-white shadow-lg">
                                            Agotado
                                        </span>
                                    @elseif($product->stock <= $product->minstock)
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-orange-500 text-white shadow-lg">
                                            Stock Bajo
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-500 text-white shadow-lg">
                                            Disponible
                                        </span>
                                    @endif
                                </div>

                                {{-- Badge de oferta (bottom-right) --}}
                                @if ($product->has_offer)
                                    <div class="absolute bottom-3 right-3">
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-yellow-400 to-orange-500 text-white shadow-lg animate-pulse">
                                            -{{ $product->discount_percentage }}% OFF
                                        </span>
                                    </div>
                                @endif
                            </div>

                            {{-- Contenido de la card --}}
                            <div class="p-5">

                                {{-- Código del producto --}}
                                <p class="text-xs font-mono text-gray-500 mb-2">COD: {{ $product->code }}</p>

                                {{-- Nombre del producto --}}
                                <h3 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2 min-h-[3.5rem]">
                                    {{ $product->name }}
                                </h3>

                                {{-- Precios --}}
                                <div class="mb-4">
                                    @if ($product->has_offer)
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="text-sm text-gray-400 line-through">${{ number_format($product->price, 2) }}</span>
                                            <span
                                                class="text-2xl font-bold text-pink-600">${{ number_format($product->price2, 2) }}</span>
                                        </div>
                                    @else
                                        <span
                                            class="text-2xl font-bold text-indigo-600">${{ number_format($product->price, 2) }}</span>
                                    @endif
                                </div>

                                {{-- Stock actual vs mínimo --}}
                                <div class="flex items-center justify-between mb-4 p-3 bg-gray-50 rounded-xl">
                                    <span class="text-sm text-gray-600">Stock:</span>
                                    <span
                                        class="text-sm font-bold {{ $product->stock <= $product->minstock ? 'text-red-600' : 'text-green-600' }}">
                                        {{ $product->stock }} / {{ $product->minstock }} mín
                                    </span>
                                </div>

                                {{-- Botones de acción (touch-optimized: 56px) --}}
                                <div class="grid grid-cols-3 gap-2">
                                    <button wire:click="viewDetail({{ $product->id }})"
                                        class="h-14 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-xl flex items-center justify-center shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 touch-manipulation"
                                        title="Ver detalles">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>

                                    <button wire:click="edit({{ $product->id }})"
                                        class="h-14 bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white rounded-xl flex items-center justify-center shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 touch-manipulation"
                                        title="Editar">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>

                                    <button wire:click="delete({{ $product->id }})"
                                        wire:confirm="¿Eliminar {{ $product->name }}? Esta acción no se puede deshacer."
                                        class="h-14 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white rounded-xl flex items-center justify-center shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 touch-manipulation"
                                        title="Eliminar">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Paginación --}}
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    {{ $products->links() }}
                </div>
            @else
                {{-- Estado vacío --}}
                <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
                    <div
                        class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">No se encontraron productos</h3>
                    <p class="text-gray-600 mb-6">
                        @if ($search || $filterByCategory !== 'all' || $filterByStock !== 'all')
                            Intenta ajustar los filtros de búsqueda
                        @else
                            Comienza creando tu primer producto
                        @endif
                    </p>
                    @if ($search || $filterByCategory !== 'all' || $filterByStock !== 'all')
                        <button wire:click="clearFilters"
                            class="h-14 px-8 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 touch-manipulation">
                            Limpiar Filtros
                        </button>
                    @else
                        <button wire:click="create"
                            class="h-14 px-8 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 touch-manipulation">
                            Crear Primer Producto
                        </button>
                    @endif
                </div>
            @endif
        </div>

        {{-- ========================================
         SLIDE-OVER PANEL: FORMULARIO
         Galería de hasta 6 imágenes
    ========================================= --}}
        @if ($slideOverOpen)
            <div x-data="{ show: @entangle('slideOverOpen') }" x-show="show" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 overflow-hidden" style="display: none;">

                {{-- Backdrop --}}
                <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" wire:click="closeSlideOver"></div>

                {{-- Panel --}}
                <div class="absolute inset-y-0 right-0 max-w-full flex">
                    <div x-show="show" x-transition:enter="transform transition ease-out duration-300"
                        x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                        x-transition:leave="transform transition ease-in duration-200"
                        x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                        class="w-screen max-w-2xl">

                        <div class="h-full flex flex-col bg-white shadow-2xl overflow-y-auto">

                            {{-- Header del formulario --}}
                            <div
                                class="sticky top-0 z-10 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 px-6 py-6 shadow-lg">
                                <div class="flex items-center justify-between">
                                    <h2 class="text-2xl font-bold text-white">
                                        {{ $isEditMode ? 'Editar Producto' : 'Nuevo Producto' }}
                                    </h2>
                                    <button wire:click="closeSlideOver"
                                        class="h-12 w-12 rounded-xl bg-white/20 hover:bg-white/30 text-white flex items-center justify-center transition-all duration-200 touch-manipulation">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {{-- Formulario --}}
                            <div class="flex-1 px-6 py-6 space-y-6">

                                {{-- Nombre * --}}
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Nombre del Producto *
                                    </label>
                                    <input type="text" wire:model="name" data-kioskboard-type="keyboard"
                                        data-kioskboard-placement="bottom" placeholder="Ej: Pizza Hawaiana"
                                        class="w-full h-14 px-4 border-2 text-gray-900 rounded-xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200 transition-all duration-200 touch-manipulation
                                        @error('name') border-red-500 @else border-gray-200 @enderror">
                                    @error('name')
                                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Código * --}}
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Código del Producto *
                                    </label>
                                    <input type="text" wire:model="code" data-kioskboard-type="keyboard"
                                        data-kioskboard-placement="bottom" placeholder="Ej: PIZZA-001"
                                        class="w-full h-14 px-4 border-2 text-gray-900 rounded-xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 transition-all duration-200 touch-manipulation
                                        @error('code') border-red-500 @else border-gray-200 @enderror">
                                    @error('code')
                                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Categoría * --}}
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Categoría *
                                    </label>
                                    <select wire:model="category_id"
                                        class="w-full h-14 px-4 border-2 text-gray-900 rounded-xl focus:border-pink-500 focus:ring-4 focus:ring-pink-200 transition-all duration-200 touch-manipulation
                                        @error('category_id') border-red-500 @else border-gray-200 @enderror">
                                        <option value="">Selecciona una categoría</option>
                                        @foreach ($this->categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Grid: Costo y Precios --}}
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                                    {{-- Costo * --}}
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            Costo *
                                        </label>
                                        <input type="number" wire:model="cost" step="0.01" min="0"
                                            placeholder="0.00"
                                            class="w-full h-14 px-4 border-2 text-gray-900 rounded-xl focus:border-green-500 focus:ring-4 focus:ring-green-200 transition-all duration-200 touch-manipulation
                                            @error('cost') border-red-500 @else border-gray-200 @enderror">
                                        @error('cost')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Precio * --}}
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            Precio *
                                        </label>
                                        <input type="number" wire:model="price" step="0.01" min="0"
                                            placeholder="0.00"
                                            class="w-full h-14 px-4 border-2 text-gray-900 rounded-xl focus:border-green-500 focus:ring-4 focus:ring-green-200 transition-all duration-200 touch-manipulation
                                            @error('price') border-red-500 @else border-gray-200 @enderror">
                                        @error('price')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Precio Oferta * --}}
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            Precio Oferta *
                                        </label>
                                        <input type="number" wire:model="price2" step="0.01" min="0"
                                            placeholder="0.00"
                                            class="w-full h-14 px-4 border-2 text-gray-900 rounded-xl focus:border-green-500 focus:ring-4 focus:ring-green-200 transition-all duration-200 touch-manipulation
                                            @error('price2') border-red-500 @else border-gray-200 @enderror">
                                        @error('price2')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Grid: Stock --}}
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                                    {{-- Stock * --}}
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            Stock Actual *
                                        </label>
                                        <input type="number" wire:model="stock" min="0" placeholder="0"
                                            class="w-full h-14 px-4 border-2 text-gray-900 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-200 touch-manipulation
                                            @error('stock') border-red-500 @else border-gray-200 @enderror">
                                        @error('stock')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    {{-- Stock Mínimo * --}}
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            Stock Mínimo *
                                        </label>
                                        <input type="number" wire:model="minstock" min="0" placeholder="0"
                                            class="w-full h-14 px-4 border-2 text-gray-900 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-200 touch-manipulation
                                            @error('minstock') border-red-500 @else border-gray-200 @enderror">
                                        @error('minstock')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Galería de Imágenes (hasta 6) --}}
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Galería de Imágenes (Máximo 6) *
                                    </label>

                                    {{-- Upload de nuevas imágenes --}}
                                    <div class="mb-4">
                                        <label
                                            class="block w-full h-32 border-2 border-dashed border-gray-300 rounded-xl hover:border-indigo-500 transition-all duration-200 cursor-pointer bg-gray-50 hover:bg-indigo-50">
                                            <input type="file" wire:model="gallery" multiple accept="image/*"
                                                class="hidden">
                                            <div
                                                class="h-full flex flex-col items-center justify-center text-gray-600">
                                                <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                                </svg>
                                                <p class="text-sm font-semibold">Haz clic para subir imágenes</p>
                                                <p class="text-xs text-gray-500 mt-1">PNG, JPG, WEBP hasta 2MB</p>
                                            </div>
                                        </label>
                                        @error('gallery.*')
                                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    {{-- Preview de imágenes existentes --}}
                                    @if (count($existingImages) > 0)
                                        <div class="mb-4">
                                            <p class="text-sm font-medium text-gray-700 mb-3">Imágenes actuales
                                                ({{ count($existingImages) }})</p>
                                            <div class="grid grid-cols-3 gap-3">
                                                @foreach ($existingImages as $img)
                                                    <div class="relative group">
                                                        <img src="{{ $img['url'] }}" alt="Imagen existente"
                                                            class="w-full h-24 object-cover rounded-xl border-2 border-gray-200">
                                                        <button wire:click="removeExistingImage({{ $img['id'] }})"
                                                            type="button"
                                                            class="absolute top-2 right-2 h-8 w-8 bg-red-500 hover:bg-red-600 text-white rounded-lg flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-200 touch-manipulation">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Preview de nuevas imágenes --}}
                                    @if ($gallery && count($gallery) > 0)
                                        <div>
                                            <p class="text-sm font-medium text-gray-700 mb-3">Nuevas imágenes
                                                ({{ count($gallery) }})</p>
                                            <div class="grid grid-cols-3 gap-3">
                                                @foreach ($gallery as $index => $photo)
                                                    <div class="relative">
                                                        <img src="{{ $photo->temporaryUrl() }}" alt="Preview"
                                                            class="w-full h-24 object-cover rounded-xl border-2 border-indigo-200">
                                                        <div
                                                            class="absolute top-2 left-2 bg-indigo-500 text-white text-xs font-bold px-2 py-1 rounded-lg">
                                                            {{ $index + 1 }}
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Contador de imágenes --}}
                                    <div class="mt-3 p-3 bg-indigo-50 rounded-xl">
                                        <p class="text-sm text-indigo-700">
                                            <span class="font-bold">
                                                {{ count($existingImages) + count($gallery ?? []) - count($imagesToDelete ?? []) }}
                                            </span>
                                            de 6 imágenes
                                        </p>
                                    </div>
                                </div>

                            </div>

                            {{-- Footer con botones de acción --}}
                            <div class="sticky bottom-0 bg-gray-50 px-6 py-6 border-t border-gray-200 flex gap-3">
                                <button wire:click="closeSlideOver" type="button"
                                    class="flex-1 h-14 px-6 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold rounded-xl transition-all duration-200 touch-manipulation">
                                    Cancelar
                                </button>
                                <button wire:click="store" type="button" wire:loading.attr="disabled"
                                    class="flex-1 h-14 px-6 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed touch-manipulation">
                                    <span wire:loading.remove wire:target="store">
                                        {{ $isEditMode ? 'Actualizar' : 'Guardar' }}
                                    </span>
                                    <span wire:loading wire:target="store"
                                        class="flex items-center justify-center gap-2">
                                        <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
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
                    </div>
                </div>
            </div>
        @endif

        {{-- ========================================
         PANEL DE DETALLE
         Galería completa + Historial de ventas
    ========================================= --}}
        @if ($detailPanelOpen && $selectedProduct)
            <div x-data="{ show: @entangle('detailPanelOpen') }" x-show="show" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 overflow-hidden" style="display: none;">

                {{-- Backdrop --}}
                <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" wire:click="closeDetail"></div>

                {{-- Panel --}}
                <div class="absolute inset-y-0 right-0 max-w-full flex">
                    <div x-show="show" x-transition:enter="transform transition ease-out duration-300"
                        x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                        x-transition:leave="transform transition ease-in duration-200"
                        x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                        class="w-screen max-w-3xl">

                        <div class="h-full flex flex-col bg-white shadow-2xl overflow-y-auto">

                            {{-- Header del detalle --}}
                            <div
                                class="sticky top-0 z-10 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 px-6 py-6 shadow-lg">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex items-start gap-4 flex-1 min-w-0">
                                        <img src="{{ $selectedProduct->img }}" alt="{{ $selectedProduct->name }}"
                                            class="w-20 h-20 rounded-xl object-cover border-2 border-white/50 shadow-lg flex-shrink-0">
                                        <div class="flex-1 min-w-0">
                                            <h2 class="text-2xl font-bold text-white mb-2">
                                                {{ $selectedProduct->name }}</h2>
                                            <div class="flex flex-wrap gap-2">
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-white/20 text-white">
                                                    {{ $selectedProduct->category->name }}
                                                </span>
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-white/20 text-white">
                                                    COD: {{ $selectedProduct->code }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <button wire:click="closeDetail"
                                        class="h-12 w-12 rounded-xl bg-white/20 hover:bg-white/30 text-white flex items-center justify-center transition-all duration-200 touch-manipulation flex-shrink-0">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {{-- Contenido del detalle --}}
                            <div class="flex-1 p-6 space-y-6">

                                {{-- Galería completa --}}
                                @if ($selectedProduct->images->count() > 0)
                                    <div>
                                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            Galería de Imágenes ({{ $selectedProduct->images->count() }})
                                        </h3>
                                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                                            @foreach ($selectedProduct->images as $image)
                                                <div
                                                    class="relative group cursor-pointer rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300">
                                                    <img src="{{ asset('storage/products/' . $image->file) }}"
                                                        alt="Imagen del producto"
                                                        class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-500"
                                                        loading="lazy">
                                                    <div
                                                        class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center pb-4">
                                                        <span class="text-white text-sm font-semibold">Ver
                                                            imagen</span>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                {{-- Información detallada en cards --}}
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Información Detallada
                                    </h3>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                                        {{-- Precios --}}
                                        <div
                                            class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-5 border-2 border-green-200">
                                            <div class="flex items-center justify-between mb-3">
                                                <span class="text-sm font-semibold text-green-700">Precios</span>
                                                <svg class="w-5 h-5 text-green-600" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                            <div class="space-y-2">
                                                <div class="flex justify-between">
                                                    <span class="text-sm text-gray-600">Costo:</span>
                                                    <span
                                                        class="text-sm font-bold text-gray-900">${{ number_format($selectedProduct->cost, 2) }}</span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="text-sm text-gray-600">Precio:</span>
                                                    <span
                                                        class="text-sm font-bold text-gray-900">${{ number_format($selectedProduct->price, 2) }}</span>
                                                </div>
                                                @if ($selectedProduct->has_offer)
                                                    <div class="flex justify-between">
                                                        <span class="text-sm text-gray-600">Oferta:</span>
                                                        <span
                                                            class="text-sm font-bold text-pink-600">${{ number_format($selectedProduct->price2, 2) }}</span>
                                                    </div>
                                                @endif
                                                <div class="pt-2 border-t border-green-300">
                                                    <div class="flex justify-between">
                                                        <span
                                                            class="text-sm font-semibold text-green-700">Margen:</span>
                                                        <span
                                                            class="text-sm font-bold text-green-700">{{ $selectedProduct->profit_margin }}%</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Stock --}}
                                        <div
                                            class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-5 border-2 border-blue-200">
                                            <div class="flex items-center justify-between mb-3">
                                                <span class="text-sm font-semibold text-blue-700">Inventario</span>
                                                <svg class="w-5 h-5 text-blue-600" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                                </svg>
                                            </div>
                                            <div class="space-y-2">
                                                <div class="flex justify-between">
                                                    <span class="text-sm text-gray-600">Stock Actual:</span>
                                                    <span
                                                        class="text-sm font-bold {{ $selectedProduct->stock <= $selectedProduct->minstock ? 'text-red-600' : 'text-green-600' }}">
                                                        {{ $selectedProduct->stock }}
                                                    </span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="text-sm text-gray-600">Stock Mínimo:</span>
                                                    <span
                                                        class="text-sm font-bold text-gray-900">{{ $selectedProduct->minstock }}</span>
                                                </div>
                                                <div class="flex justify-between">
                                                    <span class="text-sm text-gray-600">Estado:</span>
                                                    <span
                                                        class="text-sm font-bold {{ $selectedProduct->stock === 0 ? 'text-red-600' : ($selectedProduct->stock <= $selectedProduct->minstock ? 'text-orange-600' : 'text-green-600') }}">
                                                        {{ $selectedProduct->stock_status }}
                                                    </span>
                                                </div>
                                                <div class="pt-2 border-t border-blue-300">
                                                    <div class="flex justify-between">
                                                        <span class="text-sm font-semibold text-blue-700">Valor:</span>
                                                        <span
                                                            class="text-sm font-bold text-blue-700">${{ number_format($selectedProduct->inventory_value, 2) }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Categoría --}}
                                        <div
                                            class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-5 border-2 border-purple-200">
                                            <div class="flex items-center justify-between mb-3">
                                                <span class="text-sm font-semibold text-purple-700">Categoría</span>
                                                <svg class="w-5 h-5 text-purple-600" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                                </svg>
                                            </div>
                                            <p class="text-lg font-bold text-gray-900">
                                                {{ $selectedProduct->category->name }}</p>
                                        </div>

                                        {{-- Ventas totales --}}
                                        <div
                                            class="bg-gradient-to-br from-pink-50 to-pink-100 rounded-xl p-5 border-2 border-pink-200">
                                            <div class="flex items-center justify-between mb-3">
                                                <span class="text-sm font-semibold text-pink-700">Ventas Totales</span>
                                                <svg class="w-5 h-5 text-pink-600" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                                </svg>
                                            </div>
                                            <p class="text-2xl font-bold text-gray-900">
                                                {{ $selectedProduct->sales_count ?? 0 }}</p>
                                            <p class="text-xs text-gray-600 mt-1">Órdenes registradas</p>
                                        </div>

                                    </div>
                                </div>

                                {{-- Historial de ventas --}}
                                @if ($selectedProduct->sales && $selectedProduct->sales->count() > 0)
                                    <div>
                                        <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                                            <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                            </svg>
                                            Historial de Ventas (Últimas 10)
                                        </h3>

                                        <div class="bg-white rounded-xl border-2 border-gray-200 overflow-hidden">
                                            <div class="overflow-x-auto">
                                                <table class="min-w-full divide-y divide-gray-200">
                                                    <thead class="bg-gradient-to-r from-indigo-600 to-purple-600">
                                                        <tr>
                                                            <th
                                                                class="px-4 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">
                                                                Orden</th>
                                                            <th
                                                                class="px-4 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">
                                                                Cantidad</th>
                                                            <th
                                                                class="px-4 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">
                                                                Precio</th>
                                                            <th
                                                                class="px-4 py-3 text-left text-xs font-bold text-white uppercase tracking-wider">
                                                                Fecha</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="bg-white divide-y divide-gray-200">
                                                        @foreach ($selectedProduct->sales as $sale)
                                                            <tr
                                                                class="hover:bg-indigo-50 transition-colors duration-150">
                                                                <td
                                                                    class="px-4 py-3 text-sm font-medium text-gray-900">
                                                                    #{{ $sale->order_id }}
                                                                </td>
                                                                <td class="px-4 py-3 text-sm text-gray-700">
                                                                    {{ $sale->quantity }}
                                                                </td>
                                                                <td
                                                                    class="px-4 py-3 text-sm font-semibold text-green-600">
                                                                    ${{ number_format($sale->price, 2) }}
                                                                </td>
                                                                <td class="px-4 py-3 text-sm text-gray-600">
                                                                    {{ $sale->created_at->format('d/m/Y H:i') }}
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-gray-50 rounded-xl p-8 text-center">
                                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                        </svg>
                                        <p class="text-gray-600 font-semibold">Sin historial de ventas</p>
                                        <p class="text-sm text-gray-500 mt-1">Este producto aún no se ha vendido</p>
                                    </div>
                                @endif

                            </div>

                            {{-- Footer con botones de acción --}}
                            <div class="sticky bottom-0 bg-gray-50 px-6 py-6 border-t border-gray-200 flex gap-3">
                                <button wire:click="edit({{ $selectedProduct->id }})"
                                    class="flex-1 h-14 px-6 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 touch-manipulation flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Editar Producto
                                </button>
                                <button wire:click="closeDetail"
                                    class="h-14 px-6 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold rounded-xl transition-all duration-200 touch-manipulation">
                                    Cerrar
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>

    {{-- ========================================
     SCRIPTS: Kioskboard + Lazy Loading
========================================= --}}
    @push('scripts')
        <script>
            document.addEventListener('livewire:initialized', () => {

                // ============================================
                // KIOSKBOARD INITIALIZATION
                // Teclado virtual para todos los inputs
                // ============================================
                if (typeof KioskBoard !== 'undefined') {
                    KioskBoard.run('.kioskboard-input, [data-kioskboard-type]', {
                        theme: 'light',
                        language: 'es',
                        keysArrayOfObjects: null,
                        keysJsonUrl: null,
                        keysNumpadArrayOfNumbers: null,
                        cssAnimations: true,
                        cssAnimationsDuration: 360,
                        cssAnimationsStyle: 'slide',
                        allowRealKeyboard: true,
                        allowMobileKeyboard: true,
                        autoScroll: true
                    });
                }

                // ============================================
                // LAZY LOADING DE IMÁGENES
                // Mejora performance cargando imágenes bajo demanda
                // ============================================
                const lazyLoadImages = () => {
                    const images = document.querySelectorAll('img.lazy-image[data-src]');

                    const imageObserver = new IntersectionObserver((entries, observer) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                const img = entry.target;
                                img.src = img.dataset.src;
                                img.classList.remove('lazy-image');
                                img.classList.add('loaded');
                                observer.unobserve(img);
                            }
                        });
                    });

                    images.forEach(img => imageObserver.observe(img));
                };

                // Ejecutar lazy loading al cargar
                lazyLoadImages();

                // Re-ejecutar después de cada update de Livewire
                Livewire.hook('morph.updated', () => {
                    lazyLoadImages();

                    // Re-inicializar Kioskboard después de actualizar DOM
                    if (typeof KioskBoard !== 'undefined') {
                        KioskBoard.run('.kioskboard-input, [data-kioskboard-type]');
                    }
                });

                // ============================================
                // TOAST NOTIFICATIONS
                // Notificaciones visuales para acciones
                // ============================================
                Livewire.on('notify', (event) => {
                    const data = event[0] || event;
                    const type = data.type || 'info';
                    const message = data.message || 'Acción completada';

                    // Crear elemento de notificación
                    const toast = document.createElement('div');
                    toast.className =
                        `fixed top-4 right-4 z-[100] max-w-sm w-full bg-white rounded-2xl shadow-2xl p-6 transform transition-all duration-500 ease-out`;

                    // Colores según tipo
                    const colors = {
                        success: 'from-green-500 to-green-600',
                        error: 'from-red-500 to-red-600',
                        warning: 'from-orange-500 to-orange-600',
                        info: 'from-blue-500 to-blue-600'
                    };

                    const bgGradient = colors[type] || colors.info;

                    toast.innerHTML = `
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gradient-to-r ${bgGradient} flex items-center justify-center">
                        ${type === 'success' ? '<svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>' : ''}
                        ${type === 'error' ? '<svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>' : ''}
                        ${type === 'warning' ? '<svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>' : ''}
                        ${type === 'info' ? '<svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' : ''}
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-gray-900">${message}</p>
                    </div>
                    <button onclick="this.closest('div').parentElement.remove()" class="flex-shrink-0 text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            `;

                    document.body.appendChild(toast);

                    // Animación de entrada
                    setTimeout(() => {
                        toast.style.transform = 'translateX(0)';
                    }, 10);

                    // Auto-remover después de 5 segundos
                    setTimeout(() => {
                        toast.style.transform = 'translateX(120%)';
                        setTimeout(() => toast.remove(), 500);
                    }, 5000);
                });

            });
        </script>

        <style>
            /* ============================================
                           ESTILOS ADICIONALES
                           Mejoras visuales y animaciones
                        ============================================ */

            /* Placeholder para lazy loading */
            img.lazy-image {
                background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
                background-size: 200% 100%;
                animation: loading 1.5s infinite;
            }

            @keyframes loading {
                0% {
                    background-position: 200% 0;
                }

                100% {
                    background-position: -200% 0;
                }
            }

            /* Transición suave para imágenes cargadas */
            img.loaded {
                animation: fadeIn 0.5s ease-in;
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                }

                to {
                    opacity: 1;
                }
            }

            /* Truncate text en múltiples líneas */
            .line-clamp-2 {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            /* Optimización touch para dispositivos móviles */
            .touch-manipulation {
                touch-action: manipulation;
                -webkit-tap-highlight-color: transparent;
            }

            /* Scroll suave */
            html {
                scroll-behavior: smooth;
            }

            /* Ocultar scrollbar pero mantener funcionalidad */
            .overflow-y-auto::-webkit-scrollbar {
                width: 8px;
            }

            .overflow-y-auto::-webkit-scrollbar-track {
                background: #f1f1f1;
                border-radius: 10px;
            }

            .overflow-y-auto::-webkit-scrollbar-thumb {
                background: linear-gradient(180deg, #6366f1, #a855f7);
                border-radius: 10px;
            }

            .overflow-y-auto::-webkit-scrollbar-thumb:hover {
                background: linear-gradient(180deg, #4f46e5, #9333ea);
            }
        </style>
    @endpush
</div>
