{{-- =========================================================
 MODAL DE PAGO MÚLTIPLE - V2 / LAYOUT HORIZONTAL (3 COLUMNAS)    
=============================================================== --}}

@if ($showPaymentModal)
    <div x-data="{ show: @entangle('showPaymentModal').live }" x-show="show" x-cloak @keydown.escape.window="$wire.closePaymentModal()"
        class="fixed inset-0 z-[10000]">

        {{-- Backdrop con blur --}}
        <div
            class="fixed inset-0 bg-gradient-to-br from-slate-900/98 via-indigo-900/98 to-purple-900/98 backdrop-blur-2xl">
        </div>

        {{-- Modal Fullscreen --}}
        <div x-show="show" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            class="relative h-full flex flex-col p-4 sm:p-6">

            {{-- ========================================
                 HEADER: Título + Total + Resumen
            ======================================== --}}
            <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-3xl p-6 shadow-2xl mb-4">
                <div class="flex items-center justify-between">
                    {{-- Título --}}
                    <div class="flex items-center gap-4">
                        <div
                            class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                            <span class="text-3xl">💳</span>
                        </div>
                        <div>
                            <h2 class="text-3xl font-black text-white">Procesar Pago</h2>
                            <p class="text-white/80 text-sm">{{ $this->getCartItems() }} productos</p>
                        </div>
                    </div>

                    {{-- Total a Pagar --}}
                    <div class="text-right">
                        <p class="text-white/70 text-sm font-semibold mb-1">Total a Pagar</p>
                        <p class="text-white text-5xl sm:text-6xl font-black tracking-tight">
                            ${{ number_format($totalToPay, 2) }}
                        </p>
                    </div>

                    {{-- Botón Cerrar --}}
                    <button @click="$wire.closePaymentModal()"
                        class="ml-6 w-12 h-12 bg-white/20 hover:bg-white/30 rounded-xl flex items-center justify-center transition-colors">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Resumen en vivo --}}
                <div class="grid grid-cols-3 gap-3 mt-4">
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-3 border border-white/20">
                        <p class="text-white/70 text-xs font-semibold mb-1">Pagado</p>
                        <p
                            class="text-white text-2xl font-bold {{ $totalPaid >= $totalToPay ? 'text-green-300' : 'text-orange-300' }}">
                            ${{ number_format($totalPaid, 2) }}
                        </p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-3 border border-white/20">
                        <p class="text-white/70 text-xs font-semibold mb-1">
                            @if ($remaining > 0)
                                ⚠️ Falta
                            @else
                                ✅ Completo
                            @endif
                        </p>
                        <p
                            class="text-white text-2xl font-bold {{ $remaining > 0 ? 'text-orange-300' : 'text-green-300' }}">
                            ${{ number_format($remaining, 2) }}
                        </p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-3 border border-white/20">
                        <p class="text-white/70 text-xs font-semibold mb-1">💵 Cambio</p>
                        <p class="text-white text-2xl font-bold text-green-300">
                            ${{ number_format($changeAmount, 2) }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- ========================================
                 BODY: 3 COLUMNAS (ZERO SCROLL)
            ======================================== --}}
            <div class="flex-1 grid grid-cols-1 lg:grid-cols-3 gap-4">

                {{-- ========================================
                     COLUMNA 1: 💵 EFECTIVO
                ======================================== --}}
                <div
                    class="bg-gradient-to-br from-green-500/10 to-emerald-500/10 rounded-2xl p-4 border-2 border-green-500/30 backdrop-blur-sm flex flex-col">

                    {{-- Header --}}
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-14 h-14 bg-green-500 rounded-xl flex items-center justify-center shadow-lg">
                                <span class="text-3xl">💵</span>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Efectivo</h3>
                                <p class="text-xs text-green-300">Se calcula cambio</p>
                            </div>
                        </div>
                        @if ($remaining > 0)
                            <button wire:click="setRemainingAmount('cash')"
                                class="px-3 py-1.5 bg-green-500 hover:bg-green-600 text-white text-xs font-bold rounded-lg transition-colors">
                                Restante
                            </button>
                        @endif
                    </div>

                    {{-- Display --}}
                    <div class="relative mb-3">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <span class="text-4xl font-bold text-green-400">$</span>
                        </div>
                        <input type="text" wire:model.live="paymentCash" readonly
                            class="w-full pl-16 pr-4 py-6 text-5xl font-black text-center bg-slate-900/50 border-3 border-green-500/50 rounded-xl text-green-300 shadow-inner cursor-default"
                            placeholder="0.00">
                    </div>

                    {{-- Teclado --}}
                    <div class="grid grid-cols-3 gap-2 mb-2">
                        @foreach (['1', '2', '3', '4', '5', '6', '7', '8', '9'] as $num)
                            <button type="button"
                                @click="$wire.paymentCash = ($wire.paymentCash * 10) + {{ $num }}"
                                class="h-14 bg-slate-800/80 hover:bg-green-600/30 border-2 border-green-500/30 rounded-xl text-2xl font-bold text-white transition-all active:scale-95">
                                {{ $num }}
                            </button>
                        @endforeach
                        <button type="button" @click="$wire.paymentCash = ($wire.paymentCash * 10)"
                            class="col-span-2 h-14 bg-slate-800/80 hover:bg-green-600/30 border-2 border-green-500/30 rounded-xl text-2xl font-bold text-white transition-all active:scale-95">
                            0
                        </button>
                        <button type="button" wire:click="clearPaymentAmount('cash')"
                            class="h-14 bg-red-500 hover:bg-red-600 rounded-xl text-white font-bold transition-all active:scale-95">
                            <svg class="w-6 h-6 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    {{-- Atajos --}}
                    <div class="grid grid-cols-4 gap-2">
                        @foreach ([20, 50, 100, 500] as $amount)
                            <button type="button" @click="$wire.paymentCash = {{ $amount }}"
                                class="py-2 bg-green-600/20 hover:bg-green-600/40 border border-green-500/50 rounded-lg text-xs font-bold text-green-300 transition-all active:scale-95">
                                ${{ $amount }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- ========================================
                     COLUMNA 2: 💳 TARJETA
                ======================================== --}}
                <div
                    class="bg-gradient-to-br from-blue-500/10 to-indigo-500/10 rounded-2xl p-4 border-2 border-blue-500/30 backdrop-blur-sm flex flex-col">

                    {{-- Header --}}
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-14 h-14 bg-blue-500 rounded-xl flex items-center justify-center shadow-lg">
                                <span class="text-3xl">💳</span>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Tarjeta</h3>
                                <p class="text-xs text-blue-300">Monto exacto</p>
                            </div>
                        </div>
                        @if ($remaining > 0)
                            <button wire:click="setRemainingAmount('card')"
                                class="px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white text-xs font-bold rounded-lg transition-colors">
                                Restante
                            </button>
                        @endif
                    </div>

                    {{-- Display --}}
                    <div class="relative mb-3">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <span class="text-4xl font-bold text-blue-400">$</span>
                        </div>
                        <input type="text" wire:model.live="paymentCard" readonly
                            class="w-full pl-16 pr-4 py-6 text-5xl font-black text-center bg-slate-900/50 border-3 border-blue-500/50 rounded-xl text-blue-300 shadow-inner cursor-default"
                            placeholder="0.00">
                    </div>

                    {{-- Teclado --}}
                    <div class="grid grid-cols-3 gap-2 mb-2">
                        @foreach (['1', '2', '3', '4', '5', '6', '7', '8', '9'] as $num)
                            <button type="button"
                                @click="$wire.paymentCard = ($wire.paymentCard * 10) + {{ $num }}"
                                class="h-14 bg-slate-800/80 hover:bg-blue-600/30 border-2 border-blue-500/30 rounded-xl text-2xl font-bold text-white transition-all active:scale-95">
                                {{ $num }}
                            </button>
                        @endforeach
                        <button type="button" @click="$wire.paymentCard = ($wire.paymentCard * 10)"
                            class="col-span-2 h-14 bg-slate-800/80 hover:bg-blue-600/30 border-2 border-blue-500/30 rounded-xl text-2xl font-bold text-white transition-all active:scale-95">
                            0
                        </button>
                        <button type="button" wire:click="clearPaymentAmount('card')"
                            class="h-14 bg-red-500 hover:bg-red-600 rounded-xl text-white font-bold transition-all active:scale-95">
                            <svg class="w-6 h-6 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    {{-- Referencia --}}
                    @if ($paymentCard > 0)
                        <input type="text" wire:model.live="cardReference" placeholder="Últimos 4 dígitos..."
                            maxlength="20"
                            class="w-full px-4 py-3 bg-slate-900/50 border-2 border-blue-500/50 rounded-xl text-white placeholder-blue-300/50 focus:ring-4 focus:ring-blue-500/30 transition-all">
                    @endif
                </div>

                {{-- ========================================
                     COLUMNA 3: 🔄 TRANSFERENCIA
                ======================================== --}}
                <div
                    class="bg-gradient-to-br from-purple-500/10 to-pink-500/10 rounded-2xl p-4 border-2 border-purple-500/30 backdrop-blur-sm flex flex-col">

                    {{-- Header --}}
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-14 h-14 bg-purple-500 rounded-xl flex items-center justify-center shadow-lg">
                                <span class="text-3xl">🔄</span>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Transferencia</h3>
                                <p class="text-xs text-purple-300">Monto exacto</p>
                            </div>
                        </div>
                        @if ($remaining > 0)
                            <button wire:click="setRemainingAmount('transfer')"
                                class="px-3 py-1.5 bg-purple-500 hover:bg-purple-600 text-white text-xs font-bold rounded-lg transition-colors">
                                Restante
                            </button>
                        @endif
                    </div>

                    {{-- Display --}}
                    <div class="relative mb-3">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <span class="text-4xl font-bold text-purple-400">$</span>
                        </div>
                        <input type="text" wire:model.live="paymentTransfer" readonly
                            class="w-full pl-16 pr-4 py-6 text-5xl font-black text-center bg-slate-900/50 border-3 border-purple-500/50 rounded-xl text-purple-300 shadow-inner cursor-default"
                            placeholder="0.00">
                    </div>

                    {{-- Teclado --}}
                    <div class="grid grid-cols-3 gap-2 mb-2">
                        @foreach (['1', '2', '3', '4', '5', '6', '7', '8', '9'] as $num)
                            <button type="button"
                                @click="$wire.paymentTransfer = ($wire.paymentTransfer * 10) + {{ $num }}"
                                class="h-14 bg-slate-800/80 hover:bg-purple-600/30 border-2 border-purple-500/30 rounded-xl text-2xl font-bold text-white transition-all active:scale-95">
                                {{ $num }}
                            </button>
                        @endforeach
                        <button type="button" @click="$wire.paymentTransfer = ($wire.paymentTransfer * 10)"
                            class="col-span-2 h-14 bg-slate-800/80 hover:bg-purple-600/30 border-2 border-purple-500/30 rounded-xl text-2xl font-bold text-white transition-all active:scale-95">
                            0
                        </button>
                        <button type="button" wire:click="clearPaymentAmount('transfer')"
                            class="h-14 bg-red-500 hover:bg-red-600 rounded-xl text-white font-bold transition-all active:scale-95">
                            <svg class="w-6 h-6 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    {{-- Referencia --}}
                    @if ($paymentTransfer > 0)
                        <input type="text" wire:model.live="transferReference" placeholder="Núm. operación..."
                            maxlength="50"
                            class="w-full px-4 py-3 bg-slate-900/50 border-2 border-purple-500/50 rounded-xl text-white placeholder-purple-300/50 focus:ring-4 focus:ring-purple-500/30 transition-all">
                    @endif
                </div>

            </div>

            {{-- ========================================
                 FOOTER: BOTÓN PROCESAR (SIEMPRE VISIBLE)
            ======================================== --}}
            <div class="mt-4 flex gap-3">
                <button @click="$wire.closePaymentModal()"
                    class="h-16 px-8 bg-slate-800/80 hover:bg-slate-700/80 text-white font-bold rounded-2xl transition-all duration-200 border-2 border-slate-600/50">
                    Cancelar
                </button>

                <button wire:click="processSale" wire:loading.attr="disabled"
                    class="flex-1 h-16 px-8 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 hover:from-indigo-700 hover:via-purple-700 hover:to-pink-700 disabled:opacity-50 disabled:cursor-not-allowed text-white text-xl font-black rounded-2xl shadow-2xl hover:shadow-pink-500/50 transition-all duration-200 flex items-center justify-center gap-3">
                    <span wire:loading.remove wire:target="processSale" class="flex items-center gap-3">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>✨ CONFIRMAR PAGO</span>
                    </span>
                    <span wire:loading wire:target="processSale" class="flex items-center gap-3">
                        <svg class="animate-spin h-6 w-6" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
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
@endif
