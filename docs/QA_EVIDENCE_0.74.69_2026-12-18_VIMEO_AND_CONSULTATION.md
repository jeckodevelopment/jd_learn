# Collaudo Joomla: Vimeo e prima pubblicazione in sola consultazione

Joomla 6.2.2, Atum/Cassiopeia, browser Chromium, istanza di prova isolata, solo dati sintetici. Candidata [0.74.69-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/50233518042/artifacts/17199595218), runtime `e14f437`, invio email Joomla disattivato. Nessun URL o riferimento del video riservato è riportato.

## Riproduzione Vimeo e progresso

- Plugin Vimeo e SDK ufficiale attivi solo sul clone, policy **Show player when the lesson opens**. V1 con una lezione video obbligatoria, soglia 25%, durata automatica rilevata di 5 secondi per la clip non in elenco autorizzata.
- Nell'anteprima editoriale, **Play** ha raggiunto **Replay**. La V1 pubblicata è stata aperta dal catalogo con un discente sintetico Registered: **Enroll and start**, **Play**, **Replay**, quindi **Video lesson completed.** Il progresso passa da 0% a 100% e rimane al 100% dopo ricarica.
- Il risultato riguarda questa combinazione di clip, browser e configurazione. Non dimostra velocità, lingue, sottotitoli o compatibilità con tutti i riferimenti Vimeo.

## Disattivazione e riattivazione del provider

Il discente già completato riapre la V1 tramite **Review** al 100%. In Joomla si disattiva solo il plugin Vimeo: una ricarica normale mostra **The video is unavailable. Reload the lesson to try again.**, nessun iframe video e progresso ancora **Completed 100%**. Riattivando lo stesso plugin, la ricarica ripristina un iframe e conserva il completamento. Un secondo discente Registered, senza storico, si iscrive a V1 con il plugin disattivato: stesso avviso e zero iframe, 0% anche dopo ricarica e nessun completamento, pur mostrando la lezione **In progress**. Evidenza puntuale per PVD-05.

## Sessione e velocità di riproduzione

- Con lo stesso browser, una nuova sessione autenticata del primo discente conserva il 100%: non provati altri browser, dispositivi o uso offline (STU-03).
- Con Vimeo attivo, scelta velocità **1.25×**: selezione conservata dopo ricarica e velocità effettiva del media pari a 1.25; 100% invariato. Ripristinata **1×**. Non provati lingue, sottotitoli o altri provider (STU-05).

## Confronto con il video pubblico originale

Nella sola bozza V2 dello stesso corso, con la stessa configurazione del provider, la clip pubblica già tracciata in [#1898](https://github.com/jeckodevelopment/jd_learn/issues/1898#issuecomment-7835287849) ha fornito una durata di 62 secondi. Dopo **Play**, l'anteprima editoriale mostra **Video provider unavailable.** La V1 pubblicata non è stata modificata. L'esito negativo è circoscritto al campione e alla prova svolta; la causa non è stabilita e l'issue resta aperta.

## Prima pubblicazione in sola consultazione

Corso nuovo: un modulo, due lezioni **Text · Optional** con testo non vuoto, nessun prerequisito. Impostata **Consultation only**, il preflight indicava **No basic structure blockers were detected.** **Approve and publish** ha portato la prima V1 da Draft a Published. Il discente Registered ha letto entrambi i contenuti; nell'aula non compaiono né barra del progresso, né comando di completamento. Il caso storico [#1763](https://github.com/jeckodevelopment/jd_learn/issues/1763) non è riprodotto; la fixture originale non era disponibile e la causa resta indeterminata.

## Cambio lezione e riordino con modifiche non salvate

Ricollaudo ordinario [#1896](https://github.com/jeckodevelopment/jd_learn/issues/1896) nella sola V2 Draft del corso di consultazione. Una modifica non salvata al titolo di A richiede conferma sia selezionando B, sia con **Actions → Move down**. Annullando, il titolo digitato resta nell'editor e l'ordine A/B non cambia. Accettando esplicitamente il cambio a B e riaprendo A, si ritrova il titolo originale salvato, senza modifica d'ordine.

## Conflitto su descrizione di un materiale

Ricollaudo ordinario [#1902](https://github.com/jeckodevelopment/jd_learn/issues/1902): stesso TXT sintetico di 51 byte e stesso materiale di corso in bozza in due schede. B salva per prima; la vecchia scheda A riceve l'avviso contestuale **Your unsaved description (copy what you need)** con il proprio testo esatto, mentre l'editor mantiene il valore salvato da B. Ricaricando indipendentemente si confermano valore B, ID e dimensione invariati. Ripristinata la descrizione iniziale.

## Avvio in erogazione sospesa

Ricollaudo ordinario supplementare [#1903](https://github.com/jeckodevelopment/jd_learn/issues/1903): V1 con una sola iscrizione esistente; **Suspend course**, poi chiusura e riapertura delle ammissioni senza **Resume**. Un secondo Registered non iscritto vede l'avviso di sospensione, non il pulsante **Enroll and start**; nessun 403, conteggio iscrizioni ancora uno. Con **Resume** ricompare **Enroll and start**. Non riprodotto il percorso storico con ripristino da archivio.

Riscontri puntuali, non nuove accettazioni integrali. Nessuna modifica applicativa.
