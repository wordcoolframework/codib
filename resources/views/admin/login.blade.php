@extends('layouts.admin')

@section('title', 'ورود به پنل مدیریت')

@section('body')
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;background:var(--navy);padding:24px">
    <div style="width:100%;max-width:400px;background:#fff;border-radius:14px;padding:34px 30px">
        <div style="font-weight:700;font-size:1.2rem;margin-bottom:6px">پنل مدیریت <span style="color:var(--gold)">CODIB</span></div>
        <p style="margin:0 0 22px;color:var(--gray-500);font-size:.88rem">برای مدیریت محتوای سایت وارد شوید.</p>

        @if ($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="field">
                <label for="email">ایمیل</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" dir="ltr" required autofocus />
            </div>
            <div class="field">
                <label for="password">رمز عبور</label>
                <input type="password" id="password" name="password" dir="ltr" required />
            </div>
            <label style="display:flex;gap:8px;align-items:center;margin-bottom:18px;font-size:.85rem">
                <input type="checkbox" name="remember" value="1" /> مرا به خاطر بسپار
            </label>
            <button type="submit" class="btn btn-gold" style="width:100%;justify-content:center">ورود</button>
        </form>
    </div>
</div>
@endsection
