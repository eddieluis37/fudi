@props([
    'size' => 'md', // sm, md, lg
    'color' => 'blue',
])

@php
    $sizes = [
        'sm' => 'w-4 h-4',
        'md' => 'w-8 h-8',
        'lg' => 'w-12 h-12',
    ];

    $colors = [
        'blue' => 'border-blue-600',
        'white' => 'border-white',
        'gray' => 'border-gray-600',
    ];
@endphp

<div class="inline-block {{ $sizes[$size] }} {{ $colors[$color] }} border-4 border-t-transparent rounded-full animate-spin"
    role="status" aria-label="Cargando">
    <span class="sr-only">Cargando...</span>
</div>
