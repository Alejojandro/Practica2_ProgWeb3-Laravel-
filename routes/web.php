<?php

use App\Http\Controllers\EmpleadosController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('empleados.index');
});
Route::get('/empleados', [EmpleadosController::class, 'index'])->name('empleados.index');
Route::get('/empleados/crear', [EmpleadosController::class, 'crear'])->name('empleados.crear');
Route::post('/empleados/store', [EmpleadosController::class, 'store'])->name('empleados.store');
Route::put('/empleados/{empleado}',[EmpleadosController::class, 'update'])->name('empleados.update');
Route::get('/empleados/{empleado}/editar', [EmpleadosController::class, 'edit'])->name('empleados.edit');
Route::get('/empleados/{empleado}/eliminar', [EmpleadosController::class, 'destroy'])->name('empleados.destroy');