<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerAutoParty extends Model
{
    protected $table = 'b0746_party';

    protected $fillable = ['account_name', 'contact_name', 'due_on', 'location_name', 'handler_name', 'renewal_on'];

    protected $casts = ['due_on' => 'date', 'renewal_on' => 'date'];
}
