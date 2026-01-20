<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\CashSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

class OpenCashSession extends Component
{
    // ========================================
    // PROPIEDADES
    // ========================================

    public bool $showModal = false;
    public float $openingAmount = 0;
    public string $openingNotes = '';
    public bool $isProcessing = false;

    // ========================================
    // LIFECYCLE HOOKS
    // ========================================

    public function mount(): void
    {
        // Verificar si el usuario tiene una sesión abierta
        $activeSession = $this->getActiveSession();

        if (!$activeSession) {
            $this->showModal = true;
        }
    }

    // ========================================
    // COMPUTED PROPERTIES
    // ========================================

    /**
     * Obtiene la sesión activa del usuario
     */
    private function getActiveSession(): ?CashSession
    {
        return CashSession::where('user_id', Auth::id())
            ->where('status', 'open')
            ->first();
    }

    // ========================================
    // VALIDACIONES
    // ========================================

    protected function rules(): array
    {
        return [
            'openingAmount' => 'required|numeric|min:0',
            'openingNotes' => 'nullable|string|max:500',
        ];
    }

    protected function messages(): array
    {
        return [
            'openingAmount.required' => 'El monto inicial es requerido',
            'openingAmount.numeric' => 'El monto debe ser numérico',
            'openingAmount.min' => 'El monto no puede ser negativo',
            'openingNotes.max' => 'Las notas no pueden exceder 500 caracteres',
        ];
    }

    // ========================================
    // MÉTODOS PRINCIPALES
    // ========================================

    /**
     * Abre una nueva sesión de caja
     */
    public function openSession()
    {
        // Validar datos
        $this->validate();

        // Verificar nuevamente que no tenga sesión abierta
        if ($this->getActiveSession()) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Ya tienes una sesión de caja abierta'
            ]);
            return;
        }

        $this->isProcessing = true;

        DB::beginTransaction();

        try {
            // Crear nueva sesión
            $session = CashSession::create([
                'user_id' => Auth::id(),
                'opening_amount' => $this->openingAmount,
                'opening_notes' => $this->openingNotes,
                'status' => 'open',
                'opened_at' => now(),
                'opening_ip' => request()->ip(),
                'opening_user_agent' => request()->userAgent(),
            ]);

            DB::commit();

            // Notificar éxito
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => '💰 Caja abierta exitosamente con $' . number_format($this->openingAmount, 2)
            ]);

            // Cerrar modal
            $this->showModal = false;

            // Emitir evento de sesión abierta
            $this->dispatch('cashSessionOpened', sessionId: $session->id);

            // Refrescar página para aplicar middleware
            $this->dispatch('refreshPage');

            //enviamos al usuario a la ruta del POS para comenzar a vender 
            return redirect()->route('sales');
        } catch (\Exception $e) {
            DB::rollback();

            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Error al abrir la caja: ' . $e->getMessage()
            ]);
        } finally {
            $this->isProcessing = false;
        }
    }

    /**
     * Maneja la apertura forzada (cuando el usuario intenta acceder sin caja abierta)
     */
    #[On('force-open-cash-session')]
    public function forceOpen(): void
    {
        $this->showModal = true;
    }

    /**
     * Actualiza el monto desde el teclado numérico
     */
    public function updateAmount(string $value): void
    {
        // Limpiar y convertir el valor
        $cleanValue = str_replace(',', '', $value);
        $this->openingAmount = floatval($cleanValue);
    }

    /**
     * Limpia el campo de monto
     */
    public function clearAmount(): void
    {
        $this->openingAmount = 0;
    }

    // ========================================
    // RENDER
    // ========================================

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.open-cash-session');
    }
}
