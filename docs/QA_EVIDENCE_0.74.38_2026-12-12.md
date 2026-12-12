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

## Ripristino corso con versioni, iscrizione e percorsi

**QA-EDGE-07438-COURSE-RESTORE — Superato (EDGE-09).** Joomla 6.2.2. Pubblicato il programma V2 con conferma esplicita: l’iscrizione preesistente resta sulla V1. Il corso viene cestinato; l’anteprima di cancellazione permanente censisce due versioni, una iscrizione e tre riferimenti da percorsi, e non permette la cancellazione. Restore è tradotto e riporta il corso a Unpublished, con V2 ancora nello storico e l’iscrizione V1 conservata con lo stesso stato e percentuale. Approve and publish ripubblica esplicitamente la stessa V2 e il corso riappare nel catalogo; non viene creata una V3. Dopo la ripubblicazione, ammissioni ed erogazione risultano ancora chiuse: le due anteprime mostrano un’iscrizione da preservare; Resume learning delivery presenta una motivazione obbligatoria e una conferma distinta, non applicata in questo passaggio.

## Accettazione EDGE-09 nel perimetro 1.0.0

**QA-EDGE-07438-EDGE09-FULL — Superato (EDGE-09).** AC-82: QA-EDGE-07418-COURSE-OPERATIONS distingue chiusura ammissioni, che mantiene l’aula agli iscritti e respinge nuove iscrizioni, e sospensione dell’erogazione, che blocca l’aula. QA-EDGE-07418-OPEN-QUIZ-PAUSE verifica il quiz in corso, conservando risposta, tentativo e storico. QA-STA-07418-PROMOTION-END-EXISTING-LEARNER mostra che il semplice ritiro della pagina promozionale non ha lo stesso effetto. QA-LCM-07418-COURSE-TRASH e QA-EDGE-07438-COURSE-RESTORE documentano tutela delle dipendenze, ripristino non pubblicato e conservazione delle versioni e dello storico, anche dopo la nuova pubblicazione. Integrazioni terze e dipendenze non dichiarate restano fuori dal solo perimetro di AC-82.

## Ripristino editoriale conservativo dalla finestra Versions

**QA-CORE-07438-HISTORY-RESTORE — Superato (AUT-04).** Dopo la ripubblicazione V2, si modifica il titolo promozionale e si salva. In Versions si seleziona la sola revisione precedente e si usa Restore. Nessuna pagina 500: titolo originario ripristinato nell’editor e nel catalogo ospite, V2 ancora pubblicata e quiz ancora presente, iscrizione V1 con stesso stato e percentuale. Verifica anche CORE-16. Non provati ripristino di struttura diversa, attestati preesistenti o concorrenza fra operatori.

## Anteprima editoriale negata al revisore

**QA-ACL-07438-EDITORIAL-PREVIEW-DENIED — Superato (ACL-DET-03).** Il revisore sintetico conserva accesso amministrativo al componente e alla banca domande. Su quel solo gruppo Edit e Edit Own sono Denied; l’URL originale dell’anteprima del corso restituisce 403 e non mostra il contenuto. L’account viene nuovamente bloccato dopo il controllo. Persistono i limiti QA-ACL-07438-EDITORIAL-PREVIEW sul riscontro diretto di tentativi e statistiche.

## Tentativo assente in anteprima e presente in aula

**QA-ACL-07438-PREVIEW-ATTEMPT-CONTROL — Superato (ACL-DET-03).** Joomla 6.2.2, corso sintetico. Un nuovo utente solo Registered si iscrive dal frontend e riceve V2; l’iscrizione preesistente resta V1. Dopo l’anteprima amministrativa del quiz, il registro Quiz attempt review è vuoto per il discente e il frontend mostra Attempts 0/3. Dopo l’avvio reale dall’aula, il registro mostra esattamente #1 Open e il contatore 1/3. Ripetendo l’anteprima, restano lo stesso unico tentativo e progresso 0%; non risultano attestati o nuove iscrizioni. Controllo sintetico terminato con logout e blocco dei due account QA. Coda email senza messaggi.

## Accettazione ACL-DET-03 nel perimetro 1.0.0

**QA-ACL-07438-DET03-FULL — Superato (ACL-DET-03).** AC-01/49, limitatamente all’anteprima editoriale: QA-ACL-07438-EDITORIAL-PREVIEW verifica l’avviso, il testo in sola lettura, l’assenza di iscrizione automatica, i risultati invariati e il registro attestati vuoto. L’amministratore entra realmente come gli altri passando da Enroll and start. QA-ACL-07438-EDITORIAL-PREVIEW-DENIED verifica il 403 con revisore autenticato escluso. QA-ACL-07438-PREVIEW-ATTEMPT-CONTROL verifica il contatore e il registro tentativi con controllo positivo dall’aula. Nessun effetto didattico o statistico attribuito alla preview; non estende l’accettazione ad altri requisiti di AC-49.

## Smart Search distingue corso interamente pubblico e sola promozione pubblica

**QA-CORE-07438-FINDER-ACCESS-LEVELS — Superato (CORE-14).** Joomla 6.2.2: il plugin Finder è attivo. Con pagina promozionale Public e fruizione Public, il corso appare nell’indice anche con data di pubblicazione automatica già raggiunta; ripristinando fruizione Registered il corso sparisce immediatamente e l’articolo pubblico di controllo resta. Il catalogo JD Learn conserva la scheda promozionale pubblica. Coerente con il filtro intenzionale del plugin Finder per corsi interamente pubblici; non prova due lingue o rimozione permanente e non decide la policy di Tagged Items (#1479).

## Cancellazione della sola bozza senza dipendenze

**QA-LCM-07438-COURSE-PURGE-EMPTY — Superato (LCM-02).** Su Joomla 6.2.2, nuova bozza sintetica senza programma, iscrizioni o associazioni. Dopo il cestino il riepilogo di eliminazione mostra zero versioni, edizioni, iscrizioni, docenti, percorsi, operazioni, notifiche, campagne e associazioni. La conferma esplicita elimina la sola bozza: non è più nel cestino. Il corso di controllo con storico non è stato eliminato.

## Cestinazione e ripristino massivi, con controllo ACL

**QA-LCM-07438-COURSE-MIXED-ACL — Superato (LCM-02).** L’amministratore seleziona due soli corsi sintetici, uno pubblicato con iscrizioni sulle versioni V1 e V2, uno in bozza. Trash li porta entrambi nel cestino; Restore in blocco li rende entrambi Unpublished. Dopo la ripubblicazione esplicita della stessa V2 e riapertura di ammissioni ed erogazione, entrambe le iscrizioni conservano ID, versione e avanzamento. Il revisore può consultare e selezionare le righe, ma senza Edit State e Delete non dispone di Trash/Archive né di Restore; il riepilogo di eliminazione non è offerto e il relativo URL amministrativo risponde JERROR_ALERTNOAUTHOR. Regole originarie ripristinate e account bloccato. Nessuna notifica in coda.

## Accettazione LCM-02 nel perimetro 1.0.0

**QA-LCM-07438-LCM02-FULL — Superato (LCM-02).** QA-LCM-07418-COURSE-TRASH e QA-EDGE-07438-COURSE-RESTORE attestano toolbar e filtri, blocco con dipendenze, tutela di storico e progresso, ripristino senza riapertura automatica. QA-LCM-07438-COURSE-PURGE-EMPTY dimostra il controllo positivo di eliminazione della sola bozza priva di legami. QA-LCM-07438-COURSE-MIXED-ACL chiude transizione massiva di due stati iniziali e separazione delle azioni consentite per i due ruoli. Non estende l’accettazione al lifecycle di altri tipi di entità.

## Ricerca Finder IT/EN e ritiro dall’indice

**QA-CORE-07438-FINDER-LANG-RETIRE — Superato (CORE-14).** Joomla 6.2.2, Finder e filtro multilingue nativo attivi, voci di ricerca e lingue contenuto en-GB e it-IT distinte. Da ospite, la ricerca in inglese restituisce il solo corso inglese e non trova quello italiano; in italiano accade il contrario. Cambiando in inglese la lingua del corso italiano pubblicato, il risultato scompare immediatamente in italiano e compare in inglese senza reindicizzazione. Ripristinando it-IT torna nella ricerca italiana; il cestino lo toglie subito sia dal frontend italiano, sia dall’elenco Indexed Content, mentre il corso inglese resta nell’indice. Ripristinati lingua e accesso del corso di controllo e stato del plugin multilingue. Non è stato eseguito il purge del corso pubblicato.

## Accettazione CORE-14 nel perimetro 1.0.0

**QA-CORE-07438-CORE14-FULL — Superato (CORE-14).** AC-41 e AC-69: QA-CORE-07418-FINDER-ACCESS dimostra comparsa del corso pubblico, rimozione con fruizione riservata o categoria non pubblicata e ricostruzione dell’indice. QA-CORE-07438-FINDER-ACCESS-LEVELS ripete la separazione su 0.74.38-dev con data iniziale automatica; l’articolo pubblico di controllo resta. QA-CORE-07438-FINDER-LANG-RETIRE completa cambi di lingua, separazione reale IT/EN e ritiro dall’indice via cestino. Il caso AC-69 richiede ritiro dall’indice, non eliminazione fisica di un corso pubblicato con storico. Non estende l’accettazione a Tagged Items o ad altri requisiti di AC-41.

## Registro iscritti: delega e azioni singole

**QA-SCR-07438-ROSTER-DELEGATION — Superato (SCR-14, REP-02).** Joomla 6.2.2, revisore sintetico con Manage enrolments solo sul corso A. A apre il registro con le righe V1 e V2, percentuali e date; il corso B (registro aperto dall’amministratore) risponde 403 allo stesso revisore. Ammissione singola con anteprima, motivo e conferma crea una sola riga V2 Not started 0% con date di attività assenti; l’account era e resta solo Registered. Sospensione e riattivazione della singola iscrizione di controllo sono registrate con motivazione e autore; l’altra riga non cambia. Delega ripristinata, account sintetici bloccati, coda email vuota. Nessuna accettazione integrale dei report o della paginazione.

## Link di paginazione del registro iscritti

**QA-SCR-07438-ROSTER-PAGINATION — Non superato (SCR-14).** Con tre iscrizioni sintetiche e limite Joomla impostato a una riga, clic su Go to page 2 lascia selezionata Page 1 e mostra la stessa riga. L’URL termina con #. Il controllo positivo con offset pagina 2 restituisce la seconda riga e marca Page 2; un nuovo filtro per discente restituisce la sola riga attesa. Tracciato in #1484; SCR-14 rimane parziale.

## Directory categorie: conteggio e segnaposto senza copertina

**QA-UI-07438-CATEGORY-COUNT-FALLBACK — Superato (UI-20).** Joomla 6.2.2, ospite. In Course categories il conteggio della categoria pubblica passa da uno a zero quando la pagina promozionale dell’unico corso viene limitata a Registered; ripristinando Public torna a uno. La categoria non scompare. Una categoria sintetica salvata dopo aver inserito un percorso immagine locale inesistente mostra il segnaposto compatto e nessun elemento immagine. Non attesta un percorso valido cancellato dopo il salvataggio, secondo template indipendente o altri viewport.

## Directory categorie su Cassiopeia e template indipendente

**QA-UI-07438-CATEGORY-DIRECTORY-TEMPLATES — Superato (UI-20).** Joomla 6.2.2, ospite. Il template QA è indipendente da Cassiopeia e non sovrascrive i layout JD Learn. A 1363 px Cassiopeia ospita due colonne da 481 px nel contenitore 986 px; nel template indipendente il contenitore da 1184 px usa la griglia larga, e le due schede miste (copertina PNG 640 px con alt, omessa con segnaposto) hanno stessa posizione verticale e altezza. Alla viewport di 420 px via wrapper nativo, le schede occupano una colonna da 388 px e non si sovrappongono. Titolo, sintesi, link alla categoria e conteggi vengono resi anche in italiano. Nota di testo non funzionale: «1 corsi visibili», issue #1486.

## Accettazione UI-20 nel perimetro 1.0.0

**QA-UI-07438-UI20-FULL — Superato (UI-20).** AC-147: QA-UI-07418-CATEGORY-DIRECTORY verifica la navigazione gerarchica e l’esclusione di una sottocategoria riservata per l’ospite. QA-UI-07438-CATEGORY-COUNT-FALLBACK prova il conteggio che cambia con l’accesso promozionale e il segnaposto. QA-UI-07438-CATEGORY-DIRECTORY-TEMPLATES completa template indipendente, viewport, copertina, sintesi e allineamento. La grammatica del singolare è tracciata separatamente senza difetto del valore o dei permessi.

## Dettaglio categoria con seconda pagina reale

**QA-UI-07438-CATEGORY-DETAIL-PAGES — Superato (UI-21).** Joomla 6.2.2, template indipendente, ospite. Voce Category detail con sei corsi per pagina: sette risultati, prima pagina con sei schede, pagina 2 raggiunta dal pulsante Joomla con start=6 e il settimo corso distinto. La sottocategoria pubblica rimane in entrambe le pagine e la sottocategoria Registered non è mostrata. La sottocategoria pubblica vuota presenta il messaggio previsto. Intestazione, descrizione e cover PNG con alt sono visibili; a 420 px nel wrapper l’immagine risulta caricata, i due blocchi e sei schede sono presenti, senza overflow orizzontale (larghezza documento 405 px).

## Accettazione UI-21 nel perimetro 1.0.0

**QA-UI-07438-UI21-FULL — Superato (UI-21).** AC-148: QA-UI-07418-CATEGORY-SECTIONS verifica Cassiopeia, i due comandi menu indipendenti, lo stato vuoto e ACL; QA-UI-07418-CATEGORY-COVER-STYLE verifica immagine locale integra con testo alternativo e resa nella gerarchia di stile. QA-UI-07438-CATEGORY-DETAIL-PAGES aggiunge il template realmente indipendente, viewport stretto e navigazione reale su due pagine da sei corsi con separazione stabile delle sottocategorie. Non implica accettazione delle altre viste di catalogo o della paginazione del registro iscritti.

## Catalogo: filtri combinati, metadati e riservatezza

**QA-CAT-07438-CATALOG-MULTIFILTER — Superato (CAT-01, UI-09).** Joomla 6.2.2, ospite. Una voce dedicata con limite sei usa titolo da menu, accordion chiuso a riposo e tre colonne a desktop nel template indipendente. La seconda pagina mostra il settimo corso con copertina, alt, categoria, sintesi, link al docente, durata stimata e difficoltà. I filtri combinati categoria, tag, difficoltà, durata, docente, percorso e modalità elenco trovano solo il corso corretto e azzerano la pagina. Con promozione Registered la scheda scompare dalla stessa combinazione; tornando Public riappare. La perdita del contesto menu è un risultato separato.

## Catalogo: perdita della voce di menu dopo Apply

**QA-UI-07438-CATALOG-FILTER-MENU — Non superato (UI-09).** Con due voci catalogo (una standard e una con titolo, template indipendente e limite dedicati), la paginazione resta sulla seconda voce. Aprendo l’accordion e applicando più filtri e la vista elenco, le righe filtrate sono corrette ma si torna all’URL della prima voce, al suo titolo e al suo template. Il limite effettivo non è isolabile con un solo risultato. Tracciato in #1487; UI-09 resta parziale.

## Directory docenti: lingue, paginazione e account non esposto

**QA-UI-07438-TEACHERS-LANG-PAGES — Superato (UI-22).** Joomla 6.2.2, ospite. Il template QA indipendente mostra su desktop una griglia con due profili, uno con iniziali e l’altro con immagine locale e alt. Nel wrapper di 420 px sono impilati su una sola colonna da 373 px. Con limite Joomla di un profilo, il link della seconda pagina mostra il docente inglese successivo, non il primo. Con filtro lingua nativo en-GB e it-IT, il profilo All compare in entrambe, mentre i profili monolingui compaiono solo nella rispettiva lingua. Collegando un account sintetico al profilo inglese, nome e biografia del docente sono visibili, ma nome e username dell’account non compaiono in elenco o profilo. Ripristinati plugin lingua, wrapper e collegamento account.

## Accettazione UI-22 nel perimetro 1.0.0

**QA-UI-07438-UI22-FULL — Superato (UI-22).** AC-149: QA-UI-07418-TEACHERS-DIRECTORY copre Cassiopeia, ordinamento, ricerca, sintesi, avatar o iniziali, conteggio autorizzato, CTA, controlli menu, profili pubblicati e invisibilità degli altri. QA-UI-07438-TEACHERS-LANG-PAGES completa tema indipendente, viewport, paginazione reale, filtro IT/EN e non esposizione dell’account collegato. Non è accettazione integrale del dettaglio docente UI-23.

## Profilo docente: campi autorizzati e seconda pagina

**QA-UI-07438-TEACHER-PROFILE-FIELDS-PAGES — Superato (UI-23).** Joomla 6.2.2, template indipendente. Il profilo presenta avatar, nome, biografia e due corsi pubblici. A 420 px via wrapper nativo, l’avatar è caricato, i due corsi sono presenti e non c’è overflow orizzontale (documento 405 px). Due campi Joomla valorizzati sullo stesso profilo: da ospite il pubblico compare e il Registered non compare; accedendo come discente sintetico Registered compaiono entrambi. Nel layout Corsi del docente, con limite un corso, pagina due mostra l’altro corso mantenendo l’intestazione compatta; ricerca senza corrispondenze dà lo stato vuoto. Il discente è stato bloccato dopo il controllo e il wrapper ripristinato.

## Accettazione UI-23 nel perimetro 1.0.0

**QA-UI-07438-UI23-FULL — Superato (UI-23).** AC-150: QA-UI-07418-TEACHER-COURSES attesta Cassiopeia, avatar e biografia, corso e co-docente pubblico senza ripetere il docente corrente, occultamento della scheda Registered e layout alternativo con ricerca. QA-UI-07438-TEACHER-PROFILE-FIELDS-PAGES completa tema realmente indipendente, viewport 420 px, campi nativi con ACL differenziate e paginazione su due pagine. Questa accettazione riguarda il profilo pubblico e Corsi del docente, non l’editor docente.

## Modifica del profilo docente: titolare, validazione e annullamento

**QA-UI-07438-TEACHER-SELF-EDIT — Parziale (UI-24).** AC-151. Su Joomla 6.2.2, template indipendente, il revisore sintetico collegato al docente e autorizzato a Edit Own vede Edit profile solo sulla propria scheda (seconda scheda pubblica senza comando). Il form espone titolo, biografia, immagine locale e anteprima del ritratto con testo alternativo, senza operazioni account o corsi. Titolo vuoto bloccato dalla validazione e annullamento senza modifiche persistite. La biografia salvata riappare su scheda e form. Non risultano corretti alcuni testi: etichette con chiave di lingua, conferma Course saved. e biografia con corsivo nonostante la dicitura plain text (issue #1489). Prova incompleta: mancano modifica effettiva della foto, esito con Cassiopeia e viewport stretto e verifica successiva alla correzione. Biografia, permessi, collegamento e blocco account ripristinati; nessuna mail inviata.

## Accettazione UI-10: scheda del corso e anteprima

**QA-UI-07438-UI10-FULL — Superato (UI-10).** AC-137, Joomla 6.2.2. visual_01: una sola intestazione corso, docente pubblico con link, copertina locale 640 × 360 contenuta senza ritaglio, presentazione e descrizione, categoria, livello e durata 45 minuti. visual_02: template indipendente 792/360 px e Cassiopeia 654/297 px, pannello sticky a desktop; wrapper Joomla a 420 px, documento 405 px, copertina e descrizione prima del pannello azioni nella colonna da 373 px. visual_03: ospite Sign in to start; Registered senza iscrizione Enroll and start; discente iscritto Start apre la lezione, dopo il completamento della prima lezione la scheda offre Resume. Sulla copia a nuove ammissioni temporaneamente chiuse, l’avviso sostituisce Enroll and start: il precedente caso QA-EDGE-07418-CLOSED-ADMISSION-CTA non si riproduce. Riaprendo, l’azione ritorna senza creare iscrizioni. visual_04: l’accordion si chiude con Invio e si riapre con Spazio; nella copia con anteprima abilitata soltanto la lezione di testo espone Open preview, il corpo non appare nella scheda e il quiz è solo un titolo non interattivo. L’anteprima mostra il testo, l’avviso di sola lettura e il ritorno alla scheda, senza azioni di avanzamento. Vedere anche QA-PREVIEW-07418-UI12-FULL per la separazione degli allegati. Account e menu ripristinati. Accettazione visuale della scheda, non di tutti i flussi di iscrizione, degli stati didattici o del catalogo.

## I miei corsi: filtri, stato vuoto e ripresa

**QA-UI-07438-MYCOURSES-FILTER-RESUME — Parziale (UI-14).** AC-141, Joomla 6.2.2, template indipendente. La voce sintetica fornisce il titolo, i filtri per stato, lo stato aula disponibile e il progresso accessibile del 50%. Completed mostra uno stato vuoto e il collegamento al catalogo, In progress ripristina la riga e Resume apre l’aula conservando il 50%. Un ospite che apre la voce pubblica non vede dati della lista e riceve 401. Nella singola iscrizione di prova non erano visibili copertina e docente; il controllo va ripetuto con iscrizioni a corsi che li hanno nella versione di consegna. Restano paginazione oltre una pagina, ordinamento tra più corsi, verifica responsive e storico/attestati. Il discente ha fatto logout ed è stato bloccato; coda email senza messaggi.

## Diagnostica Scheduler: stato e duplicati reali

**QA-JOO-07438-SCHEDULER-HEALTH-BASELINE — Superato nel perimetro osservato (JOO-04).** Joomla 6.2.2. Diagnostica mostra Disabled per la coda mail e la scadenza quiz, Not configured per pulizia allegati e recupero attestati, Never come ultima esecuzione e prossima esecuzione coerente con Scheduler. Un secondo task quiz disabilitato attiva Duplicate tasks: investigate. Nessuna attività eseguita, nessuna email in coda.

## Diagnostica Scheduler: falso duplicato nel cestino

**QA-JOO-07438-SCHEDULER-HEALTH-TRASH — Fallito nel perimetro osservato (JOO-04).** Il duplicato sintetico cestinato non è nella lista ordinaria di Scheduler, ma è presente con filtro Trashed. La diagnostica continua a contarlo dopo nuova apertura. Eliminato definitivamente solo il duplicato, l’originale torna Disabled. Issue #1491. Cron, Lazy Scheduler ed esiti di esecuzione non sono stati collaudati; JOO-04 resta parziale.

## Editor Joomla e preparazione di biografia, campo Editor e anteprima

**QA-CORE-07438-JOOMLA-EDITOR-AND-CONTENT — Superato nel perimetro osservato (CORE-11).** AC-66, Joomla 6.2.2. Cambiando Editor Joomla del solo account di prova a Editor - None, la descrizione completa del corso usa textarea senza iframe; ripristinando il valore predefinito torna TinyMCE. In un profilo sintetico, Load Modules rende il modulo nativo senza posizione globale dalla biografia. Un testo con strong e un elemento personalizzato innocuo conserva testo e formattazione ammessa, non l’elemento fuori lista. Un campo Joomla Editor con Safe HTML rende il modulo sul profilo Public; passando il campo a Registered il contenuto scompare per l’ospite. Il campo è stato poi disattivato e la biografia ripristinata. Nella copia sintetica pubblicata V3, la sola anteprima autorizzata rende il corpo e il modulo Joomla. Restano campi Editor di corso e lezione, trascrizioni e perimetro di ruoli/plugin da coprire. Integra QA-CORE-07418-CONTENT-PREPARE; CORE-11 resta parziale.

## Guida contestuale inglese e italiana su cinque viste

**QA-DOC-07438-BILINGUAL-CONTEXT-HELP — Superato nel perimetro osservato (DOC-05).** Installazione Joomla 6.2.2, candidata 0.74.38-dev. Il comando nativo di editor corso, diagnostica, coda email, disponibilità corso e registro iscritti espone una guida locale pertinente; in inglese e in italiano si aprono i cinque file distinti e tutti i collegamenti raggiungono il capitolo corretto del manuale locale. Nel registro iscritti, Invio sul pulsante Help apre realmente la finestra della guida prevista. Lingua dell’account ripristinata. Restano tutte le altre viste, altri ruoli, tastiera estesa e percorso di upgrade.

## I miei corsi: template e viewport 420 pixel

**QA-UI-07438-MYCOURSES-TEMPLATES-MOBILE — Superato nel perimetro osservato (UI-14).** AC-141. Sulla stessa iscrizione in progresso al 50%, Cassiopeia mantiene barra e Resume. Nel template indipendente, wrapper Joomla a 420 px con documento 405 px, la scheda misura 373 px e la copertina mancante ha un fallback locale. Nessun overflow orizzontale. Titolo e stato restano disponibili. Voce, wrapper e blocco dell’account ripristinati.

## Registro azioni e audit disponibilità separati

**QA-CORE-07438-WORKFLOW-LOG-AND-AVAILABILITY — Superato nel perimetro osservato (CORE-17).** AC-24/72, Joomla 6.2.2. User Actions Log filtrato per JD Learn mostra una riga per ciascuna pubblicazione V2 e V3 della copia sintetica, con corso, versione, workflow, operatore e data; il messaggio non include testo della lezione o dati del discente. Chiusura e riapertura delle ammissioni hanno due righe operative nella sezione Availability change history della stessa copia. Questo riscontro integra QA-CORE-07418-JOOMLA-ACTION-LOG; non prova tutte le operazioni, i ruoli o i rollback e non chiude CORE-17.

## Associazione dei corsi: rifiuto nell’editor Joomla

**QA-AUT-07438-MULTILINGUAL-COURSE-ASSOCIATION — Fallito nel perimetro osservato (AUT-05).** AC-20/48, Joomla 6.2.2, filtro lingua nativo abilitato durante il test. Due copie pubblicate accettano e mostrano rispettivamente en-GB e it-IT. Multilingual Associations elenca JD Learn → Courses e il corso nella lingua selezionata. I collegamenti verso l’altra lingua da entrambe le direzioni tornano alla lista con Edit not permitted. Lo stesso account modifica i corsi singolarmente e apre l’editor Reference/Target di un articolo nativo di controllo. Issue #1493. Non verificata l’indipendenza di iscrizioni e progressi su traduzioni associate perché l’associazione non è stata possibile. Ripristinate lingue originali e stato del filtro.

## Ripristino del docente con ruolo delegato

**QA-LCM-07438-DELEGATED-TEACHER-RESTORE — Parziale (LCM-01, LCM-04).** Operatore sintetico dotato di accesso amministrativo al componente, Manage teachers, Edit e Edit State, ma senza Delete. Il docente QA è cestinabile e la scheda pubblica restituisce 404. Nel cestino il delegato può ripristinare, non vede Delete e il pulsante mostra JTOOLBAR_RESTORE (#1494). Il ripristino dà Unpublished e il frontend resta 404; solo Publish riapre la stessa scheda. Sul corso copia il medesimo operatore accede al programma ma Joomla segnala che non ha transizioni disponibili, quindi l’archiviazione delegata non è dimostrata senza il distinto permesso workflow. Permessi e blocco account ripristinati.

## Provider dimostrativo registrato senza patch al componente

**QA-PVD-07438-CONTRACT-SAMPLE — Parziale (PVD-01, PVD-06).** Su Joomla 6.2.2 si installa dallo ZIP la fixture Exampleprovider della documentazione, senza modifiche al codice di JD Learn. Compare come plugin jlmsvideo e, dopo attivazione nativa, è selezionabile come provider nell’editor di una lezione video. L’esempio è privo di player, adapter/mappatura sorgente e metadati: una sorgente di prova con durata dichiarata viene respinta come Invalid video source; nessuna lezione pubblicata. Disattivandolo, l’opzione non compare; il corso già pubblicato e l’anteprima di testo restano disponibili. Il solo plugin dimostrativo è stato poi disinstallato. Non provati riproduzione/progresso tramite un quinto provider né versioni incompatibili o chiavi duplicate su Joomla.

## Ritorno dal login senza accesso didattico

**QA-CAT-07438-LOGIN-RETURNS-WITHOUT-ACCESS — Superato nel perimetro osservato (CAT-02, SCR-03).** Joomla 6.2.2. La copia QA mantiene scheda Public e, temporaneamente, fruizione Super Users. Il revisore sintetico entra dal comando Sign in to start e torna alla scheda attraverso il menu catalogo: avviso di livello richiesto, nessuna CTA di iscrizione o aula, nessun corpo didattico nel programma. Il quiz rimane un titolo non interattivo e resta la sola anteprima pubblica esplicitamente autorizzata. Il registro della copia non contiene iscrizioni; livello e blocco dell’account ripristinati. Nessun test di redirect esterno.

## Attestati: emissione, titolarità e ripristino editoriale

**QA-CERT-07438-ISSUE-DOWNLOAD-AND-RESTORE — Superato nel perimetro osservato (CERT-01, CERT-05, UI-15, AUT-04).** Joomla 6.2.2, due copie sintetiche con override certificati Yes, default No e notifiche di iscrizione, completamento e attestato No. Al 50% nessun attestato disponibile. Con il quiz superato e progresso 100% compare PDF pending, Generate PDF lo rende Available e il titolare ottiene un PDF A4. L’ospite riceve 401; il secondo account vede elenco vuoto e il download del primo risponde 404. Successiva modifica promozionale non riscrive il titolo storico. Da Versions si ripristina una revisione editoriale precedente alla pubblicazione V4: titolo originale ripristinato, iscrizione ancora su V4 pubblicata con 100%, stesso attestato e PDF identico byte per byte. Nella vista personale i due attestati sono ordinati dal più recente, Pending generation e Available sono distinti; SVG locali senza immagini remote, a 420 px due schede impilate, larghezza 373 px e documento 405 px. Non provati HEAD/cache, soglia di paginazione oltre 20 attestati, concorrenza checkout o upgrade. Logout, blocco account e coda email vuota.

## Recupero selettivo PDF: anteprima non raggiunta

**QA-CERT-07438-SELECTIVE-RECOVERY-PREVIEW — Fallito nel perimetro osservato (CERT-02).** Con un solo attestato PDF pending, Diagnostica → Bulk certificate recovery → Selective recovery delimitato all’ID QA e motivo valido. Calculate preview torna alla dashboard senza conteggio; il browser invia amp;task e non task. Nessun recupero avviato dalla form; il titolare ha poi generato il PDF dalla pagina I miei attestati. Difetto #1495.

## Attestati amministrativi: download delegato e integrità in sola lettura

**QA-CERT-07438-ADMIN-DELEGATION-INTEGRITY — Superato nel perimetro osservato (CERT-06).** Joomla 6.2.2, due attestati sintetici. Il filtro Available mostra solo il PDF pronto. Amministratore e delegato con Manage certificates consultano il dettaglio e scaricano lo stesso PDF del titolare, identico byte per byte. Con accesso amministrativo al componente ma senza Manage certificates, il delegato riceve 403 su elenco, dettaglio e download. Check integrity distingue un PDF integro e uno in attesa di generazione, entrambi con storico verificato. Ripristinati permesso iniziale e blocco account. Non provati PDF alterati, limiti di dieci elementi, indisponibilità dello storage e recupero puntuale.

## I miei corsi: ordinamento e paginazione su due iscrizioni

**QA-UI-07438-MYCOURSES-PAGINATION-ACTIVITY — Superato nel perimetro osservato (UI-14).** AC-141. A parità di discente, con limite un corso la pagina uno espone il corso più recente, Completed 100%, Review e Download PDF. Go to page 2 apre il corso precedente in progresso al 50% con Resume, senza ripetere il primo. Restano copertina/docente dai dati della versione assegnata e combinazioni con storico e accesso revocato.

## Accettazione UI-14: area I miei corsi

**QA-UI-07438-UI14-FULL — Superato (UI-14).** AC-141. visual_01: QA-UI-07438-MYCOURSES-FILTER-RESUME verifica filtri, stato vuoto e collegamento catalogo; QA-UI-07438-MYCOURSES-PAGINATION-ACTIVITY verifica ordine decrescente di attività, due pagine senza righe duplicate. visual_02: QA-UI-07438-MYCOURSES-TEMPLATES-MOBILE verifica Cassiopeia, template indipendente, viewport 420 px e fallback; una nuova iscrizione ad una versione con copertina 640 × 360 mostra l’immagine con testo alternativo, stato, progresso semantico e il link del docente che apre la scheda corretta. visual_03: documentati Resume, Review, PDF del titolare e stato vuoto; su un altro corso completato, revocando temporaneamente il livello didattico, storico e data restano al 100%, con avviso testuale e senza Review. Ripristinando il livello ritorna Review. L’ospite non vede dati della lista. Controllo negativo aggiuntivo: il corso che eredita attestati disattivati raggiunge 100% senza emettere un attestato. Account bloccato dopo logout, coda email vuota. Accettazione della vista personale, non dei flussi di emissione o ripristino PDF.

## Accettazione CERT-01: default, override e conservazione

**QA-CERT-07438-CERT01-FULL — Superato (CERT-01).** Joomla 6.2.2, AC-09/47 limitatamente alla decisione di emissione. preferences: con default globale No due corsi con override Yes emettono dopo il 100% (QA-CERT-07438-ISSUE-DOWNLOAD-AND-RESTORE); attivando il default globale Yes, una nuova versione con Use global setting emette al 100%, il PDF è generato e resta disponibile dopo ripristino del default No, senza nuova emissione. negative: una seconda versione pubblicata nello stesso momento con override No mostra nessun attestato ed è completata al 100% senza emissione; stesso esito del corso che eredita il default No. QA-PRO-07418-PRO02-FULL copre anche il corso di sola consultazione con override Yes, senza completamento o attestato. Il cambio di default è stato riportato al valore iniziale; account bloccato, coda mail vuota. Nessuna estensione dell’esito al recupero massivo, agli header di download o ai backup.

## Rigenerazione PDF puntuale senza nuova emissione

**QA-CERT-07438-SINGLE-REGENERATION — Superato nel perimetro osservato (CERT-02, CERT-04, CERT-06).** Joomla 6.2.2. Nel dettaglio del solo attestato sintetico già disponibile, inserita motivazione e conferma esplicita per Regenerate certificate PDF. Il componente comunica Certificate PDF regenerated; action recorded. Il registro conserva l’attestato, il codice, la data d’emissione originale e le altre due righe; il PDF A4 scaricato dopo l’azione è identico byte per byte. Coda email vuota. Nessuna prova di concorrenza o recupero di storage danneggiato; recupero massivo distinto e bloccato da #1495.

## I miei attestati: griglia Cassiopeia e SVG locali

**QA-UI-07438-CERTIFICATES-CASSIOPEIA — Superato nel perimetro osservato (UI-15).** AC-142. Con il titolare autenticato e Cassiopeia confermato dagli asset Joomla, tre attestati sulla stessa riga desktop, tre SVG locali e stati/azioni personali. Integra la sessione a 420 px con template indipendente, due card impilate senza overflow, titoli, data e stato. Voce, sessione e blocco account ripristinati. Resta la prova di paginazione oltre 20 attestati e non viene attribuita accettazione piena.

## Accettazione SCR-05: storico, accesso e azioni dal catalogo personale

**QA-SCR-07438-SCR05-FULL — Superato (SCR-05).** AC-26/47, perimetro core. QA-SCR-07418-MY-COURSES e QA-UI-07438-UI14-FULL documentano filtri, seconda pagina e azioni Resume/Review, certificato del titolare e stato vuoto. Nel nuovo test, per lo stesso account sintetico e nella stessa sessione, si rimuove solo Author (Registered conservato) da un corso con accesso Special. La riga resta Completed 100% e mantiene la data storica, mostra un avviso testuale e non offre Review; nessun contenuto protetto è nella scheda della lista. Il PDF già emesso resta scaricabile dal titolare. Ripristinando Author, torna Review verso la stessa iscrizione con 100%, senza nuovo login o nuova edizione. Il menu funziona sia via URL SEF sia sulla rotta Joomla con option/view/Itemid; filtrando lo stato senza risultati, il collegamento apre il catalogo autorizzato. Account e livello ripristinati; nessuna mail inviata o accodata. Non è accettazione del recupero PDF o dei timer/provider.

## Accettazione EDGE-03: sequenza e prerequisiti espliciti

**QA-EDGE-07438-EDGE03-FULL — Superato (EDGE-03).** AC-43 e parte didattica di AC-79. Due corsi Joomla 6.2.2 con A e B obbligatorie, C facoltativa con prerequisito esplicito A, D obbligatoria con B. Nell’editor sequenziale viene proposto B perché è l’ultima attività obbligatoria; per C l’autore sostituisce la proposta con A. Dopo A, entrambi al 33%: C è apribile in Libera, non in Sequenziale finché B non è completata. Dopo B entrambe C e D sono apribili al 66% nella versione sequenziale. Completare D senza svolgere C dà 100%, C resta Not started. Riprodotto anche il confronto A+B+C con C al 50% senza link fino al completamento di B. QA-STU-07418-SEQUENCE-FULL documenta il precedente obbligatorio proposto, il blocco con data futura senza ridurre il denominatore, e la pubblicazione irraggiungibile impedita. QA-DAT-07418-CROSS-MODULE e QA-DAT-07418-STRUCTURE-ISOLATION completano dipendenza esplicita, indicazione in aula e rifiuto dei cicli. La divergenza QA-EDGE-07418-SEQUENCE-DIVERGENCE coincide con la regola approvata in #1476, ora verificata in entrambi i modi su Joomla. Nessuna mail inviata o accodata.

## Semantica EDGE-04: base, media e corsi non fruibili

**QA-EDGE-07438-EDGE04-DENOMINATOR — Parziale (EDGE-04).** AC-79, Joomla 6.2.2. Due corsi in ordine editoriale con iscrizioni attive al 100% danno 100%. Lasciando il secondo Public a catalogo ma negando la sola fruizione, l’aggregato scende a 50% e compare Some courses are not currently available to you and count as zero progress. Rendendo riservata anche la scheda del corso, scompaiono nome e collegamento, resta il segnaposto anonimo e non c’è aggregato. Ripristinando i livelli torna 100%. In un secondo percorso, l’unico corso è Consultation only: dopo iscrizione attiva e apertura della lezione non esiste azione di completamento, l’aggregato è assente e la vista indica 0 corsi obbligatori / This pathway has no required courses yet. QA-PATH-07418-SCR04-FULL e QA-PATH-07418-CAT03-FULL provano anche media 100/0 con secondo iscritto non iniziato, assenza di aggregato quando manca un’iscrizione, nessuna emissione di attestato di percorso e nessun cambio di gruppi o iscrizioni per l’associazione. Si applica la semantica chiarita dopo QA-PATH-07418-EDGE04-AGGREGATE; #1480 resta separata per il messaggio al salvataggio senza alcuna riga di corso. Gruppo e accessi non cambiati dall’associazione; account bloccato dopo logout e nessuna mail inviata. La prova consultiva non sostituisce la creazione di un percorso senza righe: la bozza Unpublished è ancora respinta con Check the pathway details, category, language, and course ordering. EDGE-04 resta parziale fino alla correzione di #1480.

## Archiviazione e ripristino massivi dei percorsi QA

**QA-LCM-07438-PATHWAY-MIXED-ARCHIVE-RESTORE — Parziale (LCM-03).** Joomla 6.2.2. Selezione di due soli percorsi sintetici, uno Published e uno Unpublished. Archive porta entrambi ad Archived; Trash li porta entrambi nel cestino, Restore li riporta a Unpublished, Publish esplicito ripubblica. L’iscrizione di controllo resta la stessa, V4, Completed 100%. L’eliminazione definitiva del percorso nel cestino con corso associato è negata con motivazione esplicita, senza perdita del record. La prova in positivo di purga di percorso vuoto resta bloccata dal salvataggio Unpublished senza righe (#1480). Restano rollback di una selezione mista non autorizzata, purga positiva e audit dipendenze esterne.

## Archivio delegato, attestato storico e accesso al player

**QA-LCM-07438-DELEGATED-WORKFLOW-AND-VIDEO — Parziale (LCM-01).** Joomla 6.2.2. Operatore sintetico con accesso amministrativo al componente, Edit, Edit State ed Execute Transition, senza amministrazione globale o Delete, esegue Archive course e Restore course. Il precedente collegamento Review dà 404; lo storico resta 100% con data e PDF. Restore conserva V4 e riporta il corso allo stato pubblicato ma lascia sospesa l’erogazione; ripristinate erogazione e ammissioni separatamente, torna Review. Il riquadro di pubblicazione etichetta Unpublished durante l’archivio (#1498). In una seconda copia con lezione YouTube, il player è presente prima dell’archivio; riaprendo lo stesso URL archiviato si ottiene 404 senza iframe. Restore da solo dà 403 per erogazione sospesa; dopo riattivazione esplicita torna l’iframe. La riproduzione effettiva non è confermata: Play non ha prodotto uno stato Pause osservabile. Policy e plugin riportati ai valori originari, account bloccati, coda mail vuota.

## Video: blocco pubblicazione con policy legacy

**QA-PVD-07438-LEGACY-POLICY-PUBLICATION — Parziale (PVD-05).** Su Joomla 6.2.2, provider YouTube abilitato con SDK attivo. Pubblicazione della copia con sorgente valida rifiutata con External video is blocked by the JD Learn consent policy sia in Blocked sia in Explicit load (legacy setting). Con Show player when the lesson opens, la stessa bozza si pubblica e l’iframe YouTube viene caricato in aula. La dicitura legacy non spiega il blocco (#1499). Nessuna riproduzione effettiva o avanzamento video attribuiti, restano gli altri provider e stati documentati. Configurazione ripristinata.

## Dati editoriali: limiti, alias e ordinamento delle date

**QA-DAT-07438-COURSE-FIELD-BOUNDS — Superato nel perimetro osservato (DAT-01).** Joomla 6.2.2, bozza sintetica. Il titolo di soli spazi è rifiutato. La descrizione breve da 501 caratteri viene respinta dal server con indicazione esplicita di 500, senza troncamento né creazione. Il controllo nativo segnala durata -1 sotto il minimo di 1. Un alias già usato nella categoria e lingua è rifiutato con messaggio esplicito. Con alias distinto, titolo da 255 caratteri, descrizione breve da 500 e durata 45 si salvano integralmente. Una data di fine pubblicazione antecedente all’inizio è rifiutata con messaggio; dopo Cancel e riapertura, entrambe le date restano vuote. Nessuna pubblicazione o iscrizione. Restano combinazioni di lingua/categoria/accesso non disponibili, altri limiti server e loro effetti sui contenuti storici.

## Dashboard studente: contatori, ripresa e separazione per account

**QA-UI-07438-DASHBOARD-COUNTERS-RESUME — Superato nel perimetro osservato (UI-13).** Joomla 6.2.2, candidata 0.74.38-dev, tre account sintetici e sessione ospite. Dal percorso diretto un primo account vede 2 corsi In progress, 0 Not started, 6 Completed e 3 attestati; un altro vede 2/0/1 e nessun attestato. I tre contatori corsi aprono ciascuno il filtro corrispondente; Not started mostra lo stato vuoto. Il contatore attestati apre i 3 record del primo account e l’anteprima ne mostra 2. Il primo Riprendi apre la lezione di un corso in consultazione senza accreditare progresso; per il secondo, il box mostra una lezione diversa, il relativo docente e una barra con progresso 0%. Su un nuovo studente senza iscrizioni compaiono 0/0/0/0, nessuna scheda di ripresa e il messaggio You have no enrolled courses yet. In un wrapper da 420 px la pagina occupa i 405 px disponibili senza overflow orizzontale. Il blocco dell’account nella sessione e l’accesso da ospite restituiscono un diniego senza dati personali. Nel selettore dei tipi di voce Joomla non compare una voce distinta per la dashboard, mentre My courses seleziona l’elenco (#1501). Restano titolo e navigazione su menu dedicato dopo la correzione, e anteprima con corsi da iniziare.

## Corsi: verifica impatto, ripristino e purga della sola bozza vuota

**QA-LIFE-07438-PURGE-IMPACT-AND-RESTORE — Superato nel perimetro osservato (LIFE-01).** Joomla 6.2.2, candidata 0.74.38-dev. Il corso sintetico con storico, portato a Trashed, mostra quattro versioni, un’iscrizione e 20 revisioni nella verifica di impatto: non compare il comando di conferma. Restore lo riporta Unpublished; iscrizione attiva sulla stessa v4 e completamento 100% invariati. Ripubblicazione esplicita sulla medesima v4. Per una diversa bozza sintetica mai usata, tutti i conteggi delle dipendenze erano a zero e una revisione editoriale era indicata esplicitamente come interessata. Solo per quella bozza è apparso Confirm permanent deletion; dopo la conferma la bozza non compare più nel Cestino, gli altri due corsi cestinati sono ancora presenti. Operazioni da amministratore, interfaccia en-GB. Nessun messaggio accodato.

## Aula: programma da tastiera, navigazione e viewport stretto

**QA-UI-07438-CLASSROOM-OUTLINE-NAVIGATION — Superato nel perimetro osservato (STU-02, UI-11).** Joomla 6.2.2, candidata 0.74.38-dev, corso sintetico con una lezione di testo e un quiz già completati. Sul desktop il programma è aperto; Invio chiude e riapre il pannello, aggiornando aria-expanded e lasciando valido aria-controls. Dal quiz il link Previous lesson apre la lezione di testo; Next lesson ritorna al quiz con modulo, stati Completed e progresso persistito del 100%. Nei materiali della lezione senza allegati appare lo stato vuoto. Nel wrapper con viewport effettivo di 420 px nessun overflow orizzontale: il programma parte chiuso, il comando è raggiungibile da tastiera, lo apre e il titolo della lezione resta visibile. Nessuna misurazione di riproduzione, navigazione con lezioni bloccate, allegati riservati o fallimento di un salvataggio.

## Scheda corso: soglia video esposta senza video obbligatori

**QA-CAT-07438-CONDITIONAL-VIDEO-THRESHOLD — Fallito nel perimetro osservato (CAT-02).** Joomla 6.2.2, candidata 0.74.38-dev, ospite. Una versione pubblicata con un solo testo e un quiz, entrambi obbligatori, mostra in How to complete this course la riga Required video lesson completion threshold: 90%. Confermata da backend la stessa versione, con un modulo e due lezioni, nessun video. La frase compare anche nel controllo con unico video facoltativo. La presentazione dichiara correttamente se la versione prevede l’attestato e distingue la pubblicazione, con fuso UTC, dalla finestra di fruizione. Difetto editoriale della scheda, non prova di accredito video: #1503.

## Materiali privati: ambiti corso e lezione

**QA-MAT-07438-TWO-SCOPES-AND-DOWNLOAD — Superato nel perimetro osservato (MAT-01, MAT-04, MAT-05, MAT-07).** Joomla 6.2.2, candidata 0.74.38-dev. Due file sintetici TXT da 62 byte in una bozza separata: uno generale e uno sulla sola lezione testuale, entrambi ready e privati. Il backend offre filtri distinti per corso, testo e quiz: il quiz restituisce zero. Pubblicata la versione 1, né l’ospite né un utente autenticato non iscritto vedono i due file nella scheda. Iscrizione ordinaria con tutte le notifiche del corso disattivate. Nell’aula lo studente trova il file generale e quello della lezione in gruppi separati; nella pagina del quiz non compare il file della lezione. Con la consegna PHP disabilitata il download restituisce il 503 di configurazione; con l’opzione protetta temporaneamente abilitata entrambi i download riescono, byte identici alle due fixture verificate con SHA-256. Progresso 0% prima e dopo i download e passando al quiz. Opzione riportata a No, studente disattivato, coda email 0. Non verificati paginazione oltre il limite, altri server, intestazioni HTTP, retention o documento obbligatorio.

Rilievo separato sulla purga LIFE-01: nel riepilogo di impatto alcune dipendenze sono nominate con gli identificatori di tabella anziché con etichette leggibili per l’operatore; blocco e conferma restano corretti nel lotto osservato (#1504).

## Materiali: soglia, paginazione e anteprima pubblica

**QA-MAT-07438-PAGING-LIMITS-PUBLIC-SAMPLE — Fallito nel perimetro osservato (MAT-01).** Joomla 6.2.2, candidata 0.74.38-dev. Nella v2 in bozza il limite provvisorio di 1 MiB è esposto nell’interfaccia; un TXT sintetico da 1.120.000 byte viene rifiutato in entrambi gli ambiti con messaggio sul limite effettivo, senza creare il collegamento. Caricati più TXT piccoli: con 21 allegati per ambito, ciascun filtro del backend mostra 20 righe più 1 nella seconda pagina, senza mischiare gli ambiti. Aggiornamento pubblicato esplicitamente con confronto di 41 allegati aggiunti e 1 iscrizione che conserva la v1. Nella regione Materiali del corso della scheda pubblica compare solo il TXT marcato per l’anteprima; l’ospite lo scarica con SHA-256 identico alla fixture e nessun file privato è mostrato. Un nuovo studente riceve la v2: in aula le due seconde pagine mostrano ciascuna la risorsa corretta, ma seguire il link del secondo gruppo riporta il primo alla pagina 1 e viceversa (#1506). Progresso fermo a 0%. Limite a 20 MiB e consegna PHP disattivata come in partenza, utenti temporanei disattivati e coda email 0.

## Materiale sostituito: download immutabili per versione

**QA-MAT-07438-HISTORICAL-ASSET-BYTES — Superato nel perimetro osservato (MAT-06).** Joomla 6.2.2, candidata 0.74.38-dev. Il file privato di corso viene sostituito nella sola bozza v3 mantenendo il titolo, da un TXT di 62 byte a un TXT di 52 byte. Tre download amministrativi verificati con SHA-256: v1 e v2 mantengono lo stesso file originale, la v3 restituisce esclusivamente il nuovo file. Dopo la pubblicazione v2, dalla propria iscrizione v1 lo studente ritrova soltanto i materiali della v1 e scarica di nuovo il file originale con lo stesso SHA-256; nessun progresso da download. Riepilogo v3: un’iscrizione resta su v1 e una su v2. In una successiva bozza v4, rimuovere il solo collegamento generale riduce il conteggio da 45 a 44; la v3 pubblicata conserva titolo, file, dimensione e collegamento. Il registro finale mostra tre iscrizioni distinte, v1/v2 al 0% e v3 al 33%; tutti e tre gli account QA sono disattivati. Non eseguiti pulizia fisica, backup/ripristino o upgrade.

## Documento obbligatorio: il download non attribuisce credito

**QA-MAT-07438-REQUIRED-DOCUMENT-EXPLICIT-CREDIT — Superato nel perimetro osservato (MAT-07, LES-01, STU-02, UI-11).** Joomla 6.2.2, candidata 0.74.38-dev. Nella v3, documento obbligatorio con PDF privato ready nella propria lezione, distinto dagli allegati generali. Nell’anteprima editoriale il documento appare soltanto nella lezione pertinente. In aula l’iscritto alla v3 vede sia View in browser (apre una scheda separata), sia Download file. Il PDF scaricato è identico alla fixture secondo SHA-256. Dopo download e ricarica il progresso resta 0%; il comando Mark lesson as completed porta esplicitamente il corso a 33% (una delle tre lezioni obbligatorie). L’esito persiste dopo navigazione. Non verificati header HTTP del visualizzatore né policy di retention.

## Lezione audio: errore 500 all’apertura dell’aula

**QA-LES-07438-AUDIO-CLASSROOM-500 — Fallito nel perimetro osservato (LES-01, STU-02, UI-11).** Joomla 6.2.2, candidata 0.74.38-dev. Audio lesson facoltativa, MP3 sintetico audio/mpeg da 16.526 byte allegato alla lezione e ready. La versione passa la pubblicazione, l’anteprima editoriale rende un elemento audio con controlli e assenza di accredito. In aula, per un nuovo studente iscritto alla v3 e con consegna PHP attiva, aprire la lezione audio dal programma restituisce 500 Save failed. Check the data and try again. Anche a ricarica, nessun player. Il controllo Documento della stessa iscrizione continua ad aprirsi con progresso 33%. Nessuna riproduzione audio frontend attribuita (#1507). Consegna PHP ripristinata a No, studente disattivato, coda email 0.

## Preassegnazione esplicita senza cambiare i gruppi Joomla

**QA-ISC-07438-PREASSIGNMENT-NO-ACL-GRANT — Superato nel perimetro osservato (ISC-01, EDGE-13).** Joomla 6.2.2, candidata 0.74.38-dev. Il profilo sintetico è abilitato con il solo gruppo QA Question Reviewers; la scheda promozionale resta Public e l’accesso didattico del solo corso QA è temporaneamente Super Users. L’anteprima standard di iscrizione amministrativa restituisce il diniego 403, senza creare un’iscrizione. Selezionando esplicitamente la preassegnazione, l’anteprima avvisa che l’assegnazione non concede gruppi e che lezioni, risorse e risposte restano protette. Con motivazione e conferma viene creata una sola assegnazione sulla v3 pubblicata; l’anteprima successiva segnala l’iscrizione già esistente. Nel frontend lo stesso account vede il titolo a 0%, il messaggio sui permessi mancanti e nessun pulsante per accedere all’aula. Il gruppo Joomla non è cambiato. Ripristinando Registered per il corso, sullo stesso accesso compare Start per la stessa assegnazione, ancora a 0%. Nessun ruolo mutato, account QA disattivato al termine e coda email 0. Non provati capienza, concorrenza né ricreazione dell’identità.

## Accettazione EDGE-13: identità, iscrizione e preassegnazione

**QA-EDGE-07438-EDGE13-FULL — Superato integralmente nel perimetro 1.0.0.** AC-40/55, Joomla 6.2.2, candidata 0.74.38-dev. Due richieste Enroll and start inviate contemporaneamente da schede normali dello stesso account nuovo: entrambe aprono la medesima aula a 0%, il backend contiene una sola iscrizione alla v3 pubblicata anche con v4 in bozza, e l’account mantiene il solo gruppo Registered. La prova QA-ISC-07438-PREASSIGNMENT-NO-ACL-GRANT verifica avviso, negazione senza scelta esplicita, titolo visibile senza fruizione, gruppi invariati, una sola assegnazione e recupero dopo il ripristino del livello. Una diversa identità sintetica con progresso 33% viene eliminata e ricreata con la medesima email e un nuovo ID: area personale inizialmente vuota e nuova iscrizione a 0%; il backend conserva separata la precedente riga Account unavailable al 33%. Una conferma amministrativa lasciata aperta su un altro account sintetico eliminato e ricreato con la stessa email viene rifiutata con 404 e non crea una riga per la nuova identità. Trasferimenti e importazioni massive sono fuori dal perimetro 1.0.0 approvato. Account temporanei rimasti disattivati, configurazione ripristinata e coda email 0.

## Scheduler: esecuzione manuale registrata

**QA-JOO-07438-SCHEDULER-QUIZ-MANUAL-RUN — Superato nel perimetro osservato (JOO-04).** Joomla 6.2.2, installazione pulita. In System → Scheduled Tasks sono disponibili quattro tipi JD Learn e viene preconfigurato soltanto il task email, disabilitato. Creato il task di scadenza quiz con intervallo di 5 minuti e limite di 25, eseguito con Run Task senza tentativi presenti. Il pannello mostra Completed, durata circa 0,06 s; Execution History mostra una sola esecuzione con codice 0. Dopo aver disabilitato il task di prova, JD Learn → Component diagnostics riporta Disabled, ultima e prossima esecuzione coerenti, Last exit code: 0 e 0 errori. Seconda esecuzione: un discente esclusivamente Registered ha raggiunto il 50%, avviato un quiz da 60 secondi, salvato la risposta corretta e lasciato la pagina. Passato il termine, Run Task restituisce Completed; Execution History mostra la seconda esecuzione con codice 0. Prima di riaprire il quiz, il registro backend indica Completed · 100% con data di completamento uguale alla scadenza del tentativo. Poi il frontend mostra Expired · 1/1 e Time expired, senza consegna manuale. Discente disattivato. Joomla Send Mail era già su No e il task email è rimasto disabilitato e mai eseguito. La coda JD Learn ha comunque creato due notifiche per il solo account sintetico con dominio .invalid (iscrizione e completamento), entrambe Pending e con zero tentativi di invio. Disattivate anche le notifiche operative nelle opzioni di JD Learn prima di proseguire. Restano CLI/Lazy Scheduler, monitoraggio dei ritardi, ulteriori tipi di task e il rilievo #1491.

## Installazione pulita e primo corso

**QA-DOC-07438-CLEAN-FIRST-COURSE — Superato nel perimetro osservato (DOC-01, JOO-01, JOO-03, CORE-11).** Su Joomla 6.2.2 senza JD Learn, Send Mail impostato su No prima dell’installazione. Extensions → Install accetta lo ZIP ufficiale della candidata e conferma Installation of the package was successful. Nella UI inglese sono stati creati categoria con alias esplicito, corso con descrizione completa tramite editor, modulo e lezione testuale obbligatoria. Approve and publish porta la versione 1 a Published; Editorial preview apre la lezione e mostra il testo salvato con l’editor Joomla. Non è stato svolto l’intero walkthrough della guida IT/EN; non provati upgrade via feed, backup/ripristino, content plugin o trascrizioni. Nessun requisito promosso ad accettato.

## Catalogo: accettazione integrale CAT-01

**QA-CAT-07438-CAT01-FULL — Superato (CAT-01).** Joomla 6.2.2, candidata 0.74.38-dev. Il caso QA-CAT-07438-CATALOG-MULTIFILTER documenta griglia/elenco, due pagine, filtri categoria/docente/percorso/difficoltà/durata/tag combinati e controllo della scheda riservata. Nel nuovo lotto: (1) ordinamento per titolo con Alfabetico → Fondamenti → Zeta, per durata con 15 → 75 → non specificata, e filtro 61–120 che seleziona il corso da 75 minuti. (2) In assenza del filtro sono consultabili i quattro corsi autorizzati; con le quattro combinazioni ammissioni/erogazione torna solo aperte/attiva. Categoria + ricerca Zeta + disponibilità non dà risultati; Clear filters fa tornare il corso, e la scheda promozionale sospesa è consultabile senza comandi di avvio per il discente. (3) Il catalogo en-GB esclude il corso it-IT, il catalogo it-IT esclude en-GB; il corso Tutte compare in entrambi. Riattivando la didattica del corso it-IT, compare nel filtro italiano ma non in quello inglese. Locale predefinito en-GB ripristinato. (4) Sette corsi corrispondenti: sei sulla prima pagina e uno sulla seconda, con disponibilità ancora attiva sia da ospite sia da Registered. Disabilitando i filtri nella voce Joomla, il collegamento precedente non restringe più i risultati; impostazione ripristinata. (5) Ricerca per titolo e per parola presente solo nella sintesi: zero risultati da ospite per la scheda Registered, il corso corretto come Registered. La categoria resa temporaneamente Registered nasconde tutti i corsi all’ospite anche con filtro attivo; ripristinata Public, i risultati riappaiono. Pubblicazione futura sul corso di controllo lo esclude dalla ricerca con filtro attivo; ripristinata la data, il risultato torna. Il discente risulta nuovamente disattivato e la coda resta invariata, senza nuovi accodamenti.
