<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', [PostController::class, 'index'])->name('welcome');

Route::get('/about', function () {
    return view('about', ['title' => 'about']);
})->name('about');

Route::get('/contact', function () {
    return view('contact', ['title' => 'contact']);
})->name('contact');

Route::get('/parametre', function () {
    return view('parametre', ['title' => 'parametre']);
})->name('parametre');

require __DIR__.'/posts.php';