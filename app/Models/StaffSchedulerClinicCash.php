<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffSchedulerClinicCash extends Model
{
    protected $table = 'b0292_cash';

    protected $fillable = ['currency_code', 'issued_on', 'due_on', 'tax_amount', 'method_name', 'money_state'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'tax_amount' => 'decimal:2'];
}
