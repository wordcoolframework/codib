@extends('layouts.admin')

@section('title', 'درخواست پروژه #' . $request->id)

@section('body')
<div class="admin-shell">
    @include('admin.partials.sidebar')

    <main class="admin-main">
        <div class="admin-top">
            <h1>درخواست پروژه #{{ $request->id }}</h1>
            <a class="btn" href="{{ route('admin.requests') }}">بازگشت</a>
        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <div class="card">
            <table>
                <tbody>
                    <tr><th style="width:180px">نام</th><td>{{ $request->name }}</td></tr>
                    <tr><th>ایمیل</th><td dir="ltr" style="text-align:right">{{ $request->email }}</td></tr>
                    <tr><th>شماره تماس</th><td dir="ltr" style="text-align:right">{{ $request->phone }}</td></tr>
                    <tr><th>نام شرکت</th><td>{{ $request->company }}</td></tr>
                    <tr><th>نوع پروژه</th><td>{{ $request->project_type }}</td></tr>
                    <tr><th>بودجه</th><td>{{ $request->budget }}</td></tr>
                    <tr><th>بازه زمانی</th><td>{{ $request->timeline }}</td></tr>
                    <tr><th>توضیحات</th><td style="white-space:pre-wrap">{{ $request->description }}</td></tr>
                    <tr>
                        <th>پیوست‌ها</th>
                        <td>
                            @forelse (($request->attachments ?? []) as $i => $file)
                                <div><a href="{{ route('admin.requests.attachment', [$request->id, $i]) }}" style="color:var(--gold)">{{ basename($file) }}</a></div>
                            @empty
                                <span style="color:var(--gray-500)">ندارد</span>
                            @endforelse
                        </td>
                    </tr>
                    <tr><th>زمان دریافت</th><td dir="ltr" style="text-align:right">{{ $request->created_at?->format('Y-m-d H:i') }}</td></tr>
                </tbody>
            </table>

            <div style="display:flex;gap:12px;align-items:center;margin-top:20px;flex-wrap:wrap">
                <form method="POST" action="{{ route('admin.requests.status', $request->id) }}" style="display:flex;gap:8px;align-items:center">
                    @csrf
                    <label style="font-weight:600;font-size:.85rem">وضعیت</label>
                    <select name="status" style="padding:8px 10px;border:1px solid var(--gray-200);border-radius:8px;font:inherit">
                        @foreach (\App\Models\ProjectRequest::$statusLabels as $value => $label)
                            <option value="{{ $value }}" @selected($request->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-gold btn-sm">به‌روزرسانی وضعیت</button>
                </form>

                <form method="POST" action="{{ route('admin.requests.destroy', $request->id) }}" onsubmit="return confirm('این درخواست حذف شود؟')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                </form>
            </div>
        </div>
    </main>
</div>
@endsection
