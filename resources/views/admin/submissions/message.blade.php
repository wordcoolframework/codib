@extends('layouts.admin')

@section('title', 'پیام #' . $message->id)

@section('body')
<div class="admin-shell">
    @include('admin.partials.sidebar')

    <main class="admin-main">
        <div class="admin-top">
            <h1>پیام #{{ $message->id }}</h1>
            <a class="btn" href="{{ route('admin.messages') }}">بازگشت</a>
        </div>

        <div class="card">
            <table>
                <tbody>
                    <tr><th style="width:180px">نام</th><td>{{ $message->name }}</td></tr>
                    <tr><th>ایمیل</th><td dir="ltr" style="text-align:right">{{ $message->email }}</td></tr>
                    <tr><th>موضوع</th><td>{{ $message->subject }}</td></tr>
                    <tr><th>پیام</th><td style="white-space:pre-wrap">{{ $message->message }}</td></tr>
                    <tr><th>زمان دریافت</th><td dir="ltr" style="text-align:right">{{ $message->created_at?->format('Y-m-d H:i') }}</td></tr>
                </tbody>
            </table>

            <form method="POST" action="{{ route('admin.messages.destroy', $message->id) }}" onsubmit="return confirm('این پیام حذف شود؟')" style="margin-top:20px">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">حذف</button>
            </form>
        </div>
    </main>
</div>
@endsection
