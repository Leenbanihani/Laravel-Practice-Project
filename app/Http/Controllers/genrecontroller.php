<?php

namespace App\Http\Controllers;
use App\Models\genres;


 class genrecontroller extends Controller
{
   function index(){
        $genres=genres::all();//get all genres from genres table
        return response()->json($genres);
    }
}