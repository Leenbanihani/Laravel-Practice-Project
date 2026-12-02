<?php

namespace App\Http\Controllers;

use App\Models\authors;

 class authorcontroller extends Controller
{
function index(){
    $authors = authors::withCount('books')->get();

    return view('authors', compact('authors'));
}
   
}