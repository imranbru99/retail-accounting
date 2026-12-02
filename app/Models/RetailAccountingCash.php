<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailAccountingCash extends Model
{
    protected $table = 'b0041_cash';

    protected $fillable = ['money_title', 'payer_name', 'money_state', 'reference_code', 'currency_code', 'money_note'];

    protected $casts = [];
}
