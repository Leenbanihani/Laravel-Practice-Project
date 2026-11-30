<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class reviews extends Model
{
   function books(){
        return $this->belongsTo(books::class);
    }
}
