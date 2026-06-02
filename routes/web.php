<?php

use App\Http\Controllers\EquipamentosController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Tipos_equipamentoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('tipos_equipamentos', Tipos_equipamentoController::class);
    Route::resource('equipamentos', EquipamentosController::class);
});

require __DIR__.'/auth.php';