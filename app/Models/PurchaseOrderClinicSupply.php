<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderClinicSupply extends Model
{
    protected $table = 'b0306_supply';

    protected $fillable = ['sku_code', 'last_cost', 'preferred', 'contact_name', 'min_order', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}
