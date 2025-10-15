<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OwnerController;
use App\Http\Controllers\Api\PetController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Aquí definimos todas las rutas de la API para Angular u otras apps.
|
*/

// --------------------
// Rutas CRUD Owners
// --------------------
Route::apiResource('owners', OwnerController::class);
Route::apiResource('pets', PetController::class);

Route::prefix('api')
    ->middleware('api')
    ->group(function () {

    });
