<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailAccountingRecord extends Model
{
    protected $table = 'b0041_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'sold_on', 'location_name', 'source_name'];

    protected $casts = ['sold_on' => 'date'];
}
