@props(['index'])

<div x-show="activeTab === {{ $index }}" x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
    {{ $slot }}
</div>
