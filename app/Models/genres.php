<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class genres extends Model
{ protected $table = 'genres';
    //id, name (unique), slug (unique), timestamps
    protected $fillable = ['name', 'slug'];
    protected $guarded =['id'];
      function books()
    {
        return $this->belongsToMany(books::class, 'book_genres', 'genre_id', 'book_id');
    }
}
