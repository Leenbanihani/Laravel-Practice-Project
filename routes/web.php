<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\bookcontroller;
        /*Route::get('/', function () {
            return view('books');

        });*/
              Route::get('/genres', function () {
            return view('genres');

        });
                Route::get('/authors', function () {
                return view('authors');
    
            });
     Route::get('/books', [bookcontroller::class, 'index']);
     Route::get('/books/{id}', [bookcontroller::class, 'show']);
       Route::get('/authors/{id}', [bookcontroller::class, 'author']);
   
