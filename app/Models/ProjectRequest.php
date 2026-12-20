<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectRequest extends Model
{
    public static array $statusLabels = [
        'new' => 'جدید',
        'in_review' => 'در حال بررسی',
        'contacted' => 'تماس گرفته شد',
        'closed' => 'بسته',
    ];

    protected $fillable = [
        'name', 'email', 'phone', 'company', 'project_type', 'budget', 'timeline',
        'description', 'attachments', 'status',
    ];

    protected $casts = ['attachments' => 'array'];

    public function getStatusLabelAttribute(): string
    {
        return self::$statusLabels[$this->status] ?? (string) $this->status;
    }
}
