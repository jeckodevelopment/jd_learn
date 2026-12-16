# JD Learn 0.74.69-dev — pubblicazione in sola consultazione e controllo italiano

16 dicembre 2026 · Joomla 6.2.2, Atum; dati sintetici e istanza temporanea. Candidata di #1759, commit `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`.

## Sola consultazione: tre controlli riusciti alla prima pubblicazione

- Caso: `QA-07469-AFTERNOON-CONSULTATION-FIRST-PUBLISH-CONTROLS`; riferimenti: AUT-02, AUT-03.
- Esito: superato per i controlli osservati. Passano sulla stessa build in una diversa istanza tre V1 indipendenti in Consultation only: una lezione Text · Optional, due lezioni Text · Optional, e due lezioni con prerequisito aggiunto e poi rimosso. Nell’ultima il preflight bloccava prima della rimozione; tornato verde, la pubblicazione è riuscita. #1763 non riprodotta su questo campione, non chiusa e nessuna modifica applicativa.

## Aggiornamento da apprendimento a sola consultazione

- Caso: `QA-07469-AFTERNOON-CONSULTATION-PUBLISHED-UPDATE`; riferimenti: AUT-02, AUT-04, EDGE-11.
- Esito: superato per i controlli osservati. V1 pubblicata con un testo obbligatorio. Dalla V2, modalità Consultation only e testo facoltativo: Review programme update, conferma esplicita, Publish update riuscito. Riapertura: V2 Published conserva Consultation only e Text · Optional, V1 storica ancora leggibile con Text · Required. Nessun iscritto spostato.

## Singolare del riepilogo del programma riprodotto in italiano

- Caso: `QA-07469-AFTERNOON-SUMMARY-PLURAL-IT`; riferimenti: CORE-06.
- Esito: non superato. In it-IT, una sola lezione e un solo modulo: intestazione 1 lezioni e riepilogo 1 moduli · 1 lezioni. Estensione della riproduzione en-GB nella issue #1760; non attribuito al core. Ripristinata lingua backend originale.

Le tre V1 e il corso usato per la V2 sono tornati non pubblicati. L’esito negativo precedente di #1763 rimane storico: non dichiarato risolto o riproducibile in ogni installazione. Coda email: 0; ultima esecuzione: Mai. Nessuna nuova accettazione integrale, nessuna modifica applicativa.
