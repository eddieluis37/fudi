@props(['title', 'value', 'trend' => null, 'icon' => 'activity', 'color' => 'blue'])

@php
    $colors = [
        'blue' => 'from-blue-500 to-blue-600',
        'purple' => 'from-purple-500 to-purple-600',
        'green' => 'from-green-500 to-green-600',
        'orange' => 'from-orange-500 to-orange-600',
    ];
    $gradientColor = $colors[$color] ?? $colors['blue'];
@endphp

<div
    class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover:shadow-md transition-shadow">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $title }}</p>
            <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $value }}</p>
            @if ($trend)
                <p
                    class="mt-2 text-sm {{ Str::startsWith($trend, '+') ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }} flex items-center">
                    <i data-lucide="{{ Str::startsWith($trend, '+') ? 'trending-up' : 'trending-down' }}"
                        class="w-4 h-4 mr-1"></i>
                    {{ $trend }} este mes
                </p>
            @endif
        </div>
        <div class="w-12 h-12 bg-gradient-to-br {{ $gradientColor }} rounded-lg flex items-center justify-center">
            <i data-lucide="{{ $icon }}" class="w-6 h-6 text-white"></i>
        </div>
    </div>
</div>
