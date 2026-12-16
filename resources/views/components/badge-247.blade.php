<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full bg-amber-brand px-3 py-1 font-display text-xs font-extrabold tracking-wide text-navy uppercase']) }}>
    <x-icon name="clock" class="size-3.5" />
    {{ config('site.hours.label') }}
</span>
