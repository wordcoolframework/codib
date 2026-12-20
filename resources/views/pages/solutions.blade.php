@extends('layouts.app')

@section('title', text('solutions.hero.title1') . ' ' . text('solutions.hero.title2') . ' — ' . setting('site_name', 'CODIB'))
@section('meta_description', text('solutions.hero.lead'))
@section('css', 'solutions')
@section('js', 'solutions')

@section('content')

<!-- ================= SOLUTIONS HERO ================= -->
<section class="sol-hero">
    <div class="container sol-hero-inner">
        <div class="sol-hero-copy">
            <p class="eyebrow reveal">
                <span class="eyebrow-num">04</span>
                <span class="eyebrow-line"></span>
                <span>{{ text('solutions.hero.eyebrow') }}</span>
            </p>
            <h1 class="display reveal" style="--d:.08s">
                <span>{{ text('solutions.hero.title1') }}</span><br />
                <span class="gold">{{ text('solutions.hero.title2') }}</span>
            </h1>
            <p class="sol-hero-lead reveal" style="--d:.16s">
                {{ text('solutions.hero.lead') }}
            </p>
        </div>

        <div class="sol-hero-pairs reveal" style="--d:.24s">
            @foreach ($solutions as $solution)
                <a class="sol-pair" href="#{{ $solution->slug }}">
                    <span class="sol-pair-num">{{ $solution->num }}</span>
                    <div class="sol-pair-body">
                        <p class="sol-pair-challenge">“{{ $solution->tr('challenge') }}”</p>
                        <p class="sol-pair-solution">{{ $solution->tr('title') }}</p>
                    </div>
                    <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- ================= SOLUTIONS BODY ================= -->
<section class="sol-body section-light">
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

                        <div class="sol-content reveal" style="--d:.1s">
                            <div class="sol-head">
                                <span class="sol-head-num">{{ $solution->num }}</span>
                                <span class="sol-head-label">{{ is_fa() ? 'راهکار' : 'Solution' }}</span>
                            </div>
                            <h2 class="sol-title">{{ $solution->tr('title') }}</h2>

                            <div class="sol-challenge">
                                <span class="sol-challenge-label">{{ is_fa() ? 'چالش' : 'The Challenge' }}</span>
                                <p class="sol-challenge-text">{{ $solution->tr('challenge') }}</p>
                            </div>

                            <p class="sol-desc">{{ $solution->tr('desc') }}</p>

                            <div class="sol-caps-label">{{ is_fa() ? 'چه می‌سازیم' : 'What we build' }}</div>
                            <div class="sol-cap-list">
                                @foreach ($solution->trList('features') as $feature)
                                    <div class="sol-cap">
                                        <span class="sol-cap-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                        <span class="sol-cap-name">{{ $feature }}</span>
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

            <!-- INDUSTRY -->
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
                <div class="sol-industry-inner">
                    <div class="sol-industry-head reveal">
                        <div class="sol-head">
                            <span class="sol-head-num">05</span>
                            <span class="sol-head-label">{{ is_fa() ? 'راهکار · در حال توسعه' : 'Solution · In Development' }}</span>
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

                    <div class="sol-industry-note reveal">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v.01M11 12h1v4h1"/></svg>
                        <span>{{ is_fa() ? 'صفحات صنعتی فقط پس از آنکه تخصص و نمونه‌کار ما در آن بخش قابل ارائه باشد منتشر می‌شوند. اگر در یکی از این صنایع فعال هستید و چالش مشخصی دارید، هم‌اکنون آماده گفت‌وگو درباره یک همکاری متناسب هستیم.' : 'Industry pages are published only after our expertise and portfolio in that sector can be presented. If you operate in one of these industries and have a concrete challenge, we\'re ready to discuss a tailored engagement now.' }}</span>
                    </div>
                </div>
            </article>
        </div><!-- /sol-blocks -->
    </div>
</section>

<!-- ================= CTA ================= -->
<section class="section section-dark cta">
    <div class="cta-glow" aria-hidden="true"></div>
    <div class="container">
        <div class="cta-inner reveal">
            <p class="eyebrow">
                <span class="eyebrow-num">11</span>
                <span class="eyebrow-line"></span>
                <span>{{ text('solutions.cta.eyebrow') }}</span>
            </p>
            <h2 class="h2">{{ text('solutions.cta.title') }}</h2>
            <p class="lead">{{ text('solutions.cta.lead') }}</p>
            <a class="btn btn-gold" href="{{ route('start-project') }}">
                <span>{{ text('solutions.cta.button') }}</span>
                <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </div>
</section>

@endsection
