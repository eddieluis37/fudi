<aside id="sidebar"
    class="fixed lg:sticky top-0 left-0 z-[9999] w-64 h-screen bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 transition-transform -translate-x-full lg:translate-x-0">

    <!-- Logo -->
    <div class="flex items-center justify-between h-16 px-6 border-b border-gray-200 dark:border-gray-700">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
            <div
                class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                <i data-lucide="layout-dashboard" class="w-5 h-5 text-white"></i>
            </div>
            <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                FUDI
            </span>
        </a>
        <button id="closeSidebar" class="lg:hidden p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    </div>

    <!-- Navegación -->
    <nav class="flex-1 overflow-y-auto p-4 space-y-2">
        {{-- <a href="#"
            class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }} transition-colors">
            <i data-lucide="activity" class="w-5 h-5"></i>
            <span>Dashboard</span>
        </a> 
        --}}


        <a href="{{ route('categories') }}"
            class="flex items-center justify-between px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
            <div class="flex items-center space-x-3">
                <i data-lucide="users" class="w-5 h-5"></i>
                <span>Categories</span>
            </div>
        </a>

        <!-- Productos -->
        <a href="{{ route('products') }}"
            class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
            <i data-lucide="package" class="w-5 h-5"></i>
            <span>Products</span>
        </a>

        <!-- Ventas -->
        <a href="{{ route('sales') }}"
            class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
            <i data-lucide="shopping-cart" class="w-5 h-5"></i>
            <span>POS</span>
        </a>


        <!-- Clientes con badge -->
        <a href="{{ route('customers') }}"
            class="flex items-center justify-between px-4 py-3 rounded-lg {{ request()->routeIs('customers.*') ? 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }} transition-colors">
            <div class="flex items-center space-x-3">
                <i data-lucide="user-circle" class="w-5 h-5"></i>
                <span>Customers</span>
            </div>
        </a>


        <!-- Divisor -->
        <div class="pt-4 pb-2">
            <p class="px-4 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">
                Reports</p>
        </div>
        <!-- sales report -->
        <a href="{{ route('sales.report') }}"
            class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('sales.report*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }} transition-colors">
            <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
            <span>Sales</span>
        </a>
        <a href="{{ route('cash-session.history') }}"
            class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('cash-session.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }} transition-colors">
            <i data-lucide="banknote" class="w-5 h-5"></i>
            <span>Cash Session</span>
        </a>




        <!-- Divisor -->
        <div class="pt-4 pb-2">
            <p class="px-4 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">
                Configuration</p>
        </div>

        <!-- Usuarios con badge -->
        <a href="{{ route('users') }}"
            class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('users.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }} transition-colors">
            <i data-lucide="users" class="w-5 h-5"></i>
            <span>Users</span>
        </a>

        <!-- Mensajes con badge -->
        <a href="{{ route('system.reset') }}"
            class="flex items-center justify-between px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
            <div class="flex items-center space-x-3">
                <i data-lucide="settings" class="w-5 h-5"></i>
                <span>System</span>
            </div>
        </a>
        {{-- Enlace en el menú --}}
        {{-- @can('view-roles') --}}
        <a href="{{ route('roles.permissions.manager') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all
       {{ request()->routeIs('roles.permissions.manager')
           ? 'bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400'
           : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
            <i data-lucide="shield" class="w-5 h-5"></i>
            <span class="font-semibold">Roles y Permisos</span>
        </a>
        {{-- @endcan --}}


        <!-- Más enlaces aquí -->
    </nav>

    <!-- branding -->
    @include('components.branding')

</aside>
