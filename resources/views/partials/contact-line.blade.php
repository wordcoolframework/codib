@php($phones = $phones ?? contact_phones())
@if (count($phones))
    <div class="contact-line {{ ! empty($dark) ? 'contact-line--dark' : '' }} {{ $class ?? '' }}">
        <span class="contact-line-label">{{ is_fa() ? ($lineLabel ?? 'تماس مستقیم') : ($lineLabel ?? 'Direct line') }}</span>
        <div class="contact-line-list">
            @foreach ($phones as $phone)
                <a class="contact-phone" href="tel:{{ $phone['tel'] }}">
                    <span class="contact-phone-label">{{ $phone['label'] }}</span>
                    <span class="contact-phone-num" dir="ltr">{{ $phone['display'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
@endif
