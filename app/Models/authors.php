<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class authors extends Model
//id, name, country (nullable), bio (text, nullable), timestamps

{   protected $table = 'authors';
    protected $fillable = ['name', 'country', 'bio']; 
    protected $guarded =['id'];
    function books(){
        
        return $this->hasMany(books::class,'author_id');
    }
}
