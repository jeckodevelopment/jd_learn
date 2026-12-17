# Collaudo Joomla 9K: fallback nativo, audit e storico dei corsi

17 dicembre 2026, 22:17–22:27 UTC. Istanza effimera Joomla 6.2.2 con Atum/Cassiopeia e soli dati sintetici. [Candidata 0.74.69-dev, PR #1878](https://github.com/jeckodevelopment/jd_learn/actions/runs/50090966816/artifacts/17134401775). Nove riscontri parziali; nessuna nuova accettazione, 120/234 invariate. Nessuna modifica alla produzione, al canale stabile o al core Joomla.

## Completamento testuale con POST server

Sul template indipendente temporaneo senza slot script Joomla Web Asset Manager, nessuno script applicativo o inline eseguibile era presente; rimaneva lo script del provider jinstant-bar.js. Il discente sintetico #257 su V6, iscrizione #7 a 0%, usa Invio sul normale pulsante HTML POST Mark lesson as completed. La stessa lezione si riapre completata al 33%, confermato dal registro indipendente. Ripristinata Cassiopeia, al ricaricamento rimane 33%. Non è una prova con JavaScript disattivato a livello browser, né copre i quiz.

## Traccia nativa della migrazione

In User Actions Log, Extension JD Learn, una riga visibile per la migrazione sintetica #3→#9: amministratore, versione di destinazione #8, un completamento e data/ora. Il riferimento rimanda alla motivazione nel job #1, senza riportarne il testo in lista. Nessun export o verifica esaustiva della ricerca.

## Inventario limitato dei controlli nel backend

Atum inglese, sola lettura: 143 occorrenze visibili input/select/textarea in 11 contesti (corso 15, accesso/pubblicazione 11, certificato 1, override mail 15, opzioni 21, docente 13, diagnostica 5, curriculum V7 2, lezione testuale 15, quiz 20, materiali 25). Nel filtro DOM ciascuna aveva label o nome ARIA; nessun riferimento aria-describedby già presente puntava a un elemento assente. Non dimostra che tutte le istruzioni siano associate (vedi #1921), né copre lettori di schermo, tutti i percorsi da tastiera, iframe o conformità WCAG. Editor chiusi con Cancel senza scritture.

## Annullamento sintetico e copy della scheda

Iscrizione sintetica #2 V2 allo 0%: l’anteprima Active→Cancelled indica che restano 0/2 nello storico e che l’azione non è reversibile, senza eliminazione. Dopo conferma esplicita, una sola transizione nello storico; edizione, progresso, inizio e ultima attività restano invariati. My courses mostra Enrollment cancelled, 0% e nessun Resume. La scheda pubblica non offre Resume né Enroll, ma mostra erroneamente copy di accesso autorizzato e iscrizione attiva (#1934). Outbox 0; nessun invio.

## Ereditarietà nativa dei permessi del corso

Con gruppo figlio sintetico senza utenti, Edit Own esplicito Allowed sul figlio ed ereditato sul padre risultano effettivamente Allowed sul figlio. Denied sul padre, dopo riapertura, lascia il selettore figlio Allowed ma imposta Not Allowed (Locked). Ripristinato Inherited sul padre, torna Allowed effettivo; ripristinato anche il figlio, entrambi Inherited / Not Allowed (Inherited). Edit Own e Edit State leggibili. Non prova scritture da parte di un utente con accesso ristretto né richieste dirette.

## Ripristino e riapertura separata del corso

Il corso sintetico B torna Published dopo Restore, ma didattica sospesa e ammissioni chiuse restano indipendenti. In My courses il discente #257 vede la sospensione senza Resume. L’operazione nativa Resume course, dopo anteprima con due iscritti e zero quiz attivi e conferma, ripristina Classroom available e Resume allo 0%. Open admissions ripristina separatamente il livello originario. Nessuna mail accodata.

## Fine pubblicazione e ripresa personale

Sul corso B impostata solo Publication ends nel passato, senza fine didattica. Dal catalogo con accesso la scheda scompare; in My courses rimane Resume allo 0% e il suo collegamento nativo apre la stessa lezione testuale V2. Rimosso il termine, B ricompare a catalogo. Iscrizione #5 V1 completata 100% con istante invariato, #8 V2 attiva 0%, nessuna nuova riga. Riscontro mirato #1805 senza azioni sulla issue: non prova ospiti o aggiramento di controlli.

## Controllo preliminare della consultazione in bozza

Nella sola bozza V7, Teaching rules passa da Learning with completion a Consultation only. La riapertura in una scheda indipendente mostra due blocchi espliciti: tutte le lezioni devono essere facoltative e i quiz non sono disponibili per la sola consultazione. My courses #257 conserva Classroom available, Resume e 33% su V6. Ripristinato Learning with completion, V7 resta Draft con quattro lezioni e indica «No basic structure blockers were detected.» Nessun tentativo di pubblicazione o prova positiva di una pubblicazione in consultazione.

## Attestato storico dopo il ripristino del corso

Dopo il ciclo Cestina → Ripristina → Pubblica del corso B e il ripristino di didattica, ammissioni e date, il titolare sintetico #254 vede un solo download in My certificates. Il PDF di 1589 byte ha SHA-256 848d94a902d29dda7cbab547ec911af397fcae8567786fb2c288a811f909f2e4 identico all’emissione iniziale e conserva nel testo estratto il titolo «QA 9K Certificato – Café e città». Nel backend V1 #5 resta Completed 100% con data originale invariata. Nessuna verifica su documenti di altri utenti.
