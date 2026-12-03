<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViewingSchedulerDiary extends Model
{
    protected $table = 'b0408_diary';

    protected $fillable = ['witness_name', 'minutes_spent', 'next_step', 'follow_up_on', 'closed_flag', 'entry_body'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
