<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class authors extends Model
{
    function books(){
        return $this->hasMany(books::class);
    }
}
