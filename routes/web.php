<?php

use App\Http\Controllers\MainpageController;
use App\Http\Controllers\Categorypagecontroller;
use Illuminate\Support\Facades\Route;



Route::get('/', [MainpageController::class, 'index'])->name('home');
Route::get('/album', [MainpageController::class, 'album'])->name('album');
Route::get('/about', [MainpageController::class, 'about'])->name('about');
Route::get('/contact', [MainpageController::class, 'contact'])->name('contact');
Route::get('/restaurant', [Categorypagecontroller::class, 'restaurant'])->name('category.restaurant');
Route::get('/food', [Categorypagecontroller::class, 'food'])->name('category.food');
Route::get('/accessories', [Categorypagecontroller::class, 'accessories'])->name('category.accessories');
Route::get('/juice', [Categorypagecontroller::class, 'juice'])->name('category.juice');
Route::get('/interior', [Categorypagecontroller::class, 'interior'])->name('category.interior');
Route::get('/other', [Categorypagecontroller::class, 'other'])->name('category.other');