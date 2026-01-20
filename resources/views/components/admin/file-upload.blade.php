@props([
    'name' => 'file',
    'accept' => '*',
    'multiple' => false,
    'maxSize' => '10MB',
])

<div x-data="fileUpload()" class="w-full">
    <div x-on:drop.prevent="handleDrop($event)" x-on:dragover.prevent="isDragging = true"
        x-on:dragleave.prevent="isDragging = false"
        x-bind:class="isDragging ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-300 dark:border-gray-600'"
        class="relative border-2 border-dashed rounded-xl p-8 text-center transition-colors cursor-pointer hover:border-blue-400 dark:hover:border-blue-500">

        <input type="file" name="{{ $name }}" x-ref="fileInput" x-on:change="handleFileSelect($event)"
            accept="{{ $accept }}" {{ $multiple ? 'multiple' : '' }} class="hidden">

        <div x-on:click="$refs.fileInput.click()" class="space-y-3">
            <div class="mx-auto w-12 h-12 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                <i data-lucide="upload" class="w-6 h-6 text-gray-400"></i>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                    Arrastra archivos aquí o <span class="text-blue-600 dark:text-blue-400">busca</span>
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    Tamaño máximo: {{ $maxSize }}
                </p>
            </div>
        </div>

        <!-- Preview -->
        <div x-show="files.length > 0" class="mt-4 space-y-2">
            <template x-for="(file, index) in files" :key="index">
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex items-center space-x-3 flex-1 min-w-0">
                        <i data-lucide="file" class="w-5 h-5 text-gray-400 flex-shrink-0"></i>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate" x-text="file.name">
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400" x-text="formatFileSize(file.size)"></p>
                        </div>
                    </div>
                    <button type="button" x-on:click="removeFile(index)"
                        class="p-1 text-gray-400 hover:text-red-600 dark:hover:text-red-400 rounded transition-colors">
                        <i data-lucide="x" class="w-4 h-4"></i>
                    </button>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
    function fileUpload() {
        return {
            files: [],
            isDragging: false,

            handleFileSelect(event) {
                this.addFiles(event.target.files);
            },

            handleDrop(event) {
                this.isDragging = false;
                this.addFiles(event.dataTransfer.files);
            },

            addFiles(fileList) {
                const newFiles = Array.from(fileList);
                this.files = {{ $multiple ? '[...this.files, ...newFiles]' : 'newFiles' }};
                lucide.createIcons();
            },

            removeFile(index) {
                this.files.splice(index, 1);
            },

            formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
            }
        }
    }
</script>
