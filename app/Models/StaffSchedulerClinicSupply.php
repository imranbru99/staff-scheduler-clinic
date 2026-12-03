<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffSchedulerClinicSupply extends Model
{
    protected $table = 'b0292_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'min_order', 'contract_until', 'warehouse_name', 'currency_code'];

    protected $casts = ['contract_until' => 'date'];
}
