@props(['testimonial', 'showProduct' => true])
<figure {{ $attributes->class('testimonial') }}>
    <blockquote>« {{ $testimonial->quote }} »</blockquote>
    <figcaption class="testimonial__author">
        <span class="avatar">
            @if ($testimonial->photo)
                <img src="{{ $testimonial->photoUrl() }}" alt="" loading="lazy">
            @else
                {{ $testimonial->initials() }}
            @endif
        </span>
        <span>
            <strong>{{ $testimonial->author_name }}</strong>
            <span>{{ collect([$testimonial->author_role, $testimonial->company])->filter()->implode(' · ') }}</span>
        </span>
        @if ($showProduct && $testimonial->product)
            <x-product-mark :product="$testimonial->product" size="sm" class="testimonial__product" title="{{ $testimonial->product->name }}" />
        @endif
    </figcaption>
</figure>
