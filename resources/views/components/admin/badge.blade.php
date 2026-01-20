@props([
    'color' => 'blue', // blue, green, red, yellow, purple, gray
    'size' => 'md', // sm, md, lg
    'dot' => false,
])

@php
    $colors = [
        'blue' => 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400',
        'green' => 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400',
        'red' => 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400',
        'yellow' => 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400',
        'purple' => 'bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400',
        'gray' => 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300',
    ];

    $sizes = [
        'sm' => 'px-2 py-0.5 text-xs',
        'md' => 'px-3 py-1 text-sm',
        'lg' => 'px-4 py-1.5 text-base',
    ];

    $dotColors = [
        'blue' => 'bg-blue-500',
        'green' => 'bg-green-500',
        'red' => 'bg-red-500',
        'yellow' => 'bg-yellow-500',
        'purple' => 'bg-purple-500',
        'gray' => 'bg-gray-500',
    ];
@endphp

<span class="inline-flex items-center {{ $colors[$color] }} {{ $sizes[$size] }} font-semibold rounded-full">
    @if ($dot)
        <span class="w-2 h-2 {{ $dotColors[$color] }} rounded-full mr-1.5"></span>
    @endif
    {{ $slot }}
</span>
