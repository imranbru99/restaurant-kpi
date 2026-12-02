<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantKpiDiary extends Model
{
    protected $table = 'b0142_diary';

    protected $fillable = ['owner_name', 'location_name', 'cost_impact', 'public_flag', 'happened_on', 'happened_at'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
