{{-- ===============================================================
    MODAL DE PAGO MÚLTIPLE - V2 / LAYOUT COMPACTO CON TABS 
==================================================================== --}}

@if ($showPaymentModal)
    <div x-data="{
        show: @entangle('showPaymentModal').live,
        activeTab: 'cash'
    }" x-show="show" x-cloak @keydown.escape.window="$wire.closePaymentModal()"
        class="fixed inset-0 z-[100]">

        {{-- Backdrop con blur --}}
        <div
            class="fixed inset-0 bg-gradient-to-br from-slate-900/98 via-indigo-900/98 to-purple-900/98 backdrop-blur-2xl">
        </div>

        {{-- Modal Fullscreen --}}
        <div x-show="show" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            class="relative h-full flex flex-col p-3 sm:p-4 max-w-4xl mx-auto">

            {{-- ========================================
                 HEADER: Título + Total + Resumen (REDUCIDO)
            ======================================== --}}
            <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-2xl p-4 shadow-2xl mb-3">
                <div class="flex items-center justify-between mb-3">
                    {{-- Título --}}
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                            <span class="text-2xl">💳</span>
                        </div>
                        <div>
                            <h2 class="text-2xl font-black text-white">Procesar Pago</h2>
                            <p class="text-white/80 text-xs">{{ $this->getCartItems() }} productos</p>
                        </div>
                    </div>

                    {{-- Total a Pagar --}}
                    <div class="text-right">
                        <p class="text-white/70 text-xs font-semibold mb-1">Total a Pagar</p>
                        <p class="text-white text-4xl font-black tracking-tight">
                            ${{ number_format($totalToPay, 2) }}
                        </p>
                    </div>

                    {{-- Botón Cerrar --}}
                    <button @click="$wire.closePaymentModal()"
                        class="ml-4 w-10 h-10 bg-white/20 hover:bg-white/30 rounded-xl flex items-center justify-center transition-colors">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Resumen en vivo (4 columnas) - REDUCIDO --}}
                <div class="grid grid-cols-4 gap-2">
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg p-2 border border-white/20">
                        <p class="text-white/70 text-xs font-semibold mb-0.5">💵 Efectivo</p>
                        <p class="text-white text-lg font-bold text-green-300">
                            ${{ number_format($paymentCash, 2) }}
                        </p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg p-2 border border-white/20">
                        <p class="text-white/70 text-xs font-semibold mb-0.5">💳 Tarjeta</p>
                        <p class="text-white text-lg font-bold text-blue-300">
                            ${{ number_format($paymentCard, 2) }}
                        </p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg p-2 border border-white/20">
                        <p class="text-white/70 text-xs font-semibold mb-0.5">🔄 Transfer</p>
                        <p class="text-white text-lg font-bold text-purple-300">
                            ${{ number_format($paymentTransfer, 2) }}
                        </p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg p-2 border border-white/20">
                        <p class="text-white/70 text-xs font-semibold mb-0.5">
                            @if ($remaining > 0)
                                ⚠️ Falta
                            @else
                                ✅ Cambio
                            @endif
                        </p>
                        <p
                            class="text-white text-lg font-bold {{ $remaining > 0 ? 'text-orange-300' : 'text-green-300' }}">
                            ${{ number_format($remaining > 0 ? $remaining : $changeAmount, 2) }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- ========================================
                 TABS: Selector de Método de Pago (REDUCIDO)
            ======================================== --}}
            <div class="flex gap-2 mb-3">
                {{-- Tab Efectivo --}}
                <button @click="activeTab = 'cash'"
                    class="flex-1 h-12 rounded-xl font-bold transition-all duration-200 flex items-center justify-center gap-2"
                    :class="activeTab === 'cash'
                        ?
                        'bg-gradient-to-r from-green-500 to-emerald-500 text-white shadow-lg scale-105' :
                        'bg-slate-800/50 text-slate-400 hover:bg-slate-700/50'">
                    <span class="text-xl">💵</span>
                    <span class="text-sm">Efectivo</span>
                </button>

                {{-- Tab Tarjeta --}}
                <button @click="activeTab = 'card'"
                    class="flex-1 h-12 rounded-xl font-bold transition-all duration-200 flex items-center justify-center gap-2"
                    :class="activeTab === 'card'
                        ?
                        'bg-gradient-to-r from-blue-500 to-indigo-500 text-white shadow-lg scale-105' :
                        'bg-slate-800/50 text-slate-400 hover:bg-slate-700/50'">
                    <span class="text-xl">💳</span>
                    <span class="text-sm">Tarjeta</span>
                </button>

                {{-- Tab Transferencia --}}
                <button @click="activeTab = 'transfer'"
                    class="flex-1 h-12 rounded-xl font-bold transition-all duration-200 flex items-center justify-center gap-2"
                    :class="activeTab === 'transfer'
                        ?
                        'bg-gradient-to-r from-purple-500 to-pink-500 text-white shadow-lg scale-105' :
                        'bg-slate-800/50 text-slate-400 hover:bg-slate-700/50'">
                    <span class="text-xl">🔄</span>
                    <span class="text-sm">Transfer</span>
                </button>
            </div>

            {{-- ========================================
                 ÁREA DE ENTRADA: Display + Teclado (AJUSTADO)
            ======================================== --}}
            <div class="flex-1 bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl p-4 backdrop-blur-sm border-2 min-h-0"
                :class="{
                    'border-green-500/50': activeTab === 'cash',
                    'border-blue-500/50': activeTab === 'card',
                    'border-purple-500/50': activeTab === 'transfer'
                }">

                {{-- Display Grande (REDUCIDO de py-8 → py-4) --}}
                <div class="relative mb-3">
                    {{-- Símbolo $ --}}
                    <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                        <span class="text-4xl font-bold"
                            :class="{
                                'text-green-400': activeTab === 'cash',
                                'text-blue-400': activeTab === 'card',
                                'text-purple-400': activeTab === 'transfer'
                            }">$</span>
                    </div>

                    {{-- Input Efectivo --}}
                    <input x-show="activeTab === 'cash'" type="text" wire:model.live="paymentCash" readonly
                        class="w-full pl-20 pr-4 py-4 text-5xl font-black text-center bg-slate-900/70 border-4 border-green-500/50 rounded-xl text-green-300 shadow-2xl cursor-default"
                        placeholder="0.00">

                    {{-- Input Tarjeta --}}
                    <input x-show="activeTab === 'card'" type="text" wire:model.live="paymentCard" readonly
                        class="w-full pl-20 pr-4 py-4 text-5xl font-black text-center bg-slate-900/70 border-4 border-blue-500/50 rounded-xl text-blue-300 shadow-2xl cursor-default"
                        placeholder="0.00">

                    {{-- Input Transferencia --}}
                    <input x-show="activeTab === 'transfer'" type="text" wire:model.live="paymentTransfer" readonly
                        class="w-full pl-20 pr-4 py-4 text-5xl font-black text-center bg-slate-900/70 border-4 border-purple-500/50 rounded-xl text-purple-300 shadow-2xl cursor-default"
                        placeholder="0.00">

                    {{-- Botón Restante (Flotante) --}}
                    @if ($remaining > 0)
                        <button x-show="activeTab === 'cash'" wire:click="setRemainingAmount('cash')"
                            class="absolute top-2 right-2 px-3 py-1.5 bg-green-500 hover:bg-green-600 text-white text-xs font-bold rounded-lg shadow-lg transition-colors">
                            Restante
                        </button>
                        <button x-show="activeTab === 'card'" wire:click="setRemainingAmount('card')"
                            class="absolute top-2 right-2 px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white text-xs font-bold rounded-lg shadow-lg transition-colors">
                            Restante
                        </button>
                        <button x-show="activeTab === 'transfer'" wire:click="setRemainingAmount('transfer')"
                            class="absolute top-2 right-2 px-3 py-1.5 bg-purple-500 hover:bg-purple-600 text-white text-xs font-bold rounded-lg shadow-lg transition-colors">
                            Restante
                        </button>
                    @endif
                </div>

                {{-- Teclado Numérico Compartido (REDUCIDO de h-16 → h-12) --}}
                <div class="grid grid-cols-3 gap-2 mb-3">
                    @foreach (['1', '2', '3', '4', '5', '6', '7', '8', '9'] as $num)
                        <button type="button"
                            @click="
                                    if (activeTab === 'cash') $wire.paymentCash = ($wire.paymentCash * 10) + {{ $num }};
                                    if (activeTab === 'card') $wire.paymentCard = ($wire.paymentCard * 10) + {{ $num }};
                                    if (activeTab === 'transfer') $wire.paymentTransfer = ($wire.paymentTransfer * 10) + {{ $num }};
                                "
                            class="h-12 bg-slate-700/80 hover:bg-slate-600/80 border-2 rounded-lg text-2xl font-bold text-white transition-all active:scale-95 shadow-lg"
                            :class="{
                                'border-green-500/50 hover:border-green-500': activeTab === 'cash',
                                'border-blue-500/50 hover:border-blue-500': activeTab === 'card',
                                'border-purple-500/50 hover:border-purple-500': activeTab === 'transfer'
                            }">
                            {{ $num }}
                        </button>
                    @endforeach
                    <button type="button"
                        @click="
                                if (activeTab === 'cash') $wire.paymentCash = ($wire.paymentCash * 10);
                                if (activeTab === 'card') $wire.paymentCard = ($wire.paymentCard * 10);
                                if (activeTab === 'transfer') $wire.paymentTransfer = ($wire.paymentTransfer * 10);
                            "
                        class="col-span-2 h-12 bg-slate-700/80 hover:bg-slate-600/80 border-2 rounded-lg text-2xl font-bold text-white transition-all active:scale-95 shadow-lg"
                        :class="{
                            'border-green-500/50 hover:border-green-500': activeTab === 'cash',
                            'border-blue-500/50 hover:border-blue-500': activeTab === 'card',
                            'border-purple-500/50 hover:border-purple-500': activeTab === 'transfer'
                        }">
                        0
                    </button>
                    <button type="button"
                        @click="
                                if (activeTab === 'cash') $wire.clearPaymentAmount('cash');
                                if (activeTab === 'card') $wire.clearPaymentAmount('card');
                                if (activeTab === 'transfer') $wire.clearPaymentAmount('transfer');
                            "
                        class="h-12 bg-red-500 hover:bg-red-600 rounded-lg text-white font-bold transition-all active:scale-95 shadow-lg">
                        <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Atajos Rápidos (Solo para Efectivo) - REDUCIDO --}}
                <div x-show="activeTab === 'cash'" class="grid grid-cols-4 gap-2 mb-3">
                    @foreach ([20, 50, 100, 500] as $amount)
                        <button type="button" @click="$wire.paymentCash = {{ $amount }}"
                            class="py-2 bg-green-600/30 hover:bg-green-600/50 border-2 border-green-500/50 rounded-lg text-xs font-bold text-green-300 transition-all active:scale-95">
                            ${{ $amount }}
                        </button>
                    @endforeach
                </div>

                {{-- Referencias (Tarjeta y Transferencia) - REDUCIDO --}}
                <div x-show="activeTab === 'card' && {{ $paymentCard }} > 0">
                    <input type="text" wire:model.live="cardReference"
                        placeholder="Últimos 4 dígitos de la tarjeta..." maxlength="20"
                        class="w-full px-3 py-2.5 text-sm bg-slate-900/70 border-2 border-blue-500/50 rounded-lg text-white placeholder-blue-300/50 focus:ring-4 focus:ring-blue-500/30 transition-all">
                </div>

                <div x-show="activeTab === 'transfer' && {{ $paymentTransfer }} > 0">
                    <input type="text" wire:model.live="transferReference"
                        placeholder="Número de operación o referencia..." maxlength="50"
                        class="w-full px-3 py-2.5 text-sm bg-slate-900/70 border-2 border-purple-500/50 rounded-lg text-white placeholder-purple-300/50 focus:ring-4 focus:ring-purple-500/30 transition-all">
                </div>

            </div>

            {{-- =============================================
                 FOOTER: BOTONES (SIEMPRE VISIBLE) - REDUCIDO
            ================================================== --}}
            <div class="mt-3 flex gap-2">
                <button @click="$wire.closePaymentModal()"
                    class="h-12 px-6 bg-slate-800/80 hover:bg-slate-700/80 text-white text-sm font-bold rounded-xl transition-all duration-200 border-2 border-slate-600/50">
                    Cancelar
                </button>

                <button wire:click="processSale" wire:loading.attr="disabled"
                    class="flex-1 h-12 px-6 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 hover:from-indigo-700 hover:via-purple-700 hover:to-pink-700 disabled:opacity-50 disabled:cursor-not-allowed text-white text-lg font-black rounded-xl shadow-2xl hover:shadow-pink-500/50 transition-all duration-200 flex items-center justify-center gap-2">
                    <span wire:loading.remove wire:target="processSale" class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>✨ CONFIRMAR PAGO</span>
                    </span>
                    <span wire:loading wire:target="processSale" class="flex items-center gap-2">
                        <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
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
