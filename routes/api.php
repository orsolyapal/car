<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\CarController;
use App\Http\Controllers\api\ColorController;
use App\Http\Controllers\api\TypeController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/cars', [CarController::class, 'index']);
Route::get('/cars/{name}', [CarController::class, 'show']);
Route::post('/cars', [CarController::class, 'create']);
Route::put('/cars/{id}', [CarController::class, 'update']);
Route::delete('/cars/{id}', [CarController::class, 'destroy']);

Route::get('/colors', [ColorController::class, 'index']);
Route::get('/colors/{color}', [ColorController::class, 'show']);
Route::post('/colors', [ColorController::class, 'create']);
Route::put('/colors/{id}', [ColorController::class, 'update']);
Route::delete('/colors/{id}', [ColorController::class, 'destroy']);

Route::get('/types', [TypeController::class, 'index']);
Route::get('/types/{type}', [TypeController::class, 'show']);
Route::post('/types', [TypeController::class, 'create']);
Route::put('/types/{id}', [TypeController::class, 'update']);
Route::delete('/types/{id}', [TypeController::class, 'destroy']);
 