<?php

namespace App\Content;

/**
 * Provides the structured content arrays consumed by the Civitalisme Twig templates.
 *
 * Both public pages (grand public + cadre institutionnel) are data-driven rather than
 * database-backed, which keeps them fast, version-controllable and editable without
 * touching the admin or running migrations.
 *
 * Content is derived from the project documents in /public/documents/:
 *  - SVG-Partie-Philosophique.pdf   (IA, travail et dignite)
 *  - SVG-Partie-Economie.pdf        (simulation et financement)
 *  - SVG-Partie-Technique.pdf       (plateforme web3 CDC)
 *  - SVG-Partie-Politique.pdf       (gouvernance et cadre institutionnel)
 *  - SVG-Partie-Juridique.pdf       (base legale et conformite)
 *  - SVG-Partie-Sociologie.pdf      (impact social et dignite)
 *  - SVG-Partie-Entrepreneuriale.pdf (PME, reconversion, impact sectoriel)
 *  - SVG-Partie-Syndicale.pdf       (dialogue social, conventions collectives, nouveau role syndical)
 *
 * Sections in publicPage()
 * -------------------------
 *  hero         - Accroche : pourquoi le Civitalisme existe
 *  heroPanel    - 3 idees cles a retenir
 *  problem      - Le diagnostic : IA, emploi et circuit brise
 *  financing    - Comment l\'argent est cree et comment le CDC s\'insere
 *  howItWorks   - 5 questions simples
 *  usage        - A quoi sert le CDC au quotidien
 *  work         - Pourquoi le travail reste essentiel
 *  business     - Impact pour les entreprises et les PME
 *  caseStudy    - 4 profils concrets
 *  privacy      - Protection des donnees
 *  faq          - Objections et reponses
 *  conclusion   - Phrase de synthese
 *
 * Sections in technicalPage()
 * ----------------------------
 *  hero          - Cadrage institutionnel
 *  executive     - Synthese executive + 8 rapports documentaires
 *  doctrine      - Double circuit de depenses (euro / CDC)
 *  architecture  - Plateforme CDC (8 couches + cycle de vie)
 *  formula       - Formule SVG et parametres
 *  legal         - Conformite AI Act / RGPD / DSP2 / MiCA / DORA + risques
 *  roadmap       - Quatre phases 2026-2029
 *  downloads     - Telechargement des 8 rapports PDF
 *  cta           - Contact institutionnel
 */
final class CivitalismeContentProvider
{
    /**
     * Content for the grand-public (citizen-facing) page.
     *
     * Terminology: Civitalisme = think tank umbrella. Socle Vital Garanti (SVG) = the policy.
     * CDC (Compte de Dépenses Conditionnées) = the account. EuroE = the earmarked money it holds.
     *
     * Parameters (version of 28 November 2026):
     *   SVG = household basket − 70 % × max(0, resources − allowance), never negative
     *   basket    = 120 % of the national poverty threshold, wage-indexed, 95 % purchasing-power floor
     *   allowance = 20 % of the national single-adult basket
     *   household = 1 / +0.5 per extra adult / +0.3 per child
     * Worked examples use France: basket 1 530 €, allowance 306 €.
     *
     * @return array<string, mixed>
     */
    public function publicPage(): array
    {
        return [
            'hero' => [
                'eyebrow'  => 'Civitalisme — Le projet en 3 minutes',
                'title'    => 'Et si personne ne pouvait plus tomber ?',
                'subtitle' => 'Le Socle Vital Garanti : un droit automatique aux besoins essentiels',
                'lead'     => 'Chaque mois, si vos ressources ne suffisent pas pour vivre dignement, un complément est calculé et versé automatiquement sur un compte dédié aux dépenses du quotidien. Pas de formulaire, pas de dossier.',
                'stats'    => [
                    ['value' => '93 M', 'label' => 'd’Européens en risque de pauvreté ou d’exclusion sociale'],
                    ['value' => '40 %', 'label' => 'des emplois exposés à l’automatisation'],
                    ['value' => '0',    'label' => 'formulaire à remplir'],
                ],
            ],

            'nav' => [
                ['href' => '#calcul', 'label' => 'Le calcul'],
                ['href' => '#changements', 'label' => 'Ce qui change'],
                ['href' => '#cout', 'label' => 'Le coût'],
                ['href' => '#circuit', 'label' => 'Le circuit'],
                ['href' => '#questions', 'label' => 'Questions'],
            ],

            'brief' => [
                'eyebrow' => 'L’essentiel en 30 secondes',
                'title'   => 'Quatre idées à retenir',
                'note'    => 'Deux mots suffisent : le <strong>CDC</strong> est votre compte, l’<strong>EuroE</strong> est la monnaie qu’il contient.',
                'steps'   => [
                    ['title' => 'Calculé sans rien demander', 'body' => 'Une agence publique européenne compare chaque mois vos ressources au panier vital de votre foyer. S’il manque quelque chose, un complément vous est dû.'],
                    ['title' => 'Versé sur un compte dédié', 'body' => 'Le Compte de Dépenses Conditionnées (CDC) reçoit ce complément en EuroE, une monnaie fléchée. Sa carte ressemble à n’importe quelle carte bancaire.'],
                    ['title' => 'Dépensé pour le quotidien', 'body' => 'Loyer, courses, énergie, transport, pharmacie, téléphone : dans tout le réseau agréé, sans que personne ne voie la différence.'],
                    ['title' => 'Mensuel, jamais stocké', 'body' => 'L’EuroE ne se retire pas en liquide et ne s’épargne pas. Le solde non dépensé expire et le droit est recalculé.'],
                ],
            ],

            'problem' => [
                'anchor'  => 'probleme',
                'eyebrow' => 'Pourquoi maintenant',
                'title'   => 'L’IA change tout. Pas que pour les autres.',
                'lead'    => 'L’automatisation touche des métiers qu’on croyait protégés. Les revenus deviennent plus instables, les protections plus difficiles à activer.',
                'cards'   => [
                    ['stat' => '40 %', 'title' => 'des emplois européens exposés à l’automatisation', 'body' => 'Comptabilité, logistique, conseil, rédaction : ce ne sont plus seulement les usines qui sont concernées.'],
                    ['stat' => '61 %', 'title' => 'des ménages modestes peinent à boucler leurs fins de mois', 'body' => 'Temps partiels subis, missions courtes, transitions non choisies : la précarité s’installe aussi chez des actifs.'],
                    ['stat' => '93 M', 'title' => 'de personnes en risque de pauvreté ou d’exclusion', 'body' => 'Une facture imprévue, une perte d’heures, une séparation — et un foyer bascule. Le système actuel est pensé pour les situations stables.'],
                ],
            ],

            'solution' => [
                'eyebrow' => 'Le calcul',
                'title'   => 'Une seule formule',
                'lead'    => 'Le complément comble une partie de l’écart entre ce qu’il faut pour vivre et ce que le foyer a déjà. Si le résultat est négatif, rien n’est versé.',
                'formula' => 'SVG = Panier vital du foyer − 70 % × (Ressources − Franchise)',
                'parameters' => [
                    ['value' => '120 %', 'title' => 'Panier vital', 'body' => '120 % du seuil de pauvreté national (60 % du revenu médian), en attendant de vrais budgets de référence par région. Il suit les salaires, avec un plancher : au moins 95 % du pouvoir d’achat de l’année précédente.'],
                    ['value' => '20 %', 'title' => 'Franchise', 'body' => 'La part de vos ressources qui ne réduit rien : 20 % du panier de votre pays, soit environ 305 € en France et 105 € en Bulgarie.'],
                    ['value' => '70 %', 'title' => 'Taux de retrait', 'body' => 'Au-delà de la franchise, chaque euro gagné retire 70 centimes au complément. Il vous reste toujours 30 centimes de plus.'],
                ],
                'household' => [
                    'title' => 'Le panier suit la taille du foyer',
                    'rule'  => '1 pour le premier adulte, + 0,5 par adulte en plus, + 0,3 par enfant.',
                    'examples' => [
                        ['label' => 'Adulte seul', 'factor' => '× 1', 'amount' => '1 530 €'],
                        ['label' => 'Couple', 'factor' => '× 1,5', 'amount' => '2 295 €'],
                        ['label' => 'Un adulte, deux enfants', 'factor' => '× 1,6', 'amount' => '2 448 €'],
                        ['label' => 'Couple, deux enfants', 'factor' => '× 2,1', 'amount' => '3 213 €'],
                    ],
                    'caption' => 'Panier vital mensuel, exemple de la France.',
                ],
                'needs' => ['Logement', 'Alimentation', 'Énergie', 'Transport', 'Santé', 'Éducation', 'Téléphone & internet'],
            ],

            'countries' => [
                'title' => 'Quatre pays, une même règle',
                'lead'  => 'Montants mensuels pour un adulte seul. Le seuil de sortie est le niveau de ressources à partir duquel le complément tombe à zéro.',
                'rows'  => [
                    ['name' => 'Allemagne', 'threshold' => '1 381 €', 'basket' => '≈ 1 660 €', 'allowance' => '≈ 330 €', 'exit' => '≈ 2 700 €'],
                    ['name' => 'France', 'threshold' => '1 278 €', 'basket' => '≈ 1 530 €', 'allowance' => '≈ 305 €', 'exit' => '≈ 2 500 €'],
                    ['name' => 'Tchéquie', 'threshold' => '19 090 Kč (≈ 780 €)', 'basket' => '≈ 935 €', 'allowance' => '≈ 185 €', 'exit' => '≈ 1 520 €'],
                    ['name' => 'Bulgarie', 'threshold' => '443 €', 'basket' => '≈ 530 €', 'allowance' => '≈ 105 €', 'exit' => '≈ 870 €'],
                ],
                'source' => 'Seuils de pauvreté officiels (Eurostat, ČSÚ, NSI) : enquête 2024 pour l’Allemagne et la France, 2025 pour la Tchéquie et la Bulgarie. Conversion indicative d’environ 24,5 Kč pour 1 €.',
            ],

            'workIncentive' => [
                'eyebrow' => 'Et si je travaille ?',
                'title'   => 'Gagner plus augmente toujours le revenu total',
                'lead'    => 'Le complément diminue quand le salaire augmente, mais moins vite que le salaire ne monte.',
                'chart'   => [
                    'caption' => 'France, adulte seul : panier de 1 530 €, franchise de 306 €. Montants mensuels.',
                    'bars'    => [
                        ['label' => 'Sans revenu', 'work' => 0, 'svg' => 1530],
                        ['label' => 'Mi-temps à 850 €', 'work' => 850, 'svg' => 1149],
                        ['label' => 'Temps plein à 1 700 €', 'work' => 1700, 'svg' => 554],
                    ],
                ],
                'note' => 'Entre « sans revenu » et le temps plein : + 724 € par mois. Le complément s’éteint vers 2 500 € de ressources. Le gain net reste modeste : sur 100 € gagnés au-delà de la franchise, il en reste 30.',
            ],

            'changes' => [
                'eyebrow' => 'Ce qui change',
                'title'   => 'Le SVG remplace, il ne s’empile pas',
                'lead'    => 'Une partie de la protection actuelle est remplacée par un droit unique. Voici ce qui change, quand, et ce qui reste.',
                'groups'  => [
                    ['status' => 'now', 'label' => 'Remplacé dès le départ', 'items' => ['Assurance chômage', 'Minima sociaux', 'Prime d’activité', 'Aides au logement', 'Prestations familiales']],
                    ['status' => 'later', 'label' => 'Remplacé progressivement', 'items' => ['Retraites, génération par génération, à partir des personnes nées dans les années 1980', 'Avec, en complément, une épargne retraite d’entreprise']],
                    ['status' => 'apart', 'label' => 'Traité à part', 'items' => ['Handicap : des compléments dédiés, calculés selon les besoins, en plus du SVG', 'Aide aux entreprises en difficulté (une partie des salaires payée en monnaie fléchée) : à modéliser séparément']],
                    ['status' => 'same', 'label' => 'Inchangé', 'items' => ['Salaires et salaire minimum', 'Conventions collectives', 'Retraites des générations non concernées par la transition', 'Euro classique, épargne, propriété et marché']],
                ],
                'warning' => '<strong>Point important :</strong> l’assurance chômage actuelle dépend de l’ancien salaire, pas le SVG. Une personne qui perd un emploi bien payé peut toucher nettement moins qu’aujourd’hui.',
            ],

            'cost' => [
                'eyebrow' => 'Le coût',
                'title'   => 'Ce n’est pas gratuit, et l’ordre de grandeur est élevé',
                'lead'    => 'Premier modèle, volontairement simple. En France, le SVG distribuerait environ 8 % du PIB, dont la moitié environ est compensée par les dispositifs qu’il remplace.',
                'highlight' => [
                    ['value' => '≈ 230 Md€', 'label' => 'Coût brut par an', 'detail' => '≈ 8 % du PIB'],
                    ['value' => '≈ 120 Md€', 'label' => 'Dispositifs remplacés', 'detail' => 'chômage 45 · minima et prime d’activité 25 · logement 15 · famille 35'],
                    ['value' => '≈ 110 Md€', 'label' => 'Coût net par an', 'detail' => '≈ 4 % du PIB', 'accent' => true],
                ],
                'rows' => [
                    ['name' => 'Allemagne', 'gross' => '≈ 335', 'grossPct' => '7,3 %', 'replaced' => '≈ 160', 'net' => '≈ 175', 'netPct' => '3,8 %'],
                    ['name' => 'France', 'gross' => '≈ 230', 'grossPct' => '7,7 %', 'replaced' => '≈ 120', 'net' => '≈ 110', 'netPct' => '3,7 %'],
                    ['name' => 'Tchéquie', 'gross' => '≈ 24', 'grossPct' => '6,9 %', 'replaced' => '≈ 7', 'net' => '≈ 17', 'netPct' => '4,9 %'],
                    ['name' => 'Bulgarie', 'gross' => '≈ 8', 'grossPct' => '7,0 %', 'replaced' => '≈ 1,3', 'net' => '≈ 7', 'netPct' => '5,9 %'],
                ],
                'tableNote' => 'En milliards d’euros par an ; pourcentages du PIB 2025. Dispositifs remplacés : ordres de grandeur du document de travail pour la France ; pour les trois autres pays, prestations en espèces Eurostat (SESPROS 2024) de chômage, d’exclusion sociale et de famille, plus l’ensemble de l’aide au logement. La même source donnerait environ 130 Md€ pour la France, soit un net proche de 100 Md€.',
                'reading' => 'Là où les prestations actuelles sont plus faibles par rapport à l’économie (Tchéquie, Bulgarie), le coût net pèse davantage.',
                'method' => [
                    'Nombre d’adultes × 60 % sous le seuil de sortie × complément moyen égal à 40 % du panier × 12 mois. Adultes : environ 52 millions en France ; Eurostat au 1er janvier 2025 pour les autres pays (69,6 M, 8,8 M et 5,3 M).',
                    'Les 60 % et les 40 % sont des hypothèses, identiques dans les quatre pays. Il faut les données de revenus par décile pour les remplacer par des mesures.',
                    'La taille des foyers n’est pas modélisée : chaque adulte est compté avec un panier entier et les enfants ne sont pas comptés.',
                    'Non compris : retraites et transition entre générations, compléments handicap, aide aux entreprises, effets de comportement, effets sur les prix, retours de TVA et d’activité.',
                ],
                'indexation' => 'Indexé sur les salaires, le coût reste à peu près stable en part du PIB tant que salaires, prix et PIB avancent ensemble. Le risque : des salaires en retard sur les prix. Le plancher à 95 % protège les bénéficiaires, et peut alors coûter davantage.',
            ],

            'howItWorks' => [
                'eyebrow' => 'Le circuit',
                'title'   => 'Trois acteurs, aucune démarche',
                'lead'    => 'Chaque institution reste dans son rôle.',
                'steps'   => [
                    ['title' => 'L’Agence calcule', 'body' => 'L’Agence européenne du Socle Vital compare vos ressources au panier vital, à partir des données fiscales et sociales que l’administration possède déjà. Aucune donnée fiscale n’est transmise aux banques.'],
                    ['title' => 'La BCE émet, la banque crédite', 'body' => 'La Banque centrale européenne émet les EuroE à partir de montants agrégés ; elle ne choisit pas les bénéficiaires. Votre banque crédite votre CDC le 1er du mois.'],
                    ['title' => 'Vous payez comme d’habitude', 'body' => 'Le commerçant agréé est payé en EuroE, puis les convertit en euros classiques. La carte CDC passe par des rails de paiement européens (TIPS, TARGET, Wero).'],
                ],
                'flow' => ['Agence', 'BCE', 'Banque', 'Compte CDC', 'Commerçant agréé', 'Euros classiques'],
                'loop' => [
                    'title' => 'Un circuit fléché, pas une dépense qui se finance seule',
                    'body'  => 'La monnaie est fléchée jusqu’au commerçant : elle ne peut être ni retirée, ni épargnée, et elle est dépensée dans le réseau agréé européen. Après conversion, elle redevient un euro comme les autres : la boucle n’est donc pas fermée. La TVA et l’activité générées reviennent en partie vers les finances publiques, mais ce retour n’est pas encore chiffré. Le coût net présenté plus haut reste à financer.',
                ],
            ],

            'beforeAfter' => [
                'eyebrow' => 'Concrètement',
                'title'   => 'Le même mois, deux fonctionnements',
                'lead'    => 'Marie, 34 ans, élève seule deux enfants en France. Son salaire net passe de 1 370 € à 940 € (exemple sans autre ressource).',
                'without' => [
                    'label'  => 'Aujourd’hui',
                    'points' => [
                        'Plusieurs aides existent, avec des règles et des calendriers différents.',
                        'Il faut les connaître, les demander et déclarer le changement.',
                        'Une partie des personnes éligibles n’y recourt pas.',
                        'Les ajustements peuvent arriver avec des semaines de décalage.',
                    ],
                ],
                'with' => [
                    'label'  => 'Avec le SVG',
                    'points' => [
                        'Son panier de foyer est de 2 448 €.',
                        'Son complément passe d’environ 1 700 € à 2 000 € en EuroE le mois suivant, sans démarche.',
                        'Il remplace les prestations familiales, la prime d’activité et les aides au logement : les deux montants ne s’additionnent pas.',
                        'Salaire et complément passent d’environ 3 070 € à 2 940 € : elle absorbe 30 % de la baisse.',
                    ],
                ],
            ],

            'personas' => [
                'eyebrow' => 'Pour qui ?',
                'title'   => 'Quatre situations, la même règle',
                'lead'    => 'Exemples illustratifs en France, calculés avec la formule ci-dessus. La seule ressource est celle indiquée.',
                'cards'   => [
                    ['name' => 'Marie, 34 ans', 'situation' => 'Seule avec deux enfants · salaire 940 €', 'amount' => '≈ 2 000 €', 'body' => 'Après la baisse de ses heures, le complément remonte dès le mois suivant.'],
                    ['name' => 'Lucas, 22 ans', 'situation' => 'En reconversion · job à 600 €', 'amount' => '≈ 1 320 €', 'body' => 'Il peut se former sans choisir entre loyer et cours. Les conditions d’accès pendant les études restent à préciser.'],
                    ['name' => 'Nadia, 52 ans', 'situation' => 'Indépendante · 900 € ce mois-ci', 'amount' => '≈ 1 110 €', 'body' => 'Quand son activité varie, le complément suit, sans nouvelle demande.'],
                    ['name' => 'Thomas, 45 ans', 'situation' => 'Passé à temps partiel · 1 600 €', 'amount' => '≈ 620 €', 'body' => 'Son atelier s’automatise. Le complément amortit la transition pendant qu’il se forme.'],
                ],
            ],

            'honest' => [
                'eyebrow' => 'Transparence',
                'title'   => 'Ce que le SVG apporte, ce qu’on assume',
                'lead'    => 'Un projet crédible expose ses limites autant que ses promesses.',
                'pros'    => [
                    ['title' => 'Moins de non-recours', 'body' => 'Le droit est calculé automatiquement : il ne dépend plus d’une demande.'],
                    ['title' => 'Un plancher lisible', 'body' => 'Licenciement, reconversion, séparation : la même règle s’applique, dès le mois suivant.'],
                    ['title' => 'Le travail reste gagnant', 'body' => 'Dans la formule du SVG, un euro gagné en plus augmente toujours les ressources totales.'],
                    ['title' => 'Une carte ordinaire', 'body' => 'Aucun guichet, aucune étiquette visible en caisse.'],
                ],
                'cons'    => [
                    ['title' => 'Un coût élevé', 'body' => 'Environ 4 % du PIB en net pour la France, hors retraites et handicap, et environ 8 % en brut.'],
                    ['title' => 'Des perdants possibles', 'body' => 'Le chômage et les aides actuelles sont remplacés. Certaines situations, notamment après un salaire élevé, seraient moins bien couvertes qu’aujourd’hui.'],
                    ['title' => 'Une transition longue des retraites', 'body' => 'Pendant environ 25 ans, il faudrait financer à la fois les pensions actuelles et la montée en charge du SVG.'],
                    ['title' => 'Un taux de retrait élevé', 'body' => 'Garder 30 centimes sur un euro peut peser sur le choix de travailler plus. L’effet est débattu et reste à modéliser.'],
                    ['title' => 'Des frontières à tracer', 'body' => 'L’expiration mensuelle complique les grosses dépenses, et la liste des commerces agréés créera des cas limites.'],
                ],
            ],

            'faq' => [
                'eyebrow' => 'Vos questions',
                'title'   => 'Ce qu’on nous demande le plus souvent',
                'items'   => [
                    ['q' => 'C’est un revenu universel ?', 'a' => 'Non. Le montant dépend des ressources et de la composition du foyer, et il tombe à zéro au-delà du seuil de sortie. Il est versé en monnaie fléchée, qui expire en fin de mois.'],
                    ['q' => 'Et mes aides actuelles, le chômage, la CAF ?', 'a' => 'Dans le modèle, l’assurance chômage et les aides sociales (minima sociaux, aides au logement, prime d’activité, prestations familiales) sont remplacées par le SVG. Elles ne s’additionnent pas avec lui. Selon la situation, le total peut être plus haut ou plus bas qu’aujourd’hui.'],
                    ['q' => 'Et ma retraite ?', 'a' => 'La bascule est progressive et concerne les générations nées à partir des années 1980, avec une épargne retraite d’entreprise en complément. Les modalités et le financement de la période de transition restent à chiffrer.'],
                    ['q' => 'Et en cas de handicap ?', 'a' => 'Le SVG ne couvre pas les besoins spécifiques liés au handicap : ils font l’objet de compléments à part, calculés selon les besoins.'],
                    ['q' => 'Qui paie ?', 'a' => 'Les dispositifs remplacés couvrent environ la moitié du coût brut en France. Le reste, environ 110 Md€ par an, doit être financé. Les pistes étudiées (retours de TVA, contribution sur la valeur créée par l’automatisation, dépenses d’urgence évitées) ne sont pas encore chiffrées.'],
                    ['q' => 'Mon salaire va-t-il baisser ?', 'a' => 'Le projet ne touche ni au salaire minimum ni aux conventions collectives. Les effets indirects sur les salaires, favorables ou non, restent à étudier.'],
                    ['q' => 'Pourquoi l’EuroE expire-t-il à la fin du mois ?', 'a' => 'Le SVG est un droit mensuel, pas une épargne. L’épargne reste le rôle de vos euros classiques. Une avance exceptionnelle pour les grosses dépenses (caution, équipement) est à l’étude.'],
                    ['q' => 'Qui décide qu’un commerce est agréé ?', 'a' => 'L’agrément se fait par secteur du quotidien. Les enseignes généralistes peuvent l’être avec des rayons exclus. La liste est publique et révisée chaque année sous contrôle du Parlement européen.'],
                    ['q' => 'N’est-ce pas inflationniste ?', 'a' => 'La question reste ouverte. Les montants en jeu sont importants et la demande se concentrerait sur des biens essentiels, dont les loyers. Les effets sur les prix doivent être modélisés avant toute conclusion.'],
                    ['q' => 'C’est réaliste ? Qui le porte ?', 'a' => 'Le Civitalisme est un think tank indépendant, sans étiquette partisane. Le projet est publié pour être débattu et amendé. Il demanderait une base juridique européenne dédiée et un accord des États membres sur des compétences aujourd’hui largement nationales.'],
                ],
            ],

            'europe' => [
                'eyebrow' => 'Souveraineté européenne',
                'title'   => 'Un projet européen',
                'lead'    => 'Une règle commune, des montants calibrés pays par pays.',
                'pillars' => [
                    ['label' => 'Infrastructure européenne', 'body' => 'Données, calcul et paiements hébergés en Europe.'],
                    ['label' => 'Rails de paiement existants', 'body' => 'TIPS, TARGET et Wero comme socle technique.'],
                    ['label' => 'Contrôle démocratique', 'body' => 'Parlement européen, Conseil, BCE, Cour des comptes européenne et comités citoyens.'],
                ],
            ],

            'glossary' => [
                'eyebrow' => 'Lexique',
                'title'   => 'Les mots du projet',
                'items'   => [
                    ['term' => 'SVG', 'def' => 'Socle Vital Garanti : le droit à un complément mensuel quand les ressources du foyer ne suffisent pas.'],
                    ['term' => 'CDC', 'def' => 'Compte de Dépenses Conditionnées : le compte qui reçoit le complément.'],
                    ['term' => 'EuroE', 'def' => 'La monnaie fléchée contenue dans le CDC. Dépensable dans le réseau agréé, non épargnable, elle expire en fin de mois.'],
                    ['term' => 'Panier vital', 'def' => '120 % du seuil de pauvreté national, ajusté à la taille du foyer et indexé sur les salaires.'],
                    ['term' => 'Franchise', 'def' => 'La part des ressources qui ne réduit pas le complément : 20 % du panier du pays.'],
                    ['term' => 'Seuil de sortie', 'def' => 'Pour un adulte seul, franchise + panier ÷ 0,7, soit environ 1,63 fois le panier.'],
                    ['term' => 'Réseau agréé', 'def' => 'Les commerces du quotidien où l’EuroE est accepté. Luxe, jeux d’argent et retraits en sont exclus.'],
                    ['term' => 'TIPS / Wero', 'def' => 'TIPS est le service de paiement instantané de l’Eurosystème ; Wero est une solution de paiement portée par des banques européennes.'],
                ],
            ],

            'cta' => [
                'eyebrow' => 'Aller plus loin',
                'title'   => 'La doctrine est en accès libre',
                'body'    => '8 rapports thématiques à débattre, citer et critiquer. Ils ont été rédigés avant cette version du modèle : en cas d’écart sur la formule, les aides remplacées ou le coût, cette page fait foi.',
                'actions' => [
                    ['label' => 'Lire le cadre institutionnel', 'kind' => 'primary', 'route' => 'app_civitalisme_technical'],
                    ['label' => 'Contacter le projet', 'kind' => 'ghost', 'route' => 'app_contact'],
                ],
            ],
        ];
    }

    /**
     * Content for the institutional / technical page (cadre institutionnel).
     *
     * Audience: économistes, juristes, décideurs politiques, entrepreneurs et partenaires techniques.
     * Cette page est dense, structurée autour de la preuve documentaire (8 rapports),
     * de l\'architecture CDC, du cadre juridique européen et de la feuille de route.
     *
     * @return array<string, mixed>
     */
    public function technicalPage(): array
    {
        return [
            // -- 1. Hero institutionnel ----------------------------------------------
            'hero' => [
                'eyebrow' => 'Cadre institutionnel',
                'title' => 'Socle Vital Garanti européen : architecture, droit, gouvernance',
                'subtitle' => 'Un projet de Civitalisme, documenté, testable, européen.',
                'lead' => 'Le Socle Vital Garanti (SVG) européen est l’un des projets portés par le Civitalisme. Il garantit l’accès aux dépenses du quotidien — logement, alimentation, énergie, transport, santé, éducation — via le Compte de Dépenses Conditionnées (CDC) et la monnaie qu’il contient, l’EuroE : en remplaçant l’assurance chômage et les aides sociales, puis progressivement les retraites des générations nées à partir des années 1980. Cette page réunit la doctrine, l’architecture technique, le cadre juridique et la feuille de route à l’attention des institutions et des professionnels.',
                'highlights' => [
                    'Doctrine documentée en 8 rapports thématiques',
                    'Compatible AI Act, RGPD, DSP2, MiCA et DORA',
                    'Trois fonctions séparées : l’Agence européenne du Socle Vital calcule, la BCE émet, les banques distribuent',
                    'Chômage et aides sociales remplacés dès le départ, retraites progressivement ; salaires et compléments handicap préservés',
                ],
            ],

            // -- 2. Synthèse exécutive + 8 rapports ----------------------------------
            'executive' => [
                'eyebrow' => 'Synthèse exécutive',
                'title' => 'Ce que dit la doctrine, en quelques lignes',
                'lead' => 'Le Civitalisme propose de distinguer la sphère vitale (besoins de dignité) de la sphère de progression (marché, épargne, investissement). Le SVG européen instaure un filet de sécurité ciblé, monétisé par l’EuroE — un euro numérique permissionné, non thésaurisable, versé sur le Compte de Dépenses Conditionnées (CDC) de chaque foyer éligible. L’euro classique conserve l’intégralité de son périmètre actuel.',
                'pillars' => [
                    ['title' => 'Ciblage des dépenses du quotidien', 'body' => 'Le SVG ne verse pas un revenu universel indifférencié : l’EuroE se dépense librement, mais uniquement dans le réseau de prestataires agréés par la Charte SVG (logement, alimentation, énergie, transport, santé, éducation). Les exclusions sont par nature : luxe, jeux d’argent, épargne, retrait, transfert.'],
                    ['title' => 'Trois fonctions institutionnelles séparées', 'body' => 'L’Agence européenne du Socle Vital établit les droits à partir des données fiscales et sociales des États membres ; la BCE émet l’EuroE sur instruction agrégée, sans étendre son mandat (art. 127 TFUE) ; les banques commerciales distribuent, sans accès au calcul ni aux données fiscales.'],
                    ['title' => 'Compatibilité démocratique', 'body' => 'Le cadre est progressif, réversible, audité et gouverné par les institutions démocratiques existantes (Parlement européen, Conseil, Cour des comptes, BCE). La création de l’Agence exige une base légale dédiée — traitée dans le rapport Juridique.'],
                ],
                'reports' => [
                    [
                        'index' => '01',
                        'theme' => 'Philosophie',
                        'title' => 'IA, travail et dignité',
                        'body' => 'Pourquoi la dissociation entre production de richesse et revenus du travail impose une réponse institutionnelle nouvelle.',
                        'href' => '/documents/SVG-Partie-Philosophique.pdf',
                    ],
                    [
                        'index' => '02',
                        'theme' => 'Économie',
                        'title' => 'Simulation et financement',
                        'body' => 'Calibration du panier vital, impact macroéconomique, incitation au travail préservée, soutenabilité budgétaire.',
                        'href' => '/documents/SVG-Partie-Economie.pdf',
                    ],
                    [
                        'index' => '03',
                        'theme' => 'Technique',
                        'title' => 'Plateforme CDC',
                        'body' => 'Architecture de paiement permissionnée, séparation des plans de données, circuit conditionnel euro → CDC → prestataire agréé.',
                        'href' => '/documents/SVG-Partie-Technique.pdf',
                    ],
                    [
                        'index' => '04',
                        'theme' => 'Politique',
                        'title' => 'Gouvernance et institutions',
                        'body' => 'Rôles respectifs du Parlement européen, du Conseil, de la BCE, des États membres et des autorités de supervision.',
                        'href' => '/documents/SVG-Partie-Politique.pdf',
                    ],
                    [
                        'index' => '05',
                        'theme' => 'Juridique',
                        'title' => 'Base légale et conformité',
                        'body' => 'Articulation avec AI Act, RGPD, DSP2, MiCA, DORA ; traités européens ; compétences partagées État/UE.',
                        'href' => '/documents/SVG-Partie-Juridique.pdf',
                    ],
                    [
                        'index' => '06',
                        'theme' => 'Sociologie',
                        'title' => 'Impact social et dignité',
                        'body' => 'Effets attendus sur la pauvreté, la précarité, la cohésion sociale et la perception du travail.',
                        'href' => '/documents/SVG-Partie-Sociologie.pdf',
                    ],
                    [
                        'index' => '07',
                        'theme' => 'Entrepreneuriat',
                        'title' => 'PME, reconversion, impact sectoriel',
                        'body' => 'Conséquences pour les commerçants agréés, les PME, les secteurs en transition et les entrepreneurs.',
                        'href' => '/documents/SVG-Partie-Entrepreneuriale.pdf',
                    ],
                    [
                        'index' => '08',
                        'theme' => 'Dialogue social',
                        'title' => 'SVG et partenaires sociaux',
                        'body' => 'Articulation avec les conventions collectives, le SMIC et le assurance chômage. Le SVG comme plancher sous le salaire, pas comme substitut au salaire.',
                        'href' => '/documents/SVG-Partie-Syndicale.pdf',
                    ],
                ],
            ],

            // -- 3. Doctrine : double circuit monétaire ------------------------------
            'doctrine' => [
                'eyebrow' => 'Doctrine',
                'title' => 'Deux circuits monétaires distincts',
                'lead' => 'Le Civitalisme distingue deux sphères monétaires complémentaires. L’euro classique continue de fonctionner exactement comme aujourd’hui pour le marché général, l’épargne, l’investissement et la liberté économique. Le CDC est un instrument social ciblé, strictement dédié aux dépenses du panier vital auprès de commerçants agréés. Cette distinction reprend l’ancienne séparation aristotélicienne entre l’économie domestique (besoins vitaux) et la chrématistique (échange marchand).',
                'table' => [
                    'columns' => [
                        ['key' => 'scope', 'label' => 'Périmètre'],
                        ['key' => 'role', 'label' => 'Rôle monétaire'],
                        ['key' => 'limits', 'label' => 'Garde-fous'],
                    ],
                    'rows' => [
                        [
                            'instrument' => 'Euro classique',
                            'scope' => 'Marché général : épargne, investissement, luxe, entrepreneuriat, salaires.',
                            'role' => 'Monnaie de la sphère de progression, inchangée.',
                            'limits' => 'Régulation actuelle (BCE, DORA, MiCA, CRR/CRD) maintenue telle quelle.',
                        ],
                        [
                            'instrument' => 'EuroE (sur compte CDC)',
                            'scope' => 'Réseau agréé du quotidien : logement, alimentation, énergie, transport, santé, éducation (défini par la Charte SVG). Exclusions par nature : luxe, jeux, loisirs, épargne.',
                            'role' => 'Monnaie de la sphère vitale, ciblée, non spéculative, non thésaurisable : le solde non dépensé expire en fin de mois.',
                            'limits' => 'Permissionnée, auditée, dépensable uniquement chez les prestataires agréés Charte SVG, volume encadré par la BCE.',
                        ],
                    ],
                ],
            ],

            // -- 4. Architecture technique (8 couches + cycle de vie CDC) ----------
            'architecture' => [
                'eyebrow' => 'Architecture',
                'title' => 'Plateforme CDC — 8 couches, permissionnée, auditée',
                'lead' => 'La plateforme s’appuie sur une infrastructure de paiement permissionnée (non publique), avec trois fonctions séparées : l’Agence européenne du Socle Vital calcule les droits, la BCE émet l’EuroE, les banques distribuent. Chaque couche est conçue pour être auditable, interopérable et conforme aux exigences DORA et RGPD.',
                'layers' => [
                    ['index' => '01', 'title' => 'Identité souveraine', 'body' => 'Wallet européen (EUDI) rattaché à l’état civil, preuve de résidence et de situation familiale (hors données sensibles).'],
                    ['index' => '02', 'title' => 'Registre permissionné', 'body' => 'Ledger distribué contrôlé par la BCE et les banques centrales nationales ; pas de minage, pas de spéculation, pas de frais variables.'],
                    ['index' => '03', 'title' => 'Émission monétaire', 'body' => 'Émission mensuelle d’EuroE par la BCE sur instruction agrégée de l’Agence, selon la formule SVG votée par le Parlement européen ; destruction en miroir lors du règlement au commerçant agréé et à l’expiration du solde.'],
                    ['index' => '04', 'title' => 'Droits et éligibilité', 'body' => 'Calcul individualisé par foyer, opéré par l’Agence européenne du Socle Vital à partir des données fiscales et sociales des États membres : panier vital national, échelle du foyer, franchise et ressources du mois précédent. Les banques n’ont accès ni au calcul ni aux données.'],
                    ['index' => '05', 'title' => 'Réseau agréé et exclusions', 'body' => 'Catalogue de secteurs et d’enseignes agréés (Charte SVG) — pas de fichage produit par produit, sauf exclusion de rayons dans les enseignes généralistes. Révisable par vote parlementaire annuel.'],
                    ['index' => '06', 'title' => 'Prestataires Charte SVG', 'body' => 'Enregistrement, audit et agrément des prestataires du panier vital (loyers, énergie, santé, alimentation, transport) selon les critères de la Charte SVG ; règlement en euro classique par la BCE.'],
                    ['index' => '07', 'title' => 'Supervision et audit', 'body' => 'Traçabilité agrégée, contrôle par la Cour des comptes européenne et les autorités nationales ; conformité RGPD pseudonymisée.'],
                    ['index' => '08', 'title' => 'Interfaces publiques', 'body' => 'Applications mobiles citoyennes, portails commerçants, APIs institutionnelles, tableaux de bord ouverts en données agrégées.'],
                ],
                'lifecycle' => [
                    ['step' => '1', 'title' => 'Calcul', 'body' => 'L’Agence européenne du Socle Vital établit les droits de chaque foyer à partir des données fiscales et sociales (M−1), selon la formule SVG.'],
                    ['step' => '2', 'title' => 'Émission', 'body' => 'La BCE émet les EuroE sur instruction agrégée de l’Agence ; les banques créditent les CDC le 1er du mois.'],
                    ['step' => '3', 'title' => 'Dépense et règlement', 'body' => 'Le citoyen dépense librement dans le réseau agréé ; le prestataire est réglé en euro classique via sa banque — circuit direct, pas de marché secondaire.'],
                    ['step' => '4', 'title' => 'Destruction', 'body' => 'Les EuroE sont détruits au règlement — pas d’accumulation, pas de thésaurisation.'],
                    ['step' => '5', 'title' => 'Expiration et recalcul', 'body' => 'Le solde non dépensé expire en fin de mois et est détruit. Le droit repart de la situation réelle du foyer le mois suivant.'],
                ],
            ],

            // -- 5. Formule SVG ------------------------------------------------------
            'formula' => [
                'eyebrow' => 'Formule SVG',
                'title' => 'Le calcul du Socle Vital Garanti',
                'lead' => 'Le montant mensuel versé à un foyer (h) au mois (t) se calcule de manière transparente. Il ne peut pas être négatif.',
                'equation' => 'SVG(h,t) = max{ 0 ; Panier(pays,t) × Eq(h) − 70 % × max(0 ; Ressources(h,t−1) − Franchise(pays,t)) }',
                'parameters' => [
                    ['symbol' => 'Panier', 'label' => 'Panier vital national', 'value' => '120 % du seuil de pauvreté national (60 % du revenu médian), indexé sur les salaires, plancher à 95 % du pouvoir d’achat de l’année précédente'],
                    ['symbol' => 'Eq(h)', 'label' => 'Échelle du foyer', 'value' => '1 pour le premier adulte · + 0,5 par adulte en plus · + 0,3 par enfant'],
                    ['symbol' => 'Franchise', 'label' => 'Part non décomptée', 'value' => '20 % du panier vital du pays (≈ 305 € en France, ≈ 105 € en Bulgarie)'],
                    ['symbol' => '70 %', 'label' => 'Taux de retrait', 'value' => 'Au-delà de la franchise, chaque euro de ressources retire 70 centimes au SVG'],
                    ['symbol' => 'Sortie', 'label' => 'Seuil de sortie, adulte seul', 'value' => 'Franchise + Panier ÷ 0,7, soit environ 1,63 × le panier'],
                ],
                'principles' => [
                    'Le SVG remplace dès le départ l’assurance chômage et les aides sociales : minima sociaux, aides au logement, prime d’activité, prestations familiales.',
                    'Les retraites sont remplacées progressivement, par génération (personnes nées à partir des années 1980), avec une épargne retraite d’entreprise en complément. Les besoins liés au handicap font l’objet de compléments à part.',
                    'Dans la formule du SVG, un euro gagné en plus augmente toujours les ressources totales du foyer (+ 30 centimes au-delà de la franchise).',
                    'Aucune donnée personnelle ne circule hors de l’Agence : seuls des montants agrégés alimentent l’émission.',
                ],
            ],


            // -- 5b. Calibration SVG par pays ----------------------------------------
            'calibration' => [
                'eyebrow' => 'Calibration',
                'title' => 'Montants par pays, adulte seul',
                'lead' => 'La même règle est appliquée au seuil de pauvreté officiel de chaque pays. Montants mensuels.',
                'note' => 'Un montant européen unique serait trop élevé dans certains pays et insuffisant dans d’autres. Le panier à 120 % du seuil de pauvreté est une approximation, en attendant des budgets de référence par région.',
                'countries' => [
                    ['country' => 'Allemagne', 'threshold' => '1 381 €', 'basket' => '≈ 1 660 €', 'allowance' => '≈ 330 €', 'exit' => '≈ 2 700 €'],
                    ['country' => 'France', 'threshold' => '1 278 €', 'basket' => '≈ 1 530 €', 'allowance' => '≈ 305 €', 'exit' => '≈ 2 500 €'],
                    ['country' => 'Tchéquie', 'threshold' => '19 090 Kč (≈ 780 €)', 'basket' => '≈ 935 €', 'allowance' => '≈ 185 €', 'exit' => '≈ 1 520 €'],
                    ['country' => 'Bulgarie', 'threshold' => '443 €', 'basket' => '≈ 530 €', 'allowance' => '≈ 105 €', 'exit' => '≈ 870 €'],
                ],
                'source' => 'Seuils de pauvreté officiels (Eurostat, ČSÚ, NSI) : enquête 2024 pour l’Allemagne et la France, 2025 pour la Tchéquie et la Bulgarie. Conversion indicative d’environ 24,5 Kč pour 1 €.',
            ],

            // -- 5c. CDC ≠ Euro numérique BCE ----------------------------------------
            'euroe_vs_cbdc' => [
                'eyebrow' => 'Clarification',
                'title' => 'CDC et euro numérique BCE : deux instruments distincts',
                'lead' => 'La BCE travaille depuis 2021 sur un "euro numérique" (CBDC). Le CDC n\'est pas ce projet. Les deux peuvent coexister — mais ils répondent à des objectifs radicalement différents : l\'un modernise les paiements ; l\'autre garantit les besoins vitaux.',
                'comparison' => [
                    [
                        'dimension' => 'Nature',
                        'cbdc' => 'Monnaie numérique de banque centrale : substitut au cash pour tous usages.',
                        'euroe' => 'Compte de Dépenses Conditionnées (CDC) : pas une monnaie, un droit conditionnel à dépenser dans le panier vital.',
                    ],
                    [
                        'dimension' => 'Objectif',
                        'cbdc' => 'Moderniser les paiements de détail, remplacer le cash numérique, assurer l\'accès de tous aux services de paiement.',
                        'euroe' => 'Garantir les besoins vitaux des Européens sous le seuil de pauvreté. Instrument de redistribution ciblée, pas de paiement général.',
                    ],
                    [
                        'dimension' => 'Alimentation',
                        'cbdc' => 'Conversion 1:1 de dépôts bancaires existants. La masse monétaire totale reste identique.',
                        'euroe' => 'Crédit social mensuel sous mandat démocratique, en contrepartie de consommation réelle dans le panier vital. Son financement budgétaire reste à assurer ; les retours de TVA et d\'activité n\'en couvrent qu\'une partie, non chiffrée.',
                    ],
                    [
                        'dimension' => 'Utilisation',
                        'cbdc' => 'Universel : tous achats, toutes personnes, toutes géographies.',
                        'euroe' => 'Restreint : panier vital uniquement, prestataires Charte SVG uniquement, bénéficiaires éligibles uniquement.',
                    ],
                    [
                        'dimension' => 'Impact inflation',
                        'cbdc' => 'Neutre : substitution cash → numérique, pas d\'augmentation de la masse monétaire.',
                        'euroe' => 'Contrôlé : le circuit conditionnel empêche les fuites spéculatives ; chaque crédit CDC génère une contrepartie économique réelle (bien ou service vital).',
                    ],
                    [
                        'dimension' => 'Base légale',
                        'cbdc' => 'Art. 128 TFUE (exclusivité d\'émission BCE) + règlement en cours d\'adoption (2024–2025).',
                        'euroe' => 'Art. 20 TUE (coopération renforcée, 9 États minimum) + art. 127 TFUE (missions BCE) + art. 151 TFUE (cohésion sociale) + Charte sociale européenne.',
                    ],
                ],
                'synergy' => 'Le CDC peut s\'appuyer sur l\'infrastructure du projet CBDC de la BCE (TIPS, TARGET, wallet EUDI) sans être le même instrument. L\'euro numérique BCE est le rail technique ; le CDC est l\'usage social conditionnel qui y circule, sous gouvernance démocratique séparée.',
            ],

            // -- 5d. Chemin légal ---------------------------------------------------
            'legal_pathway' => [
                'eyebrow' => 'Chemin légal',
                'title' => 'Mettre en œuvre le SVG sans modifier les traités',
                'lead' => 'La modification des traités européens prend 8 à 12 ans (art. 48 TUE). Le Civitalisme propose un chemin réaliste en 3 étapes qui ne nécessite pas de révision des traités pour sa phase pilote.',
                'steps' => [
                    [
                        'phase' => 'Étape 1 — 2026–2028',
                        'title' => 'Initiative Citoyenne Européenne (ICE)',
                        'legal_base' => 'Art. 11 TUE',
                        'body' => '1 million de signatures dans 7 États membres oblige la Commission européenne à examiner la proposition. L\'ICE crée la légitimité démocratique nécessaire à tout processus législatif. Elle ne coûte rien institutionnellement et peut être lancée par des citoyens sans mandat électif.',
                        'feasibility' => 'Réaliste : plusieurs ICE ont atteint ce seuil (eau, bien-être animal, glyphosate). Le Civitalisme touche 93 millions de personnes directement concernées.',
                    ],
                    [
                        'phase' => 'Étape 2 — 2028–2031',
                        'title' => 'Coopération renforcée entre États volontaires',
                        'legal_base' => 'Art. 20 TUE + Art. 331 TFUE',
                        'body' => 'L\'article 20 TUE permet à un minimum de 9 États membres de mettre en place une coopération renforcée sans attendre l\'unanimité du Conseil. Un règlement SVG pilote est adopté entre États volontaires (zone euro et hors zone euro), mandatant la BCE pour l\'infrastructure CDC et définissant les critères Charte SVG. L\'article 331 TFUE garantit l\'adhésion ouverte aux États rejoignant ultérieurement le dispositif — y compris des États hors zone euro comme la République tchèque (participation au CDC en équivalent CZK indexé, conversion garantie par la BCE). Premiers États ciblés : France, Allemagne, Espagne, Italie, Portugal, Irlande, Finlande, Belgique, Luxembourg.',
                        'feasibility' => 'Réaliste sans unanimité : la coopération renforcée n\'est bloquée par aucun État membre non participant. La CJUE a validé ce mécanisme dans plusieurs domaines (brevet unitaire, taxe sur transactions financières). Le format pilote à 9 États réduit l\'exposition politique.',
                    ],
                    [
                        'phase' => 'Étape 3 — 2031+',
                        'title' => 'Européanisation et ancrage institutionnel',
                        'legal_base' => 'Art. 48 TUE (révision) ou Art. 352 TFUE (flexibilité)',
                        'body' => 'Si le pilote produit des données probantes (réduction de la pauvreté, impact inflation maîtrisé, coût net inférieur aux projections), deux voies s\'ouvrent : (a) une révision légère des traités pour inscrire le SVG comme compétence partagée (art. 48 TUE) ; ou (b) une généralisation par règlement ordinaire renouvelé sans modification des traités, en s\'appuyant sur l\'art. 352 TFUE pour les États encore non couverts par la coopération renforcée. La seconde option est plus rapide et évite le risque de blocage.',
                        'feasibility' => 'Long terme, mais la base empirique pilote change la nature du débat. L\'UE a déjà généralisé des coopérations renforcées (Parquet européen, brevet unitaire) sans révision des traités.',
                    ],
                ],
                'key_articles' => [
                    ['ref' => 'Art. 11 TUE', 'title' => 'Initiative Citoyenne Européenne', 'body' => '1 million de signatures, 7 États membres → obligation d\'examen par la Commission. Point de départ démocratique.'],
                    ['ref' => 'Art. 20 TUE', 'title' => 'Coopération renforcée', 'body' => 'Minimum 9 États membres volontaires, sans unanimité du Conseil. Mécanisme central du pilote SVG — validé par la CJUE pour le brevet unitaire et le Parquet européen.'],
                    ['ref' => 'Art. 331 TFUE', 'title' => 'Adhésion ouverte', 'body' => 'Tout État membre peut rejoindre la coopération renforcée à tout moment, y compris les États hors zone euro (participation avec équivalent monnaie nationale indexé, ex. : CZK tchèque).'],
                    ['ref' => 'Art. 127 TFUE', 'title' => 'Mandat BCE', 'body' => 'Stabilité des prix + soutien aux politiques économiques générales. Interprétation extensive validée par la CJUE (Pringle 2012, Gauweiler 2015).'],
                    ['ref' => 'Art. 151 TFUE', 'title' => 'Politique sociale', 'body' => 'Objectif de lutte contre l\'exclusion sociale — fondement de la cohésion sociale européenne.'],
                    ['ref' => 'Art. 352 TFUE', 'title' => 'Clause de flexibilité (fallback)', 'body' => 'Unanimité du Conseil + approbation PE → option de repli si la coopération renforcée rencontre des obstacles juridiques. Utilisable en phase 3.'],
                    ['ref' => 'Art. 48 TUE', 'title' => 'Révision des traités', 'body' => 'Procédure optionnelle de long terme. Nécessaire uniquement pour ancrer le SVG comme compétence permanente de l\'UE.'],
                ],
            ],


            // -- 5e. Charte SVG — conditions d'agrément des prestataires ------------
            'charte_svg' => [
                'eyebrow' => 'Charte SVG',
                'title' => 'Conditions d\'agrément des prestataires — ancrées dans le droit européen',
                'lead' => 'Pour accepter les paiements CDC, un prestataire doit respecter la Charte SVG — un référentiel de conditions défini par règlement européen, s\'appuyant sur des textes BCE et PE existants. La Charte est révisable par vote du Parlement européen.',
                'legal_anchor' => [
                    'title' => 'Textes fondateurs',
                    'items' => [
                        ['ref' => 'Charte des droits fondamentaux UE (Art. 34–36)', 'body' => 'Art. 34 : sécurité sociale et aide sociale. Art. 35 : droit à la santé. Art. 36 : accès aux services d\'intérêt économique général. Base constitutionnelle des 6 catégories vitales.'],
                        ['ref' => 'Pilier européen des droits sociaux (2017), Principe 14', 'body' => 'Tout Européen sans ressources suffisantes a droit à des prestations de revenu minimum adéquates. Proclamé par le PE, le Conseil et la Commission — fondement politique direct du SVG.'],
                        ['ref' => 'Directive 2014/92/UE (Comptes de paiement)', 'body' => 'Impose l\'accès universel à un compte de paiement de base dans l\'UE. Le CDC s\'inscrit dans cette logique d\'inclusion financière pilotée par le PE.'],
                        ['ref' => 'Directive 2019/944/UE (Marché intérieur de l\'électricité)', 'body' => 'Oblige les États membres à protéger les "clients vulnérables" et définit les critères d\'approvisionnement en énergie. Fondement de la catégorie Énergie de la Charte SVG.'],
                        ['ref' => 'Règlement (UE) 2022/1854 (Urgence énergie)', 'body' => 'Fixe des prix plafonds et des critères d\'accès à l\'énergie en période de crise. Modèle de restriction d\'usage conditionnel par catégorie.'],
                        ['ref' => 'BCE — Rapport sur l\'euro numérique (2023)', 'body' => 'La BCE identifie explicitement la possibilité de restrictions programmatiques sur l\'usage d\'un euro numérique (p. 43 : "programmabilité conditionnelle"). Le CDC applique ce principe au champ social.'],
                    ],
                ],
                'categories' => [
                    [
                        'icon' => 'home',
                        'label' => 'Logement',
                        'condition' => 'Bien ou service situé dans l\'UE, prestataire enregistré à la TVA dans un État membre participant, résidence principale du bénéficiaire uniquement.',
                        'examples' => 'Loyers, charges locatives, travaux d\'isolation, hébergement d\'urgence agréé.',
                    ],
                    [
                        'icon' => 'food',
                        'label' => 'Alimentation',
                        'condition' => 'Produits alimentaires non transformés et de première nécessité, vendus par des commerces de proximité ou GMS établis dans l\'UE. Exclusion : alcool, tabac, compléments alimentaires non médicaux.',
                        'examples' => 'Épiceries, marchés, supermarchés, livraisons alimentaires agréées.',
                    ],
                    [
                        'icon' => 'energy',
                        'label' => 'Énergie',
                        'condition' => 'Fournitures d\'électricité, gaz et chaleur pour résidence principale, chez des opérateurs réglementés conformes à la Directive 2019/944/UE. Plafond de consommation défini par décret.',
                        'examples' => 'Factures EDF, Engie, fournisseurs locaux agréés, recharge véhicule électrique résidentiel.',
                    ],
                    [
                        'icon' => 'transport',
                        'label' => 'Transport',
                        'condition' => 'Transport public (train, bus, métro, tram) et mobilités douces actives dans l\'UE. Exclusion : vols longue distance, VTC premium, location de voiture touristique.',
                        'examples' => 'Abonnements RATP, SNCF, DB, Renfe, vélos en libre-service, covoiturage court-trajet agréé.',
                    ],
                    [
                        'icon' => 'health',
                        'label' => 'Santé',
                        'condition' => 'Actes et produits remboursables par les systèmes de santé nationaux, ou reconnus par l\'EMA. Prestataires agréés par l\'autorité sanitaire nationale. Conformité au Règlement (UE) 2022/123 (espace européen des données de santé).',
                        'examples' => 'Consultations médicales, pharmacies, optique correctrice sur ordonnance, soins dentaires de base.',
                    ],
                    [
                        'icon' => 'education',
                        'label' => 'Éducation',
                        'condition' => 'Établissements reconnus par l\'État, matériels pédagogiques liés à la scolarité ou à la formation professionnelle certifiée (CPF équivalent). Exclusion : cours de loisir non certifiants.',
                        'examples' => 'Frais de scolarité, fournitures scolaires, formation certifiante, manuels numériques.',
                    ],
                ],
                'governance' => 'La Charte SVG est adoptée par règlement européen sur proposition de la Commission, après avis de la BCE. Elle est révisable annuellement par le Parlement européen. Chaque État participant publie la liste des prestataires agréés dans un registre public interopérable.',
            ],

            // -- 5f. Modélisation du coût — données empiriques ----------------------
            'cost_model' => [
                'eyebrow' => 'Coût réel',
                'title' => 'Coût : premier modèle et expériences pilotes',
                'lead' => 'Le pilote finlandais Kela (2017–2018) et l\'essai GiveDirectly au Kenya portent sur des transferts différents du SVG. Ils éclairent certains effets, mais ne permettent pas d\'en déduire le coût. Le chiffrage figure sous ces deux études.',
                'pilots' => [
                    [
                        'name' => 'Pilote finlandais Kela',
                        'period' => '2017–2018',
                        'scale' => '2 000 chômeurs tirés au sort',
                        'amount' => '560 €/mois, inconditionnel, 24 mois',
                        'results' => [
                            'Bien-être et santé mentale significativement améliorés (score GHQ-12 +1,5 pts vs groupe témoin)',
                            'Taux d\'emploi légèrement supérieur au groupe témoin (+6 jours travaillés/an)',
                            'Aucune désincitation au travail mesurée',
                            'Confiance dans les institutions fortement renforcée',
                        ],
                        'cost_lesson' => 'Sur 24 mois, le coût brut par personne : 13 440 €. Économies réalisées en allocations chômage non versées + cotisations sociales générées : estimées à 4 200 € par personne. Coût net réel : ~9 240 € sur 2 ans, soit 385 €/mois.',
                        'source' => 'Kela Research (2020) — Olli Kangas et al., "The Basic Income Experiment 2017–2018 in Finland"',
                    ],
                    [
                        'name' => 'GiveDirectly Kenya RCT',
                        'period' => '2017–2022 (suivi en cours)',
                        'scale' => '~20 000 foyers, 295 villages',
                        'amount' => '22 $/mois (long-term arm), 10–12 ans',
                        'results' => [
                            'Consommation des ménages bénéficiaires : +40 % vs groupe témoin',
                            'Accumulation d\'actifs durables +37 % (bétail, équipement, immobilier)',
                            'Effets multiplicateurs locaux : chaque $ distribué génère ~2,5 $ d\'activité économique locale',
                            'Aucune augmentation de la consommation d\'alcool ou de tabac',
                            'Amélioration de la sécurité alimentaire et des scores de scolarisation des enfants',
                        ],
                        'cost_lesson' => 'Un multiplicateur local observé dans une économie rurale kényane ne se transpose pas à l\'Union européenne.',
                        'source' => 'Egger et al. (2022), "General equilibrium effects of cash transfers", Quarterly Journal of Economics',
                    ],
                ],
                'european_projection' => [
                    'title' => 'Premier chiffrage — quatre pays (Md€ par an, PIB 2025)',
                    'assumptions' => [
                        'Nombre d’adultes × 60 % sous le seuil de sortie × complément moyen égal à 40 % du panier × 12 mois. Les 60 % et 40 % sont des hypothèses à remplacer par des données par décile.',
                        'Taille des foyers non modélisée : chaque adulte est compté avec un panier entier, les enfants ne sont pas comptés.',
                        'Dispositifs remplacés : document de travail pour la France ; Eurostat SESPROS 2024 pour les autres pays (prestations en espèces de chômage, exclusion et famille, plus l’aide au logement).',
                        'Hors retraites et leur transition, compléments handicap, aide aux entreprises, effets de comportement et de prix, retours de TVA.',
                    ],
                    'calculation' => [
                        'Allemagne : brut ≈ 335 (7,3 % du PIB) · remplacé ≈ 160 · net ≈ 175 (3,8 %)',
                        'France : brut ≈ 230 (7,7 % du PIB) · remplacé ≈ 120 · net ≈ 110 (3,7 %)',
                        'Tchéquie : brut ≈ 24 (6,9 % du PIB) · remplacé ≈ 7 · net ≈ 17 (4,9 %)',
                        'Bulgarie : brut ≈ 8 (7,0 % du PIB) · remplacé ≈ 1,3 · net ≈ 7 (5,9 %)',
                    ],
                    'reference' => 'Ces quatre pays ne représentent pas l’ensemble de l’Union : aucun total européen n’est avancé à ce stade.',
                ],
            ],

            'syndical' => [
                'eyebrow' => 'Dialogue social',
                'title' => 'Le SVG et les partenaires sociaux',
                'lead' => 'Le principal point de vigilance syndical est direct : si l\'État garantit un revenu de base, qu\'est-ce qui empêche les employeurs de baisser les salaires ? La réponse est structurelle.',
                'thesis' => 'Le SVG n\'est pas un concurrent du salaire. C\'est un plancher inconditionnel qui libère les salariés de la peur du licenciement et permet aux syndicats de recentrer leur action sur la qualité du travail plutôt que sur la survie matérielle.',
                'diagnosis' => [
                    'Eurostat (2024) : 8,5 % des travailleurs européens sont en situation de pauvreté au travail malgré un emploi.',
                    'La peur du licenciement structure le rapport de force dans l\'entreprise : un salarié qui sait qu\'il tombera dans la précarité accepte des conditions dégradées.',
                    'L\'IA accélère la fragmentation des emplois, rendant les transitions plus fréquentes et les compétences plus rapidement obsolètes.',
                    '40 % des personnes éligibles aux aides actuelles n\'y ont pas recours (non-recours massif). Le SVG est automatique, non stigmatisant, calibré sur M-1.',
                ],
                'guardrails' => [
                    [
                        'title' => 'SMIC et minima conventionnels inchangés',
                        'body' => 'Le texte fondateur affirme explicitement que le SVG ne se substitue pas aux obligations salariales légales. Aucun employeur ne peut invoquer le SVG pour réduire un salaire sous le SMIC ou le minimum de branche.',
                    ],
                    [
                        'title' => 'Le SVG est un droit du citoyen, pas une subvention à l\'employeur',
                        'body' => 'Il est versé sur la base de la situation personnelle du citoyen, indépendamment de son contrat de travail. L\'employeur n\'a aucune visibilité ni contrôle sur le montant reçu.',
                    ],
                    [
                        'title' => 'La franchise de travail protège l\'incitation',
                        'body' => 'Au-delà de la franchise (20 % du panier), le SVG ne compense que 70 % d\'une baisse de salaire. Toute baisse réduit donc les ressources totales du salarié : il a un intérêt économique à la refuser.',
                    ],
                    [
                        'title' => 'Conventions collectives pleinement maintenues',
                        'body' => 'Les conventions collectives continuent de fixer les grilles salariales, les conditions de travail et les droits conventionnels. Le SVG ajoute une couche de sécurité en dessous ; il ne les remplace pas.',
                    ],
                    [
                        'title' => 'Réduction des charges conditionnelle et progressive',
                        'body' => 'Aucune baisse de cotisation n\'intervient avant que les effets du SVG aient été mesurés et validés. La logique : d\'abord prouver que le socle vital fonctionne, ensuite ajuster le financement. Jamais l\'inverse.',
                    ],
                ],
                'roleShift' => [
                    'eyebrow' => 'Nouveau rôle syndical',
                    'lead' => 'Le Civitalisme ne marginalise pas les syndicats — il transforme leur mission. Avec le SVG comme filet de sécurité, les syndicats peuvent adopter une posture offensive plutôt que défensive.',
                    'shifts' => [
                        [
                            'before' => 'Résister aux licenciements liés à l\'IA',
                            'after' => 'Négocier les conditions de la transition IA : calendrier, formation, maintien du revenu pendant la reconversion.',
                        ],
                        [
                            'before' => 'Se battre pour maintenir des emplois condamnés',
                            'after' => 'Négocier la création de nouveaux postes : superviseurs IA, contrôleurs qualité, formateurs, coordinateurs de transition.',
                        ],
                        [
                            'before' => 'Défendre les minima salariaux',
                            'after' => 'Négocier le partage du dividende technologique : si l\'IA augmente la productivité de 30 %, quelle part revient aux salariés ?',
                        ],
                        [
                            'before' => 'Gérer les plans sociaux',
                            'after' => 'Co-construire les parcours de reconversion avec l\'entreprise et les organismes de formation.',
                        ],
                    ],
                ],
                'positions' => [
                    [
                        'org' => 'CES — Confédération européenne des syndicats',
                        'stance' => 'Favorable sous conditions',
                        'argument' => 'Le SVG reprend les objectifs du Socle européen des droits sociaux (principe 14). La franchise de travail préserve l\'incitation. Le pouvoir de négociation des salariés est renforcé.',
                    ],
                    [
                        'org' => 'CGT (France)',
                        'stance' => 'Méfiante puis intéressée',
                        'argument' => 'Insister sur le renforcement du rapport de force salarial, le maintien des conventions collectives et le refus de toute substitution salaire/SVG.',
                    ],
                    [
                        'org' => 'CFDT (France)',
                        'stance' => 'Plutôt favorable',
                        'argument' => 'Alignement avec la culture du compromis et de la négociation. Le SVG comme outil d\'accompagnement des transitions.',
                    ],
                    [
                        'org' => 'DGB (Allemagne)',
                        'stance' => 'Prudent',
                        'argument' => 'Présenter le SVG comme compatible avec le modèle de cogestion allemand. Insister sur la négociation branche par branche.',
                    ],
                    [
                        'org' => 'CCOO / UGT (Espagne)',
                        'stance' => 'Favorable',
                        'argument' => 'Forte exposition à la précarité et au travail temporaire. Le SVG répond à un besoin urgent.',
                    ],
                    [
                        'org' => 'Syndicats nordiques',
                        'stance' => 'Intéressés mais vigilants',
                        'argument' => 'Ils ont déjà des filets de sécurité forts. Le SVG doit être présenté comme une modernisation, pas un remplacement.',
                    ],
                ],
                'recommendations' => [
                    'Associer les syndicats dès la phase de consultation du livre blanc — co-construire, pas imposer.',
                    'Garantir dans le texte fondateur que le SVG ne se substitue aux salaires conventionnels, et préciser le traitement des droits contributifs, l\'assurance chômage étant remplacée.',
                    'Prévoir un comité paritaire de suivi du SVG incluant les partenaires sociaux, avec droit de véto sur les modifications affectant le marché du travail.',
                    'Créer un « dividende de transition IA » négocié au niveau de l\'entreprise : quand l\'IA augmente la productivité, une part des gains est partagée avec les salariés.',
                    'Former les représentants syndicaux à l\'IA pour qu\'ils négocient en connaissance de cause les impacts technologiques dans leurs secteurs.',
                ],
            ],

            // -- 7. Cadre juridique européen -----------------------------------------
            'legal' => [
                'eyebrow' => 'Cadre juridique',
                'title' => 'Un dispositif conforme au droit européen',
                'lead' => 'Le SVG et le CDC s’inscrivent dans les compétences partagées entre l’Union et les États membres (art. 4 TFUE) et dans le mandat monétaire de la BCE (art. 127 TFUE). Chaque brique a été vérifiée au regard des règlements européens en vigueur.',
                'matrix' => [
                    ['ref' => 'AI Act', 'scope' => 'IA à haut risque', 'status' => 'conforme', 'body' => 'Aucun système d’IA à haut risque dans le calcul du SVG ; les règles sont déterministes et publiées.'],
                    ['ref' => 'RGPD', 'scope' => 'Données personnelles', 'status' => 'conforme', 'body' => 'Pseudonymisation systématique, minimisation des données, droit d’accès et de rectification intégrés.'],
                    ['ref' => 'DSP2', 'scope' => 'Services de paiement', 'status' => 'conforme', 'body' => 'Le CDC est géré par la BCE ; les interfaces de paiement respectent l’authentification forte (SCA) selon la DSP2.'],
                    ['ref' => 'MiCA', 'scope' => 'Crypto-actifs', 'status' => 'hors champ', 'body' => 'Le CDC n’est pas un crypto-actif : c’est un compte de dépenses conditionnel géré par la BCE, hors périmètre MiCA. Aucun token, aucune blockchain publique.'],
                    ['ref' => 'DORA', 'scope' => 'Résilience opérationnelle', 'status' => 'conforme', 'body' => 'Plan de continuité, tests d’intrusion, audits et reporting incidents alignés sur les exigences DORA.'],
                    ['ref' => 'Traités (TFUE)', 'scope' => 'Compétences', 'status' => 'conforme', 'body' => 'Compétence partagée UE/États (art. 4) ; mandat monétaire BCE (art. 127) ; cohésion sociale (art. 151).'],
                ],
                'risks' => [
                    ['level' => 'élevé', 'title' => 'Coût budgétaire', 'body' => 'En France, environ 8 % du PIB en brut et 4 % en net, hors retraites et handicap.'],
                    ['level' => 'élevé', 'title' => 'Perdants du remplacement', 'body' => 'L’assurance chômage dépend de l’ancien salaire, pas le SVG : des foyers seraient moins couverts qu’aujourd’hui.'],
                    ['level' => 'élevé', 'title' => 'Transition des retraites', 'body' => 'Pendant environ 25 ans, il faut financer à la fois les pensions actuelles et la montée en charge du SVG.'],
                    ['level' => 'moyen', 'title' => 'Effets sur les prix', 'body' => 'La demande se concentre sur des biens essentiels, dont les loyers. Effet à modéliser.'],
                    ['level' => 'moyen', 'title' => 'Désincitation au travail', 'body' => 'Un taux de retrait de 70 % est élevé : certaines personnes pourraient réduire leurs heures, d’autres travailler plus grâce à la franchise. Effet débattu, à modéliser.'],
                    ['level' => 'moyen', 'title' => 'Rigidité de l’expiration mensuelle', 'body' => 'L’EuroE ne permet pas d’épargner pour une dépense exceptionnelle (caution, équipement). Mitigation à l’étude : avance exceptionnelle plafonnée, remboursée sur les droits suivants.'],
                    ['level' => 'moyen', 'title' => 'Frontières du réseau agréé', 'body' => 'Cas limites inévitables (rayons mixtes, commerces hybrides). Mitigation : liste publique Charte SVG, comité de révision annuel, procédure de recours commerçant.'],
                    ['level' => 'moyen', 'title' => 'Fraude commerçants', 'body' => 'Contrôlée par l’agrément, l’audit RGPD et la traçabilité à maille agrégée.'],
                    ['level' => 'élevé', 'title' => 'Acceptabilité politique', 'body' => 'Nécessite une pédagogie forte ; le phasage progressif (cf. roadmap) vise à documenter avant de généraliser.'],
                ],
            ],

            // -- 7. Roadmap ----------------------------------------------------------
            'roadmap' => [
                'eyebrow' => 'Feuille de route',
                'title' => 'Quatre phases, documentées, réversibles',
                'lead' => 'Chaque phase est évaluée, amendable et réversible. Le Civitalisme ne propose pas un big-bang : le SVG se construit par expérimentation contrôlée et montée en charge démocratique.',
                'phases' => [
                    [
                        'year' => '2026',
                        'phase' => 'Phase 1',
                        'title' => 'Pilote documentaire',
                        'body' => 'Publication de la doctrine complète, ateliers institutionnels, simulateur public, cadrage juridique avec la Commission européenne et deux États membres volontaires.',
                        'kpi' => 'Note conceptuelle + 8 rapports + simulateur ouvert',
                    ],
                    [
                        'year' => '2027',
                        'phase' => 'Phase 2',
                        'title' => 'SVG restreint',
                        'body' => 'Expérimentation sur deux territoires européens (une région urbaine, une région rurale), panier vital limité au logement et à l’alimentation, 20 000 foyers éligibles.',
                        'kpi' => '2 pilotes territoriaux · 20 000 foyers · 24 mois',
                    ],
                    [
                        'year' => '2028',
                        'phase' => 'Phase 3',
                        'title' => 'Déploiement EuroE',
                        'body' => 'Émission des EuroE par la BCE sur instruction de l’Agence dans le cadre du pilote, déploiement du registre permissionné, agrément des premiers commerçants, interopérabilité EUDI.',
                        'kpi' => 'EuroE opérationnel · 500 prestataires Charte SVG agréés · audit DORA',
                    ],
                    [
                        'year' => '2029',
                        'phase' => 'Phase 4',
                        'title' => 'Européanisation',
                        'body' => 'Généralisation progressive à l’ensemble des États volontaires, panier vital étendu aux 6 postes, gouvernance démocratique pleine (Parlement européen, Cour des comptes).',
                        'kpi' => 'Cadre européen voté · panier vital complet · gouvernance stabilisée',
                    ],
                ],
            ],

            // -- 8. Téléchargements --------------------------------------------------
            'downloads' => [
                'eyebrow' => 'Téléchargements',
                'title' => 'Les 8 rapports thématiques',
                'lead' => 'Ces rapports sont antérieurs au modèle actuel (formule, aides remplacées, coût) : en cas d’écart, cette page fait foi. La doctrine est publiée en accès libre, au format PDF. Chaque rapport peut être cité, annoté, critiqué et amendé : c’est un document de travail ouvert.',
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

            // -- 9. Call to action institutionnel ------------------------------------
            'cta' => [
                'eyebrow' => 'Contact institutionnel',
                'title' => 'Échanger avec l’équipe Civitalisme',
                'body' => 'Vous êtes parlementaire, chercheur, juriste, dirigeant d’administration ou d’entreprise : le Civitalisme est ouvert aux auditions, aux ateliers et aux relectures critiques. Le formulaire de contact sera disponible prochainement ; entretemps, le lien ci-dessous permet de commencer un échange.',
            ],
        ];
    }
    /**
     * Content for the Vita page (/civitalisme/vita).
     * @return array<string, mixed>
     */
    public function vitaPage(): array
    {
        return [
            // -- Hero ---------------------------------------------------------------
            'hero' => [
                'eyebrow' => 'Civitalisme — Projet Vita',
                'title' => 'Vita : réhabiliter le vide, loger l\'invisible',
                'subtitle' => 'De l\'abandon à la dignité — par la réhabilitation écologique',
                'lead' => 'L\'Europe compte 28 millions de logements vacants. Et 700 000 sans-abris. Vita propose une réponse concrète : transformer les bâtiments abandonnés en logements écologiques accessibles aux personnes sans domicile. Un projet porté par le Civitalisme, indépendant du SVG.',
            ],

            // -- Chiffres clés ------------------------------------------------------
            'stats' => [
                'eyebrow' => 'La réalité en chiffres',
                'title' => 'Deux crises qui s\'ignorent',
                'lead' => 'En Europe, la crise du logement et l\'abandon urbain coexistent sans jamais se répondre. Vita fait le lien.',
                'figures' => [
                    [
                        'number' => '700 000',
                        'label' => 'sans-abris en Europe',
                        'source' => 'FEANTSA 2023',
                        'trend' => '+70% en 10 ans',
                        'color' => 'alert',
                    ],
                    [
                        'number' => '28M',
                        'label' => 'logements vacants dans l\'UE',
                        'source' => 'Eurostat 2022',
                        'trend' => '11% du parc immobilier européen',
                        'color' => 'neutral',
                    ],
                    [
                        'number' => '−40%',
                        'label' => 'de coût vs construction neuve',
                        'source' => 'ADEME / CEREMA 2023',
                        'trend' => 'pour une réhabilitation passive',
                        'color' => 'positive',
                    ],
                    [
                        'number' => '330 000',
                        'label' => 'logements vacants ≥ 2 ans en zones tendues (France)',
                        'source' => 'INSEE 2023',
                        'trend' => 'disponibles à réhabilitation prioritaire',
                        'color' => 'neutral',
                    ],
                ],
            ],

            // -- Concept ------------------------------------------------------------
            'concept' => [
                'eyebrow' => 'Le concept',
                'title' => 'Réhabiliter, pas construire',
                'lead' => 'Vita ne construit pas. Vita transforme. Des bâtiments abandonnés — entrepôts, bureaux, immeubles dégradés — sont réhabilités selon des standards écologiques stricts pour devenir des logements dignes et abordables.',
                'pillars' => [
                    [
                        'icon' => 'building',
                        'title' => 'Bâtiments vacants réquisitionnés ou acquis',
                        'body' => 'Identification des bâtiments vacants depuis plus de 2 ans dans les zones tendues, via les registres fiscaux (taxe sur logements vacants) et les collectivités. Partenariats avec communes et propriétaires institutionnels.',
                    ],
                    [
                        'icon' => 'eco',
                        'title' => 'Réhabilitation passive et biosourcée',
                        'body' => 'Isolation renforcée (laine de bois, chanvre, ouate de cellulose), ventilation double-flux, énergie solaire en autoconsommation. Objectif : bâtiment à énergie positive (BEPOS) ou label BBC Rénovation.',
                    ],
                    [
                        'icon' => 'community',
                        'title' => 'Logements individuels + espaces communs',
                        'body' => 'Chaque unité Vita comprend un logement individuel autonome (18–35 m²) et des espaces partagés : cuisine collective, atelier, espace numérique, jardin. Pas un dortoir : une communauté choisie.',
                    ],
                    [
                        'icon' => 'support',
                        'title' => 'Accompagnement social intégré',
                        'body' => 'Chaque site Vita est coopilé avec une association d\'insertion agréée. Accompagnement individuel : accès aux droits, formation, emploi, santé mentale. La durée de séjour est sans limite arbitraire.',
                    ],
                ],
            ],

            // -- Process ------------------------------------------------------------
            'process' => [
                'eyebrow' => 'Comment ça marche',
                'title' => 'De l\'abandon au foyer en 18 mois',
                'steps' => [
                    [
                        'number' => '1',
                        'title' => 'Identification du site',
                        'body' => 'Cartographie des bâtiments vacants éligibles avec les collectivités. Diagnostic technique, juridique et social du site.',
                        'duration' => '0–3 mois',
                    ],
                    [
                        'number' => '2',
                        'title' => 'Montage juridique et financier',
                        'body' => 'Convention d\'occupation, bail emphytéotique ou acquisition. Montage financier : subventions ANAH, FEDER, Action Logement, financement participatif solidaire.',
                        'duration' => '3–6 mois',
                    ],
                    [
                        'number' => '3',
                        'title' => 'Réhabilitation écologique',
                        'body' => 'Travaux réalisés en partie par des chantiers d\'insertion (formation en rénovation énergétique). Matériaux biosourcés, circuits courts régionaux.',
                        'duration' => '6–15 mois',
                    ],
                    [
                        'number' => '4',
                        'title' => 'Attribution et accueil',
                        'body' => 'Attribution via liste d\'attente SIAO (Service Intégré d\'Accueil et d\'Orientation), priorité aux personnes à la rue depuis plus de 6 mois. Zéro condition de revenus.',
                        'duration' => '15–18 mois',
                    ],
                    [
                        'number' => '5',
                        'title' => 'Vie dans le Vita',
                        'body' => 'Loyer symbolique (50–150 €/mois) ou nul selon situation, couvert si possible par les APL ou le SVG futur. Accompagnement continu. Sortie vers logement autonome préparée avec le résident.',
                        'duration' => 'Variable',
                    ],
                ],
            ],

            // -- Modèle économique --------------------------------------------------
            'economics' => [
                'eyebrow' => 'Modèle économique',
                'title' => 'Un coût net inférieur à l\'hébergement d\'urgence',
                'lead' => 'L\'hébergement d\'urgence classique coûte 35 à 80 €/nuit par personne (DGCS 2023). Vita vise 12 à 18 €/nuit — avec un logement digne et un accompagnement structurant.',
                'comparison' => [
                    [
                        'type' => 'Hébergement d\'urgence classique',
                        'cost_night' => '35–80 €',
                        'quality' => 'Temporaire, collectif, sans accompagnement structurant',
                        'outcome' => 'Sortie vers la rue à l\'extinction du dispositif',
                        'eco_impact' => 'Élevé (bâtiments non rénovés)',
                    ],
                    [
                        'type' => 'Logement Vita réhabilité',
                        'cost_night' => '12–18 €',
                        'quality' => 'Logement individuel, écologique, accompagnement intégré',
                        'outcome' => 'Sortie vers logement autonome dans 65 % des cas (réf. Housing First EU)',
                        'eco_impact' => 'Positif (BEPOS, bilan carbone négatif sur 20 ans)',
                    ],
                ],
                'financing' => [
                    ['source' => 'ANAH (Agence Nationale de l\'Habitat)', 'rate' => 'Jusqu\'à 50 % des travaux', 'type' => 'Subvention'],
                    ['source' => 'FEDER / FSUE', 'rate' => 'Cofinancement UE zones éligibles', 'type' => 'Fonds européens'],
                    ['source' => 'Action Logement', 'rate' => 'Prêts à taux 0 pour insertion', 'type' => 'Prêt'],
                    ['source' => 'Financement participatif solidaire', 'rate' => '5–20 % du projet', 'type' => 'Crowdfunding'],
                    ['source' => 'Collectivités (commune / métropole)', 'rate' => 'Mise à disposition bâtiment ou foncier', 'type' => 'Nature'],
                ],
            ],

            // -- Modèles de référence -----------------------------------------------
            'references' => [
                'eyebrow' => 'Expériences de référence',
                'title' => 'Ce qui a déjà fonctionné',
                'lead' => 'Vita s\'appuie sur des modèles éprouvés en Europe et dans le monde.',
                'cases' => [
                    [
                        'name' => 'Housing First (Finlande)',
                        'country' => 'Finlande',
                        'period' => 'Depuis 2008',
                        'result' => '−35 % de sans-abrisme en 15 ans. Le seul pays d\'Europe à avoir réduit durablement le nombre de sans-abris. Coût net inférieur à l\'urgence grâce à la réduction des passages aux urgences et en prison.',
                        'link' => 'Y-Foundation Finland',
                    ],
                    [
                        'name' => 'Récup\'Toit',
                        'country' => 'France',
                        'period' => 'Bordeaux, depuis 2018',
                        'result' => 'Réhabilitation de bureaux vacants en micro-logements. 120 personnes relogées en 5 ans, coût de réhabilitation moyen : 28 000 € par unité (vs 80 000 € pour du neuf).',
                        'link' => 'recuptoit.fr',
                    ],
                    [
                        'name' => 'Community Land Trust Bruxelles',
                        'country' => 'Belgique',
                        'period' => 'Depuis 2012',
                        'result' => '200 logements en propriété collective dissociée — le foncier reste collectif, seul le logement est cédé. Loyers 30 à 40 % sous le marché à perpétuité.',
                        'link' => 'cltb.be',
                    ],
                    [
                        'name' => 'Tiny House Movement (Allemagne)',
                        'country' => 'Allemagne',
                        'period' => 'Berlin, Cologne, depuis 2015',
                        'result' => 'Villages de micro-habitats écologiques sur friches urbaines pour personnes sans domicile. Empreinte carbone 80 % inférieure à un appartement standard.',
                        'link' => 'tinyhouse-university.com',
                    ],
                    [
                        'name' => 'PERI 3D Construction — Mehrfamilienhaus Wallenhausen',
                        'country' => 'Allemagne',
                        'period' => 'Wallenhausen, Bavière 2021',
                        'result' => '1er immeuble collectif imprimé en 3D d\'Allemagne : 380 m², 3 étages, 5 appartements, structure imprimée en 72 h par l\'imprimante COBOD BOD2. Murs triple-coque avec isolation en cavité, mobilier 3D intégré. Coût de construction 15–20 % inférieur au conventionnel ; loyers alignés sur le bas de la fourchette locale. Tous les logements loués en moins d\'un an. Perspective Vita : une maison 3D peut être construite sur mesure pour des ménages fragiles, avec espaces modulables et accessibilité intégrée d\'emblée.',
                        'link' => 'peri3dconstruction.com/en/mehrfamilienhaus-wallenhausen',
                    ],
                ],
            ],


            // -- Bailleurs partenaires SVG ------------------------------------------
            'bailleur_incentives' => [
                'eyebrow' => 'Bailleurs partenaires',
                'title' => 'Louer à des bénéficiaires SVG : des aides renforcées',
                'lead' => 'Les propriétaires qui acceptent des locataires titulaires d\'un Compte de Dépenses Conditionnées (CDC) et s\'engagent à une mise en norme écologique bénéficient d\'un cumul d\'aides majoré — jusqu\'à 65 % des travaux couverts.',
                'aids' => [
                    [
                        'name' => 'Loc\'Avantages + Bonus Vita',
                        'rate' => 'Déduction fiscale 15–65 % des loyers',
                        'condition' => 'Loyer social ou très social · Locataires CDC acceptés · Conventionnement Anah 6 ans min.',
                        'type' => 'Fiscal',
                    ],
                    [
                        'name' => 'MaPrimeRénov\' Bailleur',
                        'rate' => 'Jusqu\'à 50 % des travaux de rénovation',
                        'condition' => 'Gain énergétique ≥ 2 classes DPE · Engagement de loyer plafonné · Locataires ressources modestes',
                        'type' => 'Subvention',
                    ],
                    [
                        'name' => 'Aide complémentaire Vita',
                        'rate' => '+10 % sur le taux Anah de base',
                        'condition' => 'Attestation d\'acceptation de locataires CDC/SVG · Mise aux normes BEPOS ou BBC Rénovation',
                        'type' => 'Subvention spécifique',
                    ],
                    [
                        'name' => 'TVA à 5,5 %',
                        'rate' => 'vs 20 % en taux normal',
                        'condition' => 'Travaux d\'amélioration énergétique sur résidence principale locative',
                        'type' => 'Taux réduit',
                    ],
                    [
                        'name' => 'Exonération taxe foncière',
                        'rate' => 'Jusqu\'à 25 ans',
                        'condition' => 'Bâtiment labellisé BBC ou BEPOS réhabilité en site Vita · Convention avec commune partenaire',
                        'type' => 'Exonération',
                    ],
                ],
                'note' => 'Ces aides sont cumulables dans le cadre du conventionnement Anah et de la convention Vita. Un accompagnateur France Rénov\' peut prendre en charge le montage du dossier (prestation gratuite pour les bailleurs modestes).',
            ],

            // -- Références doctrinales ---------------------------------------------
            'doctrinal' => [
                'eyebrow' => 'Références doctrinales',
                'title' => 'Deux visions pour guider Vita',
                'lead' => 'Vita s\'appuie sur deux œuvres structurantes pour ancrer ses choix techniques et son horizon politique.',
                'books' => [
                    [
                        'title' => 'Le Monde sans fin',
                        'authors' => 'Jean-Marc Jancovici & Christophe Blain',
                        'year' => '2021',
                        'publisher' => 'Dargaud (BD)',
                        'role' => 'Cadre énergétique',
                        'summary' => 'Analyse en flux d\'énergie de notre civilisation : retour sur investissement énergétique (EROI), décarbonation, limites des renouvelables, rôle du nucléaire. Vita intègre cette lecture : la réhabilitation réduit de 50 à 80 % la consommation énergétique d\'un bâtiment — levier incontournable de toute trajectoire bas-carbone crédible. Chaque site Vita vise un bilan énergie positive (BEPOS) conforme aux scénarios Shift Project.',
                    ],
                    [
                        'title' => 'Bienvenue en 2055',
                        'authors' => 'Magali Reghezza-Zitt',
                        'year' => '2026',
                        'publisher' => 'Éditions du Seuil (fiction scientifique) · Illustré par Marc Bati',
                        'role' => 'Horizon urbain',
                        'summary' => 'Fiction scientifique fondée sur les préconisations du GIEC : à quoi ressemble un monde réellement neutre en carbone en 2055 ? La ville de 2055 est dense, réhabilitée, accessible à pied, décarbonatée. Les quartiers mixtes remplacent les banlieues monofonctionnelles ; l\'agriculture urbaine et les espaces verts thérapeutiques sont intégrés dans le bâti. Vita anticipe ce futur : chaque éco-quartier Vita est conçu pour être encore pertinent en 2055, à zéro carbone opérationnel et avec une empreinte carbone grise maîtrisée.',
                    ],
                ],
            ],

            // -- Call to action ------------------------------------------------------
            'cta' => [
                'title' => 'Rejoindre le projet Vita',
                'body' => 'Vita cherche des partenaires : collectivités, propriétaires de bâtiments vacants, associations d\'insertion, financeurs solidaires, architectes spécialisés en réhabilitation écologique.',
                'link_label' => 'Nous contacter',
                'link_href' => '/contact',
                'secondary_label' => 'En savoir plus sur le Civitalisme',
                'secondary_href' => '/civitalisme',
            ],
        ];
    }

}