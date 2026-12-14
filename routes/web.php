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