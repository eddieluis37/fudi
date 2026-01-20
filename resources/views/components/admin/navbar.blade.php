<header class="sticky-header bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
    <div class="flex items-center justify-between h-16 px-4 lg:px-6">

        <div class="flex items-center space-x-4 flex-1">
            <button id="openSidebar" class="lg:hidden p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>

            <div class="hidden md:flex items-center flex-1 max-w-md relative z-10">
                <form method="GET" class="w-full">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <i data-lucide="search" class="w-5 h-5 text-gray-400"></i>
                        </div>
                        <input type="search" name="q"
                            class="w-full pl-10 pr-4 py-2 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="Buscar...">
                    </div>
                </form>
            </div>
        </div>

        <div class="flex items-center space-x-2 lg:space-x-4">

            <a href="{{ route('cash-session.open') }}" title='Cierre de Caja'
                class="relative p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700" title="Cerrar Caja">
                <i data-lucide="lock-keyhole-open" class="w-5 h-5"></i>
            </a>
            <a href="{{ route('cash-session.close') }}" title='Cierre de Caja'
                class="relative p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700" title="Cerrar Caja">
                <i data-lucide="calculator" class="w-5 h-5"></i>
            </a>

            <button id="themeToggle" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                <i data-lucide="sun" class="w-5 h-5 dark:hidden"></i>
                <i data-lucide="moon" class="w-5 h-5 hidden dark:block"></i>
            </button>



            <a href="#" class="relative p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                <i data-lucide="bell" class="w-5 h-5"></i>
            </a>

            <div class="relative z-dropdown" x-data="{ open: false }" @click.away="open = false">
                <button @click="open = !open"
                    class="flex items-center space-x-2 p-1 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <div
                        class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-sm font-semibold">
                        {{ substr(auth()->user()->name, 0, 2) }}
                    </div>
                    <i data-lucide="chevron-down" class="w-4 h-4 hidden lg:block transition-transform"
                        :class="{ 'rotate-180': open }"></i>
                </button>

                <div x-show="open" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="dropdown-menu right-0 mt-2 w-56 bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 py-1"
                    style="display: none;">

                    <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700">
                        <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate">
                            {{ auth()->user()->email }}
                        </p>
                    </div>

                    <a href="{{ route('profile.edit') }}"
                        class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                        <i data-lucide="user" class="w-4 h-4"></i>
                        <span>Mi Perfil</span>
                    </a>

                    <a href="{{ route('profile.edit') }}"
                        class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                        <i data-lucide="settings" class="w-4 h-4"></i>
                        <span>Configuración</span>
                    </a>

                    <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="flex items-center space-x-3 w-full px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors text-left">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            <span>Cerrar Sesión</span>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</header>
