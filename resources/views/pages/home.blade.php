@extends('layouts.app')

@section('title', setting('site_name', 'CODIB') . ' — ' . text('home.hero.title1') . ' ' . text('home.hero.title2'))
@section('css', 'index')
@section('js', 'index')

@section('content')

<!-- ================= HERO ================= -->
<section class="hero" id="home">
    <div class="hero-bg" aria-hidden="true">
        <div class="hero-grid"></div>
        <div class="hero-glow"></div>
    </div>

    <div class="container hero-inner">
        <div class="hero-copy">
            <p class="eyebrow reveal">
                <span class="eyebrow-num">01</span>
                <span class="eyebrow-line"></span>
                <span>{{ text('home.hero.eyebrow') }}</span>
            </p>

            <h1 class="display reveal" style="--d:.08s">
                <span>{{ text('home.hero.title1') }}</span><br />
                <span style="color:var(--gold)">{{ text('home.hero.title2') }}</span>
            </h1>

            <p class="hero-lead reveal" style="--d:.16s">
                {{ text('home.hero.lead') }}
            </p>

            <div class="hero-cta reveal" style="--d:.24s">
                <a class="btn btn-gold" href="{{ route('start-project') }}">
                    <span>{{ text('home.hero.cta1') }}</span>
                    <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <a class="btn btn-ghost" href="#services">
                    <span>{{ text('home.hero.cta2') }}</span>
                </a>
            </div>
        </div>

        <div class="hero-visual" aria-hidden="true">
            <svg class="orbit" viewBox="0 0 520 520">
                <defs>
                    <linearGradient id="goldGrad" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0" stop-color="#E4CE9E"/>
                        <stop offset="1" stop-color="#C5A059"/>
                    </linearGradient>
                    <radialGradient id="coreGrad">
                        <stop offset="0" stop-color="#C5A059" stop-opacity=".85"/>
                        <stop offset="1" stop-color="#C5A059" stop-opacity="0"/>
                    </radialGradient>
                </defs>
                <g fill="none" stroke="rgba(255,255,255,.09)">
                    <circle cx="260" cy="260" r="250"/>
                    <circle cx="260" cy="260" r="150"/>
                </g>
                <g class="orbit-dash" fill="none" stroke="rgba(197,160,89,.45)" stroke-width="1" stroke-dasharray="2 8">
                    <circle cx="260" cy="260" r="205"/>
                </g>
                <path d="M355 96A190 190 0 1 0 355 424" fill="none" stroke="url(#goldGrad)" stroke-width="26" stroke-linecap="round" opacity=".96"/>
                <path d="M355 96A190 190 0 1 0 355 424" fill="none" stroke="rgba(255,255,255,.16)" stroke-width="2" stroke-linecap="round"/>
                <circle class="orbit-node" cx="355" cy="96" r="7" fill="#fff"/>
                <circle class="orbit-node d2" cx="355" cy="424" r="7" fill="#fff"/>
                <circle class="orbit-node d3" cx="70" cy="260" r="5" fill="var(--gold)"/>
                <circle cx="260" cy="260" r="80" fill="url(#coreGrad)" opacity=".35"/>
                <rect x="244" y="244" width="32" height="32" rx="4" transform="rotate(45 260 260)" fill="none" stroke="rgba(255,255,255,.5)" stroke-width="1.5"/>
                <circle cx="260" cy="260" r="4" fill="var(--gold)"/>
                <text class="orbit-label" x="392" y="88">AI · 001</text>
                <text class="orbit-label" x="392" y="440">DATA · 002</text>
                <text class="orbit-label" x="16" y="256">CLOUD</text>
                <text class="orbit-label" x="300" y="20">CODIB / 2026</text>
            </svg>
        </div>
    </div>

    <div class="hero-meta">
        <div class="container hero-meta-inner">
            <div class="meta">
                <span class="meta-k">EST.</span>
                <span class="meta-v">2026</span>
            </div>
            <div class="meta">
                <span class="meta-k">{{ text('home.hero.meta_focus') }}</span>
                <span class="meta-v">{{ text('home.hero.meta_focus_value') }}</span>
            </div>
            <div class="meta">
                <span class="meta-k">Web</span>
                <span class="meta-v">codib.ir</span>
            </div>
        </div>
    </div>
</section>

<!-- ================= INTRO ================= -->
<section class="section section-light" id="about">
    <div class="container">
        <div class="intro-grid">
            <div class="intro-copy reveal">
                <p class="eyebrow">
                    <span class="eyebrow-num">02</span>
                    <span class="eyebrow-line"></span>
                    <span>{{ text('home.intro.eyebrow') }}</span>
                </p>
                <h2 class="h2">{{ text('home.intro.title') }}</h2>
            </div>

            <div class="intro-body reveal" style="--d:.1s">
                <p>{{ text('home.intro.p1') }}</p>
                <p>{{ text('home.intro.p2') }}</p>
            </div>
        </div>

        <div class="stats reveal">
            @foreach ($stats as $stat)
                <div class="stat">
                    <div class="stat-num">{{ $stat->num }}</div>
                    <div class="stat-label">{{ $stat->tr('label') }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ================= SERVICES ================= -->
<section class="section section-gray" id="services">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow">
                <span class="eyebrow-num">03</span>
                <span class="eyebrow-line"></span>
                <span>{{ text('home.services.eyebrow') }}</span>
            </p>
            <h2 class="h2">{{ text('home.services.title') }}</h2>
            <p class="lead">{{ text('home.services.lead') }}</p>
        </div>

        <div class="services-grid">
            @foreach ($services as $service)
                <article class="service-card reveal" style="--d:{{ number_format($loop->index * 0.06, 2) }}s">
                    <div class="service-top">
                        <span class="service-num">{{ $service->num }}</span>
                        <span class="service-icon">
                            {!! $service->icon !!}
                        </span>
                    </div>
                    <h3 class="h3 service-title">{{ $service->tr('title') }}</h3>
                    <p class="service-desc">{{ $service->tr('short') }}</p>
                    <a class="service-link" href="{{ route('services') }}#s{{ $loop->iteration }}">
                        <span>{{ text('common.learn_more') }}</span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- ================= SOLUTIONS ================= -->
<section class="section section-dark" id="solutions">
    <div class="container">
        <div class="solutions-grid">
            <div class="solutions-sticky reveal">
                <p class="eyebrow">
                    <span class="eyebrow-num">04</span>
                    <span class="eyebrow-line"></span>
                    <span>{{ text('home.solutions.eyebrow') }}</span>
                </p>
                <h2 class="h2">{{ text('home.solutions.title') }}</h2>
                <p class="lead">{{ text('home.solutions.lead') }}</p>
            </div>

            <div class="solutions-list">
                @foreach ($solutions as $solution)
                    <article class="solution reveal" style="--d:{{ number_format($loop->index * 0.06, 2) }}s">
                        <span class="solution-num">{{ $solution->num }}</span>
                        <div class="solution-body">
                            <h3 class="solution-title">{{ $solution->tr('title') }}</h3>
                            <p class="solution-desc">{{ $solution->tr('short') }}</p>
                            <div class="chips">
                                @foreach ($solution->trList('features') as $feature)
                                    <span class="chip">{{ $feature }}</span>
                                @endforeach
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- ================= WORK ================= -->
<section class="section section-light" id="work">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow">
                <span class="eyebrow-num">05</span>
                <span class="eyebrow-line"></span>
                <span>{{ text('home.work.eyebrow') }}</span>
            </p>
            <h2 class="h2">{{ text('home.work.title') }}</h2>
            <p class="lead">{{ text('home.work.lead') }}</p>
        </div>

        <div class="work-grid">
            @foreach ($projects as $project)
                <article class="work-card reveal" style="--d:{{ number_format($loop->index * 0.08, 2) }}s">
                    <div class="work-cover">
                        @if ($project->is_concept)
                            <span class="badge-concept">{{ text('common.concept') }}</span>
                        @endif
                        {!! $project->coverMarkup() !!}
                    </div>
                    <div class="work-body">
                        <span class="work-meta">{{ $project->tr('meta') }}</span>
                        <h3 class="work-title">{{ $project->tr('title') }}</h3>
                        <div class="work-tags">
                            @foreach ($project->trList('tags') as $tag)
                                <span class="work-tag">{{ $tag }}</span>
                            @endforeach
                        </div>
                        <a class="work-link" href="{{ route('case-study', $project->slug) }}">
                            <span>{{ text('common.view_case') }}</span>
                            <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- ================= WHY CODIB ================= -->
<section class="section section-dark" id="why">
    <div class="container">
        <div class="why-grid">
            <div class="why-sticky reveal">
                <p class="eyebrow">
                    <span class="eyebrow-num">06</span>
                    <span class="eyebrow-line"></span>
                    <span>{{ text('home.why.eyebrow') }}</span>
                </p>
                <h2 class="h2">{{ text('home.why.title') }}</h2>
                <p class="lead">{{ text('home.why.lead') }}</p>
            </div>

            <div class="why-list">
                @foreach ($whyItems as $item)
                    <div class="why-item reveal" style="--d:{{ number_format($loop->index * 0.05, 2) }}s">
                        <span class="why-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <div class="why-body">
                            <h3 class="why-title">{{ $item->tr('title') }}</h3>
                            <p class="why-desc">{{ $item->tr('desc') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- ================= PROCESS ================= -->
<section class="section section-light" id="process">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow">
                <span class="eyebrow-num">07</span>
                <span class="eyebrow-line"></span>
                <span>{{ text('home.process.eyebrow') }}</span>
            </p>
            <h2 class="h2">{{ text('home.process.title') }}</h2>
        </div>

        <div class="process-grid">
            @foreach ($processSteps as $step)
                <div class="process-step reveal" style="--d:{{ number_format($loop->index * 0.05, 2) }}s">
                    <span class="process-num">{{ $step->num }}</span>
                    <h3 class="process-title">{{ $step->tr('title') }}</h3>
                    <p class="process-desc">{{ $step->tr('desc') }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ================= INSIGHTS ================= -->
<section class="section section-gray" id="insights">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow">
                <span class="eyebrow-num">08</span>
                <span class="eyebrow-line"></span>
                <span>{{ text('home.insights.eyebrow') }}</span>
            </p>
            <h2 class="h2">{{ text('home.insights.title') }}</h2>
        </div>

        <div class="insights-grid">
            @foreach ($insights as $insight)
                <article class="insight-card reveal" style="--d:{{ number_format($loop->index * 0.08, 2) }}s">
                    <a class="insight-cover" href="{{ route('insight', $insight->slug) }}" aria-label="{{ $insight->tr('title') }}">
                        {!! $insight->cover !!}
                    </a>
                    <div class="insight-body">
                        <div class="insight-meta">
                            <span class="insight-cat">{{ $insight->tr('category') }}</span>
                            <span class="insight-dot"></span>
                            <span>{{ $insight->tr('date') }}</span>
                        </div>
                        <h3 class="insight-title">{{ $insight->tr('title') }}</h3>
                        <a class="insight-link" href="{{ route('insight', $insight->slug) }}">
                            <span>{{ text('common.read_article') }}</span>
                            <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- ================= CTA ================= -->
<section class="section section-dark cta" id="contact">
    <div class="cta-glow" aria-hidden="true"></div>
    <div class="container">
        <div class="cta-inner reveal">
            <p class="eyebrow">
                <span class="eyebrow-num">09</span>
                <span class="eyebrow-line"></span>
                <span>{{ text('home.cta.eyebrow') }}</span>
            </p>
            <h2 class="h2">{{ text('home.cta.title') }}</h2>
            <p class="lead">{{ text('home.cta.lead') }}</p>
            <a class="btn btn-gold" href="{{ route('start-project') }}">
                <span>{{ text('home.cta.button') }}</span>
                <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </div>
</section>

@endsection
