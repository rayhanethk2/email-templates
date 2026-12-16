<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($services as $service)
        <a href="{{ route('services.show', $service['slug']) }}" class="card group flex flex-col p-6 transition hover:-translate-y-0.5 hover:border-navy-200">
            <span class="inline-flex size-14 items-center justify-center rounded-2xl bg-navy-50 text-navy transition group-hover:bg-navy group-hover:text-amber-brand">
                <x-icon :name="$service['icon']" class="size-8" />
            </span>
            <h3 class="mt-5 text-xl font-bold">{{ $service['name'] }}</h3>
            <p class="mt-2 flex-1 text-[0.9375rem] leading-relaxed text-slate-600">{{ $service['short'] }}</p>
            <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-bold text-navy">
                En savoir plus <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-1" />
            </span>
        </a>
    @endforeach
</div>
