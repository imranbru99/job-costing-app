<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobCostingAppCash extends Model
{
    protected $table = 'b0222_cash';

    protected $fillable = ['payer_name', 'due_on', 'paid_amount', 'method_name', 'chase_on', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'paid_amount' => 'decimal:2', 'chase_on' => 'date', 'approved_flag' => 'boolean'];
}
