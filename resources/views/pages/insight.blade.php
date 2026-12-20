@extends('layouts.app')

@section('title', $insight->tr('title') . ' — ' . setting('site_name', 'CODIB'))
@section('meta_description', $insight->tr('excerpt'))
@section('css', 'index')
@section('js', 'index')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/case-study.css') }}" />
@endpush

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

<!-- HERO -->
<section class="cs-hero">
    <div class="container">
        <a class="cs-back" href="{{ route('home') }}#insights">
            <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M10 4 6 8l4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span>{{ is_fa() ? 'بازگشت به مقالات' : 'Back to Insights' }}</span>
        </a>

        <div class="cs-hero-cover reveal">
            {!! $insight->cover !!}
        </div>

        <div class="cs-hero-body reveal" style="--d:.08s">
            <div class="cs-hero-meta">
                <span class="cs-meta-tag">{{ $insight->tr('category') }}</span>
                <span class="cs-meta-tag" style="color:var(--gold-300)">{{ $insight->tr('date') }}</span>
            </div>

            <h1 class="cs-hero-title">{{ $insight->tr('title') }}</h1>

            @if ($excerpt !== '')
                <p class="cs-hero-desc">{{ $excerpt }}</p>
            @endif
        </div>
    </div>
</section>

<!-- ARTICLE BODY -->
<section class="section section-light">
    <div class="container">
        <article class="insight-content reveal" style="max-width:820px">
            {!! $renderBody($rawBody) !!}
        </article>
    </div>
</section>

<!-- MORE INSIGHTS -->
@if ($others->isNotEmpty())
<section class="section section-gray" id="more-insights">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow">
                <span class="eyebrow-num">02</span>
                <span class="eyebrow-line"></span>
                <span>{{ is_fa() ? 'مقالات دیگر' : 'More Insights' }}</span>
            </p>
            <h2 class="h2">{{ is_fa() ? 'ادامه بخوانید' : 'Continue Reading' }}</h2>
        </div>

        <div class="insights-grid">
            @foreach ($others as $item)
                <article class="insight-card reveal" style="--d:{{ number_format($loop->index * 0.08, 2) }}s">
                    <a class="insight-cover" href="{{ route('insight', $item->slug) }}" aria-label="{{ $item->tr('title') }}">
                        {!! $item->cover !!}
                    </a>
                    <div class="insight-body">
                        <div class="insight-meta">
                            <span class="insight-cat">{{ $item->tr('category') }}</span>
                            <span class="insight-dot"></span>
                            <span>{{ $item->tr('date') }}</span>
                        </div>
                        <h3 class="insight-title">
                            <a href="{{ route('insight', $item->slug) }}" style="color:inherit">{{ $item->tr('title') }}</a>
                        </h3>
                        <a class="insight-link" href="{{ route('insight', $item->slug) }}">
                            <span>{{ text('common.read_article') }}</span>
                            <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA -->
<section class="section section-dark cta">
    <div class="cta-glow" aria-hidden="true"></div>
    <div class="container">
        <div class="cta-inner reveal">
            <h2 class="h2">{{ is_fa() ? 'ایده‌ای برای پروژه بعدی دارید؟' : 'Have an idea for your next project?' }}</h2>
            <p class="lead">{{ is_fa() ? 'درباره پروژه‌تان با ما صحبت کنید. درخواست شما را بررسی می‌کنیم و راه‌حل مناسب را پیشنهاد می‌دهیم.' : 'Tell us about your project. We will review your request and suggest a suitable solution.' }}</p>
            <a class="btn btn-gold" href="{{ route('start-project') }}">
                <span>{{ is_fa() ? 'شروع پروژه' : 'Start a Project' }}</span>
                <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </div>
</section>

@endsection
