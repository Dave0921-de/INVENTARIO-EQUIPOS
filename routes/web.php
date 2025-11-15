<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\AssetAssignmentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Página raíz: redirige al dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard principal (protegido por auth + email verificado)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Rutas de perfil (las que Breeze crea por defecto)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Grupo de rutas del panel de administración
Route::middleware(['auth', 'verified'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // CRUD de departamentos
        Route::resource('departments', DepartmentController::class);
        // Si quieres seguir sin vista show, puedes dejar:
        // Route::resource('departments', DepartmentController::class)->except(['show']);

        // CRUD de equipos (assets)
        Route::resource('assets', AssetController::class);

        // Rutas para historial de asignaciones de equipos
        Route::post('assets/{asset}/assignments', [AssetAssignmentController::class, 'store'])
            ->name('assets.assignments.store');

        Route::put('asset-assignments/{assetAssignment}', [AssetAssignmentController::class, 'update'])
            ->name('asset-assignments.update');

        Route::delete('asset-assignments/{assetAssignment}', [AssetAssignmentController::class, 'destroy'])
            ->name('asset-assignments.destroy');

        // 🔹 Exportar inventario de equipos
        Route::get('assets-export/excel', [AssetController::class, 'exportExcel'])
            ->name('assets.export.excel');

        Route::get('assets-export/pdf', [AssetController::class, 'exportPdf'])
            ->name('assets.export.pdf');
    });

require __DIR__.'/auth.php';
