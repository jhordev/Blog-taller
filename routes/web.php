<?php

use App\Http\Controllers\FolderController;
use Illuminate\Support\Facades\Route;

// Redireccionar la ruta raíz al listado de carpetas
Route::get('/', function () {
    return redirect()->route('folders.index');
});

// Grupo de rutas para la gestión de carpetas (CRUD)
Route::group(['prefix' => 'folders', 'as' => 'folders.'], function () {
    // Listar todas las carpetas (vista principal)
    Route::get('/', [FolderController::class, 'index'])->name('index');

    // Guardar una nueva carpeta en la base de datos
    Route::post('/', [FolderController::class, 'store'])->name('store');

    // Obtener los detalles de una carpeta específica (para edición AJAX)
    Route::get('/{folder}', [FolderController::class, 'show'])->name('show');

    // Actualizar los datos de una carpeta existente
    Route::put('/{folder}', [FolderController::class, 'update'])->name('update');

    // Eliminar una carpeta de manera lógica (Soft Delete)
    Route::delete('/{folder}', [FolderController::class, 'destroy'])->name('destroy');
});

