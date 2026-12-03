<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViewingSchedulerCrew extends Model
{
    protected $table = 'b0408_crew';

    protected $fillable = ['phone_no', 'hours_week', 'active_crew', 'station_name', 'crew_note', 'emergency_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
