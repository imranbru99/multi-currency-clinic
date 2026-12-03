<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyClinicCash extends Model
{
    protected $table = 'b0336_cash';

    protected $fillable = ['reference_code', 'chase_on', 'currency_code', 'issued_on', 'tax_amount', 'money_state'];

    protected $casts = ['chase_on' => 'date', 'issued_on' => 'date', 'tax_amount' => 'decimal:2'];
}
