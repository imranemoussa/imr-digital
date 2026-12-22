<?php

use App\Models\Setting;
use App\Support\Seo;

if (! function_exists('setting')) {
    /**
     * Paramètre du site : valeur enregistrée dans l'administration, sinon valeur par défaut.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('company')) {
    /**
     * Coordonnée de l'entreprise : paramètre du site, sinon config/company.php.
     */
    function company(string $key): mixed
    {
        return Setting::get('company_'.str_replace('.', '_', $key), config("company.{$key}"));
    }
}

if (! function_exists('seo')) {
    function seo(): Seo
    {
        return app(Seo::class);
    }
}

if (! function_exists('asset_versioned')) {
    /**
     * URL d'un fichier public avec un paramètre anti-cache basé sur sa date de modification.
     */
    function asset_versioned(string $path): string
    {
        $file = public_path($path);

        return asset($path).(is_file($file) ? '?v='.filemtime($file) : '');
    }
}

if (! function_exists('phone_href')) {
    function phone_href(?string $phone): string
    {
        return 'tel:'.preg_replace('/[^0-9+]/', '', (string) $phone);
    }
}

if (! function_exists('typo')) {
    /**
     * Espaces insécables du français : évite un « ? » ou un « : » seul en début de ligne.
     */
    function typo(?string $text): string
    {
        // Insécable avant ? ! : ; » % et F (franc), après «, et entre les milliers (1 284 500).
        return preg_replace(
            ['/ (?=[?!:;»%])/u', '/« /u', '/(?<=\d) (?=\d{3}\b)/u', '/(?<=\d) (?=F\b)/u'],
            ["\u{00A0}", "«\u{00A0}", "\u{00A0}", "\u{00A0}"],
            (string) $text,
        );
    }
}
