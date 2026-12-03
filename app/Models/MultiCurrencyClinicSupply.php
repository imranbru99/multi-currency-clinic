<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyClinicSupply extends Model
{
    protected $table = 'b0336_supply';

    protected $fillable = ['sku_code', 'preferred', 'min_order', 'warehouse_name', 'tax_number', 'currency_code'];

    protected $casts = ['preferred' => 'boolean'];
}
