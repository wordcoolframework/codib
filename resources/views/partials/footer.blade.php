@php
    $locale = app()->getLocale();
    $isHome = request()->routeIs('home');
    $link = fn ($hash) => $isHome ? $hash : url('/') . $hash;
    $footerServices = \App\Models\MenuItem::location('footer_services')->get();
    $footerCompany = \App\Models\MenuItem::location('footer_company')->get();
    $footerConnect = \App\Models\MenuItem::location('footer_connect')->get();
@endphp

<!-- ================= FOOTER ================= -->
<footer class="site-footer">
    @include('partials.vanta-stage', ['vanta' => ['bg' => '#101827', 'opacity' => '.7', 'opacityMobile' => '.4', 'quantity' => 2, 'wingSpan' => 28, 'speed' => 2.2]])
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a class="brand" href="{{ $link('#home') }}" aria-label="{{ setting('site_name', 'CODIB') }}">
                    <svg class="brand-mark" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <path d="M23 7.5A11.5 11.5 0 1 0 23 24.5" stroke="currentColor" stroke-width="3.5" stroke-linecap="square"/>
                        <rect x="23" y="3" width="5" height="5" fill="var(--accent)"/>
                    </svg>
                    <span class="brand-word">{{ setting('site_name', 'CODIB') }}</span>
                </a>
                <p>{{ setting('site_name', 'CODIB') }} — {{ setting('site_tagline', 'Digital Solutions for a Smarter Future') }}</p>
                @include('partials.contact-line', ['dark' => true, 'class' => 'footer-contact'])
            </div>

            <div class="footer-col">
                @if ($footerServices->isNotEmpty())
                    <h2 class="footer-heading">{{ $footerServices->first()->tr('label') }}</h2>
                    @foreach ($footerServices->slice(1) as $item)
                        <a href="{{ $link($item->url) }}">{{ $item->tr('label') }}</a>
                    @endforeach
                @endif
            </div>

            <div class="footer-col">
                @if ($footerCompany->isNotEmpty())
                    <h2 class="footer-heading">{{ $footerCompany->first()->tr('label') }}</h2>
                    @foreach ($footerCompany->slice(1) as $item)
                        <a href="{{ $link($item->url) }}">{{ $item->tr('label') }}</a>
                    @endforeach
                @endif
            </div>

            <div class="footer-col">
                @if ($footerConnect->isNotEmpty())
                    <h2 class="footer-heading">{{ $footerConnect->first()->tr('label') }}</h2>
                    @foreach ($footerConnect->slice(1) as $item)
                        <a href="{{ $link($item->url) }}">{{ $item->tr('label') }}</a>
                    @endforeach
                @endif
            </div>
        </div>

        <div class="footer-wordmark" aria-hidden="true">{{ setting('site_name', 'CODIB') }}</div>

        <div class="footer-bottom">
            <span>© {{ setting('site_name', 'CODIB') }}. {{ $locale === 'fa' ? 'تمامی حقوق محفوظ است.' : 'All Rights Reserved.' }}</span>
            <div class="footer-legal">
                <span>{{ setting('privacy_policy', 'Privacy Policy') }}</span>
                <span>{{ setting('terms_conditions', 'Terms & Conditions') }}</span>
                <span>{{ setting('cookie_policy', 'Cookie Policy') }}</span>
            </div>
        </div>
    </div>
</footer>
