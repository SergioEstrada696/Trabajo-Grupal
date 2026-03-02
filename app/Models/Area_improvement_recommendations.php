<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area_improvement_recommendations extends Model
{
    protected $fillable = [
        'area_id',
        'current_area_statuses',
        'comment_id',
        'observation'
    ];
}
