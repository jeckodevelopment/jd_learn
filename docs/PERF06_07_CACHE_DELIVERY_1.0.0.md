# PERF-06 e PERF-07 — Cache e consegna su Joomla

## Cache dei metadati

Con la cache globale Joomla attiva, `com_jlms_outline_v1` memorizza solo i metadati immutabili del programma (moduli, titoli e pianificazione, non corpi delle lezioni, risposte, token o dati personali) nel cache handler del sito, per al massimo cinque minuti. L’applicazione continua a funzionare anche con cache disattivata o indisponibile. La chiave include versione pubblicata, hash della struttura e lingua. Pubblicare una nuova versione rende immediatamente irrilevante la vecchia chiave; ritiri, livelli, stato delle categorie, scadenze e visibilità sono valutati su dati correnti prima di usare la cache. Le finestre delle singole lezioni sono ricalcolate dopo la lettura; informazioni editoriali modificabili e docenti restano letti dal database.

Il plugin di sistema **JD Learn Menu** deve restare abilitato: esclude JD Learn dalle letture e scritture della cache delle pagine nativa, incluse le URL SEF già risolte dal router. Non condividere l’HTML o gli endpoint JD Learn al proxy/CDN e non forzare cache ignorando `private, no-store`. Se un’altra cache ha conservato risposte precedenti, svuotarla all’aggiornamento. Gli asset statici con versionamento WAM non sono HTML personalizzato.

## Consegna video e file

YouTube, Vimeo e Stream consegnano al browser; le API Stream sono riservate a grant e rinnovi, non al progresso. Per MP4 e file protetti in locale, JD Learn controlla i permessi a ogni richiesta, chiude la sessione prima del corpo e invia blocchi fino a 64 KiB senza trattenere buffer PHP rimovibili. HEAD non legge il corpo; GET e Range restituiscono byte non compressi con `no-transform`. La revoca si applica al prossimo GET/Range; i byte già consegnati o di una risposta in corso non si possono ritirare.

La baseline approvata resta PHP su Apache/LiteSpeed, senza Nginx, moduli di delega o storage proprietario obbligatorio. Un download in corso occupa ancora un worker PHP e un buffer non rimovibile o un proxy possono introdurre attese. Disattivare trasformazioni e buffering lato hosting sulle route di streaming e dimensionare i processi con il collaudo, non assumendo la capacità di sostenere centinaia di MP4 concorrenti.

## Collaudo da registrare

- AC-38: con cache Joomla attiva provare due browser/sessioni con livelli differenti e una sessione ospite. Controllare catalogo, pagina corso, aula, quiz, stato personale e autorizzazioni dopo revoca. Verificare che un aggiornamento editoriale o una nuova versione siano visibili anche a cache calda. Eseguire la stessa prova su reverse proxy/CDN effettivi se presenti.
- AC-28: testare il provider Stream con origini/protezione reali e controllare che le richieste ai segmenti siano browser-provider. Un utente non autorizzato non deve ricevere token o URL di riproduzione.
- AC-36: misurare localmente i file e i Range su hosting dichiarato nella campagna pre-stabile concordata. Annotare processi PHP occupati, latenza e throughput oltre all'integrità dei byte. Non inserire né eseguire il benchmark nelle pipeline.

Stato: collaudi ambientali non eseguiti. Le regressioni Joomla su fixture non attestano la capacità dell’hosting.
