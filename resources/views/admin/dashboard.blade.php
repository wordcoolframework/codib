@extends('layouts.admin')

@section('title', 'داشبورد')

@section('body')
<div class="admin-shell">
    @include('admin.partials.sidebar')

    <main class="admin-main">
        <div class="admin-top">
            <h1>داشبورد</h1>
        </div>

        <div class="stat-grid">
            <div class="card stat-card"><strong>{{ $counts['requests'] }}</strong><span>درخواست‌های پروژه</span></div>
            <div class="card stat-card"><strong>{{ $counts['messages'] }}</strong><span>پیام‌های تماس</span></div>
            <div class="card stat-card"><strong>{{ $counts['services'] }}</strong><span>خدمات</span></div>
            <div class="card stat-card"><strong>{{ $counts['solutions'] }}</strong><span>راهکارها</span></div>
            <div class="card stat-card"><strong>{{ $counts['projects'] }}</strong><span>پروژه‌ها</span></div>
            <div class="card stat-card"><strong>{{ $counts['insights'] }}</strong><span>دانش و مقالات</span></div>
        </div>

        <div class="grid-2">
            <div class="card" style="overflow-x:auto">
                <h3 style="margin-top:0">آخرین درخواست‌های پروژه</h3>
                <table>
                    <thead><tr><th>نام</th><th>ایمیل</th><th>وضعیت</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($recentRequests as $req)
                        <tr>
                            <td>{{ $req->name }}</td>
                            <td dir="ltr" style="text-align:right">{{ $req->email }}</td>
                            <td><span class="badge">{{ \App\Models\ProjectRequest::$statusLabels[$req->status] ?? $req->status }}</span></td>
                            <td><a class="btn btn-sm" href="{{ route('admin.requests.show', $req->id) }}">مشاهده</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="color:var(--gray-500)">درخواستی ثبت نشده است.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card" style="overflow-x:auto">
                <h3 style="margin-top:0">آخرین پیام‌ها</h3>
                <table>
                    <thead><tr><th>نام</th><th>موضوع</th><th></th></tr></thead>
                    <tbody>
                    @forelse ($recentMessages as $msg)
                        <tr>
                            <td>{{ $msg->name }}</td>
                            <td>{{ $msg->subject }}</td>
                            <td><a class="btn btn-sm" href="{{ route('admin.messages.show', $msg->id) }}">مشاهده</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="color:var(--gray-500)">پیامی ثبت نشده است.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
@endsection
