<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffSchedulerClinicRecord extends Model
{
    protected $table = 'b0292_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'clinical_note', 'external_ref', 'source_name'];

    protected $casts = ['fee_amount' => 'decimal:2'];
}
