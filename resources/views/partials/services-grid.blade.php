<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($services as $service)
        <a href="{{ route('services.show', $service['slug']) }}" class="card group flex flex-col overflow-hidden transition hover:-translate-y-0.5 hover:border-navy-200">
            @if (! empty($service['image']))
                <div class="relative aspect-[3/2] overflow-hidden bg-navy-50">
                    <x-photo :name="$service['image']" :alt="$service['image_alt'] ?? $service['name']"
                        sizes="(min-width: 1024px) 380px, (min-width: 640px) 45vw, 100vw"
                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                    <span class="absolute bottom-3 left-3 inline-flex size-11 items-center justify-center rounded-xl bg-navy text-amber-brand shadow-lg">
                        <x-icon :name="$service['icon']" class="size-6" />
                    </span>
                </div>
            @endif
            <div class="flex flex-1 flex-col p-6">
                @if (empty($service['image']))
                    <span class="mb-5 inline-flex size-14 items-center justify-center rounded-2xl bg-navy-50 text-navy transition group-hover:bg-navy group-hover:text-amber-brand">
                        <x-icon :name="$service['icon']" class="size-8" />
                    </span>
                @endif
                <h3 class="text-xl font-bold">{{ $service['name'] }}</h3>
                <p class="mt-2 flex-1 text-[0.9375rem] leading-relaxed text-slate-600">{{ $service['short'] }}</p>
                <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-bold text-navy">
                    En savoir plus <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-1" />
                </span>
            </div>
        </a>
    @endforeach
</div>
