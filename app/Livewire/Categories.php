<?php

namespace App\Livewire;

use App\Models\Image;
use Livewire\Component;
use App\Models\Category;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image as ImageIntervention;

class Categories extends Component
{
    use WithPagination, WithFileUploads;

    // ========================================
    // PROPIEDADES PÚBLICAS
    // ========================================

    // Datos del formulario
    public $name = '';
    public $selected_id = 0;
    public $photo;

    // Control de UI
    public $slideOverOpen = false;
    public $search = '';
    public $isEditMode = false;

    // Configuración
    protected $paginationTheme = 'tailwind';
    private $itemsPerPage = 6;

    // ========================================
    // LISTENERS DE EVENTOS
    // ========================================

    protected $listeners = [
        'categoryDeleted' => 'handleCategoryDeleted',
        'updateCategoryOrder' => 'updateOrder',
        'refreshComponent' => '$refresh'
    ];

    // ========================================
    // REGLAS DE VALIDACIÓN
    // ========================================

    protected function rules()
    {
        return [
            'name' => 'required|min:3|max:50|unique:categories,name,' . $this->selected_id,
            'photo' => $this->selected_id > 0 ? 'nullable|image|max:2048' : 'required|image|max:2048'
        ];
    }

    protected $messages = [
        'name.required' => 'El nombre es obligatorio',
        'name.min' => 'El nombre debe tener al menos 3 caracteres',
        'name.max' => 'El nombre no puede exceder 50 caracteres',
        'name.unique' => 'Esta categoría ya existe',
        'photo.required' => 'La imagen es obligatoria',
        'photo.image' => 'El archivo debe ser una imagen válida',
        'photo.max' => 'La imagen no puede pesar más de 2MB'
    ];

    // ========================================
    // COMPUTED PROPERTIES
    // ========================================

    /**
     * Obtiene estadísticas generales del sistema
     */
    public function getStatsProperty()
    {
        return [
            'total_categories' => Category::count(),
            'total_products' => DB::table('products')->count(),
            'categories_with_products' => Category::has('products')->count(),
            'categories_without_products' => Category::doesntHave('products')->count(),
        ];
    }

    // ========================================
    // MÉTODOS DE BÚSQUEDA Y ACTUALIZACIÓN
    // ========================================

    /**
     * Actualiza la búsqueda en tiempo real
     */
    public function updatedSearch()
    {
        $this->resetPage();
    }

    /**
     * Resetea los valores de búsqueda
     */
    public function clearSearch()
    {
        $this->search = '';
        $this->resetPage();
    }

    // ========================================
    // RENDER PRINCIPAL
    // ========================================
    #[Layout('layouts.admin')]
    public function render()
    {
        // Query optimizada con eager loading
        $categories = Category::query()
            ->with(['images', 'products']) // Eager loading para prevenir queries N+1
            ->withCount('products') // Cuenta de productos sin cargar todos
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->orderBy('order', 'asc') // Orden personalizado
            ->orderBy('name', 'asc')  // Orden alfabético secundario
            ->paginate($this->itemsPerPage);

        return view('livewire.categories', [
            'categories' => $categories
        ]);
    }

    // ========================================
    // CRUD: CREATE
    // ========================================

    /**
     * Abre el panel para crear nueva categoría
     */
    public function create()
    {
        $this->resetForm();
        $this->isEditMode = false;
        $this->slideOverOpen = true;
    }

    // ========================================
    // CRUD: UPDATE
    // ========================================

    /**
     * Abre el panel para editar categoría existente
     */
    public function edit($categoryId)
    {
        $category = Category::findOrFail($categoryId);

        $this->selected_id = $category->id;
        $this->name = $category->name;
        $this->isEditMode = true;
        $this->slideOverOpen = true;
    }

    // ========================================
    // CRUD: STORE/UPDATE
    // ========================================

    /**
     * Guarda o actualiza una categoría
     */
    public function store()
    {
        // Validar datos
        $this->validate();

        try {
            DB::beginTransaction();

            // Crear o actualizar categoría
            $category = Category::updateOrCreate(
                ['id' => $this->selected_id],
                [
                    'name' => $this->name,
                    // Si es nuevo, asignar el siguiente orden disponible
                    'order' => $this->selected_id ? null : Category::max('order') + 1
                ]
            );

            // Procesar imagen si existe
            if ($this->photo) {
                $this->processImage($category);
            }

            DB::commit();

            // Notificación de éxito
            $message = $this->isEditMode ? 'Categoría actualizada exitosamente' : 'Categoría creada exitosamente';
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => $message
            ]);

            // Cerrar panel y resetear
            $this->closeSlideOver();
        } catch (\Exception $e) {
            DB::rollBack();

            // Notificación de error
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Error al guardar: ' . $e->getMessage()
            ]);
        }
    }

    // ========================================
    // CRUD: DELETE
    // ========================================

    /**
     * Elimina una categoría (solo si no tiene productos)
     */
    public function delete($categoryId)
    {
        try {
            $category = Category::findOrFail($categoryId);

            // Verificar que no tenga productos asociados
            if ($category->products()->count() > 0) {
                $this->dispatch('notify', [
                    'type' => 'error',
                    'message' => 'No se puede eliminar. La categoría tiene productos asociados.'
                ]);
                return;
            }

            DB::beginTransaction();

            // Eliminar imagen física si existe
            if ($category->image) {
                $this->deletePhysicalImage($category->image->file);
                $category->image()->delete();
            }

            // Eliminar categoría
            $category->delete();

            DB::commit();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => 'Categoría eliminada exitosamente'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Error al eliminar: ' . $e->getMessage()
            ]);
        }
    }

    // ========================================
    // REORDENAMIENTO
    // ========================================

    /**
     * Actualiza el orden de las categorías (drag & drop)
     */
    public function updateOrder($orderedIds)
    {
        try {
            DB::beginTransaction();

            foreach ($orderedIds as $index => $id) {
                Category::where('id', $id)->update(['order' => $index + 1]);
            }

            DB::commit();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => 'Orden actualizado correctamente'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Error al actualizar orden'
            ]);
        }
    }

    // ========================================
    // GESTIÓN DE IMÁGENES
    // ========================================

    /**
     * Procesa y optimiza la imagen cargada
     */
    private function processImage(Category $category)
    {
        // Eliminar imagen anterior si existe
        if ($category->image) {
            $this->deletePhysicalImage($category->image->file);
            $category->image()->delete();
        }

        // Generar nombre único
        $fileName = uniqid() . '_' . time() . '.' . $this->photo->extension();

        // Guardar imagen original        
        $this->photo->storeAs('categories', $fileName, 'public');
        // Crear thumbnail optimizado (si tienes Intervention Image instalado)
        // Descomenta si usas: composer require intervention/image
        /*
        $image = ImageIntervention::make($this->photo->getRealPath());
        $image->fit(400, 400)->save(storage_path('app/public/categories/thumb_' . $fileName));
        */

        // Crear registro en BD
        $image = Image::create([
            'model_id' => $category->id,
            'model_type' => Category::class,
            'file' => $fileName
        ]);

        // Asociar imagen a categoría
        $category->image()->save($image);
    }

    /**
     * Elimina archivo físico de imagen
     */
    private function deletePhysicalImage($fileName)
    {
        $paths = [
            'categories/' . $fileName,
            'categories/thumb_' . $fileName
        ];

        foreach ($paths as $path) {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }
    }

    // ========================================
    // GESTIÓN DE UI
    // ========================================

    /**
     * Cierra el slide-over panel
     */
    public function closeSlideOver()
    {
        $this->slideOverOpen = false;
        $this->resetForm();
    }

    /**
     * Resetea el formulario
     */
    private function resetForm()
    {
        $this->reset(['name', 'selected_id', 'photo', 'isEditMode']);
        $this->resetValidation();
    }

    /**
     * Maneja evento de categoría eliminada
     */
    public function handleCategoryDeleted()
    {
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Categoría eliminada'
        ]);
    }
}
