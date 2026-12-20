@extends('layouts.app')

@section('title', text('services.hero.title1') . ' ' . text('services.hero.title2') . ' — ' . setting('site_name', 'CODIB'))
@section('meta_description', text('services.hero.lead'))
@section('css', 'services')
@section('js', 'services')

@section('content')

<!-- ================= SERVICE HERO ================= -->
<section class="svc-hero">
    <div class="container svc-hero-inner">
        <div class="svc-hero-copy">
            <p class="eyebrow reveal">
                <span class="eyebrow-num">02</span>
                <span class="eyebrow-line"></span>
                <span>{{ text('services.hero.eyebrow') }}</span>
            </p>
            <h1 class="display reveal" style="--d:.08s">
                <span>{{ text('services.hero.title1') }}</span><br />
                <span style="color:var(--gold)">{{ text('services.hero.title2') }}</span>
            </h1>
            <p class="svc-hero-lead reveal" style="--d:.16s">
                {{ text('services.hero.lead') }}
            </p>
        </div>

        <div class="svc-marker reveal" style="--d:.24s" aria-hidden="true">
            @foreach ($services as $service)
                <a class="svc-marker-row" href="#s{{ $loop->iteration }}">
                    <span class="svc-marker-num">{{ $service->num }}</span>
                    <span class="svc-marker-name">{{ $service->tr('title') }}</span>
                    <span class="svc-marker-dot"></span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- ================= SERVICES BODY ================= -->
<section class="svc-body section-light">
    <div class="container">
        <div class="svc-layout">

            <!-- STICKY INDEX -->
            <aside class="svc-index" aria-label="Service index">
                <p class="svc-index-label">{{ text('common.on_this_page') }}</p>
                <div class="svc-index-list">
                    @foreach ($services as $service)
                        <button class="svc-index-link {{ $loop->first ? 'active' : '' }}" data-target="s{{ $loop->iteration }}">
                            <span class="svc-index-num">{{ $service->num }}</span>
                            <span>{{ $service->tr('short_title') }}</span>
                        </button>
                    @endforeach
                </div>
            </aside>

            <!-- BLOCKS -->
            <div class="svc-blocks">
                @foreach ($services as $service)
                    <article class="svc-block" id="s{{ $loop->iteration }}">
                        <header class="svc-block-head">
                            <span class="svc-block-num">{{ $service->num }}</span>
                            <div class="svc-block-title">
                                <p class="svc-subtitle">{{ $service->tr('subtitle') }}</p>
                                <h2 class="h2">{{ $service->tr('title') }}</h2>
                            </div>
                        </header>

                        <p class="svc-intro reveal">{{ $service->tr('intro') }}</p>

                        <p class="svc-capabilities-label reveal">{{ text('common.capabilities') }}</p>
                        <div class="svc-capabilities reveal">
                            @foreach ($service->trList('features') as $feature)
                                <div class="capability">
                                    <span class="capability-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="capability-name">{{ $feature }}</span>
                                </div>
                            @endforeach
                        </div>

                        @php($notes = $service->trList('deliverables'))
                        @if (count($notes))
                            <div class="svc-note reveal">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 9v4M12 17h.01"/><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>
                                <span>{{ $notes[0] }}</span>
                            </div>
                        @endif

                        <div class="svc-cta-row reveal">
                            <a class="btn btn-dark" href="{{ route('start-project') }}">
                                <span>{{ $service->tr('cta') }}</span>
                                <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div><!-- /svc-blocks -->
        </div><!-- /svc-layout -->

        <!-- CROSS-LINKS -->
        <div class="svc-crosslink reveal" style="margin-top:clamp(56px,8vh,96px)">
            <a class="crosslink-card" href="{{ route('solutions') }}">
                <p class="eyebrow"><span>{{ text('home.solutions.eyebrow') }}</span></p>
                <h3 class="crosslink-title">{{ is_fa() ? 'ببینید خدمات چگونه به راهکار تبدیل می‌شوند.' : 'See how services combine into solutions.' }}</h3>
                <p class="crosslink-desc">{{ is_fa() ? 'سازمانی، تجارت الکترونیک، کسب‌وکار هوشمند و عملیات دیجیتال — بسته‌بندی‌شده حول مسائل کسب‌وکار، نه فناوری‌ها.' : 'Enterprise, e-commerce, AI-powered, and digital operations — packaged around business problems, not technologies.' }}</p>
                <span class="crosslink-link">
                    <span>{{ is_fa() ? 'مشاهده راهکارها' : 'Explore Solutions' }}</span>
                    <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
            </a>
            <a class="crosslink-card" href="{{ route('work') }}">
                <p class="eyebrow"><span>{{ text('home.work.eyebrow') }}</span></p>
                <h3 class="crosslink-title">{{ is_fa() ? 'این خدمات را در عمل ببینید.' : 'See these services in action.' }}</h3>
                <p class="crosslink-desc">{{ is_fa() ? 'پروژه‌ها، مطالعات موردی و پروژه‌های مفهومی منتخب که نشان می‌دهد CODIB این تخصص‌ها را چگونه به کار می‌گیرد.' : 'Selected projects, case studies, and concept projects showing how CODIB applies these disciplines.' }}</p>
                <span class="crosslink-link">
                    <span>{{ is_fa() ? 'مشاهده نمونه‌کارها' : 'View Our Work' }}</span>
                    <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
            </a>
        </div>
    </div>
</section>

<!-- ================= CTA ================= -->
<section class="section section-dark cta">
    <div class="cta-glow" aria-hidden="true"></div>
    <div class="container">
        <div class="cta-inner reveal">
            <p class="eyebrow">
                <span class="eyebrow-num">03</span>
                <span class="eyebrow-line"></span>
                <span>{{ text('services.cta.eyebrow') }}</span>
            </p>
            <h2 class="h2">{{ text('services.cta.title') }}</h2>
            <p class="lead">{{ text('services.cta.lead') }}</p>
            <a class="btn btn-gold" href="{{ route('start-project') }}">
                <span>{{ text('services.cta.button') }}</span>
                <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
        </div>
    </div>
</section>

@endsection
