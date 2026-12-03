<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceClinicRecord extends Model
{
    protected $table = 'b0322_record';

    protected $fillable = ['invoice_no', 'bill_to', 'due_on', 'paid_in_full', 'consent_on_file', 'source_name'];

    protected $casts = ['due_on' => 'date', 'paid_in_full' => 'boolean', 'consent_on_file' => 'boolean'];
}
