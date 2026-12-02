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
Route::resource('/keukens', KeukenController::class);
Route::resource('/recepts', ReceptController::class);
Route::get('/recepts/{recept}', [ReceptController::class, 'show']);
Route::resource('recepts', ReceptController::class);
Route::post('/recepts/{recept}/stappen', [ReceptController::class, 'stapToevoegen']);
Route::delete('/stappen/{stap}', [ReceptController::class, 'stapVerwijderen']);