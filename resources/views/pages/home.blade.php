@extends('layouts.app')

@section('title', setting('site_name', 'CODIB') . ' — ' . text('home.hero.title1') . ' ' . text('home.hero.title2'))
@section('css', 'index')
@section('js', 'index')

@section('content')

{{-- ================= HERO ================= --}}
<section class="hero" id="home">
    <div class="container hero-inner">
        <div class="hero-head">
            <span class="label">{{ text('home.hero.eyebrow') }}</span>
            <span class="hero-code">codib.ir</span>
        </div>

        <h1 class="hero-title">
            <span class="hero-line"><span class="hero-line-in">{{ text('home.hero.title1') }}</span></span>
            <span class="hero-line hero-line-accent"><span class="hero-line-in">{{ text('home.hero.title2') }}</span></span>
        </h1>

        <div class="hero-foot">
            <div class="hero-copy reveal" style="--d:.22s">
                <p class="hero-lead">{{ text('home.hero.lead') }}</p>
                <div class="hero-cta">
                    <a class="btn btn-ink" href="{{ route('start-project') }}">
                        <span>{{ text('home.hero.cta1') }}</span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <a class="link-arrow" href="#services">
                        <span>{{ text('home.hero.cta2') }}</span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>
            </div>

            <aside class="hero-index" aria-label="{{ text('home.services.eyebrow') }}">
                <p class="label">{{ text('home.services.eyebrow') }}</p>
                <ol class="hero-index-list">
                    @foreach ($services as $service)
                        <li style="--i:{{ $loop->index }}">
                            <a href="{{ route('services') }}#s{{ $loop->iteration }}">
                                <span class="idx-n">{{ $service->num }}</span>
                                <span class="idx-t">{{ $service->tr('title') }}</span>
                                <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        </li>
                    @endforeach
                </ol>
            </aside>
        </div>
    </div>
</section>

{{-- ================= INTRO ================= --}}
<section class="intro" id="about">
    <div class="container">
        <div class="intro-head reveal">
            <p class="label">{{ text('home.intro.eyebrow') }}</p>
            <h2 class="statement">{{ text('home.intro.title') }}</h2>
        </div>

        <div class="intro-cols">
            <p class="reveal">{{ text('home.intro.p1') }}</p>
            <p class="reveal" style="--d:.08s">{{ text('home.intro.p2') }}</p>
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

{{-- ================= SERVICES ================= --}}
<section class="services" id="services">
    <div class="container">
        <div class="sec-head reveal">
            <p class="label">{{ text('home.services.eyebrow') }}</p>
            <h2 class="sec-title">{{ text('home.services.title') }}</h2>
            <p class="sec-lead">{{ text('home.services.lead') }}</p>
        </div>

        <div class="svc-list">
            @foreach ($services as $service)
                <article class="svc-row reveal" style="--d:{{ number_format($loop->index * 0.05, 2) }}s">
                    <span class="svc-n">{{ $service->num }}</span>
                    <div class="svc-main">
                        <h3 class="svc-title">{{ $service->tr('title') }}</h3>
                        <p class="svc-desc">{{ $service->tr('short') }}</p>
                    </div>
                    <a class="svc-go" href="{{ route('services') }}#s{{ $loop->iteration }}">
                        <span>{{ text('common.learn_more') }}</span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= WORK ================= --}}
<section class="work" id="work">
    <div class="container">
        <div class="work-head">
            <div class="reveal">
                <p class="label">{{ text('home.work.eyebrow') }}</p>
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

{{-- ================= SOLUTIONS ================= --}}
<section class="solutions" id="solutions">
    <div class="container solutions-grid">
        <div class="sol-head reveal">
            <p class="label">{{ text('home.solutions.eyebrow') }}</p>
            <h2 class="sec-title">{{ text('home.solutions.title') }}</h2>
            <p class="sec-lead">{{ text('home.solutions.lead') }}</p>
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

{{-- ================= WHY ================= --}}
<section class="why" id="why">
    <div class="container">
        <div class="why-head reveal">
            <p class="label">{{ text('home.why.eyebrow') }}</p>
            <h2 class="sec-title">{{ text('home.why.title') }}</h2>
            <p class="sec-lead">{{ text('home.why.lead') }}</p>
        </div>

        <div class="why-grid">
            @foreach ($whyItems as $item)
                <div class="why-item reveal" style="--d:{{ number_format($loop->index * 0.06, 2) }}s">
                    <span class="why-n">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3>{{ $item->tr('title') }}</h3>
                    <p>{{ $item->tr('desc') }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= CONTACT ================= --}}
@include('partials.contact-band')

{{-- ================= PROCESS ================= --}}
<section class="process" id="process">
    <div class="container">
        <div class="sec-head reveal">
            <p class="label">{{ text('home.process.eyebrow') }}</p>
            <h2 class="sec-title">{{ text('home.process.title') }}</h2>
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

{{-- ================= INSIGHTS ================= --}}
<section class="insights" id="insights">
    <div class="container">
        <div class="sec-head reveal">
            <p class="label">{{ text('home.insights.eyebrow') }}</p>
            <h2 class="sec-title">{{ text('home.insights.title') }}</h2>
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

{{-- ================= CTA ================= --}}
<section class="cta">
    <div class="container cta-inner">
        <div class="cta-copy reveal">
            <p class="label">{{ text('home.cta.eyebrow') }}</p>
            <h2 class="cta-title">{{ text('home.cta.title') }}</h2>
        </div>
        <div class="cta-side reveal" style="--d:.08s">
            <p>{{ text('home.cta.lead') }}</p>
            <a class="btn btn-accent" href="{{ route('start-project') }}">
                <span>{{ text('home.cta.button') }}</span>
                <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
            @include('partials.contact-line', ['dark' => true])
        </div>
    </div>
</section>

@endsection
