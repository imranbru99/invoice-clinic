<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceClinicCrew extends Model
{
    protected $table = 'b0322_crew';

    protected $fillable = ['emergency_name', 'shift_name', 'hired_on', 'hours_week', 'active_crew', 'overtime_ok'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
