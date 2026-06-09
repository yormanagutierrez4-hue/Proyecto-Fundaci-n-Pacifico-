<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\OrdenCompraController;
use App\Http\Controllers\EvaluacionController;
use App\Http\Controllers\EstadisticaController;

Auth::routes();

Auth::routes();


Route::get('/', function () {
    return Auth::check() ? redirect('/inicio') : redirect('/login');
});

// Nota: Si quieres que las estadísticas sean privadas, deberías mover esta ruta dentro del grupo 'auth' de abajo.
Route::get('/proveedores/estadisticas', [EstadisticaController::class, 'proveedores'])->name('proveedores.estadisticas');

Route::middleware('auth')->group(function () {

    // Tu inicio va directo a tu vista 'inicio.blade.php' sin pasar por controladores
    // Cambia esto:
// Route::view('/inicio', 'inicio')->name('inicio');

// Por esto:
Route::get('/inicio', [EstadisticaController::class, 'panel_inicio'])->name('inicio');

    // Módulo: Empleados
    Route::get('/mi-perfil', [EmpleadoController::class, 'perfil'])->name('empleados.perfil');
    Route::get('/empleados/papelera', [EmpleadoController::class, 'papelera'])->name('empleados.papelera');
    Route::post('/empleados/{id}/restaurar', [EmpleadoController::class, 'restaurar'])->name('empleados.restaurar');
    Route::delete('/empleados/{id}/destruir', [EmpleadoController::class, 'destruir'])->name('empleados.destruir');
    Route::resource('empleados', EmpleadoController::class);

    // Módulo: Materiales
    Route::resource('materiales', MaterialController::class);

    // Módulo: Evaluación de Proveedores y Órdenes
    Route::get('/proveedores/evaluar', [EvaluacionController::class, 'index'])->name('proveedores.eval_general');
    Route::get('/evaluaciones/historial/{id}', [EvaluacionController::class, 'historial'])->name('evaluaciones.historial');
    Route::get('/evaluaciones/orden/{id_orden}', [EvaluacionController::class, 'crearFormulario'])->name('ordenes.evaluar');
    Route::post('/evaluaciones/orden/{id_orden}', [EvaluacionController::class, 'guardarEvaluacion'])->name('ordenes.evaluar_store');

    Route::get('/evaluaciones/{id}', [EvaluacionController::class, 'show'])->name('evaluaciones.show');
    Route::get('/evaluaciones/{id}/editar', [EvaluacionController::class, 'edit'])->name('evaluaciones.edit');
    Route::put('/evaluaciones/{id}', [EvaluacionController::class, 'update'])->name('evaluaciones.update');
    Route::delete('/evaluaciones/{id}', [EvaluacionController::class, 'destroy'])->name('evaluaciones.destroy');

    // Módulo: Proveedores
    Route::prefix('proveedores')->name('proveedores.')->group(function () {
        Route::get('/trash', [ProveedorController::class, 'trash'])->name('trash');
        Route::patch('/{id}/restore', [ProveedorController::class, 'restore'])->name('restore');

        Route::get('/', [ProveedorController::class, 'index'])->name('index');
        Route::get('/create', [ProveedorController::class, 'create'])->name('create');
        Route::post('/', [ProveedorController::class, 'store'])->name('store');
        Route::get('/{proveedor}', [ProveedorController::class, 'show'])->name('show');
        Route::get('/{proveedor}/edit', [ProveedorController::class, 'edit'])->name('edit');
        Route::put('/{proveedor}', [ProveedorController::class, 'update'])->name('update'); 
        Route::delete('/{proveedor}', [ProveedorController::class, 'destroy'])->name('destroy');
    });

    // Módulo: Compras
    Route::resource('ordenes', OrdenCompraController::class);
    Route::get('/estadisticas_com', [EstadisticaController::class, 'compras'])->name('compras.estadisticas');

    // Módulo: Usuarios
    Route::view('/gestion_usuarios', 'usuarios.index');
});