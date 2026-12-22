<?php

namespace App\View\Composers;

use App\Models\Post;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * Données partagées par l'en-tête et le pied de page (menu des logiciels).
 */
class LayoutComposer
{
    protected ?Collection $products = null;

    protected ?bool $hasPosts = null;

    public function compose(View $view): void
    {
        $this->products ??= Product::query()->published()->ordered()
            ->get(['id', 'name', 'slug', 'category', 'tagline', 'color', 'icon', 'logo']);

        // Le blog n'apparaît dans les menus que s'il contient au moins un article.
        $this->hasPosts ??= Post::query()->published()->exists();

        $view->with(['navProducts' => $this->products, 'hasPosts' => $this->hasPosts]);
    }
}
