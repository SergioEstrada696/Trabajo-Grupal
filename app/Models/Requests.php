<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Requests extends Model
{
    protected $fillable = [
        'user_id',
        'type_id',
        'descripcion',
        'registration_date',
        'time'
    ];
}
