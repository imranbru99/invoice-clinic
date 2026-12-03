<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceClinicDiary extends Model
{
    protected $table = 'b0322_diary';

    protected $fillable = ['attachment_ref', 'minutes_spent', 'public_flag', 'happened_at', 'closed_flag', 'severity'];

    protected $casts = ['public_flag' => 'boolean', 'happened_at' => 'datetime', 'closed_flag' => 'boolean'];
}
