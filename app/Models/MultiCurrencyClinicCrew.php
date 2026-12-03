<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiCurrencyClinicCrew extends Model
{
    protected $table = 'b0336_crew';

    protected $fillable = ['badge_code', 'language_name', 'shift_name', 'hours_week', 'active_crew', 'overtime_ok'];

    protected $casts = ['active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
