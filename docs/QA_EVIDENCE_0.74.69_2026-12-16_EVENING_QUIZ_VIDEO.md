# JD Learn 0.74.69-dev — quiz, tentativi e player esterno

16 dicembre 2026 · Joomla 6.2.2, Atum/Cassiopeia, istanza di prova effimera. Candidata di #1759, commit `ffbd1b7acdd56e63debcb0d90d67f76b5a6fbad3`. Ruoli e dati sintetici.

## Pool, correzione di configurazione e revisione congelata

- Caso: `QA-07469-EVENING-QUIZ-POOL-REVISIONS`; riferimenti: DAT-02, UI-17.
- Esito: superato per il caso osservato. Con due domande selezionate, un’estrazione di tre è rifiutata sul form e titolo/valori restano. Salvata estrazione di una; la banca ha poi una v2 della prima domanda, mentre il quiz mantiene esplicitamente le due v1 e il tentativo mostra la v1.

## Conferma esplicita, ritardo, feedback e conteggio

- Caso: `QA-07469-EVENING-QUIZ-COOLDOWN-RESULT`; riferimenti: UI-17, PRO-02.
- Esito: superato per il caso osservato. Quiz 100%, 2 tentativi, 60 secondi, attesa 60 secondi. Risposta errata salvata; annullare la conferma non la consegna. L’invio confermato produce 0/1, feedback nascosto, pulsante assente fino alla riapertura. Il secondo esito 1/1 mostra feedback e nessun nuovo tentativo; Alpha ha 20% su cinque attività, Beta 0% prima dell’esito.

## Revisione obsoleta respinta e risposta confermata conservata

- Caso: `QA-07469-EVENING-QUIZ-STALE-TAB`; riferimenti: SCR-07, STU-03, EDGE-08.
- Esito: superato per il caso osservato. Due schede dello stesso browser sul secondo tentativo. La prima salva la risposta corretta. La seconda, rimasta alla revisione precedente, riceve «The attempt changed in another tab. Reload before continuing» e non può consegnare. Alla ricarica della prima scheda la risposta corretta è ancora selezionata e produce 1/1. Nessuna prova di altro dispositivo, perdita di rete o video.

## Tentativo distinto scaduto senza risposte salvate

- Caso: `QA-07469-EVENING-QUIZ-DEADLINE-EMPTY`; riferimenti: STA-01, STA-03, UI-17.
- Esito: superato per il caso osservato. Beta parte da 0/2 e avvia un tentativo con una domanda, senza rispondere. Dopo la scadenza UTC verifica alla ricarica «Time expired», stato Expired, 0/1; 1/2 consumato e nessun nuovo tentativo immediato.

## Nessun collegamento per revisione e proroga dal programma pubblicato

- Caso: `QA-07469-EVENING-PUBLISHED-QUIZ-NAVIGATION`; riferimenti: DOC-02.
- Esito: non superato. Titolo quiz come testo semplice nella V2 pubblicata; anche la riga dell’iscritto in Course enrollments non propone azioni quiz. Conferma #1779 usando le viste ordinarie; non si afferma l’assenza del backend di gestione.

## Rilevamento YouTube e indisponibilità senza credito

- Caso: `QA-07469-EVENING-YOUTUBE-RETRY-NO-CREDIT`; riferimenti: PVD-02, PVD-05, PRO-05.
- Esito: bloccato per la riproduzione vera. Con SDK ufficiale e policy di prova Show player, demo ufficiale Google rileva 1344 s. In aula, dopo Play, resta 0:00, compare Retry video e progresso 0%; il ripristino di Blocked lascia zero iframe, 0%. SDK e plugin ripristinati disabilitati. Non attestata riproduzione, né attribuita l’indisponibilità al componente.

Video pubblico della [documentazione ufficiale YouTube IFrame](https://developers.google.com/youtube/iframe_api_reference). Nessuna nuova accettazione integrale; non inferiti altri browser, provider, SMTP, release o modifiche al core. Invio Joomla e task email disabilitati; nessun invio, notifiche operative JD Learn tutte No prima delle iscrizioni di questo verbale.
