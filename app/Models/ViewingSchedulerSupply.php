<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViewingSchedulerSupply extends Model
{
    protected $table = 'b0408_supply';

    protected $fillable = ['contact_name', 'contract_until', 'supply_note', 'currency_code', 'last_cost', 'preferred'];

    protected $casts = ['contract_until' => 'date', 'last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
