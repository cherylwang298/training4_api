<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;

Route::post('/login', [AuthController::class, 'login']);

// Route::middleware('token.auth')->group(function () {

//     Route::post('/logout', [AuthController::class, 'logout']);

//     Route::middleware('admin')->group(function () {
//         Route::get('/admin/books', [AdminController::class, 'books']);
//         Route::post('/admin/add-book', [AdminController::class, 'addBook']);
//     });

    
// });

Route::middleware('jwt.auth')->group(function () {
    Route::get('/books', [AdminController::class, 'books']);

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::middleware('admin')->group(function () {
        Route::get('/admin/books', [AdminController::class, 'books']);
        Route::post('/admin/add-book', [AdminController::class, 'addBook']);
    });

});