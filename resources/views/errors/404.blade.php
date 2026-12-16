@extends('layouts.app', ['seo' => ['title' => 'Page introuvable', 'robots' => 'noindex, follow'], 'schemas' => []])

@section('content')
<section class="hero-pattern">
    <div class="container-site py-20 text-center sm:py-28">
        <p class="eyebrow">Erreur 404</p>
        <h1 class="mt-3 text-4xl font-extrabold sm:text-5xl">Cette page est introuvable</h1>
        <p class="mx-auto mt-4 max-w-xl text-lg text-slate-600">Le lien est peut-être erroné ou la page a été déplacée. Si vous avez une urgence, appelez-nous directement.</p>
        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="tel:{{ config('site.phone.tel') }}" class="btn btn-call text-lg"><x-icon name="phone" class="size-6" /> {{ config('site.phone.display') }}</a>
            <a href="{{ route('home') }}" class="btn btn-outline">Retour à l’accueil</a>
        </div>
    </div>
</section>
@endsection
