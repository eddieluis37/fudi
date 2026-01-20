<!-- Usuario actual - FREEMIUM VERSION CON CTA UPGRADE -->
<div class="p-3 sm:p-4 border-t border-gray-200 dark:border-gray-700">

    <!-- Card principal - Totalmente responsive -->
    <div
        class="relative overflow-hidden rounded-xl sm:rounded-2xl bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 dark:from-black dark:via-gray-950 dark:to-black shadow-2xl">

        <!-- Patrón de fondo decorativo -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute inset-0"
                style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 24px 24px;">
            </div>
        </div>

        <!-- Glow effect animado -->
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-emerald-500/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-teal-500/20 rounded-full blur-3xl animate-pulse"
            style="animation-delay: 1s;"></div>

        <!-- Contenido -->
        <div class="relative p-3 sm:p-4 space-y-3">

            <!-- Banner FREEMIUM - Esquina superior derecha -->
            <div class="absolute top-2 right-2 z-10">
                <div class="relative group/badge">
                    <!-- Glow effect -->
                    <div
                        class="absolute -inset-1 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-lg blur opacity-40 group-hover/badge:opacity-60 transition-opacity">
                    </div>
                    <!-- Badge -->
                    <div
                        class="relative px-2.5 py-1 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-lg shadow-lg">
                        <span
                            class="text-[9px] sm:text-[10px] font-black text-white tracking-wider uppercase flex items-center space-x-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span>FREE</span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Usuario Section -->
            <div class="flex items-center space-x-2.5 sm:space-x-3">
                <!-- Avatar con anillo gradiente -->
                <div class="relative flex-shrink-0">
                    <!-- Anillo animado -->
                    <svg class="absolute -inset-1 w-14 h-14 sm:w-16 sm:h-16" viewBox="0 0 100 100">
                        <defs>
                            <linearGradient id="avatarGradientFreemium" x1="0%" y1="0%" x2="100%"
                                y2="100%">
                                <stop offset="0%" style="stop-color:#10b981;stop-opacity:1" />
                                <stop offset="50%" style="stop-color:#14b8a6;stop-opacity:1" />
                                <stop offset="100%" style="stop-color:#06b6d4;stop-opacity:1" />
                            </linearGradient>
                        </defs>
                        <circle cx="50" cy="50" r="45" fill="none"
                            stroke="url(#avatarGradientFreemium)" stroke-width="2" opacity="0.5">
                            <animateTransform attributeName="transform" type="rotate" from="0 50 50" to="360 50 50"
                                dur="8s" repeatCount="indefinite" />
                        </circle>
                    </svg>

                    <!-- Avatar -->
                    <div
                        class="relative w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-br from-emerald-500 via-teal-500 to-cyan-500 rounded-full flex items-center justify-center shadow-xl">
                        <span class="text-white font-bold text-base sm:text-lg">
                            LF
                        </span>
                    </div>

                    <!-- Status indicator -->
                    <div
                        class="absolute bottom-0 right-0 w-3.5 h-3.5 sm:w-4 sm:h-4 bg-emerald-500 border-2 border-gray-900 dark:border-black rounded-full">
                        <div class="absolute inset-0 bg-emerald-400 rounded-full animate-ping"></div>
                    </div>
                </div>

                <!-- User info -->
                <div class="flex-1 min-w-0">
                    <div class="flex items-center space-x-1 mb-0.5">
                        <p class="text-sm sm:text-base font-bold text-white truncate">
                            {{ auth()->user()->name }}
                        </p>
                        <!-- Badge estudiante -->
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-emerald-400 flex-shrink-0" fill="currentColor"
                            viewBox="0 0 20 20">
                            <path
                                d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z" />
                        </svg>
                    </div>
                    <p class="text-xs sm:text-sm text-gray-400 truncate">
                        {{ auth()->user()->email }}
                    </p>
                    <!-- Role badge - FREEMIUM -->
                    <span
                        class="inline-flex items-center mt-1 px-2 py-0.5 text-[10px] sm:text-xs font-bold bg-gradient-to-r from-emerald-500/20 to-teal-500/20 text-emerald-300 rounded-full border border-emerald-500/40">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z"
                                clip-rule="evenodd" />
                        </svg>
                        FREEMIUM
                    </span>
                </div>
            </div>

            <!-- Divider con efecto gradiente -->
            <div class="relative h-px">
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-gray-600 to-transparent"></div>
            </div>

            <!-- Academy Branding - Táctil optimizado -->
            <a href="https://www.luisfaxacademy.com" target="_blank" rel="noopener noreferrer"
                class="block group/academy active:scale-95 transition-transform duration-200">

                <div
                    class="relative overflow-hidden rounded-lg sm:rounded-xl bg-gradient-to-r from-gray-800/50 to-gray-700/50 backdrop-blur-sm border border-gray-700/50 hover:border-emerald-500/50 transition-all duration-300">

                    <!-- Shimmer effect on hover -->
                    <div
                        class="absolute inset-0 -translate-x-full group-hover/academy:translate-x-full transition-transform duration-1000 bg-gradient-to-r from-transparent via-white/10 to-transparent">
                    </div>

                    <!-- Content -->
                    <div class="relative flex items-center justify-between p-2.5 sm:p-3">

                        <!-- Logo + Name -->
                        <div class="flex items-center space-x-2 sm:space-x-2.5">
                            <!-- Icon with 3D effect -->
                            <div class="relative">
                                <div
                                    class="absolute inset-0 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-lg blur opacity-50 group-hover/academy:opacity-75 transition-opacity">
                                </div>
                                <div
                                    class="relative w-8 h-8 sm:w-9 sm:h-9 bg-gradient-to-br from-emerald-500 via-teal-500 to-cyan-500 rounded-lg flex items-center justify-center shadow-lg transform group-hover/academy:rotate-12 group-hover/academy:scale-110 transition-all duration-300">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                            </div>

                            <!-- Text -->
                            <div class="flex flex-col leading-tight">
                                <span class="text-xs sm:text-sm font-bold text-white">
                                    LuisFax<span
                                        class="bg-gradient-to-r from-emerald-400 via-teal-400 to-cyan-400 bg-clip-text text-transparent">Academy</span>
                                </span>
                                <span
                                    class="text-[9px] sm:text-[10px] text-emerald-400 font-bold tracking-wide uppercase flex items-center">
                                    <svg class="w-2.5 h-2.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    FREE ACCESS
                                </span>
                            </div>
                        </div>

                        <!-- Arrow with animation -->
                        <div
                            class="flex-shrink-0 w-6 h-6 sm:w-7 sm:h-7 bg-white/5 rounded-lg flex items-center justify-center group-hover/academy:bg-emerald-500/20 transition-colors">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-gray-500 group-hover/academy:text-emerald-400 group-hover/academy:translate-x-0.5 transition-all duration-300"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </div>
                    </div>
                </div>
            </a>

            <!-- CTA Upgrade to Premium (opcional - comentado por defecto) -->

            <button class="w-full group/upgrade active:scale-95 transition-transform duration-200">
                <div
                    class="relative overflow-hidden rounded-lg sm:rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 p-[2px] shadow-lg hover:shadow-xl transition-all duration-300">
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-amber-400 to-orange-400 opacity-0 group-hover/upgrade:opacity-100 transition-opacity blur">
                    </div>
                    <div class="relative bg-gradient-to-r from-amber-500 to-orange-500 rounded-lg p-2.5 sm:p-3">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <svg class="w-5 h-5 text-white animate-pulse" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <span class="text-xs sm:text-sm font-bold text-white">Upgrade to PRO</span>
                            </div>
                            <svg class="w-4 h-4 text-white group-hover/upgrade:translate-x-1 transition-transform"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </div>
                </div>
            </button>


            <!-- Footer info - FREEMIUM status -->
            <div class="flex items-center justify-center space-x-1.5 pt-1">
                <div class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></div>
                <span class="text-[9px] sm:text-[10px] text-gray-500 font-medium tracking-wider uppercase">
                    Free Version
                </span>
                <span class="text-[9px] text-gray-600">•</span>
                <span class="text-[9px] sm:text-[10px] text-emerald-400 font-bold">
                    Full Access
                </span>
            </div>

        </div>
    </div>

</div>

<!-- Estilos adicionales para optimización móvil -->
<style>
    /* Optimización táctil */
    @media (hover: none) {

        .group\/academy:active,
        .group\/upgrade:active {
            transform: scale(0.98);
        }
    }

    /* Mejora de performance en animaciones móviles */
    @media (prefers-reduced-motion: reduce) {
        * {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>
