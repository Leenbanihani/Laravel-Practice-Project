<?php

namespace App\Http\Controllers;

use App\Models\authors;

 class authorcontroller extends Controller
{
    function index(){
        $auth=authors::all();//get all authors from authors table
        return 'this is author controller';
        //return response()->json($auth);
    }
   
}