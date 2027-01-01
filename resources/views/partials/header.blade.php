@php
    $locale = app()->getLocale();
    $headerItems = \App\Models\MenuItem::location('header')->get();
    $services = \App\Models\Service::active()->get();
    $solutions = \App\Models\Solution::active()->get();
    $startLabel = setting('cta_start_project', 'Start a Project');
    $isHome = request()->routeIs('home');
    $hasLocalContact = request()->routeIs('home', 'services', 'solutions', 'work', 'about');
    $link = function ($hash) use ($isHome, $hasLocalContact) {
        if ($hash === '#contact' && $hasLocalContact) {
            return '#contact';
        }

        return $isHome ? $hash : url('/') . $hash;
    };
    $pageLinks = [
        '#services' => route('services'),
        '#solutions' => route('solutions'),
        '#work' => route('work'),
        '#about' => route('about'),
    ];
@endphp

<!-- ================= HEADER ================= -->
<header class="site-header" id="header">
    <div class="container header-inner">
        <a class="brand" href="{{ $link('#home') }}" aria-label="{{ setting('site_name', 'CODIB') }}">
            <svg class="brand-mark" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                <path d="M23 7.5A11.5 11.5 0 1 0 23 24.5" stroke="currentColor" stroke-width="3.5" stroke-linecap="square"/>
                <rect x="23" y="3" width="5" height="5" fill="var(--accent)"/>
            </svg>
            <span class="brand-word">{{ setting('site_name', 'CODIB') }}</span>
        </a>

        <nav class="nav" aria-label="Primary">
            @foreach ($headerItems as $item)
                @if ($item->url === '#services')
                    <div class="has-dropdown">
                        <button class="nav-link" aria-expanded="false">
                            <span>{{ $item->tr('label') }}</span>
                            <svg class="chev" viewBox="0 0 10 10" fill="none" aria-hidden="true"><path d="M1 3l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <div class="dropdown">
                            <div class="dropdown-card">
                                @foreach ($services as $service)
                                    <a href="{{ route('services') }}#s{{ $loop->iteration }}">{{ $service->tr('title') }}</a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @elseif ($item->url === '#solutions')
                    <div class="has-dropdown">
                        <button class="nav-link" aria-expanded="false">
                            <span>{{ $item->tr('label') }}</span>
                            <svg class="chev" viewBox="0 0 10 10" fill="none" aria-hidden="true"><path d="M1 3l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <div class="dropdown">
                            <div class="dropdown-card">
                                @foreach ($solutions as $solution)
                                    <a href="{{ route('solutions') }}#{{ $solution->slug }}">{{ $solution->tr('title') }}</a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @else
                    <a class="nav-link" href="{{ $link($item->url) }}">{{ $item->tr('label') }}</a>
                @endif
            @endforeach
        </nav>

        <div class="header-actions">
            <div class="lang-switch" role="group" aria-label="Language">
                <button data-lang="en" class="{{ $locale === 'en' ? 'active' : '' }}">EN</button>
                <button data-lang="fa" class="{{ $locale === 'fa' ? 'active' : '' }}">FA</button>
            </div>
            <a class="btn btn-gold btn-sm header-cta" href="{{ route('start-project') }}">
                <span>{{ $startLabel }}</span>
            </a>
            <button class="menu-toggle" aria-label="Menu" aria-expanded="false"><span></span></button>
        </div>
    </div>
</header>

<!-- ================= MOBILE MENU ================= -->
<div class="mobile-menu" id="mobileMenu">
    <nav class="mobile-nav" aria-label="Mobile">
        @foreach ($headerItems as $item)
            @php
                $mobileUrl = $pageLinks[$item->url] ?? $link($item->url);
            @endphp
            <a href="{{ $mobileUrl }}">
                {{ $item->tr('label') }} <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
            </a>
        @endforeach
        <a href="{{ route('start-project') }}">
            {{ $startLabel }} <span>{{ str_pad($headerItems->count() + 1, 2, '0', STR_PAD_LEFT) }}</span>
        </a>
    </nav>
    <div class="mobile-menu-foot">
        <div class="lang-switch" role="group" aria-label="Language">
            <button data-lang="en" class="{{ $locale === 'en' ? 'active' : '' }}">EN</button>
            <button data-lang="fa" class="{{ $locale === 'fa' ? 'active' : '' }}">FA</button>
        </div>
        <a class="btn btn-gold btn-block" href="{{ route('start-project') }}">
            <span>{{ $startLabel }}</span>
        </a>
        @include('partials.contact-line', ['dark' => true])
    </div>
</div>
