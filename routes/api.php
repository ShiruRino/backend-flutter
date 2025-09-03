<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiAuthController;
use App\Http\Controllers\ApiInstrukturController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::get('students', [ApiInstrukturController::class,'index']);
Route::post('students', [ApiInstrukturController::class,'store']);
Route::get('student/{id}', [ApiInstrukturController::class,'show']);
Route::put('student/{id}', [ApiInstrukturController::class,'update']);
Route::delete('student/{id}', [ApiInstrukturController::class,'destroy']);

Route::post('login', [ApiAuthController::class, 'login']);
