<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderClinicDiary extends Model
{
    protected $table = 'b0306_diary';

    protected $fillable = ['witness_name', 'public_flag', 'happened_at', 'follow_up_on', 'closed_flag', 'entry_body'];

    protected $casts = ['public_flag' => 'boolean', 'happened_at' => 'datetime', 'follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
