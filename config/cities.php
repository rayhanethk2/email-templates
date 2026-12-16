<?php

/*
|--------------------------------------------------------------------------
| Villes de Flandre desservies
|--------------------------------------------------------------------------
|
| Clé du tableau = slug utilisé dans /zones-d-intervention/{slug}.
| "nearby" référence d'autres slugs pour le maillage interne.
|
*/
return [
    'cities' => [
        'anvers' => [
            'name' => 'Anvers',
            'nl' => 'Antwerpen',
            'province' => 'anvers',
            'postal_code' => '2000',
            'note' => 'Grande métropole portuaire, Anvers mêle immeubles anciens, maisons de maître et grands ensembles où les colonnes d’évacuation sont fortement sollicitées. Nous intervenons en centre-ville, dans les quartiers résidentiels comme sur les sites professionnels et portuaires.',
            'nearby' => ['malines', 'lierre', 'boom'],
        ],

        'malines' => [
            'name' => 'Malines',
            'nl' => 'Mechelen',
            'province' => 'anvers',
            'postal_code' => '2800',
            'note' => 'Avec son centre historique et ses nombreuses maisons mitoyennes anciennes, Malines connaît régulièrement des engorgements de canalisations en fonte ou en grès. Nos équipes interviennent de jour comme de nuit, intra-muros et dans les quartiers périphériques.',
            'nearby' => ['anvers', 'lierre', 'vilvorde'],
        ],

        'lierre' => [
            'name' => 'Lierre',
            'nl' => 'Lier',
            'province' => 'anvers',
            'postal_code' => '2500',
            'note' => 'Entre béguinage, rues étroites et nouveaux lotissements, Lierre présente des réseaux d’âges très variés. Nous adaptons la méthode, du simple furet à l’hydrocurage, à chaque configuration.',
            'nearby' => ['anvers', 'malines', 'geel'],
        ],

        'turnhout' => [
            'name' => 'Turnhout',
            'nl' => 'Turnhout',
            'province' => 'anvers',
            'postal_code' => '2300',
            'note' => 'Capitale de la Campine anversoise, Turnhout compte aussi bien des maisons individuelles avec jardin que des commerces de centre-ville. Racines dans les conduites enterrées et regards saturés figurent parmi nos interventions fréquentes.',
            'nearby' => ['geel', 'mol', 'lommel'],
        ],

        'geel' => [
            'name' => 'Geel',
            'nl' => 'Geel',
            'province' => 'anvers',
            'postal_code' => '2440',
            'note' => 'À Geel, nombre d’habitations disposent de grandes parcelles et de longues conduites enterrées jusqu’à la voirie. Nous localisons les blocages à la caméra pour intervenir précisément, sans creuser inutilement.',
            'nearby' => ['mol', 'turnhout', 'lierre'],
        ],

        'mol' => [
            'name' => 'Mol',
            'nl' => 'Mol',
            'province' => 'anvers',
            'postal_code' => '2400',
            'note' => 'Dans la Campine, les sols sableux et la végétation dense favorisent l’intrusion de racines et les dépôts dans les canalisations. L’hydrocurage y est souvent la solution la plus durable.',
            'nearby' => ['geel', 'turnhout', 'lommel'],
        ],

        'boom' => [
            'name' => 'Boom',
            'nl' => 'Boom',
            'province' => 'anvers',
            'postal_code' => '2850',
            'note' => 'Située sur le Rupel, Boom regroupe habitations ouvrières, commerces et activités économiques. Nous dépannons rapidement les particuliers comme les entreprises de la commune et des environs.',
            'nearby' => ['anvers', 'malines', 'termonde'],
        ],

        'gand' => [
            'name' => 'Gand',
            'nl' => 'Gent',
            'province' => 'flandre-orientale',
            'postal_code' => '9000',
            'note' => 'Ville étudiante et touristique, Gand concentre bâtiments anciens, logements divisés en studios et nombreux restaurants : un terrain où les canalisations vieillissantes et les graisses provoquent des urgences fréquentes. Nous intervenons en centre-ville comme dans les communes voisines.',
            'nearby' => ['alost', 'eeklo', 'audenarde'],
        ],

        'alost' => [
            'name' => 'Alost',
            'nl' => 'Aalst',
            'province' => 'flandre-orientale',
            'postal_code' => '9300',
            'note' => 'Entre centre commerçant et quartiers résidentiels, Alost demande des interventions variées : WC bouché en appartement, colonne d’évacuation d’immeuble ou égout privé qui refoule.',
            'nearby' => ['termonde', 'gand', 'asse'],
        ],

        'termonde' => [
            'name' => 'Termonde',
            'nl' => 'Dendermonde',
            'province' => 'flandre-orientale',
            'postal_code' => '9200',
            'note' => 'Traversée par l’Escaut et la Dendre, la région de Termonde peut connaître des remontées d’eau lors de fortes pluies. Nous dégageons les raccordements saturés et contrôlons l’écoulement du réseau privé.',
            'nearby' => ['alost', 'saint-nicolas', 'malines'],
        ],

        'saint-nicolas' => [
            'name' => 'Saint-Nicolas',
            'nl' => 'Sint-Niklaas',
            'province' => 'flandre-orientale',
            'postal_code' => '9100',
            'note' => 'Principale ville du Waasland, Saint-Nicolas compte de nombreux quartiers de maisons mitoyennes des années 60 et 70, dont les canalisations vieillissent. Nous réalisons diagnostics caméra et hydrocurage sur toute la commune.',
            'nearby' => ['termonde', 'gand', 'anvers'],
        ],

        'audenarde' => [
            'name' => 'Audenarde',
            'nl' => 'Oudenaarde',
            'province' => 'flandre-orientale',
            'postal_code' => '9700',
            'note' => 'Dans les Ardennes flamandes, Audenarde mêle centre ancien et habitat dispersé. Nous nous déplaçons aussi jusqu’aux fermes et maisons isolées dont les réseaux sont longs et enterrés.',
            'nearby' => ['gand', 'courtrai', 'alost'],
        ],

        'eeklo' => [
            'name' => 'Eeklo',
            'nl' => 'Eeklo',
            'province' => 'flandre-orientale',
            'postal_code' => '9900',
            'note' => 'Dans le Meetjesland, Eeklo et ses villages alentour comptent de nombreuses maisons avec fosse ou puisard. Débouchage, curage et camion pompe sont au programme de nos interventions locales.',
            'nearby' => ['gand', 'bruges', 'saint-nicolas'],
        ],

        'bruges' => [
            'name' => 'Bruges',
            'nl' => 'Brugge',
            'province' => 'flandre-occidentale',
            'postal_code' => '8000',
            'note' => 'Ville touristique de renommée mondiale, Bruges abrite hôtels, restaurants et maisons anciennes dont les évacuations travaillent beaucoup. Nous intervenons rapidement, avec discrétion et dans le respect des lieux.',
            'nearby' => ['ostende', 'blankenberge', 'knokke-heist'],
        ],

        'ostende' => [
            'name' => 'Ostende',
            'nl' => 'Oostende',
            'province' => 'flandre-occidentale',
            'postal_code' => '8400',
            'note' => 'Sur la côte, Ostende accueille résidents à l’année, résidences secondaires et commerces saisonniers. En haute saison, les évacuations sont particulièrement sollicitées : nous restons disponibles 24h/24.',
            'nearby' => ['bruges', 'blankenberge', 'furnes'],
        ],

        'blankenberge' => [
            'name' => 'Blankenberge',
            'nl' => 'Blankenberge',
            'province' => 'flandre-occidentale',
            'postal_code' => '8370',
            'note' => 'Station balnéaire très fréquentée l’été, Blankenberge compte appartements de vacances, restaurants et immeubles à colonnes communes. Nous intervenons vite, y compris le week-end et les jours fériés.',
            'nearby' => ['bruges', 'knokke-heist', 'ostende'],
        ],

        'knokke-heist' => [
            'name' => 'Knokke-Heist',
            'nl' => 'Knokke-Heist',
            'province' => 'flandre-occidentale',
            'postal_code' => '8300',
            'note' => 'À Knokke-Heist, villas, résidences et commerces demandent un service réactif et soigné. Nous intervenons proprement, avec devis annoncé avant travaux, même en pleine saison.',
            'nearby' => ['bruges', 'blankenberge', 'eeklo'],
        ],

        'courtrai' => [
            'name' => 'Courtrai',
            'nl' => 'Kortrijk',
            'province' => 'flandre-occidentale',
            'postal_code' => '8500',
            'note' => 'Cœur économique de la Flandre occidentale, Courtrai associe habitat résidentiel, commerces et entreprises. Nous dépannons aussi bien un WC bouché qu’un réseau d’évacuation professionnel.',
            'nearby' => ['menin', 'roulers', 'audenarde'],
        ],

        'roulers' => [
            'name' => 'Roulers',
            'nl' => 'Roeselare',
            'province' => 'flandre-occidentale',
            'postal_code' => '8800',
            'note' => 'Ville dynamique et industrieuse, Roulers compte de nombreux logements récents comme des quartiers plus anciens. Nos équipes réalisent aussi bien le dépannage d’urgence que l’entretien préventif des réseaux.',
            'nearby' => ['courtrai', 'ypres', 'bruges'],
        ],

        'ypres' => [
            'name' => 'Ypres',
            'nl' => 'Ieper',
            'province' => 'flandre-occidentale',
            'postal_code' => '8900',
            'note' => 'Reconstruite après la Grande Guerre, Ypres présente un bâti dense en centre-ville et un habitat plus dispersé alentour. Nous intervenons dans toute la région du Westhoek.',
            'nearby' => ['poperinge', 'menin', 'roulers'],
        ],

        'menin' => [
            'name' => 'Menin',
            'nl' => 'Menen',
            'province' => 'flandre-occidentale',
            'postal_code' => '8930',
            'note' => 'À la frontière française, Menin voit passer clientèle résidentielle et professionnelle. Nous couvrons la ville et les communes limitrophes en cas d’urgence sanitaire.',
            'nearby' => ['courtrai', 'ypres', 'roulers'],
        ],

        'poperinge' => [
            'name' => 'Poperinge',
            'nl' => 'Poperinge',
            'province' => 'flandre-occidentale',
            'postal_code' => '8970',
            'note' => 'Au cœur de la région du houblon, Poperinge mêle bâti ancien et habitat rural aux conduites longues. Nous nous rendons sur place rapidement, même dans les hameaux.',
            'nearby' => ['ypres', 'furnes', 'menin'],
        ],

        'furnes' => [
            'name' => 'Furnes',
            'nl' => 'Veurne',
            'province' => 'flandre-occidentale',
            'postal_code' => '8630',
            'note' => 'Proche de la côte, Furnes et ses alentours comptent des maisons à puisard ou fosse, ainsi que des réseaux soumis aux fortes pluies. Nous intervenons en débouchage, curage et pompage.',
            'nearby' => ['ostende', 'poperinge', 'ypres'],
        ],

        'hasselt' => [
            'name' => 'Hasselt',
            'nl' => 'Hasselt',
            'province' => 'limbourg',
            'postal_code' => '3500',
            'note' => 'Capitale du Limbourg, Hasselt réunit quartiers résidentiels, commerces et bureaux. Nous assurons les dépannages d’urgence, de jour comme de nuit, ainsi que les diagnostics caméra.',
            'nearby' => ['genk', 'saint-trond', 'tongres'],
        ],

        'genk' => [
            'name' => 'Genk',
            'nl' => 'Genk',
            'province' => 'limbourg',
            'postal_code' => '3600',
            'note' => 'Ancienne cité minière devenue pôle industriel, Genk compte de nombreux logements des années 50 à 70 dont les conduites vieillissent. Hydrocurage et inspection y sont très demandés.',
            'nearby' => ['hasselt', 'maaseik', 'lommel'],
        ],

        'saint-trond' => [
            'name' => 'Saint-Trond',
            'nl' => 'Sint-Truiden',
            'province' => 'limbourg',
            'postal_code' => '3800',
            'note' => 'Au cœur de la Hesbaye fruitière, Saint-Trond mêle centre-ville et grandes propriétés rurales. Nous intervenons sur les réseaux privés, y compris les longues conduites vers la voirie.',
            'nearby' => ['hasselt', 'tongres', 'tirlemont'],
        ],

        'tongres' => [
            'name' => 'Tongres',
            'nl' => 'Tongeren',
            'province' => 'limbourg',
            'postal_code' => '3700',
            'note' => 'Plus ancienne ville de Belgique, Tongres possède un patrimoine bâti dont les évacuations méritent des interventions soigneuses. Nous nous déplaçons rapidement dans toute la région.',
            'nearby' => ['hasselt', 'saint-trond', 'maaseik'],
        ],

        'maaseik' => [
            'name' => 'Maaseik',
            'nl' => 'Maaseik',
            'province' => 'limbourg',
            'postal_code' => '3680',
            'note' => 'Dans la vallée de la Meuse, Maaseik et ses villages demandent parfois des déplacements plus longs : nous restons joignables à toute heure et organisons le départ sans délai.',
            'nearby' => ['genk', 'lommel', 'tongres'],
        ],

        'lommel' => [
            'name' => 'Lommel',
            'nl' => 'Lommel',
            'province' => 'limbourg',
            'postal_code' => '3920',
            'note' => 'Aux portes de la Campine limbourgeoise, Lommel compte lotissements récents et grandes parcelles boisées. Racines, sable et dépôts figurent parmi les causes les plus courantes de blocage.',
            'nearby' => ['mol', 'genk', 'turnhout'],
        ],

        'louvain' => [
            'name' => 'Louvain',
            'nl' => 'Leuven',
            'province' => 'brabant-flamand',
            'postal_code' => '3000',
            'note' => 'Ville universitaire, Louvain compte beaucoup de logements étudiants et d’immeubles divisés où les évacuations sont fortement sollicitées. Nous intervenons rapidement, y compris en soirée et le week-end.',
            'nearby' => ['tirlemont', 'vilvorde', 'diest'],
        ],

        'vilvorde' => [
            'name' => 'Vilvorde',
            'nl' => 'Vilvoorde',
            'province' => 'brabant-flamand',
            'postal_code' => '1800',
            'note' => 'À proximité immédiate de Bruxelles, Vilvorde associe habitat dense, commerces et zones d’activité. Nous dépannons rapidement particuliers et entreprises, à toute heure.',
            'nearby' => ['malines', 'louvain', 'asse'],
        ],

        'tirlemont' => [
            'name' => 'Tirlemont',
            'nl' => 'Tienen',
            'province' => 'brabant-flamand',
            'postal_code' => '3300',
            'note' => 'À l’est du Brabant flamand, Tirlemont réunit centre historique et quartiers plus récents. Nous intervenons pour les blocages domestiques comme pour les réseaux privés plus étendus.',
            'nearby' => ['louvain', 'saint-trond', 'diest'],
        ],

        'diest' => [
            'name' => 'Diest',
            'nl' => 'Diest',
            'province' => 'brabant-flamand',
            'postal_code' => '3290',
            'note' => 'Dans la vallée du Demer, Diest et sa région comptent des maisons anciennes et de nombreuses propriétés avec jardin. Nous localisons les blocages à la caméra pour une intervention ciblée.',
            'nearby' => ['louvain', 'tirlemont', 'hasselt'],
        ],

        'asse' => [
            'name' => 'Asse',
            'nl' => 'Asse',
            'province' => 'brabant-flamand',
            'postal_code' => '1730',
            'note' => 'Proche de Bruxelles et d’Alost, Asse accueille un habitat résidentiel dense. Nous intervenons rapidement pour tout débouchage de WC, d’évier ou de canalisation principale.',
            'nearby' => ['alost', 'vilvorde', 'louvain'],
        ],

    ],

];
