@extends('layouts.app')

@section('content')
@include('partials.page-hero', [
    'crumbs' => [['Accueil', route('home')], ['Zones d’intervention', route('zones.index')], [$city['name'], null]],
    'title' => 'Débouchage à '.$city['name'].' : urgence 24h/24 et 7j/7',
    'lead' => 'Dépannage sanitaire rapide à '.$city['name'].($city['nl'] !== $city['name'] ? ' ('.$city['nl'].')' : '').', '.$provinceName.'. WC, canalisations, égouts : le prix est annoncé avant les travaux.',
    'show247' => true,
    'cta' => true,
])

<section class="section bg-white">
    <div class="container-site grid gap-12 lg:grid-cols-[1.4fr_0.6fr]">
        <div>
            <h2 class="text-2xl font-extrabold sm:text-3xl">Votre dépanneur sanitaire à {{ $city['name'] }}</h2>
            <div class="prose-site">
                <p>{{ $city['note'] }}</p>
                <p>Que vous habitiez en centre-ville ({{ $city['postal_code'] }}) ou dans un quartier périphérique, vous bénéficiez du même engagement : une intervention rapide, un diagnostic honnête et un devis clair avant tout travaux. Notre service d’urgence est joignable 24h/24, y compris les week-ends et les jours fériés.</p>
            </div>

            <h2 class="mt-12 text-2xl font-extrabold">Nos services à {{ $city['name'] }}</h2>
            <ul class="mt-5 grid gap-4 sm:grid-cols-2">
                @foreach ($services as $service)
                    <li>
                        <a href="{{ route('services.show', $service['slug']) }}" class="card flex h-full items-start gap-4 p-4 transition hover:border-navy-200">
                            <span class="inline-flex size-12 shrink-0 items-center justify-center rounded-xl bg-navy-50 text-navy"><x-icon :name="$service['icon']" class="size-7" /></span>
                            <span>
                                <span class="block font-display font-bold text-navy">{{ $service['name'] }} à {{ $city['name'] }}</span>
                                <span class="mt-1 block text-sm text-slate-600">{{ $service['short'] }}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>

            <h2 class="mt-12 text-2xl font-extrabold">Questions fréquentes à {{ $city['name'] }}</h2>
            <div class="mt-5">
                @include('partials.faq-list', ['items' => $faq, 'prefix' => 'city-faq'])
            </div>
        </div>

        <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
            <div class="rounded-2xl bg-navy p-6 text-white">
                <p class="font-display text-xl font-extrabold text-white">Urgence à {{ $city['name'] }} ?</p>
                <p class="mt-2 text-sm text-white/80">Un conseiller répond à toute heure et organise le départ.</p>
                <a href="tel:{{ config('site.phone.tel') }}" class="btn btn-call mt-5 w-full"><x-icon name="phone" class="size-5" /> {{ config('site.phone.display') }}</a>
            </div>
            @if ($nearby)
                <div class="card p-6">
                    <h2 class="text-lg font-bold">Villes proches</h2>
                    <ul class="mt-3 space-y-2">
                        @foreach ($nearby as $n)
                            <li><a href="{{ route('zones.show', $n['slug']) }}" class="flex items-center gap-2 font-semibold text-navy hover:underline"><x-icon name="pin" class="size-4 text-orange-dark" /> Débouchage à {{ $n['name'] }}</a></li>
                        @endforeach
                    </ul>
                    <a href="{{ route('zones.index') }}" class="mt-4 inline-block text-sm font-bold text-orange-dark hover:underline">Toutes les zones &rarr;</a>
                </div>
            @endif
        </aside>
    </div>
</section>

<section class="section bg-mist">
    <div class="container-site grid gap-10 lg:grid-cols-[0.8fr_1.2fr]">
        <x-section-head eyebrow="Devis" :title="'Demandez un rappel à '.$city['name']" lead="Indiquez-nous votre situation : nous vous rappelons rapidement avec un prix clair avant toute intervention." />
        @include('partials.contact-form', ['presetCity' => $city['name']])
    </div>
</section>
@endsection
