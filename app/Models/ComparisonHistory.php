<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComparisonHistory extends Model
{
    protected $table = 'comparison_history';
    protected $fillable = ['user_id', 'country_code_1', 'country_code_2'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
