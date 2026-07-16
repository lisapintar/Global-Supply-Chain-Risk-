<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeatherCache extends Model
{
    protected $table = 'weather_cache';

    protected $fillable = [
        'country_code', 'temperature', 'rainfall',
        'wind_speed', 'weather_condition', 'storm_risk', 'cached_at',
    ];

    protected $casts = ['cached_at' => 'datetime'];
}
