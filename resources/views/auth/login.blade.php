<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - FUDI</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|space-grotesk:400,500,600,700&display=swap"
        rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Three.js from CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>

    <style>
        body {
            font-family: 'Space Grotesk', 'Inter', sans-serif;
            overflow: hidden;
        }

        /* ========================================
           CANVAS 3D BACKGROUND
        ======================================== */
        #three-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
        }

        /* ========================================
           NEURAL NETWORK LINES
        ======================================== */
        #neural-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            pointer-events: none;
        }

        /* ========================================
           PROGRAMADOR DE PARTÍCULAS - CORREGIDO
        ======================================== */
        .coder-container {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 200px;
            height: 200px;
            pointer-events: none;
            z-index: 100;
        }

        .particle-dot {
            position: absolute;
            width: 4px;
            height: 4px;
            background: #a855f7;
            border-radius: 50%;
            box-shadow: 0 0 10px #a855f7, 0 0 20px #a855f7;
            animation: particle-float 3s ease-in-out infinite;
        }

        @keyframes particle-float {

            0%,
            100% {
                transform: translate(0, 0);
            }

            50% {
                transform: translate(var(--float-x, 0), var(--float-y, 0));
            }
        }

        /* ========================================
           CÓDIGO FLUYENDO
        ======================================== */
        .code-stream {
            position: absolute;
            font-family: 'Courier New', monospace;
            font-size: 11px;
            font-weight: bold;
            color: #22c55e;
            text-shadow: 0 0 8px #22c55e;
            opacity: 0;
            pointer-events: none;
            white-space: nowrap;
            animation: stream-flow 3s ease-out forwards;
        }

        @keyframes stream-flow {
            0% {
                transform: translate(0, 0) scale(1);
                opacity: 0;
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 1;
            }

            100% {
                transform: translate(var(--tx), var(--ty)) scale(0.8);
                opacity: 0;
            }
        }

        /* ========================================
           LIQUID MORPHING EFFECT
        ======================================== */
        .liquid-bg {
            position: absolute;
            inset: 0;
            border-radius: 1.5rem;
            background: linear-gradient(135deg,
                    rgba(99, 102, 241, 0.15) 0%,
                    rgba(168, 85, 247, 0.15) 50%,
                    rgba(236, 72, 153, 0.15) 100%);
            filter: blur(40px);
            animation: liquid-morph 8s ease-in-out infinite;
        }

        @keyframes liquid-morph {

            0%,
            100% {
                border-radius: 60% 40% 30% 70% / 60% 30% 70% 40%;
            }

            50% {
                border-radius: 30% 60% 70% 40% / 50% 60% 30% 60%;
            }
        }

        /* ========================================
           RIPPLE EFFECT ON TYPING
        ======================================== */
        .ripple {
            position: absolute;
            border: 2px solid rgba(168, 85, 247, 0.6);
            border-radius: 50%;
            animation: ripple-expand 1s ease-out forwards;
            pointer-events: none;
        }

        @keyframes ripple-expand {
            0% {
                width: 0;
                height: 0;
                opacity: 1;
            }

            100% {
                width: 200px;
                height: 200px;
                opacity: 0;
            }
        }

        /* ========================================
           TYPING DNA INDICATOR
        ======================================== */
        .typing-dna {
            display: flex;
            gap: 2px;
            height: 20px;
        }

        .dna-bar {
            width: 3px;
            background: linear-gradient(to top, #6366f1, #a855f7);
            border-radius: 2px;
            animation: dna-pulse 0.6s ease-in-out infinite;
        }

        @keyframes dna-pulse {

            0%,
            100% {
                height: 20%;
            }

            50% {
                height: 100%;
            }
        }

        /* ========================================
           GLOWING ORBS
        ======================================== */
        .glow-orb {
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.3;
            animation: orb-float 10s ease-in-out infinite;
        }

        @keyframes orb-float {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            33% {
                transform: translate(50px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-30px, 30px) scale(0.9);
            }
        }

        /* ========================================
           FINGERPRINT SCANNER
        ======================================== */
        .fingerprint-scanner {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 150px;
            height: 150px;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
        }

        .fingerprint-scanner.active {
            opacity: 1;
        }

        .fingerprint-line {
            position: absolute;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #a855f7, transparent);
            box-shadow: 0 0 10px #a855f7;
            animation: fingerprint-scan 2s ease-in-out;
        }

        @keyframes fingerprint-scan {
            0% {
                top: 0%;
                opacity: 0;
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 1;
            }

            100% {
                top: 100%;
                opacity: 0;
            }
        }

        /* ========================================
           CODE COMPILATION BAR
        ======================================== */
        .compile-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            width: 0;
            background: linear-gradient(90deg, #6366f1, #a855f7, #ec4899);
            box-shadow: 0 0 10px rgba(168, 85, 247, 0.8);
            animation: compile-flow 2s ease-in-out forwards;
        }

        @keyframes compile-flow {
            0% {
                width: 0%;
            }

            100% {
                width: 100%;
            }
        }

        /* ========================================
           GLASS EFFECT ULTRA
        ======================================== */
        .glass-ultra {
            background: rgba(15, 15, 35, 0.7);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid rgba(168, 85, 247, 0.2);
        }

        /* ========================================
           WAVE RING
        ======================================== */
        .wave-ring {
            position: absolute;
            inset: -5px;
            border: 2px solid rgba(168, 85, 247, 0.4);
            border-radius: 1rem;
            animation: wave-expand 1.5s ease-out infinite;
            pointer-events: none;
        }

        @keyframes wave-expand {
            0% {
                transform: scale(1);
                opacity: 1;
            }

            100% {
                transform: scale(1.1);
                opacity: 0;
            }
        }
    </style>
</head>

<body class="bg-gradient-to-br from-slate-950 via-purple-950 to-slate-950">

    {{-- Three.js 3D Background --}}
    <canvas id="three-canvas"></canvas>

    {{-- Neural Network Canvas --}}
    <canvas id="neural-canvas"></canvas>

    {{-- Glowing Orbs --}}
    <div class="glow-orb" style="top: 10%; left: 10%; background: linear-gradient(135deg, #6366f1, #a855f7);"></div>
    <div class="glow-orb"
        style="bottom: 10%; right: 10%; background: linear-gradient(135deg, #a855f7, #ec4899); animation-delay: 3s;">
    </div>
    <div class="glow-orb"
        style="top: 50%; left: 50%; background: linear-gradient(135deg, #ec4899, #6366f1); animation-delay: 6s;"></div>

    {{-- Main Container --}}
    <div class="relative min-h-screen flex items-center justify-center p-4 z-10">

        <div class="w-full max-w-md">

            {{-- Logo y Título --}}
            <div class="text-center mb-8" id="logo-section">

                <div class="inline-block mb-6 p-6 glass-ultra rounded-3xl shadow-2xl relative overflow-hidden group">
                    {{-- Liquid Background --}}
                    <div class="liquid-bg"></div>

                    <img src="{{ asset('images/logo.png') }}" alt="FUDI Logo"
                        class="w-24 h-24 mx-auto relative z-10 transition-transform duration-500 group-hover:scale-110 group-hover:rotate-6"
                        style="filter: drop-shadow(0 0 20px #a855f7);"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                    {{-- Fallback Logo --}}
                    <div
                        class="hidden w-24 h-24 mx-auto bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-600 rounded-2xl items-center justify-center shadow-2xl">
                        <span class="text-5xl font-bold text-white">F</span>
                    </div>
                </div>

                <h1 class="text-5xl font-bold mb-3 bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 bg-clip-text text-transparent"
                    style="text-shadow: 0 0 30px rgba(168, 85, 247, 0.5);">
                    FUDI
                </h1>
                <p class="text-purple-300 text-lg font-semibold tracking-wide">
                    ✨ Resultados en un click! ✨
                </p>
            </div>

            {{-- Login Card --}}
            <div class="glass-ultra rounded-3xl shadow-2xl p-8 relative overflow-visible" id="login-card">

                {{-- Liquid Morphing Background --}}
                <div class="liquid-bg"></div>

                {{-- ⭐ PROGRAMADOR DE PARTÍCULAS - VISIBLE ⭐ --}}
                <div class="coder-container" id="coder-container">
                    {{-- Las partículas se generan aquí --}}
                </div>

                {{-- Wave Ring --}}
                <div id="wave-ring" class="wave-ring" style="display: none;"></div>

                <h2 class="text-2xl font-bold text-white mb-6 flex items-center gap-3">
                    <svg class="w-7 h-7 text-purple-400 animate-pulse" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                        </path>
                    </svg>
                    Iniciar Sesión
                </h2>

                <form method="POST" action="{{ route('login') }}" class="space-y-6" id="login-form">
                    @csrf

                    {{-- Email Input --}}
                    <div>
                        <label for="email"
                            class="block text-sm font-bold text-purple-300 mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                            Email
                        </label>
                        <div class="relative">
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                autofocus autocomplete="username" placeholder="tu@email.com"
                                class="w-full px-5 py-4 text-lg text-white placeholder-purple-400 bg-slate-900/50 border-2 border-purple-500/30 rounded-xl focus:ring-4 focus:ring-purple-500/50 focus:border-purple-400 transition-all duration-300 min-h-[56px] @error('email') border-red-500 @enderror">

                            {{-- Typing DNA Indicator --}}
                            <div id="email-dna" class="absolute right-4 top-1/2 transform -translate-y-1/2"
                                style="display: none;">
                                <div class="typing-dna">
                                    <div class="dna-bar" style="animation-delay: 0s;"></div>
                                    <div class="dna-bar" style="animation-delay: 0.1s;"></div>
                                    <div class="dna-bar" style="animation-delay: 0.2s;"></div>
                                    <div class="dna-bar" style="animation-delay: 0.3s;"></div>
                                    <div class="dna-bar" style="animation-delay: 0.4s;"></div>
                                </div>
                            </div>
                        </div>
                        @error('email')
                            <p class="mt-2 text-sm text-red-400 flex items-center gap-2 animate-bounce">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Password Input con Toggle Funcional --}}
                    <div>
                        <label for="password"
                            class="block text-sm font-bold text-purple-300 mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z">
                                </path>
                            </svg>
                            Contraseña
                        </label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required
                                autocomplete="current-password" placeholder="••••••••"
                                class="w-full px-5 py-4 pr-14 text-lg text-white placeholder-purple-400 bg-slate-900/50 border-2 border-purple-500/30 rounded-xl focus:ring-4 focus:ring-purple-500/50 focus:border-purple-400 transition-all duration-300 min-h-[56px] @error('password') border-red-500 @enderror">

                            {{-- ⭐ BOTÓN TOGGLE PASSWORD - FUNCIONAL ⭐ --}}
                            <button type="button" id="toggle-password"
                                class="absolute right-4 top-1/2 transform -translate-y-1/2 p-2 bg-purple-500/20 hover:bg-purple-500/40 rounded-lg text-purple-300 hover:text-purple-100 transition-all duration-300">
                                <svg id="eye-open" class="w-5 h-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                    </path>
                                </svg>
                                <svg id="eye-closed" class="w-5 h-5 hidden" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21">
                                    </path>
                                </svg>
                            </button>
                        </div>

                        {{-- Password Strength Bars --}}
                        <div id="password-strength" class="mt-2 flex gap-1" style="display: none;">
                            <div id="strength-1" class="h-1 flex-1 rounded bg-gray-700 transition-all duration-300">
                            </div>
                            <div id="strength-2" class="h-1 flex-1 rounded bg-gray-700 transition-all duration-300">
                            </div>
                            <div id="strength-3" class="h-1 flex-1 rounded bg-gray-700 transition-all duration-300">
                            </div>
                            <div id="strength-4" class="h-1 flex-1 rounded bg-gray-700 transition-all duration-300">
                            </div>
                        </div>

                        @error('password')
                            <p class="mt-2 text-sm text-red-400 flex items-center gap-2 animate-bounce">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Remember Me --}}
                    <div class="flex items-center gap-3">
                        <input id="remember_me" type="checkbox" name="remember"
                            class="w-5 h-5 text-purple-600 bg-slate-900/50 border-purple-500 rounded focus:ring-purple-500 focus:ring-2 cursor-pointer">
                        <label for="remember_me"
                            class="text-sm text-purple-200 cursor-pointer select-none hover:text-white transition-colors">
                            Mantener sesión iniciada
                        </label>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" id="submit-btn"
                        class="relative w-full px-8 py-5 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white font-bold text-lg rounded-xl shadow-2xl hover:shadow-purple-500/50 hover:scale-105 active:scale-95 transition-all duration-300 min-h-[56px] overflow-hidden group">
                        <span class="relative z-10 flex items-center justify-center gap-3">
                            Iniciar Sesión
                            <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform duration-300"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </span>
                        <div id="compile-bar" class="compile-progress" style="display: none;"></div>
                    </button>
                </form>

                {{-- Footer --}}
                <div class="mt-6 pt-6 border-t border-purple-500/30 text-center">
                    <p class="text-xs text-purple-400 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                clip-rule="evenodd"></path>
                        </svg>
                        © 2024 FUDI. Sistema POS Profesional
                    </p>
                </div>

                {{-- Fingerprint Scanner --}}
                <div id="fingerprint-scanner" class="fingerprint-scanner">
                    <div class="fingerprint-line"></div>
                    <svg class="w-full h-full text-purple-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                            d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4">
                        </path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Scripts --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ========================================
            // ⭐ TOGGLE PASSWORD - FUNCIONAL ⭐
            // ========================================
            const togglePassword = document.getElementById('toggle-password');
            const passwordInput = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');

            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);

                    // Toggle icons
                    eyeOpen.classList.toggle('hidden');
                    eyeClosed.classList.toggle('hidden');
                });
            }

            // ========================================
            // PASSWORD STRENGTH INDICATOR
            // ========================================
            const passwordStrength = document.getElementById('password-strength');
            const strengthBars = [
                document.getElementById('strength-1'),
                document.getElementById('strength-2'),
                document.getElementById('strength-3'),
                document.getElementById('strength-4')
            ];

            if (passwordInput) {
                passwordInput.addEventListener('input', function() {
                    const length = this.value.length;
                    passwordStrength.style.display = length > 0 ? 'flex' : 'none';

                    // Reset bars
                    strengthBars.forEach(bar => {
                        bar.classList.remove('bg-red-500', 'bg-yellow-500', 'bg-purple-500',
                            'bg-green-500');
                        bar.classList.add('bg-gray-700');
                    });

                    // Update bars based on length
                    if (length >= 1 && strengthBars[0]) {
                        strengthBars[0].classList.remove('bg-gray-700');
                        strengthBars[0].classList.add('bg-red-500');
                    }
                    if (length >= 4 && strengthBars[1]) {
                        strengthBars[1].classList.remove('bg-gray-700');
                        strengthBars[1].classList.add('bg-yellow-500');
                    }
                    if (length >= 8 && strengthBars[2]) {
                        strengthBars[2].classList.remove('bg-gray-700');
                        strengthBars[2].classList.add('bg-purple-500');
                    }
                    if (length >= 12 && strengthBars[3]) {
                        strengthBars[3].classList.remove('bg-gray-700');
                        strengthBars[3].classList.add('bg-green-500');
                    }
                });
            }

            // ========================================
            // DNA TYPING INDICATOR
            // ========================================
            const emailInput = document.getElementById('email');
            const emailDna = document.getElementById('email-dna');

            if (emailInput && emailDna) {
                emailInput.addEventListener('focus', () => {
                    emailDna.style.display = 'block';
                });

                emailInput.addEventListener('blur', () => {
                    emailDna.style.display = 'none';
                });
            }

            // ========================================
            // WAVE RING ON FOCUS
            // ========================================
            const waveRing = document.getElementById('wave-ring');
            const inputs = document.querySelectorAll('input[type="email"], input[type="password"]');

            inputs.forEach(input => {
                input.addEventListener('focus', () => {
                    if (waveRing) waveRing.style.display = 'block';
                });

                input.addEventListener('blur', () => {
                    if (waveRing) waveRing.style.display = 'none';
                });
            });

            // ========================================
            // FINGERPRINT SCANNER ON SUBMIT
            // ========================================
            const loginForm = document.getElementById('login-form');
            const fingerprintScanner = document.getElementById('fingerprint-scanner');
            const compileBar = document.getElementById('compile-bar');

            if (loginForm && fingerprintScanner) {
                loginForm.addEventListener('submit', function(e) {
                    fingerprintScanner.classList.add('active');
                    if (compileBar) compileBar.style.display = 'block';

                    setTimeout(() => {
                        fingerprintScanner.classList.remove('active');
                    }, 2000);
                });
            }

            // ========================================
            // RIPPLE EFFECT
            // ========================================
            function createRipple(e) {
                const ripple = document.createElement('div');
                ripple.className = 'ripple';
                const rect = e.target.getBoundingClientRect();
                const x = e.clientX - rect.left - 100;
                const y = e.clientY - rect.top - 100;
                ripple.style.left = x + 'px';
                ripple.style.top = y + 'px';
                e.target.parentElement.appendChild(ripple);
                setTimeout(() => ripple.remove(), 1000);
            }

            inputs.forEach(input => {
                input.addEventListener('click', createRipple);
            });

            // ========================================
            // ⭐ CREAR PROGRAMADOR DE PARTÍCULAS ⭐
            // ========================================
            function createCoderParticles() {
                const container = document.getElementById('coder-container');
                if (!container) return;

                // Forma del programador (coordenadas escaladas)
                const coderShape = [
                    // Cabeza (círculo)
                    {
                        x: 100,
                        y: 30,
                        r: 15
                    },
                    // Cuerpo
                    {
                        x: 85,
                        y: 55,
                        w: 30,
                        h: 40
                    },
                    // Laptop
                    {
                        x: 70,
                        y: 85,
                        w: 60,
                        h: 35
                    },
                    // Pantalla (código verde)
                    {
                        x: 75,
                        y: 90,
                        w: 50,
                        h: 25
                    },
                    // Brazo izquierdo
                    {
                        x: 75,
                        y: 60,
                        w: 10,
                        h: 30
                    },
                    // Brazo derecho
                    {
                        x: 105,
                        y: 60,
                        w: 10,
                        h: 30
                    },
                    // Mano izquierda
                    {
                        x: 75,
                        y: 87,
                        w: 8,
                        h: 8
                    },
                    // Mano derecha
                    {
                        x: 107,
                        y: 87,
                        w: 8,
                        h: 8
                    },
                ];

                // Generar partículas
                coderShape.forEach((shape, shapeIdx) => {
                    const count = shape.r ? 25 : 15;

                    for (let i = 0; i < count; i++) {
                        const particle = document.createElement('div');
                        particle.className = 'particle-dot';

                        let x, y;

                        if (shape.r) {
                            // Círculo (cabeza)
                            const angle = (Math.PI * 2 * i) / count;
                            x = shape.x + Math.cos(angle) * shape.r;
                            y = shape.y + Math.sin(angle) * shape.r;
                        } else {
                            // Rectángulo
                            x = shape.x + Math.random() * shape.w;
                            y = shape.y + Math.random() * shape.h;
                        }

                        particle.style.left = x + 'px';
                        particle.style.top = y + 'px';
                        particle.style.setProperty('--float-x', (Math.random() - 0.5) * 6 + 'px');
                        particle.style.setProperty('--float-y', (Math.random() - 0.5) * 6 + 'px');
                        particle.style.animationDelay = Math.random() * 3 + 's';

                        // Código en pantalla (verde)
                        if (shapeIdx === 3) {
                            particle.style.background = '#22c55e';
                            particle.style.boxShadow = '0 0 10px #22c55e, 0 0 20px #22c55e';
                        }

                        container.appendChild(particle);
                    }
                });

                // Animación de typing en manos
                setInterval(() => {
                    const particles = container.querySelectorAll('.particle-dot');
                    const handParticles = Array.from(particles).slice(-30);

                    handParticles.forEach(p => {
                        p.style.transform = 'translateY(-3px)';
                        setTimeout(() => {
                            p.style.transform = 'translateY(0)';
                        }, 150);
                    });
                }, 600);
            }

            // Inicializar programador
            createCoderParticles();

            // ========================================
            // CÓDIGO FLUYENDO
            // ========================================
            function createCodeStream() {
                const codes = ['const login =', 'async () =>', 'await auth()', 'return user', 'if (valid)', 'try {',
                    'catch (e)'
                ];
                const code = codes[Math.floor(Math.random() * codes.length)];
                const stream = document.createElement('div');
                stream.className = 'code-stream';
                stream.textContent = code;

                // Posición inicial (desde el programador)
                stream.style.top = '100px';
                stream.style.right = '80px';

                // Destino (hacia el formulario)
                stream.style.setProperty('--tx', '-' + (Math.random() * 150 + 150) + 'px');
                stream.style.setProperty('--ty', (Math.random() * 100 + 50) + 'px');

                document.getElementById('login-card').appendChild(stream);

                setTimeout(() => stream.remove(), 3000);
            }

            // Stream automático
            setInterval(() => {
                if (Math.random() > 0.6) {
                    createCodeStream();
                }
            }, 1500);

            // ========================================
            // THREE.JS 3D BACKGROUND
            // ========================================
            function initThreeJS() {
                const canvas = document.getElementById('three-canvas');
                if (!canvas || typeof THREE === 'undefined') return;

                const scene = new THREE.Scene();
                const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
                const renderer = new THREE.WebGLRenderer({
                    canvas,
                    alpha: true
                });

                renderer.setSize(window.innerWidth, window.innerHeight);
                camera.position.z = 5;

                // Geometría wireframe
                const geometry = new THREE.IcosahedronGeometry(1, 1);
                const material = new THREE.MeshBasicMaterial({
                    color: 0xa855f7,
                    wireframe: true,
                    transparent: true,
                    opacity: 0.1
                });
                const mesh = new THREE.Mesh(geometry, material);
                scene.add(mesh);

                // Partículas
                const particlesGeometry = new THREE.BufferGeometry();
                const particlesCount = 500;
                const posArray = new Float32Array(particlesCount * 3);

                for (let i = 0; i < particlesCount * 3; i++) {
                    posArray[i] = (Math.random() - 0.5) * 10;
                }

                particlesGeometry.setAttribute('position', new THREE.BufferAttribute(posArray, 3));
                const particlesMaterial = new THREE.PointsMaterial({
                    size: 0.02,
                    color: 0xa855f7,
                    transparent: true,
                    opacity: 0.5
                });
                const particlesMesh = new THREE.Points(particlesGeometry, particlesMaterial);
                scene.add(particlesMesh);

                // Animación
                function animate() {
                    requestAnimationFrame(animate);
                    mesh.rotation.x += 0.001;
                    mesh.rotation.y += 0.002;
                    particlesMesh.rotation.y += 0.0005;
                    renderer.render(scene, camera);
                }
                animate();

                // Responsive
                window.addEventListener('resize', () => {
                    camera.aspect = window.innerWidth / window.innerHeight;
                    camera.updateProjectionMatrix();
                    renderer.setSize(window.innerWidth, window.innerHeight);
                });
            }

            initThreeJS();

            // ========================================
            // NEURAL NETWORK CANVAS
            // ========================================
            function initNeuralNetwork() {
                const canvas = document.getElementById('neural-canvas');
                if (!canvas) return;

                const ctx = canvas.getContext('2d');
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;

                const nodes = [];
                const nodeCount = 50;

                // Crear nodos
                for (let i = 0; i < nodeCount; i++) {
                    nodes.push({
                        x: Math.random() * canvas.width,
                        y: Math.random() * canvas.height,
                        vx: (Math.random() - 0.5) * 0.5,
                        vy: (Math.random() - 0.5) * 0.5
                    });
                }

                function draw() {
                    ctx.clearRect(0, 0, canvas.width, canvas.height);

                    nodes.forEach((node, i) => {
                        node.x += node.vx;
                        node.y += node.vy;

                        if (node.x < 0 || node.x > canvas.width) node.vx *= -1;
                        if (node.y < 0 || node.y > canvas.height) node.vy *= -1;

                        // Conexiones
                        nodes.forEach((other, j) => {
                            if (i !== j) {
                                const dx = node.x - other.x;
                                const dy = node.y - other.y;
                                const dist = Math.sqrt(dx * dx + dy * dy);

                                if (dist < 150) {
                                    ctx.beginPath();
                                    ctx.strokeStyle =
                                        `rgba(168, 85, 247, ${0.2 * (1 - dist / 150)})`;
                                    ctx.lineWidth = 1;
                                    ctx.moveTo(node.x, node.y);
                                    ctx.lineTo(other.x, other.y);
                                    ctx.stroke();
                                }
                            }
                        });

                        // Nodo
                        ctx.beginPath();
                        ctx.arc(node.x, node.y, 2, 0, Math.PI * 2);
                        ctx.fillStyle = '#a855f7';
                        ctx.fill();
                    });

                    requestAnimationFrame(draw);
                }

                draw();

                window.addEventListener('resize', () => {
                    canvas.width = window.innerWidth;
                    canvas.height = window.innerHeight;
                });
            }

            initNeuralNetwork();

            // ========================================
            // ANIMACIÓN DE ENTRADA
            // ========================================
            setTimeout(() => {
                const logoSection = document.getElementById('logo-section');
                const loginCard = document.getElementById('login-card');

                if (logoSection) {
                    logoSection.style.opacity = '0';
                    logoSection.style.transform = 'translateY(-20px) scale(0.95)';
                    logoSection.style.transition = 'all 1s ease-out';

                    setTimeout(() => {
                        logoSection.style.opacity = '1';
                        logoSection.style.transform = 'translateY(0) scale(1)';
                    }, 100);
                }

                if (loginCard) {
                    loginCard.style.opacity = '0';
                    loginCard.style.transform = 'translateY(20px) scale(0.95)';
                    loginCard.style.transition = 'all 1s ease-out 0.3s';

                    setTimeout(() => {
                        loginCard.style.opacity = '1';
                        loginCard.style.transform = 'translateY(0) scale(1)';
                    }, 100);
                }
            }, 100);
        });
    </script>
</body>

</html>
