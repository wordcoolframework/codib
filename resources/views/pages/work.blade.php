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

{{-- ================= MASTHEAD ================= --}}
<section class="mast">
    @include('partials.vanta-stage', ['vanta' => ['opacity' => '.5', 'opacityMobile' => '.3', 'quantity' => 2, 'wingSpan' => 24, 'speed' => 2]])
    <div class="container">
        <div class="mast-top">
            <p class="label">{{ text('work.hero.eyebrow') }}</p>
            <span class="mast-code">codib.ir/work</span>
        </div>

        <h1 class="mast-title">
            <span class="m-line"><span class="m-line-in">{{ text('work.hero.title1') }}</span></span>
            <span class="m-line m-line-accent"><span class="m-line-in">{{ text('work.hero.title2') }}</span></span>
        </h1>

        <div class="mast-foot mast-foot--solo">
            <p class="mast-lead reveal" style="--d:.2s">{{ text('work.hero.lead') }}</p>
        </div>
    </div>
</section>

{{-- ================= FILTER BAR ================= --}}
<div class="work-filter">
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

{{-- ================= FEATURED PROJECT ================= --}}
@if ($featured)
<section class="work-featured">
    <div class="container">
        <div class="work-featured-head reveal">
            <span class="label">{{ text('work.featured.label') }}</span>
        </div>

        <article class="w-lead reveal" style="--d:.06s">
            <a class="w-lead-cover" href="{{ route('case-study', $featured->slug) }}" tabindex="-1" aria-hidden="true">
                {!! $featured->coverMarkup() !!}
            </a>
            <div class="w-lead-body">
                <div class="w-meta-row">
                    <span class="label">{{ $catLabels[$featured->category] ?? $featured->tr('meta') }}</span>
                    @if ($featured->is_concept)
                        <span class="tag">{{ text('common.concept') }}</span>
                    @endif
                </div>
                <h2 class="w-lead-title">
                    <a href="{{ route('case-study', $featured->slug) }}">{{ $featured->tr('title') }}</a>
                </h2>
                <p class="w-lead-summary">{{ $featured->tr('summary') }}</p>
                <div class="w-tags">
                    @foreach ($featured->trList('tags') as $tag)
                        <span>{{ $tag }}</span>
                    @endforeach
                </div>
                <a class="btn btn-line" href="{{ route('case-study', $featured->slug) }}">
                    <span>{{ is_fa() ? 'مطالعه موردی' : 'Read Case Study' }}</span>
                    <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>
        </article>
    </div>
</section>
@endif

{{-- ================= CONTACT ================= --}}
@include('partials.contact-band')

{{-- ================= PROJECTS GRID ================= --}}
<section class="work-list">
    <div class="container">
        <div class="w-grid" id="projectGrid">
            @foreach ($grid as $project)
                <article class="project-card reveal" data-category="{{ $project->category }}" style="--d:{{ number_format(($loop->index % 2) * 0.06, 2) }}s">
                    <a class="w-card-cover" href="{{ route('case-study', $project->slug) }}" tabindex="-1" aria-hidden="true">
                        @if ($project->is_concept)
                            <span class="w-card-badge">{{ text('common.concept') }}</span>
                        @endif
                        {!! $project->coverMarkup() !!}
                    </a>
                    <div class="w-card-meta">
                        <span>{{ $catLabels[$project->category] ?? $project->tr('meta') }}</span>
                        <span class="w-card-sep">·</span>
                        <span>2026</span>
                    </div>
                    <h3 class="w-card-title">
                        <a href="{{ route('case-study', $project->slug) }}">{{ $project->tr('title') }}</a>
                    </h3>
                    <p class="w-card-desc">{{ $project->tr('summary') }}</p>
                    <div class="w-card-tags">
                        @foreach ($project->trList('tags') as $tag)
                            <span>{{ $tag }}</span>
                        @endforeach
                    </div>
                    <a class="link-arrow" href="{{ route('case-study', $project->slug) }}">
                        <span>{{ text('common.view_case') }}</span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </article>
            @endforeach

            <div class="work-empty hidden" id="workEmpty">
                <p>{{ is_fa() ? 'هیچ پروژه‌ای با این فیلتر مطابقت ندارد.' : 'No projects match this filter.' }}</p>
            </div>
        </div>
    </div>
</section>

{{-- ================= CTA ================= --}}
<section class="cta">
    <div class="container">
        <div class="cta-inner">
            <div class="cta-copy reveal">
                <p class="label">{{ is_fa() ? 'پروژه شما' : 'Your Project' }}</p>
                <h2 class="cta-title">{{ text('work.cta.title') }}</h2>
            </div>
            <div class="cta-side reveal" style="--d:.08s">
                <p>{{ text('work.cta.lead') }}</p>
                <a class="btn btn-accent" href="{{ route('start-project') }}">
                    <span>{{ text('work.cta.button') }}</span>
                    <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                @include('partials.contact-line', ['dark' => true])
            </div>
        </div>
    </div>
</section>

@endsection
