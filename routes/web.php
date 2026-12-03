<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\ComentarioController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MarcaController;
use App\Http\Controllers\Admin\ProductoController as AdminProductoController;

//sitio publico
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
Route::get('/productos/{id}', [ProductoController::class, 'show'])->name('productos.show');
Route::get('/contacto', [ContactoController::class, 'index'])->name('contacto');
Route::post('/contacto', [ContactoController::class, 'store'])->name('contacto.enviar');

//admin
Route::prefix('admin')->name('admin.')->group(function(){

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categorias', CategoriaController::class)->except(['show', 'destroy']);
    Route::patch('categorias/{categoria}/toggle', [CategoriaController::class, 'toggle'])->name('categorias.toggle');

    Route::resource('marcas', MarcaController::class)->except(['show', 'destroy']);
    Route::patch('marcas/{marca}/toggle', [MarcaController::class, 'toggle'])->name('marcas.toggle');

    Route::resource('productos', AdminProductoController::class)->except(['show', 'destroy']);
    Route::patch('productos/{producto}/toggle', [AdminProductoController::class, 'toggle'])->name('productos.toggle');

    Route::get('comentarios', [ComentarioController::class, 'index'])->name('comentarios.index');
    Route::patch('comentarios/{comentario}/toggle', [ComentarioController::class, 'toggle'])->name('comentarios.toggle');

});