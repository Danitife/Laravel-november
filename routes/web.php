<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RegisterController;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/login', 'login');

// Route::post('/dashboard', function () {
    //     return view('dashboard');
    // });
    Route::get('/register', [RegisterController::class, 'index']);
    Route::post('/register', [RegisterController::class, 'store']);
    
    Route::post('/dashboard', [App\Http\Controllers\DashboardController::class, 'index']);
    Route::get('all-users', [App\Http\Controllers\AllUserController::class, 'index']);

// Route::post('/dashboard', [DashboardController::class, 'index']);


Route::get('/project', function () {
    return view('project');
});
