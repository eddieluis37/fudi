<div>
    <div>
        <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">

            {{-- ========================================
         HEADER: Estadísticas y Búsqueda
         Mobile: Stacked | Desktop: Inline
    ========================================= --}}
            <div class="sticky top-0 z-40 bg-white/90 backdrop-blur-lg shadow-lg border-b border-indigo-100">
                <div class="max-w-[1920px] mx-auto px-4 sm:px-6 lg:px-8 py-4">

                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                        {{-- Título y Estadísticas --}}
                        <div class="flex items-center justify-between">
                            <div>
                                <h1
                                    class="text-2xl lg:text-3xl font-bold bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">
                                    ⚡💎 FUDI POS
                                </h1>
                                <div class="flex items-center gap-4 mt-1">
                                    <p class="text-sm text-gray-600">
                                        Hoy: <span
                                            class="font-bold text-green-600">${{ number_format($this->stats['sales_today'], 2) }}</span>
                                    </p>
                                    <span class="text-gray-400">|</span>
                                    <p class="text-sm text-gray-600">
                                        Ventas: <span
                                            class="font-bold text-indigo-600">{{ $this->stats['orders_today'] }}</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Búsqueda Rápida con Scanner Support --}}
                        <div class="flex-1 lg:max-w-xl">
                            <div class="relative">
                                <input type="text" wire:model.live.debounce.300ms="search"
                                    data-kioskboard-type="keyboard" data-kioskboard-placement="bottom"
                                    placeholder="🔍 Buscar productos o escanear código... [ENTER=Agregar]"
                                    class="w-full h-14 pl-12 pr-4 text-base border-2 border-indigo-200 rounded-xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200 transition-all duration-200 touch-manipulation bg-white">
                                <svg class="w-6 h-6 text-indigo-400 absolute left-4 top-4" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>

                                @if ($search)
                                    <button wire:click="clearSearch"
                                        class="absolute right-4 top-4 text-gray-400 hover:text-red-500 transition-colors">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- ========================================
         LAYOUT PRINCIPAL: Desktop (Split) / Mobile (Stacked)
    ========================================= --}}
            <div class="max-w-[1920px] mx-auto">
                <div class="lg:grid lg:grid-cols-[1fr_420px] lg:gap-6 p-4 sm:p-6">

                    {{-- ========================================
                 COLUMNA IZQUIERDA: Productos
            ========================================= --}}
                    <div class="space-y-6">

                        {{-- CATEGORÍAS (Pills Horizontales) --}}
                        <div class="bg-white rounded-2xl shadow-lg p-4 overflow-x-auto">
                            <div class="flex gap-2 min-w-max">
                                <button wire:click="selectCategory('all')"
                                    class="px-6 h-12 rounded-xl font-semibold transition-all duration-200 whitespace-nowrap touch-manipulation
                                {{ $selectedCategory === 'all'
                                    ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg'
                                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                                    Todos
                                </button>
                                @foreach ($this->categories as $category)
                                    <button wire:click="selectCategory('{{ $category->id }}')"
                                        class="px-6 h-12 rounded-xl font-semibold transition-all duration-200 whitespace-nowrap touch-manipulation flex items-center gap-2
                                    {{ $selectedCategory == $category->id
                                        ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg'
                                        : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                                        <span>{{ $category->name }}</span>
                                        <span class="text-xs opacity-75">({{ $category->products_count }})</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- GRID DE PRODUCTOS --}}
                        @if ($products->count() > 0)
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach ($products as $product)
                                    <div
                                        class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transform hover:scale-105 transition-all duration-300 overflow-hidden group">

                                        {{-- Imagen del producto --}}
                                        <div
                                            class="relative h-48 bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100 overflow-hidden">
                                            <img data-src="{{ $product->img }}" alt="{{ $product->name }}"
                                                class="lazy-image w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                                loading="lazy">

                                            {{-- Badge de categoría --}}
                                            <div class="absolute top-3 left-3">
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-purple-500 to-pink-500 text-white shadow-lg">
                                                    {{ $product->category->name }}
                                                </span>
                                            </div>

                                            {{-- Badge de stock --}}
                                            <div class="absolute top-3 right-3">
                                                @if ($product->stock <= 10)
                                                    <span
                                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-orange-500 text-white shadow-lg">
                                                        ⚠️ {{ $product->stock }}
                                                    </span>
                                                @else
                                                    <span
                                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-500 text-white shadow-lg">
                                                        ✓ {{ $product->stock }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        {{-- Contenido de la card --}}
                                        <div class="p-4">

                                            {{-- Código --}}
                                            <p class="text-xs font-mono text-gray-500 mb-2">COD: {{ $product->code }}
                                            </p>

                                            {{-- Nombre --}}
                                            <h3
                                                class="text-lg font-bold text-gray-900 mb-3 line-clamp-2 min-h-[3.5rem]">
                                                {{ $product->name }}
                                            </h3>

                                            {{-- Precio --}}
                                            <div class="mb-4">
                                                <span
                                                    class="text-2xl font-bold text-indigo-600">${{ number_format($product->price, 2) }}</span>
                                            </div>

                                            {{-- Botón Agregar Rápido --}}
                                            <button wire:click="quickAddProduct({{ $product->id }})"
                                                class="w-full h-14 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 flex items-center justify-center gap-2 touch-manipulation">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M12 4v16m8-8H4" />
                                                </svg>
                                                <span>⚡ AGREGAR RÁPIDO</span>
                                            </button>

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
                                <p class="text-gray-600 mb-6">Intenta ajustar los filtros de búsqueda</p>
                                <button wire:click="clearSearch"
                                    class="h-14 px-8 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 touch-manipulation">
                                    Limpiar Búsqueda
                                </button>
                            </div>
                        @endif

                    </div>

                    {{-- ========================================
                 COLUMNA DERECHA: Carrito (Desktop)
                 Hidden en Mobile (se muestra con badge flotante)
            ========================================= --}}
                    <div class="hidden lg:block sticky top-24 h-fit">
                        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">

                            {{-- Header del Carrito --}}
                            <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-4">
                                <div class="flex items-center justify-between text-white">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        <div>
                                            <p class="text-sm opacity-90">CARRITO ACTIVO</p>
                                            <p class="text-xl font-bold">{{ $this->getCartItems() }} Items</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-2xl font-bold">${{ number_format($this->getCartTotal(), 2) }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- Contenido del Carrito --}}
                            <div class="max-h-[calc(100vh-500px)] overflow-y-auto p-4 space-y-3">
                                @forelse($this->getCartContent() as $item)
                                    <div
                                        class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl p-4 border-l-4 border-purple-500 hover:shadow-lg transition-all duration-200">

                                        {{-- Header del item --}}
                                        <div class="flex items-start justify-between mb-3">
                                            <div class="flex-1 min-w-0">
                                                <h4 class="font-bold text-gray-900 truncate">{{ $item->name }}</h4>
                                                <p class="text-sm text-gray-600">${{ number_format($item->price, 2) }}
                                                    ×
                                                    {{ $item->qty }}</p>
                                            </div>
                                            <div class="text-right ml-2">
                                                <p class="text-lg font-bold text-indigo-600">
                                                    ${{ number_format($item->price * $item->qty, 2) }}</p>
                                            </div>
                                        </div>

                                        {{-- Controles de cantidad --}}
                                        <div class="flex items-center gap-2 mb-3">
                                            <button wire:click="decrementQty({{ $item->id }})"
                                                class="w-10 h-10 bg-red-500 hover:bg-red-600 text-white rounded-lg flex items-center justify-center transition-colors touch-manipulation">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M20 12H4" />
                                                </svg>
                                            </button>

                                            <input type="number"
                                                wire:change="updateQty({{ $item->id }}, $event.target.value)"
                                                value="{{ $item->qty }}" min="1"
                                                class="w-16 h-10 text-center border-2 border-gray-300 rounded-lg font-bold focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">

                                            <button wire:click="incrementQty({{ $item->id }})"
                                                class="w-10 h-10 bg-green-500 hover:bg-green-600 text-white rounded-lg flex items-center justify-center transition-colors touch-manipulation">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M12 4v16m8-8H4" />
                                                </svg>
                                            </button>

                                            <button
                                                wire:click="openChangesModal({{ $item->id }}, '{{ $item->name }}', '{{ $item->changes ?? '' }}')"
                                                class="flex-1 h-10 bg-blue-500 hover:bg-blue-600 text-white rounded-lg font-semibold transition-colors touch-manipulation flex items-center justify-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                <span class="text-xs">Cambios</span>
                                            </button>

                                            <button wire:click="removeProduct({{ $item->id }})"
                                                class="w-10 h-10 bg-gray-200 hover:bg-red-100 text-red-600 rounded-lg flex items-center justify-center transition-colors touch-manipulation">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>

                                        {{-- Cambios/Modificaciones --}}
                                        @if (!empty($item->changes))
                                            <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg p-3">
                                                <p class="text-sm text-blue-900 font-semibold flex items-start gap-2">
                                                    <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    <span>{{ $item->changes }}</span>
                                                </p>
                                            </div>
                                        @endif

                                    </div>
                                @empty
                                    <div class="text-center py-12">
                                        <div
                                            class="w-20 h-20 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                        </div>
                                        <p class="text-gray-600 font-semibold">Carrito vacío</p>
                                        <p class="text-sm text-gray-500 mt-1">Agrega productos para continuar</p>
                                    </div>
                                @endforelse
                            </div>

                            {{-- Footer: Cliente y Checkout --}}
                            @if (!$this->isCartEmpty())
                                <div class="border-t-2 border-gray-200 p-6 space-y-4 bg-gray-50">

                                    {{-- Cliente --}}
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">👤
                                            Cliente</label>
                                        <button wire:click="openCustomerModal"
                                            class="w-full h-12 px-4 bg-white border-2 border-gray-300 rounded-xl hover:border-indigo-500 transition-colors text-left flex items-center justify-between touch-manipulation">
                                            <span class="font-semibold text-gray-900">{{ $customerName }}</span>
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>
                                    </div>

                                    {{-- Efectivo --}}
                                    {{-- <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">💰
                                            Efectivo</label>
                                        <input type="number" wire:model.live="cash" step="0.01"
                                            placeholder="0.00"
                                            class="w-full h-12 px-4 border-2 border-gray-300 rounded-xl focus:border-green-500 focus:ring-4 focus:ring-green-200 transition-all duration-200 font-bold text-lg">
                                    </div> --}}

                                    {{-- Cambio --}}
                                    {{-- <div class="bg-green-50 border-2 border-green-200 rounded-xl p-4">
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm font-semibold text-gray-700">💵 Cambio:</span>
                                            <span
                                                class="text-2xl font-bold text-green-600">${{ number_format($change, 2) }}</span>
                                        </div>
                                    </div> --}}

                                    {{-- Botones --}}
                                    <div class="space-y-2">
                                        {{-- <button wire:click="processSale"
                                            class="w-full h-14 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 hover:from-indigo-700 hover:to-pink-700 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 flex items-center justify-center gap-2 touch-manipulation">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span>[F1] 💳 PROCESAR VENTA</span>
                                        </button> --}}
                                        <button wire:click="openPaymentModal"
                                            class="w-full h-14 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 hover:from-indigo-700 hover:to-pink-700 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 flex items-center justify-center gap-2 touch-manipulation">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span>[F1] 💳 PROCESAR VENTA</span>
                                        </button>

                                        <button wire:click="cleanCart" wire:confirm="¿Limpiar todo el carrito?"
                                            class="w-full h-12 bg-gray-200 hover:bg-red-100 text-red-600 font-semibold rounded-xl transition-colors touch-manipulation flex items-center justify-center gap-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            <span>[F3] 🧹 LIMPIAR CARRITO</span>
                                        </button>
                                    </div>

                                    {{-- Atajos de teclado --}}
                                    <div class="text-xs text-gray-500 text-center pt-2 border-t border-gray-200">
                                        💡 F1: Procesar | F2: Cliente | F3: Limpiar | ESC: Cancelar
                                    </div>

                                </div>
                            @endif

                        </div>
                    </div>

                </div>
            </div>

            {{-- ========================================
         CARRITO FLOTANTE (Mobile Only)
    ========================================= --}}
            <div class="lg:hidden fixed bottom-0 left-0 right-0 z-50">

                {{-- Badge flotante (cuando está contraído) --}}
                @if (!$cartExpanded && !$this->isCartEmpty())
                    <div class="p-4">
                        <button wire:click="toggleCart"
                            class="w-full h-16 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white rounded-2xl shadow-2xl flex items-center justify-between px-6 touch-manipulation animate-bounce">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                                <div class="text-left">
                                    <p class="text-xs opacity-90">VER CARRITO</p>
                                    <p class="font-bold">{{ $this->getCartItems() }} Items</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-xl font-bold">${{ number_format($this->getCartTotal(), 2) }}</p>
                            </div>
                        </button>
                    </div>
                @endif

                {{-- Carrito expandido (Mobile) --}}
                @if ($cartExpanded)
                    <div class="bg-white rounded-t-3xl shadow-2xl max-h-[80vh] flex flex-col">

                        {{-- Header --}}
                        <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-4 rounded-t-3xl">
                            <div class="flex items-center justify-between text-white">
                                <div class="flex items-center gap-3">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    <div>
                                        <p class="text-sm opacity-90">CARRITO ACTIVO</p>
                                        <p class="text-xl font-bold">{{ $this->getCartItems() }} Items</p>
                                    </div>
                                </div>
                                <button wire:click="toggleCart" class="text-white hover:text-gray-200">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Contenido (Replicar contenido del carrito desktop) --}}
                        <div class="flex-1 overflow-y-auto p-4 space-y-3">
                            @forelse($this->getCartContent() as $item)
                                <div
                                    class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl p-4 border-l-4 border-purple-500">

                                    <div class="flex items-start justify-between mb-3">
                                        <div class="flex-1 min-w-0">
                                            <h4 class="font-bold text-gray-900 truncate">{{ $item->name }}</h4>
                                            <p class="text-sm text-gray-600">${{ number_format($item->price, 2) }} ×
                                                {{ $item->qty }}</p>
                                        </div>
                                        <div class="text-right ml-2">
                                            <p class="text-lg font-bold text-indigo-600">
                                                ${{ number_format($item->price * $item->qty, 2) }}</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2 mb-3">
                                        <button wire:click="decrementQty({{ $item->id }})"
                                            class="w-12 h-12 bg-red-500 hover:bg-red-600 text-white rounded-lg flex items-center justify-center transition-colors touch-manipulation">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M20 12H4" />
                                            </svg>
                                        </button>

                                        <input type="number"
                                            wire:change="updateQty({{ $item->id }}, $event.target.value)"
                                            value="{{ $item->qty }}" min="1"
                                            class="w-16 h-12 text-center border-2 border-gray-300 rounded-lg font-bold text-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">

                                        <button wire:click="incrementQty({{ $item->id }})"
                                            class="w-12 h-12 bg-green-500 hover:bg-green-600 text-white rounded-lg flex items-center justify-center transition-colors touch-manipulation">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 4v16m8-8H4" />
                                            </svg>
                                        </button>

                                        <button
                                            wire:click="openChangesModal({{ $item->id }}, '{{ $item->name }}', '{{ $item->changes ?? '' }}')"
                                            class="flex-1 h-12 bg-blue-500 hover:bg-blue-600 text-white rounded-lg font-semibold transition-colors touch-manipulation">
                                            ✎ Cambios
                                        </button>

                                        <button wire:click="removeProduct({{ $item->id }})"
                                            class="w-12 h-12 bg-gray-200 hover:bg-red-100 text-red-600 rounded-lg flex items-center justify-center transition-colors touch-manipulation">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>

                                    @if (!empty($item->changes))
                                        <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg p-3">
                                            <p class="text-sm text-blue-900 font-semibold flex items-start gap-2">
                                                <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                <span>{{ $item->changes }}</span>
                                            </p>
                                        </div>
                                    @endif

                                </div>
                            @empty
                                <div class="text-center py-12">
                                    <p class="text-gray-600 font-semibold">Carrito vacío</p>
                                </div>
                            @endforelse
                        </div>

                        {{-- Footer: Cliente y Checkout --}}
                        @if (!$this->isCartEmpty())
                            <div class="border-t-2 border-gray-200 p-6 space-y-4 bg-gray-50">

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">👤 Cliente</label>
                                    <button wire:click="openCustomerModal"
                                        class="w-full h-14 px-4 bg-white border-2 border-gray-300 rounded-xl hover:border-indigo-500 transition-colors text-left flex items-center justify-between touch-manipulation">
                                        <span class="font-semibold text-gray-900">{{ $customerName }}</span>
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">💰 Efectivo</label>
                                    <input type="number" wire:model.live="cash" step="0.01" placeholder="0.00"
                                        class="w-full h-14 px-4 border-2 border-gray-300 rounded-xl focus:border-green-500 focus:ring-4 focus:ring-green-200 transition-all duration-200 font-bold text-xl">
                                </div>

                                <div class="bg-green-50 border-2 border-green-200 rounded-xl p-4">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-semibold text-gray-700">💵 Cambio:</span>
                                        <span
                                            class="text-2xl font-bold text-green-600">${{ number_format($change, 2) }}</span>
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    {{-- <button wire:click="processSale"
                                        class="w-full h-16 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 hover:from-indigo-700 hover:to-pink-700 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 flex items-center justify-center gap-2 touch-manipulation text-lg">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>💳 PROCESAR VENTA</span>
                                    </button> --}}
                                    <button wire:click="openPaymentModal"
                                        class="w-full h-16 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 hover:from-indigo-700 hover:to-pink-700 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 flex items-center justify-center gap-2 touch-manipulation text-lg">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>💳 PROCESAR VENTA</span>
                                    </button>

                                    <button wire:click="cleanCart" wire:confirm="¿Limpiar todo el carrito?"
                                        class="w-full h-14 bg-gray-200 hover:bg-red-100 text-red-600 font-semibold rounded-xl transition-colors touch-manipulation flex items-center justify-center gap-2">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        <span>🧹 LIMPIAR CARRITO</span>
                                    </button>
                                </div>

                            </div>
                        @endif

                    </div>
                @endif

            </div>

            {{-- ========================================
         MODAL: Cambios/Modificaciones (FIXED)
    ========================================= --}}
            @if ($showChangesModal)
                <div x-data="{ show: @entangle('showChangesModal').live }" x-show="show" x-cloak @keydown.escape.window="show = false"
                    x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                    class="fixed inset-0 z-[100] overflow-y-auto">

                    {{-- Backdrop - SIN wire:click para evitar conflictos --}}
                    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="$wire.closeChangesModal()"></div>

                    {{-- Modal --}}
                    <div class="flex items-center justify-center min-h-screen p-4">
                        <div x-show="show" x-transition:enter="transform transition ease-out duration-300"
                            x-transition:enter-start="scale-95 opacity-0"
                            x-transition:enter-end="scale-100 opacity-100"
                            x-transition:leave="transform transition ease-in duration-200"
                            x-transition:leave-start="scale-100 opacity-100"
                            x-transition:leave-end="scale-95 opacity-0"
                            class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl" @click.stop>

                            {{-- Header --}}
                            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4 rounded-t-2xl">
                                <h3 class="text-xl font-bold text-white">✎ Cambios para: {{ $productNameForChanges }}
                                </h3>
                            </div>

                            {{-- Body --}}
                            <div class="p-6" wire:ignore.self>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Modificaciones o instrucciones especiales:
                                </label>
                                <textarea wire:model.live="changesText" data-kioskboard-type="keyboard" data-kioskboard-placement="top"
                                    rows="5" placeholder="Ej: Sin cebolla, Extra queso, Sin piña..."
                                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl text-gray-700 focus:border-blue-500 focus:ring-4 focus:ring-blue-200 transition-all duration-200 resize-none"></textarea>
                                <p class="text-xs text-gray-500 mt-2">💡 Usa el teclado virtual para escribir</p>
                            </div>

                            {{-- Footer --}}
                            <div class="flex gap-3 px-6 pb-6">
                                <button wire:click="closeChangesModal"
                                    class="flex-1 h-12 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold rounded-xl transition-colors touch-manipulation">
                                    Cancelar
                                </button>
                                @if (!empty($changesText))
                                    <button wire:click="removeChanges"
                                        class="flex-1 h-12 bg-red-500 hover:bg-red-600 text-white font-semibold rounded-xl transition-colors touch-manipulation">
                                        Borrar
                                    </button>
                                @endif
                                <button wire:click="saveChanges"
                                    class="flex-1 h-12 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-xl transition-colors touch-manipulation">
                                    Guardar
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            @endif

            {{-- ========================================
         MODAL: Seleccionar Cliente (FIXED)
    ========================================= --}}
            @if ($showCustomerModal)
                <div x-data="{ show: @entangle('showCustomerModal').live }" x-show="show" x-cloak @keydown.escape.window="show = false"
                    x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                    class="fixed inset-0 z-[100] overflow-y-auto">

                    {{-- Backdrop - SIN wire:click para evitar conflictos --}}
                    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="$wire.closeCustomerModal()"></div>

                    {{-- Modal --}}
                    <div class="flex items-center justify-center min-h-screen p-4">
                        <div x-show="show" x-transition:enter="transform transition ease-out duration-300"
                            x-transition:enter-start="scale-95 opacity-0"
                            x-transition:enter-end="scale-100 opacity-100"
                            x-transition:leave="transform transition ease-in duration-200"
                            x-transition:leave-start="scale-100 opacity-100"
                            x-transition:leave-end="scale-95 opacity-0"
                            class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl max-h-[80vh] flex flex-col"
                            @click.stop>

                            {{-- Header --}}
                            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4 rounded-t-2xl">
                                <h3 class="text-xl font-bold text-white">👤 Seleccionar Cliente</h3>
                            </div>

                            {{-- Búsqueda --}}
                            <div class="p-4 border-b border-gray-200" wire:ignore.self>
                                <input type="text" wire:model.live.debounce.300ms="searchCustomer"
                                    data-kioskboard-type="keyboard" data-kioskboard-placement="bottom"
                                    placeholder="🔍 Buscar cliente..."
                                    class="w-full h-12 px-4 border-2 border-gray-300 rounded-xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200 transition-all duration-200">
                            </div>

                            {{-- Lista de clientes --}}
                            <div class="flex-1 overflow-y-auto p-4 space-y-2">

                                {{-- Opción: Sin cliente --}}
                                <button wire:click="selectCustomer(null, 'Ninguno')"
                                    class="w-full h-14 px-4 bg-gray-100 hover:bg-gray-200 rounded-xl flex items-center justify-between transition-colors touch-manipulation {{ $customerId === null ? 'ring-2 ring-indigo-500' : '' }}">
                                    <span class="font-semibold text-gray-700">Sin cliente</span>
                                    @if ($customerId === null)
                                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                    @endif
                                </button>

                                {{-- Lista de clientes --}}
                                @forelse($this->customers as $customer)
                                    <button wire:click="selectCustomer({{ $customer->id }}, '{{ $customer->name }}')"
                                        class="w-full h-14 px-4 bg-white border-2 border-gray-200 hover:border-indigo-500 rounded-xl flex items-center justify-between transition-colors touch-manipulation {{ $customerId === $customer->id ? 'ring-2 ring-indigo-500 border-indigo-500' : '' }}">
                                        <div class="text-left">
                                            <p class="font-semibold text-gray-900">{{ $customer->name }}</p>
                                            @if ($customer->phone)
                                                <p class="text-xs text-gray-500">📞 {{ $customer->phone }}</p>
                                            @endif
                                        </div>
                                        @if ($customerId === $customer->id)
                                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        @endif
                                    </button>
                                @empty
                                    <div class="text-center py-8">
                                        <p class="text-gray-600">No se encontraron clientes</p>
                                    </div>
                                @endforelse

                            </div>

                            {{-- Footer --}}
                            <div class="p-4 border-t border-gray-200">
                                <button wire:click="closeCustomerModal"
                                    class="w-full h-12 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold rounded-xl transition-colors touch-manipulation">
                                    Cerrar
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            @endif

        </div>
        {{-- @include('livewire.sales.partials.modal-payment') --}}
        {{-- @include('livewire.sales.partials.modal-payment-v2') --}}
        @include('livewire.sales.partials.modal-payment-v3')
        {{-- ========================================
     SCRIPTS: Kioskboard + Lazy Loading + Atajos
========================================= --}}
        @push('scripts')
            <script>
                document.addEventListener('livewire:init', () => {

                    // ============================================
                    // KIOSKBOARD INITIALIZATION
                    // ============================================
                    if (typeof KioskBoard !== 'undefined') {
                        KioskBoard.run('[data-kioskboard-type]', {
                            theme: 'light',
                            language: 'es',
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

                    lazyLoadImages();

                    // Re-ejecutar después de actualizaciones de Livewire
                    Livewire.hook('morph.updated', () => {
                        lazyLoadImages();
                    });

                    // ============================================
                    // NOTIFICACIONES
                    // ============================================
                    Livewire.on('notify', (event) => {
                        const data = Array.isArray(event) ? event[0] : event;
                        const type = data.type || 'info';
                        const message = data.message || 'Notificación';

                        const colors = {
                            success: 'from-green-500 to-green-600',
                            error: 'from-red-500 to-red-600',
                            warning: 'from-yellow-500 to-yellow-600',
                            info: 'from-blue-500 to-blue-600'
                        };

                        const icons = {
                            success: '✓',
                            error: '✕',
                            warning: '⚠',
                            info: 'ℹ'
                        };

                        const toast = document.createElement('div');
                        toast.className =
                            'fixed bottom-6 right-6 z-[200] transform translate-x-[120%] transition-transform duration-500';
                        toast.innerHTML = `
                <div class="bg-gradient-to-r ${colors[type]} text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-3 max-w-md">
                    <div class="text-2xl">${icons[type]}</div>
                    <p class="font-semibold flex-1">${message}</p>
                    <button onclick="this.closest('div').parentElement.remove()" class="flex-shrink-0 text-white hover:text-gray-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            `;

                        document.body.appendChild(toast);

                        setTimeout(() => {
                            toast.style.transform = 'translateX(0)';
                        }, 10);

                        setTimeout(() => {
                            toast.style.transform = 'translateX(120%)';
                            setTimeout(() => toast.remove(), 500);
                        }, 5000);
                    });

                    // ============================================
                    // ATAJOS DE TECLADO (Desktop)
                    // ============================================
                    document.addEventListener('keydown', (e) => {
                        // Ignorar si está escribiendo en un input
                        if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') {
                            return;
                        }

                        if (e.key === 'F1') {
                            e.preventDefault();
                            Livewire.dispatch('handle-keyboard-shortcut', {
                                key: 'F1'
                            });
                        } else if (e.key === 'F2') {
                            e.preventDefault();
                            Livewire.dispatch('handle-keyboard-shortcut', {
                                key: 'F2'
                            });
                        } else if (e.key === 'F3') {
                            e.preventDefault();
                            Livewire.dispatch('handle-keyboard-shortcut', {
                                key: 'F3'
                            });
                        }
                    });

                    // ============================================
                    // FEEDBACK VISUAL AL AGREGAR PRODUCTO
                    // ============================================
                    Livewire.on('productAddedToCart', (event) => {
                        const data = Array.isArray(event) ? event[0] : event;
                        const productId = data.productId;

                        // Animación de feedback visual
                        const productCard = document.querySelector(
                            `[wire\\:click="quickAddProduct(${productId})"]`);
                        if (productCard) {
                            productCard.classList.add('animate-pulse');
                            setTimeout(() => {
                                productCard.classList.remove('animate-pulse');
                            }, 500);
                        }

                        // Vibración háptica en mobile
                        if ('vibrate' in navigator) {
                            navigator.vibrate(50);
                        }
                    });

                });
            </script>

            <style>
                /* ============================================
                                                                           ESTILOS ADICIONALES
                                                                        ============================================ */

                /* Hide elements with x-cloak */
                [x-cloak] {
                    display: none !important;
                }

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

                /* Truncate text */
                .line-clamp-2 {
                    display: -webkit-box;
                    -webkit-line-clamp: 2;
                    -webkit-box-orient: vertical;
                    overflow: hidden;
                }

                /* Touch optimization */
                .touch-manipulation {
                    touch-action: manipulation;
                    -webkit-tap-highlight-color: transparent;
                }

                /* Smooth scroll */
                html {
                    scroll-behavior: smooth;
                }

                /* Custom scrollbar */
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

                /* Animación bounce para el badge flotante */
                @keyframes bounce {

                    0%,
                    100% {
                        transform: translateY(0);
                    }

                    50% {
                        transform: translateY(-10px);
                    }
                }

                .animate-bounce {
                    animation: bounce 2s infinite;
                }
            </style>
        @endpush
    </div>
</div>
