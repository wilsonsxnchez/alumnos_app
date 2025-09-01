<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminUserController;
use Illuminate\Support\Facades\Route;

// Página de bienvenida
Route::get('/', function () {
    return view('welcome');
});

// Dashboard protegido
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->is_admin) {
        // Administrador: listado de usuarios
        return redirect()->route('admin.users.index');
    }

    // Alumno: mostrar su propio perfil
    return redirect()->route('profile.show');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rutas de administración (solo admins)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/{user}', [AdminUserController::class, 'show'])->name('admin.users.show');
});

// Rutas de perfil de usuario
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');        // mostrar perfil
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');   // editar perfil
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');    // guardar cambios
});

// Rutas de autenticación (login, registro, etc.)
require __DIR__.'/auth.php';