<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\Response;

class ForceFileSessionDriver
{
    /**     
     *
     * Fuerza el uso de sesiones de archivo en lugar de base de datos
     * SOLO cuando la aplicación no está instalada o la DB no está disponible
     *     
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Solo forzar sesiones de archivo si NO está instalado
        if (!$this->isInstalled()) {
            config(['session.driver' => 'file']);
        }

        return $next($request);
    }

    /**
     * Verificar si la aplicación está instalada
     */
    private function isInstalled(): bool
    {
        // Si no existe el archivo de instalación, definitivamente no está instalado
        if (!File::exists(storage_path('installed'))) {
            return false;
        }

        // Intentar conectar a la base de datos
        try {
            DB::connection()->getPdo();

            // Verificar que exista la tabla users
            if (!DB::getSchemaBuilder()->hasTable('users')) {
                return false;
            }

            return true;
        } catch (\Exception $e) {
            // Si hay error de conexión, no está instalado correctamente
            return false;
        }
    }
}
