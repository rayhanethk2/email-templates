@php
    use App\Http\Requests\ContactRequest;

    $services = config('services_data.services');
    $cities = config('cities.cities');
    $presetType = $presetType ?? 'rappel';
    $presetService = $presetService ?? null;
    $presetCity = $presetCity ?? null;
    $success = session('contact_success');
    $failure = session('contact_error');
@endphp

<div id="formulaire" class="scroll-mt-28">
    @if ($success)
        <div role="status" x-data x-init="$el.scrollIntoView({ block: 'center', behavior: 'smooth' })" class="rounded-2xl border border-emerald-200 bg-emerald-50 p-6 text-emerald-900">
            <div class="flex items-start gap-3">
                <span class="mt-0.5 inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white"><x-icon name="check" class="size-5" /></span>
                <div>
                    <p class="font-display text-lg font-extrabold">Merci {{ $success }}, votre demande est bien reçue.</p>
                    <p class="mt-1 text-[0.9375rem]">Nous vous rappelons dans les plus brefs délais pour faire le point sur votre situation et vous annoncer le prix avant toute intervention.</p>
                    <p class="mt-3 text-[0.9375rem]">Situation urgente ? Appelez-nous directement au
                        <a href="tel:{{ config('site.phone.tel') }}" class="font-bold underline">{{ config('site.phone.display') }}</a>.</p>
                </div>
            </div>
        </div>
    @else
        <form method="POST" action="{{ route('contact.send') }}" novalidate
              x-data="{ sending: false }" @submit="sending = true"
              @if ($errors->any() || $failure) x-init="$el.scrollIntoView({ block: 'center', behavior: 'smooth' })" @endif
              class="card space-y-5 p-5 sm:p-7">
            @csrf

            <div class="absolute -left-[9999px] h-0 w-0 overflow-hidden" aria-hidden="true">
                <label>Ne pas remplir ce champ
                    <input type="text" name="website" value="" tabindex="-1" autocomplete="off">
                </label>
            </div>

            @if ($failure)
                <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-900">
                    Nous n’avons pas pu enregistrer votre demande. Merci de réessayer ou d’appeler directement le
                    <a href="tel:{{ config('site.phone.tel') }}" class="font-bold underline">{{ config('site.phone.display') }}</a>.
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-900">
                    <p class="font-bold">Merci de corriger les champs signalés ci-dessous.</p>
                </div>
            @endif

            <fieldset>
                <legend class="text-sm font-bold text-navy">Votre demande</legend>
                <div class="mt-2 grid gap-2 sm:grid-cols-3">
                    @foreach (ContactRequest::TYPES as $value => $label)
                        <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-semibold has-[:checked]:border-navy has-[:checked]:bg-navy-50 has-[:checked]:text-navy">
                            <input type="radio" name="type" value="{{ $value }}" class="accent-[#0A2C55]" @checked(old('type', $presetType) === $value)>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
                @error('type') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </fieldset>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="f-name" class="text-sm font-bold text-navy">Nom *</label>
                    <input id="f-name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required class="field mt-1" @error('name') aria-invalid="true" @enderror>
                    @error('name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="f-phone" class="text-sm font-bold text-navy">Téléphone *</label>
                    <input id="f-phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" inputmode="tel" placeholder="+32 4.. .. .. .." required class="field mt-1" @error('phone') aria-invalid="true" @enderror>
                    @error('phone') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="f-email" class="text-sm font-bold text-navy">E-mail <span class="font-normal text-slate-500">(facultatif)</span></label>
                    <input id="f-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" class="field mt-1" @error('email') aria-invalid="true" @enderror>
                    @error('email') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="f-city" class="text-sm font-bold text-navy">Commune <span class="font-normal text-slate-500">(facultatif)</span></label>
                    <input id="f-city" name="city" type="text" list="liste-villes" value="{{ old('city', $presetCity) }}" autocomplete="address-level2" class="field mt-1">
                    <datalist id="liste-villes">
                        @foreach ($cities as $city)
                            <option value="{{ $city['name'] }}"></option>
                        @endforeach
                    </datalist>
                    @error('city') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="f-service" class="text-sm font-bold text-navy">Type d’intervention <span class="font-normal text-slate-500">(facultatif)</span></label>
                <select id="f-service" name="service" class="field mt-1">
                    <option value="">Je ne sais pas / autre</option>
                    @foreach ($services as $slug => $service)
                        <option value="{{ $slug }}" @selected(old('service', $presetService) === $slug)>{{ $service['name'] }}</option>
                    @endforeach
                </select>
                @error('service') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="f-message" class="text-sm font-bold text-navy">Décrivez votre problème <span class="font-normal text-slate-500">(facultatif)</span></label>
                <textarea id="f-message" name="message" rows="4" class="field mt-1" placeholder="Ex. : WC bouché depuis ce matin, de l’eau remonte dans la douche…">{{ old('message') }}</textarea>
                @error('message') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="flex items-start gap-3 text-sm text-slate-700">
                    <input type="checkbox" name="consent" value="1" class="mt-1 size-4 accent-[#0A2C55]" @checked(old('consent')) required>
                    <span>J’accepte d’être recontacté(e) par téléphone ou e-mail au sujet de ma demande. Mes données ne servent qu’à traiter celle-ci (<a href="{{ route('legal') }}#donnees" class="font-semibold underline">en savoir plus</a>).</span>
                </label>
                @error('consent') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <button type="submit" class="btn btn-quote w-full sm:w-auto" :disabled="sending" :class="sending && 'opacity-70'">
                    <span x-show="!sending" class="inline-flex items-center gap-2"><x-icon name="arrow-right" class="size-5" /> Envoyer ma demande</span>
                    <span x-show="sending" x-cloak>Envoi en cours…</span>
                </button>
                <p class="text-sm text-slate-600">ou appelez le <a href="tel:{{ config('site.phone.tel') }}" class="font-bold text-navy underline">{{ config('site.phone.display') }}</a></p>
            </div>
        </form>
    @endif
</div>
