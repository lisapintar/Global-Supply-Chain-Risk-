<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurrencyCache extends Model
{
    protected $table = 'currency_cache';

    protected $fillable = ['base_currency', 'target_currency', 'rate', 'cached_at'];

    protected $casts = ['cached_at' => 'datetime'];
}
