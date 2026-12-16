<section class="bg-navy text-white">
    <div class="container-site relative flex flex-col items-start gap-6 py-12 sm:py-14 lg:flex-row lg:items-center lg:justify-between">
        <div class="max-w-2xl">
            <x-badge-247 />
            <h2 class="mt-3 text-2xl font-extrabold text-white sm:text-3xl">{{ $title ?? 'Un blocage ? N’attendez pas que ça déborde.' }}</h2>
            <p class="mt-2 text-white/80">{{ $text ?? 'Appelez-nous : un conseiller vous répond à toute heure et le prix vous est annoncé avant les travaux.' }}</p>
        </div>
        <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
            <a href="tel:{{ config('site.phone.tel') }}" class="btn btn-call text-lg"><x-icon name="phone" class="size-6" /> {{ config('site.phone.display') }}</a>
            <a href="{{ route('contact') }}#formulaire" class="btn border border-white/30 text-white hover:bg-white/10">Demander un devis</a>
        </div>
    </div>
</section>
