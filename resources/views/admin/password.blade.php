@extends('layouts.admin')

@section('title', 'تغییر رمز عبور')

@section('body')
<div class="admin-shell">
    @include('admin.partials.sidebar')

    <main class="admin-main">
        <div class="admin-top">
            <h1>تغییر رمز عبور</h1>
        </div>

        <div class="card" style="max-width:560px">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <ul style="margin:0;padding-inline-start:18px">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.password.update') }}">
                @csrf
                <div class="field">
                    <label for="current_password">رمز عبور فعلی</label>
                    <input type="password" id="current_password" name="current_password" dir="ltr" required autocomplete="current-password" />
                </div>
                <div class="field">
                    <label for="password">رمز عبور جدید</label>
                    <input type="password" id="password" name="password" dir="ltr" required autocomplete="new-password" />
                    <div class="hint">حداقل ۱۰ کاراکتر، شامل حرف و عدد.</div>
                </div>
                <div class="field">
                    <label for="password_confirmation">تکرار رمز عبور جدید</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" dir="ltr" required autocomplete="new-password" />
                </div>
                <button type="submit" class="btn btn-gold">ذخیره رمز جدید</button>
            </form>
        </div>
    </main>
</div>
@endsection
