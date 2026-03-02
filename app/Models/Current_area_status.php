<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Current_area_status extends Model
{
    protected $fillable = [
        'area_id',
        'area_status_id',
        'state'
    ];
}
