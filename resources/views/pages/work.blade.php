@extends('layouts.app')

@section('title', text('work.hero.title1') . ' ' . text('work.hero.title2') . ' — ' . setting('site_name', 'CODIB'))
@section('meta_description', text('work.hero.lead'))
@section('css', 'work')
@section('js', 'work')

@section('content')

@php
    $grid = $projects->filter(fn ($p) => ! $featured || $p->id !== $featured->id);
    $categories = ['enterprise', 'ecommerce', 'ai', 'operations'];
    $counts = ['all' => $grid->count()];
    foreach ($categories as $cat) {
        $counts[$cat] = $grid->where('category', $cat)->count();
    }
    $catLabels = [
        'enterprise' => text('work.filter.enterprise'),
        'ecommerce' => text('work.filter.ecommerce'),
        'ai' => text('work.filter.ai'),
        'operations' => text('work.filter.operations'),
    ];
@endphp

<!-- HERO -->
<section class="work-hero">
    <div class="container work-hero-inner">
        <p class="eyebrow reveal">
            <span class="eyebrow-num">05</span>
            <span class="eyebrow-line"></span>
            <span>{{ text('work.hero.eyebrow') }}</span>
        </p>
        <h1 class="display reveal" style="--d:.08s">
            <span>{{ text('work.hero.title1') }}</span><br />
            <span class="gold">{{ text('work.hero.title2') }}</span>
        </h1>
        <p class="work-hero-lead reveal" style="--d:.16s">{{ text('work.hero.lead') }}</p>
    </div>
</section>

<!-- FILTER BAR -->
<div class="work-filter-bar">
    <div class="container work-filter-inner">
        <div class="work-filter-tabs" role="tablist" aria-label="Filter projects by category">
            <button class="filter-tab active" data-filter="all" role="tab" aria-selected="true">
                <span>{{ text('work.filter.all') }}</span>
                <span class="count" data-count="all">{{ $counts['all'] }}</span>
            </button>
            @foreach ($categories as $cat)
                <button class="filter-tab" data-filter="{{ $cat }}" role="tab" aria-selected="false">
                    <span>{{ $catLabels[$cat] }}</span>
                    <span class="count" data-count="{{ $cat }}">{{ $counts[$cat] }}</span>
                </button>
            @endforeach
        </div>
        <div class="work-filter-count">
            <span>{{ text('work.showing') }}</span>
            <strong id="visibleCount">{{ $counts['all'] }}</strong>
            <span>{{ str_replace(':count', (string) $counts['all'], text('work.of_projects')) }}</span>
        </div>
    </div>
</div>

<!-- FEATURED PROJECT -->
@if ($featured)
<section class="work-featured section-light">
    <div class="container">
        <div class="work-featured-head reveal">
            <span class="work-featured-label">{{ text('work.featured.label') }}</span>
            <span class="work-featured-line"></span>
        </div>

        <article class="featured-card reveal">
            <a class="featured-cover" href="{{ route('case-study', $featured->slug) }}" aria-label="{{ $featured->tr('title') }}">
                {!! $featured->coverMarkup() !!}
            </a>
            <div class="featured-body">
                @if ($featured->is_concept)
                    <span class="badge-concept">{{ text('common.concept') }}</span>
                @endif
                <span class="featured-category">{{ $catLabels[$featured->category] ?? $featured->tr('meta') }}</span>
                <h2 class="featured-title">{{ $featured->tr('title') }}</h2>
                <p class="featured-desc">{{ $featured->tr('summary') }}</p>
                <div class="featured-services">
                    @foreach ($featured->trList('tags') as $tag)
                        <span class="service-tag">{{ $tag }}</span>
                    @endforeach
                </div>
                <div class="featured-cta">
                    <a class="btn btn-dark" href="{{ route('case-study', $featured->slug) }}">
                        <span>{{ is_fa() ? 'مطالعه موردی' : 'Read Case Study' }}</span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>
            </div>
        </article>
    </div>
</section>
@endif

<!-- PROJECTS GRID -->
<section class="work-grid-section section-gray">
    <div class="container">
        <div class="work-grid" id="projectGrid">
            @foreach ($grid as $project)
                <article class="project-card" data-category="{{ $project->category }}">
                    <a class="project-cover" href="{{ route('case-study', $project->slug) }}" aria-label="{{ $project->tr('title') }}">
                        @if ($project->is_concept)
                            <span class="project-badge">{{ text('common.concept') }}</span>
                        @endif
                        {!! $project->coverMarkup() !!}
                    </a>
                    <div class="project-body">
                        <div class="project-meta">
                            <span class="project-meta-cat">{{ $catLabels[$project->category] ?? $project->tr('meta') }}</span>
                            <span class="project-meta-dot"></span>
                            <span>2026</span>
                        </div>
                        <h3 class="project-title">{{ $project->tr('title') }}</h3>
                        <p class="project-desc">{{ $project->tr('summary') }}</p>
                        <div class="project-services">
                            @foreach ($project->trList('tags') as $tag)
                                <span class="project-service-tag">{{ $tag }}</span>
                            @endforeach
                        </div>
                        <a class="project-link" href="{{ route('case-study', $project->slug) }}">
                            <span>{{ text('common.view_case') }}</span>
                            <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </a>
                    </div>
                </article>
            @endforeach

            <div class="work-empty hidden" id="workEmpty">
                <p>{{ is_fa() ? 'هیچ پروژه‌ای با این فیلتر مطابقت ندارد.' : 'No projects match this filter.' }}</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section section-dark cta">
    <div class="cta-glow" aria-hidden="true"></div>
    <div class="container">
        <div class="cta-inner reveal">
            <p class="eyebrow">
                <span class="eyebrow-num">06</span>
                <span class="eyebrow-line"></span>
                <span>{{ is_fa() ? 'پروژه شما' : 'Your Project' }}</span>
            </p>
            <h2 class="h2">{{ text('work.cta.title') }}</h2>
            <p class="lead">{{ text('work.cta.lead') }}</p>
            <a class="btn btn-gold" href="{{ route('start-project') }}">
                <span>{{ text('work.cta.button') }}</span>
                <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </div>
</section>

@endsection
