<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantKpiCash extends Model
{
    protected $table = 'b0142_cash';

    protected $fillable = ['money_title', 'tax_amount', 'method_name', 'reference_code', 'late_fee', 'money_note'];

    protected $casts = ['tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
