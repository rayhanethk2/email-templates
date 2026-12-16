@extends('layouts.app')

@section('content')
@include('partials.page-hero', [
    'crumbs' => [['Accueil', route('home')], ['Services', route('services.index')], [$service['name'], null]],
    'title' => $service['headline'],
    'lead' => $service['short'],
    'show247' => true,
    'cta' => true,
])

<section class="section bg-white">
    <div class="container-site grid gap-12 lg:grid-cols-[1.4fr_0.6fr]">
        <div>
            @if (! empty($service['image']))
                <div class="mb-8 aspect-[3/2] overflow-hidden rounded-2xl bg-navy-50 shadow-card sm:aspect-[16/9]">
                    <x-photo :name="$service['image']" :alt="$service['image_alt'] ?? $service['name']"
                        sizes="(min-width: 1024px) 800px, 100vw" :lazy="false" />
                </div>
            @endif
            <div class="flex items-start gap-4">
                <span class="inline-flex size-16 shrink-0 items-center justify-center rounded-2xl bg-navy text-amber-brand"><x-icon :name="$service['icon']" class="size-9" /></span>
                <p class="text-lg leading-relaxed text-slate-700">{{ $service['intro'] }}</p>
            </div>

            <h2 class="mt-12 text-2xl font-extrabold">Dans quels cas faire appel à nous ?</h2>
            <ul class="mt-5 grid gap-3 sm:grid-cols-2">
                @foreach ($service['when'] as $item)
                    <li class="flex gap-3 rounded-xl border border-slate-200 bg-mist p-4">
                        <x-icon name="check" class="mt-0.5 size-5 shrink-0 text-orange-dark" />
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>

            <h2 class="mt-12 text-2xl font-extrabold">Comment se déroule l’intervention ?</h2>
            <ol class="mt-5 space-y-4">
                @foreach ($service['process'] as $i => $step)
                    <li class="flex gap-4">
                        <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-navy font-display font-extrabold text-white">{{ $i + 1 }}</span>
                        <p class="pt-1 leading-relaxed">{{ $step }}</p>
                    </li>
                @endforeach
            </ol>

            <h2 class="mt-12 text-2xl font-extrabold">Questions sur ce service</h2>
            <div class="mt-5">
                @include('partials.faq-list', ['items' => $service['faq'], 'prefix' => 'svc-faq'])
            </div>
        </div>

        <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
            <div class="rounded-2xl bg-navy p-6 text-white">
                <p class="font-display text-xl font-extrabold text-white">Intervention 24h/24 - 7j/7</p>
                <p class="mt-2 text-sm text-white/80">Prix annoncé avant les travaux. Pas d’accord, pas d’intervention.</p>
                <a href="tel:{{ config('site.phone.tel') }}" class="btn btn-call mt-5 w-full"><x-icon name="phone" class="size-5" /> {{ config('site.phone.display') }}</a>
            </div>
            <div class="card p-6">
                <h2 class="text-lg font-bold">Nous intervenons près de chez vous</h2>
                <ul class="mt-3 space-y-2 text-sm">
                    @foreach ($topCities as $slug => $city)
                        <li><a href="{{ route('zones.show', $slug) }}" class="font-semibold text-navy hover:underline">{{ $service['name'] }} à {{ $city['name'] }}</a></li>
                    @endforeach
                </ul>
                <a href="{{ route('zones.index') }}" class="mt-4 inline-block text-sm font-bold text-orange-dark hover:underline">Voir toutes les villes &rarr;</a>
            </div>
        </aside>
    </div>
</section>

<section class="section bg-mist">
    <div class="container-site">
        <x-section-head title="Nos autres services" />
        <div class="mt-8">
            @include('partials.services-grid', ['services' => $others])
        </div>
    </div>
</section>

<section class="section bg-white">
    <div class="container-site grid gap-10 lg:grid-cols-[0.8fr_1.2fr]">
        <x-section-head eyebrow="Devis" title="Demandez votre devis ou un rappel" lead="Décrivez brièvement la situation : nous vous rappelons rapidement avec un prix clair avant toute intervention." />
        @include('partials.contact-form', ['presetType' => 'devis', 'presetService' => $service['slug']])
    </div>
</section>
@endsection
