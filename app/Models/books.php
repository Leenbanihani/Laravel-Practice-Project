<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;

class books extends Model
{//author_id, title, slug (unique), description (text, nullable),
// pages, price (decimal 6,2), published_year, is_available (default true), timestamps


use HasUuids; 
protected $table = 'books';

protected $primaryKey = 'id';

    /**
     * The "type" of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'string';

   
    public $incrementing = false;
 protected $fillable = ['author_id', 'title', 'slug', 'description', 'pages', 'price', 'published_year', 'is_available'];
 protected $guarded =['id'];

function authors(){

        return $this->belongsTo(authors::class, 'author_id');
    }
    function reviews(){
        return $this->hasMany(reviews::class);
    }
    function genres()
    {
        return $this->belongsToMany(genres::class, 'book_genres', 'book_id', 'genre_id');
    }
}
