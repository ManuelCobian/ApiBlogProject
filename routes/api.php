<?php

use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('auth/login', [AuthController::class, 'login']);
Route::post('auth/logout', [AuthController::class, 'logout']);
Route::post('auth/refresh', [AuthController::class, 'refresh']);
Route::post('auth/me', [AuthController::class, 'me']);

/*Route::get('/', function () {
    return response()->json([
        'message' => "Hola desde Api",
    ]);
});
Route::get('users', [UserController::class, 'index']);

Route::post('users', [UserController::class, 'store']);

Route::get('users/{id}', [UserController::class, 'show']);

Route::put('users/{id}',[UserController::class, 'update'] );


Route::delete('user/{$id}',[UserController::class, 'destroy'] );*/

Route::apiResource('users',UserController::class);
Route::apiResource('tasks',TaskController::class);

