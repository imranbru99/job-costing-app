<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobCostingAppDiary extends Model
{
    protected $table = 'b0222_diary';

    protected $fillable = ['location_name', 'closed_flag', 'minutes_spent', 'next_step', 'diary_note', 'happened_on'];

    protected $casts = ['closed_flag' => 'boolean', 'happened_on' => 'date'];
}
