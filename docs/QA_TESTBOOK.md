Warning: truncated output (original token count: 128886)
Total output lines: 3734

## CORE-07/08 — candidata #1323

Stato: In attesa. AC-20/48: configurare menu corso e categorie IT/EN con Language Filter, verificare filtri, associazioni e ritorno in entrambe le direzioni con SEF attivo/disattivo, ruoli e livelli di accesso differenti. AC-15/58/63: con due iscritti esportare i rispettivi dati e note operative, verificare isolamento, rimozione/dissociazione e nuova esportazione, conservazione dello storico e blocchi di rimozione; documentare la policy di retention e backup del sito. Nessun esito manuale anticipato.

## Visual-02 — UI-09/UI-10 (AC-136/137)

Stato: In attesa. Su Cassiopeia e template alternativo verificare menu con titolo personalizzato, ricerca vuota e attiva, filtri disattivati, paginazione e layout elenco/griglia, cover e avatar assenti, titoli lunghi, 360/768/1280 px e contenitori stretti. Nella scheda verificare docente collegato, cover senza ritaglio, campi nativi, pannello sticky e ordine mobile; ospite, accesso negato, iscrizione automatica/approvazione, inizio/ripresa/completato, anteprime autorizzate e assenza di contenuti privati. Registrare esiti e screenshot separatamente.

## Visual-01 / UI-08 — design system frontend nativo (PR #1312 / #1314)

Stato: In attesa. AC-135: installare il pacchetto candidato su Joomla con Cassiopeia e un secondo template. Provare catalogo, area personale e aula a 360/768/1280 CSS px e in contenitore con sidebar, verificando bordo/raggio/spazi, azioni primarie/secondarie, avatar, progress e focus tastiera. Impostare token custom globali e per vista e verificare contrasto, CTA, nessuna contaminazione dei controlli esterni e funzionamento con asset site disabilitato. Verificare che titoli lunghi, form e accordion non generino overflow e che hook player/quiz, routing e ACL siano invariati. Registrare viewport, template, versione, screenshot anonimizzati ed esito effettivo. Provare stati completato, in corso, da iniziare, accesso non disponibile, risultato quiz e revoca; l'icona decorativa non sostituisce la traduzione. Nell'aula verificare aggiornamento dopo conferma server, errori e override senza nuovo contenitore. Il probe Chromium integra ma non sostituisce questo collaudo.

## CORE-04/05/06 — integrazione nativa Joomla (PR #1306 / #1311, collaudo in attesa)

Stato: In attesa. AC-49/61/123: provare con docente proprietario e delegato, negare modifica di profili altrui e campi amministrativi; provare selezioni miste con rollback integrale. AC-21/34: personalizzare scheda corso e aula usando due override indipendenti, mantenere hook e controlli funzionali; reinstallare il pacchetto e verificare che entrambi persistano. AC-20/62: creare tramite Language Overrides Joomla una traduzione per COM_JLMS_ALL_COURSES distinta in IT/EN; verificare il link nella lingua attiva, cancellare l'override e verificare il fallback. Provare anche errori, schermate backend e modelli mail. La prova automatica in tests/associations-http.py crea soltanto file temporanei sul sito disposable e verifica il rendering delle due schede corso, l'isolamento tra lingue, assenza del corpo lezione protetto e fallback dopo rimozione. Il suo esito effettivo è da acquisire in CI. Nessun criterio viene promosso da questa prima tranche; collaudo manuale separato.

PR #1311: AC-20/62 — in Joomla → Sistema → Modelli email, verificare i default IT/EN, Language Overrides per oggetto/corpo/HTML e conservazione dei campi personalizzati dopo upgrade. Verificare che un attestato nuovo acquisisca le etichette nella lingua congelata e che quello già emesso non cambi dopo un override; provare due personalizzazioni indipendenti di template e quattro override lingua site/admin IT/EN dopo upgrade. Nessuna accettazione manuale attribuita.

## CORE-01/02/03 — integrazione nativa Joomla (PR #1297)

Stato: In attesa. AC-19/60/121/125: creare categorie corsi/percorsi con gerarchia, lingua e ACL; riordinare, cestinare/ripristinare e ricollocare senza perdita di dati; creare e modificare docenti senza categoria visibile, verificare assenza di filtro/colonna/ordinamento categoria e conservazione della categoria tecnica e ACL dei profili preesistenti dopo upgrade. AC-22/25/38: login e recupero credenziali tramite com_users, MFA/provider configurati, blocco e revoca/ripristino del livello Joomla nella stessa sessione; verificare catalogo, aula, iscrizione, download, cronologia e ricerca senza modifica dello storico. Registrare build, account, ruoli, ambiente e risultato effettivo. Il riuso dei servizi Joomla non attribuisce accettazione manuale.

## CFG-05/06 — completezza e gate (PR #1296)

Stato: In attesa. AC-93: con il package candidato installato, confrontare otto tavole, guide IT/EN, ACL, stati, override e procedure con i flussi in scope; verificare con due ruoli accessi e URL diretti, incluso AC-132 dashboard/sidebar. Eseguire i gate distinti install/upgrade/restore, sicurezza/privacy, WCAG, quattro provider e prestazioni (300/500 utenti e soglie del profilo approvato), registrando build, ambiente, scenario ed esito. Vedere CFG_05_06_RELEASE_COMPLETENESS.md; il gate strutturale non attribuisce accettazione manuale.

## CFG-01–04 — lotto unico (PR #1295)

Stato: In attesa. AC-61/80: con ACL distinte, variare globali e override email/attestati, soglia lezione/versione e menu; verificare valore ereditato, salvataggio, ripristino inherit, prerequisiti e proroga autorizzata. AC-48/71: pubblicare, assegnare iscritti, cambiare default e riesaminare impronta, pubblicare nuova versione e verificare storico, tentativi e attestati già emessi; provare migrazione esplicita e revoca accesso. AC-30/52/84: provocare validazione, contenuto assente/riservato, prerequisito, sessione/accesso negato, conflitto e guasto provider; verificare HTTP, messaggio, request_id e log redatto, nessuna divulgazione. AC-93: verificare capitoli offline IT/EN autore, discente, ACL, hosting/task, provider, override e recupero isolato. Seguire il contratto CFG_01_04_CONFIGURATION_CONTRACT.md; test automatici non equivalgono a collaudo manuale.

## CFG-04 — manuale distribuito e ripristino (PR #1294)

- AC-93: aprire il manuale amministratore offline in italiano e inglese, raggiungere il capitolo backup/aggiornamento/ripristino dall'indice e verificare il collegamento di ritorno. Su un clone isolato (invii e servizi esterni disattivati), seguire la procedura di recupero coerente di database, file, configurazione Joomla e storage privato; verificare accessi distinti, storico didattico, materiali, attestati, provider e code prima della riattivazione. Stato: In attesa. Il test strutturale non attesta un restore reale.

## MAIL-07/09/10 — chiusura implementativa candidata

Collaudo manuale non eseguito. Docente con permesso sul corso ma senza gestione generale: provare assegnazione, profilo non pubblicato, corso estraneo e revoca; nessun indirizzo nel selettore. Amministratore autorizzato: filtrare tutti i modelli, simulare rifiuto SMTP prima dell'accettazione, verificare backoff, limite cinque tentativi, recupero di sending incerto solo dopo riscontro esterno. Configurare conservazione 1–365 giorni secondo policy; preparare record terminali vecchi e recenti e record attivi/incerti, avviare Scheduler e verificare minimizzazione limitata/idempotente, chiavi evento preservate e nessun retry su payload redatto. SMTP e backup reali separati.

## MAIL-04/05/06 — chiusura implementativa candidata

Collaudo manuale non eseguito. Su Joomla predisporre iscritti attivi, completati e sospesi, scadenze di corso/edizione, override ON/OFF e soglie 1/3/30 giorni. Eseguire il task mail più volte, prorogare una scadenza prima del dispatch e verificare assenza di doppioni e avvisi obsoleti; provare selezione manuale di soli iscritti autorizzati e invio SMTP reale.

## JOO-01/03/05 — installazione, recupero e prestazioni

- AC-14/76: installare il package, verificare update site, eseguire upgrade con dati/plugin esistenti, archiviare DB e storage/configurazione, disinstallare solo su clone, ripristinare insieme DB e file; verificare iscrizioni, progressi, quiz, PDF e logo, ACL, override e configurazioni.
- AC-36/37: eseguire il profilo 17.4 su ambiente dichiarato, 300 studenti attivi per 60 minuti e 500 per 10 minuti; misurare p95, errori, query, cache fredda/calda, backlog e isolamento. La fixture SQL non sostituisce il benchmark HTTP concorrente.

Stato: In attesa. Nessuna accettazione manuale attribuita.

## UI-04/05/06 — cascata, override e comportamento (PR #1284)

- AC-21/32/75: in due template Joomla, caricare un CSS con dipendenza WAM e personalizzare una scheda con selettore ID/classe senza !important; verificare griglia, focus, layout stretto e stile essenziale con solo l'asset grafico disabilitato. Player, materiali, form e toggle restano utilizzabili; il documento interno dell'iframe esterno non è personalizzabile via CSS del sito.
- AC-21/32: sovrascrivere ciascun default.php delle viste personali senza copiare i quattro partial, poi personalizzare solo un partial nel template. Ospite negato, due studenti isolati, no-store e protezioni dei materiali invariate; verificare template figlio, upgrade e ripristino.
- AC-90: aula con stato lezione dentro un contenitore aggiuntivo; quiz con pulsante privo della classe grafica ma dotato di data-jlms-quiz-clear; preservare label, ARIA, focus, tastiera, feedback, timer e salvataggio. Provare anche un override legacy e i quattro provider video, IT/EN, zoom 200% e mobile.

Stato: In attesa. Le regressioni automatiche su fixture e Chromium sono distinte dal collaudo manuale Joomla e dai provider reali.

## UI-01/02/03 — contratti frontend e personalizzazione

- AC-32/93: ospite, discente e docente, tutte le viste core, due template Joomla indipendenti (uno con moduli laterali), stile essenziale tramite opt-out WAM, override e token globali/per vista. Personalizzare tipografia, superficie, bordo, ombra, raggio, larghezza e gap; verificare che non cambino il template ospitante. Ripetere a 360/768/1280 px, zoom 200%, tastiera e IT/EN.
- AC-33: percorso con corsi pubblici e riservati; riordinare i record, verificare gli ID stabili dei corsi visibili, label e progress associati, passi riservati anonimi senza ID, stessa numerazione editoriale. Provare gli altri elenchi, aula/quiz, preferenze, form Joomla, due istanze di moduli terzi e assenza di collisioni nel documento. Segnalare separatamente markup di Joomla o estensioni esterne non posseduto da JD Learn; nessuna modifica al core.

Stato: In attesa. Le regressioni automatiche HTTP, statiche e Chromium non certificano la resa di tutti i template e il collaudo Joomla.

## STU-01/02/03/05 — area personale, aula e preferenze

- STU-01: AC-03/26: account senza corsi, non iniziati, in corso e completati; tutti i motivi di blocco e azioni IT/EN, revoca/ripristino nella stessa sessione. Attestati e attività dettagliate di correzione/ripetizione fuori da questo sottoinsieme.
- STU-02: AC-16/32/90: provare aula testo/audio/documento/video, moduli e lezioni, navigazione e materiali, stati e blocchi; viewport e template Joomla reali, tastiera, zoom e indice mobile.
- STU-03: AC-03/52/91: dispositivi e sessioni Joomla reali, conferma, salvataggio in corso, errore rete, retry, ripresa e conflitti; storico conservato.
- STU-05: AC-91/93: quattro provider e account reali, velocità e sottotitoli quando esposti, nuova lezione, altro browser con preferenze locali, storage negato, tracce indisponibili, consenso e anteprima senza progressi. Segnalibri e appunti esclusi.

Stato: In attesa. Le regressioni automatiche non sostituiscono il collaudo Joomla/provider reale.

## SCR-15 — operazioni sensibili sulle iscrizioni

- AC-54/58/83, solo perimetro core: con amministratore, gestore autorizzato e ruolo escluso, verificare ammissione singola, richiesta pendente, revisione obsoleta e doppia decisione; nessuna duplicazione di iscrizione/notifica. Sospendere e riattivare un discente con progressi, revocare accesso/permessi fra anteprima e conferma, ripetere una richiesta identica; rifiuti senza mutazioni, storico e gruppi Joomla invariati. Migrare esplicitamente verso una versione successiva con mappatura non quiz, motivo e conferma; negare anteprima obsoleta o tentativo quiz aperto, conservare storico sorgente, verificare audit/job e replay senza nuovo destinatario. Nessun collaudo manuale nuovo attribuito; operazioni avanzate differite.

## SCR-05/07/13 — area personale, salvataggio ed editor Joomla

- AC-26/47: discente senza iscrizioni e discente con corsi non iniziati, in corso e completati; aprire I miei corsi, filtrare/paginare, revocare e ripristinare livello. Lo storico resta disponibile senza contenuti privati, Riprendi/Rivedi solo se autorizzati; lo stato vuoto conduce al catalogo autorizzato.
- AC-52: modificare una risposta quiz, interrompere la rete, riprovare, verificare stato di errore e conferma solo dopo risposta server; chiudere/rientrare con modifica non confermata, controllare avviso e assenza di persistenza pubblica nel browser; ripetere su player video, rete e browser reali.
- AC-53/86/119–121/126–127/129–134: da amministratore e ruolo limitato aprire editor/programma, salvare e aprire programma, provocare validazione e verificare input conservati, copia/riordino e pubblicazione di aggiornamento senza mutare storico. Verificare campi nativi, lista docenti e filtro/conteggio, banca domande con duplicazione/rifiuto eliminazione in uso, dashboard/sidebar, Opzioni tradotte IT/EN, ACL, Atum e viewport. Collaudo manuale pendente; nessun esito nuovo attribuito.

## SCR-01/02/03 — catalogo, categorie e scheda corso (PR #1279)

- AC-85: creare corsi pubblicati con promozione pubblica e con livello catalogo riservato, in categorie pubbliche/restritte e lingue IT/EN. Da guest e da utente autorizzato ripetere ricerca esatta, filtri combinati, ordinamenti, paginazione, cronologia browser, SEF e non-SEF; i corsi riservati non devono comparire nelle card, conteggi o opzioni. Revocare e ripristinare il livello di un antenato; verificare catalogo, categoria e URL diretto senza sessione nuova.
- AC-60/85: da amministratore ispezionare un ramo con corsi diretti e annidati, provare ricollocazione, riesame obsoleto anche a parità di conteggio e destinazioni non autorizzate. La cancellazione nativa deve rifiutare i riferimenti residui; dopo ricollocazione e gestione dei figli deve riuscire senza eliminare storico didattico. Verificare anche spostamento di categoria sotto un antenato ristretto e ritorno.
- AC-40/41/42: aprire scheda pubblica con docenti, programma e regole; provare guest, discente autorizzato, richiesta pendente, ripresa e accesso revocato. Controllare soltanto anteprime esplicite Testo/Documento, nessun URL privato, meta social pubblici e comportamento responsive. Nessun esito manuale dichiarato; verifica ambientale e override separati.

## ISC-01/02/04 — iscrizioni e precedenza degli accessi (PR #1276)

- AC-40/55: con livello autorizzato usare Inizia due volte; verificare una sola iscrizione. Con operatore di corso provare anteprima/conferma manuale, capienza, duplicati e preassegnazione senza gruppi. Revocare il livello fra anteprima e conferma; nessuna ammissione implicita.
- In modalità approval inviare richiesta; cambiare modalità in auto o explicit con richiesta ancora pendente. Scheda e catalogo mostrano attesa, nessuna ammissione automatica/manuale/preassegnazione o conferma obsoleta; nessuna notifica o ricevuta aggiuntiva. Ripristinare approval e decidere esplicitamente; il destinatario deve ancora avere accesso.
- AC-11/51: sospendere, riattivare, cancellare un'iscrizione non completata e senza quiz aperti; verificare che scadenza, conclusione, storico e gruppi Joomla restino distinti. Ripetere conferma; nessun evento duplicato.
- AC-02/60: negare il livello del corso o della lingua contenuto e provare aula diretta, ripresa e completamento; nessuna esposizione di contenuto o modifica progressi. Ripristinare accesso e verificare versione/parent e prerequisiti; anteprime pubbliche Testo/Documento non creano iscrizioni, progressi o attestati. Ripetere IT/EN. Esiti manuali preesistenti ISC-01 conservati; nessun nuovo esito attribuito.

## STA-01/02/03 — scadenze e precedenza delle autorizzazioni (PR #1275)

- AC-06/51: iniziare un quiz a tempo, leggere scadenza UTC e timer, cambiare fuso utente e ripetere ai cambi d'ora legale; l'istante assegnato e l'esito scaduto non cambiano. Applicare una proroga autorizzata, verificare audit e nuova scadenza.
- AC-51: durante un tentativo chiudere separatamente le finestre di iscrizione, edizione, lezione, pubblicazione e calendario corso. Verificare che il timer assegnato resti invariato, che una nuova partenza sia negata e che la deroga temporale non si estenda a quiz senza timer; prolungare una finestra dopo l'avvio di un quiz senza timer e verificare che la chiusura originaria rimanga vincolante.
- AC-51/59: revocare il livello d'accesso o sospendere il corso mentre il quiz è aperto; l'aula e le richieste quiz devono rispettare l'autorizzazione corrente, le nuove risposte devono essere negate e quelle già autorizzate preservate. Verificare messaggi distinti per revoca, corso sospeso, finestra chiusa e timer esaurito, in IT/EN. Nessun esito manuale dichiarato.

## MAT-06/07/08 — ciclo materiali e riconciliazione software (PR #1273)

- AC-102/120/125: pubblicare una versione, creare una nuova bozza e sostituire/rimuovere un collegamento; pubblicare la nuova versione. Lo studente già iscritto deve continuare a scaricare i byte storici. Eseguire Scheduler con asset orfani scaduti e asset storici ancora referenziati; eliminare solo gli orfani. Ripetere dopo upgrade; verificare backup/ripristino con la policy del sito.
- AC-102/89: aprire PDF, scaricare materiali extra di entrambi gli ambiti, riprendere Range e ripetere HEAD; percentuale, attività e sessioni di apprendimento non devono cambiare. Un documento obbligatorio si completa solo con la regola della lezione. Verificare separatamente finalità e retention dei log dell'hosting.
- AC-100/93: da editor con permesso materiali cambiare titolo, descrizione, stato, ordine e date in una bozza; svuotare uno o entrambi gli estremi, verificare campo assente e rifiuto di un intervallo invertito. Sostituire il file lasciando vuote le date; nessuna finestra residua. Verificare immutabilità della versione pubblicata e CSS/override nativi in aula/scheda corso, senza accessi diretti al filesystem. Ripetere su hosting supportato e con scanner configurato.
- MAT-01–04: restano i collaudi manuali e ambientali indicati nei rispettivi scenari; nessun esito dichiarato. MAT-05: consegna PHP protetta a blocchi approvata; nessuna delega web server/storage nel perimetro 1.0.0. Restano da verificare prestazioni, limiti e configurazione del server reale.

## MAT-04/05 — accesso e consegna materiali (PR #1272)

- AC-101: pubblicare due campioni espliciti, uno di corso e uno di lezione Testo/Documento. Provare gli URL GET/HEAD/Range con ID di ambito scambiati, materiali privati, fuori finestra e versioni non correnti; nessun byte protetto deve essere restituito. Revocare il catalogo e ripetere.
- Studente autorizzato: aprire un PDF inline e scaricare un allegato normale; tentare inline di un formato non ammesso. Ripetere dopo revoca del livello Joomla e con un altro account. Nessuna lettura attribuisce progresso.
- Su hosting Apache/LiteSpeed: verificare trasferimento vicino al limite effettivo, ripresa Range, If-Range corrente e obsoleto, HEAD senza corpo, integrità dei byte, MIME, Content-Disposition, nosniff e cache privata. Verificare anche storage non accessibile direttamente. La fixture HTTP multiblocco non prova soglie reali o prestazioni del server; non è possibile revocare copie scaricate.

## LIFE/LES — riconciliazione conclusiva del perimetro software

- Con il plugin di sistema JD Learn attivo, provare la cancellazione nativa di una categoria cestinata che contiene record diretti o record nelle sottocategorie: nessuna modifica a categorie, associazioni, ACL e storico. Ricollocare esplicitamente le dipendenze; eliminare una categoria vuota.
- Cambiare nome/email di uno studente e il profilo docente; gli attestati già emessi conservano testo, codice e data. Il nuovo account con email riutilizzata non eredita lo storico. Provare richieste privacy con e senza impedimenti e verificare accesso successivo.
- LES-01–04: eseguire il collaudo dei tipi di lezione e dei due ambiti materiali; verificare i filtri in presenza di plugin aggiuntivi, hosting/proxy e limiti reali di provider/CDN. Nessuna capacità illimitata implicita.

## LIFE-02/03/09 — collaudi del lotto

- AC-54/121/125: ricollocare esplicitamente un corso da una categoria con dipendenze; confrontare asset ACL, permessi ereditati, revisione, iscrizioni e versione attiva. Provare collisione di alias, assenza del permesso di creazione nella destinazione e rollback. Tentare eliminazione nativa prima e dopo ricollocazione, anche per categorie annidate.
- AC-54: rinominare account e modificare email; verificare storico e attestati già emessi. Eliminare e ricreare l'account con la stessa email: nessun riallaccio automatico. Provare archivio/ripristino con richiesta diretta obsoleta o non autorizzata.
- AC-63: con una richiesta privacy Joomla autorizzata, verificare blocco in presenza di dipendenze di conservazione, dissociazione dell'utente, timestamp e negazione dell'accesso successivo. Ripetere la rimozione; verificare idempotenza e assenza di alterazioni di altri utenti. Conservazione, export e backup secondo la policy del titolare. Verificare che un blocco di conservazione non produca dissociazioni parziali, neppure dopo una nuova richiesta.

## LES-02/03/04 — collaudi conclusivi software

- AC-66/95: provare link innocui, parametri sensibili annidati, frammenti, attributi quotati e duplicati; nessuna destinazione con credenziali deve essere emessa.
- AC-02/67: consegna managed autorizzata, accesso diretto anonimo GET/HEAD/Range negato; cambiare temporaneamente configurazione e verificare errore sicuro e recupero dopo il ripristino. Non spostare file in chiaro nella directory managed.
- AC-36/91: rifiuto della radice MP4 assente/pubblica e upload oltre limite senza mutare sorgente/versione; ripristinare la configurazione e verificare la consegna. Capacità CDN e configurazione hosting restano prove operative reali.

## EDGE-12/13/14 — collaudi candidati

- AC-28/29: aprire e rinnovare un video Stream protetto; verificare scadenza, revoca, dominio/origine e download negati. Disabilitare il provider; nessun fallback, completamento manuale o avanzamento implicito. Ripristinare la configurazione senza perdere lo storico.
- AC-40/55: creare un account, iscriverlo, registrare progresso, eliminarlo e ricrearlo con la stessa email. Il nuovo ID non vede lo storico precedente; nuova iscrizione con progresso zero. Una ricevuta precedente non può essere trasferita.
- AC-84: su un sito di prova rimuovere un livello di accesso usato dal corso; accesso negato anche agli iscritti e diagnostica visibile. Riparare il riferimento. Verificare che un modello attestato referenziato non sia eliminabile e che l'upgrade conservi documenti, ACL, override e modelli email personalizzati.

## EDGE-09/11 — regressioni candidate

- AC-82: cestinare un corso con iscritti e ripristinarlo; verificare stato Bozza, ammissioni ed erogazione chiuse, dipendenze e versioni conservate. Ripubblicare solo dopo i normali controlli e riaprire esplicitamente le leve.
- AC-71/119/120/125: salvare una revisione editoriale con un campo personalizzato, modificare valore e definizione, ripristinare la revisione; verificare valore ripristinato, definizione corrente invariata, versioni e iscrizioni immutate. Provare gli URL storici con account autorizzato e dopo revoca; verificare assenza di indicizzazione autonoma.

## EDGE-05/08 — chiusura software candidata 0.70.9-dev

Automatico: `tests/quiz-player.mjs` (ACK illeggibile e retry identico, diniego HTTP non JSON, redirect di sessione, quiz senza timer a risposte immutate, arresto dei nuovi invii dopo revoca); `tests/joomla-quiz-attempts.php`, `tests/quiz-attempts-http.py` (proprietà, revoca, conservazione risposte, timer, grace didattica, CAS/replay e concorrenza); `tests/joomla-video.php`, `tests/video-player.mjs` (unione intervalli, resume, replay/budget temporale, offline). CI candidata completa.

Collaudo manuale Joomla: In attesa. AC-59: perdere livello o bloccare account durante quiz con e senza timer, anche a risposte immutate; confermare diniego e nessuna nuova trasmissione; risposte già salvate conservate; scadenza server chiude solo i tentativi con timer; ripristino richiede ricaricamento. Distinguere scadenza didattica da revoca. AC-81: due schede/dispositivi sullo stesso quiz, salvataggi concorrenti, conflitto e consegna; interrompere la rete durante salvataggio/consegna, ripristinarla e verificare stesso tentativo e nessun doppio accredito; ripetere su video con intervalli sovrapposti, replay, seek e posizione di ripresa più recente. Nessuna garanzia di persistenza dell'ultimo tratto non confermato dopo chiusura/crash e nessuna certificazione di presenza. Nessun esito manuale anticipato.

## EDGE-01/02 — chiusura software candidata 0.70.8-dev

Automatico: `tests/joomla-learning.php`, `tests/learning-http.py`, `tests/joomla-dashboard.php` (proprietà, revoca, corso/categoria, prerequisiti, certificato con account bloccato); `tests/joomla-publication.php` (anteprima pubblica, identificativi malformati, nessuna mutazione di iscrizioni, progressi, sessioni, tentativi e attestati); `tests/materials-http.py` (allegati esplicitamente pubblici, scope corso/versione, download autorizzato); `tests/joomla-teaching-rules.php` (consultazione senza credito e video senza telemetria di progresso).

Collaudo manuale Joomla: In attesa. AC-60/61: studente iscritto/estraneo, categorie ascendenti pubblicate e livelli, accesso promozionale distinto da quello didattico, prerequisiti, finestre, link diretto e account bloccato con attestato preesistente. AC-78: anteprima Testo/Documento abilitata e selezionata, ID errato/estraneo, pubblicabilità autonoma dei materiali, nessuna iscrizione o progresso/tentativo/attestato per anteprima anonima; anteprima editoriale per autore autorizzato; consultazione iscritta senza percentuale e attestato, video senza durata/telemetria di progresso. Il corso senza obblighi è pubblicabile solo dichiarando consultazione. Nessun esito manuale anticipato.

## SIC-01/02 — chiusura software candidata 0.70.7-dev

Automatico: `tests/material-policy.php` verifica ZIP con link e FIFO respinti; `tests/materials-http.py` verifica ID non canonici, rifiuto GET/HEAD/Range, proprietario estraneo e download valido. Le suite SEC-P1, HTTP core e SEC-P5 restano obbligatorie nella CI completa.

Collaudo manuale Joomla: In attesa. AC-02/49/67/95: con studenti distinti, docente/editor e amministratore autorizzato verificare accessi al proprio materiale e diniego su altri corsi/iscrizioni e ruoli senza permesso; verificare ID malformato, POST senza token, GET/HEAD/Range. Caricare ZIP regolare, con traversal, link e file speciale: i non validi non devono produrre asset fruibili. Provare storage managed cifrato e root privata esterna, rifiuto root pubblica, scanner obbligatorio clean/infected/unavailable e assenza di accesso statico. Verificare su hosting reale, senza dati personali, patch Joomla/PHP, webserver, file legacy e revisione indipendente. Nessuna certificazione ASVS implicita.

## NOT-01/02 — notifiche operative e fallimento definitivo (0.70.6-dev)

Automatico: `tests/joomla-smoke.php` usa il dispatcher Scheduler nativo con trasporto controllato: backoff, successo del retry, replay, quinto errore definitivo con redazione di nome, recapito e payload, chiave evento invariata, record sending incerto e retry futuri preservati. CI candidata.

Collaudo Joomla/SMTP: In attesa. Con account IT/EN verificare iscrizione, approvazione/rifiuto, promemoria scadenza, completamento via quiz e disponibilità attestato; modificare un template Joomla e verificare preferenze globali/per corso e assenza di invio promozionale implicito. Su ambiente isolato rendere indisponibile il mailer, verificare completamento e download attestato, ripristinare il trasporto prima dell’ultimo tentativo e verificare una sola consegna. Per un’altra notifica esaurire i cinque tentativi: in Coda email resta lo stato fallito e il diagnostico generico, senza recapito/payload, e il task non la riprende. Verificare che un errore template correggibile mantenga il percorso di retry manuale già autorizzato; un sending incerto richiede riconciliazione esplicita, non un reinvio cieco. Operatore senza jlms.audit.view: accesso negato. Registrare esiti e retention approvata dal titolare separatamente.

## CERT-H — anteprima e accodamento del recupero attestati

Verifica automatica: la suite dashboard HTTP controlla che gli amministratori autorizzati vedano la sezione di recupero, il modulo POST di anteprima e il token CSRF. La matrice PHP esegue i job persistiti e i controlli di scope/revisione, idempotenza, lease e retry. CI completa verde #47230042004 (PHP 8.3/MySQL 8.4 e PHP 8.4/MariaDB 10.6); gate CSV #47228909053.

Collaudo manuale Joomla: In attesa. In Diagnostica, selezionare modalità e intervallo, inserire una motivazione, verificare conteggio/intervallo/modalità prima della conferma. Provare anteprima scaduta, CSRF mancante, accesso senza ACL e refresh dello stato paginato. Accodare un job con Scheduler attivo e verificare avanzamento, retry/ripresa, revoca di documento durante l’esecuzione e invarianti di seriale, audit e asset.

## CORE-11 — preview pubblica delle lezioni e content plugin

Verifica automatica conclusiva in PR CORE-10/11: la matrice copre corso, docente, categoria, percorso, preview pubblica, corpo/trascrizioni/campi Editor in aula. Test Joomla per le singole viste/modelli e gate statico sull’ordine autorizzazione → dispatch. Accettazione manuale ancora in attesa.

Verifica automatica: tests/joomla-publication.php esegue il modello della preview su un corso pubblicato con lezione testuale esplicitamente selezionata. Il plugin di prova modifica il markup: il contenuto sicuro deve restare formattato e lo script deve essere rimosso. L’evento riceve solo id, text, catid, language e title; una lezione inesistente deve essere respinta prima del dispatch.

Collaudo manuale Joomla: In attesa. Con un corso pubblicato che ammette la preview di una lezione testuale, aprire la preview da ospite e verificare il rendering dei plugin content attivi e la rimozione del markup non consentito. Ripetere con una lezione non selezionata o non disponibile: deve essere negata senza eseguire plugin content. Il collaudo con plugin installati e ruoli reali resta aperto.

## CORE-11 — viste pubbliche corso e docente (PR #1150)

**Verifica automatica:** `tests/joomla-publication.php` esegue la vista pubblica di un corso pubblicato con un plugin content di prova; `tests/joomla-teachers.php` esegue la vista profilo docente. Entrambe verificano trasformazione del testo sicuro e rimozione del markup script/iframe introdotto dal plugin.

**Collaudo manuale Joomla: In attesa.** Aprire una scheda corso pubblica e un profilo docente con i plugin content effettivamente installati. Verificare che descrizione, biografia e campi Editor siano elaborati una sola volta e che script, iframe, handler ed URL attivi non compaiano nella resa.

---

## CORE-11 — descrizione pubblica dei percorsi formativi (CORE-11-pathway-content)

**Collaudo manuale Joomla: In attesa.** Abilitare un content plugin di prova che formatti un marcatore sicuro e aggiunga markup attivo; aprire un percorso formativo pubblicato e accessibile e verificare che la formattazione sicura compaia, mentre script, iframe e handler restino rimossi. Ripetere con lingua/accesso/categoria non visibili e verificare che il percorso non sia esposto. Provare inoltre la descrizione SEO e l'accesso autenticato.

## CORE-11 — plugin di contenuto nel corpo della lezione in aula (PR #1118)

**Collaudo manuale Joomla: In attesa.** Abilitare un plugin `content` di prova che aggiunga una marcatura innocua e, separatamente, markup attivo. Con un account iscritto, aprire una lezione disponibile: la marcatura deve comparire una volta sola, mentre script, iframe e handler devono essere rimossi. Verificare che il plugin non riceva identificativi d'iscrizione o dati dello studente. Provare poi una lezione bloccata da prerequisito e una non ancora disponibile per calendario: il contenuto non deve essere inoltrato né esposto. Ripetere con un ospite e con un account senza iscrizione: l'accesso all'aula deve essere negato prima del dispatch.

### Trascrizioni audio e video — PR #1127

**Collaudo manuale Joomla: In attesa.** Con il plugin di prova attivo e un iscritto autorizzato, verificare che un marcatore nella trascrizione video e uno nella trascrizione audio vengano trasformati nell'aula. Aggiungere dal plugin uno script o altro markup non consentito e verificare che venga rimosso. Ripetere con lezione bloccata da calendario/prerequisito: nessun corpo o transcript deve arrivare al plugin. Verificare che il soggetto dell'evento non contenga dati d'iscrizione o dello studente.

## CORE-13 — breadcrumb della scheda docente (PR candidata)

**Collaudo manuale Joomla: In attesa.** Aprire un profilo docente da una scheda corso o da un elenco: il breadcrumb deve terminare con il titolo del docente. Aprire poi lo stesso profilo tramite una voce menu diretta configurata con il docente selezionato: il titolo non deve comparire due volte. Ripetere con il menu in italiano e inglese e con URL SEF attivi, quindi verificare che il profilo resti accessibile anche via URL diretto. Annotare voce menu, lingua, URL e breadcrumb risultante.

---

## CORE-11 — plugin di contenuto nella descrizione pubblica delle categorie (PR candidata)

**Collaudo manuale Joomla: In attesa.** Configurare un plugin `content` che aggiunga una marcatura innocua al testo ricevuto. Aprire una categoria pubblica da ospite e verificare che la descrizione venga elaborata una sola volta nel contesto `com_jlms.category`, mantenendo titolo e lingua corretti. Provare input con script, handler inline e iframe: nessun markup attivo deve sopravvivere. Aprire poi una categoria non pubblica come utente autorizzato e verificare che il contenuto resti visibile secondo ACL senza invocare il plugin. Verificare SEO description e layout mobile.

---

## CORE-16 — storico del profilo docente e tag nativi (PR #1091)

**Collaudo manuale Joomla: In attesa.** In un sito di test con cronologia contenuti abilitata, aprire un docente associato a un corso pubblicato. Aggiungere un tag Joomla, salvare e creare una seconda revisione rimuovendo il tag e modificando la biografia. Dal pannello Versioni ripristinare la prima revisione: il titolo/biografia e il tag devono tornare ai valori salvati; la revisione corrente deve avanzare. Verificare che la versione didattica assegnata al corso mantenga contenuto, hash e data originali. Ripetere con cronologia disabilitata e confermare che il salvataggio resti possibile senza voci Versioni. Annotare versione Joomla, ruolo, lingua, corso/versione assegnata e risultato.

**Verifica automatica:** `tests/joomla-teachers.php` controlla snapshot taggato/vuoto, ripristino tramite il modello Joomla e immutabilità della versione assegnata; la suite è eseguita dalla CI su sito disposable.

---

## CORE-20 — ordinamento del registro iscritti (PR candidata)

**Collaudo manuale Joomla: In attesa.** Aprire il registro iscritti di un corso e ordinare per studente, versione, stato, progresso e attività, verificando il verso crescente/decrescente e l’ordine stabile quando i valori coincidono. Applicare prima ricerca, stato e versione, quindi cambiare ordinamento: i filtri devono restare attivi e la lista ripartire dalla prima pagina. Verificare anche il comportamento con lista vuota e con un ordinamento non valido, che deve essere rifiutato senza mostrare risultati non filtrati.

---

## CORE-20 — filtri e ordinamento della lista Docenti (PR #1105)

**Collaudo manuale Joomla: In attesa.** In **JD Learn → Docenti**, filtrare per autore del profilo e verificare che compaiano solo i profili creati dall’utente selezionato. Ordinare il numero di corsi assegnati in entrambi i versi e verificare che i conteggi corrispondano ai corsi visibili all’operatore. Combinare autore, stato, lingua e ricerca; provare reset, paginazione e lista vuota. Con un ruolo che non gestisce tutti i docenti, verificare che le opzioni autore non rivelino profili fuori dal proprio ambito. Registrare versione Joomla, ruolo e risultati osservati.

---

## CORE-20 — ricerca e filtri dell’elenco Percorsi (PR #1088)

**Collaudo manuale Joomla: In attesa.** Nell’amministrazione aprire JD Learn → Percorsi. Verificare ricerca per titolo, alias e ID; filtri categoria, livello di accesso, lingua e cestino; ordinamento per titolo, categoria, stato, accesso, lingua e revisione; paginazione e limite righe. Provare combinazioni di filtri, pulizia della ricerca, risultati vuoti e ritorno da una modifica o da una transizione toolbar. Con un operatore autorizzato verificare che le azioni toolbar esistenti continuino a operare sui soli elementi selezionati. Registrare versione Joomla, ruolo, lingua, combinazione e risultato osservato.

---

## DOC-03 — illustrazioni accessibili di catalogo, aula e profilo docente (PR #1082)

**Verifica automatica:** la CI esegue `tests/doc03-accessible-illustrations.py` tramite `tools/check.py`; controlla i quattro SVG, semantica immagine, titolo/descrizione ARIA, link alle guide e testi alternativi.

**Collaudo manuale Joomla: In attesa.** Su un pacchetto installato confrontare ogni illustrazione con la vista corrispondente; verificare ordine dei contenuti, etichette e comandi visibili per uno studente e un docente autenticati. Provare la lettura con screen reader o funzione equivalente e accertare che l’alternativa testuale descriva struttura e azioni. Segnalare ogni differenza, senza usare esempi fittizi come prova del comportamento runtime. Registrare build, lingua, ruolo, viewport, risultato e riferimento visivo. Le illustrazioni sono schematiche e non costituiscono screenshot di un sito reale.

---

## SECDEV-02 — Verifica formale 23 servizi Joomla e collaudi residui (26/11/2026 · PR #1057)

**Criterio tecnico con evidenza:** `SECDEV-02/criterion_04` è verificato dal registro delle 23 decisioni Joomla e dal nuovo gate `tests/secdev02-core-decision-signoff.py` con fixture negative. Non introduce nuove funzionalità nel componente e non sostituisce la revisione degli altri criteri.

**Sviluppo/CI ancora da completare (snapshot precedente, 26/11/2026):** 15 criteri CORE richiedevano la verifica delle combinazioni descritte in `docs/SECDEV_02_IMPLEMENTATION_CLOSEOUT_2026-11-26.md`. La riconciliazione del 7/12 chiude il residuo software di CORE-10 e CORE-11; l’accettazione Joomla resta separata e pendente nei casi sopra.

**Collaudo manuale Joomla: In attesa.** Per i 6 criteri esterni (`CORE-02, CORE-08, CORE-12, CORE-18, CORE-22, CORE-23`) eseguire test con MFA/IdP, policy di conservazione, provider media, SMTP, host updater/backup/restore e plugin consumer reali. Verificare inoltre sul sito ACL per-record, checkout concorrente, menu e lingua, Finder, tutte le viste private/sessioni/cache e User Actions Log. Registrare data, ambiente, versione Joomla, account/ruolo, precondizioni e risultato di ogni prova; non compilare "Eseguito" senza esito osservato.

**Decisione di rilascio:** SECDEV-02 resta Parziale. Il gate `tests/secdev02-closure-readiness.py --require-complete` deve continuare a bloccare qualsiasi promozione complessiva priva di prove.

## SECDEV-02 / CORE-01, CORE-03, CORE-07 — Gerarchie, revoche ACL e menu IT/EN (26/11/2026)

**Evidenza automatica candidata:** `tests/joomla-categories.php` crea una gerarchia pubblica di tre livelli con categorie native, controlla l'ordine degli antenati e verifica che restrizioni di accesso, stato o lingua sul genitore rendano inaccessibili anche i nipoti. Una ricollocazione nativa sotto una categoria limitata e il successivo ripristino devono rispettare immediatamente la gerarchia. Sul corso pubblicato viene esercitata la revoca/ripristino nella medesima applicazione attraverso quattro proiezioni: URL del corso, disponibilità alla didattica per iscritti, scelta categoria del catalogo e categoria discendente, senza cache di visibilità stantia. Il test verifica inoltre i record di menu Joomla per elenco categorie e dettaglio categoria in italiano e inglese, lingua, accesso, pubblicazione e destinazione esatta.

**Verifica HTTP candidata:** `tests/categories-http.py` esegue entrambe le modalità SEF con menu selezionato mediante `Itemid`. Una revoca del genitore deve rendere inaccessibili sia la voce di dettaglio sia l'URL diretto del corso, mentre il ripristino deve consentire di aprire nuovamente la voce senza cambiare sessione. Restano i test preesistenti su lingua associata, fallback e gerarchia.

**Collaudo manuale Joomla: In attesa.** Con tre livelli di categorie e una combinazione di pubblicazione, lingua, ordinamento e livelli ACL verificare catalogo, aula e link diretti, inclusi utenti già iscritti. Revocare realmente ruoli/gruppi nella stessa sessione e verificare iscrizione, area personale e aula. Collaudare le voci menu italiane e inglesi con associazioni, breadcrumb, URL SEF e non SEF, alias modificati, ruolo guest e login; annotare separatamente i casi da correggere.

**Criteri non promossi automaticamente:** il test di revoca dei livelli sui contenuti non dimostra ancora tutte le permutazioni della revoca gruppi Joomla o dei menu di ogni vista; SECDEV-02 rimane Parziale fino al completamento della parte implementativa e della relativa prova, con accettazione manuale distinta.

## SECDEV-02 / CORE-16 e CORE-20 — Checkout, storico e filtri admin (26/11/2026)

**Verifiche automatiche candidate:** `tests/joomla-courses-ui.php` introduce un editor concorrente che blocca il corso pubblicato mediante checkout nativo: una transizione verso il cestino deve essere respinta, senza alterare stato, revisione o puntatore della versione didattica assegnata. Si verifica inoltre che lo snapshot pubblicato (stato, hash, data) e il numero di revisioni native `#__history` non cambino. Per CORE-20 vengono esercitati sette filtri di lista amministrativa con input invalidi (pubblicazione, categoria, autore, docente, accesso, lingua, checkout); ciascun filtro deve restituire zero record e totale zero, e dopo il reset devono riapparire esattamente i tre record autorizzati. È prova di regressione sul modello nativo, non accettazione HTTP integrale.

**Collaudo manuale Joomla: In attesa.** Da due sessioni editor contemporanee provare checkout, modifica, revisione e ripristino storico su corso, lezione, docente e percorso, verificando che le versioni didattiche già assegnate non cambino. Sulle liste amministrative verificare toolbar per ruoli diversi, Search Tools e filtri combinati, paginazione, batch, messaggi d'errore, recupero dei dati dopo validazione fallita e accesso a record non autorizzati. Documentare gli esiti separatamente dalla CI.

**Test manuale aggiunto — PR #1087, CORE-20:** nella lista Corsi cercare e selezionare categoria, livello di accesso, autore e docente con i controlli Joomla; verificare filtro, combinazioni, reset e paginazione. Nel form corso cercare e assegnare due o più docenti, salvare, riaprire e verificare i valori selezionati. Controllare uso da tastiera, nome/descrizione accessibile e resa mobile/desktop. **Stato: in attesa del merge e del pacchetto CI; non eseguito.**

## SECDEV-02 / CORE-13 e CORE-15 — Router editoriali e transizioni massime (26/11/2026)

**Evidenza automatica candidata:** `tests/joomla-pathways.php` esegue direttamente il decoder nativo del router per sette viste editoriali (corso, categoria, percorso, docente, modifica docente, aula, quiz), verificando ID semplici, ID con alias, alias storici, zeri iniziali e rifiuto di segmenti non validi, con query string o troppo grandi. La stessa fixture verifica sei batch non validi di transizioni sui percorsi (vuoto, duplicato, ID stringa/zero, oltre 100 record, stato non supportato), preservando stati, revisioni e ordine delle associazioni ai corsi. Si aggiunge ai test già presenti su permessi per-record e checkout concorrente. L'esito resta da attestare sulla CI finale.

**Collaudo manuale Joomla: In attesa.** Eseguire URL diretti e breadcrumb di corso, docente e percorso con SEF attivo/disattivo, lingua IT/EN, alias modificati e menu associati. Verificare separatamente transizioni singole e massive su percorsi, lezioni e docenti con due editor e checkout/ACL distinti; un solo record negato non deve causare aggiornamenti parziali. Non confondere evidenza CI e accettazione del sito.

## CORE-09 — Tag Joomla nativi sui percorsi (PR #1081 candidata)

**Stato:** collaudo manuale In attesa; CI candidata da completare. Crea un tag Joomla pubblicato, assegnalo a un percorso, salva e ricarica la scheda. Verifica che la selezione si ripristini, che la rimozione elimini soltanto il collegamento del percorso, che il riassegnamento funzioni e che il contenuto tag/UCM sia registrato con il contesto `com_jlms.pathway`. Controlla inoltre visibilità della scheda in base a ACL e lingua prima di accettare l'accesso dalla ricerca per tag.

## SECDEV-02 / CORE-10 e CORE-11 — Campi multilingua e content plugin (26/11/2026)

**Prova automatica candidata:** `tests/joomla-course-fields.php` crea due campi `com_jlms.course` nei cataloghi di lingua `en-GB` e `it-IT` attraverso il modello nativo Joomla, richiede la preparazione dei valori per entrambe le lingue e verifica che non compaiano campi della lingua opposta. Sul content plugin verifica la sanitizzazione prima della ricezione dell'evento e dopo la modifica, impedendo script, handler inline e URL attivi. Un oggetto sorgente con ID diverso da quello autorizzato deve essere respinto prima del dispatch. Restano le prove esistenti su campi docente e contenuti pubblici; la CI deve attestare il risultato sull'HEAD.

**Collaudo manuale Joomla: In attesa.** Creare campi per corsi, docenti e lezioni con lingue, gruppi di accesso e stati diversi. Controllare guest/studente/docente, override template IT/EN, plugin editor/content installati e la mancata esposizione di lezioni o dati privati agli eventi pubblici. Verificare che nessun HTML attivo venga persistito o visualizzato. Registrare separatamente i risultati di sito, senza equipararli alla CI.

## SECDEV-02 / CORE-06 — Chiavi lingua concatenate staticamente (26/11/2026)

**Verifica automatica candidata:** `tests/secdev02-core06-runtime-keys.py` riconosce anche le chiavi Joomla `Text::_`/`sprintf`/`plural`/`script` costruite esclusivamente concatenando frammenti PHP letterali, e le verifica contro i cataloghi IT/EN del client corretto. Fixture negative provano una chiave composta assente e una concatenazione dipendente da variabile che non deve essere presentata come copertura statica. Gli usi realmente dinamici restano esplicitamente fuori dalla certificazione. L'esito va acquisito sul commit finale della CI.

**Collaudo manuale Joomla: In attesa.** Verificare IT/EN con override di lingua, messaggi di errore e notifiche nei ruoli guest/docente/amministratore; controllare anche modelli email personalizzati e provider reali. Non promuovere il criterio per la sola copertura statica.

## SECDEV-02 / CORE-04 — Tentativi di modifica forgiata del docente (26/11/2026)

**Verifica automatica candidata:** `tests/joomla-teachers.php` prova separatamente la modifica illecita di account collegato, categoria, pubblicazione, livello d'accesso, lingua e tag con un utente autenticato privo dei privilegi editoriali. Per ciascun tentativo l'intero stato persistito del docente e la mappa nativa Joomla dei tag devono restare identici; il modello viene poi riportato all'utente editor autorizzato. Questo amplia la regressione sull'identità corrente senza attestare l'accettazione di CORE-04.

**Collaudo manuale Joomla: In attesa.** Con due account reali (docente collegato al proprio profilo e operatore delegato), verificare che la modifica dei campi consentiti sia possibile e che richieste modificate per account collegato, categoria, pubblicazione, accesso, lingua e tag non producano modifiche involontarie. Provare anche checkout e storicizzazione, senza attribuire alla CI il collaudo del sito.

## SECDEV-02 / CORE-04 — Limiti delle operazioni massive docenti (26/11/2026)

**Evidenza automatica candidata:** `tests/joomla-teachers.php` estende il test nativo Joomla con selezione vuota, ID duplicati, ID in formato stringa, ID zero, batch di 101 elementi e transizione non ammessa. Ogni rifiuto deve conservare stato e revisione di entrambi i docenti. La suite verifica già separatamente checkout concorrente, utente non autorizzato, record assente e rollback. Il test è da confermare nella CI del commit finale.

**Collaudo manuale Joomla: In attesa.** Selezionare due docenti con stati differenti e ripetere le operazioni massive con ruoli delegati e checkout concorrente. Verificare che le richieste alterate o fuori limite non cambino alcun record, le relazioni con corsi o gli storici. Non considerare il controllo automatico un'accettazione manuale di CORE-04.

## LCM-03 — Cancellazione dei percorsi con riferimenti di estensioni terze dichiarati (PR #956)

**Evidenza automatica:** [CI #45065520029](https://github.com/jeckodevelopment/jd_learn/actions/runs/45065520029), 4/4 superati su PHP 8.3/MySQL 8.4, PHP 8.4/MariaDB 10.6 e Chromium; test `tests/joomla-pathways.php` con una tabella esterna collegata mediante FK `ON DELETE CASCADE`. La cancellazione di un percorso cestinato con un record esterno deve fallire, conservando percorso e record. Una volta rimossa la dipendenza, è consentita soltanto la purga del percorso vuoto e autorizzato.

**Collaudo manuale: Non eseguita.** Verificare su Joomla di prova ACL, CSRF, checkout e ripristino, utilizzo di un corso da più percorsi, estensioni che dichiarano una FK e integrità degli storici. Le integrazioni senza FK, con relazioni opache o fuori database richiedono audit dedicato e non sono automaticamente coperte. Non confondere il risultato della CI con l'accettazione funzionale.

**CAT-02 — calendario malformato dell'anteprima (collaudo Joomla manuale pendente):** verificare che l'anteprima testuale consentita si apra per lezione disponibile; con dati di disponibilità storici non validi la richiesta diretta deve restituire 404 senza dettagli tecnici né contenuto, mentre il programma pubblico non offre il collegamento; ripristinata una pianificazione valida, l'anteprima torna accessibile. Eseguire con ospite e account autorizzato; test automatico Joomla in `tests/joomla-publication.php`.

**CAT-02 — anteprime pubbliche nella scheda corso (PR #893, collaudo manuale pendente):** su corso pubblicato con anteprime abilitate, verificare che una lezione testuale disponibile e marcata `preview` mostri il collegamento e sia apribile; una lezione video/audio marcata `preview` non mostri il collegamento e che l'URL diretto venga negato; nessun collegamento per flag o opzione disabilitati. Controllare guest, utenti autenticati e regressioni iscrizione/ripresa. Verifica automatica contrattuale: `python3 tests/cat02-public-preview-contract.py` nella CI. Questo intervento non completa CAT-02 né modifica l'accettazione Joomla.

## LES-02 — filtro HTML dei campi pubblici percorso e docente (21/11/2026)

**Automatico:** `tests/joomla-pathways.php` e `tests/joomla-teachers.php` salvano descrizioni/biografie con `<script>`, `<iframe>`, attributi `onclick` e URL `javascript:` tramite modello amministrativo, con identità ad alti privilegi; verificano che HTML attivo non sia persistito e che i tag di formattazione permessi rimangano. Il filtro specifico è condiviso con la presentazione corsi.

**Collaudo manuale Joomla: In attesa.** Con un autore e un Super User, provare a incollare script/iframe/URL attivo in descrizioni di percorso e biografie docente. Verificare che la scheda pubblica mostri solo il testo e la formattazione consentiti, senza eseguire risorse attive né incorporare iframe. Verificare lingua IT/EN e override; controllare anche editor plugin e configurazioni Joomla terze, non certificate dalla sola fixture.

## LCM-04 — profilo docente collegato ad account Joomla (21/11/2026)

**Automatico:** `tests/joomla-teachers.php` crea un profilo docente senza corsi ma con `user_id` collegato all'operatore Joomla. Dopo la cestinazione, la purga è negata; il modello lascia intatti profilo e link. Il test verifica anche che bloccare temporaneamente l'account Joomla non consenta la purga; ripristina l'account, scollega esplicitamente il solo fixture e verifica che le altre dipendenze rimangano applicate.

**Manuale Joomla: In attesa.** Creare un docente collegato a un utente Joomla senza assegnazioni ai corsi; cestinare e tentare la cancellazione definitiva. Deve essere negata anche se l'utente viene bloccato. Verificare account, permessi e profilo intatti. Scollegare volontariamente l'account, quindi verificare che la purga sia consentita soltanto in assenza di associazioni multilingua, corsi e versioni storiche.

## LCM-03 — checkout in salvataggio editoriale diretto (21/11/2026)

**Automatico:** `tests/joomla-pathways.php` simula un percorso aperto da operatore B e un salvataggio tramite `PathwayModel::save` con operatore A. Verifica diniego, titolo/stato/revisione e checkout invariati, e nessuna perdita/riordino dei corsi. Imposta poi il checkout su A e controlla che il salvataggio legittimo riesca.

**Manuale Joomla: In attesa.** Con due amministratori, aprire lo stesso percorso in modifica: il secondo non deve sovrascrivere il lavoro del primo neppure richiamando direttamente il task di salvataggio; dopo il rilascio o usando il titolare, il salvataggio con ACL e revisione corretti deve riuscire. Controllare il programma e la versione editoriale.

## LCM-03/04 — associazioni multilingua Joomla e purga (21/11/2026)

**Automatico:** `tests/joomla-pathways.php` e `tests/joomla-teachers.php` creano un'associazione nativa `#__associations` con contesto del record; verificano che la purga del percorso/docente cestinato venga bloccata e lasci intatto il record. Rimosso il solo collegamento di prova, la purga autorizzata torna disponibile.

**Manuale Joomla: In attesa.** Associare due schede in lingue diverse via sistema nativo, cestinarne una e tentare la cancellazione definitiva: deve essere negata senza modificare l'altra scheda. Scollegare le traduzioni e verificare che la purga sia consentita solo in assenza anche delle altre dipendenze. Provare ACL, storico, account docenti e corsi correlati; non attribuire accettazione manuale alla CI.

## LCM-03 — checkout Joomla, operazioni massive e purga (21/11/2026)

**Regressione automatica:** `tests/joomla-pathways.php` assegna il checkout a un secondo utente, verifica che una transizione massiva sul percorso bloccato fallisca con rollback del primo record, stato e revisione invariati; nega la purga del percorso cestinato e vuoto mentre è bloccato. Verifica successivamente che il titolare del checkout possa eseguire la transizione e che lo sblocco conservi le associazioni.

**Collaudo manuale Joomla: In attesa.** Due amministratori: il primo apre un percorso; il secondo tenta archiviazione/cestinazione/ripristino, anche in batch con un percorso libero, e cancellazione definitiva del record vuoto cestinato. Risultato atteso: operazione negata e nessuna modifica su alcun record. Dopo sblocco, l'operazione autorizzata deve riuscire. Controllare ACL, CSRF, cronologia e integrità corsi/iscrizioni.

## LCM-03 — salvataggio parziale percorsi e conservazione programma (PR #881)

**Controlli automatici:** il test Joomla `tests/joomla-pathways.php` salva un percorso con due corsi, esegue un salvataggio editoriale senza il campo `courses` e verifica che identificativi e ordinamento dei collegamenti rimangano intatti. Ripete il salvataggio con `courses=[]`, accerta lo svuotamento intenzionale e ripristina la sequenza originale per la prova di conservazione dopo upgrade. La correzione non modifica corsi, iscrizioni, progressi, attestati o autorizzazioni.

**Collaudo Joomla manuale: In attesa.** Creare un percorso con due corsi, controllare che un'operazione editoriale parziale non perda i collegamenti; verificare che la rimozione esplicita nel programma svuoti soltanto i collegamenti del percorso; aggiungere nuovamente i corsi e provare la pubblicazione, la vista frontend, le ACL, gli URL diretti e l'upgrade. Verificare separatamente la conservazione di iscrizioni e attestati storici; nessuna accettazione live attribuita.

## AUT-04 — Evidenze merge PR #863

I test automatici sono stati eseguiti in CI 4/4 verde su [run 44914115463](https://github.com/jeckodevelopment/jd_learn/actions/runs/44914115463). La mappatura esplicita è implementata nel codice. Restano collaudi manuali su backup/ripristino storico, attestati e ambiente Joomla effettivo, che NON vengono attestati da questo merge.

## AUT-04 — migrazione iscrizioni tra versioni: blocchi e invarianti (21/11/2026)

La CI esegue `tests/aut04-migration-boundary.php` nel preflight con input 0/1/99/100/999/1000/1001: un inventario di equivalenze salvate oltre 1.000 righe viene respinto con conflitto prima di costruire la mappatura (non è consentito un troncamento silenzioso). `tests/joomla-enrollment-migration.php` esercita inoltre l'ambiente Joomla usa-e-getta e verifica che un tentativo quiz aperto e un'edizione destinazione piena impediscano preview/apply e conservino il record iscrizione originale; la chiusura del tentativo/ripristino della capacità riabilita la migrazione. I mapping salvati vengono applicati solo su scelta esplicita. Si conservano i test esistenti su ACL, revoche account, snapshot, stato corso, progressi, idempotenza e aggiornamento di versione.

**Collaudo manuale separato:** provare su installazione reale i flussi di migrazione di una iscrizione, mappatura parziale, quiz aperto, capienza edizione, restore dei dati dopo upgrade, risultati e attestati. Verificare le schermate di conferma, rollback e messaggi senza attivare migrazioni involontarie.

## AUT-04 / LES-01 — Duplicazione completa dei campi personalizzati di lezione (21/11/2026)

**Regressione automatica:** `php tests/aut-les-field-copy-boundary.php` eseguito nel preflight obbligatorio. Campi nativi Joomla associati alla lezione: 0/1/999/1000 valori sono ammessi; il 1001° valore fa fallire la copia **prima di scrivere nuovi valori**, con `COM_JLMS_OUTLINE_LIMIT`, senza generare una duplicazione silenziosamente incompleta. Il servizio di duplicazione opera nella transazione del chiamante; per i dati reali Joomla provare anche rollback su copia con valori multipli, quiz, allegati e prerequisiti. Nessun collaudo manuale attribuito.

## SECDEV-07/02 — SAST offline, stile e composizione package (candidato, 21/11/2026)

- **CI:** installazione con versioni fissate Semgrep 1.186.0/Ruff 0.14.6 in venv isolato; `python3 tests/secdev07-sast.py --self-test` rifiuta PHP eval, JavaScript eval e Python eval, accetta gli equivalenti sicuri; `python3 tests/secdev07-sast.py` blocca qualsiasi finding delle regole locali e qualsiasi errore di scansione.
- **Stile:** `python3 tests/secdev07-style-gate.py --self-test` e `python3 tests/secdev07-style-gate.py --base-ref ori…98886 tokens truncated…t_error` soltanto `Manual reconciliation recorded.`. Una seconda chiamata sulla stessa riga deve fallire con 409 senza alterare l'audit. Ripetere con `retry`: destinatario mantenuto per l'invio, nota non duplicata, seconda chiamata 409. La fixture cancella sempre le righe artificiali; CI da confermare su MySQL e MariaDB.

**Collaudo manuale Joomla/SMTP:** con ambiente disposable e server SMTP di prova, predisporre messaggio bloccato in `sending` da almeno 15 minuti; verificare l'effettiva accettazione presso SMTP prima di scegliere `sent` o `retry`; tentare due richieste concorrenti distinte sulla stessa riga e verificare una sola transizione, niente doppio invio e nessun dettaglio SMTP in `last_error`/HTML. Controllare note con dati fittizi e i campi di audit, senza riportare dati personali o segreti. Manuale e concurrency HTTP **in attesa**.


### SEC-P1 — due riconciliazioni parallele su una stessa email (20/11/2026)

**CI automatica:** `tests/joomla-roster.php` avvia due processi Joomla distinti con connessioni DB indipendenti e attende `ready`; il padre crea una riga `sending` vecchia e mantiene `SELECT ... FOR UPDATE` sino al segnale di partenza dei due worker. Alla liberazione della lock, un solo `reconcile(sent)` può aggiornare la riga; l'altro riceve 409. Verificare anche stato finale `sent`, un solo campo di audit, tentativi invariati, email/payload redatti e pulizia dei record di test.

**Collaudo manuale residuale:** inviare simultaneamente due POST amministrativi reali con token valido su SMTP isolato, distinguere accettazione SMTP da stato DB, verificare nessun doppio invio e nessuna divulgazione di token o indirizzi; non riavviare invii `sending` senza conferma di mancata accettazione. Non attribuire alla fixture DB la prova di consegna SMTP; accettazione manuale ancora in attesa.

## LES-03 — radice privata su Windows e Unix (21/11/2026)

- Test automatici in `tests/run.php`: radice Unix, drive Windows con slash e backslash, rifiuto di percorsi drive-relative e relativi.
- Test Joomla **da eseguire separatamente**: su hosting Windows configurare radice privata esterna alla document root, verificare upload e download autorizzati; configurare poi una radice pubblica e verificare il rifiuto. Su Unix verificare che il precedente comportamento resti invariato.
- I test unitari non sostituiscono le verifiche di web server, proxy, permessi e topologie hosting del criterio `LES-03/public_storage`.

## SCR-16 — diagnostica storage privato della dashboard (21/11/2026)

**Prove automatiche:** `tests/doc07-configuration-diagnostics.php` verifica directory privata esistente, directory entro webroot, radice inesistente e configurazione gestita; la proiezione non espone path o campi aggiuntivi. La diagnostica è in sola lettura; nessuna directory viene creata dalla vista.

**Collaudo manuale Joomla (separato):** con ruolo `core.manage` verificare nella dashboard gli stati e i rimedi IT/EN per le quattro configurazioni; senza permesso verificare assenza della diagnostica. Nessuna navigazione della dashboard deve modificare file, spedire mail, pubblicare video o esporre percorsi e credenziali. Controllo web server/proxy reale rimane gate di accettazione distinto.

## SCR-16 — modelli email canonici (21/11/2026)

**Test automatici:** `tests/doc07-configuration-diagnostics.php` controlla template base `*` presenti, una mancanza, sole traduzioni senza base e assenza totale; l'output contiene solo stato, etichetta e guida localizzata e nessun ID di modello. La dashboard usa query read-only limitata a `template_id` e `language`, senza lettura di messaggi o preferenze.

**Collaudo manuale Joomla — differito:** con ruolo manager verificare lo stato dei modelli presenti, togliere temporaneamente un modello in ambiente di prova e confermare l'avviso; ripristinarlo. Verificare che la vista non invii email, non alteri modelli, non esponga contenuti e che gli utenti senza permesso non vedano la diagnostica.

## SCR-16 — configurazione, dipendenze e controlli iniziali (21/11/2026)

**Verifiche automatiche:** `tests/doc07-configuration-diagnostics.php` prova la protezione anche della `DOCUMENT_ROOT` reale, cartelle private esterne, impostazioni antivirus disattivate/configurate/errate, consegna video locale disabilitata/abilitata, attestati, riepilogo delle notifiche globali e stato individuale delle 15 notifiche, parametri catalogo coerenti/invalidi e assenza di valori sensibili negli output. `tests/doc07-safe-operations.py` verifica chiavi IT/EN, ACL manager, dashboard senza form di scrittura o invio, e assenza di routine mutative e probe esterni nel servizio di diagnostica. I valori globali del catalogo possono essere sovrascritti dalle voci di menu; la diagnostica non certifica l'effettiva configurazione dei singoli menu.

**Collaudi manuali Joomla separati:** accedere come gestore e verificare stati e spiegazioni IT/EN; usare una webroot differente dalla root del sito per verificare il rifiuto dello storage pubblico; disabilitare selettivamente funzioni non necessarie e verificare che i motivi compaiano; controllare voci menu con override e la configurazione per corso. Non eseguire azioni di pubblicazione, invio email o assegnazione di gruppi per il solo accesso alla dashboard. Collaudi hosting/proxy, SMTP e provider esterni da registrare autonomamente senza condizionare lo sviluppo.

## SCR-16 — prerequisiti video locali in modalità PHP (21/11/2026)

**Test automatici:** `tests/doc07-configuration-diagnostics.php` controlla che il video locale disabilitato non generi falsi prerequisiti attivi; con consegna PHP attiva, radice vuota/relativa/pubblica genera errore, radice privata genera esito locale valido e `ffprobe` assente genera errore. La mera presenza di `ffprobe` produce un avviso di eseguibile non collaudato; nessun programma viene avviato. Il responso contiene solo chiavi IT/EN e severità, mai percorsi.

**Collaudo manuale Joomla separato:** verificare gli stati con video locali disabilitati, consegna PHP abilitata senza directory, directory privata con e senza `ffprobe`, impedire directory sotto DOCUMENT_ROOT; verificare assenza di processi avviati, upload automatici e connessioni. Eseguire un upload MP4 e una fruizione reale in seguito, come accettazione distinta.

## SCR-16 — override effettivi di corsi e menu (21/11/2026)

**Prove automatiche:** `tests/doc07-configuration-diagnostics.php` esercita configurazioni JSON vuote ereditate, override notifiche per corso, override catalogo per voce menu, valori non validi, JSON malformati e scansioni incomplete oltre il limite. `tests/doc07-safe-operations.py` verifica letture con limite 501, output con sole chiavi localizzate e assenza di funzioni di scrittura nel proiettore. Nessun record di corso/menu o valore configurato è restituito dalla dashboard.

**Collaudo manuale Joomla (indipendente):** in ambiente di prova impostare un corso con notifica disattivata e un menu catalogo con pagina 24; verificare l'avviso sugli override. Ripristinare le opzioni ereditate e verificare lo stato predefinito. Introdurre soltanto nell'ambiente di prova valori non ammessi per valutare le segnalazioni, quindi ripristinarli. Il controllo non deve inviare email, modificare gruppi, pubblicare video o eseguire chiamate verso provider. Per più di 500 corsi/menu pertinenti deve comparire lo stato di analisi incompleta, non una falsa garanzia di completezza.


### SCR-16 — scansione limitata della diagnostica configurazione (PR #875)

Collaudo Joomla successivo, non gate di sviluppo: accedere alla dashboard con `core.manage` e verificare che un override email per corso o catalogo per menu con valore invalido produca un errore anche se esistono più di 500 record. Se il campione è incompleto ma non contiene errori, deve comparire l'avviso di scansione incompleta, senza dichiarare la configurazione pienamente valida. Inserire oltre 500 menu di altre viste JD Learn: non devono consumare la finestra di scansione delle viste catalogo e categoria. Con utente privo di permesso la diagnostica non deve essere accessibile. Non devono partire email, modifiche di gruppi o pubblicazioni; nessun identificativo, JSON, token o percorso deve apparire in pagina.

### SCR-16 — regressione scansioni indipendenti

Collaudo Joomla successivo: con più di 500 corsi e meno di 500 menu catalogo validi, la diagnosi dei corsi deve essere `INCOMPLETE` e quella dei menu `INHERITED` o `OVERRIDES`; invertire le quantità per l'esito opposto. Aggiungere link a viste con nomi che iniziano con `courses` o `category` ma non corrispondono esattamente: non devono consumare il campione. Verificare separatamente ACL e assenza di azioni esterne o esposizione di configurazioni grezze.

### SCR-16 — configurazione completa e campi provider (sviluppo automatico)

Verifica successiva Joomla (non blocca lo sviluppo): salvare un menu catalogo con parametri vuoti e verificare la normale ereditarietà; verificare le cinque impostazioni globali di visualizzazione del catalogo per valori abilitati/disabilitati e valori invalidi; provare un plugin video registrato con etichetta non localizzata e accertare che nessun valore grezzo sia reso in dashboard. Controllare permessi e assenza di attività in uscita all'apertura della dashboard.

### SCR-16 — etichette video e ACL diagnostica

Collaudo Joomla differito: manager del componente vede i nomi corretti di YouTube, Vimeo, Cloudflare Stream e HTML5 nella sezione di configurazione/diagnostica; plugin con etichetta `PLG_JLMSVIDEO_*` valida mantiene la localizzazione. Utente backend privo di `core.manage` non vede stati provider e la dashboard non richiama la loro registrazione. Verificare assenza di invii email e modifiche a video/gruppi durante la semplice visualizzazione.

### SCR-16 — collaudo manuale successivo, non bloccante lo sviluppo

Con account amministratore e manager verificare le configurazioni globali e gli override corso/menu, il preflight storage e dei task, i template email e le istruzioni IT/EN. YouTube/Vimeo/HTML5 devono mostrare la condizione locale; Cloudflare Stream e plugin esterni abilitati devono segnalare **Non verificato senza connessione** (non effettuano test remoti e non promettono playback). Verificare l'assenza di invii email, pubblicazione di video, alterazioni gruppi o log contenenti segreti al solo accesso alla dashboard. L'account privo di `core.manage` non deve vedere la diagnostica. **Accettazione Joomla: Non eseguita** finché il gestore non registra il risultato, anche quando SCR-16 è completato nel software.

### SCR-01 — filtri URL, navigazione browser e reset pagine

Accettazione manuale successiva, non bloccante: su catalogo e dettaglio categoria applicare ricerca e filtri (tag, livello, durata, disponibilità, docente, percorso, layout e ordinamento), passare alla pagina 2/3, verificare che URL e risultati restino filtrati; provare Indietro/Avanti del browser. Modificare un filtro sulla pagina 3: la richiesta GET deve omettere `limitstart` e mostrare la prima pagina. Provare anche paginazione separata delle sottocategorie. Con filtri disattivati via opzioni menu, URL forgiati non devono modificarne il risultato o essere propagati.


### SECDEV-02 / CORE-20/21 — JSON audio e backend, collaudo manuale separato

**Stato: NON ESEGUITO.** Questo controllo è successivo ai test automatici/merge
e non determina il completamento delle implementazioni.

1. Installare il pacchetto della CI su Joomla 6.2.1 e aprire gli strumenti di rete
   del browser. Con uno studente iscritto salvare l'ultima posizione audio
   tramite `audio.save` (POST + CSRF valido): confermare JSON, stato HTTP
   corretto e `Cache-Control: private, no-store` sulla risposta originale.
2. Ripetere da altro studente e da guest, con richiesta GET, POST senza CSRF,
   record di iscrizione altrui e ID inesistenti: nessuna informazione privata,
   stato 4xx appropriato e `no-store` anche sugli errori e sulle task sconosciute.
3. Con ruoli backend distinti eseguire ordinamento programma
   (`curriculum.saveOrder`), metadati lezione (`lesson.metadata`) e preview
   (`coursepreview.playback`): header `Cache-Control` e `Content-Type`
   presenti prima del body JSON sia su successo sia su rifiuto, senza consentire
   accessi non autorizzati né modifiche inattese.
4. Ripetere dietro reverse proxy/CDN verificando che non venga memorizzata
   alcuna risposta riferita all'account precedente; confrontare comportamento
   con browser diversi e in modalità privata.

Registrare per ogni prova ambiente, versione, utenti/ruoli, URL anonimizzato,
status e header osservati, risultato/esito e riferimenti a bug. Non riportare
credenziali, token, identificativi personali o payload sensibili.


### SECDEV-02 / CORE-13 — decodifica route SEF e accessi diretti

**Stato: NON ESEGUITO, collaudo manuale separato.**

- Su Joomla 6.2.1 con SEF attivo, verificare link diretti e ritorno ai menu per corsi, categorie, docenti, aula, quiz e percorsi in IT/EN; confermare titolo, breadcrumb e associazione linguistica.
- Verificare URL `ID`, `ID:alias` e vecchi `ID-alias` su record realmente accessibili; cambiare l'alias e verificare comportamento dei link preesistenti.
- Ripetere con ID 0, troppo lunghi, alias vuoti, slash aggiuntivi, query/fragment nel segmento e caratteri di controllo codificati: nessuna visualizzazione di record errati o bypass ACL.
- Ripetere come guest, studente e docente su record non pubblicati, in lingua diversa o di altro utente. Registrare URL anonimizzato, status HTTP, comportamento del router e risultati senza esporre identificativi sensibili.

### SECDEV-02 — lotto CORE-01/04/06/09/15/18/19/20, accettazione manuale

**Stato: NON ESEGUITO.** I test implementativi e CI sono separati da questi collaudi.

- **Categorie annidate e ACL:** creare categorie docente e percorso figlie
  di un antenato cestinato e verificare rifiuto di creazione/modifica
  con ruoli diversi, nessun asset o record parziale. Riprovare dopo
  il ripristino dell'antenato e con lingua/permessi della categoria variati.
- **Form docente:** creare/modificare un profilo scegliendo categoria e tag
  Joomla nativi, salvare e riaprire il form, verificare aggiornamento/rimozione
  dei tag e assenza di associazioni a profili altrui. Verificare account con
  sola modifica del proprio profilo: nessuna capacità di alterare
  categoria, lingua, stato o tag tramite editor né POST forgiato.
- **Scheduler su catalogo esteso:** predisporre oltre un batch di scadenze
  con promemoria già accodati e altri mai accodati; eseguire più volte
  il task. Ogni iscrizione eleggibile deve raggiungere la coda una sola
  volta, senza starvation; nessun avviso per corsi con preferenza disattivata.
  Verificare retry dopo errore, nessun reinvio doppio e corrispondenza lingua
  dei modelli email. Annotare tempi/dimensioni e risultato SMTP reale.
- **Integrazioni globali:** confermare l'assenza di regressioni su filtri
  categoria e tag, menu multilingua, ACL per record, Content History,
  Content Plugins, Smart Search, override e installazione/upgrade.

Conservare solo riferimenti anonimizzati a utenti, sessioni, categorie e
scadenze di prova; non inserire email reali, token o dati personali nei log.

### SECDEV-02 / riconciliazione 23 criteri CORE — accettazione esterna

**Stato: NON ESEGUITO.** La matrice di dettaglio è in `docs/SECDEV_02_CORE_RESIDUAL_RECONCILIATION_2026-11-25.md`.
Le **17 attività tecniche** classificate `developer_work_pending` non sono collaudi da demandare all'utente: sono sviluppo, ampliamento di test CI e risoluzione degli eventuali difetti scoperti.

**Sei prove ambientali da registrare separatamente:**

1. **CORE-02:** autenticazione Joomla con MFA, recupero account, sospensione e provider configurato; ruoli/permessi effettivi senza account paralleli.
2. **CORE-08:** esportazione, rimozione e retention per tutte le categorie di dati secondo policy del titolare; anonimizzare le prove.
3. **CORE-12:** sorgenti video/provider supportati, file media pubblici e consegna protetta risorse private; nessuna esposizione a utenti non autorizzati.
4. **CORE-18:** SMTP con template IT/EN, opt-in corso a globale OFF, opt-out corso a globale ON, retry e deduplicazione e-mail; nessun doppio invio.
5. **CORE-22:** feed update server, aggiornamento del pacchetto e ripristino dati su un ambiente omologo all'hosting di destinazione.
6. **CORE-23:** plugin provider/eventi terzi realmente installati, compatibilità payload minimo, casi di errore e isolamento.

Per ogni caso registrare data, versione Joomla, ambiente, configurazione anonimizzata, passi, risultato atteso/effettivo e ID eventuale issue. Il superamento della CI sul repository **non marca queste prove come eseguite**.

### SECDEV-02 / CORE-05, CORE-13, CORE-19, CORE-21 — collaudi dopo lotto tecnico

**Stato: NON ESEGUITO.** Verifiche di sviluppo/CI del lotto distinte dalla presente accettazione.

1. **Scheduler:** impostare `jlms.mail.dispatch` con limiti 1, 25 e 100, predisporre più batch di promemoria, uscite lezioni, cambi versione, richieste responsabili e comunicazioni; verificare che ciascuna fase rispetti il limite, non duplichi le notifiche e riprenda al run successivo. Provare limiti estremi e retry. Nessuna consegna SMTP reale è affermata dai test CI.
2. **Revoca consenso:** aprire da guest un link bearer di revoca valido e verificare che la pagina sia raggiungibile; rifiutare token non valido e GET con azione; revocare solo dopo POST con token Joomla. Verificare intestazioni `Cache-Control: private, no-store`, `X-Robots-Tag: noindex, nofollow`, `Referrer-Policy: no-referrer` e assenza di token nei log e nei Referer di terze parti.
3. **Override:** installare override delle 17 viste frontend e delle 29 amministrative in template Joomla di prova, dove pertinente, inclusi `edit.php` per corso/percorso/docente; controllare mobile/desktop, toolbar, menu, ACL, testi lunghi e script WAM. Eventuali differenze con i 46 punti d'ingresso nativi vanno documentate.
4. **Sessioni:** ripetere la pagina bearer con guest e due account distinti, cache browser/proxy e query-string alterate; nessun dato del primo utente deve comparire al secondo.

Registrare sempre ambiente, versioni, passi e risultati separatamente dalla CI. Non pubblicare token di consenso o altri dati personali in issue/PR/log.

### SECDEV-02 — prove CORE-04/05/06/07/09/14/20 successive al lotto nativo

**Stato: NON ESEGUITO.** Non sostituire con l'esito dei test automatici.

- Su Joomla 6.2.1 provare aggiunta, modifica e rimozione dei tag di docente e corso in un form reale, anche con due editor e ruolo che può modificare soltanto il proprio profilo; tag di terzi non modificabili.
- Installare override Joomla per ciascuna tipologia di vista presente nell'inventario `docs/SECDEV_02_CORE05_LAYOUT_INVENTORY_1.0.0.json`, sui template desktop e mobile previsti; verificare CSS isolato, hook e accessibilità.
- In Smart Search ricostruire il vero indice prima/dopo variazione di categoria, permessi, lingua e pubblicazione del corso; verificare la sparizione dei risultati non più accessibili e i tempi su catalogo grande.
- Verificare IT/EN e override di lingua nei messaggi dinamici, nelle viste, nei controlli di errore e nei modelli di notifica.

Registrare ambiente, ruoli, versione, selettori/URL anonimizzati, risultati attesi e riscontrati. I collaudi restano distinti dalle prove CI e dall'eventuale chiusura dei criteri implementativi.


### SECDEV-02 / CORE-22 — confine ZIP installabile dopo PR #1058

**Test automatici:** `python3 tests/secdev02-package-core-boundary.py --self-test` e controllo sul package costruito in CI. Bloccano costituenti e file estranei, manifest incoerenti, percorsi non sicuri, ZIP con membri duplicati e percorsi esterni ai namespace dell'estensione. Il risultato non equivale a un'installazione Joomla di produzione.

**Collaudo manuale Joomla: NON ESEGUITO.** Su installazione di test Joomla 6.2.1, estrarre il ZIP effettivo dall'artefatto CI, installare o aggiornare JD Learn dalla versione precedentemente distribuita. Verificare Gestione estensioni (component, library, provider, Task/Privacy/System/Finder/User/Actionlog), integrità degli aggiornamenti, assenza di file estranei nel core Joomla e funzionamento delle funzioni già pubblicate. Ripetere su ambiente omologo a quello di destinazione; registrare versione PHP/DB, esito e rollback, senza esporre credenziali.


### SECDEV-02 — accettazione successiva al signoff implementativo #1059

**Stato del collaudo manuale: NON ESEGUITO.** Il gate `tests/secdev02-engineering-signoff.py` riconcilia 17 ambiti tecnici già coperti da test automatici obbligatori: non marca alcun test sul sito come superato.

Per l'accettazione preparare due editor con privilegi diversi, due studenti in sessioni separate, categoria padre/figlio, corsi e lezioni pubblicati/archiviati, docente con tag/campi e menu IT/EN. Verificare revoche a sessione aperta, batch misti e rollback, gerarchie e riordino, workflow/storico, filtri invalidi e ripristino, plugin Content, language override, navigazione SEF, cronologia, route dirette e cache browser/proxy. Registrare per ogni prova il risultato osservato e le versioni PHP/Joomla/database.

I sei ambiti **esterni** rimangono separati: CORE-02 (MFA/provider account), CORE-08 (policy di retention e Privacy), CORE-12 (provider media e proxy), CORE-18 (SMTP e mail template reali), CORE-22 (upgrade e restore su hosting target), CORE-23 (plugin/consumer terzi). Un fallimento di collaudo va aperto come issue riproducibile e corretto a livello di implementazione, senza travasare una verifica ambientale su una funzione Joomla duplicata.

Non dichiarare concluso SECDEV-02 nel registro canonico fino ai collaudi richiesti e alla verifica completa delle evidenze.


## LES-01–04 — collaudo post chiusura implementativa (26/11/2026)

**Stato: NON ESEGUITO.** Il lotto di sicurezza LES-02 copre con CI la sanificazione di lezioni, trascrizioni, anteprime pubbliche storiche e href esterni; non sostituisce il collaudo effettivo dei plugin Joomla installati.

1. Con un **Super User** e un **Editor**, incollare in un corso, una scheda percorso, una biografia docente, il corpo di una lezione e una trascrizione audio/video: un paragrafo con grassetto, un iframe, uno script, un'immagine di tracciamento con evento \`onerror\` e un link legittimo. Salvare e ricaricare. Atteso: paragrafo e link sicuri disponibili, script/iframe/eventi/immagini esterne attive assenti dalla resa pubblica e dall'aula.
2. Tentare link con \`?accessToken=...\`, \`#clientSecret=...\`, \`https://utente:password@host\`, \`javascript:\`, e attributi \`href\`/\`rel\` senza virgolette; aprire presentazione corso, percorso, docente, aula e anteprima. Atteso: destinazioni pericolose rimosse, senza perdere il testo del link; \`rel=noreferrer noopener\` sui link pubblici consentiti.
3. Preparare una **lezione pubblicata prima dell'aggiornamento** con body HTML precedentemente memorizzato; verificare che aula e anteprima pubblica autorizzata filtrino il contenuto anche in lettura. Non pubblicare mai veri token nel test.
4. Usare i **quattro provider** video supportati e i materiali HTML5 protetti; verificare le sorgenti autorizzate senza regressioni di playback, range/download e permessi.
5. Su **hosting e proxy reali**, tentare GET/HEAD/Range diretto ai blob managed, accesso attraverso alias e CDN, e misurare limiti di storage/streaming e carichi concorrenti: riguarda LES-03/public_storage e LES-04/capacity_policy, ancora non verificati a livello ambientale.

Per ogni caso annotare configurazione Joomla/PHP, ruolo, URL della pagina (senza segreti), esito e bug riproducibile. La sola CI non aggiorna le accettazioni manuali.


## SCR — collaudi manuali dopo il lotto 26 novembre 2026

**Stato: NON ESEGUITI.** I test automatici del lotto verificano isolamento di risultati, conteggi del ramo e feedback di invio; il collaudo del sito rimane indipendente.

1. **SCR-01 — catalogo e privacy.** Predisporre un corso visibile, un corso in una categoria nascosta, uno non pubblicato e uno di lingua diversa. Da ospite e studente, provare griglia/lista, ricerca per titolo noto del corso nascosto, filtri, categoria, ordinamento, navigazione avanti/indietro e paginazione. Nessun titolo, numero di risultati o metadato privato deve emergere.
2. **SCR-02 — ricollocazione con figli.** Su una categoria A con un corso diretto e un secondo corso nella figlia A1, aprire JD Learn → Gestione dipendenze categorie. Attesi 1 riferimento diretto e 1 nelle sottocategorie, oltre all’avviso sul numero di figli. Ricollocare il corso diretto nella categoria B: quello di A1 deve rimanere invariato. Verificare ACL, checkout, annullamento, Finder e impossibilità di eliminare A finché restano dipendenze native/figli. Ripetere con categoria cestinata e altri tipi di riferimento.
3. **SCR-06 — aula e salvataggio.** In un corso con lezioni testo, documento, audio e video, aprire l’aula da studente. Verificare indice, materiali, avanzamento, precedente/successiva, blocchi e prerequisiti. Su «Segna come completata» deve comparire «Salvataggio…» fino al redirect di risposta e un doppio clic non deve creare due invii. Rientrando dalla cronologia il pulsante torna utilizzabile senza mostrare un falso stato salvato. Ripetere con rete interrotta e sessione scaduta: non attribuire mai credito non confermato.
4. **SCR-06/video e SCR-08.** Provare player remoto senza consenso o con provider disabilitato; nessun URL alternativo deve eludere il blocco. Per video richiesto, il pulsante manuale non sostituisce il raggiungimento della soglia. Una diversa attività alternativa può essere offerta soltanto se configurata editorialmente e autorizzata. Verificare quattro provider e policy Joomla reali.
5. **SCR-13 — editor Joomla.** Collaudare AC-129–AC-134: Salva/Salva e chiudi, programma contestuale, riordino e duplicazione, conferme di modifica versione, campi/ACL/checkout, dati non confermati prima di navigare, due editor concorrenti, desktop/mobile e browser di destinazione. Registrare anomalie riproducibili, mantenendo separato il lavoro implementativo.

Versione target: Joomla 6.2.1; registrare PHP, database, ruoli, lingue, template, dispositivo ed esito osservato. I test manuali non sono parte delle percentuali CI.


## SCR-06 — Completamento manuale video: conferma editoriale esplicita (26/11/2026)

**Stato: NON ESEGUITO (collaudo manuale).** Non considerare i test CI come esecuzione dei casi su un sito reale.

- **SCR06-V01 / default e soglia:** creare una lezione video obbligatoria senza cambiare la nuova voce *Regola di completamento del video*. Pubblicare con un provider funzionante. Aprire da studente: deve comparire il player, **non** il pulsante *Segna come completata*. Un invio forzato di `lesson.complete` deve essere respinto dal server; il video si completa soltanto al raggiungimento della soglia di copertura.
- **SCR06-V02 / manuale esplicito:** nell'editor selezionare *Conferma manuale dello studente* su un video richiesto. Salvare, ricaricare l'editor, pubblicare e iscriversi. Nell'aula verificare che il player si apra e il pulsante sia disponibile; fino al POST di conferma non si attribuiscono crediti neanche dopo visione completa. Dopo conferma verificare stato/percentuale/ripresa e assenza di doppio credito su ripetizione del POST.
- **SCR06-V03 / autorizzazioni e consenso:** da ospite, altro studente, iscrizione revocata, lezione chiusa o prerequisito bloccato provare `lesson.complete`, playback e refresh. Nessun credito né contenuto privato. Verificare che un video remoto manuale non carichi SDK/iframe senza policy e consenso validi.
- **SCR06-V04 / tipi e consultazione:** le lezioni testo/documento/audio non devono accettare una regola video contraffatta. Una lezione video manuale in corso di sola consultazione non deve attribuire progresso; il player può restare utilizzabile con consenso.
- **SCR06-V05 / compatibilità editor e versioni:** duplicare, spostare e modificare una bozza; la scelta deve restare associata alla lezione. Nelle versioni pubblicate/storiche il valore non deve cambiare automaticamente. Ripetere sul frontend mobile e con PHP/DB di destinazione.

Raccogliere esito, versione pacchetto, PHP, database, provider, politica di consenso, configurazione, ruoli e screenshot/log degli eventuali KO. Gli interventi implementativi successivi dipendono da difetti riproducibili.


## SCR-08 / SCR-01 / SCR-02 / SCR-06 / SCR-13 — collaudi successivi al lotto alternative (26/11/2026)

**Stato: NON ESEGUITI.** Le verifiche CI su Joomla effimero non costituiscono collaudo umano sull'istanza di destinazione.

- **SCR08-ALT-01 (configurazione):** nella bozza inserire un video e almeno una lezione testo, documento o audio. Verificare che il selettore dell'alternativa parta da *Nessuna*, elenchi solo lezioni locali della stessa versione e non proponga altri video, la stessa lezione o collegamenti esterni. Salvare, ricaricare il form, modificare una bozza e verificare la scelta.
- **SCR08-ALT-02 (validazione):** tentare tramite POST contraffatto di usare come alternativa il video stesso, una lezione di un'altra versione, un ID mancante o un valore non numerico. La scrittura deve fallire senza incrementare la revisione e senza effetti collaterali. Verificare che la pubblicazione rifiuti riferimenti diventati obsoleti dopo eliminazione.
- **SCR08-ALT-03 (disponibilità):** da studente iscritto verificare il collegamento a una lezione interna già disponibile. Ripetere dopo avere programmato la lezione nel futuro, bloccato un prerequisito, impostato una sequenza che non la rende accessibile e revocato l'iscrizione. Nessun titolo/link alternativo deve essere mostrato se il target non è disponibile.
- **SCR08-ALT-04 (consenso e credito):** con provider esterno in modalità `site_consent`, negare il consenso, aprire la lezione alternativa, tornare al video e verificare che non sia stato caricato alcun SDK/iframe esterno senza permesso. La lezione alternativa non completa il video richiesto, né tramite telemetria né tramite mutazione manuale non abilitata. Provare anche un errore temporaneo del player.
- **SCR13-ALT-05 (copie e versioni):** duplicare il modulo che contiene video e lezione alternativa: il riferimento deve puntare alla copia. Duplicare la versione e confermare la rimappatura dei riferimenti, senza cambiare la versione già assegnata a uno studente. Verificare Salva, Salva e chiudi, editor mobile e stato non salvato.
- **SCR01/02/06 (regressioni):** cercare dal catalogo il titolo di una lezione o corso con ACL negata; verificarne l'assenza in ogni filtro e vista. Spostare una categoria con sottocategorie e verificare i riepiloghi diretti e annidati. Provare la disponibilità e l'indice dell'aula, il salvataggio manuale di testo/audio/video con regola manuale e la ripresa senza crediti non confermati.

Annotare versione Joomla, PHP, database, lingua, ruolo, template, consenso, data, passaggi, risultato atteso/osservato e bug riproducibili. Questo verbale non modifica automaticamente lo stato canonico dei criteri `unverifiable`.


## CORE-03 — revoca dei livelli di accesso tra i contesti studente (PR #1097 integrata)

**Implementazione:** il criterio è implementato nel perimetro dei principali contesti core. La [PR #1097](https://github.com/jeckodevelopment/jd_learn/pull/1097), merge `93b241a98e400a4bbe7fd03ff8946eafd8623de2`, verifica revoca indipendente del viewing access level Joomla mantenendo il gruppo: aula/completamento/replay iscrizione nel test servizio e storico/ripresa/classroom/scheda/catalogo via HTTP, con ripristino nella stessa sessione. CI [#4939](https://github.com/jeckodevelopment/jd_learn/actions/runs/46072672529) 4/4 verde; gate CSV [#2297](https://github.com/jeckodevelopment/jd_learn/actions/runs/46072672532) superato. Pacchetto [JD-Learn-0.64.22-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/46072672529/artifacts/15234490645), SHA-256 interno `5bdd680bc3b2cfee32dc1feaa643936fbccece17b41011d5c0414dc7daa09500` (estrarre il contenitore Actions una volta).

**Accettazione manuale:** in attesa; non eseguita.

1. Con un utente iscritto, revocare il gruppo Joomla che concede accesso didattico senza chiudere la sessione; ripetere revocando il viewing access level mantenendo il gruppo assegnato.
2. Verificare che la cronologia personale resti disponibile, senza pulsante di ripresa.
3. Aprire la classroom tramite link diretto e tramite ripresa: l'accesso deve essere negato.
4. Aprire catalogo e scheda corso: restano disponibili i soli metadati pubblici e non compare il corpo privato delle lezioni.
5. Ripristinare il gruppo nella stessa sessione: ripresa di nuovo disponibile, storico invariato.
6. Ripetere con i ruoli Joomla previsti dalla matrice ACL e con SEF attivo/disattivo.

Le combinazioni di ruoli ulteriori, URL SEF e installazione Joomla di destinazione restano da provare manualmente. Registrare versione Joomla/PHP/database, ruolo, lingua, SEF, schermate e risultato osservato; la prova CI non equivale ad accettazione manuale.


## CORE-14 — aggiornamento dell’indice Finder (PR candidata)

**Implementazione:** la matrice automatica verifica i link reali in `#__finder_links` dopo eventi Joomla di salvataggio, cambio stato e rimozione per i corsi e dopo salvataggio ACL/lingua e cambio stato delle categorie native. La revoca rimuove i link, il ripristino li ricrea; le prove includono filtro su antenati e lingua effettiva.

**Accettazione manuale Joomla: In attesa.**

1. Abilitare Smart Search e il plugin Finder JD Learn sul sito di test.
2. Indicizzare un corso pubblico e verificare la presenza del risultato.
3. Revocare accesso o pubblicazione del corso/categoria, cambiare lingua e ritirare il corso: il risultato e lo snippet devono sparire.
4. Ripristinare i valori e ricostruire l’indice: deve apparire solo la scheda pubblica nella lingua corretta.
5. Ripetere con il template e i plugin di ricerca realmente attivi, registrando ambiente ed esito.

## MAIL-G — equità dei batch per avvisi ai responsabili

**Automatico:** la query `EnrollmentManagerNotice::enqueueDue()` esclude gli eventi responsabile già accodati prima del limite Scheduler; `tests/secdev02-core19-mail-batch-bound.py` protegge il predicato e la sua posizione tramite fixture negative. La CI della PR deve eseguire il gate e le matrici Joomla.

**Collaudo Joomla manuale: In attesa.** Creare più di un batch di richieste `pending` con responsabili autorizzati e verificare su esecuzioni Scheduler successive che le richieste successive avanzino senza duplicare gli avvisi. Provare anche preferenza OFF, cambio/blocco del responsabile e richiesta chiusa prima dell'invio. Registrare il risultato SMTP separatamente dalla CI.


## CORE-16 — storico nativo percorsi formativi (PR #1083)

**Automatico:** `tests/joomla-pathways.php` salva un percorso e verifica la revisione in `#__history`; modifica titolo, descrizione, tag e associazioni, poi ripristina la revisione e confronta campi, tag e ordine dei corsi. La copertura automatica non sostituisce il controllo con due editor e non promuove l'intero criterio CORE-16.

**Collaudo Joomla manuale: In attesa.** In un sito di prova disposable, crea un percorso con almeno due corsi in ordine definito e tag; salva, modifica descrizione e associazioni, poi ripristina la revisione precedente. Conferma titolo, descrizione, tag e ordine. Ripeti il ripristino con il percorso in checkout da un altro editor e verifica che venga negato. Controlla che stato dei corsi, versioni didattiche assegnate, iscrizioni e progressi restino invariati.


## CORE-16 — accesso allo storico dei percorsi (PR #1084)

**Automatico:** il gate dei contratti CORE controlla che la vista amministrativa di un percorso esistente esponga la toolbar Joomla Versioni e che PathwayModel implementi il contratto versionabile. La regressione del modello e del ripristino è coperta separatamente dalla PR #1083.

**Collaudo Joomla manuale: In attesa.** Aprire un percorso con revisioni, accedere allo storico dalla toolbar, confrontare revisioni e ripristinare. Verificare permessi di modifica e integrità dei tag, ordine dei corsi e stato didattico assegnato.


## STU-01 — motivazione di blocco e prossima azione per lo studente (PR #1085)

**Copertura automatica:** `DashboardService::cards` restituisce un'azione localizzata per ciascun blocco: lingua, corso non disponibile, livello Joomla, iscrizione sospesa/annullata/in attesa, finestra scaduta o non ancora aperta. La fixture Joomla controlla la mappatura completa, la presenza delle traduzioni IT/EN e che un'iscrizione disponibile non mostri guida di blocco; il test HTTP verifica la resa di scadenza, sospensione, annullamento, attesa, finestra futura, revoca ACL, corso ritirato e lingua non disponibile, oltre alla CTA presente solo quando l'accesso è consentito.

**Collaudo manuale Joomla: In attesa.** Con un account studente, provare ogni stato elencato nella guida [`LEARNER_DASHBOARD.md`](LEARNER_DASHBOARD.md): lingua non disponibile, corso ritirato/non disponibile, livello insufficiente, sospensione, finestra scaduta, iscrizione annullata, richiesta pending e finestra futura. Verificare che motivo e suggerimento corrispondano alla causa reale, siano in IT/EN e non mostrino dati didattici protetti. Confermare che Riprendi/Rivedi sia presente solo con accesso disponibile e che la revoca/ripresa nella stessa sessione aggiorni motivo, suggerimento e azione.

### PR #1136 — CORE-20: isolamento filtri Docenti e Percorsi

Stato: in attesa di collaudo Joomla. In Docenti, provare ricerca `id:` con operatore non globale, verificando che il perimetro identità non cambi. Nei Percorsi, combinare categoria e livello di accesso distinti, poi una categoria non corrispondente: il risultato deve restare vuoto. In entrambe le liste, `%` e `_` sono caratteri letterali; ricerca, ordinamento e paginazione restano nativi. Verificare IT/EN, desktop e mobile.

### EDGE-03 – proposta prerequisiti e quiz

- In una bozza sequenziale, aggiungere testo/video/documento/audio e quiz a un modulo con attività obbligatorie e facoltative; verificare la proposta dell'ultima obbligatoria, anche attraversando moduli vuoti.
- Cambiare il modulo prima e dopo una modifica esplicita della selezione: la proposta deve seguire la destinazione soltanto finché non si interviene sul selettore.
- Togliere la selezione e provocare un errore del form lezione; il valore vuoto deve restare vuoto. Salvare e riaprire un quiz con una dipendenza, poi rimuoverla.
- Verificare rifiuto di cicli e riferimenti fuori versione senza modifiche parziali. In modalità libera nessuna proposta automatica; le lezioni esistenti mantengono i collegamenti persistiti. Collaudo manuale: in attesa.

## DOC-09 — troubleshooting e FAQ

**Stato: IN ATTESA di esecuzione sul sito Joomla candidato.** Questa matrice collega le quattro parti del requisito alle guide e agli esiti attesi. Test strutturali o CI documentali non attestano la correttezza dei runbook su SMTP, provider, storage e ACL reali.

| Criterio | Scenario sul sito candidato | Risultato atteso | Stato |
|---|---|---|---|
| DOC-09/criterion_01 | Con SMTP di test configurato, inviare una nuova notifica; poi verificare un errore di trasporto pre-accettazione, un template non valido e una riga `sending` con esito esterno certo/incerto. Seguire [diagnostica email](MAIL_SCHEDULER_SETUP.md). | Separazione tra task, stato coda e accettazione SMTP; diagnostica senza segreti; nessun retry di invio incerto; riconciliazione solo dopo conferma esterna e con nota. | In attesa |
| DOC-09/criterion_02 | Verificare un plugin provider abilitato e uno disabilitato; un URL/ID non valido; consenso negato; fine player senza conferma server; durata non disponibile. Seguire [Video](VIDEO.md) e [Cloudflare Stream](CLOUDFLARE_STREAM.md). | Diagnostica locale non dichiarata come verifica remota; consenso rispettato; `ended` non attribuisce da solo progresso; nessuna modifica manuale dello storico. | In attesa |
| DOC-09/criterion_03 | Caricamento con scansione obbligatoria e scanner indisponibile; download materiale da account autorizzato e non autorizzato; accesso corso dopo revoca ACL, nella stessa sessione e in una nuova. Seguire [Materiali](MATERIALS.md) e [Permessi editor](EDITOR_PERMISSIONS.md). | Asset non pronto se scansione richiesta fallisce; autorizzato può scaricare se le altre condizioni sono valide; account senza accesso resta negato; nessun bypass tramite directory pubblica o gruppi aggiunti. | In attesa |
| DOC-09/criterion_04 | Seguire i passi di diagnosi per un job CI fallito, annullato e saltato; registrare poi un problema installazione/upgrade su copia ripristinabile. Seguire [politica CI](CI_POLICY.md). | Si individua il primo errore utile e il commit testato; `cancelled`/`skipped` non sono successi; il pacchetto interno e il log Joomla vengono controllati; nessuna modifica diretta alle tabelle. | In attesa |

Per ogni scenario registrare data, versione JD Learn/Joomla/PHP/database, ruolo, lingua, template, provider/trasporto, passaggi, risultato atteso/osservato e link al run o estratto log sanitizzato. Non registrare password, token, email reali, URL firmati o contenuti di studenti. Lasciare i criteri `unverifiable` finché gli esiti non sono effettivamente eseguiti e riesaminati.


## CERT-02/04 — gate sul completamento persistito

Verifica automatica: `tests/joomla-teaching-rules.php` verifica il rifiuto con timestamp presente ma progresso incompleto, totale obbligatorio zero e versione in bozza, senza creazione di attestati; conserva la prova di recupero concorrente e replay immutabile.

Collaudo manuale Joomla: In attesa. Con attestati abilitati, completare un corso in modalità apprendimento; prima dell'ultima lezione non deve esistere alcun attestato. Ripetere l'ultima azione e il download: un solo documento con codice e data invariati. Verificare che anteprima e sola consultazione non producano attestati. Ripetere il recupero amministrativo per un completamento eleggibile e verificare la protezione dai duplicati. Non manipolare i dati sul sito per simulare stati incoerenti: queste prove negative appartengono al fixture disposable.


## CERT-02/04 — diagnosi e quiz valutato

Verifica automatica: `tests/joomla-teaching-rules.php` verifica l'esclusione dalla diagnosi delle iscrizioni con progresso incompleto; `tests/joomla-quiz-attempts.php` verifica mancata emissione dopo fallimento, emissione unica dopo superamento e immutabilità del documento dopo replay e successiva scadenza.

Collaudo manuale Joomla: In attesa. Abilitare attestati in un corso con quiz valutato finale obbligatorio. Fallire il quiz e verificare assenza dell'attestato; superarlo, annotare codice e data, ripetere la consegna o un tentativo successivo e verificare che rimangano invariati. Controllare che la diagnosi mostri soltanto iscrizioni realmente completate su versione pubblicata.


## CERT-02/04 — completamento video e replay

Verifica automatica: `tests/joomla-teaching-rules.php` verifica pubblicazione e iscrizione senza emissione, progresso video parziale senza attestato, emissione unica alla soglia e immutabilità del documento al replay e agli eventi successivi.

Collaudo manuale Joomla: In attesa. Pubblicare un corso in modalità apprendimento con un video obbligatorio e attestati abilitati. Iscriversi come studente: prima della soglia non deve esistere alcun attestato. Raggiungere la soglia e verificare un unico attestato, annotare codice e data, riprendere il video e verificare che rimangano invariati. Ripetere con attestati disabilitati.


## CERT-02/04 — lezioni testuali concorrenti e replay

Verifica automatica: `tests/joomla-learning.php` verifica nessuna emissione dopo iscrizione o completamento facoltativo, emissione unica dopo completamenti obbligatori da processi distinti e immutabilità al replay anche con configurazione corrente invalida (fixture disposable con rollback).

Collaudo manuale Joomla: In attesa. Pubblicare un corso in modalità apprendimento con due lezioni testuali obbligatorie, una facoltativa e attestati abilitati. Iscriversi, completare la facoltativa e verificare assenza dell'attestato. Completare le due obbligatorie da sessioni distinte e verificare un unico attestato. Ripetere il completamento, modificare le preferenze tramite i form Joomla e verificare codice e data invariati. Non modificare SQL in produzione.


## CERT-02/04 — revisione quiz ed emissione atomica

Verifica automatica: `tests/joomla-quiz-review.php` verifica ricostruzione del completamento da prova valida, anteprima senza emissione, rollback di attestato e proiezione su errore audit, emissione unica alla conferma, data persistita, replay e blocco distruttivo dopo emissione. La manipolazione della proiezione è esclusivamente nel fixture disposable.

Collaudo manuale Joomla: In attesa. Superare un quiz in un corso con attestati abilitati; verificare che una revisione distruttiva sia bloccata quando esiste l'attestato e che codice e data rimangano invariati. L'anteprima non deve emettere attestati. Non alterare SQL in produzione.


## CERT-02/04 — migrazione esplicita e nuova emissione

Verifica automatica: `tests/joomla-enrollment-migration.php` controlla emissione distinta per una destinazione abilitata e completata tramite equivalenze, conservazione byte-per-byte dello storico sorgente, data persistita e replay immutabile.

Collaudo manuale Joomla: In attesa. Migrare esplicitamente un'iscrizione con equivalenze complete verso una versione con attestati abilitati; verificare un unico nuovo documento della destinazione e storico sorgente immutato. Ripetere la richiesta e verificare assenza di duplicati. Ripetere con equivalenze incomplete o attestati disabilitati; nessuna emissione anticipata.


## CERT-03 — errori file PDF protetto

Verifica automatica: `tests/joomla-teaching-rules.php`, download studente e amministratore con asset in quarantena, MIME errato, file mancante, cifratura alterata e ripristino con checksum invariato.

Collaudo manuale in attesa: su installazione disposable scaricare un attestato valido, simulare indisponibilità del file protetto, verificare errore senza PDF né modifica del documento, ripristinare il file e ripetere il download. Non alterare file o SQL in produzione.


## CERT-03 — contratto HTTP del download amministrativo

Verifica automatica: `tests/teaching-rules-http.py` controlla PDF e checksum, GET, HEAD, Range, If-Range, cache privata, noindex, nosniff, MIME e Content-Disposition; POST, ID e range invalidi non devono restituire PDF. Collaudo manuale in attesa su Joomla disposable.

## CERT-08 — backup e ripristino di attestato, file e audit

Verifica automatica AUT-04: prima del dump salvare l’identità completa dell’attestato, la versione/iscrizione, seriale, date, snapshot identità/template, documento, asset e righe di audit. Eseguire backup del database Joomla e del PDF cifrato, simulare perdita di righe e file, ripristinare entrambi e confrontare lo stato certificato, i log, gli hash del file cifrato e del PDF decifrato. Scaricare infine l’attestato tramite il servizio autorizzato. La fixture usa solo lo schema disposable CI.

Collaudo manuale in attesa: su Joomla di prova eseguire un backup coerente di database, directory privata e secret Joomla; ripristinarli in ambiente isolato e verificare attestato, seriale, snapshot, audit e download. Non dichiarare riuscita la prova se il database è stato ripristinato senza il blob o senza il secret necessario a decifrarlo.

## CERT-E — separazione fisica dei PDF degli attestati

**Collaudo manuale da eseguire, non attestato:** su Joomla disposable, con storage automatico e poi con root privata esterna, completare un corso con attestati abilitati e scaricare il PDF come studente. Verificare che il nuovo asset abbia una chiave relativa certificates/ con nome casuale, file nella sottocartella dedicata e checksum del PDF scaricato uguale a quello registrato. Ripetere download e rigenerazione amministrativa: seriale e snapshot invariati; nuovo asset, quando rigenerato, nella stessa sottocartella. Accedere come ospite e come altro studente: nessun PDF. Controllare che i materiali didattici esistenti non siano spostati né modificati; nessun processo di migrazione o cancellazione dei vecchi PDF. Simulare una sottocartella certificates non valida (file o symlink) e verificare errore controllato senza scrittura altrove. Ripristinare la configurazione originale al termine. I casi di recupero massivo appartengono ai lotti CERT-G/H, non a CERT-E.

## CERT-F — logo immutabile all'emissione

**Collaudo manuale da eseguire:** configurare logo A, emettere un attestato senza scaricarlo, sostituire/rimuovere la sorgente; scaricare e rigenerare, verificando logo A, seriale e snapshot immutati. Emettere due attestati con A, verificare un solo file raster con SHA-256 in media/com_jlms/certificate-resources/logos/. Provare logo B, assenza di logo, checksum errato, file mancante e risorsa symlink; non sostituire mai la risorsa storica con la configurazione corrente. Se acquisizione all'emissione fallisce, conservare il completamento, non emettere un attestato incompleto, verificare diagnostica e recupero esplicito. Non eseguito.


## CERT-H — recupero attestati con job persistiti

Stato: test automatici della prima tranche in CI; collaudo operativo Joomla in attesa della seconda tranche UI.

- Con job assente, eseguire il task Scheduler: non deve mutare attestati o asset.
- Verificare che preview e scope siano legati alla revisione corrente e che una preview obsoleta venga rifiutata.
- Verificare admission idempotente, lease con fencing, checkpoint, retry e replay audit dopo commit.
- Verificare recupero selettivo solo degli asset anomali e rigenerazione completa esplicita; escludere pending e revocati.
- Confermare che la seconda tranche applichi ACL fresca, CSRF, conferma esplicita e stato paginato senza esporre PII nei log.


## MAT-01–03 — paginazione anteprime e limiti upload (0.70.15-dev)

Stato: In attesa. Su Joomla disposable, creare almeno 21 materiali di corso e 21 della stessa lezione; verificare pagina iniziale, successiva, precedente e offset oltre l’ultima in gestione, aula e anteprime. Selezionare solo una parte per la preview pubblica e verificare che file privati e versioni non correnti non compaiano né siano consegnati. Impostare 1 MiB e caricare file di testo validi di 1 MiB e 1 MiB + 1 byte in entrambi gli ambiti: il primo è accettato entro le soglie PHP, il secondo è rifiutato, senza collegamento o blob. Ripetere con upload_max_filesize e post_max_size inferiori al limite JD Learn su hosting supportati, registrando configurazione e risultato. Non dedurre il collaudo reale dalla CI.

## ISC-05/08 — rinnovo accesso e livelli Joomla (PR #1277)

- AC-26: con uno studente già iscritto e con progresso, revocare/ripristinare il livello Joomla e riprendere la stessa iscrizione. Sospendere e riattivare dal roster; edizione, versione, percentuale, tentativi e attestati storici rimangono invariati. La riattivazione non estende la finestra. Ripubblicare la stessa versione: nessuna nuova edizione. Pubblicarne una nuova: edizione default distinta e storico precedente conservato.
- AC-60/79: associare a un percorso pubblicato due corsi con livelli differenti; con un account autorizzato soltanto a uno, verificare che l'altro non permetta avvio, URL aula, completamento o materiali protetti. Provare le anteprime esplicitamente selezionate Testo/Documento come ospite: nessuna iscrizione, progresso o attestato; i normali URL protetti restano negati. Ripetere con revoca del livello nella sessione corrente.
- Esito manuale: in attesa. Coorti e rinnovi formativi avanzati non sono inclusi nella 1.0.0.

## PRO-04/05/06 — progressi e concorrenza (PR #1278)

- AC-44: con due sessioni/dispositivi sullo stesso video, guardare intervalli sovrapposti a velocità diverse (1x, 1,5x, 2x se supportate), mettere in pausa, saltare e riprendere. Verificare unione senza doppio credito, soglia esatta e conflitto della ripresa obsoleta senza regressione del progresso.
- AC-05/30: per YouTube, Vimeo, Cloudflare Stream e HTML5 provare capacità incomplete, rifiuto del grant, errore temporaneo del player, consenso revocato e evento ended tardivo. Nessun credito né conversione implicita in regola manuale; ripristinare il provider e verificare la regola editoriale.
- AC-07/37/81: con corso a due lezioni obbligatorie testo/video e attestato attivo, completare simultaneamente da sessioni indipendenti; ripetere le richieste dopo perdita di rete. Una sola conclusione, un solo attestato e una sola notifica; contatori, data e storico invariati. Ripetere con quiz e browser/dispositivi reali.
- Esito manuale: in attesa; le regressioni CI non equivalgono a collaudo Joomla su ambienti/provider reali.

## MAIL-01/02/03 — verifica candidata PR #1291

Stato manuale: **Non eseguita**. Fixture disposable: `tests/joomla-smoke.php` e `tests/joomla-publication-review.php`.

- MAIL-01: personalizzare oggetto, testo, HTML e opzioni di modelli IT/EN tramite Joomla; aggiornare il pacchetto senza disinstallare. Verificare che soltanto i placeholder legacy vengano normalizzati; ripetere l'upgrade e confrontare il contenuto.
- MAIL-02: studente e gestore eseguono richiesta, conferma, iscrizione amministrativa, sospensione, riattivazione, annullamento e completamento da quiz e lezione. Controllare una notifica per transizione reale, nessun duplicato sui retry, lingua, destinatario e consegna SMTP.
- MAIL-03: attivare/disattivare preferenze globali e locali, programmare rilascio assoluto e relativo e modificare una scheda editoriale. Solo gli iscritti autorizzati interessati devono ricevere l'avviso. Pubblicare una copia didatticamente identica e una significativa; migrare gli iscritti e impostare limite Scheduler a uno. La prima migrazione non genera mail, quella significativa viene elaborata nel batch successivo. Ripetere, revocare ACL e verificare assenza di duplicati e invii non autorizzati. Provare carico rappresentativo e SMTP reale separatamente.

## Visual-03 — AC-138/139 (in attesa)

- Iscritto: aprire corso con più moduli e lezioni testo, audio, video, quiz e materiali; verificare programma a destra, modulo corrente aperto, pulsante operabile da tastiera, chiusura con ampliamento contenuto. A 360/768 px e in template a colonna stretta il programma parte chiuso; senza JS resta leggibile.
- Verificare navigazione consentita, lezione bloccata, stato didattico distinto dal player, salvataggio reale ed errori persistenti. Nessuna mutazione al cambio layout.
- Ospite: aprire anteprima pubblicata di testo/documento, verificare corso/docenti pubblicabili, contenuto, materiali esplicitamente autorizzati e ritorno al corso; tentare anteprima non pubblicabile e URL privato: nessun accesso o tracciamento. Nessun esito manuale anticipato.

## Visual-04 — accettazione Joomla separata (AC-140–143)

- AC-140: con menu dedicato e account con/senza iscrizioni, verificare titolo menu, tre contatori e attestati, link ai filtri, ripresa autorizzata e titolo lezione, anteprime limitate e stati vuoti. Provare revoca accesso e viewport stretto.
- AC-141: verificare filtro e paginazione SEF/non SEF, ordine per attività, cover presente/assente, docente pubblico, progresso e azioni Inizia/Riprendi/Rivedi. Dopo scadenza lo storico resta ma non la CTA aula; verificare download proprio.
- AC-142: verificare griglia, titolo, data, codice, disponibilità effettiva e generazione PDF su richiesta, stato vuoto e tentativo di accesso con altro account; nessuna azione amministrativa.
- AC-143: verificare titolo menu, form e tastiera, adesione esplicita, conferma pendente, conferma effettiva, revoca e feedback Joomla; comunicazioni operative invariate.

Registrare esiti manuali nella matrice solo dopo verifica effettiva. Le verifiche automatiche non costituiscono accettazione Joomla.

## Visual-05 — UI-17 (AC-144)

Stato: In attesa. Su Cassiopeia e template alternativo, desktop e 360 px: aprire come studente autorizzato quiz a risposta singola/multipla, a tempo e senza limite; verificare condizioni, avvio esplicito, ripresa dello stesso tentativo, navigazione e focus fra domande, conteggi e cancellazione. Interrompere rete durante il salvataggio, ripristinarla e verificare riscontro reale; annullare la conferma consegna, poi confermare con domande senza risposta. Provare proroga, scadenza con risposte non salvate, revoca ACL e due schede. Verificare risultato, storico e revisione corretta/errata con testo, colore e icone solo quando la policy lo consente; tentativo invalidato senza soluzioni. Nessun nuovo tipo o criterio di valutazione. Registrare esiti separatamente.


## Visual-06 — UI-18–21 (AC-145–148)

Stato: In attesa. Installare il pacchetto candidato su Joomla con Cassiopeia e un secondo template; verificare 360/768/1280 px e contenitori stretti. AC-145: catalogo percorsi, titolo menu personalizzato, cover valida/mancante, CTA, paginazione, conteggi dei soli corsi visibili. AC-146: scheda percorso con cover verticale integra, passi ordinati, docente e metadati pubblici, ospite e studente con iscrizione disponibile/scaduta, corso invisibile senza ID o link; progresso server e nessuna iscrizione cumulativa. AC-147: categorie miste con/senza immagine locale, media non valido, lingua e ACL del ramo, conteggio dei corsi visibili e gerarchia. AC-148: singola categoria con sezioni indipendenti, entrambe vuote o una sola disponibile, filtri e paginazioni, card condivisa e override indipendente, layout elenco/griglia, focus e zoom 200%. Registrare esiti, versione e screenshot anonimizzati separatamente. Test strutturali e CI non equivalgono a collaudo grafico Joomla.


## Visual-07 — UI-22–24 (AC-149–151)

Stato: In attesa. AC-149: elenco docenti, titolo da menu, griglia 3/2/1, foto valida/mancante, iniziali, ricerca letterale, conteggi per ACL/lingua, paginazione e opzioni menu disabilitate. AC-150: profilo completo e layout corsi con avatar compatto, campi nativi autorizzati, nessuna duplicazione docente corrente, co-docenti pubblici, card condivisa e override, ricerca e paginazione, docente senza corsi. AC-151: account autorizzato e non autorizzato, foto corrente e campo media, alt, salvataggio, validazione, input conservato, annullamento e token CSRF; i campi amministrativi non sono modificabili da questo form. Cassiopeia e template alternativo, desktop/tablet/mobile, focus tastiera e zoom 200%. Registrare esiti e screenshot separati dalla CI.

## Visual-08 — UI-25/26 (AC-152/153)

Stato: In attesa. Come guest verificare GET non mutante, POST con CSRF, link valido/scaduto/usato/malformato, falso `done=1`, esito positivo e negativo, ritorno ai corsi e preferenze. Nessun dato personale o token nella destinazione; nessuna modifica alle iscrizioni. Su Cassiopeia e template alternativo verificare tutte le 17 viste e `teacher/courses` a 360/768/1280 px e con contenitore stretto: titoli, card, azioni, stati, spazi, override e stile essenziale, focus e ACL. Registrare esiti manuali separatamente.

## Visual-09 — UI-27 (AC-154)

Stato: In attesa. Su Joomla disposable e poi ambiente di collaudo, provare tutte le viste e `teacher/courses`, Cassiopeia e template indipendente, override e stile essenziale. Verificare contenitori stretti, viewport 320/768/1280, zoom 200%, IT/EN, titoli lunghi, stati vuoti/completi, focus, tastiera, contrasto, screen reader, ruolo e ACL. La fixture Chromium controllata e le suite HTTP non sostituiscono il collaudo manuale. Registrare risultati osservati separatamente.
