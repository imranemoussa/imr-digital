<?php

use App\Models\Client;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['La Laitière du Sahel', 'SOLANI', 'Adnane Mobile'] as $index => $name) {
            Client::query()->firstOrCreate(['name' => $name], ['sort' => $index + 1, 'is_active' => true]);
        }
    }
};
