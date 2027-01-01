<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'slug', 'title_en', 'title_fa', 'excerpt_en', 'excerpt_fa',
        'body_en', 'body_fa', 'is_active', 'sort',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort');
    }
}