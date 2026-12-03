<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobCostingAppParty extends Model
{
    protected $table = 'b0222_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'channel_name', 'quantity_count', 'approved_flag'];

    protected $casts = ['approved_flag' => 'boolean'];
}
