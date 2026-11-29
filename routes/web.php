<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaisController;
use App\Http\Controllers\TipoVinhoController;
use App\Http\Controllers\VinhoController;
use App\Models\Categoria;
use App\Models\Pais;
use App\Models\TipoVinho;
use App\Models\Vinho;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login')->name('inicio');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'totalVinhos' => Vinho::count(),
            'totalCategorias' => Categoria::count(),
            'totalPaises' => Pais::count(),
            'totalTipos' => TipoVinho::count(),
        ]);
    })->name('dashboard');

    Route::resource('categorias', CategoriaController::class);
    Route::resource('paises', PaisController::class);
    Route::resource('tipos-vinho', TipoVinhoController::class, [
        'parameters' => ['tipos-vinho' => 'tipoVinho'],
    ]);
    Route::resource('vinhos', VinhoController::class);
});

require __DIR__.'/settings.php';

Route::get('/home', [HomeController::class, 'index'])->name('home');
