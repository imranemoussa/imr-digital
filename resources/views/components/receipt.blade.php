{{--
    Accusé de réception d'un formulaire, imprimé comme un ticket de caisse.
    $receipt vient de la session (voir DemoRequestController et ContactController) :
    ['ref' => 42, 'at' => '22/12/2026 14:32', 'lines' => ['Libellé' => 'valeur', …]].
    Le ticket sort de l'imprimante une fois ; rien ne bouge avec « réduire les animations ».
--}}
@props(['receipt', 'title', 'label' => 'Demande'])
<div {{ $attributes->class('receipt') }} id="envoi" tabindex="-1" role="status">
    <div class="receipt__slot" aria-hidden="true"></div>
    <div class="receipt__feed">
        <div class="receipt__paper">
            <p class="receipt__center receipt__shop">IMR Digital</p>
            <p class="receipt__center">{{ company('address') ?: 'Niamey, Niger' }}</p>
            <div class="receipt__rule" aria-hidden="true"></div>
            <p class="receipt__row"><span>{{ $label }} n° {{ str_pad((string) ($receipt['ref'] ?? ''), 4, '0', STR_PAD_LEFT) }}</span><span>{{ $receipt['at'] ?? '' }}</span></p>
            <div class="receipt__rule" aria-hidden="true"></div>
            <dl class="receipt__lines">
                @foreach (array_filter($receipt['lines'] ?? [], 'filled') as $name => $value)
                    <div><dt>{{ $name }}</dt><dd>{{ $value }}</dd></div>
                @endforeach
            </dl>
            <div class="receipt__rule" aria-hidden="true"></div>
            <p class="receipt__title">{{ $title }}</p>
            <p class="receipt__note">{{ $slot }}</p>
            <div class="receipt__code" aria-hidden="true"></div>
        </div>
    </div>
</div>
