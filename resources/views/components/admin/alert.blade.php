@props([
    'type' => 'info', // success, error, warning, info
    'dismissible' => false,
])

@php
    $styles = [
        'success' =>
            'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800 text-green-800 dark:text-green-200',
        'error' => 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800 text-red-800 dark:text-red-200',
        'warning' =>
            'bg-yellow-50 dark:bg-yellow-900/20 border-yellow-200 dark:border-yellow-800 text-yellow-800 dark:text-yellow-200',
        'info' =>
            'bg-blue-50 dark:bg-blue-900/20 border-blue-200 dark:border-blue-800 text-blue-800 dark:text-blue-200',
    ];

    $icons = [
        'success' => 'check-circle',
        'error' => 'x-circle',
        'warning' => 'alert-triangle',
        'info' => 'info',
    ];

    $style = $styles[$type] ?? $styles['info'];
    $icon = $icons[$type] ?? $icons['info'];
@endphp

<div x-data="{ show: true }" x-show="show" x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 transform scale-90" x-transition:enter-end="opacity-100 transform scale-100"
    x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 transform scale-100"
    x-transition:leave-end="opacity-0 transform scale-90"
    class="flex items-start space-x-3 p-4 rounded-lg border {{ $style }}" role="alert">

    <i data-lucide="{{ $icon }}" class="w-5 h-5 flex-shrink-0 mt-0.5"></i>

    <div class="flex-1">
        {{ $slot }}
    </div>

    @if ($dismissible)
        <button x-on:click="show = false"
            class="p-1 rounded-lg hover:bg-white/50 dark:hover:bg-black/20 transition-colors">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    @endif
</div>
