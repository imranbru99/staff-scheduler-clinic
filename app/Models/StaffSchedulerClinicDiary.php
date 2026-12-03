<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffSchedulerClinicDiary extends Model
{
    protected $table = 'b0292_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'attachment_ref', 'minutes_spent', 'next_step', 'happened_at'];

    protected $casts = ['follow_up_on' => 'date', 'happened_at' => 'datetime'];
}
