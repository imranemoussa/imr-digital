@php
    $socials = array_filter([
        'linkedin' => setting('social_linkedin'),
        'facebook' => setting('social_facebook'),
        'x-social' => setting('social_x'),
        'youtube' => setting('social_youtube'),
    ]);
@endphp
<footer class="site-footer">
    <div class="container">
        <div class="site-footer__top">
            <div class="site-footer__brand">
                <x-logo variant="light" layout="stacked" />
                <p>{{ setting('footer_text', 'Éditeur de logiciels de gestion et agence digitale. Nous concevons des outils fiables qui simplifient le quotidien des organisations.') }}</p>
                @if ($socials)
                    <div class="socials">
                        @foreach ($socials as $icon => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst(str_replace('-social', '', $icon)) }}"><x-glyph :name="$icon" /></a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <h3>Logiciels</h3>
                <ul class="footer-products">
                    @foreach ($navProducts as $item)
                        <li><a href="{{ $item->url() }}">{{ $item->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3>Entreprise</h3>
                <ul>
                    <li><a href="{{ route('services') }}">Services</a></li>
                    <li><a href="{{ route('references') }}">Références</a></li>
                    <li><a href="{{ route('about') }}">À propos</a></li>
                    @if ($hasPosts)<li><a href="{{ route('blog.index') }}">Blog</a></li>@endif
                    <li><a href="{{ route('demo') }}">Demander une démo</a></li>
                </ul>
            </div>

            <div>
                <h3>Contact</h3>
                <ul class="site-footer__contact">
                    <li><x-glyph name="map-pin" /><span>{{ company('address') }}</span></li>
                    @foreach (array_filter([company('phone'), company('phone2')]) as $phone)
                        <li><x-glyph name="phone" /><a href="{{ phone_href($phone) }}">{{ $phone }}</a></li>
                    @endforeach
                    <li><x-glyph name="mail" /><a href="mailto:{{ company('email') }}">{{ company('email') }}</a></li>
                </ul>
            </div>
        </div>

        <div class="site-footer__bottom">
            <span>© {{ now()->year }} {{ config('company.legal_name') }}. Tous droits réservés.</span>
            <nav aria-label="Liens légaux">
                <a href="{{ route('legal') }}">Mentions légales</a>
                <a href="{{ route('privacy') }}">Confidentialité</a>
                <a href="{{ route('sitemap') }}">Plan du site</a>
            </nav>
        </div>
    </div>
</footer>
