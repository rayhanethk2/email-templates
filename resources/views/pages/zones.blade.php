@extends('layouts.app')

@section('content')
@include('partials.page-hero', [
    'crumbs' => [['Accueil', route('home')], ['Zones d’intervention', null]],
    'title' => 'Zones d’intervention : débouchage dans toute la Flandre',
    'lead' => 'Cinq provinces, plus de trente villes desservies 24h/24 et 7j/7. Sélectionnez votre province ou cherchez votre commune.',
    'show247' => true,
])

<section class="section bg-white">
    <div class="container-site">
        @include('partials.cities-filter')
        <p class="mt-8 rounded-2xl bg-mist p-5 text-slate-700">Votre commune n’apparaît pas ? Nous intervenons dans l’ensemble de la Flandre : appelez le
            <a href="tel:{{ config('site.phone.tel') }}" class="font-bold text-navy underline">{{ config('site.phone.display') }}</a> et nous confirmons notre venue immédiatement.</p>
    </div>
</section>

@include('partials.cta-banner')
@endsection
