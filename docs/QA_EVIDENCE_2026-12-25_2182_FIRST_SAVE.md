# #2182 — Ricollaudo del primo salvataggio HTML5

25 dicembre 2026, 00:23–00:24 CET. Pacchetto ufficiale JD Learn 0.74.86-dev [PR #2276, artefatto GitHub 17806789474](https://github.com/jeckodevelopment/jd_learn/actions/runs/51680435689/artifacts/17806789474), runtime merge `a476fe96c1f4b7cceab958b5cf0f108839d40022`, ZIP installabile SHA-256 `1f958e7ff54fc80b44914561e26118ec800c68010581d6b83009c218bdfd2426` verificato. Joomla 6.2.1 / PHP 8.4.28 / MariaDB 11.8.9 / Chromium 156.0.8078.79, su clone isolato loopback con dati sintetici e invio e-mail disattivato. Installazione con il comando nativo Joomla; corso #11, versione #11, modulo e lezione video #10 creati con i servizi Joomla. MP4 H.264/AAC sintetico caricato mediante form nativo amministrativo, durata effettiva 25.000 ms, consegna PHP bounded, storage gestito (radice esterna vuota) e percorso ffprobe vuoto. Pubblicazione tramite servizio nativo. Nessuna modifica runtime né intervento su tst/produzione.

## Esito della coorte finale

| Percorso reale | Salvataggi HTTP | Progresso persistente |
| --- | --- | --- |
| Nuovo discente Registered A: scheda del corso → **Enroll and start**, aula `lesson_id=0`, lezione effettiva #10; visione ininterrotta sino alla fine, senza clic sul programma laterale | 3/3 HTTP 200 | Aula 100%; DB completati 1/1, `covered_ms=resume_ms=25000`, stato `completed` |
| Nuovo discente Registered B: stesso percorso; pausa a 16,005373 s, risposta JSON HTTP 200 `success=true`, `resume_ms=16005`; ricaricamento del medesimo URL, ripresa a 16,004999 s, visione residua sino alla fine | 3/3 HTTP 200 | Aula 100%; DB completati 1/1, `covered_ms=resume_ms=25000`, stato `completed` |

Nelle due iscrizioni indipendenti nessun errore di richiesta `video.save`; entrambi gli ID risolti nelle opzioni frontend sono quelli della lezione effettiva, non zero. Anche una precedente esecuzione ininterrotta sulla stessa build aveva raggiunto il 100% (due salvataggi HTTP 200); le correzioni della configurazione URL loopback e dello script di misura per le altre prove preliminari non riguardano il prodotto. Nessun identificativo di sessione, account o URL firmato acquisito nel verbale.

## Evidenza cumulativa e decisione

- [Commento originale del 20/12](https://github.com/jeckodevelopment/jd_learn/issues/2182#issuecomment-7894781233) e [ricollaudo SCR-07](QA_EVIDENCE_2026-12-20_SCR07_SAVE_RECOVERY.md#controprova-su-hosting-con-la-build-2176): due nuove iscrizioni sulla stessa build .70 e hosting del riscontro; pausa/ripresa a 19,16 s e visione ininterrotta, entrambe al 100%, senza selezionare la lezione esplicitamente.
- [Verbale dell'ulteriore ricollaudo 22/12](QA_EVIDENCE_2026-12-22_NIGHT_PROGRESS_CADENCE.md#pro-06-e-regressione-2182--iscrizione-progresso-attestato): tre nuove iscrizioni da `Enroll and start`, una isolata e due concorrenti, sei `video.save` HTTP 200 e tutti al 100%. Prove distinte di concorrenza/retry documentate nello stesso verbale e nel [ricollaudo PRO-06](QA_EVIDENCE_2026-12-24_PRO06_PHYSICAL_DEVICES.md).
- Il codice corrente risolve la lezione implicita in `LearningService::classroom()`, passa l'ID risolto sia a lesson.begin sia a video tramite `HtmlView`, distingue gli errori transitori con pausa/retry dello stesso batch e non attribuisce crediti prima della conferma. Non emerge un difetto deterministico legato al parametro zero.

L'evento originale a 15,94 s rimane storico, con causa non stabilita (assenza di trace HTTP di quell'evento). **Ricollaudo attuale riuscito / difetto non riprodotto; segnalazione chiusa senza inventare una nuova correzione del codice.** In caso di ricorrenza, riaprire raccogliendo solo status HTTP, codice errore e `request_id` non sensibili; non conservare token, payload o grant. Nessuna modifica al conteggio delle accettazioni, né nuove prove CI.
