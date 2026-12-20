<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Model;

class ApproachItem extends Model
{
    use HasTranslations;

    protected $fillable = ['num', 'title_en', 'title_fa', 'desc_en', 'desc_fa', 'sort'];
}
