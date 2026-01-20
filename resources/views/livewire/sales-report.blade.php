<div>
    <div>
        <div class="min-h-screen bg-gradient-to-br from-slate-50 via-indigo-50 to-purple-50">

            {{-- ========================================
         HEADER: Título y Acciones
    ========================================= --}}
            <div class="bg-white/90 backdrop-blur-lg shadow-lg border-b border-indigo-100">
                <div class="max-w-[1920px] mx-auto px-4 sm:px-6 lg:px-8 py-6">

                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                        {{-- Título --}}
                        <div>
                            <h1
                                class="text-3xl lg:text-4xl font-bold bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">
                                📊 Reporte de Ventas
                            </h1>
                            <p class="text-sm text-gray-600 mt-1">
                                Análisis completo del rendimiento de ventas
                            </p>
                        </div>

                        {{-- Botones de Exportación --}}
                        <div class="flex flex-wrap gap-2">
                            <button wire:click="exportPDF"
                                class="h-12 px-6 bg-red-500 hover:bg-red-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 flex items-center gap-2 touch-manipulation">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                                <span class="hidden sm:inline">PDF</span>
                            </button>

                            <button wire:click="exportExcel"
                                class="h-12 px-6 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 flex items-center gap-2 touch-manipulation">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span class="hidden sm:inline">Excel</span>
                            </button>

                            <button wire:click="printReport"
                                class="h-12 px-6 bg-gray-700 hover:bg-gray-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 flex items-center gap-2 touch-manipulation">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                <span class="hidden sm:inline">Imprimir</span>
                            </button>
                        </div>

                    </div>
                </div>
            </div>

            {{-- ========================================
         FILTROS: Período y Filtros Avanzados
    ========================================= --}}
            <div class="max-w-[1920px] mx-auto px-4 sm:px-6 lg:px-8 py-6">

                {{-- Pills de Período --}}
                <div class="bg-white rounded-2xl shadow-lg p-4 mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-gray-900">📅 Período</h3>
                        <button wire:click="toggleFilters"
                            class="text-sm text-indigo-600 hover:text-indigo-700 font-semibold flex items-center gap-1">
                            {{ $showFilters ? '🔼 Ocultar filtros' : '🔽 Más filtros' }}
                        </button>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button wire:click="changePeriod('today')"
                            class="h-12 px-6 rounded-xl font-semibold transition-all duration-200 whitespace-nowrap touch-manipulation
                        {{ $period === 'today' ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            Hoy
                        </button>

                        <button wire:click="changePeriod('week')"
                            class="h-12 px-6 rounded-xl font-semibold transition-all duration-200 whitespace-nowrap touch-manipulation
                        {{ $period === 'week' ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            Esta Semana
                        </button>

                        <button wire:click="changePeriod('month')"
                            class="h-12 px-6 rounded-xl font-semibold transition-all duration-200 whitespace-nowrap touch-manipulation
                        {{ $period === 'month' ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            Este Mes
                        </button>

                        <button wire:click="changePeriod('year')"
                            class="h-12 px-6 rounded-xl font-semibold transition-all duration-200 whitespace-nowrap touch-manipulation
                        {{ $period === 'year' ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            Este Año
                        </button>

                        <button wire:click="changePeriod('custom')"
                            class="h-12 px-6 rounded-xl font-semibold transition-all duration-200 whitespace-nowrap touch-manipulation
                        {{ $period === 'custom' ? 'bg-gradient-to-r from-indigo-600 to-purple-600 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            📆 Personalizado
                        </button>
                    </div>

                    {{-- Date Picker (Custom) --}}
                    @if ($showDatePicker)
                        <div class="mt-4 flex flex-col sm:flex-row gap-3">
                            <div class="flex-1">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Desde:</label>
                                <input type="date" wire:model.live="dateFrom"
                                    class="w-full h-12 px-4 border-2 border-gray-300 rounded-xl text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200 transition-all duration-200">
                            </div>
                            <div class="flex-1">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Hasta:</label>
                                <input type="date" wire:model.live="dateTo"
                                    class="w-full h-12 px-4 border-2 border-gray-300 rounded-xl text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200 transition-all duration-200">
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Filtros Avanzados (Colapsable) --}}
                @if ($showFilters)
                    <div class="bg-white rounded-2xl shadow-lg p-4 mb-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">🎯 Filtros Avanzados</h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                            {{-- Filtro por Categoría --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Categoría</label>
                                <select wire:model.live="filterCategory"
                                    class="w-full h-12 px-4 border-2 border-gray-300 rounded-xl text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200 transition-all duration-200">
                                    <option value="">Todas</option>
                                    @foreach ($this->categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Filtro por Cliente --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Cliente</label>
                                <select wire:model.live="filterCustomer"
                                    class="w-full h-12 px-4 border-2 border-gray-300 rounded-xl text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200 transition-all duration-200">
                                    <option value="">Todos</option>
                                    @foreach ($this->customers as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Filtro por Usuario/Vendedor --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Vendedor</label>
                                <select wire:model.live="filterUser"
                                    class="w-full h-12 px-4 border-2 border-gray-300 rounded-xl text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200 transition-all duration-200">
                                    <option value="">Todos</option>
                                    @foreach ($this->users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Filtro por Estado --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Estado</label>
                                <select wire:model.live="filterStatus"
                                    class="w-full h-12 px-4 border-2 border-gray-300 rounded-xl text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200 transition-all duration-200">
                                    <option value="">Todos</option>
                                    <option value="Pending">Pendiente</option>
                                    <option value="Delivered">Entregado</option>
                                </select>
                            </div>

                        </div>

                        {{-- Botón Limpiar Filtros --}}
                        <div class="mt-4 flex justify-end">
                            <button wire:click="clearFilters"
                                class="h-12 px-6 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold rounded-xl transition-all duration-200 flex items-center gap-2 touch-manipulation">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Limpiar Filtros
                            </button>
                        </div>
                    </div>
                @endif

            </div>

            {{-- ========================================
         KPIS: Tarjetas de Métricas
    ========================================= --}}
            <div class="max-w-[1920px] mx-auto px-4 sm:px-6 lg:px-8 pb-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                    {{-- KPI: Total Ventas --}}
                    <div
                        class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl shadow-lg p-6 text-white transform hover:scale-105 transition-all duration-200">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-sm font-semibold opacity-90">💰 Total Ventas</p>
                            @if ($this->previousPeriodComparison['sales'] != 0)
                                <span class="text-xs font-bold px-2 py-1 bg-white/20 rounded-full">
                                    {{ $this->formatPercentage($this->previousPeriodComparison['sales']) }}
                                </span>
                            @endif
                        </div>
                        <p class="text-3xl font-bold">{{ $this->formatCurrency($this->totalSales) }}</p>
                        <p class="text-xs opacity-75 mt-1">vs.
                            {{ $this->formatCurrency($this->previousPeriodComparison['previous_sales']) }} anterior</p>
                    </div>

                    {{-- KPI: Órdenes --}}
                    <div
                        class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl shadow-lg p-6 text-white transform hover:scale-105 transition-all duration-200">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-sm font-semibold opacity-90">📦 Órdenes</p>
                            @if ($this->previousPeriodComparison['orders'] != 0)
                                <span class="text-xs font-bold px-2 py-1 bg-white/20 rounded-full">
                                    {{ $this->formatPercentage($this->previousPeriodComparison['orders']) }}
                                </span>
                            @endif
                        </div>
                        <p class="text-3xl font-bold">{{ number_format($this->totalOrders) }}</p>
                        <p class="text-xs opacity-75 mt-1">vs.
                            {{ $this->previousPeriodComparison['previous_orders'] }} anterior</p>
                    </div>

                    {{-- KPI: Ticket Promedio --}}
                    <div
                        class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl shadow-lg p-6 text-white transform hover:scale-105 transition-all duration-200">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-sm font-semibold opacity-90">🎫 Ticket Promedio</p>
                        </div>
                        <p class="text-3xl font-bold">{{ $this->formatCurrency($this->averageTicket) }}</p>
                        <p class="text-xs opacity-75 mt-1">Por orden</p>
                    </div>

                    {{-- KPI: Items Vendidos --}}
                    <div
                        class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl shadow-lg p-6 text-white transform hover:scale-105 transition-all duration-200">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-sm font-semibold opacity-90">📊 Items Vendidos</p>
                        </div>
                        <p class="text-3xl font-bold">{{ number_format($this->totalItems) }}</p>
                        <p class="text-xs opacity-75 mt-1">Total de productos</p>
                    </div>

                </div>
            </div>

            {{-- ========================================
         GRÁFICAS: Visualizaciones
    ========================================= --}}
            <div class="max-w-[1920px] mx-auto px-4 sm:px-6 lg:px-8 pb-6">

                {{-- Gráfica de Líneas: Ventas en el Tiempo --}}
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">📈 Ventas en el Tiempo</h3>
                    <div id="salesOverTimeChart" style="min-height: 350px;"></div>
                </div>

                {{-- Grid de 2 columnas: Top Productos + Ventas por Categoría --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

                    {{-- Gráfica de Barras: Top Productos --}}
                    <div class="bg-white rounded-2xl shadow-lg p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">🏆 Top 10 Productos</h3>
                        <div id="topProductsChart" style="min-height: 350px;"></div>
                    </div>

                    {{-- Gráfica de Dona: Ventas por Categoría --}}
                    <div class="bg-white rounded-2xl shadow-lg p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">🎯 Ventas por Categoría</h3>
                        <div id="salesByCategoryChart" style="min-height: 350px;"></div>
                    </div>

                </div>

                {{-- Tabla: Top Clientes --}}
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">👥 Top 10 Clientes</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b-2 border-gray-200">
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">#</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Cliente</th>
                                    <th class="text-center py-3 px-4 font-semibold text-gray-700">Órdenes</th>
                                    <th class="text-right py-3 px-4 font-semibold text-gray-700">Total Gastado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($this->topCustomers['names'] as $index => $name)
                                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                                        <td class="py-3 px-4">{{ $index + 1 }}</td>
                                        <td class="py-3 px-4 font-semibold text-gray-600">{{ $name }}</td>
                                        <td class="py-3 px-4 text-center">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-blue-100 text-blue-700">
                                                {{ $this->topCustomers['orders'][$index] }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-right font-bold text-green-600">
                                            {{ $this->formatCurrency($this->topCustomers['spent'][$index]) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-8 text-center text-gray-500">
                                            No hay datos de clientes en este período
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            {{-- ========================================
         TABLA: Detalle de Órdenes
    ========================================= --}}
            <div class="max-w-[1920px] mx-auto px-4 sm:px-6 lg:px-8 pb-8">
                <div class="bg-white rounded-2xl shadow-lg p-6">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                        <h3 class="text-xl font-bold text-gray-900">📋 Detalle de Órdenes</h3>

                        {{-- Búsqueda --}}
                        <div class="relative flex-1 max-w-md">
                            <input type="text" wire:model.live.debounce.300ms="search"
                                placeholder="🔍 Buscar por # orden o cliente..."
                                class="w-full h-12 pl-4 pr-12 border-2 border-gray-300 rounded-xl text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200 transition-all duration-200">
                            @if ($search)
                                <button wire:click="$set('search', '')"
                                    class="absolute right-4 top-3 text-gray-400 hover:text-red-500">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            @endif
                        </div>
                    </div>

                    {{-- Tabla Responsive --}}
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b-2 border-gray-200">
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Orden</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Fecha</th>
                                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Cliente</th>
                                    <th class="text-center py-3 px-4 font-semibold text-gray-700">Items</th>
                                    <th class="text-right py-3 px-4 font-semibold text-gray-700">Total</th>
                                    <th class="text-center py-3 px-4 font-semibold text-gray-700">Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($orders as $order)
                                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                        <td class="py-3 px-4">
                                            <span
                                                class="font-mono font-bold text-indigo-600">#{{ $order->id }}</span>
                                        </td>
                                        <td class="py-3 px-4 text-sm text-gray-600">
                                            {{ $order->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="font-semibold text-gray-600">
                                                {{ $order->customer ? $order->customer->name : 'Sin cliente' }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-purple-100 text-purple-700">
                                                {{ $order->items }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-right font-bold text-green-600 text-lg">
                                            {{ $this->formatCurrency($order->total) }}
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            @if ($order->status === 'Delivered')
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                                    ✓ Entregado
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700">
                                                    ⏳ Pendiente
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-12 text-center">
                                            <div class="flex flex-col items-center gap-4">
                                                <div
                                                    class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center">
                                                    <svg class="w-10 h-10 text-gray-400" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                </div>
                                                <p class="text-gray-600 font-semibold">No hay órdenes en este período
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Paginación --}}
                    @if ($orders->hasPages())
                        <div class="mt-6">
                            {{ $orders->links() }}
                        </div>
                    @endif

                </div>
            </div>

        </div>

        {{-- ========================================
     SCRIPTS: ApexCharts + Listeners
    ========================================= --}}
        @push('scripts')
            {{-- ApexCharts CDN --}}
            <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

            <script>
                document.addEventListener('livewire:init', () => {

                    // ============================================
                    // VARIABLES GLOBALES PARA GRÁFICAS
                    // ============================================
                    let salesChart = null;
                    let productsChart = null;
                    let categoryChart = null;
                    let isUpdating = false; // Flag para evitar loops

                    // ============================================
                    // CONFIGURACIÓN DE GRÁFICAS
                    // ============================================

                    /**
                     * Gráfica de Líneas: Ventas en el Tiempo
                     */
                    function initSalesOverTimeChart() {
                        const salesData = @js($this->salesOverTimeData);

                        // Destruir gráfica anterior si existe
                        if (salesChart) {
                            salesChart.destroy();
                        }

                        const options = {
                            series: [{
                                    name: 'Ventas ($)',
                                    data: salesData.sales
                                },
                                {
                                    name: 'Órdenes',
                                    data: salesData.orders
                                }
                            ],
                            chart: {
                                type: 'line',
                                height: 350,
                                toolbar: {
                                    show: true,
                                    tools: {
                                        download: true,
                                        zoom: true,
                                        pan: true
                                    }
                                },
                                animations: {
                                    enabled: false // ✅ DESACTIVAR ANIMACIONES PARA EVITAR LAYOUT SHIFT
                                }
                            },
                            colors: ['#10b981', '#6366f1'],
                            dataLabels: {
                                enabled: false
                            },
                            stroke: {
                                curve: 'smooth',
                                width: 3
                            },
                            xaxis: {
                                categories: salesData.dates,
                                title: {
                                    text: 'Fecha'
                                }
                            },
                            yaxis: [{
                                    title: {
                                        text: 'Ventas ($)'
                                    },
                                    labels: {
                                        formatter: function(value) {
                                            return '$' + value.toFixed(2);
                                        }
                                    }
                                },
                                {
                                    opposite: true,
                                    title: {
                                        text: 'Órdenes'
                                    }
                                }
                            ],
                            tooltip: {
                                shared: true,
                                intersect: false
                            },
                            legend: {
                                position: 'top',
                                horizontalAlign: 'center'
                            },
                            grid: {
                                borderColor: '#e5e7eb'
                            }
                        };

                        salesChart = new ApexCharts(document.querySelector("#salesOverTimeChart"), options);
                        salesChart.render();
                    }

                    /**
                     * Gráfica de Barras: Top Productos
                     */
                    function initTopProductsChart() {
                        const productsData = @js($this->topProducts);

                        // Destruir gráfica anterior si existe
                        if (productsChart) {
                            productsChart.destroy();
                        }

                        const options = {
                            series: [{
                                name: 'Cantidad Vendida',
                                data: productsData.quantities
                            }],
                            chart: {
                                type: 'bar',
                                height: 350,
                                toolbar: {
                                    show: false
                                },
                                animations: {
                                    enabled: false // ✅ DESACTIVAR ANIMACIONES
                                }
                            },
                            colors: ['#8b5cf6'],
                            plotOptions: {
                                bar: {
                                    horizontal: true,
                                    borderRadius: 8,
                                    dataLabels: {
                                        position: 'top'
                                    }
                                }
                            },
                            dataLabels: {
                                enabled: true,
                                formatter: function(val) {
                                    return val;
                                },
                                offsetX: 30,
                                style: {
                                    fontSize: '12px',
                                    colors: ['#fff']
                                }
                            },
                            xaxis: {
                                categories: productsData.names,
                                title: {
                                    text: 'Unidades Vendidas'
                                }
                            },
                            tooltip: {
                                y: {
                                    formatter: function(value, {
                                        seriesIndex,
                                        dataPointIndex
                                    }) {
                                        const revenue = productsData.revenue[dataPointIndex];
                                        return value + ' unidades - $' + revenue.toFixed(2);
                                    }
                                }
                            }
                        };

                        productsChart = new ApexCharts(document.querySelector("#topProductsChart"), options);
                        productsChart.render();
                    }

                    /**
                     * Gráfica de Dona: Ventas por Categoría
                     */
                    function initSalesByCategoryChart() {
                        const categoryData = @js($this->salesByCategory);

                        // Destruir gráfica anterior si existe
                        if (categoryChart) {
                            categoryChart.destroy();
                        }

                        const options = {
                            series: categoryData.values,
                            chart: {
                                type: 'donut',
                                height: 350,
                                animations: {
                                    enabled: false // ✅ DESACTIVAR ANIMACIONES
                                }
                            },
                            labels: categoryData.labels,
                            colors: ['#6366f1', '#8b5cf6', '#ec4899', '#f59e0b', '#10b981'],
                            legend: {
                                position: 'bottom'
                            },
                            plotOptions: {
                                pie: {
                                    donut: {
                                        size: '65%',
                                        labels: {
                                            show: true,
                                            total: {
                                                show: true,
                                                label: 'Total',
                                                fontSize: '16px',
                                                fontWeight: 600,
                                                formatter: function(w) {
                                                    const total = w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                                    return '$' + total.toFixed(2);
                                                }
                                            }
                                        }
                                    }
                                }
                            },
                            dataLabels: {
                                enabled: true,
                                formatter: function(val) {
                                    return val.toFixed(1) + '%';
                                }
                            },
                            tooltip: {
                                y: {
                                    formatter: function(value) {
                                        return '$' + value.toFixed(2);
                                    }
                                }
                            }
                        };

                        categoryChart = new ApexCharts(document.querySelector("#salesByCategoryChart"), options);
                        categoryChart.render();
                    }

                    // ============================================
                    // INICIALIZAR GRÁFICAS
                    // ============================================

                    initSalesOverTimeChart();
                    initTopProductsChart();
                    initSalesByCategoryChart();

                    // ============================================
                    // RE-RENDERIZAR SOLO CUANDO SEA NECESARIO
                    // ============================================

                    Livewire.hook('morph.updated', ({
                        el,
                        component
                    }) => {
                        // ✅ SOLO actualizar si NO estamos ya actualizando
                        if (isUpdating) return;

                        isUpdating = true;

                        // ✅ DELAY para evitar múltiples renders
                        setTimeout(() => {
                            // Verificar que los contenedores existen
                            if (document.querySelector("#salesOverTimeChart") &&
                                document.querySelector("#topProductsChart") &&
                                document.querySelector("#salesByCategoryChart")) {

                                initSalesOverTimeChart();
                                initTopProductsChart();
                                initSalesByCategoryChart();
                            }

                            isUpdating = false;
                        }, 300); // ✅ Debounce de 300ms
                    });

                    // ============================================
                    // IMPRIMIR REPORTE
                    // ============================================

                    Livewire.on('print-report', () => {
                        window.print();
                    });

                });
            </script>

            {{-- Estilos para impresión --}}
            <style>
                /* ✅ ALTURA FIJA PARA CONTENEDORES DE GRÁFICAS */
                #salesOverTimeChart,
                #topProductsChart,
                #salesByCategoryChart {
                    min-height: 350px;
                    height: 350px;
                }

                @media print {

                    /* Ocultar elementos innecesarios al imprimir */
                    nav,
                    button,
                    .no-print {
                        display: none !important;
                    }

                    /* Ajustar página para impresión */
                    body {
                        background: white;
                    }

                    .bg-gradient-to-br {
                        background: white !important;
                    }
                }
            </style>
        @endpush
    </div>
</div>
{{-- Close your eyes. Count to one. That is how long forever feels. --}}
