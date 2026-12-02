<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailAccountingParty extends Model
{
    protected $table = 'b0041_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'preferred_aisle', 'opened_on', 'location_name'];

    protected $casts = ['opened_on' => 'date'];
}
