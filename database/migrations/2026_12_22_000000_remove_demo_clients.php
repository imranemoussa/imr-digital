<?php

use App\Models\Client;
use Illuminate\Database\Migrations\Migration;

/**
 * Retire les clients fictifs que créait l'ancien contenu de démonstration, s'ils sont en base.
 * Seuls les vrais clients (La Laitière du Sahel, SOLANI, Adnane Mobile) restent affichés.
 */
return new class extends Migration
{
    // Tous les noms que les versions successives du contenu de démonstration ont inventés.
    private const DEMO = [
        'Alpha Laiterie', 'Alpha Logistique', 'Beta Pharma', 'Beta Santé', 'Delta Commerce', 'Delta Éducation',
        'Epsilon Boissons', 'Epsilon Commerce', 'Eta Assurances', 'Eta Quincaillerie', 'Gamma Avocats', 'Gamma Finance',
        'Iota Cosmétiques', 'Iota Énergie', 'Kappa Assurances', 'Kappa Huissiers', 'Kappa Télécom', 'Lambda Alimentation',
        'Lambda Institut', 'Sigma Biscuiterie', 'Sigma Restauration', 'Theta Distribution', 'Zeta Construction', 'Zeta Notaires',
    ];

    public function up(): void
    {
        // Les liens vers les logiciels (client_product) partent avec eux : la clé étrangère est en cascade.
        Client::query()->whereIn('name', self::DEMO)->whereNull('logo')->delete();
    }
};
