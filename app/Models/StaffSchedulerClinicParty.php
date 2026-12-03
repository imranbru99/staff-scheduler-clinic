<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffSchedulerClinicParty extends Model
{
    protected $table = 'b0292_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'balance_due', 'contact_name', 'opened_on'];

    protected $casts = ['balance_due' => 'decimal:2', 'opened_on' => 'date'];
}
