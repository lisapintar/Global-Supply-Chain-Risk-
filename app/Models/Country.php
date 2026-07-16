<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $fillable = [
        'name', 'code', 'region', 'capital', 'lat', 'lng',
        'currency_code', 'currency_name', 'population', 'flag_url',
    ];

    public function latestRiskScore()
    {
        return $this->hasOne(RiskScore::class, 'country_code', 'code')->latestOfMany('calculated_at');
    }

    public function riskScores()
    {
        return $this->hasMany(RiskScore::class, 'country_code', 'code');
    }

    public function weatherCache()
    {
        return $this->hasOne(WeatherCache::class, 'country_code', 'code')->latestOfMany('cached_at');
    }
}
