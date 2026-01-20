<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - FuDI</title>

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    {{-- <link rel="stylesheet" href="{{ asset('kioskboard-2.3.0.min.css') }}" /> --}}

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @stack('styles')
</head>

<body class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200 font-sans antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- Sidebar -->
        @include('components.admin.sidebar')

        <!-- Overlay móvil -->
        <div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-30 lg:hidden hidden"></div>

        <!-- Contenido principal -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- Navbar -->
            @include('components.admin.navbar')

            <!-- Contenido de página -->
            <main class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
                {{-- @yield('content') --}}
                {{ $slot }}
            </main>

            <!-- Footer -->
            @include('components.admin.footer')
        </div>
    </div>

    {{-- <script src="{{ asset('js/kioskboard-aio-2.3.0.min.js') }}"></script> --}}
    @stack('scripts')

    <script>
        // Inicializar iconos
        lucide.createIcons();

        // Toggle sidebar móvil
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const openBtn = document.getElementById('openSidebar');
        const closeBtn = document.getElementById('closeSidebar');

        openBtn?.addEventListener('click', () => {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        });

        [closeBtn, overlay].forEach(el => {
            el?.addEventListener('click', () => {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            });
        });

        // Toggle modo oscuro
        const themeToggle = document.getElementById('themeToggle');
        const html = document.documentElement;
        const savedTheme = localStorage.getItem('theme') || 'light';

        if (savedTheme === 'dark') html.classList.add('dark');

        themeToggle?.addEventListener('click', () => {
            html.classList.toggle('dark');
            localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
            lucide.createIcons();
        });
    </script>
</body>

</html>
