<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViewingSchedulerParty extends Model
{
    protected $table = 'b0408_party';

    protected $fillable = ['account_name', 'contact_name', 'since_on', 'due_on', 'tax_amount', 'condition_note'];

    protected $casts = ['since_on' => 'date', 'due_on' => 'date', 'tax_amount' => 'decimal:2'];
}
