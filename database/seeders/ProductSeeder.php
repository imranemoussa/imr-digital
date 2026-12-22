<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Contenu initial des landing pages des logiciels.
 * Tout est modifiable ensuite dans l'administration (Catalogue › Logiciels).
 */
class ProductSeeder extends Seeder
{
    /*
     * Pas de capture d'écran par défaut : chaque logiciel a un dessin au trait (components/product-visual)
     * et un écran reconstruit en code (components/previews). Une capture ajoutée dans l'administration
     * (Catalogue › Logiciels › Médias) les remplace.
     */
    private const HERO = [];

    private const SHOTS = [];

    /** Vrais clients (créés par les migrations) et les logiciels qu'ils utilisent. */
    private const CLIENTS = ['La Laitière du Sahel' => ['distri'], 'Adnane Mobile' => ['gesko']];

    public function run(): void
    {
        foreach ($this->products() as $index => $data) {
            $slug = $data['slug'];
            // Relancer le seeder remet le contenu d'origine, captures comprises : on vide donc celles qui n'en ont pas.
            $extra = [
                ...array_filter(['logo' => $this->publish("$slug.png")]),
                'hero_image' => $this->publish(self::HERO[$slug] ?? null),
                'screenshots' => array_values(array_filter(array_map($this->publish(...), self::SHOTS[$slug] ?? []))),
            ];

            Product::query()->updateOrCreate(['slug' => $slug], [...$data, ...$extra, 'sort' => $index + 1]);
        }

        foreach (self::CLIENTS as $name => $slugs) {
            Client::query()->where('name', $name)->first()
                ?->products()->syncWithoutDetaching(Product::query()->whereIn('slug', $slugs)->pluck('id'));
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
                'stats' => [],
                'plans' => [],
                'name' => 'DocuCore',
                'slug' => 'docucore',
                'category' => 'Gestion de cabinet',
                'color' => '#3B5BDB',
                'icon' => 'briefcase',
                'tagline' => 'Les clients, les dossiers, les pièces et les audiences du cabinet, au même endroit.',
                'summary' => 'DocuCore est le logiciel de gestion des cabinets d’avocats, de notaires, d’huissiers et des cabinets comptables : clients, dossiers, documents, agenda des audiences, honoraires et assistant IA. Il s’installe sur le serveur du cabinet, avec une application mobile.',
                'hero_title' => 'Chaque dossier du cabinet, sur une seule page',
                'hero_subtitle' => 'Clients, pièces, audiences, échéances, honoraires et temps passé. DocuCore s’installe sur le serveur du cabinet : vos dossiers n’en sortent pas.',
                'description' => '<p>Dans un cabinet, un dossier vit à plusieurs endroits : les pièces dans une armoire ou sur un disque, les audiences dans un agenda, les échéances dans la tête de l’avocat, les honoraires dans un tableur.</p><p><strong>DocuCore les réunit dans la fiche du dossier.</strong> Chaque document est rattaché à un client et à un dossier, le texte des pièces scannées devient recherchable, et l’agenda prévient avant chaque audience. Le logiciel est installé sur un serveur, dans les locaux du cabinet : les données ne sont pas stockées chez un prestataire.</p>',
                'features' => [
                    [
                        'icon' => 'folder',
                        'title' => 'Clients et dossiers',
                        'description' => 'Références automatiques, procédure, avocat principal, sous-dossier pour l’appel, et l’équipe du dossier avec ses droits.',
                    ],
                    [
                        'icon' => 'file-text',
                        'title' => 'Documents et versions',
                        'description' => 'PDF, Word, Excel et images classés par type et par statut, avec l’aperçu dans le navigateur et chaque version gardée.',
                    ],
                    [
                        'icon' => 'search',
                        'title' => 'Recherche dans les scans',
                        'description' => 'Le texte des PDF scannés et des photos est lu automatiquement : une pièce se retrouve par ce qu’elle contient.',
                    ],
                    [
                        'icon' => 'calendar',
                        'title' => 'Agenda et rappels',
                        'description' => 'Audiences, rendez-vous et échéances, rappelés 3 jours et 2 jours avant, puis 1 h, 30 min et 15 min avant.',
                    ],
                    [
                        'icon' => 'clipboard-check',
                        'title' => 'Tâches et échéances',
                        'description' => 'Chaque tâche a son dossier, son responsable et sa date. Les retards ressortent en rouge, collaborateur par collaborateur.',
                    ],
                    [
                        'icon' => 'shield-check',
                        'title' => 'Droits et journal',
                        'description' => 'Lecture, écriture ou validation par dossier, pièces confidentielles, et un journal exportable de qui a fait quoi.',
                    ],
                ],
                'audiences' => [
                    ['label' => 'Cabinets d’avocats'],
                    ['label' => 'Notaires'],
                    ['label' => 'Huissiers et commissaires de justice'],
                    ['label' => 'Cabinets comptables'],
                    ['label' => 'Services juridiques d’entreprise'],
                ],
                'benefits' => [
                    [
                        'title' => 'Le dossier tient sur une page',
                        'description' => 'Pièces, audiences, tâches, temps passé et discussion de l’équipe, au même endroit.',
                    ],
                    [
                        'title' => 'Les audiences sont rappelées',
                        'description' => 'Par notification, et par e-mail si l’envoi est configuré.',
                    ],
                    [
                        'title' => 'Chacun voit ce qui le concerne',
                        'description' => 'Les pièces confidentielles ne s’ouvrent qu’aux personnes autorisées.',
                    ],
                    [
                        'title' => 'Les données restent au cabinet',
                        'description' => 'Le serveur est dans vos locaux et sauvegardé chaque nuit.',
                    ],
                ],
                'steps' => [
                    [
                        'title' => 'Le serveur',
                        'description' => 'Nous installons DocuCore sur un serveur, dans les locaux du cabinet.',
                    ],
                    [
                        'title' => 'Les comptes',
                        'description' => 'L’administrateur crée les comptes et choisit les droits de chaque collaborateur.',
                    ],
                    [
                        'title' => 'Les téléphones',
                        'description' => 'Chaque collaborateur scanne un QR code pour relier l’application au serveur.',
                    ],
                    [
                        'title' => 'Les modules',
                        'description' => 'Ils s’activent quand le cabinet en a besoin, sur place ou par code d’activation.',
                    ],
                ],
                'modules' => [
                    [
                        'icon' => 'file-text',
                        'title' => 'Modèles du cabinet',
                        'description' => 'Vos assignations, conclusions, contrats et mises en demeure, gardés tels quels, avec la mise en page et le logo du cabinet.',
                        'items' => "Classement par catégories et versions\nFichiers Word modifiés dans le navigateur\nNom du client, adresse et référence remplis seuls\nDocument final rangé dans le dossier du client",
                    ],
                    [
                        'icon' => 'coins',
                        'title' => 'Honoraires et temps',
                        'description' => 'Factures, paiements et temps passé, rattachés au client et au dossier.',
                        'items' => "Factures PDF aux couleurs du cabinet\nUn ou plusieurs paiements par facture\nTemps passé par dossier et par collaborateur\nTemps converti en lignes de facture\nEncaissements, encours et factures en retard",
                    ],
                    [
                        'icon' => 'message',
                        'title' => 'Assistant IA',
                        'description' => 'Il comprend les demandes en français, à l’écrit ou à la voix, et n’agit qu’avec les droits de la personne connectée.',
                        'items' => "Retrouver une pièce ou un dossier\nLire et résumer un document\nPréparer un dossier, une tâche, une audience ou une facture\nRien n’est modifié sans votre confirmation\nPièces confidentielles jamais transmises\nLecture des pièces scannées : parties, dates, montants",
                    ],
                    [
                        'icon' => 'smartphone',
                        'title' => 'Application mobile',
                        'description' => 'Sur Android et iPhone. Rien n’est gardé sur le téléphone : un appareil perdu ne laisse pas fuir les dossiers.',
                        'items' => "Clients, dossiers, agenda, tâches et factures\nUne pièce photographiée, rangée dans le bon dossier\nLa même conversation avec l’assistant que sur le site\nEn déplacement, par un tunnel sécurisé",
                    ],
                    [
                        'icon' => 'mail',
                        'title' => 'Messagerie et e-mails',
                        'description' => 'Les échanges de l’équipe et les e-mails aux clients, sans quitter le dossier.',
                        'items' => "Conversations individuelles ou de groupe\nUne discussion propre à chaque dossier\nE-mails envoyés depuis l’adresse du cabinet\nConfrères, huissiers, experts et banques dans les contacts",
                    ],
                    [
                        'icon' => 'pen',
                        'title' => 'Signatures et saisies',
                        'description' => 'Faire signer un document à distance, et suivre les saisies du recouvrement.',
                        'items' => "Lien de signature envoyé au signataire\nSuivi, relance ou annulation de la demande\nSaisies : type, montant, date de dépôt, dossiers liés",
                    ],
                ],
                'integrations' => [
                    ['label' => 'Navigateur, au bureau'],
                    ['label' => 'Application Android et iPhone'],
                    ['label' => 'Tunnel sécurisé en déplacement'],
                    ['label' => 'QR code pour relier un téléphone'],
                    ['label' => 'Word, Excel, PDF et images'],
                    ['label' => 'Exports PDF, CSV et Excel'],
                ],
                'faqs' => [
                    [
                        'question' => 'Où sont stockées nos données ?',
                        'answer' => 'Sur un serveur installé dans les locaux du cabinet. Les dossiers, les documents et la base de données ne sont pas hébergés chez un prestataire extérieur.',
                    ],
                    [
                        'question' => 'Comment DocuCore est-il vendu ?',
                        'answer' => 'Par modules. Le cabinet démarre avec le socle, puis active les modules dont il a besoin, quand il en a besoin. Le prix dépend des modules choisis : nous établissons un devis.',
                    ],
                    [
                        'question' => 'Peut-on travailler hors du cabinet ?',
                        'answer' => 'Oui, avec l’application mobile. En déplacement, le téléphone passe par un tunnel sécurisé, sans que le serveur soit ouvert à Internet.',
                    ],
                    [
                        'question' => 'Que se passe-t-il si un téléphone est perdu ?',
                        'answer' => 'L’application ne garde ni dossier ni document sur le téléphone, seulement la session et l’adresse du serveur. Les informations sont chargées depuis le serveur du cabinet au moment où on les consulte.',
                    ],
                    [
                        'question' => 'L’assistant IA voit-il nos pièces confidentielles ?',
                        'answer' => 'Non. Il ne reçoit que le texte nécessaire à la demande. Les documents confidentiels, les comptes, les mots de passe et les clés ne lui sont jamais transmis. La voix dictée est transcrite sur le serveur du cabinet, puis l’enregistrement est effacé.',
                    ],
                    [
                        'question' => 'Les données sont-elles sauvegardées ?',
                        'answer' => 'Une sauvegarde complète, base de données et fichiers, est faite chaque nuit sur le serveur du cabinet. Nous recommandons d’en garder aussi une copie hors du cabinet.',
                    ],
                    [
                        'question' => 'Peut-on ajouter un module plus tard ?',
                        'answer' => 'Oui. Il s’active sur place ou à distance par un code d’activation, sans réinstaller DocuCore.',
                    ],
                ],
                'seo_description' => 'DocuCore, le logiciel de gestion de cabinet d’IMR Digital : clients, dossiers, documents, agenda des audiences, honoraires et assistant IA, installé sur le serveur du cabinet.',
            ],
            [
                'stats' => [],
                'plans' => [],
                'name' => 'Sahel Fuel',
                'slug' => 'sahel-fuel',
                'category' => 'Stations-service',
                'color' => '#0E6E75',
                'icon' => 'gauge',
                'tagline' => 'Les index, les cuves, la caisse et les bons de chaque station, recoupés chaque jour.',
                'summary' => 'Sahel Fuel est le logiciel de pilotage des réseaux de stations-service : relevé des index de pompe, jaugeage des cuves, clôture des postes, approvisionnements, clients sous contrat, bons carburant et boutique. Une console web pour la direction, une application mobile pour les stations.',
                'hero_title' => 'Chaque litre vendu se retrouve dans la caisse',
                'hero_subtitle' => 'Le pompiste relève ses index avec une photo du compteur, la cuve est jaugée, le poste est clôturé. Sahel Fuel compare ce qui est sorti des pompes à ce qui est entré en caisse.',
                'description' => '<p>Dans un réseau de stations, les écarts se cachent entre le compteur de la pompe, la jauge de la cuve et le tiroir-caisse. Quand on les découvre à la fin du mois, il est trop tard pour savoir d’où ils viennent.</p><p><strong>Sahel Fuel les fait apparaître à la clôture de chaque poste.</strong> Les litres relevés aux pistolets donnent le montant attendu ; les espèces et les bons encaissés donnent le montant remis. La différence s’affiche tout de suite, et le gérant valide le poste en voyant les photos des compteurs.</p>',
                'features' => [
                    [
                        'icon' => 'gauge',
                        'title' => 'Index des pompes',
                        'description' => 'À l’ouverture et à la clôture du poste, chaque pistolet est relevé, avec la photo du compteur.',
                    ],
                    [
                        'icon' => 'database',
                        'title' => 'Cuves et jaugeages',
                        'description' => 'Le niveau de chaque cuve, le taux de remplissage et le seuil d’alerte. Une cuve jamais jaugée reste « inconnue », pas vide.',
                    ],
                    [
                        'icon' => 'wallet',
                        'title' => 'Clôture des postes',
                        'description' => 'Écart = espèces + bons − montant attendu. Manquants et excédents sont présentés séparément.',
                    ],
                    [
                        'icon' => 'truck',
                        'title' => 'Approvisionnements',
                        'description' => 'Chaque réception en cuve avec son bon de livraison. Un même bon ne peut pas être saisi deux fois.',
                    ],
                    [
                        'icon' => 'users',
                        'title' => 'Clients sous contrat',
                        'description' => 'Factures, règlements et reste à payer. Une facture qui dépasserait le plafond de crédit est refusée.',
                    ],
                    [
                        'icon' => 'alert-circle',
                        'title' => 'Anomalies et alertes',
                        'description' => 'Écarts de stock, ruptures proches, maintenance et contrôles terrain, signalés à la direction.',
                    ],
                ],
                'audiences' => [
                    ['label' => 'Réseaux de stations-service'],
                    ['label' => 'Distributeurs de carburant'],
                    ['label' => 'Stations indépendantes'],
                    ['label' => 'Gérants et pompistes'],
                ],
                'benefits' => [
                    [
                        'title' => 'L’écart se voit à la clôture',
                        'description' => 'Pas à la fin du mois : poste par poste, pompiste par pompiste.',
                    ],
                    [
                        'title' => 'Chaque relevé a sa preuve',
                        'description' => 'Photos des compteurs et des jauges, bons de livraison : une photo ne sert qu’une fois.',
                    ],
                    [
                        'title' => 'Le terrain travaille sans réseau',
                        'description' => 'L’application mobile enregistre hors ligne et envoie tout au retour de la connexion.',
                    ],
                    [
                        'title' => 'Chacun voit sa part',
                        'description' => 'Direction, gérant, contrôleur, comptable et pompiste ont chacun leurs droits et leurs écrans.',
                    ],
                ],
                'steps' => [
                    [
                        'title' => 'Votre installation',
                        'description' => 'Chaque société a sa propre installation, sa base de données et ses sauvegardes.',
                    ],
                    [
                        'title' => 'Vos stations',
                        'description' => 'Nous déclarons les pompes, les pistolets, les cuves et le prix de chaque carburant.',
                    ],
                    [
                        'title' => 'Vos équipes',
                        'description' => 'Chaque compte reçoit son rôle. Les pompistes installent l’application sur leur téléphone.',
                    ],
                    [
                        'title' => 'Vos modules',
                        'description' => 'Ils s’activent selon votre offre : bons carburant, boutique, rapports, maintenance.',
                    ],
                ],
                'modules' => [
                    [
                        'icon' => 'smartphone',
                        'title' => 'Application des stations',
                        'description' => 'Sur Android et iPhone, pour les pompistes et les gérants, y compris là où le réseau coupe.',
                        'items' => "Prise de poste avec le code agent\nIndex d’ouverture et de clôture, photo du compteur obligatoire\nJaugeage des cuves et signalement d’anomalie\nValidation des postes par le gérant\nSaisie hors ligne, envoyée au retour du réseau",
                    ],
                    [
                        'icon' => 'receipt',
                        'title' => 'Bons carburant',
                        'description' => 'Des bons achetés par une société pour ses agents, encaissés à la pompe.',
                        'items' => "Émission par lot, dix vignettes recto-verso par feuille A4\nCode à seize chiffres et QR code\nSolde consulté avant de servir\nUn bon perdu ou volé s’annule\nUn bon n’est jamais débité deux fois",
                    ],
                    [
                        'icon' => 'store',
                        'title' => 'Boutique de la station',
                        'description' => 'La boutique et ses produits, avec le même contrôle que le carburant.',
                        'items' => "Catalogue commun à tout le réseau\nStock par station, avec seuils\nCaisse de la boutique\nComptage physique, la démarque chiffrée au prix de vente",
                    ],
                    [
                        'icon' => 'bar-chart',
                        'title' => 'Rapports',
                        'description' => 'Les totaux du réseau, par jour, par station et par agent.',
                        'items' => "Tableaux de bord de la direction et des gérants\nClassement des stations\nExport tableur qui s’ouvre directement dans Excel",
                    ],
                    [
                        'icon' => 'wrench',
                        'title' => 'Maintenance et contrôles',
                        'description' => 'Le matériel des stations et les visites des contrôleurs.',
                        'items' => "Pompes, pistolets et cuves de chaque station\nMatériel retiré archivé, jamais effacé\nContrôles terrain et suite donnée",
                    ],
                    [
                        'icon' => 'shield-check',
                        'title' => 'Droits et journal',
                        'description' => 'Qui peut faire quoi, et qui a fait quoi.',
                        'items' => "Rôles recomposables sans mise à jour du logiciel\nJournal des données sensibles\nPhotos et pièces sur un stockage privé",
                    ],
                ],
                'integrations' => [
                    ['label' => 'Console web, au bureau'],
                    ['label' => 'Application Android et iPhone'],
                    ['label' => 'Saisie hors ligne'],
                    ['label' => 'QR code sur les bons'],
                    ['label' => 'Exports Excel'],
                    ['label' => 'Photos des compteurs'],
                ],
                'faqs' => [
                    [
                        'question' => 'Comment l’écart d’un poste est-il calculé ?',
                        'answer' => 'Les litres relevés à chaque pistolet, multipliés par le prix du carburant, donnent le montant attendu. On y compare les espèces remises et les bons carburant encaissés. Un manquant et un excédent sont présentés séparément, pour qu’ils ne s’annulent pas dans les totaux.',
                    ],
                    [
                        'question' => 'Que se passe-t-il quand une station n’a pas de réseau ?',
                        'answer' => 'L’application mobile continue d’enregistrer. Les relevés partent quand la connexion revient, et un envoi répété n’est jamais compté deux fois.',
                    ],
                    [
                        'question' => 'Les photos des compteurs sont-elles obligatoires ?',
                        'answer' => 'Oui, pour l’ouverture et la clôture d’un poste. Une photo ne peut servir qu’une seule fois, même renommée, et elle est gardée sur un stockage privé.',
                    ],
                    [
                        'question' => 'Nos données sont-elles séparées de celles d’autres sociétés ?',
                        'answer' => 'Oui. Chaque société a sa propre installation, avec sa base de données et ses sauvegardes.',
                    ],
                    [
                        'question' => 'Comment Sahel Fuel est-il vendu ?',
                        'answer' => 'Par modules. Le socle couvre les stations, les postes, les cuves et les approvisionnements ; bons carburant, boutique et rapports s’ajoutent selon vos besoins. Nous établissons un devis.',
                    ],
                ],
                'seo_description' => 'Sahel Fuel, le logiciel d’IMR Digital pour les réseaux de stations-service : index des pompes, jaugeage des cuves, clôture des postes, approvisionnements, clients et bons carburant.',
            ],
        ];
    }
}
