<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMail;
use App\Support\Schema;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SiteController extends Controller
{
    public function home(): View
    {
        $faq = collect(config('services_data.faq'))
            ->flatMap(fn (array $group) => $group['items'])
            ->take(config('site.faq_home_limit'))
            ->values()
            ->all();

        return view('pages.home', [
            'seo' => [
                'title' => 'Débouchage en Flandre : urgence 24h/24 et 7j/7, devis clair',
                'description' => config('site.description'),
                'canonical' => route('home'),
            ],
            'services' => $this->services(),
            'citiesByProvince' => $this->citiesByProvince(),
            'faq' => $faq,
            'schemas' => [Schema::localBusiness(), Schema::faq($faq)],
        ]);
    }

    public function servicesIndex(): View
    {
        return view('pages.services', [
            'seo' => [
                'title' => 'Nos services de débouchage et dépannage sanitaire',
                'description' => 'WC, canalisations, égouts, inspection caméra, hydrocurage haute pression et camion pompe : tous nos services de débouchage en Flandre, 24h/24 et 7j/7.',
                'canonical' => route('services.index'),
            ],
            'services' => $this->services(),
            'schemas' => [Schema::breadcrumbs([
                ['Accueil', route('home')],
                ['Services', route('services.index')],
            ])],
        ]);
    }

    public function service(string $slug): View
    {
        $service = $this->services()[$slug] ?? abort(404);
        $url = route('services.show', $slug);

        $others = collect($this->services())->except($slug)->all();

        return view('pages.service', [
            'seo' => [
                'title' => $service['name'].' en Flandre : intervention 24h/24',
                'description' => $service['meta_description'],
                'canonical' => $url,
            ],
            'service' => $service,
            'others' => $others,
            'topCities' => collect($this->cities())->only(['anvers', 'gand', 'bruges', 'hasselt', 'louvain', 'courtrai'])->all(),
            'schemas' => array_filter([
                Schema::localBusiness(null, $url),
                Schema::service($service, $url),
                Schema::faq($service['faq']),
                Schema::breadcrumbs([
                    ['Accueil', route('home')],
                    ['Services', route('services.index')],
                    [$service['name'], $url],
                ]),
            ]),
        ]);
    }

    public function zones(): View
    {
        return view('pages.zones', [
            'seo' => [
                'title' => 'Zones d’intervention : débouchage dans toute la Flandre',
                'description' => 'Retrouvez les villes de Flandre où nous intervenons 24h/24 et 7j/7 : Anvers, Gand, Bruges, Hasselt, Louvain et plus de trente villes.',
                'canonical' => route('zones.index'),
            ],
            'citiesByProvince' => $this->citiesByProvince(),
            'schemas' => [Schema::localBusiness(), Schema::breadcrumbs([
                ['Accueil', route('home')],
                ['Zones d’intervention', route('zones.index')],
            ])],
        ]);
    }

    public function zone(string $slug): View
    {
        $city = $this->cities()[$slug] ?? abort(404);
        $url = route('zones.show', $slug);
        $provinceName = config("site.provinces.{$city['province']}");
        $cities = $this->cities();

        $nearby = collect($city['nearby'])
            ->map(fn (string $s) => isset($cities[$s]) ? ['slug' => $s] + $cities[$s] : null)
            ->filter()
            ->values()
            ->all();

        $faq = [
            ['q' => "Intervenez-vous à {$city['name']} la nuit et le week-end ?", 'a' => "Oui. Nous intervenons à {$city['name']} ({$city['nl']}) 24h/24 et 7j/7, jours fériés compris. Appelez le ".config('site.phone.display').' : nous organisons le départ immédiatement.'],
            ['q' => "Le prix est-il annoncé avant l’intervention à {$city['name']} ?", 'a' => 'Toujours. Après un diagnostic sur place, vous recevez un devis clair et les travaux ne commencent qu’avec votre accord.'],
        ];

        return view('pages.zone', [
            'seo' => [
                'title' => "Débouchage à {$city['name']} ({$city['nl']}) : urgence 24h/24",
                'description' => "Débouchage à {$city['name']} ({$city['postal_code']}) : WC, canalisations, égouts, caméra, hydrocurage. Intervention rapide 24h/24 et 7j/7, devis clair avant travaux.",
                'canonical' => $url,
            ],
            'city' => ['slug' => $slug] + $city,
            'provinceName' => $provinceName,
            'nearby' => $nearby,
            'services' => $this->services(),
            'faq' => $faq,
            'schemas' => [
                Schema::localBusiness($city, $url),
                Schema::faq($faq),
                Schema::breadcrumbs([
                    ['Accueil', route('home')],
                    ['Zones d’intervention', route('zones.index')],
                    [$city['name'], $url],
                ]),
            ],
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'seo' => [
                'title' => 'À propos : votre partenaire débouchage en Flandre',
                'description' => 'Découvrez Débouchage en Flandre : notre mission, nos engagements et notre façon de travailler pour un dépannage sanitaire rapide, 24h/24 et 7j/7, avec devis clair avant travaux.',
                'canonical' => route('about'),
            ],
            'services' => $this->services(),
            'schemas' => [Schema::localBusiness(), Schema::breadcrumbs([
                ['Accueil', route('home')],
                ['À propos', route('about')],
            ])],
        ]);
    }

    public function faq(): View
    {
        $groups = config('services_data.faq');
        $all = collect($groups)->flatMap(fn (array $g) => $g['items'])->all();

        return view('pages.faq', [
            'seo' => [
                'title' => 'FAQ : vos questions sur le débouchage et nos tarifs',
                'description' => 'Délais, devis, zones couvertes, méthodes : toutes les réponses aux questions fréquentes sur nos interventions de débouchage en Flandre.',
                'canonical' => route('faq'),
            ],
            'groups' => $groups,
            'schemas' => [Schema::faq($all), Schema::breadcrumbs([
                ['Accueil', route('home')],
                ['FAQ', route('faq')],
            ])],
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', [
            'seo' => [
                'title' => 'Contact et demande de rappel : débouchage en Flandre',
                'description' => 'Appelez-nous 24h/24 et 7j/7 ou laissez vos coordonnées : nous vous rappelons rapidement avec un devis clair avant travaux.',
                'canonical' => route('contact'),
            ],
            'schemas' => [Schema::localBusiness(), Schema::breadcrumbs([
                ['Accueil', route('home')],
                ['Contact', route('contact')],
            ])],
        ]);
    }

    public function sendContact(ContactRequest $request): RedirectResponse
    {
        $name = trim(preg_replace('/\s+/', ' ', $request->validated('name')));

        // Honnêtement « envoyé » pour un robot : il ne doit pas savoir qu'il a été repéré.
        if (! $request->isSpam()) {
            $data = collect($request->safe()->except(['website', 'consent']))
                ->put('name', $name)
                ->all();

            $serviceName = filled($data['service'] ?? null)
                ? config("services_data.services.{$data['service']}.name")
                : null;

            try {
                Mail::to(config('site.contact.mail_to'))->send(new ContactMail($data, $serviceName));
            } catch (Throwable $e) {
                report($e);

                return back()
                    ->withInput($request->except('website'))
                    ->with('contact_error', true)
                    ->withFragment('formulaire');
            }
        }

        return back()
            ->with('contact_success', $name)
            ->withFragment('formulaire');
    }

    public function legal(): View
    {
        return view('pages.legal', [
            'seo' => [
                'title' => 'Mentions légales',
                'description' => 'Mentions légales du site Débouchage en Flandre.',
                'canonical' => route('legal'),
                'robots' => 'noindex, follow',
            ],
            'schemas' => [],
        ]);
    }

    public function sitemap(): Response
    {
        $urls = collect([route('home'), route('services.index'), route('zones.index'), route('about'), route('faq'), route('contact')])
            ->merge(collect($this->services())->keys()->map(fn ($s) => route('services.show', $s)))
            ->merge(collect($this->cities())->keys()->map(fn ($s) => route('zones.show', $s)));

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $content = "User-agent: *\nAllow: /\n\nSitemap: ".route('sitemap')."\n";

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function services(): array
    {
        return collect(config('services_data.services'))
            ->map(fn (array $service, string $slug) => ['slug' => $slug] + $service)
            ->all();
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function cities(): array
    {
        return config('cities.cities');
    }

    /**
     * @return array<string, array{name: string, cities: array<int, array<string, mixed>>}>
     */
    private function citiesByProvince(): array
    {
        $grouped = [];

        foreach (config('site.provinces') as $key => $label) {
            $grouped[$key] = ['name' => $label, 'cities' => []];
        }

        foreach ($this->cities() as $slug => $city) {
            $grouped[$city['province']]['cities'][] = ['slug' => $slug] + $city;
        }

        return $grouped;
    }
}
