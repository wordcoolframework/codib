@extends('layouts.app')

@section('title', text('solutions.hero.title1') . ' ' . text('solutions.hero.title2') . ' — ' . setting('site_name', 'CODIB'))
@section('meta_description', text('solutions.hero.lead'))
@section('css', 'solutions')
@section('js', 'solutions')

@section('content')

{{-- ================= MASTHEAD ================= --}}
<section class="mast">
    @include('partials.vanta-stage', ['vanta' => ['opacity' => '.5', 'opacityMobile' => '.3', 'quantity' => 2, 'wingSpan' => 24, 'speed' => 2]])
    <div class="container">
        <div class="mast-top">
            <p class="label">{{ text('solutions.hero.eyebrow') }}</p>
            <span class="mast-code">codib.ir/solutions</span>
        </div>

        <h1 class="mast-title">
            <span class="m-line"><span class="m-line-in">{{ text('solutions.hero.title1') }}</span></span>
            <span class="m-line m-line-accent"><span class="m-line-in">{{ text('solutions.hero.title2') }}</span></span>
        </h1>

        <div class="mast-foot">
            <p class="mast-lead reveal" style="--d:.2s">{{ text('solutions.hero.lead') }}</p>

            <div class="sol-pairs">
                @foreach ($solutions as $solution)
                    <a class="sol-pair" href="#{{ $solution->slug }}">
                        <span class="sol-pair-num">{{ $solution->num }}</span>
                        <span>
                            <span class="sol-pair-q">“{{ $solution->tr('challenge') }}”</span>
                            <span class="sol-pair-t" style="display:block">{{ $solution->tr('title') }}</span>
                        </span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ================= SOLUTION FINDER ================= --}}
@include('partials.solution-finder', ['solutions' => $solutions])

{{-- ================= SOLUTIONS BODY ================= --}}
<section class="band band-surface sol-body">
    <div class="container">
        <div class="sol-blocks">
            @foreach ($solutions as $solution)
                <article class="sol-block {{ $loop->even ? 'sol-block--reverse' : '' }}" id="{{ $solution->slug }}">
                    <div class="sol-grid">
                        <div class="sol-visual reveal">
                            {!! $solution->visual !!}
                            <div class="sol-visual-caption">
                                <strong>FIG. {{ $solution->num }}</strong>
                                <span>{{ $solution->tr('title') }}</span>
                            </div>
                        </div>

                        <div class="sol-content reveal" style="--d:.08s">
                            <div class="sol-head-row">
                                <span class="sol-head-num">{{ $solution->num }}</span>
                                <p class="label">{{ is_fa() ? 'راهکار' : 'Solution' }}</p>
                            </div>
                            <h2 class="sol-title">{{ $solution->tr('title') }}</h2>

                            <div class="sol-challenge">
                                <span class="sol-challenge-label">{{ is_fa() ? 'چالش' : 'The Challenge' }}</span>
                                <p class="sol-challenge-text">{{ $solution->tr('challenge') }}</p>
                            </div>

                            <p class="sol-desc">{{ $solution->tr('desc') }}</p>

                            <p class="label sol-caps-label">{{ is_fa() ? 'چه می‌سازیم' : 'What we build' }}</p>
                            <div class="sol-cap-list">
                                @foreach ($solution->trList('features') as $feature)
                                    <div class="sol-cap">
                                        <span class="sol-cap-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                        <span>{{ $feature }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="sol-cta-row">
                                <a class="btn btn-dark" href="{{ route('start-project') }}">
                                    <span>{{ $solution->tr('cta') }}</span>
                                    <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= CONTACT ================= --}}
@include('partials.contact-band')

{{-- ================= INDUSTRY ================= --}}
<section class="band band-surface">
    <div class="container">
        <div class="sol-blocks">
            @php
                $industries = is_fa()
                    ? [
                        ['آموزش', 'پلتفرم‌های یادگیری، سامانه‌های ارزیابی و عملیات مؤسسات آموزشی.'],
                        ['خرده‌فروشی', 'تجارت یکپارچه، هوش موجودی و عملیات فروش حضوری.'],
                        ['تولید', 'برنامه‌ریزی تولید، ردیابی کیفیت و هماهنگی تأمین‌کنندگان.'],
                        ['خدمات حرفه‌ای', 'پرتال‌های مشتریان، گردش کار همکاری و مدیریت دانش.'],
                        ['سلامت', 'گردش کار بالینی، هماهنگی بیماران و مدیریت داده‌های منطبق با مقررات.'],
                        ['شرکت‌های فناوری', 'پلتفرم‌های توسعه‌دهنده، ابزارهای داخلی و زیرساخت مقیاس‌پذیر.'],
                    ]
                    : [
                        ['Education', 'Learning platforms, assessment systems, and institutional operations.'],
                        ['Retail', 'Unified commerce, inventory intelligence, and in-store operations.'],
                        ['Manufacturing', 'Production planning, quality tracking, and supplier coordination.'],
                        ['Professional Services', 'Client portals, engagement workflows, and knowledge management.'],
                        ['Healthcare', 'Clinical workflows, patient coordination, and compliant data handling.'],
                        ['Technology Companies', 'Developer platforms, internal tooling, and scalable infrastructure.'],
                    ];
            @endphp
            <article class="sol-industry" id="industry">
                <div class="reveal">
                    <div class="sol-head-row">
                        <span class="sol-head-num">05</span>
                        <p class="label">{{ is_fa() ? 'راهکار · در حال توسعه' : 'Solution · In Development' }}</p>
                    </div>
                    <h2 class="sol-title">{{ is_fa() ? 'راهکارهای صنعتی' : 'Industry Solutions' }}</h2>
                    <p class="lead">{{ is_fa() ? 'برنامه‌های ویژه هر صنعت بر پایه همان بنیان مهندسی — فقط زمانی منتشر می‌شوند که تخصص و نمونه‌کار ما در آن بخش آماده ارائه باشد.' : 'Sector-specific programs built on the same engineering base — published only when our expertise and portfolio in each sector are ready to present.' }}</p>
                </div>

                <div class="industry-grid">
                    @foreach ($industries as $industry)
                        <div class="industry-card reveal" style="--d:{{ number_format($loop->index * 0.05, 2) }}s">
                            <div class="industry-top">
                                <span class="industry-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="industry-badge">{{ is_fa() ? 'در حال توسعه' : 'In Development' }}</span>
                            </div>
                            <h3 class="industry-name">{{ $industry[0] }}</h3>
                            <p class="industry-hint">{{ $industry[1] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="note reveal">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v.01M11 12h1v4h1"/></svg>
                    <span>{{ is_fa() ? 'صفحات صنعتی فقط پس از آنکه تخصص و نمونه‌کار ما در آن بخش قابل ارائه باشد منتشر می‌شوند. اگر در یکی از این صنایع فعال هستید و چالش مشخصی دارید، هم‌اکنون آماده گفت‌وگو درباره یک همکاری متناسب هستیم.' : 'Industry pages are published only after our expertise and portfolio in that sector can be presented. If you operate in one of these industries and have a concrete challenge, we\'re ready to discuss a tailored engagement now.' }}</span>
                </div>
            </article>
        </div>
    </div>
</section>

{{-- ================= CTA ================= --}}
<section class="cta">
    <div class="container">
        <div class="cta-inner">
            <div class="cta-copy reveal">
                <p class="label">{{ text('solutions.cta.eyebrow') }}</p>
                <h2 class="cta-title">{{ text('solutions.cta.title') }}</h2>
            </div>
            <div class="cta-side reveal" style="--d:.08s">
                <p>{{ text('solutions.cta.lead') }}</p>
                <a class="btn btn-accent" href="{{ route('start-project') }}">
                    <span>{{ text('solutions.cta.button') }}</span>
                    <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                @include('partials.contact-line', ['dark' => true])
            </div>
        </div>
    </div>
</section>

@endsection
