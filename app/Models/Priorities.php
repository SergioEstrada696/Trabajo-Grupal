<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Priorities extends Model
{
    protected $fillable = [
        'name',
        'descripcion',
        'level'
    ];
}
