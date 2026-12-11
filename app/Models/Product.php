<?php

namespace App\Models;

use App\Enums\ReleaseStatus;
use App\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

/**
 * Logiciel édité par IMR Digital : chaque produit dispose de sa propre landing page.
 */
class Product extends Model
{
    use LogsActivity;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'stats' => 'array',
            'features' => 'array',
            'modules' => 'array',
            'steps' => 'array',
            'benefits' => 'array',
            'audiences' => 'array',
            'integrations' => 'array',
            'screenshots' => 'array',
            'plans' => 'array',
            'faqs' => 'array',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function releases(): HasMany
    {
        return $this->hasMany(ProductRelease::class);
    }

    public function publicReleases(): HasMany
    {
        return $this->releases()
            ->where('status', ReleaseStatus::Released)
            ->where('is_public', true)
            ->orderByDesc('released_at');
    }

    public function latestRelease(): HasOne
    {
        return $this->hasOne(ProductRelease::class)->ofMany(
            ['released_at' => 'max', 'id' => 'max'],
            fn (Builder $query) => $query->where('status', ReleaseStatus::Released),
        );
    }

    public function clients(): BelongsToMany
    {
        return $this->belongsToMany(Client::class);
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class);
    }

    public function demoRequests(): HasMany
    {
        return $this->hasMany(DemoRequest::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort')->orderBy('name');
    }

    public function url(): string
    {
        return route('products.show', $this->slug);
    }

    public function logoUrl(): ?string
    {
        return $this->logo ? Storage::disk('public')->url($this->logo) : null;
    }

    public function heroImageUrl(): ?string
    {
        return $this->hero_image ? Storage::disk('public')->url($this->hero_image) : null;
    }

    /**
     * Couleur du produit en composantes RGB (« 42, 157, 111 »), pour les transparences CSS.
     */
    public function colorRgb(): string
    {
        $hex = ltrim($this->color ?: '#2A9D6F', '#');

        return implode(', ', array_map('hexdec', str_split(strlen($hex) === 3 ? preg_replace('/(.)/', '$1$1', $hex) : $hex, 2)));
    }

    public function currentVersion(): ?string
    {
        return $this->latestRelease?->version;
    }
}
