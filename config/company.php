<?php

/*
|--------------------------------------------------------------------------
| Identité de l'entreprise
|--------------------------------------------------------------------------
|
| Valeurs par défaut. Chacune peut être surchargée depuis l'administration
| (Système › Paramètres du site) : la valeur enregistrée en base prime,
| lue avec le helper setting('clé').
|
*/

return [
    'name' => 'IMR Digital',
    'legal_name' => 'IMR Digital SARL',
    'slogan' => 'Web · Mobile · Solutions',
    'version' => env('APP_VERSION', '1.0.0'),

    'email' => env('COMPANY_EMAIL', 'contact@imr-digital.com'),
    'sales_email' => env('COMPANY_SALES_EMAIL', 'commercial@imr-digital.com'),
    'phone' => env('COMPANY_PHONE', '+227 86 42 09 43'),
    'phone2' => '+227 85 14 74 13',
    'address' => env('COMPANY_ADDRESS', 'Niamey, Niger'),

    'social' => [
        'linkedin' => env('COMPANY_LINKEDIN'),
        'facebook' => env('COMPANY_FACEBOOK'),
        'x' => env('COMPANY_X'),
        'youtube' => env('COMPANY_YOUTUBE'),
    ],
];
