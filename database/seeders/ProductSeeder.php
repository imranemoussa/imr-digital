<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Contenu initial des landing pages des quatre logiciels.
 * Tout est modifiable ensuite dans l'administration (Catalogue › Logiciels).
 */
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->products() as $index => $data) {
            Product::query()->updateOrCreate(['slug' => $data['slug']], [...$data, 'sort' => $index + 1]);
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected function products(): array
    {
        return [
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
                'stats' => [
                    ['value' => '-80 %', 'label' => 'de temps passé à chercher un document'],
                    ['value' => '3 s', 'label' => 'pour retrouver n\'importe quel fichier'],
                    ['value' => '100 %', 'label' => 'des actions tracées et auditables'],
                    ['value' => '0', 'label' => 'papier perdu ou égaré'],
                ],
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
            [
                'name' => 'Rapidos',
                'slug' => 'rapidos',
                'category' => 'Caisse & point de vente',
                'tagline' => 'Encaissez plus vite, suivez vos stocks et pilotez vos boutiques en temps réel.',
                'summary' => 'Rapidos est la caisse enregistreuse intelligente des commerces, restaurants et pharmacies : ventes rapides, stocks en temps réel, paiement mobile et multi-boutiques, même hors connexion.',
                'color' => '#E8590C',
                'icon' => 'zap',
                'hero_title' => 'La caisse rapide qui fait tourner votre commerce',
                'hero_subtitle' => 'Ventes, stocks, clients et paiements mobile money réunis dans une caisse simple comme une calculatrice — qui continue de fonctionner même sans internet.',
                'description' => '<p>Files d\'attente, erreurs de caisse, ruptures de stock découvertes trop tard, chiffres d\'affaires impossibles à consolider : gérer un point de vente sans les bons outils, c\'est perdre de l\'argent chaque jour.</p><p><strong>Rapidos transforme n\'importe quelle tablette, ordinateur ou smartphone en caisse professionnelle.</strong> Chaque vente met à jour le stock, chaque paiement est rapproché, et vous suivez l\'activité de toutes vos boutiques en direct depuis votre téléphone.</p>',
                'stats' => [
                    ['value' => '5 s', 'label' => 'pour enregistrer une vente'],
                    ['value' => '100 %', 'label' => 'fonctionnel hors connexion'],
                    ['value' => '-30 %', 'label' => 'de ruptures de stock'],
                    ['value' => '24/7', 'label' => 'suivi des ventes en direct'],
                ],
                'features' => [
                    ['icon' => 'zap', 'title' => 'Encaissement express', 'description' => 'Scan code-barres, favoris et raccourcis : une vente est enregistrée en quelques secondes.'],
                    ['icon' => 'wifi-off', 'title' => 'Mode hors ligne', 'description' => 'Coupure internet ? Rapidos continue de vendre et synchronise tout dès le retour du réseau.'],
                    ['icon' => 'smartphone', 'title' => 'Paiement mobile money', 'description' => 'Espèces, carte et portefeuilles mobiles, avec rapprochement automatique des transactions.'],
                    ['icon' => 'package', 'title' => 'Stocks en temps réel', 'description' => 'Chaque vente décrémente le stock ; alertes de réapprovisionnement et inventaires simplifiés.'],
                    ['icon' => 'store', 'title' => 'Multi-boutiques', 'description' => 'Pilotez plusieurs points de vente, transferts de stock et prix par magasin.'],
                    ['icon' => 'bar-chart', 'title' => 'Rapports & clôtures', 'description' => 'Z de caisse, marges, meilleures ventes et performance par vendeur, en un clic.'],
                ],
                'modules' => [
                    ['icon' => 'receipt', 'title' => 'Caisse', 'description' => 'Une interface tactile pensée pour aller vite aux heures de pointe.', 'items' => "Scan code-barres et balance\nRemises et promotions\nTickets imprimés ou SMS\nGestion des retours"],
                    ['icon' => 'package', 'title' => 'Stocks & achats', 'description' => 'Maîtrisez vos approvisionnements et évitez les ruptures.', 'items' => "Bons de commande fournisseurs\nRéceptions et inventaires\nLots et dates de péremption\nAlertes de seuil"],
                    ['icon' => 'utensils', 'title' => 'Restauration', 'description' => 'Plan de salle, commandes en cuisine et additions partagées.', 'items' => "Plan de salle et tables\nEnvoi en cuisine\nMenus et options\nPartage d'addition"],
                    ['icon' => 'users', 'title' => 'Clients & fidélité', 'description' => 'Fidélisez vos clients et suivez leurs crédits.', 'items' => "Fichier client\nCartes de fidélité\nVentes à crédit et échéances\nCampagnes SMS"],
                    ['icon' => 'bar-chart', 'title' => 'Pilotage', 'description' => 'Toutes vos boutiques sur un tableau de bord, depuis votre téléphone.', 'items' => "Chiffre d'affaires en direct\nMarges par produit\nPerformance des vendeurs\nExport comptable"],
                ],
                'steps' => [
                    ['title' => 'Import du catalogue', 'description' => 'Vos articles, prix et stocks sont importés depuis un simple fichier Excel.'],
                    ['title' => 'Installation du matériel', 'description' => 'Tablette, imprimante, scanner : nous installons et configurons tout.'],
                    ['title' => 'Formation des caissiers', 'description' => 'Une heure suffit pour maîtriser la caisse au quotidien.'],
                    ['title' => 'Vente & pilotage', 'description' => 'Vous vendez, Rapidos s\'occupe des stocks, des chiffres et des rapports.'],
                ],
                'benefits' => [
                    ['title' => 'Moins d\'attente en caisse', 'description' => 'Des encaissements deux fois plus rapides aux heures d\'affluence.'],
                    ['title' => 'Fini les écarts de caisse', 'description' => 'Chaque mouvement est tracé, par vendeur et par moyen de paiement.'],
                    ['title' => 'Des stocks toujours justes', 'description' => 'Vous savez en permanence ce qui se vend et ce qu\'il faut commander.'],
                    ['title' => 'Votre commerce dans la poche', 'description' => 'Suivez vos ventes en direct, où que vous soyez.'],
                ],
                'audiences' => [
                    ['icon' => 'shopping-cart', 'label' => 'Supérettes & boutiques'],
                    ['icon' => 'utensils', 'label' => 'Restaurants & cafés'],
                    ['icon' => 'shield', 'label' => 'Pharmacies'],
                    ['icon' => 'tag', 'label' => 'Quincailleries'],
                    ['icon' => 'store', 'label' => 'Chaînes de magasins'],
                ],
                'integrations' => [
                    ['label' => 'Mobile money'], ['label' => 'Terminaux de paiement'], ['label' => 'Imprimantes tickets'], ['label' => 'Balances connectées'], ['label' => 'Passerelle SMS'], ['label' => 'Distri'],
                ],
                'plans' => [
                    ['name' => 'Boutique', 'description' => 'Pour un point de vente unique.', 'price' => 'Sur devis', 'period' => 'par mois et par caisse', 'features' => "Caisse et stocks\nMode hors ligne\nPaiement mobile money\nRapports essentiels", 'highlighted' => false, 'cta' => 'Demander un devis'],
                    ['name' => 'Pro', 'description' => 'Pour les commerces en croissance.', 'price' => 'Sur devis', 'period' => 'par mois et par caisse', 'features' => "Tout Boutique\nFidélité et ventes à crédit\nAchats fournisseurs\nModule restauration\nSupport prioritaire", 'highlighted' => true, 'cta' => 'Demander une démo'],
                    ['name' => 'Réseau', 'description' => 'Pour les chaînes et franchises.', 'price' => 'Sur mesure', 'period' => 'boutiques illimitées', 'features' => "Tout Pro\nMulti-boutiques et transferts\nTableau de bord consolidé\nAPI et intégrations\nAccompagnement dédié", 'highlighted' => false, 'cta' => 'Nous contacter'],
                ],
                'faqs' => [
                    ['question' => 'Quel matériel faut-il pour utiliser Rapidos ?', 'answer' => 'Une tablette Android, un ordinateur ou même un smartphone suffit. Nous proposons aussi des packs complets avec imprimante de tickets, tiroir-caisse et scanner.'],
                    ['question' => 'Que se passe-t-il en cas de coupure internet ?', 'answer' => 'Rapidos continue de fonctionner normalement. Les ventes sont stockées localement et synchronisées automatiquement dès le retour de la connexion.'],
                    ['question' => 'Puis-je gérer plusieurs boutiques ?', 'answer' => 'Oui, l\'offre Réseau permet de piloter un nombre illimité de points de vente, avec stocks, prix et transferts par boutique.'],
                    ['question' => 'Mes données de vente sont-elles sauvegardées ?', 'answer' => 'Toutes les données sont sauvegardées dans le cloud en continu. Vous pouvez changer d\'appareil sans rien perdre.'],
                ],
                'seo_description' => 'Rapidos, la caisse enregistreuse d\'IMR Digital : encaissement rapide, stocks en temps réel, mobile money, mode hors ligne et multi-boutiques.',
            ],
            [
                'name' => 'Gesko',
                'slug' => 'gesko',
                'category' => 'Gestion scolaire',
                'tagline' => 'L\'école connectée : inscriptions, notes, bulletins et scolarité au même endroit.',
                'summary' => 'Gesko simplifie la vie des établissements scolaires : inscriptions, emplois du temps, notes et bulletins, frais de scolarité et communication avec les parents, du primaire au supérieur.',
                'color' => '#7048E8',
                'icon' => 'graduation-cap',
                'hero_title' => 'Gérez votre établissement scolaire, sans la paperasse',
                'hero_subtitle' => 'De l\'inscription au bulletin, Gesko réunit administration, enseignants, élèves et parents sur une plateforme unique, sur ordinateur comme sur mobile.',
                'description' => '<p>Registres papier, calculs de moyennes sur tableur, relances de paiement à la main, parents mal informés : la gestion d\'une école mobilise une énergie considérable qui devrait aller à la pédagogie.</p><p><strong>Gesko automatise l\'administration scolaire de bout en bout.</strong> Les bulletins se génèrent en un clic, les frais de scolarité sont suivis en temps réel, et les parents reçoivent notes, absences et annonces directement sur leur téléphone.</p>',
                'stats' => [
                    ['value' => '1 clic', 'label' => 'pour générer tous les bulletins'],
                    ['value' => '+40 %', 'label' => 'de frais recouvrés à temps'],
                    ['value' => '-70 %', 'label' => 'de travail administratif'],
                    ['value' => '100 %', 'label' => 'des parents informés en temps réel'],
                ],
                'features' => [
                    ['icon' => 'id-card', 'title' => 'Inscriptions en ligne', 'description' => 'Dossiers d\'inscription numériques, pièces justificatives et réinscriptions automatiques.'],
                    ['icon' => 'calendar', 'title' => 'Emplois du temps', 'description' => 'Construisez les emplois du temps des classes, des enseignants et des salles sans conflit.'],
                    ['icon' => 'clipboard-check', 'title' => 'Notes & bulletins', 'description' => 'Saisie des notes par les enseignants, calcul des moyennes et bulletins générés automatiquement.'],
                    ['icon' => 'wallet', 'title' => 'Frais de scolarité', 'description' => 'Échéanciers, reçus, relances et paiement mobile money : suivez chaque franc encaissé.'],
                    ['icon' => 'bell', 'title' => 'Portail parents', 'description' => 'Notes, absences, devoirs et annonces envoyés aux parents par application et SMS.'],
                    ['icon' => 'user-check', 'title' => 'Présences', 'description' => 'Appel numérique en classe, suivi des retards et des absences, alertes aux familles.'],
                ],
                'modules' => [
                    ['icon' => 'id-card', 'title' => 'Scolarité', 'description' => 'Le dossier complet de chaque élève, de l\'inscription au diplôme.', 'items' => "Inscriptions et réinscriptions\nDossier élève numérique\nCertificats et attestations\nTransferts et sorties"],
                    ['icon' => 'graduation-cap', 'title' => 'Pédagogie', 'description' => 'Les outils dont les enseignants ont besoin au quotidien.', 'items' => "Cahier de textes\nSaisie des notes\nBulletins et relevés\nConseils de classe"],
                    ['icon' => 'wallet', 'title' => 'Finances', 'description' => 'La comptabilité scolaire simplifiée et transparente.', 'items' => "Échéanciers de paiement\nReçus automatiques\nRelances SMS\nÉtats financiers"],
                    ['icon' => 'message', 'title' => 'Communication', 'description' => 'Un lien direct et permanent avec les familles.', 'items' => "Application parents\nSMS groupés\nAnnonces et événements\nMessagerie enseignants"],
                    ['icon' => 'users', 'title' => 'Personnel', 'description' => 'Gérez enseignants et personnel administratif.', 'items' => "Dossiers du personnel\nAffectations et services\nSuivi des heures\nPaie simplifiée"],
                ],
                'steps' => [
                    ['title' => 'Configuration de l\'établissement', 'description' => 'Cycles, classes, matières, coefficients et barèmes sont paramétrés.'],
                    ['title' => 'Import des élèves', 'description' => 'Les listes d\'élèves et l\'historique sont importés depuis vos fichiers.'],
                    ['title' => 'Formation des équipes', 'description' => 'Direction, secrétariat, comptabilité et enseignants sont formés.'],
                    ['title' => 'Ouverture aux parents', 'description' => 'Les familles reçoivent leurs accès et suivent la scolarité en direct.'],
                ],
                'benefits' => [
                    ['title' => 'Des bulletins sans erreurs', 'description' => 'Moyennes, rangs et appréciations calculés automatiquement.'],
                    ['title' => 'Une trésorerie maîtrisée', 'description' => 'Vous savez en temps réel qui a payé et qui doit être relancé.'],
                    ['title' => 'Des parents impliqués', 'description' => 'Une communication régulière qui renforce la confiance des familles.'],
                    ['title' => 'Plus de temps pour la pédagogie', 'description' => 'Les tâches répétitives sont automatisées.'],
                ],
                'audiences' => [
                    ['icon' => 'home', 'label' => 'Écoles primaires'],
                    ['icon' => 'book', 'label' => 'Collèges & lycées'],
                    ['icon' => 'graduation-cap', 'label' => 'Universités & instituts'],
                    ['icon' => 'briefcase', 'label' => 'Centres de formation'],
                    ['icon' => 'building', 'label' => 'Groupes scolaires'],
                ],
                'integrations' => [
                    ['label' => 'Mobile money'], ['label' => 'Passerelle SMS'], ['label' => 'Application parents'], ['label' => 'Export Excel & PDF'], ['label' => 'DocuCore'], ['label' => 'API REST'],
                ],
                'plans' => [
                    ['name' => 'École', 'description' => 'Pour les établissements jusqu\'à 300 élèves.', 'price' => 'Sur devis', 'period' => 'par an', 'features' => "Scolarité et pédagogie\nNotes et bulletins\nFrais de scolarité\nSupport par e-mail", 'highlighted' => false, 'cta' => 'Demander un devis'],
                    ['name' => 'Établissement', 'description' => 'Pour les collèges, lycées et instituts.', 'price' => 'Sur devis', 'period' => 'par an', 'features' => "Tout École\nApplication parents et SMS\nEmplois du temps\nGestion du personnel\nSupport prioritaire", 'highlighted' => true, 'cta' => 'Demander une démo'],
                    ['name' => 'Groupe', 'description' => 'Pour les réseaux et universités.', 'price' => 'Sur mesure', 'period' => 'établissements illimités', 'features' => "Tout Établissement\nMulti-établissements\nTableaux de bord consolidés\nInstallation sur site possible\nAccompagnement dédié", 'highlighted' => false, 'cta' => 'Nous contacter'],
                ],
                'faqs' => [
                    ['question' => 'Gesko s\'adapte-t-il à notre système de notation ?', 'answer' => 'Oui : barèmes, coefficients, périodes (trimestres, semestres), mentions et formats de bulletins sont entièrement paramétrables.'],
                    ['question' => 'Les parents doivent-ils avoir un smartphone ?', 'answer' => 'Non. Les parents équipés utilisent l\'application, les autres reçoivent les informations essentielles par SMS.'],
                    ['question' => 'Peut-on encaisser les frais par mobile money ?', 'answer' => 'Oui, les paiements mobile money sont rapprochés automatiquement avec le dossier de l\'élève et un reçu est généré.'],
                    ['question' => 'Combien de temps faut-il pour démarrer ?', 'answer' => 'Comptez deux à quatre semaines selon la taille de l\'établissement, reprise des données et formation comprises.'],
                ],
                'seo_description' => 'Gesko, le logiciel de gestion scolaire d\'IMR Digital : inscriptions, emplois du temps, notes, bulletins, frais de scolarité et portail parents.',
            ],
            [
                'name' => 'Distri',
                'slug' => 'distri',
                'category' => 'Distribution & force de vente',
                'tagline' => 'Commandes terrain, tournées, dépôts et facturation : pilotez toute votre distribution.',
                'summary' => 'Distri équipe les distributeurs et grossistes : prise de commande mobile par les commerciaux, optimisation des tournées, gestion multi-dépôts, livraisons et recouvrement.',
                'color' => '#0C8599',
                'icon' => 'truck',
                'hero_title' => 'La distribution pilotée en temps réel, du dépôt au point de vente',
                'hero_subtitle' => 'Vos commerciaux prennent les commandes sur mobile, vos dépôts préparent, vos livreurs livrent — et vous suivez chaque carton et chaque franc depuis un tableau de bord.',
                'description' => '<p>Commandes notées sur papier, tournées improvisées, stocks de dépôts approximatifs, créances clients mal suivies : la distribution génère des pertes invisibles mais considérables.</p><p><strong>Distri connecte toute votre chaîne commerciale.</strong> Les commerciaux disposent d\'une application mobile (même hors connexion) avec catalogue, tarifs et historique client. Les commandes arrivent instantanément au dépôt, les livraisons sont planifiées et la facturation suit automatiquement.</p>',
                'stats' => [
                    ['value' => '+25 %', 'label' => 'de visites clients par commercial'],
                    ['value' => '-35 %', 'label' => 'de kilomètres parcourus'],
                    ['value' => '-50 %', 'label' => 'de délai de recouvrement'],
                    ['value' => 'Temps réel', 'label' => 'sur les stocks de tous les dépôts'],
                ],
                'features' => [
                    ['icon' => 'smartphone', 'title' => 'Commande mobile', 'description' => 'Catalogue, tarifs, promotions et historique client dans la poche de vos commerciaux, même hors ligne.'],
                    ['icon' => 'route', 'title' => 'Tournées optimisées', 'description' => 'Planification des visites et des livraisons, itinéraires optimisés et suivi GPS.'],
                    ['icon' => 'warehouse', 'title' => 'Multi-dépôts', 'description' => 'Stocks par dépôt et par véhicule, transferts, préparation et inventaires.'],
                    ['icon' => 'truck', 'title' => 'Livraisons', 'description' => 'Bons de livraison, preuve de livraison avec signature et photo, gestion des retours.'],
                    ['icon' => 'coins', 'title' => 'Facturation & recouvrement', 'description' => 'Factures automatiques, plafonds de crédit, encaissements terrain et relances.'],
                    ['icon' => 'map', 'title' => 'Analyse commerciale', 'description' => 'Ventes par zone, par client, par produit et par commercial, objectifs et commissions.'],
                ],
                'modules' => [
                    ['icon' => 'smartphone', 'title' => 'Force de vente', 'description' => 'L\'application mobile de vos commerciaux terrain.', 'items' => "Prise de commande hors ligne\nFiche et historique client\nRelevés de prix et merchandising\nObjectifs et performances"],
                    ['icon' => 'route', 'title' => 'Tournées', 'description' => 'Planifiez et suivez les déplacements de vos équipes.', 'items' => "Planning des visites\nOptimisation d'itinéraires\nGéolocalisation des visites\nRapports de tournée"],
                    ['icon' => 'warehouse', 'title' => 'Logistique', 'description' => 'Maîtrisez vos stocks du dépôt jusqu\'au camion.', 'items' => "Stocks multi-dépôts\nPréparation de commandes\nChargement des véhicules\nInventaires tournants"],
                    ['icon' => 'receipt', 'title' => 'Ventes & factures', 'description' => 'Du devis à l\'encaissement, sans ressaisie.', 'items' => "Grilles tarifaires et remises\nFacturation automatique\nAvoirs et retours\nExport comptable"],
                    ['icon' => 'coins', 'title' => 'Recouvrement', 'description' => 'Réduisez vos impayés et sécurisez votre trésorerie.', 'items' => "Plafonds de crédit\nEncaissements terrain\nBalance âgée\nRelances automatiques"],
                ],
                'steps' => [
                    ['title' => 'Cartographie commerciale', 'description' => 'Zones, secteurs, clients et tarifs sont paramétrés dans Distri.'],
                    ['title' => 'Équipement des équipes', 'description' => 'Les commerciaux et livreurs installent l\'application mobile.'],
                    ['title' => 'Connexion des dépôts', 'description' => 'Stocks et préparation sont reliés aux commandes terrain.'],
                    ['title' => 'Pilotage', 'description' => 'Tableaux de bord et alertes vous donnent une vision complète.'],
                ],
                'benefits' => [
                    ['title' => 'Plus de ventes par jour', 'description' => 'Moins de papier et de déplacements inutiles, plus de temps chez les clients.'],
                    ['title' => 'Des stocks fiables', 'description' => 'Fin des écarts entre dépôts, camions et comptabilité.'],
                    ['title' => 'Une trésorerie sécurisée', 'description' => 'Plafonds de crédit et suivi des créances en temps réel.'],
                    ['title' => 'Des décisions éclairées', 'description' => 'Vous savez ce qui se vend, où, et par qui.'],
                ],
                'audiences' => [
                    ['icon' => 'truck', 'label' => 'Distributeurs'],
                    ['icon' => 'warehouse', 'label' => 'Grossistes'],
                    ['icon' => 'package', 'label' => 'Industriels & marques'],
                    ['icon' => 'shopping-cart', 'label' => 'Agro-alimentaire'],
                    ['icon' => 'shield', 'label' => 'Distribution pharmaceutique'],
                ],
                'integrations' => [
                    ['label' => 'Rapidos'], ['label' => 'GPS & cartographie'], ['label' => 'Mobile money'], ['label' => 'ERP & comptabilité'], ['label' => 'Imprimantes mobiles'], ['label' => 'API REST'],
                ],
                'plans' => [
                    ['name' => 'Starter', 'description' => 'Pour les équipes jusqu\'à 5 commerciaux.', 'price' => 'Sur devis', 'period' => 'par mois', 'features' => "Commande mobile hors ligne\nCatalogue et tarifs\nFacturation\nSupport par e-mail", 'highlighted' => false, 'cta' => 'Demander un devis'],
                    ['name' => 'Croissance', 'description' => 'Pour les distributeurs structurés.', 'price' => 'Sur devis', 'period' => 'par mois', 'features' => "Tout Starter\nTournées et GPS\nMulti-dépôts\nRecouvrement\nSupport prioritaire", 'highlighted' => true, 'cta' => 'Demander une démo'],
                    ['name' => 'Entreprise', 'description' => 'Pour les grands réseaux de distribution.', 'price' => 'Sur mesure', 'period' => 'utilisateurs illimités', 'features' => "Tout Croissance\nIntégration ERP\nAnalyse avancée\nInstallation sur site possible\nAccompagnement dédié", 'highlighted' => false, 'cta' => 'Nous contacter'],
                ],
                'faqs' => [
                    ['question' => 'L\'application mobile fonctionne-t-elle sans réseau ?', 'answer' => 'Oui. Les commerciaux consultent le catalogue et prennent des commandes hors connexion ; tout se synchronise automatiquement dès que le réseau revient.'],
                    ['question' => 'Distri peut-il se connecter à notre logiciel comptable ?', 'answer' => 'Oui, par export standard ou via notre API. Nous réalisons aussi des connecteurs spécifiques à votre ERP.'],
                    ['question' => 'Peut-on suivre la position des commerciaux ?', 'answer' => 'Les visites sont géolocalisées au moment de la commande, dans le respect de la vie privée de vos collaborateurs.'],
                    ['question' => 'Distri fonctionne-t-il avec Rapidos ?', 'answer' => 'Oui : vos clients détaillants équipés de Rapidos peuvent passer commande directement, et leurs stocks se mettent à jour à la livraison.'],
                ],
                'seo_description' => 'Distri, le logiciel de distribution d\'IMR Digital : force de vente mobile, tournées, multi-dépôts, livraisons, facturation et recouvrement.',
            ],
        ];
    }
}
