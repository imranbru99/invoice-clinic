<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceClinicSupply extends Model
{
    protected $table = 'b0322_supply';

    protected $fillable = ['sku_code', 'lead_days', 'contact_name', 'min_order', 'warehouse_name', 'currency_code'];

    protected $casts = [];
}
