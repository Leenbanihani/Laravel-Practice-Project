<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\bookcontroller;
use App\Http\Controllers\authorcontroller;
use App\Http\Controllers\genrecontroller;
        Route::get('/', function () {
            return view('welcome');

        });
             /* Route::get('/genres', function () {
            return view('genres');

        });*/
               /* Route::get('/authors', function () {
                return view('authors');
    
            });*/
     Route::get('/books', [bookcontroller::class, 'index']);
     Route::get('/books/{id}', [bookcontroller::class, 'show']);
       Route::get('/authors/{id}', [bookcontroller::class, 'author']);
       Route::get('/authors', [authorcontroller::class, 'index']);
       Route::get('/genres', [genrecontroller::class, 'index']);
       Route::get('/genres/{id}', [genrecontroller::class, 'show']);
   

   
