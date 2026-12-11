<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Post;
use App\Models\Product;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.home', [
            'products' => Product::query()->published()->ordered()->with('latestRelease')->get(),
            'services' => Service::query()->published()->get(),
            'clients' => Client::query()->active()->get(),
            'testimonials' => Testimonial::query()->published()->with('product')->take(6)->get(),
            'posts' => Post::query()->published()->latest('published_at')->take(3)->get(),
        ]);
    }
}
