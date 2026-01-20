<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\Product;
use Livewire\Component;
use App\Models\Category;
use App\Models\Customer;
use App\Traits\CartTrait;
use App\Models\CashSession;
use App\Models\OrderDetail;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\OrderPayment;


#[Layout('layouts.admin')]
class Sales extends Component
{
    use WithPagination, CartTrait;

    // ========================================
    // PROPIEDADES PÚBLICAS
    // ========================================

    // Búsqueda y filtros
    public string $search = '';
    public string $searchCustomer = '';
    public string $selectedCategory = 'all';

    // Cliente seleccionado
    public ?int $customerId = null;
    public string $customerName = 'Ninguno';

    // Checkout
    public float $cash = 0;
    public float $change = 0;

    // Modal de cambios/modificaciones
    public bool $showChangesModal = false;
    public ?int $productIdForChanges = null;
    public string $productNameForChanges = '';
    public string $changesText = '';

    // UI States
    public bool $cartExpanded = false;
    public bool $showCustomerModal = false;

    // Configuración
    protected $paginationTheme = 'tailwind';
    private int $productsPerPage = 12;

    public string $paymentMethod = 'cash';


    // Modal de pago
    public bool $showPaymentModal = false;

    // Montos de pago por método
    public float $paymentCash = 0;
    public float $paymentCard = 0;
    public float $paymentTransfer = 0;

    // Referencias opcionales
    public string $cardReference = '';
    public string $transferReference = '';

    // Cálculos en tiempo real
    public float $totalToPay = 0;
    public float $totalPaid = 0;
    public float $remaining = 0;
    public float $changeAmount = 0;


    // ========================================
    // LIFECYCLE HOOKS
    // ========================================

    /**
     * Inicializa el componente
     */
    public function mount(): void
    {
        $this->resetCheckout();
    }

    /**
     * Actualiza el cambio cuando se modifica el efectivo en el modal de pago
     */
    public function updatedPaymentCash(): void
    {
        $this->calculatePaymentTotals();
    }

    public function updatedPaymentCard(): void
    {
        $this->calculatePaymentTotals();
    }

    public function updatedPaymentTransfer(): void
    {
        $this->calculatePaymentTotals();
    }

    /**
     * Resetea la paginación al buscar
     */
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Resetea la paginación al cambiar de categoría
     */
    public function updatedSelectedCategory(): void
    {
        $this->resetPage();
    }

    // ========================================
    // COMPUTED PROPERTIES (Livewire 3)
    // ========================================

    /**
     * Obtiene todas las categorías con contador de productos
     */
    #[Computed]
    public function categories()
    {
        return Category::withCount('products')
            ->orderBy('name', 'asc')
            ->get();
    }

    /**
     * Obtiene los clientes filtrados
     */
    #[Computed]
    public function customers()
    {
        $query = Customer::query();

        if (strlen($this->searchCustomer) > 0) {
            $query->where('name', 'like', '%' . $this->searchCustomer . '%');
        }

        return $query->orderBy('name', 'asc')->get();
    }

    /**
     * Obtiene estadísticas del día
     */
    #[Computed]
    public function stats()
    {
        $today = now()->toDateString();

        return [
            'sales_today' => Order::whereDate('created_at', $today)->sum('total'),
            'orders_today' => Order::whereDate('created_at', $today)->count()
        ];
    }


    /**
     * Renderiza el componente
     */
    public function render()
    {
        // Query optimizada de productos
        $products = Product::query()
            ->with(['category', 'images' => function ($query) {
                $query->latest()->limit(1);
            }])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('code', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->selectedCategory !== 'all', function ($query) {
                $query->where('category_id', $this->selectedCategory);
            })
            ->where('stock', '>', 0) // Solo productos con stock
            ->orderBy('name', 'asc')
            ->paginate($this->productsPerPage);

        return view('livewire.sales.sales', [
            'products' => $products
        ]);
    }

    // ========================================
    // MÉTODOS DE CARRITO
    // ========================================

    /**
     * Agrega un producto al carrito (Quick Add - 1 tap)
     * 
     * @param int $productId
     * @return void
     */
    public function quickAddProduct(int $productId): void
    {
        try {
            $product = Product::findOrFail($productId);

            // Validar stock
            if ($product->stock <= 0) {
                $this->notifyError('Producto sin stock disponible');
                return;
            }

            // Agregar al carrito
            $this->addToCart($product, 1, '');

            // Feedback visual
            $this->dispatch('productAddedToCart', productId: $productId);
        } catch (\Exception $e) {
            $this->notifyError('Error al agregar producto: ' . $e->getMessage());
        }
    }

    /**
     * Incrementa la cantidad de un producto en el carrito
     * 
     * @param int $productId
     * @return void
     */
    public function incrementQty(int $productId): void
    {
        try {
            $product = Product::findOrFail($productId);
            $this->incrementCartQty($product, 1);
        } catch (\Exception $e) {
            $this->notifyError($e->getMessage());
        }
    }

    /**
     * Decrementa la cantidad de un producto en el carrito
     * 
     * @param int $productId
     * @return void
     */
    public function decrementQty(int $productId): void
    {
        $this->decrementCartQty($productId, 1);
    }

    /**
     * Actualiza la cantidad de un producto (input directo)
     * 
     * @param int $productId
     * @param int $quantity
     * @return void
     */
    public function updateQty(int $productId, int $quantity): void
    {
        $this->setCartQty($productId, intval($quantity));
    }

    /**
     * Elimina un producto del carrito
     * 
     * @param int $productId
     * @return void
     */
    public function removeProduct(int $productId): void
    {
        $this->removeFromCart($productId);
    }

    /**
     * Limpia completamente el carrito
     * 
     * @return void
     */
    public function cleanCart(): void
    {
        $this->clearCart();
        $this->resetCheckout();
    }

    /**
     * Maneja el evento de carrito limpiado
     */
    #[On('cartCleared')]
    public function handleCartCleared(): void
    {
        $this->resetCheckout();
    }

    // ========================================
    // MODAL DE CAMBIOS/MODIFICACIONES
    // ========================================

    /**
     * Abre el modal para agregar cambios a un producto
     * 
     * @param int $productId
     * @param string $productName
     * @param string $currentChanges
     * @return void
     */
    public function openChangesModal(int $productId, string $productName, string $currentChanges = ''): void
    {
        $this->productIdForChanges = $productId;
        $this->productNameForChanges = $productName;
        $this->changesText = $currentChanges;
        $this->showChangesModal = true;
    }

    /**
     * Guarda los cambios del producto
     * 
     * @return void
     */
    public function saveChanges(): void
    {
        if (!$this->productIdForChanges) {
            return;
        }

        $this->setCartChanges($this->productIdForChanges, $this->changesText);
        $this->closeChangesModal();
    }

    /**
     * Elimina los cambios del producto
     * 
     * @return void
     */
    public function removeChanges(): void
    {
        if (!$this->productIdForChanges) {
            return;
        }

        $this->clearCartChanges($this->productIdForChanges);
        $this->closeChangesModal();
    }

    /**
     * Cierra el modal de cambios
     * 
     * @return void
     */
    public function closeChangesModal(): void
    {
        $this->showChangesModal = false;
        $this->productIdForChanges = null;
        $this->productNameForChanges = '';
        $this->changesText = '';
    }

    // ========================================
    // GESTIÓN DE CLIENTES
    // ========================================

    /**
     * Abre el modal de selección de cliente
     * 
     * @return void
     */
    public function openCustomerModal(): void
    {
        $this->showCustomerModal = true;
    }

    /**
     * Selecciona un cliente
     * 
     * @param int|null $customerId
     * @param string $customerName
     * @return void
     */
    public function selectCustomer(?int $customerId, string $customerName): void
    {
        $this->customerId = $customerId;
        $this->customerName = $customerName;
        $this->closeCustomerModal();

        $this->notifySuccess($customerId ? "Cliente seleccionado: {$customerName}" : "Venta sin cliente");
    }

    /**
     * Cierra el modal de clientes
     * 
     * @return void
     */
    public function closeCustomerModal(): void
    {
        $this->showCustomerModal = false;
        $this->searchCustomer = '';
    }

    // ========================================
    // CHECKOUT Y VENTA
    // ========================================

    /**
     * Calcula el cambio basado en el efectivo recibido
     * 
     * @return void
     */
    public function calculateChange(): void
    {
        $total = $this->getCartTotal();
        $this->change = max(0, floatval($this->cash) - $total);
    }





    /**
     * Calcula los totales de pago en tiempo real
     */
    public function calculatePaymentTotals(): void
    {
        $this->totalToPay = $this->getCartTotal();
        $this->totalPaid = $this->paymentCash + $this->paymentCard + $this->paymentTransfer;
        $this->remaining = max(0, $this->totalToPay - $this->totalPaid);

        // Cambio solo se calcula si hay efectivo y está cubierto el total
        if ($this->totalPaid >= $this->totalToPay && $this->paymentCash > 0) {
            // El cambio es la diferencia entre lo pagado en efectivo y lo que corresponde de efectivo
            $cashNeeded = max(0, $this->totalToPay - $this->paymentCard - $this->paymentTransfer);
            $this->changeAmount = max(0, $this->paymentCash - $cashNeeded);
        } else {
            $this->changeAmount = 0;
        }
    }

// 5. AGREGAR MÉTODOS DE TECLADO NUMÉRICO - Línea ~130
    /**
     * Actualiza el monto de un método de pago desde el teclado numérico
     */
    public function updatePaymentAmount(string $method, float $value): void
    {
        match ($method) {
            'cash' => $this->paymentCash = $value,
            'card' => $this->paymentCard = $value,
            'transfer' => $this->paymentTransfer = $value,
            default => null,
        };

        $this->calculatePaymentTotals();
    }

    /**
     * Limpia el monto de un método de pago
     */
    public function clearPaymentAmount(string $method): void
    {
        $this->updatePaymentAmount($method, 0);
    }

    /**
     * Establece el monto restante en un método de pago
     */
    public function setRemainingAmount(string $method): void
    {
        if ($this->remaining > 0) {
            $this->updatePaymentAmount($method, $this->remaining);
        }
    }


    /**
     * Abre el modal de pago
     */
    public function openPaymentModal(): void
    {
        // Validar carrito no vacío
        if ($this->isCartEmpty()) {
            $this->notifyError('El carrito está vacío');
            return;
        }

        // Validar cliente seleccionado
        if (!$this->customerId) {
            $this->notifyError('Debes seleccionar un cliente antes de procesar el pago');
            return;
        }

        // Validar stock
        $stockIssues = $this->validateCartStock();
        if (!empty($stockIssues)) {
            $message = "Problemas de stock:\n";
            foreach ($stockIssues as $issue) {
                $message .= "- {$issue['product']}: {$issue['issue']}\n";
            }
            $this->notifyError($message);
            return;
        }

        // Inicializar valores
        $this->totalToPay = $this->getCartTotal();
        $this->paymentCash = 0;
        $this->paymentCard = 0;
        $this->paymentTransfer = 0;
        $this->cardReference = '';
        $this->transferReference = '';
        $this->calculatePaymentTotals();

        $this->showPaymentModal = true;
    }

    /**
     * Cierra el modal de pago
     */
    public function closePaymentModal(): void
    {
        $this->showPaymentModal = false;
        $this->reset([
            'paymentCash',
            'paymentCard',
            'paymentTransfer',
            'cardReference',
            'transferReference',
            'totalPaid',
            'remaining',
            'changeAmount'
        ]);
    }






    /**
     * Procesa la venta
     * 
     * @return void
     */

    public function processSale(): void
    {
        if (!$this->validateCartNotEmpty()) {
            return;
        }

        // Validar que el total pagado sea suficiente
        if ($this->totalPaid < $this->totalToPay) {
            $this->notifyError('El monto pagado es insuficiente. Faltan: $' . number_format($this->remaining, 2));
            return;
        }

        // Validar que al menos un método de pago tenga valor
        if ($this->paymentCash <= 0 && $this->paymentCard <= 0 && $this->paymentTransfer <= 0) {
            $this->notifyError('Debes ingresar al menos un método de pago');
            return;
        }

        // Validar referencias si aplica / descomenta si deseas habilitar la restricción
        // if ($this->paymentCard > 0 && empty($this->cardReference)) {
        //     $this->notifyError('Debes ingresar la referencia de la tarjeta');
        //     return;
        // }

        // if ($this->paymentTransfer > 0 && empty($this->transferReference)) {
        //     $this->notifyError('Debes ingresar la referencia de la transferencia');
        //     return;
        // }

        // Obtener sesión de caja activa
        $activeCashSession = CashSession::where('user_id', Auth::id())
            ->where('status', 'open')
            ->first();

        if (!$activeCashSession) {
            $this->notifyError('No tienes una sesión de caja abierta. Por favor, abre una caja antes de continuar.');
            return;
        }

        DB::beginTransaction();

        try {
            // Determinar el método de pago principal
            $paymentMethods = [];
            if ($this->paymentCash > 0) $paymentMethods[] = 'cash';
            if ($this->paymentCard > 0) $paymentMethods[] = 'card';
            if ($this->paymentTransfer > 0) $paymentMethods[] = 'transfer';

            //$paymentMethod = count($paymentMethods) > 1 ? 'mixed' : $paymentMethods[0]; // puedes usar la forma que más te agrade
            $paymentMethod = count($paymentMethods) > 1 ? Order::PAYMENT_METHOD_MIXED : $paymentMethods[0];

            // Crear orden
            $order = Order::create([
                'total' => $this->getCartTotal(),
                'shipping' => 0,
                'items' => $this->getCartItems(),
                'discount' => 0,
                'type' => 'Web',
                'status' => 'Pending',
                'user_id' => Auth::id(),
                'customer_id' => $this->customerId,
                'cash_session_id' => $activeCashSession->id,
                'payment_method' => $paymentMethod,
                'notes' => null
            ]);

            // Crear registros de pago
            if ($this->paymentCash > 0) {
                OrderPayment::create([
                    'order_id' => $order->id,
                    'payment_method' => 'cash',
                    'amount' => min($this->paymentCash, $this->totalToPay), // El monto aplicado (sin excedente)
                    'received' => $this->paymentCash, // Lo que realmente recibió
                    'change' => $this->changeAmount,
                    'reference' => null,
                    'notes' => null,
                ]);
            }

            if ($this->paymentCard > 0) {
                OrderPayment::create([
                    'order_id' => $order->id,
                    'payment_method' => 'card',
                    'amount' => $this->paymentCard,
                    'received' => $this->paymentCard,
                    'change' => 0,
                    'reference' => $this->cardReference,
                    'notes' => null,
                ]);
            }

            if ($this->paymentTransfer > 0) {
                OrderPayment::create([
                    'order_id' => $order->id,
                    'payment_method' => 'transfer',
                    'amount' => $this->paymentTransfer,
                    'received' => $this->paymentTransfer,
                    'change' => 0,
                    'reference' => $this->transferReference,
                    'notes' => null,
                ]);
            }

            // Crear detalles de la orden y actualizar stock
            $cartContent = $this->getCartContent();

            foreach ($cartContent as $item) {
                // Crear detalle               
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $item->id,
                    'quantity' => $item->qty,
                    'price' => $item->price,
                    'changes' => $item->changes ?? ''
                ]);

                // Actualizar stock
                $product = Product::find($item->id);
                if ($product) {
                    $product->stock -= $item->qty;
                    $product->save();
                }
            }

            DB::commit();

            // Limpiar estado
            $this->clearCart();
            $this->closePaymentModal();
            $this->resetAll();

            // Notificación de éxito
            $successMessage = "¡Venta procesada exitosamente! Orden #{$order->id}";
            if ($this->changeAmount > 0) {
                $successMessage .= " | Cambio: $" . number_format($this->changeAmount, 2);
            }
            $this->notifySuccess($successMessage);

            // Evento para imprimir ticket
            $this->dispatch('saleCompleted', orderId: $order->id);
        } catch (\Exception $e) {
            DB::rollback();
            $this->notifyError('Error al procesar la venta: ' . $e->getMessage());
        }
    }




    // ========================================
    // MÉTODOS DE UI
    // ========================================

    /**
     * Alterna el estado expandido del carrito (mobile)
     * 
     * @return void
     */
    public function toggleCart(): void
    {
        $this->cartExpanded = !$this->cartExpanded;
    }

    /**
     * Selecciona una categoría
     * 
     * @param string $categoryId
     * @return void
     */
    public function selectCategory(string $categoryId): void
    {
        $this->selectedCategory = $categoryId;
        $this->search = '';
    }

    /**
     * Limpia la búsqueda
     * 
     * @return void
     */
    public function clearSearch(): void
    {
        $this->search = '';
        $this->selectedCategory = 'all';
        $this->resetPage();
    }

    // ========================================
    // MÉTODOS DE RESETEO
    // ========================================

    /**
     * Resetea el estado del checkout
     * 
     * @return void
     */
    protected function resetCheckout(): void
    {
        $this->cash = 0;
        $this->change = 0;
    }

    /**
     * Resetea todo el estado del componente
     * 
     * @return void
     */
    protected function resetAll(): void
    {
        $this->reset([
            'search',
            'searchCustomer',
            'selectedCategory',
            'customerId',
            'customerName',
            'cash',
            'change',
            'showChangesModal',
            'productIdForChanges',
            'productNameForChanges',
            'changesText',
            'cartExpanded',
            'showCustomerModal',
            'showPaymentModal',
            'paymentCash',
            'paymentCard',
            'paymentTransfer',
            'cardReference',
            'transferReference',
            'totalPaid',
            'remaining',
            'changeAmount'
        ]);
    }

    // ========================================
    // ATAJOS DE TECLADO (Para Desktop)
    // ========================================

    /**
     * Maneja atajos de teclado
     * Llamado desde JavaScript via Livewire
     * 
     * @param string $key
     * @return void
     */
    #[On('handle-keyboard-shortcut')]
    public function handleKeyboardShortcut(string $key): void
    {
        switch ($key) {
            case 'F1':
                $this->processSale();
                break;
            case 'F2':
                $this->openCustomerModal();
                break;
            case 'F3':
                $this->cleanCart();
                break;
            case 'Escape':
                $this->closeChangesModal();
                $this->closeCustomerModal();
                break;
        }
    }
}
