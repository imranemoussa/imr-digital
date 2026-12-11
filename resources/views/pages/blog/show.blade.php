@extends('layouts.app')

@section('header', 'dark')

@section('content')
    <x-page-hero
        :eyebrow="$post->category->getLabel().($post->product ? ' · '.$post->product->name : '')"
        :title="$post->title"
        :lead="$post->excerpt"
        :crumbs="['Blog' => route('blog.index'), \Illuminate\Support\Str::limit($post->title, 40) => null]"
    >
        <p class="mt-2" style="font-size: .9rem">
            <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('d F Y') }}</time>
            · {{ $post->readingTime() }} min de lecture
            @if ($post->author) · Par {{ $post->author->name }} @endif
        </p>
    </x-page-hero>

    <section class="section" style="padding-top: 0">
        <div class="container container--narrow">
            @if ($post->cover_image)
                <figure class="article-cover"><img src="{{ $post->coverUrl() }}" alt=""></figure>
            @endif
            <article class="prose mt-4">{!! str($post->body)->sanitizeHtml() !!}</article>

            @if ($post->product)
                <div class="overview__card mt-4" style="display: flex; gap: 20px; align-items: center; flex-wrap: wrap">
                    <x-product-mark :product="$post->product" size="lg" />
                    <div style="flex: 1; min-width: 220px">
                        <strong style="color: var(--heading); font-family: var(--font-display); font-size: 1.15rem">{{ $post->product->name }}</strong>
                        <p class="muted">{{ $post->product->tagline }}</p>
                    </div>
                    <a href="{{ $post->product->url() }}" class="btn btn--accent">Découvrir<x-glyph name="arrow-right" /></a>
                </div>
            @endif
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="section section--surface">
            <div class="container">
                <div class="section-head"><h2 class="h2">À lire aussi</h2></div>
                <div class="grid grid--3">
                    @foreach ($related as $item)
                        <x-post-card :post="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
