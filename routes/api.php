<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\ApiV1\Controllers\PostsController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/posts', [PostsController::class, 'createPost']);
Route::get('/posts', [PostsController::class, 'index']);
Route::post('/posts/store', [PostsController::class, 'store']);
Route::delete('/posts/{id}', [PostsController::class, 'destroyPost']);
Route::PUT('/posts/{id}', [PostsController::class, 'update']);
