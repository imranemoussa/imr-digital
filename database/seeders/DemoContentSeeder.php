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
            ['Alpha Logistique', 'Transport & logistique', ['distri']],
            ['Beta Santé', 'Santé', ['docucore', 'rapidos']],
            ['Gamma Finance', 'Microfinance', ['docucore']],
            ['Delta Éducation', 'Enseignement privé', ['gesko']],
            ['Epsilon Commerce', 'Grande distribution', ['rapidos', 'distri']],
            ['Zeta Construction', 'BTP', ['docucore']],
            ['Eta Assurances', 'Assurance', ['docucore']],
            ['Theta Distribution', 'Distribution FMCG', ['distri']],
            ['Iota Énergie', 'Énergie', ['docucore']],
            ['Kappa Télécom', 'Télécommunications', ['docucore', 'distri']],
            ['Lambda Institut', 'Enseignement supérieur', ['gesko']],
            ['Sigma Restauration', 'Restauration', ['rapidos']],
        ];

        foreach ($clients as $index => [$name, $sector, $slugs]) {
            $client = Client::query()->updateOrCreate(['name' => $name], ['sector' => $sector, 'sort' => $index + 1, 'is_active' => true]);
            $client->products()->sync($products->only($slugs)->pluck('id'));
        }
    }

    protected function testimonials($products): void
    {
        $items = [
            ['docucore', 'Aïcha M.', 'Directrice administrative', 'Gamma Finance', 'Nous retrouvions difficilement nos dossiers de crédit. Avec DocuCore, tout est indexé et validé en ligne : nos délais de traitement ont été divisés par deux.'],
            ['rapidos', 'Ibrahim S.', 'Gérant', 'Epsilon Commerce', 'Rapidos a changé notre quotidien. Les files d\'attente ont fondu, et je suis les ventes de mes trois magasins en direct depuis mon téléphone.'],
            ['gesko', 'Fatouma K.', 'Proviseure', 'Delta Éducation', 'Les bulletins qui nous prenaient une semaine sont prêts en une heure. Et les parents apprécient énormément de recevoir les notes par SMS.'],
            ['distri', 'Moussa A.', 'Directeur commercial', 'Theta Distribution', 'Nos commerciaux ont gagné en efficacité dès le premier mois. Les commandes arrivent au dépôt instantanément et nos impayés ont fortement baissé.'],
            ['docucore', 'Ousmane D.', 'Responsable qualité', 'Zeta Construction', 'Les circuits de validation des plans et des contrats sont enfin tracés. Un vrai gain de temps et de sérénité pour nos audits.'],
            ['rapidos', 'Mariama B.', 'Propriétaire', 'Sigma Restauration', 'Simple, rapide, et ça marche même quand internet coupe. Exactement ce qu\'il nous fallait pour le restaurant.'],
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
            'rapidos' => [
                ['2.4.0', 'Module restauration', ReleaseType::Minor, ReleaseStatus::Released, -90, [['added', 'Plan de salle et envoi des commandes en cuisine'], ['added', 'Partage d\'addition']]],
                ['2.5.0', 'Fidélité et ventes à crédit', ReleaseType::Minor, ReleaseStatus::Released, -30, [['added', 'Cartes de fidélité et points'], ['added', 'Ventes à crédit avec échéancier'], ['improved', 'Synchronisation hors ligne plus fiable']]],
                ['2.5.1', 'Correctif d\'impression', ReleaseType::Patch, ReleaseStatus::Testing, 5, [['fixed', 'Coupure des tickets sur certaines imprimantes 58 mm']]],
            ],
            'gesko' => [
                ['4.0.0', 'Application parents', ReleaseType::Major, ReleaseStatus::Released, -150, [['added', 'Application mobile pour les parents'], ['added', 'Notifications des notes et absences']]],
                ['4.2.0', 'Paiement mobile money des frais', ReleaseType::Minor, ReleaseStatus::Released, -20, [['added', 'Paiement des frais de scolarité par mobile money'], ['improved', 'Bulletins personnalisables par cycle'], ['fixed', 'Calcul des rangs ex aequo']]],
                ['4.3.0', 'Emplois du temps automatiques', ReleaseType::Minor, ReleaseStatus::Planned, -3, [['added', 'Génération automatique des emplois du temps']]],
            ],
            'distri' => [
                ['1.8.0', 'Optimisation des tournées', ReleaseType::Minor, ReleaseStatus::Released, -60, [['added', 'Calcul d\'itinéraires optimisés'], ['improved', 'Carte des clients par secteur']]],
                ['1.9.0', 'Recouvrement terrain', ReleaseType::Minor, ReleaseStatus::Released, -15, [['added', 'Encaissements terrain avec reçu'], ['added', 'Balance âgée des créances'], ['fixed', 'Arrondis sur les remises en cascade']]],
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
            ['Gesko 4.2 : les frais de scolarité payables par mobile money', PostCategory::Product, 'gesko', 'Les parents peuvent désormais régler les frais de scolarité directement depuis leur téléphone, avec un reçu automatique.'],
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
