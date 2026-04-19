<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TestController;
use App\Http\Controllers\Api\SuperheroeController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// UNIVERSE CRUD
Route::get('/test', [TestController::class, 'index']);
Route::get('/test/{id}', [TestController::class, 'getUniverse']);
Route::post('/create_universe', [TestController::class, 'createUniverse']);
Route::put('/update_universe/{id}', [TestController::class, 'updateUniverse']);
Route::delete('/delete_universe/{id}', [TestController::class, 'deleteUniverse']);

// SUPERHEROE CRUD
Route::get('/superheroes', [SuperheroeController::class, 'index']);
Route::get('/superheroes/{id}', [SuperheroeController::class, 'getSuperhero']);
Route::post('/create_superhero', [SuperheroeController::class, 'createSuperhero']);
Route::put('/update_superhero/{id}', [SuperheroeController::class, 'updateSuperhero']);
Route::delete('/delete_superhero/{id}', [SuperheroeController::class, 'deleteSuperhero']);