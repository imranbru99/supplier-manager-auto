<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerAutoCash extends Model
{
    protected $table = 'b0746_cash';

    protected $fillable = ['payer_name', 'method_name', 'reference_code', 'chase_on', 'currency_code', 'approved_flag'];

    protected $casts = ['chase_on' => 'date', 'approved_flag' => 'boolean'];
}
