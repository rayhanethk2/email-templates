@extends('layouts.app')

@section('content')
@include('partials.page-hero', [
    'crumbs' => [['Accueil', route('home')], ['Services', null]],
    'title' => 'Nos services de débouchage et de dépannage sanitaire',
    'lead' => 'Six prestations complémentaires pour diagnostiquer, déboucher et entretenir vos évacuations, chez les particuliers comme chez les professionnels.',
])

<section class="section bg-white">
    <div class="container-site">
        @include('partials.services-grid')
    </div>
</section>

@include('partials.cta-banner')
@endsection
