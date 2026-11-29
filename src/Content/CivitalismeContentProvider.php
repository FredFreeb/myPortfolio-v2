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
 * Circuit (décision du 29 novembre 2026) : les EuroE recirculent entre entreprises agréées ;
 * seule la part convertie en euros pour sortir du circuit (taux de fuite) coûte au budget.
 * Taux de fuite estimé : ≈ 8 % (6 à 11 %) = contenu en importations hors UE d’un panier essentiel produit en Europe
 * (Insee Première n° 1756, données 2015 ; part hors UE des importations ≈ 45 à 55 %, douanes 2024).
 * Boost : recirculation 75 % × (1 − 8 %) = 69 % par tour ; 4 tours ≈ 2,50 EuroE de ventes par EuroE versé.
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
                'title'   => 'L’EuroE tourne dans l’économie avant d’en sortir',
                'lead'    => 'Les aides sont versées en EuroE, une monnaie à part du marché classique, qui reste en euros. Une fois dépensé, l’EuroE ne disparaît pas : le commerçant paie ses fournisseurs avec, qui paient à leur tour d’autres entreprises agréées. Il n’est converti en euros que pour ce qui ne peut pas se payer en EuroE.',
                'steps' => [
                    ['title' => 'Calcul', 'body' => 'L’Agence européenne du Socle Vital compare les ressources du foyer au panier vital, avec les données que l’administration possède déjà.'],
                    ['title' => 'Émission', 'body' => 'La Banque centrale européenne émet les EuroE à partir de montants globaux. Votre banque les crédite sur votre compte CDC le 1er du mois.'],
                    ['title' => 'Dépense', 'body' => 'Vous payez par carte vos dépenses essentielles chez un commerçant agréé : loyer, courses, énergie, transport, santé, éducation, téléphone.'],
                    ['title' => 'Recirculation', 'body' => 'Le commerçant paie ses fournisseurs et sous-traitants agréés en EuroE, qui font de même. Le même EuroE fait plusieurs tours : c’est le « boost ».'],
                    ['title' => 'Sortie', 'body' => 'Un agriculteur paie ses semences et son matériel européens en EuroE, mais pas l’essence de son tracteur. Pour cette part seulement, sa banque convertit ses EuroE en euros. Ces conversions sont le coût réel.'],
                    ['title' => 'Fin du mois', 'body' => 'Le solde non dépensé des foyers expire, puis le droit est recalculé.'],
                ],
                'boost' => 'Si, à chaque tour, 75 % des EuroE reçus sont redépensés dans le circuit et que 8 % de ces dépenses en sortent, 1 EuroE dépensé par un foyer fait environ 2,50 EuroE de ventes dans des entreprises européennes en quatre tours (1 + 0,69 + 0,48 + 0,33).',
                'note' => 'Taux de fuite estimé à partir des comptes nationaux : un panier essentiel produit en Europe contient environ 16 % d’importations indirectes (énergie, pièces, matières), dont la moitié environ vient de l’Union. Reste environ 8 % hors Union, entre 6 et 11 % selon les hypothèses (Insee, données 2015 ; douanes, 2024). C’est une estimation, pas une mesure sur le terrain. Les 75 % redépensés restent une hypothèse, et des ventes cumulées ne sont pas de la richesse créée. L’estimation suppose que salaires et impôts ne forcent pas de conversion : si les entreprises devaient convertir pour les payer, la fuite serait bien plus élevée.',
                'shield' => [
                    'title' => 'Un amortisseur face à l’inflation importée',
                    'lead' => 'Quand le prix de l’essence monte, les dépenses essentielles payées en EuroE dépendent surtout de ce qui est produit en Europe :',
                    'items' => [
                        ['title' => 'Électricité', 'body' => 'produite en Europe, en France surtout nucléaire et renouvelable : payée en EuroE.'],
                        ['title' => 'Voiture', 'body' => 'un modèle éligible fabriqué en Europe, comme ceux de Renault, Peugeot, Škoda ou BMW, et son entretien : payés en EuroE.'],
                        ['title' => 'Assurance', 'body' => 'payée en EuroE, sauf si l’assureur est établi hors d’Europe.'],
                        ['title' => 'Train et transports peu polluants', 'body' => 'payés en EuroE.'],
                        ['title' => 'Alimentation', 'body' => 'produite en Europe : les pommes de terre oui, le café ou les bananes non.'],
                        ['title' => 'Essence', 'body' => 'pas payable en EuroE. Quand un producteur en a besoin, sa banque convertit cette part seulement.'],
                    ],
                    'note' => 'Une hausse de l’essence ne pèse donc que sur la petite part importée des coûts des produits du circuit. Cela ne protège pas d’une hausse des prix due à la création de monnaie elle-même, qui reste à modéliser.',
                ],
            ],

            'amount' => [
                'eyebrow' => 'Le montant',
                'title'   => 'Plus vous gagnez, moins le complément est élevé',
                'lead'    => 'Mais il baisse moins vite que vos ressources ne montent : gagner plus augmente toujours le total.',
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
                    'rule'  => 'Le panier compte 1 pour le premier adulte, 0,5 par adulte en plus et 0,3 par enfant. La franchise reste à 306 €.',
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
                    ['status' => 'later', 'label' => 'Remplacé progressivement', 'items' => ['Retraites des personnes nées à partir des années 1980, génération par génération', 'Avec une épargne retraite d’entreprise en complément']],
                    ['status' => 'apart', 'label' => 'Traité à part', 'items' => ['Handicap : des compléments dédiés, en plus du socle', 'Aide aux entreprises en difficulté : à modéliser']],
                    ['status' => 'same', 'label' => 'Inchangé', 'items' => ['Salaires, salaire minimum et conventions collectives', 'Retraites des générations plus âgées', 'Euro classique, épargne et propriété']],
                ],
                'warning' => 'L’assurance chômage actuelle dépend de l’ancien salaire, pas le complément. Une personne qui perd un emploi bien payé peut toucher nettement moins qu’aujourd’hui.',
            ],

            'cost' => [
                'eyebrow' => 'Le coût',
                'title'   => 'Ce qui coûte vraiment : la part qui sort du circuit',
                'lead'    => 'Premier ordre de grandeur pour la France, par an. Tout dépend du taux de fuite, estimé à partir des comptes nationaux mais jamais mesuré sur le terrain.',
                'highlight' => [
                    ['value' => '≈ 230 Md€', 'label' => 'EuroE versés aux foyers', 'detail' => 'environ 8 % du PIB, dépensés dans le circuit'],
                    ['value' => '≈ 18 Md€', 'label' => 'Coût réel estimé', 'detail' => 'conversions en euros avec un taux de fuite d’environ 8 % ; 14 à 25 Md€ entre 6 et 11 %', 'accent' => true],
                    ['value' => '≈ 120 Md€', 'label' => 'Aides remplacées', 'detail' => 'versées aujourd’hui en euros : chômage, minima, logement, famille'],
                ],
                'caveat' => 'Sur le papier, les aides remplacées dépassent le coût réel. Ce n’est pas un gain acquis : il suppose que les entreprises gardent et réutilisent les EuroE qu’elles reçoivent. Que deviennent ces EuroE accumulés, et faudra-t-il un jour les convertir ? Ce point reste à définir. Hors retraites et leur transition, handicap, aide aux entreprises et effets sur les prix.',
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
                    ['title' => 'Un boost pour l’économie européenne', 'body' => 'L’EuroE est dépensé et redépensé chez des entreprises agréées avant de sortir du circuit.'],
                    ['title' => 'Moins exposé à l’inflation importée', 'body' => 'Les dépenses essentielles payées en EuroE reposent sur la production européenne, pas sur l’essence importée.'],
                ],
                'cons'    => [
                    ['title' => 'Des perdants possibles', 'body' => 'Certaines personnes seraient moins couvertes qu’aujourd’hui, notamment après un salaire élevé.'],
                    ['title' => 'Un gain au travail limité', 'body' => 'Garder 30 centimes sur un euro peut freiner la reprise d’heures. À modéliser.'],
                    ['title' => 'Des retraites à financer deux fois', 'body' => 'Pendant environ 25 ans, pensions actuelles et montée en charge du socle se cumulent.'],
                    ['title' => 'Un cadre contraignant', 'body' => 'L’expiration mensuelle complique les grosses dépenses, et la liste des commerces agréés créera des cas limites.'],
                    ['title' => 'Un taux de fuite estimé, pas mesuré', 'body' => 'Tout le chiffrage en dépend. L’estimation de 8 % suppose que salaires et impôts ne forcent pas de conversion en euros.'],
                    ['title' => 'Des EuroE qui s’accumulent', 'body' => 'Ce que les entreprises gardent en EuroE, et pour combien de temps, reste à définir. Une masse croissante de monnaie peut aussi peser sur les prix.'],
                ],
            ],

            'faq' => [
                'eyebrow' => 'Questions',
                'title'   => 'Les questions fréquentes',
                'items'   => [
                    ['q' => 'Est-ce un revenu universel ?', 'a' => 'Non. Le montant dépend des ressources et de la composition du foyer, et il tombe à zéro au-delà d’un certain niveau de ressources.'],
                    ['q' => 'Qui calcule, qui crée la monnaie, qui verse ?', 'a' => 'L’Agence européenne du Socle Vital, à créer, calcule les droits. La Banque centrale européenne émet les EuroE à partir de montants globaux, sans choisir les bénéficiaires. Votre banque crédite votre compte, sans accéder au calcul ni aux données fiscales. Le commerçant agréé paie ses propres fournisseurs agréés en EuroE et ne les convertit en euros que pour ce qui doit être acheté hors du circuit.'],
                    ['q' => 'Qui paie ?', 'a' => 'Le budget paie les conversions : chaque fois qu’une entreprise doit transformer des EuroE en euros pour un achat hors du circuit. En France, ce serait environ 18 Md€ par an pour un taux de fuite estimé à 8 %, entre 14 et 25 Md€ de 6 à 11 %. En face, environ 120 Md€ d’aides versées aujourd’hui en euros seraient remplacées. Ce bilan repose sur des hypothèses non vérifiées, et le rôle prévu pour la BCE doit être validé juridiquement.'],
                    ['q' => 'Qu’est-ce que le taux de fuite ?', 'a' => 'C’est la part des EuroE convertie en euros, parce qu’une entreprise doit payer quelque chose qui ne se paie pas en EuroE, comme l’essence d’un tracteur ou une pièce fabriquée hors d’Europe. Plus il est bas, plus l’EuroE fait de tours dans l’économie et moins le dispositif coûte. D’après les comptes nationaux, environ 8 % de la valeur d’un panier essentiel produit en Europe vient d’importations hors Union (6 à 11 % selon les hypothèses). C’est une estimation : seule une expérimentation permettrait de le mesurer.'],
                    ['q' => 'Que deviennent ma retraite et les aides liées au handicap ?', 'a' => 'La retraite bascule progressivement pour les personnes nées à partir des années 1980, avec une épargne d’entreprise en complément ; les modalités restent à chiffrer. Les besoins liés au handicap font l’objet de compléments à part.'],
                    ['q' => 'Pourquoi l’argent expire-t-il à la fin du mois ?', 'a' => 'C’est un droit mensuel, pas une épargne. L’épargne reste en euros classiques. Une avance pour les grosses dépenses, comme une caution, est à l’étude.'],
                    ['q' => 'Les prix ne vont-ils pas monter ?', 'a' => 'Face à l’inflation importée, comme une hausse de l’essence, l’EuroE amortit le choc : électricité, voiture européenne, assurance, train et alimentation européenne se paient en EuroE et dépendent peu des importations. En revanche, une demande supplémentaire sur les biens essentiels, dont les loyers, et la création de monnaie peuvent faire monter les prix. Ces effets restent à modéliser.'],
                    ['q' => 'Est-ce réalisable, et qui porte le projet ?', 'a' => 'Le Civitalisme est un projet personnel, porté par une seule personne, sans étiquette partisane. Le projet demanderait une base juridique européenne et l’accord d’États membres sur des compétences aujourd’hui largement nationales. Rien n’est acquis.'],
                ],
            ],

            'glossary' => [
                'title' => 'Les mots du projet',
                'items' => [
                    ['term' => 'SVG', 'def' => 'Socle Vital Garanti : le droit au complément mensuel.'],
                    ['term' => 'CDC', 'def' => 'Compte de Dépenses Conditionnées : le compte qui reçoit le complément.'],
                    ['term' => 'EuroE', 'def' => 'La monnaie du CDC, utilisable seulement chez les commerçants agréés.'],
                    ['term' => 'Panier vital', 'def' => '120 % du seuil de pauvreté national, ajusté à la taille du foyer.'],
                    ['term' => 'Franchise', 'def' => 'La part des ressources qui ne réduit pas le complément.'],
                    ['term' => 'Taux de fuite', 'def' => 'La part des EuroE convertie en euros pour payer ce qui ne se paie pas en EuroE. Estimée à environ 8 %. C’est elle qui coûte au budget.'],
                    ['term' => 'Boost', 'def' => 'L’effet d’un EuroE redépensé plusieurs fois entre entreprises agréées : environ 2,50 EuroE de ventes pour 1 EuroE versé.'],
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
                'lead'    => 'La règle de calcul, le circuit de paiement, le coût, les points de droit à valider et un calendrier de travail. Document ouvert à la critique.',
            ],

            'nav' => [
                ['href' => '#regle', 'label' => 'La règle'],
                ['href' => '#simulateur-svg', 'label' => 'Simulateur'],
                ['href' => '#circuit', 'label' => 'Le circuit'],
                ['href' => '#cout', 'label' => 'Coût et risques'],
                ['href' => '#droit', 'label' => 'Droit'],
                ['href' => '#dialogue-social', 'label' => 'Dialogue social'],
                ['href' => '#feuille-de-route', 'label' => 'Calendrier'],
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
                    ['label' => 'Seuil de sortie', 'value' => 'Adulte seul : franchise + panier ÷ 0,7, soit environ 1,63 fois le panier.'],
                ],
                'countries' => $this->countryRows(),
                'source' => $this->countrySource(),
            ],

            'circuit' => [
                'eyebrow' => 'Le circuit',
                'title'   => 'Six étapes chaque mois',
                'lead'    => 'Trois fonctions séparées : l’Agence calcule, la BCE émet, les banques distribuent. Les EuroE recirculent ensuite entre entreprises agréées.',
                'steps'   => [
                    ['title' => 'Calcul', 'body' => 'L’Agence établit les droits à partir des données fiscales et sociales du mois précédent.'],
                    ['title' => 'Émission', 'body' => 'La BCE émet les EuroE à partir de montants globaux ; les banques créditent les comptes le 1er du mois.'],
                    ['title' => 'Dépense', 'body' => 'Le bénéficiaire paie chez un prestataire agréé, par des rails européens (TIPS, TARGET, Wero).'],
                    ['title' => 'Recirculation', 'body' => 'Le prestataire règle ses fournisseurs et sous-traitants agréés en EuroE ; ceux-ci font de même.'],
                    ['title' => 'Sortie', 'body' => 'Une entreprise convertit des EuroE en euros pour ses achats hors du circuit. La conversion est financée par le budget ; les EuroE convertis sont détruits.'],
                    ['title' => 'Expiration', 'body' => 'Le solde non dépensé des foyers disparaît en fin de mois, puis le droit est recalculé. Les règles de détention par les entreprises restent à fixer.'],
                ],
                'details' => [
                    [
                        'title' => 'La plateforme et la protection des données',
                        'items' => [
                            'Identité : portefeuille européen d’identité numérique, preuve de résidence et de situation familiale.',
                            'Registre à accès contrôlé, tenu par la BCE et les banques centrales nationales.',
                            'Seule l’Agence traite les données personnelles ; la BCE reçoit des montants globaux et les banques n’accèdent pas au calcul.',
                            'Contrôle : Cour des comptes européenne, autorités nationales, tableaux de bord publics en données agrégées.',
                        ],
                    ],
                    [
                        'title' => 'La Charte SVG : où l’EuroE est accepté',
                        'items' => [
                            'Logement : loyer et charges de la résidence principale.',
                            'Alimentation : produits de première nécessité, hors alcool et tabac.',
                            'Énergie : électricité, gaz et chaleur de la résidence principale.',
                            'Transport : transports publics et mobilités actives.',
                            'Santé : soins et produits reconnus par les systèmes de santé.',
                            'Éducation : scolarité et formation professionnelle certifiée.',
                            'Téléphone et internet.',
                            'Exclus : luxe, jeux d’argent, épargne, retrait et transfert. La liste serait publique et révisée chaque année.',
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
                'lead'    => 'En milliards d’euros par an. Le coût réel est la conversion des EuroE qui sortent du circuit ; il dépend d’un taux de fuite estimé à environ 8 %, jamais mesuré sur le terrain. Aucun total pour l’Union n’est avancé à ce stade.',
                'rows' => $this->costRows(),
                'tableNote' => $this->costNote(),
                'method' => $this->costMethod(),
                'risks' => [
                    ['title' => 'Taux de fuite', 'body' => 'En France, 14 à 25 Md€ de conversions par an entre 6 et 11 %. L’estimation repose sur des données de 2015 et suppose que salaires et impôts ne forcent pas de conversion : sinon, la fuite serait bien plus élevée.'],
                    ['title' => 'EuroE accumulés', 'body' => 'Les EuroE non convertis s’accumulent chez les entreprises. Leur durée de validité, leur plafond et leur éventuelle conversion future restent à définir ; c’est la condition du bilan affiché.'],
                    ['title' => 'Monnaie et prix', 'body' => 'Une monnaie qui circule entre entreprises augmente la masse monétaire : risque d’inflation, surtout sur le logement et l’énergie.'],
                    ['title' => 'Perdants du remplacement', 'body' => 'Sans lien avec l’ancien salaire, le socle couvre moins bien certains foyers que l’assurance chômage.'],
                    ['title' => 'Transition des retraites', 'body' => 'Double charge pendant environ 25 ans.'],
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
                    ['title' => 'Rôle de la BCE', 'body' => 'L’article 127 TFUE fixe ses missions et l’article 123 interdit le financement monétaire des pouvoirs publics. La compatibilité d’une émission destinée à financer un droit social, puis d’une monnaie qui circule entre entreprises, est la question la plus sensible.'],
                    ['title' => 'Coopération renforcée', 'body' => 'L’article 20 TUE permet à au moins neuf États d’avancer ensemble, mais pas dans les compétences exclusives de l’Union, dont la politique monétaire de la zone euro.'],
                    ['title' => 'Compétences sociales', 'body' => 'La protection sociale relève largement des États. La base légale de l’Agence et du droit au socle reste à déterminer.'],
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
                ],
                'proposals' => [
                    'Associer les partenaires sociaux dès la consultation.',
                    'Traiter les droits liés aux cotisations, puisque l’assurance chômage serait remplacée.',
                    'Créer un comité paritaire de suivi.',
                    'Négocier la formation et le partage des gains liés à l’automatisation.',
                ],
            ],

            'roadmap' => [
                'eyebrow' => 'Calendrier de travail',
                'title'   => 'Quatre phases, évaluées et réversibles',
                'lead'    => 'Calendrier indicatif proposé par le projet, sans engagement d’aucune institution.',
                'phases' => [
                    ['year' => '2026', 'title' => 'Documenter', 'body' => 'Publier la doctrine, ouvrir le simulateur, soumettre le droit et le chiffrage à la critique.'],
                    ['year' => '2027', 'title' => 'Expérimenter', 'body' => 'Pilote limité sur deux territoires : logement et alimentation, 20 000 foyers, 24 mois.'],
                    ['year' => '2028', 'title' => 'Tester le circuit', 'body' => 'EuroE et prestataires agréés dans le cadre du pilote, avec audit de la plateforme.'],
                    ['year' => '2029', 'title' => 'Décider', 'body' => 'Évaluer les résultats avant toute extension.'],
                ],
            ],

            'downloads' => [
                'eyebrow' => 'Téléchargements',
                'title' => 'Les 8 rapports thématiques',
                'lead' => 'Ces documents sont antérieurs au modèle actuel (formule, aides remplacées). Le principe de recirculation et de taux de fuite vient du rapport économique. En cas d’écart, cette page fait foi.',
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
        // Conversions = EuroE émis × taux de fuite (6 / 8 / 11 %). PIB implicite : FR 2 990, DE 4 590, CZ 348, BG 114 Md€.
        return [
            ['name' => 'Allemagne', 'gross' => '≈ 335', 'grossPct' => '7,3 %', 'range' => '20 à 37', 'central' => '≈ 27', 'centralPct' => '0,6 %', 'replaced' => '≈ 160'],
            ['name' => 'France', 'gross' => '≈ 230', 'grossPct' => '7,7 %', 'range' => '14 à 25', 'central' => '≈ 18', 'centralPct' => '0,6 %', 'replaced' => '≈ 120'],
            ['name' => 'Tchéquie', 'gross' => '≈ 24', 'grossPct' => '6,9 %', 'range' => '1,4 à 2,6', 'central' => '≈ 1,9', 'centralPct' => '0,6 %', 'replaced' => '≈ 7'],
            ['name' => 'Bulgarie', 'gross' => '≈ 8', 'grossPct' => '7,0 %', 'range' => '0,5 à 0,9', 'central' => '≈ 0,6', 'centralPct' => '0,6 %', 'replaced' => '≈ 1,3'],
        ];
    }

    private function costNote(): string
    {
        return 'En milliards d’euros par an ; pourcentages du PIB 2025. EuroE émis : chiffrage du complément versé aux foyers. Conversions : EuroE émis × taux de fuite de 6 à 11 %, 8 % en estimation centrale, calculé sur des données françaises et appliqué aux quatre pays. Aides remplacées : ordres de grandeur du document de travail pour la France ; pour les trois autres pays, prestations en espèces Eurostat (SESPROS 2024) de chômage, d’exclusion sociale et de famille, plus l’ensemble de l’aide au logement.';
    }

    /** @return list<string> */
    private function costMethod(): array
    {
        return [
            'Nombre d’adultes × 60 % sous le seuil de sortie × complément moyen égal à 40 % du panier × 12 mois. Adultes : environ 52 millions en France ; Eurostat au 1er janvier 2025 pour les autres pays (69,6 M, 8,8 M et 5,3 M).',
            'Les 60 % et les 40 % sont des hypothèses, identiques dans les quatre pays. Il faut les données de revenus par décile pour les remplacer par des mesures.',
            'La taille des foyers n’est pas modélisée : chaque adulte est compté avec un panier entier et les enfants ne sont pas comptés.',
            'Coût réel : seule la part des EuroE convertie en euros pèse sur le budget. Taux de fuite : contenu en importations indirectes d’un panier essentiel produit en Europe (≈ 16 %, Insee Première n° 1756, données 2015), multiplié par la part des importations venant de hors de l’Union (45 à 55 %, douanes 2024). Résultat : ≈ 8 %, entre 6 et 11 % avec les incertitudes sur le panier et l’ancienneté des données. Les achats directs hors Union sont exclus, puisqu’ils ne se paient pas en EuroE.',
            'Le bilan suppose que les EuroE non convertis restent dans le circuit. S’ils devaient un jour être convertis, le coût se rapprocherait des EuroE émis.',
            'Non compris : retraites et transition entre générations, compléments handicap, aide aux entreprises, effets de comportement, effets sur les prix, retours de TVA et d’activité.',
        ];
    }
}
