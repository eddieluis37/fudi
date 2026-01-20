<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: true }" :class="{ 'dark': darkMode }">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - FUDI</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased">

    {{-- ========================================
     VERSIÓN A: GLASSMORPHISM OSCURO MINIMALISTA
    ======================================== --}}
    <div
        class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-indigo-950 to-purple-950 dark:from-slate-950 dark:via-indigo-950 dark:to-purple-950 p-4 transition-colors duration-300">

        {{-- Toggle Dark/Light Mode --}}
        <button @click="darkMode = !darkMode"
            class="fixed top-4 right-4 z-50 p-3 bg-slate-800/50 dark:bg-slate-700/50 backdrop-blur-lg border border-slate-700/50 dark:border-slate-600/50 rounded-xl text-slate-300 hover:text-white transition-all duration-300 hover:scale-110 shadow-lg">
            <svg x-show="!darkMode" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
            </svg>
            <svg x-show="darkMode" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z">
                </path>
            </svg>
        </button>

        {{-- Card Principal --}}
        <div class="w-full max-w-md">

            {{-- Logo y Título --}}
            <div class="text-center mb-8">
                <div
                    class="inline-block mb-6 p-4 bg-gradient-to-br from-indigo-600/20 to-purple-600/20 backdrop-blur-lg border border-indigo-500/30 rounded-3xl shadow-2xl">
                    <img src="{{ asset('images/logo.png') }}" alt="FUDI Logo" class="w-20 h-20 mx-auto"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    {{-- Fallback si no hay logo --}}
                    <div
                        class="hidden w-20 h-20 mx-auto bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl flex items-center justify-center">
                        <span class="text-3xl font-bold text-white">F</span>
                    </div>
                </div>
                <h1
                    class="text-4xl font-bold bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 bg-clip-text text-transparent mb-2">
                    FUDI
                </h1>
                <p class="text-slate-400 text-sm font-medium">
                    Resultados en un click!
                </p>
            </div>

            {{-- Formulario de Login --}}
            <div
                class="bg-slate-800/50 dark:bg-slate-900/50 backdrop-blur-xl border border-slate-700/50 dark:border-slate-600/50 rounded-3xl shadow-2xl p-8">

                <h2 class="text-2xl font-bold text-white mb-6 text-center">
                    Iniciar Sesión
                </h2>

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-bold text-slate-300 mb-2">
                            Email
                        </label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                            autofocus autocomplete="username" placeholder="tu@email.com"
                            class="w-full px-5 py-4 text-lg text-white placeholder-slate-500 bg-slate-700/50 border-2 border-slate-600 rounded-xl focus:ring-4 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all duration-300 min-h-[56px] @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="mt-2 text-sm text-red-400 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div x-data="{ showPassword: false }">
                        <label for="password" class="block text-sm font-bold text-slate-300 mb-2">
                            Contraseña
                        </label>
                        <div class="relative">
                            <input :id="'password'" :type="showPassword ? 'text' : 'password'" name="password"
                                required autocomplete="current-password" placeholder="••••••••"
                                class="w-full px-5 py-4 pr-14 text-lg text-white placeholder-slate-500 bg-slate-700/50 border-2 border-slate-600 rounded-xl focus:ring-4 focus:ring-indigo-500/30 focus:border-indigo-500 transition-all duration-300 min-h-[56px] @error('password') border-red-500 @enderror">
                            <button type="button" @click="showPassword = !showPassword"
                                class="absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-slate-200 transition-colors p-2">
                                <svg x-show="!showPassword" class="w-6 h-6" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                    </path>
                                </svg>
                                <svg x-show="showPassword" class="w-6 h-6" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21">
                                    </path>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-2 text-sm text-red-400 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Remember Me --}}
                    <div class="flex items-center">
                        <input id="remember_me" type="checkbox" name="remember"
                            class="w-5 h-5 text-indigo-600 bg-slate-700/50 border-slate-600 rounded focus:ring-indigo-500 focus:ring-2">
                        <label for="remember_me" class="ml-3 text-sm text-slate-300 cursor-pointer select-none">
                            Mantener sesión iniciada
                        </label>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit"
                        class="w-full px-8 py-4 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white font-bold text-lg rounded-xl shadow-lg hover:shadow-2xl hover:scale-105 active:scale-95 transition-all duration-300 min-h-[56px]">
                        Iniciar Sesión
                    </button>
                </form>

                {{-- Footer --}}
                <div class="mt-6 text-center">
                    <p class="text-xs text-slate-500">
                        © 2024 FUDI. Sistema POS Profesional
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Detección de Caps Lock --}}
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const passwordInput = document.querySelector('input[name="password"]');

                if (passwordInput) {
                    passwordInput.addEventListener('keyup', function(event) {
                        if (event.getModifierState('CapsLock')) {
                            // Crear o mostrar alerta de Caps Lock
                            let alert = document.getElementById('caps-lock-alert');
                            if (!alert) {
                                alert = document.createElement('div');
                                alert.id = 'caps-lock-alert';
                                alert.className = 'mt-2 text-sm text-yellow-400 flex items-center';
                                alert.innerHTML = `
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                Bloq Mayús activado
                            `;
                                passwordInput.parentElement.appendChild(alert);
                            }
                            alert.style.display = 'flex';
                        } else {
                            const alert = document.getElementById('caps-lock-alert');
                            if (alert) {
                                alert.style.display = 'none';
                            }
                        }
                    });
                }
            });
        </script>
    @endpush
</body>

</html>
