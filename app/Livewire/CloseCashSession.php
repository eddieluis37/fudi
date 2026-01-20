<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\CashSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;

class CloseCashSession extends Component
{
    // ========================================
    // PROPIEDADES
    // ========================================

    public bool $showModal = false;
    public ?int $sessionId = null;

    // Montos físicos reportados por el cajero
    public float $closingCash = 0;
    public float $closingCard = 0;
    public float $closingTransfer = 0;
    public string $closingNotes = '';

    public bool $isProcessing = false;
    public bool $isAdmin = false;

    // ========================================
    // LIFECYCLE HOOKS
    // ========================================

    public function mount(): void
    {
        // Verificar si es admin
        $this->isAdmin = Auth::user()->profile === 'Admin';

        // Abrir el modal automáticamente al cargar la página (hagamos la vida fácil al usuario :))
        $this->showModal = true;
    }

    // ========================================
    // COMPUTED PROPERTIES
    // ========================================

    /**
     * Obtiene la sesión activa del usuario
     */
    #[Computed]
    public function activeSession(): ?CashSession
    {
        return CashSession::where('user_id', Auth::id())
            ->where('status', 'open')
            ->first();
    }

    /**
     * Calcula el total físico reportado
     */
    #[Computed]
    public function closingTotal(): float
    {
        return $this->closingCash + $this->closingCard + $this->closingTransfer;
    }

    /**
     * Obtiene los montos esperados calculados por el sistema
     */
    #[Computed]
    public function expectedAmounts(): array
    {
        if (!$this->activeSession) {
            return [
                'cash' => 0,
                'card' => 0,
                'transfer' => 0,
                'total' => 0,
            ];
        }

        return $this->activeSession->calculateExpectedAmounts();
    }

    /**
     * Calcula las diferencias
     */
    #[Computed]
    public function differences(): array
    {
        $expected = $this->expectedAmounts;

        return [
            'cash' => $this->closingCash - $expected['cash'],
            'card' => $this->closingCard - $expected['card'],
            'transfer' => $this->closingTransfer - $expected['transfer'],
            'total' => $this->closingTotal - $expected['total'],
        ];
    }

    // ========================================
    // VALIDACIONES
    // ========================================

    protected function rules(): array
    {
        return [
            'closingCash' => 'required|numeric|min:0',
            'closingCard' => 'required|numeric|min:0',
            'closingTransfer' => 'required|numeric|min:0',
            'closingNotes' => 'nullable|string|max:500',
        ];
    }

    protected function messages(): array
    {
        return [
            'closingCash.required' => 'El monto en efectivo es requerido',
            'closingCash.numeric' => 'El monto debe ser numérico',
            'closingCash.min' => 'El monto no puede ser negativo',
            'closingCard.required' => 'El monto en tarjeta es requerido',
            'closingCard.numeric' => 'El monto debe ser numérico',
            'closingCard.min' => 'El monto no puede ser negativo',
            'closingTransfer.required' => 'El monto en transferencia es requerido',
            'closingTransfer.numeric' => 'El monto debe ser numérico',
            'closingTransfer.min' => 'El monto no puede ser negativo',
            'closingNotes.max' => 'Las notas no pueden exceder 500 caracteres',
        ];
    }

    // ========================================
    // MÉTODOS PRINCIPALES
    // ========================================

    /**
     * Abre el modal de cierre
     */
    public function openModal(): void
    {
        if (!$this->activeSession) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'No tienes una sesión de caja abierta'
            ]);
            return;
        }

        $this->showModal = true;
    }

    /**
     * Cierra la sesión de caja
     */
    public function closeSession()
    {
        // Validar datos
        $this->validate();

        if (!$this->activeSession) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'No tienes una sesión de caja abierta'
            ]);
            return;
        }

        $this->isProcessing = true;

        DB::beginTransaction();

        try {
            // Calcular montos esperados
            $expected = $this->expectedAmounts;
            $differences = $this->differences;

            // Actualizar la sesión
            $this->activeSession->update([
                'closing_cash' => $this->closingCash,
                'closing_card' => $this->closingCard,
                'closing_transfer' => $this->closingTransfer,
                'closing_total' => $this->closingTotal,
                'closing_notes' => $this->closingNotes,
                'expected_cash' => $expected['cash'],
                'expected_card' => $expected['card'],
                'expected_transfer' => $expected['transfer'],
                'expected_total' => $expected['total'],
                'difference_cash' => $differences['cash'],
                'difference_card' => $differences['card'],
                'difference_transfer' => $differences['transfer'],
                'difference_total' => $differences['total'],
                'status' => 'closed',
                'closed_at' => now(),
                'closing_ip' => request()->ip(),
                'closing_user_agent' => request()->userAgent(),
            ]);

            DB::commit();

            // Notificar éxito
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => '✅ Caja cerrada exitosamente. Total reportado: $' . number_format($this->closingTotal, 2)
            ]);

            // Cerrar modal
            $this->showModal = false;

            // Resetear campos
            $this->reset(['closingCash', 'closingCard', 'closingTransfer', 'closingNotes']);

            // Emitir evento de sesión cerrada
            $this->dispatch('cashSessionClosed', sessionId: $this->activeSession->id);

            // Si es admin, redirigir al historial
            // Si es cajero, cerrar sesión
            if (Auth::user()->profile === 'Admin') {
                return redirect()->route('cash-session.history');
            } else {
                Auth::logout();
                request()->session()->invalidate();
                request()->session()->regenerateToken();
                return redirect()->route('login')->with('message', 'Tu turno ha finalizado. Gracias por tu trabajo!');
            }

            //
        } catch (\Exception $e) {
            DB::rollback();

            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Error al cerrar la caja: ' . $e->getMessage()
            ]);
        } finally {
            $this->isProcessing = false;
        }
    }

    /**
     * Cierra el modal
     */
    public function closeModal(): void
    {
        $this->showModal = false;
    }

    /**
     * Actualiza un monto específico desde el teclado numérico
     */
    public function updateAmount(string $field, string $value): void
    {
        $cleanValue = str_replace(',', '', $value);
        $this->$field = floatval($cleanValue);
    }

    // ========================================
    // RENDER
    // ========================================

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.close-cash-session');
    }
}
