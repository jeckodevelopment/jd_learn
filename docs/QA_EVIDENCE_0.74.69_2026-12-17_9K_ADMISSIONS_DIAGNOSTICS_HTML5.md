# Collaudo Joomla 9K: domande di iscrizione, diagnostica e HTML5

17 dicembre 2026, 21:49–21:56 UTC. Istanza effimera Joomla 6.2.2 con Atum/Cassiopeia e soli dati sintetici. [Candidata 0.74.69-dev, PR #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775). Nove riscontri parziali; nessuna nuova accettazione, 120/234 invariate. Nessuna modifica alla produzione, al canale stabile o al core Joomla.

## Domanda pendente e approvazione ordinaria

Corso sintetico #2: da Automatic a Request con approvazione. Il discente #257 invia la domanda #1: risulta pendente, senza Start né aula, e il gestore vede una sola domanda. Approve genera esattamente una iscrizione Active #8 (V2, edizione #6, 0%); la domanda non è più pendente e Start apre la lezione testuale. L’iscrizione storica #5 su V1 resta completata al 100%.

## Rifiuto ordinario e nota interna

Un secondo discente (#252) invia domanda #2 e vede lo stato pendente. Reject con nota interna sintetica non crea un’iscrizione. Il frontend mostra «Your enrollment request for this course was declined», senza nota, Start o errore 409. Ripristinato Automatic. Outbox 0: non verificati invio, riapertura o finestre diverse.

## Diagnostica consultabile da tastiera

Operations health, Configuration checks e Bulk certificate recovery sono chiuse al caricamento e si aprono ciascuna con Invio. Gli stati OK e Needs attention hanno testo e indicazioni operative; la vista dichiara il carattere di sola lettura. Nessuna esecuzione di task, ripristino, email o controllo remoto Stream. Per la pulizia materiali orfani e il recupero PDF non configurati compare il suggerimento non pertinente «do not substitute manual sends», registrato separatamente in #1930.

## Anteprima conservazione e cancellazione

La normale anteprima conservazione mostra cinque gruppi Not configured senza eliminazioni. Anteprima personale #254: un blocco per certificato, due iscrizioni, un soggetto e una risposta. #257: nessun blocco, due iscrizioni, una domanda, un soggetto, zero righe email o risposte. Nessuna cancellazione, esportazione o prova di backup.

## Controllo di integrità storico

Il controllo di integrità su un PDF storico riporta Intact PDF / Verified. Nessuna rigenerazione, download o verifica esaustiva dello storage.

## Prerequisiti locali HTML5

Plugin HTML5 temporaneamente attivato, unico dei quattro; la diagnostica distingue installato/registrato da non configurato. L’editor richiede una radice scrivibile fuori dall’area pubblica e ffprobe eseguibile; senza MP4 allegato il controllo preliminare segnala riproduzione incompleta e durata non rilevata, separatamente dagli avvisi per revisione dei sottotitoli e trascrizione. Nessun upload, playback, streaming o pubblicazione.

## Sottotitoli e conservazione del modulo

Per la lezione Video facoltativa #24 in V7, WebVTT sintetico senza lingua è rifiutato nel form con titolo, flag facoltativo, soglia 73 e WebVTT intatti. Aggiunto en, il salvataggio riesce e riaprendo si ritrovano 73, en e WebVTT. La rimozione senza spunta non elimina; con conferma mirata viene rimossa solo #24. V7 torna a quattro lezioni, plugin disabilitato. Nessuna prova di resa dei sottotitoli nel player.

## Editor docente con template indipendente

Riscontro supplementare sul difetto già chiuso #1723. Con Edit Own limitato al gruppo sintetico #10 e docente collegato #252, il vero editor si apre nel template indipendente temporaneo #13, con iframe same-origin autorizzato. A 320/390/768 CSS px, le larghezze interne sono 305/375/753 px, uguali alle corrispondenti scroll width; nessun controllo visibile oltre il margine destro e un H1 Edit profile in ogni vista. A 320 px, Space seleziona Decorative image Yes mantenendo il focus e senza overflow; Space torna a No, senza salvataggio. Ripristinati Cassiopeia #11 predefinito, gruppo e permesso Edit Own Inherited; profilo pubblico, senza comando di modifica. Le scorciatoie non hanno cambiato DPR=1 o larghezza 1348 CSS px: nessun vero zoom al 200%, tecnologia assistiva o altro dispositivo verificato.

## Riordino della bozza con puntatore

Su V7 Draft e senza modifiche in sospeso, trascinare Step Two prima di Step One. L’interfaccia indica «Saving the new order…»; una scheda amministrativa distinta conferma Two, One, Quiz, Document. Il trascinamento inverso e una ricarica indipendente confermano il ripristino One, Two, Quiz, Document; V7 resta Draft con quattro lezioni. Non copre moduli diversi, navigazione senza JavaScript o modifiche non salvate (#1896 invariata).
