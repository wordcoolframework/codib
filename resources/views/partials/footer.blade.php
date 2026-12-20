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
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a class="brand" href="{{ $link('#home') }}" aria-label="{{ setting('site_name', 'CODIB') }}">
                    <svg class="brand-mark" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                        <path d="M26.5 8.7A13 13 0 1 0 26.5 31.3" stroke="currentColor" stroke-width="4.5" stroke-linecap="round"/>
                        <circle cx="26.5" cy="8.7" r="3" fill="var(--gold)"/>
                        <circle cx="26.5" cy="31.3" r="3" fill="var(--gold)"/>
                    </svg>
                    <span class="brand-word">{{ setting('site_name', 'CODIB') }}</span>
                </a>
                <p>{{ setting('site_name', 'CODIB') }} — {{ setting('site_tagline', 'Digital Solutions for a Smarter Future') }}</p>
            </div>

            <div class="footer-col">
                @if ($footerServices->isNotEmpty())
                    <h4>{{ $footerServices->first()->tr('label') }}</h4>
                    @foreach ($footerServices->slice(1) as $item)
                        <a href="{{ $link($item->url) }}">{{ $item->tr('label') }}</a>
                    @endforeach
                @endif
            </div>

            <div class="footer-col">
                @if ($footerCompany->isNotEmpty())
                    <h4>{{ $footerCompany->first()->tr('label') }}</h4>
                    @foreach ($footerCompany->slice(1) as $item)
                        <a href="{{ $link($item->url) }}">{{ $item->tr('label') }}</a>
                    @endforeach
                @endif
            </div>

            <div class="footer-col">
                @if ($footerConnect->isNotEmpty())
                    <h4>{{ $footerConnect->first()->tr('label') }}</h4>
                    @foreach ($footerConnect->slice(1) as $item)
                        <a href="{{ $link($item->url) }}">{{ $item->tr('label') }}</a>
                    @endforeach
                @endif
            </div>
        </div>

        <div class="footer-bottom">
            <span>© {{ setting('site_name', 'CODIB') }}. {{ $locale === 'fa' ? 'تمامی حقوق محفوظ است.' : 'All Rights Reserved.' }}</span>
            <div class="footer-legal">
                <a href="#">{{ setting('privacy_policy', 'Privacy Policy') }}</a>
                <a href="#">{{ setting('terms_conditions', 'Terms & Conditions') }}</a>
                <a href="#">{{ setting('cookie_policy', 'Cookie Policy') }}</a>
            </div>
        </div>
    </div>
</footer>
