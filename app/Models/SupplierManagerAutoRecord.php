<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerAutoRecord extends Model
{
    protected $table = 'b0746_record';

    protected $fillable = ['job_card', 'plate_no', 'due_on', 'priority_band', 'external_ref', 'condition_note'];

    protected $casts = ['due_on' => 'date'];
}
