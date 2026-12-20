@extends('layouts.admin')

@section('title', 'پیام‌های تماس')

@section('body')
<div class="admin-shell">
    @include('admin.partials.sidebar')

    <main class="admin-main">
        <div class="admin-top">
            <h1>پیام‌های تماس</h1>
        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <div class="card" style="overflow-x:auto">
            <table>
                <thead>
                    <tr><th>#</th><th>نام</th><th>ایمیل</th><th>موضوع</th><th>وضعیت</th><th>تاریخ</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse ($messages as $msg)
                        <tr>
                            <td>{{ $msg->id }}</td>
                            <td>{{ $msg->name }}</td>
                            <td dir="ltr" style="text-align:right">{{ $msg->email }}</td>
                            <td>{{ $msg->subject }}</td>
                            <td><span class="badge">{{ $msg->is_read ? 'خوانده‌شده' : 'جدید' }}</span></td>
                            <td dir="ltr" style="text-align:right">{{ $msg->created_at?->format('Y-m-d H:i') }}</td>
                            <td>
                                <div class="row-actions">
                                    <a class="btn btn-sm" href="{{ route('admin.messages.show', $msg->id) }}">مشاهده</a>
                                    <form method="POST" action="{{ route('admin.messages.destroy', $msg->id) }}" onsubmit="return confirm('این پیام حذف شود؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="color:var(--gray-500)">پیامی ثبت نشده است.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="pagination">{{ $messages->links('admin.partials.pagination') }}</div>
        </div>
    </main>
</div>
@endsection
