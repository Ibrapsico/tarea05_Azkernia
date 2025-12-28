<?php

use Illuminate\Support\Facades\Route;

// - Importamos nuestros controladores:
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;



// - Creamos las nuevas rutas:
Route::resource('posts', PostController::class);
Route::post('posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');









// - Mensaje Bienvenida:
// Route::get('/', function () {return view('welcome'); });
