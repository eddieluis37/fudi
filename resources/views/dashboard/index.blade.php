@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <!-- Header de página -->
    <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
        <div class="px-4 lg:px-6 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 dark:text-gray-100">Dashboard</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Bienvenido, {{ auth()->user()->name }}
                    </p>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('export') }}"
                        class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600">
                        <span class="flex items-center space-x-2">
                            <i data-lucide="download" class="w-4 h-4"></i>
                            <span>Exportar</span>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenido -->
    <div class="p-4 lg:p-6 space-y-6">

        <!-- Métricas -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
            {{-- <x-admin.stats-card title="Ventas Totales" value="${{ number_format($totalSales, 2) }}" trend="+12.5%"
                icon="dollar-sign" color="blue" />

            <x-admin.stats-card title="Usuarios" value="{{ $usersCount }}" trend="+8.2%" icon="users" color="purple" /> --}}

            <!-- Más tarjetas -->
        </div>

        <!-- Gráficas, tablas, etc. -->
    </div>
@endsection

@push('scripts')
    <script>
        // JavaScript específico de esta vista
    </script>
@endpush
