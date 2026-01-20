<?php

use App\Livewire\Sales;
use App\Livewire\Users;
use App\Livewire\Products;
use App\Livewire\Customers;
use App\Livewire\Categories;
use App\Livewire\SalesReport;
use App\Livewire\SetupWizard;
use App\Livewire\SystemReset;
use App\Livewire\OpenCashSession;
use App\Livewire\CloseCashSession;
use App\Livewire\RolesPermissions;
use App\Livewire\CashSessionHistory;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;



Route::middleware(['auth', 'check.cash.session', 'role:Admin'])
    ->get('roles-permissions-manager', RolesPermissions::class)
    ->name('roles.permissions.manager');


Route::middleware(['check.installation'])->group(function () {


    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['auth', 'verified'])->name('dashboard');

    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
});




/*
|--------------------------------------------------------------------------
| Setup Wizard Routes
|--------------------------------------------------------------------------
|
| Rutas para el asistente de instalación
| El middleware 'prevent.installed' evita acceso si ya está instalado
|
*/

Route::get('/setup', SetupWizard::class)
    ->name('setup.wizard')
    ->middleware(['prevent.installed']);

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Todas las rutas de la aplicación
| El middleware 'check.installation' verifica que esté instalado
|
*/
Route::middleware(['check.installation'])->group(function () {


    // Ruta principal - Redirige al login si no está autenticado
    Route::get('/', function () {
        if (auth()->check()) {
            return redirect()->route('dashboard'); // o tu ruta de dashboard
        }
        return redirect()->route('login');
    });


    Route::middleware(['auth', 'check.cash.session'])->group(function () {
        Route::get('users', Users::class)->name('users');
        Route::get('categories', Categories::class)->name('categories');
        Route::get('customers', Customers::class)->name('customers');
        Route::get('products', Products::class)->name('products');
        Route::get('sales', Sales::class)->name('sales');
        Route::get('sales-report', SalesReport::class)->name('sales.report');
        Route::get('system/reset', SystemReset::class)->name('system.reset');

        //  Route::get('roles-permissions-manager', RolesPermissions::class)->name('roles.permissions.manager');
        //->middleware('can:view-roles');
    });
});



/*
|--------------------------------------------------------------------------
| Cash Session Routes
|--------------------------------------------------------------------------
|
| Rutas para el sistema de apertura y cierre de caja
|
*/

Route::middleware(['auth'])->group(function () {

    //Apertura de caja (sin middleware de validación)
    Route::get('/cash-session/open', OpenCashSession::class)
        ->name('cash-session.open');

    //Cierre de caja (requiere caja abierta)
    Route::get('/cash-session/close', CloseCashSession::class)
        ->middleware('check.cash.session')
        ->name('cash-session.close');

    // Historial de cajas (sin middleware de validación)
    Route::get('/cash-session/history', CashSessionHistory::class)
        ->name('cash-session.history');
});



require __DIR__ . '/auth.php';
