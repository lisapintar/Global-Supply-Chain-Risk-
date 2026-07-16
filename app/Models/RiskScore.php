<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiskScore extends Model
{
    protected $fillable = [
        'country_code', 'weather_score', 'inflation_score',
        'currency_score', 'news_score', 'total_score',
        'risk_level', 'calculated_at',
    ];

    protected $casts = [
        'calculated_at' => 'datetime',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_code', 'code');
    }

    public function getRiskBadgeColorAttribute(): string
    {
        return match($this->risk_level) {
            'low'      => 'success',
            'medium'   => 'warning',
            'high'     => 'danger',
            'critical' => 'dark',
            default    => 'secondary',
        };
    }
}
