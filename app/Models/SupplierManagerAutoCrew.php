<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerAutoCrew extends Model
{
    protected $table = 'b0746_crew';

    protected $fillable = ['phone_no', 'hours_week', 'active_crew', 'station_name', 'shift_name', 'hourly_rate'];

    protected $casts = ['active_crew' => 'boolean', 'hourly_rate' => 'decimal:2'];
}
