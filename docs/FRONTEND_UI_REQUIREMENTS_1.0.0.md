# Addendum requisiti UI-08–UI-27 — frontend nativo 1.0.0

Decisione del 6 dicembre 2026: il redesign approvato nella PR #1310 è requisito di rilascio 1.0.0, non semplice manutenzione di UI-01–07, che rimangono invariati. Ogni criterio è inizialmente non esaminato; occorre riconciliare il codice e completare le lacune, senza dedurre implementazione dalla progettazione o dalla CI. I nuovi requisiti sono esclusivamente grafici e di usabilità delle capacità approvate; UI-17 riguarda il flusso quiz esistente, non sblocca funzioni didattiche congelate. Le eventuali capacità non supportate devono essere riconciliate esplicitamente prima di sviluppo. Nessun test manuale dichiarato eseguito.

Riferimenti: [design system](FRONTEND_DESIGN_SYSTEM.md), [specifiche delle viste](FRONTEND_VIEW_DESIGN.md), [criteri visuali](FRONTEND_VISUAL_ACCEPTANCE.md), [piano PR](FRONTEND_REDESIGN_PR_PLAN.md).

## UI-08 — Design system condiviso

Visual-01 · AC-135.

- `visual_01`: Token grafici ereditabili e fallback Cassiopeia; varianti e contrasto.
- `visual_02`: Primitive riusabili per schede, pulsanti, avatar e segnaposto locali.
- `visual_03`: Stati testuali e iconografici, progress nativo, form e accordion accessibili.
- `visual_04`: Stili confinati, modalità essenziale e override preservati.
- `visual_05`: Regressioni strutturali e browser per primitive e cascata.

## UI-09 — Catalogo dei corsi

Visual-02 · AC-136.

- `visual_01`: Titolo da menu, ricerca e filtri in accordion con parametri e paginazione Joomla.
- `visual_02`: Griglia 3/2/1 in funzione del contenitore e variante elenco preservata.
- `visual_03`: Schede con cover 16:9 o fallback, categoria, titolo, sintesi, docente e metadati disponibili.
- `visual_04`: CTA allineate e stati vuoti/filtri attivi; routing e ACL preservati.

## UI-10 — Scheda del corso

Visual-02 · AC-137.

- `visual_01`: Intestazione unica, docente e copertina intera, descrizione e metadati disponibili.
- `visual_02`: Layout circa 70/30 con pannello sticky ove possibile e riordino mobile.
- `visual_03`: CTA coerenti con accesso/iscrizione/progresso effettivi.
- `visual_04`: Programma accordion e anteprime autorizzate senza fuga di contenuti.

## UI-11 — Aula didattica

Visual-03 · AC-138.

- `visual_01`: Intestazione compatta e progresso didattico distinto dal playback.
- `visual_02`: Contenuto sinistro e programma destro sticky richiudibile, mobile inizialmente chiuso.
- `visual_03`: Modulo corrente aperto, stati e navigazione manuale autorizzata.
- `visual_04`: Contenuto multimediale/testuale/quiz e materiali con accessi esistenti.
- `visual_05`: Feedback salvataggio reale, errori persistenti e hook preservati.

## UI-12 — Anteprima della lezione

Visual-03 · AC-139.

- `visual_01`: Intestazione contestuale, docente, durata e label neutra.
- `visual_02`: Riuso delle primitive aula per contenuti autorizzati e consenso provider.
- `visual_03`: Nessun tracciamento, completamento o materiale riservato; CTA alla scheda.

## UI-13 — Dashboard della formazione

Visual-04 · AC-140.

- `visual_01`: Titolo menu, quattro contatori e destinazioni autorizzate con dati reali.
- `visual_02`: Ripresa dell'ultimo corso accessibile con docente, lezione e progresso.
- `visual_03`: Anteprima corsi da iniziare e ultimi attestati disponibili; percorsi se proiettati.
- `visual_04`: Stati vuoti condizionali e layout adattivo senza statistiche inventate.

## UI-14 — I miei corsi

Visual-04 · AC-141.

- `visual_01`: Filtri per stato, ordinamento attività e paginazione secondo proiezioni.
- `visual_02`: Righe adattive con cover, docente, stato e progresso.
- `visual_03`: Azioni autorizzate, storico anche senza accesso, attestati disponibili e stati vuoti.

## UI-15 — I miei attestati

Visual-04 · AC-142.

- `visual_01`: Griglia adattiva con grafica vettoriale locale neutra, titolo, data e codice.
- `visual_02`: Stati effettivi di emissione/disponibilità, ordinamento e paginazione supportati.
- `visual_03`: Download proprio protetto, stato vuoto e assenza di azioni amministrative.

## UI-16 — Preferenze personali

Visual-04 · AC-143.

- `visual_01`: Titolo menu e form a colonna singola con controlli accessibili.
- `visual_02`: Consensi facoltativi distinti dai messaggi operativi; salvataggio esplicito.
- `visual_03`: Feedback ed errori contestuali senza duplicare account o introdurre preferenze.

## UI-17 — Interfaccia quiz

Visual-05 · AC-144.

- `visual_01`: Presentazione di condizioni reali e avvio/ripresa consentiti.
- `visual_02`: Risposte leggibili e selezionabili, navigazione secondo motore esistente, timer server.
- `visual_03`: Consegna esplicita, feedback di salvataggio ed errori; preservare scadenze.
- `visual_04`: Esito reale, revisione autorizzata con colore/testo/icona, storico se supportato; nessun nuovo tipo o grading.

## UI-18 — Catalogo percorsi

Visual-06 · AC-145.

- `visual_01`: Titolo, filtri configurabili ove supportati e griglia 3/2/1.
- `visual_02`: Cover dedicata o fallback, categoria, sintesi e metadati affidabili.
- `visual_03`: CTA contestuale, stati vuoti e nessuna iscrizione cumulativa nuova.

## UI-19 — Scheda percorso

Visual-06 · AC-146.

- `visual_01`: Intestazione, cover integra e descrizione.
- `visual_02`: Timeline verticale ordinata con schede e azioni autorizzate.
- `visual_03`: Progresso personale server solo autenticato, nessuna inferenza o prerequisito artificiale.

## UI-20 — Elenco categorie

Visual-06 · AC-147.

- `visual_01`: Griglia adattiva, titoli e sintesi con immagini facoltative.
- `visual_02`: Variante compatta senza immagine, allineamento delle schede miste.
- `visual_03`: Navigazione gerarchica e conteggi esclusivamente autorizzati.

## UI-21 — Singola categoria

Visual-06 · AC-148.

- `visual_01`: Intestazione, cover integra e descrizione condizionale.
- `visual_02`: Sottocategorie compatte e catalogo con card condivise.
- `visual_03`: Parametri e paginazioni supportati, sezioni indipendenti e stati vuoti; ACL preservate.

## UI-22 — Elenco docenti

Visual-07 · AC-149.

- `visual_01`: Griglia adattiva con avatar circolare o iniziali locali e nome pubblico.
- `visual_02`: Sintesi e conteggi autorizzati, ordinamento/ricerca/paginazione supportati.
- `visual_03`: CTA profilo e opzioni menu disponibili; nessuna esposizione di account.

## UI-23 — Profilo docente e layout corsi

Visual-07 · AC-150.

- `visual_01`: Profilo con avatar, nome, biografia e metadati autorizzati, mobile verticale.
- `visual_02`: Card corsi condivise senza ripetere docente corrente; co-docenti pubblicabili.
- `visual_03`: Layout alternativo teacher/courses con intestazione compatta, ricerca e paginazione supportate.

## UI-24 — Modifica profilo docente

Visual-07 · AC-151.

- `visual_01`: Form Joomla per nome pubblico/biografia e foto se autorizzata.
- `visual_02`: Anteprima, valida/salva/annulla e feedback contestuali.
- `visual_03`: Accesso limitato al profilo autorizzato; sanitizzazione e nessuna gestione account/corsi.

## UI-25 — Revoca consenso email

Visual-08 · AC-152.

- `visual_01`: Pannello compatto con conferma, successo e link non valido.
- `visual_02`: Flusso sicuro esistente, idempotenza e nessuna mutazione GET.
- `visual_03`: Testi chiari, alternativa utile e nessuna esposizione di dati o ostacoli.

## UI-26 — Coerenza grafica trasversale

Visual-08 · AC-153.

- `visual_01`: Riuso effettivo delle primitive in tutte le viste distribuite e layout alternativo.
- `visual_02`: Titoli, testi localizzati, azioni, stati, spazi e gerarchie coerenti.
- `visual_03`: Nessun elemento proprietario globale o asset decorativo remoto; contratti DOM/JS/ACL preservati.

## UI-27 — Responsive, accessibilità e regressioni

Visual-09 · AC-154.

- `visual_01`: Layout adattivi al contenitore e viewport stretti senza overflow; contenuti lunghi e stati minimi.
- `visual_02`: Focus, tastiera, semantica, contrasto e stati non affidati al solo colore.
- `visual_03`: Compatibilità Cassiopeia, template indipendente, override e stile essenziale.
- `visual_04`: Gate automatici di regressione UI e fixture per 17 viste e layout alternativo; manuale distinto.
