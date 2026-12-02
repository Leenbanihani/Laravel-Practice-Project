<?php

namespace App\Http\Controllers;
use App\Models\genres;
use App\Models\books;


 class genrecontroller extends Controller
{
   function index(){
        $genres=genres::all();//get all genres from genres table
        return view('genres',compact('genres'));
       
    }
     function show(string $id){
$genre = genres::findOrFail($id);
        $books = $genre->books()->paginate(12);
        return view('genres.show',compact('genre','books'));
    }
}