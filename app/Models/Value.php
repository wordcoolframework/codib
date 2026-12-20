<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class Value extends Model
{
    use HasTranslations;

    protected $fillable = ['num', 'title_en', 'title_fa', 'subtitle_en', 'subtitle_fa', 'desc_en', 'desc_fa', 'sort'];
}
