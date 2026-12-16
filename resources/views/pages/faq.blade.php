@extends('layouts.app')

@section('content')
@include('partials.page-hero', [
    'crumbs' => [['Accueil', route('home')], ['FAQ', null]],
    'title' => 'Questions fréquentes sur le débouchage',
    'lead' => 'Délais, devis, méthodes, zones couvertes : retrouvez les réponses aux questions que l’on nous pose le plus souvent.',
])

<section class="section bg-white">
    <div class="container-site max-w-4xl space-y-12">
        @foreach ($groups as $g => $group)
            <div>
                <h2 class="mb-4 text-2xl font-extrabold">{{ $group['category'] }}</h2>
                @include('partials.faq-list', ['items' => $group['items'], 'prefix' => 'faq-'.$g])
            </div>
        @endforeach
    </div>
</section>

@include('partials.cta-banner', ['title' => 'Une autre question ?', 'text' => 'Appelez-nous à toute heure ou laissez-nous un message : nous vous répondons rapidement.'])
@endsection
