<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Insight extends Model
{
    use HasTranslations;

    protected $fillable = [
        'slug', 'category_en', 'category_fa', 'date_en', 'date_fa', 'title_en', 'title_fa',
        'excerpt_en', 'excerpt_fa', 'body_en', 'body_fa', 'cover', 'is_active', 'sort',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort');
    }
}
