<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class book_genre extends Model
{//book_id (foreignUuid), genre_id, unique on both together
  protected $table = 'book_genres';
    protected $fillable = ['book_id', 'genre_id'];
    

    //
}
