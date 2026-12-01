<?php

namespace App\Http\Controllers;
use App\Models\books;



 class bookcontroller extends Controller
{
    function book(){
        $books=books::all();//get all books from books table
        return response()->json($books);
    }
}