<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// 🔹 Al entrar a la raíz → mostrar login directamente
Route::get('/', function () {
    return view('auth.login'); // ✅ resources/views/auth/login.blade.php
})->name('login');

// 🔹 Rutas protegidas (solo si el usuario está autenticado)
Route::middleware(['auth'])->group(function () {

    // 🚀 Dashboard de Administrador
    Route::get('/admin/dashboard', function () {
        return view('dashboard_admin'); // ✅ resources/views/dashboard_admin.blade.php
    })->name('admin.dashboard');

    // 🚀 Dashboard de Operador
    Route::get('/operador/dashboard', function () {
        return view('dashboard_operador'); // ✅ resources/views/dashboard_operador.blade.php
    })->name('operador.dashboard');

    // Perfil (para ambos roles)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 🔹 Rutas de autenticación (login, logout, registro si está activo, etc.)
require __DIR__.'/auth.php';
