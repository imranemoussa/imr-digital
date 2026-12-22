{{-- Logiciels en lignes : nom, métier, accroche --}}
<ul class="product-rows">
    @foreach ($items as $item)
        <li>
            <a href="{{ $item->url() }}">
                <x-product-mark :product="$item" size="sm" />
                <span class="product-rows__name"><strong>{{ $item->name }}</strong>{{ $item->category }}</span>
                <span class="product-rows__text">{{ typo($item->tagline) }}</span>
            </a>
        </li>
    @endforeach
</ul>
