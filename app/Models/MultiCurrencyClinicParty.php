<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyClinicParty extends Model
{
    protected $table = 'b0336_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'consent_on_file', 'patient_note', 'source_name'];

    protected $casts = ['consent_on_file' => 'boolean'];
}
