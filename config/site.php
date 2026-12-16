<?php

/*
|--------------------------------------------------------------------------
| Données générales du site « Débouchage en Flandre »
|--------------------------------------------------------------------------
|
| Toutes les valeurs ci-dessous sont fictives et à remplacer avant mise en
| ligne (téléphone, e-mail, numéro BCE, adresse, etc.). Le téléphone et les
| e-mails peuvent être surchargés via .env.
|
*/

$whatsappNumber = preg_replace('/\D+/', '', (string) env('SITE_WHATSAPP', '32492771728'));
$whatsappMessage = 'Bonjour, j’ai besoin d’une intervention de débouchage.';

return [

    'name' => 'Débouchage en Flandre',
    'tagline' => 'Dépannage sanitaire 24h/24 & 7j/7 dans toute la Flandre',
    'description' => 'Débouchage en Flandre : débouchage de WC, canalisations et égouts, inspection caméra, hydrocurage haute pression et camion pompe. Urgence 24h/24 et 7j/7, devis clair avant travaux.',

    'phone' => [
        'display' => env('SITE_PHONE', '+32 492 77 17 28'),
        'tel' => env('SITE_PHONE_TEL', '+32492771728'),
    ],

    // Numéro WhatsApp au format international, chiffres uniquement (ex. 32492771728).
    'whatsapp' => [
        'number' => $whatsappNumber,
        'message' => $whatsappMessage,
        'url' => 'https://wa.me/'.$whatsappNumber.'?text='.rawurlencode($whatsappMessage),
    ],

    'email' => env('SITE_EMAIL', 'info@vlaamse-ontstopping.be'),

    'contact' => [
        'mail_to' => env('CONTACT_MAIL_TO', 'info@vlaamse-ontstopping.be'),
    ],

    'address' => [
        'locality' => 'Gand',
        'region' => 'Flandre orientale',
        'postal_code' => '9000',
        'country' => 'BE',
        'label' => 'Rayon d’action : toute la Flandre (Belgique)',
    ],

    'geo' => [
        'latitude' => 51.0543,
        'longitude' => 3.7174,
    ],

    'hours' => [
        'label' => '24h/24 - 7j/7',
        'detail' => 'Jours fériés compris',
    ],

    'legal' => [
        'company' => 'Débouchage en Flandre',
        'form' => 'À compléter (forme juridique)',
        'bce' => 'BE 0000.000.000',
        'vat' => 'BE 0000.000.000',
        'registered_office' => 'À compléter (siège social)',
        'host' => 'À compléter (hébergeur)',
        'updated' => 'décembre 2026',
    ],

    'topbar' => 'Urgence Débouchage 24h/24 & 7j/7 • Intervention rapide dans toute la Flandre • Devis clair avant travaux',
    'topbar_short' => 'Urgence Débouchage 24h/24 & 7j/7',

    'nav' => [
        ['label' => 'Accueil', 'route' => 'home'],
        ['label' => 'Services', 'route' => 'services.index'],
        ['label' => 'Zones d’intervention', 'route' => 'zones.index'],
        ['label' => 'À propos', 'route' => 'about'],
        ['label' => 'FAQ', 'route' => 'faq'],
        ['label' => 'Contact', 'route' => 'contact'],
    ],

    'hero' => [
        'badge' => '24h/24 - 7j/7',
        'title' => 'Urgence débouchage en Flandre : un technicien chez vous, 24h/24 et 7j/7',
        'highlight' => 'un technicien chez vous',
        'subtitle' => 'WC bouché, évacuation qui refoule, égout saturé ? Nous intervenons rapidement partout en Flandre, nous vous annonçons le prix avant de commencer et nous réglons le problème proprement.',
    ],

    // Les trois avantages mis en avant dans le hero.
    'hero_advantages' => [
        ['icon' => 'bolt', 'title' => 'Intervention rapide', 'text' => 'Nous partons dès votre appel, de jour comme de nuit.'],
        ['icon' => 'quote', 'title' => 'Devis clair avant travaux', 'text' => 'Le prix est annoncé et validé avant toute intervention.'],
        ['icon' => 'siren', 'title' => 'Disponible 24h/24 et 7j/7', 'text' => 'Week-ends et jours fériés compris, sans supplément caché.'],
    ],

    // Section « Pourquoi nous choisir ».
    'advantages' => [
        ['icon' => 'bolt', 'title' => 'Intervention rapide', 'text' => 'Équipes mobiles réparties en Flandre pour limiter le temps d’attente.'],
        ['icon' => 'quote', 'title' => 'Devis clair avant travaux', 'text' => 'Vous connaissez le tarif avant que nous ne touchions à quoi que ce soit.'],
        ['icon' => 'camera', 'title' => 'Diagnostic précis', 'text' => 'Inspection par caméra endoscopique pour trouver la vraie cause du blocage.'],
        ['icon' => 'hydro', 'title' => 'Matériel professionnel', 'text' => 'Hydrocurage haute pression et camion pompe pour les cas difficiles.'],
        ['icon' => 'shield', 'title' => 'Particuliers et professionnels', 'text' => 'Maisons, appartements, commerces, restaurants et copropriétés.'],
        ['icon' => 'pin', 'title' => 'Couverture de toute la Flandre', 'text' => 'Cinq provinces, plus de trente villes desservies au quotidien.'],
    ],

    'steps' => [
        ['icon' => 'phone', 'title' => 'Vous appelez', 'text' => 'Décrivez la situation : un conseiller vous répond à toute heure et organise le départ.'],
        ['icon' => 'quote', 'title' => 'Nous annonçons le prix', 'text' => 'Après un premier diagnostic, vous recevez un devis clair. Pas d’accord, pas de travaux.'],
        ['icon' => 'check', 'title' => 'Nous débouchons', 'text' => 'Intervention propre, vérification du bon écoulement et conseils pour éviter la récidive.'],
    ],

    'provinces' => [
        'anvers' => 'Anvers',
        'flandre-orientale' => 'Flandre orientale',
        'flandre-occidentale' => 'Flandre occidentale',
        'limbourg' => 'Limbourg',
        'brabant-flamand' => 'Brabant flamand',
    ],

    'faq_home_limit' => 6,
];
