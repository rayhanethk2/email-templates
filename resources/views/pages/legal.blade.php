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
            <p class="text-sm text-slate-600">Dernière mise à jour : {{ $legal['updated'] }}</p>

            <h2 class="mt-6 text-2xl font-extrabold">Éditeur du site</h2>
            <ul>
                <li>Nom commercial : {{ config('site.name') }}</li>
                <li>Société : {{ $legal['company'] }} &mdash; {{ $legal['form'] }}</li>
                <li>N° d’entreprise (BCE) : {{ $legal['bce'] }}</li>
                <li>N° de TVA : {{ $legal['vat'] }}</li>
                <li>Siège social : {{ $legal['registered_office'] }}</li>
                <li>Téléphone et WhatsApp : {{ config('site.phone.display') }}</li>
                <li>E-mail : <a href="mailto:{{ config('site.email') }}">{{ config('site.email') }}</a></li>
            </ul>

            <h2 class="mt-10 text-2xl font-extrabold">Hébergement</h2>
            <p>{{ $legal['host'] }}</p>

            <h2 class="mt-10 text-2xl font-extrabold">Propriété intellectuelle</h2>
            <p>Les textes, images, le logo et la mise en forme de ce site sont la propriété de {{ $legal['company'] }} ou utilisés avec autorisation. Aucun élément ne peut être copié ou réutilisé sans autorisation écrite préalable.</p>

            <h2 class="mt-10 text-2xl font-extrabold">Responsabilité</h2>
            <p>Nous apportons le plus grand soin au contenu de ce site, mais ne pouvons garantir son exhaustivité ni son exactitude. Les informations présentées (services, zones d’intervention, délais) sont données à titre indicatif ; le tarif et les conditions d’intervention sont confirmés par devis avant le début des travaux.</p>

            <h2 class="mt-10 text-2xl font-extrabold">Droit applicable</h2>
            <p>Le droit belge s’applique à ce site.</p>

            <h2 id="donnees" class="mt-10 scroll-mt-28 text-2xl font-extrabold">Données personnelles</h2>
            <p>Les informations saisies dans le formulaire de contact (nom, téléphone, e-mail, commune, message) sont utilisées uniquement pour répondre à votre demande de rappel ou de devis. Elles sont transmises par e-mail à notre équipe, ne sont stockées dans aucune base de données du site et ne sont pas cédées à des tiers.</p>
            <p>Conformément au RGPD, vous pouvez demander l’accès, la rectification ou la suppression de vos données en écrivant à {{ config('site.email') }}.</p>

            <h2 class="mt-10 text-2xl font-extrabold">Cookies</h2>
            <p>Ce site n’utilise aucun cookie de suivi ni de publicité. Seul un cookie technique de session est employé pour le bon fonctionnement du formulaire (protection CSRF et message de confirmation).</p>
        </div>
    </div>
</section>
@endsection
