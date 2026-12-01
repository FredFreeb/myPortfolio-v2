<?php

namespace App\Content;

/**
 * Contenu des trois pages Civitalisme (grand public, cadre institutionnel, Vita).
 * Versionné avec le code : aucune base de données, aucune migration.
 */
final class CivitalismeContentProvider
{
    /**
     * Page grand public : un lecteur doit comprendre le projet en quelques minutes.
     *
     * Paramètres (version du 28 novembre 2026) :
     *   SVG     = panier du foyer − 70 % × max(0, ressources − franchise), jamais négatif
     *   panier  = 120 % du seuil de pauvreté national, indexé sur les salaires, plancher à 95 % du pouvoir d’achat
     *   franchise = 20 % du panier national d’un adulte seul
     *   foyer   = 1 / +0,5 par adulte en plus / +0,3 par enfant
     * Exemples : France, panier 1 530 €, franchise 306 €.
 *
 * Cercle fermé (décisions du 30 novembre 2026) : une agence publique, contrôlée et traçable, calcule et émet
 * les EuroE ; ils circulent entre entreprises européennes ; impôts et cotisations payables en EuroE reviennent
 * à l’Agence, qui les reverse ; le reste est converti en euros par les banques, et ces conversions coûtent au budget.
 * Pour 1 EuroE dépensé : ≈ 8 % d’importations hors UE (Insee Première n° 1756 ; douanes 2024),
 * prélèvements = taux national × 92 % (Eurostat 2024 : FR 45,3 %, DE 40,3 %, BG 30,5 % ; CZ 34,0 % en 2023),
 * revenus nets = le reste, dont une part v versée en EuroE aux salariés volontaires (0, 25 %, 50 %).
 * Part convertie = (0,08 + net × (1 − v)) ÷ (1 − net × v) : France ≈ 52 % (44 à 58 %).
     *
     * @return array<string, mixed>
     */
    public function publicPage(): array
    {
        return [
            'hero' => [
                'eyebrow' => 'Civitalisme · Socle Vital Garanti',
                'title'   => 'Un plancher pour vivre, versé chaque mois',
                'lead'    => 'Quand les ressources d’un foyer ne suffisent pas pour les dépenses essentielles, un complément est calculé et versé automatiquement. Il remplace l’assurance chômage et les aides sociales. C’est un projet soumis au débat, pas un dispositif existant.',
            ],

            'nav' => [
                ['href' => '#principe', 'label' => 'Le principe'],
                ['href' => '#fonctionnement', 'label' => 'Le fonctionnement'],
                ['href' => '#montant', 'label' => 'Le montant'],
                ['href' => '#changements', 'label' => 'Ce qui change'],
                ['href' => '#cout', 'label' => 'Le coût'],
                ['href' => '#questions', 'label' => 'Questions'],
            ],

            'principle' => [
                'eyebrow' => 'Le principe',
                'title'   => 'Trois étapes, aucune demande à déposer',
                'steps'   => [
                    ['title' => 'On calcule', 'body' => 'Chaque mois, une agence européenne compare les ressources de votre foyer à un « panier vital » : le montant jugé nécessaire pour vivre dans votre pays. Elle utilise les données que l’administration possède déjà.'],
                    ['title' => 'On verse', 'body' => 'S’il manque quelque chose, le complément arrive le 1er du mois sur un compte à part, le CDC, dans une monnaie réservée à cet usage : l’EuroE.'],
                    ['title' => 'Vous dépensez', 'body' => 'Loyer, courses, énergie, transport, santé, éducation, téléphone : vous payez par carte chez les commerçants agréés. L’EuroE ne se retire pas, ne s’épargne pas et expire à la fin du mois.'],
                ],
            ],

            'how' => [
                'eyebrow' => 'Le fonctionnement',
                'title'   => 'Un cercle fermé : l’EuroE circule, puis revient',
                'lead'    => 'Les aides sont versées en EuroE, une monnaie à part du marché classique, qui reste en euros. Une fois dépensé, l’EuroE circule entre entreprises européennes. Une partie revient à l’Agence par les impôts et cotisations payés en EuroE ; le reste est converti en euros.',
                'steps' => [
                    ['title' => 'Calcul', 'body' => 'Une agence publique européenne, contrôlée et entièrement traçable, compare les ressources du foyer au panier vital, avec les données que l’administration possède déjà.'],
                    ['title' => 'Émission', 'body' => 'L’Agence émet les EuroE. Votre banque les crédite sur votre compte CDC le 1er du mois.'],
                    ['title' => 'Dépense', 'body' => 'Vous payez par carte une dépense essentielle, produite en Europe, chez un commerçant agréé. Le code-barres indique si le produit est éligible.'],
                    ['title' => 'Circulation', 'body' => 'Le commerçant paie ses fournisseurs européens en EuroE, qui font de même. Les salaires restent en euros ; un salarié volontaire peut en recevoir une partie en EuroE.'],
                    ['title' => 'Retour', 'body' => 'Les entreprises paient leurs impôts et cotisations en EuroE. Ils reviennent à l’Agence, qui les reverse le mois suivant : le cercle se ferme.'],
                    ['title' => 'Conversion', 'body' => 'Pour le reste, l’entreprise peut convertir ses EuroE en euros auprès de sa banque : salaires versés en euros, essence, importations. Ces conversions sont le coût réel.'],
                    ['title' => 'Fin du mois', 'body' => 'Le solde non dépensé des foyers expire, puis le droit est recalculé.'],
                ],
                'note' => 'Sur 100 EuroE dépensés par un foyer en France, environ 8 paient des importations hors de l’Union, environ 42 des impôts et cotisations, et environ 50 des salaires et des bénéfices. Les impôts reviennent à l’Agence. Les importations, et les salaires et bénéfices versés en euros, sont convertis. Si un quart des salaires et bénéfices est versé en EuroE et redépensé, environ 52 % des EuroE émis finissent convertis (44 à 58 % selon cette part). Sources : Insee, douanes, Eurostat ; la part versée en EuroE est une hypothèse.',
                'shield' => [
                    'title' => 'Un amortisseur face à l’inflation importée',
                    'lead' => 'L’EuroE paie des dépenses essentielles produites en Europe. Quand le prix de l’essence monte, elles en dépendent peu :',
                    'items' => [
                        ['title' => 'Électricité', 'body' => 'produite en Europe, en France surtout nucléaire et renouvelable : payée en EuroE.'],
                        ['title' => 'Voiture', 'body' => 'électrique et fabriquée en Europe, avec son entretien : payée en EuroE. Pour décarboner, les voitures thermiques ne sont pas éligibles.'],
                        ['title' => 'Assurance', 'body' => 'payée en EuroE, sauf si l’assureur est établi hors d’Europe.'],
                        ['title' => 'Train et transports peu polluants', 'body' => 'payés en EuroE.'],
                        ['title' => 'Alimentation', 'body' => 'produite dans l’Union : bananes de Guadeloupe ou tomates d’Espagne oui, tomates du Maroc non.'],
                        ['title' => 'Essence', 'body' => 'payée en euros. Pour un salarié rural, l’employeur peut la prendre en charge, ou verser cette part du salaire en euros.'],
                    ],
                    'note' => 'Un magasin peut choisir de n’accepter que l’EuroE et de ne vendre que des produits européens. La demande pousse alors à produire en Europe, à cultiver les terres agricoles plutôt qu’à les bétonner. Cela ne protège pas d’une hausse des prix due à la création de monnaie elle-même, qui reste à modéliser.',
                ],
            ],

            'amount' => [
                'eyebrow' => 'Le montant',
                'title'   => 'Plus vous gagnez, moins le complément est élevé',
                'lead'    => 'Mais il baisse moins vite que vos ressources ne montent : gagner plus augmente toujours le total. Sans revenu, le complément dépasse volontairement le SMIC net : c’est un choix assumé, pour vivre dignement face aux transformations du travail liées à l’IA.',
                'formula' => 'Complément = Panier vital − 70 % × (Ressources − Franchise)',
                'parameters' => [
                    ['value' => '1 530 €', 'title' => 'Le panier vital', 'body' => 'Le complément maximal d’un adulte seul en France, par mois. Il vaut 120 % du seuil de pauvreté, suit les salaires et conserve au moins 95 % du pouvoir d’achat de l’année précédente.'],
                    ['value' => '306 €', 'title' => 'La franchise', 'body' => 'Les premiers euros de ressources qui ne réduisent rien : 20 % du panier d’un adulte seul.'],
                    ['value' => '70 %', 'title' => 'La réduction', 'body' => 'Au-delà de la franchise, 1 € gagné en plus retire 70 centimes au complément. Il reste 30 centimes de gain.'],
                ],
                'chart' => [
                    'title'   => 'Un adulte seul en France',
                    'caption' => 'Montants mensuels. Le complément tombe à zéro vers 2 500 € de ressources. De « sans revenu » au temps plein à 1 700 €, le total monte de 724 €.',
                    'bars'    => [
                        ['label' => 'Sans revenu', 'work' => 0, 'svg' => 1530],
                        ['label' => 'Mi-temps à 850 €', 'work' => 850, 'svg' => 1149],
                        ['label' => 'Temps plein à 1 700 €', 'work' => 1700, 'svg' => 554],
                    ],
                ],
                'household' => [
                    'title' => 'Et pour un couple ou une famille ?',
                    'rule'  => 'Le calcul porte sur le foyer déclaré, car les frais sont partagés. Le panier compte 1 pour le premier adulte, 0,5 par adulte en plus et 0,3 par enfant. La franchise reste à 306 €. Les ressources comprennent les revenus et le patrimoine.',
                    'examples' => [
                        ['label' => 'Adulte seul', 'factor' => '× 1', 'amount' => '1 530 €'],
                        ['label' => 'Couple', 'factor' => '× 1,5', 'amount' => '2 295 €'],
                        ['label' => 'Un adulte, deux enfants', 'factor' => '× 1,6', 'amount' => '2 448 €'],
                        ['label' => 'Couple, deux enfants', 'factor' => '× 2,1', 'amount' => '3 213 €'],
                    ],
                ],
                'countries' => [
                    'title' => 'Et dans un autre pays ?',
                    'rule'  => 'La règle est la même ; les montants suivent le seuil de pauvreté national. Montants mensuels pour un adulte seul.',
                    'rows'  => $this->countryRows(),
                    'source' => $this->countrySource(),
                ],
            ],

            'examples' => [
                'eyebrow' => 'Exemples',
                'title'   => 'Quatre situations en France',
                'lead'    => 'Complément mensuel, en supposant que le foyer n’a pas d’autre ressource que celle indiquée.',
                'cards'   => [
                    ['name' => 'Marie', 'situation' => 'Seule avec deux enfants · salaire 940 €', 'amount' => '≈ 2 000 €', 'body' => 'Avant la baisse de ses heures, elle gagnait 1 370 € et recevait environ 1 700 €. Le mois suivant, le complément remonte. Son total passe de 3 070 € à 2 940 €.'],
                    ['name' => 'Lucas', 'situation' => 'En reconversion · job à 600 €', 'amount' => '≈ 1 320 €', 'body' => 'Il peut se former en gardant un plancher. Les conditions d’accès pendant les études restent à préciser.'],
                    ['name' => 'Nadia', 'situation' => 'Indépendante · 900 € ce mois-ci', 'amount' => '≈ 1 110 €', 'body' => 'Son activité varie : le complément suit, sans nouvelle demande.'],
                    ['name' => 'Thomas', 'situation' => 'Passé à temps partiel · 1 600 €', 'amount' => '≈ 620 €', 'body' => 'Le complément amortit une partie de la perte pendant qu’il se forme.'],
                ],
                'note' => 'Ces montants remplacent les aides actuelles : ils ne s’y ajoutent pas.',
            ],

            'changes' => [
                'eyebrow' => 'Ce qui change',
                'title'   => 'Le complément remplace, il ne s’empile pas',
                'groups'  => [
                    ['status' => 'now', 'label' => 'Remplacé dès le départ', 'items' => ['Assurance chômage', 'Minima sociaux et prime d’activité', 'Aides au logement', 'Prestations familiales']],
                    ['status' => 'later', 'label' => 'Remplacé progressivement', 'items' => ['Retraites : l’âge de départ ramené progressivement à 60 ans, génération par génération', 'Avec une épargne retraite en euros en complément']],
                    ['status' => 'apart', 'label' => 'Traité à part', 'items' => ['Handicap : des compléments dédiés, en plus du socle', 'Aide aux entreprises en difficulté : à modéliser']],
                    ['status' => 'same', 'label' => 'Inchangé', 'items' => ['Salaires, salaire minimum et conventions collectives', 'Retraites des générations plus âgées', 'Euro classique, épargne et propriété']],
                ],
                'warning' => 'L’assurance chômage actuelle dépend de l’ancien salaire, pas le complément. Une personne qui perd un emploi bien payé peut toucher nettement moins qu’aujourd’hui.',
            ],

            'cost' => [
                'eyebrow' => 'Le coût',
                'title'   => 'Ce qui coûte vraiment : les EuroE convertis en euros',
                'lead'    => 'Premier ordre de grandeur pour la France, par an. Les impôts payés en EuroE reviennent à l’Agence ; seules les conversions en euros pèsent sur le budget.',
                'highlight' => [
                    ['value' => '≈ 230 Md€', 'label' => 'EuroE versés aux foyers', 'detail' => 'environ 8 % du PIB, dépensés en Europe'],
                    ['value' => '≈ 120 Md€', 'label' => 'Convertis en euros', 'detail' => 'environ la moitié des EuroE ; 102 à 134 Md€ selon la part des salaires versée en EuroE', 'accent' => true],
                    ['value' => '≈ 50 Md€', 'label' => 'Solde à financer', 'detail' => '120 Md€ d’aides remplacées, moins les conversions et 50 Md€ d’impôts encaissés en EuroE au lieu d’euros'],
                ],
                'caveat' => 'Le complément coûte plus que les aides actuelles, et c’est voulu : seules, elles ne permettent pas de vivre dignement, et le passage à l’IA demande une sécurité plus forte. Le solde serait financé par un impôt sur le patrimoine immobilier et par une taxe sur les conversions vers des devises étrangères, répartis entre budgets nationaux selon la population. Leur rendement reste à chiffrer. Hors retraites et leur transition, handicap, aide aux entreprises et effets sur les prix.',
                'details' => 'Voir les quatre pays et la méthode',
                'rows' => $this->costRows(),
                'tableNote' => $this->costNote(),
                'method' => $this->costMethod(),
            ],

            'honest' => [
                'eyebrow' => 'Pour et contre',
                'title'   => 'Les apports et les limites',
                'pros'    => [
                    ['title' => 'Moins de non-recours', 'body' => 'Le droit ne dépend plus d’une demande.'],
                    ['title' => 'Une seule règle', 'body' => 'Licenciement, reconversion ou séparation : le calcul s’ajuste le mois suivant.'],
                    ['title' => 'Travailler plus rapporte', 'body' => 'Dans la formule, un euro gagné en plus augmente toujours le total.'],
                    ['title' => 'Un soutien à la production européenne', 'body' => 'L’EuroE ne paie que des produits et services européens : la demande soutient l’agriculture et l’industrie de l’Union.'],
                    ['title' => 'Moins exposé à l’inflation importée', 'body' => 'Les dépenses essentielles payées en EuroE reposent sur la production européenne, pas sur l’essence importée.'],
                ],
                'cons'    => [
                    ['title' => 'Des perdants possibles', 'body' => 'Certaines personnes seraient moins couvertes qu’aujourd’hui, notamment après un salaire élevé.'],
                    ['title' => 'Un gain au travail limité', 'body' => 'Garder 30 centimes sur un euro peut freiner la reprise d’heures. À modéliser.'],
                    ['title' => 'Des retraites à financer deux fois', 'body' => 'Pendant environ 25 ans, pensions actuelles et montée en charge du socle se cumulent.'],
                    ['title' => 'Un cadre contraignant', 'body' => 'L’expiration mensuelle complique les grosses dépenses, et la liste des commerces agréés créera des cas limites.'],
                    ['title' => 'Une part convertie incertaine', 'body' => 'Le coût dépend de la part des salaires que les salariés acceptent en EuroE. Elle n’a jamais été observée.'],
                    ['title' => 'Des impôts encaissés en EuroE', 'body' => 'Les impôts payés en EuroE ne financent plus les services publics en euros : environ 50 Md€ par an à compenser en France.'],
                ],
            ],

            'faq' => [
                'eyebrow' => 'Questions',
                'title'   => 'Les questions fréquentes',
                'items'   => [
                    ['q' => 'Est-ce un revenu universel ?', 'a' => 'Non. Le montant dépend des ressources et de la composition du foyer, et il tombe à zéro au-delà d’un certain niveau de ressources.'],
                    ['q' => 'Qui calcule, qui crée la monnaie, qui verse ?', 'a' => 'L’Agence européenne du Socle Vital, une agence publique à créer, calcule les droits et émet les EuroE. Elle est contrôlée et chaque EuroE est traçable, pour empêcher les détournements. Votre banque crédite votre compte, sans accéder au calcul ni aux données fiscales. Le commerçant paie ses fournisseurs européens et ses impôts en EuroE, et convertit le reste en euros auprès de sa banque.'],
                    ['q' => 'Qui paie ?', 'a' => 'Le budget paie les conversions : chaque fois qu’une entreprise transforme des EuroE en euros. En France, environ 120 Md€ par an, soit la moitié des EuroE versés. Les impôts payés en EuroE reviennent à l’Agence et ne coûtent rien en euros. En face, environ 120 Md€ d’aides versées aujourd’hui en euros disparaissent, mais l’État perd environ 50 Md€ d’impôts encaissés désormais en EuroE. Reste environ 50 Md€ par an, à financer par un impôt sur le patrimoine immobilier et une taxe sur les conversions vers des devises étrangères.'],
                    ['q' => 'Pourquoi les impôts payés en EuroE ferment-ils le cercle ?', 'a' => 'Sans eux, une entreprise qui reçoit des EuroE finirait par tout convertir en euros, et le coût égalerait les EuroE versés. En payant ses impôts et cotisations en EuroE, elle les rend à l’Agence, qui les reverse le mois suivant aux foyers. Ces EuroE tournent sans coûter un euro au budget.'],
                    ['q' => 'Puis-je recevoir une partie de mon salaire en EuroE ?', 'a' => 'Oui, si vous le souhaitez. Cette part réduit les cotisations patronales et salariales. Vous pouvez aussi convertir vos EuroE en épargne en euros, comme un plan d’épargne ou de retraite. Votre épargne, vos actions et vos voyages à l’étranger restent en euros.'],
                    ['q' => 'Que deviennent ma retraite et les aides liées au handicap ?', 'a' => 'L’âge de départ serait ramené progressivement à 60 ans, génération par génération, comme les réformes qui l’ont reculé, mais dans l’autre sens. Une épargne retraite en euros complète le socle ; le coût reste à chiffrer. Les besoins liés au handicap font l’objet de compléments à part.'],
                    ['q' => 'Pourquoi l’argent expire-t-il à la fin du mois ?', 'a' => 'C’est un droit mensuel, pas une épargne. L’épargne reste en euros classiques. Pour les gros équipements, la piste est la location avec entretien et réparations compris, qui limite aussi la pollution. Déménagement et autres grosses dépenses restent à traiter.'],
                    ['q' => 'Les prix ne vont-ils pas monter ?', 'a' => 'Face à l’inflation importée, comme une hausse de l’essence, l’EuroE amortit le choc : électricité, voiture européenne, assurance, train et alimentation européenne se paient en EuroE et dépendent peu des importations. En revanche, une demande supplémentaire sur les biens essentiels, dont les loyers, et la création de monnaie peuvent faire monter les prix. Ces effets restent à modéliser.'],
                    ['q' => 'Est-ce réalisable, et qui porte le projet ?', 'a' => 'Le Civitalisme est un projet personnel, porté par une seule personne, sans étiquette partisane. Le projet demanderait une base juridique européenne et l’accord d’États membres sur des compétences aujourd’hui largement nationales. Rien n’est acquis.'],
                ],
            ],

            'glossary' => [
                'title' => 'Les mots du projet',
                'items' => [
                    ['term' => 'SVG', 'def' => 'Socle Vital Garanti : le droit au complément mensuel.'],
                    ['term' => 'CDC', 'def' => 'Compte de Dépenses Conditionnées : le compte qui reçoit le complément.'],
                    ['term' => 'EuroE', 'def' => 'La monnaie du CDC, émise par l’Agence, pour des dépenses essentielles produites en Europe.'],
                    ['term' => 'Panier vital', 'def' => '120 % du seuil de pauvreté national, ajusté à la taille du foyer.'],
                    ['term' => 'Franchise', 'def' => 'La part des ressources qui ne réduit pas le complément.'],
                    ['term' => 'Retour', 'def' => 'Les impôts et cotisations payés en EuroE, que l’Agence reverse le mois suivant.'],
                    ['term' => 'Conversion', 'def' => 'Le passage d’EuroE en euros par une entreprise. C’est elle qui coûte au budget : environ la moitié des EuroE versés.'],
                ],
            ],

            'cta' => [
                'title'   => 'Aller plus loin',
                'body'    => 'Testez votre situation, ou lisez le détail : fonctionnement, droit, coût et calendrier.',
                'actions' => [
                    ['label' => 'Ouvrir le simulateur', 'kind' => 'primary', 'route' => 'app_civitalisme_technical', 'fragment' => 'simulateur-svg'],
                    ['label' => 'Lire le cadre institutionnel', 'kind' => 'ghost', 'route' => 'app_civitalisme_technical'],
                    ['label' => 'Contacter le projet', 'kind' => 'ghost', 'route' => 'app_contact'],
                ],
            ],
        ];
    }

    /**
     * Introduction : capitalisme, inégalités, et ce que le Civitalisme change ou garde.
     * Chiffres : Insee Première n° 2063 (pauvreté 2023), Insee enquête Histoire de vie et Patrimoine 2020-2021,
     * DREES Études et Résultats n° 1370 (non-recours au RSA fin 2021), Eurostat (AROPE 2024).
     *
     * @return array<string, mixed>
     */
    public function introPage(): array
    {
        return [
            'hero' => [
                'eyebrow' => 'Civitalisme · Pourquoi ce projet',
                'title'   => 'Garder le marché, retirer le manque',
                'lead'    => 'Le capitalisme produit beaucoup de richesse, mais ne garantit à personne le minimum pour vivre. Le Civitalisme ne remplace pas l’économie de marché : il retire de l’inégalité la part qui touche aux besoins vitaux.',
            ],

            'strengths' => [
                'eyebrow' => 'Ce qui fonctionne',
                'title'   => 'Ce que le marché fait bien',
                'lead'    => 'Le point de départ n’est pas un rejet du capitalisme.',
                'items'   => [
                    ['title' => 'Produire et innover', 'body' => 'La concurrence pousse à produire mieux et moins cher, et à inventer.'],
                    ['title' => 'Coordonner', 'body' => 'Les prix orientent chaque jour des millions de décisions sans plan central.'],
                    ['title' => 'Récompenser l’initiative', 'body' => 'Créer, entreprendre, prendre un risque peut rapporter.'],
                    ['title' => 'Élever le niveau de vie', 'body' => 'Sur le long terme, la richesse produite par habitant a fortement augmenté en Europe.'],
                ],
            ],

            'gaps' => [
                'eyebrow' => 'Ce qui coince',
                'title'   => 'Où se forment les inégalités',
                'lead'    => 'La richesse produite ne se répartit pas d’elle-même de façon à couvrir les besoins de tous.',
                'figures' => [
                    ['value' => '15,4 %', 'label' => 'de la population sous le seuil de pauvreté en France métropolitaine en 2023, soit 9,8 millions de personnes : le niveau le plus haut depuis 1996.', 'source' => 'Insee'],
                    ['value' => '47 %', 'label' => 'du patrimoine brut détenu par les 10 % des ménages les mieux dotés, début 2021. Le 1 % le mieux doté en détient 15 %.', 'source' => 'Insee'],
                    ['value' => '1 sur 3', 'label' => 'des foyers éligibles au RSA ne le perçoivent pas (33 à 37 %, fin 2021).', 'source' => 'DREES'],
                    ['value' => '93 millions', 'label' => 'de personnes en risque de pauvreté ou d’exclusion sociale dans l’Union en 2024, soit 21 % de la population.', 'source' => 'Eurostat'],
                ],
                'mechanisms' => [
                    ['title' => 'Le revenu suit l’emploi', 'body' => 'Une perte d’emploi, un temps partiel subi, une maladie ou une séparation font chuter le revenu, parfois sous le minimum vital.'],
                    ['title' => 'Le patrimoine se concentre', 'body' => 'Il est bien plus inégal que les revenus et se transmet. En vingt ans, la hausse des prix de l’immobilier a creusé l’écart entre propriétaires et non-propriétaires.'],
                    ['title' => 'L’essentiel pèse plus lourd en bas', 'body' => 'Loyer, énergie et alimentation absorbent une part bien plus grande du budget des ménages modestes.'],
                    ['title' => 'Les aides réparent mal', 'body' => 'Conditions multiples, démarches, délais : une partie des personnes éligibles ne reçoit rien.'],
                    ['title' => 'L’IA peut accélérer', 'body' => 'Si l’automatisation remplace des emplois plus vite qu’elle n’en crée, le lien entre travail et revenu se fragilise encore.'],
                ],
                'children' => 'Les enfants sont les plus exposés : 21,9 % des moins de 18 ans vivaient sous le seuil de pauvreté en France en 2023, et 34,3 % des personnes en famille monoparentale.',
            ],

            'keeps' => [
                'eyebrow' => 'Ce qui ne change pas',
                'title'   => 'Le Civitalisme garde le marché',
                'lead'    => 'Ce n’est ni une économie planifiée, ni un revenu universel.',
                'items'   => [
                    'Le marché, la concurrence et les prix.',
                    'La propriété, l’épargne et l’investissement.',
                    'L’entreprise et le profit.',
                    'Les salaires, le salaire minimum et les conventions collectives.',
                    'L’euro pour tout ce qui n’est pas essentiel : loisirs, voyages, épargne, actions.',
                ],
            ],

            'breaks' => [
                'eyebrow' => 'Ce qui change',
                'title'   => 'La part de l’inégalité qu’il casse',
                'lead'    => 'Il ne réduit pas tous les écarts. Il supprime ceux qui privent quelqu’un de l’essentiel.',
                'items'   => [
                    ['title' => 'Plus personne sous le plancher', 'body' => 'Chaque foyer est assuré de couvrir ses besoins essentiels : 1 530 € par mois pour un adulte seul en France, sans autre ressource.'],
                    ['title' => 'La chute amortie', 'body' => 'Une baisse de revenu est compensée à 70 % dès le mois suivant, quel que soit le contrat ou le statut.'],
                    ['title' => 'Plus de non-recours', 'body' => 'Le droit est calculé et versé automatiquement, sans dossier ni guichet.'],
                    ['title' => 'Le patrimoine contribue', 'body' => 'Le socle serait financé en partie par un impôt sur le patrimoine immobilier et par une taxe sur les sorties de capitaux vers l’étranger.'],
                    ['title' => 'Le travail rapporte toujours', 'body' => 'Chaque euro gagné au-delà de la franchise augmente le total du foyer.'],
                    ['title' => 'La dépense vitale reste en Europe', 'body' => 'L’EuroE paie des biens et services produits dans l’Union : la solidarité soutient aussi l’emploi européen.'],
                ],
            ],

            'limits' => [
                'eyebrow' => 'Ce qu’il ne fait pas',
                'title'   => 'Les limites, dites clairement',
                'items'   => [
                    'Il n’égalise pas les revenus ni les patrimoines au-dessus du plancher : les écarts restent.',
                    'Il ne remplace ni l’école, ni la santé publique, ni les services publics.',
                    'Il peut faire monter certains prix, d’abord les loyers, si l’offre ne suit pas.',
                    'C’est une proposition à chiffrer, à soumettre au droit et à expérimenter, pas un dispositif existant.',
                ],
            ],

            'cta' => [
                'title' => 'Comment ça marche ?',
                'body'  => 'Le montant, le circuit de l’EuroE et le coût sont détaillés sur la page du Civitalisme.',
            ],

            'sources' => 'Sources : Insee Première n° 2063 (juillet 2025), pauvreté monétaire en 2023, France métropolitaine, seuil à 60 % du niveau de vie médian ; Insee, enquête Histoire de vie et Patrimoine 2020-2021 et « En vingt ans, les inégalités de patrimoine se sont accrues » (2024) ; DREES, Études et Résultats n° 1370 (2026), non-recours au RSA fin 2021 ; Eurostat, personnes en risque de pauvreté ou d’exclusion sociale, 2024.',
        ];
    }

    /**
     * Cadre institutionnel : le détail pour les décideurs, juristes et économistes.
     *
     * @return array<string, mixed>
     */
    public function technicalPage(): array
    {
        return [
            'hero' => [
                'eyebrow' => 'Cadre institutionnel',
                'title'   => 'Comment le Socle Vital Garanti serait mis en œuvre',
                'lead'    => 'La règle de calcul, le circuit de paiement, le coût, les points de droit à valider et les étapes de travail. Document ouvert à la critique.',
            ],

            'nav' => [
                ['href' => '#regle', 'label' => 'La règle'],
                ['href' => '#simulateur-svg', 'label' => 'Simulateur'],
                ['href' => '#circuit', 'label' => 'Le circuit'],
                ['href' => '#cout', 'label' => 'Coût et risques'],
                ['href' => '#droit', 'label' => 'Droit'],
                ['href' => '#dialogue-social', 'label' => 'Dialogue social'],
                ['href' => '#feuille-de-route', 'label' => 'Étapes'],
                ['href' => '#telechargements', 'label' => 'Rapports'],
            ],

            'formula' => [
                'eyebrow' => 'La règle',
                'title'   => 'Formule et paramètres',
                'equation' => 'SVG(h,t) = max { 0 ; Panier(pays,t) × Éq(h) − 70 % × max [ 0 ; Ressources(h,t−1) − Franchise(pays,t) ] }',
                'parameters' => [
                    ['label' => 'Panier vital', 'value' => '120 % du seuil de pauvreté national (60 % du revenu médian), indexé sur les salaires, plancher à 95 % du pouvoir d’achat de l’année précédente. Approximation en attendant des budgets de référence régionaux.'],
                    ['label' => 'Éq(h)', 'value' => '1 pour le premier adulte, 0,5 par adulte en plus, 0,3 par enfant.'],
                    ['label' => 'Franchise', 'value' => '20 % du panier national d’un adulte seul.'],
                    ['label' => 'Taux de retrait', 'value' => '70 % des ressources au-delà de la franchise.'],
                    ['label' => 'Ressources', 'value' => 'Revenus et patrimoine du foyer déclaré, le mois précédent.'],
                    ['label' => 'Seuil de sortie', 'value' => 'Adulte seul : franchise + panier ÷ 0,7, soit environ 1,63 fois le panier.'],
                ],
                'countries' => $this->countryRows(),
                'source' => $this->countrySource(),
            ],

            'circuit' => [
                'eyebrow' => 'Le circuit',
                'title'   => 'Sept étapes chaque mois',
                'lead'    => 'L’Agence calcule et émet, les banques distribuent et convertissent. Les EuroE circulent entre entreprises européennes, puis reviennent par les impôts ou sont convertis.',
                'steps'   => [
                    ['title' => 'Calcul', 'body' => 'L’Agence établit les droits à partir des données fiscales et sociales du mois précédent.'],
                    ['title' => 'Émission', 'body' => 'L’Agence, publique, contrôlée et traçable, émet les EuroE ; les banques créditent les comptes le 1er du mois.'],
                    ['title' => 'Dépense', 'body' => 'Le bénéficiaire paie chez un prestataire agréé, par des rails européens (TIPS, TARGET, Wero). Le code-barres indique l’éligibilité.'],
                    ['title' => 'Circulation', 'body' => 'Le prestataire règle ses fournisseurs européens en EuroE ; les salariés volontaires peuvent recevoir une part de leur salaire en EuroE.'],
                    ['title' => 'Retour', 'body' => 'Impôts et cotisations sont payables en EuroE ; l’Agence les reverse le mois suivant.'],
                    ['title' => 'Conversion', 'body' => 'Une entreprise peut convertir ses EuroE en euros auprès de sa banque. La conversion est financée par le budget ; les EuroE convertis sont détruits.'],
                    ['title' => 'Expiration', 'body' => 'Le solde non dépensé des foyers disparaît en fin de mois, puis le droit est recalculé. Les entreprises gardent leurs EuroE.'],
                ],
                'details' => [
                    [
                        'title' => 'La plateforme et la protection des données',
                        'items' => [
                            'Identité : portefeuille européen d’identité numérique, preuve de résidence et de situation familiale.',
                            'Registre traçable à accès contrôlé : chaque EuroE est suivi de l’émission à la conversion, pour empêcher les détournements.',
                            'Seule l’Agence traite les données personnelles ; les banques n’accèdent pas au calcul.',
                            'Contrôle : Cour des comptes européenne, autorités nationales, tableaux de bord publics en données agrégées.',
                        ],
                    ],
                    [
                        'title' => 'La Charte SVG : où l’EuroE est accepté',
                        'items' => [
                            'Logement : loyer et charges de la résidence principale.',
                            'Deux critères cumulés : un besoin essentiel, et un produit ou service fabriqué dans l’Union, régions ultrapériphériques comprises (Guadeloupe, Martinique, La Réunion…).',
                            'Alimentation : produits de première nécessité produits dans l’Union, hors alcool et tabac.',
                            'Énergie : électricité, gaz et chaleur de la résidence principale.',
                            'Transport : transports publics, mobilités actives, voiture électrique fabriquée en Europe et son entretien. Carburant exclu.',
                            'Assurance : auprès d’un assureur établi en Europe.',
                            'Santé : soins et produits reconnus par les systèmes de santé.',
                            'Éducation : scolarité et formation professionnelle certifiée.',
                            'Téléphone et internet.',
                            'Exclus : luxe, jeux d’argent, épargne, retrait et transfert. La liste serait publique, révisée chaque année et lisible dans le code-barres.',
                        ],
                    ],
                    [
                        'title' => 'Différence avec l’euro numérique de la BCE',
                        'items' => [
                            'Le projet d’euro numérique vise un moyen de paiement général, pour tous les achats.',
                            'Le CDC vise un droit social : réservé aux bénéficiaires, aux dépenses essentielles et aux prestataires agréés, avec expiration mensuelle.',
                            'Les deux pourraient partager des infrastructures ; rien de tel n’est prévu par les institutions aujourd’hui.',
                        ],
                    ],
                ],
            ],

            'cost' => [
                'eyebrow' => 'Coût et risques',
                'title'   => 'Premier chiffrage dans quatre pays',
                'lead'    => 'En milliards d’euros par an. Le coût réel est la conversion des EuroE en euros ; les impôts payés en EuroE reviennent à l’Agence sans coût. Aucun total pour l’Union n’est avancé à ce stade.',
                'rows' => $this->costRows(),
                'tableNote' => $this->costNote(),
                'method' => $this->costMethod(),
                'risks' => [
                    ['title' => 'Part convertie', 'body' => 'En France, 102 à 134 Md€ de conversions par an, selon la part des salaires versée en EuroE (50 % à 0 %). Données de 2015 à 2024, à actualiser.'],
                    ['title' => 'Recettes en euros', 'body' => 'Les impôts payés en EuroE ne financent plus les services publics en euros : environ 50 Md€ par an en France. L’impôt sur le patrimoine immobilier et la taxe sur les conversions en devises étrangères doivent être chiffrés.'],
                    ['title' => 'Monnaie et prix', 'body' => 'Une monnaie émise par l’Agence et qui circule entre entreprises augmente la masse monétaire : risque d’inflation, surtout sur le logement et l’énergie.'],
                    ['title' => 'Perdants du remplacement', 'body' => 'Sans lien avec l’ancien salaire, le socle couvre moins bien certains foyers que l’assurance chômage.'],
                    ['title' => 'Transition des retraites', 'body' => 'Ramener progressivement le départ à 60 ans a un coût, à chiffrer.'],
                    ['title' => 'Prix', 'body' => 'La demande se concentre sur des biens essentiels, dont les loyers.'],
                    ['title' => 'Travail', 'body' => 'Un taux de retrait de 70 % est élevé ; ses effets sur l’emploi restent à modéliser.'],
                    ['title' => 'Usage et fraude', 'body' => 'Dépenses exceptionnelles, commerces hybrides et contrôle des prestataires agréés.'],
                    ['title' => 'Acceptabilité', 'body' => 'Remplacer des droits existants et transférer des compétences à l’échelon européen est politiquement difficile.'],
                ],
            ],

            'legal' => [
                'eyebrow' => 'Droit',
                'title'   => 'Les points à faire valider',
                'lead'    => 'Aucune conformité n’est établie à ce stade. Ces questions demandent un avis juridique indépendant.',
                'points' => [
                    ['title' => 'Une monnaie émise par une agence', 'body' => 'Dans la zone euro, la politique monétaire est une compétence exclusive de l’Union (article 3 TFUE), confiée à la BCE (article 127). Qu’une agence émette une monnaie convertible à parité est la question la plus sensible. Hors zone euro, une monnaie équivalente serait émise (CzkE en Tchéquie), ou l’EuroE y fonctionnerait de la même manière.'],
                    ['title' => 'Coopération renforcée', 'body' => 'L’article 20 TUE permet à au moins neuf États d’avancer ensemble, mais pas dans les compétences exclusives de l’Union, dont la politique monétaire de la zone euro.'],
                    ['title' => 'Compétences sociales et fiscales', 'body' => 'La protection sociale et l’impôt relèvent largement des États. Il faut une base légale pour l’Agence, pour le droit au socle et pour accepter les impôts et cotisations en EuroE.'],
                    ['title' => 'Données et algorithmes', 'body' => 'RGPD et règlement européen sur l’IA : minimisation, droit de contester un calcul, qualification du système.'],
                    ['title' => 'Paiements', 'body' => 'Statut de l’EuroE et du compte au regard des règles sur les services de paiement, les crypto-actifs (MiCA) et la résilience numérique (DORA).'],
                ],
                'pathTitle' => 'Chemin envisagé, à confirmer',
                'path' => [
                    'Une initiative citoyenne européenne (article 11 TUE) : un million de signatures dans au moins sept États pour demander à la Commission d’examiner le sujet.',
                    'Un pilote entre États volontaires, si une base légale le permet.',
                    'Une généralisation, qui pourrait exiger une révision des traités (article 48 TUE).',
                ],
            ],

            'social' => [
                'eyebrow' => 'Dialogue social',
                'title'   => 'Le socle ne doit pas faire baisser les salaires',
                'lead'    => 'C’est la première objection à traiter avec les syndicats et les employeurs.',
                'guardrails' => [
                    ['title' => 'Salaires protégés', 'body' => 'Salaire minimum et minima de branche restent inchangés.'],
                    ['title' => 'Conventions collectives maintenues', 'body' => 'Elles continuent de fixer les grilles et les conditions de travail.'],
                    ['title' => 'Compensation partielle', 'body' => 'Le socle ne compense au plus que 70 % d’une baisse de salaire.'],
                    ['title' => 'Versement indépendant de l’employeur', 'body' => 'L’employeur ne voit pas le montant reçu. Les effets indirects sur les salaires restent à étudier.'],
                    ['title' => 'Salaire en EuroE au volontariat', 'body' => 'Aucun salarié n’est obligé d’en recevoir. La part choisie réduit les cotisations et reste convertible en épargne en euros.'],
                ],
                'proposals' => [
                    'Associer les partenaires sociaux dès la consultation.',
                    'Traiter les droits liés aux cotisations, puisque l’assurance chômage serait remplacée.',
                    'Créer un comité paritaire de suivi.',
                    'Négocier la formation et le partage des gains liés à l’automatisation.',
                ],
            ],

            'roadmap' => [
                'eyebrow' => 'Étapes de travail',
                'title'   => 'Avancer par étapes, sans calendrier fixé',
                'lead'    => 'Un ordre de travail, pas un calendrier : chaque étape ne commence que si la précédente a convaincu. Rien n’est engagé par aucune institution.',
                'phases' => [
                    ['year' => 'Étape 1', 'title' => 'Documenter', 'body' => 'Publier la doctrine, ouvrir le simulateur, soumettre le droit et le chiffrage à la critique.'],
                    ['year' => 'Étape 2', 'title' => 'Expérimenter', 'body' => 'Un pilote limité sur quelques territoires volontaires, d’abord pour le logement et l’alimentation. Taille et durée à définir avec les partenaires.'],
                    ['year' => 'Étape 3', 'title' => 'Tester le circuit', 'body' => 'L’EuroE, les commerçants agréés, les impôts locaux en EuroE et la conversion, dans le cadre du pilote, avec un audit de la plateforme.'],
                    ['year' => 'Étape 4', 'title' => 'Décider', 'body' => 'Évaluer les résultats avant toute extension, ou arrêter.'],
                ],
            ],

            'downloads' => [
                'eyebrow' => 'Téléchargements',
                'title' => 'Les 8 rapports thématiques',
                'lead' => 'Les huit rapports thématiques, à jour du modèle du cercle fermé (30 novembre 2026). En cas d’écart, cette page fait foi.',
                'items' => [
                    ['title' => 'Philosophie — IA, travail et dignité', 'href' => '/documents/SVG-Partie-Philosophique.pdf', 'size' => 'PDF'],
                    ['title' => 'Économie — Simulation et financement', 'href' => '/documents/SVG-Partie-Economie.pdf', 'size' => 'PDF'],
                    ['title' => 'Technique — Plateforme CDC', 'href' => '/documents/SVG-Partie-Technique.pdf', 'size' => 'PDF'],
                    ['title' => 'Politique — Gouvernance institutionnelle', 'href' => '/documents/SVG-Partie-Politique.pdf', 'size' => 'PDF'],
                    ['title' => 'Juridique — Base légale et conformité', 'href' => '/documents/SVG-Partie-Juridique.pdf', 'size' => 'PDF'],
                    ['title' => 'Sociologie — Impact social', 'href' => '/documents/SVG-Partie-Sociologie.pdf', 'size' => 'PDF'],
                    ['title' => 'Entrepreneuriat — PME et reconversion', 'href' => '/documents/SVG-Partie-Entrepreneuriale.pdf', 'size' => 'PDF'],
                    ['title' => 'Dialogue social — SVG et partenaires syndicaux', 'href' => '/documents/SVG-Partie-Syndicale.pdf', 'size' => 'PDF'],
                ],
            ],

            'cta' => [
                'eyebrow' => 'Contact',
                'title'   => 'Critiquer ou tester le projet',
                'body'    => 'Parlementaires, chercheurs, juristes, administrations et entreprises : les relectures critiques sont bienvenues.',
            ],
        ];
    }

    /**
     * Vita : projet de logement distinct du SVG, présenté comme une proposition.
     *
     * @return array<string, mixed>
     */
    public function vitaPage(): array
    {
        return [
            'hero' => [
                'eyebrow' => 'Civitalisme · Projet Vita',
                'title'   => 'Des bâtiments vides transformés en logements',
                'lead'    => 'Vita propose de réhabiliter des bâtiments inoccupés, avec des exigences écologiques, pour loger des personnes sans domicile et les accompagner. C’est un projet à construire, distinct du Socle Vital Garanti.',
            ],

            'concept' => [
                'eyebrow' => 'L’idée',
                'title'   => 'Réhabiliter plutôt que construire',
                'pillars' => [
                    ['title' => 'Des bâtiments inoccupés', 'body' => 'Bureaux, immeubles ou locaux vacants, mis à disposition ou achetés avec les communes et les propriétaires.'],
                    ['title' => 'Une rénovation sobre', 'body' => 'Isolation renforcée, matériaux biosourcés et énergie solaire quand le site s’y prête.'],
                    ['title' => 'Un vrai chez-soi', 'body' => 'Un logement individuel et des espaces partagés, pas un dortoir.'],
                    ['title' => 'Un accompagnement', 'body' => 'Avec une association : accès aux droits, santé, formation et emploi.'],
                ],
            ],

            'process' => [
                'eyebrow' => 'Les étapes',
                'title'   => 'Du bâtiment vide à l’accueil',
                'lead'    => 'Objectif visé : environ 18 mois, à vérifier site par site.',
                'steps'   => [
                    ['title' => 'Trouver le site', 'body' => 'Avec la collectivité : état du bâtiment, droit, besoins locaux.'],
                    ['title' => 'Monter le projet', 'body' => 'Convention, bail de longue durée ou achat, puis plan de financement.'],
                    ['title' => 'Rénover', 'body' => 'Travaux, avec une place pour les chantiers d’insertion.'],
                    ['title' => 'Accueillir', 'body' => 'Attribution avec les services d’hébergement et d’orientation, priorité aux personnes à la rue.'],
                    ['title' => 'Accompagner', 'body' => 'Loyer très faible ou nul selon la situation, et préparation de la suite avec chaque résident.'],
                ],
            ],

            'open' => [
                'eyebrow' => 'Où en est le projet',
                'title'   => 'Ce qui reste à démontrer',
                'items'   => [
                    'Le coût de réhabilitation et le coût par nuit, comparés à l’hébergement d’urgence.',
                    'Les financements réellement mobilisables : Agence nationale de l’habitat, fonds européens, Action Logement, collectivités, financement solidaire.',
                    'Le cadre juridique de chaque site et les règles d’attribution.',
                    'Les résultats attendus, à mesurer sur un premier site pilote. La démarche « Logement d’abord » est une source d’inspiration à documenter.',
                ],
            ],

            'cta' => [
                'title'   => 'Participer à Vita',
                'body'    => 'Collectivités, propriétaires, associations, financeurs et architectes : le projet cherche des partenaires.',
            ],
        ];
    }

    /** @return list<array<string, string>> */
    private function countryRows(): array
    {
        return [
            ['name' => 'Allemagne', 'threshold' => '1 381 €', 'basket' => '≈ 1 660 €', 'allowance' => '≈ 330 €', 'exit' => '≈ 2 700 €'],
            ['name' => 'France', 'threshold' => '1 278 €', 'basket' => '≈ 1 530 €', 'allowance' => '≈ 305 €', 'exit' => '≈ 2 500 €'],
            ['name' => 'Tchéquie', 'threshold' => '19 090 Kč (≈ 780 €)', 'basket' => '≈ 935 €', 'allowance' => '≈ 185 €', 'exit' => '≈ 1 520 €'],
            ['name' => 'Bulgarie', 'threshold' => '443 €', 'basket' => '≈ 530 €', 'allowance' => '≈ 105 €', 'exit' => '≈ 870 €'],
        ];
    }

    private function countrySource(): string
    {
        return 'Seuil de sortie : niveau de ressources à partir duquel le complément tombe à zéro. Seuils de pauvreté officiels (Eurostat, ČSÚ, NSI) : enquête 2024 pour l’Allemagne et la France, 2025 pour la Tchéquie et la Bulgarie. Environ 24,5 Kč pour 1 €.';
    }

    /** @return list<array<string, string>> */
    private function costRows(): array
    {
        // Conversions = EuroE émis × part convertie (v = 50 % / 25 % / 0 % des revenus nets versés en EuroE).
        // Solde = aides remplacées − conversions − impôts perdus en euros (taux de prélèvements × 92 % × aides).
        // PIB implicite : FR 2 990, DE 4 590, CZ 348, BG 114 Md€.
        return [
            ['name' => 'Allemagne', 'gross' => '≈ 335', 'grossPct' => '7,3 %', 'range' => '164 à 211', 'central' => '≈ 191', 'centralPct' => '4,2 %', 'replaced' => '≈ 160', 'net' => '≈ − 90'],
            ['name' => 'France', 'gross' => '≈ 230', 'grossPct' => '7,7 %', 'range' => '102 à 134', 'central' => '≈ 120', 'centralPct' => '4,0 %', 'replaced' => '≈ 120', 'net' => '≈ − 50'],
            ['name' => 'Tchéquie', 'gross' => '≈ 24', 'grossPct' => '6,9 %', 'range' => '13 à 16,5', 'central' => '≈ 15', 'centralPct' => '4,4 %', 'replaced' => '≈ 7', 'net' => '≈ − 10'],
            ['name' => 'Bulgarie', 'gross' => '≈ 8', 'grossPct' => '7,0 %', 'range' => '4,7 à 5,8', 'central' => '≈ 5,3', 'centralPct' => '4,7 %', 'replaced' => '≈ 1,3', 'net' => '≈ − 4,4'],
        ];
    }

    private function costNote(): string
    {
        return 'En milliards d’euros par an ; pourcentages du PIB 2025. EuroE émis : chiffrage du complément versé aux foyers. Convertis en euros : EuroE émis × part convertie, de 50 % à 0 % des salaires et bénéfices versés en EuroE, 25 % en hypothèse centrale. Solde : aides remplacées, moins les conversions, moins les impôts encaissés en EuroE au lieu d’euros. Aides remplacées : ordres de grandeur du document de travail pour la France ; pour les trois autres pays, prestations en espèces Eurostat (SESPROS 2024) de chômage, d’exclusion sociale et de famille, plus l’ensemble de l’aide au logement.';
    }

    /** @return list<string> */
    private function costMethod(): array
    {
        return [
            'Nombre d’adultes × 60 % sous le seuil de sortie × complément moyen égal à 40 % du panier × 12 mois. Adultes : environ 52 millions en France ; Eurostat au 1er janvier 2025 pour les autres pays (69,6 M, 8,8 M et 5,3 M).',
            'Les 60 % et les 40 % sont des hypothèses, identiques dans les quatre pays. Il faut les données de revenus par décile pour les remplacer par des mesures.',
            'La taille des foyers n’est pas modélisée : chaque adulte est compté avec un panier entier et les enfants ne sont pas comptés.',
            'Part convertie : sur 1 EuroE dépensé, ≈ 8 % d’importations hors Union (contenu importé d’un panier essentiel, Insee Première n° 1756, données 2015, × part hors Union des importations, douanes 2024), puis les prélèvements obligatoires au taux national (Eurostat 2024 : 45,3 % en France, 40,3 % en Allemagne, 30,5 % en Bulgarie ; 34,0 % en Tchéquie en 2023), le reste en salaires et bénéfices nets.',
            'Les impôts payés en EuroE reviennent à l’Agence. Les importations et les revenus versés en euros sont convertis. La part des revenus versée en EuroE est redépensée et repasse dans le cercle.',
            'Impôts perdus en euros : les dépenses autrefois payées par les aides en euros rapportaient des impôts en euros ; payées en EuroE, elles rapportent des impôts en EuroE.',
            'Non compris : impôt sur le patrimoine immobilier et taxe sur les conversions en devises étrangères, baisse des cotisations sur les salaires en EuroE, retraites et retour progressif à 60 ans, compléments handicap, aide aux entreprises, effets de comportement, effets sur les prix, retours de TVA et d’activité.',
        ];
    }
}
