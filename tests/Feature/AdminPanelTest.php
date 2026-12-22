<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Pages\SiteSettings;
use App\Filament\Pages\SystemMaintenance;
use App\Filament\Resources\ActivityLogs\ActivityLogResource;
use App\Filament\Resources\Clients\ClientResource;
use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\DemoRequests\DemoRequestResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\ProductReleases\ProductReleaseResource;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Services\ServiceResource;
use App\Filament\Resources\Testimonials\TestimonialResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\DemoRequest;
use App\Models\Product;
use App\Models\ProductRelease;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Les pages d'édition et la mise en ligne d'une version ont besoin de versions fictives.
        $this->seed([DatabaseSeeder::class, DemoContentSeeder::class]);
    }

    protected function user(UserRole $role): User
    {
        return User::factory()->create(['role' => $role, 'is_active' => true])->fresh();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_admin_can_open_every_page(): void
    {
        $this->actingAs($this->user(UserRole::Admin));

        $urls = [
            '/admin',
            ProductResource::getUrl('index'),
            ProductResource::getUrl('create'),
            ProductResource::getUrl('edit', ['record' => Product::query()->first()]),
            ProductReleaseResource::getUrl('index'),
            ProductReleaseResource::getUrl('create'),
            ProductReleaseResource::getUrl('edit', ['record' => ProductRelease::query()->first()]),
            ServiceResource::getUrl('index'),
            ClientResource::getUrl('index'),
            TestimonialResource::getUrl('index'),
            PostResource::getUrl('index'),
            PostResource::getUrl('create'),
            DemoRequestResource::getUrl('index'),
            DemoRequestResource::getUrl('view', ['record' => DemoRequest::query()->first()]),
            ContactMessageResource::getUrl('index'),
            UserResource::getUrl('index'),
            ActivityLogResource::getUrl('index'),
            SiteSettings::getUrl(),
            SystemMaintenance::getUrl(),
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_roles_restrict_access(): void
    {
        $this->actingAs($this->user(UserRole::Editor));
        $this->get(ProductResource::getUrl('index'))->assertOk();
        $this->get(DemoRequestResource::getUrl('index'))->assertForbidden();
        $this->get(SystemMaintenance::getUrl())->assertForbidden();
        $this->get(UserResource::getUrl('index'))->assertForbidden();

        $this->actingAs($this->user(UserRole::Sales));
        $this->get(DemoRequestResource::getUrl('index'))->assertOk();
        $this->get(ProductResource::getUrl('index'))->assertForbidden();
    }

    public function test_inactive_user_cannot_access_panel(): void
    {
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin, 'is_active' => false])->fresh());
        $this->get('/admin')->assertForbidden();
    }

    public function test_changes_are_logged(): void
    {
        $this->actingAs($this->user(UserRole::Admin));
        Product::query()->first()->update(['tagline' => 'Nouvelle accroche']);

        $this->assertDatabaseHas('activity_logs', ['event' => 'updated', 'subject_type' => Product::class]);
    }

    public function test_releasing_a_version_sets_the_date_and_updates_the_site(): void
    {
        $release = ProductRelease::query()->pending()->first();
        $release->update(['status' => \App\Enums\ReleaseStatus::Released]);

        $this->assertNotNull($release->fresh()->released_at);
        $this->get(route('products.changelog', $release->product->slug))->assertSee('v'.$release->version);
    }
}
