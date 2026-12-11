@props(['clients', 'title' => null, 'dark' => false])
@if ($clients->isNotEmpty())
    @php
        // Liste assez longue pour remplir la largeur de l'écran avant de boucler.
        $items = $clients;
        while ($items->count() < 10) {
            $items = $items->concat($clients);
        }
        $duration = max(30, $items->count() * 4);
    @endphp
    <section {{ $attributes->class(['trust', 'trust--dark' => $dark]) }} aria-label="{{ $title ?? 'Ils nous font confiance' }}">
        <div class="container">
            <p class="trust__title">{{ $title ?? setting('clients_title', 'Ils nous font confiance') }}</p>
        </div>
        <div class="marquee" style="--duration: {{ $duration }}s">
            @foreach ([false, true] as $hidden)
                <ul class="marquee__track" @if ($hidden) aria-hidden="true" @endif>
                    @foreach ($items as $client)
                        <li>
                            @if ($client->website && ! $hidden)
                                <a href="{{ $client->website }}" target="_blank" rel="noopener nofollow"><x-client-logo :client="$client" /></a>
                            @else
                                <x-client-logo :client="$client" />
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </div>
    </section>
@endif
