<?php

/*
|--------------------------------------------------------------------------
| Services et FAQ de « Débouchage en Flandre »
|--------------------------------------------------------------------------
|
| Clé du tableau "services" = slug utilisé dans /services/{slug}.
| Les icônes correspondent aux noms du composant Blade <x-icon>.
|
*/

return [

    'services' => [

        'debouchage-wc-sanitaires' => [
            'name' => 'Débouchage WC & sanitaires',
            'icon' => 'toilet',
            'image' => 'debouchage-wc-sanitaires',
            'image_alt' => 'Plombier réparant le réservoir de chasse d’eau d’un WC',
            'short' => 'WC bouché, évier ou douche qui ne s’évacue plus : nous débouchons vite et proprement.',
            'meta_description' => 'Débouchage de WC, éviers, lavabos et douches en Flandre, 24h/24 et 7j/7. Intervention rapide, devis clair avant travaux.',
            'headline' => 'Débouchage de WC, éviers, lavabos et douches',
            'intro' => 'Un WC qui monte, un évier qui ne vide plus ou une douche qui stagne : ces blocages arrivent toujours au pire moment. Nos techniciens interviennent rapidement, identifient l’origine du bouchon et rétablissent l’écoulement sans abîmer vos sanitaires.',
            'when' => [
                'WC bouché ou qui se vide très lentement',
                'Évier de cuisine saturé de graisses ou de résidus',
                'Douche, baignoire ou lavabo qui stagne',
                'Mauvaises odeurs remontant des évacuations',
                'Gargouillements anormaux dans les canalisations',
            ],
            'process' => [
                'Écoute de votre situation et premier diagnostic sur place.',
                'Annonce du tarif et validation de votre part avant de commencer.',
                'Débouchage manuel ou mécanique (furet, pompe, ventouse professionnelle).',
                'Contrôle du bon écoulement et conseils pour éviter la récidive.',
            ],
            'faq' => [
                ['q' => 'Peut-on déboucher un WC sans casser la cuvette ?', 'a' => 'Oui. Dans la grande majorité des cas, le débouchage se fait par le haut avec du matériel adapté, sans démontage ni dégât sur la céramique.'],
                ['q' => 'Que faire en attendant votre arrivée ?', 'a' => 'Ne tirez plus la chasse, évitez les produits chimiques agressifs (ils compliquent le travail du technicien) et coupez l’arrivée d’eau du WC si le niveau monte.'],
            ],
        ],

        'inspection-camera' => [
            'name' => 'Inspection caméra',
            'icon' => 'camera',
            'image' => 'inspection-camera-canalisation',
            'image_alt' => 'Technicien inspectant une canalisation avec une caméra endoscopique',
            'short' => 'Caméra endoscopique pour localiser précisément la cause d’un blocage ou d’une fuite.',
            'meta_description' => 'Inspection par caméra endoscopique de canalisations et d’égouts en Flandre : diagnostic précis, localisation du défaut, devis clair.',
            'headline' => 'Inspection de canalisations par caméra endoscopique',
            'intro' => 'Quand un blocage revient sans cesse, mieux vaut voir que deviner. Une caméra endoscopique couleur est introduite dans la canalisation et nous montre en direct l’état réel du tuyau : racines, calcaire, affaissement, fissure ou objet coincé.',
            'when' => [
                'Bouchons à répétition au même endroit',
                'Suspicion de racines, de fissure ou d’affaissement',
                'Contrôle avant achat ou avant travaux',
                'Localisation d’un branchement ou d’un regard introuvable',
                'Vérification après un hydrocurage ou une réparation',
            ],
            'process' => [
                'Choix du point d’accès (regard, WC déposé, trappe de visite).',
                'Passage de la caméra et observation en temps réel avec vous.',
                'Repérage de la profondeur et de la position du défaut.',
                'Explication claire des constats et des solutions possibles, avec devis.',
            ],
            'faq' => [
                ['q' => 'À quoi sert une inspection caméra ?', 'a' => 'Elle permet de poser un diagnostic fiable sans creuser : on voit exactement où se situe le problème et on choisit la bonne réparation au lieu de multiplier les essais.'],
                ['q' => 'L’inspection est-elle utile si mon tuyau n’est pas bouché ?', 'a' => 'Oui, c’est un très bon moyen de contrôler l’état d’un réseau avant un achat immobilier, des travaux ou pour comprendre des odeurs récurrentes.'],
            ],
        ],

        'hydrocurage-haute-pression' => [
            'name' => 'Hydrocurage haute pression',
            'icon' => 'hydro',
            'image' => 'hydrocurage-haute-pression-egout',
            'image_alt' => 'Technicien curant une évacuation avec un flexible haute pression raccordé au camion',
            'short' => 'Nettoyage des canalisations par jets d’eau haute pression pour éliminer graisses, calcaire et dépôts.',
            'meta_description' => 'Hydrocurage haute pression de canalisations et d’égouts en Flandre : élimination des dépôts, graisses et racines. Urgence 24h/24.',
            'headline' => 'Hydrocurage haute pression des canalisations',
            'intro' => 'L’hydrocurage nettoie vos conduites de l’intérieur grâce à des jets d’eau à haute pression. Il vient à bout des dépôts de graisse, de calcaire, de sable et des petites racines que le furet seul ne retire pas, et redonne à la canalisation sa pleine capacité.',
            'when' => [
                'Canalisation encrassée par des graisses ou du calcaire',
                'Écoulement ralenti sur toute la maison',
                'Entretien préventif de restaurants, commerces et copropriétés',
                'Débouchage de conduites longues ou de gros diamètre',
                'Nettoyage avant inspection caméra ou réparation',
            ],
            'process' => [
                'Repérage du point d’accès et protection des abords.',
                'Passage de la buse haute pression qui désagrège les dépôts.',
                'Évacuation des résidus et rinçage complet de la conduite.',
                'Contrôle final du débit, éventuellement par caméra.',
            ],
            'faq' => [
                ['q' => 'L’hydrocurage risque-t-il d’abîmer mes tuyaux ?', 'a' => 'Non, la pression et la buse sont choisies selon le matériau et l’état de la conduite. Si un tuyau est trop fragile, nous le constatons à la caméra avant d’intervenir.'],
                ['q' => 'À quelle fréquence faut-il faire un hydrocurage préventif ?', 'a' => 'Pour un logement, un entretien ponctuel suffit. Pour un restaurant ou un commerce qui rejette beaucoup de graisses, un passage régulier évite les urgences.'],
            ],
        ],

        'debouchage-egouts-canalisations' => [
            'name' => 'Égouts & canalisations',
            'icon' => 'sewer',
            'image' => 'plombier-siphon-evier-canalisations',
            'image_alt' => 'Plombier intervenant sur le siphon et les canalisations sous un évier',
            'short' => 'Débouchage de colonnes, de réseaux enterrés et de raccordements à l’égout principal.',
            'meta_description' => 'Débouchage d’égouts et de canalisations enterrées en Flandre, 24h/24 et 7j/7. Diagnostic, hydrocurage, devis clair avant travaux.',
            'headline' => 'Débouchage d’égouts et de canalisations enterrées',
            'intro' => 'Quand l’eau remonte dans la cave, que le regard déborde ou que plusieurs sanitaires se bouchent en même temps, le problème se situe sur le réseau d’évacuation principal. Nous localisons le bouchon, le dégageons et vérifions que l’ensemble du réseau s’écoule normalement.',
            'when' => [
                'Regard de visite qui déborde dans le jardin ou la cour',
                'Eau qui remonte dans la cave ou par les siphons de sol',
                'Plusieurs sanitaires bouchés simultanément',
                'Odeurs d’égout persistantes',
                'Réseau enterré engorgé par des racines ou des dépôts',
            ],
            'process' => [
                'Repérage des regards et analyse de la configuration du réseau.',
                'Diagnostic du point de blocage, avec caméra si nécessaire.',
                'Débouchage mécanique ou hydrocurage selon la nature du bouchon.',
                'Test d’écoulement sur l’ensemble du réseau et recommandations.',
            ],
            'faq' => [
                ['q' => 'Qui est responsable : moi ou la commune ?', 'a' => 'En général, la conduite privée jusqu’au raccordement à l’égout public est à la charge du propriétaire. Notre diagnostic précise où se situe le blocage pour vous aider à vous organiser.'],
                ['q' => 'Intervenez-vous la nuit pour un égout qui déborde ?', 'a' => 'Oui, c’est exactement le type d’urgence pour lequel notre service 24h/24 et 7j/7 existe.'],
            ],
        ],

        'urgence-24-7' => [
            'name' => 'Urgence 24h/24 - 7j/7',
            'icon' => 'siren',
            'image' => 'urgence-plombier-24h-domicile',
            'image_alt' => 'Plombier arrivant au domicile avec sa caisse à outils pour une intervention d’urgence',
            'short' => 'Une équipe disponible nuit et jour, week-ends et jours fériés compris, partout en Flandre.',
            'meta_description' => 'Dépannage sanitaire urgent 24h/24 et 7j/7 en Flandre : débouchage, inondation, refoulement d’égout. Appelez, nous intervenons rapidement.',
            'headline' => 'Dépannage sanitaire d’urgence 24h/24 et 7j/7',
            'intro' => 'Un refoulement à 3 heures du matin ou un dimanche de Pâques n’attend pas lundi. Notre service d’urgence reçoit vos appels à toute heure, organise le départ d’un technicien et vous annonce le tarif avant le début des travaux.',
            'when' => [
                'Débordement d’eaux usées dans l’habitation',
                'WC ou évacuation totalement bouchés, impossible à utiliser',
                'Risque de dégât des eaux ou d’inondation de cave',
                'Panne sanitaire dans un commerce, un restaurant ou un bureau',
                'Toute situation où attendre aggraverait les dégâts',
            ],
            'process' => [
                'Vous appelez : un conseiller répond, même la nuit et les jours fériés.',
                'Nous vous indiquons les premiers gestes à faire et organisons le départ.',
                'Sur place, diagnostic puis devis clair à valider avant les travaux.',
                'Intervention, contrôle et conseils pour éviter que cela se reproduise.',
            ],
            'faq' => [
                ['q' => 'Y a-t-il un supplément pour la nuit ou le week-end ?', 'a' => 'Le tarif vous est toujours annoncé et validé avant le début des travaux, quelle que soit l’heure. Vous savez donc exactement ce que vous acceptez.'],
                ['q' => 'Quelles informations donner lors de l’appel ?', 'a' => 'Votre adresse, la nature du problème (WC, évier, égout…) et si de l’eau déborde. Ces éléments nous permettent d’envoyer le bon matériel du premier coup.'],
            ],
        ],

        'camion-pompe-curage' => [
            'name' => 'Camion pompe & curage',
            'icon' => 'truck',
            'image' => 'camion-pompe-aspiration-regard',
            'image_alt' => 'Camion pompe raccordé par un flexible à un regard pour aspirer et curer',
            'short' => 'Camion pompe pour vidanger, aspirer et curer fosses, puisards et grosses canalisations.',
            'meta_description' => 'Camion pompe en Flandre : vidange de fosse, curage de puisard et de canalisations, aspiration de boues. Intervention rapide, devis clair.',
            'headline' => 'Camion pompe : aspiration, vidange et curage',
            'intro' => 'Pour les gros volumes ou les accès difficiles, le camion pompe combine aspiration et curage haute pression. Il vide les fosses et les puisards, aspire les boues et les eaux stagnantes et dégage les conduites que les moyens classiques ne suffisent pas à traiter.',
            'when' => [
                'Fosse septique ou puisard saturé',
                'Aspiration d’eaux stagnantes ou de boues',
                'Curage de grosses conduites et de collecteurs',
                'Entretien de séparateurs à graisses de restaurants',
                'Débordement important nécessitant un pompage rapide',
            ],
            'process' => [
                'Évaluation du volume, de l’accès et du type de matière à traiter.',
                'Mise en place du camion et des flexibles avec protection des abords.',
                'Aspiration et curage, avec rinçage haute pression si nécessaire.',
                'Évacuation conforme des résidus et vérification finale.',
            ],
            'faq' => [
                ['q' => 'Le camion peut-il accéder à ma propriété ?', 'a' => 'Les flexibles permettent d’atteindre des regards situés à plusieurs dizaines de mètres du camion. Précisez l’accès lors de l’appel afin que nous préparions le bon équipement.'],
                ['q' => 'Que devient ce qui est aspiré ?', 'a' => 'Les boues et eaux usées sont évacuées selon la réglementation en vigueur, vers un centre de traitement agréé.'],
            ],
        ],

        'fosse-septique' => [
            'name' => 'Fosse septique',
            'icon' => 'septic',
            'image' => 'vidange-fosse-septique-pompe',
            'image_alt' => 'Pompe immergée dans le regard d’une fosse septique lors d’une vidange',
            'short' => 'Vidange, nettoyage et contrôle de votre fosse septique, même en urgence ou en cas de débordement.',
            'meta_description' => 'Vidange et entretien de fosse septique en Flandre : pompage, nettoyage, contrôle, débordement et odeurs. Intervention rapide 24h/24, devis clair.',
            'headline' => 'Vidange et entretien de fosse septique',
            'intro' => 'Une fosse septique qui sature provoque des odeurs, des sanitaires qui s’évacuent mal et, à terme, des débordements dans le jardin ou dans la maison. Nous la vidangeons, la nettoyons et contrôlons son état, en urgence comme en entretien régulier.',
            'when' => [
                'Fosse pleine ou arrivée à saturation',
                'Odeurs désagréables autour de la fosse ou dans la maison',
                'Sanitaires qui s’évacuent lentement ou qui remontent',
                'Débordement dans le jardin ou au niveau du regard',
                'Entretien régulier ou avant la vente d’un bien',
            ],
            'process' => [
                'Repérage de la fosse et des regards, évaluation du volume à traiter.',
                'Mise en place du camion et des flexibles avec protection des abords.',
                'Pompage complet puis nettoyage des parois et contrôle visuel de l’état.',
                'Évacuation conforme des boues et conseils d’entretien adaptés à votre installation.',
            ],
            'faq' => [
                ['q' => 'À quelle fréquence faut-il vidanger une fosse septique ?', 'a' => 'Cela dépend de la taille de la fosse et du nombre d’occupants. Un contrôle régulier permet de déterminer le bon rythme et d’éviter la saturation.'],
                ['q' => 'Comment savoir si ma fosse est pleine ?', 'a' => 'Odeurs persistantes, évacuations lentes, remontées d’eau ou zone humide près de la fosse sont les signes les plus courants. En cas de doute, appelez-nous pour un avis.'],
                ['q' => 'Que devient le contenu pompé ?', 'a' => 'Les boues sont évacuées selon la réglementation en vigueur, vers un centre de traitement agréé.'],
            ],
        ],

    ],

    'faq' => [

        [
            'category' => 'Urgence et délais',
            'items' => [
                ['q' => 'Intervenez-vous vraiment 24h/24 et 7j/7 ?', 'a' => 'Oui. Notre ligne d’urgence est joignable à toute heure, y compris la nuit, le week-end et les jours fériés. Un conseiller organise immédiatement le départ d’un technicien.'],
                ['q' => 'En combien de temps arrivez-vous ?', 'a' => 'Nous partons dès votre appel et nous vous indiquons un délai estimé selon votre localisation en Flandre et notre charge du moment. Nous préférons un délai réaliste annoncé honnêtement.'],
                ['q' => 'Que faire en attendant le technicien ?', 'a' => 'Arrêtez d’utiliser le sanitaire concerné, coupez l’arrivée d’eau s’il y a un risque de débordement, protégez vos sols et évitez les produits chimiques : ils compliquent souvent le travail.'],
            ],
        ],

        [
            'category' => 'Tarifs et devis',
            'items' => [
                ['q' => 'Le prix est-il annoncé avant les travaux ?', 'a' => 'Toujours. Après le diagnostic sur place, nous vous présentons un devis clair. Les travaux ne démarrent qu’avec votre accord.'],
                ['q' => 'Pourquoi ne pas donner un tarif fixe par téléphone ?', 'a' => 'Un bouchon peut avoir des causes très différentes. Le diagnostic sur place évite les mauvaises surprises : le tarif annoncé est celui que vous payez pour le travail convenu.'],
                ['q' => 'Quels moyens de paiement acceptez-vous ?', 'a' => 'Les moyens de paiement acceptés sont précisés dans le devis avant l’intervention.'],
            ],
        ],

        [
            'category' => 'Interventions',
            'items' => [
                ['q' => 'Quels types de blocages traitez-vous ?', 'a' => 'WC, éviers, lavabos, douches, baignoires, colonnes d’évacuation, canalisations enterrées, regards et égouts, pour les particuliers comme pour les professionnels.'],
                ['q' => 'Utilisez-vous des produits chimiques ?', 'a' => 'Nous privilégions des méthodes mécaniques et l’hydrocurage, plus efficaces et moins agressives pour vos canalisations et l’environnement.'],
                ['q' => 'Que faire si le bouchon revient ?', 'a' => 'Un blocage répété cache souvent un défaut du réseau. Une inspection par caméra permet d’en identifier l’origine pour le traiter durablement.'],
                ['q' => 'Faut-il être présent pendant l’intervention ?', 'a' => 'Oui, ou une personne de confiance : elle valide le devis, nous donne l’accès et constate le résultat avec nous.'],
            ],
        ],

        [
            'category' => 'Zones et organisation',
            'items' => [
                ['q' => 'Quelles zones couvrez-vous ?', 'a' => 'Toute la Flandre : provinces d’Anvers, de Flandre orientale, de Flandre occidentale, du Limbourg et du Brabant flamand. Retrouvez la liste des villes sur la page Zones d’intervention.'],
                ['q' => 'Ma commune n’apparaît pas dans la liste, pouvez-vous venir ?', 'a' => 'Très probablement. Appelez-nous avec votre adresse : nous confirmons immédiatement si nous pouvons intervenir et dans quel délai.'],
                ['q' => 'Travaillez-vous pour les professionnels ?', 'a' => 'Oui : restaurants, commerces, syndics de copropriété, bureaux et industries. Un entretien régulier peut être convenu.'],
            ],
        ],

    ],

];
