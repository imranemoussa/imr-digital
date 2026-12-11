<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category');
            $table->string('tagline');
            $table->text('summary');
            $table->string('color', 7)->default('#2A9D6F');
            $table->string('icon', 40)->default('layers');
            $table->string('logo')->nullable();

            // Landing page
            $table->string('hero_title');
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_image')->nullable();
            $table->longText('description')->nullable();
            $table->json('stats')->nullable();
            $table->json('features')->nullable();
            $table->json('modules')->nullable();
            $table->json('steps')->nullable();
            $table->json('benefits')->nullable();
            $table->json('audiences')->nullable();
            $table->json('integrations')->nullable();
            $table->json('screenshots')->nullable();
            $table->json('plans')->nullable();
            $table->json('faqs')->nullable();

            // Liens
            $table->string('app_url')->nullable();
            $table->string('docs_url')->nullable();
            $table->string('brochure')->nullable();

            // Publication & SEO
            $table->boolean('is_published')->default(true);
            $table->boolean('is_featured')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 300)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
