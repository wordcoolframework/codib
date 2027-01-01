@extends('layouts.app')

@section('css', 'index')
@section('js', 'index')

@section('content')
<section class="mast">
    @include('partials.vanta-stage', ['vanta' => ['opacity' => '.5', 'opacityMobile' => '.3', 'quantity' => 2, 'wingSpan' => 24, 'speed' => 2]])
    <div class="container">
        <div class="mast-top">
            <p class="label">{{ is_fa() ? 'خطای ۴۰۴' : 'Error 404' }}</p>
            <span class="mast-code">codib.ir/404</span>
        </div>

        <h1 class="mast-title">
            <span class="m-line"><span class="m-line-in">{{ is_fa() ? 'صفحه پیدا نشد.' : 'Page not found.' }}</span></span>
        </h1>

        <div class="mast-foot mast-foot--solo">
            <p class="mast-lead">
                {{ is_fa() ? 'صفحه‌ای که دنبال آن بودید پیدا نشد. ممکن است آدرس تغییر کرده باشد یا صفحه حذف شده باشد. از مسیرهای زیر ادامه دهید.' : 'The page you are looking for was not found. The address may have changed or the page may have been removed. Use one of the links below.' }}
            </p>
            <div style="display:flex;gap:14px;flex-wrap:wrap;margin-top:28px">
                <a class="btn btn-gold" href="{{ route('home') }}">
                    <span>{{ is_fa() ? 'بازگشت به خانه' : 'Back to Home' }}</span>
                    <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <a class="btn btn-line" href="{{ route('services') }}">
                    <span>{{ is_fa() ? 'مشاهده خدمات' : 'View Services' }}</span>
                </a>
            </div>
            @include('partials.contact-line', ['dark' => true, 'class' => 'error-contact'])
        </div>
    </div>
</section>
@endsection
