<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\MaterialController; 

Route::resource('materiales', MaterialController::class);

/*
|--------------------------------------------------------------------------
| Rutas Base / 
|--------------------------------------------------------------------------
*/

Route::view('/', 'login');
Route::view('/inicio', 'panel_inicio');

/*
|--------------------------------------------------------------------------
| Modulo: Proveedores
|--------------------------------------------------------------------------
*/

Route::get('/proveedores', [ProveedorController::class, 'index'])->name('proveedores.index');

Route::view('/gestion_proveedores', 'proveedores.gestion')->name('proveedores.gestion');

Route::get('/proveedores/create', [ProveedorController::class, 'create'])->name('proveedores.create');
Route::post('/proveedores', [ProveedorController::class, 'store'])->name('proveedores.store');

Route::view('/form', 'proveedores.form_eval')->name('proveedores.form_eval');

Route::view('/estadisticas_proveedores', 'proveedores.analisis_desempeno')->name('proveedores.estadisticas');


/*
|--------------------------------------------------------------------------
| Modulo: Compras
|--------------------------------------------------------------------------
*/

Route::view('/gestion_com_cos', 'compras.gestion');

Route::view('/ordenes', 'compras.ordenes');

Route::view('/estadisticas_com', 'compras.estadisticas_com_cos');

/*
|--------------------------------------------------------------------------
| Modulo: Usuarios
|--------------------------------------------------------------------------
*/

Route::view('/gestion_usuarios', 'usuarios.gestion_usuarios');