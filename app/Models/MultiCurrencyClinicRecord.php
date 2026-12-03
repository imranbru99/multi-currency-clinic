<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyClinicRecord extends Model
{
    protected $table = 'b0336_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'channel_name', 'window_end', 'tax_amount'];

    protected $casts = ['fee_amount' => 'decimal:2', 'window_end' => 'datetime', 'tax_amount' => 'decimal:2'];
}
