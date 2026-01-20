<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: true }" :class="{ 'dark': darkMode }">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - FUDI</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fira-code:400,500,600,700|orbitron:400,500,600,700,800&display=swap"
        rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ========================================
           FUENTES CYBER
        ======================================== */
        body {
            font-family: 'Orbitron', 'Inter', sans-serif;
        }

        .font-code {
            font-family: 'Fira Code', monospace;
        }

        /* ========================================
           MATRIX CODE RAIN
        ======================================== */
        .matrix-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background: linear-gradient(180deg, #000000 0%, #0a0e27 50%, #1a0b2e 100%);
        }

        .matrix-column {
            position: absolute;
            top: -100%;
            font-family: 'Fira Code', monospace;
            font-size: 14px;
            color: #0f0;
            text-shadow: 0 0 5px #0f0;
            white-space: nowrap;
            animation: matrix-fall linear infinite;
        }

        @keyframes matrix-fall {
            0% {
                top: -100%;
            }

            100% {
                top: 100%;
            }
        }

        /* ========================================
           DEVELOPER ILLUSTRATION (SVG ANIMADO)
        ======================================== */
        @keyframes typing {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.3;
            }
        }

        @keyframes screen-glow {

            0%,
            100% {
                opacity: 0.6;
            }

            50% {
                opacity: 1;
            }
        }

        @keyframes code-scroll {
            0% {
                transform: translateY(0);
            }

            100% {
                transform: translateY(-20px);
            }
        }

        /* ========================================
           GLITCH EFFECT
        ======================================== */
        .glitch {
            position: relative;
            animation: glitch-skew 1s infinite;
        }

        @keyframes glitch-skew {
            0% {
                transform: skew(0deg);
            }

            10% {
                transform: skew(-2deg);
            }

            20% {
                transform: skew(2deg);
            }

            30% {
                transform: skew(0deg);
            }

            100% {
                transform: skew(0deg);
            }
        }

        .glitch::before,
        .glitch::after {
            content: attr(data-text);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .glitch::before {
            left: 2px;
            text-shadow: -2px 0 #ff00de;
            clip: rect(24px, 550px, 90px, 0);
            animation: glitch-anim 2s infinite linear alternate-reverse;
        }

        .glitch::after {
            left: -2px;
            text-shadow: -2px 0 #00fff9;
            clip: rect(85px, 550px, 140px, 0);
            animation: glitch-anim2 2s infinite linear alternate-reverse;
        }

        @keyframes glitch-anim {
            0% {
                clip: rect(61px, 9999px, 90px, 0);
            }

            25% {
                clip: rect(25px, 9999px, 140px, 0);
            }

            50% {
                clip: rect(130px, 9999px, 35px, 0);
            }

            75% {
                clip: rect(90px, 9999px, 85px, 0);
            }

            100% {
                clip: rect(45px, 9999px, 115px, 0);
            }
        }

        @keyframes glitch-anim2 {
            0% {
                clip: rect(65px, 9999px, 119px, 0);
            }

            25% {
                clip: rect(90px, 9999px, 75px, 0);
            }

            50% {
                clip: rect(30px, 9999px, 140px, 0);
            }

            75% {
                clip: rect(115px, 9999px, 50px, 0);
            }

            100% {
                clip: rect(80px, 9999px, 103px, 0);
            }
        }

        /* ========================================
           SCANNER HOLOGRÁFICO
        ======================================== */
        .scanner {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg,
                    transparent,
                    rgba(0, 255, 255, 0.8),
                    transparent);
            box-shadow: 0 0 10px rgba(0, 255, 255, 0.8);
            animation: scan 3s ease-in-out infinite;
        }

        @keyframes scan {
            0% {
                top: 0;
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
           PARTÍCULAS DE CÓDIGO FLOTANTES
        ======================================== */
        .code-particle {
            position: absolute;
            font-family: 'Fira Code', monospace;
            font-size: 12px;
            color: rgba(0, 255, 255, 0.6);
            text-shadow: 0 0 5px rgba(0, 255, 255, 0.8);
            animation: float-code 10s linear infinite;
            pointer-events: none;
        }

        @keyframes float-code {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 1;
            }

            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }

        /* ========================================
           NEÓN PULSANTE
        ======================================== */
        .neon-border {
            border: 2px solid;
            border-image: linear-gradient(45deg, #00fff9, #ff00de, #00fff9) 1;
            animation: neon-pulse 2s ease-in-out infinite;
        }

        @keyframes neon-pulse {

            0%,
            100% {
                box-shadow:
                    0 0 5px rgba(0, 255, 249, 0.5),
                    0 0 10px rgba(0, 255, 249, 0.3),
                    inset 0 0 5px rgba(0, 255, 249, 0.2);
            }

            50% {
                box-shadow:
                    0 0 10px rgba(255, 0, 222, 0.6),
                    0 0 20px rgba(255, 0, 222, 0.4),
                    inset 0 0 10px rgba(255, 0, 222, 0.3);
            }
        }

        /* ========================================
           TYPING CURSOR
        ======================================== */
        .typing-cursor {
            display: inline-block;
            width: 2px;
            height: 1em;
            background: #00fff9;
            margin-left: 2px;
            animation: blink-cursor 1s step-end infinite;
        }

        @keyframes blink-cursor {
            50% {
                opacity: 0;
            }
        }

        /* ========================================
           HOLOGRAM EFFECT
        ======================================== */
        .hologram {
            position: relative;
            background: linear-gradient(180deg,
                    rgba(0, 255, 249, 0.1) 0%,
                    rgba(255, 0, 222, 0.1) 100%);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .hologram::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg,
                    transparent,
                    rgba(255, 255, 255, 0.1),
                    transparent);
            animation: hologram-sweep 3s infinite;
        }

        @keyframes hologram-sweep {
            0% {
                left: -100%;
            }

            100% {
                left: 100%;
            }
        }

        /* ========================================
           CODE COMPILATION ANIMATION
        ======================================== */
        @keyframes compile {
            0% {
                width: 0%;
            }

            100% {
                width: 100%;
            }
        }

        .compile-bar {
            height: 2px;
            background: linear-gradient(90deg, #00fff9, #ff00de);
            box-shadow: 0 0 10px currentColor;
            animation: compile 2s ease-out;
        }

        /* ========================================
           RESPONSIVE ADJUSTMENTS
        ======================================== */
        @media (max-width: 640px) {
            .matrix-column {
                font-size: 10px;
            }

            .developer-illustration {
                transform: scale(0.7);
            }
        }
    </style>
</head>

<body class="antialiased overflow-hidden">

    {{-- ========================================
     VERSIÓN D: CODE MATRIX CYBER LOGIN
    ======================================== --}}

    {{-- Matrix Code Rain Background --}}
    <div class="matrix-container" id="matrix">
        <!-- Las columnas se generarán dinámicamente con JavaScript -->
    </div>

    {{-- Main Container --}}
    <div class="relative min-h-screen flex items-center justify-center p-4 overflow-hidden">

        {{-- Developer Illustration (SVG Animado) --}}
        <div
            class="developer-illustration fixed bottom-0 left-1/2 transform -translate-x-1/2 opacity-20 z-0 pointer-events-none">
            <svg width="600" height="400" viewBox="0 0 600 400" xmlns="http://www.w3.org/2000/svg">
                {{-- Desk --}}
                <rect x="100" y="300" width="400" height="20" fill="url(#desk-gradient)" rx="5" />

                {{-- Monitor --}}
                <rect x="200" y="150" width="200" height="120" fill="#1a1a2e" stroke="#00fff9" stroke-width="3"
                    rx="8" />
                <rect x="210" y="160" width="180" height="100" fill="#0a0e27" rx="4" />

                {{-- Code on Screen (Animated) --}}
                <g class="code-lines" style="animation: code-scroll 2s linear infinite;">
                    <text x="220" y="180" font-family="Fira Code" font-size="8" fill="#0f0">const login = async ()
                        => {</text>
                    <text x="230" y="195" font-family="Fira Code" font-size="8" fill="#0f0">await
                        authenticate();</text>
                    <text x="220" y="210" font-family="Fira Code" font-size="8" fill="#0f0">};</text>
                </g>

                {{-- Screen Glow --}}
                <rect x="210" y="160" width="180" height="100" fill="url(#screen-glow)" opacity="0.3"
                    style="animation: screen-glow 2s ease-in-out infinite;" />

                {{-- Monitor Stand --}}
                <rect x="280" y="270" width="40" height="30" fill="#2a2a3e" rx="3" />
                <rect x="260" y="300" width="80" height="10" fill="#1a1a2e" rx="5" />

                {{-- Developer Silhouette --}}
                <ellipse cx="150" cy="250" rx="40" ry="50" fill="#0a0e27" opacity="0.8" />
                <circle cx="150" cy="210" r="25" fill="#0a0e27" opacity="0.8" />

                {{-- Arms Typing --}}
                <g style="animation: typing 1.5s ease-in-out infinite;">
                    <line x1="150" y1="230" x2="220" y2="290" stroke="#0a0e27" stroke-width="8"
                        opacity="0.8" stroke-linecap="round" />
                    <line x1="150" y1="230" x2="180" y2="295" stroke="#0a0e27" stroke-width="8"
                        opacity="0.8" stroke-linecap="round" />
                </g>

                {{-- Keyboard --}}
                <rect x="150" y="290" width="150" height="15" fill="#1a1a2e" rx="3" />

                {{-- Coffee Cup --}}
                <rect x="400" y="270" width="40" height="50" fill="#3a2417" rx="5" />
                <ellipse cx="420" cy="270" rx="20" ry="8" fill="#4a3427" />
                <rect x="380" y="315" width="80" height="5" fill="#2a2a3e" rx="2" />

                {{-- Gradients --}}
                <defs>
                    <linearGradient id="desk-gradient" x1="0%" y1="0%" x2="0%" y2="100%">
                        <stop offset="0%" style="stop-color:#2a2a3e;stop-opacity:1" />
                        <stop offset="100%" style="stop-color:#1a1a2e;stop-opacity:1" />
                    </linearGradient>
                    <radialGradient id="screen-glow">
                        <stop offset="0%" style="stop-color:#00fff9;stop-opacity:0.6" />
                        <stop offset="100%" style="stop-color:#00fff9;stop-opacity:0" />
                    </radialGradient>
                </defs>
            </svg>
        </div>

        {{-- Floating Code Particles --}}
        <div id="code-particles"></div>

        {{-- Login Container --}}
        <div class="relative z-10 w-full max-w-md" x-data="{
            show: false,
            scanning: false,
            compiled: false,
            konami: [],
            konamiCode: [38, 38, 40, 40, 37, 39, 37, 39, 66, 65]
        }" x-init="setTimeout(() => show = true, 300);
        setTimeout(() => scanning = true, 1000);
        
        // Easter Egg: Konami Code
        window.addEventListener('keydown', (e) => {
            konami.push(e.keyCode);
            if (konami.length > 10) konami.shift();
            if (JSON.stringify(konami) === JSON.stringify(konamiCode)) {
                alert('🎮 KONAMI CODE ACTIVATED! 🚀 You are a true hacker!');
                document.body.style.animation = 'glitch-skew 0.3s infinite';
            }
        });">

            {{-- Scanner de Seguridad --}}
            <div x-show="scanning" class="scanner"></div>

            {{-- Logo y Título con Glitch --}}
            <div class="text-center mb-8" x-show="show" x-transition:enter="transition ease-out duration-700"
                x-transition:enter-start="opacity-0 scale-75 -translate-y-20"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0">

                <div
                    class="inline-block mb-6 p-6 hologram neon-border rounded-3xl shadow-2xl relative overflow-hidden">
                    <img src="{{ asset('images/logo.png') }}" alt="FUDI Logo"
                        class="w-24 h-24 mx-auto hover:scale-110 transition-all duration-500 relative z-10"
                        style="filter: drop-shadow(0 0 10px #00fff9);"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    {{-- Fallback Logo --}}
                    <div
                        class="hidden w-24 h-24 mx-auto bg-gradient-to-br from-cyan-500 via-purple-500 to-pink-500 rounded-2xl flex items-center justify-center shadow-2xl">
                        <span class="text-4xl font-bold text-white" style="text-shadow: 0 0 10px #fff;">F</span>
                    </div>
                </div>

                <h1 class="text-6xl font-bold mb-2 relative glitch" data-text="FUDI">
                    <span
                        class="bg-gradient-to-r from-cyan-400 via-purple-400 to-pink-400 bg-clip-text text-transparent"
                        style="text-shadow: 0 0 20px rgba(0, 255, 249, 0.5);">
                        FUDI
                    </span>
                </h1>
                <p class="text-cyan-300 text-lg font-code font-semibold tracking-wider"
                    style="text-shadow: 0 0 10px rgba(0, 255, 249, 0.5);">
                    &gt;_ Resultados en un click!<span class="typing-cursor"></span>
                </p>
            </div>

            {{-- Login Card Holográfico --}}
            <div class="hologram neon-border rounded-3xl shadow-2xl p-8 relative overflow-hidden" x-show="show"
                x-transition:enter="transition ease-out duration-700 delay-300"
                x-transition:enter-start="opacity-0 scale-95 translate-y-20"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0">

                {{-- Header Terminal Style --}}
                <div class="flex items-center gap-2 mb-6 pb-4 border-b border-cyan-500/30">
                    <div class="flex gap-2">
                        <div class="w-3 h-3 rounded-full bg-red-500" style="box-shadow: 0 0 5px #ef4444;"></div>
                        <div class="w-3 h-3 rounded-full bg-yellow-500" style="box-shadow: 0 0 5px #eab308;"></div>
                        <div class="w-3 h-3 rounded-full bg-green-500" style="box-shadow: 0 0 5px #22c55e;"></div>
                    </div>
                    <span class="text-cyan-400 text-sm font-code ml-2">secure_login.sh</span>
                </div>

                <h2 class="text-2xl font-bold text-cyan-400 mb-6 font-code flex items-center gap-2">
                    <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        style="filter: drop-shadow(0 0 5px currentColor);">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                        </path>
                    </svg>
                    ACCESO SEGURO
                </h2>

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    {{-- Email Input --}}
                    <div x-data="{ focused: false, typed: '' }">
                        <label for="email"
                            class="block text-sm font-bold text-cyan-300 mb-2 font-code flex items-center gap-2">
                            <span class="text-pink-500">&gt;</span> EMAIL_ADDRESS
                        </label>
                        <div class="relative">
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                autofocus autocomplete="username" placeholder="user@domain.com"
                                @focus="focused = true" @blur="focused = false" @input="typed = $event.target.value"
                                class="w-full px-5 py-4 text-lg font-code text-cyan-100 placeholder-cyan-700 bg-black/50 border-2 border-cyan-500/50 rounded-xl focus:ring-4 focus:ring-cyan-500/50 focus:border-cyan-400 transition-all duration-300 min-h-[56px] @error('email') border-red-500 @enderror"
                                style="text-shadow: 0 0 5px rgba(0, 255, 249, 0.5);">

                            {{-- Typing Indicator --}}
                            <div x-show="focused && typed"
                                class="absolute right-4 top-1/2 transform -translate-y-1/2">
                                <div class="flex gap-1">
                                    <div class="w-2 h-2 bg-cyan-400 rounded-full animate-pulse"></div>
                                    <div class="w-2 h-2 bg-cyan-400 rounded-full animate-pulse"
                                        style="animation-delay: 0.2s;"></div>
                                    <div class="w-2 h-2 bg-cyan-400 rounded-full animate-pulse"
                                        style="animation-delay: 0.4s;"></div>
                                </div>
                            </div>
                        </div>
                        @error('email')
                            <p class="mt-2 text-sm text-red-400 font-code flex items-center gap-2 animate-pulse">
                                <span class="text-red-500">ERROR:</span> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Password Input --}}
                    <div x-data="{ showPassword: false, focused: false, strength: 0 }">
                        <label for="password"
                            class="block text-sm font-bold text-cyan-300 mb-2 font-code flex items-center gap-2">
                            <span class="text-pink-500">&gt;</span> PASSWORD_HASH
                        </label>
                        <div class="relative">
                            <input :type="showPassword ? 'text' : 'password'" name="password" required
                                autocomplete="current-password" placeholder="••••••••" @focus="focused = true"
                                @blur="focused = false" @input="strength = $event.target.value.length"
                                class="w-full px-5 py-4 pr-14 text-lg font-code text-cyan-100 placeholder-cyan-700 bg-black/50 border-2 border-cyan-500/50 rounded-xl focus:ring-4 focus:ring-cyan-500/50 focus:border-cyan-400 transition-all duration-300 min-h-[56px] @error('password') border-red-500 @enderror"
                                style="text-shadow: 0 0 5px rgba(0, 255, 249, 0.5);">

                            <button type="button" @click="showPassword = !showPassword"
                                class="absolute right-4 top-1/2 transform -translate-y-1/2 p-2 bg-cyan-500/20 hover:bg-cyan-500/40 rounded-lg text-cyan-400 hover:text-cyan-300 transition-all duration-300">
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
                        </div>

                        {{-- Strength Indicator --}}
                        <div x-show="focused && strength > 0" class="mt-2 flex gap-1">
                            <div class="h-1 flex-1 rounded" :class="strength >= 2 ? 'bg-red-500' : 'bg-gray-700'">
                            </div>
                            <div class="h-1 flex-1 rounded" :class="strength >= 5 ? 'bg-yellow-500' : 'bg-gray-700'">
                            </div>
                            <div class="h-1 flex-1 rounded" :class="strength >= 8 ? 'bg-cyan-500' : 'bg-gray-700'">
                            </div>
                        </div>

                        @error('password')
                            <p class="mt-2 text-sm text-red-400 font-code flex items-center gap-2 animate-pulse">
                                <span class="text-red-500">ERROR:</span> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Remember Me --}}
                    <div class="flex items-center gap-3 group cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember"
                            class="w-5 h-5 text-cyan-600 bg-black/50 border-cyan-500 rounded focus:ring-cyan-500 focus:ring-2 cursor-pointer">
                        <label for="remember_me"
                            class="text-sm text-cyan-300 cursor-pointer font-code group-hover:text-cyan-100 transition-colors">
                            [ MANTENER_SESION_ACTIVA ]
                        </label>
                    </div>

                    {{-- Submit Button con efecto de compilación --}}
                    <button type="submit" @click="compiled = true"
                        class="relative w-full px-8 py-5 bg-gradient-to-r from-cyan-600 via-purple-600 to-pink-600 text-white font-bold text-lg font-code rounded-xl shadow-2xl hover:shadow-cyan-500/50 hover:scale-105 active:scale-95 transition-all duration-300 min-h-[56px] overflow-hidden group neon-border">
                        <span class="relative z-10 flex items-center justify-center gap-3">
                            <svg class="w-6 h-6 group-hover:rotate-12 transition-transform duration-300"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            EJECUTAR_LOGIN( );
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform duration-300"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </span>

                        {{-- Compilation Progress --}}
                        <div x-show="compiled" class="absolute bottom-0 left-0 compile-bar"></div>
                    </button>

                    {{-- System Status --}}
                    <div class="pt-4 border-t border-cyan-500/30">
                        <div class="flex items-center justify-between text-xs font-code text-cyan-600">
                            <span>STATUS: <span class="text-green-400">ONLINE</span></span>
                            <span>ENCRYPTION: <span class="text-cyan-400">SHA-256</span></span>
                            <span>LATENCY: <span class="text-yellow-400">12ms</span></span>
                        </div>
                    </div>
                </form>

                {{-- Footer --}}
                <div class="mt-6 pt-6 border-t border-cyan-500/30 text-center">
                    <p class="text-xs text-cyan-600 font-code flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                                clip-rule="evenodd"></path>
                        </svg>
                        © 2024 FUDI_SYSTEMS.EXE
                    </p>
                    <p class="text-xs text-cyan-700 mt-2 font-code">
                        // PROTEGIDO_CON_IA_CUANTICA //
                    </p>
                </div>
            </div>

            {{-- Easter Egg Hint --}}
            <div class="text-center mt-4">
                <p class="text-xs text-cyan-800 font-code">
                    Hint: Try the Konami Code 🎮
                </p>
            </div>
        </div>
    </div>

    {{-- JavaScript para Matrix Rain y Particles --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ========================================
            // MATRIX CODE RAIN
            // ========================================
            const matrixContainer = document.getElementById('matrix');
            const chars =
                'ァアィイゥウェエォオカガキギクグケゲコゴサザシジスズセゼソゾタダチヂッツヅテデトドナニヌネノハバパヒビピフブプヘベペホボポマミムメモャヤュユョヨラリルレロヮワヰヱヲンヴヵヶ01';
            const columns = Math.floor(window.innerWidth / 20);

            for (let i = 0; i < columns; i++) {
                const column = document.createElement('div');
                column.className = 'matrix-column';
                column.style.left = (i * 20) + 'px';
                column.style.animationDuration = (Math.random() * 5 + 3) + 's';
                column.style.animationDelay = (Math.random() * 3) + 's';

                let text = '';
                for (let j = 0; j < 30; j++) {
                    text += chars[Math.floor(Math.random() * chars.length)] + '<br>';
                }
                column.innerHTML = text;

                matrixContainer.appendChild(column);
            }

            // ========================================
            // FLOATING CODE PARTICLES
            // ========================================
            const particlesContainer = document.getElementById('code-particles');
            const codeSnippets = [
                'function()',
                'const x =',
                '{...}',
                'async =>',
                'import',
                'export',
                'class',
                'new',
                'return',
                'await',
                'if ()',
                'for',
                'while',
                'try',
                'catch',
                '=> {}',
                'useState',
                'useEffect',
                'props',
                'state',
                'render()',
                '</>',
                'div',
                'span',
                'map()',
                'filter()',
                'reduce()',
                'fetch()',
                'promise',
                'resolve',
                '.then()'
            ];

            for (let i = 0; i < 20; i++) {
                const particle = document.createElement('div');
                particle.className = 'code-particle';
                particle.textContent = codeSnippets[Math.floor(Math.random() * codeSnippets.length)];
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 10 + 's';
                particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
                particlesContainer.appendChild(particle);
            }

            // ========================================
            // CAPS LOCK DETECTION (Cyber Style)
            // ========================================
            const passwordInput = document.querySelector('input[name="password"]');

            if (passwordInput) {
                passwordInput.addEventListener('keyup', function(event) {
                    if (event.getModifierState('CapsLock')) {
                        let alert = document.getElementById('caps-lock-alert');
                        if (!alert) {
                            alert = document.createElement('div');
                            alert.id = 'caps-lock-alert';
                            alert.className =
                                'mt-2 px-4 py-2 bg-yellow-500/20 border-2 border-yellow-500/50 rounded-lg text-sm text-yellow-300 font-code flex items-center gap-2 neon-border';
                            alert.innerHTML = `
                                <svg class="w-5 h-5 flex-shrink-0 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-bold">WARNING: CAPS_LOCK = TRUE</span>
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

            // ========================================
            // TYPING SOUND EFFECT (Opcional)
            // ========================================
            const inputs = document.querySelectorAll('input[type="email"], input[type="password"]');
            inputs.forEach(input => {
                input.addEventListener('keydown', () => {
                    // Aquí puedes agregar un sonido de tecleo
                    // Ejemplo: new Audio('/sounds/keypress.mp3').play();
                });
            });
        });
    </script>

</body>

</html>
