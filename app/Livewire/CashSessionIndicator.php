<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\CashSession;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;

class CashSessionIndicator extends Component
{
    public ?CashSession $activeSession = null;

    public function mount(): void
    {
        $this->loadActiveSession();
    }

    #[On('cashSessionOpened')]
    #[On('cashSessionClosed')]
    public function loadActiveSession(): void
    {
        $this->activeSession = CashSession::where('user_id', Auth::id())
            ->where('status', 'open')
            ->first();
    }

    public function render()
    {
        return view('livewire.cash-session-indicator');
    }
}
