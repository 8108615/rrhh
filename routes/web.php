<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Perfil propio
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Panel Administrativo bajo prefijo /admin
    Route::prefix('admin')->group(function () {
        // Gestión de Usuarios
        Route::resource('usuarios', UserController::class)
            ->names('users')
            ->parameters(['usuarios' => 'user'])
            ->except(['show'])
            ->middleware('permission:usuarios.ver|usuarios.crear|usuarios.editar|usuarios.eliminar');

        // Gestión de Roles y Permisos
        Route::resource('roles', RoleController::class)
            ->names('roles')
            ->except(['show'])
            ->middleware('permission:roles.ver|roles.crear|roles.editar|roles.eliminar');
    });
});

require __DIR__.'/auth.php';
