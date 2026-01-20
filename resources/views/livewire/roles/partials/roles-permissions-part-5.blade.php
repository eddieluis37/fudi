{{-- ========================================
     MODAL: ASIGNAR ROLES A USUARIO
======================================== --}}
@if ($showAssignRolesModal)
    <div class="fixed inset-0 z-50 overflow-y-auto">
        {{-- Backdrop --}}
        <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm"></div>

        {{-- Modal --}}
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div
                class="relative bg-white dark:bg-slate-900 rounded-2xl shadow-2xl w-full max-w-lg transform transition-all">

                @php
                    $user = \App\Models\User::find($assigningUserId);
                @endphp

                {{-- Header --}}
                <div class="bg-gradient-to-r from-pink-600 to-orange-600 rounded-t-2xl px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm">
                                <i data-lucide="user-check" class="w-6 h-6 text-white"></i>
                            </div>
                            <div>
                                <h3 class="text-2xl font-black text-white">Asignar Roles</h3>
                                <p class="text-white/80 text-sm">Usuario: <span
                                        class="font-bold">{{ $user->name ?? '' }}</span></p>
                            </div>
                        </div>
                        <button wire:click="closeAssignRolesModal"
                            class="w-10 h-10 bg-white/20 hover:bg-white/30 rounded-xl flex items-center justify-center transition-colors">
                            <i data-lucide="x" class="w-6 h-6 text-white"></i>
                        </button>
                    </div>
                </div>

                {{-- Body --}}
                <div class="p-6">
                    <div class="space-y-3">
                        @foreach (\Spatie\Permission\Models\Role::all() as $role)
                            @php
                                $isSelected = in_array($role->name, $selectedRoles);
                            @endphp

                            <div wire:click="toggleRole('{{ $role->name }}')"
                                class="p-4 border-2 rounded-xl cursor-pointer transition-all
                                     {{ $isSelected
                                         ? 'border-green-500 bg-green-50 dark:bg-green-900/20'
                                         : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600' }}">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        {{-- Icono del rol --}}
                                        <div
                                            class="w-12 h-12 rounded-xl flex items-center justify-center
                                                {{ $role->name === 'Admin' ? 'bg-indigo-100 dark:bg-indigo-900/30' : '' }}
                                                {{ $role->name === 'Manager' ? 'bg-purple-100 dark:bg-purple-900/30' : '' }}
                                                {{ $role->name === 'Cashier' ? 'bg-blue-100 dark:bg-blue-900/30' : '' }}
                                                {{ !in_array($role->name, ['Admin', 'Manager', 'Cashier']) ? 'bg-slate-100 dark:bg-slate-700' : '' }}">
                                            <i data-lucide="shield"
                                                class="w-6 h-6
                                                    {{ $role->name === 'Admin' ? 'text-indigo-600 dark:text-indigo-400' : '' }}
                                                    {{ $role->name === 'Manager' ? 'text-purple-600 dark:text-purple-400' : '' }}
                                                    {{ $role->name === 'Cashier' ? 'text-blue-600 dark:text-blue-400' : '' }}
                                                    {{ !in_array($role->name, ['Admin', 'Manager', 'Cashier']) ? 'text-slate-600 dark:text-slate-400' : '' }}"></i>
                                        </div>

                                        <div>
                                            <p
                                                class="font-bold {{ $isSelected ? 'text-green-900 dark:text-green-100' : 'text-slate-900 dark:text-white' }}">
                                                {{ $role->name }}
                                            </p>
                                            <p
                                                class="text-sm {{ $isSelected ? 'text-green-700 dark:text-green-300' : 'text-slate-500 dark:text-slate-400' }}">
                                                {{ $role->permissions()->count() }} permisos asignados
                                            </p>
                                        </div>
                                    </div>

                                    {{-- Checkbox visual --}}
                                    <div
                                        class="w-6 h-6 rounded-lg border-2 flex items-center justify-center transition-all
                                            {{ $isSelected ? 'bg-green-500 border-green-500' : 'border-slate-300 dark:border-slate-600' }}">
                                        @if ($isSelected)
                                            <i data-lucide="check" class="w-4 h-4 text-white"></i>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Info --}}
                    <div
                        class="mt-6 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-xl p-4">
                        <p class="text-sm text-blue-800 dark:text-blue-300">
                            <i data-lucide="info" class="w-4 h-4 inline mr-1"></i>
                            Puedes asignar múltiples roles a un usuario. Los permisos se acumulan.
                        </p>
                    </div>
                </div>

                {{-- Footer --}}
                <div
                    class="px-6 py-4 bg-slate-50 dark:bg-slate-800 rounded-b-2xl flex gap-3 border-t border-slate-200 dark:border-slate-700">
                    <button wire:click="closeAssignRolesModal"
                        class="flex-1 h-12 px-4 bg-white dark:bg-slate-700 hover:bg-slate-100 dark:hover:bg-slate-600 border-2 border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 font-bold rounded-xl transition-all">
                        Cancelar
                    </button>
                    <button wire:click="saveRolesToUser" wire:loading.attr="disabled"
                        class="flex-1 h-12 px-4 bg-gradient-to-r from-pink-600 to-orange-600 hover:from-pink-700 hover:to-orange-700 disabled:opacity-50 text-white font-bold rounded-xl transition-all flex items-center justify-center gap-2 shadow-lg">
                        <span wire:loading.remove wire:target="saveRolesToUser" class="flex items-center gap-2">
                            <i data-lucide="check-circle" class="w-5 h-5"></i>
                            Guardar Roles
                        </span>
                        <span wire:loading wire:target="saveRolesToUser" class="flex items-center gap-2">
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
         INICIALIZACIÓN DE LUCIDE ICONS
    ======================================== --}}
{{-- @push('scripts')
    <script>
        document.addEventListener('livewire:navigated', () => {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });

        // Reinicializar iconos después de updates de Livewire
        Livewire.hook('morph.updated', () => {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
@endpush --}}
