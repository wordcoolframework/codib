<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Solution extends Model
{
    use HasTranslations;

    protected $fillable = [
        'num', 'slug', 'title_en', 'title_fa', 'short_en', 'short_fa', 'challenge_en', 'challenge_fa',
        'desc_en', 'desc_fa', 'features', 'visual', 'cta_en', 'cta_fa', 'is_active', 'sort',
    ];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort');
    }
}
