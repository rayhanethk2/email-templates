@props(['name', 'class' => 'size-6'])

@php
    $icons = [
        'toilet' => '<path d="M6 3h8a1 1 0 0 1 1 1v4H5V4a1 1 0 0 1 1-1Z"/><path d="M12 5.5h1.5"/><path d="M3.5 11h17c0 4-2.2 6.5-5.5 6.5H9C5.7 17.5 3.5 15 3.5 11Z"/><path d="M9 17.5V21h6v-3.5"/>',
        'camera' => '<rect x="12.5" y="3" width="8.5" height="8.5" rx="2.2"/><circle cx="16.75" cy="7.25" r="2"/><path d="M13 10.5c-4.5 1.5-2.5 5-6 6.5-2 .8-3.2 1.700-4 4"/><circle cx="3" cy="21" r=".6"/>',
        'hydro' => '<path d="M2.5 12h6"/><path d="M8.5 9.5 13 11v2l-4.500 1.500Z"/><path d="M15.500 8.500 21 6.500"/><path d="M16 12h5.500"/><path d="m15.500 15.500 5.500 2"/>',
        'sewer' => '<ellipse cx="12" cy="6.500" rx="8" ry="3"/><path d="M4 6.500v11c0 1.700 3.600 3 8 3s8-1.300 8-3v-11"/><path d="M8 5.500l1 2M12 5.200v2.500M16 5.500l-1 2"/><path d="M4 13c2-1.500 4 1.500 6 0s4 1.500 6 0 3 .8 4 0"/>',
        'siren' => '<path d="M7 17v-5.500a5 5 0 0 1 10 0V17"/><path d="M4.500 17h15v3.500h-15Z"/><path d="M12 2.500V4M4.200 5.700l1.100 1.100M19.800 5.700l-1.100 1.100M2.500 11.500H4M20 11.500h1.500"/><path d="M10 11.500a2 2 0 0 1 2-2"/>',
        'truck' => '<rect x="2" y="7" width="12" height="8" rx="4"/><path d="M14 10h4l3 3v3h-2.500"/><path d="M2 15v1.500h1.700M7.300 16.500h5M16 16.500h-1"/><circle cx="5.500" cy="17.500" r="1.800"/><circle cx="17" cy="17.500" r="1.800"/><path d="M6 7V4.500h4"/>',
        'septic' => '<path d="M2 9h20"/><path d="M8 12.500V6M16 12.500V6"/><path d="M6.500 6h3M14.500 6h3"/><rect x="3.500" y="12.500" width="17" height="8" rx="3"/><path d="M7 16.500c1.500-1.200 3 1.200 5 0s3.500 1.200 5 0"/>',
        'whatsapp' => '<path d="M3.500 20.500 5 16A8.500 8.500 0 1 1 8 19Z"/><path d="M9 8.500c0 3.500 3 6.500 6.500 6.500l1-1.500-2-1-.8.800c-1-.4-2-1.400-2.400-2.400l.8-.8-1-2Z"/>',
        'phone' => '<path d="M5 3.500h3.500l1.800 4.500-2.200 1.400a11 11 0 0 0 5 5l1.400-2.200 4.500 1.800V17.500a2 2 0 0 1-2 2C9.500 19.500 4.500 14 4.500 5.500a2 2 0 0 1 .5-2Z"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close' => '<path d="M6 6l12 12M18 6 6 18"/>',
        'check' => '<path d="m5 12.500 4.500 4.500L19 7.500"/>',
        'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
        'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'pin' => '<path d="M12 21s7-6.200 7-11a7 7 0 1 0-14 0c0 4.800 7 11 7 11Z"/><circle cx="12" cy="10" r="2.500"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'shield' => '<path d="M12 3 20 6v6c0 4.500-3.200 8-8 9-4.800-1-8-4.500-8-9V6Z"/><path d="m8.500 12 2.500 2.500 5-5"/>',
        'quote' => '<path d="M7 3h7l5 5v13H7Z"/><path d="M14 3v5h5"/><path d="M10 13h6M10 17h4"/>',
        'bolt' => '<path d="M13 3 5 13.500h6L10 21l8-10.500h-6Z"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.500 6.500 8.500 6.500 8.500-6.500"/>',
        'search' => '<circle cx="11" cy="11" r="6"/><path d="m20 20-4.200-4.200"/>',
        'wrench' => '<path d="M14.500 6.500a4 4 0 0 0 5 5l-9 9a2.100 2.100 0 0 1-3-3l9-9a4 4 0 0 0-2-2Z"/>',
    ];
@endphp

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">{!! $icons[$name] ?? '' !!}</svg>
