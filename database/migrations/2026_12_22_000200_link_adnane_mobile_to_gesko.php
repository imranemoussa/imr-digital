<?php

use App\Models\Client;
use App\Models\Product;
use Illuminate\Database\Migrations\Migration;

/** Adnane Mobile utilise GESKO : elle apparaît dans « Ils utilisent GESKO » sur la fiche du logiciel. */
return new class extends Migration
{
    public function up(): void
    {
        $client = Client::query()->where('name', 'Adnane Mobile')->first();
        $gesko = Product::query()->where('slug', 'gesko')->first();

        if ($client && $gesko) {
            $client->products()->syncWithoutDetaching([$gesko->id]);
        }
    }
};
