<?php

namespace App\Http\Controllers;

use App\Models\ProjectRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProjectRequestController extends Controller
{
    /**
     * Allowed attachment extensions (checked by file content, not only the name).
     */
    public const ATTACHMENT_MIMES = 'pdf,doc,docx,xls,xlsx,ppt,pptx,png,jpg,jpeg,webp,zip,rar';

    public const MAX_ATTACHMENTS = 5;

    public const MAX_ATTACHMENT_KB = 10240; // 10 MB each

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'budget' => 'nullable|string|max:100',
            'timeline' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:5000',
            'attachments' => 'nullable|array|max:' . self::MAX_ATTACHMENTS,
            'attachments.*' => 'file|mimes:' . self::ATTACHMENT_MIMES . '|max:' . self::MAX_ATTACHMENT_KB,
        ], [
            'attachments.*.mimes' => 'فرمت فایل پیوست مجاز نیست. فرمت‌های مجاز: PDF، Word، Excel، PowerPoint، تصویر، ZIP و RAR.',
            'attachments.*.max' => 'حجم هر فایل پیوست باید حداکثر ۱۰ مگابایت باشد.',
            'attachments.*.file' => 'فایل پیوست درست آپلود نشد.',
            'attachments.max' => 'حداکثر ۵ فایل پیوست مجاز است.',
        ], [
            'attachments.*' => 'فایل پیوست',
            'attachments' => 'پیوست‌ها',
        ]);

        // Attachments are private: stored outside the public folder and served only to admins.
        $attachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $attachments[] = $file->store('project-attachments', 'local');
            }
        }

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'company' => $validated['company'] ?? null,
            'project_type' => $validated['type'] ?? null,
            'budget' => $validated['budget'] ?? null,
            'timeline' => $validated['timeline'] ?? null,
            'description' => $validated['description'] ?? null,
            'attachments' => $attachments,
            'status' => 'new',
        ];

        ProjectRequest::create($data);

        $requestId = 'CODIB-' . date('Y') . '-' . strtoupper(Str::random(5));

        return redirect()->route('start-project')
            ->with('success', true)
            ->with('request_id', $requestId);
    }
}
