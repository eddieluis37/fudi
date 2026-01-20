<div>
    <div>
        <div
            class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 dark:from-slate-900 dark:via-blue-950 dark:to-indigo-950">

            {{-- ========================================
             HEADER CON ESTADÍSTICAS
        ======================================== --}}
            <div
                class="sticky-header bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl border-b border-indigo-100 dark:border-indigo-900/50 shadow-lg">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">

                    {{-- Header Principal --}}
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
                        <div>
                            <h1
                                class="text-3xl sm:text-4xl font-bold bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 bg-clip-text text-transparent">
                                📊 Historial de Cajas
                            </h1>
                            <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                                Registro completo de sesiones y movimientos
                            </p>
                        </div>

                        {{-- Botones de Exportación --}}
                        <div class="flex items-center gap-3">
                            <button wire:click="exportPDF"
                                class="px-4 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-xl transition-all duration-200 flex items-center space-x-2 shadow-lg hover:shadow-xl active:scale-95">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                                <span class="hidden sm:inline">PDF</span>
                            </button>
                            <button wire:click="exportExcel"
                                class="px-4 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-xl transition-all duration-200 flex items-center space-x-2 shadow-lg hover:shadow-xl active:scale-95">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span class="hidden sm:inline">Excel</span>
                            </button>
                        </div>
                    </div>

                    {{-- Estadísticas Grid --}}
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-4">
                        {{-- Total Sesiones --}}
                        <div
                            class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl p-4 shadow-lg hover:shadow-xl transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-indigo-100 text-xs font-medium">Total Sesiones</p>
                                    <p class="text-white text-2xl font-bold mt-1">{{ $this->stats['total_sessions'] }}
                                    </p>
                                </div>
                                <div class="bg-white/20 rounded-xl p-2">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- Total Ventas --}}
                        <div
                            class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-4 shadow-lg hover:shadow-xl transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-green-100 text-xs font-medium">Total Ventas</p>
                                    <p class="text-white text-2xl font-bold mt-1">
                                        ${{ number_format($this->stats['total_sales'], 0) }}</p>
                                </div>
                                <div class="bg-white/20 rounded-xl p-2">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- Sesiones Abiertas --}}
                        <div
                            class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-4 shadow-lg hover:shadow-xl transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-blue-100 text-xs font-medium">Abiertas</p>
                                    <p class="text-white text-2xl font-bold mt-1">{{ $this->stats['open_sessions'] }}
                                    </p>
                                </div>
                                <div class="bg-white/20 rounded-xl p-2">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- Pendientes Aprobación --}}
                        <div
                            class="bg-gradient-to-br from-yellow-500 to-orange-600 rounded-xl p-4 shadow-lg hover:shadow-xl transition-all duration-300">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-yellow-100 text-xs font-medium">Pend. Aprobación</p>
                                    <p class="text-white text-2xl font-bold mt-1">{{ $this->stats['pending_approval'] }}
                                    </p>
                                </div>
                                <div class="bg-white/20 rounded-xl p-2">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Barra de Filtros --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                        {{-- Búsqueda --}}
                        <div class="lg:col-span-2">
                            <input type="text" wire:model.live.debounce.300ms="search"
                                placeholder="🔍 Buscar por usuario..."
                                class="w-full px-4 py-3 bg-white dark:bg-slate-800 border-2 border-indigo-200 dark:border-indigo-800 rounded-xl focus:ring-4 focus:ring-indigo-300 dark:focus:ring-indigo-700 focus:border-indigo-500 transition-all duration-200 text-slate-900 dark:text-white">
                        </div>

                        {{-- Filtro Status --}}
                        <div>
                            <select wire:model.live="filterStatus"
                                class="w-full px-4 py-3 bg-white dark:bg-slate-800 border-2 border-indigo-200 dark:border-indigo-800 rounded-xl focus:ring-4 focus:ring-indigo-300 dark:focus:ring-indigo-700 focus:border-indigo-500 transition-all duration-200 text-slate-900 dark:text-white cursor-pointer">
                                <option value="all">Todos los estados</option>
                                <option value="open">Abiertas</option>
                                <option value="closed">Cerradas</option>
                                <option value="approved">Aprobadas</option>
                                <option value="rejected">Rechazadas</option>
                            </select>
                        </div>

                        {{-- Filtro Usuario (solo admin) --}}
                        @if ($isAdmin)
                            <div>
                                <select wire:model.live="filterUser"
                                    class="w-full px-4 py-3 bg-white dark:bg-slate-800 border-2 border-indigo-200 dark:border-indigo-800 rounded-xl focus:ring-4 focus:ring-indigo-300 dark:focus:ring-indigo-700 focus:border-indigo-500 transition-all duration-200 text-slate-900 dark:text-white cursor-pointer">
                                    <option value="all">Todos los usuarios</option>
                                    @foreach ($this->users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        {{-- Botón Limpiar Filtros --}}
                        <div>
                            <button wire:click="clearFilters"
                                class="w-full px-4 py-3 bg-slate-200 dark:bg-slate-700 hover:bg-slate-300 dark:hover:bg-slate-600 text-slate-900 dark:text-white font-semibold rounded-xl transition-all duration-200 flex items-center justify-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                <span>Limpiar</span>
                            </button>
                        </div>
                    </div>

                    {{-- Filtros de Fecha --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1">Fecha
                                Desde</label>
                            <input type="date" wire:model.live="dateFrom"
                                class="w-full px-4 py-3 bg-white dark:bg-slate-800 border-2 border-indigo-200 dark:border-indigo-800 rounded-xl focus:ring-4 focus:ring-indigo-300 dark:focus:ring-indigo-700 focus:border-indigo-500 transition-all duration-200 text-slate-900 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1">Fecha
                                Hasta</label>
                            <input type="date" wire:model.live="dateTo"
                                class="w-full px-4 py-3 bg-white dark:bg-slate-800 border-2 border-indigo-200 dark:border-indigo-800 rounded-xl focus:ring-4 focus:ring-indigo-300 dark:focus:ring-indigo-700 focus:border-indigo-500 transition-all duration-200 text-slate-900 dark:text-white">
                        </div>
                    </div>

                </div>
            </div>

            {{-- ========================================
             TABLA DE SESIONES
        ======================================== --}}
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

                @if ($sessions->count() > 0)
                    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
                                    <tr>
                                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">
                                            Usuario</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">
                                            Apertura</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">
                                            Cierre</th>
                                        <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider">
                                            Monto Inicial</th>
                                        <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider">
                                            Total Final</th>
                                        <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider">
                                            Estado</th>
                                        <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider">
                                            Acciones</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                                    @foreach ($sessions as $session)
                                        <tr
                                            class="hover:bg-indigo-50 dark:hover:bg-indigo-900/20 transition-colors duration-150">
                                            {{-- Usuario --}}
                                            <td class="px-6 py-4">
                                                <div class="flex items-center space-x-3">
                                                    <div
                                                        class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold">
                                                        {{ substr($session->user->name, 0, 2) }}
                                                    </div>
                                                    <div>
                                                        <p class="font-semibold text-slate-900 dark:text-white">
                                                            {{ $session->user->name }}</p>
                                                        <p class="text-xs text-slate-500 dark:text-slate-400">
                                                            {{ $session->user->email }}</p>
                                                    </div>
                                                </div>
                                            </td>

                                            {{-- Apertura --}}
                                            <td class="px-6 py-4">
                                                <p class="text-sm font-medium text-slate-900 dark:text-white">
                                                    {{ $session->opened_at->format('d/m/Y') }}
                                                </p>
                                                <p class="text-xs text-slate-500 dark:text-slate-400">
                                                    {{ $session->opened_at->format('h:i A') }}
                                                </p>
                                            </td>

                                            {{-- Cierre --}}
                                            <td class="px-6 py-4">
                                                @if ($session->closed_at)
                                                    <p class="text-sm font-medium text-slate-900 dark:text-white">
                                                        {{ $session->closed_at->format('d/m/Y') }}
                                                    </p>
                                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                                        {{ $session->closed_at->format('h:i A') }}
                                                    </p>
                                                @else
                                                    <span class="text-sm text-slate-400 dark:text-slate-500">-</span>
                                                @endif
                                            </td>

                                            {{-- Monto Inicial --}}
                                            <td class="px-6 py-4 text-right">
                                                <p class="text-sm font-bold text-green-600 dark:text-green-400">
                                                    ${{ number_format($session->opening_amount, 2) }}
                                                </p>
                                            </td>

                                            {{-- Total Final --}}
                                            <td class="px-6 py-4 text-right">
                                                @if ($session->closing_total)
                                                    <p class="text-sm font-bold text-blue-600 dark:text-blue-400">
                                                        ${{ number_format($session->closing_total, 2) }}
                                                    </p>
                                                @else
                                                    <span class="text-sm text-slate-400 dark:text-slate-500">-</span>
                                                @endif
                                            </td>

                                            {{-- Estado --}}
                                            <td class="px-6 py-4 text-center">
                                                @php
                                                    $statusColors = [
                                                        'open' =>
                                                            'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300',
                                                        'closed' =>
                                                            'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300',
                                                        'approved' =>
                                                            'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300',
                                                        'rejected' =>
                                                            'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300',
                                                    ];
                                                @endphp
                                                <span
                                                    class="px-3 py-1 text-xs font-bold rounded-full {{ $statusColors[$session->status] ?? 'bg-gray-100 text-gray-800' }}">
                                                    {{ $session->status_text }}
                                                </span>
                                            </td>

                                            {{-- Acciones --}}
                                            <td class="px-6 py-4">
                                                <div class="flex items-center justify-center space-x-2">
                                                    {{-- Ver Detalles --}}
                                                    <button wire:click="viewDetails({{ $session->id }})"
                                                        class="p-2 bg-indigo-100 dark:bg-indigo-900/30 hover:bg-indigo-200 dark:hover:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 rounded-lg transition-all duration-200"
                                                        title="Ver detalles">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                        </svg>
                                                    </button>

                                                    {{-- Aprobar/Rechazar (solo admin y sesiones cerradas) --}}
                                                    @if ($isAdmin && $session->status === 'closed')
                                                        <button
                                                            wire:click="openApprovalModal({{ $session->id }}, 'approve')"
                                                            class="p-2 bg-green-100 dark:bg-green-900/30 hover:bg-green-200 dark:hover:bg-green-900/50 text-green-600 dark:text-green-400 rounded-lg transition-all duration-200"
                                                            title="Aprobar">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                        </button>

                                                        <button
                                                            wire:click="openApprovalModal({{ $session->id }}, 'reject')"
                                                            class="p-2 bg-red-100 dark:bg-red-900/30 hover:bg-red-200 dark:hover:bg-red-900/50 text-red-600 dark:text-red-400 rounded-lg transition-all duration-200"
                                                            title="Rechazar">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Paginación --}}
                        <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-700">
                            {{ $sessions->links() }}
                        </div>
                    </div>
                @else
                    {{-- Estado Vacío --}}
                    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-xl p-12 text-center">
                        <div
                            class="w-24 h-24 mx-auto bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-900/30 dark:to-purple-900/30 rounded-full flex items-center justify-center mb-6">
                            <svg class="w-12 h-12 text-indigo-600 dark:text-indigo-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 dark:text-white mb-2">
                            No se encontraron sesiones
                        </h3>
                        <p class="text-slate-600 dark:text-slate-400">
                            Ajusta los filtros para ver más resultados
                        </p>
                    </div>
                @endif

            </div>

        </div>

        {{-- ========================================
         MODAL DE DETALLE DE SESIÓN
    ======================================== --}}
        <div x-data="{ open: @entangle('showDetailModal').live }" x-show="open" x-cloak class="fixed inset-0 z-[5001] overflow-y-auto"
            @keydown.escape.window="$wire.closeDetailModal()">

            {{-- Overlay --}}
            <div x-show="open" x-transition:enter="transition-opacity ease-linear duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-linear duration-300"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm z-[5000]" @click="$wire.closeDetailModal()">
            </div>

            {{-- Modal Content --}}
            <div class="relative min-h-screen flex items-center justify-center p-4 z-[5002]">
                <div x-show="open" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 scale-95"
                    class="relative bg-white dark:bg-slate-900 rounded-3xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden z-[5003]">

                    @if ($this->selectedSession)
                        {{-- Header --}}
                        <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 px-8 py-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-2xl font-bold text-white mb-1">
                                        Detalle de Sesión #{{ $this->selectedSession->id }}
                                    </h3>
                                    <p class="text-indigo-100 text-sm">
                                        {{ $this->selectedSession->user->name }} •
                                        {{ $this->selectedSession->opened_at->format('d/m/Y h:i A') }}
                                    </p>
                                </div>
                                <button @click="$wire.closeDetailModal()"
                                    class="text-white hover:bg-white/20 rounded-xl p-2 transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Body --}}
                        <div class="p-8 overflow-y-auto max-h-[calc(90vh-200px)]">

                            {{-- Estado --}}
                            <div class="mb-6">
                                @php
                                    $statusConfig = [
                                        'open' => [
                                            'color' => 'green',
                                            'icon' =>
                                                'M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z',
                                        ],
                                        'closed' => [
                                            'color' => 'yellow',
                                            'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                                        ],
                                        'approved' => [
                                            'color' => 'blue',
                                            'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                                        ],
                                        'rejected' => [
                                            'color' => 'red',
                                            'icon' =>
                                                'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z',
                                        ],
                                    ];
                                    $config = $statusConfig[$this->selectedSession->status] ?? [
                                        'color' => 'gray',
                                        'icon' => '',
                                    ];
                                @endphp
                                <div
                                    class="inline-flex items-center space-x-3 bg-{{ $config['color'] }}-100 dark:bg-{{ $config['color'] }}-900/30 px-6 py-3 rounded-2xl">
                                    <svg class="w-6 h-6 text-{{ $config['color'] }}-600 dark:text-{{ $config['color'] }}-400"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="{{ $config['icon'] }}" />
                                    </svg>
                                    <span
                                        class="text-lg font-bold text-{{ $config['color'] }}-900 dark:text-{{ $config['color'] }}-100">
                                        {{ $this->selectedSession->status_text }}
                                    </span>
                                </div>
                            </div>

                            {{-- Información General --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                                {{-- Apertura --}}
                                <div
                                    class="bg-green-50 dark:bg-green-900/20 rounded-2xl p-6 border-2 border-green-200 dark:border-green-800">
                                    <h4
                                        class="text-sm font-bold text-green-900 dark:text-green-100 mb-4 flex items-center space-x-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                        </svg>
                                        <span>Apertura</span>
                                    </h4>
                                    <p class="text-3xl font-black text-green-700 dark:text-green-300 mb-2">
                                        ${{ number_format($this->selectedSession->opening_amount, 2) }}
                                    </p>
                                    <p class="text-sm text-green-600 dark:text-green-400">
                                        {{ $this->selectedSession->opened_at->format('d/m/Y h:i A') }}
                                    </p>
                                    @if ($this->selectedSession->opening_notes)
                                        <div class="mt-3 pt-3 border-t border-green-200 dark:border-green-800">
                                            <p class="text-xs font-semibold text-green-700 dark:text-green-300 mb-1">
                                                Notas:</p>
                                            <p class="text-sm text-green-600 dark:text-green-400">
                                                {{ $this->selectedSession->opening_notes }}</p>
                                        </div>
                                    @endif
                                </div>

                                {{-- Cierre --}}
                                <div
                                    class="bg-red-50 dark:bg-red-900/20 rounded-2xl p-6 border-2 border-red-200 dark:border-red-800">
                                    <h4
                                        class="text-sm font-bold text-red-900 dark:text-red-100 mb-4 flex items-center space-x-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                        </svg>
                                        <span>Cierre</span>
                                    </h4>
                                    @if ($this->selectedSession->closed_at)
                                        <p class="text-3xl font-black text-red-700 dark:text-red-300 mb-2">
                                            ${{ number_format($this->selectedSession->closing_total, 2) }}
                                        </p>
                                        <p class="text-sm text-red-600 dark:text-red-400">
                                            {{ $this->selectedSession->closed_at->format('d/m/Y h:i A') }}
                                        </p>
                                        @if ($this->selectedSession->closing_notes)
                                            <div class="mt-3 pt-3 border-t border-red-200 dark:border-red-800">
                                                <p class="text-xs font-semibold text-red-700 dark:text-red-300 mb-1">
                                                    Notas:</p>
                                                <p class="text-sm text-red-600 dark:text-red-400">
                                                    {{ $this->selectedSession->closing_notes }}</p>
                                            </div>
                                        @endif
                                    @else
                                        <p class="text-xl font-bold text-red-400 dark:text-red-500">Sesión abierta</p>
                                    @endif
                                </div>
                            </div>

                            {{-- Desglose de Métodos de Pago (solo si está cerrada) --}}
                            @if ($this->selectedSession->closed_at)
                                <div class="mb-8">
                                    <h4 class="text-lg font-bold text-slate-900 dark:text-white mb-4">
                                        💰 Desglose por Método de Pago
                                    </h4>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                        {{-- Efectivo --}}
                                        <div
                                            class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 rounded-xl p-4 border border-green-200 dark:border-green-800">
                                            <p class="text-xs font-semibold text-green-600 dark:text-green-400 mb-2">💵
                                                Efectivo</p>
                                            <p class="text-2xl font-bold text-green-700 dark:text-green-300 mb-1">
                                                ${{ number_format($this->selectedSession->closing_cash, 2) }}
                                            </p>
                                            @if ($isAdmin)
                                                <p class="text-xs text-green-600 dark:text-green-400">
                                                    Esperado:
                                                    ${{ number_format($this->selectedSession->expected_cash, 2) }}
                                                </p>
                                                @if (abs($this->selectedSession->difference_cash) > 0.01)
                                                    <p
                                                        class="text-xs font-bold {{ $this->selectedSession->difference_cash > 0 ? 'text-green-700' : 'text-red-600' }}">
                                                        {{ $this->selectedSession->difference_cash > 0 ? '+' : '' }}${{ number_format($this->selectedSession->difference_cash, 2) }}
                                                    </p>
                                                @endif
                                            @endif
                                        </div>

                                        {{-- Tarjeta --}}
                                        <div
                                            class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 rounded-xl p-4 border border-blue-200 dark:border-blue-800">
                                            <p class="text-xs font-semibold text-blue-600 dark:text-blue-400 mb-2">💳
                                                Tarjeta</p>
                                            <p class="text-2xl font-bold text-blue-700 dark:text-blue-300 mb-1">
                                                ${{ number_format($this->selectedSession->closing_card, 2) }}
                                            </p>
                                            @if ($isAdmin)
                                                <p class="text-xs text-blue-600 dark:text-blue-400">
                                                    Esperado:
                                                    ${{ number_format($this->selectedSession->expected_card, 2) }}
                                                </p>
                                                @if (abs($this->selectedSession->difference_card) > 0.01)
                                                    <p
                                                        class="text-xs font-bold {{ $this->selectedSession->difference_card > 0 ? 'text-green-700' : 'text-red-600' }}">
                                                        {{ $this->selectedSession->difference_card > 0 ? '+' : '' }}${{ number_format($this->selectedSession->difference_card, 2) }}
                                                    </p>
                                                @endif
                                            @endif
                                        </div>

                                        {{-- Transferencia --}}
                                        <div
                                            class="bg-gradient-to-br from-purple-50 to-pink-50 dark:from-purple-900/20 dark:to-pink-900/20 rounded-xl p-4 border border-purple-200 dark:border-purple-800">
                                            <p class="text-xs font-semibold text-purple-600 dark:text-purple-400 mb-2">
                                                🔄 Transferencia</p>
                                            <p class="text-2xl font-bold text-purple-700 dark:text-purple-300 mb-1">
                                                ${{ number_format($this->selectedSession->closing_transfer, 2) }}
                                            </p>
                                            @if ($isAdmin)
                                                <p class="text-xs text-purple-600 dark:text-purple-400">
                                                    Esperado:
                                                    ${{ number_format($this->selectedSession->expected_transfer, 2) }}
                                                </p>
                                                @if (abs($this->selectedSession->difference_transfer) > 0.01)
                                                    <p
                                                        class="text-xs font-bold {{ $this->selectedSession->difference_transfer > 0 ? 'text-green-700' : 'text-red-600' }}">
                                                        {{ $this->selectedSession->difference_transfer > 0 ? '+' : '' }}${{ number_format($this->selectedSession->difference_transfer, 2) }}
                                                    </p>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                {{-- Diferencia Total (solo admin) --}}
                                @if ($isAdmin && abs($this->selectedSession->difference_total) > 0.01)
                                    <div class="mb-8">
                                        <div
                                            class="bg-gradient-to-br {{ $this->selectedSession->difference_total > 0 ? 'from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border-green-300 dark:border-green-700' : 'from-red-50 to-orange-50 dark:from-red-900/20 dark:to-orange-900/20 border-red-300 dark:border-red-700' }} rounded-2xl p-6 border-2">
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <p
                                                        class="text-sm font-bold {{ $this->selectedSession->difference_total > 0 ? 'text-green-700 dark:text-green-300' : 'text-red-700 dark:text-red-300' }} mb-2">
                                                        {{ $this->selectedSession->difference_total > 0 ? '📈 Sobrante Total' : '📉 Faltante Total' }}
                                                    </p>
                                                    <p
                                                        class="text-4xl font-black {{ $this->selectedSession->difference_total > 0 ? 'text-green-700 dark:text-green-300' : 'text-red-700 dark:text-red-300' }}">
                                                        ${{ number_format(abs($this->selectedSession->difference_total), 2) }}
                                                    </p>
                                                </div>
                                                <div class="text-right">
                                                    <p
                                                        class="text-xs font-medium text-slate-600 dark:text-slate-400 mb-1">
                                                        Reportado</p>
                                                    <p class="text-lg font-bold text-slate-700 dark:text-slate-300">
                                                        ${{ number_format($this->selectedSession->closing_total, 2) }}
                                                    </p>
                                                    <p
                                                        class="text-xs font-medium text-slate-600 dark:text-slate-400 mb-1 mt-2">
                                                        Esperado</p>
                                                    <p class="text-lg font-bold text-slate-700 dark:text-slate-300">
                                                        ${{ number_format($this->selectedSession->expected_total, 2) }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endif

                            {{-- Información de Aprobación --}}
                            @if ($this->selectedSession->approved_at)
                                <div class="mb-8">
                                    <h4 class="text-lg font-bold text-slate-900 dark:text-white mb-4">
                                        ✅ Información de Aprobación
                                    </h4>
                                    <div
                                        class="bg-blue-50 dark:bg-blue-900/20 rounded-2xl p-6 border-2 border-blue-200 dark:border-blue-800">
                                        <div class="grid grid-cols-2 gap-4 mb-4">
                                            <div>
                                                <p class="text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                                                    Aprobado por:</p>
                                                <p class="text-sm font-bold text-blue-900 dark:text-blue-100">
                                                    {{ $this->selectedSession->approver->name }}
                                                </p>
                                            </div>
                                            <div>
                                                <p class="text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                                                    Fecha:</p>
                                                <p class="text-sm font-bold text-blue-900 dark:text-blue-100">
                                                    {{ $this->selectedSession->approved_at->format('d/m/Y h:i A') }}
                                                </p>
                                            </div>
                                        </div>
                                        @if ($this->selectedSession->approval_notes)
                                            <div class="pt-4 border-t border-blue-200 dark:border-blue-800">
                                                <p class="text-xs font-semibold text-blue-600 dark:text-blue-400 mb-1">
                                                    Notas:</p>
                                                <p class="text-sm text-blue-900 dark:text-blue-100">
                                                    {{ $this->selectedSession->approval_notes }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            {{-- Auditoría --}}
                            <div>
                                <h4 class="text-lg font-bold text-slate-900 dark:text-white mb-4">
                                    🔍 Información de Auditoría
                                </h4>
                                <div
                                    class="bg-slate-50 dark:bg-slate-800 rounded-2xl p-6 border border-slate-200 dark:border-slate-700">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        {{-- Apertura --}}
                                        <div>
                                            <p class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-3">
                                                APERTURA</p>
                                            <div class="space-y-2">
                                                <div>
                                                    <p class="text-xs text-slate-500 dark:text-slate-400">IP:</p>
                                                    <p class="text-sm font-mono text-slate-900 dark:text-white">
                                                        {{ $this->selectedSession->opening_ip ?? 'N/A' }}</p>
                                                </div>
                                                <div>
                                                    <p class="text-xs text-slate-500 dark:text-slate-400">User Agent:
                                                    </p>
                                                    <p
                                                        class="text-xs font-mono text-slate-700 dark:text-slate-300 break-all">
                                                        {{ Str::limit($this->selectedSession->opening_user_agent ?? 'N/A', 60) }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Cierre --}}
                                        @if ($this->selectedSession->closed_at)
                                            <div>
                                                <p class="text-xs font-bold text-slate-600 dark:text-slate-400 mb-3">
                                                    CIERRE</p>
                                                <div class="space-y-2">
                                                    <div>
                                                        <p class="text-xs text-slate-500 dark:text-slate-400">IP:</p>
                                                        <p class="text-sm font-mono text-slate-900 dark:text-white">
                                                            {{ $this->selectedSession->closing_ip ?? 'N/A' }}</p>
                                                    </div>
                                                    <div>
                                                        <p class="text-xs text-slate-500 dark:text-slate-400">User
                                                            Agent:</p>
                                                        <p
                                                            class="text-xs font-mono text-slate-700 dark:text-slate-300 break-all">
                                                            {{ Str::limit($this->selectedSession->closing_user_agent ?? 'N/A', 60) }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                        </div>

                        {{-- Footer --}}
                        <div
                            class="px-8 py-4 bg-slate-50 dark:bg-slate-800 border-t border-slate-200 dark:border-slate-700">
                            <button @click="$wire.closeDetailModal()"
                                class="w-full px-6 py-3 bg-slate-200 dark:bg-slate-700 hover:bg-slate-300 dark:hover:bg-slate-600 text-slate-900 dark:text-white font-bold rounded-xl transition-all duration-200">
                                Cerrar
                            </button>
                        </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- ========================================
         MODAL DE APROBACIÓN/RECHAZO (ADMIN)
    ======================================== --}}
        @if ($isAdmin)
            <div x-data="{ open: @entangle('showApprovalModal').live }" x-show="open" x-cloak class="fixed inset-0 z-[5001] overflow-y-auto"
                @keydown.escape.window="$wire.closeApprovalModal()">

                {{-- Overlay --}}
                <div x-show="open" x-transition:enter="transition-opacity ease-linear duration-300"
                    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                    x-transition:leave="transition-opacity ease-linear duration-300"
                    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="modal-overlay"
                    @click="$wire.closeApprovalModal()"></div>

                {{-- Modal Content --}}
                <div class="relative min-h-screen flex items-center justify-center p-4">
                    <div x-show="open" x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
                        class="modal-content bg-white dark:bg-slate-900 rounded-3xl shadow-2xl max-w-lg w-full overflow-hidden">

                        {{-- Header --}}
                        <div
                            class="bg-gradient-to-r {{ $approvalAction === 'approve' ? 'from-green-600 to-emerald-600' : 'from-red-600 to-orange-600' }} px-8 py-6">
                            <div class="flex items-center justify-between">
                                <h3 class="text-2xl font-bold text-white">
                                    {{ $approvalAction === 'approve' ? '✅ Aprobar Sesión' : '❌ Rechazar Sesión' }}
                                </h3>
                                <button @click="$wire.closeApprovalModal()"
                                    class="text-white hover:bg-white/20 rounded-xl p-2 transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Body --}}
                        <form wire:submit.prevent="processApproval">
                            <div class="p-8">
                                <p class="text-slate-700 dark:text-slate-300 mb-6">
                                    ¿Estás seguro de que deseas
                                    <strong
                                        class="{{ $approvalAction === 'approve' ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $approvalAction === 'approve' ? 'aprobar' : 'rechazar' }}
                                    </strong>
                                    esta sesión de caja?
                                </p>

                                {{-- Notas --}}
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                        Notas (Opcional)
                                    </label>
                                    <textarea wire:model="approvalNotes" rows="4" placeholder="Observaciones sobre la aprobación/rechazo..."
                                        class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-{{ $approvalAction === 'approve' ? 'green' : 'red' }}-200 dark:focus:ring-{{ $approvalAction === 'approve' ? 'green' : 'red' }}-800 focus:border-{{ $approvalAction === 'approve' ? 'green' : 'red' }}-500 transition-all duration-200 text-slate-900 dark:text-white resize-none"></textarea>
                                </div>
                            </div>

                            {{-- Footer --}}
                            <div
                                class="px-8 py-6 bg-slate-50 dark:bg-slate-800 border-t border-slate-200 dark:border-slate-700 flex gap-3">
                                <button type="button" @click="$wire.closeApprovalModal()"
                                    class="flex-1 px-6 py-3 bg-slate-200 dark:bg-slate-700 hover:bg-slate-300 dark:hover:bg-slate-600 text-slate-900 dark:text-white font-bold rounded-xl transition-all duration-200">
                                    Cancelar
                                </button>
                                <button type="submit"
                                    class="flex-1 px-6 py-3 bg-gradient-to-r {{ $approvalAction === 'approve' ? 'from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700' : 'from-red-600 to-orange-600 hover:from-red-700 hover:to-orange-700' }} text-white font-bold rounded-xl transition-all duration-200 shadow-lg hover:shadow-xl">
                                    {{ $approvalAction === 'approve' ? 'Aprobar' : 'Rechazar' }}
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        @endif

    </div>
</div>
