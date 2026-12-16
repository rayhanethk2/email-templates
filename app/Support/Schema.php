<?php

namespace App\Support;

/**
 * Construit les données structurées JSON-LD (schema.org) à partir des configs.
 */
class Schema
{
    /**
     * Entreprise locale ; avec $city, la zone desservie est précisée pour la ville.
     *
     * @param  array<string, mixed>|null  $city
     * @return array<string, mixed>
     */
    public static function localBusiness(?array $city = null, ?string $url = null): array
    {
        $site = config('site');

        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Plumber',
            '@id' => url('/').'#business',
            'name' => $site['name'],
            'description' => $site['description'],
            'url' => $url ?? url('/'),
            'telephone' => $site['phone']['tel'],
            'email' => $site['email'],
            'priceRange' => 'Devis clair avant travaux',
            'image' => asset('images/og-default.png'),
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $site['address']['locality'],
                'addressRegion' => $site['address']['region'],
                'postalCode' => $site['address']['postal_code'],
                'addressCountry' => $site['address']['country'],
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => $site['geo']['latitude'],
                'longitude' => $site['geo']['longitude'],
            ],
            'openingHoursSpecification' => [[
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
                'opens' => '00:00',
                'closes' => '23:59',
            ]],
            'areaServed' => $city
                ? [self::city($city)]
                : array_map(fn (array $c) => self::city($c), array_values(config('cities.cities'))),
        ];

        if ($city) {
            $data['name'] = $site['name'].' - '.$city['name'];
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $service
     * @return array<string, mixed>
     */
    public static function service(array $service, string $url): array
    {
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $service['name'],
            'description' => $service['meta_description'],
            'serviceType' => $service['name'],
            'url' => $url,
            'image' => isset($service['image']) ? asset("images/{$service['image']}-1280.webp") : null,
            'provider' => ['@id' => url('/').'#business'],
            'areaServed' => ['@type' => 'AdministrativeArea', 'name' => 'Flandre, Belgique'],
        ]);
    }

    /**
     * @param  array<int, array{q: string, a: string}>  $items
     * @return array<string, mixed>
     */
    public static function faq(array $items): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn (array $i) => [
                '@type' => 'Question',
                'name' => $i['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $i['a']],
            ], $items),
        ];
    }

    /**
     * @param  array<int, array{0: string, 1: string}>  $crumbs  paires [libellé, url]
     * @return array<string, mixed>
     */
    public static function breadcrumbs(array $crumbs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(fn (array $c, int $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $c[0],
                'item' => $c[1],
            ], $crumbs, array_keys($crumbs)),
        ];
    }

    /**
     * @param  array<string, mixed>  $city
     * @return array<string, mixed>
     */
    private static function city(array $city): array
    {
        return [
            '@type' => 'City',
            'name' => $city['name'],
            'alternateName' => $city['nl'],
            'containedInPlace' => ['@type' => 'Country', 'name' => 'Belgique'],
        ];
    }

    /**
     * Encodage sûr pour insertion dans une balise <script>.
     *
     * @param  array<string, mixed>  $data
     */
    public static function toJson(array $data): string
    {
        return json_encode(
            $data,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_PRETTY_PRINT
        );
    }
}
