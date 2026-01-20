@if ($showAssignPermissionsModal)
    <div class="fixed inset-0 z-50 overflow-y-auto">
        {{-- Backdrop --}}
        <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm"></div>

        {{-- Modal --}}
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div
                class="relative bg-white dark:bg-slate-900 rounded-2xl shadow-2xl w-full max-w-3xl transform transition-all">

                @php
                    $role = \Spatie\Permission\Models\Role::find($assigningRoleId);
                @endphp

                {{-- Header --}}
                <div class="bg-gradient-to-r from-purple-600 via-pink-600 to-orange-600 rounded-t-2xl px-6 py-4">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                                <i data-lucide="key" class="w-6 h-6 text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-black text-white">Asignar Permisos</h3>
                                <p class="text-white/80 text-sm">Rol: <span
                                        class="font-bold">{{ $role->name ?? '' }}</span></p>
                            </div>
                        </div>
                        <button wire:click="closeAssignPermissionsModal"
                            class="w-10 h-10 bg-white/20 hover:bg-white/30 rounded-xl flex items-center justify-center transition-colors">
                            <i data-lucide="x" class="w-6 h-6 text-white"></i>
                        </button>
                    </div>

                    {{-- Contador y Toggle Global --}}
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span
                                class="px-3 py-1 bg-white/20 rounded-full text-white text-sm font-bold backdrop-blur-sm">
                                {{ count($selectedPermissions) }} de {{ \Spatie\Permission\Models\Permission::count() }}
                                seleccionados
                            </span>
                        </div>

                        {{-- Toggle TODOS los permisos --}}
                        <button wire:click="toggleAllPermissions"
                            class="flex items-center gap-2 px-4 py-2 bg-white/20 hover:bg-white/30 rounded-xl backdrop-blur-sm transition-all">
                            <span class="text-white text-sm font-bold">
                                {{ count($selectedPermissions) === \Spatie\Permission\Models\Permission::count() ? 'Deseleccionar' : 'Seleccionar' }}
                                Todos
                            </span>
                            <div
                                class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors
                                    {{ count($selectedPermissions) === \Spatie\Permission\Models\Permission::count() ? 'bg-green-500' : 'bg-white/40' }}">
                                <span
                                    class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform
                                        {{ count($selectedPermissions) === \Spatie\Permission\Models\Permission::count() ? 'translate-x-6' : 'translate-x-1' }}"></span>
                            </div>
                        </button>
                    </div>
                </div>

                {{-- Body con scroll --}}
                <div class="p-6 max-h-[60vh] overflow-y-auto">
                    <div class="space-y-4">
                        @foreach ($this->modules as $module => $moduleConfig)
                            @php
                                $modulePermissions = array_keys($moduleConfig['permissions']);
                                $isModuleFullySelected = $this->isModuleFullySelected($module);
                                $moduleSelectedCount = count(
                                    array_intersect($this->selectedPermissions, $modulePermissions),
                                );
                            @endphp

                            <div
                                class="border-2 border-slate-200 dark:border-slate-700 rounded-xl overflow-hidden
                                    {{ $isModuleFullySelected ? 'border-green-500 dark:border-green-500' : '' }}">

                                {{-- Header del módulo con Toggle --}}
                                <div class="bg-gradient-to-r from-slate-50 to-slate-100 dark:from-slate-800 dark:to-slate-700 px-4 py-3 flex items-center justify-between cursor-pointer"
                                    wire:click="toggleModulePermissions('{{ $module }}')">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 bg-white dark:bg-slate-900 rounded-xl flex items-center justify-center shadow-sm">
                                            <i data-lucide="{{ $moduleConfig['icon'] }}"
                                                class="w-5 h-5 {{ $isModuleFullySelected ? 'text-green-600 dark:text-green-400' : 'text-purple-600 dark:text-purple-400' }}"></i>
                                        </div>
                                        <div>
                                            <h4
                                                class="font-bold text-slate-900 dark:text-white flex items-center gap-2">
                                                {{ $moduleConfig['label'] }}
                                                @if ($isModuleFullySelected)
                                                    <i data-lucide="check-circle"
                                                        class="w-4 h-4 text-green-600 dark:text-green-400"></i>
                                                @endif
                                            </h4>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                                {{ $moduleSelectedCount }} de {{ count($modulePermissions) }}
                                                seleccionados
                                            </p>
                                        </div>
                                    </div>

                                    {{-- Toggle Switch del Módulo --}}
                                    <div
                                        class="relative inline-flex h-7 w-12 items-center rounded-full transition-colors
                                            {{ $isModuleFullySelected ? 'bg-green-500' : 'bg-slate-300 dark:bg-slate-600' }}">
                                        <span
                                            class="inline-block h-5 w-5 transform rounded-full bg-white transition-transform shadow-md
                                                {{ $isModuleFullySelected ? 'translate-x-6' : 'translate-x-1' }}"></span>
                                    </div>
                                </div>

                                {{-- Lista de permisos del módulo --}}
                                <div class="divide-y divide-slate-200 dark:divide-slate-700">
                                    @foreach ($moduleConfig['permissions'] as $permission => $label)
                                        @php
                                            $isSelected = in_array($permission, $selectedPermissions);
                                        @endphp

                                        <div wire:click="togglePermission('{{ $permission }}')"
                                            class="px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors cursor-pointer flex items-center justify-between
                                                 {{ $isSelected ? 'bg-green-50 dark:bg-green-900/20' : '' }}">
                                            <div class="flex items-center gap-3">
                                                {{-- Icono del permiso --}}
                                                <div
                                                    class="w-8 h-8 rounded-lg flex items-center justify-center
                                                        {{ $isSelected ? 'bg-green-100 dark:bg-green-900/40' : 'bg-slate-100 dark:bg-slate-700' }}">
                                                    <i data-lucide="{{ $this->getPermissionIcon($permission) }}"
                                                        class="w-4 h-4 {{ $isSelected ? 'text-green-600 dark:text-green-400' : 'text-slate-600 dark:text-slate-400' }}"></i>
                                                </div>

                                                <div>
                                                    <p
                                                        class="font-semibold {{ $isSelected ? 'text-green-900 dark:text-green-100' : 'text-slate-900 dark:text-white' }}">
                                                        {{ $label }}
                                                    </p>
                                                    <p
                                                        class="text-xs {{ $isSelected ? 'text-green-700 dark:text-green-300' : 'text-slate-500 dark:text-slate-400' }}">
                                                        {{ $permission }}
                                                    </p>
                                                </div>
                                            </div>

                                            {{-- Toggle Switch Individual --}}
                                            <div
                                                class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors
                                                    {{ $isSelected ? 'bg-green-500' : 'bg-slate-300 dark:bg-slate-600' }}">
                                                <span
                                                    class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform
                                                        {{ $isSelected ? 'translate-x-6' : 'translate-x-1' }}"></span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Footer --}}
                <div
                    class="px-6 py-4 bg-slate-50 dark:bg-slate-800 rounded-b-2xl flex items-center justify-between gap-4 border-t border-slate-200 dark:border-slate-700">
                    <div class="text-sm text-slate-600 dark:text-slate-400">
                        <i data-lucide="info" class="w-4 h-4 inline mr-1"></i>
                        Click en el módulo para seleccionar/deseleccionar todos sus permisos
                    </div>

                    <div class="flex gap-3">
                        <button wire:click="closeAssignPermissionsModal"
                            class="h-12 px-6 bg-white dark:bg-slate-700 hover:bg-slate-100 dark:hover:bg-slate-600 border-2 border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 font-bold rounded-xl transition-all">
                            Cancelar
                        </button>
                        <button wire:click="savePermissionsToRole" wire:loading.attr="disabled"
                            class="h-12 px-6 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 disabled:opacity-50 text-white font-bold rounded-xl transition-all flex items-center justify-center gap-2 shadow-lg">
                            <span wire:loading.remove wire:target="savePermissionsToRole"
                                class="flex items-center gap-2">
                                <i data-lucide="check-circle" class="w-5 h-5"></i>
                                Guardar Permisos
                            </span>
                            <span wire:loading wire:target="savePermissionsToRole" class="flex items-center gap-2">
                                <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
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
    </div>
@endif

{{-- Continúa en la siguiente parte con el modal de asignar roles a usuarios... --}}
