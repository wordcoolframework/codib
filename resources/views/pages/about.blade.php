@extends('layouts.app')

@section('title', text('about.hero.eyebrow') . ' — ' . setting('site_name', 'CODIB'))
@section('meta_description', text('about.hero.caption'))
@section('css', 'about')
@section('js', 'about')

@push('styles')
<noscript><style>.value-detail{grid-template-rows:1fr!important;opacity:1!important}.value-icon{display:none}</style></noscript>
@endpush

@section('content')

{{-- ================= MASTHEAD ================= --}}
<section class="mast">
    @include('partials.vanta-stage', ['vanta' => ['opacity' => '.5', 'opacityMobile' => '.3', 'quantity' => 2, 'wingSpan' => 24, 'speed' => 2]])
    <div class="container">
        <div class="mast-top">
            <p class="label">{{ text('about.hero.eyebrow') }}</p>
            <span class="mast-code">codib.ir/about</span>
        </div>

        <h1 class="mast-title">
            <span class="m-line"><span class="m-line-in">{{ text('about.hero.line1') }}</span></span>
            <span class="m-line m-line-accent"><span class="m-line-in">{{ text('about.hero.line2') }}</span></span>
            <span class="m-line m-line-soft"><span class="m-line-in">{{ text('about.hero.line3') }}</span></span>
            <span class="m-line m-line-accent"><span class="m-line-in">{{ text('about.hero.line4') }}</span></span>
        </h1>

        <p class="mast-lead about-caption reveal" style="--d:.4s">{{ text('about.hero.caption') }}</p>
    </div>
</section>

{{-- ================= WHO WE ARE ================= --}}
<section class="band" id="who">
    <div class="container">
        <div class="about-who">
            <div class="about-who-lead reveal">
                <p class="label">{{ text('about.who.eyebrow') }}</p>
                <h2 class="sec-title">{{ text('about.who.title') }}</h2>
                <p class="sec-lead">{{ text('about.who.lead') }}</p>
            </div>

            <div class="about-who-body reveal" style="--d:.08s">
                <p>{{ text('about.who.p1') }}</p>
                <p>{{ text('about.who.p2') }}</p>

                <div class="about-pull">
                    <span class="label">{{ text('about.who.position_label') }}</span>
                    <p class="about-pull-text">{{ text('about.who.position') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= MISSION / VISION ================= --}}
<section class="about-mv" id="mission">
    <div class="container">
        <div class="reveal">
            <p class="label">{{ text('about.mission.eyebrow') }}</p>
            <h2 class="sec-title" style="margin-top:16px">{{ text('about.mission.title') }}</h2>
        </div>

        <div class="mv-grid">
            <article class="mv-card reveal">
                <div class="mv-head">
                    <span class="mv-num">01</span>
                    <span>{{ text('about.mission.mission_label') }}</span>
                </div>
                <h3 class="mv-title">{{ text('about.mission.mission_title') }}</h3>
                <p class="mv-text">{{ text('about.mission.mission_text') }}</p>
            </article>

            <article class="mv-card reveal" style="--d:.08s">
                <div class="mv-head">
                    <span class="mv-num">02</span>
                    <span>{{ text('about.mission.vision_label') }}</span>
                </div>
                <h3 class="mv-title">{{ text('about.mission.vision_title') }}</h3>
                <p class="mv-text">{{ text('about.mission.vision_text') }}</p>
            </article>
        </div>
    </div>
</section>

{{-- ================= VALUES (ACCORDION) ================= --}}
<section class="band band-surface" id="values">
    <div class="container">
        <div class="sec-head reveal">
            <p class="label">{{ text('about.values.eyebrow') }}</p>
            <div>
                <h2 class="sec-title">{{ text('about.values.title') }}</h2>
                <p class="sec-lead">{{ text('about.values.lead') }}</p>
            </div>
        </div>

        <div class="values-list" id="valuesList">
            @foreach ($values as $value)
                <div class="value-item reveal" style="--d:{{ number_format($loop->index * 0.04, 2) }}s">
                    <button class="value-toggle" aria-expanded="false">
                        <span class="value-num">{{ $value->num }}</span>
                        <span class="value-name">{{ $value->tr('title') }}</span>
                        <span class="value-icon" aria-hidden="true"></span>
                    </button>
                    <div class="value-detail">
                        <div class="value-detail-inner">
                            <div class="value-detail-body">
                                <span class="label">{{ $value->tr('subtitle') }}</span>
                                <p class="value-detail-text">{{ $value->tr('desc') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= CONTACT ================= --}}
@include('partials.contact-band')

{{-- ================= APPROACH ================= --}}
<section class="band" id="approach">
    <div class="container">
        <div class="sec-head reveal">
            <p class="label">{{ text('about.approach.eyebrow') }}</p>
            <div>
                <h2 class="sec-title">{{ text('about.approach.title') }}</h2>
                <p class="sec-lead">{{ text('about.approach.lead') }}</p>
            </div>
        </div>

        <div class="about-approach">
            @foreach ($approach as $item)
                <div class="approach-col reveal" style="--d:{{ number_format($loop->index * 0.06, 2) }}s">
                    <span class="approach-num">{{ $item->num }}</span>
                    <h3 class="approach-title">{{ $item->tr('title') }}</h3>
                    <p class="approach-desc">{{ $item->tr('desc') }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= PROCESS ================= --}}
<section class="band band-surface" id="process">
    <div class="container">
        <div class="sec-head reveal">
            <p class="label">{{ text('about.process.eyebrow') }}</p>
            <h2 class="sec-title">{{ text('about.process.title') }}</h2>
        </div>

        <div class="about-process">
            @foreach ($processSteps as $step)
                <div class="process-node reveal" style="--d:{{ number_format($loop->index * 0.05, 2) }}s">
                    <span class="process-node-num">{{ $step->num }}</span>
                    <h3 class="process-node-title">{{ $step->tr('title') }}</h3>
                    <p class="process-node-desc">{{ $step->tr('desc') }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= TEAM ================= --}}
<section class="band" id="team">
    <div class="container">
        <div class="sec-head reveal">
            <p class="label">{{ text('about.team.eyebrow') }}</p>
            <div class="team-head">
                <h2 class="sec-title">{{ text('about.team.title') }}</h2>
                <p class="sec-lead">{{ text('about.team.lead') }}</p>
                <span class="tag" style="margin-top:16px">{{ text('about.team.badge') }}</span>
            </div>
        </div>

        <div class="about-team">
            @foreach ($teamRoles as $role)
                <div class="team-role reveal" style="--d:{{ number_format($loop->index * 0.05, 2) }}s">
                    <span class="team-role-num">{{ $role->num }}</span>
                    <h3 class="team-role-name">{{ $role->tr('title') }}</h3>
                    <p class="team-role-desc">{{ $role->tr('desc') }}</p>
                </div>
            @endforeach
        </div>

        <div class="note reveal">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v.01M11 12h1v4h1"/></svg>
            <span>{{ is_fa() ? 'نام و پروفایل اعضای تیم پس از تأیید نهایی منتشر می‌شود.' : 'Individual names and profiles will be published after final confirmation.' }}</span>
        </div>
    </div>
</section>

{{-- ================= CTA ================= --}}
<section class="cta">
    <div class="container">
        <div class="cta-inner">
            <div class="cta-copy reveal">
                <p class="label">{{ is_fa() ? 'همکاری با ما' : 'Work With Us' }}</p>
                <h2 class="cta-title">{{ text('about.cta.title') }}</h2>
            </div>
            <div class="cta-side reveal" style="--d:.08s">
                <p>{{ text('services.cta.lead') }}</p>
                <a class="btn btn-accent" href="{{ route('start-project') }}">
                    <span>{{ text('home.cta.button') }}</span>
                    <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                @include('partials.contact-line', ['dark' => true])
            </div>
        </div>
    </div>
</section>

@endsection
