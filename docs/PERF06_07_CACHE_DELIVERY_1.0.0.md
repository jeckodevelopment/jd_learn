# PERF-06 e PERF-07 — Cache e consegna su Joomla

## Collaudo da registrare

- AC-38: con cache Joomla attiva provare due browser/sessioni con livelli differenti e una sessione ospite. Controllare catalogo, pagina corso, aula, quiz, stato personale e autorizzazioni dopo revoca. Verificare che un aggiornamento editoriale o una nuova versione siano visibili anche a cache calda. Eseguire la stessa prova su reverse proxy/CDN effettivi se presenti.
- AC-28: testare il provider Stream con origini/protezione reali e controllare che le richieste ai segmenti siano browser-provider. Un utente non autorizzato non deve ricevere token o URL di riproduzione.
- AC-36: misurare localmente i file e i Range su hosting dichiarato nella campagna pre-stabile concordata. Annotare processi PHP occupati, latenza e throughput oltre all'integrità dei byte. Non inserire né eseguire il benchmark nelle pipeline.

Stato: collaudi ambientali non eseguiti. Le regressioni Joomla su fixture non attestano la capacità dell’hosting.
