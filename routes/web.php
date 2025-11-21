<?php

use App\Http\Controllers\WorldController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResonatorController;
use App\Http\Controllers\WeaponController;
use App\Http\Controllers\LoreController;

Route::get('/lore', [LoreController::class, 'index'])->name('lore');
Route::get('/weapons', [WeaponController::class, 'index'])->name('weapons');
Route::get('/world', [WorldController::class, 'index'])->name('world');


Route::get('/', [ResonatorController::class, 'index'])->name('resonators.index');
Route::get('/resonators/create', [ResonatorController::class, 'create'])->name('resonators.create');
Route::post('/resonators/create', [ResonatorController::class, 'store'])->name('resonators.store');
Route::get('/resonators/{id}', [ResonatorController::class, 'show'])->name('resonators.show');
Route::get('/resonators/{id}/edit', [ResonatorController::class, 'edit'])->name('resonators.edit');
Route::put('/resonators/{resonator}', [ResonatorController::class, 'update'])->name('resonators.update');
Route::delete('/resonators/{id}', [ResonatorController::class, 'destroy'])->name('resonators.destroy');