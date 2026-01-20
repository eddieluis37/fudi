<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Image;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;


#[Layout('layouts.admin')]
class Users extends Component
{
    use WithPagination, WithFileUploads;

    // ========================================
    // PROPIEDADES PÚBLICAS
    // ========================================

    // Campos del formulario
    public $name = '';
    public $email = '';
    public $profile = 'Employee';
    public $password = '';
    public $password_confirmation = '';
    public $photo; // Avatar

    // Modal de cambio de contraseña
    public $new_password = '';
    public $new_password_confirmation = '';
    public $showPasswordModal = false;
    public $userIdForPasswordChange = null;

    // Búsqueda y filtros
    public $search = '';
    public $itemsPerPage = 9;

    // Control de UI
    public $slideOverOpen = false;
    public $isEditMode = false;
    public $selected_id = null;

    // Configuración
    protected $paginationTheme = 'tailwind';

    // ========================================
    // REGLAS DE VALIDACIÓN
    // ========================================

    /**
     * Reglas de validación para crear usuario
     */
    protected function rulesCreate(): array
    {
        return [
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|unique:users,email',
            'profile' => 'required|in:Admin,Employee',
            'password' => [
                'required',
                'string',
                'min:4',
                'confirmed',
                'regex:/[A-Z]/',      // Al menos una mayúscula
                'regex:/[0-9]/',      // Al menos un número
            ],
            'photo' => 'nullable|image|max:2048', // Max 2MB
        ];
    }

    /**
     * Reglas de validación para editar usuario
     */
    protected function rulesUpdate(): array
    {
        return [
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|unique:users,email,' . $this->selected_id,
            'profile' => 'required|in:Admin,Employee',
            'password' => [
                'nullable',
                'string',
                'min:4',
                'confirmed',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
            ],
            'photo' => 'nullable|image|max:2048',
        ];
    }

    /**
     * Reglas para cambio de contraseña
     */
    protected function rulesPassword(): array
    {
        return [
            'new_password' => [
                'required',
                'string',
                'min:4',
                'confirmed',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
            ],
        ];
    }

    /**
     * Mensajes personalizados de validación
     */
    protected $messages = [
        'name.required' => 'El nombre es obligatorio',
        'name.min' => 'El nombre debe tener al menos 3 caracteres',
        'email.required' => 'El email es obligatorio',
        'email.email' => 'El email debe ser válido',
        'email.unique' => 'Este email ya está registrado',
        'profile.required' => 'El perfil es obligatorio',
        'password.required' => 'La contraseña es obligatoria',
        'password.min' => 'La contraseña debe tener al menos 4 caracteres',
        'password.confirmed' => 'Las contraseñas no coinciden',
        'password.regex' => 'La contraseña debe contener al menos una mayúscula y un número',
        'photo.image' => 'El archivo debe ser una imagen',
        'photo.max' => 'La imagen no puede superar 2MB',
        'new_password.required' => 'La nueva contraseña es obligatoria',
        'new_password.min' => 'La contraseña debe tener al menos 4 caracteres',
        'new_password.confirmed' => 'Las contraseñas no coinciden',
        'new_password.regex' => 'La contraseña debe contener al menos una mayúscula y un número',
    ];

    // ========================================
    // COMPUTED PROPERTIES - ESTADÍSTICAS
    // ========================================

    /**
     * Estadísticas del módulo
     */
    #[Computed]
    public function stats(): array
    {
        return [
            'total_users' => User::count(),
            'total_admins' => User::where('profile', 'Admin')->count(),
            'total_employees' => User::where('profile', 'Employee')->count(),
        ];
    }

    // ========================================
    // MÉTODOS DE CICLO DE VIDA
    // ========================================

    /**
     * Resetea la paginación al buscar
     */
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    // ========================================
    // RENDER
    // ========================================

    /**
     * Renderiza el componente
     */
    public function render()
    {
        $users = User::query()
            ->with(['images' => function ($query) {
                $query->latest()->limit(1);
            }])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate($this->itemsPerPage);

        return view('livewire.users', [
            'users' => $users
        ]);
    }

    // ========================================
    // MÉTODOS CRUD
    // ========================================

    /**
     * Abre el formulario para crear usuario
     */
    public function create(): void
    {
        $this->resetForm();
        $this->isEditMode = false;
        $this->slideOverOpen = true;
    }

    /**
     * Abre el formulario para editar usuario
     */
    public function edit(int $id): void
    {
        $user = User::findOrFail($id);

        $this->selected_id = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->profile = $user->profile;
        $this->password = '';
        $this->password_confirmation = '';
        $this->photo = null;

        $this->isEditMode = true;
        $this->slideOverOpen = true;
    }

    /**
     * Guarda o actualiza el usuario
     */
    public function store(): void
    {
        // Validar según el modo
        if ($this->isEditMode) {
            $this->validate($this->rulesUpdate());
        } else {
            $this->validate($this->rulesCreate());
        }

        try {
            if ($this->isEditMode) {
                // Actualizar usuario existente
                $user = User::findOrFail($this->selected_id);

                $user->update([
                    'name' => $this->name,
                    'email' => $this->email,
                    'profile' => $this->profile,
                ]);

                // Actualizar contraseña solo si se proporcionó una nueva
                if (!empty($this->password)) {
                    $user->update([
                        'password' => Hash::make($this->password)
                    ]);
                }

                $message = '✅ Usuario actualizado correctamente';
            } else {
                // Crear nuevo usuario
                $user = User::create([
                    'name' => $this->name,
                    'email' => $this->email,
                    'profile' => $this->profile,
                    'password' => Hash::make($this->password),
                ]);

                $message = '✅ Usuario creado correctamente';
            }

            // Procesar avatar si se subió
            if ($this->photo) {
                $this->processImage($user);
            }

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => $message
            ]);

            $this->closeSlideOver();
        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Elimina un usuario
     */
    public function delete(int $id): void
    {
        try {
            $user = User::findOrFail($id);

            // Prevenir que el usuario se elimine a sí mismo
            if (auth()->id() === $user->id) {
                $this->dispatch('notify', [
                    'type' => 'error',
                    'message' => '❌ No puedes eliminar tu propio usuario'
                ]);
                return;
            }
            // Agregamos esta validación para mantener el demo funcionando
            if (strtolower(trim($user->email)) == 'lfax@code.com') {
                $this->dispatch('notify', [
                    'type' => 'error',
                    'message' => '❌ Usuario protegido, no debes eliminarlo!'
                ]);
                return;
            }

            // Eliminar avatar si existe
            if ($user->images()->exists()) {
                foreach ($user->images as $image) {
                    $this->deletePhysicalImage($image->file);
                    $image->delete();
                }
            }

            $user->delete();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => '✅ Usuario eliminado correctamente'
            ]);
        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Error al eliminar: ' . $e->getMessage()
            ]);
        }
    }

    // ========================================
    // MÉTODOS DE CONTRASEÑA
    // ========================================

    /**
     * Abre el modal para cambiar contraseña
     */
    public function openPasswordModal(int $userId): void
    {
        $this->userIdForPasswordChange = $userId;
        $this->new_password = '';
        $this->new_password_confirmation = '';
        $this->showPasswordModal = true;
    }

    /**
     * Cambia la contraseña del usuario
     */
    public function changePassword(): void
    {
        $this->validate($this->rulesPassword());

        try {
            $user = User::findOrFail($this->userIdForPasswordChange);

            $user->update([
                'password' => Hash::make($this->new_password)
            ]);

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => '✅ Contraseña actualizada correctamente'
            ]);

            $this->closePasswordModal();
        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Error al cambiar contraseña: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Cierra el modal de contraseña
     */
    public function closePasswordModal(): void
    {
        $this->showPasswordModal = false;
        $this->userIdForPasswordChange = null;
        $this->new_password = '';
        $this->new_password_confirmation = '';
        $this->resetValidation();
    }

    // ========================================
    // MÉTODOS DE IMAGEN
    // ========================================

    /**
     * Procesa y guarda el avatar del usuario
     */
    private function processImage(User $user): void
    {
        // Eliminar avatar anterior si existe
        if ($user->images()->exists()) {
            foreach ($user->images as $image) {
                $this->deletePhysicalImage($image->file);
                $image->delete();
            }
        }

        // Generar nombre único
        $fileName = uniqid() . '_' . time() . '.' . $this->photo->extension();

        // Guardar imagen
        $this->photo->storeAs('users', $fileName, 'public');

        // Crear registro en BD
        Image::create([
            'model_id' => $user->id,
            'model_type' => User::class,
            'file' => $fileName
        ]);
    }

    /**
     * Elimina la imagen física del storage
     */
    private function deletePhysicalImage(string $fileName): void
    {
        $path = 'users/' . $fileName;

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    // ========================================
    // MÉTODOS AUXILIARES
    // ========================================

    /**
     * Cierra el slide-over y resetea el formulario
     */
    public function closeSlideOver(): void
    {
        $this->slideOverOpen = false;
        $this->resetForm();
    }

    /**
     * Limpia el campo de búsqueda
     */
    public function clearSearch(): void
    {
        $this->search = '';
        $this->resetPage();
    }

    /**
     * Resetea todos los campos del formulario
     */
    private function resetForm(): void
    {
        $this->reset([
            'selected_id',
            'name',
            'email',
            'profile',
            'password',
            'password_confirmation',
            'photo',
            'isEditMode'
        ]);
        $this->resetValidation();
    }
}
