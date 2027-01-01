@extends('layouts.app')

@section('title', $project->tr('title') . ' — ' . setting('site_name', 'CODIB'))
@section('meta_description', $project->tr('summary'))
@section('css', 'case-study')
@section('js', 'case-study')

@section('content')

@php
    $cs = is_array($project->case_study) ? $project->case_study : [];
    $loc = function ($value) {
        if (is_array($value)) {
            return $value[app()->getLocale()] ?? $value['en'] ?? '';
        }
        return (string) $value;
    };
    $catLabels = [
        'enterprise' => is_fa() ? 'راهکارهای سازمانی' : 'Enterprise Solutions',
        'ecommerce' => is_fa() ? 'تجارت الکترونیک' : 'E-commerce Solutions',
        'ai' => is_fa() ? 'هوش مصنوعی' : 'Artificial Intelligence',
        'operations' => is_fa() ? 'عملیات دیجیتال' : 'Digital Operations',
    ];
    $ov = $cs['overview'] ?? [];
    $bg = $cs['background'] ?? [];
    $ch = $cs['challenge'] ?? [];
    $ap = $cs['approach'] ?? [];
    $so = $cs['solution'] ?? [];
    $st = $cs['stack'] ?? [];
    $pr = $cs['process'] ?? [];
    $re = $cs['results'] ?? [];
    $rn = $cs['results_note'] ?? [];
    $rl = $cs['related'] ?? [];
    $next = $related->first();

    $toc = [['s-overview', '01', text('case.overview')]];
    if ($bg) { $toc[] = ['s-background', '02', text('case.background')]; }
    if ($ch) { $toc[] = ['s-challenge', '03', text('case.challenge')]; }
    if ($ap) { $toc[] = ['s-approach', '04', text('case.approach')]; }
    if ($so) { $toc[] = ['s-solution', '05', text('case.solution')]; }
    if ($st) { $toc[] = ['s-stack', '06', text('case.stack')]; }
    if ($pr) { $toc[] = ['s-process', '07', text('case.process')]; }
    if ($re) { $toc[] = ['s-results', '08', text('case.results')]; }
    if ($rl) { $toc[] = ['s-related', '09', text('case.related')]; }
    $toc[] = ['s-cta', '10', is_fa() ? 'ثبت درخواست' : 'Start a Project'];

    $linkFor = function ($href) {
        if (str_starts_with($href, 'services.html')) { return route('services') . '#' . explode('#', $href)[1]; }
        if (str_starts_with($href, 'solutions.html')) { return route('solutions') . '#' . explode('#', $href)[1]; }
        if (str_starts_with($href, 'case-study')) { return route('case-study', $href); }
        return route('work');
    };
@endphp

{{-- ================= HERO ================= --}}
<section class="cs-hero">
    @include('partials.vanta-stage', ['vanta' => ['opacity' => '.5', 'opacityMobile' => '.3', 'quantity' => 2, 'wingSpan' => 24, 'speed' => 2]])
    <div class="container">
        <div class="cs-hero-top">
            <a class="cs-back" href="{{ route('work') }}">
                <svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M10 4 6 8l4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>{{ is_fa() ? 'بازگشت به نمونه‌کارها' : 'Back to Our Work' }}</span>
            </a>
            <span class="mast-code">codib.ir/work/{{ $project->slug }}</span>
        </div>

        <div class="cs-hero-meta reveal">
            @if ($project->is_concept)
                <span class="tag">{{ text('common.concept') }}</span>
            @endif
            <p class="label">{{ $catLabels[$project->category] ?? '' }}</p>
        </div>

        <h1 class="cs-hero-title reveal" style="--d:.06s">{{ $project->tr('title') }}</h1>

        <p class="cs-hero-desc reveal" style="--d:.12s">{{ $project->tr('summary') }}</p>

        <div class="cs-facts reveal" style="--d:.16s">
            <div class="cs-fact">
                <span class="cs-fact-k">{{ is_fa() ? 'بخش' : 'Sector' }}</span>
                <span class="cs-fact-v">{{ $project->tr('meta') }}</span>
            </div>
            <div class="cs-fact">
                <span class="cs-fact-k">{{ is_fa() ? 'نوع' : 'Type' }}</span>
                <span class="cs-fact-v">{{ $project->is_concept ? text('common.concept') : (is_fa() ? 'پروژه مشتری' : 'Client Project') }}</span>
            </div>
            <div class="cs-fact">
                <span class="cs-fact-k">{{ is_fa() ? 'خدمات' : 'Services' }}</span>
                <span class="cs-fact-v">{{ implode(', ', $project->trList('tags')) }}</span>
            </div>
            <div class="cs-fact">
                <span class="cs-fact-k">{{ is_fa() ? 'سال' : 'Year' }}</span>
                <span class="cs-fact-v">2026</span>
            </div>
        </div>
    </div>
</section>

<div class="cs-cover container reveal">
    <div class="cs-hero-cover">
        {!! $project->coverMarkup() !!}
    </div>
</div>

<!-- LAYOUT: TOC + CONTENT -->
<div class="container">
    <div class="cs-layout">

        <!-- STICKY TOC -->
        <aside class="cs-toc" aria-label="Case study contents">
            <p class="cs-toc-label">{{ is_fa() ? 'فهرست' : 'Contents' }}</p>
            <div class="cs-toc-list">
                @foreach ($toc as $item)
                    <button class="cs-toc-link {{ $loop->first ? 'active' : '' }}" data-target="{{ $item[0] }}">
                        <span class="cs-toc-num">{{ $item[1] }}</span>
                        <span>{{ $item[2] }}</span>
                    </button>
                @endforeach
            </div>
        </aside>

        <!-- CONTENT -->
        <div class="cs-content">

            <!-- OVERVIEW -->
            <section class="cs-section" id="s-overview">
                <div class="cs-section-head">
                    <span class="cs-section-num">01</span>
                    <h2 class="cs-section-title">{{ text('case.overview') }}</h2>
                </div>
                <div class="cs-overview">
                    <p class="cs-overview-lead">
                        {{ $loc($ov['lead'] ?? '') ?: $project->tr('summary') }}
                    </p>
                    @if (!empty($ov['meta']))
                        <div class="cs-overview-meta">
                            @foreach ($ov['meta'] as $row)
                                <div class="cs-overview-meta-row">
                                    <span class="cs-overview-meta-k">{{ $loc($row['k'] ?? '') }}</span>
                                    <span class="cs-overview-meta-v">{{ $loc($row['v'] ?? '') }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @if (!empty($ov['kpis']))
                        <div class="cs-kpis">
                            @foreach ($ov['kpis'] as $kpi)
                                <div class="cs-kpi">
                                    <span class="cs-kpi-label">{{ $loc($kpi['label'] ?? '') }}</span>
                                    <span class="cs-kpi-value">{{ $loc($kpi['value'] ?? '') }}</span>
                                    <p class="cs-kpi-hint">{{ $loc($kpi['hint'] ?? '') }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>

            @if ($bg)
            <section class="cs-section" id="s-background">
                <div class="cs-section-head">
                    <span class="cs-section-num">02</span>
                    <h2 class="cs-section-title">{{ text('case.background') }}</h2>
                </div>
                <div class="cs-section-body">
                    @foreach ($bg as $paragraph)
                        <p>{{ $loc($paragraph) }}</p>
                    @endforeach
                </div>
            </section>
            @endif

            @if ($ch)
            <section class="cs-section" id="s-challenge">
                <div class="cs-section-head">
                    <span class="cs-section-num">03</span>
                    <h2 class="cs-section-title">{{ text('case.challenge') }}</h2>
                </div>
                <div class="cs-section-body">
                    <div class="cs-challenge-box">
                        <span class="cs-challenge-label">{{ $loc($ch['label'] ?? '') }}</span>
                        <p>{{ $loc($ch['lead'] ?? '') }}</p>
                    </div>
                    @foreach (($ch['paragraphs'] ?? []) as $paragraph)
                        <p>{{ $loc($paragraph) }}</p>
                    @endforeach
                </div>
            </section>
            @endif

            @if ($ap)
            <section class="cs-section" id="s-approach">
                <div class="cs-section-head">
                    <span class="cs-section-num">04</span>
                    <h2 class="cs-section-title">{{ text('case.approach') }}</h2>
                </div>
                <div class="cs-approach">
                    @foreach ($ap as $step)
                        <div class="cs-approach-step">
                            <span class="cs-approach-step-num">{{ $step['num'] ?? str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <div class="cs-approach-step-body">
                                <h3 class="cs-approach-step-title">{{ $loc($step['title'] ?? '') }}</h3>
                                <p class="cs-approach-step-desc">{{ $loc($step['desc'] ?? '') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
            @endif

            @if ($so)
            <section class="cs-section" id="s-solution">
                <div class="cs-section-head">
                    <span class="cs-section-num">05</span>
                    <h2 class="cs-section-title">{{ text('case.solution') }}</h2>
                </div>
                <div class="cs-section-body">
                    @foreach ($so as $paragraph)
                        <p>{{ $loc($paragraph) }}</p>
                    @endforeach
                </div>
            </section>
            @endif

            @if ($st)
            <section class="cs-section" id="s-stack">
                <div class="cs-section-head">
                    <span class="cs-section-num">06</span>
                    <h2 class="cs-section-title">{{ text('case.stack') }}</h2>
                </div>
                <div class="cs-stack">
                    @foreach ($st as $group)
                        <div class="cs-stack-group">
                            <h3 class="cs-stack-group-label">{{ $loc($group['label'] ?? '') }}</h3>
                            <div class="cs-stack-chips">
                                @foreach (($group['chips'] ?? []) as $chip)
                                    <span class="cs-stack-chip">{{ $chip }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
            @endif

            @if ($pr)
            <section class="cs-section" id="s-process">
                <div class="cs-section-head">
                    <span class="cs-section-num">07</span>
                    <h2 class="cs-section-title">{{ text('case.process') }}</h2>
                </div>
                <div class="cs-process">
                    @foreach ($pr as $step)
                        <div class="cs-process-step">
                            <span class="cs-process-step-tag">{{ $loc($step['tag'] ?? '') }}</span>
                            <h3 class="cs-process-step-title">{{ $loc($step['title'] ?? '') }}</h3>
                            <p class="cs-process-step-desc">{{ $loc($step['desc'] ?? '') }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
            @endif

            @if ($re)
            <section class="cs-section" id="s-results">
                <div class="cs-section-head">
                    <span class="cs-section-num">08</span>
                    <h2 class="cs-section-title">{{ text('case.results') }}</h2>
                </div>
                <div class="cs-section-body">
                    @if ($loc($rn ?? ''))
                        <div class="note cs-results-note">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v.01M11 12h1v4h1"/></svg>
                            <span>{{ $loc($rn) }}</span>
                        </div>
                    @endif
                    <div class="cs-kpis">
                        @foreach ($re as $kpi)
                            <div class="cs-kpi">
                                <span class="cs-kpi-label">{{ $loc($kpi['label'] ?? '') }}</span>
                                <span class="cs-kpi-value">{{ $loc($kpi['value'] ?? '') }}</span>
                                <p class="cs-kpi-hint">{{ $loc($kpi['hint'] ?? '') }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
            @endif

            @if ($rl)
            <section class="cs-section" id="s-related">
                <div class="cs-section-head">
                    <span class="cs-section-num">09</span>
                    <h2 class="cs-section-title">{{ text('case.related') }}</h2>
                </div>
                <div class="cs-related">
                    @foreach ($rl as $card)
                        <a class="cs-related-card" href="{{ $linkFor($card['href'] ?? '') }}">
                            <span class="cs-related-card-label">{{ $loc($card['label'] ?? '') }}</span>
                            <h3 class="cs-related-card-title">{{ $loc($card['title'] ?? '') }}</h3>
                            <p class="cs-related-card-desc">{{ $loc($card['desc'] ?? '') }}</p>
                            <span class="cs-related-card-link">
                                <span>{{ text('common.learn_more') }}</span>
                                <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>
            @endif

            <!-- CTA -->
            <section class="cs-section" id="s-cta">
                <div class="cs-section-head">
                    <span class="cs-section-num">10</span>
                    <h2 class="cs-section-title">{{ text('case.cta.eyebrow') }}</h2>
                </div>
                <div class="cs-cta">
                    <h2 class="cs-cta-title">{{ text('case.cta.title') }}</h2>
                    <p class="cs-cta-lead">{{ text('case.cta.lead') }}</p>
                    <a class="btn btn-accent" href="{{ route('start-project') }}">
                        <span>{{ text('case.cta.button') }}</span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    @include('partials.contact-line', ['dark' => true])
                </div>
            </section>

        </div><!-- /cs-content -->
    </div><!-- /cs-layout -->

    <!-- NEXT PROJECT -->
    @if ($next)
    <div class="cs-next">
        <div class="cs-next-head">
            <span class="cs-next-label">{{ is_fa() ? 'پروژه بعدی' : 'Next Project' }}</span>
            <a class="link-arrow" href="{{ route('work') }}">
                <span>{{ is_fa() ? 'مشاهده همه' : 'View All' }}</span>
                <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
        <a class="cs-next-card" href="{{ route('case-study', $next->slug) }}">
            <div class="cs-next-cover">
                {!! $next->coverMarkup() !!}
            </div>
            <div class="cs-next-body">
                <span class="cs-next-meta">{{ $catLabels[$next->category] ?? '' }} · {{ $next->is_concept ? (is_fa() ? 'مفهومی' : 'Concept') : (is_fa() ? 'مشتری' : 'Client') }}</span>
                <h3 class="cs-next-title">{{ $next->tr('title') }}</h3>
                <p class="cs-next-desc">{{ $next->tr('summary') }}</p>
                <span class="cs-next-link">
                    <span>{{ text('common.view_case') }}</span>
                    <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
            </div>
        </a>
    </div>
    @endif
</div><!-- /container -->

@endsection
