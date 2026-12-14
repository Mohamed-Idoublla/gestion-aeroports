<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AeroportController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/aeroports', [AeroportController::class, 'index'])->name('aeroports.index');

Route::get('/aeroports/create', [AeroportController::class, 'create'])->name('aeroports.create');

Route::post('/aeroports', [AeroportController::class, 'store'])->name('aeroports.store');

Route::get('/aeroports/{aeroport}/edit', [AeroportController::class, 'edit'])->name('aeroports.edit');

Route::put('/aeroports/{aeroport}', [AeroportController::class, 'update'])->name('aeroports.update');

Route::delete('/aeroports/{aeroport}', [AeroportController::class, 'destroy'])->name('aeroports.destroy');

//Terminal routes
use App\Http\Controllers\TerminalController;
Route::get('/terminals', [TerminalController::class, 'index'])->name('terminals.index');
Route::get('/terminals/create', [TerminalController::class, 'create'])->name('terminals.create');
Route::post('/terminals', [TerminalController::class, 'store'])->name('terminals.store');
Route::get('/terminals/{terminal}/edit', [TerminalController::class, 'edit'])->name('terminals.edit');
Route::put('/terminals/{terminal}', [TerminalController::class, 'update'])->name('terminals.update');
Route::delete('/terminals/{terminal}', [TerminalController::class, 'destroy'])->name('terminals.destroy');