<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CrudsController;

Route::get('/cruds', [CrudsController::class, 'index']);
Route::get('/cruds/create', [CrudsController::class, 'create']);
Route::post('/cruds', [CrudsController::class, 'create']);
Route::put('/cruds/{crud}', [CrudsController::class, 'update']);
Route::delete('/cruds/{crud}', [CrudsController::class, 'destroy']);
