<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderClinicParty extends Model
{
    protected $table = 'b0306_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'balance_due', 'channel_name', 'sequence_no'];

    protected $casts = ['balance_due' => 'decimal:2'];
}
