<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasTranslations;

    protected $fillable = [
        'num', 'slug', 'icon', 'title_en', 'title_fa', 'short_title_en', 'short_title_fa',
        'subtitle_en', 'subtitle_fa', 'short_en', 'short_fa', 'intro_en', 'intro_fa',
        'features', 'deliverables', 'tech', 'cta_en', 'cta_fa', 'is_active', 'sort',
    ];

    protected $casts = [
        'features' => 'array',
        'deliverables' => 'array',
        'tech' => 'array',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort');
    }
}
