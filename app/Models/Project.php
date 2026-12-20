<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

class Project extends Model
{
    use HasTranslations;

    protected $fillable = [
        'slug', 'title_en', 'title_fa', 'category', 'meta_en', 'meta_fa', 'tags', 'cover', 'cover_image', 'cover_alt',
        'is_featured', 'is_concept', 'summary_en', 'summary_fa', 'case_study', 'is_active', 'sort',
    ];

    protected $casts = [
        'tags' => 'array',
        'case_study' => 'array',
        'is_featured' => 'boolean',
        'is_concept' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort');
    }

    /**
     * Absolute URL of the uploaded cover image (or null when none is set).
     */
    public function getCoverUrlAttribute(): ?string
    {
        if (! $this->cover_image) {
            return null;
        }

        if (str_starts_with($this->cover_image, 'http://') || str_starts_with($this->cover_image, 'https://')) {
            return $this->cover_image;
        }

        return asset('storage/' . ltrim($this->cover_image, '/'));
    }

    /**
     * Alt text for the cover: manual alt, otherwise the localized project title.
     */
    public function getCoverAltTextAttribute(): string
    {
        if ($this->cover_alt) {
            return $this->cover_alt;
        }

        return (string) $this->tr('title');
    }

    /**
     * Ready-to-render cover markup: uploaded image if present, else the inline SVG.
     */
    public function coverMarkup(): HtmlString
    {
        if ($this->cover_url) {
            return new HtmlString(
                '<img src="' . e($this->cover_url) . '" alt="' . e($this->cover_alt_text) . '" loading="lazy" decoding="async" />'
            );
        }

        return new HtmlString((string) $this->cover);
    }
}
