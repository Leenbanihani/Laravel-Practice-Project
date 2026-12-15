<?php

use App\Http\Controllers\authorcontroller;
use App\Http\Controllers\bookcontroller;
use App\Http\Controllers\genrecontroller;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');
Route::get('/books', [bookcontroller::class, 'index']);
Route::get('/books/{id}', [bookcontroller::class, 'show']);
Route::get('/authors', [authorcontroller::class, 'index']);
Route::get('/authors/{id}', [authorcontroller::class, 'show']);
Route::get('/genres', [genrecontroller::class, 'index']);
Route::get('/genres/{id}', [genrecontroller::class, 'show']);
