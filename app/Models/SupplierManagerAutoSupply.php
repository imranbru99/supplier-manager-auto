<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerAutoSupply extends Model
{
    protected $table = 'b0746_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'lead_days', 'next_delivery', 'contact_name', 'warehouse_name'];

    protected $casts = ['next_delivery' => 'date'];
}
