@props([
    'title' => 'Montrez-nous comment vous travaillez',
    'text' => 'Caisse, stock, crédits clients, bordereaux : nous vous montrons ce que le logiciel prend en charge.',
    'product' => null,
])
<section class="section section--tight">
    <div class="container">
        <div class="cta-band">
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
