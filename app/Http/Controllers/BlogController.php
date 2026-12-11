<?php

namespace App\Http\Controllers;

use App\Enums\PostCategory;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        seo()->title('Blog & actualités')
            ->description('Actualités d\'IMR Digital, nouveautés de nos logiciels, guides pratiques et événements.');

        $category = PostCategory::tryFrom((string) $request->query('categorie'));

        return view('pages.blog.index', [
            'posts' => Post::query()->published()
                ->when($category, fn ($query) => $query->where('category', $category))
                ->with('product')
                ->latest('published_at')
                ->paginate(9)
                ->withQueryString(),
            'category' => $category,
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::query()->published()->where('slug', $slug)->with(['product', 'author'])->firstOrFail();

        seo()->title($post->title)->description($post->excerpt)->image($post->coverUrl())->type('article');

        return view('pages.blog.show', [
            'post' => $post,
            'related' => Post::query()->published()->whereKeyNot($post->id)->latest('published_at')->take(3)->get(),
        ]);
    }
}
