<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ShortUrlController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/', function () {

    return 'API is working';

});

Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);


Route::get('/login', fn () => response()->json(['message' => 'Please log in to access this resource'], 405))->name('login');

Route::get('/s/{shortCode}', [ShortUrlController::class, 'redirectToOriginalUrl']);

// User Data Read, Update, Delete
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', [UserController::class, 'getUser']);
    Route::put('/user/logout', [UserController::class, 'logout']);
    Route::post('/shorten-url', [ShortUrlController::class, 'createShortUrl']);



});


