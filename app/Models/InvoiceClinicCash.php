<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceClinicCash extends Model
{
    protected $table = 'b0322_cash';

    protected $fillable = ['currency_code', 'late_fee', 'issued_on', 'net_amount', 'method_name', 'money_state'];

    protected $casts = ['late_fee' => 'decimal:2', 'issued_on' => 'date', 'net_amount' => 'decimal:2'];
}
