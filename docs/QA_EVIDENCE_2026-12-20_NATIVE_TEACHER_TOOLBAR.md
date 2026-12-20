# CORE-20 — docenti, toolbar, paginazione e storico Joomla

20 dicembre 2026, 00:47–00:50 UTC. Joomla 6.2.2 Atum/Chromium, amministratore sul clone con JD Learn 1.0.2 di prova costruita da `c7a3b9baea64daf2f7eb56bf9b38a6229ef82eaa` (non pubblicata). Solo profili sintetici.

## Docenti: ricerca, stato e versioni

- JD Learn → Teachers: l'etichetta accessibile è **Search teachers** e il suggerimento descrive nome, alias e `id:123` (ricollaudo EN di #1743). Su due record, Invio con il nome Alpha restituisce solo Alpha; Invio con `id:2` restituisce solo Beta; Clear restituisce entrambi.
- Selezione dei due record con Spazio e Publish unico: entrambi Published, revisione 2. Ordinamento ID descending: Beta (2) prima di Alpha (1); Unpublish sui due: entrambi Unpublished, revisione 3.
- Su sei profili e limite cinque, prima pagina ID 6–2, seconda pagina solo Alpha (ID 1); navigazione avanti/indietro da tastiera mantiene ordinamento e limite senza duplicati. Trash di Beta lo toglie dalla lista normale; filtro Trashed restituisce solo Beta alla revisione 4. Restore lo restituisce Unpublished alla revisione 5 nel relativo filtro.
- Il form Beta mostra la biografia iniziale. Un salvataggio modificato aggiunge una seconda voce al dialogo **Versions** nativo Joomla; Restore della voce precedente riporta la biografia originale e mantiene Unpublished. Nessun profilo è rimasto pubblicato a fine test.

Riscontro parziale CORE-20: ruolo amministratore, locale EN e viewport desktop; non sostituisce le prove sulle altre liste o su ruoli delegati e altri viewport.
