<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    // Le .env des installations existantes contient encore le numéro fictif.
    public function up(): void
    {
        $current = Setting::query()->find('company_phone')?->value;

        if (blank($current) || str_contains($current, '00 00 00')) {
            Setting::store(['company_phone' => '+227 86 42 09 43']);
        }
    }
};
