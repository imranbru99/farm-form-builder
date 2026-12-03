<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmFormBuilderSupply extends Model
{
    protected $table = 'b0528_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'lead_days', 'min_order', 'contract_until', 'currency_code'];

    protected $casts = ['contract_until' => 'date'];
}
