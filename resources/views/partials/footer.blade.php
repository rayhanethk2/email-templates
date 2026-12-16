@php
    $site = config('site');
    $services = config('services_data.services');
    $cities = config('cities.cities');
    $topCities = collect($cities)->only(['anvers', 'gand', 'bruges', 'ostende', 'courtrai', 'hasselt', 'louvain', 'malines']);
@endphp
<footer class="bg-navy text-white/80">
    <div class="container-site grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <x-logo :light="true" />
            <p class="mt-4 text-sm leading-relaxed">{{ $site['tagline'] }}. Devis clair avant travaux.</p>
            <a href="tel:{{ $site['phone']['tel'] }}" class="btn btn-call mt-5 w-full sm:w-auto">
                <x-icon name="phone" class="size-5" /> {{ $site['phone']['display'] }}
            </a>
        </div>

        <div>
            <h2 class="font-display text-base font-bold text-white">Services</h2>
            <ul class="mt-4 space-y-2 text-sm">
                @foreach ($services as $slug => $service)
                    <li><a href="{{ route('services.show', $slug) }}" class="hover:text-amber-brand">{{ $service['name'] }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <h2 class="font-display text-base font-bold text-white">Zones d’intervention</h2>
            <ul class="mt-4 space-y-2 text-sm">
                @foreach ($topCities as $slug => $city)
                    <li><a href="{{ route('zones.show', $slug) }}" class="hover:text-amber-brand">Débouchage {{ $city['name'] }}</a></li>
                @endforeach
                <li><a href="{{ route('zones.index') }}" class="font-semibold text-amber-soft hover:text-amber-brand">Toutes les villes &rarr;</a></li>
            </ul>
        </div>

        <div>
            <h2 class="font-display text-base font-bold text-white">Contact</h2>
            <ul class="mt-4 space-y-3 text-sm">
                <li class="flex gap-2"><x-icon name="clock" class="mt-0.5 size-5 shrink-0 text-amber-soft" /> {{ $site['hours']['label'] }} ({{ $site['hours']['detail'] }})</li>
                <li class="flex gap-2"><x-icon name="pin" class="mt-0.5 size-5 shrink-0 text-amber-soft" /> {{ $site['address']['label'] }}</li>
                <li class="flex gap-2"><x-icon name="whatsapp" class="mt-0.5 size-5 shrink-0 text-amber-soft" /> <a href="{{ $site['whatsapp']['url'] }}" target="_blank" rel="noopener" class="hover:text-amber-brand">WhatsApp : {{ $site['phone']['display'] }}</a></li>
                <li class="flex gap-2"><x-icon name="mail" class="mt-0.5 size-5 shrink-0 text-amber-soft" /> <a href="mailto:{{ $site['email'] }}" class="break-all hover:text-amber-brand">{{ $site['email'] }}</a></li>
                <li><a href="{{ route('contact') }}" class="font-semibold text-amber-soft hover:text-amber-brand">Demander un rappel &rarr;</a></li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="container-site flex flex-col gap-2 py-5 text-xs sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ $site['name'] }}. Tous droits réservés.</p>
            <ul class="flex gap-4">
                <li><a href="{{ route('faq') }}" class="hover:text-amber-brand">FAQ</a></li>
                <li><a href="{{ route('legal') }}" class="hover:text-amber-brand">Mentions légales</a></li>            </ul>
        </div>
    </div>
</footer>
