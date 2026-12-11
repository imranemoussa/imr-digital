@props([
    'title' => 'Prêt à moderniser votre gestion ?',
    'text' => 'Échangeons sur vos besoins : nos experts vous présentent la solution adaptée et vous accompagnent jusqu\'à la mise en production.',
    'product' => null,
])
<section class="section section--tight">
    <div class="container">
        <div class="cta-band reveal">
            <div>
                <h2 class="h2">{{ $title }}</h2>
                <p>{{ $text }}</p>
            </div>
            <div class="actions">
                <a href="{{ route('demo', $product ? ['logiciel' => $product->slug] : []) }}" class="btn btn--primary btn--lg">Demander une démo<x-glyph name="arrow-right" /></a>
                <a href="{{ route('contact') }}" class="btn btn--ghost-light btn--lg">Nous contacter</a>
            </div>
        </div>
    </div>
</section>
