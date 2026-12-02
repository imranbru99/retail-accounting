<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailAccountingSupply extends Model
{
    protected $table = 'b0041_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'pack_qty', 'contract_until', 'quality_ok', 'currency_code'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
