@extends('layouts.app')

@section('content')
@php
    $hero = config('site.hero');
    $phone = config('site.phone');
    $title = e($hero['title']);
    $h1 = str_replace(e($hero['highlight']), '<span class="relative text-navy sm:whitespace-nowrap before:absolute before:inset-x-0 before:bottom-0.5 before:-z-0 before:h-3 before:bg-amber-brand/50 sm:before:h-4"><span class="relative">'.e($hero['highlight']).'</span></span>', $title);
    $cityCount = collect($citiesByProvince)->sum(fn ($p) => count($p['cities']));
@endphp

{{-- Hero --}}
<section class="hero-pattern">
    <div class="container-site grid gap-10 py-12 sm:py-16 lg:grid-cols-[1.25fr_0.75fr] lg:items-center lg:gap-14 lg:py-20">
        <div>
            <x-badge-247 class="text-sm" />
            <h1 class="mt-4 text-4xl leading-[1.1] font-extrabold sm:text-5xl lg:text-[3.35rem]">{!! $h1 !!}</h1>
            <p class="mt-5 max-w-2xl text-lg leading-relaxed text-slate-600">{{ $hero['subtitle'] }}</p>

            <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                <a href="tel:{{ $phone['tel'] }}" class="btn btn-call px-6 py-4 text-lg">
                    <x-icon name="phone" class="size-6" /> Appeler le {{ $phone['display'] }}
                </a>
                <a href="#contact" class="btn btn-quote px-6 py-4 text-lg">Demander un devis</a>
            </div>

            <ul class="mt-10 grid gap-4 sm:grid-cols-3">
                @foreach (config('site.hero_advantages') as $adv)
                    <li class="flex gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-card sm:block">
                        <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-xl bg-navy text-amber-brand">
                            <x-icon :name="$adv['icon']" class="size-6" />
                        </span>
                        <div class="sm:mt-3">
                            <p class="font-display text-[0.9375rem] leading-snug font-extrabold text-navy">{{ $adv['title'] }}</p>
                            <p class="mt-1 text-sm leading-snug text-slate-600">{{ $adv['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        <aside class="relative overflow-hidden rounded-3xl bg-navy p-7 text-white shadow-2xl shadow-navy-900/30 sm:p-8" aria-label="Appel d’urgence">
            <div class="ripples pointer-events-none absolute -top-24 -right-24 size-80 opacity-80"></div>
            <div class="relative">
                <span class="inline-flex size-14 items-center justify-center rounded-2xl bg-amber-brand text-navy"><x-icon name="siren" class="size-8" /></span>
                <p class="mt-5 font-display text-2xl leading-tight font-extrabold text-white">Besoin d’un technicien maintenant ?</p>
                <p class="mt-2 text-white/80">Un conseiller vous répond à toute heure, même la nuit, le week-end et les jours fériés.</p>
                <a href="tel:{{ $phone['tel'] }}" class="mt-6 block rounded-2xl bg-amber-brand px-5 py-4 text-center text-navy transition hover:bg-amber-400">
                    <span class="block text-xs font-extrabold tracking-wide uppercase">Appel d’urgence 24/7</span>
                    <span class="mt-0.5 block font-display text-2xl font-extrabold sm:text-3xl">{{ $phone['display'] }}</span>
                </a>
                <div class="mt-6 border-t border-white/15 pt-5">
                    <p class="flex items-center gap-2 text-sm font-bold text-amber-soft"><x-icon name="pin" class="size-5" /> {{ $cityCount }} villes dans 5 provinces</p>
                    <ul class="mt-3 flex flex-wrap gap-2">
                        @foreach ($citiesByProvince as $province)
                            <li class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold">{{ $province['name'] }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </aside>
    </div>
</section>

{{-- Services --}}
<section id="services" class="section bg-white">
    <div class="container-site">
        <x-section-head :center="true" eyebrow="Nos services" title="Une réponse adaptée à chaque blocage"
            lead="Du simple WC bouché à l’égout saturé, nous disposons du matériel et de l’expérience pour traiter la cause, pas seulement le symptôme." />
        <div class="mt-12">
            @include('partials.services-grid')
        </div>
    </div>
</section>

{{-- Process --}}
<section class="section bg-mist">
    <div class="container-site">
        <x-section-head :center="true" eyebrow="Comment ça marche" title="Simple, transparent, rapide" />
        <ol class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach (config('site.steps') as $i => $step)
                <li class="card relative p-6">
                    <span class="absolute top-5 right-5 font-display text-5xl font-extrabold text-navy-100">{{ $i + 1 }}</span>
                    <span class="inline-flex size-12 items-center justify-center rounded-xl bg-navy text-amber-brand"><x-icon :name="$step['icon']" class="size-6" /></span>
                    <h3 class="mt-4 text-xl font-bold">{{ $step['title'] }}</h3>
                    <p class="mt-2 leading-relaxed text-slate-600">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- Zones --}}
<section id="zones" class="section bg-white">
    <div class="container-site">
        <x-section-head eyebrow="Zones d’intervention" title="Nous intervenons partout en Flandre"
            lead="Anvers, Flandre orientale et occidentale, Limbourg, Brabant flamand : choisissez votre province ou recherchez votre ville." />
        <div class="mt-10">
            @include('partials.cities-filter')
        </div>
        <p class="mt-6 text-sm text-slate-600">Votre commune n’est pas listée ? Appelez-nous : nous confirmons immédiatement notre intervention.</p>
    </div>
</section>

{{-- Pourquoi nous --}}
<section class="section bg-mist">
    <div class="container-site">
        <x-section-head :center="true" eyebrow="Pourquoi nous choisir" title="La confiance se mérite, surtout en urgence" />
        <div class="mt-12 grid gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (config('site.advantages') as $adv)
                <div class="flex gap-4">
                    <span class="inline-flex size-12 shrink-0 items-center justify-center rounded-xl bg-white text-navy shadow-card"><x-icon :name="$adv['icon']" class="size-6" /></span>
                    <div>
                        <h3 class="text-lg font-bold">{{ $adv['title'] }}</h3>
                        <p class="mt-1 leading-relaxed text-slate-600">{{ $adv['text'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- FAQ --}}
<section id="faq" class="section bg-white">
    <div class="container-site grid gap-10 lg:grid-cols-[0.8fr_1.2fr]">
        <div>
            <x-section-head eyebrow="FAQ" title="Questions fréquentes" lead="Délais, prix, méthodes : l’essentiel avant de nous appeler." />
            <a href="{{ route('faq') }}" class="btn btn-outline mt-6">Toutes les questions <x-icon name="arrow-right" class="size-5" /></a>
        </div>
        @include('partials.faq-list', ['items' => $faq, 'prefix' => 'home-faq'])
    </div>
</section>

{{-- Contact --}}
<section id="contact" class="section bg-mist">
    <div class="container-site grid gap-10 lg:grid-cols-[0.8fr_1.2fr]">
        <div>
            <x-section-head eyebrow="Contact" title="Un devis ou un rappel rapide ?" lead="Laissez-nous vos coordonnées : nous vous rappelons rapidement. En cas d’urgence, le téléphone reste le plus rapide." />
            <ul class="mt-8 space-y-4">
                <li>
                    <a href="tel:{{ $phone['tel'] }}" class="flex items-center gap-4 rounded-2xl bg-navy p-4 text-white transition hover:bg-navy-800">
                        <span class="inline-flex size-12 items-center justify-center rounded-xl bg-amber-brand text-navy"><x-icon name="phone" class="size-6" /></span>
                        <span><span class="block text-xs font-bold tracking-wide text-amber-soft uppercase">Appel d’urgence 24/7</span><span class="font-display text-xl font-extrabold">{{ $phone['display'] }}</span></span>
                    </a>
                </li>
                <li>
                    <a href="{{ config('site.whatsapp.url') }}" target="_blank" rel="noopener" class="flex items-center gap-4 rounded-2xl bg-[#25D366] p-4 text-navy transition hover:bg-[#1fb857]">
                        <span class="inline-flex size-12 items-center justify-center rounded-xl bg-navy text-white"><x-icon name="whatsapp" class="size-6" /></span>
                        <span><span class="block text-xs font-bold tracking-wide uppercase">Écrivez-nous sur WhatsApp</span><span class="font-display text-xl font-extrabold">{{ $phone['display'] }}</span></span>
                    </a>
                </li>
                <li class="flex items-center gap-4 px-1"><x-icon name="mail" class="size-6 text-navy" /><a href="mailto:{{ config('site.email') }}" class="font-semibold text-navy hover:underline">{{ config('site.email') }}</a></li>
                <li class="flex items-center gap-4 px-1"><x-icon name="clock" class="size-6 text-navy" /><span>{{ config('site.hours.label') }} &middot; {{ config('site.hours.detail') }}</span></li>
                <li class="flex items-center gap-4 px-1"><x-icon name="pin" class="size-6 text-navy" /><span>{{ config('site.address.label') }}</span></li>
            </ul>
        </div>
        @include('partials.contact-form')
    </div>
</section>
@endsection
