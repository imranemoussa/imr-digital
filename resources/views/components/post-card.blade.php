@props(['post'])
<article {{ $attributes->class('post-card') }}>
    <a href="{{ $post->url() }}" class="post-card__media" tabindex="-1" aria-hidden="true">
        @if ($post->cover_image)
            <img src="{{ $post->coverUrl() }}" alt="" loading="lazy">
        @else
            <span class="post-card__placeholder"><x-glyph name="file-text" stroke="1.25" /></span>
        @endif
    </a>
    <div class="post-card__body">
        <div class="post-card__meta">
            <span class="tag">{{ $post->category->getLabel() }}</span>
            <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('d M Y') }}</time>
            <span>· {{ $post->readingTime() }} min</span>
        </div>
        <h3><a href="{{ $post->url() }}">{{ $post->title }}</a></h3>
        @if ($post->excerpt)<p>{{ \Illuminate\Support\Str::limit($post->excerpt, 140) }}</p>@endif
        <a href="{{ $post->url() }}" class="link-arrow">Lire l'article<x-glyph name="arrow-right" /></a>
    </div>
</article>
