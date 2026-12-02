<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantKpiRecord extends Model
{
    protected $table = 'b0142_record';

    protected $fillable = ['ticket_no', 'table_code', 'course_name', 'bill_total', 'owner_name', 'renewal_on'];

    protected $casts = ['bill_total' => 'decimal:2', 'renewal_on' => 'date'];
}
