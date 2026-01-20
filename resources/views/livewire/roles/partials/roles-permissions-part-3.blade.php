@if ($showRoleModal)
    <div class="fixed inset-0 z-50 overflow-y-auto">
        {{-- Backdrop --}}
        <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm" wire:click="closeRoleModal"></div>

        {{-- Modal --}}
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div class="relative bg-white dark:bg-slate-900 rounded-2xl shadow-2xl w-full max-w-md transform transition-all"
                x-data x-init="$el.querySelector('input').focus()">

                {{-- Header --}}
                <div
                    class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-t-2xl px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                            <i data-lucide="shield" class="w-5 h-5 text-white"></i>
                        </div>
                        <h3 class="text-xl font-black text-white">
                            {{ $editingRoleId ? 'Editar Rol' : 'Crear Rol' }}
                        </h3>
                    </div>
                    <button wire:click="closeRoleModal"
                        class="w-8 h-8 bg-white/20 hover:bg-white/30 rounded-lg flex items-center justify-center transition-colors">
                        <i data-lucide="x" class="w-5 h-5 text-white"></i>
                    </button>
                </div>

                {{-- Body --}}
                <div class="p-6 space-y-4">
                    {{-- Nombre del rol --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                            Nombre del Rol *
                        </label>
                        <input type="text" wire:model="roleName" placeholder="Ej: Supervisor"
                            class="w-full h-12 px-4 border-2 border-slate-300 dark:border-slate-600 rounded-xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200 dark:bg-slate-800 dark:text-white transition-all"
                            @keydown.enter="$wire.saveRole()">
                        @error('roleName')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Descripción (opcional) --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                            Descripción (opcional)
                        </label>
                        <textarea wire:model="roleDescription" rows="3" placeholder="Describe las responsabilidades de este rol..."
                            class="w-full px-4 py-3 border-2 border-slate-300 dark:border-slate-600 rounded-xl focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200 dark:bg-slate-800 dark:text-white transition-all resize-none"></textarea>
                    </div>

                    {{-- Info --}}
                    <div
                        class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-xl p-4">
                        <p class="text-sm text-blue-800 dark:text-blue-300">
                            <i data-lucide="info" class="w-4 h-4 inline mr-1"></i>
                            Después de crear el rol, podrás asignarle permisos específicos.
                        </p>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="px-6 py-4 bg-slate-50 dark:bg-slate-800 rounded-b-2xl flex gap-3">
                    <button wire:click="closeRoleModal"
                        class="flex-1 h-12 px-4 bg-white dark:bg-slate-700 hover:bg-slate-100 dark:hover:bg-slate-600 border-2 border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 font-bold rounded-xl transition-all">
                        Cancelar
                    </button>
                    <button wire:click="saveRole" wire:loading.attr="disabled"
                        class="flex-1 h-12 px-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 disabled:opacity-50 text-white font-bold rounded-xl transition-all flex items-center justify-center gap-2">
                        <span wire:loading.remove wire:target="saveRole">
                            {{ $editingRoleId ? 'Actualizar' : 'Crear Rol' }}
                        </span>
                        <span wire:loading wire:target="saveRole" class="flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            Guardando...
                        </span>
                    </button>
                </div>

            </div>
        </div>
    </div>
@endif

{{-- ========================================
         MODAL: CREAR/EDITAR PERMISO
    ======================================== --}}
@if ($showPermissionModal)
    <div class="fixed inset-0 z-50 overflow-y-auto">
        {{-- Backdrop --}}
        <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm" wire:click="closePermissionModal"></div>

        {{-- Modal --}}
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div class="relative bg-white dark:bg-slate-900 rounded-2xl shadow-2xl w-full max-w-md transform transition-all"
                x-data x-init="$el.querySelector('input').focus()">

                {{-- Header --}}
                <div
                    class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-t-2xl px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                            <i data-lucide="key" class="w-5 h-5 text-white"></i>
                        </div>
                        <h3 class="text-xl font-black text-white">
                            {{ $editingPermissionId ? 'Editar Permiso' : 'Crear Permiso' }}
                        </h3>
                    </div>
                    <button wire:click="closePermissionModal"
                        class="w-8 h-8 bg-white/20 hover:bg-white/30 rounded-lg flex items-center justify-center transition-colors">
                        <i data-lucide="x" class="w-5 h-5 text-white"></i>
                    </button>
                </div>

                {{-- Body --}}
                <div class="p-6 space-y-4">
                    {{-- Nombre del permiso --}}
                    <div>
                        <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">
                            Nombre del Permiso *
                        </label>
                        <input type="text" wire:model="permissionName" placeholder="Ej: view-invoices"
                            class="w-full h-12 px-4 border-2 border-slate-300 dark:border-slate-600 rounded-xl focus:border-purple-500 focus:ring-4 focus:ring-purple-200 dark:bg-slate-800 dark:text-white transition-all"
                            @keydown.enter="$wire.savePermission()">
                        @error('permissionName')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                            Usa el formato: acción-recurso (Ej: create-products, view-reports)
                        </p>
                    </div>

                    {{-- Info --}}
                    <div
                        class="bg-purple-50 dark:bg-purple-900/20 border border-purple-200 dark:border-purple-800 rounded-xl p-4">
                        <p class="text-sm text-purple-800 dark:text-purple-300">
                            <i data-lucide="info" class="w-4 h-4 inline mr-1"></i>
                            Los permisos se agrupan automáticamente por el nombre del recurso.
                        </p>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="px-6 py-4 bg-slate-50 dark:bg-slate-800 rounded-b-2xl flex gap-3">
                    <button wire:click="closePermissionModal"
                        class="flex-1 h-12 px-4 bg-white dark:bg-slate-700 hover:bg-slate-100 dark:hover:bg-slate-600 border-2 border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 font-bold rounded-xl transition-all">
                        Cancelar
                    </button>
                    <button wire:click="savePermission" wire:loading.attr="disabled"
                        class="flex-1 h-12 px-4 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 disabled:opacity-50 text-white font-bold rounded-xl transition-all flex items-center justify-center gap-2">
                        <span wire:loading.remove wire:target="savePermission">
                            {{ $editingPermissionId ? 'Actualizar' : 'Crear Permiso' }}
                        </span>
                        <span wire:loading wire:target="savePermission" class="flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            Guardando...
                        </span>
                    </button>
                </div>

            </div>
        </div>
    </div>
@endif

{{-- Continúa en la siguiente parte con los modales de asignación... --}}
