<?php

namespace App\View\Composers;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * Données partagées par l'en-tête et le pied de page (menu des logiciels).
 */
class LayoutComposer
{
    protected ?Collection $products = null;

    public function compose(View $view): void
    {
        $this->products ??= Product::query()->published()->ordered()
            ->get(['id', 'name', 'slug', 'category', 'tagline', 'color', 'icon', 'logo']);

        $view->with('navProducts', $this->products);
    }
}
