<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Product;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\View\View;

class PageController extends Controller
{
    public function services(): View
    {
        seo()->title('Services')
            ->description('Développement web et mobile, solutions sur mesure, intégration, hébergement et accompagnement : IMR Digital vous suit de l\'idée à la mise en production.');

        return view('pages.services', [
            'services' => Service::query()->published()->get(),
        ]);
    }

    public function references(): View
    {
        seo()->title('Références')
            ->description('Entreprises, institutions et organisations qui font confiance à IMR Digital et à ses logiciels.');

        return view('pages.references', [
            'clients' => Client::query()->active()->with('products:id,name,color')->get(),
            'testimonials' => Testimonial::query()->published()->with('product')->get(),
        ]);
    }

    public function about(): View
    {
        seo()->title('À propos')
            ->description('IMR Digital, éditeur de logiciels et agence digitale : notre histoire, nos valeurs et notre façon de travailler.');

        return view('pages.about', [
            'products' => Product::query()->published()->ordered()->get(),
            'clients' => Client::query()->active()->get(),
        ]);
    }

    public function legal(): View
    {
        seo()->title('Mentions légales');

        return view('pages.legal', ['page' => 'legal']);
    }

    public function privacy(): View
    {
        seo()->title('Politique de confidentialité');

        return view('pages.legal', ['page' => 'privacy']);
    }
}
