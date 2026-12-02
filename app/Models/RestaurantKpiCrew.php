<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantKpiCrew extends Model
{
    protected $table = 'b0142_crew';

    protected $fillable = ['crew_name', 'hours_week', 'active_crew', 'review_on', 'overtime_ok', 'language_name'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
