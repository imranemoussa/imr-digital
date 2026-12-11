@props(['variant' => 'dark', 'layout' => 'inline'])
@php
    $ink = $variant === 'light' ? '#FFFFFF' : '#0F1729';
    $green = $variant === 'light' ? '#3DBE86' : '#2A9D6F';
    $slogan = $variant === 'light' ? '#B4BDCB' : '#4A4A4A';
@endphp
@if ($layout === 'stacked')
    <svg {{ $attributes->merge(['class' => 'brand-svg']) }} xmlns="http://www.w3.org/2000/svg" viewBox="24 30 352 280" role="img" aria-label="IMR Digital — Web · Mobile · Solutions">
        <g transform="translate(17 8) scale(3)">
            <g stroke="{{ $ink }}" stroke-width="7" stroke-linecap="round" stroke-linejoin="round" fill="none">
                <path d="M9 14 V50"/><path d="M23 50 V14 L39 35 L55 14 V50"/><path d="M69 50 V14 H83 a10 10 0 0 1 0 20 H69"/>
            </g>
            <path d="M82 34 L95 50 H106" stroke="{{ $green }}" stroke-width="7" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
            <circle cx="111" cy="50" r="5.5" fill="{{ $green }}"/>
        </g>
        <text x="209" y="246" text-anchor="middle" font-family="Poppins, sans-serif" font-weight="500" font-size="38" letter-spacing="18" fill="{{ $ink }}">DIGITAL</text>
        <text x="202" y="294" text-anchor="middle" font-family="Poppins, sans-serif" font-weight="500" font-size="15" letter-spacing="5" fill="{{ $slogan }}">WEB · MOBILE · SOLUTIONS</text>
    </svg>
@else
    <svg {{ $attributes->merge(['class' => 'brand-svg']) }} xmlns="http://www.w3.org/2000/svg" viewBox="28 34 640 145" role="img" aria-label="IMR Digital">
        <g transform="translate(17 8) scale(3)">
            <g stroke="{{ $ink }}" stroke-width="7" stroke-linecap="round" stroke-linejoin="round" fill="none">
                <path d="M9 14 V50"/><path d="M23 50 V14 L39 35 L55 14 V50"/><path d="M69 50 V14 H83 a10 10 0 0 1 0 20 H69"/>
            </g>
            <path d="M82 34 L95 50 H106" stroke="{{ $green }}" stroke-width="7" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
            <circle cx="111" cy="50" r="5.5" fill="{{ $green }}"/>
        </g>
        <text x="400" y="166" font-family="Poppins, sans-serif" font-weight="500" font-size="50" letter-spacing="9" fill="{{ $ink }}">DIGITAL</text>
    </svg>
@endif
