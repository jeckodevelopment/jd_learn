# Verbale di collaudo Joomla 0.74.38-dev — 12 dicembre 2026

Istanza di prova Joomla 6.2.2, pacchetto della PR #1475. Dati sintetici; invio email disattivato.

## Banca domande: eliminazione non disponibile al revisore

**QA-QUIZ-07438-BANK-ACL — Superato (QUI-02).** Joomla 6.2.2, installazione pulita della candidata 0.74.38-dev. Il gruppo sintetico figlio di Manager conserva, dopo salvataggio, Access Administration Interface e Manage quizzes = Allowed, Delete = Denied. L’account appartiene soltanto a quel gruppo. L’amministratore crea e cestina una domanda autonoma in una categoria nativa; sulla riga cestinata Restore e Delete sono disponibili. Con l’account limitato, nella stessa banca e sulla stessa riga Restore resta abilitato e Delete non compare. A fine verifica il solo account sintetico è stato bloccato. Nessuna email inviata.

## Accettazione QUI-02 nel perimetro 1.0.0

**QA-QUIZ-07438-QUI02-FULL — Superato (QUI-02).** AC-131, amministrazione della banca domande in scope 1.0.0: i casi QA-QUIZ-07418-BANK, QA-QUIZ-07418-BANK-REVISIONS, QA-QUIZ-07418-BANK-TRASH documentano lista separata dal form, creazione, rifiuto della risposta non valida, duplicazione senza alterare l’originale, revisione, conservazione del tentativo storico, cestinazione/ripristino ed eliminazione di una copia autonoma con protezione della domanda in uso. QA-QUIZ-07438-BANK-ACL completa la prova con ruolo senza diritto di eliminazione e sostituisce il precedente blocco QA-QUIZ-07418-BANK-ACL, lasciandolo a storico. Nessuna estensione del perimetro ai processi di rivalutazione o ad altri scenari didattici.

## Catalogo percorsi: tre, due e una colonna

**QA-UI-07438-PATHWAY-GRID — Superato (UI-18).** Joomla 6.2.2, Cassiopeia, tre schede pubbliche senza immagini. A viewport 1363 px con moduli laterali, griglia 983 px e due colonne da 480 px; nella stessa vista standard senza sidebar, griglia 1200 px e tre colonne da 384 px, tutte sulla stessa riga. Nel wrapper Joomla di 420 px, griglia 373 px e una colonna: le tre schede hanno la stessa ascissa e non si sovrappongono. Titolo dal menu, categoria, segnaposto senza immagini rotte e CTA aprono il dettaglio. Nel dettaglio ospite è visibile il corso pubblico e non appare un’azione di iscrizione cumulativa. Ripristinati entrambi i moduli laterali.

## Accettazione UI-18 nel perimetro 1.0.0

**QA-UI-07438-UI18-FULL — Superato (UI-18).** AC-145: QA-UI-07438-PATHWAY-GRID completa il layout 3/2/1 di QA-UI-07418-PATHWAY-FALLBACK-GRID. QA-UI-07418-PATHWAY-EMPTY documenta la copertina locale, la sintesi, il conteggio dei corsi visibili, il titolo menu, lo stato vuoto ritirando l’unica scheda e il suo ripristino. QA-PATH-07418-GUEST verifica la riservatezza del titolo del corso nascosto. Il tipo Learning pathways non espone filtri configurabili, quindi il caso condizionale non si applica. Non si dichiara accettazione del salvataggio backend di un percorso senza corsi (EDGE-04).

## Assegnazione e rimozione dei tag nel corso

**QA-CORE-07438-COURSE-TAGS-EDITOR — Superato (CORE-09).** Il campo Tags della candidata mostra un tag pubblicato esistente. Assegnazione, rimozione e nuova associazione persistono dopo salvataggio e ricarica. Il test supera l’anomalia precedente del selettore mancante; non dimostra l’esposizione nel frontend.

## Corso assente dalla voce Tagged Items

**QA-CORE-07438-COURSE-TAGGED-ITEMS — Non superato (CORE-09).** Il corso è pubblicato, lingua All, pagina promozionale Public e fruizione Registered. Per l’ospite la voce nativa Tagged Items non lo mostra, sia senza filtro tipo sia con JD Learn course; riassociare il tag dopo pubblicazione non cambia l’esito. Controllo positivo: con lo stesso tag e livello Public un articolo pubblicato compare nella stessa voce senza filtro tipo. GitHub #1479. Non provato il filtro del catalogo JD Learn.

## Salvataggio da editor di un percorso senza corsi

**QA-PATH-07438-EDGE04-EMPTY-EDITOR — Non superato (EDGE-04).** Da editor Joomla, titolo valido e categoria pubblicata: salvare il percorso senza corsi fallisce sia in bozza sia pubblicato. Aggiungere un corso mantenendo invariati gli altri dati permette di salvare e ottenere un ID. Rimuovere la sola riga del corso dallo stesso percorso riproduce l’errore generico. GitHub #1480. La verifica del modello nella #1477 non attesta questo passaggio da UI.

## Anteprima editoriale del testo e del quiz senza progresso

**QA-ACL-07438-EDITORIAL-PREVIEW — Superato (ACL-DET-03).** L’anteprima editoriale mostra il proprio avviso. La lezione testuale è visibile e il registro iscritti resta vuoto. L’amministratore entra realmente solo dal frontend tramite Enroll and start: una sola iscrizione attiva, versione 1, con 0% di avanzamento. In anteprima di una bozza distinta, il quiz mostra solo un avviso di sola lettura, senza comandi di avvio o risposte. Tornando al registro, resta la stessa iscrizione v1 con 0% e medesima ultima attività; il registro attestati è vuoto. Nessuna notifica inviata. Restano prova con ruolo escluso e verifica diretta del registro tentativi/statistiche.

## Filtro tag del catalogo JD Learn

**QA-CORE-07438-JDLEARN-TAG-FILTER — Superato (CORE-09).** La voce di menu JD Learn course catalogue espone il tag. Scegliendo il tag e applicando il filtro, il corso pubblico compare. Riaprendo lo stesso URL dopo il logout, il filtro resta selezionato e il corso è ancora presente. Il difetto #1479 è circoscritto alla voce nativa Tagged Items per le configurazioni osservate.

## Scheduler: intervallo unico per la scadenza quiz

**QA-JOO-07438-SCHEDULER-QUIZ-INTERVAL — Superato (JOO-04).** Joomla 6.2.2, Scheduled Tasks: il nuovo task JD Learn: close expired quizzes mostra un solo Interval in Minutes e nessun duplicato in Advanced. Impostando 5 minuti e Disabled il task viene creato. Riaprendolo, intervallo 5 e Disabled sono mantenuti. Nessun task avviato o invio email eseguito. Conferma manuale del salvataggio corretto in #1475, non copre cron, ritardi o diagnostica di esecuzione.
