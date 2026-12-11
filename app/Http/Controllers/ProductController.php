<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        seo()->title('Nos logiciels')
            ->description('DocuCore, Rapidos, Gesko et Distri : des logiciels de gestion conçus pour les organisations africaines, disponibles dans le cloud ou sur vos serveurs.');

        return view('pages.products.index', [
            'products' => Product::query()->published()->ordered()->with('latestRelease')->get(),
            'clients' => Client::query()->active()->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $product = $this->find($slug);

        seo()->title($product->seo_title ?: "{$product->name} — {$product->tagline}")
            ->description($product->seo_description ?: $product->summary)
            ->image($product->heroImageUrl());

        $product->load(['latestRelease', 'testimonials' => fn ($query) => $query->published()]);

        $clients = $product->clients()->active()->get();

        return view('pages.products.show', [
            'product' => $product,
            'clients' => $clients->isNotEmpty() ? $clients : Client::query()->active()->get(),
            'releases' => $product->publicReleases()->take(3)->get(),
            'others' => Product::query()->published()->ordered()->whereKeyNot($product->id)->get(),
        ]);
    }

    public function changelog(string $slug): View
    {
        $product = $this->find($slug);

        seo()->title("Nouveautés de {$product->name}")
            ->description("Historique des versions et des améliorations de {$product->name}.");

        return view('pages.products.changelog', [
            'product' => $product,
            'releases' => $product->publicReleases()->paginate(10),
        ]);
    }

    protected function find(string $slug): Product
    {
        return Product::query()->published()->where('slug', $slug)->firstOrFail();
    }
}
