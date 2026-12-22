<article class="product-row" style="--c: {{ $product->color }}">
    <div class="product-row__text">
        <p class="app-panel__name"><x-product-mark :product="$product" size="sm" /><span><strong>{{ $product->name }}</strong>{{ $product->category }}</span></p>
        <h2 class="h2"><a href="{{ $product->url() }}">{{ typo($product->hero_title ?: $product->tagline) }}</a></h2>
        <p>{{ $product->summary }}</p>
        <ul class="index-list__items">
            @foreach (collect($product->features)->take(4) as $feature)<li>{{ $feature['title'] ?? '' }}</li>@endforeach
        </ul>
        <a href="{{ $product->url() }}" class="app-panel__link">Découvrir {{ $product->name }}</a>
    </div>
    <div class="product-row__visual"><x-product-visual :product="$product" /></div>
</article>
