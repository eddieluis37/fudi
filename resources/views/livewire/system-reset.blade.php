<div>
    <div class="max-w-4xl mx-auto p-6">

        {{-- Header --}}
        <div class="mb-8">
            <div class="flex items-center space-x-4 mb-4">
                <div
                    class="w-16 h-16 bg-gradient-to-br from-red-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">Restablecer Sistema</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Reset completo de la base de datos con
                        datos de prueba</p>
                </div>
            </div>
        </div>

        {{-- Advertencia --}}
        <div
            class="mb-6 bg-gradient-to-r from-red-50 to-orange-50 dark:from-red-900/20 dark:to-orange-900/20 border-l-4 border-red-500 rounded-lg p-6">
            <div class="flex items-start space-x-4">
                <svg class="w-8 h-8 text-red-600 dark:text-red-400 flex-shrink-0 mt-1" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div class="flex-1">
                    <h3 class="text-lg font-bold text-red-900 dark:text-red-100 mb-2">⚠️ ADVERTENCIA: Acción Destructiva
                    </h3>
                    <ul class="space-y-2 text-sm text-red-800 dark:text-red-200">
                        <li class="flex items-start">
                            <svg class="w-5 h-5 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>Se eliminarán <strong>TODOS</strong> los datos existentes (productos, ventas,
                                clientes, categorías)</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>Se insertarán datos de prueba para demostración</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>Tu usuario actual <strong class="font-bold">{{ auth()->user()->name }}</strong> NO
                                será eliminado</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="w-5 h-5 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span><strong>Esta acción NO se puede deshacer</strong></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- Información del Reset --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                    </div>
                    <span class="text-3xl font-bold text-blue-600 dark:text-blue-400">6</span>
                </div>
                <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400">Categorías</h3>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">A crear</p>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between mb-4">
                    <div
                        class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <span class="text-3xl font-bold text-purple-600 dark:text-purple-400">18</span>
                </div>
                <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400">Productos</h3>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Con imágenes</p>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between mb-4">
                    <div
                        class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <span class="text-3xl font-bold text-green-600 dark:text-green-400">28</span>
                </div>
                <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400">Registros</h3>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Clientes + Ventas</p>
            </div>

        </div>

        {{-- Botón de Reset --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 border border-gray-200 dark:border-gray-700">
            @if (!$isResetting)
                <div class="text-center">
                    <p class="text-gray-600 dark:text-gray-400 mb-6">
                        ¿Estás seguro de que deseas restablecer el sistema? Esta acción eliminará todos los datos
                        actuales.
                    </p>
                    @can('system-reset')
                        <button wire:click="openConfirmModal"
                            class="px-8 py-4 bg-gradient-to-r from-red-600 to-orange-600 hover:from-red-700 hover:to-orange-700 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200 inline-flex items-center space-x-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span>RESTABLECER SISTEMA</span>
                        </button>
                    @endcan
                </div>
            @else
                {{-- Progress Bar --}}
                <div class="space-y-6">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span
                                class="text-sm font-semibold text-gray-700 dark:text-gray-300">{{ $currentStep }}</span>
                            <span
                                class="text-sm font-bold text-indigo-600 dark:text-indigo-400">{{ $progress }}%</span>
                        </div>

                        {{-- Barra de progreso --}}
                        <div class="w-full h-4 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden shadow-inner">
                            <div class="h-full bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-full transition-all duration-500 ease-out relative"
                                style="width: {{ $progress }}%">
                                <div class="absolute inset-0 bg-white/30 animate-pulse"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Spinner animado --}}
                    <div class="flex items-center justify-center space-x-3">
                        <div class="w-8 h-8 border-4 border-indigo-200 border-t-indigo-600 rounded-full animate-spin">
                        </div>
                        <span class="text-sm text-gray-600 dark:text-gray-400">Procesando...</span>
                    </div>

                    {{-- Lista de pasos --}}
                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4">
                        <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Proceso:</h4>
                        <ul class="space-y-2">
                            @foreach ($steps as $index => $step)
                                @php
                                    $stepProgress = ($index + 1) * (100 / count($steps));
                                    $isCompleted = $progress >= $stepProgress;
                                    $isCurrent =
                                        $progress < $stepProgress && $progress >= $index * (100 / count($steps));
                                @endphp
                                <li class="flex items-center space-x-3 text-sm">
                                    @if ($isCompleted)
                                        <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        <span
                                            class="text-green-600 dark:text-green-400 font-medium">{{ $step }}</span>
                                    @elseif($isCurrent)
                                        <div
                                            class="w-5 h-5 border-2 border-indigo-600 border-t-transparent rounded-full animate-spin flex-shrink-0">
                                        </div>
                                        <span
                                            class="text-indigo-600 dark:text-indigo-400 font-medium">{{ $step }}</span>
                                    @else
                                        <svg class="w-5 h-5 text-gray-400 flex-shrink-0" fill="currentColor"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm0-2a6 6 0 100-12 6 6 0 000 12z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        <span class="text-gray-500 dark:text-gray-400">{{ $step }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>

        {{-- Modal de Confirmación --}}
        @if ($showConfirmModal)
            <div x-data="{ show: @entangle('showConfirmModal').live }" x-show="show" x-cloak @keydown.escape.window="$wire.closeConfirmModal()"
                x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="fixed inset-0 z-[9999] overflow-y-auto">

                {{-- Backdrop --}}
                <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="$wire.closeConfirmModal()"></div>

                {{-- Modal --}}
                <div class="flex items-center justify-center min-h-screen p-4">
                    <div x-show="show" x-transition:enter="transform transition ease-out duration-300"
                        x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100"
                        x-transition:leave="transform transition ease-in duration-200"
                        x-transition:leave-start="scale-100 opacity-100" x-transition:leave-end="scale-95 opacity-0"
                        class="relative w-full max-w-md bg-white dark:bg-gray-800 rounded-2xl shadow-2xl" @click.stop>

                        {{-- Header --}}
                        <div class="bg-gradient-to-r from-red-600 to-orange-600 px-6 py-4 rounded-t-2xl">
                            <div class="flex items-center space-x-3 text-white">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <h3 class="text-xl font-bold">Confirmación Requerida</h3>
                            </div>
                        </div>

                        {{-- Body --}}
                        <div class="p-6 space-y-6">
                            <div class="bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 rounded-lg p-4">
                                <p class="text-sm text-red-800 dark:text-red-200">
                                    Esta acción es <strong>IRREVERSIBLE</strong> y eliminará todos los datos existentes
                                    en el sistema.
                                </p>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    Para confirmar, escribe <span
                                        class="font-mono bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded">RESET</span>
                                    en el campo:
                                </label>
                                <input type="text" wire:model.live="confirmText" placeholder="Escribe RESET aquí"
                                    class="w-full px-4 py-3 border-2 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 rounded-xl focus:border-red-500 focus:ring-4 focus:ring-red-200 dark:focus:ring-red-900/30 transition-all duration-200 text-lg font-mono uppercase"
                                    autocomplete="off">

                                @if ($confirmText && !$canReset)
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center space-x-1">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        <span>Debe escribir exactamente "RESET"</span>
                                    </p>
                                @endif

                                @if ($canReset)
                                    <p
                                        class="mt-2 text-sm text-green-600 dark:text-green-400 flex items-center space-x-1">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        <span>Correcto. Puedes continuar.</span>
                                    </p>
                                @endif
                            </div>
                        </div>

                        {{-- Footer --}}
                        <div class="flex gap-3 px-6 pb-6">
                            <button wire:click="closeConfirmModal"
                                class="flex-1 h-12 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-semibold rounded-xl transition-colors">
                                Cancelar
                            </button>
                            <button wire:click="startReset" :disabled="!@js($canReset)"
                                class="flex-1 h-12 bg-gradient-to-r from-red-600 to-orange-600 hover:from-red-700 hover:to-orange-700 text-white font-semibold rounded-xl transition-all disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:from-red-600 disabled:hover:to-orange-600">
                                Confirmar Reset
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        @endif

        {{-- Script para recargar después del reset --}}
        @push('scripts')
            <script>
                document.addEventListener('livewire:init', () => {
                    Livewire.on('resetComplete', () => {
                        console.log('epa');

                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    });
                });
            </script>
        @endpush

    </div>
</div>
