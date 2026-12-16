{{-- $items : [['q' => ..., 'a' => ...]] ; $prefix : préfixe d'id unique --}}
@php $prefix = $prefix ?? 'faq'; @endphp
<div x-data="{ open: null }" class="divide-y divide-slate-200 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
    @foreach ($items as $i => $item)
        <div>
            <h3>
                <button type="button" id="{{ $prefix }}-btn-{{ $i }}"
                        class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-display text-base font-bold text-navy hover:bg-mist sm:px-6 sm:text-lg"
                        @click="open = open === {{ $i }} ? null : {{ $i }}"
                        :aria-expanded="(open === {{ $i }}).toString()" aria-controls="{{ $prefix }}-panel-{{ $i }}">
                    <span>{{ $item['q'] }}</span>
                    <x-icon name="chevron-down" class="size-5 shrink-0 transition-transform" ::class="open === {{ $i }} && 'rotate-180'" />
                </button>
            </h3>
            <div id="{{ $prefix }}-panel-{{ $i }}" role="region" aria-labelledby="{{ $prefix }}-btn-{{ $i }}"
                 x-show="open === {{ $i }}" x-collapse x-cloak>
                <p class="px-5 pb-5 leading-relaxed text-slate-700 sm:px-6">{{ $item['a'] }}</p>
            </div>
        </div>
    @endforeach
</div>
