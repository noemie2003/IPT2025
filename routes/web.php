<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\MerchandiseController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;

Route::get('/Posts', [PostController::class, 'index']);

Route::get('/merchandise', [MerchandiseController::class, 'index']);
Route::get('/categories', [\App\Http\Controllers\CategoryController::class, 'index']);
Route::get('/orders', [OrderController::class, 'index']);
// Route::get('/', function () {
//     return view('home');
// })->name('home');

// Route::get('/about', function () {
//     return view('pages.about');
// })->name('about');

// Route::get('/contact', function () {
//     return view('pages.contact');
// })->name('contact');
