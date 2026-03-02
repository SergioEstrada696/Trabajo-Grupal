<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Areas extends Model
{
    protected $fillable = [
        'name',
        'descripcion',
        'address',
        'state'
    ];
}
