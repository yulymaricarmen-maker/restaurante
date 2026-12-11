<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\UsuarioController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'mostrarLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'iniciarSesion'])
        ->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('dashboard.index');
    })->name('dashboard');

    Route::resource('productos', ProductoController::class);

    Route::get('/inventario', [InventarioController::class, 'index'])
        ->name('inventario.index');

    Route::post('/inventario/{producto}', [InventarioController::class, 'actualizar'])
        ->name('inventario.actualizar');

    Route::get('/ventas', [VentaController::class, 'index'])
        ->name('ventas.index');

    Route::get('/ventas/create', [VentaController::class, 'create'])
        ->name('ventas.create');

    Route::post('/ventas', [VentaController::class, 'store'])
        ->name('ventas.store');


    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');

    Route::resource('usuarios', UsuarioController::class)->except(['show']);

    Route::get('/pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
    Route::get('/pedidos/create', [PedidoController::class, 'create'])->name('pedidos.create');
    Route::post('/pedidos', [PedidoController::class, 'store'])->name('pedidos.store');
    Route::post('/pedidos/{pedido}/estado', [PedidoController::class, 'actualizarEstado'])->name('pedidos.estado');
    Route::post('/logout', [AuthController::class, 'cerrarSesion'])
        ->name('logout');
});