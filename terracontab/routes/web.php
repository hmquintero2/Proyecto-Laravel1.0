<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\TerrenosController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\ContratoController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PagoCuotaController;
use App\Http\Controllers\FacturaController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/login/dashboard', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/proyectos', [ProyectoController::class, 'index'])->name('proyectos.index');
    Route::get('/proyectos/create', [ProyectoController::class, 'create'])->name('proyectos.create');
    Route::post('/proyectos', [ProyectoController::class, 'store'])->name('proyectos.store');
    Route::get('/proyectos/{proyecto}/edit', [ProyectoController::class, 'edit'])->name('proyectos.edit');
    Route::put('/proyectos/{proyecto}', [ProyectoController::class, 'update'])->name('proyectos.update');
    Route::delete('/proyectos/{proyecto}', [ProyectoController::class, 'destroy'])->name('proyectos.destroy');

    Route::get('/proyectos/{proyecto}/terrenos', [TerrenosController::class, 'index'])->name('terrenos.index');
    Route::post('/proyectos/{proyecto}/terrenos', [TerrenosController::class, 'store'])->name('terrenos.store');
    Route::get('/terrenos/{terreno}/edit', [TerrenosController::class, 'edit'])->name('terrenos.edit');
    Route::put('/terrenos/{terreno}', [TerrenosController::class, 'update'])->name('terrenos.update');
    Route::delete('/terrenos/{terreno}', [TerrenosController::class, 'destroy'])->name('terrenos.destroy');

    Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
    Route::get('/clientes/create', [ClienteController::class, 'create'])->name('clientes.create');
    Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');
    Route::get('/clientes/{cliente}/edit', [ClienteController::class, 'edit'])->name('clientes.edit');
    Route::put('/clientes/{cliente}', [ClienteController::class, 'update'])->name('clientes.update');
    Route::delete('/clientes/{cliente}', [ClienteController::class, 'destroy'])->name('clientes.destroy');

    Route::get('/clientes/{cliente}/terrenos-reservados', [ContratoController::class, 'terrenosReservados'])
        ->name('clientes.terrenos.reservados');

    Route::get('/terrenos-reservados', [ContratoController::class, 'terrenosReservados'])
        ->name('terrenos.reservados');

    Route::get('/reservas', [ReservaController::class, 'index'])->name('reservas.index');
    Route::post('/reservas', [ReservaController::class, 'store'])->name('reservas.store');
    Route::delete('/reservas/{reserva}', [ReservaController::class, 'destroy'])->name('reservas.destroy');

    Route::get('/contratos', [ContratoController::class, 'index'])->name('contratos.index');
    Route::get('/contratos/create', [ContratoController::class, 'create'])->name('contratos.create');
    Route::post('/contratos', [ContratoController::class, 'store'])->name('contratos.store');
    Route::get('/contratos/{contrato}/edit', [ContratoController::class, 'edit'])->name('contratos.edit');
    Route::put('/contratos/{contrato}', [ContratoController::class, 'update'])->name('contratos.update');
    Route::delete('/contratos/{contrato}', [ContratoController::class, 'destroy'])->name('contratos.destroy');

    Route::get('/contratos/{contrato}/pagos', [PagoController::class, 'index'])->name('contratos.pagos.index');
    Route::post('/contratos/{contrato}/pagos', [PagoController::class, 'store'])->name('contratos.pagos.store');

    Route::get('/pagos/{pago}/edit', [PagoController::class, 'edit'])->name('pagos.edit');
    Route::put('/pagos/{pago}', [PagoController::class, 'update'])->name('pagos.update');
    Route::delete('/pagos/{pago}', [PagoController::class, 'destroy'])->name('pagos.destroy');

    Route::get('/contratos/{contrato}/pagar-cuota', [PagoCuotaController::class, 'create'])->name('pagocuotas.create');
    Route::post('/contratos/{contrato}/pagar-cuota', [PagoCuotaController::class, 'store'])->name('pagocuotas.store');

    // Rutas de facturas (dentro del middleware 'auth')
    Route::get('/facturas', [FacturaController::class, 'index'])->name('facturas.index');
    Route::get('/facturas/{factura}', [FacturaController::class, 'show'])->name('facturas.show');
    Route::delete('/facturas/{factura}', [FacturaController::class, 'destroy'])->name('facturas.destroy');

    Route::post('/contratos/{contrato}/facturas/generar', [FacturaController::class, 'generar'])->name('facturas.generar');

Route::get('/facturas/{factura}', [FacturaController::class, 'show'])->name('facturas.show');
Route::get('/facturas/{factura}/descargar', [FacturaController::class, 'descargar'])
    ->name('facturas.descargar');
});