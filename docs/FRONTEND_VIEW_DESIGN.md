# JD Learn — Specifiche delle viste native

Decisioni progettuali approvate il 6 dicembre 2026; 17 viste e layout alternativo teacher/courses. Questa è la baseline visuale testuale approvata, non uno screenshot runtime; dati/esempi dei mockup non costituiscono requisiti di nuove funzionalità. Vedi [design system](FRONTEND_DESIGN_SYSTEM.md), [accettazione](FRONTEND_VISUAL_ACCEPTANCE.md), [piano](FRONTEND_REDESIGN_PR_PLAN.md). Titoli menu Joomla dove previsti, nessuna duplicazione, testi localizzati. Ogni azione, metadato e stato condizionale richiede proiezione e autorizzazione server; non inventare valori.

## 01 — courses
Desktop: titolo menu → accordion ricerca/filtri/ordine (chiuso inizialmente, aperto se utile per filtri attivi) → griglia 3/2/1 → paginazione Joomla. Card: cover 16:9, categoria discreta, titolo, sintesi, docente con avatar, durata/lezioni se note, Scopri il corso; altezze allineate per riga, CTA allineate. Impostazioni menu esistenti, ricerca GET, nessun testo promozionale. Mancanza cover: fallback neutro; niente risultati: messaggio e reset filtri se disponibile. Preservare variante legacy elenco e opzioni già salvate.

## 02 — course
Titolo unico e docente/i; colonna principale circa 70% con cover integra, introduzione, descrizione, obiettivi/destinatari/prerequisiti se disponibili, programma a moduli accordion. Colonna laterale 30% sticky se possibile: stato, CTA Accedi/Iscriviti/Inizia/Riprendi/Rivedi o indisponibilità, durata, lezioni, moduli, livello, attestato e regola di completamento se previsti. Su mobile pannello statico dopo introduzione prima del programma. Biografia nella pagina docente, non duplicata. Programma pubblicabile senza contenuti, asset o quiz riservati; anteprime solo autorizzate.

## 03 — classroom
Ritorno contestuale al corso/formazione, titolo corso, docente, barra avanzamento corso compatta. Desktop contenuto dominante a sinistra e programma circa 30% a destra, sticky e richiudibile; su contenitore stretto/mobile chiuso inizialmente, richiamabile prima della lezione. Modulo corrente aperto, lezione corrente evidenziata, stati completata/in corso/da iniziare/non disponibile con testo/icona; solo link autorizzati. Titolo lezione, player responsive video/audio, testo leggibile, quiz con Apri quiz; descrizione/trascrizione se disponibili. Materiali lezione in righe, materiali corso in accordion. Precedente/successiva manuali secondo accesso, niente autoplay né completamento implicito. Barra didattica distinta dal playback; feedback salvataggio temporaneo dopo conferma server, errori persistenti e retry se supportato. Chiusura sidebar amplia contenuto; completamento con link formazione e attestato se disponibile. Nessun header proprietario.

## 04 — dashboard
Titolo menu. Quattro contatori utili (in corso, da iniziare, completati, attestati) cliccabili verso viste filtrate se supportato; desktop una riga, mobile 2×2. Ripresa: unico ultimo corso frequentato ancora accessibile, cover, docente, lezione, progresso e CTA diretta. Corsi da iniziare: anteprima compatta e link all'elenco; ultimi due attestati disponibili con link ai propri documenti e vista completa. Percorsi personali solo se proiezione disponibile. Storico/preferenze contestuali; navigazione personale facoltativa. Senza iscrizioni: messaggio e catalogo; senza attività: corsi da iniziare; solo completati: storico/attestati. Niente grafici, saluti o gamification.

## 05 — mycourses
Titolo menu, filtri visibili Tutti/Da iniziare/In corso/Completati, ordinamento attività recenti se disponibile, paginazione. Scheda orizzontale con miniatura, titolo, docente, stato, percentuale/lezioni o data, azione a destra; verticale su mobile. Inizia/Riprendi/Rivedi solo se accessibile; corso completato non accessibile conserva storico, dettagli solo autorizzati. Attestato contestuale solo se disponibile. Stato vuoto e collegamento pertinente. Non confondere stato didattico e accessibilità.

## 06 — mycertificates
Titolo menu; conteggio, ordinamento recente, griglia 3/2/1. Scheda con illustrazione SVG/CSS locale neutra (non PDF reale), titolo corso, data rilascio, codice, stato, download autenticato se pronto. Titolo link solo se consentito. Disponibile/in preparazione/indisponibile/revocato se effettivamente proiettati; nessuna azione amministrativa. Stato vuoto con collegamento ai miei corsi; paginazione se supportata. Niente social/Open Badge nel redesign.

## 07 — quiz
Quattro fasi: (a) titolo, ritorno lezione, istruzioni e condizioni reali (domande, tempo, soglia, tentativi), Inizia/Riprendi; (b) domande distanziate, righe risposte selezionabili con label, numerazione/stato risposte e navigazione secondo motore; timer server non dominante, avvisi testuali e cromatici; salvataggio in corso/confermato/errore, mai successo fittizio; (c) riepilogo risposte/non risposte, conferma consegna esplicita, ritorno se consentito; (d) punteggio ed esito effettivo o valutazione in attesa, ritorno lezione o nuovo tentativo autorizzato. Revisione corretta verde/errata rossa con testo e icone, spiegazioni e soluzioni solo quando autorizzate; storico compatto se disponibile. Nessuna nuova tipologia, nessun timer client autorevole, nessun reveal anticipato; preservare hook JS e scadenza. Mobile verticale, niente programma aula. Navigazione per singola domanda e selezione diretta sono target da riconciliare con motore, non presupposto.

## 08 — pathways
Titolo, ricerca/filtri configurabili ove supportati, griglia 3/2/1; cover dedicata 16:9, categoria, titolo, sintesi, numero corsi, durata solo affidabile; Scopri il percorso. Non ripetere docenti né introdurre iscrizione cumulativa. Placeholder locale e stato vuoto.

## 09 — pathway
Ritorno elenco, titolo, categoria, cover integra, presentazione e metadati. Nessun pannello iscrizione aggregata. Progresso personale solo autenticato e disponibile. Timeline verticale numerata con course row: miniatura, titolo, docente, durata/lezioni, stato e azione autorizzata; verticale su mobile. Numerazione editoriale non equivale a prerequisito. Nessuna inferenza locale delle percentuali o metadati riservati; passi non disponibili secondo proiezione. Nessun attestato aggregato introdotto.

## 10 — categories
Titolo, griglia 3/2/1 con card navigabili: immagine opzionale 16:9, titolo, sintesi, conteggi autorizzati, freccia. Senza immagine variante compatta con icona folder neutra, nessun grande placeholder; allineamento anche con card miste. Ordinamento e paginazione previsti; non contare contenuti non conoscibili.

## 11 — category
Titolo, ritorno gerarchico, cover integra se presente, descrizione HTML e conteggi disponibili. Sottocategorie compatte a griglia desktop e righe mobile; corsi con card catalogo, ricerca/filtri ove supportati. Sezioni sottocategorie/corsi indipendenti con parametri menu e paginazioni distinte. Nascondere sezioni mancanti e mantenere stato vuoto se entrambe assenti. Configurabilità immagine/descrizione da verificare prima di introdurre nuovi parametri. Icone tematiche solo se già supportate; altrimenti neutre. Non divulgare metadati riservati.

## 12 — teachers
Titolo menu, ricerca se supportata, griglia 3/2/1; schede centrate con foto circolare 112 px o iniziali, nome pubblico, estratto biografia, numero corsi autorizzati, Profilo docente outline. Ordinamento alfabetico per nome pubblico salvo impostazione editoriale; paginazione. Opzioni menu foto/sintesi/conteggi/ricerca da riconciliare. Niente titoli o specializzazioni inferiti, servizi avatar esterni o recapiti.

## 13 — teacher (incluso teacher/courses)
Ritorno elenco docenti, foto circa 160 px, nome, presentazione breve e conteggi se disponibili; biografia HTML in sezione dedicata; nessuna cover decorativa o dati account. Desktop foto e testo affiancati, mobile centrati e biografia allineata per lettura. Corsi del docente con card condivisa senza ripetere docente corrente; altri docenti pubblicabili se presenti. Link tutti i corsi se pertinente. Layout alternativo teacher/courses: intestazione compatta con avatar/nome/ritorno profilo, catalogo associato con opzioni e paginazione supportate. Docente pubblicato senza corsi consultabile se autorizzato.

## 14 — preferences
Titolo menu, colonna singola, Comunicazioni con switch accessibile o checkbox nativa e distinzione tra aggiornamenti facoltativi e comunicazioni operative. Salvataggio esplicito, conferma discreta ed errori contestuali. Nessuna duplicazione account Joomla o nuova preferenza arbitraria.

## 15 — lessonpreview
Ritorno corso, titolo corso contestuale, label neutra Anteprima della lezione, titolo lezione, docente e durata se disponibili. Riutilizzare contenuti aula video/audio/testo, player e consenso; solo materiali autorizzati pubblicamente. Nessun programma, tracciamento, completamento o navigazione privata. Card finale corso completo con CTA alla scheda. Nessun suggerimento di gratuità non supportato.

## 16 — teacheredit
Ritorno profilo, titolo, form Joomla essenziale; foto con anteprima circolare e modifica/rimozione solo se autorizzate; nome pubblico e biografia con editor configurato e sanitizzazione server. Campi obbligatori, errori contestuali, annulla e salva. Nessuna gestione corsi/account, accesso solo al profilo autorizzato.

## 17 — mailconsentrevoke
Pannello centrale circa 560 px, tre stati alternativi: conferma revoca esplicita e informazione sulle iscrizioni; revoca conclusa con ritorno al sito; link non valido con alternativa per gestire preferenze se disponibile. Icone e testi chiari, nessun ostacolo persuasivo, nessun dato personale esposto; meccanismo sicuro esistente, idempotenza, nessun nuovo login superfluo o modifica via GET.

## Limiti
Le specifiche grafiche approvate non attestano la disponibilità runtime di tutti i campi, filtri, stati e comportamenti. Prima dei lotti runtime verificare proiezioni, ACL, parametri e regole del motore; registrare lacune nella matrice canonica solo attraverso il processo di approvazione previsto. Le illustrazioni di esempio non sono asset di produzione.
