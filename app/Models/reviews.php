<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class reviews extends Model
{ //reviews:	id, book_id (foreignUuid), reviewer_name, rating (1–5), comment (text), timestamps
    use hasfactory;
    public static function newFactory()
{
    return \Database\Factories\ReviewFactory::new();
}
    protected $table = 'reviews';
    protected $fillable = [ 'book_id', 'reviewer_name', 'rating', 'comment'];
    protected $guarded = ['id'];
   function books(){
        return $this->belongsTo(books::class, 'book_id');
    }
}
