<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['icon' => 'monitor', 'title' => 'Sites & plateformes web', 'summary' => 'Sites institutionnels, portails, plateformes métiers et e-commerce, rapides, sécurisés et faciles à administrer.', 'items' => ['Sites vitrines et institutionnels', 'Plateformes métiers sur mesure', 'E-commerce et paiement en ligne', 'Back-offices d\'administration']],
            ['icon' => 'smartphone', 'title' => 'Applications mobiles', 'summary' => 'Applications Android et iOS performantes, y compris en mode hors ligne, pour vos clients ou vos équipes terrain.', 'items' => ['Android et iOS', 'Mode hors ligne et synchronisation', 'Paiement mobile money', 'Publication sur les stores']],
            ['icon' => 'play', 'title' => 'Vidéos publicitaires', 'summary' => 'Des vidéos courtes pour WhatsApp, Facebook, TikTok ou YouTube, avec voix off et musique.', 'items' => ['Spot vertical et format paysage', 'Présentation de produit ou de logiciel', 'Voix off en français', 'Animation et montage']],
            ['icon' => 'layers', 'title' => 'Affiches & identité visuelle', 'summary' => 'Affiches, flyers, bannières et logos qu\'on reconnaît d\'un coup d\'œil.', 'items' => ['Affiches et flyers', 'Visuels pour les réseaux sociaux', 'Logo et charte graphique', 'Supports imprimés']],
            ['icon' => 'code', 'title' => 'Logiciels sur mesure', 'summary' => 'Quand aucun logiciel du marché ne convient, nous concevons l\'outil exact dont votre organisation a besoin.', 'items' => ['Analyse et conception', 'Développement agile', 'Reprise de données', 'Maintenance évolutive']],
            ['icon' => 'plug', 'title' => 'Intégration & API', 'summary' => 'Nous connectons vos outils entre eux : ERP, comptabilité, mobile money, SMS, e-mail, applications métiers.', 'items' => ['Développement d\'API REST', 'Connecteurs mobile money', 'Passerelles SMS et e-mail', 'Synchronisation de données']],
            ['icon' => 'server', 'title' => 'Hébergement & infogérance', 'summary' => 'Hébergement sécurisé, sauvegardes, supervision et mises à jour : vos applications restent disponibles 24 h/24.', 'items' => ['Serveurs cloud et sur site', 'Sauvegardes quotidiennes', 'Supervision et alertes', 'Certificats SSL et sécurité']],
            ['icon' => 'graduation-cap', 'title' => 'Conseil & formation', 'summary' => 'Audit de vos processus, schéma directeur numérique et formation de vos équipes aux outils digitaux.', 'items' => ['Audit et schéma directeur', 'Conduite du changement', 'Formation des utilisateurs', 'Assistance à maîtrise d\'ouvrage']],
        ];

        foreach ($services as $index => $service) {
            Service::query()->updateOrCreate(['title' => $service['title']], [
                ...$service,
                'items' => array_map(fn ($label) => ['label' => $label], $service['items']),
                'sort' => $index + 1,
            ]);
        }
    }
}
