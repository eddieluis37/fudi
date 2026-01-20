<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\CashSession;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;

class CashSessionHistory extends Component
{
    use WithPagination;

    // ========================================
    // PROPIEDADES
    // ========================================

    // Filtros
    public string $search = '';
    public string $filterStatus = 'all';
    public string $filterUser = 'all';
    public string $dateFrom = '';
    public string $dateTo = '';

    // Modal de detalle
    public bool $showDetailModal = false;
    public ?int $selectedSessionId = null;

    // Modal de aprobación (solo admin)
    public bool $showApprovalModal = false;
    public string $approvalAction = ''; // 'approve' o 'reject'
    public string $approvalNotes = '';

    public bool $isAdmin = false;

    protected $paginationTheme = 'tailwind';

    // ========================================
    // LIFECYCLE HOOKS
    // ========================================

    public function mount(): void
    {
        // Verificar si es admin
        $this->isAdmin = Auth::user()->profile === 'Admin';

        // Establecer fechas por defecto (últimos 30 días)
        $this->dateFrom = now()->subDays(30)->format('Y-m-d');
        $this->dateTo = now()->format('Y-m-d');
    }

    // ========================================
    // COMPUTED PROPERTIES
    // ========================================

    /**
     * Obtiene todos los usuarios para el filtro
     */
    #[Computed]
    public function users()
    {
        return User::orderBy('name', 'asc')->get();
    }

    /**
     * Obtiene la sesión seleccionada
     */
    #[Computed]
    public function selectedSession(): ?CashSession
    {
        if (!$this->selectedSessionId) {
            return null;
        }

        return CashSession::with(['user', 'approver', 'orders'])
            ->find($this->selectedSessionId);
    }

    /**
     * Obtiene estadísticas del historial
     */
    #[Computed]
    public function stats(): array
    {
        $query = $this->getBaseQuery();

        return [
            'total_sessions' => $query->count(),
            'total_sales' => $query->sum('expected_total'),
            'open_sessions' => $query->where('status', 'open')->count(),
            'pending_approval' => $query->where('status', 'closed')->count(),
        ];
    }

    // ========================================
    // MÉTODOS DE CONSULTA
    // ========================================

    /**
     * Obtiene la query base con filtros aplicados
     */
    private function getBaseQuery()
    {
        $query = CashSession::with(['user', 'approver'])
            ->when(!$this->isAdmin, function ($q) {
                // Si no es admin, solo ver sus propias sesiones
                $q->where('user_id', Auth::id());
            })
            ->when($this->search, function ($q) {
                $q->whereHas('user', function ($userQuery) {
                    $userQuery->where('name', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterStatus !== 'all', function ($q) {
                $q->where('status', $this->filterStatus);
            })
            ->when($this->filterUser !== 'all' && $this->isAdmin, function ($q) {
                $q->where('user_id', $this->filterUser);
            })
            ->when($this->dateFrom, function ($q) {
                $q->whereDate('opened_at', '>=', $this->dateFrom);
            })
            ->when($this->dateTo, function ($q) {
                $q->whereDate('opened_at', '<=', $this->dateTo);
            });

        return $query;
    }

    // ========================================
    // MÉTODOS DE FILTRADO
    // ========================================

    /**
     * Resetea la paginación cuando cambian los filtros
     */
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatedFilterUser(): void
    {
        $this->resetPage();
    }

    public function updatedDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatedDateTo(): void
    {
        $this->resetPage();
    }

    /**
     * Limpia todos los filtros
     */
    public function clearFilters(): void
    {
        $this->reset(['search', 'filterStatus', 'filterUser']);
        $this->dateFrom = now()->subDays(30)->format('Y-m-d');
        $this->dateTo = now()->format('Y-m-d');
        $this->resetPage();
    }

    // ========================================
    // MÉTODOS DE MODAL DE DETALLE
    // ========================================

    /**
     * Abre el modal de detalle de una sesión
     */
    public function viewDetails(int $sessionId): void
    {
        $this->selectedSessionId = $sessionId;
        $this->showDetailModal = true;
    }

    /**
     * Cierra el modal de detalle
     */
    public function closeDetailModal(): void
    {
        $this->showDetailModal = false;
        $this->selectedSessionId = null;
    }

    // ========================================
    // MÉTODOS DE APROBACIÓN (ADMIN)
    // ========================================

    /**
     * Abre el modal de aprobación
     */
    public function openApprovalModal(int $sessionId, string $action): void
    {
        if (!$this->isAdmin) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'No tienes permisos para realizar esta acción'
            ]);
            return;
        }

        $this->selectedSessionId = $sessionId;
        $this->approvalAction = $action;
        $this->showApprovalModal = true;
    }

    /**
     * Procesa la aprobación o rechazo
     */
    public function processApproval(): void
    {
        if (!$this->isAdmin) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'No tienes permisos para realizar esta acción'
            ]);
            return;
        }

        $session = CashSession::find($this->selectedSessionId);

        if (!$session) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Sesión no encontrada'
            ]);
            return;
        }

        if ($session->status !== 'closed') {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Solo se pueden aprobar sesiones cerradas'
            ]);
            return;
        }

        DB::beginTransaction();

        try {
            $session->update([
                'status' => $this->approvalAction === 'approve' ? 'approved' : 'rejected',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'approval_notes' => $this->approvalNotes,
            ]);

            DB::commit();

            $message = $this->approvalAction === 'approve'
                ? '✅ Sesión aprobada exitosamente'
                : '❌ Sesión rechazada';

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => $message
            ]);

            $this->closeApprovalModal();
        } catch (\Exception $e) {
            DB::rollback();

            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Error al procesar la aprobación: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Cierra el modal de aprobación
     */
    public function closeApprovalModal(): void
    {
        $this->showApprovalModal = false;
        $this->selectedSessionId = null;
        $this->approvalAction = '';
        $this->approvalNotes = '';
    }

    // ========================================
    // MÉTODOS DE EXPORTACIÓN
    // ========================================

    /**
     * Exporta a PDF (pendiente implementación)
     */
    public function exportPDF(): void
    {
        $this->dispatch('notify', [
            'type' => 'info',
            'message' => '📄 Exportación a PDF - Funcionalidad pendiente'
        ]);
    }

    /**
     * Exporta a Excel (pendiente implementación)
     */
    public function exportExcel(): void
    {
        $this->dispatch('notify', [
            'type' => 'info',
            'message' => '📊 Exportación a Excel - Funcionalidad pendiente'
        ]);
    }

    // ========================================
    // RENDER
    // ========================================

    #[Layout('layouts.admin')]
    public function render()
    {
        $sessions = $this->getBaseQuery()
            ->orderBy('opened_at', 'desc')
            ->paginate(15);

        return view('livewire.cash-session-history', [
            'sessions' => $sessions
        ]);
    }
}
