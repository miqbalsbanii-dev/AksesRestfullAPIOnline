<?php

use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'Selamat datang di Kitchen-Synch Laravel RESTful API (Modul 11)',
        'framework' => 'Laravel '.app()->version(),
        'error' => false,
    ]);
});

Route::get('/login', [UserController::class, 'login']);
Route::get('/users', [UserController::class, 'index']);
Route::get('/users/{id}', [UserController::class, 'show'])->whereNumber('id');
Route::post('/users', [UserController::class, 'register']);
Route::put('/users', [UserController::class, 'update']);
Route::delete('/users/{id}', [UserController::class, 'destroy'])->whereNumber('id');
