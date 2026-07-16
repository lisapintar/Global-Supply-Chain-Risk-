<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsCache extends Model
{
    protected $table = 'news_cache';

    protected $fillable = [
        'title', 'description', 'url', 'source', 'category',
        'sentiment', 'positive_score', 'negative_score',
        'published_at', 'cached_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'cached_at'    => 'datetime',
    ];
}
