<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CashSession;
use Symfony\Component\HttpFoundation\Response;

class CheckCashSession
{

    public function handle(Request $request, Closure $next): Response
    {
        // Si el usuario no está autenticado, dejar pasar
        if (!Auth::check()) {
            return $next($request);
        }

        // Rutas excluidas de la validación
        $excludedRoutes = [
            'login',
            'logout',
            'register',
            'password.*',
            'profile.*',
            'cash-session.*',
            'setup.wizard',
        ];

        // Verificar si la ruta actual está excluida
        foreach ($excludedRoutes as $pattern) {
            if ($request->routeIs($pattern)) {
                return $next($request);
            }
        }
        if (Auth()->user()->profile == 'Admin') return $next($request);

        // Verificar si el usuario tiene una sesión de caja abierta
        $activeCashSession = CashSession::where('user_id', Auth::id())
            ->where('status', 'open')
            ->first();

        // Si no tiene sesión abierta, redirigir al modal de apertura
        if (!$activeCashSession) {
            // Si es una petición AJAX/Livewire, retornar respuesta JSON
            if ($request->expectsJson() || $request->header('X-Livewire')) {
                return response()->json([
                    'message' => 'Debes abrir una sesión de caja para continuar',
                    'redirect' => route('cash-session.open')
                ], 403);
            }

            // Redirigir DIRECTO a la página de apertura
            return redirect()->route('cash-session.open');
        }

        // Agregar la sesión activa al request para uso posterior
        $request->attributes->add(['activeCashSession' => $activeCashSession]);

        return $next($request);
    }
}
