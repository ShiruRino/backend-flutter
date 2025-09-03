<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiAuthController;
use App\Http\Controllers\ApiInstrukturController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::apiResource('students', ApiInstrukturController::class);
Route::get('students/email/{email}', [ApiInstrukturController::class,'showEmail']);

Route::post('login', [ApiAuthController::class, 'login']);
