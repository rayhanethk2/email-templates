{{-- Image WebP responsive : public/images/{name}-640.webp et {name}-1280.webp --}}
@props(['name', 'alt', 'sizes' => '100vw', 'lazy' => true])

@php
    $file = public_path("images/{$name}-1280.webp");
    [$w, $h] = is_file($file) ? getimagesize($file) : [1280, 853];
@endphp

<img src="{{ asset("images/{$name}-1280.webp") }}"
     srcset="{{ asset("images/{$name}-640.webp") }} 640w, {{ asset("images/{$name}-1280.webp") }} 1280w"
     sizes="{{ $sizes }}"
     width="{{ $w }}" height="{{ $h }}"
     alt="{{ $alt }}"
     @if ($lazy) loading="lazy" decoding="async" @endif
     {{ $attributes->merge(['class' => 'h-full w-full object-cover']) }}>
