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
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\PerfilController;
use App\Http\Controllers\Admin\UsuarioController;

//sitio publico
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
Route::get('/productos/{id}', [ProductoController::class, 'show'])->name('productos.show');
Route::get('/contacto', [ContactoController::class, 'index'])->name('contacto');
Route::post('/contacto', [ContactoController::class, 'store'])->name('contacto.enviar');
Route::post('/productos/{producto}/comentarios', [ProductoController::class, 'storeComentario'])->name('productos.comentarios.store');

//autenticacion
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//admin
Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function(){

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('admin.permiso:categorias')->group(function () {
        Route::resource('categorias', CategoriaController::class)->except(['show', 'destroy']);
        Route::patch('categorias/{categoria}/toggle', [CategoriaController::class, 'toggle'])->name('categorias.toggle');
    });

    Route::middleware('admin.permiso:marcas')->group(function () {
        Route::resource('marcas', MarcaController::class)->except(['show', 'destroy']);
        Route::patch('marcas/{marca}/toggle', [MarcaController::class, 'toggle'])->name('marcas.toggle');
    });

    Route::middleware('admin.permiso:productos')->group(function () {
        Route::resource('productos', AdminProductoController::class)->except(['show', 'destroy']);
        Route::patch('productos/{producto}/toggle', [AdminProductoController::class, 'toggle'])->name('productos.toggle');
    });

    Route::middleware('admin.permiso:comentarios')->group(function () {
        Route::get('comentarios', [ComentarioController::class, 'index'])->name('comentarios.index');
        Route::patch('comentarios/{comentario}/toggle', [ComentarioController::class, 'toggle'])->name('comentarios.toggle');
    });

    Route::middleware('admin.permiso:perfiles')->group(function () {
        Route::resource('perfiles', PerfilController::class)->parameters(['perfiles' => 'perfil'])->except(['show', 'destroy']);
        Route::patch('perfiles/{perfil}/toggle', [PerfilController::class, 'toggle'])->name('perfiles.toggle');
    });

    Route::middleware('admin.permiso:usuarios')->group(function () {
        Route::resource('usuarios', UsuarioController::class)->except(['show', 'destroy']);
        Route::patch('usuarios/{usuario}/toggle', [UsuarioController::class, 'toggle'])->name('usuarios.toggle');
    });

});