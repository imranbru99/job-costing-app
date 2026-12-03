<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobCostingAppSupply extends Model
{
    protected $table = 'b0222_supply';

    protected $fillable = ['item_name', 'last_cost', 'lead_days', 'contact_name', 'min_order', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
