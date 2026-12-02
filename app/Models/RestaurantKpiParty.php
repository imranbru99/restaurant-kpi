<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantKpiParty extends Model
{
    protected $table = 'b0142_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'account_name', 'renewal_on', 'source_name'];

    protected $casts = ['renewal_on' => 'date'];
}
