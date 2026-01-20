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

    <style>
        /* Animación de partículas de fondo */
        @keyframes float {

            0%,
            100% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        @keyframes pulse-glow {

            0%,
            100% {
                opacity: 0.5;
                transform: scale(1);
            }

            50% {
                opacity: 1;
                transform: scale(1.05);
            }
        }

        @keyframes gradient-shift {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .particle {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.3), rgba(168, 85, 247, 0.3));
            animation: float 6s ease-in-out infinite;
        }

        .gradient-animated {
            background: linear-gradient(-45deg, #1e293b, #312e81, #4c1d95, #1e293b);
            background-size: 400% 400%;
            animation: gradient-shift 15s ease infinite;
        }

        .glow-effect {
            animation: pulse-glow 3s ease-in-out infinite;
        }
    </style>
</head>

<body class="antialiased">

    {{-- ========================================
     VERSIÓN B: GLASSMORPHISM CON ANIMACIONES
    ======================================== --}}
    <div class="min-h-screen flex items-center justify-center gradient-animated p-4 relative overflow-hidden">

        {{-- Partículas de Fondo Animadas --}}
        <div class="particle" style="width: 100px; height: 100px; top: 10%; left: 10%; animation-delay: 0s;"></div>
        <div class="particle" style="width: 150px; height: 150px; top: 60%; left: 80%; animation-delay: 2s;"></div>
        <div class="particle" style="width: 80px; height: 80px; top: 80%; left: 20%; animation-delay: 4s;"></div>
        <div class="particle" style="width: 120px; height: 120px; top: 30%; left: 70%; animation-delay: 1s;"></div>
        <div class="particle" style="width: 90px; height: 90px; top: 50%; left: 40%; animation-delay: 3s;"></div>

        {{-- Toggle Dark/Light Mode --}}
        <button @click="darkMode = !darkMode"
            class="fixed top-4 right-4 z-50 p-3 bg-slate-800/50 backdrop-blur-lg border border-slate-700/50 rounded-xl text-slate-300 hover:text-white transition-all duration-300 hover:scale-110 hover:rotate-180 shadow-2xl">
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

        {{-- Card Principal con efecto de entrada --}}
        <div class="w-full max-w-md relative z-10" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">

            {{-- Logo y Título --}}
            <div class="text-center mb-8" x-show="show" x-transition:enter="transition ease-out duration-500 delay-100"
                x-transition:enter-start="opacity-0 -translate-y-10" x-transition:enter-end="opacity-100 translate-y-0">
                <div
                    class="inline-block mb-6 p-4 bg-gradient-to-br from-indigo-600/30 to-purple-600/30 backdrop-blur-lg border border-indigo-500/40 rounded-3xl shadow-2xl glow-effect">
                    <img src="{{ asset('images/logo.png') }}" alt="FUDI Logo"
                        class="w-20 h-20 mx-auto hover:scale-110 transition-transform duration-300"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    {{-- Fallback si no hay logo --}}
                    <div
                        class="hidden w-20 h-20 mx-auto bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <span class="text-3xl font-bold text-white">F</span>
                    </div>
                </div>
                <h1
                    class="text-5xl font-bold bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 bg-clip-text text-transparent mb-2 animate-pulse">
                    FUDI
                </h1>
                <p class="text-slate-300 text-base font-medium tracking-wide">
                    ✨ Resultados en un click! ✨
                </p>
            </div>

            {{-- Formulario de Login con animación --}}
            <div class="bg-slate-800/60 backdrop-blur-2xl border-2 border-slate-700/60 rounded-3xl shadow-2xl p-8 hover:shadow-indigo-500/20 transition-all duration-500"
                x-show="show" x-transition:enter="transition ease-out duration-500 delay-200"
                x-transition:enter-start="opacity-0 translate-y-10" x-transition:enter-end="opacity-100 translate-y-0">

                <h2 class="text-2xl font-bold text-white mb-6 text-center flex items-center justify-center gap-2">
                    <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                        </path>
                    </svg>
                    Iniciar Sesión
                </h2>

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    {{-- Email con efecto focus --}}
                    <div class="group">
                        <label for="email"
                            class="block text-sm font-bold text-slate-300 mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                            Email
                        </label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                            autofocus autocomplete="username" placeholder="tu@email.com"
                            class="w-full px-5 py-4 text-lg text-white placeholder-slate-500 bg-slate-700/50 border-2 border-slate-600 rounded-xl focus:ring-4 focus:ring-indigo-500/50 focus:border-indigo-400 transition-all duration-300 min-h-[56px] group-hover:border-indigo-500/50 @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="mt-2 text-sm text-red-400 flex items-center animate-pulse">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Password con efecto focus --}}
                    <div x-data="{ showPassword: false }" class="group">
                        <label for="password"
                            class="block text-sm font-bold text-slate-300 mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z">
                                </path>
                            </svg>
                            Contraseña
                        </label>
                        <div class="relative">
                            <input :type="showPassword ? 'text' : 'password'" name="password" required
                                autocomplete="current-password" placeholder="••••••••"
                                class="w-full px-5 py-4 pr-14 text-lg text-white placeholder-slate-500 bg-slate-700/50 border-2 border-slate-600 rounded-xl focus:ring-4 focus:ring-purple-500/50 focus:border-purple-400 transition-all duration-300 min-h-[56px] group-hover:border-purple-500/50 @error('password') border-red-500 @enderror">
                            <button type="button" @click="showPassword = !showPassword"
                                class="absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-400 hover:text-purple-300 transition-all duration-300 p-2 hover:scale-110">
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
                            <p class="mt-2 text-sm text-red-400 flex items-center animate-pulse">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Remember Me con animación --}}
                    <div class="flex items-center group">
                        <input id="remember_me" type="checkbox" name="remember"
                            class="w-5 h-5 text-indigo-600 bg-slate-700/50 border-slate-600 rounded focus:ring-indigo-500 focus:ring-2 cursor-pointer transition-all duration-300 hover:scale-110">
                        <label for="remember_me"
                            class="ml-3 text-sm text-slate-300 cursor-pointer select-none group-hover:text-white transition-colors">
                            Mantener sesión iniciada
                        </label>
                    </div>

                    {{-- Submit Button con efecto gradiente animado --}}
                    <button type="submit"
                        class="relative w-full px-8 py-4 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white font-bold text-lg rounded-xl shadow-lg hover:shadow-2xl hover:shadow-purple-500/50 hover:scale-105 active:scale-95 transition-all duration-300 min-h-[56px] overflow-hidden group">
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            Iniciar Sesión
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform duration-300"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </span>
                        <span
                            class="absolute inset-0 bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                    </button>
                </form>

                {{-- Footer con animación --}}
                <div class="mt-6 text-center">
                    <p class="text-xs text-slate-500 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 text-indigo-400 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                                clip-rule="evenodd"></path>
                        </svg>
                        © 2024 FUDI. Sistema POS Profesional
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Detección de Caps Lock con animación --}}
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const passwordInput = document.querySelector('input[name="password"]');

                if (passwordInput) {
                    passwordInput.addEventListener('keyup', function(event) {
                        if (event.getModifierState('CapsLock')) {
                            let alert = document.getElementById('caps-lock-alert');
                            if (!alert) {
                                alert = document.createElement('div');
                                alert.id = 'caps-lock-alert';
                                alert.className =
                                    'mt-2 text-sm text-yellow-400 flex items-center animate-bounce';
                                alert.innerHTML = `
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                ⚠️ Bloq Mayús activado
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
