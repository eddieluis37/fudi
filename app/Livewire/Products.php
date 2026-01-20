<?php

namespace App\Livewire;

use App\Models\Image;
use App\Models\Product;
use Livewire\Component;
use App\Models\Category;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Products extends Component
{
    use WithPagination, WithFileUploads;

    // ========================================
    // PROPIEDADES PÚBLICAS
    // ========================================

    // Datos del formulario
    public $name = '';
    public $code = '';
    public $cost = 0;
    public $price = 0;
    public $price2 = 0;
    public $stock = 0;
    public $minstock = 0;
    public $category_id = '';
    public $selected_id = 0;

    // Gestión de imágenes (hasta 6)
    public $gallery = [];
    public $existingImages = [];
    public $imagesToDelete = [];

    // Control de UI
    public $slideOverOpen = false;
    public $detailPanelOpen = false;
    public $search = '';
    public $isEditMode = false;
    public $selectedProduct = null;

    // Filtros
    public $filterByCategory = 'all';
    public $filterByStock = 'all'; // all, low_stock, out_of_stock
    public $minPriceFilter = '';
    public $maxPriceFilter = '';

    // Configuración
    protected $paginationTheme = 'tailwind';
    private $itemsPerPage = 8;
    private $maxImages = 6;

    // ========================================
    // LISTENERS DE EVENTOS
    // ========================================

    protected $listeners = [
        'productDeleted' => 'handleProductDeleted',
        'refreshComponent' => '$refresh',
        'closeDetailPanel' => 'closeDetail'
    ];

    // ========================================
    // REGLAS DE VALIDACIÓN
    // ========================================

    protected function rules()
    {
        return [
            'name' => 'required|string|min:3|max:100|unique:products,name,' . $this->selected_id,
            'code' => 'required|string|max:25|unique:products,code,' . $this->selected_id,
            'category_id' => 'required|exists:categories,id',
            'cost' => 'required|numeric|min:0.01',
            'price' => 'required|numeric|min:0.01|gt:cost',
            'price2' => 'required|numeric|min:0|lte:price',
            'stock' => 'required|integer|min:0',
            'minstock' => 'required|integer|min:0|lte:stock',
            'gallery.*' => 'nullable|image|max:2048|mimes:jpg,jpeg,png,webp',
        ];
    }

    protected $messages = [
        'name.required' => 'El nombre del producto es obligatorio',
        'name.min' => 'El nombre debe tener al menos 3 caracteres',
        'name.max' => 'El nombre no puede exceder 100 caracteres',
        'name.unique' => 'Ya existe un producto con este nombre',
        'code.required' => 'El código del producto es obligatorio',
        'code.unique' => 'Ya existe un producto con este código',
        'code.max' => 'El código no puede exceder 25 caracteres',
        'category_id.required' => 'Selecciona una categoría',
        'category_id.exists' => 'La categoría seleccionada no es válida',
        'cost.required' => 'El costo es obligatorio',
        'cost.min' => 'El costo debe ser mayor a 0',
        'price.required' => 'El precio de venta es obligatorio',
        'price.min' => 'El precio debe ser mayor a 0',
        'price.gt' => 'El precio debe ser mayor al costo',
        'price2.required' => 'El precio de oferta es obligatorio',
        'price2.lte' => 'El precio de oferta no puede ser mayor al precio regular',
        'stock.required' => 'El stock es obligatorio',
        'stock.min' => 'El stock debe ser 0 o mayor',
        'minstock.required' => 'El stock mínimo es obligatorio',
        'minstock.lte' => 'El stock mínimo no puede ser mayor al stock actual',
        'gallery.*.image' => 'El archivo debe ser una imagen',
        'gallery.*.max' => 'Cada imagen no puede pesar más de 2MB',
        'gallery.*.mimes' => 'Solo se permiten imágenes JPG, JPEG, PNG o WEBP',
    ];
    
    // ========================================
    // COMPUTED PROPERTIES
    // ========================================

    /**
     * Obtiene estadísticas generales de productos
     */
    public function getStatsProperty()
    {
        $totalProducts = Product::count();
        $lowStock = Product::whereColumn('stock', '<=', 'minstock')->where('stock', '>', 0)->count();
        $outOfStock = Product::where('stock', 0)->count();

        // Valor total del inventario (stock * costo)
        $inventoryValue = Product::selectRaw('SUM(stock * cost) as total')->value('total') ?? 0;

        // Producto más vendido (estrella)
        $bestSeller = DB::table('order_details')
            ->select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->groupBy('product_id')
            ->orderBy('total_sold', 'desc')
            ->first();

        $bestSellerProduct = $bestSeller ? Product::find($bestSeller->product_id) : null;

        return [
            'total_products' => $totalProducts,
            'total_categories' => Category::has('products')->count(),
            'low_stock' => $lowStock,
            'out_of_stock' => $outOfStock,
            'inventory_value' => $inventoryValue,
            'best_seller' => $bestSellerProduct,
            'best_seller_quantity' => $bestSeller ? $bestSeller->total_sold : 0,
        ];
    }

    /**
     * Obtiene todas las categorías para filtros y formulario
     */
    public function getCategoriesProperty()
    {
        return Category::orderBy('name', 'asc')->get();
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
     * Actualiza filtros
     */
    public function updatedFilterByCategory()
    {
        $this->resetPage();
    }

    public function updatedFilterByStock()
    {
        $this->resetPage();
    }

    /**
     * Resetea todos los filtros
     */
    public function clearFilters()
    {
        $this->search = '';
        $this->filterByCategory = 'all';
        $this->filterByStock = 'all';
        $this->minPriceFilter = '';
        $this->maxPriceFilter = '';
        $this->resetPage();
    }

    /**
     * Aplica filtros de precio
     */
    public function applyPriceFilter()
    {
        $this->resetPage();
    }

    // ========================================
    // RENDER PRINCIPAL
    // ========================================
    #[Layout('layouts.admin')]
    public function render()
    {
        // Query optimizada con búsqueda y filtros
        $products = Product::query()
            ->with(['category', 'images' => function ($query) {
                $query->latest()->limit(1); // Solo primera imagen para lista
            }])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('code', 'like', '%' . $this->search . '%')
                        ->orWhereHas('category', function ($categoryQuery) {
                            $categoryQuery->where('name', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->when($this->filterByCategory !== 'all', function ($query) {
                $query->where('category_id', $this->filterByCategory);
            })
            ->when($this->filterByStock === 'low_stock', function ($query) {
                $query->whereColumn('stock', '<=', 'minstock')->where('stock', '>', 0);
            })
            ->when($this->filterByStock === 'out_of_stock', function ($query) {
                $query->where('stock', 0);
            })
            ->when($this->minPriceFilter !== '', function ($query) {
                $query->where('price', '>=', $this->minPriceFilter);
            })
            ->when($this->maxPriceFilter !== '', function ($query) {
                $query->where('price', '<=', $this->maxPriceFilter);
            })
            ->orderBy('name', 'asc')
            ->paginate($this->itemsPerPage);

        return view('livewire.products', [
            'products' => $products
        ]);
    }
    
    // ========================================
    // CRUD: CREATE
    // ========================================

    /**
     * Abre el panel para crear nuevo producto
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
     * Abre el panel para editar producto existente
     */
    public function edit($productId)
    {
        $product = Product::with('images')->findOrFail($productId);

        $this->selected_id = $product->id;
        $this->name = $product->name;
        $this->code = $product->code;
        $this->cost = $product->cost;
        $this->price = $product->price;
        $this->price2 = $product->price2;
        $this->stock = $product->stock;
        $this->minstock = $product->minstock;
        $this->category_id = $product->category_id;

        // Cargar imágenes existentes
        $this->existingImages = $product->images->map(function ($image) {
            return [
                'id' => $image->id,
                'url' => asset('storage/products/' . $image->file),
                'file' => $image->file
            ];
        })->toArray();

        $this->isEditMode = true;
        $this->slideOverOpen = true;
    }
    
    // ========================================
    // CRUD: STORE/UPDATE
    // ========================================

    /**
     * Guarda o actualiza un producto
     */
    public function store()
    {
        // Validar datos
        $this->validate();

        // Validar límite de imágenes
        $totalImages = count($this->gallery) + count($this->existingImages) - count($this->imagesToDelete);

        if ($totalImages > $this->maxImages) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => "Solo puedes tener máximo {$this->maxImages} imágenes por producto"
            ]);
            return;
        }

        if ($totalImages === 0 && !$this->isEditMode) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Debes agregar al menos una imagen del producto'
            ]);
            return;
        }

        try {
            DB::beginTransaction();

            // Crear o actualizar producto
            $product = Product::updateOrCreate(
                ['id' => $this->selected_id],
                [
                    'name' => trim($this->name),
                    'code' => trim($this->code),
                    'cost' => $this->cost,
                    'price' => $this->price,
                    'price2' => $this->price2,
                    'stock' => $this->stock,
                    'minstock' => $this->minstock,
                    'category_id' => $this->category_id,
                ]
            );

            // Eliminar imágenes marcadas para eliminar
            if (!empty($this->imagesToDelete)) {
                foreach ($this->imagesToDelete as $imageId) {
                    $image = Image::find($imageId);
                    if ($image) {
                        $this->deletePhysicalImage($image->file);
                        $image->delete();
                    }
                }
            }

            // Procesar nuevas imágenes de la galería
            if (!empty($this->gallery)) {
                foreach ($this->gallery as $photo) {
                    $fileName = uniqid() . '_' . time() . '.' . $photo->extension();
                    $photo->storeAs('products', $fileName, 'public');

                    Image::create([
                        'model_id' => $product->id,
                        'model_type' => Product::class,
                        'file' => $fileName
                    ]);
                }
            }

            DB::commit();

            // Notificación de éxito
            $message = $this->isEditMode ? 'Producto actualizado exitosamente' : 'Producto registrado exitosamente';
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
     * Elimina un producto
     */
    public function delete($productId)
    {
        try {
            $product = Product::with('images')->findOrFail($productId);

            // Verificar si tiene ventas
            if ($product->sales()->count() > 0) {
                $this->dispatch('notify', [
                    'type' => 'error',
                    'message' => 'No se puede eliminar. El producto tiene ventas registradas.'
                ]);
                return;
            }

            DB::beginTransaction();

            // Eliminar todas las imágenes físicas
            foreach ($product->images as $image) {
                $this->deletePhysicalImage($image->file);
            }

            // Eliminar registros de imágenes
            $product->images()->delete();

            // Eliminar producto
            $productName = $product->name;
            $product->delete();

            DB::commit();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => "Producto {$productName} eliminado exitosamente"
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
    // GESTIÓN DE IMÁGENES
    // ========================================

    /**
     * Marca una imagen existente para eliminar
     */
    public function removeExistingImage($imageId)
    {
        $this->imagesToDelete[] = $imageId;

        // Remover de la lista de imágenes existentes
        $this->existingImages = array_filter($this->existingImages, function ($img) use ($imageId) {
            return $img['id'] !== $imageId;
        });
    }

    /**
     * Elimina archivo físico de imagen
     */
    private function deletePhysicalImage($fileName)
    {
        $path = 'products/' . $fileName;

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
    
    // ========================================
    // VISTA DE DETALLE
    // ========================================

    /**
     * Abre el panel de detalle del producto
     */
    public function viewDetail($productId)
    {
        $this->selectedProduct = Product::with([
            'category',
            'images',
            'sales' => function ($query) {
                $query->with('order')->latest()->limit(10);
            }
        ])
            ->withCount('sales')
            ->findOrFail($productId);

        $this->detailPanelOpen = true;
    }

    /**
     * Cierra el panel de detalle
     */
    public function closeDetail()
    {
        $this->detailPanelOpen = false;
        $this->selectedProduct = null;
    }
    
    // ========================================
    // GESTIÓN DE UI
    // ========================================

    /**
     * Cierra el slide-over panel del formulario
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
        $this->reset([
            'name',
            'code',
            'cost',
            'price',
            'price2',
            'stock',
            'minstock',
            'category_id',
            'selected_id',
            'gallery',
            'existingImages',
            'imagesToDelete',
            'isEditMode'
        ]);

        $this->resetValidation();
    }

    /**
     * Maneja evento de producto eliminado
     */
    public function handleProductDeleted()
    {
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Producto eliminado'
        ]);
    }
    
    // ========================================
    // HELPERS
    // ========================================

    /**
     * Calcula el porcentaje de descuento
     */
    public function getDiscountPercentage($price, $price2)
    {
        if ($price <= 0 || $price2 >= $price) {
            return 0;
        }

        return round((($price - $price2) / $price) * 100);
    }

    /**
     * Verifica si el stock está bajo
     */
    public function isLowStock($stock, $minstock)
    {
        return $stock > 0 && $stock <= $minstock;
    }

    /**
     * Verifica si está agotado
     */
    public function isOutOfStock($stock)
    {
        return $stock === 0;
    }
}
