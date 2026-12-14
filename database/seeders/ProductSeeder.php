<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Contenu initial des landing pages des logiciels.
 * Tout est modifiable ensuite dans l'administration (Catalogue › Logiciels).
 */
class ProductSeeder extends Seeder
{
    private const HERO = ['gesko' => 'gesko-tableau.jpg', 'rapido' => 'rapido-graphique.jpg'];

    private const SHOTS = [
        'gesko' => ['gesko-caisse.jpg', 'gesko-stock.jpg', 'gesko-credits.jpg'],
        'rapido' => ['rapido-tableau.jpg', 'rapido-rapport.jpg'],
    ];

    public function run(): void
    {
        foreach ($this->products() as $index => $data) {
            $slug = $data['slug'];
            $extra = array_filter([
                'logo' => $this->publish("$slug.png"),
                'hero_image' => $this->publish(self::HERO[$slug] ?? null),
                'screenshots' => array_values(array_filter(array_map($this->publish(...), self::SHOTS[$slug] ?? []))),
            ]);

            Product::query()->updateOrCreate(['slug' => $slug], [...$data, ...$extra, 'sort' => $index + 1]);
        }
    }

    /** Copie une image livrée avec le site vers le disque public, où l'admin peut la remplacer. */
    protected function publish(?string $file): ?string
    {
        if (! $file || ! is_file($source = public_path("assets/images/products/$file"))) {
            return null;
        }

        Storage::disk('public')->put("products/$file", file_get_contents($source));

        return "products/$file";
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected function products(): array
    {
        return [
            [
                'stats' => [],
                'modules' => [],
                'plans' => [],
                'name' => 'GESKO',
                'slug' => 'gesko',
                'category' => 'Gestion de boutique',
                'color' => '#1E4E8C',
                'icon' => 'store',
                'tagline' => 'Les ventes, le stock et les dettes de vos boutiques au même endroit.',
                'summary' => 'GESKO remplace le cahier de la boutique : la caisse, le stock, les crédits clients, les achats et les dépenses, sur un ou plusieurs points de vente. Sur ordinateur et sur téléphone.',
                'hero_title' => 'Le cahier se perd. GESKO garde tout.',
                'hero_subtitle' => 'Vous vendez à la caisse, le stock se met à jour, les dettes sont notées au nom du client. Le soir, vous savez ce que chaque boutique a fait.',
                'description' => '<p>Dans beaucoup de boutiques, les crédits sont dans un cahier, le stock dans la tête du vendeur et le bénéfice reste une estimation.</p><p><strong>GESKO met ces informations à jour à chaque vente.</strong> Le patron suit ses boutiques depuis son téléphone, les montants sont en francs CFA.</p>',
                'features' => [
                    [
                        'icon' => 'receipt',
                        'title' => 'Caisse',
                        'description' => 'Vente au comptant ou à crédit, remises, ticket 80 mm ou facture A4, partage en PDF sur WhatsApp.',
                    ],
                    [
                        'icon' => 'warehouse',
                        'title' => 'Stock',
                        'description' => 'Ruptures, seuils, inventaires, sorties hors vente et transferts entre boutiques.',
                    ],
                    [
                        'icon' => 'coins',
                        'title' => 'Crédits clients',
                        'description' => 'Qui doit combien, depuis quand, et chaque règlement enregistré.',
                    ],
                    [
                        'icon' => 'truck',
                        'title' => 'Achats et fournisseurs',
                        'description' => 'Approvisionnements, quantités reçues et rachats.',
                    ],
                    [
                        'icon' => 'bar-chart',
                        'title' => 'Chiffre et bénéfice',
                        'description' => 'Chiffre d’affaires, bénéfice des ventes, dépenses et montants à recouvrer.',
                    ],
                    [
                        'icon' => 'store',
                        'title' => 'Plusieurs boutiques',
                        'description' => 'Chaque point de vente a son stock et ses vendeurs, avec une vue d’ensemble.',
                    ],
                ],
                'audiences' => [
                    [
                        'label' => 'Boutiques et supérettes',
                    ],
                    [
                        'label' => 'Mode et habillement',
                    ],
                    [
                        'label' => 'Téléphonie (suivi IMEI)',
                    ],
                    [
                        'label' => 'Grossistes',
                    ],
                ],
                'benefits' => [
                    [
                        'title' => 'Les dettes ne se perdent plus',
                        'description' => 'Chaque crédit est rattaché à un client et à une vente.',
                    ],
                    [
                        'title' => 'Le stock est à jour',
                        'description' => 'Chaque vente le diminue, sans ressaisie.',
                    ],
                    [
                        'title' => 'Chacun voit ce qui le concerne',
                        'description' => 'Les droits se règlent par rôle et par boutique.',
                    ],
                ],
                'integrations' => [
                    [
                        'label' => 'Rapido, l’assistant',
                    ],
                    [
                        'label' => 'Imprimante ticket',
                    ],
                    [
                        'label' => 'Partage WhatsApp et e-mail',
                    ],
                    [
                        'label' => 'Aide au remplissage e-SECeF (option)',
                    ],
                ],
                'steps' => [
                    [
                        'title' => 'Vos produits',
                        'description' => 'On saisit ou on importe le catalogue et le stock de départ.',
                    ],
                    [
                        'title' => 'Votre équipe',
                        'description' => 'On crée les vendeurs et leurs droits.',
                    ],
                    [
                        'title' => 'La première vente',
                        'description' => 'On forme à la caisse, sur place.',
                    ],
                ],
                'faqs' => [
                    [
                        'question' => 'Sur quels appareils fonctionne GESKO ?',
                        'answer' => 'Sur navigateur, sur Android, sur iPhone et sur Windows.',
                    ],
                ],
                'seo_description' => 'GESKO, le logiciel de gestion de boutique d’IMR Digital : caisse, stock, crédits clients, achats, dépenses et multi-points de vente, en FCFA.',
            ],
            [
                'stats' => [],
                'modules' => [],
                'plans' => [],
                'name' => 'Distri',
                'slug' => 'distri',
                'category' => 'Production et distribution',
                'color' => '#159A6B',
                'icon' => 'truck',
                'tagline' => 'De l’usine à l’encaissement, chaque carton et chaque franc sont suivis.',
                'summary' => 'Distri est fait pour les industriels et les distributeurs : production, entrepôts, boutiques, tournées des commerciaux, versements et inventaires dans une seule application.',
                'hero_title' => 'Vous produisez, vous livrez. Distri compte.',
                'hero_subtitle' => 'Ce qui sort de l’usine, ce qui entre en boutique, ce que le commercial vend en tournée et ce qu’il verse : tout se recoupe.',
                'description' => '<p>Entre l’atelier, le magasin, le camion et la caisse, les écarts se découvrent souvent à la fin du mois.</p><p><strong>Distri suit la marchandise à chaque passage de main.</strong> Les prises, les ventes, les retours et les versements sont validés par les personnes responsables. Le logiciel est déjà utilisé par une laiterie industrielle au Niger.</p>',
                'features' => [
                    [
                        'icon' => 'cpu',
                        'title' => 'Production',
                        'description' => 'Formules, matières premières consommées et contrôle qualité.',
                    ],
                    [
                        'icon' => 'warehouse',
                        'title' => 'Stocks par site',
                        'description' => 'Entrepôts et boutiques, avec inventaires comparés au stock théorique.',
                    ],
                    [
                        'icon' => 'route',
                        'title' => 'Sorties commerciales',
                        'description' => 'Ce qui est chargé, vendu, retourné ou échangé, et le net à verser.',
                    ],
                    [
                        'icon' => 'store',
                        'title' => 'Boutiques',
                        'description' => 'Prises, ventes, retours et déclassements, y compris sans réseau sur mobile.',
                    ],
                    [
                        'icon' => 'banknote',
                        'title' => 'Versements',
                        'description' => 'Montant, mode de paiement, photo du reçu, puis validation ou rejet.',
                    ],
                    [
                        'icon' => 'shield-check',
                        'title' => 'Rôles et journal',
                        'description' => 'Chacun a ses droits et les actions sensibles sont tracées.',
                    ],
                ],
                'audiences' => [
                    [
                        'label' => 'Laiteries et agroalimentaire',
                    ],
                    [
                        'label' => 'Industriels',
                    ],
                    [
                        'label' => 'Distributeurs',
                    ],
                    [
                        'label' => 'Réseaux de boutiques',
                    ],
                ],
                'benefits' => [
                    [
                        'title' => 'Des écarts visibles tôt',
                        'description' => 'Le stock théorique se compare au stock compté, en francs.',
                    ],
                    [
                        'title' => 'Des versements contrôlés',
                        'description' => 'Chaque versement attend une validation.',
                    ],
                    [
                        'title' => 'Des modules au choix',
                        'description' => 'Boutiques, commerciaux, production : on active ce qui sert.',
                    ],
                ],
                'integrations' => [
                    [
                        'label' => 'Application mobile',
                    ],
                    [
                        'label' => 'PDF et tickets',
                    ],
                ],
                'steps' => [
                    [
                        'title' => 'On regarde votre circuit',
                        'description' => 'Qui produit, qui livre, qui encaisse.',
                    ],
                    [
                        'title' => 'On paramètre',
                        'description' => 'Sites, produits, prix par circuit et droits.',
                    ],
                    [
                        'title' => 'On forme les équipes',
                        'description' => 'Sur place, poste par poste.',
                    ],
                ],
                'faqs' => [
                    [
                        'question' => 'Faut-il faire de la production pour utiliser Distri ?',
                        'answer' => 'Non. Les modules s’activent selon votre activité.',
                    ],
                ],
                'seo_description' => 'Distri, le logiciel d’IMR Digital pour producteurs et distributeurs : production, stocks, boutiques, sorties commerciales et versements.',
            ],
            [
                'stats' => [],
                'modules' => [],
                'plans' => [],
                'name' => 'Rapido',
                'slug' => 'rapido',
                'category' => 'Assistant IA pour logiciels de gestion',
                'color' => '#0B8F6A',
                'icon' => 'message',
                'tagline' => 'Posez la question, Rapido va chercher la réponse dans votre logiciel.',
                'summary' => 'Rapido est un assistant qui se branche sur votre logiciel de gestion. Vous écrivez ou vous parlez, il répond avec des chiffres, des tableaux et des graphiques. Il est déjà intégré à GESKO.',
                'hero_title' => '« Combien on a vendu cette semaine ? » Demandez.',
                'hero_subtitle' => 'Plus besoin de chercher le bon menu. Rapido comprend la question, lit vos données avec vos droits et répond.',
                'description' => '<p>Les chiffres sont dans le logiciel, mais encore faut-il savoir où cliquer.</p><p><strong>Rapido répond à la question posée.</strong> Il ne remplace pas votre logiciel et n’accède pas directement à sa base : il passe par les accès que votre logiciel autorise. Toute écriture vous est proposée et attend votre confirmation.</p>',
                'features' => [
                    [
                        'icon' => 'message',
                        'title' => 'Questions en français',
                        'description' => 'Ventes, stocks, versements : posez la question comme à un collègue.',
                    ],
                    [
                        'icon' => 'bar-chart',
                        'title' => 'Tableaux et graphiques',
                        'description' => 'Les résultats se lisent à l’écran et se copient dans Excel.',
                    ],
                    [
                        'icon' => 'file-text',
                        'title' => 'Rapports à partager',
                        'description' => 'Un lien ou un export CSV pour ceux qui n’ont pas la question à poser.',
                    ],
                    [
                        'icon' => 'headset',
                        'title' => 'Voix',
                        'description' => 'Dictez la question et écoutez la réponse.',
                    ],
                    [
                        'icon' => 'scan',
                        'title' => 'Bordereau en photo',
                        'description' => 'Rapido lit le bon de livraison et propose la saisie.',
                    ],
                    [
                        'icon' => 'shield-check',
                        'title' => 'Vos droits respectés',
                        'description' => 'Chaque utilisateur ne voit que ce que son compte permet.',
                    ],
                ],
                'audiences' => [
                    [
                        'label' => 'Gérants et directeurs',
                    ],
                    [
                        'label' => 'Équipes commerciales',
                    ],
                    [
                        'label' => 'Éditeurs de logiciels de gestion',
                    ],
                ],
                'benefits' => [
                    [
                        'title' => 'La réponse tout de suite',
                        'description' => 'Sans préparer un rapport.',
                    ],
                    [
                        'title' => 'Rien ne s’écrit seul',
                        'description' => 'Vous confirmez avant toute modification.',
                    ],
                    [
                        'title' => 'Un seul assistant, plusieurs logiciels',
                        'description' => 'Chaque organisation garde ses données et ses règles.',
                    ],
                ],
                'integrations' => [
                    [
                        'label' => 'GESKO',
                    ],
                    [
                        'label' => 'Votre ERP, par API',
                    ],
                ],
                'steps' => [
                    [
                        'title' => 'Connexion',
                        'description' => 'On déclare ce que Rapido a le droit de lire et de proposer.',
                    ],
                    [
                        'title' => 'Réglages',
                        'description' => 'Contexte de votre activité, quotas et voix.',
                    ],
                    [
                        'title' => 'Utilisation',
                        'description' => 'Le chat apparaît dans votre logiciel.',
                    ],
                ],
                'faqs' => [
                    [
                        'question' => 'Rapido fonctionne-t-il sans GESKO ?',
                        'answer' => 'Oui, avec un logiciel capable d’exposer une API et de gérer les droits de ses utilisateurs.',
                    ],
                ],
                'seo_description' => 'Rapido, l’assistant conversationnel d’IMR Digital pour logiciels de gestion : questions en français, tableaux, graphiques et voix.',
            ],
            [
                'name' => 'DocuCore',
                'slug' => 'docucore',
                'category' => 'Gestion électronique de documents',
                'tagline' => 'Tous vos documents, archivés, retrouvés et validés en quelques secondes.',
                'summary' => 'DocuCore numérise, classe et sécurise l\'ensemble de vos documents. Recherche plein texte, circuits de validation et archivage à valeur probante : fini les dossiers perdus.',
                'color' => '#3B5BDB',
                'icon' => 'file-search',
                'hero_title' => 'La mémoire documentaire de votre organisation, enfin maîtrisée',
                'hero_subtitle' => 'Numérisez, classez, partagez et validez vos documents depuis une plateforme unique, sécurisée et accessible partout — même avec une connexion limitée.',
                'description' => '<p>Courriers, contrats, factures, dossiers du personnel : dans la plupart des organisations, les documents sont dispersés entre armoires, disques durs et boîtes e-mail. Retrouver la bonne version prend du temps, et les pertes coûtent cher.</p><p><strong>DocuCore centralise tout votre patrimoine documentaire</strong> dans un espace unique. Chaque document est indexé automatiquement (OCR), rangé selon votre plan de classement et protégé par des droits d\'accès précis. Les circuits de validation remplacent les parapheurs, et chaque action est tracée.</p>',
                'stats' => [],
                'features' => [
                    ['icon' => 'scan', 'title' => 'Numérisation & OCR', 'description' => 'Scannez par lots, la reconnaissance de caractères rend chaque document consultable par son contenu.'],
                    ['icon' => 'search', 'title' => 'Recherche plein texte', 'description' => 'Retrouvez un document par un mot, un montant, une date ou une métadonnée, en quelques secondes.'],
                    ['icon' => 'git-branch', 'title' => 'Circuits de validation', 'description' => 'Définissez des workflows d\'approbation : visas, relances automatiques et historique complet.'],
                    ['icon' => 'pen', 'title' => 'Signature électronique', 'description' => 'Faites signer vos documents en ligne, sans impression, avec horodatage et preuve d\'intégrité.'],
                    ['icon' => 'archive', 'title' => 'Archivage probant', 'description' => 'Durées de conservation, versions figées et empreintes numériques pour une valeur légale durable.'],
                    ['icon' => 'lock', 'title' => 'Droits & confidentialité', 'description' => 'Accès par service, par dossier ou par document ; chiffrement des données au repos et en transit.'],
                ],
                'modules' => [
                    ['icon' => 'folder', 'title' => 'Classement', 'description' => 'Un plan de classement à votre image, appliqué automatiquement à chaque nouveau document.', 'items' => "Arborescence personnalisable\nMétadonnées et étiquettes\nModèles de dossiers\nGestion des versions"],
                    ['icon' => 'mail', 'title' => 'Courrier', 'description' => 'Enregistrez, affectez et suivez le courrier entrant et sortant jusqu\'à sa réponse.', 'items' => "Registre arrivée / départ\nAffectation aux services\nAlertes de délai\nAccusés de réception"],
                    ['icon' => 'git-branch', 'title' => 'Workflows', 'description' => 'Automatisez les circuits de validation de vos factures, contrats et demandes internes.', 'items' => "Éditeur visuel de circuits\nVisas et délégations\nRelances automatiques\nTableaux de suivi"],
                    ['icon' => 'archive', 'title' => 'Archives', 'description' => 'Conservez vos documents dans le respect des obligations légales, avec un sort final maîtrisé.', 'items' => "Règles de conservation\nEmpreintes et horodatage\nBordereaux d'élimination\nExport normalisé"],
                    ['icon' => 'users', 'title' => 'Espace collaboratif', 'description' => 'Partagez des dossiers avec vos partenaires externes, en toute sécurité.', 'items' => "Liens de partage expirables\nCommentaires et annotations\nDépôt de documents externe\nNotifications"],
                ],
                'steps' => [
                    ['title' => 'Audit documentaire', 'description' => 'Nous analysons vos flux et définissons ensemble le plan de classement.'],
                    ['title' => 'Reprise de l\'existant', 'description' => 'Vos archives papier et numériques sont importées et indexées.'],
                    ['title' => 'Paramétrage des circuits', 'description' => 'Droits, workflows et modèles sont configurés pour chaque service.'],
                    ['title' => 'Formation & lancement', 'description' => 'Vos équipes sont formées, DocuCore devient le réflexe quotidien.'],
                ],
                'benefits' => [
                    ['title' => 'Des recherches instantanées', 'description' => 'Plus besoin de fouiller les armoires : tout est retrouvé en quelques secondes.'],
                    ['title' => 'Des validations plus rapides', 'description' => 'Les circuits numériques divisent par trois les délais d\'approbation.'],
                    ['title' => 'Une conformité sans effort', 'description' => 'Traçabilité, durées de conservation et preuves d\'intégrité intégrées.'],
                    ['title' => 'Des économies concrètes', 'description' => 'Moins de papier, d\'impressions, d\'espace de stockage et de temps perdu.'],
                ],
                'audiences' => [
                    ['icon' => 'landmark', 'label' => 'Administrations'],
                    ['icon' => 'building', 'label' => 'Entreprises'],
                    ['icon' => 'banknote', 'label' => 'Banques & assurances'],
                    ['icon' => 'briefcase', 'label' => 'Cabinets & études'],
                    ['icon' => 'globe', 'label' => 'ONG & projets'],
                ],
                'integrations' => [
                    ['label' => 'Scanners réseau'], ['label' => 'Messagerie e-mail'], ['label' => 'Microsoft Office'], ['label' => 'ERP & comptabilité'], ['label' => 'Annuaire LDAP'], ['label' => 'API REST'],
                ],
                'plans' => [
                    ['name' => 'Essentiel', 'description' => 'Pour les petites équipes qui démarrent leur dématérialisation.', 'price' => 'Sur devis', 'period' => 'par mois, jusqu\'à 10 utilisateurs', 'features' => "Classement et recherche plein texte\nOCR inclus\n100 Go de stockage\nSupport par e-mail", 'highlighted' => false, 'cta' => 'Demander un devis'],
                    ['name' => 'Business', 'description' => 'Pour les organisations qui automatisent leurs circuits.', 'price' => 'Sur devis', 'period' => 'par mois, jusqu\'à 50 utilisateurs', 'features' => "Tout Essentiel\nWorkflows et signature électronique\nModule courrier\n1 To de stockage\nSupport prioritaire", 'highlighted' => true, 'cta' => 'Demander une démo'],
                    ['name' => 'Entreprise', 'description' => 'Pour les grands comptes et les installations sur site.', 'price' => 'Sur mesure', 'period' => 'utilisateurs illimités', 'features' => "Tout Business\nInstallation sur vos serveurs\nArchivage probant\nSSO / LDAP\nAccompagnement dédié", 'highlighted' => false, 'cta' => 'Nous contacter'],
                ],
                'faqs' => [
                    ['question' => 'Mes documents sont-ils en sécurité ?', 'answer' => 'Oui. Les données sont chiffrées en transit et au repos, sauvegardées chaque jour, et l\'accès est contrôlé par des droits précis. Chaque consultation et modification est tracée.'],
                    ['question' => 'Peut-on installer DocuCore sur nos propres serveurs ?', 'answer' => 'Oui, DocuCore est disponible en cloud (hébergé par IMR Digital) ou en installation sur site, sur votre infrastructure.'],
                    ['question' => 'Comment reprendre nos archives existantes ?', 'answer' => 'Nos équipes vous accompagnent : import de fichiers numériques en masse, et numérisation de vos archives papier avec indexation automatique.'],
                    ['question' => 'DocuCore fonctionne-t-il avec une connexion limitée ?', 'answer' => 'L\'interface est optimisée pour les connexions lentes, et les envois de fichiers volumineux reprennent automatiquement en cas de coupure.'],
                ],
                'seo_description' => 'DocuCore, la GED d\'IMR Digital : numérisation, OCR, recherche plein texte, workflows de validation, signature électronique et archivage probant.',
            ],
        ];
    }
}
