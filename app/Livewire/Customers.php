<?php

namespace App\Livewire;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\Customer;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\DB;

class Customers extends Component
{
    use WithPagination;

    // ========================================
    // PROPIEDADES PÚBLICAS
    // ========================================

    // Datos del formulario
    public $name = '';
    public $phone = '';
    public $street = '';
    public $number = '';
    public $colony = '';
    public $city = '';
    public $state = '';
    public $zipcode = '';
    public $country = 'México';
    public $notes = '';
    public $selected_id = 0;

    // Control de UI
    public $slideOverOpen = false;
    public $detailPanelOpen = false;
    public $search = '';
    public $isEditMode = false;
    public $selectedCustomer = null;

    // Filtros
    public $filterByOrders = 'all'; // all, with_orders, without_orders

    // Configuración
    protected $paginationTheme = 'tailwind';
    private $itemsPerPage = 6;

    // ========================================
    // LISTENERS DE EVENTOS
    // ========================================

    protected $listeners = [
        'customerDeleted' => 'handleCustomerDeleted',
        'refreshComponent' => '$refresh',
        'closeDetailPanel' => 'closeDetail'
    ];

    // ========================================
    // REGLAS DE VALIDACIÓN
    // ========================================

    protected function rules()
    {
        return [
            'name' => 'required|string|min:3|max:255|unique:customers,name,' . $this->selected_id,
            'phone' => 'nullable|string|max:10|regex:/^[0-9]{10}$/',
            'street' => 'nullable|string|max:100',
            'number' => 'nullable|string|max:20',
            'colony' => 'nullable|string|max:60',
            'city' => 'nullable|string|max:65',
            'state' => 'nullable|string|max:70',
            'zipcode' => 'nullable|string|size:5|regex:/^[0-9]{5}$/',
            'country' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:500'
        ];
    }

    protected $messages = [
        'name.required' => 'El nombre del cliente es obligatorio',
        'name.min' => 'El nombre debe tener al menos 3 caracteres',
        'name.max' => 'El nombre no puede exceder 255 caracteres',
        'name.unique' => 'Ya existe un cliente con este nombre',
        'phone.max' => 'El teléfono debe tener máximo 10 dígitos',
        'phone.regex' => 'El teléfono debe contener exactamente 10 dígitos',
        'street.max' => 'La calle no puede exceder 100 caracteres',
        'number.max' => 'El número no puede exceder 20 caracteres',
        'colony.max' => 'La colonia no puede exceder 60 caracteres',
        'city.max' => 'La ciudad no puede exceder 65 caracteres',
        'state.max' => 'El estado no puede exceder 70 caracteres',
        'zipcode.size' => 'El código postal debe tener exactamente 5 dígitos',
        'zipcode.regex' => 'El código postal debe contener solo números',
        'country.max' => 'El país no puede exceder 50 caracteres',
        'notes.max' => 'Las notas no pueden exceder 500 caracteres'
    ];
    
    // ========================================
    // COMPUTED PROPERTIES
    // ========================================

    /**
     * Obtiene estadísticas generales de clientes
     */
    public function getStatsProperty()
    {
        $totalCustomers = Customer::count();
        $customersWithOrders = Customer::has('orders')->count();
        $customersWithoutOrders = Customer::doesntHave('orders')->count();

        // Clientes nuevos este mes
        $newThisMonth = Customer::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        return [
            'total_customers' => $totalCustomers,
            'with_orders' => $customersWithOrders,
            'without_orders' => $customersWithoutOrders,
            'new_this_month' => $newThisMonth,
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
     * Actualiza el filtro de órdenes
     */
    public function updatedFilterByOrders()
    {
        $this->resetPage();
    }

    /**
     * Resetea los valores de búsqueda y filtros
     */
    public function clearFilters()
    {
        $this->search = '';
        $this->filterByOrders = 'all';
        $this->resetPage();
    }

    // ========================================
    // RENDER PRINCIPAL
    // ========================================
    #[Layout('layouts.admin')]
    public function render()
    {
        // Query optimizada con búsqueda y filtros
        $customers = Customer::query()
            ->with(['orders' => function ($query) {
                $query->latest()->limit(1); // Solo última orden para performance
            }])
            ->withCount('orders') // Cuenta de órdenes sin cargar todas
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('phone', 'like', '%' . $this->search . '%')
                        ->orWhere('street', 'like', '%' . $this->search . '%')
                        ->orWhere('city', 'like', '%' . $this->search . '%')
                        ->orWhere('state', 'like', '%' . $this->search . '%')
                        ->orWhere('country', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterByOrders === 'with_orders', function ($query) {
                $query->has('orders');
            })
            ->when($this->filterByOrders === 'without_orders', function ($query) {
                $query->doesntHave('orders');
            })
            ->orderBy('name', 'asc')
            ->paginate($this->itemsPerPage);

        return view('livewire.customers', [
            'customers' => $customers
        ]);
    }
    
    // ========================================
    // CRUD: CREATE
    // ========================================

    /**
     * Abre el panel para crear nuevo cliente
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
     * Abre el panel para editar cliente existente
     */
    public function edit($customerId)
    {
        $customer = Customer::findOrFail($customerId);

        $this->selected_id = $customer->id;
        $this->name = $customer->name;
        $this->phone = $customer->phone ?? '';
        $this->street = $customer->street ?? '';
        $this->number = $customer->number ?? '';
        $this->colony = $customer->colony ?? '';
        $this->city = $customer->city ?? '';
        $this->state = $customer->state ?? '';
        $this->zipcode = $customer->zipcode ?? '';
        $this->country = $customer->country ?? 'México';
        $this->notes = $customer->notes ?? '';

        $this->isEditMode = true;
        $this->slideOverOpen = true;
    }
    
    // ========================================
    // CRUD: STORE/UPDATE
    // ========================================

    /**
     * Guarda o actualiza un cliente
     */
    public function store()
    {
        // Validar datos
        $this->validate();

        try {
            DB::beginTransaction();

            // Sanitizar teléfono (remover espacios y caracteres especiales)
            $phone = $this->phone ? preg_replace('/[^0-9]/', '', $this->phone) : null;

            // Crear o actualizar cliente
            Customer::updateOrCreate(
                ['id' => $this->selected_id],
                [
                    'name' => trim($this->name),
                    'phone' => $phone,
                    'street' => trim($this->street) ?: null,
                    'number' => trim($this->number) ?: null,
                    'colony' => trim($this->colony) ?: null,
                    'city' => trim($this->city) ?: null,
                    'state' => trim($this->state) ?: null,
                    'zipcode' => trim($this->zipcode) ?: null,
                    'country' => trim($this->country) ?: 'México',
                    'notes' => trim($this->notes) ?: null,
                ]
            );

            DB::commit();

            // Notificación de éxito
            $message = $this->isEditMode ? 'Cliente actualizado exitosamente' : 'Cliente registrado exitosamente';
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
     * Elimina un cliente (solo si no tiene órdenes)
     */
    public function delete($customerId)
    {
        try {
            $customer = Customer::findOrFail($customerId);

            // Verificar que no tenga órdenes asociadas
            if ($customer->orders()->count() > 0) {
                $this->dispatch('notify', [
                    'type' => 'error',
                    'message' => 'No se puede eliminar. El cliente tiene órdenes registradas.'
                ]);
                return;
            }

            DB::beginTransaction();

            $customerName = $customer->name;
            $customer->delete();

            DB::commit();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => "Cliente {$customerName} eliminado exitosamente"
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
    // VISTA DE DETALLE
    // ========================================

    /**
     * Abre el panel de detalle del cliente con sus órdenes
     */
    public function viewDetail($customerId)
    {
        $this->selectedCustomer = Customer::with(['orders' => function ($query) {
            $query->latest()->limit(10); // Últimas 10 órdenes
        }])->findOrFail($customerId);

        $this->detailPanelOpen = true;
    }

    /**
     * Cierra el panel de detalle
     */
    public function closeDetail()
    {
        $this->detailPanelOpen = false;
        $this->selectedCustomer = null;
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
            'phone',
            'street',
            'number',
            'colony',
            'city',
            'state',
            'zipcode',
            'country',
            'notes',
            'selected_id',
            'isEditMode'
        ]);

        $this->country = 'México'; // Valor por defecto
        $this->resetValidation();
    }

    /**
     * Maneja evento de cliente eliminado
     */
    public function handleCustomerDeleted()
    {
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Cliente eliminado'
        ]);
    }
    
    // ========================================
    // HELPERS
    // ========================================

    /**
     * Formatea el teléfono para mostrar
     */
    public function formatPhone($phone)
    {
        if (!$phone || strlen($phone) !== 10) {
            return $phone;
        }

        // Formato: (XXX) XXX-XXXX
        return '(' . substr($phone, 0, 3) . ') ' . substr($phone, 3, 3) . '-' . substr($phone, 6, 4);
    }
}
