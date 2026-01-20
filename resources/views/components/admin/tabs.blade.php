@props(['active' => 1])

<div x-data="{ activeTab: {{ $active }} }">
    <!-- Tab Navigation -->
    <div class="border-b border-gray-200 dark:border-gray-700">
        <nav class="flex space-x-8 px-6" aria-label="Tabs">
            {{ $tabs }}
        </nav>
    </div>

    <!-- Tab Panels -->
    <div class="p-6">
        {{ $panels }}
    </div>
</div>
