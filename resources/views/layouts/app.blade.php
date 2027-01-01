@php
    $seo = \App\Support\Seo::forCurrentRoute();
    $seoDescription = \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', trim((string) $seo['description'])), 160, '…');
    $seoTitle = $seo['title'];
    $noindex = str_contains((string) $seo['robots'], 'noindex');
    // Cache-busting version for local CSS/JS files (production-safe).
    $v = function (string $path) {
        $file = public_path($path);
        return asset($path) . (is_file($file) ? '?v=' . filemtime($file) : '');
    };
@endphp
<!DOCTYPE html>
<html lang="{{ $seo['html_locale'] }}" dir="{{ text_dir() }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <script>document.documentElement.classList.add('js');</script>

    {{-- Cross-document page transitions opt-in. Inline so Chrome sees it before <body> starts. --}}
    {{-- Theme colors as CSS variables for performance --}}
    <style>
        @media (prefers-reduced-motion:no-preference){@view-transition{navigation:auto};}
        :root {
            --color-primary: <?= setting('primary_color', '#C5A059') ?>;
            --color-bg: <?= setting('bg_color', '#F3F5F8') ?>;
            --color-text: <?= setting('text_color', '#101827') ?>;
            --color-gold: <?= setting('gold_color', '#C5A059') ?>;
        }
    </style>

    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}" />
    <meta name="robots" content="{{ $seo['robots'] }}" />
    <meta name="theme-color" content="#0F1E38" />

    @unless ($noindex)
        <link rel="canonical" href="{{ $seo['canonical'] }}" />

        <link rel="alternate" hreflang="en" href="{{ $seo['alternates']['en'] }}" />
        <link rel="alternate" hreflang="fa" href="{{ $seo['alternates']['fa'] }}" />
        <link rel="alternate" hreflang="x-default" href="{{ $seo['alternates']['x-default'] }}" />
    @endunless

    {{-- Open Graph --}}
    <meta property="og:type" content="{{ $seo['type'] }}" />
    <meta property="og:site_name" content="{{ $seo['site_name'] }}" />
    <meta property="og:title" content="{{ $seoTitle }}" />
    <meta property="og:description" content="{{ $seoDescription }}" />
    <meta property="og:url" content="{{ $seo['canonical'] }}" />
    <meta property="og:image" content="{{ $seo['image'] }}" />
    @if (! empty($seo['image_width']) && ! empty($seo['image_height']))
        <meta property="og:image:width" content="{{ $seo['image_width'] }}" />
        <meta property="og:image:height" content="{{ $seo['image_height'] }}" />
    @endif
    <meta property="og:image:alt" content="{{ $seo['image_alt'] }}" />
    <meta property="og:locale" content="{{ $seo['locale'] }}" />
    <meta property="og:locale:alternate" content="{{ $seo['locale_alt'] }}" />

    {{-- Twitter / X --}}
    <meta name="twitter:card" content="{{ config('seo.twitter_card', 'summary_large_image') }}" />
    <meta name="twitter:title" content="{{ $seoTitle }}" />
    <meta name="twitter:description" content="{{ $seoDescription }}" />
    <meta name="twitter:image" content="{{ $seo['image'] }}" />
    <meta name="twitter:image:alt" content="{{ $seo['image_alt'] }}" />
    @if (config('seo.twitter_site'))
        <meta name="twitter:site" content="{{ config('seo.twitter_site') }}" />
    @endif

    {{-- Icons --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" />
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}" />

    {{-- Fonts (all self-hosted, no external requests) --}}
    <link rel="preload" as="font" type="font/woff2" href="{{ asset('fonts/vazirmatn/Vazirmatn-Regular.woff2') }}" crossorigin />
    <link rel="preload" as="font" type="font/woff2" href="{{ asset('fonts/inter/Inter-latin.woff2') }}" crossorigin />

    <link rel="stylesheet" href="{{ $v('css/fonts.css') }}" />
    <link rel="stylesheet" href="{{ $v('css/' . trim($__env->yieldContent('css', 'index')) . '.css') }}" />
    <link rel="stylesheet" href="{{ $v('css/site.css') }}" />
    <link rel="stylesheet" href="{{ $v('css/ui.css') }}" />
    <link rel="stylesheet" href="{{ $v('css/pages.css') }}" />
    @stack('styles')

    {{-- Structured data (JSON-LD) --}}
    @if (! empty($seo['jsonld']))
        <script type="application/ld+json">{!! json_encode($seo['jsonld'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @endif
</head>
<body class="{{ is_fa() ? 'lang-fa' : '' }}">
<a class="skip" href="#main">{{ is_fa() ? 'رفتن به محتوا' : 'Skip to content' }}</a>

@include('partials.header')

<div class="scroll-progress" aria-hidden="true"><span id="scrollProgress"></span></div>

<main id="main">
    @yield('content')
</main>

@include('partials.footer')

<script>window.CODIB_LOCALE = '{{ app()->getLocale() }}';</script>
<script src="{{ $v('js/ui.js') }}"></script>
<script src="{{ $v('js/vanta-birds.js') }}"></script>
<script src="{{ $v('js/' . trim($__env->yieldContent('js', 'index')) . '.js') }}"></script>
@stack('scripts')
</body>
</html>