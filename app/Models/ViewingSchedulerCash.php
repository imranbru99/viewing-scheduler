<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViewingSchedulerCash extends Model
{
    protected $table = 'b0408_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'late_fee', 'net_amount', 'tax_amount', 'method_name'];

    protected $casts = ['receipt_sent' => 'boolean', 'late_fee' => 'decimal:2', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
