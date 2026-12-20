<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\ProjectRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SubmissionController extends Controller
{
    public function requests()
    {
        return view('admin.submissions.requests', [
            'requests' => ProjectRequest::latest()->paginate(20),
        ]);
    }

    public function showRequest(int $id)
    {
        return view('admin.submissions.request', [
            'request' => ProjectRequest::findOrFail($id),
        ]);
    }

    public function updateRequestStatus(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(ProjectRequest::$statusLabels))],
        ]);

        $item = ProjectRequest::findOrFail($id);
        $item->update(['status' => $data['status']]);

        return back()->with('status', 'وضعیت به‌روزرسانی شد.');
    }

    /**
     * Download an uploaded attachment. Files are private and only admins can get them.
     */
    public function downloadAttachment(int $id, int $index)
    {
        $item = ProjectRequest::findOrFail($id);
        $attachments = is_array($item->attachments) ? $item->attachments : [];
        $file = $attachments[$index] ?? null;

        abort_unless(is_string($file) && $file !== '', 404);

        $name = basename($file);

        if (Storage::disk('local')->exists($file)) {
            return Storage::disk('local')->download($file, $name);
        }

        // Backward compatibility for files uploaded to the public disk before this change.
        if (Storage::disk('public')->exists($file)) {
            return Storage::disk('public')->download($file, $name);
        }

        abort(404);
    }

    public function destroyRequest(int $id)
    {
        $item = ProjectRequest::findOrFail($id);

        foreach ((array) ($item->attachments ?? []) as $file) {
            if (is_string($file) && $file !== '') {
                Storage::disk('local')->delete($file);
                Storage::disk('public')->delete($file);
            }
        }

        $item->delete();

        return redirect()->route('admin.requests')->with('status', 'درخواست حذف شد.');
    }

    public function messages()
    {
        return view('admin.submissions.messages', [
            'messages' => ContactMessage::latest()->paginate(20),
        ]);
    }

    public function showMessage(int $id)
    {
        $message = ContactMessage::findOrFail($id);
        $message->update(['is_read' => true]);

        return view('admin.submissions.message', ['message' => $message]);
    }

    public function destroyMessage(int $id)
    {
        ContactMessage::findOrFail($id)->delete();

        return redirect()->route('admin.messages')->with('status', 'پیام حذف شد.');
    }
}
