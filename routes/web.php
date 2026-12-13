<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CargoController;
use App\Http\Controllers\DepartamentoController;
use App\Http\Controllers\SucursalController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\PermisoController;
use App\Http\Controllers\PlanillaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AguinaldoController;
use App\Http\Controllers\FiniquitoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Perfil propio
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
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

        // Estructura Organizacional (Sucursales, Departamentos, Cargos)
        Route::middleware('permission:empresa.ver|empresa.gestionar')->group(function () {
            Route::resource('sucursales', SucursalController::class)
                ->parameters(['sucursales' => 'sucursal'])
                ->except(['create', 'show', 'edit']);

            Route::resource('departamentos', DepartamentoController::class)
                ->except(['create', 'show', 'edit']);

            Route::resource('cargos', CargoController::class)
                ->except(['create', 'show', 'edit']);

            // Expediente de Empleados
            Route::resource('empleados', EmpleadoController::class)
                ->middleware('permission:empleados.ver|empleados.crear|empleados.editar|empleados.eliminar');

            Route::get('empleados/{empleado}/contrato', [EmpleadoController::class, 'contrato'])
                ->name('empleados.contrato')
                ->middleware('permission:empleados.ver');

            Route::get('empleados/{empleado}/certificado', [EmpleadoController::class, 'certificado'])
                ->name('empleados.certificado')
                ->middleware('permission:empleados.ver');

            // Control de Asistencia
            Route::get('asistencias', [AsistenciaController::class, 'index'])->name('asistencias.index');
            Route::post('asistencias/marcar', [AsistenciaController::class, 'marcarHoy'])->name('asistencias.marcar');
            Route::post('asistencias', [AsistenciaController::class, 'store'])->name('asistencias.store');
            Route::delete('asistencias/{asistencia}', [AsistenciaController::class, 'destroy'])->name('asistencias.destroy');

            // Vacaciones y Permisos
            Route::get('permisos', [PermisoController::class, 'index'])->name('permisos.index');
            Route::post('permisos', [PermisoController::class, 'store'])->name('permisos.store');
            Route::patch('permisos/{permiso}/resolver', [PermisoController::class, 'resolver'])
                ->name('permisos.resolver')
                ->middleware('permission:asistencia.aprobar_permisos');
            Route::delete('permisos/{permiso}', [PermisoController::class, 'destroy'])->name('permisos.destroy');

            // Planillas de Sueldos y Boletas de Pago
            Route::get('planillas', [PlanillaController::class, 'index'])->name('planillas.index');
            Route::post('planillas', [PlanillaController::class, 'store'])
                ->name('planillas.store')
                ->middleware('permission:planillas.generar');
            Route::get('planillas/{planilla}', [PlanillaController::class, 'show'])
                ->name('planillas.show')
                ->middleware('permission:planillas.ver');
            Route::patch('planillas/detalle/{detalle}', [PlanillaController::class, 'actualizarDetalle'])
                ->name('planillas.detalle.update')
                ->middleware('permission:planillas.generar');
            Route::patch('planillas/{planilla}/aprobar', [PlanillaController::class, 'aprobar'])
                ->name('planillas.aprobar')
                ->middleware('permission:planillas.aprobar');
            Route::get('boletas/{detalle}', [PlanillaController::class, 'boleta'])->name('planillas.boleta');
            Route::delete('planillas/{planilla}', [PlanillaController::class, 'destroy'])
                ->name('planillas.destroy')
                ->middleware('permission:planillas.generar');

            Route::get('planillas/{planilla}/exportar', [PlanillaController::class, 'exportarCsv'])
            ->name('planillas.exportar')
            ->middleware('permission:planillas.ver');

            // Aguinaldo de Navidad (Bolivia)
            Route::get('aguinaldos', [AguinaldoController::class, 'index'])->name('aguinaldos.index');
            Route::post('aguinaldos', [AguinaldoController::class, 'store'])->name('aguinaldos.store')->middleware('permission:planillas.generar');
            Route::get('aguinaldos/{aguinaldo}', [AguinaldoController::class, 'show'])->name('aguinaldos.show')->middleware('permission:planillas.ver');
            Route::patch('aguinaldos/{aguinaldo}/aprobar', [AguinaldoController::class, 'aprobar'])->name('aguinaldos.aprobar')->middleware('permission:planillas.aprobar');
            Route::get('aguinaldos/boleta/{detalle}', [AguinaldoController::class, 'boleta'])->name('aguinaldos.boleta');
            Route::delete('aguinaldos/{aguinaldo}', [AguinaldoController::class, 'destroy'])->name('aguinaldos.destroy')->middleware('permission:planillas.generar');

            // Finiquitos y Beneficios Sociales
            Route::get('finiquitos', [FiniquitoController::class, 'index'])->name('finiquitos.index')->middleware('permission:planillas.ver');
            Route::post('finiquitos', [FiniquitoController::class, 'store'])->name('finiquitos.store')->middleware('permission:planillas.generar');
            Route::patch('finiquitos/{finiquito}/cerrar', [FiniquitoController::class, 'cerrar'])->name('finiquitos.cerrar')->middleware('permission:planillas.aprobar');
            Route::get('finiquitos/{finiquito}/documento', [FiniquitoController::class, 'documento'])->name('finiquitos.documento');
            Route::delete('finiquitos/{finiquito}', [FiniquitoController::class, 'destroy'])->name('finiquitos.destroy')->middleware('permission:planillas.generar');
            Route::get('aguinaldos/{aguinaldo}/exportar', [AguinaldoController::class, 'exportarCsv'])
            ->name('aguinaldos.exportar')
            ->middleware('permission:planillas.ver');
        });
    });
});

require __DIR__.'/auth.php';
