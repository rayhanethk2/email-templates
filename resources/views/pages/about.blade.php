@extends('layouts.app')

@section('content')
@include('partials.page-hero', [
    'crumbs' => [['Accueil', route('home')], ['À propos', null]],
    'title' => 'Votre partenaire débouchage en Flandre',
    'lead' => 'Nous intervenons jour et nuit pour rétablir vos évacuations, avec une règle simple : vous savez ce que vous payez avant que nous commencions.',
    'show247' => true,
])

{{-- Mission --}}
<section class="section bg-white">
    <div class="container-site grid gap-10 lg:grid-cols-[1fr_1fr] lg:items-start">
        <div>
            <x-section-head eyebrow="Qui sommes-nous" title="Un service de dépannage sanitaire, pensé pour l’urgence"
                lead="Un WC qui déborde ou une cave qui se remplit n’attendent pas les heures de bureau. C’est pour cela que nous avons organisé notre service autour de la disponibilité et de la clarté." />
        </div>
        <div class="space-y-4 leading-relaxed text-slate-600">
            <div class="mb-6 aspect-[3/2] overflow-hidden rounded-2xl bg-navy-50 shadow-card">
                <x-photo name="urgence-plombier-24h-domicile" alt="Plombier arrivant au domicile avec sa caisse à outils pour une intervention d’urgence"
                    sizes="(min-width: 1024px) 560px, 100vw" />
            </div>
            <p>{{ config('site.name') }} est un service de débouchage et de dépannage sanitaire qui couvre toute la Flandre, de la province d’Anvers au Limbourg, en passant par les deux Flandres et le Brabant flamand.</p>
            <p>Nous intervenons pour les particuliers comme pour les professionnels : maisons, appartements, commerces, restaurants et copropriétés. Notre objectif est de traiter la cause du blocage, et pas seulement le symptôme, afin d’éviter qu’il ne revienne.</p>
            <p>Un conseiller répond à votre appel à toute heure, organise le départ d’un technicien et vous annonce le tarif avant le début des travaux.</p>
        </div>
    </div>
</section>

{{-- Engagements --}}
<section class="section bg-mist">
    <div class="container-site">
        <x-section-head :center="true" eyebrow="Nos engagements" title="Ce que vous pouvez attendre de nous" />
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

{{-- Méthode --}}
<section class="section bg-white">
    <div class="container-site">
        <x-section-head :center="true" eyebrow="Notre façon de travailler" title="Simple, transparent, rapide" />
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

{{-- Services --}}
<section class="section bg-mist">
    <div class="container-site">
        <x-section-head :center="true" eyebrow="Nos services" title="Une réponse adaptée à chaque situation"
            lead="Du WC bouché à la vidange de fosse septique, nous disposons du matériel pour traiter chaque problème." />
        <div class="mt-12">
            @include('partials.services-grid')
        </div>
    </div>
</section>

@include('partials.cta-banner', ['title' => 'Besoin d’une intervention ?', 'text' => 'Appelez-nous à toute heure ou laissez-nous un message : nous vous répondons rapidement.'])
@endsection
