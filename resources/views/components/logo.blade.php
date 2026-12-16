@props(['light' => false])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <svg class="size-10 shrink-0" viewBox="0 0 40 40" fill="none" aria-hidden="true">
        <rect width="40" height="40" rx="10" fill="{{ $light ? '#F59E0B' : '#0A2C55' }}"/>
        <path d="M20 7.500c4.800 6 7.500 9.800 7.500 13.500a7.500 7.500 0 0 1-15 0c0-3.700 2.700-7.500 7.500-13.500Z" stroke="{{ $light ? '#0A2C55' : '#FFFFFF' }}" stroke-width="1.5" stroke-linejoin="round"/>
        <path d="m21 17-4 6h3.500l-1 5 4.500-6.500H20Z" fill="{{ $light ? '#0A2C55' : '#F59E0B' }}"/>
    </svg>
    <span class="font-display leading-none">
        <span class="block text-lg font-extrabold tracking-tight {{ $light ? 'text-white' : 'text-navy' }}">Débouchage</span>
        <span class="mt-0.5 block text-[0.8125rem] font-bold tracking-[0.08em] uppercase {{ $light ? 'text-amber-soft' : 'text-orange-dark' }}">en Flandre</span>
    </span>
</span>
