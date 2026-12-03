<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogFarmCrew extends Model
{
    protected $table = 'b0534_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hired_on', 'active_crew', 'badge_code', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
