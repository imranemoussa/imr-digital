{{--
    Hero de DocuCore : la fiche d'un dossier, reconstruite en code avec des données fictives,
    et l'assistant qui attend une confirmation. Remplacée dès qu'une capture est ajoutée
    dans l'administration (Catalogue › Logiciels › Médias). Styles : « Aperçu DocuCore » dans app.css.
--}}
@props(['product'])
<div class="dossier" role="img" aria-label="Fiche d'un dossier dans DocuCore : la prochaine audience, les pièces, une tâche en retard, et l'assistant qui demande de confirmer une nouvelle audience. Données fictives.">
    <div class="dossier__window" aria-hidden="true">
        <div class="dossier__path"><span>Clients</span><span>Ets Garba et Fils</span><span class="ref">DOS-2026-014</span></div>
        <div class="dossier__head">
            <p class="dossier__title">Ets Garba et Fils c/ SARL Bâtir Plus</p>
            <span class="dossier__status">En cours</span>
        </div>
        <dl class="dossier__facts">
            <div><dt>Procédure</dt><dd>Recouvrement</dd></div>
            <div><dt>Avocat</dt><dd>Me Aïssa Hamani</dd></div>
            <div><dt>Client</dt><dd class="ref">CLI-2026-031</dd></div>
        </dl>

        <div class="dossier__next">
            <x-glyph name="calendar" />
            <div><strong>Audience, jeudi 14&nbsp;janvier, 9&nbsp;h</strong><span>Tribunal de commerce de Niamey, rappel 3 jours avant</span></div>
        </div>

        <p class="dossier__label">Pièces</p>
        <ul class="dossier__docs">
            <li><x-glyph name="file-text" /><span>Jugement du 12 novembre 2026</span><em>Jugement</em></li>
            <li><x-glyph name="file-text" /><span>Conclusions en réponse</span><em>Version 3</em></li>
            <li><x-glyph name="lock" /><span>Relevés bancaires du débiteur</span><em>Confidentiel</em></li>
        </ul>

        <p class="dossier__label">Tâches</p>
        <p class="dossier__task"><x-glyph name="clipboard-check" /><span>Signifier le jugement</span><em>En retard de 2 jours</em></p>
    </div>

    <div class="dossier__ask" aria-hidden="true">
        <p class="dossier__said">Ajoute l'audience de renvoi du 4&nbsp;février.</p>
        <div class="dossier__recap">
            <p><strong>Nouvelle audience</strong></p>
            <p>Jeudi 4&nbsp;février 2027, 9&nbsp;h<br>Tribunal de commerce de Niamey<br><span class="ref">DOS-2026-014</span></p>
        </div>
        <div class="dossier__buttons"><span class="is-primary">Confirmer</span><span>Annuler</span></div>
    </div>
</div>
