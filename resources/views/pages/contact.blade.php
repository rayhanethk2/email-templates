@extends('layouts.app')

@section('content')
@php $phone = config('site.phone'); @endphp
@include('partials.page-hero', [
    'crumbs' => [['Accueil', route('home')], ['Contact', null]],
    'title' => 'Contact : appel d’urgence, devis ou rappel',
    'lead' => 'Pour une urgence, appelez directement. Pour un devis ou une question, laissez-nous vos coordonnées et nous vous rappelons rapidement.',
    'show247' => true,
])

<section class="section bg-white">
    <div class="container-site grid gap-10 lg:grid-cols-[0.8fr_1.2fr]">
        <div class="space-y-4">
            <a href="tel:{{ $phone['tel'] }}" class="flex items-center gap-4 rounded-2xl bg-navy p-5 text-white transition hover:bg-navy-800">
                <span class="inline-flex size-14 items-center justify-center rounded-xl bg-amber-brand text-navy"><x-icon name="phone" class="size-7" /></span>
                <span><span class="block text-xs font-bold tracking-wide text-amber-soft uppercase">Appel d’urgence 24/7</span><span class="font-display text-2xl font-extrabold">{{ $phone['display'] }}</span></span>
            </a>
            <a href="{{ config('site.whatsapp.url') }}" target="_blank" rel="noopener" class="flex items-center gap-4 rounded-2xl bg-[#25D366] p-5 text-navy transition hover:bg-[#1fb857]">
                <span class="inline-flex size-14 items-center justify-center rounded-xl bg-navy text-white"><x-icon name="whatsapp" class="size-7" /></span>
                <span><span class="block text-xs font-bold tracking-wide uppercase">Écrivez-nous sur WhatsApp</span><span class="font-display text-2xl font-extrabold">{{ $phone['display'] }}</span></span>
            </a>
            <div class="card space-y-4 p-6">
                <p class="flex items-start gap-3"><x-icon name="mail" class="mt-0.5 size-6 shrink-0 text-navy" /><a href="mailto:{{ config('site.email') }}" class="font-semibold break-all text-navy hover:underline">{{ config('site.email') }}</a></p>
                <p class="flex items-start gap-3"><x-icon name="clock" class="mt-0.5 size-6 shrink-0 text-navy" /><span>{{ config('site.hours.label') }}<br><span class="text-sm text-slate-600">{{ config('site.hours.detail') }}</span></span></p>
                <p class="flex items-start gap-3"><x-icon name="pin" class="mt-0.5 size-6 shrink-0 text-navy" /><span>{{ config('site.address.label') }}</span></p>
            </div>
            <p class="text-sm text-slate-600">Découvrez aussi <a href="{{ route('zones.index') }}" class="font-bold text-navy underline">nos zones d’intervention</a> et <a href="{{ route('faq') }}" class="font-bold text-navy underline">la FAQ</a>.</p>
        </div>
        @include('partials.contact-form')
    </div>
</section>
@endsection
