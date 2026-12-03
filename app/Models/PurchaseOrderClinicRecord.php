<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderClinicRecord extends Model
{
    protected $table = 'b0306_record';

    protected $fillable = ['po_number', 'vendor_name', 'needed_by', 'quantity_count', 'handler_name', 'approved_flag'];

    protected $casts = ['needed_by' => 'date', 'approved_flag' => 'boolean'];
}
