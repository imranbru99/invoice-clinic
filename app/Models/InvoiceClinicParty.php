<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceClinicParty extends Model
{
    protected $table = 'b0322_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'next_visit', 'since_on', 'renewal_on'];

    protected $casts = ['next_visit' => 'date', 'since_on' => 'date', 'renewal_on' => 'date'];
}
