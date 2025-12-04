<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/home", [PageController::class, "home"]);
Route::get("/contact", [PageController::class, "contact"]);

Route::get('/about', function () {
    return view('about', ['name' => "Daniel"]);
});

// Route::resource('posts', \App\Http\Controllers\PostController::class);
Route::resource('/posts', PostController::class);
