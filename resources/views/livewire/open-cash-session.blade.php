<div>
    <div>
        {{-- ========================================
         SLIDE-OVER MODAL - APERTURA DE CAJA
    ======================================== --}}
        <div x-data="{ open: @entangle('showModal').live }" x-show="open" x-cloak class="modal-container"
            @keydown.escape.window="if (!{{ $isProcessing }}) { open = false }">

            {{-- Overlay bloqueante --}}
            <div x-show="open" x-transition:enter="transition-opacity ease-linear duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" class="modal-overlay"></div>

            {{-- Panel Slide-Over --}}
            <div class="fixed inset-y-0 right-0 flex max-w-full pl-10 sm:pl-16">
                <div x-show="open" x-transition:enter="transform transition ease-in-out duration-500"
                    x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
                    x-transition:leave="transform transition ease-in-out duration-500"
                    x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
                    class="w-screen max-w-md sm:max-w-lg">

                    <div
                        class="modal-content flex h-full flex-col bg-white dark:bg-slate-900 shadow-2xl overflow-hidden">

                        {{-- ========================================
                         HEADER CON ANIMACIÓN DE CAJA
                    ======================================== --}}
                        <div
                            class="relative bg-gradient-to-r from-green-600 via-emerald-600 to-teal-600 px-6 py-8 sm:px-8 overflow-hidden">
                            {{-- Animación de fondo --}}
                            <div class="absolute inset-0 opacity-20">
                                <div
                                    class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC40Ij48cGF0aCBkPSJNMzYgMzRjMC0yLjIxLTEuNzktNC00LTRzLTQgMS43OS00IDQgMS43OSA0IDQgNCA0LTEuNzkgNC00em0wLTEwYzAtMi4yMS0xLjc5LTQtNC00cy00IDEuNzktNCA0IDEuNzkgNCA0IDQgNC0xLjc5IDQtNHptMC0xMGMwLTIuMjEtMS43OS00LTQtNHMtNCAxLjc5LTQgNCAxLjc5IDQgNCA0IDQtMS43OSA0LTR6Ii8+PC9nPjwvZz48L3N2Zz4=')]">
                                </div>
                            </div>

                            <div class="relative z-10">
                                <div class="flex items-center justify-between mb-4">
                                    <h2 class="text-2xl sm:text-3xl font-bold text-white flex items-center space-x-3">
                                        {{-- Icono de caja registradora animado --}}
                                        <div class="animate-bounce">
                                            <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                        </div>
                                        <span>Apertura de Caja</span>
                                    </h2>
                                </div>

                                <div class="bg-white/20 backdrop-blur-sm rounded-xl p-4 border border-white/30">
                                    <p class="text-white/90 text-sm sm:text-base flex items-start space-x-2">
                                        <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Para comenzar tu turno, registra el monto inicial en efectivo de la caja.
                                            Puedes aperturar con $0 si es necesario.</span>
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- ========================================
                         FORMULARIO
                    ======================================== --}}
                        <form wire:submit.prevent="openSession" class="flex-1 overflow-y-auto">
                            <div class="px-6 py-6 sm:px-8 space-y-6">

                                {{-- Monto Inicial --}}
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-3">
                                        💵 Monto Inicial en Efectivo *
                                    </label>

                                    {{-- Display del monto --}}
                                    <div class="relative">
                                        <div
                                            class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                            <span class="text-2xl font-bold text-green-600 dark:text-green-400">$</span>
                                        </div>
                                        <input type="text" wire:model.live="openingAmount" id="opening-amount"
                                            readonly
                                            class="w-full pl-12 pr-4 py-6 text-3xl sm:text-4xl font-bold text-center bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border-3 border-green-300 dark:border-green-700 rounded-2xl text-green-700 dark:text-gray-700 shadow-inner cursor-default"
                                            placeholder="0.00">
                                    </div>

                                    @error('openingAmount')
                                        <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror

                                    {{-- Teclado Numérico --}}
                                    <div
                                        class="mt-4 bg-slate-50 dark:bg-slate-800 rounded-2xl p-4 border-2 border-slate-200 dark:border-slate-700">
                                        <div class="grid grid-cols-3 gap-3">
                                            {{-- Números --}}
                                            @foreach (['1', '2', '3', '4', '5', '6', '7', '8', '9'] as $num)
                                                <button type="button"
                                                    @click="$wire.openingAmount = ($wire.openingAmount * 10) + {{ $num }}"
                                                    class="h-16 bg-white dark:bg-slate-700 hover:bg-green-50 dark:hover:bg-green-900/30 border-2 border-slate-200 dark:border-slate-600 rounded-xl text-2xl font-bold text-slate-700 dark:text-slate-300 transition-all duration-200 active:scale-95 shadow-sm hover:shadow-md">
                                                    {{ $num }}
                                                </button>
                                            @endforeach

                                            {{-- Botón 0 --}}
                                            <button type="button"
                                                @click="$wire.openingAmount = ($wire.openingAmount * 10)"
                                                class="col-span-2 h-16 bg-white dark:bg-slate-700 hover:bg-green-50 dark:hover:bg-green-900/30 border-2 border-slate-200 dark:border-slate-600 rounded-xl text-2xl font-bold text-slate-700 dark:text-slate-300 transition-all duration-200 active:scale-95 shadow-sm hover:shadow-md">
                                                0
                                            </button>

                                            {{-- Botón Limpiar --}}
                                            <button type="button" wire:click="clearAmount"
                                                class="h-16 bg-red-500 hover:bg-red-600 border-2 border-red-600 rounded-xl text-white font-bold transition-all duration-200 active:scale-95 shadow-sm hover:shadow-md">
                                                <svg class="w-6 h-6 mx-auto" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>

                                        {{-- Atajos rápidos --}}
                                        <div class="grid grid-cols-4 gap-2 mt-3">
                                            @foreach ([50, 100, 500, 1000] as $amount)
                                                <button type="button"
                                                    @click="$wire.openingAmount = {{ $amount }}"
                                                    class="py-2 px-3 bg-green-100 dark:bg-green-900/30 hover:bg-green-200 dark:hover:bg-green-900/50 border border-green-300 dark:border-green-700 rounded-lg text-xs font-semibold text-green-700 dark:text-green-300 transition-all duration-200 active:scale-95">
                                                    ${{ $amount }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                {{-- Notas Opcionales --}}
                                <div>
                                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                                        📝 Notas (Opcional)
                                    </label>
                                    <textarea wire:model="openingNotes" rows="3" placeholder="Ej: Billetes de alta denominación, fondo prestado, etc."
                                        class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 rounded-xl focus:ring-4 focus:ring-green-200 dark:focus:ring-green-800 focus:border-green-500 transition-all duration-200 text-slate-900 dark:text-white resize-none"
                                        maxlength="500"></textarea>
                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                        {{ strlen($openingNotes) }}/500 caracteres
                                    </p>
                                    @error('openingNotes')
                                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>

                            {{-- ========================================
                             FOOTER - BOTONES
                        ======================================== --}}
                            <div
                                class="border-t border-slate-200 dark:border-slate-700 px-6 py-6 sm:px-8 bg-slate-50 dark:bg-slate-800/50">
                                <button type="submit" wire:loading.attr="disabled" wire:target="openSession"
                                    class="w-full px-8 py-5 bg-gradient-to-r from-green-600 via-emerald-600 to-teal-600 hover:from-green-700 hover:via-emerald-700 hover:to-teal-700 text-white text-lg font-bold rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:shadow-lg flex items-center justify-center space-x-3"
                                    :class="{ 'animate-pulse': {{ $isProcessing }} }">
                                    <span wire:loading.remove wire:target="openSession"
                                        class="flex items-center space-x-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>🚀 Abrir Caja y Comenzar Turno</span>
                                    </span>
                                    <span wire:loading wire:target="openSession" class="flex items-center space-x-3">
                                        <svg class="animate-spin h-6 w-6" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                            </path>
                                        </svg>
                                        <span>Abriendo caja...</span>
                                    </span>
                                </button>

                                <p class="mt-4 text-center text-xs text-slate-500 dark:text-slate-400">
                                    ⚠️ Este modal no se puede cerrar hasta completar la apertura
                                </p>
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
                // Escuchar evento de sesión abierta
                Livewire.on('cashSessionOpened', () => {
                    // Recargar la página para aplicar el middleware
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                });

                // Refrescar página
                Livewire.on('refreshPage', () => {
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                });
            </script>
        @endpush
    </div>
</div>
