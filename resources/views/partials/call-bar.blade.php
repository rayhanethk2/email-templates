<div class="fixed inset-x-0 bottom-0 z-40 border-t border-navy-700/20 bg-white/95 p-3 shadow-[0_-8px_24px_-12px_rgb(10_44_85/0.35)] backdrop-blur md:hidden">
    <a href="tel:{{ config('site.phone.tel') }}" class="btn btn-call w-full py-3.5 text-lg">
        <x-icon name="phone" class="size-6" />
        <span class="leading-tight">
            Appel d’urgence 24/7
            <span class="block text-sm font-semibold">{{ config('site.phone.display') }}</span>
        </span>
    </a>
</div>
