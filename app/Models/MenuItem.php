<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasTranslations;

    protected $fillable = ['location', 'label_en', 'label_fa', 'url', 'parent_id', 'sort', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function children()
    {
        return $this->hasMany(MenuItem::class, 'parent_id')->orderBy('sort');
    }

    public function scopeLocation($query, string $location)
    {
        return $query->where('location', $location)->where('is_active', true)->orderBy('sort');
    }
}
