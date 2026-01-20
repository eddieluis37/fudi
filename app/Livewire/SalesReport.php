<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\Customer;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use Carbon\Carbon;

/**
 * ========================================
 * SALES REPORT COMPONENT
 * ========================================
 * 
 * Componente enterprise para reportes de ventas con:
 * - KPIs dinámicos
 * - Filtros avanzados
 * - Gráficas ApexCharts
 * - Exportación (preparado)
 * 
 * @package App\Livewire
 * @version 1.0
 */
#[Layout('layouts.admin')]
class SalesReport extends Component
{
    use WithPagination;

    // ========================================
    // PROPIEDADES PÚBLICAS - FILTROS
    // ========================================

    // Filtros de período predefinido
    public string $period = 'today'; // today, week, month, year, custom

    // Filtros de rango personalizado
    public ?string $dateFrom = null;
    public ?string $dateTo = null;

    // Filtros adicionales
    public ?int $filterCategory = null;
    public ?int $filterCustomer = null;
    public ?int $filterUser = null;
    public ?string $filterStatus = null; // null, Pending, Delivered

    // Búsqueda en tabla
    public string $search = '';

    // UI States
    public bool $showFilters = true;
    public bool $showDatePicker = false;

    // Configuración
    protected $paginationTheme = 'tailwind';

    // ========================================
    // LIFECYCLE HOOKS
    // ========================================

    /**
     * Inicializa el componente
     */
    public function mount(): void
    {
        // Establecer fechas por defecto según período
        $this->setDatesByPeriod();
    }

    /**
     * Resetea la paginación al cambiar filtros
     */
    public function updated($propertyName): void
    {
        if (in_array($propertyName, ['period', 'filterCategory', 'filterCustomer', 'filterUser', 'filterStatus', 'search'])) {
            $this->resetPage();
        }

        // Actualizar fechas al cambiar período
        if ($propertyName === 'period') {
            $this->setDatesByPeriod();
        }
    }

    // ========================================
    // COMPUTED PROPERTIES - KPIS
    // ========================================

    /**
     * Obtiene las órdenes filtradas (base query)
     */
    #[Computed]
    public function filteredOrders()
    {
        $query = Order::query()
            ->with(['details.product.category', 'customer', 'user'])
            ->when($this->dateFrom && $this->dateTo, function ($query) {
                $query->whereBetween('created_at', [
                    Carbon::parse($this->dateFrom)->startOfDay(),
                    Carbon::parse($this->dateTo)->endOfDay()
                ]);
            })
            ->when($this->filterCategory, function ($query) {
                $query->whereHas('details.product', function ($q) {
                    $q->where('category_id', $this->filterCategory);
                });
            })
            ->when($this->filterCustomer, function ($query) {
                $query->where('customer_id', $this->filterCustomer);
            })
            ->when($this->filterUser, function ($query) {
                $query->where('user_id', $this->filterUser);
            })
            ->when($this->filterStatus, function ($query) {
                $query->where('status', $this->filterStatus);
            });

        return $query;
    }

    /**
     * KPI: Total de ventas en dinero
     */
    #[Computed]
    public function totalSales(): float
    {
        return $this->filteredOrders->sum('total');
    }

    /**
     * KPI: Número de órdenes
     */
    #[Computed]
    public function totalOrders(): int
    {
        return $this->filteredOrders->count();
    }

    /**
     * KPI: Ticket promedio
     */
    #[Computed]
    public function averageTicket(): float
    {
        $count = $this->totalOrders;
        return $count > 0 ? $this->totalSales / $count : 0;
    }

    /**
     * KPI: Total de items vendidos
     */
    #[Computed]
    public function totalItems(): int
    {
        return $this->filteredOrders->sum('items');
    }

    /**
     * KPI: Comparación con período anterior (%)
     */
    #[Computed]
    public function previousPeriodComparison(): array
    {
        // Calcular período anterior
        $currentStart = Carbon::parse($this->dateFrom);
        $currentEnd = Carbon::parse($this->dateTo);
        $days = $currentStart->diffInDays($currentEnd) + 1;

        $previousStart = $currentStart->copy()->subDays($days);
        $previousEnd = $currentEnd->copy()->subDays($days);

        // Ventas del período anterior
        $previousSales = Order::whereBetween('created_at', [
            $previousStart->startOfDay(),
            $previousEnd->endOfDay()
        ])->sum('total');

        $previousOrders = Order::whereBetween('created_at', [
            $previousStart->startOfDay(),
            $previousEnd->endOfDay()
        ])->count();

        // Calcular porcentajes
        $salesChange = $previousSales > 0
            ? (($this->totalSales - $previousSales) / $previousSales) * 100
            : 0;

        $ordersChange = $previousOrders > 0
            ? (($this->totalOrders - $previousOrders) / $previousOrders) * 100
            : 0;

        return [
            'sales' => round($salesChange, 1),
            'orders' => round($ordersChange, 1),
            'previous_sales' => $previousSales,
            'previous_orders' => $previousOrders
        ];
    }

    // ========================================
    // COMPUTED PROPERTIES - GRÁFICAS
    // ========================================

    /**
     * Datos para gráfica de ventas en el tiempo
     * Retorna array para ApexCharts
     */
    #[Computed]
    public function salesOverTimeData(): array
    {
        $orders = $this->filteredOrders
            ->selectRaw('DATE(created_at) as date, SUM(total) as total, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return [
            'dates' => $orders->pluck('date')->map(fn($date) => Carbon::parse($date)->format('d/m'))->toArray(),
            'sales' => $orders->pluck('total')->map(fn($val) => round($val, 2))->toArray(),
            'orders' => $orders->pluck('count')->toArray()
        ];
    }

    /**
     * Top 10 productos más vendidos
     */
    #[Computed]
    public function topProducts(): array
    {
        $products = Product::query()
            ->select('products.id', 'products.name', 'products.code')
            ->selectRaw('SUM(order_details.quantity) as total_quantity')
            ->selectRaw('SUM(order_details.quantity * order_details.price) as total_revenue')
            ->join('order_details', 'products.id', '=', 'order_details.product_id')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->when($this->dateFrom && $this->dateTo, function ($query) {
                $query->whereBetween('orders.created_at', [
                    Carbon::parse($this->dateFrom)->startOfDay(),
                    Carbon::parse($this->dateTo)->endOfDay()
                ]);
            })
            ->groupBy('products.id', 'products.name', 'products.code')
            ->orderBy('total_quantity', 'desc')
            ->limit(10)
            ->get();

        return [
            'names' => $products->pluck('name')->toArray(),
            'quantities' => $products->pluck('total_quantity')->toArray(),
            'revenue' => $products->pluck('total_revenue')->map(fn($val) => round($val, 2))->toArray()
        ];
    }

    /**
     * Top 10 clientes más frecuentes
     */
    #[Computed]
    public function topCustomers(): array
    {
        $customers = Customer::query()
            ->select('customers.id', 'customers.name')
            ->selectRaw('COUNT(orders.id) as total_orders')
            ->selectRaw('SUM(orders.total) as total_spent')
            ->join('orders', 'customers.id', '=', 'orders.customer_id')
            ->when($this->dateFrom && $this->dateTo, function ($query) {
                $query->whereBetween('orders.created_at', [
                    Carbon::parse($this->dateFrom)->startOfDay(),
                    Carbon::parse($this->dateTo)->endOfDay()
                ]);
            })
            ->groupBy('customers.id', 'customers.name')
            ->orderBy('total_spent', 'desc')
            ->limit(10)
            ->get();

        return [
            'names' => $customers->pluck('name')->toArray(),
            'orders' => $customers->pluck('total_orders')->toArray(),
            'spent' => $customers->pluck('total_spent')->map(fn($val) => round($val, 2))->toArray()
        ];
    }

    /**
     * Ventas por categoría (para gráfica de dona)
     */
    #[Computed]
    public function salesByCategory(): array
    {
        $categories = Category::query()
            ->select('categories.id', 'categories.name')
            ->selectRaw('SUM(order_details.quantity * order_details.price) as total_revenue')
            ->join('products', 'categories.id', '=', 'products.category_id')
            ->join('order_details', 'products.id', '=', 'order_details.product_id')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->when($this->dateFrom && $this->dateTo, function ($query) {
                $query->whereBetween('orders.created_at', [
                    Carbon::parse($this->dateFrom)->startOfDay(),
                    Carbon::parse($this->dateTo)->endOfDay()
                ]);
            })
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('total_revenue', 'desc')
            ->get();

        return [
            'labels' => $categories->pluck('name')->toArray(),
            'values' => $categories->pluck('total_revenue')->map(fn($val) => round($val, 2))->toArray()
        ];
    }

    // ========================================
    // COMPUTED PROPERTIES - SELECTORES
    // ========================================

    /**
     * Lista de categorías para filtro
     */
    #[Computed]
    public function categories()
    {
        return Category::orderBy('name', 'asc')->get();
    }

    /**
     * Lista de clientes para filtro
     */
    #[Computed]
    public function customers()
    {
        return Customer::orderBy('name', 'asc')->get();
    }

    /**
     * Lista de usuarios para filtro
     */
    #[Computed]
    public function users()
    {
        return User::orderBy('name', 'asc')->get();
    }

    // ========================================
    // RENDER
    // ========================================

    /**
     * Renderiza el componente
     */
    public function render()
    {
        // Query para la tabla de órdenes
        $orders = $this->filteredOrders
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('id', 'like', '%' . $this->search . '%')
                        ->orWhereHas('customer', function ($customerQuery) {
                            $customerQuery->where('name', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.sales-report', [
            'orders' => $orders
        ]);
    }

    // ========================================
    // MÉTODOS DE FILTROS
    // ========================================

    /**
     * Establece las fechas según el período seleccionado
     */
    public function setDatesByPeriod(): void
    {
        $now = Carbon::now();

        switch ($this->period) {
            case 'today':
                $this->dateFrom = $now->toDateString();
                $this->dateTo = $now->toDateString();
                $this->showDatePicker = false;
                break;

            case 'week':
                $this->dateFrom = $now->startOfWeek()->toDateString();
                $this->dateTo = $now->endOfWeek()->toDateString();
                $this->showDatePicker = false;
                break;

            case 'month':
                $this->dateFrom = $now->startOfMonth()->toDateString();
                $this->dateTo = $now->endOfMonth()->toDateString();
                $this->showDatePicker = false;
                break;

            case 'year':
                $this->dateFrom = $now->startOfYear()->toDateString();
                $this->dateTo = $now->endOfYear()->toDateString();
                $this->showDatePicker = false;
                break;

            case 'custom':
                // Mantener las fechas actuales
                $this->showDatePicker = true;
                break;
        }
    }

    /**
     * Cambia el período del reporte
     */
    public function changePeriod(string $period): void
    {
        $this->period = $period;
        $this->setDatesByPeriod();
    }

    /**
     * Limpia todos los filtros
     */
    public function clearFilters(): void
    {
        $this->reset([
            'period',
            'dateFrom',
            'dateTo',
            'filterCategory',
            'filterCustomer',
            'filterUser',
            'filterStatus',
            'search'
        ]);

        $this->period = 'today';
        $this->setDatesByPeriod();
        $this->resetPage();
    }

    /**
     * Alterna la visibilidad de filtros avanzados
     */
    public function toggleFilters(): void
    {
        $this->showFilters = !$this->showFilters;
    }

    // ========================================
    // MÉTODOS DE EXPORTACIÓN (PREPARADOS)
    // ========================================

    /**
     * Exporta el reporte a PDF
     * NOTA: Implementar con DomPDF o similar
     */
    public function exportPDF(): void
    {
        // TODO: Implementar exportación a PDF
        $this->dispatch('notify', [
            'type' => 'info',
            'message' => 'Exportación a PDF próximamente disponible'
        ]);
    }

    /**
     * Exporta el reporte a Excel
     * NOTA: Implementar con Laravel Excel
     */
    public function exportExcel(): void
    {
        // TODO: Implementar exportación a Excel
        $this->dispatch('notify', [
            'type' => 'info',
            'message' => 'Exportación a Excel próximamente disponible'
        ]);
    }

    /**
     * Imprime el reporte
     */
    public function printReport(): void
    {
        $this->dispatch('print-report');
    }

    // ========================================
    // MÉTODOS AUXILIARES
    // ========================================

    /**
     * Formatea un monto a moneda
     */
    public function formatCurrency(float $amount): string
    {
        return '$' . number_format($amount, 2);
    }

    /**
     * Formatea un porcentaje
     */
    public function formatPercentage(float $percentage): string
    {
        $sign = $percentage >= 0 ? '+' : '';
        return $sign . number_format($percentage, 1) . '%';
    }
}
