<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class reviews extends Model
{ //reviews:	id, book_id (foreignUuid), reviewer_name, rating (1–5), comment (text), timestamps
    protected $table = 'reviews';
    protected $fillable = [ 'book_id', 'reviewer_name', 'rating', 'comment'];
    protected $guarded = ['id'];
   function books(){
        return $this->belongsTo(books::class, 'book_id');
    }
}
