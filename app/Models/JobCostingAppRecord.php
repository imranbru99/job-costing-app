<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobCostingAppRecord extends Model
{
    protected $table = 'b0222_record';

    protected $fillable = ['job_code', 'site_name', 'percent_done', 'due_on', 'external_ref', 'sequence_no'];

    protected $casts = ['due_on' => 'date'];
}
