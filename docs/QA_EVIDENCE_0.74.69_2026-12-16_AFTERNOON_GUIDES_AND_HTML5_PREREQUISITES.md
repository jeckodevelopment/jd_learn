# JD Learn 0.74.69-dev — guide contestuali italiane e prerequisiti HTML5

16 dicembre 2026 · Joomla 6.2.2, Atum/Cassiopeia, istanza di collaudo con dati sintetici. Candidata di #1759, commit `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`.

## Venti punti di accesso italiani all’aiuto contestuale

- Caso: `QA-07469-AFTERNOON-IT-CONTEXTUAL-GUIDE-VIEWS`; riferimenti: DOC-02, DOC-08.
- Esito: superato per il caso osservato. Verificati i pulsanti nativi Aiuto di venti viste Atum: diciannove file italiani distinti, inclusi editor e schede di corso/docente/percorso, programma, quiz, materiali, iscritti, attestato, anteprima, coda e variabili email. Destinazione aperta, titolo e lang della pagina controllati; lingua profilo ripristinata. Non risolve il percorso al quiz pubblicato (#1779).

## HTML5: caricamento protetto non disponibile senza prerequisiti dell’hosting

- Caso: `QA-07469-AFTERNOON-HTML5-PRIVATE-UPLOAD-PREREQS`; riferimenti: PVD-02, PVD-05.
- Esito: bloccato sull’istanza di prova. Su bozza nuova: plugin HTML5 rilevato, soglia 90%, sottotitoli WebVTT e trascrizione salvati. L’editor segnala che l’upload MP4 richiede una directory esistente scrivibile fuori dalla web root e un ffprobe eseguibile configurato. La copia sintetica pubblica temporanea non è stata usata per aggirare il requisito ed è stata rimossa; plugin ripristinato. Riproduzione, Range, ripresa e credito non collaudati.

## Alternativa nativa da tastiera al riordino per trascinamento

- Caso: `QA-07469-AFTERNOON-KEYBOARD-ORDER-RELOAD`; riferimenti: AUT-01, CORE-20, SCR-13.
- Esito: superato per il caso osservato. Due lezioni in bozza sintetica; Move up con Invio cambia l’ordine e lo mantiene al ricaricamento. Rimossa soltanto la seconda lezione sintetica tramite conferma nativa; originale preservato. Il trascinamento non ha prodotto un esito conclusivo nel browser remoto ed è escluso dal superamento.

I diciannove file effettivi sono: dashboard, courses, pathways, teachers, questionbank, certificates, mailqueue, mailvariables, categoryreassignment, course, curriculum, enrollments, pathway, teacher, certificate, question, coursepreview, quiz e materials. Diagnostica e Dashboard puntano entrambe a dashboard. Esclusi gli altri contesti non aperti in questo giro.

Nessuna nuova accettazione integrale. Email disattivata; coda a zero e ultima esecuzione Mai. Nessuna modifica alle policy di hosting, al core o alla release.
