# JD Learn — Collaudo su tst, 22 dicembre 2026

## Ambiente

Joomla 6.2.2, JD Learn 0.74.78 (versione rilevata nella Gestione estensioni). Sessione amministrativa autorizzata sull’istanza tst. Nessun aggiornamento del pacchetto eseguito. Dati di prova sintetici, nessuna credenziale reale utilizzata nei contenuti.

## LES-02 — AC-66 / AC-95, verifica puntuale banca domande

| Scenario | Risultato osservato | Esito |
| --- | --- | --- |
| Creazione domanda non pubblicata con due risposte e una corretta | Conferma di salvataggio, domanda #2 versione 1 in elenco | Superato per il salvataggio |
| Riapertura di testo e spiegazione in modalità sorgente | Il collegamento con parametro di credenziale fittizio conserva href in entrambi i campi | Filtraggio non superato sulla 0.74.78 |
| Modifica del testo e nuovo salvataggio | Conferma, domanda #2 versione 2 | Superato |
| Duplicazione | Conferma di nuova bozza indipendente #3, versione 1, non pubblicata; contenuto del testo conservato | Superato |
| Cestinazione e ripristino della domanda #2 | Conferme native, stato Trashed seguito da Unpublished, versioni 3 e 4 | Superato |

Il difetto di filtraggio è già trattato dalla correzione #2231 e dal verbale della candidata 0.74.81. Il risultato su tst non verifica quella correzione. Nessun collegamento di prova è stato aperto. Le prove non dimostrano l’intero perimetro di sicurezza e integrazione editoriale AC-66/95.

## Limiti

La successiva verifica del filtro di ricerca è stata interrotta da un timeout della sessione browser e non è stata valutata. Le due bozze sintetiche #2 e #3 restano non pubblicate. Nessuna promozione della matrice o modifica delle accettazioni complete sulla base di queste prove.
