<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiskAlert extends Model
{
    protected $table = 'risk_alerts';
    protected $fillable = ['country_code', 'alert_type', 'message', 'severity', 'is_read'];
    protected $casts = ['is_read' => 'boolean'];
}
