<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class authors extends Model
//id, name, country (nullable), bio (text, nullable), timestamps

{ 
    use hasfactory;
    protected static function newFactory()
{
    return \Database\Factories\AuthorFactory::new();
}
      protected $table = 'authors';
    protected $fillable = ['name', 'country', 'bio']; 
    protected $guarded =['id'];
    function books(){
        
        return $this->hasMany(books::class,'author_id');
    }
}
