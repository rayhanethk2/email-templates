{{-- Bouton WhatsApp flottant : au-dessus de la barre d'appel sur mobile, en bas à droite sur ordinateur. --}}
<a href="{{ config('site.whatsapp.url') }}" target="_blank" rel="noopener" data-track="whatsapp-float"
   class="group fixed right-4 bottom-24 z-40 inline-flex items-center gap-2 rounded-full bg-[#25D366] p-3.5 text-navy shadow-xl shadow-navy-900/30 transition hover:bg-[#1fb857] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-navy md:right-6 md:bottom-6 md:px-5 md:py-3"
   aria-label="Nous écrire sur WhatsApp">
    <x-icon name="whatsapp" class="size-8 shrink-0 md:size-7" />
    <span class="hidden text-base font-bold md:inline">WhatsApp</span>
</a>
