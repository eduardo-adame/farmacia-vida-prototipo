<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\UsuarioController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;

// ── Autenticación ──────────────────────────────────────────
Route::get('/',       [LoginController::class, 'showLoginForm'])->name('login');
Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout',[LoginController::class, 'logout'])->name('logout');

// ── Área autenticada ───────────────────────────────────────
Route::middleware(['auth', 'sesion.activa'])->group(function () {

    // Panel de Inicio (CU-02)
    Route::get('/panel-inicio', [PanelController::class, 'index'])->name('panel-inicio');

    // Cambiar contraseña propia (FA_004 de CU-03)
    Route::get('/perfil/password',   [UsuarioController::class, 'showCambiarPassword'])->name('perfil.password');
    Route::patch('/perfil/password', [UsuarioController::class, 'cambiarPassword'])->name('perfil.cambiar-password');

    // ── Gestión de Usuarios — solo Dueño (CU-03) ──────────
    Route::middleware('rol:dueno')->prefix('usuarios')->name('usuarios.')->group(function () {
        Route::get('/',               [UsuarioController::class, 'index'])->name('index');
        Route::get('/crear',          [UsuarioController::class, 'create'])->name('create');
        Route::post('/',              [UsuarioController::class, 'store'])->name('store');
        Route::get('/{id}/editar',    [UsuarioController::class, 'edit'])->name('edit');
        Route::put('/{id}',           [UsuarioController::class, 'update'])->name('update');
        Route::patch('/{id}/estado',  [UsuarioController::class, 'toggleEstado'])->name('toggle-estado');
        Route::patch('/{id}/reset',   [UsuarioController::class, 'resetPassword'])->name('reset-password');
    });

    // ── Categorías ─────────────────────────────────────────
    Route::middleware('rol:dueno,vendedor')->prefix('categorias')->name('categorias.')->group(function () {
        Route::get('/',            [CategoriaController::class, 'index'])->name('index');
        Route::get('/crear',       [CategoriaController::class, 'create'])->name('create')->middleware('rol:dueno');
        Route::post('/',           [CategoriaController::class, 'store'])->name('store')->middleware('rol:dueno');
        Route::get('/{id}/editar', [CategoriaController::class, 'edit'])->name('edit')->middleware('rol:dueno');
        Route::put('/{id}',        [CategoriaController::class, 'update'])->name('update')->middleware('rol:dueno');
    });

    // ── Productos e inventario ─────────────────────────────
    // La búsqueda se declara antes del comodín /{id}.
    Route::middleware('rol:dueno,vendedor')
         ->get('/productos/buscar', [ProductoController::class, 'buscarAjax'])
         ->name('productos.buscar-ajax');

    Route::middleware('rol:dueno,vendedor')->prefix('productos')->name('productos.')->group(function () {
        Route::get('/',                 [ProductoController::class, 'index'])->name('index');
        Route::get('/crear',            [ProductoController::class, 'create'])->name('create')->middleware('rol:dueno');
        Route::post('/',                [ProductoController::class, 'store'])->name('store')->middleware('rol:dueno');
        Route::get('/{id}',             [ProductoController::class, 'show'])->name('show');
        Route::get('/{id}/editar',      [ProductoController::class, 'edit'])->name('edit')->middleware('rol:dueno');
        Route::put('/{id}',             [ProductoController::class, 'update'])->name('update')->middleware('rol:dueno');
        Route::delete('/{id}',          [ProductoController::class, 'destroy'])->name('destroy')->middleware('rol:dueno');
        Route::patch('/{id}/activar',   [ProductoController::class, 'activar'])->name('activar')->middleware('rol:dueno');
        Route::post('/{id}/lotes',      [LoteController::class, 'store'])->name('lotes.store')->middleware('rol:dueno');
    });

    // ── Ventas ─────────────────────────────────────────────
    Route::middleware('rol:dueno,vendedor')->prefix('ventas')->name('ventas.')->group(function () {
        Route::get('/',                [VentaController::class, 'index'])->name('index');
        Route::post('/',               [VentaController::class, 'store'])->name('store');
        Route::get('/historial',       [VentaController::class, 'historial'])->name('historial');
        Route::get('/{id}',            [VentaController::class, 'show'])->name('show');
        Route::patch('/{id}/cancelar', [VentaController::class, 'cancelar'])->name('cancelar')->middleware('rol:dueno');
    });

});
