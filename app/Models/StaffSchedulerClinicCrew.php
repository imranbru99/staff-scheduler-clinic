<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffSchedulerClinicCrew extends Model
{
    protected $table = 'b0292_crew';

    protected $fillable = ['skill_name', 'review_on', 'badge_code', 'shift_name', 'hourly_rate', 'hours_week'];

    protected $casts = ['review_on' => 'date', 'hourly_rate' => 'decimal:2'];
}
