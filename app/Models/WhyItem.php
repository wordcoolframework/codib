<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class WhyItem extends Model
{
    use HasTranslations;

    protected $fillable = ['title_en', 'title_fa', 'desc_en', 'desc_fa', 'sort'];
}
