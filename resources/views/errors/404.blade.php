@extends('layouts.app')

@section('css', 'index')
@section('js', 'index')

@section('content')
<section class="section section-light" style="padding-top:calc(var(--header-h) + 96px);min-height:70vh;display:flex;align-items:center">
    <div class="container" style="text-align:center;max-width:720px">
        <p class="eyebrow" style="justify-content:center">
            <span class="eyebrow-num">404</span>
            <span class="eyebrow-line"></span>
            <span>{{ is_fa() ? 'صفحه پیدا نشد' : 'Page not found' }}</span>
        </p>
        <h1 class="h2" style="margin:18px 0 14px">
            {{ is_fa() ? 'صفحه‌ای که دنبال آن بودید پیدا نشد.' : 'The page you are looking for was not found.' }}
        </h1>
        <p class="lead" style="margin-bottom:28px">
            {{ is_fa() ? 'ممکن است آدرس تغییر کرده باشد یا صفحه حذف شده باشد. از طریق دکمه‌های زیر ادامه دهید.' : 'The address may have changed or the page may have been removed. Use one of the buttons below.' }}
        </p>
        <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
            <a class="btn btn-gold" href="{{ route('home') }}">
                <span>{{ is_fa() ? 'بازگشت به خانه' : 'Back to Home' }}</span>
                <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
            <a class="btn btn-dark" href="{{ route('services') }}">
                <span>{{ is_fa() ? 'مشاهده خدمات' : 'View Services' }}</span>
            </a>
        </div>
    </div>
</section>
@endsection
