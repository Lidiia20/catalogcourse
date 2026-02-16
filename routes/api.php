<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TopicController;
use App\Http\Controllers\Api\LanguageController;
use App\Http\Controllers\Api\CourseController;


// Auth
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Public Catalog
Route::get('topics', [TopicController::class, 'index']);
Route::get('topics/{id}', [TopicController::class, 'show']);

Route::get('languages', [LanguageController::class, 'index']);
Route::get('languages/{id}', [LanguageController::class, 'show']);

Route::get('courses', [CourseController::class, 'index']);
Route::get('courses/{id}', [CourseController::class, 'show']);



Route::middleware('auth:sanctum')->group(function () {
    
    // Auth
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'me'])
        ->middleware('throttle:10,1'); // Limit 10 requests per minute

    
    
    Route::middleware('admin')->group(function () {
        
        // Topics Management
        Route::post('topics', [TopicController::class, 'store']);
        Route::put('topics/{id}', [TopicController::class, 'update']);
        Route::delete('topics/{id}', [TopicController::class, 'destroy']);

        // Languages Management
        Route::post('languages', [LanguageController::class, 'store'])->middleware(['auth:sanctum', 'admin']);
        Route::put('languages/{id}', [LanguageController::class, 'update'])->middleware(['auth:sanctum', 'admin']);
        Route::delete('languages/{id}', [LanguageController::class, 'destroy'])->middleware(['auth:sanctum', 'admin']);

        // Courses Management
        Route::post('courses', [CourseController::class, 'store']);
        Route::put('courses/{id}', [CourseController::class, 'update']);
        Route::delete('courses/{id}', [CourseController::class, 'destroy']);
    });
});