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
        /* Animaciones de ondas */
        @keyframes wave {
            0% {
                transform: translateX(0) translateZ(0) scaleY(1);
            }

            50% {
                transform: translateX(-25%) translateZ(0) scaleY(0.55);
            }

            100% {
                transform: translateX(-50%) translateZ(0) scaleY(1);
            }
        }

        .wave {
            position: absolute;
            width: 200%;
            height: 100%;
            animation: wave 10s cubic-bezier(0.36, 0.45, 0.63, 0.53) infinite;
            transform: translate3d(0, 0, 0);
        }

        .wave:nth-of-type(2) {
            bottom: -1.25em;
            animation: wave 18s cubic-bezier(0.36, 0.45, 0.63, 0.53) -.125s infinite, swell 7s ease -1.25s infinite;
            opacity: 0.5;
        }

        @keyframes swell {

            0%,
            100% {
                transform: translate3d(0, -25px, 0);
            }

            50% {
                transform: translate3d(0, 5px, 0);
            }
        }

        /* Gradiente móvil premium */
        @keyframes gradient-premium {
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

        .gradient-premium {
            background: linear-gradient(-45deg, #0f172a, #1e1b4b, #581c87, #831843, #0f172a);
            background-size: 400% 400%;
            animation: gradient-premium 20s ease infinite;
        }

        /* Efecto de brillo en el card */
        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }

            100% {
                background-position: 1000px 0;
            }
        }

        .shimmer {
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            background-size: 1000px 100%;
            animation: shimmer 3s infinite;
        }

        /* Efecto parallax en elementos */
        .parallax-float {
            animation: float-parallax 6s ease-in-out infinite;
        }

        @keyframes float-parallax {

            0%,
            100% {
                transform: translateY(0px) translateX(0px);
            }

            33% {
                transform: translateY(-20px) translateX(10px);
            }

            66% {
                transform: translateY(10px) translateX(-10px);
            }
        }

        /* Círculos de gradiente animados */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.5;
            animation: float-parallax 8s ease-in-out infinite;
        }

        /* Efecto de cristal */
        .glass-effect {
            background: rgba(30, 41, 59, 0.4);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>

<body class="antialiased">

    {{-- ========================================
     VERSIÓN C: PREMIUM CON EFECTOS AVANZADOS
    ======================================== --}}
    <div class="min-h-screen flex items-center justify-center gradient-premium p-4 relative overflow-hidden">

        {{-- Ondas animadas de fondo --}}
        <div class="absolute bottom-0 left-0 w-full h-1/2 opacity-20">
            <svg class="wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 24 150 28" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="gradient1" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" style="stop-color:rgb(99, 102, 241);stop-opacity:0.5" />
                        <stop offset="50%" style="stop-color:rgb(168, 85, 247);stop-opacity:0.5" />
                        <stop offset="100%" style="stop-color:rgb(236, 72, 153);stop-opacity:0.5" />
                    </linearGradient>
                </defs>
                <path d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z"
                    fill="url(#gradient1)"></path>
            </svg>
            <svg class="wave" xmlns="http://www.w3.org/2000/svg" viewBox="0 24 150 28" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="gradient2" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" style="stop-color:rgb(168, 85, 247);stop-opacity:0.3" />
                        <stop offset="50%" style="stop-color:rgb(236, 72, 153);stop-opacity:0.3" />
                        <stop offset="100%" style="stop-color:rgb(99, 102, 241);stop-opacity:0.3" />
                    </linearGradient>
                </defs>
                <path d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z"
                    fill="url(#gradient2)"></path>
            </svg>
        </div>

        {{-- Orbes de gradiente flotantes --}}
        <div class="orb"
            style="width: 400px; height: 400px; top: -100px; left: -100px; background: linear-gradient(135deg, rgba(99, 102, 241, 0.5), rgba(168, 85, 247, 0.3)); animation-delay: 0s;">
        </div>
        <div class="orb"
            style="width: 350px; height: 350px; bottom: -100px; right: -100px; background: linear-gradient(135deg, rgba(236, 72, 153, 0.4), rgba(168, 85, 247, 0.3)); animation-delay: 2s;">
        </div>
        <div class="orb"
            style="width: 300px; height: 300px; top: 50%; left: 50%; background: linear-gradient(135deg, rgba(168, 85, 247, 0.3), rgba(99, 102, 241, 0.3)); animation-delay: 4s;">
        </div>

        {{-- Toggle Dark/Light Mode con efecto premium --}}
        <button @click="darkMode = !darkMode"
            class="fixed top-4 right-4 z-50 p-3 glass-effect rounded-xl text-slate-300 hover:text-white transition-all duration-300 hover:scale-110 hover:rotate-12 shadow-2xl group">
            <svg x-show="!darkMode" class="w-6 h-6 group-hover:drop-shadow-lg" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
            </svg>
            <svg x-show="darkMode" class="w-6 h-6 group-hover:drop-shadow-lg" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z">
                </path>
            </svg>
        </button>

        {{-- Card Principal con efecto parallax --}}
        <div class="w-full max-w-md relative z-10" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">

            {{-- Logo y Título con animación de entrada --}}
            <div class="text-center mb-8 parallax-float" x-show="show"
                x-transition:enter="transition ease-out duration-700 delay-100"
                x-transition:enter-start="opacity-0 scale-75 -translate-y-20"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0">

                <div class="inline-block mb-6 p-5 glass-effect rounded-3xl shadow-2xl relative overflow-hidden group">
                    {{-- Efecto shimmer en el logo --}}
                    <div class="absolute inset-0 shimmer"></div>

                    <img src="{{ asset('images/logo.png') }}" alt="FUDI Logo"
                        class="w-24 h-24 mx-auto hover:scale-110 transition-all duration-500 relative z-10 drop-shadow-2xl"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    {{-- Fallback si no hay logo --}}
                    <div
                        class="hidden w-24 h-24 mx-auto bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 rounded-2xl flex items-center justify-center shadow-2xl">
                        <span class="text-4xl font-bold text-white drop-shadow-lg">F</span>
                    </div>

                    {{-- Círculo de glow alrededor del logo --}}
                    <div
                        class="absolute inset-0 bg-gradient-to-br from-indigo-500/20 to-purple-500/20 rounded-3xl blur-xl group-hover:blur-2xl transition-all duration-500">
                    </div>
                </div>

                <h1 class="text-6xl font-bold mb-2 relative">
                    <span
                        class="bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 bg-clip-text text-transparent drop-shadow-2xl">
                        FUDI
                    </span>
                </h1>
                <p class="text-slate-200 text-lg font-semibold tracking-wider drop-shadow-lg">
                    ✨ Resultados en un click! ✨
                </p>
            </div>

            {{-- Formulario de Login con glass effect --}}
            <div class="glass-effect rounded-3xl shadow-2xl p-8 relative overflow-hidden group" x-show="show"
                x-transition:enter="transition ease-out duration-700 delay-300"
                x-transition:enter-start="opacity-0 scale-95 translate-y-20"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0">

                {{-- Efecto shimmer en el card --}}
                <div class="absolute inset-0 shimmer opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                </div>

                <h2
                    class="text-2xl font-bold text-white mb-6 text-center flex items-center justify-center gap-3 relative z-10">
                    <div class="p-2 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-lg">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                            </path>
                        </svg>
                    </div>
                    Acceso Seguro
                </h2>

                <form method="POST" action="{{ route('login') }}" class="space-y-6 relative z-10">
                    @csrf

                    {{-- Email con efectos premium --}}
                    <div class="group" x-data="{ focused: false }">
                        <label for="email"
                            class="block text-sm font-bold text-slate-200 mb-2 flex items-center gap-2">
                            <div
                                class="p-1 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded group-hover:from-indigo-400 group-hover:to-indigo-500 transition-all duration-300">
                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            Correo Electrónico
                        </label>
                        <div class="relative">
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                autofocus autocomplete="username" placeholder="ejemplo@correo.com"
                                @focus="focused = true" @blur="focused = false"
                                class="w-full px-5 py-4 text-lg text-white placeholder-slate-400 bg-slate-800/50 border-2 border-slate-600/50 rounded-xl focus:ring-4 focus:ring-indigo-500/50 focus:border-indigo-400 focus:bg-slate-800/70 transition-all duration-300 min-h-[56px] group-hover:border-indigo-500/50 @error('email') border-red-500 @enderror">
                            {{-- Barra de progreso animada al hacer focus --}}
                            <div x-show="focused" x-transition:enter="transition-all ease-out duration-300"
                                x-transition:enter-start="scale-x-0" x-transition:enter-end="scale-x-100"
                                class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 origin-left">
                            </div>
                        </div>
                        @error('email')
                            <p class="mt-2 text-sm text-red-400 flex items-center animate-bounce">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Password con efectos premium --}}
                    <div x-data="{ showPassword: false, focused: false }" class="group">
                        <label for="password"
                            class="block text-sm font-bold text-slate-200 mb-2 flex items-center gap-2">
                            <div
                                class="p-1 bg-gradient-to-br from-purple-500 to-purple-600 rounded group-hover:from-purple-400 group-hover:to-purple-500 transition-all duration-300">
                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z">
                                    </path>
                                </svg>
                            </div>
                            Contraseña
                        </label>
                        <div class="relative">
                            <input :type="showPassword ? 'text' : 'password'" name="password" required
                                autocomplete="current-password" placeholder="••••••••" @focus="focused = true"
                                @blur="focused = false"
                                class="w-full px-5 py-4 pr-14 text-lg text-white placeholder-slate-400 bg-slate-800/50 border-2 border-slate-600/50 rounded-xl focus:ring-4 focus:ring-purple-500/50 focus:border-purple-400 focus:bg-slate-800/70 transition-all duration-300 min-h-[56px] group-hover:border-purple-500/50 @error('password') border-red-500 @enderror">
                            <button type="button" @click="showPassword = !showPassword"
                                class="absolute right-4 top-1/2 transform -translate-y-1/2 p-2 bg-slate-700/50 hover:bg-purple-600/50 rounded-lg text-slate-400 hover:text-purple-200 transition-all duration-300 hover:scale-110">
                                <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                    </path>
                                </svg>
                                <svg x-show="showPassword" class="w-5 h-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21">
                                    </path>
                                </svg>
                            </button>
                            {{-- Barra de progreso animada --}}
                            <div x-show="focused" x-transition:enter="transition-all ease-out duration-300"
                                x-transition:enter-start="scale-x-0" x-transition:enter-end="scale-x-100"
                                class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-purple-500 via-pink-500 to-indigo-500 origin-left">
                            </div>
                        </div>
                        @error('password')
                            <p class="mt-2 text-sm text-red-400 flex items-center animate-bounce">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Remember Me con efecto premium --}}
                    <div class="flex items-center group cursor-pointer">
                        <div class="relative">
                            <input id="remember_me" type="checkbox" name="remember"
                                class="w-5 h-5 text-indigo-600 bg-slate-700/50 border-slate-600 rounded focus:ring-indigo-500 focus:ring-2 cursor-pointer transition-all duration-300 hover:scale-110">
                        </div>
                        <label for="remember_me"
                            class="ml-3 text-sm text-slate-300 cursor-pointer select-none group-hover:text-white transition-colors flex items-center gap-2">
                            Mantener sesión iniciada
                            <svg class="w-4 h-4 text-indigo-400 opacity-0 group-hover:opacity-100 transition-opacity"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </label>
                    </div>

                    {{-- Submit Button con efectos premium --}}
                    <button type="submit"
                        class="relative w-full px-8 py-5 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white font-bold text-lg rounded-xl shadow-2xl hover:shadow-purple-500/50 hover:scale-105 active:scale-95 transition-all duration-300 min-h-[56px] overflow-hidden group">
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5 group-hover:rotate-12 transition-transform duration-300"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                </path>
                            </svg>
                            Iniciar Sesión
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform duration-300"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </span>
                        <span
                            class="absolute inset-0 bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                        {{-- Efecto de brillo al hacer hover --}}
                        <span
                            class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="absolute inset-0 shimmer"></span>
                        </span>
                    </button>
                </form>

                {{-- Footer con diseño premium --}}
                <div class="mt-6 pt-6 border-t border-slate-700/50 text-center relative z-10">
                    <p class="text-xs text-slate-400 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 text-indigo-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                clip-rule="evenodd"></path>
                        </svg>
                        © 2024 FUDI. Sistema POS Profesional
                    </p>
                    <p class="text-xs text-slate-500 mt-2">
                        Protegido con cifrado de última generación
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Detección de Caps Lock con estilo premium --}}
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
                                    'mt-2 px-3 py-2 bg-yellow-500/20 border border-yellow-500/50 rounded-lg text-sm text-yellow-300 flex items-center gap-2 animate-pulse';
                                alert.innerHTML = `
                                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-semibold">⚠️ Bloq Mayús activado</span>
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
