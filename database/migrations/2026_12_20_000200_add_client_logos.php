<?php

use App\Models\Client;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    // Les logos vivent sur le disque « public », comme ceux ajoutés depuis l'administration.
    public function up(): void
    {
        foreach (['La Laitière du Sahel' => 'laitiere-du-sahel', 'SOLANI' => 'solani', 'Adnane Mobile' => 'adnane-mobile'] as $name => $file) {
            $client = Client::query()->where('name', $name)->first();

            if ($client && blank($client->logo)) {
                Storage::disk('public')->put("clients/{$file}.png", file_get_contents(public_path("assets/images/clients/{$file}.png")));
                $client->update(['logo' => "clients/{$file}.png"]);
            }
        }
    }
};
