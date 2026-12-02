<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailAccountingCrew extends Model
{
    protected $table = 'b0041_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hourly_rate', 'hired_on', 'station_name', 'skill_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date'];
}
