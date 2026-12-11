<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Métadonnées SEO de la requête en cours (titre, description, image de partage).
 */
class Seo
{
    protected ?string $title = null;

    protected ?string $description = null;

    protected ?string $image = null;

    protected string $type = 'website';

    public function title(?string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function description(?string $description): static
    {
        $this->description = $description ? Str::limit(trim(strip_tags($description)), 160) : null;

        return $this;
    }

    public function image(?string $url): static
    {
        $this->image = $url;

        return $this;
    }

    public function type(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getTitle(): string
    {
        $name = config('company.name');

        return $this->title
            ? "{$this->title} | {$name}"
            : $name.' | '.setting('seo_tagline', 'Logiciels de gestion & solutions digitales');
    }

    public function getDescription(): string
    {
        return $this->description ?? setting(
            'seo_description',
            'IMR Digital conçoit des logiciels de gestion — DocuCore, Rapidos, Gesko, Distri — et accompagne les organisations dans leur transformation digitale : web, mobile et solutions sur mesure.'
        );
    }

    public function getImage(): string
    {
        return $this->image ?? asset('assets/images/brand/og-image.jpg');
    }

    public function getType(): string
    {
        return $this->type;
    }
}
