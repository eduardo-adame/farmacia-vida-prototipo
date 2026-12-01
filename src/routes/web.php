<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\UsuarioController;
use App\Http\Controllers\PanelController;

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

});
