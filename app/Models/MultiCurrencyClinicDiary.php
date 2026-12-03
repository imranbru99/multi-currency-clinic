<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyClinicDiary extends Model
{
    protected $table = 'b0336_diary';

    protected $fillable = ['owner_name', 'location_name', 'follow_up_on', 'entry_body', 'cost_impact', 'public_flag'];

    protected $casts = ['follow_up_on' => 'date', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
