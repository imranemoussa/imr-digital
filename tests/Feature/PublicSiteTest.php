<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\DemoRequest;
use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DatabaseSeeder::class, DemoContentSeeder::class]);
    }

    public function test_main_pages_render(): void
    {
        foreach (['/', '/logiciels', '/services', '/a-propos', '/blog', '/demo', '/contact', '/mentions-legales', '/confidentialite', '/sitemap.xml', '/robots.txt'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_old_references_page_redirects_to_about(): void
    {
        $this->get('/references')->assertStatus(301)->assertRedirect('/a-propos');
    }

    public function test_each_product_has_a_landing_page_and_changelog(): void
    {
        $this->assertSame(5, Product::query()->count());

        foreach (Product::all() as $product) {
            $this->get($product->url())->assertOk()->assertSee(typo($product->hero_title))->assertSee('Demander une démo');
            $this->get(route('products.changelog', $product->slug))->assertOk();
        }
    }

    public function test_home_shows_client_marquee(): void
    {
        $this->get('/')->assertOk()->assertSee('La Laitière du Sahel')->assertSee('SOLANI')->assertSee('Adnane Mobile')->assertDontSee('Alpha Laiterie');
    }

    public function test_product_pages_show_their_real_clients(): void
    {
        $this->get('/logiciels/distri')->assertOk()->assertSee('Ils utilisent Distri')->assertSee('La Laitière du Sahel');
        $this->get('/logiciels/gesko')->assertOk()->assertSee('Ils utilisent GESKO')->assertSee('Adnane Mobile');
        $this->get('/logiciels/rapido')->assertOk()->assertDontSee('Ils utilisent Rapido');
    }

    public function test_unpublished_product_is_hidden(): void
    {
        $product = Product::query()->first();
        $product->update(['is_published' => false]);

        $this->get($product->url())->assertNotFound();
    }

    public function test_blog_post_renders(): void
    {
        $this->get(Post::query()->published()->first()->url())->assertOk();
    }

    public function test_demo_request_is_stored(): void
    {
        Mail::fake();

        $this->post('/demo', [
            'product' => 'gesko',
            'full_name' => 'Awa Test',
            'email' => 'awa@example.com',
            'company' => 'École Test',
            'consent' => '1',
        ])->assertRedirect()->assertSessionHas('status', 'demo-sent');

        $demo = DemoRequest::query()->where('email', 'awa@example.com')->first();
        $this->assertNotNull($demo);
        $this->assertSame('gesko', $demo->product->slug);
    }

    public function test_demo_request_requires_consent_and_blocks_honeypot(): void
    {
        $this->post('/demo', ['full_name' => 'X', 'email' => 'x@example.com', 'company' => 'X'])->assertSessionHasErrors('consent');
        $this->post('/demo', ['full_name' => 'X', 'email' => 'x@example.com', 'company' => 'X', 'consent' => '1', 'website' => 'spam'])->assertSessionHasErrors('website');
    }

    public function test_contact_message_is_stored(): void
    {
        Mail::fake();

        $this->post('/contact', [
            'full_name' => 'Ali Test',
            'email' => 'ali@example.com',
            'subject' => 'Projet',
            'message' => 'Bonjour, nous avons un projet.',
            'consent' => '1',
        ])->assertRedirect()->assertSessionHas('status', 'contact-sent');

        $this->assertTrue(ContactMessage::query()->where('email', 'ali@example.com')->exists());
    }

    public function test_maintenance_mode_blocks_visitors_only(): void
    {
        Setting::store(['maintenance_enabled' => true, 'maintenance_message' => 'Mise à jour en cours']);

        $this->get('/')->assertStatus(503)->assertSee('Mise à jour en cours');
        $this->get('/admin/login')->assertOk();
    }
}
