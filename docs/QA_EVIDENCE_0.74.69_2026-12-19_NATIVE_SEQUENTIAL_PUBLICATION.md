# Collaudo Joomla — pubblicazione sequenziale e navigazione dall’editor
Data: 19 dicembre 2026. Joomla 6.2.2, Atum e Cassiopeia, Chromium, clone temporaneo con dati sintetici. Invio Joomla disabilitato prima dell’installazione. Nessuna modifica applicativa o in produzione.

Candidata installata: [0.74.69-dev, run 50447932387, artefatto 17293922123](https://github.com/jeckodevelopment/jd_learn/actions/runs/50447932387/artifacts/17293922123), head verificato `51f54cc91ad4bcac7fd4c82066601876fb5285b6`; integrazione `16a39227acd56f5d4c146993e5c4c56443953996`. SHA-256 dello ZIP Joomla interno: `0e837d9cff0ddd1b7aaf10c02b111bb7bbc63b8f87b98d2d5c68bc90ce7e5119`, corrispondente al manifest.

## AUT-03 — prima lezione disponibile il giorno zero
**Esito: superato per la regressione #2020 / AC-86.** Corso Sequential con A, B e D obbligatorie e C facoltativa; A rinviata di un giorno e D nominalmente al giorno zero. Preliminary checks e Approve and publish hanno entrambi rifiutato la bozza: “Set the first required lesson in the sequential programme to release on day 0. Later lessons cannot be used to start the programme.” V1 è rimasta Draft. Portando A al giorno zero, V1 è stata pubblicata. Un discente Registered si è iscritto tramite Enroll and start, ha aperto A e l’ha completata; progresso 33% e B immediatamente apribile sulla V1.

## EDGE-03 — termine assoluto e sblocco relativo
**Esito: superato per la regressione #2021 / criterio 07.** In V2, B si sblocca un giorno dopo l’iscrizione. Con termine il 19 dicembre alle 16:40 nel fuso mostrato dall’editor, il preflight e il comando Publish update (dopo la conferma nella schermata Review programme update) hanno entrambi restituito “A required lesson cannot be reached within the course availability window.” V2 è rimasta Draft, V1 pubblicata e progresso dello storico invariato. Posticipando il termine al 21 dicembre alle 17:00, V2 è stata pubblicata. Il primo discente ha conservato V1, A completata al 33% e il collegamento a B. Un secondo discente ha iniziato sulla V2, ha completato A al 33% e B era ancora rinviata di un giorno, non bloccata dal prerequisito. Il recupero di una versione impossibile già pubblicata non è stato esercitato.

## AUT-01 — navigazione con modifiche non salvate
**Esito: parziale con una regressione confermata.** Back to course da una lezione con titolo modificato ha chiesto conferma; annullando, il titolo modificato è rimasto nel form. Teaching rules ha invece navigato senza conferma con un titolo modificato (mouse) e con un corpo TinyMCE modificato (Invio). Alla riapertura erano presenti solo i valori precedentemente salvati. Tracciato separatamente nella [#2105](https://github.com/jeckodevelopment/jd_learn/issues/2105), senza correzioni in questo lotto.

Queste verifiche non aggiungono accettazioni: AUT-03 ed EDGE-03 erano già conteggiati. Il riscontro negativo AUT-01 richiede riconciliazione con la matrice prima di considerare corrente l’accettazione precedente.
