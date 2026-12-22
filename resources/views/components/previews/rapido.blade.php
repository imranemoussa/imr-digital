{{--
    Hero de Rapido : une question posée en français, la réponse en chiffres par boutique, et une saisie
    proposée qui attend une confirmation. Reconstruit en code avec des données fictives ; remplacé dès
    qu'une capture est ajoutée dans l'administration (Catalogue › Logiciels › Médias).
    Styles : « Aperçu Rapido » dans app.css.
--}}
@props(['product'])
<div class="apercu apercu--rapido" role="img" aria-label="Une conversation avec Rapido : à la question « Combien on a vendu cette semaine, par boutique ? », il répond 1 845 300 francs, en hausse de 12 % sur la semaine précédente, avec le détail de trois boutiques. À côté, il propose d'enregistrer un bon de livraison photographié et attend une confirmation. Données fictives.">
    <div class="apercu__window" aria-hidden="true">
        <p class="apercu__said">Combien on a vendu cette semaine, par boutique&nbsp;?</p>

        <div class="apercu__answer">
            <p>Sur les 7 derniers jours, <strong>1&nbsp;845&nbsp;300&nbsp;F</strong>, soit +12&nbsp;% par rapport à la semaine précédente.</p>
            <ul class="apercu__bars">
                <li><span>Boutique Marché</span><i style="--w: 100%"></i><em>812&nbsp;400</em></li>
                <li><span>Boutique Plateau</span><i style="--w: 74%"></i><em>603&nbsp;100</em></li>
                <li><span>Boutique Koira Kano</span><i style="--w: 53%"></i><em>429&nbsp;800</em></li>
            </ul>
            <p class="apercu__actions"><span><x-glyph name="file-text" />Copier vers Excel</span><span><x-glyph name="link" />Partager le lien</span></p>
        </div>
    </div>

    <div class="apercu__card" aria-hidden="true">
        <p class="apercu__card-head"><span><x-glyph name="scan" />Bon de livraison lu</span></p>
        <p class="apercu__card-text">J'enregistre la réception de <strong>40 sacs de riz 25&nbsp;kg</strong> du fournisseur Sani et Frères&nbsp;?</p>
        <div class="apercu__buttons"><span class="is-primary">Confirmer</span><span>Annuler</span></div>
    </div>
</div>
