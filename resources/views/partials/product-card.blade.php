<article class="product-card reveal" data-delay="{{ $delay ?? 0 }}">
    <div class="product-card__head">
        <x-product-mark :product="$product" size="lg" />
        <div>
            <span class="product-card__cat">{{ $product->category }}</span>
            <h3><a href="{{ $product->url() }}">{{ $product->name }}</a></h3>
        </div>
    </div>
    <p class="product-card__tagline">{{ $product->tagline }}</p>
    <p class="product-card__summary">{{ $product->summary }}</p>
    <ul class="product-card__features">
        @foreach (collect($product->features)->take(4) as $feature)
            <li><x-glyph name="check" stroke="2.25" />{{ $feature['title'] ?? '' }}</li>
        @endforeach
    </ul>
    <div class="product-card__foot">
        <a href="{{ $product->url() }}" class="link-arrow">Découvrir {{ $product->name }}<x-glyph name="arrow-right" /></a>
        @if ($product->latestRelease)<span class="version-pill">v{{ $product->latestRelease->version }}</span>@endif
    </div>
</article>
