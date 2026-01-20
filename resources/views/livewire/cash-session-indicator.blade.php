<div>
    <div>
        @if ($activeSession)
            {{-- Caja Abierta --}}
            <div class="relative">
                <a href="{{ route('cash-session.close') }}"
                    class="flex items-center space-x-2 px-4 py-2 bg-green-100 dark:bg-green-900/30 hover:bg-green-200 dark:hover:bg-green-900/50 text-green-700 dark:text-green-300 rounded-xl transition-all duration-200 border-2 border-green-300 dark:border-green-700">

                    {{-- Icono de caja registradora --}}
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>

                    {{-- Info de caja --}}
                    <div class="hidden lg:flex flex-col">
                        <span class="text-xs font-bold">Caja Abierta</span>
                        <span class="text-xs font-semibold">
                            ${{ number_format($activeSession->opening_amount, 2) }}
                        </span>
                    </div>

                    {{-- Indicador pulsante --}}
                    <span class="absolute -top-1 -right-1 w-3 h-3 bg-green-500 rounded-full animate-ping"></span>
                    <span class="absolute -top-1 -right-1 w-3 h-3 bg-green-500 rounded-full"></span>
                </a>
            </div>
        @else
            {{-- Caja Cerrada --}}
            <div class="relative">
                <a href="{{ route('cash-session.open') }}"
                    class="flex items-center space-x-2 px-4 py-2 bg-red-100 dark:bg-red-900/30 hover:bg-red-200 dark:hover:bg-red-900/50 text-red-700 dark:text-red-300 rounded-xl transition-all duration-200 border-2 border-red-300 dark:border-red-700">

                    {{-- Icono de candado --}}
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>

                    {{-- Texto --}}
                    <span class="hidden lg:block text-xs font-bold">Abrir Caja</span>

                    {{-- Indicador pulsante rojo --}}
                    <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full animate-ping"></span>
                    <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full"></span>
                </a>
            </div>
        @endif
    </div>
</div>
