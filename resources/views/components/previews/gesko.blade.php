{{--
    Hero de GESKO : une vente à la caisse, réglée en partie à crédit, et la fiche du client qui doit,
    reconstruites en code avec des données fictives. Remplacées dès qu'une capture est ajoutée dans
    l'administration (Catalogue › Logiciels › Médias). Styles : « Aperçu GESKO » dans app.css.
--}}
@props(['product'])
<div class="apercu apercu--gesko" role="img" aria-label="Une vente dans GESKO : quatre articles pour 40 050 francs, 20 000 payés en espèces et le reste noté à crédit au nom de la cliente. À côté, sa fiche : elle doit 48 550 francs. Données fictives.">
    <div class="apercu__window" aria-hidden="true">
        <div class="apercu__path"><span>Boutique Marché</span><span>Caisse</span><span class="ref">V-2026-0412</span></div>
        <div class="apercu__head">
            <p class="apercu__title">Vente à Haoua S.</p>
            <span class="apercu__status">Crédit en partie</span>
        </div>

        <table class="apercu__table">
            <thead><tr><th>Article</th><th>Qté</th><th>Prix</th><th>Total</th></tr></thead>
            <tbody>
                <tr><td>Riz parfumé 25&nbsp;kg</td><td>1</td><td>17&nbsp;500</td><td>17&nbsp;500</td></tr>
                <tr><td>Huile 5&nbsp;L</td><td>2</td><td>6&nbsp;500</td><td>13&nbsp;000</td></tr>
                <tr><td>Lait en poudre 400&nbsp;g</td><td>3</td><td>2&nbsp;250</td><td>6&nbsp;750</td></tr>
                <tr><td>Sucre 1&nbsp;kg</td><td>4</td><td>700</td><td>2&nbsp;800</td></tr>
            </tbody>
        </table>

        <dl class="apercu__sum">
            <div><dt>Total</dt><dd>40&nbsp;050&nbsp;F</dd></div>
            <div><dt>Espèces</dt><dd>20&nbsp;000&nbsp;F</dd></div>
            <div class="is-accent"><dt>À crédit</dt><dd>20&nbsp;050&nbsp;F</dd></div>
        </dl>
        <p class="apercu__note"><x-glyph name="send" /><span>Ticket envoyé en PDF sur WhatsApp</span></p>
    </div>

    <div class="apercu__card" aria-hidden="true">
        <p class="apercu__card-head"><span>Haoua S.</span><span class="ref">CL-0087</span></p>
        <p class="apercu__card-big">Doit <strong>48&nbsp;550&nbsp;F</strong></p>
        <ul class="apercu__moves">
            <li><span>Aujourd'hui, vente V-0412</span><em>+20&nbsp;050</em></li>
            <li><span>Il y a 12 jours, règlement</span><em class="is-down">−10&nbsp;000</em></li>
        </ul>
    </div>
</div>
