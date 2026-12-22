{{--
    Hero de Sahel Fuel : la clôture d'un poste de pompiste, reconstruite en code avec des données fictives,
    et le jaugeage d'une cuve. Remplacée dès qu'une capture est ajoutée dans l'administration
    (Catalogue › Logiciels › Médias). Styles : « Aperçu Sahel Fuel » dans app.css.
--}}
@props(['product'])
<div class="poste" role="img" aria-label="Clôture d'un poste dans Sahel Fuel : les litres relevés à deux pistolets, le montant attendu, les espèces et les bons remis, et un écart de 292 francs. À côté, une cuve de gasoil jaugée à 25 %, sous son seuil d'alerte. Données fictives.">
    <div class="poste__window" aria-hidden="true">
        <div class="poste__path"><span>Station Plateau</span><span>Poste du matin</span><span class="ref">6&nbsp;h – 14&nbsp;h</span></div>
        <div class="poste__head">
            <p class="poste__title">Clôture du poste d'Issa K.</p>
            <span class="poste__status">À valider</span>
        </div>

        <table class="poste__index">
            <thead><tr><th>Pistolet</th><th>Ouverture</th><th>Clôture</th><th>Litres</th></tr></thead>
            <tbody>
                <tr><td><strong>1</strong> Super</td><td>184&nbsp;212,4</td><td>185&nbsp;046,9</td><td>834,5</td></tr>
                <tr><td><strong>2</strong> Gasoil</td><td>96&nbsp;530,0</td><td>97&nbsp;151,5</td><td>621,5</td></tr>
            </tbody>
        </table>
        <p class="poste__photos"><x-glyph name="scan" /><span>4 photos de compteur jointes</span></p>

        <dl class="poste__sum">
            <div><dt>Attendu</dt><dd>865&nbsp;792&nbsp;F</dd></div>
            <div><dt>Espèces</dt><dd>790&nbsp;500&nbsp;F</dd></div>
            <div><dt>Bons carburant</dt><dd>75&nbsp;000&nbsp;F</dd></div>
            <div class="is-gap"><dt>Écart</dt><dd>−292&nbsp;F</dd></div>
        </dl>
    </div>

    <div class="poste__tank" aria-hidden="true">
        <p class="poste__tank-name"><span>Cuve 2, gasoil</span><span class="ref">6&nbsp;h&nbsp;10</span></p>
        <div class="poste__level"><span style="height: 25%"></span><i style="bottom: 30%"></i></div>
        <p class="poste__tank-value"><strong>7&nbsp;420&nbsp;L</strong> sur 30&nbsp;000&nbsp;L</p>
        <p class="poste__tank-alert">Sous le seuil d'alerte de 30&nbsp;%</p>
    </div>
</div>
