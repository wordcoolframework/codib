@extends('layouts.app')

@section('title', $insight->tr('title') . ' — ' . setting('site_name', 'CODIB'))
@section('meta_description', $insight->tr('excerpt'))
@section('css', 'index')
@section('js', 'index')

@section('content')

@php
    $excerpt = trim((string) $insight->tr('excerpt'));
    $rawBody = trim((string) $insight->tr('body'));
    if ($rawBody === '') {
        $rawBody = $excerpt !== '' ? $excerpt : (is_fa() ? 'متن کامل این مقاله به‌زودی منتشر می‌شود.' : 'The full article will be published soon.');
    }

    // Very small text renderer:
    //  - lines starting with "## " become a heading
    //  - lines starting with "- " become a bullet list
    //  - everything else becomes a paragraph (blank line = new paragraph)
    $renderBody = function (string $text): string {
        $lines = preg_split('/\r\n|\r|\n/', $text);
        $out = '';
        $para = [];
        $list = [];
        $flushPara = function () use (&$para, &$out) {
            if ($para) {
                $out .= '<p>' . e(implode(' ', $para)) . '</p>';
                $para = [];
            }
        };
        $flushList = function () use (&$list, &$out) {
            if ($list) {
                $out .= '<ul>';
                foreach ($list as $li) {
                    $out .= '<li>' . e($li) . '</li>';
                }
                $out .= '</ul>';
                $list = [];
            }
        };
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                $flushPara();
                $flushList();
            } elseif (str_starts_with($line, '## ')) {
                $flushPara();
                $flushList();
                $out .= '<h2>' . e(trim(substr($line, 3))) . '</h2>';
            } elseif (str_starts_with($line, '- ')) {
                $flushPara();
                $list[] = trim(substr($line, 2));
            } else {
                $flushList();
                $para[] = $line;
            }
        }
        $flushPara();
        $flushList();

        return $out;
    };
@endphp

{{-- ================= ARTICLE HERO ================= --}}
<section class="mast mast--article">
    @include('partials.vanta-stage', ['vanta' => ['opacity' => '.5', 'opacityMobile' => '.3', 'quantity' => 2, 'wingSpan' => 24, 'speed' => 2]])
    <div class="container">
        <div class="mast-top">
            <a class="cs-back" href="{{ route('home') }}#insights">
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M10 4 6 8l4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>{{ is_fa() ? 'بازگشت به مقالات' : 'Back to Insights' }}</span>
            </a>
            <span class="mast-code">codib.ir/insights</span>
        </div>

        <div class="post-meta reveal" style="margin-top:clamp(24px,3.4vw,40px)">
            <span class="post-cat">{{ $insight->tr('category') }}</span>
            <span>·</span>
            <span>{{ $insight->tr('date') }}</span>
        </div>

        <h1 class="article-title reveal" style="--d:.06s">{{ $insight->tr('title') }}</h1>

        @if ($excerpt !== '')
            <p class="mast-lead article-lead reveal" style="--d:.12s">{{ $excerpt }}</p>
        @endif
    </div>
</section>

{{-- ================= COVER ================= --}}
<div class="container">
    <div class="article-cover reveal">
        {!! $insight->cover !!}
    </div>
</div>

{{-- ================= ARTICLE BODY ================= --}}
<section class="band">
    <div class="container">
        <article class="prose reveal">
            {!! $renderBody($rawBody) !!}
        </article>
    </div>
</section>

{{-- ================= MORE INSIGHTS ================= --}}
@if ($others->isNotEmpty())
<section class="band band-surface" id="more-insights">
    <div class="container">
        <div class="sec-head reveal">
            <p class="label">{{ is_fa() ? 'مقالات دیگر' : 'More Insights' }}</p>
            <h2 class="sec-title">{{ is_fa() ? 'ادامه بخوانید' : 'Continue Reading' }}</h2>
        </div>

        <div class="insights-grid">
            @foreach ($others as $item)
                <article class="post reveal" style="--d:{{ number_format($loop->index * 0.06, 2) }}s">
                    <a class="post-cover" href="{{ route('insight', $item->slug) }}" tabindex="-1" aria-hidden="true">
                        {!! $item->cover !!}
                    </a>
                    <div class="post-meta">
                        <span class="post-cat">{{ $item->tr('category') }}</span>
                        <span>·</span>
                        <span>{{ $item->tr('date') }}</span>
                    </div>
                    <h3 class="post-title">
                        <a href="{{ route('insight', $item->slug) }}">{{ $item->tr('title') }}</a>
                    </h3>
                    <a class="link-arrow" href="{{ route('insight', $item->slug) }}">
                        <span>{{ text('common.read_article') }}</span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ================= CTA ================= --}}
<section class="cta">
    <div class="container">
        <div class="cta-inner">
            <div class="cta-copy reveal">
                <p class="label">{{ text('home.cta.eyebrow') }}</p>
                <h2 class="cta-title">{{ is_fa() ? 'ایده‌ای برای پروژه بعدی دارید؟' : 'Have an idea for your next project?' }}</h2>
            </div>
            <div class="cta-side reveal" style="--d:.08s">
                <p>{{ is_fa() ? 'درباره پروژه‌تان با ما صحبت کنید. درخواست شما را بررسی می‌کنیم و راه‌حل مناسب را پیشنهاد می‌دهیم.' : 'Tell us about your project. We will review your request and suggest a suitable solution.' }}</p>
                <a class="btn btn-accent" href="{{ route('start-project') }}">
                    <span>{{ is_fa() ? 'شروع پروژه' : 'Start a Project' }}</span>
                    <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                @include('partials.contact-line', ['dark' => true])
            </div>
        </div>
    </div>
</section>

@endsection
