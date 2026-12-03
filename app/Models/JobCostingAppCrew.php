<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobCostingAppCrew extends Model
{
    protected $table = 'b0222_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'station_name', 'skill_name', 'overtime_ok', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'overtime_ok' => 'boolean'];
}
