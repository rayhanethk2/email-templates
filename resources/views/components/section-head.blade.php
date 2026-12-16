@props(['eyebrow' => null, 'title', 'lead' => null, 'center' => false])

<div {{ $attributes->merge(['class' => 'max-w-3xl '.($center ? 'mx-auto text-center' : '')]) }}>
    @if ($eyebrow)
        <p class="eyebrow">{{ $eyebrow }}</p>
    @endif
    <h2 class="mt-2 text-3xl font-extrabold sm:text-4xl">{{ $title }}</h2>
    @if ($lead)
        <p class="mt-4 text-lg leading-relaxed text-slate-600">{{ $lead }}</p>
    @endif
</div>
