    <div>
        <div
            class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">

            {{-- Progress Header - Sticky --}}
            <div
                class="sticky top-0 z-50 bg-white/90 dark:bg-gray-900/90 backdrop-blur-lg border-b border-gray-200 dark:border-gray-700 shadow-lg">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-4">

                    {{-- Logo & Title --}}
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            <div
                                class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                                <svg class="w-6 h-6 sm:w-7 sm:h-7 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-lg sm:text-xl font-bold text-gray-900 dark:text-white">Setup Wizard</h1>
                                <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400">{{ $appName }} v2.0
                                </p>
                            </div>
                        </div>

                        {{-- Step Counter --}}
                        <div class="text-right">
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">Step
                                {{ $currentStep }}/{{ $totalSteps }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                {{ round(($currentStep / $totalSteps) * 100) }}% Complete</p>
                        </div>
                    </div>

                    {{-- Progress Bar --}}
                    <div class="relative h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-full transition-all duration-500 ease-out"
                            style="width: {{ ($currentStep / $totalSteps) * 100 }}%">
                            <div class="absolute inset-0 bg-white/30 animate-pulse"></div>
                        </div>
                    </div>

                    {{-- Step Indicators --}}
                    <div class="hidden sm:flex items-center justify-between mt-4">
                        @foreach (['Requirements', 'Database', 'Verify', 'Migrations', 'Seeders', 'Admin', 'Complete'] as $index => $stepName)
                            <div class="flex flex-col items-center space-y-1">
                                <div
                                    class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all duration-300
                                {{ $index + 1 < $currentStep ? 'bg-green-500 text-white' : '' }}
                                {{ $index + 1 === $currentStep ? 'bg-indigo-600 text-white ring-4 ring-indigo-200 dark:ring-indigo-800' : '' }}
                                {{ $index + 1 > $currentStep ? 'bg-gray-200 dark:bg-gray-700 text-gray-400' : '' }}">
                                    @if ($index + 1 < $currentStep)
                                        ✓
                                    @else
                                        {{ $index + 1 }}
                                    @endif
                                </div>
                                <span
                                    class="text-[10px] font-medium text-gray-600 dark:text-gray-400 text-center max-w-[60px]">{{ $stepName }}</span>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>

            {{-- Main Content --}}
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

                {{-- STEP 1: REQUIREMENTS CHECK --}}
                @if ($currentStep === 1)
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 sm:p-8 space-y-6">

                        <div class="text-center space-y-2">
                            <div
                                class="w-16 h-16 mx-auto bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-900/30 dark:to-purple-900/30 rounded-2xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-indigo-600 dark:text-indigo-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white">System Requirements
                            </h2>
                            <p class="text-gray-600 dark:text-gray-400">Verificando que tu servidor cumple los
                                requisitos</p>
                        </div>

                        {{-- Requirements List --}}
                        <div class="space-y-2">
                            @foreach ($requirements as $requirement)
                                <div
                                    class="flex items-center justify-between p-4 rounded-xl border transition-all duration-200
                                {{ $requirement['met'] ? 'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800' : 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800' }}">
                                    <div class="flex items-center space-x-3">
                                        @if ($requirement['met'])
                                            <svg class="w-5 h-5 text-green-600 dark:text-green-400 flex-shrink-0"
                                                fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        @else
                                            <svg class="w-5 h-5 text-red-600 dark:text-red-400 flex-shrink-0"
                                                fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        @endif
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                                {{ $requirement['name'] }}</p>
                                            <p class="text-xs text-gray-600 dark:text-gray-400">
                                                {{ $requirement['current'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Summary --}}
                        <div
                            class="p-4 rounded-xl {{ $requirementsMet ? 'bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800' : 'bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800' }}">
                            <div class="flex items-start space-x-3">
                                @if ($requirementsMet)
                                    <svg class="w-6 h-6 text-green-600 dark:text-green-400 flex-shrink-0 mt-0.5"
                                        fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <div class="flex-1">
                                        <p class="text-sm font-bold text-green-900 dark:text-green-100">✅ Todo listo
                                            para continuar</p>
                                        <p class="text-xs text-green-700 dark:text-green-300 mt-1">Tu servidor cumple
                                            con todos los requisitos necesarios</p>
                                    </div>
                                @else
                                    <svg class="w-6 h-6 text-red-600 dark:text-red-400 flex-shrink-0 mt-0.5"
                                        fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <div class="flex-1">
                                        <p class="text-sm font-bold text-red-900 dark:text-red-100">⚠️ Requisitos no
                                            cumplidos</p>
                                        <p class="text-xs text-red-700 dark:text-red-300 mt-1">Por favor, instala las
                                            extensiones faltantes antes de continuar</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex flex-col sm:flex-row gap-3">
                            <button wire:click="checkRequirements"
                                class="flex-1 h-12 px-6 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-900 dark:text-white font-semibold rounded-xl transition-all duration-200 flex items-center justify-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                <span>Verificar de nuevo</span>
                            </button>
                            <button wire:click="nextStep" @if (!$requirementsMet) disabled @endif
                                class="flex-1 h-12 px-6 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 disabled:from-gray-400 disabled:to-gray-500 text-white font-semibold rounded-xl transition-all duration-200 flex items-center justify-center space-x-2 disabled:cursor-not-allowed disabled:opacity-50">
                                <span>Continuar</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </button>
                        </div>

                    </div>
                @endif

                {{-- STEP 2: DATABASE CONFIGURATION --}}
                @if ($currentStep === 2)
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 sm:p-8 space-y-6">

                        <div class="text-center space-y-2">
                            <div
                                class="w-16 h-16 mx-auto bg-gradient-to-br from-blue-100 to-cyan-100 dark:from-blue-900/30 dark:to-cyan-900/30 rounded-2xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 7v10c0 2 1 3 3 3h10c2 0 3-1 3-3V7c0-2-1-3-3-3H7c-2 0-3 1-3 3z M9 3v4 M15 3v4 M3 11h18" />
                                </svg>
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white">Database
                                Configuration</h2>
                            <p class="text-gray-600 dark:text-gray-400">Configura la conexión a tu base de datos MySQL
                            </p>
                        </div>

                        <div class="space-y-4">

                            {{-- App Configuration --}}
                            <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-xl space-y-4">
                                <h3
                                    class="text-sm font-bold text-gray-700 dark:text-gray-300 flex items-center space-x-2">
                                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>Application Settings</span>
                                </h3>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label
                                            class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">App
                                            Name</label>
                                        <input type="text" wire:model="appName"
                                            class="w-full h-12 px-4 bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 rounded-xl focus:border-indigo-500 dark:focus:border-indigo-400 focus:ring-4 focus:ring-indigo-200 dark:focus:ring-indigo-800 transition-all duration-200 text-gray-900 dark:text-white">
                                        @error('appName')
                                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label
                                            class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">App
                                            URL</label>
                                        <input type="url" wire:model="appUrl"
                                            class="w-full h-12 px-4 bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 rounded-xl focus:border-indigo-500 dark:focus:border-indigo-400 focus:ring-4 focus:ring-indigo-200 dark:focus:ring-indigo-800 transition-all duration-200 text-gray-900 dark:text-white">
                                        @error('appUrl')
                                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Database Configuration --}}
                            <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-xl space-y-4">
                                <h3
                                    class="text-sm font-bold text-gray-700 dark:text-gray-300 flex items-center space-x-2">
                                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 7v10c0 2 1 3 3 3h10c2 0 3-1 3-3V7c0-2-1-3-3-3H7c-2 0-3 1-3 3z" />
                                    </svg>
                                    <span>MySQL Connection</span>
                                </h3>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label
                                            class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Host</label>
                                        <input type="text" wire:model="dbHost"
                                            class="w-full h-12 px-4 bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 rounded-xl focus:border-blue-500 dark:focus:border-blue-400 focus:ring-4 focus:ring-blue-200 dark:focus:ring-blue-800 transition-all duration-200 text-gray-900 dark:text-white font-mono text-sm">
                                        @error('dbHost')
                                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label
                                            class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Port</label>
                                        <input type="text" wire:model="dbPort"
                                            class="w-full h-12 px-4 bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 rounded-xl focus:border-blue-500 dark:focus:border-blue-400 focus:ring-4 focus:ring-blue-200 dark:focus:ring-blue-800 transition-all duration-200 text-gray-900 dark:text-white font-mono text-sm">
                                        @error('dbPort')
                                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div>
                                    <label
                                        class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Database
                                        Name</label>
                                    <input type="text" wire:model="dbName"
                                        class="w-full h-12 px-4 bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 rounded-xl focus:border-blue-500 dark:focus:border-blue-400 focus:ring-4 focus:ring-blue-200 dark:focus:ring-blue-800 transition-all duration-200 text-gray-900 dark:text-white font-mono text-sm">
                                    @error('dbName')
                                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label
                                            class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Username</label>
                                        <input type="text" wire:model="dbUsername"
                                            class="w-full h-12 px-4 bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 rounded-xl focus:border-blue-500 dark:focus:border-blue-400 focus:ring-4 focus:ring-blue-200 dark:focus:ring-blue-800 transition-all duration-200 text-gray-900 dark:text-white font-mono text-sm">
                                        @error('dbUsername')
                                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label
                                            class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Password</label>
                                        <input type="password" wire:model="dbPassword"
                                            class="w-full h-12 px-4 bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 rounded-xl focus:border-blue-500 dark:focus:border-blue-400 focus:ring-4 focus:ring-blue-200 dark:focus:ring-blue-800 transition-all duration-200 text-gray-900 dark:text-white font-mono text-sm">
                                        @error('dbPassword')
                                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div
                                    class="flex items-center space-x-3 p-4 bg-white dark:bg-gray-800 rounded-xl border-2 border-gray-200 dark:border-gray-700">
                                    <input type="checkbox" wire:model="createDatabase" id="createDb"
                                        class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                    <label for="createDb"
                                        class="text-sm font-medium text-gray-700 dark:text-gray-300 cursor-pointer select-none">
                                        Crear base de datos si no existe
                                    </label>
                                </div>
                            </div>

                        </div>

                        {{-- Actions --}}
                        <div class="flex flex-col sm:flex-row gap-3">
                            <button wire:click="previousStep"
                                class="flex-1 h-12 px-6 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-900 dark:text-white font-semibold rounded-xl transition-all duration-200 flex items-center justify-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                                </svg>
                                <span>Anterior</span>
                            </button>
                            <button wire:click="testDatabaseConnection"
                                class="flex-1 h-12 px-6 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-all duration-200 flex items-center justify-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Probar Conexión</span>
                            </button>
                            <button wire:click="nextStep"
                                class="flex-1 h-12 px-6 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-xl transition-all duration-200 flex items-center justify-center space-x-2">
                                <span>Continuar</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </button>
                        </div>

                    </div>
                @endif

                {{-- STEP 3: VERIFY DATABASE --}}
                @if ($currentStep === 3)
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 sm:p-8 space-y-6">

                        <div class="text-center space-y-2">
                            <div
                                class="w-16 h-16 mx-auto bg-gradient-to-br from-green-100 to-emerald-100 dark:from-green-900/30 dark:to-emerald-900/30 rounded-2xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white">Verify & Confirm
                            </h2>
                            <p class="text-gray-600 dark:text-gray-400">Revisa la configuración antes de continuar</p>
                        </div>

                        {{-- Configuration Summary --}}
                        <div class="space-y-4">
                            <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-xl space-y-3">
                                <h3 class="text-sm font-bold text-gray-700 dark:text-gray-300 mb-3">Application</h3>
                                <div class="grid grid-cols-2 gap-3 text-sm">
                                    <div>
                                        <p class="text-gray-500 dark:text-gray-400">Name</p>
                                        <p class="font-semibold text-gray-900 dark:text-white">{{ $appName }}</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500 dark:text-gray-400">URL</p>
                                        <p class="font-semibold text-gray-900 dark:text-white">{{ $appUrl }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-xl space-y-3">
                                <h3 class="text-sm font-bold text-gray-700 dark:text-gray-300 mb-3">Database</h3>
                                <div class="grid grid-cols-2 gap-3 text-sm">
                                    <div>
                                        <p class="text-gray-500 dark:text-gray-400">Host</p>
                                        <p class="font-mono font-semibold text-gray-900 dark:text-white">
                                            {{ $dbHost }}:{{ $dbPort }}</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500 dark:text-gray-400">Database</p>
                                        <p class="font-mono font-semibold text-gray-900 dark:text-white">
                                            {{ $dbName }}</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500 dark:text-gray-400">Username</p>
                                        <p class="font-mono font-semibold text-gray-900 dark:text-white">
                                            {{ $dbUsername }}</p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500 dark:text-gray-400">Create DB</p>
                                        <p class="font-semibold text-gray-900 dark:text-white">
                                            {{ $createDatabase ? 'Yes' : 'No' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Warning --}}
                        <div
                            class="p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-xl">
                            <div class="flex items-start space-x-3">
                                <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400 flex-shrink-0 mt-0.5"
                                    fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd" />
                                </svg>
                                <div class="flex-1">
                                    <p class="text-sm font-bold text-yellow-900 dark:text-yellow-100">⚠️ Important</p>
                                    <p class="text-xs text-yellow-700 dark:text-yellow-300 mt-1">
                                        Al continuar, se ejecutarán las migraciones y seeders. Si la base de datos
                                        existe, se borrarán todos los datos.
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex flex-col sm:flex-row gap-3">
                            <button wire:click="previousStep"
                                class="flex-1 h-12 px-6 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-900 dark:text-white font-semibold rounded-xl transition-all duration-200 flex items-center justify-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                                </svg>
                                <span>Anterior</span>
                            </button>
                            <button wire:click="nextStep"
                                class="flex-1 h-12 px-6 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-xl transition-all duration-200 flex items-center justify-center space-x-2">
                                <span>Confirmar y Continuar</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </button>
                        </div>

                    </div>
                @endif

                {{-- STEP 4: MIGRATIONS --}}
                @if ($currentStep === 4)
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 sm:p-8 space-y-6">

                        <div class="text-center space-y-2">
                            <div
                                class="w-16 h-16 mx-auto bg-gradient-to-br from-purple-100 to-pink-100 dark:from-purple-900/30 dark:to-pink-900/30 rounded-2xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 7v10c0 2.21 1.79 4 4 4h8c2.21 0 4-1.79 4-4V7M4 7h16M4 7l2-4h12l2 4M10 11v6M14 11v6" />
                                </svg>
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white">Database
                                Migrations</h2>
                            <p class="text-gray-600 dark:text-gray-400">Preparado para ejecutar las migraciones</p>
                        </div>

                        <div
                            class="p-6 bg-gradient-to-br from-purple-50 to-pink-50 dark:from-purple-900/20 dark:to-pink-900/20 rounded-xl border border-purple-200 dark:border-purple-800">
                            <div class="text-center space-y-3">
                                <div
                                    class="w-20 h-20 mx-auto bg-white dark:bg-gray-800 rounded-full flex items-center justify-center shadow-lg">
                                    <svg class="w-10 h-10 text-purple-600 dark:text-purple-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 12h14M12 5l7 7-7 7" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Ready to Create Tables</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    Las migraciones crearán todas las tablas necesarias en la base de datos
                                </p>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex flex-col sm:flex-row gap-3">
                            <button wire:click="previousStep"
                                class="flex-1 h-12 px-6 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-900 dark:text-white font-semibold rounded-xl transition-all duration-200 flex items-center justify-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                                </svg>
                                <span>Anterior</span>
                            </button>
                            <button wire:click="nextStep"
                                class="flex-1 h-12 px-6 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-xl transition-all duration-200 flex items-center justify-center space-x-2">
                                <span>Continuar a Seeders</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </button>
                        </div>

                    </div>
                @endif

                {{-- STEP 5: SEEDERS --}}
                @if ($currentStep === 5)
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 sm:p-8 space-y-6">

                        <div class="text-center space-y-2">
                            <div
                                class="w-16 h-16 mx-auto bg-gradient-to-br from-orange-100 to-red-100 dark:from-orange-900/30 dark:to-red-900/30 rounded-2xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-orange-600 dark:text-orange-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white">Database Seeders
                            </h2>
                            <p class="text-gray-600 dark:text-gray-400">Listo para insertar datos de prueba</p>
                        </div>

                        <div
                            class="p-6 bg-gradient-to-br from-orange-50 to-red-50 dark:from-orange-900/20 dark:to-red-900/20 rounded-xl border border-orange-200 dark:border-orange-800">
                            <div class="text-center space-y-3">
                                <div
                                    class="w-20 h-20 mx-auto bg-white dark:bg-gray-800 rounded-full flex items-center justify-center shadow-lg">
                                    <svg class="w-10 h-10 text-orange-600 dark:text-orange-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Ready to Populate</h3>
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    Los seeders insertarán datos de ejemplo para que puedas empezar a usar el sistema
                                </p>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex flex-col sm:flex-row gap-3">
                            <button wire:click="previousStep"
                                class="flex-1 h-12 px-6 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-900 dark:text-white font-semibold rounded-xl transition-all duration-200 flex items-center justify-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                                </svg>
                                <span>Anterior</span>
                            </button>
                            <button wire:click="nextStep"
                                class="flex-1 h-12 px-6 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold rounded-xl transition-all duration-200 flex items-center justify-center space-x-2">
                                <span>Continuar a Admin</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </button>
                        </div>

                    </div>
                @endif

                {{-- STEP 6: ADMIN ACCOUNT --}}
                @if ($currentStep === 6)
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 sm:p-8 space-y-6">

                        <div class="text-center space-y-2">
                            <div
                                class="w-16 h-16 mx-auto bg-gradient-to-br from-indigo-100 to-blue-100 dark:from-indigo-900/30 dark:to-blue-900/30 rounded-2xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-indigo-600 dark:text-indigo-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white">Admin Account</h2>
                            <p class="text-gray-600 dark:text-gray-400">Crea tu cuenta de administrador</p>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Full
                                    Name</label>
                                <input type="text" wire:model="adminName"
                                    class="w-full h-12 px-4 bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 rounded-xl focus:border-indigo-500 dark:focus:border-indigo-400 focus:ring-4 focus:ring-indigo-200 dark:focus:ring-indigo-800 transition-all duration-200 text-gray-900 dark:text-white">
                                @error('adminName')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Email
                                    Address</label>
                                <input type="email" wire:model="adminEmail"
                                    class="w-full h-12 px-4 bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 rounded-xl focus:border-indigo-500 dark:focus:border-indigo-400 focus:ring-4 focus:ring-indigo-200 dark:focus:ring-indigo-800 transition-all duration-200 text-gray-900 dark:text-white">
                                @error('adminEmail')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Password</label>
                                <input type="password" wire:model="adminPassword"
                                    class="w-full h-12 px-4 bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 rounded-xl focus:border-indigo-500 dark:focus:border-indigo-400 focus:ring-4 focus:ring-indigo-200 dark:focus:ring-indigo-800 transition-all duration-200 text-gray-900 dark:text-white">
                                @error('adminPassword')
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label
                                    class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Confirm
                                    Password</label>
                                <input type="password" wire:model="adminPasswordConfirmation"
                                    class="w-full h-12 px-4 bg-white dark:bg-gray-800 border-2 border-gray-300 dark:border-gray-600 rounded-xl focus:border-indigo-500 dark:focus:border-indigo-400 focus:ring-4 focus:ring-indigo-200 dark:focus:ring-indigo-800 transition-all duration-200 text-gray-900 dark:text-white">
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex flex-col sm:flex-row gap-3">
                            <button wire:click="previousStep"
                                class="flex-1 h-12 px-6 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-900 dark:text-white font-semibold rounded-xl transition-all duration-200 flex items-center justify-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 17l-5-5m0 0l5-5m-5 5h12" />
                                </svg>
                                <span>Anterior</span>
                            </button>
                            <button wire:click="startSetup"
                                class="flex-1 h-12 px-6 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-xl transition-all duration-200 flex items-center justify-center space-x-2 shadow-lg shadow-green-500/50">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                <span>Start Installation</span>
                            </button>
                        </div>

                    </div>
                @endif

                {{-- STEP 7: INSTALLATION COMPLETE --}}
                @if ($currentStep === 7)
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 sm:p-8 space-y-6">

                        @if ($setupComplete && !$hasErrors)
                            <div class="text-center space-y-4">
                                <div
                                    class="w-20 h-20 mx-auto bg-gradient-to-br from-green-100 to-emerald-100 dark:from-green-900/30 dark:to-emerald-900/30 rounded-2xl flex items-center justify-center animate-bounce">
                                    <svg class="w-12 h-12 text-green-600 dark:text-green-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <h2 class="text-3xl font-bold text-gray-900 dark:text-white">🎉 Installation Complete!
                                </h2>
                                <p class="text-gray-600 dark:text-gray-400">Tu aplicación está lista para usar</p>

                                <div
                                    class="p-6 bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 rounded-xl border border-green-200 dark:border-green-800">
                                    <p class="text-sm text-gray-700 dark:text-gray-300">
                                        Serás redirigido al login en <span class="font-bold">3 segundos</span>...
                                    </p>
                                </div>

                                <div class="space-y-2">
                                    <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">Credenciales de
                                        acceso:</p>
                                    <div
                                        class="p-4 bg-gray-50 dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-700">
                                        <div class="space-y-2 text-sm">
                                            <div class="flex justify-between">
                                                <span class="text-gray-500 dark:text-gray-400">Email:</span>
                                                <span
                                                    class="font-mono font-semibold text-gray-900 dark:text-white">{{ $adminEmail }}</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span class="text-gray-500 dark:text-gray-400">Password:</span>
                                                <span
                                                    class="font-mono font-semibold text-gray-900 dark:text-white">••••••••</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            {{-- Processing View --}}
                            <div class="space-y-6">
                                <div class="text-center space-y-2">
                                    <div
                                        class="w-16 h-16 mx-auto bg-gradient-to-br from-indigo-100 to-purple-100 dark:from-indigo-900/30 dark:to-purple-900/30 rounded-2xl flex items-center justify-center">
                                        <svg class="w-8 h-8 text-indigo-600 dark:text-indigo-400 animate-spin"
                                            fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                            </path>
                                        </svg>
                                    </div>
                                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Installing...</h2>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $currentProcess }}</p>
                                </div>

                                {{-- Progress Bar --}}
                                <div>
                                    <div class="flex justify-between text-sm mb-2">
                                        <span class="font-semibold text-gray-700 dark:text-gray-300">Progress</span>
                                        <span
                                            class="font-bold text-indigo-600 dark:text-indigo-400">{{ $progress }}%</span>
                                    </div>
                                    <div class="h-3 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                                        <div class="h-full bg-gradient-to-r from-indigo-600 to-purple-600 rounded-full transition-all duration-500"
                                            style="width: {{ $progress }}%"></div>
                                    </div>
                                </div>

                                {{-- Process Logs --}}
                                @if (count($processLogs) > 0)
                                    <div class="p-4 bg-gray-900 rounded-xl max-h-80 overflow-y-auto">
                                        <div class="space-y-1 font-mono text-xs">
                                            @foreach ($processLogs as $log)
                                                <div
                                                    class="flex items-start space-x-2
                                                {{ $log['type'] === 'success' ? 'text-green-400' : '' }}
                                                {{ $log['type'] === 'error' ? 'text-red-400' : '' }}
                                                {{ $log['type'] === 'warning' ? 'text-yellow-400' : '' }}
                                                {{ $log['type'] === 'info' ? 'text-blue-400' : '' }}">
                                                    <span class="text-gray-500">[{{ $log['timestamp'] }}]</span>
                                                    <span class="flex-1">{{ $log['message'] }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif

                    </div>
                @endif

            </div>

        </div>
    </div>
