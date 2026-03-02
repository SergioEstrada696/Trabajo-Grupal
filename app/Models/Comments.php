<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comments extends Model
{
    protected $fillable = [
        'user_id',
        'reservation_id',
        'descripcion',
        'rating',
        'date_of_comment_posted'
    ];
}
