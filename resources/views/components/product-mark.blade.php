@props(['product', 'size' => null])
<span {{ $attributes->class(['product-mark', "product-mark--{$size}" => $size]) }} aria-hidden="true">
    @if ($product->logo)
        <img src="{{ $product->logoUrl() }}" alt="">
    @else
        {{ mb_strtoupper(mb_substr($product->name, 0, 1)) }}
    @endif
</span>
