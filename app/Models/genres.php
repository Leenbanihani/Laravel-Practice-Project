<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class genres extends Model
{
      function books()
    {
        return $this->belongsToMany(books::class);
    }
}
