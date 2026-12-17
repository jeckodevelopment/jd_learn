# Verbale Joomla del 17 dicembre 2026: visibilità e aiuto dei percorsi

Joomla 6.2.2, Atum e Cassiopeia, dati sintetici su istanza isolata. Candidata 0.74.69-dev, [artefatto CI #1846](https://github.com/jeckodevelopment/jd_learn/actions/runs/50021369678/artifacts/17101685147), installato dopo confronto SHA-256 interno.

## Percorso visibile dal menu nativo

| Prova | Riscontro |
|---|---|
| Categoria nativa pubblicata con accesso **Public** e voce di menu Joomla **Learning pathways**. | Una scheda con due corsi; il collegamento apre il dettaglio. |
| Valori di ordine temporanei 10 e 20; salvare e riaprire l’editor. | Ordine normalizzato a 0/1. Passo 1: corso in sola consultazione; passo 2: Fondamenti. |
| Aprire il dettaglio come discente sintetico Registered con iscrizioni preesistenti. | Due azioni **Resume** e riepilogo 0%; nessuna nuova azione d’iscrizione. |
| Archiviare il percorso (rev. 2), poi ripubblicarlo (rev. 3). | La scheda sparisce dall’elenco; ripubblicandola tornano gli stessi due passi e il riepilogo 0%. |
| Impostare **Special** (rev. 4) e rimettere **Public** (rev. 5). | La scheda è assente per lo stesso Registered con **Special**; ripristinando **Public** riappare con gli stessi passi, due **Resume** e 0%. |

LCM-05 resta **Parziale**: non verificati ospite, ruoli diversi, conservazione di un progresso non zero, Finder e gli altri scenari del requisito. Nessun comando di invio o accodamento eseguito in questo flusso.

## Aiuto contestuale IT e EN

- Nell’elenco e nell’editor amministrativo del percorso, il comando nativo **Help** è stato aperto tramite Invio: destinazioni `pathways.html` e `pathway.html`.
- Inglese: **Learning pathways** e **Learning pathway editor**. Italiano: **Elenco percorsi** ed **Editor percorso formativo**.
- Gli aiuti dei campi in entrambe le lingue spiegano che aggiungere corsi al percorso non attribuisce iscrizioni né accesso, e che il numero di ordinamento minore precede gli altri. Uscita dal form con **Close/Cancel**, senza ulteriori modifiche.
- Lingua inglese ripristinata tramite scelta nativa della sessione; predefiniti del sito e dell’amministrazione invariati.

Riscontro supplementare DOC-06, che resta **Parziale**. Non sono stati verificati viewport mobile, ausili di lettura, prova indipendente DOC-P5 o altre viste. Nessuna nuova accettazione.
