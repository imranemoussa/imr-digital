@props(['release'])
<article {{ $attributes->class('release-card') }}>
    <div class="release-card__head">
        <span class="release-card__version">v{{ $release->version }}</span>
        <span class="tag tag--{{ $release->type->value }}">{{ $release->type->getLabel() }}</span>
        <time class="release-card__date" datetime="{{ $release->released_at?->toDateString() }}">{{ $release->released_at?->translatedFormat('d F Y') }}</time>
    </div>
    <h3>{{ $release->title }}</h3>
    @if ($release->summary)<p>{{ $release->summary }}</p>@endif
    @if ($release->changes)
        <ul>
            @foreach ($release->changes as $change)
                @php $type = \App\Enums\ChangeType::tryFrom($change['type'] ?? '') ?? \App\Enums\ChangeType::Improved; @endphp
                <li><span class="tag tag--{{ $type->value }}">{{ $type->getLabel() }}</span><span>{{ $change['text'] ?? '' }}</span></li>
            @endforeach
        </ul>
    @endif
</article>
