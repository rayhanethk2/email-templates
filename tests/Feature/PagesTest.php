<?php

namespace Tests\Feature;

use Tests\TestCase;

class PagesTest extends TestCase
{
    public function test_static_pages_are_reachable(): void
    {
        foreach (['/', '/services', '/zones-d-intervention', '/faq', '/contact', '/mentions-legales'] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_every_service_page_is_reachable(): void
    {
        foreach (config('services_data.services') as $slug => $service) {
            $this->get("/services/{$slug}")
                ->assertOk()
                ->assertSee($service['headline']);
        }
    }

    public function test_every_city_page_is_reachable(): void
    {
        foreach (config('cities.cities') as $slug => $city) {
            $this->get("/zones-d-intervention/{$slug}")
                ->assertOk()
                ->assertSee("Débouchage à {$city['name']}", false);
        }
    }

    public function test_unknown_slugs_return_404(): void
    {
        $this->get('/services/inconnu')->assertNotFound();
        $this->get('/zones-d-intervention/inconnue')->assertNotFound();
        $this->get('/page-qui-n-existe-pas')->assertNotFound()->assertSee('Cette page est introuvable');
    }

    public function test_home_page_content(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Urgence Débouchage 24h/24 &amp; 7j/7 • Intervention rapide dans toute la Flandre • Devis clair avant travaux', false)
            ->assertSee('href="tel:'.config('site.phone.tel').'"', false)
            ->assertSee('Appel d’urgence 24/7', false)
            ->assertSee('<h1', false)
            ->assertSee('Devis clair avant travaux')
            ->assertSee('lang="fr-BE"', false);
    }

    public function test_home_exposes_local_business_json_ld(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertSame(1, preg_match('#<script type="application/ld\+json">(\{[^<]*"@type": "Plumber"[^<]*\})</script>#s', $html, $m));

        $data = json_decode($m[1], true);
        $this->assertSame(config('site.phone.tel'), $data['telephone']);
        $this->assertSame('PostalAddress', $data['address']['@type']);
        $this->assertCount(count(config('cities.cities')), $data['areaServed']);
    }

    public function test_city_page_has_local_seo(): void
    {
        $response = $this->get('/zones-d-intervention/gand');

        $response->assertOk()
            ->assertSee('<title>Débouchage à Gand (Gent) : urgence 24h/24 | Débouchage en Flandre</title>', false)
            ->assertSee('<link rel="canonical" href="'.url('/zones-d-intervention/gand').'">', false)
            ->assertSee('<meta name="description" content="Débouchage à Gand (9000)', false)
            ->assertSee('"@type": "City"', false)
            ->assertSee('"name": "Gand"', false)
            ->assertSee('BreadcrumbList', false)
            ->assertSee('FAQPage', false);
    }

    public function test_service_page_has_service_schema(): void
    {
        $this->get('/services/inspection-camera')
            ->assertOk()
            ->assertSee('"@type": "Service"', false)
            ->assertSee('<title>Inspection caméra en Flandre', false);
    }

    public function test_sitemap_lists_all_public_pages(): void
    {
        $response = $this->get('/sitemap.xml')->assertOk();
        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml);

        $locs = array_map(fn ($u) => (string) $u->loc, iterator_to_array($xml->url, false));

        $expected = 5 + count(config('services_data.services')) + count(config('cities.cities'));
        $this->assertCount($expected, $locs);
        $this->assertContains(url('/zones-d-intervention/bruges'), $locs);
        $this->assertContains(url('/services/camion-pompe-curage'), $locs);
    }

    public function test_robots_points_to_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap: '.url('/sitemap.xml'), false);
    }

    public function test_configuration_data_is_consistent(): void
    {
        $cities = config('cities.cities');

        foreach ($cities as $slug => $city) {
            $this->assertArrayHasKey($city['province'], config('site.provinces'), "Province inconnue pour {$slug}");

            foreach ($city['nearby'] as $near) {
                $this->assertArrayHasKey($near, $cities, "Ville proche inconnue : {$near} ({$slug})");
            }
        }

        foreach (config('services_data.services') as $slug => $service) {
            $this->assertNotEmpty($service['faq'], $slug);
            $this->assertNotEmpty($service['icon']);
            $this->assertStringContainsString('<path', view('components.icon', ['name' => $service['icon']])->render(), "Icône manquante pour {$slug}");
        }
    }

    public function test_app_does_not_use_a_database(): void
    {
        $this->assertDirectoryDoesNotExist(base_path('database'));
        $this->assertFileDoesNotExist(config_path('database.php'));
        $this->assertFileDoesNotExist(config_path('auth.php'));
        $this->assertContains(config('session.driver'), ['file', 'array']);
        $this->assertContains(config('cache.default'), ['file', 'array']);
    }
}
