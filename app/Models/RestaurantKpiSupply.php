<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantKpiSupply extends Model
{
    protected $table = 'b0142_supply';

    protected $fillable = ['supplier_name', 'preferred', 'min_order', 'contract_until', 'tax_number', 'currency_code'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
