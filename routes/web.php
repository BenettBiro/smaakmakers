<?php

use App\Http\Controllers\KeukenController;
use App\Http\Controllers\ReceptController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/info', function () {
    return view('info');
});
Route::get('/keukens/{keuken}', [KeukenController::class, 'show']);
Route::get('/keukens', [KeukenController::class, 'index']);
Route::get('/recepts', [ReceptController::class, 'index']);
Route::get('/recepts/{recepts}', [ReceptController::class, 'show']);