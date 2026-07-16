<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EconomicDataCache extends Model
{
    protected $table = 'economic_data_cache';
    protected $fillable = ['country_code', 'indicator', 'value', 'year', 'cached_at'];
    protected $casts = ['cached_at' => 'datetime'];
}
