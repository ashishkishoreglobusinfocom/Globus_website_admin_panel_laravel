<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\MainController;
use App\Http\Controllers\Api\SupportRequestController as ApiSupportController;
use App\Http\Controllers\Api\BlogController as ApiBlogController;

Route::get('/test', [MainController::class, 'test']);
/*
Route::get('/test', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'API working'
    ]);
});
*/

Route::get('/settings', function () {
    return \App\Models\Setting::pluck('value', 'key');
});
Route::post('/contact', [ContactController::class, 'store']);
Route::get('/products', [MainController::class, 'products']);
Route::get('/project-categories', [MainController::class, 'categories']);
Route::get('/projects', [MainController::class, 'projects']);
Route::get('/events', [MainController::class, 'events']);
Route::get('/events/{slug}', [MainController::class, 'events_show']);
Route::post('support', [ApiSupportController::class, 'store']);
Route::get('blogs', [ApiBlogController::class, 'index']);
Route::get('blogs/tags', [ApiBlogController::class, 'tags']);
Route::get('blogs/{slug}', [ApiBlogController::class, 'show']);
Route::post('blogs/{blog}/like', [ApiBlogController::class, 'like']);
Route::get('blogs/{blog}/check-like', [ApiBlogController::class, 'checkLike']);
Route::post('blogs/{blog}/comment', [ApiBlogController::class, 'comment']);