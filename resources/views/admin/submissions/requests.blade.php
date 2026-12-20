@extends('layouts.admin')

@section('title', 'درخواست‌های پروژه')

@section('body')
<div class="admin-shell">
    @include('admin.partials.sidebar')

    <main class="admin-main">
        <div class="admin-top">
            <h1>درخواست‌های پروژه</h1>
        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <div class="card" style="overflow-x:auto">
            <table>
                <thead>
                    <tr><th>#</th><th>نام</th><th>ایمیل</th><th>نوع پروژه</th><th>وضعیت</th><th>تاریخ</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse ($requests as $req)
                        <tr>
                            <td>{{ $req->id }}</td>
                            <td>{{ $req->name }}</td>
                            <td dir="ltr" style="text-align:right">{{ $req->email }}</td>
                            <td>{{ $req->project_type }}</td>
                            <td><span class="badge">{{ $req->status_label }}</span></td>
                            <td dir="ltr" style="text-align:right">{{ $req->created_at?->format('Y-m-d H:i') }}</td>
                            <td>
                                <div class="row-actions">
                                    <a class="btn btn-sm" href="{{ route('admin.requests.show', $req->id) }}">مشاهده</a>
                                    <form method="POST" action="{{ route('admin.requests.destroy', $req->id) }}" onsubmit="return confirm('این درخواست حذف شود؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="color:var(--gray-500)">درخواستی ثبت نشده است.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="pagination">{{ $requests->links('admin.partials.pagination') }}</div>
        </div>
    </main>
</div>
@endsection
