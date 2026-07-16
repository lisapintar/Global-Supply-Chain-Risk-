<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Port extends Model
{
    protected $fillable = [
        'port_name', 'country_code', 'country_name',
        'lat', 'lng', 'port_type', 'harbor_size',
    ];
}
