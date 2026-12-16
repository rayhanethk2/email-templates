@php
    $flat = collect($citiesByProvince)->flatMap(fn ($p, $key) => collect($p['cities'])->map(fn ($c) => [
        'province' => $key,
        'label' => $c['name'].' '.$c['nl'].' '.$c['postal_code'],
    ]))->values();
@endphp

<div x-data="cityFilter(@js($flat))">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="-mx-4 flex gap-2 overflow-x-auto px-4 pb-1 sm:mx-0 sm:flex-wrap sm:px-0" role="tablist" aria-label="Filtrer par province">
            <button type="button" role="tab" :aria-selected="(province === 'all').toString()" @click="province = 'all'"
                    class="shrink-0 rounded-full border px-4 py-2 text-sm font-bold transition"
                    :class="province === 'all' ? 'border-navy bg-navy text-white' : 'border-slate-300 bg-white text-navy hover:border-navy'">
                Toute la Flandre
            </button>
            @foreach ($citiesByProvince as $key => $province)
                <button type="button" role="tab" :aria-selected="(province === '{{ $key }}').toString()" @click="province = '{{ $key }}'"
                        class="shrink-0 rounded-full border px-4 py-2 text-sm font-bold transition"
                        :class="province === '{{ $key }}' ? 'border-navy bg-navy text-white' : 'border-slate-300 bg-white text-navy hover:border-navy'">
                    {{ $province['name'] }}
                </button>
            @endforeach
        </div>

        <div class="relative w-full lg:max-w-xs">
            <label for="recherche-ville" class="sr-only">Rechercher une ville</label>
            <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3 size-5 -translate-y-1/2 text-slate-400" />
            <input id="recherche-ville" type="search" x-model="query" placeholder="Rechercher une ville…" class="field pl-10">
        </div>
    </div>

    <ul class="mt-8 grid grid-cols-2 gap-2.5 sm:gap-3 lg:grid-cols-3 xl:grid-cols-4" role="tabpanel">
        @foreach ($citiesByProvince as $key => $province)
            @foreach ($province['cities'] as $city)
                <li x-show="visible('{{ $key }}', @js($city['name'].' '.$city['nl'].' '.$city['postal_code']))">
                    <a href="{{ route('zones.show', $city['slug']) }}" class="group flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-3 transition sm:gap-3 sm:px-4 hover:border-navy hover:shadow-card">
                        <x-icon name="pin" class="size-5 shrink-0 text-orange-dark" />
                        <span class="min-w-0 flex-1">
                            <span class="block truncate font-display font-bold text-navy">{{ $city['name'] }}</span>
                            <span class="block truncate text-xs text-slate-500">{{ $province['name'] }}@if ($city['nl'] !== $city['name']) &middot; {{ $city['nl'] }}@endif</span>
                        </span>
                        <x-icon name="arrow-right" class="size-4 text-slate-400 transition group-hover:translate-x-1 group-hover:text-navy" />
                    </a>
                </li>
            @endforeach
        @endforeach
    </ul>

    <div x-show="count === 0" x-cloak class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
        <p class="font-display text-lg font-bold text-navy">Aucune ville ne correspond à votre recherche.</p>
        <p class="mt-2 text-slate-600">Nous intervenons très probablement chez vous : appelez le
            <a href="tel:{{ config('site.phone.tel') }}" class="font-bold text-navy underline">{{ config('site.phone.display') }}</a>.</p>
        <button type="button" @click="reset()" class="btn btn-outline mt-4 py-2">Afficher toutes les villes</button>
    </div>
</div>
