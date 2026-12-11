<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('products.index'), 'priority' => '0.9'],
            ['loc' => route('services'), 'priority' => '0.7'],
            ['loc' => route('references'), 'priority' => '0.7'],
            ['loc' => route('about'), 'priority' => '0.6'],
            ['loc' => route('blog.index'), 'priority' => '0.6'],
            ['loc' => route('demo'), 'priority' => '0.6'],
            ['loc' => route('contact'), 'priority' => '0.6'],
        ]);

        Product::query()->published()->ordered()->get()->each(function (Product $product) use ($urls) {
            $urls->push(['loc' => $product->url(), 'priority' => '0.9', 'lastmod' => $product->updated_at]);
            $urls->push(['loc' => route('products.changelog', $product->slug), 'priority' => '0.5']);
        });

        Post::query()->published()->get()->each(fn (Post $post) => $urls->push([
            'loc' => $post->url(), 'priority' => '0.5', 'lastmod' => $post->updated_at,
        ]));

        return response()->view('sitemap', ['urls' => $urls], 200, ['Content-Type' => 'application/xml']);
    }
}
