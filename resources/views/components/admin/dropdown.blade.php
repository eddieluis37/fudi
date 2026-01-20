@props([
    'align' => 'right', // left, right
    'width' => '48', // en rem
    'contentClasses' => 'py-1 bg-white dark:bg-gray-800',
])

@php
    $alignmentClasses = $align === 'left' ? 'origin-top-left left-0' : 'origin-top-right right-0';
@endphp

<div x-data="{ open: false }" x-on:click.away="open = false" x-on:close.stop="open = false" class="relative">

    <!-- Trigger -->
    <div x-on:click="open = !open">
        {{ $trigger }}
    </div>

    <!-- Content -->
    <div x-show="open" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute z-50 mt-2 w-{{ $width }} rounded-lg shadow-lg {{ $alignmentClasses }} {{ $contentClasses }} border border-gray-200 dark:border-gray-700"
        style="display: none;">
        {{ $content }}
    </div>
</div>
