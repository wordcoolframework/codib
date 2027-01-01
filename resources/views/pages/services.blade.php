@extends('layouts.app')

@section('title', text('services.hero.title1') . ' ' . text('services.hero.title2') . ' — ' . setting('site_name', 'CODIB'))
@section('meta_description', text('services.hero.lead'))
@section('css', 'services')
@section('js', 'services')

@section('content')

{{-- ================= MASTHEAD ================= --}}
<section class="mast">
    @include('partials.vanta-stage', ['vanta' => ['opacity' => '.5', 'opacityMobile' => '.3', 'quantity' => 2, 'wingSpan' => 24, 'speed' => 2]])
    <div class="container">
        <div class="mast-top">
            <p class="label">{{ text('services.hero.eyebrow') }}</p>
            <span class="mast-code">codib.ir/services</span>
        </div>

        <h1 class="mast-title">
            <span class="m-line"><span class="m-line-in">{{ text('services.hero.title1') }}</span></span>
            <span class="m-line m-line-accent"><span class="m-line-in">{{ text('services.hero.title2') }}</span></span>
        </h1>

        <div class="mast-foot">
            <p class="mast-lead reveal" style="--d:.2s">{{ text('services.hero.lead') }}</p>

            <aside class="mast-index" aria-label="{{ text('common.on_this_page') }}">
                <p class="label">{{ text('common.on_this_page') }}</p>
                <ol class="index-list">
                    @foreach ($services as $service)
                        <li>
                            <a class="svc-marker-row" href="#s{{ $loop->iteration }}">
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

{{-- ================= SERVICES BODY ================= --}}
<section class="band band-surface svc-body">
    <div class="container svc-layout">

        {{-- Sticky index --}}
        <aside class="svc-index" aria-label="{{ text('common.on_this_page') }}">
            <p class="svc-index-label label">{{ text('common.on_this_page') }}</p>
            <div class="svc-index-list">
                @foreach ($services as $service)
                    <button class="svc-index-link {{ $loop->first ? 'active' : '' }}" data-target="s{{ $loop->iteration }}">
                        <span class="svc-index-num">{{ $service->num }}</span>
                        <span>{{ $service->tr('short_title') }}</span>
                    </button>
                @endforeach
            </div>
        </aside>

        {{-- Blocks --}}
        <div class="svc-blocks">
            @foreach ($services as $service)
                <article class="svc-block" id="s{{ $loop->iteration }}">
                    <header class="svc-block-head reveal">
                        <span class="svc-block-num">{{ $service->num }}</span>
                        <div>
                            <p class="label">{{ $service->tr('subtitle') }}</p>
                            <h2 class="svc-block-title">{{ $service->tr('title') }}</h2>
                        </div>
                    </header>

                    <div class="svc-block-grid">
                        <div class="svc-block-main">
                            <p class="svc-intro reveal">{{ $service->tr('intro') }}</p>

                            @php($notes = $service->trList('deliverables'))
                            @if (count($notes))
                                <div class="note reveal" style="--d:.06s">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v.01M11 12h1v4h1"/></svg>
                                    <span>{{ $notes[0] }}</span>
                                </div>
                            @endif

                            <div class="reveal" style="--d:.1s">
                                <a class="btn btn-dark" href="{{ route('start-project') }}">
                                    <span>{{ $service->tr('cta') }}</span>
                                    <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </a>
                            </div>
                        </div>

                        <div class="svc-caps-wrap reveal" style="--d:.06s">
                            <p class="svc-cap-label label">{{ text('common.capabilities') }}</p>
                            <ul class="svc-caps">
                                @foreach ($service->trList('features') as $feature)
                                    <li class="svc-cap">
                                        <span class="svc-cap-n">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>

</section>

{{-- ================= CONTACT ================= --}}
@include('partials.contact-band')

{{-- ================= CROSS-LINKS ================= --}}
<section class="band">
    <div class="container">
        <div class="crosslinks">
            <a class="crosslink reveal" href="{{ route('solutions') }}">
                <p class="label">{{ text('home.solutions.eyebrow') }}</p>
                <h3 class="crosslink-title">{{ is_fa() ? 'ببینید خدمات چگونه به راهکار تبدیل می‌شوند.' : 'See how services combine into solutions.' }}</h3>
                <p class="crosslink-desc">{{ is_fa() ? 'سازمانی، تجارت الکترونیک، کسب‌وکار هوشمند و عملیات دیجیتال — بسته‌بندی‌شده حول مسائل کسب‌وکار، نه فناوری‌ها.' : 'Enterprise, e-commerce, AI-powered, and digital operations — packaged around business problems, not technologies.' }}</p>
                <span class="link-arrow">
                    <span>{{ is_fa() ? 'مشاهده راهکارها' : 'Explore Solutions' }}</span>
                    <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
            </a>
            <a class="crosslink reveal" style="--d:.08s" href="{{ route('work') }}">
                <p class="label">{{ text('home.work.eyebrow') }}</p>
                <h3 class="crosslink-title">{{ is_fa() ? 'این خدمات را در عمل ببینید.' : 'See these services in action.' }}</h3>
                <p class="crosslink-desc">{{ is_fa() ? 'پروژه‌ها، مطالعات موردی و پروژه‌های مفهومی منتخب که نشان می‌دهد CODIB این تخصص‌ها را چگونه به کار می‌گیرد.' : 'Selected projects, case studies, and concept projects showing how CODIB applies these disciplines.' }}</p>
                <span class="link-arrow">
                    <span>{{ is_fa() ? 'مشاهده نمونه‌کارها' : 'View Our Work' }}</span>
                    <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
            </a>
        </div>
    </div>
</section>

{{-- ================= CTA ================= --}}
<section class="cta">
    <div class="container">
        <div class="cta-inner">
            <div class="cta-copy reveal">
                <p class="label">{{ text('services.cta.eyebrow') }}</p>
                <h2 class="cta-title">{{ text('services.cta.title') }}</h2>
            </div>
            <div class="cta-side reveal" style="--d:.08s">
                <p>{{ text('services.cta.lead') }}</p>
                <a class="btn btn-accent" href="{{ route('start-project') }}">
                    <span>{{ text('services.cta.button') }}</span>
                    <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                @include('partials.contact-line', ['dark' => true])
            </div>
        </div>
    </div>
</section>

@endsection
