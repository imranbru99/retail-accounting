<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailAccountingDiary extends Model
{
    protected $table = 'b0041_diary';

    protected $fillable = ['entry_title', 'happened_at', 'location_name', 'severity', 'witness_name', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime'];
}
