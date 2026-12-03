<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViewingSchedulerRecord extends Model
{
    protected $table = 'b0408_record';

    protected $fillable = ['property_code', 'address_line', 'agent_name', 'opened_on', 'window_end', 'tax_amount'];

    protected $casts = ['opened_on' => 'date', 'window_end' => 'datetime', 'tax_amount' => 'decimal:2'];
}
