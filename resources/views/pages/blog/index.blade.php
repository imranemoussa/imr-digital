@extends('layouts.app')

@section('header', 'dark')

@section('content')
    <x-page-hero
        eyebrow="Blog"
        title="Actualités, nouveautés et conseils"
        lead="Les dernières nouvelles d'IMR Digital, les évolutions de nos logiciels et nos guides pour tirer le meilleur du digital."
        :crumbs="['Blog' => null]"
    />

    <section class="section">
        <div class="container">
            <nav class="filters" aria-label="Catégories">
                <a href="{{ route('blog.index') }}" @class(['is-active' => ! $category])>Tous</a>
                @foreach (\App\Enums\PostCategory::cases() as $case)
                    <a href="{{ route('blog.index', ['categorie' => $case->value]) }}" @class(['is-active' => $category === $case])>{{ $case->getLabel() }}</a>
                @endforeach
            </nav>

            @if ($posts->isEmpty())
                <p class="muted center">Aucun article pour le moment.</p>
            @else
                <div class="grid grid--3">
                    @foreach ($posts as $post)
                        <x-post-card :post="$post" class="reveal" data-delay="{{ $loop->index % 3 }}" />
                    @endforeach
                </div>
                {{ $posts->links() }}
            @endif
        </div>
    </section>
@endsection
