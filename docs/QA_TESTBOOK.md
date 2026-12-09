Warning: truncated output (original token count: 131147)
Total output lines: 3788

## SECDEV-06 — segreti, storage e dati (AC-115)

**Stato: In attesa.** Su installazione isolata e account Stream di prova, impostare `env:JLMS_SECRET_NOME` e verificare che un valore letterale/non valido sia respinto prima del salvataggio; non inserire credenziali vere nei form. Cambiare il valore server e verificare il nuovo accesso; rimuoverlo e controllare il fallimento chiuso. Ispezionare DB, export Privacy, log, browser, ZIP e backup con dati fittizi; il token playback temporaneo è destinato soltanto al discente autorizzato, non è la credenziale amministrativa. Con due studenti controllare no-store, isolamento e assenza feedback quiz anticipato. Verificare protezione storage, backup/chiave Joomla e proxy reali. Eventuali token letterali precedentemente salvati richiedono sostituzione, rotazione e riesame di copie/log. Nessun esito manuale presunto.

## PVD-01/02/03 — PR #1335

Stato: In attesa. AC-97/98: installare il package, verificare quattro plugin jlmsvideo, abilitazione e configurazione distinte. AC-99: iscriversi a un corso con quattro lezioni video; avviare, mettere in pausa, attendere un salvataggio e riprendere. Verificare assenza di messaggi di stato ordinari, progresso confermato, errore di sorgente con avviso funzionale senza dettagli SDK, revoca del consenso, cambio lezione e completamento server. Provare IT/EN. Nessun esito manuale anticipato.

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

## CORE-18/20/21/12 — stato implementativo al 7 dicembre 2026

**Verifica automatica:** CORE-20/native_completeness è coperto nel perimetro software dalla mappa eseguibile `tests/secdev02-engineering-signoff.py`; il workflow CI esegue le regressioni Joomla/HTTP richiamate per toolbar, Search Tools, paginazione, azioni del programma, filtri invalidi e recupero dell’input. CORE-12/media_providers è stato riconciliato con #1325; CORE-21/private_cache è già implementato con matrice endpoint e test multi-sessione. CORE-18 include template, eventi e coda nel codice; SMTP effettivo e personalizzazioni installate restano prova esterna.

**Collaudo manuale Joomla: In attesa.** Per AC-02/67, AC-13/24/57, AC-38/75 e AC-53/74/126/127/132 seguire i passi e i risultati attesi in [rapporto di riconciliazione](CORE_18_20_21_12_RECONCILIATION_2026-12-07.md). Non registrare la CI come prova di SMTP reale, proxy/CDN, ruoli/browser o resa visuale. Annotare sito/versione Joomla, account e ruolo, configurazione, precondizioni, esito e data.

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

**Stato corrente:** SECDEV-02 4/4 software candidato #1341; il gate `tests/secdev02-closure-readiness.py --require-complete` è obbligatorio per l'implementazione, non certifica AC-111. Su sito isolato registrare patch PHP/Joomla, compat6 disabilitato, installazione/upgrade e flussi nativi, preservazione dei file core e configurazioni/servizi effettivi. Stato manuale: In attesa. Nessuna autorizzazione alla pubblicazione stabile.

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
- **Stile:** `python3 tests/secdev07-style-gate.py --self-test` e `python3 tests/secdev07-style-gate.py --base-ref origin/main` (Ruff E4/E7/E9 su tutte le sorgenti; nessuna nuova violazione ammessa, debito storico conteggiato); con `tests/secdev07-language-syntax.py` e `php -l` già in CI.
- **Dipendenze e segreti:** build del pacchetto seguita da `tests/sec-p2-dependency-gate.py` e `tests/sec-p2-source-gate.py`, con fixture di terze parti, secret e workflow SHA non validi. Confrontare il pacchetto con la lista approvata di 12 ZIP figli.
- **Collaudo Joomla:** invariato; verificare hosting, core, runtime, librerie di sistema, log, segreti e review delle vulnerabilità sulla candidata finale. Nessuna accettazione Joomla implicita.

## SECDEV-07 — Sintassi multi-linguaggio e fixture negative (21/11/2026)

**Test automatici:** eseguire `python3 tests/secdev07-language-syntax.py --self-test` (due casi validi e due invalidi) e `python3 tests/secdev07-language-syntax.py` (tutti i file Git tracciati Python/JS/MJS/CJS); il preflight della PR deve fallire per un sorgente sintatticamente non valido. Verificare indipendentemente `php -l` su tutti i file PHP nei job della matrice e `git diff --check`. Questa prova **non** chiude SAST/SCA completi o il criterio 02.

**Collaudo manuale:** nessuna nuova interazione Joomla introdotta; mantenere le prove SECDEV-07 già previste sul sito e la security review della candidata, senza promuovere stati di accettazione.

## SECDEV-07 — Processo tracciato di security assurance (21/11/2026)

**Test automatico:** `python3 tests/secdev07-assurance-gate.py` nel preflight `tools/check.py`; convalida dieci controlli di sicurezza, i riferimenti a sorgenti e test realmente presenti, l'invocazione nel runner CI e quattro gap non dichiarabili risolti. Le fixture negative simulano la rimozione di un controllo, di un rischio, di un test dal runner e un riferimento insicuro: tutti devono essere rifiutati. Eseguire anche le suite Joomla PHP/MySQL e PHP/MariaDB, test browser e install/upgrade prima del merge.

**Verifiche manuali di rilascio (in attesa):** registrare sulla build candidata esatta versioni e advisory Joomla/PHP/DB e servizi esterni, report di scanning SAST/SCA addizionale, revisione dei falsi positivi/non applicabilità, collaudo ACL/CSRF/IDOR negativo con ruoli di prova, log/segreti/backup su hosting e decisione SEC-P5; non riportare credenziali o dati di studenti. Questa tranche non sostituisce audit finale, penetration test o approvazione del sito.

## PRIV-C2 — Consultazione dei consensi nel backend (SEC-P3)

**CI:** il test Joomla DB verifica il servizio `ConsentAuditService::page` con l'utente autorizzato e l'account senza permessi, il solo record corrente `revoked` della fixture, la whitelist di campi e l'assenza di dati segreti. Il gate statico verifica permessi, markup GET-only, IT/EN e nessun campo SMTP/token.

**Collaudo manuale pendente:** in JD Learn → Coda email aprire il pannello consensi con un amministratore con `jlms.audit.view`; ricercare per ID utente, verificare stati pending/confirmed/revoked e timestamp; cambiare lingua IT/EN, paginare. Ripetere con ruolo che possiede `core.manage` ma non `jlms.audit.view` e con ospite: accesso negato. Confermare che i dati del registro Joomla della privacy policy non cambiano, che la revoca MAIL-11 interrompe invii successivi e che il pannello è sempre read-only.

**Regressione audit immutabili:** inserire una campagna di test attribuita all'utente A: sia preflight Joomla Privacy che invocazione diretta della rimozione devono rifiutare l'operazione; i dati non devono cambiare. Dopo la rimozione controllata della campagna fixture, verificare che la richiesta positiva torni disponibile. Non alterare campagne reali per ottenere lo sblocco.

**Regressione di anonimizzazione estesa:** con account A che ha pubblicato/modificato contenuti e riconciliato una mail di B, richiedere la rimozione privacy di A; i riferimenti opzionali `created_by`, `modified_by`, associazione docente/soggetto e `reconciliation_by` devono diventare null, mentre contenuti e recapiti di B restano integri. Ispezionare separatamente gli audit che richiedono un identificativo obbligatorio e registrare la decisione del titolare.

## SEC-P3 — gate completo software e accettazione separata (21/11/2026)

**Automatico:** `tests/sec-p3-data-inventory.py` confronta le 47 tabelle del DDL installabile con il registro strutturato e fallisce su tabella nuova non classificata, campo retention mancante o duplicati. `tests/joomla-smoke.php` esegue su PHP/MySQL e PHP/MariaDB, con due utenti distinti, export com_privacy del solo soggetto, consenso MAIL-11 nei tre stati, vincoli sulle email in coda, rimozione dei token, anonimizzazione dei diagnostici e invarianza dei dati del secondo utente. Non assumere superamento prima della CI.

**Accettazione manuale non eseguita:** predisporre due account realmente distinti sul sito di prova. Per A creare iscrizioni, progressi, risposte quiz, notifiche, consenso pending/confirmed/revoked e un attestato; per B dati separati. Verificare export A e B via interfaccia Joomla, nessuna contaminazione; richiedere rimozione di A, prima bloccata da mail pendenti e attestato emesso, poi con condizioni autorizzate, e verificare che B non cambi. Eseguire una seconda esportazione, controllare diritti/ACL amministratori e log. Testare backup/ripristino con replay delle richieste completate prima dell'apertura del sito, verificando copie esterne e tempi di conservazione del titolare. Registrare su testbook build, esito, browser, identità di ruoli non personali, screenshot redatti e decisioni di retention.

**Distinzione obbligatoria:** CI positiva = prova del software; non prova policy privacy approvata, backup esterni bonificati o accettazione manuale. Guida IT/EN: `docs/SEC_P3_PRIVACY_OPERATIONS_1.0.0.md`.

## SEC-P3 — esportazione e anonimizzazione coda email (PR #850; 21/11/2026)

**Automatico:** `python3 tests/sec-p2-p3-guard.py` verifica che il dominio com_privacy consegne email selezioni esclusivamente `template_id`, `state`, `created_at`, `sent_at` per il destinatario richiesto, escluda dati destinatario/template/segreti/diagnostici, e che la rimozione dei record terminali azzeri anche `last_error`. Conservare i blocchi per mail `pending`, `retry`, `sending` e per altre dipendenze di retention. Verificare la CI su entrambi gli ambienti Joomla.

**Manuale — in attesa:** creare utenti A/B e notifiche con stati terminali/attivi e un diagnostico fittizio non sensibile. Nell'export Joomla Privacy di A controllare la presenza del solo storico A con quattro metadati e nessun dato B. Dopo l'anonimizzazione A, verificare redazione anche di `last_error`, conservazione di stato/contatori e assenza di rimozione se esistono righe attive. Ripetere con account privo di notifiche, IT/EN, privilegi amministrativi differenti, e controllare regressioni su attestati, consensi e task email. Registrare build, data ed esiti senza trascrivere dati personali.

**Limite:** questa tranche non completa da sola SEC-P3/criterion_01 o criterion_02; restano mappa generale trattamenti e retention, backup e verifica con account.

## SEC-P2 — registro dei finding e risk review (21/11/2026)

**Automatico:** eseguire `tests/sec-p2-findings-gate.py`; il registro `docs/SEC_P2_FINDINGS_1.0.0.json` contiene severità, mitigazioni e prove. Le fixture negative devono bloccare finding critical/high del codice non risolti, clearing fittizio dei rischi hosting e marker di mitigazione assenti. **Manuale separato:** audit di video legacy nel webroot e GET/HEAD/Range, verifica patch Joomla/PHP, CSP/header e log reali; un finding alto esterno non risolto blocca il rilascio. Riferimento: `docs/SEC_P2_FINDINGS_1.0.0.md`.

## SEC-P2 — inventario first-party delle dipendenze distribuite (21/11/2026)

**Automatico:** il builder rifiuta candidate ZIP con più o meno di 12 estensioni e con composer/npm/vendor/binari non revisionati. La CI esegue `tests/sec-p2-dependency-gate.py` con fixture negative e il builder invoca lo stesso inventario prima della scrittura. **Manuale separato:** sul sito di prova valutare le versioni reali di PHP/Joomla/DB, CSP e log/provider, e il rischio dei file video legacy. L'assenza di package-manager nel file ZIP non certifica le dipendenze della piattaforma.

## SEC-P2 — audit dei segreti nello storico Git (automatico, 21/11/2026)

Verificare nella CI `tests/sec-p2-history-scan.py` (fixture con segreto poi eliminato e workflow) e `tools/sec_p2_history_scan.py` (storia Git reale su componenti, plugin, libreria, package e workflow, senza stampare contenuto). Il gate deve fallire per finding o file non verificabile. **Questo test non è il collaudo manuale del sito**: CSP, log/provider, host e legacy video sono da collaudare separatamente. Nessuna dichiarazione di assenza totale di credenziali è giustificata dalla sola ricerca di pattern.

## SEC-P2 — hardening della ZIP e gate builder (21/11/2026)

- [ ] Su commit candidato eseguire `python3 tests/sec-p2-package-scan.py` dopo la build: i file con traversal, drive Windows, symlink Unix, duplicati con case-fold, credenziali e archivi nidificati malevoli devono essere rifiutati; l'archivio Joomla legittimo supera la verifica.
- [ ] Eseguire build dev e candidata stabile con `tools/build.py`, verificando che lo scanner sia invocato **prima** di scrivere ZIP e checksum in entrambi i percorsi.
- [ ] Sul sito di prova registrare le versioni **effettive** di PHP/Joomla, esiti advisory, CSP/referrer/cookie, log SMTP/provider, file legacy e headers HTTPS, controlli di segreti su history e findings high/critical. Nessuno di questi esiti viene dedotto dalla CI.

## DOC-04 — verifica dei contratti tecnici e delle procedure (21/11/2026)

La mappa in `docs/TECHNICAL_CONTRACTS_1.0.0.md` documenta l'identità di package/componente/libreria/plugin, la distribuzione dei 12 costituenti e le procedure di build e verifica. **Pendente**: collaudo dell'inventario DDL sul database reale di prova, installazione e upgrade; riproducibilità del package su checkout identico, hash ZIP interno, verifica UI/provider/ACL. Registrare commit, build, ambiente, checksum e risultati prima della promozione di DOC-04. Nessuna accettazione manuale attribuita da questa sola PR.

## UI-07 — inventario completo viste/partial e collisioni DOM (21/11/2026)

Verifiche automatiche: `tests/frontend-dom-contracts.py` confronta tutte le 17 viste e quattro partial con la mappa versione 1.0.0, le dipendenze di inclusione, gli ID/classi e il manifest del package. `tests/frontend-dom-runtime.py` prova collisioni tra root componente, navigazione partial e modulo Joomla di terze parti e i due selector CSS indipendenti. La CI Joomla conserva le prove HTTP DOM per catalogo, categorie e viste personali. Un drift del contratto o un partial non censito devono far fallire il gate.

**Accettazione manuale pendente:** su template Joomla effettivi verificare ciascuna delle 17 viste e tutte le varianti condizionali, pagina con moduli pubblicati nella stessa posizione, due temi CSS indipendenti, override precedenti, responsive e navigazione da tastiera (AC-34, AC-93). Registrare build, screenshot redatti, DOM degli ID, browser, ruoli ed esito; la mappatura completa non costituisce automaticamente collaudo superato.

## DOC-07 — diagnosi di configurazione sicura (20/11/2026)

La sezione **Verifiche di configurazione** nella dashboard amministrativa deve comparire soltanto con `core.manage` su `com_jlms`. La matrice locale `tests/doc07-configuration-diagnostics.php` esercita task assenti, invalidi, duplicati, disabilitati, falliti, tardivi, in attesa, operativi e sconosciuti; plugin video mancanti, disabilitati, non registrati, non configurati, pronti e sconosciuti. I controlli non trasmettono token, non cambiano configurazione e non eseguono SMTP, task o player. Il gate `tests/doc07-safe-operations.py` verifica ACL, markup read-only, output codificato, IT/EN e istruzioni che non propongano aggiramenti.

**Collaudo manuale Joomla ancora da eseguire:** verificare con amministratore, docente e gestore privo di ACL che visibilità e messaggi IT/EN siano corretti; alterare solo fixture usa-e-getta per simulare task duplicati, regole invalide e plugin disattivato; confermare assenza di invii, mutazioni o segreti. Verificare separatamente configurazioni storage, SMTP, Cloudflare e procedure di recovery. La classificazione implementativa DOC-07 non equivale all'accettazione del rilascio.

## PBASE-02 — specifiche dei quattro plugin, chiusura implementativa 20/11/2026

Eseguire `python3 tests/provider-doc-contract.py`: devono essere riconosciute tutte e quattro le guide locali, confrontati manifest/parametri con tipi/default/vincoli e rifiutata dalla fixture negativa la guida priva di un capitolo obbligatorio. Il builder richiama `validate_provider_guides` e impedisce la distribuzione di documentazione incompleta. **Accettazione Joomla non eseguita**: provare separatamente YouTube, Vimeo, Cloudflare Stream e HTML5 su installazione reale con account e video autorizzati, ACL, consenso, errori, ripresa, upgrade, disattivazione e backup/ripristino. La chiusura implementativa del requisito non certifica disponibilità, corretto funzionamento degli SDK o superamento del collaudo manuale.

## HTTP-06 — endpoint core, prove negative su Joomla

## HTTP-06 — confini richiesta core, 20/11/2026

Test HTTP automatici su Joomla usa-e-getta: `enrollment.resume` respinge POST (405); `lesson.begin` respinge payload oltre 4096 byte (413 e JSON `COM_JLMS_INVALID_INPUT`); `video.save` respinge payload oltre 75000 byte (413 e JSON `COM_JLMS_VIDEO_EVENTS_INVALID`) senza esporre il riferimento media. In collaudo manuale verificare anche assenza di side effect su iscrizioni, sessioni, progressi e coda. La sola integrazione dei test non equivale all'accettazione sul sito reale; gli altri contratti e casi AC restano aperti.


- [ ] Eseguire `tests/learning-http.py` sulla candidata con GET `enrollment.start/request`, `lesson.complete/begin` (405), POST senza CSRF (403), task inesistenti (404), ripetizione iscrizione e mantenimento dei progressi.
- [ ] Eseguire `tests/video-http.py` con GET sui quattro task `video.playback/save/renew/close` (405 JSON), CSRF assente (403 JSON), task sconosciuto (404) e nessun riferimento provider in errori.
- [ ] Verificare DB prima/dopo gli errori, code di eventi e corsi in stati non accessibili; provare ruoli, oggetti, lingue, CSRF, cache e rete realmente configurati con account di prova.
- [ ] Registrare l'esito con build e ambiente per ogni caso della baseline core; non trattare i casi di fase 2 come prerequisiti stabili. Dettagli `docs/HTTP_06_CORE_EDGE_CONTRACTS_1.0.0.md`.

## UI-07 — contratti DOM a runtime e CSS custom (da collaudare)

- [ ] CI `tests/frontend-dom-runtime.py` rifiuta ID `jlms-* ` duplicati e classi CSS fuori dalla radice; `tests/categories-http.py` e `tests/dashboard-http.py` verificano HTML effettivamente renderizzato su Joomla, due stati SEF e navigazione personale.
- [ ] In Joomla di prova, caricare il catalogo con una personalizzazione `#jlms-courses .jlms-course-card` e la dashboard con `#jlms-dashboard .jlms-my-course` usando due template/override indipendenti e verificare che non si influenzino reciprocamente.
- [ ] Verificare, su tutte le 17 viste, unicità di ID con moduli contemporanei, layout condizionali, mobile/desktop, lingue IT/EN, quiz/audio/video e accessibilità tastiera.
- [ ] Registrare ambiente, versione, screenshot/risultato senza dati personali prima di chiudere UI-07/versioned_maps.

## SEC-P2 — patch level PHP e hosting (da verificare)

- [ ] In CI, il test `tests/sec-p2-php-security-floor.php` rifiuta PHP 8.3 fino alla 8.3.36 e PHP 8.4 fino alla 8.4.27; confermare esito verde sui runner con patch aggiornate.
- [ ] Sul sito Joomla di prova, raccogliere versioni effettive PHP e Joomla e confermare patch vendor o backport documentati, senza divulgare percorsi/URL.
- [ ] Verificare regressioni provider, CSP, log, segreti e storage video con i controlli SEC-P2 già documentati prima del sign-off.

## SEC-P2 — checklist di chiusura hardening (da eseguire)

- [ ] CI: `tests/sec-p2-source-gate.py` valida sorgenti distribuiti e workflow GitHub con pin SHA, con negative fixtures per chiavi e tag mobili.
- [ ] CI: `tests/sec-p2-package-scan.py` valida tutti gli archivi interni della ZIP Joomla con i test negativi; confrontare digest SHA-256 build e artifact.
- [ ] Raccogliere evidenze SCA/advisory per versioni reali Joomla/PHP/DB, strumenti server, dipendenze CI e SDK provider; classificare ogni critical/high e motivare trattamento.
- [ ] Verificare su Joomla e server di prova CSP (iframe/script/connect), HTTPS, nessuna trasmissione di token nei log/URL/referrer, ClamAV e ffprobe quando configurati.
- [ ] Eseguire controllo non distruttivo su storage legacy e prove GET/HEAD/Range su installazione reale; nessun video privato direttamente esposto.
- [ ] Registrare esito, build, ambiente e firmatario del gate SEC-P2; non approvare release finché manca una prova obbligatoria.

## SEC-P2 / SEC-P3 — seconda tranche (da collaudare)

- [ ] CI: package ZIP e 12 archivi costituenti senza file sensibili, path traversal o firme di segreti riconoscibili; fixture negative devono essere rifiutate.
- [ ] Joomla Privacy: con mail queue `pending`/`retry`/`sending`, preflight e rimozione diretta devono negare l'operazione senza effetti collaterali.
- [ ] Con mail queue `sent`/`failed`/`skipped`, la rimozione deve dissociare destinatario e azzerare nome, email, template_data, riconciliazione e token di revoca; il record tecnico resta.
- [ ] Testare combinazioni di consenso opt-in, revoca, mail inviata e stato terminale, attestati, progressi, backup/log su Joomla reale; non marcare i gate conclusi prima di approvare retention e accettazione.

## SEC-P2 / SEC-P3 — hardening e privacy (PR consolidata, da collaudare)

- [ ] In CI `tests/sec-p2-p3-guard.py`: directory webroot di prova vuota → esito 0; file `.blob` e symlink → esito 2, senza cancellazioni o nomi personali nei log.
- [ ] Su server Joomla di prova, verificare il vecchio managed video root senza esportare path, confermare che la root esterna funzioni e che non rimangano `.blob` esposti.
- [ ] In Joomla Privacy, utente senza record vincolati: preflight e rimozione funzionano; con job/attestato/outbox: rimozione rifiutata anche quando invocata direttamente, senza side effect.
- [ ] Verificare esportazione e rimozione su account di prova con consenso pending/confirmed/revoked, token revoca, email in coda, progressi e attestati; registrare limitazioni e retention.
- [ ] Eseguire dependency/secret/vulnerability scan, controllo CSP/log e review del package candidato per completare SEC-P2; definire retention log/backup e decisioni del titolare per SEC-P3.

**Stato:** non eseguita accettazione Joomla manuale; i due gate non sono conclusi. Guida: `SEC_P2_P3_HARDENING_PRIVACY_1.0.0.md`.

## DOC-02 — capitoli manuale amministratore offline IT/EN (20/11/2026)

**Implementazione documentale:** 4/4 criteri sono coperti; la revisione statica delle 29 schermate e dei rispettivi capitoli IT/EN è registrata in `docs/DOC02_SCREEN_REVIEW_1.0.0.md`. `tests/doc02-admin-manual.py` verifica capitoli operativi, link e ancore dei manuali offline, e la matrice di revisione rispetto alle viste correnti. `tests/contextual-help-doc05.py` controlla ogni vista, pagina di aiuto localizzata e link relativo al capitolo. Il preflight include entrambi i gate; esito statico non equivale ad accettazione su Joomla.

**Manuale da eseguire:** su package Joomla installato, utilizzare il pulsante **Guida** in tutte le 29 viste per aprire capitolo e guida locale IT/EN; controllare indice, navigazione, accessibilità tastiera/screen reader, resa mobile e accuratezza rispetto alle schermate reali. Ripetere con amministratore autorizzato e account ACL limitato. Eseguire gli scenari di consenso e riproduzione per i quattro provider con account di prova, la gestione template e coda SMTP, PDF attestati, log/retention, backup e aggiornamento con dati esistenti. Registrare esiti e build; **non eseguito**.

## DOC-08 — copertura documentale e gate candidato 1.0.0 (20/11/2026)

**Prove automatiche:** `python3 tests/doc08-gate.py` verifica 21 flussi richiesti, guide non vuote, esclusione percorsi insicuri, duplicati, falsi stati accepted; `python3 tools/doc08_gate.py` applica il gate normale; `python3 tools/doc08_gate.py --release` deve restituire errore quando manca anche una sola prova manuale o la revisione finale. Collaudo statico NON equivale ad accettazione.

**Prove manuali da eseguire:** attraversare le procedure mappate con un amministratore inesperto, un docente e uno studente su build candidata; verificare link, reale risultato IT/EN, tastiera, ACL e comprensione delle istruzioni. Per ogni flusso raccogliere build, data, configurazione redatta, esito e file di evidenza versionato; soltanto allora passare la riga a passed. Controllare che tutti i flussi nuovi in scope entrino nella mappa e abbiano una guida prima della release. **Esito manuale: non eseguito**; release acceptance pending.

## DOC-07 — checklist ad alto rischio e diagnostica configurazione (20/11/2026)

**Automatizzato (gate statico):** `tests/doc07-safe-operations.py` in `tools/check.py` verifica la checklist dashboard, chiavi IT/EN e mapping per ACL correnti. Continuano i test `tests/scheduler-guidance.php`, `tests/provider-doc-contract.py` e gate dei provider. Non sono test funzionali HTTP o di autenticazione reale.

**Collaudo Joomla da eseguire:** (1) con gestore com_jlms abilitato verificare guida storage/corsi, mail solo se `jlms.audit.view`, attestati solo con `jlms.certificates.manage`; (2) con solo gestore com_scheduler mostrare unicamente la procedura scheduler e non indicazioni protette del componente; (3) senza permessi non mostrare la checklist; (4) browser IT/EN e lettore schermo sul `details/summary`; (5) simulare stato scheduler mancante, doppio, disabilitato, regole JSON invalide, ritardo e failure con messaggi azionabili senza link mutativi; (6) plugin video disabilitato/non configurato/non registrato; (7) configurazione storage video non privata e credenziali non disponibili: nessun segreto o bypass nelle istruzioni; (8) riprovare invii consentiti, rigenerazione attestati e archiviazione tramite flussi POST autorizzati e conservare dati dopo restore. Registrare esiti e build. **Collaudi manuali non eseguiti.**

## PBASE-02 — accettazione contratti dei quattro plugin (20/11/2026)

**Gate automatico:** `python3 tests/provider-doc-contract.py` e `python3 tests/provider-package-gate.py`; il package builder importa `tools/provider_doc_gate.py` e ora verifica per YouTube, Vimeo, Cloudflare Stream e HTML5 anche la corrispondenza dei parametri XML con il tipo Joomla, il default dichiarato e i min/max delle guide locali. Le tabelle non sostituiscono la lettura del runtime PHP, né una prova con account terzi.

**Collaudo Joomla da eseguire:** su build installata/aggiornata controllare per tutti e quattro i provider esistenza delle guide nel pacchetto, manifest/versione effettiva, configurazione conservata e messaggi in IT/EN; verificare account autorizzato e non autorizzato, consenso e revoca, avvio senza autoplay, durata, resume, replay a lezione completata, errore di rete, cambio CSP/plugin disabilitato e assenza di segreti nei log. Specifici: Vimeo caption quando disponibili; YouTube privacy enhanced e blocco embed; Cloudflare signed token/TTL/rinnovo, API con account di prova reale e origin policy; HTML5 MP4 storage fuori webroot, FFprobe, HEAD/Range/revoca. Registrare evidenza e risultato per ciascun provider. **Test manuale non eseguito**.

## UI-07 — contratto DOM frontend versionato 1.0.0 (20/11/2026)

**Gate automatico:** `python3 tests/frontend-dom-contracts.py` (invocato anche da `tools/check.py`) verifica la copertura delle 17 viste `default.php`, gli ID letterali, le classi `jlms-*`, le radici, gli override Joomla e i due selettori CSS di personalizzazione. Insieme a `tests/frontend-contract-hooks.py` conserva gli hook JS. Il controllo è statico, non prova il DOM eseguito né l'accessibilità WCAG.

**Comportamenti da testare manualmente su Joomla:** (1) applicare `#jlms-courses .jlms-course-card { border-radius: 1rem; }` in un template e verificare griglia, responsive e assenza effetti fuori dal catalogo; (2) separatamente applicare `#jlms-dashboard .jlms-my-course { padding: 1.5rem; }` in un altro template e verificare area personale e isolamento; (3) collocare moduli Joomla nella stessa pagina e analizzare con DOM inspector l'unicità degli ID, inclusi partial personali, schede e lezioni ripetute; (4) override dei layout di corso, categoria, aula, quiz, docente, attestati e preferenze, verificando hook JS, filtri, ACL, consenso e CSRF; (5) IT/EN, desktop/mobile, Chrome/Safari, tastiera e screen reader. Registrare browser, versione Joomla, build, screenshot/evidenza e risultato per scenario. **Accettazione manuale non eseguita in questa PR.**

## SEC-P1 — modello delle minacce consolidato e hardening storage video (20/11/2026)

**Review/gate automatici:** `tests/sec-p1-systematic-source-gate.py` legge l'intero runtime PHP distribuito, rifiuta primitive dinamiche non revisionate, controlla l'unico sink processo ffprobe e il trasporto HTTPS Cloudflare; `sec-p1-controller-gates.py` e `sec-p1-cross-surface-gate.py` preservano rispettivamente 37 controller e 10 plugin/3 task. **Test Joomla** `tests/joomla-video.php`: nessuna `video_storage_root` (503), root web pubblica (503), root privata esterna (riuscita). Nessun cambiamento intenzionale ai materiali PDF gestiti/cifrati.

**SEC-P5 / SEC-P2 ancora da eseguire:** cercare su installazioni aggiornate eventuali video plaintext `.blob` in `media/com_jlms/private`, mettere in sicurezza e migrare conservando i dati; testare upload/streaming con provider HTML5 in configurazione corretta, verificare rete e webserver Nginx, scansione, HEAD/Range, revoca, concorrenza e download diretto della directory privata. Eseguire pen test e analisi supply chain separati, senza confonderli con l'esito della code review SEC-P1.

## SEC-P1 — job comunicazioni: replay con contenuto cambiato (20/11/2026)

**Test CI Joomla disposable:** `tests/joomla-roster.php` accoda per un corso autorizzato un job comunicazione con `mutation_id` valido. Un replay identico deve restituire lo stesso ID senza duplicazioni; un replay con un nuovo oggetto (e relativo hash valido) e **stesso identificativo di mutazione** deve restituire 409. Verificare che il payload iniziale rimanga invariato, che non compaiano job aggiuntivi e che la fixture ripulisca job e action log. Esito da registrare nella PR.

**Comportamenti da collaudare sul sito:** preparare un messaggio a iscritti attivi, confermarlo una volta e ripetere il medesimo POST; verificare una sola operazione. Utilizzare lo stesso UUID con diverso testo, destinatari o template: ottenere conflitto 409 senza nuovo invio e senza modifiche alla prima comunicazione. Verificare anche due conferme quasi contemporanee e l'esito SMTP in ambiente isolato. **Collaudo manuale non eseguito.**

## SEC-P1 — revoca reale di sessione Joomla su stato e iscrizione manuale (20/11/2026)

**Suite HTTP CI:** `tests/enrollment-state-http.py` e `tests/manual-enrollment-http.py`. L'operatore delegato `cirosterreader` esegue il login reale e acquisisce una form autorizzata. La fixture PDO contrassegna poi come bloccato l'account in `#__users`, conservando cookie e form. Con la sessione precedente il servizio deve rifiutare GET/POST di stato e POST di ammissione manuale con HTTP 403; snapshot prima/dopo invariati. Gli script ripristinano il blocco e i gruppi nei propri `finally`. Esito da verificare nelle due configurazioni di CI Joomla.

**Accettazione manuale ancora in attesa:** ripetere con operatori delegati effettivi e seconda sessione amministrativa, includere POST senza token/alterati, revoca del solo permesso ACL di corso, altri corsi e ruolo studente. Completare audit SEC-P1 sulle altre superfici senza trasformare questi due HTTP test nella chiusura del gate intero.

## SEC-P1 — gate trasversale plugin, Scheduler, media e matrice evidenze (20/11/2026)

**Test automatico:** `tests/sec-p1-cross-surface-gate.py`, invocato da `tools/check.py`, controlla il set di 10 classi/plugin, l'inventario eventi e metodi pubblici, i tre task Scheduler, i limiti dei worker, l'accesso tramite LocalVideoService su GET/HEAD, il timeout e il divieto di redirect Cloudflare, gli hook Privacy e alcuni vincoli sulle transazioni. La matrice `docs/SEC_P1_THREAT_CONTROL_EVIDENCE_1.0.0.csv` esplicita i limiti di ogni riga; **non attribuire al gate statico il superamento di collaudi manuali o il completamento di SEC-P1**.

**Collaudo Joomla/HTTP da eseguire su installazione disposable con account fittizi:** eseguire task su ruoli differenti e verificare assenza di notifiche esterne non autorizzate; richiedere GET/HEAD/Range di file privati con sessione revocata, iscrizione di altro utente e corso estraneo; esportare/cancellare un account con iscrizioni, attestati, consensi e job pendenti; verificare provider con DNS e redirect ostili in rete isolata; acquisire evidenze redatte. Estendere ai rimanenti endpoint il test HTTP cross-role e classificare tutti i finding prima di promuovere SEC-P1. **Accettazione: in attesa.**

## SEC-P1 — tranche consolidata sicurezza amministrazione iscrizioni (20/11/2026)

**Automatizzato in CI Joomla disposable (da confermare):** test negativi di identità stale dopo blocco su `EnrollmentStateService::editor/apply`, `EnrollmentApprovalService::pending/decide` e `ManualEnrollmentService::editor/apply`. Tutti richiedono 403 con il vecchio oggetto `User`, verificano nessuna alterazione dei record e ripristinano `#__users.block` in `finally`. Riprovare la lettura positiva dopo lo sblocco. Le PR #802/#804 coprono roster e migrazione analogamente.

**Collaudo manuale Joomla ancora in attesa:** aprire con identità delegata le operazioni stato, approvazione, ammissione manuale, migrazione e roster; bloccare/revocare permessi da un secondo browser; ripetere URL/POST con token di sessione preesistente e verificare 403, risposte senza dati privati e assenza effetti DB/outbox. Ripetere per ospite, studente proprietario e non, docente del corso A e altro corso B, amministratore senza permesso specifico e autorizzato; verificare CSRF, replay, concorrenza e isolamento sulla stessa build Joomla candidata. Non dichiarare tali prove eseguite sulla base delle sole fixture CLI.

## SEC-P1 — migrazione iscrizioni: account operatore bloccato dopo login (20/11/2026)

**Regressione Joomla disposable:** `tests/joomla-enrollment-migration.php` verifica che `preview()` e `apply()` rifiutino con 403 un operatore bloccato dopo l'acquisizione dell'identità di sessione, senza modificare l'iscrizione né creare record di migrazione. Stato account ripristinato in `finally`, nuova preview positiva dopo lo sblocco. Esito CI da verificare.

**Comportamenti da testare sul sito di prova:** con operatore autorizzato aprire l'anteprima di migrazione; bloccarne l'account da un'altra sessione e provare anteprima e conferma dalla sessione precedente (403, nessun trasferimento). Ripristinare l'account; testare anche revoca di `jlms.enrollments.migrate`, docente abilitato al solo roster e ID di iscrizione appartenente ad altro corso. Verificare invariabilità DB e audit. **Accettazione manuale: in attesa.** SEC-P1 ancora aperto.

## SEC-P1 — roster: blocco operatore dopo login (20/11/2026)

**Test automatico da verificare in CI:** `tests/joomla-roster.php` usa account amministrativo di fixture in Joomla disposable, conserva la vecchia identità, blocca il record Joomla e richiede 403 a `EnrollmentRosterService::query()` e `filterOptions()`. Ripristina sempre lo stato `block` precedente in `finally`, poi verifica accesso consentito. Non è collaudo HTTP reale.

**Comportamenti da testare manualmente:** aprire roster e filtri con un amministratore autorizzato; da altra sessione bloccare l'utente, ripetere i due accessi con la prima sessione senza rifare login e verificare 403 e assenza di nomi/iscritti; sbloccarlo e verificare ritorno dei diritti effettivi. Ripetere con docente autorizzato, account senza `jlms.enrollments.manage` e corso estraneo, senza alterazioni delle iscrizioni. **Accettazione Joomla: in attesa.** Nessuna nuova funzionalità né modifica runtime.

## SEC-P1 — certificati amministrativi: blocco account dopo login (20/11/2026)

**Automatico:** test Joomla `tests/joomla-smoke.php` conserva l'istanza di identità autorizzata, blocca nel database l'utente associato senza ricaricare la sessione, poi richiede 403 per `adminList`, `adminDetail`, `adminUnissuedCompletions`, `adminDownload`, `adminRegenerate`, `adminRecoverMissing`, `adminRecoverHistorical`; l'account viene sempre ripristinato in `finally`. Il nuovo gate `tests/sec-p1-admin-identity.py` individua sette operazioni certificate admin e richiede che ognuna passi da `assertCertificateAdministrator` che ricarica account e ACL; verifica inoltre `Mailvariables/HtmlView` e il controllo fresco. Il blocco user non è una prova di revoke gruppo/ACL senza blocco.

**Manuale Joomla — In attesa:** in installazione disposable accedere come amministratore con `jlms.certificates.manage`, aprire lista/dettaglio e scaricare un PDF. Da altra sessione bloccare l'account o revocare il permesso dedicato, poi ritentare le URL e POST di rigenerazione/recupero senza nuovo login: richiedere 403, nessuna modifica audit/PDF. Ripristinare utente/ACL; ripetere la guida variabili email (accesso 403 dopo blocco), testare concessione valida e utente senza permesso dedicato. Registrare prove di entrambi i profili PHP/database e assenza PII nei log.

## SEC-P1 — produttori SMTP e identità Joomla obbligatoria (20/11/2026)

**Automatico:** tests/sec-p1-mail-recipient-identity.py, richiamato da tools/check.py, censisce i 13 produttori enqueue e il produttore enqueueAnnouncement, richiede ID Joomla e rifiuta nuove sorgenti non classificate. tests/joomla-smoke.php verifica su DB reale utente valido, bloccato, inesistente, email diversa o malformata. La prova strutturale non dimostra SMTP o ACL per endpoint.

**Collaudo Joomla manuale — In attesa:** con SMTP isolato, accodare messaggi per iscrizione, approvazione/rifiuto, completamento quiz/video, sospensione/riattivazione, iscrizione manuale, attestato, promemoria e annuncio opt-in; cambiare email o bloccare l'account prima di Scheduler e verificare skip/redazione senza invio. Per account immutato verificare consegna unica. Provare righe legacy senza ID, no dati personali nei log e pulizia fixture. Continuare ACL/IDOR HTTP e review plugin per SEC-P1.

## SEC-P1 — outbox corso, account bloccato/email stale prima di SMTP (20/11/2026)

**Automatico:** `tests/joomla-smoke.php` usa un account Joomla della fixture e `MailQueue::currentRecipient` per verificare: ID/email aggiornati ammessi, ID nullo/inesistente, email cambiata o non valida e account bloccato negati; ripristino in `finally`. Il dispatcher esegue la verifica sull'account nello stesso ciclo di invio, prima del trasporto, sulle righe con `recipient_user_id` e sempre su `com_jlms.course.message` (anche legacy senza ID, scartato); i produttori di messaggi corso persistono ID sia per corsisti sia per invio test. Nessun test SMTP reale.

**Collaudo manuale Joomla — In attesa:** con SMTP isolato e corsi/utenti fittizi, accodare un messaggio corso, cambiare l'email del destinatario prima dell'avvio task; verificare `skipped`, nessuna consegna al vecchio indirizzo e dati destinatario/payload eliminati. Ripetere bloccando account, e con account invariato (invio riuscito una sola volta). Verificare invio test al docente con ID, cambio email immediatamente dopo accodamento, comportamento delle vecchie righe senza ID e nessuna perdita di altri template email. Provare con entrambi i profili PHP/DB, pulire test e verificare nessun dato privato nei log.

## SEC-P1 — task Joomla e inventario 37 controller (20/11/2026)

**Automatico:** `tests/sec-p1-controller-gates.py` rileva variazioni non deliberate nei nomi controller, metodi pubblici e task consentiti. `tests/joomla-categories.php` verifica 404 per sette task non consentiti (`display`, `save`, `delete`, `purge`, `getModel`, `__construct`, `reassignother`) sulla classe Joomla reale, senza mutare categorie. Il task `reassign` conserva controlli POST/CSRF e ACL già presenti. Matrice: `docs/SEC_P1_CONTROLLER_DISPATCH_1.0.0.md`.

**Collaudo manuale Joomla — In attesa:** in un'installazione disposable richiamare via HTTP `administrator/index.php?option=com_jlms&task=categoryreassignment.display` e `...reassignother` e richiedere 404; invocare `reassign` con GET (405) e POST senza token (403), poi con token/ACL corretti e con account delegato non autorizzato. Verificare nessuna mutazione dopo rifiuti, messaggi IT/EN e ripristino fixture. Prima di chiudere SEC-P1 eseguire la stessa matrice negativa sugli altri entry point, plugin e modelli.

## SEC-P1 — destinatario consenso e account Joomla aggiornato (20/11/2…81147 tokens truncated…bblico.
5. Opzione avanzata: storage privato esterno preconfigurato mantiene compatibilità file `.blob`; backup deve comprendere database, `media/com_jlms/private` e secret del file Joomla `configuration.php`.


### Regressione 503 attestato in attesa PDF su hosting condiviso (#564, PR #565)

Aggiornare JD Learn, lasciare il percorso di archiviazione personalizzato vuoto e usare un attestato già emesso `pending_render` su un hosting con `open_basedir` o temp di sistema non accessibile: scaricare dal frontend come titolare. Il PDF deve essere generato direttamente nello storage protetto, stato `ready`, secondo download invariato. Non deve essere creato alcun PDF temporaneo non cifrato nella webroot o nella directory PHP globale. Se ancora 503, consultare il log Joomla nella categoria `com_jlms` e rilevare esclusivamente la fase `logo`, `pdf`, `storage` o `database`, senza pubblicare dati personali, percorsi o chiavi. Verificare logo configurato come JPEG valido e cartella gestita scrivibile. Testare inoltre rigenerazione tecnica e due database.

### Collaudo attestati con logo PNG e recupero di PDF in attesa — PR #566 integrata

**Esito collaudo utente (17/11/2026, Joomla 6.2.0):** dopo l'installazione dell'artefatto della [PR #566](https://github.com/jeckodevelopment/jd_learn/pull/566), confermato il download funzionante dell'attestato preesistente bloccato da HTTP 503 con logo PNG. Diagnosi originale log: `phase=logo`, runtime `error_code=503`. Merge `81df4e888e12b48a6ac25705afa5e18d71cf2c67`; [CI 4/4 verde](https://github.com/jeckodevelopment/jd_learn/actions/runs/44106325701); [pacchetto JD-Learn-0.57.7-dev](https://github.com/jeckodevelopment/jd_learn/actions/runs/44106325701/artifacts/14338442764). **Non ancora documentate come verificate:** conferma backend dello stato `ready`, immutabilità seriale e snapshot mediante confronto, altri formati e trasparenza, ACL/HEAD, backup/ripristino e recupero di completamenti senza emissione.


1. Installare aggiornamento senza disinstallare il componente. Conservare un certificato già emesso con stato **In attesa PDF** e logo PNG congelato nel suo snapshot.
2. Accedere come studente proprietario e scaricare. Verificare passaggio a **Pronto**, PDF integro, logo leggibile e codice/data/identità invariati; ripetere il download senza emissione duplicata.
3. Provare nuovi loghi JPEG, PNG, GIF, WebP e AVIF (ultimi secondo GD PHP), includendo PNG trasparente; verificare sfondo bianco, layout e PDF corretti.
4. Provare immagine inesistente, formato non consentito e utente diverso: errore controllato senza fuga di contenuti; i documenti validi non devono essere alterati.
5. Per iscrizione completata senza alcun record attestato, usare **Attestati → Corsi completati senza attestato**, distinguendo cause configurative e recupero storico esplicito; non duplicare i record pending.
6. Controllare log `com_jlms`, audit e compatibilità storage; eseguire `php tests/certificate-raster-logos.php` in CI con GD.

### CERT — recupero puntuale delle iscrizioni completate senza emissione

1. Pubblicare un corso di prova in modalità apprendimento con attestati abilitati; creare un'iscrizione completata **senza record certificato** (fixture controllata). In Attestati → Corsi completati senza attestato, la diagnosi deve essere **Emissione attesa ma assente** e deve apparire il pulsante **Recupera attestato mancante**.
2. Inserire motivazione (almeno 8 caratteri), confermare e inviare. Verificare una sola emissione, data completamento originale, record documento `pending_render`, audit `missing_issuance_recovery`, quindi download frontend → `ready`.
3. Ripetere il POST identico e verificare HTTP 409 e nessun duplicato; provare studente anonimo o amministratore senza permesso, token CSRF assente, motivazione insufficiente, iscrizione non completata, regola `certificate_enabled=false`, preferenze disattivate o template assente.
4. Un documento già emesso `pending_render` deve rimanere escluso dalla lista: il suo download deve generare solo il PDF originale senza una seconda emissione.
5. Il recupero eccezionale di una versione storica con attestati disattivati resta distinto, con motivazione e conferma. Nessun recupero automatico o bulk.

## REL-03 / issue #379 — metadati dei manifest e nomi in Gestione estensioni

Eseguire aggiornamento tramite pacchetto JD Learn e controllare in **Sistema → Gestisci → Estensioni** che le 11 estensioni figlie (plugin, libreria e componente) e il package abbiano identica versione e data `creationDate` (visibile in colonna Data) e i nomi uniformi `JD Learn - ...`. Controllare installazione pulita, upgrade dalla precedente build, assenza di duplicati e funzionalità dei provider. La CI verifica gli ZIP interni con `tests/extension-manifest-metadata.py`, ma il risultato visualizzato dalla gestione Joomla è un collaudo manuale ancora da eseguire. Procedura dettagliata in `docs/RELEASE_METADATA.md`.

### Modalità didattica YouTube — collaudo in Joomla

1. In una lezione YouTube aprire l'aula: URL iframe su `youtube-nocookie.com`, `rel=0`; comandi nativi YouTube (volume, sottotitoli, pausa, barra, fullscreen) funzionanti e nessun overlay che copra il provider.
2. Completare la visione valida secondo la soglia didattica, attendere il salvataggio del progresso: soltanto dopo il riconoscimento server `lesson_completed=true` il riquadro esterno mostra **Lezione video completata**. Se disponibile, deve offrire **Lezione successiva** con URL Joomla corretto.
3. Testare lezione successiva non accessibile, lezione terminale, versione consultazione/non tracciata, preview, errore/offline e consenso revocato: nessuna navigazione verso contenuti bloccati e nessuna falsa dichiarazione di completamento.
4. Riprendere la riproduzione o interrompere/revocare il consenso: il riquadro si nasconde. Verificare progressi, copertura e resume invariati e che YouTube possa ancora mostrare consigli all'interno del suo iframe, non sopprimibili da JD Learn.
5. Verificare l'evento `ended` anche dopo un rinnovo della sessione/provider; nessuna regressione nel player HTML5/Vimeo/Cloudflare Stream. Test automatico `node tests/video-player.mjs`.

### P0 — verifica ripristino player dopo rollback PR #571 (PR #572)

1. Aggiornare senza disinstallare JD Learn. Aprire due lezioni YouTube, una mai vista e una già completata; verificare che **entrambe** mostrino il player e che premendo Play inizino a riprodurre il video.
2. Verificare pausa, fullscreen, sottotitoli, seek, salvataggio progresso e ripresa su Chrome e Safari dove disponibili, sia con nuovo grant sia dopo ricaricamento pagina.
3. Completare un video e verificare il riquadro nativo **sotto** al player (comportamento noto della PR #570); non deve apparire una schermata in luogo dell'iframe.
4. Verificare consenso negato/revocato e rinnovo sessione: niente riproduzione senza autorizzazione; nessun errore JS o regressione su Vimeo, HTML5 e Cloudflare Stream.
5. Registrare come collaudo positivo solo dopo conferma effettiva sul sito Joomla. La regressione rimane priorità P0 fino al riscontro.

### P0 — riproduzione di video già completati

1. Con un utente iscritto completare una lezione video YouTube, controllando la conferma server e il mantenimento del completamento.
2. Uscire dall'aula e riaprire la stessa lezione: il player deve restare visibile, consentire Play e riprodurre **dall'inizio**, senza lampo seguito da schermata nera e senza seek automatico alla fine.
3. Ripetere il test dopo ricaricamento pagina e, dove disponibili, su Chrome e Safari; pausa, avanzamento manuale e replay devono continuare a funzionare.
4. Verificare che progresso storico, copertura, stato completato, numero di lezioni completate, eventuali attestati ed email già emessi rimangano invariati alla sola riapertura; nessun doppio completamento.
5. Aprire una **diversa** lezione soltanto parzialmente vista: il recupero della posizione salvata deve ancora funzionare. Verificare anche una lezione mai vista, per evitare regressioni sull'avvio.
6. Controllare il messaggio finale sotto il player, consenso e gli altri provider. Non chiudere la regressione P0 sulla sola base della CI simulata.

### Esito collaudo P0 — replay lezioni completate, PR #573 (17/11/2026)

**Esito positivo confermato dall'utente sul sito Joomla reale dopo la PR #573:** la lezione YouTube già completata si riapre e il video riparte regolarmente dall'inizio, senza la schermata nera precedentemente segnalata. La CI associata alla PR #573 è verde; il nuovo test frontend distingue esplicitamente `lesson_completed=true` (nessun seek automatico) da lezione parziale (seek salvato). La conferma copre questa regressione specifica, non costituisce collaudo integrale di tutti i provider, browser e contratti didattici.

### LCM-03 — archiviazione dei percorsi formativi

1. Con `jlms.pathways.manage`, `core.edit` e `core.edit.state`, aprire un percorso pubblicato con due corsi (uno eventualmente già frequentato), impostare **Archiviato** e salvare. Controllare stato in elenco.
2. Verificare come ospite e studente che percorso e dettaglio via URL diretto non siano più pubblici (404) e non espongano dati.
3. Confermare che i corsi del percorso mantengano gli stati autonomi, le iscrizioni e gli eventuali attestati; le associazioni rimangano registrate.
4. Passare ad **Non pubblicato**, controllare che il percorso resti invisibile, poi pubblicarlo nuovamente e verificare ordine e contenuti originari.
5. Con un ruolo senza `core.edit.state` verificare l'impossibilità di cambiare stato; nessuna transizione tramite POST diretto.
6. La cestinazione e l'eliminazione condizionata sono **ancora escluse** da questa tranche LCM-03. Accettazione manuale Joomla distinta dalla suite automatica.

### LCM-03 — cestinazione e ripristino conservativo dei percorsi (PR successiva a #575)

1. Aprire un percorso pubblicato e scegliere Stato → Cestinato. Verificare che scompaia dall'elenco ordinario e dal catalogo pubblico, compresi gli URL diretti.
2. Nell'elenco backend selezionare il filtro Cestinato: deve comparire il percorso, modificabile dai ruoli autorizzati.
3. Verificare nel percorso cestinato l'integrità dell'ordine dei corsi, dei record iscrizione/progresso e degli attestati storici; i corsi restano autonomi.
4. Tentare una transizione diretta da Cestinato a Pubblicato: deve essere rifiutata. Ripristinare a Non pubblicato: non deve comparire nel catalogo. Pubblicarlo successivamente e verificare la ricomparsa.
5. Un account senza `core.edit.state` non può cestinare/ripristinare, neppure tramite POST. Eseguire anche il controllo dopo upgrade Joomla.
6. Restano fuori da questa PR le azioni massive e la cancellazione definitiva condizionata.

### LCM-03 — selezioni multiple e cancellazione definitiva dei percorsi

1. Selezionare due percorsi in elenco: Cestina deve spostarli entrambi. Filtrare Cestinati, selezionarli e scegliere Ripristina; entrambi tornano Non pubblicati.
2. Con un account privo di `core.edit.state` o di permesso su uno dei due percorsi, tentare l'azione via POST con token valido: nessuna riga deve cambiare; token non valido e GET devono essere rifiutati.
3. Verificare che Pubblica direttamente su un percorso Cestinato sia vietato anche via POST, e che dopo Ripristina la pubblicazione esplicita funzioni.
4. Cestinare un percorso con corsi associati e provare Elimina definitivamente: deve essere bloccato senza perdere percorso, associazioni, iscrizioni, frequenza o attestati.
5. Creare e cestinare un percorso vuoto, selezionarne **uno solo** e confermare Elimina definitivamente: il percorso può essere eliminato; gli altri record non devono essere alterati. Tentare due selezioni e un ID inesistente, con esito negato.
6. Verificare controllo ACL `core.delete`, dialogo di conferma, visualizzazione delle etichette IT/EN, audit e integrità dopo upgrade. La suite automatica non sostituisce questo collaudo Joomla reale.

### LCM-04 — cestinazione e ripristino dei docenti

1. Selezionare due docenti, uno associato a un account Joomla e almeno uno assegnato a un corso; cestinare in massa.
2. Verificare che scompaiano dalla directory pubblica e dall'elenco amministrativo ordinario; nel filtro Cestinati devono rimanere presenti.
3. Verificare che gli account Joomla non vengano bloccati o eliminati e che le associazioni ai corsi e gli snapshot di versioni già pubblicate siano invariati.
4. Ripristinare entrambi: devono tornare Non pubblicati. La pubblicazione diretta dal cestino deve essere negata; pubblicare esplicitamente solo dopo il ripristino.
5. Con ruolo senza permesso `core.edit.state` o senza visibilità sul singolo docente, verificare il rifiuto di chiamate POST dirette e nessun aggiornamento parziale; GET e CSRF invalido devono essere respinti.
6. Eseguire dopo upgrade su Joomla reale. Non registrare esito positivo finché il collaudo non sarà svolto.

### LCM-04 — eliminazione condizionata dei docenti (collaudo differito)

1. Cestinare un profilo docente ancora assegnato a un corso; tentare Elimina definitivamente: deve essere negato con motivazione e senza modifiche.
2. Verificare lo stesso blocco quando l'assegnazione corrente è stata rimossa ma il docente è ancora presente nello snapshot di una versione didattica pubblicata.
3. Creare un docente di prova privo di associazioni e di versioni storiche che lo menzionino; cestinarlo, confermare l'eliminazione singola e verificare la rimozione del solo profilo.
4. Controllare che l'account Joomla collegato non sia eliminato, disattivato o modificato e che iscrizioni, attestati, snapshot e altri profili restino intatti.
5. Tentare operazioni dirette via GET, senza token, con più ID, con profilo non cestinato e senza `core.delete`: nessuna eliminazione.
6. Verificare compatibilità PHP 8.3/MySQL e PHP 8.4/MariaDB, messaggi IT/EN, checkout, cache e riferimenti di integrazioni esterne. **L'utente ha rinviato i collaudi reali: non segnare questa voce come accettata.**

## LCM-05 — regressioni automatiche isolamento percorsi (17/11/2026)

Il test nativo `tests/joomla-pathways.php` estende i controlli del ciclo di vita su percorsi pubblicati: i dettagli diretti di un percorso archiviato o cestinato devono restituire 404 anche per un visitatore anonimo, non soltanto per l'operatore autenticato. Il confronto dei record `#__jlms_courses` prima/dopo archiviazione, cestinazione ed eliminazione di un percorso vuoto dimostra che tali operazioni non modificano gli stati dei corsi associati. Il test esistente continua a verificare relazioni e iscrizioni.

**Comportamenti da collaudare su Joomla (rinviati):** aprire l'URL diretto di un percorso archiviato/cestinato come visitatore e come iscritto; verificare 404, assenza nel catalogo, invariabilità degli stati dei corsi condivisi e loro fruibilità autonoma quando pubblicati. Verificare inoltre controlli ACL, multilingua, Finder e SEO. Questi test aggiunti non chiudono LCM-05 e non dimostrano la compatibilità di integrazioni esterne, né costituiscono accettazione manuale.

## LCM-05 — negazione server-side delle mutazioni dei percorsi

Il test Joomla `tests/joomla-pathways.php` prova ora un attore anonimo contro `changeStates()` e `purgeEmpty()` con ID di percorsi realmente cestinati. Entrambe le operazioni devono essere negate; gli stati di entrambi i percorsi e le associazioni ai corsi devono rimanere immutati. Il test ripristina l'identità dell'operatore CI prima delle operazioni legittime successive. **Comportamenti da collaudare manualmente (rinviati):** POST diretti con ruoli non autorizzati, token CSRF assente/invalido, permessi ACL specifici di record, conferma per eliminazione, rollback e successiva operazione amministrativa autorizzata. Il solo test del modello non attesta l'intero gate HTTP/CSRF.

## LCM-05 — test HTTP negativi delle transizioni percorso (17/11/2026)

`tests/http-smoke.py` verifica tramite sessione amministrativa Joomla disposable i sei endpoint `pathway.trash`, `pathway.restore`, `pathway.archive`, `pathway.publish`, `pathway.unpublish` e `pathway.purge`: richieste GET devono risultare 405 e richieste POST prive di token CSRF devono risultare 403. Dopo i rifiuti il percorso resta presente nella lista amministrativa. La prova è HTTP automatica, non accettazione manuale.

**Comportamenti da collaudare (rinviati):** transizioni legittime con token corretto, token alterato/scaduto, permessi ACL per record e per selezioni miste, conferma dell'eliminazione, controllo dei dati prima e dopo ciascuna operazione, test di regressione con diverse configurazioni hosting. Rimangono anche gli audit Finder/SEO e la verifica reale Joomla.

## LCM-05 — test HTTP di transizioni autorizzate sui percorsi (17/11/2026)

`tests/http-smoke.py` recupera un token CSRF dalla lista amministrativa nativa Joomla e invia POST reali, autenticati, per il ciclo `archive → restore → publish` di un percorso usato nel fixture. Dopo l'archiviazione verifica che il percorso scompaia dal catalogo pubblico; dopo il ripristino deve rimanere non pubblicato; soltanto una pubblicazione esplicita lo rende nuovamente visibile. Il test non usa token sintetici né bypass dei controller.

**Comportamenti da testare su Joomla reale (rinviati):** permessi ACL specifici per singolo percorso e selezioni miste, POST con token scaduto/alterato, conservazione integrale di dati storici e ricerca Finder/SEO, conflitti e race; il test CI non equivale ad accettazione manuale.


## UI-01 / FE-10 — collaudi anteprima lezione e revoca consenso

Gate automatico: `python3 tests/frontend-contract-hooks.py` controlla radici DOM, corrispondenza inventario e sicurezza strutturale del form di revoca. **Collaudo manuale pendente**: aprire anteprima pubblica autorizzata e negata, verificando visibilita' materiali e isolamento; esercitare link di revoca valido, scaduto, alterato e riutilizzato, token CSRF assente, lingua IT/EN, stato finale e tastiera/screen reader. Confermare che nessun dato privato sia mostrato negli errori e che gli override template preservino gli ID. Nessun test Joomla manuale registrato come superato.


## DOC-05 — guida contestuale Joomla (prima tranche, 19/11/2026)

**Comportamenti da testare sul sito Joomla di prova — non eseguiti:** aprire Corsi, editor Corso e Iscritti; su ciascuna schermata usare il pulsante nativo Guida, controllare che apra la pagina pertinente offline, senza 404, con testo italiano per it-IT e inglese per en-GB. Verificare su installazione pulita e upgrade, permessi amministrativi, finestre/popup, tastiera e lettore schermo. La guida non deve salvare, cambiare iscrizioni o esporre dati personali. La suite statica `tests/contextual-help-doc05.py` controlla i 3 pulsanti, i 6 documenti e la cartella nel manifest; non equivale al collaudo su Joomla. Le altre schermate DOC-05 restano fuori da questa tranche.


## DOC-05 — seconda tranche di guida contestuale amministrativa (19/11/2026)

**Stato: collaudo Joomla reale non eseguito.** Dopo installazione o upgrade del pacchetto, aprire con un operatore autorizzato le viste Programma, Dashboard, Coda email, Variabili email, Comunicazioni corso, Attestati e Dettaglio attestato. Per ogni schermata selezionare **Guida** e verificare l'apertura del capitolo corretto senza connessione a Internet, senza errori 404 e senza esposizione di dati personali. Ripetere con lingua amministrativa italiana e inglese: contenuto pertinente, nessuna lingua mescolata. Verificare inoltre tastiera, focus, popup, lettore di schermo e visualizzazione mobile. I pulsanti non devono eseguire scritture o bypassare ACL. In Programma confrontare i consigli video con provider installati; in Coda email verificare che la guida non suggerisca ritentativi di consegne incerte; in Attestati verificare la distinzione tra completamento ed emissione. Infine assicurarsi che i file di aiuto siano presenti sia su installazione pulita sia dopo upgrade.

**Test automatico** `python3 tests/contextual-help-doc05.py`: contratti statici per 10 viste e 20 pagine HTML IT/EN; non è un test di visualizzazione Joomla e non chiude DOC-05.


## DOC-05 — copertura di tutte le viste amministrative (29/29; terza tranche, 19/11/2026)

**Cosa collaudare sul sito Joomla di prova (non eseguito):** dopo installazione e upgrade del pacchetto, aprire **ciascuna** delle 29 viste dell'inventario `docs/ADMIN_HELP_COVERAGE.md`. Verificare che il pulsante nativo **Guida** sia presente e apra il file corretto per la vista, senza 404 né necessità di rete. Ripetere con amministratore in italiano e inglese, quindi con un operatore avente ACL limitate e accesso solo ad alcune schermate. Testare tastiera (Tab/Enter/Escape), focus e lettore schermo e almeno una viewport mobile. Le guide non devono eseguire POST, salvare dati, modificare stato o esporre informazioni protette. In particolare verificare le viste di transizione (stato/migrazione iscritti, revisione quiz, estensione tempi, preview pubblicazione), i permessi e i token dei form e che il pulsante Guida non alteri la funzionalità originaria.

**Gate statico automatico:** `python3 tests/contextual-help-doc05.py` scopre le classi HtmlView distribuite dal componente e fallisce se anche una nuova schermata manca di pulsante/aiuto IT/EN oppure se ci sono file orfani o un return anticipato dopo la chiamata alla Guida. **Non equivale a un collaudo Joomla reale.** Il requisito DOC-05 potrà essere completamente chiuso solo dopo collegamenti aggiornati ai manuali e accettazione manuale riportata nel testbook.


## DOC-05 — chiusura tecnica: link manuali offline IT/EN (19/11/2026)

**Automatizzato:** per ciascuna delle 29 viste elencate in `docs/ADMIN_HELP_COVERAGE.md`, `tests/contextual-help-doc05.py` verifica pulsante `Guida`, i due file locali IT/EN, il link relativo `manual.html#<vista>`, i 29 capitoli esistenti in entrambi i manuali e l'assenza di URL remoti o file orfani. Il manifest deve distribuire `help` e la CI deve creare il pacchetto Joomla aggiornato. Questo costituisce evidenza di **implementazione tecnica**, non accettazione UI.

**Collaudo Joomla reale da registrare (non eseguito):** installare/aggiornare la versione della PR, quindi aprire tutte le 29 viste in `it-IT` ed `en-GB`; per ciascuna premere `Guida`, poi il link al capitolo; verificare la corretta apertura e navigazione con/ senza connessione esterna, nessun 404 e lingua coerente. Campionare ruoli amministrativi limitati senza nuove visibilità o scritture, menu e stato del corso invariati. Verificare Tab/Invio/Escape, focus, finestra, lettore schermo e almeno una viewport mobile. Annotare per vista/ruolo/lingua esito **Superata/Fallita**, versione Joomla, browser e screenshot senza dati personali. Non marcare `Accettazione Joomla=Superata` prima del completamento.


## JOO-04 — diagnostica di tutte le attività pianificate Joomla (19/11/2026)

**Test da eseguire sul sito Joomla di prova, non eseguiti:** aprire Dashboard amministrativa come amministratore autorizzato e il riquadro Stato delle attività pianificate JD Learn. Verificare esattamente tre righe: quiz expire, materials cleanup, mail dispatch, con ultima e prossima esecuzione senza indirizzi o dati personali. Per ogni tipo: (1) nessun task → Assente; (2) plugin/task spento → Disabilitato; (3) più istanze dello stesso tipo → Duplicato; (4) task appena abilitato e non ancora scaduto → In attesa; (5) forzare nel sistema di test una prossima esecuzione oltre 10 minuti nel passato → In ritardo; (6) ultima esecuzione con exit code diverso da zero → Fallita; (7) run riuscito → Operativa; (8) data prossima esecuzione nulla/manuale → Stato non determinabile. Verificare cron e Lazy Scheduler, lingua IT/EN, ACL limitate, accessibilità tastiera/mobile e link a Scheduler Joomla. Nessun task deve essere creato, avviato, abilitato o modificato dalla sola apertura della dashboard. Un task operativo non garantisce consegna SMTP.

**Regressione automatica:** `php tests/scheduler-health-joo04.php` copre classificazione senza dipendere da data corrente/DB. Le due matrici CI di Joomla eseguono questo contratto oltre alle prove precedenti; non attribuire esito manuale in base alla CI.


## MAIL-08 — invio test dopo refresh e invii ripetuti (0.60.9-dev)

**Da collaudare manualmente su Joomla 6 con SMTP di prova (non eseguito):** aprire Comunicazioni corso come docente/amministratore autorizzato, selezionare un corso e comporre l'email. Eseguire Anteprima, quindi (1) fare refresh della pagina, premere due volte rapidamente **Invia prova** e verificare **una sola riga** in coda per l'evento e una sola consegna SMTP; (2) tornare alla stessa anteprima, aggiornare la pagina e ripetere Invia prova: la seconda operazione deve essere riconosciuta come la stessa e non generare una nuova riga; (3) creare intenzionalmente una **nuova anteprima** e verificare che il nuovo invio di prova generi una nuova riga; (4) verificare che l'invio finale ai partecipanti, con conferma esplicita, rimanga indipendente dall'invio test e conservi il conteggio destinatari; (5) testare ACL limitate, token CSRF, HTML modificato prima dell'anteprima e dati temporanei di sessione pre-0.60.9; (6) simulare SMTP rifiutato o incerto, verificare che non vengano ripetuti automaticamente invii già tentati. Riportare versione, browser, ruolo, lingue IT/EN, numero record di coda e prova SMTP senza dati personali.

**Automatizzato:** `php tests/course-message-idempotency.php` nella CI preflight e nelle due matrici Joomla; verifica UUID v4, idempotenza dell'event key, segregazione per utente e corso, stabilità della mutation in sessione e vincolo SQL univoco della coda. Il test automatico non sostituisce la conferma SMTP end-to-end.


### SEC-P1 — autorizzazione al download amministrativo degli attestati (20/11/2026)

**Automatico (fixture Joomla):** `tests/joomla-dashboard.php` verifica che `CertificateService::adminDownload` restituisca 403 per proprietario studente, secondo studente e ospite, ma consegni un PDF all'operatore dotato dei permessi amministrativi specifici. Verificare esito su entrambi i profili PHP/database della CI; fino a quel momento la prova è predisposta, non certificata.

**Accettazione:** registrare account/ruolo e codice HTTP, senza allegare file contenenti dati personali; esito manuale resta in attesa finché non osservato.

**Comportamenti da testare sul sito Joomla disposable:** creare un attestato di uno studente; come studente proprietario e come altro studente tentare l'URL amministrativo di download e ottenere rifiuto senza byte del PDF; verificare anche ospite; come amministratore con `core.manage` e `jlms.certificates.manage` scaricare il PDF corretto. Revocare selettivamente `jlms.certificates.manage` a un account amministrativo di prova e verificare nuovamente il 403. Riprovare HEAD e Range; controllare cache privata, contenuto non divulgato e log privi di dati personali. Distinguere questo collaudo manuale dalla fixture di servizio.


### SEC-P1 — token monouso nella conferma consenso email (20/11/2026)

**Comportamenti da testare su Joomla disposable:** inviare una richiesta di consenso su utente di prova; aprire il link di conferma con token valido in una sessione pulita e verificare risposta HTTP iniziale (redirect) con `Cache-Control: no-store`, `Referrer-Policy: no-referrer`, `X-Robots-Tag: noindex, nofollow`; accertare che la richiesta di destinazione non trasmetta l'URL tokenizzato nel Referer. Ripetere il link e verificarne la monousabilità; provare token scaduto e malformato, senza dati personali nei log; verificare che la revoca continui a funzionare e che il consenso non venga attivato da un token invalido. Prova automatica strutturale `tests/frontend-preferences.py`; collaudo HTTP/manuale **in attesa**. L'inventario e la matrice delle superfici da coprire sono in `docs/SEC_P1_ATTACK_SURFACE_1.0.0.md`.


### SEC-P1 — inventario controller e regressioni sui gate (20/11/2026)

**CI:** eseguire `python3 tests/sec-p1-controller-gates.py` e `python3 tools/check.py`. Il test deve enumerare i controller Joomla Site/Admin e fallire quando viene aggiunto un controller non classificato, viene eliminato un controllo method/CSRF espressamente presente, o cambia la delega dichiarata al controller base Joomla. Lo script attesta soltanto presenza/deriva strutturale.

**Comportamenti da testare manualmente:** per ogni controller scrivente, come anonimo e utenti con/senza permesso specifico, verificare GET sui task mutanti (rifiutato), POST senza token (rifiutato), POST con token e ACL errata (rifiutato), POST con oggetto appartenente ad altro corso/iscrizione (rifiutato) e POST autorizzato (consentito, senza side effect duplicati). Verificare la persistenza DB prima/dopo e redazione dei log. Stato della prova complessiva: **in attesa**.


### SEC-P1 — sessione obsoleta dopo blocco account su riassegnazione categorie (20/11/2026)

**Prova automatica:** la fixture `tests/joomla-categories.php` esegue `inspect` e `reassign` dopo aver impostato `#__users.block=1` sull'operatore già autenticato; entrambe devono fallire con 403 e la categoria del corso rimanere invariata. Il campo `block` è ripristinato in `finally`; successivamente l'operazione permessa resta funzionante.

**Comportamenti da testare manualmente:** autenticarsi con operatore autorizzato alla gestione categorie, da altra sessione bloccare l'account senza chiudere la prima sessione, quindi tentare ispezione e riassegnazione di categoria sorgente cestinata: rifiuto, nessun nuovo `catid`; ripetere dopo riabilitazione dell'account con ACL corrette; testare anche revoca di `core.manage`, permessi `core.delete` sulla sorgente e `core.edit` sulla destinazione. Eseguire su Joomla disposable, non su dati reali. Stato: **in attesa**.


### SEC-P1 — blocco account e ACL profilo docente (20/11/2026)

**CI Joomla:** `tests/joomla-teachers.php` crea un profilo collegato all'operatore; verifica `TeacherProfiles::canEdit()` positivo, imposta `#__users.block=1` senza rigenerare l'identità passata al metodo e richiede rifiuto; ripristina `block=0` in `finally` e verifica ritorno dell'autorizzazione. L'esito deve essere confermato su entrambi i profili PHP/database.

**Comportamenti da testare sul sito Joomla disposable:** con docente collegato e profilo editabile, aprire pagina profilo; bloccare l'account da una sessione amministrativa distinta; senza effettuare logout, controllare che link/form di modifica non siano più disponibili e il POST di salvataggio venga respinto senza scrivere dati. Ripetere con utente non proprietario e ACL `core.edit.own` revocata, poi sbloccare e riprovare con account autorizzato. Test HTTP/manuale **in attesa**; non pubblicare dati personali dei docenti.


### SEC-P1 — comunicazioni corso, destinatari e cross-course IDOR (20/11/2026)

**Automazione Joomla:** `tests/joomla-roster.php` crea un operatore con diritto `jlms.enrollments.manage` e accesso amministrativo sul corso A, senza diritto sul corso B; testa `CourseCommunicationService::editor` e `preview` su entrambi i corsi, anteprima e accodamento con `enrollment_id` di B all'interno di A, anonimo e studente non autorizzato; richiede nessuna nuova riga in `#__jlms_jobs` o `#__jlms_mail_queue` per le richieste rifiutate. Eseguire la CI su PHP 8.3/MySQL 8.4 e PHP 8.4/MariaDB 10.6; il risultato non è attestato fino alla verifica del run.

**Comportamenti da testare manualmente:** con due corsi e due iscritti di prova, accedere alla composizione come operatore autorizzato soltanto sul corso A; tentare direttamente l'URL del corso B, quindi forzare nel POST di anteprima e accodamento un `enrollment_id` del corso B. Verificare 403/409, nessuna divulgazione del nome/email del destinatario estraneo e nessun job o email inviato. Riprovare con utente anonimo, studente proprietario e dopo revoca del permesso. La verifica HTTP, il test di concorrenza Scheduler e l'accettazione amministrativa sono **in attesa**.


### SEC-P1 — ACL globale coda email e riconciliazione (20/11/2026)

**Test CI Joomla:** un operatore delegato con `core.manage` su JD Learn e `jlms.enrollments.manage` sul corso A, ma senza `jlms.audit.view`, deve ricevere 403 da `MailQueueAuditService::page()` e `reconcile()`; la UI dashboard non deve proporre il collegamento globale. Con concessione esplicita del permesso `jlms.audit.view` su `com_jlms`, la pagina è accessibile ma il DTO non contiene `recipient_email`, `recipient_name`, `template_data`, `last_error` e `language`. La riconciliazione di un ID inesistente restituisce 409 senza alterare record. Dopo revoca immediata, la precedente identità di sessione non può più leggere la coda. Test in `tests/joomla-roster.php` su entrambi i database, con ripristino delle ACL in `finally`.

**Comportamenti da testare manualmente:** Super User può leggere la coda e gestire un messaggio `sending` vecchio dopo verifica SMTP esterna; utente delegato senza `jlms.audit.view` non vede shortcut e l'URL diretto viene negato; permesso concedibile a operatore dedicato, con riconciliazione solo dopo POST e token valido; revocare e riprovare dalla stessa sessione. Verificare output senza indirizzi completi, payload di template e dettagli SMTP; due richieste concorrenti non devono cambiare due volte la stessa riga. Test manuale/HTTP e conferma SMTP **pendenti**.


### SEC-P1 — concorrenza logica e dati nei diagnostici della coda (20/11/2026)

**Automazione Joomla:** nella fixture `tests/joomla-roster.php`, per un operatore con `core.manage` e `jlms.audit.view`, creare righe email di prova in `sending` con `claimed_at` vecchio di 20 minuti. Chiamare `reconcile(...,'sent',note,true)`: stato `sent`, destinatario e template rimossi, `reconciliation_note` contiene la motivazione ma `last_error` soltanto `Manual reconciliation recorded.`. Una seconda chiamata sulla stessa riga deve fallire con 409 senza alterare l'audit. Ripetere con `retry`: destinatario mantenuto per l'invio, nota non duplicata, seconda chiamata 409. La fixture cancella sempre le righe artificiali; CI da confermare su MySQL e MariaDB.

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
5. **CORE-22:** feed update server, aggiornamento del pacchetto e ripristino dati su un ambiente omologo all'hosting di destinazione. **US-07 (collaudo manuale non eseguito):** con il package precedente installato e la stabile successiva nel feed di staging, aprire Sistema → Aggiornamenti → Estensioni e consultare il changelog prima dell’upgrade. Atteso: note della versione proposta coerenti con GitHub e versione installata invariata.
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


## CORE-12 — provider media e consegna protetta (PR #1325 candidata)

**Automatico:** `tests/run.php` verifica che ciascun provider dichiari solo le proprie capacità; `tests/joomla-provider-lifecycle.php` installa i quattro adapter; i test HTTP coprono consegna privata e controller protetti, mentre `tests/joomla-video.php` controlla che l’aula non esponga il riferimento provider. L’accettazione dei provider/account e dell’hosting reale resta separata.

**Collaudo manuale Joomla: In attesa (AC-02/67).** Configurare i provider con account di test, selezionare una copertina pubblica tramite Media Manager e verificare materiali privati con account autorizzato e non autorizzato. Provare accesso diretto anonimo GET/HEAD/Range, revoca e ripristino, proxy/hosting e assenza di fuga di file o metadati.

## CORE-15 — workflow nativo, stati e autorizzazioni (PR #1325 candidata)

**Automatico:** `tests/joomla-publication.php` verifica il workflow nativo del corso e il rifiuto senza mutazioni delle modifiche a lezioni e programma durante la revisione; `tests/joomla-pathways.php` copre transizioni non valide e conservazione di stati/relazioni; test docenti e categorie coprono permessi e stati nativi.

**Collaudo manuale Joomla: In attesa (AC-23/70).** Con ruoli distinti verificare toolbar e transizioni del corso fra Bozza, In revisione e Pubblicato. Durante la revisione tentare il salvataggio di lezione e modulo e confermare il rifiuto senza modifiche. Provare le transizioni di percorsi/docenti e le configurazioni Workflow effettivamente installate.

## CORE-14 — aggiornamento dell’indice Finder (PR #1325 candidata)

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
## ACL-DET-04 — matrice permessi, query, export e risorse

Stato: In attesa. Eseguire i passi AC-49 e AC-61 e registrare ruolo, gruppo Joomla, asset ACL, URL/task, status HTTP e snapshot DB prima/dopo secondo [riconciliazione ACL-DET-04](ACL_DET_04_RECONCILIATION_2026-12-08.md). AC-49: usare due corsi e un editor limitato al corso A; provare elenco/paginazione, URL diretti e POST manipolati verso corso B, selezione bulk mista, docente assegnato, studente proprietario e studente estraneo. Verificare che il diniego non modifichi dati e che il docente non acquisisca permessi backend. AC-61: testare query roster/coda come gestore senza e con `jlms.audit.view`; eseguire export Privacy di due subject distinti e confrontare i dati; tentare download/stream di allegato, video e PDF con guest, proprietario, estraneo e amministratore, inclusi HEAD/Range, revoca e cache. Registrare gli esiti per ciascun ruolo: CI e matrice statica non sostituiscono il collaudo umano.

## PVD-04/05/06 — PR #1336

Stato: In attesa. AC-97/98/99/107: installare il pacchetto su Joomla supportato, attivare separatamente i quattro plugin e configurare le sorgenti. Con uno studente iscritto e uno non autorizzato verificare accesso, consenso e revoca prima di grant e rinnovo. Ispezionare header private/no-store (anche dietro proxy/CDN) e grant senza credenziali server. Interrompere ciascun provider dopo progresso parziale, verificare che un errore non completi la lezione né cancelli lo storico; ripristinarlo e riprendere dalla posizione registrata. Provare upgrade e disattivazione/ripristino con dati esistenti, IT/EN. Non registrare segreti; annotare esiti effettivi per provider e ambiente.

### PRI-01, PRI-02, PRI-03 — collaudo manuale Joomla (in attesa)

- Configurare cinque soglie differenti nelle opzioni privacy; lasciare una soglia a zero. Aprire Diagnostica con amministratore autorizzato e verificare conteggi, record protetti e soglia non configurata; ripetere con utente privo dei permessi.
- Creare un utente con iscrizione, progressi, tentativo e notifiche; consultare l'anteprima individuale, richiedere esportazione e rimozione da Privacy Joomla. Verificare che un attestato o una coda attiva impedisca la rimozione, che il secondo utente resti invariato e che il flusso consentito rediga i dati previsti.
- Ripristinare una copia di prova isolata, riapplicare le richieste privacy registrate e verificare gli esiti prima della riapertura del sito. Non usare dati reali.
- Con YouTube, Vimeo e Cloudflare Stream, osservare il traffico di rete prima del consenso, dopo il rifiuto e dopo l'accettazione; verificare anche CMP assente o guasta, anteprima editoriale e funzionamento del provider locale. Verificare assenza di chiamate analytics introdotte da JD Learn.

## SECDEV-04/05 — PR #1339 (0.74.1-dev)

Stato: In attesa. AC-113: provare ruoli/oggetti distinti, token senza ACL, revoca e replay; verificare assenza di mutazioni dopo diniego. AC-114: verificare MIME/limiti, scanner reale, root privata, GET/HEAD/Range, provider reale con errore e ripresa autorizzata senza fallback pubblico. Nessun esito manuale anticipato.

### SEC-P4 — evidenze automatiche e collaudo ambientale

Eseguire `tests/sec-p4-browser.mjs` tramite `tests/curriculum-browser.mjs` nella CI Chromium. La fixture verifica i tre provider esterni su viewport desktop/mobile prima del consenso, dopo autorizzazione e revoca; non contatta i provider reali. Registrare separatamente scansione cookie/storage/network del sito Joomla e della CMP effettiva, baseline senza JD Learn, classificazione, comportamento degli SDK reali e verifica di revoca. Stato collaudo manuale: non eseguito.

### SEC-P5 — gate di decisione e accettazione finale

Eseguire `python3 tests/sec-p5-release-approval.py` in CI; verifica sintetica di approvazione valida e rifiuto di assenza, NO-GO, mismatch, blocker, controlli mancanti e record incompleto. Nel collaudo finale raccogliere prove ambientali, assessment indipendente, retest, patch, privacy/CMP, restore, IMP-10 e decisione del responsabile per la candidata identificata; configurare l'approvazione protetta solo dopo tale esito. Stato: non eseguito. Nessuna pubblicazione reale nei test CI.
