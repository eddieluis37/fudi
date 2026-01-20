<div>
    <div>
        {{-- ========================================
         SLIDE-OVER MODAL - CIERRE DE CAJA
    ======================================== --}}
        <div x-data="{ open: @entangle('showModal').live }" x-show="open" x-cloak class="modal-container"
            @keydown.escape.window="$wire.closeModal()">

            {{-- Overlay --}}
            <div x-show="open" x-transition:enter="transition-opacity ease-linear duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" class="modal-overlay" @click="$wire.closeModal()"></div>

            {{-- Panel Slide-Over --}}
            <div class="fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                <div x-show="open" x-transition:enter="transform transition ease-in-out duration-500"
                    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transform transition ease-in-out duration-500"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                    class="w-screen max-w-2xl">

                    <div
                        class="modal-content flex h-full flex-col bg-white dark:bg-slate-900 shadow-2xl overflow-hidden">

                        {{-- ========================================
                         HEADER
                    ======================================== --}}
                        <div
                            class="relative bg-gradient-to-r from-red-600 via-orange-600 to-amber-600 px-6 py-8 sm:px-8 overflow-hidden">
                            {{-- Animación de fondo --}}
                            <div class="absolute inset-0 opacity-20">
                                <div
                                    class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC40Ij48cGF0aCBkPSJNMzYgMzRjMC0yLjIxLTEuNzktNC00LTRzLTQgMS43OS00IDQgMS43OSA0IDQgNCA0LTEuNzkgNC00em0wLTEwYzAtMi4yMS0xLjc5LTQtNC00cy00IDEuNzktNCA0IDEuNzkgNCA0IDQgNC0xLjc5IDQtNHptMC0xMGMwLTIuMjEtMS43OS00LTQtNHMtNCAxLjc5LTQgNCAxLjc5IDQgNCA0IDQtMS43OSA0LTR6Ii8+PC9nPjwvZz48L3N2Zz4=')]">
                                </div>
                            </div>

                            <div class="relative z-10">
                                <div class="flex items-center justify-between mb-4">
                                    <h2 class="text-2xl sm:text-3xl font-bold text-white flex items-center space-x-3">
                                        <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                        </svg>
                                        <span>Cierre de Caja</span>
                                    </h2>
                                    <button wire:click="closeModal"
                                        class="text-white hover:text-red-100 transition-colors p-2 hover:bg-white/20 rounded-xl">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>

                                @if ($this->activeSession)
                                    <div class="grid grid-cols-2 gap-3">
                                        <div class="bg-white/20 backdrop-blur-sm rounded-xl p-3 border border-white/30">
                                            <p class="text-white/70 text-xs font-medium">Apertura</p>
                                            <p class="text-white text-lg font-bold">
                                                ${{ number_format($this->activeSession->opening_amount, 2) }}
                                            </p>
                                        </div>
                                        <div class="bg-white/20 backdrop-blur-sm rounded-xl p-3 border border-white/30">
                                            <p class="text-white/70 text-xs font-medium">Duración</p>
                                            <p class="text-white text-lg font-bold">
                                                {{ $this->activeSession->opened_at->diffForHumans(null, true) }}
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- ========================================
                         FORMULARIO
                    ======================================== --}}
                        <form wire:submit.prevent="closeSession" class="flex-1 overflow-y-auto">
                            <div class="px-6 py-6 sm:px-8 space-y-6">

                                {{-- Instrucciones --}}
                                <div
                                    class="bg-blue-50 dark:bg-blue-900/20 border-2 border-blue-200 dark:border-blue-800 rounded-xl p-4">
                                    <div class="flex items-start space-x-3">
                                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400 flex-shrink-0 mt-0.5"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <div class="flex-1">
                                            <p class="text-sm font-bold text-blue-900 dark:text-blue-100 mb-1">
                                                Instrucciones de Cierre
                                            </p>
                                            <p class="text-xs text-blue-700 dark:text-blue-300">
                                                Cuenta físicamente el dinero en caja e ingresa los montos reales para
                                                cada método de pago. El sistema calculará automáticamente las
                                                diferencias.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Efectivo --}}
                                <div
                                    class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 rounded-2xl p-5 border-2 border-green-200 dark:border-green-800">
                                    <div class="flex items-center justify-between mb-3">
                                        <label
                                            class="text-sm font-bold text-green-900 dark:text-green-100 flex items-center space-x-2">
                                            <span>💵</span>
                                            <span>Efectivo en Caja *</span>
                                        </label>
                                        @if ($isAdmin && $this->activeSession)
                                            <span
                                                class="text-xs font-medium text-green-700 dark:text-green-300 bg-green-100 dark:bg-green-900/50 px-2 py-1 rounded-lg">
                                                Esperado: ${{ number_format($this->expectedAmounts['cash'], 2) }}
                                            </span>
                                        @endif
                                    </div>

                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                            <span class="text-xl font-bold text-green-600 dark:text-green-400">$</span>
                                        </div>
                                        <input type="number" wire:model.live="closingCash" step="0.01"
                                            min="0"
                                            class="w-full pl-12 pr-4 py-4 text-2xl font-bold text-center bg-white dark:bg-slate-800 border-2 border-green-300 dark:border-green-700 rounded-xl focus:ring-4 focus:ring-green-200 dark:focus:ring-green-800 focus:border-green-500 text-green-700 dark:text-green-300 transition-all duration-200"
                                            placeholder="0.00">
                                    </div>
                                    @error('closingCash')
                                        <p class="mt-2 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Tarjeta --}}
                                <div
                                    class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 rounded-2xl p-5 border-2 border-blue-200 dark:border-blue-800">
                                    <div class="flex items-center justify-between mb-3">
                                        <label
                                            class="text-sm font-bold text-blue-900 dark:text-blue-100 flex items-center space-x-2">
                                            <span>💳</span>
                                            <span>Pagos con Tarjeta *</span>
                                        </label>
                                        @if ($isAdmin && $this->activeSession)
                                            <span
                                                class="text-xs font-medium text-blue-700 dark:text-blue-300 bg-blue-100 dark:bg-blue-900/50 px-2 py-1 rounded-lg">
                                                Esperado: ${{ number_format($this->expectedAmounts['card'], 2) }}
                                            </span>
                                        @endif
                                    </div>

                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                            <span class="text-xl font-bold text-blue-600 dark:text-blue-400">$</span>
                                        </div>
                                        <input type="number" wire:model.live="closingCard" step="0.01"
                                            min="0"
                                            class="w-full pl-12 pr-4 py-4 text-2xl font-bold text-center bg-white dark:bg-slate-800 border-2 border-blue-300 dark:border-blue-700 rounded-xl focus:ring-4 focus:ring-blue-200 dark:focus:ring-blue-800 focus:border-blue-500 text-blue-700 dark:text-blue-300 transition-all duration-200"
                                            placeholder="0.00">
                                    </div>
                                    @error('closingCard')
                                        <p class="mt-2 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Transferencia --}}
                                <div
                                    class="bg-gradient-to-br from-purple-50 to-pink-50 dark:from-purple-900/20 dark:to-pink-900/20 rounded-2xl p-5 border-2 border-purple-200 dark:border-purple-800">
                                    <div class="flex items-center justify-between mb-3">
                                        <label
                                            class="text-sm font-bold text-purple-900 dark:text-purple-100 flex items-center space-x-2">
                                            <span>🔄</span>
                                            <span>Transferencias *</span>
                                        </label>
                                        @if ($isAdmin && $this->activeSession)
                                            <span
                                                class="text-xs font-medium text-purple-700 dark:text-purple-300 bg-purple-100 dark:bg-purple-900/50 px-2 py-1 rounded-lg">
                                                Esperado: ${{ number_format($this->expectedAmounts['transfer'], 2) }}
                                            </span>
                                        @endif
                                    </div>

                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                            <span
                                                class="text-xl font-bold text-purple-600 dark:text-purple-400">$</span>
                                        </div>
                                        <input type="number" wire:model.live="closingTransfer" step="0.01"
                                            min="0"
                                            class="w-full pl-12 pr-4 py-4 text-2xl font-bold text-center bg-white dark:bg-slate-800 border-2 border-purple-300 dark:border-purple-700 rounded-xl focus:ring-4 focus:ring-purple-200 dark:focus:ring-purple-800 focus:border-purple-500 text-purple-700 dark:text-purple-300 transition-all duration-200"
                                            placeholder="0.00">
                                    </div>
                                    @error('closingTransfer')
                                        <p class="mt-2 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Total Reportado --}}
                                <div
                                    class="bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-800 dark:to-slate-900 rounded-2xl p-6 border-3 border-slate-300 dark:border-slate-700">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm font-medium text-slate-600 dark:text-slate-400 mb-1">
                                                💰 Total Reportado
                                            </p>
                                            <p class="text-3xl font-black text-slate-900 dark:text-white">
                                                ${{ number_format($this->closingTotal, 2) }}
                                            </p>
                                        </div>
                                        @if ($isAdmin && $this->activeSession)
                                            <div class="text-right">
                                                <p class="text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">
                                                    Esperado por Sistema
                                                </p>
                                                <p class="text-2xl font-bold text-slate-700 dark:text-slate-300">
                                                    ${{ number_format($this->expectedAmounts['total'], 2) }}
                                                </p>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Diferencia (solo admin) --}}
                                    @if ($isAdmin && $this->activeSession && abs($this->differences['total']) > 0.01)
                                        <div class="mt-4 pt-4 border-t-2 border-slate-200 dark:border-slate-700">
                                            <div class="flex items-center justify-between">
                                                <span
                                                    class="text-sm font-bold {{ $this->differences['total'] > 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                                    {{ $this->differences['total'] > 0 ? '📈 Sobrante' : '📉 Faltante' }}
                                                </span>
                                                <span
                                                    class="text-xl font-black {{ $this->differences['total'] > 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                                    ${{ number_format(abs($this->differences['total']), 2) }}
                                                </span>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                {{-- Notas Opcionales --}}
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                        📝 Notas de Cierre (Opcional)
                                    </label>
                                    <textarea wire:model="closingNotes" rows="3" placeholder="Observaciones del cierre, incidencias, etc."
                                        class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-orange-200 dark:focus:ring-orange-800 focus:border-orange-500 transition-all duration-200 text-slate-900 dark:text-white resize-none"
                                        maxlength="500"></textarea>
                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                        {{ strlen($closingNotes) }}/500 caracteres
                                    </p>
                                    @error('closingNotes')
                                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>

                            {{-- ========================================
                             FOOTER - BOTONES
                        ======================================== --}}
                            <div
                                class="border-t border-slate-200 dark:border-slate-700 px-6 py-6 sm:px-8 bg-slate-50 dark:bg-slate-800/50">
                                <div class="flex flex-col sm:flex-row gap-3">
                                    <button type="button" wire:click="closeModal"
                                        class="flex-1 px-6 py-4 bg-white dark:bg-slate-800 border-2 border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 font-bold rounded-xl hover:bg-slate-50 dark:hover:bg-slate-700 transition-all duration-300 shadow-lg hover:shadow-xl active:scale-95">
                                        Cancelar
                                    </button>
                                    <button type="submit" wire:loading.attr="disabled" wire:target="closeSession"
                                        class="flex-1 px-8 py-4 bg-gradient-to-r from-red-600 via-orange-600 to-amber-600 hover:from-red-700 hover:via-orange-700 hover:to-amber-700 text-white text-lg font-bold rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center space-x-3">
                                        <span wire:loading.remove wire:target="closeSession">
                                            🔒 Cerrar Caja
                                        </span>
                                        <span wire:loading wire:target="closeSession"
                                            class="flex items-center space-x-2">
                                            <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                                    stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor"
                                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                                </path>
                                            </svg>
                                            <span>Cerrando...</span>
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
         BOTÓN FLOTANTE PARA ABRIR MODAL
    ======================================== --}}
        @if ($this->activeSession)
            <div class="fixed bottom-6 right-6 z-50">
                <button wire:click="openModal"
                    class="group relative px-6 py-4 bg-gradient-to-r from-red-600 to-orange-600 hover:from-red-700 hover:to-orange-700 text-white font-bold rounded-2xl shadow-2xl hover:shadow-red-500/50 transition-all duration-300 transform hover:scale-105 active:scale-95 flex items-center space-x-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    <span>Cerrar Caja</span>
                    <span class="absolute -top-1 -right-1 w-3 h-3 bg-green-500 rounded-full animate-ping"></span>
                    <span class="absolute -top-1 -right-1 w-3 h-3 bg-green-500 rounded-full"></span>
                </button>
            </div>
        @endif
    </div>
</div>
