{{-- Decorative Vanta Birds layer. Styled by .vanta-stage in ui.css. --}}
@php
    $vs = (isset($vanta) && is_array($vanta)) ? $vanta : [];
    $vantaClass = (string) ($vs['class'] ?? '');
    $vantaBg = (string) ($vs['bg'] ?? '#0F1E38');
    $vantaColor1 = (string) ($vs['color1'] ?? '#C5A059');
    $vantaColor2 = (string) ($vs['color2'] ?? '#F3F5F8');
    $vantaOpacity = (string) ($vs['opacity'] ?? '.7');
    $vantaOpacityMobile = (string) ($vs['opacityMobile'] ?? '.4');
    $vantaQuantity = (string) ($vs['quantity'] ?? 2.5);
    $vantaWingSpan = (string) ($vs['wingSpan'] ?? 26);
    $vantaSpeed = (string) ($vs['speed'] ?? 3);
    $vantaBirdSize = (string) ($vs['birdSize'] ?? 1);
@endphp
<div class="vanta-stage {{ $vantaClass }}" aria-hidden="true"
    data-vanta="birds"
    data-bg="{{ $vantaBg }}"
    data-color1="{{ $vantaColor1 }}"
    data-color2="{{ $vantaColor2 }}"
    data-opacity="{{ $vantaOpacity }}"
    data-opacity-mobile="{{ $vantaOpacityMobile }}"
    data-quantity="{{ $vantaQuantity }}"
    data-wing-span="{{ $vantaWingSpan }}"
    data-speed="{{ $vantaSpeed }}"
    data-bird-size="{{ $vantaBirdSize }}"></div>
