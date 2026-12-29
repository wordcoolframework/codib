@php($phones = contact_phones())
@if (count($phones))
<section class="contact-band" id="contact">
    <div class="container">
        <div class="contact-band-top">
            <p class="label">{{ text('contact.eyebrow') }}</p>
            <span class="contact-band-code">codib.ir / contact</span>
        </div>

        <div class="contact-band-grid">
            <div class="contact-band-copy reveal">
                <h2 class="contact-band-title">
                    <span>{{ text('contact.title1') }}</span>
                    <span class="contact-band-title-soft">{{ text('contact.title2') }}</span>
                </h2>
                <p class="contact-band-lead">{{ text('contact.lead') }}</p>

                <ul class="contact-points">
                    <li class="contact-points-label">{{ text('contact.points_label') }}</li>
                    @foreach (['contact.point1', 'contact.point2', 'contact.point3'] as $point)
                        <li class="contact-point">
                            <span class="contact-point-n">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span>{{ text($point) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="contact-band-list">
                @foreach ($phones as $phone)
                    <a class="contact-big reveal" style="--d:{{ number_format($loop->index * 0.07, 2) }}s" href="tel:{{ $phone['tel'] }}">
                        <span class="contact-big-n">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="contact-big-body">
                            <span class="contact-big-label">{{ $phone['label'] }}</span>
                            <span class="contact-big-num" dir="ltr">{{ $phone['display'] }}</span>
                        </span>
                        <span class="contact-big-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.68 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.32 1.85.55 2.81.68A2 2 0 0 1 22 16.92Z"/></svg>
                        </span>
                    </a>
                @endforeach

                <div class="contact-band-foot reveal" style="--d:.14s">
                    <span class="contact-band-foot-text">{{ text('contact.cta_or') }}</span>
                    <a class="link-arrow" href="{{ route('start-project') }}">
                        <span>{{ text('contact.cta_link') }}</span>
                        <svg class="arrow" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endif
