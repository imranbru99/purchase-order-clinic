<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderClinicCrew extends Model
{
    protected $table = 'b0306_crew';

    protected $fillable = ['phone_no', 'hired_on', 'station_name', 'overtime_ok', 'language_name', 'shift_name'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
