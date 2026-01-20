@props(['index', 'title'])

<button x-on:click="activeTab = {{ $index }}"
    x-bind:class="activeTab === {{ $index }} ? 'border-blue-500 text-blue-600 dark:text-blue-400' :
        'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600'"
    class="py-4 px-1 border-b-2 font-medium text-sm transition-colors">
    {{ $title }}
</button>
