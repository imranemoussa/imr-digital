<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DemoRequestController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\SiteMaintenance;
use Illuminate\Support\Facades\Route;

Route::get('sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('robots.txt', fn () => response(
    "User-agent: *\nDisallow: /admin\n\nSitemap: ".route('sitemap')."\n", 200, ['Content-Type' => 'text/plain']
))->name('robots');

Route::middleware(SiteMaintenance::class)->group(function () {
    Route::get('/', HomeController::class)->name('home');

    Route::get('logiciels', [ProductController::class, 'index'])->name('products.index');
    Route::get('logiciels/{slug}', [ProductController::class, 'show'])->name('products.show');
    Route::get('logiciels/{slug}/nouveautes', [ProductController::class, 'changelog'])->name('products.changelog');

    Route::get('services', [PageController::class, 'services'])->name('services');
    Route::permanentRedirect('references', 'a-propos'); // ancienne page Références, retirée
    Route::get('a-propos', [PageController::class, 'about'])->name('about');

    Route::get('blog', [BlogController::class, 'index'])->name('blog.index');
    Route::get('blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

    Route::get('demo', [DemoRequestController::class, 'create'])->name('demo');
    Route::post('demo', [DemoRequestController::class, 'store'])->middleware('throttle:forms')->name('demo.store');

    Route::get('contact', [ContactController::class, 'show'])->name('contact');
    Route::post('contact', [ContactController::class, 'store'])->middleware('throttle:forms')->name('contact.store');

    Route::get('mentions-legales', [PageController::class, 'legal'])->name('legal');
    Route::get('confidentialite', [PageController::class, 'privacy'])->name('privacy');
});
