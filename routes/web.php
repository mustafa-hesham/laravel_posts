<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

//User routes
Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);

Route::middleware('auth')->group(function () {
    Route::post('/logout', [UserController::class, 'logout']);
});

//Post routes
Route::middleware('auth')->group(function () {
    Route::post('/add-post', [PostController::class, 'create']);
    Route::delete('/delete-post/{post}', [PostController::class, 'delete']);
});
