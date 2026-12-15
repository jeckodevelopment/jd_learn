# Verbale Joomla: quinto provider video e area personale

15 dicembre 2026. Joomla 6.2.2, Atum/Cassiopeia; candidata JD Learn 0.74.67-dev da #1703, commit `3aed6a3cfa9524e987c478e601bdd0c70b7bca10`. Istanza isolata e clone locale, dati sintetici. Nessuna posta inviata o accodata, nessun servizio esterno.

## PVD-06 — Superata

| Criterio | Test ed esito |
|---|---|
| `criterion_01` | Installato da Joomla un quinto plugin `jlmsvideo`, temporaneo e separato dal componente. Si registra con contratto major 1, è selezionabile come `QA Local sample` e pubblica correttamente la versione di prova. Usa una sola sorgente fissa: un pattern sintetico di 25 secondi incluso nel plugin. Nessuna modifica al modello del corso, al core Joomla o agli altri provider. |
| `criterion_02` | Il discente entra nel corso con tre attività obbligatorie. In aula il browser riproduce realmente il video, messo in pausa a 5,766 s; ricaricando riparte da circa 5,766 s. Con soglia all'80%, a fine video il server conferma la lezione; dopo la ricarica appare `Completed` e il corso è al 33%. La disabilitazione del plugin mostra `The video is unavailable. Reload the lesson to try again.`, non crea un player e non perde il credito. Dopo riattivazione il credito resta. Lezione di testo e quiz (2/2) portano il corso a `Completed`, 100% in My Courses. L'aggiornamento della sola percentuale senza ricarica è tracciato in #1754. |
| `criterion_03` | Con il plugin disabilitato, la nuova copia rimane `Unpublished` e `Draft`, con messaggio Joomla `Plugin disabled, missing or not registered. Check the Joomla plugin manager.`. Sul clone Joomla, lo stesso plugin installato con CLI nativa e contract major 2 viene rifiutato con `PROVIDER_CONTRACT_MISMATCH`. Tornato al major 1, senza capacità seek una bozza con copertura obbligatoria è respinta dal workflow nativo con `COM_JLMS_PUBLICATION_UNSUPPORTED`: resta in bozza, senza edizioni. Stesso controllo con position/duration/seek presenti: pubblicazione e una sola edizione. |

Non si estende il risultato a YouTube, Vimeo, Cloudflare Stream, consegna di file video riservati, browser/dispositivi ulteriori o prova integrale AC-99. Non sono stati impiegati video o servizi esterni.

## STU-01 — Parziale, evidenza aggiuntiva

- In My Learning e My Courses, l'iscrizione originale al 50% offre `Resume` e apre il quiz corrispondente; completando il secondo corso, My Courses mostra distintamente `Completed`, 100% e `Review`.
- Dopo annullamento della sola iscrizione sintetica, My Courses mostra `Enrollment cancelled`, 50% invariato, suggerimento di controllare il catalogo e nessun Resume. L'aula usata poco prima risponde 403. La nota amministrativa di motivazione non è esposta.
- Con corso assegnato a una lingua non disponibile per quel contesto, la riga mostra `The course language is currently unavailable` e il suggerimento di cambiare lingua; assegna di nuovo la lingua `All` e riappare il motivo di annullamento. Con il corso ritirato si vede invece `Classroom access is currently unavailable. Your history is preserved.` e il suggerimento di contattare il gestore; ripubblicato, torna lo stato di annullamento. 50% sempre conservato, nessun Resume quando bloccata. Ripristinate lingua del corso, pubblicazione e lingua contenuti temporanea.
- Non sono attestati tutti i motivi in entrambe le lingue sulla candidata: restano le finestre personali futura/scaduta e le combinazioni non osservate. Nessuna promozione di STU-01.
