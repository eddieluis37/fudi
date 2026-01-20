{{-- ========================================
     MODAL DE PAGO MÚLTIPLE - V1    
======================================== --}}

@if ($showPaymentModal)
    <div x-data="{ show: @entangle('showPaymentModal').live }" x-show="show" x-cloak @keydown.escape.window="$wire.closePaymentModal()"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[100] overflow-y-auto">

        {{-- Backdrop --}}
        <div class="fixed inset-0 bg-gradient-to-br from-indigo-900/95 via-purple-900/95 to-pink-900/95 backdrop-blur-xl"
            @click="$wire.closePaymentModal()"></div>

        {{-- Modal Container --}}
        <div class="flex items-center justify-center min-h-screen p-4">
            <div x-show="show" x-transition:enter="transform transition ease-out duration-300"
                x-transition:enter-start="scale-95 opacity-0 translate-y-4"
                x-transition:enter-end="scale-100 opacity-100 translate-y-0"
                x-transition:leave="transform transition ease-in duration-200"
                x-transition:leave-start="scale-100 opacity-100" x-transition:leave-end="scale-95 opacity-0"
                class="relative w-full max-w-2xl bg-white dark:bg-slate-900 rounded-3xl shadow-2xl overflow-hidden"
                @click.stop>

                {{-- ========================================
                     HEADER: Total y Estado
                ======================================== --}}
                <div class="relative bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 px-6 sm:px-8 py-6">

                    {{-- Fondo animado --}}
                    <div class="absolute inset-0 opacity-20">
                        <div
                            class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC40Ij48cGF0aCBkPSJNMzYgMzRjMC0yLjIxLTEuNzktNC00LTRzLTQgMS43OS00IDQgMS43OSA0IDQgNCA0LTEuNzkgNC00em0wLTEwYzAtMi4yMS0xLjc5LTQtNC00cy00IDEuNzktNCA0IDEuNzkgNCA0IDQgNC0xLjc5IDQtNHptMC0xMGMwLTIuMjEtMS43OS00LTQtNHMtNCAxLjc5LTQgNCAxLjc5IDQgNCA0IDQtMS43OSA0LTR6Ii8+PC9nPjwvZz48L3N2Zz4=')]">
                        </div>
                    </div>

                    <div class="relative z-10">
                        {{-- Título y Total --}}
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex-1">
                                <h2 class="text-2xl sm:text-3xl font-black text-white mb-1">
                                    💳 Procesar Pago
                                </h2>
                                <p class="text-white/80 text-sm">
                                    Orden de {{ $this->getCartItems() }} productos
                                </p>
                            </div>
                            <button @click="$wire.closePaymentModal()"
                                class="text-white hover:bg-white/20 rounded-xl p-2 transition-colors flex-shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        {{-- Total a Pagar (Grande) --}}
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                            <p class="text-white/70 text-sm font-semibold mb-1">Total a Pagar</p>
                            <p class="text-white text-4xl sm:text-5xl font-black">
                                ${{ number_format($totalToPay, 2) }}
                            </p>
                        </div>

                    </div>
                </div>

                {{-- ========================================
                     BODY: Métodos de Pago
                ======================================== --}}
                <div class="p-6 sm:p-8 space-y-6 max-h-[60vh] overflow-y-auto">

                    {{-- 💵 EFECTIVO --}}
                    <div
                        class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 rounded-2xl p-5 border-2 border-green-200 dark:border-green-800">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center text-2xl shadow-lg">
                                    💵
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-green-900 dark:text-green-100">Efectivo</h3>
                                    <p class="text-xs text-green-600 dark:text-green-400">Se calcula cambio</p>
                                </div>
                            </div>
                            @if ($remaining > 0)
                                <button wire:click="setRemainingAmount('cash')"
                                    class="px-3 py-1.5 bg-green-500 hover:bg-green-600 text-white text-xs font-bold rounded-lg transition-colors shadow-sm">
                                    Restante
                                </button>
                            @endif
                        </div>

                        {{-- Input con Display --}}
                        <div class="relative mb-3">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <span class="text-3xl font-bold text-green-600 dark:text-green-400">$</span>
                            </div>
                            <input type="text" wire:model.live="paymentCash" readonly
                                class="w-full pl-14 pr-4 py-6 text-3xl sm:text-4xl font-black text-center bg-white dark:bg-slate-800 border-3 border-green-300 dark:border-green-700 rounded-xl text-green-700 dark:text-green-300 shadow-inner cursor-default"
                                placeholder="0.00">
                        </div>

                        {{-- Teclado Numérico --}}
                        <div class="grid grid-cols-3 gap-2 mb-3">
                            @foreach (['1', '2', '3', '4', '5', '6', '7', '8', '9'] as $num)
                                <button type="button"
                                    @click="$wire.paymentCash = ($wire.paymentCash * 10) + {{ $num }}"
                                    class="h-14 bg-white dark:bg-slate-700 hover:bg-green-50 dark:hover:bg-green-900/30 border-2 border-green-200 dark:border-green-700 rounded-xl text-2xl font-bold text-slate-700 dark:text-slate-300 transition-all active:scale-95 shadow-sm">
                                    {{ $num }}
                                </button>
                            @endforeach
                            <button type="button" @click="$wire.paymentCash = ($wire.paymentCash * 10)"
                                class="col-span-2 h-14 bg-white dark:bg-slate-700 hover:bg-green-50 dark:hover:bg-green-900/30 border-2 border-green-200 dark:border-green-700 rounded-xl text-2xl font-bold text-slate-700 dark:text-slate-300 transition-all active:scale-95 shadow-sm">
                                0
                            </button>
                            <button type="button" wire:click="clearPaymentAmount('cash')"
                                class="h-14 bg-red-500 hover:bg-red-600 border-2 border-red-600 rounded-xl text-white font-bold transition-all active:scale-95 shadow-sm">
                                <svg class="w-6 h-6 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        {{-- Atajos Rápidos --}}
                        <div class="grid grid-cols-4 gap-2">
                            @foreach ([20, 50, 100, 500] as $amount)
                                <button type="button" @click="$wire.paymentCash = {{ $amount }}"
                                    class="py-2 bg-green-100 dark:bg-green-900/30 hover:bg-green-200 dark:hover:bg-green-900/50 border border-green-300 dark:border-green-700 rounded-lg text-xs font-bold text-green-700 dark:text-green-300 transition-all active:scale-95">
                                    ${{ $amount }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- 💳 TARJETA --}}
                    <div
                        class="bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 rounded-2xl p-5 border-2 border-blue-200 dark:border-blue-800">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center text-2xl shadow-lg">
                                    💳
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-blue-900 dark:text-blue-100">Tarjeta</h3>
                                    <p class="text-xs text-blue-600 dark:text-blue-400">Monto exacto</p>
                                </div>
                            </div>
                            @if ($remaining > 0)
                                <button wire:click="setRemainingAmount('card')"
                                    class="px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white text-xs font-bold rounded-lg transition-colors shadow-sm">
                                    Restante
                                </button>
                            @endif
                        </div>

                        {{-- Input con Display --}}
                        <div class="relative mb-3">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <span class="text-3xl font-bold text-blue-600 dark:text-blue-400">$</span>
                            </div>
                            <input type="text" wire:model.live="paymentCard" readonly
                                class="w-full pl-14 pr-4 py-6 text-3xl sm:text-4xl font-black text-center bg-white dark:bg-slate-800 border-3 border-blue-300 dark:border-blue-700 rounded-xl text-blue-700 dark:text-blue-300 shadow-inner cursor-default"
                                placeholder="0.00">
                        </div>

                        {{-- Teclado Numérico --}}
                        <div class="grid grid-cols-3 gap-2 mb-3">
                            @foreach (['1', '2', '3', '4', '5', '6', '7', '8', '9'] as $num)
                                <button type="button"
                                    @click="$wire.paymentCard = ($wire.paymentCard * 10) + {{ $num }}"
                                    class="h-14 bg-white dark:bg-slate-700 hover:bg-blue-50 dark:hover:bg-blue-900/30 border-2 border-blue-200 dark:border-blue-700 rounded-xl text-2xl font-bold text-slate-700 dark:text-slate-300 transition-all active:scale-95 shadow-sm">
                                    {{ $num }}
                                </button>
                            @endforeach
                            <button type="button" @click="$wire.paymentCard = ($wire.paymentCard * 10)"
                                class="col-span-2 h-14 bg-white dark:bg-slate-700 hover:bg-blue-50 dark:hover:bg-blue-900/30 border-2 border-blue-200 dark:border-blue-700 rounded-xl text-2xl font-bold text-slate-700 dark:text-slate-300 transition-all active:scale-95 shadow-sm">
                                0
                            </button>
                            <button type="button" wire:click="clearPaymentAmount('card')"
                                class="h-14 bg-red-500 hover:bg-red-600 border-2 border-red-600 rounded-xl text-white font-bold transition-all active:scale-95 shadow-sm">
                                <svg class="w-6 h-6 mx-auto" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        {{-- Referencia --}}
                        @if ($paymentCard > 0)
                            <input type="text" wire:model.live="cardReference"
                                placeholder="Últimos 4 dígitos de la tarjeta..." maxlength="20"
                                class="w-full px-4 py-3 bg-white dark:bg-slate-800 border-2 border-blue-300 dark:border-blue-700 rounded-xl text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-200 dark:focus:ring-blue-800 transition-all">
                        @endif
                    </div>

                    {{-- 🔄 TRANSFERENCIA --}}
                    <div
                        class="bg-gradient-to-br from-purple-50 to-pink-50 dark:from-purple-900/20 dark:to-pink-900/20 rounded-2xl p-5 border-2 border-purple-200 dark:border-purple-800">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-12 h-12 bg-purple-500 rounded-xl flex items-center justify-center text-2xl shadow-lg">
                                    🔄
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-purple-900 dark:text-purple-100">Transferencia
                                    </h3>
                                    <p class="text-xs text-purple-600 dark:text-purple-400">Monto exacto</p>
                                </div>
                            </div>
                            @if ($remaining > 0)
                                <button wire:click="setRemainingAmount('transfer')"
                                    class="px-3 py-1.5 bg-purple-500 hover:bg-purple-600 text-white text-xs font-bold rounded-lg transition-colors shadow-sm">
                                    Restante
                                </button>
                            @endif
                        </div>

                        {{-- Input con Display --}}
                        <div class="relative mb-3">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <span class="text-3xl font-bold text-purple-600 dark:text-purple-400">$</span>
                            </div>
                            <input type="text" wire:model.live="paymentTransfer" readonly
                                class="w-full pl-14 pr-4 py-6 text-3xl sm:text-4xl font-black text-center bg-white dark:bg-slate-800 border-3 border-purple-300 dark:border-purple-700 rounded-xl text-purple-700 dark:text-purple-300 shadow-inner cursor-default"
                                placeholder="0.00">
                        </div>

                        {{-- Teclado Numérico --}}
                        <div class="grid grid-cols-3 gap-2 mb-3">
                            @foreach (['1', '2', '3', '4', '5', '6', '7', '8', '9'] as $num)
                                <button type="button"
                                    @click="$wire.paymentTransfer = ($wire.paymentTransfer * 10) + {{ $num }}"
                                    class="h-14 bg-white dark:bg-slate-700 hover:bg-purple-50 dark:hover:bg-purple-900/30 border-2 border-purple-200 dark:border-purple-700 rounded-xl text-2xl font-bold text-slate-700 dark:text-slate-300 transition-all active:scale-95 shadow-sm">
                                    {{ $num }}
                                </button>
                            @endforeach
                            <button type="button" @click="$wire.paymentTransfer = ($wire.paymentTransfer * 10)"
                                class="col-span-2 h-14 bg-white dark:bg-slate-700 hover:bg-purple-50 dark:hover:bg-purple-900/30 border-2 border-purple-200 dark:border-purple-700 rounded-xl text-2xl font-bold text-slate-700 dark:text-slate-300 transition-all active:scale-95 shadow-sm">
                                0
                            </button>
                            <button type="button" wire:click="clearPaymentAmount('transfer')"
                                class="h-14 bg-red-500 hover:bg-red-600 border-2 border-red-600 rounded-xl text-white font-bold transition-all active:scale-95 shadow-sm">
                                <svg class="w-6 h-6 mx-auto" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        {{-- Referencia --}}
                        @if ($paymentTransfer > 0)
                            <input type="text" wire:model.live="transferReference"
                                placeholder="Número de operación o referencia..." maxlength="50"
                                class="w-full px-4 py-3 bg-white dark:bg-slate-800 border-2 border-purple-300 dark:border-purple-700 rounded-xl text-slate-900 dark:text-white focus:ring-4 focus:ring-purple-200 dark:focus:ring-purple-800 transition-all">
                        @endif
                    </div>

                </div>

                {{-- ========================================
                     FOOTER: Resumen y Acción
                ======================================== --}}
                <div
                    class="sticky bottom-0 bg-slate-50 dark:bg-slate-800 border-t-2 border-slate-200 dark:border-slate-700 px-6 sm:px-8 py-6 space-y-4">

                    {{-- Resumen de Pagos --}}
                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-semibold text-slate-600 dark:text-slate-400">Total a Pagar:</span>
                            <span
                                class="font-bold text-slate-900 dark:text-white">${{ number_format($totalToPay, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-semibold text-slate-600 dark:text-slate-400">Total Pagado:</span>
                            <span
                                class="font-bold {{ $totalPaid >= $totalToPay ? 'text-green-600' : 'text-orange-600' }}">
                                ${{ number_format($totalPaid, 2) }}
                            </span>
                        </div>
                        @if ($remaining > 0)
                            <div
                                class="flex items-center justify-between p-3 bg-orange-100 dark:bg-orange-900/30 rounded-xl">
                                <span class="font-bold text-orange-900 dark:text-orange-100">⚠️ Faltante:</span>
                                <span class="text-xl font-black text-orange-600 dark:text-orange-400">
                                    ${{ number_format($remaining, 2) }}
                                </span>
                            </div>
                        @endif
                        @if ($changeAmount > 0)
                            <div
                                class="flex items-center justify-between p-3 bg-green-100 dark:bg-green-900/30 rounded-xl">
                                <span class="font-bold text-green-900 dark:text-green-100">💵 Cambio:</span>
                                <span class="text-xl font-black text-green-600 dark:text-green-400">
                                    ${{ number_format($changeAmount, 2) }}
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Botones --}}
                    <div class="flex gap-3">
                        <button @click="$wire.closePaymentModal()"
                            class="flex-1 h-14 px-6 bg-slate-200 dark:bg-slate-700 hover:bg-slate-300 dark:hover:bg-slate-600 text-slate-900 dark:text-white font-bold rounded-xl transition-all duration-200 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            <span>Cancelar</span>
                        </button>

                        <button wire:click="processSale" wire:loading.attr="disabled"
                            class="flex-1 h-14 px-6 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 hover:from-indigo-700 hover:via-purple-700 hover:to-pink-700 disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 flex items-center justify-center gap-2">
                            <span wire:loading.remove wire:target="processSale" class="flex items-center gap-2">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>✨ Confirmar Pago</span>
                            </span>
                            <span wire:loading wire:target="processSale" class="flex items-center gap-2">
                                <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                <span>Procesando...</span>
                            </span>
                        </button>
                    </div>

                </div>

            </div>
        </div>
    </div>
@endif
