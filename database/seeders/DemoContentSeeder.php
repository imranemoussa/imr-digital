<?php

namespace Database\Seeders;

use App\Enums\LeadStatus;
use App\Enums\PostCategory;
use App\Enums\ReleaseStatus;
use App\Enums\ReleaseType;
use App\Models\Client;
use App\Models\ContactMessage;
use App\Models\DemoRequest;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductRelease;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Contenu FICTIF de démonstration (clients, témoignages, versions, articles,
 * demandes). À remplacer par les vraies données dans l'administration.
 */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::query()->get()->keyBy('slug');

        $this->clients($products);
        $this->testimonials($products);
        $this->releases($products);
        $this->posts($products);
        $this->requests($products);
    }

    protected function clients($products): void
    {
        $clients = [
            ['Alpha Laiterie', 'Industrie laitière', ['distri']],
            ['Beta Pharma', 'Pharmacie', ['gesko', 'rapido']],
            ['Gamma Finance', 'Microfinance', ['docucore']],
            ['Delta Commerce', 'Commerce de détail', ['gesko', 'rapido']],
            ['Epsilon Boissons', 'Boissons et eaux', ['distri']],
            ['Zeta Construction', 'BTP', ['docucore']],
            ['Eta Quincaillerie', 'Quincaillerie', ['gesko']],
            ['Theta Distribution', 'Distribution', ['distri']],
            ['Iota Cosmétiques', 'Cosmétiques', ['gesko']],
            ['Kappa Assurances', 'Assurance', ['docucore']],
            ['Lambda Alimentation', 'Alimentation générale', ['gesko', 'rapido']],
            ['Sigma Biscuiterie', 'Agroalimentaire', ['distri']],
        ];

        foreach ($clients as $index => [$name, $sector, $slugs]) {
            $client = Client::query()->updateOrCreate(['name' => $name], ['sector' => $sector, 'sort' => $index + 1, 'is_active' => true]);
            $client->products()->sync($products->only($slugs)->pluck('id'));
        }
    }

    protected function testimonials($products): void
    {
        $items = [
            ['gesko', 'Ibrahim S.', 'Gérant', 'Delta Commerce', 'Les crédits clients étaient dans un cahier. Maintenant je sais qui doit combien, et le soir je vois ce que mes deux boutiques ont vendu.'],
            ['rapido', 'Fatouma K.', 'Propriétaire', 'Lambda Alimentation', 'Je demande combien on a vendu hier et j\'ai le chiffre tout de suite, sans chercher dans les menus.'],
            ['distri', 'Moussa A.', 'Directeur commercial', 'Theta Distribution', 'Chaque versement d\'un commercial arrive avec la photo du reçu. Les écarts se voient le jour même, plus à la fin du mois.'],
            ['docucore', 'Aïcha M.', 'Directrice administrative', 'Gamma Finance', 'Nos dossiers de crédit sont classés au même endroit et se retrouvent par leur contenu.'],
            ['gesko', 'Mariama B.', 'Gérante', 'Iota Cosmétiques', 'Le stock baisse à chaque vente. On ne recompte plus tout le magasin pour savoir ce qu\'il faut racheter.'],
            ['distri', 'Ousmane D.', 'Responsable production', 'Sigma Biscuiterie', 'Ce qui sort de l\'atelier, ce qui part en camion et ce qui revient : tout se recoupe dans la même application.'],
        ];

        foreach ($items as $index => [$slug, $author, $role, $company, $quote]) {
            Testimonial::query()->updateOrCreate(['author_name' => $author], [
                'product_id' => $products[$slug]->id ?? null,
                'author_role' => $role,
                'company' => $company,
                'quote' => $quote,
                'rating' => 5,
                'sort' => $index + 1,
            ]);
        }
    }

    protected function releases($products): void
    {
        $data = [
            'docucore' => [
                ['3.0.0', 'Nouvelle interface et workflows visuels', ReleaseType::Major, ReleaseStatus::Released, -120, [['added', 'Éditeur visuel de circuits de validation'], ['improved', 'Interface entièrement repensée, plus rapide'], ['added', 'Mode sombre']]],
                ['3.1.0', 'Signature électronique intégrée', ReleaseType::Minor, ReleaseStatus::Released, -45, [['added', 'Signature électronique avec horodatage'], ['improved', 'OCR 40 % plus rapide sur les lots volumineux'], ['fixed', 'Correction de l\'aperçu des fichiers TIFF multipages']]],
                ['3.1.2', 'Correctifs de sécurité', ReleaseType::Security, ReleaseStatus::Released, -10, [['security', 'Renforcement de la politique de mots de passe'], ['fixed', 'Correction de l\'export des métadonnées en CSV']]],
                ['3.2.0', 'Partage externe et espaces collaboratifs', ReleaseType::Minor, ReleaseStatus::InProgress, 20, [['added', 'Liens de partage expirables'], ['added', 'Dépôt de documents par des partenaires externes']]],
            ],
            'rapido' => [
                ['2.4.0', 'Réponses en graphiques', ReleaseType::Minor, ReleaseStatus::Released, -90, [['added', 'Graphiques à côté des tableaux de résultats'], ['added', 'Copie des tableaux vers Excel']]],
                ['2.5.0', 'Questions à la voix', ReleaseType::Minor, ReleaseStatus::Released, -30, [['added', 'Questions dictées au micro'], ['added', 'Rapports partagés par lien'], ['improved', 'Meilleure compréhension des noms de boutiques']]],
                ['2.5.1', 'Correctif d\'export', ReleaseType::Patch, ReleaseStatus::Testing, 5, [['fixed', 'Export CSV coupé sur les tableaux de plus de mille lignes']]],
            ],
            'gesko' => [
                ['4.0.0', 'Plusieurs boutiques', ReleaseType::Major, ReleaseStatus::Released, -150, [['added', 'Stock et vendeurs propres à chaque boutique'], ['added', 'Transferts de stock entre boutiques']]],
                ['4.2.0', 'Crédits clients', ReleaseType::Minor, ReleaseStatus::Released, -20, [['added', 'Historique des règlements par client'], ['improved', 'Facture A4 partagée en PDF sur WhatsApp'], ['fixed', 'Arrondi des remises sur les ventes à crédit']]],
                ['4.3.0', 'Inventaire sur téléphone', ReleaseType::Minor, ReleaseStatus::Planned, -3, [['added', 'Comptage du stock depuis le téléphone']]],
            ],
            'distri' => [
                ['1.8.0', 'Sorties commerciales', ReleaseType::Minor, ReleaseStatus::Released, -60, [['added', 'Chargement, retours et échanges par commercial'], ['improved', 'Calcul du net à verser en fin de tournée']]],
                ['1.9.0', 'Versements contrôlés', ReleaseType::Minor, ReleaseStatus::Released, -15, [['added', 'Photo du reçu jointe à chaque versement'], ['added', 'Validation ou rejet des versements'], ['fixed', 'Arrondis sur les remises en cascade']]],
                ['2.0.0', 'Nouvelle application mobile', ReleaseType::Major, ReleaseStatus::Planned, 45, [['added', 'Application mobile entièrement réécrite'], ['improved', 'Synchronisation différentielle']]],
            ],
        ];

        foreach ($data as $slug => $releases) {
            if (! isset($products[$slug])) {
                continue;
            }

            foreach ($releases as [$version, $title, $type, $status, $days, $changes]) {
                ProductRelease::query()->updateOrCreate(
                    ['product_id' => $products[$slug]->id, 'version' => $version],
                    [
                        'title' => $title,
                        'type' => $type,
                        'status' => $status,
                        'planned_for' => now()->addDays($days)->toDateString(),
                        'released_at' => $status === ReleaseStatus::Released ? now()->addDays($days) : null,
                        'summary' => null,
                        'changes' => array_map(fn ($change) => ['type' => $change[0], 'text' => $change[1]], $changes),
                        'is_public' => true,
                    ],
                );
            }
        }
    }

    protected function posts($products): void
    {
        $posts = [
            ['GESKO 4.2 : l\'historique des crédits clients', PostCategory::Product, 'gesko', 'Chaque client a maintenant sa fiche : ce qu\'il doit, depuis quand, et chacun de ses règlements.'],
            ['5 signes qu\'il est temps de passer à la gestion électronique de documents', PostCategory::Guide, 'docucore', 'Dossiers introuvables, validations interminables, risques de perte : comment savoir si votre organisation est prête pour une GED ?'],
            ['IMR Digital au salon du numérique 2026', PostCategory::Event, null, 'Retrouvez notre équipe et découvrez en avant-première les nouveautés de nos logiciels.'],
        ];

        foreach ($posts as $index => [$title, $category, $slug, $excerpt]) {
            Post::query()->updateOrCreate(['slug' => Str::slug($title)], [
                'title' => $title,
                'category' => $category,
                'product_id' => $slug ? ($products[$slug]->id ?? null) : null,
                'excerpt' => $excerpt,
                'body' => '<p>'.$excerpt.'</p><h2>Ce qui change</h2><p>Contenu de démonstration : remplacez cet article depuis l\'administration (Vitrine › Articles).</p><ul><li>Point clé numéro un</li><li>Point clé numéro deux</li><li>Point clé numéro trois</li></ul>',
                'published_at' => now()->subDays(($index + 1) * 9),
            ]);
        }
    }

    protected function requests($products): void
    {
        if (DemoRequest::query()->exists()) {
            return;
        }

        $statuses = [LeadStatus::New, LeadStatus::New, LeadStatus::Contacted, LeadStatus::Scheduled, LeadStatus::Won, LeadStatus::Lost];
        $names = ['Amadou Issa', 'Hadiza Moussa', 'Sani Abdou', 'Rakia Hamani', 'Boubacar Garba', 'Zeinabou Ali', 'Yacouba Seydou', 'Nafissa Oumarou', 'Abdoul Karim', 'Salamatou Idé', 'Harouna Mahamadou', 'Aminata Djibo'];

        foreach ($names as $index => $name) {
            $product = $products->values()[$index % $products->count()];
            $demo = DemoRequest::query()->create([
                'product_id' => $product->id,
                'full_name' => $name,
                'email' => Str::slug($name, '.').'@exemple.com',
                'phone' => '+227 90 00 00 '.str_pad((string) $index, 2, '0', STR_PAD_LEFT),
                'company' => 'Organisation exemple '.($index + 1),
                'job_title' => ['Directeur général', 'Responsable administratif', 'Gérant', 'DSI'][$index % 4],
                'company_size' => array_keys(DemoRequest::companySizes())[$index % 5],
                'message' => 'Nous souhaiterions découvrir '.$product->name.' pour notre organisation.',
                'status' => $statuses[$index % count($statuses)],
            ]);
            $demo->forceFill(['created_at' => now()->subDays($index * 11 + 1)])->saveQuietly();
        }

        ContactMessage::query()->create([
            'full_name' => 'Ali Mahamane',
            'email' => 'ali.mahamane@exemple.com',
            'subject' => 'Projet d\'application mobile',
            'message' => 'Bonjour, nous avons un projet d\'application mobile pour nos agents terrain. Pouvez-vous nous recontacter ?',
        ]);
    }
}
