@extends('layouts.app')

@section('title', text('about.hero.eyebrow') . ' — ' . setting('site_name', 'CODIB'))
@section('meta_description', text('about.hero.caption'))
@section('css', 'about')
@section('js', 'about')

@section('content')

<!-- ================= MANIFESTO HERO ================= -->
<section class="about-hero">
    <div class="about-hero-top">
        <div class="container">
            <p class="eyebrow reveal" style="justify-content:center">
                <span class="eyebrow-num">06</span>
                <span class="eyebrow-line"></span>
                <span>{{ text('about.hero.eyebrow') }}</span>
            </p>
        </div>
    </div>

    <div class="container about-hero-inner">
        <h1 class="manifesto reveal">
            <span class="line">{{ text('about.hero.line1') }}</span>
            <span class="line gold">{{ text('about.hero.line2') }}</span>
            <span class="line soft">{{ text('about.hero.line3') }}</span>
            <span class="line gold">{{ text('about.hero.line4') }}</span>
        </h1>

        <div class="manifesto-divider reveal" style="--d:.16s" aria-hidden="true">
            <span class="manifesto-divider-line"></span>
            <span class="manifesto-divider-dot"></span>
            <span class="manifesto-divider-line"></span>
        </div>

        <p class="manifesto-caption reveal" style="--d:.24s">
            {{ text('about.hero.caption') }}
        </p>
    </div>

    <div class="hero-scroll" aria-hidden="true">
        <span>{{ is_fa() ? 'اسکرول' : 'Scroll' }}</span>
        <svg viewBox="0 0 16 16" fill="none"><path d="M8 3v10M4 9l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </div>
</section>

<!-- ================= WHO WE ARE ================= -->
<section class="who section-light" id="who">
    <div class="container">
        <div class="who-grid">
            <div class="who-lead reveal">
                <p class="eyebrow">
                    <span class="eyebrow-num">01</span>
                    <span class="eyebrow-line"></span>
                    <span>{{ text('about.who.eyebrow') }}</span>
                </p>
                <h2 class="h2">{{ text('about.who.title') }}</h2>
                <p class="who-lead-text">{{ text('about.who.lead') }}</p>
            </div>

            <div class="who-body reveal" style="--d:.1s">
                <p>{{ text('about.who.p1') }}</p>
                <p>{{ text('about.who.p2') }}</p>

                <div class="who-pull">
                    <span class="who-pull-label">{{ text('about.who.position_label') }}</span>
                    <p class="who-pull-text">{{ text('about.who.position') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= MISSION / VISION ================= -->
<section class="section section-dark" id="mission">
    <div class="container">
        <div class="section-head reveal" style="margin-bottom:56px;max-width:680px">
            <p class="eyebrow">
                <span class="eyebrow-num">02</span>
                <span class="eyebrow-line"></span>
                <span>{{ text('about.mission.eyebrow') }}</span>
            </p>
            <h2 class="h2">{{ text('about.mission.title') }}</h2>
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

            <article class="mv-card reveal" style="--d:.1s">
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

<!-- ================= VALUES (ACCORDION) ================= -->
<section class="values-section section-light" id="values">
    <div class="container">
        <div class="values-head reveal">
            <p class="eyebrow">
                <span class="eyebrow-num">03</span>
                <span class="eyebrow-line"></span>
                <span>{{ text('about.values.eyebrow') }}</span>
            </p>
            <h2 class="h2">{{ text('about.values.title') }}</h2>
            <p class="lead">{{ text('about.values.lead') }}</p>
        </div>

        <div class="values-list" id="valuesList">
            @foreach ($values as $value)
                <div class="value-item reveal" style="--d:{{ number_format($loop->index * 0.05, 2) }}s">
                    <button class="value-toggle" aria-expanded="false">
                        <span class="value-num">{{ $value->num }}</span>
                        <h3 class="value-name">{{ $value->tr('title') }}</h3>
                        <span class="value-name-fa">{{ $value->tr('title') }}</span>
                        <span class="value-icon" aria-hidden="true"></span>
                    </button>
                    <div class="value-detail">
                        <div class="value-detail-inner">
                            <span class="value-detail-tag">{{ $value->tr('subtitle') }}</span>
                            <p class="value-detail-text">{{ $value->tr('desc') }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ================= APPROACH ================= -->
<section class="approach-section section-gray" id="approach">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow">
                <span class="eyebrow-num">04</span>
                <span class="eyebrow-line"></span>
                <span>{{ text('about.approach.eyebrow') }}</span>
            </p>
            <h2 class="h2">{{ text('about.approach.title') }}</h2>
            <p class="lead">{{ text('about.approach.lead') }}</p>
        </div>

        <div class="approach-grid">
            @foreach ($approach as $item)
                <div class="approach-col reveal" style="--d:{{ number_format($loop->index * 0.05, 2) }}s">
                    <div class="approach-num">{{ $item->num }}</div>
                    <div>
                        <h3 class="approach-title">{{ $item->tr('title') }}</h3>
                        <p class="approach-desc">{{ $item->tr('desc') }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ================= PROCESS ================= -->
<section class="process-section section-light" id="process">
    <div class="container">
        <div class="section-head reveal">
            <p class="eyebrow">
                <span class="eyebrow-num">05</span>
                <span class="eyebrow-line"></span>
                <span>{{ text('about.process.eyebrow') }}</span>
            </p>
            <h2 class="h2">{{ text('about.process.title') }}</h2>
        </div>

        <div class="process-flow">
            @foreach ($processSteps as $step)
                <div class="process-node reveal" style="--d:{{ number_format($loop->index * 0.05, 2) }}s">
                    <div class="process-node-top">
                        <span class="process-node-dot"></span>
                        <span class="process-node-line"></span>
                    </div>
                    <span class="process-node-num">{{ $step->num }}</span>
                    <h3 class="process-node-title">{{ $step->tr('title') }}</h3>
                    <p class="process-node-desc">{{ $step->tr('desc') }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ================= TEAM ================= -->
<section class="team-section section-gray" id="team">
    <div class="container">
        <div class="team-head reveal">
            <p class="eyebrow">
                <span class="eyebrow-num">06</span>
                <span class="eyebrow-line"></span>
                <span>{{ text('about.team.eyebrow') }}</span>
            </p>
            <div class="team-badge-row">
                <span class="team-badge"><span class="team-badge-dot"></span><span>{{ text('about.team.badge') }}</span></span>
            </div>
            <h2 class="h2">{{ text('about.team.title') }}</h2>
            <p class="lead">{{ text('about.team.lead') }}</p>
        </div>

        <div class="team-grid">
            @foreach ($teamRoles as $role)
                <div class="team-role reveal" style="--d:{{ number_format($loop->index * 0.05, 2) }}s">
                    <span class="team-role-num">{{ $role->num }}</span>
                    <h3 class="team-role-name">{{ $role->tr('title') }}</h3>
                    <p class="team-role-desc">{{ $role->tr('desc') }}</p>
                </div>
            @endforeach
        </div>

        <div class="team-note">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v.01M11 12h1v4h1"/></svg>
            <span>{{ is_fa() ? 'نام و پروفایل اعضای تیم پس از تأیید نهایی منتشر می‌شود.' : 'Individual names and profiles will be published after final confirmation.' }}</span>
        </div>
    </div>
</section>

<!-- ================= CTA ================= -->
<section class="section section-dark cta">
    <div class="cta-glow" aria-hidden="true"></div>
    <div class="container">
        <div class="cta-inner reveal">
            <p class="eyebrow">
                <span class="eyebrow-num">07</span>
                <span class="eyebrow-line"></span>
                <span>{{ is_fa() ? 'همکاری با ما' : 'Work With Us' }}</span>
            </p>
            <h2 class="h2">{{ text('about.cta.title') }}</h2>
            <p class="lead">{{ text('services.cta.lead') }}</p>
            <a class="btn btn-gold" href="{{ route('start-project') }}">
                <span>{{ text('home.cta.button') }}</span>
                <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </div>
</section>

@endsection
