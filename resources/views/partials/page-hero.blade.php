{{-- $crumbs : [[libellé, url|null]] ; $title ; $lead ; $show247, $cta (optionnels) --}}
<section class="hero-pattern border-b border-slate-200/70">
    <div class="container-site py-10 sm:py-14">
        <nav aria-label="Fil d’Ariane" class="text-sm text-slate-600">
            <ol class="flex flex-wrap items-center gap-1.5">
                @foreach ($crumbs as [$label, $url])
                    <li class="flex items-center gap-1.5">
                        @if ($url) <a href="{{ $url }}" class="font-semibold text-navy hover:underline">{{ $label }}</a>
                        @else <span aria-current="page">{{ $label }}</span> @endif
                        @unless ($loop->last) <span aria-hidden="true">/</span> @endunless
                    </li>
                @endforeach
            </ol>
        </nav>
        @if (! empty($show247)) <div class="mt-5"><x-badge-247 /></div> @endif
        <h1 class="mt-4 max-w-4xl text-3xl leading-tight font-extrabold sm:text-4xl lg:text-5xl">{{ $title }}</h1>
        @if (! empty($lead)) <p class="mt-4 max-w-3xl text-lg leading-relaxed text-slate-600">{{ $lead }}</p> @endif
        @if (! empty($cta))
            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <a href="tel:{{ config('site.phone.tel') }}" class="btn btn-call text-lg"><x-icon name="phone" class="size-6" /> {{ config('site.phone.display') }}</a>
                <a href="#formulaire" class="btn btn-quote">Demander un devis</a>
            </div>
        @endif
    </div>
</section>
