@props(['product'])
@php
    $nav = collect($product->modules ?? [])->take(6);
    $kpis = collect($product->stats ?? [])->take(3);
    $rows = collect($product->features ?? [])->take(4);
    $bars = [38, 52, 44, 68, 58, 76, 64, 82, 70, 90, 78, 96];
@endphp
<div {{ $attributes->class('mockup') }} aria-hidden="true">
    <div class="mockup__bar"><i></i><i></i><i></i><span class="mockup__url">app.{{ $product->slug }}.imr-digital.com</span></div>
    <div class="mockup__body">
        <div class="mockup__side">
            <div class="mockup__logo"><x-product-mark :product="$product" />{{ $product->name }}</div>
            <div class="mockup__nav">
                <span class="is-active">Tableau de bord</span>
                @foreach ($nav as $module)
                    <span>{{ $module['title'] ?? '' }}</span>
                @endforeach
            </div>
        </div>
        <div class="mockup__main">
            <div class="mockup__title"><strong>Tableau de bord</strong><span>+ Nouveau</span></div>
            <div class="mockup__kpis">
                @foreach ($kpis as $kpi)
                    <div class="mockup__kpi"><small>{{ \Illuminate\Support\Str::limit($kpi['label'] ?? '', 22) }}</small><b>{{ $kpi['value'] ?? '' }}</b><em>↑ {{ [12, 8, 24][$loop->index] }} %</em></div>
                @endforeach
            </div>
            <div class="mockup__chart">@foreach ($bars as $bar)<i style="height: {{ $bar }}%"></i>@endforeach</div>
            <div class="mockup__rows">
                @foreach ($rows as $row)
                    <div class="mockup__row"><i></i><b>{{ $row['title'] ?? '' }}</b><span>il y a {{ [2, 9, 21, 46][$loop->index] }} min</span><em @class(['is-warn' => $loop->index === 2])>{{ $loop->index === 2 ? 'En cours' : 'Validé' }}</em></div>
                @endforeach
            </div>
        </div>
    </div>
</div>
