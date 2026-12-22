<?php

use App\Models\Client;
use App\Models\Product;
use Illuminate\Database\Migrations\Migration;

/** La Laitière du Sahel utilise Distri : elle apparaît dans « Ils utilisent Distri » sur la fiche du logiciel. */
return new class extends Migration
{
    public function up(): void
    {
        $client = Client::query()->where('name', 'La Laitière du Sahel')->first();
        $distri = Product::query()->where('slug', 'distri')->first();

        if ($client && $distri) {
            $client->products()->syncWithoutDetaching([$distri->id]);
        }
    }
};
