<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class books extends Model
{
function authors(){
        return $this->belongsTo(authors::class);
    }
    function reviews(){
        return $this->hasMany(reviews::class);
    }
    function genres()
    {
        return $this->belongsToMany(genres::class);
    }
}
