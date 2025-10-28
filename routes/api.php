<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\LibraryController;
use App\Http\Controllers\Api\BookController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

# ========== AUTH ==========
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

# ========== HOME ==========
Route::get('/home', [HomeController::class, 'index']);
Route::get('/events/{id}', [HomeController::class, 'eventDetail']);

# ========== BOOKS ==========
Route::get('/books', [BookController::class, 'index']);
Route::get('/books/search', [BookController::class, 'search']);      
Route::get('/books/{id}', [BookController::class, 'show']);  

# ========== ROUTE YANG PERLU LOGIN ==========
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/books/{id}/read', [BookController::class, 'readNow']); 

    Route::get('/library', [LibraryController::class, 'index']); 
    Route::post('/library/add/{bookId}', [LibraryController::class, 'addBook']);
    Route::delete('/library/remove/{bookId}', [LibraryController::class, 'removeBook']);
});
