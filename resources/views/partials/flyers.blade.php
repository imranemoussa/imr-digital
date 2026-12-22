{{-- Exemples de flyers et de motion design (page Services) --}}
    <section class="section section--dark" id="creations">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow" style="color: var(--green-300)">Flyers & motion design</p>
                <h2 class="h2">Votre publicité, en image et en mouvement</h2>
                <p class="lead">Affiches, flyers et animations pour les réseaux sociaux. Voici quelques exemples de styles.</p>
            </div>
            <div class="flyers">
                <div class="motion" role="img" aria-label="Exemple d'animation motion design">
                    <i class="motion__disc"></i><i class="motion__ring"></i><i class="motion__bar"></i>
                    <p><span>Votre</span><span>marque</span><span>bouge.</span></p>
                </div>
                @foreach (['restaurant' => 'Restauration', 'boutique' => 'Mode', 'formation' => 'Formation', 'concert' => 'Événement', 'promo' => 'Promotion'] as $file => $label)
                    <figure>
                        <img src="{{ asset('assets/images/flyers/'.$file.'.webp') }}" alt="Exemple de flyer : {{ mb_strtolower($label) }}" width="900" height="1272" loading="lazy">
                        <figcaption>{{ $label }}</figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

