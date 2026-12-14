<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AeroportController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/aeroports', [AeroportController::class, 'index']);