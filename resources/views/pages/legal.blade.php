@extends('layouts.app')

@section('content')
@php $legal = config('site.legal'); @endphp
@include('partials.page-hero', [
    'crumbs' => [['Accueil', route('home')], ['Mentions légales', null]],
    'title' => 'Mentions légales',
])

<section class="section bg-white">
    <div class="container-site max-w-3xl">
        <div class="prose-site">
            <h2 class="text-2xl font-extrabold">Éditeur du site</h2>
            <p>{{ $legal['company'] }} &mdash; {{ $legal['form'] }}<br>
                Siège social : {{ $legal['registered_office'] }}<br>
                N° d’entreprise (BCE) : {{ $legal['bce'] }} &middot; TVA : {{ $legal['vat'] }}<br>
                Téléphone : {{ config('site.phone.display') }} &middot; E-mail : {{ config('site.email') }}</p>

            <h2 class="mt-10 text-2xl font-extrabold">Hébergement</h2>
            <p>{{ $legal['host'] }}</p>

            <h2 id="donnees" class="mt-10 scroll-mt-28 text-2xl font-extrabold">Données personnelles</h2>
            <p>Les informations saisies dans le formulaire de contact (nom, téléphone, e-mail, commune, message) sont utilisées uniquement pour répondre à votre demande de rappel ou de devis. Elles sont transmises par e-mail à notre équipe, ne sont stockées dans aucune base de données du site et ne sont pas cédées à des tiers.</p>
            <p>Conformément au RGPD, vous pouvez demander l’accès, la rectification ou la suppression de vos données en écrivant à {{ config('site.email') }}.</p>

            <h2 class="mt-10 text-2xl font-extrabold">Cookies</h2>
            <p>Ce site n’utilise aucun cookie de suivi ni de publicité. Seul un cookie technique de session est employé pour le bon fonctionnement du formulaire (protection CSRF et message de confirmation).</p>
        </div>
    </div>
</section>
@endsection
