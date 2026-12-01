<?php

namespace App\Http\Controllers;
use App\Models\reviews;

 class reviewcontroller extends Controller
{
    function index(){
        $rev=reviews::all();//get all reviews from reviews table
        return response()->json($rev);
    }
}