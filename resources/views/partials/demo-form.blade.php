{{-- Formulaire de demande de démo, utilisé sur /demo et en bas de chaque landing page. --}}
@php $products ??= collect(); @endphp
<div class="form-card">
    @if (session('status') === 'demo-sent')
        <div class="alert alert--success" role="status">
            <x-glyph name="check-circle" />
            <div><strong>Demande bien reçue, merci !</strong>Un expert vous recontacte sous 24 heures ouvrées pour planifier votre démonstration.</div>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert--error" role="alert">
            <x-glyph name="alert-circle" />
            <div><strong>Le formulaire contient des erreurs.</strong>Merci de vérifier les champs signalés.</div>
        </div>
    @endif

    <form method="POST" action="{{ route('demo.store') }}" data-submit-once novalidate>
        @csrf
        <div class="form-grid">
            @if (isset($product))
                <input type="hidden" name="product" value="{{ $product->slug }}">
            @else
                <x-form.field name="product" label="Logiciel concerné" type="select" :options="$products->pluck('name', 'slug')->all()" :value="$selected ?? null" placeholder="Plusieurs / je ne sais pas encore" full />
            @endif
            <x-form.field name="full_name" label="Nom complet" required autocomplete="name" />
            <x-form.field name="email" label="E-mail professionnel" type="email" required autocomplete="email" />
            <x-form.field name="company" label="Entreprise / organisation" required autocomplete="organization" />
            <x-form.field name="phone" label="Téléphone" type="tel" autocomplete="tel" />
            <x-form.field name="job_title" label="Fonction" autocomplete="organization-title" />
            <x-form.field name="company_size" label="Taille de l'organisation" type="select" :options="\App\Models\DemoRequest::companySizes()" />
            <x-form.field name="message" label="Votre besoin" type="textarea" placeholder="Décrivez en quelques mots votre contexte et vos attentes…" full />
            <div class="is-full">
                <label class="consent">
                    <input type="checkbox" name="consent" value="1" @checked(old('consent')) required>
                    <span>J'accepte que mes données soient utilisées pour être recontacté(e) par IMR Digital. <a href="{{ route('privacy') }}">Politique de confidentialité</a></span>
                </label>
                @error('consent')<p class="field__error">{{ $message }}</p>@enderror
            </div>
            <div class="hp" aria-hidden="true"><label>Site web<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
            <div class="is-full">
                <button type="submit" class="btn btn--accent btn--lg btn--block">Planifier ma démo<x-glyph name="arrow-right" /></button>
            </div>
        </div>
    </form>
</div>
