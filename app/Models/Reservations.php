<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservations extends Model
{
    protected $fillable = [
        'user_id',
        'request_id',
        'area_id',
        'current_area_statuses',
        'priority',
        'agreed_amount',
        'start_date',
        'end_date',
        'observation'
    ];
}
