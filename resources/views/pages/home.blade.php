@extends('layouts.app')

@section('title', setting('site_name', 'CODIB') . ' — ' . text('home.hero.line1') . ' ' . text('home.hero.line2'))
@section('css', 'index')
@section('js', 'index')

@section('content')

@php
    $techAreas = is_fa()
        ? [
            ['هوش مصنوعی', 'عامل‌های هوشمند، چت‌بات‌ها، یکپارچه‌سازی LLM و سامانه‌های بازیابی اطلاعات.'],
            ['اتوماسیون هوشمند', 'خودکارسازی گردش کار، فروش، بازاریابی و گزارش‌گیری در سازمان.'],
            ['معماری نرم‌افزار', 'پلتفرم‌های اختصاصی، API و سامانه‌هایی که برای رشد طراحی شده‌اند.'],
            ['یکپارچه‌سازی سامانه‌ها', 'اتصال CRM، ERP و ابزارهای کسب‌وکار در یک جریان کاری واحد.'],
        ]
        : [
            ['Artificial Intelligence', 'AI agents, chatbots, LLM integration, and retrieval-augmented systems.'],
            ['Intelligent Automation', 'Workflow, sales, marketing, and reporting automation across the organization.'],
            ['Software Architecture', 'Custom platforms, APIs, and systems designed to grow with your business.'],
            ['System Integration', 'Connecting CRM, ERP, and business tools into one unified flow.'],
        ];
@endphp

{{-- ================= 01 · HERO ================= --}}
<section class="hero" id="home">
    <div class="hero-bg" aria-hidden="true"></div>
    @include('partials.vanta-stage', ['vanta' => ['opacity' => '.85', 'opacityMobile' => '.6', 'quantity' => 3, 'wingSpan' => 26, 'speed' => 3]])
    <div class="container hero-grid">
        <div class="hero-copy">
            <p class="hero-eyebrow">{{ text('home.hero.eyebrow') }}</p>

            <h1 class="hero-title">
                <span class="hero-line"><span class="hero-line-in">{{ text('home.hero.line1') }}</span></span>
                <span class="hero-line hero-line-gold"><span class="hero-line-in">{{ text('home.hero.line2') }}</span></span>
            </h1>

            <p class="hero-lead">{{ text('home.hero.lead2') }}</p>

            <div class="hero-cta">
                <a class="btn btn-gold btn-lg" href="#services">
                    <span>{{ text('home.hero.cta_primary') }}</span>
                    <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <a class="btn btn-ghost btn-lg" href="{{ route('start-project') }}">
                    <span>{{ text('home.hero.cta_secondary') }}</span>
                </a>
            </div>
        </div>

        <div class="hero-visual" aria-hidden="true">
            <svg viewBox="0 0 520 520" fill="none" focusable="false">
                <defs>
                    <linearGradient id="heroGold" x1="60" y1="60" x2="460" y2="460" gradientUnits="userSpaceOnUse">
                        <stop offset="0" stop-color="#D8BC84"/>
                        <stop offset=".55" stop-color="#C5A059"/>
                        <stop offset="1" stop-color="#8A6A2E"/>
                    </linearGradient>
                    <radialGradient id="heroCore" cx=".5" cy=".5" r=".5">
                        <stop offset="0" stop-color="#FFF7E6"/>
                        <stop offset=".45" stop-color="#C5A059"/>
                        <stop offset="1" stop-color="#0F1E38"/>
                    </radialGradient>
                </defs>

                <g class="hero-rings">
                    <circle cx="260" cy="260" r="214" stroke="rgba(255,255,255,.12)"/>
                    <circle cx="260" cy="260" r="164" stroke="#C5A059" stroke-opacity=".4" stroke-dasharray="4 10"/>
                    <circle cx="260" cy="260" r="118" stroke="rgba(255,255,255,.09)"/>
                </g>
                <g class="hero-rings-rev">
                    <circle cx="260" cy="260" r="250" stroke="rgba(197,160,89,.18)" stroke-dasharray="2 14"/>
                </g>

                <g class="hero-float">
                    <path d="M410 260 335 390 185 390 110 260 185 130 335 130Z" stroke="url(#heroGold)" stroke-width="1.4" fill="rgba(197,160,89,.05)"/>
                    <path d="M410 260 185 390M335 390 110 260M185 390 185 130M110 260 335 130M185 130 410 260M335 130 185 390" stroke="url(#heroGold)" stroke-opacity=".5" stroke-width="1"/>
                    <path d="M260 260 410 260M260 260 335 390M260 260 185 390M260 260 110 260M260 260 185 130M260 260 335 130" stroke="#C5A059" stroke-opacity=".45" stroke-width="1" class="hero-dash"/>
                    <path d="M260 260V56M260 260 464 260" stroke="rgba(255,255,255,.16)" stroke-width="1"/>

                    <circle cx="410" cy="260" r="7" fill="#0F1E38" stroke="#C5A059" stroke-width="2" class="hero-node"/>
                    <circle cx="335" cy="390" r="7" fill="#0F1E38" stroke="#C5A059" stroke-width="2" class="hero-node hero-node--2"/>
                    <circle cx="185" cy="390" r="7" fill="#0F1E38" stroke="#C5A059" stroke-width="2" class="hero-node hero-node--3"/>
                    <circle cx="110" cy="260" r="7" fill="#0F1E38" stroke="#C5A059" stroke-width="2" class="hero-node hero-node--4"/>
                    <circle cx="185" cy="130" r="7" fill="#0F1E38" stroke="#C5A059" stroke-width="2" class="hero-node hero-node--2"/>
                    <circle cx="335" cy="130" r="7" fill="#0F1E38" stroke="#C5A059" stroke-width="2" class="hero-node hero-node--3"/>

                    <circle cx="260" cy="260" r="40" fill="url(#heroCore)" stroke="#C5A059" stroke-width="1.5"/>
                    <circle cx="260" cy="260" r="11" fill="#FFFFFF"/>

                    <rect x="252" y="48" width="16" height="16" transform="rotate(45 260 56)" stroke="#C5A059"/>
                    <rect x="70" y="392" width="12" height="12" fill="#C5A059" fill-opacity=".7"/>
                    <rect x="438" y="120" width="10" height="10" stroke="rgba(255,255,255,.4)"/>
                </g>
            </svg>
        </div>
    </div>

    <div class="container hero-foot">
        <span class="hero-scroll">{{ text('home.hero.scroll') }}</span>
        <span>{{ text('home.hero.meta_focus') }} — {{ text('home.hero.meta_focus_value') }}</span>
        <span>codib.ir</span>
    </div>
</section>

{{-- ================= 02 · COMPANY INTRODUCTION ================= --}}
<section class="intro" id="about">
    <div class="container">
        <div class="intro-grid">
            <div class="intro-side reveal">
                <div class="sec-marker">
                    <span class="sec-num">01</span>
                    <p class="label">{{ text('home.intro.eyebrow') }}</p>
                </div>
            </div>

            <div class="intro-main">
                <h2 class="intro-statement reveal">{{ text('home.intro.title') }}</h2>

                <div class="intro-cols">
                    <p class="reveal">{{ text('home.intro.p1') }}</p>
                    <p class="reveal" style="--d:.08s">{{ text('home.intro.p2') }}</p>
                </div>
            </div>
        </div>

        <div class="stats">
            @foreach ($stats as $stat)
                <div class="stat reveal" style="--d:{{ number_format($loop->index * 0.05, 2) }}s">
                    <div class="stat-num">{{ $stat->num }}</div>
                    <div class="stat-label">{{ $stat->tr('label') }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 03 · CAPABILITIES ================= --}}
<section class="services" id="services">
    <div class="container">
        <div class="sec-head reveal">
            <div class="sec-marker">
                <span class="sec-num">02</span>
                <p class="label">{{ text('home.services.eyebrow') }}</p>
            </div>
            <div>
                <h2 class="sec-title">{{ text('home.services.title') }}</h2>
                <p class="sec-lead">{{ text('home.services.lead') }}</p>
            </div>
        </div>

        <div class="svc-list">
            @foreach ($services as $service)
                <a class="svc-row reveal" href="{{ route('services') }}#s{{ $loop->iteration }}" style="--d:{{ number_format($loop->index * 0.04, 2) }}s">
                    <span class="svc-n">{{ $service->num }}</span>
                    <span class="svc-main">
                        <span class="svc-title" role="heading" aria-level="3">{{ $service->tr('title') }}</span>
                        <span class="svc-desc">{{ $service->tr('short') }}</span>
                    </span>
                    <span class="svc-go">
                        <span>{{ text('common.learn_more') }}</span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 04 · FEATURED PROJECTS ================= --}}
<section class="work" id="work">
    <div class="container">
        <div class="work-head">
            <div class="reveal">
                <div class="sec-marker">
                    <span class="sec-num">03</span>
                    <p class="label">{{ text('home.work.eyebrow') }}</p>
                </div>
                <h2 class="sec-title">{{ text('home.work.title') }}</h2>
            </div>
            <div class="work-head-side reveal" style="--d:.08s">
                <p class="sec-lead">{{ text('home.work.lead') }}</p>
                <a class="link-arrow" href="{{ route('work') }}">
                    <span>{{ is_fa() ? 'همه نمونه‌کارها' : 'All work' }}</span>
                    <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>
        </div>

        @php
            $leadProject = $projects->first();
            $moreProjects = $projects->slice(1);
        @endphp

        @if ($leadProject)
            <article class="work-lead reveal">
                <a class="work-lead-cover" href="{{ route('case-study', $leadProject->slug) }}" tabindex="-1" aria-hidden="true">
                    {!! $leadProject->coverMarkup() !!}
                </a>
                <div class="work-lead-body">
                    <div class="work-meta-row">
                        <span class="label">{{ $leadProject->tr('meta') }}</span>
                        @if ($leadProject->is_concept)
                            <span class="tag">{{ text('common.concept') }}</span>
                        @endif
                    </div>
                    <h3 class="work-lead-title">
                        <a href="{{ route('case-study', $leadProject->slug) }}">{{ $leadProject->tr('title') }}</a>
                    </h3>
                    <p class="work-lead-summary">{{ $leadProject->tr('summary') }}</p>
                    <div class="work-tags">
                        @foreach ($leadProject->trList('tags') as $tag)
                            <span>{{ $tag }}</span>
                        @endforeach
                    </div>
                    <a class="btn btn-line" href="{{ route('case-study', $leadProject->slug) }}">
                        <span>{{ text('common.view_case') }}</span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>
            </article>
        @endif

        @if ($moreProjects->isNotEmpty())
            <div class="work-grid">
                @foreach ($moreProjects as $project)
                    <article class="work-item reveal" style="--d:{{ number_format($loop->index * 0.06, 2) }}s">
                        <a class="work-item-cover" href="{{ route('case-study', $project->slug) }}" tabindex="-1" aria-hidden="true">
                            {!! $project->coverMarkup() !!}
                        </a>
                        <span class="work-item-meta">
                            {{ $project->tr('meta') }}@if ($project->is_concept) · {{ text('common.concept') }}@endif
                        </span>
                        <h3 class="work-item-title">
                            <a href="{{ route('case-study', $project->slug) }}">{{ $project->tr('title') }}</a>
                        </h3>
                        <a class="link-arrow" href="{{ route('case-study', $project->slug) }}">
                            <span>{{ text('common.view_case') }}</span>
                            <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- ================= 05 · TECHNOLOGY & INNOVATION ================= --}}
<section class="tech" id="technology">
    @include('partials.vanta-stage', ['vanta' => ['bg' => '#101827', 'opacity' => '.55', 'opacityMobile' => '.35', 'quantity' => 2, 'wingSpan' => 22, 'speed' => 2.2]])
    <div class="container tech-grid">
        <div class="tech-copy">
            <div class="reveal">
                <div class="sec-marker sec-marker--dark">
                    <span class="sec-num">04</span>
                    <p class="label">{{ text('home.tech.eyebrow') }}</p>
                </div>
                <h2 class="sec-title">{{ text('home.tech.title') }}</h2>
                <p class="sec-lead">{{ text('home.tech.lead') }}</p>
            </div>

            <div class="tech-list">
                @foreach ($techAreas as $area)
                    <div class="tech-item reveal" style="--d:{{ number_format($loop->index * 0.05, 2) }}s">
                        <span class="tech-item-n">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <h3>{{ $area[0] }}</h3>
                            <p>{{ $area[1] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="tech-visual reveal" style="--d:.1s" aria-hidden="true">
            <svg viewBox="0 0 500 500" fill="none" focusable="false">
                <defs>
                    <linearGradient id="techGold" x1="60" y1="70" x2="440" y2="380" gradientUnits="userSpaceOnUse">
                        <stop offset="0" stop-color="#D8BC84"/>
                        <stop offset="1" stop-color="#8A6A2E"/>
                    </linearGradient>
                </defs>
                <path d="M250 372 60 280 250 188 440 280Z" stroke="rgba(255,255,255,.14)" fill="rgba(255,255,255,.02)"/>
                <path d="M250 322 110 255 250 188 390 255Z" stroke="url(#techGold)" stroke-opacity=".7" fill="rgba(197,160,89,.06)"/>
                <path d="M250 272 160 230 250 188 340 230Z" stroke="url(#techGold)" fill="rgba(197,160,89,.12)"/>
                <path d="M250 188V66M250 66 372 128M250 66 128 128" stroke="rgba(197,160,89,.55)"/>
                <path d="M150 255V148M350 255V148" stroke="rgba(255,255,255,.16)" stroke-dasharray="3 6"/>
                <path d="M102 280V360M398 280V360" stroke="rgba(255,255,255,.1)" stroke-dasharray="3 6"/>
                <circle cx="250" cy="188" r="9" fill="#0F1E38" stroke="#C5A059" stroke-width="2"/>
                <circle cx="250" cy="66" r="6" fill="#C5A059"/>
                <circle cx="372" cy="128" r="4.5" stroke="#C5A059"/>
                <circle cx="128" cy="128" r="4.5" stroke="#C5A059"/>
                <circle cx="250" cy="346" r="5" fill="#C5A059"/>
                <circle cx="176" cy="299" r="3.5" fill="rgba(255,255,255,.5)"/>
                <circle cx="324" cy="299" r="3.5" fill="rgba(255,255,255,.5)"/>
                <circle cx="250" cy="228" r="3" fill="#C5A059" fill-opacity=".8"/>
            </svg>
        </div>
    </div>
</section>

{{-- ================= CONTACT (mid-page) ================= --}}
@include('partials.contact-band')

{{-- ================= 06 · WHY CODIB ================= --}}
<section class="why" id="why">
    <div class="container">
        <div class="sec-head reveal">
            <div class="sec-marker">
                <span class="sec-num">05</span>
                <p class="label">{{ text('home.why.eyebrow') }}</p>
            </div>
            <div>
                <h2 class="sec-title">{{ text('home.why.title') }}</h2>
                <p class="sec-lead">{{ text('home.why.lead') }}</p>
            </div>
        </div>

        <div class="why-grid">
            @foreach ($whyItems as $item)
                <div class="why-item reveal" style="--d:{{ number_format($loop->index * 0.05, 2) }}s">
                    <span class="why-n">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3>{{ $item->tr('title') }}</h3>
                    <p>{{ $item->tr('desc') }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 07 · PROCESS ================= --}}
<section class="process" id="process">
    <div class="container">
        <div class="sec-head reveal">
            <div class="sec-marker">
                <span class="sec-num">06</span>
                <p class="label">{{ text('home.process.eyebrow') }}</p>
            </div>
            <div>
                <h2 class="sec-title">{{ text('home.process.title') }}</h2>
            </div>
        </div>

        <div class="process-grid">
            @foreach ($processSteps as $step)
                <div class="process-step reveal" style="--d:{{ number_format($loop->index * 0.05, 2) }}s">
                    <span class="process-n">{{ $step->num }}</span>
                    <h3>{{ $step->tr('title') }}</h3>
                    <p>{{ $step->tr('desc') }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 08 · SOLUTIONS ================= --}}
<section class="solutions" id="solutions">
    <div class="container solutions-grid">
        <div class="sol-head reveal">
            <div class="sec-marker">
                <span class="sec-num">07</span>
                <p class="label">{{ text('home.solutions.eyebrow') }}</p>
            </div>
            <h2 class="sec-title">{{ text('home.solutions.title') }}</h2>
            <p class="sec-lead">{{ text('home.solutions.lead') }}</p>
            <a class="link-arrow sol-finder-link" href="{{ route('solutions') }}#finder">
                <span>{{ is_fa() ? 'راهکار مناسب خود را پیدا کنید' : 'Find your solution' }}</span>
                <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>

        <div class="sol-list">
            @foreach ($solutions as $solution)
                <article class="sol-row reveal" style="--d:{{ number_format($loop->index * 0.05, 2) }}s">
                    <div class="sol-row-head">
                        <h3 class="sol-title">{{ $solution->tr('title') }}</h3>
                        <span class="sol-n">{{ $solution->num }}</span>
                    </div>
                    <p class="sol-desc">{{ $solution->tr('short') }}</p>
                    <div class="sol-tags">
                        @foreach ($solution->trList('features') as $feature)
                            <span>{{ $feature }}</span>
                        @endforeach
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 09 · INSIGHTS ================= --}}
<section class="insights" id="insights">
    <div class="container">
        <div class="sec-head reveal">
            <div class="sec-marker">
                <span class="sec-num">08</span>
                <p class="label">{{ text('home.insights.eyebrow') }}</p>
            </div>
            <div>
                <h2 class="sec-title">{{ text('home.insights.title') }}</h2>
            </div>
        </div>

        <div class="insights-grid">
            @foreach ($insights as $insight)
                <article class="post reveal" style="--d:{{ number_format($loop->index * 0.06, 2) }}s">
                    <a class="post-cover" href="{{ route('insight', $insight->slug) }}" tabindex="-1" aria-hidden="true">
                        {!! $insight->cover !!}
                    </a>
                    <div class="post-meta">
                        <span class="post-cat">{{ $insight->tr('category') }}</span>
                        <span>{{ $insight->tr('date') }}</span>
                    </div>
                    <h3 class="post-title">
                        <a href="{{ route('insight', $insight->slug) }}">{{ $insight->tr('title') }}</a>
                    </h3>
                    <a class="link-arrow" href="{{ route('insight', $insight->slug) }}">
                        <span>{{ text('common.read_article') }}</span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= 10 · FINAL CTA ================= --}}
<section class="cta">
    @include('partials.vanta-stage', ['vanta' => ['opacity' => '.6', 'opacityMobile' => '.4', 'quantity' => 2, 'wingSpan' => 24, 'speed' => 2.4]])
    <div class="container cta-inner">
        <div class="cta-copy reveal">
            <div class="sec-marker sec-marker--dark">
                <span class="sec-num">09</span>
                <p class="label">{{ text('home.cta.eyebrow') }}</p>
            </div>
            <h2 class="cta-title">
                <span>{{ text('home.cta2.title1') }}</span>
                <span class="cta-title-gold">{{ text('home.cta2.title2') }}</span>
            </h2>
        </div>
        <div class="cta-side reveal" style="--d:.08s">
            <p>{{ text('home.cta.lead') }}</p>
            <a class="btn btn-accent btn-lg" href="{{ route('start-project') }}">
                <span>{{ text('home.cta.button') }}</span>
                <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
            @include('partials.contact-line', ['dark' => true])
        </div>
    </div>
</section>

@endsection
