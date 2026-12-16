@php
    $nav = config('site.nav');
    $isActive = fn (string $route) => match ($route) {
        'services.index' => request()->routeIs('services.*'),
        'zones.index' => request()->routeIs('zones.*'),
        default => request()->routeIs($route),
    };
    $phone = config('site.phone');
@endphp
<header x-data="{ open: false }" @keydown.escape.window="open = false" class="sticky top-0 z-50 bg-navy text-white shadow-lg shadow-navy-900/20">
    <div class="container-site flex h-16 items-center justify-between gap-4 lg:h-[4.5rem]">
        <a href="{{ route('home') }}" class="shrink-0 rounded-lg" aria-label="{{ config('site.name') }} - Accueil">
            <x-logo :light="true" />
        </a>

        <nav class="hidden items-center gap-1 xl:flex" aria-label="Navigation principale">
            @foreach ($nav as $item)
                <a href="{{ route($item['route']) }}"
                   @if ($isActive($item['route'])) aria-current="page" @endif
                   class="rounded-lg px-3 py-2 text-[0.9375rem] font-semibold whitespace-nowrap transition hover:bg-white/10 {{ $isActive($item['route']) ? 'text-amber-brand' : 'text-white/90' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <a href="tel:{{ $phone['tel'] }}" class="btn btn-call hidden px-4 py-2.5 md:inline-flex" data-track="header-call">
                <x-icon name="phone" class="size-5" />
                <span class="leading-tight">
                    <span class="block text-[0.6875rem] font-extrabold tracking-wide uppercase">Appel 24h/24 - 7j/7</span>
                    <span class="block text-base">{{ $phone['display'] }}</span>
                </span>
            </a>

            <a href="tel:{{ $phone['tel'] }}" class="inline-flex size-11 items-center justify-center rounded-xl bg-amber-brand text-navy md:hidden" aria-label="Appeler le {{ $phone['display'] }}">
                <x-icon name="phone" class="size-5" />
            </a>

            <button type="button" class="inline-flex size-11 items-center justify-center rounded-xl border border-white/25 xl:hidden"
                    @click="open = !open" :aria-expanded="open.toString()" aria-controls="menu-mobile" aria-label="Menu">
                <x-icon name="menu" class="size-6" x-show="!open" />
                <x-icon name="close" class="size-6" x-show="open" x-cloak />
            </button>
        </div>
    </div>

    <nav id="menu-mobile" x-show="open" x-cloak x-transition.opacity.duration.150ms @click.outside="open = false"
         class="border-t border-white/10 bg-navy-800 xl:hidden" aria-label="Navigation mobile">
        <div class="container-site flex flex-col gap-1 py-3">
            @foreach ($nav as $item)
                <a href="{{ route($item['route']) }}" @click="open = false"
                   @if ($isActive($item['route'])) aria-current="page" @endif
                   class="rounded-lg px-3 py-3 text-base font-semibold {{ $isActive($item['route']) ? 'bg-white/10 text-amber-brand' : 'text-white' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <a href="tel:{{ $phone['tel'] }}" class="btn btn-call mt-2">
                <x-icon name="phone" class="size-5" /> Appeler le {{ $phone['display'] }}
            </a>
        </div>
    </nav>
</header>
